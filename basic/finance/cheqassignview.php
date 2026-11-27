<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('../workflownotif.php');  // Workflow Notification ?>

<?php
$referrer=basename($_SERVER['HTTP_REFERER']);
if(isset($_POST['approve'])) // Add query      
{ 
  $referrer=base64_decode($_POST['referrer']);
  $id = $_GET['id'];
  $modify_by=$_SESSION['ERP_SESS_ID'];
  $dt = date("Y-m-d H:i:s");
  $msge= mysqli_real_escape_string($con, $_POST['msg']);
  $apsts= mysqli_real_escape_string($con, $_POST['apsts']);
  $asgnid= mysqli_real_escape_string($con, $_POST['asgnid']);
  $chq_rq_id= mysqli_real_escape_string($con, $_POST['chq_rq_id']);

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
// chq_asgn_po      chqissueentry  chq_asgn_po_aprvl
  if($apsts=='cancel')
  {
    $status='0';
    $datamove=mysqli_query($con,"UPDATE chq_asgn_po SET assign_status='2' WHERE chq_isue_id='$id' ");
    $datamove=mysqli_query($con,"UPDATE chqissueentry SET assign_status='3' WHERE id='$id'");

     $notmsg = "Cheque Request no ". $fetch->chquniqnm. " of Rs.". $ttlinsrtdamnt ." Cancelled By ".$_SESSION['ERP_SESS_FULLNAME'];
      sendWfnotification($con,$notmsg,$id,"Cheque Assign",$fetch->chquniqnm,$ttlinsrtdamnt,$fetch->created_by,"finance/cheqassignlist.php",$createdby); 
      
    if($referrer=="pendingapprovals.php"){
      echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
      exit();
    }else{
    header('Location: cheqassignlist.php');
    }
  }
  if($apsts=='approve')
  {   // Sambit ID
      $insertsql=mysqli_query($con,"INSERT INTO chq_asgn_po_aprvl(chq_isue_id,chq_rq_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','$chq_rq_id','1','0','$modify_by','$msge','$dt')");
      $datamove=mysqli_query($con,"UPDATE chq_asgn_po SET assign_status='1' WHERE chq_isue_id='$id' ");
      $datamove=mysqli_query($con,"UPDATE chqissueentry SET assign_status='2' WHERE id='$id'");
      $notmsg = "Cheque Request no ". $fetch->chquniqnm. " of Rs.". $ttlinsrtdamnt ." Approved By ".$_SESSION['ERP_SESS_FULLNAME'];
      sendWfnotification($con,$notmsg,$id,"Cheque Assign",$fetch->chquniqnm,$ttlinsrtdamnt,$fetch->created_by,"finance/cheqassignlist.php",$createdby); 
    $msg=" Approval done ...";
    if($referrer=="pendingapprovals.php"){
      echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
      exit();
    }else{
    header('Location: cheqassignlist.php');
    }
  }
  if($apsts=='recheck')
  {   // Sambit ID
    $insertsql=mysqli_query($con,"INSERT INTO chq_asgn_po_aprvl(chq_isue_id,chq_rq_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','$chq_rq_id','2','0','$modify_by','$msge','$dt')");
    $datamove=mysqli_query($con,"UPDATE chq_asgn_po SET assign_status='3' WHERE chq_isue_id='$id' ");
    $datamove=mysqli_query($con,"UPDATE chqissueentry SET assign_status='4' WHERE id='$id'");
     $notmsg = "Cheque Request no ". $fetch->chquniqnm. " of Rs.". $ttlinsrtdamnt ." Rechecked By ".$_SESSION['ERP_SESS_FULLNAME'];
      sendWfnotification($con,$notmsg,$id,"Cheque Assign",$fetch->chquniqnm,$ttlinsrtdamnt,$fetch->created_by,"finance/cheqassignlist.php",$createdby); 
    $msg="Sent for recheck ...";
    if($referrer=="pendingapprovals.php"){
      echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
      exit();
    }else{
    header('Location: cheqassignlist.php');
    }
   }
}  ?>

<?php

