<?php
//get menu id from url
function getMenuById($con, $menuurl)
{
    $getmenuid = mysqli_query($con, "SELECT `id` FROM `master_menu` WHERE menu_link LIKE '" . $menuurl . "'");
    if (!$getmenuid) {
        return "Error In getMenuById function: " . mysqli_error($con);
    }
    $getmenid = mysqli_fetch_object($getmenuid);
    $menuid = $getmenid ? $getmenid->id : 0;
    return $menuid;
}

// get single field value from table
function getDbResult($con, $fieldname, $table, $where)
{
    $qry = "SELECT `$fieldname` FROM `$table` WHERE $where ";
    $result = $con->query($qry);
    if (!$result) {
        return "Error In getDbResult function: " . mysqli_error($con);
    }
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $field = $row["$fieldname"];
        }
        return $field;
    }
}

//get department id from employee id
function getdeptid($con, $employeeid)
{
    $deptdetails = mysqli_query($con, "SELECT x.department_id as department_id, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='" . $employeeid . "' UNION (SELECT x.department_id as department_id, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='" . $employeeid . "')");
    if (!$deptdetails) {
        return "Error In getdeptid function: " . mysqli_error($con);
    }
    $deptcount = mysqli_num_rows($deptdetails);
    if ($deptcount > 0) {
        $deptcountdetails = mysqli_fetch_object($deptdetails);
        $departmentid = $deptcountdetails->department_id;
    } else {
        $departmentid = 0;
    }
    return $departmentid;
}

// function is used to check whether that menu have cash range related approval or non cash approval
function Checkcashstatus($con, $menuid)
{
    $approval_sqry = mysqli_query($con, "SELECT id,financial_status,cash_range_req FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");
    if (!$approval_sqry) {
        return "Error In Checkcashstatus function: " . mysqli_error($con);
    }
    $getapproval = mysqli_fetch_object($approval_sqry);
    $parent_id = $getapproval->id;
    $financial_status = $getapproval->financial_status;
    $cash_range = $getapproval->cash_range_req;
    if ($financial_status == '1' && $cash_range == '1') {
        return 1;
    } else {
        return 0;
    }
}

function getdateformat($con)
{ // get currency form dynamic table

    $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");
    if (!$getdateformatdetails) {
        return "Error In getdateformat function: " . mysqli_error($con);
    }
    $getdate = mysqli_fetch_assoc($getdateformatdetails);

    return $getdate['value'];
}
//function is used to check total approval stage 
function getTotalapprovalstage($con, $menuid, $min_amt = '', $max_amt = '')
{
    $totalstage = 0;
    $approvalmatrix = mysqli_query($con, "SELECT `id` FROM `module_approval_matrix` WHERE  `menu_id` = '" . $menuid . "'");
    if (!$approvalmatrix) {
        return "Error In getTotalapprovalstage function query 1: " . mysqli_error($con);
    }
    $se = mysqli_num_rows($approvalmatrix);
    if ($se > 0) {
        $approvaldetails = mysqli_fetch_object($approvalmatrix);
        $parentid = $approvaldetails->id;
        $result = Checkcashstatus($con, $menuid);
        if ($result == '0') {
            $search_stage = mysqli_query($con, "SELECT `id` FROM module_approval_matrix_details WHERE parent_id = '$parentid'");
            if (!$search_stage) {
                return "Error In getTotalapprovalstage function query 2: " . mysqli_error($con);
            }
            $totalstage = mysqli_num_rows($search_stage);
            return $totalstage;
        } else if ($result == '1') {
            $search_stage = mysqli_query($con, "SELECT `id` FROM module_approval_matrix_details WHERE (min_amt = '$min_amt' OR min_amt < '$min_amt') AND (max_amt = '$max_amt' OR max_amt > '$max_amt') AND parent_id = '$parentid'");
            if (!$search_stage) {
                return "Error In getTotalapprovalstage function query 3: " . mysqli_error($con);
            }
            $totalstage = mysqli_num_rows($search_stage);
        }
    } else {
        $totalstage = 0;
    }
    return $totalstage;
}


// To Get emp name 
function getEmpByName($con, $empdata)
{
    $emparr = array();
    foreach ($empdata as $key => $value) {
        $splyqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='" . $value . "'");
        if (!$splyqr) {
            return "Error In getEmpByName function: " . mysqli_error($con);
        }
        $fthst = mysqli_fetch_object($splyqr);
        $emparr[] = $fthst->fullname;
    }
    if (count($emparr) > 0) {
        $emparray = $emparr;
    } else {
        $emparray = "Not available";
    }
    return $emparray;
}

//Function to get approver name having postion type like DH, VH ,RA etc
function getEmpIdAprv($con, $emp_type, $project_id = '', $subproj_id = '', $dept_id = '', $reqby_id = '', $orgn_id = '', $menuid = '')
{
    if ($emp_type == 'BH') {
        $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `module_prj_assignment` x, `module_set_position` y WHERE x.`prj_id`='$project_id' and x.`subprj_id`='$subproj_id' and x.`bsnsunit_id`=y.`position` and y.`abbreviation`='$emp_type'
       ");
        if (!$splrsql) {
            return "Error In getEmpIdAprv function emp_type $emp_type: " . mysqli_error($con);
        }
        $emplid = array();
        foreach ($splrsql as $key => $value) {
            $emplid[] = $value['head_name'];
        }
        return $employeeid = implode(",", $emplid);
    } else if ($emp_type == 'ZH') {
        $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `module_prj_assignment` x, `module_set_position` y WHERE x.`prj_id`='$project_id' and x.`subprj_id`='$subproj_id' and x.`zone_id`=y.`position` and y.`abbreviation`='$emp_type'
       ");
        if (!$splrsql) {
            return "Error In getEmpIdAprv function emp_type $emp_type: " . mysqli_error($con);
        }
        $emplid = array();
        foreach ($splrsql as $key => $value) {
            $emplid[] = $value['head_name'];
        }
        return $employeeid = implode(",", $emplid);
    } else if ($emp_type == 'DH') {
        $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `hr_department` x, `module_set_position` y WHERE x.`id`=y.`position` and y.`abbreviation`='$emp_type' AND y.`position`='$dept_id' ");
        if (!$splrsql) {
            return "Error In getEmpIdAprv function emp_type $emp_type: " . mysqli_error($con);
        }
        $emplid = array();
        foreach ($splrsql as $key => $value) {
            $emplid[] = $value['head_name'];
        }
        return $employeeid = implode(",", $emplid);
    } else if ($emp_type == 'VH') {
        $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `hr_department` x, `module_set_position` y WHERE x.`id`=y.`position` and y.`abbreviation`='$emp_type' AND y.`position`='$dept_id'");
        if (!$splrsql) {
            return "Error In getEmpIdAprv function emp_type $emp_type: " . mysqli_error($con);
        }
        $emplid = array();
        foreach ($splrsql as $key => $value) {
            $emplid[] = $value['head_name'];
        }
        return $employeeid = implode(",", $emplid);
    } else if ($emp_type == 'PM') {
        $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `prj_subproject` x, `module_set_position` y WHERE x.`id`=y.`sub_prj` and y.`abbreviation`='$emp_type' AND y.`sub_prj`='$subproj_id'");
        if (!$splrsql) {
            return "Error In getEmpIdAprv function emp_type $emp_type: " . mysqli_error($con);
        }
        $emplid = array();
        foreach ($splrsql as $key => $value) {
            $emplid[] = $value['head_name'];
        }
        return $employeeid = implode(",", $emplid);
    } else if ($emp_type == 'PI') {
        $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `prj_subproject` x, `module_set_position` y WHERE x.`id`=y.`sub_prj` and y.`abbreviation`='$emp_type' AND y.`sub_prj`='$subproj_id'");
        if (!$splrsql) {
            return "Error In getEmpIdAprv function emp_type $emp_type: " . mysqli_error($con);
        }
        $emplid = array();
        foreach ($splrsql as $key => $value) {
            $emplid[] = $value['head_name'];
        }
        return $employeeid = implode(",", $emplid);
    } else if ($emp_type == 'RA') {
        $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$reqby_id' AND y.`auth_dept`='$dept_id'");
        if (!$splrsql) {
            return "Error In getEmpIdAprv function emp_type $emp_type: " . mysqli_error($con);
        }
        $emplid = array();
        foreach ($splrsql as $key => $value) {
            $emplid[] = $value['auth_emp_id'];
        }
        return $employeeid = implode(",", $emplid);
    } else if ($emp_type == 'SM') {
        $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `module_prj_assignment` x, `module_set_position` y WHERE x.`prj_id`='$project_id' and x.`subprj_id`='$subproj_id' and x.`segment_id`=y.`position` and y.`abbreviation`='$emp_type'
       ");
        if (!$splrsql) {
            return "Error In getEmpIdAprv function emp_type $emp_type: " . mysqli_error($con);
        }
        $emplid = array();
        foreach ($splrsql as $key => $value) {
            $emplid[] = $value['head_name'];
        }
        return $employeeid = implode(",", $emplid);
    } else if ($emp_type == 'FM') {
        $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `module_prj_assignment` x, `module_set_position` y WHERE x.`prj_id`='$project_id' and x.`subprj_id`='$subproj_id' and x.`factory_id`=y.`position` and y.`abbreviation`='$emp_type'
       ");
        if (!$splrsql) {
            return "Error In getEmpIdAprv function emp_type $emp_type: " . mysqli_error($con);
        }
        $emplid = array();
        foreach ($splrsql as $key => $value) {
            $emplid[] = $value['head_name'];
        }
        return $employeeid = implode(",", $emplid);
    } else if ($emp_type == 'LM') {
        $eq = "SELECT * FROM `mstr_emp` WHERE `id`=" . $reqby_id . "";
        $efq = mysqli_query($con, $eq);
        $egq = mysqli_fetch_object($efq);
        if ($egq->mstr_ref_id == 0) {
            // $empid = $reqby_id;
            $mstrdetails = mysqli_query($con, "SELECT * FROM hr_employee_service_register WHERE emp_name = '" . $egq->id . "'");
            $fetchdetails = mysqli_fetch_object($mstrdetails);
        } elseif ($egq->mstr_ref_id != 0) {
            //  $empid = $egq->fullname;
            $mstrdetails = mysqli_query($con, "SELECT * FROM hr_employee_service_register WHERE ref_id = '" . $egq->mstr_ref_id . "'");
            $fetchdetails = mysqli_fetch_object($mstrdetails);
        }
        if (empty($fetchdetails) || !isset($fetchdetails->id)) {
            return "Error In getEmpIdAprv function emp_type $emp_type: fetchdetails not found for reqby_id $reqby_id";
        }
        $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `hr_employee_service_register` x, `module_set_position` y WHERE y.`abbreviation`='$emp_type' AND x.`location_id`=y.`position`  AND x.`id`='" . $fetchdetails->id . "' ");
        if (!$splrsql) {
            return "Error In getEmpIdAprv function emp_type $emp_type: " . mysqli_error($con);
        }
        $emplid = array();
        foreach ($splrsql as $key => $value) {
            $emplid[] = $value['head_name'];
        }
        return $employeeid = implode(",", $emplid);
    } else if ($emp_type == 'OM') {

        $splrsql = mysqli_query($con, "SELECT y.`head_name` FROM `prj_organisation` x, `module_set_position` y WHERE x.`id`=y.`position` and y.`abbreviation`='$emp_type' and x.`id` ='$orgn_id' and y.menu_id = '$menuid' ");
        if (!$splrsql) {
            return "Error In getEmpIdAprv function emp_type $emp_type: " . mysqli_error($con);
        }
        $emplid = array();
        foreach ($splrsql as $key => $value) {
            $emplid[] = $value['head_name'];
        }
        return $employeeid = implode(",", $emplid);
    }
}

/*
check button details
1.menu id from menu url (url to which approval is set).
2. stage no (value in which main table stage number is stored)
3.status (value in which main table status is stored).
4.project_id (if projectid is available in your module).
5.subproj_id (if subproject id is  available in your module).
6.dept_id (get dept id by using getdeptid function and share reult id here. 7.request_amount(if your module is based on any amount then share that amount here.
8.gettable (share history details table name means where all approval details are store) 
9.colfield1 (share foreign key field name from details table.)
10.refdata1 (main table id means primary key).
11.colfield2 (field name in which created by is store in details table.)
12.colfield3 (field name in which status is stored of details table).
13.creat_by (requested by id value)
14.stageColumnHistory (history table's stage no column name)
*/

