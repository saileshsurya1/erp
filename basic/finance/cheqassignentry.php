<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('../workflownotif.php');  // Workflow Notification ?>

<?php  //asgnid
if(isset($_GET['asgnid'])) // Add query
{
  $asgnid=$_GET['asgnid'];
  $isueid=$_GET['isueid'];
  $apnddatamove=mysqli_query($con,"DELETE FROM chq_asgn_po WHERE id='$asgnid' ");
  $apnddatamove=mysqli_query($con,"DELETE FROM chq_asgn_po_apnd WHERE chq_asgn_po_id = '$asgnid' ");
  $apnddatamove=mysqli_query($con,"DELETE FROM chq_asgn_polist_dtls WHERE chq_asgn_po_id = '$asgnid' ");
  //exit();   
  $datamove=mysqli_query($con,"UPDATE chqissueentry SET assign_status = '0',asgn_entry_id='0' WHERE `id` = '$isueid'");
}
if(isset($_POST['add'])) // Add query
{
  $id=$_GET['id'];                                         // chqisueid
  $chqid =mysqli_real_escape_string($con , $_POST['chqid']);  //chqreqid

  $entrydate=date('Y-m-d');                                                
  $createdby =$_SESSION['ERP_SESS_ID'];
  $current_date = date("Y-m-d H:i:s");     // ponum  ttlamnt     chqid
  $ponum =mysqli_real_escape_string($con , $_POST['ponum']);  //purpose column
  $ttlamnt =mysqli_real_escape_string($con , $_POST['ttlamnt']);
  $prjctid=mysqli_real_escape_string($con , $_POST['prjctid']);

  //echo "INSERT into chq_asgn_po(chq_isue_id ,chq_rq_id ,pono ,ttlpramnt, created_by,created_on,entrydate) VALUES ('$id','$chqid','$ponum','$ttlamnt','$createdby','$current_date','$entrydate')";
  //exit();
  $datamove=mysqli_query($con,"INSERT into chq_asgn_po(chq_isue_id ,chq_rq_id ,pono ,ttlpramnt, created_by,created_on,entrydate) VALUES ('$id','$chqid','$ponum','$ttlamnt','$createdby','$current_date','$entrydate')");
  $last_id = mysqli_insert_id($con);
  $entity = count($_POST['bmsid']);
  if($datamove){
    for($i = 0; $i < $entity; $i++)
    {
      $prno1=mysqli_real_escape_string($con, $_POST['prno'][$i]);
      $subpr1=mysqli_real_escape_string($con, $_POST['subprnoid'][$i]);
      $bms1=mysqli_real_escape_string($con, $_POST['bmsid'][$i]);
      $pramnt1=mysqli_real_escape_string($con, $_POST['pramnt'][$i]);
      $amnt1=mysqli_real_escape_string($con, $_POST['amnt'][$i]);
      $dataappend=mysqli_query($con,"INSERT into chq_asgn_po_apnd(chq_asgn_po_id ,pr_no ,sub_pr ,bms, pr_amount,enter_amount) VALUES ('$last_id','$prno1','$subpr1','$bms1','$pramnt1','$amnt1')");
    }
    $apnddatamove=mysqli_query($con,"INSERT into chq_asgn_polist_dtls(chq_asgn_po_id,chq_isue_id,chq_req_id,po_no,entrydate,proj,amount) VALUES('$last_id','$id','$chqid','$ponum','$entrydate','$prjctid','$ttlamnt')");
  }
  $datamove=mysqli_query($con,"UPDATE chqissueentry SET assign_status = '0',asgn_entry_id='$createdby' WHERE `id` = '$id'");
  if($datamove && $dataappend){
    $msg="PR details for single PO Successfully inserted.";
  }else{
    $msg="PR details for single PO Failed to insert";
  }
}

