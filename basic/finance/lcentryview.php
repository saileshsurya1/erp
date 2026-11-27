<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php $todaydate = date("Y-m-d"); ?>

<!-- 
::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcentryview.php <self page name>
# About Page: This page is used for viewing LC Entry.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-09-08 <page creation date>
# Modification By:  <who recently modified this page>
# Modification Date:  <page modification date>
# Linked Page(s): lcentrylist.php, get_lcr_dtls.php  <pages name that link with this page>
# Database Tables: mstr_emp , fin_lce ,fin_lce_aprv ,fin_lce_aprv, fin_lce ,fin_lcr ,prj_organisation, fin_bank,mstr_emp <tables name that link with this page>
-->
<?php
if(isset($_POST['submit'])) // Add query      
{  
  $id = $_GET['id'];
  $dolrpyrqid= $id;
  $modify_by=$_SESSION['ERP_SESS_ID'];
  $dt = date("Y-m-d H:i:s");
  $spfydt = date('Y-m-d',strtotime($_POST['spfydt']));
  $msge= mysqli_real_escape_string($con, $_POST['msg']); 
  $apsts= mysqli_real_escape_string($con, $_POST['apsts']);
 
  if($apsts=='complete')
  { 
    $status='1';    
    $msg="LC Entry Completed Successfully ...";
  }
  if($apsts=='expire')
  {
    $status='2';
    $msg="LC Entry Expired Successfully ...";
  }
  if($apsts=='cancel')
  { 
    $status='3';
    $msg="LC Entry Cancelled Successfully ...";
  }
  $insertsql=mysqli_query($con,"INSERT INTO fin_lce_aprv (lce_id,aprvr_stg,aprvr_id,dt,msg,updated_on) VALUES ('$id','$status','$modify_by','$spfydt','$msge','$dt')");
  $updatesql=mysqli_query($con,"UPDATE fin_lce SET aprv_status='$status' WHERE id='$id'");
}

