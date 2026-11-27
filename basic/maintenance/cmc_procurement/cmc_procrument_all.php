<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php'); //-  for header 
include_once('../../approvalmatrixfunction.php'); /// dynamic approval
include_once "../../erp_reports/all_activity/function.php";
?>
<title>CMC Procurement All Details</title>
<?php
$menulink_url = 'maintenance/cmc_procurement/cmc_pr_approval.php';
$menuid = getMenuById($con,$menulink_url);// provide menu id
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<style type="text/css">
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

  @media (min-width: 320px) and (max-width: 480px) {
    #listing_tableID thead {
      position: sticky;
      top: 0px;
      z-index: 999;
      background: #f9f9f9;
    }

    .top-sec {
      margin-top: 30%;
    }
  }

  .side {
    display: flex;
    justify-content: flex-end;
  }

  th#act {
    width: 7%;
  }
</style>

<div id="page-wrapper">
  <section class="top-sec" id="pageContent">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 class="alert-success my-1 p-1 text-center">CMC Procurement All Details</h4>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12">
        <div class="panel tabbed-panel panel-info mt-1">
          <div class="panel-heading clearfix p-0">
          <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                                <?php 
                                $val_tab_list = $_GET['tab_list'];
                                if($val_tab_list !=''){
                                    if($val_tab_list == 'pending_tab')$acive_class1 = 'active';
                                    else $acive_class1 = '';
                                    if($val_tab_list == 'approval_tab')$acive_class2 = 'active';
                                    else $acive_class2 = '';
                                    if($val_tab_list == 'recheck_tab')$acive_class3 = 'active';
                                    else $acive_class3 = '';
                                    if($val_tab_list == 'reject_tab')$acive_class4 = 'active';
                                    else $acive_class4 = '';
                                    if($val_tab_list == 'hold_tab')$acive_class5 = 'active';
                                    else $acive_class5 = '';
                                }else{
                                    $acive_class = 'active';
                                }
                                
                                ////-all-///
                                $all_cunt = mysqli_query($con,"SELECT DISTINCT 
                                                                    x.*,x.id as main_id,
                                                                    p.*, 
                                                                    p.pname, 
                                                                    sp.spname,
                                                                    o.organisation,
                                                                    m.fullname AS empflnm
                                                                FROM 
                                                                    `main_pr_req` x
                                                                INNER JOIN 
                                                                    `prj_project` p ON x.`project_id` = p.`id`
                                                                INNER JOIN 
                                                                    `prj_subproject` sp ON x.`subprj_id` = sp.`id`
                                                                INNER JOIN 
                                                                    `prj_organisation` o ON x.`org` = o.`id`
                                                                LEFT JOIN 
                                                                    `mstr_emp` m ON x.`placed_by` = m.`id`
                                                                WHERE  x.`status` = '1' ");
                                ///-pending-///

                                $pend_cunt = mysqli_query($con,"SELECT DISTINCT 
                                                                    x.*,x.id as main_id,
                                                                    p.*, 
                                                                    p.pname, 
                                                                    sp.spname,
                                                                    o.organisation,
                                                                    m.fullname AS empflnm
                                                                FROM 
                                                                    `main_pr_req` x
                                                                INNER JOIN 
                                                                    `prj_project` p ON x.`project_id` = p.`id`
                                                                INNER JOIN 
                                                                    `prj_subproject` sp ON x.`subprj_id` = sp.`id`
                                                                INNER JOIN 
                                                                    `prj_organisation` o ON x.`org` = o.`id`
                                                                LEFT JOIN 
                                                                    `mstr_emp` m ON x.`placed_by` = m.`id`
                                                                WHERE  x.`status` = '1' AND `approved_status` IN ('0','2')");
                                //-approval-//
                                $apvl_cunt = mysqli_query($con,"SELECT DISTINCT 
                                                                      x.*,x.id as main_id,
                                                                      p.*, 
                                                                      p.pname, 
                                                                      sp.spname,
                                                                      o.organisation,
                                                                      m.fullname AS empflnm
                                                                  FROM 
                                                                      `main_pr_req` x
                                                                  INNER JOIN 
                                                                      `prj_project` p ON x.`project_id` = p.`id`
                                                                  INNER JOIN 
                                                                      `prj_subproject` sp ON x.`subprj_id` = sp.`id`
                                                                  INNER JOIN 
                                                                      `prj_organisation` o ON x.`org` = o.`id`
                                                                  LEFT JOIN 
                                                                      `mstr_emp` m ON x.`placed_by` = m.`id`
                                                                  WHERE  x.`status` = '1' AND x.`approved_status` = '1' ");
                                ///-rechek-///
                                $rechk_cunt = mysqli_query($con,"SELECT DISTINCT 
                                                                    x.*,x.id as main_id,
                                                                    p.*, 
                                                                    p.pname, 
                                                                    sp.spname,
                                                                    o.organisation,
                                                                    m.fullname AS empflnm
                                                                FROM 
                                                                    `main_pr_req` x
                                                                INNER JOIN 
                                                                    `prj_project` p ON x.`project_id` = p.`id`
                                                                INNER JOIN 
                                                                    `prj_subproject` sp ON x.`subprj_id` = sp.`id`
                                                                INNER JOIN 
                                                                    `prj_organisation` o ON x.`org` = o.`id`
                                                                LEFT JOIN 
                                                                    `mstr_emp` m ON x.`placed_by` = m.`id`
                                                                WHERE  x.`status` = '1' AND x.`approved_status` = '3'");
                                /////-reject-///
                                $rejct_cunt = mysqli_query($con,"SELECT DISTINCT 
                                                                    x.*,x.id as main_id,
                                                                    p.*, 
                                                                    p.pname, 
                                                                    sp.spname,
                                                                    o.organisation,
                                                                    m.fullname AS empflnm
                                                                FROM 
                                                                    `main_pr_req` x
                                                                INNER JOIN 
                                                                    `prj_project` p ON x.`project_id` = p.`id`
                                                                INNER JOIN 
                                                                    `prj_subproject` sp ON x.`subprj_id` = sp.`id`
                                                                INNER JOIN 
                                                                    `prj_organisation` o ON x.`org` = o.`id`
                                                                LEFT JOIN 
                                                                    `mstr_emp` m ON x.`placed_by` = m.`id`
                                                                WHERE  x.`status` = '1' AND x.`approved_status` = '6' ");
                                /////-Hold-///
                                $hold_cunt = mysqli_query($con,"SELECT DISTINCT 
                                                                    x.*,x.id as main_id,
                                                                    p.*, 
                                                                    p.pname, 
                                                                    sp.spname,
                                                                    o.organisation,
                                                                    m.fullname AS empflnm
                                                                FROM 
                                                                    `main_pr_req` x
                                                                INNER JOIN 
                                                                    `prj_project` p ON x.`project_id` = p.`id`
                                                                INNER JOIN 
                                                                    `prj_subproject` sp ON x.`subprj_id` = sp.`id`
                                                                INNER JOIN 
                                                                    `prj_organisation` o ON x.`org` = o.`id`
                                                                LEFT JOIN 
                                                                    `mstr_emp` m ON x.`placed_by` = m.`id`
                                                                WHERE  x.`status` = '1' AND x.`approved_status` = '4' ");
                                
                               ?>
                                <ul class="nav nav-tabs">
                                    <li class="<?=$acive_class ?>">
                                        <a href="cmc_procrument_all.php">ALL <span id="all_tab" class="badge badge-light"><?= $all_cunt->num_rows; ?></span></a>
                                    </li>
                                    <li class="<?=$acive_class1?>">
                                        <a href="cmc_procrument_all.php?tab_list=<?php echo 'pending_tab';?>">Pending <span id="pending_tab" class="badge badge-light"><?=$pend_cunt->num_rows;?></span></a>
                                    </li>
                                    <li class="<?=$acive_class2?>">
                                        <a href="cmc_procrument_all.php?tab_list=<?php echo 'approval_tab';?>">Approved <span id="approval_tab" class="badge badge-light"><?=$apvl_cunt->num_rows;?></span></a>
                                    </li>
                                    <li class="<?=$acive_class3?>">
                                        <a href="cmc_procrument_all.php?tab_list=<?php echo 'recheck_tab';?>">Recheck <span id="recheck_tab" class="badge badge-light"><?=$rechk_cunt->num_rows;?></span></a>
                                    </li>
                                    <li class="<?=$acive_class5?>">
                                        <a href="cmc_procrument_all.php?tab_list=<?php echo 'hold_tab';?>">Hold <span id="hold_tab" class="badge badge-light"><?=$hold_cunt->num_rows;?></span></a>
                                    </li>
                                    <li class="<?=$acive_class4?>">
                                        <a href="cmc_procrument_all.php?tab_list=<?php echo 'reject_tab';?>">Reject <span id="reject_tab" class="badge badge-light"><?=$rejct_cunt->num_rows;?></span></a>
                                    </li>
                                </ul>
                                <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid;?>"> <!--menu-->
               
                            </div>
            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
              <div class="list_icon text-right mr-1">
                <span>
                  <!-- <button onclick="javascript:location.href='check_valuation.php'" class="btn btn-success btn-xs" style="font-weight: bold;">ADD Project Valuation</button> -->

                  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(3)" data-original-title="Download Excel All"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                  <!-- <a href="cmc_procrument_add.php" class="btn btn-primary btn-xs fw-bolder"> CMC ADD</a> -->
                </span>
              </div>
            </div>
          </div>
          <div class="tab-content">
            <div class="panel-heading clearfix p-0">
              <div class="form-row">
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <div class="input-group">
                      <input type="text" name="from_date" class="form-control" id="from_date" value="" placeholder="From Date" onblur="load_data('',0);" autocomplete="off">

                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <div class="input-group">
                      <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0);">
                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select name="org_id" id="org_id" class="form-control select2" onchange="load_data('',0);">
                      <?php
                      $getprj = mysqli_query($con, "SELECT  * FROM `prj_organisation` WHERE status = '1'");
                      echo "<option value='' >--Select Organisation--</option>";
                      if ($getprj->num_rows > 0) {
                        while ($ftch_prj = $getprj->fetch_object()) {
                          echo "<option value='" . $ftch_prj->organisation . "'>" . $ftch_prj->organisation . "</option>";
                        }
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select name="p_id" id="p_id" class="form-control select2" onchange="load_data('',0);">
                      <?php
                      $getprj = mysqli_query($con, "SELECT * FROM `prj_project`  WHERE status = '1' ");
                      echo "<option value='' >--Select Project--</option>";
                      if ($getprj->num_rows > 0) {
                        while ($ftch_prj = $getprj->fetch_object()) {
                          echo "<option value='" . $ftch_prj->pname . "'>" . $ftch_prj->pname . "</option>";
                        }
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select name="sub_id" id="sub_id" class="form-control select2" onchange="load_data('',0);">
                      <option value=""> -- Select Sub Project -- </option>
                      <?php
                      $qryprj = mysqli_query($con, "SELECT * FROM prj_subproject WHERE status = '1' ");
                      while ($subprj = mysqli_fetch_object($qryprj)) {
                        echo "<option value='" . $subprj->spname . "' " . $sel . ">" . $subprj->spname . "</option>";
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select name="created_id" id="created_id" class="form-control select2" onchange="load_data('',0);">
                      <?php
                      $getemp = mysqli_query($con, "SELECT  m.id,m.fullname FROM  `mstr_emp` m  ORDER BY m.fullname ASC");
                      echo "<option value='' >--Select Created By--</option>";
                      if ($getemp->num_rows > 0) {
                        while ($ftch_emp = $getemp->fetch_object()) {
                          echo "<option value='" . $ftch_emp->id . "'>" . $ftch_emp->fullname . "</option>";
                        }
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select name="cmcpr_no" id="cmcpr_no" class="form-control select2" onchange="load_data('',0);">
                      <?php
                      $getcmc = mysqli_query($con, "SELECT q.cmcpr_no FROM `main_pr_req` q  GROUP BY q.cmcpr_no");
                      echo "<option value='' >--Select CMC Pr. No--</option>";
                      if ($getcmc->num_rows > 0) {
                        while ($ftch_cmc = $getcmc->fetch_object()) {
                          echo "<option value='" . $ftch_cmc-> cmcpr_no . "'>" . $ftch_cmc->cmcpr_no . "</option>";
                        }
                      }
                      ?>
                    </select>
                  </div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select name="sts" id="sts" class="form-control select2" onchange="load_data('',0);">
                      <option value="">All Status</option>
                      <option value="0">Pending</option>
                      <option value="1">Approved</option>
                      <option value="6">Rejected</option>
                      <option value="3">Recheck</option>
                      <option value="4">Hold</option>
                    </select>
                  </div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="input-group mb-1 custom-search-form">
                    <input type="text" class="form-control" id="search_input_all" onkeyup="load_data('',0)" placeholder="Search..." autocomplete="off">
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
                    <select class="form-control " name="state" id="maxRows" onChange="load_data()">
                      <option value="10">10</option>
                      <option value="25">25</option>
                      <option value="50">50</option>
                      <option value="100">100</option>
                      <option value="200">200</option>
                      <option value="5000">Show ALL Rows</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4 col-md-10 col-sm-3 col-xs-6">
                  <div class="pull-right">
                    <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
          </div>
          <div class="panel-body p-0" id="resultDetails">
            <div class="tab-content">
              <div class="tab-pane fade active in" id="tab-info-1">
                <div class="table-responsive">
                  <table class="table table-bordered w-100" id="listing_tableID">
                    <thead class="bg-dark">
                      <tr>
                        <th id="x.id" class="text-center sorting">SlNO</th>
                        <th id="x.id" class="text-center sorting">Req Date</th>
                        <th id="x.id" class="text-center sorting">CMC Procrument No.</th>
                        <th id="o.id" class="text-center sorting">Organisation</th>
                        <th id="p.id" class="text-center sorting">Project</th>
                        <th id="sp.id" class="text-center sorting">Sub Project</th>
                        <th id="x.id" class="text-center sorting">Placed By</th>
                        <th id="x.id" class="text-center sorting">Status</th>
                        <th id="x.id" class="text-center sorting">Status With</th>
                        <th id="x.id" class="text-center sorting" width="10px">Operation</th>
                        <input type="hidden" id="col" name="col" value="">
                        <input type="hidden" id="ord" name="ord" value="desc">
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <div id="rows_count"></div>
          </div>
          <!-- /.panel-body -->
        </div>
      </div>
    </div>
  </section>
</div>
<!-- /#page-wrapper -->

<?php require_once('../../new_footer.php'); ?>
<script>
  $('#from_date,#to_date').datetimepicker({
    allowInputToggle: true,
    showClose: true,
    showClear: true,
    showTodayButton: true,
    format: 'DD/MM/YYYY',
    icons: {
      time: 'fa-sharp fa-solid fa-alarm-clock',
      date: 'fa-duotone fa-trash-can',
      up: 'fa fa-chevron-up',
      down: 'fa fa-chevron-down',
      previous: 'fa fa-chevron-left',
      next: 'fa fa-chevron-right',
      today: 'fa fa-chevron-up',
      clear: 'fa fa-trash',
      close: 'fa fa-close'
    },
  });
</script>
<script>
  $(function() {
    $('[data-toggle="tooltip"]').tooltip()
  });
</script>

<script>
  // Table column filter dynamic             
  $(document).ready(function() {
    //GET ALL COLUMN NAMES
    let th = $('#listing_tableID th').map(function() {
      return $(this).text();
    }).get();
    // APPEND COLUMN NAMES TO filterR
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
          $('#listing_tableID td, #listing_tableID th').show();
          $('.table_column_filter .toggles :checkbox').prop('checked', true);
        } else {
          $('#listing_tableID td, #listing_tableID th').hide();
          $('.table_column_filter .toggles :checkbox').prop('checked', false);
        }
        $('#listing_tableID td, #listing_tableID th').toggle(status);
      } else {
        $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
      }
    }
    $form.on('change', toggleColumn);

  });
  $(".table_filtericon").click("on", function() {
    $(".table_column_filter").toggleClass("open");
  });
</script>
<script>
  $('#listing_tableID th.sorting').on("click", function() {
    var col = $('#col').val();
    var ord = $('#ord').val();
    if (col == "") {
      // Reset sorting classes for all headers
      $('#listing_tableID th').removeClass('desc asc');
      // Add ascending class to the clicked header
      $(this).addClass('asc');
      // Set column and order values
      var col = $(this).attr("id");
      var ord = "asc";
      $('#col').val(col);
      $('#ord').val(ord);
    } else {
      if ($(this).hasClass('asc')) {
        // Reset sorting classes for all headers
        $('#listing_tableID th').removeClass('desc asc');
        // Add descending class to the clicked header
        $(this).addClass('desc');
        // Set column and order values
        var col = $(this).attr("id");
        var ord = "desc";
        $('#col').val(col);
        $('#ord').val(ord);
      } else {
        // Reset sorting classes for all headers
        $('#listing_tableID th').removeClass('desc asc');
        // Add ascending class to the clicked header
        $(this).addClass('asc');
        // Set column and order values
        var col = $(this).attr("id");
        var ord = "asc";
        $('#col').val(col);
        $('#ord').val(ord);
      }
    }
    load_data();
  });

  function load_data(current, start) {
    var limit = $('#maxRows').val();
    var org_id = $('#org_id').val();
    var p_id = $('#p_id').val();
    var sub_id = $('#sub_id').val();
    var created_id = $('#created_id').val();
    var cmcpr_no = $('#cmcpr_no').val();
    var sts = $('#sts').val();
    var col = $('#col').val();
    var ord = $('#ord').val();
    var searchall = $('#search_input_all').val();
    var tab_listdata = "<?php if (isset($_GET['tab_list'])) {echo $val_tab_list; } else { echo ''; } ?>";
    var menuid = $('#menuid').val();
    var from_dt = $('#from_date').val().replace(/-/g, '/');
    if (from_dt) {
      var parts = from_dt.split('/');
      from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
    }

    var to_dt = $('#to_date').val().replace(/-/g, '/');
    if (to_dt) {
      var parts = to_dt.split('/');
      to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
    }
    
    $.ajax({
      url: "cmc_procrument_all_ajax.php",
      method: "POST",
      data: {
        action: "cmc_procrument",
        page: current,
        limit: limit,
        start: start,
        sts: sts,
        cmcpr_no: cmcpr_no,
        org_id: org_id,
        p_id: p_id,
        sub_id: sub_id,
        created_id: created_id,
        col: col,
        ord: ord,
        searchall: searchall,
        from_dt: from_dt,
        to_dt: to_dt,
        tab_listdata: tab_listdata,
        menuid: menuid,
      },
    beforeSend: function() {
  $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
 },
     
      success: function(data) {
        var obj = jQuery.parseJSON(data);
        $('#listing_tableID tbody').html(obj['tbl']);
        $('#rows_count').html(obj['pgHtml']);
      }
    });
  }

  function navPage(current) {
    $('li.page-item').removeClass('active');
    $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
    load_data(current);
  }

  $(document).ready(function() {
    load_data();
    //$('#listing_tableID th').addClass('sorting');            

  });
</script>     
<script type="text/javascript">

   var module = "Maintenance";
   var sub_module = "CMC Procurement";
   var sts_dtls = "Download Excel/PDF";
   var module_dtls = "maintenance/cmc_procurement/cmc_procrument_all.php";
   var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
   var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

        function download_excelpdf(option) {
          var org_id = $('#org_id').val();
          var p_id = $('#p_id').val();
          var sub_id = $('#sub_id').val();
          var created_id = $('#created_id').val();
          var cmcpr_no = $('#cmcpr_no').val();
          var sts = $('#sts').val();

          var searchall = $('#search_input_all').val();
          var menuid = $('#menuid').val();
           
          var tab_listdata= "<?php if(isset($_GET['tab_list'])){ echo $val_tab_list; }else{ echo '';}?>";

            var from_dt = $('#from_date').val().replace(/-/g, '/');
            if (from_dt) {
               var parts = from_dt.split('/');
               from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
            }
            var to_dt = $('#to_date').val().replace(/-/g, '/');
            if (to_dt) {
               var parts = to_dt.split('/');
               to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
            }
            if(option == 1){
                var cmc_procrumentall = 'cmc_procrumentall';
                window.location.replace("cmc_procrument_all_pdf.php?action=" + cmc_procrumentall + "&org_id=" + org_id + "&p_id=" + p_id + "&sub_id=" + sub_id + "&created_id=" + created_id + "&cmcpr_no=" + cmcpr_no + "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid);
                allActivity('PDF Data');
            }
            if(option == 2){
                var cmc_procrumentall = 'cmc_procrumentall';
                window.location.replace("cmc_procrument_all_excel.php?action=" + cmc_procrumentall + "&org_id=" + org_id + "&p_id=" + p_id + "&sub_id=" + sub_id + "&created_id=" + created_id + "&cmcpr_no=" + cmcpr_no + "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid);
                allActivity('Excel Data');
              }
            
            if(option == 3){
                var cmc_procrumentall = 'cmc_procrumentall';
                window.location.replace("cmc_procrument_all_excelall.php?action=" + cmc_procrumentall + "&org_id=" + org_id + "&p_id=" + p_id + "&sub_id=" + sub_id + "&created_id=" + created_id + "&cmcpr_no=" + cmcpr_no + "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid);
                allActivity('Excel All Data');
              }
            }
        // AJAX function to all activity
      function allActivity(action) {
         $.ajax({
            url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
            method: 'POST',
            data: {
               module: module,
               sub_module: sub_module,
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
    </script>    
<!-- <script>
    // Success message
    <?php //if(isset($_SESSION['msg'])): ?>
        swal({
            title: "Success",
            text: "<?php //echo $_SESSION['msg']; ?>",
            icon: "success",
            button: "OK",
        }).then(() => {
            <?php //unset($_SESSION['msg']); ?> 
        });
    <?php //endif; ?>

    // Error message
    <?php //if(isset($_SESSION['existmsg'])): ?>
        swal({
            title: "Error",
            text: "<?php //echo $_SESSION['existmsg']; ?>",
            icon: "error",
            button: "OK",
        }).then(() => {
            <?php //unset($_SESSION['existmsg']); ?>
        });
    <?php //endif; ?>
</script> -->
