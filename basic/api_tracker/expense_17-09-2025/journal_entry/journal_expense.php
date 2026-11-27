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
if(isset($data->user_id)){    
    // Main expense query (include is_new)
    $query = "SELECT e.id,e.ref_no,e.dt AS expense_date,e.employee_name,e.shtno AS sheet_number,e.entered_by,e.organisation AS organization_id,e.project AS project_id,e.subproject AS sub_project_id,e.billing_milestone AS bms_id,b.sub_bms AS bms_name,e.total_amount,e.finl_aprvl,e.is_new,e.msg,e.apprvl_stg,e.finl_aprvl,e.status,e.created_on FROM exp_journal_entry e LEFT JOIN prj_sub_bms b ON b.id = e.billing_milestone WHERE e.status = '1' AND e.entered_by = '$data->user_id'  ORDER BY e.`id` DESc";
    
    $result = mysqli_query($con, $query);
    $response = [];
    $response1 = [];
    
    if (mysqli_num_rows($result) > 0) {
        while ($data = mysqli_fetch_array($result)) {
            $id = $data['id'];
            $employee_name = $data['employee_name'];
            
            $is_new = $data['is_new'];
            $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$employee_name'");
            $mstrdata = mysqli_fetch_array($expfordetail);
            $emp_type = $mstrdata['emp_type'];
            $prj_co = $mstrdata['prj_co'];
            $dept_head = $mstrdata['dept_head'];
            $status = 'Unknown';
            // Status calculation
            if ($is_new == '1') {
                $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$id' ORDER BY `id` DESC");
                $fetchqapprv = mysqli_fetch_array($sql);
                if (($fetchqapprv['aprvl_stg'] == "0" && $emp_type == "0" && $data['finl_aprvl'] == '0') ||
                    ($fetchqapprv['aprvl_stg'] == "1" && $emp_type == "1" && $data['finl_aprvl'] == '0') ||
                    ($fetchqapprv['aprvl_stg'] == "0" && $emp_type == "1" && $data['finl_aprvl'] == '0') ||
                    ($data['finl_aprvl'] == '3')
                ){
                    $edit_button = '1';
                }else{
                    $edit_button = '0';
                }
                $final_approval_status = $data['finl_aprvl'];
                if ($fetchqapprv) {
                    if ($emp_type == "0") {
                        $sqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                        $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                        $frstapprvrid = $fetchqwerty->id;
                        $frstapprvr = $fetchqwerty->fullname;
                        $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                        $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                        $sectapprvrid = $secfetchqwerty->id;
                        $sectapprvr = $secfetchqwerty->fullname;
                    } else {
                        $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                        $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                        $sectapprvrid = $secfetchqwerty->id;
                        $sectapprvr = $secfetchqwerty->fullname;
                    }
                    if ($fetchqapprv['aprvl_stg'] == "0" && $emp_type == "0" && $data['finl_aprvl'] == '0') {
                        $status = 'Pending with ' . $frstapprvr;
                    }
                    if ($fetchqapprv['aprvl_stg'] == "1" && $emp_type == "0" && $data['finl_aprvl'] == '0') {
                        $status = 'Pending with' .$sectapprvr;
                    }
                    if ($fetchqapprv['aprvl_stg'] == "0" && $emp_type == "1" && $data['finl_aprvl'] == '0') {
                        $status = 'Pending with ' .$sectapprvr;
                    }
                    if ($fetchqapprv['aprvl_stg'] == "1" && $emp_type == "1" && $data['finl_aprvl'] == '0') {
                        $status = 'Pending with ' .$sectapprvr;
                    }
                    if ($data['organisation_id'] != "5" && $fetchqapprv['aprvl_stg'] == "2" && $data['finl_aprvl'] == '0') {
                        $status = 'Pending with Sasmita Pradhan';
                    }
                    if ($data['organisation_id'] == "5" && $fetchqapprv['aprvl_stg'] == "2" && $data['finl_aprvl'] == '0') {
                        $status = 'Pending with Rahul Sharma';
                    }
					if ($fetchqapprv['aprvl_stg'] == "9" && $data['finl_aprvl'] == '9') {
						$status = 'Pending with Kamlesh K Singh';
					}
                    if ($data['finl_aprvl'] == '1') {
                        $status = 'Approved';
                    } else if ($data['finl_aprvl'] == '2') {
                        $status = 'Cancelled';
                    } else if ($data['finl_aprvl'] == '3') {
                        $status = 'Rechecked';
                    }
                }
                
            } else {
                $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id' ORDER BY `id` DESC");
                $fetchqapprv = mysqli_fetch_array($sql);
                if (
                    $emp_type == "0" && $fetchqapprv['pro_co_status'] == "0" && $fetchqapprv['depthd_status'] == "0" && $data['finl_aprvl'] == '0' ||
                    $emp_type == "1" && $fetchqapprv['depthd_status'] == "0" && $data['finl_aprvl'] == '0' ||
                    $data['finl_aprvl'] == '3'
                ) {
                    $edit_button = '1';
                }else{
                    $edit_button = '0';
                }
                $final_approval_status = $data['finl_aprvl'];
                if ($fetchqapprv) {
                    if ($emp_type == "0") {
                        $sqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                        $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                        $frstapprvrid = $fetchqwerty->id;
                        $frstapprvr = $fetchqwerty->fullname;
                        $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                        $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                        $sectapprvrid = $secfetchqwerty->id;
                        $sectapprvr = $secfetchqwerty->fullname;
                    } else {
                        $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                        $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                        $sectapprvrid = $secfetchqwerty->id;
                        $sectapprvr = $secfetchqwerty->fullname;
                    }
           
                    if ($emp_type == "0" && $fetchqapprv['pro_co_status'] == "0" && $data['finl_aprvl'] == '0') {
                        $status = 'Pending with ' .$frstapprvr ;
                    }
                    if ($emp_type == "0" && $fetchqapprv['pro_co_status'] == "1" && $fetchqapprv['depthd_status'] == "0" && $data['finl_aprvl'] == '0') {
                        $status = 'Pending with ' .$sectapprvr;
                    }

                    if ($emp_type == "1" && $fetchqapprv['depthd_status'] == "0" && $data['finl_aprvl'] == '0') {
                        $status = 'Pending with ' .$sectapprvr;
                    }
                    if ($data['organisation_id'] != "5" && $fetchqapprv['depthd_status'] == "1" && $fetchqapprv['comm_emp_status'] == "0" && $data['finl_aprvl'] == '0') {
                        $status = 'Pending with Sasmita Pradhan';
                    }
                    if ($data['organisation_id'] == "5" && $fetchqapprv['depthd_status'] == "1" && $fetchqapprv['comm_emp_status'] == "0" && $data['finl_aprvl'] == '0') {
                       $status = 'Pending with Rahul Sharma';
                    }
					if ($fetchqapprv['depthd_status'] == "1" && $fetchqapprv['comm_emp_status'] == "1" && $data['finl_aprvl'] == '9') {
						$status = 'Pending with Kamlesh K Singh';
					}

                    if ($data['finl_aprvl'] == '1') {
                        $status = 'Approved';
                    } else if ($data['finl_aprvl'] == '2') {
                        $status = 'Cancelled';
                    } else if ($data['finl_aprvl'] == '3') {
                        $status = 'Rechecked';
                    }
                }
            }
            $list = array("id" => $data['id'],"ref_no" => $data['ref_no'],"expense_date" => $data['expense_date'],"expense_for" => $data['employee_name'],"sheet_number" => $data['sheet_number'],"created_by" => $data['entered_by'],"created_on" => date("d-m-Y", strtotime($data['created_on'])),"organization_id" => $data['organization_id'],"project_id" => $data['project_id'],"sub_project_id" => $data['sub_project_id'],"bms_id" => $data['bms_id'],"bms_name" => $data['bms_name'],"total_amount" => $data['total_amount'],"status_details" => $status,"approval_stage" => $data['apprvl_stg'],"final_approval_status" => $final_approval_status,"edit_button"=>$edit_button);
            array_push($response, $list);
            
        }
        $response1['status']='success';
        $response1['journal_expense_list']=$response;
    }else {
        $response1['status'] = 'failed';
        $response1['journal_expense_list'] = '';
        $response1['message'] = 'Journal expense Data not found';
    }
}else{
    $response1['status'] = 'failed';
    $response1['journal_expense_list'] = '';
    $response1['message'] = 'user id is required';
}
 

// Output JSON
echo json_encode($response1);
?>
