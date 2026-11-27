<?php
   require_once('../auth.php');
   require_once('../config.php'); 
   include('../approvalmatrixfunction.php');
   include_once('../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   require_once '../new_header.php';
?>
<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $fetch_query = mysqli_query($con, "SELECT * FROM `raise_format_control` WHERE `id`=" . $id);
    if ($fetch_query && $fetch = mysqli_fetch_object($fetch_query)) {
        $frm_name = $fetch->format_name;
        $frm_cby = $fetch->format_cby;
        $unique_code = $fetch->unique_code;
        $audit_date = date('d-m-Y', strtotime($fetch->audit_date));
        $used_deptnm_id = explode(',', $fetch->format_used_dept);
    } else {
        $used_deptnm_id = [];
    }
}
?>
<?php
if (isset($_POST['adtsbmt'])) {
  // print_r($_POST);exit();
    $createdby = $_SESSION['ERP_SESS_ID'];
    $creator_dept = mysqli_real_escape_string($con, $_POST['cby_dept']);
    $frm_name = mysqli_real_escape_string($con, $_POST['frm_name']);
    $used_deptnm = isset($_POST['used_deptnm']) ? mysqli_real_escape_string($con, implode(',', $_POST['used_deptnm'])) : '';
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $frm_cby = mysqli_real_escape_string($con, $_POST['frm_cby']);
    $frm_cby_dept = mysqli_real_escape_string($con, $_POST['frm_cby_dept']);
    $frm_cby_desg = mysqli_real_escape_string($con, $_POST['frm_cby_desg']);
    $remark       = mysqli_real_escape_string($con, $_POST['remark']);

    $created_on = date('Y-m-d H:i:s');
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $targetDir = "uploads/";
    $pic_names = [];


    $fetchchk = mysqli_query($con, "SELECT id FROM `raise_format_control` WHERE app_status != '6' AND app_status != '1' AND  `format_name` = '$frm_name'");
    $frmchck = mysqli_num_rows($fetchchk);

    if ($frmchck > 0) {
        echo "<script>
            alert('This Format Name already exists. Please wait until it is Approved or Rejected.');
            window.history.back();
        </script>";
        exit();
    } else {
        if (!empty($_FILES['att_frm_cntl']['name'][0])) {
          foreach ($_FILES['att_frm_cntl']['name'] as $key => $attachment) {
            if (!empty($attachment)) {
              $ext = pathinfo($attachment, PATHINFO_EXTENSION);
              $pic_name = time() . rand(1000, 9999) . '.' . $ext;

              $tmp_name = $_FILES['att_frm_cntl']['tmp_name'][$key];
              $destination = $targetDir . $pic_name;

              if (move_uploaded_file($tmp_name, $destination)) {
                $pic_names[] = $pic_name;
              }
            }
          }
        }
        $file_name = !empty($pic_names) ? implode(',', $pic_names) : '';
        $file_name;



        $count_query = mysqli_query($con, "SELECT id FROM `raise_format_control` WHERE `format_name` = " . intval($frm_name));
    		$count = mysqli_num_rows($count_query);
    		$version_number = $count + 1;
    		$version_name = "Version-" . $version_number;

    		$query = "INSERT INTO `raise_format_control`(`format_name`, `format_used_dept`, `version_name`, `description`, `attachment`, `format_cby`, `format_cby_dept`, `format_cby_desg`, `created_by`, `created_by_dept`, `created_on`, `app_status`, `stage`) VALUES ('$frm_name','$used_deptnm','$version_name','$description','$file_name','$frm_cby','$frm_cby_dept','$frm_cby_desg','$createdby','$creator_dept','$created_on','0','0')";

        $sql = mysqli_query($con, $query);
        $last_id = mysqli_insert_id($con);

       
        if($sql){
         //=========Work Flow Notification============
          $created_on   = date('Y-m-d H:i:s');
          $page_url     = "mng_format_control/all_format_control_list.php?lo_type=pending";
          $menuid       = getMenuById($con,$page_url);
          $sessionid    = $_SESSION['ERP_SESS_ID'];
          $eqcr= "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
          $efqcr           = mysqli_query($con, $eqcr);
          $egqcr           = mysqli_fetch_object($efqcr);
          $created_by      = $egqcr->fullname;

          $stat = 0;
          $stage_no = 0;
          $table = "raise_format_control_history";
          $fieldname = "rfc_id";
          $refid = $last_id;
          $refcolmn = "app_status";
          $getfield = "stage_remark";
          $empid = $sessionid;
          $deptid = getdeptid($con, $empid);
          $approver_array = array();
          $project_id = $project_name;
          $subproj_id = $sp_name;
          $request_amount ='';
          $hstg_nm = "stage_no";
          $dtlsapprovercol = "approve_by";
          
          $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol);

          $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT mstr_type_value FROM `master_type_dtls` WHERE id = '$frm_name'"));
          $fcn=$upfetch->mstr_type_value;
                           
          $notificationmsg = "Format Name:- ". $fcn ."(".$version_name.") is created By ".$_SESSION['ERP_SESS_FULLNAME'] ." and Waiting for 1st Stage Approval on your side."; //notification msg
           $message        = $remark;
           $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

    			 mysqli_query($con, "INSERT INTO `raise_format_control_history`(`rfc_id`,`approve_by`,`app_status`, `stage_no`, `dtlmsg`, `stage_remark`, `approve_date`,`ip_add`) VALUES ('$last_id','$sessionid','0','0','$message','Request Raised','$created_on','$ip_address')");

           saveNotice($con, $last_id, "Format Control", '',"mng_format_control/all_format_control_list.php?lo_type=pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);
           //=========Work Flow Notification============

           echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            title: 'Format Control',
                            text: 'Successfully created!',
                            icon: 'success',
                            confirmButtonColor: '#449d44'
                        }).then(function() {
                            window.location.replace('all_format_control_list.php?lo_type=user_all');
                        });
                    });
                </script>";
        } else {
          // Error handling
          echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            title: 'Error',
                            text: 'Error creating records. Please try again.',
                            icon: 'error',
                            confirmButtonColor: '#d33'
                        }).then(function() {
                            window.history.back();
                        });
                    });
                </script>";
        }    
    	
    }
}
?>


