<?php
	require_once('../../../auth.php');
	require_once('../../../config.php');
	//include_once('../../../approvalmatrixfunction.php');
	require_once('../../../new_header.php');
	include('function.php');
	require_once('../payfunction.php');

	//FOR COUNTING.....
	$sessionid = $_SESSION['ERP_SESS_ID'];
	$lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all';
	$all_menu      = ['all', 'all_approve', 'all_pending', 'all_recheck', 'all_hold', 'all_reject','all_edit'];

	if (in_array($lo_type, $all_menu)) {
		$all = mysqli_query($con, "SELECT x.id FROM `hr_fnf_settlements` x WHERE x.`settlement_app_status`='1' AND x.`payment_status` = '0' AND x.`banking_status` = '0' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` f WHERE f.`preqnum` = x.`settlement_unique_id`) ORDER BY `id` DESC");
		$all_total = mysqli_num_rows($all);
	}

	$tabs = [
		'all' => [
			'label' => 'ALL',
			'badge_count' => $all_total,
			'header' => '<b>All FNF Payment Process List</b>',
			'condition' => in_array($lo_type, $all_menu),
			'view_type' => 'show',
			'query_cond' => "",
			'query_fetch' => "",
			'query_append' => "",
		],
	];
	// Get the current tab from the URL
	$current_tab = isset($_GET['lo_type']) ? $_GET['lo_type'] : '';

	//=== For select list dropdowns
	$getall_data = [];
	$qry_data = "SELECT x.`id`,x.`settlement_unique_id`,x.`final_amount` FROM `hr_fnf_settlements` x WHERE x.`settlement_app_status`='1' AND x.`payment_status` = '0' AND x.`banking_status` = '0' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` f WHERE f.`preqnum` = x.`settlement_unique_id`)";
	$fetch_data = mysqli_query($con, $qry_data);
	if($fetch_data) {
		while ($ftch_row = mysqli_fetch_object($fetch_data)) {
			$getall_data[] = $ftch_row;
		}
	}
?>

<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
    <title><?php echo strip_tags($tabs[$current_tab]['header']) ?></title>
