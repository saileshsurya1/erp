<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../functions.php');
include_once('../Common_Pagination/pagination.php');

$session_id         = $_SESSION['ERP_SESS_ID'];
$limit              = $_POST['limit'];
list($page, $start) = limitOffsetPagination($limit, 'pg_prefix');

$response           = array();
$pgNum              = $_POST['pg_prefix'];
$query              = "SELECT x.id, x.req_no,x.prefix, b.bankname AS bank_name, z.accnum AS finbnk_accunt, z.branch AS finbnk_brnch, z.ifsc AS finbnk_ifsc, m.fullname AS created_by_name, x.created_on, x.created_by, x.status , a.accntnum AS finbnkacunt_num FROM fin_beneficiary_virtual_prefixdtls x LEFT JOIN fin_bank z ON z.id = x.accuntno_id LEFT JOIN fin_bankname b ON b.id = x.bankid LEFT JOIN fin_bankaccount a ON a.id = (SELECT id FROM fin_bankaccount WHERE bnkname = z.id LIMIT 1) LEFT JOIN mstr_emp m ON m.id = x.created_by";
$query             .= $_POST['query'];

$filter_query       = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement          = mysqli_query($con, $query);
$total_data         = mysqli_num_rows($statement);

$statement          = mysqli_query($con, $filter_query);
$total_filter_data  = mysqli_num_rows($statement);
$output             = "";

if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {

        $req_no          = safe($fetch->req_no);
        $prefix          = safe($fetch->prefix);
        $bank_name       = safe($fetch->bank_name);
        $finbnk_accunt   = safe($fetch->finbnk_accunt);
        $finbnkacunt_num = safe($fetch->finbnkacunt_num);
        $finbnk_brnch    = safe($fetch->finbnk_brnch);
        $finbnk_ifsc     = safe($fetch->finbnk_ifsc);

        // Created By
        $created_by_name = getAllemployeedetails($con, $fetch->created_by) ?? 'Not Available';

        $created_on = !empty($fetch->created_on)
            ? htmlspecialchars(date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on)))
            : 'Not Available';

        $output .= '<tr class="text-center">
                        <td>' . $i . '</td>
                        <td>' . $req_no . '</td>
                        <td>' . $prefix . '</td>
                        <td>' . customWrap($bank_name) . '</td>
                        <td>' . $finbnk_accunt . '</td>
                        <td>' . $finbnkacunt_num . '</td>
                        <td>' . customWrap($finbnk_brnch) . '</td>
                        <td>' . $finbnk_ifsc . '</td>               
                        <td>' . customWrap($created_by_name,25) . '</td>
                        <td>' . $created_on . '</td>';
        if ($fetch->status == 1) {
            $output .= '<td><span class="btn btn-success" onclick="changePrefixStatus(' . $fetch->id .',' . $fetch->status . ')">Active</span></td>';
        } elseif ($fetch->status == 0) {
            $output .= '<td><span class="badge bg-secondary">Inactive</span></td>';
        }
        $output .= '</td></tr>';
        $i++;
    }
} else {
    $noRes = "No Records Found";
    $output .= '<tr>';
    $output .= '<td class="text-center" colspan="19" style="color: #ff0000;">' . $noRes . '</td>
                      </tr>';
}
//Pagination
$output1 = "";
$output1 = endPartPagination($page, $limit, $total_data, $start);

$response["tbl"] = $output;
// $response["testOuput"] = count($mArray);

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
