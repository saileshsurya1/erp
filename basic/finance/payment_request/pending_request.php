<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../../approvalmatrixfunction.php');?>
<?php 

$paystat = "(x.`payreq_status`='0' OR x.`payreq_status`='2')";
$url = 'finance/payapproval_supplier.php';
$menuid = getMenuById($con,$url);
$sql = "select s.`id` as mainparentid,s.`menu_id` as menuid,m.`id` as detailstableid,m.stage_no as stage_no,d.`id` as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '43'";
$res = mysqli_query($con, $sql);
$stage_details = mysqli_fetch_object($res);
$stage_no = $stage_details->stage_no;
if($stage_no != 0){
$sql2 = "SELECT x.*,y.`prjctnm` FROM `fin_all_pay_request` x JOIN `fin_payment_request_supplier` y ON y.`payreq_id`=x.`pay_request_id`WHERE $paystat AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` Desc";
}else{
	$sql2 = "SELECT x.*,y.`payreq_id`,y.`prjctnm` FROM `fin_all_pay_request` x JOIN `fin_payment_request_supplier` y ON y.`payreq_id`=x.`pay_request_id` WHERE $paystat AND x.`request_for`='Supplier' AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` Desc";

}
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
$vndrpayreqs = mysqli_num_rows($res2);

$transppaystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
$sql2 = "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_transporter` y WHERE $transppaystat AND x.`request_for`='Transporter' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ORDER BY x.`id` ASC";
$res = mysqli_query($con, $sql2);
if (mysqli_num_rows($res) > 0) {
$transp_total_amount = 0;
while ($row = mysqli_fetch_object($res)) {
$transp_total_amount += $row->payreq_amt;
}
}else{
$transp_total_amount = 0.00;
}
$transpayreqs = mysqli_num_rows($res);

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

$expsql = "SELECT x.* FROM `exp_payment_request` x,`exp_pyrq_payaprv_emp` z WHERE (x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6') AND z.`pyrq_amtid`=x.`amt_range_id` AND x.`nxt_aprvl_stage`=z.`pyrq_stage` AND z.`pyrq_empnm`='43' ORDER BY x.`id` DESC ";
$expres = mysqli_query($con, $expsql);
if (mysqli_num_rows($expres) > 0) {
$exp_total_amount = 0;
while ($exprow = mysqli_fetch_object($expres)) {
$exp_total_amount += $exprow->total_amount;
}
}else{
$exp_total_amount = 0.00;
}
$exppayreqs = mysqli_num_rows($expres);

