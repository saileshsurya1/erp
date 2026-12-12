<?php
/**
 * Shared view rendering helpers for Rent Details view page (current & previous rents).
 */

if (!function_exists('renderRentAttachmentsList')) {
    function renderRentAttachmentsList($attachCsv, $altLabel = 'Attachment')
    {
        $items = array_filter(array_map('trim', explode(',', (string)$attachCsv)), function ($v) {
            return $v !== '';
        });

        if (empty($items)) {
            echo '<div class="p-2"><p>No Attachment Found</p></div>';
            return;
        }

        foreach ($items as $fileName) {
            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $safeName = htmlspecialchars($fileName, ENT_QUOTES, 'UTF-8');
            $safeAlt = htmlspecialchars($altLabel, ENT_QUOTES, 'UTF-8');
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                echo '<div class="p-2">';
                echo '<img src="rent_attachment/' . $safeName . '" class="img-thumbnail rent-zoom-img" width="150" height="100" alt="' . $safeAlt . '">';
                echo '</div>';
            } elseif ($ext === 'pdf') {
                echo '<div class="p-2">';
                echo '<a href="rent_attachment/' . $safeName . '" target="_blank"><p>' . $safeName . '</p></a>';
                echo '</div>';
            } else {
                echo '<div class="p-2">';
                echo '<a href="rent_attachment/' . $safeName . '" target="_blank"><p>' . $safeName . '</p></a>';
                echo '</div>';
            }
        }
    }
}

if (!function_exists('renderRentEmiScheduleTable')) {
    function renderRentEmiScheduleTable($con, $rentRow, $dateFormat = 'd-m-Y')
    {
        if (!$rentRow) {
            echo '<p class="text-muted">No rent details available.</p>';
            return;
        }

        $rentStartFmt = (!empty($rentRow->rent_start_dt) && $rentRow->rent_start_dt !== '0000-00-00')
            ? date($dateFormat, strtotime($rentRow->rent_start_dt)) : 'N/A';
        $rentEndFmt = (!empty($rentRow->rent_end_dt) && $rentRow->rent_end_dt !== '0000-00-00')
            ? date($dateFormat, strtotime($rentRow->rent_end_dt)) : 'N/A';
        $pymntFmt = (!empty($rentRow->pymnt_dt) && $rentRow->pymnt_dt !== '0000-00-00')
            ? date($dateFormat, strtotime($rentRow->pymnt_dt)) : 'N/A';

        $uniqueId = mysqli_real_escape_string($con, (string)($rentRow->unique_id ?? ''));
        $query2 = "SELECT id, rent_code, rent_emi_code, payment_date, day, month, year, emi_Status, tot_EMI_Value, emi_blnce, paid_Amount
                   FROM rent_emi_details
                   WHERE unique_id = '$uniqueId'
                   ORDER BY payment_date ASC, id ASC";
        $result2 = mysqli_query($con, $query2);

        $sl = 1;
        $ownerId = $rentRow->owner_id ?? '';
        $statusMap = [
            0 => 'Open',
            1 => 'Assigned',
            2 => 'Partially Requested',
            3 => 'Closed (Fully Requested)',
            4 => 'Partially Assigned'
        ];
        $sumAmount = 0.0;
        $sumInProcess = 0.0;
        $sumPaid = 0.0;
        $sumBalance = 0.0;
        $hasRows = ($result2 && mysqli_num_rows($result2) > 0);
        ?>
        <div class="table-responsive">
            <p class="mb-2">
                <span><strong>Rent Start Date:</strong> <?php echo htmlspecialchars($rentStartFmt); ?></span>&nbsp;&nbsp;&nbsp;&nbsp;
                <span><strong>Rent End Date:</strong> <?php echo htmlspecialchars($rentEndFmt); ?></span>&nbsp;&nbsp;&nbsp;&nbsp;
                <span><strong>Payment Start From:</strong> <?php echo htmlspecialchars($pymntFmt); ?></span>
            </p>
            <table class="table table-striped table-bordered table-hover">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>Sl No.</th>
                        <th>EMI Code</th>
                        <th>Due Date</th>
                        <th>Amount</th>
                        <th>In Process</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if ($hasRows) {
                    while ($row = mysqli_fetch_assoc($result2)) {
                        $emiId = (int)$row['id'];
                        $paymentDate = $row['day'] . '-' . $row['month'] . '-' . $row['year'];
                        $rentEmiCode = trim($row['rent_emi_code'] ?? '');
                        $displayEmiCode = ($rentEmiCode === '')
                            ? $row['rent_code'] . '_' . $row['day'] . '/' . $row['month'] . '/' . $row['year']
                            : $rentEmiCode;

                        $summary = [
                            'totalEmiValue' => (float)($row['tot_EMI_Value'] ?? 0),
                            'TotRntCodeWiseImpsAmnt' => 0.0,
                            'AssignApvAmountRnetEMi' => (float)($row['paid_Amount'] ?? 0),
                            'balanceamntRentEmiWise' => (float)($row['emi_blnce'] ?? 0)
                        ];

                        if ($ownerId !== '' && $rentEmiCode !== '') {
                            try {
                                $summary = getInvoiceAndJoAmountsCashWise($con, $ownerId, $rentEmiCode, $emiId, '', '');
                            } catch (Exception $e) {
                                // Keep fallback values from rent_emi_details on legacy/unlinked records
                            }
                        }

                        $sumAmount += (float)$summary['totalEmiValue'];
                        $sumInProcess += (float)$summary['TotRntCodeWiseImpsAmnt'];
                        $sumPaid += (float)$summary['AssignApvAmountRnetEMi'];
                        $sumBalance += (float)$summary['balanceamntRentEmiWise'];
                        ?>
                        <tr>
                            <td><?php echo $sl++; ?></td>
                            <td><?php echo htmlspecialchars($displayEmiCode); ?></td>
                            <td><?php echo htmlspecialchars($paymentDate); ?></td>
                            <td class="text-primary fw-bold"><?php echo number_format((float)$summary['totalEmiValue'], 2); ?></td>
                            <?php if ($ownerId !== '' && $rentEmiCode !== '') { ?>
                                <td class="text-warning fw-bold cursor-pointer view-breakdown-btn"
                                    data-owner="<?php echo htmlspecialchars($ownerId); ?>"
                                    data-emicode="<?php echo htmlspecialchars($rentEmiCode); ?>"
                                    data-emiid="<?php echo $emiId; ?>"
                                    data-editid=""
                                    style="text-decoration: underline; text-underline-offset: 3px; cursor: pointer;"
                                    title="Click to view breakdown">
                                    <?php echo number_format((float)$summary['TotRntCodeWiseImpsAmnt'], 2); ?>
                                </td>
                            <?php } else { ?>
                                <td class="text-warning fw-bold"><?php echo number_format((float)$summary['TotRntCodeWiseImpsAmnt'], 2); ?></td>
                            <?php } ?>
                            <td class="text-success"><?php echo number_format((float)$summary['AssignApvAmountRnetEMi'], 2); ?></td>
                            <td class="text-danger fw-bold"><?php echo number_format((float)$summary['balanceamntRentEmiWise'], 2); ?></td>
                            <td><?php echo htmlspecialchars($statusMap[$row['emi_Status']] ?? 'Unknown'); ?></td>
                        </tr>
                        <?php
                    }
                } else {
                    echo '<tr><td colspan="8" class="text-center text-muted">No EMI records found.</td></tr>';
                }
                ?>
                </tbody>
                <?php if ($hasRows) { ?>
                <tfoot>
                    <tr class="bg-light fw-bold">
                        <th colspan="3" class="text-right">Total</th>
                        <th class="text-primary"><?php echo number_format($sumAmount, 2); ?></th>
                        <th class="text-warning"><?php echo number_format($sumInProcess, 2); ?></th>
                        <th class="text-success"><?php echo number_format($sumPaid, 2); ?></th>
                        <th class="text-danger"><?php echo number_format($sumBalance, 2); ?></th>
                        <th></th>
                    </tr>
                </tfoot>
                <?php } ?>
            </table>
        </div>
        <?php
    }
}

