<?php 
require_once('../auth.php'); 
require_once('../config.php'); 
?>
<!-- 
::Page Nomenclature::
# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcasgnentry.php <self page name>
# About Page: This page is used for lc assign listing addition page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-10-01 <page creation date>
# Modification By:  <who recently modified this page>
# Modification Date:  <page modification date>
# Linked Page(s): lcasgnlist.php,lcasgnview.php <pages name that link with this page>
# Database Tables: fin_lcasgn, fin_lcasgn_dtls, prj_supplier, prj_organisation, fin_bank, mstr_emp  <tables name that link with this page>
-->
<?php
$created_by =$_SESSION['ERP_SESS_ID'];
$created_on = date("Y-m-d H:i:s");
$todaydate = date("Y-m-d");
$edt = date('d-m-Y');
$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id='$empid'") or die(mysqli_error($con));
while($rrs=mysqli_fetch_array($sq))
{
  $cnnn = $rrs['fullname'];
}

if(isset($_POST['submit'])) // Add query
{
  $lcnumid =mysqli_real_escape_string($con , $_POST['lcnumid']);              // lc number id
  $orgid =mysqli_real_escape_string($con , $_POST['orgid']);                  // orgid
  $bnkid =mysqli_real_escape_string($con , $_POST['bnkid']);                  // bnkid
  $accid =mysqli_real_escape_string($con , $_POST['accid']);                  // accid
  // $lcisuedt =mysqli_real_escape_string($con , $_POST['lcisuedt']);          // date
  $lcisuedt = date('Y-m-d',strtotime($_POST['lcisuedt']));
  $splrid =mysqli_real_escape_string($con , $_POST['splrid']);                // suplrid  **********
  $lcamnt =mysqli_real_escape_string($con , $_POST['lcamnt']);//  sd          // lcamntlimit  
  $totalinvcamnt =mysqli_real_escape_string($con , $_POST['totalinvcamnt']);
  $cday =mysqli_real_escape_string($con , $_POST['cday']);

  $insertsql=mysqli_query($con,"INSERT INTO `fin_lcasgn` (`lcnumid`, `orgid`, `bnkid`, `accid`, `lcisuedt`, `splrid`, `lcamnt`, `dt`, `created_by`, `created_on`,`cday`) VALUES ( '$lcnumid', '$orgid', '$bnkid', '$accid', '$lcisuedt', '$splrid', '$lcamnt', '$todaydate','$created_by', '$created_on','$cday')");

  $last_id = mysqli_insert_id($con);

if($insertsql){
  $invcamnt = count($_POST['invcamnt']);
  $in=0;
  for($j = 0; $j < $invcamnt ; $j++) {
    if(isset($_POST['invcamnt'][$j]) &&  isset($_POST['invcdt'][$j]) && isset($_POST['invcno'][$j]) ){
      $invcamnt = $_POST['invcamnt'][$j];    // invc amnt
      $invcdt = $_POST['invcdt'][$j];        // invc date
      $duedte=date('Y-m-d', strtotime($invcdt. "$cday days"));     //duedate
      //$duedte=date_add($date,date_interval_create_from_date_string("$cday days"));
      $invcno = $_POST['invcno'][$j];        // invc number particulars
      $insrtseql=mysqli_query($con,"INSERT INTO `fin_lcasgn_dtls` (`lcasgnid`, `invcno`, `invcdt`, `invcamnt`, `entrydt`) VALUES ( '$last_id', '$invcno', '$invcdt', '$invcamnt', '$todaydate')");


      $insrtseql=mysqli_query($con,"INSERT INTO `fin_lcasgn_stmt` (`lcnumid`, `orgid`, `bnkid`, `accid`, `splrid`,`invcdt`,`invcno`,`invcamnt`,`typ`,`tblnm`,`refid`,`tdyentry`,`lcamnt`,`duedte`,`cday`,`created_by`) VALUES ('$lcnumid', '$orgid', '$bnkid', '$accid', '$splrid','$invcdt','$invcno','$invcamnt','invc','fin_lcasgn','$last_id','$todaydate','$lcamnt','$duedte','$cday','$created_by')");
    }
    if($insrtseql){
      $updtdys=mysqli_query($con," UPDATE fin_lcasgn SET totalinvcamnt='$totalinvcamnt' WHERE id='$last_id'");
      $msg="LC Assignment Insert Successfully...";
    }else{
      $msg="LC Assignment Failed to Insert  ...";
    }
  }
 }
}

