<?php 
      require_once('../../auth.php');
      require_once('../../config.php');
      include_once('../../approvalmatrixfunction.php');
      require_once('../../new_header.php');
 ?> 
  <?php

    $lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all_req';
    $sessionid =$_SESSION['ERP_SESS_ID'];
    $add_menu= ['all_req','epc_req','resco_req'];
    
    //FOR COUNTING.....
    if (in_array($lo_type, $add_menu)) {
      $all_req = mysqli_query($con, "SELECT x.id FROM coll_collection_assignment_resp AS x  WHERE x.id !='' ");
      $epc_req = mysqli_query($con, "SELECT x.id FROM coll_collection_assignment_resp AS x  WHERE x.id !='' AND x.payment_type ='EPC'");
      $resco_req = mysqli_query($con, "SELECT x.id FROM coll_collection_assignment_resp AS x  WHERE x.id !='' AND x.payment_type ='RESCO'");
      $all_req_total = mysqli_num_rows($all_req); 
      $epc_req_total = mysqli_num_rows($epc_req); 
      $resco_req_total = mysqli_num_rows($resco_req); 
    }
    

    if (isset($_GET['edit_id']) && isset($_GET['status'])) {
    
        try {
    
            mysqli_begin_transaction($con);
    
            $edit_id   = intval($_GET['edit_id']);
            $status    = intval($_GET['status']);
            $updated_by = $_SESSION['ERP_SESS_ID'];
            $updated_on = date('Y-m-d H:i:s');
            $ip_address = $_SERVER['REMOTE_ADDR'];
            $lo_type = $_GET['lo_type'] ?? 'all_req';
    
            if (!in_array($status, [0, 1])) {
                throw new Exception("Invalid status value");
            }
    
    
            $remarks = ($status == 1)
                ? "Status changed to Active"
                : "Status changed to Inactive";
    
    
            mysqli_query($con, "UPDATE coll_collection_assignment_resp 
                                SET status='$status' 
                                WHERE id='$edit_id'");
    
            mysqli_query($con, "INSERT INTO coll_collection_assignment_resp_hsty 
                (coll_id, action_by, status, remarks, msg, created_on, ip_add) 
                VALUES 
                ('$edit_id', '$updated_by', '$status', '$remarks', 'Successfully Status changed', '$updated_on', '$ip_address')");
    
            mysqli_commit($con);
    
            echo "<script>
                    window.location.href='resp_payment_assign_list.php?lo_type=".$lo_type."';
                  </script>";
    
        } catch (Exception $e) {
    
            mysqli_rollback($con);
    
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                Swal.fire({
                                    title: 'Error',
                                    text: 'Error creating records. Please try again.',
                                    icon: 'error',
                                    confirmButtonColor: '#d33'
                                }).then(function() {
                                    window.location.replace('resp_payment_assign_list.php?lo_type=".$lo_type."');
                                });
                            });
                        </script>";
        }
    }

  ?>
  
  <?php
    // Define the tabs and their configurations
    $tabs = [
      'all_req' => [
          'label' => 'ALL',
          'badge_count' => $all_req_total,
          'header' => 'ALL RESP PERSON FOR PAYMENT ASSIGNMENT',
          'condition' => in_array($lo_type, $add_menu),
          'view_type' => 'show',
          'query_cond' => " ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],
      'epc_req' => [
          'label' => 'EPC',
          'badge_count' => $epc_req_total,
          'header' => 'EPC RESP PERSON FOR PAYMENT ASSIGNMENT',
          'condition' => in_array($lo_type, $add_menu),
          'view_type' => 'show',
          'query_cond' => " AND x.payment_type ='EPC' ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],
      'resco_req' => [
          'label' => 'RESCO',
          'badge_count' => $resco_req_total,
          'header' => 'RESCO RESP PERSON FOR PAYMENT ASSIGNMENT',
          'condition' => in_array($lo_type, $add_menu),
          'view_type' => 'show',
          'query_cond' => " AND x.payment_type ='RESCO' ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],
    ];

    // Get the current tab from the URL
    $current_tab = $_GET['lo_type'] ?? '';
  ?>
 <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 <?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
  <title><?php echo $tabs[$current_tab]['header']; ?></title>
 <?php endif; ?>
<style type="text/css">

/* PAGE */
#page-wrapper {
  overflow: hidden;
}

.error {
  border: 2px solid red;
}

.size_td{
  width: 10% !important;
}

.size_table{
  width: 50% !important;
}

/* TABLE SCROLL */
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

/* STICKY HEADER */
.table-responsive thead th {
  position: sticky;
  top: 0;
  z-index: 2;
  background-color: #e1e0e0; 
}

/* TABLE */
#listing_tab {
  width: 100%;
  table-layout: auto; 
}

.table td, .table th {
  white-space: nowrap; 
}

/* RESPONSIVE */
@media (max-width: 768px) {
  #listing_tab {
    display: table;
  }
  #listing_tab th, #listing_tab td {
    display: table-cell; 
    white-space: nowrap; 
  }
}

