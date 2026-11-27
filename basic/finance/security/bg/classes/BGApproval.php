
<?php
class BGApproval
{
    private $con;
    private $session_id;
    private $created_at;
    private $bgFunction;

    private $mainTable       = "fin_bgdtls";
    private $details_table   = "fin_bg_enquiry_msgs";

    private $refidcol        = "bg_id";
    private $req_amt         = "bg_amnt";
    private $approvercol     = "created_by";
    private $stage_no_name   = "stage_no";
    private $approve         = "status";
    private $group_id_name   = "group_id";

    public function __construct($con, $session_id, $bgFunction)
    {
        $this->con        = $con;
        $this->session_id = $session_id;
        $this->created_at = date('Y-m-d H:i:s');
        $this->bgFunction = $bgFunction;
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
            return ['status' => 1, 'message' => 'success'];
        } catch (Exception $e) {
            mysqli_rollback($this->con);
            return ['status' => 0, 'message' => $e->getMessage()];
        }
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

    // APPROVE ACTION
    private function approveRequest($post)
    {
        // Input Variables Sanitisation
        $data = $this->getPostData($post);

        // Fetch Group ID
        $where   = "{$this->refidcol} = '{$data['parent_id']}' ORDER BY `id` DESC LIMIT 1";
        $groupid = getDbResult($this->con, $this->group_id_name, $this->details_table, $where);

        // Fetch Dept ID
        $deptId  = getdeptid($this->con, $data['created_by']);

        $resultData = getapprovaldetails($this->con, $data['menu_id'], $data['stage'], $this->req_amt, $data['parent_id'], $data['status'], $this->details_table, $this->refidcol, $this->approvercol, 'bg_status', $data['project_id'], $data['sub_project_id'], $deptId, $data['created_by'], $data['org_id'], $this->stage_no_name, $this->group_id_name, $groupid);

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

        // Fetch BG Details
        $bgQuery = mysqli_query($this->con, "SELECT `bg_amnt`, `bg_bnknm`, `bgdoc_no`, `created_by` FROM `{$this->mainTable}` WHERE `id` = '{$data['parent_id']}'");

        if (!$bgQuery || !($bgDetails = mysqli_fetch_object($bgQuery))) {
            throw new Exception("BG details not found");
        }

        if ($nextStatus == '1') {
            $notificationmsg = $bgDetails->bg_bnknm . " BG Number: " . $bgDetails->bgdoc_no . " of Amount Rs. " . $bgDetails->bg_amnt . " has been finally approved by " . $employeeName . ".";
            $url            = "finance/security/bg/my_bg.php";
            $empId          = $data['created_by'];
            $activityStatus = "Final Approved";
        } else {
            $url             = "finance/security/bg/pending_bg.php";
            $notificationmsg = $bgDetails->bg_bnknm . " BG Number: " . $bgDetails->bgdoc_no . " of Amount Rs. " . $bgDetails->bg_amnt . " has been approved by " . $employeeName . " and is now pending for your approval.";

            $empId = getapprover($this->con, $data['menu_id'], $currentStage, $nextStatus, $data['project_id'], $data['sub_project_id'], $deptId, $data['amount'], $data['created_by'], $this->details_table, $this->refidcol, $data['parent_id'], 'bg_status', $this->stage_no_name, $this->approvercol, $data['org_id'], $this->group_id_name, $groupId);

            $activityStatus = "Approved";
        }

        $this->bgFunction->storeActivity($data['parent_id'], $data['ip_address'], $activityStatus, "BG Approval", $data['created_by']);

        saveNotice($this->con, $data['parent_id'], "BG", '', $url, $bgDetails->bg_amnt, $notificationmsg, $empId, $data['created_by'], $this->created_at);

        return true;
    }

