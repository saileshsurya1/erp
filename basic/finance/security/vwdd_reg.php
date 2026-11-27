<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
include "securityfunctions.php";
$db = new securityfunctions($con);
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
?>
<?php require_once '../../new_header.php' ?>
<title>View DD Details: Suryam Group</title>
<?php
$history="-1";
?>

<?php
    if(isset($_POST['ddcncl'])){
        $dd_id= $_GET['id'];
        $cancl_res= mysqli_real_escape_string($con, $_POST['cancl_res']);
        $created_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        //$insrcncel ="INSERT INTO `fin_ddregister_status`(`dd_id`, `enqry_status`, `cncel_resn`, `created_by`, `created_on`, `status`) VALUES ('$dd_id','1','$cancl_res','$created_by','$created_on','1')";
        $updtcnl = mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='10' WHERE `id`='$dd_id'");
        $sqlcnc= mysqli_query($con, $updtcnl);
        if($sqlcnc){
            $insrcncel= mysqli_query($con, "INSERT INTO `fin_dd_enquiry_msgs` (`dd_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$fd_id','10','$cancl_res','livecancel','$created_by','$created_on','1')");
            $msg="DD Register Successfully Cancel";
        }else{
            $msg="Problem Appers During The Cancel";
        }
        echo"<script>";
           echo"document.location='dd_register.php?msg=".$msg."'";
           echo"</script>";
    }
    if(isset($_GET['ddencash'])){
        $dd_id= $_GET['id'];
        $created_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $insrencash = mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='5' WHERE `id`='$dd_id'");
        if($insrencash){
            $insrtfc= mysqli_query($con, "INSERT INTO `fin_dd_enquiry_msgs` (`dd_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$dd_id','5','$cncl_res','encash','$created_by','$created_on','1')");
            $msg="DD Register Successfully Encashed";
        }else{
            $msg="Problem Appers During The Encashed";
        }
        echo"<script>";
        echo"document.location='dd_register.php?msg=".$msg."'";
        echo"</script>";
    }
    if(isset($_GET['dwithdrw'])){
        $dd_id= $_GET['id'];
        $created_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $updtwthd = mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='11' WHERE `id`='$dd_id'");
        if($updtwthd){
            $insrtfc= mysqli_query($con, "INSERT INTO `fin_dd_enquiry_msgs` (`dd_id`, `check_status`, `message`,`type`, `created_by`, `created_on`, `status`) VALUES ('$dd_id','11','$cncl_res','withdraw','$created_by','$created_on','1')");
            $msg="DD Register Successfully Withdraw";
        }else{
            $msg="Problem Appers During The Withdraw";
        }
         echo"<script>";
          echo"document.location='dd_register.php?msg=".$msg."'";
          echo"</script>";
    }  
?>


<?php   
$id=$_GET['id'];

$sql_fetch = mysqli_query($con,"SELECT * FROM `fin_ddtls` WHERE `id`=".$id);

$fetch = mysqli_fetch_object($sql_fetch);

$dd_date = $fetch->dd_date;
$dd_datefomat = getdateformat($con); //D-M-Y
$dd_dt = date($dd_datefomat, strtotime($dd_date));

$ddexp_date = $fetch->ddexpr_date;
$ddexp_datefomat = getdateformat($con); //D-M-Y
$ddexpr_date = date($ddexp_datefomat, strtotime($ddexp_date));

