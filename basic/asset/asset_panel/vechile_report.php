<?php 
   require_once('../../auth.php');
   require_once('../../config.php'); 
   include('../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   include_once('../../approvalmatrixfunction.php');
   require_once '../../new_header.php';
?>
<?php  $assetID = array("2","74","316","215","1","55","330"); ?>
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
                  <div class="col-lg-5 col-md-6 col-sm-6 col-xs-12 pull-left px-2">
                     <ul class="nav nav-tabs" id="tab">
                        <li class="active" >
                           <?php
                           $vehicle_type = isset($_GET['vehicle_type']) ? $_GET['vehicle_type'] : 'user';
                           ?>
                           <li class="<?php echo ($vehicle_type == 'user') ? 'active' : ''; ?>" >
                           <a href="" onclick="getPagination('1')" aria-expanded="true"><B>ALL</B>
                        </li>
                        </li>
                     </ul>
                  </div>
                  <div class="col-lg-4 col-md-3 col-sm-3 col-xs-12">
                     <h3 class="fw-bolder m-0 pt-1 text-left">Show Vehicle Report</h3>
                  </div>
                  <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <input type="hidden" id="tabValue" value="">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" id="excelbtn" data-placement="top" title="Download Excel" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                     </div>
                  </div>
               </div>
               <div class="panel-body p-0">
                  <div class="tab-content">
                     <div class="panel-heading">
                        <div class="row">
                           <form class="" name="search" method="get" action="">
                              <div class="form-row">
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="input-group date">
                                        <input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date" onblur="load_data('',0)">
                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                      </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="input-group date">
                                          <input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date" onblur="load_data('',0)">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                      </div>
                                 </div>
                                 <div class="col-md-5">
                                   <form name="text_search" method="GET">                    
                                     <div class="col-lg-5">
                                       <select  name="select_search" class="form-control select2"  id="select_search" onchange="getPic()" onblur="load_data('',0)">
                                           <option value>--select by search--</option>
                                           <option value= "21">Asset no</option>
                                           <option value = "22">Asset Name</option>
                                           <option value = "23">Project Site</option>
                                           <option value = "24">Used By</option>
                                         </select>
                                       </div>
                                     <div class="col-lg-5" >
                                       <select name='spname' class="form-control get-result select2"  id="spname" autocomplete="off" class="w-100" onchange="load_data(this.value)">
                                       <option value="">Select</option>
                                       </select>
                                      
                                     </div>
                                     <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-1">
                                       <div class="text-center">
                                           <a class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                       </div>
                                   </div>
                                    </form>
                                 </div>
                                 <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                    <div class="num_rows mb-1">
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
                                 <div class="col-lg-1 col-md-1 col-sm-3 col-xs-9 pull-left px-2">
                                    <div class="form-group input-group ">
                                       <input type="text" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                       <span class="input-group-btn">
                                       <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                       </button>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-2 col-sm-3 col-xs-3 p-0">
                                    <div class="mr-3">
                                       <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                       <th class="sorting">SN</th>
                                       <th class="text-center sorting">ASSET NO</th>
                                       <th class="text-center sorting">ASSET NAME</th>
                                       <th class="text-center sorting">DATE</th>
                                       <th class="text-center sorting">PRESENT READING</th>
                                       <th class="text-center sorting">READING</th>
                                       <th class="text-center sorting">PROJECT SITE</th>
                                       <th class="text-center sorting">USED BY</th>
                                    </tr>
                                 </thead>
                                 <tbody id="all_data">
                                    <?php
                                           $assetID = array("2","74","316","215","55","330");
                                             if (in_array($_SESSION['ERP_SESS_ID'], $assetID)){

                                        // $res= "SELECT * FROM `aset_vehicle_report` WHERE `status`='1'";
                                        $res =  "SELECT x. *,y.*,z.fullname  FROM aset_vehicle_report x,aset_stock_assaignment y, mstr_emp z  WHERE x.aset_no = y.asset_no AND x.updated_by = y.assaign_to AND y.assaign_to = z.id AND x.status='1'";
                                      } else{
                                          $user_id = $_SESSION['ERP_SESS_ID'];
                                        
                                          //$res= "SELECT * FROM `aset_vehicle_report` WHERE `updated_by`=".$_SESSION['ERP_SESS_ID']." AND `status`='1'";
                                          $res =  "SELECT x. *,y.*,z.fullname  FROM aset_vehicle_report x,aset_stock_assaignment y, mstr_emp z  WHERE x.aset_no = y.asset_no AND x.updated_by = ".$_SESSION['ERP_SESS_ID']." AND y.assaign_to = z.id AND x.status='1'";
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
    $(".table_column_filter").removeClass("open");
   });
   
   $( document ).ready(function() {
    var Vehicletype = getParameterByName('vehicle_type') || 'user';
    var intValue = getTabValueByVehicletype(Vehicletype);
    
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

    function getTabValueByVehicletype(Vehicletype) {
        switch (Vehicletype) {
            case 'admin':
                return '2';
            default:
                return '1'; // Default to 'all'
        }
    }

});

   
   $('#excelbtn').click(function(){
                    $("#listing_tableID").table2excel({
                        exclude: ".oprtn",
                        name: "Data",
                        filename: "VEHICLE_REPORT_EXCEL",
                    });
                });
   
   function downloadexcel() {
     var select_search = document.getElementById('select_search').value;
     var spname        = $('#spname').val();
     var intValue      = $("#tabValue").val();
     var fromDate      = $("#from_date").val();
     var toDate        = $("#to_date").val();
     var pname         = $("#pname").val();
         alert(select_search); 
         window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/vehicle_report_excel.php?intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname + "&fromDate=" + fromDate + "&toDate=" + toDate);

     
    }
    function downloadpdf() {
     var select_search = document.getElementById('select_search').value;
     var spname        = $('#spname').val();
     var intValue      = $("#tabValue").val();
     var fromDate      = $("#from_date").val();
     var toDate        = $("#to_date").val();
     var pname         = $("#pname").val();
         //alert(spname); 
        window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/vehicle_report_pdf.php?intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname + "&fromDate=" + fromDate + "&toDate=" + toDate);
    }