@media (max-width: 480px) {
  .table-responsive {
    overflow-x: auto; 
  }
}

/* ACTION COLUMN */
.side {
  display: flex; 
  justify-content: flex-end;
  align-items: center;
  gap: 8px;
}

th#act {
  width: 7%;
}

/* TEXT BREAK */
.break-3 {
  display: inline-block;
  width: 22ch;
  white-space: normal;
  word-wrap: break-word;
}

/* FILTER DROPDOWN */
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

.table_column_filter{
  right: 0;
  padding: 0;
  box-shadow: unset;
  border: unset;
  top: 60px;
  position: absolute;
  z-index: 9999;
  display: none;
}

.table_column_filter.open{
  display:block;
}

/* ========================= */
/* TOGGLE SWITCH FINAL */
/* ========================= */

.switch {
  position: relative;
  display: inline-block;
  width: 75px;
  height: 26px;
}

.switch input {
  display: none;
}

/* BACKGROUND */
.slider {
  position: absolute;
  cursor: pointer;
  top: 0; left: 0; right: 0; bottom: 0;
  background-color: #d9534f; /* RED = INACTIVE */
  transition: 0.4s;
  border-radius: 34px;
}

/* CIRCLE WITH ICON */
.slider:before {
  position: absolute;
  content: "❮";   /* INACTIVE ICON */
  height: 20px; 
  width: 20px;
  left: 3px; 
  bottom: 3px;
  background-color: white;
  color: #d9534f;
  font-size: 12px;
  font-weight: bold;
  text-align: center;
  line-height: 20px;
  border-radius: 50%;
  transition: 0.4s;
}

/* ACTIVE STATE */
input:checked + .slider {
  background-color: #5cb85c; /* GREEN = ACTIVE */
}

/* MOVE CIRCLE + CHANGE ICON */
input:checked + .slider:before {
  transform: translateX(48px);
  content: "❯";   /* ACTIVE ICON */
  color: #5cb85c;
}

/* OPTIONAL TEXT (KEEP OR REMOVE) */
.slider:after {
  content: 'INACTIVE';
  color: white;
  font-size: 9px;
  font-weight: bold;
  position: absolute;
  right: 8px;
  top: 5px;
}

input:checked + .slider:after {
  content: 'ACTIVE';
  left: 8px;
  right: auto;
}