<?php endif; ?>
<link rel="stylesheet" type="text/css" href="list.css">
<div id="page-wrapper">
	<section class="top-sec" id="pageContent">
		<div class="row">
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
				<?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
				<h4 class="alert-success my-1 p-1 text-center"><?php echo $tabs[$current_tab]['header']; ?></h4>
				<?php endif; ?>
			</div>
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<div class="panel tabbed-panel panel-info">
					<div class="panel-heading clearfix p-0">
						<?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
						<!-- <h4 class="my-1 p-1 text-center"><?php echo $tabs[$current_tab]['header']; ?></h4> -->
						<?php endif; ?>
						<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
							<ul class="nav nav-tabs" id="tab">
								<?php foreach ($tabs as $key => $tab): ?>
								<?php if ($tab['condition']): ?>
									<li class="<?php echo ($current_tab === $key) ? 'active' : ''; ?>">
									<?php $view_param = (isset($_GET['view']) && $_GET['view'] === 'report') ? '&view=report' : ''; ?>
									<a href="all_fnf_payment_list.php?lo_type=<?php echo $key . $view_param; ?>" aria-expanded="true">
										<?php echo $tab['label']; ?>
										<span class="badge"><?php echo $tab['badge_count']; ?></span>
									</a>
									</li>
								<?php endif; ?>
								<?php endforeach; ?>
							</ul>
						</div>
						<div class=" col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
							<div class="list_icon text-right mr-1">
								<input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type'] ?>">
								<a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"
								onclick="downloadFile('fnfpay_pdf.php', 'FNF_Payment_pdf.pdf', {}, 'Download PDF');"><i
									class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
								<a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"
								onclick="downloadFile('fnfpay_excel.php', 'FNF_Payment_Excel.csv', {}, 'Download Excel');"><i
									class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
								<a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
								title="Download Excel with all field"
								onclick="downloadFile('fnfpay_allexcel.php', 'FNF_Payment_all_Excel.csv', {}, 'Download All Excel');"><i
									class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
							</div>
						</div>
					</div>
					<!--...... table.... -->
					<div class="panel-body p-0">
						<div class="tab-content">
							<div class="panel-heading">
								<div class="row">
									<form class="" name="search" method="get" action="">
										<div class="form-row">
											<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
												<div class="form-group mb-1">
												    <input type="date" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date" onchange="load_data('',0)">
												</div>
											</div>
											<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
												<div class="form-group mb-1">
												    <input type="date" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onchange="load_data('',0)">
												</div>
											</div>

											<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
												<div class="form-group mb-1">
													<select name="org" id="orgn" class="form-control select2" onchange="load_data('',0)">
														<option value="">--ORGANIZATION--</option>
														<?php
														$result = mysqli_query($con, "SELECT `organisation`,`id` FROM `prj_organisation` WHERE `status`='1' ORDER BY `organisation` ASC");
														while ($fetch = mysqli_fetch_object($result)) {
														    echo '<option value="' . $fetch->id . '">' . $fetch->organisation . '</option>';
														}
														?>
													</select>
												</div>
											</div>
											<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
												<div class="form-group mb-1">
													<select name="request_no" id="request_no" class="form-control select2" onchange="load_data('',0)">
														<option value="">--Request No--</option>
														<?php
														$unique_reqNo = [];
														foreach ($getall_data as $row_a) {
															if ($row_a->settlement_unique_id != '' && !in_array($row_a->settlement_unique_id, $unique_reqNo)) {
																$unique_reqNo[] = $row_a->settlement_unique_id;
																echo '<option value="' . $row_a->settlement_unique_id . '">' . $row_a->settlement_unique_id . '</option>';
															}
														}
														?>
													</select>
												</div>
											</div>

											<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
												<div class="form-group mb-1">
												<select name="req_by" class="form-control select2" id="req_by" onchange="load_data('',0)">
													<option value="">--Request By--</option>
													<?php echo getallEmployeeselectOption($con); ?>
												</select>
												</div>
											</div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
												<div class="form-group mb-1">
													<select name="req_to" class="form-control select2" id="req_to" onchange="load_data('',0)">
														<option value="">--Request TO--</option>
														<?php echo getallEmployeeselectOption($con); ?>
													</select>
												</div>
											</div>
											<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
												<div class="form-group mb-1">
													<select name="project" id="project" class="form-control select2" onchange="load_data('',0)">
														<option value="">--PROJECT--</option>
														<?php
														$result = mysqli_query($con, "SELECT `id`,`pname` FROM `prj_project` WHERE `status`='1' ORDER BY pname ASC");
														while ($fetch = mysqli_fetch_object($result)) {
														    echo '<option value="' . $fetch->id . '">' . $fetch->pname . '</option>';
														}
														?>
													</select>
												</div>
											</div>
											<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
												<div class="form-group mb-1">
													<select name="request_amnt" id="request_amnt" class="form-control select2" onchange="load_data('',0)">
														<option value="">--Request Amount--</option>
														<?php
														$unique_reqAmnt = [];
														foreach ($getall_data as $row_b) {
															if ($row_b->final_amount != '' && !in_array($row_b->final_amount, $unique_reqAmnt)) {
																$unique_reqAmnt[] = $row_b->final_amount;
																echo '<option value="' . $row_b->final_amount . '">' . $row_b->final_amount . '</option>';
															}
														}
														?>
													</select>
												</div>
											</div>																											
											<div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
												<div class="input-group mb-1 custom-search-form">
												    <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
													<span class="input-group-btn"> 
														<button class="btn btn-primary" type="button"><i class="fa fa-search"></i> </button>
													</span>
												</div>
											</div>
											<div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
												<div class="num_rows mb-1">
													<!--Show Numbers Of Rows -->
													<select class="form-control select2" name="state" id="maxRows" onChange="load_data()">
														<option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?> >10</option>
														<option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?> >25</option>
														<option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?> >50</option>
														<option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?> >100</option>
														<option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?> >200</option>
														<option value="5000" <?php if($_SESSION['maxRow']=='5000'){echo "selected";}?> >Show ALL Rows</option>
													</select>
												</div>
											</div>
											<div class="col-lg-2 col-0"></div>
											<div class="col-lg-2 col-0">
												<div class="pull-right">
												    <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
													<span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
														<i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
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
									</form>
								</div>
							</div>
							<div class="panel-body p-0" id="resultDetails">
								<div class="tab-content">
									<div class="tab-pane fade active in" id="tab-info-1">
										<div class="table-responsive">
											<table class="table table-bordered w-100" id="listing_tab">
												<thead class="bg-dark">
												<tr>
													<th id="id" class="text-center sorting">SL.NO</th>
													<th id="org" class="text-center sorting">Organisation Name</th>
													<th id="req_no" class="text-center sorting">Request No</th>
													<th id="reqby" class="text-center sorting">Request By</th>  
													<th id="reqdate" class="text-center sorting">Request Date</th>  
													<th id="remark" class="text-center sorting">Purpose</th>                          
													<th id="reqto" class="text-center sorting">Request To</th>
													<th id="pro" class="text-center sorting">Project Name</th> 
													<th id="totalamt" class="text-center sorting">Total Amount</th>
													<th id="benacc" class="text-center sorting">Beneficiary Account</th>
													<th id="bennm" class="text-center sorting">Beneficiary Name</th>
													<th id="benbank" class="text-center sorting">Beneficiary Bank</th>
													<th id="benbrc" class="text-center sorting">Bank Branch</th>                  
													<th id="ifsc" class="text-center sorting">IFSC Code</th>
													<th id="bensub" class="text-center sorting">Beneficiary Sub Type</th>                        
													<th id="act" class="text-center sorting">Operations</th>                          
												</tr>
												</thead>
												<tbody id="all_data">
												<?php
												if (isset($tabs[$current_tab]) && !empty($tabs[$current_tab]['condition'])){
													/* $allquery = [$current_tab => "SELECT x.*,x.id as setid,bn.beneficiary_nm,bn.account_no,bn.banknm,bn.branchnam,bn.domtic_ifsc,bn.benecode, o.organisation, p.pname, sp.spname, emp.fullname AS createdby_name,n.fullname AS empname FROM hr_fnf_settlements x LEFT JOIN prj_organisation o ON x.organization_id = o.id LEFT JOIN prj_project p ON x.project_id = p.id LEFT JOIN prj_subproject sp ON x.subproject_id = sp.id  LEFT JOIN mstr_emp emp ON emp.id = x.created_by LEFT JOIN mstr_emp n ON n.id = x.emp_id LEFT JOIN fin_beneficiary_accuntdtls bn ON bn.beneficiary_nm = x.emp_id AND bn.subtype ='78' WHERE x.settlement_app_status='1' AND x.payment_status = '0' AND x.banking_status = '0' AND bn.primry_ac_stus = '1' AND bn.apvl_status = '1' {$tabs[$current_tab]['query_cond']}"]; */
												    
													$allquery = [$current_tab => "SELECT x.`id` AS setid, x.`settlement_unique_id`, x.`settlement_remark`, x.`emp_id`, x.`final_amount`, x.`created_on`, x.`created_by`, x.`organization_id`, x.`project_id`, x.`subproject_id`, x.`payment_status`, x.`banking_status`, o.`organisation`, p.`pname`, sp.`spname`, emp.`fullname` AS createdby_name,n.`fullname` AS reqsted_to FROM `hr_fnf_settlements` x LEFT JOIN `prj_organisation` o ON x.`organization_id` = o.`id` LEFT JOIN `prj_project` p ON x.`project_id` = p.`id` LEFT JOIN `prj_subproject` sp ON x.`subproject_id` = sp.`id` LEFT JOIN `mstr_emp` emp ON emp.`id` = x.`created_by` LEFT JOIN `mstr_emp` n ON n.`id` = x.`emp_id` WHERE x.`settlement_app_status`='1' AND x.`payment_status` = '0' AND x.`banking_status` = '0' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` f WHERE f.`preqnum` = x.`settlement_unique_id`) {$tabs[$current_tab]['query_cond']}"];
												}
												$lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : '';
												$res = isset($allquery[$lo_type]) ? $allquery[$lo_type] : $allquery['my_tab'];

												?>
												</tbody>                        
											</table>
										</div>
										<!-------------------------paymentModal paymentDetailsBody------------------>
										<div class="modal fade" id="payment_request_details">
											<div class="modal-dialog modal-lg">
												<div class="modal-content">
													<div class="modal-header bg-success">
														<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
														<h4 class="modal-title  w-100 text-center">FNF Payment Details</h4>
													</div>
													<div class="modal-body payment_details_body" style="margin-top: -35px;">
														Loading...
													</div>
												</div>
											</div>
										</div>                   
										<!---------------------------------------------->
										<div class="modal fade" id="paymentopenmodal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog">
											<div class="modal-dialog">
												<div class="modal-content">
													<div class="modal-header  bg-success">
														<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
														<h4 class="modal-title  w-100 text-center">FNF Payment Details</h4>
													</div>
													<div class="modal-body paymentmodal-body">
														<div class="loader">
															Your request is processing.....please wait
														</div>
													</div>
												    <div class="modal-footer"></div>
												</div>
											</div>
										    <!-- /.modal-dialog -->
										</div>
										<!----------------------------------------->
										<div class="modal fade" id="paymentalertmodal" tabindex="-1" role="dialog">
											<div class="modal-dialog">
												<div class="modal-content">
													<div class="bg-info modal-header">
														<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
														<h4 class="modal-title  text-center">Payment Alert</h4>
													</div>
													<div class="modal-body">
														<p class="fw-bolder"> Please add Beneficiary details.</p>
													</div>
												    <div class="modal-footer"></div>
												</div>
											</div>
										</div>

										<!----------------------------------------->
										<!-- confirmation modal -->
										<div class="modal fade" id="confirmationModal" data-backdrop="static" data-keyboard="false" role="dialog">
											<div class="modal-dialog">
												<div class="modal-content">
													<div class="bg-info modal-header">
														<button type="button" class="close" id="confirmCloseBtn">&times;</button>
														<h4 class="modal-title text-center">confirmation</h4>
													</div>
													<div class="modal-body confirmationModal-body">
														<div class="loader">
															Your request is processing.....please wait
														</div>
													</div>
												</div>
											</div>
										</div>
										<!-- confirmation modal end -->
										<!----------------------------------------->
										
										<!-- Reject modal end -->
										<div class="modal fade" id="rejectModal" tabindex="-1">
											<div class="modal-dialog">
												<div class="modal-content">        
													<div class="modal-header">
														<h5 class="modal-title">Reject Request</h5>
														<button type="button" class="close" data-dismiss="modal">&times;</button>
													</div>
													<div class="modal-body" id="rejct_modlBody">
														
													</div>
													<div class="modal-footer">
														<button class="btn btn-secondary" data-dismiss="modal">Close</button>
													</div>
												</div>
											</div>
										</div>
										<!-- Reject modal end -->
										<!----------------------------------------->
										<div id="rows_count"></div>
										<div id="modal"></div>
										<div id="dynamicModalContainer"></div>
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
<?php require_once('../../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

<script>
	$(function () {
		$('#from_date').on('change', function () {
			var from = $(this).val();
			$('#to_date').attr('min', from);
		});

		$('#to_date').on('change', function () {
			var to = $(this).val();
			$('#from_date').attr('max', to);
		});
	});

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
			return `<label><input type="checkbox" value="${ele}"><span>${ele}</span></label>`;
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
				if (status) {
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
		var tab = '<?= ($lo_type == '') ? 'my' : $lo_type; ?>';
		var page_current = 'all_gst_inout_list_' + tab;
		var currentPage = sessionStorage.getItem(page_current) || 0;
		load_data(currentPage, 0);
	});

	$(".table_filtericon").click("on", function () {
		$(".table_column_filter").toggleClass("open");
	});
	$(document).on('click', function (e) {
		// $(".table_column_filter").removeClass("open");
	});     
