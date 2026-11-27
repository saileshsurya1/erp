<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');

global $con;
?>
<title>Salary Processing List : Suryam Group</title>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];


$val_tab_list = $_GET['tab_list'];
if ($val_tab_list != '') {
    if ($val_tab_list == 'available_tab') $acive_class1 = 'active';
} else {
    $acive_class = 'active';
}

$year = date('Y');
$currYr = $year;
$month = date('m') - 1;
if ($month == 0) {
    $month = 12;
    $year -= 1;
}

$currMnth = date('m');
$currMonth = $currYr . '-' . $currMnth;
// $currMonth = '2022-08';
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}

$hrSalaryReport = "SELECT r.*, o.organisation, p.created_on,p.month
FROM hr_employee_salary_report r
JOIN hr_employee_salary_processing p ON r.unique_id = p.id LEFT JOIN prj_organisation o ON p.org_nm=o.id
WHERE p.month = '$currMonth' AND p.status = '1' AND p.payment_status = '0' AND p.f_appr = '3'";

$queryResult = mysqli_query($con, $hrSalaryReport);

// Get the total number of rows returned
$reportCount = mysqli_num_rows($queryResult);
// $reports = [];
// if ($reportCount > 0) {

//     $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'mstr_emp'");

//     $subtypeids = [];
//     // SAFETY CHECK: Only fetch if the query succeeded
//     if ($subtypedetails) {
//         while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
//             $subtypeids[] = $fetchddd->id;
//         }
//     }
//     while ($row = mysqli_fetch_object($queryResult)) {
//         // 1. Set default values FIRST so they always exist
//         $accountNumber = 'N/A';
//         $bankName = 'N/A';
//         $bankBranch = 'N/A';
//         $ifscCode = 'N/A';
//         $accountType = 'N/A';
//         $beneCode = 'N/A';
//         $fin_grouping_subtype = 'N/A';
//         $created_on      = ($row->created_on != '') ? date('d-m-Y', strtotime($row->created_on)) : '';

//         // 2. Process beneficiary details safely
//         if ($row->arrear_day == '0.00') {
//             // Only proceed if we actually found subtype IDs
//             if (!empty($subtypeids)) {
//                 $subtypes = implode(',', $subtypeids);
//                 $sql = "SELECT account_no,beneficiary_nm,banknm,branchnam,accunt_type,domtic_ifsc,subtype,benecode,subtype FROM fin_beneficiary_accuntdtls WHERE subtype IN ($subtypes) AND beneficiary_nm = '$row->emp_id' AND primry_ac_stus = '1' AND apvl_status = '1'";

//                 // FIX 1: Changed $conn to $con
//                 $beneficiarydetails = mysqli_query($con, $sql);

//                 // FIX 2: Only fetch if the query was successful
//                 if ($beneficiarydetails) {
//                     $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);

//                     $accountNumber = !empty($beneficiarydtls) ? $beneficiarydtls->account_no : 'N/A';
//                     $bankName = !empty($beneficiarydtls) ? $beneficiarydtls->banknm : 'N/A';
//                     $bankBranch = !empty($beneficiarydtls) ? $beneficiarydtls->branchnam : 'N/A';
//                     $accountType = !empty($beneficiarydtls) ? $beneficiarydtls->accunt_type : 'N/A';
//                     $beneCode = !empty($beneficiarydtls) ? $beneficiarydtls->benecode : 'N/A';

//                     if ($accountType == 'Domestic') {
//                         $ifscCode = !empty($beneficiarydtls) ? $beneficiarydtls->domtic_ifsc : 'N/A';
//                     } else if ($accountType == 'International') {
//                         $ifscCode = !empty($beneficiarydtls) ? $beneficiarydtls->swift_code : 'N/A';
//                     }

//                     // Assuming your getDtls function is globally defined and works safely
//                     $fin_grouping_subtype = !empty($beneficiarydtls) ? getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $beneficiarydtls->subtype) : 'N/A';
//                 }
//             }
//         }

//         // 3. Process Employee Name safely
//         $empName = isset($row->emp_id) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $row->emp_id) : 'N/A';

//         // 4. Process Department Name safely
//         $depName = !empty($row->department_id) ? getDtls($con, 'dept_name', 'hr_department', 'id', $row->department_id) : 'N/A';


