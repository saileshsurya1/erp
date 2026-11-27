<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include_once "../../erp_reports/all_activity/function.php";
// error_reporting(E_ALL);
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');


//FOR COUNTING.....
$sessionid = $_SESSION['ERP_SESS_ID'];

// Current page file name (used for tab links) - works for any file name
$current_page = basename($_SERVER['PHP_SELF']);

$approval_menu = ['pending', 'recheck', 'hold'];

// This page only has pending / recheck / hold tabs. Default = pending
$lo_type = isset($_GET['lo_type']) && in_array($_GET['lo_type'], $approval_menu) ? $_GET['lo_type'] : 'pending';

$sess_esc = mysqli_real_escape_string($con, $sessionid);

// ---- HISTORY based condition (recheck / hold: current approver) ----
// history table: rent_details_approval_history (parent_id, created_by, approve_status, stage_no, group_id)
$hist_recheck = " AND EXISTS (SELECT 1 FROM rent_details_approval_history h WHERE h.parent_id = x.id AND h.approve_status = '3' AND h.created_by = '$sess_esc') ";
$hist_hold    = " AND EXISTS (SELECT 1 FROM rent_details_approval_history h WHERE h.parent_id = x.id AND h.approve_status = '4' AND h.created_by = '$sess_esc') ";


// // This is for Approval menu counting 
if (in_array($lo_type, $approval_menu)) {

   $url = "rent/rent_details/mng_rent_apprvl.php?lo_type=pending";
   $menuid = getMenuById($con, $url);
   $table = 'rent_entry_details'; //- main table name
   $tblid = 'id'; //- main table id Column
   $field = 'ent_status'; //- main table approval status 
   $field2 = 'stage_no'; //- main table stage no 
   $crt_empid = "created_by"; //- main table created by 
   $historytable = "rent_details_approval_history"; //- history table 
   $dtlsrefidcol = "parent_id"; //- history table parent id
   $dtlsapprovercol = "created_by"; //- history table approval id
   $dtlsstatuscol = "approve_status"; //- history table aproval status
   $stageColNmHistory = "stage_no"; //- history table stage no
   $amntfield = 'rent_rate'; //- main table amount column
   $sub_prjvar = 'sp_id'; //- main table sub project column
   $orgnid_nm = 'org_id'; //- main table organisation column
   $group_id_nm = "group_id"; //- history table group id

   /* ---------------------------------------------------------------
      PENDING WITH THE LOGGED-IN USER
      gettotal_pendingcount() is called for ONE record at a time
      (typefield = id, typevalue = record id). It uses the same logic
      as the old badge count, so badge = list = Excel always match.
   ---------------------------------------------------------------- */
   $pend_ids = array();
   
   $pend_rs = mysqli_query($con, "SELECT x.id FROM rent_entry_details x WHERE x.is_renew = '0' AND x.ent_status IN ('0','2')");
   while ($pend_rs && $pend_row = mysqli_fetch_object($pend_rs)) {
      $one = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, 'id', $pend_row->id, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);
      if (is_array($one) && $one[0] > 0) {
         $pend_ids[] = (int) $pend_row->id;
      }
   }
   $pcount = count($pend_ids);
   // no record pending with this login => show nothing in the pending tab
   $pend_cond = $pcount > 0 ? " AND x.id IN (" . implode(',', $pend_ids) . ") " : " AND 1 = 0 ";

   // ---- recheck / hold: history table ru ----
   $recheck = mysqli_query($con, "SELECT x.id FROM rent_entry_details x WHERE x.is_renew = '0' AND x.ent_status = '3' $hist_recheck ORDER BY x.`id` DESC");
   $hold = mysqli_query($con, "SELECT x.id FROM rent_entry_details x WHERE x.is_renew = '0' AND x.ent_status = '4' $hist_hold ORDER BY x.`id` DESC");

   $total_pending = $pcount;
   $total_recheck = $recheck ? mysqli_num_rows($recheck) : 0;
   $total_hold = $hold ? mysqli_num_rows($hold) : 0;
}

$edt = date('Y-m-d');
$cy = date('Y');

// ---- FILTER: Print button dekhaibaku count ----
$credres = mysqli_query($con, "SELECT id FROM rent_entry_details WHERE is_renew = '0'");
$credcnt = $credres ? mysqli_num_rows($credres) : 0;

