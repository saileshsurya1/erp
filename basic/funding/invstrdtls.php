<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['invstrdtls'])){


  $inv_stg = $_GET['inv_stg'];
    

   if($inv_stg == 'PROPOSAL' ) {

$createdby_id = $_SESSION['ERP_SESS_ID'];
$invstr_ctg_id = $_POST['invstr_ctg_id'];
$company_name = mysqli_real_escape_string($con, $_POST['company_name']);
$instin_nme = mysqli_real_escape_string($con, $_POST['instin_nme']);
$ho_addrss = mysqli_real_escape_string($con, $_POST['ho_addrss']);
$brnch_addrss = mysqli_real_escape_string($con, $_POST['brnch_addrss']);
$financ_typ = mysqli_real_escape_string($con, $_POST['financ_typ']);
$discn_point = mysqli_real_escape_string($con, $_POST['discn_point']);
$durn_rply = mysqli_real_escape_string($con, $_POST['durn_rply']);
$follw_up_dt = date("Y-m-d H:i:s", strtotime($_POST['follw_up_dt']));

 
$created_on = date('Y-m-d H:i:s');
$unique_id = rand(100000,999999);

$insqry = "INSERT INTO `fund_investor_details`(`createdby_id`,`invstr_ctg_id`,`inv_stg`,`company_name` ,`instin_nme`, `ho_addrss`, `brnch_addrss`,`financ_typ`,  `discn_point`,`durn_rply`, `follw_up_dt`, `created_on`, `unique_id`,`enqry_status` ,`status`) VALUES ('$createdby_id','$invstr_ctg_id','$inv_stg','$company_name' ,'$instin_nme', '$ho_addrss', '$brnch_addrss','$financ_typ', '$discn_point','$durn_rply', '$follw_up_dt', '$created_on', '$unique_id','1','1')";

$sql = mysqli_query($con, $insqry);

if($sql){

$prdct = count($_POST['prdct_name']);

  for($i=0; $i<$prdct; $i++){

    $prdct_name = mysqli_real_escape_string($con, $_POST['prdct_name'][$i]);
     $sanctn_limit = mysqli_real_escape_string($con, $_POST['sanctn_limit'][$i]);

    $askqry = mysqli_query($con, "INSERT INTO `fund_investor_avail_prdcts`(`prdct_name`,`sanctn_limit` ,`unique_id`, `status`) VALUES ('$prdct_name','$sanctn_limit' ,'$unique_id', '1')");
  }

    $cntct = count($_POST['cntct_prsn']);

  for($i=0; $i<$cntct; $i++){

    $cntct_prsn = mysqli_real_escape_string($con, $_POST['cntct_prsn'][$i]);
    $designation = mysqli_real_escape_string($con, $_POST['designation'][$i]);
    $cntct_nmbr = mysqli_real_escape_string($con, $_POST['cntct_nmbr'][$i]);
    $email_id = mysqli_real_escape_string($con, $_POST['email_id'][$i]);

    $cntctqry = mysqli_query($con, "INSERT INTO `fund_investor_cntct_dtls`( `cntct_prsn`, `designation`, `cntct_nmbr`, `email_id`, `unique_id`, `status`) VALUES ('$cntct_prsn','$designation','$cntct_nmbr','$email_id','$unique_id','1')");
  }

  $askdocs = count($_POST['askd_docs']);

  for($i=0; $i<$askdocs; $i++){

    $askd_docs = mysqli_real_escape_string($con, $_POST['askd_docs'][$i]);

    $askqry = mysqli_query($con, "INSERT INTO `fund_investor_askdocs`(`askd_docs`, `unique_id`, `status`) VALUES ('$askd_docs', '$unique_id', '1')");
  }

  $sntdocs = count($_POST['snt_docs']);


  for($i=0; $i<$sntdocs; $i++){

 if ($_POST['snt_docs'][0] != ''){   

    $snt_docs = mysqli_real_escape_string($con, $_POST['snt_docs'][$i]);

       if($_FILES['attachment']['name'][$i]!='') {



    $exn = pathinfo($_FILES['attachment']['name'][$i], PATHINFO_EXTENSION);

    $attchmnt_pic = time().rand(1000,9999).'.'.$exn;

    $ottupl = move_uploaded_file($_FILES["attachment"]["tmp_name"][$i], 'sent_docs/'.$attchmnt_pic);

          }

         else {



    $attchmnt_pic = '';

          }

    $sntqry = mysqli_query($con, "INSERT INTO `fund_investor_sntdocs`(`snt_docs`,`attachment` ,`unique_id`, `status`) VALUES ('$snt_docs', '$attchmnt_pic','$unique_id', '1')");
  }
}
} 

if($sql){

  $msg= "Investor Details Added Successfully";
}


}


//else starts here
else{

$createdby_id = $_SESSION['ERP_SESS_ID'];
$invstr_ctg_id = $_POST['invstr_ctg_id'];
$instin_nme = mysqli_real_escape_string($con, $_POST['instin_nme']);
$ho_addrss = mysqli_real_escape_string($con, $_POST['ho_addrss']);

$financ_typ = mysqli_real_escape_string($con, $_POST['financ_typ']);



 
$created_on = date('Y-m-d H:i:s');
$unique_id = rand(100000,999999);

$insqry = "INSERT INTO `fund_investor_details`(`createdby_id`,`invstr_ctg_id`,`inv_stg` ,`instin_nme`, `ho_addrss`,`financ_typ` ,`created_on`, `unique_id`,`enqry_status` ,`status`) VALUES ('$createdby_id','$invstr_ctg_id','$inv_stg' ,'$instin_nme', '$ho_addrss','$financ_typ' ,'$created_on', '$unique_id','4','1')";

$sql = mysqli_query($con, $insqry);

if($sql){

$prdct = count($_POST['prdct_name']);

  for($i=0; $i<$prdct; $i++){

    $prdct_name = mysqli_real_escape_string($con, $_POST['prdct_name'][$i]);
     $sanctn_limit = mysqli_real_escape_string($con, $_POST['sanctn_limit'][$i]);

    $askqry = mysqli_query($con, "INSERT INTO `fund_investor_avail_prdcts`(`prdct_name`,`sanctn_limit` ,`unique_id`, `status`) VALUES ('$prdct_name','$sanctn_limit' ,'$unique_id', '1')");
  }

    $cntct = count($_POST['cntct_prsn']);

  for($i=0; $i<$cntct; $i++){

    $cntct_prsn = mysqli_real_escape_string($con, $_POST['cntct_prsn'][$i]);
    $designation = mysqli_real_escape_string($con, $_POST['designation'][$i]);
    $cntct_nmbr = mysqli_real_escape_string($con, $_POST['cntct_nmbr'][$i]);
    $email_id = mysqli_real_escape_string($con, $_POST['email_id'][$i]);

    $cntctqry = mysqli_query($con, "INSERT INTO `fund_investor_cntct_dtls`( `cntct_prsn`, `designation`, `cntct_nmbr`, `email_id`, `unique_id`, `status`) VALUES ('$cntct_prsn','$designation','$cntct_nmbr','$email_id','$unique_id','1')");
  }



} 

if($sql){

  $msg= "Investor Details Added Successfully";
}

}

}



 ?>

