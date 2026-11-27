<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include_once "../../erp_reports/all_activity/function.php";


//FOR COUNTING.....
$sessionid = $_SESSION['ERP_SESS_ID'];
$lo_type   = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'auto';
$all_menu  = ['auto', 'pendingmanual','manual'];


if (in_array($lo_type, $all_menu)) {
  $auto    = mysqli_query($con, "SELECT x.id  FROM fin_gst_inout_bulkupl x  LEFT JOIN fin_gst_inout fg ON x.gst_inout_id = fg.id LEFT JOIN fin_invoice_gst_report ir ON ir.party_gst = x.gstin_of_supplier AND ir.invoice_number = x.invoice_number AND ir.invoice_date = x.invoice_date  AND ir.invoice_value = x.invoice_value AND ir.igst = x.igst AND ir.cgst = x.cgst AND ir.sgst = x.sgst  AND ir.cess  = x.cess WHERE fg.gst_appr_status = '1' AND ir.party_gst = x.gstin_of_supplier AND ir.invoice_date = x.invoice_date AND ir.invoice_value = x.invoice_value AND ir.igst = x.igst AND ir.cgst = x.cgst AND ir.sgst = x.sgst AND ir.cess = x.cess ORDER BY x.`id` DESC");

  $pendingmanual = mysqli_query($con, "SELECT x.id FROM fin_gst_inout_bulkupl x LEFT JOIN fin_gst_inout fg ON x.gst_inout_id = fg.id LEFT JOIN fin_manual_erpgst m ON m.id = (SELECT MAX(id) FROM fin_manual_erpgst WHERE bulk_excel_gstid = x.id) LEFT JOIN fin_invoice_gst_report ir ON ir.party_gst = x.gstin_of_supplier AND ir.invoice_number = x.invoice_number AND ir.invoice_date = x.invoice_date AND ir.invoice_value = x.invoice_value AND ir.igst = x.igst AND ir.cgst = x.cgst AND ir.sgst = x.sgst AND ir.cess = x.cess WHERE fg.gst_appr_status = '1'AND (m.id IS NULL OR m.manual_gst_appr_status = '6') AND ir.id IS NULL ORDER BY x.id DESC");

  $manual  = mysqli_query($con, "SELECT x.id FROM fin_manual_erpgst x WHERE x.manual_gst_appr_status = '1' ORDER BY x.`id` DESC");
  
  $all_auto   = mysqli_num_rows($auto);
  $all_pendingmanual = mysqli_num_rows($pendingmanual);
  $all_manual = mysqli_num_rows($manual);
  
}

// } 
?>
<?php

