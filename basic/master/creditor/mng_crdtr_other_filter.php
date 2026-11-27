<?php
include("../../config.php");
include_once('../../approvalmatrixfunction.php');
include('mng_transport_function.php');
$output = '';

if (($_POST['from_date'] != '' || $_POST['to_date'] != '' || $_POST['prmcontact'] != '' || $_POST['companynm'] != '' || $_POST['subtypenm'] != '' || $_POST['workph'] != '' || $_POST['gsttreat'] != '' || $_POST['fullname'] != '')) {

    $prmcontact = $_POST['prmcontact'];
    $companynm = $_POST['companynm'];
    $subtypenm = $_POST['subtypenm'];
    $workph = $_POST['workph'];
    $gsttreat = $_POST['gsttreat'];
    $fullname = $_POST['fullname'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $date1 = date("Y-m-d", strtotime($_POST['from_date']));
    $date2 = date("Y-m-d", strtotime($_POST['to_date']));
    $currentstatus = $_POST['currentstatus'];
    $dates = "";
    if ($_POST['from_date'] && $_POST['to_date']) 
    {
        $date1 = date("Y-m-d", strtotime($_POST['from_date']));
        $date2 = date("Y-m-d", strtotime($_POST['to_date']));
        $dates .= "  AND DATE(x.`created_on`) BETWEEN '$date1' AND '$date2' ";
    }

    if ($currentstatus == '10') {
        $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_creditor` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` " . $dates . " AND x.`status`= '1' AND `prmcontact` LIKE '%" . $prmcontact . "%' AND `companynm` LIKE '%" . $companynm . "%' AND `subtypenm` LIKE '%" . $subtypenm . "%' AND `workph` LIKE '%" . $workph . "%' AND `gsttreat` LIKE '%" . $gsttreat . "%'  AND `fullname` LIKE '%" . $fullname . "%' ORDER BY x.`id` ASC ");
    } else {
        
        $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_creditor` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` " . $dates . " AND x.`status`= '1' AND x.`cred_status`='$currentstatus' AND `prmcontact` LIKE '%" . $prmcontact . "%' AND `companynm` LIKE '%" . $companynm . "%' AND `subtypenm` LIKE '%" . $subtypenm . "%' AND `workph` LIKE '%" . $workph . "%' AND `gsttreat` LIKE '%" . $gsttreat . "%'  AND `fullname` LIKE '%" . $fullname . "%' ORDER BY x.`id` ASC ");
    } 

    $total_results = mysqli_num_rows($result);
    if ($total_results) {
        $i = 1;
        $output .= '<table class="table table-striped table-bordered" id="data_Tbl"><thead><tr class="bg-dark"><th>SL.NO</th><th>Primary Contact</th><th>Company Name</th><th>Sub Type</th><th>Work Phone</th><th>GST Treatment</th><th>Created By</th><th>Created On</th><th>Status</th><th>Operations</th></tr></thead><tbody>';
        while ($fetch = mysqli_fetch_object($result)) {
            $prmcontact = $fetch->prmcontact;
            $companynm = $fetch->companynm;
            $subtypenm =  $fetch->subtypenm;
            $workph = $fetch->workph;
            $gsttreat = $fetch->gsttreat;
            $fullname = $fetch->fullname;
            $dt = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $status = '';
            $empid = $fetch->created_by;
            $url = "master/creditor/mngcreditor.php";
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $empid);
            $stage_no = $fetch->stage_no;
            $table = "prj_creditor_history_details"; //details table name
            $fieldname = "parent_id"; // parent id coulmn name in details table
            $refid = $fetch->id; //parent id of main table
            $refcolmn = "act_status";
            $getfield = "remarks"; //to fetch approved by id from details table
            $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
            $color = 'color:green';

            $output .= '<tr> <td>' . $i . '</td><td>' . $prmcontact . '</td> <td>' . $companynm . '</td> <td>' . $subtypenm . '</td> <td>' . $workph . '</td> <td>' . $gsttreat . '</td> <td>' . $fullname . '</td> <td>' . $dts . '</td> <td><span href="#tab-info-4" data-toggle="tab" aria-expanded="true">' . $status . '</span></td>
                                    <td><a href="vw_crdtr_suplier.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';
            $output .= '</td></tr>';
            $i++;
        }
        $output .= '</tbody></table>';
    } else {
        $output .= '<table class="table table-striped table-bordered" id="data_Tbl"><thead><tr class="bg-dark"><th>SL.NO</th><th>Primary Contact</th><th>Company Name</th><th>Sub Type</th><th>Work Phone</th><th>GST Treatment</th><th>Created By</th><th>Created On</th><th>Status</th></tr></thead><tbody><tr><td colspan="10">No Record found</td></tr></tbody></table>';
    }
    echo $output;
} else {
    echo 5;
}

