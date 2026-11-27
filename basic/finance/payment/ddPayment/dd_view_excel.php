<?php

ob_start();

require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include('other_function.php');

$id = isset($_GET['view_id']) ? trim($_GET['view_id']) : '';

if ($id === '') {
    die('Missing view_id parameter');
}

$safe_id = mysqli_real_escape_string($con, $id);

/*
|--------------------------------------------------------------------------
| MAIN QUERY
|--------------------------------------------------------------------------
| x = fin_dd_pay_request
| f = fin_payment_request_dd
|
| IMPORTANT:
| Project/Sub Project are explicitly taken from x.project_id/x.sub_prj
| because these are the fields used by the main DD request.
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT
        x.id AS all_pay_id,
        x.pay_request_id,
        x.payreq_dt,
        x.request_for,
        x.payreq_by_id,
        x.organisation_id,
        x.project_id AS main_project_id,
        x.sub_prj AS main_sub_project_id,
        x.pr_num,
        x.emergency_pay,
        x.payreq_status,

        f.created_on,
        f.dd_head,
        f.beneficiary_name,
        f.payable_branch,
        f.dd_accntno,
        f.dd_banknm,
        f.dd_bnkifsc,
        f.dd_ciforcrno,
        f.prj_value_amnt,
        f.prj_credit_lmt_amnt,
        f.prj_drCr_blnc_amnt,
        f.prj_inprcs_amnt,
        f.prj_blnc_amnt,
        f.amount,
        f.remark,
        f.attachment

    FROM fin_dd_pay_request x

    LEFT JOIN fin_payment_request_dd f
        ON f.payreq_id = x.pay_request_id

    WHERE x.id = '$safe_id'
      AND LOWER(x.request_for) = 'dd'

    LIMIT 1
";

$res = mysqli_query($con, $sql);

if (!$res) {
    die("SQL Error: " . mysqli_error($con));
}

$fthpr = mysqli_fetch_object($res);

if (!$fthpr) {
    die("No DD Payment Request Found for ID: " . htmlspecialchars($id));
}


/*
|--------------------------------------------------------------------------
| LOOKUP DATA
|--------------------------------------------------------------------------
*/

$org_name = getDtls(
    $con,
    'organisation',
    'prj_organisation',
    'id',
    $fthpr->organisation_id
);

$org_name = !empty($org_name) ? $org_name : 'Not Available';


$project_name = !empty($fthpr->main_project_id)
    ? getDtls(
        $con,
        'pname',
        'prj_project',
        'id',
        $fthpr->main_project_id
    )
    : 'Not Available';

$project_name = !empty($project_name)
    ? $project_name
    : 'Not Available';


$sub_project = !empty($fthpr->main_sub_project_id)
    ? getDtls(
        $con,
        'spname',
        'prj_subproject',
        'id',
        $fthpr->main_sub_project_id
    )
    : 'Not Available';

$sub_project = !empty($sub_project)
    ? $sub_project
    : 'Not Available';


$head_name = !empty($fthpr->dd_head)
    ? getDtls(
        $con,
        'subtypenm',
        'fin_grouping_subtype',
        'id',
        $fthpr->dd_head
    )
    : 'Not Available';

$head_name = !empty($head_name)
    ? $head_name
    : 'Not Available';


$beneficiary = getpartynmFromotherhead(
    $con,
    $fthpr->dd_head,
    $fthpr->beneficiary_name
);

$beneficiary = !empty($beneficiary)
    ? $beneficiary
    : 'Not Available';


$request_by = getAllemployeedetails(
    $con,
    $fthpr->payreq_by_id
);

$request_by = !empty($request_by)
    ? $request_by
    : 'Not Available';


/*
|--------------------------------------------------------------------------
| AMOUNT
|--------------------------------------------------------------------------
*/

$amount = preg_replace(
    "/[^0-9.]/",
    "",
    $fthpr->amount ?? '0'
);

$amount = (float)$amount;

$amount_words = convertToIndianCurrency($amount);


/*
|--------------------------------------------------------------------------
| EMPLOYEE CODE
|--------------------------------------------------------------------------
*/

$empcode = 'Not Available';

$emp_query = mysqli_query(
    $con,
    "
    SELECT x.employee_id AS empcode
    FROM hr_employee_service_register x
    JOIN mstr_emp y
        ON x.emp_name = y.id
    WHERE x.ref_id = 0
      AND y.status = '1'
      AND y.id = '" . mysqli_real_escape_string(
        $con,
        $fthpr->payreq_by_id
    ) . "'

    UNION

    SELECT x.employee_id AS empcode
    FROM hr_employee_service_register x
    JOIN mstr_emp y
        ON y.mstr_ref_id = x.ref_id
    WHERE x.ref_id <> 0
      AND y.status = '1'
      AND y.id = '" . mysqli_real_escape_string(
        $con,
        $fthpr->payreq_by_id
    ) . "'

    LIMIT 1
    "
);

if ($emp_query) {

    $emp_row = mysqli_fetch_object($emp_query);

    if ($emp_row && !empty($emp_row->empcode)) {
        $empcode = $emp_row->empcode;
    }
}


