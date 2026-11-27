<?php 
require_once('../auth.php'); 
require_once('../config.php'); 
?>
<!-- 
::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcLimitentry.php <self page name>
# About Page: This page is used for lc Limit addition page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-09-08 <page creation date>
# Modification By: Sambit Kumar Pati <who recently modified this page>
# Modification Date: 18/09/2021 <page modification date>
# Linked Page(s): lcLimitlist.php, get_lcr_dtls.php  <pages name that link with this page> 
# Database Tables: mstr_emp , fin_lce ,fin_lce_aprv ,fin_lce_aprv, fin_lce ,fin_lcr ,prj_organisation, fin_bank,mstr_emp <tables name that link with this page>
-->

<?php 
$created_by =$_SESSION['ERP_SESS_ID'];
$current_date = date("Y-m-d H:i:s");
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
  $orgid =mysqli_real_escape_string($con , $_POST['orgid']);
  $bnk =mysqli_real_escape_string($con , $_POST['bnk']);                             
  $accnum =mysqli_real_escape_string($con , $_POST['accnum']);
  $lmt =mysqli_real_escape_string($con , $_POST['lmt']);
  $lclmtdt = date('Y-m-d',strtotime($_POST['lclmtdt']));                  

$sqs = mysqli_query($con,"SELECT count(*) as rds from fin_lclimit where accnum='$accnum' AND  bnk='$bnk' AND orgid='$orgid'") or die(mysqli_error($con));
$rsm = mysqli_fetch_object($sqs);
$cntrsm=$rsm->rds;
if($cntrsm > 0){
  $sqs = mysqli_query($con,"DELETE FROM fin_lclimit WHERE accnum='$accnum' AND  bnk='$bnk' AND orgid='$orgid'") or die(mysqli_error($con));
  echo "DELETE FROM fin_lclimit WHERE accnum='$accnum' AND  bnk='$bnk' AND orgid='$orgid'<br> <br> boom";
}

  $mainins=mysqli_query($con,"INSERT INTO `fin_lclimit`(orgid ,bnk ,accnum ,lmt ,lclmtdt, dt, created_by, created_on) VALUES ('$orgid', '$bnk', '$accnum', '$lmt', '$lclmtdt', '$todaydate','$created_by','$current_date')") or die(mysqli_error($con));
  $last_id = mysqli_insert_id($con);
  $hstryins=mysqli_query($con,"INSERT INTO `fin_lclimit_hstry`(fin_lclimit_id,orgid ,bnk ,accnum ,lmt ,lclmtdt, dt, created_by, created_on) VALUES ('$last_id','$orgid', '$bnk', '$accnum', '$lmt', '$lclmtdt', '$todaydate','$created_by','$current_date')") or die(mysqli_error($con));
  if($hstryins){
    $msg="LC Limit Submitted Successfully  ...";
  }
}

if(isset($_POST['update'])) // Add query
{
  $id=$_GET['id'];
  $orgid =mysqli_real_escape_string($con , $_POST['orgid']);
  $bnk =mysqli_real_escape_string($con , $_POST['bnk']);
  $accnum =mysqli_real_escape_string($con , $_POST['accnum']);
  $lmt =mysqli_real_escape_string($con , $_POST['lmt']);
  $lclmtdt = date('Y-m-d',strtotime($_POST['lclmtdt']));
  $query = mysqli_query($con,"UPDATE`fin_lclimit` SET orgid='$orgid' ,bnk='$bnk' ,accnum='$accnum' ,lmt='$lmt' ,lclmtdt='$lclmtdt' WHERE id='$id'") or die(mysqli_error($con));

  $query = mysqli_query($con,"UPDATE `fin_lclimit_hstry` SET orgid='$orgid' ,bnk='$bnk' ,accnum='$accnum' ,lmt='$lmt' ,lclmtdt='$lclmtdt' WHERE fin_lclimit_id='$id'") or die(mysqli_error($con));
  if($query){
    $msg="LC Limit Updated Successfully  ...";
  }
}
?>




<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dollar Position : Suryam Group</title>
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

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<!-- DATETIMEPICKER CDNs -->
        <script>
        $(document).ready(function() { 
          startclock ();
        })
        </script>



<script>
    /*$(function () {  
        $('#lclmtdt').datetimepicker({format:'YYYY-MM-DD'});
    });*/
