<?php 
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../workflownotif.php');
   include_once('../../approvalmatrixfunction.php');
   require_once '../../new_header.php';
   ?>
<?php
//if(isset($_GET['id'])){
if(isset($_POST['update'])){
   // echo "<pre>";print_r($_POST);exit;
  $id_fetch = $_GET['id'];
  $asset_no= $_POST['aname'];
  $created_on = date('Y-m-d');
  $total_cost = $_POST['estimated_cost'];
  $stage_no = 0;
  $status = 0;
  $abc = mysqli_query($con, "UPDATE aset_req_details SET asset_id ='$asset_no',total_amount = '$total_cost',appr_status='0',stage_no='0' WHERE id = '$id_fetch'");

  // $msg = mysqli_real_escape_string($con, $_POST['message_level']) ;
  // $created_on = date('Y-m-d H:i:s');
  // $req_by =$_SESSION['ERP_SESS_ID'];
  // $mess_age =  mysqli_query($con,"UPDATE `aset_req_msg` SET `req_id`='$id_fetch',`message`='$msg',`message_by`='$req_by',`created_on`='$created_on',`status`=1 WHERE `req_id` = '$id_fetch'");

$sql = mysqli_query($con, "DELETE FROM aset_feild_entry_maintain WHERE aset_id='$id_fetch'");
$total = count($_POST['changes_required']);
  for($i = 0; $i < $total; $i++) { 
    $changes_required        = $_POST['changes_required'][$i];
    $amount          = $_POST['amount'][$i];
    $sql = mysqli_query($con,"INSERT INTO `aset_feild_entry_maintain`(`aset_id`, `feild_name`, `amount`, `date`) VALUES ('$id_fetch','$changes_required','$amount','$created_on')");
    

}

if($abc) {

    $created_on = date('Y-m-d H:i:s');
    $page_url = "asset/asset_panel/maintenance_list.php";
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
     $last_id = mysqli_insert_id($con);
    
     $notificationmsg = "In Maintenance Request with asset no. ".$asset_no." AFTER RECHECK by ".$_SESSION['ERP_SESS_FULLNAME']." with amount ".$total_cost." waiting for 1st stage approval.";

     // sendWfnotification($con, $notificationmsg, $last_id, "Maintenance Request", '', '',$reciever,"asset/asset_panel/maintenance_list.php?id=".$last_id."&menuid=".$menuid."", $sessionid);

     saveNotice($con, $id_fetch,"Maintenance Request", '', "asset/asset_panel/maintenance_view.php?id=".$id_fetch."&a_id=".$asset_no."", '', $notificationmsg, $reciever, $sessionid, $created_on);
     
      echo "<script>alert('Maintenance request created successfully.');window.location.replace('maintenance_list.php');</script>";
  }           
}
//}
?>

<?php
if(isset($_GET['id'])) {
$id = $_GET['id'];
$edit_data = mysqli_query($con,"SELECT x.*,y.aset_id,y.feild_name,z.req_id,z.message as zmsg FROM aset_req_details x,aset_feild_entry_maintain y,aset_req_msg z WHERE x.id = y.aset_id AND x.id = z.req_id AND x.id = '$id'");

$edit_value = mysqli_fetch_object($edit_data);
//echo"<pre>";print_r($edit_value);
}
?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<!-- // Used For Auto Typing Search-->
<style type="text/css">
   .iti {
   position: relative;
   display: block;
   }
</style>
<script type="text/javascript">
$(document).ready(function() 
    {
    var max_fields      = 5; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
      
           $(wrapper).append('<div id="append" class = "row"><div class="col-lg-3"></div><div class="col-lg-6"><div class="form-group mx-2"><input type="text" name="changes_required[]" id="changes_required" class="form-control" required ></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="amount[]" id="amount" class="form-control amount" required></div></div> <button class="btn btn-danger btn-xs remove_field mt-1 m-2">x</button></div>'); //add input box
    } 
 $(".amount").keyup(function(){
    getTotal();
      });
    });
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append').remove(); x--;
    })
});
</script>
<script type="text/javascript">
       $(document).ready(function () {
        $("#aname").change(function(){
          var ass_name = $("#aname").val();
          //console.log(ass_name);
                 if( ass_name != '')
          {
              $.ajax({
                url:"asset_details.php",
                data:{s_id:ass_name},
                type:'POST',
                success:function(data) { 
                  var sd = $.trim(data);
                  $('#asset_details').html(sd);
                  //console.log(data);
                }
              });
              $.ajax({
                url:"aset_maintainance_req.php",
                data:{s_d:ass_name},
                type:'POST',
                success:function(data) { 
                  var sd = $.trim(data);
                  $('#asset_maintainance_req').html(sd);
                }
              });
            }
          });
        });
