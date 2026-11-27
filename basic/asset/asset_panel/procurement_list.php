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
      @media (min-width: 320px) and (max-width: 767px){
      #listing_tableID thead{
      position: sticky;
      top: 0px;
      z-index: 999;
      background: #f9f9f9;
      }
      }
      .side {
        justify-content:end;
      }
      th#act {
          width: 7%;
      }
   </style>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12 pull-left px-2">
                     <ul class="nav nav-tabs" id="tab">
                        <?php
                        $proc_type = isset($_GET['proc_type']) ? $_GET['proc_type'] : 'all'; // Default to 'all' if not set
                           $assetID = array("2","74","316","215","1","55","12");
                                    if (in_array($_SESSION['ERP_SESS_ID'], $assetID)) {
                                 $created_by= $_SESSION['ERP_SESS_ID'];
                                 $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.stage_no as xstage, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname 
                                   FROM aset_pr as x
                                   LEFT JOIN aset_pr_detail as y on x.id = y.last_id
                                   LEFT JOIN mstr_emp as z on x.req_by = z.id
                                   LEFT JOIN aset_item_creation as w on y.aset_name = w.id
                                   LEFT JOIN prj_project as v on x.project = v.id
                                   GROUP BY x.aset_pr_no
                                   ORDER BY x.id DESC");
                                  } else { 
                                    $emp_id = $_SESSION['ERP_SESS_ID'];
                                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.stage_no as xstage, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname 
                                     FROM aset_pr as x
                                     LEFT JOIN aset_pr_detail as y on x.id = y.last_id
                                     LEFT JOIN aset_item_creation as w on y.aset_name = w.id
                                     LEFT JOIN aset_pr_req_to as u on x.id = u.pr_id
                                     LEFT JOIN mstr_emp as z on u.req_to = z.id
                                     LEFT JOIN prj_project v on x.project = v.id
                                     WHERE u.req_to = '$emp_id' OR x.req_by = '$emp_id' GROUP BY x.aset_pr_no ORDER BY x.id DESC");
                                 }
                             $total_results = mysqli_num_rows($result);
                              ?>
                        <li class="<?php echo ($proc_type == 'all') ? 'active' : ''; ?>" ><a href="procurement_list.php" onclick="getPagination('10')"  aria-expanded="true">All <span class="badge"><?php echo $total_results; ?></span></a></li>
                        <?php
                        $ssesionid = $_SESSION['ERP_SESS_ID'];
                           $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.stage_no as xstage, x.id as xid,y.*,y.id as yid,z.id,z.fullname,w.name ,v.pname,v.id FROM aset_pr as x LEFT JOIN aset_pr_detail as y on x.id = y.last_id LEFT JOIN mstr_emp as z on x.req_by = z.id LEFT JOIN aset_item_creation as w on y.aset_name = w.id LEFT JOIN prj_project as v on x.project = v.id WHERE x.status='1' AND x.stage_no='11' AND x.req_by = $ssesionid");
                              $total_results = mysqli_num_rows($result);
                              ?>
                        <li class="<?php echo ($proc_type == 'approve') ? 'active' : ''; ?>"><a href="procurement_list.php?proc_type=approve" onclick="getPagination('1')" aria-expanded="false">Approved <span class="badge"><?php echo $total_results; ?></span></a>
                        </li>
                        <?php
                           $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.stage_no as xstage, x.id as xid,y.*,y.id as yid,z.id,z.fullname,w.name ,v.pname,v.id FROM aset_pr as x LEFT JOIN aset_pr_detail as y on x.id = y.last_id LEFT JOIN mstr_emp as z on x.req_by = z.id LEFT JOIN aset_item_creation as w on y.aset_name = w.id LEFT JOIN prj_project as v on x.project = v.id  WHERE x.status='6' AND x.req_by = $ssesionid");
                           $total_results = mysqli_num_rows($result);
                        ?>
                        <li class="<?php echo ($proc_type == 'reject') ? 'active' : ''; ?>"><a href="procurement_list.php?proc_type=reject" onclick="getPagination('6')" aria-expanded="false">Reject<span class="badge"><?php echo $total_results; ?></span></a></li>
                     </ul>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                     <h5 class="fw-bolder m-0 pt-1 text-center">Procurement Request</h5>
                  </div>
                  <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <input type="hidden" name="proc_type" id="proc_type" value="<?php echo $_GET['proc_type']?>">
                        <input type="hidden" id="tabValue" value="">
                        <input type="hidden" name="sessionid" id="sessionid" value="<?php echo $sessionid; ?>">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <!-- <a class="btn btn-social-icon" data-toggle="tooltip" id="excelbtn" data-placement="top" title="Download Excel" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel_all()" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="procurement_form.php" class="btn btn-primary btn-xs fw-bolder">Procurement Form</a>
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
                                    <div class="form-group">
                                       <div class="input-group date">
                                          <input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>

                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <div class="input-group date">
                                          <input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date" onblur="load_data('',0)">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>

                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <form name="text_search" method="GET">                    
                                    <div class="col-lg-6 col-md-6 px-2 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                       <select  name="select_search" class="form-control select2"  id="select_search" onchange="getPic()" onblur="load_data('',0)">
                                            <option value>--select by search--</option>
                                            <option value="1">Asset PR No.</option>
                                            <!-- <option value="6">Date</option> -->
                                            <option value="9">Request By</option>
                                            <option value="10">Request For</option>
                                            <option value="3">Item Details</option>
                                            <option value="8">Cost Center</option>
                                            <option value="7">Location</option>
                                            <!-- <option value="3">Position</option> -->
                                            <option value="2">Status</option>
                                       </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 px-2 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <select name='spname' class="form-control get-result select2"  id="spname" autocomplete="off" class="w-100" onchange="load_data('',0)">
                                          <option value="">Select</option>
                                          </select>
                                       </div>
                                    </div>
                                 </form>
                           </div>
                           <div class="col-lg-1 col-md-4 col-sm-3 col-xs-12">
                              <div class="form-group">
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
                              <div class="col-lg-1 col-md-4 col-sm-12 col-xs-12">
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
                                       <th id="id" class="sorting">SN</th>
                                       <th id="prn" class="text-center sorting">Asset PR No</th>
                                       <th id="date" class="text-center sorting">Created On</th>
                                       <th id="reqb" class="text-center sorting"> Request By</th>
                                       <th id="reqf" class="text-center sorting"> Request For</th>
                                       <th id="itemd" class="text-center sorting">Item Details</th>
                                       <th id="cc" class="text-center sorting">Cost Center</th>
                                       <th id="loc" class="text-center sorting">Location</th>
                                       <th id="sta" class="text-center sorting">Status</th>
                                       <th id="pend" class="text-center sorting">Pending With</th>
                                       <th id="sdate" class="text-center sorting">Approval Date</th>
                                       <th id="act" class="text-center sorting">Operation</th>
                                    </tr>
                                 </thead>
                                 <tbody id="all_data">
                                    <?php 
                                     if ($proc_type == 'approve') {
                                             $ssesionid = $_SESSION['ERP_SESS_ID'];
                                             $res= "SELECT x.*,x.status as xstatus, x.stage_no as xstage, x.id as xid,y.*,y.id as yid,z.id,z.fullname,w.name ,v.pname,v.id,a.req_for FROM aset_pr as x LEFT JOIN aset_pr_detail as y on x.id = y.last_id LEFT JOIN mstr_emp as z on x.req_by = z.id LEFT JOIN aset_item_creation as w on y.aset_name = w.id LEFT JOIN prj_project as v on x.project = v.id LEFT JOIN aset_pr_to as a on a.last_id = x.id WHERE x.status='1' AND x.stage_no='11' AND x.req_by = $ssesionid";

                                         } elseif ($proc_type == 'reject') {
                                              $res= "SELECT x.*,x.status as xstatus, x.stage_no as xstage, x.id as xid,y.*,y.id as yid,z.id,z.fullname,w.name ,v.pname,v.id,a.req_for FROM aset_pr as x LEFT JOIN aset_pr_detail as y on x.id = y.last_id LEFT JOIN mstr_emp as z on x.req_by = z.id LEFT JOIN aset_item_creation as w on y.aset_name = w.id LEFT JOIN prj_project as v on x.project = v.id LEFT JOIN aset_pr_to as a on a.last_id = x.id WHERE x.status='6' AND x.req_by = $ssesionid";
                                         }else{
                                            $assetID = array("2","74","316","215","1","55","12");
                                            if (in_array($_SESSION['ERP_SESS_ID'], $assetID)) {
                                                 $created_by= $_SESSION['ERP_SESS_ID'];

                                                 $res = "SELECT x.*,x.status as xstatus, x.stage_no as xstage, x.id as xid,y.*,y.id as yid,z.fullname,z.id,w.name ,v.pname,v.id,a.req_for FROM aset_pr as x LEFT JOIN aset_pr_detail as y on x.id = y.last_id LEFT JOIN mstr_emp as z on x.req_by = z.id LEFT JOIN aset_item_creation as w on y.aset_name = w.id LEFT JOIN prj_project as v on x.project = v.id LEFT JOIN aset_pr_to as a on a.last_id = x.id WHERE x.project = v.id";

                                                 //$res = "SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,z.id,w.name ,v.pname FROM aset_pr x,aset_pr_detail y,mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id ";
                                                  } else { 
                                                    $emp_id = $_SESSION['ERP_SESS_ID'];
                                                    $res = "SELECT x.*,x.status as xstatus, x.stage_no as xstage,x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.id,v.pname,a.req_for FROM aset_pr as x LEFT JOIN aset_pr_detail as y on x.id = y.last_id LEFT JOIN aset_item_creation as w on y.aset_name = w.id LEFT JOIN aset_pr_req_to as u on x.id = u.pr_id LEFT JOIN mstr_emp as z on u.req_to = z.id LEFT JOIN prj_project v on x.project = v.id LEFT JOIN aset_pr_to a on a.last_id = x.id WHERE (u.req_to = '$emp_id' OR x.req_by = '$emp_id')";
                                                    
                                                 }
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
    $('.hidesection').hide();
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
    var Proctype = getParameterByName('proc_type') || 'all';
    var intValue = getTabValueByProctype(Proctype);
    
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

    function getTabValueByProctype(Proctype) {
        switch (Proctype) {
            case 'approve':
                return '1';
            case 'reject':
                return '6';
            default:
                return '10'; // Default to 'all'
        }
    }
});

   $('#excelbtn').click(function(){
                    $("#listing_tableID").table2excel({
                        exclude: ".oprtn",
                        name: "Data",
                        filename: "PROCUREMENT_DETAILS_EXCEL",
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
     var search_input_all = $('#search_input_all').val();
    // var pname         = $("#pname").val();
         //alert(spname); 
         window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/procurement_excel.php?query=" +query+ "&intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname + "&fromDate=" + fromDate + "&toDate=" + toDate + "&search_input_all=" + search_input_all);
      }

   function downloadexcel_all() {
     //var query = "<?php echo $res; ?>";
     var select_search = document.getElementById('select_search').value;
     var spname        = $('#spname').val();
     var intValue      = $("#tabValue").val();
     var date1         = $("#from_date").val();
     var fromDate      = date1.split("-").reverse().join("/");
     var date2         = $("#from_date").val();
     var toDate        = date2.split("-").reverse().join("/");
     var search_input_all = $('#search_input_all').val();
    // var pname         = $("#pname").val();
         //alert(spname); 
         window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/procurement_excel_all.php?intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname + "&fromDate=" + fromDate + "&toDate=" + toDate + "&search_input_all=" + search_input_all);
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
     var search_input_all = $('#search_input_all').val();
     var pname         = $("#pname").val();
         //alert(spname); 
         window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/procurement_pdf.php?query=" +query+ "&intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname + "&fromDate=" + fromDate + "&toDate=" + toDate + "&search_input_all=" + search_input_all);
    }
