<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');
    include_once('../../../approvalmatrixfunction.php');
 ?>
 <?php
     ////-pending -////
    $menulink_url = 'project/panel/mange_orderRececipt/pending_orderRecipt_updt.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id

    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $query = "SELECT t.* FROM ( 
            (SELECT x.prj_order_id AS id, x.prj_id, x.client_id, x.subprj_id, p.pname, f.companynm,s.spname FROM `prj_order_update_dtls` x 
            LEFT JOIN `prj_project` p ON x.`prj_id` = p.`id` 
            INNER JOIN `prj_subproject` s ON x.`subprj_id` = s.`id` 
            LEFT JOIN `fin_customers` f ON x.`client_id`=f.`id` 
            WHERE x.status ='1' AND x.`approval_status` IN ('0','2')
            )
            UNION
            (SELECT x.prj_order_id AS id, x.prj_id, x.client_id, x.subprj_id, p.pname, f.companynm,s.spname FROM `prj_order_update_dtls_replecement` x 
            LEFT JOIN `prj_project` p ON x.`prj_id` = p.`id` 
            INNER JOIN `prj_subproject` s ON x.`subprj_id` = s.`id` 
            LEFT JOIN `fin_customers` f ON x.`client_id`=f.`id` 
            WHERE x.status ='1' AND x.`approval_status` IN ('0','2') 
            )
        ) AS t 
        ORDER BY t.`id` desc";

    $statement = mysqli_query($con, $query);
    $cntapprvrs = 0;
    while($fetch = $statement->fetch_object()){
        $main_id = $fetch->id;
        $project_id = $fetch->prj_id;
        $sub_project_id= $fetch->subprj_id;

        //- status with 
        $histrytable = "prj_order_updatedtls_apvl_histry"; //- history table 
        $history_fornid = "prj_order_id"; //- history table foreign id 
        //$maintbl_id = $main_id; // - main table id
        $histry_apvlid = "apvl_id"; //= history table approval by id
        $histry_act_status = 'approve_status'; //= history table where approval status store
        $histry_remrk = "remark"; //history table 

        $get_pend1 = mysqli_query($con, "SELECT COUNT(id) AS total_records FROM `prj_order_update_dtls` WHERE `prj_order_id`='$main_id' AND `approval_status` NOT IN('1', '6') ");
        $row = mysqli_fetch_object($get_pend1);
        $total_records = $row->total_records;

        if ($total_records > 0) {
            // Data exists in the second table
            $get_pend2 = mysqli_query($con, "SELECT approval_status, stage_no, created_by FROM `prj_order_update_dtls` WHERE `prj_order_id`='$main_id' ORDER BY id DESC LIMIT 1 ");
            $ftch_pend = mysqli_fetch_object($get_pend2);
            $approval_status = $ftch_pend->approval_status;
            $stage_no = $ftch_pend->stage_no;
            $created_by = $ftch_pend->created_by;
            $deptid = getdeptid($con, $created_by); //- department id 
        }else {
            //- third table data check 
            $get_pend1 = mysqli_query($con, "SELECT COUNT(id) AS total_records FROM `prj_order_update_dtls_replecement` WHERE `prj_order_id`='$main_id' AND approval_status!='1' ");
            $row = mysqli_fetch_object($get_pend1);
            $total_records = $row->total_records;
            if ($total_records > 0) {
                // Data exists in the second table
                $get_pend2 = mysqli_query($con, "SELECT approval_status, stage_no, created_by FROM `prj_order_update_dtls_replecement` WHERE `prj_order_id`='$main_id' AND approval_status!='6' ORDER BY id DESC LIMIT 1 ");
                $ftch_pend = mysqli_fetch_object($get_pend2);
                $approval_status = $ftch_pend->approval_status;
                $stage_no = $ftch_pend->stage_no;
                $created_by = $ftch_pend->created_by;
                $deptid = getdeptid($con, $created_by); //- department id 
            }
        }
        $approver =  checkbutton($con, $menuid, $stage_no, $approval_status, $project_id, $sub_project_id, $deptid, "", $histrytable='', $history_fornid='', $main_id='',$histry_apvlid='', $histry_act_status='', $created_by);

        $approvers_array = explode(",", $approver);
        if (in_array($sessionid, $approvers_array) && ($approval_status == 0 || $approval_status == 2)) {
            $cntapprvrs ++;
        }
        
    }
    //==== For Hold 
    $query1 = "SELECT t.* FROM ( 
            (SELECT x.prj_order_id AS id, x.prj_id, x.client_id, x.subprj_id, p.pname, f.companynm,s.spname FROM `prj_order_update_dtls` x 
            LEFT JOIN `prj_project` p ON x.`prj_id` = p.`id` 
            INNER JOIN `prj_subproject` s ON x.`subprj_id` = s.`id` 
            LEFT JOIN `fin_customers` f ON x.`client_id`=f.`id` 
            WHERE x.status ='1' AND x.`approval_status`='4' AND x.`approve_by`='$sessionid' 
            )
            UNION
            (SELECT x.prj_order_id AS id, x.prj_id, x.client_id, x.subprj_id, p.pname, f.companynm,s.spname FROM `prj_order_update_dtls_replecement` x 
            LEFT JOIN `prj_project` p ON x.`prj_id` = p.`id` 
            INNER JOIN `prj_subproject` s ON x.`subprj_id` = s.`id` 
            LEFT JOIN `fin_customers` f ON x.`client_id`=f.`id` 
            WHERE x.status ='1' AND x.`approval_status`='4' AND x.`approve_by`='$sessionid'  
            )
        ) AS t 
        ORDER BY t.`id` DESC";

    $statement1 = mysqli_query($con, $query1);
    $holdcount = mysqli_num_rows($statement1);
    //$holdcount;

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
      #listing_tableIDs th.actv,
      #listing_tableIDs td.actv {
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
      #listing_tableIDs thead{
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
    </style>

    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
        <div class="panel tabbed-panel panel-info">
            <div class="panel-heading clearfix p-0">
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                    <ul class="nav nav-tabs" id="tab">
                        <li class="active">
                            <a href="#pending_all" data-toggle="tab" aria-expanded="false" id="pendingtab" onclick="load_data('pending_tab');">Pending<span class="badge"><?php echo $cntapprvrs; ?></span>
                          </a>
                        </li> 
                        <li class="">
                            <a href="#hold_all" data-toggle="tab" aria-expanded="false" id="holdtab" onclick="load_data('hold_tab');">Hold <span class="badge"><?php echo $holdcount; ?></span></a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <h5 class="fw-bolder m-0 pt-1 text-center">Manage Order Receipt Update Details</h5>
                </div>
                <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                    <div class="list_icon text-right mr-1">
                        <input type="hidden" name="alltabValue" id="alltabValue" value="">
                        <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid;?>">
                        <!-- <a class="btn btn-social-icon" id="excelbtn" data-toggle="tooltip" data-placement="top" title="Download Excel" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                       
                    </div>
                </div>
            </div>
            <!--...... Hold Tab.... --> 
            <div class="panel-body p-0">
                <div class="tab-content">
                    <div class="tab-pane fade active in" id="pending_all">
                        <div class="panel-heading">
                            <div class="row">
                                <form class="" name="search" method="get" action="">
                                    <div class="form-row">
                                        <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                            <div class="input-group mb-1 custom-search-form">
                                                <input type="text" class="form-control" id="search_input_all" onkeyup="load_data('pending_tab')" placeholder="Search...">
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
                                                <select class="form-control" name="state"id="maxRows" onChange="load_data('pending_tab')">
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
                            <table class="table table-striped table-bordered table-hover w-100" id="listing_tableIDs">
                                <thead class="bg-dark">
                                    <tr>
                                        <th>Sl. No.</th>
                                        <th>Organisation</th>
                                        <th>Project</th>
                                        <th>Sub Project</th>
                                        <th>Client Name</th>
                                        <th>Status</th>
                                        <th>Status With</th>
                                        <th>Operations</th>
                                        <!-- <input type="hidden" id="col" name="col" value="">
                                        <input type="hidden" id="ord" name="ord" value="desc"> -->
                                    </tr>
                                </thead> 
                                <tbody id="tab_data">
                                  </tbody>
                            </table>
                            <div id="rowCount"></div>
                        </div>
                    </div>
                    <!-- <div class="tab-pane fade" id="hold_all">
                       <div class="panel-heading">
                          <div class="row">
                             <form class="" name="search" method="get" action="">
                                <div class="form-row">
                                   <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                      <div class="input-group mb-1 custom-search-form">
                                        <input type="text" class="form-control" id="hold_tab_search" onkeyup="load_data('hold_tab')" placeholder="Search...">
                                        <span class="input-group-btn">
                                          <button class="btn btn-primary" type="button">
                                              <i class="fa fa-search"></i>
                                          </button>
                                        </span>
                                      </div>
                                   </div>
                                   <div class="col-lg-2 col-md-1 col-sm-3 col-xs-6">
                                      <div class="num_rows mb-1">-->
                                         <!--Show Numbers Of Rows -->
                                         <!--<select class="form-control" name="state" id="maxRows" onChange="load_data('hold_tab')">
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
                           <table class="table table-striped table-bordered table-hover w-100" id="hold_tab_listing">
                              <thead class="bg-dark">
                                 <tr>
                                     <th class="">Slno</th>
                                     <th class="text-center ">Processed By</th>
                                     <th class="text-center" >Department Name</th>
                                     <th class="text-center ">Status</th>
                                     <th class="text-center ">Created On</th>
                                     <th class="text-center ">Stage</th>
                                     <th class="text-center ">Action</th>
                                 </tr>
                              </thead> 
                              <tbody id="hold_tab_data">
                                <?php 
                                  //$res_hold= "SELECT x.*, z.`fullname`, y.`action_by` FROM `hr_department` x JOIN `mstr_emp` z ON x.`created_by` = z.`id` JOIN (SELECT `dept_id`, MAX(`created_on`) AS max_created_on FROM `hr_department_msg_dtls` GROUP BY `dept_id`) latest_y ON x.`id` = latest_y.`dept_id` JOIN `hr_department_msg_dtls` y ON x.`id` = y.`dept_id` AND latest_y.`max_created_on` = y.`created_on` WHERE x.`app_status` = '4' AND y.`action_by` = '$sessionid'";
                                ?> 
                              </tbody>
                           </table>
                           <div id="hold_tab_page"></div>
                       </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function(){
            tab_listdata = 'pending_tab';
            //$('#alltabValue').val(tab_listdata);
            load_data(tab_listdata); 
        }); 

        function load_data(tab_listdata='',current='', start='') {  
            if(tab_listdata == ''){
                var tab_listdata = $('#alltabValue').val();
            }
            //alert(tab_listdata);
            $('#alltabValue').val(tab_listdata);
            var pgNo = current;
            var limit = $('#maxRows').val();
            var search_input_all = $('#search_input_all').val();
            var menuid = $('#menuid').val();

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/approvals/project/mng_orderreciptUpdt/get_orderReciptUpdt_pagination.php", 
                method: "POST", 
                data: {
                    action: "OrdrReciptUpdt_dtls",
                    page: current,
                    limit: limit,
                    start: start,
                    search_input_all: search_input_all,
                    tab_listdata: tab_listdata,
                    menuid: menuid
                }, 
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },                    
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    $('#tab_data').html(obj['tbl']);
                    $('#rowCount').html(obj['pgHtml']);
                }
            });
        }

    
    function navPage(current) {
        $('li.page-item').removeClass('active');              
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        var tab_listdata = $('#alltabValue').val();
        load_data(tab_listdata,current);
    }        
  </script>

