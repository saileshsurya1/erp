<?php
require_once('BGException.php');

class BGEntry
{
    protected $con;
    protected $user_id;
    protected $upload_dir;
    protected $errors = [];
    protected $bgFunction;
    protected $bg_attachment = '';

    public function __construct($con, $user_id, $bgFunction)
    {
        $this->con        = $con;
        $this->user_id    = $user_id;
        $this->upload_dir = dirname(__DIR__) . '/uploads/';
        $this->bgFunction = $bgFunction;

        if (!is_dir($this->upload_dir)) {
            mkdir($this->upload_dir, 0775, true);
        }
    }

    // Get form value safely
    protected function post($key)
    {
        return isset($_POST[$key]) ? trim($_POST[$key]) : '';
    }

    // Validate date
    protected function validateDate($date)
    {
        if ($date == '') return false;
        $timestamp = strtotime($date);
        return $timestamp !== false;
    }

    // Validate BG and Security Details
    public function validateBG()
    {
        $required_fields = [
            'orgnstion'     => 'Organisation',
            'bgpreprd_dt'   => 'BG Prepared Date',
            'bgdoc_no'      => 'BG Number',
            'bgd_dt'        => 'BG Date',
            'bg_bnknm'      => 'Bank Name',
            'bg_amnt'       => 'BG Amount',
            'bgexpr_dt'     => 'BG Expiry Date',
            'dept_bg'       => 'Department',
            'isuedto'       => 'Issued To',
            'state_bg'      => 'State',
            'purpose_bg'    => 'Purpose',
            'in_favour_of'  => 'In Favour Of',
            'bgclaim_dt'    => 'BG Claim Date',
            'totl_amnt'     => 'Total Amount',
            'sanction_name' => 'Sanction Name'
        ];

        // Validate required BG fields
        foreach ($required_fields as $field => $label) {
            if ($this->post($field) === '') $this->errors[] = $label . ' is required.';
        }

        // Validate dates
        foreach (['bgpreprd_dt', 'bgd_dt', 'bgexpr_dt', 'bgclaim_dt'] as $field) {
            if ($this->post($field) !== '' && !$this->validateDate($this->post($field))) {
                $this->errors[] = 'Invalid date for ' . $field;
            }
        }

        // Validate BG Amount
        if ($this->post('bg_amnt') !== '' && (!is_numeric($this->post('bg_amnt')) || $this->post('bg_amnt') <= 0)) {
            $this->errors[] = 'BG Amount must be greater than zero.';
        }

        // Validate Total Amount
        if ($this->post('totl_amnt') !== '' && !is_numeric($this->post('totl_amnt'))) {
            $this->errors[] = 'Invalid Total Amount.';
        }

        // Validate BG attachment
        if (isset($_FILES['bg_attch']) && $_FILES['bg_attch']['error'] !== UPLOAD_ERR_NO_FILE && $_FILES['bg_attch']['error'] !== UPLOAD_ERR_OK) {
            $this->errors[] = 'BG attachment upload error.';
        }

        // Validate Security Details
        if (!isset($_POST['secrytpe']) || !is_array($_POST['secrytpe'])) {
            $this->errors[] = 'Please provide security details.';
        } else {
            foreach ($_POST['secrytpe'] as $i => $type) {
                if ($type == '') continue;

                if (!in_array($type, ['FD', 'Others'], true)) {
                    $this->errors[] = 'Invalid security type.';
                    continue;
                }

                $doc_no = $_POST['doc_no'][$i] ?? '';
                $amount = $_POST['fdamt_usdg'][$i] ?? '';

                if (trim($doc_no) === '') $this->errors[] = 'Security document number is required.';

                if ($amount === '' || !is_numeric($amount) || $amount <= 0) {
                    $this->errors[] = 'Invalid security used amount.';
                }

                if ($type == 'FD') {
                    $fd_amount = $_POST['amtfd_emd'][$i] ?? '';

                    if ($fd_amount === '' || !is_numeric($fd_amount) || $fd_amount <= 0) {
                        $this->errors[] = 'Invalid FD amount.';
                    }

                    foreach (['expirybd_date' => 'Expiry Date', 'bank_name' => 'Bank Name', 'bank_ifsc' => 'Bank IFSC', 'status' => 'Status', 'attach_file' => 'Attachment'] as $field => $label) {
                        if (trim($_POST[$field][$i] ?? '') === '') $this->errors[] = $label . ' is required for FD.';
                    }
                }

                if ($type == 'Others' && isset($_FILES['attach_file']['error'][$i]) && $_FILES['attach_file']['error'][$i] !== UPLOAD_ERR_NO_FILE && $_FILES['attach_file']['error'][$i] !== UPLOAD_ERR_OK) {
                    $this->errors[] = 'Other security attachment upload error.';
                }
            }
        }

        return empty($this->errors);
    }

