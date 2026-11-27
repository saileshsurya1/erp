<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
include_once "../../../erp_reports/all_activity/function.php";
include_once("get_payee_list.php");

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

//====================FOR COUNTING==============================
$sessionid = $_SESSION['ERP_SESS_ID'];
$lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all';

$all_menu      = ['all'];

//=================================== This is for All menu counting  ===========================
$all_total = 0;
if (in_array($lo_type, $all_menu)) {
  $all = mysqli_query($con, "SELECT COUNT(*) AS total_count FROM fin_bank_statement_matching_report");
  $all_row = mysqli_fetch_assoc($all);
  $all_total = $all_row ? (int)$all_row['total_count'] : 0;
}

?>
<?php
if (in_array($lo_type, $all_menu)) {
  $tabs = [
    'all' => [
      'label' => 'ALL',
      'badge_count' => $all_total,
      'header' => '<b>Bank Statement Validation And Bu Finance Upload Report  List</b>',
      'condition' => in_array($lo_type, $all_menu),
      'view_type' => 'show',
      'query_cond' => "",
      'query_fetch' => "",
      'query_append' => "",
    ],

  ];
}

// Get the current tab from the URL
$current_tab = isset($_GET['lo_type']) ? $_GET['lo_type'] : '';
function breakWords($text, $limit = 2){
  $words = explode(' ', $text);
  return implode('<br>', array_map(function($chunk){
      return implode(' ', $chunk);
  }, array_chunk($words, $limit)));
}
?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
  <title><?php echo strip_tags($tabs[$current_tab]['header']) ?></title>
<?php endif; ?>
<link rel="stylesheet" type="text/css" href="list.css" >

