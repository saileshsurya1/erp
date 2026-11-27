<?php
require_once('CommonFunction.php');

class OCLApproval
{
    private $con;
    private $session_id;
    private $created_at;
    private $commonFunction;

    // ================= MAIN TABLE ====================
    private $mainTable       = "fin_optr_credit_limit";
    private $req_amt         = "amount";
    private $main_status     = "apv_status";
    private $main_stage      = "stage";

    // ================= HISTORY TABLE =================
    private $details_table   = "fin_optr_credit_limit_history";
    private $refidcol        = "parent_id";
    private $approvercol     = "approve_by";
    private $stage_no_name   = "stage";
    private $approve         = "status";
    private $group_id_name   = "group_id";

    public function __construct($con, $session_id)
    {
        $this->con            = $con;
        $this->session_id     = $session_id;
        $this->created_at     = date('Y-m-d H:i:s');
        $this->commonFunction = new CommonFunction($con);
    }

    // Main method: Process all approval actions
    public function processApproval($post)
    {
        try {
            if (empty($post['action'])) {
                throw new Exception("Invalid action");
            }

            if (empty($post['old_sessionid']) || $post['old_sessionid'] != $this->session_id) {
                throw new Exception("You are not the assigned approver for this request");
            }

            $action = $post['action'];
            mysqli_begin_transaction($this->con);

            if ($action == 'Approve') {
                $result = $this->approveRequest($post);
            } else {
                $result = $this->processOtherActions($post, $action);
            }

            if (empty($result)) {
                throw new Exception("Unable to process approval request");
            }

            mysqli_commit($this->con);

            // Clear the pending records stored in the session cache.
            $this->commonFunction->clearPendingOCLCache();

            return ['status' => 1, 'message' => 'success'];
        } catch (Exception $e) {
            mysqli_rollback($this->con);
            return ['status' => 0, 'message' => $e->getMessage()];
        }
    }

    // APPROVE ACTION
    private function approveRequest($post)
    {
        // Input Variables Sanitisation
        $data = $this->getPostData($post);

        // Fetch Group ID
        $where   = "{$this->refidcol} = '{$data['parent_id']}' ORDER BY `id` DESC LIMIT 1";
        $groupid = getDbResult($this->con, $this->group_id_name, $this->details_table, $where);

        // Fetch Dept ID
        $deptId  = $data['dept_id'];

        $resultData = getapprovaldetails($this->con, $data['menu_id'], $data['stage'], $this->req_amt, $data['parent_id'], $data['status'], $this->details_table, $this->refidcol, $this->approvercol, $this->approve, $data['project_id'], $data['sub_project_id'], $deptId, $data['created_by'], $data['org_id'], $this->stage_no_name, $this->group_id_name, $groupid);

        if (!is_array($resultData) || count($resultData) < 6) {
            throw new Exception("Invalid approval data returned");
        }

        list($nextStatus, $currentStage, $approvalStatus, $remark, $approvalStage, $groupId) = $resultData;

        $fields = [
            'Next Status'       => $nextStatus,
            'Current Stage'     => $currentStage,
            'Approval Status'   => $approvalStatus,
            'Remark'            => $remark,
            'Approval Stage No' => $approvalStage,
            'Group ID'          => $groupId
        ];

        foreach ($fields as $field => $value) {
            if ($value === null || $value === '') {
                throw new Exception("Missing Approval Data: " . $field);
            }
        }

        $this->updateApprovalDetails($data, $nextStatus, $currentStage, $approvalStatus, $remark, $approvalStage, $groupId);

        $employeeName = $this->getEmployeeName();

        if ($nextStatus == '1') {
            $notificationmsg = "Operator Credit Limit Request No. " . $data['req_no'] . " for Amount Rs. " . $data['amount_value'] . " has been finally approved by " . $employeeName . ".";
            $url             = "basic/finance/CreditLimit/operator_credit_limit/my_operator_credit_limit.php";

            saveNotice($this->con, $data['parent_id'], "Operator Credit Limit", $data['req_no'], $url, $data['amount_value'], $notificationmsg, $data['created_by'], $data['created_by'], $this->created_at);

            $activityStatus = "Final Approved";
        } else {
            $this->commonFunction->approvalNotification($data['parent_id'], $currentStage, $nextStatus, $data['created_by'], $data['org_id'], $data['project_id'], $data['sub_project_id'], $data['amount_value'], $groupId);

            $activityStatus = "Approved";
        }

        $this->commonFunction->storeActivity($data['parent_id'], $data['ip_address'], $activityStatus, "View View Operator Credit Limit Details", $data['created_by']);

        return true;
    }

