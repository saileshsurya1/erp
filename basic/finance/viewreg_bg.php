<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Finance Module <BG Register>
   # Page Name: bg_register.php <self page name>
   # About Page: This page For BG Register.
           
   # Creation By: Reemarani Prusty <who created the page>
   # Creation Date: 2021-12-13 <page creation date>
   
   # Linked Page(s): bg_oprbtns.php,bg_operatntbl.php,downloadbglv.php,downloadbgcls.php,viewreg_bg.php, <pages name that link with this page>
   # Database Tables: fin_fd_useddetail,fin_bgdtls,fin_bgapndtls,fin_bgregister_status,fin_bgrenwdate.
    <tables name that link with this page>
   -->
<?php
   $history="-1";
   ?>
<?php
   if(isset($_POST['usrbgcncl'])){
   $bg_id= $_GET['id'];
   $cancl_res= mysqli_real_escape_string($con, $_POST['cancl_res']);
   $cdate = $_POST['cdate'];
   $created_by= $_SESSION['ERP_SESS_ID'];
   $created_on= date('Y-m-d H:i:s');
     $updtfcb= mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='10' WHERE `id`='$bg_id'"); // firstg_cancel 
     $updtfemd= mysqli_query($con, "UPDATE `fin_bgapndtls` SET `status`='0' WHERE `bg_id`='$bg_id'");
     $selectFdtails = mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `bg_id`='$bg_id' ORDER BY `id`  DESC");
     while($rmftchobj = mysqli_fetch_object($selectFdtails)) {
         $secrytpe=$rmftchobj->secrytpe;
         $fdno_emd=$rmftchobj->docno_emd;
         $fdamt_usdg=$rmftchobj->fdamt_usdg;
         if($secrytpe == 'FD'){
             $fdtotaluse= mysqli_query($con, "SELECT `fdusd_amt`,`remaingfd_amt`  FROM `fin_fddtls` WHERE `id`='$fdno_emd'");
             $resfdused = mysqli_fetch_object($fdtotaluse);
             $fd_used = $resfdused->fdusd_amt;
             $remainingamt = $resfdused->remaingfd_amt;
             $totalremain = $remainingamt + $fdamt_usdg;
             $totalused =  $fd_used - $fdamt_usdg;
             $updtfde= mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='$totalused',`remaingfd_amt`='$totalremain' WHERE `id`='$fdno_emd'");
         }
     }
     if($updtfcb){
        $insrtfc= mysqli_query($con, "INSERT INTO `fin_bg_enquiry_msgs` (`bg_id`, `check_status`, `cancel_msg`, `created_by`, `created_on`, `status`) VALUES ('$bg_id','5','$cancl_res','$created_by','$created_on','1')");
         $msg= "BG First Stage Cancel Successfully";
     }else{
       $msg= "BG First Stage Not Cancel Successfully";
     }
     echo"<script>";
     echo"document.location='allbg.php?msg=".$msg."'";
     echo"</script>";
  }
   ?>
<?php
   if(isset($_POST['usrenew'])){
   echo 5;exit;
   $bg_id= $_GET['id'];
   
   $renew_res = mysqli_real_escape_string($con, $_POST['renew_res']);
   
   $created_by= $_SESSION['ERP_SESS_ID'];
   
   $created_on= date('Y-m-d H:i:s');
   
   
   $insrenw ="INSERT INTO `fin_bgregister_status`(`bg_id`, `enquiry_status`, `enquiry_msg`, `created_by`, `created_on`, `status`) VALUES ('$bg_id','2','$renew_res','$created_by','$created_on','1')";
   
   
   $sqlrenw= mysqli_query($con, $insrenw);
   
   if($sqlrenw){
   
   //   $tomorrow_timestamp = strtotime("+ 1 day");
   
   // $tdate = date("Y-m-d", $tomorrow_timestamp);
   
   $tdate = date("Y-m-d");
   
   $actstbgdt = $_POST['actstbgdt'];
   
   $actexpbgdt = $_POST['actexpbgdt'];
   
   $startbgdat = $_POST['startbgdat'];
   
   $expbgdat = $_POST['expbgdat'];
   
   
   if($tdate == $actexpbgdt){
   
   
   $insrtdt= mysqli_query($con, "INSERT INTO `fin_bgrenwdate`(`bg_id`,`bg_sdate`, `expbg_date`,`created_by`, `created_on`, `status`) VALUES ('$bg_id','$actstbgdt','$actexpbgdt','$created_by','$created_on','1')");
   
   
   $updt = mysqli_query($con, "UPDATE `fin_bgdtls` SET `finalbg_status`='0',`bgd_dt`='$startbgdat',`bgexpr_dt`='$expbgdat'  WHERE `id`='$bg_id'");
   
   $updt = mysqli_query($con, "UPDATE `fin_fd_useddetail` SET `regstr_status`='2' WHERE `id`='$bg_id'");
   
   }
   
   
    $msg="BG Register Successfully Renew";
   
   }
   else{
   
    $msg="Problem Appers During The Renew";
   
   }
   
     echo"<script>";
      echo"document.location='bg_register.php?msg=".$msg."'";
      echo"</script>";
   
    }
   
   ?>
