<?php

require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');

$msg = '';
// echo "<pre>"; print_r($_POST);exit;
if ($_POST['action'] === 'usrsbmt') {
    $organisation  = mysqli_real_escape_string($con, $_POST['organisation']);
    $description   = mysqli_real_escape_string($con, $_POST['description']);
    $cin_no        = mysqli_real_escape_string($con, $_POST['cin_no']);   
    $org_cd        = mysqli_real_escape_string($con, $_POST['cd_no']);    
    $created_by    = $_SESSION['ERP_SESS_ID'];
    
   
    $org_type      = isset($_POST['org_type']) ? mysqli_real_escape_string($con, $_POST['org_type']) : 'primary';
    $parent_org_id = isset($_POST['parent_org_id']) && $_POST['parent_org_id'] != '' ? (int)$_POST['parent_org_id'] : NULL;
    $effective_from = isset($_POST['effective_from']) && $_POST['effective_from'] != '' ? mysqli_real_escape_string($con, $_POST['effective_from']) : NULL;

   
    $parent_val = ($parent_org_id !== NULL) ? $parent_org_id : 'NULL';
    $eff_val    = ($effective_from !== NULL) ? "'$effective_from'" : 'NULL';
    
    $checkQuery  = "SELECT `id` FROM `prj_organisation` WHERE `organisation` LIKE '$organisation'";
    $checkResult = mysqli_query($con, $checkQuery);
    $rowcount    = mysqli_num_rows($checkResult);

    if ($rowcount > 0) {
        echo 2;     
    } else {
        // Handle "Letter Head Image" file upload
        if ($_FILES['fa_id_pic']['name'] != '') {
            $allowedExtensions = ['jpg', 'jpeg', 'png'];
            $fileExtension     = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_EXTENSION);

            if (in_array(strtolower($fileExtension), $allowedExtensions)) {
                $fname  = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_FILENAME);
                $fa_id  = $fname . '-' . time() . rand(1000, 9999) . '.' . $fileExtension;
                $faupl  = move_uploaded_file($_FILES["fa_id_pic"]["tmp_name"], '../photo_id/' . $fa_id);
            } else {
                $msg = "Invalid image format for Letter Head Image. Please upload a JPG, JPEG, or PNG file.";
            }
        } else {
            $fa_id = '';
        }

        // Handle "Stamp Image" file upload
        if ($_FILES['stmp_id_pic']['name'] != '') {
            $allowedExtensions = ['jpg', 'jpeg', 'png'];
            $fileExtension     = pathinfo($_FILES['stmp_id_pic']['name'], PATHINFO_EXTENSION);

            if (in_array(strtolower($fileExtension), $allowedExtensions)) {
                $fname   = pathinfo($_FILES['stmp_id_pic']['name'], PATHINFO_FILENAME);
                $stmp_id = $fname . '-' . time() . rand(1000, 9999) . '.' . $fileExtension;
                $stmpupl = move_uploaded_file($_FILES["stmp_id_pic"]["tmp_name"], '../photo_id/' . $stmp_id);
            } else {
                $msg = "Invalid image format for Stamp Image. Please upload a JPG, JPEG, or PNG file.";
            }
        } else {
            $stmp_id = '';
        }

        $created_on = date('Y-m-d H:i:s');

        // *** FIXED INSERT QUERY — $parent_val and $eff_val now properly defined ***
        $insquery = "INSERT INTO `prj_organisation` 
                        (`organisation`, `org_cd`, `description`, `cin_no`, `ltrhead_image`, `stmp_id_pic`, 
                         `org_type`, `parent_org_id`, `effective_from`, `created_on`, `created_by`, `status`, `stage_no`) 
                     VALUES 
                        ('$organisation', '$org_cd', '$description', '$cin_no', '$fa_id', '$stmp_id', 
                         '$org_type', $parent_val, $eff_val, '$created_on', '$created_by', '0', '0')";

        $sql = mysqli_query($con, $insquery); 

        if ($sql) {
            $created_on      = date('Y-m-d H:i:s');
            $last_inserted_id = mysqli_insert_id($con);
            $ip_address      = $_SERVER['REMOTE_ADDR'];

            $historyInsertQuery = "INSERT INTO `prj_organization_history_details`
                                    (`parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address`) 
                                   VALUES 
                                    ('$last_inserted_id', 'Request Raised', '0', '$created_on', '$created_by', 'Raised', '0', '0000-00-00', '0', '$ip_address')";
            $historySql = mysqli_query($con, $historyInsertQuery);

            $menuurl    = "master_fin/mngorganization/mngorg.php";
            $menuid     = getMenuById($con, $menuurl);
            $empid      = $created_by;
            $dept_id    = getdeptid($con, $empid);
            $stage_no   = '0';
            $status     = '0';
            $employeeid = getapprover($con, $menuid, $stage_no, $status, "", "", $dept_id, "");
            $status_type = "Added";
            $last_id    = '';
            $page_url   = "master_fin/mngorganization/mngorg.php";
            $notmsg     = "Orgnization Name :" . $organisation . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval";   
            sendWfnotification($con, $notmsg, $last_id, "Manage Orgnization Details", '', '', $employeeid, $page_url, $created_by);

            echo "1"; // Success
        } else {
            echo "3"; // Error
        }  
    }
}
?>