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
   $url = 'asset/asset_panel/asset_field_dtls.php';
   $menuid = getMenuById($con,$url);
   if(isset($_GET['id'])){
     $id = $_GET['id']; 
     $vw = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE  x.`sub_type_id`='$id'and x.`sub_type_id` = y.`id`");
     
     $ftch_dtl = mysqli_fetch_object($vw);
     $status = $ftch_dtl->status;
     $stage = $ftch_dtl->stage;
   }
   ?>

<div id="page-wrapper">
   <section class="top-sec">
    <div class="row">
         <div class="col-lg-4 col-md-2 col-sm-3 col-xs-3">
            <h4 class="">ASSET FIELD UPDATE</h4>
         </div>
         <div class="col-lg-4 col-md-8 col-sm-8 col-xs-8"></div>
         <div class="col-lg-4 col-md-2 col-sm-1 col-xs-1">
            <div class="list_icon text-right mt-1">
               <a href="asset_field_dtls.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
            </div>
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
               <input type="hidden" name="hidd_id" id="hidd_id" value="<?php echo $ftch_dtl->sub_type_id; ?>">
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
         data: {s_t: subtype},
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
            