//         $month           = explode("-", $row->month);
//         $month_year      = $month[0];
//         $mnth_Nm         = date('F', mktime(0, 0, 0, $month[1], 10));
//         // 5. Attach all variables to the row object
//         $row->year = $month_year;
//         $row->month = $mnth_Nm;
//         $row->created_on = $created_on;
//         $row->emp_name = $empName;
//         $row->department_name = $depName;
//         $row->account_no = $accountNumber;
//         $row->bank_name = $bankName;
//         $row->bank_branch = $bankBranch;
//         $row->ifsc_code = $ifscCode;
//         $row->account_type = $accountType;
//         $row->benecode = $beneCode;
//         $row->fin_grouping_subtype = $fin_grouping_subtype;
//         // $row->bdeta = $beneficiarydtls;

//         // 6. Push to final array
//         $reports[] = $row;
//     }
// }
?>

<style type="text/css">
    .table-responsive {
        max-height: calc(100vh - 150px);
        overflow-x: auto;
        overflow-y: auto;
        width: 100%;
        position: relative;
    }

    .table-responsive::-webkit-scrollbar {
        height: 8px;
        background: #f1f1f1;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    .table-responsive::-webkit-scrollbar:vertical {
        width: 0;
    }

    .table-responsive thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background-color: #e1e0e0;
    }

    #listing_tab {
        width: 100%;
        table-layout: auto;
    }

    /* .table td,
    .table th {
        white-space: nowrap;
    } */

    @media (max-width: 768px) {
        #listing_tab {
            display: table;
        }

        #listing_tab th,
        #listing_tab td {
            display: table-cell;
            /*white-space: nowrap; */
        }
    }

    @media (max-width: 480px) {
        .table-responsive {
            overflow-x: auto;
        }
    }

    .side {
        display: flex;
        justify-content: flex-end;
    }

    .toggles {
        display: flex;
        flex-direction: column;
        position: absolute;
        background: #efefef;
        min-width: 200px;
        padding: 10px 20px;
        border-radius: 10px;
        right: 0;
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
        max-height: 287px;
        overflow: auto;
    }

    .table_column_filter {
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
        position: absolute;
        z-index: 9999;
        display: none;
    }

    .table_column_filter.open {
        display: block;
    }
