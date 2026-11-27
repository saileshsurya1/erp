<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php   
if(isset($_POST['finaladd'])) // Add query
{
  $id=$_GET['id']; // chq_isue_id
  $entrydate=date('Y-m-d');
  $createdby =$_SESSION['ERP_SESS_ID'];
  $current_date = date("Y-m-d H:i:s");     // ponum  ttlamnt     chqid
  //echo "bnm";
  $entity = count($_POST['dattlist']);
// echo "$ponmlist";
  $totalsum=0;   //grndttlamnt


$grndttlamnt=mysqli_real_escape_string($con, $_POST['grndttlamnt']);

  for($i = 0; $i < $entity; $i++)
  {
    //echo $i;
     $asnpoid1=mysqli_real_escape_string($con, $_POST['asnpoid'][$i]);   ///   $po_no
     $isueid1=mysqli_real_escape_string($con, $_POST['isueid'][$i]);
     $reqid1=mysqli_real_escape_string($con, $_POST['reqid'][$i]);

/*echo "DELETE FROM chq_asgn_po where id<>'$asnpoid1' and chq_isue_id <> '$isueid1' and chq_rq_id <>'$reqid1'<br>";
echo "DELETE FROM chq_asgn_polist_dtls where chq_asgn_po_id<>'$asnpoid1' and chq_isue_id <> '$isueid1' and chq_req_id <>'$reqid1' <br>";
echo "DELETE FROM chq_asgn_po_apnd where chq_asgn_po_id<>'$asnpoid1'<br>";*/

     $apnddatamove=mysqli_query($con,"DELETE FROM chq_asgn_po where id<>'$asnpoid1' and chq_isue_id <> '$isueid1' and chq_rq_id <>'$reqid1' ");
     $apnddatamove=mysqli_query($con,"DELETE FROM chq_asgn_polist_dtls where chq_asgn_po_id<>'$asnpoid1' and chq_isue_id <> '$isueid1' and chq_req_id <>'$reqid1' ");
     $apnddatamove=mysqli_query($con,"DELETE FROM chq_asgn_po_apnd where chq_asgn_po_id<>'$asnpoid1'");
     //chq_asgn_polist_dtls  chq_asgn_po_apnd

   /* $datamove=mysqli_query($con,"UPDATE chq_asgn_po SET assign_status = '0' WHERE `id` = '$id' ");
    $datamove=mysqli_query($con,"UPDATE chqissueentry SET assign_status = '0' WHERE `id` = '$id' ");*/
  }
  //$datamove=mysqli_query($con,"UPDATE chqissueentry SET assign_status = '1' WHERE `id` = '$id' ");
  header('Location: cheqassignlist.php');
}
?>


