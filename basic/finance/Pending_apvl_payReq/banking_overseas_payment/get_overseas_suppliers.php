<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

include_once('pagination.php');
include_once('functions.php');

$session_id = $_SESSION['ERP_SESS_ID'];
$approvers  = getPaymentApprovers($con);

$first       = explode(",", $approvers['first_approver']);
$second      = explode(",", $approvers['sec_approver']);
$third       = explode(",", $approvers['third_approver']);
$repay_apprv = explode(",", $approvers['repayment_apprv']);

if (!in_array($session_id, $first) && !in_array($session_id, $second) && !in_array($session_id, $third) && !in_array($session_id, $repay_apprv)) {
    $noRes = "No Records Found";
    $output  = '<tr>';
    $output .= '<td class="text-center" colspan="19" style="color:#ff0000;">' . $noRes . '</td>';
    $output .= '</tr>';
    $response["tbl"]    = $output;
    $response["pgHtml"] = "";
    echo json_encode($response);
    exit;
}

$limit = $_POST['limit'];
list($page, $start) = limitOffsetPagination($limit, 'pg_overseas');

$response     = array();
$pgNum        = $_POST['pg_overseas'];
$query        = $_POST['query'];
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit;

$statement  = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);

$output = "";
$rows   = array();
$tab    = $_POST['tab'] ?? '';

function getRowData($con, $fetch, $first, $second, $third, $session_id, $tab = '')
{
    $splrqr = mysqli_query($con, "SELECT x.*, y.supplier_name, z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm` = y.`id` AND x.`prjctnm` = z.`id` AND x.`payreq_id` = '$fetch->pay_request_id'");

    if (!$splrqr) {
        return false;
    }

    $fthsplr = mysqli_fetch_object($splrqr);

    if (!$fthsplr) {
        return false;
    }

    $cre_to  = $fthsplr->supplier_name;
    $prjname = $fthsplr->pname;

    if ($fetch->organisation_id == '0') {
        $po_num = $fthsplr->po_num;
        $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
    } else {
        $organisation_id = $fetch->organisation_id;
    }

    $organ_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id);

    if ($fetch->is_multiple_prnum == 0) {
        $pr_num = $fetch->pr_num;
    } else {
        $prnums = explode('#', $fetch->pr_num);
        $pr_num = $prnums[0] . ' - ' . end($prnums);
    }

    $payreqdt = formatDateTime($fetch->payreqdt, getdateformat($con));
    $finaldt = formatDateTime($fetch->finaldt, getdateformat($con));

    if ($fetch->bank_payment_sts == "0") {
        $approver_ids = $first;
    } elseif ($fetch->bank_payment_sts == "2") {
        $approver_ids = $second;
    } elseif ($fetch->bank_payment_sts == "3") {
        $approver_ids = $third;
    } elseif ($fetch->bank_payment_sts == "1") {
        $apprversts = "Approved";
    } elseif (in_array($fetch->bank_payment_sts, ["4", "5", "6"])) {
        $apprversts = "Rechecked";
    }

    if (!empty($approver_ids)) {
        if (empty($tab)) {
            if (!in_array($session_id, $approver_ids)) {
                return false;
            }
        }

        $approver_ids = implode(",", $approver_ids);
        $apprvchk = mysqli_query($con, "SELECT GROUP_CONCAT(fullname) AS frstemp FROM mstr_emp WHERE id IN($approver_ids)");
        $apprvdata = mysqli_fetch_object($apprvchk);
        $apprversts = "Pending With " . $apprvdata->frstemp;
    }

    $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $pr_num . "'");
    $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $pr_num . "'");

    $offline_payment = (mysqli_num_rows($detaisl) == 0 && mysqli_num_rows($detais2) == 0);

    return array(
        'reqid'          => $fetch->pay_request_id,
        'organ_name'     => $organ_name,
        'payreqfor'      => $fetch->payreqfor,
        'pr_num'         => $pr_num,
        'payreqdt'       => $payreqdt,
        'currency_cd'    => $fthsplr->currency_cd,
        'ex_rate'        => $fthsplr->ex_rate,
        'payreq_amt'     => $fetch->payreq_amt,
        'fullname'       => $fetch->fullname,
        'supplier'       => $cre_to,
        'project'        => $prjname,
        'finaldt'        => $finaldt,
        'apprversts'     => $apprversts,
        'offline_payment' => $offline_payment
    );
}

if ($total_data > 0) {
    while ($fetch = mysqli_fetch_object($statement)) {
        $row = getRowData($con, $fetch, $first, $second, $third, $session_id, $tab);
        if ($row) {
            $rows[] = $row;
        }
    }
}

if (count($rows) > 0) {
    $j = $start + 1;

    for ($i = 0; $i < count($rows); $i++) {
        $fetch_data = $rows[$i];

        $output .= "<tr class='text-center'>
            <td>{$j}</td>
            <td>" . $fetch_data['organ_name'] . "</td>
            <td>" . $fetch_data['payreqfor'] . "</td>
            <td>" . $fetch_data['pr_num'] . "</td>
            <td>" . $fetch_data['payreqdt'] . "</td>
            <td>" . $fetch_data['currency_cd'] . "</td>
            <td>" . $fetch_data['ex_rate'] . "</td>
            <td>" . $fetch_data['payreq_amt'] . "</td>
            <td>" . $fetch_data['fullname'] . "</td>
            <td>" . $fetch_data['supplier'] . "</td>
            <td>" . $fetch_data['project'] . "</td>
            <td>" . $fetch_data['finaldt'] . "</td>
            <td>" . $fetch_data['apprversts'] . "</td>";

        if ($fetch_data['offline_payment']) {
            $output .= "<td><a href='../../payment/supplierPayment/supplier_view.php?id=" . $fetch_data['reqid'] . "&types=pendings' class='btn btn-success btn-xs mb-1 mr-1'><i class='fa-solid fa-eye'></i> View</a></td>";
        } else {
            $output .= "<td><span class='text-danger font-weight-bold'>Offline Payment Done</span></td>";
        }

        $output .= "</tr>";
        $j++;
    }
} else {
    $output .= "<tr><td class='text-center' colspan='19' style='color:red;'>No Records Found</td></tr>";
}

$output1 = endPartPagination($page, $limit, $total_data, $start, count($rows));

$response["tbl"]    = $output;
$response["pgHtml"] = $output1;

echo json_encode($response);
