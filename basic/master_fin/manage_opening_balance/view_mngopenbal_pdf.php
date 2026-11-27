<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');
if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$query = isset($_GET['query']) ? urldecode($_GET['query']) : '';
$history = isset($_GET['history']) ? urldecode($_GET['history']) : '';

if (empty($query)) {
    die("Invalid input.");
}
if (empty($history)) {
    die("Invalid input.");
}
$statement = mysqli_query($con, $query);
$history_statement = mysqli_query($con, $history);
if (!$statement) {
    die("Error in query: " . mysqli_error($con));
}
if (!$history_statement) {
    die("Error in history query: " . mysqli_error($con));
}
$total_data = mysqli_num_rows($statement);
$mpdf = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');

header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h2 align="center">Opening Balance Details</h2>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
ob_start();
?>
<!-- <link rel="stylesheet" href="viewPdf_css.css"> -->
<style>
    h2 {
        color: darkred;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        border: 1px solid black;
        padding: 8px;
    }

    .color {
        background-color: #b0ccc9ff;
    }

    .bold {
        font-weight: bold;
    }

    #stat {
        padding: 10px 0 0 0;
    }
</style>
<div id="page_print">
    <div id="print_body">
        <div class="bold">Request Details :</div>
        <div class="full_page">
            <table border="1">
                <thead>
                    <tr class="color">
                        <th>Payment Request No.</th>
                        <th>Organisation</th>
                        <th>Project</th>
                        <th>Sub Project</th>
                        <th>Type/Head </th>
                        <th>Head Name</th>
                        <th>Amount Type</th>
                        <th>Request Amount</th>
                        <th>Request By</th>
                        <th>Created On</th>
                        <th>Status</th>
                        <th>Requested Amount (as per Indian currency )</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $row = mysqli_fetch_object($statement);
                    if ($row > 0) {
                        $opnbalfor = $row->opnbalfor;
                        $seltypname = $row->seltypname;
                        if ($seltypname == -1) $head_name = 'N/A';
                        $amt_type = $row->amt_type;
                        $opnbalamt = $row->opnbalamt;
                        $created_by = $row->fullname;
                        $org_name = $row->organisation;
                        $subtypenm = $row->subtypenm;
                        $pname = $row->pname;
                        $spname = $row->spname;
                        $req_no = $row->req_no;
                        $created_on =  date(getdateformat($con) . ' H:i:s', strtotime($row->created_on));

                        $table = 'fin_opening_balance_history';
                        $fieldname = 'parent_id';
                        $refid = $row->id;
                        $getfield = "remark";
                        $statuscol = 'status';
                        /* function to get status */
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

                        if ($opnbalfor == 1 || $opnbalfor == 73) { //Supplier
                            $gtsplrqr = mysqli_query($con, "SELECT `supplier_name` FROM `prj_supplier` WHERE `id`='$seltypname'");
                            $fchsplr = mysqli_fetch_object($gtsplrqr);
                            $head_name = $fchsplr->supplier_name;
                        } else if ($opnbalfor == 2) { //Vendor
                            $gtvndrqr = mysqli_query($con, "SELECT `vendor_name` FROM `prj_vendor` WHERE `id`='$seltypname'");
                            $fchvndr = mysqli_fetch_object($gtvndrqr);
                            $head_name = $fchvndr->vendor_name;
                        } else if ($opnbalfor == 3) { //Transporter
                            $gttrnsprtqr = mysqli_query($con, "SELECT `transport_name` FROM `prj_transport` WHERE `id`='$seltypname'");
                            $fchtrnsprt = mysqli_fetch_object($gttrnsprtqr);
                            $head_name .= $fchtrnsprt->transport_name;
                        } else if ($opnbalfor == 38 || $opnbalfor == 65 || $opnbalfor == 66 || $opnbalfor == 67 || $opnbalfor == 78) { //EMployee
                            $gtemp = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$seltypname'");
                            $fchemp = mysqli_fetch_object($gtemp);
                            $head_name .= $fchemp->fullname;
                        } else if ($opnbalfor == 11) { //Manufacture Debtors
                            $gtdbtr = mysqli_query($con, "SELECT `companynm` FROM `fin_customers` WHERE `id`='$seltypname'");
                            $fchbtr = mysqli_fetch_object($gtdbtr);
                            $head_name .= $fchbtr->companynm;
                        } else if ($opnbalfor == 10) { //GST
                            $gtgst = mysqli_query($con, "SELECT `gstslab`,`iotyp` FROM `fin_gst_slab` WHERE `id`='$seltypname'");
                            $fchgst = mysqli_fetch_object($gtgst);
                            $head_name .= $fchgst->gstslab . " ($fchgst->iotyp)";
                        }
                    ?>
                        <tr>
                            <td><?= $req_no; ?></td>
                            <td><?= $org_name; ?></td>
                            <td><?= $pname; ?></td>
                            <td><?= $spname; ?></td>
                            <td><?= $subtypenm; ?></td>
                            <td><?= $head_name; ?></td>
                            <td><?= $amt_type; ?></td>
                            <td><?= $opnbalamt; ?></td>
                            <td><?= $created_by; ?></td>
                            <td><?= $created_on; ?></td>
                            <td><?= $status; ?></td>
                            <td><?php $words = convertToIndianCurrency(abs($opnbalamt));
                                echo ucwords($words); ?>
                                Only.</td>
                        </tr>
                    <?php } else { ?>
                        <tr>
                            <td>No Records Found</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="bold" id="stat">Status Details :
            <div class="full_page">
                <table border="1">
                    <thead>
                        <tr class="color">
                            <th>Sl.NO</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Action By</th>
                            <th class="text-center">Message</th>
                            <th class="text-center">Trail Date and Time</th>
                            <th class="text-center">IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;
                        if (mysqli_num_rows($history_statement) > 0) {
                            while ($row = mysqli_fetch_object($history_statement)) { ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $row->remark; ?></td>
                                    <td><?php
                                        $apv_query = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id ='$row->approved_by'");
                                        $approved_by = mysqli_fetch_assoc($apv_query);
                                        echo htmlspecialchars($approved_by['fullname']);
                                        ?>
                                    </td>
                                    <td><?php echo $row->message; ?></td>
                                    <td><?php echo  date(getdateformat($con) . ' H:i:s', strtotime($row->created_on)); ?></td>
                                    <td><?php echo $row->ip_address; ?></td>
                                </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td>No Records Found</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Opening_Balance_Details_Report.pdf', 'D');
exit();
?>