if(isset($_POST['update'])) // Add query
{
  $id=$_GET['id'];
  $lcnumid =mysqli_real_escape_string($con , $_POST['lcnumid']);
  $orgid =mysqli_real_escape_string($con , $_POST['orgid']);
  $bnkid =mysqli_real_escape_string($con , $_POST['bnkid']);
  $accid =mysqli_real_escape_string($con , $_POST['accid']);
  
  //$lcisuedt =mysqli_real_escape_string($con , $_POST['lcisuedt']);  //date 
  $lcisuedt = date('Y-m-d',strtotime($_POST['lcisuedt']));

  $splrid =mysqli_real_escape_string($con , $_POST['splrid']);
  $lcamnt =mysqli_real_escape_string($con , $_POST['lcamnt']);
  $totalinvcamnt =mysqli_real_escape_string($con , $_POST['totalinvcamnt']);
  $cday =mysqli_real_escape_string($con , $_POST['cday']); 

  $query = mysqli_query($con,"UPDATE `fin_lcasgn` SET lcnumid='$lcnumid' ,orgid='$orgid' ,bnkid='$bnkid' ,accid='$accid' ,lcisuedt='$lcisuedt',splrid='$splrid',lcamnt='$lcamnt',cday='$cday' WHERE id='$id'") or die(mysqli_error($con));
  $deletedata=mysqli_query($con,"DELETE FROM  fin_lcasgn_dtls WHERE `lcasgnid`='$id' ");
  $deletedata=mysqli_query($con,"DELETE FROM fin_lcasgn_stmt WHERE `refid`='$id' AND  tblnm='fin_lcasgn' AND typ='invc' ");
  $invcamnt = count($_POST['invcamnt']);
  $in=0;
  for($j = 0; $j < $invcamnt ; $j++) 
  {
    if(isset($_POST['invcamnt'][$j]) &&  isset($_POST['invcdt'][$j]) && isset($_POST['invcno'][$j])){
      $invcamnt = $_POST['invcamnt'][$j];
      $invcdt = $_POST['invcdt'][$j];
      $duedte=date('Y-m-d', strtotime($invcdt. ' + 90 days'));     //duedate
      $invcno = $_POST['invcno'][$j];
      $insrtseql=mysqli_query($con,"INSERT INTO `fin_lcasgn_dtls` (`lcasgnid`, `invcno`, `invcdt`, `invcamnt`, `entrydt`) VALUES ( '$id', '$invcno', '$invcdt', '$invcamnt', '$todaydate')");

$insrtseql=mysqli_query($con,"INSERT INTO `fin_lcasgn_stmt` (`lcnumid`, `orgid`, `bnkid`, `accid`, `splrid`,`invcdt`,`invcno`,`invcamnt`,`typ`,`tblnm`,`refid`,`tdyentry`,`lcamnt`,`duedte`,`cday`,`created_by`) VALUES ('$lcnumid', '$orgid', '$bnkid', '$accid', '$splrid','$invcdt','$invcno','$invcamnt','invc','fin_lcasgn','$id','$todaydate','$lcamnt','$duedte','$cday','$created_by')");
    }
    if($insrtseql){
      $updtdys=mysqli_query($con," UPDATE fin_lcasgn SET totalinvcamnt='$totalinvcamnt' WHERE id='$id'");
      $msg="LC Assignment Update Successfully  ...";
    }else{
      $msg="LC Assignment Failed to Update  ...";
    }
  }
}
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>LC Assign : Suryam Group</title>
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
        <script src="../js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="../images/favicon.png" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
