<?php
require_once('../../auth.php');
require_once('../../config.php');
include('journal_byme_count_fuction.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../workflownotif.php');
require_once '../../new_header.php';
?>
<title>Expense: Suryam Group</title>
<style type="text/css">
      .active {
            background: white;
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

      #listing_tableID th.actv,
      #listing_tableID td.actv {
            display: table-cell;
      }

      /**.table_column_filter */
      .table_column_filter .toggles input {
            margin: 0;
            margin-right: 10px;
      }

      .table_column_filter .toggles span {
            font-size: 12px;
      }

      /*Deenabandhu*/
      .dropdown-filter-dropdown {
            position: relative;
            display: inline-block;
      }

      .dropdown-filter-icon:hover {
            cursor: pointer;
      }

      .checkbox-container {
            max-height: 400px;
            overflow-y: scroll;
      }

      .dropdown-filter-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
            z-index: 1;
            padding-bottom: 5px;
            padding-top: 5px;
            padding-right: 5px;
            padding-left: 5px;
            top: 26px;
      }

      .dropdown-filter-content div {
            margin-top: 5px;
            margin-left: 5px;
            margin-right: 5px;
            margin-bottom: 5px;
      }

      .dropdown-filter-content div.dropdown-filter-search {
            margin-bottom: 10px;
            margin-top: 10px;
      }

      .dropdown-filter-content div.dropdown-filter-sort {
            padding-top: 5px;
            padding-bottom: 5px;
      }

      .dropdown-filter-content div.dropdown-filter-sort:hover {
            background-color: #e1e5e7;
            cursor: pointer;
      }

      .dropdown-filter-content div.dropdown-filter-sort span {
            margin-right: 5px;
            margin-left: 5px;
            margin-top: 5px;
            margin-bottom: 5px;
            color: #000000;
      }

      .pagination>li {
            float: left;
            list-style-type: none;
            cursor: pointer;
      }

      @media (min-width: 320px) and (max-width: 767px) {
            #listing_tableID thead {
                  position: sticky;
                  top: 0px;
                  z-index: 999;
                  background: #f9f9f9;
            }
      }

      #alltab .table-responsive {
            overflow-x: unset !important;
      }

      #pro_id thead {
            position: sticky;
            top: 50px;
            z-index: 999;
            background: #f9f9f9;
      }

      @media (min-width: 320px) and (max-width: 767px) {
            #pro_id thead {
                  position: sticky;
                  top: 0px;
                  z-index: 999;
                  background: #f9f9f9;
            }
      }
