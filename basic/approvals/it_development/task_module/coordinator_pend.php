<?php 
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include_once('../../../workflownotif.php');
   include_once('../../../approvalmatrixfunction.php');
   // include_once('../../new_header.php');
   ?>
   <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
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
   <script src="../../basic/it_development/task_module/js/status.js"></script>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
       <div class="panel tabbed-panel panel-info">
          <div class="panel-heading clearfix p-0">
             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                <ul class="nav nav-tabs" id="tab">
                    <li class="active">
                     <?php
                        $assetID = ["74", "545", "579", "809"];
                        if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
                        $task_type = isset($_GET['task_type']) ? $_GET['task_type'] : 'all';
                        $result = mysqli_query($con,"SELECT x.id FROM it_dev_task_create x WHERE x.type=0 AND (x.status = '7' OR x.status = '12' OR x.status = '18') ORDER BY x.id DESC");
                        $total_results = mysqli_num_rows($result);
                        }
                        ?>
                      <a href="#listing_reqtab2" data-toggle="tab" aria-expanded="false" id="pendingtab" onclick="load_data('pending_tab');">My Pending<span class="badge"><?php echo $total_results; ?></span>
                      </a>
                    </li>  
                </ul>
             </div>
             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <center><h4 class="my-1 p-1 ">Coordinator Action</h4></center>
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
                               <th id="task" class="text-center sorting">Task Id</th>
                               <th id="taskcat" class="text-center sorting">Task Type</th>
                               <th id="type" class="text-center sorting">Type</th>
                               <th id="tile" class="text-center sorting">Title</th>
                               <th id="module" class="text-center sorting">Module</th>
                               <th id="submodule" class="text-center sorting">Sub Module</th>
                               <th id="devstat" class="text-center sorting">Development Status</th>
                               <th id="teststat" class="text-center sorting">Testing Status</th>
                               <th id="assgn" class="text-center sorting">Assignee</th>
                               <th id="expstdt" class="text-center sorting">Exp.Start Dt</th>
                               <th id="expnddt" class="text-center sorting">Exp.End Dt</th>
                               <th id="stdt" class="text-center sorting">Start Dt</th>
                               <th id="stat" class="text-center sorting">Status</th>
                               <th id="pend" class="text-center sorting">Pending with</th>
                               <th id="repo" class="text-center sorting">Reporter</th>
                               <th id="act" class="text-center sorting">Operation</th>
                             </tr>
                          </thead> 
                          <tbody id="pending_tab_data">
                               <?php 
                               $assetID = ["74", "545", "579", "809"];
                                 if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
                               $res= "SELECT x.*,y.id as yid,y.fullname as assignee,z.id as zid,z.fullname as zreporter FROM it_dev_task_create x,mstr_emp y,mstr_emp z WHERE x.assigned_to=y.id AND x.reporter=z.id AND x.type='0' AND (x.status = '7' OR x.status = '12' OR x.status = '18')"; 
                           }
                              ?> 
                       </table>
                       <div id="pending_tab_page"></div>
                   </div>
                  <div class="modal fade" id="myModal" role="dialog" aria-labelledby="myModalLabel">
                     <div class="modal-backdrop fade in"></div>
                     <div id="feedback-modal" class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-dark">
                              <button type="button" id="closebtn" class="close" data-dismiss="modal">&times;</button>
                              <h4 class="modal-title" id="myModalLabel" style="color:#333;"><b>Coordinator Action</b></h4>
                           </div>
                           <div class="modal-body" id="record_details">
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="modal fade" id="coorModal" role="dialog" aria-labelledby="coorModalLabel">
                     <div class="modal-backdrop fade in"></div>
                     <div id="feedback-modal" class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-dark">
                              <button type="button" id="closebtn" class="close" data-dismiss="modal">&times;</button>
                              <h4 class="modal-title" id="coorModalLabel" style="color:#333;"><b>Coordinator Action</b></h4>
                           </div>
                           <div class="modal-body" id="coor_details">
                           </div>
                        </div>
                     </div>
                  </div>
             </div>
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
         console.log(search_input_all);
         var query ='';
         if(tab_listdata == 'pending_tab'){
               query = "<?php echo $res; ?>"; 
            }
            // else if (tab_listdata == 'hold_tab') {
            //    query = "<?php echo $res_hold; ?>"; 
            // }
          if (search_input_all != '') {
           var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD','YYYY-MM-DD'];
           var is_date = false;
           for (var i = 0; i < possible_formats.length; i++) {
               var format = possible_formats[i];
               var date = moment(search_input_all, format, true);
               if (date.isValid()) {
                   var search_input_all1 = date.format('YYYY-MM-DD');
                   query += " AND (DATE(x.exp_start_date) = '" + search_input_all1 + "' OR DATE(x.exp_end_date) = '" + search_input_all1 + "')";
   
                   is_date = true;
                   break;
               }
           }
        
           if (!is_date) {
              query = addTaskTypeCondition(query, search_input_all);
   
              if (!is_date && ![
                     'To do',
                     'Inprogress',
                     'Live',
                     'Hold',
                     'TL Confirmation',
                     'Return To Developer',
                     'Testing Request',
                     'Live by TL',
                     'Assign Testing',
                     'Assign For Retest',
                     'Test By Self',
                     'Testing Completed',
                     'Raise Test Bug',
                     'Bug Fixed',
                     'Live by Coor',
                     'TL Pend',
                     'Developer Pend',
                     'Coordinator Pend',
                     'Tester Pend',
                     'Completed',
                     'Main Task',
                     'Sub Task',
                     'New',
                     'Modification',
                     'Rectification',
                     'Improvement',
                     'Complain',
                     'Backend Change',
                     'Right Change'
   
                 ].includes(search_input_all)) {
                  query = addGeneralCondition(query, search_input_all);
              }
   
              query = addStatusCondition(query, search_input_all);
              query = addpendStatusCondition(query, search_input_all);
              query = addTaskcategoryCondition(query, search_input_all);
          }
        }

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
                //sortby = " GROUP BY x.task_id ORDER BY x.`id` DESC";
                sortby = " ORDER BY x.`id` DESC";
              }
              if(field=='task'){
                 query += " ORDER BY x.task_id";
              }
              if(field=='taskcat'){
                 query += " ORDER BY x.task_category";
              } 
              if(field=='type'){
               query += " ORDER BY x.task_type";
              }
              if(field=='tile'){
                 query += " ORDER BY x.title";
              }
              if(field=='module'){
                 query += " ORDER BY x.modul";
              }
              if(field=='submodule'){
                 query += " ORDER BY x.sub_modul";
              }
              if(field=='devstat'){
               query += " ORDER BY x.status";
              }
              if(field=='teststat'){
                 query += " ORDER BY x.id";
              }
              if(field=='assgn'){
                 query += " ORDER BY x.assigned_to";
              }
              if(field=='expstdt'){
                 query += " ORDER BY x.exp_start_date";
              }
              if(field=='expnddt'){
                 query += " ORDER BY x.exp_end_date";
              }
              if(field=='stdt'){
                 query += " ORDER BY x.start_date";
              }
              if(field=='enddt'){
                 query += " ORDER BY x.end_date";
              }
              if(field=='acth'){
                 query += " ORDER BY x.id";
              }
              if(field=='stat'){
                 query += " ORDER BY x.id";
              }
              if(field=='pend'){
                 query += " ORDER BY x.id";
              }
              if(field=='repo'){
                 query += " ORDER BY x.reporter";
              }
              if(field=='id' || field=='act'){
                 query += " ORDER BY x.`id`";
              }
              
              
        query += sortby;
  
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/approvals/it_development/task_module/get_task_pagination.php", 
            method: "POST",
            data: {
                query: query,
                tab_listdata:tab_listdata,
                page: pgNo,
                limit: limit,
                pageName: 'reporter_pend',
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

    function addGeneralCondition(query, search_input_all) {
    query += " AND (x.task_id LIKE '%" + search_input_all + "%' OR x.title LIKE '%" + search_input_all + "%' OR y.fullname LIKE '%" + search_input_all + "%' OR z.fullname LIKE '%" + search_input_all + "%' OR x.modul LIKE '%" + search_input_all + "%' OR x.sub_modul LIKE '%" + search_input_all + "%')";
    return query;
}

function addStatusCondition(query, search_input_all) {
    var typeMap = {
        'To do': ['0'],
        'Inprogress': ['2'],
        'Live': ['1', '8', '17'],
        'Hold': ['3'],
        'TL Confirmation': ['5'],
        'Return To Developer': ['6', '11'],
        'Testing Request': ['7'],
        'Assign Testing': ['9'],
        'Assign For Retest': ['14', '15', '18'],
        'Test By Self': ['10', '16'],
        'Testing Completed': ['12'],
        'Raise Test Bug': ['13'],
        'Bug Fixed': ['19'],
    };

    if (search_input_all in typeMap) {
        var types = typeMap[search_input_all];

        if (types.length > 1) {
            query += " AND (x.status IN (" + types.map(type => "'" + type + "'").join(', ') + "))";
        } else {
            query += " AND (x.status = '" + types[0] + "')";
        }
    }
    return query;
}
function addpendStatusCondition(query, search_input_all) {
    var typeMap = {
        'TL Pend': '5',
        'Developer Pend': ['6', '11','17'],
        'Coordinator Pend': ['7','12','18'],
        'Tester Pend': ['9', '14', '15'], 
        'Completed': '1',
    };

    if (search_input_all in typeMap) {
        var types = typeMap[search_input_all];
        
        if (Array.isArray(types)) {
            query += " AND (x.status IN (" + types.map(type => "'" + type + "'").join(', ') + "))";
        } else {
            query += " AND (x.status = '" + types + "')";
        }
    }
    return query;
}

  </script>
 
<script>
   function reply_click(clicked_id) {
      var parameter = 'coordinator_pend';
       $.ajax({
           url: "it_development/task_module/task_detail_ajax.php",
           data: {
               clicked_id: clicked_id,
               parameter:parameter,
           },
           type: 'POST',
           success: function(data) {
               console.log(data);
               //$('#myModal').modal('show');
               $('#record_details').html(data);
           }
       });
   }
   function reply_click1(clicked_id) {
      var parameter = 'coor_pend';
       $.ajax({
           url: "it_development/task_module/task_detail_ajax.php",
           data: {
               clicked_id: clicked_id,
               parameter:parameter,
           },
           type: 'POST',
           success: function(data) {
               console.log(data);
               //$('#myModal').modal('show');
               $('#coor_details').html(data);
           }
       });
   }
</script>