</script>




<script>
 $(function(){ $('#lclmtdt').datetimepicker({format:'YYYY-MM-DD'});   });

$(document).ready(function(){

  $("#submit").click(function(){
  var orgid = $("#orgid").val();  
  var bnk = $("#bnk").val();
  var accnum = $("#accnum").val();
  var lmt = $("#lmt").val();
  var lclmtdt = $("#lclmtdt").val();

  if( orgid ==''){
  alert("Chooe Organisation ");
  $("#orgid").focus();
  return false;
  }

  if( bnk ==''){
  alert("Choose Bank ");
  $("#bnk").focus();
  return false;
  }

  if( accnum ==''){
  alert("Account Number Cannot be empty . ......");
  $("#accnum").focus();
  return false;
  }

  if(lmt ==''){
  alert("Enter limit......");
  $("#lmt").focus();
  return false;
  }


  if( lclmtdt ==''){
  alert("Select Date .......");
  $("#lclmtdt").focus();
  return false;
  }

  });

  $("#update").click(function(){
  var orgid = $("#orgid").val();  
  var bnk = $("#bnk").val();
  var accnum = $("#accnum").val();
  var lmt = $("#lmt").val();
  var lclmtdt = $("#lclmtdt").val();

  if( orgid ==''){
  alert("Choose Organisation ");
  $("#orgid").focus();
  return false;
  }

  if( bnk ==''){
  alert("Choose Bank ");
  $("#bnk").focus();
  return false;
  }

  if( accnum ==''){
  alert("Account Number Cannot be empty . ......");
  $("#accnum").focus();
  return false;
  }

  if(lmt ==''){
  alert("Enter limit......");
  $("#lmt").focus();
  return false;
  }


  if( lclmtdt ==''){
  alert("Select Date .......");
  $("#lclmtdt").focus();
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
               <?php require_once('../header.php'); // include Header Portion ?>                
               <?php require_once('../menu.php'); // include Menu Portion ?> 
            </nav>
<!-- EMPLOYEE DATA RETRIEVE FROM SESSION VARIABLE --------->
             <div id="page-wrapper">
              <div class="row">
                <div class="col-lg-12">
                 <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update LC Limit Details :"; } else { echo "LC Limit Details Entry :" ;} ?></h4>
                  <?php 
                  if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
                  ?>
                </div>
<!-- /.col-lg-12 -->
              </div>
                <div class="row">
                  <span style="float:right;">
                    <a href="lclimitlist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                  </span>
                </div>
<?php 
  $query = mysqli_query($con,"SELECT DISTINCT x.`bnk`, z.`bnkname` FROM `fin_lclimit` x,`fin_bank` z WHERE x.`bnk`=z.`id` and x.`status`='1' ORDER BY x.`id` DESC"); 
  while($fetcheddata = mysqli_fetch_object($query)){
    $bnk = $fetcheddata->bnk;
    $bnkname = $fetcheddata->bnkname;
    // echo "bnk = $bnk bnkname = $bnkname <br>";
  }
?>

          <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
          <?php  
          if(isset($_GET['id'])){ 
          $id=$_GET['id'];
          //echo "id = ".$id;
          $query = mysqli_query($con,"SELECT x.*, y.`organisation`, z.`bnkname`, z.`accnum` as acnumber, a.`fullname` FROM `fin_lclimit` x,`prj_organisation` y,`fin_bank` z,`mstr_emp` a WHERE x.`orgid`=y.`id` and x.`bnk`=z.`id` and x.`created_by`=a.`id` and x.`status`='1' and x.`id`='$id' ORDER BY x.`id` DESC");
          $fetcheddata = mysqli_fetch_object($query);
          } ?>
          <input type="hidden" name="rcrdid" id="rcrdid" value="<?php if(isset($_GET['id'])){ echo $id; } ?>" >
          <div class="fieldVendor">  
            <div class="col-lg-12" style="padding: 20px; margin-bottom: 10px;">
              
              <div class="col-lg-4">
               <div class="form-group">
                 <label for="org">Organisation :</label>
                 <select name="orgid" id="orgid" class="form-control">
                   <?php
                if(isset($_GET['id'])){
                  echo "<option value='$fetcheddata->orgid'>$fetcheddata->organisation</option>";
                }
                ?>
                <option value="">---Select Org---</option>
                <?php
                $sqs = mysqli_query($con,"SELECT * from prj_organisation where status='1'") or die(mysqli_error($con));
                while($rsm = mysqli_fetch_array($sqs))
                {
                  $idds = $rsm['id'];
                  $organisation = $rsm['organisation'];
                  ?>
                  <option value="<?php echo $idds; ?>"><?php echo $organisation; ?></option>
                  <?php
                }
                ?>
                 </select>
               </div>
              </div>
              <div class="col-lg-4">
               <div class="form-group">
                <label for="org">Bank :</label>
                <select name="bnk" id="bnk"  class="form-control">
                  <?php 
                    if(isset($_GET['id'])){ // 
                      echo "<option value='$fetcheddata->bnk'>$fetcheddata->bnkname</option>";
                      $deptmntqry=mysqli_query($con,"SELECT * FROM `fin_bank` WHERE status='1' AND orgname='$fetcheddata->orgid'");
                      $deptcnt=mysqli_num_rows($deptmntqry);
                      if($deptcnt>0)
                      {
                        echo "<option value=''>--Select Bank--</option>";
                        while($data=mysqli_fetch_object($deptmntqry))
                        {
                          echo "<option value='$data->id'>$data->bnkname</option>";
                        }
                      }else{
                        echo "<option>No Records Found</option>";
                      }
                    }else{ ?>
                  <option value="">-- Select Bank --</option><?php } ?>
                </select>
               </div>
              </div>


              <div class="col-lg-4">
               <div class="form-group">
                 <label for="org">Account Number</label>
                 <input type="hidden" name="accnum" id="accnum" placeholder="Account ID Here" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->accnum; } ?>" class="form-control" readonly>
                 <input type="text" name="accnoshow" id="accnoshow" placeholder="Account Number Here" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->acnumber; } ?>" class="form-control" readonly>
               </div>
              </div>
              <div class="col-lg-4">
               <div class="form-group">
                 <label for="org">Limit :</label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>   
                  <input type="text" step="0.01" name="lmt" id="lmt" class="form-control" placeholder="9699.99" value="<?php 
                if(isset($_GET['id'])){ echo $fetcheddata->lmt; } ?>" autocomplete="off" onkeypress="return ssd(this, event);">
                </div>
               </div>  
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="ltr_ctg_nm">Date :</label>
                  <div class="input-group">
                  <input type="text" name="lclmtdt" placeholder="Select Date" id="lclmtdt" class="form-control" value="<?php if(isset($_GET['id'])) { echo $fetcheddata->lclmtdt; } ?>"  autocomplete="off">
                  <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                  </div>
                </div>
              </div>
            </div>
        <div class="col-lg-12"><br>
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
$("#orgid").change(function(){
      var orgid = $("#orgid").val();
      var str="<option value=''>--Select Bank--</option>";  
      if( orgid != ''){
        $.ajax(
        {
          url:"get_lclimit_dtls.php",
          data:{orgid:orgid},
          type:'POST',
          success:function(hulk)
          {
            var sd = $.trim(hulk);
            var str = sd;
            $("#bnk").html(str);
      document.getElementById("accnoshow").value = '';
      document.getElementById("accnum").value = '';
          }
        });
      }else{
        $("#bnk").html(str);
        document.getElementById("accnoshow").value = '';
        document.getElementById("accnum").value = '';
      }
  })
  $("#bnk").change(function(){
      var bnk = $("#bnk").val();
      var orgid=$("#orgid").val();
      if( bnk != '')
      {
        $.ajax(
        {
          url:"get_lclimit_dtls.php",
          data:{bnk:bnk,organid:orgid},
          type:'POST',
          success:function(hulk)
          {
            var sd = $.trim(hulk);
            var str = sd;
            var acc=str.split("*");
            document.getElementById("accnoshow").value = acc[0];
            document.getElementById("accnum").value = acc[1];
          }
        });
      }else{
        document.getElementById("accnoshow").value = '';
        document.getElementById("accnum").value = '';
      }      
  }) 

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

$(function(){
$("#orgid").chosen();
$("#").chosen();
});

function isNumberKey(evt){
    var charCode = (evt.which) ? evt.which : evt.keyCode
    return !(charCode > 31 && (charCode < 48 || charCode > 57));
}
</script>


<!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>
<!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
    </body>
</html>