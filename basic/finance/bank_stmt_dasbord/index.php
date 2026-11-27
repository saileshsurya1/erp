<?php 
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
?> 
    <title> Bank Statement Dashboard : Suryam Group</title>
<?php
    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $pdate        = date('Y-m-d');  //--current date
    $threeMonthsAgo = date('Y-m-d', strtotime('-3 months'));

    /*$threeMonthsAgo ='2025-01-01';
    $pdate = '2025-01-10';*/

    $val_tab_list = $_GET['tab_list'];
    if($val_tab_list !=''){
        if($val_tab_list == 'live_tab')$acive_class1 = 'active';
        else $acive_class1 = '';
    }else{
        $acive_class = 'active';
    }
    
    $all   = mysqli_query($con, "SELECT x.`id` FROM `fin_bankaccount` x LEFT JOIN `fin_bank` fb ON fb.`id` = x.`bnkname` LEFT JOIN `fin_work_capital` wc ON wc.`id` = x.`bnkname` LEFT JOIN `fin_banking_imports` imp ON imp.`account_num` = x.`accntnum` INNER JOIN `fin_payment_entry` p ON (p.`bnkimprt_id` = imp.`id` AND p.`pay_approval_stat` NOT IN ('6','3')) LEFT JOIN `fin_statement_preview` stmt ON stmt.`id` = imp.`preview_id` WHERE x.`status`='1' AND imp.`transac_dt` BETWEEN '$threeMonthsAgo' AND '$pdate' GROUP BY x.id");
    $tot_all = mysqli_num_rows($all);
    
  ?>

    <style type="text/css">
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
    
        /* Sticky header for table */
        .table-responsive thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background-color: #e1e0e0;
        }
    
        #listing_tab {
            width: 100%;
            table-layout: auto;
        }
    
        .table td, .table th {
            padding: 8px;
            text-align: center;
        }
    
        @media (max-width: 768px) {
            #listing_tab {
                display: table;
            }
    
            #listing_tab th, #listing_tab td {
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
    </style>

    <div id="page-wrapper">
        <section class="top-sec" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                    <h4 class="alert-success my-1 p-1 text-center">Statement Upload & Assignment Dashboard</h4>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12 px-2">
                                <ul class="nav nav-tabs" id="tab">
                                    <li class="<?=$acive_class ?>">
                                        <a href="index.php" aria-expanded="true">All <span class="badge"><?php echo $tot_all; ?></span></a>
                                    </li>
                                </ul>
                                <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid;?>"> <!--menu-->
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12 ">
                                <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excel(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excel(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </div>
                            </div>
                        </div>
                        <!--...... table.... --> 
                        <div class="panel-body p-0">
                            <div class="tab-content">
                                <div class="panel-heading">
                                    <div class="row">
                                        <!-- <form class="" name="search" method="get" action=""> -->
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="from_date" class="form-control " id="from_date" value="<?php echo $threeMonthsAgo; ?>" placeholder="From Date" onchange="load_data('',0)">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="to_date" class="form-control" id="to_date" value="<?php echo $pdate; ?>" placeholder="To Date" onchange="load_data('',0)">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="acc_nm" id="acc_nm" class="form-control select2" onchange="load_data('',0)">
                                                            <?php
                                                            $getacc_nm = mysqli_query($con, "SELECT `id`, `accnm` FROM `fin_bankaccount` WHERE `status`='1' GROUP BY accnm ORDER BY accnm ASC");
                                                            echo "<option value=''>-- Account Name --</option>";
                                                            if($getacc_nm->num_rows > 0){
                                                                while ($ftch_acc_nm = $getacc_nm->fetch_object()) {
                                                                    echo "<option value='".$ftch_acc_nm->id."'>".$ftch_acc_nm->accnm."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="accNo" id="accNo" class="form-control select2" onchange="load_data('',0)">
                                                            <?php
                                                            $getaccNo = mysqli_query($con, "SELECT `id`, `accntnum` FROM `fin_bankaccount` WHERE `status`='1' GROUP BY `accntnum` ORDER BY CAST(`accntnum` AS UNSIGNED) ASC");
                                                            echo "<option value=''>-- Account Number --</option>";
                                                            if($getaccNo->num_rows > 0){
                                                                while ($ftch_accNo = $getaccNo->fetch_object()) {
                                                                    echo "<option value='".$ftch_accNo->accntnum."'>".$ftch_accNo->accntnum."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="bnkNm" id="bnkNm" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>-- Bank --</option>
                                                            <?php
                                                            $getbnkNm = mysqli_query($con, "SELECT x.`bnkname` AS bnkid, CASE WHEN x.acc_type = '1' THEN fb.bnkname WHEN x.acc_type = '2' THEN wc.alies_name ELSE 'Not Available' END AS bank_name FROM fin_bankaccount x LEFT JOIN fin_bank fb ON fb.id = x.bnkname LEFT JOIN fin_work_capital wc ON wc.id = x.bnkname WHERE x.status = '1' GROUP BY x.bnkname ORDER BY bank_name ASC");
                                                            if($getbnkNm->num_rows > 0){
                                                                while ($ftch_bnkNm = $getbnkNm->fetch_object()) {
                                                                    echo "<option value='".$ftch_bnkNm->bnkid."'>".$ftch_bnkNm->bank_name."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="brnchNm" id="brnchNm" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>-- Branch --</option>
                                                            <?php
                                                            $getbrnch = mysqli_query($con, "SELECT x.`bnkname` AS bnkid, CASE WHEN x.acc_type = '1' THEN fb.branch WHEN x.acc_type = '2' THEN wc.bnkloc ELSE 'Not Available' END AS branch_name FROM fin_bankaccount x LEFT JOIN fin_bank fb ON fb.id = x.bnkname LEFT JOIN fin_work_capital wc ON wc.id = x.bnkname WHERE x.status = '1' GROUP BY x.bnkname ORDER BY branch_name ASC");
                                                            if($getbrnch->num_rows > 0){
                                                                while ($ftch_brnch = $getbrnch->fetch_object()) {
                                                                    echo "<option value='".$ftch_brnch->branch_name."'>".$ftch_brnch->branch_name."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="orgid" id="orgid" class="form-control select2" onchange="load_data('',0)">
                                                            <?php
                                                            $getorg = mysqli_query($con, "SELECT `id`,`organisation` FROM `prj_organisation` WHERE `status`='1' Order BY organisation ASC");
                                                            echo "<option value=''>-- Organisation --</option>";
                                                            if($getorg->num_rows > 0){
                                                                while ($ftch_org = $getorg->fetch_object()) {
                                                                    echo "<option value='".$ftch_org->id."'>".$ftch_org->organisation."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="acctyp" id="acctyp" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>-- Account Type --</option>
                                                            <option value='1'>Bank</option>
                                                            <option value='2'>Working Capital</option>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="acc_amnt" id="acc_amnt" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>-- Account Amount --</option>
                                                            <?php
                                                            $getacc_amnt = mysqli_query($con, "SELECT `id`, `accamount` FROM `fin_bankaccount` WHERE `status`='1' GROUP BY `accamount` ORDER BY CAST(`accamount` AS UNSIGNED) ASC");
                                                            if($getacc_amnt->num_rows > 0){
                                                                while ($ftch_acc_amnt = $getacc_amnt->fetch_object()) {
                                                                    $accamount1 = number_format( $ftch_acc_amnt->accamount, 2);
                                                                    echo "<option value='".$ftch_acc_amnt->accamount."'>".$accamount1."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="input-group mb-1 custom-search-form">
                                                        <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary" type="button">
                                                                <i class="fa fa-search"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-0"></div>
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
                                                            <a class="btn btn-bitbucket" onClick="window.location.reload();" title="Reload" style="padding: 6px 10px;">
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
                                                <table class="table table-bordered w-100" id="listing_tab">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th class="text-center">Sl. No.</th>
                                                            <th id="x.accnm" class="text-center sorting">Account Name</th>
                                                            <th id="accnum" class="text-center sorting">Account Number</th>
                                                            <th id="bnk" class="text-center sorting">Bank</th>
                                                            <th id="branch" class="text-center sorting">Branch</th>
                                                            <th id="o.organisation" class="text-center sorting">Organisation</th>
                                                            <th id="acctype" class="text-center sorting">Account Type</th>
                                                            <th id="x.accamount" class="text-center sorting">Account Amount</th>
                                                            <th id="total_credit" class="text-center sorting">Total CR Transaction</th>
                                                            <th id="total_debit" class="text-center sorting">Total DR Transaction</th>
                                                            <th id="bnk" class="text-center sorting">Bank CB</th>
                                                            <th id="bnk" class="text-center sorting">ERP Assigned CB</th>
                                                            <th id="erp_upload_CB" class="text-center sorting">ERP Uploaded CB</th>
                                                            <!-- <th id="x.issuedate" class="text-center sorting">Remaining CB Bal</th> -->
                                                            <th id="lsttransactdt" class="text-center sorting">Last Transaction date</th>
                                                            <th id="lastuploaddt" class="text-center sorting">Last Uploading Date</th>
                                                            <th id="bnk" class="text-center sorting">Assignment Pending </th>
                                                            <th id="mismatch_days_count" class="text-center sorting">Working Day Missing</th>
                                                            <th>Operation</th>
                                                            <input type="hidden" id="col" name="col" value="">
                                                            <input type="hidden" id="ord" name="ord" value="desc">
                                                        </tr>
                                                    </thead>
                                                    <tbody> 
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
    <?php require_once('../../new_footer.php'); ?>
    <script>
        //tooltip mouseover PDF / xsl
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        });

        // Table column filter dynamic 
        $(document).ready(function () {
            //GET ALL COLUMN NAMES
            let th = $('#listing_tab th').map(function () {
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
                        $('#listing_tab td, #listing_tab th').show();
                        $('.table_column_filter .toggles :checkbox').prop('checked', true);
                    } else {
                        $('#listing_tab td, #listing_tab th').hide();
                        $('.table_column_filter .toggles :checkbox').prop('checked', false);
                    }
                    $('#listing_tab td, #listing_tab th').toggle(status);
                } else {
                    $('#listing_tab td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tab th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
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
    <script>
        $('#listing_tab th.sorting').on("click", function(){
            var col = $('#col').val();
            var ord = $('#ord').val();
            if (col == "") {
                // Reset sorting classes for all headers
                $('#listing_tab th').removeClass('desc asc');
                // Add ascending class to the clicked header
                $(this).addClass('asc');
                // Set column and order values
                var col = $(this).attr("id");
                var ord = "asc";
                $('#col').val(col);
                $('#ord').val(ord);
            } else {
                if ($(this).hasClass('asc')) {
                    // Reset sorting classes for all headers
                    $('#listing_tab th').removeClass('desc asc');
                    // Add descending class to the clicked header
                    $(this).addClass('desc');
                    // Set column and order values
                    var col = $(this).attr("id");
                    var ord = "desc";
                    $('#col').val(col);
                    $('#ord').val(ord);
                } else {
                    // Reset sorting classes for all headers
                    $('#listing_tab th').removeClass('desc asc');
                    // Add ascending class to the clicked header
                    $(this).addClass('asc');
                    // Set column and order values
                    var col = $(this).attr("id");
                    var ord = "asc";
                    $('#col').val(col);
                    $('#ord').val(ord);
                }
            }
            load_data(); 
        });


        function load_data(current, start) {
            var limit       = $('#maxRows').val();
            var orgid       = $('#orgid').val();
            var acc_nm      = $('#acc_nm').val();
            var accNo       = $('#accNo').val();
            var bnkNm       = $('#bnkNm').val();
            var brnchNm     = $('#brnchNm').val();
            var acctyp      = $('#acctyp').val();
            var acc_amnt    = $('#acc_amnt').val();
            var col         = $('#col').val();
            var ord         = $('#ord').val();
            var searchall   =  $('#search_input_all').val();
            var from_dt = $('#from_date').val().replace(/-/g, '/');
            if (from_dt) {
                var parts = from_dt.split('/');
                from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
            }

            var to_dt = $('#to_date').val().replace(/-/g, '/');
            if (to_dt) {
                var parts = to_dt.split('/');
                to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
            }
            $.ajax({
                url: "bank_stmt_dasbord_list_ajax.php", 
                method: "POST",    
                data: {
                    action: "list_dtls",
                    page: current,
                    limit: limit,
                    start: start,
                    col: col,
                    ord: ord,
                    from_dt: from_dt,
                    to_dt:to_dt,
                    orgid:orgid,
                    acc_nm:acc_nm,
                    accNo:accNo,
                    acctyp:acctyp,
                    bnkNm:bnkNm,
                    brnchNm:brnchNm,
                    acc_amnt:acc_amnt,
                    searchall:searchall
                }, 
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },               
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    $('#listing_tab tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);     
                }
            });
        }

        function navPage(current) {
            $('li.page-item').removeClass('active');    
            $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            load_data(current);
        }

        $(document).ready(function(){
            load_data(); 
            //$('#listing_tab th').addClass('sorting');            
       
        });  
    </script>
    <script>
        //----PDF and Excel-----
        function download_excel(option) {
            var orgid       = $('#orgid').val();
            var acc_nm      = $('#acc_nm').val();
            var accNo       = $('#accNo').val();
            var bnkNm       = $('#bnkNm').val();
            var brnchNm     = $('#brnchNm').val();
            var acctyp      = $('#acctyp').val();
            var acc_amnt    = $('#acc_amnt').val();
            var col         = $('#col').val();
            var ord         = $('#ord').val();
            var searchall   =  $('#search_input_all').val();
            var from_dt = $('#from_date').val().replace(/-/g, '/');
            if (from_dt) {
                var parts = from_dt.split('/');
                from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
            }

            var to_dt = $('#to_date').val().replace(/-/g, '/');
            if (to_dt) {
                var parts = to_dt.split('/');
                to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
            }
            var list_dtls = 'list_dtls';
            if(option == 2){
                allActivity('Excel Data');
                $.ajax({
                    url: "bank_stmt_dasbord_list_excel.php",
                    method: "POST",
                    data: {
                        action: "list_dtls",
                        col: col,
                        ord: ord,
                        from_dt: from_dt,
                        to_dt:to_dt,
                        orgid:orgid,
                        acc_nm:acc_nm,
                        accNo:accNo,
                        acctyp:acctyp,
                        bnkNm:bnkNm,
                        brnchNm:brnchNm,
                        acc_amnt:acc_amnt,
                        searchall:searchall
                    },
                    success: function(data) {
                        var blob = new Blob([data], {
                            type: 'text/csv'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'Bank_Statement_Dasbord_List.csv';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    }
                    
                })
            }
            if(option == '1'){
                window.location.replace("bank_stmt_dasbord_list_pdf.php?action=" + list_dtls + "&acc_nm=" + acc_nm +  "&acctyp=" + acctyp +  "&bnkNm=" + bnkNm  + "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&accNo=" + accNo + "&acc_amnt=" + acc_amnt  + "&brnchNm=" + brnchNm + "&orgid=" + orgid );
                allActivity('PDF Data');
            }
            
        }
    </script> 
    <script>
        $(function() {
            // Function to calculate a date exactly 6 months after a given date
            function addSixMonths(dateString) {
                let date = new Date(dateString);
                date.setMonth(date.getMonth() + 6);
                
                // To format as YYYY-MM-DD, we use parts:
                let year = date.getFullYear();
                let monthStr = String(date.getMonth() + 1).padStart(2, '0');
                let dayStr = String(date.getDate()).padStart(2, '0');
                
                return `${year}-${monthStr}-${dayStr}`;
            }

            // --- Event Listener for 'From Date' ---
            $('#from_date').on('change', function() {
                var from = $(this).val();

                if (from) {
                    // 1. Set the minimum for 'To Date' to be the 'From Date'
                    $('#to_date').attr('min', from);

                    // 2. Calculate the date exactly 6 months from the 'From Date'
                    let six_months_later = addSixMonths(from);

                    // 3. Set the 'To Date' input value automatically to 6 months later
                    $('#to_date').val(six_months_later);

                    // 4. Also set the maximum allowed date for 'To Date' to enforce the 6-month limit
                    // (This is redundant now, but keeps the max constraint active if the user tries to manually change it later)
                    $('#to_date').attr('max', six_months_later); 
                } else {
                    // If 'From Date' is cleared, clear 'To Date' and remove min/max attributes
                    $('#to_date').val('');
                    $('#to_date').removeAttr('min').removeAttr('max');
                }
                
                // Load data with the new date range
                load_data('', 0);
            });

            // --- Event Listener for 'To Date' (Primarily for manual changes and validation) ---
            $('#to_date').on('change', function() {
                var to = $(this).val();
                var from = $('#from_date').val();

                if (to) {
                    // 1. Set the maximum for 'From Date'
                    $('#from_date').attr('max', to);
                    
                    // 2. Validate the 6-month limit if 'From Date' is also selected
                    if (from) {
                        let sixMonthsLaterLimit = new Date(addSixMonths(from));
                        let selectedToDate = new Date(to);

                        // Check if the 'To Date' is after the calculated 6-month limit
                        if (selectedToDate > sixMonthsLaterLimit) {
                            alert('The selected date range is limited to a maximum of 6 months. Please select a "To Date" within 6 months of the "From Date".');
                            
                            // Re-set to the 6-month limit date as a correction
                            $(this).val(addSixMonths(from)); 
                        }
                    }
                } else {
                    // If 'To Date' is cleared, remove the max from 'From Date'
                    $('#from_date').removeAttr('max');
                }
                
                // Load data with the new date range (either manually selected or corrected)
                load_data('', 0);
            });
        });
    </script>
    <script>
        var module = "Finance";
        var sub_module = "Bank Statement Dashboard";
        var sts_dtls = "Download Excel/PDF";
        var module_dtls = "finance/bank_stmt_dasbord/index.php";
        var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
        var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
        // AJAX function to all activity
        function allActivity(action) {
            $.ajax({
                url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
                method: 'POST',
                data: {
                    module: module,
                    sub_module: sub_module,
                    sts_dtls: action,
                    module_dtls: module_dtls,
                    ip_address: ip_address,
                    sessionid: sessionid
                },
                success: function(response) {
                    console.log('All Activity:', response);
                },
                error: function(xhr, status, error) {
                    console.error('Error in All Activity AJAX request:', error);
                }
            });
        }
    </script>
    
    
   
   






