<?php 
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include_once('../../../workflownotif.php');
   include_once('../../../approvalmatrixfunction.php');
   require_once '../../../new_header.php';
   ?>
   <?php 
    if(isset($_POST['update'])) { // Update query
      //echo "<pre>";print_r($_POST);exit;
   $id = $_GET['id']; 
   $check = $_POST['chkbox_ind'];
   //$asset = $_POST['asset'];
//echo "$asset";exit;
//        $total = count($check);
//        for($i = 0; $i < $total; $i++) { 
//        if(isset($_POST['chkbox_ind'][$i])) {
//            $chk_box = $_POST['chkbox_ind'][$i];
//            $rec_date = $_POST['rcdate'][$chk_box];
//            $quality = $_POST['quality'][$chk_box];

//            $reason = $_POST['reson'][$chk_box];


// // print_r($_POST);
// $update = mysqli_query($con,"UPDATE `aset_recovery` SET `recovery_date`='$rec_date',`quality`='$quality',`reson`='$reason' WHERE `id` = '$id' ORDER BY id DESC LIMIT 1");
// //echo "UPDATE `aset_recovery` SET `recovery_date`='$rec_date',`quality`='$quality',`reson`='$reason' WHERE `id` = '$id' ORDER BY id DESC LIMIT 1";exit;


     // $sql = mysqli_query($con, "DELETE FROM aset_recovery WHERE id='$id'");
      $created_by = $_SESSION['ERP_SESS_ID'];
      $created_on    = date("Y-m-d H:i:s");
      $ip_addrs = $_SERVER['REMOTE_ADDR'];
       $check = $_POST['chkbox_ind'];
       $total = count($check);
       for($i = 0; $i < $total; $i++) { 
       if(isset($_POST['chkbox_ind'][$i])) {
         // echo "<pre>";
         // print_r($_POST);
           $chk_box = $_POST['chkbox_ind'][$i];
           $asset = $_POST['assn'][$chk_box];

           $rec_date = $_POST['rcdate'][$chk_box];
           $current_location = $_POST['rdate'][$chk_box];
           $quality = $_POST['quality'][$chk_box];
           $reason = $_POST['reson'][$chk_box];
           $recovered_from = $_POST['recovery'];

           $checkVls = "SELECT * FROM aset_recovery WHERE asset_no='$asset'";
           $checkVls_a = mysqli_query($con,$checkVls);
           $checkRowVls = mysqli_num_rows($checkVls_a);

            if($checkRowVls>0){
               // echo "<pre>";print_r($_POST);exit;
             $query = mysqli_query($con,"UPDATE `aset_recovery` SET `recovery_date`='$rec_date',`quality`='$quality',`reson`='$reason',`appr_status` = '0',`stage_no` = '0' WHERE `id` = '$id' ORDER BY id DESC LIMIT 1");

             $query2 = "INSERT INTO `aset_recovery_msg_dtls`( `recovery_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id', '$created_by', '0', '0', '0','', '','$created_on','$ip_addrs')";
             $result2 = mysqli_query($con, $query2);

            }else{         
           $query = "INSERT INTO `aset_recovery` (`asset_no`,`recovered_from`, `recovery_date`, `location`, `quality` ,`reson`,`status`,`appr_status`, `stage_no`, `recovered_by`, `recovered_on`) VALUES ('$asset', '$recovered_from','$rec_date','$current_location','$quality','$reason','0','0','0','$created_by','$created_on')";

           $sql2 = mysqli_query($con, $query);
          $last_id = mysqli_insert_id($con);

           $query2 = "INSERT INTO `aset_recovery_msg_dtls`( `recovery_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id', '$created_by', '0', '0', '0','', '','$created_on','$ip_addrs')";

           $result2 = mysqli_query($con, $query2);
        }
        // echo $query."<br/>";
     }
  }


if($query && $result2){
    $created_on = date('Y-m-d H:i:s');
       $page_url = "asset/asset_panel/recovery/recovery_list.php";
       $menuid = getMenuById($con,$page_url);
       $sessionid      = $_SESSION['ERP_SESS_ID'];
       $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
       $efqcr = mysqli_query($con, $eqcr);
       $egqcr = mysqli_fetch_object($efqcr);
       $created_by = $egqcr->fullname;
       //$employeeid = $final_req->created_by;

        $stage_no = 0;
        $status = 0;
        $sessionid      = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con,$sessionid);
        $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
        // $sqlqry = mysqli_multi_query($con, $inrtqry);  
       // $last_id = mysqli_insert_id($con);

        $aset_qry = mysqli_query($con,"SELECT x.*,y.auto_serial as auto_serial,y.description,z.fullname FROM `aset_recovery` x, `aset_stock_entry` y,mstr_emp z WHERE x.`asset_no` = y.`auto_serial` AND x.asset_no = '$asset' AND x.recovered_from = z.id ORDER BY x.id DESC");
     
        $aset_name = mysqli_fetch_object($aset_qry);
        
        $notificationmsg = "Asset named ".$aset_name->description." recovered from ".$aset_name->fullname." is recovered by ".$created_by." waiting for approval in your side.";
        
        // sendWfnotification($con, $notificationmsg, $last_id, "Asset", '', '',$reciever,"asset/asset_panel/asset_listing.php?id=".$last_id."&menuid=".$menuid."", $sessionid);

        saveNotice($con, $id, "Recovery", '', "asset/asset_panel/recovery/recovery_view.php?id=" . $id . "&menuid=" . $menuid . "", '', $notificationmsg, $reciever, $sessionid, $created_on);
    
        echo "<script>alert('Recovery updated successfully');window.location.replace('recovery_appr.php');</script>";
}
}
// }
// }
?>
<?php
if(isset($_GET['id'])) {
$id = $_GET['id'];
$edit_data = mysqli_query($con, "SELECT * FROM `aset_recovery` WHERE `id`=".$id);
$edit_value = mysqli_fetch_object($edit_data);
}
?>

