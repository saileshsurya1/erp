<?php 
    require_once('../../../auth.php'); 
    require_once('../../../config.php'); 
   // require_once('../../../authadmin.php');
    require_once ('../../../new_header.php');
    include('../../../approvalmatrixfunction.php');
    include_once('../../../workflownotif.php');
    $sessionid=$_SESSION['ERP_SESS_ID'];
?>
<style>
    .clblue{
        color:blue;
        font-weight: 700;
    }
    .blinking-text {
      color: red;
      font-size: 1.5em;
      font-weight: bold;
      animation: blink 1s infinite;
    }

    @keyframes blink {
      0%, 100% { opacity: 1; }
      50% { opacity: 0; }
    }
    .viewpage{
        background-color: #00e5ff;
    }
</style>

<?php
   $history="-1";
?>
<?php
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    $ipaddr = $ip;
    $referrer=basename($_SERVER['HTTP_REFERER']);
?>
<?php
    $firdt = date('d-m-Y');

    $firdts = date('01-m-Y', strtotime($firdt));
    if(isset($_POST['aprvreq']) || isset($_POST['holdreq']) || isset($_POST['objreq']) || isset($_POST['rjctreq'])) // Add query
    { 
        $payreqid = $_GET['id'];  // pyrq id
        $referrer=base64_decode($_POST['referrer']);
        $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);    // review msg
        $stg_count_progrs = mysqli_real_escape_string($con, $_POST['stg_count_progrs']);    // count stage for comparsion
        $ttl_stg = mysqli_real_escape_string($con, $_POST['ttl_stg']);    // total stage for comparsion
        $stat_msg_by = $_SESSION['ERP_SESS_ID'];    // aprvr id = aprvr name
        $created_on = date('Y-m-d H:i:s');
   
        $mainchk=mysqli_query($con,"SELECT `req_no`,`total_amount`,`amt_range_id`,`stg_count_progrs`,`nxt_aprvl_stage`,`created_by` FROM `exp_payment_request` WHERE id='$payreqid'");
        $data=mysqli_fetch_object($mainchk);
   
        $apprvchk=mysqli_query($con,"SELECT GROUP_CONCAT(`pyrq_empnm`) AS Frstemp  FROM exp_pyrq_payaprv_emp WHERE `pyrq_amtid`='$data->amt_range_id' AND `pyrq_stage`='$stg_count_progrs'");
        $apprvdata=mysqli_fetch_object($apprvchk);
        $apprvdata->Frstemp; 
        $emplist = explode(',',$apprvdata->Frstemp);
        if (in_array($stat_msg_by, $emplist)) {
            if (isset($_POST['aprvreq'])) {
                $action = "Approved";
            }
            else if (isset($_POST['holdreq'])) {
                $action = "Hold";
            }
            else if (isset($_POST['objreq'])) {
                $action = "Objection";
            }
            else if (isset($_POST['rjctreq'])) {
                $action = "Rejected";
            }
            $mainchk1=mysqli_query($con,"SELECT `stg_count_progrs`,`nxt_aprvl_stage` FROM `exp_payment_request` WHERE id='$payreqid'");
            $data1=mysqli_fetch_object($mainchk1);
            $data1->nxt_aprvl_stage;
            $newnxtstg = $stg_count_progrs + 1;
            if ($data1->nxt_aprvl_stage!=$newnxtstg) { 
                $sql = mysqli_query($con, "INSERT INTO `exp_pyrq_aprvl_rcrd` (`exp_pyrq_id`, `aprvl_msg`, `aprvl_stg`, `action`, `aprvr_id`, `created_on`) VALUES ('$payreqid', '$reqaprvlmsg', '$stg_count_progrs', '$action', '$stat_msg_by', '$created_on')");
                if (isset($_POST['aprvreq'])) { 
                    // ---------------------------------------------------- //
                    $updstat = mysqli_query($con, "UPDATE `exp_payment_request` SET `stg_count_progrs`='$stg_count_progrs', `nxt_aprvl_stage`='$newnxtstg', `is_approve_show`='2' WHERE `id`='$payreqid'");
                    if ($ttl_stg == $stg_count_progrs) {
                        $notmsg = "Request no. ". $data->req_no. " of Rs.". $data->total_amount ." ".$action ." By ".$_SESSION['ERP_SESS_FULLNAME'];
                        sendWfnotification($con,$notmsg,$payreqid,"Expense Payment Request",$data->req_no,$data->total_amount,$data->created_by,"expense/panel/exp_payapproval.php",$stat_msg_by);
                    }else{
                        $apprvchk=mysqli_query($con,"SELECT GROUP_CONCAT(`pyrq_empnm`) AS Frstemp  FROM exp_pyrq_payaprv_emp WHERE `pyrq_amtid`='$data->amt_range_id' AND `pyrq_stage`='$newnxtstg'");
                        $apprvdata=mysqli_fetch_object($apprvchk);
                        $notmsg = "Request no. ". $data->req_no. " of Rs.". $data->total_amount ." ".$action ." By ".$_SESSION['ERP_SESS_FULLNAME'];
                        sendWfnotification($con,$notmsg,$payreqid,"Expense Payment Request",$data->req_no,$data->total_amount,$apprvdata->Frstemp,"expense/panel/exp_payapproval.php",$stat_msg_by);
                    }
                    if ($ttl_stg == $stg_count_progrs) {  // final approval
                        $fnlstat = mysqli_query($con, "UPDATE `exp_payment_request` SET `is_approve_show`='3' WHERE `id`='$payreqid'");
                    } 
                    $msg = "Payment Request Has Been Approved";
                    if($referrer=="pendingapprovals.php"){
                        echo '<script>alert("'.$msg.'"); window.location.replace("../../approvals/'.$referrer.'");</script>';
                        exit();
                    }else{
                        echo"<script>";
                        echo"window.history.go(-2)";
                        echo"</script>";
                    }
                }
                else if (isset($_POST['holdreq'])) {
                    $fnlstat = mysqli_query($con, "UPDATE `exp_payment_request` SET `is_approve_show`='4' WHERE `id`='$payreqid'");
                    $notmsg = "Request no. ". $data->req_no. " of Rs.". $data->total_amount ." ".$action ." By ".$_SESSION['ERP_SESS_FULLNAME'];
                    sendWfnotification($con,$notmsg,$payreqid,"Expense Payment Request",$data->req_no,$data->total_amount,$data->created_by,"expense/panel/exp_payapproval.php",$stat_msg_by);
                    $msg = "Payment Request Has Been Hold";
                    if($referrer=="pendingapprovals.php"){
                        echo '<script>alert("'.$msg.'"); window.location.replace("../../approvals/'.$referrer.'");</script>';
                        exit();
                    }else{
                        echo"<script>";
                        echo"window.history.go(-2)";
                        echo"</script>";
                    }
                }
                else if (isset($_POST['objreq'])) {
                    $fnlstat = mysqli_query($con, "UPDATE `exp_payment_request` SET `is_approve_show`='5' WHERE `id`='$payreqid'");
                    $notmsg = "Request no. ". $data->req_no. " of Rs.". $data->total_amount ." ".$action ." By ".$_SESSION['ERP_SESS_FULLNAME'];
                    sendWfnotification($con,$notmsg,$payreqid,"Expense Payment Request",$data->req_no,$data->total_amount,$data->created_by,"expense/panel/exp_payapproval.php",$stat_msg_by);
                    $msg = "Payment Request Has Been Objected";
                    if($referrer=="pendingapprovals.php"){
                        echo '<script>alert("'.$msg.'"); window.location.replace("../../approvals/'.$referrer.'");</script>';
                        exit();
                    }else{
                        echo"<script>";
                        echo"window.history.go(-2)";
                        echo"</script>";
                    }
                }
                else if (isset($_POST['rjctreq'])) {
                    $fnlstat = mysqli_query($con, "UPDATE `exp_payment_request` SET `is_approve_show`='6' WHERE `id`='$payreqid'");
                    $notmsg = "Request no. ". $data->req_no. " of Rs.". $data->total_amount ." ".$action ." By ".$_SESSION['ERP_SESS_FULLNAME'];
                    sendWfnotification($con,$notmsg,$payreqid,"Expense Payment Request",$data->req_no,$data->total_amount,$data->created_by,"expense/panel/exp_payapproval.php",$stat_msg_by);
                    $msg = "Payment Request Has Been Rejected";
                    if($referrer=="pendingapprovals.php"){
                        echo '<script>alert("'.$msg.'"); window.location.replace("../../approvals/'.$referrer.'");</script>';
                        exit();
                    }else{
                        echo"<script>";
                        echo"window.history.go(-2)";
                        echo"</script>";
                    }
                }
            }
        }
        else {
            $msg = "Review Can Not Be Added Twice for The Same Stage Approval";    //   exp_payapproval.php
        }
    }
