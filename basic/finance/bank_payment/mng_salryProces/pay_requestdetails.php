<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('data_function.php');
global $con;
$reqfor = $_POST['reqfor'];

if ($reqfor == 'HR') {
    $orgId  = $_POST['orgId'];
    $reqid  = $_POST['reqid'];
    $mode   = $_POST['mode'];
    if ($mode == 'online') {
        $paybutton = "Click For payment";
    }
    //print_r($reqid);

    // 1. Convert the array of IDs into a comma-separated string of integers for the SQL query
    $reqid_list = implode(",", array_map('intval', $reqid));
    // echo $reqid_list; // is now: 21381,21382,21383,21384

    // 2. Put $reqid_list into your query (notice it's just IN ($reqid_list) without quotes)
    $sql = "SELECT x.*, p.created_on, o.organisation FROM hr_employee_salary_report x JOIN hr_employee_salary_processing p ON x.unique_id = p.id  LEFT JOIN prj_organisation o ON p.org_nm=o.id WHERE x.id IN ($reqid_list)";

    $hr_qrydetails = mysqli_query($con, $sql);
    $total_data = mysqli_num_rows($hr_qrydetails);

    // echo $total_data;
    // 3. Fetch the rows from the query result object into a standard PHP array
    $selectedData = [];
    if ($total_data > 0 && $hr_qrydetails) {

        $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'mstr_emp'");
        $subtypeids = [];
        // SAFETY CHECK: Only fetch if the query succeeded
        if ($subtypedetails) {
            while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
                $subtypeids[] = $fetchddd->id;
            }
        }

        while ($row = mysqli_fetch_object($hr_qrydetails)) {
            $selectedData[] = $row;
        }
    } else {
        // If the query fails, capture the error so you know why
        echo json_encode(["error" => mysqli_error($con)]);
        exit;
    }

    // 4. Encode and return the actual fetched data
    // print_r($selectedData);
    // exit;
