<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php $todaydate = date("Y-m-d"); ?>

<!-- 
::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcasgnview.php <self page name>
# About Page: This page is used for LC Assign listing addition page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-10-01 <page creation date>
# Modification By:  <who recently modified this page>
# Modification Date:  <page modification date>
# Linked Page(s): lcasgnlist.php   <pages name that link with this page>
# Database Tables: fin_lcasgn, fin_lcasgn_dtls, prj_supplier, prj_organisation, fin_bank, mstr_emp  <tables name that link with this page>
-->
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>LC ENTRY : Suryam Group</title>        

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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
        <!-- DATETIMEPICKER CDNs -->
          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
       
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
        <!--Choosen typing select style-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">


  <script>
$(function(){
        $('#issudt,#lstshipmntdt,#exprdt,#spfydt').datetimepicker({format:'YYYY-MM-DD'});
    });
</script>

    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
         <?php require_once('../header.php'); // include Header Portion ?>          
         <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>

<script type="text/javascript">
$(document).ready(function(){
    $("#submit").click(function()
    { 
      var apsts = $("#apsts").val();
      var spfydt = $("#spfydt").val();

      if( apsts =='')
      {
        $('#apsts').css("border","2px solid #ec1313");
        alert("Select Status Please");
        $('#apsts').focus();
        return false;
      }else if( spfydt =='')
      {
        $('#spfydt').css("border","2px solid #ec1313");
        alert("Select Specify Date");
        $('#spfydt').focus();
        return false;
      }
  })


});
</script>
            <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header">View Details</h4>
          </div><!-- 
                    <?php //if(isset($msg)) { echo $msg; } ?> -->
        </div>
                <!-- /.row -->
                <div class="row">
                  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                  <?php if(isset($errmsg)) { echo "<h5><i style=color:red;><b>".$errmsg."</b></i></h5>"; } ?>
                    <span style="float:right;">
                    <?php if(isset($msg) || isset($errmsg)){ ?>
                       <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                     <?php }else{ ?>
                      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                    <?php } ?>
                   </span>
         <?php 
          if(  isset($_GET['id']) ){ ?>
          <?php
          $id=$_GET["id"];
          $query = mysqli_query($con,"SELECT x.*,c.`lcnum`, z.`bnkname`, z.`accnum`, y.`organisation`, a.`supplier_name`,b.`fullname` FROM `fin_lcasgn` x,`prj_organisation` y,`fin_bank` z,`prj_supplier` a,`mstr_emp` b,`fin_lce` c WHERE x.`orgid`=y.`id` AND x.`bnkid`=z.`id` AND x.`splrid`=a.`id` AND x.`created_by`=b.`id` AND x.`status`='1' AND x.`id`='$id' and x.`lcnumid`=c.`id` ORDER BY x.`id` DESC");
          $fetcheddata = mysqli_fetch_object($query); ?>
<div class="col-lg-12">
   <legend><h5><font size="3"><b>Basic Info:-</b></font></h5></legend>
    <div class="panel-body">
      <div class="table-responsive">
              <h5><font size="3"><b><?php echo $fetcheddata->organisation; ?></b></font></h5><br><br>
                  <label>Bank Name :</label>
                  <?php echo $fetcheddata->bnkname; ?>
                
              <br>
                  <label>Account Number :</label>
                  <?php echo $fetcheddata->accnum; ?>
                <br>
                  <label>LC Number :</label>
                  <?php echo $fetcheddata->lcnum; ?>
                <br>
                  <label>LC Amount :</label>
                  &#8377;<?php echo " ".$fetcheddata->lcamnt; ?>
                <br>
                  <label>LC Date :</label>
                  <?php echo $fetcheddata->lcisuedt; ?>
                <br>
                  <label>Supplier :</label>
                  <?php echo $fetcheddata->supplier_name; ?>
                <br>
                  <label>Created By:</label>
                  <?php echo $fetcheddata->fullname; ?>
                <br>
                  <label>Entered On:</label>
                  <?php echo $fetcheddata->created_on; ?>
    </div>
    <div class="col-lg-12">


  <legend><h5><b>Invoice Details: </b></h5></legend>
  <table class="table table-bordered">
  <thead>
        <tr>
          <th>Sl No.:</th>
          <th>Invoice Number:</th>
          <th>Date:</th>
          <th>Invoice Amount:</th>
        </tr>
  </thead>
  <tbody>
  <?php 
$ttlpramnt=0;
$sqlquery=mysqli_query($con,"SELECT * FROM `fin_lcasgn_dtls` WHERE lcasgnid='$id' order by `id` desc");
$cntdt=mysqli_num_rows($sqlquery); 
if($cntdt>0){
  $sl=1; 
while($data=mysqli_fetch_object($sqlquery)){ ?>
    <tr>
      <td><?php echo $sl; $sl++; ?></td>
      <td><?php echo $data->invcno; ?></td>
      <td><?php echo $data->invcdt; ?></td>
      <td><?php echo $data->invcamnt; ?></td>
    </tr>
<?php  } }else{ ?>
<tr>
  <td colspan='4'>No Records Found </td>
</tr>
<?php } ?>
  </tbody>
  </table>

    </div>
  </div>
  <!-- /.table-responsive -->
</div>
         <?php }
          if(  isset($_GET['orgid']) && isset($_GET['accid']) ){ ?>
          <?php
          $orgid=$_GET["orgid"];
          $accid=$_GET["accid"]; ?>
<div class="col-lg-12">
   <legend><h5><font size="3"><b>Basic Info:-</b></font></h5></legend>
    <div class="panel-body">
      <div class="table-responsive">
          <?php 
              $sqs = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status='1' AND id='$orgid'") or die(mysqli_error($con));
              $rsm = mysqli_fetch_array($sqs);
              $idds = $rsm['id'];
              $organisation = $rsm['organisation']; ?>
              <h5><font size="3"><b><?php echo $organisation; ?></b></font></h5>
              <?php
              $deptmntqry=mysqli_query($con,"SELECT * FROM `fin_bank` WHERE status='1' AND orgname='$orgid' and id='$accid'");
              $data=mysqli_fetch_object($deptmntqry) ?>
              <div class="col-lg-12">
                <div class="form-group">
                  <label>Bank Name :</label>
                  <?php echo $data->bnkname; ?>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="form-group">
                  <label>Account Number :</label>
                  <?php echo $data->accnum; ?>
                </div>
              </div>
    </div>
<legend><h5><b>Previous Details: </b></h5></legend>
  <table class="table table-bordered">
  <thead>
        <tr>
          <th>Sl No.:</th>
          <th>Date:</th>
          <th>Limit</th>
        </tr>
  </thead>
  <tbody>
  <?php 
$ttlpramnt=0;
$sqlquery=mysqli_query($con,"SELECT * FROM `fin_lclimit` WHERE orgid='$orgid' and accnum='$accid' order by `id` desc");
$cntdt=mysqli_num_rows($sqlquery); 
if($cntdt>0){
  $sl=1; 
while($data=mysqli_fetch_object($sqlquery)){ ?>
    <tr>
      <td><?php echo $sl; $sl++; ?></td>
      <td><?php echo $data->lclmtdt; ?></td>
      <td><?php echo $data->lmt; ?></td>
    </tr>
<?php  } }else{ ?>
<tr>
  <td colspan='4'>No Records Found </td>
</tr>
<?php } ?>
  </tbody>
  </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                          <?php } ?>
                            <!-- /.panel-body --><!--  -->              
                        </div>
                        <!-- /.panel -->
                    </div>              
         <!-- //Body Ends Here sd-->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper sdf-->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- #################################################### -->
        <script type="text/javascript">
             
        </script>
          <script type="text/javascript">
          $(function(){
            $("#apsts").chosen();
          });
          </script>
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
    </body>
</html>
