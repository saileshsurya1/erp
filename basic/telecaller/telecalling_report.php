<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once '../new_header.php' ?>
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

  /* #listing_tableID th,
    #listing_tableID td {
        display: none;
    } */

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
</style>
<div id="page-wrapper">
  <section class="top-sec animatePageIn" id="pageContent">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
        <div class="panel tabbed-panel panel-info">
          <div class="panel-heading clearfix p-0">
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
              <ul class="nav nav-tabs">
                <!-- <li class="active"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true">Request</a></li>
                              <li class=""><a href="#listing_reqtab2" data-toggle="tab" aria-expanded="false">Revise</a></li>
                              <li class=""><a href="#tab-info-3" data-toggle="tab" aria-expanded="false">Approval</a></li>
                              <li class=""><a href="#tab-info-4" data-toggle="tab" aria-expanded="false">Price list</a></li>
                           </ul>-->
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
              <h5 class="fw-bolder m-0 pt-1 text-center">Telecalling Report</h5>
              <marquee>
                <p class="mb-0 text-danger">Telecalling Report</p>
              </marquee>
            </div>
            <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
              <div class="list_icon text-right mr-1">
                <!--<a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>-->
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel_selected()" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" id="excelbtn" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                <!--<a href="new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>-->
              </div>
            </div>
          </div>
          <div class="panel-body p-0">
            <div class="tab-content">
              <div class="tab-pane fade active in" id="listing_reqtab">
                <div class="panel-heading">
                  <div class="row">
                    <form class="" name="search" method="get" action="">
                      <div class="form-row">
                        <div class="col-lg-2">
                          <select name="yearpicker" class="form-control select2" id="yearpicker" onchange="load_data()">
                            <option value="">---Select Year---</option>
                          </select>
                        </div>
                        <div class="col-lg-2">
                          <select name="project" class="form-control select2" id="project" onchange="load_data()">
                            <option value="">---Select Project---</option>
                            <?php
                            $project = mysqli_query($con, "SELECT * FROM prj_project WHERE status='1'");
                            while($res_project = mysqli_fetch_object($project)) {
                            ?>
                            <option value="<?php echo $res_project->id; ?>"><?php echo $res_project->pname; ?></option>
                            <?php } ?>
                          </select>
                        </div>
                        <div class="col-lg-2">
                          <select name="subproject" class="form-control select2 subproject" id="subproject" onchange="load_data()">
                              <option value="">---Select Sub-project---</option>
                          </select>
                        </div>
                        <div class="col-lg-2">
                          <select name="state" class="form-control select2" id="state" onchange="load_data()">
                            <option value="">---Select State---</option>
                            <?php
                                $state = mysqli_query($con, "SELECT * FROM prj_state WHERE status='1'");
                                while($res_state = mysqli_fetch_object($state)) {
                            ?>
                                <option value="<?php echo $res_state->id; ?>"><?php echo $res_state->sname; ?></option>
                            <?php } ?>
                          </select>
                        </div>
                        <div class="col-lg-2">
                          <select name="dist" class="form-control select2 dist" id="dist" onchange="load_data()">
                            <option value="">---Select Dist---</option>
                          </select>
                        </div>
                        <div class="col-lg-2">
                          <select name="block" class="form-control select2 block" id="block" onchange="load_data()">
                            <option value="">---Select Block---</option>
                          </select>
                        </div>
                        <div class="col-lg-2 mt-2">
                          <select name="panchayat" class="form-control select2 panchayat" id="panchayat" onchange="load_data()">
                            <option value="">---Select Panchayat---</option>
                          </select>
                        </div>
                        <div class="col-lg-2 mt-2">
                          <select name="village" class="form-control select2 village" id="village" onchange="load_data()">
                            <option value="">---Select Village---</option>
                          </select>
                        </div>
                        
                        <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                          <div class="text-center">
                            <a class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                          </div>
                        </div>
                        <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6 mt-2">
                          <div class="num_rows">
                            <!--Show Numbers Of Rows -->
                            <select class="form-control" name="state" id="maxRows" onclick="load_data()">
                              <option value="10" <?php if ($_SESSION['maxRow'] == '10') {
                                                    echo "selected";
                                                  } ?>>10</option>
                              <option value="25" <?php if ($_SESSION['maxRow'] == '25') {
                                                    echo "selected";
                                                  } ?>>25</option>
                              <option value="50" <?php if ($_SESSION['maxRow'] == '50') {
                                                    echo "selected";
                                                  } ?>>50</option>
                              <option value="100" <?php if ($_SESSION['maxRow'] == '100') {
                                                    echo "selected";
                                                  } ?>>100</option>
                              <option value="200" <?php if ($_SESSION['maxRow'] == '200') {
                                                    echo "selected";
                                                  } ?>>200</option>
                              <option value="5000" <?php if ($_SESSION['maxRow'] == '5000') {
                                                      echo "selected";
                                                    } ?>>Show ALL Rows</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6 mt-2">
                          <div class="form-group input-group">
                            <input type="text" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                            <span class="input-group-btn">
                              <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                              </button>
                            </span>
                          </div>
                        </div>
                        <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6 mt-2">
                          <div class="dropdown">
                            <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                <div class="table-responsive">
                  <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                    <thead class="bg-dark">
                      <tr>
                        <th class="sorting" style="width: 40px;">SN</th>
                        <th class="text-center sorting">Project</th>
                        <th class="text-center sorting">Sub-Project</th>
                        <th class="text-center sorting">Dist</th>
                        <th class="text-center sorting">Block</th>
                        <th class="text-center sorting">Panchayat</th>
                        <th class="text-center sorting">Village</th>
                        <th class="text-center sorting">Ward</th>
                        <th class="text-center sorting">Total</th>
                        <th class="text-center sorting">Jan</th>
                        <th class="text-center sorting">Feb</th>
                        <th class="text-center sorting">Mar</th>
                        <th class="text-center sorting">Apr</th>
                        <th class="text-center sorting">May</th>
                        <th class="text-center sorting">Jun</th>
                        <th class="text-center sorting">Jul</th>
                        <th class="text-center sorting">Aug</th>
                        <th class="text-center sorting">Sep</th>
                        <th class="text-center sorting">Oct</th>
                        <th class="text-center sorting">Nov</th>
                        <th class="text-center sorting">Dec</th>
                      </tr>
                    </thead>
                    <tbody id="all_data">
                      <?php
                           //$res = "SELECT p.pname,s.spname,st.sname,d.distname,b.blockname,g.gpname,v.villagename,h.habitatname,z.follow_up_date,z.status_update,z.ben_id,z.project_id as projectId,z.sub_project_id as subprojectId,x.habi_id FROM main_project_flow_ben_history as z  LEFT JOIN main_ben_project_subject_wish as x ON z.ben_id = x.id LEFT JOIN prj_project as p ON x.project_id = p.id LEFT JOIN prj_subproject as s ON x.sub_project_id = s.id LEFT JOIN prj_state as st ON x.state_id = st.id LEFT JOIN prj_district as d ON x.dist_id = d.id LEFT JOIN prj_block as b ON x.block_id = b.id LEFT JOIN prj_gpanchayat as g ON x.gp_id = g.id LEFT JOIN prj_village as v ON x.vill_id = v.id LEFT JOIN prj_habitat as h ON x.habi_id = h.id WHERE z.status_update != '1' GROUP BY z.project_id,z.sub_project_id,z.ben_id";
                            $res = "SELECT x.*,p.pname,s.spname,st.sname,d.distname,b.blockname,g.gpname,v.villagename,x.habitatname,x.raise_unit FROM main_prj_add as x LEFT JOIN prj_project as p ON x.project_id = p.id LEFT JOIN prj_subproject as s ON x.subprj_id = s.id LEFT JOIN prj_state as st ON x.sid = st.id LEFT JOIN prj_district as d ON x.did = d.id LEFT JOIN prj_block as b ON x.bid = b.id LEFT JOIN prj_gpanchayat as g ON x.gid = g.id LEFT JOIN prj_village as v ON x.vid = v.id WHERE x.status='1'";
                      $res2 = "SELECT x.*,pp.pname,s.spname,dist.distname,b.blockname,g.gpname,x.habitat,x.unit_no,p.project,p.sub_project FROM main_prj_details as x LEFT JOIN main_prj as p ON p.id=x.p_id LEFT JOIN prj_project as pp ON p.project=pp.id LEFT JOIN prj_subproject as s ON p.sub_project=s.id LEFT JOIN prj_district as dist ON x.dist=dist.id LEFT JOIN prj_block as b ON x.block=b.id LEFT JOIN prj_gpanchayat as g ON x.gp=g.id WHERE x.status='1'";
                       ?>
                    </tbody>
                  </table>
                  <div id="rows_count"></div>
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
<?php require_once('../new_footer.php'); ?>

