<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');

if ($_POST['action'] === 'updatesbmt') {
    $id             = $_GET['id'];
    $organisation   = mysqli_real_escape_string($con, $_POST['organisation']);
    $description    = mysqli_real_escape_string($con, $_POST['description']);
    $cin_no         = mysqli_real_escape_string($con, $_POST['cin_no']);
    $org_cd         = mysqli_real_escape_string($con, $_POST['cd_no']);  
    $org_type       = isset($_POST['org_type']) ? mysqli_real_escape_string($con, $_POST['org_type']) : 'primary';
    $parent_org_id  = isset($_POST['parent_org_id']) && $_POST['parent_org_id'] != '' ? (int)$_POST['parent_org_id'] : NULL;
    $effective_from = isset($_POST['effective_from']) && $_POST['effective_from'] != '' ? mysqli_real_escape_string($con, $_POST['effective_from']) : NULL;
    $parent_val     = ($parent_org_id !== NULL) ? $parent_org_id : 'NULL';
    $eff_val        = ($effective_from !== NULL) ? "'$effective_from'" : 'NULL';

    // *** BUG 1 FIX: Two WHERE clauses — changed second WHERE to AND ***
    $checkQuery  = "SELECT `id` FROM `prj_organisation` WHERE (`organisation` LIKE '$organisation' OR `org_cd` = '$org_cd') AND `id` != '$id'";
    $checkResult = mysqli_query($con, $checkQuery);
    $rowcount    = mysqli_num_rows($checkResult);

    if ($rowcount > 0) {
        echo 2;     
    } else {

        // Letter Head Image
        if ($_POST['fa_id_pic_u'] != '' && $_FILES['fa_id_pic']['name'] == FALSE) {
            $fa_id = $_POST['fa_id_pic_u']; // keep existing
        } else {
            if ($_FILES['fa_id_pic']['name'] != '') {
                $exto  = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_EXTENSION);    
                $fname = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_FILENAME);
                $fa_id = $fname . '-' . time() . rand(1000, 9999) . '.' . $exto;
                $faupl = move_uploaded_file($_FILES["fa_id_pic"]["tmp_name"], '../photo_id/' . $fa_id);
            } else {
                $fa_id = '';    
            }
        } 

        // Stamp Image
        // *** NOTE: using stmp_id_pic_u (hidden field) same as letter head pattern ***
        if (isset($_POST['stmp_id_pic_u']) && $_POST['stmp_id_pic_u'] != '' && $_FILES['stmp_id_pic']['name'] == FALSE) {
            $sfa_id = $_POST['stmp_id_pic_u']; // keep existing
        } else {
            if ($_FILES['stmp_id_pic']['name'] != '') {
                $stexto = pathinfo($_FILES['stmp_id_pic']['name'], PATHINFO_EXTENSION);    
                $sfname = pathinfo($_FILES['stmp_id_pic']['name'], PATHINFO_FILENAME);
                $sfa_id = $sfname . '-' . time() . rand(1000, 9999) . '.' . $stexto;
                $sfaupl = move_uploaded_file($_FILES["stmp_id_pic"]["tmp_name"], '../photo_id/' . $sfa_id);
            } else {
                $sfa_id = '';    
            }
        }  

        // *** BUG 2 FIX: Missing comma between $eff_val and `cin_no` ***
        $updqry = "UPDATE `prj_organisation` SET 
                        `organisation`  = '$organisation',
                        `org_cd`        = '$org_cd',
                        `ltrhead_image` = '$fa_id',
                        `stmp_id_pic`   = '$sfa_id',
                        `description`   = '$description',
                        `org_type`      = '$org_type',
                        `parent_org_id` = $parent_val,
                        `effective_from`= $eff_val,
                        `cin_no`        = '$cin_no',
                        `status`        = '0',
                        `stage_no`      = '0'
                   WHERE `id` = '$id'";

        $updsql     = mysqli_query($con, $updqry);
        $message    = "Organization Name: " . $organisation . " updated successfully.";
        $created_at = date("Y-m-d H:i:s");
        $created_by = $_SESSION['ERP_SESS_ID'];
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $stage_no   = '0';
        $approve_status = '0';
        $parent_id  = $id;
        $remark     = "Updated"; 

        if ($updsql) {
            echo "1"; 
        } else {
            echo "0";
        }
    }
}
?>