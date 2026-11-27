<?php 
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../approvalmatrixfunction.php');
   // include_once('../../new_header.php');
   ?>
   <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
   <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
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
        justify-content: flex-end;
      }
      th#act {
          width: 7%;
      }
      table thead .sorting{
          cursor: pointer;
          position: relative;
      }

      table thead .sorting:after{
          content: "\f0dc";
          float: right;
           font-family: "Font Awesome 6 Pro";
          color: rgba(50,50,50,.5);
      }
   </style>

<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
 <div class="panel tabbed-panel panel-info">
     <div class="panel-heading clearfix p-0">
         <div class="col-lg-4 col-md-5 col-sm-6 col-xs-12 pull-left px-2">
             <ul class="nav nav-tabs" id="tab">
               <li class="active">
                  <?php 
                    $proc_type = isset($_GET['proc_type']) ? $_GET['proc_type'] : 'pending'; // Default to 'all' if not set
                     $sessionid = $_SESSION['ERP_SESS_ID'];
                     $url = 'asset/asset_panel/procurement/procurement_list.php';
                     $menuid = getMenuById($con,$url);
                     $totl = gettotal_pendingcount($con,'aset_pr','status','stage_no',$menuid,'','req_by','aset_pr_req_to');
                     ?>
                     <a href="#tab-info-pending" data-toggle="tab" aria-expanded="false" id="pendingtab" onclick="get_godown_lstdtls('pending_tab');"><b>My Pending(<?php echo $totl[0]; ?>)</b></a>
                 </li>
                  <li class="">
                  <?php
                     $emp_id = $_SESSION['ERP_SESS_ID'];
                     // if ($emp_id == '55') {
                     $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.stage_no as xstage, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.id,v.pname,u.aset_name,u.last_id,b.id,b.spname FROM aset_pr as x JOIN mstr_emp as z on x.req_by = z.id JOIN aset_pr_detail as u on x.id = u.last_id JOIN aset_item_creation as w on u.aset_name = w.id JOIN prj_project as v on x.project = v.id JOIN prj_subproject b on x.sub_prj = b.id JOIN (SELECT pr_id, MAX(time) AS max_time FROM aset_pr_req_to GROUP BY pr_id) latest_y ON x.id = latest_y.pr_id JOIN aset_pr_req_to y ON x.id = y.pr_id AND latest_y.max_time = y.time WHERE x.status = '4' AND (x.req_by = $emp_id OR y.req_by = $emp_id) GROUP BY x.aset_pr_no ORDER BY x.id DESC");
                   // }
                  $total_results = mysqli_num_rows($result);
                  ?>
                  <a href="#tab-info-hold" data-toggle="tab" aria-expanded="false" id="holdtab" onclick="get_godown_lstdtls('hold_tab');">My hold (<?php echo $total_results; ?>)</a>
               </li>
            </ul>
            <input type="hidden" name="alltabValue" id="alltabValue" value="">
         </div>
          <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <h4 class="fw-bolder m-0 pt-1 text-center">PROCUREMENT PENDING LIST</h4>
         </div>
         <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
            <div class="list_icon text-right mr-1">
               <!-- <input type="text" name="tabValue" id="tabValue" value="" > -->
               <a class="btn btn-social-icon" id="excelbtn" data-toggle="tooltip" data-placement="top" title="Download Excel" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
            </div>
         </div>
     </div>
     <div class="panel-body p-0">
        <div class="tab-content">
         <div class="tab-pane fade active in" id="tab-info-pending">
           <div class="panel-heading">
               <div class="row">
                   <form class="" name="search" method="post" action="">
                       <div class="form-row">
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                 <div class="input-group">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                 <div class="input-group">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">     
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                               <div class="input-group mb-1 custom-search-form">
                                 <input type="text" class="form-control" id="search_pending_tab" onkeyup="get_godown_lstdtls('pending_tab')" placeholder="Search...">
                                 <span class="input-group-btn">
                                   <button class="btn btn-primary" type="button">
                                       <i class="fa fa-search"></i>
                                   </button>
                                 </span>
                               </div>
                            </div>
                           <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                               <div class="num_rows mb-1">
                                  <!--Show Numbers Of Rows -->
                                  <select class="form-control" name="state"id="maxpending_tabRows" onChange="get_godown_lstdtls('pending_tab')">
                                     <option value="10">10</option>
                                     <option value="25">25</option>
                                     <option value="50">50</option>
                                     <option value="100">100</option>
                                     <option value="200">200</option>
                                     <option value="5000">Show ALL Rows</option>
                                  </select>
                               </div>
                            </div>
                           <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-1 p-0">
                              <div class="mr-2">
                                 <a class="btn btn-bitbucket pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                 <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                 <!--  -->
                                 </span>
                                 <!--  -->
                              </div>
                           </div>
                        </div>
                   </form>
               </div> 
           </div>
           <div class="table-responsive">
               <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID_pending_tab">
                  <thead class="bg-dark">
                     <tr>
                         <th id="id" class="sorting">SN</th>
                         <th id="prn" class="text-center sorting">Asset PR No</th>
                         <th id="date" class="text-center sorting">Date</th>
                         <th id="reqb" class="text-center sorting"> Request By</th>
                         <th id="reqf" class="text-center sorting"> Request For</th>
                         <th id="itemd" class="text-center sorting">Item Details</th>
                         <th id="cc" class="text-center sorting">Cost Center</th>
                         <th id="subp" class="text-center sorting">Sub Project</th>
                         <th id="loc" class="text-center sorting">Location</th>
                         <th id="sta" class="text-center sorting">Status</th>
                         <th id="pend" class="text-center sorting">Pending With</th>
                         <th id="sdate" class="text-center sorting">Approval date</th>
                         <th id="act" class="text-center sorting">Operation</th>
                     </tr>
                  </thead>
                  <tbody id="pending_data">
                     <?php 
                         $pending_result= "SELECT x.*,x.status as xstatus, x.stage_no as xstage, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.id,v.pname,a.req_for,b.id,b.spname FROM aset_pr as x LEFT JOIN aset_pr_detail as y on x.id = y.last_id LEFT JOIN mstr_emp as z on x.req_by = z.id LEFT JOIN aset_item_creation as w on y.aset_name = w.id LEFT JOIN prj_project as v on x.project = v.id LEFT JOIN aset_pr_to a on a.last_id = x.id LEFT JOIN prj_subproject b on x.sub_prj = b.id WHERE (x.`status`= '0' OR x.`status`= '2') "; 
                        ?> 
                  </tbody>
               </table>
               <div id="rows_count"></div>
            </div>
       </div>

       <div class="tab-pane fade" id="tab-info-hold">
         <div class="panel-heading">
            <div class="row">
               <form class="" name="search" method="get" action="">
                  <div class="form-row">
                     <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                           <div class="input-group date">
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                           <div class="input-group date">
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">     
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                        </div>
                     </div>
                     
                     <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                         <div class="input-group mb-1 custom-search-form">
                           <input type="text" class="form-control" id="search_hold_tab" onkeyup="get_godown_lstdtls('pending_tab')" placeholder="Search...">
                           <span class="input-group-btn">
                             <button class="btn btn-primary" type="button">
                                 <i class="fa fa-search"></i>
                             </button>
                           </span>
                         </div>
                      </div>
                     <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                         <div class="num_rows mb-1">
                            <!--Show Numbers Of Rows -->
                            <select class="form-control" name="state"id="maxhold_tabRows" onChange="get_godown_lstdtls('hold_tab')">
                               <option value="10">10</option>
                               <option value="25">25</option>
                               <option value="50">50</option>
                               <option value="100">100</option>
                               <option value="200">200</option>
                               <option value="5000">Show ALL Rows</option>
                            </select>
                         </div>
                      </div>
                     <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-1 p-0">
                        <div class="mr-3">
                           <a class="btn btn-bitbucket pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                           <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                           
                           </span>
                        </div>
                     </div>
                  </div>
               </form>
            </div>
         </div>
         <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID_hold_tab">
               <thead class="bg-dark">
                  <tr>
                      <th id="id" class="sorting">SN</th>
                      <th id="prn" class="text-center sorting">Asset PR No</th>
                      <th id="date" class="text-center sorting">Date</th>
                      <th id="reqb" class="text-center sorting"> Request By</th>
                      <th id="reqf" class="text-center sorting"> Request For</th>
                      <th id="itemd" class="text-center sorting">Item Details</th>
                      <th id="cc" class="text-center sorting">Cost Center</th>
                      <th id="subp" class="text-center sorting">Sub Project</th>
                      <th id="loc" class="text-center sorting">Location</th>
                      <th id="sta" class="text-center sorting">Status</th>
                      <th id="pend" class="text-center sorting">Pending With</th>
                      <th id="sdate" class="text-center sorting">Approval date</th>
                      <th id="act" class="text-center sorting">Operation</th>
                  </tr>
               </thead>
               <tbody id="hold_data">
                  <?php 
                     $emp_id = $_SESSION['ERP_SESS_ID'];
                     $hold_result= "SELECT x.*,x.status as xstatus, x.stage_no as xstage, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.id,v.pname,u.aset_name,u.last_id,b.id,b.spname FROM aset_pr as x JOIN mstr_emp as z on x.req_by = z.id JOIN aset_pr_detail as u on x.id = u.last_id JOIN aset_item_creation as w on u.aset_name = w.id JOIN prj_project as v on x.project = v.id JOIN prj_subproject b on x.sub_prj = b.id JOIN (SELECT pr_id, MAX(time) AS max_time FROM aset_pr_req_to GROUP BY pr_id) latest_y ON x.id = latest_y.pr_id JOIN aset_pr_req_to y ON x.id = y.pr_id AND latest_y.max_time = y.time WHERE x.status = '4' AND (x.req_by = $emp_id OR y.req_by = $emp_id)";
                     ?> 
               </tbody>
            </table>
            <div id="rows_count1"></div>
         </div>
      </div>
   </div>