</script>
<script>
    var global = "";
	function load_data(current, start) {
		localStorage.setItem("current", current);
		localStorage.setItem("start", start);

		//alert('fghj');
		$('#listing_tab td, #listing_tab th').show();
		$('.table_column_filter .toggles :checkbox').prop('checked', true);

		var tab = "<?= $lo_type; ?>";
		var page_current = 'all_gst_inout_list_' + tab;
		sessionStorage.setItem(page_current, current);

		var query             = "<?php echo $res; ?>";
		var pg_type           = $('#lo_type').val();
		var fromDate          = $("#from_date").val() || '';
		var toDate            = $("#to_date").val() || '';  
		var orgn              = $('#orgn').val();
		var project           = $('#project').val();
		var req_by            = $('#req_by').val();
		var req_to            = $('#req_to').val();
		var request_amnt      = $('#request_amnt').val();
		var status            = $('#status').val();
		var request_no        = $('#request_no').val();
		var search_input_all  = $('#search_input_all').val().trim();
		//alert("Selected payee_id: " + payee_id);                  
		// ---------------- Filters ----------------		
		if (fromDate != '' && toDate != '') query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
		if (orgn != '') query += " AND x.organization_id = '" + orgn + "' ";
		if (request_no != '') query += " AND x.settlement_unique_id = '" + request_no + "' ";    
		if (req_by != '') query += " AND x.created_by  = '" + req_by + "' ";
		if (req_to != '') query += " AND x.emp_id  = '" + req_by + "' ";
		if (project != '') query += " AND x.project_id  = '" + project + "' ";
		if (request_amnt != '') query += " AND x.final_amount  = '" + request_amnt + "' ";
		//alert("Final Query: " + query);
		
		// ---------------- Master Search ----------------
		if (search_input_all !== '') {
			var possible_formats = [
				'DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD',
				'DD/MM/YYYY HH:mm:ss', 'DD-MM-YYYY HH:mm:ss',
				'YYYY/MM/DD HH:mm:ss', 'YYYY-MM-DD HH:mm:ss'
			];
			var is_date = false;
			for (var i = 0; i < possible_formats.length; i++) {
				var format = possible_formats[i];
				var date = moment(search_input_all, format, true);

				if (date.isValid()) {
					var search_input_all1 = format.includes('HH') ? date.format('YYYY-MM-DD HH:mm:ss') : date.format('YYYY-MM-DD');
					query += " AND " + (
						format.includes('HH')
						? "(x.created_on = '" + search_input_all1 + "')"
						: "(DATE(x.created_on) = '" + search_input_all1 + "')"
					);
					is_date = true;
					break;
				}
			}

			if (!is_date) {
				query += " AND (" +
				"LOWER(o.organisation) LIKE LOWER('%" + search_input_all + "%') " +
				"OR LOWER(p.pname) LIKE LOWER('%" + search_input_all + "%') " +
				"OR LOWER(x.settlement_unique_id) LIKE LOWER('%" + search_input_all + "%') " + 
				"OR LOWER(x.settlement_remark) LIKE LOWER('%" + search_input_all + "%') " +         
				"OR LOWER(emp.fullname) LIKE LOWER('%" + search_input_all + "%') " + 
				"OR LOWER(n.fullname) LIKE LOWER('%" + search_input_all + "%') " + 
				"OR LOWER(x.final_amount) LIKE LOWER('%" + search_input_all + "%') " +
				")";
			}
		}
		//console.log("Final Query: " + query);		
		query += "";
		// query += " GROUP BY x.emp";
		var limit = $('#maxRows').val();
		var pgNo = current;
		var tab_ID = $("#lo_type").val();

		var ascsortfield, descsortfield, sortby, field = '';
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
		if (field === 'org') {
		    query += " ORDER BY o.organisation";
		}
		if (field === 'req_no') {
		    query += " ORDER BY x.settlement_unique_id";
		}
		if (field === 'reqdate') {
		    query += " ORDER BY x.created_on";
		}
		if (field === 'remark') {
		    query += " ORDER BY x.settlement_remark";
		}
		if (field === 'reqto') {
		    query += " ORDER BY n.fullname";
		}
		if (field === 'bennm') {
		    query += " ORDER BY x.id";
		}
		if (field === 'pro') {
		    query += " ORDER BY p.pname";
		}
		if (field === 'totalamt') {
		    query += " ORDER BY x.final_amount";
		}
		if (field === 'benacc') {
		    query += " ORDER BY x.id";
		}
		if (field === 'benbank') {
		    query += " ORDER BY x.id";
		}
		if (field === 'benbrc') {
		    query += " ORDER BY x.id";
		}
		if (field === 'ifsc') {
		    query += " ORDER BY x.id";
		}
		if (field === 'ben_code') {
		    query += " ORDER BY x.id";
		}
		if (field === 'reqby') {
		    query += " ORDER BY emp.fullname";
		}
		if (field == 'id' || field == 'bensub') {
		    query += " ORDER BY x.`id`";
		}
		var url = (pg_type == 'pending' || pg_type == 'recheck' || pg_type == 'hold') ? "pending_pagination.php": "all_pagination.php";    
		query += sortby;
		global = query;

		// console.log(query);
		// return false;
		let reloadCount = localStorage.getItem("reloadCount") || 0;
		$.ajax({ 
		url: url,
		method: "POST",
		data: { query: query, page: pgNo, limit: limit, pageName: 'all_bank', tab_ID: tab_ID, start: start, pg_type: pg_type, view: 'report' },
		beforeSend: function () {
			$('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
		},
		success: function (data) {
			//console.log(data);
			//alert(data);
			var obj = jQuery.parseJSON(data);
			$('#all_data').html(obj['tbl']);
			$('#modal').html(obj['tbl1']);
			$('#rows_count').html(obj['pgHtml']);
			
			// Convert count to number
			reloadCount = parseInt(reloadCount);

			//  Reload only once
			if (reloadCount < 1) {
				$('tbody').html(`
					<div id="preloader-background">
						<div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
						<svg id="centre-logo" width="0.833in" height="0.931in">
							<image x="0px" y="0px" width="70px" height="70px"
								xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
						</svg>
					</div>
				`);
				localStorage.setItem("reloadCount", reloadCount + 1);
				setTimeout(() => {
					let st = localStorage.getItem("start");
					let cr = localStorage.getItem("current");
					load_data(cr, st);
					// Remove AFTER using
					localStorage.removeItem("start");
					localStorage.removeItem("current");
				}, 1000);
				//alert("Hi");
			} else {
				// Reset the count so next time it can reload again
				localStorage.removeItem("reloadCount");
				localStorage.removeItem("start");
				localStorage.removeItem("current");
			}
		}
		})
	}

	function navPage(current) {
		$('li.page-item').removeClass('active');
		$("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
		load_data(current);
	}
	$(document).ready(function () {
		$('#listing_tab th').addClass('sorting');
	});
	$('#listing_tab th').on("click", function () {
		if ($(this).hasClass("desc")) {
			$('#listing_tab th').removeClass('desc');
			$('#listing_tab th').removeClass('asc');
		    $(this).addClass('asc');
		} else {
			$('#listing_tab th').removeClass('desc');
			$('#listing_tab th').removeClass('asc');
			$(this).addClass('desc');
		}
		load_data();
	});     
</script>
<script type="text/javascript">

	var module_dtls = '';
	var lo_type = "<?php echo isset($_GET['lo_type']) ? $_GET['lo_type'] : 'my_all'; ?>";

	// Optionally, map lo_type to a tab or endpoint if needed
	var fnf_tab = (lo_type === 'all') ? 'all' :
		(lo_type === '') ? 'all' :
		'other';

	// Set module_dtls based on the tab
	if (fnf_tab == 'all') {
		module_dtls = "finance/gst_input/all_gst_inout_list.php?lo_type=my";
	} 

	var module          = "Finance";
	var sub_module      = "Bank Payment";
	var sub_sub_module  = "Online Payment";
	var sub_sub_module2 = "FNF Payment Process";
	var sessionid       = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
	var ip_address      = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";


	function downloadFile(endpoint, filename, filters = {}, actionLabel = "") {
		var lo_type = $('#lo_type').val();
		var query = global;
		// alert(query);return false;

		const formData = new FormData();
		formData.append('pg_type', lo_type);
		formData.append('query', query);

		for (const key in filters) {
		    formData.append(key, filters[key]);
		}
		var xhr = new XMLHttpRequest();
		xhr.open('POST', "<?php echo SITE_URL; ?>/basic/finance/bank_payment/fnf_payprocess/" + endpoint, true);

		xhr.responseType = 'blob';

		xhr.onload = function () {
			if (xhr.status === 200) {
				var blob = xhr.response;
				var link = document.createElement('a');
				link.href = window.URL.createObjectURL(blob);
				link.download = filename;
				link.click();
				allActivity(actionLabel || "Download File");
			} else {
				alert('Failed to download file. Please try again.');
			}
		};

		xhr.send(formData);
	}

	function allActivity(action) {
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


