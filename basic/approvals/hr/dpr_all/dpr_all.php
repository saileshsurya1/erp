<?php 
      require_once('../../../auth.php');
      require_once('../../../config.php');
      include_once('../../../workflownotif.php');
      include_once('../../../approvalmatrixfunction.php');
      // include_once('../../new_header.php');
 ?>
 <?php
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $maintable = "hr_emp_dpr";
  $histrytable = "hr_emp_dpr_history";
  $status = "app_status";
  $stage = "stage";
  $created_by = "created_by";
  $url = "hr/dpr_all/approval_dpr.php?lo_type=pending";
  $menuid = getMenuById($con, $url);
  /*
  $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

  if ($pending_count[0] > 0) {
      $pcount = $pending_count[0];
  } else {
      $pcount = 0;
  }
  */
  
  //-----------06-03-2025 Start
    $res= mysqli_query($con, "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name` FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.`app_status` IN ( '0','2')");
    $sl = 0;
    while ($fetch = mysqli_fetch_object($res)) {
        $stat = $fetch->app_status;
        $stage_no = $fetch->stage;
        $dt = $fetch->created_on;
        $datefomat = getdateformat($con); //D-M-Y
        $dts = date($datefomat, strtotime($dt));
        $table = "hr_emp_dpr_history";
        $fieldname = "dpr_id";
        $refid = $fetch->x_id;
        $refcolmn = "app_status";
        $getfield = "stage_remark";
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $approver_array = array();
        $project_id = '';
        $subproj_id = '';
        $request_amount ='';
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
        $approver_array[] = $employeeid;
        // if ($lo_type == 'pending'){
            //---------New Added
            if (in_array(1, $approver_array)) {
                array_push($approver_array, 42);
            }
            if (in_array(1, $approver_array)) {
                array_push($approver_array, 895);
            }
            if (in_array(1, $approver_array)) {
                array_push($approver_array, 12);
            }
            $employees = implode(",", $approver_array);
            $approver_values = explode(',', $employees);
            //---------New Added
            if (in_array($sessionid, $approver_values)) {
                $sl++;
            }
        // }
    }
    $pcount = $sl;
    //-----------06-03-2025 End

  $hold = mysqli_query($con, "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name` FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.`app_status`='4' AND x.`action_by` = '$sessionid'");

    // $tot__recheck = mysqli_num_rows($recheck);
    $tot_hold = mysqli_num_rows($hold);
