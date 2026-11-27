<?php
function int_fnd_transfer_pending($con, $sessionid){
    $url = "finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php";
    $menuid = getMenuById($con, $url);
    $table             = 'internal_fund_transfer';
    $field             = 'approval_status';
    $field2            = 'current_aprvl_stage';
    $crt_empid         = 'created_by';
    $historytable      = 'internal_fund_aprvl_msg';
    $typefield         = 'status';
    $typevalue         = '1';
    $sub_prjvar        = 'subprjId';
    $dtlsrefidcol      = "request_id";
    $dtlsstatuscol     = "req_status";
    $dtlsapprovercol   = "stat_msg_by";
    $tblid             = 'id';
    $amntfield         = '';
    $stageColNmHistory = "reqaprvstg";
    $orgid_nm          = 'org_id';
    $group_id_nm       = '';
    $childtable        = 'internal_fund_transfer_details';
    $child_parentcol   = 'parent_id';
    $child_subprjcol   = 'subprjId';
    $child_orgcol      = 'org_id';
    $child_typecol     = 'type';
    $child_typeval     = 'FROM';
    // start
    $subprj_id_arr = array();
    $emp_id = $sessionid;

    $whereCondition = "($field = '2' OR $field = '0')";
    if ($typefield != "" && $typevalue != "") {
        $whereCondition .= " AND $typefield = '$typevalue'";
    }

    $approval_sqrydtls = mysqli_query($con, "SELECT * FROM $table WHERE $whereCondition");
    $numchk = mysqli_num_rows($approval_sqrydtls);
    $k = 0;
    $c_stsge = 0;

    if ($numchk > 0) {
        while ($getapprovaldtls = mysqli_fetch_object($approval_sqrydtls)) {
            $refid = $getapprovaldtls->$tblid;
            $subprj_id = "";
            $prj_id = "";
            $orgn_id = "";
            $request_amount = ($amntfield != "" && isset($getapprovaldtls->$amntfield)) ? $getapprovaldtls->$amntfield : "";

            // fetch child info
            if ($childtable != "" && $child_parentcol != "" && $child_subprjcol != "" && $child_orgcol != "" && $child_typecol != "" && $child_typeval != "") {
                $childQry = mysqli_query($con, "
                    SELECT $child_subprjcol AS subprjId, $child_orgcol AS org_id 
                    FROM $childtable 
                    WHERE $child_parentcol = '$refid' AND $child_typecol = '$child_typeval' 
                    LIMIT 1
                ");
                if ($childRow = mysqli_fetch_object($childQry)) {
                    $subprj_id = $childRow->subprjId;
                    $orgn_id = $childRow->org_id;

                    $prj_sql = mysqli_query($con, "SELECT pid FROM prj_subproject WHERE id='$subprj_id' LIMIT 1");
                    $prj_res = mysqli_fetch_object($prj_sql);
                    if ($prj_res) {
                        $prj_id = $prj_res->pid;
                    }
                }
            }

            $stage_no = $getapprovaldtls->$field2;
            $apval_status = $getapprovaldtls->$field;

            // approval matrix
            $approval_sqry = mysqli_query($con, "SELECT id, financial_status, cash_range_req FROM module_approval_matrix WHERE menu_id = '$menuid'");
            $getapproval = mysqli_fetch_object($approval_sqry);
            $parent_id = $getapproval->id;
            $financial_status = $getapproval->financial_status;
            $cash_range = $getapproval->cash_range_req;

            if ($financial_status == '1' && $cash_range == '1') {
                $amountQry = mysqli_query($con, "SELECT emp_type, is_parallel FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                if (mysqli_num_rows($amountQry) == 0) {
                    $amountQry = mysqli_query($con, "SELECT emp_type, is_parallel FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                }
            } else {
                $amountQry = mysqli_query($con, "SELECT emp_type, is_parallel FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                if (mysqli_num_rows($amountQry) == 0) {
                    $amountQry = mysqli_query($con, "SELECT emp_type, is_parallel FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                }
            }

            $getapproval_final = mysqli_fetch_object($amountQry);
            $dtls_emp_type = $getapproval_final->emp_type;
            $dtls_is_aprallel = $getapproval_final->is_parallel;

            $dept_id = '';
            $creat_by = ($crt_empid != "" && isset($getapprovaldtls->$crt_empid)) ? $getapprovaldtls->$crt_empid : '';

            if (in_array($dtls_emp_type, array('JP', 'SP')) && $creat_by != '') {
                $dept_id = getdeptid($con, $creat_by);
            }

            if ($dtls_emp_type == "SP") {
                $where = "$dtlsrefidcol = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                $group_id = getResult($con, $group_id_nm, $historytable, $where);
            }

            $approvar = getapprover(
                $con,$menuid,$stage_no,$apval_status,$prj_id,$subprj_id,$dept_id,
                $request_amount,$creat_by,$historytable,$dtlsrefidcol,$refid,
                $dtlsstatuscol,$stageColNmHistory,$dtlsapprovercol,
                ($orgn_id != "" ? $orgn_id : ""),
                ($group_id_nm != "" ? $group_id_nm : ""),
                (isset($group_id) ? $group_id : "")
            );

            $appr_arr = explode(",", $approvar);
            if (in_array($emp_id, $appr_arr)) {
                $totalstage = getTotalapprovalstage($con, $menuid);
                $cond_stage = $totalstage - 1;
                $c_stsge = ($stage_no == $cond_stage) ? $cond_stage : $stage_no;

                $subprj_id_arr[] = $subprj_id;
                $k++;

                if (in_array($dtls_is_aprallel, array('1', '2', '3'))) {
                    $addCond = ($stageColNmHistory != "") ? " AND $stageColNmHistory = $stage_no" : '';
                    $grpCond = ($dtls_is_aprallel == '3' && $group_id_nm != "") ? " AND $group_id_nm = '$group_id'" : '';
                    $statuses = array('1' => '99', '2' => '92', '3' => '91');
                    $sts = $statuses[$dtls_is_aprallel];

                    $approval_count = mysqli_query(
                        $con,
                        "SELECT id FROM $historytable WHERE $dtlsrefidcol = '$refid'
                         AND $dtlsapprovercol = '$emp_id' AND $dtlsstatuscol IN ('$sts','1','2')
                         $addCond $grpCond"
                    );

                    if (mysqli_num_rows($approval_count) > 0) {
                        $k--;
                    }
                }
            }
        }
    }

    $totpen_count = $k;
    return $totpen_count;
}
?>
