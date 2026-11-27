<?php 
ob_start();

class collectionFun{
    public $mysqli;
    public function __construct($con) {
        //=======local========
        // $localhost = 'localhost';
        // $root = 'root';
        // $password = '';
        // $dbname = 'erp';     
        //=======local========
        //$this->mysqli = new mysqli($localhost,$root,$password,$dbname) or die(mysqli_error());

        $this->mysqli = $con; 
    }

    //For get Emp name
    public function getEmpName($empid){
        $splyqr = $this->mysqli->query("SELECT * FROM `mstr_emp` WHERE `id`='$empid' and `status`='1' ");
        $fthst = mysqli_fetch_object($splyqr);
        return $fthst->fullname;
    }

    public function collection_approver(){

        $all_approver = array();

        $head_query = "SELECT hesr.id, hesr.ref_id, hesr.emp_name, hesr.department_id, hesr.dept_head, hesr.hierarchy_level, emp.id AS empid, emp.mstr_ref_id, emp.fullname 
            FROM hr_employee_service_register AS hesr ";

        $where_first = "AND emp.status='1' AND hesr.department_id='2' AND hesr.hierarchy_level='0' AND emp.id=23";
        $where_secnd = "AND emp.status='1' AND hesr.department_id='2' AND hesr.hierarchy_level='1' AND emp.id=584";
        $whr_inv_updt = "AND emp.status='1' AND hesr.department_id='9' AND hesr.hierarchy_level='1' AND emp.id=72";

        $first_head = $this->mysqli->query($head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$where_first." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$where_first.") "); // hesr.ref_id = 0 (old employee) hesr.ref_id != 0 (new)

        $secnd_head = $this->mysqli->query($head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$where_secnd." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$where_secnd.") ");

        $invupdt_head = $this->mysqli->query($head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$whr_inv_updt." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$whr_inv_updt.") ");


        foreach ($first_head as $key => $first_approve) {

            $all_approver['first_approver']['id'] = $first_approve['empid'];
            $all_approver['first_approver']['fullname'] = $first_approve['fullname'];
        }
        // print_r($first_approver);

        foreach ($secnd_head as $key => $secnd_approve) {

            $all_approver['second_approver']['id'] = $secnd_approve['empid'];
            $all_approver['second_approver']['fullname'] = $secnd_approve['fullname'];

        }

        // print_r($second_approver);

        $third_approver = array("1");

        foreach ($third_approver as $key => $final_approve) {

            $final_apv_name = $this->getEmpName($final_approve);

            $all_approver['third_approver']['id'] = $final_approve;
            $all_approver['third_approver']['fullname'] = $final_apv_name;
        }

        foreach ($invupdt_head as $key => $invupdt) {

            $all_approver['inv_update']['id'] = $invupdt['empid'];
            $all_approver['inv_update']['fullname'] = $invupdt['fullname'];
        }

        return $all_approver;
    }

    public function collection_status($table, $id){
        $get_sts = $this->mysqli->query("SELECT $field FROM $table WHERE `id`=$id  ");
        $fetch = mysqli_fetch_object($get_sts);

        $collec_app = $this->collection_approver();

        if( $fetch->approve_status == '0' )
        {
            $status = "<b style='color:maroon;'>Pending to ".$collec_app['first_approver']['fullname']."</b>";
        }

        if( $fetch->approve_status == '1' )
        {
            $status = "<b style='color:maroon;'>Pending to ".$collec_app['second_approver']['fullname']."</b>"; //1st approve
        }

        if( $fetch->approve_status == '2' )
        {
            $status = "<b style='color:orange;'>Recheck by ".$collec_app['first_approver']['fullname']." </b>";
        }
        if( $fetch->approve_status == '3' )
        {
            $status = "<b style='color:red;'>Rejected by ".$collec_app['first_approver']['fullname']." </b>";
        }

        if( $fetch->approve_status == '4' )
        {
            $status = "<b style='color:maroon;'>Pending to ".$collec_app['third_approver']['fullname']."</b>"; //2nd approve
        }

        if( $fetch->approve_status == '5' )
        {
            $status = "<b style='color:orange;'>Recheck by ".$collec_app['second_approver']['fullname']."</b>";
        }

        if( $fetch->approve_status == '6' )
        {
            $status = "<b style='color:red;'>Rejected by ".$collec_app['second_approver']['fullname']."</b>";
        }

        if( $fetch->approve_status == '7' && $fetch->EI_inv_no !='' )
        {
            $status = "<b style='color:green;'>Approved</b>";
        }

        if( $fetch->approve_status == '7' && $fetch->EI_inv_no =='' )
        {
            $status = "<b style='color:red;'>Pending to ".$collec_app['inv_update']['fullname']." (for EI Invoice)</b>";
        }

        if( $fetch->approve_status == '8' )
        {
            $status = "<b style='color:orange;'>Recheck by ".$collec_app['third_approver']['fullname']."</b>";
        }

        if( $fetch->approve_status == '9' )
        {
            $status = "<b style='color:red;'>Rejected by ".$collec_app['third_approver']['fullname']."</b>";
        }

        return $status;
    }
}
?>