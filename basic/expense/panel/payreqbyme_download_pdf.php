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
            <h2 colspan="12" align="center">Payment Request By Me List Details</h2>
        </div>');
    $mpdf->SetHTMLFooter('
        <div style="text-align: center;">
            Page {PAGENO} of {nbpg}
        </div>');

    $tabid = $_GET['id'];
    $sessionid = $_GET['empid'];
    $url = "expense/panel/payreqbyme.php";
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
                        <th class="text-center" >Sl No.</th>
                        <th class="text-center" >Request No.</th>
                        <th class="text-center" >Request By.</th>
                        <th class="text-center" >Request for.</th>
                        <th class="text-center" >Total amount</th>
                        <th class="text-center" >Purpose</th>
                        <th class="text-center" >Organisation</th>
                        <th class="text-center" >Request Date</th>
                        <th class="text-center" >Approval Status</th>
                        <th class="text-center" >Approval Status Details</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th class="text-center" >Sl No.</th>
                        <th class="text-center" >Request No.</th>
                        <th class="text-center" >Request By.</th>
                        <th class="text-center" >Request for.</th>
                        <th class="text-center" >Total amount</th>
                        <th class="text-center" >Purpose</th>
                        <th class="text-center" >Organisation</th>
                        <th class="text-center" >Request Date</th>
                        <th class="text-center" >Approval Status</th>
                        <th class="text-center" >Approval Status Details</th>
                    </tr>
                    <?php
                        if (($_GET['from_date'] != '' || $_GET['to_date'] != '' || $_GET['rqst_fr'] != '' || $_GET['rqst_by'] != '' || $_GET['req_no'] != '' || $_GET['searchTamnt'] != '' || $_GET['orgname'] != '' || $_GET['status'] != '' ||$_GET['purpose'] != '' || $_GET['altbsurch'] != ''))
                        {
                            $rqst_fr = mysqli_real_escape_string($con, $_GET['rqst_fr']);   
                            $rqst_by = mysqli_real_escape_string($con, $_GET['rqst_by']);     
                            $rqst_no = mysqli_real_escape_string($con, $_GET['req_no']);    
                            $total_amount = mysqli_real_escape_string($con, $_GET['searchTamnt']);
                            $org_name = mysqli_real_escape_string($con, $_GET['orgname']);
                            $purpose = mysqli_real_escape_string($con, $_GET['purpose']);
                            $status = mysqli_real_escape_string($con, $_GET['status']);
                            $altbsurch = mysqli_real_escape_string($con, $_GET['altbsurch']);
                            $query .= " AND (
                                x.created_on LIKE '%" . $altbsurch . "%' OR
                                x.created_on LIKE '%" . $altbsurch . "%' OR
                                x.req_for LIKE '%" . $altbsurch . "%' OR
                                x.total_amount LIKE '%" . $altbsurch . "%' OR    
                                o.organisation LIKE '%" . $altbsurch . "%' OR  
                                x.is_approve_show LIKE '%" . $altbsurch . "%' OR    
                                x.purpose LIKE '%" . $altbsurch . "%' OR
                                x.req_no LIKE '%" . $altbsurch . "%' OR
                                x.req_by LIKE '%" . $altbsurch . "%'
                            )";
                            if(isset($_GET['from_date']) && isset($_GET['to_date']) && $_GET['from_date'] != '' && $_GET['to_date'] != ''){
                                $date1 = date("Y-m-d", strtotime($_GET['from_date']));
                                $date2 = date("Y-m-d", strtotime($_GET['to_date']));
                                $dates .= " AND CAST(x.`created_on` AS DATE) >= '$date1' AND CAST(x.`created_on` AS DATE) <= '$date2'";
                            }else {
                                $dates = "";
                            }  
                            if($tabid == '10'){  
                                $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,y.fullname,o.`organisation` FROM `exp_payment_request` x, `mstr_emp` y,prj_organisation o  WHERE `req_for` LIKE '%$rqst_fr%'  AND `req_by` LIKE '%$rqst_by%' AND `req_no` LIKE '%$rqst_no%' AND `purpose` LIKE '%$purpose%' AND `total_amount` LIKE '%$total_amount%' AND x.`is_approve_show` LIKE '%$status%' AND x.`prj_org_id` LIKE '%$org_name%'  AND x.`req_for`=y.`id` AND x.`prj_org_id`=o.`id`  ".$dates."  AND x.`is_approve_show` !='10' AND x.`req_by`= '" . $sessionid . "' $query ORDER BY x.`id` DESC"); 
                            }else if($tabid == '6' || $tabid == '4'|| $tabid == '3'|| $tabid == '1' ){
                                $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,y.fullname,o.`organisation` FROM `exp_payment_request` x, `mstr_emp` y,prj_organisation o   WHERE `req_for` LIKE '%$rqst_fr%'  AND `req_by` LIKE '%$rqst_by%' AND `req_no` LIKE '%$rqst_no%' AND `purpose` LIKE '%$purpose%' AND `total_amount` LIKE '%$total_amount%' AND x.`is_approve_show` LIKE '%$status%' AND x.`prj_org_id` LIKE '%$org_name%'  AND x.`req_for`=y.`id` AND x.`prj_org_id`=o.`id` ".$dates." AND x.`is_approve_show`='".$tabid."'  AND x.`req_by`= '" . $sessionid . "'  $query ORDER BY x.`id` DESC");
                            }else{
                                $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,y.fullname,o.`organisation` FROM `exp_payment_request` x, `mstr_emp` y,prj_organisation o   WHERE `req_for` LIKE '%$rqst_fr%'  AND `req_by` LIKE '%$rqst_by%' AND `req_no` LIKE '%$rqst_no%' AND `purpose` LIKE '%$purpose%' AND `total_amount` LIKE '%$total_amount%' AND x.`is_approve_show` LIKE '%$status%' AND x.`prj_org_id` LIKE '%$org_name%'  AND x.`req_for`=y.`id` AND x.`prj_org_id`=o.`id` AND x.`req_by`= '" . $sessionid . "' ".$dates."  $query ORDER BY x.`id` DESC");
                            }
                        }else{
                            if($tabid == '10'){
                                $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.sub_project_id,x.`project_id`,x.`created_by`, a.`fullname`, b.`pname`,o.`organisation` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b,prj_organisation o WHERE x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`prj_org_id` = o.`id` AND x.`req_by`= '" . $sessionid . "' ORDER BY x.id DESC  ");
                            }else if($tabid == '4'){    
                                $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.sub_project_id,x.stg_count_progrs,x.prj_org_id,x.`project_id`,x.`created_by`,o.`organisation`,d.id AS detailsid,e.fullname AS fullname,emp.fullname AS fullname FROM exp_payment_request AS x LEFT JOIN exp_pyrq_aprvl_rcrd AS d ON x.id = d.exp_pyrq_id LEFT JOIN mstr_emp AS e ON e.id = x.created_by LEFT JOIN mstr_emp AS emp ON emp.id = d.aprvr_id  INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id`  WHERE x.is_approve_show = '4' AND d.aprvr_id  ='" . $sessionid . "' GROUP BY x.id DESC");
                            }else if($tabid == '0' ){
                                $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.`prj_org_id`, a.`fullname`, b.`pname`,o.`organisation` FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_by` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE (x.is_approve_show = '2' OR x.is_approve_show = '0')");       
                            }else if($tabid == '6' ){
                                $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.`prj_org_id`,x.sub_project_id,x.`project_id`,x.`created_by`, a.`fullname`, b.`pname`,o.`organisation` FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE x.`is_approve_show` = '6' AND x.`created_by`= '" . $sessionid . "' AND x.`req_by`= '" . $sessionid . "' ORDER BY x.`id` DESC");
                            }else if($tabid == '3' ){
                                $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.`prj_org_id`,x.sub_project_id,x.`project_id`,x.`created_by`, a.`fullname`, b.`pname`,o.`organisation` FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE x.`is_approve_show` = '3' AND x.`req_by`= '" . $sessionid . "' ORDER BY x.`id` DESC");
                            }else if($tabid == '1' ){
                                $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.`prj_org_id`,x.sub_project_id,x.`project_id`,x.`created_by`, a.`fullname`, b.`pname`,o.`organisation` FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE x.`is_approve_show` = '1' AND x.`req_by`= '" . $sessionid . "' ORDER BY x.`id` DESC");
                            }else{
                                $result = mysqli_query($con, "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.stg_count_progrs,x.prj_org_id,x.sub_project_id,x.`project_id`,x.`created_by`, a.`fullname`, b.`pname`,o.`organisation` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b,prj_organisation o WHERE x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`prj_org_id` = o.`id`  AND  x.`is_approve_show` !='10' AND x.`req_by`= '" . $sessionid . "' ORDER BY x.`id` DESC ");
                            }
                        }

                        $total_results = mysqli_num_rows($result);
                        if ($total_results == 0) // Set For Record Not Found 
                        {
                            $Error_message = "NO RECORDS FOUND.";
                        }
                        $i = 1;

                        while ($fetch = mysqli_fetch_object($result)) {
                            $statusText = isset($statusMapping[$fetch->is_approve_show]) ? $statusMapping[$fetch->is_approve_show] : 'Unknown';
                            $statusClass = 'status-' . $fetch->is_approve_show;
                            $req_by = $fetch->req_by;
                            $sqlqwerty = mysqli_query($con, "SELECT x.`req_by`, a.`fullname` FROM `exp_payment_request` x, `mstr_emp` a WHERE x.req_by = a.id AND x.req_by ='$req_by'");
                            $fetchqwerty = mysqli_fetch_object($sqlqwerty); 
                        
                            if ($fetchqwerty) {
                                $requesterFullname = $fetchqwerty->fullname;
                            } 
                            $refid = $fetch->id;
                            $url = "expense/panel/payreqbyme.php";
                            $menuid = getMenuById($con, $url);  
                            $fetch->subtypenm;
                            $stat = $fetch->is_approve_show;  
                            $stage_no = $fetch->stg_count_progrs; 
                            $projectid= $fetch->project_id;
                            $subprjectid= $fetch->sub_project_id;
                            $requestamt = $fetch->total_amount;
                            $dt = $fetch->created_on;
                            $datefomat = getdateformat($con); //D-M-Y
                            $dts = date($datefomat, strtotime($dt));
                            $table = "exp_pyrq_aprvl_rcrd ";
                            $fieldname = "exp_pyrq_id";
                            $refcolmn = "approve_status";
                            $empid = $fetch->created_by;
                            $deptid = getdeptid($con, $empid);
                            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                            if ($stat == 0) {
                                $status = 'Request Raised';
                                $color = 'color:orange';
                            } else {
                                $getfield = "action";
                                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                $color = 'color:green';
                            }
                            if ($stat == 0 || $stat == 2) {
                                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                                $color1 = 'color:Red';
                            } else {
                                $data = statuswithother($con, 'exp_pyrq_aprvl_rcrd ', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
                                $color1 = 'color:Green';
                            }
                    ?>
                    <tr>
                        <?php
                            $approver_values = explode(',', $employeeid);
                            if (in_array($sessionid, $approver_values) && $tabid == 0) {
                                
                                $statusText = isset($statusMapping[$fetch->is_approve_show]) ? $statusMapping[$fetch->is_approve_show] : 'Unknown';
                                $statusClass = 'status-' . $fetch->is_approve_show;
                        ?>
                            <td class="text-center"><?php echo $i; ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->req_no) ? $fetch->req_no : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($requesterFullname) ? $requesterFullname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->total_amount) ? $fetch->total_amount : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->purpose) ? $fetch->purpose : 'Not Available'); ?></td>    
                            <td class="text-center"><?php echo (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                            <td class="text-center <?php echo $statusClass; ?>"><?php echo $statusText; ?></td>
                            <td class="text-center"><font color="<?php echo $color1; ?>"><?php echo (!empty($data) ? $data : 'Not Available'); ?></font></td>
                        <?php
                            $i++;
                            }else if ($tabid == 3 || $tabid == 4 || $tabid == 6 || $tabid == 1 || $tabid == 10){
                                $statusText = isset($statusMapping[$fetch->is_approve_show]) ? $statusMapping[$fetch->is_approve_show] : 'Unknown';
                                $statusClass = 'status-' . $fetch->is_approve_show;
                        ?>
                            <td class="text-center"><?php echo $i; ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->req_no) ? $fetch->req_no : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($requesterFullname) ? $requesterFullname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->total_amount) ? $fetch->total_amount : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->purpose) ? $fetch->purpose : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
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
    $mpdf->Output('Payment requestbyme.pdf', 'D');
    //exit();    
?>