<?php
if(isset($_POST['finalcancel'])) // Add query
{
  $id=$_GET['id']; // chq_isue_id
  $entrydate=date('Y-m-d');
  $createdby =$_SESSION['ERP_SESS_ID'];
  $current_date = date("Y-m-d H:i:s");     // ponum  ttlamnt     chqid
  $entity = count($_POST['asnpoid']);
  $totalsum=0;
  for($i = 0; $i < $entity; $i++)
  {
     $asnpoid1=mysqli_real_escape_string($con, $_POST['asnpoid'][$i]);
     $isueid1=mysqli_real_escape_string($con, $_POST['isueid'][$i]);
     $reqid1=mysqli_real_escape_string($con, $_POST['reqid'][$i]);

     $apnddatamove=mysqli_query($con,"DELETE FROM chq_asgn_po where id='$asnpoid1' and chq_isue_id = '$isueid1' and chq_rq_id ='$reqid1' ");
     $apnddatamove=mysqli_query($con,"DELETE FROM chq_asgn_polist_dtls where chq_asgn_po_id='$asnpoid1' and chq_isue_id = '$isueid1' and chq_req_id ='$reqid1' ");
     $apnddatamove=mysqli_query($con,"DELETE FROM chq_asgn_po_apnd where chq_asgn_po_id='$asnpoid1'"); //chq_asgn_polist_dtls  chq_asgn_po_apnd
  }
   $datamove=mysqli_query($con,"UPDATE chqissueentry SET assign_status = '0' WHERE `id` = '$id' ");
   header('Location: cheqassignlist.php');
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cheque Entry View: Suryam Group</title>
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
    <!-- Used For Auto Typing Search -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
    <!-- // Used For Auto Typing Search-->

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    <script>
    $(document).ready(function() { 
    startclock ();
    })
    </script>


  <!-- JS CHECK on submit starts ###### -->
  <!-- JS CHECK on submit ends ##### -->
  </head>
  <body>
    <div id="wrapper">
    <!-- Navigation -->
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
    <?php require_once('../header.php'); // include Header Portion ?>
    <?php require_once('../menu.php'); // include Menu Portion ?>
    </nav>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
          <h4 class="page-header">View Details</h4>
          </div>
        </div>
      <?php    
      $id=$_GET['id'];  //issue_entry_id
      ?>
        <div class="row">
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
        <span style="float:right;">
        <?php if(isset($msg)){ ?>
        <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        <?php }else{ ?>
        <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        <?php } ?>
        </span>    
          <div class="col-lg-12">
          <legend><h5><b>Basic Info:-</b></h5></legend>          
            <div class="panel-body">
<!-- input here -->
<!-- Approval System Start here -->
<!-- Received BY Start here -->
<?php 
$polistqry=mysqli_query($con,"SELECT * FROM `chq_asgn_polist_dtls` where chq_isue_id='$id' ");
// echo "SELECT * FROM `chq_asgn_polist_dtls` where  `status`='1' AND chq_isue_id='$id'";
$polistcnt=mysqli_num_rows($polistqry);
if($polistcnt>0)
{ ?>
<div>
  <form name="formula" method="POST" class="forms-sample">
<!-- ###########    show tables po listing starts here -->
<div class="col-lg-12">
  <div><a href="cheqassignentry.php?addid=<?php echo $id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>ADD More</b></a></div>
<legend><h5><b>PO listing :-</b></h5></legend>
<table id="dlrtblt" class="table table-striped table-hover table-bordered" width="100%">
  <thead>
    <tr>
        <th style="text-align: center;">PO Number</th>
        <th style="text-align: center;">Date</th>
        <th style="text-align: center;">Project</th>
        <th style="text-align: center;">Amount</th>
        <th style="text-align: center;">View</th>
        <th style="text-align: center;">Actions</th>
    </tr>
  </thead>


  <tbody class="input_fields_wrap">
<?php 
$grndamnt=0;
$z=1;
$polistqry=mysqli_query($con,"SELECT * FROM `chq_asgn_polist_dtls` where chq_isue_id='$id' ");
$polistcnt=mysqli_num_rows($polistqry);
if($polistcnt>0)
{ 
  while($podata=mysqli_fetch_object($polistqry))
  {
?>
    <tr id="append">
      <td style="text-align: center;">
        <?php echo $podata->po_no; ?>
      </td>
      <td style="text-align: center;">
        <?php echo $podata->entrydate; ?>
        <input type="text" name="dattlist[]" id="dattlist" class="form-control" placeholder="PR Amount Here" value="<?php echo $podata->entrydate; ?>" autocomplete="off" readonly>
        <input type="text" name="asnpoid[]" id="asnpoid" value="<?php echo $podata->chq_asgn_po_id; ?>">
        <input type="text" name="isueid[]" id="isueid" value="<?php echo $podata->chq_isue_id; ?>">
        <input type="text" name="reqid[]" id="reqid" value="<?php echo $podata->chq_req_id; ?>">
        <input type="text" name="agndtlsid[]" id="agndtlsid" value="<?php echo $podata->id; ?>">
      </td>
      <?php 
      $qry=mysqli_query($con,"SELECT x.*,y.`pname` FROM `chq_asgn_polist_dtls` x , `prj_project` y WHERE  x.`proj`=y.`id` and  x.`id`='$podata->id'");
      $pda=mysqli_fetch_object($qry);
      $prjnm=$pda->pname;
      ?>
      <td style="text-align: center;">
        <?php echo $prjnm; ?>
      </td>
      <td style="text-align: center;">
        <?php $amnt=$podata->amount;
        echo "&#x20B9;  ".$amnt; 
        $grndamnt=$grndamnt+$amnt;?>
        <input type="hidden" name="amntlist[]" id="amntlist" class="form-control calalwd" value="<?php echo $amnt; ?>" placeholder="PR Amount Here" autocomplete="off" readonly>
      </td> 
      <th style="text-align: center;">
        <a href="cheqassignedit.php?chqasgnpoid=<?php echo $podata->chq_asgn_po_id; ?>&chqisueid=<?php echo $podata->chq_isue_id; ?>&chqreqid=<?php echo $podata->chq_req_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Change Details</b></a>
      </th>
      <td style="color: blue;" align="center">
        <?php if($z>1){  ?>
            <button class="btn btn-danger btn-xs" onClick="return confirm('Are You Sure You Want to delete?');" id="remove_field" style="margin-top:3px;"> X </button>
        <?php } ?>
      </td>     
    </tr>
<?php $z++;
} }
?>
  </tbody>
  <tfoot>
    <tr>
      <th style="text-align: center;" colspan="3">Total</th>
      <td>
          <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
              <input type="text" name="grndttlamnt" id="grndttlamnt" class="form-control"  value="<?php echo $grndamnt; ?>" readonly>
          </div>
      </td>
      <td></td> 
    </tr>
  </tfoot>
</table>
                    </div>
                    <div class="col-lg-12">
<div class="col-lg-4">
  <div class="form-group">
    <input type="submit" name="finaladd" id="finaladd" value="Update"; class="btn btn-success" style="margin-top:20px">
    <input type="submit" name="finalcancel" id="finalcancel" value="Clear All"; class="btn btn-danger" style="margin-top:20px">
  </div>
</div>
                    </div>
<!-- ##  show tables po listing ends here -->
                  </div>
<?php } ?>
              </form>
<!-- Received BY Ends  here -->
          </div>
        <!-- /.panel -->
        </div>
      <!--// Body Ends Here -->
      </div>
    <!-- /.row -->
    </div>
  <!-- /#page-wrapper -->
  <?php require_once('../footer.php'); ?>
  </div>


<script type="text/javascript"> 
$("#dlrtblt").on("click","#remove_field", function(e){ //user click on remove text
e.preventDefault();
$(this).closest('tr').remove();
ttlamnt();
});



$("#amnt").keyup(function(){
  ttlamnt();
});


function ttlamnt(){
  //alert(" inside totalpercentage function");
  var getdata= 0;
  $(".calalwd").each(function()
  {
    getdata += +$(this).val();
  });
  $("#grndttlamnt").val(getdata);
}
</script>
  <!-- /#wrapper -->
  <!-- ############################################### -->
  <script type="text/javascript">
  </script>
  <!-- Metis Menu Plugin JavaScript -->
  <script src="../js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript -->
  <script src="../js/startmin.js"></script>
  </body>
</html>