<?php
require_once('../../../config.php');
// require_once('../../../auth.php');
require_once('../../../new_header.php');
require_once('../../dbFun.php');
include('../../../approvalmatrixfunction.php');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
?>
<title>Employee PayLifyCycle Management : Suryam Group</title>
<?php
function getSubtypelinkid($con, $lnkwith)
{
    // Prepare the query
    $stmt = $con->prepare("SELECT id FROM fin_grouping_subtype WHERE lnkwith LIKE ?");
    if (!$stmt) {
        // Log or handle prepare error
        die("Prepare failed: " . $con->error);
    }

    $stmt->bind_param("s", $lnkwith);

    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }

    $stmt->bind_result($id);
    $subtypeIds = [];
    while ($stmt->fetch()) {
        $subtypeIds[] = $id;
    }
    $stmt->close();

    // Convert the array of IDs to a comma-separated string
    return implode(',', $subtypeIds);
}

function formatIndianCurrency($amount)
{
    $total_amount_str = number_format($amount, 2, '.', '');
    $decimal_part = substr($total_amount_str, -3);
    $num = substr($total_amount_str, 0, -3);

    // Apply Indian numbering format manually
    $last3 = substr($num, -3);
    $rest_units = substr($num, 0, -3);
    if ($rest_units != '') {
        $last3 = ',' . $last3;
    }
    return preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest_units) . $last3 . $decimal_part;
}

// $sessionid = $_SESSION['ERP_SESS_ID'];
$db = new dbFun($con);

$employeeid = $_GET['empid'];
$query = mysqli_query($con, "SELECT `id`, `mstr_ref_id`, `status`, `fullname`, `contact`, `uemail`, `designation`, `gender`, `addr`, `uname`, `upass`, `utype`, `created_on`, `auth_key`, `work_status`, `login_attempt`, `reset_link_token`, `android_id`, `mnu_class`, `role`, `updated_at` FROM `mstr_emp` WHERE `id`='$employeeid'");
$fetch = mysqli_fetch_object($query);

