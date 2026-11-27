<?php 
	require_once('../auth.php');
	require_once('../config.php');
	require_once('function.php');
	include "dbFunctions.php";
	$db = new Dbfunctions($con);
	$empid = $_SESSION['ERP_SESS_ID'];
?>

<!DOCTYPE html>
<html lang="en">
  	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Vendor Invoice List : Suryam Group</title>
		<link href="../css/bootstrap.min.css" rel="stylesheet">
		<link href="../css/metisMenu.min.css" rel="stylesheet">
		<link href="../css/timeline.css" rel="stylesheet">
		<link href="../css/morris.css" rel="stylesheet">
		<link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
		<script src="../js/jquery.min.js"></script>
		<script src="../js/bootstrap.min.js"></script>
		<link rel="shortcut icon" href="images/favicon.png" />
		<script src="../js/clock.js" type="text/javascript"></script>
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
		<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
		<link href="../css/startmin.css" rel="stylesheet">
		<script>
			$(document).ready(function() { 
				startclock();
			});
		</script>
	</head>
  	<body>
		<div id="wrapper">
			<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
				<?php require_once('../header.php'); // include Header Portion ?>
				<?php require_once('../menu.php'); // include Menu Portion ?>
			</nav>
      		<div id="page-wrapper">
				<div class="row">
					<div class="col-lg-10">
						<h4 class="page-header">Vendor Invoice List</h4>
					</div>
					
					<div class="col-lg-2" style="padding-top:40px;" align="right">
						<a href="invoice_excel.php" target="_blank" class="btn btn-success btn-xs">Export</a>
					</div>
				</div>
        		<div class="row">
					<div class="col-lg-12">
						<div class="panel panel-default">
							<div class="panel-body">
									<table id='proid' class="table table-bordered table-hover" width="100%">
										<thead> 
										<tr class="active"> 
											<th style="text-align:center;">S/N</th>
											<th style="text-align:center;">Invoice No.</th>  
											<th style="text-align:center;">Invoice Date</th>  
											<th style="text-align:center;">Vendor</th>
											<th style="text-align:center;">Project</th>
											<th style="text-align:center;">Job Order</th>
											<th style="text-align:center;">Status</th>
										</tr> 
										</thead> 

										<tbody>
											<?php 
											$vendqry=$db->getRecordsfromDatabase("*","fin_voucher","","","");
											$invcnt=$vendqry->num_rows;
											if($invcnt>0){
												$cnt = 1;
										    	while($fetchp=$vendqry->fetch_object()){
													$cdt = $fetchp->cdt;
													$userdt = $fetchp->userdt;
													$invno = $fetchp->invno;
													$cinvno = $fetchp->cinvno;
													$is_cancel = $fetchp->is_cancel;
													$vendornm = $fetchp->vendornm;
													$projnm = $fetchp->projnm;
													$joborder = $fetchp->joborder;
													$status = $fetchp->chkstat;
													$uniqid = $fetchp->uniqid;

													if($is_cancel==1){
														$invno=$cinvno;
														$stname="Cancelled";
														$ststyle="style='color:red';";
													}else if($status==1){
														$stname="Invoice Processed";
														$ststyle="style='color:orange';";
													}else if($status==2){
														$stname="Commercial Passed";
														$ststyle="style='color:lawngreen';";
													}else if($status==3){
														$stname="Finance Processed";
														$ststyle="style='color:green';";
													}else if($status==4){
														$stname="Re Check Request";
														$ststyle="style='color:red';";									    			
													}

													$cdt = date('d-m-Y',strtotime($cdt));
													$userdt = date('d-m-Y',strtotime($userdt));
													$projnm=$db->shownamefromidAlt("pname","prj_project","id=$projnm");
													$vendor=$db->shownamefromidAlt("vendor_name","prj_vendor","id=$vendornm");
													$jon=$db->shownamefromidAlt("jon","prj_joborder_req","id=$joborder");
													?>
													<tr> 
														<td style="text-align:center;"><?php echo $cnt; ?></td> 
														<td style="text-align:center;"><?php echo $invno; ?></td>
														<td style="text-align:center;"><?php echo $userdt; ?></td>
														<td style="text-align:center;"><?php echo $vendor; ?></td>
														<td style="text-align:center;"><?php echo $projnm; ?></td>
														<td style="text-align:center;"><?php echo $jon; ?></td>
														<td style="text-align:center;"><strong <?=$ststyle?>><?=$stname?></strong></td>
													</tr> 
													<?php 
													$cnt++;
												}
											}else{ ?>
												<tr>
													<td colspan="7" align="center"><strong style="color:red;">! No Record Found !</strong></td>
												</tr>
											<?php } ?>
										</tbody>
									</table>
							</div>
              			</div>		  	
            		</div>
          		</div>
        		<?php require_once('../footer.php'); ?>
        	</div>
        </div>
    	<script src="../js/metisMenu.min.js"></script>
    	<script src="../js/startmin.js"></script>
		<script type="text/javascript">
			$(document).ready(function() {
				$('#proid').DataTable();		 
			});
		</script>
  
  	</body>
</html>