function checkbutton($con, $menuid, $stage_no, $status, $project_id = '', $subproj_id = '', $dept_id = '', $request_amount = '', $gettable = '', $colfield1 = '', $refdata1 = '', $colfield2 = '', $colfield3 = '', $creat_by = '', $stageColumnHistory = '', $orgn_id = '', $group_id_nm = '', $group_id = '')
{ // Button Open for Approve

    if ($stageColumnHistory != '') {

        $additinol_Condition  = " AND " . $stageColumnHistory . " = " . $stage_no . " ";
    } else {
        $additinol_Condition = "";
    }
    if ($group_id_nm != '') {
        $adtn_grp_Condtn  = " AND " . $group_id_nm . " = " . $group_id . " ";
    }

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");
    if (!$approval_sqry) {
        return "Error In checkbutton function query 1: " . mysqli_error($con);
    }
    $getapproval = mysqli_fetch_object($approval_sqry);

    $parent_id = $getapproval->id;
    $financial_status = $getapproval->financial_status;
    $cash_range = $getapproval->cash_range_req;
    if ($financial_status == '0') {
        if ($status == '0' || $status == '2' || $status == '4') {

            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
            if (!$approval_sqrydtls) {
                return "Error In checkbutton function query 2: " . mysqli_error($con);
            }

            $stage_number = mysqli_num_rows($approval_sqrydtls);

            if ($stage_number == 0) {

                $approval_sqrydtls_final = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0'");
                if (!$approval_sqrydtls_final) {
                    return "Error In checkbutton function query 3: " . mysqli_error($con);
                }
                $getapproval_final = mysqli_fetch_object($approval_sqrydtls_final);

                $dtlsparentid = $getapproval_final->id;

                if ($getapproval_final->emp_type == 'IN') {

                    $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                    if (!$approval_empdtls) {
                        return "Error In checkbutton function query 4: " . mysqli_error($con);
                    }
                    $emparray = array();

                    while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {

                        $approval_count = mysqli_query($con, "SELECT *  FROM " . $gettable . "  WHERE " . $colfield1 . "= " . $refdata1 . " AND " . $colfield2 . "= " . $sessionid . " AND " . $colfield3 . " IN ('99','1','2') $additinol_Condition ");
                        if (!$approval_count) {
                            return "Error In checkbutton function query 5: " . mysqli_error($con);
                        }

                        $apcount = mysqli_num_rows($approval_count);

                        if ($apcount == 0) {

                            $emparray[] = $getempdtls->emp_id;
                        }
                    }

                    return $emparray = implode(",", $emparray);
                } else {
                    if ($orgn_id != '') {
                        return  getEmpIdAprv($con, $getapproval_final->emp_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                    } else {
                        return  getEmpIdAprv($con, $getapproval_final->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
                    }
                }
            } else {

                $approval_emp = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                if (!$approval_emp) {
                    return "Error In checkbutton function query 6: " . mysqli_error($con);
                }
                $check_rows = mysqli_num_rows($approval_emp);
                if ($check_rows == 0) {
                    $approval_sqrydtls_final = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0'");
                    if (!$approval_sqrydtls_final) {
                        return "Error In checkbutton function query 7: " . mysqli_error($con);
                    }

                    $getapproval_final = mysqli_fetch_object($approval_sqrydtls_final);

                    $dtlsparentid = $getapproval_final->id;

                    if ($getapproval_final->emp_type == 'IN') {

                        $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                        if (!$approval_empdtls) {
                            return "Error In checkbutton function query 8: " . mysqli_error($con);
                        }

                        $emparray = array();

                        while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {

                            $approval_count = mysqli_query($con, "SELECT *  FROM " . $gettable . "  WHERE " . $colfield1 . "= " . $refdata1 . " AND " . $colfield2 . "= " . $sessionid . " AND " . $colfield3 . " IN ('99','1','2') $additinol_Condition ");
                            if (!$approval_count) {
                                return "Error In checkbutton function query 9: " . mysqli_error($con);
                            }

                            $apcount = mysqli_num_rows($approval_count);

                            if ($apcount == 0) {

                                $emparray[] = $getempdtls->emp_id;
                            }
                        }

                        return $emparray = implode(",", $emparray);
                    } else {
                        if ($orgn_id != '') {
                            return  getEmpIdAprv($con, $getapproval_final->emp_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                        } else {
                            return  getEmpIdAprv($con, $getapproval_final->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
                        }
                    }
                } else {
                    $getapproval_emp = mysqli_fetch_object($approval_emp);

                    $dtlsparentid_emp = $getapproval_emp->id;

                    if ($getapproval_emp->emp_type == 'IN') {

                        $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid_emp'");
                        if (!$approval_empdtls) {
                            return "Error In checkbutton function query 10: " . mysqli_error($con);
                        }
                        $emparray = array();

                        while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {

                            $approval_count = mysqli_query($con, "SELECT *  FROM " . $gettable . "  WHERE " . $colfield1 . "= " . $refdata1 . " AND " . $colfield2 . "= " . $sessionid . " AND " . $colfield3 . " IN ('99','1','2') $additinol_Condition");
                            if (!$approval_count) {
                                return "Error In checkbutton function query 11: " . mysqli_error($con);
                            }

                            $apcount = mysqli_num_rows($approval_count);

                            if ($apcount == 0) {

                                $emparray[] = $getempdtls->emp_id;
                            }
                        }

                        return $emparray = implode(",", $emparray);
                    } else if ($getapproval_emp->emp_type == 'JP') {

                        $emplid = array(); // Final output: IDs pending approval

                        // Get required approver IDs (from matrix)
                        $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_jp_details WHERE parent_id = '$dtlsparentid_emp'");
                        if (!$approval_empdtls) {
                            return "Error In checkbutton function query 12: " . mysqli_error($con);
                        }
                        $requiredEmpIds = array();

                        while ($value = mysqli_fetch_assoc($approval_empdtls)) {
                            $type = $value['abbr_type'];

                            if ($type == "IN") {
                                $requiredEmpIds[] = $value['emp_id'];
                            } else {
                                if ($orgn_id != '') {
                                    $ids = getEmpIdAprv($con, $type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                                } else {
                                    $ids = getEmpIdAprv($con, $type, $project_id, $subproj_id, $dept_id, $creat_by);
                                }

                                if (!empty($ids)) {
                                    if (!is_array($ids)) {
                                        $ids = explode(',', $ids); // In case it's a comma-separated string
                                    }
                                    $requiredEmpIds = array_merge($requiredEmpIds, $ids);
                                }
                            }
                        }

                        // Ensure requiredEmpIds is unique
                        $requiredEmpIds = array_unique($requiredEmpIds);

                        // Get already approved employee IDs
                        $approval_count = mysqli_query($con, "SELECT * FROM " . $gettable . " WHERE " . $colfield1 . " = " . $refdata1 . " AND " . $colfield2 . " = " . $sessionid . " AND " . $colfield3 . " IN ('92','1','2') $additinol_Condition");
                        if (!$approval_count) {
                            return "Error In checkbutton function query 13: " . mysqli_error($con);
                        }
                        $approvedEmpIds = array();

                        while ($row = mysqli_fetch_assoc($approval_count)) {
                            $approvedEmpIds[] = $row[$colfield2];
                        }

                        // Ensure approvedEmpIds is unique
                        $approvedEmpIds = array_unique($approvedEmpIds);

                        // Get IDs that haven't approved yet
                        $emplid = array_diff($requiredEmpIds, $approvedEmpIds);

                        return $emparray = implode(",", $emplid);
                    } else if ($getapproval_emp->emp_type == 'SP') {

                        $emplid = array(); // Final output: IDs pending approval
                        $requiredEmpIds = array(); // Required approvers
                        //$approvedEmpIds = array(); // Approved employees

                        // Get required approver IDs (from matrix)
                        $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_sp_details WHERE parent_id = '$dtlsparentid_emp' AND group_id = '$group_id'");
                        if (!$approval_empdtls) {
                            return "Error In checkbutton function query 14: " . mysqli_error($con);
                        }

                        while ($value = mysqli_fetch_assoc($approval_empdtls)) {
                            $abbr_type = $value['abbr_type'];

                            if ($abbr_type == "IN") {
                                if (!empty($value['emp_id'])) {
                                    $requiredEmpIds[] = $value['emp_id'];
                                }
                            } else {
                                if (!empty($orgn_id)) {
                                    $empList = getEmpIdAprv($con, $abbr_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                                } else {
                                    $empList = getEmpIdAprv($con, $abbr_type, $project_id, $subproj_id, $dept_id, $creat_by);
                                }

                                if (!empty($empList)) {
                                    if (!is_array($empList)) {
                                        $empList = explode(',', $empList);
                                    }
                                    $requiredEmpIds = array_merge($requiredEmpIds, $empList);
                                }
                            }
                        }

                        // Already approved employee IDs
                        // $approval_count = mysqli_query($con, "SELECT * FROM $gettable WHERE $colfield1 = '$refdata1' AND $colfield2 = '$sessionid' AND $colfield3 IN ('91','1','2') $additinol_Condition $adtn_grp_Condtn");

                        // while ($row = mysqli_fetch_assoc($approval_count)) {
                        //     $approvedEmpIds[] = $row[$colfield2];
                        // }

                        // Calculate pending approvals = required - approved
                        $emplid = array_unique($requiredEmpIds);

                        // Final return as comma-separated string
                        return implode(",", $emplid);
                    } else {
                        if ($orgn_id != '') {
                            return  getEmpIdAprv($con, $getapproval_emp->emp_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                        } else {
                            return  getEmpIdAprv($con, $getapproval_emp->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
                        }
                    }
                }
            }
        } else {

            return 0;
        }
    } else if ($financial_status == '1' && $cash_range == '1') {

        if ($status != '1' && $status != '5') {

            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
            if (!$approval_sqrydtls) {
                return "Error In checkbutton function query 15: " . mysqli_error($con);
            }

            $stage_number = mysqli_num_rows($approval_sqrydtls);

            if ($stage_number == 0) {

                $approval_sqrydtls_final = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no = '0'");

                if (!$approval_sqrydtls_final) {
                    return "Error In checkbutton function query 16: " . mysqli_error($con);
                }

                $getapproval_final = mysqli_fetch_object($approval_sqrydtls_final);

                $dtlsparentid = $getapproval_final->id;

                if ($getapproval_final->emp_type == 'IN') {

                    $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                    if (!$approval_empdtls) {
                        return "Error In checkbutton function query 17: " . mysqli_error($con);
                    }

                    $emparray = array();

                    while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {



                        $approval_count = mysqli_query($con, "SELECT *  FROM " . $gettable . "  WHERE " . $colfield1 . "= " . $refdata1 . " AND " . $colfield2 . "= " . $sessionid . " AND " . $colfield3 . " IN ('99','1','2') $additinol_Condition");
                        if (!$approval_count) {
                            return "Error In checkbutton function query 18: " . mysqli_error($con);
                        }

                        $apcount = mysqli_num_rows($approval_count);

                        if ($apcount == 0) {

                            $emparray[] = $getempdtls->emp_id;
                        }
                    }

                    return $emparray = implode(",", $emparray);
                } else {
                    if ($orgn_id != '') {
                        return  getEmpIdAprv($con, $getapproval_final->emp_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                    } else {
                        return  getEmpIdAprv($con, $getapproval_final->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
                    }
                }
            } else {

                $approval_emp = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                if (!$approval_emp) {
                    return "Error In checkbutton function query 19: " . mysqli_error($con);
                }
                $check_rows = mysqli_num_rows($approval_emp);
                if ($check_rows == 0) {
                    $approval_sqrydtls_final = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no = '0'");
                    if (!$approval_sqrydtls_final) {
                        return "Error In checkbutton function query 20: " . mysqli_error($con);
                    }

                    $getapproval_final = mysqli_fetch_object($approval_sqrydtls_final);

                    $dtlsparentid = $getapproval_final->id;

                    if ($getapproval_final->emp_type == 'IN') {

                        $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");

                        if (!$approval_empdtls) {
                            return "Error In checkbutton function query 21: " . mysqli_error($con);
                        }

                        $emparray = array();

                        while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {



                            $approval_count = mysqli_query($con, "SELECT *  FROM " . $gettable . "  WHERE " . $colfield1 . "= " . $refdata1 . " AND " . $colfield2 . "= " . $sessionid . " AND " . $colfield3 . " IN ('99','1','2') $additinol_Condition");
                            if (!$approval_count) {
                                return "Error In checkbutton function query 22: " . mysqli_error($con);
                            }

                            $apcount = mysqli_num_rows($approval_count);

                            if ($apcount == 0) {

                                $emparray[] = $getempdtls->emp_id;
                            }
                        }

                        return $emparray = implode(",", $emparray);
                    } else {
                        if ($orgn_id != '') {
                            return  getEmpIdAprv($con, $getapproval_final->emp_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                        } else {
                            return  getEmpIdAprv($con, $getapproval_final->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
                        }
                    }
                } else {
                    $getapproval_emp = mysqli_fetch_object($approval_emp);

                    $dtlsparentid_emp = $getapproval_emp->id;

                    if ($getapproval_emp->emp_type == 'IN') {

                        $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid_emp'");

                        if (!$approval_empdtls) {
                            return "Error In checkbutton function query 23: " . mysqli_error($con);
                        }

                        $emparray = array();

                        while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {



                            $approval_count = mysqli_query($con, "SELECT *  FROM " . $gettable . "  WHERE " . $colfield1 . "= " . $refdata1 . " AND " . $colfield2 . "= " . $sessionid . " AND " . $colfield3 . " IN ('99','1','2') $additinol_Condition");
                            if (!$approval_count) {
                                return "Error In checkbutton function query 24: " . mysqli_error($con);
                            }

                            $apcount = mysqli_num_rows($approval_count);

                            if ($apcount == 0) {

                                $emparray[] = $getempdtls->emp_id;
                            }
                        }

                        return $emparray = implode(",", $emparray);
                    } else if ($getapproval_emp->emp_type == 'JP') {

                        $emplid = array(); // Final output: IDs pending approval

                        // Get required approver IDs (from matrix)
                        $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_jp_details WHERE parent_id = '$dtlsparentid_emp'");
                        if (!$approval_empdtls) {
                            return "Error In checkbutton function query 25: " . mysqli_error($con);
                        }
                        $requiredEmpIds = array();

                        while ($value = mysqli_fetch_assoc($approval_empdtls)) {
                            $type = $value['abbr_type'];

                            if ($type == "IN") {
                                $requiredEmpIds[] = $value['emp_id'];
                            } else {
                                if ($orgn_id != '') {
                                    $ids = getEmpIdAprv($con, $type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                                } else {
                                    $ids = getEmpIdAprv($con, $type, $project_id, $subproj_id, $dept_id, $creat_by);
                                }

                                if (!empty($ids)) {
                                    if (!is_array($ids)) {
                                        $ids = explode(',', $ids); // In case it's a comma-separated string
                                    }
                                    $requiredEmpIds = array_merge($requiredEmpIds, $ids);
                                }
                            }
                        }

                        // Ensure requiredEmpIds is unique
                        $requiredEmpIds = array_unique($requiredEmpIds);

                        // Get already approved employee IDs
                        $approval_count = mysqli_query($con, "SELECT * FROM " . $gettable . " WHERE " . $colfield1 . " = " . $refdata1 . " AND " . $colfield2 . " = " . $sessionid . " AND " . $colfield3 . " IN ('92','1','2') $additinol_Condition");
                        if (!$approval_count) {
                            return "Error In checkbutton function query 26: " . mysqli_error($con);
                        }
                        $approvedEmpIds = array();

                        while ($row = mysqli_fetch_assoc($approval_count)) {
                            $approvedEmpIds[] = $row[$colfield2];
                        }

                        // Ensure approvedEmpIds is unique
                        $approvedEmpIds = array_unique($approvedEmpIds);

                        // Get IDs that haven't approved yet
                        $emplid = array_diff($requiredEmpIds, $approvedEmpIds);

                        return $emparray = implode(",", $emplid);
                    } else if ($getapproval_emp->emp_type == 'SP') {

                        $emplid = array(); // Final output: IDs pending approval
                        $requiredEmpIds = array(); // Required approvers
                        //$approvedEmpIds = array(); // Approved employees

                        // Get required approver IDs (from matrix)
                        $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_sp_details WHERE parent_id = '$dtlsparentid_emp' AND group_id = '$group_id'");

                        if (!$approval_empdtls) {
                            return "Error In checkbutton function query 27: " . mysqli_error($con);
                        }

                        while ($value = mysqli_fetch_assoc($approval_empdtls)) {
                            $abbr_type = $value['abbr_type'];

                            if ($abbr_type == "IN") {
                                if (!empty($value['emp_id'])) {
                                    $requiredEmpIds[] = $value['emp_id'];
                                }
                            } else {
                                if (!empty($orgn_id)) {
                                    $empList = getEmpIdAprv($con, $abbr_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                                } else {
                                    $empList = getEmpIdAprv($con, $abbr_type, $project_id, $subproj_id, $dept_id, $creat_by);
                                }

                                if (!empty($empList)) {
                                    if (!is_array($empList)) {
                                        $empList = explode(',', $empList);
                                    }
                                    $requiredEmpIds = array_merge($requiredEmpIds, $empList);
                                }
                            }
                        }

                        // Already approved employee IDs
                        // $approval_count = mysqli_query($con, "SELECT * FROM $gettable WHERE $colfield1 = '$refdata1' AND $colfield2 = '$sessionid' AND $colfield3 IN ('91','1','2') $additinol_Condition $adtn_grp_Condtn");

                        // while ($row = mysqli_fetch_assoc($approval_count)) {
                        //     $approvedEmpIds[] = $row[$colfield2];
                        // }

                        // Calculate pending approvals = required - approved
                        $emplid = array_unique($requiredEmpIds);

                        // Final return as comma-separated string
                        return implode(",", $emplid);
                    } else {
                        if ($orgn_id != '') {
                            return  getEmpIdAprv($con, $getapproval_emp->emp_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                        } else {
                            return  getEmpIdAprv($con, $getapproval_emp->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
                        }
                    }
                }
            }
        } else {

            return 0;
        }
    }
}
//List Status With

/*parameter details used in payliststatuswith -
2.menuid : based on approval matrix menu linl
3.stage_no : stage number(value) of main table
4.status : main table status (value) of main table
5.project_id='' : project id value if it is available in your respective section.
6.subproj_id='' :sub project id value if it is available in your respective section.
7.dept_id='' : pass employee id as per requirement and get department id and share that value here.
8.request_amount='' : pass request amount if amount is available in your part.
9.creat_by='' : these field is used to get reporting authority (so pass those emp id to which reporting authority you need )
$dtlstable = history details table name
$dtlsrefidcol =  parent id coulmn name in history details table
$dtlsapprovercol = approvr id column name from history details table
$dtlsstatuscol = status column name from history details  
$tblid = primary key of main table 
$refid =parent id of main table 
$stageColumnHistory  = This is name of Stage_number column in History table
Note : stage number for history table should be passed.
*/
function payliststatuswith($con, $menuid, $stage_no, $status, $project_id = '', $subproj_id = '', $dept_id = '', $request_amount = '', $creat_by = '', $dtlstable = "", $dtlsrefidcol = "", $dtlsapprovercol = "", $dtlsstatuscol = "", $tblid = "", $refid = "", $stageColumnHistory = '', $orgn_id = '', $group_id_nm = '', $group_id = '', $main_table_nm = '', $main_table_stat_nm = '', $main_table_stg_nm = '')
{ // For showing pending with

    // if ($dtlstable == "" || $dtlsrefidcol == "" || $dtlsapprovercol == "" || $dtlsstatuscol == "" || $tblid == "" || $refid == "" || $stageColumnHistory == '' || $orgn_id == '' || $group_id_nm == '' || $group_id == '' || $main_table_nm == '' || $main_table_stat_nm == '' || $main_table_stg_nm == '') {

    //     $approver = "Error: Missing required parameters. Please check the function call.";

    //     return $approver;
    // }
    if ($stageColumnHistory != '') {
        $additinol_Condition  = " AND " . $stageColumnHistory . "= " . $stage_no . " ";
    } else {
        $additinol_Condition = " ";
    }
    if ($group_id_nm != '') {

        $adtn_grp_Condtn  = " AND " . $group_id_nm . " = " . $group_id . " ";
    }
    if ($menuid != '') {
        $approval_sqry = mysqli_query($con, "SELECT id,financial_status,cash_range_req FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");
        if (!$approval_sqry) {
            return "Error In payliststatuswith function query 1: " . mysqli_error($con);
        }
        $existCount = mysqli_num_rows($approval_sqry);
        if ($existCount == 1) { 
            $getapproval = mysqli_fetch_object($approval_sqry);
            $parent_id = $getapproval->id;
            $financial_status = $getapproval->financial_status;
            $cash_range = $getapproval->cash_range_req;
            if ($parent_id != '') {
                if ($financial_status == '1' && $cash_range == '1') {
                    if ($status == '0' || $status == '2') {
                        $approval_sqrydtls = mysqli_query($con, "SELECT id FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                        if (!$approval_sqrydtls) {
                            return "Error In payliststatuswith function query 2: " . mysqli_error($con);
                        }
                        $stage_count = mysqli_num_rows($approval_sqrydtls);
                        if ($stage_count == 0) {
                            $approval_sqrydtls = mysqli_query($con, "SELECT id,emp_type FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND Stage_no = 0");
                            if (!$approval_sqrydtls) {
                                return "Error In payliststatuswith function query 3: " . mysqli_error($con);
                            }
                            $emparray = array();
                            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                            $dtlsparentid = $getapprovaldtls->id;
                            if ($getapprovaldtls->emp_type == 'IN') {
                                $approval_empdtls = mysqli_query($con, "SELECT emp_id FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                                if (!$approval_empdtls) {
                                    return "Error In payliststatuswith function query 4: " . mysqli_error($con);
                                }
                                while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {
                                    $empappid = $getempdtls->emp_id;
                                    $approval_count = mysqli_query($con, "SELECT id  FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsapprovercol = '$empappid' AND $dtlsstatuscol IN ('99','1','2') $additinol_Condition");
                                    if (!$approval_count) {
                                        return "Error In payliststatuswith function query 5: " . mysqli_error($con);
                                    }
                                    if (mysqli_num_rows($approval_count) == 0) {
                                        $empdtlsqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '" . $empappid . "'");
                                        if (!$empdtlsqry) {
                                            return "Error In payliststatuswith function query 6: " . mysqli_error($con);
                                        }
                                        $fetchempdtls = mysqli_fetch_object($empdtlsqry);
                                        $emparray[] = $fetchempdtls->fullname;
                                    } else {
                                        continue;
                                    }
                                }
                            } else {
                                if ($orgn_id != '') {
                                    $empdata = getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                                } else {
                                    $empdata = getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
                                }

                                $empdata = explode(',', $empdata);
                                $emparray = getEmpByName($con, $empdata);
                            }
                            return "Pending With " . $approver = implode(", ", $emparray);
                        } else {
                            $approval_sqrydtls = mysqli_query($con, "SELECT id,emp_type FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                            if (!$approval_sqrydtls) {
                                return "Error In payliststatuswith function query 7: " . mysqli_error($con);
                            }
                            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                            $emparray = array();
                            $dtlsparentid = $getapprovaldtls->id;
                            if ($getapprovaldtls->emp_type == 'IN') {
                                $approval_empdtls = mysqli_query($con, "SELECT emp_id FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                                if (!$approval_empdtls) {
                                    return "Error In payliststatuswith function query 8: " . mysqli_error($con);
                                }

                                $currentEmpIds = [];
                                while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {
                                    $currentEmpIds[] = $getempdtls->emp_id;
                                }
                                $totalRequiredApprovers = count($currentEmpIds);
                                if ($totalRequiredApprovers > 0) {
                                    // Get how many of these employees have already approved
                                    $empIdsString = implode("','", $currentEmpIds);

                                    $approval_count_sql = "SELECT COUNT(id) as approved_count 
                                                        FROM $dtlstable 
                                                        WHERE $dtlsrefidcol = '$refid' 
                                                        AND $dtlsapprovercol IN ('$empIdsString') 
                                                        AND $dtlsstatuscol IN ('99','1','2') 
                                                        $additinol_Condition";

                                    $approval_count_res = mysqli_query($con, $approval_count_sql);
                                    if (!$approval_count_res) {
                                        return "Error In payliststatuswith function query 9: " . mysqli_error($con);
                                    }
                                    $approval_count_data = mysqli_fetch_object($approval_count_res);
                                    $approvedCount = $approval_count_data->approved_count;

                                    // Check if all required have approved
                                    if ($approvedCount == $totalRequiredApprovers) {
                                        $updatestage = $stage_no + 1;

                                        // Main table update
                                        // $result = "UPDATE `$main_table_nm` 
                                        //         SET `$main_table_stat_nm` = '2', 
                                        //             `$main_table_stg_nm` = '$updatestage' 
                                        //         WHERE $tblid = '$refid'";

                                        // if (mysqli_query($con, $result)) {
                                        //     // History table update
                                        //     $sql = "UPDATE `$dtlstable` 
                                        //             SET `$dtlsstatuscol` = 93, 
                                        //                 `$stageColumnHistory` = '$updatestage', 
                                        //                 `$group_id_nm` = '1' 
                                        //             WHERE $dtlsrefidcol = '$refid' AND $dtlsstatuscol IN (91,92,99) AND $stageColumnHistory = '$stage_no'";

                                        //     mysqli_query($con, $sql);
                                        // }
                                    } else {
                                        // Optional: If not yet approved by all → list pending names
                                        foreach ($currentEmpIds as $empid) {
                                            $check = mysqli_query($con, "SELECT id FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsapprovercol = '$empid' AND $dtlsstatuscol IN ('99','1','2') $additinol_Condition");

                                            if (!$check) {
                                                return "Error In payliststatuswith function query 10: " . mysqli_error($con);
                                            }
                                            if (mysqli_num_rows($check) == 0) {
                                                $empdtlsqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$empid'");
                                                $fetchempdtls = mysqli_fetch_object($empdtlsqry);
                                                $emparray[] = $fetchempdtls->fullname;
                                            }
                                        }
                                    }
                                }
                            } else if ($getapprovaldtls->emp_type == 'JP') {
                                $abbrArray = [];

                                // Step 1: Collect all abbr_type and emp_id into an array
                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_jp_details WHERE parent_id = '$dtlsparentid'");
                                if (!$approval_empdtls) {
                                    return "Error In payliststatuswith function query 11: " . mysqli_error($con);
                                }
                                while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {
                                    $abbrArray[] = [
                                        'abbr_type' => $getempdtls->abbr_type,
                                        'emp_id' => $getempdtls->emp_id
                                    ];
                                }

                                // Step 2: Process each abbr_type
                                foreach ($abbrArray as $entry) {
                                    $abbrtype = $entry['abbr_type'];
                                    $empappid = $entry['emp_id'];

                                    if ($abbrtype == 'IN') {
                                        $approval_count = mysqli_query($con, "SELECT id FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsapprovercol = '$empappid' AND $dtlsstatuscol IN ('92','1','2') $additinol_Condition");
                                        if (!$approval_count) {
                                            return "Error In payliststatuswith function query 12: " . mysqli_error($con);
                                        }
                                        if (mysqli_num_rows($approval_count) == 0) {
                                            $empdtlsqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$empappid'");
                                            $fetchempdtls = mysqli_fetch_object($empdtlsqry);
                                            if ($fetchempdtls) {
                                                $emparray[] = $fetchempdtls->fullname;
                                            }
                                        }
                                    } else {
                                        if ($orgn_id != '') {
                                            $empdata = getEmpIdAprv($con, $abbrtype, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                                        } else {
                                            $empdata = getEmpIdAprv($con, $abbrtype, $project_id, $subproj_id, $dept_id, $creat_by);
                                        }
                                        $approval_count = mysqli_query($con, "SELECT id FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsstatuscol IN ('92','1','2') AND $dtlsapprovercol = '$empdata' $additinol_Condition");
                                        if (!$approval_count) {
                                            return "Error In payliststatuswith function query 13: " . mysqli_error($con);
                                        }
                                        if (mysqli_num_rows($approval_count) == 0) {
                                            $empdata = array_unique(explode(',', $empdata));
                                            $emparray = array_merge($emparray, getEmpByName($con, $empdata));
                                        }
                                    }
                                }

                                // Final step: make sure full name results are unique
                                $jpaprvr_count = count($emparray);
                                if ($jpaprvr_count == 0) {
                                    $updatestage = $stage_no + 1;

                                    // Main table update
                                    // $result = "UPDATE `$main_table_nm` 
                                    //         SET `$main_table_stat_nm` = '2', 
                                    //             `$main_table_stg_nm` = '$updatestage' 
                                    //         WHERE $tblid = '$refid'";

                                    // if (mysqli_query($con, $result)) {
                                    //     // History table update
                                    //     $sql = "UPDATE `$dtlstable` 
                                    //             SET `$dtlsstatuscol` = 93, 
                                    //                 `$stageColumnHistory` = '$updatestage', 
                                    //                 `$group_id_nm` = '1' 
                                    //             WHERE $dtlsrefidcol = '$refid' AND $dtlsstatuscol IN (91,92,99) AND $stageColumnHistory = '$stage_no'";

                                    //     mysqli_query($con, $sql);
                                    // }
                                } else {
                                    $emparray = array_unique($emparray);
                                }
                            } else if ($getapprovaldtls->emp_type == 'SP') {
                                $abbrArray = [];
                                // Step 1: Collect all abbr_type and emp_id into an array
                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_sp_details WHERE parent_id = '$dtlsparentid' AND group_id = '$group_id'");
                                if (!$approval_empdtls) {
                                    return "Error In payliststatuswith function query 14: " . mysqli_error($con);
                                }
                                while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {
                                    $abbrArray[] = [
                                        'abbr_type' => $getempdtls->abbr_type,
                                        'emp_id' => $getempdtls->emp_id
                                    ];
                                }

                                // Step 2: Process each abbr_type
                                foreach ($abbrArray as $entry) {
                                    $abbrtype = $entry['abbr_type'];
                                    $empappid = $entry['emp_id'];

                                    if ($abbrtype == 'IN') {
                                        $approval_count = mysqli_query($con, "SELECT id FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsapprovercol = '$empappid' AND $dtlsstatuscol IN ('91','1','2') $additinol_Condition $adtn_grp_Condtn");
                                        if (!$approval_count) {
                                            return "Error In payliststatuswith function query 15: " . mysqli_error($con);
                                        }
                                        if (mysqli_num_rows($approval_count) >= 0) {
                                            $empdtlsqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$empappid'");
                                            $fetchempdtls = mysqli_fetch_object($empdtlsqry);
                                            if ($fetchempdtls) {
                                                $emparray[] = $fetchempdtls->fullname;
                                            }
                                        }
                                    } else {
                                        if ($orgn_id != '') {
                                            $empdata = getEmpIdAprv($con, $abbrtype, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                                        } else {
                                            $empdata = getEmpIdAprv($con, $abbrtype, $project_id, $subproj_id, $dept_id, $creat_by);
                                        }
                                        $approval_count = mysqli_query($con, "SELECT id FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsstatuscol IN ('91','1','2') AND $dtlsapprovercol = '$empdata' $additinol_Condition $adtn_grp_Condtn");
                                        if (!$approval_count) {
                                            return "Error In payliststatuswith function query 16: " . mysqli_error($con);
                                        }
                                        if (mysqli_num_rows($approval_count) >= 0) {
                                            $empdata = array_unique(explode(',', $empdata));
                                            $emparray = array_merge($emparray, getEmpByName($con, $empdata));
                                        }
                                    }
                                }

                                // Final step: make sure full name results are unique
                                $spaprvr_count = count($emparray);
                                if ($spaprvr_count == 0) {
                                    $updatestage = $stage_no + 1;

                                    // Main table update
                                    // $result = "UPDATE `$main_table_nm` 
                                    //         SET `$main_table_stat_nm` = '2', 
                                    //             `$main_table_stg_nm` = '$updatestage' 
                                    //         WHERE $tblid = '$refid'";

                                    // if (mysqli_query($con, $result)) {
                                    //     // History table update
                                    //     $sql = "UPDATE `$dtlstable` 
                                    //             SET `$dtlsstatuscol` = 93, 
                                    //                 `$stageColumnHistory` = '$updatestage', 
                                    //                 `$group_id_nm` = '1' 
                                    //             WHERE $dtlsrefidcol = '$refid' AND $dtlsstatuscol IN (91,92,99) AND $stageColumnHistory = '$stage_no'";

                                    //     mysqli_query($con, $sql);
                                    // }
                                } else {
                                    $emparray = $emparray;
                                }
                            } else {
                                if ($orgn_id != '') {
                                    $empdata = getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                                } else {
                                    $empdata = getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
                                }
                                $empdata = explode(',', $empdata);
                                $emparray = getEmpByName($con, $empdata);
                            }
                            return "Pending With " . $approver = implode(", ", $emparray);
                        }
                    }
                } else {
                    if ($status == '0' || $status == '2') {
                        $approval_sqrydtls = mysqli_query($con, "SELECT id FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                        if (!$approval_sqrydtls) {
                            return "Error In payliststatuswith function query 17: " . mysqli_error($con);
                        }
                        $stage_count = mysqli_num_rows($approval_sqrydtls);
                        if ($stage_count == 0) {
                            $approval_sqrydtls = mysqli_query($con, "SELECT id,emp_type FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
                            if (!$approval_sqrydtls) {
                                return "Error In payliststatuswith function query 18: " . mysqli_error($con);
                            }
                            $emparray = array();
                            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                            $dtlsparentid = $getapprovaldtls->id;
                            if ($getapprovaldtls->emp_type == 'IN') {
                                $approval_empdtls = mysqli_query($con, "SELECT emp_id FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                                 if (!$approval_empdtls) {
                                    return "Error In payliststatuswith function query 19: " . mysqli_error($con);
                                }
                                while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {
                                    $empappid = $getempdtls->emp_id;

                                    $approval_count = mysqli_query($con, "SELECT id  FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsapprovercol = '$empappid' AND $dtlsstatuscol IN ('99','1','2') $additinol_Condition");
                                    
                                      if (!$approval_count) {
                                        return "Error In payliststatuswith function query 20: " . mysqli_error($con);
                                    }

                                    if (mysqli_num_rows($approval_count) == 0) {
                                        $empdtlsqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '" . $empappid . "'");
                                        $fetchempdtls = mysqli_fetch_object($empdtlsqry);
                                        $emparray[] = $fetchempdtls->fullname;
                                    } else {
                                        continue;
                                    }
                                }
                            } else {
                                if ($orgn_id != '') {
                                    $empdata = getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                                } else {
                                    $empdata = getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
                                }
                                $empdata = explode(',', $empdata);
                                $emparray = getEmpByName($con, $empdata);
                            }
                            return "Pending With " . $approver = implode(", ", $emparray);
                        } else {
                            $approval_sqrydtls = mysqli_query($con, "SELECT id,emp_type FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                            if (!$getapprovaldtls) {
                                return "Error In payliststatuswith function query 21: " . mysqli_error($con);
                            }
                            $emparray = array();
                            $dtlsparentid = $getapprovaldtls->id;
                            if ($getapprovaldtls->emp_type == 'IN') {
                                // Get all current active employees
                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                                if (!$approval_empdtls) {
                                    return "Error In payliststatuswith function query 22: " . mysqli_error($con);
                                }

                                $currentEmpIds = [];
                                while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {
                                    $currentEmpIds[] = $getempdtls->emp_id;
                                }

                                $totalRequiredApprovers = count($currentEmpIds);

                                if ($totalRequiredApprovers > 0) {
                                    // Get how many of these employees have already approved
                                    $empIdsString = implode("','", $currentEmpIds);

                                    $approval_count_sql = "SELECT COUNT(id) as approved_count 
                                                        FROM $dtlstable 
                                                        WHERE $dtlsrefidcol = '$refid' 
                                                        AND $dtlsapprovercol IN ('$empIdsString') 
                                                        AND $dtlsstatuscol IN ('99','1','2') 
                                                        $additinol_Condition";

                                    $approval_count_res = mysqli_query($con, $approval_count_sql);
                                    if (!$approval_count_res) {
                                        return "Error In payliststatuswith function query 23: " . mysqli_error($con);
                                    }
                                    $approval_count_data = mysqli_fetch_object($approval_count_res);
                                    $approvedCount = $approval_count_data->approved_count;

                                    // Check if all required have approved
                                    if ($approvedCount == $totalRequiredApprovers) {
                                        $updatestage = $stage_no + 1;

                                        // Main table update
                                        // $result = "UPDATE `$main_table_nm` 
                                        //         SET `$main_table_stat_nm` = '2', 
                                        //             `$main_table_stg_nm` = '$updatestage' 
                                        //         WHERE $tblid = '$refid'";

                                        // if (mysqli_query($con, $result)) {
                                        //     // History table update
                                        //     $sql = "UPDATE `$dtlstable` 
                                        //             SET `$dtlsstatuscol` = 93, 
                                        //                 `$stageColumnHistory` = '$updatestage', 
                                        //                 `$group_id_nm` = '1' 
                                        //             WHERE $dtlsrefidcol = '$refid' AND $dtlsstatuscol IN (91,92,99) AND $stageColumnHistory = '$stage_no'";

                                        //     mysqli_query($con, $sql);
                                        // }
                                    } else {
                                        // Optional: If not yet approved by all → list pending names
                                        foreach ($currentEmpIds as $empid) {
                                            $check = mysqli_query($con, "SELECT id FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsapprovercol = '$empid' AND $dtlsstatuscol IN ('99','1','2') $additinol_Condition");
                                            if (!$check) {
                                                return "Error In getapprover function query 24: " . mysqli_error($con);
                                            }

                                            if (mysqli_num_rows($check) == 0) {
                                                $empdtlsqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$empid'");
                                                if (!$empdtlsqry) {
                                                    return "Error In getapprover function query 25: " . mysqli_error($con);
                                                }
                                                $fetchempdtls = mysqli_fetch_object($empdtlsqry);
                                                $emparray[] = $fetchempdtls->fullname;
                                            }
                                        }
                                    }
                                }
                            } else if ($getapprovaldtls->emp_type == 'JP') {
                                $abbrArray = [];

                                // Step 1: Collect all abbr_type and emp_id into an array
                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_jp_details WHERE parent_id = '$dtlsparentid'");
                                if (!$approval_empdtls) {
                                    return "Error In payliststatuswith function query 26: " . mysqli_error($con);
                                }
                                while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {
                                    $abbrArray[] = [
                                        'abbr_type' => $getempdtls->abbr_type,
                                        'emp_id' => $getempdtls->emp_id
                                    ];
                                }

                                // Step 2: Process each abbr_type
                                foreach ($abbrArray as $entry) {
                                    $abbrtype = $entry['abbr_type'];
                                    $empappid = $entry['emp_id'];

                                    if ($abbrtype == 'IN') {
                                        $approval_count = mysqli_query($con, "SELECT id FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsapprovercol = '$empappid' AND $dtlsstatuscol IN ('92','1','2') $additinol_Condition");
                                        if (!$approval_count) {
                                            return "Error In payliststatuswith function query 27: " . mysqli_error($con);
                                        }

                                        if (mysqli_num_rows($approval_count) == 0) {
                                            $empdtlsqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$empappid'");
                                            $fetchempdtls = mysqli_fetch_object($empdtlsqry);
                                            if ($fetchempdtls) {
                                                $emparray[] = $fetchempdtls->fullname;
                                            }
                                        }
                                    } else {
                                        if ($orgn_id != '') {
                                            $empdata = getEmpIdAprv($con, $abbrtype, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                                        } else {
                                            $empdata = getEmpIdAprv($con, $abbrtype, $project_id, $subproj_id, $dept_id, $creat_by);
                                        }
                                        $approval_count = mysqli_query($con, "SELECT id FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsstatuscol IN ('92','1','2') AND $dtlsapprovercol = '$empdata' $additinol_Condition");
                                        if (!$approval_count) {
                                            return "Error In payliststatuswith function query 28: " . mysqli_error($con);
                                        }
                                        if (mysqli_num_rows($approval_count) == 0) {
                                            $empdata = array_unique(explode(',', $empdata));
                                            $emparray = array_merge($emparray, getEmpByName($con, $empdata));
                                        }
                                    }
                                }

                                // Final step: make sure full name results are unique
                                $jpaprvr_count = count($emparray);
                                if ($jpaprvr_count == 0) {
                                    $updatestage = $stage_no + 1;

                                    // Main table update
                                    // $result = "UPDATE `$main_table_nm` 
                                    //         SET `$main_table_stat_nm` = '2', 
                                    //             `$main_table_stg_nm` = '$updatestage' 
                                    //         WHERE $tblid = '$refid'";

                                    // if (mysqli_query($con, $result)) {
                                    //     // History table update
                                    //     $sql = "UPDATE `$dtlstable` 
                                    //             SET `$dtlsstatuscol` = 93, 
                                    //                 `$stageColumnHistory` = '$updatestage', 
                                    //                 `$group_id_nm` = '1' 
                                    //             WHERE $dtlsrefidcol = '$refid' AND $dtlsstatuscol IN (91,92,99) AND $stageColumnHistory = '$stage_no'";

                                    //     mysqli_query($con, $sql);
                                    // }
                                } else {
                                    $emparray = array_unique($emparray);
                                }
                            } else if ($getapprovaldtls->emp_type == 'SP') {
                                $abbrArray = [];
                                // Step 1: Collect all abbr_type and emp_id into an array
                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_sp_details WHERE parent_id = '$dtlsparentid' AND group_id = '$group_id'");
                                if (!$approval_empdtls) {
                                    return "Error In payliststatuswith function query 29: " . mysqli_error($con);
                                }
                                while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {
                                    $abbrArray[] = [
                                        'abbr_type' => $getempdtls->abbr_type,
                                        'emp_id' => $getempdtls->emp_id
                                    ];
                                }

                                // Step 2: Process each abbr_type
                                foreach ($abbrArray as $entry) {
                                    $abbrtype = $entry['abbr_type'];
                                    $empappid = $entry['emp_id'];

                                    if ($abbrtype == 'IN') {
                                        $approval_count = mysqli_query($con, "SELECT id FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsapprovercol = '$empappid' AND $dtlsstatuscol IN ('91','1','2') $additinol_Condition $adtn_grp_Condtn");
                                        if (!$approval_count) {
                                            return "Error In payliststatuswith function query 30: " . mysqli_error($con);
                                        }
                                        if (mysqli_num_rows($approval_count) >= 0) {
                                            $empdtlsqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$empappid'");
                                            $fetchempdtls = mysqli_fetch_object($empdtlsqry);
                                            if ($fetchempdtls) {
                                                $emparray[] = $fetchempdtls->fullname;
                                            }
                                        }
                                    } else {
                                        if ($orgn_id != '') {
                                            $empdata = getEmpIdAprv($con, $abbrtype, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                                        } else {
                                            $empdata = getEmpIdAprv($con, $abbrtype, $project_id, $subproj_id, $dept_id, $creat_by);
                                        }
                                        $approval_count = mysqli_query($con, "SELECT id FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsstatuscol IN ('91','1','2') AND $dtlsapprovercol = '$empdata' $additinol_Condition $adtn_grp_Condtn");
                                        if (mysqli_num_rows($approval_count) >= 0) {
                                            $empdata = array_unique(explode(',', $empdata));
                                            $emparray = array_merge($emparray, getEmpByName($con, $empdata));
                                        }
                                    }
                                }

                                // Final step: make sure full name results are unique
                                $spaprvr_count = count($emparray);
                                if ($spaprvr_count == 0) {
                                    $updatestage = $stage_no + 1;

                                    // Main table update
                                    // $result = "UPDATE `$main_table_nm` 
                                    //         SET `$main_table_stat_nm` = '2', 
                                    //             `$main_table_stg_nm` = '$updatestage' 
                                    //         WHERE $tblid = '$refid'";

                                    // if (mysqli_query($con, $result)) {
                                    //     // History table update
                                    //     $sql = "UPDATE `$dtlstable` 
                                    //             SET `$dtlsstatuscol` = 93, 
                                    //                 `$stageColumnHistory` = '$updatestage', 
                                    //                 `$group_id_nm` = '1' 
                                    //             WHERE $dtlsrefidcol = '$refid' AND $dtlsstatuscol IN (91,92,99) AND $stageColumnHistory = '$stage_no'";

                                    //     mysqli_query($con, $sql);
                                    // }
                                } else {
                                    $emparray = $emparray;
                                }
                            } else {
                                if ($orgn_id != '') {
                                    $empdata = getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                                } else {
                                    $empdata = getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
                                }
                                $empdata = explode(',', $empdata);
                                $emparray = getEmpByName($con, $empdata);
                            }
                            return "Pending With " . $approver = implode(", ", $emparray);
                        }
                    }
                }
            } else {
                $approver = "No One Assign To This";
                return $approver;
            }
        } else {
            $approver = "No One Assign To This";
            return $approver;
        }
    } else {
        $approver = "No One Assign To This";
        return $approver;
    }
}

/*
1.menuid : menu id in which approval is set.gettotal_otherpaymentcount
2.stage_no : stage value which is store in your main table.
3.status : status value which is store in main table.
4.project_id='' : project id if your section have project id.
5.subproj_id='' : subproject id if your section have sub project id 
6.dept_id='' : dept id should get from created by (but it is varies as per module requirement)
7.request_amount='': Amount if it is available in your module.
8.creat_by='' created by id (means record is raised by whom)
9. histry_dtls = '' : history table name
10. refcol_nm = '' : History table's foreign key Column Name
11. rec_id = '' : main table id value
12.stscolmn = '' : history table status column name
13. hstg_nm = '' : history table stage column name
14. dtlsapprovercol = '' : history table approver column name
*/
//  Approver
function getapprover($con, $menuid, $stage_no, $status, $project_id = '', $subproj_id = '', $dept_id = '', $request_amount = '', $creat_by = '', $histry_dtls = '', $refcol_nm = '', $rec_id = '', $stscolmn = '', $hstg_nm = '', $dtlsapprovercol = '', $orgn_id = '', $group_id_nm = '', $group_id = '')
{
    if ($dtlsapprovercol != '') {
        $dtlsapprovercol = "$dtlsapprovercol";
    }
    $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");
    if (!$approval_sqry) {
        return "Error In getapprover function query 1: " . mysqli_error($con);
    }
    $getapproval = mysqli_fetch_object($approval_sqry);

    $parent_id = $getapproval->id;

    $financial_status = $getapproval->financial_status;

    $cash_range = $getapproval->cash_range_req;

    if ($parent_id != '') {

        if ($financial_status == '0' || ($financial_status == '1' && $cash_range == '0')) {

            if ($status == '0' || $status == '2') {

                $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                if (!$approval_sqrydtls) {
                    return "Error In getapprover function query 2: " . mysqli_error($con);
                }
                $stage_count = mysqli_num_rows($approval_sqrydtls);

                if ($stage_count == 0) {

                    $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
                    if (!$approval_sqrydtls) {
                        return "Error In getapprover function query 3: " . mysqli_error($con);
                    }

                    $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

                    $dtlsparentid = $getapprovaldtls->id;
                    $dtls_parallel = $getapprovaldtls->is_parallel;

                    if ($getapprovaldtls->emp_type == 'IN') {
                        if ($dtls_parallel == '1') {
                            $emplid = array();
                            $approval_count = mysqli_query($con, "SELECT * FROM `$histry_dtls` WHERE `$refcol_nm` = '$rec_id' AND `$stscolmn` IN ('99','1','2') AND `$hstg_nm` = '$stage_no' ");
                            if (!$approval_count) {
                                return "Error In getapprover function query 4: " . mysqli_error($con);
                            }
                            $emplyid = array();
                            foreach ($approval_count as $key => $value) {
                                $emplyid[] = $value[$dtlsapprovercol];
                            }


                            $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                            if (!$approval_empdtls) {
                                return "Error In getapprover function query 5: " . mysqli_error($con);
                            }
                            $emplyeeid = array();
                            foreach ($approval_empdtls as $key => $value) {
                                $emplyeeid[] = $value['emp_id'];
                            }
                            $emplid = array_diff($emplyeeid, $emplyid);
                        } else {

                            $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                            if (!$approval_empdtls) {
                                return "Error In getapprover function query 6: " . mysqli_error($con);
                            }

                            $emplid = array();

                            foreach ($approval_empdtls as $key => $value) {

                                $emplid[] = $value['emp_id'];
                            }
                        }

                        return $employeeid = implode(",", $emplid);
                    } else {
                        if ($orgn_id != '') {
                            return getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                        } else {
                            return getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
                        }
                    }
                } else {

                    $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                    if (!$approval_sqrydtls) {
                        return "Error In getapprover function query 7: " . mysqli_error($con);
                    }
                    $check_rows = mysqli_num_rows($approval_sqrydtls);
                    if ($check_rows == 0) {
                        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
                        if (!$approval_sqrydtls) {
                            return "Error In getapprover function query 8: " . mysqli_error($con);
                        }
                        $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

                        $dtlsparentid = $getapprovaldtls->id;
                        $dtls_parallel = $getapprovaldtls->is_parallel;

                        if ($getapprovaldtls->emp_type == 'IN') {
                            if ($dtls_parallel == '1') {
                                $emplid = array();
                                $approval_count = mysqli_query($con, "SELECT * FROM `$histry_dtls` WHERE `$refcol_nm` = '$rec_id' AND `$stscolmn` IN ('99','1','2') AND `$hstg_nm` = '$stage_no' ");
                                if (!$approval_count) {
                                    return "Error In getapprover function query 9: " . mysqli_error($con);
                                }
                                $emplyid = array();
                                foreach ($approval_count as $key => $value) {
                                    $emplyid[] = $value[$dtlsapprovercol];
                                }


                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                                if (!$approval_empdtls) {
                                    return "Error In getapprover function query 10: " . mysqli_error($con);
                                }
                                $emplyeeid = array();
                                foreach ($approval_empdtls as $key => $value) {
                                    $emplyeeid[] = $value['emp_id'];
                                }
                                $emplid = array_diff($emplyeeid, $emplyid);
                            } else {

                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                                if (!$approval_empdtls) {
                                    return "Error In getapprover function query 11: " . mysqli_error($con);
                                }
                                $emplid = array();

                                foreach ($approval_empdtls as $key => $value) {

                                    $emplid[] = $value['emp_id'];
                                }
                            }

                            return $employeeid = implode(",", $emplid);
                        } else {
                            if ($orgn_id != '') {
                                return getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                            } else {
                                return getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
                            }
                        }
                    } else {
                        $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

                        $dtlsparentid = $getapprovaldtls->id;
                        $dtls_parallel = $getapprovaldtls->is_parallel;

                        if ($getapprovaldtls->emp_type == 'IN') {
                            if ($dtls_parallel == '1') {
                                $emplid = array();
                                //echo "SELECT * FROM `$histry_dtls` WHERE `$refcol_nm` = '$rec_id' AND `$stscolmn` IN ('99','1','2') AND `$hstg_nm` = '$stage_no' ";
                                $approval_count = mysqli_query($con, "SELECT * FROM `$histry_dtls` WHERE `$refcol_nm` = '$rec_id' AND `$stscolmn` IN ('99','1','2') AND `$hstg_nm` = '$stage_no' ");
                                if (!$approval_count) {
                                    return "Error In getapprover function query 9: " . mysqli_error($con);
                                }
                                $emplyid = array();
                                foreach ($approval_count as $key => $value) {
                                    $emplyid[] = $value[$dtlsapprovercol];
                                }

                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                                if (!$approval_empdtls) {
                                    return "Error In getapprover function query 10: " . mysqli_error($con);
                                }
                                $emplyeeid = array();
                                foreach ($approval_empdtls as $key => $value) {
                                    $emplyeeid[] = $value['emp_id'];
                                }
                                $emplid = array_diff($emplyeeid, $emplyid);
                            } else {
                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                                if (!$approval_empdtls) {
                                    return "Error In getapprover function query 11: " . mysqli_error($con);
                                }
                                $emplid = array();

                                foreach ($approval_empdtls as $key => $value) {

                                    $emplid[] = $value['emp_id'];
                                }
                            }



                            return $employeeid = implode(",", $emplid);
                        } else if ($getapprovaldtls->emp_type == 'JP') {
                            if ($dtls_parallel == '2') {
                                $emplid = array(); // Final output: IDs pending approval

                                // Step 1: Get already approved employee IDs
                                $approvedEmpIds = array();
                                $approval_count = mysqli_query($con, "SELECT * FROM `$histry_dtls` WHERE `$refcol_nm` = '$rec_id' AND `$stscolmn` IN ('92','1','2') AND `$hstg_nm` = '$stage_no'");
                                if (!$approval_count) {
                                    return "Error In getapprover function query 12: " . mysqli_error($con);
                                }
                                while ($row = mysqli_fetch_assoc($approval_count)) {
                                    $approvedEmpIds[] = $row[$dtlsapprovercol];
                                }

                                // Step 2: Collect all abbr_types and emp_ids
                                $abbrList = array();
                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_jp_details WHERE parent_id = '$dtlsparentid'");
                                if (!$approval_empdtls) {
                                    return "Error In getapprover function query 13: " . mysqli_error($con);
                                }
                                while ($value = mysqli_fetch_assoc($approval_empdtls)) {
                                    $abbrList[] = [
                                        'abbr_type' => $value['abbr_type'],
                                        'emp_id'    => $value['emp_id']
                                    ];
                                }

                                // Step 3: Process each entry
                                $requiredEmpIds = array();
                                foreach ($abbrList as $entry) {
                                    $type = $entry['abbr_type'];
                                    $empid = $entry['emp_id'];

                                    if ($type == "IN") {
                                        // Individual employee
                                        if (!in_array($empid, $approvedEmpIds)) {
                                            $requiredEmpIds[] = $empid;
                                        }
                                    } else {
                                        // Get employee IDs by role
                                        if ($orgn_id != '') {
                                            $ids = getEmpIdAprv($con, $type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                                        } else {
                                            $ids = getEmpIdAprv($con, $type, $project_id, $subproj_id, $dept_id, $creat_by);
                                        }

                                        // Ensure it's an array before merging
                                        if (!is_array($ids)) {
                                            $ids = explode(',', $ids); // Fallback if returned as comma-separated string
                                        }

                                        foreach ($ids as $id) {
                                            if (!in_array($id, $approvedEmpIds)) {
                                                $requiredEmpIds[] = $id;
                                            }
                                        }
                                    }
                                }

                                // Step 4: Final list of IDs pending approval
                                $emplid = array_unique($requiredEmpIds);
                            }



                            return $employeeid = implode(",", $emplid);
                        } else if ($getapprovaldtls->emp_type == 'SP') {
                            if ($dtls_parallel == '3') {
                                $emplid = array(); // Final output: IDs pending approval

                                // Step 1: Get already approved employee IDs
                                // $approvedEmpIds = array();
                                // $approval_count = mysqli_query($con, "SELECT * FROM `$histry_dtls` WHERE `$refcol_nm` = '$rec_id' AND `$stscolmn` IN ('91','1','2') AND `$hstg_nm` = '$stage_no' AND `$group_id_nm` = '$group_id'");
                                // while ($row = mysqli_fetch_assoc($approval_count)) {
                                //     $approvedEmpIds[] = $row[$dtlsapprovercol];
                                // }

                                // Step 2: Collect all abbr_types and emp_ids
                                $abbrList = array();
                                
                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_sp_details WHERE parent_id = '$dtlsparentid' AND `$group_id_nm` = '$group_id'");
                                if (!$approval_empdtls) {
                                    return "Error In getapprover function query 14: " . mysqli_error($con);
                                }
                                while ($value = mysqli_fetch_assoc($approval_empdtls)) {
                                    $abbrList[] = [
                                        'abbr_type' => $value['abbr_type'],
                                        'emp_id'    => $value['emp_id']
                                    ];
                                }

                                // Step 3: Process each entry
                                $requiredEmpIds = array();
                                foreach ($abbrList as $entry) {
                                    $type = $entry['abbr_type'];
                                    $empid = $entry['emp_id'];

                                    if ($type == "IN") {
                                        // Individual employee
                                        // if (!in_array($empid, $approvedEmpIds)) {
                                        //     $requiredEmpIds[] = $empid;
                                        // }
                                        $requiredEmpIds[] = $empid;
                                        $requiredEmpIds = array_unique($requiredEmpIds);
                                    } else {
                                        // Get employee IDs by role
                                        if ($orgn_id != '') {
                                            $ids = getEmpIdAprv($con, $type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                                        } else {
                                            $ids = getEmpIdAprv($con, $type, $project_id, $subproj_id, $dept_id, $creat_by);
                                        }

                                        // Ensure it's an array before merging
                                        if (!is_array($ids)) {
                                            $ids = explode(',', $ids); // Fallback if returned as comma-separated string
                                        }

                                        foreach ($ids as $id) {
                                            // if (!in_array($id, $approvedEmpIds)) {
                                            //     $requiredEmpIds[] = $id;
                                            // }
                                            $requiredEmpIds[] = $id;
                                            $requiredEmpIds = array_unique($requiredEmpIds);
                                        }
                                    }
                                }

                                $emplid = $requiredEmpIds;
                            }



                            return $employeeid = implode(",", $emplid);
                        } else {
                            if ($orgn_id != '') {
                                return getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                            } else {
                                return getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
                            }
                        }
                    }
                }
            }
        } else if ($financial_status == '1' && $cash_range == '1') {
            if ($status == '0' || $status == '2') {
                $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                if (!$approval_sqrydtls) {
                    return "Error In getapprover function query 15: " . mysqli_error($con);
                }
                $stage_count = mysqli_num_rows($approval_sqrydtls);
                if ($stage_count == 0) {
                    $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND Stage_no = 0");
                    if (!$approval_sqrydtls) {
                        return "Error In getapprover function query 16: " . mysqli_error($con);
                    }
                    $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                    $dtlsparentid = $getapprovaldtls->id;
                    $dtls_parallel = $getapprovaldtls->is_parallel;

                    if ($getapprovaldtls->emp_type == 'IN') {
                        if ($dtls_parallel == '1') {
                            $emplid = array();
                            $approval_count = mysqli_query($con, "SELECT * FROM `$histry_dtls` WHERE `$refcol_nm` = '$rec_id' AND `$stscolmn` IN ('99','1','2') AND `$hstg_nm` = '$stage_no' ");
                            if (!$approval_count) {
                                return "Error In getapprover function query 17: " . mysqli_error($con);
                            }
                            $emplyid = array();
                            foreach ($approval_count as $key => $value) {
                                $emplyid[] = $value[$dtlsapprovercol];
                            }

                            $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                            if (!$approval_empdtls) {
                                return "Error In getapprover function query 18: " . mysqli_error($con);
                            }
                            $emplyeeid = array();
                            foreach ($approval_empdtls as $key => $value) {
                                $emplyeeid[] = $value['emp_id'];
                            }
                            $emplid = array_diff($emplyeeid, $emplyid);
                        } else {
                            $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                            if (!$approval_empdtls) {
                                return "Error In getapprover function query 19: " . mysqli_error($con);
                            }
                            $emplid = array();
                            foreach ($approval_empdtls as $key => $value) {
                                $emplid[] = $value['emp_id'];
                            }
                        }
                        return $employeeid = implode(",", $emplid);
                    } else {
                        if ($orgn_id != '') {
                            return getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                        } else {
                            return getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
                        }
                    }
                } else {
                    $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                    if (!$approval_sqrydtls) {
                        return "Error In getapprover function query 20: " . mysqli_error($con);
                    }
                    $check_rows = mysqli_num_rows($approval_sqrydtls);
                    if ($check_rows == 0) {
                        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND Stage_no = 0");
                        if (!$approval_sqrydtls) {
                            return "Error In getapprover function query 21: " . mysqli_error($con);
                        }
                        $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                        $dtlsparentid = $getapprovaldtls->id;
                        $dtls_parallel = $getapprovaldtls->is_parallel;

                        if ($getapprovaldtls->emp_type == 'IN') {
                            if ($dtls_parallel == '1') {
                                $emplid = array();
                                $approval_count = mysqli_query($con, "SELECT * FROM `$histry_dtls` WHERE `$refcol_nm` = '$rec_id' AND `$stscolmn` IN ('99','1','2') AND `$hstg_nm` = '$stage_no' ");
                                if (!$approval_count) {
                                    return "Error In getapprover function query 22: " . mysqli_error($con);
                                }
                                $emplyid = array();
                                foreach ($approval_count as $key => $value) {
                                    $emplyid[] = $value[$dtlsapprovercol];
                                }

                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                                if (!$approval_empdtls) {
                                    return "Error In getapprover function query 23: " . mysqli_error($con);
                                }
                                $emplyeeid = array();
                                foreach ($approval_empdtls as $key => $value) {
                                    $emplyeeid[] = $value['emp_id'];
                                }
                                $emplid = array_diff($emplyeeid, $emplyid);
                            } else {
                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                                if (!$approval_empdtls) {
                                    return "Error In getapprover function query 24: " . mysqli_error($con);
                                }
                                $emplid = array();
                                foreach ($approval_empdtls as $key => $value) {
                                    $emplid[] = $value['emp_id'];
                                }
                            }
                            return $employeeid = implode(",", $emplid);
                        } else {
                            if ($orgn_id != '') {
                                return getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                            } else {
                                return getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
                            }
                        }
                    } else {
                        $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                        $dtlsparentid = $getapprovaldtls->id;
                        $dtls_parallel = $getapprovaldtls->is_parallel;
                        if ($getapprovaldtls->emp_type == 'IN') {
                            if ($dtls_parallel == '1') {
                                $emplid = array();
                                $approval_count = mysqli_query($con, "SELECT * FROM `$histry_dtls` WHERE `$refcol_nm` = '$rec_id' AND `$stscolmn` IN ('99','1','2') AND `$hstg_nm` = '$stage_no' ");
                                if (!$approval_count) {
                                    return "Error In getapprover function query 25: " . mysqli_error($con);
                                }
                                $emplyid = array();
                                foreach ($approval_count as $key => $value) {
                                    $emplyid[] = $value[$dtlsapprovercol];
                                }

                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                                if (!$approval_empdtls) {
                                    return "Error In getapprover function query 26: " . mysqli_error($con);
                                }
                                $emplyeeid = array();
                                foreach ($approval_empdtls as $key => $value) {
                                    $emplyeeid[] = $value['emp_id'];
                                }
                                $emplid = array_diff($emplyeeid, $emplyid);
                            } else {

                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                                if (!$approval_empdtls) {
                                    return "Error In getapprover function query 27: " . mysqli_error($con);
                                }

                                $emplid = array();

                                foreach ($approval_empdtls as $key => $value) {
                                    $emplid[] = $value['emp_id'];
                                }
                            }
                            return $employeeid = implode(",", $emplid);
                        } else if ($getapprovaldtls->emp_type == 'JP') {
                            if ($dtls_parallel == '2') {
                                $emplid = array(); // Final output: IDs pending approval

                                // Step 1: Get already approved employee IDs
                                $approvedEmpIds = array();
                                $approval_count = mysqli_query($con, "SELECT * FROM `$histry_dtls` WHERE `$refcol_nm` = '$rec_id' AND `$stscolmn` IN ('92','1','2') AND `$hstg_nm` = '$stage_no'");
                                if (!$approval_count) {
                                    return "Error In getapprover function query 28: " . mysqli_error($con);
                                }
                                while ($row = mysqli_fetch_assoc($approval_count)) {
                                    $approvedEmpIds[] = $row[$dtlsapprovercol];
                                }

                                // Step 2: Collect all abbr_types and emp_ids
                                $abbrList = array();
                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_jp_details WHERE parent_id = '$dtlsparentid'");
                                if (!$approval_empdtls) {
                                    return "Error In getapprover function query 29: " . mysqli_error($con);
                                }
                                while ($value = mysqli_fetch_assoc($approval_empdtls)) {
                                    $abbrList[] = [
                                        'abbr_type' => $value['abbr_type'],
                                        'emp_id'    => $value['emp_id']
                                    ];
                                }

                                // Step 3: Process each entry
                                $requiredEmpIds = array();
                                foreach ($abbrList as $entry) {
                                    $type = $entry['abbr_type'];
                                    $empid = $entry['emp_id'];

                                    if ($type == "IN") {
                                        // Individual employee
                                        if (!in_array($empid, $approvedEmpIds)) {
                                            $requiredEmpIds[] = $empid;
                                        }
                                    } else {
                                        // Get employee IDs by role
                                        if ($orgn_id != '') {
                                            $ids = getEmpIdAprv($con, $type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                                        } else {
                                            $ids = getEmpIdAprv($con, $type, $project_id, $subproj_id, $dept_id, $creat_by);
                                        }

                                        // Ensure it's an array before merging
                                        if (!is_array($ids)) {
                                            $ids = explode(',', $ids); // Fallback if returned as comma-separated string
                                        }

                                        foreach ($ids as $id) {
                                            if (!in_array($id, $approvedEmpIds)) {
                                                $requiredEmpIds[] = $id;
                                            }
                                        }
                                    }
                                }

                                // Step 4: Final list of IDs pending approval
                                $emplid = array_unique($requiredEmpIds);
                            }



                            return $employeeid = implode(",", $emplid);
                        } else if ($getapprovaldtls->emp_type == 'SP') {
                            if ($dtls_parallel == '3') {
                                $emplid = array(); // Final output: IDs pending approval

                                // Step 1: Get already approved employee IDs
                                // $approvedEmpIds = array();
                                // $approval_count = mysqli_query($con, "SELECT * FROM `$histry_dtls` WHERE `$refcol_nm` = '$rec_id' AND `$stscolmn` IN ('91','1','2') AND `$hstg_nm` = '$stage_no' AND `$group_id_nm` = '$group_id'");
                                // while ($row = mysqli_fetch_assoc($approval_count)) {
                                //     $approvedEmpIds[] = $row[$dtlsapprovercol];
                                // }

                                // Step 2: Collect all abbr_types and emp_ids
                                $abbrList = array();

                                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_sp_details WHERE parent_id = '$dtlsparentid' AND `$group_id_nm` = '$group_id'");
                                if (!$approval_empdtls) {
                                    return "Error In getapprover function query 30: " . mysqli_error($con);
                                }
                                while ($value = mysqli_fetch_assoc($approval_empdtls)) {
                                    $abbrList[] = [
                                        'abbr_type' => $value['abbr_type'],
                                        'emp_id'    => $value['emp_id']
                                    ];
                                }

                                // Step 3: Process each entry
                                $requiredEmpIds = array();
                                foreach ($abbrList as $entry) {
                                    $type = $entry['abbr_type'];
                                    $empid = $entry['emp_id'];

                                    if ($type == "IN") {
                                        // Individual employee
                                        // if (!in_array($empid, $approvedEmpIds)) {
                                        //     $requiredEmpIds[] = $empid;
                                        // }
                                        $requiredEmpIds[] = $empid;
                                        $requiredEmpIds = array_unique($requiredEmpIds);
                                    } else {
                                        // Get employee IDs by role
                                        if ($orgn_id != '') {
                                            $ids = getEmpIdAprv($con, $type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                                        } else {
                                            $ids = getEmpIdAprv($con, $type, $project_id, $subproj_id, $dept_id, $creat_by);
                                        }

                                        // Ensure it's an array before merging
                                        if (!is_array($ids)) {
                                            $ids = explode(',', $ids); // Fallback if returned as comma-separated string
                                        }

                                        foreach ($ids as $id) {
                                            // if (!in_array($id, $approvedEmpIds)) {
                                            //     $requiredEmpIds[] = $id;
                                            // }
                                            $requiredEmpIds[] = $id;
                                            $requiredEmpIds = array_unique($requiredEmpIds);
                                        }
                                    }
                                }

                                $emplid = $requiredEmpIds;
                            }



                            return $employeeid = implode(",", $emplid);
                        } else {
                            if ($orgn_id != '') {
                                return getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by, $orgn_id, $menuid);
                            } else {
                                return getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id, $subproj_id, $dept_id, $creat_by);
                            }
                        }
                    }
                }
            }
        }
    } else {
        return 0;
    }
}

/*parameter details used in gettotal_pendingcount -
$table = main table name 
$field = main table feild name in which status is stored (based on own table name)
$field2 = main table feild name in which stage number  is stored (based on own table name)
$menuid = menu id to which approvewr is set
$sub_prjvar= feild name in which sub project id is stored in amin table(if available)
$crt_empid = feild name in which raised person  id is stored in amin table(mandatory)
$historytable = history table name 
$typefield = ""
$typevalue=""
$dtlstable = History table name
$dtlsrefidcol =  parent id coulmn name in history details table
$dtlsapprovercol = approvr id column name from history details table
$dtlsstatuscol = status column name from history details  
$tblid = primary key of main table 
$amntfield =  amount column in maintable 
$stageColNmHistory   ===  History table stage column name
*/


function gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar = '', $crt_empid = '', $historytable = '', $typefield = "", $typevalue = "", $dtlstable = "", $dtlsrefidcol = "", $dtlsapprovercol = "", $dtlsstatuscol = "", $tblid = "", $amntfield = "", $stageColNmHistory = '', $orgnid_nm = '', $group_id_nm = '')
{

    $subprj_id_arr = [];
    $emp_id = $_SESSION['ERP_SESS_ID'];
    $totpen_count = 0;
    if ($typefield != "" && $typevalue != "") {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM " . $table . " WHERE ( " . $field . "= '2' OR " . $field . "= '0') AND " . $typefield . " = '" . $typevalue . "'");
        if (!$approval_sqrydtls) {
            return ("Error in gettotal_pendingcount function query 1 : " . mysqli_error($con));
        }
    } else {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM " . $table . " WHERE ( " . $field . "= '2' OR " . $field . "= '0')");
        if (!$approval_sqrydtls) {
            return ("Error in gettotal_pendingcount function query 2 : " . mysqli_error($con));
        }
    }
    $numchk = mysqli_num_rows($approval_sqrydtls);
    if ($numchk > 0) {
        $k = 0;
        $j = 0;
        $subprj_id_arr = array();
        $c_stsge = 0;
        while ($getapprovaldtls = mysqli_fetch_object($approval_sqrydtls)) {
            if ($sub_prjvar != "") {
                $subprj_id = $getapprovaldtls->$sub_prjvar;
                $where = "id='$subprj_id' LIMIT 1";
                $prj_id = getDbResult($con, 'pid', 'prj_subproject', $where);
                if ($orgnid_nm == '') {
                    $where = "id='$prj_id' LIMIT 1";
                    $orgn_id = getDbResult($con, 'ptype_org', 'prj_project', $where);
                } else {
                    $orgn_id = $getapprovaldtls->$orgnid_nm;
                }
            } else {
                $prj_id = "";
                $subprj_id = "";
                $org_val = $getapprovaldtls->$orgnid_nm;
                $orgn_id = (empty(trim((string)$org_val)) || $org_val === '0') ? ' ' : $org_val;
            }
            $stage_no = $getapprovaldtls->$field2;
            $apval_status = $getapprovaldtls->$field;
            // $refid == All records Main table id
            $refid = $getapprovaldtls->$tblid;
            if (!empty($amntfield)) {
                $request_amount = $getapprovaldtls->$amntfield;
            }

            $approval_sqry = mysqli_query($con, "SELECT id,financial_status,cash_range_req FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");
            if (!$approval_sqry) {
                return ("Error in gettotal_pendingcount function query 3 : " . mysqli_error($con));
            }
            $getapproval = mysqli_fetch_object($approval_sqry);
            $parent_id = $getapproval->id;
            $financial_status = $getapproval->financial_status;
            $cash_range = $getapproval->cash_range_req;
            if ($financial_status == '1' && $cash_range == '1') {
                $approval_sqrydtls1 = mysqli_query($con, "SELECT id FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                if (!$approval_sqrydtls1) {
                    return ("Error in gettotal_pendingcount function query 4 : " . mysqli_error($con));
                }
                $stage_number = mysqli_num_rows($approval_sqrydtls1);
                if ($stage_number == 0) {
                    $approval_sqrydtls_final = mysqli_query($con, "SELECT emp_type,is_parallel FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                    if (!$approval_sqrydtls_final) {
                        return ("Error in gettotal_pendingcount function query 5 : " . mysqli_error($con));
                    }
                    $getapproval_final = mysqli_fetch_object($approval_sqrydtls_final);
                    $dtls_emp_type = $getapproval_final->emp_type;
                    $dtls_is_aprallel = $getapproval_final->is_parallel;
                } else {
                    $approval_emp = mysqli_query($con, "SELECT emp_type,is_parallel FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                    if (!$approval_emp) {
                        return ("Error in gettotal_pendingcount function query 6 : " . mysqli_error($con));
                    }
                    $getapproval_emp = mysqli_fetch_object($approval_emp);
                    $dtls_emp_type = $getapproval_emp->emp_type;
                    $dtls_is_aprallel = $getapproval_emp->is_parallel;
                }
            } else {
                $approval_sqrydtls1 = mysqli_query($con, "SELECT id FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                if (!$approval_sqrydtls1) {
                    return ("Error in gettotal_pendingcount function query 7 : " . mysqli_error($con));
                }
                $stage_number = mysqli_num_rows($approval_sqrydtls1);
                if ($stage_number == 0) {
                    $approval_sqrydtls_final = mysqli_query($con, "SELECT emp_type,is_parallel FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                    if (!$approval_sqrydtls_final) {
                        return ("Error in gettotal_pendingcount function query 8 : " . mysqli_error($con));
                    }
                    $getapproval_final = mysqli_fetch_object($approval_sqrydtls_final);
                    $dtls_emp_type = $getapproval_final->emp_type;
                    $dtls_is_aprallel = $getapproval_final->is_parallel;
                } else {
                    $approval_emp = mysqli_query($con, "SELECT emp_type,is_parallel FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                    if (!$approval_emp) {
                        return ("Error in gettotal_pendingcount function query 9 : " . mysqli_error($con));
                    }
                    $getapproval_emp = mysqli_fetch_object($approval_emp);
                    $dtls_emp_type = $getapproval_emp->emp_type;
                    $dtls_is_aprallel = $getapproval_emp->is_parallel;
                }
            }
            $group_id = '';
            if ($group_id_nm != '' && $historytable != '') {
                $where = "$dtlsrefidcol = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                $group_id = getDbResult($con, $group_id_nm, $historytable, $where);
            }
            if ($dtls_emp_type == "IN") {
                $dept_id = "";
                $creat_by = "";
                if ($orgn_id != '') {
                    $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol, $orgn_id);
                } else {
                    $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol);
                }
            } else if ($dtls_emp_type == "JP") {
                $creat_by = $getapprovaldtls->$crt_empid;
                $dept_id = getdeptid($con, $creat_by);
                if ($orgn_id != '') {
                    $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol, $orgn_id);
                } else {
                    $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol);
                }
            } else if ($dtls_emp_type == "SP") {
                $creat_by = $getapprovaldtls->$crt_empid;
                $dept_id = getdeptid($con, $creat_by);
                $where = "$dtlsrefidcol = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                $group_id = getDbResult($con, $group_id_nm, $historytable, $where);

                if ($orgn_id != '') {
                    $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol, $orgn_id, $group_id_nm, $group_id);
                } else {
                    $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol, '', $group_id_nm, $group_id);
                }
            } else {
                if ($crt_empid != "") {
                    $creat_by = $getapprovaldtls->$crt_empid;
                    $dept_id = getdeptid($con, $creat_by);
                    if ($orgn_id != '') {
                        $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol, $orgn_id);
                    } else {
                        $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol);
                    }
                } else {
                    $dept_id = "";
                    $creat_by = "";
                    if ($orgn_id != '') {
                        $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol, $orgn_id);
                    } else {
                        $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol);
                    }
                }
            }
            $appr_arr = explode(",", $approvar);
            //print_r($appr_arr);
            if (in_array($emp_id, $appr_arr)) {
                $totalstage = getTotalapprovalstage($con, $menuid);
                $cond_stage = $totalstage - 1;
                //echo $stage_no;
                if ($stage_no == $cond_stage) {
                    $c_stsge = $totalstage - 1;
                } else {
                    $c_stsge = $stage_no;
                }
                $subprj_id_arr[] = $subprj_id;

                $k++;

                $additinol_Condition = '';

                if ($dtls_is_aprallel == '1') {

                    if ($stageColNmHistory != '') {

                        $additinol_Condition  = " AND " . $stageColNmHistory . "= " . $stage_no . " ";
                    }

                    $approval_count = mysqli_query($con, "SELECT id  FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsapprovercol = '$emp_id' AND $dtlsstatuscol IN ('99','1','2') $additinol_Condition ");
                    if (!$approval_count) {
                        return ("Error in gettotal_pendingcount function query 10 : " . mysqli_error($con));
                    }
                    if (mysqli_num_rows($approval_count) > 0) {
                        $k--;
                    }
                } else if ($dtls_is_aprallel == '2') {
                    if ($stageColNmHistory != '') {

                        $additinol_Condition  = " AND " . $stageColNmHistory . "= " . $stage_no . " ";
                    }

                    $approval_count = mysqli_query($con, "SELECT id  FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsapprovercol = '$emp_id' AND $dtlsstatuscol IN ('92','1','2') $additinol_Condition ");
                    if (!$approval_count) {
                        return ("Error in gettotal_pendingcount function query 11 : " . mysqli_error($con));
                    }
                    if (mysqli_num_rows($approval_count) > 0) {
                        $k--;
                    }
                } else if ($dtls_is_aprallel == '3') {
                    if ($stageColNmHistory != '') {

                        $additinol_Condition  = " AND " . $stageColNmHistory . "= " . $stage_no . " ";
                    }
                    $adtn_grp_Condtn = '';
                    if ($group_id_nm != '' && $group_id !== '') {

                        $adtn_grp_Condtn  = " AND " . $group_id_nm . " = " . $group_id . " ";
                    }

                    $approval_count = mysqli_query($con, "SELECT id  FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsapprovercol = '$emp_id' AND $dtlsstatuscol IN ('91','1','2') $additinol_Condition $adtn_grp_Condtn");
                    if (!$approval_count) {
                        return ("Error in gettotal_pendingcount function query 12 : " . mysqli_error($con));
                    }
                    if (mysqli_num_rows($approval_count) > 0) {
                        $k--;
                    }
                }
            }
            $totpen_count = $k;
            $curstge = $c_stsge;
        }
    } else {
        $totpen_count = 0;
        $curstge = "";
        $subcond = "";
    }
    //echo $curstge;
    $sub_project_string = implode(",", $subprj_id_arr);
    $subcond = "and " . $sub_prjvar . " IN (" . $sub_project_string . ")";
    return array($totpen_count, $curstge, $subcond);
}

/* 
1.table : history table name
2.fieldname : foreign key id (feild name) from history table 
3.refid : main table id value
4.stat : main table status value
5.getfield : share feild name in which action person id is stored.
6.statusColumnHistory : history table status column name
*/
// status with for cancel,recheck from details table

function statuswithother($con, $table, $fieldname, $refid, $stat, $getfield, $statusColumnHistory = '')
{

    if ($statusColumnHistory != '') {

        $additinol_Condition  = " AND x." . $statusColumnHistory . "= " . $stat . " ";
    } else {
        $additinol_Condition = "";
    }

    $resultdetails = mysqli_query($con, "SELECT x.`$getfield`, y.`fullname` FROM `$table` AS x INNER JOIN `mstr_emp` AS y ON x.`$getfield` = y.`id` WHERE x.`$fieldname` = $refid $additinol_Condition ORDER BY x.`id` DESC LIMIT 1");
    if (!$resultdetails) {
        return "Error In statuswithother function: " . mysqli_error($con);
    }

    $getstatusdtls = mysqli_fetch_object($resultdetails);

    if ($stat == 1) {
        if (!empty($getstatusdtls->fullname)) {
            $actionmsg = "Approved By " . $getstatusdtls->fullname;
        } else {
            $actionmsg = "Approved";
        }
    } else if ($stat == 4) {
        if (!empty($getstatusdtls->fullname)) {
            $actionmsg = "Hold By " . $getstatusdtls->fullname;
        } else {
            $actionmsg = "Hold";
        }
    } else if ($stat == 3) {
        if (!empty($getstatusdtls->fullname)) {
            $actionmsg = "Recheck By " . $getstatusdtls->fullname;
        } else {
            $actionmsg = "Recheck";
        }
    } else if ($stat == 6) {
        if (!empty($getstatusdtls->fullname)) {
            $actionmsg = "Reject By " . $getstatusdtls->fullname;
        } else {
            $actionmsg = "Reject";
        }
    } else if ($stat == 5) {
        if (!empty($getstatusdtls->fullname)) {
            $actionmsg = "Encashed By " . $getstatusdtls->fullname;
        } else {
            $actionmsg = "Encashed";
        }
    } else if ($stat == 9) {
        if (!empty($getstatusdtls->fullname)) {
            $actionmsg = "Cancel By " . $getstatusdtls->fullname;
        } else {
            $actionmsg = "Cancel";
        }
    } else {
        $actionmsg = "No One Assign to This";
    }

    return $actionmsg;
}

/*
1.  table : history table name
2.  fieldname : foreign key field name from history table
3.  refid : main table id value.
4.  getfield : feild name of history table where status remark is stored.
5.  refcolmn : status feild name of history table where status value is stored

*/
// get status
function getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn)
{
    $resultdetails = mysqli_query($con, "SELECT " . $getfield . " as remark," . $refcolmn . " as status FROM " . $table . "  WHERE " . $fieldname . "= " . $refid . " AND " . $refcolmn . " != '10'  ORDER BY id DESC LIMIT 1");
    if (mysqli_num_rows($resultdetails) > 0) {

        $getstatusdata = mysqli_fetch_object($resultdetails);

        if (!empty($getstatusdata->remark)) {

            $custatus = $getstatusdata->remark;
        } else {
            $custatus = "Stage Remark Not Found";

            // if ($getstatusdata->status == '3') {

            //     $custatus = 'Recheck';
            // } else if ($getstatusdata->status == '6') {

            //     $custatus = 'Reject';
            // } else if ($getstatusdata->status == '4') {

            //     $custatus = 'Hold';
            // } else if ($getstatusdata->status == '2') {

            //     $custatus = "Pending Stage";
            // } else if ($getstatusdata->status == '5') {

            //     $custatus = "Encashed";
            // } else if ($getstatusdata->status == '9') {

            //     $custatus = "Cancel";
            // } else if ($getstatusdata->status == '1') {

            //     $custatus = "Approved";
            // } else {

            //     $custatus = "Request Raised";
            // }
        }
    } else {

        $custatus = "Histrory Remark Not Available";
        //return "Error In getstatus function: " . mysqli_error($con);
    }

    return $custatus;
}

//get remarks by using current stage number and menu id

function getdynamicRemarks($con, $parent_id, $stageno)
{

    $remarksdetails = mysqli_query($con, "SELECT `remarks` FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no = '" . $stageno . "'");
    if (!$remarksdetails) {
        return "Error In getdynamicRemarks function: " . mysqli_error($con);
    }
    $stageremarks = mysqli_fetch_object($remarksdetails);

    $stage_remarks = $stageremarks->remarks;

    return $stage_remarks;
}
function getapcount($con, $gettable, $colfield1, $colfield2, $colfield3, $refdata1, $refdata2, $getcol)
{

    $approval_count = mysqli_query($con, "SELECT " . $getcol . "  FROM " . $gettable . "  WHERE " . $colfield1 . "= " . $refdata1 . " AND " . $colfield2 . "= " . $refdata2 . " AND " . $colfield3 . " IN (1,0) ");
    if (!$approval_count) {
        return "Error In getapcount function: " . mysqli_error($con);
    }
    $apcount = mysqli_num_rows($approval_count);

    return $apcount;
}
/*
1.mainparent_id =  primary key of approvalmatrix table
2.emp_id = session id

*/
function checkisparallel($con, $mainparent_id, $emp_id)
{

    $getparentid = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE main_parent_id = '$mainparent_id' AND emp_id = '$emp_id'");
    if (!$getparentid) {
        return "Error In checkisparallel function query 1: " . mysqli_error($con);
    }
    $fetchparentid = mysqli_fetch_object($getparentid);

    $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE id = '" . $fetchparentid->parent_id . "'");
    if (!$approval_sqrydtls) {
        return "Error In checkisparallel function query 2: " . mysqli_error($con);
    }
    $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

    $dtlsparentid = $getapprovaldtls->id;

    if ($getapprovaldtls->emp_type == 'IN') {
        $is_parallel = $getapprovaldtls->is_parallel;
    } else if ($getapprovaldtls->emp_type == 'JP') {
        $is_parallel = $getapprovaldtls->is_parallel;
    } else if ($getapprovaldtls->emp_type == 'SP') {
        $is_parallel = $getapprovaldtls->is_parallel;
    } else {
        $is_parallel = $getapprovaldtls->is_parallel;
    }

    return array($dtlsparentid, $is_parallel);
}

/*
1.menuid= based on approvalmatrix menu link                
2.apprvstageno = currnet stage no of record                              
3. status = status of the record                                                
4.request_amount = request amount if available

*/
function getremark($con, $menuid, $apprvstageno, $status, $request_amount = '')
{

    $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");
    if (!$approval_sqry) {
        return "Error In getremark function: " . mysqli_error($con);
    }
    $getapproval = mysqli_fetch_object($approval_sqry);

    $parent_id = $getapproval->id;

    $financial_status = $getapproval->financial_status;

    $cash_range = $getapproval->cash_range_req;

    if ($apprvstageno == 0) {

        if ($financial_status != '1' || $financial_status == '1' && $cash_range != '1') {

            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = 0");

            if (!$approval_sqrydtls) {
                return "Error In getremark function query 2: " . mysqli_error($con);
            }
            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

            $status = $getapprovaldtls->remarks;
        } else if ($financial_status == '1' && $cash_range == '1') {

            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no = 0");

            if (!$approval_sqrydtls) {
                return "Error In getremark function query 3: " . mysqli_error($con);
            }

            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

            $status = $getapprovaldtls->remarks;
        }
    } else {

        if ($financial_status != '1' || $financial_status == '1' && $cash_range != '1') {

            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '$apprvstageno'");

            if (!$approval_sqrydtls) {
                return "Error In getremark function query 4: " . mysqli_error($con);
            }

            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

            $status = $getapprovaldtls->remarks;
        } else if ($financial_status == '1' && $cash_range == '1') {

            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no = '$apprvstageno'");

            if (!$approval_sqrydtls) {
                return "Error In getremark function query 5: " . mysqli_error($con);
            }

            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

            $status = $getapprovaldtls->remarks;
        }
    }

    return $status;
}


// 1.$menuId = based on approvalmatrix menu link                               
// 2.$table = history table                                                                               
// 3.$mainId = parent id of main table                                                      
// 4.$stageNo  = currentapprovalstage no                                        
// 5.$refIdCol =  parent id coulmn name in history table                       
// 6.$stageNoCol = approvalstageno column name in history table                            
// 7.$statusCol  = approved status column name in history table 
// 8.$requestAmount = (amount for which request is generated)

function getapprovalremark($con, $menuId, $table, $mainId, $stageNo, $refIdCol = '', $stageNoCol = '', $statusCol = '', $requestAmount = '')
{
    if ($menuId != '') {
        // Fetch parent approval ID
        $approvalQuery = mysqli_query($con, "SELECT id FROM module_approval_matrix WHERE menu_id = '" . $menuId . "'");
        if (!$approvalQuery) {
            return "Error In getapprovalremark function query 1: " . mysqli_error($con);
        }
        $approvalData = mysqli_fetch_object($approvalQuery);
        $parentId = $approvalData->id;

        $financialStatus = Checkcashstatus($con, $menuId);

        if (!empty($parentId)) {
            if ($financialStatus == 0) {
                // Non-financial approval flow
                $approvalQuery = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parentId . "' AND stage_no > '" . $stageNo . "' ORDER BY stage_no ASC LIMIT 1");
                if (!$approvalQuery) {
                    return "Error In getapprovalremark function query 2: " . mysqli_error($con);
                }
                $stageCount = mysqli_num_rows($approvalQuery);

                if ($stageCount > 0) {
                    $approvalDetailsQuery = mysqli_query($con, "SELECT id, emp_type, is_parallel, remarks FROM module_approval_matrix_details WHERE parent_id = '" . $parentId . "' AND stage_no > '" . $stageNo . "' ORDER BY stage_no ASC LIMIT 1");
                    if (!$approvalDetailsQuery) {
                        return "Error In getapprovalremark function query 3: " . mysqli_error($con);
                    }
                } else {
                    $approvalDetailsQuery = mysqli_query($con, "SELECT id, emp_type, is_parallel, remarks FROM module_approval_matrix_details WHERE parent_id = '" . $parentId . "' AND stage_no = '0'");
                    if (!$approvalDetailsQuery) {
                        return "Error In getapprovalremark function query 4: " . mysqli_error($con);
                    }
                }
            } else if ($financialStatus == 1) {

                // Financial approval flow
                $approvalQuery = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '" . $requestAmount . "' BETWEEN min_amt AND max_amt AND parent_id = '" . $parentId . "' AND stage_no > '" . $stageNo . "' ORDER BY stage_no ASC LIMIT 1");
                if (!$approvalQuery) {
                    return "Error In getapprovalremark function query 5: " . mysqli_error($con);
                }
                $stageCount = mysqli_num_rows($approvalQuery);

                if ($stageCount > 0) {
                    $approvalDetailsQuery = mysqli_query($con, "SELECT id, emp_type, is_parallel, remarks FROM module_approval_matrix_details WHERE '" . $requestAmount . "' BETWEEN min_amt AND max_amt AND parent_id = '" . $parentId . "' AND stage_no > '" . $stageNo . "' ORDER BY stage_no ASC LIMIT 1");
                    if (!$approvalDetailsQuery) {
                        return "Error In getapprovalremark function query 6: " . mysqli_error($con);
                    }
                } else {
                    $approvalDetailsQuery = mysqli_query($con, "SELECT id, emp_type, is_parallel, remarks FROM module_approval_matrix_details WHERE '" . $requestAmount . "' BETWEEN min_amt AND max_amt AND parent_id = '" . $parentId . "' AND stage_no = '0' ORDER BY stage_no ASC LIMIT 1");
                    if (!$approvalDetailsQuery) {
                        return "Error In getapprovalremark function query 7: " . mysqli_error($con);
                    }
                }
            }

            if (!isset($approvalDetailsQuery)) {
                return "Error: No approval details query found";
            }

            $approvalDetails = mysqli_fetch_object($approvalDetailsQuery);
            $isParallel = $approvalDetails->is_parallel;
            $employeeType = $approvalDetails->emp_type;

            // Check if the stage is fully approved
            $approvalCountQuery = mysqli_query($con, "SELECT * FROM $table WHERE $refIdCol = '" . $mainId . "' AND $stageNoCol = '11' AND $statusCol = '1'");
            if (!$approvalCountQuery) {
                return "Error In getapcount function query 8: " . mysqli_error($con);
            }

            if (mysqli_num_rows($approvalCountQuery) > 0) {
                return "Approved by all approvers";
            } else {
                switch ($employeeType) {
                    case 'IN':
                        $emply_type = "Individual";
                        break;
                    case 'DH':
                        $emply_type = "Department Head";
                        break;
                    case 'VH':
                        $emply_type = "Vertical Head";
                        break;
                    case 'BH':
                        $emply_type = "Business Unit Head";
                        break;
                    case 'RA':
                        $emply_type = "Reporting Authority";
                        break;
                    case 'PM':
                        $emply_type = "Project Manager";
                        break;
                    case 'PI':
                        $emply_type = "Project Incharge";
                        break;
                    case 'ZH':
                        $emply_type = "Zonal Head";
                        break;
                    case 'SM':
                        $emply_type = "Segment Manager";
                        break;
                    case 'FM':
                        $emply_type = "Factory Manager";
                        break;
                    case 'LM':
                        $emply_type = "Location Manager";
                        break;
                    case 'OM':
                        $emply_type = "Organisation Manager";
                        break;
                    case 'JP':
                        $emply_type = "Joint Parallel";
                        break;
                    case 'SP':
                        $emply_type = "Sequence Parallel";
                        break;
                    default:
                        $emply_type = "Unknown Type";
                        break;
                }


                if ($employeeType == "IN") {
                    if ($isParallel == 1) {
                        return "It is under parallel approval and it is not approved by all approvers of this stage.";
                    } else {

                        return "It is an $emply_type Approval.";
                    }
                } else if ($employeeType == "JP") {
                    if ($isParallel == 2) {
                        return "It is under Joint parallel approval and it is not approved by all approvers of this stage.";
                    } else {

                        return "It is an $emply_type Approval.";
                    }
                } else if ($employeeType == "SP") {
                    if ($isParallel == 3) {
                        return "It is under Sequence parallel approval and it is not approved by all approvers of this stage.";
                    } else {

                        return "It is an $emply_type Approval.";
                    }
                } else {

                    return "It is an $emply_type Approval.";
                }
            }
        }

        return "No approval matrix found.";
    } else {
        return "No approval matrix found.";
    }
}


/*
Get approval function details
1.menu id from menu url(url to which approval is set).
2. stage no (value in which main table stage number is stored)
3.request_amount(amount for which request is generated).
4.mainid(main table primary key).
5.status(main table status ).
6.table: history table name
8.refidcol(history table foreign key) 
9.approvercol :history table approver feild name
10.statuscol : history table approval status
*/
function getapprovaldetails($con, $menuid, $stage_no, $request_amount, $mainid, $status, $table, $refidcol, $approvercol, $statuscol, $project_id = '', $subproj_id = '', $dept_id = '', $reqby_id = '', $orgn_id = '', $stageNoCol = '', $group_id_nm = '', $group_id = '')
{
    $approval_sqry = mysqli_query($con, "SELECT id FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");
    if (!$approval_sqry) {
        return "Error In getapprovaldetails function query 1: " . mysqli_error($con);
    }
    $getapproval = mysqli_fetch_object($approval_sqry);
    $parent_id = $getapproval->id;
    $financialstatu = Checkcashstatus($con, $menuid); // function is used to check financial status of specific menu id
    if ($parent_id != '') {

        $approval_sqrydtls = false;
        if ($financialstatu == 0) {
            $approvalqry = mysqli_query($con, "SELECT id FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            if (!$approvalqry) {
                return "Error In getapprovaldetails function query 2: " . mysqli_error($con);
            }
            $stage_count = mysqli_num_rows($approvalqry); // to check it is final stage or not
            if ($stage_count > 0) {
                $approval_sqrydtls = mysqli_query($con, "SELECT id,emp_type,is_parallel,remarks FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                if (!$approval_sqrydtls) {
                    return "Error In getapprovaldetails function query 3: " . mysqli_error($con);
                }
            } else {
                $approval_sqrydtls = mysqli_query($con, "SELECT id,emp_type,is_parallel,remarks FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no = '0'");
                if (!$approval_sqrydtls) {
                    return "Error In getapprovaldetails function query 4: " . mysqli_error($con);
                }
            }
        } else if ($financialstatu == 1) {
            $approvalqry = mysqli_query($con, "SELECT id FROM module_approval_matrix_details WHERE '" . $request_amount . "' BETWEEN min_amt AND max_amt AND parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            if (!$approvalqry) {
                return "Error In getapprovaldetails function query 5: " . mysqli_error($con);
            }
            $stage_count = mysqli_num_rows($approvalqry); // to check it is final stage or not

            if ($stage_count > 0) {
                $approval_sqrydtls = mysqli_query($con, "SELECT id,emp_type,is_parallel,remarks FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
                if (!$approval_sqrydtls) {
                    return "Error In getapprovaldetails function query 6: " . mysqli_error($con);
                }
            } else {
                $approval_sqrydtls = mysqli_query($con, "SELECT id,emp_type,is_parallel,remarks FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '" . $parent_id . "' AND stage_no = '0' ORDER BY stage_no ASC LIMIT 1"); // to get stage number
                if (!$approval_sqrydtls) {
                    return "Error In getapprovaldetails function query 7: " . mysqli_error($con);
                }
            }
        } else {
            return "Error In getapprovaldetails function: Invalid financial status value.";
        }

        if (!$approval_sqrydtls || mysqli_num_rows($approval_sqrydtls) == 0) {
            return "Error In getapprovaldetails function: No approval matrix details found.";
        }
        $getapproval_dtls = mysqli_fetch_object($approval_sqrydtls);
        $checkisparallel = $getapproval_dtls->is_parallel; // check if satge is parallel or not
        $dtlstableid = $getapproval_dtls->id; // check details table id
        // $dtlstableid = $getapproval_dtls->id;// check details table id
        $remark =  $getapproval_dtls->remarks;
        if ($checkisparallel == 1) {
            $resultstarray = getstageno($con, $mainid, $dtlstableid, $stage_no, $table, $refidcol, $approvercol, $statuscol, $project_id, $subproj_id, $dept_id, $reqby_id, $orgn_id, $menuid, $stageNoCol);
            if (($resultstarray[0]) == '') {
                $nstatus = $status;
            } else {
                $nstatus = $resultstarray[0];
            }
            $custage = $resultstarray[1];
            $apprvstageno = $resultstarray[1];
            $apstatus = $resultstarray[2];
            $grpcheck_id = 1;
        } else if ($checkisparallel == 2) {
            $resultstarray = getstageno($con, $mainid, $dtlstableid, $stage_no, $table, $refidcol, $approvercol, $statuscol, $project_id, $subproj_id, $dept_id, $reqby_id, $orgn_id, $menuid, $stageNoCol);
            if (($resultstarray[0]) == '') {
                $nstatus = $status;
            } else {
                $nstatus = $resultstarray[0];
            }
            $custage = $resultstarray[1];
            $apprvstageno = $resultstarray[1];
            $apstatus = $resultstarray[2];
            $grpcheck_id = 1;
        } else if ($checkisparallel == 3) {
            $resultstarray = getstageno($con, $mainid, $dtlstableid, $stage_no, $table, $refidcol, $approvercol, $statuscol, $project_id, $subproj_id, $dept_id, $reqby_id, $orgn_id, $menuid, $stageNoCol, $group_id_nm, $group_id);
            if (($resultstarray[0]) == '') {
                $nstatus = $status;
            } else {
                $nstatus = $resultstarray[0];
            }
            $custage = $resultstarray[1];
            $apprvstageno = $resultstarray[1];
            $apstatus = $resultstarray[2];
            $grpcheck_id = $resultstarray[3]; // Get group ID if applicable
        } else {
            if ($stage_count == 0) {
                $custage =  $apprvstageno = 11;
                $nstatus = $apstatus = 1;
                $grpcheck_id = 1; //SreedharUpdated-27-02-2026
            } else {
                $custage = $apprvstageno = $stage_no + 1;
                $nstatus = 2;
                $apstatus = 93;
                $grpcheck_id = 1;
            }
        }
        // $remark =  getremark($con, $menuid, $apprvstageno, $status, $request_amount);

        return array($nstatus, $custage, $apstatus, $remark, $apprvstageno, $grpcheck_id);
    }
}

/* 
$refid : main table id
$parentid : module_approval_matrix_details table's id relavent to this
$stage_no : stage number value
$table : history table name
$refidcol : foreign key column name of history table
$approvercol : approver column name of history table
$statuscol :- status column name of history table
*/
function getstageno($con, $refid, $parentid, $stage_no, $table, $refidcol, $approvercol, $statuscol, $project_id = '', $subproj_id = '', $dept_id = '', $reqby_id = '', $orgn_id = '', $menuid = '', $stageNoCol = '', $group_id_nm = '', $group_id = '')
{
    $approval_dtls = mysqli_query($con, "SELECT stage_no, emp_type FROM module_approval_matrix_details WHERE id = '" . $parentid . "'");
    if (!$approval_dtls) {
        return "Error In getstageno function: " . mysqli_error($con);
    }
    $getstgdtls = mysqli_fetch_object($approval_dtls);
    $aprvemp_type = $getstgdtls->emp_type;
    $aprvstageno = $getstgdtls->stage_no;

    $apcount = 0;
    $nemparray = array();

    if ($aprvemp_type == 'JP') {

        $emparr = [];   // Initialize final list of employee IDs
        $emparry = [];  // Temporary holder for fetched employee IDs

        $approval_empdtls = mysqli_query($con, "SELECT id, emp_id, abbr_type FROM module_approval_matrix_jp_details WHERE parent_id = '$parentid'");
        if (!$approval_empdtls) {
            return "Error In getstageno function query 2: " . mysqli_error($con);
        }
        while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {
            if ($getempdtls->emp_id != 0 && $getempdtls->abbr_type == 'IN') {
                $emparr[] = $getempdtls->emp_id;
            } else if ($getempdtls->emp_id == 0 && $getempdtls->abbr_type != 'IN') {
                $emp_type = $getempdtls->abbr_type;

                if ($orgn_id != '') {
                    $emparry[] = getEmpIdAprv($con, $emp_type, $project_id, $subproj_id, $dept_id, $reqby_id, $orgn_id, $menuid);
                } else {
                    $emparry[] = getEmpIdAprv($con, $emp_type, $project_id, $subproj_id, $dept_id, $reqby_id);
                }

                // Ensure the returned value is an array and merge it
                if (!empty($emparry) && is_array($emparry)) {
                    $emparr = array_unique(array_merge($emparr, $emparry));
                }
            }
        }
        $nemparray = $emparr;
        $filteredArray = array_filter($nemparray);  // removes empty values
        $aprvcount = count($filteredArray);

        foreach ($nemparray as $empid) {
            $approval_count = mysqli_query($con, "SELECT id FROM $table WHERE $refidcol = '$refid' AND $approvercol = '$empid' AND $statuscol IN ('92','1','2') AND $stageNoCol = '$stage_no' ");
            if (!$approval_count) {
                return "Error In getstageno function query 3: " . mysqli_error($con);
            }
            if (mysqli_num_rows($approval_count) > 0) {
                $apcount++;
            }
        }
    } else if ($aprvemp_type == 'SP') {

        $emparr = [];   // Initialize final list of employee IDs
        $emparry = [];  // Temporary holder for fetched employee IDs
        $group_id_found = ''; // Will hold group_id value

        $approval_empdtls_count = mysqli_query($con, "SELECT id, emp_id, abbr_type, group_id FROM module_approval_matrix_sp_details WHERE parent_id = '$parentid' AND stage_id = '$aprvstageno' GROUP BY group_id");
        $aprvcount = mysqli_num_rows($approval_empdtls_count);
        if (!$approval_empdtls_count) {
            return "Error In getstageno function query 4: " . mysqli_error($con);
        }
        $approval_empdtls = mysqli_query($con, "SELECT id, emp_id, abbr_type, group_id FROM module_approval_matrix_sp_details WHERE parent_id = '$parentid' AND stage_id = '$aprvstageno' AND group_id = '$group_id'");
        if (!$approval_empdtls) {
            return "Error In getstageno function query 5: " . mysqli_error($con);
        }
        $getempdtls = mysqli_fetch_object($approval_empdtls);
        // Set group_id once
        $group_id_found = $getempdtls->group_id;
        $current_group_id = ($group_id_found != '') ? $group_id_found : '';
        $approval_count = mysqli_query($con, "SELECT id FROM $table WHERE $refidcol = '$refid' AND $statuscol IN ('91','1','2') AND $stageNoCol = '$stage_no'");
        if (!$approval_count) {
            return "Error In getstageno function query 6: " . mysqli_error($con);
        }
        $apcount = mysqli_num_rows($approval_count);
    } else {
        $approval_empdtls = mysqli_query($con, "SELECT id, emp_id FROM module_approval_employee_details WHERE parent_id = '$parentid'");
        if (!$approval_empdtls) {
            return "Error In getstageno function query 7: " . mysqli_error($con);
        }
        while ($getempdtls = mysqli_fetch_object($approval_empdtls)) {
            $nemparray[] = $getempdtls->emp_id;
        }

        $aprvcount = count($nemparray);

        foreach ($nemparray as $empid) {

            $approval_count = mysqli_query($con, "SELECT id FROM $table WHERE $refidcol = '$refid' AND $approvercol = '$empid' AND $statuscol IN ('99','1','2') AND $stageNoCol = '$stage_no'");
            if (!$approval_count) {
                return "Error In getstageno function query 8: " . mysqli_error($con);
            }
            if (mysqli_num_rows($approval_count) > 0) {
                $apcount++;
            }
        }
    }
    //echo $aprvcount; echo "-"; echo $apcount;
    if (($aprvcount - $apcount) == 1) {
        if ($aprvstageno == 0) {
            $custage = 11;
            $apstatus = '1';
            $nstatus = '1';
            $grpchk_id = '0';
        } else {
            $custage = $stage_no + 1;
            $apstatus = '93';
            $nstatus = '2';
            $grpchk_id = '1';
        }
    } else {
        $custage = $stage_no;
        $apstatus = ($aprvemp_type == 'JP') ? 92 : (($aprvemp_type == 'SP') ? 91 : 99);
        $nstatus = '';
        $grpchk_id = ($aprvemp_type === 'SP' && is_numeric($current_group_id)) ? ((int)$current_group_id + 1) : '';
    }

    return array($nstatus, $custage, $apstatus, $grpchk_id);
}

function getmaster_typedetails($con, $master_type)
{

    $mstr_type_sql = mysqli_query($con, "SELECT x.*,y.mstr_type FROM master_type_dtls x,master_type y WHERE x.parent_id = y.id AND y.mstr_type='$master_type'");

    if (mysqli_num_rows($mstr_type_sql) > 0) {

        return $mstr_type_sql;
    }
}
function getStsandStsdtlsStyle($status)
{
    if ($status == 0) {
        $ststyle = 'penstyles';
        $stsbatch = 'badgepending';
        $detststyle = 'pensdatasts';
    } else if ($status == 2) {
        $ststyle = 'initialstyle';
        $stsbatch = 'badgereview';
        $detststyle = 'initialdatasts';
    } else if ($status == 6) {
        $ststyle = 'canstyle';
        $detststyle = 'candatasts';
        $stsbatch = 'badgecancelled';
    } else if ($status == 1) {
        $ststyle = 'appstyle';
        $detststyle = 'appdatasts';
        $stsbatch = 'badgeapproved';
    } else if ($status == 3) {
        $ststyle = 'rchkstyles';
        $detststyle = 'rchksdatasts';
        $stsbatch = 'badgepending';
    } else if ($status == 4) {
        $ststyle = 'hldstyles';
        $detststyle = 'hldsdatasts';
        $stsbatch = 'badgereview';
    } else if ($status == 101) { //form not submited sts (for specific need)
        $ststyle = 'notststyles';
        $stsbatch = 'badgepending';
        $detststyle = 'notsdatasts';
    }
    return array(
        "ststyle" => $ststyle,
        "stsbatch" => $stsbatch,
        "detststyle" => $detststyle,
    );
}
// convert amount into words
function convertToIndianCurrency($number)
{
    $number   = floor($number * 100) / 100;
    $no       = floor($number);
    $point    = round(($number - $no) * 100);

    if ($point >= 100) {
        $no    += 1;
        $point  = 0;
    }

    $hundred  = null;
    $digits_1 = strlen($no);
    $i        = 0;
    $str      = array();
    $words    = array(
        '0'  => '',
        '1'  => 'One',
        '2'  => 'Two',
        '3'  => 'Three',
        '4'  => 'Four',
        '5'  => 'Five',
        '6'  => 'Six',
        '7'  => 'Seven',
        '8'  => 'Eight',
        '9'  => 'Nine',
        '10' => 'Ten',
        '11' => 'Eleven',
        '12' => 'Twelve',
        '13' => 'Thirteen',
        '14' => 'Fourteen',
        '15' => 'Fifteen',
        '16' => 'Sixteen',
        '17' => 'Seventeen',
        '18' => 'Eighteen',
        '19' => 'Nineteen',
        '20' => 'Twenty',
        '30' => 'Thirty',
        '40' => 'Forty',
        '50' => 'Fifty',
        '60' => 'Sixty',
        '70' => 'Seventy',
        '80' => 'Eighty',
        '90' => 'Ninety'
    );
    $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');

    while ($i < $digits_1) {
        $divider = ($i == 2) ? 10 : 100;
        $number  = floor($no % $divider);
        $no      = floor($no / $divider);
        $i      += ($divider == 10) ? 1 : 2;
        if ($number) {
            $plural   = (($counter = count($str)) && $number > 9) ? 's' : null;
            $hundred  = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str[]    = ($number < 21) ? $words[$number] .
                " " . $digits[$counter] . $plural . " " . $hundred
                : $words[floor($number / 10) * 10]
                . " " . $words[$number % 10] . " " .
                $digits[$counter] . $plural . " " . $hundred;
        } else $str[] = null;
    }

    $Rupees = implode('', array_reverse($str));


    if ($point > 0) {
        if ($point < 21) {
            $paise_words = $words[$point];
        } else {
            $paise_words = $words[floor($point / 10) * 10] . " " . $words[$point % 10];
        }
        $paise = "and " . trim($paise_words) . " Paise";
    } else {
        $paise = '';
    }

    return ($Rupees ? trim($Rupees) . " Rupees " : '') . $paise;
}
// function to get subtypes
function getSubtypeIds($con, $lnkwith)
{
    $id = '';
    // Prepare and execute the query
    $stmt = $con->prepare("SELECT id FROM fin_grouping_subtype WHERE lnkwith LIKE ?");
    $stmt->bind_param("s", $lnkwith);
    $stmt->execute();
    $stmt->bind_result($id);

    // Collect subtype IDs
    $subtypeIds = [];
    while ($stmt->fetch()) {
        $subtypeIds[] = $id;
    }
    $stmt->close();

    // Convert the array of IDs to a comma-separated string
    return implode(',', $subtypeIds);
}
// function to get Beneficiary Account Details
function getBeneficiaryDetails($con, $subtypes, $bene_id)
{
    // Query to fetch beneficiary details
    $query = "SELECT x.`account_no`,x.`accunt_type`,x.`swift_code`, x.`beneficiary_nm`, x.`banknm`, x.`branchnam`,x.`domtic_ifsc`, x.`subtype`,x.`accunt_type`, x.`benecode` FROM `fin_beneficiary_accuntdtls` x WHERE x.`subtype` IN ($subtypes) AND `beneficiary_nm` = '" . $bene_id . "' AND x.`primry_ac_stus` = '1' AND x.`apvl_status` = '1'";
    $beneficiarydetails = mysqli_query($con, $query);
    $benedeatils = mysqli_fetch_object($beneficiarydetails);

    // Assign default values if fields are null or unavailable
    $emp_account_no = $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';
    $bankname = $benedeatils->banknm ? $benedeatils->banknm : 'Not Available';
    if ($benedeatils->accunt_type === 'Domestic') {
        $ifsccode = isset($benedeatils->domtic_ifsc) ? $benedeatils->domtic_ifsc : 'Not Available';
    } elseif ($benedeatils->accunt_type === 'International') {
        $ifsccode = isset($benedeatils->swift_code) ? $benedeatils->swift_code : 'Not Available';
    } else {
        $ifsccode = 'Not Available';
    }

    $branchname = $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available';
    $accunt_type = $benedeatils->accunt_type ? $benedeatils->accunt_type : 'Not Available';
    // Fetch subtype name
    $sql1 = mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE id='" . $benedeatils->subtype . "'");
    $res1 = $sql1->fetch_object();
    $subtyname = $res1->subtypenm ? $res1->subtypenm : 'Not Available';

    // Determine beneficiary name
    if (!empty($benedeatils->beneficiary_nm)) {
        $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='" . $benedeatils->subtype . "'");
        $res = $sql->fetch_object();
        $lnkwith = $res->lnkwith;
        $col_nm = $res->col_nm;

        $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='" . $benedeatils->beneficiary_nm . "'");
        $fthbnficiary = $gtbnficiary->fetch_object();
        $beneficiary_name = $fthbnficiary->$col_nm ? $fthbnficiary->$col_nm : 'Not Available';
    } else {
        $beneficiary_name = 'Not Available';
    }

    return [
        'account_no' => $emp_account_no,
        'bankname' => $bankname,
        'ifsccode' => $ifsccode,
        'branchname' => $branchname,
        'subtype_name' => $subtyname,
        'beneficiary_name' => $beneficiary_name,
        'accunt_type' => $accunt_type
    ];
}
// used for select Active employee name
function getEmployeeselectOption($con)
{
    $sql = mysqli_query($con, "SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.status = '1' AND NOT EXISTS (
        SELECT emp, acc_clearance_status FROM fin_fnf f WHERE f.emp = y.id
        AND f.acc_clearance_status IS NOT NULL AND f.acc_clearance_status <> '') UNION  SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.status = '1'  AND NOT EXISTS (
        SELECT emp, acc_clearance_status FROM fin_fnf f WHERE f.emp = y.id
        AND f.acc_clearance_status IS NOT NULL AND f.acc_clearance_status <> '') ORDER BY id ASC");

    // $options = '<option value="">---- Select Employee ----</option>';
    if (!$sql) {
        return "Error In getEmployeeselectOption function: " . mysqli_error($con);
    }
    $options = '';
    while ($data = mysqli_fetch_object($sql)) {
        if ($data->id == '0') {
            $optionName = "Other";
        } else {
            $optionName = $data->name . " (" . $data->dept_name . ", " . $data->position . ", " . $data->employee_id . ")";
        }

        $options .= '<option value="' . $data->id . '">' . $optionName . '</option>';
    }

    return $options;
}
//get employee deatils from id only active employee
function getemployeedetails($con, $employeeid)
{
    $empldetails = mysqli_query($con, "SELECT x.id AS empID,x.position as desig, y.fullname AS name,d.dept_name,x.employee_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.status = '1' AND y.id = '" . $employeeid . "' UNION SELECT x.id AS empID,x.position as desig, x.emp_name AS name,d.dept_name,x.employee_id FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.status = '1' AND y.id = '" . $employeeid . "'");
    if (!$empldetails) {
        return "Error In getemployeedetails function: " . mysqli_error($con);
    }
    $empcount = mysqli_num_rows($empldetails);
    if ($empcount > 0) {
        $employeealldetails = mysqli_fetch_object($empldetails);
        $employeedetails = $employeealldetails->name . "(" . $employeealldetails->dept_name . "," . $employeealldetails->employee_id . "," . $employeealldetails->desig . ")";
        return $employeedetails;
    } else {
        $employeedetails = 'Not Available';
        return $employeedetails;
    }
}


// Used for All employee
function getallEmployeeselectOption($con)
{
    $query = "SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name, y.status FROM hr_employee_service_register x  JOIN mstr_emp y ON x.emp_name = y.id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id = 0 UNION SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0";

    $query .= " ORDER BY id ASC";
    $sql = mysqli_query($con, $query);
    if (!$sql) {
        return "Error In getallEmployeeselectOption function: " . mysqli_error($con);
    }
    // nitialize $options
    $options = '';
    //$options = '<option value="">---- Select Employee ----</option>'; As discussed with gayatri mam . It is hide due to repeat option.
    while ($data = mysqli_fetch_object($sql)) {
        $details = '';
        $status_class = '';
        $status_text = '';
        if ($data->status == '1') {
            $status_class = 'text-success font-weight-bold';
            $status_text = '(Active Employee)';
        } else if ($data->status == '2') {
            $status_class = 'text-danger font-weight-bold';
            $status_text = '(Blocked Employee)';
        } else if ($data->status == '0') {
            $status_class = 'text-danger font-weight-bold';
            $status_text = '(Inactive Employee / Resigned)';
        }

        if ($data->id == '0') {
            $details = "Other";
        } else {
            $details = $data->name;
            if (!empty($data->dept_name) && !empty($data->position)) {
                $details .= " ({$data->dept_name}, {$data->position}, {$data->employee_id})";
            }
        }

        $options .= '<option value="' . $data->id . '" class="' . $status_class . '">' . $details . ' ' . $status_text . '</option>';
    }

    return $options;
}

//get All employee deatils from id 
function getAllemployeedetails($con, $employeeid, $isExcelExport = false)
{
    $empalldetails = mysqli_query($con, "SELECT x.id AS empID, x.position AS desig, y.fullname AS name,d.dept_name, x.employee_id, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.id = '" . $employeeid . "' UNION  SELECT x.id AS empID,x.position AS desig, x.emp_name AS name,d.dept_name,x.employee_id,y.status FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = '" . $employeeid . "'");
    if (!$empalldetails) {
        return "Error In getAllemployeedetails function: " . mysqli_error($con);
    }
    if (mysqli_num_rows($empalldetails) > 0) {
        $fetchqwerty = mysqli_fetch_object($empalldetails);

        if ($fetchqwerty) {
            if ($employeeid == '0') {
                return 'Other';
            } else {

                // Default
                $statusDisplay = '';

                if ($fetchqwerty->status == '0') {
                    $statusDisplay = $isExcelExport
                        ? ' (Resigned Employee)'
                        : ' <span style="color:red;font-weight:bold;">(Resigned Employee)</span>';
                } elseif ($fetchqwerty->status == '1') {
                    $statusDisplay = $isExcelExport
                        ? ' (Active Employee)'
                        : ' <span style="color:green;font-weight:bold;">(Active Employee)</span>';
                } elseif ($fetchqwerty->status == '2') {
                    $statusDisplay = $isExcelExport
                        ? ' (Blocked Employee)'
                        : ' <span style="color:orange;font-weight:bold;">(Blocked Employee)</span>';
                }

                return $fetchqwerty->name .
                    ' (' . $fetchqwerty->desig . ', ' .
                    $fetchqwerty->dept_name . ', ' .
                    $fetchqwerty->employee_id . ')' .
                    $statusDisplay;
            }
        }
    }


    return null;
}
// for other urgent and normal payment added by gayatri on 18.10.2025
function gettotal_otherpaymentcount($con, $table, $field, $field2, $menuid, $sub_prjvar = '', $crt_empid = '', $historytable = '', $typefield = "", $typevalue = "", $dtlstable = "", $dtlsrefidcol = "", $dtlsapprovercol = "", $dtlsstatuscol = "", $tblid = "", $amntfield = "", $stageColNmHistory = '', $orgnid_nm = '', $condition = '', $group_id_nm = '')
{

    $subprj_id_arr = [];
    $emp_id = $_SESSION['ERP_SESS_ID'];
    if ($typefield != "" && $typevalue != "") {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM " . $table . " WHERE ( " . $field . "= '2' OR " . $field . "= '0') AND " . $typefield . " = '" . $typevalue . "' " . $condition);

    } else {

        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM " . $table . " WHERE ( " . $field . "= '2' OR " . $field . "= '0')");
    }
    $numchk = mysqli_num_rows($approval_sqrydtls);
    if ($numchk > 0) {
        $k = 0;
        $subprj_id_arr = array();
        $c_stsge = 0;
        while ($getapprovaldtls = mysqli_fetch_object($approval_sqrydtls)) {
            if ($sub_prjvar != "") {
                $subprj_id = $getapprovaldtls->$sub_prjvar;
                $prj_sql = mysqli_query($con, "SELECT pid FROM prj_subproject WHERE id='$subprj_id' LIMIT 1");
                $prj_res = mysqli_fetch_object($prj_sql);
                $prj_id = $prj_res->pid;
                $orgn_id = $getapprovaldtls->$orgnid_nm;
            } else {
                $prj_id = "";
                $subprj_id = "";
                $orgn_id = "";
            }
            $stage_no = $getapprovaldtls->$field2;
            $apval_status = $getapprovaldtls->$field;
            // $refid == All records Main table id
            $refid = $getapprovaldtls->$tblid;
            if (!empty($amntfield)) {
                $request_amount = $getapprovaldtls->$amntfield;
            }

            $approval_sqry = mysqli_query($con, "SELECT id,financial_status,cash_range_req FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");
            $getapproval = mysqli_fetch_object($approval_sqry);
            $parent_id = $getapproval->id;
            $financial_status = $getapproval->financial_status;
            $cash_range = $getapproval->cash_range_req;
            if ($financial_status == '1' && $cash_range == '1') {
                $approval_sqrydtls1 = mysqli_query($con, "SELECT id FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                $stage_number = mysqli_num_rows($approval_sqrydtls1);
                if ($stage_number == 0) {
                    $approval_sqrydtls_final = mysqli_query($con, "SELECT emp_type,is_parallel FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                    $getapproval_final = mysqli_fetch_object($approval_sqrydtls_final);
                    $dtls_emp_type = $getapproval_final->emp_type;
                    $dtls_is_aprallel = $getapproval_final->is_parallel;
                } else {
                    $approval_emp = mysqli_query($con, "SELECT emp_type,is_parallel FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                    $getapproval_emp = mysqli_fetch_object($approval_emp);
                    $dtls_emp_type = $getapproval_emp->emp_type;
                    $dtls_is_aprallel = $getapproval_emp->is_parallel;
                }
            } else {
                $approval_sqrydtls1 = mysqli_query($con, "SELECT id FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                $stage_number = mysqli_num_rows($approval_sqrydtls1);
                if ($stage_number == 0) {
                    $approval_sqrydtls_final = mysqli_query($con, "SELECT emp_type,is_parallel FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                    $getapproval_final = mysqli_fetch_object($approval_sqrydtls_final);
                    $dtls_emp_type = $getapproval_final->emp_type;
                    $dtls_is_aprallel = $getapproval_final->is_parallel;
                } else {
                    $approval_emp = mysqli_query($con, "SELECT emp_type,is_parallel FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                    $getapproval_emp = mysqli_fetch_object($approval_emp);
                    $dtls_emp_type = $getapproval_emp->emp_type;
                    $dtls_is_aprallel = $getapproval_emp->is_parallel;
                }
            }
            if ($dtls_emp_type == "IN") {
                $dept_id = "";
                $creat_by = "";
                if ($orgn_id != '') {
                    $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol, $orgn_id);
                } else {
                    $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol);
                }
            } else {
                if ($crt_empid != "") {
                    $creat_by = $getapprovaldtls->$crt_empid;
                    $dept_id = getdeptid($con, $creat_by);

                    if ($orgn_id != '') {
                        $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol, $orgn_id, $group_id_nm);
                    } else {
                        $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol);
                    }
                } else {
                    $dept_id = "";
                    $creat_by = "";

                    if ($orgn_id != '') {
                        $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol, $orgn_id);
                    } else {
                        $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol);
                    }
                }
            }
            $appr_arr = explode(",", $approvar);
            //print_r($appr_arr);
            if (in_array($emp_id, $appr_arr)) {
                $totalstage = getTotalapprovalstage($con, $menuid);
                $cond_stage = $totalstage - 1;
                //echo $stage_no;
                if ($stage_no == $cond_stage) {
                    $c_stsge = $totalstage - 1;
                } else {
                    $c_stsge = $stage_no;
                }
                $subprj_id_arr[] = $subprj_id;
                $k++;


                if ($dtls_is_aprallel == '1') {

                    if ($stageColNmHistory != '') {

                        $additinol_Condition  = " AND " . $stageColNmHistory . "= " . $stage_no . " ";
                    } else {
                        $additinol_Condition = "";
                    }

                    $approval_count = mysqli_query($con, "SELECT id  FROM $dtlstable WHERE $dtlsrefidcol = '$refid' AND $dtlsapprovercol = '$emp_id' AND $dtlsstatuscol IN ('99','1','2') $additinol_Condition ");
                    if (mysqli_num_rows($approval_count) > 0) {
                        $k--;
                    }
                }
            }
            $totpen_count = $k;
            $curstge = $c_stsge;
        }
    } else {
        $totpen_count = 0;
        $curstge = "";
        $subcond = "";
    }
    //echo $curstge;
    $sub_project_string = implode(",", $subprj_id_arr);
    $subcond = "and " . $sub_prjvar . " IN (" . $sub_project_string . ")";
    return array($totpen_count, $curstge, $subcond);
}


// Get All Employee Details From ID - Return as Select Option
function getAllemployeedetailsUpdate($con, $employeeid, $selected = '', $isExcelExport = false)
{
    $option = '';

    $empalldetails = mysqli_query($con, "SELECT x.id AS empID, x.position AS desig, y.id, y.fullname AS name, d.dept_name, x.employee_id, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.id = '$employeeid' UNION SELECT x.id AS empID, x.position AS desig, y.id, y.fullname AS name, d.dept_name, x.employee_id, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = '$employeeid'");
    if (!$empalldetails) {
        return "Error In getAllemployeedetailsUpdate function: " . mysqli_error($con);
    }
    if (mysqli_num_rows($empalldetails) > 0) {

        while ($fetchqwerty = mysqli_fetch_object($empalldetails)) {

            if ($employeeid == '0') {

                $option .= '<option value="0">Other</option>';
            } else {

                // Employee Status
                $statusDisplay = '';

                if ($fetchqwerty->status == '0') {

                    $statusDisplay = $isExcelExport
                        ? ' (Resigned Employee)'
                        : ' (Resigned Employee)';
                } elseif ($fetchqwerty->status == '1') {

                    $statusDisplay = $isExcelExport
                        ? ' (Active Employee)'
                        : ' (Active Employee)';
                } elseif ($fetchqwerty->status == '2') {

                    $statusDisplay = $isExcelExport
                        ? ' (Blocked Employee)'
                        : ' (Blocked Employee)';
                }

                $empDetails = $fetchqwerty->name .
                    ' (' . $fetchqwerty->desig . ', ' .
                    $fetchqwerty->dept_name . ', ' .
                    $fetchqwerty->employee_id . ')' .
                    $statusDisplay;

                $isSelected = ($selected == $fetchqwerty->id) ? 'selected' : '';

                $option .= '<option value="' . $fetchqwerty->id . '" ' . $isSelected . '>' .
                    $empDetails .
                    '</option>';
            }
        }
    }

    return $option;
}

// Get prject and subproject and org_id
function getOrgPrjSubprj($con, $empid)
{
    $sql = mysqli_query($con, "SELECT final.org_nm, final.prj_id, final.subprj_id FROM ( SELECT x.id, x.org_nm, x.prj_id, x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id WHERE x.ref_id = 0 AND y.status = '1' AND y.id = '$empid' UNION ALL SELECT x.id, x.org_nm, x.prj_id, x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id WHERE x.ref_id <> 0 AND y.status = '1' AND y.id = '$empid' ) final ORDER BY final.id DESC LIMIT 1");

    if (!$sql) {
        return "Error In getOrgPrjSubprj function: " . mysqli_error($con);
    }

    if ($sql && mysqli_num_rows($sql) > 0) {
        $row = mysqli_fetch_assoc($sql);
        return [$row['org_nm'], $row['prj_id'], $row['subprj_id']];
    }
}

function getemployeeid($con, $empid)
{
    $empdetails = mysqli_query($con, "SELECT x.employee_id as employee_id, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id  AND y.id='" . $empid . "' UNION (SELECT x.employee_id as employee_id, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id  AND y.id='" . $empid . "')");
    $empcount = mysqli_num_rows($empdetails);
    if ($empcount > 0) {
        $empcountdetails = mysqli_fetch_object($empdetails);
        $employeeid = $empcountdetails->employee_id;
    } else {
        $employeeid = 0;
    }
    return $employeeid;
}


// START: 19-09-2026 - Function to generate approval history table with turnaround time difference
function getApprovalHistoryTable($con, $tableName, $foreignKeyName, $id,$created_on, $order = 'DESC') {
    
    $tableName = preg_replace('/[^a-zA-Z0-9_]/', '', $tableName);
    $foreignKeyName = preg_replace('/[^a-zA-Z0-9_]/', '', $foreignKeyName);
    $id = mysqli_real_escape_string($con, $id);
    $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';


    $query = "SELECT * FROM `$tableName` WHERE `$foreignKeyName` = '$id' ORDER BY $created_on $order, `id` $order";
    $result = mysqli_query($con, $query);
    if (!$result) {
        return '<div class="alert alert-danger">Error fetching data: ' . htmlspecialchars(mysqli_error($con)) . '</div>';
    }

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    if (empty($rows)) {
        return '<div class="alert alert-info text-center">No approval history records found.</div>';
    }

    $html = '<div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr class="bg-dark text-white">
                    <th>#</th>
                    <th>Action / Remark</th>
                    <th>Message / Details</th>
                    <th>Stage</th>
                    <th>Action By</th>
                    <th>Date & Time</th>
                    <th>IP Address</th>
                    <th>Time Difference</th>
                </tr>
            </thead>
            <tbody>';

    $total = count($rows);
    for ($i = 0; $i < $total; $i++) {
        $row = $rows[$i];

        $prevIndex = ($order === 'DESC') ? ($i + 1) : ($i - 1);
        $timeDiff = '-';

        if (isset($rows[$prevIndex]) && !empty($row['created_on']) && !empty($rows[$prevIndex]['created_on'])) {
            try {
                $dCurrent = new DateTime($row['created_on']);
                $dPrev    = new DateTime($rows[$prevIndex]['created_on']);
                $interval = $dPrev->diff($dCurrent);

                $days  = $interval->days; // Total days elapsed
                $hours = $interval->h;
                $mins  = $interval->i;

                $timeDiff = "{$days}d {$hours}h {$mins}m";
            } catch (Exception $e) {
                $timeDiff = '-';
            }
        }

        $remark  = $row['stage_remark'] ?? $row['remark'] ?? $row['sts_remark'] ?? '-';
        $message = $row['reqaprvlmsg'] ?? $row['aprvl_msg'] ?? $row['msg'] ?? $row['message'] ?? '-';
        
        $stage = $row['reqaprvstg'] ?? $row['stage_no'] ?? $row['stage'] ?? '-';
        if (is_numeric($stage)) {
            $stage = ($stage == 0) ? 'Initial' : ('Stage ' . $stage);
        }

        $actionBy = $row['approver_name'] ?? $row['fullname'] ?? $row['action_by'] ?? null;
        if (!$actionBy) {
            $empId = $row['stat_msg_by'] ?? $row['approvedby'] ?? $row['approve_by'] ?? null;
            if ($empId) {
                $actionBy = function_exists('getemployeedetails') ? getemployeedetails($con, $empId) : ('User #' . $empId);
            }
        }
        if (!$actionBy) {
            $actionBy = '-';
        }

        $createdOn = $row['created_on'] ?? $row['approve_date'] ?? $row['created_date'] ?? '-';
        if ($createdOn !== '-' && strtotime($createdOn)) {
            $createdOn = date('d-m-Y h:i A', strtotime($createdOn));
        }

        $ip = $row['ipaddress'] ?? $row['ip_address'] ?? $row['appv_ip'] ?? $row['ip'] ?? '-';

        $html .= '<tr>';
        $html .= '<td>' . ($i + 1) . '</td>';
        $html .= '<td><span class="label label-info font-weight-bold">' . htmlspecialchars($remark) . '</span></td>';
        $html .= '<td>' . nl2br(htmlspecialchars($message)) . '</td>';
        $html .= '<td>' . htmlspecialchars($stage) . '</td>';
        $html .= '<td>' . htmlspecialchars($actionBy) . '</td>';
        $html .= '<td>' . htmlspecialchars($createdOn) . '</td>';
        $html .= '<td>' . htmlspecialchars($ip) . '</td>';
        $html .= '<td>' . htmlspecialchars($timeDiff) . '</td>';
        $html .= '</tr>';
    }

    $html .= '</tbody></table></div>';
    return $html;
}
// END: 19-09-2026

?>

<?php  

  /*
    $histrytable            : History table name
    $history_refclmn_name   : History table reference column name (linked to the main table)
    $history_approve_status : History table approval status column name
    $history_stage          : History table approval stage column name
    $history_action_by      : History table action-by column name
    $history_action_date    : History table action date/time column name
    $maintable_id_value     : Main table column value (used to link the history table)

    $approver_array         : Return value of the getApprover_delay() function
    $maxStage               : Return value of the getmaxStage() function 
    $maxApprover            : Return value of the getmaxapprover() function
  */ 

  // getApprover_delay() This function for get the all approver stage wise in a array
    function getApprover_delay($con,$histrytable,$history_refclmn_name,$history_approve_status,$history_stage,$history_action_by,$history_action_date,$maintable_id_value) {
    
        $qry = "
            SELECT
                h.id,
                h.`$history_refclmn_name` AS ref_id,
                h.`$history_approve_status` AS approval_status,
                h.`$history_stage` AS workflow_stage,
                h.`$history_action_by` AS action_by_col,
                h.`$history_action_date` AS action_date_col,
                r.`$history_action_by` AS raise_by,
                r.`$history_action_date` AS raise_date
            FROM `$histrytable` h
            LEFT JOIN `$histrytable` r
                ON r.id = (
                    SELECT MAX(r2.id)
                    FROM `$histrytable` r2
                    WHERE r2.`$history_refclmn_name` = h.`$history_refclmn_name`
                      AND r2.`$history_approve_status` IN('0','10')
                      AND r2.`$history_stage` IN('0','')
                )
            WHERE h.`$history_refclmn_name` = ?
              AND h.`$history_approve_status` NOT IN ('0','3','4','94','6')
              AND h.id >r.id
            ORDER BY h.id ASC
        ";
    
        $stmt = $con->prepare($qry);
    
        if (!$stmt) {
            die("SQL Prepare Error: " . $con->error);
        }
    
        $stmt->bind_param("s", $maintable_id_value);
    
        if (!$stmt->execute()) {
            die("SQL Execute Error: " . $stmt->error);
        }
    
        $result = $stmt->get_result();
    
        if ($result->num_rows == 0) {
            $stmt->close();
            return array();
        }
    
        $approvalTrail = array();
    
        $displayStage = 1;
        $previousStatus = null;
        $previousActionTimestamp = null;
    
        while ($row = $result->fetch_assoc()) {
            $dbStage = (int)$row['workflow_stage'];
            $status  = (int)$row['approval_status'];
    
            if ($previousActionTimestamp === null) {
                if (!empty($row['raise_date'])) {
                    $previousActionTimestamp =
                        strtotime($row['raise_date']);
                }
            }
    
            if ($previousStatus === null) {
                $displayStage = 1;
            } elseif ($previousStatus == 93) {
                $displayStage++;
            }
    
            if ($status == 1 || $dbStage == 11) {
                $displayStage = 11;
            }
    
            $employeeId = $row['action_by_col'];
            $approverName = getAllemployeedetails($con,$employeeId,true);
    
            $approverName = str_replace(',', '', $approverName);
            if (empty($approverName)) {
                $approverName = 'N/A';
            }
    
            $approvalDate = '';
            $approvalTimestamp = false;
    
            if (!empty($row['action_date_col'])) {
                $approvalTimestamp = strtotime($row['action_date_col']);
    
                if ($approvalTimestamp !== false) {
                    $approvalDate = date('d-m-Y H:i:s',$approvalTimestamp);
                }
            } 
    
            $delay = '0m';
            $over_delay = 0;
    
            if ($previousActionTimestamp !== null && $approvalTimestamp !== false) {
    
                $difference = $approvalTimestamp - $previousActionTimestamp;
    
                if ($difference < 0) {
                    $difference = 0;
                }
                
                $fiveDaysInSeconds = 5 * 24 * 60 * 60;
                if ($difference > $fiveDaysInSeconds) {
                    $over_delay = 1;
                }
                
                $days = floor($difference / 86400);
                $hours = floor(
                    ($difference % 86400) / 3600
                );
    
                $minutes = floor(
                    ($difference % 3600) / 60
                );
    
                $delayParts = array();
    
                if ($days > 0) {
                    $delayParts[] = $days . 'd';
                }
    
                if ($hours > 0) {
                    $delayParts[] = $hours . 'h';
                }
    
                if ($minutes > 0) {
                    $delayParts[] = $minutes . 'm';
                }
    
    
                $delay = !empty($delayParts)
                    ? implode(' ', $delayParts)
                    : '0m';
            }
    
            if ($displayStage >= 1 && $displayStage <= 11) {
    
                $approvalTrail[$displayStage][] = array(
                    'id' => $row['id'],
                    'name' => $approverName,
                    'date' => $approvalDate,
                    'delay' => $delay,
                    'over_delay' => $over_delay,
                    'stage' => $dbStage,
                    'status' => $status
                );
            }
    
            if ($approvalTimestamp !== false) {
                $previousActionTimestamp =
                    $approvalTimestamp;
            }
    
            $previousStatus = $status;
        }
    
        $stmt->close();
        return $approvalTrail;
    }

  // getmaxStage() This function for Max stages have on history table
    function getmaxStage($con,$histrytable,$history_stage) {
        $qry = "
            SELECT MAX(`$history_stage`) AS max_stage
            FROM `$histrytable`
            WHERE `$history_stage` <> 11
        ";
    
        $result = mysqli_query($con, $qry);
    
        if (!$result) {
            return 1;
        }
    
        $row = mysqli_fetch_assoc($result);
    
        $max_stage = (int)($row['max_stage'] ?? 0);
    
        return $max_stage + 1;
    }

  // getApprover_delay_dynamic_th() This function for Dynamic Table Heading
    function getApprover_delay_dynamic_th($con, $histrytable, $history_stage){
        $maxStage = getmaxStage($con,$histrytable,$history_stage);
        $html = '';
        for ($stage = 1; $stage <= $maxStage; $stage++) {
            $is_final = ($stage == $maxStage);
            $stage_name = $is_final
                ? 'Final Stage'
                : 'Stage ' . $stage;
    
            $stage_id = $is_final
                ? 'stage_11'
                : 'stage_' . $stage;
    
            $html .= '
                <th id="' . $stage_id . '" class="text-center">
                    ' . $stage_name . '
                </th>
            ';
        }
    
        return $html;
    }


  // getApprover_delay_dynamic_td() This function for Dynamic Table Data
    function getApprover_delay_dynamic_td($approver_array, $maxStage){
        $html = '';
    
        for ($td = 1; $td <= $maxStage; $td++) {
    
            $html .= '<td class="approval-stage">';
    
            $approvers = [];
    
            if ($td == $maxStage) {
                
                $approvers = $approver_array[11] ?? [];
    
            } else {
                $approvers = $approver_array[$td] ?? [];
            }
    
            if (!empty($approvers)) {
    
                foreach ($approvers as $approver) {
    
                    $name = htmlspecialchars(
                        $approver['name'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );
    
                    $date = htmlspecialchars(
                        $approver['date'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );
    
                    $delay = htmlspecialchars(
                        $approver['delay'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );
    
                    $stage = (int)($approver['stage'] ?? 0);
                    $delayClass = (($approver['over_delay'] ?? 0) == 1)
                        ? 'bg-danger'
                        : 'bg-secondary';
                
                    $html .= '
                        <div class="mb-1">
                
                            ' . str_replace('(', '<br>(', htmlspecialchars($approver['name'])) . '
                            <small>
                                ' . htmlspecialchars($approver['date']) . '
                            </small>
                
                            <span
                                class="badge ' . $delayClass . ' ms-1 "
                                title="Delay: ' . htmlspecialchars($approver['delay']) . '"
                            >
                                ' . htmlspecialchars($approver['delay']) . '
                            </span>
                
                        </div>
                    ';
                }
    
            } else {
    
                $html .= '
                    <span class="text-muted">
                        N/A
                    </span>
                ';
            }

            $html .= '</td>';
        }
    
        return $html;
    }

  /*
    Call the functions like this

    This one is for the table heading
    ---------------------------------
    <?php 
        $histrytable = "prj_project_aprrove";
        $history_stage = "stage_no";
        echo getApprover_delay_dynamic_th($con, $histrytable, $history_stage);
    ?>


    This one is for the table data
    ------------------------------

    $maxStage=getmaxStage($con,$histrytable,$history_stage);  (place this before loop)

    $approver_array = getApprover_delay($con,$histrytable,$history_refclmn_name,$history_approve_status,$history_stage,$history_action_by,$history_action_date,$maintable_id_value);

    <td></td>
    ' . getApprover_delay_dynamic_td($approver_array, $maxStage) . '
    <td></td>

    
  */


  //Function for CSV download
    // getmaxapprover() This function for get max approver
    function getmaxapprover($con,$histrytable,$history_action_by,$history_refclmn_name,$history_approve_status,$history_stage) {

        $qry = "
            SELECT MAX(approver_count) AS max_approver
            FROM (
                SELECT
                    h.`$history_refclmn_name` AS ref_id,
                    COUNT(h.`$history_action_by`) AS approver_count
                FROM `$histrytable` h
    
                LEFT JOIN `$histrytable` r
                    ON r.id = (
                        SELECT MAX(r2.id)
                        FROM `$histrytable` r2
                        WHERE r2.`$history_refclmn_name` =
                              h.`$history_refclmn_name`
                          AND r2.`$history_approve_status` IN('0','10')
                          AND r2.`$history_stage` IN('0','')
                    )
    
                WHERE h.`$history_action_by` IS NOT NULL
                  AND h.`$history_action_by` <> ''
    
                  AND h.`$history_approve_status`
                      NOT IN ('0','3','4','94','6')
    
                  AND h.id > r.id
    
                GROUP BY h.`$history_refclmn_name`
            ) AS approval_counts
        ";
    
        $result = mysqli_query($con, $qry);
    
        if (!$result) {
            return 0;
        }
    
        $row = mysqli_fetch_assoc($result);
    
        return (int)($row['max_approver'] ?? 0);
    }

    // getApprovalCsvHeaders() This function for CSV Header
    function getApprovalCsvHeaders($maxApprover){
        $headers = [];
    
        for ($person = 1; $person <= $maxApprover; $person++) {
            $headers[] = "P-$person" . "_action_by";
            $headers[] = "P-$person" . "_action_date";
            $headers[] = "P-$person" . "_delay";
        }
    
        return $headers;
    }
     
    // getApprovalCsvData() This function for CSV data 
    function getApprovalCsvData($approver_array, $maxApprover){
        $data = [];
        
        $allApprovers = !empty($approver_array)
            ? array_merge(...array_values($approver_array))
            : [];
    
        for ($person = 0; $person < $maxApprover; $person++) {
    
            $approver = $allApprovers[$person] ?? [];
    
            $data[] = $approver['name'] ?? '';
            $data[] = $approver['date'] ?? '';
            $data[] = $approver['delay'] ?? '';
        }
    
        return $data;
    }


    /*
    Call the functions like this

    This one is for the CSV heading
    ---------------------------------
    <?php 
        $approvalHeading=getApprovalCsvHeaders($maxApprover);
        $lineData = array_merge($lineData,$approvalHeading);
    ?>


    This one is for the CSV data
    ------------------------------
    $approver_array=getApprover_delay($con, $table, $fieldname, $refcolmn, $hstg_nm, $dtlsapprovercol, 'approve_date', $refid);
    $approvalData = getApprovalCsvData($approver_array, $maxApprover);
    $lineData = array_merge($lineData, $approvalData);

    
  */
  
  
    function convertAmountToWords($amount, $currency = 'INR')
    {
        // [main name, small unit name, number system]
        $currencies = [
            'INR'  => ['Rupees',  'Paise',  'indian'],
            'USD'  => ['Dollars', 'Cents',  'intl'],
            'EURO' => ['Euros',   'Cents',  'intl'],
            'GBP'  => ['Pounds',  'Pence',  'intl'],
            'CNY'  => ['Yuan',    'Fen',    'intl'],
            'RUB'  => ['Rubles',  'Kopeks', 'intl'],
        ];
    
        $key = strtoupper(trim((string) $currency));
        if ($key === '') {
            $key = 'INR';                      // blank currency means INR
        }
        [$major, $minor, $system] = $currencies[$key] ?? [$key, '', 'intl'];
    
        // Truncate to 2 decimals like the old code, without float errors
        $cents = (int) floor(round(abs((float) $amount) * 100, 4));
        $no    = intdiv($cents, 100);   // whole part
        $point = $cents % 100;          // paise / cents
    
        $digits_1 = strlen((string) $no);
        $i        = 0;
        $str      = array();
        $words    = array(
            0  => '',
            1  => 'One',
            2  => 'Two',
            3  => 'Three',
            4  => 'Four',
            5  => 'Five',
            6  => 'Six',
            7  => 'Seven',
            8  => 'Eight',
            9  => 'Nine',
            10 => 'Ten',
            11 => 'Eleven',
            12 => 'Twelve',
            13 => 'Thirteen',
            14 => 'Fourteen',
            15 => 'Fifteen',
            16 => 'Sixteen',
            17 => 'Seventeen',
            18 => 'Eighteen',
            19 => 'Nineteen',
            20 => 'Twenty',
            30 => 'Thirty',
            40 => 'Forty',
            50 => 'Fifty',
            60 => 'Sixty',
            70 => 'Seventy',
            80 => 'Eighty',
            90 => 'Ninety'
        );
    
        // Names by position (counter)
        if ($system === 'indian') {
            $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
        } else {
            $digits = array('', 'Hundred', 'Thousand', 'Hundred', 'Million', 'Hundred', 'Billion');
        }
    
        while ($i < $digits_1) {
            // Indian: 2 digits, 1 digit, then 2 digits each time
            // International: 2 digits, 1 digit, repeated (groups of 3)
            if ($system === 'indian') {
                $divider = ($i == 2) ? 10 : 100;
            } else {
                $divider = ($i % 3 == 2) ? 10 : 100;
            }
    
            $number = $no % $divider;
            $no     = intdiv($no, $divider);
            $i     += ($divider == 10) ? 1 : 2;
    
            if ($number) {
                $counter = count($str);
                $scale   = $digits[$counter];
    
                // International: hundreds digit of a thousand/million group
                // when the two digits before it are 00 (example 100,000)
                if ($system !== 'indian' && $counter > 1 && $counter % 2 == 1 && empty($str[$counter - 1])) {
                    $scale .= ' ' . $digits[$counter + 1];
                }
    
                if ($number < 21) {
                    $text = $words[$number];
                } else {
                    $text = $words[intdiv($number, 10) * 10] . ' ' . $words[$number % 10];
                }
    
                $entry = trim($text . ' ' . $scale);
    
                // "and" after Hundred when the last two digits are not zero
                if ($counter == 1 && $str[0]) {
                    $entry .= ' and';
                }
    
                $str[] = $entry;
            } else {
                $str[] = null;
            }
        }
    
        $whole_words = trim(implode(' ', array_reverse(array_filter($str))));
        if ($whole_words === '') {
            $whole_words = 'Zero';
        }
    
        $result = $whole_words . ' ' . $major;
    
        // Paise / cents
        if ($point > 0 && $minor !== '') {
            if ($point < 21) {
                $point_words = $words[$point];
            } else {
                $point_words = $words[intdiv($point, 10) * 10] . ' ' . $words[$point % 10];
            }
            $result .= ' and ' . trim($point_words) . ' ' . $minor;
        }
    
        return trim($result);
    }
    
    //
    
    function getLatestChildOrganisation($con, $org_id, $created_date) {
        
        $org_id       = $org_id;
        $created_date = mysqli_real_escape_string($con, $created_date);
        $max          = 200;
        $counter      = 0;
            
        $chain   = [];     
        $queue   = [$org_id];
        $visited = [];
            
        while (!empty($queue) && $counter < $max) {
            $current_id = array_shift($queue);
            if (isset($visited[$current_id])) continue;
                    
                $visited[$current_id] = true;
                $query = "SELECT `id`, `organisation`, `org_type`, `parent_org_id`, `effective_from`
                              FROM `prj_organisation`
                              WHERE (`id` = '$current_id' OR `parent_org_id` = '$current_id')
                              AND `status` IN ('1','25')";
                $result = mysqli_query($con, $query);
            
                 if ($result) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $chain[$row['id']] = $row;
                            // queue up children for further traversal, unless it's the same node
                            if ($row['id'] != $current_id && !isset($visited[$row['id']])) {
                                $queue[] = $row['id'];
                            }
                        }
                    }
                    $counter++;
                }
            
                if (empty($chain)) {
                    return null;
                }
            
                $candidates = array_filter($chain, function ($row) use ($created_date) {
                    return $row['effective_from'] === null || $row['effective_from'] <= $created_date;
                });
            
                if (empty($candidates)) {
                    return null; 
                }
            
                $best = null;
                foreach ($candidates as $row) {
                    if ($best === null) {
                        $best = $row;
                        continue;
                    }
                    $bestDate = $best['effective_from'];
                    $rowDate  = $row['effective_from'];
            
                    if ($rowDate !== null && ($bestDate === null || $rowDate > $bestDate)) {
                        $best = $row;
                    }
                }
            
        return $best;
    }
    
    function createOrgView($id, $con){                         

        $query = mysqli_query($con, "SELECT * FROM prj_organisation WHERE id=" . $id);              
        $sql = mysqli_fetch_object($query);
        if ($sql->parent_org_id==NULL){
            $org_id = $sql->id;                         
        }
        if (!$sql->parent_org_id==NULL){  
            $org_id = createOrgView($sql->parent_org_id, $con);     
        }       
        return $org_id;
    }

      
?>

