<?php
require_once('../config.php');

$filename = 'Inputter Matrix.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Module", "Sub-Module", "Form Menu", "Label", "Category", "Name", "Employee Name");
fputcsv($file, $column_headers);

// CONDITION
if (isset($_GET['date1']) && isset($_GET['date2']) && $_GET['date1'] != "" && $_GET['date2'] != "") { //c1
    $date1 = $_GET['date1'];
    $date2 = $_GET['date2'];
    $dateS = "CAST(created_on AS date) BETWEEN '$date1' AND '$date2'";
} else {
    $dateS = '1=1';
}

if (isset($_GET['mod']) && $_GET['mod'] != "") { //c5
    $mod = $_GET['mod'];
    $modS = "main_menu_id = '$mod'";
} else {
    $modS = '1=1';
}

if (isset($_GET['submod']) && $_GET['submod'] != "") { //c5
    $submod = $_GET['submod'];
    $submodS = "parent_menu_id = '$submod'";
} else {
    $submodS = '1=1';
}
if (isset($_GET['sbmenu']) && $_GET['sbmenu'] != "") { //c5
    $sbmenu = $_GET['sbmenu'];
    $sbmenuS = "menu_id = '$sbmenu'";
} else {
    $sbmenuS = '1=1';
}

if (isset($_GET['assn_by']) && $_GET['assn_by'] != "") { //c5
    $assn_by = $_GET['assn_by'];
    $assn_byS = "created_by = '$assn_by'";
} else {
    $assn_byS = '1=1';
}

//query
$sql = "SELECT x.*,y.* FROM module_inputter_matrix x INNER JOIN module_inputter_matrix_details y ON x.id = y.parent_id WHERE $dateS AND $modS AND $submodS AND $sbmenuS AND $assn_byS  ORDER BY x.`id` DESC ";

$query = mysqli_query($con, $sql);
$i = 1;
$result = mysqli_num_rows($query);
if ($result == 0) { // Set For Record Not Found
    $Error_message = "NO RECORDS FOUND.";
}

while ($fetch = mysqli_fetch_object($query)) {
    $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->main_menu_id'");
    $ftchmod = mysqli_fetch_object($getmod);
    $a = $ftchmod->menu_nme;

    $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->parent_menu_id'");
    $ftchsubmod = mysqli_fetch_object($getsubsubmod);
    $b = $ftchsubmod->menu_nme;

    $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->menu_id'");
    $ftchsubmod = mysqli_fetch_object($getsubsubmod);
    $c = $ftchsubmod->menu_nme;

    $getlabelquery = "SELECT * FROM module_inputter_matrix_details WHERE id =' $fetch->id '";
    $getlabel = mysqli_query($con, $getlabelquery);
    $getlabeldtls = mysqli_fetch_object($getlabel);
    if ($getlabeldtls) {
        $g = $getlabeldtls->label;
    } else {
        $g = "Not Available";
    }

    $getinpt = mysqli_query($con, $getlabelquery);
    while ($fetch = mysqli_fetch_array($getinpt)) {
        if ($fetch['category'] == 'Department') {
            $h = $fetch['category'];
        } else {
            $h = $fetch['category'];
        }

        if ($fetch['category'] == 'Department') {

            $getdeptqry = "SELECT * FROM hr_department WHERE id = '" . $fetch['category_type'] . "'";
            $getdept = mysqli_query($con, $getdeptqry);
            $departmentdtls = mysqli_fetch_array($getdept);
            $j = $departmentdtls['dept_name'];
        } elseif ($fetch['category'] == 'Employee') {

            if ($fetch['category_type'] == 1) {
                $j = 'Site Employee';
            } else {
                $j = 'Office Employee';
            }
        }

        $empquey = "SELECT * FROM `module_inputter_employee_details` where parent_id = '" . $fetch['id'] . "'";
        $empqueyde = mysqli_query($con, $empquey);
        while ($fetch_emp = mysqli_fetch_array($empqueyde)) {
            $empdetail = "SELECT * FROM `mstr_emp` where id = '" . $fetch_emp['emp_id'] . "'";
            $empdetailrr = mysqli_query($con, $empdetail);
            $empdetailrrdd = mysqli_fetch_object($empdetailrr);
            $fetchemp = $empdetailrrdd->fullname;
            $k = $empdetailrrdd->fullname ;
        }
    }

    $data = array($i, $a, $b, $c, $g, $h, $j, $k);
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
//}
?>