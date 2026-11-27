<?php
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include_once('../../../workflownotif.php');
   include_once('../../../approvalmatrixfunction.php');
   ?>
<?php
   if(isset($_POST['itemsbmt'])){
   // echo "<pre>"; print_r($_POST); exit;
   $asset_no = $_POST['ass_no'];
   $assaign_to = $_POST['ass_to'];
   $assaign_dt = $_POST['from_date'];
   $project_site = $_POST['site'];
   $created_on = date('Y-m-d H:i:s');
   $created_by = $_SESSION['ERP_SESS_ID'];
   $used = $_POST['used'];
   $ip_addrs = $_SERVER['REMOTE_ADDR'];
   $get_asset_no = mysqli_query($con, "SELECT asset_no FROM aset_stock_assaignment WHERE asset_no = '$asset_no' AND appr_status <> 6");
    if(mysqli_num_rows($get_asset_no) > 0) {
      
      $update = mysqli_query($con,"UPDATE `aset_stock_assaignment` SET `recovery_date` = '$assaign_dt' WHERE `asset_no` = '$asset_no' ORDER BY id DESC LIMIT 1");

    }

      //$query = "INSERT INTO aset_stock_assaignment (`assaign_to`,`used`, `assaign_dt`, `project_site`, `asset_no` , `created_on`, `status`,`appr_status`,`stage`,`created_by`) VALUES ('$assaign_to','$used','$assaign_dt', '$project_site', '$asset_no', '$created_on', '0','0','0','$created_by')";
     $query = " INSERT INTO aset_stock_assaignment(`used`, `assaign_to`, `assaign_dt`, `project_site`, `asset_no`, `recovery_date`, `created_on`, `apprver_id`, `apprve_date`, `status`, `appr_status`, `stage`, `created_by`, `rcvry_sts`) VALUES ('$used','$assaign_to','$assaign_dt', '$project_site', '$asset_no', '0000-00-00','$created_on','0','0000-00-00', '0','0','0','$created_by','1')";


//echo $query;exit;
      $sqlqry = mysqli_query($con, $query);
        $last_id = mysqli_insert_id($con);
       
      $query2 = "INSERT INTO `aset_stock_assign_msg_dtls`(`stock_assign_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$last_id', '$created_by', '0', '0', '0','', '','$created_on','$ip_addrs')";
      $result2 = mysqli_query($con, $query2);

      $qtr = mysqli_query($con, "SELECT x.*, y.* FROM  aset_stock_entry  x, aset_item_creation  y WHERE  x.auto_serial = '$asset_no' AND x.item_name = y.id");
      
      $fetch = mysqli_fetch_object($qtr);
        $sub_type = $fetch->sub_type;
      if($sub_type == '6') {
        $id = $fetch->id;
        $km_reading =$_POST['km_read'];
        $read_date = $_POST['read_date'];
   
    $query1 = "INSERT INTO `aset_km_reading`(`asset_id`, `asset_no`, `km_reading`, `reading_date`, `asset_no_id`) VALUES ('$id', '$asset_no', '$km_reading', '$read_date', ' $last_id')";
    $sql2 = mysqli_query($con, $query1);
 }

   // Notification

if($sqlqry){
    $qtr = mysqli_query($con, "SELECT x.*,x.description as xdesc, y.* FROM  aset_stock_entry  x, aset_item_creation  y WHERE  x.auto_serial = '$asset_no' AND x.item_name = y.id");

    $fetch = mysqli_fetch_object($qtr);
    $emp_qry = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE `id`='$assaign_to'");
    $emp_data = mysqli_fetch_object($emp_qry);

    $created_on = date('Y-m-d H:i:s');
    $page_url = "asset/asset_panel/stock_assignment/stock_assign.php";
    $menuid = getMenuById($con,$page_url);
    $sessionid      = $_SESSION['ERP_SESS_ID'];
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

     $stage_no = 0;
     $status = 0;
     $sessionid      = $_SESSION['ERP_SESS_ID'];
     $deptid = getdeptid($con,$sessionid);
     $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
      $msg1 =  "Asset named ".$fetch->xdesc." with asset no. ".$asset_no." assigned to ".$emp_data->fullname." and waiting for 1st stage approval in your side.";
      $page_url = "asset/asset_panel/stock_assignment/stock_assign.php";
      // sendWfnotification($con, $msg1, $last_id, "Asset", '', '',  $reciever, "asset/asset_panel/stock_assign.php?id=" . $last_id . "&menuid=" . $menuid . "", $sessionid);
      saveNotice($con, $last_id, "stock assign", '', "asset/asset_panel/stock_assignment/stock_assaign_view.php?aset_no=" . $asset_no . "&id=" . $last_id . "", '', $msg1, $reciever, $sessionid, $created_on);


      echo "<script>alert('Asset Allotted Successfully.');window.location.replace('manage_stock_assign.php');</script>";
    }
   
}
   ?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<!-- date picker -->
