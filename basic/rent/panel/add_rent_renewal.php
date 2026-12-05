<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
include_once "../../erp_reports/all_activity/function.php";
require_once("includes/rent_emi_helpers.php");
date_default_timezone_set('Asia/Kolkata');
?>




<?php

if(isset($_POST['rent_renwal'])){
$id = $_GET['id'];
$unique_id= $_GET['u_id'];

$chk_req_no = mysqli_real_escape_string($con,$_POST['req_no']);
$chk_start_dt = mysqli_real_escape_string($con,$_POST['rent_start_dt']);
$chk_end_dt = mysqli_real_escape_string($con,$_POST['rent_end_dt']);
$chk_pymnt_dt = mysqli_real_escape_string($con,$_POST['pymnt_dt']);
$chk_pay_mode = isset($_POST['pay_mode']) ? trim($_POST['pay_mode']) : '';
if ($chk_pay_mode === '' && $chk_req_no !== '') {
    $pmQry = mysqli_query($con, "SELECT mode FROM rent_approval WHERE req_no_rt='$chk_req_no' LIMIT 1");
    if ($pmQry && ($pmRow = mysqli_fetch_object($pmQry))) {
        $chk_pay_mode = $pmRow->mode;
    }
}
$dateError = rentValidateDates($chk_start_dt, $chk_end_dt, $chk_pymnt_dt, $chk_pay_mode);
if ($dateError !== null) {
    $errmsg = $dateError;
} else {
$main_sql = mysqli_query($con,"INSERT INTO `rent_entry_details_archive` SELECT * FROM `rent_entry_details` WHERE `id`='$id'");
$sub_sql = mysqli_query($con,"INSERT INTO `rent_entry_terms_cndtn_archive` SELECT * FROM `rent_entry_terms_cndtn` WHERE `unique_id`='$unique_id'");

$org_id = mysqli_real_escape_string($con,$_POST['org_id']);
$prj_id = mysqli_real_escape_string($con,$_POST['prj_id']);
$sp_id = mysqli_real_escape_string($con,$_POST['sp_id']);
$req_no = mysqli_real_escape_string($con,$_POST['req_no']);
$requirement = mysqli_real_escape_string($con,$_POST['requirement']);

$purpose = mysqli_real_escape_string($con,$_POST['purpose']);

if($requirement == 'Machine'){

  $machine_type= mysqli_real_escape_string($con,$_POST['machine_type']);
$house_type ='';
$house_position = '';
$locality = '';
} 
else 
{
$machine_type= '';
$house_type = mysqli_real_escape_string($con,$_POST['house_type']); 
$house_position = mysqli_real_escape_string($con,$_POST['house_position']);
$locality = mysqli_real_escape_string($con,$_POST['locality']);
}

$owner_id = mysqli_real_escape_string($con,$_POST['owner_id']);

$owner_cntct_no = mysqli_real_escape_string($con,$_POST['owner_cntct_no']);
$owner_alt_no = mysqli_real_escape_string($con,$_POST['owner_alt_no']);
$owner_email = mysqli_real_escape_string($con,$_POST['owner_email']);
$owner_addrs = mysqli_real_escape_string($con,$_POST['owner_addrs']);
$rent_start_dt = mysqli_real_escape_string($con,$_POST['rent_start_dt']);
$rent_end_dt = mysqli_real_escape_string($con,$_POST['rent_end_dt']);
$sd_amount = mysqli_real_escape_string($con,$_POST['sd_amount']);
$shape = mysqli_real_escape_string($con,$_POST['shape']);
$pymnt_dt = mysqli_real_escape_string($con,$_POST['pymnt_dt']);
$due_dt = mysqli_real_escape_string($con,$_POST['due_dt']);
$rent_place = mysqli_real_escape_string($con,$_POST['rent_place']);
$increment = mysqli_real_escape_string($con,$_POST['increment']);
$agrmnt_no = mysqli_real_escape_string($con,$_POST['agrmnt_no']);
$agrmnt_dt = mysqli_real_escape_string($con,$_POST['agrmnt_dt']);



    if($_POST['agrmnt_attach']!='' && $_FILES['agrmnt_attach']['name']== FALSE)

        {

            $agrmnt_attach = $_POST['agrmnt_attach']; // hidden value

        }

else {

$ext = pathinfo($_FILES['agrmnt_attach']['name'], PATHINFO_EXTENSION);
$agrmnt_attach = time().rand(1000,9999).'.'.$ext;
$upl = move_uploaded_file($_FILES["agrmnt_attach"]["tmp_name"], 'rent_attachment/'.$agrmnt_attach);

}

   

$pan_no = mysqli_real_escape_string($con,$_POST['pan_no']);

 if($_POST['pan_attach']!='' && $_FILES['pan_attach']['name']== FALSE)

        {

            $pan_attach = $_POST['pan_attach']; // hidden value

        }

else {

$extn = pathinfo($_FILES['pan_attach']['name'], PATHINFO_EXTENSION);
$pan_attach = time().rand(10000,99999).'.'.$extn;
$upln = move_uploaded_file($_FILES["pan_attach"]["tmp_name"], 'rent_attachment/'.$pan_attach);

}

//echo $pan_attach;
$created_on = date('Y-m-d H:i:s');
$upsql = mysqli_query($con,"UPDATE `rent_entry_details` SET `org_id`='$org_id',`prj_id`='$prj_id',`sp_id`='$sp_id',`req_no`='$req_no',`requirement`='$requirement',`purpose`='$purpose',`machine_type`='$machine_type',`house_type`='$house_type',`house_position`='$house_position',`locality`='$locality',`owner_id`='$owner_id',`owner_cntct_no`='$owner_cntct_no',`owner_alt_no`='$owner_alt_no',`owner_email`='$owner_email',`owner_addrs`='$owner_addrs',`rent_start_dt`='$rent_start_dt',`rent_end_dt`='$rent_end_dt',`sd_amount`='$sd_amount',`shape`='$shape',`pymnt_dt`='$pymnt_dt',`due_dt`='$due_dt',`rent_place`='$rent_place',`agrmnt_no`='$agrmnt_no',`agrmnt_dt`='$agrmnt_dt',`agrmnt_attach`='$agrmnt_attach',`pan_no`='$pan_no',`pan_attach`='$pan_attach' , `created_on`='$created_on' WHERE `id`=".$id);
//for renew
$upsql1 = mysqli_query($con,"UPDATE `rent_entry_details_refernce` SET `org_id`='$org_id',`prj_id`='$prj_id',`sp_id`='$sp_id',`req_no`='$req_no',`requirement`='$requirement',`purpose`='$purpose',`machine_type`='$machine_type',`house_type`='$house_type',`house_position`='$house_position',`locality`='$locality',`owner_id`='$owner_id',`owner_cntct_no`='$owner_cntct_no',`owner_alt_no`='$owner_alt_no',`owner_email`='$owner_email',`owner_addrs`='$owner_addrs',`rent_start_dt`='$rent_start_dt',`rent_end_dt`='$rent_end_dt',`sd_amount`='$sd_amount',`shape`='$shape',`pymnt_dt`='$pymnt_dt',`due_dt`='$due_dt',`rent_place`='$rent_place',`agrmnt_no`='$agrmnt_no',`agrmnt_dt`='$agrmnt_dt',`agrmnt_attach`='$agrmnt_attach',`pan_no`='$pan_no',`pan_attach`='$pan_attach' , `created_on`='$created_on' WHERE `req_no`='".$req_no."' and prj_id =".$prj_id);


if($upsql){
   $deleteqry3 =mysqli_query($con , "DELETE from `rent_entry_terms_cndtn` where `unique_id`='$_POST[unique_id]'");
  $cnt = count($_POST['terms_condtn']);

  for($i=0; $i<$cnt; $i++){
 $unique_id = $_POST['unique_id'];
    $terms_condtn = mysqli_real_escape_string($con,$_POST['terms_condtn'][$i]);

    $trm_ins = mysqli_query($con,"INSERT INTO `rent_entry_terms_cndtn`(`terms_condtn`, `status`, `unique_id`) VALUES ('$terms_condtn', '1', '$unique_id')");

  }

          $module = "Rent";
          $sub_module = "Rent Details";
          $sub_sub_module = "";
          $sub_sub_sub_module = "";
          $sts_dtls = "Renew"; // put action status details 
          $ipaddress = $_SERVER['REMOTE_ADDR'];
          $reqbyid = $_SESSION['ERP_SESS_ID'];
          $module_dtls = "rent/panel/vw_rent_dtls.php?id=" . $id;
          storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);

$msg = "Rent Renewed Successfully."; 
       echo "<script>alert('Success: " . $msg . "');window.location.replace('mng_rent_dtls.php');</script>";
}

}
}

 ?>



  <?php
  if(isset($_GET['id'])) 
  {
$id = $_GET['id'];

$up_ftch = mysqli_query($con,"SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`id`='$id'");

$fetch = mysqli_fetch_object($up_ftch);
  }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
       <meta charset="utf-8">
       <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Details "; } else { echo "Rent Details " ;} ?> : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet"> 

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="images/favicon.png" />
        <!-- DATETIMEPICKER CDNs -->
          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!--   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
       
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
           <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
          <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<script src="includes/rent_date_validation.js"></script>