<?php
if (isset($_POST['upadtsbmt'])) { 
    $update_id = $_GET['id'];
    $fetch_old1 = mysqli_query($con, "SELECT * FROM `raise_format_control` WHERE id = '$update_id'");
    $row1 = mysqli_fetch_assoc($fetch_old1);
//   echo "SELECT * FROM `raise_format_control` WHERE id = '$update_id'";
    $version_name=$row1['version_name'];

    
    $createdby = $_SESSION['ERP_SESS_ID'];
    $creator_dept = mysqli_real_escape_string($con, $_POST['cby_dept']);
    $frm_name = mysqli_real_escape_string($con, $_POST['frm_name']);
    $used_deptnm = isset($_POST['used_deptnm']) ? mysqli_real_escape_string($con, implode(',', $_POST['used_deptnm'])) : '';
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $frm_cby = mysqli_real_escape_string($con, $_POST['frm_cby']);
    $frm_cby_dept = mysqli_real_escape_string($con, $_POST['frm_cby_dept']);
    $frm_cby_desg = mysqli_real_escape_string($con, $_POST['frm_cby_desg']);
    $remark = mysqli_real_escape_string($con, $_POST['remark']);

    $created_on = date('Y-m-d H:i:s');
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $targetDir = "uploads/";
    $pic_names = [];

    // File upload
    if (!empty($_FILES['att_frm_cntl']['name'][0])) {
        foreach ($_FILES['att_frm_cntl']['name'] as $key => $attachment) {
            if (!empty($attachment)) {
                $ext = pathinfo($attachment, PATHINFO_EXTENSION);
                $pic_name = time() . rand(1000, 9999) . '.' . $ext;

                $tmp_name = $_FILES['att_frm_cntl']['tmp_name'][$key];
                $destination = $targetDir . $pic_name;

                if (move_uploaded_file($tmp_name, $destination)) {
                    $pic_names[] = $pic_name;
                }
            }
        }
    }
    $file_name = !empty($pic_names) ? implode(',', $pic_names) : '';

    // Optional: Append to existing attachments instead of replacing
    if ($file_name == '') {
        // Fetch current attachment names if needed
        $fetch_old = mysqli_query($con, "SELECT attachment FROM `raise_format_control` WHERE id = '$update_id'");
        if (mysqli_num_rows($fetch_old) > 0) {
            $row = mysqli_fetch_assoc($fetch_old);
            $old_files = $row['attachment'];
            if (!empty($old_files)) {
                // $file_name = $old_files . ',' . $file_name;
                $file_name = $old_files;
            }
        }
    }
    $update_query = "UPDATE `raise_format_control` SET 
      `format_name` = '$frm_name',
      `format_used_dept` = '$used_deptnm',
      `description` = '$description',
      `attachment` = '$file_name',
      `format_cby` = '$frm_cby',
      `format_cby_dept` = '$frm_cby_dept',
      `format_cby_desg` = '$frm_cby_desg',
      `stage` = '0',
      `app_status`='0',
      `approve_by`=''
    WHERE `id` = '$update_id'";

    $sql = mysqli_query($con, $update_query);

    mysqli_query($con, "UPDATE `raise_format_control_history` SET app_status='98' WHERE prjm_id='$update_id' AND (app_status = 2 OR app_status = 99)");

    if($sql){
     //=========Work Flow Notification============
      $created_on   = date('Y-m-d H:i:s');
      $page_url     = "mng_format_control/all_format_control_list.php?lo_type=pending";
      $menuid       = getMenuById($con,$page_url);
      $sessionid    = $_SESSION['ERP_SESS_ID'];
      $eqcr= "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
      $efqcr           = mysqli_query($con, $eqcr);
      $egqcr           = mysqli_fetch_object($efqcr);
      $created_by      = $egqcr->fullname;

      $stat = 0;
      $stage_no = 0;
      $table = "raise_format_control_history";
      $fieldname = "rfc_id";
      $refid = $update_id;
      $refcolmn = "app_status";
      $getfield = "stage_remark";
      $empid = $sessionid;
      $deptid = getdeptid($con, $empid);
      $approver_array = array();
      $project_id = $project_name;
      $subproj_id = $sp_name;
      $request_amount ='';
      $hstg_nm = "stage_no";
      $dtlsapprovercol = "approve_by";
      
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol);

      $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT mstr_type_value FROM `master_type_dtls` WHERE id = '$frm_name'"));
      $fcn=$upfetch->mstr_type_value;
                       
      $notificationmsg = "Format Name:- ". $fcn ."(".$version_name.") is Updated By ".$_SESSION['ERP_SESS_FULLNAME'] ." and Waiting for 1st Stage Approval on your side."; //notification msg
       $message        = $remark;
       $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

      mysqli_query($con,"INSERT INTO `raise_format_control_history`(`rfc_id`,`approve_by`,`app_status`, `stage_no`, `dtlmsg`, `stage_remark`, `approve_date`,`ip_add`) VALUES ('$update_id','$sessionid','0','0','$message','Update','$created_on','$ip_address')");

       saveNotice($con, $update_id, "Format Control", '',"mng_format_control/all_format_control_list.php?lo_type=pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);
       //=========Work Flow Notification============

       echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Format Control',
                        text: 'Successfully Updated!',
                        icon: 'success',
                        confirmButtonColor: '#449d44'
                    }).then(function() {
                        window.location.replace('all_format_control_list.php?lo_type=user_all');
                    });
                });
            </script>";
    } else {
      // Error handling
      echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Error',
                        text: 'Error creating records. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#d33'
                    }).then(function() {
                        window.history.back();
                    });
                });
            </script>";
    }    

}
?>

