<?php include("../config.php");include('../approvalmatrixfunction.php'); ?>
<?php session_start(); ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- Custom CSS -->
<!-- <link href="../css/startmin.css" rel="stylesheet"> -->
<script>
    $(document).ready(function() {
      $('#spays').DataTable({
        pagingType: "full_numbers",
        // stateSave: true
      }); 
    });
</script>
<div class="table-responsive">
    <table class="table table-striped table-bordered" id="spays">
        <thead>
            <tr class="bg-dark">
                <th>#</th>
                <th>Request No</th>
                <th>Request By</th>
                <th>Request Date</th>
                <th>Request For</th>
                <th>Request Amount</th>
                <th>Amount Type</th>
                <th>Party Name</th>
                <th>Sub-Project</th>
                <th>Order No</th>
                <th>Status</th>
                <th>Operations</th>
            </tr>
        </thead>
        <tbody>
            <?php
                if(isset($_POST['stat']) && isset($_POST['atrg'])) {
                	$stat = mysqli_real_escape_string($con, $_POST['stat']);
                	if ($stat == "pending") {
                		$paystat = "(x.`payreq_status`='0' OR x.`payreq_status`='2')";
                	}else {
                		$paystat = "(x.`payreq_status`='4')";
                	}
                	$atrg = mysqli_real_escape_string($con, $_POST['atrg']);
                    $url = 'finance/payapproval_vendor.php';
                    $menuid = getMenuById($con,$url);
                    $sql = "select s.`id` as mainparentid,s.`menu_id` as menuid,m.`id` as detailstableid,m.stage_no as stage_no,d.`id` as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '".$_SESSION[ERP_SESS_ID]."'";
                	$res = mysqli_query($con, $sql);
                    $stage_details = mysqli_fetch_object($res);
                    $stage_no = $stage_details->stage_no;
                    if($stage_no != 0){
                        $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE $paystat AND x.`request_for`='Vendor'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` ASC";
                    }else{
                        $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE $paystat AND x.`request_for`='Vendor'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` ASC";
                    }
                    
                    $res2 = mysqli_query($con, $sql2);
                	if (mysqli_num_rows($res2) > 0 && mysqli_num_rows($res) > 0) {
                		$i = 1;
                		while ($row = mysqli_fetch_object($res2)) {
                ?>
            <tr>
                <td style="vertical-align: middle;"><?php echo $i; ?></td>
                <td style="vertical-align: middle;">
                    <?php 
                        if ($row->is_multiple_prnum == 0) {
                        	echo $row->pr_num;
                        }
                        else {
                        	$prnums = explode('#', $row->pr_num);
                        	foreach ($prnums as $key => $value) {
                        		echo "<li>".$value."</li>";
                        	}
                        }
                        ?>
                </td>
                <td style="vertical-align: middle;">
                    <?php 
                        $rbid = $row->payreq_by_id;
                        $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$rbid'");
                        $empnm = mysqli_fetch_object($empqr);
                        echo $empnm->fullname;
                        ?>
                </td>
                <td style="vertical-align: middle;"><?php echo $row->payreq_dt; ?></td>
                <td style="vertical-align: middle;"><?php echo $row->request_for; ?></td>
                <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?></td>
                <td style="vertical-align: middle;"><?php echo $row->amt_type; ?></td>
                <td style="vertical-align: middle;">
                    <?php 
                        $partynm = $row->party_name;
                        if ($row->request_for == "Vendor") {
                        	$getpnm = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `id`='$partynm'");
                        	$pnm = mysqli_fetch_object($getpnm);
                        	echo $pnm->vendor_name;
                        }
                        ?>
                </td>
                <td style="vertical-align: middle;">
                    <?php 
                        $spnmid = $row->sub_prj;
                        $getspnm = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`='$spnmid'");
                        $spnm = mysqli_fetch_object($getspnm);
                        echo $spnm->spname;
                        ?>
                </td>
                <td style="vertical-align: middle;"><?php echo $row->order_num; ?></td>
                <td style="font-weight: bolder; vertical-align: middle;">
                    <?php
                        $stat = $row->payreq_status;
                        $url = 'finance/payapproval_vendor.php';
                        $menuid = getMenuById($con,$url);//provide menu id
                        $currentapprovalstage = $row->current_aprvl_stage;
                        $totalapprovalstage = $row->total_aprv_stage;
                        $nextapprovalstage = $row->nxt_aprvl_stage;
                        $array =  payliststatus($con,$menuid,$request, $stat,$currentapprovalstage,$totalapprovalstage,$nextapprovalstage);
                        $status = $array[0];
                        $color = $array[1];?>
                    <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                </td>
                <td style="vertical-align: middle;">
                    <a href="vwpayrequest.php?id=<?php echo $row->pay_request_id; ?>&reqid=<?php echo $row->id; ?>&stage_no=<?php echo $stage_no;?>" class="btn btn-primary btn-xs text-decoration-none"><b>Review</b></a>
                </td>
            </tr>
            <?php $i++; } } else { ?>
            <tr align='center'>
                <td colspan="14">No Records Found</td>
            </tr>
            <?php } } ?>
        </tbody>
    </table>
</div>