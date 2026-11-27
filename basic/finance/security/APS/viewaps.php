<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include "../securityfunctions.php";
$db = new securityfunctions($con);
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
require_once '../../../new_header.php' ?>

<title>View APS : Suryam Group</title>
<?php
define("SITE_URL", "/erp");

//$history = "-1";

function numberToWords($number)
{
    $hyphen      = '-';
    $conjunction = ' and ';
    $separator   = ', ';
    $negative    = 'negative ';
    $decimal     = ' point ';
    $dictionary  = [
        0                   => 'zero',
        1                   => 'one',
        2                   => 'two',
        3                   => 'three',
        4                   => 'four',
        5                   => 'five',
        6                   => 'six',
        7                   => 'seven',
        8                   => 'eight',
        9                   => 'nine',
        10                  => 'ten',
        11                  => 'eleven',
        12                  => 'twelve',
        13                  => 'thirteen',
        14                  => 'fourteen',
        15                  => 'fifteen',
        16                  => 'sixteen',
        17                  => 'seventeen',
        18                  => 'eighteen',
        19                  => 'nineteen',
        20                  => 'twenty',
        30                  => 'thirty',
        40                  => 'forty',
        50                  => 'fifty',
        60                  => 'sixty',
        70                  => 'seventy',
        80                  => 'eighty',
        90                  => 'ninety',
        100                 => 'hundred',
        1000                => 'thousand',
        1000000             => 'million',
        1000000000          => 'billion',
        1000000000000       => 'trillion',
        1000000000000000    => 'quadrillion',
        1000000000000000000 => 'quintillion'
    ];

    if (!is_numeric($number)) {
        return false;
    }

    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
        // overflow
        trigger_error(
            'numberToWords only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
            E_USER_WARNING
        );
        return false;
    }

    if ($number < 0) {
        return $negative . numberToWords(abs($number));
    }

    $string = $fraction = null;

    if (strpos($number, '.') !== false) {
        list($number, $fraction) = explode('.', $number);
    }

    switch (true) {
        case $number < 21:
            $string = $dictionary[$number];
            break;
        case $number < 100:
            $tens   = ((int) ($number / 10)) * 10;
            $units  = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
            break;
        case $number < 1000:
            $hundreds  = $number / 100;
            $remainder = $number % 100;
            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
            if ($remainder) {
                $string .= $conjunction . numberToWords($remainder);
            }
            break;
        default:
            $baseUnit = pow(1000, floor(log($number, 1000)));
            $numBaseUnits = (int) ($number / $baseUnit);
            $remainder = $number % $baseUnit;
            $string = numberToWords($numBaseUnits) . ' ' . $dictionary[$baseUnit];
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= numberToWords($remainder);
            }
            break;
    }

    if (null !== $fraction && is_numeric($fraction)) {
        $string .= $decimal;
        $words = [];
        foreach (str_split((string) $fraction) as $num) {
            $words[] = $dictionary[$num];
        }
        $string .= implode(' ', $words);
    }

    return $string;
}

function amountInWords($amount)
{
    $wholePart = floor($amount);
    $fractionalPart = round(($amount - $wholePart) * 100);

    $words = numberToWords($wholePart);
    if ($fractionalPart > 0) {
        $words .= ' point ' . numberToWords($fractionalPart);
    }

    return ucfirst($words) . ' rupees only';
}


?>



