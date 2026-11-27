<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');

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
$cust_type = $_POST['cust_type'];
$pcount = $_POST['pcount'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['cust_type'] = $cust_type;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
if ($pageName == "setposition") {
    $url = "master_module_approval\set_position.php";
    $menuid = getMenuById($con, $url);
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
           $createdon = $fetch->created_on;
           $getcreator = mysqli_query($con, "SELECT fullname FROM mstr_emp  WHERE id = '" . $fetch->created_by . "'");
           $fetch_creator = mysqli_fetch_object($getcreator);
           $employeeid =$fetch->head_name;
           $cremployeeid = $fetch->created_by;
           $createdby = getAllemployeedetails($con,$cremployeeid);
            if ($cust_type == 'bsns_head') {
                $bsns_unit = mysqli_query($con, "SELECT unit_name FROM module_bsns_unit WHERE id ='$fetch->position'");
                $get = mysqli_fetch_object($bsns_unit);
                if ($get !== '') {
                    $busunit = $get->unit_name;
                } else {
                    $busunit = 'Na';
                }
                $bsnsunit_head = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id ='$fetch->head_name'");
                $get = mysqli_fetch_object($bsnsunit_head);
                if ($get !== '') {
                    $bushead = $get->fullname;
                } else {
                    $bushead = getAllemployeedetails($con,$employeeid);
                }
                $bushead = getAllemployeedetails($con,$employeeid);
                $output .= '<tr>';
                $output .= '
				<td class="text-center">' . $i . '</td>';
                $output .=
                    '<td class="text-center">' . (!empty($busunit) ? $busunit : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($bushead) ? $bushead : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($createdby) ? $createdby : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($createdon) ? $createdon : 'Not Available') . '</td>
				<td class="text-center">';
                $output .= '<a href="set_position_edit.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i>Edit</a>';
                $output .= '<a href="set_position_view.php?id='. $fetch->id .'" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
                $output .= '</td></tr>';
                $i++;
            }
            if ($cust_type == 'zonal_head') {
                $zone = mysqli_query($con, "SELECT zone_name FROM module_zone WHERE id ='$fetch->position'");
                $get = mysqli_fetch_object($zone);
                if ($get !== '') {
                    $zonenm = $get->zone_name;
                } else {
                    $zonenm   = 'Na';
                }
                
                $zone_head = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id ='$fetch->head_name'");
                $get = mysqli_fetch_object($zone_head);
                if ($get !== '') {
                    $zonehd = $get->fullname;
                } else {
                    $zonehd = 'Na';
                }
                $zonehd = getAllemployeedetails($con,$employeeid);
                $output .= '<tr>';
                $output .= '
				<td class="text-center">' . $i . '</td>';
                $output .=
                    '<td class="text-center">' . $zonenm . '</td>
				<td class="text-center">' . $zonehd . '</td>
				<td class="text-center">' . (!empty($createdby) ? $createdby : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($createdon) ? $createdon : 'Not Available') . '</td>
				<td class="text-center">';
                $output .= '<a href="set_position_edit.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i>Edit</a>';
                $output .= '<a href="set_position_view.php?id='. $fetch->id .'" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
                $output .= '</td></tr>';
                $i++;
            }
            if ($cust_type == 'dept_head') {
                $dept = mysqli_query($con, "SELECT dept_name FROM `hr_department` WHERE id ='$fetch->position'");
                $get = mysqli_fetch_object($dept);
                if ($get !== '') {
                    $dptnm = $get->dept_name;
                } else {
                    $dptnm = 'Na';
                }
                $dept_head = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id ='$fetch->head_name'");
                $get = mysqli_fetch_object($dept_head);
                if ($get !== '') {
                    $dpthd = $get->fullname;
                } else {
                    $dpthd = 'Na';
                }
                $dpthd = getAllemployeedetails($con,$employeeid);
                $output .= '<tr>';
                $output .= '
				<td class="text-center">' . $i . '</td>';
                $output .=
                    '<td class="text-center">' .$dptnm . '</td>
				<td class="text-center">' .$dpthd . '</td>
				<td class="text-center">' . (!empty($createdby) ? $createdby : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($createdon) ? $createdon : 'Not Available') . '</td>
				<td class="text-center">';
                $output .= '<a href="set_position_edit.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i>Edit</a>';
                $output .= '<a href="set_position_view.php?id='. $fetch->id .'" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
                $output .= '</td></tr>';
                $i++;
            }
            if ($cust_type == 'verti_head') {
                $dept = mysqli_query($con, "SELECT dept_name FROM `hr_department` WHERE id ='$fetch->position'");
                $get = mysqli_fetch_object($dept);
                if ($get !== '') {
                    $vrtdptname = $get->dept_name;
                } else {
                    $vrtdptname = 'Na';
                }
                $verti_head = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id ='$fetch->head_name'");
                $get = mysqli_fetch_object($verti_head);
                if ($get !== '') {
                    $vrthdnm = $get->fullname;
                } else {
                    $vrthdnm = 'Na';
                }
                $vrthdnm = getAllemployeedetails($con,$employeeid);
                $output .= '<tr>';
                $output .= '
				<td class="text-center">' . $i . '</td>';
                $output .=
                    '<td class="text-center">' . $vrtdptname . '</td>
				<td class="text-center">' . $vrthdnm . '</td>
				<td class="text-center">' . (!empty($createdby) ? $createdby : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($createdon) ? $createdon : 'Not Available') . '</td>
				<td class="text-center">';
                $output .= '<a href="set_position_edit.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i>Edit</a>';
                $output .= '<a href="set_position_view.php?id='. $fetch->id .'" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
                $output .= '</td></tr>';
                $i++;
            }
            if ($cust_type == 'prj_mngr') {
                $prj = mysqli_query($con,"SELECT pname FROM prj_project WHERE id ='$fetch->position'");
                $get = mysqli_fetch_object($prj);
                if($get !== ''){ 
                    $prjname = $get->pname;
                 }
                else{ 
                    $prjname = 'Na';
                 }
                $sub_prj = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id ='$fetch->sub_prj'");
                $get = mysqli_fetch_object($sub_prj);
                if($get !== ''){
                     $subprjnm = $get->spname;
                     }
                else{
                     $subprjnm = 'Na'; 
                    }
                $prj_mngr = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id ='$fetch->head_name'");
                $get = mysqli_fetch_object($prj_mngr);
                if($get !== ''){
                     $prjhead = $get->fullname; 
                    }
                else{
                     $prjhead = 'Na';
                     }
                     $prjhead = getAllemployeedetails($con,$employeeid);
                $output .= '<tr>';
                $output .= '
				<td class="text-center">' . $i . '</td>';
                $output .=
                    '<td class="text-center">' . $prjname . '</td>
				<td class="text-center">' . $subprjnm . '</td>
				<td class="text-center">' . $prjhead . '</td>
				<td class="text-center">' . (!empty($createdby) ? $createdby : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($createdon) ? $createdon : 'Not Available') . '</td>
				<td class="text-center">';
                $output .= '<a href="set_position_edit.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i>Edit</a>';
                $output .= '<a href="set_position_view.php?id='. $fetch->id .'" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
                $output .= '</td></tr>';
                $i++;
            }
            if ($cust_type == 'prj_ichrg') {
                $prj = mysqli_query($con,"SELECT pname FROM prj_project WHERE id ='$fetch->position'");
                $get = mysqli_fetch_object($prj);
                if($get !== ''){ 
                    $prjname = $get->pname;
                 }
                else{ 
                    $prjname = 'Na';
                 }
                $sub_prj = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id ='$fetch->sub_prj'");
                $get = mysqli_fetch_object($sub_prj);
                if($get !== ''){
                     $subprjnm = $get->spname;
                     }
                else{
                     $subprjnm = 'Na'; 
                    }
                $prj_inchrg = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id ='$fetch->head_name'");
                $get = mysqli_fetch_object($prj_inchrg);
                if($get !== ''){
                     $prjinchrg = $get->fullname; 
                    }
                else{
                     $prjinchrg = 'Na';
                     }
                $prjinchrg = getAllemployeedetails($con,$employeeid);
                $output .= '<tr>';
                $output .= '
				<td class="text-center">' . $i . '</td>';
                $output .=
                    '<td class="text-center">' . $prjname . '</td>
				<td class="text-center">' . $subprjnm . '</td>
				<td class="text-center">' . $prjinchrg . '</td>
				<td class="text-center">' . (!empty($createdby) ? $createdby : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($createdon) ? $createdon : 'Not Available') . '</td>
				<td class="text-center">';
                $output .= '<a href="set_position_edit.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i>Edit</a>';
                $output .= '<a href="set_position_view.php?id='. $fetch->id .'" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
                $output .= '</td></tr>';
                $i++;
            }
            if ($cust_type == 'reprt_auth') {
                $dept = mysqli_query($con,"SELECT dept_name FROM `hr_department` WHERE id ='$fetch->auth_dept'");
                                    $get = mysqli_fetch_object($dept);
                                    if($get !== ''){
                                         $authdept = $get->dept_name; }
                                    else{
                                         $authdept = 'Na'; }
                $output .= '<tr>';
                $output .= '
				<td class="text-center">' . $i . '</td>';
                $output .=
                    '<td class="text-center">' . (!empty($authdept) ? $authdept : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($createdby) ? $createdby : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($createdon) ? $createdon : 'Not Available') . '</td>
				<td class="text-center">';
                $output .= '<a href="set_authority_edit.php?auth_dept=' . $fetch->auth_dept . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i>Edit</a>';
                $output .= '<a href="set_authority_view.php?auth_dept='. $fetch->auth_dept .'" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
                $output .= '</td></tr>';
                $i++;
            }
            if ($cust_type == 'seg_mngr') {
                $prj = mysqli_query($con,"SELECT segment_name FROM module_segment WHERE id ='$fetch->position'");
                $get = mysqli_fetch_object($prj);
                $prj_inchrg = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id ='$fetch->head_name'");
                $geth = mysqli_fetch_object($prj_inchrg);
                if ($geth !== '') {
                    $segmentnm = $get->segment_name;
                } else {
                    $segmentnm   = 'Na';
                }
                
                if($geth !== ''){
                     $seg_head = $geth->fullname; 
                    }
                else{
                     $seg_head = 'Na';
                     }
                $seg_head = getAllemployeedetails($con,$employeeid);
                $output .= '<tr>';
                $output .= '
				<td class="text-center">' . $i . '</td>';
                $output .=
                    '
				<td class="text-center">' . $segmentnm . '</td>
				<td class="text-center">' . $seg_head . '</td>
				<td class="text-center">' . (!empty($createdby) ? $createdby : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($createdon) ? $createdon : 'Not Available') . '</td>
				<td class="text-center">';
                $output .= '<a href="set_position_edit.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i>Edit</a>';
                $output .= '<a href="set_position_view.php?id='. $fetch->id .'" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
                $output .= '</td></tr>';
                $i++;
            }
            if ($cust_type == 'fact_mngr') {
                $prj = mysqli_query($con,"SELECT id,factory_name FROM crmwtp_factory WHERE id ='$fetch->position'");
                $get = mysqli_fetch_object($prj);
                $prj_inchrg = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id ='$fetch->head_name'");
                $geth = mysqli_fetch_object($prj_inchrg);
                if ($geth !== '') {
                    $factnm = $get->factory_name;
                } else {
                    $factnm   = 'Na';
                }
                if($geth !== ''){
                     $fact_head = $geth->fullname; 
                    }
                else{
                     $fact_head = 'Na';
                     }
                     $fact_head = getAllemployeedetails($con,$employeeid);
                $output .= '<tr>';
                $output .= '
				<td class="text-center">' . $i . '</td>';
                $output .=
                    '
				<td class="text-center">' . $factnm . '</td>
				<td class="text-center">' . $fact_head . '</td>
				<td class="text-center">' . (!empty($createdby) ? $createdby : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($createdon) ? $createdon : 'Not Available') . '</td>
				<td class="text-center">';
                $output .= '<a href="set_position_edit.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i>Edit</a>';
                $output .= '<a href="set_position_view.php?id='. $fetch->id .'" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
                $output .= '</td></tr>';
                $i++;
            }
            if ($cust_type == 'loc_mngr') {
                $prj = mysqli_query($con,"SELECT id,lname FROM hr_location WHERE id ='$fetch->position'");
                $get = mysqli_fetch_object($prj);
                $prj_inchrg = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id ='$fetch->head_name'");
                $geth = mysqli_fetch_object($prj_inchrg);
                if ($geth !== '') {
                    $locnm = $get->lname;
                } else {
                    $locnm   = 'Na';
                }
                if($geth !== ''){
                     $loc_head = $geth->fullname; 
                    }
                else{
                     $loc_head = 'Na';
                     }
                     $loc_head = getAllemployeedetails($con,$employeeid);
                $output .= '<tr>';
                $output .= '
				<td class="text-center">' . $i . '</td>';
                $output .=
                    '
				<td class="text-center">' . $locnm . '</td>
				<td class="text-center">' . $loc_head . '</td>
				<td class="text-center">' . (!empty($createdby) ? $createdby : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($createdon) ? $createdon : 'Not Available') . '</td>
				<td class="text-center">';
                $output .= '<a href="set_position_edit.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i>Edit</a>';
                $output .= '<a href="set_position_view.php?id='. $fetch->id .'" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
                $output .= '</td></tr>';
                $i++;
            }
            if ($cust_type == 'om_mngr') {
                $main_menu_id = mysqli_query($con,"SELECT id,menu_nme FROM master_menu WHERE id ='$fetch->main_menu_id'");
                $get_main_menu_id = mysqli_fetch_object($main_menu_id);
                $main_menu_name = $get_main_menu_id->menu_nme;
                
                $parent_menu_id = mysqli_query($con,"SELECT id,menu_nme FROM master_menu WHERE id ='$fetch->parent_menu_id'");
                $get_parent_menu_id = mysqli_fetch_object($parent_menu_id);
                $Parent_menu_name = $get_parent_menu_id->menu_nme;
                
                $menunm = mysqli_query($con,"SELECT id,menu_nme FROM master_menu WHERE id ='$fetch->menu_id'");
                $get = mysqli_fetch_object($menunm);
                $menu_name = $get->menu_nme;

                $org_nm =  mysqli_query($con,"SELECT id,organisation FROM prj_organisation WHERE id ='$fetch->position'");
                $get_org = mysqli_fetch_object($org_nm);
                $orgname = $get_org->organisation;
                
                $org_inchrg = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id ='$fetch->head_name'");
                $geth = mysqli_fetch_object($org_inchrg);
                $org_mngr = getAllemployeedetails($con,$employeeid);

                $output .= '<tr>';
                $output .= '
				<td class="text-center">' . $i . '</td>';
                $output .=
                    '
                <td class="text-center">' . (!empty($main_menu_name) ? $main_menu_name : 'Not Available') . '</td>
                <td class="text-center">' . (!empty($Parent_menu_name) ? $Parent_menu_name : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($menu_name) ? $menu_name : 'Not Available') . '</td>
                <td class="text-center">' . (!empty($orgname) ? $orgname : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($org_mngr) ? $org_mngr : 'Not Available') . '</td>
                <td class="text-center">' . (!empty($createdby) ? $createdby : 'Not Available') . '</td>
				<td class="text-center">' . (!empty($createdon) ? $createdon : 'Not Available') . '</td>
                
				<td class="text-center">';
                $output .= '<a href="set_position_edit.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-3"><i class="fa-solid fa-pen-to-square"></i>Edit</a>';
                $output .= '<a href="set_position_view.php?id='. $fetch->id .'" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';
                $output .= '</td></tr>';
                $i++;
            }
        }
        if ($i == 1 || $i == 0) {
            $output .= '<tr>';
            $output .= '<td class="text-center" colspan="11"><b style="color:red;">No Record Found</b></td>';
            $output .= '</tr>';
        }
    } else {
        $output .= '<tr>';
        $output .= '<td class="text-center" colspan="11"><b style="color:red;">No Record Found</b></td>';
        $output .= '</tr>';
    }
}

//Pagination 
$end = $limit * $page;

if ($cust_type == 'pending') {

    $end = $limit * $page;
    $string = "Showing " . $start . " to " . $end . " of " . $pcount . " entries";
    $total_data = $pcount;
} else {
    $end = $limit * $page;
    $string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";
}
$output1 .= '
	<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
	<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
		<div class="pagination-container">
			<nav>
				<ul class="pagination">';
$total_links = ceil($total_data / $limit);
$previous_link = '';
$next_link = '';
$page_link = '';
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
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
