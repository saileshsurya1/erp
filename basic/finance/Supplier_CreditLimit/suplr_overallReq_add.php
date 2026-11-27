<?php 
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../workflownotif.php');  // Workflow Notification 
    include_once('../../approvalmatrixfunction.php'); /// dynamic approval
    require_once('../../new_header.php'); //-  for header
    date_default_timezone_set("Asia/Calcutta"); //- for time zone
?>
    <title><?php if(isset($_GET['id'])) { echo "Update Supplier Overall Credit Limit "; } else { echo "Add Supplier Overall Credit Limit " ;} ?>: Suryam Group</title>
<?php
    /*if(isset($_POST['crdtsbmt'])) // Add query
    {

            $created_on = date('Y-m-d H:i:s');
            $random = date("Ymdhis");
            $suplr_id = $_POST['suplr_id'];
            $po_no = $_POST['po_no'];
            $po_value = $_POST['po_value'];
            $suplr_credit_prcnt = $_POST['suplr_credit_prcnt'];
            // $suplr_amount = "";
            $gst_amount = $_POST['gst_amount'];
            $suplr_amount = $_POST['suplr_amount'];
            $created_by=$_SESSION['ERP_SESS_ID'];
           // $messageoverall=  $_POST['messageoverall'];
            $mymessage=  $_POST['mymessage'];
            
            $qryvndrr = mysqli_query($con,"INSERT INTO `prj_credit_lmt_suplr` (`credit_type`,`unique_id`,`suplr_id`,`po_no`,`po_value`,`suplr_credit_prcnt`,`suplr_amount`,`created_on`,`status`,`created_by`,`mymessage`) VALUES ('Overalllimt','$random','$suplr_id','$po_no','$po_value','$suplr_credit_prcnt','$suplr_amount','$created_on','1','$created_by','$mymessage')");
              $last_id = mysqli_insert_id($con);
              $fetch1 = mysqli_query($con,"SELECT * FROM `prj_supplier` where `id`=".$suplr_id);
              $get_res1 = mysqli_fetch_object($fetch1);
              $res=$get_res1->supplier_name;
              $squeryl = mysqli_query($con,"INSERT INTO `prj_credit_lmt_suplr_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`) VALUES ('$last_id','$mymessage','$created_by','$created_on','0')");
              $frstapprvr ="82";
              $status_type = "Added";
              $notmsg = " Credit Limit For Supplier" . $res . " Added By ".$_SESSION['ERP_SESS_FULLNAME'] ." is Pending For First Stage Approval ";
     sendWfnotification($con,$notmsg,$last_id,"Supplier Credit Limit",$res,"",$frstapprvr,"finance/vw_credit_limit_req_overall_splr.php",$created_by);
          
         if($qryvndr){
                $msg = "Supplier Credit Limit Generated Successfully.";
                echo '<script>location.href="vw_credit_limit_req_suplir.php"</script>';
                // include_once('Telegram/server/CrdtLmtTlgrm.php'); // Telegram Notification
            }
            else{
            echo '<script>location.href="vw_credit_limit_req_overall_splr.php"</script>';   
            }
        }*/