<!-- Calendar -->
        <script type="text/javascript" src="../calendar/datepicker.js"></script>
        <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
<!-- //Calendar -->

<!-- Used For Auto Typing Search -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<!-- // Used For Auto Typing Search-->
<!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<!-- DATETIMEPICKER CDNs -->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.20.1/moment.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<!-- DATETIMEPICKER CDNs -->
        <script>
        $(document).ready(function() { 
          startclock ();
        })
        </script>
<script type="text/javascript">  
$(document).ready(function()
 {
  //var max_fields      = 10; //Maximum input boxes allowed
  var wrapper         = $(".input_fields_wrap"); //Fields wrapper
  var add_button      = $(".add_field_button"); //Add button ID
  var y =100;
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault(); //max input box allowed
         //   if(x < max_fields){ //max input box allowed 
           //   x++;
           $(wrapper).append('<tr id="append"><td style="color: blue;" align="center"><input type="text" class="form-control" name="invcno[]" id="invcno'+y+'" data-id="'+y+'" value="" placeholder="Enter Name Here" required></td><td style="color: blue;" align="center"><input type="text" class="form-control" name="invcdt[]" id="invcdt'+y+'" data-id="'+y+'" value="" placeholder="Select Date Here" required></td><td style="color: blue;" align="center"><input type="text" class="form-control persum" name="invcamnt[]" id="invcamnt'+y+'" data-id="'+y+'" placeholder="Enter Amount Here" onkeypress="return ssd(this, event);" required></td><td align="center"><button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;">X</button></td></tr>');
           //add input box
       //  }
        $(function(){ $("#invcdt"+y).datetimepicker({format:'YYYY-MM-DD'}); });
        //$(function(){ $("#duedte"+y).datetimepicker({format:'YYYY-MM-DD'}); });

        $("#invcamnt"+y).keyup(function(){
          ttlamnt();
        });
      y++;
    });
   
$(wrapper).on("click","#remove_field", function(e){ //user click on remove text 
     e.preventDefault();
    $(this).closest('#append').remove();
    ttlamnt()
  });
});
</script>




<script>
 $(function(){ $('#invcdt').datetimepicker({format:'YYYY-MM-DD'}); }); 

/*
  $(function(){ 
  $("#invcdt").datetimepicker({ 
  dateFormat: "YYYY-MM-DD",
  onSelect: function(){ 
    var selected = $(this). val(); 
    alert(selected); } 
  });
  });
*/




$(function(){ $('#duedte').datetimepicker({format:'YYYY-MM-DD'});   });