<title><?php if(isset($_GET['id'])) { echo "Update Format control"; } else { echo "Add Format control" ;} ?></title>
 <style type="text/css">
   #page-wrapper {
      overflow: hidden;
  }
  .error {
      border: 1px solid red;
      }
  .size_td{
      width: 10% !important;
    }
  .size_table{
      width: 50% !important;
    }
</style>
<script>
  $(document).ready(function () {
    $("#adtsbmt").click(function () {
      var frm_name = $("#frm_name").val();
      var frm_cby = $("#frm_cby").val();
      var used_deptnm = $("#used_deptnm").val();
      var description = $("#description").val();
      var attachments = $("#att_frm_cntl").get(0).files;
      var remark = $("#remark").val();
      var old_att = $("#att").val();

      // Reset borders
      $('#frm_name, #frm_cby, #used_deptnm, #description, #att_frm_cntl').css("border", "1px solid #D3D3D3");

      if (frm_name === '') {
        alert("Please select the Format Name");
        $('#frm_name').css("border", "1px solid #ec1313").focus();
        return false;
      }

      if (frm_cby === '') {
        alert("Please select who created the Format");
        $('#frm_cby').css("border", "1px solid #ec1313").focus();
        return false;
      }

      if (used_deptnm == null || used_deptnm.length === 0) {
        alert("Please select department(s) that will use this format");
        $('#used_deptnm').css("border", "1px solid #ec1313").focus();
        return false;
      }

      if (description === '') {
        alert("Please enter the description");
        $('#description').css("border", "1px solid #ec1313").focus();
        return false;
      }

      if (attachments.length === 0 && old_att === '') {
        alert("Please upload at least one attachment");
        $('#att_frm_cntl').css("border", "1px solid #ec1313").focus();
        return false;
      }

      if (remark === '') {
        alert("Please Enter Remark");
        $('#remark').css("border", "1px solid #ec1313").focus();
        return false;
      }

      return true;
    });
  });