<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">Item Recovery
                 <span class="float-right list_icon mt-1">
                     <a href="recovery_list.php" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
           </div>
      </div>
      <?php
         if(isset($_GET['id'])) {
           $id = $_GET['id'];
           $idquery = mysqli_query($con,"SELECT * FROM `aset_recovery` WHERE `id`=".$id);
           $id_fetch = mysqli_fetch_object($idquery);
           ?>
      <input type="hidden" name="id_er" id="id_er" value="<?php echo $edit_value->id;?>">
      <input type="hidden" name="asset" id="asset" value="<?php echo $edit_value->asset_no;?>">
      <?php } ?>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-body p-1">
                  <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="itemname">Select Employee Name:</label>
                           <select name="recovery" id="recovery" class="form-control select2">
                              <option value=''>Type to Select Name</option>
                                 <?php
                                $get_arr_cal = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`!='2' ORDER BY `mstr_emp`.`id` ASC");
                                while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                    <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($edit_value->recovered_from == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->fullname; ?></option>
                                <?php } ?>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-4" >
                        <div class="form-group">
                           <label>&nbsp;</label>
                           <input type="button" name="tasksbmt"  id="tasksbmt"
                              value="SEARCH" class="btn btn-success mr-2" style="margin-top: 20px;" >
                        </div>
                     </div>
                     <div class="col-lg-12">
                        <div class="form-group" id="recovery_id">
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script type="text/javascript">
   // $(document).ready(function () {
   //   $("#itemsbmt").hide();
   //   $("#tasksbmt").click(function(){
   //     var name = $("#recovery").val();
   //     //console.log(name);
   //     if( name !=''){
        
   //   $.ajax({
   //       url:"recoveryedittable.php",
   //       data:{n_id:name},
   //       type:'POST',
   //       success:function(data) {
   //         var sd = $.trim(data);
   //         $("#recovery_id").html(sd);
   //         $("#itemsbmt").show();
   //           // loaddate();
   //         // $("#tasksbmt").css("visibility", "hidden");
   //       }
   //     });
   //   }
   // });
   // });
</script> 
<script type="text/javascript">
   $(document).ready(function() { 
     $('.rcdate').datetimepicker({
       format:'YYYY-MM-DD',
       widgetPositioning:{
           horizontal: 'auto',
           vertical: 'bottom'
       }
   });
   })
</script>
<script type="text/javascript">
   $(document).ready(function(){
     $("#tasksbmt").click(function(){
       var item_type = $("#recovery").val();    
   if(item_type == 0)
   {
   $('#consumable').css("border","2px solid #ec1313");
   alert("Please provide the employee name");
   $('#recovery').focus();
   return false;
   }
   else {
     return true;
   }
     });
   
   });
</script>
<script type="text/javascript">
   $("#itemsbmt").click(function(){
     var checked = $("#chkbox_ind input:checked").length > 0;
     if (!checked){
         alert("Please check at least one checkbox");
         return false;
     }
   });
</script>
<?php
   if(isset($_GET['id'])) {
     ?>
<script type="text/javascript">
   $(document).ready(function(){
      $("#tasksbmt").click(function(){
    var name = $("#recovery").val();
    var id = $("#id_er").val();
    var asset = $("#asset").val();
    if( name != ''){
   
     $.ajax({
       url:"recoveryedittable.php",
       data:{s_d:name,id:id,asset:asset},
       type:'POST',
       success:function(data) {
        console.log(data);
         var sd = $.trim(data);
         $("#recovery_id").html(sd);
       }
     });
   }
   });
     });
</script>
<?php
   }
   ?>