    // Upload attachment
    public function uploadFile($file)
    {
        if (!isset($file) || $file['error'] == UPLOAD_ERR_NO_FILE) return '';

        if ($file['error'] !== UPLOAD_ERR_OK) throw new Exception('File upload failed.');

        $allowed_extensions = ['pdf', 'jpg', 'jpeg', 'png'];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed_extensions, true)) throw new Exception('Invalid attachment format.');
        if ($file['size'] > 3 * 1024 * 1024) throw new Exception('Attachment size cannot exceed 3 MB.');

        $filename = uniqid('BG_', true) . '.' . $extension;
        $destination = $this->upload_dir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) throw new Exception('Unable to upload attachment.');

        return $filename;
    }

    // Insert main BG details
    private function insertBG()
    {
        $data = [
            $this->post('orgnstion'),
            $this->post('prj'),
            $this->post('subprj'),
            date('Y-m-d', strtotime($this->post('bgpreprd_dt'))),
            $this->post('bgdoc_no'),
            date('Y-m-d', strtotime($this->post('bgd_dt'))),
            $this->post('bg_bnknm'),
            $this->post('bg_amnt'),
            date('Y-m-d', strtotime($this->post('bgexpr_dt'))),
            $this->post('dept_bg'),
            $this->post('isuedto'),
            $this->post('state_bg'),
            $this->post('purpose_bg'),
            $this->post('sanction_name'),
            $this->post('in_favour_of'),
            date('Y-m-d', strtotime($this->post('bgclaim_dt'))),
            $this->bg_attachment,
            $this->post('totl_amnt'),
            date('Y-m-d H:i:s'),
            $this->user_id
        ];

        $sql = "INSERT INTO fin_bgdtls (orgnstion, prj, subprj, bgpreprd_dt, bgdoc_no, bgd_dt, bg_bnknm, bg_amnt, bgexpr_dt, dept_bg, isuedto, state_bg, purpose_bg, sanction_name, in_favour_of, bgclaim_dt, bg_attch, totl_amnt, created_on, created_by, status, stage_no, bg_used_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '0', '0', '0')";

        $stmt = mysqli_prepare($this->con, $sql);
        if (!$stmt) {
            throw new BGException('Unable to prepare BG details for saving. Please try again.', 'BG Insert Prepare Error: ' . mysqli_error($this->con));
        }

        mysqli_stmt_bind_param($stmt, 'ssssssssssssssssssss', ...$data);

        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new BGException('Unable to save BG details. Please try again.', 'BG Insert Execute Error: ' . $error);
        }

        $bg_id = mysqli_insert_id($this->con);
        mysqli_stmt_close($stmt);

        return $bg_id;
    }

    // Insert security details
    private function insertSecurityDetails($bg_id)
    {
        foreach ($_POST['secrytpe'] as $i => $type) {
            if ($type == '') continue;

            $doc_no      = trim($_POST['doc_no'][$i]);
            $used_amount = (float)$_POST['fdamt_usdg'][$i];
            $created_on  = date('Y-m-d H:i:s');

            if ($type == 'FD') {
                $fd_amount = (float)$_POST['amtfd_emd'][$i];

                // Lock FD record while checking available balance || its used bcoz if any other changes the value on record fetching time
                $fd_sql = mysqli_query($this->con, "SELECT id, fd_no, fd_amt, created_by FROM fin_fddtls WHERE id = '$doc_no' FOR UPDATE");
                if (!$fd_sql) {
                    throw new BGException('Unable to fetch FD details.', 'FD Details Prepare Error: ' . mysqli_error($this->con));
                }

                $fd = mysqli_fetch_object($fd_sql);
                if (!$fd)  throw new BGException('Selected FD does not exist.', 'FD record not found. FD ID: ' . $doc_no);

                // Calculate current FD usage
                $usage_sql = mysqli_query($this->con, "SELECT SUM(fd_usedamt) AS fd_usedamt FROM fin_fd_useddetail WHERE fd_id = '$doc_no' AND status != '2'");
                if (!$usage_sql)  throw new BGException('Unable to calculate FD usage.', 'FD Usage Prepare Error: ' . mysqli_error($this->con));

                $usage = mysqli_fetch_object($usage_sql);

                $remaining = (float)$fd->fd_amt - (float)$usage->fd_usedamt;

                if ($used_amount > $remaining)
                    throw new BGException('Insufficient FD balance for FD Number: ' . $fd->fd_no, 'Insufficient FD Balance. FD Number: ' . $fd->fd_no . ', Available: ' . $remaining . ', Requested: ' . $used_amount);

                // Insert BG security details
                $security_sql  = mysqli_prepare($this->con, "INSERT INTO fin_bgapndtls (bg_id, secrytpe, document_number, fd_amount, avl_remaining_amt, amount_used, created_by, created_on, status) VALUES (?, 'FD', ?, ?, '0', ?, ?, ?, '1')");
                if (!$security_sql) {
                    throw new BGException('Unable to save BG FD security details.', 'BG FD Security Prepare Error: ' . mysqli_error($this->con));
                }

                mysqli_stmt_bind_param($security_sql, 'isddss', $bg_id, $doc_no, $fd_amount, $used_amount, $this->user_id, $created_on);
                if (!mysqli_stmt_execute($security_sql)) {
                    $error = mysqli_stmt_error($security_sql);
                    mysqli_stmt_close($security_sql);
                    throw new BGException('Unable to save BG FD security details.', 'BG FD Security Execute Error: ' . $error);
                }
                mysqli_stmt_close($security_sql);

                // Insert FD usage history
                $bg_number    = $this->post('bgdoc_no');
                $bg_amount    = $this->post('bg_amnt');
                $organisation = $this->post('orgnstion');
                $state        = $this->post('state_bg');
                $department   = $this->post('dept_bg');

                $fd_usage_sql = mysqli_prepare($this->con, "INSERT INTO fin_fd_useddetail (fd_id, type, securityid, secrettype, security_no, security_amount, organisation, state, department, fd_amount, fd_usedamt, remaing_fdamt, created_on, status) VALUES (?, 'FD', ?, 'BG', ?, ?, ?, ?, ?, ?, ?, '', ?, '1')");
                if (!$fd_usage_sql) {
                    throw new BGException('Unable to save FD usage history.', 'FD Usage Insert Prepare Error: ' . mysqli_error($this->con));
                }


                mysqli_stmt_bind_param($fd_usage_sql, 'iisdsssdds', $doc_no, $bg_id, $bg_number, $bg_amount, $organisation, $state, $department, $fd->fd_amt, $used_amount, $created_on);

                if (!mysqli_stmt_execute($fd_usage_sql)) {
                    $error = mysqli_stmt_error($fd_usage_sql);
                    mysqli_stmt_close($fd_usage_sql);
                    throw new BGException('Unable to save FD usage history.', 'FD Usage Insert Execute Error: ' . $error);
                }

                mysqli_stmt_close($fd_usage_sql);

                // Update FD used and remaining amount
                $total_used = (float)$usage->fd_usedamt;
                $remaining  = (float)$fd->fd_amt - $total_used;

                $update_fd = mysqli_prepare($this->con, "UPDATE fin_fddtls SET fdusd_amt = ?, remaingfd_amt = ? WHERE id = ?");
                if (!$update_fd) {
                    throw new BGException('Unable to update FD balance.', 'FD Balance Update Prepare Error: ' . mysqli_error($this->con));
                }
                mysqli_stmt_bind_param($update_fd, 'ddi', $total_used, $remaining, $doc_no);

                if (!mysqli_stmt_execute($update_fd)) {
                    $error = mysqli_stmt_error($update_fd);
                    mysqli_stmt_close($update_fd);
                    throw new BGException('Unable to update FD balance.', 'FD Balance Update Execute Error: ' . $error);
                }

                mysqli_stmt_close($update_fd);
            } elseif ($type == 'Others') {
                $other_attachment = '';

                if (isset($_FILES['attach_file']['name'][$i]) && $_FILES['attach_file']['name'][$i] != '') {
                    $other_file = [
                        'name' => $_FILES['attach_file']['name'][$i],
                        'type' => $_FILES['attach_file']['type'][$i],
                        'tmp_name' => $_FILES['attach_file']['tmp_name'][$i],
                        'error' => $_FILES['attach_file']['error'][$i],
                        'size' => $_FILES['attach_file']['size'][$i]
                    ];

                    $other_attachment = $this->uploadFile($other_file);
                }

                $other_sql = mysqli_prepare($this->con, "INSERT INTO fin_bgapndtls (bg_id, secrytpe, document_number, amount_used, created_by, created_on, status, attach_file) VALUES (?, 'Others', ?, ?, ?, ?, '1', ?)");
                if (!$other_sql) {
                    throw new BGException('Unable to prepare Other security details.', 'Other Security Insert Prepare Error: ' . mysqli_error($this->con));
                }
                mysqli_stmt_bind_param($other_sql, 'isdsss', $bg_id, $doc_no, $used_amount, $this->user_id, $created_on, $other_attachment);
                if (!mysqli_stmt_execute($other_sql)) {
                    $error = mysqli_stmt_error($other_sql);
                    mysqli_stmt_close($other_sql);
                    throw new BGException('Unable to save Other security details.', 'Other Security Insert Execute Error: ' . $error);
                }
                mysqli_stmt_close($other_sql);
            }
        }
    }

    // Insert BG enquiry history
    protected function insertBGHistory($bg_id, $action = 'raised')
    {
        $isUpdate      = ($action == 'update');
        $message       = $this->post('bg_bnknm') . ' BG Number:' . $this->post('bgdoc_no') . ($isUpdate ? ' updated successfully.' : ' added successfully.');
        $hold_days     = '0';
        $hold_end_date = '0000-00-00';
        $created_by    = $this->user_id;
        $created_on    = date('Y-m-d H:i:s');
        $remark        = $isUpdate ? 'Request Updated' : 'Request Raised';
        $stage_no      = '0';
        $bg_status     = '0';
        $ip_address    = $this->bgFunction->getUserIpAddr() ?? '';

        $query = "INSERT INTO fin_bg_enquiry_msgs (bg_id, message, hold_days, created_on, hold_end_date, created_by, remarks, stage_no, bg_status, ip_address, group_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";
        $stmt = mysqli_prepare($this->con, $query);

        if (!$stmt) {
            throw new BGException('Unable to save BG history.', 'BG History Prepare Error: ' . mysqli_error($this->con));
        }

        mysqli_stmt_bind_param($stmt, "isssssssss", $bg_id, $message, $hold_days, $created_on, $hold_end_date, $created_by, $remark, $stage_no, $bg_status, $ip_address);

        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new BGException('Unable to save BG history.', 'BG History Execute Error: ' . $error);
        }

        mysqli_stmt_close($stmt);

        return $ip_address;
    }

    // Start dynamic approval and notifications
    protected function approvalNotification($bg_id)
    {
        $url            = 'finance/security/bg/pending_bg.php';
        $menuid         = getMenuById($this->con, $url);
        $org_id         = $this->post('orgnstion');
        $prj_id         = $this->post('prj');
        $subprj_id      = $this->post('subprj');
        $request_amount = $this->post('bg_amnt');
        $dept_id        = getdeptid($this->con, $this->user_id);
        $req_no         = '';
        $approval_date  = date('Y-m-d H:i:s');

        $receiver = getapprover($this->con, $menuid, 0, 0, $prj_id, $subprj_id, $dept_id, $request_amount, $this->user_id, 'fin_bg_enquiry_msgs', 'bg_id', $bg_id, 'bg_status', 'stage_no', 'created_by', $org_id, 'group_id', '1');

        $notification = $this->post('bg_bnknm') . ' BG Number:' . $this->post('bgdoc_no') . ' of Amount RS ' . $request_amount . ' is Pending for approval';

        saveNotice($this->con, $bg_id, 'BG', $req_no, $url, $request_amount, $notification, $receiver, $this->user_id, $approval_date);
    }

    // Main save function
    public function save()
    {
        $currentStep = 'BG validation';
        $this->errors = [];

        if (!$this->validateBG()) {
            return [
                'status'  => false,
                'message' => implode("\n", $this->errors)
            ];
        }

        $bg_id = 0;
        $transactionStarted = false;
        $this->bg_attachment = '';

        try {
            $currentStep = 'Checking duplicate BG number';
            $bg_number = $this->post('bgdoc_no');
            $duplicate_sql = mysqli_prepare($this->con, "SELECT id FROM fin_bgdtls WHERE bgdoc_no = ?");

            if (!$duplicate_sql) {
                throw new BGException('Unable to verify BG number. Please try again.', 'Duplicate BG Check Prepare Error: ' . mysqli_error($this->con));
            }

            mysqli_stmt_bind_param($duplicate_sql, "s", $bg_number);

            if (!mysqli_stmt_execute($duplicate_sql)) {
                $error = mysqli_stmt_error($duplicate_sql);
                mysqli_stmt_close($duplicate_sql);
                throw new BGException('Unable to verify BG number. Please try again.', 'Duplicate BG Check Execute Error: ' . $error);
            }

            mysqli_stmt_store_result($duplicate_sql);
            $duplicate = mysqli_stmt_num_rows($duplicate_sql) > 0;
            mysqli_stmt_close($duplicate_sql);

            if ($duplicate) {
                throw new BGException('BG Number Already Exists.', 'Duplicate BG Number: ' . $bg_number);
            }

            $currentStep = 'Uploading BG attachment';
            $this->bg_attachment = $this->uploadFile($_FILES['bg_attch'] ?? null);

            $currentStep = 'Starting BG transaction';

            if (!mysqli_begin_transaction($this->con)) {
                throw new BGException('Unable to start BG submission. Please try again.', 'BG Transaction Start Error: ' . mysqli_error($this->con));
            }

            $transactionStarted = true;

            $currentStep = 'Inserting BG details';
            $bg_id = $this->insertBG();

            $currentStep = 'Inserting BG security details';
            $this->insertSecurityDetails($bg_id);

            $currentStep = 'Inserting BG history';
            $ip_address = $this->insertBGHistory($bg_id);

            $currentStep = 'Sending approval notification';
            $this->approvalNotification($bg_id);

            $currentStep = 'Storing BG activity';
            $this->bgFunction->storeActivity($bg_id, $ip_address, "Raised", "Add BG", $this->user_id);

            $currentStep = 'Committing BG transaction';

            if (!mysqli_commit($this->con)) {
                throw new BGException('Unable to complete BG submission. Please try again.', 'BG Transaction Commit Error: ' . mysqli_error($this->con));
            }

            $transactionStarted = false;

            return [
                'status'  => true,
                'message' => 'BG Data Has Been Added Successfully.',
                'bg_id'   => $bg_id
            ];
        } catch (Throwable $e) {
            if ($transactionStarted) {
                mysqli_rollback($this->con);
            }

            if ($this->bg_attachment != '' && file_exists($this->upload_dir . $this->bg_attachment)) {
                unlink($this->upload_dir . $this->bg_attachment);
            }

            $developerMessage = "BG Save Error [{$currentStep}]: " . $e->getMessage();

            error_log($developerMessage);

            $userMessage = ($e instanceof BGException)
                ? $e->getUserMessage()
                : "Unable to complete BG submission during: {$currentStep}. Please contact the administrator.";

            return [
                'status'            => false,
                'message'           => $userMessage,
                'developer_message' => $developerMessage,
                'error_step'        => $currentStep
            ];
        }
    }
}
class BGUpdate extends BGEntry
{
    private $old_attachment = '';