/*
|--------------------------------------------------------------------------
| DATE
|--------------------------------------------------------------------------
*/

$date_format = getdateformat($con);

$request_date = !empty($fthpr->payreq_dt)
    ? date(
        $date_format,
        strtotime($fthpr->payreq_dt)
    )
    : 'Not Available';

$created_on = !empty($fthpr->created_on)
    ? date(
        $date_format . ' h:i:s A',
        strtotime($fthpr->created_on)
    )
    : 'Not Available';


/*
|--------------------------------------------------------------------------
| EXCEL HEADER
|--------------------------------------------------------------------------
*/

$filename = 'DD_Payment_Request_' . $fthpr->pr_num . '.xls';

header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
header("Content-Type: application/vnd.ms-excel");
header(
    "Content-Disposition: attachment; filename=\"" .
    $filename .
    "\""
);
header("Expires: 0");

?>

<table border="1"
       cellpadding="5"
       cellspacing="0"
       width="100%"
       style="border-collapse:collapse;font-family:Arial;">

    <tr>
        <th colspan="12">
            DD Payment Request Details
        </th>
    </tr>

    <tr>
        <td colspan="4">
            <b>Request No :</b>
            <?php echo htmlspecialchars($fthpr->pr_num); ?>
        </td>

        <td colspan="4">
            <b>Request Date :</b>
            <?php echo htmlspecialchars($request_date); ?>
        </td>

        <td colspan="4">
            <b>Employee Code :</b>
            <?php echo htmlspecialchars($empcode); ?>
        </td>
    </tr>

    <tr>
        <td colspan="4">
            <b>Payment Request For :</b>
            <?php echo htmlspecialchars($fthpr->request_for); ?>
        </td>

        <td colspan="4">
            <b>Created On :</b>
            <?php echo htmlspecialchars($created_on); ?>
        </td>

        <td colspan="4">
            <b>Request By :</b>
            <?php echo htmlspecialchars($request_by); ?>
        </td>
    </tr>

</table>

<br>

<table border="1"
       cellpadding="5"
       cellspacing="0"
       width="100%"
       style="border-collapse:collapse;font-family:Arial;">

    <tr>
        <th colspan="12">
            DD Payment Request Details
        </th>
    </tr>

    <tr>
        <th colspan="3">Organization</th>
        <th colspan="3">Project</th>
        <th colspan="3">Sub Project</th>
        <th colspan="3">Head</th>
    </tr>

    <tr>
        <td colspan="3">
            <?php echo htmlspecialchars($org_name); ?>
        </td>

        <td colspan="3">
            <?php echo htmlspecialchars($project_name); ?>
        </td>

        <td colspan="3">
            <?php echo htmlspecialchars($sub_project); ?>
        </td>

        <td colspan="3">
            <?php echo htmlspecialchars($head_name); ?>
        </td>
    </tr>

    <tr>
        <th colspan="3">Payment Credit To</th>
        <th colspan="3">Account No</th>
        <th colspan="3">Bank Name</th>
        <th colspan="3">Bank IFSC Code</th>
    </tr>

    <tr>
        <td colspan="3">
            <?php echo htmlspecialchars($beneficiary); ?>
        </td>

        <td colspan="3">
            <?php echo !empty($fthpr->dd_accntno)
                ? htmlspecialchars($fthpr->dd_accntno)
                : 'Not Available'; ?>
        </td>

        <td colspan="3">
            <?php echo !empty($fthpr->dd_banknm)
                ? htmlspecialchars($fthpr->dd_banknm)
                : 'Not Available'; ?>
        </td>

        <td colspan="3">
            <?php echo !empty($fthpr->dd_bnkifsc)
                ? htmlspecialchars($fthpr->dd_bnkifsc)
                : 'Not Available'; ?>
        </td>
    </tr>

    <tr>
        <th colspan="3">CIF No/CRN No</th>
        <th colspan="3">Payable Branch</th>
        <th colspan="3">Payment Type</th>
        <th colspan="3">Remark</th>
    </tr>

    <tr>
        <td colspan="3">
            <?php echo !empty($fthpr->dd_ciforcrno)
                ? htmlspecialchars($fthpr->dd_ciforcrno)
                : 'Not Available'; ?>
        </td>

        <td colspan="3">
            <?php echo !empty($fthpr->payable_branch)
                ? htmlspecialchars($fthpr->payable_branch)
                : 'Not Available'; ?>
        </td>

        <td colspan="3">
            <?php echo ($fthpr->emergency_pay == '1')
                ? 'Urgent'
                : 'Normal'; ?>
        </td>

        <td colspan="3">
            <?php echo !empty($fthpr->remark)
                ? htmlspecialchars($fthpr->remark)
                : 'Not Available'; ?>
        </td>
    </tr>

    <tr>
        <th colspan="12">
            Request Amount
        </th>
    </tr>

    <tr>
        <td colspan="12">
            <b>
                ₹ <?php echo number_format($amount, 2); ?>
            </b>

            <span style="color:red;">
                (<?php echo htmlspecialchars($amount_words); ?> Only)
            </span>
        </td>
    </tr>

