<?php

function securityStatusDetailsV2($con, $row, $tab = '')
{
    if ($tab === '') {
        $tab = (string)($_GET['tabValue'] ?? '10');
    }

    // Hold records show the employee who placed the hold.
    if ($tab === '4') {
        return statuswithother(
            $con,
            'fin_payreq_aprvl_msg',
            'allpayreqid',
            $row->id,
            $row->payreq_status,
            'stat_msg_by'
        );
    }

    // Pending and urgent records show the current pending approver.
    $menuid = getMenuById(
        $con,
        'finance/Pending_apvl_payReq/Security_pending_apvl/Security_payRequest.php'
    );

    $stage_no = $row->current_aprvl_stage;
    $stat = $row->payreq_status;
    $project_id = $row->project_id;
    $subproj_id = $row->sub_prj;
    $dept_id = getdeptid($con, $row->payreq_by_id);
    $requestamt = $row->payreq_amt;
    $created_by = $row->payreq_by_id;

    $dtlstable = 'fin_payreq_aprvl_msg';
    $dtlsrefidcol = 'payreqid';
    $getfield_id = 'stat_msg_by';
    $dtlsstatuscol = 'payreq_status';
    $tblid = 'id';
    $refid = $row->pay_request_id;
    $stageColumnHistory = 'reqaprvstg';
    $orgn_id = $row->organisation_id;

    return payliststatuswith(
        $con,
        $menuid,
        $stage_no,
        $stat,
        $project_id,
        $subproj_id,
        $dept_id,
        $requestamt,
        $created_by,
        $dtlstable,
        $dtlsrefidcol,
        $getfield_id,
        $dtlsstatuscol,
        $tblid,
        $refid,
        $stageColumnHistory,
        $orgn_id
    );
}

function securityStatusDetails($con, $row)
{
    return securityStatusDetailsV2($con, $row);
}
