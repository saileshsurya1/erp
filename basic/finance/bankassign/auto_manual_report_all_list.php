<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include_once "../../erp_reports/all_activity/function.php";



//FOR COUNTING.....
$sessionid = $_SESSION['ERP_SESS_ID'];
$lo_type   = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all_match';

$report_menu = ['all_match', 'manual_match'];
if (in_array($lo_type, $report_menu)) {
  $all_match         = mysqli_query($con, "SELECT * FROM fin_banking_imports fbi LEFT JOIN single_statement_details de ON DATE(de.transaction_date)=DATE(fbi.transac_dt) AND de.utr_number=fbi.reference AND de.account_number=fbi.account_num AND de.amount_type=fbi.transac_type AND de.amount=fbi.transac_amt WHERE de.id IS NOT NULL");
  $manual_match       = mysqli_query($con, "SELECT * FROM fin_banking_imports fbi LEFT JOIN single_statement_details de ON DATE(de.transaction_date)=DATE(fbi.transac_dt) AND de.utr_number=fbi.reference AND de.account_number=fbi.account_num AND de.amount_type=fbi.transac_type AND de.amount=fbi.transac_amt WHERE de.id IS NULL");
  
  $all_auto_matching_total   = mysqli_num_rows($all_match);
  $all_manual_matching_total = mysqli_num_rows($manual_match);
  
}

?>
<?php

$tabs = [
  // ALL rasign
  'all_match' => [
    'label' => 'Matched Record',
    'badge_count' => $all_auto_matching_total,
    'header' => '<b>MATCHED PAYMENT STATEMENT REPORT LIST</b>',
    'condition' => in_array($lo_type, $report_menu),
    'view_type' => 'show',
    'query_cond' => " WHERE de.id IS NOT NULL ",
    'query_fetch' => "",
    'query_append' => "",
  ],
  'manual_match' => [
    'label' => 'UnMatched Record',
    'badge_count' => $all_manual_matching_total,
    'header' => '<b>UNMATCHED PAYMENT STATEMENT REPORT LIST</b>',
    'condition' => in_array($lo_type, $report_menu),
    'view_type' => 'show',
    'query_cond' => " WHERE de.id IS NULL ", 
    'query_fetch' => " ",
    'query_append' => " ",
  ],

];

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
  <title><?php echo strip_tags($tabs[$current_tab]['header']); ?></title>