?>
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
        $('#suplpeyreqtbl,#vendpeyreqtbl,#transpeyreqtbl,#gstpeyreqtbl,#cashwdpeyreqtbl,#collpeyreqtbl,#rentpeyreqtbl,#othrpeyreqtbl').DataTable({
        "pagingType": "simple_numbers"
        });
        /*$('#suplpeyreqtbl').DataTable({
	        "bPaginate": true,
	        "bFilter": false,
	        "bInfo": false
	    });*/
        /*$('#vendpeyreqtbl').DataTable({
	        "bPaginate": true,
	        "bFilter": false,
	        "bInfo": false,
					scrollY: 400,
					"scrollXInner": true
	    });*/
      })
    </script>

  <!-- <script>
		$(document).ready(function() {
	    $('#suplpeyreqtbl,#vendpeyreqtbl').DataTable({
					dom: 'lBfrtip',
	        "bPaginate": true,
	        "bFilter": false,
	        "bInfo": false,
					scrollY: 400,
					"scrollXInner": true
	    });
		});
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
              <h4 class="page-header">Pending Payment Requests Report</h4>
            </div>
            <h6 style="color: red;">Total no. of pending amount : &#x20B9; <?php echo $sup_total_amount+$ven_total_amount+$transp_total_amount+$gst_total_amount+$cash_total_amount+$collec_total_amount+$rent_total_amount+$othr_total_amount+$exp_total_amount; ?></h6>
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
													Supplier <span class="badge"><?php echo $splrpayreqs; ?></span></a>
													</li>
													<li>
													<a href="#Vendor" data-toggle="tab" onclick="PaymentRequest('Vendor');">
													Vendor <span class="badge"><?php echo $vndrpayreqs; ?></span></a>
													</li> 
													<li>
													<a href="#Transporter" data-toggle="tab" onclick="PaymentRequest('Transporter');">
													Transporter <span class="badge"><?php echo $transpayreqs; ?></span> </a>
													</li>
													<li>
													<a href="#GST" data-toggle="tab" onclick="PaymentRequest('GST');">
													GST <span class="badge"><?php echo $gstpayreqs; ?></span> </a>
													</li>
													<li>
													<a href="#Cashwithdraw" data-toggle="tab" onclick="PaymentRequest('Cashwithdraw');">
													Cash withdraw <span class="badge"><?php echo $wdpayreqs; ?></span></a>
													</li>
													<li>
													<a href="#Collection" data-toggle="tab" onclick="PaymentRequest('Collection');">
													Collection <span class="badge"><?php echo $cltnpayreqs; ?></span></a>
													</li>
													<li>
													<a href="#Rent" data-toggle="tab" onclick="PaymentRequest('Rent');">
													Rent <span class="badge"><?php echo $rentpayreqs; ?></span></a>
													</li>
													<li>
													<a href="#Others" data-toggle="tab" onclick="PaymentRequest('Others');">
													Others <span class="badge"><?php echo $othrpayreqs; ?></span></a>
													</li>
													<li>
													<a href="#Expense" data-toggle="tab" onclick="PaymentRequest('Expense');">
													Expense <span class="badge"><?php echo $exppayreqs; ?></span></a>
													</li>
												</ul>
                      </div>
                    </div>
                    <div class="panel-body">
                      <div class="tab-content">
                       	<div class="tab-pane fade in active" id="Supplier">
													<div class="table-responsive">
														<table id="suplpeyreqtbl" class="table table-striped table-hover table-bordered" width="100%">
															<?php 
	                           	if(isset($_GET['req_number'])){ 
							                	$reqno = $_GET['req_number']; 
							              	}
							              	if(isset($_GET['party_name'])){ 
							                	$partynm = $_GET['party_name']; 
							              	}
							              	if(isset($_GET['prjctnm'])){ 
							                	$prjctnm = $_GET['prjctnm']; 
							              	}
							              	if(isset($_GET['from_date'])){ 
							                	$from_date = $_GET['from_date']; 
							              	}
							              	if(isset($_GET['to_date'])){ 
							                	$to_date = $_GET['to_date']; 
							              	}
                              if(isset($_GET['hiddt'])){ 
                                $hiddt = $_GET['hiddt']; 
                              }
	                           ?>
															<?php if ($splrpayreqs > 0) { ?>
															<div class="row">
                							<form name="form" method="get" class="forms-sample">
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Request Form</label>
                                    <input type="date" name="from_date" id="from_date" class="form-control" value="<?php echo $from_date; ?>"placeholder="From Date" />
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Request To</label>
                                    <input type="date" name="to_date" id="to_date" class="form-control" value="<?php echo $to_date; ?>" placeholder="To Date" />
                                 </div>
                              </div>

                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Request Number</label>
                                    <input type="text" name="req_number" id="req_number" class="form-control" value="<?php echo $reqno; ?>" placeholder="Enter Request Number">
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
				                              $selected = ( $fthsplr->id==$_GET['party_name'] ? ' selected' : '' );
				                              echo '<option value="'.$fthsplr->id.'"'.$selected.'>'.$fthsplr->supplier_name.'</option>';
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
																				$selected = ( $fthpnm->id==$_GET['prjctnm'] ? ' selected' : '' );
																			echo '<option value="'.$fthpnm->id.'"'.$selected.'>'.$fthpnm->pname.'</option>';
																			}

																			?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6 mt-4">
                                 <input type="submit" name="search" id="search" value="Search" class="btn btn-info" /> 
                                 <input type="button" onclick="window.location='https://erpsurya.co.in/basic/finance/payment_request/pending_request.php';" value="Refresh" class="btn btn-info" /> 
                    						<input type="hidden" name="hiddt" value="1">
                              </div>
                						</form>
                           </div>
                           
                           <div class="col-md-12">
                						<form method="post" class="form-inline" action="mis_pages/downld_pending_payment_reprt.php?tab=<?php echo "Supplier" ?>&reqno=<?php echo $reqno ?>&partynm=<?php echo $partynm ?>&prjctnm=<?php echo $prjctnm ?>&from_date=<?php echo $from_date ?>&to_date=<?php echo $to_date ?>&hiddt=<?php echo $hiddt ?>">
                							<input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
		                      </form>
		                      <form method="post" class="form-inline" action="mis_pages/downld_pending_payment_reprt_xlxs.php?tab=<?php echo "Supplier" ?>&reqno=<?php echo $reqno ?>&partynm=<?php echo $partynm ?>&prjctnm=<?php echo $prjctnm ?>&from_date=<?php echo $from_date ?>&to_date=<?php echo $to_date ?>&hiddt=<?php echo $hiddt ?>"> 
		                        <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
		                      </form>
                           </div>
													<?php } ?>
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           	<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                    					<h6 style="color: red;">Total Record : <?php echo $splrpayreqs; ?></h6>
                    				</div>
                           	<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    					<h6 style="color: red;">Total Amount : &#x20B9; <?php echo $sup_total_amount; ?></h6>
                    				</div>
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
			                            <th>Approver</th>
			                            <th>Delay</th>
			                            <th>STG-2 APV DATE</th>
			                            <th>Approver</th>
			                            <th>Delay</th>
			                            <th>STG-3 APV DATE</th>
			                            <th>Approver</th>
			                            <th>Delay</th>
			                            <th>STG-4 APV DATE</th>
																	<th>Approver</th>
			                            <th>Delay</th>
			                            <th>STG-5 APV DATE</th>
																	<th>Approver</th>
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
				                            $whrcon .=" AND y.prjctnm='".$prjctnm."' ";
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
							                      $sql2 = "SELECT x.*,y.`prjctnm` FROM `fin_all_pay_request` x JOIN `fin_payment_request_supplier` y ON y.`payreq_id`=x.`pay_request_id`WHERE $paystat AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` Desc";
							                    }else{
							                    	if($_GET['hiddt']!=''){
							                      	$sql2 = "SELECT x.*,y.`prjctnm` FROM `fin_all_pay_request` x JOIN `fin_payment_request_supplier` y ON y.`payreq_id`=x.`pay_request_id` WHERE $paystat AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ".$whrcon." ORDER BY x.`id` Desc";
						                      	}else{
						                      		$sql2 = "SELECT x.*,y.`payreq_id`,y.`prjctnm` FROM `fin_all_pay_request` x JOIN `fin_payment_request_supplier` y ON y.`payreq_id`=x.`pay_request_id` WHERE $paystat AND x.`request_for`='Supplier' AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` Desc";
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
							                      	$getapprvdt = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid' AND  x.`id`='".$apprvidss[0]."'");
							                          $getmsg = mysqli_fetch_object($getapprvdt);
							                          $firstdt = $getmsg->created_on;
							                         echo $newdate = date('Y-m-d', strtotime($firstdt));
							                          ?>
						                      </td>
						                      <td><?php echo $getmsg->fullname; ?></td>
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
							                      	$getapprvdt = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid' AND  x.`id`='".$apprvidss[1]."'");
							                          $getmsg = mysqli_fetch_object($getapprvdt);
							                          $secdt = $getmsg->created_on;
							                         echo $newdate = date('Y-m-d', strtotime($secdt));
							                          ?>
						                      </td>
						                      <td><?php echo $getmsg->fullname; ?></td>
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
							                      	$getapprvdt = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid' AND  x.`id`='".$apprvidss[2]."'");
							                          $getmsg = mysqli_fetch_object($getapprvdt);
							                          $thirddt = $getmsg->created_on;
							                         echo $newdate = date('Y-m-d', strtotime($thirddt));
							                          ?>
						                      </td>
						                      <td><?php echo $getmsg->fullname; ?></td>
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
													
												</div>
												<!-------Cashwithdraw Payment request------->
												<div class="tab-pane fade" id="Cashwithdraw">  
													
												</div>
												<!-------Collection Payment request ------->
												<div class="tab-pane fade" id="Collection">  
													
												</div>
												<!-------Rent Payment request------->
												<div class="tab-pane fade" id="Rent">  
													
												</div>
												<!-------Others Payment request------->
												<div class="tab-pane fade" id="Others">  
													
												</div>
												<!-- Other payment request end -->
												<div class="tab-pane fade" id="Expense">  
													
												</div>
												<!-- Expense payment request end -->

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
							  $('#vendpeyreqtbl').DataTable({
				        "pagingType": "simple_numbers"
				        });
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
							  $('#transpeyreqtbl').DataTable({
				        "pagingType": "simple_numbers"
				        });
							}
					  });
					}
		    	if (tab_type == "GST") {
					  $.ajax({
							url:"mis_pages/gst_pend_payreq.php",
							data:{tab_type:tab_type},
							type:'GET',
							success:function(response) {
							  var resp = $.trim(response);
							  $("#GST").html(resp);
							  $('#gstpeyreqtbl').DataTable({
				        "pagingType": "simple_numbers"
				        });
							}
					  });
					}
		    	if (tab_type == "Cashwithdraw") {
					  $.ajax({
							url:"mis_pages/cashwithdraw_pend_payreq.php",
							data:{tab_type:tab_type},
							type:'GET',
							success:function(response) {
							  var resp = $.trim(response);
							  $("#Cashwithdraw").html(resp);
							  $('#cashwdpeyreqtbl').DataTable({
				        "pagingType": "simple_numbers"
				        });
							}
					  });
					}
		    	if (tab_type == "Collection") {
					  $.ajax({
							url:"mis_pages/collection_pend_payreq.php",
							data:{tab_type:tab_type},
							type:'GET',
							success:function(response) {
							  var resp = $.trim(response);
							  $("#Collection").html(resp);
							  $('#collpeyreqtbl').DataTable({
				        "pagingType": "simple_numbers"
				        });
							}
					  });
					}
		    	if (tab_type == "Rent") {
					  $.ajax({
							url:"mis_pages/rent_pend_payreq.php",
							data:{tab_type:tab_type},
							type:'GET',
							success:function(response) {
							  var resp = $.trim(response);
							  $("#Rent").html(resp);
							  $('#rentpeyreqtbl').DataTable({
				        "pagingType": "simple_numbers"
				        });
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
							  $('#othrpeyreqtbl').DataTable({
				        "pagingType": "simple_numbers"
				        });
							}
					  });
					}
          if (tab_type == "Expense") {
            $.ajax({
              url:"mis_pages/expense_pend_payreq.php",
              data:{tab_type:tab_type},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#Expense").html(resp);
                $('#exppeyreqtbl').DataTable({
                "pagingType": "simple_numbers"
                });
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
				function GetRentPaymentRequest() {
					var hiddt=$("#rent_hiddt").val();
					var from_date=$("#rent_from_date").val();
					var to_date=$("#rent_to_date").val();
					var req_number=$("#rent_req_number").val();
					$.ajax({
						url: "mis_pages/rent_pend_payreq.php",
						type: "GET",
						data: {action : "getrentfilterdata",from_date:from_date,to_date:to_date,hiddt:hiddt,req_number:req_number},
						success: function(res){
						  var resp = $.trim(res);
						  $("#Rent").html(resp);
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
        function GetExpPaymentRequest() {
          var req_number=$("#exp_req_number").val();
          var hiddt=$("#exp_hiddt").val();
          var prjctnm=$("#exp_prjctnm").val();
          var from_date=$("#exp_from_date").val();
          var to_date=$("#exp_to_date").val();
          $.ajax({
            url: "mis_pages/expense_pend_payreq.php",
            type: "GET",
            data: {action : "getexpfilterdata",req_number:req_number,prjctnm:prjctnm,from_date:from_date,to_date:to_date,hiddt:hiddt},
            success: function(res){
              var resp = $.trim(res);
              $("#Expense").html(resp);
            }
          });
        }

        function excelpdf(optn){
					var req_number=$("#reqno").val();
					var hiddt=$("#hiddt").val();
					var party_name=$("#partynm").val();
					var prjctnm=$("#vprjctnm").val();
					var from_date=$("#from_date").val();
					var to_date=$("#to_date").val();
          if(optn==1){
          	window.open("mis_pages/downld_vend_pending_payment_reprt.php?req_number=" +req_number + "&hiddt="+ hiddt+ "&prjctnm="+ prjctnm+"&party_name=" + party_name + "&from_date=" + from_date + "&to_date=" + to_date + "", '_blank');
            //$("#excelpdfrm").attr('action', 'mis_pages/downld_vend_pending_payment_reprt.php');
            $("#excelpdfrm").submit();
          }
          else if(optn==2){
          	window.open("mis_pages/downld_vend_pending_payment_reprt_xlxs.php?req_number=" +req_number + "&hiddt="+ hiddt+ "&prjctnm="+ prjctnm+"&party_name=" + party_name + "&from_date=" + from_date + "&to_date=" + to_date + "", '_blank');
            //$("#excelpdfrm").attr('action', 'mis_pages/downld_vend_pending_payment_reprt_xlxs.php');
            $("#excelpdfrm").submit();
          }
        }
        function transexcelpdf(optn){
        	var req_number=$("#reqno").val();
					var hiddt=$("#hiddt").val();
					var party_name=$("#partynm").val();
					var prjctnm=$("#prjctnm").val();
					var from_date=$("#from_date").val();
					var to_date=$("#to_date").val();
          if(optn==1){
          	window.open("mis_pages/downld_trans_pending_payment_reprt.php?req_number=" +req_number + "&hiddt="+ hiddt+ "&prjctnm="+ prjctnm+"&party_name=" + party_name + "&from_date=" + from_date + "&to_date=" + to_date + "", '_blank');
            //$("#transexcelpdfrm").attr('action', 'mis_pages/downld_trans_pending_payment_reprt.php');
            $("#transexcelpdfrm").submit();
          }
          else if(optn==2){
          	window.open("mis_pages/downld_trans_pending_payment_reprt_xlxs.php?req_number=" +req_number + "&hiddt="+ hiddt+ "&prjctnm="+ prjctnm+"&party_name=" + party_name + "&from_date=" + from_date + "&to_date=" + to_date + "", '_blank');
            //$("#transexcelpdfrm").attr('action', 'mis_pages/downld_trans_pending_payment_reprt_xlxs.php');
            $("#transexcelpdfrm").submit();
          }
        }
        function othrexcelpdf(optn){
          var req_number=$("#reqno").val();
          var hiddt=$("#hiddt").val();
          var party_name=$("#partynm").val();
          var prjctnm=$("#oprjctnm").val();
          var from_date=$("#from_date").val();
          var to_date=$("#to_date").val();
          if(optn==1){
            window.open("mis_pages/downld_othrs_pending_payment_reprt.php?req_number=" +req_number + "&hiddt="+ hiddt+ "&prjctnm="+ prjctnm+"&party_name=" + party_name + "&from_date=" + from_date + "&to_date=" + to_date + "", '_blank');
            //$("#othrexcelpdfrm").attr('action', 'mis_pages/downld_othrs_pending_payment_reprt.php');
            $("#othrexcelpdfrm").submit();
          }
          else if(optn==2){
            window.open("mis_pages/downld_othrs_pending_payment_reprt_xlxs.php?req_number=" +req_number + "&hiddt="+ hiddt+ "&prjctnm="+ prjctnm+"&party_name=" + party_name + "&from_date=" + from_date + "&to_date=" + to_date + "", '_blank');
            //$("#othrexcelpdfrm").attr('action', 'mis_pages/downld_othrs_pending_payment_reprt_xlxs.php');
            $("#othrexcelpdfrm").submit();
          }
        }
        function expexcelpdf(optn){
        	var req_number=$("#reqno").val();
					var hiddt=$("#hiddt").val();
					var party_name=$("#partynm").val();
					var prjctnm=$("#oprjctnm").val();
					var from_date=$("#from_date").val();
					var to_date=$("#to_date").val();
          if(optn==1){
          	window.open("mis_pages/downld_exp_pending_payment_reprt.php?req_number=" +req_number + "&hiddt="+ hiddt+ "&prjctnm="+ prjctnm+ "&from_date=" + from_date + "&to_date=" + to_date + "", '_blank');
            $("#expexcelpdfrm").submit();
          }
          else if(optn==2){
          	window.open("mis_pages/downld_exp_pending_payment_reprt_xlxs.php?req_number=" +req_number + "&hiddt="+ hiddt+ "&prjctnm="+ prjctnm+ "&from_date=" + from_date + "&to_date=" + to_date + "", '_blank');
            $("#expexcelpdfrm").submit();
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