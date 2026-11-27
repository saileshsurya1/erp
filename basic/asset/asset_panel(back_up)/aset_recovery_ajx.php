<?php 
require_once('../../auth.php'); 
require_once('../../config.php'); 
$emp_id = mysqli_real_escape_string($con,$_POST['emp_id']);

// for 2nd stage approval by dept head start
$aprvr_dept_qry = mysqli_query($con,"SELECT department_id,dept_head FROM hr_employee_service_register WHERE `emp_name`='$emp_id'");
$aprvr_dept_id = mysqli_fetch_object($aprvr_dept_qry);
// for 2nd stage approval by dept head end

// SELECT x.*,y.*,z.fullname From aset_stock_entry x,aset_recovery y, mstr_emp z WHERE x.auto_serial = y.asset_no  AND y.recovered_from = z.id

$aprvl_matrix = mysqli_query($con,"SELECT  * FROM asset_approval_matrix WHERE `aprv_form`='Recovery'");
$aprvl_matrix_first_aprvr = mysqli_fetch_object($aprvl_matrix);

$output = array();
if ($emp_id == $aprvl_matrix_first_aprvr->scstgemp) {
    $pend_data_qry = "SELECT x.*,x.id as xid, y.*, y.id as yid,k.fullname FROM aset_stock_entry  x, aset_recovery y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id AND  x.auto_serial = y.asset_no AND y.recovered_from = k.id AND y.status = '2' GROUP BY x.auto_serial UNION (SELECT x.*,x.id as xid, y.*, y.id as yid,k.fullname FROM aset_stock_entry  x, aset_recovery y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id <> 0 AND k.mstr_ref_id = z.ref_id AND  x.auto_serial = y.asset_no AND y.recovered_from = k.id AND y.status = '2' GROUP BY x.auto_serial)";
    // echo $pend_data_qry;
    $pend_data_row = mysqli_query($con,$pend_data_qry);
    
    while ($pending_all_data = mysqli_fetch_object($pend_data_row)) {
        $output[] = $pending_all_data;
    }
    

}elseif($aprvr_dept_id->dept_head == $emp_id) {
    
    $pend_data_qry = "SELECT x.*,x.id as xid, y.*, y.id as yid,k.fullname FROM aset_stock_entry  x, aset_recovery y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id AND y.recovered_from = k.id AND z.department_id='$aprvr_dept_id->department_id' AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial UNION (SELECT x.*,x.id as xid, y.*, y.id as yid,k.fullname FROM aset_stock_entry  x, aset_recovery y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id <> 0 AND k.mstr_ref_id = z.ref_id AND y.recovered_from = k.id AND z.department_id='$aprvr_dept_id->department_id' AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial)";
    // echo $pend_data_qry;
    $pend_data_row = mysqli_query($con,$pend_data_qry);
    while ($pending_all_data = mysqli_fetch_object($pend_data_row)) {
        $output[] = $pending_all_data;
    }
}
 echo json_encode($output);

?>