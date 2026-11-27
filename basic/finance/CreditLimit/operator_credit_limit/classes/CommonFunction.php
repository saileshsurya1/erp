<?php
class CommonFunction
{
    private $con;
    private $errors;

    public function __construct($con)
    {
        $this->con = $con;
        $this->errors = $con;
    }

    // Get operator 
    public function getOperatorList()
    {
        $query = mysqli_query($this->con, "SELECT id, operatorname FROM prj_optr_master WHERE status = '1' AND approvalstatus = '1' ORDER BY operatorname");
        $operatorList = [];

        while ($row = mysqli_fetch_assoc($query)) {
            $operatorList[] = $row;
        }

        return $operatorList;
    }

    public function getOrgprjSubprj($optr_id)
    {
        $query = mysqli_query($this->con, "SELECT o.orgid, o.prjid, o.subprjid, po.organisation, p.pname, sp.spname FROM prj_optr_master o LEFT JOIN prj_organisation po ON po.id = o.orgid LEFT JOIN prj_project p ON p.id = o.prjid LEFT JOIN prj_subproject sp ON sp.id = o.subprjid WHERE o.id = '" . mysqli_real_escape_string($this->con, $optr_id) . "'");

        return mysqli_fetch_assoc($query);
    }

    // Get form value safely || add , edit
    public function post($key)
    {
        return isset($_POST[$key]) ? trim($_POST[$key]) : '';
    }

    // Validate Operator Credit Limit details || Add , Edit
    public function validateOCL()
    {
        $errors = [];

        $required_fields = [
            'operator_id' => 'Operator Name',
            'org_id'      => 'Organisation',
            'prj_id'      => 'Project',
            'subprj_id'   => 'Sub Project',
            'from_date'   => 'From Date',
            'to_date'     => 'To Date',
            'amount'      => 'Amount',
            'remark'      => 'Remark',
            'action'      => 'Action'
        ];

        foreach ($required_fields as $field => $label) {
            if ($this->post($field) === '') {
                $this->errors[] = $label . ' is required.';
            }
        }

        // Validate numeric IDs
        foreach (['operator_id', 'org_id', 'prj_id', 'subprj_id'] as $field) {
            $value = $this->post($field);
            if ($value !== '' && (!ctype_digit($value) || (int)$value <= 0)) {
                $this->errors[] = 'Invalid ' . $field . '.';
            }
        }

        // Validate dates
        foreach (['from_date', 'to_date'] as $field) {
            $value = $this->post($field);
            if ($value !== '' && !$this->validateDate($value)) {
                $this->errors[] = 'Invalid ' . $field . '.';
            }
        }

        // From Date cannot be greater than To Date
        if ($this->validateDate($this->post('from_date')) && $this->validateDate($this->post('to_date'))) {
            if ($this->post('from_date') > $this->post('to_date')) {
                $this->errors[] = 'From Date cannot be greater than To Date.';
            }
        }

        // Validate amount (zero is allowed; negative values are not)
        $amount = $this->post('amount');
        if ($amount !== '' && (!is_numeric($amount) || (float)$amount < 0)) {
            $this->errors[] = 'Amount cannot be negative.';
        }

        // Validate action
        if (!in_array($this->post('action'), ['submit', 'update'], true)) {
            $this->errors[] = 'Invalid action.';
        }

        // Validate attachment upload
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE && $_FILES['attachment']['error'] !== UPLOAD_ERR_OK) {
            $this->errors[] = 'Attachment upload error.';
        }

