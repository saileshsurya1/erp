<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../../approvalmatrixfunction.php');?>

<!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Finance Pending Payment Request : Suryam Group</title>
    <!-- Bootstrap Core CSS -->
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../../css/timeline.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="../../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../../images/favicon.png" />
  
    <!-- Data tables-->
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

 
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href=
    "https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function(){
        startclock ();
      })
    </script>
    <script>
		$(document).ready(function() {
	    $('#suplpeyreqtbl').DataTable({
					dom: 'lBfrtip',
	        "bPaginate": true,
	        "bFilter": false,
	        "bInfo": false,
					scrollY: 400,
					"scrollXInner": true
	    });
		});
	</script>

	<!-- <script>
			$(document).ready(function() {
				$('#suplpeyreqtbl').DataTable( {
					dom: 'lBfrtip',
					scrollY: 400,
					scrollX: true,
        	bFilter: false
				} );
			} );
    </script> -->
    <script>
      $(function(){
        $('#datepicker1, #datepicker2').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });
    </script>
    <style>
     .dataTables_scrollBody thead tr {
         visibility: collapse;
     }

     .dataTables_scrollBody {
         margin-top: -5px;
      }
</style>

  </head>
    <body>
      <div id="wrapper">
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
        <?php require_once('../../header.php'); // include Header Portion ?>
        <?php require_once('../../menu.php'); // include Menu Portion ?>
        </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header">Pending Payment Requests</h4>
            </div>
          <!-- /.col-lg-12 -->
          </div>
          <div class="row">
			    <span style="float:right;">
			      <?php if(isset($msg)) { ?>
			        <a onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
			      <?php }else { ?>
			       <a onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
			     <?php } ?>
			   </span>
			 </div>
          <div class ="row">
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-body">
                  <div class="panel tabbed-panel panel-primary">
                    <div class="panel-heading clearfix">
                      <div style="margin-left:20px;">
                        <ul class="nav nav-tabs" style="font-weight: bold">
							<li class="active"><a href="#Supplier" data-toggle="tab">
							<?php 
								$whrcon=""; 
	                          if ($_GET['req_number']) {
	                            $req_number = $_GET['req_number'];
	                            $whrcon .=" AND x.pr_num LIKE '%".$req_number."%' ";
	                          }
	                          if ($_GET['party_name']) {
	                            $party_name = $_GET['party_name'];
	                            $whrcon .=" AND x.party_name='".$party_name."' ";
	                          }
	                          if ($_GET['prjctnm']) {
	                            $prjctnm = $_GET['prjctnm'];
	                            $whrcon .=" AND x.sub_prj='".$prjctnm."' ";
	                          }
	                          if ($_GET['from_date'] && $_GET['to_date']) {
	                            $date1 = date("Y-m-d", strtotime($_GET['from_date']));
	                            $date2 = date("Y-m-d", strtotime($_GET['to_date']));
	                            $whrcon .="  AND DATE(x.`payreq_dt`) BETWEEN '$date1' AND '$date2' ";
	                          }
	                          if ($_GET['hiddt']) {
	                            $hiddt = $_GET['hiddt'];
	                          }else{
	                            $hiddt = " ";
	                          }

				                    $paystat = "(x.`payreq_status`='0' OR x.`payreq_status`='2')";
				                    $url = 'finance/payapproval_supplier.php';
				                    $menuid = getMenuById($con,$url);
				                    $sql = "select s.`id` as mainparentid,s.`menu_id` as menuid,m.`id` as detailstableid,m.stage_no as stage_no,d.`id` as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '43'";
					                    $res = mysqli_query($con, $sql);
					                    $stage_details = mysqli_fetch_object($res);
					                    $stage_no = $stage_details->stage_no;
					                    if($stage_no != 0){
					                      $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE $paystat AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` Desc";
					                    }else{
					                    	if($_GET['hiddt']!=''){
					                      	$sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE $paystat AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ".$whrcon." ORDER BY x.`id` Desc";
				                      	}else{
				                      		$sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE $paystat AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` Desc";
				                      	}
					                    }
														/*$url = 'finance/payapproval_supplier.php';
													      $getmenuid = mysqli_query($con, "SELECT * FROM `master_menu` WHERE menu_link LIKE '".$url."'");
													      $getmenid = mysqli_fetch_object($getmenuid);
													      $menuid = $getmenid->id;
													      $sql = "select s.`id` as mainparentid,s.`menu_id` as menuid,m.`id` as detailstableid,m.stage_no as stage_no,d.`id` as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '43'";
													      $res = mysqli_query($con, $sql);
													      $stage_details = mysqli_fetch_object($res);
													      $stage_no = $stage_details->stage_no;
													      if($stage_no != 0){
													        $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE (x.`payreq_status`='0' OR x.`payreq_status`='2') AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` Desc";
													      }else{
													        $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE (x.`payreq_status`='0' OR x.`payreq_status`='2') AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` Desc";
													      }*/
													      $res2 = mysqli_query($con, $sql2);
													      $sup_total_amount = 0;
											        if (mysqli_num_rows($res2) > 0) {
													      while ($row = mysqli_fetch_object($res2)) {
													      	$sup_total_amount += $row->payreq_amt;
													      }
													    }else{
													    	$sup_total_amount = 0.00;
													    }
													     $splrpayreqs = mysqli_num_rows($res2);
														?>
													Supplier <span class="badge"><?php echo $splrpayreqs; ?></span></a>
													</li>
													<li>
													<?php 
														$url = 'finance/payapproval_vendor.php';
											      $getmenuid = mysqli_query($con, "SELECT * FROM `master_menu` WHERE menu_link LIKE '".$url."'");
											      $getmenid = mysqli_fetch_object($getmenuid);
											      $menuid = $getmenid->id;
											      $sql = "select s.`id` as mainparentid,s.`menu_id` as menuid,m.`id` as detailstableid,m.stage_no as stage_no,d.`id` as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '".$sessionid."'";
											      $res3 = mysqli_query($con, $sql);
											      $count = mysqli_num_rows($res3);
											      
											        $res = mysqli_query($con, $sql);
											        $stage_details = mysqli_fetch_object($res);
											        $stage_no = $stage_details->stage_no;
											        if($stage_no != 0){
											          $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE (x.`payreq_status`='0' OR x.`payreq_status`='2') AND x.`request_for`='Vendor'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` Desc";
											        }else{
											          $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE (x.`payreq_status`='0' OR x.`payreq_status`='2') AND x.`request_for`='Vendor'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` Desc";
											        }
											        $res2 = mysqli_query($con, $sql2);
											        $ven_total_amount = 0;
											        if (mysqli_num_rows($res2) > 0) {
													      while ($row = mysqli_fetch_object($res2)) {
													      	$ven_total_amount += $row->payreq_amt;
													      } 
													    }else{
													    	$ven_total_amount = 0.00;
													    }
											       $vndrpayreqs = mysqli_num_rows($res2)
														?>
													<a href="#Vendor" data-toggle="tab" onclick="PaymentRequest('Vendor');">
													Vendor <span class="badge"><?php echo $vndrpayreqs; ?></span></a>
													</li> 
													<li>
														<?php 
														$transsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_transporter` y WHERE x.`request_for`='Transporter' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6' AND y.`empnm`='43'");
														$res = mysqli_query($con, $transsql);
															if (mysqli_num_rows($res) > 0) {
											        $transp_total_amount = 0;
																while ($row = mysqli_fetch_object($res)) {
																	$transp_total_amount += $row->payreq_amt;
																}
															}else{
													    	$transp_total_amount = 0.00;
													    }
													    $transpayreqs = mysqli_num_rows($transsql);
														?>
													<a href="#Transporter" data-toggle="tab" onclick="PaymentRequest('Transporter');">
													Transporter <span class="badge"><?php echo $transpayreqs; ?></span> </a>
													</li>
													<li>
														<?php
															$gstsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_gst` y WHERE x.`request_for`='GST' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND x.`payreq_status`!='6' AND y.`empnm`='43'");

															$res = mysqli_query($con, $gstsql);
															if (mysqli_num_rows($res) > 0) {
											        $gst_total_amount = 0;
																while ($row = mysqli_fetch_object($res)) {
																	$gst_total_amount += $row->payreq_amt;
																}
															}else{
													    	$gst_total_amount = 0.00;
													    }
		    											$gstpayreqs = mysqli_num_rows($gstsql);
														?>
													<a href="#GST" data-toggle="tab" onclick="PaymentRequest('GST');">
													GST <span class="badge"><?php echo $gstpayreqs; ?></span> </a>
													</li>
													<li>
														<?php 
															$wdsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_withdraw` y WHERE x.`request_for`='Withdraw' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND x.`payreq_status`!='6' AND y.`empnm`='43'");
															$res = mysqli_query($con, $wdsql);
															if (mysqli_num_rows($res) > 0) {
											        $cash_total_amount = 0;
																while ($row = mysqli_fetch_object($res)) {
																	$cash_total_amount += $row->payreq_amt;
																}
															}else{
													    	$cash_total_amount = 0.00;
													    }
		    											$wdpayreqs = mysqli_num_rows($wdsql);
														?>
													<a href="#Cashwithdraw" data-toggle="tab" onclick="PaymentRequest('Cashwithdraw');">
													Cash withdraw <span class="badge"><?php echo $wdpayreqs; ?></span></a>
													</li>
													<li>
														<?php
														$cltnsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_collection` y WHERE x.`request_for`='Collection' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND x.`payreq_status`!='6' AND y.`empnm`='43'");
															$res = mysqli_query($con, $cltnsql);
															if (mysqli_num_rows($res) > 0) {
											        $collec_total_amount = 0;
																while ($row = mysqli_fetch_object($res)) {
																	$collec_total_amount += $row->payreq_amt;
																}
															}else{
													    	$collec_total_amount = 0.00;
													    }
		    										$cltnpayreqs = mysqli_num_rows($cltnsql);
														?>
													<a href="#Collection" data-toggle="tab" onclick="PaymentRequest('Collection');">
													Collection <span class="badge"><?php echo $cltnpayreqs; ?></span></a>
													</li>
													<li>
														<?php 
														$rentsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_rent` y WHERE x.`request_for`='Rent' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND x.`payreq_status`!='6' AND y.`empnm`='43'");
															$res = mysqli_query($con, $rentsql);
															if (mysqli_num_rows($res) > 0) {
											        $rent_total_amount = 0;
																while ($row = mysqli_fetch_object($res)) {
																	$rent_total_amount += $row->payreq_amt;
																}
															}else{
													    	$rent_total_amount = 0.00;
													    }
		    											$rentpayreqs = mysqli_num_rows($rentsql);
														?>
													<a href="#Rent" data-toggle="tab" onclick="PaymentRequest('Rent');">
													Rent <span class="badge"><?php echo $rentpayreqs; ?></span></a>
													</li>
													<li>
														<?php
															  $paystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
															  $sql = "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_others` y WHERE $paystat AND x.`request_for`='Others' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ORDER BY x.`id` ASC";
																$res = mysqli_query($con, $sql);
																if (mysqli_num_rows($res) > 0) {
												        $othr_total_amount = 0;
																	while ($row = mysqli_fetch_object($res)) {
																		$othr_total_amount += $row->payreq_amt;
																	}
																}else{
														    	$othr_total_amount = 0.00;
														    }
															  $othrpayreqs = mysqli_num_rows($res);
																    	
														?>
													<a href="#Others" data-toggle="tab" onclick="PaymentRequest('Others');">
													Others <span class="badge"><?php echo $othrpayreqs; ?></span></a>
													</li>
												</ul>
                      </div>
                    </div>
                    <div class="panel-body">
                      <div class="tab-content">
                       	<div class="tab-pane fade in active" id="Supplier">
													<div class="table-responsive">
														<table id="suplpeyreqtbl" class="table table-striped table-hover table-bordered" width="100%">
															<?php if ($splrpayreqs > 0) { ?>
															<div class="row">
                							<form name="form" method="get" class="forms-sample">
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Request Form</label>
                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Request To</label>
                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" />
                                 </div>
                              </div>

                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Request Number</label>
                                    <input type="text" name="req_number" id="req_number" class="form-control" placeholder="Enter Request Number">
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Party Name</label>
                                    <select name="party_name" id="party_name" class="form-control">
                                    	<option value="">-- Select Party Name-- </option>
                                    	<?php
													        		$splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' ORDER BY `supplier_name` ASC");
													        		while ($fthsplr = mysqli_fetch_object($splrqr)) {
													        			echo "<option value='".$fthsplr->id."'>".$fthsplr->supplier_name."</option>";
													        		}
													        	?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Project</label>
                                    <select class="form-control" name="prjctnm" id="prjctnm">
                                    	<option value="">-- Select Project-- </option>
																			<?php
																			$gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` ORDER BY `pname` ASC");
																			while ($fthpnm = mysqli_fetch_object($gtpnm)) {
																			echo "<option value='".$fthpnm->id."'>".$fthpnm->pname."</option>";
																			}

																			?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6 mt-4">
                                 <input type="submit" name="search" id="search" value="Filter" class="btn btn-info" /> 
                                 <input type="button" onClick="window.location.reload();" value="Refresh" class="btn btn-info" /> 
                    						<input type="hidden" name="hiddt" value="1">
                              </div>
                						</form>
                           </div>
                           <?php 
                           	if(isset($_GET['req_number'])){ 
						                	$reqno = $_GET['req_number']; 
						              	}
						              	if(isset($_GET['party_name'])){ 
						                	$partynm = $_GET['party_name']; 
						              	}
						              	if(isset($_GET['from_date'])){ 
						                	$from_date = $_GET['from_date']; 
						              	}
						              	if(isset($_GET['to_date'])){ 
						                	$to_date = $_GET['to_date']; 
						              	}
                           ?>
                           <div class="col-md-12">
                						<form method="post" class="form-inline" action="mis_pages/downld_pending_payment_reprt.php?tab=<?php echo "Supplier" ?>&reqno=<?php echo $reqno ?>&partynm=<?php echo $partynm ?>&from_date=<?php echo $from_date ?>&to_date=<?php echo $to_date ?>&hiddt=<?php echo $hiddt ?>"><input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
		                      </form>
		                      <form method="post" class="form-inline" action="mis_pages/downld_pending_payment_reprt_xlxs.php?tab=<?php echo "Supplier" ?>&reqno=<?php echo $reqno ?>&partynm=<?php echo $partynm ?>&from_date=<?php echo $from_date ?>&to_date=<?php echo $to_date ?>&hiddt=<?php echo $hiddt ?>"> 
		                        <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
		                      </form>
                           </div>
														<?php } ?>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                    				<h6 style="color: red;">Total Record : <?php echo $splrpayreqs; ?></h6>
                    				<h6 style="color: red;">Total Amount : &#x20B9; <?php echo $sup_total_amount; ?></h6>
                    			</div>
															<thead>
																<tr> 
																	<th>#</th>
			                            <th>Request Number</th>
			                            <th>Request By</th>
			                            <th>Request Date</th>
			                            <th>Request Amount</th>
			                            <th>Amount Type</th>
			                            <th>Party Name</th>
			                            <th>Project</th>
			                            <th>Sub Project</th>
			                            <th>STG-1 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-2 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-3 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-4 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-5 APV DATE</th>
			                            <th>Delay</th>
			                            <th>Final Stage APV DATE</th>
			                            <th>Delay</th>
			                            <th>Payment Status</th>
			                            <th>Final APV AMT</th>
																</tr> 
															</thead>
															<tbody>
																<?php
																$whrcon=""; 
				                          if ($_GET['req_number']) {
				                            $req_number = $_GET['req_number'];
				                            $whrcon .=" AND x.pr_num LIKE '%".$req_number."%' ";
				                          }
				                          if ($_GET['party_name']) {
				                            $party_name = $_GET['party_name'];
				                            $whrcon .=" AND x.party_name='".$party_name."' ";
				                          }
				                          if ($_GET['prjctnm']) {
				                            $prjctnm = $_GET['prjctnm'];
				                            $whrcon .=" AND x.sub_prj='".$prjctnm."' ";
				                          }
				                          if ($_GET['from_date'] && $_GET['to_date']) {
				                            $date1 = date("Y-m-d", strtotime($_GET['from_date']));
				                            $date2 = date("Y-m-d", strtotime($_GET['to_date']));
				                            $whrcon .="  AND DATE(x.`payreq_dt`) BETWEEN '$date1' AND '$date2' ";
				                          }
				                          if ($_GET['hiddt']) {
				                            $hiddt = $_GET['hiddt'];
				                          }else{
				                            $hiddt = " ";
				                          }

							                    $paystat = "(x.`payreq_status`='0' OR x.`payreq_status`='2')";
							                    $url = 'finance/payapproval_supplier.php';
							                    $menuid = getMenuById($con,$url);
							                    $sql = "select s.`id` as mainparentid,s.`menu_id` as menuid,m.`id` as detailstableid,m.stage_no as stage_no,d.`id` as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '43'";
							                    $res = mysqli_query($con, $sql);
							                    $stage_details = mysqli_fetch_object($res);
							                    $stage_no = $stage_details->stage_no;
							                    if($stage_no != 0){
							                      $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE $paystat AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` Desc";
							                    }else{
							                    	if($_GET['hiddt']!=''){
							                      	$sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE $paystat AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ".$whrcon." ORDER BY x.`id` Desc";
						                      	}else{
						                      		$sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE $paystat AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` Desc";
						                      	}
							                    }
							                    
							                    $res2 = mysqli_query($con, $sql2);
							                    if (mysqli_num_rows($res2) > 0 && mysqli_num_rows($res) > 0) {
							                      $i = 1;
				                        while ($row = mysqli_fetch_object($res2)) {
							                  ?>
						                    <tr>
						                      <td style="vertical-align: middle;"><?php echo $i; ?></td>
						                      <td style="vertical-align: middle;">
						                        <?php 
						                          if ($row->is_multiple_prnum == 0) {
						                            echo $row->pr_num;
						                          }
						                          else {
						                            $prnums = explode('#', $row->pr_num);
						                            foreach ($prnums as $key => $value) {
						                              echo "<li>".$value."</li>";
						                            }
						                          }
						                        ?>
						                      </td>
						                      <td style="vertical-align: middle;">
						                        <?php 
						                          $rbid = $row->payreq_by_id;
						                          $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$rbid'");
						                          $empnm = mysqli_fetch_object($empqr);
						                          echo $empnm->fullname;
						                        ?>
						                      </td>
						                      <td style="vertical-align: middle;"><?php echo $row->payreq_dt; ?></td>
						                      <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?></td>
						                      <td style="vertical-align: middle;"><?php echo $row->amt_type; ?></td>
						                      <td style="vertical-align: middle;">
						                        <?php 
						                          $partynm = $row->party_name;
						                          if ($row->request_for == "Supplier") {
						                            $getsuplr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id`='$partynm'");
						                            $suplrnm = mysqli_fetch_object($getsuplr);
						                            echo $suplrnm->supplier_name;
						                          }
						                        ?>
						                      </td>
						                      <td style="vertical-align: middle;">
						                        <?php 
						                          $projectdtls = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier` WHERE `payreq_id`='".$row->pay_request_id."'");
						                          $project = mysqli_fetch_object($projectdtls);
						                          $projectid =  $project->prjctnm;
						                          $projectdetails = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='".$projectid."'");
						                          $projectnam = mysqli_fetch_object($projectdetails);
						                          echo $projectnam->pname;
						                        ?>
						                      </td>
						                      <td style="vertical-align: middle;">Not availabale</td>
						                      <?php 
		                                $rqstid = $row->pay_request_id;
						                      	$msgqr = mysqli_query($con, "SELECT id FROM `fin_payreq_aprvl_msg` WHERE `payreqid`='$rqstid'");
		                                  $apprvidss = array();
		                                  while ($approvaldet=mysqli_fetch_array($msgqr)){
		                                      $apprvidss[] = $approvaldet['id'];
		                                  }
						                      		?>
						                      <td style="vertical-align: middle;">
						                      	<?php 
							                      	$getapprvdt = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `id`='".$apprvidss[0]."'");
							                          $getmsg = mysqli_fetch_object($getapprvdt);
							                          $firstdt = $getmsg->created_on;
							                         echo $newdate = date('Y:m:d', strtotime($firstdt));
							                          ?>
						                      </td>
						                      <td style="vertical-align: middle;">
						                      	<?php 
						                      	 $newfdate = date('Y-m-d', strtotime($firstdt));
						                      	 $newsdate = date('Y-m-d', strtotime($row->payreq_dt));
						                      	$days = (strtotime($newfdate) - strtotime($newsdate)) / (60 * 60 * 24);
																		print $days;
						                      	?>
						                      </td>
						                      <td style="vertical-align: middle;">
						                      	<?php 
							                      	$getapprvdt = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `id`='".$apprvidss[1]."'");
							                          $getmsg = mysqli_fetch_object($getapprvdt);
							                          $secdt = $getmsg->created_on;
							                         echo $newdate = date('Y:m:d', strtotime($secdt));
							                          ?>
						                      </td>
						                      <td style="vertical-align: middle;">
						                      	<?php 
						                      	 $newfdate = date('Y-m-d', strtotime($firstdt));
						                      	 $newsdate = date('Y-m-d', strtotime($secdt));
						                      	 $days = (strtotime($newsdate) - strtotime($newfdate)) / (60 * 60 * 24);
																		print $days;
						                      	?>
						                      </td>
						                      <td style="vertical-align: middle;">
						                      	<?php 
							                      	$getapprvdt = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `id`='".$apprvidss[2]."'");
							                          $getmsg = mysqli_fetch_object($getapprvdt);
							                          $thirddt = $getmsg->created_on;
							                         echo $newdate = date('Y:m:d', strtotime($thirddt));
							                          ?>
						                      </td>
						                      <td style="vertical-align: middle;">
						                      	<?php 
																			$newsdate = date('Y-m-d', strtotime($secdt));
																			$newtdate = date('Y-m-d', strtotime($thirddt));
																			$days = (strtotime($newtdate) - strtotime($newsdate)) / (60 * 60 * 24);
																			print $days;
						                      	?>
						                      </td>
						                      <td style="vertical-align: middle;">
						                      	NA
						                      </td>
						                      <td style="vertical-align: middle;">
						                      	NA
						                      </td>
						                      <td style="vertical-align: middle;">
						                      	NA
						                      </td>
						                      <td style="vertical-align: middle;">
						                      	NA
						                      </td>
						                      <td style="vertical-align: middle;">NA</td>
						                      <td style="vertical-align: middle;">
						                      	<?php 
																			$newtdate = date('Y-m-d', strtotime($thirddt));
																			$todatdt = date("Y-m-d");
																			$days = (strtotime($todatdt) - strtotime($newtdate)) / (60 * 60 * 24);
																			print $days;
						                      	?>
						                      </td>
						                      <td style="vertical-align: middle;">Pending</td>
						                      <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?></td>
						                    </tr>
						                    <?php $i++; } } else { ?>
						                  <?php }  ?>
															</tbody>
														</table>
													</div>
												</div>
												<!------Vendor Payment request--------->
												<div class="tab-pane fade" id="Vendor">  
													
												</div>
												<!-------Transporter Payment request------->
												<div class="tab-pane fade" id="Transporter">  
													
												</div>
												<!-------GST Payment request ------->
												<div class="tab-pane fade" id="GST">  
													<div class="table-responsive">
														<table id="gstpeyreqtbl" class="table table-striped table-hover table-bordered" width="100%">
                    				<h6 style="color: red;">Total Amount : &#x20B9; <?php echo $gst_total_amount; ?></h6>
															<thead>
																<tr> 
																	<th>#</th>
			                            <th>Request Number</th>
			                            <th>Request By</th>
			                            <th>Request Date</th>
			                            <th>Request Amount</th>
			                            <th>Amount Type</th>
			                            <th>Party Name</th>
			                            <th>Project</th>
			                            <th>Sub Project</th>
			                            <th>STG-1 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-2 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-3 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-4 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-5 APV DATE</th>
			                            <th>Delay</th>
			                            <th>Final Stage APV DATE</th>
			                            <th>Delay</th>
			                            <th>Payment Status</th>
			                            <th>Final APV AMT</th>
																</tr> 
															</thead>
															<tbody>
																<?php
																$paystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
																$sql = "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_gst` y WHERE $paystat AND x.`request_for`='GST' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ORDER BY x.`id` ASC";
																$res = mysqli_query($con, $sql);
																if (mysqli_num_rows($res) > 0) {
																$i = 1;
																while ($row = mysqli_fetch_object($res)) {
																?>
																	<tr>
																		<td style="vertical-align: middle;"><?php echo $i; ?></td>
																		<td style="vertical-align: middle;">
																			<?php 
																			if ($row->is_multiple_prnum == 0) {
																			echo $row->pr_num;
																			}
																			else {
																			$prnums = explode('#', $row->pr_num);
																			foreach ($prnums as $key => $value) {
																			echo "<li>".$value."</li>";
																			}
																			}
																			?>
																		</td>
																		<td style="vertical-align: middle;">
																			<?php 
																			$rbid = $row->payreq_by_id;
																			$empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$rbid'");
																			$empnm = mysqli_fetch_object($empqr);
																			echo $empnm->fullname;
																			?>
																		</td>
																		<td style="vertical-align: middle;"><?php echo $row->payreq_dt; ?></td>
																		<td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?></td>
																		<td style="vertical-align: middle;"><?php echo $row->amt_type; ?></td>
																		<td style="vertical-align: middle;">
																		<?php 
																		$partynm = $row->party_name;
																		echo $partynm;
																		?>
																		</td>
																		<td style="vertical-align: middle;">
																		<?php 
																		if ($row->is_multiple_prnum == 0) {
																		echo $row->sub_prj;
																		}
																		else {
																		$sbprjs = explode('#', $row->sub_prj);
																		foreach ($sbprjs as $key => $value) {
																		echo "<li>".$value."</li>";
																		}
																		}
																		?>
																		</td>
																		<td style="vertical-align: middle;">
																		<?php 
																		if ($row->is_multiple_prnum == 0) {
																		echo $row->bms;
																		}
																		else {
																		$bmss = explode('#', $row->bms);
																		foreach ($bmss as $key => $value) {
																		echo "<li>".$value."</li>";
																		}
																		}
																		?>
																		</td>
																		<?php 
																			$rqstid = $row->pay_request_id;
																			$msgqr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid'");
																			$apprvidss = array();
																			while ($approvaldet=mysqli_fetch_array($msgqr)){
																			$apprvidss[] = $approvaldet['id'];
																			}
																		?>
																		<td style="vertical-align: middle;">
																		<?php 
																			$getapprvdt = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `id`='".$apprvidss[0]."'");
																		
																			$getmsg = mysqli_fetch_object($getapprvdt);
																			$firstdt = $getmsg->created_on;
																			echo $newdate = date('Y:m:d', strtotime($firstdt));
																			?>
																		</td>
																		<td style="vertical-align: middle;">
																			<?php 
																			$newfdate = date('Y-m-d', strtotime($firstdt));
																			$newsdate = date('Y-m-d', strtotime($row->payreq_dt));
																			$days = (strtotime($newfdate) - strtotime($newsdate)) / (60 * 60 * 24);
																			print $days;
																			?>
																		</td>
							                      <td style="vertical-align: middle;"></td>
							                      <td style="vertical-align: middle;"></td>
							                      <td style="vertical-align: middle;"></td>
							                      <td style="vertical-align: middle;"></td>
							                      <td style="vertical-align: middle;"></td>
							                      <td style="vertical-align: middle;"></td>
							                      <td style="vertical-align: middle;"></td>
							                      <td style="vertical-align: middle;"></td>
							                      <td style="vertical-align: middle;"></td>
							                      <td style="vertical-align: middle;">
																			<?php 
																			$newtdate = date('Y-m-d', strtotime($newfdate));
																			$todatdt = date("Y-m-d");
																			$days = (strtotime($todatdt) - strtotime($newtdate)) / (60 * 60 * 24);
																			print $days;
																			?>
																		</td>
							                      <td style="vertical-align: middle;">Pending</td>
							                      <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?></td>
																	</tr>
																	<?php $i++; } } else  { ?>
																	<?php }  ?>
															</tbody>
														</table>
													</div>
												</div>
												<!-------Cashwithdraw Payment request------->
												<div class="tab-pane fade" id="Cashwithdraw">  
													<div class="table-responsive">
														<table id="cashwdpeyreqtbl" class="table table-striped table-hover table-bordered" width="100%">
                    				<h6 style="color: red;">Total Amount : &#x20B9;  <?php echo $cash_total_amount; ?></h6>
															<thead>
																<tr> 
																	<th>#</th>
			                            <th>Request Number</th>
			                            <th>Request By</th>
			                            <th>Request Date</th>
			                            <th>Request Amount</th>
			                            <th>Amount Type</th>
			                            <th>Party Name</th>
			                            <th>Project</th>
			                            <th>Sub Project</th>
			                            <th>STG-1 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-2 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-3 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-4 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-5 APV DATE</th>
			                            <th>Delay</th>
			                            <th>Final Stage APV DATE</th>
			                            <th>Delay</th>
			                            <th>Payment Status</th>
			                            <th>Final APV AMT</th>
																</tr> 
															</thead>
															<tbody>
																<?php
															  $paystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
															  $sql = "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_withdraw` y WHERE $paystat AND x.`request_for`='Withdraw' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ORDER BY x.`id` ASC";
															  $res = mysqli_query($con, $sql);
															  if (mysqli_num_rows($res) > 0) {
															  $i = 1;
															  while ($row = mysqli_fetch_object($res)) {
															?>
															  <tr>
															    <td style="vertical-align: middle;"><?php echo $i; ?></td>
															    <td style="vertical-align: middle;">
															    <?php 
															    if ($row->is_multiple_prnum == 0) {
															    echo $row->pr_num;
															    }
															    else {
															    $prnums = explode('#', $row->pr_num);
															    foreach ($prnums as $key => $value) {
															    echo "<li>".$value."</li>";
															    }
															    }
															    ?>
															    </td>
															    <td style="vertical-align: middle;">
															    <?php 
															    $rbid = $row->payreq_by_id;
															    $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$rbid'");
															    $empnm = mysqli_fetch_object($empqr);
															    echo $empnm->fullname;
															    ?>
															    </td>
															    <td style="vertical-align: middle;"><?php echo $row->payreq_dt; ?></td>
															    <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?></td>
															    <td style="vertical-align: middle;"><?php echo $row->amt_type; ?></td>
															    <td style="vertical-align: middle;">
															    <?php 
															    $partynm = $row->party_name;
															    echo $partynm;
															    ?>
															    </td>
															    <td style="vertical-align: middle;">
															    <?php 
															    if ($row->is_multiple_prnum == 0) {
															    echo $row->sub_prj;
															    }
															    else {
															    $sbprjs = explode('#', $row->sub_prj);
															    foreach ($sbprjs as $key => $value) {
															    echo "<li>".$value."</li>";
															    }
															    }
															    ?>
															    </td>
															    <td style="vertical-align: middle;">
															    <?php 
															    if ($row->is_multiple_prnum == 0) {
															    echo $row->bms;
															    }
															    else {
															    $bmss = explode('#', $row->bms);
															    foreach ($bmss as $key => $value) {
															    echo "<li>".$value."</li>";
															    }
															    }
															    ?>
															    </td>
															    <td style="vertical-align: middle;"><?php echo $row->order_num; ?></td>
															    <td style="vertical-align: middle;">
															    </td>
															    <td style="vertical-align: middle;"></td>
															    <td style="vertical-align: middle;"></td>
															    <td style="vertical-align: middle;"></td>
															    <td style="vertical-align: middle;"></td>
															    <td style="vertical-align: middle;"></td>
															    <td style="vertical-align: middle;"></td>
															    <td style="vertical-align: middle;"></td>
															    <td style="vertical-align: middle;"></td>
															    <td style="vertical-align: middle;"></td>
															    <td style="vertical-align: middle;"></td>
															    <td style="vertical-align: middle;"></td>
															    <td style="vertical-align: middle;"></td>
															  </tr>
																<?php $i++; } } else { ?>
																<?php } ?>
															</tbody>
														</table>
													</div>
												</div>
												<!-------Collection Payment request ------->
												<div class="tab-pane fade" id="Collection">  
													<div class="table-responsive">
														<table id="collpeyreqtbl" class="table table-striped table-hover table-bordered" width="100%">
                    				<h6 style="color: red;">Total Amount : &#x20B9;  <?php echo $collec_total_amount; ?></h6>
															<thead>
																<tr> 
																	<th>#</th>
			                            <th>Request Number</th>
			                            <th>Request By</th>
			                            <th>Request Date</th>
			                            <th>Request Amount</th>
			                            <th>Amount Type</th>
			                            <th>Party Name</th>
			                            <th>Project</th>
			                            <th>Sub Project</th>
			                            <th>STG-1 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-2 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-3 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-4 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-5 APV DATE</th>
			                            <th>Delay</th>
			                            <th>Final Stage APV DATE</th>
			                            <th>Delay</th>
			                            <th>Payment Status</th>
			                            <th>Final APV AMT</th>
																</tr> 
															</thead>
															<tbody>
																<?php
																  $paystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
																  $sql = "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_collection` y WHERE $paystat AND x.`request_for`='Collection' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ORDER BY x.`id` ASC";
																  $res = mysqli_query($con, $sql);
																  if (mysqli_num_rows($res) > 0) {
																    $i = 1;
																    while ($row = mysqli_fetch_object($res)) {
																?>
																  <tr>
																    <td style="vertical-align: middle;"><?php echo $i; ?></td>
																    <td style="vertical-align: middle;">
																      <?php 
																        if ($row->is_multiple_prnum == 0) {
																          echo $row->pr_num;
																        }
																        else {
																          $prnums = explode('#', $row->pr_num);
																          foreach ($prnums as $key => $value) {
																            echo "<li>".$value."</li>";
																          }
																        }
																      ?>
																    </td>
																    <td style="vertical-align: middle;">
																      <?php 
																        $rbid = $row->payreq_by_id;
																        $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$rbid'");
																        $empnm = mysqli_fetch_object($empqr);
																        echo $empnm->fullname;
																      ?>
																    </td>
																    <td style="vertical-align: middle;"><?php echo $row->payreq_dt; ?></td>
																    <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?></td>
																    <td style="vertical-align: middle;"><?php echo $row->amt_type; ?></td>
																    <td style="vertical-align: middle;">
																      <?php 
																        $partynm = $row->party_name;
																        echo $partynm;
																      ?>
																    </td>
																    <td style="vertical-align: middle;">
																      <?php 
																      if ($row->is_multiple_prnum == 0) {
																          echo $row->sub_prj;
																        }
																        else {
																          $sbprjs = explode('#', $row->sub_prj);
																          foreach ($sbprjs as $key => $value) {
																            echo "<li>".$value."</li>";
																          }
																        }
																      ?>
																    </td>
																    <td style="vertical-align: middle;">
																      <?php 
																        if ($row->is_multiple_prnum == 0) {
																          echo $row->bms;
																        }
																        else {
																          $bmss = explode('#', $row->bms);
																          foreach ($bmss as $key => $value) {
																            echo "<li>".$value."</li>";
																          }
																        }
																      ?>
																    </td>
																    <td style="vertical-align: middle;"><?php echo $row->order_num; ?></td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																  </tr>
																  <?php $i++; } } else { ?>
																<?php } ?>
															</tbody>
														</table>
													</div>
												</div>
												<!-------Rent Payment request------->
												<div class="tab-pane fade" id="Rent">  
													<div class="table-responsive">
														<table id="rentpeyreqtbl" class="table table-striped table-hover table-bordered" width="100%">
                    				<h6 style="color: red;">Total Amount : &#x20B9;  <?php echo $rent_total_amount; ?></h6>
															<thead>
																<tr> 
																	<th>#</th>
			                            <th>Request Number</th>
			                            <th>Request By</th>
			                            <th>Request Date</th>
			                            <th>Request Amount</th>
			                            <th>Amount Type</th>
			                            <th>Party Name</th>
			                            <th>Project</th>
			                            <th>Sub Project</th>
			                            <th>STG-1 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-2 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-3 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-4 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-5 APV DATE</th>
			                            <th>Delay</th>
			                            <th>Final Stage APV DATE</th>
			                            <th>Delay</th>
			                            <th>Payment Status</th>
			                            <th>Final APV AMT</th>
																</tr> 
															</thead>
															<tbody>
																<?php
															  $paystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
															  $sql = "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_rent` y WHERE $paystat AND x.`request_for`='Rent' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ORDER BY x.`id` ASC";
															  $res = mysqli_query($con, $sql);
															  if (mysqli_num_rows($res) > 0) {
															  $i = 1;
															  while ($row = mysqli_fetch_object($res)) {
															?>
															  <tr>
															    <td style="vertical-align: middle;"><?php echo $i; ?></td>
															    <td style="vertical-align: middle;">
															      <?php 
															        if ($row->is_multiple_prnum == 0) {
															          echo $row->pr_num;
															        }
															        else {
															          $prnums = explode('#', $row->pr_num);
															          foreach ($prnums as $key => $value) {
															            echo "<li>".$value."</li>";
															          }
															        }
															      ?>
															    </td>
															    <td style="vertical-align: middle;">
															      <?php 
															        $rbid = $row->payreq_by_id;
															        $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$rbid'");
															        $empnm = mysqli_fetch_object($empqr);
															        echo $empnm->fullname;
															      ?>
															    </td>
															    <td style="vertical-align: middle;"><?php echo $row->payreq_dt; ?></td>
															    <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?></td>
															    <td style="vertical-align: middle;"><?php echo $row->amt_type; ?></td>
															    <td style="vertical-align: middle;">
															      <?php 
															        $partynm = $row->party_name;
															        echo $partynm;
															      ?>
															    </td>
															    <td style="vertical-align: middle;">
															      <?php 
															      if ($row->is_multiple_prnum == 0) {
															          echo $row->sub_prj;
															        }
															        else {
															          $sbprjs = explode('#', $row->sub_prj);
															          foreach ($sbprjs as $key => $value) {
															            echo "<li>".$value."</li>";
															          }
															        }
															      ?>
															    </td>
															    <td style="vertical-align: middle;">
															      <?php 
															        if ($row->is_multiple_prnum == 0) {
															          echo $row->bms;
															        }else {
															          $bmss = explode('#', $row->bms);
															          foreach ($bmss as $key => $value) {
															            echo "<li>".$value."</li>";
															          }
															        }
															      ?>
															    </td>
															    <?php 
																	$rqstid = $row->pay_request_id;
																	$msgqr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid'");
																	$apprvidss = array();
																	while ($approvaldet=mysqli_fetch_array($msgqr)){
																	$apprvidss[] = $approvaldet['id'];
																	}
																	?>
															    <td style="vertical-align: middle;">
															    	<?php 
																		$getapprvdt = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `id`='".$apprvidss[0]."'");
																		$getmsg = mysqli_fetch_object($getapprvdt);
																		$firstdt = $getmsg->created_on;
																		echo $newdate = date('Y:m:d', strtotime($firstdt));
																		?>
															    </td>
															    <td style="vertical-align: middle;">
																	<?php 
																	$newfdate = date('Y-m-d', strtotime($firstdt));
																	$newsdate = date('Y-m-d', strtotime($row->payreq_dt));
																	$days = (strtotime($newfdate) - strtotime($newsdate)) / (60 * 60 * 24);
																	print $days;
																	?>
																		</td>
															    <td style="vertical-align: middle;">
															    	<?php 
																		$getapprvdt = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `id`='".$apprvidss[1]."'");
																		$getmsg = mysqli_fetch_object($getapprvdt);
																		$secdt = $getmsg->created_on;
																		echo $newdate = date('Y:m:d', strtotime($secdt));
																		?>
															    </td>
															    <td style="vertical-align: middle;">
																	<?php 
																	$newfdate = date('Y-m-d', strtotime($firstdt));
																	$newsdate = date('Y-m-d', strtotime($secdt));
																	$days = (strtotime($newsdate) - strtotime($newfdate)) / (60 * 60 * 24);
																	print $days;
																	?>
																	</td>
															    <td style="vertical-align: middle;">
															    	<?php 
																		$getapprvdt = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `id`='".$apprvidss[2]."'");
																		$getmsg = mysqli_fetch_object($getapprvdt);
																		$thirddt = $getmsg->created_on;
																		echo $newdate = date('Y:m:d', strtotime($thirddt));
																		?>
															    </td>
															    <td style="vertical-align: middle;">
																		<?php 
																		$newsdate = date('Y-m-d', strtotime($secdt));
																		$newtdate = date('Y-m-d', strtotime($thirddt));
																		$days = (strtotime($newtdate) - strtotime($newsdate)) / (60 * 60 * 24);
																		print $days;
																		?>
																	</td>
															    <td style="vertical-align: middle;">
															    </td>
															    <td style="vertical-align: middle;">
															    </td>
															    <td style="vertical-align: middle;">
															    </td>
															    <td style="vertical-align: middle;">
															    </td>
															    <td style="vertical-align: middle;">
															    </td>
															    <td style="vertical-align: middle;">
																	<?php 
																	$newtdate = date('Y-m-d', strtotime($thirddt));
																	$todatdt = date("Y-m-d");
																	$days = (strtotime($todatdt) - strtotime($newtdate)) / (60 * 60 * 24);
																	print $days;
																	?>
																	</td>
															    <td style="vertical-align: middle;">Pending
															    </td>
															    <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?>
															    </td>
															  </tr>
															<?php $i++; } } else  { ?>
															<?php }  ?>
															</tbody>
														</table>
													</div>
												</div>
												<!-------Others Payment request------->
												<div class="tab-pane fade" id="Others">  
													<div class="table-responsive">
														<table id="othrpeyreqtbl" class="table table-striped table-hover table-bordered" width="100%">
                    				<h6 style="color: red;">Total Amount : &#x20B9;  <?php echo $othr_total_amount; ?></h6>
															<thead>
																<tr> 
																	<th>#</th>
			                            <th>Request Number</th>
			                            <th>Request By</th>
			                            <th>Request Date</th>
			                            <th>Request Amount</th>
			                            <th>Amount Type</th>
			                            <th>Party Name</th>
			                            <th>Project</th>
			                            <th>Sub Project</th>
			                            <th>STG-1 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-2 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-3 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-4 APV DATE</th>
			                            <th>Delay</th>
			                            <th>STG-5 APV DATE</th>
			                            <th>Delay</th>
			                            <th>Final Stage APV DATE</th>
			                            <th>Delay</th>
			                            <th>Payment Status</th>
			                            <th>Final APV AMT</th>
																</tr> 
															</thead>
															<tbody>
																<?php
																  $paystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
																  $sql = "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_others` y WHERE $paystat AND x.`request_for`='Others' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ORDER BY x.`id` ASC";
																  $res = mysqli_query($con, $sql);
																  if (mysqli_num_rows($res) > 0) {
																    $i = 1;
																    while ($row = mysqli_fetch_object($res)) {
																?>
																  <tr class="bg-org">
																    <td style="vertical-align: middle;"><?php echo $i; ?></td>
																    <td style="vertical-align: middle;">
																      <?php 
																        if ($row->is_multiple_prnum == 0) {
																          echo $row->pr_num;
																        }
																        else {
																          $prnums = explode('#', $row->pr_num);
																          foreach ($prnums as $key => $value) {
																            echo "<li>".$value."</li>";
																          }
																        }
																      ?>
																    </td>
																    <td style="vertical-align: middle;">
																      <?php 
																        $rbid = $row->payreq_by_id;
																        $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$rbid'");
																        $empnm = mysqli_fetch_object($empqr);
																        echo $empnm->fullname;
																      ?>
																    </td>
																    <td style="vertical-align: middle;"><?php echo $row->payreq_dt; ?></td>
																    <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?></td>
																    <td style="vertical-align: middle;"><?php echo $row->amt_type; ?></td>
																    <td style="vertical-align: middle;">
															      <?php 
															        $othertype = mysqli_query($con, "SELECT * FROM `fin_payment_request_others` WHERE `payreq_id`='$row->pay_request_id'");
															          $fthothr = mysqli_fetch_object($othertype);
															          if ($fthothr->prtclr != 0) {
															            $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='".$fthothr->othrhead."'");
															            $otherres = mysqli_fetch_object($sql);
															            $lnkwith=$otherres->lnkwith;
															            $col_nm=$otherres->col_nm;
															            $prclrid = $fthothr->prtclr;
															            $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='".$prclrid."'");
															            $fthprtclr = mysqli_fetch_object($gtprtclr);
															           $cre_to = $fthprtclr->$col_nm;
															          }else{
															            $cre_to = "Not Available";
															          }
															          echo $cre_to;
																    ?>
																    </td>
																    <td style="vertical-align: middle;">
																      <?php
																      if ($row->is_multiple_prnum == 0) {
																          echo $row->sub_prj;
																        }
																        else {
															          $sbprjs = explode('#', $row->sub_prj);
															          foreach ($sbprjs as $key => $value) {
																            echo "<li>".$value."</li>";
																          }
																        }
																      ?>
																    </td>
																    <td style="vertical-align: middle;">
																      <?php
																        if ($row->is_multiple_prnum == 0) {
																          echo $row->bms;
																        }
																        else {
																          $bmss = explode('#', $row->bms);
																          foreach ($bmss as $key => $value) {
																            echo "<li>".$value."</li>";
																          }
																        }
																      ?>
																    </td>
																    <?php 
																		$rqstid = $row->pay_request_id;
																		$msgqr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid'");
																		$apprvidss = array();
																		while ($approvaldet=mysqli_fetch_array($msgqr)){
																		$apprvidss[] = $approvaldet['id'];
																		}
																		?>
																    <td style="vertical-align: middle;">
																    	<?php 
																			$getapprvdt = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `id`='".$apprvidss[0]."'");
																			$getmsg = mysqli_fetch_object($getapprvdt);
																			$firstdt = $getmsg->created_on;
																			echo $newdate = date('Y:m:d', strtotime($firstdt));
																			?>
																    </td>
																    <td style="vertical-align: middle;">
																		<?php 
																		$newfdate = date('Y-m-d', strtotime($firstdt));
																		$newsdate = date('Y-m-d', strtotime($row->payreq_dt));
																		$days = (strtotime($newfdate) - strtotime($newsdate)) / (60 * 60 * 24);
																		print $days;
																		?>
																		</td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																    </td>
																    <td style="vertical-align: middle;">
																		<?php 
																		$newtdate = date('Y-m-d', strtotime($firstdt));
																		$todatdt = date("Y-m-d");
																		$days = (strtotime($todatdt) - strtotime($newtdate)) / (60 * 60 * 24);
																		print $days;
																		?>
																		</td>
																    <td style="vertical-align: middle;">Pending
																    </td>
																    <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?>
																    </td>
																  </tr>
																<?php $i++; } } else  { ?>
																<?php }  ?>
															</tbody>
														</table>
													</div>
												</div>
												<!-- Other payment request end -->

                      </div>
                    </div>
                  </div>
                <!-- uy -->
                <!-- /.table-responsive -->
                </div>
              <!-- panel body ends-->
              </div>
            </div>
          </div>
        <!-- /row ends here -->
        </div>
      <!-- /#page-wrapper -->
      <?php require_once('../../footer.php'); ?>
      </div>
      <script type="text/javascript">
        /*$(function(){    
        $("#org").chosen();
        });*/

        function PaymentRequest(tab_type)
		    { 
		    	var tab_type = tab_type;
		    	if (tab_type == "Vendor") {
					  $.ajax({
							url:"mis_pages/vend_pend_payreq.php",
							data:{tab_type:tab_type},
							type:'GET',
							success:function(response) {
							  var resp = $.trim(response);
							  $("#Vendor").html(resp);
							}
					  });
					}
		    	if (tab_type == "Transporter") {
					  $.ajax({
							url:"mis_pages/transp_pend_payreq.php",
							data:{tab_type:tab_type},
							type:'GET',
							success:function(response) {
							  var resp = $.trim(response);
							  $("#Transporter").html(resp);
							}
					  });
					}
		    	if (tab_type == "Others") {
					  $.ajax({
							url:"mis_pages/other_pend_payreq.php",
							data:{tab_type:tab_type},
							type:'GET',
							success:function(response) {
							  var resp = $.trim(response);
							  $("#Others").html(resp);
							}
					  });
					}
		    }
		    
				function GetVenPaymentRequest() {
					var req_number=$("#ven_req_number").val();
					var hiddt=$("#ven_hiddt").val();
					var party_name=$("#ven_party_name").val();
					var prjctnm=$("#ven_prjctnm").val();
					var from_date=$("#ven_from_date").val();
					var to_date=$("#ven_to_date").val();
					$.ajax({
						url: "mis_pages/vend_pend_payreq.php",
						type: "GET",
						data: {action : "getfilterdata",req_number:req_number,party_name:party_name,prjctnm:prjctnm,from_date:from_date,to_date:to_date,hiddt:hiddt},
						success: function(res){
						  var resp = $.trim(res);
						  $("#Vendor").html(resp);
						}
					});
		    }
				function GetTranspPaymentRequest() {
					var req_number=$("#transp_req_number").val();
					var hiddt=$("#transp_hiddt").val();
					var party_name=$("#transp_party_name").val();
					var prjctnm=$("#transp_prjctnm").val();
					var from_date=$("#transp_from_date").val();
					var to_date=$("#transp_to_date").val();
					$.ajax({
						url: "mis_pages/transp_pend_payreq.php",
						type: "GET",
						data: {action : "gettranspfilterdata",req_number:req_number,party_name:party_name,prjctnm:prjctnm,from_date:from_date,to_date:to_date,hiddt:hiddt},
						success: function(res){
						  var resp = $.trim(res);
						  $("#Transporter").html(resp);
						}
					});
		    }
				function GetOthrPaymentRequest() {
					var req_number=$("#othr_req_number").val();
					var hiddt=$("#othr_hiddt").val();
					var party_name=$("#othr_party_name").val();
					var prjctnm=$("#othr_prjctnm").val();
					var from_date=$("#oth_from_date").val();
					var to_date=$("#oth_to_date").val();
					$.ajax({
						url: "mis_pages/other_pend_payreq.php",
						type: "GET",
						data: {action : "getothrfilterdata",req_number:req_number,party_name:party_name,prjctnm:prjctnm,from_date:from_date,to_date:to_date,hiddt:hiddt},
						success: function(res){
						  var resp = $.trim(res);
						  $("#Others").html(resp);
						}
					});
		    }

        function excelpdf(optn){
					var req_number=$("#reqno").val();
					var hiddt=$("#hiddt").val();
					var party_name=$("#partynm").val();
					var from_date=$("#from_date").val();
					var to_date=$("#to_date").val();
          if(optn==1){
          	window.open("mis_pages/downld_vend_pending_payment_reprt.php?req_number=" +req_number + "&hiddt="+ hiddt+"&party_name=" + party_name + "&from_date=" + from_date + "&to_date=" + to_date + "", '_blank');
            //$("#excelpdfrm").attr('action', 'mis_pages/downld_vend_pending_payment_reprt.php');
            $("#excelpdfrm").submit();
          }
          else if(optn==2){
          	window.open("mis_pages/downld_vend_pending_payment_reprt_xlxs.php?req_number=" +req_number + "&hiddt="+ hiddt+"&party_name=" + party_name + "&from_date=" + from_date + "&to_date=" + to_date + "", '_blank');
            //$("#excelpdfrm").attr('action', 'mis_pages/downld_vend_pending_payment_reprt_xlxs.php');
            $("#excelpdfrm").submit();
          }
        }
        function transexcelpdf(optn){
        	var req_number=$("#reqno").val();
					var hiddt=$("#hiddt").val();
					var party_name=$("#partynm").val();
					var from_date=$("#from_date").val();
					var to_date=$("#to_date").val();
          if(optn==1){
          	window.open("mis_pages/downld_trans_pending_payment_reprt.php?req_number=" +req_number + "&hiddt="+ hiddt+"&party_name=" + party_name + "&from_date=" + from_date + "&to_date=" + to_date + "", '_blank');
            //$("#transexcelpdfrm").attr('action', 'mis_pages/downld_trans_pending_payment_reprt.php');
            $("#transexcelpdfrm").submit();
          }
          else if(optn==2){
          	window.open("mis_pages/downld_trans_pending_payment_reprt_xlxs.php?req_number=" +req_number + "&hiddt="+ hiddt+"&party_name=" + party_name + "&from_date=" + from_date + "&to_date=" + to_date + "", '_blank');
            //$("#transexcelpdfrm").attr('action', 'mis_pages/downld_trans_pending_payment_reprt_xlxs.php');
            $("#transexcelpdfrm").submit();
          }
        }
        function othrexcelpdf(optn){
        	var req_number=$("#reqno").val();
					var hiddt=$("#hiddt").val();
					var party_name=$("#partynm").val();
					var from_date=$("#from_date").val();
					var to_date=$("#to_date").val();
          if(optn==1){
          	window.open("mis_pages/downld_othrs_pending_payment_reprt.php?req_number=" +req_number + "&hiddt="+ hiddt+"&party_name=" + party_name + "&from_date=" + from_date + "&to_date=" + to_date + "", '_blank');
            //$("#othrexcelpdfrm").attr('action', 'mis_pages/downld_othrs_pending_payment_reprt.php');
            $("#othrexcelpdfrm").submit();
          }
          else if(optn==2){
          	window.open("mis_pages/downld_othrs_pending_payment_reprt_xlxs.php?req_number=" +req_number + "&hiddt="+ hiddt+"&party_name=" + party_name + "&from_date=" + from_date + "&to_date=" + to_date + "", '_blank');
            //$("#othrexcelpdfrm").attr('action', 'mis_pages/downld_othrs_pending_payment_reprt_xlxs.php');
            $("#othrexcelpdfrm").submit();
          }
        }
				function Getexcel(tab) {
		    	var tab = tab;
					var req_number=$("#reqno").val();
					var hiddt=$("#hiddt").val();
					var party_name=$("#partynm").val();
					var from_date=$("#from_date").val();
					var to_date=$("#to_date").val();
					$.ajax({
						url: "mis_pages/downld_pending_payment_reprt_xlxs.php",
						type: "GET",
						data: {tab:tab,req_number:req_number,party_name:party_name,from_date:from_date,to_date:to_date,hiddt:hiddt}
						
					});
		    }
				function Getpdf(tab_type) {
					var req_number=$("#reqno").val();
					var hiddt=$("#hiddt").val();
					var party_name=$("#partynm").val();
					var from_date=$("#from_date").val();
					var to_date=$("#to_date").val();
					$.ajax({
						url: "mis_pages/downld_pending_payment_reprt.php",
						type: "GET",
						data: {action : "getothrfilterdata",req_number:req_number,party_name:party_name,from_date:from_date,to_date:to_date,hiddt:hiddt},
						success: function(res){
						  var resp = $.trim(res);
						  $("#Others").html(resp);
						}
					});
		    }
      </script>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->   
      <script src="../../js/startmin.js"></script>
    </body>
  </html>