<?php
if(isset($_POST['upinvstrdtls'])){

$id = $_GET['id'];
$invstr_ctg_id = $_POST['invstr_ctg_id'];
$instin_nme = mysqli_real_escape_string($con, $_POST['instin_nme']);
$ho_addrss = mysqli_real_escape_string($con, $_POST['ho_addrss']);
$brnch_addrss = mysqli_real_escape_string($con, $_POST['brnch_addrss']);
$financ_typ = mysqli_real_escape_string($con, $_POST['financ_typ']);
$discn_point = mysqli_real_escape_string($con, $_POST['discn_point']);
$durn_rply = mysqli_real_escape_string($con, $_POST['durn_rply']);

$upsql = mysqli_query($con, "UPDATE `fund_investor_details` SET `invstr_ctg_id`='$invstr_ctg_id',`instin_nme`='$instin_nme',`ho_addrss`='$ho_addrss',`brnch_addrss`='$brnch_addrss',`financ_typ`='$financ_typ',`discn_point`='$discn_point',`durn_rply`='$durn_rply' WHERE id=".$id);

if($upsql){

  $deleteqry_prdct =mysqli_query($con , "DELETE from `fund_investor_avail_prdcts` where `unique_id`='$_POST[unique_id]'");
$deleteqry =mysqli_query($con , "DELETE from `fund_investor_cntct_dtls` where `unique_id`='$_POST[unique_id]'");

  $deleteqry1 =mysqli_query($con , "DELETE from `fund_investor_askdocs` where `unique_id`='$_POST[unique_id]'");

    $deleteqry2 =mysqli_query($con , "DELETE from `fund_investor_sntdocs` where `unique_id`='$_POST[unique_id]'");



    $prdct = count($_POST['prdct_name']);

  for($i=0; $i<$prdct; $i++){
$unique_id = $_POST['unique_id'];
    $prdct_name = mysqli_real_escape_string($con, $_POST['prdct_name'][$i]);
     $sanctn_limit = mysqli_real_escape_string($con, $_POST['sanctn_limit'][$i]);

    $askqry = mysqli_query($con, "INSERT INTO `fund_investor_avail_prdcts`(`prdct_name`,`sanctn_limit` ,`unique_id`, `status`) VALUES ('$prdct_name','$sanctn_limit' ,'$unique_id', '1')");
  }


        $cntct = count($_POST['cntct_prsn']);

  for($i=0; $i<$cntct; $i++){

        $unique_id = $_POST['unique_id'];
    $cntct_prsn = mysqli_real_escape_string($con, $_POST['cntct_prsn'][$i]);
     $designation = mysqli_real_escape_string($con, $_POST['designation'][$i]);
      $cntct_nmbr = mysqli_real_escape_string($con, $_POST['cntct_nmbr'][$i]);
       $email_id = mysqli_real_escape_string($con, $_POST['email_id'][$i]);

    $cntctqry = mysqli_query($con, "INSERT INTO `fund_investor_cntct_dtls`( `cntct_prsn`, `designation`, `cntct_nmbr`, `email_id`, `unique_id`, `status`) VALUES ('$cntct_prsn','$designation','$cntct_nmbr','$email_id','$unique_id','1')");
  }

    $askdocs = count($_POST['askd_docs']);

  for($i=0; $i<$askdocs; $i++){
    $unique_id = $_POST['unique_id'];

    $askd_docs = mysqli_real_escape_string($con, $_POST['askd_docs'][$i]);

    $askqry = mysqli_query($con, "INSERT INTO `fund_investor_askdocs`(`askd_docs`, `unique_id`, `status`) VALUES ('$askd_docs', '$unique_id', '1')");
  }

  $sntdocs = count($_POST['snt_docs']);


  for($i=0; $i<$sntdocs; $i++){

 if ($_POST['snt_docs'][0] != ''){ 

 $unique_id = $_POST['unique_id']; 

    $snt_docs = mysqli_real_escape_string($con, $_POST['snt_docs'][$i]);
    if(isset($_POST['attachment_u'][$i])!='' && $_FILES['attachment']['name'][$i]== FALSE) //For File update with existing value

         {

              $attchmnt_pic = $_POST['attachment_u'][$i]; // hidden value

         }


else{

           if($_FILES['attachment']['name'][$i]!='') { // for new file insert with previous data exist



    $exn = pathinfo($_FILES['attachment']['name'][$i], PATHINFO_EXTENSION);

    $attchmnt_pic = time().rand(1000,9999).'.'.$exn;

    $ottupl = move_uploaded_file($_FILES["attachment"]["tmp_name"][$i], 'sent_docs/'.$attchmnt_pic);

          }

         else {



    $attchmnt_pic = '';

          }

 
  }

    $sntqry = mysqli_query($con, "INSERT INTO `fund_investor_sntdocs`(`snt_docs`,`attachment` ,`unique_id`, `status`) VALUES ('$snt_docs', '$attchmnt_pic','$unique_id', '1')");
  }
}
}
if($upsql){

  $msg="Investor Details Updated Successfully";
}
}



