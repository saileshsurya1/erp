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
		<title>Supplier Invoice List : Suryam Group</title>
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
						<h4 class="page-header">Supplier Invoice List</h4>
					</div>
					
					<div class="col-lg-2" style="padding-top:40px;" align="right">
						<a href="supp_invoice_excel.php" target="_blank" class="btn btn-success btn-xs">Export</a>
					</div>
				</div>
        		<div class="row">
					<div class="col-lg-12">
						<div class="panel panel-default">
							<div class="panel-body">
									<table id='proid' class="table table-bordered table-hover" width="100%">
										<thead> 
										<tr class="active"> 
											<th width="5%">Sl. No.</th>
											<th width="10%">Invoice No</th>
											<th width="10%">Invoice Date</th>
											<th width="15%">Supplier Name</th>
											<th width="10%">PO No.</th>
											<th width="10%">Status</th>
											<!-- <th width="10%">Initial</th>
											<th width="10%">Commercial</th>
											<th width="10%">Finance</th> -->
										</tr> 
										</thead> 

										<tbody>
											<?php 
											$vendqry=$db->getRecordsfromDatabase("x.id,x.inv_no,z.`supplier_name`,a.`invc_dte`,a.`dispatch_date`,x.status,x.is_cancel","`prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_po_order` b","x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`inv_no` = a.`inv_no` AND a.`ref_unq_id`= b.`unique_id` AND x.`is_supplier_assign`='0' GROUP BY x.`id` UNION SELECT v.id, t.challan_no, u.supplier_name, t.challan_dt, t.dispatch_dt, t.status, '0' AS is_cancel FROM `fin_inv_proc_supplier` t, `prj_supplier` u, `prj_mrn` v WHERE t.`suplr_id` = u.`id` AND v.inv_no=t.challan_no","","");
											$invcnt=$vendqry->num_rows;
											if($invcnt>0){
												$i=1;
												//$myip=$_SERVER['REMOTE_ADDR'];
										    	while($fet=$vendqry->fetch_object()){
													$idm = $fet->id;
													$supplier_name = $fet->supplier_name;
													$challan_no = $fet->inv_no;
													$challan_dt = $fet->invc_dte;
													$dispatch_dt = $fet->dispatch_date;
													$is_cancel = $fet->is_cancel;
													$status = $fet->status;
													//$unique_id = $fet->unique_id;
													//$mrn_dte = $fet->mrn_dte;
													if($is_cancel==1){
														$invno=$challan_no;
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
													}/*else if($status==4){
														$stname="Re Check Request";
														$ststyle="style='color:red';";									    			
													}*/

													$results = mysqli_query($con,"SELECT x.po_no FROM prj_po_order x,prj_mrn y,prj_dispatch z WHERE y.inv_no=z.inv_no AND z.ref_unq_id = x.unique_id AND y.id='$idm'") or die(mysqli_error($con)) ; 
													while($fet=mysqli_fetch_object($results))
													{
													$pos_no = $fet->po_no;
													}

													?>
													<tr> 
														<td style="text-align:center;"><?php echo $i; ?></td> 
														<td style="text-align:center;"><?php echo $challan_no; ?></td>
														<td style="text-align:center;"><?php echo $challan_dt; ?></td>
														<td style="text-align:center;"><?php echo $supplier_name; ?></td>
														<td style="text-align:center;"><?php echo $pos_no; ?></td>
														<td style="text-align:center;"><strong <?=$ststyle?>><?=$stname?></strong></td>
														<!-- <td style="text-align:center;"><?php echo $projnm; ?></td>
														<td style="text-align:center;"><?php echo $jon; ?></td>
														<td style="text-align:center;"><strong <?=$ststyle?>><?=$stname?></strong></td> -->
													</tr> 
													<?php 
													$i++;
												}
											}else{ ?>
												<tr>
													<td colspan="6" align="center"><strong style="color:red;">! No Record Found !</strong></td>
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
