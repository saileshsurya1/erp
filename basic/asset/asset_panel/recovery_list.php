<?php 
   require_once('../../auth.php');
   require_once('../../config.php'); 
   include('../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   include_once('../../approvalmatrixfunction.php');
   require_once '../../new_header.php';
?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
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
    .click{
      cursor: pointer;
      user-select: none;
      z-index: 1;
    }
    @media (min-width: 320px) and (max-width: 767px){
        #listing_tableID thead{
        position: sticky;
        top: 0px;
        z-index: 999;
        background: #f9f9f9;
       }
    }
    #tab-info-1 .table-responsive {
    overflow-x: unset;
   }
  #data_Tbl thead{
    position: sticky;
    top: 50px;
    z-index: 999;
    background: #f9f9f9;
}
</style>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 pull-left px-2">
                     <ul class="nav nav-tabs" id="tab">
                        <?php
                        $recov_type = isset($_GET['recov_type']) ? $_GET['recov_type'] : 'all'; // Default to 'all' if not set
                           $result = mysqli_query($con,"SELECT x.*,y.*,z.fullname From aset_stock_entry x,aset_recovery y, mstr_emp z WHERE x.auto_serial = y.asset_no  AND y.recovered_from = z.id ORDER BY y.id DESC");
                           
                             $total_results = mysqli_num_rows($result);
                              ?>
                        <li class="<?php echo ($recov_type == 'all') ? 'active' : ''; ?>" >
                           <a href="recovery_list.php" onclick="getPagination('10')" aria-expanded="true">All <span class="badge"><?php echo $total_results; ?></span></a>
                        </li>
                        <?php
                           $result = mysqli_query($con,"SELECT x.*,y.*,z.fullname From aset_stock_entry x,aset_recovery y, mstr_emp z WHERE x.auto_serial = y.asset_no AND y.recovered_from = z.id AND y.appr_status = 1");
                           $total_results = mysqli_num_rows($result);
                           ?>
                        <li class="<?php echo ($recov_type == 'approve') ? 'active' : ''; ?>"><a href="recovery_list.php?recov_type=approve" onclick="getPagination('1')" aria-expanded="false">Approve<span class="badge"><?php echo $total_results; ?></span></a></li>
                        <?php
                           $result = mysqli_query($con,"SELECT x.*,y.*,z.fullname From aset_stock_entry x,aset_recovery y, mstr_emp z WHERE x.auto_serial = y.asset_no AND y.recovered_from = z.id AND y.appr_status = 6");
                           $total_results = mysqli_num_rows($result);
                           ?>
                        <li class="<?php echo ($recov_type == 'reject') ? 'active' : ''; ?>"><a href="recovery_list.php?recov_type=reject" onclick="getPagination('6')" aria-expanded="false">Rejected<span class="badge"><?php echo $total_results; ?></span></a></li>
                       
                     </ul>
                  </div>
                  <div class="col-lg-4 col-md-3 col-sm-3 col-xs-12">
                     <h4 class="fw-bolder m-0 pt-1 text-center">Recovered Items</h4>
                  </div>
                  <div class=" col-lg-4 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <input type="hidden" name="recov_type" id="recov_type" value="<?php echo $_GET['recov_type']?>">
                        <input type="hidden" id="tabValue" value="">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <!-- <a class="btn btn-social-icon" data-toggle="tooltip" id="excelbtn" data-placement="top" title="Download Excel" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                        <a href="recovery_entry.php" class="btn btn-primary btn-xs fw-bolder">Recovery</a>
                        <!-- <a href="new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a> -->
                     </div>
                  </div>
               </div>
               <div class="panel-body p-0">
                  <div class="tab-content">
                     <div class="panel-heading">
                        <div class="row">
                           <form class="" name="search" method="get" action="">
                              <div class="form-row">
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group date">
                                          <input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date" >
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>

                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group date">
                                          <input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date" onblur="load_data('',0)">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>

                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <form name="text_search" method="GET">                    
                                    <div class="col-lg-6 col-md-6 px-2 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                       <select  name="select_search" class="form-control select2"  id="select_search" onchange="getPic()" onblur="load_data('',0)">
                                              <option value>--select by search--</option>
                                              <option value="1">Asset no.</option>
                                              <option value = "2">Recovery Date</option>
                                              <option value = "3">Present Location</option>
                                              <option value = "4">Asset Name</option>
                                              <option value = "5">Recovered From</option>
                                              <option value="6">Quality</option>
                                              <option value="7">Reason</option>
                                              <option value="8">Status</option>
                                       </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 px-2 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <select name='spname' class="form-control get-result select2"  id="spname" autocomplete="off" class="w-100" onchange="load_data()">
                                          <option value="">Select</option>
                                          </select>
                                          <div class="input-group date">
                                             <input type="text" name="pname" id="pname" class="form-control hidesection" placeholder="Select Date" onblur="load_data()">
                                             <span class="input-group-addon hidesection">
                                                <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                             </span>
                                          </div>
                                       </div>
                                    </div>
                                 </form>
                           </div>
                          
                              <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                 <div class="input-group mb-1 custom-search-form">
                                   <input type="text" class="form-control" id="search_input_all" onkeyup="load_data()" placeholder="Search...">
                                   <span class="input-group-btn">
                                     <button class="btn btn-primary" type="button">
                                         <i class="fa fa-search"></i>
                                     </button>
                                   </span>
                                 </div>
                              </div>
                               <div class="col-lg-1 col-md-4 col-sm-3 col-xs-12">
                              <div class="form-group mb-1">
                                 <div class="num_rows">
                                    <!--Show Numbers Of Rows -->
                                    <select class="form-control" name="state" id="maxRows" onclick="load_data()">
                                    <option value="10" >10</option>
                                    <option value="25" >25</option>
                                    <option value="50" >50</option>
                                    <option value="100" >100</option>
                                    <option value="200" >200</option>
                                    <option value="5000" >Show ALL Rows</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                              <div class="col-lg-12 col-md-4 col-sm-12 col-xs-12">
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
                              <table class="table table-striped table-bordered w-100" id="listing_tableID">
                                 <thead class="bg-dark">
                                    <tr>
                                       <th id="id" class="sorting">Slno</th>
                                       <th id="ass" class="text-center sorting">Asset No</th>
                                       <th id="rec" class="text-center sorting">Recovery Date</th>
                                       <th id="loc" class="text-center sorting">Present Location</th>
                                       <th id="assn" class="text-center sorting">Asset Name</th>
                                       <th id="recf" class="text-center sorting">Recovered From</th>
                                       <th id="qua" class="text-center sorting">Quality</th>
                                       <th id="rea" class="text-center sorting">Reason</th>
                                       <th id="stat" class="text-center sorting">Staus</th>
                                       <th id="pend" class="text-center sorting">Pending with</th>
                                       <th id="act" class="text-center sorting">Operation</th>
                                    </tr>
                                 </thead>
                                 <tbody id="all_data">
                                 <?php 
                                    if ($_GET['recov_type'] == 'approve') {

                                            $res= "SELECT x.*,y.*,z.fullname From aset_stock_entry x,aset_recovery y, mstr_emp z WHERE x.auto_serial = y.asset_no AND y.recovered_from = z.id AND y.appr_status = 1 ";
                                        }else if ($_GET['recov_type'] == 'reject') {

                                            $res= "SELECT x.*,y.*,z.fullname From aset_stock_entry x,aset_recovery y, mstr_emp z WHERE x.auto_serial = y.asset_no AND y.recovered_from = z.id AND y.appr_status = 6 ";
                                        }else{
                                            $res= "SELECT x.*,y.*,z.fullname From aset_stock_entry x,aset_recovery y, mstr_emp z WHERE x.auto_serial = y.asset_no  AND y.recovered_from = z.id ";
                                        }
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
   $(function() {
       $('[data-toggle="tooltip"]').tooltip()
   });
   
   
   // Table column filter dynamic 
   $(document).ready(function () {
       //alert("hi");
       //getPagination('1');
       // intValue = '1';
       // getPagination(intValue);
    //$('.hidesection').hide();
    //$('.get-result').hide();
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
   
   $( document ).ready(function() {
    var Recovtype = getParameterByName('recov_type') || 'all';
    var intValue = getTabValueByRecovtype(Recovtype);
    
    getPagination(intValue);

   function getPagination(intValue) {
      $("#tabValue").val(intValue);
      }

       function getParameterByName(name, url) {
        if (!url) url = window.location.href;
        name = name.replace(/[\[\]]/g, '\\$&');
        var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
            results = regex.exec(url);
        if (!results) return null;
        if (!results[2]) return '';
        return decodeURIComponent(results[2].replace(/\+/g, ' '));
    }

    function getTabValueByRecovtype(Recovtype) {
        switch (Recovtype) {
            case 'approve':
                return '1';
            case 'reject':
                return '6';
            default:
                return '10'; // Default to 'all'
        }
    }
});

   // $('#excelbtn').click(function(){
   //                  $("#listing_tableID").table2excel({
   //                      exclude: ".oprtn",
   //                      name: "Data",
   //                      filename: "STOCK_ENTRY_EXCEL",
   //                  });
   //              });
   
   function downloadexcel() {
     var query = "<?php echo $res; ?>";
     var select_search = document.getElementById('select_search').value;
     var spname        = $('#spname').val();
     var intValue      = $("#tabValue").val();
     var date1         = $("#from_date").val();
     var fromDate      = date1.split("-").reverse().join("/");
     var date2         = $("#from_date").val();
     var toDate        = date2.split("-").reverse().join("/");
     var date3         = $("#pname").val();
     var pname         = date3.split("-").reverse().join("/");
     var search_input_all = $('#search_input_all').val();
     var pname         = $("#pname").val();
         //alert(spname); 
         window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/recovery_excel.php?query=" +query+ "&intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname + "&pname=" + pname + "&fromDate=" + fromDate + "&toDate=" + toDate + "&search_input_all=" + search_input_all);
      }

    function downloadpdf() {
     var query = "<?php echo $res; ?>";
     var select_search = document.getElementById('select_search').value;
     var spname        = $('#spname').val();
     var intValue      = $("#tabValue").val();
     var date1         = $("#from_date").val();
     var fromDate      = date1.split("-").reverse().join("/");
     var date2         = $("#from_date").val();
     var toDate        = date2.split("-").reverse().join("/");
     var date3         = $("#pname").val();
     var pname         = date3.split("-").reverse().join("/");
     var search_input_all = $('#search_input_all').val();
     var pname         = $("#pname").val();
         //alert(spname); 
         window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/recovery_pdf.php?query=" +query+ "&intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname + "&pname=" + pname + "&fromDate=" + fromDate + "&toDate=" + toDate + "&search_input_all=" + search_input_all);
      }