<!--//Clock-->
<script>
  $(document).ready(function() { 
    startclock ();
  })
</script>
          <script>
             $(function () {
                $('#datetimepicker1,#datetimepicker2,#datetimepicker3,#datetimepicker4,#datetimepicker5').datetimepicker({format:'YYYY-MM-DD'});
            });
          </script>

<script type="text/javascript">
  
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
</script>
<script>

  $(document).ready(function(){
   $("#rentdtls").click(function(){
  var org_id            = $("#org_id").val();
  var prj_id            = $("#prj_id").val();  
  var sp_id             = $("#sp_id").val(); 
  var req_no            = $("#req_no").val(); 
  var owner_id          = $("#owner_id").val(); 
  var rent_start_dt     = $.trim($("#rent_start_dt").val() || ""); 
  var rent_end_dt       = $.trim($("#rent_end_dt").val() || ""); 
  var sd_amount         = $("#sd_amount").val(); 
  var shape             = $("#shape").val(); 
  var pymnt_dt          = $.trim($("#pymnt_dt").val() || ""); 
  var pay_mode          = $.trim($("#pay_mode").val() || "");
  var due_dt            = $("#due_dt").val(); 
  var rent_place        = $("#rent_place").val(); 
  var increment         = $("#increment").val(); 
  var agrmnt_no         = $("#agrmnt_no").val(); 
  var agrmnt_dt         = $("#agrmnt_dt").val(); 
  <?php if(!isset($_GET['id'])) {?>
  var agrmnt_attach     = $("#agrmnt_attach").val(); 
<?php } ?>
  var pan_no            = $("#pan_no").val(); 
    <?php if(!isset($_GET['id'])) {?>
  var pan_attach        = $("#pan_attach").val(); 
<?php } ?>
    if( org_id ==''){
            $('#org_id').css("border","2px solid #ec1313");
            alert("Select Organisation.");
            $('#org_id').focus();
            return false;
            }
    else if(prj_id ==''){
           $('#org_id').css("border","1px solid #D3D3D3");

            $('#prj_id').css("border","2px solid #ec1313");
            alert("Select Project.");
            $('#prj_id').focus();
            return false;
            }

                  else if(sp_id ==''){
           $('#org_id,#prj_id').css("border","1px solid #D3D3D3");

            $('#sp_id').css("border","2px solid #ec1313");
            alert("Select Sub Project.");
            $('#sp_id').focus();
            return false;
            }
          else if(req_no ==''){
           $('#org_id,#prj_id,#sp_id').css("border","1px solid #D3D3D3");

            $('#req_no').css("border","2px solid #ec1313");
            alert("Select Req No.");
            $('#req_no').focus();
            return false;
            }

                  else if(owner_id ==''){
           $('#org_id,#prj_id,#sp_id,#req_no').css("border","1px solid #D3D3D3");

            $('#owner_id').css("border","2px solid #ec1313");
            alert("Select Owner.");
            $('#owner_id').focus();
            return false;
            }
                              else if(rent_start_dt ==''){
           $('#org_id,#prj_id,#sp_id,#req_no,#owner_id').css("border","1px solid #D3D3D3");

            $('#rent_start_dt').css("border","2px solid #ec1313");
            $("#rent_start_dtmsg").html("! Select Rent Start Date.");
            $("#errorrent_start_dt").show().delay(6000).fadeOut();
            alert("Select Rent Start Date.");
            $('#rent_start_dt').focus();
            return false;
            }
            else if(!RentDateValidator.parseYmd(rent_start_dt)){
            $('#rent_start_dt').css("border","2px solid #ec1313");
            $("#rent_start_dtmsg").html("! Invalid Rent Start Date format (YYYY-MM-DD).");
            $("#errorrent_start_dt").show().delay(6000).fadeOut();
            alert("Invalid Rent Start Date format (YYYY-MM-DD).");
            $('#rent_start_dt').focus();
            return false;
            }
                                          else if(rent_end_dt ==''){
           $('#org_id,#prj_id,#sp_id,#req_no,#owner_id,#rent_start_dt').css("border","1px solid #D3D3D3");

            $('#rent_end_dt').css("border","2px solid #ec1313");
            $("#rent_end_dtmsg").html("! Select Rent End Date.");
            $("#errorrent_end_dt").show().delay(6000).fadeOut();
            alert("Select Rent End Date.");
            $('#rent_end_dt').focus();
            return false;
            }
            else if(!RentDateValidator.parseYmd(rent_end_dt)){
            $('#rent_end_dt').css("border","2px solid #ec1313");
            $("#rent_end_dtmsg").html("! Invalid Rent End Date format (YYYY-MM-DD).");
            $("#errorrent_end_dt").show().delay(6000).fadeOut();
            alert("Invalid Rent End Date format (YYYY-MM-DD).");
            $('#rent_end_dt').focus();
            return false;
            }
            else if(RentDateValidator.parseYmd(rent_end_dt) < RentDateValidator.parseYmd(RentDateValidator.getTodayYmd())){
            $('#rent_end_dt').css("border","2px solid #ec1313");
            $("#rent_end_dtmsg").html("! Rent End Date cannot be in the past.");
            $("#errorrent_end_dt").show().delay(6000).fadeOut();
            alert("Rent End Date cannot be in the past.");
            $('#rent_end_dt').focus();
            return false;
            }
            else if(RentDateValidator.parseYmd(rent_start_dt) >= RentDateValidator.parseYmd(rent_end_dt)){
            $('#rent_end_dt').css("border","2px solid #ec1313");
            $("#rent_end_dtmsg").html("! Rent End Date must be after Rent Start Date.");
            $("#errorrent_end_dt").show().delay(6000).fadeOut();
            alert("Rent End Date must be after Rent Start Date.");
            $('#rent_end_dt').focus();
            return false;
            }

                                                      else if(sd_amount ==''){
           $('#org_id,#prj_id,#sp_id,#req_no,#owner_id,#rent_start_dt,#rent_end_dt').css("border","1px solid #D3D3D3");

            $('#sd_amount').css("border","2px solid #ec1313");
            alert("Enter SD Amount.");
            $('#sd_amount').focus();
            return false;
            }
                                                                else if(shape ==''){
           $('#org_id,#prj_id,#sp_id,#req_no,#owner_id,#rent_start_dt,#rent_end_dt,#sd_amount').css("border","1px solid #D3D3D3");

            $('#shape').css("border","2px solid #ec1313");
            alert("Enter Shape.");
            $('#shape').focus();
            return false;
            }

                                                              else if(RentDateValidator.validate({
            rentStartDt: rent_start_dt,
            rentEndDt: rent_end_dt,
            pymntDt: pymnt_dt,
            payMode: pay_mode
           })){
           var dateErr = RentDateValidator.validate({
            rentStartDt: rent_start_dt,
            rentEndDt: rent_end_dt,
            pymntDt: pymnt_dt,
            payMode: pay_mode
           });
           $('#org_id,#prj_id,#sp_id,#req_no,#owner_id,#rent_start_dt,#rent_end_dt,#sd_amount,#shape').css("border","1px solid #D3D3D3");
           $('#' + dateErr.field).css("border","2px solid #ec1313");
           $('#' + dateErr.field + 'msg').html(dateErr.message);
           $('#error' + dateErr.field).show().delay(6000).fadeOut();
           alert(dateErr.message.replace(/^!\s*/, ''));
           $('#' + dateErr.field).focus();
           return false;
            }
                                                                        else if(due_dt ==''){
           $('#org_id,#prj_id,#sp_id,#req_no,#owner_id,#rent_start_dt,#rent_end_dt,#sd_amount,#shape,#pymnt_dt').css("border","1px solid #D3D3D3");

            $('#due_dt').css("border","2px solid #ec1313");
            alert("Select Due Date.");
            $('#due_dt').focus();
            return false;
            }

                              else if(rent_place ==''){
           $('#org_id,#prj_id,#sp_id,#req_no,#owner_id,#rent_start_dt,#rent_end_dt,#sd_amount,#shape,#pymnt_dt,#due_dt').css("border","1px solid #D3D3D3");

            $('#rent_place').css("border","2px solid #ec1313");
            alert("Enter Place.");
            $('#rent_place').focus();
            return false;
            }

                                          else if(increment ==''){
           $('#org_id,#prj_id,#sp_id,#req_no,#owner_id,#rent_start_dt,#rent_end_dt,#sd_amount,#shape,#pymnt_dt,#due_dt,#rent_place').css("border","1px solid #D3D3D3");

            $('#increment').css("border","2px solid #ec1313");
            alert("Enter Increment.");
            $('#increment').focus();
            return false;
            }
                                                      else if(agrmnt_no ==''){
           $('#org_id,#prj_id,#sp_id,#req_no,#owner_id,#rent_start_dt,#rent_end_dt,#sd_amount,#shape,#pymnt_dt,#due_dt,#rent_place,#increment').css("border","1px solid #D3D3D3");

            $('#agrmnt_no').css("border","2px solid #ec1313");
            alert("Enter Rent Agreement No.");
            $('#agrmnt_no').focus();
            return false;
            }


                                                                  else if(agrmnt_dt ==''){
           $('#org_id,#prj_id,#sp_id,#req_no,#owner_id,#rent_start_dt,#rent_end_dt,#sd_amount,#shape,#pymnt_dt,#due_dt,#rent_place,#increment,#agrmnt_no').css("border","1px solid #D3D3D3");

            $('#agrmnt_dt').css("border","2px solid #ec1313");
            alert("Select Agreement Date.");
            $('#agrmnt_dt').focus();
            return false;
            }

 <?php if(!isset($_GET['id'])) {?>


                                                                              else if(agrmnt_attach ==''){
           $('#org_id,#prj_id,#sp_id,#req_no,#owner_id,#rent_start_dt,#rent_end_dt,#sd_amount,#shape,#pymnt_dt,#due_dt,#rent_place,#increment,#agrmnt_no,#agrmnt_dt').css("border","1px solid #D3D3D3");

            $('#agrmnt_attach').css("border","2px solid #ec1313");
            alert("Select Agreement Attach.");
            $('#agrmnt_attach').focus();
            return false;
            }
          <?php } ?>
                                                                                          else if(pan_no ==''){
           $('#org_id,#prj_id,#sp_id,#req_no,#owner_id,#rent_start_dt,#rent_end_dt,#sd_amount,#shape,#pymnt_dt,#due_dt,#rent_place,#increment,#agrmnt_no,#agrmnt_dt,#agrmnt_attach').css("border","1px solid #D3D3D3");

            $('#pan_no').css("border","2px solid #ec1313");
            alert("Enter Pan No.");
            $('#pan_no').focus();
            return false;
            }
 <?php if(!isset($_GET['id'])) {?>

                                                                                                      else if(pan_attach ==''){
           $('#org_id,#prj_id,#sp_id,#req_no,#owner_id,#rent_start_dt,#rent_end_dt,#sd_amount,#shape,#pymnt_dt,#due_dt,#rent_place,#increment,#agrmnt_no,#agrmnt_dt,#agrmnt_attach,#pan_no').css("border","1px solid #D3D3D3");

            $('#pan_attach').css("border","2px solid #ec1313");
            alert("Select Pan Attach.");
            $('#pan_attach').focus();
            return false;
            }

          <?php }?>
            else{

              return true;
            }

   });
  });