?>
 <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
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
 @media (min-width: 320px) and (max-width: 480px){
  #listing_tableID_pending_tab,#listing_tableID_hold_tab thead{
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
                      <a href="#listing_reqtab2" data-toggle="tab" aria-expanded="false" id="pendingtab" onclick="load_data('pending_tab');">Pending<span class="badge"><?php echo $pcount; ?></span>
                      </a>
                    </li>  
                    <li class="">
                        <a href="#tab-info-hold" data-toggle="tab" aria-expanded="false" id="holdtab" onclick="load_data('hold_tab');">Hold <span class="badge"><?php echo $tot_hold; ?></span></a>
                    </li>
                </ul>
             </div>
             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <h4 class="my-1 p-1 ">Pending DPR</h4>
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
                               <div class="col-lg-2 col-md-1 col-sm-3 col-xs-6">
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
                               <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-1 p-0">
                                  <a class="btn btn-bitbucket pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                               </div>
                            </div>
                         </form>
                      </div>
                   </div>
                   <div class="table-responsive">
                       <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID_pending_tab">
                          <thead class="bg-dark">
                             <tr>
                                <th id="id" class="text-center sorting">SL.NO</th>
                                <th id="d_date" class="text-center sorting">DPR DATE</th>
                                <th id="emp" class="text-center sorting">EMP NAME</th>
                                <th id="em_id" class="text-center sorting">EMP ID</th>
                                <th id="uni" class="text-center sorting">UBIQUE ID</th>
                                <th id="dep" class="text-center sorting">DEPARTMENT</th>
                                <th id="org" class="text-center sorting">ORGANIZATION</th>
                                <th id="prj" class="text-center sorting">PROJECT</th>
                                <th id="subprj" class="text-center sorting">SUB_PROJECT</th>
                                <th id="bu" class="text-center sorting">BU_UNIT</th>
                                <th id="p_by" class="text-center sorting">PROCESSED BY</th>
                                <th id="sta" class="text-center sorting">STATUS</th>
                                <th id="c_on" class="text-center sorting">CREATED ON</th>
                                <th id="stg" class="text-center sorting">STAGE</th>
                                <th id="act" class="text-center sorting">ACTION</th>
                             </tr>
                          </thead> 
                          <tbody id="pending_tab_data">
                               <?php 
                                  $res= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name` FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.`app_status` IN ( '0','2')";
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
                               <div class="col-lg-2 col-md-1 col-sm-3 col-xs-6">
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
                               <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-1 p-0">
                                  <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                               </div>
                            </div>
                         </form>
                      </div>
                   </div>
                   <div class="table-responsive">
                       <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID_hold_tab">
                          <thead class="bg-dark">
                               <tr>
                                <th id="id" class="text-center sorting">SL.NO</th>
                                <th id="d_date" class="text-center sorting">DPR DATE</th>
                                <th id="emp" class="text-center sorting">EMP NAME</th>
                                <th id="em_id" class="text-center sorting">EMP ID</th>
                                <th id="uni" class="text-center sorting">UBIQUE ID</th>
                                <th id="dep" class="text-center sorting">DEPARTMENT</th>
                                <th id="org" class="text-center sorting">ORGANIZATION</th>
                                <th id="prj" class="text-center sorting">PROJECT</th>
                                <th id="subprj" class="text-center sorting">SUB_PROJECT</th>
                                <th id="bu" class="text-center sorting">BU_UNIT</th>
                                <th id="p_by" class="text-center sorting">PROCESSED BY</th>
                                <th id="sta" class="text-center sorting">STATUS</th>
                                <th id="c_on" class="text-center sorting">CREATED ON</th>
                                <th id="stg" class="text-center sorting">STAGE</th>
                                <th id="act" class="text-center sorting">ACTION</th>
                             </tr>
                          </thead> 
                          <tbody id="hold_tab_data">
                            <?php 
                              $res_hold= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name` FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.`app_status`='4' AND x.`action_by` = '$sessionid'";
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
         var orderby = " ORDER BY x.`id` DESC";
         var limit = $('#max'+tab_listdata+'Rows').val();
         var search_input_all = $('#search_'+tab_listdata).val();
            if (search_input_all !== undefined) {
                search_input_all = search_input_all.trim();  
            }
         console.log(search_input_all);
         var query ='';
         if(tab_listdata == 'pending_tab'){
               query = "<?php echo $res; ?>"; 
            }else if (tab_listdata == 'hold_tab') {
               query = "<?php echo $res_hold; ?>"; 
            }
           if (search_input_all !== '') {
              var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
              var is_date = false;
              
              for (var i = 0; i < possible_formats.length; i++) {
                  var format = possible_formats[i];
                  var date = moment(search_input_all, format, true);
                  
                  if (date.isValid()) {
                      var search_input_all1 = date.format('YYYY-MM-DD');
                      query += "AND (DATE(x.created_on) = '" + search_input_all1 + "' OR DATE(x.dpr_date) = '" + search_input_all1 + "')";
                      is_date = true;
                      break;
                  }
              }

              if (!is_date) {
                  if (search_input_all == 'N/A') {
                    query += " AND y.bu_name ='0' ";
                  } else {
                    query += " AND (x.unique_id LIKE '%" + search_input_all + "%' || a.fullname LIKE '%" + search_input_all + "%' || dept_name LIKE '%" + search_input_all + "%' || organisation LIKE '%" + search_input_all + "%' || pname LIKE '%" + search_input_all + "%' || spname LIKE '%" + search_input_all + "%' || unit_name LIKE '%" + search_input_all + "%' || b.fullname LIKE '%" + search_input_all + "%' || x.employee_id LIKE '%" + search_input_all + "%')";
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
                  sortby = " ORDER BY x.`id` DESC";
              }
              if (field == 'emp') {
                  query += " ORDER BY emp_name";
              }
              if (field == 'uni') {
                  query += " ORDER BY x.`unique_id`";
              }
              if (field == 'dep') {
                  query += " ORDER BY dept_name";
              }
              if (field == 'org') {
                  query += " ORDER BY organisation";
              }
              if (field == 'prj') {
                  query += " ORDER BY pname";
              }
              if (field == 'subprj') {
                  query += " ORDER BY spname";
              }
              if (field == 'bu') {
                  query += " ORDER BY unit_name";
              }
              if (field == 'p_by') {
                  query += " ORDER BY c_by";
              }
              if (field == 'c_on') {
                  query += " ORDER BY x.`created_on`";
              }
              if (field == 'd_date') {
                  query += " ORDER BY x.`dpr_date`";
              }
              if (field == 'em_id') {
                  query += " ORDER BY x.`employee_id`";
              }
              if (field == 'id' || field == 'act' || field == 'sta' || field == 'stg') {
                  query += " ORDER BY x.`id`";
              }
              
        query += sortby;
  
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/approvals/hr/dpr_all/get_pagination.php", 
            method: "POST",
            data: {
                query: query,
                tab_listdata:tab_listdata,
                page: pgNo,
                limit: limit,
                pageName: 'dpr_all',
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
   