?>
<!-- Banita mam Code End -->
<?php
    function convertNumberToWords($number) {
        if ($number == 0) {
            return "Zero Rupees ";
        }

        $no = floor($number);
        $point = round($number - $no, 2) * 100;
        $hundred = null;
        $digits_1 = strlen($no);
        $i = 0;
        $str = array();
        $words = array(
            0 => '', 1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six', 7 => 'seven',
            8 => 'eight', 9 => 'nine', 10 => 'ten', 11 => 'eleven', 12 => 'twelve', 13 => 'thirteen', 14 => 'fourteen',
            15 => 'fifteen', 16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen', 19 => 'nineteen', 20 => 'twenty',
            30 => 'thirty', 40 => 'forty', 50 => 'fifty', 60 => 'sixty', 70 => 'seventy', 80 => 'eighty', 90 => 'ninety'
        );
        $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
        while ($i < $digits_1) {
            $divider = ($i == 2) ? 10 : 100;
            $number = floor($no % $divider);
            $no = floor($no / $divider);
            $i += ($divider == 10) ? 1 : 2;
            if ($number) {
                $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
                $str[] = ($number < 21) ? $words[$number] . " " . $digits[$counter] . $plural . " " . $hundred : 
                $words[floor($number / 10) * 10] . " " . $words[$number % 10] . " " . $digits[$counter] . $plural . " " . $hundred;
            } else $str[] = null;
        }
        $str = array_reverse($str);
        $result = implode('', $str);
        $points = ($point) ? $words[$point / 10] . " " . $words[$point = $point % 10] : '';
        return ucfirst($result . "rupees" . ($points ? " and " . $points . " paise" : ''));
    }