</script>


   </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
        <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Rent Details :" ;} ?></h4>
            <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
        
        <span style="float:right;">
          <button onClick='javascript:location.href="mng_renw_rent.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        </span>

        <?php 
          if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
          if(isset($errmsg)) { echo "<div class='alert alert-danger'><b>".htmlspecialchars($errmsg)."</b></div>"; }
        ?>
      <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
        <fieldset> 
          <legend><h5><b>Details:</b></h5></legend>

        <div class="col-lg-12">
          <div class="col-lg-6">
                          <div class="form-group">
                               <label for="org_id">Organisation</label>
                                   <select name="org_id" class="form-control" id="org_id"   >
                                    <?php if(isset($_GET['id'])) {
echo "<option value='" . $fetch->org_id ."'>" . $fetch->organisation."</option>";
                                    } ?>

                                                                        <option value="">--Select--</option>  
          
                <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' ");
                 while ($roworg = mysqli_fetch_object($orgn)) { 
                     echo "<option value='" . $roworg->id ."'>" . $roworg->organisation."</option>";
                  } ?>            </select>
                            </div>
                   </div>

        </div>
          <div class="col-lg-12">
            <div class="col-lg-6">
              <div class="form-group">
                <label for="">Project Name</label>
          
                <select name="prj_id" id="prj_id" class="form-control">
                                       <?php if(isset($_GET['id'])) {
echo "<option value='" . $fetch->prj_id ."'>" . $fetch->pname."</option>";
                                    } ?>
                <option value="">--Select--</option>
                <?php 
                $prjc = mysqli_query($con,"SELECT * FROM  `prj_project` WHERE `status` = '1' ");
                while ($rowt = mysqli_fetch_object($prjc)) { 
                    echo "<option value='" . $rowt->id ."'>" . $rowt->pname."</option>";
                  } ?>
              </select>
              </div>
            </div>
