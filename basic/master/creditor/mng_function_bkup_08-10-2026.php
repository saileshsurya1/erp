<?php
// approve, reject & recheck tab for supplier section 
function checksuppliercount($con, $sessionid, $status)
{
    $apprvdcount = mysqli_query($con, "SELECT x.`id`, x.`group_subtype`, x.`created_by`, x.`status`, y.`subtypenm`, z.`fullname` FROM `prj_supplier` x INNER JOIN `fin_grouping_subtype` as y ON x.`group_subtype` = y.`id` INNER JOIN `mstr_emp` as z ON x.`created_by` = z.`id` WHERE x.`status`= '1' AND x.`sup_status`='" . $status . "' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`id` ASC ");
    $apprvcount = mysqli_num_rows($apprvdcount);
    return $apprvcount;
}
//for hold tab
function checksupplierholdcount($con, $sessionid, $status)
{
    $holdcount = mysqli_query($con, "SELECT a.`id`, a.`group_subtype`, a.`created_by`, a.`sup_status`, d.`id`, s.`id`, e.`fullname` as raiser,emp.`fullname` as approver 
    FROM `prj_supplier` as a 
    LEFT JOIN `prj_creditor_history_details` as d on a.`id` = d.`parent_id` 
    LEFT JOIN `fin_grouping_subtype` as s on a.`group_subtype` = s.`id` 
    LEFT JOIN `mstr_emp` as e on e.id = a.`created_by` 
    LEFT JOIN `mstr_emp` as emp on emp.id = d.`created_by` 
    WHERE a.`sup_status` = '" . $status . "' AND d.`created_by` ='" . $sessionid . "' GROUP BY a.`id` ");
    $apprvcount = mysqli_num_rows($holdcount);
    return $apprvcount;
}

// approve, reject & recheck tab for vendor section
function checkvendorcount($con, $sessionid, $status)
{
    $apprvdcount = mysqli_query($con, "SELECT x.`id`, x.`group_subtype`, x.`created_by`, x.`status`, x.`vendor_status`, y.`subtypenm`, z.`fullname` FROM `prj_vendor` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`vendor_status`='" . $status . "' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`id` ASC ");
    $apprvcount = mysqli_num_rows($apprvdcount);
    return $apprvcount;
}
//for hold tab
function checkvendorholdcount($con, $sessionid, $status)
{
    $holdcount = mysqli_query($con, "SELECT a.id, a.group_subtype, a.created_by, a.vendor_status, d.id, s.id, e.fullname as raiser, emp.fullname as approver 
    FROM prj_vendor as a 
    LEFT JOIN prj_creditor_history_details as d on a.id = d.parent_id 
    LEFT JOIN fin_grouping_subtype as s on a.group_subtype = s.id 
    LEFT JOIN mstr_emp as e on e.id = a.created_by 
    LEFT JOIN mstr_emp as emp on emp.id = d.created_by 
    WHERE a.vendor_status = '" . $status . "' AND d.created_by ='" . $sessionid . "' GROUP BY a.`id` ");
    $apprvcount = mysqli_num_rows($holdcount);
    return $apprvcount;
}

// approve, reject & recheck tab for Transport section
function checktransportcount($con, $sessionid, $status)
{
    $apprvdcount = mysqli_query($con, "SELECT x.`id`, x.`group_subtype`, x.`created_by`, x.`status`, x.`tport_status`, y.`subtypenm`, z.`fullname` FROM `prj_transport` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`tport_status`='" . $status . "' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`id` ASC ");
    $apprvcount = mysqli_num_rows($apprvdcount);
    return $apprvcount;
}
//for hold tab
function checktransportholdcount($con, $sessionid, $status)
{
    $holdcount = mysqli_query($con, "SELECT a.id, a.group_subtype, a.created_by, a.tport_status, d.id, s.id, e.fullname as raiser,emp.fullname as approver 
    FROM prj_transport as a 
    LEFT JOIN prj_creditor_history_details as d on a.id = d.parent_id 
    LEFT JOIN fin_grouping_subtype as s on a.group_subtype = s.id 
    LEFT JOIN mstr_emp as e on e.id = a.created_by 
    LEFT JOIN mstr_emp as emp on emp.id = d.created_by 
    WHERE a.tport_status = '" . $status . "' AND d.created_by ='" . $sessionid . "' GROUP BY a.`id` ");
    $apprvcount = mysqli_num_rows($holdcount);
    return $apprvcount;
}

// approve, reject & recheck tab for Other section
function checkothercount($con, $sessionid, $status)
{
    $apprvdcount = mysqli_query($con, "SELECT x.`id`, x.`group_subtype`, x.`created_by`, x.`status`, x.`cred_status`, y.`subtypenm`, z.`fullname` FROM `prj_creditor` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`cred_status`='" . $status . "' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`id` ASC ");
    $apprvcount = mysqli_num_rows($apprvdcount);
    return $apprvcount;
}
//for hold tab
function checkotherholdcount($con, $sessionid, $status)
{
    $holdcount = mysqli_query($con, "SELECT a.id, a.group_subtype, a.created_by, a.cred_status, d.id, s.id, e.fullname as raiser,emp.fullname as approver 
    FROM prj_creditor as a 
    LEFT JOIN prj_creditor_history_details as d on a.id = d.parent_id 
    LEFT JOIN fin_grouping_subtype as s on a.group_subtype = s.id 
    LEFT JOIN mstr_emp as e on e.id = a.created_by 
    LEFT JOIN mstr_emp as emp on emp.id = d.created_by 
    WHERE a.cred_status = '" . $status . "' AND d.created_by ='" . $sessionid . "' GROUP BY a.`id` ");
    $apprvcount = mysqli_num_rows($holdcount);
    return $apprvcount;
}
// All tab for all sections
function allcount($con, $maintable)
{
    $detailscount = mysqli_query($con, "SELECT x.`id`, x.`group_subtype`, x.`created_by`, x.`status`, y.`subtypenm`, z.`fullname` FROM $maintable x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' GROUP BY x.`id` DESC ");
    $allcount = mysqli_num_rows($detailscount);
    return $allcount;
}

function uploadCustomerAttachment($file, $uploadDir, $allowedExtensions)
{
    $result = array(
        'status'   => false,
        'filename' => '',
        'error'    => ''
    );

    if (!isset($file) || !is_array($file)) {
        $result['error'] = 'Please select a file.';
        return $result;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $result['error'] = 'File upload failed.';
        return $result;
    }

    // Check file size - Maximum 1024 KB
    $maxSize = 1024 * 1024;

    if ($file['size'] > $maxSize) {
        $result['error'] = 'File size must not exceed 1 MB.';
        return $result;
    }
    // Get extension
    $extension = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    // Check allowed extension
    if (!in_array($extension, $allowedExtensions)) {
        $result['error'] = 'Invalid file format.';
        return $result;
    }

    // 6. Check actual file MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowedMimeTypes = array(
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'pdf'  => 'application/pdf'
    );

    if (
        !isset($allowedMimeTypes[$extension]) ||
        $mimeType !== $allowedMimeTypes[$extension]
    ) {
        $result['error'] = 'Invalid file type.';
        return $result;
    }

    // 7. Check upload directory
    if (!is_dir($uploadDir) || !is_writable($uploadDir)) {
        $result['error'] = 'Upload directory is not available.';
        return $result;
    }

    // 8. Generate new  filename
    $newFileName = time() . rand(1000, 9999) . '.' . $extension;

    $destination = rtrim($uploadDir, '/\\') .
        DIRECTORY_SEPARATOR .
        $newFileName;

    // 9. Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        $result['error'] = 'Unable to save the uploaded file.';
        return $result;
    }

    // 10. Success
    $result['status']   = true;
    $result['filename'] = $newFileName;

    return $result;
}

function formatDateTime($datetime, $format)
{
    if (empty($datetime) || $datetime === '0000-00-00 00:00:00' || $datetime === '0000-00-00') {
        return 'Not Available';
    }

    return date($format, strtotime($datetime));
}