</script>

<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center"><?php if (isset($_GET['id'])){ echo "UPDATE"; }else{echo "ADD";} ?> FORMAT CONTROL
               <span class="float-right list_icon mt-1">
                 <a href="" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
              </span>
            </h4>
         </div>
      </div>
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="panel panel-default">
             <div class="panel-body p-1">
                <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-2">
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group">
                         <label for="adt_date">CREATED BY</label>
                            <input type="text" name="cby_name" class="form-control cby_name" id="cby_name" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" readonly>
                            <input type="hidden" name="cby" class="form-control cby" id="cby" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>" readonly>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group">
                         <label for="adt_date">CREATOR DEPTARMENT</label>
                        	<?php 
                        		$createdby = $_SESSION['ERP_SESS_ID']; 
                        		$deptid = getdeptid($con, $createdby);
                        		$result = mysqli_query($con,"SELECT id,dept_name FROM hr_department where id='$deptid' ");
                            $row1 = mysqli_fetch_object($result);
                        	?>
                          <input type="text" name="cby_dept_name" class="form-control cby_dept_name" id="cby_dept_name" value="<?php echo $row1->dept_name; ?>" readonly>
                          <input type="hidden" name="cby_dept" class="form-control cby_dept" id="cby_dept" value="<?php echo $deptid; ?>" readonly>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="frm_name">FORMAT NAME</label>
                        <select name="frm_name" class="form-control select2" id="frm_name" required>
                          <option value="">--select--</option>
                          <?php
                            $query = "SELECT x.id,x.mstr_type_value FROM master_type_dtls x,master_type y WHERE x.parent_id = y.id AND y.mstr_type='FORMAT CONTROL' ORDER BY mstr_type_value ASC";
                            $result = mysqli_query($con, $query);

                            $frm_name = isset($fetch->format_name) ? $fetch->format_name : ''; // safe fallback

                            while ($row = mysqli_fetch_assoc($result)) {
                              $id = $row['id'];
                              $selected = ($id == $frm_name) ? 'selected' : '';
                              $formatName = $row['mstr_type_value'];
                              echo "<option value='$id' $selected>$formatName</option>";
                            }
                          ?>
                        </select>
                      </div>
                    </div>

                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group" id="emp_id_err">
                        <label for="frm_cby">FORMAT CREATED BY</label>
                        <select name="frm_cby" id="frm_cby" class="form-control select2" onchange="emp_dtls();" required>
                          <option value="">--Select--</option>
                          <?php          
                            $sql="SELECT x.ref_id, x.position, y.id, y.fullname AS name,y.designation,y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.status = '1' UNION SELECT x.ref_id, x.position, y.id, y.fullname AS name,y.designation, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.status = '1' ORDER BY name ASC";
                            $query=mysqli_query($con,$sql);
                            while($data=mysqli_fetch_object($query)){
                              if ($data->id == '0') {
                                $optionName = "Other";
                              } else {
                                $optionName = $data->name . " (" . $data->dept_name . ", " . $data->designation . ")";
                              }
                              $selected = ($data->id == $frm_cby) ? 'selected' : '';
                          ?>
                              <option value="<?php echo $data->id; ?>" <?php echo $selected; ?>> <?php echo $optionName; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>

                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="dept">FORMAT CREATOR DEPTMENT</label>
                        <select name="frm_cby_dept" id="frm_cby_dept" class="form-control" value="" readonly></select>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="emp_id">FORMAT CREATOR DESIGNATION</label>
                        <input type="text" name="frm_cby_desg" id="frm_cby_desg" class="form-control" placeholder="Enter Designation" value=""   readonly>
                      </div>
                    </div>

                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="used_deptnm">FORMAT TO BE USED BY DEPT</label>
                        <select name="used_deptnm[]" class="form-control select2" id="used_deptnm" required multiple>
                          <?php
                            $sql = "SELECT id, dept_name FROM hr_department ORDER BY dept_name ASC";
                            $result = mysqli_query($con, $sql);

                            $used_deptnm_id = isset($fetch->format_used_dept) ? explode(',', $fetch->format_used_dept) : [];

                            while ($row1 = mysqli_fetch_object($result)) {
                              $selected = in_array($row1->id, $used_deptnm_id) ? 'selected' : '';
                              echo '<option value="' . $row1->id . '" ' . $selected . '>' . $row1->dept_name . '</option>';
                            }
                          ?>
                        </select>
                      </div>
                    </div>


                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="des">DESCRIPTION</label>
                        <textarea class="form-control" name="description" id="description" placeholder="Brifly describe about the audit" autocomplete="off" required><?php if (isset($_GET['id'])){ echo $fetch->description; } ?></textarea>
                      </div>
                    </div>

                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="att_frm_cntl">ATTACHMENT</label>
                        <input type="file" class="form-control" name="att_frm_cntl[]" id="att_frm_cntl" multiple>
                        
                        <?php
                        if (isset($_GET['id'])) {
                          $attachments = explode(',', $fetch->attachment);
                          foreach ($attachments as $attachment) {
                            $attachment = trim($attachment);
                            if (!empty($attachment)) {
                              echo '<a href="uploads/' . htmlspecialchars($attachment) . '" target="_blank">' . htmlspecialchars($attachment) . '</a> , ';
                            }
                          }
                        }
                        ?>
                        
                        <input type="hidden" name="att[]" id="att" value="<?php echo htmlspecialchars($fetch->attachment); ?>">
                      </div>
                    </div>

                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="remark">Remarks </label>
                        <textarea name="remark" id="remark" class="form-control" rows="2" placeholder="" ></textarea>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-1">
                    <div class="pull-right">
                       <input type="submit" name="<?php if (isset($_GET['id'])){ echo "upadtsbmt"; }else{echo "adtsbmt";} ?>" value="<?php if (isset($_GET['id'])){ echo "UPDATE"; }else{echo "ADD";} ?>" id="adtsbmt" class="btn btn-success">   
                    </div>
                  </div>
                </form>
             </div>
          </div>
        </div>
      </div>

   </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>

<script type="text/javascript">
    $('.adt_date').datetimepicker({
      allowInputToggle: true,
      showClose: true,
      showClear: true,
      showTodayButton: true,
      format:'DD-MM-YYYY',
      icons: {
         time:'fa-sharp fa-solid fa-alarm-clock',
         date:'fa-duotone fa-trash-can',
         up:'fa fa-chevron-up',
         down:'fa fa-chevron-down',
         previous:'fa fa-chevron-left',
         next:'fa fa-chevron-right',
         today:'fa fa-chevron-up',
         clear:'fa fa-trash',
         close:'fa fa-close'
      },
    });

    // $(document).ready(function() {
    //   $('#resp').select2({
    //     placeholder: "Responsible Persons", // Placeholder text
    //     allowClear: true // Allows clearing the selection
    //   });
    // });


    $(document).ready(function() {
      if ($('#frm_cby').val()) {
        emp_dtls();
      }
    });

    function emp_dtls() {
      var frm_cby = $("#frm_cby").val();
      if (frm_cby != '') {
        $.ajax({
          url: "get_emp_details.php",
          data: { emp: frm_cby },
          type: 'POST',
          dataType: 'json', 
          success: function(data) {
            $("#frm_cby_dept").html('<option value="' + data.department_id + '">' + data.dept_name + '</option>');
            $("#frm_cby_desg").val(data.designation);
          }
        });
      }
    }

</script>

<script>
  $(document).ready(function () {
    $('#frm_name').on('change', function () {
      let formatName = $(this).val();
      const id = '<?php echo isset($_GET["id"]) ? intval($_GET["id"]) : 0; ?>';
      if (formatName !== '') {
        $.post('check_format_name.php', { format_name: formatName,id:id }, function (data) {
          if (data.trim() === 'exists') {
            alert('This Format Name already exists. Please wait until it is Approved or Rejected.');
            $('#frm_name').val(null).trigger('change'); // Reset Select2 value
          }
        });
      }
    });
  });
</script>
