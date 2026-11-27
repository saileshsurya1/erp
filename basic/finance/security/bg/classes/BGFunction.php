<?php
class BGFunction
{
    private $con;
    private $bgPagination;
    private $session_id;

    // Initializes the database connection, session ID, and BG pagination handler.
    public function __construct($con, $session_id, $usePagination = true)
    {
        $this->con          = $con;
        $this->session_id   = $session_id;
        $this->bgPagination = $usePagination ? new BGPagination() : null;
    }

    /**
     * Prepares BG record details for the My BG & All BG listing and its Excel/PDF export.
     */
    public function getRowDataAllMy($fetch, $menuid, $pageName = false, $pdf_excel = false, $exceltyp = false, $allExlMaxApv = '')
    {
        $con = $this->con;

        // ================= HISTORY TABLE =================
        $table         = 'fin_bg_enquiry_msgs';
        $fieldname     = 'bg_id';
        $getfield      = 'remarks';
        $hstatus       = 'bg_status';
        $getfield_id   = 'created_by';
        $hstage        = 'stage_no';
        $group_id_name = 'group_id';

        // ================= MAIN TABLE ====================
        $tblid          = 'id';
        $maintable      = 'fin_bgdtls';
        $maintbl_status = 'status';
        $maintbl_stage  = 'stage_no';

        static $empCache   = [];
        static $deptCache  = [];
        static $dateFormat = null;

        if ($dateFormat === null) $dateFormat = getdateformat($con);

        // ================= BASIC DATA ====================
        $refid    = $fetch->id;
        $empid    = $fetch->created_by;
        $stat     = $fetch->status;
        $stage_no = $fetch->stage_no;
        $org_id   = $fetch->orgnstion;

        // ================= DATE FORMATTING ================
        $dts          = $this->formatDateTime($fetch->bgd_dt, $dateFormat);
        $created_on   = $this->formatDateTime($fetch->created_on, $dateFormat);
        $dtx          = $this->formatDateTime($fetch->bgexpr_dt, $dateFormat);
        $dtclm        = $this->formatDateTime($fetch->bgclaim_dt, $dateFormat);

        // ================= EMPLOYEE CACHE =================
        if (!isset($empCache[$empid])) $empCache[$empid] = getAllemployeedetails($con, $empid) ?? 'Not Available';

        $created_by_name = $empCache[$empid];

        // ================= DEPARTMENT =====================
        if (!isset($deptCache[$empid])) $deptCache[$empid] = getdeptid($con, $empid);

        $deptid = $deptCache[$empid];

        // ================= APPROVAL DATA ==================
        $prj_id      = $fetch->prj;
        $subprj_id   = $fetch->subprj;
        $request_amt = $fetch->bg_amnt;

        // ================= STATUS =========================
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $hstatus);

        $where   = "$fieldname='$refid' ORDER BY id DESC LIMIT 1";
        $groupid = getDbResult($con, $group_id_name, $table, $where);

