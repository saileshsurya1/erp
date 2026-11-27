<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
date_default_timezone_set("Asia/Calcutta");
 
$data = json_decode(file_get_contents("php://input"));
if( !empty($data->created_by)){    

    $orgn_id =          $data->orgn_id;
    $suplr_id =         $data->suplr_id;
    $gdwn_id =          $data->gdwn_id;
    $inv_no =           $data->inv_no;
    // $unq_id =           $data->unq_id;
    $no_bags =          $data->no_bags;
    $trns_id =          $data->trnsport_id;
    $mode =             $data->mode;
    $vhcl =             $data->vhcl;
    $cnsgn_no =         $data->cnsgn_no;
    $dsptch_frm =       $data->dsptch_frm;
    $req_date =         $data->req_date;
    $dsptch_frm_cntct = $data->dsptch_frm_cntct;
    $dsptch_to =        $data->dsptch_to;
    $arrvl_date =       $data->arrvl_date;
    $dsptch_to_cntct =  $data->dsptch_to_cntct;
    $frght_amnt =       $data->frght_amnt;
    $frght_type =       $data->frght_type;
    $advnc_amnt =       $data->advnc_amnt;
    $final_amnt =       $data->final_amnt;
    $arrvl_last_date =  $data->arrvl_last_date;
    $trns_status =      $data->trns_status;
    $prsnid =           $data->created_by;
    $msg =              $data->msg;


    $choose_mat = $data->choose_mat;

    $supplier_id = $data->supplier_id;
    
    $cntMat = count($choose_mat);
    //$id = time();
    $datetime = date('Y-m-d H:i:s');
    $sql = "UPDATE `prj_mtrl_rtn_supp_svp` SET `orgId`='$orgn_id',`suplrId`='$suplr_id',`gdwnId`='$gdwn_id',`invNo`='$inv_no',`bags`='$no_bags',`transport`='$trns_id',`mode`='$mode',`vehicle`='$vhcl',`consgn`='$cnsgn_no',`dsptch_from`='$dsptch_frm',`req_date`='$req_date',`dsptch_contact`='$dsptch_frm_cntct',`dsptch_to`='$dsptch_to',`arrvl_date`='$arrvl_date',`dsptch_to_cntct`='$dsptch_to_cntct',`frght_amnt`='$frght_amnt',`frght_type`='$frght_type',`advnc_amnt`='$advnc_amnt',`final_amnt`='$final_amnt',`arrvl_last_date`='$arrvl_last_date',`trns_status`='$trns_status',`created_by`='$prsnid',`appr_stat`='0',`stage`='0' WHERE `id`='$supplier_id';";
      
    $stmt1 = mysqli_query($con, $sql);

    $mtrl_del_sql = mysqli_query($con, "DELETE FROM `prj_rtn_supp_mtrl_list_svp` WHERE `req_id` = '$supplier_id'");
    for($i=0;$i<$cntMat;$i++){
      $matname = $choose_mat[$i]->mat_id;
      $invcqty = $choose_mat[$i]->inv_qty;
      $rtenqty = $choose_mat[$i]->returned_qty;
      $sql = "INSERT INTO `prj_rtn_supp_mtrl_list_svp`(`req_id`, `mat_id`, `inv_qty`, `return_qty`, `created_by`, `created_at`)
        VALUES ('$supplier_id','$matname','$invcqty','$rtenqty','$prsnid','$date_req')";
      
      $stmt = mysqli_query($con, $sql);
    } 
    
    $remark = "Updated";
    $status = 0;
    $stage_no = 0;
    $hold_days = 0;
    $hold_end_date = "0000-00-00";

    
    $sqlll = "INSERT INTO `prj_rtrn_supp_trail_svp`(`req_id`, `action`, `created_by`, `created_at`, `dtlmsg`, `status`, `stage`, `hold_days`, `hold_end_dt`, `ip_address`, `group_id`) VALUES ('$supplier_id', '$remark', '$prsnid', '$datetime', '$msg', '$status', '$stage_no', '$hold_days', '$hold_end_date', 'Through Mobilie', 1)";
    $smt_sql = mysqli_query($con, $sqlll); 
    

    $result['status'] = "200";
    $result['message'] = "Update Succesful.";
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>