if(isset($_POST['amend'])) // Add query      
{
  $id = $_GET['id'];
  $dolrpyrqid= $id;
  $modify_by=$_SESSION['ERP_SESS_ID'];
  $dt = date("Y-m-d H:i:s");
  $issudt = date('Y-m-d',strtotime($_POST['issudt']));
  $lstshipmntdt = date('Y-m-d',strtotime($_POST['lstshipmntdt']));
  $exprdt = date('Y-m-d',strtotime($_POST['exprdt']));
  $msge= mysqli_real_escape_string($con, $_POST['msg']);  
  $status= mysqli_real_escape_string($con, $_POST['status']);


 if($todaydate<$exprdt){
  $insertsql=mysqli_query($con,"INSERT INTO fin_lce_aprv (lce_id,aprvr_stg,aprvr_id,dt,msg,updated_on) VALUES ('$id','4','$modify_by','$todaydate','$msge','$dt')");
  $updatesql=mysqli_query($con,"UPDATE fin_lce SET issudt = '$issudt' ,lstshipmntdt = '$lstshipmntdt' ,exprdt = '$exprdt'  WHERE id='$id'");
  if($status!='1'){
    $updatesql=mysqli_query($con,"UPDATE fin_lce SET aprv_status='0',issudt = '$issudt' ,lstshipmntdt = '$lstshipmntdt' ,exprdt = '$exprdt'  WHERE id='$id'");
  }  
  $msg="LC Entry Amendment done Successfully ...";
 }else{ 
  $errmsg="Kindly check Expire Date .\n Expire Date must be ahead of Today's Date for amendment...";
  }
}
?>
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

  $("#amend").click(function()
  { 
    var issudt = $("#issudt").val();
    var spfydt = $("#spfydt").val();
    var exprdt = $("#exprdt").val();
    if( issudt =='')
    {
      $('#issudt').css("border","2px solid #ec1313");
      alert("Select Issueing Date");
      $('#issudt').focus();
      return false;
    }else if( lstshipmntdt =='')
    {
      $('#lstshipmntdt').css("border","2px solid #ec1313");
      alert("Select Last Shipment Date");
      $('#lstshipmntdt').focus();
      return false;
    }else if( exprdt =='')
    {
      $('#exprdt').css("border","2px solid #ec1313");
      alert("Select Expire Date");
      $('#exprdt').focus();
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
            <?php    
            $id=$_GET['id'];
            // echo "$id";
          $query = mysqli_query($con,"SELECT x.*, b.`bnkname`,b.`accnum`,y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` FROM `fin_lce` x,`fin_lcr` a,`prj_supplier` z,`prj_organisation` y,`fin_bank` b,`mstr_emp` c  WHERE x.`lcrreqnum`=a.`id`and x.`id`='$id' and  x.`partyid`=z.`id` and x.`orgid`=y.`id` and x.`accnoid`=b.`id` and x.`created_by`= c.`id` and x.`status`='1' ORDER BY x.`id` DESC ");
          $fetch = mysqli_fetch_object($query); ?>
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
          <div class="col-lg-12">
             <legend><h5><font size="3"><b>Basic Info:-</b></font></h5></legend>
              <div class="panel-body">
                <div class="table-responsive">
                   <div class="col-lg-12">

                        <h5><font size="3"><b><?php echo $fetch->organisation; ?></b></font></h5>
                        <div class="col-lg-6">
                          <div class="form-group">
                            <label>Created By :</label>
                            <?php echo $fetch->fullname; ?>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="form-group">
                            <label>Entry Date :</label>
                            <?php echo $fetch->exprdt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="form-group">
                            <label>LC Number :</label>
                            <?php echo $fetch->lcnum; ?>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="form-group">
                            <label>Request Number :</label>
                            <?php echo $fetch->lcrreqnum; ?>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="form-group">
                          <label>Party :</label>
                          <?php echo $fetch->supplier_name; ?>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="form-group">
                            <label>Issuing Bank :</label>
                            <?php echo $fetch->bnkname; ?>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="form-group">
                            <label>Account Number :</label>
                            <?php echo $fetch->accnum; ?>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="form-group">
                            <label>Amount :</label>
                            <?php echo $fetch->amnt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="form-group">
                            <label>Issuing Date :</label>
                            <?php echo $fetch->issudt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="form-group">
                            <label>Last Shipment Date :</label>
                            <?php echo $fetch->lstshipmntdt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="form-group">
                            <label>Expiry Date :</label>
                            <?php echo $fetch->exprdt; ?>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="form-group">
                            <label>Credit Days :</label>
                            <?php echo $fetch->cday; ?>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="form-group">
                            <label>Status :</label>
                            <?php $aprvstatus=$fetch->aprv_status;
                              if($fetch->aprv_status=='0'){ echo "<span style='color:brown'><b>Raised</b></span>"; }
                              if($fetch->aprv_status=='1'){ echo "<span style='color:blue'><b>Completed</b></span>"; }
                              if($fetch->aprv_status=='2'){ echo "<span style='color:aqua'><b>Expire</b></span>"; }
                              if($fetch->aprv_status=='3'){ echo "<span style='color:green'><b>Cancel</b></span>"; }
                            
                            ?>
                          </div>
                        </div>
                  </div>
</div>

<legend><h5><b>Approval Details: </b></h5></legend>
  <table class="table table-bordered">
  <thead>
        <tr>
          <th>Date:</th>
          <th>Action</th>
          <th>Actions By</th>
          <th>Actions On</th>
          <th>Message</th>
        </tr>
  </thead>
  <tbody>
  <?php 
$ttlpramnt=0;
$sqlquery=mysqli_query($con,"SELECT x.*,y.`fullname` FROM `fin_lce_aprv` x,`mstr_emp` y WHERE x.`aprvr_id`=y.`id` and x.`lce_id`='$id' order by x.`id` desc");
$cntdt=mysqli_num_rows($sqlquery); 
if($cntdt>0){
while($data=mysqli_fetch_object($sqlquery)){ ?>
    <tr>
      <td><?php  echo $data->updated_on; ?></td>
      <td><?php
        if($data->aprvr_stg=='0'){ echo "<span style='color:brown'><b>Raised</b></span>"; }
        if($data->aprvr_stg=='1'){ echo "<span style='color:blue'><b>Completed</b></span>"; }
        if($data->aprvr_stg=='2'){ echo "<span style='color:aqua'><b>Expired</b></span>"; }
        if($data->aprvr_stg=='3'){ echo "<span style='color:green'><b>Cancelled</b></span>"; }
        if($data->aprvr_stg=='4'){ echo "<span style='color:green'><b>Amendment</b></span>"; }
      
      ?></td>
      <td><?php  echo $data->fullname; ?></td>
      <td><?php  echo $data->dt; ?></td>
      <td><?php  echo $data->msg; ?></td>
    </tr>
<?php  } }else{ ?>
<tr>
  <td colspan='4'>No Records Found</td>
</tr>
<?php } ?>
            </tbody>
      </table>


<?php if($fetch->aprv_status!='3' && isset($_GET['amend']) ){ ?>
<form name="Amendform" method="POST" class="forms-sample">
<legend><h5><b>Amendment LC Entry :</b></h5></legend>
<div class="col-lg-12">
    <div class="col-lg-6">
      <div class="form-group">
        <label for="ltr_ctg_nm">Issuing Date :</label>
        <div class="input-group">
        <input type="text" name="issudt" placeholder="Select Issuing Date" id="issudt" class="form-control" value="<?php if(isset($_GET['id'])) { if($fetch->issudt!="0000-00-00"){ echo $fetch->issudt; }else{ echo ""; } } ?>" autocomplete="off">
        <span class="input-group-addon"><i class="fa fa-calendar" ></i></span>
        </div>
      </div>
    </div>
    <!-- 3rd repeat here -->

    <div class="col-lg-6">
      <div class="form-group">
        <label for="ltr_ctg_nm">Last Shipment Date :</label>
        <div class="input-group">
        <input type="text" class="form-control" name="lstshipmntdt"  placeholder="Select Valid From Date" id="lstshipmntdt" value="<?php if(isset($_GET['id'])) { if($fetch->lstshipmntdt!="0000-00-00"){ echo $fetch->lstshipmntdt; }else{ echo ""; } } ?>" autocomplete="off">
        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
        </div>
      </div>
    </div>
    <div class="col-lg-6" id="vldupto">
      <div class="form-group">
        <label for="ltr_ctg_nm">Expiry Date :</label>
        <div class="input-group">
        <input type="text" name="exprdt" id="exprdt"  class="form-control" placeholder="Select Valid Upto Date" value="<?php // if(isset($_GET['id'])) { if($fetch->exprdt!="0000-00-00"){ echo $fetch->exprdt; }else{ echo ""; } } ?>" autocomplete="off">
        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>

        </div>

      </div>
    </div>
    <div class="col-lg-4">
      <div class="form-group">
        <label for="ltr_ctg_nm">Remarks :</label>
        <textarea name="msg" id="msg" class="form-control"  rows="1" cols="40"  placeholder="Remarks/Reason Here" style="resize:none" required></textarea>
        <input type="hidden" name="status" id="status"  class="form-control" placeholder="status here..." value="<?php echo $aprvstatus;  ?>" autocomplete="off">
      </div>
  </div>
  <div class="col-lg-2">
    <div class="form-group">
      <input type="submit" name="amend" id="amend" value="AMEND" class="btn btn-primary" style="margin-top:20px">
    </div>
  </div>
</div>
</form>
<?php } ?>

<?php if($fetch->aprv_status=='0' && isset($_GET['approve'])){ ?>
<form name="form" method="POST" class="forms-sample">
<legend><h5><b>Update Cheque Assign Status:</b></h5></legend>
  <div class="col-lg-12">
    <fieldset>
      <div class="col-lg-6">
        <div class="form-group">
        <label for="ltr_ctg_nm">Update Status :</label>
        <select class="form-control" name="apsts" id="apsts">
          <option value="">---SELECT STATUS---</option>
          <option value="complete">Complete</option>
          <option value="expire">Expire</option>
          <option value="cancel">Cancel</option>
        </select>
        </div>
      </div>      
      <div class="col-lg-6" id="vldupto">
        <div class="form-group">
          <label for="ltr_ctg_nm">Specify Date ( Initially Today's Date ) :</label>
          <div class="input-group">
          <input type="text" name="spfydt" id="spfydt"  class="form-control" placeholder="Select Valid Upto Date" value="<?php// echo $todaydate;  ?>" autocomplete="off">
          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="form-group">
          <label for="ltr_ctg_nm">Add Message :</label>
          <textarea name="msg" id="msg" class="form-control"  rows="1" cols="40"  placeholder="Reason / Description Here" style="resize:none" required></textarea>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="form-group">
          <input type="submit" name="submit" id="submit" value="APPR0VE" class="btn btn-primary" style="margin-top:20px">
        </div>
      </div>
    </fieldset>
  </div>
</form>
<?php } ?>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body --><!--  -->
              
                        </div>
                        <!-- /.panel -->
                    </div>              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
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
