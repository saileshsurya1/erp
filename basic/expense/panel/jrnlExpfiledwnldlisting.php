<?php
require_once('../../auth.php');
require_once('../../authadmin.php');
require_once('../../config.php');
require_once '../../new_header.php';
//======================================================================================
# Module Name: Finance Module
# Page Name: VendorAnomalyScore Entry List. 
# About Page: This page is used for Detect proxy payment and transction.
# Creation By: Sreedhar Panigrahi
# Creation Date: 29-08-2024
# Modification By: Sreedhar Panigrahi
# Modification Date:  
# Linked Page(s): Ajax_Vndpayment_proxList.php
# Database Tables: 
//======================================================================================

$sessionid = $_SESSION['ERP_SESS_ID'];
$curentDate = date('Y-m-d');
?>
<title>Journal Expense Report : Suryam Group</title>
<!--<link rel="stylesheet" href="table_style_newDesign.css">-->
<style type="text/css">
      #alltab .table-responsive {
            overflow-x: unset !important;
      }

      #DRrEntList thead {
            position: sticky;
            top: 50px;
            z-index: 999;
            background: #f9f9f9;
      }

      @media (min-width: 320px) and (max-width: 767px) {
            #DRrEntList thead {
                  position: sticky;
                  top: 0px;
                  z-index: 999;
                  background: #f9f9f9;
            }
      }
</style>