</table>

<br>

<table border="1"
       cellpadding="5"
       cellspacing="0"
       width="100%"
       style="border-collapse:collapse;font-family:Arial;">

    <tr>
        <th colspan="10">
            Project Financial Details
        </th>
    </tr>

    <tr>
        <th colspan="2">Project Value</th>
        <th colspan="2">Credit Limit</th>
        <th colspan="2">Dr/Cr Balance</th>
        <th colspan="2">In Process Amount</th>
        <th colspan="2">Balance Amount</th>
    </tr>

    <tr>
        <td colspan="2">
            <?php echo !empty($fthpr->prj_value_amnt)
                ? htmlspecialchars($fthpr->prj_value_amnt)
                : '0.00'; ?>
        </td>

        <td colspan="2">
            <?php echo !empty($fthpr->prj_credit_lmt_amnt)
                ? htmlspecialchars($fthpr->prj_credit_lmt_amnt)
                : '0.00'; ?>
        </td>

        <td colspan="2">
            <?php echo !empty($fthpr->prj_drCr_blnc_amnt)
                ? htmlspecialchars($fthpr->prj_drCr_blnc_amnt)
                : '0.00'; ?>
        </td>

        <td colspan="2">
            <?php echo !empty($fthpr->prj_inprcs_amnt)
                ? htmlspecialchars($fthpr->prj_inprcs_amnt)
                : '0.00'; ?>
        </td>

        <td colspan="2">
            <?php echo !empty($fthpr->prj_blnc_amnt)
                ? htmlspecialchars($fthpr->prj_blnc_amnt)
                : '0.00'; ?>
        </td>
    </tr>

</table>

<br>

<?php

/*
|--------------------------------------------------------------------------
| ATTACHMENTS
|--------------------------------------------------------------------------
*/

$attachments = [];

if (!empty($fthpr->attachment)) {

    $attachments = explode(
        ',',
        $fthpr->attachment
    );

    $attachments = array_filter(
        array_map(
            'trim',
            $attachments
        )
    );
}

?>

<table border="1"
       cellpadding="5"
       cellspacing="0"
       width="100%"
       style="border-collapse:collapse;font-family:Arial;">

    <tr>
        <th colspan="12">
            Attachment Details
        </th>
    </tr>

    <tr>
        <th>Sl No</th>
        <th colspan="11">
            Attachment Name
        </th>
    </tr>

    <?php if (!empty($attachments)) { ?>

        <?php $i = 1; ?>

        <?php foreach ($attachments as $attachment) { ?>

            <tr>
                <td>
                    <?php echo $i++; ?>
                </td>

                <td colspan="11">
                    <?php echo htmlspecialchars(
                        basename($attachment)
                    ); ?>
                </td>
            </tr>

        <?php } ?>

    <?php } else { ?>

        <tr>
            <td colspan="12" align="center">
                No Attachment Found
            </td>
        </tr>

    <?php } ?>

</table>

<br>

<?php

/*
|--------------------------------------------------------------------------
| APPROVAL TRAIL
|--------------------------------------------------------------------------
*/

$resultapp = mysqli_query(
    $con,
    "
    SELECT
        x.*,
        m.fullname

    FROM fin_dd_payreq_aprvl_msg x

    LEFT JOIN mstr_emp m
        ON x.stat_msg_by = m.id

    WHERE x.payreqid = '" .
        mysqli_real_escape_string(
            $con,
            $fthpr->pay_request_id
        ) .
    "'

    ORDER BY x.id DESC
    "
);

?>

<?php if ($resultapp && mysqli_num_rows($resultapp) > 0) { ?>

<table border="1"
       cellpadding="5"
       cellspacing="0"
       width="100%"
       style="border-collapse:collapse;font-family:Arial;">

    <tr>
        <th colspan="12">
            Approval Trail
        </th>
    </tr>

    <tr>
        <th>Sl No</th>
        <th>Status</th>
        <th>Action By</th>
        <th>IP Address</th>
        <th>Date Time</th>
        <th>Message</th>
    </tr>

    <?php

    $a = 1;

    while ($row = mysqli_fetch_object($resultapp)) {

    ?>

        <tr>

            <td>
                <?php echo $a++; ?>
            </td>

            <td>
                <?php echo htmlspecialchars(
                    $row->stage_remark ?? ''
                ); ?>
            </td>

            <td>
                <?php echo htmlspecialchars(
                    $row->fullname ?? ''
                ); ?>
            </td>

            <td>
                <?php echo htmlspecialchars(
                    $row->ipaddress ?? ''
                ); ?>
            </td>

            <td>
                <?php
                echo !empty($row->created_on)
                    ? date(
                        'd-m-Y h:i:s A',
                        strtotime($row->created_on)
                    )
                    : '';
                ?>
            </td>

            <td>
                <?php echo htmlspecialchars(
                    $row->reqaprvlmsg ?? ''
                ); ?>
            </td>

        </tr>

    <?php } ?>

</table>

<?php } ?>