<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
date_default_timezone_set("Asia/Calcutta");
 
$data = json_decode(file_get_contents("php://input"));
$created_at = date('Y-m-d H:i:s');
if( !empty($data->created_by)){    

    $date_req =         $data->date_req;
    $orgn_id =          $data->orgn_id;
    $suplr_id =         $data->suplr_id;
    $gdwn_id =          $data->gdwn_id;
    $inv_no =           $data->inv_no;
    $unq_id =           $data->unq_id;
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
    
    $cntMat = count($choose_mat);
    $id = time();
    $sql = "INSERT INTO `prj_mtrl_rtn_supp_svp`(`id`, `created_date`, `orgId`, `suplrId`, `gdwnId`, `invNo`, `unq`, `bags`, `transport`, `mode`, `vehicle`, `consgn`, 
      `dsptch_from`, `req_date`, `dsptch_contact`, `dsptch_to`, `arrvl_date`, `dsptch_to_cntct`, `frght_amnt`, `frght_type`, `advnc_amnt`, `final_amnt`, `arrvl_last_date`, 
      `trns_status`, `created_by`,`appr_stat`, `stage`) 
      VALUES ('$id','$created_at','$orgn_id','$suplr_id','$gdwn_id','$inv_no','$unq_id','$no_bags','$trns_id','$mode','$vhcl','$cnsgn_no','$dsptch_frm','$req_date',
      '$dsptch_frm_cntct','$dsptch_to','$arrvl_date','$dsptch_to_cntct','$frght_amnt','$frght_type','$advnc_amnt','$final_amnt','$arrvl_last_date','$trns_status',
      '$prsnid','0','0')";
      
    $stmt1 = mysqli_query($con, $sql);

    
    for($i=0;$i<$cntMat;$i++){
      $matname = $choose_mat[$i]->mat_id;
      $invcqty = $choose_mat[$i]->inv_qty;
      $rtenqty = $choose_mat[$i]->returned_qty;
      $sql = "INSERT INTO `prj_rtn_supp_mtrl_list_svp`(`req_id`, `mat_id`, `inv_qty`, `return_qty`, `created_by`, `created_at`)
        VALUES ('$id','$matname','$invcqty','$rtenqty','$prsnid','$date_req')";
      
      $stmt = mysqli_query($con, $sql);
    } 
    
    $remark = "Request Raised";
    $status = 0;
    $stage_no = 0;
    $hold_days = 0;
    $hold_end_date = "0000-00-00";

    
    $sqlll = "INSERT INTO `prj_rtrn_supp_trail_svp`(`req_id`, `action`, `created_by`, `created_at`, `dtlmsg`, `status`, `stage`, `hold_days`, `hold_end_dt`, `ip_address`, `group_id`) VALUES ('$id', '$remark', '$prsnid', '$created_at', '$msg', '$status', '$stage_no', '$hold_days', '$hold_end_date', 'Through Mobilie', 1)";
    $smt_sql = mysqli_query($con, $sqlll); 
    

    $result['status'] = "200";
    $result['message'] = "Insert Succesful.";
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>