<link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
<script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
<!-- date picker -->
<style type="text/css">
   .iti {
   position: relative;
   display: block;
   }
</style>
<?php require_once '../../../new_header.php' ?>
<div id="page-wrapper">
<section class="top-sec">
   <div class="row">
     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">Asset Stock Assignment 
                 <span class="float-right list_icon mt-1">
                     <a href="manage_stock_assign.php"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
           </div>
      <?php
         if(isset($_GET['aset_no'])) {
           ?>
      <?php if(isset($_GET['msg'])) { 
         $msg = $_GET['msg'];
         echo "<i style=color:#33D15B;>".$msg."</i>";
         } ?>
      <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
      <?php if(isset($upmsg)) { echo "<i style=color:#33D15B;>".$upmsg."</i>"; } ?>
      <?php
         }
         else{
          ?>
      <?php if(isset($_GET['msg'])) { 
         $msg = $_GET['msg'];
         echo "<i style=color:#33D15B;>".$msg."</i>";
         } ?>
      <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
      <?php if(isset($upmsg)) { echo "<i style=color:#33D15B;>".$upmsg."</i>"; } ?>
      <?php } ?>
   </div>
   <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <div class="panel panel-default">
            <div class="panel-body p-1">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <form class="" name="form" method="POST" class="" action="">
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="ass_no">Asset No:</label>
                                <input type="text" class="form-control" name="ass_no" id="ass_no" autocomplete="off" >
                              <!-- <select name="ass_no" id="ass_no" class="form-control" >
                                 <option value="">--Select Asset no.--</option> -->
                              <?php
                                 // $eq = "SELECT id, auto_serial FROM `aset_stock_entry` WHERE asset_type='User' ORDER BY auto_serial DESC";
                                 // $efq = mysqli_query($con, $eq);
                                 
                                 // while ($egq = mysqli_fetch_object($efq)) {
                                 //   $select = '';
                                 //   if ($egq->id == $ftch_dtl->auto_serial) {
                                 //     $select = 'selected';
                                 //   }
                                 //   echo '<option value="' . $egq->id . '"' . $select . '>' . $egq->auto_serial . '</option>';
                                 // }
                                 ?>
                              <!-- </select> -->
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <input type="button" name="tasksbmt"  id="tasksbmt"
                   value="SEARCH" class="btn btn-success mr-2" style="margin-top: 20px;" >
                           </div>
                        </div>
                        
                        <div class="row">
                           <div id="used_details"></div>
                        </div>
                        <!-- <div class="row">
                           <div id="used_details_data"></div>
                        </div>
                        <div class="row">
                           <div id="assaignment_details"></div> -->
                        </div>
                        <?php //} ?>
                  </form>
                  </div>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script type="text/javascript">
     $(document).ready(function(){
      startclock ();
// 
  // $("#ass_no").blur(function(){
    $('#tasksbmt').click(function(){
    var asset = $("#ass_no").val();
     if( asset != ''){
        $.ajax({
            url:"stock_reassign.php",
            data:{s_d:asset},
            type:'POST',
            success:function(data) { 
              var sd = $.trim(data);
              $("#used_details").html(sd);
            }
          });
          // $.ajax({
          //   url:"stock.php",
          //   data:{s_id:asset},
          //   type:'POST',
          //   success:function(data) { 
          //     var sd = $.trim(data);
          //     $("#used_details").html(sd);
          //   }
          // });
          //   $.ajax({
          //   url:"stock_details.php",
          //   data:{s_d:asset},
          //   type:'POST',
          //   success:function(data) {
          //     var sd = $.trim(data);
          //     $("#used_details_data").html(sd);
          //   }
          // });
          //   $.ajax({
          //   url:"stock_assaignment_field.php",
          //   data:{asetno:asset},
          //   type:'POST',
          //   success:function(data) {
          //     var sd = $.trim(data);
          //     $("#assaignment_details").html(sd);
          //     // $("#tasksbmt").css("visibility", "hidden");
          //   }
          // });
       }
function loaddate() {
  $('#pdate,#read_date').datetimepicker({
      format:'YYYY-MM-DD',
      widgetPositioning:{
        horizontal: 'auto',
        vertical: 'bottom'
        }
    });
}
});
});
</script>
<script type="text/javascript">
   $(document).ready(function(){
    $("#tasksbmt").click(function(){
      var asset_no = $("#ass_no").val();
      if( asset_no ==''){
        $('#ass_no').css("border","2px solid #ec1313");
        alert("Please provide the asset no.");
        $('#ass_no').focus();
        return false;
      }  
   });
   });
</script>
