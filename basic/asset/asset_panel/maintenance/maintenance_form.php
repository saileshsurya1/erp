<?php 
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include_once('../../../workflownotif.php');
   include_once('../../../approvalmatrixfunction.php');
   require_once '../../../new_header.php';
   date_default_timezone_set("Asia/Calcutta");
   ?>
<?php
if(isset($_POST['tsksbmt'])){
//echo "<pre>";print_r($_POST);exit;
$asset_no= $_POST['aname'];
$qu = "SELECT id FROM aset_req_details ORDER BY id DESC LIMIT 1";
$qu_con = mysqli_query($con, $qu);
$fetch_ser = mysqli_fetch_object($qu_con);
$ser_id = $fetch_ser->id + 1;
$string = "ASTRM00";
$auto_ser = $string . $ser_id;
$req_by = $_SESSION['ERP_SESS_ID'];
$total_cost = mysqli_real_escape_string($con,$_POST['estimated_cost']);
$created = date('Y-m-d');
$created_on = date('Y-m-d H:i:s');
$ip_addrs    = $_SERVER['REMOTE_ADDR'];

$sql3=  "INSERT INTO `aset_req_details`(`asset_id`, `asset_req_no`, `req_by`, `total_amount`, `date`, `status`, `appr_status`, `stage_no`, `created_on`) VALUES ('$asset_no', '$auto_ser','$req_by', '$total_cost', '$created', '0','0','0','$created_on')";

$sql4 = mysqli_query($con, $sql3);  
$req_id = mysqli_insert_id($con); 
$msg = mysqli_real_escape_string($con, $_POST['message_level']) ;
$created_on = date('Y-m-d H:i:s');

$mess_age =  mysqli_query($con,"INSERT INTO  aset_req_msg (`req_id`, `message`, `message_by`, `created_on`, `status`) VALUES ('$req_id','$msg', '$req_by','$created_on', '1')");

//$req_to = $_POST['forto'];
$created_on = date('Y-m-d H:i:s');   
//$itemmsg      = $_POST['itemmsg'];
$sql8=  "INSERT INTO `aset_req_to`(`req_id`, `req_by`, `req_to`, `date`, `status`, `app_status`, `stage_no`, `stage_remark`, `message`,`ip_addrs`) VALUES ('$req_id', '$req_by','0', '$created_on','0','0','0','','','$ip_addrs')";

$sql9 = mysqli_query($con, $sql8);  
$total = count($_POST['changes_required']);
  for($i = 0; $i < $total; $i++) {
     $feild_name = mysqli_real_escape_string($con,$_POST['changes_required'][$i]);
     // echo $feild_name;
     $amount = mysqli_real_escape_string($con,$_POST['amount'][$i]);
     // echo $amount;
  // if(isset($_POST['changes_required'][$i]) ){
 if(($_POST['changes_required'][$i] )!="" && ($_POST['amount'][$i])!="" ){
$created_on = date('Y-m-d');
$sql5=  "INSERT INTO aset_feild_entry_maintain (`aset_id`,`feild_name`, `amount`, `date`) VALUES ('$req_id', '$feild_name','$amount', '$created_on')";

$sql6 = mysqli_query($con, $sql5);
 if($sql4 && $mess_age && $sql9 && $sql6) {
      // Notification start
    $created_on = date('Y-m-d H:i:s');
    $page_url = "asset/asset_panel/maintenance/maintenance_list.php";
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
    
     $notificationmsg = "In Maintenance Request with asset no. ".$asset_no." is raised by ".$_SESSION['ERP_SESS_FULLNAME']." with amount ".$total_cost." waiting for 1st stage approval.";

     // sendWfnotification($con, $notificationmsg, $last_id, "Maintenance Request", '', '',$reciever,"asset/asset_panel/maintenance_appr.php", $sessionid);

     saveNotice($con, $req_id,"Maintenance Request", '', "asset/asset_panel/maintenance/maintenance_view.php?id=" . $req_id . "&a_id=" . $asset_no . "", '', $notificationmsg, $reciever, $sessionid, $created_on);

     
       echo "<script>alert('Maintenance request created successfully.');window.location.replace('maintenance_list.php');</script>";
}
  }
// }
}
if(isset($_POST['oil_change']))
{
  $oil_change = $_POST['oil_change'];
if(isset($_POST['oil_change'])!= '')
{
  $reading_km = $_POST['present_r_km'];
  $amount_km = $_POST['amount_oil'];
  $reading_dt = $_POST['present_r_dt'];
  $amount_dt = $_POST['amount_oil_dt'];
  $created_on = date('Y-m-d');

  $sql=  "INSERT INTO aset_maintainance_req (`asset_id`,`change_type`, `reading_km`,`amount_km`,`reading_dt`,`amount_dt`,`current_date`) VALUES ('$req_id', '$oil_change','$reading_km' , '$amount_km', '$reading_dt', '$amount_dt', '$created_on')";

  $sql2 = mysqli_query($con, $sql);
}
}
if(isset($_POST['tyre_change']))
{
  $tyre_change = $_POST['tyre_change'];
  $reading_km = $_POST['present_r_km_tyre'];
  $amount_km = $_POST['amount_tyre'];
  $reading_dt = $_POST['present_r_dt_tyre'];
  $amount_dt = $_POST['amount_tyre_dt'];
  $sql1=  "INSERT INTO aset_maintainance_req (`asset_id`,`change_type`, `reading_km`,`amount_km`,`reading_dt`,`amount_dt`,`current_date`) VALUES ('$req_id', '$tyre_change','$reading_km' , '$amount_km', '$reading_dt', '$amount_dt', '$created_on')";
   $sql2 = mysqli_query($con, $sql1);
}
}
  ?>

  <?php
