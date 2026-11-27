<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include_once "../../erp_reports/all_activity/function.php";

// error_reporting(E_ALL);
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');

// FOR COUNTING
$sessionid = $_SESSION['ERP_SESS_ID'];

// Current page file name (used for tab links) - works for any file name
$current_page = basename($_SERVER['PHP_SELF']);

// URL re lo_type na thile default all
$lo_type = isset($_GET['lo_type']) && $_GET['lo_type'] != ''
  ? $_GET['lo_type']
  : 'all';

$all_menu = [
  'all',
  'all_approve',
  'all_pending',
  'all_recheck',
  'all_hold',
  'all_reject'
];

// Initialize count variables
$all_total = 0;
$all_pending_total = 0;
$all_recheck_total = 0;
$all_hold_total = 0;
$all_reject_total = 0;
$all_approve_total = 0;

// ALL tab count queries
if (in_array($lo_type, $all_menu)) {

  $all = mysqli_query(
    $con,
    "SELECT x.id
         FROM rent_entry_details x
         WHERE x.is_renew = '0'
         ORDER BY x.id DESC"
  );

  $all_approve = mysqli_query(
    $con,
    "SELECT x.id
         FROM rent_entry_details x
         WHERE x.is_renew = '0'
         AND x.ent_status = '1'
         ORDER BY x.id DESC"
  );

  $all_pending = mysqli_query(
    $con,
    "SELECT x.id
         FROM rent_entry_details x
         WHERE x.is_renew = '0'
         AND x.ent_status IN ('0','2')
         ORDER BY x.id DESC"
  );

  $all_recheck = mysqli_query(
    $con,
    "SELECT x.id
         FROM rent_entry_details x
         WHERE x.is_renew = '0'
         AND x.ent_status = '3'
         ORDER BY x.id DESC"
  );

  $all_hold = mysqli_query(
    $con,
    "SELECT DISTINCT x.id
         FROM rent_entry_details x
         INNER JOIN rent_details_approval_history h
         ON x.id = h.parent_id
         WHERE x.is_renew = '0'
         AND x.ent_status = '4'
         AND h.approve_status = '4'
         ORDER BY x.id DESC"
  );

  $all_reject = mysqli_query(
    $con,
    "SELECT x.id
         FROM rent_entry_details x
         WHERE x.is_renew = '0'
         AND x.ent_status = '6'
         ORDER BY x.id DESC"
  );

  $all_total = $all ? mysqli_num_rows($all) : 0;
  $all_pending_total = $all_pending ? mysqli_num_rows($all_pending) : 0;
  $all_recheck_total = $all_recheck ? mysqli_num_rows($all_recheck) : 0;
  $all_hold_total = $all_hold ? mysqli_num_rows($all_hold) : 0;
  $all_reject_total = $all_reject ? mysqli_num_rows($all_reject) : 0;
  $all_approve_total = $all_approve ? mysqli_num_rows($all_approve) : 0;
}

// TAB CONFIGURATION
$tabs = [

  'all' => [
    'label' => 'All',
    'badge_count' => $all_total,
    'header' => '<b>All Rent Details</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => '',
    'query_fetch' => '',
    'query_append' => ''
  ],

  'all_approve' => [
    'label' => 'APPROVE',
    'badge_count' => $all_approve_total,
    'header' => '<b>All Rent Details</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => " AND x.ent_status = '1' ",
    'query_fetch' => '',
    'query_append' => ''
  ],

  'all_pending' => [
    'label' => 'PENDING',
    'badge_count' => $all_pending_total,
    'header' => '<b>All Rent Details</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => " AND x.ent_status IN ('0','2') ",
    'query_fetch' => '',
    'query_append' => ''
  ],

  'all_recheck' => [
    'label' => 'RECHECK',
    'badge_count' => $all_recheck_total,
    'header' => '<b>All Rent Details</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => " AND x.ent_status = '3' ",
    'query_fetch' => '',
    'query_append' => ''
  ],

  'all_hold' => [
    'label' => 'HOLD',
    'badge_count' => $all_hold_total,
    'header' => '<b>All Rent Details</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => " AND x.ent_status = '4' ",
    'query_fetch' => '',
    'query_append' => ''
  ],

  'all_reject' => [
    'label' => 'REJECT',
    'badge_count' => $all_reject_total,
    'header' => '<b>All Rent Details</b>',
    'condition' => in_array($lo_type, $all_menu),
    'view_type' => 'show',
    'query_cond' => " AND x.ent_status = '6' ",
    'query_fetch' => '',
    'query_append' => ''
  ]
];