<script>
  $(function() {
    $('[data-toggle="tooltip"]').tooltip()
  });


  // Table column filter dynamic 
  $(document).ready(function() {
    //GET ALL COLUMN NAMES
    let th = $('#listing_tableID th').map(function() {
      return $(this).text();
    }).get();
    // APPEND COLUMN NAMES TO FILTER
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

  $(document).on('click', function(e) {
    $(".table_column_filter").removeClass("open");
  });
  
  $(document).ready(function() {
    for (i = new Date().getFullYear(); i > 2002; i--) {
      $('#yearpicker').append($('<option />').val(i).html(i));
    }
  });

$("#project").on('change', function () {
    var project = $("#project").val();
    $.ajax({
        url:"telecalling_report_pagination.php",
        method:"POST",                   
        data:{project:project,getproject:'getproject'},                    
        success:function(data) {
            console.log(data);
            $(".subproject").html(data);
        }
    })
});
$("#state").on('change', function () {
    var state = $("#state").val();
    $.ajax({
        url:"telecalling_report_pagination.php",
        method:"POST",                   
        data:{state:state,getstate:'getstate'},                    
        success:function(data) {
            console.log(data);
            $(".dist").html(data);
        }
    })
});
$("#dist").on('change', function () {
    var state = $("#state").val();
    var dist = $("#dist").val();
    $.ajax({
        url:"telecalling_report_pagination.php",
        method:"POST",                   
        data:{state:state,dist:dist,getdist:'getdist'},                    
        success:function(data) {
            console.log(data);
            $(".block").html(data);
        }
    })
});
$("#block").on('change', function () {
    var state = $("#state").val();
    var dist = $("#dist").val();
    var block = $("#block").val();
    $.ajax({
        url:"telecalling_report_pagination.php",
        method:"POST",                   
        data:{state:state,dist:dist,block:block,getpanchayat:'getpanchayat'},                    
        success:function(data) {
            console.log(data);
            $(".panchayat").html(data);
        }
    })
});
$("#panchayat").on('change', function () {
    var state = $("#state").val();
    var dist = $("#dist").val();
    var block = $("#block").val();
    var panchayat = $("#panchayat").val();
    $.ajax({
        url:"telecalling_report_pagination.php",
        method:"POST",                   
        data:{state:state,dist:dist,block:block,panchayat:panchayat,getvillage:'getvillage'},                    
        success:function(data) {
            console.log(data);
            $(".village").html(data);
        }
    })
});

///////////////////////////////////////////////////////////////////////
function load_data(current, start) {
             //alert('fghj');
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var year = $('#yearpicker').val();
        var project = $('#project').val();
        var subproject = $('#subproject').val();
        var state = $('#state').val();
        var dist = $('#dist').val();
        var block = $('#block').val();
        var panchayat = $('#panchayat').val();
        var village = $('#village').val();
        var limit = $('#maxRows').val();
        var pgNo = current;
        var wherecon = "";
        var wherecon2 = "";
        
        if (project != '') {
          wherecon += " AND x.project_id ='" + project + "' ";
          wherecon2 += " AND p.project ='" + project + "' ";
        }
        if (subproject != '') {
          wherecon += " AND x.subprj_id ='" + subproject + "' ";
          wherecon2 += " AND p.sub_project ='" + subproject + "' ";
        }
        if (state != '') {
          wherecon += " AND x.sid ='" + state + "' ";
        }
        if (dist != '') {
          wherecon += " AND x.did ='" + dist + "' ";
          wherecon2 += " AND x.dist ='" + dist + "' ";
        }
        if (block != '') {
          wherecon += " AND x.bid ='" + block + "' ";
          wherecon2 += " AND x.block ='" + block + "' ";
        }
        if (panchayat != '') {
          wherecon += " AND x.gid ='" + panchayat + "' ";
          wherecon2 += " AND x.gp ='" + panchayat + "' ";
        }
        if (village != '') {
          wherecon += " AND x.vid ='" + village + "' ";
        }
        

        var limit = $('#maxRows').val();
        var pgNo = current;

        var orderby = " ORDER BY x.id ASC";
        var query = "<?php echo $res; ?>";
        var query2 = "<?php echo $res2; ?>";
        query += wherecon;
        query += orderby;
        query2 += wherecon2;
        //alert(query);
        $.ajax({
            url:"telecalling_report_pagination.php",
            method:"POST",                   
            data:{query:query,query2:query2,page:pgNo,limit:limit,pageName:'telecalling_report',start:start,year:year},
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },                    
            success:function(data)
            {
                console.log(data);
                var obj = jQuery.parseJSON(data);
                $('#all_data').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        })
    }
////////////////////////////////////////////////////////////////////////////////
  function navPage(current) {
    $('li.page-item').removeClass('active');
    $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
    load_data(current);
  }
  $(document).ready(function() {
    load_data();
  });

   // All Table search script
   function FilterkeyWord_all_table() {
    // Count td if you want to search on all table instead of specific column
    var count = $('table').children('tbody').children('tr:first-child').children('td').length;
    // Declare variables
    var input, filter, table, tr, td, i;
    input = document.getElementById("search_input_all");
    var input_value = document.getElementById("search_input_all").value;
    filter = input.value.toLowerCase();
    if (input_value != '') {
      var table = document.getElementById("listing_tableID");
      var tr = table.getElementsByTagName("tr");
      // Loop through all table rows, and hide those who don't match the search query
      for (i = 1; i < tr.length; i++) {
        var flag = 0;
        for (j = 0; j < count; j++) {
          td = tr[i].getElementsByTagName("td")[j];
          if (td) {
            var td_text = td.innerHTML;
            if (td.innerHTML.toLowerCase().indexOf(filter) > -1) {
              //var td_text = td.innerHTML;  
              //td.innerHTML = 'shaban';
              flag = 1;
            } else {
              //DO NOTHING
            }
          }
        }
        if (flag == 1) {
          tr[i].style.display = "";
        } else {
          tr[i].style.display = "none";
        }
      }
    } else {
      //RESET TABLE
      $('#maxRows').trigger('change');
    }
  }

  // Sorting data
  $('.sorting').click(function() {
    var table = $(this).parents('table').eq(0)
    console.log(table);
    var rows = table.find('tr:gt(0)').toArray().sort(comparer($(this).index()))
    this.asc = !this.asc
    if (!this.asc) {
      rows = rows.reverse()
    }
    for (var i = 0; i < rows.length; i++) {
      table.append(rows[i])
    }
  })

  function comparer(index) {
    return function(a, b) {
      var valA = getCellValue(a, index),
        valB = getCellValue(b, index)
      return $.isNumeric(valA) && $.isNumeric(valB) ?
        valA - valB : valA.localeCompare(valB)
    }
  }

  function getCellValue(row, index) {
    return $(row).children('td').eq(index).html()
  }
  $('#excelbtn').click(function(){
        $("#listing_tableID").table2excel({
            exclude: ".oprtn",
            name: "Data",
            filename: "telecalling_report_excel",
        });
    });
  function downloadexcel_selected() {
        var year = $('#yearpicker').val();
        var project = $('#project').val();
        var subproject = $('#subproject').val();
        var state = $('#state').val();
        var dist = $('#dist').val();
        var block = $('#block').val();
        var panchayat = $('#panchayat').val();
        var village = $('#village').val();
        var query = '1';
    window.location.replace("<?php echo SITE_URL; ?>/basic/telecaller/telecalling_excel.php?year=" + year+ "&query=" + query+ "&project=" + project+ "&subproject=" + subproject+ "&state=" + state+ "&dist=" + dist+ "&block=" + block+ "&panchayat=" + panchayat+ "&village=" + village );
      }
</script>