?>

<?php
if(isset($_GET['id'])){

  $id = $_GET['id'];


  $ftqry = mysqli_query($con,"SELECT x.*,y.`invstr_ctg` FROM `fund_investor_details` x,`fund_investor_category` y  WHERE x.`invstr_ctg_id`=y.`id`  AND x.`status`='1' AND x.`id`=".$id);

 $result = mysqli_fetch_object($ftqry); 



}
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Investor Details :"; } else { echo "Add Investor Details :" ;} ?> : Suryam Group</title>

             <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <!-- <script src="../js/bootstrap.min.js"></script> -->

         <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

</head>

<script type="text/javascript">//serach option in select box
   $(document).ready(function () {
      $("#invstr_ctg_id").selectize({
          sortField: 'text'
      });
  });


</script>
<script>

  $(document).ready(function(){
  $("#invstrdtls").click(function(){



   var company_name = $("#company_name").val();
   var invstr_ctg_id = $("#invstr_ctg_id").val();
   var instin_nme = $("#instin_nme").val();
   var ho_addrss = $("#ho_addrss").val();
   var brnch_addrss = $("#brnch_addrss").val();
   var financ_typ = $("#financ_typ").val();
   var cntct_prsn = $("#cntct_prsn").val();
   var designation = $("#designation").val();
   var cntct_nmbr = $("#cntct_nmbr").val();
   var discn_point = $("#discn_point").val();
   var prdct_name = $("#prdct_name").val();
   var sanctn_limit = $("#sanctn_limit").val();
   var askd_docs = $("#askd_docs").val();
   var durn_rply = $("#durn_rply").val();
  <?php if(!isset($_GET['id'])) {?> 
   var follw_up_dt = $("#follw_up_dt").val();
<?php } ?>


if (company_name == ''){
$('#company_name').css("border","2px solid #ec1313");

alert("Enter Company Name.");
$('#company_name').focus();
return false;

}

else if (invstr_ctg_id == '') {
$('#company_name').css("border","1px solid #D3D3D3");

$('#invstr_ctg_id').css("border","2px solid #ec1313");
alert("Select Catagory Of Investors.");
$('#invstr_ctg_id').focus();
return false;

}

else if (instin_nme == '') {
$('#company_name,#invstr_ctg_id').css("border","1px solid #D3D3D3");

$('#instin_nme').css("border","2px solid #ec1313");
alert("Enter Institution Name.");
$('#instin_nme').focus();
return false;

}
else if (ho_addrss == '') {
$('#company_name,#invstr_ctg_id,#instin_nme').css("border","1px solid #D3D3D3");

$('#ho_addrss').css("border","2px solid #ec1313");
alert("Enter Head Office Address.");
$('#ho_addrss').focus();
return false;

}

else if (brnch_addrss == '') {
$('#company_name,#invstr_ctg_id,#instin_nme,#ho_addrss').css("border","1px solid #D3D3D3");

$('#brnch_addrss').css("border","2px solid #ec1313");
alert("Enter Processing Branch Office Address.");
$('#brnch_addrss').focus();
return false;

}

else if (financ_typ == '') {
$('#company_name,#invstr_ctg_id,#instin_nme,#ho_addrss,#brnch_addrss').css("border","1px solid #D3D3D3");

$('#financ_typ').css("border","2px solid #ec1313");
alert("Select Type Of Finance.");
$('#financ_typ').focus();
return false;

}

else if (cntct_prsn == '') {
$('#company_name,#invstr_ctg_id,#instin_nme,#ho_addrss,#brnch_addrss,#financ_typ').css("border","1px solid #D3D3D3");

$('#cntct_prsn').css("border","2px solid #ec1313");
alert("Enter Contact Person.");
$('#cntct_prsn').focus();
return false;

}
else if (designation == '') {
$('#company_name,#invstr_ctg_id,#instin_nme,#ho_addrss,#brnch_addrss,#financ_typ,#cntct_prsn').css("border","1px solid #D3D3D3");

$('#designation').css("border","2px solid #ec1313");
alert("Enter Designation.");
$('#designation').focus();
return false;

}

else if (cntct_nmbr == '' ) {
$('#company_name,#invstr_ctg_id,#instin_nme,#ho_addrss,#brnch_addrss,#financ_typ,#cntct_prsn,#designation').css("border","1px solid #D3D3D3");

$('#cntct_nmbr').css("border","2px solid #ec1313");
alert("Enter Contact Number.");
$('#cntct_nmbr').focus();
return false;

}

else if (discn_point == '' ) {
$('#company_name,#invstr_ctg_id,#instin_nme,#ho_addrss,#brnch_addrss,#financ_typ,#cntct_prsn,#designation,#cntct_nmbr').css("border","1px solid #D3D3D3");

$('#discn_point').css("border","2px solid #ec1313");
alert("Enter Discussion Point.");
$('#discn_point').focus();
return false;

}
else if (prdct_name == '' ) {
$('#company_name,#invstr_ctg_id,#instin_nme,#ho_addrss,#brnch_addrss,#financ_typ,#cntct_prsn,#designation,#cntct_nmbr,#discn_point').css("border","1px solid #D3D3D3");

$('#prdct_name').css("border","2px solid #ec1313");
alert("Enter Product Name.");
$('#prdct_name').focus();
return false;

}
else if (sanctn_limit == '' ) {
$('#company_name,#invstr_ctg_id,#instin_nme,#ho_addrss,#brnch_addrss,#financ_typ,#cntct_prsn,#designation,#cntct_nmbr,#discn_point,#prdct_name').css("border","1px solid #D3D3D3");

$('#sanctn_limit').css("border","2px solid #ec1313");
alert("Enter Sanction Limit.");
$('#sanctn_limit').focus();
return false;

}

else if (askd_docs == '' ) {
$('#company_name,#invstr_ctg_id,#instin_nme,#ho_addrss,#brnch_addrss,#financ_typ,#cntct_prsn,#designation,#cntct_nmbr,#discn_point,#prdct_name,#sanctn_limit').css("border","1px solid #D3D3D3");

$('#askd_docs').css("border","2px solid #ec1313");
alert("Enter Asked Documents.");
$('#askd_docs').focus();
return false;

}

else if (durn_rply == '' ) {
$('#company_name,#invstr_ctg_id,#instin_nme,#ho_addrss,#brnch_addrss,#financ_typ,#cntct_prsn,#designation,#cntct_nmbr,#discn_point,#prdct_name,#sanctn_limit,#askd_docs').css("border","1px solid #D3D3D3");

$('#durn_rply').css("border","2px solid #ec1313");
alert("Enter Duration of Reply.");
$('#durn_rply').focus();
return false;

}
<?php if(!isset($_GET['id'])) {?>
else if (follw_up_dt == '' ) {
$('#company_name,#invstr_ctg_id,#instin_nme,#ho_addrss,#brnch_addrss,#financ_typ,#cntct_prsn,#designation,#cntct_nmbr,#discn_point,#prdct_name,#sanctn_limit,#askd_docs,#durn_rply').css("border","1px solid #D3D3D3");

$('#follw_up_dt').css("border","2px solid #ec1313");
alert("Enter Follow Up Date.");
$('#follw_up_dt').focus();
return false;

}
<?php } ?>
else{

  return true;
}



  })
})