if(isset($_POST['addone'])) // Add query
{
  $id=$_GET['addid'];                          // chqisueid
  $chqid =mysqli_real_escape_string($con , $_POST['chqid']);  //chqreqid
  $entrydate=date('Y-m-d');
  $createdby =$_SESSION['ERP_SESS_ID'];
  $current_date = date("Y-m-d H:i:s");     // ponum  ttlamnt     chqid
  $ponum =mysqli_real_escape_string($con , $_POST['ponum']);  //purpose column

  $ttlamnt =mysqli_real_escape_string($con , $_POST['ttlamnt']);
  $datamove=mysqli_query($con,"INSERT into chq_asgn_po(chq_isue_id ,chq_rq_id ,pono ,ttlpramnt, created_by,created_on,entrydate) VALUES ('$id','$chqid','$ponum','$ttlamnt','$createdby','$current_date','$entrydate')");
  $last_id = mysqli_insert_id($con);
  $entity = count($_POST['bmsid']);

  if($datamove){
    for($i = 0; $i < $entity; $i++)
    {
      $prno1=mysqli_real_escape_string($con, $_POST['prno'][$i]);
      $subpr1=mysqli_real_escape_string($con, $_POST['subprnoid'][$i]);
      $bms1=mysqli_real_escape_string($con, $_POST['bmsid'][$i]);
      $pramnt1=mysqli_real_escape_string($con, $_POST['pramnt'][$i]);
      $amnt1=mysqli_real_escape_string($con, $_POST['amnt'][$i]);
      $dataappend=mysqli_query($con,"INSERT into chq_asgn_po_apnd(chq_asgn_po_id ,pr_no ,sub_pr ,bms, pr_amount,enter_amount) VALUES ('$last_id','$prno1','$subpr1','$bms1','$pramnt1','$amnt1')");
    }
  } ?>
<script type="text/javascript">
          setTimeout(function(){location.href="cheqassignlist.php"} , 100);
</script>
<?php
}