<script>
  $(document).ready(function() {
       $("#prj_id").change(function() { 
         
            var prj = $(this).val();
               if(prj != "") {
                 $.ajax({
                   url:"get_sub_prj.php",
                   data:{p_id:prj},
                   type:'POST',
                   success:function(response) {
                   var resp = $.trim(response);
                  $("#sp_id").html(resp);

                    }
                  });
                }
                else {
                 
                 $("#sp_id").html('<option value="">---Select---</option>');

                }
                  $("#req_no").html('<option value="">---Select---</option>');

                  $("#req_bind").html('');
              });
            });
</script>
         <div class="col-lg-3">
              <div class="form-group">
                <label for="">Sub Project</label>
          
                <select name="sp_id" id="sp_id" class="form-control">
                                          <?php if(isset($_GET['id'])) {
echo "<option value='" . $fetch->sp_id ."'>" . $fetch->spname."</option>";
                                    } ?>
                <option value="">--Select--</option>

              </select>
              </div>
            </div>
                        <div class="col-lg-3">
              <div class="form-group">
                <label for="req_no">Req No.</label>

                <select name="req_no" id="req_no" class="form-control">
           <?php if(isset($_GET['id'])) {
echo "<option value='" . $fetch->req_no ."'>" . $fetch->req_no."</option>";
                                    } ?> 
                <option value="">--Select--</option>
 
              </select>
              </div>
            </div>
          </div>

      

            <script>
  $(document).ready(function() {
       $("#sp_id").change(function() { 
         
            var sub_prj = $(this).val();
            var prj = $("#prj_id").val();
               if(sub_prj != "") {
                 $.ajax({
                   url:"get_req_no.php",
                   data:{sp_id:sub_prj,prj_id:prj},
                   type:'POST',
                   success:function(response) {
                   var resp = $.trim(response);
                  $("#req_no").html(resp);

                    }
                  });
                }
                else {
                 
                 $("#req_no").html('<option value="">---Select---</option>');

                }
                   $("#req_bind").html('');
              });
            });
