<?php
session_start();
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('../../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

$mpdf = new mPDF(
    'c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Calibri',    // default font family
    10,    // margin_left
    10,    // margin right
    10,    // margin top
    10,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L'
);  // L - landscape, P - portrait

//Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');
ob_start();


if (isset($_GET['query'])) {
    $query = $_GET['query'];
}
if (isset($_GET['id'])) {
    $id = $_GET['id'];
}
$res_qry = mysqli_query($con, $query);
$fetch = mysqli_fetch_object($res_qry);
?>

<div id="page_print">
    <div id="print_header"></div>
    <div id="print_body">
        <div class="full_page">
            <h2 align="center">VENDOR ASSESSMENT DETAILS</h2>
            <div class="form-row mt-1">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h3 class="fw-bolder text-primary text-center" style="color: #148c98;">GENERAL INFORMATION</h3>
                    <hr>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover w-100">
                        <tbody>
                            <tr>
                                <th>Request No. :</th>
                                <td><?= $fetch->uniq_id ?></td>
                                <th>Company Name :</th>
                                <td><?= $fetch->company_name ?></td>
                            </tr>
                            <tr>
                                <th>Company Type :</th>
                                <td><?= $fetch->company_type ?></td>
                                <th>Date of Incorporation :</th>
                                <td><?php echo date('d-m-Y', strtotime($fetch->incorporation_date)); ?></td>
                            </tr>
                            <tr>
                                <th>Contact Person :</th>
                                <td><?= $fetch->contact_person ?></td>
                                <th>Contact Number :</th>
                                <td><?= $fetch->contact_number ?></td>
                            </tr>
                            <tr>
                                <th>Email Address :</th>
                                <td><?= $fetch->email ?></td>
                                <th>Website :</th>
                                <td><?= $fetch->website ?></td>
                            </tr>
                            <tr>
                                <th>Contact Person Deg. :</th>
                                <td><?= $fetch->contact_person_deg ?></td>
                                <th>Adhar Number (Contact Person) :</th>
                                <td><?= $fetch->adhar_number ?></td>
                            </tr>
                            <tr>
                                <th>PAN No (Contact Person) :</th>
                                <td><?= $fetch->contact_pan ?></td>
                                <th>Company Address :</th>
                                <td><?= $fetch->company_address ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h3 class="fw-bolder text-primary text-center" style="color: #148c98;">BUSINESS CREDENTIALS</h3>
                    <hr>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover w-100">
                        <tbody>
                            <tr>
                                <th>Registration Number :</th>
                                <td><?= $fetch->registration_number ?></td>
                                <th>TAX ID/VAT Number :</th>
                                <td><?= $fetch->tax_id ?></td>
                            </tr>
                            <tr>
                                <th>Certifications (e.g., ISO, OSHA) :</th>
                                <td><?= $fetch->certifications ?></td>
                                <th>Industry Membership :</th>
                                <td><?= $fetch->industry_membership ?></td>
                            </tr>
                            <tr>
                                <th>Contractor License Number :</th>
                                <td><?= $fetch->contractor_license_number ?></td>
                                <th>PAN Number :</th>
                                <td><?= $fetch->pan_no ?></td>
                            </tr>
                            <tr>
                                <th>GST Number :</th>
                                <td><?= $fetch->gst_no ?></td>
                                <th></th>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>

                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h3 class="fw-bolder text-primary text-center" style="color: #148c98;">FINANCIAL STABILITY</h3>
                    <hr>
                </div>
                <div class="table-responsive">

                    <table class="table table-striped table-bordered table-hover w-100">
                        <tbody>
                            <tr>
                                <th>Annual Revenue :</th>
                                <td><?= $fetch->annual_revenue ?></td>
                                <th>Working Capital :</th>
                                <td><?= $fetch->working_capital ?></td>
                            </tr>
                            <tr>
                                <th>Bank References :</th>
                                <td><?= $fetch->bank_references ?></td>
                                <th>CIBIL Score :</th>
                                <td><?= $fetch->cibil_score ?></td>
                            </tr>
                            <tr>
                                <th>Financial Statements (Minimum Last Six Months) :</th>
                                <td colspan="3">
                                    <a href="fin_attach/<?= $fetch->financial_statements ?>"
                                        class="fw-bolder text-success" target="_blank">
                                        <?= $fetch->financial_statements ?>
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h3 class="fw-bolder text-primary text-center" style="color: #148c98;">EXPERIENCE AND CAPABILITY</h3>
                    <hr>
                </div>
                <div class="table-responsive">

                    <table class="table table-striped table-bordered table-hover w-100">
                        <tbody>
                            <tr>
                                <th>Years in Business :</th>
                                <td><?= htmlspecialchars($fetch->years_in_business) ?></td>
                                <th>Previous Clients :</th>
                                <td><?= htmlspecialchars($fetch->previous_clients) ?></td>
                            </tr>
                            <tr>
                                <th>Previous Projects :</th>
                                <td><?= htmlspecialchars($fetch->previous_projects) ?></td>
                                <th>No. Of Work Orders (Last 1 year)</th>
                                <td><?= htmlspecialchars($fetch->work_orders_last_year) ?></td>
                            </tr>
                            <tr>
                                <th>Total Work Order Value :</th>
                                <td><?= htmlspecialchars($fetch->total_work_order_value) ?></td>
                                <th>Largest Work Order Value :</th>
                                <td><?= htmlspecialchars($fetch->largest_work_order_value) ?></td>
                            </tr>
                            <tr>
                                <th>No of Work Completed on Time :</th>
                                <td><?= htmlspecialchars($fetch->work_completed_on_time) ?></td>
                                <th>Geographic Service Area :</th>
                                <td><?= htmlspecialchars($fetch->geographic_service_area) ?></td>
                            </tr>
                            <tr>
                                <th>Total Manpower :</th>
                                <td><?= htmlspecialchars($fetch->total_manpower) ?></td>
                                <th>Manpower Details</th>
                                <td><?= htmlspecialchars($fetch->manpower_details) ?></td>
                            </tr>
                            <tr>
                                <th>Core Competencies (Describe the main services or products offered) :</th>
                                <td colspan="3"><?= htmlspecialchars($fetch->core_competencies) ?></td>
                            </tr>
                            <tr>
                                <th>Equipment Details :</th>
                                <td colspan="3"><?= htmlspecialchars($fetch->equipment_details) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>


                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h3 class="fw-bolder text-primary text-center" style="color: #148c98;">REFERENCES</h3>
                    <hr>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Client Reference</th>
                                <th>Name</th>
                                <th>Contact Info</th>
                                <th>Relationship</th>
                                <th>Project Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $ref_fetch = mysqli_query($con, "SELECT * FROM pur_vendor_assessment_references WHERE main_ref_id = '$id'");
                            while ($res = mysqli_fetch_assoc($ref_fetch)) {
                                $client_name = $res["client_name"];
                                $client_info = $res["client_info"];
                                $client_relationship = $res["client_relationship"];
                                $project_details = $res["project_details"];
                            ?>
                                <tr>
                                    <td>
                                        <span><?= $i++ ?></span>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($client_name); ?>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($client_info); ?>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($client_relationship); ?>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($project_details); ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h3 class="fw-bolder text-primary text-center" style="color: #148c98;">ADDITIONAL INFORMATION</h3>
                    <hr>
                </div>
                <table class="table table-bordered">
                    <tr>
                        <th>Unique Selling Points :</th>
                        <td><?php echo $fetch->unique_selling_points; ?></td>
                    </tr>
                    <tr>
                        <th>Any Legal or Disciplinary Issues :</th>
                        <td><?php echo $fetch->legal_disciplinary_issues; ?></td>
                    </tr>
                    <tr>
                        <th>Date of Assessment :</th>
                        <td class="fw-bolder text-primary" style="color: #148c98;">
                            <?php echo date('d-m-Y', strtotime($fetch->assessment_date)); ?>
                        </td>

                        <th>Vendor Signature :</th>
                        <td>
                            <a href="sign_attach/<?= $fetch->vendor_signature ?>" class="fw-bolder text-success" target="_blank">
                                <?= $fetch->vendor_signature ?>
                            </a>
                        </td>
                        <th>Message :</th>
                        <td class="fw-bolder text-primary" style="color: #148c98;">
                            <?php echo $fetch->message; ?>
                        </td>
                    </tr>
                </table>

            </div>
        </div>
    </div>
</div>

<?php
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$stylesheet = '<style>
table {
        border-collapse: collapse;
        width: 100%;
    }
    tr {
        border: 1px solid black;

        text-align: right;
    }
    th {
        background-color: #bce8f1;
    }
</style>';

$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('vendor_assessment_report.pdf', 'D');
exit;
?>