<?php
    ob_start();
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');
    include_once("../../mpdf/mpdf/mpdf.php");

    $mpdf = new mPDF(
        'c',    // mode - default ''
        '',    // format - A4, for example, default ''
        9,     // font size - default 0
        'Calibri',    // default font family
        15,    // margin_left
        15,    // margin right
        16,    // margin top
        16,    // margin bottom
        9,     // margin header
        9,     // margin footer
        'P'    // L - landscape, P - portrait
    );
    $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="12" align="center">Type List Details</h2>
        </div>');
    $mpdf->SetHTMLFooter('
        <div style="text-align: center;">
            Page {PAGENO} of {nbpg}
        </div>');

    $tabid = $_GET['id'];
    $sessionid = $_GET['empid'];
    $url = "finance/grouping/mngtype.php";
    $menuid = getMenuById($con, $url);
    $statusMapping = array(
        '1' => 'Approve',
        '0' => 'Request Raise',
        '2' => 'Pending',
        '3' => 'Recheck',
        '6' => 'Reject',
        '4' => 'Hold'
    );

?>

<style>
   .mt-1 { margin-top: 5px !important; }
    table { border-collapse: collapse; }
    table, td, th { border: 1px solid black; }
    td, th { padding: 5px; }
    .status-0 { color: #fc9003; }
    .status-1 { color: ##19A519; }
    .status-2 { color: #960000; }
    .status-3 { color: #fc6b03; }
    .status-4 { color: #0394fc; }
    .status-6 { color: #fc0303; }
</style>
<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table class="table table-bordered" style="width:100%" ;>

                <thead>
                    <tr>
                        <th colspan="13">SURYA INTERNATIONAL ENTERPRISE PRIVATE LIMITED</th>
                    </tr>
                    <tr>
                        <th colspan="13">MANAGE TYPE</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th class="text-center">SL No.</th>
                        <th class="text-center">Head</th>
                        <th class="text-center">Group</th>
                        <th class="text-center">Sub Group</th>
                        <th class="text-center">Type</th>
                        <th class="text-center">Created On</th>
                        <th class="text-center">Created By</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Approval Status Details</th>
                    </tr>
                    <?php
                        if (($_GET['from_date'] != '' || $_GET['to_date'] != ''|| $_GET['headnm'] != '' || $_GET['gpname'] != '' || $_GET['subgpname'] != '' || $_GET['type_name'] != '' || $_GET['fullname'] != '' || $_GET['status'] != '' || $_GET['altbsurch'] != ''))
                        {
                            $headname = mysqli_real_escape_string($con, $_GET['headnm']);  
                            $groupname = mysqli_real_escape_string($con, $_GET['gpname']);
                            $subgroupname = mysqli_real_escape_string($con, $_GET['subgpname']);
                            $type_name = mysqli_real_escape_string($con, $_GET['type_name']); 
                            $fullname = mysqli_real_escape_string($con, $_GET['fullname']); 
                            $status = mysqli_real_escape_string($con, $_GET['status']);    
                            $altbsurch = mysqli_real_escape_string($con, $_GET['altbsurch']);
                            $query .= " AND (
                                x.`created_on` LIKE '%" . $altbsurch . "%' OR 
                                x.`created_on` LIKE '%" . $altbsurch . "%' OR
                                y.`headnm` LIKE '%" . $altbsurch . "%' OR
                                g.`groupnm` LIKE '%" . $altbsurch . "%' OR
                                s.`subgrpnm` LIKE '%" . $altbsurch . "%' OR
                                x.`typenm` LIKE '%" . $altbsurch . "%' OR
                                m.`fullname` LIKE '%" . $altbsurch . "%' OR     
                                x.`status` LIKE '%" . $altbsurch . "%' OR 
                                x.`created_by` LIKE '%" . $altbsurch .
                                "%' )";
                            if(isset($_GET['from_date']) && isset($_GET['to_date']) && $_GET['from_date'] != '' && $_GET['to_date'] != ''){
                                $date1 = date("Y-m-d", strtotime($_GET['from_date']));
                                $date2 = date("Y-m-d", strtotime($_GET['to_date']));
                                $dates .= " AND CAST(x.`created_on` AS DATE) >= '$date1' AND CAST(x.`created_on` AS DATE) <= '$date2'";
                            }else {
                                $dates = "";
                            } 
                            if($tabid == '10'){
                                $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_type` x, `mstr_emp` m,`fin_grouping_head` y,`fin_grouping_group` g ,`fin_grouping_subgroup` sfin_grouping_type_hstry_dtls WHERE x.`headid`=y.`id` AND x.`groupid` = g.`id` AND x.`subgrpid` = s.`id` AND `headnm` LIKE '%$headname%' AND `groupnm` LIKE '%$groupname%' AND `subgrpnm` LIKE '%$subgroupname%'  AND `typenm` LIKE '%$type_name%'  AND `fullname` LIKE '%$fullname%' AND x.`status` LIKE '%$status%'  AND x.`created_by`=m.`id` AND x.id = h.parent_id ".$dates." $query ORDER BY x.`id` DESC");
                            }else if($tabid == '6' || $tabid == '4'|| $tabid == '3'|| $tabid == '1'){
                                $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_type` x, `mstr_emp` m,`fin_grouping_head` y,`fin_grouping_group` g ,`fin_grouping_subgroup` sfin_grouping_type_hstry_dtlsWHERE x.`headid`=y.`id` AND x.`groupid` = g.`id` AND x.`subgrpid` = s.`id` AND `headnm` LIKE '%$headname%' AND `groupnm` LIKE '%$groupname%' AND `subgrpnm` LIKE '%$subgroupname%'  AND `typenm` LIKE '%$type_name%'  AND `fullname` LIKE '%$fullname%' AND x.`status` LIKE '%$status%' AND x.`status`='" . $tabid . "' AND x.`created_by`=m.`id` AND x.id = h.parent_id ".$dates."  $query ORDER BY x.`id` ASC");
                            }else{
                                $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_type` x, `mstr_emp` m,`fin_grouping_head` y,`fin_grouping_group` g ,`fin_grouping_subgroup` sfin_grouping_type_hstry_dtlsWHERE x.`headid`=y.`id` AND x.`groupid` = g.`id` AND x.`subgrpid` = s.`id` AND `headnm` LIKE '%$headname%' AND `groupnm` LIKE '%$groupname%' AND `subgrpnm` LIKE '%$subgroupname%'  AND `typenm` LIKE '%$type_name%'  AND `fullname` LIKE '%$fullname%' AND x.`status` LIKE '%$status%' AND x.`created_by`=m.`id` AND x.`headid`=y.`id` AND x.`groupid` = g.`id` AND x.id = h.parent_id ".$dates."  $query ORDER BY x.`id` ASC");
                            }
                        }else{
                            if($tabid == '10'){
                                $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm  FROM `fin_grouping_type` x, `mstr_emp` m,`fin_grouping_head` y,`fin_grouping_group` g ,`fin_grouping_subgroup` s WHERE x.`created_by`=m.`id` AND x.`headid`=y.`id` AND x.`groupid` = g.`id`AND x.`subgrpid` = s.`id`  ORDER BY x.`id` DESC ");
                            }else if($tabid == '4'){    
                                $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,y.headnm,g.groupnm,s.subgrpnm,d.id AS detailsid,e.fullname AS fullname,emp.fullname AS fullname FROM fin_grouping_type AS x LEFT JOIN fin_grouping_type_hstry_dtls AS d ON x.id = d.parent_id LEFT JOIN mstr_emp AS e ON e.id = x.created_by LEFT JOIN mstr_emp AS emp ON emp.id = d.created_by INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id`  WHERE x.status = '4' AND d.created_by ='" . $sessionid . "' GROUP BY id DESC");
                            }else if($tabid == '0' ){
                                $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm FROM `fin_grouping_type` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` WHERE x.status = '2' OR x.status = '0'"); 
                            }else if($tabid == '6' ){
                                $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_type` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` INNER JOIN fin_grouping_type_hstry_dtls h ON x.id = h.parent_id WHERE x.`status`='".$tabid."' AND h.approve_status = '6' ORDER BY x.`id` DESC");
                            }else if($tabid == '3' ){
                                $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_type` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` INNER JOIN fin_grouping_type_hstry_dtls h ON x.id = h.parent_id WHERE x.`status`='".$tabid."' AND h.approve_status = '3' ORDER BY x.`id` DESC");
                            }else if($tabid == '1' ){
                                $result = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm,h.created_by AS history_created_by, h.approve_status FROM `fin_grouping_type` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` INNER JOIN fin_grouping_type_hstry_dtls h ON x.id = h.parent_id WHERE x.`status`='".$tabid."' AND h.approve_status = '1' ORDER BY x.`id` DESC");
                            }else{
                                $result = mysqli_query($con, "SELECT  x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,m.fullname,y.headnm,g.groupnm,s.subgrpnm FROM `fin_grouping_type` x, `mstr_emp` m,`fin_grouping_head` y,`fin_grouping_group` g ,`fin_grouping_subgroup` s WHERE x.`created_by`=m.`id` AND x.`headid`=y.`id` AND x.`groupid` = g.`id` AND x.`subgrpid` = s.`id` AND  x.`status` !='10' ORDER BY x.`id` DESC ");
                            }
                        }

                        $total_results = mysqli_num_rows($result);
                        if ($total_results == 0) // Set For Record Not Found 
                        {
                            $Error_message = "NO RECORDS FOUND.";
                        }
                        $i = 1;

                        while ($fetch = mysqli_fetch_object($result)) {
                            $statusText = isset($statusMapping[$fetch->status]) ? $statusMapping[$fetch->status] : 'Unknown';
                            $statusClass = 'status-' . $fetch->status;
                            $refid = $fetch->id;
                            $url = "finance/grouping/mngtype.php";
                            $menuid = getMenuById($con, $url);  
                            $fetch->typenm;
                            $stat = $fetch->status;
                            $stage_no = $fetch->stage_no;
                            $dt = $fetch->created_on;
                            $datefomat = getdateformat($con); //D-M-Y
                            $dts = date($datefomat, strtotime($dt));
                            $table = "fin_grouping_type_hstry_dtls";
                            $fieldname = "parent_id";
                            $refcolmn = "approve_status";
                            $empid = $fetch->created_by;
                            $deptid = getdeptid($con, $empid);
                            $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                            if ($stat == 0) {
                                $status = 'Request Raised';
                                $color = 'color:orange';
                            } else {
                                $getfield = "remark";
                                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                $color = 'color:green';
                            }
                            if ($stat == 0 || $stat == 2) {
                                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                $color1 = 'color:Red';
                            } else {
                                $data = statuswithother($con, 'fin_grouping_type_hstry_dtls', 'parent_id', $fetch->id, $stat, 'created_by');
                                $color1 = 'color:Green';
                            }
                    ?>
                    <tr>
                        <?php
                            $approver_values = explode(',', $employeeid);
                            if (in_array($sessionid, $approver_values) && $tabid == 0) {
                                
                                $statusText = isset($statusMapping[$fetch->status]) ? $statusMapping[$fetch->status] : 'Unknown';
                                $statusClass = 'status-' . $fetch->status;
                        ?>
                            <td class="text-center"><?php echo $i; ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->headnm) ? $fetch->headnm : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->groupnm) ? $fetch->groupnm : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->subgrpnm) ? $fetch->subgrpnm : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->typenm) ? $fetch->typenm : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                            <td class="' . $statusClass . '">' . $statusText . '</td>
                            <td class="text-center"><font color="<?php echo $color1; ?>"><?php echo (!empty($data) ? $data : 'Not Available'); ?></font></td>
                        <?php
                            $i++;
                            }else if ($tabid == 3 || $tabid == 4 || $tabid == 6 || $tabid == 1 || $tabid == 10){
                                $statusText = isset($statusMapping[$fetch->status]) ? $statusMapping[$fetch->status] : 'Unknown';
                                $statusClass = 'status-' . $fetch->status;
                        ?>
                            <td class="text-center"><?php echo $i; ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->headnm) ? $fetch->headnm : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->groupnm) ? $fetch->groupnm : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->subgrpnm) ? $fetch->subgrpnm : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->typenm) ? $fetch->typenm : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                            <td class="text-center <?php echo $statusClass; ?>"><?php echo $statusText; ?></td>
                            <td class="text-center"><font color="<?php echo $color1; ?>"><?php echo (!empty($data) ? $data : 'Not Available'); ?></font></td>
                        <?php
                            $i++;
                            }
                        ?>
                    </tr>
                    <?php
                        }
                    ?>
            </table>
        </div>
    </div>
</div>
<?php
    $html = ob_get_contents();
    ob_end_clean();
    //$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
    $mpdf->WriteHTML($html);
    $mpdf->Output('Manage type.pdf', 'D');
    //exit();    
?>