</script>


<script>
  $(document).ready(function(){
    $("#req_no").change(function(){ 
       var req = $(this).val();
       if(req != ""){
        $.ajax({        
         url:"get_req_no.php",
         data:{req_n:req},
         type:'POST',
         success:function(response){
          var resp = $.trim(response);
          $("#req_bind").html(resp);
                                   }
              });
                   }
                   else{
                    $("#req_bind").html('');
                   }
                               });
                           });


  <?php if(isset($_GET['id'])) {?>
    $(document).ready(function(){
       var req = $("#req_no").val();
      // if(req != ""){
        $.ajax({        
         url:"get_req_no.php",
         data:{req_n:req},
         type:'POST',
         success:function(response){
          var resp = $.trim(response);
          $("#req_bind").html(resp);
                                   }
              });
                   // }
                   // else{
                   //  $("#req_bind").html('');
                   // }
                             });

<?php } ?>
</script>


<div class="col-lg-12" id="req_bind">
</div>
<script>
  $(document).ready(function(){
    $("#owner_id").change(function(){ 
       var c_id = $(this).val();
       if(c_id != ""){
        $.ajax({        
         url:"get_owner_dtls.php",
         data:{cmpny:c_id},
         type:'POST',
         success:function(response){
          var resp = $.trim(response);
          $("#ownr_bind").html(resp);
                                   }
              });
                   }
                   else{
                    $("#ownr_bind").html('');
                   }
                               });
                           });

  <?php if(isset($_GET['id'])) {?>
    $(document).ready(function(){
      var c_id = $("#owner_id").val();
       //if(c_id != ""){
        $.ajax({        
         url:"get_owner_dtls.php",
         data:{cmpny:c_id},
         type:'POST',
         success:function(response){
          var resp = $.trim(response);
          $("#ownr_bind").html(resp);
                                   }
              });
          });

<?php } ?>
</script>
<div class="col-lg-12">
                   <div class="col-lg-6">
              <div class="form-group">
                <label for="owner_id">Owner</label>
                      <select name="owner_id" id="owner_id" class="form-control">
           <?php if(isset($_GET['id'])) {
echo "<option value='" . $fetch->owner_id ."'>" . $fetch->companynm."</option>";
                                    } ?> 
                <option value="">--Select--</option>
                <?php 
                $prjc = mysqli_query($con,"SELECT * FROM  `prj_creditor` WHERE `group_subtype`='73' AND `cred_status`='1' AND `status` = '1' ");
                while ($rowt = mysqli_fetch_object($prjc)) { 
                    echo "<option value='" . $rowt->id ."'>" . $rowt->companynm."</option>";
                  } ?>
              </select>
              
              </div>
            </div>

