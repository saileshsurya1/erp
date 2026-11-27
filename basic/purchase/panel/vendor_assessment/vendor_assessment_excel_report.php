<?php
    $filename = "vendor_assessment_report.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=".$filename);
    header("Content-Type: application/csv");
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        if(isset($_GET['query'])){
            $query = $_GET['query'];
        }
        if(isset($_GET['tab'])){
            $tab = $_GET['tab'];
        }
            $file = fopen($filename, "w");
            if(isset($_GET['action'])){
                $lineData = array("Sl No", "Company Name", "Company Type", "Incorporation Date", "Contact Person", "Contact Number", "Email", "Website", "Contact Person Deg.", "Adhar Number", "Contact Pan", "Company Address", "Registration Number", "Tax ID", "Certifications", "Industry Membership", "Contractor License Number", "PAN Number", "GST Number", "Annual Revenue", "Working Capital", "Bank References", "Financial Statements", "CIBIL Score", "Years in Business", "Previous Clients", "Previous Projects", "Work Orders Last Year", "Total Work Order Value", "Largest Work Order Value", "Work Completed On Time", "Core Competencies", "Geographic Service Area", "Total Manpower", "Manpower Details", "Equipment Details", "Unique Selling Points", "Legal/Disciplinary Issues", "Assessment Date", "Vendor Signature", "Created By", "Created On", "Status Details", "Status");

            } else {
                $lineData = array("Sl No", "Company Name", "Company Type", "Incorporation Date", "Contact Person", "Contact Number", "Email", "Website", "Contact Person Deg.", "Adhar Number", "Contact Pan", "Company Address", "Registration Number", "Tax ID", "Certifications", "Industry Membership", "Created By", "Created On", "Status Details", "Status");

            }
            fputcsv($file, $lineData);

            if(isset($_GET['action'])){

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
                    $query .= " AND x.`created_on` BETWEEN '$newfrmDate' AND '$newtoDate'";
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
                // echo $query;exit;
                $result = mysqli_query($con,$query);
            } else {
                $newquery =  $query ." ORDER BY x.`created_on` DESC";
                $result = mysqli_query($con,$newquery);
            }
            $i=1;
            while ($fetch = mysqli_fetch_object($result))
            {
                $slno = $i;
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
                $contractor_license_number = $fetch->contractor_license_number;
                $pan_no = $fetch->pan_no;
                $gst_no = $fetch->gst_no;
                $annual_revenue = $fetch->annual_revenue;
                $working_capital = $fetch->working_capital;
                $bank_references = $fetch->bank_references;
                $financial_statements = $fetch->financial_statements;
                $cibil_score = $fetch->cibil_score;
                $years_in_business = $fetch->years_in_business;
                $previous_clients = $fetch->previous_clients;
                $previous_projects = $fetch->previous_projects;
                $work_orders_last_year = $fetch->work_orders_last_year;
                $total_work_order_value = $fetch->total_work_order_value;
                $largest_work_order_value = $fetch->largest_work_order_value;
                $work_completed_on_time = $fetch->work_completed_on_time;
                $core_competencies = $fetch->core_competencies;
                $geographic_service_area = $fetch->geographic_service_area;
                $total_manpower = $fetch->total_manpower;
                $manpower_details = $fetch->manpower_details;
                $equipment_details = $fetch->equipment_details;
                $unique_selling_points = $fetch->unique_selling_points;
                $legal_disciplinary_issues = $fetch->legal_disciplinary_issues;
                $assessment_date = $fetch->assessment_date;
                $vendor_signature = $fetch->vendor_signature;
                $emp_name = $fetch->fullname;
                $created_on = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
                if ($tab == 'pending_tab'){
                    $approver_values = explode(',', $approver_array[0]);
                    if (in_array($sessionid, $approver_values) ) {
                        if(isset($_GET['action'])){
                            $lineData = array($slno, $company_name, $company_type, $incorporation_date, $contact_person, $contact_number, $email,$website, $contact_person_deg,$adhar_number, $contact_pan, $company_address, $registration_number, $tax_id, $certifications, $industry_membership, $contractor_license_number, $pan_no, $gst_no, $annual_revenue, $working_capital, $bank_references, $financial_statements, $cibil_score, $years_in_business,$previous_clients,$previous_projects,$work_orders_last_year,$total_work_order_value,$largest_work_order_value,$work_completed_on_time,$core_competencies,$geographic_service_area,$total_manpower,$manpower_details,$equipment_details,$unique_selling_points,$legal_disciplinary_issues,$assessment_date,$vendor_signature, $emp_name, $created_on, $stage, $status);
                        } else {
                            $lineData = array($slno, $company_name, $company_type, $incorporation_date, $contact_person, $contact_number, $email,$website, $contact_person_deg,$adhar_number, $contact_pan, $company_address, $registration_number, $tax_id, $certifications, $industry_membership, $emp_name, $created_on, $stage, $status);
                        }
                        fputcsv($file, $lineData);
                        $i++;
                    }
                } else {
                    if(isset($_GET['action'])){
                        $lineData = array($slno, $company_name, $company_type, $incorporation_date, $contact_person, $contact_number, $email,$website, $contact_person_deg,$adhar_number, $contact_pan, $company_address, $registration_number, $tax_id, $certifications, $industry_membership, $contractor_license_number, $pan_no, $gst_no, $annual_revenue, $working_capital, $bank_references, $financial_statements, $cibil_score, $years_in_business,$previous_clients,$previous_projects,$work_orders_last_year,$total_work_order_value,$largest_work_order_value,$work_completed_on_time,$core_competencies,$geographic_service_area,$total_manpower,$manpower_details,$equipment_details,$unique_selling_points,$legal_disciplinary_issues,$assessment_date,$vendor_signature, $emp_name, $created_on, $stage, $status);
                    } else {
                        $lineData = array($slno, $company_name, $company_type, $incorporation_date, $contact_person, $contact_number, $email,$website, $contact_person_deg,$adhar_number, $contact_pan, $company_address, $registration_number, $tax_id, $certifications, $industry_membership, $emp_name, $created_on, $stage, $status);
                    }
                    fputcsv($file, $lineData);
                    $i++;
                }            
            }

    fclose($file);
    readfile($filename);
     // deleting file
    unlink($filename);
    exit();

?>