?>
<title>Expense: Payment Request View : Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Payment Request View Details :
                    <span class="float-right list_icon mt-1">
                        <a href="javascript: history.go(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                    </span>
                </h4>                
            </div>
        </div>
        <?php 
            // $id=$_GET['id'];
            // $query = mysqli_query($con,"SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for`, x.`req_for_emp_code`, x.`dr_cr_balnc`, x.`credit_limit`, x.`project_id`, x.`sub_project_id`, x.`bill_milestone`, x.`dept_id`,x. `purpose`, x.`total_amount`, x.`amt_range_id`, x.`ttl_stg`, x.`stg_count_progrs`,x. `nxt_aprvl_stage`, x.`is_approve_show`, x.`payment_status`, x.`created_by`, x.`created_on`, x.`status`, x.`bank_payment_sts`, x.`prj_org_id`, a.`fullname`, b.`pname`,b.`ptype`, b.`ptype_org`,o.`organisation` from `exp_payment_request` x, `mstr_emp` a, `prj_project` b, `prj_organisation` o where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`prj_org_id`=o.`id`  AND o.`organisation` != 'Surya Infrastructure Pvt Ltd' AND x.`id`='$id'");
            // $fetch = mysqli_fetch_object($query); 
            $id=$_GET['id'];
            $query = mysqli_query($con,"SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for`, x.`req_for_emp_code`, x.`dr_cr_balnc`, x.`credit_limit`, x.`project_id`, x.`sub_project_id`, x.`bill_milestone`, x.`dept_id`,x. `purpose`, x.`total_amount`, x.`amt_range_id`, x.`ttl_stg`, x.`stg_count_progrs`,x. `nxt_aprvl_stage`, x.`is_approve_show`, x.`payment_status`, x.`created_by`, x.`created_on`, x.`status`, x.`bank_payment_sts`, x.`prj_org_id`,x.`emergency_pay`,x.subprj_value,x.SprjCrL,x.sprjDRCRbalance_sw,x.totInprcesAmntSubprjwise,x.subprj_Incvalue, a.`fullname`,a.`status` AS `empstatus`, b.`pname`,b.`ptype`, b.`ptype_org`,o.`organisation` from `exp_payment_request` x, `mstr_emp` a, `prj_project` b, `prj_organisation` o where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`prj_org_id`=o.`id`  AND o.`organisation` != 'Surya Infrastructure Pvt Ltd' AND x.`id`='$id'");
            $fetch = mysqli_fetch_object($query);
        ?>
        <div class="row">
            <?php
                $sqlqwerty=mysqli_query($con,"SELECT x.fullname from `mstr_emp` x, `exp_payment_request` y where x.id=y.req_by and y.id='$id'");
                $fetchqwerty=mysqli_fetch_object($sqlqwerty);
            ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <?php if($fetch->emergency_pay == '1'){?>
               <h4 class="blinking-text text-center">URGENT PAYMENT REQUEST</h4>
               <?php } ?>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 <?php if($fetch->emergency_pay == '1') { ?> viewpage <?php } ?>">
                <h5 class="fw-bolder border-bottom"><h4 class="m-1"><span style="color: #191970">Payment Request Basic Info:-</span></h5>
                <div class="form-row mt-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Request By : </label>
                            <?php echo getAllemployeedetails($con,$fetch->req_by); ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Request by Employee Code : </label>
                            <?php if($fetch->req_by_emp_code == 0){ echo "Not Available"; }else{ echo "$fetch->req_by_emp_code"; } ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Request No :  </label>
                            <?php echo $fetch->req_no; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Request Time :  </label>
                            
                            <?php  $date = new DateTime($fetch->req_time); echo $date->format('d-m-Y H:i:s'); ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Request For : </label>
                            <?php 
                                if ($fetch->empstatus == '1') {
                                    echo '<span style="color: green; font-weight: 800;">' . getAllemployeedetails($con,$fetch->req_for).'</span>';
                                } else {
                                    echo '<span style="color: red; font-weight: 800;">' . getAllemployeedetails($con,$fetch->req_for) . '</span>';
                                }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Request For Employee Code : </label>
                            <?php 
                                $req_for_emp_code=$fetch->req_for_emp_code; 
                                if($req_for_emp_code=="0"){
                                    echo   "Not Available"; //
                                }else{
                                    echo $req_for_emp_code;
                                }   
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Debit Credit Balance : </label><span style="color: blue;"><?php echo "&#x20B9;" ?></span><span id="dbtcrdbal" style="color: blue;" class="dbtcrdbal" onclick="showallempledger()"></span>
                            <!-- <a onclick="showallempledger()"><?php //if(isset($_GET['id'])) {  echo "&#x20B9; "."$fetch->dr_cr_balnc"; } ?></a> -->
                            <input type="hidden" class="form-control" name="actoid" id="actoid" value="<?php echo $fetch->req_for; ?>">
                            <input type="hidden" class="form-control" name="tdt" id="tdt" value="<?php echo date("Y-m-d"); ?>">
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Credit Limit : </label>
                            <?php if(isset($_GET['id'])) { if($fetch->credit_limit!=0){ echo "&#x20B9; "."$fetch->credit_limit";} else{ echo "Not Available";} } ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Project name : </label>
                            <?php echo $fetch->pname; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Organisation name : </label>
                            <?php echo $fetch->organisation; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Sub Project Name :  </label>
                            <?php  
                                $subprojectid=$fetch->sub_project_id;
                                if($subprojectid == 0){ 
                            ?>
                            <td> <?php echo "Not Available"; ?></td>
                            <?php 
                                } else { 
                                    $sqlsubprojnm=mysqli_query($con,"SELECT `spname` FROM `prj_subproject` WHERE `id`= '$subprojectid'");
                                    $fetchsubprojnm=mysqli_fetch_object($sqlsubprojnm);
                            ?>
                                <?php echo $fetchsubprojnm->spname; ?> 
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Project Value : </label>
                            <?php echo $fetch->subprj_value; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Project credit Limit : </label>
                            <?php echo $fetch->SprjCrL; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Project Debit/Credit Balance : </label>
                            <?php echo $fetch->sprjDRCRbalance_sw; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label> Project Inprocess Amount : </label>
                            <?php echo $fetch->totInprcesAmntSubprjwise; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Project Balance: </label>
                            <?php echo $fetch->subprj_Incvalue; ?>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Bill Milestone :  </label>
                            <?php 
                                $billmilestoneid=$fetch->bill_milestone;
                                if($billmilestoneid==0) { 
                            ?>
                            <?php echo "Not Available"; ?>
                            <?php  
                                } else {  
                                    $sqlbill=mysqli_query($con,"SELECT `sub_bms` FROM `prj_sub_bms` WHERE `id`= '$billmilestoneid'");
                                    $fetchbillmilestone=mysqli_fetch_object($sqlbill); 
                            ?>
                            <?php echo $fetchbillmilestone->sub_bms; ?>
                            <?php } ?> 
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Department : </label>
                            <?php 
                                if($fetch->dept_id==''){ 
                                    echo "Not Available"; 
                                } else { 
                                    $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetch->dept_id'");
                                    $fetchdptnm = mysqli_fetch_object($dptnmquery);
                                    echo $department = $fetchdptnm->dept_name;
                                } 
                            ?>
                        </div>
                    </div>    
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Purpose : </label>
                            <?php if($fetch->purpose==''){ echo "Not Available"; } else { echo "$fetch->purpose"; } ?>
                        </div>
                    </div> 
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Total Amount: </label>
                            &#x20B9; <?php echo number_format($fetch->total_amount, 2);  ?>
                            
                            <small style="font-size: 14px; color: red;">
                                (<?php echo convertNumberToWords($fetch->total_amount);  ?> only)
                            </small>
                        </div>
                    </div>      
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Status :  </label>
                            <?php 
                                $stat = $fetch->is_approve_show;
                                if ($stat == 1) {
                                    echo "<span style='color: #027148;'>Approved</span>";
                                }
                                else if ($stat == 0) {
                                    echo "<span style='color: #0f6d69;'>Request Raised</span>";
                                }
                                else if ($stat == 2) {
                                    echo "<span style='color: #305837bf;'>Pending</span>";
                                }
                                else if ($stat == 3) {
                                    echo "<span style='color: #10e034f7;'>Recheck</span>";
                                }
                                else if ($stat == 4) {
                                    echo "<span style='color: #9da706;'>Hold</span>";
                                }
                                else if($stat == 6) {
                                    echo "<span style='color: #ff0000f7;'>Reject</span>";
                                }
                            ?> 
                        </div>
                    </div>    
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Previous Payment Request :  </label>
                            <a onclick="showemplepayment()">Show</a>
                        </div>
                    </div>   
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom"><h4 class="m-1"><span style="color: #191970">Expense Info:-</span></h5>
                <div class="form-row mt-1">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th class="text-center"><label>Description : </label></th>
                                <th class="text-center"><label>Amount :</label></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $payreqid=$id;
                                $expenditure = mysqli_query($con,"SELECT * from exp_expenditure where payreq_id='$payreqid'");
                                while($expendituredata = mysqli_fetch_object($expenditure)) {  
                            ?>
                            <tr>
                                 <td class="text-center"> <?php echo $expendituredata->description; ?></td>
                                 <td class="text-center">&#x20B9; <?php echo $expendituredata->amount; ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php
                $getmenuid1= $_GET['menuid'];
                $menuurl = "expense/panel/payment_reqst_by_me/payreqbyme.php";
                $menuid = getMenuById($con,$menuurl);        
                $total_aprv_stage = getTotalapprovalstage($con,$menuid); 
                $exppaydocs = mysqli_query($con,"SELECT `id`,`stg_count_progrs`,`is_approve_show`,`created_by`,`project_id`,`sub_project_id`,`total_amount`,`pay_type`,`prj_org_id` FROM exp_payment_request WHERE  id = '$id' AND pay_type = 'Payment' ");   
                $exppayrqsdata = mysqli_fetch_object($exppaydocs);
                $stage_no =  $exppayrqsdata->stg_count_progrs;
                $created_by = $exppayrqsdata->created_by;
                $apval_status = $exppayrqsdata->is_approve_show;     
                $prjctid= $exppayrqsdata->project_id;     
                $subprjctid = $exppayrqsdata->sub_project_id;   
                $reqstamt =   $exppayrqsdata->total_amount;   
                $refdata1 =     $exppayrqsdata->id; 
                //$refdata1 = $id;
                $colfield2 = 'aprvr_id';
                $colfield3 = 'approve_status';
                $gettable = 'exp_pyrq_aprvl_rcrd';    
                $colfield1 = 'exp_pyrq_id';
                $historytb_apvlid = 'aprvr_id';
                $historytable_apvl_status = 'approve_status'; 
                $dept_id = getdeptid($con,$created_by);                       
                $orgn_id = $exppayrqsdata->prj_org_id; 
                $req_amt = $reqstamt;
                $stageColumnHistory = 'aprvl_stg';
                $group_id_nm = "group_id";
                $tblid = 'id';
                $where = "$colfield1 = '$refdata1' ORDER BY `$tblid` DESC LIMIT 1";
                $group_id = getDbResult($con,$group_id_nm , $gettable, $where);
                
                $appfirstid =  checkbutton($con,$menuid,$stage_no,$apval_status,$prjctid,$subprjctid,$dept_id,$reqstamt,$gettable,$colfield1 ,$refdata1 ,$colfield2 ,$colfield3,$created_by,$stageColumnHistory,$orgn_id, $group_id_nm, $group_id);  
                $approver=explode(',', $appfirstid);
                $cntapprvrs = count($approver);  
                //print_r($approver);
               


                $menuurl1 = 'expense/panel/payreqforme.php';
                $menuid1 = getMenuById($con,$menuurl1); 
                //$hide_approval_section = in_array($created_by, $approver) ||$menuid1;

                $menuurl2 = 'expense/panel/exp_payapproval.php';
                $menuid2 = getMenuById($con, $menuurl2); 
                //$show_approval_buttons = $menuid2;
                
                $menuurl3 = 'expense/panel/allpayreq_report.php';
                $menuid3 = getMenuById($con, $menuurl3); 

                // if($getmenuid1 ==$menuid || $getmenuid1 ==$menuid1 || $getmenuid1 ==$menuid3){
                //   $condition1 = !in_array($sessionid, $approver);
                // }else{
                //     $condition1 = in_array($sessionid, $approver);
                // }
                
                if ($getmenuid1 == $menuid1 ||  $getmenuid1 == $menuid3 ) {
                    //echo "hi";
                    $condition1 = '';
                } else {
                    //echo "Hlw";
                    //$condition1 = in_array($sessionid, $approver) && $created_by != $sessionid;
                    $condition1 = in_array($sessionid, $approver);
                }
                
                
            ?>
            <!-- Approval Section -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <?php if ( $condition1 && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4)) {?>
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">
                                <div class="nav nav-pills">
                                    <?php if ($cntapprvrs != 0 && $apval_status != 1 && $apval_status != 6 && $apval_status != 4) { ?>
                                        <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
                                        <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                                        <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                                    <?php } ?>
                                    <?php if (in_array($sessionid, $approver) && $apval_status == 4 && $apval_status != 6 && $cntapprvrs != 0) { ?>
                                        <a class="btn btn-primary" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false">Release</a>
                                    <?php } ?>
                                    <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                                </div>
                            </div>
                        </div>
                        <div class="panel-body p-1">
                            <div class="tab-content p-0">
                                <?php if ($apval_status != 4) { ?>
                                    <!-- Approve -->
                                    <div class="tab-pane fade active in" id="approvel-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitApproverForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="approve_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                                        <textarea class="form-control" name="approve_rf" id="approve_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to approve it"></textarea>
                                                        <div class="error-message" id="approve_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="exp_pyrq_id" id="exp_pyrq_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="apval_status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <input type="hidden" name="group_id" value="<?= $group_id; ?>" id="group_id">
                                                    <input type="hidden" name="req_amt" value="<?= $req_amt ; ?>" id="req_amt ">
                                                    <button type="button" name="approve_Submit" id="approve_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Approve End -->
                                    <!-- Recheck -->
                                    <div class="tab-pane fade" id="recheck-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitRecheckForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="recheck_rf"><h5 class="fw-bolder m-0">Recheck Reason</h5></label>
                                                        <textarea class="form-control" name="recheck_rf" id="recheck_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Recheck it"></textarea>
                                                        <div class="error-message" id="recheck_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="exp_pyrq_id" id="exp_pyrq_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <input type="hidden" name="group_id" value="<?= $group_id; ?>" id="group_id">
                                                    <input type="hidden" name="req_amt" value="<?= $req_amt ; ?>" id="req_amt ">
                                                    <button type="button" name="recheck_Submit" id="recheck_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Recheck End -->
                                    <!-- Hold -->
                                    <div class="tab-pane fade" id="hold-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitHoldForm">
                                            <div class="row">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label>Hold Days</label>
                                                        <input type="number" class="form-control" name="hold_days" id="hold_days">
                                                        <div class="error-message" id="hold_days_error" style="color: red; display: none;">Please enter a valid number of days.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label for="hold_rf"><h5 class="fw-bolder m-0">Hold Reason</h5></label>
                                                        <textarea class="form-control" name="hold_rf" id="hold_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Hold it"></textarea>
                                                        <div class="error-message" id="hold_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="exp_pyrq_id" id="exp_pyrq_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <input type="hidden" name="group_id" value="<?= $group_id; ?>" id="group_id">
                                                    <input type="hidden" name="req_amt" value="<?= $req_amt ; ?>" id="req_amt ">
                                                    <button type="button" name="hold_Submit" id="hold_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Hold End -->
                                <?php } else if ($apval_status == 4 ) { ?>
                                    <div class="tab-pane fade " id="release-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitReleaseForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="release_rf"><h5 class="fw-bolder m-0">Release Reason</h5></label>
                                                        <textarea class="form-control" name="release_rf" id="release_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Release it"></textarea>
                                                        <div class="error-message" id="release_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="exp_pyrq_id" id="exp_pyrq_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <input type="hidden" name="group_id" value="<?= $group_id; ?>" id="group_id">
                                                    <input type="hidden" name="req_amt" value="<?= $req_amt ; ?>" id="req_amt ">
                                                    <button type="button" name="release_Submit" id="release_Submit" value="Submit" class="btn btn-success mr-2 mt-4 release_Submit">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                <?php } ?>
                                <!-- Reject -->
                                <div class="tab-pane fade" id="reject-pills">
                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitRejectForm">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Reject Reason</h5></label>
                                                    <textarea class="form-control" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                                    <div class="error-message" id="cancel_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $_GET['id'];?>" name="exp_pyrq_id" id="exp_pyrq_id">
                                                <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                <input type="hidden" name="group_id" value="<?= $group_id; ?>" id="group_id">
                                                <input type="hidden" name="req_amt" value="<?= $req_amt ; ?>" id="req_amt ">
                                                <button type="button" name="reject_Submit" id="reject_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <!-- Reject End -->
                            </div>
                        </div>
                    <?php } ?> 
                </div>
            </div>
            <?php
                $exppayhistry = mysqli_query($con, "SELECT `id`, `exp_pyrq_id`, `aprvl_msg`, `hold_days`, `aprvr_id`, `created_on`, `action`, `aprvl_stg`, `hold_end_date`, `approve_status`, `ip_address` FROM `exp_pyrq_aprvl_rcrd` WHERE `exp_pyrq_id` = $id ORDER BY  `id`  ASC");
                if (mysqli_num_rows($exppayhistry) > 0){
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
                                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details :</a>
                                        </h4>
                                    </div>
                                    <div id="collapseOne" class="panel-collapse collapse in">
                                        <div class="panel-body">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-bordered table-hover">
                                                        <thead>
                                                            <tr class="bg-success">
                                                                <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                                <th class="text-center">Stage Remark</th>
                                                                <th class="text-center">Approval Action By</th>
                                                                <th class="text-center">Created_At</th>
                                                                <th class="text-center">Message</th>
                                                                <th class="text-center">IP Address</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                                $i = 1; 
                                                                while ($row = mysqli_fetch_object($exppayhistry)) {
                                                                    $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->aprvr_id");
                                                                    $employee = mysqli_fetch_object($employeeQuery);
                                                            ?>
                                                            <tr>
                                                                <td class="text-center"><?php echo $i; ?></td>
                                                                <td class="text-center"><?php echo $row->action; ?></td>
                                                                <td class="text-center"><?php echo $employee->fullname; ?></td>
                                                                <td class="text-center"><?php $date = new DateTime($row->created_on);echo $date->format('d-m-Y H:i:s');?></td>
                                                                <td class="text-center"><?php echo $row->aprvl_msg; ?></td>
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
            <?php
                
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $sql1=mysqli_query($con,"SELECT `first_approver`,`sec_approver`,`third_approver`,`repayment_apprv` FROM`fin_payment_reqst_aprv` WHERE id='1'");
                $fetchqapprv1=mysqli_fetch_object($sql1);
                $fetchqapprv1->first_approver;
                $first = explode(",", $fetchqapprv1->first_approver);
                $fetchqapprv1->sec_approver;
                $second = explode(",", $fetchqapprv1->sec_approver);
                $fetchqapprv1->third_approver;
                $third = explode(",", $fetchqapprv1->third_approver);
                $show = "0";
                if (in_array($sessionid, $first) && $fetch->bank_payment_sts=="0" && $fetch->is_approve_show == '1' && $fetch->payment_status != '2') {
                    $show = '1';
                    $frstappvid = $sessionid;
                    $apprvstg = "2";
                    $rejstg = "4";
                }
                if (in_array($sessionid, $second) && $fetch->bank_payment_sts=="2" && $fetch->is_approve_show == '1' && $fetch->payment_status != '2') {
                    $show = '1';
                    $secondappvid = $sessionid;
                    $apprvstg = "3";
                    $rejstg = "5";
                }
                if (in_array($sessionid, $third) && $fetch->bank_payment_sts=="3" && $fetch->is_approve_show == '1' && $fetch->payment_status != '2') {
                    $show = '1';
                    $secondappvid = $sessionid;
                    $apprvstg = "1";
                    $rejstg = "6";
                }
            ?>
            <?php 
            include 'banking_payment_approval_trail.php';
                if ($show == "1" && $stat == "1") {
                    
            ?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <input type="hidden" name="" id="apprvid" value="<?php echo $sessionid; ?>">
                    <input type="hidden" name="" id="payment_req_id" value="<?php echo $fetch->id; ?>">
                    <h5 class="fw-bolder border-bottom"><h4 class="m-1"><span style="color: #191970">Banking Review Section Info:-</span></h5>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="col-lg-12">
                            <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                        </div>
                        <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                            <div class="col-lg-4" style="margin-top: 10px; margin-bottom: 20px;"></div>
                            <div class="col-lg-4" style="margin-top: 10px; margin-bottom: 20px;">
                            </div>
                            <button type="button" class="btn btn-success mr-2 approvalbtn" onclick="showmodal(1)"> Approve</button>
                            <button class="btn btn-danger mr-2 approvalbtn" data-target="#exprejbtn"onclick="showmodal(2)">Reject</button>
                        </div>
                    </div>
                </div>
                <div class="modal" id="expapprvbtn">
                    <div class="modal-dialog modal-lg" style="width: 600px;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <form name="form" id="newModalForm" method="POST" class="forms-sample" action="" enctype="multipart/form-data">
                                    <div class="form-row">
                                        <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="pymnt_dt">Bank Account:</label>
                                                <?php if (in_array($sessionid, $first) && $fetch->bank_payment_sts=="0") { ?>
                                                    <select class="form-control select2" name="bankacc_id" id="bankacc_id">
                                                        <option value="">--- Select Bank ---</option>
                                                        <?php
                                                            if ($fetch->ptype=="Corporate") {
                                                                //echo"SELECT * FROM `fin_bankaccount` WHERE `status`='1'";
                                                                $banksnqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `status`='1'");
                                                            }else{
                                                                //echo "SELECT * FROM `fin_bankaccount` WHERE `orgid`='$fetch->ptype_org' AND `status`='1'";
                                                                $banksnqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `orgid`='$fetch->ptype_org' AND `status`='1'");
                                                            }
                                                            while ($fthbanksn = mysqli_fetch_object($banksnqr)) {
                                                                echo "<option value='".$fthbanksn->id."'>".$fthbanksn->accnm."</option>";
                                                            }
                                                        ?>
                                                    </select>
                                                <?php }else{        
                                                    $msgqr1 = mysqli_query($con, "SELECT x.`id`,x.`payreq_id`,x.`bank_id`,y.`accnm` FROM `fin_all_payment_finapprv` x, `fin_bankaccount` y WHERE x.`bank_id`=y.`id` AND x.`payreq_id`='$fetch->id'");
                                                    $getbank = mysqli_fetch_object($msgqr1);
                                                ?>
                                                    <input type="hidden" name="bankacc_id" id="bankacc_id" value="<?php echo $getbank->bank_id;?>">
                                                    <input type="" readonly class="form-control" value="<?php echo $getbank->accnm;?>">
                                                <?php } ?>
                                                <div class="col-md-12" id="errorpymnt_dt" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="pymnt_dtmsg"></strong>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="pymnt_dt">Approve Message:</label>
                                                <textarea name="apprvmesg" id="apprvmesg" class="form-control"></textarea>
                                                <div class="col-md-12" id="errorpymnt_dt" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="pymnt_dtmsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class=" table-responsive">
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" id="reqtype" value="1">
                                        <input type="hidden" name="" id="appstg" value="<?php echo $apprvstg; ?>">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <button type="button" onclick="updtsts(1)" class="btn btn-danger submitBtn" >Approve</button>
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal" id="exprejbtn">
                    <div class="modal-dialog modal-lg" style="width: 600px;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <form name="form" id="newModalForm" method="POST" class="forms-sample" action="" enctype="multipart/form-data">
                                    <div class="form-row" >
                                        <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="pymnt_dt">Reject Message</label>
                                                <input type="hidden" id="reqtype" value="1">
                                                <textarea name="rejmesg" id="rejmesg" class="form-control"></textarea>
                                                <div class="col-md-12" id="errorpymnt_dt" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="pymnt_dtmsg"></strong>
                                                </div>
                                                <input type="hidden" name="bankacc_id" id="bankacc_id" value="0">
                                                <input type="hidden" name="" id="rejappstg" value="<?php echo $rejstg; ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class=" table-responsive">
                                    </div>
                                    <div class="modal-footer">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <button type="button" onclick="updtsts(2)" class="btn btn-danger submitBtn" >Reject</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>                                                    
                    </div>
                </div>
            <?php } ?>
            <?php
                if (($fthpr->bank_payment_sts == "4" || $fthpr->bank_payment_sts == "5" || $fthpr->bank_payment_sts == "6")  && $fetchqapprv1->repayment_apprv==$sessionid) {
                include 'banking_payment_approval_trail.php';
            ?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h5 class="fw-bolder border-bottom"><h4 class="m-1"><span style="color: #191970">Repayment Review Section Info:-</span></h5>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="col-lg-12">
                                <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                            </div>
                        </div>
                        <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                            <div class="col-lg-4" style="margin-top: 10px; margin-bottom: 20px;"></div>
                            <div class="col-lg-4" style="margin-top: 10px; margin-bottom: 20px;">
                            <div>
                            <button type="button" onclick="Repayment()"  class="btn btn-success mr-2 approvalbtn" data-toggle="modal" data-target="#repapprvbtn"> Approve</button>
                        </div>
                    </div>
                </div>
                <div class="modal" id="repapprvbtn">
                    <div class="modal-dialog modal-lg" style="width: 600px;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <form name="form" id="newModalForm" method="POST" class="forms-sample" action="" enctype="multipart/form-data">
                                    <div class="form-row" >
                                        <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="pymnt_dt">Repayment Approve Message</label>
                                                <input type="hidden" id="reqtype" value="1">
                                                <textarea name="rep_apprvmesg" id="rep_apprvmesg" class="form-control"></textarea>
                                                <div class="col-md-12" id="errorpymnt_dt" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="pymnt_dtmsg"></strong>
                                                </div>
                                                <input type="hidden" name="bankacc_id" id="bankacc_id" value="0">
                                                <input type="hidden" name="" id="rep_appstg" value="0">
                                            </div>
                                        </div>
                                    </div>
                                    <div class=" table-responsive">
                                    </div>
                                    <div class="modal-footer">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <button type="button" onclick="updtsts(3)" class="btn btn-danger" data-dismiss="modal">Approve</button>
                                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <div class="modal fade" id="getCodeModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title"></h4>
                        </div>
                        <div class="modal-body" style="padding-top:20px;overflow-y: auto;max-height: calc(100vh - 200px);">
                            <div class="form-row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                    <input type="text" name="fdts" id="fdts" value="<?php echo $firdts; ?>" class="form-control" onblur="showempledger(this.value)">
                                </div>  
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                    <input type="text" name="tdts" id="tdts" value="<?php echo $firdt; ?>" class="form-control" onblur="showempledger(this.value)">
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                    <select name="org" id="org" class="form-control" onchange="showempledger(this.value)">
                                        <option value="1000">All</option>
                                        <?php 
                                            $sqll = mysqli_query($con,"select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
                                            while($rr = mysqli_fetch_object($sqll)){
                                                $ids = $rr->id;
                                                $organisation = $rr->organisation;
                                        ?>
                                        <option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option>
                                        <?php  } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            <div id="getCode"></div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="gethistModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">Manufacture Debtors Ledger Statement</h4>
                        </div>
                        <div class="modal-body" id="gethist" style="padding-top:0px;"></div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Banita Mam Coding End -->
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php');?>
<!-- Banita Mam Code -->
<script>
    $(document).ready(function() {
        var actoid = $("#actoid").val();
        if(actoid != ''){
            $.ajax(
            {
                url:"ajax/checkempid1.php",
                data:{actoid:actoid},
                type:'POST',
                success:function(hulk)
                {
                    var sd = $.trim(hulk);
                    var str = sd;
                    var dprtinfo = str.split("*");
                    var getinttype = Math.sign(dprtinfo[1]);
                    if (getinttype=="1") {
                      var baltype = "Credit";
                    }else if(getinttype=="-1"){
                      var baltype = "Debit";
                    }else if(getinttype=="0"){
                      var baltype = "";
                    }
                    if (dprtinfo[1] =="0.00") {
                        var famnt = parseInt(dprtinfo[0])- parseInt(dprtinfo[2]);
                    }
                    if(baltype=="Debit") {
                        var chkamnt = parseInt(dprtinfo[0])+ parseInt(dprtinfo[1]);
                        var famnt = parseInt(chkamnt)- parseInt(dprtinfo[2]);
                    }
                    if(baltype=="Credit") {
                        var chkamnt = parseInt(dprtinfo[0])+ parseInt(dprtinfo[1]);
                        var famnt = parseInt(chkamnt)- parseInt(dprtinfo[2]);
                    }
                    $('.dbtcrdbal').html(dprtinfo[1] + ' ' + baltype);
                   //document.getElementById("dbtcrdbal").html = dprtinfo[1] + ' ' + baltype;
                }
            });
        }
    });
    function showallempledger(){
        var cust_id=$("#actoid").val();
        var from_date=$("#fdts").val();
        var to_date=$("#tdt").val();
        var orgns=$("#org").val();
        $.ajax({
            url: "payrequtil.php",
            type: "POST",
            data: {action : "singleempledgerstmt",cust_id:cust_id,from_date:from_date,to_date:to_date,orgns:orgns},
            success: function(res){
                $("#getCodeModal").modal("show");
                $("#getCode").html(res).show();
                $(".modal-title").html("Employee's Ledger Statement");
                /* $(".modal-body").html(res);*/
            }
        });
    }
    function showempledger(){
        var cust_id=$("#actoid").val();
        var from_date=$("#fdts").val();
        var tdt=$("#tdt").val();
        var tdts=$("#tdts").val();
        var to_date = tdts;
        var orgns=$("#org").val();
        $.ajax({
            url: "payrequtil.php",
            type: "POST",
            data: {action : "singleempledgerstmt",cust_id:cust_id,from_date:from_date,to_date:to_date,orgns:orgns},
            success: function(res){
                $("#getCodeModal").modal("show");
                $("#getCode").html(res).show();
                $(".modal-title").html("Employee's Ledger Statement");
                /* $(".modal-body").html(res);*/
            }
        });
    }
    function showemplepayment(){
        var cust_id=$("#actoid").val();
        $.ajax({
            url: "payrequtil.php",
            type: "POST",
            data: {action : "emppaymenthist",cust_id:cust_id},
            success: function(res){
                $("#gethistModal").modal("show");
                $("#gethist").html(res).show();
                /* $(".modal-body").html(res);*/
            }
        });
    }
    function showmodal(val){
        if (val=='1') {
            $("#expapprvbtn").modal("show");
        }
        if (val=='2') {
            $("#exprejbtn").modal("show");
        }             
    } 
    function Repayment(val){
        $("#repapprvbtn").modal("show");
    }
    function updtsts(val){
        if (val=="1") {
            var apprvmesg = $('#apprvmesg').val();
            var apprvstg = $('#appstg').val();
        }if (val=="2") {
            var apprvmesg = $('#rejmesg').val();
            var apprvstg = $('#rejappstg').val();
        }if (val=="3") {
            var apprvmesg = $('#rep_apprvmesg').val();
            var apprvstg = "0";
        }
         
        var stsval = val;
        var apprvr = $('#apprvid').val();
        var reqid = $('#payment_req_id').val();
        var bankid = $('#bankacc_id').val();
        var req_type = "2";
        var redireurl = 'bank_payment/manual_pending.php?requestfor=Expense';
        if(val=="1" && apprvmesg==""){
            alert('Message can not be empty.');
            $('#apprvmesg').focus();
        }
        else if(val=="2" && apprvmesg==""){
            alert('Message can not be empty.');
            $('#rejmesg').focus();
        }
        else if(val=="3" && apprvmesg==""){
            alert('Message can not be empty.');
            $('#rep_apprvmesg').focus();
        }else{
            $.ajax({
                //url: "<?php echo SITE_URL; ?>/basic/finance/payment/update_status.php",
                url: "<?php echo SITE_URL; ?>/basic/expense/panel/payment_reqst_by_me/update_status.php",
                method: "POST",
                data: {
                    stsval: stsval,
                    apprvmesg: apprvmesg,
                    reqid: reqid,
                    apprvr: apprvr,
                    bankid: bankid,
                    apprvstg: apprvstg,
                    req_type: req_type,
                },
                success: function(data) {
                    // alert("Approved Success");
                    // window.location.href = "<?php echo SITE_URL; ?>/basic/finance/"+redireurl;
                    if(data == 'duplicate'){
                       alert("Already Submitted"); 
                       window.location.href = "<?php echo SITE_URL; ?>/basic/finance/"+redireurl;
                    }else{
                        alert("Successfully approved");
                        window.location.href = "<?php echo SITE_URL; ?>/basic/finance/"+redireurl;
                    }
                }
            })
        }
    }
</script>
<!-- Banita Mam Code End -->
<!-- Chetan 2nd Approval Script -->
<script>
    $(document).ready(function(){
        $('#approve_Submit').on('click', function(event){
            var msg = $('#approve_rf').val();
            var aprform = $('#submitApproverForm');
            if (msg == '') {
                $('#approve_rf').css("border", "2px solid #ec1313");
                $('#approve_rf').focus();
                $('#approve_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_exp_payreq.php",
                data: aprform.serialize() + "&action=approve",
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Payment Request Approved',
                            text: 'Successfully Approved !',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function() {
                            //window.history.back();
                            window.location.reload();
                        });
                    }
                }
            });
        });

        $('#reject_Submit').on('click', function(event){
            var msg = $('#cancel_rf').val();
            var rejform = $('#submitRejectForm');

            if (msg == '') {
                $('#cancel_rf').css("border", "2px solid #ec1313");
                $('#cancel_rf').focus();
                $('#cancel_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_exp_payreq.php",
                data: rejform.serialize() + "&action=reject",
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Payment Request Rejected',
                            text: 'Successfully Rejected !',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function() {
                            //window.history.back();
                            window.location.reload();
                        });
                    }
                }
            });
        });

        $('#recheck_Submit').on('click', function(event){
            var msg = $('#color:red_rf').val();
            var recfrom =$('#submitRecheckForm');

            if(msg == ''){
                $('#recheck_rf').css("border", "2px solid #ec1313");
                $('#recheck_rf').focus();
                $('#recheck_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_exp_payreq.php",
                data: recfrom.serialize() + "&action=recheck",
                type: 'POST',
                success: function(data){
                    if(data == 1){
                        swal({
                            title: 'Payment Request Recheck',
                            text: 'Successfully Rechecked!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function(){
                           // window.history.back();
                           window.location.reload();
                        });
                    }
                }
            });
        });

        $('#hold_Submit').on('click', function(event){
            var msg = $('#hold_rf').val();
            var holform = $('#submitHoldForm');
            var holdDays = $('#hold_days').val();

            if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
                $('#hold_days').css("border", "2px solid #ec1313");
                $('#hold_days').focus();
                $('#hold_days_error').text("Please enter a valid number of days.").show();
                return false;
            }
            if(msg == ''){
                $('#hold_rf').css("border", "2px solid #ec1313");
                $('#hold_rf').focus();
                $('#hold_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_exp_payreq.php",
                data: holform.serialize() + "&action=hold",
                type: 'POST',
                success: function(data){
                    if(data == 1){
                        swal({
                            title: 'Payment Request Hold',
                            text: 'Successfully Hold!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function(){
                            //window.history.back();
                            window.location.reload();
                        });
                    }
                }
            });
        });

        $('#release_Submit,.release_Submit').on('click', function(event){
            var msg = $('#release_rf').val();
            var relform = $('#submitReleaseForm');

            if(msg == ''){
                $('#release_rf').css("border", "2px solid #ec1313");
                $('#release_rf').focus();
                $('#release_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_exp_payreq.php",
                data: relform.serialize() + "&action=release",
                type: 'POST',
                success: function(data){
                    if(data == 1){
                        swal({
                            title: 'Payment Request Release',
                            text: 'Successfully Release!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function(){
                            //window.history.back();
                            window.location.reload();
                        });
                    }
                }
            });
        });

        $('#fullname').on('input', function() {
            $(this).css("border", "");
            $('#object_error').hide();
        });

        $('#objct_Submit').on('click', function(event){
            var msg = $('#objct_rf').val();
            var objform = $('#submitObjectForm');
            var ObjFullname = $('#fullname').val();

            if (ObjFullname === '') {
                $('#fullname').css("border", "2px solid #ec1313");
                $('#fullname').focus();
                $('#object_error').text("Please Select Employee Name.").show();
                return false;
            }
            if(msg == ''){
                $('#objct_rf').css("border", "2px solid #ec1313");
                $('#objct_rf').focus();
                $('#objct_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_exp_payreq.php",
                data: objform.serialize() + "&action=object",
                type: 'POST',
                success: function(data){
                    if(data == 1){
                        swal({
                            title: 'Payment Request Object',
                            text: 'Successfully Object!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function(){
                            //window.history.back();
                            window.location.reload();
                        });
                    }
                }
            });
        });

        $('textarea').on('input', function() {
            $(this).css("border", "");
            $(this).next('.error-message').hide();
        });
        
    });
</script>
