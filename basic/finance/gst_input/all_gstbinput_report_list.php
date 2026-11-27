<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include_once "../../erp_reports/all_activity/function.php";



//FOR COUNTING.....
$sessionid = $_SESSION['ERP_SESS_ID'];
$lo_type   = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all';
$all_menu  = ['all', 'all_match', 'all_unmatch','assignment_match'];



if (in_array($lo_type, $all_menu)) {
  $all                  = mysqli_query($con, "SELECT * FROM fin_gst_inout_bulkupl x LEFT JOIN fin_gst_inout fg ON fg.id = x.gst_inout_id  WHERE fg.gst_appr_status = '1' ORDER BY x.`id` DESC");
  $all_match            = mysqli_query($con, "SELECT x.id FROM fin_gst_inout_bulkupl x LEFT JOIN fin_invoice_gst_report gr ON x.gstin_of_supplier = gr.party_gst AND x.invoice_number = gr.invoice_number AND x.invoice_date = gr.invoice_date AND x.invoice_value = gr.invoice_value AND x.igst = gr.igst AND x.cgst = gr.cgst AND x.sgst = gr.sgst AND x.cess = gr.cess WHERE gr.id IS NOT NULL");
  $all_assignment_match = mysqli_query($con, "SELECT x.id FROM fin_manual_erpgst x WHERE x.manual_gst_appr_status = '1' ORDER BY x.`id` DESC");
  $all_unmatch = mysqli_query($con, "SELECT x.id FROM fin_gst_inout_bulkupl x
    LEFT JOIN fin_gst_inout fg ON fg.id = x.gst_inout_id
    LEFT JOIN fin_invoice_gst_report gr ON x.gstin_of_supplier = gr.party_gst AND x.invoice_number = gr.invoice_number
        AND x.invoice_date = gr.invoice_date AND x.invoice_value = gr.invoice_value AND x.igst = gr.igst  AND x.cgst = gr.cgst
        AND x.sgst = gr.sgst AND x.cess = gr.cess
    LEFT JOIN fin_manual_erpgst me ON me.id = (SELECT MAX(id) FROM fin_manual_erpgst WHERE bulk_excel_gstid = x.id)
    WHERE fg.gst_appr_status = '1'
    AND gr.id IS NULL AND (me.manual_gst_appr_status IS NULL OR me.manual_gst_appr_status != '1')");
  $all_total            = mysqli_num_rows($all);
  $all_match_total      = mysqli_num_rows($all_match);
  $all_unmatch_total    = mysqli_num_rows($all_unmatch);
  $all_assignment_match_total = mysqli_num_rows($all_assignment_match);
 
}

?>
<?php

$tabs = [
  'all' => [
    'label' => 'ALL',
    'badge_count' => $all_total,
    'header' => '<b>All GSTR2B Gst Input Details List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "",
    'query_fetch' => "",
    'query_append' => "",
  ],
  'all_match' => [
    'label' => 'MATCHED',
    'badge_count' => $all_match_total,
    'header' => '<b>Matched GSTR2B Gst Input Details List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => " AND gr.id IS NOT NULL",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'all_unmatch' => [
    'label' => 'UNMATCHED',
    'badge_count' => $all_unmatch_total,
    'header' => '<b>Unmatched GSTR2B Gst Input Details List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND gr.id IS NULL 
                      AND (me.manual_gst_appr_status IS NULL 
                      OR me.manual_gst_appr_status != '1')",
    'query_fetch' => " ",
    'query_append' => " ",
  ],
  'assignment_match' => [
    'label' => 'ASSIGNMENT MATCH',
    'badge_count' => $all_assignment_match_total,
    'header' => '<b>Assignment Match GSTR2B Gst Input Details List</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => "AND me.manual_gst_appr_status='1'",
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
                      <a href="all_gstbinput_report_list.php?lo_type=<?php echo $key . $view_param; ?>" aria-expanded="true">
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
                  onclick="downloadFile('gstb_pdf.php', 'GSTR2B_GstInput_Details_pdf.pdf', {}, 'Download PDF');"><i
                    class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"
                  onclick="downloadFile('gstb_excel.php', 'GSTR2B_GstInput_Details_Excel.csv', {}, 'Download Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                  title="Download Excel with all field"
                  onclick="downloadFile('gstb_allexcel.php', 'GSTR2B_GstInput_Details_All_Excel.csv', {}, 'Download All Excel');"><i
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
                              <select name="gstin_of_supplier" id="gstin_of_supplier" class="form-control select2" onchange="load_data('',0)">
                                  <option value="">--GSTIN Of Supplier--</option>
                                  <?php
                                  $reqQuery = "SELECT DISTINCT gstin_of_supplier FROM fin_gst_inout_bulkupl 
                                      WHERE gstin_of_supplier IS NOT NULL AND gstin_of_supplier != '' ORDER BY gstin_of_supplier ASC";
                                  $result = mysqli_query($con, $reqQuery);
                                  while ($row = mysqli_fetch_object($result)) {
                                      echo '<option value="' . htmlspecialchars($row->gstin_of_supplier) . '">'
                                          . htmlspecialchars($row->gstin_of_supplier) .
                                          '</option>';
                                  }
                                  ?>
                              </select>
                          </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="trade_legal_name" id="trade_legal_name" class="form-control select2" onchange="load_data('',0)">
                            <option value="">-- Trade/Legal Name --</option>
                            <?php
                            $tradeQuery = "SELECT DISTINCT trade_legal_name FROM fin_gst_inout_bulkupl
                                WHERE trade_legal_name IS NOT NULL AND trade_legal_name != '' ORDER BY trade_legal_name ASC";
                            $tradeResult = mysqli_query($con, $tradeQuery);
                            while ($trade = mysqli_fetch_object($tradeResult)) {
                                echo '<option value="' . htmlspecialchars($trade->trade_legal_name) . '">'
                                    . htmlspecialchars($trade->trade_legal_name) .
                                    '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>   
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select name="invoice_number" id="invoice_number" class="form-control select2" onchange="load_data('',0)">
                              <option value="">-- Invoice Number --</option>
                              <?php
                              $invoiceQuery = "SELECT DISTINCT invoice_number FROM fin_gst_inout_bulkupl WHERE invoice_number IS NOT NULL AND invoice_number != '' ORDER BY invoice_number ASC";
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
                          <select name="invoice_type" id="invoice_type" class="form-control select2" onchange="load_data('',0)">
                            <option value="">-- Invoice Type --</option>
                            <?php
                            $invoiceTypeQuery = "SELECT DISTINCT invoice_type FROM fin_gst_inout_bulkupl WHERE invoice_type IS NOT NULL AND invoice_type != '' ORDER BY invoice_type ASC";
                            $invoiceTypeResult = mysqli_query($con, $invoiceTypeQuery);
                            while ($invoiceType = mysqli_fetch_object($invoiceTypeResult)) {
                                echo '<option value="' . htmlspecialchars($invoiceType->invoice_type) . '">'
                                    . htmlspecialchars($invoiceType->invoice_type) .
                                    '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group mb-1">
                              <select name="invoice_value" id="invoice_value" class="form-control select2" onchange="load_data('',0)">
                                  <option value="">--Invoice Value(₹)--</option>
                                  <?php
                                  $invoiceQuery = "SELECT DISTINCT invoice_value FROM fin_gst_inout_bulkupl  WHERE invoice_value IS NOT NULL AND invoice_value != '' ORDER BY invoice_value ASC";
                                  $invoiceResult = mysqli_query($con, $invoiceQuery);
                                  while ($invoice = mysqli_fetch_object($invoiceResult)) {
                                      echo '<option value="' . htmlspecialchars($invoice->invoice_value) . '">'
                                          . htmlspecialchars($invoice->invoice_value) .
                                          '</option>';
                                  }
                                  ?>
                              </select>
                          </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="place_of_supply" id="place_of_supply" class="form-control select2" onchange="load_data('',0)">
                            <option value="">-- Place Of Supply --</option>
                            <?php
                            $placeQuery = "SELECT DISTINCT place_of_supply FROM fin_gst_inout_bulkupl WHERE place_of_supply IS NOT NULL AND place_of_supply != ''ORDER BY place_of_supply ASC";
                            $placeResult = mysqli_query($con, $placeQuery);
                            while ($place = mysqli_fetch_object($placeResult)) {
                                echo '<option value="' . htmlspecialchars($place->place_of_supply) . '">'
                                    . htmlspecialchars($place->place_of_supply) .
                                    '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="reverse_charge" id="reverse_charge" class="form-control select2" onchange="load_data('',0)">
                            <option value="">-- Supply Attract Reverse Charge --</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="taxable_value" id="taxable_value" class="form-control select2" onchange="load_data('',0)">
                            <option value="">-- Taxable Value --</option>
                            <?php
                            $taxableQuery = "SELECT DISTINCT taxable_value FROM fin_gst_inout_bulkupl WHERE taxable_value IS NOT NULL AND taxable_value != '' ORDER BY taxable_value ASC";
                            $taxableResult = mysqli_query($con, $taxableQuery);
                            while ($taxable = mysqli_fetch_object($taxableResult)) {
                                echo '<option value="' . htmlspecialchars($taxable->taxable_value) . '">'
                                    . htmlspecialchars($taxable->taxable_value) .
                                    '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="igst" id="igst" class="form-control select2" onchange="load_data('',0)">
                            <option value="">-- Integrated Tax (₹) --</option>
                            <?php
                            $igstQuery = "SELECT DISTINCT igst FROM fin_gst_inout_bulkupl WHERE igst IS NOT NULL AND igst != '' ORDER BY igst ASC";
                            $igstResult = mysqli_query($con, $igstQuery);
                            while ($igst = mysqli_fetch_object($igstResult)) {
                                echo '<option value="' . htmlspecialchars($igst->igst) . '">'
                                    . htmlspecialchars($igst->igst) .
                                    '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group mb-1">
                              <select name="cgst" id="cgst" class="form-control select2" onchange="load_data('',0)">
                                  <option value="">-- Central Tax (₹) --</option>
                                  <?php
                                  $cgstQuery = "SELECT DISTINCT cgst FROM fin_gst_inout_bulkupl WHERE cgst IS NOT NULL AND cgst != ''ORDER BY cgst ASC";
                                  $cgstResult = mysqli_query($con, $cgstQuery);
                                  while ($cgst = mysqli_fetch_object($cgstResult)) {
                                      echo '<option value="' . htmlspecialchars($cgst->cgst) . '">'
                                          . htmlspecialchars($cgst->cgst) .
                                          '</option>';
                                  }
                                  ?>
                              </select>
                          </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="sgst" id="sgst" class="form-control select2" onchange="load_data('',0)">
                            <option value="">-- State/UT Tax (₹) --</option>
                            <?php
                            $sgstQuery = "SELECT DISTINCT sgst FROM fin_gst_inout_bulkupl WHERE sgst IS NOT NULL AND sgst != ''ORDER BY sgst ASC";
                            $sgstResult = mysqli_query($con, $sgstQuery);
                            while ($sgst = mysqli_fetch_object($sgstResult)) {
                                echo '<option value="' . htmlspecialchars($sgst->sgst) . '">'
                                    . htmlspecialchars($sgst->sgst) .
                                    '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="cess" id="cess" class="form-control select2" onchange="load_data('',0)">
                            <option value="">-- Cess (₹) --</option>
                            <?php
                            $cessQuery = "SELECT DISTINCT cess FROM fin_gst_inout_bulkupl WHERE cess IS NOT NULL AND cess != ''ORDER BY cess ASC";
                            $cessResult = mysqli_query($con, $cessQuery);
                            while ($cess = mysqli_fetch_object($cessResult)) {
                                echo '<option value="' . htmlspecialchars($cess->cess) . '">'
                                    . htmlspecialchars($cess->cess) .
                                    '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="return_period" id="return_period" class="form-control select2" onchange="load_data('',0)">
                            <option value="">-- GSTR-1/1A/IFF/GSTR-5 Period --</option>
                            <?php
                            $periodQuery = "SELECT DISTINCT return_period FROM fin_gst_inout_bulkupl WHERE return_period IS NOT NULL AND return_period != ''ORDER BY return_period ASC";
                            $periodResult = mysqli_query($con, $periodQuery);
                            while ($period = mysqli_fetch_object($periodResult)) {
                                echo '<option value="' . htmlspecialchars($period->return_period) . '">'
                                    . htmlspecialchars($period->return_period) .
                                    '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="itc_availability" id="itc_availability" class="form-control select2" onchange="load_data('',0)">
                            <option value="">-- ITC Availability --</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="tax_rate" id="tax_rate" class="form-control select2" onchange="load_data('',0)">
                            <option value="">-- Applicable % Of Tax Rate --</option>
                            <?php
                            $taxRateQuery = "SELECT DISTINCT tax_rate FROM fin_gst_inout_bulkupl WHERE tax_rate IS NOT NULL AND tax_rate != ''ORDER BY tax_rate ASC";
                            $taxRateResult = mysqli_query($con, $taxRateQuery);
                            while ($taxRate = mysqli_fetch_object($taxRateResult)) {
                                echo '<option value="' . htmlspecialchars($taxRate->tax_rate) . '">'
                                    . htmlspecialchars($taxRate->tax_rate) .
                                    '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="source" id="source" class="form-control select2" onchange="load_data('',0)">
                            <option value="">-- Source --</option>
                            <?php
                            $sourceQuery = "SELECT DISTINCT source FROM fin_gst_inout_bulkupl WHERE source IS NOT NULL AND source != ''ORDER BY source ASC";
                            $sourceResult = mysqli_query($con, $sourceQuery);
                            while ($source = mysqli_fetch_object($sourceResult)) {
                                echo '<option value="' . htmlspecialchars($source->source) . '">'
                                    . htmlspecialchars($source->source) .
                                    '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="irn" id="irn" class="form-control select2" onchange="load_data('',0)">
                            <option value="">-- IRN --</option>
                            <?php
                            $irnQuery = "SELECT DISTINCT irn FROM fin_gst_inout_bulkupl WHERE irn IS NOT NULL AND irn != '' ORDER BY irn ASC";
                            $irnResult = mysqli_query($con, $irnQuery);
                            while ($irn = mysqli_fetch_object($irnResult)) {
                                echo '<option value="' . htmlspecialchars($irn->irn) . '">'
                                    . htmlspecialchars($irn->irn) .
                                    '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select name="match_status" id="match_status" class="form-control select2" onchange="load_data('',0)">
                                <option value="">-- Matching Status --</option>
                                <option value="Matched">Matched</option>
                                <option value="Unmatched">Unmatched</option>
                                <option value="Assignment Match">Assignment Match</option>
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
                      <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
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
                            <th id="gstinsuppliker" class="text-center sorting"><?= breakWords('GSTIN Of Supplier', 2); ?></th>
                            <th id="tradename" class="text-center sorting"><?= breakWords('Trade/Legal Name', 1); ?></th>                       
                            <th id="invnum" class="text-center sorting"><?= breakWords('Invoice Number', 1); ?></th>
                            <th id="invtype" class="text-center sorting"><?= breakWords('Invoice Type', 1); ?></th> 
                            <th id="invdate" class="text-center sorting"><?= breakWords('Invoice Date', 1); ?></th>
                            <th id="invalue" class="text-center sorting"><?= breakWords('Invoice Value(₹)', 1); ?></th> 
                            <th id="placesup" class="text-center sorting"><?= breakWords('Place Of Supply', 1); ?></th> 
                            <th id="revchar" class="text-center sorting"><?= breakWords('Supply Attract Reverse Charge', 2); ?></th>                            
                            <th id="taxval" class="text-center sorting"><?= breakWords('Taxable Value(₹)', 1); ?></th> 
                            <th id="ingtax" class="text-center sorting"><?= breakWords('Integrated Tax(₹)', 1); ?></th> 
                            <th id="centax" class="text-center sorting"><?= breakWords('Central Tax(₹)', 1); ?></th> 
                            <th id="statetax" class="text-center sorting"><?= breakWords('State/UT Tax(₹)', 1); ?></th>
                            <th id="ces" class="text-center sorting"><?= breakWords('Cess(₹)', 1); ?></th>
                            <th id="gstrperiod" class="text-center sorting"><?= breakWords('GSTR-1/1A/IFF/GSTR-5 Period', 1); ?></th>
                            <th id="gstrfilldate" class="text-center sorting"><?= breakWords('GSTR-1/1A/IFF/GSTR-5 FilingDate', 1); ?></th>
                            <th id="itcav" class="text-center sorting"><?= breakWords('ITC Availability', 1); ?></th>
                            <th id="reason" class="text-center sorting"><?= breakWords('Reason', 1); ?></th>
                            <th id="apptaxr" class="text-center sorting"><?= breakWords('Applicable % Of Tax Rate', 2); ?></th>
                            <th id="sourc" class="text-center sorting"><?= breakWords('Source', 1); ?></th>
                            <th id="irnn" class="text-center sorting"><?= breakWords('IRN', 1); ?></th>
                            <th id="irndate" class="text-center sorting"><?= breakWords('IRN Date', 1); ?></th>

                            <th id="match" class="text-center sorting">Matching</th>
                            <th id="req_by" class="text-center sorting">Created By</th>
                            <th id="req_on" class="text-center sorting">Created On</th>                 
                           
                          </tr>
                        </thead>
                        <tbody id="all_data">
                          <?php
                          if (isset($tabs[$current_tab]) && !empty($tabs[$current_tab]['condition'])){
                            $allquery = [$current_tab => "SELECT x.*,bg.*,gr.id AS gr_match_id,
                                CASE 
                                    WHEN gr.id IS NOT NULL THEN 'Matched'
                                    WHEN me.manual_gst_appr_status = '1' THEN 'Assignment Match'
                                    ELSE 'Unmatched'
                                END AS match_status,
                                o.organisation,p.pname,sp.spname,emp.fullname AS createdby_name,prs.sname
                            FROM fin_gst_inout x
                            LEFT JOIN prj_organisation o ON x.org_id = o.id
                            LEFT JOIN prj_project p ON x.project_id = p.id
                            LEFT JOIN prj_subproject sp ON x.subproject_id = sp.id
                            LEFT JOIN prj_state prs ON x.state_id = prs.id
                            LEFT JOIN mstr_emp emp ON emp.id = x.created_by
                            LEFT JOIN fin_gst_inout_bulkupl bg ON x.id = bg.gst_inout_id 
                            LEFT JOIN fin_manual_erpgst me ON me.id = (SELECT MAX(id) FROM fin_manual_erpgst WHERE bulk_excel_gstid = bg.id)
                            LEFT JOIN fin_invoice_gst_report gr ON bg.gstin_of_supplier = gr.party_gst AND bg.invoice_number = gr.invoice_number AND DATE(bg.invoice_date) = DATE(gr.invoice_date)
                                AND bg.invoice_value = gr.invoice_value
                                AND bg.igst = gr.igst AND bg.cgst = gr.cgst AND bg.sgst = gr.sgst
                                AND bg.cess = gr.cess  WHERE x.gst_appr_status = 1 {$tabs[$current_tab]['query_cond']}"];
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

    var query            = <?php echo json_encode($res); ?>;
    var pg_type          = $('#lo_type').val();
    var fromDate         = $("#from_date").val() || '';
    var toDate           = $("#to_date").val() || '';  
    var gstin_of_supplier= $('#gstin_of_supplier').val();
    var trade_legal_name = $('#trade_legal_name').val();
    var invoice_number   = $('#invoice_number').val();
    var invoice_type     = $('#invoice_type').val();
    var invoice_value    = $('#invoice_value').val();
    var place_of_supply  = $('#place_of_supply').val();
    var reverse_charge   = $('#reverse_charge').val();
    var taxable_value    = $('#taxable_value').val();
    var igst             = $('#igst').val();
    var cgst             = $('#cgst').val();
    var sgst             = $('#sgst').val();
    var cess             = $('#cess').val();
    var return_period    = $('#return_period').val();
    var itc_availability = $('#itc_availability').val();
    var tax_rate         = $('#tax_rate').val();
    var source           = $('#source').val();
    var irn              = $('#irn').val();
    var created_by       = $('#created_by').val();
    var match_status = $('#match_status').val();
    
    var search_input_all = $('#search_input_all').val().trim();
    search_input_all = search_input_all.replace(/'/g, "''");
     //alert("Selected payee_id: " + payee_id);                  

    // ---------------- Filters ----------------
    
    if (fromDate != '' && toDate != '') query += " AND DATE(x.created_date) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
    if (gstin_of_supplier != '') query += " AND bg.gstin_of_supplier = '" + gstin_of_supplier + "' ";  
    if (trade_legal_name != '') query += " AND bg.trade_legal_name = '" + trade_legal_name + "' ";
    if (invoice_number  != '') query += " AND bg.invoice_number  = '" + invoice_number  + "' ";  
    if (invoice_type  != '') query += " AND bg.invoice_type  = '" + invoice_type  + "' ";
    if (invoice_value  != '') query += " AND bg.invoice_value  = '" + invoice_value  + "' "; 
    if (place_of_supply  != '') query += " AND bg.place_of_supply  = '" + place_of_supply  + "' ";  
    if (reverse_charge != '') query += " AND LOWER(bg.reverse_charge) = LOWER('" + reverse_charge + "') ";
    if (taxable_value  != '') query += " AND bg.taxable_value  = '" + taxable_value  + "' ";  
    if (igst  != '') query += " AND bg.igst  = '" + igst  + "' ";
    if (cgst  != '') query += " AND bg.cgst  = '" + cgst  + "' ";  
    if (sgst  != '') query += " AND bg.sgst  = '" + sgst  + "' ";
    if (cess  != '') query += " AND bg.cess  = '" + cess  + "' ";  
    if (return_period != '') query += ' AND bg.return_period = "' + return_period + '" ';    if (itc_availability != '') query += " AND LOWER(bg.itc_availability) = LOWER('" + itc_availability + "') ";
    if (tax_rate  != '') query += " AND bg.tax_rate  = '" + tax_rate  + "' ";
    if (source  != '') query += " AND bg.source  = '" + source  + "' ";  
    if (irn  != '') query += " AND bg.irn  = '" + irn  + "' ";
    if (created_by != '') query += " AND x.created_by  = '" + created_by + "' ";
    if (match_status != '') {query += " AND (CASE " +
                "WHEN gr.id IS NOT NULL THEN 'Matched' " +
                "WHEN me.manual_gst_appr_status = '1' THEN 'Assignment Match' " +
                "ELSE 'Unmatched' " +
                "END) = '" + match_status + "' ";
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
              ? "(x.created_on = '" + search_input_all1 + "' OR bg.invoice_date = '" + search_input_all1 + "' OR bg.filing_date = '" + search_input_all1 + "' OR bg.irn_date = '" + search_input_all1 + "')"
              : "(DATE(x.created_on) = '" + search_input_all1 + "' OR bg.invoice_date = '" + search_input_all1 + "' OR bg.filing_date = '" + search_input_all1 + "' OR bg.irn_date = '" + search_input_all1 + "')"
              
          );
          is_date = true;
          break;
        }
      }
      //console.log("Final Query: " + query);


      if (!is_date) {
          query += " AND (" +
              "LOWER(bg.gstin_of_supplier) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.trade_legal_name) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.invoice_number) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.invoice_type) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.invoice_value) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.place_of_supply) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.reverse_charge) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.taxable_value) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.igst) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.cgst) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.sgst) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.cess) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.return_period) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.itc_availability) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.reason) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.tax_rate) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.source) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(bg.irn) LIKE LOWER('%" + search_input_all + "%') " +
              "OR LOWER(CASE " +
                  "WHEN gr.id IS NOT NULL THEN 'Matched' " +
                  "WHEN me.manual_gst_appr_status = '1' THEN 'Assignment Match' " +
                  "ELSE 'Unmatched' " +
              "END) LIKE LOWER('%" + search_input_all + "%') " +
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
    if (field === 'gstinsuppliker') {
      query += " ORDER BY bg.gstin_of_supplier";
    }
    if (field === 'tradename') {
      query += " ORDER BY bg.trade_legal_name";
    }
    if (field === 'invnum') {
      query += " ORDER BY bg.invoice_number";
    }
    if (field === 'invtype') {
      query += " ORDER BY bg.invoice_type";
    }
    if (field === 'invdate') {
      query += " ORDER BY bg.invoice_date";
    }
    if (field === 'invalue') {
      query += " ORDER BY bg.invoice_value";
    }
    if (field === 'placesup') {
      query += " ORDER BY bg.place_of_supply";
    }
    if (field === 'revchar') {
      query += " ORDER BY bg.reverse_charge";
    }
    if (field === 'taxval') {
      query += " ORDER BY bg.taxable_value";
    }
    if (field === 'ingtax') {
      query += " ORDER BY bg.igst";
    }
    if (field === 'centax') {
      query += " ORDER BY bg.cgst";
    }
    if (field === 'statetax') {
      query += " ORDER BY bg.sgst";
    }
    if (field === 'ces') {
      query += " ORDER BY bg.cess";
    }
    if (field === 'gstrperiod') {
      query += " ORDER BY bg.return_period";
    }
    if (field === 'gstrfilldate') {
      query += " ORDER BY bg.filing_date";
    }
    if (field === 'itcav') {
      query += " ORDER BY bg.itc_availability";
    }
    if (field === 'reason') {
      query += " ORDER BY bg.reason";
    }
    if (field === 'apptaxr') {
      query += " ORDER BY bg.tax_rate";
    }
    if (field === 'sourc') {
      query += " ORDER BY bg.source";
    }
    if (field === 'irnn') {
      query += " ORDER BY bg.irn";
    }
    if (field === 'irndate') {
      query += " ORDER BY bg.irn_date";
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
    var url = (pg_type == 'pending' || pg_type == 'recheck' || pg_type == 'hold') ? "pending_pagination.php": "all_gstb_pagination.php";    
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

  // Optionally, map lo_type to a tab or endpoint if needed
  var fnf_tab = (lo_type === 'all') ? 'all' :
    (lo_type === 'all_match') ? 'all_match' :
    (lo_type === 'all_unmatch') ? 'all_unmatch' :
    (lo_type === 'assignment_match') ? 'assignment_match' :
    (lo_type === '') ? 'all' :
    'other';

  // Set module_dtls based on the tab
  if (fnf_tab == 'all') {
    module_dtls = "finance/gst_input/all_gstbinput_report_list.php?lo_type=all";
  } else if (fnf_tab == 'all_match') {
    module_dtls = "finance/gst_input/all_gstbinput_report_list.php?lo_type=all_match";
  } else if (fnf_tab == 'all_unmatch') {
    module_dtls = "finance/gst_input/all_gstbinput_report_list.php?lo_type=all_unmatch";
  } else if (fnf_tab == 'assignment_match') {
    module_dtls = "finance/gst_input/all_gstbinput_report_list.php?lo_type=assignment_match";
  }

  var module          = "Finance";
  var sub_module      = "Gst Input And Output";
  var sub_sub_module  = "All GSTR2B Gst Input Details";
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