$emp_name = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id` = $fetch->created_by");
$emp_fetch = mysqli_fetch_object($emp_name);
$fullname = $emp_fetch->fullname;
?>

<div id="page-wrapper">
    <div class="row mt-4">
        <div class="col-lg-12 col-md-12 col-sm-3 col-xs-3">
            <h4 class="text-center"> Register DD Details</h4>
        </div>

        <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1 mt-1" style="float:right;">
            <div class="list_icon text-right mt-1">
                <a href="javascript: history.go(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
            </div>
        </div>
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
    </div>
    <!-- /.row -->
    <div class="row">
        <!-- Body Starts Here -->
        <br>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <div class="col-lg-12">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="orgn">Organisation: </label>
                            <?php $slctor= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgns_dd'");
                                       $fetorg= mysqli_fetch_object($slctor);
                                       
                                       echo $fetorg->organisation;
                                       
                                       ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">DD Date:</label>
                            <?php echo $dd_dt; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">DD Exp Date:</label>
                            <?php echo $ddexpr_date; ?>
                        </div>
                    </div>


                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="fno">DD No:</label>
                            <?php echo $fetch->dd_no; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">DD Amount:</label>
                            <?php echo $fetch->dd_amt; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="flrn">Amount In Words:</label>
                            <?php 
                            $amount = amountInWordsINR($fetch->dd_amt);
                            echo $amount." Only /-" ; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">Beneficiary:</label>
                            <?php echo $fetch->benfry_dd; ?>
                        </div>
                    </div>


                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">Payable Branch:</label>
                            <?php echo $fetch->pbranch_dd; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">Account No:</label>
                            <?php echo $fetch->dd_accntno; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="cifno">Bank Name:</label>
                            <?php echo $fetch->dd_banknm; ?>
                        </div>
                    </div>


                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">Bank IFSC:</label>
                            <?php echo $fetch->dd_bnkifsc; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">CIF No/ CRN No:</label>
                            <?php echo $fetch->dd_ciforcrno; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="fmta">Purpose:</label>
                            <?php echo $fetch->purpose_dd; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="flrn">Created By:</label>
                            <?php echo $fullname; ?>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="atch">Attachment:</label>
                            <strong>
                                <?php

                                $supported_image = array(
                                    'gif',
                                    'jpg',
                                    'jpeg',
                                    'png'
                                );

                                $src_file_name = $fetch->dd_attch;
                                $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                if (in_array($ext, $supported_image)) {
                                    echo '<div class="form-group mb-0" id="imgDiv">
                                    <img src="../images/dd_attchm/' . $fetch->dd_attch . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                }else {
                                    echo '<div class="form-group mb-0" id="imgDiv">
                                    <img src="../images/logo2.png" class="thumbnail" alt="Image" width="150" height="100" style="margin:0px">
                                    </div>';
                                }
                                

                            ?>

                            </strong>
                        </div>
                    </div>
                </div>

                <!-- Approval Trail -->
                <?php
                    $fdhistry = mysqli_query($con, "SELECT * FROM `fin_dd_enquiry_msgs` WHERE `dd_id` = $id ORDER BY  `id`  ASC");
                    if (mysqli_num_rows($fdhistry) > 0){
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
                                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseTrial"
                                                class="text-decoration-none"> <i
                                                    class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details
                                                :</a>
                                        </h4>
                                    </div>
                                    <div id="collapseTrial" class="panel-collapse collapse in">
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
                                                            <th class="text-center">IP Address</th>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $i = 1; 
                                                            while ($row = mysqli_fetch_object($fdhistry)) {
                                                                $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->created_by");
                                                                $employee = mysqli_fetch_object($employeeQuery);
                                                        ?>
                                                            <tr>
                                                                <td class="text-center"><?php echo $i; ?></td>
                                                                <td class="text-center"><?php echo $row->remark; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php echo $employee->fullname; ?></td>
                                                                <td class="text-center"><?php echo $row->message; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php echo $row->created_on; ?></td>
                                                                <td class="text-center">
                                                                    <?php echo $row->ip_address; ?></td>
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
                                <div class="panel-heading">
                                </div>
                                <!-- .panel-heading -->
                                <div class="panel-body">
                                    <div class="panel-group" id="accordion">
                                        <div class="panel panel-default">
                                            <div class="panel-heading">
                                                <h4 class="panel-title">
                                                    <a data-toggle="collapse" data-parent="#accordion"
                                                        href="#collapseOne">Register Status</a>
                                                </h4>
                                            </div>
                                            <div id="collapseOne" class="panel-collapse collapse">
                                                <div class="panel-body">
                                                    <div class="col-lg-12">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                            <label style="text-decoration: underline;">Register
                                                                Status:</label>
                                                            <div class="form-group">
                                                                <table class="table table-bordered">
                                                                    <thead>
                                                                        <tr style="color: #900c09;">
                                                                            <th>Status:</th>
                                                                            <th>Reason:</th>
                                                                            <th>Created By:</th>
                                                                            <th>Created On:</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <?php
                                                                     $sqlfchcl= mysqli_query($con, "SELECT * FROM `fin_ddregister_status` WHERE `dd_id`='$fetch->id'");
                                                                     
                                                                     $fetchddrgst = mysqli_fetch_object($sqlfchcl);
                                                                     
                                                                     if(mysqli_num_rows($sqlfchcl) > 0){
                                                                     
                                                                     
                                                                     ?>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td><?php 
                                                                           if($fetchddrgst->enqry_status == 1){ ?>
                                                                                <font color='Red'>
                                                                                    <b><?php echo "Cancel"; ?></b>
                                                                                </font>
                                                                                <?php  } else if($fetchddrgst->enqry_status == 2){ ?>
                                                                                <font color='Red'>
                                                                                    <b><?php echo "Encashed"; ?>
                                                                                    </b>
                                                                                </font>
                                                                                <?php  } else if($fetchddrgst->enqry_status == 3){ ?>
                                                                                <font color='Red'>
                                                                                    <b><?php  echo "Withdraw"; ?>
                                                                                    </b>
                                                                                </font>
                                                                                <?php  }
                                                                              ?>
                                                                            </td>
                                                                            <td><?php
                                                                           if($fetchddrgst->enqry_status == 1){
                                                                           
                                                                           echo $fetchddrgst->cncel_resn;
                                                                           
                                                                           }  ?></td>
                                                                            <td>
                                                                                <?php 
                                                                              $crtby = $fetchddrgst->created_by;
                                                                              
                                                                              $sqlrg= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$crtby'");
                                                                              
                                                                              $fetempd= mysqli_fetch_object($sqlrg);
                                                                              
                                                                              echo $fetempd->fullname;
                                                                              
                                                                                ?>
                                                                            </td>
                                                                            <td><?php echo $fetchddrgst->created_on;  ?>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                    <?php }  else { ?>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td colspan="4" style="text-align: center;">
                                                                                <strong>No Records
                                                                                    Found</strong>
                                                                            </td>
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
                                        <div class="panel panel-default">
                                            <div class="panel-heading">
                                                <h4 class="panel-title">
                                                    <a data-toggle="collapse" data-parent="#accordion"
                                                        href="#collapseTwo">Used Status</a>
                                                </h4>
                                            </div>
                                            <div id="collapseTwo" class="panel-collapse collapse">
                                                <div class="panel-body">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="form-group">
                                                            <label>Used In</label>
                                                            <table class="table table-bordered">
                                                                <thead>
                                                                    <tr style="color: #900c09;">
                                                                        <th>#</th>
                                                                        <th>Date:</th>
                                                                        <th>Used In:</th>
                                                                        <th>Used No.:</th>
                                                                        <th>Status:</th>
                                                                    </tr>
                                                                </thead>
                                                                <?php
                                                                            $sl = 1;
                                                                            
                                                                            $slctbgu = mysqli_query($con, "SELECT * FROM `fin_dd_useddetail` WHERE `dd_id` ='".$fetch->id."' ");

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
                                                                        <td><strong><?php echo $fetchbgap->secrettype; ?></strong>
                                                                        </td>
                                                                        <td><strong><?php echo $fetchbgap->security_no; ?></strong>
                                                                        </td>

                                                                        </td>
                                                                        <td><?php
                                                                           if($fetchbgap->status == 1){
                                                                            echo "Approved";
                                                                            }elseif($fetchbgap->status == 2){
                                                                            echo "Released";
                                                                            }

                                                                           ?></td>
                                                                    </tr>
                                                                </tbody>
                                                                <?php
                                                                          $sl++;
                                                                            }
                                                                           }
                                                                           else { ?>
                                                                <tbody>
                                                                    <tr>
                                                                        <td colspan="7" style="text-align: center;">
                                                                            <strong>No Records
                                                                                Found</strong>
                                                                        </td>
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
                                <!-- .panel-body -->
                            </div>
                            <!-- /.panel -->
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    <!-- /.row -->
                </div>
            </div>

        </div>
    </div>
    <!-- //Body Ends Here -->
    <?php
                    $ddid= $_GET['id'];
                    $slctrfd= mysqli_query($con, "SELECT * FROM `fin_dd_useddetail` WHERE `dd_id`=' $ddid' AND `status`='1'");
                    $cntrfd= mysqli_num_rows($slctrfd);
                    if($fetch->status == 2  && $cntrfd == 0){?>
    <a href="viewdd_reg.php?id=<?php echo $fetch->id; ?>&ddencash" class="btn btn-primary btn-xs" id="ddencash"
        style="margin-right:15px;float: right;">Encashed</a>
    <a href="viewdd_reg.php?id=<?php echo $fetch->id; ?>&dwithdrw" class="btn btn-warning btn-xs" id="dwithdrw"
        style="margin-right:15px;float: right;">Withdraw</a>
    <button type="button" class="btn btn-danger btn-xs" name="ddcancel" id="ddcancel<?php echo $fetch->id; ?>"
        style="margin-right:15px;float: right;">Cancel</button>
    <?php } ?>
    <br><br>
    <script type="text/javascript">
    $(document).ready(function() {
        $('#ddcancel<?php echo $fetch->id; ?>').on('click', function(event) {
            $('#cancldd<?php echo $fetch->id; ?>').toggle('show');
        });
    });
    </script>
    <div id="cancldd<?php echo $fetch->id; ?>" style="display: none;">
        <form method="post" class="forms-sample">
            <div class="row">
                <div class="col-lg-2" style="float: right;">
                    <input type="submit" name="ddcncl" id="ddcncl" value="Submit & Cancel" class="btn btn-danger mr-2"
                        style="margin-top: 40px; font-weight: bolder; ">
                </div>
                <div class="col-lg-6" style="float: right;">
                    <div class="form-group">
                        <label for="cancl_res" style="color: #de140e;">Cancel Reason</label>
                        <textarea class="form-control" name="cancl_res" id="cancl_res" rows="3" style="resize: none;"
                            required placeholder="Mention briefly why you want to Cancel it"></textarea>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
<!-- /.row -->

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