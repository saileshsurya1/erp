<?php 
      require_once('../../auth.php');
      require_once('../../config.php');
       date_default_timezone_set("Asia/Kolkata"); 
      require_once('../../new_header.php');
 ?>
 <?php 
     $getdetails = mysqli_query($con, "SELECT * FROM hr_attendance_mstr WHERE id = '".$_GET['id']."'");
    $res_getdetails = mysqli_fetch_object($getdetails);
    $monthyear = date('Y-m', strtotime($res_getdetails->pdate));
    $monthyear1 = date('F-Y', strtotime($res_getdetails->pdate));
    $getEmpname = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '".$res_getdetails->mstr_emp_id."'");
    $res_getEmpname = mysqli_fetch_object($getEmpname);
  ?>  
   <style type="text/css">
        #listing_tableID thead{
          position: sticky;
          top: 0px;
        }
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
      .table_column_filter{
      right: 0;
      padding: 0;
      box-shadow: unset;
      border: unset;
      top: 60px;
      position: absolute;
      z-index: 9999;
      display: none;
      }
      .table_column_filter.open{
      display:block;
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
      position:relative;
      display:inline-block;
      }
      .dropdown-filter-icon:hover {
      cursor:pointer;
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
      box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
      z-index: 1;
      padding-bottom:5px;
      padding-top:5px;
      padding-right:5px;
      padding-left:5px;
      top: 26px;
      }
      .dropdown-filter-content div {
      margin-top:5px;
      margin-left:5px;
      margin-right:5px;
      margin-bottom:5px;
      }
      .dropdown-filter-content div.dropdown-filter-search {
      margin-bottom:10px;
      margin-top:10px;
      }
      .dropdown-filter-content div.dropdown-filter-sort {
      padding-top:5px;
      padding-bottom:5px;
      }
      .dropdown-filter-content div.dropdown-filter-sort:hover {
      background-color:#e1e5e7;
      cursor:pointer;
      }
      .dropdown-filter-content div.dropdown-filter-sort span {
      margin-right:5px;
      margin-left:5px;
      margin-top:5px;
      margin-bottom:5px;
      color:#000000;
      }
      .pagination > li {
      float:left;
      list-style-type: none;
      cursor: pointer;
      }
      @media (min-width: 320px) and (max-width: 480px){
      #listing_tableID thead{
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
      .yranimate {
      background-color: white;
      animation-name: example;
      animation-duration: 2s;
      }
     #tab-info-1 .table-responsive {
        overflow-x: auto;
      }

   </style>
   <div id="page-wrapper">
      <section class="top-sec" id="pageContent">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                        
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder m-0 pt-1 text-center">Manual Punching List</h5>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                        <div class="list_icon text-right mr-1">
                           <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type']?>">
                           <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                          <!--  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexcel_all_selected()" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a> -->
                           <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" onclick="downloadexcel_selected()" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                           <a href="hr_topmanual_punchers.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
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
                                       <div class="col-lg-4 col-md-4 col-sm-3 col-xs-6">
                                          <div class="form-group">
                                             <div class="strtdate"><b style="font-size:12px;">NAME :</b><b class="text-danger" style="font-size:15px;"><?php echo $res_getEmpname->fullname; ?></b>
                                            </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-4 col-sm-3 col-xs-6">
                                          <div class="form-group">
                                             <div class="strtdate"><b style="font-size:12px;">YEAR/MONTH :</b><b class="text-danger" style="font-size:15px;"><?php echo $monthyear1 ?></b>
                                            </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                          <div class="pull-right">
                                             <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                             <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                             <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                             </span>
                                             <div class="table_column_filter">
                                                <div class="toggles">
                                                   <label>
                                                   <input type="checkbox" value="all" >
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
                                       <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                          <thead class="bg-dark">
                                             <tr>
                                                <th id="id" class="text-center sorting">SL.NO</th>
                                                <th id="c_on" class="text-center sorting">RAISED DATE</th>
                                                <th id="app_d" class="text-center sorting">APPLIED DATE</th>
                                                <th id="typ" class="text-center sorting">TYPE</th>
                                                <th id="act" class="text-center sorting">ACTION</th>
                                             </tr>
                                          </thead>
                                          <tbody id="all_data">
                                            <?php 

                                            $res= "SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id = '".$res_getdetails->mstr_emp_id."' AND DATE_FORMAT(pdate,'%Y-%m') = '$monthyear' AND (`in_status`='2' OR `out_status`='2')";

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
            </div>
         </div>
      </section>
   </div>
   <!-- /#page-wrapper -->
 <?php require_once('../../new_footer.php'); ?>
   <script>
              //tooltip mouseover PDF / xsl
              $(function () {
                 $('[data-toggle="tooltip"]').tooltip()
              });
              // Table column filter dynamic 
              $(document).ready(function () {
                //GET ALL COLUMN NAMES
                let th = $('#listing_tableID th').map(function () {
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
                    if (status){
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
              
              $(".table_filtericon").click("on", function(){
                  $(".table_column_filter").toggleClass("open");
              });
              $(document).on('click',function(e){
                  // $(".table_column_filter").removeClass("open");
              });     
  </script>
   <script type="text/javascript">

      function downloadexcel_selected() {
        var query = "<?php echo $res; ?>";
        var name = "<?php echo $res_getEmpname->fullname; ?>";
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/top_punchers/download_manualpunch_excel.php?query="+ query+ "&name=" + name);
      }

      function downloadexcel_all_selected() {
        var query = "<?php echo $res; ?>";
        var name = "<?php echo $res_getEmpname->fullname; ?>";
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/top_punchers/download_manualpunch_excel.php?query="+ query+ "&name=" + name);
      }

      function downloadpdf() {
        var query = "<?php echo $res; ?>";
        var name = "<?php echo $res_getEmpname->fullname; ?>";
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/top_punchers/download_manualpunch_pdf.php?query="+ query+ "&name=" + name);
      }
      
   </script>
   
 <script>
    function load_data(current, start) {
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var query = "<?php echo $res; ?>";
        var pg_type = "all";
     

        var limit = 10;
        var pgNo = current;
        var tab_ID = "all";

        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
            if (ascsortfield) {
                sortby = " ASC";
                field = ascsortfield;
            } else if (descsortfield) {
                sortby = " DESC";
                field = descsortfield;
            } else {
                sortby = " ORDER BY pdate DESC ";
            }

            if (field == 'c_on') {
                query += " ORDER BY pdate";
            }
            if (field == 'app_d') {
                query += " ORDER BY mout_entry_time";
            }
            // if (field == 'typ') {
            //     query += " ORDER BY x.`loc_type`";
            // }
            if (field == 'id' || field == 'act' || field == 'typ') {
                query += " ORDER BY id ";
            }
        query += sortby;
        

        $.ajax({
            url: "get_table_data.php",
            method: "POST",
            data: {query: query, page: pgNo, limit: limit, pageName: 'manualinout', tab_ID: tab_ID, start: start, pg_type: pg_type},
            beforeSend: function () {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function (data) {
                var obj = jQuery.parseJSON(data);
                $('#all_data').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        });
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function () {
        load_data();
        $('#listing_tableID th').addClass('sorting');
    });
    $('#listing_tableID th').on("click", function () {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
</script>

   
   






