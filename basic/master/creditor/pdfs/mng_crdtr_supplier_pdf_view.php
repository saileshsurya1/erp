<?php
require_once('../../../config.php');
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
                <?php
                $id = $_GET['id'];
                $sql_fetch = mysqli_query($con, "SELECT x.`id`, x.`contact_person`, x.`supplier_name`, x.`supplier_contact`, x.`gsttreat`,x.`created_by`, x.`created_on`, x.`sup_status`, x.`stage_no`, x.`status`,x.`group_subtype`, x.`supplyplace`, x.`bilstate`, x.`shpstate`, x.`cstmrtype`, x.`supplier_mail`, x.`dsgntn`, x.`dprtmnt`, x.`website`, x.`taxprefer`, x.`sup_tin_no`, x.`supplier_pan`, x.supplier_tan, x.`bilattn`, x.`bilcntry`, x.`supplier_address`, x.`bilcity`, x.`suplr_pincode`, x.`bilphone`, x.`bilfax`, x.`shpattn`, x.`shpcntry`, x.`shpadd`, x.`shpcity`, x.`shpzip`, x.`shpphone`, x.`shpfax`, x.`gstin_attach`, x.`pan_attach`, y.`typenm`, z.`subtypenm`, a.`sname` FROM `prj_supplier` x,`fin_grouping_type` y,`fin_grouping_subtype` z,`prj_state` a WHERE x.`group_type`=y.`id` AND x.`supplyplace`=a.`id` AND x.`group_subtype`= z.`id` AND x.`id`=" . $id);
                $fetch = mysqli_fetch_object($sql_fetch);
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
                        <td><?php echo $fetch->contact_person; ?></td>
                        <td><?php echo $fetch->supplier_name; ?></td>
                        <td><?php echo $fetch->supplier_mail; ?></td>
                        <td><?php echo $fetch->supplier_contact; ?></td>
                        <td><?php echo $fetch->supplier_altno; ?></td>
                        <td><?php echo $fetch->dsgntn; ?></td>
                        <td><?php echo $fetch->dprtmnt; ?></td>
                        <td><?php echo $fetch->website; ?></td>
                    </tr>

                </tbody>
            </table>

            <table class="table table-bordered" style="width:100%" ;>
                <thead>
                    <tr>
                        <th colspan="9">Other Details</th>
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
                        <td><?php echo $fetch->sup_tin_no; ?></td>
                        <td><?php echo $fetch->supplier_pan; ?></td>
                        <td><?php echo $fetch->supplier_tan; ?></td>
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
                        <td><?php echo $fetch->supplier_address; ?></td>
                        <td><?php echo $fetch->bilcity; ?></td>
                        <td><?php echo getStateName($con, $fetch->bilstate); ?></td>
                        <td><?php echo $fetch->suplr_pincode; ?></td>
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
            
        </div>
    </div>
</div>
<?php
function getStateName($con, $stid)
{
  $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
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