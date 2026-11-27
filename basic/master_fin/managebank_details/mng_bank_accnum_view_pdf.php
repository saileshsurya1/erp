<?php
    ob_start();
    require_once('../../auth.php'); 
    require_once('../../config.php'); 
    include('../../approvalmatrixfunction.php');
    include_once("../../mpdf/mpdf/mpdf.php");

    if (!isset($_GET['id']) || empty($_GET['id'])) {
        die("Invalid request.");
    }

    $id = mysqli_real_escape_string($con, $_GET['id']);
    $mpdf = new mPDF(
        'c', 
        'A4', 
        9, 
        'Calibri', 
        15, 
        15, 
        16, 
        16, 
        9, 
        9, 
        'P'
    );

    $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="12" align="center">Manage Bank Account Number View Details</h2>
        </div>');

    $mpdf->SetHTMLFooter('
        <div style="text-align: center;">
            Page {PAGENO} of {nbpg}
        </div>');

    $sql_fetch = mysqli_query($con, "SELECT * FROM `fin_bank` WHERE `id` = '$id'");
    $fetch = mysqli_fetch_object($sql_fetch);

    if (!$fetch) {
        die("Bank account not found.");
    }

    function getSingleValue($con, $table, $column, $idColumn, $idValue, $default = "Not Available") {
        if (!empty($idValue)) {
            $query = mysqli_query($con, "SELECT `$column` FROM `$table` WHERE `$idColumn` = '$idValue'");
            if ($result = mysqli_fetch_assoc($query)) {
                return $result[$column];
            }
        }
        return $default;
    }

    $orgname = getSingleValue($con, "prj_organisation", "organisation", "id", $fetch->orgname);
    $bankname = getSingleValue($con, "fin_bankname", "bankname", "id", $fetch->nickname);
    $location = getSingleValue($con, "fin_location", "lname", "id", $fetch->location);
    $created_by = getSingleValue($con, "mstr_emp", "fullname", "id", $fetch->created_by);

    function generateFileLinks($fileString) {
        if (empty($fileString)) {
            return "Not Available";
        }
        $files = explode(',', $fileString);
        $links = '';
        foreach ($files as $file) {
            $links .= '<a href="bankaccountdetails/' . $file . '" target="_blank" style="margin-right: 10px;">
                        <img src="bankaccountdetails/' . $file . '" height="50" alt="' . $file . '">
                    </a>';
        }
        return $links;
    }

    $docRows = '';
    $sl = 1;
    $slctenqdoc = mysqli_query($con, "SELECT * FROM `fin_bank_moredocs` WHERE `parent_id` = '$id'");
    if (mysqli_num_rows($slctenqdoc) > 0) {
        while ($fetchedoc = mysqli_fetch_object($slctenqdoc)) {
            $docRows .= "
            <tr>
                <td class='text-center'>$sl</td>
                <td class='text-center'>{$fetchedoc->document_name}</td>
                <td class='text-center'>
                    <a href='bankaccountdetails/{$fetchedoc->attachment}' target='_blank' style='padding: 10px;'>
                        <img src='bankaccountdetails/{$fetchedoc->attachment}' height='50' alt='{$fetchedoc->attachment}'>
                    </a>
                </td>
            </tr>";
            $sl++;
        }
    } else {
        $docRows = "<tr><td colspan='3' style='text-align: center;'><strong>No Records Found</strong></td></tr>";
    }

    $approvalRows = '';
    $bankhistry = mysqli_query($con, "SELECT `id`, `parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address` FROM `fin_bank_history_details` WHERE `parent_id` = $id ORDER BY  `id` ASC");

    if (mysqli_num_rows($bankhistry) > 0) {
        $i = 1;
        while ($row = mysqli_fetch_object($bankhistry)) {
            $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->created_by");
            $employee = mysqli_fetch_object($employeeQuery);
            
            $created_at = (new DateTime($row->created_at))->format('d-m-Y H:i:s');
            
            $approvalRows .= "
                <tr>
                    <td class='text-center'>{$i}</td>
                    <td class='text-center'>{$row->remark}</td>
                    <td class='text-center'>{$employee->fullname}</td>
                    <td class='text-center'>{$created_at}</td>
                    <td class='text-center'>{$row->message}</td>
                    <td class='text-center'>{$row->ip_address}</td>
                </tr>";
            $i++;
        }
    } else {
        $approvalRows = "<tr><td colspan='6' style='text-align: center;'><strong>No Approval History Found</strong></td></tr>";
    }


    $html = '
    <style>
        .mt-1 { margin-top: 5px !important; }
        table { border-collapse: collapse; width: 100%; }
        table, td, th { border: 1px solid black; }
        td, th { padding: 5px; }
    </style>

    <div id="page_print">
        <div id="print_body">
            <h4 style="color: #191970;">Basic Bank Account Info</h4>
            <table>
                <tr><th>Organisation</th><td>' . $orgname . '</td></tr>
                <tr><th>Bank Name</th><td>' . $bankname . '</td></tr>
                <tr><th>Alias Name</th><td>' . ($fetch->bnkname ?: "Not Available") . '</td></tr>
                <tr><th>Branch Name</th><td>' . ($fetch->branch ?: "Not Available") . '</td></tr>
                <tr><th>Account Number</th><td>' . ($fetch->accnum ?: "Not Available") . '</td></tr>
                <tr><th>IFSC Code</th><td>' . ($fetch->ifsc ?: "Not Available") . '</td></tr>
                <tr><th>Location</th><td>' . $location . '</td></tr>
                <tr><th>CIF Number</th><td>' . ($fetch->cifno ?: "Not Available") . '</td></tr>
                <tr><th>Created On</th><td>' . (!empty($fetch->created_on) ? date('d-m-Y', strtotime($fetch->created_on)) : "Not Available") . '</td></tr>
                <tr><th>Created By</th><td>' . $created_by . '</td></tr>
                <tr><th>Remark</th><td>' . ($fetch->remark ?: "Not Available") . '</td></tr>
            </table>

            <h4 style="color: #191970;">Documents</h4>
            <table>
                <tr><th>Cheque Book</th><td>' . generateFileLinks($fetch->chequebook) . '</td></tr>
                <tr><th>Account Opening Documents</th><td>' . generateFileLinks($fetch->account_doc) . '</td></tr>
                <tr><th>Passbook</th><td>' . generateFileLinks($fetch->passbook) . '</td></tr>
            </table>

            <h4 style="color: #191970;">More Documents Of Bank Account</h4>
            <table>
                <thead>
                    <tr style="color: #900c09;">
                        <th class="text-center">SL</th>
                        <th class="text-center">Document Name</th>
                        <th class="text-center">Attachment</th>
                    </tr>
                </thead>
                <tbody>' . $docRows . '</tbody>
            </table>
            <h4 style="color: #191970;">Approval Trail</h4>
            <table>
                <thead>
                    <tr style="color: #900c09;">
                        <th style="width: 73px;" class="text-center">Sl.NO</th>
                        <th class="text-center">Stage Remark</th>
                        <th class="text-center">Approval Action By</th>
                        <th class="text-center">Created At</th>
                        <th class="text-center">Message</th>
                        <th class="text-center">IP Address</th>
                    </tr>
                </thead>
                <tbody>' . $approvalRows . '</tbody>
            </table>
        </div>
    </div>';

    $mpdf->WriteHTML($html);
    $mpdf->Output("Bank_Account_Details.pdf", "D");
    ob_end_flush();
?>