<?php endif; ?>
<link rel="stylesheet" type="text/css" href="../payment/single_bank_upload/list.css">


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
            <div class="col-lg-10 col-md-8 col-sm-12 col-xs-12 px-2">
              <ul class="nav nav-tabs" id="tab">
                <?php foreach ($tabs as $key => $tab): ?>
                  <?php if ($tab['condition']): ?>
                    <li class="<?php echo ($current_tab === $key) ? 'active' : ''; ?>">
                      <?php $view_param = (isset($_GET['view']) && $_GET['view'] === 'report') ? '&view=report' : ''; ?>
                      <a href="auto_manual_report_all_list.php?lo_type=<?php echo $key . $view_param; ?>" aria-expanded="true">
                        <?php echo $tab['label']; ?>
                        <span class="badge"><?php echo $tab['badge_count']; ?></span>
                      </a>
                      <!-- <a href="javascript:void(0);" class="btn btn-primary btn-xs fw-bolder" data-toggle="modal" data-target="#uploadForm">
                        Bulk Import
                      </a> -->
                    </li>
                  <?php endif; ?>
                <?php endforeach; ?>
                <div>
                <p class="text-center alert-info my-1 p-1" style="font-size:14px; color:#8B0000">Note: Auto matched based on Transaction Date,Amount,Transaction Type,UTR Number, and,Account Number</p>
                </div>
              </ul>
            </div>
            <div class=" col-lg-2 col-md-4 col-sm-12 col-xs-12 ">
              <div class="list_icon text-right mr-1">
                <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type'] ?>">
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"
                  onclick="downloadFile('auto_manual_pdf.php', 'payment_Assign_Statement_pdf.pdf', {}, 'Download PDF');"><i
                    class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"
                  onclick="downloadFile('auto_manual_excel.php', 'payment_Assign_Statement_Excel.csv', {}, 'Download Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                  title="Download Excel with all field"
                  onclick="downloadFile('auto_manual_all_excel.php', 'payment_Assign_Statement_all_Excel.csv', {}, 'Download All Excel');"><i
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
                          <?php
                            $today = date('Y-m-d');
                            $three_months_ago = date('Y-m-d', strtotime('-1 month'));
                            ?>
                          <input type="date" name="from_date" class="form-control " id="from_date" value="<?php echo $three_months_ago; ?>"
                            placeholder="From Date" onchange="load_data('',0)" onkeydown="return false">
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <input type="date" name="to_date" class="form-control" id="to_date" value="<?php echo $today; ?>"
                            placeholder="To Date" onchange="load_data('',0)" onkeydown="return false">
                        </div>
                      </div>
                       <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                          <select class="form-control select2" name="import_id" id="import_id"
                            onChange="load_data()">
                            <option value="">--ID--</option>
                            <?php
                              $sql = "SELECT DISTINCT  `id` FROM `fin_banking_imports` ORDER BY id ASC";
                              $result = mysqli_query($con, $sql);

                              while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->id . '">' . $fetch->id . '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>   
                       <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                          <select class="form-control select2" name="details_id" id="details_id"
                            onChange="load_data()">
                            <option value="">--Matched Id--</option>
                            <?php
                              $sql = "SELECT DISTINCT  `id` FROM `single_statement_details` ORDER BY id ASC";
                              $result = mysqli_query($con, $sql);

                              while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->id . '">' . $fetch->id . '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>       
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="pr_number" id="pr_number" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--PR Number--</option>
                            <?php
                            $prQuery = "SELECT DISTINCT pr_num FROM fin_banking_imports WHERE pr_num IS NOT NULL AND pr_num != ''ORDER BY pr_num ASC";
                            $result = mysqli_query($con, $prQuery);
                            while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->pr_num . '">' . $fetch->pr_num . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select name="payment_mode" id="payment_mode" class="form-control select2" onchange="load_data('',0)">
                              <option value="">--Payment Mode--</option>
                              <option value="Online">Online</option>
                              <option value="Offline">Offline</option>
                            </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="org" id="orgn" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--ORGANIZATION--</option>
                            <?php
                            $result = mysqli_query($con, "SELECT organisation,id FROM prj_organisation ORDER BY organisation ASC");

                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="' . $fetch->organisation . '">' . $fetch->organisation . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>                                         
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="bank_acc_name" id="bank_acc_name" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Bank Account Name--</option>
                             <?php
                                $gtbacc = mysqli_query($con, "SELECT DISTINCT `accnm`, `id` FROM `fin_bankaccount` WHERE `status` = '1'");

                                while ($fthbacc = mysqli_fetch_object($gtbacc)) {
                                  echo "<option value='" . $fthbacc->accnm . "'>" . htmlspecialchars($fthbacc->accnm) . "</option>";
                                }
                              ?>
                          </select>
                        </div>
                      </div>              
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="utr_num" id="utr_num" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--UTR / Reference Number--</option>
                            <?php
                            $result = mysqli_query($con, "SELECT DISTINCT  `reference`, `id` FROM `fin_banking_imports` ORDER BY reference DESC ");

                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="' . $fetch->reference . '">' . $fetch->reference . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                                 
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="from_acc_num" id="from_acc_num" class="form-control select2"
                            onchange="load_data('',0)">
                            <option value="">--Account Numbe--</option>
                            <?php
                              $sql = "SELECT DISTINCT `account_num` FROM `fin_banking_imports` ORDER BY account_num DESC";
                              $result = mysqli_query($con, $sql);
                              while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->account_num . '">' . $fetch->account_num . '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>                   
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                          <select class="form-control select2" name="amount_type" id="amount_type" onChange="load_data()">
                            <option value="">--Transaction Type--</option>
                            <option value="Credit">Credit</option>
                            <option value="Debit">Debit</option>
                          </select>
                        </div>
                      </div>                      
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                          <select class="form-control select2" name="amount" id="amount"
                            onChange="load_data()">
                            <option value="">--Amount--</option>
                            <?php
                              $sql = "SELECT DISTINCT  `transac_amt` FROM `fin_banking_imports` ORDER BY transac_amt DESC";
                              $result = mysqli_query($con, $sql);

                              while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->transac_amt . '">' . $fetch->transac_amt . '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>   

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="created_by" class="form-control select2" id="created_by"
                            onchange="load_data('',0)">
                            <option value="">--CREATED BY--</option>
                            <?php echo getallEmployeeselectOption($con); ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="status" class="form-control select2" id="status" onchange="load_data()">
                            <option value=''>---APPROVAL STATUS---</option>
                            <option value="0,2">Pending</option>
                            <option value="1">Approved</option>
                            <option value="3">Recheck</option>
                            <option value="4">Hold</option>
                            <option value="6">Reject</option>                           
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
                      <div class="col-lg-2 col-md-12 col-sm-6 col-xs-12">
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
                            <th id="id" class="text-center sorting">SL.NO</th>
                            <th id="idd" class="text-center sorting">Id</th>
                            <th id="mat_id" class="text-center sorting"><?= breakWords('Matched Id', 1); ?></th>
                            <th id="pr_num" class="text-center sorting"><?= breakWords('Payment Request No', 1); ?></th>
                            <th id="pay_mode" class="text-center sorting"><?= breakWords('Payment Mode', 1); ?></th>
                            <?php if (in_array($lo_type, ['all_match'])) { ?>
                              <th id="type" class="text-center sorting">Type</th>
                            <?php } ?>                           
                            <th id="utr_number" class="text-center sorting"><?= breakWords('UTR/ Reference Number', 2); ?></th>
                            <th id="amount_type" class="text-center sorting"><?= breakWords('Transaction Type', 1); ?></th>  
                            <th id="amount" class="text-center sorting">Amount</th>                      
                            <th id="org" class="text-center sorting">Organization</th>                 
                            <th id="bank_acc_name" class="text-center sorting"><?= breakWords('Bank Account Name', 2); ?></th>                           
                            <th id="tran_date" class="text-center sorting"><?= breakWords('Transaction Date', 1); ?></th>
                            <th id="to_acc_no" class="text-center sorting">Account Number</th>                                                  
                            <th id="upload_file" class="text-center sorting"><?= breakWords('Uploaded File', 1); ?></th>                                                   
                            <th id="c_by" class="text-center sorting">Created By</th>
                            <th id="created_on" class="text-center sorting">Created On</th>
                            <th id="status" class="text-center sorting">Status</th>
                            <th id="stage" class="text-center sorting">Stage</th>
                            <th id="act" class="text-center sorting">Operations</th>                          
                          </tr>
                        </thead>
                        <tbody id="all_data">
                          <?php
                          if (isset($tabs[$current_tab]) && !empty($tabs[$current_tab]['condition'])){
                              $allquery = [$current_tab => "SELECT fbi.*, fbi.id AS fbi_id, fpe.payment_mode,de.auto_manual_type, de.id AS detail_id, fsp.*, y.organisation,ms.fullname, z.accnm,fmp.new_utr, fmp.manualpay_appr_status   FROM fin_banking_imports fbi LEFT JOIN fin_statement_preview fsp ON fsp.id = fbi.preview_id LEFT JOIN single_statement_details de ON DATE(de.transaction_date)=DATE(fbi.transac_dt) AND de.utr_number=fbi.reference AND de.account_number=fbi.account_num AND de.amount_type=fbi.transac_type AND de.amount=fbi.transac_amt LEFT JOIN fin_payment_entry fpe ON fpe.bnkimprt_id=fbi.id LEFT JOIN prj_organisation y ON y.id=fsp.orgnstn_id LEFT JOIN fin_bankaccount z ON fsp.bnkacc_id=z.id LEFT JOIN mstr_emp ms ON ms.id = fsp.upload_by LEFT JOIN fin_manual_payment fmp ON fmp.import_id = fbi.id  {$tabs[$current_tab]['query_cond']}"];
                          }

                          $lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : '';
                          $res = isset($allquery[$lo_type]) ? $allquery[$lo_type] : $allquery['my_tab'];

                          ?>
                        </tbody>
                      </table>
                    </div>
                    <div id="rows_count"></div>
                    <div id="modal"></div>
                    <div id="dynamicModalContainer"></div>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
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
    let th = $('#listing_tab th').map(function () {
      return $(this).text();
    }).get();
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

    var tab = '<?= ($lo_type == '') ? 'all_match' : $lo_type; ?>';
    var page_current = 'auto_manual_report_all_list_' + tab;
    var currentPage = sessionStorage.getItem(page_current) || 0;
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
  var firstLoad = true;

  function load_data(current, start) {

    if (firstLoad) {
      let today = moment().format("YYYY-MM-DD");
      let last3 = moment().subtract(2, 'month').format("YYYY-MM-DD");

      $("#from_date").val(last3);
      $("#to_date").val(today);

      firstLoad = false;
    }

    //alert('fghj');
    $('#listing_tab td, #listing_tab th').show();
    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    var tab = "<?= $lo_type; ?>";
    var page_current = 'auto_manual_report_all_list_' + tab;
    sessionStorage.setItem(page_current, current);

    var query         = "<?php echo $res; ?>";
    var pg_type       = $('#lo_type').val();
    var fromDate      = $("#from_date").val() || '';
    var toDate        = $("#to_date").val() || '';  
    var orgn          = $('#orgn').val();
    var bank_acc_name = $('#bank_acc_name').val();  
    var utr_num       = $('#utr_num').val();
    var tran_date     = $('#tran_date').val();
    var acc_num       = $('#from_acc_num').val();
    var amount_type   = $('#amount_type').val();
    var amount        = $('#amount').val();
    let pr_number     = $('#pr_number').val(); 
    let payment_mode  = $('#payment_mode').val(); 
    var created_by    = $('#created_by').val();
    var status        = $('#status').val();
    var details_id    = $('#details_id').val();
    var import_id     = $('#import_id').val();
    var search_input_all = $('#search_input_all').val().trim();

    
    // ---------------- Filters ----------------
      if (utr_num !== '') query += " AND fbi.reference = '" + utr_num + "' ";
      if (acc_num !== '') query += " AND fbi.account_num = '" + acc_num + "' ";
      if (amount_type !== '') query += " AND fbi.transac_type = '" + amount_type + "' ";
      if (amount !== '') query += " AND fbi.transac_amt = '" + amount + "' ";
      if (pr_number !== '') query += " AND fbi.pr_num = '" + pr_number + "' "; 
      if (payment_mode !== '') query += " AND fpe.payment_mode = '" + payment_mode + "' "; 
      if (orgn !== '') query += " AND y.organisation = '" + orgn + "' "; 
      if (bank_acc_name !== '') query += " AND TRIM(LOWER(z.accnm))  = '" + bank_acc_name + "' ";
      if (created_by !== '') query += " AND fsp.upload_by = '" + created_by + "' ";
      if (status !== '') query += " AND fsp.is_approved = '" + status + "' ";
      if (details_id != '') query += "AND de.id = '" + details_id + "' ";
      if (import_id != '') query += "AND fbi.id = '" + import_id + "' ";
      if (fromDate != '' && toDate != '') query += " AND DATE(fsp.upload_dt) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";      
      //alert("Final Query: " + query); 
    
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
          query += "And" + (
            format.includes('HH')
              ? "(fsp.upload_dt = '" + search_input_all1 + "' OR fbi.transac_dt = '" + search_input_all1 + "')"
              : "(DATE(fsp.upload_dt) = '" + search_input_all1 + "' OR DATE(fbi.transac_dt) = '" + search_input_all1 + "')"
          );
          is_date = true;
          break;
        }
      }

      if (!is_date) {
       query += " AND (" +
          "LOWER(y.organisation) LIKE LOWER('%" + search_input_all + "%') " +          
          "OR LOWER(ms.fullname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(z.accnm) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(fbi.reference) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(fbi.account_num) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(fbi.transac_type) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(fbi.transac_amt) LIKE LOWER('%" + search_input_all + "%') " +         
          "OR LOWER(fbi.payee_name) LIKE LOWER('%" + search_input_all + "%')" +
          "OR LOWER(fbi.pr_num) LIKE LOWER('%" + search_input_all + "%')" +
          "OR LOWER(fbi.id) LIKE LOWER('%" + search_input_all + "%')" +
          "OR LOWER(de.id) LIKE LOWER('%" + search_input_all + "%')" +
          "OR LOWER(fpe.payment_mode) LIKE LOWER('%" + search_input_all + "%')" +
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
      sortby = " ORDER BY fbi.`id` DESC";
    }
    if (field === 'org') {
      query += " ORDER BY y.organisation";
    }
    if (field === 'bank_acc_name') {
      query += " ORDER BY z.accnm";
    }
    if (field === 'utr_number') {
      query += " ORDER BY fbi.reference";
    }
    if (field === 'tran_date') {
      query += " ORDER BY fbi.transac_dt";
    } 
    if (field === 'to_acc_no') {
      query += " ORDER BY fbi.account_num";
    }
    if (field === 'amount_type') {
      query += " ORDER BY fbi.transac_type";
    }
    if (field === 'amount') {
      query += " ORDER BY fbi.transac_amt";
    }
    if (field === 'c_by') {
      query += " ORDER BY fsp.upload_by";
    }
    if (field === 'created_on') {
      query += " ORDER BY fsp.upload_dt";
    }
    if (field === 'idd') {
      query += " ORDER BY fbi.id";
    }
    if (field === 'mat_id') {
      query += " ORDER BY de.id ";
    }
    if (field === 'pr_num') {
      query += " ORDER BY fbi.pr_num ";
    }
    if (field === 'pay_mode') {
      query += " ORDER BY fpe.payment_mode ";
    }
    //alert("Final Query: " + query);
    
    if (field == 'id' || field == 'act' || field == 'status' || field == 'stage') {
      query += " ORDER BY fsp.`id`";
    }
    var url = (pg_type == 'pending' || pg_type == 'recheck' || pg_type == 'hold') ? "pending_pagintion.php": "auto_manual_all_pagination.php";    
    query += sortby;
    global = query;

    // console.log(query);
    // return false;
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
  var lo_type = "<?php echo isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all_match'; ?>";

  // Optionally, map lo_type to a tab or endpoint if needed
  var fnf_tab = (lo_type === 'all_match') ? 'all_match' :
    (lo_type === 'manual_match') ? 'manual_match' :   
    (lo_type === '') ? 'all_match' :
    'other';

  // Set module_dtls based on the tab
  if (fnf_tab == 'all_match') {
    module_dtls = "finance/bankassign/auto_manual_report_all_list.php?lo_type=all_match";
  } else if (fnf_tab == 'manual_match') {
    module_dtls = "finance/bankassign/auto_manual_report_all_list.php?lo_type=manual_match";
  } 


  var module = "Finance";
  var sub_module = "Payment";
  var sub_sub_module = "Payment Assign Section";
  var sub_sub_module2 = "";
  var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
  var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";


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
    xhr.open('POST', "<?php echo SITE_URL; ?>/basic/finance/bankassign/" + endpoint, true);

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

<script>
   $(document).on("click", ".openMoveModal", function () {
    var fbi_id  = $(this).data("fbi_id");
    var action_type = $(this).data("action"); 

    $.ajax({
        url: "manual_match_bankassign/manualpay_match_modal.php",
        type: "POST",
        data: {                    
            fbi_id: fbi_id,
            action_type: action_type
        },
        success: function(response) {
            $("#dynamicModalContainer").html(response); 
            $("#matchModal").modal("show"); 
        }
    });
});
</script>



