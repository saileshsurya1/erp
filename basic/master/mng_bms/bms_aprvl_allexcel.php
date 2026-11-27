<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename = "BMS approval all list" . ".xls";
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
            <th>Organisation Name</th>  
            <th>Project Name</th>
            <th>Subproject Name</th>
            <th>Created By</th>
            <th>Creation On</th>
            <th>Status</th>
            <th>Pending With</th>
            <th>Stage remark</th>
        </tr>
    </thead>
    <?php
        $action = $_REQUEST['action'];
        if ($action == "bms_aprvl") {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $menuid = $_REQUEST['menuid'];
            $org_id = $_REQUEST['org'];
            $prj_id = $_REQUEST['project'];
            $sprj_id = $_REQUEST['subproject'];
            $createby = $_REQUEST['createby'];
            $from_dt = $_REQUEST['from_dt'];
            $to_dt = $_REQUEST['to_dt'];
            $sts = $_REQUEST['sts'];
            $searchall = trim($_REQUEST['searchall']);
            $tab_listdata =  $_REQUEST['tab_listdata'];

            if ($org_id != "") {
                $wherecon .= "AND x.org_id='$org_id' ";
            }
            if ($prj_id != "") {
                $wherecon .= "AND x.project_id='$prj_id' ";
            }
            if ($sprj_id != "") {
                $wherecon .= "AND x.sproject_id='$sprj_id' ";
            }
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
                            p.pname LIKE '%$searchall%' OR 
                            sp.spname LIKE '%$searchall%' OR 
                            o.organisation LIKE '%$searchall%' OR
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

        $test = "SELECT x.*,p.pname,sp.spname,o.organisation FROM prj_manpower_tow x LEFT JOIN prj_project p ON p.id = x.project_id LEFT JOIN prj_subproject sp ON sp.id = x.sproject_id LEFT JOIN prj_organisation o ON o.id = x.org_id LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE p.`ptype` IN ('EPC', 'Corporate', 'RESCO','Powerplant') AND x.status = '1' $wherecon1 $wherecon ORDER BY x.id DESC";

        $result = mysqli_query($con, $test);
        if (!$result) {
            die('SQL Error: ' . mysqli_error($con));
        }

        $i = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($fetch = mysqli_fetch_object($result)) {
                $main_id = $fetch->id;
                $uniq_id = $fetch->unique_id;
                $org_nm = $fetch->organisation;
                $prj_nm = $fetch->pname;
                $sprj_nm = $fetch->spname;
                $org_id = $fetch->org_id;
                $prj_id = $fetch ->project_id;
                $sprj_id = $fetch ->sproject_id;
                $created_by = $fetch->created_by;
                $created_bynm = getAllemployeedetails($con, $created_by);
                $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
                $approve_status = $fetch->sec_stage_approve;
                $stage_no = $fetch->stage_no;
                

                $histrytable = "prj_bms_aprrove"; //- history table 
                $history_fornid = "prjm_id";
                $histry_apvlid = "approve_by"; //= history table approve_status by id
                $histry_act_status = 'status'; //= history table where approve_status status store
                $histry_remrk = "remark"; //history table 
                $stagenocol = "stage"; //- history table stage no
                $request_amount = "";
                $main_id_name = 'id';
                $group_id_name = "group_id";
                $maintable = "prj_manpower_tow";
                $maintable_status = "sec_stage_approve";
                $maintable_stage = "stage_no"; // main table stage

                $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
                $group_id = getDbResult($con, 'group_id', $histrytable, $where);
                $hist_status = getDbResult($con, $histry_act_status, $histrytable, $where);

                $deptid = getdeptid($con, $created_by);
                if ($approve_status == '0' || $approve_status == '2') {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $prj_id,$sprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol,$org_id,$group_id_name,$group_id, $maintable, $maintable_status, $maintable_stage);
                    
                } else {
                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                    
                }

                if ($approve_status == '0') {
                    $stat = 'Request Raised';
                } else {
                    $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                }
                $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid,$stagenocol, $histry_act_status, $request_amount);

                $approver_dtls = checkbutton($con, $menuid, $stage_no, $approve_status, $prj_id,$sprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol,$org_id,$group_id_name,$group_id);
                $approvers_array = explode(",", $approver_dtls);

                if ( $tab_listdata == "hold_tab" || $tab_listdata == "recheck_tab") {
                    ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $uniq_id; ?></td>
                            <td><?php echo $org_nm; ?></td>
                            <td><?php echo $prj_nm; ?></td>
                            <td><?php echo $sprj_nm; ?></td>
                            <td><?php echo $created_bynm; ?></td>
                            <td><?php echo $created_on; ?></td>
                            <td><?php echo $stat; ?></td>
                            <td><?php echo $data; ?></td>
                            <td><?php echo $parallel_stageremark; ?></td>
                        </tr>

                        <tr>
                            <td colspan="9"><b>Supply :</b></td>
                        </tr>
                        <tr>
                            <th style="width:5%; text-align:center;">Sl</th>
                            <th colspan="2">Billing Milestone</th>
                            <th colspan="2">Description</th>
                            <th>Alias</th>
                            <th>HSN Code</th>
                            <th>UOM</th>
                            <th>Status</th>
                        </tr>
                        <?php
                        $sql_supply = mysqli_query($con, "SELECT y.* 
                            FROM prj_manpower_tow x 
                            LEFT JOIN prj_bms_supply_mstr y ON y.unique_id = x.unique_id 
                            WHERE x.id = '$main_id'");
                        $s = 1;
                        while ($srow = mysqli_fetch_object($sql_supply)) {
                            if ($srow->sec_stage_approve == '1') $sstatus = 'Approved';
                            elseif ($srow->sec_stage_approve == '3') $sstatus = 'Recheck';
                            elseif ($srow->sec_stage_approve == '6') $sstatus = 'Rejected';
                            elseif ($srow->sec_stage_approve == '4') $sstatus = 'Hold';
                            else $sstatus = 'Pending';
                        ?>
                        <tr>
                            <td style="text-align:center;"><?php echo $s++; ?></td>
                            <td colspan="2"><?php echo ($srow->supply_bill == '1' ? 'checked' : '') . $srow->bms_supply; ?></td>
                            <td colspan="2"><?php echo $srow->bms_supply_desc; ?></td>
                            <td><?php echo $srow->bms_supply_alias; ?></td>
                            <td><?php echo $srow->bms_supply_ssc; ?></td>
                            <td><?php echo $srow->bms_supply_uom; ?></td>
                            <td><?php echo $sstatus; ?></td>
                        </tr>
                        <tr>
                            <td colspan="9">
                                <table border="1" width="100%" style="border-collapse: collapse;">
                                    <tr>
                                        <th colspan="6">Sub Billing Name</th>
                                        <th colspan="6">Billing Percentage</th>
                                    </tr>
                                    <?php
                                    $billing_s = mysqli_query($con, "SELECT * FROM prj_bms_billing WHERE bmsid='{$srow->id}' AND type=2");
                                    while ($bill = mysqli_fetch_object($billing_s)) { ?>
                                    <tr>
                                        <td colspan="6"><?php echo $bill->billing_nam; ?></td>
                                        <td colspan="6"><?php echo $bill->billing_per; ?></td>
                                    </tr>
                                    <?php } ?>
                                </table>
                            </td>
                        </tr>
                        <?php } ?>

                        <!-- WORK SECTION -->
                        <tr>
                            <td colspan="9"><b>Work :</b></td>
                        </tr>
                        <tr>
                            <th style="width:5%; text-align:center;">Sl</th>
                            <th colspan="2">Billing Milestone</th>
                            <th colspan="2">Description</th>
                            <th>Alias</th>
                            <th>SAC Code</th>
                            <th>UOM</th>
                            <th>Status</th>
                        </tr>
                        <?php
                        $sql_work = mysqli_query($con, "SELECT w.* 
                            FROM prj_manpower_tow x 
                            LEFT JOIN prj_bms_work_mstr w ON w.unique_id = x.unique_id 
                            WHERE x.id = '$main_id'");
                        $w = 1;
                        while ($wrow = mysqli_fetch_object($sql_work)) {
                            if ($wrow->sec_stage_approve == '1') $wstatus = 'Approved';
                            elseif ($wrow->sec_stage_approve == '3') $wstatus = 'Recheck';
                            elseif ($wrow->sec_stage_approve == '6') $wstatus = 'Rejected';
                            elseif ($wrow->sec_stage_approve == '4') $wstatus = 'Hold';
                            else $wstatus = 'Pending';
                        ?>
                        <tr>
                            <td style="text-align:center;"><?php echo $w++; ?></td>
                            <td colspan="2"><?php echo $wrow->bms_work; ?></td>
                            <td colspan="2"><?php echo $wrow->bms_work_desc; ?></td>
                            <td><?php echo $wrow->bms_work_alias; ?></td>
                            <td><?php echo $wrow->bms_work_ssc; ?></td>
                            <td><?php echo $wrow->bms_work_uom; ?></td>
                            <td><?php echo $wstatus; ?></td>
                        </tr>
                        <tr>
                            <td colspan="9">
                                <table border="1" width="100%" style="border-collapse: collapse;">
                                    <tr>
                                        <th colspan="6">Sub Billing Name</th>
                                        <th colspan="6">Billing Percentage</th>
                                    </tr>
                                    <?php
                                    $billing_w = mysqli_query($con, "SELECT * FROM prj_bms_billing WHERE bmsid='{$wrow->id}' AND type=1");
                                    while ($bill = mysqli_fetch_object($billing_w)) { ?>
                                    <tr>
                                        <td colspan="6"><?php echo $bill->billing_nam; ?></td>
                                        <td colspan="6"><?php echo $bill->billing_per; ?></td>
                                    </tr>
                                    <?php } ?>
                                </table>
                            </td>
                        </tr>
                        <?php } ?>
                        <tr><td colspan="9" style="background:#ddd;">&nbsp;</td></tr>

                <?php
                }else{
                    if (in_array($sessionid, $approvers_array)) {
                        ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo $org_nm; ?></td>
                                <td><?php echo $prj_nm; ?></td>
                                <td><?php echo $sprj_nm; ?></td>
                                <td><?php echo $created_bynm; ?></td>
                                <td><?php echo $created_on; ?></td>
                                <td><?php echo $stat; ?></td>
                                <td><?php echo $data; ?></td>
                                <td><?php echo $parallel_stageremark; ?></td>
                            </tr>

                            <tr>
                                <td colspan="9"><b>Supply :</b></td>
                            </tr>
                            <tr>
                                <th style="width:5%; text-align:center;">Sl</th>
                                <th colspan="2">Billing Milestone</th>
                                <th colspan="2">Description</th>
                                <th>Alias</th>
                                <th>HSN Code</th>
                                <th>UOM</th>
                                <th>Status</th>
                            </tr>
                            <?php
                            $sql_supply = mysqli_query($con, "SELECT y.* 
                                FROM prj_manpower_tow x 
                                LEFT JOIN prj_bms_supply_mstr y ON y.unique_id = x.unique_id 
                                WHERE x.id = '$main_id'");
                            $s = 1;
                            while ($srow = mysqli_fetch_object($sql_supply)) {
                                if ($srow->sec_stage_approve == '1') $sstatus = 'Approved';
                                elseif ($srow->sec_stage_approve == '3') $sstatus = 'Recheck';
                                elseif ($srow->sec_stage_approve == '6') $sstatus = 'Rejected';
                                elseif ($srow->sec_stage_approve == '4') $sstatus = 'Hold';
                                else $sstatus = 'Pending';
                            ?>
                            <tr>
                                <td style="text-align:center;"><?php echo $s++; ?></td>
                                <td colspan="2"><?php echo ($srow->supply_bill == '1' ? 'checked' : '') . $srow->bms_supply; ?></td>
                                <td colspan="2"><?php echo $srow->bms_supply_desc; ?></td>
                                <td><?php echo $srow->bms_supply_alias; ?></td>
                                <td><?php echo $srow->bms_supply_ssc; ?></td>
                                <td><?php echo $srow->bms_supply_uom; ?></td>
                                <td><?php echo $sstatus; ?></td>
                            </tr>
                            <tr>
                                <td colspan="9">
                                    <table border="1" width="100%" style="border-collapse: collapse;">
                                        <tr>
                                            <th colspan="6">Sub Billing Name</th>
                                            <th colspan="6">Billing Percentage</th>
                                        </tr>
                                        <?php
                                        $billing_s = mysqli_query($con, "SELECT * FROM prj_bms_billing WHERE bmsid='{$srow->id}' AND type=2");
                                        while ($bill = mysqli_fetch_object($billing_s)) { ?>
                                        <tr>
                                            <td colspan="6"><?php echo $bill->billing_nam; ?></td>
                                            <td colspan="6"><?php echo $bill->billing_per; ?></td>
                                        </tr>
                                        <?php } ?>
                                    </table>
                                </td>
                            </tr>
                            <?php } ?>

                            <!-- WORK SECTION -->
                            <tr>
                                <td colspan="9"><b>Work :</b></td>
                            </tr>
                            <tr>
                                <th style="width:5%; text-align:center;">Sl</th>
                                <th colspan="2">Billing Milestone</th>
                                <th colspan="2">Description</th>
                                <th>Alias</th>
                                <th>SAC Code</th>
                                <th>UOM</th>
                                <th>Status</th>
                            </tr>
                            <?php
                            $sql_work = mysqli_query($con, "SELECT w.* 
                                FROM prj_manpower_tow x 
                                LEFT JOIN prj_bms_work_mstr w ON w.unique_id = x.unique_id 
                                WHERE x.id = '$main_id'");
                            $w = 1;
                            while ($wrow = mysqli_fetch_object($sql_work)) {
                                if ($wrow->sec_stage_approve == '1') $wstatus = 'Approved';
                                elseif ($wrow->sec_stage_approve == '3') $wstatus = 'Recheck';
                                elseif ($wrow->sec_stage_approve == '6') $wstatus = 'Rejected';
                                elseif ($wrow->sec_stage_approve == '4') $wstatus = 'Hold';
                                else $wstatus = 'Pending';
                            ?>
                            <tr>
                                <td style="text-align:center;"><?php echo $w++; ?></td>
                                <td colspan="2"><?php echo $wrow->bms_work; ?></td>
                                <td colspan="2"><?php echo $wrow->bms_work_desc; ?></td>
                                <td><?php echo $wrow->bms_work_alias; ?></td>
                                <td><?php echo $wrow->bms_work_ssc; ?></td>
                                <td><?php echo $wrow->bms_work_uom; ?></td>
                                <td><?php echo $wstatus; ?></td>
                            </tr>
                            <tr>
                                <td colspan="9">
                                    <table border="1" width="100%" style="border-collapse: collapse;">
                                        <tr>
                                            <th colspan="6">Sub Billing Name</th>
                                            <th colspan="6">Billing Percentage</th>
                                        </tr>
                                        <?php
                                        $billing_w = mysqli_query($con, "SELECT * FROM prj_bms_billing WHERE bmsid='{$wrow->id}' AND type=1");
                                        while ($bill = mysqli_fetch_object($billing_w)) { ?>
                                        <tr>
                                            <td colspan="6"><?php echo $bill->billing_nam; ?></td>
                                            <td colspan="6"><?php echo $bill->billing_per; ?></td>
                                        </tr>
                                        <?php } ?>
                                    </table>
                                </td>
                            </tr>
                            <?php } ?>
                            <tr><td colspan="9" style="background:#ddd;">&nbsp;</td></tr>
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