</div>
<div class="col-lg-12" id="ownr_bind">
</div>

            </fieldset>
        <fieldset><legend><h5><b>Rent:</b></h5></legend>

          <div class="col-lg-12" >
              <div class="col-lg-3">
              <div class="form-group">
                <label for="rent_start_dt">Rent Start Date</label>
                <div class='input-group date' id='datetimepicker1'>
                  <input type="text" class="form-control" name="rent_start_dt" id="rent_start_dt" autocomplete="off"  placeholder="Rent Start Date" value="<?php if(isset($_GET['id'])){ echo $fetch->rent_start_dt;} ?>">
                  <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                  </span>
                </div>
                <div class="col-md-12" id="errorrent_start_dt" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="rent_start_dtmsg"></strong>
                </div>
              </div>
            </div>
                          <div class="col-lg-3">
              <div class="form-group">
                <label for="rent_end_dt">Rent End Date</label>
                <div class='input-group date' id='datetimepicker2'>
                  <input type="text" class="form-control" name="rent_end_dt" id="rent_end_dt" autocomplete="off"  placeholder="Rent End Date" value="<?php if(isset($_GET['id'])){ echo $fetch->rent_end_dt;} ?>">
                  <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                  </span>
                </div>
                <div class="col-md-12" id="errorrent_end_dt" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="rent_end_dtmsg"></strong>
                </div>
              </div>
            </div>
                  <div class="col-lg-3">
              <div class="form-group">
                <label for="sd_amount">SD Amount</label>
                <input type="text" name="sd_amount" id="sd_amount" class="form-control" value="<?php if(isset($_GET['id'])){ echo $fetch->sd_amount;} ?>" placeholder="SD Amount">
              
              </div>
            </div>
                   <div class="col-lg-3">
              <div class="form-group">
                <label for="shape">Shape</label>
              <select name="shape" id="shape"  class="form-control">
                <?php if(isset($_GET['id'])) {
echo "<option value='" . $fetch->shape ."'>" . $fetch->shape."</option>";
                                    } ?> 
                <option value="">--Select--</option>
                <option value="N/A">N/A</option>
                <option value="RTGS">RTGS</option>
                <option value="CASH">CASH</option>
                <option value="DD">DD</option>
                <option value="FD">FD</option>
                <option value="CH">CH</option>
              </select>
              
              </div>
            </div>

          </div>
