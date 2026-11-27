<?php 
  require_once('../../auth.php'); 
  require_once('../../config.php'); 
  require_once('../../new_header.php'); 
  include_once('../../approvalmatrixfunction.php');
  include_once "../../erp_reports/all_activity/function.php";   
  include('../../workflownotif.php');
  date_default_timezone_set("Asia/Kolkata");

  //require_once('PHPMailer/PHPMailer_v5.1/class.phpmailer.php');

$id              = $_GET['id'];
$module          = "Finance";
$sub_module      = "Gst Input Output Upload";
$sub_sub_module  = " ";
$sub_sub_module2 = " ";
$sessionid       = $_SESSION['ERP_SESS_ID'];
$ip_address      = $_SERVER['REMOTE_ADDR'];


////////////////////////////////////////////////////////////
// Fetch main employee and clearance data
$result = mysqli_query($con, "SELECT 
            x.*, x.id AS gst_inout_id, o.organisation, sname 
        FROM fin_gst_input x
        LEFT JOIN prj_state prs ON x.state_id = prs.id
        LEFT JOIN prj_organisation o ON x.org_id = o.id
                                            WHERE x.id = '$id'" );

$fetch               = mysqli_fetch_object($result);

$organisation = $fetch->organisation ? $fetch->organisation : 'NA';
$sname        = !empty($fetch->sname) ? $fetch->sname : 'NA';
$created_on   = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
$created_by   = !empty($fetch->created_by) ? $fetch->created_by : 'Na';
$createdby    = !empty(getAllemployeedetails($con, $created_by)) ? getAllemployeedetails($con, $created_by) : "Not Available";
$req_no       =  $fetch->req_no  ?: 'na';
$gst_no       =  $fetch->gst_no  ?:'na';
$pr_num       =  $fetch->pr_num  ?: 'na';
$attachment   = $fetch->attachment ?: 'na';
$excel_file   = $fetch->excel_file ?: 'na';




////////////////////////////////////////////////////////////
// Edit Mode
$id = isset($_GET['id']) ? intval($_GET['id']) : 0; 
$editMode = ($id > 0);

/////////////////////////// Insert Block///////////////////////////////////

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    mysqli_begin_transaction($con);

    $org_id      = mysqli_real_escape_string($con, $_POST['org_id']);
    $state_id    = mysqli_real_escape_string($con, $_POST['state_id']);
    $remark      = mysqli_real_escape_string($con, $_POST['remark']);
    $created_by  = $_SESSION['ERP_SESS_ID'];

    $excel_file  = '';
    $attachment  = '';

    $gst_id = mysqli_real_escape_string($con, $_POST['gst_no']);
    // Fetch GST number
    $getGst = mysqli_query($con, "SELECT gst_no FROM pur_address WHERE id = '$gst_id'");

    if ($row = mysqli_fetch_assoc($getGst)) {
        $gst_no = $row['gst_no'];  
    } else {
        throw new Exception("Invalid GST selected");
    }


     /* ================= FILE UPLOAD (EXCEL) ================= */
        if (!empty($_FILES['excelfile']['name'])) {
            $fileName = $_FILES['excelfile']['name'];
            $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            if (!in_array($fileExt, ['xls','xlsx'])) {
                throw new Exception("Only Excel files allowed");
            }

            $newName = "excel_" . time() . "." . $fileExt;
            $path = "uploads/excel/" . $newName;

            if (!is_dir("uploads/excel/")) {
                mkdir("uploads/excel/", 0777, true);
            }

            if (!move_uploaded_file($_FILES['excelfile']['tmp_name'], $path)) {
                throw new Exception("Excel upload failed");
            }

            $excel_file = $newName;
        }

        /* ================= FILE UPLOAD (ATTACHMENT) ================= */
        if (!empty($_FILES['attchment']['name'])) {
            $fileName = $_FILES['attchment']['name'];
            $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            if (!in_array($fileExt, ['jpg','jpeg','png','pdf'])) {
                throw new Exception("Invalid attachment file");
            }

            $newName = "att_" . time() . "." . $fileExt;
            $path = "uploads/attachment/" . $newName;

            if (!is_dir("uploads/attachment/")) {
                mkdir("uploads/attachment/", 0777, true);
            }

            if (!move_uploaded_file($_FILES['attchment']['tmp_name'], $path)) {
                throw new Exception("Attachment upload failed");
            }

            $attachment = $newName;
        }

    // Insert Mode
    if (!$editMode) {
      try{

         $sql_main = "INSERT INTO fin_gst_input  
            (gst_no, org_id, state_id, msg, excel_file, attachment, created_by, created_on) 
            VALUES 
            ('$gst_no', '$org_id', '$state_id', '$remark', '$excel_file', '$attachment', '$created_by', NOW())";
        if (!mysqli_query($con, $sql_main)) {
            throw new Exception("Main table insert failed: " . mysqli_error($con));
        }
        $main_id = mysqli_insert_id($con); 


        $req_no = 'GST' . str_pad($main_id, 4, '0', STR_PAD_LEFT);
        $update_sql = "UPDATE fin_gst_input  
                    SET req_no = '$req_no' 
                    WHERE id = '$main_id'";

        if (!mysqli_query($con, $update_sql)) {
            throw new Exception("req_no code update failed: " . mysqli_error($con));
        }
        
        ///////////////////////////////////
        $created_on   = date('Y-m-d H:i:s');
        $page_url     = "finance/gst_input_output/all_gst_inout_list.php?lo_type=pending";
        $menuid       = getMenuById($con,$page_url);
        $sessionid    = $_SESSION['ERP_SESS_ID'];
        $stat         = 0;
        $stage_no     = 0;
        $datefomat    = getdateformat($con); //D-M-Y
        //  $dts = date($datefomat, strtotime($dt));
        $table           = "fin_gst_input";
        $fieldname       = "gst_inout_id";
        $refid           = $main_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $created_by;
        $deptid          = getdeptid($con, $empid);
        //$deptid          = $fetch->department_id;
        $approver_array  = array();
        $project_id      = $project_id;
        $subproj_id      = $sub_prj;
        $organization_id = $org_id;
        $request_amount  = '';
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        
        $group_id_nm = "group_id";
        $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $table, $where);

        $employeeid   = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
                        
        $notificationmsg = "Gst Input Output Upload Request For (Request Number: ".$req_no.") Created By  ".$_SESSION['ERP_SESS_FULLNAME'] ." is Waiting for 1st Stage Approval on your side."; 
        $message        = $remark;
        $ip_address     = $_SERVER['REMOTE_ADDR']; //-ip address

        mysqli_query($con, "UPDATE `fin_gst_input` SET `gst_stage_no` = '0',`gst_appr_status`='0' WHERE `id`='$main_id'");
        mysqli_query($con, "INSERT INTO `fin_gst_input_approval`(`gst_inout_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`,`group_id`) VALUES ('$main_id','$sessionid','0','0','$message','Raised','$created_on','$ip_address','1')");  
                  
        saveNotice($con, $main_id, "Gst Input Output Upload Details", '',"finance/gst_input_output/all_gst_inout_list.php?lo_type=pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);

        $sts_dtls = "Raised"; 
        $module_dtls = "finance/gst_input_output/gstinout_view.php?id=" . $id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        /////////////////////
        mysqli_commit($con);

        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Success!',
                text: 'Gst Input Output Upload Details Inserted Successfully!',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => { window.location.href='all_gst_inout_list.php?lo_type=my'; });
        </script>";
        exit;
      } catch (Exception $e) {
        mysqli_rollback($con);
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Error!',
                text: '".addslashes($e->getMessage())."',
                icon: 'error',
                confirmButtonText: 'Go Back'
            }).then(() => { history.back(); });
        </script>";
        exit;
      }
    }else {
      try {

            ///=====================================================================
          $updateMain = "UPDATE fin_gst_input SET
                gst_no      = '$gst_no',
                org_id      = '$org_id',
                state_id    = '$state_id',
                msg         = '$remark',
                created_by  = '$created_by',
                created_on  = NOW()
            WHERE id = '$id'";

        
          if (!mysqli_query($con, $updateMain)) {
              throw new Exception("Update failed: " . mysqli_error($con));
          }
           $last_id =$id;

          ////////////////////////
            $created_on      = date('Y-m-d H:i:s');
            $page_url        ="finance/gst_input_output/all_gst_inout_list.php?lo_type=pending";
            $menuid          = getMenuById($con,$page_url);
            $sessionid       = $_SESSION['ERP_SESS_ID'];
            $stat            = 0;
            $stage_no        = 0;
            $datefomat       = getdateformat($con); //D-M-Y
            $table           = "fin_gst_input_approval";
            $fieldname       = "gst_inout_id";
            $refid           = $main_id;
            $refcolmn        = "appr_status";
            $getfield        = "stage_remark";
            $empid           = $created_by;
            $deptid          = getdeptid($con, $empid);
            //$deptid          = $fetch->department_id;
            $approver_array  = array();
            $project_id      = $project_id;
            $subproj_id      = $sub_prj;
            $organization_id = $org_id;
            $request_amount  = '';
            $hstg_nm         = "stage_no";
            $dtlsapprovercol = "act_prsn";
            

            $group_id_nm = "group_id";
            $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
            $group_id = getDbResult($con, $group_id_nm, $table, $where);

        
          $employeeid   = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
                  
          $notificationmsg = "Gst Input Output Upload Request For (Request Number: ".$req_no.")Updated By".$_SESSION['ERP_SESS_FULLNAME'] ." is Waiting for 1st Stage Approval on your side."; 
          $message         = $remark;
          $ip_address      = $_SERVER['REMOTE_ADDR']; 

          mysqli_query($con, "UPDATE fin_gst_input_approval SET `appr_status`='94' WHERE `gst_inout_id`='$id' AND (`appr_status` = 2 OR `appr_status` = 99)");          
          mysqli_query($con, "UPDATE fin_gst_input SET gst_stage_no = '0',gst_appr_status='0',patty_approve_by='' WHERE id='$last_id'");

          $stage_remark =  'Updated';
                  
          mysqli_query($con, "INSERT INTO `fin_gst_input_approval`(`gst_inout_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`,`group_id`) VALUES ('$last_id','$sessionid','0','0','$message','$stage_remark','$created_on','$ip_address','1')");  
   
          saveNotice($con, $last_id, "Gst Input Output Upload  Details", '',"finance/gst_input_output/all_gst_inout_list.php?lo_type=pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);

          $sts_dtls = "Updated"; 
          $module_dtls = "finance/gst_input_output/gstinout_view.php?id=" . $id;
          storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        // /////////////////////////
        mysqli_commit($con);
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Success!',
                text: 'Gst Input Output Upload Details Updated successfully!',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {  window.location.href='all_gst_inout_list.php?lo_type=my'; });
        </script>";
        exit;
      } catch (Exception $e) {
        mysqli_rollback($con);
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Error!',
                text: '".addslashes($e->getMessage())."',
                icon: 'error',
                confirmButtonText: 'Go Back'
            }).then(() => { history.back(); });
        </script>";
        exit;
      }
    }
  }catch (Exception $e) {
    // Outer catch for any unexpected errors in the POST request
    mysqli_rollback($con);
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            title: 'Critical Error!',
            text: '".addslashes($e->getMessage())."',
            icon: 'error',
            confirmButtonText: 'Go Back'
        }).then(() => { history.back(); });
    </script>";
    exit;
  }
}
?>

