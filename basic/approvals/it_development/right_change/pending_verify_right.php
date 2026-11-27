<?php 
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include_once('../../../workflownotif.php');
   include_once('../../../approvalmatrixfunction.php');
   // include_once('../../new_header.php');
   ?>
   <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
   <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
   <!-- select2 CDN-->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
   <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
   <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                <ul class="nav nav-tabs" id="tab">
                    <li class="active">
                     <?php
                     $assetID = ["74", "545", "579", "809"];
                        if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
                            $result = mysqli_query($con,"SELECT x.id from it_dev_task_create x WHERE x.type=2 AND x.status ='10' AND x.task_id LIKE '%RC%' GROUP BY x.task_id ORDER BY x.`id` DESC");
                       
                             $total_results = mysqli_num_rows($result);
                         }
                     ?>
                      <a href="#listing_reqtab2" data-toggle="tab" aria-expanded="false" id="pendingtab" onclick="load_data('pending_tab');"><b>Coordinator action</b><span class="badge"><?php echo $total_results; ?></span>
                      </a>
                    </li>  
                    <li class="">
                     <?php
                     $session_id = $_SESSION['ERP_SESS_ID'];
                        $result = mysqli_query($con,"SELECT x.id from it_dev_task_create x WHERE x.type=2 AND x.assigned_by=$session_id AND x.status='12' AND x.task_id LIKE '%RC%' GROUP BY x.task_id ORDER BY x.`id` DESC");
                         $total_results = mysqli_num_rows($result);
                        ?>
                        <a href="#tab-info-hold" data-toggle="tab" aria-expanded="false" id="holdtab" onclick="load_data('hold_tab');"><b>User action</b><span class="badge"><?php echo $total_results; ?></span></a>
                    </li>
                </ul>
             </div>
             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <center><h4 class="my-1 p-1 ">Pending Verification List</h4></center>
                 <input type="hidden" name="alltabValue" id="alltabValue" value="">
             </div>
          </div>
          <!--...... table.... --> 
          <div class="panel-body p-0">
             <div class="tab-content">
                <div class="tab-pane fade active in" id="listing_reqtab2">
                   <div class="panel-heading">
                      <div class="row">
                         <form class="" name="search" method="get" action="">
                            <div class="form-row">
                              <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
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
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                              </div>
                           </div>
                               
                               <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                  <div class="num_rows mb-1">
                                     <!--Show Numbers Of Rows -->
                                     <select class="form-control" name="state"id="maxpending_tabRows" onChange="load_data('pending_tab')">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                        <option value="200">200</option>
                                        <option value="5000">Show ALL Rows</option>
                                     </select>
                                  </div>
                               </div>
                               <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                  <div class="input-group mb-1 custom-search-form">
                                    <input type="text" class="form-control" id="search_pending_tab" onkeyup="load_data('pending_tab')" placeholder="Search...">
                                    <span class="input-group-btn">
                                      <button class="btn btn-primary" type="button">
                                          <i class="fa fa-search"></i>
                                      </button>
                                    </span>
                                  </div>
                               </div>
                               <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-1 p-0">
                                  <a class="btn btn-bitbucket pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                                <th id="id" class="sorting">Slno</th>
                               <th id="reqno" class="text-center sorting">Request No</th>
                               <th id="reqby" class="text-center sorting">Request By</th>
                               <th id="reqdt" class="text-center sorting">Request Date</th>
                               <th id="reqty" class="text-center sorting">Requirement Type</th>
                               <th id="dervw" class="text-center sorting">Developer Review</th>
                               <th id="corvw" class="text-center sorting">Coordinator Review</th>
                               <th id="modul" class="text-center sorting">Module</th>
                               <th id="submodul" class="text-center sorting">Sub Module</th>
                               <th id="deve" class="text-center sorting">Developer</th>
                               <th id="lead" class="text-center sorting">Lead</th>
                               <th id="coor" class="text-center sorting">Coordinator</th>
                               <th id="assignto" class="text-center sorting">Assigned To Dev</th>
                               <th id="assignto" class="text-center sorting">Asgn To Dev</th>
                               <th id="assigndt" class="text-center sorting">Exp Start Dt</th>
                               <th id="stat" class="text-center sorting">Status</th>
                               <th id="pend" class="text-center sorting">Pending With</th>
                               <th id="act" class="text-center sorting">Operation</th>
                             </tr>
                          </thead> 
                          <tbody id="pending_tab_data">
                               <?php
                                 $assetID = ["74", "545", "579", "809"];
                                    if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) { 
                                     $res= "SELECT x.*,x.id as xid,x.status as xstatus,x.task_id as xtaskId,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,y.id,y.menu_nme,y.parent_id,z.id,z.menu_nme,d.id,d.task_id,d.messgae_by,d.flow_id,d.action,d.status FROM it_dev_task_create as x LEFT JOIN mstr_emp as a ON x.assigned_by=a.id LEFT JOIN master_menu as y ON x.modul=y.id LEFT JOIN master_menu as z ON x.sub_modul=z.id LEFT JOIN mstr_emp as b ON x.assigned_to=b.id LEFT JOIN mstr_emp as c ON x.reporter=c.id LEFT JOIN it_dev_rc_message as d ON x.id=d.task_id WHERE x.type=2 AND x.status ='10' AND x.task_id LIKE '%RC%'"; 
                                  }
                                 ?> 
                          </tbody>
                       </table>
                       <div id="pending_tab_page"></div>
                   </div>
                </div>
                <div class="tab-pane fade" id="tab-info-hold">
                   <div class="panel-heading">
                      <div class="row">
                         <form class="" name="search" method="get" action="">
                            <div class="form-row">
                              <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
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
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                              </div>
                           </div>
                               
                               <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                  <div class="num_rows mb-1">
                                     <!--Show Numbers Of Rows -->
                                     <select class="form-control" name="state" id="maxhold_tabRows" onChange="load_data('hold_tab')">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                        <option value="200">200</option>
                                        <option value="5000">Show ALL Rows</option>
                                     </select>
                                  </div>
                               </div>
                               <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                  <div class="input-group mb-1 custom-search-form">
                                    <input type="text" class="form-control" id="search_hold_tab" onkeyup="load_data('hold_tab');" placeholder="Search...">
                                    <span class="input-group-btn">
                                      <button class="btn btn-primary" type="button">
                                          <i class="fa fa-search"></i>
                                      </button>
                                    </span>
                                  </div>
                               </div>
                               <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-1 p-0">
                                  <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                                <th id="id" class="sorting">Slno</th>
                               <th id="reqno" class="text-center sorting">Request No</th>
                               <th id="reqby" class="text-center sorting">Request By</th>
                               <th id="reqdt" class="text-center sorting">Request Date</th>
                               <th id="reqty" class="text-center sorting">Requirement Type</th>
                               <th id="dervw" class="text-center sorting">Developer Review</th>
                               <th id="corvw" class="text-center sorting">Coordinator Review</th>
                               <th id="modul" class="text-center sorting">Module</th>
                               <th id="submodul" class="text-center sorting">Sub Module</th>
                               <th id="deve" class="text-center sorting">Developer</th>
                               <th id="lead" class="text-center sorting">Lead</th>
                               <th id="coor" class="text-center sorting">Coordinator</th>
                               <th id="assignto" class="text-center sorting">Assigned To Dev</th>
                               <th id="assigndt" class="text-center sorting">Assign Date</th>
                               <th id="solvedt" class="text-center sorting">Solve Date</th>
                               <th id="stat" class="text-center sorting">Status</th>
                               <th id="pend" class="text-center sorting">Pending With</th>
                               <th id="act" class="text-center sorting">Operation</th>
                             </tr>
                          </thead> 
                          <tbody id="hold_tab_data">
                            <?php 
                              $session_id = $_SESSION['ERP_SESS_ID'];
                              $res_hold= "SELECT x.*,x.id as xid,x.status as xstatus,x.task_id as xtaskId,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,y.id,y.menu_nme,y.parent_id,z.id,z.menu_nme,d.id,d.task_id,d.messgae_by,d.flow_id,d.action,d.status FROM it_dev_task_create as x LEFT JOIN mstr_emp as a ON x.assigned_by=a.id LEFT JOIN master_menu as y ON x.modul=y.id LEFT JOIN master_menu as z ON x.sub_modul=z.id LEFT JOIN mstr_emp as b ON x.assigned_to=b.id LEFT JOIN mstr_emp as c ON x.reporter=c.id LEFT JOIN it_dev_rc_message as d ON x.id=d.task_id WHERE x.type=2 AND x.assigned_by=$session_id AND x.status='12' AND x.task_id LIKE '%RC%'";
                              ?> 
                          </tbody>
                       </table>
                       <div id="hold_tab_page"></div>
                   </div>
                   
                </div>
             </div>
          </div>
       </div>
    </div>
