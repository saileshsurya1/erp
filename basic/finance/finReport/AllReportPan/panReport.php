<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once '../../../new_header.php';
include "../../dbFunctions.php";
$db = new Dbfunctions($con);
//======================================================================================
# Module Name: Finance Module
# Page Name: PAN Wise Consolidated Report
# About Page: This page is used to display a consolidated view of Suppliers, Vendors, and Transporters grouped by PAN number.
# Creation By: Sreedhar Panigrahi
# Creation Date: 13-06-2026
# Modification By: Sreedhar Panigrahi
# Modification Date: 15-06-2026
//======================================================================================
$sessionid = $_SESSION['ERP_SESS_ID'];

// Fetch Unique PAN Cards and Party Names for the Dropdowns
// Using a unified query to get distinct values for the select options
$dropdownSql = "SELECT final_pan, MAX(customer_name) AS party_name FROM (
        SELECT COALESCE(NULLIF(TRIM(CONVERT(supplier_pan USING utf8mb4)), ''), NULLIF(SUBSTRING(CONVERT(sup_tin_no USING utf8mb4), 3, 10), '')) AS final_pan, CONVERT(supplier_name USING utf8mb4) AS customer_name FROM prj_supplier
        UNION ALL
        SELECT COALESCE(NULLIF(TRIM(CONVERT(vendor_pan USING utf8mb4)), ''), NULLIF(SUBSTRING(CONVERT(tin_no USING utf8mb4), 3, 10), '')) AS final_pan, CONVERT(vendor_name USING utf8mb4) AS customer_name FROM prj_vendor
        UNION ALL
        SELECT COALESCE(NULLIF(TRIM(CONVERT(pan USING utf8mb4)), ''), NULLIF(SUBSTRING(CONVERT(gstin USING utf8mb4), 3, 10), '')) AS final_pan, CONVERT(transport_name USING utf8mb4) AS customer_name FROM prj_transport
        UNION ALL
        SELECT COALESCE(NULLIF(TRIM(CONVERT(pan USING utf8mb4)), ''), NULLIF(SUBSTRING(CONVERT(gstin USING utf8mb4), 3, 10), '')) AS final_pan, CONVERT(companynm USING utf8mb4) AS customer_name FROM prj_creditor
        UNION ALL
        SELECT COALESCE(NULLIF(TRIM(CONVERT(pan USING utf8mb4)), ''), NULLIF(SUBSTRING(CONVERT(gstin USING utf8mb4), 3, 10), '')) AS final_pan, CONVERT(companynm USING utf8mb4) AS customer_name FROM fin_customers
        UNION ALL
        SELECT NULLIF(TRIM(CONVERT(y.statutory_pan_no USING utf8mb4)), '') AS final_pan, CONVERT(x.fullname USING utf8mb4) AS customer_name FROM `mstr_emp` x INNER JOIN hr_employee_service_register y ON (x.contact = y.contact_no AND x.gender = y.gender)
    ) AS tmp
    WHERE final_pan IS NOT NULL AND final_pan != '' AND final_pan != 'Not Available'
    AND customer_name IS NOT NULL AND TRIM(customer_name) != '' 
    GROUP BY final_pan 
    ORDER BY party_name ASC";
