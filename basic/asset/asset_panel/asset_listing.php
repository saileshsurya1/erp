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
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success my-1 p-1 text-center"> Item Details Approval</h4>
         </div>
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 pull-left px-2">
                     <ul class="nav nav-tabs" id="tab">
                        <?php 
                          $item_type = isset($_GET['item_type']) ? $_GET['item_type'] : 'pending'; // Default to 'all' if not set
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                           $url = 'asset/asset_panel/asset_listing.php';
                           $menuid = getMenuById($con,$url);
                           // $totl = gettotassl_pendingcount($con,'aset_item_creation','status','aprvl_stage',$menuid,'','created_by','aset_item_msg_dtls');
                           ?>
                        <li class="<?php echo ($item_type == 'pending') ? 'active' : ''; ?>"><a href="asset_listing.php" onclick="getPagination('0')" aria-expanded="false">My Pending <span class="badge"><?php echo $totl[0]; ?></span></a></li>
                        <?php
                        $ssesionid = $_SESSION['ERP_SESS_ID'];
                           $result = mysqli_query($con,"SELECT a.*,a.id as aid, b.subtypenm FROM aset_item_creation a JOIN fin_grouping_subtype b ON a.sub_type=b.id JOIN (SELECT aset_id, MAX(created_on) AS max_time FROM aset_item_msg_dtls GROUP BY aset_id) latest_y ON a.id = latest_y.aset_id JOIN aset_item_msg_dtls y ON a.id = y.aset_id AND latest_y.max_time = y.created_on WHERE a.status = '3' AND (a.created_by = '$ssesionid' OR y.approved_by = '$ssesionid')");
                           $total_results = mysqli_num_rows($result);
                           ?>
                        <li class="<?php echo ($item_type == 'recheck') ? 'active' : ''; ?>"><a href="asset_listing.php?item_type=recheck" onclick="getPagination('3')" aria-expanded="false">Recheck<span class="badge"><?php echo $total_results; ?></span></a></li>
                        <?php
                           $ssesionid = $_SESSION['ERP_SESS_ID'];
                           $result = mysqli_query($con,"SELECT a.*,a.id as aid, b.subtypenm FROM aset_item_creation a JOIN fin_grouping_subtype b ON a.sub_type=b.id JOIN (SELECT aset_id, MAX(created_on) AS max_time FROM aset_item_msg_dtls GROUP BY aset_id) latest_y ON a.id = latest_y.aset_id JOIN aset_item_msg_dtls y ON a.id = y.aset_id AND latest_y.max_time = y.created_on WHERE a.status = '4' AND (a.created_by = '$ssesionid' OR y.approved_by = '$ssesionid')");
                           $total_results = mysqli_num_rows($result);
                           ?>
                        <li class="<?php echo ($item_type == 'hold') ? 'active' : ''; ?>"><a href="asset_listing.php?item_type=hold" onclick="getPagination('4')" aria-expanded="false">Hold<span class="badge"><?php echo $total_results; ?></span></a></li>
                     </ul>
                  </div>
                  <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf()" id="datapdfformat"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <input type="hidden" name="item_type" id="item_type" value="<?php echo $_GET['item_type']?>">
                        <input type="hidden" id="tabValue" value="">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" onclick="downloadexcel()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a>

                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexcel_all()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a>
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
                                                <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date" onblur="load_data('',0)">                    
                                                 <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group date">
                                                <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                </span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                           <div class="form-group mb-1">
                                               <select name="asetname" id="asetname" class="form-control select2" onchange="load_data('',0)">
                                                   <option value="">Asset Name </option>
                                                   <?php
                                                   $dptqry = "SELECT z.name FROM aset_item_creation z GROUP BY z.name";
                                                   $fetdptqry = mysqli_query($con, $dptqry);
                                                   while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                                       echo '<option value="' . $getdptj->name . '">' . $getdptj->name . '</option>';
                                                   }
                                                   ?>
                                               </select>
                                           </div>
                                       </div>
                                       <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                           <div class="form-group mb-1">
                                               <select name="subtype" id="subtype" class="form-control select2" onchange="load_data('',0)">
                                                   <option class="w3-opacity" value="">Sub type</option>
                                                   <?php
                                                   $result = mysqli_query($con, "SELECT y.subtypenm,y.id as subID FROM fin_grouping_subtype y WHERE `status`='1' AND   `undergrp` = 'TYPE' AND `grptypnm` = '1' GROUP BY subtypenm");

                                                   while ($fetch = mysqli_fetch_object($result)) {
                                                       echo '<option value="' . $fetch->subID . '">' . $fetch->subtypenm . '</option>';
                                                   }
                                                   ?>
                                               </select>
                                           </div>
                                       </div>
                                        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                           <div class="form-group mb-1">
                                               <select name="itemtype" id="itemtype" class="form-control select2" onchange="load_data('',0)">
                                                   <option value="">Item type</option>
                                                    <option value="Asset">Asset</option>
                                                    <option value="Consumable">Consumable</option>
                                               </select>
                                           </div>
                                       </div>
                                       <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                           <div class="form-group mb-1">
                                               <select name="usertype" id="usertype" class="form-control select2" onchange="load_data('',0)">
                                                   <option value="">User type </option>
                                                    <option value="Admin">Admin</option>
                                                    <option value="User">User</option>
                                               </select>
                                           </div>
                                       </div>
                                       <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                           <div class="form-group mb-1">
                                               <select name="created" id="created" class="form-control select2" onchange="load_data('',0)">
                                                   <option value="">Created By</option>
                                                   <?php
                                                    $gstqry = "SELECT x.id,x.fullname FROM mstr_emp x ORDER BY fullname ASC";
                                                    $fetchgstqry = mysqli_query($con, $gstqry);

                                                    while ($getgstin = mysqli_fetch_object($fetchgstqry)) {

                                                      $fetch_id = $getgstin->id;
                                                      $c_byid = getemployeedetails($con,$fetch_id);

                                                      
                                                    echo '<option value="' . $getgstin->id . '">' .$c_byid  .
                                                            "</option>";
                                                    }
                                                    ?>
                                               </select>
                                           </div>
                                       </div>
                                       <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                         <div class="form-group mb-1">
                                             <!-- <label for="status"><b>Status :</b></label> -->
                                             <select name="status" id="status" class="form-control select2" onchange="load_data('',0)">
                                                <option value="">Status</option>
                                                <option value="0,2">Pending</option>
                                                <option value="1">Approved</option>
                                                <option value="3">Recheck</option>
                                                <option value="6">Cancel</option>
                                             </select>
                                         </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                 <div class="input-group mb-1 custom-search-form ">
                                    <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
                                       <span class="input-group-btn">
                                          <button class="btn btn-primary" type="button">
                                            <i class="fa fa-search"></i>
                                          </button>
                                       </span>
                                 </div>
                              </div>
                                     <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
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
                              <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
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
                                             <th id="ass" class="text-center sorting">Asset Name</th>
                                             <th id="uom" class="text-center sorting">UOM</th>
                                             <th id="hsn" class="text-center sorting">HSN</th>
                                             <th id="sub" class="text-center sorting">Sub Type</th>
                                             <th id="item" class="text-center sorting">Item Type</th>
                                             <th id="user" class="text-center sorting">User Type</th>
                                             <th id="assc" class="text-center sorting">Asset Code</th>
                                             <th id="stat" class="text-center sorting">Created By</th>
                                             <th id="cret" class="text-center sorting">Created On</th>
                                             <th id="stat" class="text-center sorting">Status</th>
                                             <th id="pend" class="text-center sorting">Pending with</th>
                                             <th id="act" class="text-center sorting">Operation</th>
                                          </tr>
                                      </thead>
                                      <tbody id="all_data">
                                           <?php 
                                             if ($_GET['item_type'] == 'recheck') {

                                                     $res= "SELECT a.*,a.id as aid, b.subtypenm FROM aset_item_creation a JOIN fin_grouping_subtype b ON a.sub_type=b.id JOIN (SELECT aset_id, MAX(created_on) AS max_time FROM aset_item_msg_dtls GROUP BY aset_id) latest_y ON a.id = latest_y.aset_id JOIN aset_item_msg_dtls y ON a.id = y.aset_id AND latest_y.max_time = y.created_on WHERE a.status = '3' AND (a.created_by = '$ssesionid' OR y.approved_by = '$ssesionid') ";

                                                 } elseif ($_GET['item_type'] == 'hold') {
                                                    $ssesionid = $_SESSION['ERP_SESS_ID'];
                                                      $res= "SELECT a.*,a.id as aid, b.subtypenm FROM aset_item_creation a JOIN fin_grouping_subtype b ON a.sub_type=b.id JOIN (SELECT aset_id, MAX(created_on) AS max_time FROM aset_item_msg_dtls GROUP BY aset_id) latest_y ON a.id = latest_y.aset_id JOIN aset_item_msg_dtls y ON a.id = y.aset_id AND latest_y.max_time = y.created_on WHERE a.status = '4' AND (a.created_by = '$ssesionid' OR y.approved_by = '$ssesionid') ";
                                                 }else{
 
                                                   $sessionid = $_SESSION['ERP_SESS_ID'];
                                                   $url = 'asset/asset_panel/asset_listing.php';
                                                   $menuid = getMenuById($con,$url);
                                                   $totl = gettotal_pendingcount($con,'aset_item_creation','status','aprvl_stage',$menuid,'','created_by','aset_item_msg_dtls');
                                                  

                                                   // if($totl[0]>0) {
                                                   //  $peding_stg = "a.`aprvl_stage`= '$totl[1]' AND (a.`status`= '0' OR a.`status`= '2') ";

                                                    
                                                     $res= "SELECT a.*,a.id as aid,b.id,b.subtypenm,c.id,c.fullname FROM aset_item_creation a,fin_grouping_subtype b,mstr_emp c WHERE a.sub_type=b.id AND (a.`status`= '0' OR a.`status`= '2') AND a.created_by = c.id"; 
                                                      }
                                                // }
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
      $(document).ready(function() {
    var itemType = getParameterByName('item_type') || 'pending';
    var intValue = getTabValueByItemType(itemType);
    
    getPagination(intValue);

    // Other code...

    function getPagination(intValue) {
        $("#tabValue").val(intValue);
        // Additional code related to pagination...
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

    function getTabValueByItemType(itemType) {
        switch (itemType) {
            case 'recheck':
                return '3';
            case 'hold':
                return '4';
            default:
                return '0'; // Default to 'all'
        }
    }
});

   </script>
   <script type="text/javascript">

    function getPagination(intValue) {
      $("#tabValue").val(intValue);
      }
      function downloadexcel() {
        var query = "<?php echo $res; ?>";
        var tabValue = $('#tabValue').val();
        var date1 = $("#from_date").val();
        var fromDate  = date1.split("-").reverse().join("/");
        var date2 = $("#from_date").val();
        var toDate    = date2.split("-").reverse().join("/");
        var asetname  = $("#asetname").val();
        var subtype   = $('#subtype').val();
        var itemtype  = $('#itemtype').val();
        var usertype  = $('#usertype').val();
        var created  = $('#created').val();
        var status    = $('#status').val();
        var search_input_all = $('#search_input_all').val();
         window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/add_asset_excel.php?query=" +query+ "&tabValue=" + tabValue+ "&alltabId=" + 1 + "&fromDate=" + fromDate + "&toDate=" + toDate + "&asetname=" + asetname + "&subtype=" + subtype + "&itemtype=" + itemtype + "&usertype=" + usertype + "&status=" + status + "&search_input_all=" + search_input_all + "&created=" + created );
    }
    function downloadexcel_all() {
        //var query = "<?php echo $res; ?>";
        var tabValue = $('#tabValue').val();
        var date1 = $("#from_date").val();
        var fromDate  = date1.split("-").reverse().join("/");
        var date2 = $("#from_date").val();
        var toDate    = date2.split("-").reverse().join("/");
        var asetname  = $("#asetname").val();
        var subtype   = $('#subtype').val();
        var itemtype  = $('#itemtype').val();
        var usertype  = $('#usertype').val();
        var created  = $('#created').val();
        var status    = $('#status').val();
        var search_input_all = $('#search_input_all').val();
         window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/add_asset_excel_all.php?tabValue=" + tabValue+ "&alltabId=" + 1 + "&fromDate=" + fromDate + "&toDate=" + toDate + "&asetname=" + asetname + "&subtype=" + subtype + "&itemtype=" + itemtype + "&usertype=" + usertype + "&status=" + status + "&search_input_all=" + search_input_all + "&created=" + created );
    }
    function downloadpdf() {
        var query = "<?php echo $res; ?>";
        var tabValue = $('#tabValue').val();
        var date1 = $("#from_date").val();
        var fromDate  = date1.split("-").reverse().join("/");
        var date2 = $("#from_date").val();
        var toDate    = date2.split("-").reverse().join("/");
        var asetname  = $("#asetname").val();
        var subtype   = $('#subtype').val();
        var itemtype  = $('#itemtype').val();
        var usertype  = $('#usertype').val();
        var created  = $('#created').val();
        var status    = $('#status').val();
        var search_input_all = $('#search_input_all').val();
         window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/add_asset_pdf.php?query=" +query+ "&tabValue=" + tabValue+ "&alltabId=" + 1 + "&fromDate=" + fromDate + "&toDate=" + toDate + "&asetname=" + asetname + "&subtype=" + subtype + "&itemtype=" + itemtype + "&usertype=" + usertype + "&status=" + status + "&search_input_all=" + search_input_all + "&created=" + created );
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
             //alert('fghj');
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var query = "<?php echo $res; ?>";
        var date1 = $("#from_date").val();
        var fromDate  = date1.split("-").reverse().join("/");
        var date2 = $("#from_date").val();
        var toDate    = date2.split("-").reverse().join("/");
        var asetname  = $("#asetname").val();
        var subtype   = $('#subtype').val();
        var itemtype  = $('#itemtype').val();
        var usertype  = $('#usertype').val();
        var created  = $('#created').val();
        var status    = $('#status').val();
        var search_input_all = $('#search_input_all').val();

        if (fromDate != '' && toDate != '') {
            query += " AND DATE(a.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }

        if (asetname) {
        query +=" AND a.name = '" + asetname + "' ";
        }
        if (subtype) {
         query +=" AND b.id = '" + subtype + "' ";
        }
        if (itemtype) {
         query +=" AND a.consumable = '" + itemtype + "' ";
        }
        if (usertype) {
         query +=" AND a.asset_type = '"+ usertype + "' ";
        }
        if (created) {
         query +=" AND a.created_by = '"+ created + "' ";
        }
        if (status) {
         query +=" AND a.status = '"+ status+ "' ";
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
                query += " AND (a.name LIKE '%" + search_input_all + "%'||  a.UOM LIKE '%" + search_input_all + "%'||  a.hsn LIKE '%" + search_input_all + "%'||  b.subtypenm LIKE '%" + search_input_all + "%'||  a.consumable LIKE '%" + search_input_all + "%'|| a.asset_type LIKE '%" + search_input_all + "%' || c.fullname LIKE '%" + search_input_all + "%')";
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
                 sortby = " ORDER BY a.`id` DESC";
               }
              if(field=='ass'){
                  query += " ORDER BY a.name";
               } 
               if(field=='uom'){
                query += " ORDER BY a.`UOM`";
               }
               if(field=='hsn'){
                  query += " ORDER BY a.`hsn`";
               }
               if(field=='sub'){
                query += " ORDER BY b.`id`";
               }
               if(field=='item'){
                  query += " ORDER BY a.`consumable`";
               }
               if(field=='user'){
                  query += " ORDER BY a.`asset_type`";
               }
               if(field=='stat'){
                  query += " ORDER BY a.id";
               }
               if(field=='cret'){
                  query += " ORDER BY a.`created_by`";
               }
               if(field=='assc'){
                  query += " ORDER BY a.id";
               }
               if(field=='pend'){
                  query += " ORDER BY a.id";
               }
               if(field=='id' || field=='act'){
                  query += " ORDER BY a.`id`";
               }
               

        query += sortby;
                $.ajax({
                    url:"get_item_pagination.php",
                    method:"POST",                   
                    data:{query:query,page:pgNo,limit:limit,pageName:'item_pending',tab_ID:tab_ID,start:start},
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
