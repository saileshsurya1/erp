<?php
require_once('OCLException.php');
require_once('OCLInterface.php');
require_once('CommonFunction.php');

class OCLEntry implements OCLInterface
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

    // Insert Operator Credit Limit details || Main Table
    private function insertOCL($operator)
    {
        $operator_name = $operator['operatorname'];
        $operator_id   = (int)$operator['id'];
        $org_id        = (int)$operator['orgid'];
        $prj_id        = (int)$operator['prjid'];
        $subprj_id     = (int)$operator['subprjid'];
        $from_date     = $this->commonFunction->post('from_date');
        $to_date       = $this->commonFunction->post('to_date');
        $amount        = (float)$this->commonFunction->post('amount');
        $created_by    = (int)$this->user_id;
        $created_on    = date('Y-m-d H:i:s');

        $sql           = "INSERT INTO fin_optr_credit_limit (optr_nm, optr_id, org_id, prj_id, subprj_id, from_date, to_date, amount, attmt, apv_status, stage, created_by, created_on) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, '0', '0', ?, ?)";
        $stmt = mysqli_prepare($this->con, $sql);
        if (!$stmt) {
            throw new OCLException('Unable to prepare Operator Credit Limit details.', 'OCL Insert Prepare Error: ' . mysqli_error($this->con));
        }
        mysqli_stmt_bind_param($stmt, 'siiiissdsis', $operator_name, $operator_id, $org_id, $prj_id, $subprj_id, $from_date, $to_date, $amount, $this->ocl_attachment, $created_by, $created_on);

        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new OCLException('Unable to save Operator Credit Limit details.', 'OCL Insert Execute Error: ' . $error);
        }

        $ocl_id = mysqli_insert_id($this->con);
        mysqli_stmt_close($stmt);

        $req_no        = 'OCL_' . $ocl_id;

        $update_sql  = "UPDATE fin_optr_credit_limit SET req_no = ? WHERE id = ?";
        $update_stmt = mysqli_prepare($this->con, $update_sql);
        mysqli_stmt_bind_param($update_stmt, 'si', $req_no, $ocl_id);

        if (!mysqli_stmt_execute($update_stmt)) {
            $error = mysqli_stmt_error($update_stmt);
            mysqli_stmt_close($update_stmt);
            throw new OCLException('Unable to save Operator Credit Limit details.', 'OCL Insert Execute Error: ' . $error);
        }
        mysqli_stmt_close($update_stmt);
        return $ocl_id;
    }

    // Main save function
    public function execute($id = null)
    {
        $currentStep = 'OCL validation';
        $this->errors = [];
        $this->ocl_attachment = '';

        if ($id !== null) {
            return [
                'status'  => false,
                'message' => 'Invalid operation. Edit functionality is not available.'
            ];
        }

        $validation = $this->commonFunction->validateOCL();

        if (!$validation['status']) {
            $this->errors = $validation['errors'];
            return false;
        }

        $transactionStarted = false;

        try {
            $currentStep = 'Verifying Operator details';
            $operator    = $this->validateOperatorDetails();

            $currentStep          = 'Uploading OCL attachment';
            $this->ocl_attachment = $this->commonFunction->uploadFile($_FILES['attachment'] ?? null, $this->upload_dir);

            $currentStep = 'Starting OCL transaction';

            if (!mysqli_begin_transaction($this->con)) {
                throw new OCLException('Unable to start submission. Please try again.', 'OCL Transaction Start Error: ' . mysqli_error($this->con));
            }

            $transactionStarted = true;

            $currentStep = 'Inserting Operator Credit Limit details';
            $ocl_id = $this->insertOCL($operator);

            $currentStep = 'Inserting OCL history';
            $ip_address = $this->commonFunction->insertOCLHistory($ocl_id, $this->commonFunction->post('remark'), 'Request Raised', 0, 0, 1, $this->user_id);

            $currentStep = 'Storing OCL activity';
            $this->commonFunction->storeActivity($ocl_id, $ip_address, 'Raised', 'Add Operator Credit Limit', $this->user_id);

            $currentStep = 'Sending approval notification';
            $this->commonFunction->approvalNotification($ocl_id, '0', '0', $this->user_id, $operator['orgid'], $operator['prjid'], $operator['subprjid'], $this->commonFunction->post('amount'), '1');

            $currentStep = 'Committing OCL transaction';
            if (!mysqli_commit($this->con)) {
                throw new OCLException('Unable to complete submission. Please try again.', 'OCL Transaction Commit Error: ' . mysqli_error($this->con));
            }

            // Clear the pending records stored in the session cache.
            $this->commonFunction->clearPendingOCLCache();

            $transactionStarted = false;

            return [
                'status'  => true,
                'message' => 'Operator Credit Limit has been submitted successfully.',
                'ocl_id'  => $ocl_id
            ];
        } catch (Throwable $e) {
            if ($transactionStarted) {
                mysqli_rollback($this->con);
            }

            if ($this->ocl_attachment !== '' && file_exists($this->upload_dir . $this->ocl_attachment)) {
                unlink($this->upload_dir . $this->ocl_attachment);
            }

            $developerMessage = "OCL Execute Error [{$currentStep}]: " . $e->getMessage();
            error_log($developerMessage);

            $userMessage = ($e instanceof OCLException)
                ? $e->getUserMessage()
                : "Unable to complete Operator Credit Limit submission during: {$currentStep}. Please contact the administrator.";

            return [
                'status'            => false,
                'message'           => $userMessage,
                'developer_message' => $developerMessage,
                'error_step'        => $currentStep
            ];
        }
    }
}
