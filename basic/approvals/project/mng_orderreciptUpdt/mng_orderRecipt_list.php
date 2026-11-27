<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');
    include_once('../../../approvalmatrixfunction.php');
 ?>
 <?php
     ////-pending -////
    $menulink_url = 'project/panel/orderReceipt/view_orders.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id

    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $sql_fetch = mysqli_query($con,"SELECT x.id, x.project_name, x.client_name,x.`apprv_stage`,x.approve_status,x.created_by,x.close_date, y.sp_name, p.pname,s.spname FROM `prj_order` x 
        INNER JOIN `prj_order_details` y ON x.`unique_id` = y.`unique_id` 
        LEFT JOIN `prj_project` p ON x.`project_name` = p.`id` 
        INNER JOIN `prj_subproject` s ON y.`sp_name` = s.`id`
        WHERE x.status ='1' AND x.`approve_status` IN ('0','2') ");
        $pending_cunt = 0;
        while($fetch = mysqli_fetch_object($sql_fetch)){
            $project_id = $fetch->project_name;
            $subprj_id = $fetch->sp_name;
            $main_id = $fetch->id;
            $created_by = $fetch->created_by;
            $status = $fetch->approve_status;
            $stage_no = $fetch->apprv_stage;
            $deptid = getdeptid($con, $created_by);
            $histrytable = "prj_orderdetail_aprrove";
            $history_fornid = "prod_id";
            $histry_apvlid = "approve_by"; //= history table id apprval id 
            $histry_act_status = 'approve_status'; //= history table status column name
            $histry_remrk = "remark"; //history table

            $approver =  checkbutton($con, $menuid, $stage_no, $status, $project_id, $subprj_id, $deptid, "", $histrytable, $history_fornid, $main_id,$histry_apvlid, $histry_act_status, $created_by);
             
             $approvers_array = explode(",", $approver);
             //print_r($approvers_array);
             $cntapprvrs = count($approvers_array);
             
            if (in_array($sessionid, $approvers_array)) {
                $pending_cunt++;
            }
        }
    //==== For Hold 
    $query1 = "SELECT x.id FROM `prj_order` x 
                INNER JOIN `prj_order_details` y ON x.`unique_id` = y.`unique_id` 
                LEFT JOIN `prj_project` p ON x.`project_name` = p.`id` 
                INNER JOIN `prj_subproject` s ON y.`sp_name` = s.`id` 
                LEFT JOIN `fin_customers` f ON (x.`client_name`=f.`id` OR x.`client_name`=f.`companynm`) 
                WHERE x.status ='1' AND x.`approve_status`='4' AND x.`approv_by`='$sessionid'";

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
                            <a href="#pending_all" data-toggle="tab" aria-expanded="false" id="pendingtab" onclick="load_data('pending_tab');">Pending<span class="badge"><?php echo $pending_cunt; ?></span>
                          </a>
                        </li> 
                        <li class="">
                            <a href="#hold_all" data-toggle="tab" aria-expanded="false" id="holdtab" onclick="load_data('hold_tab');">Hold <span class="badge"><?php echo $holdcount; ?></span></a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <h5 class="fw-bolder m-0 pt-1 text-center">Manage Order Receipt Approval Details</h5>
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
                                        <!-- <th>Sl.no</th>
                                        <th class="text-center">Organisation</th>
                                        <th id class="text-center">Project Name</th>
                                        <th id class="text-center">Sub Project Name</th>
                                        <th class="text-center">LOA/PO No</th>
                                        <th class="text-center">Client Name</th>
                                        <th class="text-center">Client Mail</th>
                                        <th class="text-center">Client Phone No</th>
                                        <th class="text-center">Order Closing Date</th>
                                        <th class="text-center">Created By</th>
                                        <th class="text-center">Created Date</th>
                                        <th class="text-center">status</th>
                                        <th class="text-center">status with</th>
                                        <th class="text-center">Operations</th>
                                        <input type="hidden" id="col" name="col" value="">
                                        <input type="hidden" id="ord" name="ord" value="desc"> -->
                                        <th>Sl.no</th>
                                        <th id="o.organisation" class="text-center sorting">Organisation</th>
                                        <th id="p.pname" class="text-center sorting">Project Name</th>
                                        <th id="s.spname" class="text-center sorting">Sub Project Name</th>
                                        <th id="x.id" class="text-center sorting">LOA/PO No</th>
                                        <th id="f.companynm" class="text-center sorting">Client Name</th>
                                        <th id="x.id" class="text-center sorting">Client Mail</th>
                                        <th id="x.id" class="text-center sorting">Client Phone No</th>
                                        <th id="x.close_date" class="text-center sorting">Order Closing Date</th>
                                        <th id="m.fullname" class="text-center sorting">Created By</th>
                                        <th id="x.id" class="text-center sorting">Created Date</th>
                                        <th id="x.id" class="sorting" class="text-center">Status</th>
                                        <th id="x.id" class="sorting" class="text-center">Status with</th>
                                        <!--<th id="x.id" class="sorting" class="text-center">Approval Remark</th>-->
                                        <th>Operations</th>
                                        <input type="hidden" id="col" name="col" value="">
                                        <input type="hidden" id="ord" name="ord" value="desc">
                                    </tr>
                                </thead> 
                                <tbody id="tab_data">
                                  </tbody>
                            </table>
                            <div id="rowCount"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        var col = '';  // Global variables to store column and order
        var ord = 'desc';

        $(document).ready(function(){
            tab_listdata = 'pending_tab';
            //$('#alltabValue').val(tab_listdata);
            load_data(tab_listdata); 
        });

        $('#listing_tableIDs th.sorting').on("click", function(){
            col = $(this).attr("id");
        
            // Determine the order
            if ($(this).hasClass('asc')) {
                ord = 'desc';
            } else {
                ord = 'asc';
            }
            
            // Reset sorting classes for all headers
            $('#listing_tableIDs th').removeClass('asc desc');
            $(this).addClass(ord);
        
            // Update hidden fields
            $('#col').val(col);
            $('#ord').val(ord);
        
            // Reload data with new sort parameters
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
                url: "<?php echo SITE_URL; ?>/basic/approvals/project/mng_orderreciptUpdt/get_orderRecipt_list_pagination.php", 
                method: "POST", 
                data: {
                    action: "OrdrReciptList_dtls",
                    page: current,
                    limit: limit,
                    start: start,
                    search_input_all: search_input_all,
                    tab_listdata: tab_listdata,
                    menuid: menuid,
                    col:col,
                    ord:ord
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

