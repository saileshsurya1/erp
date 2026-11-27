<?php 
//======================================================================================
# Module Name: resco Module
# Page Name: unit_wise_report.php
# About Page: This page is used for Functionalities of unit wise Reports.
# Creation By: puja verma
# Creation Date: 2023-04-15
# Modification By: 
# Modification Date: 
# Linked Page(s): unit_wise_reportfiltr.php, dbFunctions.php, etc
# Database Tables: resco_bill_unitvalu_invice, resco_unitbill, fin_customers, fin_opening_balance etc
//======================================================================================

require_once('../../auth.php');
require_once('../../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);

$firdt = date('d-m-Y');
$firdts = date('01-m-Y', strtotime($firdt));
$fdts = date('Y-m-01');
$tdts = date('Y-m-d');

$ledgrres=mysqli_query($con,"SELECT * FROM (
		(SELECT 12 AS usertype, 1 AS type, a.id, b.id AS userid, b.unitname AS username, a.client_id, d.companynm AS client_nm, a.bil_invicnumbr AS invoice_no, NULL AS cr, a.total_value_amnt AS dr, a.bill_dat AS createddate, NULL AS invtype, NULL AS particulars FROM resco_bill_unitvalu_invice a 
			LEFT JOIN `resco_unitbill` b ON a.grupbmsid=b.id 
			LEFT JOIN `prj_project` prj ON (a.p_id=prj.id AND prj.ptype='RESCO') 
			LEFT JOIN `prj_organisation` org ON prj.ptype_org=org.id 
			LEFT JOIN `fin_customers` d ON d.id=a.client_id WHERE a.apval_status='1')
		UNION ALL
        (SELECT 12 AS usertype, 5 AS type, a.id, c.unit AS userid, d.unitname AS username,b.nm, f.companynm AS client_nm, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ AS invtype, b.nm AS particulars FROM adjustment_entry a 
        RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id
        LEFT JOIN fin_customers f ON b.nm=f.id  
        LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id
        LEFT JOIN resco_unitbill d ON c.unit=d.id
        WHERE a.status=1  AND b.dc_typ=2 AND c.inv_typ=12 AND c.dc_typ=1 AND c.trans_for=2)
        UNION ALL
        (SELECT 12 AS usertype, 5 AS type, a.id, c.unit AS userid, d.unitname AS username,b.nm, f.companynm AS client_nm, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ AS invtype, b.nm AS particulars FROM adjustment_entry a 
        RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id
        LEFT JOIN fin_customers f ON b.nm=f.id  
        LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id
        LEFT JOIN resco_unitbill d ON c.unit=d.id
        WHERE a.status=1  AND b.dc_typ=1 AND c.inv_typ=12 AND c.dc_typ=2 AND c.trans_for=2)
		UNION ALL
        
	    (SELECT 12 AS usertype, 6 AS type, a.id, d.id AS userid, d.unitname AS username,b.clientnm, f.companynm AS client_nm, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a 
	    INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id 
	    INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
	    LEFT JOIN resco_bill_unitvalu_invice e ON (b.clientnm=e.client_id AND b.unit_nmid=e.grupbmsid)
	    LEFT JOIN resco_unitbill d ON e.grupbmsid=d.id
	    LEFT JOIN `fin_customers` f ON b.clientnm=f.id
	    WHERE a.pay_approval_stat='2' AND d.id!='NULL' AND a.trnsc_type='Credit' AND b.debtor_typ='12' AND b.transaction_for='RESCO')
	    UNION ALL
	    (SELECT 12 AS usertype, 6 AS type, a.id, d.id AS userid, d.unitname AS username,b.clientnm, f.companynm AS client_nm, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a 
	    INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id 
	    INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
	    LEFT JOIN resco_bill_unitvalu_invice e ON (b.clientnm=e.client_id AND b.unit_nmid=e.grupbmsid) 
	    LEFT JOIN resco_unitbill d ON e.grupbmsid=d.id
	    LEFT JOIN `fin_customers` f ON b.clientnm=f.id
	    WHERE a.pay_approval_stat='2' AND d.id!='NULL' AND a.trnsc_type='Debit' AND b.debtor_typ='12' AND b.transaction_for='RESCO')
	    UNION ALL
	    (SELECT 12 AS usertype, 6 AS type, a.id, d.id AS userid, d.unitname AS username,b.particlr, f.companynm AS client_nm, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a 
	    INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id 
	    INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
	    LEFT JOIN resco_bill_unitvalu_invice e ON (b.particlr=e.client_id AND b.unitnm_id=e.grupbmsid)
	    LEFT JOIN resco_unitbill d ON e.grupbmsid=d.id
	    LEFT JOIN `fin_customers` f ON b.particlr=f.id
	    WHERE a.pay_approval_stat='2' AND d.id!='NULL' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=12 AND b.transctn_for_othr='RESCO')
    	UNION ALL
	    (SELECT 12 AS usertype, 6 AS type, a.id, d.id AS userid, d.unitname AS username,b.particlr, f.companynm AS client_nm, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a 
	    INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id 
	    INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
	    LEFT JOIN resco_bill_unitvalu_invice e ON (b.particlr=e.client_id AND b.unitnm_id=e.grupbmsid)
	    LEFT JOIN resco_unitbill d ON e.grupbmsid=d.id
	    LEFT JOIN `fin_customers` f ON b.particlr=f.id
	    WHERE a.pay_approval_stat='2' AND d.id!='NULL' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=12 AND b.transctn_for_othr='RESCO')
    	UNION ALL
    	(SELECT 12 AS usertype, 7 AS type, a.id, a.seltypname AS userid, d.unitname AS username, NULL AS client_id, NULL AS client_nm, 'Opening Balance' AS invoice_no,
    		CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,
    		CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr,
    		a.opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM resco_opening_balance a LEFT JOIN resco_unitbill d ON d.id=a.seltypname WHERE a.status='1' AND a.opnbalfor=12 AND a.opnbal_date>='$fdts' )
	) results ORDER BY username ASC");

   

  
	$credcnt = mysqli_num_rows($ledgrres);
	//exit();
	//echo 2121212;
	$finreport=array();
	$users=array();
	while($ledgrrec=mysqli_fetch_assoc($ledgrres)){
		//echo $ledgrrec['userid'];
		//exit();
		
		$usertype=$ledgrrec['usertype'];
		//$type=$ledgrrec['type'];
		$userid=$ledgrrec['userid'];
		$finreport[$usertype][$userid][]=$ledgrrec;
		$users[$userid]=$ledgrrec['username'];
	}
	//echo"<br><pre>";print_r($finreport);echo"</pre>";exit();
?>

<!DOCTYPE html>
<html lang="en">
	<head>
	    <meta charset="utf-8">
	    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	    <meta name="viewport" content="width=device-width, initial-scale=1">

	    <title>Unit Wise Report : Suryam Group</title>
	    
	    <!-- Bootstrap Core CSS -->
		<link href="../../css/bootstrap.min.css" rel="stylesheet">
	    <!-- MetisMenu CSS -->
	    <link href="../../css/metisMenu.min.css" rel="stylesheet"> 
		<link href="../../css/custom-menu.css" rel="stylesheet">
	    <!-- Timeline CSS -->
	    <link href="../../css/timeline.css" rel="stylesheet"> 
	    <!-- Morris Charts CSS -->
			<link href="../../css/morris.css" rel="stylesheet">
	    <!-- Custom Fonts -->
	  	<link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css"> 


	    <!-- jQuery -->
	    <script src="../../js/jquery.min.js"></script>
	    <!-- Bootstrap Core JavaScript -->
	    <script src="../../js/bootstrap.min.js"></script>
		<link rel="shortcut icon" href="../../images/favicon.png" />

	    <!--Clock-->
	    <script src="../../js/clock.js" type="text/javascript"></script> 
	    <!--//Clock-->
		<!-- jQuery -->

	    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

	    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
		<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
		
		<!-- Custom CSS -->
	     <link href="../../css/startmin.css" rel="stylesheet">

	    <!-- date picker -->
	    <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
	    <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
	    <!-- date picker -->

	    <!-- select2 -->
	    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
	    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	    <!-- select2 -->

	    <style type="text/css">
	    	ul.nav-justified>li{border: 1px solid #a4c1da;border-collapse: collapse;}
	    	ul.nav-justified>li.active{border: 1px solid #a4c1da;border-collapse: collapse;background-color: #c4e4ff;}
	    	ul.nav-justified>li.active>a{border: none !important;background-color: #c4e4ff;}
	    	.nav-tabs.nav-justified>li>a{border: none;}
	    	.nav>li>a:focus, .nav>li>a:hover, .nav>li.active>a:focus, .nav>li.active>a:hover {
	    	    text-decoration: none;
	    	    background-color: #c4e4ff;
	    	}

	    	.nav-tabs.nav-justified>li>a {
	    	    border-radius: 0px 0px 0 0;
	    	}
	    	.alright{text-align: right;}

	    	body{font-size: 12px;}

	    	.dtt2 {
    	      	z-index: 1600 !important; /* has to be larger than 1050 */
    	    }

    	    input, select {
    	        color: dimgray;
    	    }
    	    .pb-0 {
			    padding-bottom: 0!important;
			}
			.mt-1 {
				margin-top: 4px!important;
			}
			.mb-1 {
			    margin-bottom: 4px!important;
			}
			.m-1 {
			   margin: 4px!important;
			}

			#showledgerstmtdiv{

    	    	max-height:500px;overflow:scroll;

    	    }
			/*========Loader===========*/

		    #loader {

				background-image: url("imageall/loader2.gif");

				width: 40%;

	    		height: 400px;

				left: 22%;

			    top: 10%;

		        position: fixed;

			    z-index: 1110;

		    }

		    #pageoverlay {

				background: none repeat scroll 0 0 black;

				position: fixed;

				display: block;

				opacity: 0.8;

				z-index: 1101;

				left: 0;

				top: 0;

				height: 100%;

				width: 100%;

		    }

	        /*========Loader===========*/
	    </style>
	</head>
	<body>
		<?php //include("../../includes/loader.php"); ?>
	    <div id="wrapper">
	      <!-- Navigation -->
	     <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
			<?php require_once('../../header.php'); // include Header Portion ?>         
			<?php require_once('../../menu.php'); // include Menu Portion ?>
	      </nav>

	      <div id="page-wrapper">
	      	<section class="top-sec">
				<div class="row">
					<div class="col-lg-12 col-md-12" id="reportheading">
						<h4 class="page-header alert-success p-3">Unit Wise Report</h4>
					</div>
				</div>
		        <div class="row">
					<div class="col-lg-12 col-md-12">
						<div class="panel panel-default">
							<div class="panel-heading pb-0">
								<div class="row">
									<div class="col-lg-4">
										<div class="col-lg-6">
											<div class="form-group">
												<input type="text" name="fdts" id="fdts" value="<?php echo $firdts; ?>" class="form-control dtt" readonly>
											</div>
										</div>
										<div class="col-lg-6">
											<div class="form-group">
												<input type="text" name="tdts" id="tdts" value="<?php echo $firdt; ?>" class="form-control dtt" readonly>
											</div>
										</div>
									</div>
									<div class="col-lg-4">
										<div class="form-group">
											<select name="org" id="org" class="form-control select2" onchange="getcname(this.value)">
												<option value="1000">All Organisation</option>
												<?php 
												$sqll = mysqli_query($con,"select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
												while($rr = mysqli_fetch_object($sqll)){
													$ids = $rr->id;
													$organisation = $rr->organisation;
													?><option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option><?php	
												} ?>
											</select>
											<input type="hidden" name="us_type" id="us_type" value="12">
											<input type="hidden" name="cstmrtype" id="cstmrtype" value="">
										</div>
									</div>
									<div class="col-lg-4" id="downloadiv">
										<!-- <div class="col-lg-3" style="padding-left: 0px;">
											<select name="cstmrtype" id="cstmrtype" class="form-control">
												<option value="">Select Type</option>
												<option value="Individual">Individual</option>
												<option value="Business">Business</option>
											</select>
										</div> -->
										<div class="col-lg-6" id="custoptions">
											<div class="form-group">
												<select name="custid" id="custid" class="form-control select2" onchange="supl(this.value)">
													<option value="">All Units</option>
													<?php 
													foreach($users as $uid => $uname)
													{   
														?>
														<option value="<?=$uid?>"><?=$uname?></option>
														<?php 
													}   ?>
												</select>
												<!-- <script type="text/javascript">
													$('.select2').select2();
												</script> -->
											</div>
										</div>
										<form method="POST" id="excelpdfrm">
											<input type="hidden" name="action" id="axntype" value="allist_ledgr">
											<input type="hidden" id="organisation_id" name="organisation_id" value="">
											<input type="hidden" id="frm_date" name="frm_date" value="">
											<input type="hidden" id="t_date" name="t_date" value="">
											<input type="hidden" id="c_type" name="c_type" value="">
											<input type="hidden" id="c_id" name="c_id" value="">
										</form>
										<!-- <div class="col-lg-5" id="printsection">
											<div class="col-lg-4" align="right">
												<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf(1)">PDF</button>
											</div>
											<div class="col-lg-4" align="right">
												<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf(2)">Excel</button>
											</div>
											<div class="col-lg-4" align="right">
												<button onclick="printlist('custlist4ledgerdiv','Manufacture Debtors Finance Report')" class="btn btn-primary" style="font-weight:600">Print</button>
											</div>
										</div> -->
										<div id="printsection">
											<div class="buttons-group float-right">
					                           <button type="submit" class="btn btn-primary m-1" onclick="excelpdf(1)">PDF</button>
					                           <button type="submit" class="btn btn-warning m-1" onclick="excelpdf(2)">Excel</button>
					                           <button onclick="printlist('custlist4ledgerdiv','Manufacture Debtors Finance Report')" class="btn btn-primary m-1">Print</button>
				                            </div>
										</div>
									</div>	
								</div>
							</div>

							<div class="panel-body">
								<div id="suppdtls">
									<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
										<!-- <form id="cfr_frm" method="POST">
											<input type="hidden" id="from_date" name="from_date" value="<?=$fdts?>">
											<input type="hidden" id="to_date" name="to_date" value="<?=$tdts?>">
											<input type="hidden" id="orgns" name="orgns" value="<?=$orgns?>">
											<input type="hidden" id="cust_id" name="cust_id">
										</form>

										<form method="POST" id="excelpdfrm2">
											<input type="hidden" name="action" value="userledgstmt">
											<input type="hidden" id="us_type" name="us_type" value="<?=$us_type?>">
											<input type="hidden" id="organisation_id2" name="organisation_id" value="">
											<input type="hidden" id="frm_date2" name="frm_date" value="">
											<input type="hidden" id="t_date2" name="t_date" value="">
											<input type="hidden" id="c_id2" name="c_id" value="">
										</form> -->

										<script type="text/javascript">//$('#mdfr').DataTable();</script>
										<table class="table table-hover table-bordered" id="mdfr" width="100%">
										    <thead>
										    	<tr>
										    	    <td colspan="3" align="center">
										    	        <strong>Period : </strong><?=$firdts?> to <?=$firdt?>
										    	    </td>
										    	    <td colspan="4" align="center">
										    	        <strong>Organisation : </strong>All
										    	    </td>
										    	</tr>
												<tr class="info">
													<th>S/N</th>
													<th>Unit Name</th>
													<th>Client Name</th>
													<th style="text-align: right;">Opening Balance</th>
													<th style="text-align: right;">Total Debit</th>
													<th style="text-align: right;">Total Credit</th>
													<th style="text-align: right;">Closing Balance</th>
												</tr>
										    </thead>
										    <tbody>
												<?php
												//=========common report==========
													$sl=0;
													$all_obamnt=0;
													$all_dramnt=0;
													$all_cramnt=0;
													$all_cbamnt=0;
													foreach ($finreport as $usrtyp => $usrtypdtl) {
														foreach ($usrtypdtl as $usrid => $usrdtl) {
															//print_r($usrid);
															$sl++;
															$tot_cr=0;
															$tot_db=0;
															if($orgns==1000){
																$opnbalamt=$db->shownamefromidAlt("opnbalamt","resco_opening_balance","seltypname=$usrid AND opnbalfor=12 AND opnbal_date<'$fdts'");
															}else{
																$opnbalamt=$db->shownamefromidAlt("opnbalamt","resco_opening_balance","seltypname=$usrid AND opnbalfor=12 AND orgnsn=$orgns AND opnbal_date<'$fdts'");
															}
                                                            $opnbalamt=$db->shownamefromidAlt("opnbalamt","resco_opening_balance","seltypname=$usrid AND opnbalfor=12 AND opnbal_date<'$fdts'");
															if($opnbalamt=="")$opnbalamt=0;
															$opening_balamnt=$opnbalamt;
															foreach ($usrdtl as $usrrec) {
																//echo"<br>usrdtl=".$usrrec['id'];

																//==========conditions============
																	$ledg=$usrrec;
																	$adjid=$ledg['id'];
																	$userid=$ledg['userid'];
																	$usrnm=$ledg['username'];
																	$type=$ledg['type'];
																	if($type==1)$client_nm=$ledg['client_nm'];

																	$dr=$ledg['dr'];
																	$cr=$ledg['cr'];
																	
																	//=============from to date specific============
																		if(strtotime($ledg['createddate'])>=strtotime($fdts) && strtotime($ledg['createddate'])<=strtotime($tdts)){
																			$tot_db+=$dr;
																			$tot_cr+=$cr;
																		}
																		else if(strtotime($ledg['createddate'])<strtotime($fdts)){
																			$ledg['bal']=$opening_balamnt+$cr-$dr;
																			$opening_balamnt=$ledg['bal'];
																		}
																	//=============from to date specific============
																	unset($ledg);
																//==========conditions============
															}

															$closing_balance=$opening_balamnt+$tot_cr-$tot_db;

															//$finsummary[$usrtyp][$usrid]['username']=$usrnm;
															//$finsummary[$usrtyp][$usrid]['gstin']=$gstin;
															$all_obamnt+=$opening_balamnt;
															$all_dramnt+=$tot_db;
															$all_cramnt+=$tot_cr;
															$all_cbamnt+=$closing_balance;
															//$finsummary[$usrtyp][$usrid]['createddate']=$createddate;
															$opening_balamnt=number_format((float)$opening_balamnt, 2, '.', '');
															$tot_db=number_format((float)$tot_db, 2, '.', '');
															$tot_cr=number_format((float)$tot_cr, 2, '.', '');
															$closing_balance=number_format((float)$closing_balance, 2, '.', '');
															?>
															<tr>
																<td><?=$sl?></td>
																<td><a onclick="showepcledger(<?=$userid?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?=$usrnm?></a></td>
																<td><?=$client_nm?></td>
																<td align="right">&#8377;<?=$opening_balamnt?></td>
																<td align="right">&#8377;<?=$tot_db?></td>
																<td align="right">&#8377;<?=$tot_cr?></td>
																<td align="right">&#8377;<?=$closing_balance?></td>
															</tr>
															<?php
														}
													}
													if($credcnt>0){
														$all_obamnt=number_format((float)$all_obamnt, 2, '.', '');
														$all_dramnt=number_format((float)$all_dramnt, 2, '.', '');
														$all_cramnt=number_format((float)$all_cramnt, 2, '.', '');
														$all_cbamnt=number_format((float)$all_cbamnt, 2, '.', '');
														?>
														<tr>
															<td colspan="3" align="right"><strong>TOTAL</strong></td>
															<td align="right">&#8377;<strong><?=$all_obamnt?></strong></td>
															<td align="right">&#8377;<strong><?=$all_dramnt?></strong></td>
															<td align="right">&#8377;<strong><?=$all_cramnt?></strong></td>
															<td align="right">&#8377;<strong><?=$all_cbamnt?></strong></td>
														</tr>
														<?php
													}
												//=========common report==========
												?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
		        </div>
		    </section>
	      </div>

      	  	<div class="modal fade" id="myModal" role="dialog">
      		    <div class="modal-dialog modal-lg">
      		      <div class="modal-content">
      		        <div class="modal-header">
      		          <button type="button" class="close" data-dismiss="modal">&times;</button>
      		          <h4 class="modal-title">Manufacture Debtors Ledger Statement</h4>
      		        </div>
      		        <div class="modal-body" style="padding-top:0px;"></div>
      		        <div class="modal-footer">
      		          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      		        </div>
      		      </div>
      		    </div>
      	  	</div>
      	  	<div class="modal fade" id="myModal16" role="dialog">
      		    <div class="modal-dialog modal-lg">
      		      <div class="modal-content">
      		        <div class="modal-header">
      		          <button type="button" class="close" data-dismiss="modal">&times;</button>
      		          <h4 class="modal-title" id="invdtlmodhead">Invoice/ Credit Note Details</h4>
      		        </div>
      		        <div class="modal-body" style="padding-top:0px;" id="invdtlmodbdy"></div>
      		        <div class="modal-footer">
      		          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      		        </div>
      		      </div>
      		    </div>
      	  	</div>

	    <?php require_once('../../footer.php'); ?>
	    </div>
	    <!-- /#wrapper -->

	    <!-- Metis Menu Plugin JavaScript -->
	    <script src="../../js/metisMenu.min.js"></script> 
	    <!-- Custom Theme JavaScript -->
	     <script src="../../js/startmin.js"></script> 

	    <script type="text/javascript">
			$(document).ready(function() {
				$('.select2').select2(); 
				startclock ();
				$( ".dtt" ).datepicker({
					dateFormat:"dd-mm-yy",
					maxDate: 0,
		            changeMonth: true,
		            changeYear: true,
					onSelect: function(dateText) {
				        //console.log("Selected date: " + dateText + "; input's current value: " + this.value);
				        userfilter();

				    }
				});

			});

			$(function () {
				$("select#org").val('1000').trigger('change');
			});

			function excelpdf(optn){
				var us_type=$("#us_type").val();
				$("#axntype").val("allist_ledgr");
				if(optn==1){
					$("#excelpdfrm").attr('action', 'resco_ajax/unt_wis_rprt_ajx/pdfdownload.php');
					$("#excelpdfrm").submit();
				}else if(optn==2){
					$("#excelpdfrm").attr('action', 'resco_ajax/unt_wis_rprt_ajx/excelexport1.php');
					$("#excelpdfrm").submit();
				}
			}
			function excelpdf2(optn){
				//var us_type=$("#us_type").val();
				// $("#axntype2").val("allist_ledgr2");
				if(optn==1){
					$("#excelpdfrm2").attr('action', 'resco_ajax/unt_wis_rprt_ajx/pdfdownload.php');
					$("#excelpdfrm2").submit();
				}
				else if(optn==2){
					$("#excelpdfrm2").attr('action', 'resco_ajax/unt_wis_rprt_ajx/excelexport1.php');
					$("#excelpdfrm2").submit();
				}
			}

			$('#org').on('change', function() {
			  	var custid=$("#custid").val();
			  	var orgns=$("#org").val();
			  	//$('#custoptions').load('util2.php?action=empoptions&orgns='+orgns).fadeIn('fast');
				supl(custid);
			});

			/*$('#cstmrtype').on('change', function() {
			  	var custtype=this.value;
			  	var custid=$("#custid").val();
				supl(custtype,custid);
			});*/

			function userfilter(){
			  	//var custtype=$("#cstmrtype").val();
			  	var custid=$("#custid").val();
				supl(custid);
			}
			
			function supl(custid){
				//debugger
				$("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>');				
				var orgns=$("#org").val();			
				if(orgns ==""){
					alert('Please Select Organisation..............');
					$('#org').css("border","2px solid #ec1313");
					$('#org').focus();	 
				}else{
					var fdts = "";
					var tdts = "";					
					var fdts=$("#fdts").val();
					var tdts=$("#tdts").val();

					$("#frm_date").val(fdts);
					$("#t_date").val(tdts);
					$("#organisation_id").val(orgns);
					$("#c_id").val(custid);
					$("#downloadiv").show();

					var orgname=$("#org option:selected").text();
					var pgheading="Unit wise Resco Report";
					if(orgns!='')pgheading+=" For "+orgname;
					//$('#suppdtls').load('util2.php?action=newemplist4ledgr&orgns='+orgns+custidstmt+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
					//$('#suppdtls').load('util2.php?action=emplist4ledgr&orgns='+orgns+custidstmt+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');

					//==========
							$.ajax({
								url: "resco_ajax/unt_wis_rprt_ajx/unit_wise_reportfiltr.php",
								type: "POST",
								data: {action : "newemplist4ledgr",orgns:orgns,custid:custid,fdts:fdts,tdts:tdts},
								success: function(res){
									$("#suppdtls").html(res);
								}
							});
					//===========

					$("#suppdtls").show();
					$(".page-header").text(pgheading);			
				}	
			}
            /////////////////////////////////////////////////////////////////
			function getcname(vall){			
				if(vall != '') {
					var orgname=$("#org option:selected").text();
					$(".page-header").text("Unit Wise Report For "+orgname);
					$(".panel-body").show();
					$("#headdiv").show();
				}else{
					document.location="unit_wise_report.php";
				}
			}
            

			function showepcledger(cust_id){
				var from_date=$("#fdts").val();
				var to_date=$("#tdts").val();
				var orgns=$("#org").val();
				$("#organisation_id2").val(orgns);
				$("#frm_date2").val(from_date);
				$("#t_date2").val(to_date);
				$("#c_id2").val(cust_id);
				//$("#cfr_frm").submit();
				$.ajax({
					url: "resco_ajax/unt_wis_rprt_ajx/unit_wise_reportfiltr.php",
					type: "POST",
					data: {action : "showepcledgerstmt",cust_id:cust_id,from_date:from_date,to_date:to_date,orgns:orgns},
					success: function(res){
						$(".modal-title").html("Unit Specific Resco Ledger Statement");
					    $(".modal-body").html(res);
					}
				});
			}

			function showInvDtls(type,invid,usrtype){
				if(type==1){
					show_dtls_unitcal(type,invid,usrtype);
				}
				if(type==5){
					viewadjdtl(type,invid,usrtype);
				}
				if(type==6){
					show_pmtdetails(type,invid,usrtype);
				}
				
			}
			function show_dtls_unitcal(type,expid,usrtype){
	    		$("#invdtlmodbdy").html("");
	    		// if(usrtype==12 && type==1)$("#invdtlmodhead").html("Invoice Details");
	    		// else if(usrtype==4 && type==2)$("#invdtlmodhead").html("Payment Details");
	    		$("#invdtlmodhead").html("Invoice Details");
				$.ajax({
					url: "resco_ajax/unt_wis_rprt_ajx/unit_wise_reportfiltr.php",
					type: "POST",
					data: {action : "all_untwiscalcution_dtls",type:type,expid:expid,usrtype:usrtype},
					success: function(res){
					    //$(".modal-body").html(res);
					    $("#invdtlmodbdy").html(res);
					}
				});
			}
			function show_pmtdetails(type,pmtid,usrtype){

	    		$("#invdtlmodbdy").html("");
	    		$("#invdtlmodhead").html("Payment Details");
	    		$.ajax({
	    			url: "resco_ajax/unt_wis_rprt_ajx/unit_wise_reportfiltr.php",
	    			type: "POST",
	    			data: {action : "PmtDtls_all",type:type,pmtid:pmtid,usrtype:usrtype},
	    			success: function(res){
		    			//$(".modal-body").html(res);
		    			$("#invdtlmodbdy").html(res);

					}
				});
	    	}
	    	function viewadjdtl(type,adjid,usrtype){  ///adjustment entry

	    		$("#invdtlmodbdy").html("");

	    		$("#invdtlmodhead").html("Adjustment Entry Details");

				$.ajax({

					url: "resco_ajax/unt_wis_rprt_ajx/unit_wise_reportfiltr.php",

					type: "POST",

					data: {action : "adjdtl",adjid:adjid,usrtype:usrtype},

					success: function(res){

					    //$(".modal-body").html(res);

					    $("#invdtlmodbdy").html(res);

					}

				});

			}
            ////////////////////////////////////////////////////////////////////////
			   	

			function printlist(divname,heading){
				var us_type=$("#us_type").val();
				var hdng="";
				if(us_type==12){
					hdng="Unit Wise Report";
				}
				
				var divToPrint=document.getElementById(divname);
				var newWin=window.open('','Print-Window');
				newWin.document.open();
				newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()"><table width="100%" class="table table-hover table-bordered"><tr><td align="center"><strong>'+hdng+'</strong></td></tr></table>'+divToPrint.innerHTML+'</body></html>');
				newWin.document.close();
				setTimeout(function(){newWin.close();},10);
			}
	    </script>

	</body>
</html>
