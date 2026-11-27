<?php
require_once('../../../auth.php');
require_once('../../../config.php');
date_default_timezone_set("Asia/Calcutta");

if (isset($_POST["prjName"])) {
    $data = '';
    $query = mysqli_query($con, "SELECT o.id as orgId,o.organisation,p.ptype_org,p.id as pjctid FROM prj_project as p LEFT JOIN prj_organisation as o on p.ptype_org = o.id WHERE p.id = '".$_POST["prjName"]."'");
    $res = mysqli_fetch_object($query);

    if($res->ptype_org == '') {
        $status = '0';
        $data .= '<select name="organization" id="org" class="form-control prjctorg">';
        $data .= '<option value="">--Select organisation--</option>';
        $org_name = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status`='1'");
        while($org_name_fetch = mysqli_fetch_object($org_name)) {
            $data .= '<option value="'.$org_name_fetch->id.'">'.$org_name_fetch->organisation.'</option>';
        }
        $data .= '</select>';
    } else {
        $status = '1';
        $data .= '<input type="hidden" class="form-control" name="organization" id="org" value="'.$res->orgId.'" readonly="readonly">';
        $data .= '<input type="text" class="form-control" value="'.$res->organisation.'" readonly="readonly">';
    }

    $response = (array("status" => $status, "data"=> $data));
    echo json_encode($response);
}
?>