</script>
<script>
      function load_data(current, start) {
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var select_search = document.getElementById('select_search').value;
        var spname        = $('#spname').val();
        var fromDate = $("#from_date").val();
        var toDate = $("#to_date").val();
        var wherecon = "";
        if (fromDate != '' && toDate != '') {
            wherecon += " AND DATE(x.date) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }
        if (select_search == 21){
         wherecon += " AND x.aset_no ='" + spname + "' ";
        }
        if (select_search == 22){
         wherecon += " AND x.vname ='" + spname + "' ";
        }
        if (select_search == 23){
         wherecon += " AND x.location ='" + spname + "' ";
        }
        if (select_search == 24){
         wherecon += " AND z.fullname ='" + spname + "' ";
        }
        
        var limit = $('#maxRows').val();
        var pgNo = current;
        var orderby = " ORDER BY x.aset_no,x.id DESC";
        var query = "<?php echo $res; ?>";

         query += wherecon;
         query += orderby;
         console.log(query);
                $.ajax({
                    url:"get_table_pagination.php",
                    method:"POST",                   
                    data:{query:query,page:pgNo,limit:limit,pageName:'vehicle_report',start:start},
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                    
                    success:function(data)
                    {
                       // console.log(data);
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
         //alert("hii");
             load_data(); 
        }); 



   function getPic() {
     var select_search = document.getElementById('select_search').value;
     var getSelect = "getSelect";
     var dataString  = 'select_search=' + select_search + '&getSelect=' + getSelect;
     if(select_search != '') {
     $.ajax({
        type: "POST",
        url: "form6.php",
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
          format:'YYYY-MM-DD',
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


// $('#from_date').datetimepicker({
//        allowInputToggle: true,
//        showClose: true,
//        showClear: true,
//        showTodayButton: true,
//        format: "YYYY-MM-DD",
//        //format: "DD/MM/YYYY hh:mm:ss A",
//        icons: {
//         time:'fa-sharp fa-solid fa-alarm-clock',
//         date:'fa-duotone fa-trash-can',
//         up:'fa fa-chevron-up',
//         down:'fa fa-chevron-down',
//         previous:'fa fa-chevron-left',
//         next:'fa fa-chevron-right',
//         today:'fa fa-chevron-up',
//         clear:'fa fa-trash',
//         close:'fa fa-close'
//       },
//    });
//    $('#to_date').datetimepicker({
//        allowInputToggle: true,
//        showClose: true,
//        showClear: true,
//        showTodayButton: true,
//        format: "YYYY-MM-DD",
//        //format: "DD/MM/YYYY hh:mm:ss A",
//        icons: {
//         time:'fa-sharp fa-solid fa-alarm-clock',
//         date:'fa-duotone fa-trash-can',
//         up:'fa fa-chevron-up',
//         down:'fa fa-chevron-down',
//         previous:'fa fa-chevron-left',
//         next:'fa fa-chevron-right',
//         today:'fa fa-chevron-up',
//         clear:'fa fa-trash',
//         close:'fa fa-close'
//       },
//    }).on("dp.change", function() {
//           var intValue = $("#tabValue").val();
//           //alert(intValue);
//           var fromDate = $("#from_date").val();
//           var toDate    = $("#to_date").val();
//           $.ajax({
//               url:"get_table_pagination.php",
//               data:{intValue:intValue,fromDate:fromDate,toDate:toDate},
//               type:'POST',
//               success:function(data) {
//                   $('#resultDetails').html(data);
//               }
//           });
//       }); 

        </script>      






  