</script>
<script type="text/javascript">
 $(document).ready(function () {
  $("#history").click(function(){
     var asset_name = $("#aname").val();
      console.log(asset_name);
      $.ajax({
            url:"histry_maintain.php",
            data:{s_d:asset_name},
            type:'POST',
            success:function(data) { 
              var sd = $.trim(data);
              $('#maintain_history').html(sd);
            }
          });
         });
       }); 
</script>
<script type="text/javascript">
      $(document).ready(function () {
         $(".amount").keyup(function(){
             getTotal();
         });
      });
      function getTotal()
      {
        var amt=0 ;
        $( ".amount" ).each(function() {

               amt += Number($( this ).val());
               // alert(amt);
            });
        $('#estimated_cost').val(amt);
      }
</script>
<script type="text/javascript">
     $(document).ready(function () {
       $('#present_r_dt').datetimepicker({
         format:'YYYY-MM-DD',
         widgetPositioning:{
          horizontal: 'auto',
          vertical: 'bottom'
      }
      });
     $('#present_r_dt_tyre').datetimepicker({
      format:'YYYY-MM-DD',
        widgetPositioning:{
          horizontal: 'auto',
          vertical: 'bottom'
        }
      });       
    });
</script>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h4 class="alert-success p-3 fw-bolder text-center">Maintenance Request Update
                     <span class="float-right list_icon mt-1">
                         <a href="maintenance_list.php" ><i class="fa-duotone fa-square-left fa-xl"></i></a>
                      </span>
                  </h4>
               </div>
           </div>
      <?php
         if(isset($_GET['id']))
         {
           $id_main = $_GET['id'];
          //echo "$id";exit;
           $idquery = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE  id = '$id'");
           $id_fetch = mysqli_fetch_object($idquery);
           $category = $id_fetch->aset_category; 
           $subcategory = $id_fetch->aset_subcatagory;
           ?>
      <input type="hidden" name="cat_name" id="cat_name" value="<?php echo $category;?>">
      <input type="hidden" name="subcat_name" id="subcat_name" value="<?php echo $subcategory;?>">
      <?php } ?>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-body p-1">
                  <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                     <input type="hidden" name="req_by" id="req_by" class="form-control" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>" readonly>
                     <fieldset>
                        <legend>Maintenance</legend>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <?php
                               if(isset( $_SESSION['ERP_SESS_ID'])) {
                               $id = $_SESSION['ERP_SESS_ID'];
                                }
                               ?>
                               <?php
                                 if(isset($_GET['id']))
                                 {
                                  $id_ftch = $_GET['id'];
                                 $pq = "SELECT x.*,y.*,z.name FROM aset_req_details x,aset_stock_entry y,aset_item_creation z WHERE x.asset_id = y.auto_serial AND y.item_name = z.id AND x.id = '$id_ftch'"; 
                                            $pfq=mysqli_query($con,$pq);
                                         $pgq = mysqli_fetch_object($pfq);
                                   }         
                                 ?>
                              <label for="req_by">Asset Name</label>
                              <select name="aname" id="aname" class="form-control select2">
                                <option selected value="<?Php echo $pgq->auto_serial; ?>"><?Php echo $pgq->description; ?></option>
                                    <?php
                                    $pq = "SELECT x.* ,x.id as xid, y.*,y.id as yid,z.name FROM aset_stock_assaignment x,aset_stock_entry y,aset_item_creation z WHERE x.asset_no = y.auto_serial AND  y.item_name = z.id AND x.assaign_to = '$id' "; 
                                          $pfq=mysqli_query($con,$pq);
                                          while ($pgq = mysqli_fetch_object($pfq))
                                          { 
                                          echo '<option value="'. $pgq->auto_serial . '">' . $pgq->description."(".$pgq->auto_serial.")" .'</option>';
                                          }
                                          ?>


                                        
                                </select>
                              <!-- ID For Who given the Task -->
                              
                           </div>


                        </div>
                           <div id="asset_details">
                            <div class="col-lg-3">
                               <div class="form-group">
                                 <label for="ser_no">Serial No:</label>
                                 <input type="text" name="ser_no" id="ser_no" class="form-control" value="<?php 
                                   $duery = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE `auto_serial`  =  '$edit_value->asset_id'");

                                    $ftch_aset_no = mysqli_fetch_object($duery);
                                 echo $ftch_aset_no->serial_no; ?>" readonly>
                               </div>
                             </div>
                             <div class="col-lg-3">
                               <div class="form-group">
                                 <label for="ser_no">Purchase Dt:</label>
                                 <input type="text" name="ser_no" id="ser_no" class="form-control" value="<?php echo $ftch_aset_no->date_purchase; ?>" readonly>
                               </div>
                             </div>
                             <div class="col-lg-3">
                               <div class="form-group">
                                 <label for="ser_no">Warrenty Valid Upto:</label>
                                 <input type="text" name="ser_no" id="ser_no" class="form-control" value="<?php echo $ftch_aset_no->warrenty; ?>" readonly>
                               </div>
                             </div>
                        </div>
                        
                           <!-- div class="col-lg-3">
                               <div class="form-group">
                                 <label for="ser_no">Serial No:</label>
                                 <input type="text" name="ser_no" id="ser_no" class="form-control" value="<?php 
                                   $duery = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE `auto_serial`  =  '$edit_value->asset_id'");

                                    $ftch_aset_no = mysqli_fetch_object($duery);
                                 echo $ftch_aset_no->serial_no; ?>" readonly>
                               </div>
                             </div>
                             <div class="col-lg-3">
                               <div class="form-group">
                                 <label for="ser_no">Purchase Dt:</label>
                                 <input type="text" name="ser_no" id="ser_no" class="form-control" value="<?php echo $ftch_aset_no->date_purchase; ?>" readonly>
                               </div>
                             </div>
                             <div class="col-lg-3">
                               <div class="form-group">
                                 <label for="ser_no">Warrenty Valid Upto:</label>
                                 <input type="text" name="ser_no" id="ser_no" class="form-control" value="<?php echo $ftch_aset_no->warrenty; ?>" readonly>
                               </div>
                             </div> -->

                     </fieldset>
                     <fieldset>
                        <legend>Maintenace Required</legend>
                        <div class="input_fields_wrap">
                           <!-- <div class="row"> -->
                              <div class="col-lg-3">
                                 <label for="changes_required" class="mt-3">Changes Required:</label>
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group">
                                   <?php
                                      $id_ftch = $_GET['id'];
                                      $asset = $_GET['asset_id'];
                                      $vet = mysqli_query($con,"SELECT * FROM `aset_feild_entry_maintain` WHERE `aset_id` = '$id_ftch'");
                                        while($ftch = mysqli_fetch_object($vet))
                                        {
                                          $total = count($ftch->feild_name);
                                              for($i = 0; $i < $total; $i++) { 
                                                ?>
                                                  <input type="text" name="changes_required[]" id="changes_required" class="form-control" style="margin-top: 20px;" value="<?php echo $ftch->feild_name;?>">
                                                  <input type="hidden" name="changes_required_hidden[]" id="changes_required" class="form-control" style="margin-top: 20px;" value="<?php echo $ftch->id;?>">
                                                    <?php
                                               }
                                        }
                                    ?>
                                 </div>
                              </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="amount">Amount</label>
                                        <?php
                                          $id_ftch = $_GET['id'];
                                          $asset = $_GET['asset_id'];
                                          $vet = mysqli_query($con,"SELECT * FROM `aset_feild_entry_maintain` WHERE `aset_id` = '$id_ftch'");

                                          while($ftch = mysqli_fetch_object($vet))
                                          {
                                            $total = count($ftch->amount);
                                          
                                                for($i = 0; $i < $total; $i++) { 
                                                  ?>
                                                  
                                                    <input type="text" name="amount[]" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" id="amount" class="form-control amount" value="<?php echo $ftch->amount;?>" style="margin-bottom:20px;">
                                                    <input type="hidden" name="amount_hidden[]" id="amount" class="form-control " value="<?php echo $ftch->id;?>" style="margin-bottom:20px;">
                                                    <?php
                                                 }
                                            }
                                         ?>
                                </div>
                            </div>
                            <div class="col-lg-1">
                                <div class="form-group">
                                   <button class="add_field_button btn btn-primary btn-xs mt-3">+</button>
                                 </div>
                            </div> 
                        </div>   
                           <!-- </div> -->
                              
                        <div id="asset_maintainance_req"></div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="estimated_cost">Total cost</label>
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                           </div>
                        </div>
                        <div class="col-lg-2">
                           <div class="form-group">
                              <input type="text" name="estimated_cost" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" id="estimated_cost" class="form-control" value="<?php echo $edit_value->total_amount?>" readonly> 
                           </div>
                        </div>
                     </fieldset>
                     <fieldset>
                    <?php
                        if(isset($_GET['id']))
                        {
                           ?>
                        <input type="button" name="history" id="history" value="history" class="btn btn-success mr-2" style="float:left;">
                        <?php
                        }else{ ?>

                        <input type="button" name="history" id="history" value="history" class="btn btn-success mr-2" style="float:left;">
                        <?php
                        }
                        ?>
                          <div id='maintain_history'>
                        </div>
                         <?php
                        if(isset($_GET['id']))
                        {
                           ?>
                        <div class="col-lg-12">
                           <input type="submit" value="Update" name="update" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
                        </div>
                    <?php } ?>
               </fieldset> 
               </form>
            </div>
         </div>
      </div>
