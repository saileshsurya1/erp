<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include_once "../../erp_reports/all_activity/function.php";



//FOR COUNTING.....
$sessionid = $_SESSION['ERP_SESS_ID'];
$lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all';

$all_menu      = ['all', 'all_match', 'all_unmatch'];



if (in_array($lo_type, $all_menu)) {
  $all         = mysqli_query($con, "SELECT * FROM fin_invoice_gst_report ORDER BY `id` DESC");
  $all_match   = mysqli_query($con, "SELECT x.id FROM fin_invoice_gst_report x LEFT JOIN fin_gst_inout_bulkupl bg ON x.party_gst = bg.gstin_of_supplier AND x.invoice_number = bg.invoice_number AND x.invoice_date = bg.invoice_date AND x.invoice_value = bg.invoice_value AND x.igst = bg.igst AND x.cgst = bg.cgst AND x.sgst = bg.sgst AND x.cess = bg.cess WHERE bg.id IS NOT NULL");
  $all_unmatch = mysqli_query($con, "SELECT x.id FROM fin_invoice_gst_report x LEFT JOIN fin_gst_inout_bulkupl bg ON x.party_gst = bg.gstin_of_supplier AND x.invoice_number = bg.invoice_number AND x.invoice_date = bg.invoice_date AND x.invoice_value = bg.invoice_value AND x.igst = bg.igst AND x.cgst = bg.cgst AND x.sgst = bg.sgst AND x.cess = bg.cess WHERE bg.id IS NULL");
  
  $all_total         = mysqli_num_rows($all);
  $all_match_total = mysqli_num_rows($all_match);
  $all_unmatch_total = mysqli_num_rows($all_unmatch);
 
}

?>
<?php

