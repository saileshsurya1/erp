<?php 
   require_once('../../auth.php');
   require_once('../../config.php'); 
   date_default_timezone_set("Asia/Kolkata");
   require_once '../../new_header.php';
   ?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<?php  $assetID = array("2","74","316","215","1","55","330","84"); ?>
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
   /* #listing th,
   #listing td {
   display: none;
   } */
   #listing td p {
   width: 4em;
   text-overflow: ellipsis;
   overflow:hidden;
   } 
   #listing th.actv,
   #listing td.actv {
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
   #listing thead{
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
                           $stock_type = isset($_GET['stock_type']) ? $_GET['stock_type'] : 'user';
                           $assetID = array("2","74","316","215","55","330","84");
                               if (in_array($_SESSION['ERP_SESS_ID'], $assetID)){
                           $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.description as xdescription,y.name,y.sub_type,w.id,w.subtypenm,z.id,z.organisation FROM  aset_stock_entry x,  aset_item_creation y,fin_grouping_subtype w,prj_organisation z WHERE x.item_name = y.id  AND y.sub_type = w.id AND x.organisation=z.id AND x.asset_type = 'User' GROUP BY x.auto_serial ORDER BY x.`id` DESC");
                           } else{
                              $user_id = $_SESSION['ERP_SESS_ID'];
                              $result= mysqli_query($con, "SELECT x.*,x.id as xid,x.description as xdescription,y.sub_type,y.name,a.assaign_to,a.status,a.project_site,w.id,w.subtypenm,z.id,z.organisation FROM  aset_stock_entry x ,aset_item_creation  y,aset_stock_assaignment a,fin_grouping_subtype w,prj_organisation z WHERE x.item_name = y.id AND a.assaign_to = '$user_id' AND x.auto_serial = a.asset_no AND a.appr_status = '1' AND x.organisation=z.id AND y.sub_type = w.id AND x.asset_type = 'User' GROUP BY x.auto_serial ORDER BY x.`id` DESC");
                           }
                             $total_results = mysqli_num_rows($result);
                              ?>
                        <li class="<?php echo ($stock_type == 'user') ? 'active' : ''; ?>" >
                           <a href="stock_report.php?stock_type=user" onclick="getPagination('1')" aria-expanded="true">User Asset List <span class="badge"><?php echo $total_results; ?></span></a>
                        </li>
                        <?php
                           if (in_array($_SESSION['ERP_SESS_ID'], $assetID)){
                             ?> 
                        <?php
                           $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.description as xdescription,y.sub_type,y.name,y.asset_type,w.id,w.subtypenm,z.id,z.organisation FROM  aset_stock_entry x ,aset_item_creation y,fin_grouping_subtype w,prj_organisation z WHERE x.item_name = y.id AND y.sub_type = w.id AND x.organisation=z.id AND x.asset_type = 'Admin' GROUP BY x.auto_serial ORDER BY x.`id` DESC");
                           
                             $total_results = mysqli_num_rows($result);
                              ?>
                        <li class="<?php echo ($stock_type == 'admin') ? 'active' : ''; ?>" ><a href="stock_report.php?stock_type=admin" onclick="getPagination('2')" aria-expanded="true">Admin Asset List <span class="badge"><?php echo $total_results; ?></span></a></li>
                        <?php
                           }
                           ?>
                     </ul>
                  </div>
                  <div class="col-lg-4 col-md-3 col-sm-3 col-xs-12">
                     <h3 class="fw-bolder m-0 pt-1 text-center">Asset Stock Report</h3>
                  </div>
                  <div class=" col-lg-4 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <input type="hidden" name="stock_type" id="stock_type" value="<?php echo $_GET['stock_type']?>">
                        <input type="hidden" id="tabValue" value="">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcelall()" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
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
                                          <input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date" onblur="load_data('',0)">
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
                           <option value="1">Asset no</option>
                           <option value = "2">Serial no</option>
                           <option value = "3">Name of Asset</option>
                           <option value = "15">Subtype</option>
                           <option value="13"> Category</option>
                           <option value="14">Sub Category</option>
                           <option value = "4">Date of purchase</option>
                           <option value = "5">Supplier</option>
                           <option value="6">Invoice No</option>
                           <option value="7">QTY</option>
                           <option value="11">Item Sub Type</option>
                           <option value="16">Organisation</option>
                           <option value="8">Current Location</option>
                           <option value="9">Used By</option>
                           <option value="10">From Date</option>
                           <option value="12">Status</option>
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
                           <div class="col-lg-2 col-md-4 col-sm-3 col-xs-12">
                           <div class="form-group mb-1">
                           <div class="num_rows">
                           <!--Show Numbers Of Rows -->
                           <select class="form-control" name="state" id="maxRows" onclick="load_data()">
                           <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                           <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                           <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                           <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                           <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                           <option value="5000" <?php if($_SESSION['maxRow']=='5000'){echo "selected";}?>>Show ALL Rows</option>
                           </select>
                           </div>
                           </div>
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
                           <div class="tab-pane fade active in" id="alltab">
                              <div class="table-responsive">
                                 <table class="table table-striped table-bordered w-100" id="listing">
                                    <thead class="bg-dark">
                                       <tr>
                                          <th id="id" class="sorting">SN</th>
                                          <th id="ass" class="text-center sorting">ASSET NO</th>
                                          <th id="assseri" class="text-center sorting">SERIAL NO</th>
                                          <th id="assnam" class="text-center sorting">NAME OF ASSET</th>
                                          <th id="sub" class="text-center sorting">SUBTYPE</th>
                                          <th id="cat" class="text-center sorting">CATEGORY</th>
                                          <th id="subcat" class="text-center sorting">SUB CATEGORY</th>
                                          <th id="dop" class="text-center sorting">DATE OF PURCHASE</th>
                                          <th id="sup" class="text-center sorting">SUPPLIER</th>
                                          <th id="inv" class="text-center sorting">INVOICE NO</th>
                                          <th id="qty" class="text-center sorting">QTY</th>
                                          <th id="itmsub" class="text-center sorting">ITEM SUBTYPE</th>
                                          <th id="org" class="text-center sorting">ORGANISATION</th>
                                          <th id="loc" class="text-center sorting">CURRENT LOCATION</th>
                                          <th id="usedby" class="text-center sorting">USED BY</th>
                                          <th id="fdt" class="text-center sorting">FROM DATE</th>
                                          <th id="status" class="text-center sorting">STATUS</th>
                                          <th id="act" class="text-center sorting">OPERATION</th>
                                       </tr>
                                    </thead>
                                    <tbody id="all_data">
                                       <?php
                                       if ($stock_type == "user") {
                                           $assetID = ["2", "74", "316", "215", "55", "330", "84"];
                                           if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
                                               $res =
                                                   "SELECT x.*,x.id as xid,x.description as xdescription,y.name,y.sub_type,w.id,w.subtypenm,z.id,z.organisation FROM  aset_stock_entry x,  aset_item_creation y,fin_grouping_subtype w,prj_organisation z WHERE x.item_name = y.id  AND y.sub_type = w.id AND x.organisation=z.id AND x.asset_type = 'User'";
                                           } else {
                                               $user_id = $_SESSION["ERP_SESS_ID"];

                                               $res = "SELECT x.*,x.id as xid,x.description as xdescription,y.sub_type,y.name,a.assaign_to,a.status,a.project_site,w.id,w.subtypenm,z.id,z.organisation FROM  aset_stock_entry x ,aset_item_creation  y,aset_stock_assaignment a,fin_grouping_subtype w,prj_organisation z WHERE x.item_name = y.id AND a.assaign_to = '$user_id' AND x.auto_serial = a.asset_no AND a.appr_status = '1' AND x.organisation=z.id AND y.sub_type = w.id AND x.asset_type = 'User'";
                                           }
                                       } elseif ($stock_type == "admin") {
                                           $res =
                                               "SELECT x.*,x.id as xid,x.description as xdescription,y.sub_type,y.name,y.asset_type,w.id,w.subtypenm,z.id,z.organisation FROM  aset_stock_entry x ,aset_item_creation y,fin_grouping_subtype w,prj_organisation z WHERE x.item_name = y.id AND y.sub_type = w.id AND x.organisation=z.id AND x.asset_type = 'Admin'";
                                       } else {
                                           $res = "no";
                                       } ?> 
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
   $('.hidesection').hide();
   //GET ALL COLUMN NAMES
   let th = $('#listing th').map(function () {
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
        $('#listing td, #listing th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
      } else {
        $('#listing td, #listing th').hide();
        $('.table_column_filter .toggles :checkbox').prop('checked', false);
      }
      $('#listing td, #listing th').toggle(status);
    } else {
      $('#listing td:nth-child(' + (th.indexOf(value) + 1) + '), #listing th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
    }
   }
   $form.on('change', toggleColumn);
   });
   
   $(".table_filtericon").click("on", function(){
    $(".table_column_filter").toggleClass("open");
   });
   $(document).on('click',function(e){
   });
   
   $( document ).ready(function() {
    var Stocktype = getParameterByName('stock_type') || 'user';
    var intValue = getTabValueByStocktype(Stocktype);
    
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
   
    function getTabValueByStocktype(Stocktype) {
        switch (Stocktype) {
            case 'admin':
                return '2';
            default:
                return '1'; // Default to 'all'
        }
    }
   });
   
   $('#excelbtn').click(function(){
        $("#listing").table2excel({
            exclude: ".oprtn",
            name: "Data",
            filename: "STOCK_REPORT_EXCEL",
        });
    });
   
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
         window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/stock_report_excel.php?query=" +query+ "&intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname + "&pname=" + pname + "&fromDate=" + fromDate + "&toDate=" + toDate + "&search_input_all=" + search_input_all);
    }
   
    function downloadexcelall() {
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
         window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/stock_report_excel_all.php?query=" + query + "&intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname + "&pname=" + pname + "&fromDate=" + fromDate + "&toDate=" + toDate + "&search_input_all=" + search_input_all );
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
         window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/stock_report_pdf.php?query=" +query+ "&intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname + "&pname=" + pname + "&fromDate=" + fromDate + "&toDate=" + toDate + "&search_input_all=" + search_input_all);
    }
