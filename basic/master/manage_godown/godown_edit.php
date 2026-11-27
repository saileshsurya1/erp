<?php 
   require_once('../../auth.php');
   require_once('../../config.php'); 
   require_once '../../new_header.php';
   include('../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../approvalmatrixfunction.php');
   ?>

   <?php 
if(isset($_POST['update'])) { // Update querya
//echo "<pre>";print_r($_POST);exit;
  $id                  = $_GET['id']; 
  $inventory_name      = mysqli_real_escape_string($con,$_POST['inventory_name']);
  $godown_incharge     = $_POST['godown_incharge'];
  $godown_mngr         = $_POST['godown_mngr'];
  $godown_keeper       = $_POST['godown_keeper'];
  $godown_type         = $_POST['godown_type'];
  $godown_category     = $_POST['godown_category'];
  $ip_addrs            = $_SERVER['REMOTE_ADDR'];
  $remark              = $_POST['message'];
  $created_on          = date("Y-m-d H:i:s");
  $created_by          = $_SESSION['ERP_SESS_ID'];

    $get_emp_ser_regt_data = mysqli_fetch_assoc(mysqli_query($con,"SELECT org_nm AS org_id, prj_id AS project_id, subprj_id AS subproject_id FROM hr_employee_service_register WHERE emp_name = '$created_by'"));
    $orgn_id = (int) $get_emp_ser_regt_data['org_id'];
    $prj_id = (int) $get_emp_ser_regt_data['project_id'];
    $subprj_id = (int) $get_emp_ser_regt_data['subproject_id'];

  $check_inventory = mysqli_query($con, "SELECT * FROM prj_inventory WHERE id = $id");
  $res = mysqli_fetch_object($check_inventory);

  $check_history = mysqli_query($con, "SELECT * FROM prj_inventory_histry WHERE inventory_id = '$id' AND godown_mngr = '".$res->godown_mngr."' AND godown_incharge = '".$res->godown_incharge."' AND godown_keeper = '".$res->godown_keeper."'");
  $res_check_history = mysqli_fetch_object($check_history);
    
   if($id == $res_check_history->inventory_id && $godown_incharge == $res_check_history->godown_incharge && $godown_mngr == $res_check_history->godown_mngr && $godown_keeper == $res_check_history->godown_keeper) {
    $status = $res_check_history->status;
  } else {
    $status = $res_check_history->status + 1;
  }
  
  $qry = "UPDATE `prj_inventory` SET `godown_incharge`='$godown_incharge',`godown_mngr`='$godown_mngr',`godown_keeper`='$godown_keeper',`godown_type`='$godown_type',`godown_category`='$godown_category',`status`='0',`stage`='0' WHERE  id ='$id'";

  $sql = mysqli_query($con, $qry);
  
  $qryvls = "INSERT INTO `prj_inventory_histry`(`inventory_id`, `approved_by`, `status`, `app_status`, `stage_no`,`godown_incharge`, `godown_mngr`, `godown_keeper`,`message`,`ip_addrs`,`group_id`) VALUES ('$id','$sessionid','$status','0','0','$godown_incharge', '$godown_mngr', '$godown_keeper','$remark','$ip_addrs',1)";

  $sql1 = mysqli_query($con, $qryvls);
  

if ($sql) {
    $created_on = date('Y-m-d H:i:s');
    // $page_url = "master/manage_godown/pendinggodown.php";
    // $menuid = getMenuById($con,$page_url);
    // $sessionid      = $_SESSION['ERP_SESS_ID'];
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    //$created_by = $egqcr->fullname;
    //$employeeid = $final_req->created_by;

    // $stage_no = 0;
    // $status = 0;
    // $sessionid      = $_SESSION['ERP_SESS_ID'];
    // $deptid = getdeptid($con,$sessionid);

    $page_url = "master/manage_godown/pendinggodown.php";
    $menuid = getMenuById($con,$page_url); 
    $approval_date = date("Y-m-d H:i:s");

    $main_id = $id;
    $approve_status = '0';
    $stage_no = '0';
    $created_by = $_SESSION['ERP_SESS_ID'];

    $stat = '';
    $labelcolor = '';
    $style = '';
    $data = '';

    $histrytable = "prj_inventory_histry"; //- history table 
    $history_fornid = "inventory_id";
    //$maintbl_id = $main_id; // - main table id
    $histry_apvlid = "approved_by"; //= history table approve_status by id
    $histry_act_status = 'app_status'; //= history table where approve_status status store
    $histry_remrk = "stage_remark"; //history table 
    $stagenocol = "stage_no"; //- history table stage no
    $request_amount = "";
    $main_id_name = 'id';
    $org = $orgn_id;
    $prj_id = $prj_id;
    $subprj_id = $subprj_id;

    $deptid = getdeptid($con, $created_by);
    $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
    $group_id = getDbResult($con, 'group_id', $histrytable, $where);
    
    $reciever = getapprover($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $main_id, $histry_act_status, $stagenocol, $histry_apvlid, $org, 'group_id', $group_id);
    
    // $sqlqry = mysqli_multi_query($con, $inrtqry);  
    //$last_id = mysqli_insert_id($con);
    // $qry = mysqli_query($con,"SELECT subtypenm FROM fin_grouping_subtype WHERE id = $subtype");
    // $qry1 = mysqli_fetch_object($qry);
    // $sub = $qry1->subtypenm;
    
    $notificationmsg = "Godown $inventory_name is after rechecked by ".$created_by." is waiting for approval in your side.";
    // echo "<script>alert('Hello')</script>";
    
    saveNotice($con, $id,"Godown", '', "master/manage_godown/godown_view.php?id=" . $id . "&menuid=" . $menuid . "", '', $notificationmsg, $reciever, $sessionid, $created_on);
    
    echo"<script>alert('Godown Updated successfully');
    document.location.href='mygodown.php';</script>";
}
}
?>
<?php
if(isset($_GET['id'])) {
$id = $_GET['id'];
$edit_data = mysqli_query($con, "SELECT * FROM `prj_inventory` WHERE `id`=".$id);

$edit_value = mysqli_fetch_object($edit_data);

//echo "<pre>";print_r($edit_value);exit;
}
?>
<style type="text/css">
   .iti {
   position: relative;
   display: block;
   }
