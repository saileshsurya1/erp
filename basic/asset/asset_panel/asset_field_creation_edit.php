<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../workflownotif.php');
   include_once('../../approvalmatrixfunction.php');
   $createdby = $_SESSION['ERP_SESS_ID'];
   ?>
<?php require_once '../../new_header.php' ?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<style type="text/css">
    .iti {
    position: relative;
    display: block;
}
</style>

<?php 
if(isset($_POST['update'])) { // Update querya
  $id            = $_GET['id']; 
  $rid         = $_GET['rid'];
  $fieldname      = $_POST['feildentry'];
  $sessionid   = $_SESSION['ERP_SESS_ID'];
  $ip_addrs   = $_SERVER['REMOTE_ADDR'];

  $sql = mysqli_query($con, "UPDATE `aset_feild_entry` SET `feild_name`='".$fieldname."',`status`='0',`aprvl_stage`='0',`fltr_status`='2' WHERE sub_type_id ='$id' AND id='$rid'");

  //$sql = mysqli_query($con, $qry);
  
  $qryvls = "INSERT INTO `aset_feild_msg_dtls`(`feild_id`, `feild_subtype_id`, `approved_by`, `status`, `app_status`, `stage_no`,`stage_remark`, `ip_addrs`) VALUES ('$rid','$id','$sessionid','0','0','0','Raised','$ip_addrs')";

  $sql1 = mysqli_query($con, $qryvls);

  if ($sql) {
    $created_on = date('Y-m-d H:i:s');
    $page_url = "asset/asset_panel/asset_field_appr.php";
    $menuid = getMenuById($con,$page_url);
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

     $stage_no = 0;
     $status = 0;
     $deptid = getdeptid($con,$sessionid);
     $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
     $last_id = mysqli_insert_id($con);

     $sub_type_qry = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND y.`id`='$id'");
     
     $sub_type_name = mysqli_fetch_object($sub_type_qry);

     $msg1 = "In Field details of asset module AFTER RECHECK Field name ".$fieldname." added under sub type ".$sub_type_name->subtypenm." added by ".$_SESSION['ERP_SESS_FULLNAME']."  waiting for 1st stage approval.";

     saveNotice($con, $rid, "Asset Field", '', "asset/asset_panel/asset_field_creation_view.php?id=" . $id . "&xid=" . $rid . "&sub_type_id=".$id."", '', $msg1, $reciever, $sessionid, $created_on);
  
  echo"<script>alert('Asset item Updated successfully');
                document.location.href='add_asset_field.php';</script>";
}
}
?>
<?php
   $url = 'asset/asset_panel/asset_field_appr.php';
   $menuid = getMenuById($con,$url);
   if(isset($_GET['id'])) {
     $id = $_GET['id']; 
     $rid = $_GET['rid']; 

     $vw = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE  x.`sub_type_id`='$id' and x.`sub_type_id` = y.`id`");
    
     $ftch_dtl = mysqli_fetch_object($vw);
   }
   ?>
<div id="page-wrapper">
   <section class="top-sec">
    <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Field Update
               <span class="float-right list_icon mt-1">
                   <a href="asset_field_appr.php" ><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
         </div>
      </div>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <form name="form" method="post" class="forms-sample">
               <div class="form-row mt-1">
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname"> Sub Type:</label>
                        <?php echo $ftch_dtl->subtypenm; ?>                       
                     </div>
                  </div>
               </div>
               <input type="hidden" name="hidd_id" id="hidd_id" value="<?php echo $id; ?>">
               <input type="hidden" name="row_id" id="row_id" value="<?php echo $rid; ?>">
               <div class="col-lg-12">
                  <div id="field_entry"></div>
               </div>
               <div class="col-lg-12">
                  <div id="field_entry_vechile"></div>
               </div>
               <div class="col-lg-12">
                  <div id="field_add"></div>

                </div>
                <div class="col-lg-12">
                    <input type="submit" name="update"  id="update" value="UPDATE" class="btn btn-success mr-2"  class="btn btn-success mr-2" style="float: right;" >  
                </div>
           </form>
       </div>
   </div>
</section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });
</script>
<script type="text/javascript">
   $(document).ready(function(){
      $("#approvalAction").hide();
     ezoom.onInit($('#imgDiv img'), {
        hideControlBtn: false,
        onClose: function (result) {
           console.log(result);
        },
        onRotate: function (result) {
           console.log(result);
        },
     });
   });
</script>
<script type="text/javascript">
   $(document).ready(function() {
     var subtype = $("#hidd_id").val();
     var id = $("#row_id").val();
     if (subtype != '') {
       $.ajax({
         url: "feil_entry1.php",
         data: {s_id: subtype},
         type: 'POST',
         success: function(data) {
           var sd = $.trim(data);
           $("#field_entry").html(sd);
         }
       });
   
       $.ajax({
         url: "add_field.php",
         data: {s_t: subtype,id:id},
         type: 'POST',
         success: function(data) {
           var sd = $.trim(data);
           $("#field_add").html(sd);
         }
       });
       if (subtype == '6') {
         $.ajax({
           url: "field_entry2.php",
           data: {s_ty: subtype},
           type: 'POST',
           success: function(data) {
             var sd = $.trim(data);
             $("#field_entry_vechile").html(sd);
           }
         });
       } else {
         $("#field_entry_vechile").html('');
       }
       $("#tsksbmt").css("visibility", "visible");
     }
   });
</script>
            