<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    require_once('../../../new_header.php');
?> 
    <title> Project Capitalization Report : Suryam Group</title>
<?php
    $sessionid    = $_SESSION['ERP_SESS_ID'];

    $val_tab_list = $_GET['tab_list'];
    if($val_tab_list !=''){
        if($val_tab_list == 'live_tab')$acive_class1 = 'active';
        else $acive_class1 = '';
    }else{
        $acive_class = 'active';
    }
    
    //$all   = mysqli_query($con, "SELECT p.`id` FROM `prj_project` p WHERE p.`status` ='1' AND p.`ptype` IN ('EPC','RESCO','Powerplant')");
    $all   = mysqli_query($con, "SELECT p.`id` FROM `prj_project` p WHERE p.`status` ='1'");
    $tot_all = mysqli_num_rows($all);
    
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
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                    <h4 class="alert-success my-1 p-1 text-center">Project Capitalization Report</h4>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12 px-2">
                                <ul class="nav nav-tabs" id="tab">
                                    <li class="<?=$acive_class ?>">
                                        <a href="index.php" aria-expanded="true">All <span class="badge"><?php echo $tot_all; ?></span></a>
                                    </li>
                                </ul>
                                <input type="hidden" name="menuid" id="menuid" value="<?php //echo $menuid;?>"> <!--menu-->
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 px-2 text-center">
                                <!-- <p class="mb-0 text-white bg-primary p-2 text-center">
                                   <strong>Note :- </strong> Only EPC, RESCO, and Powerplant type projects are being displayed.
                                </p> -->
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
                                                        <input type="date" name="from_date" class="form-control " id="from_date" placeholder="From Date" onchange="load_data('',0)" value="">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="to_date" class="form-control" id="to_date" placeholder="To Date" onchange="load_data('',0)" value="">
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
                                                        <select name="prjId" class="form-control select2" id="prjId" onChange="load_data('', 0)">
                                                            <option value="">-- Project Name --</option>
                                                            <?php 
                                                            //$fetchpro = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE `status` = '1' AND ptype IN ('EPC','RESCO','Powerplant')");
                                                            $fetchpro = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE `status` = '1' ");
                                                            while ($fetchprjproject = mysqli_fetch_object($fetchpro)) { ?>
                                                                <option value="<?php echo $fetchprjproject->id; ?>"><?php echo $fetchprjproject->pname; ?></option>
                                                                <?php 
                                                            } 
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select class="form-control" name="prj_type" id="prj_type" onChange="load_data('', 0)">
                                                            <option value="">-- Project Type --</option>
                                                            <?php
                                                            $fetchprotyp = mysqli_query($con, "SELECT id, ptype FROM `prj_project` WHERE `status` = '1' AND ptype IS NOT NULL AND ptype != '' GROUP BY ptype");
                                                            while ($fetchprjprojecttyp = mysqli_fetch_object($fetchprotyp)) { ?>
                                                                <option value="<?php echo $fetchprjprojecttyp->ptype; ?>"><?php echo $fetchprjprojecttyp->ptype; ?></option>
                                                                <?php 
                                                            }
                                                            ?>
                                                            <!-- <option value="EPC">EPC</option>
                                                            <option value="RESCO">RESCO</option>
                                                            <option value="Powerplant">Powerplant</option> -->
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="prj_val" id="prj_val" class="form-control select2" onchange="load_data('',0)">
                                                            <?php
                                                            $getPrjval = mysqli_query($con, "SELECT DISTINCT total_projectval FROM (SELECT COALESCE(SUM(pv.`project_value`), 0) AS total_projectval FROM `prj_project` p 
                                                            LEFT JOIN `prj_valuation` pv ON pv.`project_id` = p.`id` 
                                                            WHERE p.`status` ='1' GROUP BY p.id ) t ORDER BY total_projectval ASC");
                                                            echo "<option value=''>-- Project Value --</option>";
                                                            if($getPrjval->num_rows > 0){
                                                                while ($ftch_Prjval = $getPrjval->fetch_object()) {
                                                                    echo "<option value='".$ftch_Prjval->total_projectval."'>".$ftch_Prjval->total_projectval."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="prj_crdit" id="prj_crdit" class="form-control select2" onchange="load_data('',0)">
                                                            <?php
                                                            /* $getprj_credit = mysqli_query($con, "SELECT DISTINCT proj_credit_amount FROM ( SELECT COALESCE(pcrl.credit_amount, 0) AS proj_credit_amount FROM `prj_project` p 
                                                            LEFT JOIN `project_cr_limit` pcrl ON pcrl.id = ( SELECT pc2.id FROM project_cr_limit pc2 WHERE pc2.project_id = p.id AND pc2.status = 1 AND pc2.credit_type = '1' AND CURDATE() BETWEEN pc2.form_date AND pc2.exp_date  ORDER BY pc2.exp_date DESC LIMIT 1 )
                                                            WHERE p.`status` ='1' AND p.`ptype` IN ('EPC','RESCO','Powerplant') GROUP BY p.id ) t ORDER BY proj_credit_amount ASC"); */
                                                            $getprj_credit = mysqli_query($con, "SELECT DISTINCT proj_credit_amount FROM ( SELECT COALESCE(pcrl.credit_amount, 0) AS proj_credit_amount FROM `prj_project` p 
                                                            LEFT JOIN `project_cr_limit` pcrl ON pcrl.id = ( SELECT pc2.id FROM project_cr_limit pc2 WHERE pc2.project_id = p.id AND pc2.status = 1 AND pc2.credit_type = '1' AND CURDATE() BETWEEN pc2.form_date AND pc2.exp_date  ORDER BY pc2.exp_date DESC LIMIT 1 )
                                                            WHERE p.`status` ='1' GROUP BY p.id ) t ORDER BY proj_credit_amount ASC");
                                                            echo "<option value=''>-- Project Credit Limit --</option>";
                                                            if($getprj_credit->num_rows > 0){
                                                                while ($ftch_prj_credit = $getprj_credit->fetch_object()) {
                                                                    echo "<option value='".$ftch_prj_credit->proj_credit_amount."'>".$ftch_prj_credit->proj_credit_amount."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="input-group mb-1 custom-search-form">
                                                        <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);" autocomplete="off">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary" type="button">
                                                                <i class="fa fa-search"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-0"></div>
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
                                                            <th id="o.organisation" class="text-center sorting">Organization</th>
                                                            <th id="p.pname" class="text-center sorting">Project Name</th>
                                                            <th id="p.ptype" class="text-center sorting">Project Type</th>
                                                            <th id="prjVal" class="text-center sorting">Project Value</th>
                                                            <th id="created_on" class="text-center sorting">Creation Date</th>
                                                            <th id="created_on" class="text-center sorting">Duration</th>
                                                            <th id="prjCredit" class="text-center sorting">Project Credit Limit</th>
                                                            <th id="p.pname" class="text-center sorting">Inprocess Amount</th>
                                                            <th id="p.pname" class="text-center sorting">Total Amount Paid</th>
                                                            <th id="p.pname" class="text-center sorting">Total Collection</th>
                                                            <th id="p.pname" class="text-center sorting">Debit/Credit Balance</th>
                                                            <th id="p.pname" class="text-center sorting">Limit Available</th>
                                                            <!--<th>Operation</th>-->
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
    <div class="modal fade" id="paidModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center">Project Payment Details</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="paidModalBody">
            </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="sourceModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
            
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title text-center" id="source_wise_dtls">Source Wise Details</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body" id="sourceModalBody">
            </div>

            </div>
        </div>
    </div>
    <div class="modal fade" id="dtlsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center" id="headermodelDtls"></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="dtlsModalBody">
            </div>
            </div>
        </div>
    </div>
    <!----Paid Amount ---->
    <div class="modal fade" id="myModal69" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close clear" data-dismiss="modal" aria-label="Close">&times;</button>
                    <h4 class="modal-title" id="invdtlmodhead3">Vendor Invoice Note Details</h4>
                </div>
                <div class="modal-body" style="padding-top: 0px" id="invdtlmodbdy3"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger clear" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <?php require_once('../../../new_footer.php'); ?>
    <script>
        //tooltip mouseover PDF / xsl
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        });

        $(document).ready(function(){
            load_data(); 
            //$('#listing_tab th').addClass('sorting');            
       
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
            var prjId       = $('#prjId').val();
            var prj_type    = $('#prj_type').val();
            var prj_val     = $('#prj_val').val();
            var prj_crdit   = $('#prj_crdit').val();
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
                url: "project_captliztin_list_ajax.php", 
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
                    prjId:prjId,
                    prj_type:prj_type,
                    prj_val:prj_val,
                    prj_crdit:prj_crdit,
                    searchall:searchall
                }, 
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },               
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    $('#listing_tab tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);  
                    fetch_projectBalances();   
                }
            });
        }

        function fetch_projectBalances() {
            $('[id^="DRCRbalance_"]').each(function() {
                const $balanceEl = $(this);
                const id = $balanceEl.attr('id'); 
                const projectId = id.split('_')[1];

                //-- Get row using only project-id
                const $row = $(`tr[data-project-id="${projectId}"]`);
                const prj_creditLimit = parseFloat($row.data('credit-limit')) || 0;
                const rawPrjVal = $row.data('prj_val');
                
                let prjVal_clean = rawPrjVal.toString().replace(/,/g, '').trim();

                prjVal_clean = parseFloat(prjVal_clean) || 0;

                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                    type: "POST",
                    data: {
                        action: 'getProjectReportValueNew',
                        p_id: projectId,

                    },
                    success: function(res) {
                        let parsedResponse;
                        try {
                            parsedResponse = JSON.parse(res);
                        } catch (e) {
                            $(`#DRCRbalance_${projectId}`).html('0');
                            $(`#totInprcesAmntSubprjwise_${projectId}`).html('0');
                            $(`.paid_${projectId}`).html('0');
                            $(`.collection_${projectId}`).html('0');
                            $(`.limit_available_${projectId}`).html('0');
                            return;
                        }

                        const balance_sw = parsedResponse.totals.sprjWiseDRCRBalance_sw ?? 0;
                        const balance = parseFloat(parsedResponse.totals.sprjWiseDRCRBalance_sw ?? 0);
                        const totInprcesAmntSubprjwise = parsedResponse.totals.A_GrandTotalPending ?? 0;
                        const paid = parsedResponse.totals.G_ApprovedAssignment ?? '0';
                        const collection = parsedResponse.ProjectDtls.totalCollAmt ?? '0';
                        const limitAvail_Amnt = parsedResponse.totals.GrandTotSuprjBalance_SW ?? 0;
                        
                        let limitAvail_clean = limitAvail_Amnt.replace(/,/g, '').replace(/DR|CR/gi, '').trim();

                        let limitAvail_show = parseFloat(limitAvail_clean) || 0;

                        $balanceEl.html(`<b style="color:blue; cursor:pointer" data-toggle="tooltip" title="(Total Amount Paid – Total Collection)">${balance_sw}</b>`);
                        $(`#totInprcesAmntSubprjwise_${projectId}`).html(`<b style="color:brown">${totInprcesAmntSubprjwise}</b>`);
                        $(`.paid_${projectId}`).html(`<b style="color:brown">${paid}</b>`);
                        $(`.collection_${projectId}`).html(`<b style="color:green">${collection}</b>`);
                        
                        
                        if (limitAvail_show < 0 || limitAvail_show > prjVal_clean) {
                            $(`.limit_available_${projectId}`).html(`<b style="color:red; cursor:pointer" data-toggle="tooltip" title="Available limit cannot be greater than the project value">${limitAvail_Amnt}</b>`);
                        } else {
                            $(`.limit_available_${projectId}`).html(`<b style="color:darkblue;">${limitAvail_Amnt}</b>`);
                        }
                        
                    },
                    error: function() {
                        $(`#DRCRbalance_${projectId}`).html('0');
                        $(`#totInprcesAmntSubprjwise_${projectId}`).html('0');
                        $(`.paid_${projectId}`).html('0');
                        $(`.collection_${projectId}`).html('0');
                        $(`.limit_available_${projectId}`).html('0');
                    }
                });
            });
        }

        function navPage(current) {
            $('li.page-item').removeClass('active');    
            $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            load_data(current);
        }
    </script>
    <script>
        //----PDF and Excel-----
        function download_excel(option) {
            var orgid       = $('#orgid').val();
            var prjId       = $('#prjId').val();
            var prj_type    = $('#prj_type').val();
            var prj_val     = $('#prj_val').val();
            var prj_crdit   = $('#prj_crdit').val();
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
                    url: "project_captliztin_list_excel.php",
                    method: "POST",
                    data: {
                        action: "list_dtls",
                        col: col,
                        ord: ord,
                        from_dt: from_dt,
                        to_dt:to_dt,
                        orgid:orgid,
                        prjId:prjId,
                        prj_type:prj_type,
                        prj_val:prj_val,
                        prj_crdit:prj_crdit,
                        searchall:searchall
                    },
                    success: function(data) {
                        var blob = new Blob([data], {
                            type: 'text/csv'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'Project_Capitalization_Report.csv';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    }
                    
                })
            }
            if(option == '1'){
                window.location.replace("project_captliztin_list_pdf.php?action=" + list_dtls + "&orgid=" + orgid + "&prjId=" + prjId + "&prj_type=" + prj_type + "&prj_val=" + prj_val + "&prj_crdit=" + prj_crdit + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&searchall=" + searchall);
                allActivity('PDF Data');
            }
            
        }
    </script> 
    <script>
        var module      = "Finance";
        var sub_module  = "Project Capitalization Report";
        var sts_dtls    = "Download Excel/PDF";
        var module_dtls = "finance/agingreport/project_captlize/project_captliztin.php";
        var sessionid   = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
        var ip_address  = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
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
    <script>
        function openPaidPopup(projectId, projectNm, Project_creditAmnt, type){
            $('#paidModal').modal('show');
            let action = "";

            if (type === 'Paid_type') {
                action = "get_Project_PaidDetails";
            }
            if (!action || action.trim() === "") {
                $('#paidModalBody').html(`<div class="alert alert-warning text-center m-3">No records found</div>`
                );
                return; 
            }

            $('#paidModalBody').html('<i class="fa fa-spinner fa-spin"></i> Loading...');

            $.ajax({
                url: "Get_Project_wise_details.php",
                type: "POST",
                data: {
                    action: action,
                    p_id: projectId,
                    projectNm:projectNm,
                    Project_creditAmnt:Project_creditAmnt
                },
                success: function(res){
                    $('#paidModalBody').html(res);
                },
                error: function(){
                    $('#paidModalBody').html(`<div class="alert alert-danger text-center m-3" role="alert"><strong>Error!</strong> Could not load the payment data.</div>`);
                }
            });
        }

        //===== Source Wise Details ====
        function openSourcePopup(projectId, source, projectNm){
            $('#sourceModal').modal('show');
            $('#source_wise_dtls').text(source + ' Wise Details');
            $('#sourceModalBody').html('<i class="fa fa-spinner fa-spin"></i> Loading...');

            $.ajax({
                url: "Get_Project_wise_details.php",
                type: "POST",
                data: {
                    action: "get_source_wiseDetails",
                    p_id: projectId,
                    source: source,
                    projectNm:projectNm
                },
                success: function(res){
                    $('#sourceModalBody').html(res);
                },
                error: function(){
                    $('#sourceModalBody').html(`<div class="alert alert-danger text-center m-3" role="alert"><strong>Error!</strong> Could not load the data.</div>`);
                }
            });
        }

        //===== Project wise subproject details popup ====
        function openSubPrjpup(projectId, projectNm, total_projectval, action_type){
            //console.log(projectId, projectNm, total_projectval, action_type);
            $('#dtlsModal').modal('show');
            let action = "";

            if (action_type === 'subprject_dtails') {
                action = "get_SubProject_Details";
                //$('#headermodelDtls').text(projectNm + ' - Sub Project Details');
                $('#headermodelDtls').text('Project Wise Sub Project Details');
            }
            if (action_type === 'ProjctValue_Details') {
                action = "get_ProjctValue_Details";
                $('#headermodelDtls').text('Project Value Details');
            }
            if (!action || action.trim() === "") {
                $('#dtlsModalBody').html(`<div class="alert alert-warning text-center m-3">No records found</div>`
                );
                return; 
            }

            $('#dtlsModalBody').html('<i class="fa fa-spinner fa-spin"></i> Loading...');

            $.ajax({
                url: "Get_Project_wise_details.php",
                type: "POST",
                data: {
                    action: action,
                    p_id: projectId,
                    projectNm:projectNm,
                    total_projectval:total_projectval
                },
                success: function(res){
                    $('#dtlsModalBody').html(res);
                },
                error: function(){
                    $('#dtlsModalBody').html(`<div class="alert alert-danger text-center m-3" role="alert"><strong>Error!</strong> Could not load the payment data.</div>`);
                }
            });
        }

        function extractDetails(usrtype, clickedInputField) {
            var VendorcrlimitID = $("#VendorcrlimitID").val();
            var jocrlimid = $("#jocrlimid").val();
            var vnd_id = $('#vendornm').val();
            var j_o_no = $('#jobodrnum').val();
            //var p_no = $('#prjnm').val();
            var p_no = event.currentTarget.getAttribute('data-prjid');

            var action = "";
            var variable1 = '';
            var variable2 = '';
            var variable3 = '';
            var variable4 = '';
            var variable5 = '';
            var variable6 = '';
            var variable7 = '';

            if (clickedInputField != 'getSubdetails') {
                $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
                $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
            } else {
                $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
                $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
            }

            if (clickedInputField === 'Vcrlimit') {
                action = "crlDtlsSri";
                variable1 = VendorcrlimitID;

            } else if (clickedInputField === 'invcval') {
                action = "vendinvoices";
                variable1 = vnd_id;
                variable2 = j_o_no;
                variable3 = p_no;

            } else if (clickedInputField == 'jobCrlimit') {
                action = "crlDtlsSri";
                variable1 = jocrlimid;

            } else if (clickedInputField == 'jobodervalue') {
                action = "jobodervalue";
                variable1 = vnd_id;
                variable2 = j_o_no;

            } else if (clickedInputField == 'SubPrjCrlView') {
                action = "SubPrjCrlView";
                variable1 = $('#SprjCrLId').val();
                variable2 = p_no;
                variable3 = $('#subPrj').val();

            } else if (clickedInputField == 'sprjDtlsview') {
                action = "sprjDtlsview";
                variable1 = p_no;
                variable3 = $("#totInprcesAmntSubprjwise").val();
                variable4 = $("#totPenPayreqSubprjWise").val();
                variable5 = $("#totPenPayAsignSubprjWise").val();
                variable6 = $("#totPenBankImpSubprjWise").val();
                variable2 = $('#H_PendingChequeEntry').val();
                variable7 = $('#I_ApprovedChequeEntryNotIssued').val();

            } else if (clickedInputField == 'sprjDRCRDtlsview') {
                action = "sprjDRCRDtlsview";
                variable1 = p_no;
                variable2 = $('#subPrj').val();
                variable3 = $('#sprjOveralCollection').val(); //this varible name are not realted to it's name
                variable4 = $('#sprjDRCRbalance').val(); //this varible name are not realted to it's name
                variable5 = $('#sprjOveralPaidAmount').val(); //this varible name are not realted to it's name            

            } else if (clickedInputField == 'getSubdetails') {
                action = "getSubdetails";
                variable1 = p_no;
                variable2 = $('#subPrj').val();
                variable3 = usrtype;
            }
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                type: "POST",
                data: {
                    action: action,
                    variable1: variable1,
                    variable2: variable2,
                    variable3: variable3,
                    variable4: variable4,
                    variable5: variable5,
                    variable6: variable6,
                    variable7: variable7,
                },

                success: function(res) {
                    if (clickedInputField == 'getSubdetails') {
                        $("#invdtlmodhead3").html("Details view ");
                        $("#invdtlmodbdy3").empty().html(res);
                    } else {
                        $("#invdtlmodbdy").empty().html(res);
                        if (clickedInputField == "Vcrlimit") {
                            $("#invdtlmodhead").html('Vendor Credit Limit Details');
                        } else if (clickedInputField == "jobCrlimit") {
                            $("#invdtlmodhead").html('Job Order Credit Limit Details');
                        } else if (clickedInputField == "SubPrjCrlView") {
                            $("#invdtlmodhead").html('Project Credit Limit Details');
                        } else if (clickedInputField == "sprjDtlsview") {
                            $("#invdtlmodhead").html("Details view of Project's  Inprocess Amount ");
                        } else if (clickedInputField == 'jobodervalue') {
                            $("#invdtlmodhead").html('Job Oder Details View ');
                        } else if (clickedInputField == 'sprjDRCRDtlsview') {
                            $("#invdtlmodhead").html('Project  Wise Debit / Credit Balance ');
                        } else if (clickedInputField == 'invcval') {
                            $("#invdtlmodhead").html('Approved Vendor Invoice Details ');
                        }
                    }

                }
            });
        }
    </script>
    
    
   
   