// ---- FILTER dropdown data ----
$orgres = mysqli_query($con, "SELECT id, organisation FROM prj_organisation ORDER BY organisation ASC");
$prjres = mysqli_query($con, "SELECT id, pname FROM prj_project ORDER BY pname ASC");
$ownres = mysqli_query($con, "SELECT DISTINCT y.id, y.companynm FROM rent_entry_details f INNER JOIN prj_creditor y ON f.owner_id = y.id WHERE f.is_renew = '0' ORDER BY y.companynm ASC");

?>
<?php
$tabs = [
   'pending' => [
      'label' => 'PENDING',
      'badge_count' => $total_pending,
      'header' => '<b>PENDING Rent Details</b>',
      'condition' => in_array($lo_type, $approval_menu),
      'view_type' => 'show',
      // only the records pending with the logged-in user
      'query_cond' => " AND x.ent_status IN ('0','2') " . $pend_cond,
      'query_fetch' => " ",
      'query_append' => " ",
   ],
   'recheck' => [
      'label' => 'RECHECK',
      'badge_count' => $total_recheck,
      'header' => '<b>RECHECK Rent Details</b>',
      'condition' => in_array($lo_type, $approval_menu),
      'view_type' => 'show',
      'query_cond' => " AND x.ent_status = '3' " . $hist_recheck,
      'query_fetch' => " ",
      'query_append' => " ",
   ],
   'hold' => [
      'label' => 'HOLD',
      'badge_count' => $total_hold,
      'header' => '<b>HOLD Rent Details</b>',
      'condition' => in_array($lo_type, $approval_menu),
      'view_type' => 'show',
      'query_cond' => " AND x.ent_status = '4' " . $hist_hold,
      'query_fetch' => " ",
      'query_append' => " ",
   ],
];
// Get the current tab from the URL
$current_tab = $lo_type;
function breakWords($text, $limit = 2)
{
   $words = explode(' ', $text);
   return implode('<br>', array_map(function ($chunk) {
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
               <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                  <ul class="nav nav-tabs" id="tab">
                     <?php foreach ($tabs as $key => $tab): ?>
                        <?php if ($tab['condition']): ?>
                           <li class="<?php echo ($current_tab === $key) ? 'active' : ''; ?>">
                              <?php $view_param = (isset($_GET['view']) && $_GET['view'] === 'report') ? '&view=report' : ''; ?>
                              <a href="<?php echo htmlspecialchars($current_page); ?>?lo_type=<?php echo $key . $view_param; ?>" aria-expanded="true">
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
                     <input type="hidden" name="lo_type" id="lo_type" value="<?php echo htmlspecialchars($lo_type); ?>">
                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"
                        onclick="downloadFile('rent_entry_details_pdf.php', 'rent_entry_details_pdf.pdf', {}, 'Download PDF');"><i
                           class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"
                        onclick="downloadFile('rent_entry_details_excel.php', 'rent_entry_details_Excel.csv', {}, 'Download Excel');"><i
                           class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                        title="Download Excel with all field"
                        onclick="downloadFile('rent_entry_details_all_excel.php', 'rent_entry_details_all_Excel.csv', {}, 'Download All Excel');"><i
                           class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                  </div>
               </div>
            </div>
            <!--...... table.... -->
            <div class="panel-body p-0">
               <div class="tab-content">

                  <!-- ================= FILTERS ================= -->
                  <div class="panel-heading">
                     <div class="row">
                        <form class="" name="search" method="get" action="" onsubmit="return false;">
                           <div class="form-row">
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group mb-1">
                                    <input type="date" name="fromdt" id="fromdt" class="form-control" value=""
                                       placeholder="From Date" onchange="load_data('',0)">
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group mb-1">
                                    <input type="date" name="todt" id="todt" class="form-control" value=""
                                       placeholder="To Date" onchange="load_data('',0)">
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group mb-1">
                                    <select id="srch_org_id" class="form-control select2" onchange="load_data('',0)">
                                       <option value="">--ORGANISATION--</option>
                                       <?php while ($orgres && $orgrec = $orgres->fetch_assoc()) { ?>
                                          <option value="<?= $orgrec['id'] ?>"><?= htmlspecialchars($orgrec['organisation']) ?></option>
                                       <?php } ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group mb-1">
                                    <select id="srch_project" class="form-control select2" onchange="load_data('',0)">
                                       <option value="">--PROJECT--</option>
                                       <?php while ($prjres && $prjrec = $prjres->fetch_assoc()) { ?>
                                          <option value="<?= $prjrec['id'] ?>"><?= htmlspecialchars($prjrec['pname']) ?></option>
                                       <?php } ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group mb-1">
                                    <select id="srch_owner" class="form-control select2" onchange="load_data('',0)">
                                       <option value="">--OWNER--</option>
                                       <?php while ($ownres && $ownrec = $ownres->fetch_assoc()) { ?>
                                          <option value="<?= $ownrec['id'] ?>"><?= htmlspecialchars($ownrec['companynm']) ?></option>
                                       <?php } ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group mb-1">
                                    <select id="srch_status" class="form-control select2" onchange="load_data('',0)">
                                       <option value="">--STATUS--</option>
                                       <option value="1">Approved</option>
                                       <option value="2">Pending</option>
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
                                    <select class="form-control select2" name="state" id="maxRows" onChange="load_data('',0)">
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
                                    <?php if ($credcnt > 0) { ?>
                                       <button type="button" onclick="printlist()" class="btn btn-warning pull-left"
                                          style="margin-left:5px;"><i class="fa fa-print"></i></button>
                                    <?php } ?>
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                  </div>
                  <!-- ================= FILTERS END ================= -->

                  <div class="panel-body p-0" id="resultDetails">
                     <div class="tab-content">
                        <div class="tab-pane fade active in" id="tab-info-1">
                           <div class="table-responsive">
                              <table class="table table-bordered w-100" id="listing_tab">
                                 <thead class="bg-dark">
                                    <tr>
                                       <th id="id" class="text-center sorting">SL.NO</th>
                                       <th id="idd" class="text-center sorting">Rent Code</th>
                                       <th id="pr_num" class="text-center sorting">Rent Rate</th>
                                       <th id="owner" class="text-center sorting">Owner</th>
                                       <th id="org" class="text-center sorting">Organisation</th>
                                       <th id="Project" class="text-center sorting">Project</th>
                                       <th id="sub_p" class="text-center sorting">Sub Project</th>
                                       <th id="rent_start_date" class="text-center sorting">Rent Start Date</th>
                                       <th id="rent_end_date" class="text-center sorting">Rent End Date</th>
                                       <th id="c_by" class="text-center sorting">Created By</th>
                                       <th id="created_on" class="text-center sorting">Created On</th>
                                       <th id="status_col" class="text-center sorting">Status</th>
                                       <th id="stage" class="text-center sorting">Approval Status Details</th>
                                       <th id="act" class="text-center sorting">Operations</th>
                                    </tr>
                                 </thead>
                                 <tbody id="all_data">
                                    <?php
                                    $allquery = [$current_tab => "SELECT x.*, y.`companynm`, z.`organisation`, a.`pname`, b.`spname`, c.`fullname` FROM `rent_entry_details` x LEFT JOIN `prj_creditor` y ON x.`owner_id` = y.`id` LEFT JOIN `prj_organisation` z ON x.`org_id` = z.`id` LEFT JOIN `prj_project` a ON x.`prj_id` = a.`id` LEFT JOIN `prj_subproject` b ON x.`sp_id` = b.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`is_renew` = '0' {$tabs[$current_tab]['query_cond']}"];

                                    $res = $allquery[$current_tab];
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
<?php require_once('../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>



<script>
   $(function () {
      $('#fromdt').on('change', function () {
         var from = $(this).val();
         $('#todt').attr('min', from);
      });

      $('#todt').on('change', function () {
         var to = $(this).val();
         $('#fromdt').attr('max', to);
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

      var tab = '<?= $lo_type; ?>';
      var page_current = 'rent_entry_details_' + tab;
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

   function printlist() {
      window.print();
   }

   function load_data(current, start) {

      // ---- PAGINATION FIX: default page / start ----
      current = (current && parseInt(current) > 0) ? parseInt(current) : 1;
      start = start || 0;
      $('#listing_tab td, #listing_tab th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);

      var tab = "<?= $lo_type; ?>";
      var page_current = 'rent_entry_details_' + tab;
      sessionStorage.setItem(page_current, current);
      var query = <?php echo json_encode($res); ?>;
      var pg_type = $('#lo_type').val();

      // ---- FILTER values ----
      var s_fromdt = $('#fromdt').val() || '';
      var s_todt = $('#todt').val() || '';
      var s_org = $('#srch_org_id').val() || '';
      var s_project = $('#srch_project').val() || '';
      var s_owner = $('#srch_owner').val() || '';
      var s_status = $('#srch_status').val() || '';

      // ---------------- Filters (khali thile sabu data asiba) ----------------
      if (s_fromdt != '') query += " AND DATE(x.created_on) >= '" + s_fromdt + "' ";
      if (s_todt != '') query += " AND DATE(x.created_on) <= '" + s_todt + "' ";
      if (s_org != '') query += " AND x.org_id = '" + s_org + "' ";
      if (s_project != '') query += " AND x.prj_id = '" + s_project + "' ";
      if (s_owner != '') query += " AND x.owner_id = '" + s_owner + "' ";
      if (s_status != '') {
         if (s_status == 2) {
            query += " AND x.ent_status IN ('0','2') ";
         } else {
            query += " AND x.ent_status = '" + s_status + "' ";
         }
      }

      // ---------------- Master Search (search box) ----------------
      var search_input_all = ($('#search_input_all').val() || '').trim().replace(/\\/g, '').replace(/'/g, "\\'");
      if (search_input_all !== '') {
         query += " AND (" +
            "LOWER(x.rent_code) LIKE LOWER('%" + search_input_all + "%') " +
            "OR LOWER(x.req_no) LIKE LOWER('%" + search_input_all + "%') " +
            "OR LOWER(y.companynm) LIKE LOWER('%" + search_input_all + "%') " +
            "OR LOWER(z.organisation) LIKE LOWER('%" + search_input_all + "%') " +
            "OR LOWER(a.pname) LIKE LOWER('%" + search_input_all + "%') " +
            "OR LOWER(b.spname) LIKE LOWER('%" + search_input_all + "%') " +
            "OR LOWER(c.fullname) LIKE LOWER('%" + search_input_all + "%') " +
            "OR LOWER(x.rent_rate) LIKE LOWER('%" + search_input_all + "%')" +
            ")";
      }

      var limit = $('#maxRows').val() || 10;   // ---- PAGINATION FIX: default limit ----

      var pgNo = current;
      var tab_ID = $("#lo_type").val();

      // ---------------- Sorting ----------------
      var ascsortfield = $(".asc").attr('id');
      var descsortfield = $(".desc").attr('id');
      var sortMap = {
         id: 'x.`id`',
         idd: 'x.rent_code',
         pr_num: 'x.rent_rate',
         owner: 'y.companynm',
         org: 'z.organisation',
         Project: 'a.pname',
         sub_p: 'b.spname',
         rent_start_date: 'x.rent_start_dt',
         rent_end_date: 'x.rent_end_dt',
         c_by: 'c.fullname',
         created_on: 'x.created_on',
         status_col: 'x.ent_status',
         stage: 'x.`id`',
         act: 'x.`id`'
      };
      if (ascsortfield && sortMap[ascsortfield]) {
         query += " ORDER BY " + sortMap[ascsortfield] + " ASC";
      } else if (descsortfield && sortMap[descsortfield]) {
         query += " ORDER BY " + sortMap[descsortfield] + " DESC";
      } else {
         query += " ORDER BY x.`id` DESC";
      }

      var url = (pg_type == 'pending' || pg_type == 'recheck' || pg_type == 'hold') ? "pending_pagination.php" : "all_pagination.php";
      global = query;

      let reloadCount = localStorage.getItem("reloadCount") || 0;
      $.ajax({
         url: url,
         method: "POST",
         data: {query: query, page: pgNo, limit: limit, pageName: 'all_rent', tab_ID: tab_ID, start: start, pg_type: pg_type, view: 'report'},
         beforeSend: function () {
            $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
         },
         success: function (data) {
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
                  // ---- PAGINATION FIX: same page ku reload kara (page 1 ku reset hena) ----
                  load_data(current, start);
                  // Remove AFTER using
                  localStorage.removeItem("start");
                  localStorage.removeItem("current");
               }, 1000);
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

   var lo_type = <?php echo json_encode($lo_type); ?>;

   // Current page url (works for any file name)
   var module_dtls = <?php echo json_encode('rent/rent_details/' . $current_page . '?lo_type='); ?> + encodeURIComponent(lo_type);

   var module = "Rent";
   var sub_module = "Rent Details";
   var sub_sub_module = "";
   var sub_sub_module2 = "";
   var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
   var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";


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
      xhr.open('POST', "<?php echo SITE_URL; ?>/basic/rent/rent_details/" + endpoint, true);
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
   function openbankmodal() {
      $('#bankformModal').modal({
         backdrop: 'static',
         keyboard: false
      });
   }
</script>