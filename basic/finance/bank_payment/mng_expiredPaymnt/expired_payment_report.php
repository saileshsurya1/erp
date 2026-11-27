<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    require_once('../../../new_header.php');
    include_once('../../../approvalmatrixfunction.php');
    
?> 
    <title> Expired Online Payment : Suryam Group</title>
<?php
    $menulink_url = 'finance/bank_payment/mng_releasePaymnt/expired_payment.php';
    $menuid       = getMenuById($con,$menulink_url);// provide menu id
    $sessionid    = $_SESSION['ERP_SESS_ID'];
    
    $pdate        = date('Y-m-d');  //--current date
    $threeMonthsAgo = date('Y-m-d', strtotime('-3 months')); 

    /*$threeMonthsAgo ='2024-01-01';
    $pdate = '2026-10-10';*/
    
    $requestfor = isset($_GET['requestfor']) ? $_GET['requestfor'] : 'pending_release';
    

    $wherecon      = '';
    
    if($_GET['requestfor'] == 'released'){
        $wherecon = " AND x.`expire_status` = '1' ";
    }else if($_GET['requestfor'] == 'pending_release') {
        //AND transaction_date >= '2025-05-01'
        $wherecon = " AND x.`expire_status` = '0' AND ( (x.`debit_account` IN ('61500200000013', '61500500000028') AND ( (x.`pending_status` = 'Rejected by Bank' AND x.`status_code` != 'S') OR (x.`pending_status` = 'Pending for Authorization/Release' AND (x.`status_code` != 'S' AND x.`status_code` IS NOT NULL)) OR (x.`pending_status` = 'Rejected by Bank' AND (x.`status_code` = '' OR x.`status_code` IS NULL))) ) OR (x.`debit_account` = '920030057733759' AND x.`status_code` = 'REJECTED') OR (x.`status_code` = 'J') ) ";
    }
    //$query = "SELECT bene_ficiary_account_number, request_number, debit_account, bene_ficiary_name FROM `fin_online_payment_details` WHERE  expire_status = '0' AND transaction_date >= '2025-05-01' AND ( (debit_account IN ('61500200000013', '61500500000028') AND (pending_status = 'Rejected by Bank' OR status_description = 'Rejected by Bank')) OR (debit_account = '920030057733759' AND status_code = 'REJECTED') OR (`status_code` = 'J') ) AND NOT EXISTS (SELECT 1 FROM fin_payment_entry fpe WHERE fpe.preqnum = request_number AND fpe.`pay_approval_stat`='2')";

    $query = "SELECT x.`bene_ficiary_account_number`, x.`request_number`, x.`debit_account`, x.`bene_ficiary_name`, x.`request_for` FROM `fin_online_payment_details` x WHERE 1=1  $wherecon AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` fpe WHERE fpe.`preqnum` = x.`request_number` AND fpe.`pay_approval_stat`='2')";
    $fetch_data = mysqli_query($con, $query);
    // Store the results in an array
    $all_data = [];
    while ($row = mysqli_fetch_object($fetch_data)) {
        $all_data[] = $row;
    }