$(document).ready(function(){

  $("#submit").click(function(){
  var lcnumid = $("#lcnumid").val();
  var orgnm= $("#orgnm").val();
  var orgid = $("#orgid").val();
  var bnknm = $("#bnknm").val();
  var bnkid = $("#bnkid").val();
  var accnm = $("#accnm").val();
  var accid = $("#accid").val();
  var lcisuedt = $("#lcisuedt").val();
  var splrnm = $("#splrnm").val();
  var lcamnt = $("#lcamnt").val();
  var lcamnt =parseFloat(lcamnt);
  var totalinvcamnt = $("#totalinvcamnt").val();
  var totalinvcamnt =parseFloat(totalinvcamnt);
  var invcamntbfr = $("#invcamntbfr").val();
  var invcamntbfr =parseFloat(invcamntbfr);
  var sumttl= +totalinvcamnt + +invcamntbfr;
  var rqdta= +lcamnt - invcamntbfr;

  if( lcnumid ==''){
    alert("Choose LC Number");
    $("#lcnumid").focus();
    return false;
  }
  if( orgnm ==''){
    alert("Organisation can not be empty ");
    $("#orgnm").focus();
    return false;
  }
  if(bnknm ==''){
    alert("Bank Name can not be empty.....");
    $("#bnknm").focus();
    return false;
  }
  if( accnm ==''){
    alert("Account Name can not be empty.......");
    $("#accnm").focus();
    return false;
  }
  if( lcisuedt ==''){
    alert("Date cannot be empty .......");
    $("#lcisuedt").focus();
    return false;
  }
  if( splrnm ==''){
    alert("Supplier Name can not be empty.......");
    $("#splrnm").focus();
    return false;
  }
  if( lcamnt ==''){
    alert("Amount can not be empty .......");
    $("#lcamnt").focus();
    return false;
  }
  if( (totalinvcamnt =='') || (totalinvcamnt == 0))
  {
    alert("Total Amount can not be empty.......");
    $("#totalinvcamnt").focus();
    return false;
  }
  if(sumttl >lcamnt){
    alert("Total Amount should be less than "+rqdta);
    $("#totalinvcamnt").focus();
    return false;
  }
  });

  $("#update").click(function(){
  

  var lcnumid = $("#lcnumid").val();
  var orgnm= $("#orgnm").val();
  var orgid = $("#orgid").val();
  var bnknm = $("#bnknm").val();
  var bnkid = $("#bnkid").val();
  var accnm = $("#accnm").val();
  var accid = $("#accid").val();
  var lcisuedt = $("#lcisuedt").val();
  var splrnm = $("#splrnm").val();
  var lcamnt = $("#lcamnt").val();
  var totalinvcamnt = $("#totalinvcamnt").val();

  var lcamnt = $("#lcamnt").val();
  var lcamnt =parseFloat(lcamnt);

  var totalinvcamnt = $("#totalinvcamnt").val();
  var totalinvcamnt =parseFloat(totalinvcamnt);

  var invcamntbfr = $("#invcamntbfr").val();
  var invcamntbfr =parseFloat(invcamntbfr);

  var sumttl= +totalinvcamnt + +invcamntbfr;
  var rqdta= +lcamnt - invcamntbfr;

  if( lcnumid ==''){
  alert("Choose LC Number");
  $("#lcnumid").focus();
  return false;
  }

  if( orgnm ==''){
    alert("Organisation can not be empty ");
    $("#orgnm").focus();
    return false;
  }

  if(bnknm ==''){
    alert("Bank Name can not be empty.....");
    $("#bnknm").focus();
    return false;
  }

  if( accnm ==''){
    alert("Account Name can not be empty.......");
    $("#accnm").focus();
    return false;
  }

  if( lcisuedt ==''){
    alert("Date cannot be empty .......");
    $("#lcisuedt").focus();
    return false;
  }
  if( splrnm ==''){
    alert("Supplier Name can not be empty.......");
    $("#splrnm").focus();
    return false;
  }
  if( lcamnt ==''){
    alert("Amount can not be empty .......");
    $("#lcamnt").focus();
    return false;
  }
  if( (totalinvcamnt =='') || (totalinvcamnt == 0)){
    alert("Total Amount can not be empty.......");
    $("#totalinvcamnt").focus();
    return false;
  }
  });
});

</script>

<style>
  .glyphicon{
    line-height: 0 !important;
  }
</style>
        

        
    </head>
    <body>
        <div id="wrapper">
<!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">               
               <?php require_once('../header.php');         // include Header Portion    ?>                
               <?php require_once('../menu.php');         // include Menu Portion    ?> 
            </nav>
<!-- EMPLOYEE DATA RETRIEVE FROM SESSION VARIABLE --------->
             <div id="page-wrapper">
              <div class="row">
                <div class="col-lg-12">
                 <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update LC Assignment Details :"; } else { echo "LC Assignment Details Entry :" ;} ?></h4>
                  <?php 
                  if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
                  ?>
                </div>
