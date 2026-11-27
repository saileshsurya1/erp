<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename = " Approval Group List" . ".xls";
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
            <th>Group Name</th>
            <th>Under SubCategory</th>
            <th>Group Code</th>
            <th>Created By</th>
            <th>Creation On</th>
            <th>Status</th>
            <th>Pending With</th>
            <th>Stage remark</th>
        </tr>
    </thead>
    <?php
        $action = $_REQUEST['action'];
        if ($action == "grp_aprvl") {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $menuid = $_REQUEST['menuid'];
            $grp_id = $_REQUEST['group'];
            $usctg = $_REQUEST['under'];
            $cd = $_REQUEST['code'];
            $createby = $_REQUEST['createby'];
            $from_dt = $_REQUEST['from_dt'];
            $to_dt = $_REQUEST['to_dt'];
            $sts = $_REQUEST['sts'];
            $searchall = trim($_REQUEST['searchall']);
            $tab_listdata =  $_REQUEST['tab_listdata'];

            // Construct WHERE clause
            $wherecon = "";
            $wherecon1 = "";

            if ($grp_id != "") {
                $wherecon .= "AND x.id='$grp_id' ";
            }
            if ($usctg != "") {
                $wherecon .= "AND x.subcategory_id='$usctg' ";
            }
            if ($cd != "") {
                $wherecon .= "AND x.id='$cd' ";
            }
            if($sts !=''){
                if($sts =='0'){
                    $wherecon .= " AND x.status IN ('0','2')";
                }else{
                    $wherecon .= " AND x.status='".$sts."'";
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
                            x.name LIKE '%$searchall%' OR 
                            s.name LIKE '%$searchall%' OR 
                            x.code LIKE '%$searchall%' OR  
                            m.fullname LIKE '%$searchall%' 
                            
                        )";
                }
            }

        }
        
        //-status
        if ($tab_listdata == "recheck_tab") {
            $wherecon1 .= " AND x.`status` ='3' AND x.`approval_by`='$sessionid' ";
        } else if ($tab_listdata == "hold_tab") {

            $wherecon1 .= " AND x.`status` ='4' AND x.`approval_by`='$sessionid' ";
        } else {
            $wherecon1 .= " AND x.`status` IN ('0','2') ";
        }

        $test = "SELECT x.id,x.org_id,x.prj_id,x.sprj_id,x.subcategory_id,x.name,x.under,x.code,x.created_on,x.created_by,x.status,x.approval_by,x.stage_no,m.fullname,s.name AS scname FROM prj_group x INNER JOIN prj_subcategory s ON s.id = x.subcategory_id INNER JOIN mstr_emp m ON x.created_by = m.id  WHERE x.status != '10' $wherecon1 $wherecon ORDER BY x.id DESC";

        $result = mysqli_query($con, $test);
        if (!$result) {
            die('SQL Error: ' . mysqli_error($con));
        }

        $i = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($fetch = mysqli_fetch_object($result)) {
                $main_id = $fetch->id;
                $org_id = $fetch->org_id;
                $prj_id = $fetch->prj_id;
                $sprj_id = $fetch->sprj_id;
                $grp_nm = $fetch->name;
                $usc_nm = $fetch->scname;
                $code = $fetch->code;
                $created_by = $fetch->created_by;
                $created_bynm = getAllemployeedetails($con, $created_by);
                $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
                $approve_status = $fetch->status;
                $stage_no = $fetch->stage_no;

                $histrytable = "prj_group_message_history"; //- history table 
                $history_fornid = "parent_id";
                $histry_apvlid = "message_by"; //= history table approve_status by id
                $histry_act_status = 'approve_status'; //= history table where approve_status status store
                $histry_remrk = "remark"; //history table 
                $stagenocol = "stage"; //- history table stage no
                $request_amount = "";
                $main_id_name = 'id';
                $group_id_name = "group_id";
                $maintable = "prj_group";
                $maintable_status = "status";
                $maintable_stage = "stage_no"; // main table stage

                $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
                $group_id = getDbResult($con, 'group_id', $histrytable, $where);

                $deptid = getdeptid($con, $created_by);
                if ($approve_status == '0' || $approve_status == '2') {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $prj_id, $sprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol, $org_id,$group_id_name,$group_id, $maintable, $maintable_status, $maintable_stage);
                    
                } else {
                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                    
                }

                if ($approve_status == '0') {
                    $stat = 'Request Raised';
                } else {
                    $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                }
                $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid,$stagenocol, $histry_act_status, $request_amount);

                $approver_dtls = checkbutton($con, $menuid, $stage_no, $approve_status, $prj_id, $sprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol, $org_id,$group_id_name,$group_id);
                $approvers_array = explode(",", $approver_dtls);

                if ( $tab_listdata == "hold_tab" || $tab_listdata == "recheck_tab") {
                    ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $grp_nm; ?></td>
                            <td><?php echo $usc_nm; ?></td>
                            <td><?php echo $code; ?></td>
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
                                <td><?php echo $grp_nm; ?></td>
                                <td><?php echo $usc_nm; ?></td>
                                <td><?php echo $code; ?></td>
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
    </tbody>
</table>