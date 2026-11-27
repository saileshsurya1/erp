<?php
session_start();
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('../../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

    $mpdf = new mPDF('c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Calibri',    // default font family
    10,    // margin_left
    10,    // margin right
    10,    // margin top
    10,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L');  // L - landscape, P - portrait

    //Set a simple Footer including the page number
    $mpdf->setFooter('{PAGENO}');
    ob_start();
?>

    <div id="page_print">
        <div id="print_header"></div>
            <div id="print_body">
            <div class="full_page">
                <h2 align="center">VENDOR ASSESSMENT DETAILS LIST</h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                    <tr bgcolor="#bce8f1;">
                        <th>Sl No</th>
                        <th>Company Name</th>
                        <th>Company Type</th>
                        <th>Incorporation Date</th>
                        <th>Contact Person</th>
                        <th>Contact Number</th>
                        <th>Email</th>
                        <th>Website</th>
                        <th>Contact Person Deg.</th>
                        <th>Adhar Number</th>
                        <th>Contact Pan</th>
                        <th>Company Address</th>
                        <th>Registration Number</th>
                        <th>Tax ID</th>
                        <th>Certifications</th>
                        <th>Industry Membership</th>
                        <!-- <th>Contractor License Number</th>
                        <th>PAN Number</th>
                        <th>GST Number</th>
                        <th>Annual Revenue</th>
                        <th>Working Capital</th>
                        <th>Bank References</th>
                        <th>Financial Statements</th>
                        <th>CIBIL Score</th>
                        <th>Years in Business</th>
                        <th>Previous Clients</th>
                        <th>Previous Projects</th>
                        <th>Work Orders Last Year</th>
                        <th>Total Work Order Value</th>
                        <th>Largest Work Order Value</th>
                        <th>Work Completed On Time</th>
                        <th>Core Competencies</th>
                        <th>Geographic Service Area</th>
                        <th>Total Manpower</th>
                        <th>Manpower Details</th>
                        <th>Equipment Details</th>
                        <th>Unique Selling Points</th>
                        <th>Legal/Disciplinary Issues</th>
                        <th>Assessment Date</th>
                        <th>Vendor Signature</th>-->
                        <th>Created By</th>
                        <th>Created On</th>
                        <th>Status Details</th>
                        <th>Status</th>
                    </tr>

                    </thead>
                    <tbody>
                        <?php
                            if(isset($_GET['query'])){
                                $query = $_GET['query'];
                            }
                            if(isset($_GET['tab'])){
                                $tab = $_GET['tab'];
                            }

                                $newfrmDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
                                $newtoDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
                                $newincorporation_date = isset($_GET['incorporationDate']) ? $_GET['incorporationDate'] : '';
                                $searchcomp_name = isset($_GET['searchcomp_name']) ? $_GET['searchcomp_name'] : '';
                                $searchcomp_type = isset($_GET['searchcomp_type']) ? $_GET['searchcomp_type'] : '';
                                $searchcont_no = isset($_GET['searchcont_no']) ? $_GET['searchcont_no'] : '';
                                $creator = isset($_GET['creator']) ? $_GET['creator'] : '';
                                $searchweb = isset($_GET['searchweb']) ? $_GET['searchweb'] : '';
                                $dd_status = isset($_GET['dd_status']) ? $_GET['dd_status'] : '';
                                $search_input_all = isset($_GET['search_input_all']) ? $_GET['search_input_all'] : '';
                
                                if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
                                    $query .= " AND date(x.`created_on`) BETWEEN '$newfrmDate' AND '$newtoDate'";
                                } else if ($newfrmDate !== 'null') {
                                    $query .= " AND x.`created_on` LIKE '%$newfrmDate%'";
                                } else if ($newtoDate !== 'null') {
                                    $query .= " AND x.`created_on` LIKE '%$newtoDate%'";
                                }
                                
                                if ($newincorporation_date !== 'null') {
                                    $query .= " AND x.`incorporation_date` LIKE '%$newincorporation_date%'";
                                }
                                
                                if ($searchcomp_name != '') {
                                    $query .= " AND x.`company_name`='$searchcomp_name'";
                                }
                                
                                if ($searchcomp_type != '') {
                                    $query .= " AND x.`company_type`='$searchcomp_type'";
                                }
                                
                                if ($searchcont_no != '') {
                                    $query .= " AND x.`contact_number`='$searchcont_no'";
                                }
                                
                                if ($creator != '') {
                                    $query .= " AND x.`created_by`='$creator'";
                                }
                                
                                if ($searchweb != '') {
                                    $query .= " AND x.`website`='$searchweb'";
                                }
                                
                                if ($dd_status) {
                                    if ($dd_status == 'pending') {
                                        $query .= " AND (x.`approval_status`='0' OR x.`approval_status`='2')";
                                    }
                                    if ($dd_status == '01') {
                                        $query .= " AND (x.`approval_status`='1')";
                                    }
                                    if ($dd_status == '03') {
                                        $query .= " AND (x.`approval_status`='3')";
                                    }
                                    if ($dd_status == '04') {
                                        $query .= " AND (x.`approval_status`='4')";
                                    }
                                    if ($dd_status == '06') {
                                        $query .= " AND (x.`approval_status`='6')";
                                    }
                                }
                                
                                if ($search_input_all != '') {
                                    $query .= " AND (x.`company_name` LIKE '%" . $search_input_all . "%' OR x.`company_type` LIKE '%" . $search_input_all . "%' OR DATE_FORMAT(x.`incorporation_date`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR DATE_FORMAT(x.`created_on`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR m.`fullname` LIKE '%" . $search_input_all . "%' OR x.`contact_number` LIKE '%" . $search_input_all . "%' OR x.`website` LIKE '%" . $search_input_all . "%')";
                                }
                                
                                $sortby = " ORDER BY x.`created_on` DESC";
                                $query .= $sortby;
                                $result = mysqli_query($con,$query);
                            $i=1;
                            while ($fetch = mysqli_fetch_object($result))
                            {
                                // echo '<pre>';print_r($fetch);
                                $slno = $i++;
                                $url = "purchase/panel/vendor_assessment/pending_vendor_assessments.php";
                                $menuid = getMenuById($con, $url);
                                $stat = $fetch->approval_status;
                                $stage_no = $fetch->approval_stage;
                                $table = "pur_vendor_assessments_history";
                                $fieldname = "vendor_main_id";
                                $refid = $fetch->mid;
                                $refcolmn = "approve_status";
                                $getfield = "stage_remark";
                                $empid = $fetch->created_by;
                                $deptid = getdeptid($con, $empid);
                                $approver_array = array();
                                $project_id = $subproj_id = $request_amount = '';
                                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                                $approver_array[] = $employeeid;
                                //for status...
                                if ($stat == '0') {
                                    $status = 'Raised';
                                } else {
                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                }
                                //for stage...
                                if ($stat == '0' || $stat == '2') {
                                    $stage = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                } else {
                                    $stage = statuswithother($con, $table, $fieldname, $refid, $stat, 'action_by');
                                }
                                //for data fetching...
                                $company_name = $fetch->company_name;
                                $company_type = $fetch->company_type;
                                $incorporation_date = date('d-m-Y', strtotime($fetch->incorporation_date));
                                $contact_person = $fetch->contact_person;
                                $contact_number = $fetch->contact_number;
                                $email = $fetch->email;
                                $website = $fetch->website;
                                $contact_person_deg = $fetch->contact_person_deg;
                                $adhar_number = $fetch->adhar_number;
                                $contact_pan = $fetch->contact_pan;
                                $company_address = $fetch->company_address;
                                $registration_number = $fetch->registration_number;
                                $tax_id = $fetch->tax_id;
                                $certifications = $fetch->certifications;
                                $industry_membership = $fetch->industry_membership;
                                // $contractor_license_number = $fetch->contractor_license_number;
                                // $pan_no = $fetch->pan_no;
                                // $gst_no = $fetch->gst_no;
                                // $annual_revenue = $fetch->annual_revenue;
                                // $working_capital = $fetch->working_capital;
                                // $bank_references = $fetch->bank_references;
                                // $financial_statements = $fetch->financial_statements;
                                // $cibil_score = $fetch->cibil_score;
                                // $years_in_business = $fetch->years_in_business;
                                // $previous_clients = $fetch->previous_clients;
                                // $previous_projects = $fetch->previous_projects;
                                // $work_orders_last_year = $fetch->work_orders_last_year;
                                // $total_work_order_value = $fetch->total_work_order_value;
                                // $largest_work_order_value = $fetch->largest_work_order_value;
                                // $work_completed_on_time = $fetch->work_completed_on_time;
                                // $core_competencies = $fetch->core_competencies;
                                // $geographic_service_area = $fetch->geographic_service_area;
                                // $total_manpower = $fetch->total_manpower;
                                // $manpower_details = $fetch->manpower_details;
                                // $equipment_details = $fetch->equipment_details;
                                // $unique_selling_points = $fetch->unique_selling_points;
                                // $legal_disciplinary_issues = $fetch->legal_disciplinary_issues;
                                // $assessment_date = $fetch->assessment_date;
                                // $vendor_signature = $fetch->vendor_signature;
                                $emp_name = $fetch->fullname;
                                $created_on = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
                                if ($tab == 'pending_tab'){
                                    $approver_values = explode(',', $approver_array[0]);
                                    if (in_array($sessionid, $approver_values) ) { ?>
                                        <tr>
                                            <td><?php echo $slno; ?></td>
                                            <td><?php echo $company_name; ?></td>
                                            <td><?php echo $company_type; ?></td>
                                            <td><?php echo $incorporation_date; ?></td>
                                            <td><?php echo $contact_person; ?></td>
                                            <td><?php echo $contact_number; ?></td>
                                            <td><?php echo $email; ?></td>
                                            <td><?php echo $website; ?></td>
                                            <td><?php echo $contact_person_deg; ?></td>
                                            <td><?php echo $adhar_number; ?></td>
                                            <td><?php echo $contact_pan; ?></td>
                                            <td><?php echo $company_address; ?></td>
                                            <td><?php echo $registration_number; ?></td>
                                            <td><?php echo $tax_id; ?></td>
                                            <td><?php echo $certifications; ?></td>
                                            <td><?php echo $industry_membership; ?></td>
                                            <!-- <td><?php echo $contractor_license_number; ?></td>
                                            <td><?php echo $pan_no; ?></td>
                                            <td><?php echo $gst_no; ?></td>
                                            <td><?php echo $annual_revenue; ?></td>
                                            <td><?php echo $working_capital; ?></td>
                                            <td><?php echo $bank_references; ?></td>
                                            <td><?php echo $financial_statements; ?></td>
                                            <td><?php echo $cibil_score; ?></td>
                                            <td><?php echo $years_in_business; ?></td>
                                            <td><?php echo $previous_clients; ?></td>
                                            <td><?php echo $previous_projects; ?></td>
                                            <td><?php echo $work_orders_last_year; ?></td>
                                            <td><?php echo $total_work_order_value; ?></td>
                                            <td><?php echo $largest_work_order_value; ?></td>
                                            <td><?php echo $work_completed_on_time; ?></td>
                                            <td><?php echo $core_competencies; ?></td>
                                            <td><?php echo $geographic_service_area; ?></td>
                                            <td><?php echo $total_manpower; ?></td>
                                            <td><?php echo $manpower_details; ?></td>
                                            <td><?php echo $equipment_details; ?></td>
                                            <td><?php echo $unique_selling_points; ?></td>
                                            <td><?php echo $legal_disciplinary_issues; ?></td>
                                            <td><?php echo $assessment_date; ?></td>
                                            <td><?php echo $vendor_signature; ?></td> -->
                                            <td><?php echo $emp_name; ?></td>
                                            <td><?php echo $created_on; ?></td>
                                            <td><?php echo $stage; ?></td>
                                            <td><?php echo $status; ?></td>
                                        </tr>
                                <?php } } else { ?>
                                        <tr>
                                            <td><?php echo $slno; ?></td>
                                            <td><?php echo $company_name; ?></td>
                                            <td><?php echo $company_type; ?></td>
                                            <td><?php echo $incorporation_date; ?></td>
                                            <td><?php echo $contact_person; ?></td>
                                            <td><?php echo $contact_number; ?></td>
                                            <td><?php echo $email; ?></td>
                                            <td><?php echo $website; ?></td>
                                            <td><?php echo $contact_person_deg; ?></td>
                                            <td><?php echo $adhar_number; ?></td>
                                            <td><?php echo $contact_pan; ?></td>
                                            <td><?php echo $company_address; ?></td>
                                            <td><?php echo $registration_number; ?></td>
                                            <td><?php echo $tax_id; ?></td>
                                            <td><?php echo $certifications; ?></td>
                                            <td><?php echo $industry_membership; ?></td>
                                            <!-- <td><?php echo $contractor_license_number; ?></td>
                                            <td><?php echo $pan_no; ?></td>
                                            <td><?php echo $gst_no; ?></td>
                                            <td><?php echo $annual_revenue; ?></td>
                                            <td><?php echo $working_capital; ?></td>
                                            <td><?php echo $bank_references; ?></td>
                                            <td><?php echo $financial_statements; ?></td>
                                            <td><?php echo $cibil_score; ?></td>
                                            <td><?php echo $years_in_business; ?></td>
                                            <td><?php echo $previous_clients; ?></td>
                                            <td><?php echo $previous_projects; ?></td>
                                            <td><?php echo $work_orders_last_year; ?></td>
                                            <td><?php echo $total_work_order_value; ?></td>
                                            <td><?php echo $largest_work_order_value; ?></td>
                                            <td><?php echo $work_completed_on_time; ?></td>
                                            <td><?php echo $core_competencies; ?></td>
                                            <td><?php echo $geographic_service_area; ?></td>
                                            <td><?php echo $total_manpower; ?></td>
                                            <td><?php echo $manpower_details; ?></td>
                                            <td><?php echo $equipment_details; ?></td>
                                            <td><?php echo $unique_selling_points; ?></td>
                                            <td><?php echo $legal_disciplinary_issues; ?></td>
                                            <td><?php echo $assessment_date; ?></td>
                                            <td><?php echo $vendor_signature; ?></td> -->
                                            <td><?php echo $emp_name; ?></td>
                                            <td><?php echo $created_on; ?></td>
                                            <td><?php echo $stage; ?></td>
                                            <td><?php echo $status; ?></td>
                                        </tr>
                                    <?php
                                    }            
                                } 
                        ?>
                    </tbody>
                </table>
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
    th, td {
        border: 1px solid black;

        text-align: left;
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