</style>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<div id="page-wrapper">
      <section class="top-sec" id="pageContent">
            <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                        <div class="panel tabbed-panel panel-info">
                              <div class="panel-heading clearfix p-0">
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 container" id="noactive">
                                          <ul class="nav nav-tabs">
                                                <li class="active" id="menu_all">
                                                      <a href="journallistbyme.php?journal_type=all" onclick="tabfunction('10')">All <span class="badge"><?php echo $count = countAllRecords($con, $sessionid, 1); ?></span> </a>
                                                </li>

                                                <li class="" id="menu_apprv"><a href="journallistbyme.php?journal_type=approval" onclick="tabfunction('1')">Approved <span class="badge"><?php echo $count =  checkpaymentcount($con, $sessionid, '1'); ?></span></a></li>

                                                <li class="" id="menu_pending"> <a href="journallistbyme.php?journal_type=pending" onclick="tabfunction('0')">Pending <span class="badge"><?php echo $count = countPendingRecords($con, $sessionid, 0); ?></span></a>
                                                </li>

                                                <li class="" id="menu_cancel"><a href="journallistbyme.php?journal_type=cancel" onclick="tabfunction('2')">Cancel <span class="badge"><?php echo $count =  checkpaymentcount($con, $sessionid, '2'); ?></span></a></li>

                                                <li class="" id="menu_recheck"><a href="journallistbyme.php?journal_type=recheck" onclick="tabfunction('3')">Recheck <span class="badge"><?php echo $count = checkpaymentcount($con, $sessionid, '3'); ?></span></a></li>
                                          </ul>
                                    </div>
                                    <input type="hidden" name="journal_type" id="journal_type" value="<?php echo $_GET['journal_type'] ?>">
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                          <h4 class="fw-bolder text-center">Journal Expense By Me</h4>
                                    </div>
                                    <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                          <div class="list_icon text-right mt-1" id="currentstatus">
                                                <a onclick="downloadexcel_all(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                <a onclick="downloadexcel(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                                <a href="<?php echo SITE_URL; ?>/basic/expense/panel/journalentry.php" class="btn btn-primary btn-xs fw-bolder">Old Add Journal Entry </a>

                                                <a href="<?php echo SITE_URL; ?>/basic/expense/JournalExpense/addJournalExpenseFrm.php" class="btn btn-primary btn-xs fw-bolder">Add Journal Entry </a>
                                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                                          </div>
                                    </div>
                              </div>
                              <div class="panel-body p-0">
                                    <div class="tab-content">
                                          <div class="tab-pane fade active in" id="alltab">
                                                <div class="tab-pane fade active in" id="listing_reqtab">
                                                      <div class="panel-heading">
                                                            <div class="row">
                                                                  <div class="form-row">
                                                                        <input type="hidden" id="currentstatus" value="">
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <label for="pname">Created From:</label>
                                                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" onChange="load_data('', 0)" />
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <label for="pname">Created To:</label>
                                                                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" onChange="load_data('', 0)" />
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <label for="rqst_fr">Request For:</label>
                                                                                    <select name="rqst_fr" id="rqst_fr" class="form-control select2" onChange="load_data('', 0)">
                                                                                          <option class="w3-opacity" value=""> ---Select Name--- </option>
                                                                                          <?php
                                                                                          $result = mysqli_query($con, "SELECT  `fullname` from  `mstr_emp` where  `status`='1' Group BY `fullname`");

                                                                                          while ($fetch = mysqli_fetch_object($result)) {
                                                                                                echo '<option value="' . $fetch->employee_name . '">' . $fetch->fullname . '</option>';
                                                                                          }
                                                                                          ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <label for="rqst_by">Request By:</label>
                                                                                    <select class="form-control select2" name="rqst_by" id="rqst_by" onChange="load_data('', 0)">
                                                                                          <option class="w3-opacity" value=""> ---Select Created By--- </option>

                                                                                          <option value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"><?php echo $_SESSION['ERP_SESS_FULLNAME']; ?></option>
                                                                                    </select>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <label for="req_no">Ref. No.</label>
                                                                                    <select class="form-control select2" name="req_no" id="req_no" onChange="load_data('', 0)">
                                                                                          <option class="w3-opacity" value="">---Select Ref No---</option>
                                                                                          <?php
                                                                                          $result =  mysqli_query($con, "SELECT ref_no   FROM exp_journal_entry WHERE `status` = '1' ORDER BY id DESC");
                                                                                          while ($fetch = mysqli_fetch_object($result)) {
                                                                                                echo '<option value="' . $fetch->ref_no . '">' . $fetch->ref_no . '</option>';
                                                                                          }
                                                                                          ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <label for="shtno">Exp Sheet No.</label>
                                                                                    <select class="form-control select2" name="shtno" id="shtno" onChange="load_data('', 0)">
                                                                                          <option class="w3-opacity" value=""> ---Select Sheet No--- </option>
                                                                                          <?php
                                                                                          $result =  mysqli_query($con, "SELECT shtno  FROM exp_journal_entry WHERE `status` = '1' ORDER BY id DESC");
                                                                                          while ($fetch = mysqli_fetch_object($result)) {
                                                                                                echo '<option value="' . $fetch->shtno . '">' . $fetch->shtno . '</option>';
                                                                                          }
                                                                                          ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <label for="tamnt">Total amount</label>
                                                                                    <input type="text" class="form-control" id="searchTamnt"
                                                                                          name="searchTamnt" placeholder="Search  Amount" onChange="load_data('', 0)">

                                                                              </div>
                                                                        </div>

                                                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                              <label for="pname">Search:</label>
                                                                              <div class="form-group input-group ">
                                                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                                                              <div class="text-center">
                                                                                    <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                                                              <div class="text-center">
                                                                                    <a class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                                              </div>
                                                                        </div>
                                                                  </div>
                                                                  <form class="" name="search" method="get" action="">
                                                                        <div class="form-row">
                                                                              <div class="col-lg-9 col-md-9 col-sm-9 col-xs-3">
                                                                              </div>
                                                                              <div class="col-lg-2 col-md-2 col-sm-4 col-xs-3">
                                                                                    <div class="num_rows">
                                                                                          <!--Show Numbers Of Rows -->
                                                                                          <select class="form-control" name="payment" id="maxRows" onChange="load_data()">
                                                                                                <option value="10" <?php if ($_SESSION['maxRow'] == '10') {
                                                                                                                              echo "selected";
                                                                                                                        } ?>>10</option>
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
                                                                              <div class="col-lg-1 col-md-1 col-sm-2 col-xs-3">
                                                                                    <div class="dropdown">
                                                                                          <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                                                  </form>
                                                            </div>
                                                      </div>
                                                      <div class="table-responsive">
                                                            <table class="table table-striped w-100" id='pro_id'>
                                                                  <thead>
                                                                        <tr style="background-color:#ADD8E6;">
                                                                              <th class="text-center" id="slno">Sl No.</th>
                                                                              <th class="text-center" id="req_no">Ref No.</th>
                                                                              <th class="text-center" id="exp_date">Expense Date</th>
                                                                              <th class="text-center" id="exp_no">Expense Sheet Number.</th>
                                                                              <th class="text-center" id="rqst_fr">Expense for.</th>
                                                                              <th class="text-center" id="total_amount">Total amount</th>
                                                                              <th class="text-center" id="rqst_by">Created By.</th>
                                                                              <th class="text-center">Created On</th>
                                                                              <th class="text-center" id="status">Status Details</th>
                                                                              <th class="text-center">Operation</th>
                                                                        </tr>
                                                                  </thead>
                                                                  <?php
                                                                  if (isset($_GET['journal_type']) && $_GET['journal_type'] == 'approval') {
                                                                        $result1 = "SELECT * FROM `exp_journal_entry` WHERE `status`='1'  and `entered_by`='$sessionid' AND `finl_aprvl`='1'";
                                                                  } else if ($_GET['journal_type'] == 'pending') {
                                                                        $result1 = "SELECT * FROM `exp_journal_entry` WHERE `status`='1'  and `entered_by`='$sessionid' AND `finl_aprvl` IN ('0','9') ";
                                                                  } else if ($_GET['journal_type'] == 'cancel') {
                                                                        $result1 = "SELECT * FROM `exp_journal_entry` WHERE `entered_by` = '$sessionid' AND `finl_aprvl` = '2'";
                                                                  } else if ($_GET['journal_type'] == 'recheck') {
                                                                        $result1 = "SELECT * FROM `exp_journal_entry` WHERE `status`='1'  and `entered_by`='$sessionid' AND `finl_aprvl`='3'";
                                                                  } else {

                                                                        $result1 = "SELECT * FROM `exp_journal_entry` WHERE `status`='1' and `entered_by`='$sessionid'";
                                                                  }
                                                                  ?>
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
      </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
      // Table column filter dynamic             
      $(document).ready(function() {
            $('#noactive').removeClass("active");
            var tab_link = window.location.href;
            var tab = tab_link.split('=')[1];
            if (tab == '') {
                  sessionStorage.setItem('current_status', 10);
                  $('#menu_all').addClass('active');
                  $('#menu_apprv').removeClass('active');
                  $('#menu_pending').removeClass('active');
                  $('#menu_cancel').removeClass('active');
                  $('#menu_recheck').removeClass('active');

            }
            if (tab == 'approve') {
                  sessionStorage.setItem('current_status', 1);
                  $('#menu_apprv').addClass('active');
                  $('#menu_all').removeClass('active');
                  $('#menu_pending').removeClass('active');
                  $('#menu_cancel').removeClass('active');
                  $('#menu_recheck').removeClass('active');

            } else if (tab == 'pending') {
                  sessionStorage.setItem('current_status', 0);
                  $('#menu_apprv').removeClass('active');
                  $('#menu_all').removeClass('active');
                  $('#menu_pending').addClass('active');
                  $('#menu_cancel').removeClass('active');
                  $('#menu_recheck').removeClass('active');

            } else if (tab == 'cancel') {
                  sessionStorage.setItem('current_status', 2);
                  $('#menu_apprv').removeClass('active');
                  $('#menu_all').removeClass('active');
                  $('#menu_pending').removeClass('active');
                  $('#menu_cancel').addClass('active');
                  $('#menu_recheck').removeClass('active');

            } else if (tab == 'recheck') {
                  sessionStorage.setItem('current_status', 3);
                  $('#menu_apprv').removeClass('active');
                  $('#menu_all').removeClass('active');
                  $('#menu_pending').removeClass('active');
                  $('#menu_cancel').removeClass('active');
                  $('#menu_recheck').addClass('active');
            } else {
                  sessionStorage.setItem('current_status', 10);
                  $('#menu_apprv').removeClass('active');
                  $('#menu_all').addClass('active');
                  $('#menu_pending').removeClass('active');
                  $('#menu_cancel').removeClass('active');
                  $('#menu_recheck').removeClass('active');

            }
            //GET ALL COLUMN NAMES
            let th = $('#pro_id th').map(function() {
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
                              $('#pro_id td, #pro_id th').show();
                              $('.table_column_filter .toggles :checkbox').prop('checked', true);
                        } else {
                              $('#pro_id td, #pro_id th').hide();
                              $('.table_column_filter .toggles :checkbox').prop('checked', false);
                        }
                        $('#pro_id td, #pro_id th').toggle(status);
                  } else {
                        $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                  }
            }
            $form.on('change', toggleColumn);
      });
      $(".table_filtericon").click("on", function() {
            $(".table_column_filter").toggleClass("open");
      });
