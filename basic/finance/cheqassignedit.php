<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['update'])) // Add query
{
  $id=$_GET['chqasgnpoid'];
  $chqisueid=$_GET['chqisueid'];
  $chqreqid=$_GET['chqreqid'];
  $prjct =mysqli_real_escape_string($con , $_POST['prjctid']);
  $ponum =mysqli_real_escape_string($con , $_POST['ponum_ww']);
  $ttlamnt =mysqli_real_escape_string($con , $_POST['ttlamnt']);
  $datamove=mysqli_query($con,"UPDATE chq_asgn_po SET pono = '$ponum', ttlpramnt='$ttlamnt' WHERE `id` = '$id'");
  $datamove=mysqli_query($con,"UPDATE chq_asgn_polist_dtls SET po_no = '$ponum' ,proj='$prjct',  amount='$ttlamnt' WHERE `chq_asgn_po_id` = '$id' ");
  $datamove=mysqli_query($con,"DELETE FROM chq_asgn_po_apnd WHERE `chq_asgn_po_id` = '$id'");
    $entity = count($_POST['bmsid']);
    
  if($datamove){
      for($i = 0; $i < $entity; $i++)
      {
        $prno1=mysqli_real_escape_string($con, $_POST['prno'][$i]);
        $subpr1=mysqli_real_escape_string($con, $_POST['subprnoid'][$i]);
        $bms1=mysqli_real_escape_string($con, $_POST['bmsid'][$i]);
        $pramnt1=mysqli_real_escape_string($con, $_POST['pramnt'][$i]);
        $amnt1=mysqli_real_escape_string($con, $_POST['amnt'][$i]);
        $dataappend=mysqli_query($con,"INSERT into chq_asgn_po_apnd(chq_asgn_po_id ,pr_no ,sub_pr ,bms, pr_amount,enter_amount) VALUES ('$id','$prno1','$subpr1','$bms1','$pramnt1','$amnt1')");
      }
  }
 $datamove=mysqli_query($con,"UPDATE chqissueentry SET assign_status = '0' WHERE `id` = '$chqisueid'");
 $datamove=mysqli_query($con,"UPDATE chq_asgn_po SET assign_status = '0' WHERE `id` = '$id'");
?>  <script type="text/javascript">
          setTimeout(function(){location.href="cheqassignlist.php"} , 100);
</script> 
<?php } 







/*
if(isset($_POST['finaladd'])) // Add query
{
  $id=$_GET['id']; // chq_isue_id
  $chqid =mysqli_real_escape_string($con , $_POST['chqid']);  //chq_req_id  
  $entrydate=date('Y-m-d');
  $createdby =$_SESSION['ERP_SESS_ID'];
  $current_date = date("Y-m-d H:i:s");     // ponum  ttlamnt     chqid
  //echo "bnm";
  $entity = count($_POST['ponmlist']);
  // echo "$ponmlist";
        $totalsum=0;
        for($i = 0; $i < $entity; $i++)
        {
           $ponmlist1=mysqli_real_escape_string($con, $_POST['ponmlist'][$i]);   ///   $po_no
           $chqasgnidlist1=mysqli_real_escape_string($con , $_POST['chqasgnidlist'][$i]);    //chq_asgn_po_id
           $dattlist1=mysqli_real_escape_string($con , $_POST['dattlist'][$i]);    //date
           $prjlist1=mysqli_real_escape_string($con , $_POST['prjlistid'][$i]); // proj    prjlist
           $amntlist1=mysqli_real_escape_string($con , $_POST['amntlist'][$i]);
           $apnddatamove=mysqli_query($con,"INSERT into chq_asgn_polist_dtls(chq_asgn_po_id,chq_isue_id,chq_req_id,po_no,entrydate,proj,amount) VALUES('$chqasgnidlist1','$id','$chqid','$ponmlist1','$dattlist1','$prjlist1','$amntlist1')");
           //echo "<br>INSERT into chq_asgn_polist_dtls(chq_asgn_po_id,chq_isue_id,chq_req_id,po_no,entrydate,proj,amount) VALUES('$chqasgnidlist1','$id','$chqid','$ponmlist1','$dattlist1','$prjlist1','$amntlist1')<br>";
        }
         $datamove=mysqli_query($con,"UPDATE chqissueentry SET assign_status = '1' WHERE `id` = '$id'");
         //echo "UPDATE chqissueentry SET assign_status = '1' WHERE `id` = '$id' ";
         header('Location: cheqassignlist.php');

}
*/
?>
<?php