</div>
</div>
</div>

<script>
   $(document).ready(function() { 
             tab_listdata = 'pending_tab';
             $('#alltabValue').val(tab_listdata);
             get_godown_lstdtls(tab_listdata);
         });
   
   function get_godown_lstdtls(tab_listdata='',current='', start='') {
          $('#alltabValue').val(tab_listdata);
             if(tab_listdata == ''){
                 var tab_listdata = $('#alltabValue').val();
   
             }
   
   
     $('#listing_tableID td, #listing_tableID th').show();
     $('.table_column_filter .toggles :checkbox').prop('checked', true);
     // var limit = $('#maxRows').val();
     // var pgNo = current;

     var pgNo = current;
         var orderby = " GROUP BY x.aset_pr_no ORDER BY x.`id` DESC";
         var limit = $('#max'+tab_listdata+'Rows').val();
         var search_input_all = $('#search_'+tab_listdata).val();
            if (search_input_all !== undefined) {
                search_input_all = search_input_all.trim();  
            }
         console.log(search_input_all);
         var query ='';
     if(tab_listdata == 'pending_tab'){
        //var limit = $('#pending_maxRows').val();
       query = "<?php echo $pending_result; ?>";  
    } else if (tab_listdata == 'hold_tab') {
        //var limit = $('#hold_maxRows').val();
       query = "<?php echo $hold_result; ?>";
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
                query += " AND (x.`aset_pr_no` LIKE '%" + search_input_all + "%'||  x.`created_on` LIKE '%" + search_input_all + "%'||  z.`fullname` LIKE '%" + search_input_all + "%' ||  w.`name` LIKE '%" + search_input_all + "%' || b.`spname` LIKE '%" + search_input_all + "%' || x.`godown` LIKE '%" + search_input_all + "%'|| x.`status` LIKE '%" + search_input_all + "%'|| x.`created_on` LIKE '%" + search_input_all + "%')";
            }
        }


        //var limit = $('#maxRows').val();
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
               if(field=='subp'){
                  query += " GROUP BY x.aset_pr_no ORDER BY v.`pname`";
               }
               if(field=='loc'){
                  query += " GROUP BY x.aset_pr_no ORDER BY x.`godown`";
               }
               if(field=='sta'){
                  query += " GROUP BY x.aset_pr_no ORDER BY x.`status`";
               }
               if(field=='pend'){
                  query += " GROUP BY x.aset_pr_no ORDER BY x.`status`";
               }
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
         url: "<?php echo SITE_URL; ?>/basic/approvals/asset/get_pr_pagination.php", 
         method: "POST",
         data: {
            tab_listdata: tab_listdata,
             query: query,
             page: pgNo,
             limit: limit,
             pageName: 'pr_appr',
             start: start
         },
         beforeSend: function() {
             $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
         },                    
         success: function(data) {
             // console.log(data);
             var obj = jQuery.parseJSON(data);
             console.log(obj['tbl']);
             $('#pending_data').html(obj['tbl']);
             $('#hold_data').html(obj['tbl']);
             $('#rows_count').html(obj['pgHtml']);
             $('#rows_count1').html(obj['pgHtml']);
         }
     });
   }
   
   function navPage(current) {
     $('li.page-item').removeClass('active');              
     $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
     var tab_listdata = $('#alltabValue').val();
     get_godown_lstdtls(tab_listdata,current);
   }  

   $(document).on("click", '#listing_tableID_' + tab_listdata + ' th', function () {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID_' + tab_listdata + ' th').removeClass('desc').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#listing_tableID_' + tab_listdata + ' th').removeClass('desc').removeClass('asc');
            $(this).addClass('desc');
        }
        get_godown_lstdtls(tab_listdata);
    });      
</script>

<script type="text/javascript">
   $('#excelbtn').click(function(){
     $('#listing_tableID_' + tab_listdata).table2excel({
         exclude: ".oprtn",
         name: "Data",
         filename: "Procurement_pending_excel",
     });
 });
   
</script>
