<?php
	require_once('../../config.php');
	require_once('../../auth.php');
    include_once('../../workflownotif.php');
    include('../../approvalmatrixfunction.php');

if (isset($_POST['action'])) {
	$action = $_POST['action'];
}


if ($action=='fetch_list_of_deduction') {

	$empNames = $_POST['empNames'];
	if($empNames!='0'){
		$empNamesVls=" AND l.fullname LIKE '%$empNames%'";
	}else{
		$empNamesVls='';
	}
	$organisation = $_POST['org_id'];
    $my_details = $_POST['mon_yr'];
    $location = $_POST['loc_id'];
    $ddoc_type = $_POST['ddoc_type'];


    $chkrow = mysqli_query($con, "SELECT * FROM hr_monthly_deduction_test WHERE org_id = '$organisation' AND month = '$my_details' AND loc_id = '$location' AND deduction_id = '$ddoc_type' LIMIT 1");

    $result = '';
    if ($num_rows = mysqli_num_rows($chkrow)) {
        if ($num_rows > 0) {
            echo '<tr><td colspan="7" style="text-align:center;font-weight:bold;">NO RECORDS FOUND</td></tr>';
        }
    } else {
        $res = mysqli_query($con, "SELECT m.month, m.org_nm, m.loc_id, m.status,n.unique_id,n.emp_id FROM hr_employee_salary_processing m ,hr_employee_salary_report n WHERE m.month = '$my_details' AND m.org_nm = '$organisation' AND m.loc_id = '$location' AND m.status<>'1' AND m.id = n.unique_id");
        if(mysqli_num_rows($res) > 0){
            $result = mysqli_query($con, "SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname AS name,l.id AS empId, m.month, m.org_nm, m.loc_id, m.status,n.unique_id,n.emp_id FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k, mstr_emp l,hr_employee_salary_processing m ,hr_employee_salary_report n WHERE (x.ref_id = 0 AND x.emp_name = l.id AND l.status<>'2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$organisation' AND x.location_id = '$location' $empNamesVls AND m.month = '$my_details' AND m.org_nm = '$organisation' AND m.loc_id = '$location' AND m.status<>'1' AND m.id = n.unique_id AND x.emp_name = n.emp_id) UNION (SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname AS name,l.id AS empId, m.month, m.org_nm, m.loc_id, m.status,n.unique_id,n.emp_id FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k, mstr_emp l, hr_employee_salary_processing m ,hr_employee_salary_report n WHERE x.ref_id <> 0 AND l.mstr_ref_id = x.ref_id AND l.status<>'2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$organisation' AND x.location_id = '$location' $empNamesVls AND m.month = '$my_details' AND m.org_nm = '$organisation' AND m.loc_id = '$location' AND m.status<>'1' AND m.id = n.unique_id AND x.emp_name = n.emp_id) ORDER BY name ASC");
        }else{
            $result = mysqli_query($con, "SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname AS name,l.id AS empId FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k, mstr_emp l WHERE x.ref_id = 0 AND x.emp_name = l.id AND l.status<>'2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$organisation' AND x.location_id = '$location' $empNamesVls UNION (SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname AS name,l.id AS empId FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k, mstr_emp l WHERE x.ref_id <> 0 AND l.mstr_ref_id = x.ref_id AND l.status<>'2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$organisation' AND x.location_id = '$location' $empNamesVls) ORDER BY name ASC");
        }
        $total_results = mysqli_num_rows($result);
        if ($total_results == 0) // Set For Record Not Found
        {
            echo '<tr><td colspan="7" style="text-align:center;font-weight:bold;">NO RECORDS FOUND</td></tr>';
        }else{
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {
?>

    <tr>
        <td>

			<input type="hidden" name="my_details" class="form-check-input" value="<?php echo $_POST['mon_yr'];?>">
            <input type="hidden" name="deduction_type" class="form-check-input" value="<?php echo $_POST['ddoc_type'];?>">
			<input type="hidden" name="dept_id[<?php echo $fetch->id; ?>]" class="form-check-input" value="<?php echo $fetch->department_id;  ?>">
            <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $fetch->location_id;  ?>">
            <input type="hidden" name="loc_type[<?php echo $fetch->id; ?>]" class="form-check-input" value="<?php echo $fetch->loc_type;  ?>">
            <input type="hidden" name="org_id" class="form-check-input" value="<?php echo $fetch->org_nm; ?>" >

			<input type="checkbox" class="ddCheck" name="ddCheckVls[<?php echo $fetch->id; ?>]" id="listId_<?=$i?>" value="<?php echo $fetch->id; ?>" onclick="allCheckFn(<?=$i?>,'dd'), saveIdsVls(<?=$i;?>, <?=$fetch->id;?>,'dd')"> &#x00A0;
        </td>
        <td><?php echo $i; ?></td>
        <td id="ddempId_<?=$i;?>"><?php
            if ($fetch->ref_id != 0) {
                echo $fetch->emp_name;
            } else {
                $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->emp_name'");
                $ftchnmres = mysqli_fetch_object($ftchnmqry);
                echo $ftchnmres->fullname;
            }
            ?>
        </td>
        <td id="dddeptId<?=$i;?>"><?php echo $fetch->dept_name;  ?></td>
        <td id="ddlctnid<?=$i;?>"><?php echo $fetch->lname;  ?></td>
        <td id="ddlctntypeid<?=$i;?>"><?php echo $fetch->loc_type;  ?></td>
        <td>
            <input type="text" id="ddraiseamount<?=$i;?>" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only" name="raisea[<?php echo $fetch->id; ?>]" class="form-check-input">
            <br><span id="inputError_<?=$i;?>" style="color:red;"></span>
        </td>
    </tr>

<?php
		$i++;
		}
	   }
	}

}