<div class="col-lg-12" >
              <div class="col-lg-3">
              <div class="form-group">
                <label for="pymnt_dt">Payment Date</label>
                <div class='input-group date' id='datetimepicker3'>
                  <input type="text" class="form-control" name="pymnt_dt" id="pymnt_dt" autocomplete="off"  placeholder="Payment Date" value="<?php if(isset($_GET['id'])){ echo $fetch->pymnt_dt;} ?>">
                  <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                  </span>
                </div>
                <div class="col-md-12" id="errorpymnt_dt" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="pymnt_dtmsg"></strong>
                </div>
              </div>
            </div>
                          <div class="col-lg-3">
              <div class="form-group">
                <label for="due_dt">Due Date</label>
                <div class='input-group date' id='datetimepicker4'>
                  <input type="text" class="form-control" name="due_dt" id="due_dt" autocomplete="off"  placeholder="Rent End Date" value="<?php if(isset($_GET['id'])){ echo $fetch->due_dt;} ?>">
                  <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                  </span>
                </div>
              </div>
            </div>
                        <div class="col-lg-3">
              <div class="form-group">
                <label for="rent_place">Place</label>
                <input type="text" name="rent_place" id="rent_place" class="form-control" value="<?php if(isset($_GET['id'])){ echo $fetch->rent_place;} ?>" placeholder="Place">
              
              </div>
            </div>
                    <div class="col-lg-3">
              <div class="form-group">
                <label for="increment">Increment</label>
                <input type="text" name="increment" id="increment" class="form-control" value="<?php if(isset($_GET['id'])){ echo $fetch->increment;} ?>" placeholder="Increment">
              
              </div>
            </div>
      </div>

