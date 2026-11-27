<?php
    include("../../config.php");
    include_once('../../approvalmatrixfunction.php');
    $output = '';

    if($_POST['from_date']!=''||$_POST['to_date'] != ''||$_POST['nmoth'] != ''||$_POST['gp_name'] != ''||$_POST['fullname'] != ''||($_POST['from_date'] && $_POST['to_date']) != ''){
        $nmoth = $_POST['nmoth'];
        $gp_name = $_POST['gp_name'];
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
            if($currentstatus == '10'){
                
                $result = mysqli_query($con, "SELECT x.*,y.`headnm`,z.`fullname` FROM `fin_grouping_group` x,`fin_grouping_head` y,`mstr_emp` z WHERE x.`headid`=y.`id` AND x.`created_by`=z.`id` ".$dates." AND `groupnm` LIKE '%" . $gp_name . "%' AND `headnm` LIKE '%" . $nmoth . "%' AND `fullname` LIKE '%" . $fullname . "%' ORDER BY x.`created_on` DESC");
            } else {
                $result = mysqli_query($con, "SELECT x.*,y.`headnm`,z.`fullname` FROM `fin_grouping_group` x,`fin_grouping_head` y,`mstr_emp` z WHERE x.`headid`=y.`id` AND x.`created_by`=z.`id` ".$dates." AND x.`status`='" . $currentstatus . "' AND `groupnm` LIKE '%" . $gp_name . "%' AND `headnm` LIKE '%" . $nmoth . "%' AND `fullname` LIKE '%" . $fullname . "%' ORDER BY x.`created_on` DESC");
            }
        $total_results = mysqli_num_rows($result);
        if($total_results){
            $i = 1;
            $output .= '<table class="table table-striped table-bordered" id="data_Tbl"><thead><tr style="background-color:#ADD8E6;"><th class="text-center">SL.NO</th><th class="text-center">Head Name</th><th class="text-center">Group Name</th><th class="text-center">Created By</th><th class="text-center">Created On</th><th class="text-center">Operations</th></tr></thead><tbody>';
            while ($fetch = mysqli_fetch_object($result)){
                $nmoth = $fetch->headnm;
                $gp_name = $fetch->groupnm;
                $fullname = $fetch->fullname;
                $dt = $fetch->created_on;
                $output .= '<tr><td class="text-center">' . $i . '</td><td class="text-center">' . $nmoth . '</td><td class="text-center">' . $gp_name . '</td><td class="text-center">' . $fullname . '</td><td class="text-center">' . $dt . '</td>
                            <td class="text-center"><a href="addgroup.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs  mb-1 mr-1"><i class="fa fa-pencil"></i> <b>Edit</b></a></td>';
                $output .= '</td></tr>';
                $i++;
            }
            $output .= '</tbody></table>';
        }else {
            $output .= '<table class="table table-striped table-bordered"><thead><tr style="background-color:#ADD8E6;"><th class="text-center">SL.NO</th><th class="text-center">Head Name</th> <th class="text-center">Group Name</th><th class="text-center">Created By</th><th class="text-center">Created On</th>
            <th class="text-center">Operations</th></tr></thead><tbody><tr><td colspan="12" class="text-center">No Record found</td></tr></tbody></table>';
        }
        echo $output;
    }else {
        echo 5;
    }
?>