<div id="page-wrapper">
      <section class="top-sec animatePageIn" id="pageContent">
            <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                        <h4 class="alert-success my-1 p-1 text-center">Approved Journal Expense Report Employee Wise</h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                        <div class="panel tabbed-panel panel-info">

                              <div class="panel-body p-0">
                                    <div class="tab-content">
                                          <div class="" id="alltab">
                                                <div class="panel-heading">
                                                      <div class="row">
                                                            <form class="" name="search" method="get" action="">

                                                                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 p-0">
                                                                        <div class="input-group mb-1">
                                                                              <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                                                              <select class="form select2" name="empName" id="empName" onChange="load_data('1', 0,'1')">
                                                                                    <option value="">---Select Employee---</option>
                                                                                    <?php
                                                                                    $sqs = mysqli_query($con, "SELECT DISTINCT mstr_emp.id, mstr_emp.fullname, mstr_emp.designation, hr_employee_service_register.position, hr_department.dept_name FROM `mstr_emp` 
                                                                                LEFT JOIN `hr_employee_service_register` ON 
                                                                                (mstr_emp.mstr_ref_id = 0 AND mstr_emp.id = hr_employee_service_register.emp_name) 
                                                                                OR (mstr_emp.mstr_ref_id != 0 AND hr_employee_service_register.ref_id = mstr_emp.mstr_ref_id) 
                                                                                LEFT JOIN hr_department ON hr_employee_service_register.department_id = hr_department.id 
                                                                                WHERE mstr_emp.id != 0 ORDER BY mstr_emp.fullname ASC") or die(mysqli_error($con));

                                                                                    while ($rsm = mysqli_fetch_array($sqs)) {
                                                                                          $idds = $rsm['id'];
                                                                                          $fullname = $rsm['fullname'];
                                                                                          $position = $rsm['position'];
                                                                                          $designation = $rsm['designation'];
                                                                                          $dept_name = $rsm['dept_name'];

                                                                                          if ($fullname != '') {
                                                                                    ?>
                                                                                                <option value="<?php echo $idds; ?>">
                                                                                                      <?php echo "$fullname - $designation" . ' (' . $dept_name . ')'; ?>
                                                                                                </option>
                                                                                    <?php
                                                                                          }
                                                                                    }
                                                                                    ?>
                                                                              </select>
                                                                        </div>
                                                                  </div>


                                                                  <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                                                                        <div class="input-group num_rows ml-1">
                                                                              <!-- Input Group Addon with fa-list icon -->
                                                                              <span class="input-group-addon"><i class="fa-solid fa-list"></i></span>
                                                                              <select class="form-control" name="state" id="maxRows" style="width: 47px;padding: 1px;" onchange="load_data('1','0','1')">
                                                                                    <option value="10" <?php if ($_SESSION['maxRow'] == '10') {
                                                                                                                  echo "selected";
                                                                                                            } ?>>10</option>
                                                                                    <option value="20" <?php if ($_SESSION['maxRow'] == '20') {
                                                                                                                  echo "selected";
                                                                                                            } ?>>20</option>
                                                                                    <option value="30" <?php if ($_SESSION['maxRow'] == '30') {
                                                                                                                  echo "selected";
                                                                                                            } ?>>30</option>
                                                                                    <option value="25" <?php if ($_SESSION['maxRow'] == '25') {
                                                                                                                  echo "selected";
                                                                                                            } ?>>25</option>
                                                                                    <option value="50" <?php if ($_SESSION['maxRow'] == '50') {
                                                                                                                  echo "selected";
                                                                                                            } ?>>50</option>
                                                                                    <option value="100" <?php if ($_SESSION['maxRow'] == '100') {
                                                                                                                  echo "selected";
                                                                                                            } ?>>100</option>
                                                                                    <option value="200" <?php if ($_SESSION['maxRow'] == '200') {
                                                                                                                  echo "selected";
                                                                                                            } ?>>200</option>
                                                                              </select>
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                                                                        <div class="input-group">
                                                                              <a class="btn btn-bitbucket mr-2" onclick="srclear()"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                                        </div>
                                                                  </div>
                                                                  <?php if ($sessionid == 664 || $sessionid == 2) { ?>
                                                                        <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12">
                                                                              <?php
                                                                              $folderPath = 'uploads/Exp_journal_Download/';

                                                                              function getDirectorySize($dir)
                                                                              {
                                                                                    $size = 0;
                                                                                    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir)) as $file) {
                                                                                          $size += $file->getSize();
                                                                                    }
                                                                                    return $size;
                                                                              }

                                                                              if (is_dir($folderPath)) {
                                                                                    $totalSize = getDirectorySize($folderPath);
                                                                                    $Totalsize = round($totalSize / 1024 / 1024, 2) . " MB";

                                                                                    $alertClass = ($totalSize >= 2 * 1024 * 1024 * 1024) ? '#ff0000' : '#0030f0'; // Check if size is >= 2GB
                                                                              ?>
                                                                                    <small style="font-weight:bold">This Folder have total Size </small>(<i class="fa-regular fa-folder-open" style="color: #af285e;"></i><small style="color:#af285e">/basic/expense/panel/uploads/Exp_journal_Download/</small>) :
                                                                                    <i class="fa-solid fa-database fa-lg" style="color:<?php echo $alertClass; ?>"> <?php echo $Totalsize; ?> </i>



                                                                                    <i class="fa-solid fa-arrow-right-long fa-2xl"></i>
                                                                                    <button class="btn btn-dropbox" onclick="load_data(0,1,'888')"><i class="fa-solid fa-trash-can-arrow-up" style="color: #ffff;"></i> Clear </button>
                                                                              <?php
                                                                              } else {
                                                                                    echo "Folder does not exist.";
                                                                              }
                                                                              ?>

                                                                              <button class="btn btn-dropbox" id="downloadLogBtn">Download Error Log</button>
                                                                        </div>
                                                                  <?php } ?>


                                                            </form>
                                                      </div>
                                                </div>

                                                <div class="table-responsive">
                                                      <table class="table table-striped table-bordered table-hover w-100" id="DRrEntList">
                                                            <thead class="bg-dark">
                                                                  <tr>
                                                                        <th id="sn" class="text-center fw-bold">Sl. No</th>
                                                                        <th id="v_name" class="text-center fw-bold">Employee Name</th>
                                                                        <th id="pay_reqPng" class="text-center fw-bold">Department -Designation (Position)</th>
                                                                        <th id="pay_assign" class="text-center fw-bold">Last Approved Reqeust </th>
                                                                        <th id="pay_req" class="text-center fw-bold">Total Approved Amount</th>
                                                                        <th id="df" class="text-center fw-bold">Action</th>

                                                                  </tr>
                                                            </thead>
                                                            <tbody id="tbody">

                                                            </tbody>
                                                      </table>


                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                                                      <div id="rows_count"></div>
                                                </div>

                                          </div>
                                    </div>
                              </div>
                        </div>
                  </div>
            </div>

      </section>

      <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                  <div class="modal-content">
                        <!-- Modal Header -->
                        <div class="modal-header">
                              <h4 class="modal-title" id="exampleModalLabel">Download Detailed Excel Report</h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                              </button>
                        </div>

                        <!-- Modal Body -->
                        <div class="modal-body">
                              <!-- Notice -->
                              <small style="text-align:center; color:red; display:block; margin-bottom:10px; animation: blink 1s infinite;">
                                    While downloading the invoice (attachment), please select a date range of one year or less for faster and smoother processing.
                              </small>

                              <!-- Date Range Form -->
                              <form id="dateRangeForm" onsubmit="return false;">
                                    <div class="row">
                                          <!-- From Date -->
                                          <input type="hidden" class="form-control empid" name="empid" id="empid" readonly>
                                          <div class="col-md-6">
                                                <div class="form-group">
                                                      <label for="startdate">From Date:</label>
                                                      <input type="month" id="startdate" name="startdate" class="form-control" required>
                                                </div>
                                          </div>
                                          <!-- To Date -->
                                          <div class="col-md-6">
                                                <div class="form-group">
                                                      <label for="todate">To Date:</label>
                                                      <input type="month" id="todate" name="todate" class="form-control" required>
                                                </div>
                                          </div>
                                    </div>
                              </form>
                        </div>

                        <!-- Modal Footer -->
                        <div class="modal-footer">
                              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                              <button type="button" class="btn btn-danger" id="dwnReport" onclick="validateAndSubmit()">Download Report</button>
                              <div id="errorMessage" style="text-align:center; color:red; margin-top:10px;"></div>
                              <div id="errorMessage2" style="text-align:left; color:red; margin-top:10px;"></div>
                        </div>
                  </div>
            </div>
      </div>


      <div id="loader" style="display: none;">
            <div id="preloader-background">
                  <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in">
                        <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                  </svg>
            </div>
      </div>