<div class="col-lg-12" >
              <div class="col-lg-3">
              <div class="form-group">
                <label for="agrmnt_no">Rent Agreement No.</label>
                <input type="text" name="agrmnt_no" id="agrmnt_no" class="form-control" value="<?php if(isset($_GET['id'])){ echo $fetch->agrmnt_no;} ?>" placeholder="Rent Agreement No.">
              
              </div>
            </div>
              <div class="col-lg-3">
              <div class="form-group">
                <label for="agrmnt_dt">Agreement Date</label>
                <div class='input-group date' id='datetimepicker5'>
                  <input type="text" class="form-control" name="agrmnt_dt" id="agrmnt_dt" autocomplete="off"  placeholder="Agreement Date" value="<?php if(isset($_GET['id'])){ echo $fetch->agrmnt_dt;} ?>">
                  <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                  </span>
                </div>
              </div>
            </div>
                          <div class="col-lg-3">
              <div class="form-group">
                <label for="agrmnt_attach">Agreement Attach</label>
                <input type="file" name="agrmnt_attach" id="agrmnt_attach" class="form-control" value="" >
                      <?php if(isset($_GET['id'])) {?>
                                 
                                  <span><a href="rent_attachment/<?php echo $fetch->agrmnt_attach;  ?>" target="_blank"><?php echo $fetch->agrmnt_attach; ?></a></span>
                                     <input type="hidden" name="agrmnt_attach" value="<?php echo $fetch->agrmnt_attach; ?>"class= "form-control">
                                <?php } ?>
              
              </div>
            </div>
  </div>
  <div class="col-lg-12" >
                  <div class="col-lg-3">
              <div class="form-group">
                <label for="pan_no">Pan No.</label>
                <input type="text" name="pan_no" id="pan_no" class="form-control" value="<?php if(isset($_GET['id'])){ echo $fetch->pan_no;} ?>" placeholder="Pan No.">
              
              </div>
            </div>
                                      <div class="col-lg-3">
              <div class="form-group">
                <label for="pan_attach">Pan Attach</label>
                <input type="file" name="pan_attach" id="pan_attach" class="form-control" value="" >
                          <?php if(isset($_GET['id'])) {?>
                                 
                                  <span><a href="rent_attachment/<?php echo $fetch->pan_attach;  ?>" target="_blank"><?php echo $fetch->pan_attach; ?></a></span>
                                 <input type="hidden" name="pan_attach" value="<?php echo $fetch->pan_attach; ?>"class= "form-control">
                                <?php } ?>
              
              </div>
            </div>
  </div>
        </fieldset>

        <fieldset>
          <fieldset><legend></legend>

                    <script>
      $(document).ready(function() {

        $("#add_trms").click(function(e){ 

                   
          $('#nw_tbl > tbody:last-child').append(


            '<tr>'// need to change closing tag to an opening `<tr>` tag.
            +'<td colspan="11"><input type="text" name="terms_condtn[]" id="terms_condtn" placeholder="Terms & Conditions" autocomplete="off" class="form-control" value="" required></td>'
            +'<td> <button type="button" class="btn btn-danger btn-xs" id="rmv"><strong>X</strong></button></td>'
            +'</tr>');
                                       

 });
  
     $("#nw_tbl").on("click", "#rmv", function() {
   $(this).closest("tr").remove();

});

     });
    </script>
<div class="col-lg-10">
         <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;" id="nw_tbl">
    

  <thead>
  <tr>
   
    <th colspan="11">Terms & Conditions</th>
    <th>Operations</th>
    
  </tr>
 </thead>
 
 <tbody>
<?php if(!isset($_GET['id'])) {?>
  <tr>
    
    <td colspan="11"><input type="text" name="terms_condtn[]" id="terms_condtn" placeholder="Terms & Conditions" autocomplete="off" class="form-control" value=""></td>
   <td>  <button type="button" class="btn btn-primary btn-xs" id="add_trms"><strong>+</strong></button></td>

  </tr>
<?php } ?>
<?php if(isset($_GET['id'])) {

$cndtn = mysqli_query($con,"SELECT * FROM `rent_entry_terms_cndtn` WHERE `unique_id`='$fetch->unique_id' ");
$k =1;
while($term_ftch= mysqli_fetch_object($cndtn)){
  ?>

  <tr>
   <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $fetch->unique_id; ?>"> 
    <td colspan="11"><input type="text" name="terms_condtn[]" id="terms_condtn" placeholder="Terms & Conditions" autocomplete="off" class="form-control" value="<?php echo $term_ftch->terms_condtn; ?>"></td>
   <td>  

   <?php if($k>1) {?>
    <button type="button" class="btn btn-danger btn-xs" id="rmv"><strong>X</strong></button>

<?php } else{?>
    <button type="button" class="btn btn-primary btn-xs" id="add_trms"><strong>+</strong></button>
<?php } ?></td>

  </tr>
  <?php $k++;} }?>

</tbody>


  
</table>
        </fieldset>


        <div class="col-lg-12" >
           <input type="submit" name="<?php if(isset($_GET['id'])){echo "rent_renwal";} else{echo "rentdtls";}?>" id="rentdtls" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
        </div> 
                        
      </form>
        <p style="padding-top:20px;">&nbsp;</p>
              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    


    </body>
</html>