</script>
<script>
   function getPic() {
     var select_search = document.getElementById('select_search').value;
     var getSelect = "getSelect";
     
     var dataString  = 'select_search=' + select_search + '&getSelect=' + getSelect;
     if(select_search == '4' || select_search == '10') {
         $('.hidesection').show();
    }else{
     $.ajax({
        type: "POST",
        url: "form6.php",
        data:dataString,
        success: function(data) {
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
        $('#listing td, #listing th').show();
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
      
        if (fromDate != '' && toDate != '') {
            query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }
        if (select_search == 4){
         query += " AND Date(x.date_purchase) ='" + pname + "' ";
        }if(select_search == 10){
         query += " AND Date(x.created_on) ='" + pname + "' ";
        }
        if (select_search == 1){
         query += " AND x.auto_serial ='" + spname + "' ";
        }
        if (select_search == 2){
         query += " AND x.serial_no ='" + spname + "' ";
        }
        if (select_search == 3){
         query += " AND x.description ='" + spname + "' ";
        }
        if (select_search == 5){
         query += " AND x.supplier ='" + spname + "' ";
        }
        if (select_search == 6){
         query += " AND x.inv_no ='" + spname + "' ";
        }
        if (select_search == 7){
         query += " AND x.qty ='" + spname + "' ";
        }
        if (select_search == 8){
         query += " AND a.project_site ='" + spname + "' ";
        }
        if (select_search == 9){
          query += " AND a.fullname ='" + spname + "' ";
        }
        if (select_search == 12){
         query += " AND a.status ='" + spname + "' ";
        }
        if (select_search == 13){
         query += " AND x.aset_category ='" + spname + "' ";
        }
        if (select_search == 14){
         query += " AND x.aset_subcatagory ='" + spname + "' ";
        }
        if (select_search == 15){
         query += " AND w.id ='" + spname + "' ";
        }
        if (select_search == 11){
         query += " AND y.name ='" + spname + "' ";
        }
        if (select_search == 16){
         query += " AND z.organisation ='" + spname + "' ";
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
                query += " AND (x.auto_serial LIKE '%" + search_input_all + "%'|| x.serial_no LIKE '%" + search_input_all + "%'|| x.description LIKE '%" + search_input_all + "%'|| x.supplier LIKE '%" + search_input_all + "%'||  x.inv_no LIKE '%" + search_input_all + "%'|| x.qty LIKE '%" + search_input_all + "%' || x.aset_category LIKE '%" + search_input_all + "%'|| x.aset_subcatagory LIKE '%" + search_input_all + "%' || y.name LIKE '%" + search_input_all + "%' )";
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
                 sortby = " GROUP BY x.auto_serial ORDER BY x.`id` DESC";
               }
              if(field=='ass'){
                  query += " ORDER BY x.`id`";
               } 
               if(field=='assseri'){
                query += " ORDER BY x.`id`";
               }
               if(field=='assnam'){
                  query += " ORDER BY x.`id`";
               }
               if(field=='sub'){
                query += " ORDER BY w.`id`";
               }
               if(field=='cat'){
                  query += " ORDER BY x.`id`";
               }
               if(field=='subcat'){
                  query += " ORDER BY x.`id`";
               }
               if(field=='dop'){
                  query += " ORDER BY x.`id`";
               }
               if(field=='sup'){
                  query += " ORDER BY x.`id`";
               }
               if(field=='inv'){
                  query += " ORDER BY x.`id`";
               }
               if(field=='qty'){
                  query += " ORDER BY x.`id`";
               }
               if(field=='itmsub'){
                  query += " ORDER BY y.`id`";
               }
               if(field=='org'){
                  query += " ORDER BY z.`id`";
               }
               if(field=='loc'){
                  query += " ORDER BY a.`id`";
               }
               if(field=='usedby'){
                  query += " ORDER BY a.`id`";
               }
               if(field=='fdt'){
                  query += " ORDER BY x.`id`";
               }
               if(field=='status'){
                  query += " ORDER BY x.`id`";
               }
               if(field=='id' || field=='act'){
                  query += " ORDER BY x.`id`";
               }
        query += sortby;
                $.ajax({
                    url:"get_table_pagination.php",
                    method:"POST",                   
                    data:{query:query,page:pgNo,limit:limit,pageName:'stock_report',tab_ID:tab_ID,start:start},
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                    
                    success:function(data)
                    {
                        var obj = jQuery.parseJSON(data);
                        $('#all_data').html(obj['tbl']);
                        $('#rows_count').html(obj['pgHtml']);
                    }
                })
            }
            
            function navPage(current){
              $('li.page-item').removeClass('active');              
              $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
              load_data(current);
         } 
        $(document).ready(function(){
            load_data(); 
            $('#listing th').addClass('sorting'); 
        });   
        $('#listing th').on("click", function(){                 
                if ($(this).hasClass("desc")){
                   $('#listing th').removeClass('desc');
                   $('#listing th').removeClass('asc');
                    $(this).addClass('asc');
                    
                } else{
                    $('#listing th').removeClass('desc');
                    $('#listing th').removeClass('asc');
                    $(this).addClass('desc');
   
                   
                }
                load_data(); 
            });       
</script>