</div>
</section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script type="text/javascript">
  $(document).ready(function(){
   $("#reset").on("click", function() {
        window.location.href = "maintenance_form.php";
    });
    
$("#submit").click(function(){
    
var aname = $("#aname").val();
var changes_required = $("#changes_required").val();
var amount = $("#amount").val();
// var amount = $("#amount").val();
var oil = $('#oil_change').is(':checked');
var last_r_km = $("#last_r_km").val();

var present_r_km = $("#present_r_km").val();
var amount_oil = $("#amount_oil").val();
var last_r_dt = $("#last_r_dt").val();
var present_r_dt = $("#present_r_dt").val();
var amount_oil_dt = $("#amount_oil_dt").val();
var tyre_change = $('#tyre_change').is(':checked');
var last_r_km_tyre = $("#last_r_km_tyre").val();
var present_r_km_tyre = $("#present_r_km_tyre").val();
var amount_tyre = $("#amount_tyre").val();
var last_r_dt_tyre = $("#last_r_dt_tyre").val();
var present_r_dt_tyre = $("#present_r_dt_tyre").val();
var amount_tyre_dt = $("#amount_tyre_dt").val();
var estimated_cost = $("#estimated_cost").val();
var req_to = $("#forto").val();
var msg = $("#message_level").val();
// var amount = $("#amount").val();

// var tname = $("#tname").val();

// Checking for Blank Fields.

if( aname ==''){
 
$('.name').css("border","2px solid #ec1313");
alert("Provide asset name ");
$('.name').focus();
return false;
}
if( changes_required ==''){
$('#changes_required').css("border","2px solid #ec1313");
$('.name').css("border","1px solid #D3D3D3");
alert("Provide your changes required");
$('#changes_required').focus();
return false;
}

if( amount ==''){
$('#amount').css("border","2px solid #ec1313");
$('.name').css("border","1px solid #D3D3D3");
$('#aname,#changes_required').css("border","1px solid #D3D3D3");
alert("Please set the amount for changes required");
$('#amount').focus();
return false;
}
if(oil)
{
if(present_r_km ==''){
$('#present_r_km').css("border","2px solid #ec1313");
$('.name').css("border","1px solid #D3D3D3");
$('#aname,#changes_required,#amount').css("border","1px solid #D3D3D3");

alert("Please set the km reading of your vehicle");
$('#present_r_km').focus();
return false;
}
if( amount_oil ==''){
$('#amount_oil').css("border","2px solid #ec1313");
$('.name').css("border","1px solid #D3D3D3");
$('#aname,#changes_required,#amount,#present_r_km').css("border","1px solid #D3D3D3");

alert("Please set your expected amount for oil change ");
$('#amount_oil').focus();
return false;
}

if( present_r_dt ==''){
$('#present_r_dt').css("border","2px solid #ec1313");
$('.name').css("border","1px solid #D3D3D3");
$('#aname,#changes_required,#amount,#present_r_km,#amount_oil').css("border","1px solid #D3D3D3");

alert("Please choose the date of oil change request");
$('#present_r_dt').focus();
return false;
}
if( amount_oil_dt ==''){
$('#amount_oil_dt').css("border","2px solid #ec1313");
$('.name').css("border","1px solid #D3D3D3");
$('#aname,#changes_required,#amount,#present_r_km,#amount_oil,#present_r_dt').css("border","1px solid #D3D3D3");

alert("Please choose the amount of oil change request");
$('#amount_oil_dt').focus();
return false;
}
// if( tyre_change ==''){
// $('#tyre_change').css("border","2px solid #ec1313");
// alert("Please select asset no.");
// $('#tyre_change').focus();
// return false;
// }
}

if(tyre_change)
{
if(  present_r_km_tyre ==''){
$('#present_r_km_tyre').css("border","2px solid #ec1313");
$('.name').css("border","1px solid #D3D3D3");
$('#aname,#changes_required,#amount,#present_r_km,#amount_oil,#present_r_dt,#amount_oil_dt').css("border","1px solid #D3D3D3");

alert("Please set the km reading of your vehicle");
$('#present_r_km_tyre').focus();
return false;
}
if( amount_tyre ==''){
$('#amount_tyre').css("border","2px solid #ec1313");
$('.name').css("border","1px solid #D3D3D3");
$('#aname,#changes_required,#amount,#present_r_km,#amount_oil,#present_r_dt,#amount_oil_dt,#present_r_km_tyre').css("border","1px solid #D3D3D3");

alert("Please set your expected amount for tyre change ");
$('#amount_tyre').focus();
return false;
}
if( present_r_dt_tyre ==''){
$('#present_r_dt_tyre').css("border","2px solid #ec1313");
$('.name').css("border","1px solid #D3D3D3");
$('#aname,#changes_required,#amount,#present_r_km,#amount_oil,#present_r_dt,#amount_oil_dt,#present_r_km_tyre,#amount_tyre').css("border","1px solid #D3D3D3");

alert("Please choose the date of tyre change request");
$('#present_r_dt_tyre').focus();
return false;
}
if( amount_tyre_dt ==''){
$('#amount_tyre_dt').css("border","2px solid #ec1313");
$('.name').css("border","1px solid #D3D3D3");
$('#aname,#changes_required,#amount,#present_r_km,#amount_oil,#present_r_dt,#amount_oil_dt,#present_r_km_tyre,#amount_tyre,#present_r_dt_tyre').css("border","1px solid #D3D3D3");

alert("Please choose the amount of tyre change request");
$('#amount_tyre_dt').focus();
return false;
}
}
if( msg ==''){
  $('.name').css("border","1px solid #D3D3D3");
// $('#message_level').css("border","2px solid #ec1313");
$('#aname,#changes_required,#amount,#present_r_km,#amount_oil,#present_r_dt,#amount_oil_dt,#present_r_km_tyre,#amount_tyre,#present_r_dt_tyre,#amount_tyre_dt').css("border","1px solid #D3D3D3");

    
$('#message_level').css("border","2px solid #ec1313");
alert("Provide a message whom the request is sent ");
$('#message_level').focus();
return false;
}
if( req_to ==''){
$('.name').css("border","1px solid #D3D3D3");
$('#aname,#changes_required,#amount,#present_r_km,#amount_oil,#present_r_dt,#amount_oil_dt,#present_r_km_tyre,#amount_tyre,#present_r_dt_tyre,#amount_tyre_dt').css("border","1px solid #D3D3D3");

    
$('.form-control-select').css("border","2px solid #ec1313");
alert("Provide name of person whom the request is sent ");
$('.form-control-select').focus();
return false;
}

// if( estimated_cost ==''){
// $('#estimated_cost').css("border","2px solid #ec1313");
// alert("Please select asset no.");
// $('#estimated_cost').focus();
// return false;
// }
else {
    return true;
}

});
});

</script>