</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                <h4 class="alert-success my-1 p-1 text-center">Salary Processing List </h4>
                <?php
                // echo $currMonth;
                // print_r($reports);
                // echo "</pre>";
                ?>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                            <ul class="nav nav-tabs" id="tab">
                                <li class="<?= $acive_class ?>">
                                    <a href="salary_process.php" aria-expanded="true">All <span class="badge"><?php echo $reportCount; ?></span></a>
                                </li>
                                <li>
                                    <button id="pay_now_btn" class="btn btn-primary mt-1 mx-auto" style="display: none;">Pay Now</button>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
                            <div class="list_icon text-right mr-1">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_pdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excel(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                    </div>
                    <!--...... table.... -->
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <!-- <form class="" name="search" method="get" action=""> -->
                                    <div class="form-row">
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="currYear" id="currYear" required class="form-control select2" onchange="load_data('',0);">
                                                    <?php
                                                    $sql = "SELECT DISTINCT LEFT(month, 4) AS year FROM hr_employee_salary_processing ORDER BY year DESC";
                                                    $getYear = mysqli_query($con, $sql);

                                                    // Check if query succeeded and has rows
                                                    if ($getYear && $getYear->num_rows > 0) {
                                                        while ($ftch_Yr = mysqli_fetch_object($getYear)) {
                                                            $month_year = $ftch_Yr->year;

                                                            if ($currYr == $month_year) {
                                                                $slctd = 'selected';
                                                            } else {
                                                                $slctd = '';
                                                            }

                                                            // REMOVED the extra single quote before the >
                                                            echo "<option value='" . $month_year . "' " . $slctd . ">" . $month_year . "</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="currMonth" id="currMonth" required class="form-control select2" onchange="load_data('',0);">
                                                    <?php
                                                    $sql = "SELECT DISTINCT RIGHT(month, 2) AS current_month FROM hr_employee_salary_processing ORDER BY current_month ASC";
                                                    $getMonth = mysqli_query($con, $sql);

                                                    // Check if query succeeded and has rows
                                                    if ($getMonth && $getMonth->num_rows > 0) {
                                                        while ($ftch_Mnth = mysqli_fetch_object($getMonth)) {
                                                            $month = $ftch_Mnth->current_month;

                                                            if ($currMnth == $month) {
                                                                $slctd = 'selected';
                                                            } else {
                                                                $slctd = '';
                                                            }

                                                            // REMOVED the extra single quote before the >
                                                            echo "<option value='" . $month . "' " . $slctd . ">" . date('F', mktime(0, 0, 0, $month, 10)) . "</option>";
                                                        }
                                                    }

                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="orgId" id="orgId" required class="form-control select2" onchange="load_data('',0);">
                                                    <option value=''>--Organisation--</option>
                                                    <?php
                                                    $getOrg = mysqli_query($con, "SELECT `id`,organisation FROM  `prj_organisation`  WHERE `status` = '1' GROUP BY `id` ORDER BY `organisation` ASC");
                                                    if ($getOrg->num_rows > 0) {
                                                        while ($ftch_Org = mysqli_fetch_object($getOrg)) {
                                                            echo "<option value='" . $ftch_Org->id . "'>" . $ftch_Org->organisation . "</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="reqId" id="reqId" class="form-control select2" onchange="load_data('',0)">
                                                    <option value="">--Request No--</option>

                                                    <?php
                                                    $sql = "SELECT DISTINCT req_id  FROM hr_employee_salary_report ORDER BY req_id ASC";
                                                    $getReqId = mysqli_query($con, $sql);

                                                    // Check if query succeeded and has rows
                                                    if ($getReqId && $getReqId->num_rows > 0) {
                                                        while ($ftch_rId = mysqli_fetch_object($getReqId)) {

                                                            echo "<option value='" . $ftch_rId->req_id . "'>" . $ftch_rId->req_id . "</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 d-none">
                                            <div class="form-group mb-1">
                                                <select name="dptId" id="dptId" class="form-control select2" onchange="load_data('',0)">
                                                    <?php
                                                    $getdptId = mysqli_query($con, "SELECT d.`id`, d.`dept_name` FROM `hr_employee_salary_processing` x LEFT JOIN `hr_department` d ON x.`dept_id`=d.`id` WHERE x.`f_appr` = '3' AND x.`status` = '1' AND x.`month`= '" . $currMonth . "' GROUP BY d.`id` ORDER BY d.`dept_name` ASC");
                                                    echo "<option value=''>--Department--</option>";
                                                    if ($getdptId->num_rows > 0) {
                                                        while ($ftch_dptId = $getdptId->fetch_object()) {
                                                            echo "<option value='" . $ftch_dptId->id . "'>" . $ftch_dptId->dept_name . "</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 d-none">
                                            <div class="input-group mb-1 custom-search-form">
                                                <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-primary" type="button">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-0">
                                            <div class="num_rows mb-1">
                                                <select class="form-control select2" name="state" id="maxRows" onChange="load_data('',0);">
                                                    <option value="10">10</option>
                                                    <option value="25">25</option>
                                                    <option value="50">50</option>
                                                    <option value="100">100</option>
                                                    <option value="200">200</option>
                                                    <option value="500">All (Max 500)</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-0">
                                            <div class="pull-right">
                                                <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                </span>
                                                <div class="table_column_filter">
                                                    <div class="toggles">
                                                        <label>
                                                            <input type="checkbox" value="all">
                                                            <span>All</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- </form> -->
                                </div>
                            </div>
                            <div class="panel-body p-0" id="resultDetails">
                                <div class="tab-content">
                                    <div class="tab-pane fade active in" id="tab-info-1">
                                        <div class="table-responsive">
                                            <table class="table table-bordered w-100" id="listing_tab">
                                                <thead class="bg-dark">
                                                    <tr>
                                                        <th scope="col"><input type="checkbox" id="select_all"></th>
                                                        <th class="text-center">Sl. No.</th>
                                                        <th id="createdDate" class="text-center sorting">Date</th>
                                                        <th id="x.id" class="text-center sorting">Year</th>
                                                        <th id="x.id" class="text-center sorting">Month</th>
                                                        <th id="o.organisation" class="text-center sorting">Organisation</th>
                                                        <th scope="col">REQ. ID</th>
                                                        <th scope="col">EMPLOYEE NAME</th>
                                                        <th scope="col">EMP ID</th>
                                                        <th scope="col">DEPARTMENT</th>
                                                        <th scope="col">CTC</th>
                                                        <th scope="col">PAY DAYS</th>
                                                        <th scope="col">CTC PAY</th>
                                                        <th scope="col">NET SAL</th>
                                                        <th scope="col">FDA</th>
                                                        <th scope="col">NET PAY</th>
                                                        <th scope="col">Beneficiary Account</th>
                                                        <th scope="col">Branch Name</th>
                                                        <th scope="col">Ifsc Code</th>
                                                        <th scope="col">Beneficiary Sub Type</th>
                                                        <th scope="col">Beneficiary Code</th>
                                                        <!-- <th>Operation</th> -->
                                                        <input type="hidden" id="col" name="col" value="">
                                                        <input type="hidden" id="ord" name="ord" value="desc">
                                                        <input type="hidden" id="currentPage" value="1">
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div id="rows_count"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- payment related modal -->
<div class="modal fade bd-example-modal-lg" id="payment_request_details" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg"> <!-- Set the width as per your requirement -->
        <div class="modal-content">
            <div class="modal-header p-2">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Payment Details</h4>
            </div>
            <div class="modal-body payment_details_body">
                <div class="loader">
                    Please wait, Your request is processing.....
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<div class="modal fade bd-example-modal-lg" id="paymentopenmodal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header p-2">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Payment Details</h4>
            </div>
            <div class="modal-body paymentmodal-body">
                <div class="loader">
                    Your request is processing.....please wait
                </div>
            </div>
            <div class="modal-footer">
                <!-- <button type="button" class="btn btn-default" data-dismiss="modal">x</button> -->
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- confirmation modal -->
<div class="modal fade bd-example-modal-lg" id="confirmationModal" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="bg-info modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title text-center">Confirmation</h4>
            </div>
            <div class="modal-body confirmationModal-body">
                <div class="loader">
                    Your request is processing.....please wait
                </div>
            </div>
        </div>
    </div>
</div>



<!-- /#page-wrapper -->
<?php
require_once('../../../new_footer.php');
require_once('payment_ajax.php');
?>
<script>
    // Added by Bibhu for multiple select 
    $(document).ready(function() {

        // Helper function to show/hide the button
        function togglePayButton() {
            // Check if at least one record checkbox is checked
            if ($('.record_checkbox:checked').length > 0) {
                $('#pay_now_btn').show(); // Show the button
            } else {
                $('#pay_now_btn').hide(); // Hide the button
            }
        }

        // 1. When the master "Select All" checkbox is clicked
        $(document).on('change', '#select_all', function() {
            $('.record_checkbox').prop('checked', this.checked);

            // --- ADD THIS LINE ---
            togglePayButton();
        });

        // 2. When an individual row checkbox is clicked
        $(document).on('change', '.record_checkbox', function() {
            var totalCheckboxes = $('.record_checkbox').length;
            var checkedCheckboxes = $('.record_checkbox:checked').length;

            if (totalCheckboxes === checkedCheckboxes && totalCheckboxes > 0) {
                $('#select_all').prop('checked', true);
            } else {
                $('#select_all').prop('checked', false);
            }

            // --- ADD THIS LINE ---
            togglePayButton();
        });

        $('#pay_now_btn').on('click', function(e) {
            e.preventDefault();

            var isValid = true;
            var expectedOrgId = null; // This will hold the org_id of the first selected record

            // Create a single merged object for your AJAX payload
            var mergedPayload = {
                org_id: null,
                row_ids: []
            };

            $('.record_checkbox:checked').each(function() {
                var uniqueId = $(this).val(); // The main value
                var orgId = $(this).data('org_id'); // Reads data-org_id

                // If this is the very first record, set the expected Org ID and assign it to the payload
                if (expectedOrgId === null) {
                    expectedOrgId = orgId;
                    mergedPayload.org_id = orgId;
                }

                // Validation: Check if current record's orgId matches the expected one
                if (orgId !== expectedOrgId) {
                    alert("You can only select records from the same Organisation.");
                    isValid = false;

                    // Reset the checkboxes and hide the button
                    $('.record_checkbox').prop('checked', false);
                    $('#select_all').prop('checked', false);
                    togglePayButton();

                    return false; // This breaks out of the .each() loop immediately
                }

                // If valid, push just the unique ID into your merged array
                mergedPayload.row_ids.push(uniqueId);
            });

            // Only proceed if validation passed and records were selected
            if (isValid && mergedPayload.row_ids.length > 0) {
                // console.log("Ready to pay:", mergedPayload);

                // Pass the payload into your processing function!
                processSelectedRecords(mergedPayload);
            }
        });

    });

    function processSelectedRecords(payload) {

        console.log("Final Payloads:", payload);

        var orgId = payload.org_id;
        var selectedIds = payload.row_ids;

        // console.log('OrgID ' + orgId);


        // $('.record_checkbox:checked').each(function() {
        //     selectedIds.push($(this).val());
        // });

        if (selectedIds.length === 0) {
            alert("Please select at least one record.");
            return;
        }

        if (selectedIds.length > 7) {
            alert("You can only select up to 7 records at a time.");
            return;
        }

        console.log(selectedIds); // Output: ["5", "12", "18"]

        var reqfor = 'HR';
        var mode = 'online';
        $.ajax({
            type: 'POST',
            url: "pay_requestdetails.php",
            data: {
                reqid: selectedIds,
                reqfor: reqfor,
                mode: mode,
                orgId: orgId,
            },
            cache: false,
            success: function(html) {
                $('#payment_request_details').modal('show');
                $("#payment_request_details").find(".payment_details_body").empty();
                $("#payment_request_details").find(".payment_details_body").append(html);
            },
        });
    }


    function paymentDetailsfunction() {
        const checkboxes = document.querySelectorAll('.emp-checkbox:checked');
        const hiddenInput = document.getElementById('selected_ids');
        const orgIdValue = document.getElementById('org_id').value;
        const locIdValue = document.getElementById('loc_id').value;

        var reqfor = 'HR';
        var mode = 'online';

        if (checkboxes.length === 0) {
            alert("Please select at least one employee!");
            return false;
        }
        const selectedIds = hiddenInput.value;
        //console.log("Selected IDs:", selectedIds);

        $.ajax({
            type: 'POST',
            url: "requestdetails.php",
            data: {
                reqid: selectedIds,
                reqfor: reqfor,
                mode: mode,
                orgIdValue: orgIdValue,
                locIdValue: locIdValue,
            },
            cache: false,
            success: function(html) {
                $('#payment_request_details').modal('show');
                $("#payment_request_details").find(".payment_details_body").empty();
                $("#payment_request_details").find(".payment_details_body").append(html);
            },
        });
    }
</script>

<script>
    //tooltip mouseover PDF / xsl
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });

    // Table column filter dynamic 
    $(document).ready(function() {
        //GET ALL COLUMN NAMES
        let th = $('#listing_tab th').map(function() {
            return $(this).text();
        }).get();
        // APPEND COLUMN NAMES TO FILTER
        $('.table_column_filter .toggles').append(
            $.map(th, function(ele) {
                return `<label>
                                <input type="checkbox" value="${ele}">
                                <span>${ele}</span>
                            </label>`;
            }).join('')
        );
        // CHECK ALL CHECKBOXES WHEN PAGE LOAD
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        let $form = $('.table_column_filter .toggles :checkbox');

        function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
                if (status) {
                    $('#listing_tab td, #listing_tab th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#listing_tab td, #listing_tab th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#listing_tab td, #listing_tab th').toggle(status);
            } else {
                $('#listing_tab td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tab th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });

    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
    $(document).on('click', function(e) {
        // $(".table_column_filter").removeClass("open");
    });
</script>
<script>
    $('#listing_tab th.sorting').on("click", function() {
        var col = $('#col').val();
        var ord = $('#ord').val();
        if (col == "") {
            // Reset sorting classes for all headers
            $('#listing_tab th').removeClass('desc asc');
            // Add ascending class to the clicked header
            $(this).addClass('asc');
            // Set column and order values
            var col = $(this).attr("id");
            var ord = "asc";
            $('#col').val(col);
            $('#ord').val(ord);
        } else {
            if ($(this).hasClass('asc')) {
                // Reset sorting classes for all headers
                $('#listing_tab th').removeClass('desc asc');
                // Add descending class to the clicked header
                $(this).addClass('desc');
                // Set column and order values
                var col = $(this).attr("id");
                var ord = "desc";
                $('#col').val(col);
                $('#ord').val(ord);
            } else {
                // Reset sorting classes for all headers
                $('#listing_tab th').removeClass('desc asc');
                // Add ascending class to the clicked header
                $(this).addClass('asc');
                // Set column and order values
                var col = $(this).attr("id");
                var ord = "asc";
                $('#col').val(col);
                $('#ord').val(ord);
            }
        }
        load_data();
    });


    function load_data(current, start) {
        var limit = $('#maxRows').val();
        // Bibhu// 2. Save the current page to the hidden input
        $('#currentPage').val(current);
        var crYr = $('#currYear').val();
        var crMnth = $('#currMonth').val();

        // console.log('crYr ' + crMnth);

        if (crYr != '' && crMnth != '') {
            var currMonth = crYr + '-' + crMnth;
        } else {
            var currMonth = '<?php echo $currMonth; ?>'
        }
        var orgId = $('#orgId').val();
        // var loctonId = $('#loctonId').val();
        var reqId = $('#reqId').val();
        var dptId = $('#dptId').val();
        // var sts = $('#sts').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        // var searchall = $('#search_input_all').val();

        $.ajax({
            url: "salary_process_list_ajax.php",
            method: "POST",
            data: {
                action: "list_dtls",
                page: current,
                limit: limit,
                start: start,
                col: col,
                ord: ord,
                currMonth: currMonth,
                orgId: orgId,
                reqId: reqId,
                // dptId: dptId,
                // loctonId: loctonId,
                // searchall: searchall
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                $('#listing_tab tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                $('.badge').html(obj['recordCount']);

                // Reset the checkboxes and hide the button
                $('.record_checkbox').prop('checked', false);
                $('#select_all').prop('checked', false);
                $('#pay_now_btn').hide(); // Hide the button
            }
        });
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function() {
        load_data();
        //$('#listing_tab th').addClass('sorting');            

    });
</script>

<script>
    //----PDF-----
    function download_pdf(option) {
        // Bibhu
        var crYr = $('#currYear').val();
        var crMnth = $('#currMonth').val();

        // console.log('crYr ' + crMnth);

        if (crYr != '' && crMnth != '') {
            var currMonth = crYr + '-' + crMnth;
        } else {
            var currMonth = '<?php echo $currMonth; ?>'
        }
        var limit = $('#maxRows').val();
        var start = 0;
        // Grab the page number we saved in Step 2
        var page = $('#currentPage').val();
        var orgId = $('#orgId').val();
        var reqId = $('#reqId').val();
        if (option == 1) {
            var list_slry_prcs = 'list_slry_prcs';
            window.location.replace("multi_salary_process_pdf.php?action=" + list_slry_prcs + "&orgId=" + encodeURIComponent(orgId) + "&reqId=" + encodeURIComponent(reqId) + "&currMonth=" + encodeURIComponent(currMonth) + "&limit=" + encodeURIComponent(limit) + "&start=" + encodeURIComponent(start) + "&page=" + encodeURIComponent(page));
        }
    }


    //----Excel-----
    function download_excel(option) {
        var crYr = $('#currYear').val();
        var crMnth = $('#currMonth').val();
        var currMonth = '';

        if (crYr != '' && crMnth != '') {
            currMonth = crYr + '-' + crMnth;
        } else {
            currMonth = '<?php echo $currMonth; ?>';
        }

        var limit = $('#maxRows').val();
        var start = 0;
        var page = $('#currentPage').val() || 1;
        var orgId = $('#orgId').val();
        var reqId = $('#reqId').val();

        if (option == '2') {
            // Create a hidden form dynamically
            var form = $('<form></form>', {
                action: 'multi_salary_process_excel.php',
                method: 'POST'
            });

            // Append all parameters as hidden inputs
            form.append($('<input>').attr({
                type: 'hidden',
                name: 'action',
                value: 'list_slry_prcs'
            }));
            form.append($('<input>').attr({
                type: 'hidden',
                name: 'orgId',
                value: orgId
            }));
            form.append($('<input>').attr({
                type: 'hidden',
                name: 'reqId',
                value: reqId
            }));
            form.append($('<input>').attr({
                type: 'hidden',
                name: 'currMonth',
                value: currMonth
            }));
            form.append($('<input>').attr({
                type: 'hidden',
                name: 'limit',
                value: limit
            }));
            form.append($('<input>').attr({
                type: 'hidden',
                name: 'start',
                value: start
            }));
            form.append($('<input>').attr({
                type: 'hidden',
                name: 'page',
                value: page
            }));

            // Append the form to the body, submit it to trigger the download, and remove it
            form.appendTo('body').submit().remove();
        }
    }
</script>