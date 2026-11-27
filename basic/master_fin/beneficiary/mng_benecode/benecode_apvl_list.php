<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    require_once('../../../new_header.php');
?> 
    <title>Bene Code Approval List : Suryam Group</title>
<?php
    $sessionid=$_SESSION['ERP_SESS_ID'];
   

    $val_tab_list = $_GET['tab_list'];
    if($val_tab_list !=''){
        if($val_tab_list == 'pending_tab')$acive_class1 = 'active';
        else $acive_class1 = '';
    }else{
        $acive_class = 'active';
    }
    
    //== For Toal Count
    /* if ($sessionid == '42' || $sessionid == '520' || $sessionid == '514' || $sessionid == '1' ) {
        $queryData = "SELECT x.id FROM `fin_beneficiary_bencode_details` x WHERE x.`enquiry_status` = 'PENDING' AND (x.`StatusCode_enqry` = 'I' OR x.`StatusCode_enqry` = '' OR x.`StatusCode_enqry` IS NULL)";
    }
    $all     = mysqli_query($con, $queryData);    
    $tot_all = mysqli_num_rows($all);

    //===For  select list 
    if ($sessionid == '42' || $sessionid == '520' || $sessionid == '514' || $sessionid == '1' ) {
        $query = "SELECT x.`demant_account`,x.`BatchId`,x.`BenCode`,x.`Bene_id`,x.`BenName`,x.`subtype_id`,x.`BenIFSC`,x.`BenAcctNo`,x.`BatchRefNo`,x.`StatusCode`,x.`StatusDesc` FROM `fin_beneficiary_bencode_details` x WHERE x.`enquiry_status` = 'PENDING' AND (x.`StatusCode_enqry` = 'I' OR x.`StatusCode_enqry` = '' OR x.`StatusCode_enqry` IS NULL)";
    }

    $fetch_data = mysqli_query($con, $query);
    // Store the results in an array
    $all_data = [];
    while ($row = mysqli_fetch_object($fetch_data)) {
        $all_data[] = $row;
    } */

    //== Session Check Array
    $allowed_sessions = array('42', '520', '514', '1');

    //== For Total Count
    $tot_all = 0;
    $all_data = [];

    if (in_array($sessionid, $allowed_sessions)) {
        //$queryData = "SELECT x.id FROM `fin_beneficiary_bencode_details` x WHERE x.`enquiry_status` = 'PENDING' AND (x.`StatusCode_enqry` = 'I' OR x.`StatusCode_enqry` = '' OR x.`StatusCode_enqry` IS NULL)";
        $queryData = "SELECT x.id FROM `fin_beneficiary_bencode_details` x WHERE x.`enquiry_status` IN ('2','3') AND (x.`StatusCode_enqry` = 'I' OR x.`StatusCode_enqry` = '' OR x.`StatusCode_enqry` IS NULL)";
        $all = mysqli_query($con, $queryData);    
        if($all) {
            $tot_all = mysqli_num_rows($all);
        }

        //=== For select list dropdowns
        $query = "SELECT x.`demant_account`,x.`BatchId`,x.`BenCode`,x.`Bene_id`,x.`BenName`,x.`subtype_id`,x.`BenIFSC`,x.`BenAcctNo`,x.`BatchRefNo`,x.`StatusCode`,x.`StatusDesc` FROM `fin_beneficiary_bencode_details` x WHERE x.`enquiry_status` IN ('2','3') AND (x.`StatusCode_enqry` = 'I' OR x.`StatusCode_enqry` = '' OR x.`StatusCode_enqry` IS NULL)";
        $fetch_data = mysqli_query($con, $query);
        if($fetch_data) {
            while ($row = mysqli_fetch_object($fetch_data)) {
                $all_data[] = $row;
            }
        }
    }
