<?php
require_once('../../config.php');
require_once('../../auth.php');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$sessionid = $_SESSION['ERP_SESS_ID'];
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];

if (isset($_POST['project_id']) && ($_POST['action'] == 'getSubproject')) {
    $project_id = intval($_POST['project_id']);
    $Sbprojects = [];
    $query = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE pid = '$project_id' AND status = '1' ORDER BY spname ASC");

    while ($row = mysqli_fetch_assoc($query)) {
        $Sbprojects[] = [
            'id' => $row['id'],
            'spname' => $row['spname']
        ];
    }

    echo json_encode($Sbprojects);
    exit;
} else if (isset($_POST['journlId']) && ($_POST['action'] == 'GetExpanditureDtlsForEdit')) {
    $jrnlExpentryId = $_POST['journlId'];
    $journlEntDt = $_POST['journlEntDt'];
    $prjNmValue = $_POST['prjNmValue'];
    $spjNmValue = $_POST['spjNmValue'];
    $expenseFor = $_POST['ExpenseFor']; ?>

    <div class="table-responsive fixed-table-container ">
        <table class="table table-bordered table-fixed thead" id="example23" style="margin-bottom: 0px;">
            <thead>
                <tr>
                    <th class="bg-dark" >Expense Head</th>
                    <th class="bg-dark" >Head Sub Category</th>
                    <th class="bg-dark" >Expense Date</th>
                    <th class="bg-dark" >Remark</th>
                    <th class="bg-dark" >Amount</th>
                    <th class="bg-dark" >Petty Cash Request No</th>
                    <th class="bg-dark" >Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $totaAmount = 0;
                $i = 0;
                $directPayDetilsQ1 = mysqli_query($con, "SELECT x.id as JournExpnditureId, x.amount, x.expense_reasons,x.patty_request_no, x.expense_reasons_subgroup, x.exp_dt, x.remark, y.subtypenm, y.lnkwith, y.col_nm FROM exp_journal_expenditure x INNER JOIN fin_grouping_subtype y ON x.expense_reasons = y.id WHERE x.journal_id = '$jrnlExpentryId'");

                while ($row8789 = mysqli_fetch_object($directPayDetilsQ1)) {
                    $i++;
                    $JournExpnditureId = $row8789->JournExpnditureId;
                    $amount = $row8789->amount;
                    $totaAmount += $amount;
                    $expense_reasons = $row8789->expense_reasons;
                    $expense_reasons_subgroup = $row8789->expense_reasons_subgroup;
                    $exp_dt = date('d-m-Y', strtotime($row8789->exp_dt));
                    $row8789->exp_dt;
                    $remark = $row8789->remark;
                    $subtypenm = $row8789->subtypenm;
                    $lnkwith = $row8789->lnkwith;
                    $col_nm = $row8789->col_nm;
                    $patty_request_no = $row8789->patty_request_no;

                    // FIXED: Correct usage of HeadId and SubheadId
                    $HeadId = $expense_reasons;
                    $SubheadId = $expense_reasons_subgroup; ?>

                    <tr>
                        <td>
                            <input type="hidden" name="ExpanditureId[]" id="ExpanditureId<?php echo $i; ?>" value="<?php echo $JournExpnditureId; ?>" readonly>
                            <select id="expenseHead<?php echo $i; ?>" class="form-control expenseHead select2" name="expenseHead[]">
                                <option value="">Select Head</option>
                                <?php
                                $getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM fin_grouping_subtype WHERE status = '1'");
                                while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                    $selected = ($expense_reasons == $fthbms->id) ? 'selected' : '';
                                    echo "<option value='{$fthbms->id}' $selected>{$fthbms->subtypenm}</option>";
                                } ?>
                            </select>
                            <small class="text-danger error-msg" id="err-expenseHead<?php echo $i; ?>"></small>
                        </td>

                        <!-- Sub Category -->
                        <td>
                            <select id="expenseHeadSub<?php echo $i; ?>" class="form-control expenseHeadSub select2" name="expenseHeadSub[]">
                                <option value="">Select Sub Head</option>
                                <?php
                                if ($col_nm && $lnkwith) {
                                    $query = mysqli_query($con, "SELECT id, `$col_nm` FROM `$lnkwith` WHERE status = '1'");
                                    while ($row = mysqli_fetch_assoc($query)) {
                                        $selected2 = ($row['id'] == $expense_reasons_subgroup) ? 'selected' : '';
                                        $partyName = htmlspecialchars($row[$col_nm]);
                                        echo "<option value='{$row['id']}' $selected2>$partyName</option>";
                                    }
                                } else {
                                    echo "<option value='0' selected>NA</option>";
                                } ?>
                            </select>
                            <small class="text-danger error-msg" id="err-expenseHeadSub<?php echo $i; ?>"></small>
                        </td>

                        <!-- Expense Date -->
                        <td>
                            <input type="text" id="expenseDate<?php echo $i; ?>" class="form-control expenseDate" name="expenseDate[]" value="<?php echo date('d-m-Y', strtotime($exp_dt)); ?>" autocomplete="off" onkeydown="return false;" style="position: relative;z-index: 0;">
                            <small class="text-danger error-msg" id="err-expenseDate<?php echo $i; ?>"></small>
                        </td>

                        <!-- Remark -->
                        <td>
                            <textarea id="expenseRemark<?php echo $i; ?>" class="form-control expenseRemark" name="expenseRemark[]"><?php echo $remark; ?></textarea>
                            <small class="text-danger error-msg" id="err-expenseRemark<?php echo $i; ?>"></small>
                        </td>

                        <td>
                            <select id="patty_pay_id<?php echo $i; ?>" class="form-control select2" name="patty_pay_id[]">
                                <option value="">Select Petty Cash Request</option>
                                <?php
                                $getReq = mysqli_query($con, "SELECT id, unique_id FROM fin_patty_cash_request ORDER BY id DESC");
                                while ($req = mysqli_fetch_object($getReq)) {
                                    $selected = ($patty_request_no == $req->unique_id) ? 'selected' : '';
                                ?>
                                    <option value="<?php echo $req->unique_id; ?>" <?php echo $selected; ?>>
                                        <?php echo $req->unique_id; ?>
                                    </option>
                                <?php } ?>
                            </select>
                            <small class="text-danger error-msg" id="err-patty_pay_id<?php echo $i; ?>"></small>
                        </td>

                        <!-- Amount -->
                        <td>
                            <input type="text" id="amount<?php echo $i; ?>" class="form-control amount" name="amount[]" value="<?php echo $amount; ?>">
                            <small class="text-danger error-msg" id="err-amount<?php echo $i; ?>"></small>
                        </td>
                        <td>
                            <button type="button" class="btn btn-tumblr btn-sm GetDetails" style="cursor: not-help" data-toggle="modal" data-target="#exampleModalCenter">Get Details</button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5">Grand Total Expense Amount</th>
                    <th>
                        <input type="hidden" id="rowCount" class="rowCount" value="<?php echo $i; ?>">
                        <input type="text" id="expenseTotalAmount" name="expenseTotalAmount" class="form-control expenseTotalAmount" value="<?php echo $totaAmount; ?>" readonly>
                    </th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>
    <div class="row">
        <div class="col-lg-12" style="margin-top: 10px;">
            <div style="display: flex; flex-wrap: wrap;">
                <div style="flex: 1 1 91%; padding-right: 10px;">
                    <label for="description">Description</label>
                    <textarea name="Modiappr_msg" id="Modiappr_msg" class="form-control Modiappr_msg"></textarea>
                    <small class="text-danger error-msg" id="err-Modiappr_msg"></small>
                </div>
                <div style="flex: 1 1 9%; display: flex; align-items: flex-end; justify-content: flex-end;">
                    <button type="submit" id="modiFyAppvSubmit" name="modiFyAppvSubmit" class="btn btn-danger" onclick="return modifyApprove(event)" style="width: 100%;">Submit</button>
                </div>
            </div>

        </div>
    </div>
<?php } else if (isset($_POST['project_id']) && ($_POST['action'] == 'getBillingMilestone')) {
    $project_id = intval($_POST['project_id']);
    $subprojectId = intval($_POST['subprojectId']);

    $billMileStone = [];
    $query = mysqli_query($con, "SELECT id, sub_bms FROM `prj_sub_bms` WHERE project_id = '$project_id' AND sproject_id='$subprojectId' ORDER BY sub_bms ASC");

    while ($row = mysqli_fetch_assoc($query)) {
        $billMileStone[] = [
            'id' => $row['id'],
            'sub_bms' => $row['sub_bms']
        ];
    }

    echo json_encode($billMileStone);
    exit;
} else if (isset($_POST['head_id']) && ($_POST['action'] == 'getsubHeadCategory')) {

    $ityp = $_REQUEST['head_id'];
    $subHeadID = isset($_POST['subHeadID']) ? $_POST['subHeadID'] : '';
    $selected = '';

    $res = mysqli_fetch_object(mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '$ityp'"));

    $lnkwith = $res->lnkwith ?? '';
    $col_nm = $res->col_nm ?? '';

    if ($lnkwith === 'fin_gst_slab') {
        $query = mysqli_query($con, "SELECT id, `$col_nm` FROM `$lnkwith` WHERE status = '1'");
        echo '<option value="">-- Select type Name --</option>';
        while ($row = mysqli_fetch_assoc($query)) {
            $partyName = htmlspecialchars($row[$col_nm]);
            $selected = '';
            if ($subHeadID && ($row['id'] == $subHeadID)) $selected = 'selected';
            echo "<option value='{$row['id']}' {$selected}>$partyName</option>";
        }
        exit;
    } else if ($lnkwith === 'mstr_emp') {
        echo '<option value=""> Select type Name </option>';
        $empQuery = "SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name  FROM hr_employee_service_register x  JOIN mstr_emp y ON x.emp_name = y.id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id = 0 AND y.status = '1' AND NOT EXISTS (
            SELECT emp, acc_clearance_status
            FROM fin_fnf f
            WHERE f.emp = y.id
            AND f.acc_clearance_status IS NOT NULL
            AND f.acc_clearance_status <> '') UNION  SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name  FROM hr_employee_service_register x  JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id <> 0 AND y.status = '1'  AND NOT EXISTS (
            SELECT emp, acc_clearance_status
            FROM fin_fnf f
            WHERE f.emp = y.id
            AND f.acc_clearance_status IS NOT NULL
            AND f.acc_clearance_status <> '')  ORDER BY id ASC";

        $sqs = mysqli_query($con, $empQuery);
        while ($rsm = mysqli_fetch_assoc($sqs)) {
            $idds = $rsm['id'];
            $fullname = $rsm['name'];
            $position = $rsm['position'];
            $dept_name = $rsm['dept_name'];
            $employee_id = $rsm['employee_id'];
            $selected = '';
            if ($subHeadID && ($idds == $subHeadID)) $selected = 'selected';

            if ($fullname != '') {
                echo "<option value=\"$idds\"  {$selected}>$fullname - $position, ($employee_id), ($dept_name)</option>";
            }
        }
    } else {
        $othrhead = '';
        $companynm = '';
        echo '<option value=""> Select type Name </option>';
        if ($col_nm != '') {
            $pan_col = $tan_col = $tin_col = '';

            $result = mysqli_query($con, "SHOW COLUMNS FROM `$lnkwith`");
            while ($col = mysqli_fetch_assoc($result)) {
                $colname = strtolower($col['Field']);
                if (in_array($colname, ['pan', 'supplier_pan', 'vendor_pan']) && !$pan_col) $pan_col = $col['Field'];
                if (in_array($colname, ['tan', 'supplier_tan', 'tsnprt_tan', 'vendor_tan']) && !$tan_col) $tan_col = $col['Field'];
                if (in_array($colname, ['gstin', 'sup_tin_no', 'tin_no']) && !$tin_col) $tin_col = $col['Field'];
            }

            if (!$pan_col || !$tan_col) {
                echo '<option value="">PAN/TAN columns not found</option>';
                exit;
            }

            $ids = [];
            $ids_query = mysqli_query($con, "SELECT id FROM fin_grouping_subtype WHERE col_nm LIKE '%$companynm%'");
            while ($id_row = mysqli_fetch_assoc($ids_query)) {
                $ids[] = $id_row['id'];
            }

            $where = (!empty($ids) && in_array($othrhead, $ids)) ? "AND group_subtype = '$othrhead'" : "";

            $query = mysqli_query($con, " SELECT id, `$col_nm`, `$pan_col` AS pan, `$tan_col` AS tan,  `$tin_col` AS tin, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt FROM `$lnkwith` WHERE status = '1' $where 
            ");

            while ($row = mysqli_fetch_assoc($query)) {
                $partyName = htmlspecialchars($row[$col_nm]);
                $pan = $row['pan_or_tan_prefer'] == 0 ? $row['pan'] : $row['tan'];
                $tin = htmlspecialchars($row['tin']);

                $state = '';
                $state_id = mysqli_real_escape_string($con, $row['supplyplace']);
                $state_query = mysqli_query($con, "SELECT sname FROM prj_state WHERE id = '$state_id'");
                if ($state_row = mysqli_fetch_object($state_query)) {
                    $state = $state_row->sname;
                }

                $phone = htmlspecialchars($row['bilphone']);
                $dept  = htmlspecialchars($row['dprtmnt']);

                // $label = "$partyName (PAN: $pan / TIN: $tin / State: $state / Phone: $phone / Dept: $dept)";
                $label = "$partyName (PAN: $pan / TIN: $tin )";
                $selected = '';
                if ($subHeadID && ($row['id'] == $subHeadID)) $selected = 'selected';

                echo "<option value=\"{$row['id']}\"  {$selected}>$label</option>";
            }
        } else {
            if ($subHeadID == '0') $selected = 'selected';
            echo "<option value='0' $selected>NA</option>";
        }
    }
} else if ($_POST['action'] == 'BlockDateSelection') {

    $HeadId = $_POST['HeadId'];
    $SubheadId = $_POST['SubheadId'];
    $prjNmValue = $_POST['prjNmValue'];
    $spjNmValue = $_POST['spjNmValue'];
    $expenseFor = $_POST['ExpenseFor'];
    $jrnlExpentryId = $_POST['journlId'] ?? '';
    if ($jrnlExpentryId != '') {
        $ExtraConditon = " AND b.id !='$jrnlExpentryId'";
    } else {
        $ExtraConditon = '';
    }

    $sql = mysqli_query($con, "SELECT u.exp_dt  FROM exp_journal_expenditure u JOIN exp_journal_entry b ON u.journal_id = b.id WHERE u.expense_reasons = '$HeadId' AND u.expense_reasons_subgroup = '$SubheadId' AND b.employee_name = '$expenseFor' AND b.project = '$prjNmValue' AND b.subproject = '$spjNmValue' AND b.finl_aprvl != '2' $ExtraConditon");

    $blockedDates = [];
    if ($sql) {
        while ($row = mysqli_fetch_assoc($sql)) {
            $formattedDate = date('d-m-Y', strtotime($row['exp_dt']));
            $blockedDates[] = $formattedDate;
        }
    }

    echo json_encode($blockedDates);
    exit;
} else if ($_POST['action'] == "getPastRequestDetails") {
    $HeadId     = $_POST['HeadId'];
    $SubheadId  = $_POST['SubheadId'];
    $prjNmValue = $_POST['prjNmValue'];
    $spjNmValue = $_POST['spjNmValue'];
    $expenseFor = $_POST['ExpenseFor'];

    function resolveAttachmentPath($file, $expCreatedDt)
    {
        $oldPath = "../panel/uploads/exp_journal/" . ltrim($file, "/");
        $newPath = "../JournalExpense/Uploads/" . ltrim($file, "/");
        if ($expCreatedDt < '2025-07-30') {
            if (file_exists($oldPath)) {
                return $oldPath;
            } elseif (file_exists($newPath)) {
                return $newPath;
            }
        } else {
            if (file_exists($newPath)) {
                return $newPath;
            } elseif (file_exists($oldPath)) {
                return $oldPath;
            }
        }
        return null;
    }

    // Fetch head name (you can also join this in below query if needed)
    $headname = $ExpenseForNm =  $lnkwith = $col_nm  = '';
    $subqry = mysqli_query($con, "SELECT `subtypenm`,lnkwith, col_nm FROM fin_grouping_subtype WHERE id='$HeadId'");
    if ($subqry && mysqli_num_rows($subqry)) {
        $headRow = mysqli_fetch_object($subqry);
        $headname = $headRow->subtypenm;
        $lnkwith = $headRow->lnkwith;
        $col_nm = $headRow->col_nm;
    } ?>
    <div class="panel panel-info" style="margin-bottom: 0px;">
        <div class="panel-body" style="padding: 5px;">
            <div class="table-responsive fixed-table-container ">
                <table class="table table-bordered table-fixed thead" id="example23Modal" style="margin-bottom: 0px;">
                    <thead>
                        <tr class="warning">
                            <td colspan="8">
                                <strong>Customer Name : </strong><?php echo $Sessionname; ?><br>
                                <strong>Head Name : </strong><?php echo $headname; ?><br>
                            </td>
                        </tr>
                        <tr class="info">
                            <th style="text-align: center;">Slno</th>
                            <th style="text-align: center;">Reference No.</th>
                            <th style="text-align: center;">Expense Date</th>
                            <th style="text-align: center;">Project Name</th>
                            <th style="text-align: center;">Sub Project Name</th>
                            <th style="text-align: center;">Expense For</th>
                            <th style="text-align: center;">Attachment</th>
                            <th style="text-align: center;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $qury = mysqli_query($con, "SELECT  u.id as expnditureId, b.id as expJrnlId,  u.journal_id, b.dt as expCreatedDt,  u.exp_dt,  u.amount,  u.expense_reasons,  u.expense_reasons_subgroup, u.attachment, b.ref_no, b.employee_name, p.pname,sp.spname FROM  exp_journal_expenditure u INNER JOIN  exp_journal_entry b ON u.journal_id = b.id INNER JOIN prj_project p ON (p.id = b.project) INNER JOIN prj_subproject sp ON (sp.id = b.subproject) WHERE  b.employee_name = '$expenseFor' AND u.expense_reasons = '$HeadId' AND u.expense_reasons_subgroup = '$SubheadId' AND b.project = '$prjNmValue' AND b.subproject = '$spjNmValue' AND b.finl_aprvl != '2' ORDER BY u.id ");
                        $st = 1;
                        if (mysqli_num_rows($qury) > 0) {
                            while ($row = mysqli_fetch_object($qury)) {
                                $attachmentArray = [];
                                $expCreatedDt = $row->expCreatedDt;
                                $expJrnlId = $row->expJrnlId;
                                $expnditureId = $row->expnditureId;
                                $attachment = $row->attachment; //  for old attachment of 2022 records 
                                $attachmentArray[] = $attachment;
                                $attachmentQuery = mysqli_query($con, "SELECT attachment FROM exp_journal_attachment WHERE journal_id='$expJrnlId' AND expenditure_id = '$expnditureId'");
                                while ($result1 = mysqli_fetch_object($attachmentQuery)) {
                                    $attachmentArray[] = $result1->attachment;
                                }

                                if (!empty($lnkwith) && !empty($col_nm)) {
                                    $query = mysqli_query($con, "SELECT id, `$col_nm` AS col_value FROM `$lnkwith` WHERE id ='$row->expense_reasons_subgroup' ");
                                    while ($res = mysqli_fetch_object($query)) {
                                        $ExpenseForNm = $res->col_value;
                                    }
                                } ?>
                                <tr>
                                    <td align="center"><?php echo $st++; ?></td>
                                    <td align="center"><?php echo $row->ref_no; ?></td>
                                    <td align="center"><?php echo date('d-m-Y', strtotime($row->exp_dt)); ?></td>
                                    <td align="center"><?php echo $row->pname; ?></td>
                                    <td align="center"><?php echo $row->spname; ?></td>
                                    <td align="center"><?php echo $ExpenseForNm; ?></td>
                                    <td align="center">
                                        <?php
                                        if (!empty($attachmentArray)) {
                                            foreach ($attachmentArray as $file) {

                                                $fullPath = resolveAttachmentPath($file, $expCreatedDt);

                                                if (!$fullPath) {
                                                    // File missing in both folders
                                                    echo '<div style="margin-bottom: 3px; color:red;">Missing File: ' . htmlspecialchars($file) . '</div>';
                                                    continue;
                                                }

                                                $filename = basename($file);
                                                $shortName = strlen($filename) > 25 ? substr($filename, 0, 22) . '...' : $filename;

                                                echo '<div style="margin-bottom: 3px;">';
                                                echo '<a href="' . $fullPath . '" target="_blank" download title="' . htmlspecialchars($filename) . '" style="text-decoration: none;">';
                                                echo '<i class="fa fa-download" style="margin-right: 5px;"></i>';
                                                echo '<span style="max-width: 150px; display: inline-block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; vertical-align: middle;">'
                                                    . htmlspecialchars($shortName) .
                                                    '</span>';
                                                echo '</a>';
                                                echo '</div>';
                                            }
                                        } else {
                                            echo '—';
                                        }
                                        ?>
                                    </td>
                                    <td align="center"><?php echo $row->amount; ?></td>
                                </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td colspan="8" style="text-align:center;">No Records Found </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php
} else {
    return 'In valid Request';
}