</div>
<!-- CSS Animation -->
<style>
      @keyframes blink {
            0% {
                  opacity: 1;
            }

            50% {
                  opacity: 0.5;
            }

            100% {
                  opacity: 1;
            }
      }
</style>

<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>


<script>
      function validateAndSubmit() {
            const startdate = document.getElementById('startdate').value; // YYYY-MM
            const todate = document.getElementById('todate').value; // YYYY-MM

            if (!startdate) {
                  alert("Please select a 'From Date'.");
                  return false; // Stop execution if 'From Date' is missing
            }

            if (!todate) {
                  alert("Please select a 'To Date'.");
                  return false; // Stop execution if 'To Date' is missing
            }

            const fromDate = new Date(startdate + '-01'); // Add day for parsing
            const toDate = new Date(todate + '-01');
            const currentDate = new Date(); // Current date

            // Get the first day of the current month
            const currentMonth = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1);

            // VALIDATION 1: From Date should NOT be greater than To Date
            if (fromDate > toDate) {
                  alert("'From Date' cannot be later than 'To Date'.");
                  return false;
            }

            // VALIDATION 2: 'To Date' should not exceed the last day of the current month
            const lastDayOfCurrentMonth = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 0);
            if (toDate > lastDayOfCurrentMonth) {
                  alert("'To Date' cannot be in the future.");
                  return false;
            }

            // VALIDATION 3: Date range should not exceed 1 year
            const oneYearLater = new Date(fromDate);
            oneYearLater.setFullYear(oneYearLater.getFullYear() + 1);

            if (toDate > oneYearLater) {
                  alert("Date range cannot exceed 1 year.");
                  return false;
            }

            // If all validations pass
            alert("Date range is valid. Proceeding with download...");

            // **CALL load_data(0,1,999) if validation succeeds**

            load_data(0, 1, 999);
            return true;
      }

      function Assignvalue(empId, isPresent) {
            if (empId !== '') {
                  $("#empid").val(empId); // Assign value to input
            } else {
                  alert('Invalid request. Please try again or contact the support team!');
                  return;
            }
            if (isPresent == 0) {
                  alert('This employee has no requests available or has not made any requests yet. Do you still want to proceed with the download?');
            }
      }

      function srclear() {
            $("#empName").prop("selectedIndex", 0).trigger("change");
      }

      function load_data(current, start, typeS) {
            var caltype = typeS;
            var limit = $('#maxRows').val();

            // Construct Query
            var query = `SELECT DISTINCT mstr_emp.id, mstr_emp.fullname, mstr_emp.designation, hr_employee_service_register.position, hr_department.dept_name FROM mstr_emp LEFT JOIN hr_employee_service_register  ON (mstr_emp.mstr_ref_id = 0 AND mstr_emp.id = hr_employee_service_register.emp_name)  OR (mstr_emp.mstr_ref_id != 0 AND hr_employee_service_register.ref_id = mstr_emp.mstr_ref_id) LEFT JOIN hr_department ON hr_employee_service_register.department_id = hr_department.id WHERE mstr_emp.id != 0 `;

            var dk = 'all';
            var empName = $("#empName").val();

            if (empName !== '') {

                  query += ` AND mstr_emp.id = '${empName}'`;
            }

            query += " ORDER BY mstr_emp.id ASC ";


            if (caltype == 999) {

                  var employeeId = $("#empid").val();
                  const startdate = document.getElementById('startdate').value; // YYYY-MM
                  const todate = document.getElementById('todate').value; // YYYY-MM

                  $.ajax({
                        url: "<?php echo SITE_URL; ?>/basic/expense/panel/JrnlExppayment_InvAttachDwnld.php",
                        method: "POST",
                        data: {
                              action: 'InvCreateDownload',
                              startdate: startdate,
                              todate: todate,
                              EmplyeeId: employeeId
                        },
                        beforeSend: function() {
                              $('#errorMessage').text('');
                              $('#errorMessage2').text('');
                              $("#loader").show();
                        },
                        success: function(response) {
                              setTimeout(function() {
                                    $("#loader").hide();
                              }, 1000);
                              // console.log("AJAX Response:", response); // Log the entire response object
                              try {
                                    // Check if response is a valid JSON object
                                    response = JSON.parse(response);


                                    if (response.success) {
                                          $('#errorMessage').text(response.message).css('color', 'green');
                                          if (response.downloadUrl) { // Check if downloadUrl exists
                                                const downloadUrl = response.downloadUrl;
                                                // console.log("Download URL:", downloadUrl);

                                                // Decode the URL if necessary
                                                const decodedUrl = decodeURIComponent(downloadUrl);
                                                const a = document.createElement('a');
                                                a.href = decodedUrl;
                                                a.download = decodedUrl.split('/').pop();
                                                document.body.appendChild(a);
                                                a.click();
                                                document.body.removeChild(a);
                                          } else {
                                                console.error("Download URL not found in response.");
                                                $('#errorMessage').text("Download URL not found in response.").css('color', 'red');
                                          }

                                          if (response.ErrorPrints && response.ErrorPrints.length > 0) {
                                                let errorList = '<ol class="list-group list-group-item">';
                                                response.ErrorPrints.forEach(error => {
                                                      errorList += `<li class="list-group-item-danger">${error}</li>`;
                                                });
                                                errorList += '</ol>';

                                                $('#errorMessage2').html(errorList);
                                          }

                                    } else {
                                          $('#errorMessage').text(response.message).css('color', 'red');
                                          if (response.ErrorPrints && response.ErrorPrints.length > 0) {
                                                let errorList = '<ol class="list-group list-group-item">';
                                                response.ErrorPrints.forEach(error => {
                                                      errorList += `<li class="list-group-item-danger">${error}</li>`;
                                                });
                                                errorList += '</ol>';

                                                $('#errorMessage2').html(errorList);
                                          }
                                    }
                              } catch (error) {
                                    console.error("Error parsing JSON response:", error);
                                    $('#errorMessage').text("Error parsing JSON response.").css('color', 'red');
                              }
                        },
                        error: function(xhr, status, error) {
                              $('#loader').hide();
                              console.error("AJAX Error:", xhr, status, error);
                              $('#errorMessage').text("Error: " + error).css('color', 'red');
                        }
                  });
                  allActivity('Download');
            } else if (caltype == 888) {
                  event.preventDefault();
                  $.ajax({
                        url: "<?php echo SITE_URL; ?>/basic/expense/panel/JrnlExppayment_InvAttachDwnld.php",
                        method: "POST",
                        data: {
                              action: 'FolderClearDelet',
                        },
                        beforeSend: function() {
                              $("#loader").show();
                        },
                        success: function(response) {
                              setTimeout(function() {
                                    $("#loader").hide();
                              }, 1000);
                              try {
                                    let res = JSON.parse(response); // Parse JSON response
                                    if (res.success) {
                                          alert(res.message); // Show success message
                                    } else {
                                          alert("Error: " + res.message); // Show error message
                                    }
                              } catch (e) {
                                    console.error("Failed to parse response:", e);
                                    alert("Unexpected error occurred. Check console for details.");
                              }
                              location.reload(true);
                        },
                        error: function(xhr, status, error) {
                              console.error("AJAX Error:", error);
                              alert("Failed to clear folder. Please try again.");
                        }
                  });
            } else {
                  $.ajax({
                        url: "<?php echo SITE_URL; ?>/basic/expense/panel/Ajax_JrnlExppayment_List.php",
                        method: "POST",
                        data: {
                              query: query,
                              page: current,
                              limit: limit,
                              start: start,
                              pageNam: dk
                        },
                        beforeSend: function() {
                              // Use a dedicated loader div instead of adding a div inside tbody
                              $('#tbody').html(`
                              <div id="preloader-background">
                                    <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                                    <svg id="centre-logo" width="0.833in" height="0.931in">
                                          <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                                    </svg>
                              </div>
                              `);
                        },
                        success: function(data) {
                              $('#tbody').html(''); // Remove loader after success

                              try {
                                    var obj = jQuery.parseJSON(data);
                                    if (obj.error) {
                                          console.error('Error: ' + obj.error);
                                          alert('Error: ' + obj.error);
                                    } else {
                                          $('tbody').html(obj['tbl']);
                                          $('#rows_count').html(obj['pgHtml']);
                                    }
                              } catch (e) {
                                    console.error('Invalid JSON: ' + data);
                                    alert('Error: Invalid server response. Please try again later.');
                              }
                        },
                        error: function(xhr, status, error) {
                              $('#preloader-background').remove(); // Ensure loader is removed on error
                              console.error('AJAX Error: ' + status + ' - ' + error);
                              alert('AJAX Error: ' + status + ' - ' + error);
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
            load_data(1, '', '');
            $('#maxRows').change(function() {
                  load_data('1', '', '1');
            });

            $('#exampleModal').on('hidden.bs.modal', function() {
                  $('#dateRangeForm').find('input[type="month"], input[type="hidden"]').val('');
                  $('#errorMessage').text('');
                  $('#errorMessage2').text('');
                  $('#dwnReport').prop('disabled', false);
            });


            document.getElementById("downloadLogBtn").addEventListener("click", function() {
                  window.location.href = 'download_error_logSree.php'; // Trigger the PHP script to serve the file
            });


      });
      // AJAX function to all activity || Santosh
      var module = "Expense";
      var sub_module = "Journal Expense Attchments";
      var sub_sub_module = "Employee Expense Wise";
      var sub_sub_module2 = "Approved Journal Expense Report Employee Wise";
      var module_dtls = "expense/panel/jrnlExpfiledwnldlisting.php";
      var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
      var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";

      function allActivity(action) {
            $.ajax({
                  url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
                  method: 'POST',
                  data: {
                        module: module,
                        sub_module: sub_module,
                        sub_sub_module: sub_sub_module,
                        sub_sub_module2: sub_sub_module2,
                        sts_dtls: action,
                        module_dtls: module_dtls,
                        ip_address: ip_address,
                        sessionid: sessionid
                  },
                  success: function(response) {
                        console.log('All Activity:', response);
                  },
                  error: function(xhr, status, error) {
                        console.error('Error in All Activity AJAX request:', error);
                  }
            });
      }
      //End
</script>