<!-- /.col-lg-12 -->
              </div>
                <div class="row">
                  <span style="float:right;">
                    <a href="lcasgnlist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                  </span>
                </div>
          <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
          <?php 
          if(isset($_GET['id'])){
          $id=$_GET['id'];
          $query = mysqli_query($con,"SELECT x.*, z.`bnkname`, z.`accnum`, y.`organisation`, a.`supplier_name`,c.`lcnum`,b.`fullname` FROM `fin_lcasgn` x,`prj_organisation` y,`fin_bank` z,`prj_supplier` a,`mstr_emp` b,fin_lce c WHERE x.`id`='$id' and  x.`orgid`=y.`id` AND x.`bnkid`=z.`id` AND x.`splrid`=a.`id` AND x.`created_by`=b.`id` AND x.`status`='1' and x.`lcnumid`=c.`id` ORDER BY x.`id` DESC");
          $fetcheddata = mysqli_fetch_object($query);
          } ?>
          <input type="hidden" name="rcrdid" id="rcrdid" value="<?php if(isset($_GET['id'])){ echo $id; } ?>" >
          <input type="hidden" name="text" id="lceditid" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->lcnumid; } ?>" >
          <div class="fieldVendor">
            <div class="col-lg-12" style="padding: 20px; margin-bottom: 10px;">
              <div class="col-lg-4">
               <div class="form-group">
                 <label for="org">Select LC Number :</label>
                 <select name="lcnumid" id="lcnumid" class="form-control">  
                   <?php
                if(isset($_GET['id'])){ 
                  $lcnumid=$fetcheddata->lcnumid;
                  echo "<option value='$fetcheddata->lcnumid'>$fetcheddata->lcnum</option>";
                } ?>
                <option value="">---Select LC Number---</option>
                <?php
                $sqs = mysqli_query($con,"SELECT * FROM `fin_lce` where status='1' and aprv_status='1' ") or die(mysqli_error($con));
                while($rsm = mysqli_fetch_array($sqs))
                {
                  $idds = $rsm['id'];
                  $lcnum = $rsm['lcnum'];
                  ?>
                  <option value="<?php echo $idds; ?>"><?php echo $lcnum; ?></option>
                  <?php } ?>
                 </select>
               </div>
              </div>
              <div class="col-lg-4">
               <div class="form-group">
                <label for="org">Organisation :</label>
                <input type="text" name="orgnm" id="orgnm" placeholder="Organisation Name Here" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->organisation; } ?>" class="form-control" readonly>
                 <input type="hidden" name="orgid" id="orgid" placeholder="Organisation ID Here" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->orgid; } ?>" class="form-control" readonly>
               </div>
              </div>
            </div>
              <div class="col-lg-12">
              <div class="col-lg-4">
               <div class="form-group">
                <label for="org">Bank :</label>
                <input type="text" name="bnknm" id="bnknm" placeholder="Bank Name Here" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->bnkname; } ?>" class="form-control" readonly>
                 <input type="hidden" name="bnkid" id="bnkid" placeholder="Bank ID Here" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->bnkid; } ?>" class="form-control" readonly>
               </div>
              </div>

              <div class="col-lg-4"> 
               <div class="form-group">
                 <label for="org">Account Number</label>
                 <input type="text" name="accnm" id="accnm" placeholder="Account Number Here" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->accnum; } ?>" class="form-control" readonly>
                 <input type="hidden" name="accid" id="accid" placeholder="Account ID Here" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->bnkid; } ?>" class="form-control" readonly>
               </div>
              </div>

              <div class="col-lg-4"> 
               <div class="form-group">
                 <label for="org">Credit Days</label>
                 <input type="text" name="cday" id="cday" placeholder="Credit days Here" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->cday; } ?>" class="form-control" readonly>
               </div>
              </div>

              <div class="col-lg-4">
               <div class="form-group">
                 <label for="org">LC Date (Issue Date):</label>
                 <input type="text" name="lcisuedt" id="lcisuedt" placeholder="LC Date Here" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->lcisuedt; } ?>" class="form-control" readonly>
               </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="ltr_ctg_nm">LC Supplier :</label>
                  <input type="text" name="splrnm" id="splrnm" placeholder="LC Supplier Name" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->supplier_name; } ?>" class="form-control" readonly>
                 <input type="hidden" name="splrid" id="splrid" placeholder="LC Supplier ID" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->splrid; } ?>" class="form-control" readonly>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="ltr_ctg_nm">LC Amount :</label>
                  <input type="text" name="lcamnt" id="lcamnt" placeholder="LC Date ID Here" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->lcamnt; } ?>" class="form-control" readonly>
                </div>
              </div>
              <?php 
              if(isset($_GET['id'])){
              $rslt = mysqli_query($con, "SELECT sum(totalinvcamnt) as amntsum FROM `fin_lcasgn` WHERE lcnumid='$lcnumid' and id<>'$id'");
              $rw = mysqli_fetch_object($rslt);
                if($rw->amntsum!='')
                {
                  $prvslcamnt=$rw->amntsum;
                }else{
                  $prvslcamnt=0;
                }
              } ?>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="ltr_ctg_nm">Invoice Amount Before :</label>
                  <input type="text" name="invcamntbfr" id="invcamntbfr" placeholder="LC Date ID Here" value="<?php if(isset($_GET['id'])){ echo $prvslcamnt; } ?>" class="form-control" readonly>
                </div>
              </div>
            </div>
            <div class="col-lg-12">
                  <table class="table table-bordered">  <!--  -->
                    <thead class="thead-dark">
                      <tr> 
                        <th style="text-align: center;">Invoice Number</th>
                        <th style="text-align: center;">Date</th>
                        <th style="text-align: center;">Amount</th>
                        <th style="text-align: center;">Actions</th>
                      </tr>
                    </thead> 
                  <tbody class="input_fields_wrap">