    // Get existing BG details
    private function getBGDetails($bg_id)
    {
        $bg_id = (int)$bg_id;
        $query = "SELECT * FROM fin_bgdtls WHERE id = ?";
        $stmt  = mysqli_prepare($this->con, $query);

        if (!$stmt) {
            throw new BGException('Unable to fetch BG details. Please try again.', 'Get BG Details Prepare Error: ' . mysqli_error($this->con));
        }

        mysqli_stmt_bind_param($stmt, "i", $bg_id);

        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new BGException('Unable to fetch BG details. Please try again.', 'Get BG Details Execute Error: ' . $error);
        }

        $result = mysqli_stmt_get_result($stmt);
        $bg = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (!$bg) {
            throw new BGException('BG record not found. Please check the BG details.', 'Get BG Details Error: No record found for BG ID: ' . $bg_id);
        }

        $this->old_attachment = $bg['bg_attch'];
        return $bg;
    }

    // Check duplicate BG number
    private function checkDuplicateBG($bg_id)
    {
        $bg_number = $this->post('bgdoc_no');
        $bg_id     = (int)$bg_id;
        $query     = "SELECT id FROM fin_bgdtls WHERE bgdoc_no = ? AND id != ?";
        $stmt      = mysqli_prepare($this->con, $query);

        if (!$stmt) {
            throw new BGException('Unable to verify BG number. Please try again.', 'Check Duplicate BG Prepare Error: ' . mysqli_error($this->con));
        }

        mysqli_stmt_bind_param($stmt, "si", $bg_number, $bg_id);

        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new BGException('Unable to verify BG number. Please try again.', 'Check Duplicate BG Execute Error: ' . $error);
        }

        mysqli_stmt_store_result($stmt);
        $duplicate = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        if ($duplicate) {
            throw new BGException('BG Number Already Exists. Please enter a different BG number.', 'Duplicate BG Number: ' . $bg_number . ' | Existing BG ID found.');
        }
    }

    // Update main BG details
    private function updateBGDetails($bg_id, $oldBG)
    {
        $updateFields = [
            'orgnstion'      => $this->post('orgnstion'),
            'prj'            => $this->post('prj'),
            'subprj'         => $this->post('subprj'),
            'bgpreprd_dt'    => $this->post('bgpreprd_dt'),
            'bgdoc_no'       => $this->post('bgdoc_no'),
            'bgd_dt'         => $this->post('bgd_dt'),
            'bg_bnknm'       => $this->post('bg_bnknm'),
            'bg_amnt'        => $this->post('bg_amnt'),
            'bgexpr_dt'      => $this->post('bgexpr_dt'),
            'dept_bg'        => $this->post('dept_bg'),
            'isuedto'        => $this->post('isuedto'),
            'state_bg'       => $this->post('state_bg'),
            'purpose_bg'     => $this->post('purpose_bg'),
            'in_favour_of'   => $this->post('in_favour_of'),
            'bgclaim_dt'     => $this->post('bgclaim_dt'),
            'totl_amnt'      => $this->post('totl_amnt'),
            'sanction_name'  => $this->post('sanction_name')
        ];

        $hasChanges    = false;
        $numericFields = ['bg_amnt', 'totl_amnt'];

        foreach ($updateFields as $column => $newValue) {
            $oldValue = $oldBG[$column] ?? '';

            if (in_array($column, $numericFields, true)) {
                if ((float)$oldValue != (float)$newValue) {
                    $hasChanges = true;
                    break;
                }
            } elseif (trim((string)$oldValue) !== trim((string)$newValue)) {
                $hasChanges = true;
                break;
            }
        }

        // Check whether a new BG attachment was uploaded
        if (isset($_FILES['bg_attch']) && $_FILES['bg_attch']['error'] != UPLOAD_ERR_NO_FILE) {
            try {
                $this->bg_attachment = $this->uploadFile($_FILES['bg_attch']);
            } catch (Throwable $e) {
                throw new BGException('Unable to upload BG attachment. Please try again.', 'BG Attachment Upload Error: ' . $e->getMessage());
            }

            if ($this->bg_attachment != $this->old_attachment) {
                $hasChanges = true;
            }
        } else {
            $this->bg_attachment = $this->old_attachment;
        }

        if (!$hasChanges) {
            return false;
        }

        $query = "UPDATE fin_bgdtls SET orgnstion = ?, prj = ?, subprj = ?, bgpreprd_dt = ?, bgdoc_no = ?, bgd_dt = ?, bg_bnknm = ?, bg_amnt = ?, bgexpr_dt = ?, dept_bg = ?, isuedto = ?, state_bg = ?, purpose_bg = ?, in_favour_of = ?, bgclaim_dt = ?, totl_amnt = ?, sanction_name = ?, bg_attch = ?, status = '0' WHERE id = ?";

        $stmt = mysqli_prepare($this->con, $query);

        if (!$stmt) {
            throw new BGException('Unable to prepare BG details for updating. Please try again.', 'Update BG Details Prepare Error: ' . mysqli_error($this->con));
        }

        $bg_id = (int)$bg_id;

        mysqli_stmt_bind_param(
            $stmt,
            "sssssssdsssssssdssi",
            $updateFields['orgnstion'],
            $updateFields['prj'],
            $updateFields['subprj'],
            $updateFields['bgpreprd_dt'],
            $updateFields['bgdoc_no'],
            $updateFields['bgd_dt'],
            $updateFields['bg_bnknm'],
            $updateFields['bg_amnt'],
            $updateFields['bgexpr_dt'],
            $updateFields['dept_bg'],
            $updateFields['isuedto'],
            $updateFields['state_bg'],
            $updateFields['purpose_bg'],
            $updateFields['in_favour_of'],
            $updateFields['bgclaim_dt'],
            $updateFields['totl_amnt'],
            $updateFields['sanction_name'],
            $this->bg_attachment,
            $bg_id
        );

        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new BGException('Unable to update BG details. Please try again.', 'Update BG Details Execute Error: ' . $error);
        }

        mysqli_stmt_close($stmt);

        return true;
    }

    // Update FD security and usage details
    private function updateFDSecurity($bg_id, $i)
    {
        $fdno_bg    = (int)($_POST['doc_no'][$i] ?? 0);
        $fdamount   = (float)($_POST['amtfd_emd'][$i] ?? 0);
        $fdamt_usdg = (float)($_POST['fdamt_usdg'][$i] ?? 0);
        $ramtfd_bg  = (float)($_POST['ramtfd_emd'][$i] ?? 0);

        $created_by = $this->user_id;
        $created_on = date('Y-m-d H:i:s');

        // Insert BG FD security details
        $query_bgapnd = "INSERT INTO fin_bgapndtls (bg_id, secrytpe, document_number, fd_amount, avl_remaining_amt, amount_used, remaining_amount_del, created_by, created_on, status) VALUES (?, 'FD', ?, ?, '0', ?, ?, ?, ?, '1')";
        $stmt_bgapnd = mysqli_prepare($this->con, $query_bgapnd);

        if (!$stmt_bgapnd) {
            throw new BGException('Unable to save BG FD security details.', 'BG FD Security Insert Prepare Error: ' . mysqli_error($this->con));
        }

        mysqli_stmt_bind_param($stmt_bgapnd, "iidddss", $bg_id, $fdno_bg, $fdamount, $fdamt_usdg, $ramtfd_bg, $created_by, $created_on);

        if (!mysqli_stmt_execute($stmt_bgapnd)) {
            $error = mysqli_stmt_error($stmt_bgapnd);
            mysqli_stmt_close($stmt_bgapnd);
            throw new BGException('Unable to save BG FD security details.', 'BG FD Security Insert Execute Error: ' . $error);
        }

        mysqli_stmt_close($stmt_bgapnd);

        // Get FD details
        $query_fddtls = "SELECT id, fd_no, fd_amt, created_by FROM fin_fddtls WHERE id = ?";
        $stmt_fddtls = mysqli_prepare($this->con, $query_fddtls);

        if (!$stmt_fddtls) {
            throw new BGException('Unable to fetch FD details.', 'FD Details Select Prepare Error: ' . mysqli_error($this->con));
        }

        mysqli_stmt_bind_param($stmt_fddtls, "i", $fdno_bg);

        if (!mysqli_stmt_execute($stmt_fddtls)) {
            $error = mysqli_stmt_error($stmt_fddtls);
            mysqli_stmt_close($stmt_fddtls);
            throw new BGException('Unable to fetch FD details.', 'FD Details Select Execute Error: ' . $error);
        }

        $fddetails = mysqli_stmt_get_result($stmt_fddtls);
        $fddetai = mysqli_fetch_object($fddetails);
        mysqli_stmt_close($stmt_fddtls);

        if (!$fddetai) {
            throw new BGException('Selected FD does not exist. Please select a valid FD.', 'FD Details Not Found. FD ID: ' . $fdno_bg);
        }

        $bgdoc            = $this->post('bgdoc_no');
        $bgamount         = (float)$this->post('bg_amnt');
        $bdorgan          = $this->post('orgnstion');
        $bgstate          = $this->post('state_bg');
        $bgdept           = $this->post('dept_bg');
        $fd_amount_master = (float)$fddetai->fd_amt;

        // Insert FD usage details
        $query_fdinsert = "INSERT INTO fin_fd_useddetail (fd_id, type, securityid, secrettype, security_no, security_amount, organisation, state, department, fd_amount, fd_usedamt, remaing_fdamt, created_on, status) VALUES (?, 'FD', ?, 'BG', ?, ?, ?, ?, ?, ?, ?, '', ?, '0')";
        $stmt_fdinsert = mysqli_prepare($this->con, $query_fdinsert);

        if (!$stmt_fdinsert) {
            throw new BGException('Unable to save FD usage details.', 'FD Usage Insert Prepare Error: ' . mysqli_error($this->con));
        }

        mysqli_stmt_bind_param($stmt_fdinsert, "iisdsdsdds", $fdno_bg, $bg_id, $bgdoc, $bgamount, $bdorgan, $bgstate, $bgdept, $fd_amount_master, $fdamt_usdg, $created_on);

        if (!mysqli_stmt_execute($stmt_fdinsert)) {
            $error = mysqli_stmt_error($stmt_fdinsert);
            mysqli_stmt_close($stmt_fdinsert);
            throw new BGException('Unable to save FD usage details.', 'FD Usage Insert Execute Error: ' . $error);
        }

        mysqli_stmt_close($stmt_fdinsert);

        // Calculate total FD used amount
        $query_fdtotal = "SELECT SUM(fd_usedamt) AS fd_usedamt FROM fin_fd_useddetail WHERE fd_id = ?";
        $stmt_fdtotal = mysqli_prepare($this->con, $query_fdtotal);

        if (!$stmt_fdtotal) {
            throw new BGException('Unable to calculate total FD usage.', 'FD Total Select Prepare Error: ' . mysqli_error($this->con));
        }

        mysqli_stmt_bind_param($stmt_fdtotal, "i", $fdno_bg);

        if (!mysqli_stmt_execute($stmt_fdtotal)) {
            $error = mysqli_stmt_error($stmt_fdtotal);
            mysqli_stmt_close($stmt_fdtotal);
            throw new BGException('Unable to calculate total FD usage.', 'FD Total Select Execute Error: ' . $error);
        }

        $slctqrmn = mysqli_stmt_get_result($stmt_fdtotal);
        $rmnvl = mysqli_fetch_object($slctqrmn);
        mysqli_stmt_close($stmt_fdtotal);

        $fdusdamt = (float)($rmnvl->fd_usedamt ?? 0);
        $strrmn = $fd_amount_master - $fdusdamt;

        // Update FD master balance
        $query = "UPDATE fin_fddtls SET fdusd_amt = ?, remaingfd_amt = ? WHERE id = ?";
        $stmt = mysqli_prepare($this->con, $query);

        if (!$stmt) {
            throw new BGException('Unable to update FD balance.', 'FD Balance Update Prepare Error: ' . mysqli_error($this->con));
        }

        mysqli_stmt_bind_param($stmt, "ddi", $fdusdamt, $strrmn, $fdno_bg);

        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new BGException('Unable to update FD balance.', 'FD Balance Update Execute Error: ' . $error);
        }

        mysqli_stmt_close($stmt);
    }

    // Update Other security details
    private function updateOtherSecurity($bg_id, $i)
    {
        $othr_no     = trim($_POST['doc_no'][$i] ?? '');
        $othr_amt    = (float)($_POST['fdamt_usdg'][$i] ?? 0);
        $created_by  = $this->user_id;
        $created_on  = date('Y-m-d H:i:s');

        // Get existing attachment
        $query = "SELECT attach_file FROM fin_bgapndtls WHERE bg_id = ?";
        $stmt = mysqli_prepare($this->con, $query);

        if (!$stmt) {
            throw new BGException('Unable to fetch Other security details.', 'Other Security Select Prepare Error: ' . mysqli_error($this->con));
        }

        mysqli_stmt_bind_param($stmt, "i", $bg_id);

        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new BGException('Unable to fetch Other security details.', 'Other Security Select Execute Error: ' . $error);
        }

        $result       = mysqli_stmt_get_result($stmt);
        $old_security = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (!$old_security) {
            throw new BGException('Other security record not found. Please refresh and try again.', 'Other Security Record Not Found. Security ID: ' . $security_id . ', BG ID: ' . $bg_id);
        }

        $othr_attch = $old_security['attach_file'];

        // Upload attachment if supplied
        if (!empty($_FILES['attach_file']['name'][$i])) {
            $filename = basename($_FILES['attach_file']['name'][$i]);

            $other_file = [
                'name'     => $filename,
                'type'     => $_FILES['attach_file']['type'][$i],
                'tmp_name' => $_FILES['attach_file']['tmp_name'][$i],
                'error'    => $_FILES['attach_file']['error'][$i],
                'size'     => $_FILES['attach_file']['size'][$i]
            ];

            $othr_attch = $this->uploadFile($other_file);
        }

        // Update Other security details
        $query = "UPDATE fin_bgapndtls SET bg_id = ?, secrytpe = 'Others', document_number = ?, amount_used = ?, created_by = ?, created_on = ?, status = '1', attach_file = ? WHERE id = ? AND bg_id = ?";

        $stmt = mysqli_prepare($this->con, $query);

        if (!$stmt) {
            throw new BGException('Unable to prepare Other security details for updating.', 'Other Security Update Prepare Error: ' . mysqli_error($this->con));
        }

        mysqli_stmt_bind_param($stmt, "isdsssii", $bg_id, $othr_no, $othr_amt, $created_by, $created_on, $othr_attch, $security_id, $bg_id);
        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new BGException('Unable to update Other security details.', 'Other Security Update Execute Error: ' . $error);
        }
        mysqli_stmt_close($stmt);
    }

    // Process submitted security details
    private function updateSecurityDetails($bg_id)
    {
        if (empty($_POST['secrytpe']) || !is_array($_POST['secrytpe'])) return;

        foreach ($_POST['secrytpe'] as $i => $type) {
            if ($type == '') continue;

            if ($type == 'FD') {
                $this->updateFDSecurity($bg_id, $i);
            } elseif ($type == 'Others') {
                $this->updateOtherSecurity($bg_id, $i);
            }
        }
    }

    // Update all status of history to 94 except the current
    private function updateBGHistoryStatus($bg_id)
    {
        $query = "UPDATE fin_bg_enquiry_msgs SET bg_status = '94' WHERE bg_id = ?";
        $stmt = mysqli_prepare($this->con, $query);

        if (!$stmt) {
            throw new BGException('Unable to update BG history status.', 'BG History Status Prepare Error: ' . mysqli_error($this->con));
        }

        mysqli_stmt_bind_param($stmt, "i", $bg_id);

        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new BGException('Unable to update BG history status.', 'BG History Status Execute Error: ' . $error);
        }

        mysqli_stmt_close($stmt);
    }

    // Main BG update function
    public function edit($bg_id)
    {
        $currentStep = 'BG validation';
        $transactionStarted = false;

        if (!$this->validateBG()) {
            return [
                'status'  => false,
                'message' => implode("\n", $this->errors)
            ];
        }

        try {
            $bg_id = (int)$bg_id;

            if ($bg_id <= 0) {
                throw new BGException('Invalid BG ID.', 'Invalid BG ID received: ' . $bg_id);
            }

            $currentStep = 'Checking BG approval status';
            $check_status = mysqli_query($this->con, "SELECT status FROM fin_bgdtls WHERE id = '$bg_id'");
            if (!$check_status) {
                throw new BGException('Unable to verify BG status.', 'BG Status Select Error: ' . mysqli_error($this->con));
            }

            $fetch_status = mysqli_fetch_object($check_status);
            mysqli_free_result($check_status);
            if (!$fetch_status) {
                throw new BGException('BG record not found.', 'BG Record Not Found. BG ID: ' . $bg_id);
            }

            if (in_array((string)$fetch_status->status, ['1', '2', '4', '6'], true)) {
                throw new BGException('Record cannot be updated.', 'BG Update Restricted. Approval Status: ' . $fetch_status->status . ', BG ID: ' . $bg_id);
            }

            $currentStep = 'Starting BG transaction';

            if (!mysqli_begin_transaction($this->con)) {
                throw new BGException('Unable to start BG update. Please try again.', 'BG Transaction Start Error: ' . mysqli_error($this->con));
            }

            $transactionStarted = true;

            $currentStep = 'Fetching existing BG details';
            $oldBG = $this->getBGDetails($bg_id);

            $currentStep = 'Checking duplicate BG number';
            $this->checkDuplicateBG($bg_id);

            $currentStep = 'Updating BG details';
            $bgUpdated   = $this->updateBGDetails($bg_id, $oldBG);

            $currentStep     = 'Updating BG security details';
            $securityUpdated = $this->updateSecurityDetails($bg_id);

            if (!$bgUpdated && !$securityUpdated) {
                mysqli_commit($this->con);
                $transactionStarted = false;

                return [
                    'status'  => true,
                    'message' => 'No changes detected. BG details are already up to date.',
                    'bg_id'   => $bg_id
                ];
            }

            $currentStep = 'Updating BG history status';
            $this->updateBGHistoryStatus($bg_id);

            $currentStep = 'Inserting BG update history';
            $ip_address = $this->insertBGHistory($bg_id, "update");

            $currentStep = 'Sending approval notification';
            $this->approvalNotification($bg_id);

            $currentStep = 'Storing BG activity';
            $this->bgFunction->storeActivity($bg_id, $ip_address, "Updated", "Edit BG", $this->user_id);

            $currentStep = 'Committing BG transaction';

            if (!mysqli_commit($this->con)) {
                throw new BGException('Unable to complete BG update. Please try again.', 'BG Transaction Commit Error: ' . mysqli_error($this->con));
            }

            $transactionStarted = false;

            return [
                'status'  => true,
                'message' => 'BG Data Has Been Updated Successfully.',
                'bg_id'   => $bg_id
            ];
        } catch (Throwable $e) {
            if ($transactionStarted) {
                mysqli_rollback($this->con);
            }

            $developerMessage = "BG Update Error [{$currentStep}]: " . $e->getMessage();

            error_log($developerMessage);

            $userMessage = ($e instanceof BGException)
                ? $e->getUserMessage()
                : "Unable to complete BG update during: {$currentStep}. Please contact the administrator.";

            return [
                'status'            => false,
                'message'           => $userMessage,
                'developer_message' => $developerMessage,
                'error_step'        => $currentStep
            ];
        }
    }
}