</script>
<script>

   $(function () {

    $('#datetimepicker1').datetimepicker({



      format:'YYYY-MM-DD LT',

    });

  });

</script>
<script type="text/javascript">
$(document).ready(function() {
    var max         = 50; 
    var wrap        = $(".input_fields_wrap"); 
    var add         = $(".add_field_button"); 
   
    var x = 1; 
    $(add).click(function(e){ 
        e.preventDefault();
        if(x < max){ 
            x++; 
            
           $(wrap).append('<div id="append" class="col-lg-12"> <div class="col-lg-4"> <div class="form-group"> <input type="text" name="askd_docs[]" id="askd_docs" class="form-control"  value= ""placeholder="Asked Documents" required autocomplete="off"> </div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); 
          
        }

        
    });
   
    $(wrap).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('#append').remove(); x--;
    })
});
</script>
<script type="text/javascript">
$(document).ready(function() {
    var max         = 50; 
    var wrap        = $(".input_fields_wrapone"); 
    var add         = $(".addone_field_button"); 
   
    var x = 1; 
    $(add).click(function(e){ 
        e.preventDefault();
        if(x < max){ 
            x++; 
            
           $(wrap).append('<div id="appendone" class="col-lg-12"> <div class="col-lg-4"> <div class="form-group"> <input type="text" name="snt_docs[]" id="snt_docs" class="form-control"  value= ""placeholder="Sent Documetns" required autocomplete="off"> </div></div><div class="col-lg-4"> <div class="form-group"> <input type="file" name="attachment[]" id="attachment" class="form-control" value="" required=""> </div></div><button class="btn btn-danger btn-xs removeone_field" style="margin-top:3px;">X</button></div>'); 
          
        }

        
    });
   
    $(wrap).on("click",".removeone_field", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('#appendone').remove(); x--;
    })
});
</script>
<script type="text/javascript">
$(document).ready(function() {
    var max         = 50; 
    var wrap        = $(".contct_appnd"); 
    var add         = $(".add_cntct_button"); 
   
    var x = 1; 
    $(add).click(function(e){ 
        e.preventDefault();
        if(x < max){ 
            x++; 
            
           $(wrap).append('<div id="append_cntct" class="col-lg-12"> <div class="col-lg-4"> <div class="form-group"> <label for="cntct_prsn">Contact Person</label> <input type="text" class="form-control" name="cntct_prsn[]" id="cntct_prsn" value="" placeholder="Contact Person" autocomplete="off" required> </div></div><div class="col-lg-4"> <div class="form-group"> <label for="designation">Designation</label> <input type="text" class="form-control" name="designation[]" id="designation" value="" placeholder="Designation" autocomplete="off" required> </div></div><div class="col-lg-4"> <div class="form-group"> <label for="cntct_nmbr">Contact Number &nbsp;&nbsp;<span style="color:darkred;font-size: 12px;">*Use / For Multiple entries</span></label> <input type="text" class="form-control" name="cntct_nmbr[]" id="cntct_nmbr" value="" placeholder="Contact Number" autocomplete="off" required> </div></div><div class="col-lg-4"> <div class="form-group"> <label for="email_id">Email &nbsp;&nbsp;<span style="color:darkred;font-size: 12px;">*Use / For Multiple entries</span></label> <input type="text" class="form-control" name="email_id[]" id="email_id" value="" placeholder="Email" autocomplete="off" required> </div></div><button class="btn btn-danger btn-xs remove_cntct" style="margin-top:3px;">X</button> </div>'); 
          
        }

        
    });
   
    $(wrap).on("click",".remove_cntct", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('#append_cntct').remove(); x--;
    })
});
</script>
<script type="text/javascript">
$(document).ready(function() {
    var max         = 50; 
    var wrap        = $(".prdct_append"); 
    var add         = $(".add_prdct_button"); 
   
    var x = 1; 
    $(add).click(function(e){ 
        e.preventDefault();
        if(x < max){ 
            x++; 
            
           $(wrap).append('<div class="col-lg-12" id="prdctappend"> <div class="col-lg-4"> <div class="form-group"> <textarea class="form-control" name="prdct_name[]" id="prdct_name" placeholder="Product Name" autocomplete="off" required></textarea> </div></div><div class="col-lg-4"> <div class="form-group"><input type="text" class="form-control" name="sanctn_limit[]" id="sanctn_limit" value="" required placeholder="Sanction Limit" autocomplete="off"> </div></div><button class="btn btn-danger btn-xs remove_field_prdct" style="margin-top:3px;">X</button></div>'); 
          
        }

        
    });
   
    $(wrap).on("click",".remove_field_prdct", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('#prdctappend').remove(); x--;
    })
});
</script>

    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
               <?php require_once('../header.php'); // include Header Portion ?>
               
               <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Investor Details :"; } else { echo "Add Investor Details :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right;">
                    <button onClick='<?php if(isset($msg)) { echo 'javascript:history.go(-2)';}else{ echo 'javascript:history.go(-1)';}?>' class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
                </span>                 
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                <fieldset>
                    <legend><h5><b>Basic:</b></h5></legend>  

               <div class="col-lg-12">
                 <?php if(isset($_GET['inv_stg'])  &&  ($_GET['inv_stg'] == 'PROPOSAL')){ ?> 
    
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="company_name">Company Name</label>
                          

                            <input type="text" class="form-control" name="company_name" id="company_name" value="" placeholder="Company Name" autocomplete='off'>

                          

                        </div>
                      </div>

                  <?php } if(isset($_GET['id'])) {?>
                    <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="company_name">Company Name</label>
                          

                            <input type="text" class="form-control" name="company_name" id="company_name" value="<?php if(isset($_GET['id'])) { echo $result->company_name;}?>" placeholder="Company Name" autocomplete='off' readonly>

                          

                        </div>
                      </div>
                    <?php } ?>
                    </div>

                    <div class="col-lg-12">
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="invstr_ctg_id">Catagory Of Investors</label>
                          <select name="invstr_ctg_id" id="invstr_ctg_id" class="form-control">

                             <?php
                                 

                                    echo '<option value="'.$result->invstr_ctg_id.'">'.$result->invstr_ctg.'</option>';

                               
                             ?>

                            <option value="">--Select--</option>

                            <?php
                                 $invqry = mysqli_query($con, "SELECT * FROM fund_investor_category WHERE status='1'");

                                 while($invstr=mysqli_fetch_object($invqry)){

                                    echo '<option value="'.$invstr->id.'">'.$invstr->invstr_ctg.'</option>';

                                }
                             ?>
                              


                          </select>

                        </div>
                      </div>
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="instin_nme">Institution Name</label>
                          

                            <input type="text" class="form-control" name="instin_nme" id="instin_nme" value="<?php if(isset($_GET['id'])) { echo $result->instin_nme;}?>" placeholder="Institution Name" autocomplete='off'>

                          

                        </div>
                      </div>
                    </div>

                    <div class="col-lg-12">
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="ho_addrss">Head Office Address</label>
                          
                             <textarea class="form-control" name="ho_addrss" id="ho_addrss"  placeholder="Head Office Address" autocomplete='off'><?php if(isset($_GET['id'])) { echo $result->ho_addrss;}?></textarea>

                           


                        </div>
                      </div>
              <?php if(isset($_GET['inv_stg'])  &&  ($_GET['inv_stg'] == 'PROPOSAL')){ ?>        
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="brnch_addrss">Processing Branch Office Address</label>
                          
                              <textarea class="form-control" name="brnch_addrss" id="brnch_addrss" placeholder="Processing Branch Office Address" autocomplete='off'></textarea>


                        </div>
                      </div>
                    <?php } if(isset($_GET['id'])){?>
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="brnch_addrss">Processing Branch Office Address</label>
                          
                              <textarea class="form-control" name="brnch_addrss" id="brnch_addrss" placeholder="Processing Branch Office Address" autocomplete='off'><?php if(isset($_GET['id'])) { echo $result->brnch_addrss;}?></textarea>


                        </div>
                      </div>
                    <?php } ?>
                    </div>
                    <div class="col-lg-12">
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="financ_typ">Type Of Finance</label>

                        


                          <select class="form-control" name="financ_typ" id="financ_typ">
                              <?php if(isset($_GET['id'])) {

                            echo '<option value="'.$result->financ_typ.'">'.$result->financ_typ.'</option>';

                          }?>
                            <option value="">--Select--</option>
                            <option value="UNSECURED LOAN">UNSECURED LOAN</option>
                            <option value="SALES BILL DISCOUNTING">SALES BILL DISCOUNTING</option>
                            <option value="PURCHASE BILL">PURCHASE BILL</option>
                            <option value="BG">BG</option>
                            <option value="CC">CC</option>
                            <option value="EQUITY">EQUITY</option>
                            <option value="DEBENTURE">DEBENTURE</option>
                            <option value="LC">LC</option>
                            <option value="OD">OD</option>
                            <option value="TERM LOAN">TERM LOAN</option>
                            <option value="ASSET FINANCE">ASSET FINANCE</option>
                            <option value="PROJECT FUNDING">PROJECT FUNDING</option>
                            <option value="WORKING CAPITAL">WORKING CAPITAL</option>
                          </select>
                          
                            
                           


                        </div>
                      </div>
                      <?php if(isset($_GET['inv_stg'])  &&  ($_GET['inv_stg'] == 'PROPOSAL')){ ?>  
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="discn_point">Discussion Point</label>
                          
                              <textarea class="form-control" name="discn_point" id="discn_point" placeholder="Discussion Point" autocomplete='off'></textarea>


                        </div>
                      </div>
                      <?php } if(isset($_GET['id'])) {?>
                        <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="discn_point">Discussion Point</label>
                          
                              <textarea class="form-control" name="discn_point" id="discn_point" placeholder="Discussion Point" autocomplete='off'><?php if(isset($_GET['id'])) { echo $result->discn_point;}?></textarea>


                        </div>
                      </div>
                      <?php } ?>
                    </div> 

                  </fieldset>