<?php
if(isset($_GET['id'])){
$y=1;
$t=200;
$z=1; 
$id=$_GET['id'];
$sqlquery=mysqli_query($con,"SELECT * from fin_lcasgn_dtls WHERE lcasgnid='$id'");
while($data=mysqli_fetch_object($sqlquery)){ ?>
<tr id="append"> 
                        <td style="color: blue;" align="center">
                          <input required type="text" class="form-control" name="invcno[]" id='<?php echo "invcno$t"; ?>' value="<?php if(isset($_GET['id'])) { if($data->invcno!=''){ echo "$data->invcno";} else{ echo "NA";} }  ?>" placeholder="Enter Name Here" >
                        </td> 
                        <td style="color: blue;" align="center">
                          <input required type="text" class="form-control" name="invcdt[]" id='<?php echo "invcdt$t"; ?>' value="<?php if(isset($_GET['id'])) { if($data->invcdt!=''){ echo "$data->invcdt";} else{ echo "NA";} }  ?>" placeholder="Enter Name Here">
                        </td>
                        <td style="color: blue;" align="center">
                          <input type="text" class="form-control persum" name="invcamnt[]" id='<?php echo "invcamnt$t"; ?>' data-id='<?php echo $t; ?>' value="<?php if(isset($_GET['id'])) { if($data->invcamnt!=''){ echo "$data->invcamnt";} else{ echo "NA";} }  ?>" placeholder="Enter Name Here" onkeypress="return ssd(this, event);" required>
                        </td> 



<script type="text/javascript">
  $("#invcamnt<?php echo $t; ?>").keyup(function(){
    ttlamnt();
  });
</script>



                        <td style="color: blue;" align="center">
                          <?php if($z==1){  ?>
                          <button class="btn btn-primary btn-xs add_field_button">+</button>
                          <?php }else{ ?>
                            <button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;">X</button>
                          <?php } ?>
                        </td><!--  -->
                    </tr>
<?php 
    $t++;
    $z++;
} } ?>
                    <?php if(!isset($_GET['id'])){ ?>
                    <tr>
                        <td style="color: blue;" align="center">
                          <input required type="text" class="form-control" name="invcno[]" id="invcno" value="" placeholder="Enter Invoice Number Here" required>
                        </td>
                        <td style="color: blue;" align="center">
                          <input required type="text" class="form-control" name="invcdt[]" id="invcdt"  value="" placeholder="Enter Date Here" required>
                        </td>
                        <td style="color: blue;" align="center">
                          <input required type="text" class="form-control persum" name="invcamnt[]" id="invcamnt" placeholder="Enter Amount Here" onkeypress="return ssd(this, event);" required>
                        </td>
                        <td style="color: blue;" align="center">
                          <button class="btn btn-primary btn-xs add_field_button">+</button>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                  <tfoot>
                      <td style="color:blue;" align="center" colspan="2">
                        <label for="ltr_ctg_nm">Total :</label>
                      </td>
                      <td style="color:blue;" align="center">
                        <input type="text" class="form-control" name="totalinvcamnt" id="totalinvcamnt" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->totalinvcamnt; } ?>" placeholder="Total Amount Here" readonly>
                      </td>
                  </tfoot>
                  </table>
                </div>
                <div class="col-lg-12">
                  <input type="submit" name="<?php if(isset($_GET['id'])){ echo "update"; }else{ echo "submit"; } ?>" id="<?php if(isset($_GET['id'])){ echo "update"; }else{ echo "submit"; } ?>" value="<?php if(isset($_GET['id'])){ echo "UPDATE"; }else{ echo "SUBMIT"; } ?>" class="btn btn-success mr-2" style="float:right;">
                </div>
      </form>
                <p style="padding-top:20px;">&nbsp;</p>
           </div>
