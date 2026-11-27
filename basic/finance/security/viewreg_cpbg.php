<?php 
  require_once('../../auth.php');
  require_once('../../config.php');
  include "securityfunctions.php";
    $db = new securityfunctions($con);
    include('../../workflownotif.php');
?>
<?php
    $history="-1";
    ?>
<?php
    if(isset($_POST['usercpbgreturn'])){
        $cpbg_id= $_GET['id'];
        $cancl_res= mysqli_real_escape_string($con, $_POST['cancl_res']);
        $cdate = $_POST['cdate'];
        $created_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $insrcncel ="INSERT INTO `fin_cpbggregister_status`(`cpbg_id`, `enquiry_status`, `enquiry_msg`,`returndt`, `created_by`, `created_on`, `status`) VALUES ('$cpbg_id','1','$cancl_res','$cdate','$created_by','$created_on','1')";
        $sqlcnc= mysqli_query($con, $insrcncel);
        if($sqlcnc){
            $updtcn = mysqli_query($con, "UPDATE `fin_cpbgdtls` SET `status`='4',`return_date`='$created_on' WHERE `id`='$cpbg_id'");
            $cntadse = count($_POST['docno_cpbg']);
            for($j = 0; $j < $cntadse; $j++) {
                if($_POST['secrytpe'][$j] == "FD"){
                    $hdfdno= mysqli_real_escape_string($con, $_POST['docno_cpbg'] [$j]);
                    $fdamt = mysqli_real_escape_string($con, $_POST['cpbgamt'] [$j]);
                    $actuavlamt = mysqli_real_escape_string($con, $_POST['actuavlamt'] [$j]);
                    $fdusdamt = mysqli_real_escape_string($con, $_POST['fdusdamt'] [$j]);
                    $rmn_amn = mysqli_real_escape_string($con, $_POST['rmn_amn'] [$j]);
                    $slctfdv = mysqli_query($con, "SELECT `remaingfd_amt`,`fd_amt`,`fdusd_amt` FROM `fin_fddtls` WHERE `id`='$hdfdno'");
                    $ftchamt = mysqli_fetch_object($slctfdv);
                    $fdrmnamt = $ftchamt->remaingfd_amt;
                    $fdusdamt_exit = $ftchamt->fdusd_amt;
                    $lstusda=  $fdusdamt_exit -  $fdusdamt;
                    $latstrmna = $fdrmnamt + $fdusdamt;
                    $remain_amount = $rmn_amn + $fdusdamt;
                    $updtfd= mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='$lstusda',`remaingfd_amt`='$latstrmna' WHERE `id`='$hdfdno'");
                }
                if($_POST['secrytpe'][$j] == "BG"){
                    $hdfdno= mysqli_real_escape_string($con, $_POST['docno_cpbg'] [$j]);
                    $updtfd= mysqli_query($con, "UPDATE ` fin_bgdtls` SET 'status' = '2' WHERE `bgdoc_no`='$hdfdno'");
                }
                if($_POST['secrytpe'][$j] == "DD"){
                    $hdfdno= mysqli_real_escape_string($con, $_POST['docno_cpbg'] [$j]);
                    $updtfd= mysqli_query($con, "UPDATE ` fin_ddtls` SET 'status' = '2' WHERE `dd_no`='$hdfdno'");
                }
            }
            $msg="CPBG Register Successfully Return";
        }else{
            $msg="Please try Again";
        }
        echo"<script>";
        echo"document.location='cpbg_register.php?msg=".$msg."'";
        echo"</script>";
    }
    if(isset($_POST['usrencashd'])){
         $cpbg_id= $_GET['id'];
        $cancl_res= mysqli_real_escape_string($con, $_POST['cancl_res']);
        $cdate = $_POST['cdate'];
        $created_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $insrcncel ="INSERT INTO `fin_cpbggregister_status`(`cpbg_id`, `enquiry_status`, `enquiry_msg`,`returndt`, `created_by`, `created_on`, `status`) VALUES ('$cpbg_id','1','$cancl_res','$cdate','$created_by','$created_on','1')";
        $sqlcnc= mysqli_query($con, $insrcncel);
        if($sqlcnc){
            $updtcn = mysqli_query($con, "UPDATE `fin_cpbgdtls` SET `status`='5' WHERE `id`='$cpbg_id'");
            $cntadse = count($_POST['docno_cpbg']);
            $msg="CPBG Register Successfully Encashed";
        }else{
            $msg="Please try Again";
        }
        echo"<script>";
        echo"document.location='cpbg_register.php?msg=".$msg."'";
        echo"</script>";
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>View Approval CPBG: Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- jQuery -->
        <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="<?php echo SITE_URL; ?>/basic/images/favicon.png" />
        <!--Clock-->
        <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <link href="<?php echo SITE_URL; ?>/basic/css/lightbox.css" rel="stylesheet">
        <script src="<?php echo SITE_URL; ?>/basic/js/lightbox.js"></script>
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #2e5f77;"  >
                <?php require_once('../../header.php'); // include Header Portion ?>
                <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>
            <?php   
                $id=$_GET['id'];
                $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_cpbgdtls` WHERE `id`=".$id);
                $fetch = mysqli_fetch_object($sql_fetch);
            ?>
            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="col-lg-12">
                            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">View Approval CPBG Details</h3>
                        </div>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
                <div class="row">
                    <!-- Body Starts Here -->    
                    <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
                    <span style="float:right;">
                        <a href="cpbg_register.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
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
                                                    echo $fetorg->organisation;?>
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
                                                <label for="wndat">Date:</label>
                                                <?php echo $fetch->cpbgd_dt; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">Amount</label>
                                                <?php echo $fetch->cpbg_amnt; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="dept">Department:</label>
                                                <?php 
                                                $getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$fetch->dept_cpbg'");
                                                $getnmdprts = mysqli_fetch_object($getdpr);
                                                echo $getnmdprts->department;?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="stat">State:</label>
                                                <?php  
                                                    $fthqry = mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `status`='1' AND `id`='$fetch->state_cpbg'");
                                                    $fetcbgs = mysqli_fetch_object($fthqry);
                                                    echo $fetcbgs->sname;
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- security details -->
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
                                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Security Details</a>
                                                            </h4>
                                                        </div>
                                                        <div id="collapseOne" class="panel-collapse collapse">
                                                            <div class="panel-body">
                                                                <div class="col-lg-12">
                                                                    <div class="form-group">
                                                                        <table class="table table-bordered">
                                                                            <thead>
                                                                                <tr style="color: #900c09;">
                                                                                    <th>#</th>
                                                                                    <th>Security Type</th>
                                                                                    <th>Security No.</th>
                                                                                    <th>Amount</th>
                                                                                    <th>Amount Used</th>
                                                                                   <!--  <th>Action</th> -->           
                                                                                </tr>
                                                                            </thead>
                                                                            <?php
                                                                                $sl = 1;
                                                                                $slctapnd = mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `cpbg_id`='$fetch->id'");
                                                                                $count_cpbg = mysqli_num_rows($slctapnd);
                                                                                if ($count_cpbg > 0) {
                                                                                    while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
                                                                                        if($fetchbgap->secrytpe =='FD'){
                                                                                            $getdpr = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fetchbgap->docno_emd'");
                                                                                            $getnmdprts = mysqli_fetch_object($getdpr);
                                                                                            $accno = $getnmdprts->fd_no;
                                                                                        }elseif($fetchbgap->secrytpe =='BG'){
                                                                                            $getdpr = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$fetchbgap->docno_emd'");
                                                                                            $getnmdprts = mysqli_fetch_object($getdpr);
                                                                                            $accno = $getnmdprts->bgdoc_no;
                                                                                        }elseif($fetchbgap->secrytpe =='DD'){
                                                                                            $getdpr = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$fetchbgap->docno_emd'");
                                                                                            $getnmdprts = mysqli_fetch_object($getdpr);
                                                                                            $accno = $getnmdprts->dd_no;
                                                                                        }elseif($fetchbgap->secrytpe =='EMD'){
                                                                                            $getdpr = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id`='$fetchbgap->docno_emd'");
                                                                                            $getnmdprts = mysqli_fetch_object($getdpr);
                                                                                            $accno = "EMD_".$getnmdprts->id;
                                                                                        }elseif($fetchbgap->secrytpe =='TD' || $fetchbgap->secrytpe =='TC' || $fetchbgap->secrytpe =='RTGS' || $fetchbgap->secrytpe =='Others'){
                                                                                            $accno = $fetchbgap->docno_emd;
                                                                                        }
                                                                                         $ammount = $fetchbgap->amtfd_emd;
                                                                                        if($fetchbgap->secrytpe =='Others'){
                                                                                            $fdamt_usdg = $fetchbgap->amtfd_emd;
                                                                                        }else{
                                                                                            $fdamt_usdg = $fetchbgap->fdamt_usdg;
                                                                                        }
                                                                                ?>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td><?php echo $sl; ?></td>
                                                                                    <td><?php  echo $fetchbgap->secrytpe; ?></td>
                                                                                    <td><?php echo $accno; ?></td>
                                                                                    <td><?php echo $ammount;?></td>
                                                                                    <td><?php echo $fdamt_usdg;?></td>
                                                                                    <!-- <td>
                                                                                        <button type="button" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#releasemodal" data-id="<?php //echo $fetchbgap->id; ?>">Release</button>
                                                                                    </td> -->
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
                            <!-- used Details-->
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
                                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapsetwo">Used Details</a>
                                                     </h4>
                                                  </div>
                                                  <div id="collapsetwo" class="panel-collapse collapse">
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
                                                                      <th>Amount:</th>
                                                                      <th>Used Amount</th>
                                                                      <th>Balance:</th>
                                                                      <th>Status:</th>
                                                                  </tr>
                                                                </thead>
                                                                  <?php
                                                                  $sl = 1;
                                                                  $slctbgu = mysqli_query($con, "SELECT * FROM fin_cpbg_useddetail WHERE cpbg_id='$fetch->id' ORDER BY id DESC");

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
                                                                <td><strong><?php echo $fetchbgap->actual_amount ?></strong></td>
                                                                <td><strong><?php echo $fetchbgap->used_amount; ?></strong></td>
                                                                <td><strong><?php  echo $fetchbgap->remain_amount;?></strong></td>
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
                            if($fetch->status == 2 && $fetch->status != 3){
                            
                             ?>
                        <button type="button" class="btn btn-warning btn-xs" name="cpbgencash" id="cpbgencash<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Encashed</button>
                        <!-- <button type="button" class="btn btn-danger btn-xs" name="cpbgreturn" id="cpbgreturn<?php //echo $fetch->id; ?>" style="margin-right:15px;float: right;">Return</button> -->
                        <?php } ?>
                        <script type="text/javascript">
                            $(document).ready(function(){
                              $('#cpbgreturn<?php echo $fetch->id; ?>').on('click', function(event) {
                                $('#encashdiv<?php echo $fetch->id; ?>').hide();
                                $('#returndiv<?php echo $fetch->id; ?>').toggle('show');
                            
                              });
                            });
                        </script>
                        <script type="text/javascript">
                            $(document).ready(function(){
                              $('#cpbgencash<?php echo $fetch->id; ?>').on('click', function(event) {
                                $('#returndiv<?php echo $fetch->id; ?>').hide();
                                $('#encashdiv<?php echo $fetch->id; ?>').toggle('show');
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
                            alert('hi');
                            var iTime = document.getElementById('startbgdat').value;// FD Date
                            var oTime = document.getElementById('expbgdat').value;// FD Expiry  Date
                                var dt1 = new Date(iTime);
                              var dt2 = new Date(oTime);
                            
                              var time_difference = dt2.getTime() - dt1.getTime();
                              var diffd = time_difference / (1000 * 60 * 60 * 24);
                              document.getElementById('regdfr').value = diffd;
                            }
                        </script>
                    </div>
                    <!-- //Body Ends Here -->    
                    <?php
                        if($fetch->finalcpbg_status == 0 ){
                        
                         ?>    
                    <div id="returndiv<?php echo $fetch->id; ?>" style="display: none;">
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
                                    $slctapnd = mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `cpbg_id`='$fetch->id'");
                                    $count_cpbga = mysqli_num_rows($slctapnd);
                                     if ($count_cpbga > 0) {
                                        while ($fetchbgap = mysqli_fetch_object($slctapnd)) {?>
                                             <input type="hidden" name="secrytpe[]" id="secrytpe" value="<?php echo $fetchbgap->secrytpe; ?>">
                                            <?php if($fetchbgap->secrytpe == 'FD'){?>
                                                <input type="hidden" name="docno_cpbg[]" id="docno_cpbg" value="<?php echo $fetchbgap->docno_cpbg; ?>">
                                                <input type="hidden" name="cpbgamt[]" id="cpbgamt" value="<?php echo $fetchbgap->amtfd_cpbg; ?>">
                                                <input type="hidden" name="fdusdamt[]" id="fdusdamt" value="<?php echo $fetchbgap->fdamt_usdg; ?>">
                                                <input type="hidden" name="actuavlamt[]" id="actuavlamt" value="<?php echo $fetchbgap->avl_remnfd_amt; ?>">
                                                <input type="hidden" name="rmn_amn[]" id="rmn_amn" value="<?php echo $fetchbgap->ramtfd_cpbg ;?>">
                                            <?php }elseif($fetchbgap->secrytpe == 'BG'){?>
                                                <input type="hidden" name="docno_cpbg[]" id="docno_cpbg" value="<?php echo $fetchbgap->bgno_cpbg; ?>">
                                            <?php }elseif($fetchbgap->secrytpe == 'TC'){?>
                                                <input type="hidden" name="docno_cpbg[]" id="docno_cpbg" value="<?php echo $fetchbgap->tc_no; ?>">
                                                <input type="hidden" name="cpbgamt[]" id="cpbgamt" value="<?php echo $fetchbgap->tc_amt; ?>">
                                            <?php }elseif($fetchbgap->secrytpe == 'TD'){?>
                                                <input type="hidden" name="docno_cpbg[]" id="docno_cpbg" value="<?php echo $fetchbgap->td_no; ?>">
                                                <input type="hidden" name="cpbgamt[]" id="cpbgamt" value="<?php echo $fetchbgap->td_amt; ?>">
                                            <?php }elseif($fetchbgap->secrytpe == 'RTGS'){?> 
                                                <input type="hidden" name="docno_cpbg[]" id="docno_cpbg" value="<?php echo $fetchbgap->rtgs_no; ?>">
                                                <input type="hidden" name="cpbgamt[]" id="cpbgamt" value="<?php echo $fetchbgap->rtgs_amt; ?>">
                                            <?php }elseif($fetchbgap->secrytpe == 'Others'){?>
                                                <input type="hidden" name="docno_cpbg[]" id="docno_cpbg" value="<?php echo $fetchbgap->othr_no; ?>">
                                                <input type="hidden" name="cpbgamt[]" id="cpbgamt" value="<?php echo $fetchbgap->othr_amt; ?>">
                                            <?php }?>
                                <?php } } ?>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="cancl_res">Return Reason</label>
                                        <textarea class="form-control" name="cancl_res" id="cancl_res" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Cancel it"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <input type="submit" name="usercpbgreturn" id="usercpbgreturn" value="Submit & Cancels" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div id="encashdiv<?php echo $fetch->id; ?>" style="display: none;">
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
                                    $slctapnd = mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `cpbg_id`='$fetch->id'");
                                    $count_cpbga = mysqli_num_rows($slctapnd);
                                     if ($count_cpbga > 0) {
                                        while ($fetchbgap = mysqli_fetch_object($slctapnd)) {?>
                                             <input type="hidden" name="secrytpe[]" id="secrytpe" value="<?php echo $fetchbgap->secrytpe; ?>">
                                            <?php if($fetchbgap->secrytpe == 'FD'){?>
                                                <input type="hidden" name="docno_cpbg[]" id="docno_cpbg" value="<?php echo $fetchbgap->fdno_cpbg; ?>">
                                            <?php }elseif($fetchbgap->secrytpe == 'BG'){?>
                                                <input type="hidden" name="docno_cpbg[]" id="docno_cpbg" value="<?php echo $fetchbgap->bgno_cpbg; ?>">
                                            <?php }elseif($fetchbgap->secrytpe == 'TC'){?>
                                                <input type="hidden" name="docno_cpbg[]" id="docno_cpbg" value="<?php echo $fetchbgap->tc_no; ?>">
                                            <?php }elseif($fetchbgap->secrytpe == 'TD'){?>
                                                <input type="hidden" name="docno_cpbg[]" id="docno_cpbg" value="<?php echo $fetchbgap->td_no; ?>">
                                            <?php }elseif($fetchbgap->secrytpe == 'RTGS'){?> 
                                                <input type="hidden" name="docno_cpbg[]" id="docno_cpbg" value="<?php echo $fetchbgap->rtgs_no; ?>">
                                            <?php }elseif($fetchbgap->secrytpe == 'Others'){?>
                                                <input type="hidden" name="docno_cpbg[]" id="docno_cpbg" value="<?php echo $fetchbgap->othr_no; ?>">
                                            <?php }?>
                                <?php } } ?>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="cancl_res">Encashed Reason</label>
                                        <textarea class="form-control" name="cancl_res" id="cancl_res" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Cancel it"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <input type="submit" name="usrencashd" id="usrencashd" value="Submit & Cancel" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
                                </div>
                            </div>
                        </form>
                    </div>
                    <?php } ?>
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
            <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- modal -->
        <div class="modal fade" id="releasemodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Do You Want To Release This Security</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <form method="post" class="forms-sample">
                    <input type="hidden" name="securityid" id="securityid" value="">
                  <div class="form-group">
                    <p>If you want to release this security then please add another security of the same amount for proceed.</p>
                  </div>
                </form>
              </div>
              <div class="modal-footer">
                <a href="add_cpbg.php?id=<?php echo $fetch->id; ?>">Submit</a>
              </div>
            </div>
          </div>
        </div>
        <!-- End -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script>
        <script>
            function releasesinglesec(id,security){
                // var totalamt = $('#totl_amnt').val();
                // var amt = amt;
                // var restamt = parseInt(totalamt) - parseInt(amt);
                // if(confirm('Are you sure you want to remove this record ?'))
                // {
                //     $.ajax({
                //         url:"getajaxfile_dtl.php",
                //         data:{val:val,type:type,parameter:parameter,amt:amt},
                //         type:'POST',
                //         success:function(data) {
                //             if(data == 1){
                //                 alert("Remove Successfully");
                //                 $('#totl_amnt').val(restamt);
                //             }else if(data == 2){
                //                 alert("Please Try Again");
                //             }
                //         }
                //     });
                // }
            }
        </script>
        <script type="text/javascript">
            $("#releasemodal").click(function () {
                var ids = $(this).attr('data-id');
                // $("#idkl").val( ids );
                $('#releasemodal').modal('show');
            });
        </script>
    </body>
</html>