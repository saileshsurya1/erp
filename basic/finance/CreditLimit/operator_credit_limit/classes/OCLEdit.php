<?php
require_once('OCLException.php');
require_once('OCLInterface.php');
require_once('CommonFunction.php');

class OCLEdit implements OCLInterface
{
    private $con;
    private $user_id;
    private $upload_dir;
    private $errors = [];
    private $ocl_attachment = '';
    private $commonFunction;

    public function __construct($con, $user_id)
    {
        $this->con = $con;
        $this->user_id = $user_id;
        $this->upload_dir = dirname(__DIR__) . '/uploads/';
        $this->commonFunction = new CommonFunction($con);

        if (!is_dir($this->upload_dir) && !mkdir($this->upload_dir, 0775, true)) {
            throw new Exception('Unable to create upload directory.');
        }
    }

    // Fetch existing OCL details and verify ownership and approval status
    private function getExistingOCL($id)
    {
        $sql = "SELECT id, attmt, created_by, apv_status FROM fin_optr_credit_limit WHERE id = ? AND created_by = ? AND apv_status = '0'";
        $stmt = mysqli_prepare($this->con, $sql);

        if (!$stmt) {
            throw new OCLException('Unable to verify Operator Credit Limit details.', 'OCL Fetch Prepare Error: ' . mysqli_error($this->con));
        }

        mysqli_stmt_bind_param($stmt, 'ii', $id, $this->user_id);

        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new OCLException('Unable to verify Operator Credit Limit details.', 'OCL Fetch Execute Error: ' . $error);
        }

        $result = mysqli_stmt_get_result($stmt);
        $record = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (!$record) {
            throw new OCLException('You are not authorized to edit this record or it is no longer pending.', 'OCL record not found, unauthorized or not pending. OCL ID: ' . $id);
        }

