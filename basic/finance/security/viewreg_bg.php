<?php 
  require_once('../../auth.php');
  require_once('../../config.php');
  include "securityfunctions.php";
  include('../../approvalmatrixfunction.php');
    $db = new securityfunctions($con);
    include('../../workflownotif.php');
?>
<?php require_once '../../new_header.php' ?>
<title>View BG Register: Suryam Group</title>

<?php
   //cancel after approval
   if(isset($_POST['usrbgcncl'])){
   $bg_id= $_GET['id'];
   $cancl_res= mysqli_real_escape_string($con, $_POST['cancl_res']);
   $cdate = $_POST['cdate'];
   $created_by= $_SESSION['ERP_SESS_ID'];
   $created_on= date('Y-m-d H:i:s');
     $updtfcb= mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='10' WHERE `id`='$bg_id'"); // fcancel after live
     $updtfemd= mysqli_query($con, "UPDATE `fin_bgapndtls` SET `status`='0' WHERE `bg_id`='$bg_id'");
     $selectFdtails = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE `bg_id`='$bg_id' ORDER BY `id`  DESC");
     while($rmftchobj = mysqli_fetch_object($selectFdtails)) {
         $secrytpe=$rmftchobj->secrytpe;
         $fdno_used_in_emd=$rmftchobj->document_number;//security id
         $fdamt_usdg_in_emd=$rmftchobj->amount_used;//Security amo
         if($secrytpe == 'FD'){
            $updtfded= mysqli_query($con, "UPDATE `fin_fd_useddetail` SET `status`='2' WHERE `fd_id`='".$fdno_used_in_emd."' AND `securityid` = '".$bg_id."'");
            if($updtfded){
               $slctqrmn = mysqli_query($con, "SELECT SUM(fd_usedamt) as fd_usedamt,`fd_amount` FROM `fin_fd_useddetail` WHERE `fd_id`='$fdno_used_in_emd' AND `securityid` = '".$bg_id."' AND `status` = '2'");
               $rmnvl = mysqli_fetch_object($slctqrmn);
               $fddetaisl= mysqli_query($con, "SELECT *  FROM `fin_fddtls` WHERE `id`='$fdno_used_in_emd'");
               $fdid = mysqli_fetch_object($fddetaisl);
               $fdusdamt = $fdid->fdusd_amt - $rmnvl->fd_usedamt;
               $strrmn = $fdid->remaingfd_amt + $rmnvl->fd_usedamt ;
               $updtfde= mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='".$fdusdamt."',`remaingfd_amt`='$strrmn' WHERE `id`='$fdno_used_in_emd'");
               /* notification for fd*/
               $last_id = $fdid->id;
               $bgdetaisl= mysqli_query($con, "SELECT *  FROM `fin_bgdtls` WHERE `id`='$bg_id'");
               $bgid = mysqli_fetch_object($bgdetaisl);
               $notificationmsg = "FD Number :". $fdid->fd_no." Used Under BG Document : ".$bgid->bgdoc_no." was now released";
               sendWfnotification($con,$notificationmsg,$last_id,"FD",'','',$fdid->created_by,"finance/security/allfd.php",$created_by);
               /* notification for bg*/
               $notificationmsg2 = $bgid->bg_bnknm." BG Number : ".$bgid->bgdoc_no."  of Rs ".$bgid->bg_amnt." has been Cancelled after during live by ".$_SESSION['ERP_SESS_FULLNAME'];
               sendWfnotification($con,$notificationmsg2,$bgid->id,"BG",'','',$bgid->created_by,"finance/security/allbg.php",$created_by);
               /* end */
            }
         }
         if($updtfcb){
        $insrtfc= mysqli_query($con, "INSERT INTO `fin_bg_enquiry_msgs` (`bg_id`, `check_status`, `message`,'', `created_by`, `created_on`, `status`) VALUES ('$bg_id','10','$cancl_res','$created_by','$created_on','1')");
         $msg= "BG Cancel Successfully after live";
        }else{
          $msg= "BG First Stage Not Cancel Successfully";
        }
        echo"<script>";
        echo"document.location='allbg.php?msg=".$msg."'";
        echo"</script>";
     }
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
      $ip_address = $_SERVER['REMOTE_ADDR'];
      $updtcn = mysqli_query($con, "UPDATE `fin_bgdtls` SET `bg_encashed`='5' WHERE `id`='$bg_id'");
      if($updtcn){
         $insrcncel= mysqli_query($con, "INSERT INTO `fin_bg_enquiry_msgs` (`bg_id`, `bg_status`, `message`,`remarks`,`encashed_date`, `created_by`, `created_on`, `ip_address`,`stage_no`) VALUES ('$bg_id','5','$enchs_res','Encashed','$encashdt','$created_by','$created_on','$ip_address','11')");
         $sqlcnc= mysqli_query($con, $insrcncel);
            $msg="BG Register Successfully Encashed";
            $_SESSION['msg'] = $msg;
      }else{
            $existmsg="Please try Again";
            $_SESSION['existmsg'] = $existmsg;
      }
        echo"<script>";
        echo"document.location='bg_register.php'";
        echo"</script>";
   
   }