</style>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Edit Godown
               <span class="float-right list_icon mt-1">
               <a onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
               </span>
            </h4>
         </div>
      </div>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-body p-1">
                  <form class="form-row" method="POST" enctype="multipart/form-data" >
                     <!-- <form method="post" enctype="multipart/form-data" name="formUploadFile">    -->
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="godown">Godown Name</label>
                           <input type="text" class="form-control" name="inventory_name" id="inventory_name" readonly value="<?php echo $edit_value->inventory_name; ?>">
                        </div>
                     </div>
                     <?php
                        $sel = "SELECT * from mstr_emp WHERE status= '1'";
                        $res = mysqli_query($con,$sel);

                        $sel1 = "SELECT * from mstr_emp WHERE status= '1'";
                        $res1 = mysqli_query($con,$sel1);

                        $sel2 = "SELECT * from mstr_emp WHERE status= '1'";
                        $res2 = mysqli_query($con,$sel2); 
                    ?>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="godown_incharge">Godown Incharge</label>
                            <select name="godown_incharge" id="godown_incharge" class="form-control" required="" readonly>
                              <?php
                                    $get_arr_cal = mysqli_query($con, "SELECT id,fullname,status FROM `mstr_emp` GROUP BY fullname ORDER BY `id` ASC");
                                    while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                        <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($edit_value->godown_incharge == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->fullname; ?></option>
                                    <?php } ?>
                            </select>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group">
                            <label for="godown_mngr">Godown Manager</label>
                            <select name="godown_mngr" id="godown_mngr" class="form-control" readonly>
                                <?php
                                    $get_arr_cal = mysqli_query($con, "SELECT id,fullname,status FROM `mstr_emp` GROUP BY fullname ORDER BY `id` ASC");
                                    while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                        <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($edit_value->godown_mngr == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->fullname; ?></option>
                                    <?php } ?>
                             </select>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="godown_keeper">Storekeeper</label>
                            <select name="godown_keeper" id="godown_keeper" class="form-control" readonly>
                                <?php
                                    $get_arr_cal = mysqli_query($con, "SELECT id,fullname,status FROM `mstr_emp` GROUP BY fullname ORDER BY `id` ASC");
                                    while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                        <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($edit_value->godown_keeper == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->fullname; ?></option>
                                    <?php } ?>
                            </select>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                        <label for="godown_type"> Godown Type</label>
                            <select name="godown_type" id="godown_type" class="form-control select2" required="">
                                
                                <?php
                                    $get_arr_cal = mysqli_query($con, "SELECT id,parent_name,mstr_type_name FROM `master_type_dtls` WHERE parent_name='master-godowntype' ");
                                    while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                        <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($edit_value->godown_type == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->mstr_type_name; ?></option>
                                    <?php } ?>
                            </select>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="godown_category">Godown Category</label>
                           <select name="godown_category" id="godown_category" class="form-control select2">
                                 <option value="">Select Godown Category</option>
                                 <option value="1" <?php if($edit_value->godown_category == '1') { echo "selected"; } ?>>Primary</option>
                                 <option value="2" <?php if($edit_value->godown_category == '2') { echo "selected"; } ?>>Sub-Godown</option>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="itemmsg">Remarks :</label>
                           <?php
                           $qry = mysqli_query($con,"SELECT x.id,y.id,y.inventory_id,y.message FROM prj_inventory x,prj_inventory_histry y WHERE x.id=y.inventory_id ORDER BY y.inventory_id DESC LIMIT 1");
                           $qry1 = mysqli_fetch_object($qry);
                           ?>
                           <textarea  id="message" name="message" class="form-control" rows="3" style="resize:none"><?php echo $qry1->message; ?></textarea>
                        </div>
                     </div>
                     <div class="col-lg-12">
                        <input type="submit" name="update" value="Update" class="btn btn-success mr-2" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
