<?php
require_once('CommonFunction.php');

class OCLListFunction
{
    private $con;
    private $session_id;
    private $commonFunction;

    // ================= HISTORY TABLE =================
    private $table         = 'fin_optr_credit_limit_history';
    private $fieldname     = 'parent_id';
    private $getfield      = 'sts_remark';
    private $hstatus       = 'status';
    private $getfield_id   = 'approve_by';
    private $hstage        = 'stage';
    private $group_id_name = 'group_id';

    // ================= MAIN TABLE ====================
    private $tblid          = 'id';
    private $maintable      = 'fin_optr_credit_limit';
    private $maintbl_status = 'apv_status';
    private $maintbl_stage  = 'stage';

    // Initializes the database connection, session ID, and BG pagination handler.
    public function __construct($con, $session_id)
    {
        $this->con            = $con;
        $this->session_id     = $session_id;
        $this->commonFunction = new CommonFunction($con);
    }

    // Prepares Operator Credit Limit query for list pages.
    public function getOCLBaseQuery($pageName, $tab)
    {
        $query = "SELECT x.* FROM view_operator_credit_limit x WHERE 1=1";

        if ($pageName == 'My_Credit_Limit') {
            $query .= " AND x.created_by = '" . $this->session_id . "'";
        }

        if ($pageName == "My_Credit_Limit" || $pageName == "All_Credit_Limit") {

            $tabQueries = [
                'pending'  => " AND x.apv_status IN ('0','2')",
                'approved' => " AND x.apv_status = '1'",
                'hold'     => " AND x.apv_status = '4'",
                'recheck'  => " AND x.apv_status = '3'",
                'reject'   => " AND x.apv_status = '6'"
            ];
        } elseif ($pageName == "Pending_Credit_Limit") {

            $tabQueries = [
                'pending' => " AND x.apv_status IN ('0','2')",
                'hold'    => " AND x.apv_status = '4' AND EXISTS (SELECT 1 FROM fin_optr_credit_limit_history h WHERE h.parent_id = x.id AND h.stage = x.stage AND h.status = '4' AND h.approve_by = '" . $this->session_id . "')",
                'recheck' => " AND x.apv_status = '3' AND EXISTS (SELECT 1 FROM fin_optr_credit_limit_history h WHERE h.parent_id = x.id AND h.stage = x.stage AND h.status = '3' AND h.approve_by = '" . $this->session_id . "')"
            ];
        } else {
            return false;
        }

        if (isset($tabQueries[$tab])) {
            $query .= $tabQueries[$tab];
        }

        return $query;
    }

