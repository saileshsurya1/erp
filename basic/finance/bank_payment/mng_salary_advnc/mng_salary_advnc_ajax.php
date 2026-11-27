<?php
require_once('../../../auth.php');
require_once('../../../config.php');
// include_once('../../../approvalmatrixfunction.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
require_once('payfunction.php');

?>

<?php
if (session_id() == "") {
	session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
// echo $sessionid;exit;
$limit = $_POST['limit'];
$page = 1;
if (isset($_POST['page'])) {
	if ($_POST['page'] > 1) {
		$start = (($_POST['page'] - 1) * $limit);
		$page = $_POST['page'];
	} else {
		$start = 0;
	}
} else if (isset($_SESSION['pgNum'])) {
	if ($_POST['start'] == 0) {
		$start = 0;
	} else {
		$start = (($_SESSION['pgNum'] - 1) * $limit);
		$page = $_SESSION['pgNum'];
	}
} else {
	$start = 0;
}

$response = array();
$query = $_POST['query'];
//echo $query; exit();
$pageName = $_POST['pageName'];
$tab_ID = $_POST['tab_ID'];

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);

$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);

$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
$all_prj_arr = [];
//changes end here 
$url = "hr/salary_advance/hr_earlysalary_approval.php?tab=pending";
// $menuid = getMenuById($con, $url);
if ($total_data > 0) {
	$i = $start + 1;
	$sl = 0;
	//   echo $query;
	//$statement = mysqli_query($con, $query);
	while ($fetch = mysqli_fetch_object($statement)) {
		$main_id = $fetch->id;
		$bene_id = $fetch->fullname_id;
		$emp_name = getAllemployeedetails($con, $bene_id);
		$early_sal_req = $fetch->early_sal_req_id;
		$esadv_id = $fetch->esadv_id;

		$created_on = !empty($fetch->created_on) ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '00-00-0000 00:00:00';
		//$doj                     = !empty($fetch->doj) ? date('d-m-Y', strtotime($fetch->doj)) : '00-00-0000 00:00:00';
		$organization_name = !empty($fetch->organisation) ? $fetch->organisation : "N/A";
		$project_name = !empty($fetch->pname) ? $fetch->pname : "N/A";
		$subproject_name = !empty($fetch->spname) ? $fetch->spname : "N/A";
		// $department              = !empty($fetch->dept_name) ? $fetch->dept_name : "N/A";
		// $location                = !empty($fetch->lname) ? $fetch->lname : "N/A";
		$salary = $fetch->salary;
		$req_amount = $fetch->esal_amount;
		$esalapproved_amount = $fetch->esalapproved_amount;


		//Beneficiary details
		// echo"bene_id========".$bene_id;

		$benedeatils = getBeneficiaryDetails($con, $bene_id, "mstr_emp");
		if (isset($benedeatils->account_no)) {
			$bene_account_no = $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';
		} else {
			$bene_account_no = 'Not Available';
		}
		if (isset($benedeatils->banknm)) {
			$bene_bankname = $benedeatils->banknm ? $benedeatils->banknm : 'Not Available';
		} else {
			$bene_bankname = 'Not Available';
		}
		if (isset($benedeatils->branchnam)) {
			$bene_branchname = $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available';
		} else {
			$bene_branchname = 'Not Available';
		}
		if (isset($benedeatils->domtic_ifsc)) {
			$bene_ifsccode = $benedeatils->domtic_ifsc ? $benedeatils->domtic_ifsc : 'Not Available';
		} else {
			$bene_ifsccode = 'Not Available';
		}
		if (isset($benedeatils->subtype)) {
			$bene_subtyname = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $benedeatils->subtype);

		}
		if (isset($bene_subtyname)) {
			$bene_subtyname = $bene_subtyname ? $bene_subtyname : 'Not Available';
		} else {
			$bene_subtyname = 'Not Available';
		}
		// //== Benificiary name
		$benificiary_name = getBeneficiaryName($con, $benedeatils);

		$output .= '<tr class="text-center">
                        <td>' . $i . '</td>
                        <td>' . $organization_name . '</td>
                       <td><span style="color:blue;font-weight:bold">' . $esadv_id . '</span> <span style="color:red;">(' . $early_sal_req . ')</span></td>

                         <td>' . $emp_name . '</td>
                         <td>' . $created_on . '</td>
                         <td>' . $emp_name . '</td>
                         <td>' . $project_name . '</td>
                         <td>' . $subproject_name . '</td>
                         <td>' . $salary . '</td>
                         <td>' . $req_amount . '</td>
                         <td><span style="color:blue;font-weight:bold">' . $esalapproved_amount . '</span></td>
                         <td><span style="color:blue;font-weight:bold">' . $benificiary_name . '</span></td>
                         <td><span style="color:blue;font-weight:bold">' . $bene_account_no . '</span></td>
                         <td>' . $bene_bankname . '</td>
                         <td>' . $bene_branchname . '</td>
                         <td><span style="color:blue;font-weight:bold">' . $bene_subtyname . '</span></td>
						<td>' . '<a class="btn btn-primary mr-1"
    data-toggle="modal"
    data-target="#payment_request_details"
    onclick="paymentDetailsfunction(\'' . $main_id . '\',\'Salary_Advance\',\'online\',\'\',\'' . $esadv_id . '\')"
    style="cursor:pointer; font-size:12px">
    Pay Now
</a>
<a class="btn btn-danger mr-1"
    onclick="reject_Detailsfunction(\'' . $main_id . '\',\'Salary_Advance\', \'' . $esadv_id . '\')"
    style="cursor:pointer; font-size:12px">
    Reject
</a>'
			. '</td>


											
                        
                      </tr>';

		$i++;
	}
} else {
	$output .= '<tr>
            <td colspan="15" class="text-center text-danger">
                No record found
            </td>
        </tr>';
}