</script>
<script type="text/javascript">
      var menuItems = document.querySelectorAll('.nav.nav-tabs li');
      menuItems.forEach(function(menuItem) {
            menuItem.addEventListener('click', function() {
                  // Remove the 'active' class from all menu items
                  menuItems.forEach(function(item) {
                        item.classList.remove('active');
                  });
                  // Add the 'active' class to the clicked menu item
                  this.classList.add('active');
            });
      });

      $(document).ready(function() {
            $('#searchTamnt').on('input', function() {
                  var searchValue = $(this).val().toLowerCase();

                  // Iterate through each row in the table with ID pro_id
                  $('#pro_id tbody tr').each(function() {
                        // Assuming the total amount is in the 5th column (index 4)
                        var totalAmount = $(this).find('td:eq(5)').text().toLowerCase();

                        // Show or hide the row based on the search value
                        if (totalAmount.includes(searchValue)) {
                              $(this).show();
                        } else {
                              $(this).hide();
                        }
                  });
            });
      });
</script>
<script>
      function storeCurrentPageURL() {
            sessionStorage.setItem('previousPageURLJrnlPay', window.location.href);
      }

      function load_data(current, start) {
            var limit = $('#maxRows').val();
            $('#pro_id td, #pro_id th').show();
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
            var pgNm = "reqforme";
            var journal_type = $('#journal_type').val();
            if (start != "") {
                  var start = "<?php echo $_SESSION['pgNum']; ?>";
            }
            var query = "<?php echo $result1; ?>";
            //  alert(query);           
            // Search panel section..............
            var fdt = $('#from_date').val();
            var tdt = $('#to_date').val();
            var rqst_fr = $('#rqst_fr').val();
            var rqst_by = $('#rqst_by').val();
            var req_no = $('#req_no').val();
            var shtno = $('#shtno').val();
            var altbsurch = $('#altbsurch').val();
            var total_amount = $('#searchTamnt').val();
            if (fdt != '' && tdt != '') {
                  query += " AND CAST(created_on AS date) >= '" + fdt + "' AND CAST(created_on AS date) <= '" + tdt + "'";
            } else if (fdt != '') {
                  query += " AND `created_on` = '" + fdt + "'";
            } else if (tdt != '') {
                  query += " AND `created_on` = '" + tdt + "'";
            }
            if (rqst_fr != '') {
                  query += " AND `employee_name` = '" + rqst_fr + "'";
            }

            if (rqst_by != '') {
                  query += " AND `entered_by` = '" + rqst_by + "'";
            }
            if (req_no != '') {
                  query += " AND `ref_no` = '" + req_no + "'";
            }
            if (shtno != '') {
                  query += " AND `shtno` = '" + shtno + "'";
            }
            if (total_amount != '') {
                  query += " AND `total_amount` = '" + total_amount + "'";
            }

            if (altbsurch != '') {

                  query += " AND (`created_on` LIKE '%" + altbsurch + "%' OR  `created_on` LIKE '%" + altbsurch + "%' OR `shtno` LIKE '%" + altbsurch +
                        "%' OR `employee_name` LIKE '%" + altbsurch + "%' OR `total_amount` LIKE '%" + altbsurch + "%' OR `entered_by` LIKE '%" + altbsurch + "%' OR `ref_no` LIKE '%" + altbsurch + "%' )";
            }

            var ascsortfield, ascsortfield, sortby, field = '';
            ascsortfield = $(".asc").attr('id');
            descsortfield = $(".desc").attr('id');
            if (ascsortfield) {
                  sortby = " ASC";
                  field = ascsortfield;
            } else if (descsortfield) {
                  sortby = " DESC";
                  field = descsortfield;
            } else {

                  if (journal_type == "hold") {
                        sortby = "GROUP BY id DESC"
                  } else if (journal_type == "pending") {
                        sortby = "ORDER BY `id` DESC";
                  } else {
                        sortby = "ORDER BY `id` DESC";
                  }
            }
            if (field == 'slno') {
                  query += " ORDER BY `id`";
            }
            if (field == 'req_no') {
                  query += " ORDER BY `ref_no`";
            }
            if (field == 'exp_date') {
                  query += " ORDER BY `dt`";
            }
            if (field == 'exp_no') {
                  query += " ORDER BY `shtno`";
            }
            if (field == 'rqst_fr') {
                  query += " ORDER BY `employee_name`";
            }
            if (field == 'total_amount') {
                  query += " ORDER BY `total_amount`";
            }
            if (field == 'rqst_by') {
                  query += " ORDER BY `entered_by`";
            }
            if (field == 'status') {
                  query += " ORDER BY status";
            }
            query += sortby;
            //  alert(query); 
            $.ajax({
                  url: "get_journal_byme_data.php",
                  method: "POST",
                  data: {
                        query: query,
                        page: current,
                        limit: limit,
                        pageName: pgNm,
                        start: start,
                        journal_type: journal_type
                  },
                  beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                  },
                  success: function(data) {

                        var obj = jQuery.parseJSON(data);
                        console.log(obj['tbl']);
                        $('tbody').html(obj['tbl']);
                        $('#rows_count').html(obj['pgHtml']);
                  }
            })
      }

      function navPage(current) {
            $('li.page-item').removeClass('active');
            $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            load_data(current);
      }
      $(document).ready(function() {
            load_data();
            $('#pro_id th').addClass('sorting');
      });
      $('#pro_id th').on("click", function() {
            if ($(this).hasClass("desc")) {
                  $('#pro_id th').removeClass('desc');
                  $('#pro_id th').removeClass('asc');
                  $(this).addClass('asc');
            } else {
                  $('#pro_id th').removeClass('desc');
                  $('#pro_id th').removeClass('asc');
                  $(this).addClass('desc');
            }
            load_data();
      });
      //  live search of total amount 
      $('#searchTamnt').on('input', function() {
            var searchValue = $(this).val().toLowerCase();
            $('#pro_id tbody tr').each(function() {
                  var totalAmount = $(this).find('td:eq(5)').text().toLowerCase();
                  if (totalAmount.includes(searchValue)) {
                        $(this).show();
                  } else {
                        $(this).hide();
                  }
            });
      });
