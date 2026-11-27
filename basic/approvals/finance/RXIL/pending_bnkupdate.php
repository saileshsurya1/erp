<?php 
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include_once('../../../approvalmatrixfunction.php');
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
                          $update_type = isset($_GET['update_type']) ? $_GET['update_type'] : 'pending';
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                           $url = 'finance/RXIL/banker_update/pending_bnk_update.php';
                           $menuid = getMenuById($con,$url);
                           $table = "fin_rxil_bankerupdate";
                           $field = "status";
                           $field2 = "stage";
                           $sub_prjvar = '';
                           $crt_empid = "created_by";
                           $historytable = "fin_rxil_bankerupdate_histry";
                           $typefield = '';
                           $typevalue = '';
                           $dtlstable="fin_rxil_bankerupdate_histry";
                           $dtlsrefidcol = "bankerupdate_id";
                           $dtlsapprovercol = "approved_by";
                           $dtlsstatuscol = "app_status";
                           $tblid = 'id';
                           $amntfield = 'value';
                           $stageColNmHistory = "stage_no";
                           $totl = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable,$typefield,$typevalue,$dtlstable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory);
                           ?>
                     <a href="#tab-info-pending" data-toggle="tab" aria-expanded="false" id="pendingtab" onclick="get_erptable_lstdtls('pending_tab');"><b>My Pending(<?php echo $totl[0]; ?>)</b></a>
                 </li>
                  <li class="">
                  <?php
                     $sessionid = $_SESSION['ERP_SESS_ID'];
                     $result = mysqli_query($con,"SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_bankerupdate` x JOIN `fin_bankname` y ON x.`bank_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `prj_creditor` a ON x.`financer_id` = a.`id` JOIN (SELECT `bankerupdate_id`, MAX(created_on) AS max_time FROM `fin_rxil_bankerupdate_histry` GROUP BY `bankerupdate_id`) latest_c ON x.`id` = latest_c.`bankerupdate_id` JOIN `fin_rxil_bankerupdate_histry` c ON x.`id` = c.`bankerupdate_id` AND latest_c.max_time = c.`created_on` WHERE x.`status` = '4' AND c.`approved_by` = '$sessionid' ORDER BY x.id DESC");
                   // }
                  $total_results = mysqli_num_rows($result);
                  ?>
                  <a href="#tab-info-hold" data-toggle="tab" aria-expanded="false" id="holdtab" onclick="get_erptable_lstdtls('hold_tab');">My hold (<?php echo $total_results; ?>)</a>
               </li>
            </ul>
            <input type="hidden" name="alltabValue" id="alltabValue" value="">
         </div>
          <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <h4 class="fw-bolder m-0 pt-1 text-center">Pending Banker Update</h4>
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
                                 <input type="text" class="form-control" id="search_pending_tab" onkeyup="get_erptable_lstdtls('pending_tab')" placeholder="Search...">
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
                                  <select class="form-control" name="state"id="maxpending_tabRows" onChange="get_erptable_lstdtls('pending_tab')">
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
                              <div class="mt-1">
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
                         <th class="text-center" id="id">SL No</th>
                         <th class="text-center" id="creatby">Created By</th>
                         <th class="text-center" id="creaton">Created On</th>
                         <th class="text-center" id="financer">Financer</th>
                         <th class="text-center" id="bank">Banker</th>
                         <th class="text-center" id="inv" >Request Amount</th>
                         <th class="text-center" id="doa">Date Of Approval</th>
                         <th class="text-center" id="creditdays">Credit Days</th>
                         <th class="text-center" id="due_dt">Due Dates</th>
                         <th class="text-center" id="roi">Rate of interest</th>
                         <th class="text-center" id="interest">Interest Amount</th>
                         <th class="text-center" id="sts">Status</th>    
                         <th class="text-center" id="stg">Status By</th>
                         <th class="text-center" id="act">Operations</th>
                     </tr>
                  </thead>
                  <tbody id="pending_data">
                     <?php 
                        $stats = "(x.`status` = '0' OR x.`status` = '2')";
                        $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
                        
                        $result1 = mysqli_query($con, $sql);
                        $stage_details = mysqli_fetch_object($result1);
                        $stage_no = $stage_details->stage_no;
                        $prllel_id = $stage_details->is_parallel;
                        $min_amnt = $stage_details->min_amt;
                        $max_amnt = $stage_details->max_amt;
                        $totalapprovalstage = getTotalapprovalstage($con, $menuid,$min_amnt,$max_amnt);
                            if ($stage_no == 0) {
                            if ($prllel_id == '1') {
                                $stagevalue = $totalapprovalstage - 1;
                            
                             $pending_result= "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_bankerupdate` x,`fin_bankname` y,`mstr_emp` b,`prj_creditor` a WHERE x.`bank_id`=y.`id` AND x.`created_by`=b.`id` AND x.`financer_id` = a.`id` AND $stats AND (x.`stage` = '" . $stagevalue . "' OR x.`stage` < '" . $stagevalue . "')"; 
                         }else{

                            $pending_result= "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_bankerupdate` x,`fin_bankname` y,`mstr_emp` b,`prj_creditor` a WHERE x.`bank_id`=y.`id` AND x.`created_by`=b.`id` AND x.`financer_id` = a.`id` AND $stats "; 
                        }
                         } else {  
                            if ($prllel_id == '1') {
                                $stagevalue = $stage_no - 1;
                                $stageval = $totalapprovalstage - 1; 
                                $pending_result = "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_bankerupdate` x,`fin_bankname` y,`mstr_emp` b,`prj_creditor` a WHERE x.`bank_id`=y.`id` AND x.`created_by`=b.`id` AND x.`financer_id` = a.`id` AND $stats AND (x.stage = '" . $stagevalue . "' OR x.stage = '" . $stageval . "')";
                            }else{
                                $pending_result = "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_bankerupdate` x,`fin_bankname` y,`mstr_emp` b,`prj_creditor` a WHERE x.`bank_id`=y.`id` AND x.`created_by`=b.`id` AND x.`financer_id` = a.`id` AND $stats";
                            }       
                        }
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
                           <input type="text" class="form-control" id="search_hold_tab" onkeyup="get_erptable_lstdtls('pending_tab')" placeholder="Search...">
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
                            <select class="form-control" name="state"id="maxhold_tabRows" onChange="get_erptable_lstdtls('hold_tab')">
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
                         <th class="text-center" id="id">SL No</th>
                         <th class="text-center" id="creatby">Created By</th>
                         <th class="text-center" id="creaton">Created On</th>
                         <th class="text-center" id="financer">Financer</th>
                         <th class="text-center" id="bank">Banker</th>
                         <th class="text-center" id="inv" >Request Amount</th>
                         <th class="text-center" id="doa">Date Of Approval</th>
                         <th class="text-center" id="creditdays">Credit Days</th>
                         <th class="text-center" id="due_dt">Due Dates</th>
                         <th class="text-center" id="roi">Rate of interest</th>
                         <th class="text-center" id="interest">Interest Amount</th>
                         <th class="text-center" id="sts">Status</th>    
                         <th class="text-center" id="stg">Status By</th>
                         <th class="text-center" id="act">Operations</th>
                     </tr>
               </thead>
               <tbody id="hold_data">
                  <?php 
                     $sessionid = $_SESSION['ERP_SESS_ID'];
                     $hold_result= "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_bankerupdate` x JOIN `fin_bankname` y ON x.`bank_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `prj_creditor` a ON x.`financer_id` = a.`id` JOIN (SELECT `bankerupdate_id`, MAX(created_on) AS max_time FROM `fin_rxil_bankerupdate_histry` GROUP BY `bankerupdate_id`) latest_c ON x.`id` = latest_c.`bankerupdate_id` JOIN `fin_rxil_bankerupdate_histry` c ON x.`id` = c.`bankerupdate_id` AND latest_c.max_time = c.`created_on` WHERE x.`status` = '4' AND c.`approved_by` = '$sessionid'";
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
             get_erptable_lstdtls(tab_listdata);
         });
   
   function get_erptable_lstdtls(tab_listdata='',current='', start='') {
          $('#alltabValue').val(tab_listdata);
             if(tab_listdata == ''){
                 var tab_listdata = $('#alltabValue').val();
   
             }
   
   
     $('#listing_tableID td, #listing_tableID th').show();
     $('.table_column_filter .toggles :checkbox').prop('checked', true);
     // var limit = $('#maxRows').val();
     // var pgNo = current;

     var pgNo = current;
         var orderby = "  ORDER BY x.id DESC";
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
                    query += " AND (DATE(x.created_on) = '" + search_input_all1 + "' OR DATE(x.date_of_aprve) = '" + search_input_all1 + "' OR DATE(x.due_date) = '" + search_input_all1 + "')";

                    is_date = true;
                    break;
                }
            }
            if (!is_date) {
                query += " AND (y.bankname LIKE '%" + search_input_all + "%' || a.companynm LIKE '%" + search_input_all + "%'||  b.fullname LIKE '%" + search_input_all + "%'||  x.status LIKE '%" + search_input_all + "%' ||  x.credit_days LIKE '%" + search_input_all + "%' ||  x.rate_of_interest LIKE '%" + search_input_all + "%' ||  x.value LIKE '%" + search_input_all + "%' ||  x.interest_amount LIKE '%" + search_input_all + "%')";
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
                 sortby = " ORDER BY x.`id` DESC";
               }
               if(field=='creatby'){
                query += " ORDER BY x.created_by";
               }
               if(field=='creaton'){
                  query += " ORDER BY x.created_on";
               }
               if(field=='financer'){
                query += " ORDER BY x.financer_id";
               }
               if(field=='bank'){
                  query += " ORDER BY x.bank_id";
               }
               if(field=='inv'){
                  query += " ORDER BY x.value";
               }
               if(field=='doa'){
                  query += " ORDER BY x.date_of_aprve";
               }
               if(field=='creditdays'){
                query += " ORDER BY x.credit_days";
               }
               if(field=='due_dt'){
                  query += " ORDER BY x.due_date";
               }
               if(field=='roi'){
                  query += " ORDER BY x.rate_of_interest";
               }
               if(field=='interest'){
                  query += " ORDER BY x.interest_amount";
               }
               if(field=='sts'){
                  query += " ORDER BY x.id";
               }
               if(field=='stg'){
                  query += " ORDER BY x.id";
               }
               if(field=='id' || field=='act'){
                  query += " ORDER BY x.`id`";
               }
        query += sortby;
     $.ajax({
         url: "<?php echo SITE_URL; ?>/basic/approvals/finance/RXIL/bnkupdate_pagination.php", 
         method: "POST",
         data: {
            tab_listdata: tab_listdata,
             query: query,
             page: pgNo,
             limit: limit,
             pageName: 'discount_dtls',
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
     get_erptable_lstdtls(tab_listdata,current);
   }  

   $(document).on("click", '#listing_tableID_' + tab_listdata + ' th', function () {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID_' + tab_listdata + ' th').removeClass('desc').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#listing_tableID_' + tab_listdata + ' th').removeClass('desc').removeClass('asc');
            $(this).addClass('desc');
        }
        get_erptable_lstdtls(tab_listdata);
    });      
</script>

<script type="text/javascript">
   $('#excelbtn').click(function(){
     $('#listing_tableID_' + tab_listdata).table2excel({
         exclude: ".oprtn",
         name: "Data",
         filename: "Bankerupdate Pending",
     });
 });
   
</script>
