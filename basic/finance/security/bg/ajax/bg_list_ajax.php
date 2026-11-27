<?php
require_once('../../../../config.php');
require_once('../../../../auth.php');
include_once('../../../../approvalmatrixfunction.php');
include_once('../classes/BGFunction.php');
include_once('../classes/BGPagination.php');
$session_id = $_SESSION['ERP_SESS_ID'];

$bgFunction   = new BGFunction($con, $session_id);
$bgPagination = new BGPagination();

$limit      = $_POST['limit'];
$pageName   = mysqli_real_escape_string($con, $_POST['pageName']);

switch ($pageName) {
    case 'My_BG':
        $page = $_SESSION['pg_my_bg'] ?? 1;
        break;
    case 'All_BG':
        $page = $_SESSION['pg_all_bg'] ?? 1;
        break;
    case 'Pending_BG':
        $page = $_SESSION['pg_pending_bg'] ?? 1;
        break;
    default:
        $page = 1;
}

list($page, $start) = $bgPagination->limitOffsetPagination($limit, $page);

$response     = [];
$output       = "";

$query        = $_POST['query'] ?? '';
$tab          = $_POST['tab'] ?? '';
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement    = mysqli_query($con, $query);
$total_data   = mysqli_num_rows($statement);

$statement    = mysqli_query($con, $filter_query);
$isPending    = ($tab == "pending");

$rows = [];
if ($total_data > 0) {

    $url = "finance/security/bg/pending_bg.php";
    $menuid = getMenuById($con, $url);

    // approval delay
    if ($pageName == "All_BG") {
        $maxStage = getmaxStage($con, "fin_bg_enquiry_msgs", "stage_no");
    }


    while ($fetch = mysqli_fetch_object($statement)) {
        if ($pageName == "My_BG" || $pageName == "All_BG") {
            $row = $bgFunction->getRowDataAllMy($fetch, $menuid, $pageName);
        } else if ($pageName == "Pending_BG") {
            $row = $bgFunction->getRowDataPending($fetch, $menuid, $isPending);
        }
        if ($row) $rows[] = $row;
    }
}

if (count($rows) > 0) {
    $i = $start + 1;

    foreach ($rows as $fetch_data) {

        // Pending approver validation
        $output .= '<tr><td class="text-center">' . $i . '</td>
                    <td>' . htmlspecialchars($fetch_data['bg_date']) . '</td> 
                    <td class="text-center">' . htmlspecialchars($fetch_data['orgn'] ?: 'Not Available') . '</td> 
                    <td class="text-center">' . htmlspecialchars($fetch_data['pname'] ?: 'Not Available') . '</td> 
                    <td class="text-center">' . htmlspecialchars($fetch_data['spname'] ?: 'Not Available') . '</td> 
                    <td class="text-center">' . htmlspecialchars($fetch_data['bgdoc_no'] ?: 'Not Available') . '</td>
                    <td class="text-center">' . htmlspecialchars($fetch_data['bg_amnt'] ?: 'Not Available') . '</td>
                    <td class="text-center">' . htmlspecialchars($fetch_data['bg_bnknm'] ?: 'Not Available') . '</td> 
                    <td class="text-center">' . htmlspecialchars($fetch_data['dept_bg'] ?: 'Not Available') . '</td>
                    <td class="text-center">' . htmlspecialchars($fetch_data['bgexpr_dt']) . '</td> 
                    <td class="text-center">' . ($fetch_data['raiser'] ?? 'Not Available') . '</td>
                    <td class="text-center">' . htmlspecialchars($fetch_data['created_on'] ?? 'Not Available') . '</td>
                    <td class="text-center">' . htmlspecialchars($fetch_data['sanction_name'] ?: 'Not Available') . '</td>
                    <td class="text-center">' . htmlspecialchars($fetch_data['isuedto'] ?: 'Not Available') . '</td> 
                    <td class="text-center">' . htmlspecialchars($fetch_data['stte'] ?: 'Not Available') . '</td> 
                    <td class="text-center">' . htmlspecialchars($fetch_data['bgclaim_dt']) . '</td>
                    <td class="text-center"><span class="badgepending" style="' . $fetch_data['style'] . ' padding:3px; display:inline-block;">' . htmlspecialchars($fetch_data['status']) . '</span></td>
                    <td class="text-center"><span style="' . $fetch_data['stage_clr'] . '">' . $fetch_data['data'] . '</span></td>';
        if ($pageName == "All_BG") {
            $output .= getApprover_delay_dynamic_td($fetch_data['delay_approver_array'], $maxStage);
        }
        $output .= '<td><span style="color:red;">' . htmlspecialchars($fetch_data['stg_remark']) . '</span></td>
                    <td class="text-center">';

        if ($pageName == 'My_BG') {
            if ($fetch_data['empid'] == $session_id && ($fetch_data['stat'] == 3 || $fetch_data['stat'] == 0) && ($fetch_data['hist_status'] != '99' && $fetch_data['hist_status'] != '92' && $fetch_data['hist_status'] != '91')) {
                $output .= '<a href="bg_edit.php?id=' . urlencode($fetch_data['id']) . '" class="btn btn-warning btn-xs mb-1">
                                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                                        </a>';
            }
        }

        $output .= '<a href="bg_view.php?id=' . urlencode($fetch_data['id']) . '&pageName=' . $pageName . '&tab=' . $tab . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</a>';

        $output .= '</td></tr>';
        $i++;
    }
} else {
    $output .= "<tr><td class='text-center' colspan='23' style='color:red;'>No Records Found</td></tr>";
}

//Pagination
$output1 = "";

if ($pageName == "Pending_BG")
    $output1 = $bgPagination->endPartPagination($page, $limit, $total_data, $start, count($rows)); // for pending
else
    $output1 = $bgPagination->endPartPagination($page, $limit, $total_data, $start);               // for my and all 

$response["tbl"] = $output;
// $response["testOuput"] = count($mArray);

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