?>
<?php
    $history="-1";
?>



<?php   
    $id=$_GET['id'];
    $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_bgdtls` WHERE `id`=".$id);
    $fetch = mysqli_fetch_object($sql_fetch);
?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <h4 class="alert-success fw-bolder p-3 text-center">BG Register
                <span class="float-right list_icon mt-1">
                    <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                </span>
            </h4>
        </div>
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
    </div>
    <!-- /.row -->
    <div class="row">
        <!-- Body Starts Here -->
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-left:5px">
                <h5 class="fw-bolder">Basic:</h5>
                <div class="row mt-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="orgn">Organisation: </label>
                            <?php $slctor = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                 $fetorg = mysqli_fetch_object($slctor);
                                 echo $fetorg->organisation;
                                 ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="preby">Prepared By:</label>
                            <?php
                                 $emps = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                 $fetche = mysqli_fetch_object($emps);
                                 echo $fetche->fullname;
                                 ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="pdt">Prepared Date:</label>
                            <?php
                                 $dt1 = $fetch->created_on;
                                 $datefomat = getdateformat($con); //D-M-Y
                                 $dts3 = date($datefomat, strtotime($dt1));
                                 echo $dts3;
                                 ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="docno">Doc No.:</label>
                            <?php echo $fetch->bgdoc_no; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <div class="form-group">
                                <label for="wndat">BG Date:</label>
                                <?php
                                       $dt1 = $fetch->bgd_dt;
                                       $datefomat = getdateformat($con); //D-M-Y
                                       $dts4 = date($datefomat, strtotime($dt1));
                                       echo $dts4;
                                       ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="expdt">Expiry Date:</label>
                            <?php
                                 $dt1 = $fetch->bgexpr_dt;
                                 $datefomat = getdateformat($con); //D-M-Y
                                 $dts2 = date($datefomat, strtotime($dt1));
                                 echo $dts2;
                                 ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="expdt">Sanction ID:</label>
                            <?php echo $fetch->sanction_name; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">Bank Name:</label>
                            <?php echo $fetch->bg_bnknm; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">Amount</label>
                            <?php echo $fetch->bg_amnt; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="flrn">Amount In Words:</label>
                            <?php 
                              $amount = amountInWordsINR($fetch->bg_amnt);
                              echo $amount." Only /-" ; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="dept">Department:</label>
                            <?php echo $fetch->dept_bg; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="isud">Issued To:</label>
                            <?php echo $fetch->isuedto; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="stat">State:</label>
                            <?php
                                 $fthqry = mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `status`='1' AND `id`='$fetch->state_bg'");
                                 $fetcbgs = mysqli_fetch_object($fthqry);
                                 echo $fetcbgs->sname;
                                 ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="prps">Purpose:</label>
                            <?php echo $fetch->purpose_bg; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="prps">In Favour Of:</label>
                            <?php echo $fetch->in_favour_of; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="prps">Claim Date:</label>
                            <?php
                                 $dt1 = $fetch->bgclaim_dt;
                                 $datefomat = getdateformat($con); //D-M-Y
                                 $dts1 = date($datefomat, strtotime($dt1));
                                 echo $dts1; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="atch">Attachment:</label>
                            <div class="form-group mb-0" id="imgDiv">
                                <?php
                                       $supported_image = array('gif', 'jpg', 'jpeg', 'png');
                                       $src_file_name = $fetch->bg_attch;
                                       $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                       if (in_array($ext, $supported_image)) {
                                          echo '<div class="form-group mb-0" id="imgDiv"><img src="../uploads/' . $fetch->bg_attch . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                       } else {
                                          echo '<a href="../uploads/' . $fetch->bg_attch . '" target="_blank" style="color:blue">' . basename($fetch->bg_attch) . '</a>';
                                       }
                                       ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder">Other Attachment</strong></h5>
                        <?php
                              $bg_id = $fetch->id;
                              $attachother = mysqli_query($con, "SELECT `id`,`attach_file`,`bg_id` FROM `fin_bgapndtls` WHERE `bg_id` = $bg_id ORDER BY `id` ");
                              while ($fthother = mysqli_fetch_object($attachother)) {
                              ?>
                        <div class="form-group">
                            <div class="form-group mb-0" id="imgDiv">
                                <?php
                                          $supported_image = array('gif', 'jpg', 'jpeg', 'png');
                                          $src_file_name = $fthother->attach_file;
                                          $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                          if (in_array($ext, $supported_image)) {
                                             echo '<div class="form-group mb-0" id="imgDiv"><img src="../uploads/' . $fthother->attach_file . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                          } else {
                                             echo '<a href="../uploads/' . $fthother->attach_file . '" target="_blank" style="color:blue">' . basename($fthother->attach_file) . '</a>';
                                          }
                                          ?>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>

            </div>

            <?php
                $bghistry = mysqli_query($con, "SELECT x.`id`, x.`bg_id`, x.`remarks`, x.`message`, x.`created_on`, x.`ip_address`, y.`fullname` FROM `fin_bg_enquiry_msgs` x, `mstr_emp` y WHERE `bg_id` = $id AND x.`created_by`=y.`id` ORDER BY  `id`  ASC");
                if (mysqli_num_rows($bghistry) > 0){
            ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">Approval Trail:</h5>
                    </div>
                    <div class="panel-body">
                        <div class="panel-group" id="accordion">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                                            class="text-decoration-none"> <i
                                                class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details
                                            :</a>
                                    </h4>
                                </div>
                                <div id="collapseOne" class="panel-collapse collapse in">
                                    <div class="panel-body">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover">
                                                    <thead class="bg-success">
                                                        <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                        <th class="text-center">Status</th>
                                                        <th class="text-center">Action By</th>
                                                        <th class="text-center">Message</th>
                                                        <th class="text-center">Trail Date</th>
                                                        <th class="text-center">Ip Address</th>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                            $i = 1; 
                                                            while ($row = mysqli_fetch_object($bghistry)) {
                                                                $dt1 = $row->created_on;
                                                                $datefomat = getdateformat($con); //D-M-Y
                                                                $dts = date($datefomat, strtotime($dt1));
                                                                $dtntm = explode(" ", $dt1);
                                                            ?>
                                                        <tr>
                                                            <td class="text-center"><?php echo $i; ?></td>
                                                            <td class="text-center"><?php echo $row->remarks; ?></td>
                                                            <td class="text-center"><?php echo $row->message; ?></td>
                                                            <td class="text-center"><?php echo $row->fullname; ?></td>
                                                            <td><?php echo $dts . " " . $dtntm[1]; ?></td>
                                                            <td class="text-center"><?php echo $row->ip_address; ?></td>
                                                        </tr>
                                                        <?php
                                                                $i++;
                                                            }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>

            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading bg-dark">
                                <h5 class="fw-bolder m-0">Status:</h5>
                            </div>
                            <!-- .panel-heading -->
                            <div class="panel-body">
                                <div class="panel-group" id="accordion">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion"
                                                    href="#collapseTwo">Used Details</a>
                                            </h4>
                                        </div>
                                        <div id="collapseTwo" class="panel-collapse collapse">
                                            <div class="panel-body">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label>Used In</label>
                                                        <table class="table table-striped table-bordered table-hover">
                                                            <thead class="bg-dark">
                                                                <tr>
                                                                    <th>Sl No</th>
                                                                    <th>Security Type</th>
                                                                    <th>Document No.</th>
                                                                    <th>Amount</th>
                                                                    <th>Amount Used</th>
                                                                </tr>
                                                            </thead>
                                                            <?php
                                                            $sl = 1;
                                                            $slctapnd = mysqli_query($con, "SELECT `id`, `bg_id`, `secrytpe`, `document_number`, `fd_amount`, `amount_used` FROM `fin_bgapndtls` WHERE `bg_id`='$fetch->id'");
                                                            $count_bga = mysqli_num_rows($slctapnd);
                                                            if ($count_bga > 0) {
                                                               while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
                                                                     if ($fetchbgap->secrytpe == "FD") {
                                                                        $fin_fddDetails = mysqli_query($con, "SELECT `id`, `fd_no`, `fd_amt`, `remaingfd_amt` FROM `fin_fddtls` WHERE `id` = '$fetchbgap->document_number'");
                                                                        $fetchfdDetails = mysqli_fetch_object($fin_fddDetails);
                                                                        $docnum = $fetchfdDetails->fd_no;
                                                                        $amount = $fetchfdDetails->fd_amt;
                                                                        $remaingamt = $fetchfdDetails->remaingfd_amt;
                                                                     } else {
                                                                        $docnum = $fetchbgap->document_number;
                                                                        $amount = $fetchbgap->amount_used;
                                                                        $remaingamt = '0.00';
                                                                     }
                                                            ?>
                                                            <tbody>
                                                                <tr>
                                                                    <td><?php echo $sl; ?></td>
                                                                    <td><?php echo $fetchbgap->secrytpe; ?></td>
                                                                    <td><?php echo $docnum; ?></td>
                                                                    <td><?php echo $amount; ?></td>
                                                                    <td><?php echo $fetchbgap->amount_used; ?></td>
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
                                                            <input type="text" name="tol"
                                                                value="<?php echo $fetch->totl_amnt; ?>"
                                                                class="form-control" readonly>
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

            <?php
                  $tdatel= date('Y-m-d');
                  if($fetch->status == 1 && $fetch->bg_encashed != 5){?>
                           <button type="button" class="btn btn-warning btn-xs" name="bgencash" id="bgencash<?php echo $fetch->id; ?>"
                           style="margin-right:15px;float: right;">Encashed</button>
                     <!-- <button type="button" class="btn btn-success btn-xs" name="bgrenew" id="bgrenew<?php //echo $fetch->id; ?>" style="margin-right:15px;float: right;">Renew</button> -->
                     <!-- <button type="button" class="btn btn-danger btn-xs" name="bgcancel" id="bgcancel<?php echo $fetch->id; ?>"
                     style="margin-right:15px;float: right;">Cancel</button> -->
                  <?php } ?>
            <script type="text/javascript">
               $(document).ready(function() {
                  $('#bgcancel<?php echo $fetch->id; ?>').on('click', function(event) {
                     $('#renewbg<?php echo $fetch->id; ?>,#bgersn<?php echo $fetch->id; ?>').hide();
                     $('#canclbg<?php echo $fetch->id; ?>').toggle('show');

                  });
               });
            </script>
            <script type="text/javascript">
               $(document).ready(function() {
                  $('#bgrenew<?php echo $fetch->id; ?>').on('click', function(event) {
                     $('#canclbg<?php echo $fetch->id; ?>,#bgersn<?php echo $fetch->id; ?>').hide();

                     $('#renewbg<?php echo $fetch->id; ?>').toggle('show');

                  });
               });
            </script>
            <script type="text/javascript">
               $(document).ready(function() {
                  $('#bgencash<?php echo $fetch->id; ?>').on('click', function(event) {
                     $('#canclbg<?php echo $fetch->id; ?>,#renewbg<?php echo $fetch->id; ?>').hide();
                     $('#bgersn<?php echo $fetch->id; ?>').toggle('show');
                  });
               });
            </script>
            <script type="text/javascript">
               $(function() {
                  $('#datetimepicker<?php echo $fetch->id; ?>,#datetimepicker2<?php echo $fetch->id; ?>,#datetimepicker3<?php echo $fetch->id; ?>,#datetimepicker4<?php echo $fetch->id; ?>')
                     .datetimepicker({
                           format: 'YYYY-MM-DD',
                     });
               });
            </script>
            <script type="text/javascript">
            function dayDR() {
                // alert('hi');
                var iTime = document.getElementById('startbgdat').value; // FD Date
                var oTime = document.getElementById('expbgdat').value; // FD Expiry  Date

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
        <!-- Body Ends Here -->
        <?php
         if($fetch->status == 1 && $fetch->bg_encashed != 5){
        ?>
        <div id="canclbg<?php echo $fetch->id; ?>" style="display: none;">
            <form method="post" class="forms-sample">
                <div class="row">
                    <div class="col-lg-2" style="margin-left: 270px;">
                        <div class="form-group">
                            <label for="cdate">Date</label>
                            <div class='input-group date' id='datetimepicker4<?php echo $fetch->id; ?>'>
                                <input type="text" name="cdate" id="cdate" class="form-control" placeholder="YYYY-MM-DD"
                                    autocomplete="off">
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
                    <input type="hidden" name="actuavlamt[]" id="actuavlamt"
                        value="<?php echo $fetchbgap->avl_remnfd_amt; ?>">
                    <input type="hidden" name="rmn_amn[]" id="rmn_amn" value="<?php echo $fetchbgap->ramtfd_bg ;?>">
                    <?php } } ?>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="cancl_res">Cancel Reason</label>
                            <textarea class="form-control" name="cancl_res" id="cancl_res" rows="3"
                                style="resize: none;" required
                                placeholder="Mention briefly why you want to Cancel it"></textarea>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <input type="submit" name="usrbgcncl" id="usrbgcncl" value="Submit & Cancel"
                            class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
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
                            <input type="hidden" name="actexpbgdt" id="actexpbgdt"
                                value="<?php echo $fetch->bgexpr_dt; ?>">
                            <label for="startbgdat">Renew Date</label>
                            <div class='input-group date' id='datetimepicker<?php echo $fetch->id; ?>'>
                                <input type="text" name="startbgdat" id="startbgdat" class="form-control"
                                    placeholder="YYYY-MM-DD" onblur="dayDR();" autocomplete="off">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="form-group">
                            <label for="expbgdat">Extension Data</label>
                            <div class='input-group date' id='datetimepicker2<?php echo $fetch->id; ?>'>
                                <input type="text" name="expbgdat" id="expbgdat" class="form-control"
                                    placeholder="YYYY-MM-DD" onblur="dayDR();" autocomplete="off">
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
                            <textarea class="form-control" name="renew_res" id="renew_res" rows="3"
                                style="resize: none;" required
                                placeholder="Mention briefly why you want to Renew it"></textarea>
                        </div>
                    </div>
                    <?php 
                           $slctapnd = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE `secrytpe`='FD' AND `bg_id`='$fetch->id'");
                           
                            $count_bga = mysqli_num_rows($slctapnd);
                           
                            if ($count_bga > 0) {
                           
                               while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
                           
                              
                           ?>
                    <input type="hidden" name="fdusdno[]" id="fdusdno" value="<?php echo $fetchbgap->fdno_bg; ?>">
                      <!-- <input type="hidden" name=""> -->
                    <?php } } ?>
                    <div class="col-lg-1">
                        <input type="submit" name="usrenew" id="usrenew" value="Submit & Renew"
                            class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder; ">
                    </div>
                </div>
            </form>
        </div>
        <div id="bgersn<?php echo $fetch->id; ?>" style="display: none;">
            <form method="post" class="forms-sample" id="en_form">
                <div class="row">
                    <div class="col-lg-2" style="margin-left: 270px;">
                        <div class="form-group">
                            <label for="edate">Date</label>
                            <div class='input-group date' id='datetimepicker3<?php echo $fetch->id; ?>'>
                                <input type="text" name="edate" id="edate" class="form-control" placeholder="YYYY-MM-DD"
                                    autocomplete="off" required>
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                            <span class="error-message"
                                id="en_dt"
                                style="color: red; display: none;">Please enter a message.
                            </span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="enchs_res">Encashed Message</label>
                            <textarea class="form-control" name="enchs_res" id="enchs_res" rows="3"
                                style="resize: none;" required
                                placeholder="Mention briefly why you want to Encashed it"></textarea>

                        </div>
                        <span class="error-message"
                        id="en_msg"
                        style="color: red; display: none;">Please enter a message.
                        </span>
                    </div>
                    <div class="col-lg-1">
                        <input type="submit" name="usrencashd" id="usrencashd" value="Submit & Encashed"
                            class="btn btn-warning mr-2" style="margin-top: 40px; font-weight: bolder; ">
                    </div>

                </div>
            </form>
        </div>
        <?php } ?>
    </div>
    <!-- /.row -->
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
</div>
<script>
$(document).ready(function() {
    ezoom.onInit($('#imgDiv img'), {
        hideControlBtn: false,
        onClose: function(result) {
            console.log(result);
        },
        onRotate: function(result) {
            console.log(result);
        },
    });

    en_form = $("#en_form");

    en_form.submit(function() {
        var en_msg = $('#enchs_res').val();
        var en_dt = $('#edate').val();
        if(en_dt == ''){
            $('#en_dt').css('display','block');
        }
        if(en_msg == ''){
            $('#en_msg').css('display','block');
        }
    })
    
});

</script>
<?php

function numToWordsRec($number) {
    $words = array(
        0 => 'Zero', 1 => 'One', 2 => 'Two',
        3 => 'Three', 4 => 'Four', 5 => 'Five',
        6 => 'Six', 7 => 'Seven', 8 => 'Eight',
        9 => 'Nine', 10 => 'Ten', 11 => 'Eleven',
        12 => 'Twelve', 13 => 'Thirteen', 
        14 => 'Fourteen', 15 => 'Fifteen',
        16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
        19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
        40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
        70 => 'Seventy', 80 => 'Eighty',
        90 => 'Ninety'
    );

    if ($number < 20) {
        return $words[$number];
    }

    if ($number < 100) {
        return $words[10 * floor($number / 10)] .
               ($number % 10 > 0 ? ' ' . $words[$number % 10] : '');
    }

    if ($number < 1000) {
        return $words[floor($number / 100)] . ' Hundred' 
               . ($number % 100 > 0 ? ' ' . numToWordsRec($number % 100) : '');
    }

    if ($number < 100000) { // Less than 1 lakh
        return numToWordsRec(floor($number / 1000)) .
               ' Thousand' . ($number % 1000 > 0 ? ' ' . numToWordsRec($number % 1000) : '');
    }

    if ($number < 10000000) { // Less than 1 crore
        return numToWordsRec(floor($number / 100000)) .
               ' Lakh' . ($number % 100000 > 0 ? ' ' . numToWordsRec($number % 100000) : '');
    }

    return numToWordsRec(floor($number / 10000000)) .
           ' Crore' . ($number % 10000000 > 0 ? ' ' . numToWordsRec($number % 10000000) : '');
}

function amountInWordsINR($amount) {
    $amount_parts = explode('.', number_format($amount, 2, '.', ''));
    $rupees = (int)$amount_parts[0];
    $paisa = (int)$amount_parts[1];

    $rupees_part = numToWordsRec($rupees) . ' Rupees';
    $paisa_part = '';

    if ($paisa > 0) {
        $paisa_part = ' and ' . numToWordsRec($paisa) . ' Paisa';
    }

    return $rupees_part . $paisa_part;
}


?>
