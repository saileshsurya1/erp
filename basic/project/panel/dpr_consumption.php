<?php
require_once("../../auth.php");
require_once("../../config.php");
require_once("../../new_header.php");
?>
<title>MATERIAL CONSUMPTION REPORT : Suryam Group</title>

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

  #pro_id th {
    cursor: pointer;
  }
  #pro_id th.sorting:after,
  #pro_id th.sorting.asc:after,
  #pro_id th.sorting.desc:after {
    float: none;
    margin-left: 0.5em;
    font-family: "Font Awesome 6 Pro";
    color: rgba(50, 50, 50, .5);
  }

  #pro_id th.sorting:after {
    content: "\f0dc";
  }

  #pro_id th.sorting.asc:after {
    content: "\f0de";
  }

  #pro_id th.sorting.desc:after {
    content: "\f0dd";
  }

  #pro_id th.actv,
  #pro_id td.actv {
    display: table-cell;
    white-space: nowrap;
  }

  /**.table_column_filter */
  .table_column_filter .toggles input {
    margin: 0;
    margin-right: 10px;
  }

  .table_column_filter .toggles span {
    font-size: 12px;
  }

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

  #pro_id thead {
    position: sticky;
    top: -1px;
    z-index: 999;
    background: #f9f9f9;
  }

  /* .table-responsive {
            overflow-x: unset;
        }
        table.table-bordered tbody td {
            border-left-width: 0;
            border-bottom-width: 0;
            max-width: 100px;
            overflow: hidden;
            text-overflow: ellipsis;
        }*/
  .table-responsive {
    max-height: calc(100vh - 316px);
    overflow: scroll;
  }

  table thead tr th {
    position: sticky !important;
    background-color: #e1e0e0;
    top: 0;
  }

  .h-7 {
    height: 28px;
  }
</style>