$dropdownRes = mysqli_query($con, $dropdownSql);
$dropdownData = [];
if ($dropdownRes) {
    while ($row = mysqli_fetch_assoc($dropdownRes)) {
        $dropdownData[] = $row;
    }
}
?>
<title>PAN Wise Report: Suryam Group</title>
<link rel="stylesheet" href="../../DirectPayment/custome_sty_Srp.css">
<style type="text/css">
    #alltab .table-responsive {
        overflow-x: unset !important;
    }

    .vlnSp {
        vertical-align: middle !important;
    }

    /*#directPayment thead {*/
    /*    position: sticky;*/
    /*    top: 50px;*/
    /*    z-index: 999;*/
    /*    background: #f9f9f9;*/
    /*}*/

    /* CSS for sorting icons */
    .sorting {
        cursor: pointer;
        position: relative;
        padding-right: 20px !important;
    }

    .sorting::after {
        content: '\f0dc';
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        position: absolute;
        right: 5px;
        opacity: 0.3;
    }

    .sorting.asc::after {
        content: '\f0de';
        opacity: 1;
    }

    .sorting.desc::after {
        content: '\f0dd';
        opacity: 1;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        #directPayment thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
</style>

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <!--<div class="row">-->
        <!--    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">-->
        <!--        <div class="alert alert-success my-1 p-2 text-center" style="border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">-->
        <!--            <h4 style="margin: 0; font-weight: bold; color: #155724;">-->
        <!--                Universal Combine Financial Report-->
        <!--            </h4>-->
        <!--            <p style="margin: 5px 0 0 0; font-size: 13px; color: #155724;">-->
        <!--                This report links all business identities together by their unique PAN card. <br>-->
        <!--                <em>It shows a unified ledger balance across all roles a party might play in the system.</em>-->
        <!--            </p>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="alert alert-success my-1 p-2 text-center" style="position: relative; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    
                    <h4 style="margin: 0; font-weight: bold; color: #155724;">
                        Universal Consolidated Financial Report
                    </h4>
                    <p style="margin: 5px 0 0 0; font-size: 13px; color: #155724;">
                        This report links all business identities together by their unique PAN card. <br>
                        <em>It shows a unified ledger balance across all roles a party might play in the system.</em>
                    </p>

                    <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#engineLogicModal" 
                            style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); border-radius: 20px; font-weight: bold; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                        <i class="fa-solid fa-microchip"></i> How It Works
                    </button>

                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <!--<div class="panel-heading clearfix p-0">-->
                    <!--    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 panel-title pull-right" style="padding:7px 4px">-->
                    <!--        <div style="margin-left: auto; width:fit-content;">-->
                    <!--            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="load_data('', '' , 88)"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>-->
                    <!--            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Normal Excel" onclick="load_data('', '' , 99)"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                    <div class="panel-heading clearfix p-1" style="background-color: #f8f9fa; border-bottom: 1px solid #ddd;">
                        <div class="row" style="display: flex; align-items: center; margin:0;">
                            
                            <div class="col-lg-9 col-md-9 col-sm-8 col-xs-12">
                                <span style="font-size: 14px; font-weight: 500; color: #333;">
                                    <i class="fa-solid fa-users-viewfinder text-primary" style="margin-right: 5px;"></i>
                                    <strong>Entities Included:</strong> Creditors(Suppliers, Vendors, Transporters,Others), Debtors and Employees.
                                </span>
                            </div>

                            <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12 text-right">
                                <div style="display: inline-block;">
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="load_data('', '' , 88)" style="border:1px solid #e0e0e0; background:#fff; margin-right:5px;">
                                        <i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i>
                                    </a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" onclick="load_data('', '' , 99)" style="border:1px solid #e0e0e0; background:#fff;">
                                        <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                    </a>
                                </div>
                            </div>
                            
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">

                                                <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="pan_numb" id="pan_numb" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Pan Card No</option>
                                                            <?php
                                                            foreach ($dropdownData as $opt) {
                                                                echo "<option value='" . $opt['final_pan'] . "'>" . $opt['final_pan'] . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="cust_name" id="cust_name" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Party Name</option>
                                                            <?php
                                                            foreach ($dropdownData as $opt) {
                                                                // Use the PAN as the value so both filters sync perfectly on the backend
                                                                echo "<option value='" . $opt['final_pan'] . "'>" . $opt['party_name'] . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-5 col-md-5 col-sm-4 col-xs-12">
                                                    <div class="form-group input-group ">
                                                        <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="mstSurp('', 0,'1')">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button" onClick="load_data('', 0,'1')"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                        </span>
                                                    </div>
                                                </div>

                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100" id="directPayment" style="margin-bottom:0px">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th id="" class="text-center fw-bold">S/N</th>
                                                <th id="custno" class="text-left fw-bold sorting">Customer Name</th>
                                                <th id="panno" class="text-center fw-bold sorting">PanCard No</th>
                                                <th id="gstNo" class="text-center fw-bold sorting">GSTIN No</th>
                                                <th id="" class="text-center fw-bold">Head</th>
                                                <th class="text-center fw-bold">Total Credit Amount</th>
                                                <th class="text-center fw-bold">Total Debit Amount</th>
                                                <th class="text-center fw-bold">Closing Balance</th>
                                                <th class="text-center vlnSp" id="">Graphical View</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                                    <div id="rows_count" style="margin-top:10px"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div id="Loader"></div>
    <div class="modal fade" id="engineLogicModal" tabindex="-1" role="dialog" aria-labelledby="engineLogicModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="width: 80%; max-width: 900px;">
        <div class="modal-content" style="border-radius: 10px; border: none; overflow: hidden;">
            
            <div class="modal-header" style="background: linear-gradient(135deg, #337ab7, #17a2b8); color: white; border-bottom: none;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white; opacity: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="engineLogicModalLabel" style="font-weight: bold;">
                    <i class="fa-solid fa-diagram-project"></i> Universal Ledger Unification Engine
                </h4>
            </div>

            <div class="modal-body" style="background-color: #f4f6f9; padding: 30px;">
                
                <p class="text-center text-muted mb-4" style="font-size: 15px;">
                    This dashboard uses an advanced algorithm to identify and merge parties across all ERP modules. Here is how your data is processed in real-time.
                </p>

                <div class="row text-center">
                    
                    <div class="col-md-4">
                        <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); height: 100%;">
                            <div style="background: #e8f4f8; width: 60px; height: 60px; line-height: 60px; border-radius: 50%; margin: 0 auto 15px auto;">
                                <i class="fa-solid fa-database fa-2x text-info"></i>
                            </div>
                            <h5 style="font-weight: bold; color: #333;">1. Data Harvesting</h5>
                            <hr style="margin: 10px 0;">
                            <p style="font-size: 12px; color: #666; text-align: left;">
                                The system scans all active and historical master <!---tables--->:<br><br>
                                <span class="label label-primary">Suppliers</span> 
                                <span class="label label-warning">Vendors</span> 
                                <span class="label label-info">Transporters</span><br><br>
                                <span class="label label-danger">Other Creditors</span>
                                <span class="label label-success">All Debtors</span>
                                <span class="label" style="background-color: #6f42c1;">Employees</span>
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); height: 100%;">
                            <div style="background: #fff3cd; width: 60px; height: 60px; line-height: 60px; border-radius: 50%; margin: 0 auto 15px auto;">
                                <i class="fa-solid fa-magnifying-glass-chart fa-2x text-warning"></i>
                            </div>
                            <h5 style="font-weight: bold; color: #333;">2. Smart PAN Extraction</h5>
                            <hr style="margin: 10px 0;">
                            <p style="font-size: 12px; color: #666; text-align: left;">
                                The engine requires a PAN to link accounts. If the PAN field is empty, the system gracefully recovers it:
                            </p>
                            <div style="text-align: left; font-size: 12px; background: #fdfdfd; padding: 8px; border: 1px dashed #ddd; border-radius: 4px;">
                                <i class="fa-solid fa-id-card text-success"></i> <strong>Direct PAN:</strong> Used if available.<br>
                                <i class="fa-solid fa-circle-exclamation text-primary"></i> <strong>Extracted PAN:</strong> Sliced from the middle 10 digits of the GSTIN if PAN is missing.
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); height: 100%;">
                            <div style="background: #f8d7da; width: 60px; height: 60px; line-height: 60px; border-radius: 50%; margin: 0 auto 15px auto;">
                                <i class="fa-solid fa-filter-circle-xmark fa-2x text-danger"></i>
                            </div>
                            <h5 style="font-weight: bold; color: #333;">3. Ghost Record Purge</h5>
                            <hr style="margin: 10px 0;">
                            <p style="font-size: 12px; color: #666; text-align: left;">
                                To keep financial math pristine, the system blocks invalid data:
                            </p>
                            <ul style="font-size: 12px; color: #666; text-align: left; padding-left: 15px;">
                                <li>Blank Party Names are instantly blocked.</li>
                                <li>Empty or 'Not Available' PANs are dropped from unification to prevent false merging.</li>
                            </ul>
                        </div>
                    </div>

                </div>

                <div class="row mt-4" style="margin-top: 30px;">
                    <div class="col-md-12">
                        <div style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border-left: 5px solid #28a745;">
                            <h4 style="color: #28a745; font-weight: bold; margin-top: 0;">
                                <i class="fa-solid fa-object-group"></i> 4. The Unification Hub
                            </h4>
                            <p style="font-size: 13px; color: #555;">
                                Once cleaned, the system groups all roles by the unique PAN. It fetches live transactions from over <strong> All financial modules<!----20 different financial tables---></strong> (Vouchers, Adjustments,Payments, Discounting, Petty Cash, Penalties) and calculates a mathematically perfect opening and closing balance across all profiles.
                            </p>
                            
                            <div style="display: flex; justify-content: space-around; align-items: center; margin-top: 20px; background: #f9f9f9; padding: 15px; border-radius: 8px;">
                                <div class="text-center">
                                    <div class="label label-primary" style="font-size: 13px; padding: 8px;">Supplier A</div><br><br>
                                    <small class="text-muted">PAN: ASDFG1234A</small>
                                </div>
                                <i class="fa-solid fa-link text-muted fa-lg"></i>
                                <div class="text-center">
                                    <div class="label label-warning" style="font-size: 13px; padding: 8px;">Vendor A</div><br><br>
                                    <small class="text-muted">PAN: ASDFG1234A</small>
                                </div>
                                <i class="fa-solid fa-arrow-right-long text-success fa-2x"></i>
                                <div class="text-center" style="background: #d4edda; padding: 10px 20px; border-radius: 5px; border: 1px solid #c3e6cb;">
                                    <strong style="color: #155724; font-size: 15px;">One Unified Ledger</strong>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
            
            <div class="modal-footer" style="border-top: none; background-color: #f4f6f9; padding-top: 0;">
                <button type="button" class="btn btn-default" data-dismiss="modal">Got it!</button>
            </div>

        </div>
    </div>