if ($action=='fetch_data_of_deduction') {

	$empNames = $_POST['empNames'];
	if($empNames!='0'){
		$empNamesVls=" AND l.fullname LIKE '%$empNames%'";
	}else{
		$empNamesVls='';
	}
	$organisation = $_POST['org_id'];
    $my_details = $_POST['mon_yr'];
    $location = $_POST['loc_id'];
    $ddoc_type = $_POST['ddoc_type'];

    $year = date('Y', strtotime($my_details));
    $month = date('F', strtotime($my_details));
    $fetch_org = mysqli_query($con, "SELECT x.organisation, y.lname FROM prj_organisation x, hr_location y WHERE x.id='$org' AND y.id='$loc'");
    $org_result = mysqli_fetch_object($fetch_org);

    $chkrow = mysqli_query($con, "SELECT * FROM hr_monthly_deduction_test WHERE org_id = '$organisation' AND month = '$my_details' AND loc_id = '$location' AND deduction_id = '$ddoc_type' LIMIT 1");
    $result = '';
    if ($num_rows = mysqli_num_rows($chkrow)) {
        if ($num_rows > 0) {
            echo '<tr><td colspan="7" style="text-align:center;font-weight:bold;">NO RECORDS FOUND</td></tr>';
        }
    } else {
        $res = mysqli_query($con, "SELECT m.month, m.org_nm, m.loc_id, m.status,n.unique_id,n.emp_id FROM hr_employee_salary_processing m ,hr_employee_salary_report n WHERE m.month = '$my_details' AND m.org_nm = '$organisation' AND m.loc_id = '$location' AND m.status<>'1' AND m.id = n.unique_id");
        if(mysqli_num_rows($res) > 0){
            $result = mysqli_query($con, "SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname AS name,l.id AS empId, m.month, m.org_nm, m.loc_id, m.status,n.unique_id,n.emp_id FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k, mstr_emp l,hr_employee_salary_processing m ,hr_employee_salary_report n WHERE (x.ref_id = 0 AND x.emp_name = l.id AND l.status<>'2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$organisation' AND x.location_id = '$location' $empNamesVls AND m.month = '$my_details' AND m.org_nm = '$organisation' AND m.loc_id = '$location' AND m.status<>'1' AND m.id = n.unique_id AND x.emp_name = n.emp_id) UNION (SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname AS name,l.id AS empId, m.month, m.org_nm, m.loc_id, m.status,n.unique_id,n.emp_id FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k, mstr_emp l, hr_employee_salary_processing m ,hr_employee_salary_report n WHERE x.ref_id <> 0 AND l.mstr_ref_id = x.ref_id AND l.status<>'2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$organisation' AND x.location_id = '$location' $empNamesVls AND m.month = '$my_details' AND m.org_nm = '$organisation' AND m.loc_id = '$location' AND m.status<>'1' AND m.id = n.unique_id AND x.emp_name = n.emp_id) ORDER BY name ASC");
        }else{
            $result = mysqli_query($con, "SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname AS name,l.id AS empId FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k, mstr_emp l WHERE x.ref_id = 0 AND x.emp_name = l.id AND l.status<>'2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$organisation' AND x.location_id = '$location' $empNamesVls UNION (SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname AS name,l.id AS empId FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k, mstr_emp l WHERE x.ref_id <> 0 AND l.mstr_ref_id = x.ref_id AND l.status<>'2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$organisation' AND x.location_id = '$location' $empNamesVls) ORDER BY name ASC");
        }

        $total_results = mysqli_num_rows($result);
        if ($total_results == 0) // Set For Record Not Found
        {
            $Error_message = "NO RECORDS FOUND.";
        }
        $i = 1;
        $res = [];
        while ($fetch = mysqli_fetch_object($result)) {
        	$res[] = ['ids'=>$fetch->id,'location'=>$fetch->lname,'organisation'=>$fetch->organisation,'years'=>$year,'months'=>$month];
			$i++;
		}
	}
	echo json_encode($res);

}