</style>
   <div id="page-wrapper">
      <section class="top-sec" id="pageContent">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
            <?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
            <h4 class="alert-success my-1 p-1 text-center"><?php echo $tabs[$current_tab]['header']; ?></h4>
            <?php endif; ?>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel tabbed-panel panel-info">
              <div class="panel-heading clearfix p-0">
                <?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
                  <!-- <h4 class="my-1 p-1 text-center"><?php echo $tabs[$current_tab]['header']; ?></h4> -->
                 <?php endif; ?>
                 <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                    <ul class="nav nav-tabs" id="tab">
                      <?php foreach ($tabs as $key => $tab): ?>
                        <?php if ($tab['condition']): ?>
                          <li class="<?php echo ($current_tab === $key) ? 'active' : ''; ?>">
                            <a href="resp_payment_assign_list.php?lo_type=<?php echo $key; ?>" aria-expanded="true">
                              <?php echo $tab['label']; ?> 
                              <span class="badge"><?php echo $tab['badge_count']; ?></span>
                            </a>
                          </li>
                        <?php endif; ?>
                      <?php endforeach; ?>
                    </ul>
                 </div>
                 <div class=" col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
                    <div class="list_icon text-right mr-1">
                      <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type']?>">
                      <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadFile('payment_assign_resp_pdf.php', 'payment_assign_resp_pdf.pdf')"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                      <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" onclick="downloadFile('payment_assign_rescp_excel.php', 'payment_assign_rescp_Excel.csv')"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                      <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadFile('payment_assign_resco_all_excel.php', 'payment_assign_resco_ALL_Excel.csv')"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                      <a href="add_resp_payment_assign.php" class="btn btn-primary btn-xs fw-bolder">ADD RESP</a>
                    </div>
                 </div>
              </div>
              <!--...... table.... --> 
              <div class="panel-body p-0">
                <div class="tab-content">
                   <div class="p-1">
                      <div class="row">
                         <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group mb-1">
                              <input type="date" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date" autocomplete="off">
                            </div>
                         </div>
                         <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group mb-1">
                              <input type="date" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" autocomplete="off">
                            </div>
                         </div>
                         
                         <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group mb-1">
                             <select name="resp_name" id="resp_name" class="form-control select2">
                              <option value="">--EMP NAME--</option>
                                <?php echo getEmployeeselectOption($con); ?>
                             </select>
                           </div>
                         </div>
                         <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group mb-1">
                              <select name="paymt_typ" id="paymt_typ" class="form-control select2">
                                <option value="">--PAYMENT TYPE--</option>
                                <option value="EPC">EPC</option>
                                <option value="RESCO">RESCO</option>
                              </select>
                            </div>
                         </div>
                         <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group mb-1">
                              <select name="status" id="status" class="form-control select2">
                                <option value="">--STATUS--</option>
                                <option value="1">ACTIVE</option>
                                <option value="0">INACTIVE</option>
                              </select>
                            </div>
                         </div>
                         <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group mb-1">
                               <select name="created_by" id="created_by" required class="form-control select2">
                                  <option value=''>---CREATED BY---</option>
                                  <?php echo getEmployeeselectOption($con); ?>
                              </select>  
                            </div>
                         </div>
                         <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                            <div class="input-group mb-1 custom-search-form">
                              <input type="text" id="search_input_all" placeholder="Search.." class="form-control">
                              <span class="input-group-btn">
                                <button class="btn btn-primary" type="button">
                                    <i class="fa fa-search"></i>
                                </button>
                              </span>
                            </div>
                         </div>
                         <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                            <div class="num_rows mb-1">
                               <!--Show Numbers Of Rows -->
                               <select class="form-control " name="state" id="maxRows">
                                  <option value="10">10</option>
                                  <option value="25">25</option>
                                  <option value="50">50</option>
                                  <option value="100">100</option>
                                  <option value="200">200</option>
                                  <option value="5000">Show ALL Rows</option>
                               </select>
                            </div>
                         </div>
                         <div class="col-lg-8 col-md-10 col-sm-12 col-xs-12">
                            <div class="pull-right">
                                <a class="btn btn-bitbucket mr-2 pull-left" onClick="resetAndReload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                   </div>
                   <div class="panel-body p-0" id="resultDetails">
                      <div class="tab-content">
                         <div class="tab-pane fade active in" id="tab-info-1">
                            <div class="table-responsive">
                               <table class="table table-bordered w-100" id="listing_tab">
                                  <thead class="bg-dark">
                                   <tr>
                                    <th id="id" class="text-center sorting">SL.NO</th>
                                    <th id="emp_name" class="text-center sorting">EMP Name</th>
                                    <th id="pay_ty" class="text-center sorting">Payment Type</th>
                                    <th id="buff_dy" class="text-center sorting">Buffer Days</th>
                                    <th id="c_by" class="text-center sorting">Created By</th>
                                    <th id="c_on" class="text-center sorting">Created On</th>
                                     <th id="sta" class="text-center sorting">Status</th> 
                                    <th id="act" class="text-center sorting">Operation</th>
                                   </tr>
                                  </thead>
                                  <tbody id="all_data">
                                  <?php 
                                    if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): 

                                      $allquery = [$current_tab => "SELECT x.*, a.`fullname` as emp_name, b.`fullname` as c_by FROM `coll_collection_assignment_resp` x INNER JOIN `mstr_emp` a ON x.`resp_name`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` WHERE x.id !='' {$tabs[$current_tab]['query_cond']} "];

                                    endif; 

                                    $lo_type = $_GET['lo_type'] ?? '';
                                    $res = $allquery[$lo_type] ?? $allquery[$current_tab] ?? null;
                                  ?>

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
   <!-- /#page-wrapper -->
 <?php require_once('../../new_footer.php'); ?>


