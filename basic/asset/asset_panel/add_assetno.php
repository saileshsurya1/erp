<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../workflownotif.php');
   include_once('../../approvalmatrixfunction.php');
   require_once '../../new_header.php';
   ?>
<?php
   $id=$_GET['id'];
   $status = $_GET['status'];
   if(isset($_POST['itemsbmt'])){
   $asset_no = $_POST['ass_no'];
   $assaign_to = $_POST['ass_to'];
   $assaign_dt = $_POST['from_date'];
   $project_site = $_POST['site'];
   $status = $_POST['status'];
   // echo "$status";exit;
   $created_on = date('Y-m-d H:i:s');
   $created_by = $_SESSION['ERP_SESS_ID'];
   $used = $_POST['used'];
   // $get_asset_no = mysqli_query($con, "SELECT asset_no FROM aset_stock_assaignment WHERE asset_no = '$asset_no'");
   //  if(mysqli_num_rows($get_asset_no) > 0) {
      // if($status == 6){
    
      $update = mysqli_query($con,"UPDATE `aset_stock_assaignment` SET `assaign_to`='$assaign_to',`assaign_dt`='$assaign_dt',`project_site`='$project_site',`created_on`='$created_on',`appr_status` = '0',`stage`='0' WHERE `asset_no` = '$asset_no' ORDER BY id DESC LIMIT 1");


//     }
//     if($status == 1){

//       $query = " INSERT INTO aset_stock_assaignment(used, assaign_to, assaign_dt, project_site, asset_no, recovery_date, created_on, apprver_id, apprve_date, status, appr_status, stage, created_by, rcvry_sts) VALUES ('0','$assaign_to','$assaign_dt', '$project_site', '$asset_no', '0000-00-00','$created_on','0','0000-00-00', '0','0','0','$created_by','1')";
// }
   // $sqlqry = mysqli_query($con, $query);
   // $last_id = mysqli_insert_id($con);

   $query2 = "INSERT INTO `aset_stock_assign_msg_dtls`(`stock_assign_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`) VALUES ('$id ', '$created_by', '0', '0', '0','', '','$created_on')";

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

if($result2){
    $qtr = mysqli_query($con, "SELECT x.*, y.* FROM  aset_stock_entry  x, aset_item_creation  y WHERE  x.auto_serial = '$asset_no' AND x.item_name = y.id");

    $fetch = mysqli_fetch_object($qtr);
    $emp_qry = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE `id`='$assaign_to'");
    $emp_data = mysqli_fetch_object($emp_qry);

    $created_on = date('Y-m-d H:i:s');
    $page_url = "asset/asset_panel/stock_assign.php";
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
      $msg1 =  "Asset named ".$fetch->name." with asset code ".$asset_no." assigned to ".$emp_data->fullname." and waiting for 1st stage approval in your side.";
      $page_url = "asset/asset_panel/stock_assign.php";
      saveNotice($con, $last_id, "stock assign", '', "asset/asset_panel/stock_assign.php?id=" . $id . "&menuid=" . $menuid . "", '', $msg1, $reciever, $sessionid, $created_on);
      echo "<script>alert('Asset Reassign Successfully.');window.location.replace('manage_stock_assign.php');</script>";
    }
   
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
        <h4 class="alert-success p-3 fw-bolder">Manage Assignment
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
                  <form name="form" method="POST" class="forms-sample" action="">
                     <?php 
                        if(isset($_GET['aset_no'])) {
                          $asset = $_GET['aset_no'];
                        
                          $query = mysqli_query($con, "SELECT x.*,x.id as xid,y.*,z.sub_type  FROM vw_aset_stock_assaignment  x, aset_stock_entry y, aset_item_creation z Where x.asset_no = '$asset'  AND x.asset_no = y.auto_serial AND y.item_name = z.id order by x.id DESC LIMIT 1");
                           $ftch_dtl = mysqli_fetch_object($query);
                        ?>
                     <div class="">
                        <div class="row" >
                           <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="name">Asset No:</label>
                                 <input type="hidden" class="form-control" name="status" id="status" autocomplete="off" value="<?php 
                                 $qry = mysqli_query($con,"SELECT appr_status FROM aset_stock_assaignment WHERE asset_no='$asset' ORDER BY id DESC LIMIT 1");

                                 $ftch = mysqli_fetch_object($qry);
                                 echo $ftch->appr_status; 
                                 ?>" readonly>
                                 <input type="text" class="form-control" name="ass_no" id="ass_no"  autocomplete="off" value="<?php echo $ftch_dtl->asset_no; ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="clearfix"></div>
                        <div class="row">
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="name">Name</label>
                                 <input type="text" class="form-control" name="name" id="name" autocomplete="off" value="<?php echo htmlspecialchars($ftch_dtl->description); ?>" readonly>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="serial_no">Asset Serial No</label>
                                 <input type="text" class="form-control" name="serial_no" id="serial_no" autocomplete="off" value="<?php echo $ftch_dtl->serial_no; ?>" readonly>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="Used_Person">Used To Person</label>
                                 <input type="text" class="form-control" name="Used_Person" id="Used_Person"  autocomplete="off"  value="<?php echo $ftch_dtl->fullname; ?>" readonly>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="Fdate">From Date</label>
                                 <input type="text" class="form-control" name="Fdate" id="Fdate" autocomplete="off"   value="<?php echo $ftch_dtl->assaign_dt; ?>" readonly>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="Tdate">To Date</label>
                                 <input type="text" class="form-control" name="Tdate" id="Tdate"  autocomplete="off" value="<?php $date = date('Y-m-d');
                                    echo $date;?>" readonly>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="p_site">Project Site</label>
                                 <input type="text" class="form-control" name="p_site" id="p_site" autocomplete="off" value="<?php echo $ftch_dtl->project_site; ?>" readonly>
                              </div>
                           </div>
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <div class="form-group">
                                 <!--  <label>&nbsp;</label> -->
                                 <input type="button" name="hstryshow"  id="hstryshow"
                                    value="View History" class="btn btn-primary mr-2 mb-1">
                                 <input type="button" name="matainshow"  id="matainshow"
                                    value="View Maintenance Request" class="btn btn-success mr-2 mb-1">
                                 <input type="button" name="upmaintain"  id="upmaintain"
                                    value="Updated Maintenance History" class="btn btn-primary mr-2 mb-1">
                              </div>
                           </div>
                        </div>
                        <div class="row">
                           <div id="asset_history"></div>
                        </div>
                        <!--     <div class="row"> -->
                        <div id="asset_maintainance"></div>
                        <div class="row">
                           <!-- <div class="col-lg-4" >
                              <div class="form-group">
                                 <label for="assaigned_to">Assigned To:</label>
                                 <select name="ass_to" id="ass_to" class="form-control-select" >
                                    <option value=''>Type to Select Name</option> -->
                                    <?php
                                       // $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                       // $efq=mysqli_query($con,$eq); 
                                       
                                       // while ($egq = mysqli_fetch_object($efq))
                                       // { 
                                       // echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
                                       
                                       // }
                                       ?>
                                 <!-- </select>
                              </div>
                           </div> -->
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="ass_to">Assign To:</label>
                                 <select name="ass_to" id="ass_to" class="form-control select2">
                                    <option value=''>Type to Select Name</option> -->
                                    <?php
                                       $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                       $efq=mysqli_query($con,$eq); 
                                       
                                       while ($egq = mysqli_fetch_object($efq))
                                           { 
                                         echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
                                           }
                                       ?>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" >
                              <div class="form-group">
                                 <label for="from_date">From Date:</label>
                                 <input type="text" class="form-control" name="from_date" id="from_date" autocomplete="off">
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" >
                              <div class="form-group">
                                 <label for="from_date">Project Site:</label>
                                 <input type="text" class="form-control" name="site" id="site"  autocomplete="off" >
                              </div>
                           </div>
                        </div>
                        <?php
                           if($ftch_dtl->sub_type == '6') {
                              $ptl = mysqli_query($con, "SELECT * FROM `aset_vehicle_report`WHERE`aset_no` = '$asset' ORDER BY id DESC LIMIT 1");
                              //echo"SELECT * FROM `aset_vehicle_report`WHERE`aset_no` = '$asset' ORDER BY id DESC LIMIT 1";exit;

                              $ptl_ftch = mysqli_fetch_object($ptl);
                            ?>
                        <div class="row">
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="km_read">Present KM Reading:</label>
                                 <input type="text" name="km_read"  id="km_read" class="form-control" autocomplete="off" onkeypress="return validateNumber(event);" value="<?php if(mysqli_num_rows($ptl) > 0) {echo $ptl_ftch->pr_reading;}else{ echo "0000";} ?>" readonly>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="read_date">Reading Date:</label>
                                 <input type="text" name="read_date"  id="read_date" class="form-control" autocomplete="off" value="<?php echo $ptl_ftch->date; ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <?php } ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                           <input type="submit" name="itemsbmt"  id="itemsbmt"
                              value="SUBMIT" class="btn btn-success pull-right">
                        </div>
                        <?php
                           } else {
                           ?>
                        <!-- <div class="row" >
                           <div class="col-lg-8" >
                               <div class="form-group">
                                 <label for="ass_no">Asset No:</label>
                                 <input type="text" class="form-control" name="ass_no" id="ass_no" autocomplete="off" >
                               </div>
                             </div>
                              <div class="col-lg-4" >
                               <div class="form-group">
                               <label>&nbsp;</label>
                                <input type="button" name="tasksbmt"  id="tasksbmt"
                              value="SEARCH" class="btn btn-success mr-2" style="margin-top: 20px;" >
                             </div>
                           </div> 
                           </div> -->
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
                              <input type="button" name="tasksbmt" id="tasksbmt" value="SEARCH" class="btn btn-success mr-2" style="margin-top: 20px;">
                           </div>
                        </div>
                        <div class="row">
                           <div id="used_details"></div>
                        </div>
                        <div class="row">
                           <div id="used_details_data"></div>
                        </div>
                        <div class="row">
                           <div id="assaignment_details"></div>
                        </div>
                        <?php } ?>
                  </form>
               </div>
            </div>
         </div>
        </div>
    </div>
</section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script type="text/javascript">
   $(document).ready(function(){
       startclock ();
       // 
       // $("#ass_no").blur(function(){
       $('#tasksbmt').click(function(){
             var asset = $("#ass_no").val();
             // console.log(asset);
             if( asset != ''){
             $.ajax({
               url:"stock.php",
               data:{s_id:asset},
               type:'POST',
               success:function(data) { 
   
                 var sd = $.trim(data);
                 $("#used_details").html(sd);
   
               }
   
                   });
                   $.ajax({
                     url:"user_dtl.php",
                     data:{s_id:asset},
                     type:'POST',
                     success:function(data) {
   
                     var sd = $.trim(data);
                     $("#used_details_data").html(sd);
   
                     }
                   });
   
                   $.ajax({
                     url:"aset_manage_feild.php",
                     data:{use:asset},
                     type:'POST',
                     success:function(data) {
   
                     var sd = $.trim(data);
                     $("#assaignment_details").html(sd);
               // $("#tasksbmt").css("visibility", "hidden");
               }
             });
           }
       });
   
       $('#from_date,#read_date').datetimepicker({
   
       format:'YYYY-MM-DD',
   
       widgetPositioning:{
       horizontal: 'auto',
       vertical: 'bottom'
   
       }
       });
   });
</script>
<script type="text/javascript">
   $(document).ready(function(){
       $("#hstryshow").click(function(){
       var asset = $("#ass_no").val();
   
       if( asset != ''){
   
           $.ajax({
           url:"viewhistory.php",
           data:{s_id:asset},
           type:'POST',
           success:function(data) {
   
           var sd = $.trim(data);
           $("#asset_history").html(sd);
           // $("#asset_history").show();
           }
           });
       }
       });
       $("#matainshow").click(function(){
           var asset = $("#ass_no").val();
           if( asset != ''){
           $.ajax({
           url:"viewmaintain.php",
           data:{s_d:asset},
           type:'POST',
           success:function(data) {
   
           var sd = $.trim(data);
           $("#asset_history").html(sd);
           // $("#asset_history").show();
   
           }
           });
           }
       });
       $("#upmaintain").click(function(){
           var asset = $("#ass_no").val();
   
           if( asset != ''){
   
           $.ajax({
           url:"aset_updated_mainten_history.php",
           data:{a_id:asset},
           type:'POST',
           success:function(data) {
   
           var sd = $.trim(data);
           $("#asset_history").html(sd);
           // $("#asset_history").show();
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
<script type="text/javascript">
   $(document).ready(function(){
   $("#itemsbmt").click(function(){
     var asset_no = $("#ass_no").val();
     var subtype = $("#used").val();
     var assaign_to = $("#ass_to").val();
     var assaign_date = $("#from_date").val();
     var project_site = $('#site').val();
     var km_read = $("#km_read").val();
     var km_read_date = $("#read_date").val();
   
     if( asset_no ==''){
     $('#ass_no').css("border","2px solid #ec1313");
     alert("Please provide required asset no");
     $('#ass_no').focus();
     return false;
     }
     if( subtype =='0'){
       $('#ass_no').css("border","1px solid #D3D3D3");
     $('#used').css("border","2px solid #ec1313");
     alert("Please provide the entered asset is new or old");
     $('#used').focus();
     return false;
     }
     if( assaign_to ==''){
       $('#ass_no,#used').css("border","1px solid #D3D3D3");
     $('.form-control-select').css("border","2px solid #ec1313");
     alert("Provide assign_to ");
     $('.form-control-select').focus();
     return false;
     }
     if( assaign_date ==''){
       $('#ass_no,#used').css("border","1px solid #D3D3D3");
        $('.form-control-select').css("border","1px solid #D3D3D3");
     $('#from_date').css("border","2px solid #ec1313");
     alert("Mention the date of asset assign");
     $('#from_date').focus();
     return false;
     }
     if( project_site ==''){
       $('#ass_no,#ass_to,#used,#from_date').css("border","1px solid #D3D3D3");
       $('.form-control-select').css("border","1px solid #D3D3D3");
     $('#site').css("border","2px solid #ec1313");
     alert("Provide the location in which project is alerted");
     $('#site').focus();
     return false;
     }
     if( km_read ==''){
       $('#ass_no,#ass_to,#used,#from_date,#site').css("border","1px solid #D3D3D3");
       $('.form-control-select').css("border","1px solid #D3D3D3");
     $('#km_read').css("border","2px solid #ec1313");
     alert("Provide the vechile last runed km reading");
     $('#km_read').focus();
     return false;
     }
     if( km_read_date ==''){
       $('#ass_no,#ass_to,#from_date,#used,#site,#km_read').css("border","1px solid #D3D3D3");
       $('.form-control-select').css("border","1px solid #D3D3D3");
     $('#read_date').css("border","2px solid #ec1313");
     alert("Provide the vechile last runned km reading updated date");
     $('#read_date').focus();
     return false;
     }
     else {
         return true;
     }
   });
   });
</script>
<script type="text/javascript">
   function validateNumber(event) {
     var key = window.event ? event.keyCode : event.which;
     if (event.keyCode === 8 || event.keyCode === 46) {
         return true;
     } else if ( key < 48 || key > 57 ) {
         return false;
     } else {
         return true;
     }
   };
</script>