<body>
    <div id="wrapper">
    <?php   
        $id=$_GET['id'];
        
        $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_apsdtls` WHERE `id`=".$id);
        
        $fetch = mysqli_fetch_object($sql_fetch);

        $aps_date = $fetch->apsd_dt;
        $aps_dateformat = getdateformat($con); //D-M-Y
        $aps_date = date($aps_dateformat, strtotime($aps_date));

        $return_dt = $fetch->return_dt;
        $return_datefomat = getdateformat($con); //D-M-Y
        $return_dt = date($return_datefomat, strtotime($return_dt));


        $totalAmountInWords = amountInWords($fetch->aps_amnt);
    ?>
        <div id="page-wrapper">

            <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success fw-bolder p-3 text-center">APS Details
                    <span class="float-right list_icon mt-1">
                    <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
                
        </div>
       

            <!-- /.row -->
            <div class="row">

                <!-- Body Starts Here -->
                <div class="col-lg-12">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h5 class="fw-bolder border-bottom">Basic:</h5>
                    <form name="form" method="post" class="forms-sample">
                        <div class="form-row mt-1">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="orgn">APS No: </label>
                                    <?php echo "aps".$fetch->id; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="orgn">Organisation: </label>
                                    <?php $slctor= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                        $fetorg= mysqli_fetch_object($slctor); 
                                        echo $fetorg->organisation;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="orgn">Department: </label>
                                    <?php  $deptid = $fetch->dept_aps;
                                $sqry = mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                $fetchst = mysqli_fetch_object($sqry);
                                echo $department = $fetchst->department;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Tender No.:</label>
                                    <?php 
                                    $tend = mysqli_query(
                                $con,
                                "SELECT `order_entry_id` FROM `tend_loi` WHERE `id`='$fetch->aps_tender_no'"
                            );
                            $fted = mysqli_fetch_object(
                                $tend
                            );
                            echo $fted->order_entry_id;?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">State:</label>
                                    <?php $bds = $fetch->state_aps;

                                    $sqry = mysqli_query(
                                        $con,
                                        "SELECT * FROM `prj_state` WHERE `id`='$bds'"
                                    );

                                    $fetchst = mysqli_fetch_object(
                                        $sqry
                                    );

                                    echo $fetchst->sname; ?>
                                </div>
                            </div>
                            
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">APS Amount:</label>
                                    <?php echo $fetch->aps_amnt; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">APS Date:</label>
                                    <?php echo $aps_date; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Returnable Date:</label>
                                    <?php echo $return_dt; ?>
                                </div>
                            </div>
                            
                            <h6><label for="orgn">APS Security Details:</label></h6>
                            
                            <div class="col-lg-12">
                    <div class="form-group">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>SL No.</th>
                                    <th>Security Type</th>
                                    <th>No.</th>
                                    <th>Amount</th>
                                    <th>Amount Used</th>
                                    <th>Remaining Amount</th>
                                </tr>
                            </thead>
                            <?php
                            $sl = 1;
                            $slctapnd = mysqli_query($con, "SELECT * FROM `fin_apsapndtls` WHERE `aps_id`='$fetch->id'");
                            $count_emda = mysqli_num_rows($slctapnd);
                            if ($count_emda > 0) {
                                while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
                                    if ($fetchbgap->secrytpe == 'FD') {
                                        $getdpr = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fetchbgap->docno_emd'");
                                        $getnmdprts = mysqli_fetch_object($getdpr);
                                        $accno = $getnmdprts->fd_no;
                                    } elseif ($fetchbgap->secrytpe == 'BG') {
                                        $getdpr = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$fetchbgap->docno_emd'");
                                        $getnmdprts = mysqli_fetch_object($getdpr);
                                        $accno = $getnmdprts->bgdoc_no;
                                    } elseif ($fetchbgap->secrytpe == 'DD') {
                                        $getdpr = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$fetchbgap->docno_emd'");
                                        $getnmdprts = mysqli_fetch_object($getdpr);
                                        $accno = $getnmdprts->dd_no;
                                    } elseif ($fetchbgap->secrytpe == 'TD' || $fetchbgap->secrytpe == 'TC' || $fetchbgap->secrytpe == 'RTGS' || $fetchbgap->secrytpe == 'Others') {
                                        $accno = $fetchbgap->docno_emd;
                                    }
                                    $ammount = $fetchbgap->amtfd_emd;
                                    if ($fetchbgap->secrytpe == 'FD') {
                                        $usedammount = $fetchbgap->fdamt_usdg;
                                    } else {
                                        $usedammount = $ammount;
                                    }
                                    if ($fetchbgap->secrytpe == 'FD') {
                                        $amount_remain = $fetchbgap->ramtfd_emd;
                                    } else {
                                        $amount_remain = 0.00;
                                    }
                                    $fin_fddDetails = mysqli_query($con, "SELECT fd_no,fd_amt FROM `fin_fddtls` WHERE `id` = '$fetchbgap->docno_emd'");
                                    $fetchfdDetails = mysqli_fetch_assoc($fin_fddDetails);
                            ?>
                                    <tbody>
                                        <tr>
                                            <td><?php echo $sl; ?></td>
                                            <td><?php echo $fetchbgap->secrytpe; ?></td>
                                            <td><?php echo $accno; ?></td>
                                            <td><?php echo $ammount; ?></td>
                                            <td><?php echo $usedammount; ?></td>
                                            <td><?php echo $amount_remain; ?></td>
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
                            <label for="tol_words">Total Amount in Words</label>
                            <input type="text" name="tol_words" value="<?php echo $totalAmountInWords; ?>" class="form-control" readonly>
                        </div>
                    </div>
                </div>
                            
                            
                           
           </div>
        </div>
                          
                            
                        </div>
                    </form>
                </div>
            
                <?php
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $menuurl = 'finance/security/APS/allaps.php';
                $menuid = getMenuById($con,$menuurl); 
                $total_aprv_stage = getTotalapprovalstage($con,$menuid); 
                $apsdocs = mysqli_query($con,"SELECT `stage_no`,`status`,`created_by` FROM fin_apsdtls WHERE  id = '$id' ");
                $apsdata = mysqli_fetch_object($apsdocs);
                $stage_no =  $apsdata->stage_no;
                
                $created_by = $apsdata->created_by;
                $apval_status = $apsdata->status;
                $gettable = 'fin_aps_enquiry_msgs';
                $colfield1 = 'aps_id';
                $colfield2 = 'created_by';
                $colfield3 = 'check_status'; 
                $refdata1 = $fetch->id;
                $dept_id = getdeptid($con,$created_by);
                $project_id='';
                $subproj_id='';
                $request_amount= $apsdata->aps_amnt;
                $appfirstid =  checkbutton($con,$menuid,$stage_no,$apval_status,$project_id,$subproj_id,$dept_id,$request_amount,$gettable,$colfield1,$refdata1,$colfield2,$colfield3,$created_by);
                $approver=explode(',', $appfirstid);
                $cntapprvrs = count($approver);
                $appr_code = "";
                if ($apval_status == 1) {
                    $appr_code = "post";
                }else{
                    $appr_code = "during";
                }

                //$emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
               // $emp_created = mysqli_fetch_object($emp_dtls);
              //  $created_nm = $emp_created->fullname;
                $last_id = $parent_id; 
    
    $notificationmsg="APS No: ". $colfield1 ."  approved by approver :  ". $created_by . "Now Waiting For Your Approval"; //notification msg
    sendWfnotification($con, $notificationmsg, $last_id, "Financer", '0', $request_amount, $employeeid, "finance/security/APS/allaps.php", $sessionid);
    saveNotice($con, $last_id, "APS No", '0', $menuurl, $request_amount, $notificationmsg, $employeeid, $_SESSION['ERP_SESS_ID'], $datetime);
    
                $qry = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name");

                $tab_query = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
                
            ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                    <div class="panel panel-default">
                        <?php if (in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4 )) { ?>
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">

                                <div class="nav nav-pills">
                                    <?php  while ($fetch = mysqli_fetch_array($qry)) { 
                                        if( $apval_status != 4 && $fetch['name']!="Release"){
                                            
                                    ?>

                                    <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                        data-toggle="tab" aria-expanded="false"
                                        style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php }else if($fetch['name']=="Release" && $apval_status == 4){ ?>
                                    <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                        data-toggle="tab" aria-expanded="false"
                                        style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php
                                 }
                                }?>

                                </div>
                            </div>
                        </div>
                        <div class="panel-body p-1">
                            <div class="tab-content p-0">
                                <?php
                                $qry2 = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name");
                                while ($fetch1 = mysqli_fetch_array($qry2)) { 
                                    
                                ?>

                                <div class="tab-pane fade <?php if($act_rels != '') {echo $act_rels;}else{$act_rels == '';}?>"
                                    id="tab_<?php echo $fetch1['name']; ?>">
                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                        id="submit<?php echo $fetch1['name']; ?>Form">
                                        <div class="row">
                                            <?php if ($fetch1['name'] == "Hold" ) { ?>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                <div class="form-group">
                                                    <label>Hold Days</label>
                                                    <input type="number" class="form-control" name="hold_days"
                                                        id="hold_days">
                                                    <div class="error-message" id="hold_days_error"
                                                        style="color: red; display: none;">Please enter a valid number
                                                        of days.</div>
                                                </div>
                                            </div>
                                            <?php } 
                                            if($fetch['name'] != "Release"){
                                            
                                            $act_rels="";   
                                            } ?>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <label for="cancel_rf">
                                                            <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?>
                                                                Reason</h5>
                                                        </label>

                                                        <textarea class="form-control"
                                                            name="<?php echo $fetch1['name']; ?>"
                                                            id="<?php echo $fetch1['name']; ?>" rows="3"
                                                            style="resize: none;" required=""
                                                            placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                        <div class="error-message"
                                                            id="<?php echo $fetch1['name']; ?>_error"
                                                            style="color: red; display: none;">Please enter a message.
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id"
                                                    id="parent_id">
                                                <input type="hidden" name="menu_id" value="<?= $menuid; ?>"
                                                    id="menu_id">
                                                <input type="hidden" name="apval_status" value="<?= $apval_status; ?>"
                                                    id="apval_status">
                                                <input type="hidden" name="created_by" value="<?= $created_by; ?>"
                                                    id="created_by">
                                                <input type="hidden" name="stage_no" value="<?= $stage_no; ?>"
                                                    id="stage_no">

                                                <?php while ($fetch_button = mysqli_fetch_array($tab_query)){
                                                        $button_active = $fetch_button['name'];
                                                    } ?>
                                                <input type="hidden" name="dynamic_button"
                                                    value="<?= $button_active; ?>" id="dynamic_button">
                                                <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                    id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                    class="btn btn-success mr-2 mt-4"
                                                    onclick="tab_submit('<?php echo $fetch1['name']; ?>')">Submit
                                                </button>
                                                
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <?php }
                                    ?>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <?php
              
                    $fdhistry = mysqli_query($con, "SELECT * FROM `fin_aps_enquiry_msgs` WHERE `aps_id` = $id ORDER BY  `id`  ASC");
                    if (mysqli_num_rows($fdhistry) > 0){
                    ?>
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
                                                                    <?php         
                                                                        $created_on = $row->created_on;
                                                                        $con_datefomat = getdateformat($con); //D-M-Y
                                                                        $con_dt = date($con_datefomat, strtotime($created_on));
                                                                        $your_array = explode(" ", $created_on);
                                                                    ?>
                                                                    <?php echo $con_dt." ".$your_array[1]; ?></td>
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
                    <?php } ?>
                </div>
                
                </div>

                </div>

            </div>

        </div>
        <?php require_once "../../../new_footer.php"; ?>
    </div>

    <script>
        function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }
        document.getElementById("defaultOpen").click();
    </script>
    <script>
        function tab_submit(tab_name) {
        var msg = $('#' + tab_name).val();
        var errorDiv = $('#' + tab_name + '_error');
        var rejform = $('#submit' + tab_name + 'Form');
        
        if (tab_name == "Hold") { 
        var holdDays = $('#hold_days').val();

        if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <=
            0) {
            $('#hold_days').css("border", "2px solid #ec1313");
            $('#hold_days').focus();
            $('#hold_days_error').text(
                "Please enter a valid number of days.").show();
            return false;
        }
        } 

        if (msg == '') {
            $('#' + tab_name).css("border",
                "2px solid #ec1313");
            $('#' + tab_name).focus();
            errorDiv.text("Please enter a message.").show();
            return false;
        }

        $.ajax({
            url: "submit_aps_dtls.php",
            data: rejform.serialize() +
                "&action=" + tab_name,
            type: 'POST',
            beforeSend: function() {
            $('#loading').html(
                '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                if (data == 1) {
                    swal({
                        title: 'APS ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#DD6B55'
                    }, function() {
                        window.history.back();
                    });
                }
            }
        });


    }
    </script>
</body>

</html>