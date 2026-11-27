<?php
require_once('../../config.php');

$filename = 'Manage_positionall.csv';
$file = fopen($filename, 'w');

$cust_type = $_GET['cust_type'];

if (!isset($_GET['cust_type'])) {
$column_headers = array("Sl.No.", "Business Unit", "Business Head");
}
if (isset($_GET['cust_type'])) {
if ($_GET['cust_type'] == 'bsns_head') {
$column_headers = array("Sl.No.", "Business Unit", "Business Head");
}else if ($_GET['cust_type'] == 'zonal_head') {
$column_headers = array("Sl.No.", "Zone", "Zonal Head");
} else if ($_GET['cust_type'] == 'dept_head') {
$column_headers = array("Sl.No.", "Department", "Department Head");
} else if ($_GET['cust_type'] == 'verti_head') {
$column_headers = array("Sl.No.", "Department", "Vertical Head");
} else if ($_GET['cust_type'] == 'prj_mngr') {
$column_headers = array("Sl.No.", "Project", "Sub-Project", "Project Manager");
} else if ($_GET['cust_type'] == 'prj_ichrg') {
    $column_headers = array("Sl.No.", "Project", "Sub-Project", "Project Incharge");
} else if ($_GET['cust_type'] == 'reprt_auth') {
$column_headers = array("Sl.No.", "Department");
}else if ($_GET['cust_type'] == 'seg_mngr') {
    $column_headers = array("Sl.No.", "Project", "Sub-Project", "segment manger");
}else if ($_GET['cust_type'] == 'fact_mngr') {
    $column_headers = array("Sl.No.", "Project", "Sub-Project", "factory manger");
}
}
fputcsv($file, $column_headers);
$tabid = $_GET['id'];
$sesid = $_GET['sessid'];

if (isset($_GET['sessid'])) {
    $sesid = $_GET['sessid'];
} 

$date1 = $_GET['date1'];
$date2 = $_GET['date2'];
$unit_name = $_GET['unit_name'];
$zone_name =  $_GET['zone_name'];
$dept_name = $_GET['dept_name'];
$pname =  $_GET['pname'];
$spname =  $_GET['spname'];
$empnm =  $_GET['empnm'];

if ($date1 != '' && $date2 != '') {
    $date1 = date("Y-m-d", strtotime($_GET['date1']));
    $date2 = date("Y-m-d", strtotime($_GET['date2']));
    $dates .= "  AND CAST(created_on AS date) BETWEEN '$date1' AND '$date2' ";
} else if ($date1 != '' && $date2 == '') {
    $date1 = date("Y-m-d", strtotime($_GET['date1']));
    $dates .= "  AND DATE(`created_on`) = '$date1' ";
} else if ($date2 != '' && $date1 == '') {
    $date2 = date("Y-m-d", strtotime($_GET['date2']));
    $dates .= "  AND DATE(`created_on`) = '$date2' ";
} else {
    $dates = "";
}
if (isset($_GET['cust_type']) && $_GET['cust_type'] == 'bsns_head') {
    $search .= " AND `position` LIKE '%$unit_name%'  AND head_name LIKE '%$empnm%'";
$result = mysqli_query($con, "SELECT * FROM `module_set_position` WHERE abbreviation = 'BH' AND status = '1' $search $dates"); 
}else if ($_GET['cust_type'] == 'zonal_head') {
    $search .= " AND `position` LIKE '%$zone_name%'  AND head_name LIKE '%$empnm%'";
   $result = mysqli_query($con, "SELECT * FROM `module_set_position` WHERE abbreviation = 'ZH' AND status = '1' $dates $search");
} else if ($_GET['cust_type'] == 'dept_head') {
    $search .= " AND `position` LIKE '%$dept_name%'  AND head_name LIKE '%$empnm%'";
   $result = mysqli_query($con,  "SELECT * FROM `module_set_position` WHERE abbreviation = 'DH' AND status = '1' $dates $search");
} else if ($_GET['cust_type'] == 'verti_head') {
    $search .= " AND `position` LIKE '%$dept_name%'  AND head_name LIKE '%$empnm%'";
   $result = mysqli_query($con, "SELECT * FROM `module_set_position` WHERE abbreviation = 'VH' AND status = '1' $dates $search"); 
} else if ($_GET['cust_type'] == 'prj_mngr') {
    $search .= " AND `position` LIKE '%$pname%'  AND sub_prj LIKE '%$sub_prj%' AND head_name LIKE '%$empnm%'";
   $result = mysqli_query($con, "SELECT * FROM `module_set_position` WHERE abbreviation = 'PM'  AND status = '1' $dates $search");
} else if ($_GET['cust_type'] == 'prj_ichrg') {
    $search .= " AND `position` LIKE '%$pname%'  AND sub_prj LIKE '%$sub_prj%' AND head_name LIKE '%$empnm%'";
   $result = mysqli_query($con, "SELECT * FROM `module_set_position` WHERE abbreviation = 'PI'  AND status = '1' $dates $search"); 
} else if ($_GET['cust_type'] == 'reprt_auth') {
    $search .= " AND `position` LIKE '%$dept_name%'  AND head_name LIKE '%$empnm%'";
   $result = mysqli_query($con, "SELECT * FROM `module_set_reporting_auth` WHERE abbreviation = 'RA' AND status = '1' $dates $search"); 
}else if ($_GET['cust_type'] == 'seg_mngr') {
    $search .= " AND `position` LIKE '%$zone_name%'  AND head_name LIKE '%$empnm%'";
   $result = mysqli_query($con, "SELECT * FROM `module_set_position` WHERE abbreviation = 'SM' AND status = '1' $dates $search"); 
}else if ($_GET['cust_type'] == 'fact_mngr') {
    $search .= " AND `position` LIKE '%$zone_name%'  AND head_name LIKE '%$empnm%'";
   $result = mysqli_query($con, "SELECT * FROM `module_set_position` WHERE abbreviation = 'FM' AND status = '1' $dates $search"); 
}

// CONDITION

$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found 
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {
   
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
            $bushead = 'Na';
        }
        $data = array($i, $busunit, $bushead);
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
        $data = array($i, $zonenm, $zonehd);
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
        $data = array($i, $dptnm, $dpthd);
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
        $data = array($i, $vrtdptname, $vrthdnm);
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
        $data = array($i, $prjname, $subprjnm,$prjhead);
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
        $data = array($i, $prjname, $subprjnm,$prjinchrg);
    }
    if ($cust_type == 'reprt_auth') {
        $dept = mysqli_query($con,"SELECT dept_name FROM `hr_department` WHERE id ='$fetch->auth_dept'");
                            $get = mysqli_fetch_object($dept);
                            if($get !== ''){
                                 $authdept = $get->dept_name; }
                            else{
                                 $authdept = 'Na'; }
        $data = array($i, $authdept);
    }
    if ($cust_type == 'seg_mngr') {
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
        $data = array($i, $prjname, $subprjnm,$prjinchrg);
    }
    if ($cust_type == 'fact_mngr') {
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
        $data = array($i, $prjname, $subprjnm,$prjinchrg);
    }
    
    fputcsv($file, $data);
    $i++;
}

fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);

// deleting file
unlink($filename);
exit();




