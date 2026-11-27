<?php 
  require_once('../../auth.php');
  require_once('../../config.php');
  include "securityfunctions.php";
    $db = new securityfunctions($con);
    include('../../workflownotif.php');
?>
<?php require_once('../../new_header.php'); ?>
<?php
    $history="-1";
    ?>
<?php
    if(isset($_POST['userapsreturn'])){
        $aps_id= $_GET['id'];
        $cancl_res= mysqli_real_escape_string($con, $_POST['cancl_res']);
        /*$cdate = $_POST['cdate'];*/
        $created_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $insrcncel ="INSERT INTO `fin_aps_enquiry_msgs`(`aps_id`, `message`, `check_status`,`type`,  `created_by`, `created_on`, `status`) VALUES ('$aps_id','$cancl_res','4','return','$created_by','$created_on','1')";
        $sqlcnc= mysqli_query($con, $insrcncel);
        if($sqlcnc){
            $updtcn = mysqli_query($con, "UPDATE `fin_apsdtls` SET `status`='4',`return_date`='$created_on' WHERE `id`='$aps_id'");
            if($updtcn){
                $apsdetail = mysqli_query($con, "SELECT * FROM `fin_apsapndtls` WHERE `aps_id`='".$aps_id."'");
                while($apsdetails = mysqli_fetch_array($apsdetail)){
                    if($apsdetails['secrytpe'] == "FD"){
                        $hdfdno= $apsdetails['docno_emd'];
                        $fdamt = $apsdetails['amtfd_emd'] ;
                        $fdusedamt = $apsdetails['fdamt_usdg'];
                        $slctfdv = mysqli_query($con, "SELECT `remaingfd_amt`,`fd_amt`,`fdusd_amt` FROM `fin_fddtls` WHERE `id`='".$apsdetails['docno_emd']."'");
                        $ftchamt = mysqli_fetch_object($slctfdv);
                        $fdusdamt_exit = $ftchamt->fdusd_amt - $fdusedamt;
                        $remain_amount = $ftchamt->remaingfd_amt + $fdusedamt;
                        $updtfd= mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='".$fdusdamt_exit."',`remaingfd_amt`='".$remain_amount."' WHERE `id`='$hdfdno'");
                    }
                    if($apsdetails['secrytpe'] == "BG"){
                        $hdfdno= $apsdetails['docno_emd'];
                        $updtfd= mysqli_query($con, "UPDATE ` fin_bgdtls` SET 'status' = '2' WHERE `bgdoc_no`='".$hdfdno."'");
                    }
                    if($apsdetails['secrytpe'] == "DD"){
                        $hdfdno= $apsdetails['docno_emd'];
                        $updtfd= mysqli_query($con, "UPDATE ` fin_ddtls` SET 'status' = '2' WHERE `dd_no`='$hdfdno'");
                    }
                    $msg="APS Register Successfully Return";
                }
            }   
        }else{
            $msg="Please try Again";
        }
        echo"<script>";
        echo"document.location='aps_register.php?msg=".$msg."'";
        echo"</script>";
    }
    if(isset($_POST['usrencashd'])){
        $aps_id= $_GET['id'];
        $cancl_res= mysqli_real_escape_string($con, $_POST['cancl_res']);
        $cdate = $_POST['cdate'];
        $created_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $insrcncel ="INSERT INTO `fin_aps_enquiry_msgs`(`aps_id`, `message`, `check_status`,`type`, `created_by`, `created_on`, `status`) VALUES ('$aps_id','$cancl_res','5','encashed','$created_by','$created_on','1')";
        $sqlcnc= mysqli_query($con, $insrcncel);
        if($sqlcnc){
            $updtcn = mysqli_query($con, "UPDATE `fin_apsdtls` SET `status`='5' WHERE `id`='$aps_id'");
            $updtcn = mysqli_query($con, "UPDATE `fin_apsapndtls` SET `status`='2' WHERE `aps_id`='$aps_id'");
            $msg="APS Register Successfully Encashed";
        }else{
            $msg="Please try Again";
        }
        echo"<script>";
        echo"document.location='aps_register.php?msg=".$msg."'";
        echo"</script>";
    }
