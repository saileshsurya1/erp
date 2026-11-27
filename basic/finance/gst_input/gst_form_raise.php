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
$sub_module      = "Gst Input Upload";
$sub_sub_module  = "N/A";
$sub_sub_module2 = "N/A";
$sessionid       = $_SESSION['ERP_SESS_ID'];
$ip_address      = $_SERVER['REMOTE_ADDR'];


////////////////////////////////////////////////////////////
// Fetch main employee and clearance data
$result = mysqli_query($con, "SELECT 
            x.*, x.id AS gst_inout_id, o.organisation, sname 
        FROM fin_gst_inout x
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


function getPrjSubprj($con, $empid)
{
    $sql = mysqli_query($con, "SELECT  x.prj_id, x.subprj_id 
        FROM hr_employee_service_register x 
        JOIN mstr_emp y ON x.emp_name = y.id 
        WHERE x.ref_id = 0 AND y.status = '1' AND y.id = '$empid'
        UNION 
        SELECT  x.prj_id, x.subprj_id 
        FROM hr_employee_service_register x 
        JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id 
        WHERE x.ref_id <> 0 AND y.status = '1' AND y.id = '$empid'");

    if ($sql && mysqli_num_rows($sql) > 0) {
        return mysqli_fetch_assoc($sql);
    }

    return null; //  important
}
$created_by = $_SESSION['ERP_SESS_ID'];
$data       = getPrjSubprj($con, $created_by);

$project_id    = $data['prj_id'];
$subproject_id = $data['subprj_id'];


//========================================================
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
    $project     = mysqli_real_escape_string($con, $_POST['project']);
    $sub_proj    = mysqli_real_escape_string($con, $_POST['sub_proj']);
    $created_by  = $_SESSION['ERP_SESS_ID'];

    $excel_file  = '';
    $attachment  = '';

    $gst_id = mysqli_real_escape_string($con, $_POST['gst_no']);
    // Fetch GST number
    $getGst = mysqli_query($con, "SELECT gst_no FROM pur_address WHERE gst_no = '$gst_id'");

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
        $sql_main = "INSERT INTO fin_gst_inout  
            (gst_no,type, org_id, project_id, subproject_id, state_id, msg, excel_file, attachment, created_by, created_on) 
            VALUES 
            ('$gst_no','1', '$org_id','$project', '$sub_proj', '$state_id', '$remark', '$excel_file', '$attachment', '$created_by', NOW())";
        if (!mysqli_query($con, $sql_main)) {
            throw new Exception("Main table insert failed: " . mysqli_error($con));
        }
        $main_id = mysqli_insert_id($con); 

        // ...  .................................//

        if (isset($_POST['excel_rows_json'])) {
            $rows = json_decode($_POST['excel_rows_json'], true);
            
            if (!empty($rows)) {
                foreach ($rows as $row) {
                    // Sanitize all inputs from the row
                    $gstin          = mysqli_real_escape_string($con, $row['GSTIN of supplier']);
                    $trade_name     = mysqli_real_escape_string($con, $row['Trade/Legal name']);
                    $inv_no         = mysqli_real_escape_string($con, $row['Invoice number']);
                    $inv_type       = mysqli_real_escape_string($con, $row['Invoice type']);
                    $inv_value      = mysqli_real_escape_string($con, $row['Invoice Value(₹)']);
                    $pos            = mysqli_real_escape_string($con, $row['Place of supply']);
                    $rev_charge     = mysqli_real_escape_string($con, $row['Supply Attract Reverse Charge']);
                    $taxable_val    = mysqli_real_escape_string($con, $row['Taxable Value (₹)']);
                    $igst           = mysqli_real_escape_string($con, $row['Integrated Tax(₹)']);
                    $cgst           = mysqli_real_escape_string($con, $row['Central Tax(₹)']);
                    $sgst           = mysqli_real_escape_string($con, $row['State/UT Tax(₹)']);
                    $cess           = mysqli_real_escape_string($con, $row['Cess(₹)']);
                    $period         = mysqli_real_escape_string($con, $row['GSTR-1/1A/IFF/GSTR-5 Period']);
                    $itc            = mysqli_real_escape_string($con, $row['ITC Availability']);
                    $reason         = mysqli_real_escape_string($con, $row['Reason']);
                    $tax_rate       = mysqli_real_escape_string($con, $row['Applicable % of Tax Rate']);
                    $source         = mysqli_real_escape_string($con, $row['Source']);
                    $irn            = mysqli_real_escape_string($con, $row['IRN']);
                    $inv_date       = date('Y-m-d', strtotime($row['Invoice Date']));
                    $filing_date    = date('Y-m-d', strtotime($row['GSTR-1/1A/IFF/GSTR-5 Filing Date']));
                    // $irn_date       = date('Y-m-d', strtotime($row['IRN Date']));
                    $irn_date      = !empty(trim($row['IRN Date']))? date('Y-m-d', strtotime($row['IRN Date'])): NULL;


                    ///duplicate check 
                    //ADD HERE
                    $check_sql = "SELECT id FROM fin_gst_inout_bulkupl 
                                WHERE invoice_date = '$inv_date'
                                AND trade_legal_name = '$trade_name'
                                AND invoice_number = '$inv_no'";

                    $check_result = mysqli_query($con, $check_sql);

                    if (mysqli_num_rows($check_result) > 0) {
                        throw new Exception("Duplicate entry found for Invoice No: $inv_no (Trade: $trade_name, Date: $inv_date)");
                    }

                   

                    $sql_item = "INSERT INTO fin_gst_inout_bulkupl (
                        gst_inout_id, gstin_of_supplier, trade_legal_name, invoice_number, invoice_type, 
                        invoice_date, invoice_value, place_of_supply, reverse_charge, 
                        taxable_value, igst, cgst, sgst, cess, 
                        return_period, filing_date, itc_availability, reason, 
                        tax_rate, source, irn, irn_date,created_on, created_by
                    ) VALUES (
                        '$main_id', '$gstin', '$trade_name', '$inv_no', '$inv_type',
                        '$inv_date', '$inv_value', '$pos', '$rev_charge',
                        '$taxable_val', '$igst', '$cgst', '$sgst', '$cess',
                        '$period', '$filing_date', '$itc', '$reason',
                        '$tax_rate', '$source', '$irn', '$irn_date',NOW(),'$created_by'
                    )";

                    if (!mysqli_query($con, $sql_item)) {
                        throw new Exception("Item insert failed at Invoice $inv_no: " . mysqli_error($con));
                    }
                }
            }
        }

        // ... ............................................... ........//


        $req_no = 'GST' . str_pad($main_id, 4, '0', STR_PAD_LEFT);
        $update_sql = "UPDATE fin_gst_inout  
                    SET req_no = '$req_no' 
                    WHERE id = '$main_id'";

        if (!mysqli_query($con, $update_sql)) {
            throw new Exception("req_no code update failed: " . mysqli_error($con));
        }
        
        ///////////////////////////////////
        $created_on      = date('Y-m-d H:i:s');
        $page_url        = "finance/gst_input/all_gst_inout_list.php?lo_type=pending";
        $menuid          = getMenuById($con,$page_url);
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = 0;
        $stage_no        = 0;
        $datefomat       = getdateformat($con); //D-M-Y
        //  $dts = date($datefomat, strtotime($dt));
        $table           = "fin_gst_inout_approval";
        $fieldname       = "gst_inout_id";
        $refid           = $main_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $created_by;
        $deptid          = getdeptid($con, $empid);       
        $approver_array  = array();
        $project_id      = $project_id;
        $subproj_id      = $sub_proj;
        $organization_id = $org_id;
        $request_amount  = '';
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        
        $group_id_nm = "group_id";
        $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $table, $where);

        $employeeid   = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
                        
        $notificationmsg = "Gst Input Upload Request For (Request Number: ".$req_no.") Created By  ".$_SESSION['ERP_SESS_FULLNAME'] ." is Waiting for 1st Stage Approval on your side."; 
        $message        = $remark;
        $ip_address     = $_SERVER['REMOTE_ADDR']; //-ip address

        mysqli_query($con, "UPDATE `fin_gst_inout` SET `gst_stage_no` = '0',`gst_appr_status`='0' WHERE `id`='$main_id'");
        mysqli_query($con, "INSERT INTO `fin_gst_inout_approval`(`gst_inout_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`,`group_id`) VALUES ('$main_id','$sessionid','0','0','$message','Raised','$created_on','$ip_address','1')");  
                  
        saveNotice($con, $main_id, "Gst Input Upload Details", '',"finance/gst_input/all_gst_inout_list.php?lo_type=pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);

        $sts_dtls = "Raised"; 
        $module_dtls = "finance/gst_input/gstinout_view.php?id=" . $main_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        /////////////////////
        mysqli_commit($con);

        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Success!',
                text: 'Gst Input Upload Details Inserted Successfully!',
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

        $old_attachment = '';
        $old_excel      = '';

        $getOld = mysqli_query($con, "SELECT attachment, excel_file 
                                    FROM fin_gst_inout 
                                    WHERE id = '$id'");

        if ($rowOld = mysqli_fetch_object($getOld)) {
            $old_attachment = $rowOld->attachment;
            $old_excel      = $rowOld->excel_file;
        }

        if (!empty($attachment)) {
            if (!empty($old_attachment)) {
                $oldPath = __DIR__ . "/uploads/attachment/" . $old_attachment;

                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $attachment_sql = "'$attachment'";
        } else {
            $attachment_sql = "attachment";
        }

        /* ================= DELETE OLD EXCEL ================= */
        if (!empty($excel_file)) {
            if (!empty($old_excel)) {
                $oldExcelPath = __DIR__ . "/uploads/excel/" . $old_excel;
                if (file_exists($oldExcelPath)) {
                    unlink($oldExcelPath);
                }
            }
            $excel_sql = "'$excel_file'";
        } else {
            $excel_sql = "excel_file";
        }
            ///=====================================================================
          $updateMain = "UPDATE fin_gst_inout SET
                gst_no      = '$gst_no',
                org_id      = '$org_id',
                state_id    = '$state_id',
                msg         = '$remark',
                excel_file  = $excel_sql,
                attachment  = $attachment_sql,
                created_by  = '$created_by',
                created_on  = NOW()
            WHERE id = '$id'";

        
          if (!mysqli_query($con, $updateMain)) {
              throw new Exception("Update failed: " . mysqli_error($con));
          }
           $last_id =$id;
            if (!empty($_POST['excel_rows_json'])) {
                $delete_sql = "DELETE FROM fin_gst_inout_bulkupl WHERE gst_inout_id = '$id'";
                    if (!mysqli_query($con, $delete_sql)) {
                        throw new Exception("Failed to delete old GST details: " . mysqli_error($con));
                    }
                /********************************  insert new excel data ************/
                if (isset($_POST['excel_rows_json'])) {
                    $rows = json_decode($_POST['excel_rows_json'], true);

                    if (!empty($rows)) {
                        foreach ($rows as $row) {

                            $gstin          = mysqli_real_escape_string($con, $row['GSTIN of supplier']);
                            $trade_name     = mysqli_real_escape_string($con, $row['Trade/Legal name']);
                            $inv_no         = mysqli_real_escape_string($con, $row['Invoice number']);
                            $inv_type       = mysqli_real_escape_string($con, $row['Invoice type']);
                            $inv_value      = mysqli_real_escape_string($con, $row['Invoice Value(₹)']);
                            $pos            = mysqli_real_escape_string($con, $row['Place of supply']);
                            $rev_charge     = mysqli_real_escape_string($con, $row['Supply Attract Reverse Charge']);
                            $taxable_val    = mysqli_real_escape_string($con, $row['Taxable Value (₹)']);
                            $igst           = mysqli_real_escape_string($con, $row['Integrated Tax(₹)']);
                            $cgst           = mysqli_real_escape_string($con, $row['Central Tax(₹)']);
                            $sgst           = mysqli_real_escape_string($con, $row['State/UT Tax(₹)']);
                            $cess           = mysqli_real_escape_string($con, $row['Cess(₹)']);
                            $period         = mysqli_real_escape_string($con, $row['GSTR-1/1A/IFF/GSTR-5 Period']);
                            $itc            = mysqli_real_escape_string($con, $row['ITC Availability']);
                            $reason         = mysqli_real_escape_string($con, $row['Reason']);
                            $tax_rate       = mysqli_real_escape_string($con, $row['Applicable % of Tax Rate']);
                            $source         = mysqli_real_escape_string($con, $row['Source']);
                            $irn            = mysqli_real_escape_string($con, $row['IRN']);

                            $inv_date    = (!empty($row['Invoice Date'])) ? date('Y-m-d', strtotime($row['Invoice Date'])) : NULL;
                            $filing_date = (!empty($row['GSTR-1/1A/IFF/GSTR-5 Filing Date'])) ? date('Y-m-d', strtotime($row['GSTR-1/1A/IFF/GSTR-5 Filing Date'])) : NULL;
                            $irn_date    = (!empty($row['IRN Date'])) ? date('Y-m-d', strtotime($row['IRN Date'])) : NULL;

                        
                            $sql_item = "INSERT INTO fin_gst_inout_bulkupl (
                                gst_inout_id, gstin_of_supplier, trade_legal_name, invoice_number, invoice_type, 
                                invoice_date, invoice_value, place_of_supply, reverse_charge, 
                                taxable_value, igst, cgst, sgst, cess, 
                                return_period, filing_date, itc_availability, reason, 
                                tax_rate, source, irn, irn_date
                            ) VALUES (
                                '$last_id', '$gstin', '$trade_name', '$inv_no', '$inv_type',
                                '$inv_date', '$inv_value', '$pos', '$rev_charge',
                                '$taxable_val', '$igst', '$cgst', '$sgst', '$cess',
                                '$period', '$filing_date', '$itc', '$reason',
                                '$tax_rate', '$source', '$irn', '$irn_date'
                            )";

                            if (!mysqli_query($con, $sql_item)) {
                                throw new Exception("Insert failed at Invoice $inv_no: " . mysqli_error($con));
                            }
                        }
                    }
                }
            }

          ////////////////////////
            $created_on      = date('Y-m-d H:i:s');
            $page_url        ="finance/gst_input/all_gst_inout_list.php?lo_type=pending";
            $menuid          = getMenuById($con,$page_url);
            $sessionid       = $_SESSION['ERP_SESS_ID'];
            $stat            = 0;
            $stage_no        = 0;
            $datefomat       = getdateformat($con); //D-M-Y
            $table           = "fin_gst_inout_approval";
            $fieldname       = "gst_inout_id";
            $refid           = $last_id;
            $refcolmn        = "appr_status";
            $getfield        = "stage_remark";
            $empid           = $created_by;
            $deptid          = getdeptid($con, $empid);
            $approver_array  = array();
            $project_id      = $project_id;
            $subproj_id      = $sub_proj;
            $organization_id = $org_id;
            $request_amount  = '';
            $hstg_nm         = "stage_no";
            $dtlsapprovercol = "act_prsn";
            

            $group_id_nm = "group_id";
            $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
            $group_id = getDbResult($con, $group_id_nm, $table, $where);

        
          $employeeid   = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
                  
          $notificationmsg = "Gst Input Upload Request For (Request Number: ".$req_no.")Updated By".$_SESSION['ERP_SESS_FULLNAME'] ." is Waiting for 1st Stage Approval on your side."; 
          $message         = $remark;
          $ip_address      = $_SERVER['REMOTE_ADDR']; 

          mysqli_query($con, "UPDATE fin_gst_inout_approval SET `appr_status`='94' WHERE `gst_inout_id`='$id' AND (`appr_status` = 2 OR `appr_status` = 99)");          
          mysqli_query($con, "UPDATE fin_gst_inout SET gst_stage_no = '0',gst_appr_status='0',gst_approve_by='' WHERE id='$last_id'");

          $stage_remark =  'Updated';
                  
          mysqli_query($con, "INSERT INTO `fin_gst_inout_approval`(`gst_inout_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`,`group_id`) VALUES ('$last_id','$sessionid','0','0','$message','$stage_remark','$created_on','$ip_address','1')");  
   
          saveNotice($con, $last_id, "Gst Input Upload  Details", '',"finance/gst_input/all_gst_inout_list.php?lo_type=pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);

          $sts_dtls = "Updated"; 
          $module_dtls = "finance/gst_input/gstinout_view.php?id=" . $last_id;
          storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        // /////////////////////////
        mysqli_commit($con);
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Success!',
                text: 'Gst Input Upload Details Updated successfully!',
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


$orgNames = [];

$query = "SELECT organisation FROM prj_organisation";
$result = mysqli_query($con, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $orgNames[] = strtoupper(trim($row['organisation']));
}
// echo "<pre>";
// print_r($orgNames);
// echo "</pre>";
// exit;

?>

<!-- <link rel="stylesheet" type="text/css" href="patty.css" > -->
<title>Gst Input : Suryam</title>
<link rel="stylesheet" type="text/css" href="list.css">
<div id="page-wrapper" class="container-fluid mt-1">
  <form name="form" id="formsubmit" method="post" enctype="multipart/form-data">
    <div class="col-lg-12 text-center rounded bg-success p-1">
        <h4 class="form-header-title"></i><?php echo $editMode ? 'Edit Gst Input Form' : 'Gst Input Raise Form'; ?></h4>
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
                            echo '<option value="'.$row['gst_no'].'" '.$selected.'>'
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
                <div class="col-lg-3 col-md-8 col-sm-12 form-group" style="position:relative;">
                    <label style="margin-top:8px; display:block;">Upload Excel File <span class="required-star">*</span>
                        <a href="Gst_Sample_Excel.xlsx" download class="text-primary" style="margin-left:10px; font-size:12px;">
                            <i class="fa fa-download"></i> Download Sample Excel
                        </a>
                    </label>
                    <div style="color:red; font-weight:bold; font-size:12px; margin-bottom:4px;">
                        Note: Date format in Excel must be DD-MM-YYYY.
                    </div>
                    <?php if (!$editMode) : ?>  
                    <div class="mb-1">
                        <a href="javascript:void(0);" onclick="showInstructions()"  style="font-size:12px; color:#007bff;">📘 View Full Instructions</a>
                    </div>
                    <?php endif; ?>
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
                    <textarea name="remark" id="remark" class="form-control"rows="4"  placeholder="Enter remark..."></textarea>
                </div>
                <input type="hidden" name="state_id" id="state_id" value="<?= $fetch-> state_id ?>">
                <input type="hidden" name="org_id" id="org_id" value="<?= $fetch-> org_id ?>">
                <input type="hidden" name="project" value="<?= $project_id ?>">
                <input type="hidden" name="sub_proj" value="<?= $subproject_id ?>">
                <input type="hidden" id="is_edit" value="<?= $editMode ? 1 : 0 ?>">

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
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
    var prj_organisation = <?php echo json_encode($orgNames); ?>;
    //alert(prj_organisation);
</script>
<script src="gst_function.js"></script>
<script>
$(document).ready(function () {
    if ($('#gst_no').val() !== '') {
        $('#gst_no').trigger('change');
    }
});
$(document).ready(function () {
    $('#gst_no').on('change', function () {
        var gst_id = $(this).val();
        //alert(gst_id);
        if (gst_id !== '') {
            $.ajax({
                url: 'get_gst_details.php',
                type: 'POST',
                data: { gst_id: gst_id },
                success: function (response) {
                    //alert(response);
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
            $('#org_id').val('');
            $('#state_id').val('');
        }
    }); 
});

</script>
<script>
function highlightField(fieldId, isError) {
  const $field = $('#' + fieldId);
  const $select2Container = $field.next('.select2-container');
  const errorStyle = {'outline': '2px solid red','outline-offset': '-1px','box-shadow': '0 0 6px rgba(255, 0, 0, 0.6)','z-index': '999','position': 'relative' };
  const clearStyle = {'outline': '','outline-offset': '','box-shadow': '','z-index': '','position': ''};

  if ($select2Container.length > 0) {
    $select2Container.css(isError ? errorStyle : clearStyle);
  } else {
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
    
$(document).ready(function () {
var isEdit = $('#is_edit').val() == "1";

  // ─── Intercept form submit to validate Excel FIRST ───────────────────────
  $('#formsubmit').off('submit').on('submit', function (e) {
    e.preventDefault(); // always stop first

    // 1. Basic field validation
    var gst_no = $('#gst_no').val();
    var remark  = $('#remark').val().trim();

    highlightField('gst_no', false);
    highlightField('remark', false);

    if (!gst_no) {
      highlightField('gst_no', true);
      Swal.fire({
        icon: 'warning',
        title: '<span class="swal-title-red">Missing Information</span>',
        html:  '<span class="swal-bold-text">Please select a GST Number.</span>',
        confirmButtonColor: '#35551bff'
      });
      return false;
    }

    /* ── ORGANISATION VALIDATION ── */
    if (!org_id || !org_name || org_name === 'NA') {
        highlightField('org_name', true);
        Swal.fire({
            icon: 'warning',
            title: '<span class="swal-title-red">Organisation Missing</span>',
            html: '<span class="swal-bold-text">Organisation not found for selected GST Number.</span>',
            confirmButtonColor: '#35551bff'
        });

        return false;
    }


    /* ── STATE VALIDATION ── */
    if (!state_id || !state_name || state_name === 'NA') {
        highlightField('state_name', true);
        Swal.fire({
            icon: 'warning',
            title: '<span class="swal-title-red">State Missing</span>',
            html: '<span class="swal-bold-text">State not found for selected GST Number.</span>',
            confirmButtonColor: '#35551bff'
        });
        return false;
    }

    // 3. Excel is mandatory
    var excelInput = document.getElementById('excelfile');

    if (!isEdit && (!excelInput || excelInput.files.length === 0)) {
    Swal.fire({
        icon: 'warning',
        title: '<span class="swal-title-red">Missing Excel File</span>',
        html: '<span class="swal-bold-text">Please upload the Excel file before submitting.</span>',
        confirmButtonColor: '#35551bff'
    });
    highlightField('excelfile', true);
    return false;
    }

    if (isEdit && excelInput.files.length === 0) {
        this.submit();
        return;
    }

    // 4. Excel chosen — validate it first, then submit
    var file    = excelInput.files[0];
    var fileExt = file.name.split('.').pop().toLowerCase();

    if (isEdit && !['xls','xlsx'].includes(fileExt)) {
      Swal.fire({
        icon: 'error',
        title: 'Invalid Excel File',
        html:  '<b>Only .xls or .xlsx files are allowed for Excel upload.</b>',
        confirmButtonColor: '#35551bff'
      });
      excelInput.value = '';
      return false;
    }

    // 2. Attachment extension check
    var attchInput = document.getElementById('attchment');
    if (attchInput && attchInput.files.length > 0) {
      var attFile    = attchInput.files[0];
      var attAllowed = ['jpg','jpeg','png','pdf'];
      var attExt     = attFile.name.split('.').pop().toLowerCase();
      if (!attAllowed.includes(attExt)) {
        Swal.fire({
          icon: 'error',
          title: 'Invalid Attachment',
          html:  '<b>Only JPG, JPEG, PNG, PDF files are allowed for Attachment.</b>',
          confirmButtonColor: '#35551bff'
        });
        attchInput.value = '';
        return false;
      }
    }

    if (!remark) {
      highlightField('remark', true);
      Swal.fire({
        icon: 'warning',
        title: '<span class="swal-title-red">Missing Information</span>',
        html:  '<span class="swal-bold-text">Please enter a Message.</span>',
        confirmButtonColor: '#35551bff'
      });
      return false;
    }
    

    // Read and validate Excel
    var reader = new FileReader();
    var $form  = this;

    reader.onload = function (e) {
      try {
        var data     = e.target.result;
        var workbook = XLSX.read(data, { type: 'array' });

        if (!workbook.SheetNames.length) {
          Swal.fire({ icon: 'error', title: 'Empty Workbook', text: 'The Excel file contains no sheets.' });
          return;
        }

        var ws   = workbook.Sheets[workbook.SheetNames[0]];
        var json = XLSX.utils.sheet_to_json(ws, { defval: '', raw: true, range: 4  });

        // Remove completely blank rows
        json = json.filter(function(row) {
            return Object.values(row).some(function(cell) {return cell !== null &&cell !== undefined &&cell.toString().trim() !== '';
            });
        });

        if (!json.length) {
          Swal.fire({ icon: 'error', title: 'No Data', text: 'The Excel sheet has no data rows.' });
          return;
        }

        /* ─── HEADER VALIDATION ─── */
        
        var expectedHeaders = [
          'GSTIN of supplier', 'Trade/Legal name', 'Invoice number', 'Invoice type',
          'Invoice Date','Invoice Value(₹)','Place of supply','Supply Attract Reverse Charge',
          'Taxable Value (₹)', 'Integrated Tax(₹)', 'Central Tax(₹)','State/UT Tax(₹)',
          'Cess(₹)', 'GSTR-1/1A/IFF/GSTR-5 Period','GSTR-1/1A/IFF/GSTR-5 Filing Date',
          'ITC Availability', 'Reason','Applicable % of Tax Rate', 'Source',
          'IRN', 'IRN Date'
        ];

        function normalizeHeader(h) {
        return h.toString().trim().toLowerCase().replace(/\s+/g, ' ');
        }

        var expectedHeadersNormalized = expectedHeaders.map(normalizeHeader);

        var headerRow = json[0];
        var headers = Object.keys(headerRow).map(normalizeHeader);

        if (headers.length !== expectedHeadersNormalized.length) {
          Swal.fire({
            icon: 'error',
            title: 'Invalid Template',
            html: '<b>Invalid number of columns.</b><br><br>'
                + '<b>Expected:</b> ' + expectedHeadersNormalized.length + '<br>'
                + '<b>Found:</b> '    + headers.length + '<br><br>'
                + '<b>Expected Columns:</b><br>'
                + '<span style="color:green;">' + expectedHeadersNormalized.join(', ') + '</span>',
            confirmButtonColor: '#198754'
          });
          return;
        }

        for (var i = 0; i < expectedHeadersNormalized.length; i++) {
          if (headers[i] !== expectedHeadersNormalized[i]) {
            Swal.fire({
              icon: 'error',
              title: 'Header Mismatch',
              html: '<b>Column ' + (i+1) + ':</b> <span style="color:red;">"' + (headers[i]||'(blank)') + '"</span> is invalid.<br><br>'
                  + '<b>Expected Columns in Order:</b><br>'
                  + '<span style="color:green;">' + expectedHeadersNormalized.join(', ') + '</span>',
              confirmButtonColor: '#198754'
            });
            return;
          }
        }
        var colMap = {};
        headers.forEach(function(h, idx) {
          colMap[h] = Object.keys(headerRow)[idx];
        });

        /* ─── ROW-BY-ROW VALIDATION ─── */
        var seenInvoices = new Set();
        var valid        = true;

        try {
          json.forEach(function(row, idx) {
                var rowNum = idx + 2; 
                /***********  ── GSTIN ── ***********/
                const GSTIN_KEY = 'gstin of supplier';
                var gstin = validateGSTIN(row[colMap[GSTIN_KEY]], rowNum);
                row[colMap[GSTIN_KEY]] = gstin;
              
                /* ── TRADE / LEGAL NAME ── */
                var tradeName = validatetradeName(row[colMap['trade/legal name']],rowNum);
                row[colMap['trade/legal name']] = tradeName;

                /* ── INVOICE NUMBER ── */
                var inv = validateInvoiceNumber(row[colMap['invoice number']],rowNum);
                row[colMap['invoice number']] = inv;

                /* ── INVOICE TYPE ── */
                var invType = validateInvoiceType(row[colMap['invoice type']],rowNum);
                row[colMap['invoice type']] = invType;

                /* ── INVOICE DATE ── */
                var invDateRaw = row[colMap['invoice date']];
                var invDate = validateAndFormatDate(invDateRaw, rowNum, 'Invoice Date');
                row[colMap['invoice date']] = invDate;

                /* ── DUPLICATE CHECK ── */
                var key = (
                (invDate || '').toString().trim().toLowerCase() + '|' +
                (tradeName || '').toString().trim().toLowerCase() + '|' +
                (inv || '').toString().trim().toLowerCase()
                );

                if (seenInvoices.has(key)) {
                Swal.fire({
                    icon: 'error',
                    title: '<span style="font-size:20px;">Duplicate Entry Found</span>',
                    html: '<div style="font-size:16px;">'
                        + '<b>Duplicate record detected at row ' + rowNum + '.</b><br><br>'
                        + 'Invoice Date + Trade/Legal Name + Invoice Number must be unique.'
                        + '</div>',
                    confirmButtonColor: '#198754'
                });
                throw new Error('stop');
                }

                seenInvoices.add(key);

                /* ── INVOICE VALUE ── */
                var invValue = validateNumber(row[colMap['invoice value(₹)']], rowNum, 'Invoice Value');
                row[colMap['invoice value(₹)']] = invValue;

                /* ── PLACE OF SUPPLY ── */
                var pos = validatePlaceOfSupply(row[colMap['place of supply']],rowNum);
                row[colMap['place of supply']] = pos;

                /* ── SUPPLY ATTRACT REVERSE CHARGE ── */
                var reverseCharge = validatesupplyrevcharge(row[colMap['supply attract reverse charge']], rowNum, 'supply attract reverse charge');
                row[colMap['supply attract reverse charge']] = reverseCharge;

                /* ── TAXABLE VALUE ── */
               var taxable = validateNumber(row[colMap['taxable value (₹)']], rowNum, 'Taxable Value');
               row[colMap['taxable value (₹)']] = taxable;


                /* ── INTEGRATED TAX ── */
                var igst = validateOptionalNumber(row[colMap['integrated tax(₹)']], rowNum, 'Integrated Tax');
                row[colMap['integrated tax(₹)']] = igst;


                /* ── CENTRAL TAX ── */
                var cgst = validateOptionalNumber(row[colMap['central tax(₹)']], rowNum, 'Central Tax');
                row[colMap['central tax(₹)']] = cgst;


                /* ── STATE / UT TAX ── */
                var sgst = validateOptionalNumber(row[colMap['state/ut tax(₹)']], rowNum, 'State/UT Tax');
                row[colMap['state/ut tax(₹)']] = sgst;


                /* ── CESS ── */
                var cess = validateCessAmount(row[colMap['cess(₹)']], rowNum, 'Cess');
                row[colMap['cess(₹)']] = cess;

                /* ── GST BUSINESS VALIDATION ── */
                validateGSTAmounts(igst, cgst, sgst, rowNum);           

                /* ── RETURN PERIOD ── */
                var period = validateReturnPeriod(row[colMap['gstr-1/1a/iff/gstr-5 period']],rowNum);
                row[colMap['gstr-1/1a/iff/gstr-5 period']] = period;

                /* ── RETURN PERIOD vs INVOICE DATE VALIDATION ── */
                validateReturnPeriodAgainstInvoiceDate(invDate, period, rowNum);

                /* ── FILING DATE ── */
                var filingDateRaw = row[colMap['gstr-1/1a/iff/gstr-5 filing date']];
                var filingDate = validateAndFormatDate(filingDateRaw, rowNum, 'Filing Date');
                row[colMap['gstr-1/1a/iff/gstr-5 filing date']] = filingDate;

                /* ── ITC AVAILABILITY ── */
                var itc = validateITCAvailability(row[colMap['itc availability']], rowNum);
                 row[colMap['itc availability']] = itc;

                /* ── REASON ── */
                var reason = validateReason(row[colMap['reason']], rowNum);
                row[colMap['reason']] = reason;

                /* ── TAX RATE % ── */
                var taxRate = validateTaxRate(row[colMap['applicable % of tax rate']], rowNum, 'Applicable % of Tax Rate');
                row[colMap['applicable % of tax rate']] = taxRate;


                /* ── SOURCE ── */
                var source = validateSource(row[colMap['source']], rowNum);
                row[colMap['source']] = source;

                /* ── IRN ── */              
                var irn = validateIRN(row[colMap['irn']], rowNum);
                row[colMap['irn']] = irn;


                /* ── IRN DATE ── */
                var irnDateRaw = row[colMap['irn date']];
                var irnDate = validateIRNDate(irnDateRaw, rowNum, 'IRN Date');
                row[colMap['irn date']] = irnDate;

            }); 

        } catch(stopErr) {
          if (stopErr.message === 'stop') return; // validation failed, stay on page
          throw stopErr;
        }

        /* ─── ALL ROWS VALID — Confirm then Submit ─── */
        Swal.fire({
          icon: 'question',
          title: 'Confirm Submit',
          html: '<b>' + json.length + '</b> row(s) in Excel passed validation.<br>Proceed to submit?',
          showCancelButton:    true,
          confirmButtonText:   'Yes, Submit',
          cancelButtonText:    'Cancel',
          confirmButtonColor:  '#198754',
          cancelButtonColor:   '#dc3545'
        }).then(function(res) {
            if (res.isConfirmed) {

                $('#imprtsbmt').prop('disabled', true).text('Submitting...');
                
                $('<input>').attr({
                    type: 'hidden',
                    name: 'excel_rows_json',
                    value: JSON.stringify(json) // This sends the array of objects to PHP
                }).appendTo('#formsubmit');

                $('#formsubmit').off('submit');
                $form.submit();
            }
            });

      } catch (err) {
        console.error('Excel read error:', err);
        Swal.fire({ icon: 'error', title: 'File Error', text: 'Could not read the Excel file. Please check the format.' });
      }
    };

    reader.readAsArrayBuffer(file);
  }); // end form submit handler

}); // end document ready
</script>


