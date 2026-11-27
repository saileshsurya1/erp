<?php
require_once('index.php');
session_start();

$response = [];

$sessionid = $input_files->emp_id;
$id = $input_files->id;

    $edit_data = mysqli_query($con, "SELECT x.*,y.id,y.last_id,y.dept,y.req_for,z.last_id,z.aset_name,z.uom,z.qty,z.rate,z.lpp_amount,z.description,a.message,a.pr_id,a.amount,a.total_lpp_amount 
    FROM aset_pr x 
    LEFT JOIN aset_pr_to y ON x.id=y.last_id 
    LEFT JOIN aset_pr_detail z ON x.id=z.last_id 
    LEFT JOIN aset_pr_req_to a ON x.id=a.pr_id 
    WHERE x.id=$id ORDER BY x.id DESC");

    $edit_value = mysqli_fetch_object($edit_data);
    
//
$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
$efq = mysqli_query($con, $eq);
$bq = "SELECT * FROM `hr_department` WHERE `status`='1' ORDER BY `id` ";
$bfq = mysqli_query($con, $bq);


$eqd = "SELECT * FROM `aset_item_creation` WHERE `status`='1' order by `name` ASC";
$sql = mysqli_query($con, $eqd);
//
$req_by = $sessionid;//hidden field
$req_by_name = getAllemployeedetails($con,$sessionid,true);
//Project 
$project = [];
 $get_project_dtl = mysqli_query($con, "SELECT id,pname,status FROM `prj_project` WHERE `id`='$edit_value->project'");
  while ($get_project_dtl_res = mysqli_fetch_object($get_project_dtl)) {
    
    $project[] = [
        "project_id" => $get_project_dtl_res->id,
        "project_name" => $get_project_dtl_res->pname
    ];
    }

//Subproject
$subproject = [];
$get_subproject = mysqli_query($con, "SELECT id,spname,status FROM `prj_subproject` WHERE `id`='$edit_value->sub_prj'");
while ($get_subproject_res = mysqli_fetch_object($get_subproject)) { 
    $subproject[] = [
        "project_id" => $get_subproject_res->id,
        "project_name" => $get_subproject_res->spname
    ];
}  
//Organisation
$org_query = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id = '" . $edit_value->organization_id . "'");
    $org_fetch = mysqli_fetch_object($org_query);
    $org_name = $org_fetch ? $org_fetch->organisation : '';
    $org_id = $edit_value->organization_id;//hidden field
    
$location = $edit_value->godown;
$purpose = $edit_value->purpose;

//Required for..

 $query1 = mysqli_query($con, "
        SELECT x.*, y.fullname, y.designation, z.dept_name 
        FROM aset_pr_to x
        LEFT JOIN mstr_emp y ON x.req_for = y.id
        LEFT JOIN hr_department z ON x.dept = z.id
        WHERE x.last_id = '$id'
    ");

    $req_for_data = array();
while ($ftch_req = mysqli_fetch_assoc($query1)) {
    
        $req_for_data[] = [
            "req_id" => $ftch_req['id'],
            "req_for" => $ftch_req['req_for'],
            "dept" => $ftch_req['dept'],
            "employee_name" => $ftch_req['fullname'],
            "designation" => $ftch_req['designation'],
            "department_name" => $ftch_req['dept_name'],
            
            
        ];
    }

    


// Asset details
$assets = [];
 $query1 = mysqli_query($con, "
        SELECT x.*, y.name AS item_name, z.pr_id, z.amount 
        FROM aset_pr_detail AS x
        LEFT JOIN aset_item_creation AS y ON x.aset_name = y.id
        LEFT JOIN aset_pr_req_to AS z ON x.last_id = z.pr_id
        WHERE z.pr_id = '$id'
        GROUP BY x.id
    ");
    $asset_data = [];
    $i = 1;

    // Fetch all items list (for dropdown)
    $itemsQuery = mysqli_query($con, "
        SELECT id, name 
        FROM aset_item_creation 
        ORDER BY name ASC
    ");

    $itemsList = [];
    while ($item = mysqli_fetch_object($itemsQuery)) {
        $itemsList[] = [
            "id" => $item->id,
            "name" => $item->name
        ];
    }

    while ($row = mysqli_fetch_object($query1)) {

        // Mark selected item
        $itemsWithSelection = array_map(function ($item) use ($row) {
            return [
                "id" => $item['id'],
                "name" => $item['name'],
                "selected" => ($item['id'] == $row->aset_name)
            ];
        }, $itemsList);

        $asset_data[] = [
            "slno" => $i,
            "item_id" => $row->aset_name,
            "item_name" => $row->item_name,
            "uom" => $row->uom,
            "qty" => $row->qty,
            "rate" => $row->rate,
            "lpp_amount" => $row->lpp_amount,
            "total_amount" => $row->total_amount,
            "total_lpp_amount" => $row->total_lpp_amount,
            "description" => $row->description,
            
        ];
        
        $i++;
    }


//total amount
$qry = mysqli_query($con, "SELECT amount FROM aset_pr_req_to WHERE pr_id='$id' ORDER BY id DESC LIMIT 1");
$amnt_qry = mysqli_fetch_object($qry);
$total_amount = $amnt_qry->amount;

//Total LLP Amount
$total_lpp_amount = $edit_value->total_lpp_amount;
//Message
$msg = $edit_value->message;

// Final response
$response = [
    "req_by" => $req_by,
    "req_by_name" => $req_by_name,
    "project" => $project,
    "subproject" => $subproject,
    "org_name" => $org_name,
    "org_id" => $org_id,
    "location" => $location,
    "purpose" => $purpose,
    "req_for_data" => $req_for_data,
    "assets" => $asset_data,
    "total_amount" => $total_amount,
    "total_lpp_amount" => $total_lpp_amount,
    "msg" => $msg
];

// Output JSON
//header('Content-Type: application/json');
echo json_encode($response, JSON_PRETTY_PRINT);
?>