    // REJECT / RELEASE / RECHECK / HOLD ACTIONS
    private function processOtherActions($post, $action)
    {
        // Input Variables Sanitisation
        $data               = $this->getPostData($post);
        $data['ip_address'] = $this->commonFunction->getUserIpAddr();

        // Get Action Status
        $status = $this->getStatusForActionValue($action);

        if ($status == 0) {
            throw new Exception("Invalid approval action");
        }

        // Fetch OCL Group ID
        $where = "{$this->refidcol} = '{$data['parent_id']}' ORDER BY `id` DESC LIMIT 1";
        $groupId = getDbResult($this->con, $this->group_id_name, $this->details_table, $where);

        // Fetch Department ID
        $deptId  = $data['dept_id'];
        $req_amt = $data['amount_value'];

        // Fetch Approval Matrix
        $matrixResult = mysqli_query($this->con, "SELECT `id` FROM `module_approval_matrix` WHERE `menu_id` = '{$data['menuid']}'");

        if (!$matrixResult || !($matrix = mysqli_fetch_object($matrixResult))) {
            throw new Exception("Approval matrix not found");
        }

        $parentApprovalId = $matrix->id;
        $cashStatus = Checkcashstatus($this->con, $data['menuid']);

        // Get Next Approval Stage
        if ($cashStatus == '0') {
            $stageQuery = "SELECT `id`, `stage_no`, `stage` FROM `module_approval_matrix_details` WHERE `parent_id` = '$parentApprovalId' AND `stage_no` > '{$data['stage_no']}' ORDER BY `stage_no` ASC LIMIT 1";
        } else {
            $stageQuery = "SELECT `id`, `stage_no`, `stage` FROM `module_approval_matrix_details` WHERE '$req_amt' BETWEEN `min_amt` AND `max_amt` AND `parent_id` = '$parentApprovalId' AND `stage_no` > '{$data['stage_no']}' ORDER BY `stage_no` ASC LIMIT 1";
        }

        $stageResult  = mysqli_query($this->con, $stageQuery);
        $stageDetails = $stageResult ? mysqli_fetch_object($stageResult) : null;
        $stageName    = $stageDetails->stage ?? '';

        // Get Parallel Approval Configuration
        $parallelResult = mysqli_query($this->con, "SELECT `id`, `is_parallel` FROM `module_approval_matrix_details` WHERE `parent_id` = '$parentApprovalId' AND `stage_no` > '{$data['stage_no']}' ORDER BY `stage_no` ASC LIMIT 1");

        $parallelDetails = $parallelResult ? mysqli_fetch_object($parallelResult) : null;
        $isParallel      = $parallelDetails->is_parallel ?? '0';

        // Hold Details
        $remark       = $action;
        $holdDays     = $this->commonFunction->escape($post['hold_days'] ?? '0');
        $holdEndDate  = date('Y-m-d', strtotime("+" . (int)$holdDays . " days"));
        $currentStage = $data['stage'];

        // Process Approval Action
        switch ($status) {
            case 6: // Reject
                $this->updateApprovalDetails($data, $status, $currentStage, $status, $remark, $currentStage, $groupId);
                $activityStatus = "Rejected";
                break;

            case 2: // Release
                $this->releaseDetails($data, $status, $currentStage, $isParallel, $groupId);
                $activityStatus = "Released";
                break;

            case 3: // Recheck
                $currentStage = 0;
                $this->updateApprovalDetails($data, $status, $currentStage, $status, $remark, $currentStage, $groupId);
                $activityStatus = "Rechecked";
                break;

            case 4: // Hold
                $this->holdDetails($data, $status, $currentStage, $remark, $holdDays, $holdEndDate, $groupId);
                $activityStatus = "Hold";
                break;

            default:
                throw new Exception("Unsupported approval action");
        }

        // Store Activity
        $this->commonFunction->storeActivity($data['parent_id'], $data['ip_address'], $activityStatus, "View Operator Credit Limit Details", $data['created_by']);

        $this->commonFunction->approvalNotification($data['parent_id'], $data['stage'], $status, $data['created_by'], $data['org_id'], $data['project_id'], $data['sub_project_id'], $data['amount'], $groupId);

        return true;
    }

    // Common approval main table and history table update
    private function updateApprovalDetails($data, $status, $updateStage, $historyStatus, $remark, $historyStage, $groupId)
    {
        $query = "UPDATE `{$this->mainTable}` SET `{$this->main_status}` = '$status', `{$this->main_stage}` = '$updateStage' WHERE id = '" . $data['parent_id'] . "'";

        if (!mysqli_query($this->con, $query)) {
            throw new Exception("Main table update failed: " . mysqli_error($this->con));
        }

        $affectedRows = mysqli_affected_rows($this->con);

        if ($affectedRows == 0) {
            $query = "SELECT `{$this->approve}` as hstatus, `{$this->stage_no_name}` as hstage, `{$this->group_id_name}` as hgroup_id , `{$this->approvercol}` as happrove_by FROM `{$this->details_table}` WHERE `{$this->refidcol}` = '" . $data['parent_id'] . "' ORDER BY `id` DESC LIMIT 1";
            $result = mysqli_query($this->con, $query);

            if (!$result) {
                throw new Exception("Approval history check failed: " . mysqli_error($this->con));
            }

            $lastHistory = mysqli_fetch_assoc($result);

            if ($lastHistory && $lastHistory['hstatus'] == $historyStatus && $lastHistory['hstage'] == $historyStage && $lastHistory['hgroup_id'] == $groupId && $lastHistory['happrove_by'] == $this->session_id) {
                throw new Exception("This Operator Credit Limit approval has already been processed.");
            }
        }

        $this->commonFunction->insertOCLHistory($data['parent_id'], $data['message'], $remark, $historyStatus, $historyStage, $groupId, $this->session_id);

        return true;
    }

