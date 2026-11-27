<?php 
      require_once('../../../auth.php');
      require_once('../../../config.php');
      include_once('../../../workflownotif.php');
      include_once('../../../approvalmatrixfunction.php');
      // include_once('../../new_header.php');
 ?>
 <?php
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $maintable = "hr_dpr_emp_cancel";
  $histrytable = "hr_dpr_emp_cancel_history";
  $status = "status";
  $stage = "stage";
  $created_by = "created_by";
  $url = "master_hr/dpr_relax/dpr_emp_all_list.php";
  $menuid = getMenuById($con, $url);
  $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

  if ($pending_count[0] > 0) {
      $pcount = $pending_count[0];
  } else {
      $pcount = 0;
  } 

  $hold = mysqli_query($con, "SELECT * FROM hr_dpr_emp_cancel WHERE created_on<>'0000-00-00 00:00:00' AND status = '4' AND id IN (SELECT cancel_dpr_id FROM hr_dpr_emp_cancel_history WHERE action_by = '$sessionid' ORDER BY id DESC)");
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
                <h4 class="my-1 p-1 ">Pending DPR Cancel Relaxation</h4>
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
                                <th id="id" class="text-center sorting sk1" onclick="sorting_fn(1);">SN</th>
                                <th id="cancel_request_no" class="text-center sorting sk2" onclick="sorting_fn(2);">Cancel Request No</th>
                                <th id="request_no" class="text-center sorting sk3" onclick="sorting_fn(3);">Relaxation Request No</th>
                                <th id="id" class="text-center sorting sk4" onclick="sorting_fn(4);">No of Employees</th>
                                <th id="created_by" class="text-center sorting sk5" onclick="sorting_fn(5);">Created By</th>
                                <th id="id" class="text-center sorting sk6" onclick="sorting_fn(6);">Status</th>
                                <th id="id" class="text-center sorting sk7" onclick="sorting_fn(7);">Status By</th>
                                <th id="created_on" class="text-center sorting sk8" onclick="sorting_fn(8);">Created On</th>
                                <th class="text-center sorting">Action</th>
                             </tr>
                          </thead> 
                          <tbody id="pending_tab_data">
                               <?php 
                                  $res= "SELECT * FROM hr_dpr_emp_cancel WHERE created_on<>'0000-00-00 00:00:' AND status IN ('0','2')";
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
                                <th id="id" class="text-center sorting sk1" onclick="sorting_fn(1);">SN</th>
                                <th id="cancel_request_no" class="text-center sorting sk2" onclick="sorting_fn(2);">Cancel Request No</th>
                                <th id="request_no" class="text-center sorting sk3" onclick="sorting_fn(3);">Relaxation Request No</th>
                                <th id="id" class="text-center sorting sk4" onclick="sorting_fn(4);">No of Employees</th>
                                <th id="created_by" class="text-center sorting sk5" onclick="sorting_fn(5);">Created By</th>
                                <th id="id" class="text-center sorting sk6" onclick="sorting_fn(6);">Status</th>
                                <th id="id" class="text-center sorting sk7" onclick="sorting_fn(7);">Status By</th>
                                <th id="created_on" class="text-center sorting sk8" onclick="sorting_fn(8);">Created On</th>
                                <th class="text-center sorting">Action</th>
                             </tr>
                          </thead> 
                          <tbody id="hold_tab_data">
                            <?php 
                              $res_hold = "SELECT * FROM hr_dpr_emp_cancel WHERE created_on<>'0000-00-00 00:00:00' AND status = '4' AND id IN (SELECT cancel_dpr_id FROM hr_dpr_emp_cancel_history WHERE action_by = '$sessionid' ORDER BY id DESC)";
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
        var tab_listdata = 'pending_tab';
        $('#alltabValue').val(tab_listdata);
        load_data(tab_listdata);
        localStorage.setItem("tab_listdata", tab_listdata); //---Mandatory
    }
    function load_data(tab_listdata='',current='', start='') {
        $('#alltabValue').val(tab_listdata);
        if(tab_listdata == ''){
          var tab_listdata = $('#alltabValue').val();
        }
        localStorage.setItem("tab_listdata", tab_listdata); //---Mandatory
        var pgNo = current;
        var orderby = " ORDER BY x.`id` DESC";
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
        if (search_input_all !== '') {
            var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
            var is_date = false;
            for (var i = 0; i < possible_formats.length; i++) {
                var format = possible_formats[i]; 
                var date = moment(search_input_all, format, true);
                ;
                if (date.isValid()) {
                    var search_input_all1 = date.format('YYYY-MM-DD');
                    query += "AND (DATE(x.created_on) = '" + search_input_all1 + "' OR DATE(x.so_date) = '" + search_input_all1 + "')";
                    is_date = true;
                    break;
                }
            }
            if (!is_date) {
              query += " AND (request_no LIKE '%" + search_input_all + "%' || from_date LIKE '%" + search_input_all + "%' || last_relaxation_date LIKE '%" + search_input_all + "%' || created_on LIKE '%" + search_input_all + "%')";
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
            sortby = " ORDER BY `id` DESC";
        }
        if (field == 'id') {
            query += " ORDER BY `id`";
        }
        if (field == 'cancel_request_no') {
            query += " ORDER BY `cancel_request_no`";
        }
        if (field == 'request_no') {
            query += " ORDER BY `request_no`";
        }
        if (field == 'created_by') {
            query += " ORDER BY `created_by`";
        }
        if (field == 'crtd_on') {
            query += " ORDER BY `created_on`";
        }
        query += sortby;
        
        console.log('query : '+query);
        
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/approvals/master/dpr_relax/get_cncl_pagination.php", 
            method: "POST",
            data: {
                query: query,
                tab_listdata:tab_listdata,
                page: pgNo,
                limit: limit,
                pageName: 'approvePending',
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
    function sorting_fn(n){ //---Sanjaya
        var tab_listdata = localStorage.getItem("tab_listdata");
        $('#listing_tableID_' + tab_listdata + ' th').removeClass('desc').removeClass('asc');
        if ($('.sk'+n).hasClass('desc')) {
            $('#listing_tableID_' + tab_listdata + ' th').removeClass('desc').removeClass('asc');
            $('.sk'+n).addClass('asc');
        } else {
            $('#listing_tableID_' + tab_listdata + ' th').removeClass('desc').removeClass('asc');
            $('.sk'+n).addClass('desc');
        }
        load_data(tab_listdata);
    }
  </script>
   