</div>
</div>

<?php require_once('../../../new_footer.php'); ?>

<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });

    function storeCurrentPageURL() {
        sessionStorage.setItem('previousPageURLdrpay', window.location.href);
    }

    function mstSurp(current, start, typeS) {
        var altbsurch = $("#altbsurch").val();
        if (altbsurch === null || altbsurch === undefined || altbsurch === '') {
            load_data(current, start, typeS);
        } else {
            if (altbsurch.length >= 3) {
                load_data(current, start, typeS);
            }
        }
    }

    function srclear() {
        location.reload();
    }

    function load_data(current, start, srp) {
        if (typeof current === 'undefined' || current === '') {
            current = 1;
        }
        if (start != "" && typeof start !== 'undefined') {
            start = "<?php echo isset($_SESSION['pgNum']) ? $_SESSION['pgNum'] : '0'; ?>";
        } else {
            start = 0;
        }

        var caltype = srp;
        var limit = $('#maxRows').val() || 10;

        // Collect filter values to send securely to PHP
        var pan_numb = $("#pan_numb").val();
        var cust_name = $("#cust_name").val();
        var altbsurch = $("#altbsurch").val();

        // Determine sorting
        var sort_field = '';
        var sort_dir = 'DESC';

        if ($(".asc").length > 0) {
            sort_field = $(".asc").attr('id');
            sort_dir = "ASC";
        } else if ($(".desc").length > 0) {
            sort_field = $(".desc").attr('id');
            sort_dir = "DESC";
        }

        // Prepare the data payload (Dates removed)
        var ajaxData = {
            page: current,
            limit: limit,
            start: start,
            caltype: caltype,
            returntype: 'lst1',
            pan_numb: pan_numb,
            cust_name: cust_name,
            search: altbsurch,
            sort_field: sort_field,
            sort_dir: sort_dir
        };

        if (caltype == '99' || caltype == '999') {
            $.ajax({
                url: "downEXLpanReport.php",
                method: "POST",
                data: ajaxData,
                beforeSend: function() {
                    $("#loader").show();
                },
                xhrFields: {
                    responseType: 'blob'
                },
                success: function(data) {
                    setTimeout(function() {
                        $("#loader").hide();
                    }, 1000);
                    var blob = new Blob([data], {
                        type: 'text/csv'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'PAN_Wise_Report.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            });
        } else if (caltype == '88') {
            // Convert object to query string for GET request
            var queryString = $.param(ajaxData) + "&headType=All_PAN_Wise_Report";
            var url = "downPDFpanReport.php?" + queryString;
            window.open(url, '_blank');
        } else {
            $.ajax({
                url: "Ajax_getTableData.php",
                method: "POST",
                data: ajaxData,
                beforeSend: function() {
                    $("tbody").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>')
                },
                success: function(data) {
                    try {
                        var obj = jQuery.parseJSON(data);
                        $('tbody').html(obj['tbl']);
                        $('#rows_count').html(obj['pgHtml']);
                    } catch (e) {
                        console.error("Invalid JSON response", data);
                    }
                }
            });
        }
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function() {
        load_data();

        // Sorting click handler specific to headers with the .sorting class
        $('#directPayment th.sorting').on("click", function() {
            var isAsc = $(this).hasClass("asc");
            $('#directPayment th').removeClass('desc asc');

            if (isAsc) {
                $(this).addClass('desc');
            } else {
                $(this).addClass('asc');
            }
            load_data();
        });
    });
</script>
<script>
    function viewDetails(panNumber, jsonArrayString) {
        // Create a hidden form dynamically
        var form = document.createElement("form");
        form.target = "_blank"; // Opens in a new tab
        form.method = "POST";
        form.action = "party_ledger_details.php"; // Point this to your new PHP file

        // Add JSON input
        var jsonInput = document.createElement("input");
        jsonInput.type = "hidden";
        jsonInput.name = "source_ids_json";
        jsonInput.value = jsonArrayString;
        form.appendChild(jsonInput);

        // Add PAN input
        var panInput = document.createElement("input");
        panInput.type = "hidden";
        panInput.name = "pan_number";
        panInput.value = panNumber;
        form.appendChild(panInput);

        // Submit and remove
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    }
</script>