    // HOLD
    private function holdDetails($data, $status, $stage, $remark, $holdDays, $holdEndDate, $groupId)
    {
        $query = "UPDATE `{$this->mainTable}` SET `{$this->main_status}` = '$status' WHERE id = '" . $data['parent_id'] . "'";

        if (!mysqli_query($this->con, $query)) {
            throw new Exception("Hold main table update failed: " . mysqli_error($this->con));
        }

        if (mysqli_affected_rows($this->con) == 0) {
            $query = "SELECT `{$this->approve}` as hstatus, `{$this->stage_no_name}` as hstage, `{$this->group_id_name}` as hgroup_id FROM `{$this->details_table}` WHERE `{$this->refidcol}` = '" . $data['parent_id'] . "' ORDER BY `id` DESC LIMIT 1";
            $result = mysqli_query($this->con, $query);

            if (!$result) {
                throw new Exception("Hold history check failed: " . mysqli_error($this->con));
            }

            $lastHistory = mysqli_fetch_assoc($result);

            if ($lastHistory && $lastHistory['hstatus'] == $status && $lastHistory['hstage'] == $stage && $lastHistory['hgroup_id'] == $groupId && $lastHistory['happrove_by'] == $this->session_id) {
                throw new Exception("This Operator Credit Limit record is already on hold.");
            }
        }

        $this->commonFunction->insertOCLHistory($data['parent_id'], $data['message'], $remark, $status, $stage, $groupId, $this->session_id, $holdDays, $holdEndDate);

        return true;
    }

    // RELEASE
    private function releaseDetails($data, $status, $stage, $isParallel, $groupId)
    {
        if ($stage == 0) {
            $query = "UPDATE `{$this->mainTable}` SET `{$this->main_status}` = '0', `{$this->main_stage}` = '" . $data['stage'] . "' WHERE id = '" . $data['parent_id'] . "'";
        } else {
            $query = "UPDATE `{$this->mainTable}` SET `{$this->main_status}` = '2' WHERE id = '" . $data['parent_id'] . "'";
        }

        if (!mysqli_query($this->con, $query)) {
            throw new Exception("Release main table update failed: " . mysqli_error($this->con));
        }

        if (mysqli_affected_rows($this->con) == 0) {
            $query = "SELECT `{$this->approve}` as hstatus, `{$this->stage_no_name}` as hstage, `{$this->group_id_name}` as hgroup_id FROM `{$this->details_table}` WHERE `{$this->refidcol}` = '" . $data['parent_id'] . "' ORDER BY `id` DESC LIMIT 1";
            $result = mysqli_query($this->con, $query);

            if (!$result) {
                throw new Exception("Release history check failed: " . mysqli_error($this->con));
            }

            $lastHistory = mysqli_fetch_assoc($result);

            if ($lastHistory && $lastHistory['hstatus'] == '95' && $lastHistory['hstage'] == $stage && $lastHistory['hgroup_id'] == $groupId) {
                throw new Exception("This Operator Credit Limit record has already been released.");
            }
        }

        $this->commonFunction->insertOCLHistory($data['parent_id'], $data['message'], "Release", $status, $stage, $groupId, $this->session_id);

        $query = "UPDATE `{$this->details_table}` SET `{$this->approve}` = '96' WHERE `{$this->refidcol}` = '" . $data['parent_id'] . "' AND `{$this->approve}` = '4'";

        if (!mysqli_query($this->con, $query)) {
            throw new Exception("Release history update failed: " . mysqli_error($this->con));
        }

        return true;
    }

    // Get status according to action
    private function getStatusForActionValue($action)
    {
        $statuses = ['Reject' => 6, 'Release' => 2, 'Recheck' => 3, 'Hold' => 4];
        return $statuses[$action] ?? 0;
    }

    private function getPostData($post)
    {
        $formData = json_decode($post['form_data'] ?? '{}', true);
        $formData = is_array($formData) ? $formData : [];

        $formData['message']    = $this->commonFunction->escape($post['message'] ?? '');
        $formData['dept_id']    = getdeptid($this->con, $formData['created_by']);
        $formData['ip_address'] = $this->commonFunction->getUserIpAddr();

        return $formData;
    }

    // Get logged-in employee name
    private function getEmployeeName()
    {
        $result = mysqli_query($this->con, "SELECT fullname FROM mstr_emp WHERE id = '" . $this->session_id . "'");
        if (!$result || !($employee = mysqli_fetch_object($result))) {
            throw new Exception("Unable to fetch employee details");
        }
        return $employee->fullname;
    }
}