$tabs = [
  'all' => [
    'label' => 'ALL',
    'badge_count' => $all_total,
    'header' => '<b>All Erp Gst Input Details List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "",
    'query_fetch' => "",
    'query_append' => "",
  ],
  'all_match' => [
    'label' => 'MATCHED',
    'badge_count' => $all_match_total,
    'header' => '<b>All Erp Gst Input Details List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => " AND bg.id IS NOT NULL ",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_unmatch' => [
    'label' => 'UNMATCHED',
    'badge_count' => $all_unmatch_total,
    'header' => '<b>All Erp Gst Input Details List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND bg.id IS NULL ",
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
  <title><?php echo strip_tags($tabs[$current_tab]['header']) ?></title>
<?php endif; ?>
<link rel="stylesheet" type="text/css" href="list.css">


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
                      <a href="all_erpgst_report_list.php?lo_type=<?php echo $key . $view_param; ?>" aria-expanded="true">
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
                  onclick="downloadFile('erpgst_pdf.php', 'ERPGST_InputDetails_pdf.pdf', {}, 'Download PDF');"><i
                    class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"
                  onclick="downloadFile('erpgst_excel.php', 'ERPGST_InputDetails_Excel.csv', {}, 'Download Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                  title="Download Excel with all field"
                  onclick="downloadFile('erpgst_all_excel.php', 'ERPGST_InputDetails_All_Excel.csv', {}, 'Download All Excel');"><i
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
                          <select name="name_party" id="name_party" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Name Of The Party--</option>
                            <?php
                              $reqQuery = "SELECT DISTINCT party_name FROM fin_invoice_gst_report WHERE party_name IS NOT NULL AND party_name != '' ORDER BY party_name ASC";
                              $result = mysqli_query($con, $reqQuery);
                              while ($row = mysqli_fetch_object($result)) {
                                echo '<option value="' . htmlspecialchars($row->party_name) . '">'
                                    . htmlspecialchars($row->party_name) .
                                    '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>
                       
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group mb-1">
                              <select name="party_gst" id="party_gst" class="form-control select2" onchange="load_data('',0)">
                                  <option value="">-- Party Gst No--</option>
                                  <?php
                                  $gstQuery = "SELECT id, party_gst FROM fin_invoice_gst_report GROUP BY party_gst ORDER BY party_gst ASC";
                                  $gstResult = mysqli_query($con, $gstQuery);

                                  while ($gst = mysqli_fetch_object($gstResult)) {
                                      echo '<option value="' . $gst->party_gst . '">' . htmlspecialchars($gst->party_gst) . '</option>';
                                  }
                                  ?>
                              </select>
                          </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group mb-1">
                              <select name="parent_type" id="parent_type" class="form-control select2" onchange="load_data('',0)">
                                  <option value="">--Party Type--</option>
                                  <option value="1">Supplier</option>
                                  <option value="2">Vendor</option>
                                  <option value="3">Transporter</option>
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
                              echo '<option value="' . $fetch->id . '">' . $fetch->organisation . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                     
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group mb-1">
                              <select name="state_id" id="state_id" class="form-control select2" onchange="load_data('',0)">
                                  <option value="">-- State--</option>
                                  <?php
                                  $stateQuery = "SELECT id, sname FROM prj_state ORDER BY sname ASC";
                                  $stateResult = mysqli_query($con, $stateQuery);

                                  while ($state = mysqli_fetch_object($stateResult)) {
                                      echo '<option value="' . $state->id . '">' . htmlspecialchars($state->sname) . '</option>';
                                  }
                                  ?>
                              </select>
                          </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group mb-1">
                              <select name="org_gst" id="org_gst" class="form-control select2" onchange="load_data('',0)">
                                  <option value="">--Organisation GST No--</option>
                                  <?php
                                  $gstQuery = "SELECT DISTINCT org_gst 
                                              FROM fin_invoice_gst_report 
                                              WHERE org_gst IS NOT NULL 
                                              AND org_gst != '' 
                                              ORDER BY org_gst ASC";

                                  $gstResult = mysqli_query($con, $gstQuery);

                                  while ($gst = mysqli_fetch_object($gstResult)) {
                                      echo '<option value="' . htmlspecialchars($gst->org_gst) . '">'
                                          . htmlspecialchars($gst->org_gst) .
                                          '</option>';
                                  }
                                  ?>
                              </select>
                          </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group mb-1">
                              <select name="invoice_number" id="invoice_number" class="form-control select2" onchange="load_data('',0)">
                                  <option value="">--Invoice Number--</option>
                                  <?php
                                  $invoiceQuery = "SELECT DISTINCT invoice_number FROM fin_invoice_gst_report  WHERE invoice_number IS NOT NULL AND invoice_number != '' ORDER BY invoice_number ASC";
                                  $invoiceResult = mysqli_query($con, $invoiceQuery);
                                  while ($invoice = mysqli_fetch_object($invoiceResult)) {
                                      echo '<option value="' . htmlspecialchars($invoice->invoice_number) . '">'
                                          . htmlspecialchars($invoice->invoice_number) .
                                          '</option>';
                                  }
                                  ?>
                              </select>
                          </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select name="invoice_value" id="invoice_value" class="form-control select2" onchange="load_data('',0)">
                                <option value="">--Invoice Amount--</option>
                                <?php
                                $amountQuery = "SELECT DISTINCT invoice_value  FROM fin_invoice_gst_report WHERE invoice_value IS NOT NULL AND invoice_value != '' ORDER BY invoice_value ASC";
                                $amountResult = mysqli_query($con, $amountQuery);
                                while ($amount = mysqli_fetch_object($amountResult)) {
                                    echo '<option value="' . htmlspecialchars($amount->invoice_value) . '">'
                                        . htmlspecialchars($amount->invoice_value) .
                                        '</option>';
                                }
                                ?>
                            </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select name="basic" id="basic" class="form-control select2" onchange="load_data('',0)">
                                <option value="">--Basic --</option>
                                <?php
                                $basicQuery = "SELECT DISTINCT basic FROM fin_invoice_gst_report WHERE basic IS NOT NULL  AND basic != '' ORDER BY basic ASC";
                                $basicResult = mysqli_query($con, $basicQuery);
                                while ($basic = mysqli_fetch_object($basicResult)) {
                                    echo '<option value="' . htmlspecialchars($basic->basic) . '">'
                                        . htmlspecialchars($basic->basic) .
                                        '</option>';
                                }
                                ?>
                            </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select name="gst" id="gst" class="form-control select2" onchange="load_data('',0)">
                                <option value="">--GST --</option>
                                <?php
                                $gstQuery = "SELECT DISTINCT gst FROM fin_invoice_gst_report WHERE gst IS NOT NULL AND gst != '' ORDER BY gst ASC";
                                $gstResult = mysqli_query($con, $gstQuery);
                                while ($gst = mysqli_fetch_object($gstResult)) {
                                    echo '<option value="' . htmlspecialchars($gst->gst) . '">'
                                        . htmlspecialchars($gst->gst) .
                                        '</option>';
                                }
                                ?>
                            </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group mb-1">
                              <select name="match_status" id="match_status" class="form-control select2" onchange="load_data('',0)">
                                  <option value="">-- Match Status --</option>
                                  <option value="Matched">Matched</option>
                                  <option value="Unmatched">Unmatched</option>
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
                            <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?> >10</option>
                            <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?> >25</option>
                            <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?> >50</option>
                            <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?> >100</option>
                            <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?> >200</option>
                            <option value="5000" <?php if($_SESSION['maxRow']=='5000'){echo "selected";}?> >Show ALL Rows</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-4 col-md-2 col-sm-3 col-xs-6">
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
                            <th id="party_name" class="text-center sorting"><?= breakWords('Name Of The Party', 2); ?></th>
                            <th id="partygst" class="text-center sorting"><?= breakWords('Party Gst No', 2); ?></th>                       
                            <th id="parttype" class="text-center sorting"><?= breakWords('Party Type', 1); ?></th>
                            <th id="org" class="text-center sorting">Organisation</th> 
                            <th id="stateid" class="text-center sorting">State</th>
                            <th id="orgst" class="text-center sorting"><?= breakWords('Organisation GstNo', 1); ?></th> 
                            <th id="invnum" class="text-center sorting"><?= breakWords('Invoice Number', 1); ?></th> 
                            <th id="invdate" class="text-center sorting"><?= breakWords('Invoice Date', 1); ?></th>                            
                            <th id="invamt" class="text-center sorting"><?= breakWords('Invoice Amount', 1); ?></th> 
                            <th id="basicc" class="text-center sorting">Basic</th> 
                            <th id="gstt" class="text-center sorting">GST</th>
                            <th id="ingtax" class="text-center sorting"><?= breakWords('Integrated Tax(₹)', 1); ?></th> 
                            <th id="centax" class="text-center sorting"><?= breakWords('Central Tax(₹)', 1); ?></th> 
                            <th id="statetax" class="text-center sorting"><?= breakWords('State/UT Tax(₹)', 1); ?></th>
                            <th id="ces" class="text-center sorting"><?= breakWords('Cess(₹)', 1); ?></th> 
                            <th id="filldate" class="text-center sorting"><?= breakWords('GSTR-1/1A/IFF/GSTR-5 FilingDate', 1); ?></th>
                            <th id="match" class="text-center sorting">Matching</th>
                            <th id="req_by" class="text-center sorting">Created By</th>
                            <th id="req_on" class="text-center sorting">Created On</th>                                            
                          </tr>
                        </thead>
                        <tbody id="all_data">
                          <?php
                          if (isset($tabs[$current_tab]) && !empty($tabs[$current_tab]['condition'])){
                            $allquery = [$current_tab => "SELECT x.*, o.organisation, p.pname, sp.spname, emp.fullname AS createdby_name, prs.sname,
                            CASE 
                                WHEN bg.id IS NOT NULL THEN 'Matched'
                                ELSE 'Unmatched'
                            END AS match_status  FROM fin_invoice_gst_report x LEFT JOIN prj_organisation o ON x.party_org = o.id LEFT JOIN prj_project p ON x.party_prj = p.id LEFT JOIN prj_subproject sp ON x.party_subprj = sp.id LEFT JOIN prj_state prs ON x.state_id = prs.id LEFT JOIN mstr_emp emp ON emp.id = x.created_by LEFT JOIN fin_gst_inout_bulkupl bg
                            ON x.party_gst = bg.gstin_of_supplier AND x.invoice_number = bg.invoice_number AND x.invoice_date = bg.invoice_date AND x.invoice_value = bg.invoice_value AND x.igst = bg.igst AND x.cgst = bg.cgst AND x.sgst = bg.sgst AND x.cess = bg.cess  WHERE x.id != '' {$tabs[$current_tab]['query_cond']}"];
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

    var tab = '<?= ($lo_type == '') ? 'my' : $lo_type; ?>';
    var page_current = 'all_erpgst_report_list_' + tab;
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

  function load_data(current, start) {
    localStorage.setItem("current", current);
    localStorage.setItem("start", start);

    //alert('fghj');
    $('#listing_tab td, #listing_tab th').show();
    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    var tab = "<?= $lo_type; ?>";
    var page_current = 'all_erpgst_report_list_' + tab;
    sessionStorage.setItem(page_current, current);

    var query     = <?php echo json_encode($res); ?>;
    var pg_type       = $('#lo_type').val();
    var fromDate      = $("#from_date").val() || '';
    var toDate        = $("#to_date").val() || '';  
    var name_party    = $('#name_party').val();
    var party_gst     = $('#party_gst').val();
    var parent_type    = $('#parent_type').val();
    var orgn          = $('#orgn').val();
    var state_id      = $('#state_id').val();
    var org_gst       = $('#org_gst').val();
    var invoice_number = $('#invoice_number').val();
    var invoice_value = $('#invoice_value').val();
    var basic         = $('#basic').val();
    var gst           = $('#gst').val();
    var created_by    = $('#created_by').val();
    var status        = $('#status').val();
    var match_status = $('#match_status').val();
    
    var search_input_all = $('#search_input_all').val().trim();
     //alert("Selected payee_id: " + payee_id);                  

    // ---------------- Filters ----------------
    
    if (fromDate != '' && toDate != '') query += " AND DATE(x.created_date) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
    if (name_party != '') query += " AND x.party_name = '" + name_party + "' ";  
    if (party_gst != '') query += " AND x.party_gst = '" + party_gst + "' ";
    if (parent_type != '') query += " AND x.parent_type = '" + parent_type + "' ";
    if (orgn != '') query += " AND x.party_org = '" + orgn + "' ";
    if (state_id != '') query += " AND x.state_id  = '" + state_id + "' ";
    if (org_gst != '') query += " AND x.org_gst  = '" + org_gst + "' ";
    if (invoice_number != '')  query += " AND TRIM(REPLACE(REPLACE(x.invoice_number, '\r', ''), '\n', '')) = '" + invoice_number.trim() + "' ";
    if (invoice_value != '') query += " AND TRIM(x.invoice_value) = '" + invoice_value.trim() + "' ";
    if (basic != '') query += " AND x.basic  = '" + basic + "' ";
    if (gst != '') query += " AND x.gst  = '" + gst + "' ";
    if (created_by != '') query += " AND x.created_by  = '" + created_by + "' ";
    if (match_status != '') {
        query += " AND (CASE WHEN bg.id IS NOT NULL THEN 'Matched' ELSE 'Unmatched' END) = '" + match_status + "' ";
    }

    //console.log("Final Query: " + query);
    
    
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
              ? "(x.created_date = '" + search_input_all1 + "' OR x.invoice_date = '" + search_input_all1 + "' OR x.gstr_filing_date = '" + search_input_all1 + "')"
              : "(DATE(x.created_date) = '" + search_input_all1 + "' OR x.invoice_date = '" + search_input_all1 + "' OR x.gstr_filing_date = '" + search_input_all1 + "' )"
              
          );
          is_date = true;
          break;
        }
      }
      //console.log("Final Query: " + query);


      if (!is_date) {
         query += " AND (" +
          "LOWER(x.party_name) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(o.organisation) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(p.pname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(sp.spname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(emp.fullname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(prs.sname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.party_gst) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.org_gst) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.invoice_number) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.invoice_value) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.basic) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(x.gst) LIKE LOWER('%" + search_input_all + "%') " + 
          "OR LOWER(CASE WHEN x.parent_type = '1' THEN 'supplier'WHEN x.parent_type = '2' THEN 'vendor' WHEN x.parent_type = '3' THEN 'transporter'ELSE '' END) LIKE LOWER('%" + search_input_all + "%') " +
        ")";
      }
    }
    //console.log("Final Query: " + query);
  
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
      sortby = " ORDER BY x.`id` DESC";
    }
    if (field === 'party_name') {
      query += " ORDER BY x.party_name";
    }
    if (field === 'partygst') {
      query += " ORDER BY x.party_gst";
    }
    if (field === 'org') {
      query += " ORDER BY o.organisation";
    }
    if (field === 'stateid') {
      query += " ORDER BY x.state_id";
    }
    if (field === 'orgst') {
      query += " ORDER BY x.org_gst";
    }
    if (field === 'invnum') {
      query += " ORDER BY x.invoice_number";
    }
    if (field === 'invamt') {
      query += " ORDER BY x.invoice_value";
    }
    if (field === 'invdate') {
      query += " ORDER BY x.invoice_date";
    }
    if (field === 'basicc') {
      query += " ORDER BY x.basic";
    }
    if (field === 'gstt') {
      query += " ORDER BY x.gst";
    }
    if (field === 'filldate') {
      query += " ORDER BY x.gstr_filing_date";
    }
    
    if (field === 'req_by') {
      query += " ORDER BY emp.fullname";
    }
    if (field === 'req_on') {
      query += " ORDER BY x.created_on";
    }
    
    if (field == 'id' || field == 'match') {
      query += " ORDER BY x.`id`";
    }
    var url = (pg_type == 'pending' || pg_type == 'recheck' || pg_type == 'hold') ? "pending_pagination.php": "all_erpgst_pagination.php";    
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
        //alert(data);
        var obj = jQuery.parseJSON(data);
        $('#all_data').html(obj['tbl']);
        $('#modal').html(obj['tbl1']);
        $('#rows_count').html(obj['pgHtml']);
        
        // Convert count to number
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
  var lo_type = "<?php echo isset($_GET['lo_type']) ? $_GET['lo_type'] : 'my_all'; ?>";

  var fnf_tab = (lo_type === 'all') ? 'all' :
    (lo_type === 'all_match') ? 'all_match' :
    (lo_type === 'all_unmatch') ? 'all_unmatch' :
    (lo_type === '') ? 'all' :
    'other';

  if (fnf_tab == 'all') {
    module_dtls = "finance/gst_input/all_erpgst_report_list.php?lo_type=all";
  } else if (fnf_tab == 'all_match') {
    module_dtls = "finance/gst_input/all_erpgst_report_list.php?lo_type=all_match";
  } else if (fnf_tab == 'all_unmatch') {
    module_dtls = "finance/gst_input/all_erpgst_report_list.php?lo_type=all_unmatch";
  } 

  var module          = "Finance";
  var sub_module      = "Gst Input And Output";
  var sub_sub_module  = "All Erp Gst Input Details";
  var sub_sub_module2 = "N/A";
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
    xhr.open('POST', "<?php echo SITE_URL; ?>/basic/finance/gst_input/" + endpoint, true);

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


