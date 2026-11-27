<?php 
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../approvalmatrixfunction.php');
    require_once('../../new_header.php');

    $accid = $_GET['accid'];
    $acuntNo = $_GET['acuntNo'];
    $from_dt = $_GET['from_dt'];
    $to_dt = $_GET['to_dt'];
?> 
    <title> Account Wise Statement : Suryam Group</title>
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
        #showledgerstmtdiv{
            max-height:500px;overflow:scroll;
        }
    </style>
    <div id="page-wrapper">
        <section class="top-sec" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success my-1 p-2 text-center">Account Wise Statement
                        <span class="pull-right">
                             <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                             <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            <a href="index.php"><i class="fa-solid fa-square-left fa-xl"></i></a>
                        </span>
                    </h4>
                </div>
            </div>
            <?php 
                $sql = mysqli_query($con, "SELECT x.`id`, x.`acc_type`, x.`bnkname` AS bnkid, x.`accnm`, x.`accntnum`, x.`accamount`, CASE WHEN x.acc_type = '1' THEN fb.bnkname WHEN x.acc_type = '2' THEN wc.alies_name ELSE 'Not Available' END AS bank_name, CASE WHEN x.acc_type = '1' THEN fb.branch WHEN x.acc_type = '2' THEN wc.bnkloc
                ELSE 'Not Available' END AS branch_name, CASE WHEN x.acc_type = '1' THEN 'Bank' WHEN x.acc_type = '2' THEN 'Working Capital' ELSE 'Not Available' END AS acctype,o.`organisation` FROM `fin_bankaccount` x LEFT JOIN `fin_bank` fb ON fb.`id` = x.`bnkname` 
                LEFT JOIN `fin_work_capital` wc ON wc.`id` = x.`bnkname` LEFT JOIN `prj_organisation` o ON o.`id` = x.`orgid` WHERE x.`status`='1' AND x.`id` = '$accid'" );
                $fetch = mysqli_fetch_object($sql);
                $accnm         = $fetch->accnm;
                $accntnum      = $fetch->accntnum;
                $bank_name     = $fetch->bank_name;
                $branch_name   = $fetch->branch_name;
                $acctype       = $fetch->acctype;
                $orgNm         = $fetch->organisation;
                $accamount     = ($fetch->accamount!='') ? "&#8377; " . number_format($fetch->accamount, 2) : '0.00'; ;
            ?>
            <div class="row p-1">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-4">
                            <div class="form-group mb-1">
                            <label><strong>Account Name :</strong></label>
                            <?php echo $accnm; ?>
                            </div>
                    </div>
                    <div class="col-lg-4">
                            <div class="form-group mb-1">
                            <label><strong>Account Number :</strong></label>
                            <b style="color:blue;"><?php echo $accntnum; ?></b>
                            </div>
                    </div>
                    <div class="col-lg-4">
                            <div class="form-group mb-1">
                            <label><strong>Bank :</strong></label>
                            <?php echo $bank_name; ?>
                            </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-4">
                            <div class="form-group mb-1">
                            <label><strong>Branch :</strong></label>
                            <?php echo $branch_name; ?>
                            </div>
                    </div>
                    <div class="col-lg-4">
                            <div class="form-group mb-1">
                            <label><strong>Account Type :</strong></label>
                            <?php echo $acctype; ?>
                            </div>
                    </div>
                    <div class="col-lg-4">
                            <div class="form-group mb-1">
                            <label><strong>Account Amount :</strong></label>
                            <?php echo $accamount; ?>
                            </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-4">
                        <div class="form-group mb-1">
                        <label><strong>Total CR Transaction :</strong></label>
                        <b id="total_cr_trans" style="color:green;"></b>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group mb-1">
                        <label><strong>Total DR Transaction :</strong></label>
                        <b id="total_dr_trans" style="color:#a80d08ff;"></b>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group mb-1">
                        <label><strong>ERP Assigned CB <span style="color: green;">(Only Assigned Approved)</span> :</strong></label>
                        <b id="erp_assigned_cb" style="color:#ab05ab;"></b>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-4">
                        <div class="form-group mb-1">
                        <label><strong>ERP Uploaded CB :</strong></label>
                        <b id="erp_uploaded_cb" style="color:#ab1d08;"></b>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group mb-1">
                        <label><strong>Assignment Pending :</strong></label>
                        <b id="assignment_pending" style="color:#d79307;"></b>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group mb-1">
                        <label><strong>Working Day Missing :</strong></label>
                        <b id="missing_days" style="color:red;"></b>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-4">
                        <div class="form-group mb-1">
                        <label><strong>Organisation :</strong></label>
                        <b style="color:#ab1d08;"><?php echo $orgNm;?></b>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="panel tabbed-panel panel-info mt-1">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                                <ul class="nav nav-tabs">
                                    <li class="active">
                                        <a href="account_wise_stmt.php?accid=<?php echo $accid;?>&acuntNo=<?php echo $acuntNo;?>&from_dt=<?php echo $from_dt;?>&to_dt=<?php echo $to_dt;?>&type=accuntDtls">All <span id="all_tab" class="badge badge-light"></span></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1 mt-1">
                                    <span>
                                    <button onclick="showepcledger();" class="btn btn-success" style="font-weight: bold;" data-toggle="modal" data-target="#myModal">Missing Days</button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="tab-content">
                            <div class="panel-heading clearfix p-0">
                                <div class="form-row">
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <input type="date" name="from_date" class="form-control" id="from_date" value="<?php echo $from_dt;?>" onchange="load_data('',0);">
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <input type="date" name="to_date" class="form-control" id="to_date" value="<?php echo $to_dt;?>" onchange="load_data('',0);">
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="impId" id="impId" class="form-control select2" onchange="load_data('',0);">
                                                <option value=""> -- Import Id -- </option>
                                                <?php
                                                $qrymtrid = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE `account_num`='$acuntNo' ORDER BY `id` ASC");
                                                while ($ftch_mtrid = mysqli_fetch_object($qrymtrid)) {
                                                    echo "<option value='" . $ftch_mtrid->id . "'>" . $ftch_mtrid->id . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="trstnyp" id="trstnyp" class="form-control select2" onchange="load_data('',0);">
                                                <option value=''>-- Transaction Type --</option>
                                                <option value='Credit'>Credit</option>
                                                <option value='Debit'>Debit</option>
                                            </select>  
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="input-group mb-1 custom-search-form">
                                            <input type="text" class="form-control" id="search_input_all" onkeyup="load_data('',0)" placeholder="Search..." autocomplete="off">
                                            <span class="input-group-btn">
                                                <button class="btn btn-primary" type="button">
                                                    <i class="fa fa-search"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div style="display: flex; justify-content: space-between; align-items: center; height: 34px;">
                                            <div class="num_rows mb-1" style="flex-grow: 5; max-width: 60px;">
                                                <select class="form-control select2" name="state" id="maxRows" onChange="load_data('',0);" style="height: 34px; padding: 6px 4px;">
                                                    <option value="10">10</option>
                                                    <option value="25">25</option>
                                                    <option value="50">50</option>
                                                    <option value="100">100</option>
                                                    <option value="200">200</option>
                                                    <option value="500">All (Max 500)</option>
                                                </select>
                                            </div>
                                            <div style="display: flex; gap: 2px;">
                                                <a class="btn btn-bitbucket" onClick="window.location.reload();" style="height: 34px; width: 34px; padding: 6px 0; line-height: 20px;">
                                                    <i class="fa-duotone fa-arrows-rotate"></i>
                                                </a>
                                                <div>
                                                    <span class="table_filtericon" style="width: 34px; height: 34px; cursor: pointer; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true" style="padding: 6px 8px; height: 34px; width: 34px;"></i>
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
                            </div>
                        </div>
                        <div class="panel-body p-0" id="resultDetails">
                            <div class="tab-content">
                                <div class="tab-pane fade active in" id="tab-info-1">
                                    <div class="table-responsive">
                                        <table class="table table-bordered w-100" id="listing_tab">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th>Sl.no</th>
                                                    <th id="imp.id" class="text-center sorting">Import Id</th>
                                                    <th id="imp.transac_dt" class="text-center sorting">Transaction Date</th>
                                                    <th id="imp.transac_type" class="text-center sorting">Transaction Type</th>
                                                    <th id="imp.transac_amt" class="text-center sorting">Transaction Amount</th>
                                                    <th id="imp.id" class="text-center sorting">Bank CB</th>
                                                    <th id="imp.transac_type" class="text-center sorting">ERP Assigned CB</th>
                                                    <th id="erp_upload_CB" class="text-center sorting">ERP Uploaded CB</th>
                                                    <th id="imp.id" class="text-center sorting">Assigned Status</th>
                                                    <th id="imp.id" class="text-center sorting">Status Details</th>
                                                    <input type="hidden" id="col" name="col" value="">
                                                    <input type="hidden" id="ord" name="ord" value="desc">
                                                    <input type="hidden" id="accid" name="accid" value="<?php echo $accid;?>">
                                                    <input type="hidden" id="accNo" name="accNo" value="<?php echo $acuntNo;?>">
                                                    <input type="hidden" id="initial_from_dt" value="">
                                                    <input type="hidden" id="initial_to_dt" value="">
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div id="rows_count"></div>
                        </div>
                        <!-- /.panel-body -->
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
    <div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title text-center"><strong>Missing transaction Dates</strong></h4>
                </div>
                <div class="modal-body" style="padding-top:0px;"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <?php require_once('../../new_footer.php'); ?>
    <script>
        $(function() {
            $('#from_date').on('change', function() {
                var from = $(this).val();
                $('#to_date').attr('min', from);
            });

            $('#to_date').on('change', function() {
                var to = $(this).val();
                $('#from_date').attr('max', to);
            });
            $('#from_date').trigger('change');
            $('#to_date').trigger('change');
        });
    </script>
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

        const default_from_dt = '<?php echo $from_dt; ?>';
        const default_to_dt = '<?php echo $to_dt; ?>';
        function load_data(current, start) {
            var limit       = $('#maxRows').val();
            var accid       = $('#accid').val();
            var accNo       = $('#accNo').val();
            var trstnyp     = $('#trstnyp').val();
            var impId       = $('#impId').val();
            var col         = $('#col').val();
            var ord         = $('#ord').val();
            var searchall   =  $('#search_input_all').val();
            var from_date_val = $('#from_date').val() || default_from_dt;
            var to_date_val   = $('#to_date').val() || default_to_dt;

            var from_dt = '';
            if (from_date_val) {
                var parts = from_date_val.replace(/-/g, '/').split('/');
                from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
            }
            
            var to_dt = '';
            if (to_date_val) {
                var parts = to_date_val.replace(/-/g, '/').split('/');
                to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
            }
            $.ajax({
                url: "account_wise_stmt_list_ajax.php", 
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
                    accid:accid,
                    accNo:accNo,
                    trstnyp:trstnyp,
                    impId:impId,
                    searchall:searchall
                }, 
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },               
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    $('#listing_tab tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']); 
                     
                    // --- Start of new code to display summary data ---
                    $('#total_cr_trans').html(obj['total_credit']);
                    $('#total_dr_trans').html(obj['total_debit']);
                    $('#erp_assigned_cb').html(obj['erp_assigned_cb']);
                    $('#erp_uploaded_cb').html(obj['erp_uploaded_cb']);
                    $('#assignment_pending').html(obj['assignment_pending']);
                    $('#missing_days').html(obj['mismatch_days']);
                    $('#all_tab').html(obj['all_tab']);
                    $('#initial_from_dt').val(obj['from_dt']);
                    $('#initial_to_dt').val(obj['to_dt']);
                    // --- End of new code to display summary data ---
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
        function download_excelpdf(option) {
            var accid       = $('#accid').val();
            var accNo       = $('#accNo').val();
            var trstnyp     = $('#trstnyp').val();
            var impId       = $('#impId').val();
            var col         = $('#col').val();
            var ord         = $('#ord').val();
            var searchall   =  $('#search_input_all').val();
            var from_date_val= $('#from_date').val() || default_from_dt;
            var to_date_val  = $('#to_date').val() || default_to_dt;

            var from_dt = '';
            if (from_date_val) {
                var parts = from_date_val.replace(/-/g, '/').split('/');
                from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
            }
            
            var to_dt = '';
            if (to_date_val) {
                var parts = to_date_val.replace(/-/g, '/').split('/');
                to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
            }
            var list_dtls = 'list_dtls';
            if(option == 2){
                allActivity('Excel Data');
                $.ajax({
                    url: "account_wise_stmt_list_excel.php",
                    method: "POST",
                    data: {
                        action: "list_dtls",
                        col: col,
                        ord: ord,
                        from_dt: from_dt,
                        to_dt:to_dt,
                        accid:accid,
                        accNo:accNo,
                        trstnyp:trstnyp,
                        impId:impId,
                        searchall:searchall
                    },
                    success: function(data) {
                        var blob = new Blob([data], {
                            type: 'text/csv'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'Account_Wise_Dasbord_List.csv';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    }
                })
            }
            if(option == '1'){
                allActivity('PDF Data');
                window.location.replace("account_wise_stmt_list_pdf.php?action=" + list_dtls + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&accid=" + accid + "&accNo=" + accNo + "&trstnyp=" + trstnyp + "&impId=" + impId + "&searchall=" + searchall );
            }
        }
    </script> 
    <script>
        function showepcledger(){
            var accid       = $('#accid').val();
            var accNo       = $('#accNo').val();
            var initial_from_dt= $('#initial_from_dt').val() || default_from_dt;
            var initial_to_dt  = $('#initial_to_dt').val() || default_to_dt;
            $.ajax({
                url: "Get_Missing_date.php",
                type: "POST",
                data: {action : "showemisDay",accid:accid,accNo:accNo,initial_from_dt:initial_from_dt,initial_to_dt:initial_to_dt},
                success: function(res){
                    //$(".modal-title").html("Account Transaction Missing Days");
                    $(".modal-body").html(res);
                }
            });
        }
    </script>
    <script>
        var module = "Finance";
        var sub_module = "Bank Statement Dashboard";
        var sub_sub_module = "Account Wise Statement";
        var sts_dtls = "Download Excel/PDF";
        var module_dtls = "finance/bank_stmt_dasbord/account_wise_stmt.php?accid=<?php echo $accid;?>&acuntNo=<?php echo $acuntNo;?>&from_dt=<?php echo $from_dt;?>&to_dt=<?php echo $to_dt;?>&type=accuntDtls";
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
                    sub_sub_module:sub_sub_module,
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