?>

            <?php   
                $id=$_GET['id'];
                $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_apsdtls` WHERE `id`=".$id);
                $fetch = mysqli_fetch_object($sql_fetch);
            ?>
            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="col-lg-12">
                            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">View Approval APS Details</h3>
                        </div>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
                <div class="row">
                    <!-- Body Starts Here -->    
                    <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
                    <span style="float:right;">
                        <a href="aps_register.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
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
                                                <label for="pdt">Prepared Date & Time:</label>
                                                <?php echo $fetch->created_on; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="famt">Amount</label>
                                                <?php echo $fetch->aps_amnt; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="dept">Department:</label>
                                                <?php 
                                                $getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$fetch->dept_aps'");
                                                $getnmdprts = mysqli_fetch_object($getdpr);
                                                echo $getnmdprts->department;?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="stat">State:</label>
                                                <?php  
                                                    $fthqry = mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `status`='1' AND `id`='$fetch->state_aps'");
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
                                                                                    <th>Security Amount</th>
                                                                                    <th>Amount Used</th>
                                                                                    <!-- <th>Action</th>   -->         
                                                                                </tr>
                                                                            </thead>
                                                                            <?php
                                                                                $sl = 1;
                                                                                $slctapnd = mysqli_query($con, "SELECT * FROM `fin_apsapndtls` WHERE `aps_id`='$fetch->id'");
                                                                                $count_cpbg = mysqli_num_rows($slctapnd);
                                                                                if ($count_cpbg > 0) {
                                                                                    while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
                                                                                        if($fetchbgap->secrytpe =='FD'){
                                                                                            $getdpr = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fetchbgap->docno_emd'");
                                                                                            $getnmdprts = mysqli_fetch_object($getdpr);
                                                                                            $accno = $getnmdprts->fd_no;
                                                                                            $usedammount = $fetchbgap->fdamt_usdg;
                                                                                        }elseif($fetchbgap->secrytpe =='BG'){
                                                                                            $getdpr = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$fetchbgap->docno_emd'");
                                                                                            $getnmdprts = mysqli_fetch_object($getdpr);
                                                                                            $accno = $getnmdprts->bgdoc_no;
                                                                                            $usedammount = $fetchbgap->amtfd_emd;
                                                                                        }elseif($fetchbgap->secrytpe =='DD'){
                                                                                            $getdpr = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$fetchbgap->docno_emd'");
                                                                                            $getnmdprts = mysqli_fetch_object($getdpr);
                                                                                            $accno = $getnmdprts->dd_no;
                                                                                            $usedammount = $fetchbgap->amtfd_emd;
                                                                                        }elseif($fetchbgap->secrytpe =='TD' || $fetchbgap->secrytpe =='TC' || $fetchbgap->secrytpe =='RTGS' || $fetchbgap->secrytpe =='Others'){
                                                                                            $accno = $fetchbgap->docno_emd;
                                                                                            $usedammount = $fetchbgap->amtfd_emd;
                                                                                        }
                                                                                        $ammount = $fetchbgap->amtfd_emd;
                                                                                        
                                                                                ?>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td><?php echo $sl; ?></td>
                                                                                    <td><?php  echo $fetchbgap->secrytpe; ?></td>
                                                                                    <td><?php echo $accno; ?></td>
                                                                                    <td><?php echo $ammount;?></td>
                                                                                    <td><?php echo $usedammount;?></td>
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
                        </div>
                        <?php
                            if($fetch->status == 1 && $fetch->status != 4 && $fetch->status != 5 ){?>
                        <button type="button" class="btn btn-warning btn-xs" name="apsencash" id="apsencash<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Encashed</button>
                        <button type="button" class="btn btn-danger btn-xs" name="apsreturn" id="apsreturn<?php echo $fetch->id; ?>" style="margin-right:15px;float: right;">Return</button>
                        <?php } ?>
                        <script type="text/javascript">
                            $(document).ready(function(){
                              $('#apsreturn<?php echo $fetch->id; ?>').on('click', function(event) {
                                $('#encashdiv<?php echo $fetch->id; ?>').hide();
                                $('#returndiv<?php echo $fetch->id; ?>').toggle('show');
                            
                              });
                            });
                        </script>
                        <script type="text/javascript">
                            $(document).ready(function(){
                              $('#apsencash<?php echo $fetch->id; ?>').on('click', function(event) {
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
                        if($fetch->status == 1 && $fetch->status != 4 && $fetch->status != 5 ){
                        
                         ?>    
                    <div id="returndiv<?php echo $fetch->id; ?>" style="display: none;">
                        <form method="post" class="forms-sample">
                            <div class="row"><!-- 
                                <div class="col-lg-2" style="margin-left: 270px;">
                                    <div class="form-group">
                                        <label for="cdate">Date</label>
                                        <div class='input-group date' id='datetimepicker4<?php //echo $fetch->id; ?>'>
                                            <input type="text" name="cdate" id="cdate" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off">
                                            <span class="input-group-addon">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div> -->
                                <?php 
                                    $slctapnd = mysqli_query($con, "SELECT * FROM `fin_apsapndtls` WHERE `aps_id`='$fetch->id'");
                                    $count_cpbga = mysqli_num_rows($slctapnd);
                                     if ($count_cpbga > 0) {
                                        while ($fetchbgap = mysqli_fetch_object($slctapnd)) {?>
                                             <input type="hidden" name="secrytpe[]" id="secrytpe" value="<?php echo $fetchbgap->secrytpe; ?>">
                                            <input type="hidden" name="docno[]" id="docno" value="<?php echo $fetchbgap->docno; ?>">
                                            <input type="hidden" name="amtfd[]" id="amtfd" value="<?php echo $fetchbgap->amtfd; ?>">
                                <?php } } ?>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="cancl_res">Return Reason</label>
                                        <textarea class="form-control" name="cancl_res" id="cancl_res" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Cancel it"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <input type="submit" name="userapsreturn" id="userapsreturn" value="Submit & Cancels" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div id="encashdiv<?php echo $fetch->id; ?>" style="display: none;">
                        <form method="post" class="forms-sample">
                            <div class="row">
                                <!-- <div class="col-lg-2" style="margin-left: 270px;">
                                    <div class="form-group">
                                        <label for="cdate">Date</label>
                                        <div class='input-group date' id='datetimepicker4<?php //echo $fetch->id; ?>'>
                                            <input type="text" name="cdate" id="cdate" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off">
                                            <span class="input-group-addon">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div> -->
                                <?php 
                                    $slctapnd = mysqli_query($con, "SELECT * FROM `fin_apsapndtls` WHERE `aps_id`='$fetch->id'");
                                    $count_cpbga = mysqli_num_rows($slctapnd);
                                     if ($count_cpbga > 0) {
                                        while ($fetchbgap = mysqli_fetch_object($slctapnd)) {?>
                                             <input type="hidden" name="secrytpe[]" id="secrytpe" value="<?php echo $fetchbgap->secrytpe; ?>">
                                            <input type="hidden" name="docno[]" id="docno" value="<?php echo $fetchbgap->docno; ?>">
                                <?php } } ?>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="cancl_res">Encashed Reason</label>
                                        <textarea class="form-control" name="cancl_res" id="cancl_res" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Encash it"></textarea>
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
            <?php require_once('../../new_footer.php'); ?>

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
                <a href="add_aps.php?id=<?php echo $fetch->id; ?>">Submit</a>
              </div>
            </div>
          </div>
        </div>
        <!-- End -->

        <script type="text/javascript">
            $("#releasemodal").click(function () {
                var ids = $(this).attr('data-id');
                $('#releasemodal').modal('show');
            });
        </script>