?>
    <style>
        .table-responsive {
            max-height: calc(100vh - 150px); 
            overflow-x: auto;
            overflow-y: auto;
            width: 100%;
            position: relative;
        }
    
        /* Show both horizontal and vertical scrollbars */
        .table-responsive::-webkit-scrollbar {
            height: 8px; /* Horizontal scrollbar */
            width: 8px;  /* Vertical scrollbar */
            background: #f1f1f1;
        }
    
        .table-responsive::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
    
        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    
        
        #listing_tableID thead {
            position: sticky;
            top: 0px; 
            z-index: 999;
            background: #f9f9f9;
        }
        #listing_tableID {
            width: 100%;
            table-layout: auto;
        }
    
        .table td, .table th {
            padding: 8px;
            text-align: center;
        }
    
        @media (max-width: 768px) {
            #listing_tableID {
                display: table;
            }
    
            #listing_tableID th, #listing_tableID td {
                display: table-cell;
            }
        }
    
        @media (max-width: 480px) {
            .table-responsive {
                overflow-x: auto;
            }
        }
    
        .side {
            display: flex; 
            justify-content: flex-end;
        }
    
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
            max-height: 287px;
            overflow: auto;
        }
    
        .table_column_filter {
            right: 0;
            padding: 0;
            box-shadow: unset;
            border: unset;
            top: 60px;
            position: absolute;
            z-index: 9999;
            display: none;
        }
    
        .table_column_filter.open {
            display: block;
        }

        #showledgerstmtdiv{
            max-height: 400px;   
            overflow-y: auto;
        }
        #showledgerstmtdiv thead th{
            position: sticky;
            top: 0;
            background: #d0d1d3;  
            color:white;
            z-index: 10;
        }
        #showledgerstmtdiv tfoot th{
            position: sticky;
            bottom: 0;
            background:#f0f8ff;
            z-index: 2;
        }
    </style>

    <div id="page-wrapper">
        <section class="top-sec" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 px-2">
                                <ul class="nav nav-tabs">
                                    <li class="<?php if($requestfor == 'pending_release'){?>active<?php }?>"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true" onclick="addToUrl('pending_release')">Pending for Release<span class="redcls" id="count_pending_release">(<?php echo $pendingCounts['pending_release'];?>)</span></a></li>
                                    <li class="<?php if($requestfor == 'released'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('released')">Released<span class="redcls" id="count_released"> (<?php echo $pendingCounts['released'];?>)</span></a></li>
                                </ul>
                                <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid;?>"> <!--menu-->
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 px-2 text-center">
                                <h5 class="fw-bolder m-0 pt-1 text-center">Expired Online Payment</h5>
                                <marquee><p class="mb-0 text-danger">Expired Online Payment / Expired Online Payment /Expired Online Payment</p></marquee>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
                                <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="downloadexcel_all(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="downloadexcel_all(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </div>
                            </div>
                        </div>
                        <!--...... table.... --> 
                        <div class="panel-body p-0">
                            <div class="tab-content">
                                <input name="requestfor" value="<?php echo $requestfor; ?>" id="requestfor" type ="hidden">
                                <div class="panel-heading">
                                    <div class="row">
                                        <!-- <form class="" name="search" method="get" action=""> -->
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="from_date" class="form-control " id="from_date" value="<?php echo $threeMonthsAgo; ?>" placeholder="From Date" onchange="load_data('',0)" value="">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="to_date" class="form-control" id="to_date" value="<?php echo $pdate; ?>" placeholder="To Date" onchange="load_data('',0)" value="">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="org_name" id="org_name" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Select Organisation</option>
                                                            <?php 
                                                            $fetchemp = mysqli_query($con, "SELECT id, organisation FROM `prj_organisation` WHERE status = '1'");
                                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) { 
                                                                ?>
                                                                <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                                <?php 
                                                            } 
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="reqType" id="reqType" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Request Type</option>
                                                            <?php
                                                                $unique_reqType = [];
                                                                foreach ($all_data as $row1) {
                                                                    if ($row1->request_for != '' && !in_array($row1->request_for, $unique_reqType)) {
                                                                        $unique_reqType[] = $row1->request_for;
                                                                        echo '<option value="' . $row1->request_for . '">' . $row1->request_for . '</option>';
                                                                    }
                                                                }
                                                            ?>
                                                            </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="req_num" id="req_num" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Request Number</option>
                                                            <?php
                                                                $unique_req_num = [];
                                                                foreach ($all_data as $row1) {
                                                                    if ($row1->request_number != '' && !in_array($row1->request_number, $unique_req_num)) {
                                                                        $unique_req_num[] = $row1->request_number;
                                                                        echo '<option value="' . $row1->request_number . '">' . $row1->request_number . '</option>';
                                                                    }
                                                                }
                                                            ?>
                                                            </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="ben_acc_num" id="ben_acc_num" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Beneficiary Account</option>
                                                            <?php
                                                                $unique_ben_acc = [];
                                                                foreach ($all_data as $rowf) {
                                                                    if ($rowf->bene_ficiary_account_number != '' && !in_array($rowf->bene_ficiary_account_number, $unique_ben_acc)) {
                                                                        $unique_ben_acc[] = $rowf->bene_ficiary_account_number;
                                                                        echo '<option value="' . $rowf->bene_ficiary_account_number . '">' . $rowf->bene_ficiary_account_number . '</option>';
                                                                    }
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="ben_acc_nm" id="ben_acc_nm" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Beneficiary Name</option>
                                                            <?php
                                                                $unique_ben_name = [];
                                                                foreach ($all_data as $rowbenm) {
                                                                    if ($rowbenm->bene_ficiary_name != '' && !in_array($rowbenm->bene_ficiary_name, $unique_ben_name)) {
                                                                        $unique_ben_name[] = $rowbenm->bene_ficiary_name;
                                                                        echo '<option value="' . $rowbenm->bene_ficiary_name . '">' . $rowbenm->bene_ficiary_name . '</option>';
                                                                    }
                                                                }
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="dem_acc" id="dem_acc" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Demant Account</option>
                                                            <?php
                                                                $unique_dem_acc = [];
                                                                foreach ($all_data as $row3) {
                                                                    if ($row3->debit_account != '' && !in_array($row3->debit_account, $unique_dem_acc)) {
                                                                        $unique_dem_acc[] = $row3->debit_account;
                                                                        echo '<option value="' . $row3->debit_account . '">' . $row3->debit_account . '</option>';
                                                                    }
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="input-group mb-1 custom-search-form">
                                                        <input type="text" id="altbsurch" name="altbsurch" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);" autocomplete="off">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary" type="button">
                                                                <i class="fa fa-search"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-0"></div>
                                                <div class="col-lg-2 col-0">
                                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 5px;">
                                                        
                                                        <div style="flex-grow: 1;">
                                                            <select class="form-control select2" name="state" id="maxRows" onChange="load_data('',0);" style="width: 100%;">
                                                                <option value="10">10</option>
                                                                <option value="25">25</option>
                                                                <option value="50">50</option>
                                                                <option value="100">100</option>
                                                                <option value="200">200</option>
                                                                <option value="500">All (Max 500)</option>
                                                            </select>
                                                        </div>
                                                
                                                        <div style="display: flex; gap: 4px;">
                                                            <!-- <a class="btn btn-bitbucket" onClick="window.location.reload();" title="Reload" style="padding: 6px 10px;"> -->
                                                            <a href="<?php echo SITE_URL; ?>/basic/finance/bank_payment/expired_payment.php?requestfor=Supplier" class="btn btn-bitbucket" title="Reload" style="padding: 6px 10px;">
                                                                <i class="fa-duotone fa-arrows-rotate"></i>
                                                            </a>
                                                
                                                            <div style="position: relative;">
                                                                <span class="table_filtericon" style="cursor: pointer; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    <i class="fa fa-filter btn btn-success form-control" aria-hidden="true" style="width: auto; padding: 6px 10px;"></i>
                                                                </span>
                                                                
                                                                <div class="table_column_filter">
                                                                    <div class="toggles">
                                                                        <label>
                                                                            <input type="checkbox" value="all">
                                                                            <span>All</span>
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                
                                                    </div>
                                                </div>
                                            </div>
                                        <!-- </form> -->
                                    </div>
                                </div>
                                <div class="panel-body p-0" id="resultDetails">
                                    <div class="tab-content">
                                        <div class="tab-pane fade active in" id="tab-info-1">
                                            <div class="table-responsive">
                                                <table class="table table-bordered w-100" id="listing_tableID">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th class="text-center" id="slno">Sl. No.</th>
                                                            <th class="text-center sorting" id="orgId">Organization  Name</th>
                                                            <th class="text-center sorting" id="requestType">Request Type</th>
                                                            <th class="text-center sorting" id="reqstno">Request Number</th>
                                                            <th class="text-center sorting" id="reqfor">Request To/For</th>
                                                            <th class="text-center sorting" id="reqstby">Request BY</th>
                                                            <th class="text-center sorting" id="reqdt">Request Date</th>
                                                            <th class="text-center sorting" id="reqAmnt">Request Amount</th>
                                                            <th class="text-center sorting" id="beneNm">Beneficiary Name</th>
                                                            <th class="text-center sorting" id="benAcunt">Beneficiary Account</th>
                                                            <th class="text-center sorting" id="demntacunt">Demant Account</th>
                                                            <th class="text-center sorting" id="custmrrefer">Customer Refnum</th>
                                                            <th class="text-center sorting" id="transtnDate">Transaction Date</th>
                                                            <th class="text-center sorting" id="IBLRefNo">IBLRefNo</th>
                                                            <th class="text-center sorting" id="statusDis">Status Description</th>
                                                            <th class="text-center sorting" id="paymntby">Payment By</th>
                                                            <th class="text-center sorting" id="stat">Status</th>
                                                            <th class="text-center sorting" id="stsDtls">Status Details</th>
                                                            <th class="text-center sorting" id="stsremrk">Stage Remark</th>
                                                            <th class="text-center sorting" id="releaseStatus">Release Status</th>
                                                            <th class="text-center" id="option">Operation</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody> 
                                                        <?php 
                                                        //$baseQuery = "SELECT x.*,y.organisation,z.fullname FROM `fin_online_payment_details` x LEFT JOIN `prj_organisation` y ON x.organisation_id = y.id LEFT JOIN `mstr_emp` z ON x.`request_by` = z.id WHERE x.`request_for` = '".$requestfor."' AND DATEDIFF(CURDATE(), STR_TO_DATE(x.transaction_date, '%Y-%m-%d')) <= 7 AND x.expire_status = '0' AND ( (x.debit_account IN ('61500200000013', '61500500000028') AND (x.pending_status = 'Rejected by Bank' OR x.status_description = 'Rejected by Bank')) OR (x.debit_account = '920030057733759' AND x.status_code = 'REJECTED') OR (x.`status_code` = 'J') ) AND NOT EXISTS (SELECT 1 FROM fin_payment_entry fpe WHERE fpe.preqnum = x.request_number AND fpe.`pay_approval_stat`='2')";
                                                        $baseQuery = "SELECT x.*,y.organisation,z.fullname FROM `fin_online_payment_details` x LEFT JOIN `prj_organisation` y ON x.organisation_id = y.id LEFT JOIN `mstr_emp` z ON x.`request_by` = z.id WHERE 1=1 ";
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div id="rows_count"></div>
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
    <!-- end trail modal -->
    <?php require_once('../../../new_footer.php'); ?>
    <script>
        //tooltip mouseover PDF / xsl
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        });

        // Table column filter dynamic 
        $(document).ready(function () {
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
            // $(".table_column_filter").removeClass("open");
        });     
    </script>

    <script type="text/javascript">
        $(document).ready(function(){
        $('#listing_tableID th').addClass('sorting');  
            load_data('',0);
        });

        $('#listing_tableID th').on("click", function(){                 
            if ($(this).hasClass("desc")){
                $('#listing_tableID th').removeClass('desc');
                $('#listing_tableID th').removeClass('asc');
                $(this).addClass('asc');                
            } else{
                $('#listing_tableID th').removeClass('desc');
                $('#listing_tableID th').removeClass('asc');
                $(this).addClass('desc');                
            }
            load_data(); 
        }); 
        function load_data(current, start){
            var limit = $('#maxRows').val();
            var pgNm = "expirepaymentlist";
            update_tab_counts(); //--For tab count 
            if(start!=""){
                var start= "<?php echo $_SESSION['pgNum'];?>"; }
                var query = "<?php echo $baseQuery;?>";
                var requestfor = $('#requestfor').val();  
                var org_name = $('#org_name').val(); 
                var reqType = $('#reqType').val(); 
                var req_num = $('#req_num').val();
                var ben_acc_num = $('#ben_acc_num').val();
                var ben_acc_nm = $('#ben_acc_nm').val();
                var dem_acc = $('#dem_acc').val();
                var altbsurch = $('#altbsurch').val();
                var from_date = $('#from_date').val();
                var to_date = $('#to_date').val();
             
                //--- wherecon based on requestfor
                if(requestfor == 'released'){
                    query += " AND x.`expire_status` = '1' ";
                } else if(requestfor == 'pending_release'){
                    query += " AND x.`expire_status` = '0'" +
                            " AND ( " +
                                "(x.`debit_account` IN ('61500200000013', '61500500000028')" +
                                    " AND ( " +
                                        "(x.`pending_status` = 'Rejected by Bank' AND x.`status_code` != 'S')" +
                                        " OR " +
                                        "(x.`pending_status` = 'Pending for Authorization/Release' AND (x.`status_code` != 'S' AND x.`status_code` IS NOT NULL))" +
                                        " OR " +
                                        "(x.`pending_status` = 'Rejected by Bank' AND (x.`status_code` = '' OR x.`status_code` IS NULL))" +
                                    " )" +
                                ")" +
                                " OR (x.`debit_account` = '920030057733759' AND x.`status_code` = 'REJECTED')" +
                                " OR (x.`status_code` = 'J')" +
                            " )";
                }

                if( org_name!=''){
                    query += " AND organisation_id = '"+org_name+"'";
                }
                if( reqType!=''){
                    query += " AND request_for = '"+reqType+"'";
                }
                if (req_num != '') {
                    query += " AND request_number like '" + req_num + "' ";
                }
                if (ben_acc_num != '') {
                    query += " AND bene_ficiary_account_number like '" + ben_acc_num + "' ";
                }
                if (dem_acc != '') {
                    query += " AND debit_account like '" + dem_acc + "' ";
                }
                if (ben_acc_nm != '') {
                    query += " AND bene_ficiary_name like '" + ben_acc_nm + "' ";
                }
                if (altbsurch != '') {
                    query += " AND (request_number LIKE '%" + altbsurch +
                        "%' OR bene_ficiary_account_number LIKE '%" + altbsurch + "%' OR debit_account LIKE '%" + altbsurch +
                        "%' OR bene_ficiary_name LIKE '%" + altbsurch + "%' OR organisation LIKE '%" + altbsurch + "%' OR fullname LIKE '%" + altbsurch + "%' OR DATE_FORMAT(request_date, '%d-%m-%y') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(transaction_date, '%d-%m-%y') LIKE '%" + altbsurch + "%' OR request_amount LIKE '%" + altbsurch + "%' OR customer_refnum LIKE '%" + altbsurch + "%' OR status_description LIKE '%" + altbsurch + "%' OR request_for LIKE '%" + altbsurch + "%')";
                }
                if (from_date != '' && to_date != '') {
                    query += " AND DATE(x.transaction_date) BETWEEN '" + from_date + "' AND '" + to_date + "'";
                } else if (from_date != '') {
                    query += " AND DATE(x.transaction_date) >= '" + from_date + "'";
                } else if (to_date != '') {
                    query += " AND DATE(x.transaction_date) <= '" + to_date + "'";
                }

                //--- NOT EXISTS always added AFTER all filters, BEFORE ORDER BY
                query += " AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` fpe WHERE fpe.`preqnum` = x.`request_number` AND fpe.`pay_approval_stat` = '2')";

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
            if (field == 'orgId') {
                query += " ORDER BY y.`organisation` ";
            }
            if (field == 'requestType') {
                query += " ORDER BY x.`request_for` ";
            }
            if (field == 'reqstno') {
                query += " ORDER BY x.`request_number` ";
            }
            if (field == 'reqfor') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'reqstby') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'reqdt') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'reqAmnt') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'beneNm') {
                query += " ORDER BY x.`bene_ficiary_name` ";
            }
            if (field == 'benAcunt') {
                query += " ORDER BY x.`bene_ficiary_account_number` ";
            }
            if (field == 'demntacunt') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'custmrrefer') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'transtnDate') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'IBLRefNo') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'statusDis') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'paymntby') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'stat') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'stsDtls') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'stsremrk') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'releaseStatus') {
                query += " ORDER BY x.`id` ";
            }
            query += sortby;
            console.log(query);
            $.ajax({
                url:"expired_payment_report_ajax.php",
                method:"POST",                   
                data:{query:query,page:current,limit:limit,pageName:pgNm,start:start,requestfor:requestfor},                    
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },                  
                success:function(data){
                    var obj = jQuery.parseJSON(data);
                    //var obj = JSON.stringify(data);
                    console.log(obj['tbl']);
                    $('tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);
                }
            })
        }
        function navPage(current){
            $('li.page-item').removeClass('active');
            $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            load_data(current);
        }

    </script>
    <script>
        //======= For Tab Counting
        function update_tab_counts() {
            var from_date = $('#from_date').val();
            var to_date   = $('#to_date').val();

            $.ajax({
                url: 'get_tab_counts.php',
                method: 'POST',
                data: {
                    from_date: from_date,
                    to_date:   to_date
                },
                success: function(data) {
                    var counts = jQuery.parseJSON(data);
                    $('#count_pending_release').text('(' + counts['pending_release'] + ')');
                    $('#count_released').text('(' + counts['released'] + ')');
                }
            });
        }
        //======= script to disable right click
        // document.addEventListener("contextmenu", function(event) {
        //     event.preventDefault();
        // });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const tables = document.querySelectorAll(
                "#listing_tableID, #listing_vendor, #listing_transport, #listing_rent, #listing_operator, #listing_others"
            );

            tables.forEach((table) => {
                const thead = table.querySelector("thead");

                if (thead) {
                    const tableContainer = table.closest(".table-responsive");

                    tableContainer.addEventListener("scroll", function () {
                        let scrollTop = tableContainer.scrollTop;
                        thead.style.position = "sticky";
                        thead.style.top = "0"; // Stick to the top of the container
                        thead.style.zIndex = "999";
                        thead.style.background = "#f9f9f9"; // Ensure visibility
                    });
                }
            });
        });
        function addToUrl(requestfor) {
            let url = new URL(window.location.href);
            url.searchParams.set('requestfor', requestfor);
            window.location.href = url.toString(); // Reloads the page with updated URL
        }
        //====== For Download PDF AND EXCEL 
        function downloadexcel_all(option) {
            var pgNm = "expirepaymentlist";
            var query = "<?php echo $baseQuery;?>";
            var requestfor = $('#requestfor').val();  
            var org_name = $('#org_name').val(); 
            var reqType = $('#reqType').val();
            var req_num = $('#req_num').val();
            var ben_acc_num = $('#ben_acc_num').val();
            var ben_acc_nm = $('#ben_acc_nm').val();
            var dem_acc = $('#dem_acc').val();
            var altbsurch = $('#altbsurch').val();
            var from_date = $('#from_date').val();
            var to_date = $('#to_date').val();
            //--- wherecon based on requestfor
            if(requestfor == 'released'){
                query += " AND x.`expire_status` = '1' ";
            } else if(requestfor == 'pending_release'){
                query += " AND x.`expire_status` = '0'" +
                        " AND ( " +
                            "(x.`debit_account` IN ('61500200000013', '61500500000028')" +
                                " AND ( " +
                                    "(x.`pending_status` = 'Rejected by Bank' AND x.`status_code` != 'S')" +
                                    " OR " +
                                    "(x.`pending_status` = 'Pending for Authorization/Release' AND (x.`status_code` != 'S' AND x.`status_code` IS NOT NULL))" +
                                    " OR " +
                                    "(x.`pending_status` = 'Rejected by Bank' AND (x.`status_code` = '' OR x.`status_code` IS NULL))" +
                                " )" +
                            ")" +
                            " OR (x.`debit_account` = '920030057733759' AND x.`status_code` = 'REJECTED')" +
                            " OR (x.`status_code` = 'J')" +
                        " )";
            }
            if( org_name!=''){
                query += " AND organisation_id = '"+org_name+"'";
            }
            if( reqType!=''){
                query += " AND request_for = '"+reqType+"'";
            }
            if (req_num != '') {
                query += " AND request_number like '" + req_num + "' ";
            }
            if (ben_acc_num != '') {
                query += " AND bene_ficiary_account_number like '" + ben_acc_num + "' ";
            }
            if (dem_acc != '') {
                query += " AND debit_account like '" + dem_acc + "' ";
            }
            if (ben_acc_nm != '') {
                query += " AND bene_ficiary_name like '" + ben_acc_nm + "' ";
            }
            if (altbsurch != '') {
                query += " AND (request_number LIKE '%" + altbsurch +
                    "%' OR bene_ficiary_account_number LIKE '%" + altbsurch + "%' OR debit_account LIKE '%" + altbsurch +
                    "%' OR bene_ficiary_name LIKE '%" + altbsurch + "%' OR organisation LIKE '%" + altbsurch + "%' OR fullname LIKE '%" + altbsurch + "%' OR DATE_FORMAT(request_date, '%d-%m-%y') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(transaction_date, '%d-%m-%y') LIKE '%" + altbsurch + "%' OR request_amount LIKE '%" + altbsurch + "%' OR customer_refnum LIKE '%" + altbsurch + "%' OR status_description LIKE '%" + altbsurch + "%')";
            }
            if (from_date != '' && to_date != '') {
                query += " AND DATE(x.transaction_date) BETWEEN '" + from_date + "' AND '" + to_date + "'";
            } else if (from_date != '') {
                query += " AND DATE(x.transaction_date) >= '" + from_date + "'";
            } else if (to_date != '') {
                query += " AND DATE(x.transaction_date) <= '" + to_date + "'";
            }
            
            //--- NOT EXISTS always added AFTER all filters, BEFORE ORDER BY
            query += " AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` fpe WHERE fpe.`preqnum` = x.`request_number` AND fpe.`pay_approval_stat` = '2')";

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
                sortby = " ORDER BY id DESC";
            }
            
            query += sortby;
            // -- For EXCEL
            if(option == 2){
                $.ajax({
                    url: "expired_payment_report_excel.php",
                    method: "POST",
                    data:{query:query,pageName:pgNm,requestfor:requestfor},    
                    success: function(data) {
                        var blob = new Blob([data], {
                            type: 'text/csv'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'expiry_payment_All.csv';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    }
                })
                allActivity('Excel Data');
            }
            // -- For PDF
            if(option == 1){
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = 'expired_payment_report_pdf.php';
                form.target = '_blank';
                
                var fields = { query: query, pageName: pgNm, requestfor: requestfor };
                for(var key in fields){
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = fields[key];
                    form.appendChild(input);
                }
                document.body.appendChild(form);
                form.submit();
                document.body.removeChild(form);
                allActivity('PDF Data');
            }
           
        }
        //====== For Activity
        var module          = "Pending Approvals";
        var sub_module      = "Bank Payment";
        var sub_sub_module  = "Online Payment";
        var sub_sub_module2 = "Expired Payment";
        var sessionid       = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
        var ip_address      = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
        var sts_dtls        = "Download Excel/PDF";
        var module_dtls = "finance/bank_payment/mng_releasePaymnt/expired_payment.php?requestfor=<?php echo $requestfor;?>";
        // AJAX function to all activity
        function allActivity(action) {
            //alert(module_dtls);
            $.ajax({
                url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
                method: 'POST',
                data: {
                    module: module,
                    sub_module: sub_module,
                    sub_sub_module: sub_sub_module,
                    sub_sub_module2: sub_sub_module2,
                    sts_dtls: action,
                    module_dtls: module_dtls,
                    ip_address: ip_address,
                    sessionid: sessionid
                },
                success: function (response) {
                    console.log('All Activity logged:', response);
                },
                error: function (xhr, status, error) {
                    console.error('Error in All Activity AJAX request:', error);
                }
            });
            
        }

        
    </script>
    <script>
        $(document).ready(function () {
            // When FROM DATE is selected
            $("#from_date").on("change", function () {
                var fromDate = $(this).val();
                $("#to_date").attr("min", fromDate); // Set min date for To Date
            });

            // When TO DATE is selected
            $("#to_date").on("change", function () {
                var toDate = $(this).val();
                $("#from_date").attr("max", toDate); // Set max date for From Date
            });
        });
    </script>


    
    
    
   
   