/*   // Add query
if(isset($_POST['approve']))       
{ 
  $id = $_GET['id'];
  //$dolrpyrqid= $id;
  $modify_by=$_SESSION['ERP_SESS_ID'];
  $dt = date("Y-m-d H:i:s");
  $msge= mysqli_real_escape_string($con, $_POST['msg']);
  $apsts= mysqli_real_escape_string($con, $_POST['apsts']);
  $asgnid= mysqli_real_escape_string($con, $_POST['asgnid']);
// chq_asgn_po      chqissueentry  chq_asgn_po_aprvl

  $datamove=mysqli_query($con,"UPDATE chq_asgn_po SET assign_status='1' WHERE chq_isue_id='$id' ");
  $datamove=mysqli_query($con,"UPDATE chqissueentry SET assign_status='2' WHERE id='$id'"); ?>
<script type="text/javascript">
  setTimeout(function(){location.href="cheqassignlist.php"} , 100);
</script> 
  <?php 
} */ 

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Expenses : Suryam Group</title>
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
    <link rel="shortcut icon" href="images/favicon.png"/>
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
    $(document).ready(function() { 
      startclock ();
    })
    </script>

    <!--Choosen typing select style-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">

    <script type="text/javascript">
      function calc() {
     //   alert("boom");
        var totalsum= 0;
        $(".sum").each(function() 
        {
          totalsum += +$(this).val();
        });
        $("#total_amount").val(totalsum);
      }
    </script>
    <!-- JS CHECK on submit starts ###### -->
    <script>

    // Form Validation
    $(document).ready(function(){ 
      $("#updatesbmt").click(function()
      {
        var empnm = $("#orgnstn").val();    
        // Checking for Blank Fields.
        if( empnm ==''){ 
        $('#orgnstn').css("border","2px solid red");
        alert("Choose Organisation");
        $('#orgnstn').focus();
        return false;
      }    
      });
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
      <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h4 class="page-header alert-success p-3">View Details</h4>
                  </div>
                  <!-- 
                     <?php //if(isset($msg)) { echo $msg; } ?> -->
               </div>
               <?php    $id=$_GET['id'];
                  // echo "$id";
                  $query = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`, d.accnum FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c, `fin_bank` d WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`bnkacountno`=d.`id` and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`id`='$id'");
                  $fetch = mysqli_fetch_object($query); ?>
               <!-- /.row -->

                 <div class="row">
                    <div class="col-lg-10">
                       <h4 class="float-left"><b>Basic Info :-</b></h4>
                    </div>
                    <div class="col-lg-2">
                       <div class="float-right">
                        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                        
                        <?php if(isset($msg)){ ?>
                        <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                        <?php }else{ ?>
                        <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                        <?php } ?>
                     </div>
                    </div>
                 </div>

               <div class="row">   
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="panel-body p-2">
                        <!-- <div class="table-responsive"> -->
                           <!-- <div class="col-lg-12"> -->
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Entered By :</label>
                                    <?php echo $fetch->fullname; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Cheque Number : </label>
                                    <?php echo $fetch->no_ofchq; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Request Number :</label>
                                    <?php echo $fetch->chquniqnm; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Department :</label>
                                    <?php echo $fetch->dept_name; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Cheque Type : </label>
                                    <?php echo $fetch->chqtyp; ?>
                                 </div>
                              </div>
                              <?php if($fetch->prps_other_nm!='' ){ ?> 
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Other Purpose if any :</label>
                                    <?php echo $fetch->fullname; ?>
                                 </div>
                              </div>
                              <?php } ?>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Party Name :</label>
                                    <?php
                                       if($fetch->prps_typ=='0' ){
                                         echo $fetch->party_other_nm;
                                       }else{
                                         $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                         $res = mysqli_query($con, $sql);
                                         $fthsplr = mysqli_fetch_object($res);
                                         echo $fthsplr->supplier_name;
                                       }
                                       ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label> Organisation : </label>
                                    <?php  
                                       $orgisatn=$fetch->organisation;
                                       if($orgisatn=='' || $orgisatn==0){
                                         echo "NA";
                                       }else{
                                         $orgnm=mysqli_query($con,"SELECT * from prj_organisation where `status`='1' and id='$orgisatn'");
                                         $orgdetl=mysqli_fetch_object($orgnm);
                                         echo $orgdetl->organisation;
                                       } ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Issuing Bank :</label>
                                    <?php echo $fetch->bankname; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Bank A/C No:</label>
                                    <?php echo $fetch->accnum; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Cheque Request Amount :</label>
                                    <?php echo $fetch->chqrqamnt; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Issuing Date : </label>
                                    <?php echo $fetch->issuedate; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Valid From : </label>
                                    <?php if($fetch->validfrom!="0000-00-00"){ echo $fetch->validfrom; }else{ echo "NA"; } ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Valid Upto :</label>
                                    <?php if($fetch->validupto!="0000-00-00"){ echo $fetch->validupto; }else{ echo "NA"; } ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Received By: </label>
                                    <?php //echo $fetch->rcvdby;
                                       if($fetch->rcvdby==0){
                                         echo "Not Given";
                                       }else{
                                         $res = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE status='1' and id='$fetch->rcvdby'");   //chquniqnm
                                         $data=mysqli_fetch_object($res);
                                         echo $data->fullname;
                                       } ?>
                                 </div>
                              </div>
                              <!-- <div class="col-lg-6">
                                 <div class="form-group">
                                  <label>Cheque Number : </label>
                                   <?php //echo $fetch->chqno; ?>
                                 </div>
                                 </div> -->
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Approval Status :</label>
                                    <?php 
                                       if($fetch->assign_status=='0'){
                                         echo "<span style=color:blue>Pending</span>";
                                        }  
                                        if($fetch->assign_status=='1'){
                                         echo "<span style=color:blue>Submitted</span>";
                                        }
                                        if($fetch->assign_status=='2'){
                                         echo "<span style=color:green>Assigned</span>";
                                        }
                                        if($fetch->assign_status=='3'){
                                         echo "<span style=color:red>Cancel</span>";
                                        } 
                                        ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Amount :</label>
                                    <?php echo $fetch->amount; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Supplier : </label>
                                    <?php             
                                       $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                       $res = mysqli_query($con, $sql);
                                       $fthsplr = mysqli_fetch_object($res);
                                       $partynmshow=$fthsplr->supplier_name;
                                       echo $partynmshow;
                                       ?>
                                 </div>
                              </div>
                           <!-- </div> -->
                           <?php
                              $query = mysqli_query($con," SELECT * FROM `chq_asgn_po` WHERE chq_isue_id='$id' ");
                              while($dat = mysqli_fetch_object($query))
                              { ?>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="col-lg-6">
                                 <div class="form-group">
                                    <label>PO Number :  </label>
                                    <?php  
                                       echo $dat->pono;  
                                       ?>                         
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12 table-responsive">
                           <?php 
                              $asgnid=$dat->id;
                              $chq_rq_id=$dat->chq_rq_id;
                              // echo "<br> Asgnid=".$asgnid."<br>";
                              ?>
                           
                              <table id="dlrtbl" class="table table-striped table-hover table-bordered">
                                 <thead>
                                    <tr>
                                       <th style="text-align: center;">PR Number</th>
                                       <th style="text-align: center;">Sub PR</th>
                                       <th style="text-align: center;">BMS</th>
                                       <th style="text-align: center;">PR Amount</th>
                                       <th style="text-align: center;">Amount</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       $ttlpramnt=0;
                                       $sqlquery=mysqli_query($con,"SELECT x.*,y.`spname`,z.`sub_bms` FROM `chq_asgn_po_apnd` x,`prj_subproject` y ,`prj_sub_bms` z WHERE x.`chq_asgn_po_id`='$asgnid' and x.`sub_pr`=y.`id` and x.`bms`=z.`id` ");
                                       
                                       while($data=mysqli_fetch_object($sqlquery))
                                       { ?>
                                    <tr>
                                       <td style="text-align: center;">
                                          <?php echo $data->pr_no;
                                             ?>
                                       </td>
                                       <td style="text-align: center;">
                                          <?php echo $data->spname; 
                                             ?>
                                       </td>
                                       <td style="text-align: center;">
                                          <?php
                                             echo $data->sub_bms; 
                                             ?>
                                       </td>
                                       <td style="text-align: center;">
                                          <?php echo "&#8377; ".$data->pr_amount; ?>
                                       </td>
                                       <td style="text-align: center;">
                                          <?php $amntperpr=$data->enter_amount; $ttlpramnt=$ttlpramnt+$amntperpr; echo "&#8377; ".$amntperpr; ?>
                                       </td>
                                    </tr>
                                    <?php 
                                       } ?>
                                 </tbody>
                                 <tfoot>
                                    <tr>
                                       <th style="text-align: center;" colspan="4">Total</th>
                                       <td style="text-align: center;">
                                          <?php  echo "&#8377; ".$ttlpramnt; ?>
                                       </td>
                                    </tr>
                                 </tfoot>
                              </table>
                           
                           <?php 
                              }
                              ?>
                              </div>
                        <!-- </div> --><!-- table-responsive -->
                        <legend>
                           <h5><b>Approval Details: </b></h5>
                        </legend>
                        <table class="table table-bordered">
                           <thead>
                              <tr>
                                 <th>Date:</th>
                                 <th>Approval Stage Status</th>
                                 <th>Approved By</th>
                                 <th>Message</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php
                                 $ttlpramnt=0;
                                 //$sqlquery=mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_asgn_po_aprvl` x,mstr_emp y WHERE x.`aprvr_id`=y.`id` and x.`chq_isue_id`='$id' and x.`chq_rq_id`='$chq_rq_id' order by x.`id` desc ");
                                 $sqlquery=mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_asgn_po_aprvl` x,mstr_emp y WHERE x.`aprvr_id`=y.`id` and x.`chq_isue_id`='$id' and x.`chq_rq_id`='$fetch->reqno' order by x.`id` desc ");
                                 //echo "SELECT x.*,y.`fullname` FROM `chq_asgn_po_aprvl` x,mstr_emp y WHERE x.`aprvr_id`=y.`id` and x.`chq_isue_id`='$id' and x.`chq_rq_id`='$fetch->reqno' order by x.`id` desc";
                                 $cntdt=mysqli_num_rows($sqlquery);
                                 if($cntdt>0)
                                 {
                                   while($data=mysqli_fetch_object($sqlquery))
                                   { ?>
                              <tr>
                                 <td><?php echo $data->updated_on; ?></td>
                                 <td><?php if($data->aprvr_stg=='1'){ echo "Approved"; }else if($data->aprvr_stg=='2'){ echo "recheck"; }else{ echo "Pending"; }?></td>
                                 <td><?php echo $data->fullname; ?></td>
                                 <td><?php echo $data->msg; ?></td>
                              </tr>
                              <?php 
                                 } 
                                 }
                                 else
                                 {?>
                              <tr>
                                 <td colspan='4'>
                                    <center>No Records Found</center>
                                 </td>
                              </tr>
                              <?php 
                                 } ?>
                           </tbody>
                        </table>
                        <!-- only when approval needed ... !!! --> 
                        <?php
                           $sql=mysqli_query($con,"SELECT * FROM `chq_asgn_po` WHERE `chq_isue_id`='$id' ORDER BY id DESC LIMIT 1");
                           $cnt=mysqli_num_rows($sql);
                           if($cnt>0)
                           {
                             $data=mysqli_fetch_object($sql);
                             $asgnid=$data->id;
                             $aprvlstg=$data->assign_status;
                             
                             //$aprvrid = array("215","287","74","216"); // Approval IDs
                             //$aprvrid = array("82"); // Purchase Dept Head Approval IDs 
                             ////////Purchase Dept Head Approval IDs /////////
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
                             //echo $aprvrid;
                             ///////////////Purchase Dept Head Approval IDs //////////////
                           
                           
                             if($_SESSION['ERP_SESS_ID']==$aprvrid && $aprvlstg=='0'){ ?>
                        <form name="form" method="POST" class="forms-sample">
                           <fieldset>
                              <legend>
                                 <h5><b>Update Cheque Assign Status:</b></h5>
                              </legend>
                              <div class="col-lg-12">
                                 <div class="col-lg-4">
                                    <div class="form-group">
                                       <label for="ltr_ctg_nm">Update Status :</label>
                                       <select class="form-control" name="apsts" id="apsts">
                                          <option value="approve">Approve</option>
                                          <option value="recheck">Recheck</option>
                                          <option value="cancel">Cancel</option>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-4">
                                    <div class="form-group">
                                       <label for="ltr_ctg_nm">Add Message :</label>
                                       <textarea name="msg" id="msg" class="form-control"  rows="1" cols="40"  placeholder=" description of expenses" style="resize:none" required></textarea>
                                       <input type="hidden" name="asgnid" id="asgnid" value="<?php echo $asgnid; ?>">
                                       <input type="hidden" name="chq_rq_id" id="chq_rq_id" value="<?php echo $chq_rq_id; ?>">
                                    </div>
                                 </div>
                                 <div class="col-lg-4">
                                    <div class="form-group">
                                       <input type="hidden" name="referrer" id="referrer" value="<?php echo base64_encode($referrer)?>">
                                       <input type="submit" name="approve" id="submit" value="APPR0VE" class="btn btn-success" style="margin-top:20px">
                                    </div>
                                 </div>
                              </div>
                           </fieldset>
                        </form>
                        <?php 
                           }  
                           } ?>
                     </div>
                     <!-- /.table-responsive -->
                  </div>
                  <!-- /.panel-body -->
                  <?php   
                     $sessionid=$_SESSION['ERP_SESS_ID'];
                     if($fetch->approvestatus=='0' && $fetch->created_by==$sessionid && $fetch->rcvdby==0){ ?>    
                  <?php } ?>
               </div>
            </section>
         </div><!-- End page-wrapper --> 
              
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
      //$("#isuebnk").chosen();
      //$("#subproj").chosen();
      });
      </script>
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>
  </body>
</html>
