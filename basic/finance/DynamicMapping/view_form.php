<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';
include_once('../../approvalmatrixfunction.php');  

$getid = $_GET['id'];
$sessionid = $_SESSION['ERP_SESS_ID'];
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;
$result = mysqli_query($con, " SELECT a.id,a.type_name, a.typeto_name, a.ac_no, a.date, a.employee_id,a.crateor,a.check_status,a.stage_no, b.organisation, c.id AS bank_account_id, c.accnm, c.accntnum, c.bnkname AS bank_id, fb.bnkname, fb.branch, fb.ifsc, fb.nickname, fbn.bankname AS main_bank_name,
e.fullname AS created_by_name FROM fin_dyanamic_maping a LEFT JOIN prj_organisation b ON a.type_name = b.id LEFT JOIN fin_bankaccount c ON a.typeto_name = c.id LEFT JOIN fin_bank fb ON c.bnkname = fb.id LEFT JOIN fin_bankname fbn
ON fb.nickname = fbn.id LEFT JOIN mstr_emp e  ON a.crateor = e.id  WHERE a.id = '$getid' LIMIT 1 ") or die(mysqli_error($con));

$employee_ids = [];
if ($row = mysqli_fetch_assoc($result)) {
    $id             = $row['id'];
    $orgid          = $row['type_name'];
    $bankid         = $row['typeto_name'];
    $ac_no          = $row['ac_no'];
    $organisation   = $row['organisation'];
    $bnkname        = $row['accnm'];
    $acc_number     = $row['accntnum'];
    $bank_id        = $row['bank_id'];
    $branch         = $row['branch'];
    $ifsc           = $row['ifsc'];
    $main_bank_name = $row['main_bank_name'];
    $bank_name      = $row['bnkname'];
    $nickname       = $row['nickname'];
    $created_by     = $row['created_by_name'];   
    $crateor_id     = $row['crateor'];
    $apval_status   = $row['check_status'];   // FIX: ab main table se seedha status
    $stage_no       = $row['stage_no'];       // FIX: ab main table se seedha stage
    $date           = $row['date'];
    if (!empty($row['employee_id'])) {
        $employee_ids = array_filter(array_map('trim', explode(',', $row['employee_id'])));
    }
}
?>
<div id="page-wrapper">
    <section class="top-sec">
        <!-- BACK BUTTON -->
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2" style="margin: auto;">
                <div class="list_icon text-right mt-1">
                    <a href="DynamicMapping.php">
                        <i class="fa-solid fa-square-left fa-2xl"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="row">
            <form name="form" method="post" id="myForm" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="m-0"> Dynamic Mapping </h4>
                        </div>
                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="types">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label> Organisation Name </label>
                                        <select name="org" id="org" class="form-control select2" disabled>
                                            <option value="">  --- Select --- </option>
                                            <?php
                                            $sql = mysqli_query($con,"SELECT id, organisation FROM prj_organisation ORDER BY id DESC" );
                                                while ($org = mysqli_fetch_assoc($sql)) {
                                                ?>
                                                <option
                                                    value="<?php echo $org['id']; ?>"
                                                    <?php if ($org['id'] == $orgid) { echo 'selected'; } ?>>
                                                    <?php echo htmlspecialchars($org['organisation']); ?>
                                                </option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label> Bank Name </label>
                                        <select name="bank" id="bank" class="form-control select2" disabled>
                                            <option value=""> --- Select --- </option>
                                            <?php
                                            $sql = mysqli_query($con, "SELECT id, accnm FROM fin_bankaccount  ORDER BY id DESC" );
                                            while ($bank = mysqli_fetch_assoc($sql)) {
                                                ?>
                                                <option value="<?php echo $bank['id']; ?>"
                                                 <?php if ($bank['id'] == $bankid)
                                                  {
                                                    echo 'selected'; } ?>>
                                                    <?php echo htmlspecialchars($bank['accnm']); ?>
                                                </option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>  Account Number </label>
                                        <input type="text" class="form-control"  id="typeno" name="typeno" value="<?php echo htmlspecialchars($acc_number); ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label> Main Bank Name </label>
                                        <input type="text" class="form-control" id="main_bank_name" value="<?php echo htmlspecialchars($main_bank_name); ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label> Bank Name </label>
                                        <input type="text"  class="form-control" value="<?php echo htmlspecialchars($bank_name); ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>
                                            Branch Name
                                        </label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($branch); ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label> IFSC Code </label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($ifsc); ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>
                                            Name of Employee
                                        </label>
                                        <select class="form-control select2" id="employee" name="employee[]" multiple="multiple" style="width:100%;"
                                          disabled>
                                            <?php
                                            $sqlEmp = mysqli_query($con, "SELECT id, fullname FROM mstr_emp WHERE status='1' ORDER BY fullname ASC");
                                            while ($emp = mysqli_fetch_assoc($sqlEmp)) {
                                                $selected = '';
                                                if (in_array($emp['id'],$employee_ids)) {
                                                    $selected = 'selected';
                                                }
                                                ?>
                                                <option
                                                    value="<?php echo $emp['id']; ?>"
                                                    <?php echo $selected; ?>>
                                                    <?php echo htmlspecialchars($emp['fullname']);
                                                      ?>
                                                </option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label> Created By</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($created_by); ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>  Created Date </label>
                                        <input type="text" class="form-control"  value="<?php echo htmlspecialchars($date); ?>" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h5 class="p-0 m-0">
                            Mode of payment details
                        </h5>
                    </div>
                    <div class="panel-body p-1">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive">
                            <table class="table table-bordered" style="margin-bottom: 0px;">
                                <thead>
                                    <tr>
                                        <th class="text-center align-middle"> Sl. No </th>
                                        <th class="text-center align-middle"> Mode Name </th>
                                        <th class="text-center align-middle"> Minimum Amount </th>
                                        <th class="text-center align-middle"> Maximum Amount </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $getpaymoder = mysqli_query($con, "SELECT a.*, c.mode_name FROM fin_dyanamic_maping_paymode a LEFT JOIN fin_dyanamic_maping b ON a.parent_id=b.id LEFT JOIN fin_dyanamic_payment_mode c ON a.mode_id=c.id WHERE b.id='$getid'");
                                    $sln = 0;
                                    while ($fthpaymode =mysqli_fetch_object($getpaymoder)) {
                                        ?>
                                        <tr>
                                            <td class="text-center align-middle"> <?php echo ++$sln; ?> </td>
                                            <td class="text-center align-middle"> <?php echo htmlspecialchars($fthpaymode->mode_name ); ?> </td>
                                            <td class="text-center align-middle"> <?php echo htmlspecialchars($fthpaymode->min_amt); ?> </td>
                                            <td class="text-center align-middle"> <?php echo htmlspecialchars($fthpaymode->max_amt); ?> </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h5 class="p-0 m-0">
                            Action History
                        </h5>
                    </div>
                    <div class="panel-body p-1">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive">
                            <table class="table table-bordered" style="margin-bottom: 0px;">
                                <thead>
                                    <tr>
                                        <th class="text-center align-middle">Sl. No </th>
                                        <th class="text-center align-middle">Creator </th>
                                        <th class="text-center align-middle"> Remark</th>
                                        <th class="text-center align-middle"> Message/ Instruction </th>
                                        <th class="text-center align-middle"> Date time </th>
                                        <th class="text-center align-middle"> IP Address </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $getbmsqr = mysqli_query($con,"SELECT b.*, a.fullname FROM fin_dyanamic_maping_his b LEFT JOIN mstr_emp a ON a.id=b.created_by WHERE b.parent_id=$getid");
                                    $sl = 1;
                                    while ($fthbms = mysqli_fetch_object($getbmsqr)) 
                                    {
                                        $remark = $fthbms->remark;
                                        $fullname = $fthbms->fullname;
                                        $descp = $fthbms->descp;
                                        $appv_ips = $fthbms->ip_address;
                                        $cret_date = date( "d-m-Y H:i:s", strtotime($fthbms->date));
                                        ?>
                                        <tr>
                                            <td class="text-center align-middle">
                                                <?php echo $sl; ?>
                                            </td>
                                            <td class="text-center align-middle">
                                                <?php echo htmlspecialchars($fullname); ?>
                                            </td>
                                            <td class="text-center align-middle">
                                                <?php echo htmlspecialchars($remark); ?>
                                            </td>
                                            <td class="text-center align-middle">
                                                <?php echo htmlspecialchars($descp); ?>
                                            </td>
                                            <td class="text-center align-middle">
                                                <?php echo $cret_date; ?>
                                            </td>
                                            <td class="text-center align-middle">
                                                <?php echo htmlspecialchars($appv_ips); ?>
                                            </td>
                                        </tr>
                                        <?php
                                        $sl++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- ===================== APPROVAL SECTION (updated: status/stage ab fin_dyanamic_maping se seedha, history sirf trail ke liye) ===================== -->
                     <?php
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $menuurl   = 'finance/DynamicMapping/DynamicMapping.php';
                        $menuid    = getMenuById($con, $menuurl);
                        $total_aprv_stage = getTotalapprovalstage($con, $menuid);

                        $gettable   = 'fin_dyanamic_maping_his';
                        $colfield1  = 'parent_id';
                        $colfield2  = 'approved_by';
                        $colfield3  = 'check_status';
                        $refdata1   = $id;
                        $stageColumnHistory = 'stage_no';
                        $group_id_nm = 'group_id';
                        $tblid = 'id';

                        // FIX: $stage_no aur $apval_status ab upar hi fin_dyanamic_maping se aa chuke hain
                        if ($stage_no === null || $stage_no === '') { $stage_no = '0'; }
                        if ($apval_status === null || $apval_status === '') { $apval_status = '0'; }

                        // group_id abhi bhi history table ke last row se hi aayega
                        $where = "$colfield1 = '$refdata1' ORDER BY `$tblid` DESC LIMIT 1";
                        $group_id = getDbResult($con, $group_id_nm, $gettable, $where);

                        $dept_id     = getdeptid($con, $crateor_id);
                        $project_id  = 0;
                        $subproj_id  = 0;
                        $orgn_id     = $orgid;   // = a.type_name
                        $request_amount = 0;

                        $appfirstid = checkbutton($con,$menuid,$stage_no,$apval_status,$project_id,$subproj_id,$dept_id,$request_amount,$gettable,$colfield1,$refdata1,$colfield2,$colfield3,$crateor_id,$stageColumnHistory,$orgn_id, $group_id_nm, $group_id);

                        $approver = explode(',', $appfirstid);
                        $cntapprvrs = count($approver);
                        $appr_code = ($apval_status == 1) ? "post" : "during";

                        $approver_query = mysqli_query($con, "SELECT `approved_by` FROM fin_dyanamic_maping_his WHERE parent_id = '$id' AND check_status = '4' ORDER BY `id` DESC LIMIT 1");
                        $dm_approver = mysqli_fetch_object($approver_query);
                        $approved_by = $dm_approver ? $dm_approver->approved_by : null;

                        $qry = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name");

                        $tab_query = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
                    ?>

                    <!-- Approval Buttons Section -->
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                        <div class="panel panel-default">
                            <?php if ((in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4 )) || (!in_array($sessionid, $approver) && $apval_status == 4 && $approved_by == $sessionid)) { ?>
                            <div class="panel-heading clearfix p-1 bg-dark">
                                <div class="pull-left">
                                    <div class="nav nav-pills">
                                        <?php  while ($fetch = mysqli_fetch_array($qry)) { 
                                            if( $apval_status != 4 && $fetch['name']!="Release"){
                                        ?>
                                        <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                            data-toggle="tab" aria-expanded="false"
                                            style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                        <?php }else if($fetch['name']=="Release" && $apval_status == 4 && $approved_by == $sessionid){ ?>
                                        <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                            data-toggle="tab" aria-expanded="false"
                                            style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                        <?php }} ?>
                                    </div>
                                </div>
                            </div>
                            <div class="panel-body p-1">
                                <div class="tab-content p-0">
                                    <?php
                                    $qry2 = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name");
                                    while ($fetch1 = mysqli_fetch_array($qry2)) { 
                                    ?>
                                    <div class="tab-pane fade <?php if(isset($act_rels) && $act_rels != '') {echo $act_rels;} ?>"
                                        id="tab_<?php echo $fetch1['name']; ?>">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                            id="submit<?php echo $fetch1['name']; ?>Form">
                                            <div class="row">
                                                <?php if ($fetch1['name'] == "Hold" ) { ?>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label>Hold Days</label>
                                                        <input type="number" class="form-control" name="hold_days" id="hold_days">
                                                        <div class="error-message" id="hold_days_error" style="color: red; display: none;">Please enter a valid number of days.</div>
                                                    </div>
                                                </div>
                                                <?php } ?>
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <label for="cancel_rf">
                                                                <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?> Reason</h5>
                                                            </label>
                                                            <textarea class="form-control"
                                                                name="<?php echo $fetch1['name']; ?>"
                                                                id="<?php echo $fetch1['name']; ?>" rows="3"
                                                                style="resize: none;" required=""
                                                                placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                            <div class="error-message" id="<?php echo $fetch1['name']; ?>_error" style="color: red; display: none;">Please enter a message.</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="apval_status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $crateor_id; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <input type="hidden" name="group_id" value="<?= $group_id; ?>" id="group_id">
                                                    <input type="hidden" name="orgid" value="<?= $orgid; ?>" id="orgid">

                                                    <?php while ($fetch_button = mysqli_fetch_array($tab_query)){
                                                            $button_active = $fetch_button['name'];
                                                        } ?>
                                                    <input type="hidden" name="dynamic_button" value="<?= $button_active; ?>" id="dynamic_button">
                                                    <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                        id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                        class="btn btn-success mr-2 mt-4"
                                                        onclick="tab_submit('<?php echo $fetch1['name']; ?>')">Submit
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <?php } ?>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>

                    <!-- Approval Trail -->
                    <?php
                        $fdhistry = mysqli_query($con, "SELECT * FROM `fin_dyanamic_maping_his` WHERE `parent_id` = $id ORDER BY `id` ASC");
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
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                                                    class="text-decoration-none"> <i
                                                        class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details :</a>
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
                                                                <th class="text-center">Trail Date and Time</th>
                                                                <th class="text-center">IP Address</th>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $i = 1; 
                                                                while ($trow = mysqli_fetch_object($fdhistry)) {
                                                                    $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $trow->approved_by");
                                                                    $employee = mysqli_fetch_object($employeeQuery);
                                                            ?>
                                                                <tr>
                                                                    <td class="text-center"><?php echo $i; ?></td>
                                                                    <td class="text-center"><?php echo $trow->remark ? htmlspecialchars($trow->remark) : 'Not Available'; ?></td>
                                                                    <td class="text-center"><?php echo $employee ? htmlspecialchars($employee->fullname) : 'Not Available'; ?></td>
                                                                    <td class="text-center"><?php echo $trow->message ? htmlspecialchars($trow->message) : 'Not Available'; ?></td>
                                                                    <td class="text-center">
                                                                        <?php         
                                                                            $created_on = $trow->date;
                                                                            $con_datefomat = getdateformat($con);
                                                                            $con_dt = $created_on ? date($con_datefomat, strtotime($created_on)) : '';
                                                                            $your_array = $created_on ? explode(" ", $created_on) : ['',''];
                                                                        ?>
                                                                        <?php echo $con_dt." ".($your_array[1] ?? ''); ?></td>
                                                                    <td class="text-center">
                                                                        <?php echo $trow->ip_address ? htmlspecialchars($trow->ip_address) : 'Not Available'; ?></td>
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
                    <!-- ===================== END APPROVAL SECTION ===================== -->
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>

<script>

    function tab_submit(tab_name) {
        var msg = $('#' + tab_name).val();
        var errorDiv = $('#' + tab_name + '_error');
        var rejform = $('#submit' + tab_name + 'Form');

        if (tab_name == "Hold") {
            var holdDays = $('#hold_days').val();

            if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
                $('#hold_days').css("border", "2px solid #ec1313");
                $('#hold_days').focus();
                $('#hold_days_error').text("Please enter a valid number of days.").show();
                return false;
            }
        }

        if (msg == '') {
            $('#' + tab_name).css("border", "2px solid #ec1313");
            $('#' + tab_name).focus();
            errorDiv.text("Please enter a message.").show();
            return false;
        }

        $.ajax({
            url: "submit_dynamic_apvl.php",
            data: rejform.serialize() + "&action=" + tab_name,
            type: 'POST',
            beforeSend: function() {
                $('#loading').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                if (data == 1) {
                    swal({
                        title: 'Dynamic Mapping ' + tab_name,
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
        return $words[10 * floor($number / 10)] . ($number % 10 > 0 ? ' ' . $words[$number % 10] : '');
    }
    if ($number < 1000) {
        return $words[floor($number / 100)] . ' Hundred' . ($number % 100 > 0 ? ' ' . numToWordsRec($number % 100) : '');
    }
    if ($number < 100000) {
        return numToWordsRec(floor($number / 1000)) . ' Thousand' . ($number % 1000 > 0 ? ' ' . numToWordsRec($number % 1000) : '');
    }
    if ($number < 10000000) {
        return numToWordsRec(floor($number / 100000)) . ' Lakh' . ($number % 100000 > 0 ? ' ' . numToWordsRec($number % 100000) : '');
    }
    return numToWordsRec(floor($number / 10000000)) . ' Crore' . ($number % 10000000 > 0 ? ' ' . numToWordsRec($number % 10000000) : '');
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