if(isset($_POST['finaladd'])) // Add query
{
  $id=$_GET['id']; // chq_isue_id
  $chqid =mysqli_real_escape_string($con , $_POST['chqid']);  //chq_req_id  
  $entrydate=date('Y-m-d');
  $createdby =$_SESSION['ERP_SESS_ID'];
  $current_date = date("Y-m-d H:i:s");     // ponum  ttlamnt     chqid
  $entity = count($_POST['ponmlist']);
  $totalsum=0;
  for($i = 0; $i < $entity; $i++)
  {
    $ponmlist1=mysqli_real_escape_string($con, $_POST['ponmlist'][$i]);   ///   $po_no
    $chqasgnidlist1=mysqli_real_escape_string($con , $_POST['chqasgnidlist'][$i]);
    $dattlist1=mysqli_real_escape_string($con , $_POST['dattlist'][$i]);    //date
    $prjlist1=mysqli_real_escape_string($con , $_POST['prjlistid'][$i]); // proj    prjlist
    $amntlist1=mysqli_real_escape_string($con , $_POST['amntlist'][$i]);
    
    $apnddatamove=mysqli_query($con,"INSERT into chq_asgn_polist_dtls(chq_asgn_po_id,chq_isue_id,chq_req_id,po_no,entrydate,proj,amount) VALUES('$chqasgnidlist1','$id','$chqid','$ponmlist1','$dattlist1','$prjlist1','$amntlist1')");
//echo "<br>INSERT into chq_asgn_polist_dtls(chq_asgn_po_id,chq_isue_id,chq_req_id,po_no,entrydate,proj,amount) VALUES('$chqasgnidlist1','$id','$chqid','$ponmlist1','$dattlist1','$prjlist1','$amntlist1')<br>";

    $datamove=mysqli_query($con,"UPDATE chq_asgn_po SET assign_status = '0' WHERE `id` = '$chqasgnidlist1'");
  }
  
  $datamove=mysqli_query($con,"SELECT * FROM chq_asgn_po_aprvl WHERE chq_isue_id='$id' AND chq_rq_id='$chqid'");
  $deptcnt=mysqli_num_rows($datamove);
  if($deptcnt==0)
  { 
    $insertsql=mysqli_query($con,"INSERT INTO chq_asgn_po_aprvl(chq_isue_id,chq_rq_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','$chqid','1','0','$createdby','','$entrydate')");
  }                                                             //chq_isue_id,chq_rq_id,aprvr_stg
  
  $datamove=mysqli_query($con,"UPDATE chqissueentry SET assign_status = '1',asgn_entry_id='$createdby' WHERE `id` = '$id'"); 
  $datamove=mysqli_query($con,"UPDATE chq_asgn_po SET assign_status = '0' WHERE `id` = '$id'");
  $query = mysqli_query($con,"SELECT x.*,y.`chquniqnm`, a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x
        LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
        LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
        LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id`
        LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` WHERE  x.`status`='1' and x.`id`='$id' ");
        $fetch = mysqli_fetch_object($query);
        $qry = mysqli_query($con,"SELECT * FROM `chq_rqentry` WHERE chquniqnm='$fetch->chquniqnm'");
        $fth = mysqli_fetch_object($qry);
        $chqid=$fth->id; 
        $qry=mysqli_query($con,"SELECT ttlpramnt FROM chq_asgn_po where chq_isue_id='$id' and chq_rq_id='$chqid'");
        $cntrcd=mysqli_num_rows($qry);
        $ttlinsrtdamnt=0;
        if($cntrcd>0){
          while($dataqry=mysqli_fetch_object($qry)){
            $ttlpramnt=$dataqry->ttlpramnt;
            $ttlinsrtdamnt=$ttlinsrtdamnt+$ttlpramnt;
          }                  
        }else{
          $ttlinsrtdamnt=0;
        }
        $get_purchs_hdid= mysqli_query($con, "SELECT ref_id, emp_name FROM `hr_employee_service_register` WHERE `department_id`='10' AND `hierarchy_level`='1' ");
        while($ftch_purchs_hdid = mysqli_fetch_object($get_purchs_hdid)){
          if($ftch_purchs_hdid->ref_id=='0'){
            $get_prhedempid= mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$ftch_purchs_hdid->emp_name' AND status='1' ");
            $ftch_prhedempid = mysqli_fetch_object($get_prhedempid);
            $aprvrid = $ftch_prhedempid->id;

          }else{
            $get_prhed_msempid= mysqli_query($con, "SELECT * FROM `mstr_emp_type` WHERE `emp_id`='$ftch_purchs_hdid->ref_id' AND status='1' ");
            $ftch_prhed_msempid = mysqli_fetch_object($get_prhedempid);
             $aprvrid = $ftch_prhed_msempid->emp_id;
          }
        }

  $status_type = "Confirmed";
  $notmsg = "Cheque Request no ". $fetch->chquniqnm. " of Rs.". $ttlinsrtdamnt ." ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
  sendWfnotification($con,$notmsg,$id,"Cheque Assign",$fetch->chquniqnm,$ttlinsrtdamnt,$aprvrid,"finance/cheqassignlist.php",$createdby); 
  //exit();
  ?>
<script type="text/javascript">
        setTimeout(function(){location.href="cheqassignlist.php"} , 100);
</script>  
<?php }
?>

<?php
if(isset($_POST['finalcancel'])) // Add query
{
  $id=$_GET['id']; // chq_isue_id
  $chqid =mysqli_real_escape_string($con , $_POST['chqid']);  //chq_req_id 
  $entrydate=date('Y-m-d');
  $createdby =$_SESSION['ERP_SESS_ID'];
  $current_date = date("Y-m-d H:i:s");     // ponum  ttlamnt     chqid
  $entity = count($_POST['ponmlist']);
  $totalsum=0;
  for($i = 0; $i < $entity; $i++)
  {
    $chqasgnidlist1=mysqli_real_escape_string($con , $_POST['chqasgnidlist'][$i]);     
     $apnddatamove=mysqli_query($con,"DELETE FROM chq_asgn_po WHERE chq_isue_id='$id' AND chq_rq_id='$chqid' AND  id='$chqasgnidlist1' ");
     $apnddatamove=mysqli_query($con,"DELETE FROM chq_asgn_po_apnd WHERE chq_asgn_po_id = '$chqasgnidlist1' ");
     $apnddatamove=mysqli_query($con,"DELETE FROM chq_asgn_polist_dtls WHERE chq_asgn_po_id = '$chqasgnidlist1' ");    
  }
  $datamove=mysqli_query($con,"UPDATE chqissueentry SET assign_status = '0',asgn_entry_id='0' WHERE `id` = '$id'");
  $query = mysqli_query($con,"SELECT x.*,y.`chquniqnm`, a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x
        LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
        LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
        LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id`
        LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` WHERE  x.`status`='1' and x.`id`='$id' ");
        $fetch = mysqli_fetch_object($query);
        $qry = mysqli_query($con,"SELECT * FROM `chq_rqentry` WHERE chquniqnm='$fetch->chquniqnm'");
        $fth = mysqli_fetch_object($qry);
        $chqid=$fth->id; 
        $qry=mysqli_query($con,"SELECT ttlpramnt FROM chq_asgn_po where chq_isue_id='$id' and chq_rq_id='$chqid'");
        $cntrcd=mysqli_num_rows($qry);
        $ttlinsrtdamnt=0;
        if($cntrcd>0){
          while($dataqry=mysqli_fetch_object($qry)){
            $ttlpramnt=$dataqry->ttlpramnt;
            $ttlinsrtdamnt=$ttlinsrtdamnt+$ttlpramnt;
          }                  
        }else{
          $ttlinsrtdamnt=0;
        }

  $status_type = "Cancelled";
  $notmsg = "Cheque Request no ". $fetch->chquniqnm. " of Rs.". $ttlinsrtdamnt ." ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
  sendWfnotification($con,$notmsg,$id,"Cheque Assign",$fetch->chquniqnm,$ttlinsrtdamnt,$fetch->created_by,"finance/cheqassignlist.php",$createdby); 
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
    <!--Choosen typing select style-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
    <script>
    $(document).ready(function() { 
    startclock ();
    })
    </script>

<script>
// Form Validation
$(document).ready(function(){ 
  $("#add").click(function(){ 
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


  //alert("chqamnt = "+chqamnt+"prvsrdamnt = "+prvsrdamnt+" ttlamnt = "+ttlamnt+" newamnt"+newamnt+"  previewamnt = "+previewamnt);
  ////alert(chqamnt + " " +ttlamnt)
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


$(document).ready(function(){ 
  $("#finaladd").click(function(){

  var chqamnt= $("#chqamnt").val();
  var chqamnt = parseFloat(chqamnt);
  var grndttlamnt= $("#grndttlamnt").val();
  var grndttlamnt = parseFloat(grndttlamnt);
  //alert(" chqamnt = "+chqamnt+" grndttlamnt = "+grndttlamnt);
  if( chqamnt != grndttlamnt){
    $('#chqamnt,#grndttlamnt').css("border","2px solid #ec1313");
    alert("Check amount and total amount must be equal");
    $('#chqamnt,#grndttlamnt').focus();
    return false;
  }
  else{
    return true;
  }
  });
});
</script>   <!-- chqnumber -->
<script>
  $(document).ready(function () {
    $('#recvdby').selectize({
      sortField: 'text'
    });    

    $("#ponum").change(function(){
    // var state = $(this).val();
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
  var ponum = $("#ponum").val();
  if(ponum != '')
  {
    $('#orderdtls').load('cheqassignentryapndpart.php?id='+ponum).fadeIn('fast');    
  }
  else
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
      if(isset($_GET['asgnid'])){  
        $id=$_GET['isueid'];
      }else if(isset($_GET['addid'])){
        $id=$_GET['addid'];
       }else{
        $id=$_GET['id'];
       }
      //$query = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bnkname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c   WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`id`='$id' and x.`created_by`=b.`id` and x.`chqno`=c.`id` ");
      $query = mysqli_query($con,"SELECT x.*,y.`chquniqnm`, a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x
        LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
        LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
        LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id`
        LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` WHERE  x.`status`='1' and x.`id`='$id' ");
        $fetch = mysqli_fetch_object($query); ?>
        <div class="row">
        <?php 
          if(isset($msg)) { 
            echo "<i style=color:#33D15B;>".$msg."</i>"; 
          } ?>
        <span style="float:right;">
        <?php if(isset($msg)){ ?>
        <a href="cheqassignlist.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button></a>
        <?php }else{ ?>
          <a href="cheqassignlist.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List one</button></a>
        <!-- <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button> -->
        <?php } ?>
        </span>    
          <div class="col-lg-12">
          <legend><h5><b>Basic Info:-</b></h5></legend>          
            <div class="panel-body">
              <div class="table-responsive">
                <div class="col-lg-6">
                  <div class="form-group">
                  <label>Request Number :</label>
                  <?php $rqno=$fetch->chquniqnm; echo $rqno; ?>
                  </div>
                </div>
              </div>
<!-- input here -->
<!-- Approval System Start here -->
<!-- Received BY Start here -->
<?php
$qry = mysqli_query($con,"SELECT * FROM `chq_rqentry` WHERE chquniqnm='$rqno'");
$fth = mysqli_fetch_object($qry);
$chqid=$fth->id;   //  cheque request id
?>
                    <div>
                      <div class="col-lg-12">
                        <form name="form" method="POST" class="forms-sample">
                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="ltr_ctg_nm">Cheque Number :</label>
                             <input type="text" class="form-control" placeholder="Enter Cheque Number" name="chqnumber1" id="chqnumber1" value="<?php  if(isset($_GET['id'])) { echo $fetch->no_ofchq; } ?>" readonly>
                            <input type="hidden" class="form-control" placeholder="Enter Cheque Number" name="chqnumber" id="chqnumber" value="<?php  if(isset($_GET['id'])) { echo $fetch->chqno; } ?>" readonly>
                            <input type="hidden" name="chqid" id="chqid" value="<?php  echo $chqid; ?>">
                          </div>
                        </div>

                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="ltr_ctg_nm">Amount :</label>
                            <input type="text" class="form-control" placeholder="Enter Cheque Number" name="chqamnt" id="chqamnt" value="<?php  if(isset($_GET['id'])) { echo $fetch->amount; } ?>" readonly>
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
                            <input type="text" name="partyshow" id="partyshow" placeholder="Party Name Here" value="<?php if(isset($_GET['id']) ){ echo $partynmshow; } ?>"  class="form-control" readonly>
                          </div>
                        </div>


                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="ltr_ctg_nm">PO Number.:</label>
                            <select class="form-control" id="ponum" name="ponum" onchange="getcname()">
                                <?php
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
                            <input type="text" class="form-control" placeholder="Project Name Here" name="prjct" id="prjct" readonly>
                            <input type="hidden" class="form-control" placeholder="Project Id Here" name="prjctid" id="prjctid" readonly>
                          </div>
                        </div>
                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="ltr_ctg_nm">Total Amount Entered before :</label>
                            <?php            
                            $qry=mysqli_query($con,"SELECT ttlpramnt FROM chq_asgn_po where chq_isue_id='$id' and chq_rq_id='$chqid'");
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
                                <?php  if(isset($_GET['addid'])){ ?>
                                  <input type="submit" name="addone" id="addone" value="ADD One PO"; class="btn btn-success" style="margin-top:20px">
                                <?php }else{ ?>
                                  <input type="submit" name="add" id="add"  value="ADD PO"; class="btn btn-success" style="margin-top:20px;">
                                <?php } ?>
                              </div>
                          </div>
                        </form>
                      </div>
                  </div>
<?php
if(!isset($_GET['addid'])) {
$polistqry=mysqli_query($con,"SELECT * FROM `chq_asgn_po` where  `status`='1' AND chq_isue_id='$fetch->id' AND chq_rq_id='$chqid' ");        
$polistcnt=mysqli_num_rows($polistqry);
if($polistcnt>0)
{ ?>
<div>
  <form name="formula" method="POST" class="forms-sample">
<!-- ###########    show tables po listing starts here -->
<div class="col-lg-12">
<legend><h5><b>Total PO listing per cheque entry:-</b></h5></legend>
<table id="dlrtblt" class="table table-striped table-hover table-bordered" width="100%">
  <thead>
    <tr>
        <th style="text-align: center;">PO Number</th>
        <th style="text-align: center;">Date</th>
        <th style="text-align: center;">Project</th>
        <th style="text-align: center;">Amount</th>
        <th style="text-align: center;">Change details</th>
        <th style="text-align: center;">Action</th>
    </tr>
  </thead>

  <tbody class="input_fields_wrap">
<?php 
$grndttl=0;
$z=1;
$polistqry=mysqli_query($con,"SELECT * FROM `chq_asgn_po` where  `status`='1' AND chq_isue_id='$fetch->id' AND chq_rq_id='$chqid' ");
$polistcnt=mysqli_num_rows($polistqry);
if($polistcnt>0)
{ 
  while($podata=mysqli_fetch_object($polistqry))
  {
?>
    <tr id="append">
      <td style="text-align: center;">
        <input type="text" step="0.01" name="ponmlist[]" id="ponmlist" class="form-control" value="<?php echo $podata->pono; ?>" placeholder="PR Amount Here" autocomplete="off" readonly>

        <input type="hidden" name="chqasgnidlist[]" id="chqasgnidlist" class="form-control" value="<?php echo $podata->id; ?>" placeholder="PR Amount Here" autocomplete="off" readonly>
      </td>
      <td style="text-align: center;">
        <input type="text" name="dattlist[]" id="dattlist" class="form-control" placeholder="PR Amount Here" value="<?php echo $podata->entrydate; ?>" autocomplete="off" readonly>
        <input type="hidden" class="form-control" name="chqid" id="chqid" value="<?php  echo $chqid; ?>" readonly>
      </td>

      <?php
      $qry=mysqli_query($con,"SELECT x.*,y.`pname` FROM `chq_rqentry_apnd` x , `prj_project` y WHERE x.`chq_rqentryid`='$chqid' and x.`project`=y.`id` and x.`pono`='$podata->pono' and x.`chq_rqentryid`='$chqid'");
      $pda=mysqli_fetch_object($qry);
      //$prjnm=$pda->pname;
      ?>
      <td style="text-align: center;">
        <input type="text" name="prjlist[]" id="prjlist" class="form-control"  value="<?php echo $pda->pname; ?>" placeholder="PR Amount Here" autocomplete="off" readonly>
        <input type="hidden" name="prjlistid[]" id="prjlistid" class="form-control"  value="<?php echo $pda->project; ?>" placeholder="PR Amount Here" autocomplete="off" readonly>
      </td>
      <td style="text-align: center;">
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" name="amntlist[]" id="amntlist" class="form-control" value="<?php $pottlamnt=$podata->ttlpramnt;  $grndttl=$grndttl+$pottlamnt; echo $pottlamnt; ?>" placeholder="PR Amount Here" autocomplete="off" readonly>
        </div>
      </td>
      <td style="text-align: center;">
        <a href="cheqassignedit.php?chqasgnpoid=<?php echo $podata->id; ?>&chqisueid=<?php echo $podata->chq_isue_id; ?>&chqreqid=<?php echo $podata->chq_rq_id; ?>&orgchqamnt=<?php echo $podata->chq_rq_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Change Details</b></a>
      </td>
      <td style="text-align: center;">
        <?php if($z>1){ ?>
        <a href="cheqassignentry.php?asgnid=<?php echo $podata->id; ?>&isueid=<?php echo $podata->chq_isue_id; ?>&rqid=<?php echo $podata->chq_rq_id; ?>&orgchqamnt=<?php echo $podata->chq_rq_id; ?>&id=<?php echo $podata->chq_isue_id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>X</b></a>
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
              <input type="text" name="grndttlamnt" id="grndttlamnt" class="form-control"  value="<?php echo $grndttl; ?>" readonly>
          </div>
      </td>
      <td></td> 
    </tr>
  </tfoot>
</table>
                    </div>
                    <div class="col-lg-12">
                      <h5><b><span style="color:red">Click Confirm to Submit</span></b></h5>
<div class="col-lg-4">
  <div class="form-group">
    <input type="submit" name="finaladd" id="finaladd" value="Confirm"; class="btn btn-success" style="margin-top:20px">
    <input type="submit" name="finalcancel" id="finalcancel" value="Clear All"; class="btn btn-danger" style="margin-top:20px">
  </div>
</div>
                    </div>
<!-- ###########    show tables po listing ends here -->
                  </div>
              </form>
 <?php
} }
?>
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
  <!-- /#wrapper -->
  <!-- ############################################### -->
  <script type="text/javascript">
  </script>
  
  <script type="text/javascript">
    $(function(){    
      $("#ponum").chosen();
      //$("#subproj").chosen();
    });
  </script>
  
  <!-- Metis Menu Plugin JavaScript -->
  <script src="../js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript -->
  <script src="../js/startmin.js"></script>
  </body>
</html>