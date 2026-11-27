<?php
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
?>
<?php
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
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
$pageName = $_POST['pageName'];
$tab = $_POST['tab_ID'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;

// $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';

$statement = mysqli_query($con, $query);
//$statement->execute();
$total_data = mysqli_num_rows($statement);

// $statement = mysqli_query($con, $filter_query);
//$statement->execute();

// $total_filter_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";

if ($total_data > 0) {
    $i = $start + 1;
    $sl = 0;
    while ($fetch = mysqli_fetch_object($statement)) {
        $url = "purchase/panel/vendor_assessment/pending_vendor_assessments.php";
        $menuid = getMenuById($con, $url);
        $stat = $fetch->approval_status;
        $stage_no = $fetch->approval_stage;
        $table = "pur_vendor_assessments_history";
        $fieldname = "vendor_main_id";
        $refid = $fetch->mid;
        $refcolmn = "approve_status";
        $getfield = "stage_remark";
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $approver_array = array();
        $project_id = $subproj_id = $request_amount = '';
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
        $approver_array[] = $employeeid;
        //for status...
        if ($stat == '0') {
            $status = 'Raised';
        } else {
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
        }
        //for stage...
        if ($stat == '0' || $stat == '2') {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, 'action_by');
        }
        //for data fetching...
        $company_name = $fetch->company_name;
        $company_type = $fetch->company_type;
        $incorporation_date = date('d-m-Y', strtotime($fetch->incorporation_date));
        $contact_person = $fetch->contact_person;
        $contact_number = $fetch->contact_number;
        $email = $fetch->email;
        $website = $fetch->website;
        $contact_person_deg = $fetch->contact_person_deg;
        $adhar_number = $fetch->adhar_number;
        $contact_pan = $fetch->contact_pan;
        $company_address = $fetch->company_address;
        $registration_number = $fetch->registration_number;
        $tax_id = $fetch->tax_id;
        $certifications = $fetch->certifications;
        $industry_membership = $fetch->industry_membership;
        $emp_name = $fetch->fullname;
        $created_on = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
        //for status color...
        $st_style = '';

        switch ($stat) {
            case '0':
                $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                break;
            case '6':
                $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                break;
            case '3':
                $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                break;
            case '1':
                $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                break;
            default:
                $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
        }
        //for stage color...

        $stg_cl = '';
        switch ($stat) {
            case '0':
                $stg_cl .= 'color:#cf8e09';
                break;
            case '6':
                $stg_cl .= 'color:#ed063ed6';
                break;
            case '3':
                $stg_cl .= 'color:#a74402';
                break;
            case '1':
                $stg_cl .= 'color:#419f0f';
                break;
            default:
                $stg_cl .= 'color:#696cff';
                break;
        }

        if ($tab == "pending_tab") {
            $approver_values = explode(',', $approver_array[0]);
            //print_r($approver_values);
            if (in_array($sessionid, $approver_values)) {
                $all_prj_arr[] = array(
                    "slno" => $i,
                    "company_name" => $company_name,
                    "company_type" => $company_type,
                    "incorporation_date" => $incorporation_date,
                    "contact_person" => $contact_person,
                    "contact_number" => $contact_number,
                    "email" => $email,
                    "website" => $website,
                    "contact_person_deg" => $contact_person_deg,
                    "adhar_number" => $adhar_number,
                    "contact_pan" => $contact_pan,
                    "company_address" => $company_address,
                    "registration_number" => $registration_number,
                    "tax_id" => $tax_id,
                    "certifications" => $certifications,
                    "industry_membership" => $industry_membership,
                    "emp_name" => $emp_name,
                    "created_on" => $created_on,
                    "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                    "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                    "action_html_all" => '<a href="view_vendor_assignment.php?id=' . $fetch->mid . '" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>'
                );
                $i++;
            }
        } else {
            $all_prj_arr[] = array(
                "slno" => $i,
                "company_name" => $company_name,
                "company_type" => $company_type,
                "incorporation_date" => $incorporation_date,
                "contact_person" => $contact_person,
                "contact_number" => $contact_number,
                "email" => $email,
                "website" => $website,
                "contact_person_deg" => $contact_person_deg,
                "adhar_number" => $adhar_number,
                "contact_pan" => $contact_pan,
                "company_address" => $company_address,
                "registration_number" => $registration_number,
                "tax_id" => $tax_id,
                "certifications" => $certifications,
                "industry_membership" => $industry_membership,
                "emp_name" => $emp_name,
                "created_on" => $created_on,
                "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                "action_html_all" => (($stat == '0' || $stat == '3') && $empid == $sessionid) ?
                    '<a href="view_vendor_assignment.php?id=' . $fetch->mid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                      <a href="vendor_assessment_form.php?id=' . $fetch->mid . '&action=edit" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-pen-to-square"></i> <b>EDIT</b></a>' :
                    '' .
                    '<a href="view_vendor_assignment.php?id=' . $fetch->mid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>',
            );
            $i++;
        }
    }
}