<div class="modal fade" id="myModal" role="dialog" aria-labelledby="myModalLabel">
   <div class="modal-backdrop fade in"></div>
   <div id="feedback-modal" class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header bg-dark">
            <button type="button" id="closebtn" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title" id="myModalLabel" style="color:#333;"><b>Co-ordinator Action</b></h4>
         </div>
         <div class="modal-body" id="record_details">
         </div>
      </div>
   </div>
</div>
<div class="modal fade" id="userModal" role="dialog" aria-labelledby="userModalLabel">
   <div class="modal-backdrop fade in"></div>
   <div id="feedback-modal" class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header bg-dark">
            <button type="button" id="closebtn" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title" id="myModalLabel" style="color:#333;"><b>User Action</b></h4>
         </div>
         <div class="modal-body" id="user_record_details">
         </div>
      </div>
   </div>
</div>
   <script>
    $(document).ready(function(){
       tab_listdata = 'pending_tab';
        $('#alltabValue').val(tab_listdata);
        load_data(tab_listdata);
    }); 

    function load_data(tab_listdata='',current='', start='') {
        $('#alltabValue').val(tab_listdata);
          if(tab_listdata == ''){
              var tab_listdata = $('#alltabValue').val();
          }
         var pgNo = current;
         var orderby = " GROUP BY x.task_id ORDER BY x.`id` DESC";
         var limit = $('#max'+tab_listdata+'Rows').val();
         var search_input_all = $('#search_'+tab_listdata).val();
            if (search_input_all !== undefined) {
                search_input_all = search_input_all.trim();  
            }
         var query ='';
         if(tab_listdata == 'pending_tab'){
               query = "<?php echo $res; ?>"; 
            }else if (tab_listdata == 'hold_tab') {
               query = "<?php echo $res_hold; ?>"; 
            }
          if (search_input_all != '') {
            var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD','YYYY-MM-DD'];
            var is_date = false;
            for (var i = 0; i < possible_formats.length; i++) {
                var format = possible_formats[i];
                var date = moment(search_input_all, format, true);
                if (date.isValid()) {
                    var search_input_all1 = date.format('YYYY-MM-DD');
                    query += " AND DATE(x.created_on) = '" + search_input_all1 + "'";
                    is_date = true;
                    break;
                }
            }
            if (!is_date && search_input_all!='No Issue' && search_input_all!='Issue' && search_input_all!='Requirement' && search_input_all!='Modification' && search_input_all!='Improvement' && search_input_all!='User Isuue'&& search_input_all!='Approval Right Change' && search_input_all!='Inputter Right Change' && search_input_all!='Approval And Inputter Right Change' && search_input_all!='NO' && search_input_all!='YES' && search_input_all!='Sushanta ku Mohapatra' && search_input_all!='JANMEJAYA GIRI' && search_input_all!='Soumya Mohapatra' && search_input_all!='Soumitra Kumar Sahoo' ) {
                query += " AND (x.task_id LIKE '%" + search_input_all + "%'|| a.fullname LIKE '%" + search_input_all + "%'||  y.menu_nme LIKE '%" + search_input_all + "%' || b.fullname LIKE '%" + search_input_all + "%'|| c.fullname LIKE '%" + search_input_all + "%' || z.menu_nme LIKE '%" + search_input_all + "%' )";
            }
            if (!is_date && search_input_all=='Modification') {
                var type = '5';
                //query += " AND (d.review = " + type + ")";
                //query += "  AND d.id IN (SELECT MAX(id) FROM it_dev_bcrc_message WHERE review = " + type + ")";

                 query +=" AND d.id IN (SELECT MAX(id) FROM it_dev_rc_message WHERE action IN ('1','2','3','4','5','6','9','10','11') GROUP BY task_id ORDER BY id DESC)  AND (d.review =" + type + ")";
            }
            if (!is_date && search_input_all=='Issue') {
                var type = '3';
                query +=" AND d.id IN (SELECT MAX(id) FROM it_dev_rc_message WHERE action IN ('1','2','3','4','5','6','9','10','11') GROUP BY task_id ORDER BY id DESC)  AND (d.review =" + type + ")";
            }
            if (!is_date && search_input_all=='Improvement') {
                var type = '6';
                query +=" AND d.id IN (SELECT MAX(id) FROM it_dev_rc_message WHERE action IN ('1','2','3','4','5','6','9','10','11') GROUP BY task_id ORDER BY id DESC)  AND (d.review =" + type + ")";
            }
            if (!is_date && search_input_all=='No Issue') {
                var type = '1';
                query +=" AND d.id IN (SELECT MAX(id) FROM it_dev_rc_message WHERE action IN ('1','2','3','4','5','6','9','10','11') GROUP BY task_id ORDER BY id DESC)  AND (d.review =" + type + ")";
            }
            if (!is_date && search_input_all=='Requirement') {
                var type = '4';
                query +=" AND d.id IN (SELECT MAX(id) FROM it_dev_rc_message WHERE action IN ('1','2','3','4','5','6','9','10','11') GROUP BY task_id ORDER BY id DESC)  AND (d.review =" + type + ")";
            }
            if (!is_date && search_input_all=='User Isuue') {
                var type = '2';
                query +=" AND d.id IN (SELECT MAX(id) FROM it_dev_rc_message WHERE action IN ('1','2','3','4','5','6','9','10','11') GROUP BY task_id ORDER BY id DESC)  AND (d.review =" + type + ")";
            }
            if (!is_date && search_input_all=='Approval Right Change') {
                var type = '8';
                query += " AND (x.task_type  =" + type + ")";
            }
            if (!is_date && search_input_all=='Inputter Right Change') {
                var type = '9';
                query += " AND (x.task_type  =" + type + ")";
            }
            if (!is_date && search_input_all=='Approval And Inputter Right Change') {
                var type = '10';
                query += " AND (x.task_type  =" + type + ")";
            }
            if (!is_date && search_input_all === 'NO') {
                var type = '0';
                query += " AND (x.assigned_to = " + type + ")";
            }

            if (!is_date && search_input_all === 'YES') {
                var type = '0';
                query += " AND (x.assigned_to != " + type + ")";
            }
            if (!is_date) {
                var types = {
                    'Sushanta ku Mohapatra': '74',
                    'JANMEJAYA GIRI': '545',
                    'Soumya Mohapatra': '579',
                    'Soumitra Kumar Sahoo': '809'
                };
                if (types[search_input_all]) {
                    query +=" AND d.id IN (SELECT MAX(id) FROM it_dev_rc_message WHERE action IN ('1','2','3','4','5','6','9','10','11') GROUP BY task_id ORDER BY id DESC)  AND (d.messgae_by =" + types[search_input_all] + ")";
                }
            }

        }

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
                    sortby = " GROUP BY x.task_id ORDER BY x.`id` DESC";
                }
               if(field=='reqno'){
                  query += " GROUP BY x.task_id ORDER BY x.id";
               } 
               if(field=='reqby'){
                  query += " GROUP BY x.task_id ORDER BY a.fullname";
               } 
               if(field=='reqdt'){
                query += " GROUP BY x.task_id ORDER BY x.created_on";
               }
               if(field=='reqty'){
                  query += " GROUP BY x.task_id ORDER BY x.id";
               }
               if(field=='revw'){
                  query += " GROUP BY x.task_id ORDER BY x.id";
               }
               if(field=='modul'){
                query += " GROUP BY x.task_id ORDER BY y.menu_nme";
               }
               if(field=='submodul'){
                  query += " GROUP BY x.task_id ORDER BY z.menu_nme";
               }
               if(field=='deve'){
                  query += " GROUP BY x.task_id ORDER BY b.fullname";
               }
               if(field=='lead'){
                  query += " GROUP BY x.task_id ORDER BY c.fullname";
               }
               if(field=='coor'){
                  query += " GROUP BY x.task_id ORDER BY x.id";
               }
               if(field=='assignto'){
                  query += " GROUP BY x.task_id ORDER BY x.id";
               }
               if(field=='assigndt'){
                  query += " GROUP BY x.task_id ORDER BY x.exp_start_date";
               }
               if(field=='solvedt'){
                  query += " GROUP BY x.task_id ORDER BY x.exp_end_date";
               }
               if(field=='stat'){
                  query += " GROUP BY x.task_id ORDER BY x.status";
               }
               if(field=='pend'){
                  query += " GROUP BY x.task_id ORDER BY c.fullname";
               }
               if(field=='id' || field=='act'){
                  query += " GROUP BY x.task_id ORDER BY x.`id`";
               }
              
        query += sortby;
  
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/approvals/it_development/right_change/get_right_pagination.php", 
            method: "POST",
            data: {
                query: query,
                tab_listdata:tab_listdata,
                page: pgNo,
                limit: limit,
                pageName: 'pending_verify',
                start: start
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },                    
           success: function(data) {
              // console.log(data);
              var obj = jQuery.parseJSON(data);
              $('#' + tab_listdata + '_data').html(obj['tbl']);
              $('#' + tab_listdata + '_page').html(obj['pgHtml']);
          }

        });
    }
    
    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        var tab_listdata = $('#alltabValue').val();
        load_data(tab_listdata, current);
    }

    $(document).on("click", '#listing_tableID_' + tab_listdata + ' th', function () {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID_' + tab_listdata + ' th').removeClass('desc').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#listing_tableID_' + tab_listdata + ' th').removeClass('desc').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data(tab_listdata);
    });

  </script>
  <script>
   function reply_click(button) {
         var clicked_id = button.id;
         var dev_revw = button.getAttribute('dev_revw');
         var parameter = 'pending_coor_verification';
       $.ajax({
           url: "it_development/right_change/rightchange_ajax.php",
           data: {
               clicked_id: clicked_id,
               dev_revw:dev_revw,
               parameter:parameter,
           },
           type: 'POST',
           success: function(data) {
               $('#record_details').html(data);
               var selectElement = document.getElementById('dev_revw');
               if (dev_revw) {
                  for (var i = 0; i < selectElement.options.length; i++) {
                      if (selectElement.options[i].value == dev_revw) {
                          selectElement.selectedIndex = i;
                          break;
                      }
                  }
                  var event = new Event('change');
                  selectElement.dispatchEvent(event);
               }
            }
       });
   }
</script>

<script>
   function reply_click1(userclicked_id) {
      var parameter = 'pending_user_verification';
       $.ajax({
           url: "it_development/right_change/rightchange_ajax.php",
           data: {
               userclicked_id: userclicked_id,
               parameter:parameter,
           },
           type: 'POST',
           success: function(data) {
               $('#user_record_details').html(data);
           }
       });
   }
</script>
  