?>

    <?php
    $menulink_url = 'finance/Supplier_CreditLimit/suplr_overall_apvrlist.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id

    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $deptid = getdeptid($con,$sessionid); //- department id

    //-- query add --
    if (isset($_POST['addsbmt'])) {  
        $unique_id = date("Ymdhis");
        $suplr_id = $_POST['suplr_id'];
        //- from date
        $fromdt = $_POST['fromdt'];
        //- expire end date

        $end_date =$_POST['todt_Expdt'];

        $suplr_amount = $_POST['suplr_amount'];
        $mymessage=  $_POST['mymessage'];

        $activeDatesCount = 0;
        $today = strtotime(date('Y-m-d'));

        $status = 1;
        $approve_status = 0;
        $stage_no = 0;
        $approved_by = 0;
        $remark = "Request Raised";
        $histry_msg= "Supplier Credit Limit Added Successfully";
        $testExit = mysqli_query($con, "SELECT id FROM `prj_credit_lmt_suplr` WHERE `suplr_id`='$suplr_id' and `approve_status` IN ('0','2')");

        //$testExit = mysqli_query($con, "SELECT todt_Expdt FROM `prj_credit_lmt_suplr` WHERE `suplr_id`=$suplr_id AND second_is_approve ='1'");
        // while ($row = mysqli_fetch_object($testExit)) {
        //     $todt_Expdt = strtotime($row->todt_Expdt);

        //     if ($todt_Expdt >= $today) {
        //         $activeDatesCount++;
        //     }
        // }
        $activeDatesCount = mysqli_num_rows($testExit);
        if ($activeDatesCount > 0) {
            echo "<script>alert('You have Already Same Supplier In Pending, You Can Not add  More.')</script>";
            echo "<script>window.location.href = 'suplr_overall_reqlist.php';</script>";
            echo exit;
        }else{

            $qryvndrr = mysqli_query($con,"INSERT INTO `prj_credit_lmt_suplr` (`credit_type`, `unique_id`, `suplr_id`,`fromdt`, `todt_Expdt`, `suplr_amount`, `mymessage`, `created_on`, `created_by`, `status`, `approve_status`, `stage_no`, `approved_by`) VALUES ('Overalllimt','$unique_id','$suplr_id','$fromdt','$end_date','$suplr_amount','$mymessage','$created_on','$sessionid','$status','$approve_status','$stage_no','$approved_by')");

            $last_id = mysqli_insert_id($con);

            $gry_histry = mysqli_query($con, "INSERT INTO `prj_credit_lmt_suplr_approve`(`prjm_id`, `dtlmsg`, `approve_by`, `status`, `approve_date`, `remark`, `apvl_stage`, `ip_address`) VALUES ('$last_id','$histry_msg','$sessionid','$approve_status','$created_on','$remark','$stage_no','$ip_address')");
            if($qryvndrr){
                //---Notification ---//
                $project_id = '';
                $subprj_id = '';
                //-- get supplier name
                $fetch1 = mysqli_query($con,"SELECT supplier_name FROM `prj_supplier` where `id`=".$suplr_id);
                $get_res1 = $fetch1->fetch_object();
                $supplier_name=$get_res1->supplier_name;

                $employeeid = getapprover($con, $menuid, $stage_no, $approve_status, $project_id, $subprj_id, $deptid, '',$sessionid);
                $approver_ids = explode(',', $employeeid);
                
                $notificationmsg = " Credit Limit For Supplier" . $supplier_name . " Added By ".$_SESSION['ERP_SESS_FULLNAME'] ." is Pending For approval from Your Side ";
                        
                foreach ($approver_ids as $approver_id) {
                    saveNotice($con, $last_id, "Supplier Credit Limit Request", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
                }
                echo "<script>alert('Supplier Credit Limit Request Created successfully.');window.location.replace('suplr_overall_reqlist.php');</script>";
            }else{
                echo "<script>alert('! Supplier Credit Limit Request Failed .');window.location.replace('suplr_overallReq_add.php');</script>";
            }
        }

    }
    
    //-- query Update --
    if (isset($_POST['upsbmt'])) { 
        $id = $_GET['id'];

        $suplr_id = $_POST['suplr_id'];
        //- from date
        $fromdt = $_POST['fromdt'];
        //- expire end date
        $end_date =  $_POST['todt_Expdt'];

        $suplr_amount = $_POST['suplr_amount'];
        $mymessage=  $_POST['mymessage'];

        $activeDatesCount = 0;
        $today = strtotime(date('Y-m-d'));

        $status = 1;
        $approve_status = 0;
        $stage_no = 0;
        $approved_by = 0;
        $remark = "Update And Raised";
        $histry_msg= "Supplier Credit Limit Updated Successfully";
        $testExit = mysqli_query($con, "SELECT id FROM `prj_credit_lmt_suplr` WHERE `suplr_id`='$suplr_id' and `approve_status` IN ('0','2')");

        //$testExit = mysqli_query($con, "SELECT todt_Expdt FROM `prj_credit_lmt_suplr` WHERE `suplr_id`='$suplr_id'  ");
        //$testExit = mysqli_query($con, "SELECT todt_Expdt FROM `prj_credit_lmt_suplr` WHERE `suplr_id`=$suplr_id AND second_is_approve ='1'");
        // while ($row = mysqli_fetch_object($testExit)) {
        //     $todt_Expdt = strtotime($row->todt_Expdt);

        //     if ($todt_Expdt >= $today) {
        //         $activeDatesCount++;
        //     }
        // }
        // if ($activeDatesCount >= 2) {
        //     echo "<script>alert('You have Already Two number of Active Expiry Date For the Same Supplier, You can not Assign more. After expiry date You will again')</script>";
        //     echo "<script>window.location.href = 'suplr_overall_reqlist.php';</script>";
        // }
        $activeDatesCount = mysqli_num_rows($testExit);
        if ($activeDatesCount > 1) {
            echo "<script>alert('You have Already Same Supplier In Pending, You Can Not add  More.')</script>";
            echo "<script>window.location.href = 'suplr_overall_reqlist.php';</script>";
            echo exit;
        }else{

            //$qryvndrr = mysqli_query($con,"INSERT INTO `prj_credit_lmt_suplr` (`credit_type`, `unique_id`, `suplr_id`,`fromdt`, `todt_Expdt`, `suplr_amount`, `mymessage`, `created_on`, `created_by`, `status`, `approve_status`, `stage_no`, `approved_by`) VALUES ('Overalllimt','$unique_id','$suplr_id','$fromdt','$end_date','$suplr_amount','$mymessage','$created_on','$sessionid','$status','$approve_status','$stage_no','$approved_by')");
            $qryvndrr = mysqli_query($con,"UPDATE `prj_credit_lmt_suplr` SET `suplr_id`='$suplr_id',`fromdt`='$fromdt',`todt_Expdt`='$end_date',`suplr_amount`='$suplr_amount',`mymessage`='$mymessage',`created_on`='$created_on',`created_by`='$sessionid',`status`='$status',`approve_status`='$approve_status',`stage_no`='$stage_no',`approved_by`='$approved_by' WHERE `id`='$id' ");

            $gry_histry = mysqli_query($con, "INSERT INTO `prj_credit_lmt_suplr_approve`(`prjm_id`, `dtlmsg`, `approve_by`, `status`, `approve_date`, `remark`, `apvl_stage`, `ip_address`) VALUES ('$id','$histry_msg','$sessionid','$approve_status','$created_on','$remark','$stage_no','$ip_address')");
            if($qryvndrr){
                //---Notification ---//
                $project_id = '';
                $subprj_id = '';
                //-- get supplier name
                $fetch1 = mysqli_query($con,"SELECT supplier_name FROM `prj_supplier` where `id`=".$suplr_id);
                $get_res1 = $fetch1->fetch_object();
                $supplier_name=$get_res1->supplier_name;

                $employeeid = getapprover($con, $menuid, $stage_no, $approve_status, $project_id, $subprj_id, $deptid, '',$sessionid);
                $approver_ids = explode(',', $employeeid);
                
                $notificationmsg = " Credit Limit For Supplier" . $supplier_name . " Upadated By ".$_SESSION['ERP_SESS_FULLNAME'] ." is Pending For approval from Your Side ";
                        
                foreach ($approver_ids as $approver_id) {
                    saveNotice($con, $id, "Supplier Credit Limit Request", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
                }
                echo "<script>alert('Supplier Credit Limit Request Upadated successfully.');window.location.replace('suplr_overall_reqlist.php');</script>";
            }else{
                echo "<script>alert('Supplier Credit Limit Request Upadated Unsuccessfully.');window.location.replace('suplr_overallReq_add.php');</script>";
            }
        }

    }
    ?>
    <?php

    if(isset($_GET['id'])) { 
        $id = $_GET['id'];
        $get_dtls = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_suplr` WHERE `id`=$id ");
        $fetch = $get_dtls->fetch_object();
        
        $fromdt = isset($fetch->fromdt) ? $fetch->fromdt : '';
        $todt_Expdt = isset($fetch->todt_Expdt) ? $fetch->todt_Expdt : '';
        $suplr_amount = isset($fetch->suplr_amount) ? $fetch->suplr_amount : '';
        $mymessage = isset($fetch->mymessage) ? $fetch->mymessage : '';
    }
    ?>
    <!--  <script>
        $(function () {
            $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
        });
    </script> -->

    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3 text-center"><?php if(isset($_GET['id'])) { echo "Update Supplier Overall Credit Limit "; } else { echo "Add Supplier Overall Credit Limit " ;} ?>
                        <span class="pull-right list_icon">
                            <a href="#" onclick="javascript:location.href =document.referrer; return false;"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                        </span>
                    </h4>
                </div>     
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" onsubmit="return valid();">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="suplr_id">Supplier Name</label>
                                            <select name="suplr_id" id="suplr_id" class="form-control select2">
                                                <?php
                                                $get_suplr = mysqli_query($con,"SELECT id,supplier_name FROM `prj_supplier` WHERE `status`= '1' ORDER BY supplier_name ASC ");
                                                echo '<option value="">-- Select Supplier --</option>';

                                                if ($get_suplr->num_rows > 0 ) {
                                                    while ( $ftch_suplr =$get_suplr->fetch_object() ) {
                                                        $suplr_id = $ftch_suplr->id;
                                                        $suplr_nm = $ftch_suplr->supplier_name;
                                                        $selected = ($suplr_id == $fetch->suplr_id) ? 'selected' : '';
                                                        echo "<option value='" . $suplr_id . "' " . $selected . ">" . $suplr_nm . "</option>";
                                                    }
                                                }else{
                                                    echo '<option value="">No Record Found</option>';
                                                }
                                                ?>
                                            </select>
                                            <strong style="color:red;font-size: 10px;" id="suplr_rror"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="fromdt">From Date </label>
                                            <div class="input-group date col-lg-12 col-md-6 col-sm-6 col-xs-12" id="datetimepicker"> <input type="date" class="form-control" name="fromdt" id="fromdt" value="<?php echo $fromdt;?>">

                                            </div>
                                            <strong style="color:red;font-size: 10px;" id="fromdtError"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="todt_Expdt">To Date (Expiry Date)</label>
                                            <div class="input-group date col-lg-12 col-md-6 col-sm-6 col-xs-12" id="datetimepicker"> <input type="date" class="form-control" name="todt_Expdt" id="todt_Expdt" value="<?php echo $todt_Expdt;?>">

                                            </div>
                                            <strong style="color:red;font-size: 10px;" id="todt_ExpdtError"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="suplr_amount">Amount</label>
                                            <input type="text" name="suplr_amount" id="suplr_amount" placeholder="Enter Amount" class="form-control" autocomplete="off" value="<?php echo $suplr_amount;?>">
                                            <strong style="color:red;font-size: 10px;" id="samountError"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="amount">Message</label>
                                            <textarea name="mymessage" id="mymessage" placeholder="Enter Message" class="form-control" autocomplete="off"><?php echo $mymessage;?></textarea>
                                            <strong style="color:red;font-size: 10px;" id="mymessageError"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        <div class="form-group text-right" style="margin-top:39px!important">
                                            <input type="submit" name="<?php if(isset($_GET['id'])){echo "upsbmt";} else{echo "addsbmt";}?>" id="suplr_crdtsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success">
                                            
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.row -->
 
        </section>
    </div>
    <!-- /#page-wrapper -->
    <script>
        $('#suplr_amount').keypress(function(evt) {
            evt = (evt) ? evt : window.event;
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode == 8 || charCode == 37) {
                return true;
            } else if (charCode == 46 && $(this).val().indexOf('.') != -1) {
                return false;
            } else if (charCode > 31 && charCode != 46 && (charCode < 48 || charCode > 57)) {
                return false;
            }
            return true;
        });
        $(function() {
            var dtToday = new Date();
            
            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
        
            if (month < 10) month = '0' + month.toString();
            if (day < 10) day = '0' + day.toString();
        
            var maxDate = year + '-' + month + '-' + day;
        
            $('#fromdt').attr('min', maxDate);
            $('#todt_Expdt').attr('min', maxDate);
        });
        $(document).ready(function() {
            function parseDate(dateString) {
                var parts = dateString.split(/[\s\/\-,]+/);
                // Reorder and format the date as DD-MM-YYYY
                var day = parts[0].padStart(2, '0');
                var month = parts[1].padStart(2, '0');
                var year = parts[2];
                // Return the formatted date as DD-MM-YYYY
                return day + '-' + month + '-' + year;
            }


            $("#suplr_crdtsbmt").click(function() {
                var suplr_id = $("#suplr_id").val();
                var fromdt = $("#fromdt").val();
                var todt_Expdt = $("#todt_Expdt").val();
                var suplr_amount = $("#suplr_amount").val();
                var mymessage = $("#mymessage").val();

                var fromDate = parseDate(fromdt);
                var toDate = parseDate(todt_Expdt);
                if (suplr_id == '') {
                    $('#suplr_id').css("border", "1px solid red");
                    $("#suplr_rror").html('! Please Choose Supplier Name');
                    setTimeout(function() {
                        $('#suplr_id').css("border", "1px solid #ccc");
                        $("#suplr_rror").html('');
                    }, 3000);
                    return false;
                } else if (fromdt == '') {
                    $('#fromdt').css("border", "1px solid red");
                    $("#fromdtError").html('!Please Enter From Date');
                    setTimeout(function() {
                        $('#fromdt').css("border", "1px solid #ccc");
                        $("#fromdtError").html('');
                    }, 3000);
                    return false;
                } else if (todt_Expdt == '') {
                    $('#todt_Expdt').css("border", "1px solid red");
                    $("#todt_ExpdtError").html('! Please Enter To Date');
                    setTimeout(function() {
                        $('#todt_Expdt').css("border", "1px solid #ccc");
                        $("#todt_ExpdtError").html('');
                    }, 3000);
                    return false;
                } else if (toDate < fromDate) {
                    $('#todt_Expdt').css("border", "1px solid red");
                    $("#todt_ExpdtError").html('! To date should be greater than From date');
                    setTimeout(function() {
                        $('#todt_Expdt').css("border", "1px solid #ccc");
                        $("#todt_ExpdtError").html('');
                    }, 6000);
                    return false;
                } else if (suplr_amount == '') {
                    $('#suplr_amount').css("border", "1px solid red");
                    $("#samountError").html('! Please Enter Amount');
                    setTimeout(function() {
                        $('#suplr_amount').css("border", "1px solid #ccc");
                        $("#samountError").html('');
                    }, 3000);
                    return false;
                } else if (mymessage == '') {
                    $('#mymessage').css("border", "1px solid red");
                    $("#mymessageError").html('! Please Enter Message');
                    setTimeout(function() {
                        $('#mymessage').css("border", "1px solid #ccc");
                        $("#mymessageError").html('');
                    }, 3000);
                    return false;
                } else {
                    return true;
                }
            });

        });
    </script>
<?php require_once('../../new_footer.php'); ?>



