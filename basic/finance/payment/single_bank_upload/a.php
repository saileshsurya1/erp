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

//=================================== This is for All menu counting ===========================
if (in_array($lo_type, $all_menu)) {
  $all = mysqli_query($con, "SELECT COUNT(*) AS total_count FROM (SELECT f.id FROM fin_banking_imports f
            LEFT JOIN single_statement_details s ON s.account_number = f.account_num AND DATE(s.transaction_date) = DATE(f.transac_dt)
            LEFT JOIN single_statement_main_details x ON x.id = s.parent_id
            UNION ALL
            SELECT s.id FROM single_statement_details s
            LEFT JOIN fin_banking_imports f ON s.account_number = f.account_num AND DATE(s.transaction_date) = DATE(f.transac_dt)
            LEFT JOIN single_statement_main_details x ON x.id = s.parent_id
            WHERE f.id IS NULL) AS all_records");
  $all_row = mysqli_fetch_assoc($all);
  $all_total = (int)$all_row['total_count'];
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
                      <?php $view_param = (isset($_GET['view']) && $_GET['view'] === 'report') ? '&view=report' : ''; ?>
                      <a href="all_bank_upload_list.php?lo_type=<?php echo $key . $view_param; ?>" aria-expanded="true">
                        <?php echo $tab['label']; ?>
                        <span class="badge"><?php echo $tab['badge_count']; ?></span>
                      </a>
                      <!-- <a href="javascript:void(0);" class="btn btn-primary btn-xs fw-bolder" data-toggle="modal" data-target="#uploadForm">
                        Bulk Import
                      </a> -->
                    </li>
                  <?php endif; ?>
                <?php endforeach; ?>
              </ul>
            </div>
            <div class=" col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
              <div class="list_icon text-right mr-1">
                <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type'] ?>">
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"
                  onclick="downloadFile('bu_finance_report_pdf.php', 'Bank_upload_pdf.pdf', {}, 'Download PDF');"><i
                    class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"
                  onclick="downloadFile('bu_finance_report_excel.php', 'Bank_upload_Excel.csv', {}, 'Download Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                  title="Download Excel with all field"
                  onclick="downloadFile('bu_finance_report_allexcel.php', 'Bank_upload_all_Excel.csv', {}, 'Download All Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                <?php if ($current_tab === 'my') { ?>
                <a href="bank_upload_form.php" class="btn btn-primary btn-xs fw-bolder" id="add_audit">Add Bank
                  Upload</a>
                <a class="btn btn-primary btn-xs fw-bolder" id="add_audit" onclick="openbankmodal()">Bulk Upload
                </a>
                <?php } ?>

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
                          <input type="date" name="from_date" class="form-control " id="from_date" value=""
                            placeholder="From Date" onchange="load_data('',0)">
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <input type="date" name="to_date" class="form-control" id="to_date" value=""
                            placeholder="To Date" onchange="load_data('',0)">
                        </div>
                      </div>                     
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="finance_account_no" id="finance_account_no"
                                  class="form-control select2" onchange="load_data('',0)">
                              <option value="">--Finance Account No--</option>

                              <?php
                              $result = mysqli_query($con, "SELECT account_no
                                  FROM (
                                      SELECT DISTINCT TRIM(account_num) AS account_no
                                      FROM fin_banking_imports
                                      WHERE account_num IS NOT NULL
                                        AND TRIM(account_num) != ''
                                      UNION
                                      SELECT DISTINCT TRIM(account_number) AS account_no
                                      FROM single_statement_details
                                      WHERE account_number IS NOT NULL
                                        AND TRIM(account_number) != ''
                                  ) AS accounts
                                  ORDER BY account_no ASC");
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
                                $result = mysqli_query($con, "SELECT amount
                                    FROM (
                                        SELECT DISTINCT transac_amt AS amount
                                        FROM fin_banking_imports
                                        WHERE transac_amt IS NOT NULL
                                        UNION
                                        SELECT DISTINCT amount AS amount
                                        FROM single_statement_details
                                        WHERE amount IS NOT NULL
                                    ) AS amounts
                                    ORDER BY amount ASC");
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
                                $result = mysqli_query($con, "SELECT reference
                                    FROM (
                                        SELECT DISTINCT TRIM(reference) AS reference
                                        FROM fin_banking_imports
                                        WHERE reference IS NOT NULL AND TRIM(reference) != ''
                                        UNION
                                        SELECT DISTINCT TRIM(utr_number) AS reference
                                        FROM single_statement_details
                                        WHERE utr_number IS NOT NULL
                                          AND TRIM(utr_number) != ''
                                    ) AS references_list
                                    ORDER BY reference ASC");
                                while ($fetch = mysqli_fetch_object($result)) {
                                    echo '<option value="' . htmlspecialchars($fetch->reference) . '">'
                                        . htmlspecialchars($fetch->reference). '</option>';
                                }
                                ?>
                            </select>
                        </div>
                      </div>                      
                      
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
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
                      <div class="col-lg-8 col-md-12 col-sm-6 col-xs-12">
                        <div class="pull-right">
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
                            <th class="text-center" colspan="7">BU FINANCE UPLOAD</th>
                            <th class="text-center" colspan="6">VALIDATION UPLOAD</th>
                            <th class="text-center"  colspan="6">MATCHING RESULT</th>
                          </tr>
                          <tr>
                              <th id="id" class="text-center sorting">SL.NO</th>
                              <th id="tran_date" class="text-center sorting"><?= breakWords('Transaction Date', 1); ?></th>
                              <th id="from_acc_no" class="text-center sorting"><?= breakWords('Account No.', 1); ?></th>
                              <th id="amount_type" class="text-center sorting"><?= breakWords('Amount Type', 1); ?></th>
                              <th id="amount" class="text-center sorting">Amount</th>
                              <th id="ref" class="text-center sorting">Reference</th>
                              <th id="date" class="text-center sorting">CB</th>
                              <th id="val_tran_date" class="text-center sorting">Transaction Date</th>
                              <th id="val_acc_no" class="text-center sorting">Account No.</th>
                              <th id="val_amount_type" class="text-center sorting">Amount Type</th>
                              <th id="val_amount" class="text-center sorting">Amount</th>
                              <th id="val_ref" class="text-center sorting">Reference</th>
                              <th id="val_date" class="text-center sorting">CB</th>
                              <th id="match_date" class="text-center sorting">Transaction Date</th>
                              <th id="match_acc" class="text-center sorting">Account No.</th>
                              <th id="match_type" class="text-center sorting">Amount Type</th>
                              <th id="match_status" class="text-center sorting">Amount</th>
                              <th id="match_ref" class="text-center sorting">Reference</th>
                              <th id="match_date" class="text-center sorting">CB</th>
                          </tr>
                        </thead>
                        <tbody id="all_data">
                          <?php
                          if (isset($tabs[$current_tab]) && !empty($tabs[$current_tab]['condition'])){
                          $allquery = [$current_tab => "SELECT *
                                                          FROM (
                                                              SELECT
                                                                  1 AS sort_order,
                                                                  f.id AS import_id,
                                                                  f.transac_dt AS bu_tran_date,
                                                                  f.account_num AS bu_acc_no,
                                                                  f.transac_type AS bu_amount_type,
                                                                  f.transac_amt AS bu_amount,
                                                                  f.reference AS bu_reference,  
                                                                  NULL AS bu_cb,                                                              
                                                                  s.id AS details_id,
                                                                  s.transaction_date AS val_tran_date,
                                                                  s.account_number AS val_acc_no,
                                                                  s.amount_type AS val_amount_type,
                                                                  s.amount AS val_amount,
                                                                  s.utr_number AS val_reference
                                                              FROM fin_banking_imports f
                                                              LEFT JOIN single_statement_details s
                                                                  ON TRIM(s.account_number) = TRIM(f.account_num)
                                                                  AND DATE(s.transaction_date) = DATE(f.transac_dt)
                                                                  AND LOWER(TRIM(s.amount_type)) = LOWER(TRIM(f.transac_type))
                                                                  AND s.amount = f.transac_amt
                                                              LEFT JOIN single_statement_main_details x
                                                                  ON x.id = s.parent_id
                                                              UNION ALL
                                                              SELECT
                                                                  2 AS sort_order,
                                                                  NULL AS import_id,
                                                                  NULL AS bu_tran_date,
                                                                  NULL AS bu_acc_no,
                                                                  NULL AS bu_amount_type,
                                                                  NULL AS bu_amount,
                                                                  NULL AS bu_reference,
                                                                  NULL AS bu_cb,
                                                                  s.id AS details_id,
                                                                  s.transaction_date AS val_tran_date,
                                                                  s.account_number AS val_acc_no,
                                                                  s.amount_type AS val_amount_type,
                                                                  s.amount AS val_amount,
                                                                  s.utr_number AS val_reference
                                                              FROM single_statement_details s
                                                              LEFT JOIN fin_banking_imports f
                                                                  ON TRIM(s.account_number) = TRIM(f.account_num)
                                                                    AND DATE(s.transaction_date) = DATE(f.transac_dt)
                                                                    AND LOWER(TRIM(s.amount_type)) = LOWER(TRIM(f.transac_type))
                                                                    AND s.amount = f.transac_amt
                                                              LEFT JOIN single_statement_main_details x
                                                                  ON x.id = s.parent_id
                                                              WHERE f.id IS NULL
                                                          ) AS result
                                                          WHERE 1=1
                                            {$tabs[$current_tab]['query_cond']} "];
                                              } 

                          $lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : '';
                          $res = isset($allquery[$lo_type]) ? $allquery[$lo_type] : $allquery['my_tab'];

                          ?>
                        </tbody>
                      </table>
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
    var bank_acc_name      = $('#bank_acc_name').val();
    var amount_type        = $('#amount_type').val();
    var amount             = $('#amount').val();
    var reference          = $('#reference').val();
    var search_input_all     = $('#search_input_all').val().trim();
     //alert("Selected payee_id: " + payee_id);

    // ========================= Transaction Date Filter =====================
    if (fromDate != '' && toDate != '') {
        query += " AND (" + "DATE(result.bu_tran_date) BETWEEN '" + fromDate + "' AND '" + toDate + "'" +
            " OR " + "DATE(result.val_tran_date) BETWEEN '" + fromDate + "' AND '" + toDate + "'" + ") ";
    } else if (fromDate != '') {
        query += " AND (" + "DATE(result.bu_tran_date) >= '" + fromDate + "'" +
            " OR " + "DATE(result.val_tran_date) >= '" + fromDate + "'" + ") ";
    } else if (toDate != '') {
        query += " AND (" + "DATE(result.bu_tran_date) <= '" + toDate + "'" + " OR " +
            "DATE(result.val_tran_date) <= '" + toDate + "'" + ") ";
    }    
    //===============================================
    if (finance_account_no != '') {
      query += " AND (TRIM(result.bu_acc_no) = '" + finance_account_no + "' " +
             " OR TRIM(result.val_acc_no) = '" + finance_account_no + "') ";
    }
    if (amount_type != '') {
        query += " AND (TRIM(result.bu_amount_type) = '" + amount_type + "' " +
                " OR TRIM(result.val_amount_type) = '" + amount_type + "') ";
    }
    if (amount != '') {
    query += " AND (result.bu_amount = '" + amount + "' " +
                " OR result.val_amount = '" + amount + "') ";
    }
    if (reference != '') {
        query += " AND (TRIM(result.bu_reference) = '" + reference + "' " +
                " OR TRIM(result.val_reference) = '" + reference + "') ";
    }

    console.log(query);
    
    // ---------------- Master Search ----------------
    if (search_input_all !== '') {
      var possible_formats = [
        'DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD',
        'DD/MM/YYYY HH:mm:ss', 'DD-MM-YYYY HH:mm:ss',
        'YYYY/MM/DD HH:mm:ss', 'YYYY-MM-DD HH:mm:ss'
      ];
      var is_date = false;
      for (var i = 0; i < possible_formats.length; i++) {
        var format = possible_formats[i];
        var date = moment(search_input_all, format, true);

        if (date.isValid()) {
          var search_input_all1 = format.includes('HH') ? date.format('YYYY-MM-DD HH:mm:ss') : date.format('YYYY-MM-DD');
          query += " AND " + (
            format.includes('HH')
              ? "(x.created_on = '" + search_input_all1 + "' OR de.transaction_date = '" + search_input_all1 + "')"
              : "(DATE(x.created_on) = '" + search_input_all1 + "' OR DATE(de.transaction_date) = '" + search_input_all1 + "')"
          );
          is_date = true;
          break;
        }
      }

      if (!is_date) {
        query += " AND (" +
          "LOWER(o.organisation) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(p.pname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(sp.spname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(a.fullname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.bank_account_name) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.utr_number) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.account_number) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.to_account_number) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.amount_type) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.amount) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(de.single_bank_unique_id) LIKE LOWER('%" + search_input_all + "%') " +
          "OR (x.bulk_import = 1 AND LOWER('" + search_input_all + "') = 'no') " +
          "OR (x.bulk_import = 2 AND LOWER('" + search_input_all + "') = 'yes') " +
          "OR LOWER(x.bank_statement_app_status) LIKE LOWER('%" + search_input_all + "%')" +         
        ")";
      }
    }

    
    query += "";
    // query += " GROUP BY x.emp";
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
      sortby = " ORDER BY sort_order ASC, details_id DESC";
    }
    if (field === 'org') {
      query += " ORDER BY o.organisation";
    }
    if (field === 'Project') {
      query += " ORDER BY p.pname";
    }
    if (field === 'sub_p') {
      query += " ORDER BY sp.spname";
    }
    if (field === 'bank_acc_name') {
      query += " ORDER BY de.bank_account_name";
    }
    if (field === 'utr_number') {
      query += " ORDER BY de.utr_number";
    }
    if (field === 'tran_date') {
      query += " ORDER BY de.transaction_date";
    } 
    if (field === 'from_acc_no') {
      query += " ORDER BY de.account_number";
    }
    if (field === 'to_acc_no') {
      query += " ORDER BY de.to_account_number";
    }
    if (field === 'amount_type') {
      query += " ORDER BY de.amount_type";
    }
    if (field === 'amount') {
      query += " ORDER BY de.amount";
    }
   
    if (field === 'created_on') {
      query += " ORDER BY x.created_on";
    }

 
    if (field == 'id' || field == 'act'|| field == 'upload_file') {
      query += " ORDER BY x.`id`";
    }
  var url = (pg_type == 'pending' || pg_type == 'recheck' || pg_type == 'hold') ? "pending_pagintion.php": "bu_finance_report_ajax.php";    
    query += sortby;
    global = query;

    // console.log(query);
    // return false;
    let reloadCount = localStorage.getItem("reloadCount") || 0;
    $.ajax({ 
      url: url,
      method: "POST",
      data: { query: query, page: pgNo, limit: limit, pageName: 'all_bank', tab_ID: tab_ID, start: start, pg_type: pg_type, view: 'report' },
      beforeSend: function () {
        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
      },
      success: function (data) {
        //console.log(data);
        var obj = jQuery.parseJSON(data);
        $('#all_data').html(obj['tbl']);
        $('#modal').html(obj['tbl1']);
        $('#rows_count').html(obj['pgHtml']);

        reloadCount = parseInt(reloadCount);

        //  Reload only once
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
                // Remove AFTER using
                localStorage.removeItem("start");
                localStorage.removeItem("current");
            }, 1000);
            //alert("Hi");
        } else {
            // Reset the count so next time it can reload again
            localStorage.removeItem("reloadCount");
            localStorage.removeItem("start");
            localStorage.removeItem("current");
        }
      }
    })
  }

  function navPage(current) {
    $('li.page-item').removeClass('active');
    $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
    load_data(current);
  }
  $(document).ready(function () {
    $('#listing_tab th').addClass('sorting');
  });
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

  var module_dtls = '';
  var lo_type = "<?php echo isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all'; ?>";

  // Optionally, map lo_type to a tab or endpoint if needed
  var fnf_tab = (lo_type === 'all') ? 'all' :
    'other';

  // Set module_dtls based on the tab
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
    // alert(query);return false;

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
        console.log('All Activity logged:', response);
      },
      error: function (xhr, status, error) {
        console.error('Error in All Activity AJAX request:', error);
      }
    });
  }
  
</script>