</script>
<script>
      var tabtype = "<?php echo isset($_GET['journal_type']) ? $_GET['journal_type'] : ''; ?>";
      if (tabtype == "") {
            tabtype = 'all'
      }

      function tabfunction(val) {
            var tabvalue = val;
            sessionStorage.setItem('current_status', tabvalue);
      }

      function downloadexcel(empid) {
            var from_date = $('#from_date').val();
            var to_date = $('#to_date').val();
            var req_no = $('#req_no').val();
            var rqst_fr = $('#rqst_fr').val();
            var rqst_by = $('#rqst_by').val();
            var shtno = $('#shtno').val();
            var altbsurch = $('#altbsurch').val();
            var total_amount = $('#searchTamnt').val();
            var tabvalue = $('#journal_type').val();
            var empid = empid;
            if (tabvalue == '') {
                  var tabid = '10';
            } else if (tabvalue == 'approval') {
                  var tabid = 1;
            } else if (tabvalue == 'pending') {
                  var tabid = 0;
            } else if (tabvalue == 'cancel') {
                  var tabid = 2;
            } else if (tabvalue == 'recheck') {
                  var tabid = 3;
            } else {
                  var tabid = tabvalue;
            }
            window.location.replace("<?php echo SITE_URL; ?>/basic/expense/panel/journalbymeexcel.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&req_no=" + req_no + "&rqst_fr=" + rqst_fr + "&shtno=" + shtno + "&rqst_by=" + rqst_by + "&altbsurch=" + altbsurch + "&searchTamnt=" + total_amount + "&empid=" + empid);
            allActivity('Excel Data');
      }

      function downloadexcel_all(empid) {
            var from_date = $('#from_date').val();
            var to_date = $('#to_date').val();
            var req_no = $('#req_no').val();
            var rqst_fr = $('#rqst_fr').val();
            var rqst_by = $('#rqst_by').val();
            var shtno = $('#shtno').val();
            var altbsurch = $('#altbsurch').val();
            var total_amount = $('#searchTamnt').val();
            var tabvalue = $('#journal_type').val();
            var empid = empid;

            if (tabvalue == '') {
                  var tabid = '10';
            } else if (tabvalue == 'approval') {
                  var tabid = 1;
            } else if (tabvalue == 'pending') {
                  var tabid = 0;
            } else if (tabvalue == 'cancel') {
                  var tabid = 2;
            } else if (tabvalue == 'recheck') {
                  var tabid = 3;
            } else {
                  var tabid = tabvalue;
            }

            window.location.replace("<?php echo SITE_URL; ?>/basic/expense/panel/journalbymeexcelall.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&req_no=" + req_no + "&rqst_fr=" + rqst_fr + "&shtno=" + shtno + "&rqst_by=" + rqst_by + "&altbsurch=" + altbsurch + "&searchTamnt=" + total_amount + "&empid=" + empid);
            allActivity('All Excel Data');
      }
      // AJAX function to all activity || Santosh
      var module = "Expense";
      var sub_module = "Journal Entry Expense";
      var sub_sub_module = "Journal Expense By Me";
      var sub_sub_module2 = "Journal Expense By Me";
      var module_dtls = "expense/panel/journallistbyme.php";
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