<script type="text/javascript">
  (function ($) {
    // Initialize column filter
    function initColumnFilter() {
      const lo_type = $('#lo_type').val();
      const prefix = 'Paymt_assignMSTR_' + lo_type + '_';
      // Map th IDs to their text content for filter labels
      const th = $('#listing_tab th').map(function () {
        return {
          id: $(this).attr('id'),
          text: $(this).text().trim()
        };
      }).get();

      // Generate checkboxes, including "All"
      $('.table_column_filter .toggles').empty().append(
        `<label>
          <input type="checkbox" value="all">
          <span>All</span>
        </label>` +
        $.map(th, function (ele) {
          return `<label>
                    <input type="checkbox" value="${ele.id}">
                    <span>${ele.text}</span>
                  </label>`;
        }).join('')
      );

      const $form = $('.table_column_filter .toggles :checkbox');

      // Save column visibility state to sessionStorage
      function saveColumnVisibilityState() {
        const columnStates = {};
        $form.each(function () {
          const colId = $(this).val();
          columnStates[colId] = $(this).prop('checked');
        });
        console.log('Saving column visibility state:', columnStates);
        sessionStorage.setItem(prefix + 'col_visibility', JSON.stringify(columnStates));
      }

      // Restore column visibility state from sessionStorage
      function restoreColumnVisibilityState() {
        const savedState = sessionStorage.getItem(prefix + 'col_visibility');
        console.log('Restoring column visibility state:', savedState);
        if (savedState) {
          const columnStates = JSON.parse(savedState);
          $form.each(function () {
            const colId = $(this).val();
            if (columnStates.hasOwnProperty(colId)) {
              const isChecked = columnStates[colId];
              $(this).prop('checked', isChecked);
              console.log(`Restoring column ${colId}: ${isChecked}`);
              if (colId === 'all') {
                $('#listing_tab td, #listing_tab th').toggle(isChecked);
                $form.not('[value="all"]').prop('checked', isChecked);
              } else {
                const colIndex = th.findIndex(item => item.id === colId);
                if (colIndex >= 0) {
                  $('#listing_tab td:nth-child(' + (colIndex + 1) + '), #listing_tab th:nth-child(' + (colIndex + 1) + ')').toggle(isChecked);
                } else {
                  console.warn(`Column ${colId} not found in table headers`);
                }
              }
            }
          });
          // Ensure "All" checkbox reflects the state of other checkboxes
          const allChecked = $form.not('[value="all"]').length === $form.not('[value="all"]').filter(':checked').length;
          $('.table_column_filter .toggles input[value="all"]').prop('checked', allChecked);
        } else {
          console.log('No saved state found, showing all columns');
          $form.prop('checked', true);
          $('#listing_tab td, #listing_tab th').show();
          saveColumnVisibilityState();
        }
      }

      // Clear column visibility state
      function clearColumnVisibility() {
        sessionStorage.removeItem(prefix + 'col_visibility');
        $form.prop('checked', true);
        $('#listing_tab td, #listing_tab th').show();
        saveColumnVisibilityState();
      }

      // Bind event handlers
      $form.on('change', function (event) {
        let value = event.target.value;
        let status = event.target.checked;
        console.log(`Toggling column ${value}: ${status}`);
        if (value === 'all') {
          $('#listing_tab td, #listing_tab th').toggle(status);
          $form.prop('checked', status);
        } else {
          const index = th.findIndex(item => item.id === value);
          if (index >= 0) {
            $('#listing_tab td:nth-child(' + (index + 1) + '), #listing_tab th:nth-child(' + (index + 1) + ')').toggle(status);
          } else {
            console.warn(`Column ${value} not found in table headers`);
          }
          const allChecked = $form.not('[value="all"]').length === $form.not('[value="all"]').filter(':checked').length;
          $('.table_column_filter .toggles input[value="all"]').prop('checked', allChecked);
        }
        saveColumnVisibilityState();
      });

      $('.table_filtericon').on('click', function () {
        $('.table_column_filter').toggleClass('open');
      });

      $(document).on('click', function (e) {
        if (!$(e.target).closest('.table_column_filter, .table_filtericon').length) {
          $('.table_column_filter').removeClass('open');
        }
      });

      // Initial restoration of column visibility
      setTimeout(() => {
        restoreColumnVisibilityState();
      }, 200);

      // Expose functions for external use
      return {
        restoreColumnVisibilityState: restoreColumnVisibilityState,
        clearColumnVisibility: clearColumnVisibility
      };
    }

    // Expose initColumnFilter globally
    window.columnFilter = initColumnFilter();
  })(jQuery);
