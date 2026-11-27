<?php
//error_reporting(0);
require_once('../auth.php');
require_once('../config.php');
// require_once('dbFun.php');
// $db = new Dbfun($con);
// $empid = $_SESSION['ERP_SESS_ID'];
//echo"<pre>";print_r($_POST);echo"</pre>";exit();
function shownamefromidAlt($con, $fieldname, $table, $where)
{
    $qry = " SELECT $fieldname FROM $table WHERE $where ";
    $result = $con->query($qry);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $fieldname = $row[$fieldname];
        }
        return $fieldname;
    }
}
function  getRecordsfromDatabase($con, $fields, $table, $where = '', $orderby = '', $limit = '')
{
    if ($where != '') $where = " WHERE $where";
    if ($orderby != '') $orderby = " ORDER BY $orderby";
    if ($limit != '') $limit = " LIMIT $limit";
    $recordSet = $con->query("SELECT $fields FROM $table" . $where . $orderby . $limit);
    if (!$recordSet) return "Record Set Error";
    else return $recordSet;
}
function getCatName($tar_cat)
{
    if ($tar_cat == 1) $name = "Physical";
    else if ($tar_cat == 2) $name = "Financial";
    else if ($tar_cat == 3) $name = "Timeline";
    else if ($tar_cat == 4) $name = "All";
    return $name;
}