        return [
            'status' => empty($errors),
            'errors' => $errors
        ];
    }

    // Validate date || add , edit
    public function validateDate($date)
    {
        $dateObject = DateTime::createFromFormat('!Y-m-d', $date);
        return $dateObject && $dateObject->format('Y-m-d') === $date;
    }

    // Upload attachment
    public function uploadFile($file, $upload_dir)
    {
        if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return '';
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new OCLException('File upload failed.', 'Attachment upload error code: ' . $file['error']);
        }

        $allowed_extensions = ['pdf', 'jpg', 'jpeg', 'png'];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed_extensions, true)) {
            throw new OCLException('Invalid attachment format. Only PDF, JPG and PNG files are allowed.', 'Invalid attachment extension: ' . $extension);
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $allowed_mimes = [
            'pdf'  => 'application/pdf',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png'
        ];

        if (!isset($allowed_mimes[$extension]) || $mime !== $allowed_mimes[$extension]) {
            throw new OCLException('Invalid attachment file.', 'Attachment MIME mismatch. Extension: ' . $extension . ', MIME: ' . $mime);
        }

        $filename = uniqid('OCL_', true) . '.' . $extension;
        $destination = rtrim($upload_dir, '/\\') . DIRECTORY_SEPARATOR . $filename;

        if ($extension === 'pdf') {
            $realTarget = $file['tmp_name'];
            $tempFile = $destination . '_compressed.pdf';

            $cmd = "gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dPDFSETTINGS=/ebook -dNOPAUSE -dQUIET -dBATCH -sOutputFile="
                . escapeshellarg($tempFile) . " " . escapeshellarg($realTarget);

            @exec($cmd, $out, $code);

            if ($code === 0 && file_exists($tempFile) && filesize($tempFile) > 0) {
                if (!rename($tempFile, $destination)) {
                    @unlink($tempFile);

                    if (!move_uploaded_file($realTarget, $destination)) {
                        throw new OCLException('Unable to upload PDF attachment.', 'Failed to upload compressed and original PDF: ' . $destination);
                    }
                }
            } else {
                @unlink($tempFile);

                if (!move_uploaded_file($realTarget, $destination)) {
                    throw new OCLException('Unable to upload PDF attachment.', 'PDF compression failed and original PDF upload also failed: ' . $destination);
                }
            }
        } else {
            $image = ($extension === 'png') ? imagecreatefrompng($file['tmp_name']) : imagecreatefromjpeg($file['tmp_name']);

            if (!$image) {
                throw new OCLException('Unable to process attachment.', 'Failed to load uploaded image.');
            }

            if ($extension === 'png') {
                $filename = pathinfo($filename, PATHINFO_FILENAME) . '.jpg';
                $destination = rtrim($upload_dir, '/\\') . DIRECTORY_SEPARATOR . $filename;

                $bg = imagecreatetruecolor(imagesx($image), imagesy($image));
                $white = imagecolorallocate($bg, 255, 255, 255);
                imagefill($bg, 0, 0, $white);
                imagecopy($bg, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));

                imagedestroy($image);
                $image = $bg;
            }

            $originalSize = filesize($file['tmp_name']);
            $quality = 60;
            $uploaded = false;

            do {
                $uploaded = imagejpeg($image, $destination, $quality);
                if (!$uploaded) {
                    break;
                }
                $compressedSize = filesize($destination);
                if ($compressedSize < $originalSize || $quality <= 30) {
                    break;
                }
                $quality -= 10;
            } while ($quality >= 30);
            imagedestroy($image);
            if (!$uploaded) {
                throw new OCLException('Unable to upload attachment.', 'Unable to compress and save OCL image attachment.');
            }
            if ($compressedSize >= $originalSize) {
                unlink($destination);
                throw new OCLException('Unable to compress attachment.', 'Compressed image size is not smaller than the original image.');
            }
        }
        return $filename;
    }

    // for sending notification | add , edit , approval
    public function approvalNotification($ocl_id, $stage, $status, $user_id, $org_id, $prj_id, $subprj_id, $request_amount, $group_id)
    {
        $url       = 'basic/finance/CreditLimit/operator_credit_limit/pending_operator_credit_limit.php';
        $menuid    = getMenuById($this->con, $url);
        $dept_id   = getdeptid($this->con, $user_id);
        $req_no    = 'OCL_' . $ocl_id;

        $receiver = getapprover($this->con, $menuid, $stage, $status, $prj_id, $subprj_id, $dept_id, $request_amount, $user_id, 'fin_optr_credit_limit', 'id', $ocl_id, 'apv_status', 'stage', 'created_by', $org_id, 'group_id', $group_id);

        $notification = 'Operator Credit Limit Request No. ' . $ocl_id . ' for Amount Rs. ' . $request_amount . ' is pending for approval.';
        $approval_date = date('Y-m-d H:i:s');

        saveNotice($this->con, $ocl_id, 'Operator Credit Limit', $req_no, $url, $request_amount, $notification, $receiver, $user_id, $approval_date);
    }

    // insert history || add , edit , view
    public function insertOCLHistory($ocl_id, $message, $remark, $status, $stage, $group_id, $user_id, $hold_days = 0, $hold_end_dt = '0000-00-00')
    {
        $ip_address  = $this->getUserIpAddr();
        $approve_by  = (int)$user_id;

        $sql = "INSERT INTO fin_optr_credit_limit_history (parent_id, msg, sts_remark, approve_by, status, stage, hold_days, hold_end_dt, appv_ip, group_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->con, $sql);

        if (!$stmt) {
            throw new OCLException('Unable to save Operator Credit Limit history.', 'OCL History Prepare Error: ' . mysqli_error($this->con));
        }

        mysqli_stmt_bind_param($stmt, 'issiiiissi', $ocl_id, $message, $remark, $approve_by, $status, $stage, $hold_days, $hold_end_dt, $ip_address, $group_id);

        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new OCLException('Unable to save Operator Credit Limit history.', 'OCL History Execute Error: ' . $error);
        }

        mysqli_stmt_close($stmt);

        return $ip_address;
    }

    // Store Operator Credit Limit activity
    public function storeActivity($ocl_id, $ip_address, $status_details, $sub_sub_module2, $created_by)
    {
        $module         = 'Finance';
        $sub_module     = 'Credit Limit';
        $sub_sub_module = 'Operator Credit Limit';
        $module_details = 'finance/CreditLimit/operator_credit_limit/credit_limit_view.php?id=' . $ocl_id;

        storeAllActivity($this->con, $module, $sub_module, $module_details, $status_details, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
    }

    // For listing and view
    public function safe($value)
    {
        return !empty($value) ? htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8') : 'Not Available';
    }

    // For listing and view 
    public function formatDateTime($datetime, $format)
    {
        if (empty($datetime) || $datetime === '0000-00-00 00:00:00' || $datetime === '0000-00-00') {
            return 'Not Available';
        }

        $timestamp = strtotime($datetime);

        return ($timestamp !== false) ? date($format, $timestamp) : 'Not Available';
    }

    // Escape input values
    public function escape($value)
    {
        return ($value !== null && $value !== '')
            ? mysqli_real_escape_string($this->con, trim((string)$value))
            : '';
    }

    // Color Option || For list Pages
    function colorOptionsPagination($stat)
    {
        $ColorOptions = [
            '0' => ['style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100', 'stage' => 'color:#cf8e09'],
            '6' => ['style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100', 'stage' => 'color:#ed063ed6'],
            '3' => ['style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100', 'stage' => 'color:#a74402'],
            '1' => ['style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100', 'stage' => 'color:#419f0f']
        ];
        // Default values
        $default = ['style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100', 'stage' => 'color:#696cff'];
        return $ColorOptions[$stat] ?? $default;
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

    // Clear the pending records stored in the session cache.
    public function clearPendingOCLCache()
    {
        foreach ($_SESSION as $key => $value) {
            if (strpos($key, 'ocl_pending_') === 0) {
                unset($_SESSION[$key]);
            }
        }
    }

    /** 
     *  Prepares Operator Credit Limit record details for the Pending Credit Limit View Excel/PDF export.
     */
    public function getOCLViewDetails($id)
    {
        $query = "SELECT x.id, x.optr_nm, x.optr_id, x.org_id, x.prj_id, x.subprj_id, x.from_date, x.to_date, x.amount, x.attmt, x.apv_status, x.stage, x.created_by, x.created_on, x.req_no, o.organisation AS orgn, p.pname AS pname, sp.spname AS spname
          FROM fin_optr_credit_limit x
          INNER JOIN prj_organisation o ON x.org_id = o.id
          LEFT JOIN prj_project p ON x.prj_id = p.id
          LEFT JOIN prj_subproject sp ON x.subprj_id = sp.id
          WHERE x.id = '$id'";
        $result = mysqli_query($this->con, $query);

        if (!$result) {
            return false;
        }

        $row = mysqli_fetch_object($result);
        mysqli_free_result($result);

        if (!$row) {
            return false;
        }

        // History
        $historyQuery = "SELECT `id`, `parent_id`, `msg`, `sts_remark`, `status`, `stage`, `hold_days`, `hold_end_dt`, `approve_date`, `appv_ip`, `approve_by`, `group_id` FROM `fin_optr_credit_limit_history` WHERE `parent_id` = '$id' ORDER BY `id` DESC";
        $historyResult = mysqli_query($this->con, $historyQuery);

        if (!$historyResult) {
            return false;
        }

        $history = [];

        while ($historyRow = mysqli_fetch_object($historyResult)) {
            $history[] = $historyRow;
        }

        mysqli_free_result($historyResult);

        // Status
        $status = getstatus($this->con, 'fin_optr_credit_limit_history', 'parent_id', $id, 'sts_remark', 'status');

        // for date format
        $dateFormat = getdateformat($this->con);

        // Attach history and status to main row
        $row->history    = $history;
        $row->status     = $status;
        $row->dateFormat = $dateFormat;

        return $row;
    }

    // For PDF
    public function getMPDFObject($orientation = 'P', $title = 'Details')
    {
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'c',
            'format' => 'A4',
            'orientation' => $orientation,
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 20,
            'margin_bottom' => 16,
            'margin_header' => 8,
            'margin_footer' => 8,
            'default_font' => 'Arial',
            'default_font_size' => 9
        ]);
        $mpdf->SetHTMLHeader('<div style="text-align:center;color:#8B0000;font-size:16px;font-weight:bold;">' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</div>');
        $mpdf->SetFooter('<div style="text-align:center;font-size:9px;">Page {PAGENO}</div>');
        $mpdf->SetWatermarkImage('../watermark.jpg', 0.15, 'F');
        $mpdf->showWatermarkImage = true;
        $mpdf->watermarkImgBehind = true;
        return $mpdf;
    }
}