    // REJECT / RELEASE / RECHECK / HOLD ACTIONS
    private function processOtherActions($post, $action)
    {
        // Input Variables Sanitisation
        $data               = $this->getPostData($post);
        $data['ip_address'] = $this->bgFunction->getUserIpAddr();

        // Get Action Status
        $status = $this->getStatusForActionValue($action);

        if ($status == 0) {
            throw new Exception("Invalid approval action");
        }

        // Fetch BG Group ID
        $where = "{$this->refidcol} = '{$data['parent_id']}' ORDER BY `id` DESC LIMIT 1";
        $groupId = getDbResult($this->con, $this->group_id_name, $this->details_table, $where);

        // Fetch Department ID
        $deptId = getdeptid($this->con, $data['created_by']);

        // Fetch BG Amount
        $bgQuery = mysqli_query($this->con, "SELECT `bg_amnt`, `bg_bnknm`, `bgdoc_no` FROM `{$this->mainTable}` WHERE `id` = '{$data['parent_id']}'");

        if (!$bgQuery || !($bgDetails = mysqli_fetch_object($bgQuery))) {
            throw new Exception("BG details not found");
        }

        $req_amt = $this->bgFunction->escape($bgDetails->bg_amnt);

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

        $stageResult = mysqli_query($this->con, $stageQuery);
        $stageDetails = $stageResult ? mysqli_fetch_object($stageResult) : null;
        $stageName = $stageDetails->stage ?? '';

        // Get Parallel Approval Configuration
        $parallelResult = mysqli_query($this->con, "SELECT `id`, `is_parallel` FROM `module_approval_matrix_details` WHERE `parent_id` = '$parentApprovalId' AND `stage_no` > '{$data['stage_no']}' ORDER BY `stage_no` ASC LIMIT 1");

        $parallelDetails = $parallelResult ? mysqli_fetch_object($parallelResult) : null;
        $isParallel = $parallelDetails->is_parallel ?? '0';

        // Hold Details
        $remark       = $action;
        $holdDays     = $this->bgFunction->escape($post['hold_days'] ?? '0');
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
        $this->bgFunction->storeActivity($data['parent_id'], $data['ip_address'], $activityStatus, "BG Approval", $data['created_by']);

        // Fetch BG Details After Update
        $bgQuery = mysqli_query($this->con, "SELECT `bg_amnt`, `bg_bnknm`, `bgdoc_no` FROM `{$this->mainTable}` WHERE `id` = '{$data['parent_id']}'");

        if (!$bgQuery || !($bgDetails = mysqli_fetch_object($bgQuery))) {
            throw new Exception("BG details not found");
        }

        $employeeName = $this->getEmployeeName();

        // Get Next Approver
        $approverId = getapprover($this->con, $data['menuid'], $data['stage_no'], $status, $data['project_id'], $data['sub_project_id'], $deptId, $req_amt, $data['created_by'], $this->details_table, $this->refidcol, $data['parent_id'], 'bg_status', $this->stage_no_name, $this->approvercol, $data['org_id'], $this->group_id_name, $groupId);

        // Notification Details
        $notificationmsg = $bgDetails->bg_bnknm . " BG Number: " . $bgDetails->bgdoc_no . " of Amount Rs. " . $bgDetails->bg_amnt . " " . $action . " By Approver: " . $employeeName . " In " . $stageName . " Stage.";

        $url = "finance/security/bg/pending_bg.php";

        // Save Notification
        if (!empty($approverId)) {
            saveNotice($this->con, $data['parent_id'], "BG", '', $url, $bgDetails->bg_amnt, $notificationmsg, $approverId, $data['created_by'], $this->created_at);
        }

        return true;
    }

    // Common approval main table and history table update
    private function updateApprovalDetails($data, $status, $updateStage, $historyStatus, $remark, $historyStage, $groupId)
    {
        $query = "UPDATE `{$this->mainTable}` SET `status` = '$status', `stage_no` = '$updateStage' WHERE id = '" . $data['parent_id'] . "'";

        if (!mysqli_query($this->con, $query)) {
            throw new Exception("Main table update failed: " . mysqli_error($this->con));
        }

        $affectedRows = mysqli_affected_rows($this->con);

        if ($affectedRows == 0) {
            $query = "SELECT `bg_status`, `stage_no`, `group_id` FROM `{$this->details_table}` WHERE `bg_id` = '" . $data['parent_id'] . "' ORDER BY `id` DESC LIMIT 1";
            $result = mysqli_query($this->con, $query);

            if (!$result) {
                throw new Exception("Approval history check failed: " . mysqli_error($this->con));
            }

            $lastHistory = mysqli_fetch_assoc($result);

            if ($lastHistory && $lastHistory['bg_status'] == $historyStatus && $lastHistory['stage_no'] == $historyStage && $lastHistory['group_id'] == $groupId) {
                throw new Exception("This BG approval has already been processed.");
            }
        }

        $query = "INSERT INTO `{$this->details_table}` (`bg_id`, `message`, `hold_days`, `created_on`, `created_by`, `remarks`, `stage_no`, `hold_end_date`, `bg_status`, `ip_address`, `group_id`) VALUES ('" . $data['parent_id'] . "', '" . $data['message'] . "', '0', '$this->created_at', '" . $this->session_id . "', '$remark', '$historyStage', '0000-00-00', '$historyStatus', '" . $data['ip_address'] . "', '$groupId')";

        if (!mysqli_query($this->con, $query)) {
            throw new Exception("Approval history insert failed: " . mysqli_error($this->con));
        }

        return true;
    }

