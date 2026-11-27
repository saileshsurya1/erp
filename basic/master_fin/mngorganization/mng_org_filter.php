<?php
include("../../config.php");
include_once('../../approvalmatrixfunction.php');
$output = '';

    if ($_POST['from_date'] != '' || $_POST['to_date'] != '' || $_POST['organisation'] != '' || $_POST['fullname'] != '' || ($_POST['from_date'] && $_POST['to_date']) != '') {
        $organisation = $_POST['organisation'];
        $fullname = $_POST['fullname'];
        $from_date = $_POST['from_date'];
        $to_date = $_POST['to_date'];
        $date1 = date("Y-m-d", strtotime($_POST['from_date']));
        $date2 = date("Y-m-d", strtotime($_POST['to_date']));
        $currentstatus = $_POST['currentstatus'];
        $dates="";
       
        if ($_POST['from_date']  && $_POST['to_date'] ) {
            $date1 = date("Y-m-d", strtotime($_POST['from_date']));
            $date2 = date("Y-m-d", strtotime($_POST['to_date']));
            $dates .= "  AND DATE(x.`created_on`) BETWEEN '$date1' AND '$date2' ";
        } 
            if ($currentstatus == '10') {
                $result = mysqli_query($con, "SELECT x.*,z.`fullname` FROM `prj_organisation` x,`mstr_emp` z WHERE x.`created_by`=z.`id` ".$dates."  AND `organisation` LIKE '%" . $organisation . "%' AND `fullname` LIKE '%" . $fullname . "%' ORDER BY x.`created_on` DESC ");
            } else {
                $result = mysqli_query($con, "SELECT x.*,z.`fullname` FROM `prj_organisation` x,`mstr_emp` z WHERE x.`created_by`=z.`id` ".$dates." AND x.`status`='" . $currentstatus . "' AND `organisation` LIKE '%" . $organisation . "%' AND `fullname` LIKE '%" . $fullname . "%' ORDER BY x.`created_on` DESC ");
            }
            $total_results = mysqli_num_rows($result);
        if ($total_results) {
            $i = 1;
            $output .= '<table class="table table-striped table-bordered" id="data_Tbl"><thead><tr style="background-color:#ADD8E6;"><th class="text-center">SL.NO</th><th class="text-center">Organisation Name</th><th class="text-center">organisation ID</th><th class="text-center">Created On</th><th class="text-center">Created By</th><th class="text-center">Status</th><th class="text-center">Operations</th></tr></thead><tbody>';
            while ($fetch = mysqli_fetch_object($result)) {
                $organisation = $fetch->organisation;
                $id =$fetch->id;
                $fullname = $fetch->fullname;
                $dt = $fetch->created_on;
                $datefomat = getdateformat($con); 
                $dts = date($datefomat, strtotime($dt));
                $status = '';
                $empid = $fetch->created_by;
                $url = "master_fin/mngorganization/mngorg.php"; 
                $menuid = getMenuById($con, $url);
                $deptid = getdeptid($con, $empid);
                $stage_no = $fetch->stage_no;
                $table = "prj_organization_history_details"; 
                $fieldname = "parent_id"; 
                $refid = $fetch->id; 
                $refcolmn = "approve_status";
                $getfield = "remark"; 
                $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                $color = 'color:green';
                $output .= '<tr><td class="text-center">' . $i . '</td><td class="text-center">' . $organisation . '</td><td class="text-center">' . $id . '</td><td class="text-center">' . $dts . '</td><td class="text-center">' . $fullname . '</td><td class="text-center">' . $status . '</td>
                            <td class="text-center"><a href="view_organisation.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs  mb-1 mr-1"><i class="fa fa-eye"></i><b>View</b></a></td>';
                $output .= '</td></tr>';
                $i++;
            }
            $output .= '</tbody></table>';
        } else {
            $output .= '<table class="table table-striped table-bordered"><thead><tr style="background-color:#ADD8E6;"><th class="text-center">SL.NO</th><th class="text-center">Organisation Name</th><th class="text-center">organisation ID</th><th class="text-center">Created On</th><th class="text-center">Created By</th><th class="text-center">Status</th>
            <th class="text-center">Operations</th></tr></thead><tbody><tr><td colspan="12" class="text-center">No Record found</td></tr></tbody></table>';
        }
        echo $output;
    } else {
        echo 5;
    }
?>