</script>
<script>
   function getPic() {
     var select_search = document.getElementById('select_search').value;
     //alert(select_search);
     var getSelect = "getSelect";
     
     var dataString  = 'select_search=' + select_search + '&getSelect=' + getSelect;
     if(select_search == '4' ) {
       //showDate();
         //$('.hidesection').show();
        //  $('.get-result').hide();
    }else{
     $.ajax({
        type: "POST",
        url: "proc_dropdwn.php",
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
   </script>
  
<script>
      function load_data(current, start) {
            // alert('fghj');
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var query = "<?php echo $res; ?>";
        var select_search = document.getElementById('select_search').value;
        var spname        = $('#spname').val();
        var intValue      = $("#tabValue").val();
        var date1 = $("#from_date").val();
        var fromDate  = date1.split("-").reverse().join("/");
        var date2 = $("#from_date").val();
        var toDate    = date2.split("-").reverse().join("/");
        var search_input_all = $('#search_input_all').val();

        if (fromDate != '' && toDate != '') {
            query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }

        if (select_search == 1){
         query += " AND x.aset_pr_no ='" + spname + "' ";
        }
        if (select_search == 2){
         query += " AND  x.status ='" + spname + "' ";
        }
        if (select_search == 3){
         query += " AND w.name ='" + spname + "' ";
        }
        if (select_search == 7){
         query += " AND x.godown ='" + spname + "' ";
        }
        if (select_search == 8){
         query += " AND v.id ='" + spname + "' ";
        }
        if (select_search == 9){
          query += " AND x.req_by ='" + spname + "' ";
        }
        if (select_search == 10){
          query += " AND a.req_for ='" + spname + "' ";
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
                query += " AND (x.`aset_pr_no` LIKE '%" + search_input_all + "%'||  x.`created_on` LIKE '%" + search_input_all + "%'||  z.`fullname` LIKE '%" + search_input_all + "%' ||  w.`name` LIKE '%" + search_input_all + "%'|| v.`pname` LIKE '%" + search_input_all + "%' || x.`godown` LIKE '%" + search_input_all + "%'|| x.`status` LIKE '%" + search_input_all + "%'|| x.`created_on` LIKE '%" + search_input_all + "%')";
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
                 sortby = " GROUP BY x.aset_pr_no ORDER BY x.`id` DESC";
               }
               if(field=='prn'){
                  query += " GROUP BY x.aset_pr_no ORDER BY x.`aset_pr_no`";
               } 
               if(field=='date'){
                query += " GROUP BY x.aset_pr_no ORDER BY x.`created_on`";
               }
               if(field=='reqb'){
                  query += " GROUP BY x.aset_pr_no ORDER BY z.`fullname`";
               }
               if(field=='reqf'){
                query += " GROUP BY x.aset_pr_no ORDER BY a.`req_for`";
               }
               if(field=='itemd'){
                  query += " GROUP BY x.aset_pr_no ORDER BY w.`name`";
               }
               if(field=='cc'){
                  query += " GROUP BY x.aset_pr_no ORDER BY v.`pname`";
               }
               if(field=='loc'){
                  query += " GROUP BY x.aset_pr_no ORDER BY x.`godown`";
               }
               if(field=='sta'){
                  query += "GROUP BY x.aset_pr_no ORDER BY x.`status`";
               }
               // if(field=='pend'){
               //    query += " ORDER BY x.`stage`";
               // }
               if(field=='sdate'){
                  query += " GROUP BY x.aset_pr_no ORDER BY x.`created_on`";
               }
               if(field=='id' || field=='act'){
                  query += " GROUP BY x.aset_pr_no ORDER BY x.`id`";
               }
      // query += wherecon;
        query += sortby;
        
      console.log(query);
                $.ajax({
                    url:"get_procurement_pagination.php",
                    method:"POST",                   
                    data:{query:query,page:pgNo,limit:limit,pageName:'proc_details',tab_ID:tab_ID,start:start},
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                    
                    success:function(data)
                    {
                        //console.log(data);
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

   
 