/*
if(isset($_POST['finalcancel'])) // Add query
{
  $id=$_GET['id']; // chq_isue_id
  $chqid =mysqli_real_escape_string($con , $_POST['chqid']);  //chq_req_id 
  $entrydate=date('Y-m-d');
  $createdby =$_SESSION['ERP_SESS_ID'];
  $current_date = date("Y-m-d H:i:s");     // ponum  ttlamnt     chqid
  //echo "bnm";

  $entity = count($_POST['ponmlist']);
  // echo "$ponmlist";
  $totalsum=0;
  for($i = 0; $i < $entity; $i++)
  {
    $chqasgnidlist1=mysqli_real_escape_string($con , $_POST['chqasgnidlist'][$i]);     
     $apnddatamove=mysqli_query($con,"DELETE FROM chq_asgn_po WHERE chq_isue_id='$id' AND chq_rq_id='$chqid' AND  id='$chqasgnidlist1' ");
     $apnddatamove=mysqli_query($con,"DELETE FROM chq_asgn_po_apnd WHERE chq_asgn_po_id = '$chqasgnidlist1' ");
  }
}
*/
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
<script>
// Form Validation
$(document).ready(function(){

  $("#update").click(function(){ 
      var ponum= $("#ponum").val();     // chqamnt   ttlamnt  
      var ponum = parseFloat(ponum);  
      var chqamnt= $("#chqamnt").val(); 
      var chqamnt = parseFloat(chqamnt); 
      var ttlamnt= $("#ttlamnt").val();
      var ttlamnt = parseFloat(ttlamnt); 

      var prvsrdamnt= $("#prvsrdamnt").val();
      var prvsrdamnt = parseFloat(prvsrdamnt); 
      var newamnt= +prvsrdamnt + +ttlamnt;
      var previewamnt=chqamnt-prvsrdamnt;

    if(ponum ==''){
      $('#ponum').css("border","2px solid #ec1313");
      alert("Select PO Number");
      $('#ponum').focus();
      return false;
    }else if( newamnt > chqamnt){
      $('#chqamnt,#ttlamnt').css("border","2px solid #ec1313");
      alert("Total amount less than or equal to "+previewamnt);
      $('#chqamnt,#ttlamnt').focus();
      return false;
    }else if( ttlamnt > chqamnt){
      $('#chqamnt,#ttlamnt').css("border","2px solid #ec1313");
      alert("Total amount cannot be greater than Cheque Amount"+ttlamnt+" > "+chqamnt);
      $('#chqamnt,#ttlamnt').focus();
      return false;
    }else{
      return true;
    }
  });
});
</script>

<script>
  $(document).ready(function () {
    $('#recvdby').selectize({
      sortField: 'text'
    });    

    $("#ponum").change(function(){
      var ponum = $("#ponum").val();
      var chqid = $("#chqid").val();
      
      if( ponum != ''){
          $.ajax(
          {
            url:"cheqprjdetails.php",
            data:{ponum:ponum,chqid:chqid},
            type:'POST',
            success:function(hulk) 
            {
              var sd = $.trim(hulk);
              var tndrinfo = sd.split("*");
              $("#prjctid").val(tndrinfo[0]);
              $("#prjct").val(tndrinfo[1]);
              $("#prjlist").val(tndrinfo[1]);
              $("#prjlist").val(tndrinfo[1]);
            }
          });
      }
    });

  });
</script>