?>


    <div class="mb-0 panel panel-default">
        <div class="panel-heading">
            <h5 class="fw-bolder m-0 text-center"><?php echo $reqfor; ?> Payment Request Details</h5>
        </div>
        <!-- /.panel-heading -->
        <div class="p-1 panel-body">
            <!-- <fieldset> -->
            <div class="form-row">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group mb-0">
                        <label>Organisation: </label>
                        <?php
                        echo $organisation = getDtls($con, 'organisation', 'prj_organisation', 'id', $orgId);
                        ?>
                    </div>
                </div>
            </div>
            <!-- </fieldset> -->
            <div class="clearfix"></div>
            <h5 class="m-1"><b style="color: #2bc59b;">Beneficiary Details</b></h5>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>EMP ID</th>
                            <th>Employee Name</th>
                            <th>Department</th>
                            <th>Total Amount</th>
                            <th>Beneficiary Name</th>
                            <th>Benecode</th>
                            <th>Sub Type</th>
                            <th>Account Type</th>
                            <th>Account Number</th>
                            <th>Bank Name</th>
                            <th>IFSC/SWIFT Code</th>
                            <th>Branch Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $missing_account  = false;
                        $missing_benecode = false;
                        $pay_details = []; // Store all pay info

                        if ($selectedData && $total_data > 0) {

                            $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'mstr_emp'");

                            $subtypeids = [];
                            // SAFETY CHECK: Only fetch if the query succeeded
                            if ($subtypedetails) {
                                while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
                                    $subtypeids[] = $fetchddd->id;
                                }
                            }

                            foreach ($selectedData as $row) {

                                $subtypes = implode(',', $subtypeids);
                                $sql = "SELECT account_no,beneficiary_nm,banknm,branchnam,accunt_type,domtic_ifsc,subtype,benecode,subtype FROM fin_beneficiary_accuntdtls WHERE subtype IN ($subtypes) AND beneficiary_nm = '$row->emp_id' AND primry_ac_stus = '1' AND apvl_status = '1'";

                                $beneficiarydetails = mysqli_query($con, $sql);
                                $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);
                                $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $row->emp_id);

                                // Process Department Name safely
                                $depName = !empty($row->department_id) ? getDtls($con, 'dept_name', 'hr_department', 'id', $row->department_id) : 'N/A';

                                $benifisryNm  = $emp_fullname ? $emp_fullname : '';

                                $bene_id  = $row->emp_id;
                                $emp_Code = $row->employ_id;
                                $emp_Name = $emp_fullname;
                                $net_pay  = $row->net_pay;


                                $account_no = $beneficiarydtls->account_no ? $beneficiarydtls->account_no : '';
                                if ($beneficiarydtls->accunt_type == 'Domestic') {
                                    $ifsc =  $beneficiarydtls->domtic_ifsc;
                                } else if ($beneficiarydtls->accunt_type == 'International') {
                                    $ifsc =  $beneficiarydtls->swift_code;
                                } else {
                                    $ifsc = 'Not Available';
                                }
                                $subtype = $beneficiarydtls->subtype;
                                $banknm = $beneficiarydtls->banknm;
                                $beneficiary_nmid = $beneficiarydtls->beneficiary_nm;
                                if ($beneficiarydtls->benecode == '') {
                                    $missing_benecode = true;
                                    // $benecode = '<a class="btn btn-primary mr-1" onclick="generateBene(\'' . $account_no . '\', \'' . $ifsc . '\', \'' . $banknm . '\', \'' . $beneficiary_nmid . '\', \'' . $subtype . '\')" style="cursor:pointer; font-size:12px">Generate</a>';
                                    $benecode = 'Not Available';
                                } else {
                                    $benecode = $beneficiarydtls->benecode;
                                }
                                // collect data for Pay API if both details are present
                                if ($beneficiarydtls->benecode != '' && !empty($account_no)) {
                                    $pay_details[] = [
                                        'main_reqId'     => $row->id,
                                        'req_number'     => $row->req_id,
                                        'emp_id'         => $bene_id,
                                        'emp_code'       => $emp_Code,
                                        'emp_fullname'   => $benifisryNm,
                                        'dept_name'      => $depName,
                                        'requestamount'  => $net_pay,
                                        'net_pay'        => $net_pay,
                                        'benecode'       => $beneficiarydtls->benecode,
                                        'account_number' => $account_no,
                                        'bank_name'      => $banknm,
                                        'ifsc'           => $ifsc,
                                        'branch_name'    => $beneficiarydtls->branchnam,
                                        'subtype'        => $subtype
                                    ];
                                }

                                //--subtype
                                $fin_grouping_subtype = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $subtype);
                                $fin_group_subtype    = $fin_grouping_subtype ? $fin_grouping_subtype : 'Not Available';
                                $accunt_type_dtls     = $beneficiarydtls->accunt_type ? $beneficiarydtls->accunt_type : 'Not Available';
                                $account_no_dtls      = $beneficiarydtls->account_no ? $beneficiarydtls->account_no : 'Not Available';
                                $banknm_dtls          = $beneficiarydtls->banknm ? $beneficiarydtls->banknm : 'Not Available';
                                $branchnam_dtls       = $beneficiarydtls->branchnam ? $beneficiarydtls->branchnam : 'Not Available';

                                if (empty($beneficiarydtls->account_no)) {
                                    $missing_account = true;
                                }
                        ?>
                                <tr style="text-align: center;">
                                    <td><?= $emp_Code; ?></td>
                                    <td><?= $emp_Name; ?></td>
                                    <td><?= $depName; ?></td>
                                    <td><?= $net_pay; ?></td>
                                    <td><?= $benifisryNm; ?></td>
                                    <td><?= $benecode; ?></td>
                                    <td><?= $fin_group_subtype;; ?></td>
                                    <td><?= $accunt_type_dtls; ?></td>
                                    <td><?= $account_no_dtls; ?></td>
                                    <td><?= $banknm_dtls; ?></td>
                                    <td><?= $ifsc; ?></td>
                                    <td><?= $branchnam_dtls; ?></td>
                                </tr>
                            <?php
                            }
                        } else { ?>
                            <tr style="text-align: center;">
                                <td colspan="12">No records found</td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="text-center">
                <?php if ($missing_benecode): ?>
                    <div class="text-center text-danger" style="font-weight:bold">
                        Please Add Benecode !!
                    </div>
                <?php elseif ($missing_account): ?>
                    <div class="text-center text-danger" style="font-weight:bold">
                        Please Add Beneficiary Account Details !!
                    </div>
                <?php elseif (!$missing_benecode && !$missing_account):
                    // Safely encode the array for an HTML attribute
                    $safe_pay_details = htmlspecialchars(json_encode($pay_details), ENT_QUOTES, 'UTF-8');
                ?>
                    <a href="#" class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="multiplePaymentFunction(<?php echo $safe_pay_details; ?>, '<?= $orgId; ?>', event)"><?php echo $paybutton; ?></a>
                <?php endif; ?>
            </div>
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
<?php
}
?>