$bene_id = $employeeid;
$lnkwith = 'mstr_emp';
$subtypes = getSubtypelinkid($con, $lnkwith);
?>
<style>
    .wrapped-text {
        word-wrap: break-word;
        max-width: 200px;
    }

    .custom-tooltip.bs-tooltip-top .tooltip-arrow::before {
        border-top-color: #4a4a4a;
    }

    .custom-tooltip.bs-tooltip-top {
        background-color: #4a4a4a;
        color: #f1f1f1;
        border-radius: 8px;
        font-size: 14px;
        padding: 10px 15px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.15);
    }

    .custom-tooltip .tooltip-inner {
        background-color: transparent;
        /* Match tooltip background color */
    }
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Employee PayLifyCycle View Details :
                    <span class="float-right list_icon mt-1">
                        <a href="javascript: history.go(-1)"><i class="fa-solid fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
                <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                    <div class="list_icon text-right mt-1" id="currentstatus">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf_emppaylife(<?php echo $employeeid; ?>);" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a onclick="downloadexcel_all(<?php echo $employeeid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-body">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pb-1 " style="padding-left: 0px !important;">
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="color: darkred;font-weight: bolder;">
                        <i class="fa fa-user-tie"></i>
                        <label for="Vend_name">Employee Name:</label>
                        <?php echo $fetch->fullname;; ?>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <i class="fa fa-id-card"></i>
                        <label for="depart_name">Employee Department Name:</label>
                        <?php
                        if (isset($_GET['empid'])) {
                            $sqlmove = mysqli_query($con, "SELECT x.ref_id, x.position, y.id,y.fullname AS name, y.status, d.dept_name, d.id AS dept_id, p.req_for FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN exp_payment_request p ON p.req_for = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND x.emp_name ='$employeeid'  
                                    UNION 
                                    SELECT x.ref_id, x.position, y.id, y.fullname AS name, y.status, d.dept_name, d.id AS dept_id, p.req_for FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN exp_payment_request p ON p.req_for = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id ='$employeeid' ");

                            if ($row = mysqli_fetch_assoc($sqlmove)) {
                                $departmentName = $row['dept_name'];
                                $departmentId = $row['dept_id'];
                                $deptIcons = [
                                    0 => '<i class="fa fa-laptop-code text-primary" title="IT CO-ORDINATE"></i>',
                                    1 => '<i class="fa fa-desktop text-primary" title="IT"></i>',
                                    2 => '<i class="fa fa-calculator text-danger" title="Finance"></i>',
                                    3 => '<i class="fa fa-file-contract text-warning" title="Tender"></i>',
                                    4 => '<i class="fa fa-flask text-success" title="R&D"></i>',
                                    5 => '<i class="fa fa-user-tie text-secondary" title="Management"></i>',
                                    6 => '<i class="fa fa-project-diagram text-info" title="Project"></i>',
                                    7 => '<i class="fa fa-tools text-dark" title="Maintenance"></i>',
                                    8 => '<i class="fa fa-hand-holding-usd text-success" title="Collection"></i>',
                                    9 => '<i class="fa fa-chart-bar text-primary" title="Commercial"></i>',
                                    10 => '<i class="fa fa-shopping-cart text-warning" title="Purchase"></i>',
                                    11 => '<i class="fa fa-users text-danger" title="HR"></i>',
                                    12 => '<i class="fa fa-bullhorn text-primary" title="Sales"></i>',
                                    13 => '<i class="fa fa-balance-scale text-success" title="Marketing"></i>',
                                    14 => '<i class="fa fa-hard-hat text-info" title="Project Site"></i>',
                                    15 => '<i class="fa fa-industry text-secondary" title="Manufacturing"></i>',
                                    16 => '<i class="fa fa-ellipsis-h text-muted" title="Others"></i>',
                                    17 => '<i class="fa fa-briefcase-medical text-danger" title="Medical"></i>',
                                    18 => '<i class="fa fa-globe text-success" title="NBI"></i>',
                                    19 => '<i class="fa fa-solar-panel text-warning" title="RESCO"></i>',
                                    20 => '<i class="fa fa-user-shield text-dark" title="Super Admin"></i>',
                                ];
                                echo isset($deptIcons[$departmentId]) ? $deptIcons[$departmentId] : '';
                                echo " <strong>$departmentName</strong>";
                            }
                        }
                        ?>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <i class="fa fa-users-cog designation-manager text-primary"></i>
                        <label for="designation_name">Employee Designation:</label>
                        <?php echo $fetch->designation; ?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <?php
                    if (isset($_GET['empid'])) {
                        $sqlmove = mysqli_query($con, "SELECT x.ref_id, x.position, y.id,y.fullname AS name, y.status, d.dept_name, p.req_for FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN exp_payment_request p ON p.req_for = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND x.emp_name ='$employeeid'  UNION SELECT x.ref_id, x.position, y.id, y.fullname AS name, y.status, d.dept_name, p.req_for FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN exp_payment_request p ON p.req_for = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id ='$employeeid' ");

                        if ($sqlmove && mysqli_num_rows($sqlmove) > 0) {
                            $fetchmove = mysqli_fetch_object($sqlmove);
                            if ($fetchmove->status == '1') {
                                echo '<i class="fa fa-user-check text-success" title="Active Employee"></i>';
                                echo '<span style="color: green; font-weight: bold;"> Active Employee</span>';
                            } else {
                                echo '<i class="fa fa-user-times text-danger" title="Inactive Employee"></i>';
                                echo '<span style="color: red; font-weight: bold;"> Resigned Employee</span>';
                            }
                        } else {
                            echo '<span style="color: orange; font-weight: bold;">No data found for the given Employee ID.</span>';
                        }
                    }
                    ?>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div style="display: flex; flex-wrap: wrap; justify-content: flex-end;">
                        <div style="display: flex; align-items: center; margin-right: 10px;">
                            <div style="width: 15px; height: 15px; background-color: #f5b6b6; margin-right: 5px;border-radius: 50%;"></div>
                            <span>Not Assigned</span>
                        </div>
                        <div style="display: flex; align-items: center; margin-right: 10px;">
                            <div style="width: 15px; height: 15px; background-color: #8c8cff; margin-right: 5px;border-radius: 50%;"></div>
                            <span>Assigned more than once</span>
                        </div>
                        <div style="display: flex; align-items: center; margin-right: 10px;">
                            <div style="width: 15px; height: 15px; background-color: #ffe295; margin-right: 5px;border-radius: 50%;"></div>
                            <span style="color: black;">Duplicate Bank reference</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-head clearfix bg-dark" style="padding:5px;display: flex; justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Payment Request Details</h5>
                <div style="display: flex; align-items: center;">
                    <label for="color_sts" style="margin-right: 10px; color: black;">Color Status:</label>
                    <div style="display: flex; flex-wrap: wrap;">
                        <div style="display: flex; align-items: center; margin-right: 10px;">
                            <div style="width: 15px; height: 15px; background-color: #f5b6b6; margin-right: 5px;border-radius: 50%;"></div>
                            <span style="color: black;">Not Assigned</span>
                        </div>
                        <div style="display: flex; align-items: center; margin-right: 10px;">
                            <div style="width: 15px; height: 15px; background-color: #8c8cff; margin-right: 5px;border-radius: 50%;"></div>
                            <span style="color: black;">Assigned more than once</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive" style="max-height: 417px; overflow-y: auto;">
                    <table id="dtlspaymentrequest" class="table table-bordered" style="position: relative;">
                        <thead style="background-color:#eeeeee; position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th class="text-center">Sl. No</th>
                                <th class="text-center">Request Type</th>
                                <th class="text-center">Request Number</th>
                                <th class="text-center">Request For</th>
                                <th class="text-center">Request By</th>
                                <th class="text-center">Request Date</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Request Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'");
                            $sl_no = 1;
                            $totatl_pendingamt = 0;
                            $totatl_approveamt = 0;
                            $total_finalamt = 0;

                            $sqlexppayreqstdtls = mysqli_query($con, "SELECT 2 AS type, x.`id`, x.`req_by`,x.`req_no` AS invoice_no, x.`req_time`, x.`req_for`AS particulars,x.`total_amount`AS ReqstTotalamount, x.`stg_count_progrs`,x.`is_approve_show` AS approvestatus,x.`created_on`AS createddate, x.`pay_type`, e.fullname AS req_by FROM `exp_payment_request` x LEFT JOIN mstr_emp e ON e.id = x.req_by WHERE x.req_for = $employeeid AND x.is_approve_show IN ('0', '2', '4','1')   ORDER BY x.id DESC");
                            if (!$sqlexppayreqstdtls) {
                                die("Error in Expense Pay Request Query: " . mysqli_error($con));
                            }
                            $rowcheckExpense = mysqli_num_rows($sqlexppayreqstdtls);

                            $sqlotherpayreqtdtls = mysqli_query($con, "SELECT 4 AS type,x.`id`,x.`pay_request_id`,x.`pr_num` AS invoice_no,x.`payreq_dt`AS createddate,x.`request_for`,x.`payreq_amt` AS ReqstTotalamount,x.`payreq_status` AS approvestatus,y.`id`, y.`payreq_id`,y.`othrhead`,y.`prtclr` AS particulars,e.fullname AS req_by FROM `fin_all_pay_request` x INNER JOIN fin_payment_request_others y ON y.payreq_id = x.pay_request_id LEFT JOIN mstr_emp e ON e.id = x.payreq_by_id WHERE x.request_for LIKE 'Others' AND y.prtclr = '$employeeid' AND x.payreq_status IN ('0', '2', '4','5','1') AND FIND_IN_SET(y.`othrhead`, '$subtypes')  ORDER BY x.id DESC ");
                            if (!$sqlotherpayreqtdtls) {
                                die("Error in Other Pay Request Query: " . mysqli_error($con));
                            }
                            $rowcheckOther = mysqli_num_rows($sqlotherpayreqtdtls);

                            if (($rowcheckExpense == 0 &&  $rowcheckOther == 0)) {
                            ?>
                                <tr>
                                    <td class="text-center" colspan="9"><b style="color:red;text-align:center">No Record Found!</b></td>
                                </tr>
                                <?php
                            } else {
                                while ($rowReqExpense = mysqli_fetch_object($sqlexppayreqstdtls)) {
                                    $checkAssign = '';
                                    $style4NotAssign = '';
                                    $invoice_no = $rowReqExpense->invoice_no;
                                    $approvestatus = $rowReqExpense->approvestatus;
                                    $cutoff = new DateTime('2024-01-01');
                                    $date = new DateTime($rowReqExpense->createddate);
                                    if (($invoice_no != '') && ($approvestatus == '1')) {
                                        $checkAssign = $db->noofRecordcheck("preqnum", "fin_payment_entry", "preqnum = '$invoice_no'");
                                        if ($checkAssign == '') {
                                            if ($date < $cutoff) {
                                                $style4NotAssign = 'color:#f5b6b6';
                                            } else {
                                                $style4NotAssign = 'background: #f5b6b6;color:black';
                                            }
                                        } elseif ($checkAssign >= 2) {
                                            $style4NotAssign = 'background: #8c8cff;color:black';
                                        }
                                    }

                                    $req_time = date($dateFormat, strtotime($rowReqExpense->createddate));

                                    $emp_id = $rowReqExpense->particulars;
                                    $emp_query = "SELECT fullname FROM mstr_emp WHERE id = $emp_id";
                                    $emp_result = mysqli_query($con, $emp_query);
                                    $emp_fullname = "";
                                    if ($emp_result && mysqli_num_rows($emp_result) > 0) {
                                        $emp_row = mysqli_fetch_assoc($emp_result);
                                        $emp_fullname = $emp_row['fullname'];
                                    }
                                    if ($rowReqExpense->type == '2') {
                                        $type_display = "Expense";
                                        $pay_type_query = "SELECT pay_type,is_approve_show,id,stg_count_progrs,prj_org_id,sub_project_id,created_by,total_amount FROM exp_payment_request WHERE req_no = '{$rowReqExpense->invoice_no}'";
                                        $pay_type_result = mysqli_query($con, $pay_type_query);
                                        if ($pay_type_result && mysqli_num_rows($pay_type_result) > 0) {
                                            $pay_type_row = mysqli_fetch_assoc($pay_type_result);
                                            if ($pay_type_row['pay_type'] == 'Infra') {
                                                $type_display .= " (Infra)";
                                            } else {
                                                $type_display .= " (Payment)";
                                            }
                                        }
                                    }

                                    $statdtls = $rowReqExpense->approvestatus;
                                    $ReqstTotalamount = $rowReqExpense->ReqstTotalamount;
                                    if ($statdtls == 1) {
                                        $messg = "Finally Approved";
                                        $color = "#058f1c";
                                        $totatl_approveamt += $ReqstTotalamount;
                                        $total_finalamt += $ReqstTotalamount;
                                    } else if ($statdtls == 0 || $statdtls == 2) {
                                        $messg =  "Pending";
                                        $color = "#B34C04";
                                        $totatl_pendingamt += $ReqstTotalamount;
                                        $total_finalamt += $ReqstTotalamount;
                                    } else if ($statdtls == 5) {
                                        $messg = "Object";
                                        $color = "darkred";
                                        $totatl_pendingamt += $ReqstTotalamount;
                                        $total_finalamt += $ReqstTotalamount;
                                    } else if ($statdtls == 4) {
                                        $messg = "Hold";
                                        $color = "#fb506e";
                                        $totatl_pendingamt += $ReqstTotalamount;
                                        $total_finalamt += $ReqstTotalamount;
                                    }
                                ?>
                                    <tr data-bs-toggle="tooltip" data-bs-placement="top" style="<?php echo $style4NotAssign; ?>" title="<?php echo ($checkAssign == '' ? 'Not Assigned yet' : ($checkAssign >= 2 ? 'Assigned ' . $checkAssign . ' times' : '')); ?>">
                                        <td class="text-center"><?php echo $sl_no++; ?></td>
                                        <td class="text-center" style="color: #0f0f0f;"><b><?php echo $type_display; ?></b></td>
                                        <td class="text-center"><?php echo $invoice_no; ?></td>
                                        <td class="text-center"><?php echo $emp_fullname; ?></td>
                                        <td class="text-center"><?php echo $rowReqExpense->req_by; ?></td>
                                        <td class="text-center"><?php echo $req_time; ?></td>
                                        <td class="text-center" style="color:<?php echo $color; ?>"><b><?php echo $messg; ?></b></td>
                                        <td class="text-right">&#8377 <?php echo formatIndianCurrency($ReqstTotalamount); ?></td>
                                    </tr>
                                <?php
                                }


                                while ($rowcheckOther = mysqli_fetch_object($sqlotherpayreqtdtls)) {
                                    $checkAssign = 0;
                                    $style4NotAssign = '';
                                    $invoice_no = $rowcheckOther->invoice_no;
                                    $approvestatus = $rowcheckOther->approvestatus;
                                    $cutoff = new DateTime('2024-01-01');
                                    $date = new DateTime($rowcheckOther->createddate);

                                    if (($invoice_no != '') && ($approvestatus == '1')) {
                                        $checkAssign = $db->noofRecordcheck("preqnum", "fin_payment_entry", "preqnum = '$invoice_no'");
                                        if ($checkAssign == '') {
                                            if ($date < $cutoff) {
                                                $style4NotAssign = 'color:#f5b6b6';
                                            } else {
                                                $style4NotAssign = 'background: #f5b6b6;color:black';
                                            }
                                        } elseif ($checkAssign >= 2) {
                                            $style4NotAssign = 'background: #8c8cff;color:black';
                                        }
                                    }
                                    $req_time = date($dateFormat, strtotime($rowcheckOther->createddate));
                                    $emp_id = $rowcheckOther->particulars;
                                    $emp_query = "SELECT fullname FROM mstr_emp WHERE id = $emp_id";
                                    $emp_result = mysqli_query($con, $emp_query);
                                    $emp_fullname = "";
                                    if ($emp_result && mysqli_num_rows($emp_result) > 0) {
                                        $emp_row = mysqli_fetch_assoc($emp_result);
                                        $emp_fullname = $emp_row['fullname'];
                                    }
                                    if ($rowcheckOther->type == '4') {
                                        $type_display = "Other";
                                    }
                                    $statdtls = $rowcheckOther->approvestatus;
                                    $ReqstTotalamount = $rowcheckOther->ReqstTotalamount;
                                    if ($statdtls == 1) {
                                        $messg = "Finally Approved";
                                        $color = "#058f1c";
                                        $totatl_approveamt += $ReqstTotalamount;
                                        $total_finalamt += $ReqstTotalamount;
                                    } else if ($statdtls == 0 || $statdtls == 2) {
                                        $messg =  "Pending";
                                        $color = "#B34C04";
                                        $totatl_pendingamt += $ReqstTotalamount;
                                        $total_finalamt += $ReqstTotalamount;
                                    } else if ($statdtls == 5) {
                                        $messg = "Object";
                                        $color = "darkred";
                                        $totatl_pendingamt += $ReqstTotalamount;
                                        $total_finalamt += $ReqstTotalamount;
                                    } else if ($statdtls == 4) {
                                        $messg = "Hold";
                                        $color = "#fb506e";
                                        $totatl_pendingamt += $ReqstTotalamount;
                                        $total_finalamt += $ReqstTotalamount;
                                    }
                                ?>
                                    <tr data-bs-toggle="tooltip" data-bs-placement="top" style="<?php echo $style4NotAssign; ?>" title="<?php echo ($checkAssign == '' ? 'Not Assigned yet' : ($checkAssign >= 2 ? 'Assigned ' . $checkAssign . ' times' : '')); ?>">
                                        <td class="text-center"><?php echo $sl_no++; ?></td>
                                        <td class="text-center" style="color: #0f0f0f;"><b><?php echo $type_display; ?></b></td>
                                        <td class="text-center"><?php echo $invoice_no; ?></td>
                                        <td class="text-center"><?php echo $emp_fullname; ?></td>
                                        <td class="text-center"><?php echo $rowcheckOther->req_by; ?></td>
                                        <td class="text-center"><?php echo $req_time; ?></td>
                                        <td class="text-center" style="color:<?php echo $color; ?>"><b><?php echo $messg; ?></b></td>
                                        <td class="text-right">&#8377 <?php echo formatIndianCurrency($ReqstTotalamount); ?></td>
                                    </tr>
                            <?php
                                }
                            }
                            ?>
                        </tbody>
                        <tfoot style="background-color:#f0f0f0; position: sticky; bottom: 0; z-index: 1;">
                            <tr class='warning'>
                                <th colspan="7" class="text-right"><b><i>Pending PaymentRequest</i></b></th>
                                <th colspan="2" class="text-right">&#8377 <?php echo formatIndianCurrency($totatl_pendingamt); ?></th>
                            </tr>
                            <tr class='warning'>
                                <th colspan="7" class="text-right"><b><i>Approved Payment Request</i></b></th>
                                <th colspan="2" class="text-right">&#8377 <?php echo formatIndianCurrency($totatl_approveamt); ?></th>
                            </tr>
                            <tr class='warning'>
                                <th colspan="7" class="text-right"><b><i>Total Payment Request</i></b></th>
                                <th colspan="2" class="text-right">&#8377 <?php echo formatIndianCurrency($total_finalamt); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-head clearfix bg-dark" style="padding:5px;display: flex; justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Payment Assignment Details</h5>
                <div style="display: flex; align-items: center;">
                    <label for="project_name" style="margin-right: 10px; color: black;">Color Status:</label>
                    <div style="display: flex; flex-wrap: wrap;">
                        <div style="display: flex; align-items: center; margin-right: 10px;">
                            <div style="width: 15px; height: 15px; background-color: #ffe295; margin-right: 5px;border-radius: 50%;"></div>
                            <span style="color: black;">Duplicate Bank reference</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive" style="max-height: 417px; overflow-y: auto;">
                    <table id="assignpaymentTable" class="table table-bordered" style="position: relative;">
                        <thead style="background-color:#eeeeee; position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th class="text-center">Sl. No</th>
                                <th class="text-center">Request Type</th>
                                <th class="text-center">PMT Number</th>
                                <th class="text-center">Request Number</th>
                                <th class="text-center">Request For</th>
                                <!-- <th class="text-center">Request By</th> -->
                                <th class="text-center">Assign Date</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Assign Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sl_no = 1;
                            $totatl_assignpendamt = 0;
                            $totatl_assignapproveamt = 0;
                            $total_assignfinalamt = 0;
                            // $sqlexpenspayasigndtls = mysqli_query($con, "SELECT x.id AS EntId, x.paid_exp_amt AS ReqstAssignAmt, y.preqnum AS invoice_no, x.pay_rqst_id AS PayRequestId,y.pmt_no, y.pay_approval_stat, r.transac_dt AS BankTranscDate,e.req_time AS createddate,m.fullname AS req_by, e.created_by,x.expns_for AS particulars,r.reference FROM fin_payment_entry_expense x INNER JOIN fin_payment_entry y ON y.id = x.payent_id INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id LEFT JOIN exp_payment_request e ON x.pay_rqst_id = e.id LEFT JOIN mstr_emp m ON m.id = e.req_by  WHERE x.expns_for = '$employeeid'  AND y.trnscto = 'Expense' AND y.trnsc_type = 'Debit' AND y.pay_approval_stat IN ('0','1','2') ORDER BY x.id DESC");
                            $sqlexpenspayasigndtls = mysqli_query($con, "SELECT x.id AS EntId, x.paid_exp_amt AS ReqstAssignAmt, y.preqnum AS invoice_no, x.pay_rqst_id AS PayRequestId,y.pmt_no, y.pay_approval_stat, r.transac_dt AS BankTranscDate,x.expns_for AS particulars,r.reference FROM fin_payment_entry_expense x INNER JOIN fin_payment_entry y ON y.id = x.payent_id INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.expns_for = '$employeeid'  AND y.trnscto = 'Expense' AND y.trnsc_type = 'Debit' AND y.pay_approval_stat IN ('0','1','2') ORDER BY x.id DESC");
                            if (!$sqlexpenspayasigndtls) {
                                die("Error in Vendor Pay Request Query: " . mysqli_error($con));
                            }
                            $rowcheckAssignexp = mysqli_num_rows($sqlexpenspayasigndtls);

                            $sqlotherpayasigndtls = mysqli_query($con, "SELECT x.id AS EntId,x.paid_othr_amt AS ReqstAssignAmt,y.preqnum AS invoice_no,x.pay_rqst_id AS PayRequestId,y.pmt_no,y.pay_approval_stat,r.transac_dt AS BankTranscDate,x.particlr AS particulars,r.reference FROM fin_payment_entry_others x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.particlr = '$employeeid'  AND y.trnscto = 'Others' AND y.trnsc_type = 'Debit' AND x.othrhd='$subtypes' AND y.pay_approval_stat IN ('0','1','2') ORDER BY x.id DESC");
                            if (!$sqlotherpayasigndtls) {
                                die("Error in Vendor Pay Request Query: " . mysqli_error($con));
                            }
                            $rowcheckAssignotr = mysqli_num_rows($sqlotherpayasigndtls);

                            if (($rowcheckAssignexp == 0 && $rowcheckAssignotr == 0)) {
                            ?>
                                <tr>
                                    <td class="text-center" colspan="9"><b style="color:red;text-align:center">No Record Found!</b></td>
                                </tr>
                                <?php
                            } else {
                                $referenceCount = [];
                                while ($rowcheckAssignexp = mysqli_fetch_object($sqlexpenspayasigndtls)) {
                                    $invoice_no = $rowcheckAssignexp->invoice_no ?: 'Not Available';
                                    $reference = $rowcheckAssignexp->reference;

                                    //Presently I am commenting the Duplicate Bank referance number Checking as there is no unique Bank Transction referenace present. 
                                    // if ($reference != '' && $reference != 'Not Available') {
                                    //     if (isset($referenceCount[$reference])) {
                                    //         $referenceCount[$reference]++;
                                    //     } else {
                                    //         $referenceCount[$reference] = 1;
                                    //     }
                                    // }
                                    $referenceCount[$reference] = 1;
                                    $cutoff = new DateTime('2024-01-01');
                                    $date = new DateTime($rowcheckAssignexp->BankTranscDate);

                                    $styleduplicateTrnscNo = ($referenceCount[$reference] > 1) ? 'background: #ffe295; color: black;' : '';
                                    if ($rowcheckAssignexp->invoice_no == '') {
                                        if ($date < $cutoff) {
                                            $styleduplicateTrnscNo = 'color: #73a8e4;';
                                        } else {
                                            $styleduplicateTrnscNo = 'background: #73a8e4; color: black;';
                                        }
                                    }
                                    $ReqstAssignAmt = $rowcheckAssignexp->ReqstAssignAmt;
                                    $AssignStatus = $rowcheckAssignexp->pay_approval_stat;
                                    $BankTranscDate = $rowcheckAssignexp->BankTranscDate;
                                    $emp_id = $rowcheckAssignexp->particulars;
                                    $pmt_no = $rowcheckAssignexp->pmt_no;
                                    // $req_by = $rowcheckAssignexp->req_by ?: 'Not Available';
                                    $emp_query = "SELECT fullname FROM mstr_emp WHERE id = $emp_id";
                                    $emp_result = mysqli_query($con, $emp_query);
                                    $emp_fullname = "";
                                    if ($emp_result && mysqli_num_rows($emp_result) > 0) {
                                        $emp_row = mysqli_fetch_assoc($emp_result);
                                        $emp_fullname = $emp_row['fullname'];
                                    }
                                    $type_display = "Expense";
                                    $BankTranscDateFormatted = date($dateFormat, strtotime($BankTranscDate));
                                    if ($AssignStatus == '2') {
                                        $messg = "Final Assign";
                                        $color = "Green";
                                        $totatl_assignapproveamt += $ReqstAssignAmt;
                                        $total_assignfinalamt += $ReqstAssignAmt;
                                    } else if ($AssignStatus == '1' || $pmt_no == '') {
                                        $messg = "Pending for final assign";
                                        $color = "Red";
                                        $totatl_assignapproveamt += $ReqstAssignAmt;
                                        $total_assignfinalamt += $ReqstAssignAmt;
                                    } elseif ($payreq_status == '0' || $payreq_status == '1') {
                                        $messg = "Pending";
                                        $color = "#B34C04";
                                        $totatl_assignpendamt += $ReqstAssignAmt;
                                        $total_assignfinalamt += $ReqstAssignAmt;
                                    } else {
                                        $messg = "No_Status";
                                        $color = "darkred";
                                        $totatl_assignpendamt += $ReqstAssignAmt;
                                        $total_assignfinalamt += $ReqstAssignAmt;
                                    }
                                ?>
                                    <tr style="<?php echo $styleduplicateTrnscNo; ?>">
                                        <td class="text-center"><?php echo $sl_no++; ?></td>
                                        <td class="text-center" style="color: #0f0f0f;"><b><?php echo $type_display; ?></b></td>
                                        <td class="text-center"><?php echo $pmt_no; ?></td>
                                        <td class="text-center"><?php echo $invoice_no; ?></td>
                                        <td class="text-center"><?php echo $emp_fullname; ?></td>
                                        <!-- <td class="text-center"><?php // echo $req_by; ?></td> -->
                                        <td class="text-center"><?php echo $BankTranscDateFormatted; ?></td>
                                        <td class="text-center" style="color:<?php echo $color; ?>"><b><?php echo $messg; ?></b></td>
                                        <td class="text-right">&#8377 <?php echo formatIndianCurrency($ReqstAssignAmt); ?></td>
                                    </tr>
                                <?php
                                }
                                while ($rowcheckAssignotr = mysqli_fetch_object($sqlotherpayasigndtls)) {
                                    $invoice_no = $rowcheckAssignotr->invoice_no ?: 'Not Available';
                                    $reference = $rowcheckAssignotr->reference;
                                    
                                    //Presently I am commenting the Duplicate Bank referance number Checking as there is no unique Bank Transction referenace present. 
                                    // if ($reference != '' && $reference != 'Not Available') {
                                    //     if (isset($referenceCount[$reference])) {
                                    //         $referenceCount[$reference]++;
                                    //     } else {
                                    //         $referenceCount[$reference] = 1;
                                    //     }
                                    // }
                                    $referenceCount[$reference] = 1;
                                    $cutoff = new DateTime('2024-01-01');
                                    $date = new DateTime($rowcheckAssignotr->BankTranscDate);
                                    $styleduplicateTrnscNo = ($referenceCount[$reference] > 1) ? 'background: #ffe295; color: black;' : '';
                                    if ($rowcheckAssignotr->invoice_no == '') {
                                        if ($date < $cutoff) {
                                            $styleduplicateTrnscNo = 'color: #73a8e4;';
                                        } else {
                                            $styleduplicateTrnscNo = 'background: #73a8e4; color: black;';
                                        }
                                    }
                                
                                    $ReqstAssignAmt = $rowcheckAssignotr->ReqstAssignAmt;
                                    $AssignStatus = $rowcheckAssignotr->pay_approval_stat;
                                    $BankTranscDate = $rowcheckAssignotr->BankTranscDate;
                                    $emp_id = $rowcheckAssignotr->particulars;
                                    $pmt_no = $rowcheckAssignotr->pmt_no;

                                    // Below section not needed hear
                                    // $req_by = $rowcheckAssignotr->req_by ?: 'Not Available';
                                    // $req_by = "";
                                    // if (!empty($invoice_no)) {
                                    //     $sqlPayRequest = "SELECT payreq_by_id FROM fin_all_pay_request WHERE pr_num = '$invoice_no'";
                                    //     $resultPayRequest = mysqli_query($con, $sqlPayRequest);

                                    //     if ($resultPayRequest && mysqli_num_rows($resultPayRequest) > 0) {
                                    //         $payRequestRow = mysqli_fetch_assoc($resultPayRequest);
                                    //         $payreq_by_id = $payRequestRow['payreq_by_id'];

                                    //         $sqlEmp = "SELECT fullname FROM mstr_emp WHERE id = $payreq_by_id";
                                    //         $resultEmp = mysqli_query($con, $sqlEmp);
                                    //         if ($resultEmp && mysqli_num_rows($resultEmp) > 0) {
                                    //             $empRow = mysqli_fetch_assoc($resultEmp);
                                    //             $req_by = $empRow['fullname'];
                                    //         }
                                    //     }
                                    // }
                                    $BankTranscDateFormatted = date($dateFormat, strtotime($BankTranscDate));
                                    $type_display = "Other";

                                    if ($AssignStatus == '2') {
                                        $messg = "Final Assign";
                                        $color = "Green";
                                        $totatl_assignapproveamt += $ReqstAssignAmt;
                                        $total_assignfinalamt += $ReqstAssignAmt;
                                    } else if ($AssignStatus == '1' || $pmt_no == '') {
                                        $messg = "Pending for final assign";
                                        $color = "Red";
                                        $totatl_assignapproveamt += $ReqstAssignAmt;
                                        $total_assignfinalamt += $ReqstAssignAmt;
                                    } elseif ($payreq_status == '0' || $payreq_status == '1') {
                                        $messg = "Pending";
                                        $color = "#B34C04";
                                        $totatl_assignpendamt += $ReqstAssignAmt;
                                        $total_assignfinalamt += $ReqstAssignAmt;
                                    } else {
                                        $messg = "No_Status";
                                        $color = "darkred";
                                        $totatl_assignpendamt += $ReqstAssignAmt;
                                        $total_assignfinalamt += $ReqstAssignAmt;
                                    }
                                ?>
                                    <tr style="<?php echo $styleduplicateTrnscNo; ?>">
                                        <td class="text-center"><?php echo $sl_no++; ?></td>
                                        <td class="text-center" style="color: #0f0f0f;"><b><?php echo $type_display; ?></b></td>
                                        <td class="text-center"><?php echo $pmt_no; ?></td>
                                        <td class="text-center"><?php echo $invoice_no; ?></td>
                                        <td class="text-center"><?php echo $emp_fullname; ?></td>
                                        <!-- <td class="text-center"><?php // echo $req_by ?: 'Not Available'; ?></td> -->
                                        <td class="text-center"><?php echo $BankTranscDateFormatted; ?></td>
                                        <td class="text-center" style="color:<?php echo $color; ?>"><b><?php echo $messg; ?></b></td>
                                        <td class="text-right">&#8377 <?php echo formatIndianCurrency($ReqstAssignAmt); ?></td>
                                    </tr>
                            <?php
                                }
                            }
                            ?>
                        </tbody>
                        <tfoot style="background-color:#f0f0f0; position: sticky; bottom: 0; z-index: 1;">
                            <tr class='warning'>
                                <th colspan="7" class="text-right"><b><i>Pending Payment Assign</i></b></th>
                                <th colspan="2" class="text-right">&#8377 <?php echo formatIndianCurrency($totatl_assignpendamt); ?></th>
                            </tr>
                            <tr class='warning'>
                                <th colspan="7" class="text-right"><b><i>Approved Payment AssignAssign</i></b></th>
                                <th colspan="2" class="text-right">&#8377 <?php echo formatIndianCurrency($totatl_assignapproveamt); ?></th>
                            </tr>
                            <tr class='warning'>
                                <th colspan="7" class="text-right"><b><i>Total Payment Assign</i></b></th>
                                <th colspan="2" class="text-right">&#8377 <?php echo formatIndianCurrency($total_assignfinalamt); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    function downloadpdf_emppaylife(employeeid) {
        window.location.href = 'mng_emppaylife_view_pdf.php?employeeid=' + employeeid;
    }

    function downloadexcel_all(employeeid) {
        window.location.href = "vw_emppaylyfdownload_excel.php?employeeid=" + employeeid;
    }
</script>