if (isset($_POST['action'])) {
    if ($_POST['action'] == "targetlist") {
        $tcat = $_POST["tcat"];
        $fromdt = $_POST['fdate'];
        $todt = $_POST['tdate'];
        $fdt = $fromdt . " 00:00:00";
        $tdt = $todt . " 23:59:59";
        $tar = $_POST["tar"];
        $emp = $_POST["emp"];
        $dept = $_POST['dept'];
        $wgt_ach_end = $_POST['wgt_ach'];
        $status = $_POST['status'];
        $showaddach = $_POST['showaddach'];
        $sessionid = $_SESSION['ERP_SESS_ID'];

        if ($wgt_ach_end != '') {
            $wgt_ach_st = $wgt_ach_end - 20;
            $wtstmt = "AND (e.phy_wt_ach_cent+e.fin_wt_ach_cent+e.tat_wt_ach_cent)>$wgt_ach_st AND (e.phy_wt_ach_cent+e.fin_wt_ach_cent+e.tat_wt_ach_cent)<=$wgt_ach_end";
        } else $wtstmt = "";

        if ($tcat != '') {
            $catstmt = "AND a.tar_cat='$tcat'";
        } else $catstmt = '';

        if ($tar != '') {
            $tarstmt = " AND a.tar_no='$tar'";
        } else $tarstmt = '';

        if ($status != '') {
            $stat = "AND a.status='$status'";
        } else $stat = "";

        if ($emp != '') {
            $empstmt = " AND b.id ='$emp'";
        } else $empstmt = '';

        if ($dept != '') {
            $deptstmt = " AND c.id ='$dept'";
        } else $deptstmt = '';

        if ($fromdt != '' && $todt != '') {
            $dtstmt = "AND a.created BETWEEN '$fdt' AND '$tdt'";
        } else $dtstmt = '';

        if ($tcat == 4) $colspn = 20;
        else $colspn = 12;

        $sql = mysqli_query($con, "SELECT b.id FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=5 AND b.status='1'");
        if (mysqli_num_rows($sql) > 0) {
            while ($ress = mysqli_fetch_assoc($sql)) {
                $mgmtemp[] = $ress['id'];
            }
            //$mgmtemp[]=484;
            $mgmtemp[] = 1;
            $mgmtemp[] = 74;
        }
        //echo"<br>sessionid=".$sessionid;
        $sql99 = mysqli_query($con, "SELECT DISTINCT a.reporting_person FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) WHERE a.reporting_person!=0 AND b.status='1' AND b.id IN(SELECT emp_id FROM target)");
        if (mysqli_num_rows($sql99)) {
            // echo "<script>alert('i am n remp of target utility');</script>";
            while ($ress = mysqli_fetch_assoc($sql99)) {
                $repemp[] = $ress['reporting_person'];
            }
        }
        if (in_array($sessionid, $repemp)) {
            if ($emp != '') {
                // echo "<script>alert('i am in remp condition loop');</script>";
                $empstmt = "AND (a.emp_id=$emp )";
            } else $empstmt = '';
        }
        if (in_array($sessionid, $mgmtemp)) {
            $sql = "SELECT a.id,a.tar_no,a.status,a.tar_cat,a.supervisor,a.created as tr_created,d.created as ach_created,e.phy_wt_ach_cent,e.fin_wt_ach_cent,e.tat_wt_ach_cent,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id LEFT JOIN target_achieved d on d.tar_id=a.id LEFT JOIN target_apprv_totals e ON e.tar_id=a.id where a.tar_no IS NOT NULL $catstmt $tarstmt $empstmt $deptstmt $wtstmt $dtstmt $stat GROUP BY a.tar_no DESC";
        } else if (in_array($sessionid, $repemp)) {
            // echo "<script>alert('dkj')</script>";
            $sql = "SELECT a.id,a.tar_no,a.tar_cat,a.status,a.supervisor,a.created as tr_created,d.created as ach_created,e.phy_wt_ach_cent,e.fin_wt_ach_cent,e.tat_wt_ach_cent,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id LEFT JOIN target_achieved d on d.tar_id=a.id LEFT JOIN target_apprv_totals e ON e.tar_id=a.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where (a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND  a.tar_no IS NOT NULL $catstmt $tarstmt  $empstmt $deptstmt $wtstmt $dtstmt $stat GROUP BY a.tar_no DESC";
            //    exit();
        } else {

            $sql = "SELECT a.id,a.tar_no,a.tar_cat,a.status,a.supervisor,a.created as tr_created,d.created as ach_created,e.phy_wt_ach_cent,e.fin_wt_ach_cent,e.tat_wt_ach_cent,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id LEFT JOIN target_achieved d on d.tar_id=a.id LEFT JOIN target_apprv_totals e ON e.tar_id=a.id where a.emp_id=$sessionid AND a.tar_no IS NOT NULL $catstmt $tarstmt  $empstmt $deptstmt $wtstmt $dtstmt $stat GROUP BY a.tar_no DESC";
        }
        // echo $sql;exit();
        $result = $con->query($sql);


        $lineData1 = array("Target List", "", "", "", "", "", "", "", "", "", "", "");
        // $lineData2 = array("S/N", "Target No", "Category", "Employee", "Supervisor", "Quantity", "Amount", "Timeline", "Wtg Achievement", "Target Created", "Achmt Updated", "Status"); // this is comment for the haer wtg achivment is showing so for feature it may be require
        $lineData2 = array("S/N", "Target No", "Category", "Employee", "Supervisor", "Quantity", "Amount", "Timeline", "Target Created", "Achmt Updated", "Status");
        $filename = "target_list_" . time() . ".csv";
        $file = fopen($filename, "w");
        fputcsv($file, $lineData1);
        fputcsv($file, $lineData2);

        //=========common report==========
        if ($result->num_rows > 0) {
            $sl = 0;
            while ($row = $result->fetch_assoc()) {
                $total_wt_ach_cent = 0;
                $id = $row['id'];
                $is_ach_added = shownamefromidAlt($con, "COUNT(id)", "target_achieved", "tar_id='$id' LIMIT 1");
                $tar_no = $row['tar_no'];
                $tar_cat = $row['tar_cat'];
                $tarcatname = getCatName($tar_cat);
                $fullname = $row['fullname'];
                $supervisor = $row['supervisor'];
                $frequency = $row['frequency'];
                $amnt = $row['amnt'];
                $qnty = $row['qnty'];
                $tat = $row['tat'];
                $status = $row['status'];
                if ($status == 1) {
                    $status = 'Approved';
                } elseif ($status == 2) {
                    $status = 'Cancelled';
                } else {
                    $status = 'Pending';
                };

                $tr_created = $row['tr_created'];
                $tr_created = date('d M Y, h:i a', strtotime($tr_created));
                $ach_created = $row['ach_created'];

                if ($ach_created !== null) {
                    $ach_created = date('d M Y, h:i a', strtotime($ach_created));
                } else {
                    $ach_created = "";
                }
                $phy_wt_ach_cent = $row['phy_wt_ach_cent'];
                $fin_wt_ach_cent = $row['fin_wt_ach_cent'];
                $tat_wt_ach_cent = $row['tat_wt_ach_cent'];
                $total_wt_ach_cent = $phy_wt_ach_cent + $fin_wt_ach_cent + $tat_wt_ach_cent;

                $de_supervisor = json_decode($supervisor);
                $lvl = 0;
                foreach ($de_supervisor as $value) {
                    $lvl++;
                    $suppvsr = "L" . $lvl . ":" . shownamefromidAlt($con, "fullname", "mstr_emp", "id=$value") . " ";
                }
                $sl++;
                // $lineData4 = array($sl, $tar_no, $tarcatname, $fullname, $suppvsr, $qnty, $amnt, $tat, $total_wt_ach_cent, $tr_created, $ach_created, $status); // this line is commented becuase  hear wt_achivnment % is present so .but it may bi require in feature
                $lineData4 = array($sl, $tar_no, $tarcatname, $fullname, $suppvsr, $qnty, $amnt, $tat, $tr_created, $ach_created, $status);
                fputcsv($file, $lineData4);
            }
        }
        //exit();
        //=========common report==========
    }
    //============csv================
    if ($file) {
        fclose($file);
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=" . $filename);
        header("Content-Type: application/csv");
        readfile($filename);
        unlink($filename);
        exit();
    }
    //============csv================
} else if (isset($_POST['action_excel']) && $_POST['action_excel'] == "achlist_excel") {

    if ($_POST['action_excel'] == "achlist_excel") {

        $tcat = $_POST["tcat"];
        $fromdt = $_POST['fdate'];
        $todt = $_POST['tdate'];
        $fdt = $fromdt . " 00:00:00";
        $tdt = $todt . " 23:59:59";
        $department = $_POST['dept'];
        $wgt_ach_end = $_POST['wgt_ach'];
        $emp = $_POST['emp'];
        $tar = $_POST['tar'];
        $sup = $_POST['supv'];
        $sessionid = $_SESSION['ERP_SESS_ID'];

        if ($wgt_ach_end != '') {
            $wgt_ach_st = $wgt_ach_end - 20;
            $wtstmt = "AND (d.phy_wt_ach_cent+d.fin_wt_ach_cent+d.tat_wt_ach_cent)>$wgt_ach_st AND (d.phy_wt_ach_cent+d.fin_wt_ach_cent+d.tat_wt_ach_cent)<=$wgt_ach_end";
        } else $wtstmt = "";

        if ($tcat != '') {
            $catstmt = "AND a.tar_cat='$tcat'";
        } else $catstmt = '';

        if ($department != '') {
            $deptstmt = "AND g.id='$department'";
        } else $deptstmt = '';

        if ($fromdt != '' && $todt != '') {
            $dtstmt = "AND a.created BETWEEN '$fdt' AND '$tdt'";
        } else $dtstmt = '';

        if ($tar != '') {
            $tarstmt = "AND a.id='$tar'";
        } else $tarstmt = '';

        if ($sup != '') {
            $supv = "AND a.supervisor LIKE '%\"$sup\"%'";
        } else $supv = "";

        // code for session id creation filter
        $sql = mysqli_query($con, "SELECT b.id FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=5 AND b.status='1' ");


        if (mysqli_num_rows($sql) > 0) {
            while ($ress = mysqli_fetch_assoc($sql)) {

                $mgmtemp[] = $ress['id'];
            }
            $mgmtemp[] = 1;
        }
        if (in_array($sessionid, $mgmtemp)) {
            if ($emp != '') {

                $empstmt = "AND a.emp_id=$emp";
            } else $empstmt = '';
        } else {
            $empstmt = "AND a.emp_id=$sessionid";
        }
        $sql99 = mysqli_query($con, "SELECT DISTINCT a.reporting_person FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) WHERE a.reporting_person!=0 AND b.status='1' AND b.id IN(SELECT emp_id FROM target WHERE id IN(SELECT tar_id FROM target_achieved))");
        if (mysqli_num_rows($sql99)) {
            while ($ress = mysqli_fetch_assoc($sql99)) {
                $repemp[] = $ress['reporting_person'];
            }
            // print_r($repemp);
            // exit();
        }
        if (in_array($sessionid, $repemp)) {
            // if($emp!=''){
            $empstmt = "AND (a.emp_id=$sessionid OR f.reporting_person=$sessionid)";
            // }else $empstmt=''; echo 'alert("fkasdj")';
            // exit();
        }

        if ($tcat == 4) $colspn = 20;
        else $colspn = 12;

        //$sql = "SELECT a.id as targetid,a.tar_no,a.tar_cat,a.created,e.created as updated,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty, d.* FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id INNER JOIN target_totals d ON d.tar_id=a.id where a.tar_no IS NOT NULL $catstmt $dtstmt GROUP BY a.tar_no"; 
        $sql = "SELECT a.id as targetid,a.tar_no,a.tar_cat,a.created,a.supervisor,e.created as updated,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat, d.*,g.dept_name FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id INNER JOIN target_totals d ON d.tar_id=a.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where a.tar_no IS NOT NULL $catstmt $deptstmt $dtstmt $wtstmt $empstmt $tarstmt $supv GROUP BY a.tar_no desc";
        // echo $sql;exit();

        $result = $con->query($sql);


        // sreedhar copy past hear 

        $lineData1 = array("Achivement List", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "");
        $lineData2 = array("Target Details", "", "", "", "Physical (Quantity)", "", "", "", "Financial (Amount)", "", "", "", "TAT (Days)", "", "", "", "", "", "", "", "Total", "", "");

        $lineData3 = array(
            "sl", "tar_no", "tarcatname", "fullname", "qnty", "ach_qty", "phy_ach_cent",
            "phy_wt_ach_cent", "amnt", "ach_amnt", "fin_ach_cent", "fin_wt_ach_cent", "tat", "ach_tat", "tat_ach_cent", "tat_wt_ach_cent", "department", "supervisor", "created", "updated", "tot_ach", "tot_wtg_ach"
        );

        $filename = "Achievement_list_" . time() . ".csv";
        $file = fopen($filename, "w");
        fputcsv($file, $lineData1);
        fputcsv($file, $lineData2);
        fputcsv($file, $lineData3);


        //=========common report==========
        if ($result->num_rows > 0) {

            $sl = 0;
            $tot_ach = 0;
            $tot_wtg_ach = 0;
            while ($row = $result->fetch_assoc()) {

                $tot_ach = 0;
                $tot_wtg_ach = 0;
                $id = $row['targetid'];
                $is_ach_added = shownamefromidAlt($con, "COUNT(id)", "target_achieved", "tar_id='$id' LIMIT 1");
                $tar_no = $row['tar_no'];
                $tar_cat = $row['tar_cat'];
                if ($tar_cat == 1) $name = "Physical";
                else if ($tar_cat == 2) $name = "Financial";
                else if ($tar_cat == 3) $name = "Timeline";
                else if ($tar_cat == 4) $name = "All";
                $tarcatname = getCatName($tar_cat);
                $fullname = $row['fullname'];
                $dept_name = $row['dept_name'];
                $created = $row['created'];
                $supervisor = $row['supervisor'];
                $created = date('h:i A, d M Y', strtotime($created));
                $updated = $row['updated'];
                $updated = date('h:i A, d M Y', strtotime($updated));
                $amnt = $row['tar_amnt'];
                $qnty = $row['tar_qty'];
                $tat = $row['tar_tat'];
                $ach_qty = $row['ach_qty'];
                $ach_amnt = $row['ach_amnt'];
                $ach_tat = $row['ach_tat'];

                $tot_ach += $phy_ach_cent = $row['phy_ach_cent'];
                $tot_wtg_ach += $phy_wt_ach_cent = $row['phy_wt_ach_cent'];
                $tot_ach += $fin_ach_cent = $row['fin_ach_cent'];
                $tot_wtg_ach += $fin_wt_ach_cent = $row['fin_wt_ach_cent'];
                $tot_ach += $tat_ach_cent = $row['tat_ach_cent'];
                $tot_wtg_ach += $tat_wt_ach_cent = $row['tat_wt_ach_cent'];



                $de_supervisor = json_decode($supervisor);
                $lvl = 0;
                $suppvsr = ""; // Initialize an empty string variable
                foreach ($de_supervisor as $value) {
                    $lvl++;
                    $suppvsr .= "L" . $lvl . ":" . shownamefromidAlt($con, "fullname", "mstr_emp", "id=$value") . ", ";
                }
                $sl++;

                $lineData4 = array(
                    $sl, $tar_no, $tarcatname, $fullname, $qnty, $ach_qty, $phy_ach_cent,
                    $phy_wt_ach_cent, $amnt, $ach_amnt, $fin_ach_cent, $fin_wt_ach_cent, $tat, $ach_tat, $tat_ach_cent, $tat_wt_ach_cent, $dept_name, $suppvsr, $created, $updated, $tot_ach, $tot_wtg_ach
                );

                fputcsv($file, $lineData4);
            }
        }
        //exit();
        //=========common report==========
    }
    //============csv================
    if ($file) {
        fclose($file);
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=" . $filename);
        header("Content-Type: application/csv");
        readfile($filename);
        unlink($filename);
        // exit();
    }
}
