<?php
// Headers
if (isset($_POST['mode']) && $_POST['mode'] === 'excellist') {
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=Salary_Advance_List.csv");
    header("Content-Type: application/csv");
} 

require_once('../../../auth.php');
require_once('../../../config.php');
// include_once('../../../approvalmatrixfunction.php');
require_once('payfunction.php');
// print_r($_REQUEST); 
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// Begin output
$file = fopen("php://output", "w");

if (isset($_POST['mode'])) {
    $mode = $_POST['mode'];
} elseif (isset($_GET['mode'])) {
    $mode = $_GET['mode'];
}
// $tab = $_POST['tab'];

if ($mode === 'excellist') {
    
        $lineData = array("SL.NO", "ORGANISATION NAME", "REQ NO", "REQ BY", "REQ DATE", "REQ TO","PROJECT NAME", "SUB PROJECT", "SALARY", "REQUESTED AMOUNT", "PAYMENT AMOUNT", "BENEFICIARY NAME","BENEFICIARY ACCOUNT","BENEFICIARY BANK","BANK BRANCH","BENEFICIARY SUB TYPE","BENEFICIARY CODE");
    
    fputcsv($file, $lineData);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $sessionid            = $_SESSION['ERP_SESS_ID'];
        $fromDate             = isset($_POST['fromDate']) ? $_POST['fromDate'] : '';
        $toDate               = isset($_POST['toDate']) ? $_POST['toDate'] : '';
        $Processed_by         = isset($_POST['Processed_by']) ? $_POST['Processed_by'] : '';
        $request_id           = isset($_POST['request_id']) ? $_POST['request_id'] : '';
        $organisation         = isset($_POST['organisation']) ? $_POST['organisation'] : '';
        $project              = isset($_POST['project']) ? $_POST['project'] : '';
        $subproject           = isset($_POST['subproject']) ? $_POST['subproject'] : '';
        $joining_date         = isset($_POST['joining_date']) ? $_POST['joining_date'] : '';
        $department           = isset($_POST['department']) ? $_POST['department'] : '';
        $location             = isset($_POST['location']) ? $_POST['location'] : '';
        $status               = isset($_POST['status']) ? $_POST['status'] : '';
        $query                = isset($_POST['query']) ? $_POST['query'] : '';
        $search_input_all     = isset($_POST['search_input_all']) ? trim($_POST['search_input_all']) : '';

        if ($fromDate != '' && $toDate != '') {
            $query .= " AND DATE(x.created_on) BETWEEN '$fromDate' AND '$toDate' ";
        }

        if ($Processed_by != '') {
            $query .= " AND x.fullname_id = '$Processed_by' ";
        }

        if ($request_id != '') {
            $query .= " AND x.early_sal_req_id = '$request_id' ";
        }

        if ($joining_date != '') {
            $query .= " AND x.doj = '$joining_date' ";
        }

        if ($organisation != '') {
            $query .= " AND x.org_id = '$organisation' ";
        }

        if ($project != '') {
            $query .= " AND x.prj_id = '$project' ";
        }

        if ($subproject != '') {
            $query .= " AND x.subj_id = '$subproject' ";
        }


        if ($search_input_all != '') {
            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
            $is_date = false;
            $is_datetime = false;

            foreach ($possible_formats as $format) {
                $dateObj = DateTime::createFromFormat($format, $search_input_all);

                if ($dateObj !== false) {
                    if (strpos($format, 'H') !== false) {
                        $search_dt = $dateObj->format('Y-m-d H:i:s');
                        $query .= " AND (x.created_on = '$search_dt' OR x.doj = '$search_dt')";
                        $is_datetime = true;
                    } else {
                        $search_dt = $dateObj->format('Y-m-d');
                        $query .= " AND (DATE(x.created_on) = '$search_dt' OR DATE(x.doj) = '$search_dt')";
                        $is_date = true;
                    }
                    break;
                }
            }

            if (!$is_date) {
                $query .= " AND (
                                x.fullname_id LIKE '%$search_input_all%' OR
                                x.early_sal_req_id LIKE '%$search_input_all%' OR
                                x.doj LIKE '%$search_input_all%' OR
                                y.fullname LIKE '%$search_input_all%' OR
                                l.organisation LIKE '%$search_input_all%' OR
                                p.pname LIKE '%$search_input_all%' OR
                                sp.spname LIKE '%$search_input_all%' OR
                                x.created_on LIKE '%$search_input_all%' OR
                                z.lname LIKE '%$search_input_all%' OR
                                x.salary LIKE '%$search_input_all%' OR
                                x.esal_amount LIKE '%$search_input_all%'
                            )";
            }
        }
        $query .= " ORDER BY x.id DESC";
        $result = mysqli_query($con, $query);
        $i = 1;
        $j = 1;
        // $url = "hr/salary_advance/hr_earlysalary_approval.php?tab=pending";
        // $menuid = getMenuById($con, $url);
        if (mysqli_num_rows($result) > 0) {
            while ($fetch = mysqli_fetch_object($result)) {
                //for data fetching...
                $emp_id                  = $fetch->fullname_id;
                $bene_id = $fetch->fullname_id;
                $emp_name                = getAllemployeedetails($con, $emp_id, true);
                $early_sal_req           = $fetch->early_sal_req_id;
                $created_on              = !empty($fetch->created_on) ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '00-00-0000 00:00:00';
                $doj                     = !empty($fetch->doj) ? date('d-m-Y', strtotime($fetch->doj)) : '00-00-0000 00:00:00';
                $organization_name       = !empty($fetch->organisation) ? $fetch->organisation : "N/A";
                $project_name            = !empty($fetch->pname) ? $fetch->pname : "N/A";
                $subproject_name         = !empty($fetch->spname) ? $fetch->spname : "N/A";
                $department              = !empty($fetch->dept_name) ? $fetch->dept_name : "N/A";
                $location                = !empty($fetch->lname) ? $fetch->lname : "N/A";
                $salary                  = $fetch->salary;
                $req_amount              = $fetch->esal_amount;

                $emi_query               = mysqli_query($con, "SELECT esalapproved_amount FROM hr_earlysalary_emi_details WHERE early_sal_req_id ='$early_sal_req'");
                $approve_amount = 0; // default value
                if ($emi_query && mysqli_num_rows($emi_query) > 0) {
                    $app_amnt = mysqli_fetch_object($emi_query);
                    $approve_amount = $app_amnt->esalapproved_amount;
                }

                $stage_no                = $fetch->appr_stage;
                $stat                    = $fetch->appr_status;
                $project_id              = $fetch->prj_id;
                $subproj_id              = $fetch->subj_id;
                $deptid                  = $fetch->dept_id;
                if (!empty($req_amount)) {
                    $request_amount = $req_amount;
                } else {
                    $request_amount = $approve_amount;
                }
                $table                   = "hr_earlysalary_history";
                $fieldname               = "earlysalary_id";
                $refid                   = $fetch->id;
                $refcolmn                = "app_status";
                $hstg_nm                 = "app_stageno";
                $dtlsapprovercol         = "created_by";
                $organization_id         = $fetch->org_id;
                $group_id_col            = "group_id";
                $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
                //$group_id_value = getDbResult($con, $group_id_col, $table, $where);
                $main_table_nm           = "hr_earlysalary_request";
                $main_table_stat_nm      = "appr_status";
                $main_table_stg_nm       = "appr_stage";
                $tblld                   = 'id';
                $getfield                = "stage_remark";
               

               
                                $benedeatils = getBeneficiaryDetails(
                                    $con,
                                    $bene_id,
                                    "mstr_emp"
                                );

                                if (
                                    isset($benedeatils->account_no) &&
                                    !empty($benedeatils->account_no)
                                ) {

                                    $bene_account_no =
                                        $benedeatils->account_no;

                                } else {

                                    $bene_account_no =
                                        'Not Available';

                                }


                                if (
                                    isset($benedeatils->banknm) &&
                                    !empty($benedeatils->banknm)
                                ) {

                                    $bene_bankname =
                                        $benedeatils->banknm;

                                } else {

                                    $bene_bankname =
                                        'Not Available';

                                }


                                if (
                                    isset($benedeatils->branchnam) &&
                                    !empty($benedeatils->branchnam)
                                ) {

                                    $bene_branchname =
                                        $benedeatils->branchnam;

                                } else {

                                    $bene_branchname =
                                        'Not Available';

                                }



                                if (
                                    isset($benedeatils->domtic_ifsc) &&
                                    !empty($benedeatils->domtic_ifsc)
                                ) {

                                    $bene_ifsccode =
                                        $benedeatils->domtic_ifsc;

                                } else {

                                    $bene_ifsccode =
                                        'Not Available';

                                }


                                $bene_subtyname = 'Not Available';


                                if (
                                    isset($benedeatils->subtype) &&
                                    !empty($benedeatils->subtype)
                                ) {

                                    $bene_subtyname = getDtls(
                                        $con,
                                        'subtypenm',
                                        'fin_grouping_subtype',
                                        'id',
                                        $benedeatils->subtype
                                    );


                                    if (empty($bene_subtyname)) {

                                        $bene_subtyname =
                                            'Not Available';

                                    }
                                }



                                $benificiary_name =
                                    getBeneficiaryName(
                                        $con,
                                        $benedeatils
                                    );


                                if (empty($benificiary_name)) {

                                    $benificiary_name =
                                        'Not Available';

                                }

                

                

               
                

              

              $request_no = htmlspecialchars($esadv_id) . ' (' . htmlspecialchars($early_sal_req) . ')';

                    $slno = $i++;
                    $lineData = [$slno, $organization_name, $request_no, $emp_name, $created_on, $emp_name, $project_name, $subproject_name, $salary, $req_amount, $approve_amount, $benificiary_name, $bene_account_no, $bene_bankname,$bene_branchname,$bene_subtyname,$bene_ifsccode];
                    fputcsv($file, $lineData);
                
            }
            fclose($file);
            exit();
        }
    }
} 
?>