if ($action=='store_data_of_deduction') {
        if (isset($_POST['ddCheckVls'])) {
            $ip_address = $_SERVER['REMOTE_ADDR'];
            $unique_id = $_POST['deduction_type'] . '-' . $_POST['my_details'] . '-' . $_POST['org_id'] . '-' . $_POST['loc_id'];
            $created_on = date('Y-m-d H:i:s');
            $raise_prsn = $_SESSION['ERP_SESS_ID'];
            $raise_msg = mysqli_real_escape_string($con, $_POST['message']);
            $loc_id = $_POST['loc_id'];
            $org_id = $_POST['org_id'];
            $ddct_id = $_POST['deduction_type'];
            $my_details = $_POST['my_details'];

            $ddctndtlentry = mysqli_query($con, "INSERT INTO `hr_monthly_deduction_test` (`uniqueid`, `loc_id`, `org_id`, `deduction_id`, `month`, `created_on`, `raise_prsn`,`approval_status`,`approval_stage`,`status`) VALUES('$unique_id','$loc_id','$org_id','$ddct_id','$my_details','$created_on','$raise_prsn','0','0','1')");
  			$last_ins_id = mysqli_insert_id($con);

            if($ddctndtlentry){

                $ddctnapvdtlhstry = mysqli_query($con, "INSERT INTO `hr_deduction_history` (`dedctn_id`, `raise_prsn`,`approval_status`,`approval_stage`, `stage_remark`, `message`, `created_on`, `status`, `ip_address`) VALUES('$unique_id','$raise_prsn','0','0','Raised','$raise_msg','$created_on','1','$ip_address')");
                if ($ddctnapvdtlhstry) {
                   echo 'Data submitted successfully';
                }else{
                   echo mysqli_error($con);
                }

            }

            foreach ($_REQUEST["ddCheckVls"] as $updatekey => $value) {
                $row_id = $_REQUEST['ddCheckVls'][$updatekey];

                $dept_id = $_REQUEST['dept_id'][$updatekey];

                $my_details = mysqli_real_escape_string($con, $_POST['my_details']);
                $amount = $_REQUEST['raisea'][$updatekey];
                $created_on = date('Y-m-d H:i:s');
                $rchk_amount = '';
                $raise_prsn = $_SESSION['ERP_SESS_ID'];

                $raise_msg = mysqli_real_escape_string($con, $_POST['message']);
                $update_on = '';
                $update_prsn = '';
                $rchk_prsn = '';
                $rchk_req_time = '';
                $rchk_msg = '';
                $appr_time = '';
                $appr_prsn = '';
                $appr_msg = '';
                $rchked_prsn = '';
                $rchked_time = '';
                $appr_amount = '';

                $addrow = mysqli_query($con, "INSERT INTO `hr_monthly_deduction_list_test` (`uniqueid`,`emp_srvc_reg_id`, `dept_id`,  `amount`,`rchk_amount`,`verified_amount`, `created_on`,`status`) VALUES('$unique_id','$row_id','$dept_id','$amount', '0', '0','$created_on', '1')");

            }

       $created_on = date('Y-m-d H:i:s');
       $sessionid      = $_SESSION['ERP_SESS_ID'];
       $url = 'hr/deduction_new/mng_deduction_statement.php';
       $menuid = getMenuById($con, $url);
       $stage_no = 0;
       $status = 0;
       $qry = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '$raise_prsn'");
       $fetch = mysqli_fetch_object($qry);
       $created_by = $fetch->fullname;
       $deptid = getdeptid($con, $raise_prsn);
       $apprvrqry = mysqli_fetch_object(mysqli_query($con, "SELECT raise_prsn FROM hr_monthly_deduction_test WHERE id = '$last_ins_id'"));
       $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$apprvrqry->raise_prsn);
       $notificationmsg = "New Deduction is Created  by :  " . $created_by . " and pending for Approval in your side. ";
       //notification msg
       saveNotice($con, $last_ins_id,"Other Deduction", '', "hr/deduction_new/manage_deduction.php", '', $notificationmsg, $reciever, $sessionid, $created_on);

            if ($_GET['flw_id'] == 'papp') {
                echo "<script>window.location.href='../approvals/pendingapprovals.php';</script>";
            } else {
                echo "<script>.location.href='mng_deduction_statement.php';</script>";
            }
        }
        else {
            $echomsg = 'Please select atleast one row.';
        }
}

?>