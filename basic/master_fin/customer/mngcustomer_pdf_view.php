<?php
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');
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
                <?php
                $id = $_GET['id'];
                $sql_fetch = mysqli_query($con, "SELECT x.`id`, x.`prmcontnm`, x.`companynm`, x.`workph`, x.`gsttreat`, x.`gstin`, x.`created_by`, x.`created_on`, x.`cust_status`, x.`stage_no`, x.`status`, x.`cstmrtype`, x.`cusmail`, x.dsgntn, x.`dprtmnt`, x.website, x.`pan`, x.`tan`, x.`bilattn`, x.`bilcntry`, x.`biladd`, x.`bilcity`, x.`bilstate`, x.`bilzip`, x.`bilphone`, x.`bilfax`, x.`shpattn`, x.`shpcntry`, x.`shpadd`, x.`shpcity`, x.`shpstate`, x.`shpzip`, x.`shpphone`, x.`shpfax`, x.`gstin_attach`, x.`pan_attach`, y.fullname, z.sname,a.typenm,b.subtypenm FROM `fin_customers` x, `mstr_emp` y, `prj_state` z,fin_grouping_type a, fin_grouping_subtype b WHERE x.`created_by`=y.`id` AND x.`supplyplace`=z.`id` AND x.`status`='1' AND x.`group_type`=a.`id` AND x.`group_subtype`=b.`id` AND x.`id`=" . $id);
                $fetch = mysqli_fetch_object($sql_fetch);

                // Santoh Bank Details And Beneficiary Details
                if ($fetch->cust_status != 1) {
                    $show_bank_details = mysqli_query($con, "SELECT * FROM `creditor_bank_details` where parent_id='$id'");
                    $bank = mysqli_fetch_object($show_bank_details);
                } else {
                    $lnkwith = 'fin_customers';
                    $subtypeid = getSubtypeIds($con, $lnkwith);
                    $sql_bankfetch = mysqli_query($con, "SELECT * FROM fin_beneficiary_accuntdtls WHERE subtype IN (" . $subtypeid . ") AND beneficiary_nm = " . $fetch->dbtrId);
                    $bank = mysqli_fetch_object($sql_bankfetch);
                }
                // php End
                ?>
                <thead>
                    <tr>
                        <th colspan="11">SURYA INTERNATIONAL ENTERPRISE PRIVATE LIMITED</th>

                    </tr>
                    <tr>
                        <th colspan="11">CUSTOMER DETAILS</th>
                    </tr>
                    <tr>
                        <th colspan="11">DETAILS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Type</td>
                        <td>Sub Type</td>
                        <td>Customer Type</td>
                        <td>Primary Contact Name</td>
                        <td>Company Name</td>
                        <td>Customer Email ID</td>
                        <td>Customer Work Phone</td>
                        <td>Customer Mobile Number</td>
                        <td>Designation</td>
                        <td>Department</td>
                        <td>Website</td>
                    </tr>
                    <tr>
                        <td><?php echo $fetch->typenm; ?></td>
                        <td><?php echo $fetch->subtypenm; ?></td>
                        <td><?php echo $fetch->cstmrtype; ?></td>
                        <td><?php echo $fetch->prmcontnm; ?></td>
                        <td><?php echo $fetch->companynm; ?></td>
                        <td><?php echo $fetch->cusmail; ?></td>
                        <td><?php echo $fetch->workph; ?></td>
                        <td><?php echo $fetch->mobileno; ?></td>
                        <td><?php echo $fetch->dsgntn; ?></td>
                        <td><?php echo $fetch->dprtmnt; ?></td>
                        <td><?php echo $fetch->website; ?></td>
                    </tr>

                </tbody>
            </table>

            <table class="table table-bordered" style="width:100%" ;>
                <thead>
                    <tr>
                        <th colspan="9">OTHER DETAILS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>GST Treatment</td>
                        <td>GSTIN / UIN</td>
                        <td>PAN</td>
                        <td>TAN</td>
                        <td>Place Of Supply</td>
                        <td>Tax Preference</td>
                        <td>Exemption Reaso3(if mentioned)</td>
                        <td>GSTIN Attach</td>
                        <td>Pan Attach</td>
                    </tr>
                    <tr>
                        <td><?php echo $fetch->gsttreat; ?></td>
                        <td><?php echo $fetch->gstin; ?></td>
                        <td><?php echo $fetch->pan; ?></td>
                        <td><?php echo $fetch->tan; ?></td>
                        <td><?php echo $fetch->sname; ?></td>
                        <td><?php echo $fetch->taxprefer; ?></td>
                        <td><?php echo $fetch->exmrsn; ?></td>
                        <td><?php echo $fetch->gstin_attach; ?></td>
                        <td><?php echo $fetch->pan_attach; ?></td>
                    </tr>

                </tbody>
            </table>

            <table class="table table-bordered" style="width:100%" ;>
                <thead>
                    <tr>
                        <th colspan="16">ADDRESS</th>
                    </tr>

                    <tr>
                        <th colspan="8">BILLING ADDRESS</th>
                        <th colspan="8">SHIPPING ADDRESS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Attention</td>
                        <td>Country</td>
                        <td>Address</td>
                        <td>City</td>
                        <td>State</td>
                        <td>Zip Code</td>
                        <td>Phone</td>
                        <td>Fax</td>
                        <td>Attention</td>
                        <td>Country</td>
                        <td>Address</td>
                        <td>City</td>
                        <td>State</td>
                        <td>Zip Code</td>
                        <td>Phone</td>
                        <td>Fax</td>
                    </tr>
                    <tr>
                        <td><?php echo $fetch->bilattn; ?></td>
                        <td><?php echo $fetch->bilcntry; ?></td>
                        <td><?php echo $fetch->biladd; ?></td>
                        <td><?php echo $fetch->bilcity; ?></td>
                        <td><?php echo getStateName($con, $fetch->bilstate); ?></td>
                        <td><?php echo $fetch->bilzip; ?></td>
                        <td><?php echo $fetch->bilphone; ?></td>
                        <td><?php echo $fetch->bilfax; ?></td>
                        <td><?php echo $fetch->shpattn; ?></td>
                        <td><?php echo $fetch->shpcntry; ?></td>
                        <td><?php echo $fetch->shpadd; ?></td>
                        <td><?php echo $fetch->shpcity; ?></td>
                        <td><?php echo getStateName($con, $fetch->shpstate); ?></td>
                        <td><?php echo $fetch->shpzip; ?></td>
                        <td><?php echo $fetch->shpphone; ?></td>
                        <td><?php echo $fetch->shpfax; ?></td>

                    </tr>
                </tbody>
            </table>
                        <!-- Bank Details Santosh 18-09-2025  -->
            <table class="table table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th colspan="12"><?= ($fetch->cust_status != 1) ? 'Bank Details' : 'Beneficiary Details'; ?></th>
                    </tr>
                    <tr>
                        <th>Beneficiary Sub-type</th>
                        <th>Beneficiary Name</th>
                        <th>Account Type</th>
                        <th>Account Number</th>
                        <th>Bank Name</th>
                        <th>Branch Name</th>
                        <th><?= (!empty($bank->domtic_ifsc)) ? 'Domestic IFSC Code' : 'Swift Code'; ?></th>
                        <th><?= ($fetch->cust_status == 1) ? 'Bank Details Attachment' : 'Bank Details Attach'; ?></th>
                        <th><?= ($fetch->cust_status == 1) ? 'UPI Attachment' : 'Bhim Screenshot'; ?></th>
                        <th>Message</th>
                        <th>Created By</th>
                        <th>Created On</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= $fetch->subtypenm ?: 'Not Available'; ?></td>
                        <td><?= $fetch->companynm ?: 'Not Available'; ?></td>
                        <td><?= $bank->accunt_type ?? 'Not Available'; ?></td>
                        <td><?= $bank->account_no ?? 'Not Available'; ?></td>
                        <td><?= $bank->banknm ?? 'Not Available'; ?></td>
                        <td><?= $bank->branchnam ?? 'Not Available'; ?></td>
                        <td><?= !empty($bank->domtic_ifsc) ? $bank->domtic_ifsc : ($bank->swift_code ?? 'Not Available'); ?></td>

                        <td>
                            <?php if (!empty($bank->bnkdtls_attch)) { ?>
                                <img src="Bank_Attach/<?= $bank->bnkdtls_attch ?>" width="75" height="75" alt="Attachment">
                            <?php } else {
                                echo 'Not Available';
                            } ?>
                        </td>

                        <td>
                            <?php if (!empty($bank->bhimscrnshot_attch)) { ?>
                                <img src="Bank_Attach/<?= $bank->bhimscrnshot_attch ?>" width="75" height="75" alt="Attachment">
                            <?php } else {
                                echo 'Not Available';
                            } ?>
                        </td>

                        <td><?= $bank->reqmsg ?? 'Not Available'; ?></td>
                        <td><?= getAllemployeedetails($con, $bank->created_by) ?? 'Not Available'; ?></td>
                        <td><?= !empty($bank->creation_on) ? date('d-m-Y', strtotime($bank->creation_on)) : 'Not Available'; ?></td>
                    </tr>
                </tbody>
            </table>
            <!-- End -->

        </div>
    </div>
</div>
<?php
function getStateName($con, $stid)
{
    $splyqr = mysqli_query($con, "SELECT `id`,`sname` FROM `prj_state` WHERE `id`='$stid'");
    $fthst = mysqli_fetch_object($splyqr);
    return $fthst->sname;
}

$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); // By Jitendra
//echo $html;
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Po_No-' . $fetchp->po_no . '.pdf', 'I');
exit;
?>