<!-- <link rel="stylesheet" type="text/css" href="patty.css" > -->
<title>Gst Input Output: Suryam</title>
<style>
    .swal-bold-text {
    font-weight: bold;
    font-size: 16px;
    color: #333;
}

.swal-title-red {
    font-weight: bold;
    font-size: 18px;
    color: red;
}

.required-star {
    color: red;
    margin-left: 3px;
    font-weight: bold;
    font-size: 16px;
}

.section-heading {
    background: linear-gradient(90deg, #efefef 0%, #dcdcdc 100%);
    padding: 12px 18px;
    border-bottom: 2px solid #c0c0c0;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}

.section-heading h4 {
    font-weight: 700;
    color: #333;
    letter-spacing: 0.3px;
    margin: 0;
    display: flex;
    align-items: center;
}

.section-heading h4 i {
    color: #6c757d;
    margin-right: 8px;
}

.form-header {
    position: relative;
    padding: 8px;
}

.form-header-title {
    font-weight: 800;
    color: #155724;
}

.back-btn {
    position: absolute;
    top: 50%;
    right: 1rem;
    transform: translateY(-50%);
    color: #007bff;
    text-decoration: none;
    z-index: 10;
}

.form-group {
    position: relative;
}

.form-group small {
    position: absolute;
    bottom: -15px;
    left: 15px;
    color: red;
    font-size: 12px;
}
.cur_file{
    position:absolute;              
    left:15px;
    font-size:12px;
    background:#fff;
    padding:2px 6px;
    z-index:10;
    border-radius:4px;
}


</style>
<div id="page-wrapper" class="container-fluid mt-1">
  <form name="form" id="formsubmit" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
    <div class="col-lg-12 text-center rounded bg-success p-1">
        <h4 class="form-header-title"></i><?php echo $editMode ? 'Edit Gst Input & Output Form' : 'Gst Input & Output Raise Form'; ?></h4>
        <a href="#" onclick="location.href = document.referrer; return false;" aria-label="Go back to previous page" class="back-btn"> <i class="fa-duotone fa-square-left fa-2x"></i></a>
    </div>
  
    <!--  BASIC DETAILS -->
    <div class="panel">
        <div class="col-lg-12 section-heading">
            <h4><i class="fa fa-info-circle"></i> Basic Details</h4>
        </div>      
        <div class="panel-body">
            <div class="row">
               <!-- GST No-->
                <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                    <label>GST No.<span class="required-star">*</span></label>
                    <select name="gst_no" id="gst_no" class="form-control select2">
                        <option value="">-- GST No. --</option>
                        <?php
                        $sql = "SELECT id, gst_no FROM pur_address GROUP BY gst_no ORDER BY gst_no ASC";
                        $res = mysqli_query($con, $sql);

                        while ($row = mysqli_fetch_assoc($res)) {
                            $selected = ($editMode && $row['gst_no'] == $gst_no) ? 'selected' : '';
                            echo '<option value="'.(int)$row['id'].'" '.$selected.'>'
                                . htmlspecialchars($row['gst_no']) .
                                '</option>';
                        }
                        ?>
                    </select>
                </div>
                <!-- Organisation -->
                <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                    <label>Organisation<span class="required-star">*</span></label>
                    <input type="text" name="org_name" id="org_name" class="form-control" value="<?php echo htmlspecialchars($organisation); ?>" readonly>
                </div>
                <!-- State -->
                <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                    <label>State<span class="required-star">*</span></label>
                    <input type="text" name="state_name" id="state_name" class="form-control" value="<?php echo htmlspecialchars($sname); ?>" readonly>
                </div>
                 <!--- attchment ---->
                <div class="col-lg-3 col-md-8 col-sm-12 form-group" style="position:relative;">
                    <label style="margin-top:8px; display:block;">Attachment (jpg, jpeg, png, pdf, excel)</label>
                    <input type="file" name="attchment" id="attchment" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                    <?php if ($editMode && !empty($attachment)) : ?>
                        <div style="cur_file">
                            <strong>Current File:</strong>
                            <a href="uploads/attachment/<?php echo htmlspecialchars($attachment); ?>" target="_blank">
                                <?php echo htmlspecialchars($attachment); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                <!--- Upload Excel ---->
                <div class="col-lg-3 col-md-8 col-sm-12 form-group" style="position:relative;">
                    <label style="margin-top:8px; display:block;">Upload Excel File
                        <a href="GST_SAMPLE_EXCEL.xlsx" download class="text-primary" style="margin-left:10px; font-size:12px;">
                            <i class="fa fa-download"></i> Download Sample Excel
                        </a>
                    </label>
                    <input type="file" name="excelfile" id="excelfile" class="form-control" accept=".xls,.xlsx">
                    <?php if ($editMode && !empty($excel_file)) : ?>                   
                        <strong>Current:</strong>
                        <a href="uploads/excel/<?php echo htmlspecialchars($excel_file); ?>" target="_blank">
                            <?php echo htmlspecialchars($excel_file); ?>
                        </a>               
                    <?php endif; ?>
                </div>
               
                <!-- Remark -->
                <div class="col-lg-3 col-md-8 col-sm-12 form-group">
                    <label>Message<span class="required-star">*</span></label>
                    <textarea name="remark" id="remark" class="form-control"rows="2" placeholder="Enter remark..."></textarea>
                </div>
                <input type="hidden" name="state_id" id="state_id">
                <input type="hidden" name="org_id" id="org_id">
                <input type="hidden" name="Project" id="prj_id_hidden">
                <input type="hidden" name="sub_prj" id="subprj_id_hidden">

            </div>
        </div>
    </div>
    <!--  Submit Button -->
    <div class="text-right mb-4">
      <button type="submit" id="imprtsbmt" class="btn btn-success">
        <?php echo $editMode ? 'Update' : 'Submit'; ?>
      </button>
    </div>
  </form>
</div>

<!------------------------------>

<!-------------------------->
<?php require_once('../../new_footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {
    if ($('#gst_no').val() !== '') {
        $('#gst_no').trigger('change');
    }
});
$(document).ready(function () {
    $('#gst_no').on('change', function () {
        var gst_id = $(this).val();

        

       // alert(gst_id);

        if (gst_id !== '') {
            $.ajax({
                url: 'get_gst_details.php',
                type: 'POST',
                data: { gst_id: gst_id },
                success: function (response) {
                    var data = JSON.parse(response);

                    $('#org_name').val(data.org_name);
                    $('#state_name').val(data.state_name);
                    $('#org_id').val(data.org_id);
                    $('#state_id').val(data.sid);
                }
            });
        } else {
            $('#org_name').val('NA');
            $('#state_name').val('NA');
            $('#org_id').val(data.org_id);
            $('#state_id').val(data.sid);
        }
    }); 
});

</script>
<script>
function highlightField(fieldId, isError) {
  const $field = $('#' + fieldId);
  const $select2Container = $field.next('.select2-container');

   const errorStyle = {
    'outline': '2px solid red',
    'outline-offset': '-1px',
    'box-shadow': '0 0 6px rgba(255, 0, 0, 0.6)',
    'z-index': '999',
    'position': 'relative'
  };

  const clearStyle = {
    'outline': '',
    'outline-offset': '',
    'box-shadow': '',
    'z-index': '',
    'position': ''
  };

  if ($select2Container.length > 0) {
    // For Select2 dropdown
    $select2Container.css(isError ? errorStyle : clearStyle);
  } else {
    // For normal input/select
    $field.css(isError ? errorStyle : clearStyle);
  }
}
$(document).ready(function () {

  $('input, textarea').on('input change', function () {
    highlightField(this.id, false);
  });

  $('select').on('change', function () {
    highlightField(this.id, false);
  });

});
</script>
<script>
function validateForm() {

  highlightField("gst_no", false);
  highlightField("max_limit", false);
  highlightField("operator_name", false);
  highlightField("remark", false);

  var gst_no = $('#gst_no').val();
  var orgId     = $('#organization').val();
  var remark    = $('#remark').val().trim();

  // Account Number
  if (gst_no === "") {
    highlightField("gst_no", true);
    Swal.fire({
      icon: "warning",
      title: '<span class="swal-title-red">Missing Information</span>',
      html: '<span class="swal-bold-text">Please select a GST Number.</span>',
      confirmButtonColor: "#35551bff"
    });
    return false;
  }


  // Remark
  if (remark === "") {
    highlightField("remark", true);
    Swal.fire({
      icon: "warning",
      title: '<span class="swal-title-red">Missing Information</span>',
      html: '<span class="swal-bold-text">Please enter Message.</span>',
      confirmButtonColor: "#35551bff"
    });
    return false;
  }
  //attchment
   let fileInput = document.getElementById("uploadFile");

  if (fileInput.files.length > 0) {
    let file = fileInput.files[0];
    let allowedExt = ["jpg", "jpeg", "png"];
    let fileName = file.name.toLowerCase();
    let ext = fileName.split('.').pop();

    if (!allowedExt.includes(ext)) {
      Swal.fire({
        icon: "error",
        title: "Invalid Attachment",
        html: "<b>Only JPG, JPEG, PNG files are allowed.</b>",
        confirmButtonColor: "#35551bff"
      });

      fileInput.value = ""; 
      return false; 
    }
  }

  return true; 
}
</script>
<script>
document.getElementById('max_limit').addEventListener('input', function (e) {
    this.value = this.value.replace(/[^0-9]/g, '');
});
</script>