$ke = $sl = 0;
$end = $limit * $page;
if ($total_data > 0) {
    foreach ($all_prj_arr as $key => $value) {
        $sl++;
        if ($ke >= $start && $ke < $end) {
            $output .= '<tr align="center">
                        <td>' . $sl . '</td>
                        <td><i><b>' . $value['company_name'] . '</b></i></td>
                        <td>' . $value['company_type'] . '</td>
                        <td>' . $value['incorporation_date'] . '</td>
                        <td>' . $value['contact_person'] . '</td>
                        <td>' . $value['contact_number'] . '</td>
                        <td>' . $value['email'] . '</td>
                        <td>' . $value['website'] . '</td>
                        <td>' . $value['contact_person_deg'] . '</td>
                        <td>' . $value['adhar_number'] . '</td>
                        <td>' . $value['contact_pan'] . '</td>
                        <td>' . $value['company_address'] . '</td>
                        <td>' . $value['registration_number'] . '</td>
                        <td>' . $value['tax_id'] . '</td>
                        <td>' . $value['certifications'] . '</td>
                        <td>' . $value['industry_membership'] . '</td>
                        <td>' . $value['emp_name'] . '</td>
                        <td>' . $value['created_on'] . '</td><td>';

            if ($stat == '0') {
                $output .= '<span style="color:#cf8e09"><b>' . $value['data_all'] . '</b></span>';
            } elseif ($stat == '6') {
                $output .= '<span style="color:#ed063ed6"><b>' . $value['data_all'] . '</b></span>';
            } elseif ($stat == '3') {
                $output .= '<span style="color:#a74402"><b>' . $value['data_all'] . '</b></span>';
            } elseif ($stat == '1') {
                $output .= '<span style="color:#419f0f"><b>' . $value['data_all'] . '</b></span>';
            } else {
                $output .= '<span style="color:#696cff"><b>' . $value['data_all'] . '</b></span>';
            }
            $output .= '</td><td class="text-center">' . $value['status_all'] . '</td>
                        <td class="side oprtn">' . $value['action_html_all'] . '</td>
                    </tr>';
        }
        $ke++;
    }
    if ($sl == 0) {
        $output .= "<tr><td colspan='15' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";
    }
} else {
    $output .= "<tr><td colspan='15' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";
}



//changes end here

$string = "Showing " . $start . " to " . $end . " of " . $sl . " entries";


$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($sl / $limit);
$previous_link = '';
$next_link = '';
$page_link = '';

//echo $total_links;

if ($total_links > 4) {
    if ($page < 5) {
        for ($count = 1; $count <= 5; $count++) {
            $page_array[] = $count;
        }
        $page_array[] = '...';
        $page_array[] = $total_links;
    } else {
        $end_limit = $total_links - 5;
        if ($page > $end_limit) {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $end_limit; $count <= $total_links; $count++) {
                $page_array[] = $count;
            }
        } else {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $page - 1; $count <= $page + 1; $count++) {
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
            $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
        } else {
            $previous_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Previous</a>
      </li>
      ';
        }
        $next_id = $page_array[$count] + 1;
        if ($next_id >= $total_links) {
            $next_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Next</a>
      </li>
        ';
        } else {
            $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
        }
    } else {
        if ($page_array[$count] == '...') {
            $page_link .= '
      <li class="page-item disabled">
          <a class="page-link" href="#">...</a>
      </li>
      ';
        } else {
            $page_link .= '
      <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>
      ';
        }
    }
}

$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '</ul>
        </nav>
    </div>
</div>';

$response["tbl"] = $output;

//If any page you don't want to show pagination
if ($pageName == "PTI Apprv") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>