// changes end here

$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

$output1 .= '
      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
      <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
          <div class="pagination-container">
              <nav>
                  <ul class="pagination">';

$total_links = ceil($total_data / $limit);
$sr_flink = '';
$sa_llink = '';
$previous_link = '';
$next_link = '';
$page_link = '';
$range = 2; // Number of pages to show before and after the current page

if ($total_links > ($range * 2)) {
	if ($page < $range + 1) {
		for ($count = 1; $count <= ($range * 2); $count++) {
			$page_array[] = $count;
		}
		$page_array[] = '...';
		$page_array[] = $total_links;
	} else {
		$end_limit = $total_links - $range;
		if ($page > $end_limit) {
			$page_array[] = 1;
			$page_array[] = '...';
			for ($count = $end_limit - ($range * 2); $count <= $total_links; $count++) {
				$page_array[] = $count;
			}
		} else {
			$page_array[] = 1;
			$page_array[] = '...';
			for ($count = $page - $range; $count <= $page + $range; $count++) {
				$page_array[] = $count;
			}
			$page_array[] = '...';
			$page_array[] = $total_links;
		}
	}
} else {
	for ($count = 1; $count <= $total_links; $count++) {
		$page_array[] = $count;
	}
}
for ($count = 0; $count < count($page_array); $count++) {
	if ($page == $page_array[$count]) {
		$page_link .= '
          <li class="page-item active">
            <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
          </li>
          ';

		$previous_id = $page_array[$count] - 1;
		if ($previous_id > 0) {
			$sr_flink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="1" onClick="navPage(1)">First</a></li>';
			$previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
		} else {
			$sr_flink = '<li class="page-item disabled"> <a class="page-link" href="#">First</a></li>';
			$previous_link = '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
		}
		$next_id = $page_array[$count] + 1;

		if ($next_id >= $total_links) {
			$next_link = '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
			$sa_llink = '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
		} else {
			$sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
			$next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
		}
	} else {
		if ($page_array[$count] == '...') {
			$page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
		} else {
			$sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
			$page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
		}
	}
}

$output1 .= $sr_flink . $previous_link . $page_link . $next_link . $sa_llink;
$output1 .= '</ul>
        </nav>
    </div>
</div>';


$response["tbl"] = $output;

//If any page you don't want to show pagination
if ($pageName == " ") {
	$response["pgHtml"] = '';
} else {
	$response["pgHtml"] = $output1;
}
echo json_encode($response);
?>