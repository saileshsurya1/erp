<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename = " Additional BMS all approval list" . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');
?>
<table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
    <thead class="bg-dark">
        <tr>
            <th>Sl.NO</th>   
            <th>Unique Id</th>
            <th>Created By</th>
            <th>Creation On</th>
            <th>Status</th>
            <th>Pending With</th>
            <th>Stage remark</th>
        </tr>
    </thead>
    <?php
        $action = $_REQUEST['action'];
        if ($action == "add_bms_aprvl") {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $menuid = $_REQUEST['menuid'];
            $createby = $_REQUEST['createby'];
            $from_dt = $_REQUEST['from_dt'];
            $to_dt = $_REQUEST['to_dt'];
            $sts = $_REQUEST['sts'];
            $searchall = trim($_REQUEST['searchall']);
            $tab_listdata =  $_REQUEST['tab_listdata'];

            if($sts !=''){
                if($sts =='0'){
                    $wherecon .= " AND x.sec_stage_approve IN ('0','2')";
                }else{
                    $wherecon .= " AND x.sec_stage_approve='".$sts."'";
                }       
            }
            if ($createby != "") {
                $wherecon .= "AND x.created_by='$createby' ";
            }

            if ($from_dt != '' && $to_dt != '') {
                $fdt = date('Y-m-d', strtotime($from_dt));
                $tdt = date('Y-m-d', strtotime($to_dt));
                $wherecon .= " AND date(x.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
            }
            //- for all search
            if ($searchall != '') {
                $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
                $is_date = false;
                foreach ($possible_formats as $format) {
                    $date = DateTime::createFromFormat($format, $searchall);
                    if ($date !== false) {
                        // Successfully parsed the date
                        $searchall1 = $date->format('Y-m-d');
                        $wherecon .= " AND (
                                        date(x.created_on) = '" . $searchall1 . "' 
                                    )";
                        $is_date = true;
                        break;
                    }
                }
                if (!$is_date) {
                    $wherecon .= " AND (
                            x.unique_id LIKE '%$searchall%' OR
                            m.fullname LIKE '%$searchall%' 
                            
                        )";
                }
            }

        }
        
        //-status
        if ($tab_listdata == "recheck_tab") {
            $wherecon1 .= " AND x.`sec_stage_approve` ='3' AND x.`approval_by`='$sessionid' ";
        } else if ($tab_listdata == "hold_tab") {

            $wherecon1 .= " AND x.`sec_stage_approve` ='4' AND x.`approval_by`='$sessionid' ";
        } else {
            $wherecon1 .= " AND x.`sec_stage_approve` IN ('0','2') ";
        }

        $test = "SELECT x.* FROM prj_manpower_tow_rate x LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE x.status = '1' $wherecon1 $wherecon ORDER BY x.id DESC";

        $result = mysqli_query($con, $test);
        if (!$result) {
            die('SQL Error: ' . mysqli_error($con));
        }

        $i = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($fetch = mysqli_fetch_object($result)) {
                $main_id = $fetch->id;
                $uniq_id = $fetch->unique_id;
                $prj_id = $fetch ->project_id;
                $sprj_id = $fetch ->sproject_id;
                $orgn_id = $fetch->org_id;
                $created_by = $fetch->created_by;
                $created_bynm = getAllemployeedetails($con, $created_by);
                $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
                $approve_status = $fetch->sec_stage_approve;
                $stage_no = $fetch->stage_no;
                

                $histrytable = "prj_bms_aprrove_rate"; //- history table 
                $history_fornid = "prjm_id";
                $histry_apvlid = "approve_by"; //= history table approve_status by id
                $histry_act_status = 'status'; //= history table where approve_status status store
                $histry_remrk = "remark"; //history table 
                $stagenocol = "stage"; //- history table stage no
                $request_amount = "";
                $main_id_name = 'id';
                $group_id_name = "group_id";
                $maintable = "prj_manpower_tow_rate";
                $maintable_status = "sec_stage_approve";
                $maintable_stage = "stage_no"; // main table stage

                $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
                $group_id = getDbResult($con, 'group_id', $histrytable, $where);
                $hist_status = getDbResult($con, $histry_act_status, $histrytable, $where);

                $deptid = getdeptid($con, $created_by);
                if ($approve_status == '0' || $approve_status == '2') {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $prj_id,$sprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol,$orgn_id,$group_id_name,$group_id, $maintable, $maintable_status, $maintable_stage);
                    
                } else {
                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                    
                }

                if ($approve_status == '0') {
                    $stat = 'Request Raised';
                } else {
                    $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                }
                $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid,$stagenocol, $histry_act_status, $request_amount);

                $approver_dtls = checkbutton($con, $menuid, $stage_no, $approve_status, $prj_id,$sprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol,$orgn_id,$group_id_name,$group_id);
                $approvers_array = explode(",", $approver_dtls);

                if ( $tab_listdata == "hold_tab" || $tab_listdata == "recheck_tab") {
                    ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $uniq_id; ?></td>
                            <td><?php echo $created_bynm; ?></td>
                            <td><?php echo $created_on; ?></td>
                            <td><?php echo $stat; ?></td>
                            <td><?php echo $data; ?></td>
                            <td><?php echo $parallel_stageremark; ?></td>
                        </tr>
                <?php
                }else{
                    if (in_array($sessionid, $approvers_array)) {
                        ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo $uniq_id; ?></td>
                                <td><?php echo $created_bynm; ?></td>
                                <td><?php echo $created_on; ?></td>
                                <td><?php echo $stat; ?></td>
                                <td><?php echo $data; ?></td>
                                <td><?php echo $parallel_stageremark; ?></td>
                            </tr>
                        <?php
                    }
                }
            
            }
        } else {
            echo '<tr><td colspan="16"><center>No Record Found</center></td></tr>';
        }
    ?>
    <tr>
            <td colspan="8"><b>Supply :</b></td>
        </tr>

        <tr>
            <th colspan="1">Sl</th>
            <th colspan="1">Billing Milestone</th>
            <th colspan="1">Description</th>
            <th colspan="1">Alias</th>
            <th colspan="1">HSN Code</th>
            <th colspan="1">UOM</th>
            <th colspan="2">Status</th>
        </tr>

        <?php
        $sql = mysqli_query($con,"SELECT y.* FROM prj_manpower_tow_rate x LEFT JOIN prj_bms_supply_mstr_rate y ON y.unique_id = x.unique_id WHERE x.id = '$main_id'");

        $i = 1;
        while($row = mysqli_fetch_object($sql)){
            ?>

            <tr>
                <td colspan="1" class="text-center"><?php echo $i++; ?></td>
                <td colspan="1" class="text-center"><?php echo $row->bms_supply; ?></td>
                <td colspan="1" class="text-center"><?php echo $row->bms_supply_desc;?></td>
                <td colspan="1" class="text-center"><?php echo $row->bms_supply_alias;?></td>
                <td colspan="1" class="text-center"><?php echo $row->bms_supply_ssc;?></td>
                <td colspan="1" class="text-center"><?php echo $row->bms_supply_uom;?></td>
                <td colspan="2" class="text-center">
                    <?php 
                        if( $row->sec_stage_approve == '1')
                        {
                            echo "<b style='color:green;'>Approved</b>";
                        }
                        if($row->sec_stage_approve == '3'){
                            echo "<b style='color:orange;'>Recheck</b>";
                        }
                        if($row->sec_stage_approve == '0'){
                            echo "<b style='color:orange;'>Pending</b>";
                        }
                        if( $row->sec_stage_approve == '2'){
                            echo "<b style='color:orange;'>Pending</b>";
                        }
                        if($row->sec_stage_approve == '6'){
                            echo "<b style='color:red;'>Rejected </b>";
                        }
                        if($row->sec_stage_approve == '4'){
                            echo "<b style='color:blue;'>Hold </b>";
                        }
                    ?>
                </td>
            </tr>

        <?php } ?>
        <tr>
            <td colspan="8"><b>Work :</b></td>
        </tr>

        <tr>
            <th colspan="1">Sl</th>
            <th colspan="1">Billing Milestone</th>
            <th colspan="1">Description</th>
            <th colspan="1">Alias</th>
            <th colspan="1">SAC Code</th>
            <th colspan="1">UOM</th>
            <th colspan="2">Status</th>
        </tr>

        <?php
       
        $sql = mysqli_query($con,"SELECT w.* FROM prj_manpower_tow_rate x LEFT JOIN prj_bms_work_mstr_rate w ON w.unique_id = x.unique_id WHERE x.id = '$main_id'");

        $i = 1;
        while($row = mysqli_fetch_object($sql)){
            ?>

            <tr>
                <td colspan="1" class="text-center"><?php echo $i++; ?></td>
                <td colspan="1" class="text-center"><?php echo $row->bms_work;?></td>
                <td colspan="1" class="text-center"><?php echo $row->bms_work_desc;?></td>
                <td colspan="1" class="text-center"><?php echo $row->bms_work_alias;?></td>
                <td colspan="1" class="text-center"><?php echo $row->bms_work_ssc;?></td>
                <td colspan="1" class="text-center"><?php echo $row->bms_work_uom;?></td>
                <td colspan="2" class="text-center">
                    <?php 
                        if( $row->sec_stage_approve == '1')
                        {
                            echo "<b style='color:green;'>Approved</b>";
                        }
                        if($row->sec_stage_approve == '3'){
                            echo "<b style='color:orange;'>Recheck</b>";
                        }
                        if($row->sec_stage_approve == '0'){
                            echo "<b style='color:orange;'>Pending</b>";
                        }
                        if( $row->sec_stage_approve == '2'){
                            echo "<b style='color:orange;'>Pending</b>";
                        }
                        if($row->sec_stage_approve == '6'){
                            echo "<b style='color:red;'>Rejected </b>";
                        }
                        if($row->sec_stage_approve == '4'){
                            echo "<b style='color:blue;'>Hold </b>";
                        }
                    ?>
                </td>
            </tr>

        <?php } ?>
    </tbody>
</table>