</script>
<script type="text/javascript">
  // Load data for table
  var global="";
  function load_data(current, start) {
    var lo_type = $('#lo_type').val();

    // Save filter values and page number to sessionStorage
    sessionStorage.setItem('Paymt_assignMSTR_' + lo_type + '_from_date', $("#from_date").val());
    sessionStorage.setItem('Paymt_assignMSTR_' + lo_type + '_to_date', $("#to_date").val());
    sessionStorage.setItem('Paymt_assignMSTR_' + lo_type + '_resp_name', $("#resp_name").val());
    sessionStorage.setItem('Paymt_assignMSTR_' + lo_type + '_paymt_typ', $("#paymt_typ").val());
    sessionStorage.setItem('Paymt_assignMSTR_' + lo_type + '_created_by', $("#created_by").val());
    sessionStorage.setItem('Paymt_assignMSTR_' + lo_type + '_status', $("#status").val());
    sessionStorage.setItem('Paymt_assignMSTR_' + lo_type + '_search_input_all', $("#search_input_all").val().trim());
    sessionStorage.setItem('Paymt_assignMSTR_' + lo_type + '_maxRows', $("#maxRows").val());
    sessionStorage.setItem('Paymt_assignMSTR_' + lo_type + '_current_page', current || 0);

    var query = "<?php echo $res; ?>";
    var pg_type = lo_type;
    var fromDate = $("#from_date").val();
    var toDate = $("#to_date").val();
    var resp_name = $('#resp_name').val();
    var paymt_typ = $('#paymt_typ').val();
    var search_input_all = $('#search_input_all').val().trim();
    var created_by = $('#created_by').val();
    var status = $('#status').val();

    if (fromDate != '' && toDate != '') {
      query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
    }
    if (resp_name != '') {
      query += " AND x.resp_name ='" + resp_name + "' ";
    }
    if (paymt_typ != '') {
      query += " AND x.payment_type ='" + paymt_typ + "' ";
    }
    if (created_by != '') {
      query += " AND x.created_by ='" + created_by + "' ";
    }
    if (status != '') {
      query += " AND x.status ='" + status + "' ";
    }

    if (search_input_all !== '') {
      var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD', 'DD-MM-YYYY HH:mm:ss'];
      var is_date = false;
      for (var i = 0; i < possible_formats.length; i++) {
        var format = possible_formats[i];
        var date = moment(search_input_all, format, true);
        if (date.isValid()) {
          if (format === 'DD-MM-YYYY HH:mm:ss') {
            var datetime_str = date.format('YYYY-MM-DD HH:mm:ss');
            query += " AND (x.created_on = '" + datetime_str + "')";
          } else {
            var search_input_all1 = date.format('YYYY-MM-DD');
            query += " AND (DATE(x.created_on) = '" + search_input_all1 + "' )";
          }
          is_date = true;
          break;
        }
      }

      if (!is_date) {
        query += `
            AND (
                a.fullname LIKE '%${search_input_all}%' OR
                b.fullname LIKE '%${search_input_all}%' OR
                x.payment_type LIKE '%${search_input_all}%' OR
                x.buffer_days LIKE '%${search_input_all}%'
            )`;
      }
    }

    var limit = $('#maxRows').val();
    var pgNo = current;
    var tab_ID = lo_type;

    var ascsortfield, descsortfield, sortby, field = '';
    ascsortfield = $(".asc").attr('id');
    descsortfield = $(".desc").attr('id');
    if (ascsortfield) {
      sortby = " ASC";
      field = ascsortfield;
    } else if (descsortfield) {
      sortby = " DESC";
      field = descsortfield;
    } else {
      sortby = " ORDER BY x.`id` DESC";
    }

    if (field == 'emp_name') {
      query += " ORDER BY emp_name ";
    }
    if (field == 'pay_ty') {
      query += " ORDER BY x.`payment_type`";
    }
    if (field == 'buff_dy') {
      query += " ORDER BY x.`buffer_days`";
    }
    if (field == 'c_by') {
      query += " ORDER BY c_by ";
    }
    if (field == 'c_on') {
      query += " ORDER BY x.created_on";
    }
    if (field == 'sta') {
      query += " ORDER BY x.status";
    }
    
    if (field == 'id' || field == 'act') {
      query += " ORDER BY x.`id`";
    }

    query += sortby;
    global = query;
    var url = "all_pagination.php";
    $.ajax({
      url: url,
      method: "POST",
      data: {
        query: query,
        page: pgNo,
        limit: limit,
        pageName: 'assgn_add',
        tab_ID: tab_ID,
        start: start,
        pg_type: pg_type
      },
      beforeSend: function () {
        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
      },
      success: function (data) {
        var obj = jQuery.parseJSON(data);
        $('#all_data').html(obj['tbl']);
        $('#rows_count').html(obj['pgHtml']);
        // Reapply column visibility state after table update
        if (window.columnFilter) {
          window.columnFilter.restoreColumnVisibilityState();
        } else {
          console.warn('Column filter not initialized');
        }
      }
    });
  }

  // Navigate to specific page
  function navPage(current) {
    var lo_type = $('#lo_type').val();
    $('li.page-item').removeClass('active');
    $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
    sessionStorage.setItem('Paymt_assignMSTR_' + lo_type + '_current_page', current);
    load_data(current);
  }

  // Sorting on table headers
  $('#listing_tab th').on("click", function () {
    if ($(this).hasClass("desc")) {
      $('#listing_tab th').removeClass('desc');
      $('#listing_tab th').removeClass('asc');
      $(this).addClass('asc');
    } else {
      $('#listing_tab th').removeClass('desc');
      $('#listing_tab th').removeClass('asc');
      $(this).addClass('desc');
    }
    load_data();
  });

