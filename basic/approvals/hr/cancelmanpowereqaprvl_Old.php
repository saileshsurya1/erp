<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php include('../conditionsformatrix.php'); ?>
<?php require_once('../../approvalmatrixfunction.php'); ?>

<?php include('../functions.php'); ?>


<?php
if(isset($_POST['approvedata1'])){
	$id=$_POST['approve1_id'];

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];

    $unique_id = rand(10000, 99999);
	
    $upqry=mysqli_query($con, "UPDATE hr_manpower_requisition SET aprove_stage = '1' WHERE jrno =".$id);
    $upqrys=mysqli_fetch_object(mysqli_query($con, "SELECT * FROM hr_manpower_requisition WHERE jrno =".$id));

	$query1="INSERT INTO hr_manpowerreq_message (manpwr_id,unique_id,approval_status,massages,created_on,message_by,stage) VALUES ('$id','$unique_id','$upqrys->apprv_status','$message','$created_on','$user_id',1)";
    $sql = mysqli_query($con , $query1);
?>
<script>window.location ='<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php'</script>
<?php
}
	?>
<?php
if(isset($_POST['approvedata'])){
	$id=$_POST['approve_id'];

    $approval = 'Approved';

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];
	
    $upqry=mysqli_query($con, "UPDATE hr_manpower_requisition SET apprv_status = '1' WHERE jrno =".$id);
	$query1="INSERT INTO hr_manpowerreq_message (manpwr_id,massages,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id',2)";
$sql = mysqli_query($con , $query1);
 
if($upqry){

$upqry=mysqli_query($con, "UPDATE hr_manpower_requisition SET is_job_des_added = 'Pending' WHERE jrno=".$id." AND `apprv_status` = '1'"); 
    if($approval == '1'){
    //include_once('telegram/tlgrm_apprv_req.php');
	}
    $msg="Manpower Requisition Request is $approval";
	// header("Location:mngmpwr_approve.php");
    //header("refresh:1;url=mngapproveod.php");
    ?>
<script>window.location ='<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php'</script>
<?php
 }
}
	?>
<?php
if(isset($_POST['rejectdata'])){
	$id=$_POST['reject_id'];

    $approval = 'Cancelled';

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];

	$dept_qry = mysqli_query($con,"SELECT * FROM hr_manpower_requisition WHERE jrno =".$id);
	$dept_ftch = mysqli_fetch_object($dept_qry);
	$status_stage1 = $dept_ftch->aprove_stage; 
	$status_stage = $dept_ftch->apprv_status; 
	if($status_stage1 == ''){
		$stage = 1;
	}else if($status_stage1 == 1){
		$stage = 2;
	}
	
    $upqry=mysqli_query($con, "UPDATE hr_manpower_requisition SET apprv_status = '$approval' WHERE jrno=".$id);
	$query1="INSERT INTO hr_manpowerreq_message (manpwr_id,massages,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id','$stage')";
	$sql = mysqli_query($con , $query1);
if($upqry){

$upqry=mysqli_query($con, "UPDATE hr_manpower_requisition SET is_job_des_added = 'Pending' WHERE jrno=".$id." AND `apprv_status` = 'Approved'"); 
    if($approval == 'Approved'){
    //include_once('telegram/tlgrm_apprv_req.php');
	}
    $msg="Manpower Requisition Request is $approval";
	// header("Location:mngmpwr_approve.php");
    //header("refresh:1;url=mngapproveod.php");
	?>
<script>window.location ='<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php'</script>
	<?php
 }
}
	?>
	<?php
if(isset($_POST['recheckdata'])){
	$id=$_POST['recheck_id'];

    $approval = 'Recheck';

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];

	$dept_qry = mysqli_query($con,"SELECT * FROM hr_manpower_requisition WHERE jrno =".$id);
	$dept_ftch = mysqli_fetch_object($dept_qry);
	$status_stage1 = $dept_ftch->aprove_stage; 
	$status_stage = $dept_ftch->apprv_status; 
	if($status_stage1 == ''){
		$stage = 1;
	}else if($status_stage1 == 1){
		$stage = 2;
	}
	
    $upqry=mysqli_query($con, "UPDATE hr_manpower_requisition SET apprv_status = '$approval' WHERE jrno=".$id);
	$query1="INSERT INTO hr_manpowerreq_message (manpwr_id,massages,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id','$stage')";
	$sql = mysqli_query($con , $query1);
