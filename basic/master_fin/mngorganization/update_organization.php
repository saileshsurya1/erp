<?php

require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');

$msg = '';
if (isset($_GET['id'])) {
    $id = $_GET['id']; // Assuming you have obtained the ID from the URL
    $query = "SELECT * FROM `prj_organisation` WHERE `id`='$id'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
}
if ($_POST['action'] === 'upusrsbmt') {
    $id = $_GET['id'];
    $organisation = mysqli_real_escape_string($con, $_POST['organisation']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $cin_no = mysqli_real_escape_string($con, $_POST['cin_no']);
    $parent_id = mysqli_real_escape_string($con, $_POST['parent_id']);
    $created_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    
    $fa_id = '';
    $sfa_id = '';

    if (!empty($_FILES['fa_id_pic']['name'])) {
        // Handle file upload for letterhead image
        $exto = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_EXTENSION);
        $fname = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_FILENAME);
        $fa_id = $fname . '-' . time() . rand(1000, 9999) . '.' . $exto;
        move_uploaded_file($_FILES["fa_id_pic"]["tmp_name"], 'photo_id/' . $fa_id);
    } elseif (!empty($_POST['fa_id_pic_u'])) {
        // Use the existing value if no new file is uploaded
        $fa_id = $_POST['fa_id_pic_u'];
    }

    if (!empty($_FILES['stmp_id_pic']['name'])) {
        // Handle file upload for stamp image
        $stexto = pathinfo($_FILES['stmp_id_pic']['name'], PATHINFO_EXTENSION);
        $sfname = pathinfo($_FILES['stmp_id_pic']['name'], PATHINFO_FILENAME);
        $sfa_id = $sfname . '-' . time() . rand(1000, 9999) . '.' . $stexto;
        move_uploaded_file($_FILES["stmp_id_pic"]["tmp_name"], 'photo_id/' . $sfa_id);
    } elseif (!empty($_POST['stmp_id_pic_u'])) {
        // Use the existing value if no new file is uploaded
        $sfa_id = $_POST['stmp_id_pic_u'];
    }

    // Construct the SQL query to update the organization
    // $updqry = "UPDATE `prj_organisation` SET `organisation`='$organisation', `ltrhead_image`='$fa_id', `stmp_id_pic`='$sfa_id', `description`='$description', `cin_no`='$cin_no' WHERE `id`='$id'";
 

    // $updqry =  "UPDATE prj_organisation
    // SET organisation = '$organisation',
    //     ltrhead_image = '$fa_id',
    //     stmp_id_pic = '$sfa_id',
    //     description = '$description',
    //     cin_no = '$cin_no'
    //     FROM prj_organisation
    //     JOIN prj_organisation_history_table ON prj_organisation.id = prj_organisation_history_table.parent_id
    //     WHERE id = '$id'";
    
    //     "UPDATE prj_organisation_history_table
    //     SET parent_id = '$id', 
    //     message = 'Request Raised',
    //     hold_days = '',
    //     created_at = '$created_on',
    //     created_by = '$created_by',
    //     remark = 'Raised',
    //     stage_no = ''
    //     FROM prj_organisation
    //     JOIN prj_organisation_history_table ON prj_organisation.id = prj_organisation_history_table.parent_id
    //     WHERE parent_id = '$id'";

// echo "UPDATE prj_organisation
// SET organisation = '$organisation',
//     ltrhead_image = '$fa_id',
//     stmp_id_pic = '$sfa_id',
//     description = '$description',
//     cin_no = '$cin_no'
//     FROM prj_organisation
//     JOIN prj_organisation_history_table ON prj_organisation.id = prj_organisation_history_table.parent_id
//     WHERE id = '$id'";

//     "UPDATE prj_organisation_history_table
//     SET parent_id = '$id', 
//     message = 'Request Raised',
//     hold_days = '',
//     created_at = '$created_on',
//     created_by = '$created_by',
//     remark = 'Raised',
//     stage_no = ''
//     FROM prj_organisation
//     JOIN prj_organisation_history_table ON prj_organisation.id = prj_organisation_history_table.parent_id
//     WHERE parent_id = '$id'";exit;
//     $updsql = mysqli_query($con, $updqry);

    if ($updsql) {
        // Update successful
        $menuurl = "master_fin/mngorganization/mngorg.php";
        $menuid = getMenuById($con,$menuurl);
        $dept_id = getdeptid($con,$empid);
        $stage_no = '0';
        $status = '0';
        $employeeid = getapprover($con,$menuid,$stage_no ,$status ,"","",$dept_id,"");
        $status_type = "Added";
        $last_id = '';
        $page_url = "master_fin/mngorganization/mngorg.php";
        $notmsg = "Orgnization Name :". $organisation ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
        sendWfnotification($con,$notmsg,$last_id,"Manage Orgnization Details",'','',$employeeid,$page_url,$created_by);
        /*notification */
    echo "1"; // Success indicator
        
    } else {
        // Update failed
        echo "0";
        $msg = "<p style='color:red;'><strong>Failed to update organization details</strong></p>";
    }
}
?>