if(isset($_GET['id'])){
if(isset($_POST['update']))
{
  //print_r($_POST);exit();
  $id_fetch = $_GET['id'];
  // echo $id_fetch;
  $asset_no= $_POST['aname'];
  $created_on = date('Y-m-d');
  $total_cost = $_POST['estimated_cost'];
 $abc = mysqli_query($con, "UPDATE aset_req_details SET asset_id ='$asset_no',total_amount = '$total_cost' WHERE id = '$id_fetch'") ;
 $total = count($_POST['changes_required']);
  for($i = 0; $i < $total; $i++)
   { 
  
    if(isset($_POST['changes_required_hidden'][$i]))
    {
      $add_item = mysqli_real_escape_string($con, $_POST['changes_required'][$i]);
      $amount = mysqli_real_escape_string($con, $_POST['amount'][$i]);
    // hidden value
      $total_entry = mysqli_real_escape_string($con, $_POST['changes_required_hidden'][$i]);
      // echo $total_entry;

      $query1 = "UPDATE `aset_feild_entry_maintain` SET `feild_name`='$add_item',`amount`='$amount' WHERE id ='$total_entry'";

      $sql1 = mysqli_query($con, $query1);
    }
    else{
      $add_item = mysqli_real_escape_string($con, $_POST['changes_required'][$i]);
      $vw_details = mysqli_query($con,"SELECT * FROM `aset_feild_entry_maintain` WHERE `feild_name` ='$add_item'") ;
       if(mysqli_num_rows($vw_details) > 0) 
       {
        $amount = $_POST['amount'][$i];
        $total_cost = $_POST['estimated_cost'];
        $total_cost =   $total_cost - $amount;
        $abc = mysqli_query($con, "UPDATE aset_req_details SET total_amount = '$total_cost' WHERE id = '$id_fetch'") ;
         }
         else{
          if(isset($_POST['changes_required'][$i]))
          {
          if(($_POST['changes_required'][$i] )!="")
          {
     //             $feild_name = $_POST['changes_required'][$i];
     // // echo $feild_name;
         $amount = $_POST['amount'][$i];
         $sql=  "INSERT INTO aset_feild_entry_maintain (`aset_id`,`feild_name`, `amount`, `date`) VALUES ('$id_fetch', '$add_item','$amount', '$created_on')";
            $sql2 = mysqli_query($con, $sql);
            // if($sql2) { $upmsg=" Your data is updated."; }
        }
      }
    }
  }
}
if(isset($_POST['oil_change']))
  {
  $oil_change = $_POST['oil_change'];
  echo $oil_change;
  $reading_km = $_POST['present_r_km'];
  $amount_km = $_POST['amount_oil'];
  $reading_dt = $_POST['present_r_dt'];
  $amount_dt = $_POST['amount_oil_dt'];
   $created_on = date('Y-m-d');
     $abc = mysqli_query($con,"SELECT * FROM `aset_maintainance_req` WHERE `asset_id` = '$id_fetch' AND `change_type` = '1' ");
  if(mysqli_num_rows($abc) > '0' )
  {
  $abc = mysqli_query($con, "UPDATE aset_maintainance_req SET reading_km ='$reading_km', amount_km = '$amount_km', reading_dt = '$reading_dt', amount_dt = '$amount_dt' , status ='1' WHERE asset_id = '$id_fetch' AND change_type = '1'") ;
      // echo "UPDATE aset_maintainance_req SET reading_km ='$reading_km',amount_km = '$amount_km', reading_dt = '$reading_dt', amount_dt = '$amount_dt'  WHERE asset_id = '$id_fetch' AND change_type = '1'";
    }
    else{
      $sql=  "INSERT INTO aset_maintainance_req (`asset_id`,`change_type`, `reading_km`,`amount_km`,`reading_dt`,`amount_dt`,`current_date`,`status`) VALUES ('$id_fetch', '$oil_change','$reading_km' , '$amount_km', '$reading_dt', '$amount_dt', '$created_on','1')";
      // 
       $sql_co = mysqli_query($con, $sql);
    }
    }
    else{
     $abc = mysqli_query($con, "UPDATE aset_maintainance_req SET status ='0' WHERE asset_id = '$id_fetch' AND change_type = '1'") ;
   }
  if(isset($_POST['tyre_change']))
   {
    $tyre_change = $_POST['tyre_change'];
    $reading_km = $_POST['present_r_km_tyre'];
    $amount_km = $_POST['amount_tyre'];
    $reading_dt = $_POST['present_r_dt_tyre'];
    $amount_dt = $_POST['amount_tyre_dt'];
    $created_on = date('Y-m-d');
    $abcde = mysqli_query($con,"SELECT * FROM `aset_maintainance_req` WHERE `asset_id` = '$id_fetch' AND `change_type` = '2'");
        if(mysqli_num_rows($abcde) > 0)
    { 
    $abc = mysqli_query($con, "UPDATE aset_maintainance_req SET reading_km ='$reading_km',amount_km = '$amount_km', reading_dt = '$reading_dt', amount_dt = '$amount_dt',status='1'  WHERE asset_id = '$id_fetch' AND change_type = '2'") ;
    }
    else{
    $sql1=  "INSERT INTO aset_maintainance_req (`asset_id`,`change_type`, `reading_km`,`amount_km`,`reading_dt`,`amount_dt`,`current_date`,`status`) VALUES ('$id_fetch', '$tyre_change','$reading_km' , '$amount_km', '$reading_dt', '$amount_dt', '$created_on','1')";
    $sql2 = mysqli_query($con, $sql1);
        }
       }
       else{
         $abc = mysqli_query($con, "UPDATE aset_maintainance_req SET status ='0' WHERE asset_id = '$id_fetch' AND change_type = '2'") ;
       }
        if($abc)
        {
    $msger="Maintenance request updated successfully";
      header("Location: asset_maintainance.php?msg=$msger&id=$id_fetch&asset_id=$asset_no");
  }
  else {
  $msgelu="Unsuccessfull in updating maintenance request...retry again";
}              
}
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
      
           $(wrapper).append('<div id="append" class="row"><div class="col-lg-3"></div><div class="col-lg-6"><div class="form-group"><input type="text" name="changes_required[]" id="changes_required" class="form-control" required ></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="amount[]" id="amount" class="form-control amount" required ></div></div><button class="btn btn-danger btn-xs remove_field">x</button>'); //add input box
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
          // console.log(ass_name);
                 if( ass_name != '')
          {
              $.ajax({
                url:"asset_details.php",
                data:{s_id:ass_name},
                type:'POST',
                success:function(data) { 
                  var sd = $.trim(data);
                  $('#asset_details').html(sd);
                  console.log(data);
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
              <h4 class="alert-success p-3 fw-bolder text-center">Maintenance Request Form
                 <span class="float-right list_icon mt-1">
                     <a href="maintenance_list.php"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
           </div>
      </div>
      <?php
         if(isset($_GET['id']))
         {
           $id = $_GET['id'];
           // echo "$id";exit;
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
                              <label for="req_by">Asset Name</label>
                              <select name="aname" id="aname" class="form-control select2">
                                  <option selected value="">--Select Asset Name--</option>
                                   <?php
                                    $pq = "SELECT x.* ,x.id as xid, y.*,y.id as yid,z.name FROM aset_stock_assaignment x,aset_stock_entry y,aset_item_creation z WHERE x.asset_no = y.auto_serial AND  y.item_name = z.id AND x.assaign_to = '$id' ORDER BY x.id DESC LIMIT 1";


                                    $pfq=mysqli_query($con,$pq);
                                    while ($pgq = mysqli_fetch_object($pfq))
                                    { 
                                    echo '<option value="'. $pgq->auto_serial . '">' . $pgq->description ."(".$pgq->auto_serial.")" .'</option>';
                                    }
                                    $assetID = array("2","74","316","215","1","55","330");
                                    if (in_array($_SESSION['ERP_SESS_ID'], $assetID)){
                                      $admin_data = mysqli_query($con,"SELECT  y.*,y.id as yid,z.name FROM aset_stock_entry y,aset_item_creation z WHERE  y.item_name = z.id AND y.asset_type = 'Admin'  AND y.status = '1'");
                                      if(mysqli_num_rows($admin_data)>0)
                                      {
                                         while ($admin_assign = mysqli_fetch_object($admin_data))
                                      { 
                                      echo '<option value="'. $admin_assign->auto_serial . '">' . $admin_assign->description ."(".$admin_assign->auto_serial.")" .'</option>';
                                      }
                                      }
                                    }
                                      ?>
                                </select>
                              <!-- ID For Who given the Task -->
                              <div class="col-lg-10">
                                 <h6 class="itemnamediv " id="itemnamestr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                              </div>
                           </div>
                        </div>
                           <div id="asset_details">
                        </div>
                     </fieldset>
                     <fieldset>
                        <legend>Maintenance Required</legend>
                        <div class="row">
                            <div class="input_fields_wrap">
                               <div class="form-group">
                                  <div class="col-lg-3" style="margin-top: 20px;">
                                     <label for="changes_required">Changes Required:</label>
                                  </div>
                                  <div class="col-lg-6">
                                     <div class="form-group">
                                        <input type="text" name="changes_required[]" id="changes_required" class="form-control" style="margin-top: 20px;">
                                     </div>
                                  </div>
                                  <div class="col-lg-2">
                                     <div class="form-group">
                                        <label for="amount">Amount</label>
                                        <input type="text" name="amount[]" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" id="amount" class="form-control amount">
                                     </div>
                                  </div>
                                  <div class="col-lg-1">
                                     <div class="form-group">
                                        <button class="btn btn-primary btn-xs add_field_button mt-3">+</button>
                                     </div>
                                  </div>
                               </div>
                            </div>
                        </div>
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
                        <div class="col-lg-3 col">
                           <div class="form-group">
                              <input type="text" name="estimated_cost" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" id="estimated_cost" class="form-control" readonly> 
                           </div>
                        </div>
                     </fieldset>
                     <fieldset>
                        <div class="col-lg-3">
                           <label for="message_level">Message</label>
                        </div>
                        <div class="col-lg-4">
                           <div class="form-group">
                              <!--   <label for="message_level">Message</label> -->
                              <textarea name="message_level" id="message_level" class="form-control" rows="2" ></textarea>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <input type="reset" name="reset" value="reset" id="reset" class="btn btn-warning mr-2" style="float:right;margin-top: 10px; ">
                           <input type="submit" name="tsksbmt" id="tsksbmt" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
                        </div>
                    </div>
               </fieldset> 
               </form>
            </div>
         </div>
      </div>
</div>
</section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script type="text/javascript">
  $(document).ready(function(){
   $("#reset").on("click", function() {
        window.location.href = "maintenance_form.php";
    });
    
$("#tsksbmt").click(function(){
    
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