</script>
<script>
   function getPic() {
     var select_search = document.getElementById('select_search').value;
     //alert(select_search);
     var getSelect = "getSelect";
     
     var dataString  = 'select_search=' + select_search + '&getSelect=' + getSelect;
     if(select_search == '2' ) {
       //showDate();
         $('.hidesection').show();
        //  $('.get-result').hide();
    }else{
     $.ajax({
        type: "POST",
        url: "recovery_dropdwn.php",
        data:dataString,
        success: function(data) {
            //console.log(data);
            $('.get-result').html(data);
        }
    });
  }
}

  $('.date').datetimepicker({
          allowInputToggle: true,
          showClose: true,
          showClear: true,
          showTodayButton: true,
          format:'DD-MM-YYYY',
          icons: {
           time:'fa-sharp fa-solid fa-alarm-clock',
           date:'fa-duotone fa-trash-can',
           up:'fa fa-chevron-up',
           down:'fa fa-chevron-down',
           previous:'fa fa-chevron-left',
           next:'fa fa-chevron-right',
           today:'fa fa-chevron-up',
           clear:'fa fa-trash',
           close:'fa fa-close'
         },
      });
      function load_data(current, start) {
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var query = "<?php echo $res; ?>";
        var select_search = document.getElementById('select_search').value;
        var spname        = $('#spname').val();
        var intValue      = $("#tabValue").val();
        var date1 = $("#from_date").val();
        var fromDate  = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate    = date2.split("-").reverse().join("/");
        var date3 = $("#pname").val();
        var pname         = date3.split("-").reverse().join("/");
        var search_input_all = $('#search_input_all').val();
        // alert(select_search);

        //var wherecon = "";
        
        if (fromDate != '' && toDate != '') {
            query += " AND DATE(y.recovered_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }
        if (select_search == 2){
         query += " AND DATE(y.recovery_date) ='" + pname + "' ";
        }
        if (select_search == 1){
         query += " AND x.auto_serial ='" + spname + "' ";
        }
        if (select_search == 3){
         query += " AND y.location ='" + spname + "' ";
        }
        if (select_search == 4){
         query += " AND x.description ='" + spname + "' ";
        }
        if (select_search == 5){
         query += " AND z.fullname ='" + spname + "' ";
        }
        if (select_search == 6){
         query += " AND y.quality ='" + spname + "' ";
        }
        if (select_search == 7){
         query += " AND y.reson ='" + spname + "' ";
        }
        if (select_search == 8){
         query += " AND y.appr_status ='" + spname + "' ";
        }


        if (search_input_all != '') {
            var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD','YYYY-MM-DD'];
            var is_date = false;
            for (var i = 0; i < possible_formats.length; i++) {
                var format = possible_formats[i];
                var date = moment(search_input_all, format, true);
                if (date.isValid()) {
                    var search_input_all1 = date.format('YYYY-MM-DD');
                    query += " AND DATE(a.created_on) = '" + search_input_all1 + "'";
                    is_date = true;
                    break;
                }
            }
            if (!is_date) {
                query += " AND (x.auto_serial LIKE '%" + search_input_all + "%'||  y.location LIKE '%" + search_input_all + "%'||  x.description LIKE '%" + search_input_all + "%'||  z.fullname LIKE '%" + search_input_all + "%'||  y.quality LIKE '%" + search_input_all + "%'|| y.reson LIKE '%" + search_input_all + "%' || y.appr_status LIKE '%" + search_input_all + "%')";
            }
        }
        
        var limit = $('#maxRows').val();
        var pgNo = current;
        var tab_ID = $("#tabValue").val();
        var ascsortfield, ascsortfield, sortby, field = '';
               ascsortfield = $(".asc").attr('id');
               descsortfield = $(".desc").attr('id');
               
               if(ascsortfield){
                sortby = " ASC";
                field = ascsortfield;
               } else if(descsortfield){
                sortby =  " DESC";
                field = descsortfield; 
               } else{
                 sortby = " ORDER BY y.id DESC";
               }
              if(field=='ass'){
                  query += "ORDER BY x.auto_serial";
               } 
               if(field=='rec'){
                query += " ORDER BY y.recovery_date";
               }
               if(field=='loc'){
                  query += "ORDER BY y.location";
               }
               if(field=='assn'){
                query += " ORDER BY x.description";
               }
               if(field=='recf'){
                query += " ORDER BY z.fullname";
               }
               if(field=='qua'){
                query += " ORDER BY y.quality";
               }
               if(field=='rea'){
                query += " ORDER BY y.reson";
               }
               if(field=='stat'){
                query += " ORDER BY y.appr_status";
               }
               if(field=='id' || field=='act'){
                  query += " ORDER BY y.id DESC";
               }
        var orderby = "ORDER BY y.id DESC";
        query += sortby;
         console.log(query);
                $.ajax({
        url: "get_recovery_pagination.php",
        method: "POST",
        data: { query: query, page: pgNo, limit: limit, pageName: 'recovery_dtls', start: start },
        beforeSend: function () {
            $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
        },
        success: function (data) {
         // console.log(data);
            var obj = jQuery.parseJSON(data);

            if (obj['tbl'] === '') {
                // No records found
                $('#all_data').html('<tr><td colspan="17" class="text-center">No records found</td></tr>');
                $('#rows_count').html('');
            } else {
                // Records found
                $('#all_data').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        }
    });
}

function navPage(current){
              $('li.page-item').removeClass('active');              
              $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
              load_data(current);
         } 
        $(document).ready(function(){
            load_data(); 
            $('.hidesection').hide();
            $('#listing_tableID th').addClass('sorting'); 
        });   
        $('#listing_tableID th').on("click", function(){                 
                if ($(this).hasClass("desc")){
                   $('#listing_tableID th').removeClass('desc');
                   $('#listing_tableID th').removeClass('asc');
                    $(this).addClass('asc');
                    
                } else{
                    $('#listing_tableID th').removeClass('desc');
                    $('#listing_tableID th').removeClass('asc');
                    $(this).addClass('desc');

                   
                }
                load_data(); 
            });  
</script> 
  