// Current tab: URL re lo_type na thile all
$current_tab = isset($_GET['lo_type']) && $_GET['lo_type'] != ''
  ? $_GET['lo_type']
  : 'all';

function breakWords($text, $limit = 2)
{
  $words = explode(' ', $text);

  return implode(
    '<br>',
    array_map(function ($chunk) {
      return implode(' ', $chunk);
    }, array_chunk($words, $limit))
  );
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
            <div class="col-lg-10 col-md-8 col-sm-12 col-xs-12 px-2">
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
            <div class=" col-lg-2 col-md-4 col-sm-12 col-xs-12 ">
              <div class="list_icon text-right mr-1">
                <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type'] ?>">

                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"
                  onclick="downloadFile('all_mngrentdtls_list_excel.php', 'Rent_Details_Excel.csv', {}, 'Download Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                  title="Download Excel with all field"
                  onclick="downloadFile('all_mngrentdtls_all_excel.php', 'Rent_Details_all_Excel.csv', {}, 'Download All Excel');"><i
                    class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <?php if ($lo_type == "pending") { ?>
                  <a href="add_rent_apprvl.php" class="btn btn-primary btn-xs fw-bolder">Add Approval Rent Details</a>
                <?php } else if ($lo_type == "my") { ?>
                    <a href="add_rent_dtls.php" class="btn btn-primary btn-xs fw-bolder">Add Rent Details</a>
                <?php } ?>
                <!-- <a class="btn btn-primary btn-xs fw-bolder" id="add_audit" onclick="openbankmodal()">Bulk Upload
                </a> -->
                <?php //} ?>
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
                          <select name="org" id="orgn" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--ORGANISATION--</option>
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
                          <select name="project" id="project" class="form-control select2" onchange="load_data('',0)">
                            <option value="">--PROJECT--</option>
                            <?php
                            $result = mysqli_query($con, "SELECT pname,id FROM prj_project ORDER BY pname ASC");

                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="' . $fetch->id . '">' . $fetch->pname . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <select name="subproject" id="subproject" class="form-control-select_subproject select2"
                            onchange="load_data('',0)">
                            <option value="">--SUB PROJECT--</option>
                            <?php
                            $result = mysqli_query($con, "SELECT spname,id FROM prj_subproject ORDER BY spname ASC");

                            while ($fetch = mysqli_fetch_object($result)) {
                              echo '<option value="' . $fetch->id . '">' . $fetch->spname . '</option>';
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
                      <div class="col-lg-6 col-md-8 col-sm-3 col-xs-6">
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
                            <th id="idd" class="text-center sorting">Rent Code</th>
                            <th id="pr_num" class="text-center sorting">Rent Rate</th>
                            <th id="owner" class="text-center sorting">Owner</th>
                            <th id="org" class="text-center sorting">Organisation</th>
                            <th id="Project" class="text-center sorting">Project</th>
                            <th id="sub_p" class="text-center sorting">Sub Project</th>
                            <th id="rent_start_date" class="text-center" id="st_dt">Rent Start Date</th>
                            <th id="rent_end_date" class="text-center" id="end_dt">Rent End Date</th>
                            <th id="c_by" class="text-center sorting">Created By</th>
                            <th id="created_on" class="text-center sorting">Created On</th>
                            <th id="status" class="text-center sorting">Status</th>
                            <th id="stage" class="text-center sorting">Approval Status Details</th>
                            <th id="act" class="text-center sorting">Operations</th>

                          </tr>
                        </thead>
                        <tbody id="all_data">
                          <?php
                          if (isset($tabs[$current_tab]) && !empty($tabs[$current_tab]['condition'])) {
                            $allquery = [$current_tab => "SELECT x.*, y.`companynm`, z.`organisation`, a.`pname`, b.`spname`, c.`fullname` FROM `rent_entry_details` x LEFT JOIN `prj_creditor` y ON x.`owner_id` = y.`id` LEFT JOIN `prj_organisation` z ON x.`org_id` = z.`id` LEFT JOIN `prj_project` a ON x.`prj_id` = a.`id` LEFT JOIN `prj_subproject` b ON x.`sp_id` = b.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`is_renew` = '0' {$tabs[$current_tab]['query_cond']}"];
                          }

                          $lo_type = isset($_GET['lo_type']) && $_GET['lo_type'] != ''
                            ? $_GET['lo_type']
                            : 'all';

                          $res = isset($allquery[$lo_type])
                            ? $allquery[$lo_type]
                            : (isset($allquery['all']) ? $allquery['all'] : '');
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

    //alert('fghj');
    $('#listing_tab td, #listing_tab th').show();
    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    var tab = "<?= $lo_type; ?>";
    var page_current = 'manual_match_report_list_' + tab;
    sessionStorage.setItem(page_current, (current && current !== 'undefined' && current !== 'null') ? current : 0);

    var query = "<?php echo $res; ?>";
    // alert(query)
    var pg_type = $('#lo_type').val();
    var fromDate = $("#from_date").val() || '';
    var toDate = $("#to_date").val() || '';
    var orgn = $('#orgn').val();
    var project = $('#project').val();
    var subproject = $('#subproject').val();
    var tran_date = $('#tran_date').val();

    var amount = $('#amount').val();
    let import_status = $('#import_status').val();

    let bulkVal = import_status === "Yes" ? 2 : import_status === "No" ? 1 : '';;
    var status = $('#status').val();
    var search_input_all = $('#search_input_all').val().trim();
    //alert("Selected payee_id: " + payee_id);

    // ---------------- Filters ----------------
    if (fromDate != '' && toDate != '') query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
    if (orgn != '') query += " AND x.org_id = '" + orgn + "' ";
    if (project != '') query += " AND x.prj_id = '" + project + "' ";
    if (subproject != '') query += " AND x.sp_id = '" + subproject + "' ";

    if (status != '') query += " AND x.ent_status = '" + status + "' ";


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
          "LOWER(x.org_id) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(c.fullname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(a.pname) LIKE LOWER('%" + search_input_all + "%') " +
          "OR LOWER(b.spname) LIKE LOWER('%" + search_input_all + "%') " +
          ")";
      }
    }



    query += "";
    // query += " GROUP BY x.emp";
    var limit = $('#maxRows').val();
    // Page number: use the clicked page, default 0 for filters / first load
    var pgNo = (current === undefined || current === null || current === '' || current === 'undefined' || current === 'null') ? 0 : current;
    var tab_ID = $("#lo_type").val();
    // alert(pgNo)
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
    if (field === 'org') {
      query += " ORDER BY x.org_id";
    }
    if (field === 'Project') {
      query += " ORDER BY a.pname";
    }
    if (field === 'sub_p') {
      query += " ORDER BY b.spname";
    }
    if (field === 'owner') {
      query += " ORDER BY x.owner_id";
    }
    if (field === 'rent_start_date') {
      query += " ORDER BY x.rent_start_dt";
    }
    if (field === 'rent_end_date') {
      query += " ORDER BY x.rent_end_dt";
    }

    if (field === 'tran_date') {
      query += " ORDER BY de.transaction_date";
    }


    if (field === 'c_by') {
      query += " ORDER BY c.fullname";
    }
    //console.log("Final Query: " + query);

    if (field === 'created_on') {
      query += " ORDER BY x.created_on";
    }

    if (field === 'idd') {
      query += " ORDER BY x.id";
    }
    if (field === 'mat_id') {
      query += " ORDER BY fbi.id ";
    }
    if (field === 'pr_num') {
      query += " ORDER BY fbi.pr_num ";
    }


    if (field == 'id' || field == 'act' || field == 'status' || field == 'stage' || field == 'upload_file') {
      query += " ORDER BY x.`id`";
    }
    //alert(pg_type)
    var url = (pg_type == 'pending' || pg_type == 'recheck' || pg_type == 'hold') ? "pending_pagination.php" : "allpagination.php";
    query += sortby;
    global = query;

    // console.log(query);
    // return false;
    let reloadCount = localStorage.getItem("reloadCount") || 0;
    $.ajax({
      url: url,
      method: "POST",
      data: {query: query, page: pgNo, limit: limit, pageName: 'all_rent', tab_ID: tab_ID, start: start, pg_type: pg_type, view: 'report'},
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
            // Keep the page the user clicked (don't fall back to page 1)
            if (st === null) st = start;
            if (cr === null) cr = current;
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

  // Current page url prefix (works for any file name)
  var page_url = <?php echo json_encode('rent/rent_details/' . $current_page . '?lo_type='); ?>;

  // Optionally, map lo_type to a tab or endpoint if needed
  var fnf_tab = (lo_type === 'my') ? 'my' :
    (lo_type === 'my_approve') ? 'my_approve' :
      (lo_type === 'my_pending') ? 'my_pending' :
        (lo_type === 'my_recheck') ? 'my_recheck' :
          (lo_type === 'my_hold') ? 'my_hold' :
            (lo_type === 'my_reject') ? 'my_reject' :
              (lo_type === 'all') ? 'all' :
                (lo_type === 'all_approve') ? 'all_approve' :
                  (lo_type === 'all_pending') ? 'all_pending' :
                    (lo_type === 'all_recheck') ? 'all_recheck' :
                      (lo_type === 'all_hold') ? 'all_hold' :
                        (lo_type === 'all_reject') ? 'all_reject' :
                          (lo_type === 'all_pending') ? 'all_pending' :
                            (lo_type === 'all_recheck') ? 'all_recheck' :
                              (lo_type === 'all_hold') ? 'all_hold' :
                                (lo_type === '') ? 'all' :
                                  'other';

  // Set module_dtls based on the tab
  if (fnf_tab == 'all') {
    module_dtls = page_url + "all";
  } else if (fnf_tab == 'all_approve') {
    module_dtls = page_url + "all_approve";
  } else if (fnf_tab == 'all_pending') {
    module_dtls = page_url + "all_pending";
  } else if (fnf_tab == 'all_recheck') {
    module_dtls = page_url + "all_recheck";
  } else if (fnf_tab == 'all_hold') {
    module_dtls = page_url + "all_hold";
  } else if (fnf_tab == 'all_reject') {
    module_dtls = page_url + "all_reject";
  }
  else if (fnf_tab == 'my') {
    module_dtls = page_url + "my";
  } else if (fnf_tab == 'my_approve') {
    module_dtls = page_url + "my_approve";
  } else if (fnf_tab == 'my_pending') {
    module_dtls = page_url + "my_pending";
  } else if (fnf_tab == 'my_recheck') {
    module_dtls = page_url + "my_recheck";
  } else if (fnf_tab == 'my_hold') {
    module_dtls = page_url + "my_hold";
  } else if (fnf_tab == 'my_reject') {
    module_dtls = page_url + "my_reject";
  }
  // else if (fnf_tab == 'all_pending') {
  //   module_dtls = "rent/rent_details/mng_rent_dtls.php?lo_type=all_pending";
  // } else if (fnf_tab == 'all_recheck') {
  //   module_dtls = "rent/rent_details/mng_rent_dtls.php?lo_type=all_recheck";
  // } else if (fnf_tab == 'all_hold') {
  //   module_dtls = "rent/rent_details/mng_rent_dtls.php?lo_type=all_hold";
  // } 


  var module = "rent";
  var sub_module = "rent_details";
  var sub_sub_module = "";
  var sub_sub_module2 = "";
  var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
  var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";


  function downloadFile(endpoint, filename, filters = {}, actionLabel = "") {
    var lo_type = $('#lo_type').val();
    var query = global;

    console.log("Endpoint:", endpoint);
    console.log("lo_type:", lo_type);
    console.log("Query:", query);

    const formData = new FormData();
    formData.append('pg_type', lo_type);
    formData.append('query', query);

    for (const key in filters) {
      formData.append(key, filters[key]);
    }

    var xhr = new XMLHttpRequest();

    xhr.open(
      'POST',
      "<?php echo SITE_URL; ?>/basic/rent/rent_details/" + endpoint,
      true
    );

    xhr.responseType = 'blob';

    xhr.onload = function () {

      console.log("HTTP Status:", xhr.status);
      console.log("Response Type:", xhr.getResponseHeader("Content-Type"));

      if (xhr.status === 200) {

        var contentType = xhr.getResponseHeader("Content-Type");

        // Check whether PHP actually returned an error
        if (
          contentType &&
          contentType.indexOf("text/html") !== -1
        ) {
          var reader = new FileReader();

          reader.onload = function () {
            console.error("Server returned HTML/error:");
            console.error(reader.result);
            alert("Server returned an error. Check console.");
          };

          reader.readAsText(xhr.response);
          return;
        }

        var blob = xhr.response;

        var link = document.createElement('a');
        link.href = window.URL.createObjectURL(blob);
        link.download = filename;

        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        window.URL.revokeObjectURL(link.href);

        allActivity(actionLabel || "Download File");

      } else {

        var reader = new FileReader();

        reader.onload = function () {
          console.error("Download error response:");
          console.error(reader.result);
        };

        reader.readAsText(xhr.response);

        alert(
          'Download failed. HTTP Status: ' +
          xhr.status
        );
      }
    };

    xhr.onerror = function () {
      console.error("AJAX/network error");
      alert("Network error while downloading the Excel file.");
    };

    xhr.send(formData);
  }



  // function downloadFile(endpoint, filename, filters = {}, actionLabel = "") {
  //   var lo_type = $('#lo_type').val();
  //   var query = global;
  //   // alert(query);return false;

  //   const formData = new FormData();
  //   formData.append('pg_type', lo_type);
  //   formData.append('query', query);

  //   for (const key in filters) {
  //     formData.append(key, filters[key]);
  //   }

  //   var xhr = new XMLHttpRequest();
  //   xhr.open('POST', "<?php echo SITE_URL; ?>/basic/rent/rent_details/" + endpoint, true);

  //   xhr.responseType = 'blob';

  //   xhr.onload = function () {
  //     if (xhr.status === 200) {
  //       var blob = xhr.response;
  //       var link = document.createElement('a');
  //       link.href = window.URL.createObjectURL(blob);
  //       link.download = filename;
  //       link.click();
  //       allActivity(actionLabel || "Download File");
  //     } else {
  //       alert('Failed to download file. Please try again.');
  //     }
  //   };

  //   xhr.send(formData);
  // }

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
    var bank_id = $(this).data("bank");
    // var details_id  = $(this).data("details");
    var action_type = $(this).data("action"); // new line

    $.ajax({
      url: "match_modal.php",
      type: "POST",
      data: {
        bank_id: bank_id,
        // details_id: details_id,
        action_type: action_type
      },
      success: function (response) {
        $("#dynamicModalContainer").html(response);
        $("#matchModal").modal("show");
      }
    });
  });
</script>

<script type="text/javascript">
  function updateStatusActive(id, status) {
    if ($('#currentstatus').val() == '') {
      var currentstatus = 10;
    } else {
      var currentstatus = $('#currentstatus').val();
    }
    var id = id;
    var status = status;
    var from_date = $('#from_date').val();
    var to_date = $('#to_date').val();
    var rntcd = $('#rntcd').val();
    var rntrt = $('#rntrt').val();
    var owner_id = $('#owner_id').val();
    var org = $('#org').val();
    var projectnm = $('#projectnm').val();
    var subproject = $('#subproject').val();
    $.ajax({
      url: "changestatusajax.php",
      data: {
        action: "updaterentdtls",
        id: id,
        status: status
      },
      type: 'POST',
      success: function (data) {
        location.reload();
      }
    });
  }
</script>