$tabs = [
  // ALL rasign
  'auto' => [
    'label' => 'Auto Matched',
    'badge_count' => $all_auto,
    'header' => '<b>Matched Gst Upload Report List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND ir.party_gst = x.gstin_of_supplier  AND ir.invoice_number = x.invoice_number AND ir.invoice_date = x.invoice_date AND ir.invoice_value = x.invoice_value AND ir.igst = x.igst AND ir.cgst = x.cgst AND ir.sgst = x.sgst AND ir.cess = x.cess", 
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'pendingmanual' => [
    'label' => 'Pending Manual Match',
    'badge_count' => $all_pendingmanual,
    'header' => '<b>Pending Manual Match Gst Upload Report List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND (me.id IS NULL OR me.manual_gst_appr_status = '6') AND ir.id IS NULL",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'manual' => [
    'label' => 'Manual Matched',
    'badge_count' => $all_manual,
    'header' => '<b>Manual Matched Gst Upload Report List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND me.manual_gst_appr_status='1' ",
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
            <div class="col-lg-10 col-md-8 col-sm-12 col-xs-12 px-2">
              <ul class="nav nav-tabs" id="tab">
                <?php foreach ($tabs as $key => $tab): ?>
                  <?php if ($tab['condition']): ?>
                    <li class="<?php echo ($current_tab === $key) ? 'active' : ''; ?>">
                      <?php $view_param = (isset($_GET['view']) && $_GET['view'] === 'report') ? '&view=report' : ''; ?>
                      <a href="all_gst_assignment_list.php?lo_type=<?php echo $key . $view_param; ?>" aria-expanded="true">
                        <?php echo $tab['label']; ?>
                        <span class="badge"><?php echo $tab['badge_count']; ?></span>
                      </a>                   
                    </li>
                  <?php endif; ?>
                <?php endforeach; ?>
              </ul>
            </div>
            <div class=" col-lg-2 col-md-4 col-sm-12 col-xs-12 ">
              <div class="list_icon text-right mr-1">
                <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type'] ?>">
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"
                  onclick="downloadFile('reportgst_pdf.php', 'GstAssignment_Report_pdf.pdf', {}, 'Download PDF');"><i
                    class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"
                  onclick="downloadFile('reportgst_excel.php', 'GstAssignment_Report_Excel.csv', {}, 'Download Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                  title="Download Excel with all field"
                  onclick="downloadFile('reportgst_allexcel.php', 'GstAssignment_Report_all_Excel.csv', {}, 'Download All Excel');"><i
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
                      
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                          <select class="form-control select2" name="gstin_Sup" id="gstin_Sup"
                            onChange="load_data()">
                            <option value="">---GSTIN Of Supplier	---</option>
                            <?php
                              $sql = "SELECT DISTINCT  `gstin_of_supplier` FROM `fin_gst_inout_bulkupl` ORDER BY gstin_of_supplier DESC";
                              $result = mysqli_query($con, $sql);

                              while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->gstin_of_supplier  . '">' . $fetch->gstin_of_supplier . '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                          <select class="form-control select2" name="trade_name" id="trade_name"
                            onChange="load_data()">
                            <option value="">--Trade/Legal Name--</option>
                            <?php
                              $sql = "SELECT DISTINCT  `trade_legal_name` FROM `fin_gst_inout_bulkupl` ORDER BY trade_legal_name ASC";
                              $result = mysqli_query($con, $sql);

                              while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->trade_legal_name . '">' . $fetch->trade_legal_name . '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>  
                      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                          <select class="form-control select2" name="invoice_num" id="invoice_num"
                            onChange="load_data()">
                            <option value="">--Invoice Number--</option>
                            <?php
                              $sql = "SELECT DISTINCT  `invoice_number` FROM `fin_gst_inout_bulkupl` ORDER BY invoice_number ASC";
                              $result = mysqli_query($con, $sql);

                              while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->invoice_number . '">' . $fetch->invoice_number . '</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>    
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="invoice_type" id="invoice_type" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Invoice Type--</option>
                            <?php
                            $prQuery = "SELECT DISTINCT  `invoice_type` FROM `fin_gst_inout_bulkupl` ORDER BY invoice_type ASC";
                            $result = mysqli_query($con, $prQuery);
                            while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->invoice_type . '">' . $fetch->invoice_type . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="invoice_val" id="invoice_val" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Invoice Value(₹)--</option>
                            <?php
                            $prQuery = "SELECT DISTINCT  `invoice_value` FROM `fin_gst_inout_bulkupl` ORDER BY invoice_value ASC";
                            $result = mysqli_query($con, $prQuery);
                            while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->invoice_value . '">' . $fetch->invoice_value . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="place_of_supply" id="place_of_supply" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Place Of Supply--</option>
                            <?php
                            $prQuery = "SELECT DISTINCT  `place_of_supply` FROM `fin_gst_inout_bulkupl` ORDER BY place_of_supply ASC";
                            $result = mysqli_query($con, $prQuery);
                            while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->place_of_supply . '">' . $fetch->place_of_supply . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="taxable_value" id="taxable_value" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Taxable Value--</option>
                            <?php
                            $prQuery = "SELECT DISTINCT  `taxable_value` FROM `fin_gst_inout_bulkupl` ORDER BY taxable_value ASC";
                            $result = mysqli_query($con, $prQuery);
                            while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->taxable_value . '">' . $fetch->taxable_value . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="intg_tax" id="intg_tax" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Integrated Tax(₹)--</option>
                            <?php
                            $prQuery = "SELECT DISTINCT  `igst` FROM `fin_gst_inout_bulkupl` ORDER BY igst ASC";
                            $result = mysqli_query($con, $prQuery);
                            while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->igst . '">' . $fetch->igst . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="cen_tax" id="cen_tax" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Central Tax(₹)--</option>
                            <?php
                            $prQuery = "SELECT DISTINCT  `cgst` FROM `fin_gst_inout_bulkupl` ORDER BY cgst ASC";
                            $result = mysqli_query($con, $prQuery);
                            while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->cgst . '">' . $fetch->cgst . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="state_tax" id="state_tax" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--State/UT Tax(₹)--</option>
                            <?php
                            $prQuery = "SELECT DISTINCT  `sgst` FROM `fin_gst_inout_bulkupl` ORDER BY sgst ASC";
                            $result = mysqli_query($con, $prQuery);
                            while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->sgst . '">' . $fetch->sgst . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="cess" id="cess" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--Cess(₹)--</option>
                            <?php
                            $prQuery = "SELECT DISTINCT  `cess` FROM `fin_gst_inout_bulkupl` ORDER BY cess ASC";
                            $result = mysqli_query($con, $prQuery);
                            while ($fetch = mysqli_fetch_object($result)) {
                                echo '<option value="' . $fetch->cess . '">' . $fetch->cess . '</option>';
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
                      <div class="col-lg-2 col-md-8 col-sm-3 col-xs-6">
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
                            <th id="gstin" class="text-center sorting"><?= breakWords('GSTIN Of Supplier', 2); ?></th>
                            <th id="tran_name" class="text-center sorting"><?= breakWords('Trade/Legal Name', 1); ?></th>
                            <th id="inv_num" class="text-center sorting"><?= breakWords('Invoice Number', 1); ?></th>
                            <th id="inv_type" class="text-center sorting"><?= breakWords('Invoice Type', 1); ?></th>
                            <th id="inv_date" class="text-center sorting"><?= breakWords('Invoice Date', 2); ?></th>
                            <th id="inv_val" class="text-center sorting"><?= breakWords('Invoice Value(₹)', 1); ?></th>  
                            <th id="pos" class="text-center sorting"><?= breakWords('Place Of Supply', 2); ?></th>
                            <th id="tax_value" class="text-center sorting"><?= breakWords('Taxable Value (₹)', 1); ?></th>
                            <th id="intg_value" class="text-center sorting"><?= breakWords('Integrated Tax(₹)', 1); ?></th>
                            <th id="centax" class="text-center sorting"><?= breakWords('Central Tax(₹)', 1); ?></th>
                            <th id="statetax" class="text-center sorting"><?= breakWords('State/UT Tax(₹)', 1); ?></th>                           
                            <th id="ces" class="text-center sorting"><?= breakWords('Cess(₹)', 1); ?></th>
                            <th id="fill_date" class="text-center sorting"><?= breakWords('GSTR-1/1A/IFF/GSTR-5 Filing Date', 1); ?></th>                                          
                            <th id="c_by" class="text-center sorting">Created By</th>
                            <th id="created_on" class="text-center sorting">Created On</th>
                            <th id="status" class="text-center sorting">Status</th>
                            <th id="stage" class="text-center sorting">Stage</th>
                            <?php if ($current_tab == 'pendingmanual') { ?>                
                            <th id="act" class="text-center sorting">Operations</th>
                            <?php } ?>
                           
                          </tr>
                        </thead>
                        <tbody id="all_data">
                          <?php
                          if (isset($tabs[$current_tab]) && !empty($tabs[$current_tab]['condition'])){
                              $allquery = [$current_tab => "SELECT fg.gst_appr_status,fg.gst_stage_no,fg.gst_approve_by,x.* ,x.id as gstexcel_id , me.created_by as mcreated_by,emp.fullname FROM fin_gst_inout_bulkupl x LEFT JOIN mstr_emp emp ON emp.id = x.created_by LEFT JOIN fin_gst_inout fg ON x.gst_inout_id = fg.id LEFT JOIN fin_invoice_gst_report ir ON ir.party_gst = x.gstin_of_supplier AND ir.invoice_number = x.invoice_number AND ir.invoice_date = x.invoice_date  AND ir.invoice_value = x.invoice_value AND ir.igst = x.igst AND ir.cgst = x.cgst AND ir.sgst = x.sgst  AND ir.cess  = x.cess  LEFT JOIN fin_manual_erpgst me ON me.id = (SELECT MAX(id) FROM fin_manual_erpgst WHERE bulk_excel_gstid = x.id) WHERE fg.gst_appr_status = '1' {$tabs[$current_tab]['query_cond']}"];}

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
    
    var tab = '<?= ($lo_type == '') ? 'all' : $lo_type; ?>';
    var page_current = 'manual_match_report_list_' + tab;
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
    
    $('#listing_tab td, #listing_tab th').show();
    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    var tab = "<?= $lo_type; ?>";
    var page_current = 'manual_match_report_list_' + tab;
    sessionStorage.setItem(page_current, current);

    var query         = "<?php echo $res; ?>";
    var pg_type       = $('#lo_type').val();
    var fromDate      = $("#from_date").val() || '';
    var toDate        = $("#to_date").val() || '';  
    var gstin_Sup     = $('#gstin_Sup').val();
    var trade_name    = $('#trade_name').val();
    var invoice_val   = $('#invoice_val').val();
    var place_of_supply = $('#place_of_supply').val();
    var taxable_value = $('#taxable_value').val();
    var intg_tax      = $('#intg_tax').val();
    var cen_tax       = $('#cen_tax').val();
    var state_tax     = $('#state_tax').val();
    var cess          = $('#cess').val();
    var utr_num       = $('#utr_num').val();
    var tran_date     = $('#tran_date').val();
    let invoice_type  = $('#invoice_type').val(); 
    var created_by    = $('#created_by').val();
    var status        = $('#status').val();
    var invoice_num   = $('#invoice_num').val();
    // var manual_unique_id = $('#manual_unique_id').val();
    var search_input_all     = $('#search_input_all').val().trim();
     //alert("Selected payee_id: " + payee_id);

    // ---------------- Filters ----------------
    if (fromDate != '' && toDate != '') query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
    if (gstin_Sup != '') query += " AND x.gstin_of_supplier = '" + gstin_Sup + "' ";
    if (trade_name != '') query += " AND x.trade_legal_name = '" + trade_name + "' ";
    if (invoice_val != '') query += " AND x.invoice_value = '" + invoice_val + "' ";
    if (taxable_value != '') query += " AND x.taxable_value = '" + taxable_value + "' ";
    if (intg_tax != '') query += " AND x.igst = '" + intg_tax + "' ";
    if (cen_tax != '') query += " AND x.cgst = '" + cen_tax + "' ";
    if (state_tax != '') query += " AND x.sgst = '" + state_tax + "' ";
    if (cess != '') query += " AND x.cess = '" + cess + "' ";  
    if (created_by != '') query += " AND x.created_by  = '" + created_by + "' ";
    if (status != '') query += " AND x.manual_appr_status = '" + status + "' ";
    if (invoice_type != '') query += " AND x.invoice_type = '" + invoice_type + "' ";
    if (invoice_num != '') query += " AND x.invoice_number = '" + invoice_num + "'";
    if (place_of_supply != '') query += " AND x.place_of_supply = '" + place_of_supply + "'"; 
    // if (manual_unique_id != '') query += "AND x.manual_unique_id = '" + manual_unique_id + "' "; 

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
              ? "(x.created_on = '" + search_input_all1 + "' OR x.invoice_date  = '" + search_input_all1 + "' OR x.filing_date = '" + search_input_all1 + "')"
              : "(DATE(x.created_on) = '" + search_input_all1 + "' OR DATE(x.invoice_date) = '" + search_input_all1 + "' OR DATE(x.filing_date) = '" + search_input_all1 + "')"
          );
          is_date = true;
          break;
        }
      }


      if (!is_date) {
        query += " AND (" +
          "LOWER(x.gstin_of_supplier) LIKE LOWER('%" + search_input_all + "%') OR " +
          "LOWER(x.trade_legal_name) LIKE LOWER('%" + search_input_all + "%') OR " +
          "LOWER(x.invoice_number) LIKE LOWER('%" + search_input_all + "%') OR " +
          "LOWER(x.invoice_type) LIKE LOWER('%" + search_input_all + "%') OR " +
          "LOWER(x.invoice_value) LIKE LOWER('%" + search_input_all + "%') OR " +
          "LOWER(x.place_of_supply) LIKE LOWER('%" + search_input_all + "%') OR " +
          "LOWER(x.taxable_value) LIKE LOWER('%" + search_input_all + "%') OR " +
          "LOWER(x.igst) LIKE LOWER('%" + search_input_all + "%') OR " +
          "LOWER(x.cgst) LIKE LOWER('%" + search_input_all + "%') OR " +
          "LOWER(x.sgst) LIKE LOWER('%" + search_input_all + "%') OR " +
          "LOWER(x.cess) LIKE LOWER('%" + search_input_all + "%') OR " +
          "LOWER(emp.fullname) LIKE LOWER('%" + search_input_all + "%')" +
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
      sortby = " ORDER BY x.`id` DESC";
    }
    if (field === 'gstin') {
      query += " ORDER BY x.gstin_of_supplier";
    }
    if (field === 'tran_name') {
      query += " ORDER BY x.trade_legal_name";
    }
    if (field === 'pos') {
      query += " ORDER BY x.place_of_supply";
    }
    if (field === 'tax_value') {
      query += " ORDER BY x.taxable_value";
    }
    if (field === 'intg_value') {
      query += " ORDER BY x.igst";
    }
    if (field === 'centax') {
      query += " ORDER BY x.cgst";
    }
    if (field === 'statetax') {
      query += " ORDER BY x.sgst";
    }
    if (field === 'ces') {
      query += " ORDER BY x.cess";
    } 
    if (field === 'c_by') {
      query += " ORDER BY emp.fullname";
    }
    //console.log("Final Query: " + query);

    if (field === 'created_on') {
      query += " ORDER BY x.created_on";
    }
    if (field === 'idd') {
      query += " ORDER BY de.id";
    }
    if (field === 'inv_num') {
      query += " ORDER BY x.invoice_number ";
    }
    if (field === 'inv_type') {
      query += " ORDER BY x.invoice_type ";
    }
    if (field === 'inv_date') {
      query += " ORDER BY x.invoice_date ";
    }
    if (field === 'inv_val') {
      query += " ORDER BY x.invoice_value";
    }
    if (field === 'fill_date') {
      query += " ORDER BY x.filing_date";
    }
  
    //alert("Final Query: " + query);
    
    if (field == 'id' || field == 'act' || field == 'status' || field == 'stage' || field == 'upload_file') {
      query += " ORDER BY x.`id`";
    }
    var url = (pg_type == 'all_pending' || pg_type == 'all_recheck' || pg_type == 'all_hold') ? "pending_pagination.php": "all_pagination.php";    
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
        //console.log("navPage called:", current);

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

  // Optionally, map lo_type to a tab or endpoint if needed
  var fnf_tab = (lo_type === 'manual') ? 'manual' :
    (lo_type === 'auto') ? 'auto' :
    (lo_type === '') ? 'manual' :
    'other';

  // Set module_dtls based on the tab
  if (fnf_tab == 'manual') {
    module_dtls = "finance/gst_assignment/all_gst_assignment_list.php?lo_type=manual";
  } else if (fnf_tab == 'auto') {
    module_dtls = "finance/gst_assignment/all_gst_assignment_list.php?lo_type=auto";
  }


  var module          = "Finance";
  var sub_module      = "Gst Input & Output";
  var sub_sub_module  = "Gst Auto Manual Report";
  var sub_sub_module2 = " ";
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
    xhr.open('POST', "<?php echo SITE_URL; ?>/basic/finance/gst_assignment/" + endpoint, true);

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





