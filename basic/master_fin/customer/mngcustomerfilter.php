<?php
include("../../config.php");
include_once('../../approvalmatrixfunction.php');
include('mng_function.php');
$output = '';

if ($_POST['from_date'] != '' || $_POST['to_date'] != '' || $_POST['prmcontnm'] != '' || $_POST['companynm'] != '' || $_POST['subtypenm'] != '' || $_POST['workph'] != '' || $_POST['gsttreat'] != '' || $_POST['gstin'] != '' || $_POST['fullname'] != '' || ($_POST['from_date'] && $_POST['to_date']) != '') {
    $prmcontnm = $_POST['prmcontnm'];
    $companynm = $_POST['companynm'];
    $subtypenm = $_POST['subtypenm'];
    $workph = $_POST['workph'];
    $gsttreat = $_POST['gsttreat'];
    $gstin = $_POST['gstin'];
    $fullname = $_POST['fullname'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $date1 = date("Y-m-d", strtotime($_POST['from_date']));
    $date2 = date("Y-m-d", strtotime($_POST['to_date']));
    $currentstatus = $_POST['currentstatus'];
    $dates="";
    if($_POST['from_date'] && $_POST['to_date'])
    {  
        $date1 = date("Y-m-d", strtotime($_POST['from_date']));
        $date2 = date("Y-m-d", strtotime($_POST['to_date']));
        $dates .="  AND DATE(x.`created_on`) BETWEEN '$date1' AND '$date2' ";
    }
        
        if ($currentstatus == '10') {
            $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `fin_customers` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` ".$dates." AND x.`status`= '1' AND `prmcontnm` LIKE '%" . $prmcontnm . "%' AND `companynm` LIKE '%" . $companynm . "%' AND `subtypenm` LIKE '%" . $subtypenm . "%' AND `gsttreat` LIKE '%" . $gsttreat . "%' AND `gstin` LIKE '%" . $gstin . "%' AND `workph` LIKE '%" . $workph . "%' AND `fullname` LIKE '%" . $fullname . "%' ORDER BY x.`created_on` DESC ");
        } else {
            $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `fin_customers` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE  x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` ".$dates." AND x.`status`= '1' AND x.`cust_status`='" . $currentstatus . "' AND `prmcontnm` LIKE '%" . $prmcontnm . "%' AND `companynm` LIKE '%" . $companynm . "%' AND `subtypenm` LIKE '%" . $subtypenm . "%' AND `gsttreat` LIKE '%" . $gsttreat . "%' AND `gstin` LIKE '%" . $gstin . "%' AND `workph` LIKE '%" . $workph . "%' AND `fullname` LIKE '%" . $fullname . "%' ORDER BY x.`created_on` DESC ");
        }
    $total_results = mysqli_num_rows($result);
    if ($total_results) {
        $i = 1;
        $output .= '<table class="table table-striped table-bordered" id="data_Tbl"><thead><tr class="bg-dark"><th>SL.NO</th><th>Primary Contact</th><th>Company Name</th><th>Sub Type</th><th>Work Phone</th><th>GST Treatment</th><th>GSTIN / UIN</th><th>Created By</th><th>Created On</th><th>Status</th><th>Operations</th></tr></thead><tbody>';
        while ($fetch = mysqli_fetch_object($result)) {
            $prmcontnm = $fetch->prmcontnm;
            $companynm = $fetch->companynm;
            $subtypenm = $fetch->subtypenm;
            $workph = $fetch->workph;
            $gsttreat = $fetch->gsttreat;
            $gstin = $fetch->gstin;
            $fullname = $fetch->fullname;
            $dt = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $status = '';
            $empid = $fetch->created_by;
            $url = "master_fin/customer/mngcustomer.php";
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $empid);
            $stage_no = $fetch->stage_no;
            $table = "fin_customers_history_details"; //details table name
            $fieldname = "fin_cust_id"; // parent id coulmn name in details table
            $refid = $fetch->id; //parent id of main table
            $refcolmn = "act_status";
            $getfield = "remarks"; //to fetch approved by id from details table
            $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
            $color = 'color:green';
            //$status = '<span style="' . $color . '"><b>' . $status1 . '</b></span>';


            $output .= '<tr><td>' . $i . '</td><td>' . $prmcontnm . '</td><td>' . $companynm . '</td><td>' . $subtypenm . '</td><td>' . $workph . '</td><td>' . $gsttreat . '</td><td>' . $gstin . '</td><td>' . $fullname . '</td><td>' . $dts . '</td><td><span href="#tab-info-4" data-toggle="tab" aria-expanded="true"><span style="' . $color . '"><b>' . $status . '</b></span></span></td>
            <td><a href="vwcustomer.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a></td>';
            $output .= '</td></tr>';
            $i++;
        }
        $output .= '</tbody></table>';
    } else {
        $output .= '<table class="table table-striped table-bordered"><thead><tr class="bg-dark"><th>SL.NO</th><th>Primary Contact</th><th>Company Name</th><th>Sub Type</th><th>Work Phone</th><th>GST Treatment</th><th>GSTIN / UIN</th><th>Created By</th><th>Created On</th><th>Status</th>
        <th>Operations</th></tr></thead><tbody><tr><td colspan="12">No Record found</td></tr></tbody></table>';
    }
    echo $output;
} else {
    echo 5;
}