        // ================= APPROVAL STATUS DETAILS =======
        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $hstatus, $tblid, $refid, $hstage, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id);
        }

        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $hstage, $hstatus, $request_amt);

        // ================= STATUS COLORS =================
        if (!$pdf_excel) $colors = $this->bgPagination->colorOptionsPagination($stat);

        // ================= HISTORY STATUS ================
        $hist_status = getDbResult($con, $hstatus, $table, "$fieldname='$refid' ORDER BY id DESC LIMIT 1");

        if ($pageName == 'All_BG') {
            $delay_approver_array = getApprover_delay($con, $table, $fieldname, $hstatus, $hstage, $getfield_id, 'created_on', $refid);
        }

        // ================= RETURN DATA ====================
        $returnData = [
            'id'            => $refid,
            'empid'         => $empid,
            'stat'          => $stat,
            'stage_no'      => $stage_no,
            'bg_date'       => $dts,
            'created_on'    => $created_on,
            'bgexpr_dt'     => $dtx,
            'bgclaim_dt'    => $dtclm,
            'orgn'          => $fetch->orgn,
            'pname'         => $fetch->pname,
            'spname'        => $fetch->spname,
            'bgdoc_no'      => $fetch->bgdoc_no,
            'bg_amnt'       => $fetch->bg_amnt,
            'bg_bnknm'      => $fetch->bg_bnknm,
            'dept_bg'       => $fetch->dept_bg,
            'raiser'        => $created_by_name,
            'sanction_name' => $fetch->sanction_name,
            'isuedto'       => $fetch->isuedto,
            'stte'          => $fetch->stte,
            'status'        => $status,
            'data'          => $data,
            'stg_remark'    => $stageremark,
            'hist_status'   => $hist_status
        ];

        if ($exceltyp) {
            $returnData['purpose_bg']   = $fetch->purpose_bg;
            $returnData['in_favour_of'] = $fetch->in_favour_of;
            $returnData['ttl_amt']      = $fetch->totl_amnt;
        }

        if (!$pdf_excel) {
            $returnData['style']     = $colors['style'];
            $returnData['stage_clr'] = $colors['stage'];
        }

        if ($pageName == 'All_BG') {
            $returnData['delay_approver_array'] = $pdf_excel
                ? getApprovalCsvData($delay_approver_array, $allExlMaxApv)
                : $delay_approver_array;
        }

        return $returnData;
    }

    /** 
     *  Prepares BG record details for the Pending BG listing and its Excel/PDF export.
     */
    public function getRowDataPending($fetch, $menuid, $isPending, $pdf_excel = false, $exceltyp = false)
    {
        $con        = $this->con;
        $session_id = $this->session_id;

        // ================= HISTORY TABLE =================
        $table         = 'fin_bg_enquiry_msgs';
        $fieldname     = 'bg_id';
        $getfield      = 'remarks';
        $hstatus       = 'bg_status';
        $getfield_id   = 'created_by';
        $hstage        = 'stage_no';
        $group_id_name = 'group_id';

        // ================= MAIN TABLE ====================
        $tblid          = 'id';
        $maintable      = 'fin_bgdtls';
        $maintbl_status = 'status';
        $maintbl_stage  = 'stage_no';

        static $empCache   = [];
        static $deptCache  = [];
        static $dateFormat = null;

        if ($dateFormat === null) $dateFormat = getdateformat($con);

        // ================= BASIC DATA ====================
        $refid    = $fetch->id;
        $empid    = $fetch->created_by;
        $stat     = $fetch->status;
        $stage_no = $fetch->stage_no;
        $org_id   = $fetch->orgnstion;

        // ================= DATE FORMATTING ================
        $dts          = $this->formatDateTime($fetch->bgd_dt, $dateFormat);
        $created_on   = $this->formatDateTime($fetch->created_on, $dateFormat);
        $dtx          = $this->formatDateTime($fetch->bgexpr_dt, $dateFormat);
        $dtclm        = $this->formatDateTime($fetch->bgclaim_dt, $dateFormat);

        // ================= EMPLOYEE CACHE =================
        if (!isset($empCache[$empid])) $empCache[$empid] = getAllemployeedetails($con, $empid) ?? 'Not Available';

        $created_by_name = $empCache[$empid];

        // ================= DEPARTMENT =====================
        if (!isset($deptCache[$empid])) $deptCache[$empid] = getdeptid($con, $empid);

        $deptid = $deptCache[$empid];

        // ================= APPROVAL DATA ==================
        $prj_id      = $fetch->prj;
        $subprj_id   = $fetch->subprj;
        $request_amt = $fetch->bg_amnt;

        // ================= STATUS =========================
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $hstatus);

        $where   = "$fieldname='$refid' ORDER BY id DESC LIMIT 1";
        $groupid = getDbResult($con, $group_id_name, $table, $where);

        // ================= APPROVAL STATUS DETAILS =======
        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $hstatus, $tblid, $refid, $hstage, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id);
        }

        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $hstage, $hstatus, $request_amt);

        // ================= APPROVER =======================
        $approver = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $refid, $hstatus, $hstage, $getfield_id, $org_id, $group_id_name, $groupid);

        $approverarray = array_filter(array_map('trim', explode(',', (string)$approver)));

        // ================= STATUS COLORS =================
        if (!$pdf_excel) $colors = $this->bgPagination->colorOptionsPagination($stat);

        // ================= HISTORY STATUS ================
        $hist_status = getDbResult($con, $hstatus, $table, "$fieldname='$refid' ORDER BY id DESC LIMIT 1");

        // ================= PENDING VALIDATION =============
        if ($isPending && !in_array($session_id, $approverarray)) return null;

        // ================= RETURN DATA ====================
        $returnData = [
            'id'            => $refid,
            'empid'         => $empid,
            'stat'          => $stat,
            'stage_no'      => $stage_no,
            'bg_date'       => $dts,
            'created_on'    => $created_on,
            'bgexpr_dt'     => $dtx,
            'bgclaim_dt'    => $dtclm,
            'orgn'          => $fetch->orgn,
            'pname'         => $fetch->pname,
            'spname'        => $fetch->spname,
            'bgdoc_no'      => $fetch->bgdoc_no,
            'bg_amnt'       => $fetch->bg_amnt,
            'bg_bnknm'      => $fetch->bg_bnknm,
            'dept_bg'       => $fetch->dept_bg,
            'raiser'        => $created_by_name,
            'sanction_name' => $fetch->sanction_name,
            'isuedto'       => $fetch->isuedto,
            'stte'          => $fetch->stte,
            'status'        => $status,
            'data'          => $data,
            'stg_remark'    => $stageremark,
            'hist_status'   => $hist_status
        ];

        if ($exceltyp) {
            $returnData['purpose_bg']   = $fetch->purpose_bg;
            $returnData['in_favour_of'] = $fetch->in_favour_of;
            $returnData['ttl_amt']      = $fetch->totl_amnt;
        }

        if (!$pdf_excel) {
            $returnData['style']     = $colors['style'];
            $returnData['stage_clr'] = $colors['stage'];
        }

        return $returnData;
    }

    public function getBGViewDetails($getall_query, $slctapnd_qry, $history)
    {
        $details = [
            'bg_details'       => [],
            'security_details' => [],
            'history'          => []
        ];

        $queries = [
            'bg_details'       => $getall_query,
            'security_details' => $slctapnd_qry,
            'history'          => $history
        ];

        foreach ($queries as $key => $query) {
            $result = mysqli_query($this->con, $query);

            if (!$result) {
                throw new Exception('Unable to fetch ' . $key . ': ' . mysqli_error($this->con));
            }

            while ($row = mysqli_fetch_assoc($result)) {
                $details[$key][] = $row;
            }
        }

        return $details;
    }

    public function formatDateTime($datetime, $format)
    {
        if (empty($datetime) || $datetime === '0000-00-00 00:00:00' || $datetime === '0000-00-00') {
            return 'Not Available';
        }

        $timestamp = strtotime($datetime);

        return ($timestamp !== false) ? date($format, $timestamp) : 'Not Available';
    }

    public function safe($value)
    {
        return !empty($value) ? htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8') : 'Not Available';
    }

    /** Santosh
     * Fetch project records based on organisation configuration.
     * Mandatory fields: org_id
     * Returns an array ($projectData)
     */
    public function getProjectRecords($org_id)
    {
        $org_id = mysqli_real_escape_string($this->con, $org_id);

        if (empty($org_id)) {
            return [];
        }

        $query = mysqli_query($this->con, "SELECT id, pname FROM `prj_project` WHERE status ='1' AND ptype_org = '$org_id' OR ptype = 'Corporate' ORDER BY pname");

        if (!$query) {
            return [];
        }

        $projectData = [];

        while ($row = mysqli_fetch_assoc($query)) {
            $projectData[] = [
                'id'   => $row['id'],
                'name' => $row['pname']
            ];
        }

        return $projectData;
    }

    /** Santosh
     * Fetch sub-project records based on project configuration.
     * Mandatory fields: prj_id
     * Returns an array ($subProjectData)
     */
    public function getSubprojectRecords($prj_id)
    {
        $prj_id = mysqli_real_escape_string($this->con, $prj_id);

        if (empty($prj_id)) {
            return false;
        }

        $query = mysqli_query($this->con, "SELECT id, spname FROM prj_subproject WHERE pid = '$prj_id' AND status = '1' ORDER BY spname ASC");

        if (!$query) {
            return false;
        }

        $subProjectData = [];

        while ($row = mysqli_fetch_assoc($query)) {
            $subProjectData[] = [
                'id'   => $row['id'],
                'name' => $row['spname']
            ];
        }

        return $subProjectData;
    }

    // Store activity
    public function storeActivity($bg_id, $ip_address, $status_details, $sub_sub_module2, $created_by)
    {
        $module          = 'Finance';
        $sub_module      = 'All Security Type';
        $sub_sub_module  = 'BG Processing';
        $module_details  = 'finance/security/bg/bg_view.php?id=' . $bg_id;

        storeAllActivity($this->con, $module, $sub_module, $module_details, $status_details, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
    }

    // Escape input values
    public function escape($value)
    {
        return ($value !== null && $value !== '')
            ? mysqli_real_escape_string($this->con, trim((string)$value))
            : '';
    }


    // Get request IP address
    public function getUserIpAddr()
    {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        }

        return $_SERVER['REMOTE_ADDR'] ?? '';
    }
}
