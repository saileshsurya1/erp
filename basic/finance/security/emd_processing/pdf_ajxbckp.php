<?php
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');
$mpdf = new mPDF(
    'c',    // mode - default ''
    '',    // format - A4, for example, default ''
    9,     // font size - default 0
    'Calibri',    // default font family
    15,    // margin_left
    15,    // margin right
    16,    // margin top
    16,    // margin bottom
    9,     // margin header
    9,     // margin footer
    'P'
);  // L - landscape, P - portrait
ob_start();
?>
<style>
    .mt-1 {
        margin-top: 5px !important;
    }

    table {
        border-collapse: collapse;
    }

    table,
    td,
    th {
        border: 1px solid black;
    }

    td,
    th {
        padding: 5px;
    }
</style>
<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table class="table table-bordered" style="width:100%" ;>

                <thead>
                    <tr>
                        <th colspan="13">SURYA INTERNATIONAL ENTERPRISE PRIVATE LIMITED</th>
                    </tr>
                    <tr>
                        <th colspan="13">ALL EMD</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th class="text-center" id="sl_no">Sl No.</th>
                        <th class="text-center" id="emd_id">EMD ID</th>
                        <th class="text-center" id="orgntn">Organisation</th>
                        <th class="text-center" id="emd_date">Prepared Date</th>
                        <th class="text-center" id="emd_date">Date</th>
                        <th class="text-center" id="emd_amount">Amount</th>
                        <th class="text-center" id="emd_tndrno">Tender No</th>
                        <th class="text-center" id="emd_state">State</th>
                        <th class="text-center" id="fullnme">Prepared By</th>
                        <th class="text-center" id="dprtmnt">Department</th>
                        <th class="text-center" id="status">Status</th>
                        <th class="text-center" id="status_details">Status Details</th>
                    </tr>
                    <?php
                    $query = $_POST['query'];
                    $pageName = $_POST['pageName'];
                    $emd_type = $_POST['emd_type'];
                    $_SESSION['emd_type'] = $emd_type;
                    $_SESSION['pgNum'] = $page;
                    $statement = mysqli_query($con, $query);
                    $total_data = mysqli_num_rows($statement);
                    $data = "";

                    if ($pageName == "mngemd") {
                        $url = "finance/security/emd_processing/allemd.php";
                        $menuid = getMenuById($con, $url);

                        if ($total_data > 0) {
                            $i = 1;

                            while ($fetch = mysqli_fetch_object($statement)) {
                                $stat = $fetch->status;
                                $stage_no = $fetch->stage_no;
                                $dt1 = $fetch->emdpreprd_dt;
                                $datefomat = getdateformat($con);
                                $dts = date($datefomat, strtotime($dt1));
                                $table = "fin_emd_enquiry_msgs";
                                $fieldname = "emd_id";
                                $refid = $fetch->id;
                                $refcolmn = "check_status";
                                $empid = $fetch->created_by;
                                $deptid = getdeptid($con, $empid);
                                $project_id = '';
                                $subproj_id = '';
                                $request_amount = '';
                                $approver_array = [];
                                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                                $approver_array[] = $employeeid;

                                if ($stat == 0) {
                                    $status = 'Request Raised';
                                    $color = 'color:orange';
                                } else {
                                    $getfield = "remarks";
                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                    $color = 'color:green';
                                }
                                if ($stat == 0 || $stat == 2) {
                                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                                    $color1 = 'color:Red';
                                } else {
                                    $data = statuswithother($con, 'fin_emd_enquiry_msgs', 'emd_id', $fetch->id, $stat, 'created_by');
                                    $color1 = 'color:Green';
                                }

                                $slctapnd = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE `emd_id`='$fetch->id'");
                                $fetchbgap = mysqli_fetch_object($slctapnd);

                                if ($fetchbgap->secrytpe == 'FD') {
                                    $getdpr = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fetchbgap->docno_emd'");
                                    $getnmdprts = mysqli_fetch_object($getdpr);
                                    $accno = $getnmdprts->fd_no;
                                } elseif ($fetchbgap->secrytpe == 'BG') {
                                    $getdpr = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id`='$fetchbgap->docno_emd'");
                                    $getnmdprts = mysqli_fetch_object($getdpr);
                                    $accno = $getnmdprts->bgdoc_no;
                                } elseif ($fetchbgap->secrytpe == 'DD') {
                                    $getdpr = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$fetchbgap->docno_emd'");
                                    $getnmdprts = mysqli_fetch_object($getdpr);
                                    $accno = $getnmdprts->dd_no;
                                } else {
                                    $accno = $fetchbgap->docno_emd;
                                }

                                $ammount = $fetchbgap->amtfd_emd;
                                if ($fetchbgap->secrytpe == 'FD') {
                                    $usedammount = $fetchbgap->fdamt_usdg;
                                } else {
                                    $usedammount = $ammount;
                                }

                                if ($fetchbgap->secrytpe == 'FD') {
                                    $amount_remain = $fetchbgap->ramtfd_emd;
                                } else {
                                    $amount_remain = '0.00';
                                }
                    ?>
                                <tr>
                                    <?php if ($emd_type == 'pending') {
                                        $approver_values = explode(',', $approver_array[0]);
                                        if (in_array($sessionid, $approver_values)) { ?>
                                            <td class="text-center"><?php echo $i; ?></td>
                                            <td class="text-center"><?php echo (!empty("EMD" . $fetch->id) ? "EMD" . $fetch->id : 'Not Available'); ?></td>
                                            <td class="text-center"><?php echo (!empty($fetch->orgn) ? $fetch->orgn : 'Not Available'); ?></td>
                                            <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                                            <td class="text-center"><?php echo (!empty($fetch->emd_amnt) ? $fetch->emd_amnt : 'Not Available'); ?></td>
                                            <td class="text-center"><?php echo (!empty($fetch->tndrnm) ? $fetch->tndrnm : 'Not Available'); ?></td>
                                            <td class="text-center"><?php echo (!empty($fetch->stte) ? $fetch->stte : 'Not Available'); ?></td>
                                            <td class="text-center"><?php echo (!empty($fetch->raiser) ? $fetch->raiser : 'Not Available'); ?></td>
                                            <td class="text-center"><?php echo (!empty($fetch->dptmnt) ? $fetch->dptmnt : 'Not Available'); ?></td>
                                            <td class="text-center">
                                                <span style="<?php echo $color1; ?>"><?php echo $data; ?></span>
                                            </td>
                                            <td class="text-center"></td>
                                        <?php $i++;
                                        }
                                    } else { ?>
                                        <td class="text-center"><?php echo $i; ?></td>
                                        <td class="text-center"><?php echo (!empty("EMD" . $fetch->id) ? "EMD" . $fetch->id : 'Not Available'); ?></td>
                                        <td class="text-center"><?php echo (!empty($fetch->orgn) ? $fetch->orgn : 'Not Available'); ?></td>
                                        <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                                        <td class="text-center"><?php echo (!empty($fetch->emd_amnt) ? $fetch->emd_amnt : 'Not Available'); ?></td>
                                        <td class="text-center"><?php echo (!empty($fetch->tndrnm) ? $fetch->tndrnm : 'Not Available'); ?></td>
                                        <td class="text-center"><?php echo (!empty($fetch->stte) ? $fetch->stte : 'Not Available'); ?></td>
                                        <td class="text-center"><?php echo (!empty($fetch->raiser) ? $fetch->raiser : 'Not Available'); ?></td>
                                        <td class="text-center"><?php echo (!empty($fetch->dptmnt) ? $fetch->dptmnt : 'Not Available'); ?></td>
                                        <td class="text-center">
                                            <span style="<?php echo $color1; ?>"><?php echo $data; ?></span>
                                        </td>
                                        <td class="text-center"></td>

                                    <?php $i++;
                                    }
                                    ?>
                                </tr>

                    <?php
                            }
                        }
                    }
                    ?>

            </table>
        </div>
    </div>
</div>
<?php

$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); //
//echo $html;
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Po_No-' . $fetchp->po_no . '.pdf', 'D');
exit;
?>