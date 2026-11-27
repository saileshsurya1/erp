<?php
error_reporting(0);
require_once('../../auth.php');
require_once('../../config.php');
require_once("../../tender/mpdf/mpdf.php");

?>
<?php
// All Activity Details || Santosh
include_once("../../erp_reports/all_activity/function.php");
$module          = "Expense";
$sub_module      = "Expense Report";
$sub_sub_module  = "Supplier Statement";
$sub_sub_module2 = "Supplier Bill Entry Statement";
$sts_dtls        = "PDF Data";
$module_dtls     = "expense/panel/lclsplrstmt.php";
$ip_address      = $_SERVER['REMOTE_ADDR'];
$sessionid       = $_SESSION['ERP_SESS_ID'];
storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
// End 

$mpdf = $mpdf = new mPDF(
	'c',    // mode - default ''
	'',    // format - A4, for example, default ''
	0,     // font size - default 0
	'',    // default font family
	15,    // margin_left
	15,    // margin right
	16,    // margin top
	16,    // margin bottom
	9,     // margin header
	9,     // margin footer
	'P'
);  // L - landscape, P - portrait

// Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    Supplier Bill Entry Statement
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');
ob_start();
?>

<html lang="en">

<head>
	<style>
		table {
			margin-left: auto;
			margin-right: auto;
			font-size: 16px;
			font-weight: 300;
			height: 100%;
			table-layout: fixed;
		}



		/* tr:nth-child(even) {
            background-color: #D3D3D3;
        } */
	</style>

</head>
<!-- <body onload="window.print();"> -->

<body>
	<div class="panel-body">

		<div class="table-responsive">

			<div class="row">
				<div class="col-lg-12">
					<div class="panel-body">
						<?php if (isset($_GET['orgns'])) {
							$orgns = $_GET['orgns'];
							$ecsql = mysqli_query($con, "select organisation from `prj_organisation` where id ='$orgns'");
							$sbtpnmdta = mysqli_fetch_object($ecsql);
							$sbtpnmdta = $sbtpnmdta->organisation;
							echo "<h4>For Organisation : $sbtpnmdta</h4>";
						} ?>
						<?php
						if (isset($_GET['fdt']) && isset($_GET['tdt'])) {
							$fdt = $_GET['fdt'];
							$tdt = $_GET['tdt'];
							echo "<h4>From dated .$fdt.to .$tdt</h4>";
						}
						?>

					</div>
				</div>
				<div class="col-lg-12 col-md-12">
					<div class="table-responsive">
						<table class="table" id="tm_table">
							<thead>
								<tr class="info text-center">
									<th>SL.NO.</th>
									<th>Particular</th>
									<th>Amount</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 1;
								$totalcredit = 0;
								$totalopening = 0;
								$totalclosing = 0;
								$totaldebit = 0;
								$whr = "";
								// $fromdate=$_GET['fdt'];
								// echo $fromdate;exit;

								if (isset($_GET['fdt']) && isset($_GET['tdt'])) {
									$fdt = $_GET['fdt'];
									$tdt = $_GET['tdt'];
									$newdate = strtotime('+1 day', strtotime($tdt));
									$ndt = date('Y-m-j', $newdate);
									$whr .= "AND x.`rcdentrydate` >= '" . $fdt . "' AND x.`rcdentrydate` <= '" . $tdt . "' ";
								}
								if (isset($_GET['headname'])) {
									$headname = $_GET['headname'];
									$headsql = mysqli_query($con, "SELECT x.`suplr_comp_nm`, y.`companynm`, SUM(x.`total_amount`) AS amount  FROM `exp_suplr_bill_entry` x , `fin_local_supplier` y   WHERE  y.`id`=x.`suplr_comp_nm` AND x.`orgid`='$orgns'AND " . $whr . " y.`companynm` like '%$headname%' GROUP BY x.`suplr_comp_nm` order by x.id asc ");
								} else {
									$headsql = mysqli_query($con, "SELECT x.`suplr_comp_nm`, y.`companynm`, SUM(x.`total_amount`) AS amount  FROM `exp_suplr_bill_entry` x , `fin_local_supplier` y  WHERE  y.`id`=x.`suplr_comp_nm` AND x.`orgid`='$orgns' " . $whr . " GROUP BY x.`suplr_comp_nm` order by x.id asc");
								}
								//echo"<pre>"; print_r($result); exit;
								// while($row = mysqli_fetch_array($headsql))
								// {
								// print_r($row);exit;
								// } 
								$rows = mysqli_num_rows($headsql);
								$totalamount = 0;
								if ($rows > 0) {
									while ($data = mysqli_fetch_object($headsql)) {

								?>
										<tr class="text-center">
											<td width="px | %">
												<?php echo $i . "<br>";
												$i++; ?>
											</td>
											<td>
												<?php echo $data->companynm; ?>

											</td>
											<td>
												<?php echo "$data->amount";
												$amount = $data->amount;
												$totalamount = $totalamount + $amount;
												?>
											</td>
										</tr>
									<?php     }   ?>
									<tr>
										<td colspan="2" align="center">Total</td>
										<td> <?php echo $totalamount; ?></td>
									</tr>
								<?php    } else { ?>
									<tr>
										<td colspan="8" style="text-align: center;"> no records found ...</td>
									</tr>
								<?php	} ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	</div>
</body>

</html>
<?php
$content = ob_get_contents();
ob_end_clean();

//call watermark content aand image
$mpdf->SetWatermarkText('Surya International');
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;
$mpdf->WriteHTML($content);



//save the file put which location you need folder/filname
$mpdf->Output("Supplier_bill_entry_statement_live" . date("Y-m-d") . ".pdf", 'D');
//out put in browser below output function
$mpdf->Output();


?>