<div id="page-wrapper">
  <section class="top-sec" id="pageContent">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 class="alert-success my-1 p-1 text-center"> MATERIAL CONSUMPTION REPORT </h4>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel tabbed-panel panel-info mt-1">
          <div class="panel-heading clearfix p-0">
            <div class="col-lg-4 col-xs-12"></div>
            <div class="col-lg-4 col-xs-12">
              <marquee>
                <h5></h5>
                <p class="mb-0 text-danger">Material Report || Material Report</p>
                </h5>
              </marquee>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
              <div class="list_icon text-right mr-1">
                <span>

                  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel All"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                </span>
              </div>
            </div>
          </div>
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
                    <div class="input-group">
                      <input type="text" name="fdate" class="form-control" id="fdate" value="" placeholder="From Date" onblur="load_data('',0)" autocomplete="off">

                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <div class="input-group">
                      <input type="text" name="tdate" class="form-control" id="tdate" value="" placeholder="To Date" onblur="load_data('',0)">
                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                      </span>
                    </div>
                  </div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select name="pct_id" id="pct_id" class="form-control select2" onchange="load_data('',0);">

                      <option value=""> -- Select Project -- </option>
                      <?php
                      $qryprj = mysqli_query($con, "SELECT * FROM prj_project WHERE status = '1' ");
                      while ($rprj = mysqli_fetch_object($qryprj)) {

                       // $sel = (isset($_POST['pct_id']) && $_POST['pct_id'] == $rprj->id) ? "selected" : '';

                        echo "<option value='" . $rprj->id . "' " . $sel . ">" . $rprj->pname . "</option>";
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select name="subpct_id" id="subpct_id" class="form-control select2" onchange="load_data('',0);">

                      <option value=""> -- Select Sub Project -- </option>
                      <?php
                      $qryprj = mysqli_query($con, "SELECT * FROM prj_subproject WHERE status = '1' ");
                      while ($subprj = mysqli_fetch_object($qryprj)) {

                      //  $sel = (isset($_POST['subpct_id']) && $_POST['subpct_id'] == $subprj->id) ? "selected" : '';

                        echo "<option value='" . $subprj->id . "' " . $sel . ">" . $subprj->spname . "</option>";
                      }
                      ?>

                    </select>
                  </div>
                </div>
                <!--Select State -->
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select class="form-control select2" id="state_name" name="state_name" onchange="load_data('',0);">
                      <option value=""> -- Select State -- </option>
                      <?php
                      $getcrtstatetype = mysqli_query($con, "SELECT sname,id FROM prj_state  ORDER BY id ");
                      $numrows = mysqli_num_rows($getcrtstatetype);
                      if ($numrows > 0) {

                        while ($result = mysqli_fetch_object($getcrtstatetype)) {

                          $state_name = $result->sname;
                      ?>
                          <option value="<?= $result->id; ?>"> <?= $state_name; ?> </option>
                      <?php }
                      } ?>

                    </select>
                  </div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select id="dist_name" name="dist_name" class="form-control select2" onchange="load_data('',0);">

                      <option value=""> -- Select District -- </option>
                      <?php
                      $qryorg = mysqli_query($con, "SELECT * FROM prj_district WHERE status = '1' ");

                      while ($rorg = mysqli_fetch_object($qryorg)) {

                      //  $sel = (isset($_POST['dist_name']) && $_POST['dist_name'] == $rorg->id) ? "selected" : '';

                      echo "<option value='" . $rorg->id . "'>" . $rorg->distname . "</option>";

                      }
                      ?>
                    </select>
                  </div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select id="habitat_name" name="habitat_name" class="form-control select2" onchange="load_data('',0);">

                      <option value=""> -- Select Site Habitat -- </option>
                      <?php
                      $qryorg = mysqli_query($con, "SELECT * FROM prj_dpr_subwork WHERE status = '1' GROUP BY habitat");

                      while ($ror = mysqli_fetch_object($qryorg)) {

                       // $sel = (isset($_POST['habitat_name']) && $_POST['habitat_name'] == $ror->habitat) ? "selected" : '';

                        echo "<option value='" . $ror->habitat . "'>" . $ror->habitat . "</option>";
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select id="vendor_name" name="vendor_name" class="form-control select2" onchange="load_data('',0);">

                      <option value=""> -- Select Vendor -- </option>
                      <?php
                      $qryorg = mysqli_query($con, "SELECT * FROM prj_vendor WHERE status = '1' ");

                      while ($rorg = mysqli_fetch_object($qryorg)) {

                       // $sel = (isset($_POST['vendor_name']) && $_POST['vendor_name'] == $rorg->id) ? "selected" : '';

                        echo "<option value='" . $rorg->id . "'>" . $rorg->vendor_name . "</option>";
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select id="material_name" name="material_name" class="form-control select2" onchange="load_data('',0);">

                      <option value=""> -- Select Material -- </option>
                      <?php
                      $qryorg = mysqli_query($con, "SELECT * FROM prj_material WHERE status = '1' ");

                      while ($rowg = mysqli_fetch_object($qryorg)) {

                        //$sel = (isset($_POST['material_name']) && $_POST['material_name'] == $rowg->id) ? "selected" : '';

                        echo "<option value='" . $rowg->id . "'>" . $rowg->material_name . "</option>";
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select name="job_id" id="job_id" class="form-control select2" onchange="load_data('',0);">

                      <option value=""> -- Select job order NO. -- </option>
                      <?php
                      $sql = "SELECT * from `prj_joborder_req` where `first_stage_approve`= '1' and `second_stage_approve`= '1'  ";
                      $res = mysqli_query($con, $sql);

                      if (mysqli_num_rows($res) > 0) {

                        while ($row = mysqli_fetch_object($res)) {

                        //  $sel = (isset($_POST['job_id']) && $_POST['job_id'] == $row->id) ? "selected" : '';

                          echo "<option value='" . $row->id . "'>" . $row->jon . "</option>";
                        }
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select id="block_name" name="block_name" class="form-control select2" onchange="load_data('',0);">

                      <option value=""> -- Select Block -- </option>
                      <?php
                      $qryorg = mysqli_query($con, "SELECT * FROM prj_block WHERE status = '1' ");

                      while ($rowb = mysqli_fetch_object($qryorg)) {

                        //$sel = (isset($_POST['blockname']) && $_POST['blockname'] == $rowb->id) ? "selected" : '';

                        echo "<option value='" . $rowb->id . "'>" . $rowb->blockname . "</option>";
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select id="gpname" name="gpname" class="form-control select2" onchange="load_data('',0);">

                      <option value=""> -- Select Grampanchayat -- </option>
                      <?php
                      $qryorg = mysqli_query($con, "SELECT * FROM prj_gpanchayat WHERE status = '1' ");

                      while ($rowg = mysqli_fetch_object($qryorg)) {

                      //  $sel = (isset($_POST['gpname']) && $_POST['gpname'] == $rowg->id) ? "selected" : '';

                        echo "<option value='" . $rowg->id . "'>" . $rowg->gpname . "</option>";
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <select id="vg_name" name="vg_name" class="form-control select2" onchange="load_data('',0);">

                      <option value=""> -- Select Villge -- </option>
                      <?php
                      $qryorg = mysqli_query($con, "SELECT * FROM prj_village WHERE status = '1' ");

                      while ($rowv = mysqli_fetch_object($qryorg)) {

                       // $sel = (isset($_POST['villagename']) && $_POST['villagename'] == $rowv->id) ? "selected" : '';

                        echo "<option value='" . $rowv->id . "'>" . $rowv->villagename . "</option>";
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
                      echo "<option value='' >--Select Consumption By--</option>";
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
                  <div class="input-group mb-1 custom-search-form">
                    <input type="text" class="form-control" id="search_input_all" onkeyup="load_data('',0)" placeholder="Search..." autocomplete="off">
                    <span class="input-group-btn">
                      <button class="btn btn-primary" type="button">
                        <i class="fa fa-search"></i>
                      </button>
                    </span>
                  </div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                  <div class="num_rows mb-1">
                    <!--Show Numbers Of Rows -->
                    <select class="form-control " name="state" id="maxRows" onChange="load_data();">
                      <option value="10">10</option>
                      <option value="25">25</option>
                      <option value="50">50</option>
                      <option value="100">100</option>
                      <option value="200">200</option>
                      <option value="5000">Show ALL Rows</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4 col-md-2 col-sm-2 col-xs-2">
                  <div class="pull-right">
                    <!-- <input type="button" name="srcbtn" id="Searchalldata" value="Search" class="btn btn-success" onclick="load_data('',0)"> -->
                    <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                    <span class="pull-left table_filtericon mr-2" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
        <div class="panel-body p-0">
          <div class="tab-content" id="">
            <div class="table-responsive">
              <table class="table table-striped table-bordered table-hover w-100" id='pro_id'>
                <thead>
                  <tr class="bg-dark">
                    <th id="prj_dpr.id" class="text-center sorting">Sl.No</th>
                    <th id="prj_dpr.id" class="text-center sorting">Consumption Date</th>
                    <th id="mstr_emp.fullname" class="text-center sorting">Consumption By</th>
                    <th id="prj_dpr.id" class="text-center sorting">DPR Reference NO</th>
                    <th id="prj_dpr.id" class="text-center sorting">WP Reference NO</th>
                    <th id="prj_project.pname" class="text-center sorting">Project Name</th>
                    <th id="prj_subproject.spname" class="text-center sorting">SubProject Name</th>
                    <th id="prj_state.sname" class="text-center sorting">State</th>
                    <th id="prj_district.distname" class="text-center sorting">District</th>
                    <th id="prj_block.blockname" class="text-center sorting">Block</th>
                    <th id="prj_gpanchayat.gpname" class="text-center sorting">Grampanchayat</th>
                    <th id="prj_village.villagename" class="text-center sorting">Villge</th>
                    <th id="prj_dpr_subwork.habitat" class="text-center sorting">Habitat</th>
                    <th id="prj_dpr.id" class="text-center sorting">JobOrder No</th>
                    <th id="prj_vendor.vendor_name" class="text-center sorting">Vendor Name</th>
                    <th id="prj_material.material_name" class="text-center sorting">Material Name</th>
                    <th id="prj_dpr.id" class="text-center sorting">UOM</th>
                    <th id="prj_dpr.id" class="text-center sorting">Used Quantity</th>
                    <th id="prj_dpr.id" class="text-center sorting">Damaged Quantity</th>
                    <th id="prj_dpr.id" class="text-center sorting">Theft Quantity</th>
                    <th id="prj_dpr.id" class="text-center sorting">LPP</th>
                    <th id="prj_dpr.id" class="text-center sorting">Total Amount</th>
                    <input type="hidden" id="col" name="col" value="">
                    <input type="hidden" id="ord" name="ord" value="desc">
                  </tr>
                </thead>
                <tbody>
              </table>
            </div>

            <!-- /.table-responsive -->
          </div>
          <div id="rows_count"></div>
          <!-- /.panel-body -->
        </div>
        <!-- /.panel -->
      </div>
      <!-- //Body Ends Here -->
    </div>
    <!-- /.row -->
  </section>
</div>

<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
  $('#fdate,#tdate').datetimepicker({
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
    let th = $('#pro_id th').map(function() {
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
          $('#pro_id td, #pro_id th').show();
          $('.table_column_filter .toggles :checkbox').prop('checked', true);
        } else {
          $('#pro_id td, #pro_id th').hide();
          $('.table_column_filter .toggles :checkbox').prop('checked', false);
        }
        $('#pro_id td, #pro_id th').toggle(status);
      } else {
        $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
      }
    }
    $form.on('change', toggleColumn);

  });
  $(".table_filtericon").click("on", function() {
    $(".table_column_filter").toggleClass("open");
  });
</script>

<script>
  $('#pro_id th.sorting').on("click", function() {
    var col = $('#col').val();
    var ord = $('#ord').val();
    if (col == "") {
      // Reset sorting classes for all headers
      $('#pro_id th').removeClass('desc asc');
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
        $('#pro_id th').removeClass('desc asc');
        // Add descending class to the clicked header
        $(this).addClass('desc');
        // Set column and order values
        var col = $(this).attr("id");
        var ord = "desc";
        $('#col').val(col);
        $('#ord').val(ord);
      } else {
        // Reset sorting classes for all headers
        $('#pro_id th').removeClass('desc asc');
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
    // var creator = $('#creator').val();
    var vendor_name = $('#vendor_name').val();
    var material_name = $('#material_name').val();
    var project = $('#pct_id').val();
    var subproject = $('#subpct_id').val();
    var state_name = $('#state_name').val();
    var dist_name = $('#dist_name').val();
    var habitat_name = $('#habitat_name').val();
    var job_id = $('#job_id').val();
    var block_name = $('#block_name').val();
    var gpname = $('#gpname').val();
    var vg_name = $('#vg_name').val();
    var created_by = $('#created_id').val();
    var search_input_all = $('#search_input_all').val();
    // var sts = $('#sts').val();
    var col = $('#col').val();
    var ord = $('#ord').val();
    var tab_listdata = "<?php if (isset($_GET['tab_list'])) {
                          echo $val_tab_list;
                        } else {
                          echo '';
                        } ?>";

    var from_dt = $('#fdate').val().replace(/-/g, '/');
    if (from_dt) {
      var parts = from_dt.split('/');
      from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
    }
    var to_dt = $('#tdate').val().replace(/-/g, '/');
    if (to_dt) {
      var parts = to_dt.split('/');
      to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
    }
    $.ajax({
      url: "dpr_consumption_ajax.php",
      method: "POST",
      data: {
        action: "consumption_report",
        page: current,
        limit: limit,
        start: start,
        // creator: creator,
        vendor_name: vendor_name,
        material_name: material_name,
        project: project,
        subproject: subproject,
        state_name: state_name,
        dist_name: dist_name,
        habitat_name: habitat_name,
        job_id: job_id,
        block_name: block_name,
        gpname: gpname,
        vg_name: vg_name,
        created_by: created_by,
        search_input_all: search_input_all,
        // sts :sts,
        col: col,
        ord: ord,
        from_dt: from_dt,
        to_dt: to_dt,
        tab_listdata: tab_listdata,

      },
       beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },
      success: function(data) {
        console.log();
        var obj = jQuery.parseJSON(data);
        $('#pro_id tbody').html(obj['tbl']);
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
    $('#pro_id th').addClass('sorting');

  });
</script>

<script>
  // Success message
  <?php if (isset($_SESSION['msg'])): ?>
    swal({
      title: "Success",
      text: "<?php echo $_SESSION['msg']; ?>",
      icon: "success",
      button: "OK",
    }).then(() => {
      <?php unset($_SESSION['msg']); ?>
    });
  <?php endif; ?>

  // Error message
  <?php if (isset($_SESSION['existmsg'])): ?>
    swal({
      title: "Error",
      text: "<?php echo $_SESSION['existmsg']; ?>",
      icon: "error",
      button: "OK",
    }).then(() => {
      <?php unset($_SESSION['existmsg']); ?>
    });
  <?php endif; ?>
</script>

<script>
  function download_excelpdf(option) {
    // var creator = $('#creator').val();
    var vendor_name = $('#vendor_name').val();
    var material_name = $('#material_name').val();
    var project = $('#pct_id').val();
    var subproject = $('#subpct_id').val();
    var state_name = $('#state_name').val();
    var dist_name = $('#dist_name').val();
    var habitat_name = $('#habitat_name').val();
    var job_id = $('#job_id').val();
    var block_name = $('#block_name').val();
    var gpname = $('#gpname').val();
    var vg_name = $('#vg_name').val()
    var search_input_all = $('#search_input_all').val();
    // var sts = $('#sts').val();
    var col = $('#col').val();
    var ord = $('#ord').val();
    var tab_listdata = "<?php if (isset($_GET['tab_list'])) {
                          echo $val_tab_list;
                        } else {
                          echo '';
                        } ?>";

    var from_dt = $('#fdate').val().replace(/-/g, '/');
    if (from_dt) {
      var parts = from_dt.split('/');
      from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
    }
    var to_dt = $('#tdate').val().replace(/-/g, '/');
    if (to_dt) {
      var parts = to_dt.split('/');
      to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
    }
    if (option == 1) {
      var consumption_report = 'consumption_report';
      window.location.replace("dpr_consumption_pdf.php?action=" + consumption_report + "&vendor_name=" + vendor_name + "&material_name=" + material_name + "&project=" + project + "&subproject=" + subproject + "&state_name=" + state_name + "&dist_name=" + dist_name + "&habitat_name=" + habitat_name + "&job_id=" + job_id + "&block_name=" + block_name + "&gpname=" + gpname + "&vg_name=" + vg_name + "&material_name=" + material_name + "&search_input_all=" + search_input_all + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&tab_listdata=" + tab_listdata);
    }
    if (option == 2) {
      var consumption_report = 'consumption_report';
      window.location.replace("dpr_consumption_excel.php?action=" + consumption_report + "&vendor_name=" + vendor_name + "&material_name=" + material_name + "&project=" + project + "&subproject=" + subproject + "&state_name=" + state_name + "&dist_name=" + dist_name + "&habitat_name=" + habitat_name + "&job_id=" + job_id + "&block_name=" + block_name + "&gpname=" + gpname + "&vg_name=" + vg_name + "&material_name=" + material_name + "&search_input_all=" + search_input_all + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&tab_listdata=" + tab_listdata);
    }

  }
</script>