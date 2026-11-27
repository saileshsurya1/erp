<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../functions.php');
date_default_timezone_set("Asia/Calcutta");

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->pmr_no) && !empty($data->user_id)) {

    $pmr_no     = $data->pmr_no;
    $req_by     = $data->req_by;
    $vndr_id    = $data->vndr_id;
    $prj_id     = $data->prj_id;
    $sp_id      = $data->sp_id;
    $bms        = $data->bms;
    $godown     = $data->godown;
    $vhcl_no    = $data->vhcl_no;
    $drvr_nm    = $data->drvr_nm;
    $drvr_no    = $data->drvr_no;
    $orgn_id    = $data->orgn_id;
    $remark     = $data->remark ?? '';
    $prsnid     = $data->user_id;
    $random     = $data->unq_id;         
    $getid      = $data->record_id;
    $created_on = date('Y-m-d H:i:s');

    // Validate at least one material has returned_qty > 0
    $mat_dtls = $data->materialList ?? [];
    $has_valid_materials = false;
    foreach ($mat_dtls as $mat) {
        if ($mat->returned_qty > 0) {
            $has_valid_materials = true;
            break;
        }
    }

    if (!$has_valid_materials) {
        $result['status']  = "400";
        $result['message'] = "Please provide at least one returned quantity greater than 0.";
        echo json_encode($result);
        exit;
    }

    
    $query = "UPDATE `prj_mtrl_rtrn_gdwn` 
              SET `rspn_by_id`='$req_by', `prj_id`='$prj_id',
                  `sp_id`='$sp_id', `vndr_id`='$vndr_id', `orgn_id`='$orgn_id',
                  `godown_id`='$godown', `vhcl_no`='$vhcl_no', `drvr_nm`='$drvr_nm',
                  `drvr_no`='$drvr_no', `bms`='$bms', `status`='1'
              WHERE pmr_no = '$pmr_no'";
    $sql = mysqli_query($con, $query);

    if ($sql) {
        mysqli_query($con, "INSERT INTO `prj_mtrl_rtn_gdwn_aprrove`
            (`prjm_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`)
            VALUES ('$getid', '$remark', '$prsnid', '$created_on', '0')");

        mysqli_query($con, "DELETE FROM `prj_mtrl_rtrn_gdwn_dtl` WHERE `unique_id` = '$random'");
        mysqli_query($con, "DELETE FROM `prj_store_material_transaction_svp` WHERE `transac_refNo` = '$random' AND `transac_category` = 'Material Return to Godown'");
        mysqli_query($con, "DELETE FROM `prj_vendor_material_transaction_svp` WHERE `transac_refNo` = '$random' AND `transac_category` = 'Material Return to Godown'");

        
        $url       = $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $createdBy = $data->user_id;
        $transacDate = date('Y-m-d');
        $createdAt   = date("Y-m-d h:i:s");

        foreach ($mat_dtls as $mat) {
            $mat_id       = mysqli_real_escape_string($con, $mat->mat_id);
            $stock_qty    = mysqli_real_escape_string($con, $mat->stock);
            $returned_qty = mysqli_real_escape_string($con, $mat->returned_qty);
            $balance_qty  = mysqli_real_escape_string($con, $mat->balance_qty);

            if ($returned_qty > 0) {
                mysqli_query($con, "INSERT INTO `prj_mtrl_rtrn_gdwn_dtl`
                    (`mat_id`, `stock_qty`, `returned_qty`, `balance_qty`, `unique_id`)
                    VALUES ('$mat_id', '$stock_qty', '$returned_qty', '$balance_qty', '$random')");

                mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`
                    (`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`,
                     `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`,
                     `transac_withBMS`, `transac_withOrganisation`, `transac_store`, `transac_organisation`,
                     `transac_project`, `transac_subProject`, `transac_BMS`, `transac_refNo`,
                     `transac_category`, `transac_raisedBy`, `transac_approvedBy`, `transac_createdBy`,
                     `transac_createdAt`, `transac_createdFrom`, `transac_stat`)
                    VALUES ('$mat_id','$transacDate','$returned_qty','0','$vndr_id','Vendor',
                            '$prj_id','$sp_id','$bms','$orgn_id','$godown','$orgn_id','$prj_id',
                            '$sp_id','$bms','$random','Material Return to Godown','$createdBy',
                            '$prsnid','$createdBy','$createdAt','$url','1')");

                mysqli_query($con, "INSERT INTO `prj_vendor_material_transaction_svp`
                    (`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`,
                     `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`,
                     `transac_withBMS`, `transac_withOrganisation`, `transac_store`, `transac_organisation`,
                     `transac_project`, `transac_subProject`, `transac_BMS`, `transac_refNo`,
                     `transac_category`, `transac_raisedBy`, `transac_approvedBy`, `transac_createdBy`,
                     `transac_createdAt`, `transac_createdFrom`, `transac_stat`)
                    VALUES ('$mat_id','$transacDate','0','$returned_qty','$godown','Godown',
                            '$prj_id','$sp_id','$bms','$orgn_id','$vndr_id','$orgn_id','$prj_id',
                            '$sp_id','$bms','$random','Material Return to Godown','$createdBy',
                            '$prsnid','$createdBy','$createdAt','$url','1')");
            }
        }

        $result['status']  = "200";
        $result['message'] = "Material Return to Godown updated successfully.";

    } else {
        $result['status']  = "500";
        $result['message'] = "Failed to update record: " . mysqli_error($con);
    }

} else {
    $result['status']  = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);
?>