<!-- /.row -->
          </div>
<!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
       </div> 
<!-- /#wrapper -->

<script type="text/javascript">
  $("#invcdt").change(function(){
  })

  $("#lcnumid").change(function(){
      var lcnumid = $("#lcnumid").val();
      var lceditid=$("#lceditid").val();
      var rcrdid=$("#rcrdid").val();
      if( lcnumid != '')
      {
        $.ajax(
        {
          url:"get_lcasgn_dtls.php",
          data:{lcnumid:lcnumid,rcrdid:rcrdid,lceditid:lceditid},
          type:'POST',
          success:function(hulk)
          {
            var sd = $.trim(hulk);
            var str = sd;
            var acc=str.split("*");
            document.getElementById("orgnm").value = acc[0];
            document.getElementById("orgid").value = acc[1];
            document.getElementById("bnknm").value = acc[2];
            document.getElementById("bnkid").value = acc[3];
            document.getElementById("accnm").value = acc[4];
            document.getElementById("accid").value = acc[5];
            document.getElementById("lcisuedt").value = acc[6];
            document.getElementById("splrnm").value = acc[7];
            document.getElementById("splrid").value = acc[8];
            document.getElementById("lcamnt").value = acc[9];
            document.getElementById("invcamntbfr").value = acc[10];
            document.getElementById("cday").value = acc[11];
          }
        });
      }else{
        $('orgnm').val('');
        document.getElementById("orgnm").value = '';
        document.getElementById("orgid").value = '';
        document.getElementById("bnknm").value = '';
        document.getElementById("bnkid").value = '';
        document.getElementById("accnm").value = '';
        document.getElementById("accid").value = '';
        document.getElementById("lcisuedt").value = '';
        document.getElementById("splrnm").value = '';
        document.getElementById("splrid").value = '';
        document.getElementById("lcamnt").value = '';
        document.getElementById("invcamntbfr").value = '';
        document.getElementById("cday").value = '';
      }
  })

$(function(){
  $("#lcnumid").chosen();
});

$("#invcamnt").keyup(function(){  
  ttlamnt();
});

function ttlamnt(){
  var totalsum= 0;
  $(".persum").each(function() 
  {
    totalsum += +$(this).val();
  });
  var totalsum = totalsum.toFixed(2);
  $("#totalinvcamnt").val(totalsum);
}

function ssd(txt, evt) {   
  var charCode = (evt.which) ? evt.which : evt.keyCode;
  if (charCode == 46) {
  //Check if the text already contains the . character
    if (txt.value.indexOf('.') === -1) {
      return true;
    } else {
      return false;
    }
  } else{
    if (charCode > 31 && (charCode < 48 || charCode > 57))
      return false;
  }
  return true;
}




</script>
<!-- Metis Menu Plugin JavaScript -->
  <script src="../js/metisMenu.min.js"></script>
<!-- Custom Theme JavaScript -->
  <script src="../js/startmin.js"></script>
    </body>
</html>