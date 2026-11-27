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
if(isset($data->expense_for) && !empty($data->date) && !empty($data->expense_reasons) && isset($data->expense_reasons_subgroup)){
    $empnm = $data->expense_for;
	$exp_dt = $data->date;
	$expres = $data->expense_reasons;
	$expresdt = $data->expense_reasons_subgroup;
	$response = [];
    $response1 = [];
	  $subqry=mysqli_query($con,"SELECT `subtypenm` FROM fin_grouping_subtype WHERE id='$expres'");
	  $submitdt=mysqli_fetch_object($subqry);
	  $headname=$submitdt->subtypenm; 
 		$sql = "SELECT `fullname` FROM mstr_emp	WHERE `id`='$empnm'";
		$res = mysqli_query($con, $sql);
		$fthsplr = mysqli_fetch_object($res);
        $customer_name = $fthsplr->fullname;
        $head_name = $headname;
		$qury = mysqli_query($con,"SELECT u.*, b.id as bid, b.ref_no, b.employee_name FROM exp_journal_expenditure u, exp_journal_entry b WHERE u.`journal_id` = b.`id` AND b.`employee_name`='$empnm' AND u.`expense_reasons`='$expres' ORDER BY u.`id` DESC LIMIT 15");
        $st=1;
        $count = mysqli_num_rows($qury);
        $payment_details = [];
        $all_details = [];
        if ($count>0) {
            while($row = mysqli_fetch_object($qury)){
            $subqry=mysqli_query($con,"SELECT x.*,y.* FROM exp_journal_expenditure x ,fin_grouping_subtype y WHERE expense_reasons='$row->expense_reasons' AND y.`id`=x.`expense_reasons` ORDER BY x.`id`");
            $expendituredata=mysqli_fetch_object($subqry);
            $list = array("journal_id" => $row->journal_id,"expense_reasons" => $row->expense_reasons,"expense_reasons_subgroup" => $row->expense_reasons_subgroup,"expense_date" => $row->exp_dt,"ref_no" => $row->ref_no,"amount" => $row->amount);
            array_push($all_details, $list);
        }
        $list1 = array("customer_name" => $customer_name, "head_name" => $head_name, "all_details" => $all_details);
        array_push($payment_details, $list1);

}
    $response1['status']='success';
	$response1['journal_expense_details']=$payment_details;
} else {
    $response1['status'] = 'failed';
    $response1['journal_expense_details'] = '';
    $response1['message'] = 'parameter missing';
}

// Output JSON
echo json_encode($response1);
?>
