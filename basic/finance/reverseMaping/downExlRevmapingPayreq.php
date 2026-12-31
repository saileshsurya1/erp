<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
//======================================================================================
# Module Name: Finance Module
# Page Name: Vendor Entry List excel downlod. By Sreedhar Panigrahi
# About Page: This page is used for Vendor invoice entry list request php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 19-10-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 19-10-2023 
# Database Tables: 
//======================================================================================
header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=revmaping_jo_list.csv");
header("Pragma: no-cache");
header("Expires: 0");
$output = fopen("php://output", "w");

if (session_id() == "") {
    session_start();
}
$query = $_POST['query'];
$caltype = $_POST['caltype'];
$pageNam = $_POST['pageNam'];

$stme12 = mysqli_query($con, $query);
$total_data = mysqli_num_rows($stme12);


function shownamefromidAlt($con, $fieldname, $table, $where)
{
    $qry = "SELECT $fieldname FROM $table WHERE $where ";
    $result = $con->query($qry);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $fieldname = $row[$fieldname];
        }
        return $fieldname;
    }
}
$url = "finance/reverseMaping/OthpayReversemapList.php";
$menuid = getMenuById($con, $url);

if ($caltype == '99') {
    if ($pageNam == 'rvmpF') {
        fputcsv($output, array('S/N', 'Req. Number', 'Request Date', 'Request Amount', 'Organisation', 'Project Name', 'Sub-Project Name', 'Head Name', 'Particular Name', 'Responsible Persion', 'Number', 'Created By', 'Status', 'Status Details'));

        if ($total_data > 0) {
            $i = $start + 1;
            mysqli_data_seek($stme12, 0); // Reset pointer
            while ($fetchp = mysqli_fetch_object($stme12)) {

                // Extract variables
                $pr_num = $fetchp->pr_num;
                $created_on = date('d-m-Y', strtotime($fetchp->payreq_dt));
                $payreq_amt = $fetchp->payreq_amt;
                $organisation = $fetchp->organisation;
                $pname = $fetchp->pname;
                $spname = $fetchp->spname;
                $subtypenm = $fetchp->subtypenm;
                $prtclrId = $fetchp->prtclr;
                $jo_number = 'Not Available'; // Static for now as in original
                $fullname = $fetchp->fullname;
                $RespersonName = $fetchp->RespersonName;
                $status = 'Not Created'; // Static as in display code
                $status_details = 'Rev. Mapping Pending'; // Static as well

                $lnkwith = $fetchp->lnkwith;
                $col_nm = $fetchp->col_nm;
                $prtclrNm = shownamefromidAlt($con, "$col_nm", "$lnkwith", "id='$prtclrId'");

                // Step 3: Write row to CSV
                fputcsv($output, array($i, $pr_num, $created_on, $payreq_amt, $organisation, $pname, $spname, $subtypenm, $prtclrNm, $RespersonName, $jo_number, $fullname, $status, $status_details));

                $i++;
            }
        } else {
            // Step 4: Fallback if no data
            fputcsv($output, array('No data was found. Please try your request again or check listing.'));
        }
    } else if ($pageNam == 'approvalPending') {
        fputcsv($output, array('S/N', 'Req. Number', 'Request Date', 'Request Amount', 'Organisation', 'Project Name', 'Sub-Project Name', 'Head Name', 'Particular Name', 'Responsible Persion', 'Number', 'Created By', 'Status', 'Status Details'));

        if ($total_data > 0) {
            $i = $start + 1;
            mysqli_data_seek($stme12, 0); // Reset result pointer

            while ($fetchp = mysqli_fetch_object($stme12)) {
                $revmapId = $fetchp->revmapId;
                $payrqId = $fetchp->payrqId;
                $status = $fetchp->status;
                $stageNo = $fetchp->stageNo;
                $createdDt = $fetchp->createdDt;
                $allpayid = $fetchp->allpayid;
                $organisation_id = $fetchp->organisation_id;
                $rev_map_pr_num = $fetchp->revmap_pr_num;
                $payreq_amt = $fetchp->payreq_amt;
                $otherPayid = $fetchp->otherPayid;
                $prtclrId = $fetchp->prtclrId;
                $prjid = $fetchp->prjid;
                $subprj_id = $fetchp->subprj_id;
                $organisation = $fetchp->organisation;
                $pname = $fetchp->pname;
                $spname = $fetchp->spname;
                $createdBy = $fetchp->createdBy;
                $mapto_no = $fetchp->mapto_no;
                $fullname = $fetchp->fullname;
                $RespersonName = $fetchp->RespersonName;
                $subtypenm = $fetchp->subtypenm;
                $CreatorDptId = getdeptid($con, $createdBy);
                $isRequired = $fetchp->isRequired;

                $gettable = 'fin_reversMappingsp_history';
                $colfield1 = 'revmapId';
                $colfield2 = 'CreatedBy';
                $colfield3 = 'status';
                $stageColumnHistory = 'stageNo';
                if ($isRequired == '0') {
                    $url = "finance/reverseMaping/reverse_mapNotRqFormApvlList.php";
                    $menuid = getMenuById($con, $url);
                    $mapto_no = "<small style='color:red'>Mapping Not Required<small>";
                    $bkClr = "background: cornsilk;";
                } else {
                    if ($othrhead == '1') {
                        $mapto_no = 'PO-' . $mapto_no;
                    } else if ($othrhead == '2') {
                        $mapto_no = 'JO-' . $mapto_no;
                    }
                    $bkClr = '';
                }

                $action_button_show = checkbutton($con, $menuid, $stageNo, $status, $prjid, $subprj_id, $CreatorDptId, $payreq_amt, $gettable, $colfield1, $revmapId, $colfield2, $colfield3, $createdBy, $stageColumnHistory);
                $approverIds = explode(',', $action_button_show);

                if (in_array($sessionid, $approverIds)) {

                    $lnkwith = $fetchp->lnkwith;
                    $col_nm = $fetchp->col_nm;

                    $prtclrNm = shownamefromidAlt($con, "$col_nm", "$lnkwith", "id='$prtclrId'");

                    $created_on = date('d-m-Y H:i:s', strtotime($createdDt));
                    $statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_reversMappingsp_history', 'revmapId', $revmapId, 'remark', 'status');

                    if ($status == 0 || $status == 2) {
                        $data = payliststatuswith($con, $menuid, $stageNo, $status, $prjid, $subprj_id, $CreatorDptId, $payreq_amt, $createdBy, 'fin_reversMappingsp_history', 'revmapId', 'CreatedBy', 'status', 'id', $revmapId, 'stageNo');
                    } else {
                        $data = statuswithother($con, 'fin_reversMappingsp_history', 'revmapId', $revmapId, $status, 'createdBy', 'status');
                    }

                    // Write the row to CSV
                    fputcsv($output, array(
                        $i,
                        $rev_map_pr_num,
                        $created_on,
                        $payreq_amt,
                        $organisation,
                        $pname,
                        $spname,
                        $subtypenm,
                        $prtclrNm,
                        $RespersonName,
                        $mapto_no,
                        $fullname,
                        $statusNM,
                        $data
                    ));

                    $i++;
                }
            }
            if ($i == $start + 1) {
                fputcsv($output, array('No matching approval pending data was found for your session.'));
            }
        } else {
            fputcsv($output, array('No data was found. Please try your request again or check the listing.'));
        }
    } else {
        fputcsv($output, array('S/N', 'Req. Number', 'Request Date', 'Request Amount', 'Organisation', 'Project Name', 'Sub-Project Name', 'Head Name', 'Particular Name', 'Responsible Persion', 'Number', 'Created By', 'Status', 'Status Details'));

        if ($total_data > 0) {
            $i = $start + 1;
            mysqli_data_seek($stme12, 0); // Reset pointer to top of result set

            while ($fetchp = mysqli_fetch_object($stme12)) {

                $rev_map_pr_num = $fetchp->revmap_pr_num;
                $created_on = date('d-m-Y H:i:s', strtotime($fetchp->createdDt));
                $payreq_amt = $fetchp->payreq_amt;
                $organisation = $fetchp->organisation;
                $pname = $fetchp->pname;
                $spname = $fetchp->spname;
                $subtypenm = $fetchp->subtypenm;
                $prtclrId = $fetchp->prtclrId;
                $isRequired = $fetchp->isRequired;

                $mapto_no = $fetchp->mapto_no;
                $fullname = $fetchp->fullname;
                $RespersonName = $fetchp->RespersonName;
                $status = $fetchp->status;
                $revmapId = $fetchp->revmapId;
                $createdBy = $fetchp->createdBy;
                $stageNo = $fetchp->stageNo;
                $payreq_amt = $fetchp->payreq_amt;
                $prjid = $fetchp->prjid;
                $subprj_id = $fetchp->subprj_id;
                $CreatorDptId = getdeptid($con, $createdBy);

                $lnkwith = $fetchp->lnkwith;
                $col_nm = $fetchp->col_nm;


                if ($isRequired == '0') {
                    $url = "finance/reverseMaping/reverse_mapNotRqFormApvlList.php";
                    $menuid = getMenuById($con, $url);
                    $mapto_no = "<small style='color:red'>Mapping Not Required<small>";
                    $bkClr = "background: cornsilk;";
                } else {
                    if ($othrhead == '1') {
                        $mapto_no = 'PO-' . $mapto_no;
                    } else if ($othrhead == '2') {
                        $mapto_no = 'JO-' . $mapto_no;
                    }
                    $bkClr = '';
                }
                $prtclrNm = shownamefromidAlt($con, "$col_nm", "$lnkwith", "id='$prtclrId'");

                // Status Name
                $statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_reversMappingsp_history', 'revmapId', $revmapId, 'remark', 'status');

                // Status Details
                if ($status == 0 || $status == 2) {
                    $status_details = payliststatuswith($con, $menuid, $stageNo, $status, $prjid, $subprj_id, $CreatorDptId, $payreq_amt, $createdBy, 'fin_reversMappingsp_history', 'revmapId', 'CreatedBy', 'status', 'id', $revmapId, 'stageNo');
                } else {
                    $status_details = statuswithother($con, 'fin_reversMappingsp_history', 'revmapId', $revmapId, $status, 'createdBy', 'status');
                }

                // Step 3: Write to CSV
                fputcsv($output, array(
                    $i,
                    $rev_map_pr_num,
                    $created_on,
                    $payreq_amt,
                    $organisation,
                    $pname,
                    $spname,
                    $subtypenm,
                    $prtclrNm,
                    $RespersonName,
                    $mapto_no,
                    $fullname,
                    $statusNM,
                    $status_details
                ));

                $i++;
            }
        } else {
            // Step 4: No data fallback
            fputcsv($output, array('No data was found. Please try your request again or check the listing.'));
        }
    }
} else if ($caltype == '999') {
    if ($pageNam == 'approvalPending') {

        fputcsv($output, array('S/N', 'Payment Request No.', 'Payment Request By', 'Payment Created Dt.', 'PFR Responsible Persion', 'PFR Closing Dt.', 'Rev Mapping Req. Number', 'Request Date', 'Request Amount', 'Organisation', 'Project Name', 'Sub-Project Name', 'Head Name', 'Particular Name', 'Jo/Po/Ren/- Number', 'Balance', 'Reverse mapping Amount', 'Created By', 'Status', 'Status Details'));

        if ($total_data > 0) {
            $i = $start + 1;
            mysqli_data_seek($stme12, 0); // Reset result pointer

            while ($fetchp = mysqli_fetch_object($stme12)) {
                $revmapId = $fetchp->revmapId;
                $payrqId = $fetchp->payrqId;
                $allpayid = $fetchp->allpayid;
                $otherPayid = $fetchp->otherPayid;
                $isRequired = $fetchp->isRequired;

                $status = $fetchp->status;
                $stageNo = $fetchp->stageNo;
                $createdDt = $fetchp->createdDt;
                $organisation_id = $fetchp->organisation_id;
                $Req_pr_num = $fetchp->pr_num;
                $rev_map_pr_num = $fetchp->revmap_pr_num;
                $payreq_amt = $fetchp->payreq_amt;
                $prtclrId = $fetchp->prtclrId;
                $prjid = $fetchp->prjid;
                $subprj_id = $fetchp->subprj_id;
                $organisation = $fetchp->organisation;
                $pname = $fetchp->pname;
                $spname = $fetchp->spname;
                $createdBy = $fetchp->createdBy;
                $mapto_no = $fetchp->mapto_no;
                $fullname = $fetchp->fullname;
                $subtypenm = $fetchp->subtypenm;
                $CreatorDptId = getdeptid($con, $createdBy);

                $gettable = 'fin_reversMappingsp_history';
                $colfield1 = 'revmapId';
                $colfield2 = 'CreatedBy';
                $colfield3 = 'status';
                $stageColumnHistory = 'stageNo';
                if ($isRequired == '0') {
                    $url = "finance/reverseMaping/reverse_mapNotRqFormApvlList.php";
                    $menuid = getMenuById($con, $url);
                    $mapto_no = "<small style='color:red'>Mapping Not Required<small>";
                    $bkClr = "background: cornsilk;";
                } else {
                    if ($othrhead == '1') {
                        $mapto_no = 'PO-' . $mapto_no;
                    } else if ($othrhead == '2') {
                        $mapto_no = 'JO-' . $mapto_no;
                    }
                    $bkClr = '';
                }

                $action_button_show = checkbutton($con, $menuid, $stageNo, $status, $prjid, $subprj_id, $CreatorDptId, $payreq_amt, $gettable, $colfield1, $revmapId, $colfield2, $colfield3, $createdBy, $stageColumnHistory);
                $approverIds = explode(',', $action_button_show);

                if (in_array($sessionid, $approverIds)) {
                    $payment_req_by = shownamefromidAlt($con, 'fullname', 'fin_all_pay_request x INNER JOIN mstr_emp y ON (x.payreq_by_id = y.id)', "x.pay_request_id=$payrqId");
                    $payReqDt = shownamefromidAlt($con, 'payreq_dt', 'fin_all_pay_request', "pay_request_id=$payrqId");
                    $resPerson_nm = $fetchp->RespersonName;
                    $pfrClosingDt = shownamefromidAlt($con, 'pfr_comp_time', 'fin_payment_request_others ', "id=$otherPayid");

                    $mapto_no_Cl_blnc = shownamefromidAlt($con, 'mapto_no_Cl_blnc', 'fin_reversMapping_dtlsp ', "revmapId=$revmapId");
                    $mapping_amount = shownamefromidAlt($con, 'mapping_amount', 'fin_reversMapping_dtlsp ', "revmapId=$revmapId");

                    $headtype = shownamefromidAlt($con, 'othrhead', 'fin_payment_request_others', "id='$otherPayid'");
                    if ($headtype == '2') {
                        $sub_table = 'prj_vendor';
                        $columnNm = 'vendor_name';
                    } else if ($headtype == '1') {
                        $sub_table = 'prj_supplier';
                        $columnNm = 'supplier_name';
                    } else if ($headtype == '73') {
                        $sub_table = 'prj_creditor';
                        $columnNm = 'companynm';
                    } else if ($headtype == '160') {
                        $sub_table = 'prj_optr_master';
                        $columnNm = 'operatorname';
                    }
                    $prtclrNm = shownamefromidAlt($con, $columnNm, "$sub_table", "id=$prtclrId");

                    $created_on = date('d-m-Y H:i:s', strtotime($createdDt));
                    $statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_reversMappingsp_history', 'revmapId', $revmapId, 'remark', 'status');

                    if ($status == 0 || $status == 2) {
                        $data = payliststatuswith($con, $menuid, $stageNo, $status, $prjid, $subprj_id, $CreatorDptId, $payreq_amt, $createdBy, 'fin_reversMappingsp_history', 'revmapId', 'CreatedBy', 'status', 'id', $revmapId, 'stageNo');
                    } else {
                        $data = statuswithother($con, 'fin_reversMappingsp_history', 'revmapId', $revmapId, $status, 'createdBy', 'status');
                    }

                    // Write the row to CSV

                    fputcsv($output, array(
                        $i,
                        $Req_pr_num,
                        $payment_req_by,
                        $payReqDt,
                        $resPerson_nm,
                        $pfrClosingDt,
                        $rev_map_pr_num,
                        $created_on,
                        $payreq_amt,
                        $organisation,
                        $pname,
                        $spname,
                        $subtypenm,
                        $prtclrNm,
                        $mapto_no,
                        $mapto_no_Cl_blnc,
                        $mapping_amount,
                        $fullname,
                        $statusNM,
                        $data
                    ));

                    $i++;
                }
            }
            if ($i == $start + 1) {
                fputcsv($output, array('No matching approval pending data was found for your session.'));
            }
        } else {
            fputcsv($output, array('No data was found. Please try your request again or check the listing.'));
        }
    } else {
        fputcsv($output, array('S/N', 'Payment Request No.', 'Payment Request By', 'Payment Created Dt.', 'PFR Responsible Persion', 'PFR Closing Dt.', 'Rev Mapping Req. Number', 'Request Date', 'Request Amount', 'Organisation', 'Project Name', 'Sub-Project Name', 'Head Name', 'Particular Name', 'Jo/Po/Ren/- Number', 'Balance', 'Reverse mapping Amount', 'Created By', 'Status', 'Status Details'));



        if ($total_data > 0) {
            $i = $start + 1;
            mysqli_data_seek($stme12, 0); // Reset pointer to top of result set

            while ($fetchp = mysqli_fetch_object($stme12)) {
                $revmapId = $fetchp->revmapId;
                $payrqId = $fetchp->payrqId;
                $allpayid = $fetchp->allpayid;
                $otherPayid = $fetchp->otherPayid;

                $Req_pr_num = $fetchp->pr_num;
                $rev_map_pr_num = $fetchp->revmap_pr_num;
                $created_on = date('d-m-Y H:i:s', strtotime($fetchp->createdDt));
                $payreq_amt = $fetchp->payreq_amt;
                $organisation = $fetchp->organisation;
                $pname = $fetchp->pname;
                $spname = $fetchp->spname;
                $subtypenm = $fetchp->subtypenm;
                $prtclrId = $fetchp->prtclrId;
                $isRequired = $fetchp->isRequired;

                $headtype = shownamefromidAlt($con, 'othrhead', 'fin_payment_request_others', "id='$otherPayid'");
                if ($headtype == '2') {
                    $sub_table = 'prj_vendor';
                    $columnNm = 'vendor_name';
                } else if ($headtype == '1') {
                    $sub_table = 'prj_supplier';
                    $columnNm = 'supplier_name';
                } else if ($headtype == '73') {
                    $sub_table = 'prj_creditor';
                    $columnNm = 'companynm';
                } else if ($headtype == '160') {
                    $sub_table = 'prj_optr_master';
                    $columnNm = 'operatorname';
                }
                $prtclrNm = shownamefromidAlt($con, $columnNm, "$sub_table", "id=$prtclrId");

                $payment_req_by = shownamefromidAlt($con, 'fullname', 'fin_all_pay_request x INNER JOIN mstr_emp y ON (x.payreq_by_id = y.id)', "x.pay_request_id=$payrqId");
                $payReqDt = shownamefromidAlt($con, 'payreq_dt', 'fin_all_pay_request', "pay_request_id=$payrqId");
                $resPerson_nm = $fetchp->RespersonName;
                $pfrClosingDt = shownamefromidAlt($con, 'pfr_comp_time', 'fin_payment_request_others ', "id=$otherPayid");
                $mapto_no = $fetchp->mapto_no;
                $fullname = $fetchp->fullname;
                $status = $fetchp->status;
                $mapto_no_Cl_blnc = shownamefromidAlt($con, 'mapto_no_Cl_blnc', 'fin_reversMapping_dtlsp ', "revmapId=$revmapId");
                $mapping_amount = shownamefromidAlt($con, 'mapping_amount', 'fin_reversMapping_dtlsp ', "revmapId=$revmapId");


                $createdBy = $fetchp->createdBy;
                $stageNo = $fetchp->stageNo;
                $payreq_amt = $fetchp->payreq_amt;
                $prjid = $fetchp->prjid;
                $subprj_id = $fetchp->subprj_id;
                $CreatorDptId = getdeptid($con, $createdBy);

                if ($isRequired == '0') {
                    $url = "finance/reverseMaping/reverse_mapNotRqFormApvlList.php";
                    $menuid = getMenuById($con, $url);
                    $mapto_no = "<small style='color:red'>Mapping Not Required<small>";
                    $bkClr = "background: cornsilk;";
                } else {
                    if ($othrhead == '1') {
                        $mapto_no = 'PO-' . $mapto_no;
                    } else if ($othrhead == '2') {
                        $mapto_no = 'JO-' . $mapto_no;
                    }
                    $bkClr = '';
                }

                // Status Name
                $statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_reversMappingsp_history', 'revmapId', $revmapId, 'remark', 'status');

                // Status Details
                if ($status == 0 || $status == 2) {
                    $status_details = payliststatuswith($con, $menuid, $stageNo, $status, $prjid, $subprj_id, $CreatorDptId, $payreq_amt, $createdBy, 'fin_reversMappingsp_history', 'revmapId', 'CreatedBy', 'status', 'id', $revmapId, 'stageNo');
                } else {
                    $status_details = statuswithother($con, 'fin_reversMappingsp_history', 'revmapId', $revmapId, $status, 'createdBy', 'status');
                }

                // Step 3: Write to CSV
                fputcsv($output, array(
                    $i,
                    $Req_pr_num,
                    $payment_req_by,
                    $payReqDt,
                    $resPerson_nm,
                    $pfrClosingDt,
                    $rev_map_pr_num,
                    $created_on,
                    $payreq_amt,
                    $organisation,
                    $pname,
                    $spname,
                    $subtypenm,
                    $prtclrNm,
                    $mapto_no,
                    $mapto_no_Cl_blnc,
                    $mapping_amount,
                    $fullname,
                    $statusNM,
                    $status_details
                ));

                $i++;
            }
        } else {
            // Step 4: No data fallback
            fputcsv($output, array('No data was found. Please try your request again or check the listing.'));
        }
    }
}
fclose($output);