if($upqry){

$upqry=mysqli_query($con, "UPDATE hr_manpower_requisition SET is_job_des_added = 'Pending' WHERE jrno=".$id." AND `apprv_status` = 'Approved'"); 
    if($approval == 'Approved'){
    //include_once('telegram/tlgrm_apprv_req.php');
	}
    $msg="Manpower Requisition Request is $approval";
	// header("Location:mngmpwr_approve.php");
    //header("refresh:1;url=mngapproveod.php");
	?>
<script>window.location ='<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php'</script>
<?php }} ?>



<script>

  $(document).ready(function() {

    $('#telecaller_table').DataTable({

      pagingType: "full_numbers",

      stateSave: true

    });

  });

</script>
<?php session_start(); ?>



<div class="table-responsive">
    <table class="table table-striped table-bordered" id="telecaller_table">
        <thead class="bg-dark">
            <tr>
                <th class="sn sorting slnocol3">Sl No</th>
                <th class="text-center pi sorting jrno3">JR No</th>
                <th class="text-center viewp sorting datecol3">Date</th>
                <th class="invoicenum sorting jrtitle3">Job Title</th>
                <th class="text-center rwqno sorting deptcol3">Department</th>
                <th class="text-center">Job Location</th>
                <th class="text-center platform sorting exprnce3">Experience (In Month)</th>
                <th class="text-center">No. Of Position Required</th>
                <th class="text-center">No. Of Position Filled</th>
                <th class="text-center">Req Status</th>
                <th class="text-center">Recruiter</th>
                <th class="text-center viewp sorting oprtn3">Action</th>
            </tr>
        </thead>

        <tbody id="apprv_list_data_show">
            <?php
                $query3 = mysqli_query($con, "SELECT x.*,z.* FROM `hr_manpower_requisition` x,`manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND (z.`cancel_aprval_status`='0' OR z.`cancel_aprval_status`='2')");
            
                $k = 1;
                while($fetch3 = mysqli_fetch_object($query3)) {
                        $emp_id = $_SESSION['ERP_SESS_ID'];
                        $stage_no = $fetch3->stage_no;
                        $stat = $fetch3->cancel_aprval_status;
                        $url = 'hr/managemanpower_approvallist_new.php';
                        $menuid = getMenuById($con,$url);// provide menu id
                        $dept_id = getdeptid($con,$fetch3->req_meb_id);
                        $prj_id = $subprj_id = $requestamt = '';
                        $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
                        $getapproval=mysqli_fetch_object($approval_sqry);
                        $parent_id = $getapproval->id;
                        $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                        $stage_number = mysqli_num_rows($approval_sqrydtls1);
                        
                        if($stage_number==0){
                            $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                            $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
                            $dtls_emp_type = $getapproval_final->emp_type;
                        }else{
                            $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                            $getapproval_emp=mysqli_fetch_object($approval_emp);
                            $dtls_emp_type = $getapproval_emp->emp_type;
                        }

                        $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$fetch3->req_meb_id);
                        $appr_arr=explode(",",$approvar);
                        if(in_array($emp_id,$appr_arr)){
            ?>
                <tr> 
                    <td class="slnocol3"><?php echo $k; ?></td> 
                    <td class="jrno3"><?php echo $fetch3->jrno; ?></td>
                    <td class="datecol3"> 
                        <?php 
                        $new_date_created_on = date('d-m-y g:i A', strtotime($fetch3->created_on)); echo $new_date_created_on; 
                        ?>  
                    </td>
                    <td class="jrtitle3"><?php echo $fetch3->job_title; ?></td>
                    <td class="deptcol3">
                        <?php
                        $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch3->dept_id);
                        $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                        echo $dept_ftch3->dept_name; 
                        ?>
                    </td>

                    <td class="paygrde3">
                        <?php
                        $query11 = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=".$fetch3->location);
                        $lctn_ftch3 = mysqli_fetch_object($query11);
                        echo $lctn_ftch3->lname; 
                        ?>
                    </td>
                    <td class="exprnce3"><?php echo $fetch3->experience; ?></td>

                    <td class="paygrde3"><?php echo $fetch3->no_of_pos; ?></td>

                    <td class="paygrde3"><?php echo 'n/a'; ?></td>

                    <td class="paygrde3" style="color:green;font-weight:bold;">
                        <?php echo "IN PROGRESS"; ?>
                    </td>
                    <td>
                        <?php 
                        $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch3->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch3->recruiter_id')");
                            $empdtlsm = mysqli_fetch_object($rec); 
                            echo $empdtlsm->name;
                        ?>   
                        </td>
                    <td class="oprtn3 text-center">
                        <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/view_manage_cancel_assignment.php?id=<?php echo $fetch3->manpwr_req_id; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                    </td>
                </tr>
                <?php 
                }
                $k++; 
                } ?>
            </tbody>
    </table>
</div>
                  