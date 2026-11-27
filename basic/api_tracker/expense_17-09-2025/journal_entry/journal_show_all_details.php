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
// echo $data->expense_reasons_subgroup;
// die();

if(isset($data->journal_id) && isset($data->expense_reasons) && isset($data->expense_reasons_subgroup)){
    $jourid = $data->journal_id;
	$headid = $data->expense_reasons;
	$subproid = $data->expense_reasons_subgroup;
	$qury = mysqli_query($con,"SELECT u.*, p.`pname`,y.id as yid,y.col_nm ,y.lnkwith, b.id as bid, b.ref_no, b.employee_name, b.organisation, b.shtno, b.dt, b.entered_by, b.project FROM exp_journal_expenditure u, `prj_project` p,fin_grouping_subtype y , exp_journal_entry b WHERE u.`journal_id` = b.`id` AND u.`journal_id`='$jourid' AND u.`expense_reasons`='$headid' AND u.`expense_reasons_subgroup`='$subproid' AND y.`id`=u.`expense_reasons` AND b.`project`=p.`id`");
	$expdt=mysqli_fetch_object($qury);
    $emp_name=$expdt->employee_name;
	$sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$expdt->employee_name'");
	$fetchqwerty=mysqli_fetch_object($sqlqwerty);
	$sqlentqwerty=mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id='$expdt->entered_by'");
	$entfetchqwerty=mysqli_fetch_object($sqlentqwerty); 
	$sql = "SELECT `fullname` FROM mstr_emp	WHERE `id`='$emp_name'";
	$res = mysqli_query($con, $sql);
	$fthsplr = mysqli_fetch_object($res);
	$orgsql = "select * from prj_organisation where `status`='1' and id='$expdt->organisation'";
	$orgres = mysqli_query($con, $orgsql);
	$orgfthsplr = mysqli_fetch_object($orgres);
    $response1 = [];
    $details = [];
    $payment_details = [];
	$allqury = mysqli_query($con,"SELECT * FROM exp_journal_expenditure WHERE journal_id='$jourid'");
		while($row = mysqli_fetch_object($allqury)){
			$subqry1=mysqli_query($con,"SELECT `subtypenm`,`col_nm`,`lnkwith`  FROM fin_grouping_subtype WHERE id='$row->expense_reasons'");
            $submitdt=mysqli_fetch_object($subqry1);
            $headname=$submitdt->subtypenm; 
            $col_nm=$submitdt->col_nm; 
            $lnkwith=$submitdt->lnkwith; 
            if ($col_nm!=="") {
                $subqry=mysqli_query($con,"SELECT $col_nm  from $lnkwith WHERE id='$expdt->expense_reasons_subgroup'");
                $submitdt1=mysqli_fetch_object($subqry);
                $user_name=$submitdt1->$col_nm; 
            }else{
                $user_name=$headname;
            }
            $list = array("expense_date" => $row->exp_dt,"expense_head" => $user_name." (".$headname.")", "attachment" => $row->attachment, "amount" => $row->amount, "remark" => $row->remark);
            array_push($details,$list);
        }
        $list1 = array("ref_no" => $expdt->ref_no, "sheet_no" => $expdt->shtno, "expense_date" => $expdt->dt,"entered_by" => $entfetchqwerty->fullname,"organization" => $orgfthsplr->organisation, "project" => $expdt->pname,"expense_for" => $fetchqwerty->fullname,"all_details" => $details);
        array_push($payment_details, $list1);
        $response1['status']='success';
	    $response1['journal_expense_payment_details']=$payment_details;
    } else {
    $response1['status'] = 'failed';
    $response1['journal_expense_payment_details'] = '';
    $response1['message'] = 'parameter missing';
}

// Output JSON
echo json_encode($response1);
?>