<style>
    #tab-info-1 .table-responsive {
    overflow-x: unset;
}
#listing_tab thead {
    position: sticky;
    top: 0px;
    z-index: 999;
    background: #f9f9f9;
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
            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
              <ul class="nav nav-tabs" id="tab">
                <?php foreach ($tabs as $key => $tab): ?>
                  <?php if ($tab['condition']): ?>
                    <li class="<?php echo ($current_tab === $key) ? 'active' : ''; ?>">
                      <?php $view_param = (isset($_GET['view']) && $_GET['view'] === 'report') ? '&view=report' : ''; ?>
                      <a href="all_bank_upload_list.php?lo_type=<?php echo $key . $view_param; ?>" aria-expanded="true">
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
                <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type'] ?>">
                <button type="button" class="btn btn-success btn-sm mr-2" id="update_records_btn" data-toggle="tooltip" data-placement="top" title="Match & update today's records"
                  onclick="updateRecords();"><i class="fa-solid fa-arrows-rotate"></i> Update Records</button>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"
                  onclick="downloadFile('bu_finance_report_pdf.php', 'Bank_upload_pdf.pdf', {}, 'Download PDF');"><i
                    class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"
                  onclick="downloadFile('bu_finance_report_excel.php', 'Bank_upload_Excel.csv', {}, 'Download Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
              </div>
            </div>
          </div>
          <!--...... table.... -->
          <div class="panel-body p-0">
            <div class="tab-content">
              <div class="panel-heading">
                <div class="row">
                  <form class="" name="search" method="get" action="">
                    <div class="form-row">
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <input type="date" name="from_date" class="form-control " id="from_date"  value="<?php echo date('Y-m-d', strtotime('-1 month')); ?>"
                            placeholder="From Date" onchange="load_data('',0)">
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <input type="date" name="to_date" class="form-control" id="to_date" value="<?php echo date('Y-m-d'); ?>"
                            placeholder="To Date" onchange="load_data('',0)">
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="finance_account_no" id="finance_account_no"
                                  class="form-control select2" onchange="load_data('',0)">
                              <option value="">--Finance Account No--</option>
                              <?php
                              // Ab dono side (bu_account + validation_account) seedha report table se
                              $result = mysqli_query($con, "SELECT account_no FROM (
                                  SELECT DISTINCT TRIM(bu_account) AS account_no
                                  FROM fin_bank_statement_matching_report
                                  WHERE bu_account IS NOT NULL AND TRIM(bu_account) != ''
                                  UNION
                                  SELECT DISTINCT TRIM(validation_account) AS account_no
                                  FROM fin_bank_statement_matching_report
                                  WHERE validation_account IS NOT NULL AND TRIM(validation_account) != ''
                              ) AS accounts ORDER BY account_no ASC");
                              while ($fetch = mysqli_fetch_object($result)) {
                                  echo '<option value="' . htmlspecialchars($fetch->account_no) . '">'
                                      . htmlspecialchars($fetch->account_no)
                                      . '</option>';
                              }
                              ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="amount_type" id="amount_type" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Amount Type--</option>
                            <option value="Credit">Credit</option>
                            <option value="Debit">Debit</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select name="amount" id="amount" class="form-control select2" onchange="load_data('',0)">
                                <option value="">--Amount--</option>
                                <?php
                                $result = mysqli_query($con, "SELECT amount FROM (
                                    SELECT DISTINCT bu_amount AS amount
                                    FROM fin_bank_statement_matching_report
                                    WHERE bu_amount IS NOT NULL
                                    UNION
                                    SELECT DISTINCT validation_amount AS amount
                                    FROM fin_bank_statement_matching_report
                                    WHERE validation_amount IS NOT NULL
                                ) AS amounts ORDER BY amount ASC");
                                while ($fetch = mysqli_fetch_object($result)) {
                                    echo '<option value="' . htmlspecialchars($fetch->amount) . '">'. htmlspecialchars($fetch->amount) . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select name="reference" id="reference" class="form-control select2" onchange="load_data('',0)">
                                <option value="">--Reference--</option>
                                <?php
                                $result = mysqli_query($con, "SELECT reference FROM (
                                    SELECT DISTINCT TRIM(bu_reference) AS reference
                                    FROM fin_bank_statement_matching_report
                                    WHERE bu_reference IS NOT NULL AND TRIM(bu_reference) != ''
                                    UNION
                                    SELECT DISTINCT TRIM(validation_reference) AS reference
                                    FROM fin_bank_statement_matching_report
                                    WHERE validation_reference IS NOT NULL AND TRIM(validation_reference) != ''
                                ) AS references_list ORDER BY reference ASC");
                                while ($fetch = mysqli_fetch_object($result)) {
                                    echo '<option value="' . htmlspecialchars($fetch->reference) . '">'
                                        . htmlspecialchars($fetch->reference). '</option>';
                                }
                                ?>
                            </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select name="match_status" id="match_status" class="form-control select2" onchange="load_data('',0)">
                                <option value="">--Match Status--</option>
                                <option value="OK">OK</option>
                                <option value="WRONG">WRONG</option>
                                <option value="NA">NA (Unpaired)</option>
                            </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                        <div class="input-group mb-1 custom-search-form">
                          <input type="text" id="search_input_all" placeholder="Search.." class="form-control"
                            onkeyup="load_data('', 0);">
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
                          <select class="form-control select2" name="state" id="maxRows" onChange="load_data()">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="200">200</option>
                            <option value="5000">Show ALL Rows</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="pull-right">
                          <!-- <button type="button" class="btn btn-danger mr-2 pull-left" data-toggle="modal" data-target="#matchInfoModal" title="Match Status Information"><i class="fa fa-eye"></i>
                          </button> -->
                          <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i
                              class="fa-duotone fa-arrows-rotate"></i></a>
                          <span class="pull-left table_filtericon"
                            style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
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
              <div class="panel-body p-0" id="resultDetails">
                <div class="tab-content">
                  <div class="tab-pane fade active in" id="tab-info-1">
                    <div class="table-responsive">
                      <table class="table table-bordered w-100" id="listing_tab">
                        <thead class="bg-dark">
                          <tr>
                            <th class="text-center" colspan="8" style="background-color:#edf7ee; color:#1b4332;">BU FINANCE UPLOAD</th>
                            <th class="text-center" colspan="7" style="background-color:#d8f3dc; color:#1b4332;">VALIDATION UPLOAD</th>
                            <th class="text-center" colspan="5" style="background-color:#edf7ee; color:#1b4332;">MATCHING RESULT</th>
                          </tr>
                          <tr>
                              <th id="id" class="text-center sorting">SL.NO</th>
                              <th id="bu_id" class="text-center sorting">Bu Id</th>
                              <th id="bu_date" class="text-center sorting"><?= breakWords('Transaction Date', 1); ?></th>
                              <th id="bu_account" class="text-center sorting"><?= breakWords('Account No.', 1); ?></th>
                              <th id="bu_type" class="text-center sorting"><?= breakWords('Amount Type', 1); ?></th>
                              <th id="bu_amount" class="text-center sorting">Amount</th>
                              <th id="bu_reference" class="text-center sorting">Reference</th>
                              <th id="bu_desc" class="text-center sorting">Description</th>
                              <th id="validation_id" class="text-center sorting">Validation Id</th>
                              <th id="validation_date" class="text-center sorting">Transaction Date</th>
                              <th id="validation_account" class="text-center sorting">Account No.</th>
                              <th id="validation_type" class="text-center sorting">Amount Type</th>
                              <th id="validation_amount" class="text-center sorting">Amount</th>
                              <th id="validation_reference" class="text-center sorting">Reference</th>
                              <th id="val_desc" class="text-center sorting">Description</th>
                              <th id="date_status" class="text-center">Transaction Date</th>
                              <th id="account_status" class="text-center">Account No.</th>
                              <th id="type_status" class="text-center">Amount Type</th>
                              <th id="amount_status" class="text-center">Amount</th>
                              <th id="reference_status" class="text-center">Reference</th>
                          </tr>
                        </thead>
                        <tbody id="all_data">
                          <?php
                          if (isset($tabs[$current_tab]) && !empty($tabs[$current_tab]['condition'])){
                            // Sirf fin_bank_statement_matching_report se data, koi extra join/table nahi.
                            $allquery = [$current_tab => "SELECT r.*
                                FROM fin_bank_statement_matching_report r
                                WHERE 1=1
                                {$tabs[$current_tab]['query_cond']} "];
                          }
                          $lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : '';
                          $res = isset($allquery[$lo_type]) ? $allquery[$lo_type] : $allquery['all'];
                          ?>
                        </tbody>
                      </table>
                      <!------------------modal ------------------------->
                      <div class="modal fade" id="matchInfoModal" tabindex="-1" role="dialog" aria-labelledby="matchInfoLabel">
                        <div class="modal-dialog modal-md" role="document">
                          <div class="modal-content">
                            <div class="modal-header" style="background:##31708f;  position:relative;">
                              <button type="button" class="close" data-dismiss="modal" Style="position:absolute; right:15px; top:12px;  opacity:1;">&times;</button>
                              <h4 class="modal-title text-center text-info text-bold" id="matchInfoLabel" style="margin:0;">Match Status Information</h4>
                            </div>
                            <div class="modal-body">
                              <div class="alert alert-success">
                                <h5><i class="fa fa-check-circle"></i> MATCH</h5>
                                <p style="font-size:15px;">BU Finance Upload vs Validation Upload matched</p>
                              </div>
                              <div class="alert alert-danger">
                                <h5><i class="fa fa-times-circle"></i> MISMATCH</h5>
                                <p style="font-size:15px;">BU Finance Upload vs Validation Upload did not match.</p>
                              </div>
                              <div class="alert alert-secondary">
                                <h5><i class="fa fa-minus-circle"></i> NA</h5>
                                <p style="font-size:15px;">No pair found on the other side (unmatched record).</p>
                              </div>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!------------------------>
                    </div>
                    <div id="rows_count"></div>
                    <div id="modal"></div>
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
<?php require_once('../../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<?php include 'modal.php' ?>
<script>
  $(function () {
    $('#from_date').on('change', function () {
      var from = $(this).val();
      $('#to_date').attr('min', from);
    });

    $('#to_date').on('change', function () {
      var to = $(this).val();
      $('#from_date').attr('max', to);
    });
  });

  //tooltip mouseover PDF / xsl
  $(function () {
    $('[data-toggle="tooltip"]').tooltip()
  });
  // Table column filter dynamic
  $(document).ready(function () {
    //GET ALL COLUMN NAMES
    let th = $('#listing_tab th').map(function () {
      return $(this).text();
    }).get();
    // APPEND COLUMN NAMES TO FILTER
    $('.table_column_filter .toggles').append(
      $.map(th, function (ele) {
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

    var tab = '<?= ($lo_type == '') ? 'all' : $lo_type; ?>';
    var page_current = 'all_bank_upload_list_' + tab;
    var currentPage = localStorage.getItem(page_current) || 0;
    load_data(currentPage, 0);
  });

  $(".table_filtericon").click("on", function () {
    $(".table_column_filter").toggleClass("open");
  });
  $(document).on('click', function (e) {
    // $(".table_column_filter").removeClass("open");
  });
</script>
<script>
  var global = "";
  function load_data(current, start) {

    localStorage.setItem("current", current);
    localStorage.setItem("start", start);
    $('#listing_tab td, #listing_tab th').show();
    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    var tab = "<?= $lo_type; ?>";
    var page_current = 'all_bank_upload_list_' + tab;
    current = parseInt(current, 10);
    if (isNaN(current) || current < 1) {
        current = 1;
    }
    sessionStorage.setItem(page_current, current);
    var query = `<?php echo $res; ?>`;

    var pg_type            = $('#lo_type').val();
    var fromDate           = $("#from_date").val() || '';
    var toDate             = $("#to_date").val() || '';
    var finance_account_no = $('#finance_account_no').val();
    var amount_type        = $('#amount_type').val();
    var amount             = $('#amount').val();
    var reference          = $('#reference').val();
    var match_status       = $('#match_status').val();
    var search_input_all   = $('#search_input_all').val().trim();

    // ========================= Transaction Date Filter (bu_date / validation_date) =====================
    if (fromDate != '' && toDate != '') {
      query += " AND (DATE(r.bu_date) BETWEEN '" + fromDate + "' AND '" + toDate + "'" +
               " OR DATE(r.validation_date) BETWEEN '" + fromDate + "' AND '" + toDate + "')";
    } else if (fromDate != '') {
        query += " AND (DATE(r.bu_date) >= '" + fromDate + "'" +
                " OR DATE(r.validation_date) >= '" + fromDate + "')";
    } else if (toDate != '') {
        query += " AND (DATE(r.bu_date) <= '" + toDate + "'" +
                " OR DATE(r.validation_date) <= '" + toDate + "')";
    }
    if (finance_account_no != '') {
        query += " AND (TRIM(r.bu_account) = '" + finance_account_no + "'" +
                " OR TRIM(r.validation_account) = '" + finance_account_no + "')";
    }
    if (amount_type != '') {
        query += " AND (TRIM(r.bu_type) = '" + amount_type + "'" +
                " OR TRIM(r.validation_type) = '" + amount_type + "')";
    }
    if (amount != '') {
        query += " AND (r.bu_amount = '" + amount + "'" +
                " OR r.validation_amount = '" + amount + "')";
    }
    if (reference != '') {
        query += " AND (TRIM(r.bu_reference) = '" + reference + "'" +
                " OR TRIM(r.validation_reference) = '" + reference + "')";
    }
    if (match_status != '') {
        query += " AND (r.date_status = '" + match_status + "'" +
                " OR r.account_status = '" + match_status + "'" +
                " OR r.type_status = '" + match_status + "'" +
                " OR r.amount_status = '" + match_status + "'" +
                " OR r.reference_status = '" + match_status + "')";
    }
    // ---------------- Master Search ----------------
    if (search_input_all !== '') {
      var possible_formats = [
        'DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'
      ];
      var is_date = false;
      for (var i = 0; i < possible_formats.length; i++) {
        var format = possible_formats[i];
        var date = moment(search_input_all, format, true);

        if (date.isValid()) {
          var search_input_all1 = date.format('YYYY-MM-DD');
          query += " AND (DATE(r.bu_date) = '" + search_input_all1 + "' OR DATE(r.validation_date) = '" + search_input_all1 + "')";
          is_date = true;
          break;
        }
      }

      if (!is_date) {
          if (
              search_input_all.toLowerCase() == "credit" ||
              search_input_all.toLowerCase() == "debit"
          ) {
              query += " AND (" +
                  "LOWER(r.bu_type) = LOWER('" + search_input_all + "') " +
                  "OR LOWER(r.validation_type) = LOWER('" + search_input_all + "') " +
              ")";
          } else {
              query += " AND (" +
                  "LOWER(r.bu_account) LIKE LOWER('%" + search_input_all + "%') " +
                  "OR LOWER(CAST(r.bu_amount AS CHAR)) LIKE LOWER('%" + search_input_all + "%') " +
                  "OR LOWER(REPLACE(TRIM(r.bu_reference), ' ', '')) LIKE LOWER(REPLACE(TRIM('%" + search_input_all + "%'), ' ', '')) " +
                  "OR LOWER(r.bu_type) LIKE LOWER('%" + search_input_all + "%') " +
                  "OR LOWER(r.validation_account) LIKE LOWER('%" + search_input_all + "%') " +
                  "OR LOWER(CAST(r.validation_amount AS CHAR)) LIKE LOWER('%" + search_input_all + "%') " +
                  "OR LOWER(REPLACE(TRIM(r.validation_reference), ' ', '')) LIKE LOWER(REPLACE(TRIM('%" + search_input_all + "%'), ' ', '')) " +
                  "OR LOWER(r.validation_type) LIKE LOWER('%" + search_input_all + "%') " +
                  "OR LOWER(r.date_status) LIKE LOWER('%" + search_input_all + "%') " +
                  "OR LOWER(r.account_status) LIKE LOWER('%" + search_input_all + "%') " +
                  "OR LOWER(r.type_status) LIKE LOWER('%" + search_input_all + "%') " +
                  "OR LOWER(r.amount_status) LIKE LOWER('%" + search_input_all + "%') " +
                  "OR LOWER(r.reference_status) LIKE LOWER('%" + search_input_all + "%') " +
              ")";
          }
      }
    }

    query += "";
    var limit = $('#maxRows').val();
    var pgNo = current;
    var tab_ID = $("#lo_type").val();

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
      sortby = " ORDER BY r.id DESC";
    }
    // Sort field seedha column name se maps hota hai (id, bu_date, bu_account, bu_type, bu_amount,
    // bu_reference, validation_date, validation_account, validation_type, validation_amount, validation_reference)
    var sortable_fields = ['id','bu_date','bu_account','bu_type','bu_amount','bu_reference',
                            'validation_date','validation_account','validation_type','validation_amount','validation_reference'];
    if (field && sortable_fields.indexOf(field) !== -1) {
      query += " ORDER BY r." + field;
    }

    var url = "bu_finance_report_ajax.php";
    query += sortby;
    global = query;

    let reloadCount = localStorage.getItem("reloadCount") || 0;
    $.ajax({
      url: url,
      method: "POST",
      data: { query: query, page: pgNo, limit: limit, pageName: 'all_bank', tab_ID: tab_ID, start: start, pg_type: pg_type, view: 'report' },
      beforeSend: function () {
        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
      },
      success: function (data) {
        var obj = jQuery.parseJSON(data);
        $('#all_data').html(obj['tbl']);
        $('#modal').html(obj['tbl1']);
        $('#rows_count').html(obj['pgHtml']);

        reloadCount = parseInt(reloadCount);

        if (reloadCount < 1) {
            $('tbody').html(`
                <div id="preloader-background">
                    <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                    <svg id="centre-logo" width="0.833in" height="0.931in">
                        <image x="0px" y="0px" width="70px" height="70px"
                            xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                    </svg>
                </div>
            `);
            localStorage.setItem("reloadCount", reloadCount + 1);
            setTimeout(() => {
                let st = localStorage.getItem("start");
                let cr = localStorage.getItem("current");
                load_data(cr, st);
                localStorage.removeItem("start");
                localStorage.removeItem("current");
            }, 1000);
        } else {
            localStorage.removeItem("reloadCount");
            localStorage.removeItem("start");
            localStorage.removeItem("current");
        }
      }
    })
  }


  function updateRecords() {
    var $btn = $('#update_records_btn');
    $btn.prop('disabled', true).html('<i class="fa-solid fa-arrows-rotate fa-spin"></i> Updating...');

    $.ajax({
      url: 'update_bank_matching_records.php',
      method: 'POST',
      dataType: 'json',
      success: function (resp) {
        $btn.prop('disabled', false).html('<i class="fa-solid fa-arrows-rotate"></i> Update Records');

        if (resp && resp.success) {
          Swal.fire({
            icon: 'success',
            title: 'Updated Successfully',
            html: 'Inserted: <b>' + resp.inserted + '</b><br>Updated: <b>' + resp.updated + '</b><br>Failed: <b>' + resp.failed + '</b>',
            timer: 2500,
            showConfirmButton: true
          });
          // Table ko refresh kar do taaki naye/updated records dikhein
          load_data(1, 0);
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Update Failed',
            text: (resp && resp.message) ? resp.message : 'Something went wrong while updating records.'
          });
        }
      },
      error: function () {
        $btn.prop('disabled', false).html('<i class="fa-solid fa-arrows-rotate"></i> Update Records');
        Swal.fire({
          icon: 'error',
          title: 'Update Failed',
          text: 'Request failed. Please try again.'
        });
      }
    });
  }

  function navPage(current) {
    $('li.page-item').removeClass('active');
    $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
    load_data(current);
  }
  $(document).ready(function () {
    $('#listing_tab th.sorting').addClass('sorting');
  });
  $('#listing_tab th.sorting').on("click", function () {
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

  var module_dtls = '';
  var lo_type = "<?php echo isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all'; ?>";

  var fnf_tab = (lo_type === 'all') ? 'all' : 'other';

  if (fnf_tab == 'all') {
    module_dtls = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=all";
  }

  var module          = "Finance";
  var sub_module     = "Payment";
  var sub_sub_module  = "Bank Statement Validation Upload";
  var sub_sub_module2 = "";
  var sessionid       = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
  var ip_address      = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";


  function downloadFile(endpoint, filename, filters = {}, actionLabel = "") {
    var lo_type = $('#lo_type').val();
    var query = global;

    const formData = new FormData();
    formData.append('pg_type', lo_type);
    formData.append('query', query);

    for (const key in filters) {
      formData.append(key, filters[key]);
    }

    var xhr = new XMLHttpRequest();
    xhr.open('POST', "<?php echo SITE_URL; ?>/basic/finance/payment/single_bank_upload/" + endpoint, true);

    xhr.responseType = 'blob';

    xhr.onload = function () {
      if (xhr.status === 200) {
        var blob = xhr.response;
        var link = document.createElement('a');
        link.href = window.URL.createObjectURL(blob);
        link.download = filename;
        link.click();
        allActivity(actionLabel || "Download File");
      } else {
        alert('Failed to download file. Please try again.');
      }
    };

    xhr.send(formData);
  }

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
      success: function (response) {
      },
      error: function (xhr, status, error) {
        console.error('Error in All Activity AJAX request:', error);
      }
    });
  }

</script>