    // HOLD
    private function holdDetails($data, $status, $stage, $remark, $holdDays, $holdEndDate, $groupId)
    {
        $query = "UPDATE `{$this->mainTable}` SET `status` = '$status' WHERE id = '" . $data['parent_id'] . "'";

        if (!mysqli_query($this->con, $query)) {
            throw new Exception("Hold main table update failed: " . mysqli_error($this->con));
        }

        if (mysqli_affected_rows($this->con) == 0) {
            $query = "SELECT `bg_status`, `stage_no`, `group_id` FROM `{$this->details_table}` WHERE `bg_id` = '" . $data['parent_id'] . "' ORDER BY `id` DESC LIMIT 1";
            $result = mysqli_query($this->con, $query);

            if (!$result) {
                throw new Exception("Hold history check failed: " . mysqli_error($this->con));
            }

            $lastHistory = mysqli_fetch_assoc($result);

            if ($lastHistory && $lastHistory['bg_status'] == $status && $lastHistory['stage_no'] == $stage && $lastHistory['group_id'] == $groupId) {
                throw new Exception("This BG record is already on hold.");
            }
        }

        $query = "INSERT INTO `{$this->details_table}` (`bg_id`, `message`, `hold_days`, `created_on`, `created_by`, `remarks`, `stage_no`, `hold_end_date`, `bg_status`, `ip_address`, `group_id`) VALUES ('" . $data['parent_id'] . "', '" . $data['message'] . "', '$holdDays', '$this->created_at', '" . $this->session_id . "', '$remark', '$stage', '$holdEndDate', '$status', '" . $data['ip_address'] . "', '$groupId')";

        if (!mysqli_query($this->con, $query)) {
            throw new Exception("Hold history insert failed: " . mysqli_error($this->con));
        }

        return true;
    }

    // RELEASE
    private function releaseDetails($data, $status, $stage, $isParallel, $groupId)
    {
        if ($stage == 0) {
            $query = "UPDATE `{$this->mainTable}` SET `status` = '0', `stage_no` = '" . $data['stage'] . "' WHERE id = '" . $data['parent_id'] . "'";
        } else {
            $query = "UPDATE `{$this->mainTable}` SET `status` = '2' WHERE id = '" . $data['parent_id'] . "'";
        }

        if (!mysqli_query($this->con, $query)) {
            throw new Exception("Release main table update failed: " . mysqli_error($this->con));
        }

        if (mysqli_affected_rows($this->con) == 0) {
            $query = "SELECT `bg_status`, `stage_no`, `group_id` FROM `{$this->details_table}` WHERE `bg_id` = '" . $data['parent_id'] . "' ORDER BY `id` DESC LIMIT 1";
            $result = mysqli_query($this->con, $query);

            if (!$result) {
                throw new Exception("Release history check failed: " . mysqli_error($this->con));
            }

            $lastHistory = mysqli_fetch_assoc($result);

            if ($lastHistory && $lastHistory['bg_status'] == '95' && $lastHistory['stage_no'] == $stage && $lastHistory['group_id'] == $groupId) {
                throw new Exception("This BG record has already been released.");
            }
        }

        $query = "INSERT INTO `{$this->details_table}` (`bg_id`, `message`, `hold_days`, `created_on`, `created_by`, `remarks`, `stage_no`, `hold_end_date`, `bg_status`, `ip_address`, `group_id`) VALUES ('" . $data['parent_id'] . "', '" . $data['message'] . "', '0', '$this->created_at', '" . $this->session_id . "', 'Release', '$stage', '0000-00-00', '95', '" . $data['ip_address'] . "', '$groupId')";

        if (!mysqli_query($this->con, $query)) {
            throw new Exception("Release history insert failed: " . mysqli_error($this->con));
        }

        $query = "UPDATE `{$this->details_table}` SET `bg_status` = '96' WHERE `bg_id` = '" . $data['parent_id'] . "' AND `bg_status` = '4'";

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

        $message        = $this->bgFunction->escape($post['message'] ?? '');
        $menu_id        = $this->bgFunction->escape($formData['menu_id'] ?? '');
        $status         = $this->bgFunction->escape($formData['status'] ?? '');
        $created_by     = $this->bgFunction->escape($formData['created_by'] ?? '');
        $parent_id      = $this->bgFunction->escape($formData['parent_id'] ?? '');
        $dept_id        = getdeptid($this->con, $created_by);
        $stage          = $this->bgFunction->escape($formData['stage'] ?? '');
        $project_id     = $this->bgFunction->escape($formData['prj_id'] ?? '');
        $sub_project_id = $this->bgFunction->escape($formData['subprj_id'] ?? '');
        $org_id         = $this->bgFunction->escape($formData['org_id'] ?? '');
        $amount         = $this->bgFunction->escape($formData['amount'] ?? '');
        $ip_address     = $this->bgFunction->getUserIpAddr();

        return compact('message', 'menu_id', 'status', 'created_by', 'parent_id', 'dept_id', 'stage', 'project_id', 'sub_project_id', 'org_id', 'amount', 'ip_address');
    }
}
