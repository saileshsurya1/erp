<?php
require_once('index.php');
session_start();
//**********************************

if(isset($input_files->update)) { // Update querya
 //echo "<pre>"; print_r($_POST);exit;
 
  $id            = mysqli_real_escape_string($con, $input_files->id);
  $pname         = mysqli_real_escape_string($con, $input_files->pname);
  $organization  = mysqli_real_escape_string($con, $input_files->organization);
  $godown        = mysqli_real_escape_string($con, $input_files->godown);
  $purpose       = mysqli_real_escape_string($con, $input_files->purpose);

  $stage_no = 0;
  $status = 0;

  $sql2=mysqli_query($con,"UPDATE `aset_pr` SET `project`='$pname',`organization_id`='$organization',`godown`='$godown',`purpose`='$purpose',`status`='0',`stage_no`='0' WHERE id='$id'");

  $amount=mysqli_real_escape_string($con, $input_files->amount);
  $itemmsg  = mysqli_real_escape_string($con,$input_files->itemmsg);
   $total_lpp_amount=mysqli_real_escape_string($con, $input_files->totallpp_amount);
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];
  $sql3=mysqli_query($con,"UPDATE `aset_pr_req_to` SET `amount`='$amount',`total_lpp_amount`='$total_lpp_amount',`ip_addrs`='$ip_addrs',`message`='$itemmsg' WHERE pr_id='$id'");

$sql = mysqli_query($con, "DELETE FROM aset_pr_to WHERE last_id='$id'");
$tasks = $input_files->task_details ?? [];
     $total = count($tasks);
     foreach ($tasks as $task) {

    $add_item = isset($task->taskto) ? trim($task->taskto) : '';
    $add_item_dept = isset($task->dept) ? trim($task->dept) : '';

     $sql3 = "INSERT INTO aset_pr_to 
        (`last_id`, `req_for`, `dept`, `status`) 
        VALUES 
        ('$id','$add_item', '$add_item_dept', '1')";

        $sql4 = mysqli_query($con, $sql3);
   
}

$sql1=mysqli_query($con,"DELETE FROM aset_pr_detail WHERE last_id='$id'");
$assets = $input_files->asset_details ?? [];
     $total = count($assets);
foreach ($assets as $asset) {

    $add_aset_item   = $asset->ass_name ?? '';
    $add_item_uom    = $asset->uom ?? '';
    $add_item_qty    = $asset->qty ?? '';
    $add_item_rate   = $asset->rate ?? '';
    $add_item_lpp_rate = $asset->lpp_amount ?? '';

    $total_amount = mysqli_real_escape_string($con, $asset->total_amount ?? 0);
    $total_lpp_amount = mysqli_real_escape_string($con, $asset->total_lpp_amount ?? 0);
    $add_item_desc = mysqli_real_escape_string($con, $asset->itemdesc ?? '');

    if ($add_aset_item && $add_item_uom && $add_item_qty && $add_item_desc) {

         $sql5 = "INSERT INTO aset_pr_detail 
        (`last_id`, `aset_name`, `uom`, `qty`, `rate`, `lpp_amount`, `total_amount`, `total_lpp_amount`, `description`, `status`) 
        VALUES 
        ('$id','$add_aset_item','$add_item_uom','$add_item_qty','$add_item_rate','$add_item_lpp_rate','$total_amount','$total_lpp_amount','$add_item_desc','1')";

        $sql6 = mysqli_query($con, $sql5);
    }
}
// $taskto=$_POST['taskto'];
// $N = count($taskto);
// for($i=0; $i < $N; $i++){

//     $sql = mysqli_query($con, "UPDATE aset_pr a, aset_pr_to b, aset_pr_detail c,aset_pr_req_to d
//     SET a.project = '$pname', a.organization_id='$organization',a.godown='$godown',a.purpose='$purpose',a.stage_no='0',a.status='0',
//     b.req_for = '$taskto[$i]',b.dept='$Dept[$i]',
//     c.aset_name = '$ass_name[$i]',c.uom='$uom[$i]',c.qty='$qty[$i]',c.rate='$rate[$i]',c.lpp_amount='$lpp_amount[$i]',c.total_amount='$total_amount[$i]',c.total_lpp_amount='$total_lpp_amount[$i]',c.description='$itemdesc[$i]',
//     d.message = '$itemmsg',d.amount = '$total_amount[$i]',d.total_lpp_amount = '$total_lpp_amount[$i]'
//     WHERE a.id=b.last_id AND a.id=c.last_id AND a.id=d.pr_id AND a.id=$id AND b.last_id=$id AND c.last_id=$id AND d.pr_id=$id");

    if ($sql2) {
     
      $result = ["status"=>"Success","message"=>"Procurement data updated successfully"];
      echo json_encode($result);
    }
}
?>