        return $record;
    }

    // Verify selected operator and its organisation/project/subproject
    private function validateOperatorDetails()
    {
        $operator_id = $this->commonFunction->post('operator_id');
        $sql = "SELECT id, operatorname, orgid, prjid, subprjid FROM prj_optr_master WHERE id = ? AND status = '1' AND approvalstatus = '1'";
        $stmt = mysqli_prepare($this->con, $sql);

        if (!$stmt) {
            throw new OCLException('Unable to verify Operator details.', 'Operator Verify Prepare Error: ' . mysqli_error($this->con));
        }

        mysqli_stmt_bind_param($stmt, 'i', $operator_id);

        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new OCLException('Unable to verify Operator details.', 'Operator Verify Execute Error: ' . $error);
        }

        $result = mysqli_stmt_get_result($stmt);
        $operator = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (!$operator) {
            throw new OCLException('Selected Operator is invalid or inactive.', 'Operator not found. Operator ID: ' . $operator_id);
        }

        if ((int)$operator['orgid'] !== (int)$this->commonFunction->post('org_id') || (int)$operator['prjid'] !== (int)$this->commonFunction->post('prj_id') || (int)$operator['subprjid'] !== (int)$this->commonFunction->post('subprj_id')) {
            throw new OCLException('Invalid Operator Organisation, Project or Sub Project details.', 'Operator mapping mismatch. Operator ID: ' . $operator_id);
        }

        return $operator;
    }

    // Update Operator Credit Limit details || Main Table
    private function updateOCL($id, $operator, $attachment)
    {
        $operator_name = $operator['operatorname'];
        $operator_id   = (int)$operator['id'];
        $org_id        = (int)$operator['orgid'];
        $prj_id        = (int)$operator['prjid'];
        $subprj_id     = (int)$operator['subprjid'];
        $from_date     = $this->commonFunction->post('from_date');
        $to_date       = $this->commonFunction->post('to_date');
        $amount        = (float)$this->commonFunction->post('amount');

        $sql = "UPDATE fin_optr_credit_limit SET optr_nm = ?, optr_id = ?, org_id = ?, prj_id = ?, subprj_id = ?, from_date = ?, to_date = ?, amount = ?, attmt = ? WHERE id = ? AND created_by = ? AND apv_status = '0'";

        $stmt = mysqli_prepare($this->con, $sql);

        if (!$stmt) {
            throw new OCLException('Unable to prepare Operator Credit Limit update.', 'OCL Update Prepare Error: ' . mysqli_error($this->con));
        }

        mysqli_stmt_bind_param($stmt, 'siiiissdsii', $operator_name, $operator_id, $org_id, $prj_id, $subprj_id, $from_date, $to_date, $amount, $attachment, $id, $this->user_id);

        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new OCLException('Unable to update Operator Credit Limit details.', 'OCL Update Execute Error: ' . $error);
        }

        if (mysqli_stmt_affected_rows($stmt) === 0) {
            // Zero affected rows can also mean that submitted values are unchanged.
            // Verify that the record still exists and is editable.
            mysqli_stmt_close($stmt);
            $this->getExistingOCL($id);
            return;
        }

        mysqli_stmt_close($stmt);
    }

    // Main edit function
    public function execute($id = null)
    {
        $currentStep = 'OCL validation';
        $this->errors = [];
        $this->ocl_attachment = '';

        if ($id === null || !filter_var($id, FILTER_VALIDATE_INT) || (int)$id <= 0) {
            return [
                'status'  => false,
                'message' => 'Invalid Operator Credit Limit record.'
            ];
        }

        $id = (int)$id;

        $validation = $this->commonFunction->validateOCL();

        if (!$validation['status']) {
            $this->errors = $validation['errors'];
            return false;
        }

        $transactionStarted = false;
        $old_attachment = '';
        $new_attachment = '';

        try {
            $currentStep = 'Verifying existing Operator Credit Limit details';
            $existing = $this->getExistingOCL($id);
            $old_attachment = $existing['attmt'];

            $currentStep = 'Verifying Operator details';
            $operator = $this->validateOperatorDetails();

            // Upload a new attachment only when a file is selected
            $currentStep = 'Uploading OCL attachment';

            if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE) {
                $this->ocl_attachment = $this->commonFunction->uploadFile($_FILES['attachment'], $this->upload_dir);
                $new_attachment = $this->ocl_attachment;
            }

            $attachment = ($new_attachment !== '') ? $new_attachment : $old_attachment;

            $currentStep = 'Starting OCL transaction';

            if (!mysqli_begin_transaction($this->con)) {
                throw new OCLException('Unable to start update. Please try again.', 'OCL Transaction Start Error: ' . mysqli_error($this->con));
            }

            $transactionStarted = true;

            $currentStep = 'Updating Operator Credit Limit details';
            $this->updateOCL($id, $operator, $attachment);

            $currentStep = 'Inserting OCL history';
            $ip_address = $this->commonFunction->insertOCLHistory($id, $this->commonFunction->post('remark'), 'Request Updated', 0, 0, 1, $this->user_id);

            $currentStep = 'Storing OCL activity';
            $this->commonFunction->storeActivity($id, $ip_address, 'Updated', 'Edit Operator Credit Limit', $this->user_id);

            $currentStep = 'Sending approval notification';
            $this->commonFunction->approvalNotification($id, '0', '0', $this->user_id, $operator['orgid'], $operator['prjid'], $operator['subprjid'], $this->commonFunction->post('amount'), '1');

            $currentStep = 'Committing OCL transaction';

            if (!mysqli_commit($this->con)) {
                throw new OCLException('Unable to complete update. Please try again.', 'OCL Transaction Commit Error: ' . mysqli_error($this->con));
            }

            $transactionStarted = false;

            // Delete the old attachment only after successful commit
            if ($new_attachment !== '' && $old_attachment !== '' && $old_attachment !== $new_attachment && file_exists($this->upload_dir . $old_attachment)) {
                unlink($this->upload_dir . $old_attachment);
            }

            return [
                'status'  => true,
                'message' => 'Operator Credit Limit has been updated successfully.',
                'ocl_id'  => $id
            ];
        } catch (Throwable $e) {
            if ($transactionStarted) {
                mysqli_rollback($this->con);
            }

            // Remove only the newly uploaded attachment after failure
            if ($new_attachment !== '' && file_exists($this->upload_dir . $new_attachment)) {
                unlink($this->upload_dir . $new_attachment);
            }

            $developerMessage = "OCL Edit Error [{$currentStep}]: " . $e->getMessage();
            error_log($developerMessage);

            $userMessage = ($e instanceof OCLException)
                ? $e->getUserMessage()
                : "Unable to complete Operator Credit Limit update during: {$currentStep}. Please contact the administrator.";

            return [
                'status'            => false,
                'message'           => $userMessage,
                'developer_message' => $developerMessage,
                'error_step'        => $currentStep
            ];
        }
    }
}