<?php
   if(isset($_POST['usrencashd'])){
      $bg_id = $_GET['id'];
      $enchs_res = mysqli_real_escape_string($con, $_POST['enchs_res']);
      $encashdt = $_POST['edate'];
       $created_by= $_SESSION['ERP_SESS_ID'];
      $created_on= date('Y-m-d H:i:s');
      $insrcncel ="INSERT INTO `fin_emdgregister_status`(`bg_id`, `enquiry_status`, `enquiry_msg`,`returndt`, `created_by`, `created_on`, `status`) VALUES ('$emd_id','1','$enchs_res','$encashdt','$created_by','$created_on','1')";
      $sqlcnc= mysqli_query($con, $insrcncel);
      if($sqlcnc){
            $updtcn = mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='5' WHERE `id`='$bg_id'");
            $cntadse = count($_POST['docno_emd']);
            $msg="BG Register Successfully Encashed";
      }else{
            $msg="Please try Again";
      }
        echo"<script>";
        echo"document.location='bg_register.php?msg=".$msg."'";
        echo"</script>";
   /*  $bg_id = $_GET['id'];
   
    $enchs_res = mysqli_real_escape_string($con, $_POST['enchs_res']);
   
    $encashdt = $_POST['edate'];
   
    $created_by= $_SESSION['ERP_SESS_ID'];
   
   $created_on= date('Y-m-d H:i:s');
   
   $insrtech= "INSERT INTO `fin_bgregister_status`(`bg_id`, `enquiry_status`, `enquiry_msg`, `encashdt`, `created_by`, `created_on`, `status`) VALUES ('$bg_id','3','$enchs_res','$encashdt','$created_by','$created_on','1')";
   
   
   $sqlinst = mysqli_query($con, $insrtech);
   
   
   if($sqlinst){
   
       $updtench = mysqli_query($con, "UPDATE `fin_bgdtls` SET `finalbg_status`='1' WHERE `id`='$bg_id'") ;
   
        $updtrgen = mysqli_query($con, "UPDATE `fin_fd_useddetail` SET `regstr_status`='3' WHERE `bg_id`='$bg_id'");
   
     $msg="BG Register Successfully Encashed";
   
   }
   else{
   
     $msg="Problem Appers During The Encashed";
   
   }
   
     echo"<script>";
       echo"document.location='bg_register.php?msg=".$msg."'";
       echo"</script>";*/
   
   }
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>View Approval BG: Suryam Group</title>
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
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <link href="../css/lightbox.css" rel="stylesheet">
      <script src="../js/lightbox.js"></script>
      <script>
         lightbox.option({
           'resizeDuration': 200,
           'wrapAround': true
         })
      </script>
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #2e5f77;"  >
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <?php   
            $id=$_GET['id'];
            
            $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_bgdtls` WHERE `id`=".$id);
            
            $fetch = mysqli_fetch_object($sql_fetch);
            
            ?>
         <div id="page-wrapper">
            <div class="row">
               <div class="col-lg-12">
                  <div class="col-lg-12">
                     <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">View Approval BG Details</h3>
                  </div>
               </div>
               <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
               <!-- Body Starts Here -->    
               <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
               <span style="float:right;">
                  <!--<button onClick='javascript:history.go(<?php //echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>-->
                  <a href="bg_register.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
               </span>
               <br>
               <br><br> 
               <div class="row">
                  <div class="col-lg-12">
                     <fieldset>
                        <div class="col-lg-12">
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="orgn">Organisation: </label>
                                    <?php $slctor= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                       $fetorg= mysqli_fetch_object($slctor);
                                       
                                       echo $fetorg->organisation;
                                       
                                       ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="preby">Prepared By:</label>
                                    <?php
                                       $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                       $fetche= mysqli_fetch_object($emps);
                                       
                                       echo $fetche->fullname;
                                       ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="pdt">Prepared Date:</label>
                                    <?php echo $fetch->created_on; ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="docno">Doc No.:</label>
                                    <?php echo $fetch->bgdoc_no; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="wndat">Date:</label>
                                    <?php echo $fetch->bgd_dt; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="famt">Bank Name:</label>
                                    <?php echo $fetch->bg_bnknm; ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="famt">Amount</label>
                                    <?php echo $fetch->bg_amnt; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="expdt">Expiry Date:</label>
                                    <?php echo $fetch->bgexpr_dt; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="dept">Department:</label>
                                    <?php echo $fetch->dept_bg; ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="isud">Issued To:</label>
                                    <?php echo $fetch->isuedto; ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="stat">State:</label>
                                    <?php  
                                       $fthqry = mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `status`='1' AND `id`='$fetch->state_bg'");
                                       
                                       $fetcbgs = mysqli_fetch_object($fthqry);
                                       
                                       echo $fetcbgs->sname;
                                       
                                       ?>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="prps">Purpose:</label>
                                    <?php echo $fetch->purpose_bg; ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="atch">Attachment:</label>
                                    <strong><a style="text-decoration: none;" href="dwnldbgattch.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->bg_attch; ?>"><?php echo $fetch->bg_attch; ?></a></strong>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </fieldset>
                     <div class="col-lg-12">
                        <div class="row">
                           <div class="col-lg-12">
                              <div class="panel panel-default">
                                 <div class="panel-heading">
                                 </div>
                                 <!-- .panel-heading -->
                                 <div class="panel-body">
                                    <div class="panel-group" id="accordion">
                                       <div class="panel panel-default">
                                          <div class="panel-heading">
                                             <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Used Details</a>
                                             </h4>
                                          </div>
                                          <div id="collapseOne" class="panel-collapse collapse">
                                             <div class="panel-body">
                                                <div class="col-lg-12">
                                                   <div class="form-group">
                                                      <label>Used In</label>
                                                      <table class="table table-bordered">
                                                         <thead>
                                                            <tr style="color: #900c09;">
                                                               <th>#</th>
                                                               <th>Date:</th>
                                                               <th>Used In:</th>
                                                               <th>Used No.:</th>
                                                               <th>FD Amount:</th>
                                                               <th>Used Amount</th>
                                                               <th>Balance:</th>
                                                               <th>Status:</th>
                                                            </tr>
                                                         </thead>
                                                         <?php
                                                            $sl = 1;
                                                            $slctbgu = mysqli_query($con, "SELECT * FROM fin_bg_useddetail WHERE fd_id='$fetch->id' ORDER BY id DESC");
                                                            
                                                             $count_bg = mysqli_num_rows($slctbgu);
                                                            
                                                             if ($count_bg > 0) {
                                                            while ($fetchbgap = mysqli_fetch_object($slctbgu)) {
                                                            
                                                            ?>            
                                                         <tbody>
                                                            <tr>
                                                               <td><?php echo $sl; ?></td>
                                                               <td>
                                                                  <strong><?php echo $fetchbgap->created_on;  ?></strong>
                                                               </td>
                                                               <td><strong><?php echo $fetchbgap->secrettype; ?></strong></td>
                                                               <td><strong><?php echo $fetchbgap->security_no; ?></strong></td>
                                                               <td><strong><?php echo $fetchbgap->fd_amount ?></strong></td>
                                                               <td><strong><?php echo $fetchbgap->fd_usedamt; ?></strong></td>
                                                               <td><strong><?php  echo $fetchbgap->remaing_fdamt;?></strong></td>
                                                               <td><?php
                                                                  if($fetchbgap->status == 1){
                                                                   echo "Approved";
                                                                   }
                                                                  
                                                                  ?></td>
                                                            </tr>
                                                         </tbody>
                                                         <?php
                                                            $sl++;
                                                              }
                                                             }
                                                             ?>
                                                      </table>
                                                   </div>
                                                   <div class="col-lg-3" style="float: right;">
                                                      <div class="form-group">
                                                         <label for="tol">Total Amount</label>
                                                         <input type="text" name="tol" value="<?php echo $fetch->totl_amnt; ?>" class="form-control" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="panel panel-default">
                                          <div class="panel-heading">
                                             <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">Activation Status</a>
                                             </h4>
                                          </div>
                                          <div id="collapseTwo" class="panel-collapse collapse">
                                             <div class="panel-body">
                                                <div class="col-lg-12">
                                                   <div class="col-lg-6">
                                                      <label style="text-decoration: underline;">Activation Status:</label>
                                                      <div class="form-group">
                                                         <table class="table table-bordered">
                                                            <thead>
                                                               <tr style="color: #900c09;">
                                                                  <th>#</th>
                                                                  <th>Start Date:</th>
                                                                  <th>Expiry Date:</th>
                                                                  <th>Reason:</th>
                                                                  <th>Created On:</th>
                                                               </tr>
                                                            </thead>
                                                            <?php
                                                               $sl = 1;
                                                               $fcrdlqury = mysqli_query($con, "SELECT x.*,y.* FROM `fin_bgrenwdate` x, `fin_bgregister_status` y WHERE x.`bg_id`=y.`bg_id` AND y.`bg_id`='$fetch->id' AND x.`status`= '1'");
                                                               
                                                               $cntclm = mysqli_num_rows($fcrdlqury);
                                                               if ($cntclm > 0) {
                                                               while ($getcrdlmt = mysqli_fetch_object($fcrdlqury)) {
                                                               ?>            
                                                            <tbody>
                                                               <tr>
                                                                  <td><?php echo $sl; ?></td>
                                                                  <td><?php 
                                                                     if($getcrdlmt->enquiry_status == 2){
                                                                     
                                                                       echo $getcrdlmt->bg_sdate; 
                                                                     
                                                                       } 
                                                                     ?></td>
                                                                  <td><?php 
                                                                     if($getcrdlmt->enquiry_status == 2){
                                                                     
                                                                       echo $getcrdlmt->expbg_date; 
                                                                     
                                                                         }
                                                                       ?></td>
                                                                  <td><?php 
                                                                     // $slctstat= mysqli_query($con, "SELECT * FROM `fin_bgregister_status` WHERE `bg_id`='$getcrdlmt->bg_id'");
                                                                     
                                                                     // $fetchv= mysqli_fetch_object($slctstat);
                                                                     if($getcrdlmt->enquiry_status == 1){
                                                                       echo "Cancel";
                                                                     }
                                                                     else if($getcrdlmt->enquiry_status == 2){
                                                                       echo "Renew";
                                                                     }
                                                                     else if($getcrdlmt->enquiry_status == 3){
                                                                       echo "Encashed";
                                                                     }
                                                                     
                                                                      ?></td>
                                                                  <td><?php echo $getcrdlmt->created_on;  ?></td>
                                                               </tr>
                                                            </tbody>
                                                            <?php $sl++; } } else { ?>
                                                            <tbody>
                                                               <tr>
                                                                  <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td>
                                                               </tr>
                                                            </tbody>
                                                            <?php } ?>
                                                         </table>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                 <!-- .panel-body -->
                              </div>
                              <!-- /.panel -->
                           </div>
                           <!-- /.col-lg-12 -->
                        </div>
                        <!-- /.row -->
                     </div>
                  </div>
                  <?php
                     $tdatel= date('Y-m-d');
                        if($fetch->status == 2){?>       
                  <button type="button" class="btn btn-warning btn-xs" name="bgencash" id="bgencash<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Encashed</button>
                 <!--  <button type="button" class="btn btn-success btn-xs" name="bgrenew" id="bgrenew<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Renew</button> -->
                  <button type="button" class="btn btn-danger btn-xs" name="bgcancel" id="bgcancel<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Cancel</button>
                  <?php } ?>  
                  <script type="text/javascript">
                     $(document).ready(function(){
                       $('#bgcancel<?php echo $fetch->id; ?>').on('click', function(event) {
                         $('#renewbg<?php echo $fetch->id; ?>,#bgersn<?php echo $fetch->id; ?>').hide();
                         $('#canclbg<?php echo $fetch->id; ?>').toggle('show');
                     
                       });
                     });
                  </script>
                  <script type="text/javascript">
                     $(document).ready(function(){
                       $('#bgrenew<?php echo $fetch->id; ?>').on('click', function(event) {
                          $('#canclbg<?php echo $fetch->id; ?>,#bgersn<?php echo $fetch->id; ?>').hide();
                       
                         $('#renewbg<?php echo $fetch->id; ?>').toggle('show');
                        
                       });
                     });
                  </script>
                  <script type="text/javascript">
                     $(document).ready(function(){
                       $('#bgencash<?php echo $fetch->id; ?>').on('click', function(event) {
                         $('#canclbg<?php echo $fetch->id; ?>,#renewbg<?php echo $fetch->id; ?>').hide();
                         $('#bgersn<?php echo $fetch->id; ?>').toggle('show');
                       });
                     });
                  </script>
                  <script type="text/javascript">
                     $(function () {
                      $('#datetimepicker<?php echo $fetch->id; ?>,#datetimepicker2<?php echo $fetch->id; ?>,#datetimepicker3<?php echo $fetch->id; ?>,#datetimepicker4<?php echo $fetch->id; ?>').datetimepicker({
                        format:'YYYY-MM-DD',
                      });
                     });
                  </script>
                  <script type="text/javascript">
                     function dayDR()
                     {
                     // alert('hi');
                     var iTime = document.getElementById('startbgdat').value;// FD Date
                     var oTime = document.getElementById('expbgdat').value;// FD Expiry  Date
                     
                     //  let inTime = moment(iTime, 'YYYY-MM-DD');
                     //  let outTime = moment(oTime, 'YYYY-MM-DD');
                     // let duration = moment.duration(outTime.diff(iTime));
                     
                     
                     //   let diffd = duration.format("d [days]");
                     
                       //let diffm = duration.format("M");
                         var dt1 = new Date(iTime);
                       var dt2 = new Date(oTime);
                     
                       var time_difference = dt2.getTime() - dt1.getTime();
                       var diffd = time_difference / (1000 * 60 * 60 * 24);
                     // alert(result);
                       document.getElementById('regdfr').value = diffd;
                     
                      // document.getElementById('fd_months').value = diffm;
                     
                     
                     
                     }
                  </script>
               </div>
               <!-- //Body Ends Here -->    
               <?php
                  if($fetch->status == 2 ){
                  
                   ?>    
               <div id="canclbg<?php echo $fetch->id; ?>" style="display: none;">
                  <form method="post" class="forms-sample">
                     <div class="row">
                        <div class="col-lg-2" style="margin-left: 270px;">
                           <div class="form-group">
                              <label for="cdate">Date</label>
                              <div class='input-group date' id='datetimepicker4<?php echo $fetch->id; ?>'>
                                 <input type="text" name="cdate" id="cdate" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off">
                                 <span class="input-group-addon">
                                 <span class="glyphicon glyphicon-calendar"></span>
                                 </span>
                              </div>
                           </div>
                        </div>
                        <?php 
                           // $slctcnl = mysqli_query($con, "SELECT * FROM `fin_fd_useddetail` WHERE `bg_id`='$fetch->id'");
                           
                           //  $count_bgcv = mysqli_num_rows($slctcnl);
                           
                           //  if ($count_bgcv > 0) {
                           
                           //     while ($fetchcncv = mysqli_fetch_object($slctcnl)) {
                           
                              
                           ?>
                        <!-- <input type="hidden" name="fdcnlno[]" id="fdcnlno" value="<?php //echo $fetchcncv->fd_no; ?>">
                           <input type="hidden" name="fdcusdvl[]" id="fdcusdvl" value="<?php //echo $fetchcncv->fd_usedamt; ?>"> -->
                        <?php //} } ?>
                        <?php 
                           $slctapnd = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE `secrytpe`='FD' AND `bg_id`='$fetch->id'");
                           
                            $count_bga = mysqli_num_rows($slctapnd);
                           
                            if ($count_bga > 0) {
                           
                               while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
                           
                              
                           ?>
                        <input type="hidden" name="bgdno" id="bgdno" value="<?php echo $fetch->bgdoc_no; ?>">
                        <input type="hidden" name="hdfdno[]" id="hdfdno" value="<?php echo $fetchbgap->fdno_bg; ?>">
                        <input type="hidden" name="fdamt[]" id="fdamt" value="<?php echo $fetchbgap->amtfd_bg; ?>">
                        <input type="hidden" name="fdusdamt[]" id="fdusdamt" value="<?php echo $fetchbgap->fdamt_usdg; ?>">
                        <input type="hidden" name="actuavlamt[]" id="actuavlamt" value="<?php echo $fetchbgap->avl_remnfd_amt; ?>">
                        <input type="hidden" name="rmn_amn[]" id="rmn_amn" value="<?php echo $fetchbgap->ramtfd_bg ;?>">
                        <?php } } ?>
                        <div class="col-lg-4">
                           <div class="form-group">
                              <label for="cancl_res">Cancel Reason</label>
                              <textarea class="form-control" name="cancl_res" id="cancl_res" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Cancel it"></textarea>
                           </div>
                        </div>
                        <div class="col-lg-2">
                           <input type="submit" name="usrbgcncl" id="usrbgcncl" value="Submit & Cancel" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
                        </div>
                     </div>
                  </form>
               </div>
               <div id="renewbg<?php echo $fetch->id; ?>" style="display: none;">
                  <br>
                  <form method="post" class="forms-sample">
                     <div class="row">
                        <div class="col-lg-2" style="margin-left: 270px;">
                           <div class="form-group">
                              <input type="hidden" name="actstbgdt" id="actstbgdt" value="<?php echo $fetch->bgd_dt; ?>">
                              <input type="hidden" name="actexpbgdt" id="actexpbgdt" value="<?php echo $fetch->bgexpr_dt; ?>">
                              <label for="startbgdat">Renew Date</label>
                              <div class='input-group date' id='datetimepicker<?php echo $fetch->id; ?>'>
                                 <input type="text" name="startbgdat" id="startbgdat" class="form-control" placeholder="YYYY-MM-DD" onblur="dayDR();" autocomplete="off">
                                 <span class="input-group-addon">
                                 <span class="glyphicon glyphicon-calendar"></span>
                                 </span>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-2" >
                           <div class="form-group">
                              <label for="expbgdat">Extension Data</label>
                              <div class='input-group date' id='datetimepicker2<?php echo $fetch->id; ?>'>
                                 <input type="text" name="expbgdat" id="expbgdat" class="form-control" placeholder="YYYY-MM-DD" onblur="dayDR();" autocomplete="off">
                                 <span class="input-group-addon">
                                 <span class="glyphicon glyphicon-calendar"></span>
                                 </span>
                              </div>
                           </div>
                        </div>
                        <input type="hidden" name="regdfr" id="regdfr" class="form-control" autocomplete="off">
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="cancl_res">Renew Message</label>
                              <textarea class="form-control" name="renew_res" id="renew_res" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Renew it"></textarea>
                           </div>
                        </div>
                        <?php 
                           $slctapnd = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE `secrytpe`='FD' AND `bg_id`='$fetch->id'");
                           
                            $count_bga = mysqli_num_rows($slctapnd);
                           
                            if ($count_bga > 0) {
                           
                               while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
                           
                              
                           ?>
                        <input type="hidden" name="fdusdno[]" id="fdusdno" value="<?php echo $fetchbgap->fdno_bg; ?>">
                        <!--   <input type="hidden" name=""> -->
                        <?php } } ?>
                        <div class="col-lg-1">
                           <input type="submit" name="usrenew" id="usrenew" value="Submit & Renew" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder; ">
                        </div>
                     </div>
                  </form>
               </div>
               <div id="bgersn<?php echo $fetch->id; ?>" style="display: none;">
                  <form method="post" class="forms-sample">
                     <div class="row">
                        <div class="col-lg-2" style="margin-left: 270px;">
                           <div class="form-group">
                              <label for="edate">Date</label>
                              <div class='input-group date' id='datetimepicker3<?php echo $fetch->id; ?>'>
                                 <input type="text" name="edate" id="edate" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off">
                                 <span class="input-group-addon">
                                 <span class="glyphicon glyphicon-calendar"></span>
                                 </span>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-4">
                           <div class="form-group">
                              <label for="enchs_res">Encashed Message</label>
                              <textarea class="form-control" name="enchs_res" id="enchs_res" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Encashed it"></textarea>
                           </div>
                        </div>
                        <div class="col-lg-1">
                           <input type="submit" name="usrencashd" id="usrencashd" value="Submit & Encashed" class="btn btn-warning mr-2" style="margin-top: 40px; font-weight: bolder; ">
                        </div>
                     </div>
                  </form>
               </div>
               <?php } ?>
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