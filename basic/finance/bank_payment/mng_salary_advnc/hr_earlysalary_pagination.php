<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
?>

<?php
if (session_id() == "") {
  session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
// echo $sessionid;exit;
$limit = $_POST['limit'];
$page = 1;
if ($_POST['page']) {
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
// echo $query; exit();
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
$menuid = getMenuById($con, $url);
if ($total_data > 0) {
  $i = $start + 1;
  $sl = 0;
  $statement = mysqli_query($con, $query);
  while ($fetch = mysqli_fetch_object($statement)) {
    $emp_id                  = $fetch->fullname_id;
    $emp_name                = getAllemployeedetails($con, $emp_id);
    $early_sal_req           = $fetch->early_sal_req_id;
    $created_on              = !empty($fetch->created_on) ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '00-00-0000 00:00:00';
    $doj                     = !empty($fetch->doj) ? date('d-m-Y', strtotime($fetch->doj)) : '00-00-0000 00:00:00';
    $organization_name       = !empty($fetch->organisation) ? $fetch->organisation : "N/A";
    $project_name            = !empty($fetch->pname) ? $fetch->pname : "N/A";
    $subproject_name         = !empty($fetch->spname) ? $fetch->spname : "N/A";
    $department              = !empty($fetch->dept_name) ? $fetch->dept_name : "N/A";
    $location                = !empty($fetch->lname) ? $fetch->lname : "N/A";
    $salary                  = $fetch->salary;
    $req_amount              = $fetch->esal_amount;
    $app_amnt                = mysqli_fetch_object(mysqli_query($con, "SELECT esalapproved_amount FROM hr_earlysalary_emi_details WHERE early_sal_req_id = '$early_sal_req'"));
    $approve_amount          = $app_amnt->esalapproved_amount;
    $stage_no                = $fetch->appr_stage;
    $stat                    = $fetch->appr_status;
    $project_id              = $fetch->prj_id;
    $subproj_id              = $fetch->subj_id;
    $deptid                  = $fetch->dept_id;
    if (!empty($req_amount)) {
      $request_amount = $req_amount;
    } else {
      $request_amount = $approve_amount;
    }
    $table                   = "hr_earlysalary_history";
    $fieldname               = "earlysalary_id";
    $refid                   = $fetch->id;
    $refcolmn                = "app_status";
    $hstg_nm                 = "app_stageno";
    $dtlsapprovercol         = "created_by";
    $organization_id         = $fetch->org_id;
    $group_id_col            = "group_id";
    $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
    $group_id_value = getDbResult($con, $group_id_col, $table, $where);
    $main_table_nm           = "hr_earlysalary_request";
    $main_table_stat_nm      = "appr_status";
    $main_table_stg_nm       = "appr_stage";
    $tblld                   = 'id';
    $getfield                = "stage_remark";
    $approver_array          = array();

    $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $emp_id, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol, $organization_id, $group_id_col, $group_id_value);
    
    //  echo "ss : ".$menuid.'---'.$stage_no.'---'.$stat.'---'.$project_id.'---'.$subproj_id.'---'.$deptid.'---'.$request_amount.'---'.$emp_id.'---'.$table.'---'.$fieldname.'---'.$refid.'---'.$refcolmn.'---'.$hstg_nm.'---'.$dtlsapprovercol.'---'.$organization_id.'---'.$group_id_col.'---'.$group_id_value;
    //             exit();
                // ss : 2488---11---1---0---0---1---5000.00---579---hr_earlysalary_history---earlysalary_id---7---app_status---app_stageno---created_by---4---group_id---1
    // print_r($employeeid);exit();

    $approver_array[] = $employeeid;


    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
    // For stage...
    if ($stat == 1) {
      $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT m.fullname FROM hr_earlysalary_history h LEFT JOIN mstr_emp m ON h.created_by = m.id WHERE h.earlysalary_id = '$fetch->id' AND h.app_status = '1' ORDER BY h.id DESC LIMIT 1"));

      if ($upfetch && !empty($upfetch->fullname)) {
        $data = "Approved By $upfetch->fullname";
      } else {
        $data = "N/A";
      }
    } else {
      $data = ($stat == 0 || $stat == 2)
        ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $emp_id, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblld, $refid, $hstg_nm, $organization_id, $group_id_col, $group_id_value, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm)
        : statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, $refcolmn);
    }

    // Status and Stage color 
    $ColorOptions = [
      '0' => [
        'style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100',
        'stage' => 'color:#cf8e09'
      ],
      '6' => [
        'style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100',
        'stage' => 'color:#ed063ed6'
      ],

      '3' => [
        'style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100',
        'stage' => 'color:#a74402'
      ],
      '1' => [
        'style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100',
        'stage' => 'color:#419f0f'
      ]
    ];

    // Default values
    $default = [
      'style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100',
      'stage' => 'color:#696cff'
    ];

    $colors = isset($ColorOptions[$stat]) ? $ColorOptions[$stat] : $default;

    $st_style = $colors['style'];
    $stg_cl = $colors['stage'];

    /////// FOR MY STATEMENT TAB /////// ////// START /////
    $esa_date = date('d-m-Y H:i:s', strtotime($fetch->esadv_date));
    $mystatement = mysqli_fetch_object(mysqli_query($con, "SELECT early_sal_req_id, emp_srvc_reg_id, esadv_id, esalapproved_amount, emi, amount_paid, espay_status, status FROM hr_earlysalary_emi_details WHERE early_sal_req_id = '$early_sal_req'"));
    $req_id   = $mystatement->early_sal_req_id;
    $esa_id   = $mystatement->esadv_id;

    ///// advance taken
    // $esreq_id = $fetch->early_sal_req_id;
    // $esadv_id = $fetch->esadv_id;
    //-----------------------------Checking loan id present in table or not
    $check_esadvid = mysqli_query($con, "SELECT `early_sal_req_id`, `esadv_id` FROM `hr_earlysalary_emi_details` WHERE `early_sal_req_id`='$req_id' AND `esadv_id` = '$esa_id' ");
    $checkesadvid_result = mysqli_fetch_object($check_esadvid);
    if ($checkesadvid_result) {
      //---------------------------------Fetching total adv collected.
      $fetch_esadvcollected = mysqli_query($con, "SELECT SUM(amount_paid) as adv_collected FROM `hr_earlysalary_emi_details` WHERE `early_sal_req_id`='$req_id' AND `esadv_id` = '$esa_id' ");
      $fetchesadvcollected_result = mysqli_fetch_object($fetch_esadvcollected);
      if ($fetchesadvcollected_result) {
        $advance_collected = $fetchesadvcollected_result->adv_collected;
      } else {
        $advance_collected = '0';
      }
    } else {
      $advance_collected = '0';
    }


    ///////// advance due
    if ($fetchesadvcollected_result->adv_collected) {
      $adv_col = $fetchesadvcollected_result->adv_collected;
      $adv_due = $approve_amount  - $adv_col;
      if ($adv_due > 0) {
        $advance_due = $adv_due;
      } else {
        $advance_due = '0';
      }
    } else {
      $adv_due = $approve_amount - 0;
      $advance_due = $adv_due;
    }

    // ---------------- ACTION BUTTONS ------------------
    // $approver_values = explode(',', $approver_array[0]);
    $action_html = '';
    if ($pageName == 'all_earlysalary') {

      $action_html .= '
        <a href="viewearlysalary.php?id=' . $early_sal_req . '" class="btn btn-success btn-xs mb-1" style="text-decoration:none;"> <i class="fa-solid fa-eye"></i> <b>View</b></a>';
    } elseif ($pageName == 'add_earlysalary') {

      if ($stat == '3' || ($stat == '0')) {
        $action_html .= '<a href="earlysalaryrequest.php?id=' . $early_sal_req . '&empid=' . $refid . '&action=edit"> <button type="button" class="btn btn-warning btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit </button> </a>';
        $action_html .= '<a href="viewearlysalary.php?id=' . $early_sal_req . '" class="btn btn-success btn-xs mb-1" style="text-decoration:none;"> <i class="fa-solid fa-eye"></i> <b>View</b></a>';
      } elseif ( $tab_ID == 'mystatement'){
        $action_html .= '<a href="view_esemi_details_new.php?id=' . $early_sal_req . '"> <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button> </a>';
      } else {
      $action_html .= '
        <a href="viewearlysalary.php?id=' . $early_sal_req . '" class="btn btn-success btn-xs mb-1" style="text-decoration:none;"> <i class="fa-solid fa-eye"></i> <b>View</b></a>';
      }
    } elseif ($pageName == 'pend_earlysalary') {

      if (($tab_ID == 'pending') || $tab_ID == 'hold_apprvl') {
        $action_html .= '
            <a href="viewearlysalary.php?id=' . $early_sal_req . '&redirect=approval"> <button type="button" class="btn btn-success btn-xs mb-1"> <i class="fa-solid fa-eye"></i> View </button> </a>';
      } elseif ($tab_ID == 'recheck_appvl') {
        $action_html .= '
            <a href="viewearlysalary.php?id=' . $early_sal_req . '"> <button type="button" class="btn btn-success btn-xs mb-1"> <i class="fa-solid fa-eye"></i> View </button> </a>';
      }
    } elseif ($tab_ID == 'mystatement') {
      $action_html .= '<a href="view_esemi_details_new.php?id=' . $early_sal_req . '"> <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button> </a>';
    }
    $approver_values = explode(',', $employeeid);
    if ($tab_ID == 'pending' && $pageName == 'pend_earlysalary') {
      if (!in_array($sessionid, $approver_values)) {
        continue;
      }
    }

    if ($tab_ID == 'mystatement') {
      $all_prj_arr[] = [
        "slno" => $i,
        "emp_name" => $emp_name,
        "req_id" => $req_id,
        "esa_id" => $esa_id,
        "esa_date" => $esa_date,
        "organization_name" => $organization_name,
        "department" => $department,
        "location" => $location,
        "adv_taken" => $approve_amount,
        "adv_collection" => $advance_collected,
        "adv_due" => $advance_due,
        "action_html_all" => $action_html
      ];
    } else {
      $all_prj_arr[] = [
        "slno" => $i,
        "emp_name" => $emp_name,
        "early_sal_req" => $early_sal_req,
        "doj" => $doj,
        "organization_name" => $organization_name,
        "project_name" => $project_name,
        "subproject_name" => $subproject_name,
        "department" => $department,
        "location" => $location,
        "salary" => $salary,
        "req_amount" => $req_amount,
        "approve_amount" => $approve_amount,
        "created_on" => $created_on,
        "status" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
        "apprv_status" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
        "action_html_all" => $action_html
      ];
    }
    $i++;
  }


  $ke = $sl = 0;
  $end = $limit * $page;
  foreach ($all_prj_arr as $key => $value) {
    $sl++;
    if ($ke >= $start && $ke < $end) {
      if ($tab_ID == 'mystatement') {
        $output .= '<tr class="text-center">
                        <td>' . $sl . '</td>
                        <td>' . $value['req_id'] . '</td>
                        <td>' . $value['esa_id'] . '</td>
                        <td>' . $value['esa_date'] . '</td>
                        <td>' . $value['emp_name'] . '</td>
                        <td>' . $value['organization_name'] . '</td>
                        <td>' . $value['department'] . '</td>
                        <td>' . $value['location'] . '</td>
                        <td>' . $value['adv_taken'] . '</td>
                        <td>' . $value['adv_collection'] . '</td>
                        <td>' . $value['adv_due'] . '</td>                 
                        <td class="side">' . $value['action_html_all'] . '</td>
                      </tr>';
      } else {
        $output .= '<tr class="text-center">
                        <td>' . $sl . '</td>
                        <td>' . $value['emp_name'] . '</td>
                        <td>' . $value['early_sal_req'] . '</td>
                        <td>' . $value['doj'] . '</td>
                        <td>' . $value['organization_name'] . '</td>
                        <td>' . $value['project_name'] . '</td>
                        <td>' . $value['subproject_name'] . '</td>
                        <td>' . $value['department'] . '</td>
                        <td>' . $value['location'] . '</td>
                        <td>' . $value['salary'] . '</td>
                        <td>' . $value['req_amount'] . '</td>
                        <td>' . $value['approve_amount'] . '</td>
                        <td>' . $value['created_on'] . '</td>
                        <td>' . $value['status'] . '</td>                      
                        <td >' . $value['apprv_status'] . '</td>                  
                        <td class="side">' . $value['action_html_all'] . '</td>
                      </tr>';
      }
    }
    $ke++;
  }
} else {
  $output .= '<tr>
            <td colspan="15" class="text-center text-danger">
                No record found
            </td>
        </tr>';
    
        $response["tbl"] = $output;
        $response["pgHtml"] = "";
        echo json_encode($response);
        exit;
}


// changes end here

$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $sl . " entries";

$output1 .= '
      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
      <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
          <div class="pagination-container">
              <nav>
                  <ul class="pagination">';

$total_links = ceil($sl / $limit);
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