?>

    <style type="text/css">
        .table-responsive {
            max-height: calc(100vh - 150px); 
            overflow-x: auto;
            overflow-y: auto;
            width: 100%;
            position: relative;
        }

        .table-responsive::-webkit-scrollbar {
            height: 8px;
            background: #f1f1f1; 
        }
        .table-responsive::-webkit-scrollbar-thumb {
            background: #888; 
            border-radius: 4px; 
        }
        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #555; 
        }
        .table-responsive::-webkit-scrollbar:vertical {
            width: 0;
        }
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
            /*white-space: nowrap;*/ 
        }

        @media (max-width: 768px) {
            #listing_tab {
                display: table;
            }
            #listing_tab th, #listing_tab td {
                display: table-cell; 
                /*white-space: nowrap; */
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
    </style>
    <div id="page-wrapper">
        <section class="top-sec" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                    <h4 class="alert-success my-1 p-1 text-center">Benecode Approval List Details</h4>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                                <ul class="nav nav-tabs" id="tab">
                                    <li class="<?=$acive_class ?>">
                                        <a href="cheq_bkentry_list.php" aria-expanded="true">All <span class="badge"><?php echo $tot_all; ?></span></a>
                                    </li>
                                </ul>
                                <input type="hidden" name="menuid" id="menuid" value="<?php //echo $menuid;?>"> <!--menu-->
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
                                <div class="list_icon text-right mr-1">
                                    <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a> -->
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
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
                                                        <div class="input-group date">
                                                            <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date" onblur="load_data('',0)">                    
                                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <div class="input-group date">
                                                            <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="orgId" id="orgId" required class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Organisation--</option>
                                                            <?php
                                                            $getOrg = mysqli_query($con,"SELECT o.`id`,o.`organisation` FROM `fin_beneficiary_bencode_details` x LEFT JOIN `prj_organisation` o ON x.`org_id`=o.`id`  GROUP BY o.`id` ORDER BY o.`organisation` ASC");
                                                            if($getOrg->num_rows > 0){
                                                                while ($ftch_Org = mysqli_fetch_object($getOrg)) {
                                                                    echo "<option value='" . $ftch_Org->id . "'>" . $ftch_Org->organisation . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="demat_acunt" id="demat_acunt" required class="form-control select2" onchange="load_data('',0);">
                                                            <?php
                                                            echo "<option value=''>--Demat Account No.--</option>";
                                                            $unique_dmt_acunt = [];
                                                            foreach ($all_data as $row_a) {
                                                                if ($row_a->demant_account != '' && !in_array($row_a->demant_account, $unique_dmt_acunt)) {
                                                                    $unique_dmt_acunt[] = $row_a->demant_account;
                                                                    echo '<option value="' . $row_a->demant_account . '">' . $row_a->demant_account . '</option>';
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="batchId" id="batchId" required class="form-control select2" onchange="load_data('',0);">
                                                            <?php
                                                            echo "<option value=''>--Batch Id--</option>";
                                                            $unique_batchId = [];
                                                            foreach ($all_data as $row_b) {
                                                                if ($row_b->BatchId != '' && !in_array($row_b->BatchId, $unique_batchId)) {
                                                                    $unique_batchId[] = $row_b->BatchId;
                                                                    echo '<option value="' . $row_b->BatchId . '">' . $row_b->BatchId . '</option>';
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="banecode" id="banecode" required class="form-control select2" onchange="load_data('',0);">
                                                            <?php
                                                            echo "<option value=''>--Bene Code--</option>";
                                                            $unique_BenCode = [];
                                                            foreach ($all_data as $row_c) {
                                                                if ($row_c->BenCode != '' && !in_array($row_c->BenCode, $unique_BenCode)) {
                                                                    $unique_BenCode[] = $row_c->BenCode;
                                                                    echo '<option value="' . $row_c->BenCode . '">' . $row_c->BenCode . '</option>';
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <!-- <select name="subtype_id" id="subtype_id" class="form-control select2" onchange="getBeneficiarydtls(); load_data('',0);"> -->
                                                        <select name="subtype_id" id="subtype_id" class="form-control select2" onchange="getBeneficiarydtls(); load_data('',0);">
                                                            <?php
                                                            $getsubtypqr = mysqli_query($con, "SELECT x.`subtype`,y.`id`,y.`subtypenm` FROM `fin_beneficiary_accuntdtls` x LEFT JOIN `fin_grouping_subtype` y ON x.`subtype`= y.`id` WHERE x.`apvl_status`='1' GROUP BY x.`subtype` ORDER BY y.subtypenm ASC");
                                                            echo "<option value=''>--Select SubType--</option>";
                                                            $selected = "selected";
                                                            if ($getsubtypqr->num_rows > 0) {
                                                                while ($fthsbtyp = $getsubtypqr->fetch_object()) {
                                                                echo "<option value='" . $fthsbtyp->id . "'>" . $fthsbtyp->subtypenm . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="Bene_id" id="Bene_id" class="form-control select2" onchange="load_data('',0);">
                                                            <option value="">Beneficiary Name</option>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="ben_acc_num" id="ben_acc_num" class="form-control select2" onchange="load_data('',0)">
                                                            <option value="">Beneficiary Account</option>
                                                            <?php
                                                            $unique_ben_acc = [];
                                                            foreach ($all_data as $row_d) {
                                                                if ($row_d->BenAcctNo != '' && !in_array($row_d->BenAcctNo, $unique_ben_acc)) {
                                                                    $unique_ben_acc[] = $row_d->BenAcctNo;
                                                                    echo '<option value="' . $row_d->BenAcctNo . '">' . $row_d->BenAcctNo . '</option>';
                                                                }
                                                            }
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="Ifsc_code" id="Ifsc_code" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--IFSC/SWIFT Code--</option>
                                                            <?php
                                                            $unique_ifscode = [];
                                                            foreach ($all_data as $row_f) {
                                                                if ($row_f->BenIFSC != '' && !in_array($row_f->BenIFSC, $unique_ifscode)) {
                                                                    $unique_ifscode[] = $row_f->BenIFSC;
                                                                    echo '<option value="' . $row_f->BenIFSC . '">' . $row_f->BenIFSC . '</option>';
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="batch_refNo" id="batch_refNo" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Batch Refence No.--</option>
                                                            <?php
                                                            $unique_batch_refNo = [];
                                                            foreach ($all_data as $row_g) {
                                                                if ($row_g->BatchRefNo != '' && !in_array($row_g->BatchRefNo, $unique_batch_refNo)) {
                                                                    $unique_batch_refNo[] = $row_g->BatchRefNo;
                                                                    echo '<option value="' . $row_g->BatchRefNo . '">' . $row_g->BatchRefNo . '</option>';
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="createdId" id="createdId" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Request By--</option>
                                                            <?php echo getallEmployeeselectOption($con); ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                                    <div class="input-group mb-1 custom-search-form">
                                                        <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary" type="button">
                                                                <i class="fa fa-search"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                    <div class="num_rows mb-1">
                                                        <select class="form-control select2" name="state" id="maxRows" onChange="load_data('',0);">
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                            <option value="200">200</option>
                                                            <option value="500">All (Max 500)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-0"></div>
                                                <div class="col-lg-2 col-0">
                                                    <div class="pull-right">
                                                        <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                        <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                        </span>
                                                        <div class="table_column_filter">
                                                            <div class="toggles">
                                                                <label>
                                                                <input type="checkbox" value="all" >
                                                                <span>All</span>
                                                                </label>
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
                                                            <th id="o.organisation" class="text-center sorting">Organisation</th>
                                                            <th id="demat_acn" class="text-center sorting">Demat Account No.</th>
                                                            <th id="x.id" class="text-center sorting">Batch Id</th>
                                                            <th id="x.id" class="text-center sorting">BeneCode</th>
                                                            <th id="subtypeDetls" class="text-center sorting">SubType</th>
                                                            <th id="ben_Name" class="text-center sorting">Beneficiary Name</th>
                                                            <th id="account_no" class="text-center sorting">Beneficiary Account No.</th>
                                                            <th id="benIfsc" class="text-center sorting">IFSC/SWIFT Code</th>
                                                            <th id="x.id" class="text-center sorting">Batch Refence No.</th>
                                                            <th id="x.StatusCode" class="text-center sorting">Status Code </th>
                                                            <th id="x.StatusDesc" class="text-center sorting">Status Desc</th>
                                                            <th id="requstBy" class="text-center sorting">Request BY</th>
                                                            <th id="created_date" class="text-center sorting">Request Date</th>
                                                            <th id="x.id" class="text-center sorting">Enquiry Code</th>
                                                            <th id="x.id" class="text-center sorting">Enquiry Desc</th>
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
        <!-- Start Modal -->
	    <!-- it is show when get any response  or error-->
		<div class="modal fade" id="resultAlertModal" tabindex="-1" data-backdrop="static" data-keyboard="false">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-body text-center" id="resultAlertMsg" style="padding:30px; font-size:15px;"></div>
					<div class="modal-footer justify-content-center">
						<button type="button" class="btn btn-primary" id="resultAlertOkBtn">OK</button>
					</div>
				</div>
			</div>
		</div>
        <!-- Remark Modal -->
        <div class="modal fade" id="remarkModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Raise Enquiry Remark</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="enquiryRemark">Enter Remark <span class="text-danger">*</span></label>
                            <textarea id="enquiryRemark" class="form-control" rows="3" placeholder="Type your remark here..."></textarea>
                            <small id="remarkError" class="text-danger" style="display:none;">Remark is required.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="btnSubmitEnquiry">Submit Enquiry</button>
                    </div>
                </div>
            </div>
        </div>
		<!-- End Modal -->
    </div>
    <!-- /#page-wrapper -->
    <?php 
    require_once('../../../new_footer.php'); 
    require_once('function_ajax.php'); 
    ?>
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
        $('.date').datetimepicker({
            allowInputToggle: true,
            showClose: true,
            showClear: true,
            showTodayButton: true,
            format:'DD/MM/YYYY',
            icons: {
                time:'fa-sharp fa-solid fa-alarm-clock',
                date:'fa-duotone fa-trash-can',
                up:'fa fa-chevron-up',
                down:'fa fa-chevron-down',
                previous:'fa fa-chevron-left',
                next:'fa fa-chevron-right',
                today:'fa fa-chevron-up',
                clear:'fa fa-trash',
                close:'fa fa-close'
            },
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
            var limit     = $('#maxRows').val();
            var orgId     = $('#orgId').val();
            var demat_acunt= $('#demat_acunt').val();
            var batchId   = $('#batchId').val();
            var banecode  = $('#banecode').val();
            var subtype_id = $('#subtype_id').val();
            var Bene_id    = $('#Bene_id').val();
            var ben_acc_num= $('#ben_acc_num').val(); 
            var Ifsc_code  = $('#Ifsc_code').val(); 
            var batch_refNo = $('#batch_refNo').val(); 
            var createdId = $('#createdId').val();
            //var sts       = $('#sts').val();
            var col       = $('#col').val();
            var ord       = $('#ord').val();
            var searchall =  $('#search_input_all').val();
            var tab_listdata= "<?php if(isset($_GET['tab_list'])){ echo $val_tab_list; }else{ echo '';}?>";
            //var menuid = $('#menuid').val();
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
                url: "benecode_apvl_list_ajax.php", 
                method: "POST",    
                data: {
                    action: "user_list_dtls",
                    page: current,
                    limit: limit,
                    start: start,
                    col: col,
                    ord: ord,
                    from_dt: from_dt,
                    to_dt:to_dt,
                    orgId:orgId,
                    demat_acunt:demat_acunt,
                    batchId:batchId,
                    banecode:banecode,
                    subtype_id:subtype_id,
                    Bene_id:Bene_id,
                    ben_acc_num:ben_acc_num,
                    Ifsc_code:Ifsc_code,
                    batch_refNo:batch_refNo,
                    createdId:createdId,
                    //sts:sts, 
                    searchall:searchall,
                    tab_listdata:tab_listdata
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
        //- get dynamic Bene name from sub type wise 
        /* function getSubProject() {
            var prjId = $("#prjId").val();
            $("#subPrjId").val('');
            $.ajax({
                url: "getSubproject_ajax.php", 
                method: "POST",
                data: { p_id:prjId},
                dataType: "html",
                success: function (data) {
                    $("#subPrjId").html(data);
                }
            });
        } */

        function getBeneficiarydtls() {
            var subtype_id = $('#subtype_id').val();
            //alert(sbtypid);
            if (subtype_id != '') {
                $.ajax({
                    url: 'get_beneficiarydtls.php',
                    data: {
                        action: "beneficiary_filter",
                        subtyp_id: subtype_id
                    },
                    type: 'POST',
                    success: function(response) {
                        var resp = $.trim(response);
                        $("#Bene_id").html(resp);
                    }
                });
            } else {
                $("#Bene_id").html("<option value=''>Select Beneficiary Name</option>");
            }
        }

    </script>  
    <script>
        //----PDF and excel-----
        function download_excelpdf(option) {
            var col        = $('#col').val();
            var ord        = $('#ord').val();
            var orgId      = $('#orgId').val();         
            var demat_acunt= $('#demat_acunt').val();
            var batchId    = $('#batchId').val();
            var banecode   = $('#banecode').val();
            var subtype_id = $('#subtype_id').val();
            var Bene_id    = $('#Bene_id').val();
            var ben_acc_num= $('#ben_acc_num').val(); 
            var Ifsc_code  = $('#Ifsc_code').val(); 
            var batch_refNo= $('#batch_refNo').val(); 
            var createdId  = $('#createdId').val();
            var searchall  = $('#search_input_all').val();
            var tab_listdata= "<?php if(isset($_GET['tab_list'])){ echo $val_tab_list; }else{ echo '';}?>";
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
                alert(option);
                allActivity('Excel Data');
                $.ajax({
                    url: "benecode_apvl_list_excel.php",
                    method: "POST",
                    data: {
                        action: "list_dtls",
                        from_dt: from_dt,
                        to_dt:to_dt,
                        orgId:orgId,
                        demat_acunt:demat_acunt,
                        batchId:batchId,
                        banecode:banecode,
                        subtype_id:subtype_id,
                        Bene_id:Bene_id,
                        ben_acc_num:ben_acc_num,
                        Ifsc_code:Ifsc_code,
                        batch_refNo:batch_refNo,
                        createdId:createdId,
                        searchall:searchall,
                        tab_listdata:tab_listdata
                    },
                    success: function(data) {
                        var blob = new Blob([data], {
                            type: 'text/csv'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'Benecode_Enquiry_List.csv';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    }
                })
            }
            if(option == 1){
                allActivity('PDF Data');
                window.location.replace("benecode_apvl_list_pdf.php?action=" + list_dtls +"&orgId=" + encodeURIComponent(orgId) + "&demat_acunt=" + encodeURIComponent(demat_acunt) + "&batchId=" + encodeURIComponent(batchId) + "&banecode=" + encodeURIComponent(banecode) + "&subtype_id=" + encodeURIComponent(subtype_id) + "&Bene_id=" + encodeURIComponent(Bene_id) + "&ben_acc_num=" + encodeURIComponent(ben_acc_num) + "&createdId=" + encodeURIComponent(createdId) + "&Ifsc_code=" + encodeURIComponent(Ifsc_code) + "&searchall=" + encodeURIComponent(searchall) + "&tab_listdata=" + encodeURIComponent(tab_listdata) + "&batch_refNo=" + encodeURIComponent(batch_refNo) + "&from_dt=" + encodeURIComponent(from_dt) + "&to_dt=" + encodeURIComponent(to_dt));

            }
        }
    </script>
    <script>
        var module = "Master Data";
        var sub_module = "Finance";
        var sub_sub_module = "Benecode Approval";
        var sts_dtls = "Download Excel/PDF";
        var module_dtls = "master_fin/beneficiary/mng_benecode/benecode_apvl_list.php";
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
    
    
   
   