</script>

<script type="text/javascript">
  // Download file function for PDF and Excel
  function downloadFile(endpoint, filename) {
    var lo_type = $('#lo_type').val();
    var query = global;
    // alert(query);return false;
    const formData = new FormData();
    formData.append('pg_type', lo_type);
    formData.append('query', query);
    
    var xhr = new XMLHttpRequest();
    xhr.open('POST', "<?php echo SITE_URL; ?>/basic/master/mng_payment_assignment/" + endpoint, true);
    xhr.responseType = 'blob';

    xhr.onload = function () {
      if (xhr.status === 200) {
        var blob = xhr.response;
        var link = document.createElement('a');
        link.href = window.URL.createObjectURL(blob);
        link.download = filename;
        link.click();
      } else {
        alert('Failed to download file. Please try again.');
      }
    };

    xhr.send(formData);
  }

  $(document).ready(function () {

  const today = new Date().toISOString().split('T')[0];
    $('#from_date, #to_date').attr('max', today);
  // When from_date changes
  $('#from_date').on('change', function () {
    const from = $(this).val();
    $('#to_date').attr('min', from);

    const to = $('#to_date').val();

    if (!to) {
      $('#to_date').val(from);
    }

    if (to && from > to) {
      $('#to_date').val('');
    }
  });

  $('#to_date').on('change', function () {
    const to = $(this).val();
    $('#from_date').attr('max', to);

    const from = $('#from_date').val();
    if (from && to < from) {
      $('#from_date').val('');
    }
  });
});
</script>

