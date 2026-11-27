<?php require_once('../../config.php'); ?>
<?php session_start(); ?>
<?php
if(isset($_POST['apprv_id'])){

$id = $_POST['apprv_id'];

$sel = mysqli_query($con,"SELECT * FROM `pur_rate_request` WHERE `id`=".$id);
$sel_ftch = mysqli_fetch_object($sel);

$no_of = $sel_ftch->no_of_stgs;
$current_no = $sel_ftch->current_no_of_stages;

if($no_of != $current_no){
  
          if($sel_ftch->current_stage == 'Raised'){

            $current = '1';

               }
               else{

                            $req_curnt_id = $sel_ftch->current_stage;
                            $get_last_crnt = explode(" ", $req_curnt_id);
                            $current= $get_last_crnt[1]+1;

                   }
           $current_stage = 'Stage '.$current;        

    $req_nxt_id = $sel_ftch->next_stage;
    $get_last_nxt = explode(" ", $req_nxt_id);
    $next= $get_last_nxt[1]+1;

    $next_stage = 'Stage '.$next;  

$current_no_of_stages = $current_no+1;

$rate_req_id = $_POST['apprv_id'];
$approved_by = $_SESSION['ERP_SESS_ID'];
$created_on = date('Y-m-d H:i:s');


  $nw_qry = mysqli_query($con,"SELECT * FROM `pur_rate_request_apprvl` WHERE `rate_req_id`='$id' order by `id` DESC limit 1;");
  $nw_ftch = mysqli_fetch_object($nw_qry);
  $nw_count = mysqli_num_rows($nw_qry);

                if($nw_count >= 1){


                  $req_auto_id = $nw_ftch->stage_name;
                  $get_last = explode(" ", $req_auto_id);
                  $stage= $get_last[1]+1;


                }
                else {

                  $stage = '1';
                }
           $stage_name ='Stage '.$stage;     

$ins_qry = mysqli_query($con,"INSERT INTO `pur_rate_request_apprvl`(`rate_req_id`, `stage_name`, `approved_by`, `created_on`, `status`) VALUES ('$rate_req_id', '$stage_name', '$approved_by', '$created_on', '1')");

$last_id = mysqli_insert_id($con);

if($ins_qry){

  $upqry = mysqli_query($con,"UPDATE `pur_rate_request` SET `current_no_of_stages`='$current_no_of_stages' ,`current_stage`='$current_stage',`next_stage` ='$next_stage' WHERE `id`='$id' ");
}

if($ins_qry){
include_once('../purchase/panel/tlgrm_rr_aprvl_ntfcn.php'); 
  echo '1';?>

    
 
<?php }

} //end of if statement.

else{
 if($sel_ftch->apprval_flag == '0'){
  $upqry = mysqli_query($con,"UPDATE `pur_rate_request` SET `apprval_flag`='1'  WHERE `id`='$id' ");
}
    echo '0'; ?>
         
<?php }
}//end of isset

 ?>