<fieldset> <legend><h5><b>Available product:</b></h5></legend>
  <div class="prdct_append"> 
                            <div class="col-lg-12"> 
                     <div class="col-lg-4">              
                        <div class="form-group">
                          <label for="prdct_name">Product Name</label>
                          <?php if(!isset($_GET['id'])) {?>
                              <textarea class="form-control" name="prdct_name[]" id="prdct_name" placeholder="Product Name" autocomplete='off'></textarea>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-lg-4">              
                        <div class="form-group">
                          <label for="sanctn_limit">Sanction Limit</label>
                          <?php if(!isset($_GET['id'])) {?>
                               <input type="text" class="form-control" name="sanctn_limit[]" id="sanctn_limit" value="" placeholder="Sanction Limit" autocomplete='off'>

                             <?php } ?>
                        </div>
                    </div>
                    <div class="col-lg-2">
                                     <div class="form-group">
                                    <button class="btn btn-primary btn-xs add_prdct_button">+</button>
                                     </div>
                                    </div>
                  </div>
                  <?php 

            if (isset($_GET['id'])) {

                                $prdct_qry=mysqli_query($con, "SELECT x.*,y.unique_id FROM fund_investor_avail_prdcts x, fund_investor_details y WHERE y.id=$id AND y.unique_id = x.unique_id");

                     

                     $x = 1;      

                           while($prdct_ftch=mysqli_fetch_object($prdct_qry)) { 

                            ?>

<div class="col-lg-12" id="prdctappend">
    <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>">
    <div class="col-lg-4">
        <div class="form-group">
            <textarea class="form-control" name="prdct_name[]" id="prdct_name" placeholder="Product Name" autocomplete="off" required><?php echo $prdct_ftch->prdct_name; ?></textarea>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="form-group">
            <input type="text" class="form-control" name="sanctn_limit[]" id="sanctn_limit" value="<?php echo $prdct_ftch->sanctn_limit; ?>" required placeholder="Sanction Limit" autocomplete="off"> </div>
    </div>
    <?php if($x > 1) {?>
    <button class="btn btn-danger btn-xs remove_field_prdct" style="margin-top:3px;">X</button>
<?php } ?>
</div>
<?php $x++; }} ?>  
  </div>
  </fieldset>
                    <fieldset> <legend><h5><b>Contact Details:</b></h5></legend>
<div class="contct_appnd">                         
                          <div class="col-lg-12">
                            <div class="col-lg-4">              
                        <div class="form-group">
                          <?php if(!isset($_GET['id'])) { ?>
                          <label for="cntct_prsn">Contact Person</label>
                          
                             <input type="text" class="form-control" name="cntct_prsn[]" id="cntct_prsn" value="" placeholder="Contact Person" autocomplete='off'>

                           <?php } ?>  

                           


                        </div>
                      </div>  
                      <div class="col-lg-4">              
                        <div class="form-group">
                          <?php if(!isset($_GET['id'])) { ?>
                          <label for="designation">Designation</label>
                          
                              <input type="text" class="form-control" name="designation[]" id="designation" value="" placeholder="Designation" autocomplete='off'>

                              <?php } ?> 


                        </div>
                      </div>    
                          
                              <div class="col-lg-4">              
                        <div class="form-group">
                            <?php if(!isset($_GET['id'])) { ?>
                          <label for="cntct_nmbr">Contact Number &nbsp;&nbsp;<span style="color:darkred;font-size: 12px;">*Use / For Multiple entries</span></label>
                          
                             <input type="text" class="form-control" name="cntct_nmbr[]" id="cntct_nmbr" value="" placeholder="Contact Number" autocomplete='off'>

                           <?php } ?> 


                        </div>
                      </div>
                      <div class="col-lg-4">              
                        <div class="form-group">
                           <?php if(!isset($_GET['id'])) { ?>
                          <label for="email_id">Email &nbsp;&nbsp;<span style="color:darkred;font-size: 12px;">*Use / For Multiple entries</span></label>
                          
                              <input type="text" class="form-control" name="email_id[]" id="email_id" value="" placeholder="Email" autocomplete='off'>

                               <?php } ?> 
                        </div>
                      </div>
                      <div class="col-lg-2">
                                     <div class="form-group">
                                    <button class="btn btn-primary btn-xs add_cntct_button">+</button>
                                     </div>
                                    </div>

                            </div>  
                             <?php 

            if (isset($_GET['id'])) {

                                $cntctqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM fund_investor_cntct_dtls x, fund_investor_details y WHERE y.id=$id AND y.unique_id = x.unique_id");

                     

                     $a = 1;      

                           while($cntctft=mysqli_fetch_object($cntctqry)) { 

                            ?>

                            <div id="append_cntct" class="col-lg-12">
                              <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>">
    <div class="col-lg-4">
        <div class="form-group">
            <label for="cntct_prsn">Contact Person</label>
            <input type="text" class="form-control" name="cntct_prsn[]" id="cntct_prsn" value="<?php echo $cntctft->cntct_prsn; ?>" placeholder="Contact Person" autocomplete="off" required> </div>
    </div>
    <div class="col-lg-4">
        <div class="form-group">
            <label for="designation">Designation</label>
            <input type="text" class="form-control" name="designation[]" id="designation" value="<?php echo $cntctft->designation; ?>" placeholder="Designation" autocomplete="off" required> </div>
    </div>
    <div class="col-lg-4">
        <div class="form-group">
            <label for="cntct_nmbr">Contact Number &nbsp;&nbsp;<span style="color:darkred;font-size: 12px;">*Use / For Multiple entries</span></label>
            <input type="text" class="form-control" name="cntct_nmbr[]" id="cntct_nmbr" value="<?php echo $cntctft->cntct_nmbr; ?>" placeholder="Contact Number" autocomplete="off" required> </div>
    </div>
    <div class="col-lg-4">
        <div class="form-group">
            <label for="email_id">Email &nbsp;&nbsp;<span style="color:darkred;font-size: 12px;">*Use / For Multiple entries</span></label>
            <input type="text" class="form-control" name="email_id[]" id="email_id" value="<?php echo $cntctft->email_id; ?>" placeholder="Email" autocomplete="off" required> </div>
    </div>
     <?php if($a > 1) {?>
    <button class="btn btn-danger btn-xs remove_cntct" style="margin-top:3px;">X</button>
<?php } ?>
</div>
<?php $a++; }} ?>  
                                  


</div>                                  




                    </fieldset>
              

<fieldset><legend></legend>
  
<div class="input_fields_wrap">                         
                          <div class="col-lg-12">
                      <?php if(isset($_GET['inv_stg'])  &&  ($_GET['inv_stg'] == 'PROPOSAL')){ ?>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="askd_docs">Document Checklist</label>
                                    
                                    <input type="text" name="askd_docs[]" id="askd_docs" class="form-control"  value= ""placeholder="Asked Documents" autocomplete="off">
                                    
                                </div>
                            </div>
                          


                                    <div class="col-lg-2">
                                     <div class="form-group">
                                    <button class="btn btn-primary btn-xs add_field_button">+</button>
                                     </div>
                                    </div>

                                  <?php } if(isset($_GET['id'])) {?>
                                    <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="askd_docs">Document Checklist</label>
                                    
                                   
                                    
                                </div>
                            </div>
                          


                                    <div class="col-lg-2">
                                     <div class="form-group">
                                    <button class="btn btn-primary btn-xs add_field_button">+</button>
                                     </div>
                                    </div>

                                  <?php } ?>


                                    </div>

                                    <?php 

            if (isset($_GET['id'])) {

                                $ftotqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM fund_investor_askdocs x, fund_investor_details y WHERE y.id=$id AND y.unique_id = x.unique_id");

                     

                     $k = 1;      

                           while($reoth=mysqli_fetch_object($ftotqry)) { 

                            ?>
                            <div id="append" class="col-lg-12">
                               
                                  <div class="col-lg-4">
                                      <div class="form-group">
                                          <input type="text" name="askd_docs[]" id="askd_docs" class="form-control" value="<?php echo $reoth->askd_docs;  ?>" placeholder="Asked Documents" required autocomplete="off"> </div>
                                  </div>
                                  <?php if($k > 1) {?>
                                  <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
                                   <?php } ?>
                            </div>

                        <?php $k++; }} ?>    
                          
                           
</div> 
<div class="input_fields_wrapone">                         
                          <div class="col-lg-12">

                     <?php if(isset($_GET['inv_stg'])  &&  ($_GET['inv_stg'] == 'PROPOSAL')){ ?>       
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="snt_docs">Sent Documetns</label>
                                    
                                    <input type="text" name="snt_docs[]" id="snt_docs" class="form-control"  value= ""placeholder="Sent Documetns" autocomplete="off">
                                    
                                </div>
                            </div>

                        

                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="attachment">Attachments</label>
                                 
                                    <input type="file" name="attachment[]" id="attachment" class="form-control"  value= "">
                                   
                                </div>
                            </div>
                            <div class="col-lg-2">
                                     <div class="form-group">
                                    <button class="btn btn-primary btn-xs addone_field_button">+</button>
                                     </div>
                                    </div>
                            <?php } if(isset($_GET['id'])) {?>
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="snt_docs">Sent Documetns</label>
                                    
                                </div>
                            </div>

                        

                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="attachment">Attachments</label>
                                   
                                </div>
                            </div>
                            <div class="col-lg-2">
                                     <div class="form-group">
                                    <button class="btn btn-primary btn-xs addone_field_button">+</button>
                                     </div>
                                    </div>
                                  <?php } ?>
                          </div>
                          <?php 

                      if (isset($_GET['id'])) {

                                $snttqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM fund_investor_sntdocs x, fund_investor_details y WHERE y.id=$id AND y.unique_id = x.unique_id");

                                $coun = mysqli_num_rows($snttqry);



                                if($coun > 0) {

                     $l = 1;      

                           while($ftchsnt=mysqli_fetch_object($snttqry)) { ?>
                                  <div id="appendone" class="col-lg-12">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <input type="text" name="snt_docs[]" id="snt_docs" class="form-control" value="<?php echo $ftchsnt->snt_docs; ?>" placeholder="Sent Documetns" required autocomplete="off"> </div>
                                    </div>

                                    <div class="col-lg-4">
                                <div class="form-group">
                                    
                                    <input type="file" name="attachment[]" id="attachment" class="form-control"  value= "">

                                    <?php

                                        if(isset($_GET['id'])){



                                        if($ftchsnt->attachment!='')

                                                { 

                                                ?>

                                                <?php echo $ftchsnt->attachment; ?>

                                             

                                                <input type="hidden" name="attachment_u[]" value="<?php echo $ftchsnt->attachment; ?>" class= "form-control">

                                        <?php    }  else { ?>



                                                 <input type="hidden" name="attachment_u[]" value="" class= "form-control">

                                            <?php }} ?>
                                   
                                </div>
                            </div>
                                    <?php if($l > 1) {?>
                                    <button class="btn btn-danger btn-xs removeone_field" style="margin-top:3px;">X</button>
                                  <?php } ?>
                                </div>
                                <?php $l++; }} else{?>

                                  <div id="appendone" class="col-lg-12">
                                    <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <input type="text" name="snt_docs[]" id="snt_docs" class="form-control" value="" placeholder="Sent Documetns"  autocomplete="off"> </div>
                                    </div>
                                    <div class="col-lg-4">
                                <div class="form-group">
                                   
                                    
                                    <input type="file" name="attachment[]" id="attachment" class="form-control"  value= "">
                                  
                                </div>
                            </div>


                                  </div>
                                  <?php }} ?>
                           
</div>           

 <?php if(isset($_GET['inv_stg'])  &&  ($_GET['inv_stg'] == 'PROPOSAL')){ ?>               
                    <div class="col-lg-12">
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="durn_rply">Duration of Reply</label>
                          
                             <input type="text" class="form-control" name="durn_rply" id="durn_rply" value="<?php if(isset($_GET['id'])) { echo $result->durn_rply;}?>" placeholder="Duration of Reply" autocomplete='off'>

                           


                        </div>
                      </div>
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="follw_up_dt">Follow Up Date</label>
                          
                            

                              <div class='input-group date' id='datetimepicker1'>

                                    <input type="text" name="follw_up_dt" id="follw_up_dt" placeholder="YYYY-MM-DD" value="<?php if(isset($_GET['id'])) { echo $result->follw_up_dt;}?>"<?php if(isset($_GET['id'])){ echo 'readonly';} ?> class="form-control datepicker" autocomplete="off">

                                <span class="input-group-addon">

                                                          <span class="glyphicon glyphicon-calendar"></span>

                                                        </span>

                          </div>


                        </div>
                      </div>
                    </div>  

<?php } if(isset($_GET['id'])){?>

   <div class="col-lg-12">
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="durn_rply">Duration of Reply</label>
                          
                             <input type="text" class="form-control" name="durn_rply" id="durn_rply" value="<?php if(isset($_GET['id'])) { echo $result->durn_rply;}?>" placeholder="Duration of Reply" autocomplete='off'>

                           


                        </div>
                      </div>
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="follw_up_dt">Follow Up Date</label>
                          
                            

                              <div class='input-group date' id='datetimepicker1'>

                                    <input type="text" name="follw_up_dt" id="follw_up_dt" placeholder="YYYY-MM-DD" value="<?php if(isset($_GET['id'])) { echo $result->follw_up_dt;}?>"<?php if(isset($_GET['id'])){ echo 'readonly';} ?> class="form-control datepicker" autocomplete="off">

                                <span class="input-group-addon">

                                                          <span class="glyphicon glyphicon-calendar"></span>

                                                        </span>

                          </div>


                        </div>
                      </div>
                    </div> 

                  <?php } ?>
                
                </fieldset>

                <div class="col-lg-12">

                    <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upinvstrdtls"; } else { echo "invstrdtls" ;} ?>" id="invstrdtls"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                </div> 
                    </form>
                
                <p style="padding-top:20px;">&nbsp;</p>
                            
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