<script type="text/javascript">

  // Initialize tooltips and other UI elements
  $(function () {
    $('[data-toggle="tooltip"]').tooltip();
  });

  // Reset filters and reload
  function resetAndReload() {
    const lo_type = $('#lo_type').val();
    const prefix = 'Paymt_assignMSTR_' + lo_type + '_';
    const fields = [
      'from_date', 'to_date', 'resp_name',
      'paymt_typ', 'created_by','status',
      'search_input_all', 'maxRows', 'current_page'
    ];

    fields.forEach(id => sessionStorage.removeItem(prefix + id));

    $('#from_date, #to_date, #search_input_all').val('');

    const select2Fields = ['#resp_name', '#paymt_typ','#created_by','#status'];
    select2Fields.forEach(id => {
      $(id).val('').trigger('change.select2');
    });

    $('#maxRows').val('10');
    $('#maxRows').find('option').prop('selected', false);
    $('#maxRows').find('option[value="10"]').prop('selected', true);
    $('#maxRows').trigger('change');

    // Reset column visibility
    if (window.columnFilter) {
      window.columnFilter.clearColumnVisibility();
    } else {
      console.warn('Column filter not initialized');
    }

    load_data(0, 0);
  }

  // Main document ready function
  $(document).ready(function () {
    const lo_type = $('#lo_type').val();
    const prefix = 'Paymt_assignMSTR_' + lo_type + '_';

    // Initialize Select2
    $('.select2').select2();

    // Restore filters
    const fields = [
      'from_date', 'to_date', 'resp_name',
      'paymt_typ', 'created_by','status', 'search_input_all', 'maxRows'
    ];
    fields.forEach(id => {
      const val = sessionStorage.getItem(prefix + id);
      if (val !== null) {
        $('#' + id).val(val);
      }
    });

    ['resp_name', 'paymt_typ', 'created_by','status', 'maxRows']
      .forEach(id => $('#' + id).trigger('change.select2'));

    const savedPage = sessionStorage.getItem(prefix + 'current_page') || 0;
    setTimeout(() => {
      load_data(savedPage, 0);
    }, 150);

    // Trigger filter events
    [
       '#resp_name', '#paymt_typ', '#created_by','#status', '#maxRows'
    ].forEach(selector => {
      $(selector).on('change', () => load_data(0, 0));
    });

    $('#from_date, #to_date').on('change', function () {
       load_data(0, 0);
    });

    $('#search_input_all').on('keyup', function () {
      load_data(0, 0);
    });
  });

  // Prevent invalid characters in date inputs
  $('#from_date, #to_date').on('keypress', function (e) {
    if (e.which < 48 || e.which > 57) {
      if (e.which !== 47) e.preventDefault();
    }
  });
</script>
<script>
$(document).on('change', '.statusToggle', function () {
    let checkbox = $(this);
    let id = checkbox.data('id');
    let status = checkbox.is(':checked') ? 1 : 0;

    Swal.fire({
        title: 'Are you sure?',
        text: "Change status?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "?edit_id=" + id + "&status=" + status;
        } else {
            checkbox.prop('checked', !status);
        }
    });
});
</script>


  