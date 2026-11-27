<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
$emp_id = mysqli_real_escape_string($con,$_POST['emp_id']);
// for 2nd stage approval by dept head start
$aprvr_dept_qry = mysqli_query($con,"SELECT department_id FROM hr_employee_service_register WHERE `emp_name`='$emp_id'");
$aprvr_dept_id = mysqli_fetch_object($aprvr_dept_qry);
// for 2nd stage approval by dept head end

$aprvl_matrix = mysqli_query($con,"SELECT  * FROM asset_approval_matrix WHERE `aprv_form`='Stock Assignment'");
$aprvl_matrix_first_aprvr = mysqli_fetch_object($aprvl_matrix);

$output = array();
// For hr (previous)
// For Manoranjn sir (now)

if ($emp_id == $aprvl_matrix_first_aprvr->frstgemp) {
    $pend_data_qry = "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id AND y.assaign_to = k.id  AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial UNION (SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id <> 0 AND k.mstr_ref_id = z.ref_id AND y.assaign_to = k.id  AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial)";
    $pend_data_row = mysqli_query($con,$pend_data_qry);
    
    while ($pending_all_data = mysqli_fetch_object($pend_data_row)) {
        $output[] = $pending_all_data;
    }
    

}
if ($emp_id == '55') {
    $pend_data_qry = "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id AND y.assaign_to = k.id  AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial UNION (SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id <> 0 AND k.mstr_ref_id = z.ref_id AND y.assaign_to = k.id  AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial)";
    $pend_data_row = mysqli_query($con,$pend_data_qry);
    
    while ($pending_all_data = mysqli_fetch_object($pend_data_row)) {
        $output[] = $pending_all_data;
    }
    

}


// Not required
// else {
//     // For Sibun sir 2nd stage approval
    
//      $pend_data_qry = "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id AND y.assaign_to = k.id  AND  x.auto_serial = y.asset_no AND y.status = '4' GROUP BY x.auto_serial UNION (SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id <> 0 AND k.mstr_ref_id = z.ref_id AND y.assaign_to = k.id  AND  x.auto_serial = y.asset_no AND y.status = '4' GROUP BY x.auto_serial)";
//     $pend_data_row = mysqli_query($con,$pend_data_qry);
//     while ($pending_all_data = mysqli_fetch_object($pend_data_row)) {
//         $output[] = $pending_all_data;
//     }
// }
// else {
//     // For Dept head for 2nd stage approval
    
//      $pend_data_qry = "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id AND y.assaign_to = k.id AND z.department_id='$aprvr_dept_id->department_id' AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial UNION (SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id <> 0 AND k.mstr_ref_id = z.ref_id AND y.assaign_to = k.id AND z.department_id='$aprvr_dept_id->department_id' AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial)";
//     $pend_data_row = mysqli_query($con,$pend_data_qry);
//     while ($pending_all_data = mysqli_fetch_object($pend_data_row)) {
//         $output[] = $pending_all_data;
//     }
// }
 echo json_encode($output);

?>