    /**
     * Prepares Operator Credit Limit record details for the My Credit Limit & All Credit Limit listing and its Excel/PDF export.
     */
    public function getRowDataAllMy($fetch, $menuid, $pageName = false, $pdf_excel = false, $exceltyp = false, $allExlMaxApv = '')
    {
        $con = $this->con;

        static $empCache   = [];
        static $deptCache  = [];
        static $dateFormat = null;

        if ($dateFormat === null) $dateFormat = getdateformat($con);

        // ================= BASIC DATA || Main Table ====================
        $refid       = $fetch->id;
        $empid       = $fetch->created_by;
        $stat        = $fetch->apv_status;
        $stage_no    = $fetch->stage;
        $org_id      = $fetch->org_id;
        $prj_id      = $fetch->prj_id;
        $subprj_id   = $fetch->subprj_id;
        $request_amt = $fetch->amount;

        // ================= DATE FORMATTING ================
        $from_date  = $this->commonFunction->formatDateTime($fetch->from_date, $dateFormat);
        $to_date    = $this->commonFunction->formatDateTime($fetch->to_date, $dateFormat);
        $created_on = $this->commonFunction->formatDateTime($fetch->created_on, $dateFormat . ' H:i:s');

        // ================= EMPLOYEE CACHE =================
        if (!isset($empCache[$empid])) $empCache[$empid] = getAllemployeedetails($con, $empid) ?? 'Not Available';

        $created_by_name = $empCache[$empid];

        // ================= DEPARTMENT =====================
        if (!isset($deptCache[$empid])) $deptCache[$empid] = getdeptid($con, $empid);

        $deptid = $deptCache[$empid];

        $where   = "$this->fieldname='$refid' ORDER BY id DESC LIMIT 1";
        $groupid = getDbResult($con, $this->group_id_name, $this->table, $where);

        // ================= APPROVAL STATUS DETAILS =======
        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $this->table, $this->fieldname, $this->getfield_id, $this->hstatus, $this->tblid, $refid, $this->hstage, $org_id, $this->group_id_name, $groupid, $this->maintable, $this->maintbl_status, $this->maintbl_stage);
        } else {
            $data = statuswithother($con, $this->table, $this->fieldname, $refid, $stat, $this->getfield_id);
        }

        // ================= STATUS =========================
        $status = getstatus($con, $this->table, $this->fieldname, $refid, $this->getfield, $this->hstatus);

        // ================= STAGE REMARK =========================
        $stageremark = getapprovalremark($con, $menuid, $this->table, $refid, $stage_no, $this->fieldname, $this->hstage, $this->hstatus, $request_amt);

        // ================= STATUS COLORS =================
        if (!$pdf_excel) $colors = $this->commonFunction->colorOptionsPagination($stat);

        // ================= HISTORY STATUS ================
        $hist_status = getDbResult($con, $this->hstatus, $this->table, "$this->fieldname='$refid' ORDER BY id DESC LIMIT 1");

        if ($pageName == 'All_Credit_Limit' && !$exceltyp) {
            $delay_approver_array = getApprover_delay($con, $this->table, $this->fieldname, $this->hstatus, $this->hstage, $this->getfield_id, 'approve_date', $refid);
        }

        // ================= RETURN DATA ====================
        $returnData = [
            'id'            => $refid,
            'req_no'        => $this->commonFunction->safe($fetch->req_no),
            'optr_nm'       => $this->commonFunction->safe($fetch->optr_nm),
            'orgn'          => $this->commonFunction->safe($fetch->orgn),
            'pname'         => $this->commonFunction->safe($fetch->pname),
            'spname'        => $this->commonFunction->safe($fetch->spname),
            'from_date'     => $from_date,
            'to_date'       => $to_date,
            'amount'        => $request_amt,
            'raiser'        => $created_by_name,
            'created_on'    => $created_on,
            'status'        => $this->commonFunction->safe($status),
            'data'          => $this->commonFunction->safe($data),
            'stg_remark'    => $this->commonFunction->safe($stageremark),
            'empid'         => $empid,
            'stat'          => $stat,
            'hist_status'   => $hist_status
        ];

        if (!$pdf_excel) {
            $returnData['style']     = $colors['style'];
            $returnData['stage_clr'] = $colors['stage'];
        }

        if ($pageName == 'All_Credit_Limit' && !$exceltyp) {
            $returnData['delay_approver_array'] = getApprovalCsvData($delay_approver_array, $allExlMaxApv);
        }
        return $returnData;
    }

    /** 
     *  Prepares Operator Credit Limit record details for the Pending Credit Limit listing and its Excel/PDF export.
     */
    public function getRowDataPending($fetch, $menuid, $isPending, $pdf_excel = false, $exceltyp = false)
    {
        $con        = $this->con;
        $session_id = $this->session_id;

        static $empCache   = [];
        static $deptCache  = [];
        static $dateFormat = null;

        if ($dateFormat === null) $dateFormat = getdateformat($con);

        // ================= BASIC DATA ====================
        $refid    = $fetch->id;
        $empid    = $fetch->created_by;
        $stat     = $fetch->apv_status;
        $stage_no = $fetch->stage;
        $org_id   = $fetch->org_id;

        // ================= DATE FORMATTING ================
        $from_date  = $this->commonFunction->formatDateTime($fetch->from_date, $dateFormat);
        $to_date    = $this->commonFunction->formatDateTime($fetch->to_date, $dateFormat);
        $created_on = $this->commonFunction->formatDateTime($fetch->created_on, $dateFormat . ' H:i:s');

        // ================= EMPLOYEE CACHE =================
        if (!isset($empCache[$empid])) $empCache[$empid] = getAllemployeedetails($con, $empid) ?? 'Not Available';

        $created_by_name = $empCache[$empid];

        // ================= DEPARTMENT =====================
        if (!isset($deptCache[$empid])) $deptCache[$empid] = getdeptid($con, $empid);

        $deptid = $deptCache[$empid];

        // ================= APPROVAL DATA ==================
        $prj_id      = $fetch->prj_id;
        $subprj_id   = $fetch->subprj_id;
        $request_amt = $fetch->amount;

        // ================= STATUS =========================
        $status = getstatus($con, $this->table, $this->fieldname, $refid, $this->getfield, $this->hstatus);

        $where   = "$this->fieldname='$refid' ORDER BY id DESC LIMIT 1";
        $groupid = getDbResult($con, $this->group_id_name, $this->table, $where);

        // ================= APPROVAL STATUS DETAILS =======
        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $this->table, $this->fieldname, $this->getfield_id, $this->hstatus, $this->tblid, $refid, $this->hstage, $org_id, $this->group_id_name, $groupid, $this->maintable, $this->maintbl_status, $this->maintbl_stage);
        } else {
            $data = statuswithother($con, $this->table, $this->fieldname, $refid, $stat, $this->getfield_id);
        }

        $stageremark = getapprovalremark($con, $menuid, $this->table, $refid, $stage_no, $this->fieldname, $this->hstage, $this->hstatus, $request_amt);

        // ================= APPROVER =======================
        $approver = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $this->table, $this->fieldname, $refid, $this->hstatus, $this->hstage, $this->getfield_id, $org_id, $this->group_id_name, $groupid);

        $approverarray = array_filter(array_map('trim', explode(',', (string)$approver)));

        // ================= STATUS COLORS =================
        if (!$pdf_excel) $colors = $this->commonFunction->colorOptionsPagination($stat);

        // ================= HISTORY STATUS ================
        $hist_status = getDbResult($con, $this->hstatus, $this->table, "$this->fieldname='$refid' ORDER BY id DESC LIMIT 1");

        // ================= PENDING VALIDATION =============
        if ($isPending && !in_array($session_id, $approverarray)) return null;

        // ================= RETURN DATA ====================
        $returnData = [
            'id'          => $refid,
            'req_no'      => $this->commonFunction->safe($fetch->req_no),
            'empid'       => $empid,
            'stat'        => $stat,
            'stage_no'    => $stage_no,
            'optr_nm'     => $this->commonFunction->safe($fetch->optr_nm),
            'orgn'        => $this->commonFunction->safe($fetch->orgn),
            'pname'       => $this->commonFunction->safe($fetch->pname),
            'spname'      => $this->commonFunction->safe($fetch->spname),
            'from_date'   => $from_date,
            'to_date'     => $to_date,
            'amount'      => $request_amt,
            'raiser'      => $created_by_name,
            'created_on'  => $created_on,
            'status'      => $this->commonFunction->safe($status),
            'data'        => $this->commonFunction->safe($data),
            'stg_remark'  => $this->commonFunction->safe($stageremark),
            'hist_status' => $hist_status
        ];

        if (!$pdf_excel) {
            $returnData['style']     = $colors['style'];
            $returnData['stage_clr'] = $colors['stage'];
        }

        return $returnData;
    }
}