if (!function_exists('renderRentApprovalTrailTable')) {
    function renderRentApprovalTrailTable($con, $parentId, $dateFormat = 'd-m-Y')
    {
        $parentIdInt = (int)$parentId;
        $historyQry = mysqli_query($con, "SELECT * FROM `rent_details_approval_history` WHERE `parent_id` = '$parentIdInt' ORDER BY `id` ASC");
        if (!$historyQry || mysqli_num_rows($historyQry) === 0) {
            echo '<p class="text-muted text-center">No approval trail records found.</p>';
            return;
        }
        ?>
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr class="bg-success">
                        <th style="width: 73px;" class="text-center">Sl.NO</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Message</th>
                        <th class="text-center">Approval Action By</th>
                        <th class="text-center">IP Address</th>
                        <th class="text-center">Trail Date and Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    while ($row = mysqli_fetch_object($historyQry)) {
                        $empName = '';
                        if (!empty($row->created_by)) {
                            $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '" . (int)$row->created_by . "'");
                            if ($employeeQuery && ($employee = mysqli_fetch_object($employeeQuery))) {
                                $empName = $employee->fullname;
                            }
                        }
                        $createdOn = (string)($row->created_at ?? '');
                        $parts = explode(' ', $createdOn);
                        $conDt = (!empty($createdOn) && $createdOn !== '0000-00-00 00:00:00')
                            ? date($dateFormat, strtotime($createdOn)) . (!empty($parts[1]) ? ' ' . $parts[1] : '')
                            : 'N/A';
                        ?>
                        <tr>
                            <td class="text-center"><?php echo $i++; ?></td>
                            <td class="text-center"><?php echo htmlspecialchars((string)$row->remark); ?></td>
                            <td class="text-center"><?php echo htmlspecialchars((string)$row->message); ?></td>
                            <td class="text-center"><?php echo htmlspecialchars((string)$empName); ?></td>
                            <td class="text-center"><?php echo htmlspecialchars((string)$row->ip_address); ?></td>
                            <td class="text-center"><?php echo htmlspecialchars($conDt); ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <?php
    }
}