<script>
function getcname()
{
  var ponum = $("#ponum_ww").val();
  if(ponum != '') 
  {
    $('#orderdtls').load('cheqassignentryapndpart.php?id='+ponum).fadeIn('fast');
  }else
  {
    $('#orderdtls').load('cheqassignentryapndpart.php?id='+ponum).fadeOut('fast');
  }
}
</script>
  <!-- JS CHECK on submit starts ###### -->
  <!-- JS CHECK on submit ends ##### -->
  </head>
  <body>
    <div id="wrapper">
    <!-- Navigation -->
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
    <?php require_once('../header.php');   // include Header Portion ?>
    <?php require_once('../menu.php');   // include Menu Portion ?>
    </nav>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
          <h4 class="page-header">View Details</h4>
          </div>
        </div>
      <?php  
      $id=$_GET['chqisueid'];
      $query = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bnkname`,a.`dept_name`, b.`fullname` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b   WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`id`='$id' and x.`created_by`=b.`id`");
        $fetch = mysqli_fetch_object($query);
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
              <div class="table-responsive">
              </div>
<?php
  $qry = mysqli_query($con,"SELECT * FROM `chq_rqentry` WHERE chquniqnm='$fetch->chquniqnm'");
  $fth = mysqli_fetch_object($qry);
  $chqid=$fth->id; //cheque   request id
?>
                    <div>
                      <div class="col-lg-12">
                        <form name="form" method="POST" class="forms-sample">
                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="ltr_ctg_nm">Cheque Number :</label>
                            <input type="text" class="form-control" placeholder="Enter Cheque Number" name="chqnumber" id="chqnumber" value="<?php if(isset($_GET['chqisueid'])) { echo $fetch->chqno; } if(isset($_GET['id'])) { echo $fetch->chqno; } ?>" readonly>
                            <input type="hidden" name="chqid" id="chqid" value="<?php  echo $chqid; ?>">
                          </div>
                        </div>

                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="ltr_ctg_nm">Amount :</label>
                            <input type="text" class="form-control" placeholder="Enter Amount" name="chqamnt" id="chqamnt" value="<?php if(isset($_GET['chqisueid'])) { echo $fetch->amount; } if(isset($_GET['id'])) { echo $fetch->amount; } ?>" readonly>
                          </div>
                        </div>

                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="ltr_ctg_nm">Supplier :</label>
                        <?php             
                          $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                          $res = mysqli_query($con, $sql);
                          $fthsplr = mysqli_fetch_object($res);
                           $partynmshow=$fthsplr->supplier_name;
                        ?>
                            <input type="text" name="partyshow" id="partyshow" placeholder="Party Name Here" value="<?php if(isset($_GET['chqisueid']) ){ echo $partynmshow; } if(isset($_GET['id']) ){ echo $partynmshow; } ?>"  class="form-control" readonly>
                          </div>
                        </div>



<?php

  $chqasgnpoid=$_GET['chqasgnpoid'];
  $chqisueid=$_GET['chqisueid'];
  $chqreqid=$_GET['chqreqid'];
  $qry = mysqli_query($con,"SELECT * FROM `chq_asgn_po` WHERE id='$chqasgnpoid'");
  $fth = mysqli_fetch_object($qry);
  $ponumber=$fth->pono;
  
?>

<input type="hidden" name="chqasgnpoid" id="chqasgnpoid" value="<?php echo $chqasgnpoid; ?>">
<input type="hidden" name="chqisueid" id="chqisueid" value="<?php echo $chqisueid; ?>">
<input type="hidden" name="chqreqid" id="chqreqid" value="<?php echo $chqreqid; ?>">

                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="ltr_ctg_nm">PO Number.:</label>
                            <!-- <select class="form-control" id="ponum_ww" name="ponum_ww" onchange="getcname()">
                             <?php// echo "<option value='".$ponumber."'>".$ponumber."123"."</option>"; ?>
                            </select> -->
                            <select class="form-control" id="ponum_ww" name="ponum_ww" onchange="getcname()">
                                <?php  //pono
                                echo "<option value='".$ponumber."'>".$ponumber."</option>";
                                $reqno=$fetch->chquniqnm;
                                $deptmntqry=mysqli_query($con,"SELECT * FROM `chq_rqentry` where `status`='1' AND `chquniqnm`='$reqno'");
                                $deptcnt=mysqli_num_rows($deptmntqry);
                                if($deptcnt>0)
                                {
                                  $data=mysqli_fetch_object($deptmntqry);
                                  $data->id;
                                  $polistqry=mysqli_query($con,"SELECT * FROM `chq_rqentry_apnd` where  `chq_rqentryid`='$data->id'");
                                  $polistcnt=mysqli_num_rows($polistqry);
                                  if($polistcnt>0)
                                  {
                                    echo "<option value=''>--Choose PO Number--</option>";
                                    while($podata=mysqli_fetch_object($polistqry))
                                    {
                                      echo "<option value='".$podata->pono."'>".$podata->pono."</option>";  
                                    }
                                  }
                                }else{
                                  echo "<option value=''>No PO Records Found</option>";
                                } ?>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="ltr_ctg_nm">Project :</label>
<?php
$sql = "SELECT x.* , y.`pname` FROM `chq_rqentry_apnd` x , prj_project y WHERE x.`chq_rqentryid` = '$chqreqid' and x.`project`=y.`id` and x.`pono`='$ponumber' ";
$res = mysqli_query($con, $sql);
$row = mysqli_fetch_object($res);
$projectname=$row->pname;
$projectid=$row->project;
?>

                            <input type="text" class="form-control" placeholder="Project Name Here" value="<?php echo $projectname; ?>" name="prjct" id="prjct" readonly>
                            <input type="hidden" class="form-control" placeholder="Project Id Here" value="<?php echo $projectid; ?>" name="prjctid" id="prjctid" readonly>

                          </div>
                        </div>


                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="ltr_ctg_nm">Total Amount Entered before :</label>
                            <?php            
                            $qry=mysqli_query($con,"SELECT ttlpramnt FROM chq_asgn_po WHERE id!='$chqasgnpoid' AND chq_isue_id='$id' AND chq_rq_id='$chqid'");
                            $cntrcd=mysqli_num_rows($qry);
                            $ttlinsrtdamnt=0;
                            if($cntrcd>0){
                              while($dataqry=mysqli_fetch_object($qry)){
                                $ttlpramnt=$dataqry->ttlpramnt;
                                $ttlinsrtdamnt=$ttlinsrtdamnt+$ttlpramnt;
                              }                  
                            }else{
                              $ttlinsrtdamnt=0;
                            } ?>
                            <input type="text" class="form-control" value="<?php echo $ttlinsrtdamnt; ?>" name="prvsrdamnt" id="prvsrdamnt" readonly>
                          </div>
                        </div>
<!-- tabe start here -->
<div id="orderdtls">
</div>
                          <div class="col-lg-4">
                              <div class="form-group">
                                <input type="submit" name="update" id="update" value="UPDATE PO"; class="btn btn-success" style="margin-top:20px">
                              </div>
                          </div>

                        </form>
                      </div>
                  </div>
<!-- Received BY Ends  here -->
          </div>
        <!-- /.panel -->
        </div>
      <!--// Body Ends Here -->
      </div>
    <!-- /.row -->
    </div>

<script type="text/javascript">
$(document).ready(function () {
    loadmypage();
  });
function loadmypage()
{
  var ponum = $("#ponum_ww").val();  
  var chqasgnpoid = $("#chqasgnpoid").val();
  var chqisueid = $("#chqisueid").val();
  var chqreqid = $("#chqreqid").val();

  if(ponum != '')
  {
    //alert("ponum"+ponum);  //chqamnt
    $('#orderdtls').load('cheqassignentryapndpart.php?ponum='+ponum+'&chqasgnpoid='+chqasgnpoid+'&chqisueid='+chqisueid+'&chqreqid='+chqreqid).fadeIn('fast');
  }    
  else
  {
    //$('#orderdtls').load('projectpodata.php?edit_suplr_pty='+party+'&edit_id='+idpass).fadeOut('fast');
  }
} //  +'&odrno='+odrno+'&coltn='+coltn
</script>

  <!-- /#page-wrapper -->
  <?php require_once('../footer.php'); ?>
  </div>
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