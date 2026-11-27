<?php 
require_once('../auth.php');
require_once('../config.php'); 
require_once('dbFun.php'); 
$db = new Dbfun($con);

$action = $_POST['action'];

if (isset($action) && $action == "get_subbu_bybuid") {
    $bu_id = $_POST["bu_id"];
    $sub_bu_qry = $db->getRecordById("id,name","target_mstr_subbusinessunit","bu_id=$bu_id ORDER BY name ASC");
    ?><option value="">Select Sub BU Name</option><?php
    if($sub_bu_qry->num_rows>0){
        while($res=$sub_bu_qry->fetch_assoc()){
            $id=$res['id'];
            $name=$res['name'];
            ?><option value="<?=$id?>"><?=$name?></option><?php
        }
    }else{
        ?><option value="">--NO DATA--</option><?php
    }
}

if (isset($action) && $action == "get_subexpnse_head") {
    $expns_id = $_POST["expns_id"];
    $subexpnse_qry = $db->getRecordById("id,name","target_mstr_subexpense","exp_id=$expns_id ORDER BY name ASC");
    ?><option value="">Sub Expenses Head</option><?php
    if($subexpnse_qry->num_rows>0){
        while($res=$subexpnse_qry->fetch_assoc()){
            $id=$res['id'];
            $subexpnse_name=$res['name'];
            ?><option value="<?=$id?>"><?=$subexpnse_name?></option><?php
        }
    }else{
        ?><option value="">--NO DATA--</option><?php
    }
}

if (isset($action) && $action == "get_subsubexpnse_head") {
    $expns_id = $_POST["expns_id"];
    $sub_expns_id = $_POST["sub_expns_id"];
    $subsubexpnse_qry = $db->getRecordById("id,name","target_mstr_subsubhead","exp_id=$expns_id AND subexp_id=$sub_expns_id ORDER BY name ASC");
    ?><option value="">Sub Sub Expenses Head</option><?php
    if($subsubexpnse_qry->num_rows>0){
        while($res=$subsubexpnse_qry->fetch_assoc()){
            $id=$res['id'];
            $subsubexpnse_name=$res['name'];
            ?><option value="<?=$id?>"><?=$subsubexpnse_name?></option><?php
        }
    }else{
        ?><option value="">--NO DATA--</option><?php
    }
}

if (isset($action) && $action == "get_ownerdepartment") {
    $deptdetail_arr=array();
    $emp_id = $_POST["emp_id"];
    $ownerdept_qry = $db->getRecordsfromWithJoin("b.dept_name, a.department_id", "hr_department AS b", " LEFT JOIN hr_employee_service_register AS a ON (a.department_id=b.id)", "b.status='1' AND a.emp_name=$emp_id", "", "");
    if($ownerdept_qry->num_rows>0){
        while($res=$ownerdept_qry->fetch_assoc()){
            $deptdetail_arr['dept_name']=$res['dept_name'];
            $deptdetail_arr['dept_id']=$res['department_id'];
        }
    }
    echo json_encode($deptdetail_arr);
}
?>