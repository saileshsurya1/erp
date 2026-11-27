<?php
// Set response headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// DB connection
include_once '../../../config.php';
$data = json_decode(file_get_contents("php://input"));
// Preload all employee names
$emp_map = [];
$emp_result = mysqli_query($con, "SELECT id, fullname FROM mstr_emp");
while ($row = mysqli_fetch_assoc($emp_result)) {
    $emp_map[$row['id']] = $row['fullname'];
}

// Preload all approval entries (new)
$approval_map_new = [];
$approval_result_new = mysqli_query($con, "SELECT * FROM exp_journal_approval_new ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($approval_result_new)) {
    $approval_map_new[$row['jrnl_id']] = $row;
}

// Preload all approval entries (old)
$approval_map_old = [];
$approval_result_old = mysqli_query($con, "SELECT * FROM exp_journal_approval");
while ($row = mysqli_fetch_assoc($approval_result_old)) {
    $approval_map_old[$row['journal_id']] = $row;
}

if (!empty($data->id)) {
    // Main expense query (include is_new)
    $id = $data->id;
    $query = "SELECT e.id,e.ref_no,e.dt AS expense_date,e.employee_name,e.shtno AS sheet_number,e.entered_by,e.organisation AS organization_id,e.project AS project_id,e.subproject AS sub_project_id,e.billing_milestone AS bms_id,b.sub_bms AS bms_name,e.total_amount,e.finl_aprvl,e.is_new,e.msg,e.apprvl_stg,e.finl_aprvl,e.status,e.created_on,e.entered_by_empcode,e.enteredfor_empcode FROM exp_journal_entry e LEFT JOIN prj_sub_bms b ON b.id = e.billing_milestone WHERE e.id = '$id'";
    $result = mysqli_query($con, $query);
    $data = mysqli_fetch_array($result);
    $response = [];
    $response1 = [];
    $response2 = [];
    $response3 = [];
    $response4 = [];

    $id = $data['id'];
    $emp_type = $data['emp_type'];
    $employee_name = $data['employee_name'];
    $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$employee_name'");
    $mstrdata = mysqli_fetch_array($expfordetail);
    $emp_type = $mstrdata['emp_type'];
    if ($emp_type == '0') {
        $type = "Site Employee";
    } else {
        $type = "Office Employee";
    }
    $prj_co = $mstrdata['prj_co'];
    $dept_head = $mstrdata['dept_head'];
    $is_new = $data['is_new'];
    if ($prj_co != 0) {
        $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$prj_co'");
        $fetchqwerty = mysqli_fetch_object($sqlqwerty);
        $prj_cord = $fetchqwerty->fullname;
    } else {
        $prj_cord = "NA";
    }
    if ($dept_head != 0) {
        $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$dept_head'");
        $fetchqwerty = mysqli_fetch_object($sqlqwerty);
        $depart_head = $fetchqwerty->fullname;
    } else {
        $depart_head = "NA";
    }
    $status = 'Unknown';
    // Status calculation
    if ($is_new == '1') {
        $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$id' ORDER BY `id` DESC");
        $fetchqapprv = mysqli_fetch_array($sql);
        if ($fetchqapprv) {
            if ($emp_type == "0") {
                $sqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                $frstapprvrid = $fetchqwerty->id;
                $frstapprvr = $fetchqwerty->fullname;
                $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                $sectapprvrid = $secfetchqwerty->id;
                $sectapprvr = $secfetchqwerty->fullname;
            } else {
                $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                $sectapprvrid = $secfetchqwerty->id;
                $sectapprvr = $secfetchqwerty->fullname;
            }
            if ($fetchqapprv['aprvl_stg'] == "0" && $emp_type == "0" && $data['finl_aprvl'] == '0') {
                $status = 'Pending with ' . $frstapprvr;
            }
            if ($fetchqapprv['aprvl_stg'] == "1" && $emp_type == "0" && $data['finl_aprvl'] == '0') {
                $status = 'Pending with' . $sectapprvr;
            }
            if ($fetchqapprv['aprvl_stg'] == "0" && $emp_type == "1" && $data['finl_aprvl'] == '0') {
                $status = 'Pending with ' . $sectapprvr;
            }
            if ($fetchqapprv['aprvl_stg'] == "1" && $emp_type == "1" && $data['finl_aprvl'] == '0') {
                $status = 'Pending with ' . $sectapprvr;
            }
            if ($data['organisation_id'] != "5" && $fetchqapprv['aprvl_stg'] == "2" && $data['finl_aprvl'] == '0') {
                $status = 'Pending with Sasmita Pradhan';
            }
            if ($data['organisation_id'] == "5" && $fetchqapprv['aprvl_stg'] == "2" && $data['finl_aprvl'] == '0') {
                $status = 'Pending with Rahul Sharma';
            }
            if ($fetchqapprv['aprvl_stg'] == "9" && $data['finl_aprvl'] == '9') {
                $status = 'Pending with Kamlesh K Singh';
            }
            if ($data['finl_aprvl'] == '1') {
                $status = 'Approved';
            } else if ($data['finl_aprvl'] == '2') {
                $status = 'Cancelled';
            } else if ($data['finl_aprvl'] == '3') {
                $status = 'Rechecked';
            }
        }
    } else {
        $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id' ORDER BY `id` DESC");
        $fetchqapprv = mysqli_fetch_array($sql);
        if ($fetchqapprv) {
            if ($emp_type == "0") {
                $sqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                $frstapprvrid = $fetchqwerty->id;
                $frstapprvr = $fetchqwerty->fullname;
                $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                $sectapprvrid = $secfetchqwerty->id;
                $sectapprvr = $secfetchqwerty->fullname;
            } else {
                $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                $sectapprvrid = $secfetchqwerty->id;
                $sectapprvr = $secfetchqwerty->fullname;
            }

            if ($emp_type == "0" && $fetchqapprv['pro_co_status'] == "0" && $data['finl_aprvl'] == '0') {
                $status = 'Pending with ' . $frstapprvr;
            }
            if ($emp_type == "0" && $fetchqapprv['pro_co_status'] == "1" && $fetchqapprv['depthd_status'] == "0" && $data['finl_aprvl'] == '0') {
                $status = 'Pending with ' . $sectapprvr;
            }

            if ($emp_type == "1" && $fetchqapprv['depthd_status'] == "0" && $data['finl_aprvl'] == '0') {
                $status = 'Pending with ' . $sectapprvr;
            }
            if ($data['organisation_id'] != "5" && $fetchqapprv['depthd_status'] == "1" && $fetchqapprv['comm_emp_status'] == "0" && $data['finl_aprvl'] == '0') {
                $status = 'Pending with Sasmita Pradhan';
            }
            if ($data['organisation_id'] == "5" && $fetchqapprv['depthd_status'] == "1" && $fetchqapprv['comm_emp_status'] == "0" && $data['finl_aprvl'] == '0') {
                $status = 'Pending with Rahul Sharma';
            }
            if ($fetchqapprv['depthd_status'] == "1" && $fetchqapprv['comm_emp_status'] == "1" && $data['finl_aprvl'] == '9') {
                $status = 'Pending with Kamlesh K Singh';
            }

            if ($data['finl_aprvl'] == '1') {
                $status = 'Approved';
            } else if ($data['finl_aprvl'] == '2') {
                $status = 'Cancelled';
            } else if ($data['finl_aprvl'] == '3') {
                $status = 'Rechecked';
            }
        }
    }
    function resolveAttachmentPath($filename, $created_on)
    {
        $basePath = $_SERVER['DOCUMENT_ROOT']; // actual server root
        $baseUrl  = "dev-test-erp.co.in";
        $oldPath = $basePath . "/basic/expense/panel/uploads/exp_journal/";
        $newPath = $basePath . "/basic/expense/JournalExpense/Uploads/";
        $oldUrl = $baseUrl . "/basic/expense/panel/uploads/exp_journal/";
        $newUrl = $baseUrl . "/basic/expense/JournalExpense/Uploads/";
        $preferredPath = (date('Y-m-d', strtotime($created_on)) < '2025-11-14')
            ? $oldPath
            : $newPath;
        $preferredUrl = (date('Y-m-d', strtotime($created_on)) < '2025-11-14')
            ? $oldUrl
            : $newUrl;
        if (file_exists($preferredPath . $filename)) {
            return $preferredUrl . $filename;
        }
        $alternatePath = ($preferredPath === $oldPath) ? $newPath : $oldPath;
        $alternateUrl  = ($preferredPath === $oldPath) ? $newUrl : $oldUrl;
        if (file_exists($alternatePath . $filename)) {
            return $alternateUrl . $filename;
        }
        return null;
    }
    $expenditure = mysqli_query($con, "SELECT x.`id` AS expid,x.`journal_id`,x.`amount`,x.`expense_reasons`,x.`expense_reasons_subgroup`,x.`attachment`,x.`exp_dt`,x.`remark`,y.* FROM exp_journal_expenditure x ,fin_grouping_subtype y WHERE x.journal_id='" . $data['id'] . "' AND y.`id`=x.`expense_reasons` ORDER BY x.`id` ");
    while ($expendituredata = mysqli_fetch_object($expenditure)) {
        $date = $expendituredata->exp_dt;
        $column = $expendituredata->col_nm;
        if ($expendituredata->expense_reasons_subgroup == 0) {
            $subrsn = 'NA';
        } else {
            $subqry = mysqli_query($con, "SELECT $column  from $expendituredata->lnkwith WHERE id='$expendituredata->expense_reasons_subgroup'");
            $submitdt = mysqli_fetch_object($subqry);
            $subrsn = $submitdt->$column;
        }
        $expense_date = $expendituredata->exp_dt;
        $head = $expendituredata->subtypenm;
        $sub_category = $subrsn;
        $queryimg = mysqli_query($con, "SELECT * FROM `exp_journal_attachment` WHERE `journal_id`='" . $data['id'] . "' AND `expenditure_id`='$expendituredata->expid'");
        $attachment = [];
        if (mysqli_num_rows($queryimg) > 0) {
            while ($fetchimg = mysqli_fetch_object($queryimg)) {
                $attachment[] = [
                    "filename" => resolveAttachmentPath($fetchimg->attachment,$data['created_on']),
                    "status"   => $fetchimg->verifyStatus,
                    "reason"   => $fetchimg->verifyReason
                ];
            }
        } else {
            $attachment = [];
        }

        $amount = $expendituredata->amount;
        $remark = $expendituredata->remark;
        $list1 = array("date" => $expendituredata->exp_dt, "Expense Head" => $expendituredata->subtypenm, "Sub Category" => $subrsn, "Attachment" => $attachment, "expense_reasons" => $expendituredata->expense_reasons, "expense_reasons_subgroup" => $expendituredata->expense_reasons_subgroup, "Amount" => $expendituredata->amount, "Remark" => $expendituredata->remark);
        array_push($response2, $list1);
    }
    $expenditure1 = mysqli_query($con, "SELECT sum(`amount`) as ttalamount from exp_journal_expenditure WHERE journal_id='" . $data['id'] . "' ");
    $expendituredata1 = mysqli_fetch_object($expenditure1);
    $list6 = array($response2, "total_amount" => $expendituredata1->ttalamount);

    $expenditure = mysqli_query($con, "SELECT x.`id` AS expid,x.`journal_id`,x.`amount`,x.`expense_reasons`,x.`expense_reasons_subgroup`,x.`attachment`,x.`exp_dt`,x.`remark`,y.* FROM exp_journal_expenditure_orginal x ,fin_grouping_subtype y WHERE journal_id='" . $data['id'] . "' AND y.`id`=x.`expense_reasons` ORDER BY x.id ");

    while ($expendituredata = mysqli_fetch_object($expenditure)) {
        $date = $expendituredata->exp_dt;
        $pattern = "/[-\s:]/";
        $components = preg_split($pattern, $date);
        $column = $expendituredata->col_nm;
        if ($expendituredata->expense_reasons_subgroup == 0) {
            $subrsn = 'NA';
        } else {
            $subqry = mysqli_query($con, "SELECT $column  from $expendituredata->lnkwith WHERE id='$expendituredata->expense_reasons_subgroup'");
            $submitdt = mysqli_fetch_object($subqry);
            $subrsn = $submitdt->$column;
        }
        $queryimg = mysqli_query($con, "SELECT * FROM `exp_journal_attachment` WHERE `journal_id`='" . $data['id'] . "' AND `expenditure_id`='$expendituredata->expid'");
        $attachment = [];
        if (mysqli_num_rows($queryimg) > 0) {
            while ($fetchimg = mysqli_fetch_object($queryimg)) {
                $attachment[] = [
                    "filename" => resolveAttachmentPath($fetchimg->attachment,$data['created_on']),
                    "status"   => $fetchimg->verifyStatus,
                    "reason"   => $fetchimg->verifyReason
                ];
            }
        } else {
            $attachment = [];
        }
        $list2 = array("date" => $expendituredata->exp_dt, "Expense Head" => $expendituredata->subtypenm, "Sub Category" => $subrsn, "Attachment" => $attachment, "expense_reasons" => $expendituredata->expense_reasons, "expense_reasons_subgroup" => $expendituredata->expense_reasons_subgroup, "Amount" => $expendituredata->amount, "Remark" => $expendituredata->remark);
        array_push($response3, $list2);
    }
    $expenditure2 = mysqli_query($con, "SELECT sum(`amount`) as ttalamount from exp_journal_expenditure_orginal WHERE journal_id='$id' ");
    $expendituredata2 = mysqli_fetch_object($expenditure2);
    $hstry_details = mysqli_query($con, "SELECT * FROM exp_jrnl_hstry WHERE journal_id='$id'");
    $cnthsty = mysqli_num_rows($hstry_details);
    if ($cnthsty != 0) {
        $hstry_details = mysqli_query($con, "SELECT x.*,y.`fullname` from exp_jrnl_hstry x, mstr_emp y WHERE x.`journal_id`='$id' AND x.`modify_by`=y.`id`");
        while ($hstydata = mysqli_fetch_object($hstry_details)) {
            $hstry_append = mysqli_query($con, "SELECT x.*,y.* FROM exp_journal_append_hstry x,fin_grouping_subtype y WHERE x.jid='$id' AND x.jrnl_hsty_id='$hstydata->id' AND  x.rsn=y.id");
            $expense_date = [];
            $expense_head = [];
            $sub_category = [];
            $amount = [];
            while ($appenddata = mysqli_fetch_object($hstry_append)) {
                $expense_date[] = array($appenddata->expn_dt);
            }
            $hstry_append = mysqli_query($con, "SELECT x.*,y.* FROM exp_journal_append_hstry x,fin_grouping_subtype y WHERE x.`jid`='$id' AND x.`jrnl_hsty_id`='$hstydata->id' AND  x.`rsn`=y.`id`");
            while ($appenddata = mysqli_fetch_object($hstry_append)) {
                $expense_head[] = array($appenddata->subtypenm);
            }
            $hstry_append = mysqli_query($con, "SELECT x.*,y.* FROM exp_journal_append_hstry x,fin_grouping_subtype y WHERE x.jid='$id' AND x.jrnl_hsty_id='$hstydata->id' AND  x.rsn=y.id");
            while ($appenddata = mysqli_fetch_object($hstry_append)) {
                $column = $appenddata->col_nm;
                if ($appenddata->sub_rsn == 0) {
                    $sub_category[] = array("NA");
                } else {
                    $subqry = mysqli_query($con, "SELECT $column  from $appenddata->lnkwith WHERE id='$appenddata->sub_rsn'");
                    $submitdt = mysqli_fetch_object($subqry);
                    $sub_category[] = array($submitdt->$column);
                }
            }
            $hstry_append = mysqli_query($con, "SELECT x.*,y.* FROM exp_journal_append_hstry x,fin_grouping_subtype y WHERE x.jid='$id' AND x.jrnl_hsty_id='$hstydata->id' AND  x.rsn=y.id");
            while ($appenddata = mysqli_fetch_object($hstry_append)) {
                $amount[] = array($appenddata->amnt);
            }
            $list3 = array("Designation" => $hstydata->designation, "Modify By" => $hstydata->fullname, "Expense Date" => $expense_date, "Expense Head" => $expense_head, "Sub Category" => $sub_category, "Amount" => $amount, "Total Amount" => $hstydata->total_amount, "Modify On" => $hstydata->updt_on);
            array_push($response4, $list3);
        }
    }
    $response7 = [];
    if ($data['is_new'] == '1') {
        $result = mysqli_query($con, "SELECT * FROM `exp_journal_approval_new` WHERE `jrnl_id`='$id'");
        while ($fetch = mysqli_fetch_object($result)) {
            $sqlqwerty = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='$fetch->aprvl_id'");
            $fetchqwerty = mysqli_fetch_object($sqlqwerty);
            $list7 = array("status" => $fetch->action, "approval_stage_status" => $fetch->action . ' by ' . $fetchqwerty->fullname, "approval_msg" => $fetch->aprvl_msg, "date" => $fetch->created_on, "status_by" => $fetchqwerty->fullname);
            array_push($response7, $list7);
        }
    } else {
        $sqlqwerty = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='" . $data['entered_by'] . "'");
        $fetchqwerty = mysqli_fetch_object($sqlqwerty);
        $approval_stage_status = 'Raised by ' . $fetchqwerty->fullname;
        $sqlqwerty = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='" . $data['entered_by'] . "'");
        $fetchqwerty = mysqli_fetch_object($sqlqwerty);
        $list7 = array("status" => "Raised", "approval_stage_status" => $approval_stage_status, "approval_msg" => $data['msg'], "date" => $data['created_on'], "status_by" => $fetchqwerty->fullname);
        array_push($response7, $list7);
    }
    $list = array("id" => $data['id'], "ref_no" => $data['ref_no'], "expense_date" => $data['expense_date'], "created_on" => date("Y-m-d", strtotime($data['created_on'])), "entered_by_empcode" => $data['entered_by_empcode'], "entered_for_empcode" => $data['enteredfor_empcode'], "employee_type" => $type, "project_cordinator" => $prj_cord, "department_head" => $depart_head, "expense_for" => $data['employee_name'], "sheet_number" => $data['sheet_number'], "created_by" => $data['entered_by'], "organization_id" => $data['organization_id'], "project_id" => $data['project_id'], "sub_project_id" => $data['sub_project_id'], "bms_id" => $data['bms_id'], "bms_name" => $data['bms_name'], "total_amount" => $data['total_amount'], "status_details" => $status, "approval_stage" => $data['apprvl_stg'], "final_approval_status" => $data['finl_aprvl'], "message" => $data['msg'], "expense_info" => $response2, "expense_info_total_amt" => $expendituredata1->ttalamount, "initial_expense_info" => $response3, "initial_expense_info_total_amt" => $expendituredata2->ttalamount, "modification_details" => $response4, "approval_status_trail" => $response7);
    array_push($response, $list);
    $response1['status'] = 'success';
    $response1['journal_expense_view'] = $response;
} else {
    $response1['status'] = 'failed';
    $response1['journal_expense_view'] = '';
    $response1['message'] = 'id is required';
}
// Output JSON
echo json_encode($response1);
