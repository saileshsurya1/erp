<?php 
    require_once('../../../../auth.php');
    require_once('../../../../config.php');
    include_once('../../../../workflownotif.php');
    include_once('../../../../approvalmatrixfunction.php');
 ?>
 <?php
   $menulink_url = 'master/legal/create_case/create_case_ForApproval.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id
//$menuid = 12; // provide menu id
$sessionid = $_SESSION['ERP_SESS_ID'];
                                $maintable ='leg_create_case_dtl'; //- main table name
                                $maintable_ID ='id'; //- main table id Column
                                $main_tbl_apvlstatus ='approve_status'; //- main table approval status 
                                $main_tbl_stage ='apprv_stage'; //- main table stage no 
                                $created_by = "created_by"; //- main table created by 
                                $histrytable = "leg_create_history_dtl"; //- history table 
                                $histrytable_ForeignId = "create_ref_id"; //- history table parent id
                                $histrytable_aprovlid = "approve_by"; //- history table approval id
                                $histrytable_apvlstatus = "status"; //- history table aproval status
                                $histrytable_stgNo = "apvl_stage"; //- history table stage no
                                $typefield=''; //- If we retrieve any type of data from the table, then we can use it. 
                                $typevalue='';
                                $request_Amount ='';
                                 $sub_prjvar ='';
                                 $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar,$created_by, $histrytable, $typefield, $typevalue,$histrytable,$histrytable_ForeignId,$histrytable_aprovlid,$histrytable_apvlstatus,$maintable_ID,$request_Amount,$histrytable_stgNo);
                                if ($pending_count[0] > 0) {
                                    $pend_cunt = $pending_count[0];
                                } else {
                                    $pend_cunt = 0;
                                } 
//==== For Hold 
$query1 = "SELECT id FROM `leg_create_case_dtl` WHERE `approve_status`='4' AND `approved_by`='$sessionid'";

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
                            <a href="#pending_all" data-toggle="tab" aria-expanded="false" id="pendingtab" onclick="load_data('pending_tab');">Pending<span class="badge"><?php echo $pend_cunt; ?></span>
                          </a>
                        </li> 
                        <li class="">
                            <a href="#hold_all" data-toggle="tab" aria-expanded="false" id="holdtab" onclick="load_data('hold_tab');">Hold <span class="badge"><?php echo $holdcount; ?></span></a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <h5 class="fw-bolder m-0 pt-1 text-center">Pending Create Case List</h5>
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
                                         <th>Sl No</th>
                                        <th id="x.id" class="text-center sorting">Case No</th>
                                        <th id="x.id" class="text-center sorting">Case Id </th>
                                        <th id="x.id" class="text-center sorting">Registration Date </th>
                                        <th id="x.id" class="text-center sorting">Case Year</th>
                                        <th id="x.id" class="text-center sorting">Case Type</th>
                                        <th id="x.id" class="text-center sorting">Section</th>
                                        <th id="x.id" class="text-center sorting">State </th>
                                        <th id="x.id" class="text-center sorting">Court</th>
                                        <th id="x.id" class="text-center sorting">Petitioner Id</th>
                                        <th id="x.id" class="text-center sorting">Petitioner Name</th>
                                        <th id="x.id" class="text-center sorting">Assign Lawyer</th>
                                        <th id="x.id" class="text-center sorting">1st Hearing Date</th>
                                        <th id="x.id" class="text-center sorting">Case Description</th>
                                        <th id="b.fullname" class="text-center sorting">Created By</th>
                                        <th id="x.id" class="text-center sorting">Creation Date</th>
                                        <th id="x.id" class="text-center sorting">Status</th>
                                        <th id="x.id" class="text-center sorting">Status Details</th>
                                        <th>Operation</th>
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
                url: "<?php echo SITE_URL; ?>/basic/approvals/master/legal/create_case/get_create_case_approval_table_data.php", 
                method: "POST", 
                data: {
                    action: "case_details",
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

