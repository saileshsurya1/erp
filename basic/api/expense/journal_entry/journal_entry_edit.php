<?php
// Set response headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// DB connection
include_once '../../../config.php';
$data = json_decode(file_get_contents("php://input"));
// Preload all employee names
if(isset($data->id)){ 
    $response = [];
    $response1 = [];
    $response2 = [];
    $response3 = [];
    $id = $data->id;
    $query = mysqli_query($con,"SELECT * FROM exp_journal_entry WHERE id='$id' and status='1'");
    $fetch = mysqli_fetch_object($query);
    $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$fetch->employee_name'");
    $mstrdata = mysqli_fetch_object($expfordetail);
    $emp_type = $mstrdata->emp_type;
    $prj_co = $mstrdata->prj_co;
    $dept_head = $mstrdata->dept_head;
    if ($emp_type == '0') {
        $emp_type = "Site Employee";
    } else {
        $emp_type = "Office Employee";
    }
    if ($prj_co != 0) {
        $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$prj_co'");
        $fetchqwerty = mysqli_fetch_object($sqlqwerty);
        $project_cord = $fetchqwerty->fullname;
    } else {
        $project_cord = "NA";
    }
    if ($dept_head != 0) {
        $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$dept_head'");
        $fetchqwerty = mysqli_fetch_object($sqlqwerty);
        $emp_head = $fetchqwerty->fullname;
    } else {
        $emp_head = "NA";
    }
    $expenditure = mysqli_query($con,"SELECT x.`id` AS expid,x.`journal_id`,x.`amount`,x.`expense_reasons`,x.`expense_reasons_subgroup`,x.`attachment`,x.`exp_dt`,x.`remark`,y.* FROM exp_journal_expenditure x ,fin_grouping_subtype y WHERE journal_id='$id' AND y.id=x.expense_reasons ORDER BY x.id ");
    while($expendituredata = mysqli_fetch_object($expenditure)){
        $queryimg = mysqli_query($con, "SELECT id,attachment FROM `exp_journal_attachment` WHERE `journal_id`='$id' AND `expenditure_id`='$expendituredata->expid'");
        $attachment = [];
        if(mysqli_num_rows($queryimg)>0){
            while ($fetchimg = mysqli_fetch_object($queryimg)) {
                $attachment[] = array("id"=>$fetchimg->id,"filename"=>$fetchimg->attachment);
            }
        }
        else{
            $attachment = [];
        }
         $column=$expendituredata->col_nm;
            if($expendituredata->expense_reasons_subgroup==0){ 
              $expense_reasons_subgroup = "NA";
              $expense_reasons_subgroup_value = "NA";
            }else{
                $subqry=mysqli_query($con,"SELECT $column  from $expendituredata->lnkwith where id='$expendituredata->expense_reasons_subgroup'");
                $submitdt=mysqli_fetch_object($subqry);
                $expense_reasons_subgroup = $expendituredata->expense_reasons_subgroup;
                $expense_reasons_subgroup_value = $submitdt->$column;
            } 
         $list2 = array("id"=>$expendituredata->id,"exp_dt"=>$expendituredata->exp_dt,"expense_head_id"=>$expendituredata->expense_reasons,"expense_head_value"=>$expendituredata->subtypenm,"sub_category_id"=>$expense_reasons_subgroup,"sub_category_value"=>$expense_reasons_subgroup_value,"attachments"=>$attachment,"amount"=>$expendituredata->amount,"remark"=>$expendituredata->remark);
         array_push($response2,$list2);
    }
    $project = mysqli_query($con,"SELECT pname FROM prj_project WHERE id = '$fetch->project'");
    $project_name = mysqli_fetch_object($project); 
    $sproject = mysqli_query($con,"SELECT spname  FROM prj_subproject WHERE id = '$fetch->subproject'");
    $sproject_name = mysqli_fetch_object($sproject); 
    $bms = mysqli_query($con,"SELECT sub_bms  FROM prj_sub_bms  WHERE id = '$fetch->billing_milestone'");
    $bms_name = mysqli_fetch_object($bms);
    $org = mysqli_query($con,"SELECT organisation  FROM prj_organisation  WHERE id = '$fetch->organisation'");
    $org_name = mysqli_fetch_object($org);
    $list = array("id"=> $fetch->id,"enter_by_id" => $fetch->entered_by,"enter_by_code" => $fetch->entered_by_empcode,"date" => date('Y-m-d',strtotime($fetch->dt)),"expense_for_id" => $fetch->employee_name,"expense_for_code" => $fetch->enteredfor_empcode,"employee_type" => $emp_type,"emp_prj_cordnr"=> $project_cord, "emp_dept_head" => $emp_head, "project_id" => $fetch->project,"project_name"=>$project_name->pname,"sub_project_id" => $fetch->subproject,"sub_project_name"=>$sproject_name->spname,"bms" => $fetch->billing_milestone,"bms_name"=>$bms_name->sub_bms, "org_id" => $fetch->organisation,"organization_name"=>$org_name->organisation,"expense_details" => $response2,"total_amount"=>$fetch->total_amount,"message"=>$fetch->msg);
    array_push($response, $list);
    $response1['status'] = 'success';
    $response1['journal_expense_edit'] = $response;
    $response1['message'] = 'Edit expense journal entry data successfully get';
}else{
    $response1['status'] = 'failed';
    $response1['journal_expense_edit'] = [];
    $response1['message'] = 'id is required';
}
// Output JSON
echo json_encode($response1);
?>
