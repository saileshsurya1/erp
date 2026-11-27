<?php
ob_start();
session_start();
require_once('../../../config.php');
include_once("../../../mpdf/mpdf/vendor/autoload.php");
include_once('../../../approvalmatrixfunction.php');


$id           = $_GET['id'];
$pg_type      = isset($_GET['pg_type']) ? $_GET['pg_type'] : ''; 

$result = mysqli_query($con, "SELECT x.*,x.id as dup_stat_id,y.organisation,z.accnm,a.fullname
                            FROM fin_dup_statement_preview x
                            LEFT JOIN prj_organisation y ON x.orgnstn_id = y.id
                            LEFT JOIN fin_bankaccount z ON x.bnkacc_id = z.id
                            LEFT JOIN mstr_emp a ON x.upload_by = a.id                        
                        WHERE x.id = '$id'");

$fetch = mysqli_fetch_object($result);
$uploadedBy    = !empty(getAllemployeedetails($con, $fetch->upload_by)) ? getAllemployeedetails($con, $fetch->upload_by) : "Not Available";
$organisation = $fetch->organisation ?: 'NA';
$bankAccount  = $fetch->accnm ?: 'NA';
$uploadDate   = !empty($fetch->upload_dt)? date(getdateformat($con), strtotime($fetch->upload_dt)): 'NA';
$bankAccountNumber = $fetch->bank_account_number ?: 'NA';
$status            = $fetch->dup_appr_status ?? 0;
$uploadFile        = $fetch->upload_file ?: 'NA';
$req_no            = $fetch->req_no ?: 'NA';
//==================================================
$mpdf = new \Mpdf\Mpdf([
    'mode' => 'c', 
    'format' => 'A4', // Note: Make sure your layout targeting '7' uses a valid string format like 'A4'
    'default_font_size' => 15, 
    'default_font' => 'Arial',
    'margin_left' => 15, 
    'margin_right' => 15, 
    'margin_top' => 16, 
    'margin_bottom' => 16, 
    'margin_header' => 9, 
    'margin_footer' => 9, 
    'orientation' => 'P'
]);

// HEADER
$mpdf->SetHTMLHeader('
    <h2 align="center" style="color:green; font-family:Arial;">Duplicate Statement Records Deatils</h2>
');

// FOOTER
$mpdf->setFooter('{PAGENO}');

?>
<html>
<head>
<style>
    body {
        font-family: Arial;
        font-size: 10px;
    }

    table {
        border-collapse: collapse;
        width: 100%;
        margin-bottom: 10px;
    }

    th, td {
        padding: 6px;
        text-align: left;
        vertical-align: top;
    }

    .info-table {
        width: 100%;
        border: 1px solid #ddd;
        margin-bottom: 15px;
    }

    .info-table td {
        border: 1px solid #ddd;
        padding: 6px 10px;
    }

    .info-label {
        font-weight: bold;
        width: 180px;
        background-color: #f5f5f5;
    }

    .category-header {
        background-color: #E0F7E3;
        color: green;
        padding: 7px 20px;
        font-size: 15px;
        font-weight: bold;
        margin-top: 8px;
        margin-bottom: 5px;
        border-left: 3px solid #176322ff;
        border-right: 3px solid #176322ff;
    }

    .data-table {
        width: 100%;
        border: 1px solid #ddd;
        margin-bottom: 15px;
    }

    .data-table th {
        background-color: #e8e8e8;
        border: 1px solid #ccc;
        padding: 6px;
        font-size: 10px;
        font-weight: bold;
    }

    .data-table td {
        border: 1px solid #ddd;
        padding: 6px;
        font-size: 10px;
    }

    .data-row {
        background-color: #fafafa;
    }

    .data-row:nth-child(even) {
        background-color: #ffffff;
    }

    .text-center {
        text-align: center;
    }
    .duplicate-details-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
    font-size: 7px;
    margin-bottom: 10px;
}

.duplicate-details-table th {
    background-color: #e8e8e8;
    border: 1px solid #ccc;
    padding: 4px 2px;
    font-weight: bold;
    text-align: center;
    vertical-align: middle;
}

.duplicate-details-table td {
    border: 1px solid #ddd;
    padding: 4px 2px;
    vertical-align: top;
    word-wrap: break-word;
}

.duplicate-details-table .duplicate-row {
    background-color: #fde8e8;
}

.duplicate-status {
    font-weight: bold;
    font-size: 7px;
}

.excel-duplicate {
    color: #dc3545;
}

.db-duplicate {
    color: #fd7e14;
}

.both-duplicate {
    color: #6f42c1;
}

.normal-duplicate {
    color: #198754;
}


    
</style>
</head>
<body>

<!-- Basic Details Section -->
<div class="category-header">Basic Details</div>
<table class="info-table">
     <tr>
        <td class="info-label">Request No :</td><td><?php echo $req_no; ?></td>
        <td class="info-label">Statement Upload Date :</td><td><?php echo $uploadDate; ?></td>
    </tr>
    <tr>
        <td class="info-label">Under Organisation :</td><td><?php echo $organisation; ?></td>
        <td class="info-label">Bank Account Name :</td><td><?php echo $bankAccount; ?></td>
    </tr>
    <tr>
        <td class="info-label">Uploaded By:</td><td><?php echo $uploadedBy; ?></td>
    </tr>
</table>

    <!-- Duplicate Transaction Details Section -->

    <?php
    $duplicateCount = 0;
    $excelDuplicateCount = 0;
    $dbDuplicateCount = 0;
    $bothDuplicateCount = 0;
    $normalCount = 0;
    $rowNo = 1;
    $totalRecords = 0;

    $duplicatePreviewId = (int) $id;
    $dateFormat = getdateformat($con);

    $e = function ($value) {
        return htmlspecialchars(
            (string) ($value ?? ''),
            ENT_QUOTES,
            'UTF-8'
        );
    };

    $duplicateQuery = mysqli_query($con,"SELECT *
        FROM fin_duplicate_statement_details
        WHERE dup_preview_id = $duplicatePreviewId
        ORDER BY
            CASE
                WHEN duplicate_type = '3' THEN 1
                WHEN duplicate_type = '2' THEN 2
                WHEN duplicate_type = '1' THEN 3
                ELSE 4
            END,
            id ASC"
    );
    ?>

    <div class="category-header">
        Duplicate Transaction Details
    </div>

    <p style="font-size: 9px; margin-bottom: 8px;">
        <strong>Note:</strong>
        All transactions belonging to this duplicate statement upload
        are displayed below. Duplicate transactions are highlighted in red.
    </p>

    <table class="duplicate-details-table">

        <thead>
            <tr>
                <th style="width: 3%;">#</th>
                <th style="width: 8%;">Transaction Date</th>
                <th style="width: 9%;">Payment Request No.</th>
                <th style="width: 8%;">Account No.</th>
                <th style="width: 6%;">Amount Type</th>
                <th style="width: 7%;">Amount</th>
                <th style="width: 10%;">Payee Name</th>
                <th style="width: 15%;">Description</th>
                <th style="width: 9%;">Reference</th>
                <th style="width: 9%;">Closing Balance</th>
                <th style="width: 16%;">Duplicate Status</th>
            </tr>
        </thead>

        <tbody>

        <?php
        if ($duplicateQuery) {
            while ($row = mysqli_fetch_object($duplicateQuery)) {
                $totalRecords++;

                // Duplicate types:
                // 0 = Normal
                // 1 = Database Duplicate
                // 2 = Excel Duplicate
                // 3 = Excel + Database

                $duplicateType = (string) ($row->duplicate_type ?? '0');

                $isDuplicate = in_array(
                    $duplicateType,
                    ['1', '2', '3'],
                    true
                );

                if ($isDuplicate) {
                    $duplicateCount++;
                } else {
                    $normalCount++;
                }

                switch ($duplicateType) {
                    case '1':
                        $dbDuplicateCount++;
                        $badgeClass = 'db-duplicate';
                        $badgeText = 'System Duplicate';
                        break;

                    case '2':
                        $excelDuplicateCount++;
                        $badgeClass = 'excel-duplicate';
                        $badgeText = 'Excel Duplicate';
                        break;

                    case '3':
                        $bothDuplicateCount++;
                        $badgeClass = 'both-duplicate';
                        $badgeText = 'Excel + System';
                        break;

                    default:
                        $badgeClass = 'normal-duplicate';
                        $badgeText = 'Normal';
                        break;
                }

                $displayDate = 'NA';
                if (!empty($row->transac_dt)) {
                    $timestamp = strtotime($row->transac_dt);
                    if ($timestamp !== false) {
                        $displayDate = date(
                            $dateFormat,
                            $timestamp
                        );
                    }
                }
        ?>

            <tr
                class="<?php echo $isDuplicate ? 'duplicate-row' : ''; ?>"
                <?php echo $isDuplicate
                    ? 'style="background-color:#fde8e8;"'
                    : ''; ?>
                >
                <td style="text-align:center;"><?php echo $rowNo++; ?></td>
                <td><?php echo $e($displayDate); ?></td>
                <td><?php echo $e($row->pr_num); ?></td>
                <td><?php echo $e($row->account_num); ?></td>
                <td><?php echo $e($row->transac_type); ?> </td>
                <td style="text-align:right;"> <?php echo $e($row->transac_amt); ?></td>
                <td><?php echo $e($row->payee_name); ?></td>
                <td><?php echo $e($row->dscrptn); ?> </td>
                <td><?php echo $e($row->reference); ?></td>
                <td style="text-align:right;"><?php echo $e($row->closing_balance); ?></td>
                <td class="duplicate-status <?php echo $badgeClass; ?>">
                    <?php echo $e($badgeText); ?>
                </td>
            </tr>
        <?php
            }

            if ($totalRecords === 0) {
        ?>
        <tr>
            <td colspan="11" style="text-align:center;">
                No transaction records found.
            </td>
        </tr>
        <?php
            }

        } else {
        ?>
        <tr>
            <td colspan="11" style="text-align:center; color:#dc3545;">
                Unable to retrieve transaction records.
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>

<!-- Action Message Section -->
<div class="category-header">Action Message</div>
<table class="data-table">
   <thead>
        <tr class="greenc">
            <th>Sl. NO</th>
            <th>Status</th>
            <th>Action By</th>
            <th>Date</th>
            <th>Message</th>
            <th>IP Address</th>
        </tr>
   </thead>
    <tbody>
      <?php
        $dup_stat_id = $_GET['id'];
        $resqry = "SELECT * from  fin_duplicate_stat_details_approval where dup_stat_id='$dup_stat_id' order by id DESC";
        $resultapp = mysqli_query($con, $resqry);

        if (mysqli_num_rows($resultapp) == 0) {
          echo '<tr><td colspan="6" class="text-center">No record found</td></tr>';
        } else {
          $i = 1;
          while ($ftchappv = mysqli_fetch_object($resultapp)) {
            // Fetch employee name
            $splyqr = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$ftchappv->act_prsn' AND status = '1'");
            $fthst = mysqli_fetch_object($splyqr);
            $emp_name = isset($fthst->fullname) ? $fthst->fullname : 'NA';
      ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td class="text-warning2 fw-bolder"><?php echo $ftchappv->stage_remark; ?></td>
          <td><?php echo $emp_name; ?></td>
          <td><?php echo date('d-m-Y H:i:s', strtotime($ftchappv->act_time)); ?></td>
          <td><?php echo $ftchappv->msg; ?></td>
          <td><?php echo $ftchappv->ip_add; ?></td>
        </tr>
      <?php
            $i++;
          }
        }
      ?>
    </tbody>
</table>

</body>
</html>
<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Bu_Finance_Duplicate_Statement_pdf.pdf', 'D'); 

exit;
?>