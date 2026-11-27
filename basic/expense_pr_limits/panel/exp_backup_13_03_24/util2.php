<?php

//======================================================================================
# Module Name: Expense Module
# Page Name: util2.php
# About Page: This page is used for Functionalities of Finance Reports.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2021-12-17
# Modification By: Sandeep Kumar Jena
# Modification Date: 2022-01-12
# Linked Page(s): finreport.php, dbFunctions.php, etc
# Database Tables: fin_voucher, fin_voucher_details, etc
//======================================================================================

//=======functions for Vendor, transporter and employees financial report.

require_once('../../auth.php');
require_once('../../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);

$action=$_REQUEST['action'];
if($action=="vendoptions"){
	$cstmrtype = $_REQUEST['cstmrtype'];
	$custid = $_REQUEST['custid'];
	$orgns = $_REQUEST['orgns'];
	$fdts = $_REQUEST['fdts'];
	$fdts=date("Y-m-d",strtotime($fdts));
	$tdts = $_REQUEST['tdts'];
	$tdts=date("Y-m-d",strtotime($tdts));
	if($cstmrtype!="")$typstmt="AND cstmrtype='$cstmrtype'";
	else $typstmt="";

	$custqry=$db->getRecordsfromDatabase("id,vendor_name","prj_vendor","id IN(SELECT vendornm FROM fin_voucher WHERE status=3 AND org=$orgns 
		UNION 
		SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=2 AND orgnsn=$orgns
		UNION 
		SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=2
		UNION 
		SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=2 AND b.org_id=$orgns
		UNION 
		SELECT e.vndrnm FROM fin_payment_entry_vendor e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND pay_approval_stat='2'
	) $typstmt","vendor_name ASC","");
	$credcnt=$custqry->num_rows;

	if($credcnt>0){
		?>
		<select name="custid" id="custid" class="form-control" onchange="userfilter()">
			<option value="">Select Vendor</option><?php
			$sl=0;
	    	while($custrec=$custqry->fetch_assoc()){
	    		$id=$custrec['id'];
	    		$vendor_name=$custrec['vendor_name'];
	    		$vendor_name=ucwords(strtolower($vendor_name));
	    		if($custid==$id)$sell="selected";
	    		else $sell="";
	    		?>
	    		<option value="<?=$id?>" <?=$sell?>><?=$vendor_name?></option>
	    		<?php
	    	}
    	?></select><?php
    }
}
else if($action=="getorggst"){
	$stateid = $_REQUEST['stateid'];
	$org = $_REQUEST['org'];
	$gst_no=$db->shownamefromidAlt("gst_no","pur_address","sid=$stateid AND org_id=$org AND addrss_type='Billing Address' AND status='1'");
	$gst_no=strtoupper($gst_no);
	echo json_encode($gst_no);exit();
}
else if($action=="checkgsttype"){
	$gstin = $_REQUEST['gstin'];
	$suplrgstin = $_REQUEST['suplrgstin'];
	$org_stcode =substr($gstin, 0,2);
	$sup_stcode =substr($suplrgstin, 0,2);
	if($org_stcode==$sup_stcode){
	echo 1;
	}else echo 2;
	exit();
}
else if($action=="vendlist4ledger"){
	//print_r($_REQUEST);
	$us_type = $_REQUEST['us_type'];
	$cstmrtype = $_REQUEST['cstmrtype'];
	$custid = $_REQUEST['custid'];
	$orgns = $_REQUEST['orgns'];
	$fmdate = $_REQUEST['fdts'];
	$fdts=date("Y-m-d",strtotime($fmdate));
	$todate = $_REQUEST['tdts'];
	$tdts=date("Y-m-d",strtotime($todate));
	if(isset($cstmrtype) && $cstmrtype!="")$typstmt="AND cstmrtype='$cstmrtype'";
	else $typstmt="";
	if(isset($custid) && $custid!="")$idstmt="AND id=$custid";
	else $idstmt="";
	$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

	$custqry=$db->getRecordsfromDatabase("id,vendor_name,cstmrtype,tin_no,vendor_contact","prj_vendor","id IN(SELECT vendornm FROM fin_voucher WHERE status=3 AND org=$orgns 
		UNION 
		SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=2 AND orgnsn=$orgns
		UNION 
		SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=2
		UNION 
		SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=2 AND b.org_id=$orgns
		UNION 
		SELECT e.vndrnm FROM fin_payment_entry_vendor e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND pay_approval_stat='2'
	) $idstmt $typstmt","vendor_name ASC","");
	$credcnt=$custqry->num_rows;
	?>
	<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
		<form id="cfr_frm" method="POST">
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
		</form>

		<script type="text/javascript">//$('#mdfr').DataTable();</script>
		<table class="table table-hover table-bordered" id="mdfr" width="100%">
		    <thead>
		    	<tr>
		    	    <td colspan="4" align="center">
		    	        <strong>Period : </strong><?=$fmdate?> to <?=$todate?>
		    	    </td>
		    	    <td colspan="4" align="center">
		    	        <strong>Organisation : </strong><?=$orgnname?>
		    	    </td>
		    	</tr>
				<tr class="info">
					<th>S/N</th>
					<th>Vendor Name</th>
					<th>Type</th>
					<th>GSTIN</th>
					<!-- <th>Phone No</th> -->
					<th style="text-align: right;">Opening Balance</th>
					<th style="text-align: right;">Total Debit</th>
					<th style="text-align: right;">Total Credit</th>
					<th style="text-align: right;">Closing Balance</th>
				</tr>
		    </thead>
		    <tbody>
				<?php

				if($credcnt>0){
					$sl=0;
					$all_obamnt=0;
					$all_dramnt=0;
					$all_cramnt=0;
					$all_cbamnt=0;
			    	while($custrec=$custqry->fetch_assoc()){
			    		$id=$custrec['id'];
			    		$en_ledgdtls=$db->getVendorLedgerstatement($fdts,$tdts,$orgns,$id);
			    		$ledgdtls=json_decode($en_ledgdtls,true);
			    		$all_obamnt+=$opnbalamt=$ledgdtls['ob'];
			    		//echo"<br>opnbalamt=".$opnbalamt;exit();
			    		
			    		$totdebamnt=0;
			    		$totcredamnt=0;
			    		if(isset($ledgdtls['filter_ledg_array'])){
			    			$filter_ledg_array=$ledgdtls['filter_ledg_array'];
			    			foreach($filter_ledg_array as $fla){
			    				$totdebamnt+=$fla['dr'];
			    				$totcredamnt+=$fla['cr'];
			    			}
			    		}
				    	
				    	$all_dramnt+=$totdebamnt;
				    	$all_cramnt+=$totcredamnt;	

			    		$vendor_name=$custrec['vendor_name'];
			    		$vendor_name=ucwords(strtolower($vendor_name));
			    		$cstmrtype=$custrec['cstmrtype'];
			    		$vendor_contact=$custrec['vendor_contact'];
			    		$gstin=$custrec['tin_no'];
			    		$balance=$opnbalamt+$totcredamnt-$totdebamnt;
			    		$all_cbamnt+=$balance;
			    		$totdebamnt=number_format((float)$totdebamnt, 2, '.', '');
			    		$totcredamnt=number_format((float)$totcredamnt, 2, '.', '');
			    		$balance=number_format((float)$balance, 2, '.', '');			    		
			    		$sl++;
			    		?>
			    		<tr>
			    			<td><?=$sl?></td>
			    			<td><a onclick="showvendorledger(<?=$id?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?=$vendor_name?></a></td>
			    			<td><?=$cstmrtype?></td>
			    			<td><?=$gstin?></td>
			    			<!-- <td><?=$vendor_contact?></td> -->
			    			<td align="right">&#8377;<?=$opnbalamt?></td>
			    			<td align="right">&#8377;<?=$totdebamnt?></td>
			    			<td align="right">&#8377;<?=$totcredamnt?></td>
			    			<td align="right">&#8377;<?=$balance?></td>
			    		</tr>
			    		<?php
			    		
			    	}
			    	$all_obamnt=number_format((float)$all_obamnt, 2, '.', '');
			    	$all_dramnt=number_format((float)$all_dramnt, 2, '.', '');
			    	$all_cramnt=number_format((float)$all_cramnt, 2, '.', '');
			    	$all_cbamnt=number_format((float)$all_cbamnt, 2, '.', '');
			    	?>
			    	<tr>
			    		<td colspan="4" align="right"><strong>TOTAL</strong></td>
			    		<td align="right">&#8377;<strong><?=$all_obamnt?></strong></td>
			    		<td align="right">&#8377;<strong><?=$all_dramnt?></strong></td>
			    		<td align="right">&#8377;<strong><?=$all_cramnt?></strong></td>
			    		<td align="right">&#8377;<strong><?=$all_cbamnt?></strong></td>
			    	</tr>
			    <?php } ?>
			</tbody>
		</table>
	</div>
	<?php
}
else if($action=="showvendorledgerstmt"){
	$from_date=$_POST['from_date'];
	$to_date=$_POST['to_date'];
	$orgns=$_POST['orgns'];
	$cust_id=$_POST['cust_id'];

	$fmfd=date("d-m-Y",strtotime($from_date));
	$fmtd=date("d-m-Y",strtotime($to_date));
	//echo"<br>from_date=".$from_date;
	//==============use function=========
		$en_ledgdtls=$db->getVendorLedgerstatement($from_date,$to_date,$orgns,$cust_id);
		$ledgdtls=json_decode($en_ledgdtls,true);
		$fromdate=$ledgdtls['fromdate'];
		$todate=$ledgdtls['todate'];
		$organisation=$ledgdtls['organisation'];
		$companynm=$ledgdtls['companynm'];
		$ob=$ledgdtls['ob'];
		if(isset($ledgdtls['filter_ledg_array'])){
			$filter_ledg_array=$ledgdtls['filter_ledg_array'];		
		}
	//==============use function=========
	?>
	<!-- date picker -->
	<!-- <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
	<script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script> -->
	<!-- date picker -->
	<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-heading">
			<div class="row">
				<!-- <div class="col-lg-2">
					<div class="form-group">
						<input type="text" name="fdts" id="fdts" value="<?php echo $fmfd; ?>" class="form-control dtt2" readonly>
					</div>
				</div>
				<div class="col-lg-2">
					<div class="form-group">
						<input type="text" name="tdts" id="tdts" value="<?php echo $fmtd; ?>" class="form-control dtt2" readonly>
					</div>
				</div>	 -->		
				<div class="col-md-9">
					<strong><?=ucwords(strtolower($companynm))?> LEDGER</strong>
				</div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1)">PDF</button>
				</div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf2(2)">Excel</button>
				</div>
					
				<div class="col-md-1" align="right">
				    <button onclick="printlist('showledgerstmtdiv','Vendor Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
				</div>
			</div>
		</div>
		<div class="panel-body" id="showledgerstmtdiv">
			<!-- <form id="cfr_frm" method="POST" action="cust_ledg_stmt.php">
				<input type="hidden" name="from_date" value="<?=$fdts?>">
				<input type="hidden" name="to_date" value="<?=$tdts?>">
				<input type="hidden" name="orgns" value="<?=$orgns?>">
				<input type="hidden" id="cust_id" name="cust_id">
			</form> -->
			<script type="text/javascript">
				/*$(document).ready(function() { 
					startclock ();
					$('#example2').DataTable();
				});*/				
			</script>
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
			    	<tr class="warning">
			    		<td colspan="4">
			    			<strong>Vendor Name : </strong><?=$companynm?><br>
							<strong>Organisation : </strong><?=$organisation?>
			    		</td>
			    		<td colspan="3">
			    			<strong>Period : </strong><?=$fromdate?> to <?=$todate?><br>
							<?php if(isset($ob)){ ?><strong>Opening Balance : </strong>&#8377;<?=$ob?><?php } ?>
			    		</td>
			    	</tr>
					<tr class="info">
						<th style="text-align: center;">S/N</th>
						<th style="text-align: center;">Date</th>
						<th style="text-align: center;">Reference</th>
						<th style="text-align: center;">Particulars</th>
						<th style="text-align: right;">Dr.</th>
						<th style="text-align: right;">Cr.</th>
						<th style="text-align: right;">Balance</th>
					</tr>
			    </thead>
			    <tbody>
					<?php

					if(count($filter_ledg_array)>0){
						$sl=0;
						$all_dr=0;
						$all_cr=0;
						$all_bal=0;
						//echo'<pre>';print_r($filter_ledg_array);
				    	foreach ($filter_ledg_array as $key => $custrec) {

				    		$type=$custrec['type'];
				    		$id=$custrec['id'];
				    		$invoice_no=$custrec['invoice_no'];

				    		if($type==2){
				    			$reference=$custrec['particular_name'];
				    			$particular_name=$invoice_no;
				    		}
				    		else if($type==6 || $type==5 || $type==3){
				    			$particular_name=$custrec['particular_name'];
				    			$reference=$invoice_no;
				    		}else{
				    			$particular_name=$invoice_no;
				    			$reference='';
				    		}
				    		
				    		$all_dr+=$dr=$custrec['dr'];
				    		if($dr=="")$dr='0.00';
				    		$all_cr+=$cr=$custrec['cr'];
				    		if($cr=="")$cr='0.00';
				    		$all_bal+=$bal=$custrec['bal'];
				    		$dr=number_format((float)$dr, 2, '.', '');
				    		$cr=number_format((float)$cr, 2, '.', '');
				    		$bal=number_format((float)$bal, 2, '.', '');
				    		$createddate=$custrec['createddate'];
				    		$createddate=date("d-m-Y",strtotime($createddate));
				    		$sl++;
				    		if($type==7){ ?>
				    			<tr>
			    			<?php }else{ ?>
				    			<tr onclick="showVendInvDtls(<?=$type?>,<?=$id?>,2)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
				    		<?php } ?>
				    			<td align="center"><?=$sl?></td>
				    			<td align="center"><?=$createddate?></td>
				    			<td align="center"><?=$reference?></td>
				    			<td align="center"><?=$particular_name?></td>
				    			<td align="right">&#8377;<?=$dr?></td>
				    			<td align="right">&#8377;<?=$cr?></td>
				    			<td align="right">&#8377;<?=$bal?></td>
				    		</tr>
				    		<?php
				    		
				    	}
				    	$all_dr=number_format((float)$all_dr, 2, '.', '');
				    	$all_cr=number_format((float)$all_cr, 2, '.', '');
				    	$all_bal=number_format((float)$all_bal, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="4" align="right"><strong>Total</strong></td>
				    		<td align="right">&#8377;<strong><?=$all_dr?></strong></td>
				    		<td align="right">&#8377;<strong><?=$all_cr?></strong></td>
				    		<!-- <td align="right">&#8377;<strong><?=$all_bal?></strong></td> -->
				    		<td align="right">&#8377;<strong><?=$bal?></strong></td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="4" align="center"><strong style="color:red;">! No Transactions</strong></td>
				    		<td align="right">&#8377;0.00</td>
				    		<td align="right">&#8377;0.00</td>
				    		<td align="right">&#8377;<?=$ob?></td>
				    	</tr>
				    <?php } ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}
else if($action=="vendInvDtls"){
	$dispatchid = $_REQUEST['invid'];
	$usrtype = $_REQUEST['usrtype'];
	if($usrtype==1)$user_type_name="Supplier";
	else if($usrtype==2)$user_type_name="Vendor";
	else if($usrtype==3)$user_type_name="Transporter";
	else if($usrtype==4)$user_type_name="Employee";
	else if($usrtype==11)$user_type_name="Customer";

	//$is_tcs=$db->shownamefromidAlt("is_tcs","fin_inv_proc_supplier","id=$dispatchid");
	//if($is_tcs==1)$billed_tcs=$db->shownamefromidAlt("billed_tcs","fin_inv_proc_supplier_tcs","sup_id=$dispatchid");
	//else $billed_tcs='0.00';
	// echo"<br>is_tcs=".$is_tcs;
	// echo"<br>billed_tcs=".$billed_tcs;
	if($usrtype==2){ //Vendor
		$disquery=$db->getRecordsfromDatabase("vendornm AS user_id,billstate,org,invno,userdt AS inv_date,cdt AS entry_date,status,empcode AS created_by","fin_voucher","id=$dispatchid","","");
		$disitmqry=$db->getRecordsfromDatabase("a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totl AS tot_amt,b.spname AS mat_name","fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id","a.voucher_id=$dispatchid","a.id DESC","");
	}
	else if($usrtype==3){ //transporte AS mat_idr
		$disquery=$db->getRecordsfromDatabase("transporter AS user_id,billstate,org,invno,userdate AS inv_date,cdat AS entry_date,status,empcode AS created_by,project,subproj,descpp,descp_commr,descp_fin","transport_entry","id=$dispatchid","","");
		$disitmqry=$db->getRecordsfromDatabase("a.hsn,a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totalamnt AS tot_amt,b.subtypenm AS mat_name","transport_details a LEFT JOIN fin_grouping_subtype b ON a.transportig_charg=b.id","a.trans_inv_id=$dispatchid","a.id DESC","");
	}
	
	$disitemcnt=$disitmqry->num_rows;
	if($disitemcnt>0){
    	while($disrec=$disquery->fetch_assoc()){
    		$user_id=$disrec['user_id'];
    		$billstate=$disrec['billstate'];
    		$org_id=$disrec['org'];
    		$invoice_no=$disrec['invno'];
    		$invoice_date=$disrec['inv_date'];
    		$cdt=$disrec['entry_date'];
    		$format_entry_date=date("d M Y",strtotime($cdt));
    		$format_invoice_date=date("d M Y",strtotime($invoice_date));
    		$status=$disrec['status'];//3:Final Approved
    		$created_by=$disrec['created_by'];
    		//$approved_by_id=$disrec['approved_by_id'];
    		if($status==3){
    			$stname="Approved";
    			$ststyle="success";
    		}else{
    			$stname="! Pending";
    			$ststyle="danger";
    		}

    		$compdtlqry=$db->getRecordsfromDatabase("addrs_1,addrs_2,addrs_3,gst_no","pur_address","sid=$billstate AND org_id=$org_id AND addrss_type='Billing Address' AND status='1'","","");
    		$orgadd=array();
    		while($compdtlrec=$compdtlqry->fetch_assoc()){
    			$org_gst=$compdtlrec['gst_no'];
    			$orgadd[]=$compdtlrec['addrs_1'];
    			$orgadd[]=$compdtlrec['addrs_2'];
    			$orgadd[]=$compdtlrec['addrs_3'];
    		}
    		$orgadd=array_filter($orgadd);
    		$orgaddress=implode(',', $orgadd);
    		
    		if($usrtype==2){
	    		$compdtlqry2=$db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no","prj_vendor","id=$user_id","","");
	    		while($compdtlrec2=$compdtlqry2->fetch_assoc()){
	    			$vendor_name=$compdtlrec2['vendor_name'];
	    			$vendor_address=$compdtlrec2['vendor_address'];
	    			$tin_no=$compdtlrec2['tin_no'];
	    		}
	    	}else if($usrtype==3){
	    		$compdtlqry2=$db->getRecordsfromDatabase("transport_name,gstin,transport_person,bilcity,transport_address","prj_transport","id=$user_id","","");
	    		while($compdtlrec2=$compdtlqry2->fetch_assoc()){
	    			$vendor_name=$compdtlrec2['transport_name'];
	    			$vendor_address=$compdtlrec2['transport_person'].'<br>'.$compdtlrec2['bilcity'].', '.$compdtlrec2['transport_address'];
	    			$tin_no=$compdtlrec2['gstin'];
	    		}

	    		$project=$disrec['project'];
	    		$subproj=$disrec['subproj'];
	    		$descpp=$disrec['descpp'];
	    		$descp_commr=$disrec['descp_commr'];
	    		$descp_fin=$disrec['descp_fin'];
	    		//$pname=$db->shownamefromidAlt("pname","prj_project","id=$project");
	    		$sproname=$db->shownamefromidAlt("spname","prj_subproject","id=$subproj");
	    		$sproname=ucwords(strtolower($sproname));
	    		//$pname=ucwords(strtolower($pname));
	    	}

    		//$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");
    		$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
    		//$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
    		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$org_id");
    	}
    } ?>
    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload2.php">
    				<input type="hidden" name="action" value="vend_inv_dtl">
    				<input type="hidden" name="usrtype" value="<?=$usrtype?>">
    				<input type="hidden" name="dispatchid" value="<?=$dispatchid?>">
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="vend_inv_dtl">
    				<input type="hidden" name="usrtype" value="<?=$usrtype?>">
    				<input type="hidden" name="dispatchid" value="<?=$dispatchid?>">
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>
    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<style type="text/css">
			.addrs{width: 33%;word-wrap: break-word;vertical-align: top;}
		</style>
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="3"><strong>Invoice Details</strong></td></tr>
				<tr>
					<td class="addrs">
						<strong>Invoice No : </strong><?=$invoice_no?><br>
						<!-- <strong>PO No : </strong><?=$po_no?><br> -->
						<strong>Invoice Date : </strong><?=$format_invoice_date?><br>
						<strong>Entered By : </strong><?=$fullname?><br>
						<strong>Entry Date : </strong><?=$format_entry_date?><br>
						<?php if($usrtype==3){ ?>
							<strong>Sub Project : </strong><?=$sproname?>
						<?php } ?>
					</td>
					<!-- <td>
						<strong>Transporter : </strong><?=$transporter?><br>
						<strong>LR No : </strong><?=$lr_no?><br>
						<strong>Vehicle No : </strong><?=$vehicle_no?><br>
						<strong>Mode : </strong><?=$mode?><br>
						<strong>Driver Name : </strong><?=$driver_name?><br>
						<strong>Driver No : </strong><?=$driver_contno?>
					</td> -->
					<td class="addrs">
						<strong>Organisation</strong><br>
						<?=$organisation?><br><?=$orgaddress?><br>
						<strong>GST No : </strong><?=$org_gst?>
					</td>
					<td class="addrs">
						<strong><?=$user_type_name?></strong><br>
						<?=$vendor_name?><br><?=$vendor_address?><br>
						<strong>GST No : </strong><?=$tin_no?>
					</td>
					
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th align="center">Particulars</th>
						<th align="center" width="8%">HSN</th>
						<th class="alright" width="8%">Qty</th>
						<!-- <th width="6%" align="center">UOM</th> -->
						<th width="10%" class="alright">Rate per Quantity</th>
						<th width="11%" class="alright">Taxable Value</th>
						<th width="11%" class="alright">IGST</th>
						<th width="9%" class="alright">CGST</th>
						<th width="9%" class="alright">SGST</th>
						<th width="11%" class="alright">Amount</th>
					</tr>
				</thead>
				<tbody>	
					<?php 
					$sl = 0;
					$tot_inv_val=0;

					if($disitemcnt>0){
						$tot_taxable=0;
						$tot_igst=0;
						$tot_cgst=0;
						$tot_sgst=0;
						$tot_gst=0;
				    	while($disitemrec=$disitmqry->fetch_assoc()){
				    		//echo"<pre>";print_r($disitemrec);echo"</pre>";
			    			$hsn=$disitemrec['hsn'];
				    		$spname=$disitemrec['mat_name'];
				    		$spname=ucwords(strtolower($spname));
				    		$dispqnty=$disitemrec['qty'];
				    		//$uom=$disitemrec['uom'];
				    		$rate_per_qty=$disitemrec['rt'];
				    		$igst=$disitemrec['igst'];
				    		$cgst=$disitemrec['cgst'];
				    		$sgst=$disitemrec['sgst'];
				    		$tot_taxable+=$disp_qty_amt=$disitemrec['taxable_amt'];

				    		$tot_igst+=$igst_amnt=$disitemrec['igstamnt'];
				    		$tot_cgst+=$cgst_amnt=$disitemrec['cgstamnt'];
				    		$tot_sgst+=$sgst_amnt=$disitemrec['sgstamnt'];
				    		//$tot_gst+=$disitemrec['gstamnt'];
				    		$total=$disitemrec['tot_amt'];

				    		//$tottax=$igst_amnt+$cgst_amnt+$sgst_amnt;
				    		//$total=$disp_qty_amt+$tottax;
				    		$total=number_format((float)$total, 2, '.', '');
				    		$tot_inv_val+=$total;
				    		$sl++;
				    		?>
				    		<tr>
				    			<td><?=$sl?></td>
				    			<td><?=$spname?></td>
				    			<td><?=$hsn?></td>
				    			<td class="alright"><?=$dispqnty?></td>
				    			<td class="alright">&#8377;<?=$rate_per_qty?></td>
				    			<td class="alright">&#8377;<?=$disp_qty_amt?></td>
				    			<td class="alright">
				    				&#8377;<?php if($igst>0)echo $igst_amnt."<br>@".(int)$igst."%";else echo $igst; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($cgst>0)echo $cgst_amnt."<br>@".(int)$cgst."%";else echo $cgst; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($sgst>0)echo $sgst_amnt."<br>@".(int)$sgst."%";else echo $sgst; ?>
				    			</td>
				    			<td class="alright">&#8377;<?=$total?></td>
				    		</tr>
				    		<?php
				    	}
				    	$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
				    	$tot_taxable=number_format((float)$tot_taxable, 2, '.', '');
				    	$tot_igst=number_format((float)$tot_igst, 2, '.', '');
				    	$tot_cgst=number_format((float)$tot_cgst, 2, '.', '');
				    	$tot_sgst=number_format((float)$tot_sgst, 2, '.', '');
				    	//$billed_tcs=number_format((float)$billed_tcs, 2, '.', '');
				    	$tot_qnt_frmt=number_format((float)$tot_inv_val, 2, '.', '');
				    	//$tot_inv_val+=$billed_tcs;
				    	$tot_qnt_frmt2=number_format((float)$tot_inv_val, 2, '.', '');
				    	$tot_gst=number_format((float)$tot_gst, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="5" class="alright"><strong>Total</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_igst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_cgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_sgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="9" class="alright"><strong>Total Taxable</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="9" class="alright"><strong>Total GST</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_gst?></strong></td>
				    	</tr>
				    	<?php if($is_tcs>0){ ?>
					    	<tr>
					    		<td colspan="9" class="alright"><strong>TCS</strong></td>
					    		<td class="alright"><strong>&#8377;<?=$billed_tcs?></strong></td>
					    	</tr>
					    <?php } ?>
				    	<tr>
				    		<td colspan="9" class="alright"><strong>Total Amount</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt2?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10">
				    			<div class="alert alert-<?=$ststyle?> noprint" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
				    			  	<strong><?=$stname?></strong>
				    			</div>
				    		</td>
				    	</tr>
				    	<?php if($usrtype==3){ ?>
					    	<tr>
					    		<td colspan="10"><strong>Description : </strong><?=$descpp?></td>
					    	</tr>
					    	<tr>
					    		<td colspan="10"><strong>Commerce Description : </strong><?=$descp_commr?></td>
					    	</tr>
					    	<tr>
					    		<td colspan="10"><strong>Finance Description : </strong><?=$descp_fin?></td>
					    	</tr>
					    <?php } ?>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="10" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php } ?>
			    </tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}
	</script>
	<?php
}
else if($action=="vendExpDtls"){
	$type = $_REQUEST['type'];
	$expid = $_REQUEST['expid'];
	$usrtype = $_REQUEST['usrtype'];//2:vendor
	if($usrtype==1)$user_type_name="Supplier";
	else if($usrtype==2)$user_type_name="Vendor";
	else if($usrtype==3)$user_type_name="Transporter";
	else if($usrtype==4)$user_type_name="Employee";
	else if($usrtype==11)$user_type_name="Customer";

	if($usrtype==4 && $type==1)$typee="Invoice";
	else if($usrtype==4 && $type==2)$typee="Payment";
	else $typee="Expense";

	//echo"<br>expid=".$expid;
	$creditqry=$db->getRecordsfromDatabase("*","exp_journal_expenditure","journal_id=$expid","","");
	$crednoteqry=$db->getRecordsfromDatabase("*","exp_journal_entry","id=$expid","","");
	$credcnt=$creditqry->num_rows;

	if($credcnt>0){
    	while($crenoterec=$crednoteqry->fetch_assoc()){
    		$exp_no=$crenoterec['ref_no'];
    		if($exp_no=="")$cnno="XXXXXXXXXXXX";
    		else $cnno=$exp_no;    		
    		$exp_shtno=$crenoterec['shtno'];
    		$exp_for_id=$crenoterec['employee_name'];
    		$narration=$crenoterec['msg'];				    		
    		$narration=ucfirst(strtolower($narration));
    		$return_date=$crenoterec['dt'];
    		$to_org_id=$crenoterec['organisation'];
    		$projectid=$crenoterec['project'];
    		//$subproject=$crenoterec['subproject'];
    		$status=$crenoterec['finl_aprvl'];
    		$created_by=$crenoterec['entered_by'];
    		$format_return_date=date("d M Y",strtotime($return_date));
    		if($status==1){
    			$stname="Approved";
    			$ststyle="success";
    		}else if($status==0){
    			$stname="! Pending";
    			$ststyle="warning";
    		}

    		$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
    		$exp_for_empname=$db->shownamefromidAlt("fullname","mstr_emp","id=$exp_for_id");
    		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
    		$pname=$db->shownamefromidAlt("pname","prj_project","id=$projectid");
    	}
    } ?>
    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload2.php">
    				<input type="hidden" name="action" value="vendexpdtl">
    				<input type="hidden" name="usrtype" value="<?=$usrtype?>">
    				<input type="hidden" name="type" value="<?=$type?>">
    				<input type="hidden" name="expid" value="<?=$expid?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="vendexpdtl">
    				<input type="hidden" name="usrtype" value="<?=$usrtype?>">
    				<input type="hidden" name="type" value="<?=$type?>">
    				<input type="hidden" name="expid" value="<?=$expid?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>
    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="2"><strong><?=$typee?> Details</strong></td></tr>
				<tr>
					<td>
						<strong>Reference No : </strong><?=$cnno?><br>
						<strong>Exp Sheet No : </strong><?=$exp_shtno?><br>
						<strong>Expense Date : </strong><?=$format_return_date?><br>
						<strong>Entered By : </strong><?=$fullname?><br>
					</td>
					<td>
						<strong>Organisation : </strong><?=$organisation?><br>
						<strong>Project : </strong><?=$pname?><br>
						<strong>Expense For : </strong><?=$exp_for_empname?>
					</td>					
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="80%" align="center">Expense Reason</th>
						<th width="15%" class="alright">Amount</th>
					</tr>
				</thead>
				<tbody>	
					<?php 
					$sl = 0;
					$tot_qnt=0;

					if($credcnt>0){
						$tot_amnt=0;
				    	while($creditrec=$creditqry->fetch_assoc()){
				    		//print_r($creditrec);
				    		$id=$creditrec['id'];
				    		$expense_reasons=$creditrec['expense_reasons'];
				    		$suppid=$creditrec['expense_reasons_subgroup'];

				    		//============updated code===========
				    		$headname=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$expense_reasons");
				    		$col_nm=$db->shownamefromidAlt("col_nm","fin_grouping_subtype","id=$expense_reasons");
				    		if($col_nm!=""){
				    			$lnkwith=$db->shownamefromidAlt("lnkwith","fin_grouping_subtype","id=$expense_reasons");
				    			$user_name=$db->shownamefromidAlt($col_nm,$lnkwith,"id=$suppid");
				    		}else{
				    			$user_name=$headname;
				    		}
				    		$user_name=ucwords(strtolower($user_name));				    		
				    		$headname=ucwords(strtolower($headname));				    		
				    		//============updated code===========

				    		// if($expense_reasons==1)$user_name=$db->shownamefromidAlt("supplier_name","prj_supplier","id=$suppid");
				    		// else if($expense_reasons==2)$user_name=$db->shownamefromidAlt("vendor_name","prj_vendor","id=$suppid");
				    		// else if($expense_reasons==3)$user_name=$db->shownamefromidAlt("transport_name","prj_transport","id=$suppid");
				    		// else if($expense_reasons==4)$user_name=$db->shownamefromidAlt("fullname","mstr_emp","id=$suppid");
				    		// else if($expense_reasons==11)$user_name=$db->shownamefromidAlt("companynm","fin_customers","id=$suppid");
				    		// else $user_name=ucwords(strtolower($db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$expense_reasons")));

				    		$tot_amnt+=$amount=$creditrec['amount'];
				    		$amount=number_format((float)$amount, 2, '.', '');
				    		$sl++;
				    		?>
				    		<tr>
				    			<td><?=$sl?></td>
				    			<td><?=$user_name." (".$headname.")"?></td>
				    			<td class="alright">&#8377;<?=$amount?></td>
				    		</tr>
				    		<?php
				    	}
				    	//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
				    	$tot_amnt=number_format((float)$tot_amnt, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="2" class="alright"><strong>Total</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_amnt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="3"><strong>Narration : </strong><?=$narration?></td>
				    	</tr>
				    	<tr>
				    		<td colspan="3">
				    			<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
				    			  	<strong><?=$stname?></strong>
				    			</div>
				    		</td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="3" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php } ?>
			    </tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}
	</script>
	<?php
}
else if($action=="vendPmtDtls"){
	$pmtid = $_REQUEST['pmtid'];
	$usrtype = $_REQUEST['usrtype'];//2:vendor
	$trnscto=$db->shownamefromidAlt("trnscto","fin_payment_entry","id=$pmtid");
	if($usrtype==1){
		$user_type_name="Supplier";
		if($trnscto=='Others'){
			$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=1","","");
		}
		else if($trnscto=='Supplier'){
			$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.suplrnm AS userid,b.ponum AS preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid","","");
		}
		
	}
	else if($usrtype==2){
		$user_type_name="Vendor";
		if($trnscto=='Others'){
			$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=2","","");
		}
		else if($trnscto=='Vendor'){
			$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.vndrnm AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid","","");
		}
		
	}else if($usrtype==3){
		$user_type_name="Transporter";
		if($trnscto=='Others'){
			$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=3","","");
		}
		else if($trnscto=='Transporter'){
			$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.trnsprtrnm AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid","","");
		}		
	}else if($usrtype==4){
		$user_type_name="Employee";		
		if($trnscto=='Others'){
			$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=78","","");
		}
		else if($trnscto=='Expense'){
			$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.expns_for AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid","","");
		}
		
	}
	else if($usrtype==11)$user_type_name="Customer";

	
	//$crednoteqry=$db->getRecordsfromDatabase("*","fin_payment_entry","id=$pmtid","","");
	$pdtcnt=$pdtlqry->num_rows;
	if($pdtcnt>0){
    	while($pdtlrec=$pdtlqry->fetch_assoc()){
    		//echo"<pre>";print_r($pdtlrec);echo"</pre>";
    		$orgnsn_name=$pdtlrec['orgnsn_name'];
    		$bankacc_id=$pdtlrec['bankacc_id'];
    		$userid=$pdtlrec['userid'];
    		$preqnum=$pdtlrec['preqnum'];
    		$upload_by=$pdtlrec['upload_by'];
    		$upload_dt=$pdtlrec['upload_dt'];
    		$pr_num=$pdtlrec['pr_num'];
    		$account_num=$pdtlrec['account_num'];
    		$transac_type=$pdtlrec['transac_type'];
    		$transac_amt=$pdtlrec['transac_amt'];
    		$transac_dt=$pdtlrec['transac_dt'];
    		$payee_name=$pdtlrec['payee_name'];
    		$reference=$pdtlrec['pmt_no'];
    		$dscrptn=$pdtlrec['dscrptn'];
    		$transac_dt=date("d-m-Y",strtotime($transac_dt));
    		$upload_dt=date("d-m-Y",strtotime($upload_dt));

    		$accnm=$db->shownamefromidAlt("accnm","fin_bankaccount","id=$bankacc_id");
    		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgnsn_name");
    		if($usrtype==1)$user_name=$db->shownamefromidAlt("supplier_name","prj_supplier","id=$userid");
    		if($usrtype==2)$user_name=$db->shownamefromidAlt("vendor_name","prj_vendor","id=$userid");
    		if($usrtype==3)$user_name=$db->shownamefromidAlt("transport_name","prj_transport","id=$userid");
    		if($usrtype==4)$user_name=$db->shownamefromidAlt("fullname","mstr_emp","id=$userid");
    		$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$upload_by");
    	}
    } ?>
    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload2.php">
    				<input type="hidden" name="action" value="vendpmtdtl">
    				<input type="hidden" name="pmtid" value="<?=$pmtid?>">
    				<input type="hidden" name="usrtype" value="<?=$usrtype?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="vendpmtdtl">
    				<input type="hidden" name="pmtid" value="<?=$pmtid?>">
    				<input type="hidden" name="usrtype" value="<?=$usrtype?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>
    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="2"><strong>Payment Details</strong></td></tr>
				<tr>
					<td>
						<strong>Reference No : </strong><?=$reference?><br>
						<strong>PR No : </strong><?=$preqnum?><br>
						<!-- <strong>PR No : </strong><?=$pr_num?><br> -->
						<strong>Transaction Type : </strong><?=$transac_type?><br>
						<strong>Transaction Amount : </strong><?=$transac_amt?><br>
						<strong>Transaction Date : </strong><?=$transac_dt?><br>
						<strong>Description : </strong><?=$dscrptn?><br>						
					</td>
					<td>
						<strong>Organisation : </strong><?=$organisation?><br>
						<strong><?=$user_type_name?> Name : </strong><?=$user_name?><br>
						<strong>Payee Name : </strong><?=$payee_name?><br>
						<strong>Bank Name : </strong><?=$accnm?><br>						
						<!-- <strong>Account No : </strong><?=$account_num?><br> -->
						<strong>Statement Uploaded On : </strong><?=$upload_dt?><br>
						<strong>Statement Uploaded By : </strong><?=$fullname?><br>
					</td>					
				</tr>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}
	</script>
	<?php
}
else if($action=="vendAdjDtls"){
	$adjid = $_REQUEST['adjid'];
	$usrtype = $_REQUEST['usrtype'];//2:vendor
	if($usrtype==1)$user_type_name="Supplier";
	else if($usrtype==2)$user_type_name="Vendor";
	else if($usrtype==3)$user_type_name="Transporter";
	else if($usrtype==4)$user_type_name="Employee";
	else if($usrtype==11)$user_type_name="Customer";

	$creditqry=$db->getRecordsfromDatabase("*","adjustment_entry_details","adj_id=$adjid","","");
	$crednoteqry=$db->getRecordsfromDatabase("*","adjustment_entry","id=$adjid","","");
	$credcnt=$creditqry->num_rows;

	if($credcnt>0){
    	while($crenoterec=$crednoteqry->fetch_assoc()){
    		$adj_no=$crenoterec['adj_no'];
    		if($adj_no=="")$cnno="XXXXXXXXXXXX";
    		else $cnno=$adj_no;    		
    		$enterby=$crenoterec['enterby'];
    		$org_id=$crenoterec['org_id'];
    		$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$org_id");
    		$descp=$crenoterec['descp'];
    		$status=$crenoterec['status'];
    		$entry_date=$crenoterec['entry_date'];
    		$format_entry_date=date("d M Y",strtotime($entry_date));    		
    		
    		if($status==1){
    			$stname="Approved";
    			$ststyle="success";
    		}else if($status==0){
    			$stname="! Pending";
    			$ststyle="warning";
    		}
    	}
    } ?>
    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload.php">
    				<input type="hidden" name="action" value="vendadjdtl">
    				<input type="hidden" name="adjid" value="<?=$adjid?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="vendadjdtl">
    				<input type="hidden" name="adjid" value="<?=$adjid?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>
    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="2"><strong>Adjustment Entry Details</strong></td></tr>
				<tr>
					<td>
						<strong>Ref No : </strong><?=$cnno?><br>
						<strong>Entry Date : </strong><?=$format_entry_date?><br>
						<strong>Entered By : </strong><?=$enterby?><br>
					</td>
					<td>
						<strong>Organisation : </strong><?=$organisation?><br>
					</td>					
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="45%">Name</th>
						<th width="30%" >Head</th>
						<th width="10%" class="alright">Debit</th>
						<th width="10%" class="alright">Credit</th>
					</tr>
				</thead>
				<tbody>	
					<?php 
					$sl = 0;
					$tot_dbt=0;
					$tot_cdt=0;

					if($credcnt>0){
						//$tot_amnt=0;
				    	while($creditrec=$creditqry->fetch_assoc()){
				    		//$id=$creditrec['id'];
				    		$inv_typ=$creditrec['inv_typ'];
				    		$nm=$creditrec['nm'];
				    		$tot_dbt+=$dbt=$creditrec['dbt'];
				    		$tot_cdt+=$crdt=$creditrec['crdt'];
				    		//echo"<br>inv_typ=".$inv_typ;
				    		$subtypeqry=$db->getRecordsfromDatabase("subtypenm,lnkwith,col_nm","fin_grouping_subtype","id=$inv_typ","","");
				    		while($subtyperec=$subtypeqry->fetch_assoc()){
				    			$subtypenm=$subtyperec['subtypenm'];
				    			$subtypenm=ucwords(strtolower($subtypenm));
				    			$lnkwith=$subtyperec['lnkwith'];
				    			$col_nm=$subtyperec['col_nm'];
				    		}

				    		if($col_nm!='' && $lnkwith!=''){
				    			$user_name=$db->shownamefromidAlt($col_nm,$lnkwith,"id=$nm");
				    			$user_name=ucwords(strtolower($user_name));
				    		}else{
				    			$user_name='';
				    		}
				    		

				    		//$tot_amnt+=$amount=$creditrec['amount'];
				    		$dbt=number_format((float)$dbt, 2, '.', '');
				    		$crdt=number_format((float)$crdt, 2, '.', '');
				    		$sl++;

				    		?>
				    		<tr>
				    			<td><?=$sl?></td>
				    			<td><?=$user_name?></td>
				    			<td><?=$subtypenm?></td>
				    			<td class="alright">&#8377;<?=$dbt?></td>
				    			<td class="alright">&#8377;<?=$crdt?></td>
				    		</tr>
				    		<?php
				    	}
				    	//$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
				    	$tot_dbt=number_format((float)$tot_dbt, 2, '.', '');
				    	$tot_cdt=number_format((float)$tot_cdt, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="3" class="alright"><strong>Total</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_dbt?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_cdt?></strong></td>
				    	</tr>
				    	<tr class="noprint">
				    		<td colspan="5"><strong>Description : </strong><?=$descp?></td>
				    	</tr>
				    	<tr class="noprint">
				    		<td colspan="5">
				    			<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
				    			  	<strong><?=$stname?></strong>
				    			</div>
				    		</td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="5" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php } ?>
			    </tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}
	</script>
	<?php
}
else if($action=="trnsprtroptions"){
	//$cstmrtype = $_REQUEST['cstmrtype'];
	//$custid = $_REQUEST['custid'];
	$orgns = $_REQUEST['orgns'];
	//$fdts = $_REQUEST['fdts'];
	//$fdts=date("Y-m-d",strtotime($fdts));
	//$tdts = $_REQUEST['tdts'];
	//$tdts=date("Y-m-d",strtotime($tdts));
	//if($cstmrtype!="")$typstmt="AND cstmrtype='$cstmrtype'";
	//else $typstmt="";

	$custqry=$db->getRecordsfromDatabase("id,transport_name","prj_transport","id IN(SELECT transporter FROM transport_entry WHERE status=3 AND org=$orgns 
		UNION 
		SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=3 AND orgnsn=$orgns
		UNION 
		SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=3
		UNION 
		SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=3 AND b.org_id=$orgns
		UNION 
		SELECT e.trnsprtrnm FROM fin_payment_entry_transporter e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND f.pay_approval_stat='2'
	)","transport_name ASC","");
	$credcnt=$custqry->num_rows;
	//echo"<br>credcnt=".$credcnt;
	if($credcnt>0){
		?>
		<select name="custid" id="custid" class="form-control" onchange="userfilter()">
			<option value="">Select Transporter</option><?php
			$sl=0;
	    	while($custrec=$custqry->fetch_assoc()){
	    		$id=$custrec['id'];
	    		$transport_name=$custrec['transport_name'];
	    		$transport_name=ucwords(strtolower($transport_name));
	    		if($custid==$id)$sell="selected";
	    		else $sell="";
	    		?>
	    		<option value="<?=$id?>" <?=$sell?>><?=$transport_name?></option>
	    		<?php
	    	}
    	?></select><?php
    }
}
else if($action=="translist4ledger"){
	//print_r($_REQUEST);
	$us_type = $_REQUEST['us_type'];
	$cstmrtype = $_REQUEST['cstmrtype'];
	$custid = $_REQUEST['custid'];
	$orgns = $_REQUEST['orgns'];
	$fmdate = $_REQUEST['fdts'];
	$fdts=date("Y-m-d",strtotime($fmdate));
	$todate = $_REQUEST['tdts'];
	$tdts=date("Y-m-d",strtotime($todate));
	if(isset($cstmrtype) && $cstmrtype!="")$typstmt="AND cstmrtype='$cstmrtype'";
	else $typstmt="";
	if(isset($custid) && $custid!="")$idstmt="AND id=$custid";
	else $idstmt="";
	$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

	$custqry=$db->getRecordsfromDatabase("id,transport_name,cstmrtype,gstin","prj_transport","id IN(SELECT transporter FROM transport_entry WHERE status=3 AND org=$orgns 
		UNION 
		SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=3 AND orgnsn=$orgns
		UNION 
		SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=3
		UNION 
		SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=3 AND b.org_id=$orgns
		UNION 
		SELECT e.trnsprtrnm FROM fin_payment_entry_transporter e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND f.pay_approval_stat='2'
	) $idstmt $typstmt","transport_name ASC","");
	$credcnt=$custqry->num_rows;
	?>
	<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
		<form id="cfr_frm" method="POST">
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
		</form>

		<script type="text/javascript">//$('#mdfr').DataTable();</script>
		<table class="table table-hover table-bordered" id="mdfr" width="100%">
		    <thead>
		    	<tr>
		    	    <td colspan="4" align="center">
		    	        <strong>Period : </strong><?=$fmdate?> to <?=$todate?>
		    	    </td>
		    	    <td colspan="4" align="center">
		    	        <strong>Organisation : </strong><?=$orgnname?>
		    	    </td>
		    	</tr>
				<tr class="info">
					<th>S/N</th>
					<th>Transporter Name</th>
					<th>Type</th>
					<th>GSTIN</th>
					<!-- <th>Phone No</th> -->
					<th style="text-align: right;">Opening Balance</th>
					<th style="text-align: right;">Total Debit</th>
					<th style="text-align: right;">Total Credit</th>
					<th style="text-align: right;">Closing Balance</th>
				</tr>
		    </thead>
		    <tbody>
				<?php
				if($credcnt>0){
					$sl=0;
					$all_obamnt=0;
					$all_dramnt=0;
					$all_cramnt=0;
					$all_cbamnt=0;
			    	while($custrec=$custqry->fetch_assoc()){
			    		$id=$custrec['id'];
			    		$en_ledgdtls=$db->getTrnsprtrLedgerstatement($fdts,$tdts,$orgns,$id);
						//echo"<br>en_ledgdtls=".$en_ledgdtls;
			    		$ledgdtls=json_decode($en_ledgdtls,true);
			    		$all_obamnt+=$opnbalamt=$ledgdtls['ob'];
			    		//echo"<br>opnbalamt=".$opnbalamt;exit();			    		
			    		$totdebamnt=0;
			    		$totcredamnt=0;
			    		if(isset($ledgdtls['filter_ledg_array'])){
			    			$filter_ledg_array=$ledgdtls['filter_ledg_array'];
			    			foreach($filter_ledg_array as $fla){
			    				$totdebamnt+=$fla['dr'];
			    				$totcredamnt+=$fla['cr'];
			    			}
			    		}

			    		$all_dramnt+=$totdebamnt;
			    		$all_cramnt+=$totcredamnt;				    		

			    		$transport_name=$custrec['transport_name'];
			    		$transport_name=ucwords(strtolower($transport_name));
			    		$cstmrtype=$custrec['cstmrtype'];
			    		//$vendor_contact=$custrec['vendor_contact'];
			    		$gstin=$custrec['gstin'];
			    		$all_cbamnt+=$balance=$opnbalamt+$totcredamnt-$totdebamnt;
			    		$totdebamnt=number_format((float)$totdebamnt, 2, '.', '');
			    		$totcredamnt=number_format((float)$totcredamnt, 2, '.', '');
			    		$balance=number_format((float)$balance, 2, '.', '');			    		
			    		$sl++;
			    		?>
			    		<tr>
			    			<td><?=$sl?></td>
			    			<td><a onclick="showtransledger(<?=$id?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?=$transport_name?></a></td>
			    			<td><?=$cstmrtype?></td>
			    			<td><?=$gstin?></td>
			    			<!-- <td><?=$vendor_contact?></td> -->
			    			<td align="right">&#8377;<?=$opnbalamt?></td>
			    			<td align="right">&#8377;<?=$totdebamnt?></td>
			    			<td align="right">&#8377;<?=$totcredamnt?></td>
			    			<td align="right">&#8377;<?=$balance?></td>
			    		</tr>
			    		<?php
			    		
			    	}
			    	$all_obamnt=number_format((float)$all_obamnt, 2, '.', '');
			    	$all_dramnt=number_format((float)$all_dramnt, 2, '.', '');
			    	$all_cramnt=number_format((float)$all_cramnt, 2, '.', '');
			    	$all_cbamnt=number_format((float)$all_cbamnt, 2, '.', '');
			    	?>
			    	<tr>
			    		<td colspan="4" align="right"><strong>TOTAL</strong></td>
			    		<td align="right">&#8377;<strong><?=$all_obamnt?></strong></td>
			    		<td align="right">&#8377;<strong><?=$all_dramnt?></strong></td>
			    		<td align="right">&#8377;<strong><?=$all_cramnt?></strong></td>
			    		<td align="right">&#8377;<strong><?=$all_cbamnt?></strong></td>
			    	</tr>
			    <?php } ?>
			</tbody>
		</table>
	</div>
	<?php
}
else if($action=="transledgerstmt"){
	$from_date=$_POST['from_date'];
	$to_date=$_POST['to_date'];
	$orgns=$_POST['orgns'];
	$cust_id=$_POST['cust_id'];

	$fmfd=date("d-m-Y",strtotime($from_date));
	$fmtd=date("d-m-Y",strtotime($to_date));
	//echo"<br>from_date=".$from_date;
	//==============use function=========
		$en_ledgdtls=$db->getTrnsprtrLedgerstatement($from_date,$to_date,$orgns,$cust_id);
		$ledgdtls=json_decode($en_ledgdtls,true);
		$fromdate=$ledgdtls['fromdate'];
		$todate=$ledgdtls['todate'];
		$organisation=$ledgdtls['organisation'];
		$companynm=$ledgdtls['companynm'];
		$ob=$ledgdtls['ob'];
		if(isset($ledgdtls['filter_ledg_array'])){
			$filter_ledg_array=$ledgdtls['filter_ledg_array'];		
		}
	//==============use function=========
	?>
	<!-- date picker -->
	<!-- <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
	<script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script> -->
	<!-- date picker -->
	<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-heading">
			<div class="row">
				<!-- <div class="col-lg-2">
					<div class="form-group">
						<input type="text" name="fdts" id="fdts" value="<?php echo $fmfd; ?>" class="form-control dtt2" readonly>
					</div>
				</div>
				<div class="col-lg-2">
					<div class="form-group">
						<input type="text" name="tdts" id="tdts" value="<?php echo $fmtd; ?>" class="form-control dtt2" readonly>
					</div>
				</div>	 -->		
				<div class="col-md-9">
					<strong><?=ucwords(strtolower($companynm))?> LEDGER</strong>
				</div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1)">PDF</button>
				</div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf2(2)">Excel</button>
				</div>
					
				<div class="col-md-1" align="right">
				    <button onclick="printlist('showledgerstmtdiv','Vendor Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
				</div>
			</div>
		</div>
		<div class="panel-body" id="showledgerstmtdiv">
			<!-- <form id="cfr_frm" method="POST" action="cust_ledg_stmt.php">
				<input type="hidden" name="from_date" value="<?=$fdts?>">
				<input type="hidden" name="to_date" value="<?=$tdts?>">
				<input type="hidden" name="orgns" value="<?=$orgns?>">
				<input type="hidden" id="cust_id" name="cust_id">
			</form> -->
			<script type="text/javascript">
				/*$(document).ready(function() { 
					startclock ();
					$('#example2').DataTable();
				});*/				
			</script>
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
			    	<tr class="warning">
			    		<td colspan="4">
			    			<strong>Transporter Name : </strong><?=$companynm?><br>
							<strong>Organisation : </strong><?=$organisation?>
			    		</td>
			    		<td colspan="3">
			    			<strong>Period : </strong><?=$fromdate?> to <?=$todate?><br>
							<?php if(isset($ob)){ ?><strong>Opening Balance : </strong>&#8377;<?=$ob?><?php } ?>
			    		</td>
			    	</tr>
					<tr class="info">
						<th style="text-align: center;">S/N</th>
						<th style="text-align: center;">Date</th>
						<th style="text-align: center;">Reference</th>
						<th style="text-align: center;">Particulars</th>
						<th style="text-align: right;">Dr.</th>
						<th style="text-align: right;">Cr.</th>
						<th style="text-align: right;">Balance</th>
					</tr>
			    </thead>
			    <tbody>
					<?php

					if(count($filter_ledg_array)>0){
						$sl=0;
						$all_dr=0;
						$all_cr=0;
						$all_bal=0;
						//echo'<pre>';print_r($filter_ledg_array);
				    	foreach ($filter_ledg_array as $key => $custrec) {

				    		$type=$custrec['type'];
				    		$id=$custrec['id'];
				    		$invoice_no=$custrec['invoice_no'];

				    		if($type==2){
				    			$reference=$custrec['particular_name'];
				    			$particular_name=$invoice_no;
				    		}
				    		else if($type==6 || $type==5 || $type==3){
				    			$particular_name=$custrec['particular_name'];
				    			$reference=$invoice_no;
				    		}else{
				    			$particular_name=$invoice_no;
				    			$reference='';
				    		}
				    		
				    		$all_dr+=$dr=$custrec['dr'];
				    		if($dr=="")$dr='0.00';
				    		$all_cr+=$cr=$custrec['cr'];
				    		if($cr=="")$cr='0.00';
				    		$all_bal+=$bal=$custrec['bal'];
				    		$dr=number_format((float)$dr, 2, '.', '');
				    		$cr=number_format((float)$cr, 2, '.', '');
				    		$bal=number_format((float)$bal, 2, '.', '');
				    		$createddate=$custrec['createddate'];
				    		$createddate=date("d-m-Y",strtotime($createddate));
				    		$sl++;
				    		if($type==7){ ?>
				    			<tr>
			    			<?php }else{ ?>
				    			<tr onclick="showVendInvDtls(<?=$type?>,<?=$id?>,3)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
				    		<?php } ?>
				    			<td align="center"><?=$sl?></td>
				    			<td align="center"><?=$createddate?></td>
				    			<td align="center"><?=$reference?></td>
				    			<td align="center"><?=$particular_name?></td>
				    			<td align="right">&#8377;<?=$dr?></td>
				    			<td align="right">&#8377;<?=$cr?></td>
				    			<td align="right">&#8377;<?=$bal?></td>
				    		</tr>
				    		<?php
				    		
				    	}
				    	$all_dr=number_format((float)$all_dr, 2, '.', '');
				    	$all_cr=number_format((float)$all_cr, 2, '.', '');
				    	$all_bal=number_format((float)$all_bal, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="4" align="right"><strong>Total</strong></td>
				    		<td align="right">&#8377;<strong><?=$all_dr?></strong></td>
				    		<td align="right">&#8377;<strong><?=$all_cr?></strong></td>
				    		<!-- <td align="right">&#8377;<strong><?=$all_bal?></strong></td> -->
				    		<td align="right">&#8377;<strong><?=$bal?></strong></td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="4" align="center"><strong style="color:red;">! No Transactions</strong></td>
				    		<td align="right">&#8377;0.00</td>
				    		<td align="right">&#8377;0.00</td>
				    		<td align="right">&#8377;<?=$ob?></td>
				    	</tr>
				    <?php } ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}
else if($action=="empoptions"){
	$orgns = $_REQUEST['orgns'];
	if($orgns==1000){
		$orgstmt1="";
		$orgstmt2="";
		$orgstmt6="";
		$orgstmt4="";
		$orgstmt5="";
	}else{
		$orgstmt1="AND b.org_id=$orgns";
		$orgstmt2="AND organisation=$orgns";
		$orgstmt4="AND orgnsn=$orgns";
		$orgstmt5="AND f.orgnsn_name=$orgns";
		$orgstmt6="AND d.organisation=$orgns";
	}
	

	$custqry=$db->getRecordsfromDatabase("id,fullname,contact","mstr_emp","id IN(SELECT employee_name FROM exp_journal_entry WHERE apprvl_stg='6' AND finl_aprvl='1' $orgstmt2 
		UNION 
		SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=78 $orgstmt4
		UNION 
		SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' $orgstmt6 AND c.expense_reasons=78
		UNION 
		SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=78 $orgstmt1
		UNION 
		SELECT e.expns_for FROM fin_payment_entry_expense e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.trnscto='Expense' $orgstmt5 AND f.pay_approval_stat='2'
		UNION 
		SELECT e.particlr FROM fin_payment_entry_others e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.trnscto='Others' $orgstmt5 AND f.pay_approval_stat='2' AND e.othrhd=78
	) $idstmt","fullname ASC","");

	/*$custqry=$db->getRecordsfromDatabase("id,fullname","mstr_emp","id IN(SELECT employee_name FROM exp_journal_entry WHERE apprvl_stg='6' AND finl_aprvl='1' AND organisation=$orgns 
		UNION 
		SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=78 AND orgnsn=$orgns
		UNION 
		SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' AND d.organisation=$orgns AND c.expense_reasons=78
		UNION 
		SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=78 AND b.org_id=$orgns
		UNION 
		SELECT e.expns_for FROM fin_payment_entry_expense e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND f.trnscto='Expense' AND f.pay_approval_stat='2'
		UNION 
		SELECT e.particlr FROM fin_payment_entry_others e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.orgnsn_name=$orgns AND f.trnscto='Others' AND f.pay_approval_stat='2' AND e.othrhd=78
	)","fullname ASC","");*/
	$credcnt=$custqry->num_rows;
	//echo"<br>credcnt=".$credcnt;
	if($credcnt>0){
		?>
		<select name="custid" id="custid" class="form-control select2" onchange="userfilter()">
			<option value="">Select Employee</option><?php
			$sl=0;
	    	while($custrec=$custqry->fetch_assoc()){
	    		$id=$custrec['id'];
	    		$fullname=$custrec['fullname'];
	    		$fullname=ucwords(strtolower($fullname));
	    		if($custid==$id)$sell="selected";
	    		else $sell="";
	    		?>
	    		<option value="<?=$id?>" <?=$sell?>><?=$fullname?></option>
	    		<?php
	    	}
    	?></select>
    	<script type="text/javascript">
    		$('.select2').select2();
    	</script>
    	<?php
    }
}
else if($action=="newemplist4ledgr"){
	//print_r($_REQUEST);exit();
	//$us_type = $_REQUEST['us_type'];
	//$cstmrtype = $_REQUEST['cstmrtype'];
	$custid = $_POST['custid'];
	//echo"cust=".$custid;exit();
	$orgns = $_POST['orgns'];
	$fmdate = $_POST['fdts'];
	$fdts=date("Y-m-d",strtotime($fmdate));
	$todate = $_POST['tdts'];
	$tdts=date("Y-m-d",strtotime($todate));
	//if(isset($cstmrtype) && $cstmrtype!="")$typstmt="AND cstmrtype='$cstmrtype'";
	//else $typstmt="";
	if($custid>0){
		$idstmt1="AND a.employee_name='$custid'";
		$idstmt2="AND a.expense_reasons_subgroup='$custid'";
		$idstmt3="AND nm='$custid'";
		$idstmt4="AND b.expns_for='$custid'";
		$idstmt5="AND b.particlr='$custid'";
		$idstmt6="AND a.seltypname='$custid'";
	}
	else {
		$idstmt1="";
		$idstmt2="";
		$idstmt3="";
		$idstmt4="";
		$idstmt5="";
		$idstmt6="";
	}
	//$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

	if($orgns==1000){
		$orgnname="All";
		$orgstmt="";
		$orgstmt1="";
		$orgstmt2="";
		$orgstmt3="";
		$orgstmt4="";
		$orgstmt5="";
		$orgstmt6="";
	}else{
		$orgstmt="AND a.org=$orgns";
		$orgstmt1="AND a.org_id=$orgns";
		$orgstmt2="AND b.organisation=$orgns";
		$orgstmt3="AND b.org_id=$orgns";
		$orgstmt4="AND a.orgnsn=$orgns";
		$orgstmt5="AND a.orgnsn_name=$orgns";
		$orgstmt6="AND a.organisation=$orgns";
		$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
	}
	

	$ledgrres=mysqli_query($con,"SELECT * FROM (
			(SELECT 4 AS usertype, 1 AS type, a.id, a.employee_name AS userid, d.fullname AS username, d.contact, a.ref_no AS invoice_no, b.amount AS cr, NULL AS dr, b.exp_dt AS createddate 
	    	FROM exp_journal_entry a 
	    	RIGHT JOIN exp_journal_expenditure b ON a.id=b.journal_id
	    	LEFT JOIN mstr_emp d ON d.id=a.employee_name 
	    	WHERE a.apprvl_stg='6' AND a.finl_aprvl='1' $orgstmt6 $idstmt1)
	    	UNION ALL
	    	(SELECT 4 AS usertype, 2 AS type, b.id, a.expense_reasons_subgroup AS userid, d.fullname AS username, d.contact, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN mstr_emp d ON d.id=a.expense_reasons_subgroup WHERE b.apprvl_stg='6' AND b.finl_aprvl='1' AND a.expense_reasons=78 $orgstmt2 $idstmt2)
	    	UNION ALL
	    	(SELECT 4 AS usertype, 5 AS type, a.id, b.nm AS userid, d.fullname AS username, d.contact, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id LEFT JOIN mstr_emp d ON d.id=b.nm WHERE a.status=1 $orgstmt1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=78 AND dc_typ=1 $idstmt3))
	    	UNION ALL
	    	(SELECT 4 AS usertype, 5 AS type, a.id, b.nm AS userid, d.fullname AS username, d.contact, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id LEFT JOIN mstr_emp d ON d.id=b.nm WHERE a.status=1 $orgstmt1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=78 AND dc_typ=2 $idstmt3))
	    	UNION ALL
		    (SELECT 4 AS usertype, 6 AS type, a.id, b.expns_for AS userid, d.fullname AS username, d.contact, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.expns_for WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Expense' AND a.trnsc_type='Credit' $idstmt4)
		    UNION ALL
		    (SELECT 4 AS usertype, 6 AS type, a.id, b.expns_for AS userid, d.fullname AS username, d.contact, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.expns_for WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Expense' AND a.trnsc_type='Debit' $idstmt4)
	    	UNION ALL
		    (SELECT 4 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.fullname AS username, d.contact, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.particlr WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=78 $idstmt5)
	    	UNION ALL
		    (SELECT 4 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.fullname AS username, d.contact, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.particlr WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=78 $idstmt5)
	    	UNION ALL
	    	(SELECT 4 AS usertype, 7 AS type, a.id, a.seltypname AS userid, d.fullname AS username, d.contact, 'Opening Balance' AS invoice_no,
	    		CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,
	    		CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr,
	    		a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN mstr_emp d ON d.id=a.seltypname WHERE a.status='1' $orgstmt4 AND a.opnbalfor=78 AND a.opnbal_date>='$fdts' $idstmt6)
		) results ORDER BY username ASC");
		$credcnt = mysqli_num_rows($ledgrres);
		//exit();
		//echo 2121212;
		$finreport=array();
		while($ledgrrec=mysqli_fetch_assoc($ledgrres)){			
			$usertype=$ledgrrec['usertype'];
			$userid=$ledgrrec['userid'];
			$finreport[$usertype][$userid][]=$ledgrrec;
		}
		//echo"<br><pre>";print_r($finreport);echo"</pre>";exit();
	?>
	<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
		<form id="cfr_frm" method="POST">
			<input type="hidden" id="from_date" name="from_date" value="<?=$fdts?>">
			<input type="hidden" id="to_date" name="to_date" value="<?=$tdts?>">
			<input type="hidden" id="orgns" name="orgns" value="<?=$orgns?>">
			<input type="hidden" id="cust_id" name="cust_id" value="<?=$custid?>">
		</form>

		<form method="POST" id="excelpdfrm2">
			<input type="hidden" name="action" value="userledgstmt">
			<input type="hidden" id="organisation_id2" name="organisation_id" value="">
			<input type="hidden" id="frm_date2" name="frm_date" value="">
			<input type="hidden" id="t_date2" name="t_date" value="">
			<input type="hidden" id="c_id2" name="c_id" value="<?=$custid?>">
		</form>

		<script type="text/javascript">//$('#mdfr').DataTable();</script>
		<table class="table table-hover table-bordered" id="mdfr" width="100%">
		    <thead>
		    	<tr>
		    	    <td colspan="3" align="center">
		    	        <strong>Period : </strong><?=$fmdate?> to <?=$todate?>
		    	    </td>
		    	    <td colspan="4" align="center">
		    	        <strong>Organisation : </strong><?=$orgnname?>
		    	    </td>
		    	</tr>
				<tr class="info">
					<th>S/N</th>
					<th>Employee Name</th>
					<th>Contact</th>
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
							$sl++;
							$tot_cr=0;
							$tot_db=0;
							if($orgns==1000){
								$opnbalamt=$db->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$usrid AND opnbalfor=78 AND opnbal_date<'$fdts'");
							}else{
								$opnbalamt=$db->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$usrid AND opnbalfor=78 AND orgnsn=$orgns AND opnbal_date<'$fdts'");
							}
							if($opnbalamt=="")$opnbalamt=0;
							$opening_balamnt=$opnbalamt;
							foreach ($usrdtl as $usrrec) {
								//==========conditions============
									$ledg=$usrrec;
									$adjid=$ledg['id'];
									$usrnm=$ledg['username'];
									$contact=$ledg['contact'];
									//========for Adjustment entry========
									if($ledg['type']==5){
										if($ledg['dr']!=NULL){
											$dbcnt=$db->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=1");
											if($dbcnt>1){
												$ledg['dr']=$db->shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=78 AND nm=$usrid");
											}
										}
										else if($ledg['cr']!=NULL){
											$cdcnt=$db->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=2");
											if($cdcnt>1){
												$ledg['cr']=$db->shownamefromidAlt("crdt","adjustment_entry_details","adj_id=$adjid AND dc_typ=2 AND inv_typ=78 AND nm=$usrid");
											}
										}
									}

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

							$finsummary[$usrtyp][$usrid]['username']=$usrnm;
							$finsummary[$usrtyp][$usrid]['gstin']=$gstin;
							$all_obamnt+=$finsummary[$usrtyp][$usrid]['ob']=$opening_balamnt;
							$all_dramnt+=$finsummary[$usrtyp][$usrid]['dr']=$tot_db;
							$all_cramnt+=$finsummary[$usrtyp][$usrid]['cr']=$tot_cr;
							$all_cbamnt+=$finsummary[$usrtyp][$usrid]['cb']=$closing_balance;
							//$finsummary[$usrtyp][$usrid]['createddate']=$createddate;
							$opening_balamnt=number_format((float)$opening_balamnt, 2, '.', '');
							$tot_db=number_format((float)$tot_db, 2, '.', '');
							$tot_cr=number_format((float)$tot_cr, 2, '.', '');
							$closing_balance=number_format((float)$closing_balance, 2, '.', '');
							?>
							<tr>
								<td><?=$sl?></td>
								<td><a onclick="showempledger(<?=$usrid?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?=$usrnm?></a></td>
								<td><?=$contact?></td>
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
	<?php
}
else if($action=="emplist4ledgr"){
	//print_r($_REQUEST);
	$us_type = $_REQUEST['us_type'];
	$cstmrtype = $_REQUEST['cstmrtype'];
	$custid = $_REQUEST['custid'];
	$orgns = $_REQUEST['orgns'];
	$fmdate = $_REQUEST['fdts'];
	$fdts=date("Y-m-d",strtotime($fmdate));
	$todate = $_REQUEST['tdts'];
	$tdts=date("Y-m-d",strtotime($todate));
	//if(isset($cstmrtype) && $cstmrtype!="")$typstmt="AND cstmrtype='$cstmrtype'";
	//else $typstmt="";
	if(isset($custid) && $custid!="")$idstmt="AND id=$custid";
	else $idstmt="";
	//$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

	if($orgns==1000){
		$orgstmt1="";
		$orgstmt2="";
		$orgstmt6="";
		$orgstmt4="";
		$orgstmt5="";
		$orgnname="All";
	}else{
		$orgstmt1="AND b.org_id=$orgns";
		$orgstmt2="AND organisation=$orgns";
		$orgstmt4="AND orgnsn=$orgns";
		$orgstmt5="AND f.orgnsn_name=$orgns";
		$orgstmt6="AND d.organisation=$orgns";
		$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
	}
	

	$custqry=$db->getRecordsfromDatabase("id,fullname,contact","mstr_emp","id IN(SELECT employee_name FROM exp_journal_entry WHERE apprvl_stg='6' AND finl_aprvl='1' $orgstmt2 
		UNION 
		SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=78 $orgstmt4
		UNION 
		SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.apprvl_stg='6' AND d.finl_aprvl='1' $orgstmt6 AND c.expense_reasons=78
		UNION 
		SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=78 $orgstmt1
		UNION 
		SELECT e.expns_for FROM fin_payment_entry_expense e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.trnscto='Expense' $orgstmt5 AND f.pay_approval_stat='2'
		UNION 
		SELECT e.particlr FROM fin_payment_entry_others e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.trnscto='Others' $orgstmt5 AND f.pay_approval_stat='2' AND e.othrhd=78
	) $idstmt","fullname ASC","");
	$credcnt=$custqry->num_rows;
	?>
	<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
		<form id="cfr_frm" method="POST">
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
		</form>

		<script type="text/javascript">//$('#mdfr').DataTable();</script>
		<table class="table table-hover table-bordered" id="mdfr" width="100%">
		    <thead>
		    	<tr>
		    	    <td colspan="3" align="center">
		    	        <strong>Period : </strong><?=$fmdate?> to <?=$todate?>
		    	    </td>
		    	    <td colspan="4" align="center">
		    	        <strong>Organisation : </strong><?=$orgnname?>
		    	    </td>
		    	</tr>
				<tr class="info">
					<th>S/N</th>
					<th>Employee Name</th>
					<th>Contact</th>
					<th style="text-align: right;">Opening Balance</th>
					<th style="text-align: right;">Total Debit</th>
					<th style="text-align: right;">Total Credit</th>
					<th style="text-align: right;">Closing Balance</th>
				</tr>
		    </thead>
		    <tbody>
				<?php
				if($credcnt>0){
					$sl=0;
					$all_obamnt=0;
					$all_dramnt=0;
					$all_cramnt=0;
					$all_cbamnt=0;
			    	while($custrec=$custqry->fetch_assoc()){
			    		$id=$custrec['id'];
			    		$en_ledgdtls=$db->getEmpLedgerstatement($fdts,$tdts,$orgns,$id);
						//echo"<br>en_ledgdtls=".$en_ledgdtls;
			    		$ledgdtls=json_decode($en_ledgdtls,true);
			    		$all_obamnt+=$opnbalamt=$ledgdtls['ob'];
			    		//echo"<br>opnbalamt=".$opnbalamt;exit();			    		
			    		$totdebamnt=0;
			    		$totcredamnt=0;
			    		if(isset($ledgdtls['filter_ledg_array'])){
			    			$filter_ledg_array=$ledgdtls['filter_ledg_array'];
			    			foreach($filter_ledg_array as $fla){
			    				$totdebamnt+=$fla['dr'];
			    				$totcredamnt+=$fla['cr'];
			    			}
			    		}

			    		$all_dramnt+=$totdebamnt;
			    		$all_cramnt+=$totcredamnt;				    		

			    		$fullname=$custrec['fullname'];
			    		$fullname=ucwords(strtolower($fullname));
			    		//$cstmrtype=$custrec['cstmrtype'];
			    		//$vendor_contact=$custrec['vendor_contact'];
			    		$gstin=$custrec['gstin'];
			    		$all_cbamnt+=$balance=$opnbalamt+$totcredamnt-$totdebamnt;
			    		$totdebamnt=number_format((float)$totdebamnt, 2, '.', '');
			    		$totcredamnt=number_format((float)$totcredamnt, 2, '.', '');
			    		$balance=number_format((float)$balance, 2, '.', '');			    		
			    		$sl++;
			    		?>
			    		<tr>
			    			<td><?=$sl?></td>
			    			<td><a onclick="showempledger(<?=$id?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?=$fullname?></a></td>
			    			<td><?=$contact?></td>
			    			<!-- <td><?=$vendor_contact?></td> -->
			    			<td align="right">&#8377;<?=$opnbalamt?></td>
			    			<td align="right">&#8377;<?=$totdebamnt?></td>
			    			<td align="right">&#8377;<?=$totcredamnt?></td>
			    			<td align="right">&#8377;<?=$balance?></td>
			    		</tr>
			    		<?php
			    		
			    	}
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
			    <?php } ?>
			</tbody>
		</table>
	</div>
	<?php
}
else if($action=="empledgerstmt"){
	$from_date=$_POST['from_date'];
	$to_date=$_POST['to_date'];
	$orgns=$_POST['orgns'];
	$cust_id=$_POST['cust_id'];

	$fmfd=date("d-m-Y",strtotime($from_date));
	$fmtd=date("d-m-Y",strtotime($to_date));
	//echo"<br>from_date=".$from_date;
	//==============use function=========
		$en_ledgdtls=$db->getEmpLedgerstatement($from_date,$to_date,$orgns,$cust_id);
		$ledgdtls=json_decode($en_ledgdtls,true);
		$fromdate=$ledgdtls['fromdate'];
		$todate=$ledgdtls['todate'];
		$organisation=$ledgdtls['organisation'];
		$companynm=$ledgdtls['companynm'];
		$ob=$ledgdtls['ob'];
		if(isset($ledgdtls['filter_ledg_array'])){
			$filter_ledg_array=$ledgdtls['filter_ledg_array'];		
		}
	//==============use function=========
	?>
	<!-- date picker -->
	<!-- <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
	<script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script> -->
	<!-- date picker -->
	<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-heading">
			<div class="row">
				<!-- <div class="col-lg-2">
					<div class="form-group">
						<input type="text" name="fdts" id="fdts" value="<?php echo $fmfd; ?>" class="form-control dtt2" readonly>
					</div>
				</div>
				<div class="col-lg-2">
					<div class="form-group">
						<input type="text" name="tdts" id="tdts" value="<?php echo $fmtd; ?>" class="form-control dtt2" readonly>
					</div>
				</div>	 -->		
				<div class="col-md-9">
					<strong><?=ucwords(strtolower($companynm))?> LEDGER</strong>
				</div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1)">PDF</button>
				</div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf2(2)">Excel</button>
				</div>
					
				<div class="col-md-1" align="right">
				    <button onclick="printlist('showledgerstmtdiv','Employee Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
				</div>
			</div>
		</div>
		<div class="panel-body" id="showledgerstmtdiv">
		    <form method="POST" id="excelpdfrm2">
			<input type="hidden" name="action" value="userledgstmt">
			<input type="hidden" id="us_type" name="us_type" value="4">
			<input type="hidden" id="organisation_id2" name="organisation_id" value="<?php echo $orgns; ?>">
			<input type="hidden" id="frm_date2" name="frm_date" value="<?php echo $fmfd; ?>">
			<input type="hidden" id="t_date2" name="t_date" value="<?php echo $fmtd; ?>">
			<input type="hidden" id="c_id2" name="c_id" value="<?php echo $cust_id; ?>">
			</form>
			<!-- <form id="cfr_frm" method="POST" action="cust_ledg_stmt.php">
				<input type="hidden" name="from_date" value="<?=$fdts?>">
				<input type="hidden" name="to_date" value="<?=$tdts?>">
				<input type="hidden" name="orgns" value="<?=$orgns?>">
				<input type="hidden" id="cust_id" name="cust_id">
			</form> -->
			<script type="text/javascript">
				/*$(document).ready(function() { 
					startclock ();
					$('#example2').DataTable();
				});*/				
			</script>
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
			    	<tr class="warning">
			    		<td colspan="4">
			    			<strong>Employee Name : </strong><?=$companynm?><br>
							<strong>Organisation : </strong><?=$organisation?>
			    		</td>
			    		<td colspan="3">
			    			<strong>Period : </strong><?=$fromdate?> to <?=$todate?><br>
							<?php if(isset($ob)){ ?><strong>Opening Balance : </strong>&#8377;<?=$ob?><?php } ?>
			    		</td>
			    	</tr>
					<tr class="info">
						<th style="text-align: center;">S/N</th>
						<th style="text-align: center;">Date</th>
						<th style="text-align: center;">Reference</th>
						<th style="text-align: center;">Particulars</th>
						<th style="text-align: right;">Dr.</th>
						<th style="text-align: right;">Cr.</th>
						<th style="text-align: right;">Balance</th>
					</tr>
			    </thead>
			    <tbody>
					<?php

					if(count($filter_ledg_array)>0){
						$sl=0;
						$all_dr=0;
						$all_cr=0;
						$all_bal=0;
						//echo'<pre>';print_r($filter_ledg_array);
				    	foreach ($filter_ledg_array as $key => $custrec) {

				    		$type=$custrec['type'];
				    		$id=$custrec['id'];
				    		$invoice_no=$custrec['invoice_no'];

				    		/*if($type==2){
				    			$reference=$custrec['particular_name'];
				    			$particular_name=$invoice_no;
				    		}
				    		else*/ if($type==6 || $type==5 || $type==3 || $type==2){
				    			$particular_name=$custrec['particular_name'];
				    			$reference=$invoice_no;
				    		}else{
				    			$particular_name=$invoice_no;
				    			$reference='';
				    		}
				    		
				    		$all_dr+=$dr=$custrec['dr'];
				    		if($dr=="")$dr='0.00';
				    		$all_cr+=$cr=$custrec['cr'];
				    		if($cr=="")$cr='0.00';
				    		$all_bal+=$bal=$custrec['bal'];
				    		$dr=number_format((float)$dr, 2, '.', '');
				    		$cr=number_format((float)$cr, 2, '.', '');
				    		$bal=number_format((float)$bal, 2, '.', '');
				    		$createddate=$custrec['createddate'];
				    		$createddate=date("d-m-Y",strtotime($createddate));
				    		$sl++;
				    		if($type==7){ ?>
				    			<tr>
			    			<?php }else{ ?>
				    			<tr onclick="showVendInvDtls(<?=$type?>,<?=$id?>,4)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
				    		<?php } ?>
				    			<td align="center"><?=$sl?></td>
				    			<td align="center"><?=$createddate?></td>
				    			<td align="center"><?=$reference?></td>
				    			<td align="center"><?=$particular_name?></td>
				    			<td align="right">&#8377;<?=$dr?></td>
				    			<td align="right">&#8377;<?=$cr?></td>
				    			<td align="right">&#8377;<?=$bal?></td>
				    		</tr>
				    		<?php
				    		
				    	}
				    	$all_dr=number_format((float)$all_dr, 2, '.', '');
				    	$all_cr=number_format((float)$all_cr, 2, '.', '');
				    	$all_bal=number_format((float)$all_bal, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="4" align="right"><strong>Total</strong></td>
				    		<td align="right">&#8377;<strong><?=$all_dr?></strong></td>
				    		<td align="right">&#8377;<strong><?=$all_cr?></strong></td>
				    		<!-- <td align="right">&#8377;<strong><?=$all_bal?></strong></td> -->
				    		<td align="right">&#8377;<strong><?=$bal?></strong></td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="4" align="center"><strong style="color:red;">! No Transactions</strong></td>
				    		<td align="right">&#8377;0.00</td>
				    		<td align="right">&#8377;0.00</td>
				    		<td align="right">&#8377;<?=$ob?></td>
				    	</tr>
				    <?php } ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}
else if($action=="getUsers"){
	if(isset($_GET['org'])){
		$org = $_GET['org'];
		$hed = $_GET['hed'];
		//if($hed==2)$orgm = "AND b.org =$org";	
	}
	?>
	<script type="text/javascript">
		if ( window.history.replaceState ){
		    window.history.replaceState( null, null, window.location.href );
		}
		function getUserDetails(hed){
			$("#orgdtls").hide();
			$("#errordiv").hide();
			$('#loadtb').html("");
			var org=$("#org").val();
			var nm=$("#nm").val();
			$('#custdtldiv').load('util2.php?action=getUserDtl&nm='+nm+'&org='+org+'&hed='+hed).fadeIn('fast');
		}
		/*function getInvoice(){
			$("#errordiv").hide();
			$('#loadtb').html("");
			var org=$("#org").val();
			var nm=$("#nm").val();
			var hed=$("#hed").val();
			//var nms = document.getElementById('nm').value;		
		  	$('#loadinv').load('util.php?action=getinv&org='+org+'&hed='+hed+'&nms='+nm).fadeIn('fast');
		}*/
		function getMaterialDetails(val,hed){
			var orgid=$("#org").val();
			$("#errordiv").hide();
			if(val!=''){			
				$('#loadtb').load('util2.php?action=getUserMatDtl&invno='+val+'&hed='+hed).fadeIn('fast');
				$('#orgdtls').load('util2.php?action=getUserOrgDtl&invno='+val+'&orgid='+orgid+'&hed='+hed).fadeIn('fast');
				$('#projectdiv').load('util2.php?action=getPrjDtl&invno='+val+'&orgid='+orgid+'&hed='+hed).fadeIn('fast');
				//$("#orgdtls").append('util.php?action=getorgdtl&invno='+val+'&orgid='+orgid);
				//$('#orgdtls').append($('<div id="orggdiv">').load('util.php?action=getorgdtl&invno='+val+'&orgid='+orgid));			
			}else{
				$("#loadtb").hide();
				$("#orgdtls").hide();
			}
		}
		

		$(function () {
	        $('#ddt').datetimepicker({format:'YYYY-MM-DD'});
	    });

	</script>

	<?php

	if($hed==1){ //Supplier
		$usertype="Supplier";
		$sss=$db->getRecordsfromDatabase("a.id,a.supplier_name as username","prj_supplier a LEFT JOIN fin_inv_proc_supplier b ON a.id=b.suplr_id","b.status=3 AND b.challan_no!='' AND a.status='1' AND b.org_id =$org GROUP BY a.id","","");
	}
	else if($hed==2){ //Vendor
		$usertype="Vendor";
		$sss=$db->getRecordsfromDatabase("a.id,a.vendor_name as username","prj_vendor a LEFT JOIN fin_voucher b ON a.id=b.vendornm","b.status=3 AND b.invno!='' AND a.status='1' AND b.org =$org GROUP BY a.id","","");
	}
	else if($hed==3){ //Transporter
		$usertype="Transporter";
		$sss=$db->getRecordsfromDatabase("a.id,a.transport_name as username","prj_transport a LEFT JOIN transport_entry b ON a.id=b.transporter","b.status=3 AND b.invno!='' AND a.status='1' AND b.org =$org GROUP BY a.id","","");
	}
	?>

	<div class="col-md-12" >
		<div class="col-md-3">
			<div class="form-group">
				<label for="nm"><?=$usertype?></label>
				<!-- <select name="nm" id="nm" class="form-control" onchange="getState(),getInvoice()"> -->
				<select name="nm" id="nm" class="form-control" onchange="getUserDetails(<?=$hed?>)">
					<option value="">Select <?=$usertype?></option>
					<?php while($rs = $sss->fetch_object()){
						$idk = $rs->id;
						$username = $rs->username;
						$username=ucwords(strtolower($username));
						?>
						<option value="<?=$idk?>"><?=$username?></option>
						<?php 
					} ?>
				</select>
			</div>
		</div> 
		<div class="col-md-5" id="custdtldiv" style="padding:0px;display:none;"></div>
		<div class="col-md-4" id="projectdiv" style="padding:0px;display:none;"></div>
	</div>
								
	<div class="col-md-12">
		<div id="loadtb"></div>
	</div>
	<script type="text/javascript">
		$(function() {
			$("#nm").chosen();
			$("#invno").chosen();
		});
	</script>
	<?php
}
else if($action=="getUserDtl"){
	$nm = $_REQUEST['nm'];
	$org = $_REQUEST['org'];
	$hed = $_REQUEST['hed'];
	if($hed==1){ //supplier
		$user_type_name="Supplier";
		$ssw=$db->getRecordsfromDatabase("a.sup_tin_no,b.sname","prj_supplier a LEFT JOIN prj_state b ON a.bilstate=b.id","a.id=$nm","","");
		while($rrw = $ssw->fetch_object()){ 
		   //$bilstate = $rrw->bilstate;
		   $sname = $rrw->sname;
		   $gstin = $rrw->sup_tin_no;
		}
		$sqs=$db->getRecordsfromDatabase("id,challan_no AS invoice_no","fin_inv_proc_supplier","suplr_id='$nm' AND status=3 AND challan_no!='' AND org_id =$org GROUP BY id","","");
	}
	else if($hed==2){ //Vendor
		$user_type_name="Vendor";
		$ssw=$db->getRecordsfromDatabase("a.tin_no,b.sname","prj_vendor a LEFT JOIN prj_state b ON a.bilstate=b.id","a.id=$nm","","");
		while($rrw = $ssw->fetch_object()){ 
		   //$bilstate = $rrw->bilstate;
		   $sname = $rrw->sname;
		   $gstin = $rrw->tin_no;
		}
		$sqs=$db->getRecordsfromDatabase("id,invno AS invoice_no","fin_voucher","vendornm='$nm' AND status=3 AND invno!='' AND org =$org GROUP BY id","","");
	}
	else if($hed==3){ //Transporter
		$user_type_name="Transporter";
		$ssw=$db->getRecordsfromDatabase("a.gstin,b.sname","prj_transport a LEFT JOIN prj_state b ON a.bilstate=b.id","a.id=$nm","","");
		while($rrw = $ssw->fetch_object()){ 
		   //$bilstate = $rrw->bilstate;
		   $sname = $rrw->sname;
		   $gstin = $rrw->gstin;
		}
		$sqs=$db->getRecordsfromDatabase("id,invno AS invoice_no","transport_entry","transporter='$nm' AND status=3 AND invno!='' AND org =$org GROUP BY id","","");
	}
	else if($hed==4)$user_type_name="Employee";
	else if($hed==11)$user_type_name="Customer";
	?>
	<div class="col-md-4" style="padding:0px;">
		<div class="form-group">
			<label for="st"><?=$user_type_name?> State</label>
			<input type="text" name="st" id="st" value="<?=$sname?>" class="form-control" readonly>
		</div>
	</div> 
	<div class="col-md-4" style="padding-right:0px;">
		<div class="form-group">
			<label for="st">GST No.</label>
			<input type="text" name="custgst" id="custgst" value="<?=$gstin?>" class="form-control" readonly>
		</div>
	</div>
	<div class="col-md-4">
		<div class="form-group">
			<label for="invno">Invoice</label>
			<select name="invno" id="invno" class="form-control" onchange="getMaterialDetails(this.value,<?=$hed?>)">
				<option value="">Select Invoice</option>
				<?php while($rp = $sqs->fetch_object()){
					$invid = $rp->id;
					$invoice_no = $rp->invoice_no;
				   	?><option value="<?php echo $invid; ?>"><?php echo $invoice_no; ?></option><?php 
			   	} ?>
			</select>
		</div>
	</div>
	<?php
}
else if($action=="getPrjDtl"){
	//$nm = $_REQUEST['nm'];
	$org = $_REQUEST['org'];
	$hed = $_REQUEST['hed'];
	$inv_id = $_REQUEST['invno'];

	if($hed==2){ //Vendor
		$usertype="Vendor";
		$prj_id=$db->shownamefromidAlt("projnm","fin_voucher","id=$inv_id");
		$pname=$db->shownamefromidAlt("pname","prj_project","id IN(SELECT projnm FROM fin_voucher WHERE id=$inv_id)");
		$jon=$db->shownamefromidAlt("jon","prj_joborder_req","id IN(SELECT joborder FROM fin_voucher WHERE id=$inv_id)");
		$joborder_id=$db->shownamefromidAlt("joborder","fin_voucher","id=$inv_id");

	}else if($hed==3){ //Transporter
		$usertype="Transporter";
		$prj_id=$db->shownamefromidAlt("project","transport_entry","id=$inv_id");
		$sub_prj_id=$db->shownamefromidAlt("subproj","transport_entry","id=$inv_id");
		$pname=$db->shownamefromidAlt("pname","prj_project","id IN(SELECT project FROM transport_entry WHERE id=$inv_id)");
		$spname=$db->shownamefromidAlt("spname","prj_subproject","id IN(SELECT subproj FROM transport_entry WHERE id=$inv_id)");

	}

	if($hed==2 || $hed==3){ ?>
		<div class="col-md-6" style="padding:0px;">
			<div class="form-group">
				<label for="prjname">Project Name</label>
				<input type="text" name="prjname" id="prjname" value="<?=$pname?>" class="form-control" readonly>
				<input type="hidden" name="prj_id" id="prj_id" value="<?=$prj_id?>" class="form-control">
			</div>
		</div>
	<?php
	}
	if($hed==2){ ?>
		<div class="col-md-6" style="padding-right:0px;">
			<div class="form-group">
				<label for="jon">Job Request No</label>
				<input type="text" name="jon" id="jon" value="<?=$jon?>" class="form-control" readonly>
				<input type="hidden" name="joborder_id" id="joborder_id" value="<?=$joborder_id?>" class="form-control">
			</div>
		</div>
	<?php }else if($hed==3){ ?>
		<div class="col-md-6" style="padding-right:0px;">
			<div class="form-group">
				<label for="prjname">Sub Project</label>
				<input type="text" name="spname" id="spname" value="<?=$spname?>" class="form-control" readonly>
				<input type="hidden" name="sub_prj_id" id="sub_prj_id" value="<?=$sub_prj_id?>" class="form-control">
			</div>
		</div>
	<?php }

}
else if($action=="getUserMatDtl"){
	$invno = $_GET['invno'];
	$hed = $_GET['hed'];
	if($hed==1){
		$colspn=12;
		$user_type_name="Supplier";
		$sqq=$db->getRecordsfromDatabase("id AS mat_id,descp AS model_name, NULL AS bm, NULL AS sub_model_name, hsn, uom,qty_actual AS qty, rate, total AS amount, igst, cgst, sgst, totl AS total_amt","fin_inv_proc_meterial","inv_supplier_id=$invno","id DESC","");
	}
	else if($hed==2){
		$colspn=11;
		$user_type_name="Vendor";
		$sqq=$db->getRecordsfromDatabase("a.subproj AS mat_id,b.spname AS model_name, a.bm, c.sub_bms AS sub_model_name, NULL AS hsn, NULL AS uom,a.qty, a.rt AS rate, a.amnt AS amount, a.igst, a.cgst, a.sgst, a.totl AS total_amt","fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id LEFT JOIN prj_sub_bms c ON a.bm=c.id","a.voucher_id=$invno","a.id DESC","");
	}
	else if($hed==3){
		$colspn=11;
		$user_type_name="Transporter";
		$sqq=$db->getRecordsfromDatabase("a.transportig_charg AS mat_id,b.subtypenm AS model_name, NULL AS bm, NULL AS sub_model_name, a.hsn, NULL AS uom,a.qty, a.rt AS rate, a.amnt AS amount, a.igst, a.cgst, a.sgst, a.totalamnt AS total_amt","transport_details a LEFT JOIN fin_grouping_subtype b ON a.transportig_charg=b.id","a.trans_inv_id=$invno","a.id DESC","");
	}

	$is_debitnote_pending=$db->shownamefromidAlt("id","debit_notes","inv_id=$invno AND user_type=$hed AND status=-1 LIMIT 1");
	//$po_id = $_GET['po_id'];
	?>
	<div class="col-md-12">
		<div class="table-responsive">
			<table id="aptbl" width="100%" class="table table-bordered" border="1">
				<tr class="info">
					<th width="5%" style="text-align:center;">SL.</th>					
					<!-- <th width="9%" style="text-align:center;">UOM</th> -->
					<?php if($hed==1){ ?>
						<th width="22%" style="text-align:center;">PARTICULARS</th>
						<th width="5%" style="text-align:center;">UOM</th>
						<th width="5%" style="text-align:center;">HSN</th>
					<?php }else if($hed==2){ ?>
						<th width="17%" style="text-align:center;">SUB PROJECT</th>
						<th width="15%" style="text-align:center;">B.M</th>
					<?php }else if($hed==3){ ?>
						<th width="25%" style="text-align:center;">TRANSPORTING</th>
						<th width="7%" style="text-align:center;">HSN</th>
					<?php } ?>
					<th width="7%" style="text-align:center;">QTY</th>
					<th width="8%" style="text-align:center;">RATE</th>
					<th width="7%" style="text-align:center;">RETURNED</th>
					<th width="9%" style="text-align:center;">AMOUNT</th>
					<th width="8%" style="text-align:center;">IGST</th>
					<th width="7%" style="text-align:center;">CGST</th>
					<th width="7%" style="text-align:center;">SGST</th>
					<th width="10%" style="text-align:center;">TOTAL</th>
				</tr>
				<?php 
				$cnt = 0;
				$tot_qnt=0;
				while($row = $sqq->fetch_object()){
					$cnt ++;
					$idm = $row->id;
					$mat_id = $row->mat_id;
					$bm = $row->bm;

					if($hed==2){ //Vendor
						$ret_qty=$db->shownamefromidAlt("SUM(ret_qty)","debit_note_items","debitnote_id IN(SELECT id FROM debit_notes WHERE inv_id=$invno AND status=1) AND sub_mat_id=$bm");
					}else if($hed==1 || $hed==3){ //supplier and transporter
						$ret_qty=$db->shownamefromidAlt("SUM(ret_qty)","debit_note_items","debitnote_id IN(SELECT id FROM debit_notes WHERE inv_id=$invno AND status=1) AND mat_id=$mat_id");
					}

					//$inv_supplier_id = $row->inv_supplier_id;
					$descp = $row->model_name;
					$sub_model_name = $row->sub_model_name;
					$hsn = $row->hsn;
					$uom = $row->uom;
					$qty_billed = $row->qty-$ret_qty;
					$tot_qnt+=$qty_billed;
					if($qty_billed==0)$retqtystyle="readonly";
					else $retqtystyle="";
					$rate = $row->rate;
					$total = $row->amount;
					$igst = $row->igst;
					$cgst = $row->cgst;
					$sgst = $row->sgst;
					$totl = $row->total_amt;
					?>
					<tr> 
						<td>
							<input type="text" name="sl" id="sl" readonly class="form-control" value="<?php echo $cnt; ?>">
						</td>						
						<!-- <td>
							<input type="text" name="uom[]" value="<?=$uom?>" readonly class="form-control uom" >
						</td>
						 -->
						<?php if($hed==1){ ?>
							<td>
								<input type="text" readonly class="form-control" value="<?php echo $descp; ?>">
								<input type="hidden" name="Particullars[]" id="Particullars" value="<?=$mat_id?>">
							</td>
							<td>
								<input type="text" name="uom[]" value="<?=$uom?>" readonly class="form-control uom" >
							</td>
							<td>
								<input type="text" name="hsn[]" value="<?=$hsn?>" readonly class="form-control hsn" >
							</td>
						<?php }else if($hed==2){ ?>
							<td>
								<input type="text" readonly class="form-control" value="<?php echo $descp; ?>">
								<input type="hidden" name="Particullars[]" id="Particullars" value="<?=$mat_id?>">
							</td>
							<td>
								<input type="text" readonly class="form-control" value="<?=$sub_model_name?>">
								<input type="hidden" name="submodel[]" value="<?=$bm?>">
							</td>
						<?php }else if($hed==3){ ?>							
							<td>
								<input type="text" readonly class="form-control" value="<?php echo $descp; ?>">
								<input type="hidden" name="Particullars[]" id="Particullars" value="<?=$mat_id?>">
							</td>
							<td>
								<input type="text" name="hsn[]" value="<?=$hsn?>" readonly class="form-control hsn" >
							</td>
						<?php } ?>
						<td>
							<input type="text" name="qty[]" class="form-control qty" readonly required value="<?=$qty_billed?>">
						</td> 

						<td>
							<input type="text" name="rt[]" class="form-control rt" readonly required value="<?=$rate?>">
						</td>

						<td>
							<input type="text" name="return[]" <?=$retqtystyle?> class="form-control return" value="0" onkeyup="getValues2(this)" onkeypress="return event.charCode >= 46 && event.charCode <= 57">
						</td>
						<td>
							<input type="text" name="amnt[]" class="form-control amnt" readonly>
						</td>
						<td>
							<input type="text" name="igst[]" readonly class="form-control igst" value="<?php echo $igst; ?>">
							<input type="hidden" name="igstamnt[]" class="form-control">
						</td>
						<td>
							<input type="text" name="cgst[]" readonly class="form-control cgst" value="<?php echo $cgst; ?>">
							<input type="hidden" name="cgstamnt[]" class="form-control">
						</td>
						<td>
							<input type="text" name="sgst[]" readonly class="form-control sgst" value="<?php echo $sgst; ?>">
							<input type="hidden" name="sgstamnt[]" class="form-control">
							<input type="hidden" name="gstamnt[]" class="form-control">
						</td>
						<td>
							<input type="text" name="totalamnt[]" class="form-control totalamnt" readonly>
						</td>
					</tr>
					<?php
				}
				?>
				<?php if($tot_qnt>0 && $is_debitnote_pending==""){ ?>
					<!-- <table width="100%" class="table table-bordered" border="1"> -->
						<tr>
							<td colspan="<?=$colspn-1?>" align="right" style="padding-top: 15px;"><strong>GRAND TOTAL</strong></td>
							<td align="right">
								<input type="text" readonly class="form-control" name="tam" id="tam">
							</td>
						</tr>
						<tr>
							<td colspan="<?=$colspn?>">
								<div class="form-group">
									<label for="descpp">Narration.</label>
									<textarea name="descpp" id="descpp" class="form-control" ></textarea>
								</div>
							</td>
						</tr>
						<tr>
							<td colspan="<?=$colspn?>" align="right">
								<div class="form-group">
									<input type="submit" name="submit" id="submit" value="SUBMIT" class="btn btn-primary btn-md mr-2" style="font-weight: 600;">
								</div>
							</td>
						</tr>
					<!-- </table> -->
				<?php }else if($is_debitnote_pending>0){ ?>
					<!-- <table width="100%" class="table table-bordered" border="1"> -->
						<tr>
							<td colspan="<?=$colspn?>" align="center">
								<strong style="color:brown;">! Previous Debit Notes are Pending.</strong>
							</td>
						</tr>
					<!-- </table> -->
				<?php } ?>
			</table>
			
		</div>
	</div> 
	<script>
		function getValues2(itm){
			var cu_retqty=$(itm).val();
			var cu_leftqty=$(itm).parent().parent().find('input.qty').val();
			if(Number(cu_retqty)>Number(cu_leftqty)){
				$("#errormsg").html("! Please Enter a Valid Quantity to be Returned.");
				$("#errordiv").show();
				$(itm).val(0);
				$(itm).focus();
			}else{
				$("#errormsg").html("");
				$("#errordiv").hide();
			}
			getValues(); 
		}

		function getValues() {
			var returns = 0;
			var rate = 0;
			var igsts = 0;
			var cgsts = 0;
			var sgsts = 0;
			var igval = 0;
			var cgval = 0;
			var sgval = 0;
			var gsttot = 0;
			var gdtot = 0;
			var amnts = 0;
			var tams = 0;
			var obj = document.getElementsByTagName("*");
			var tams = 0;
			for(var i=0; i<obj.length; i++) {
				if(obj[i].name == "rt[]"){
					var rate = obj[i].value;
				} 

				if(obj[i].name == "return[]"){ 
					var returns = obj[i].value;
				}

				if(obj[i].name == "amnt[]") {
					if(returns > 0 && rate > 0){
						obj[i].value = (returns*rate).toFixed(2);
						var amnts = obj[i].value;
					}
					else{
						obj[i].value = 0;
					}
				}

				if(obj[i].name == "igst[]"){ 
					var igsts = obj[i].value;
				}

				if(obj[i].name == "cgst[]"){ 
					var cgsts = obj[i].value;
				}  

				if(obj[i].name == "sgst[]"){ 
					var sgsts = obj[i].value;
				}
				if(obj[i].name == "igstamnt[]"){ 
					var igval = (parseFloat(amnts) * parseFloat(igsts))/100;
					if(returns > 0 && igval > 0){
						obj[i].value = igval; 
					}
					else{
						obj[i].value = 0;
					}
				}
				if(obj[i].name == "cgstamnt[]"){
					var cgval = (parseFloat(amnts) * parseFloat(cgsts))/100;
					if(returns > 0 && cgval > 0){
						obj[i].value = cgval; 
					}else{
						obj[i].value = 0;
					}
				}

				if(obj[i].name == "sgstamnt[]"){
					var sgval = (parseFloat(amnts) * parseFloat(sgsts))/100;
					if(returns > 0 && sgval > 0){
						obj[i].value = sgval; 
					}else{
						obj[i].value = 0;
					}
				}

				if(obj[i].name == "gstamnt[]"){
					var gsttot = (parseFloat(igval) + parseFloat(cgval) + parseFloat(sgval));
					if(returns > 0 && gsttot > 0){
						obj[i].value = gsttot; 
					}
					else{
						obj[i].value = 0;
					}
				}
				if(obj[i].name == "totalamnt[]"){
					var gdtot = (parseFloat(gsttot) + parseFloat(amnts));
					if(returns > 0 && gdtot > 0){
						obj[i].value = gdtot.toFixed(2); 
						tams += gdtot;
					}else{
						obj[i].value = 0;
					}
				}
			}
			document.getElementById('tam').value = tams.toFixed(2);

			//tams = tams + gdtot;
			//document.getElementById('tam').value = tams;

		}

		$(document).ready(function(){
			$("#submit").click(function(){
				var org = $("#org").val();	
				var ddt = $("#ddt").val();	
				var hed = $("#hed").val();	
				var nm = $("#nm").val();	
				var st = $("#st").val();
				var invno = $("#invno").val();
				//var dtyp = $("#dtyp").val();
				var descpp = $("#descpp").val();
				var isqntydefined=0;
				var isretqntinvalid=0;

				if(org ==''){
					$("#errormsg").html("! Please Select Organization");
					$("#errordiv").show();
					$("#org").focus();
					return false;
				}else if(ddt ==''){
					$("#errormsg").html("! Please Select Date");
					$("#errordiv").show();
					$("#ddt").focus();
					return false;
				}else if(hed ==''){
					$("#errormsg").html("! Please Select Head");
					$("#errordiv").show();
					$("#hed").focus();
					return false;
				}else if(hed!=1 && hed!=2 && hed!=3){
					$("#errormsg").html("! This Head is Under maintenance. Please Select another Head.");
					$("#errordiv").show();
					$("#hed").focus();
					return false;
				}else if(nm ==''){
					$("#errormsg").html("! Please Select Customer/Company");
					$("#errordiv").show();
					$("#nm").focus();
					return false;
				}else if(invno ==''){
					$("#errormsg").html("! Please Select Invoice");
					$("#errordiv").show();
					$("#invno").focus();
					return false;
				}else if(st ==''){
					$("#errormsg").html("! Please Select State Name");
					$("#errordiv").show();
					$("#st").focus();
					return false;
				}

				$(".return").each(function (item) {
					var leftqty=$(this).parent().parent().find('input.qty').val();
					if($(this).val()>0){
						isqntydefined=isqntydefined+1;
					}
					if(leftqty < Number($(this).val())){
						$(this).focus();
						isretqntinvalid=isretqntinvalid+1;
					}
		        });

		        if(isqntydefined==0 || isretqntinvalid>0){
		        	$("#errormsg").html("! Please Enter a Valid Quantity to be Returned");
		        	$("#errordiv").show();
		        	//$(this).focus();
		        	return false;
		        }else if(descpp ==''){
					$("#errormsg").html("! Please Enter Narration");
					$("#errordiv").show();
					$("#descpp").focus();
					return false;
				}else{
					return true;
				}
			});
		});


	</script>

	<?php
}
else if($action=="getUserOrgDtl"){
	$invno = $_GET['invno'];
	$hed = $_GET['hed'];
	$orgid = $_GET['orgid'];

	if($hed==1){
		$po_no=$db->shownamefromidAlt("po_no","fin_inv_proc_supplier","id=$invno");
		$sid=$db->shownamefromidAlt("sid","pur_address","id IN(SELECT bill_addrss_id FROM prj_po_order WHERE po_no = '$po_no')");
		$gst_no=$db->shownamefromidAlt("gst_no","pur_address","id IN(SELECT bill_addrss_id FROM prj_po_order WHERE po_no = '$po_no')");
	}
	else if($hed==2){
		$billstate=$db->shownamefromidAlt("billstate","fin_voucher","id=$invno");
		$compdtlqry=$db->getRecordsfromDatabase("id,sid,gst_no","pur_address","sid=$billstate AND org_id=$orgid AND addrss_type='Billing Address' AND status='1'","","");
		while($compdtlrec=$compdtlqry->fetch_assoc()){
			$cmpaddid=$compdtlrec['id'];
			$sid=$compdtlrec['sid'];
			$gst_no=$compdtlrec['gst_no'];
		}
	}
	else if($hed==3){
		$billstate=$db->shownamefromidAlt("billstate","transport_entry","id=$invno");
		$compdtlqry=$db->getRecordsfromDatabase("id,sid,gst_no","pur_address","sid=$billstate AND org_id=$orgid AND addrss_type='Billing Address' AND status='1'","","");
		while($compdtlrec=$compdtlqry->fetch_assoc()){
			$cmpaddid=$compdtlrec['id'];
			$sid=$compdtlrec['sid'];
			$gst_no=$compdtlrec['gst_no'];
		}
	}
	//echo"sid=".$sid;
	$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");

	?>
	<div class="col-md-5" style="padding: 0px;">
		<div class="form-group">
			<label for="orgstate">Organisation State</label>
			<input type="text" class="form-control" readonly value="<?=$orgstatename?>">
			<input type="hidden" name="compaddrid" value="<?=$cmpaddid?>">
		</div>
	</div>
	<div class="col-md-5" style="padding-right: 0px;">
		<div class="form-group">
			<label for="orgstate">Organisation GST No.</label>
			<input type="text" class="form-control" readonly value="<?=$gst_no?>">
		</div>
	</div>
	<?php
}
else if($action=="debitnotedtl"){
	$debid = $_REQUEST['debid'];
	$srch_head = $_REQUEST['srch_head'];
	if($srch_head==1)$usertype_name="Supplier";
	else if($srch_head==2)$usertype_name="Vendor";
	else if($srch_head==3)$usertype_name="Transporter";
	$creditqry=$db->getRecordsfromDatabase("*","debit_note_items","debitnote_id=$debid","id DESC","");
	$crednoteqry=$db->getRecordsfromDatabase("*","debit_notes","id=$debid AND user_type=$srch_head","","");
	$credcnt=$creditqry->num_rows;

	if($credcnt>0){
    	while($crenoterec=$crednoteqry->fetch_assoc()){
    		$inv_id=$crenoterec['inv_id'];
    		$cust_id=$crenoterec['user_id'];
    		$prj_id=$crenoterec['prj_id'];
    		$sub_prj_id=$crenoterec['sub_prj_id'];
    		$creditnote_no=$crenoterec['debit_note_no'];
    		if($creditnote_no=="")$cnno="XXXXXXXXXXXX";
    		else $cnno=$creditnote_no;
    		$total_amt=$crenoterec['total_amt'];
    		$total_amt_frmt=number_format((float)$total_amt, 2, '.', '');
    		$narration=$crenoterec['narration'];
    		$narr2=$crenoterec['narr2'];
    		$return_date=$crenoterec['return_date'];
    		$to_org_id=$crenoterec['org_id'];
    		$head_id=$crenoterec['user_type'];
    		$status=$crenoterec['status'];
    		$created_by=$crenoterec['created_by'];
    		$format_return_date=date("d M Y",strtotime($return_date));
    		if($status==1){
    			$stname="Approved";
    			$ststyle="success";
    		}else if($status==-1){
    			$stname="! Pending";
    			$ststyle="warning";    			
    		}else{
    			$stname="! Rejected";
    			$ststyle="danger";
    		}

    		//==============
    			if($srch_head==1){
    				$compdtlqry2=$db->getRecordsfromDatabase("supplier_name,supplier_address,sup_tin_no,bilstate","prj_supplier","id=$cust_id","","");
	    			while($compdtlrec2=$compdtlqry2->fetch_assoc()){
	    				$user_sid=$compdtlrec2['bilstate'];
	    				$user_name=$compdtlrec2['supplier_name'];
	    				$user_address=$compdtlrec2['supplier_address'];
	    				$gstin=$compdtlrec2['sup_tin_no'];
	    			}
    				$invoice_no=$db->shownamefromidAlt("challan_no","fin_inv_proc_supplier","id=$inv_id");
    				$po_no=$db->shownamefromidAlt("po_no","fin_inv_proc_supplier","id=$inv_id");
    				$billstate=$db->shownamefromidAlt("sid","pur_address","id IN(SELECT bill_addrss_id FROM prj_po_order WHERE po_no = '$po_no')");
    				//$billstate=$db->shownamefromidAlt("billstate","fin_voucher","id=$inv_id");
    			}
    			else if($srch_head==2){
    				$compdtlqry2=$db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no,bilstate","prj_vendor","id=$cust_id","","");
	    			while($compdtlrec2=$compdtlqry2->fetch_assoc()){
	    				$user_sid=$compdtlrec2['bilstate'];
	    				$user_name=$compdtlrec2['vendor_name'];
	    				$user_address=$compdtlrec2['vendor_address'];
	    				$gstin=$compdtlrec2['tin_no'];
	    			}
    				$invoice_no=$db->shownamefromidAlt("invno","fin_voucher","id=$inv_id");
    				$billstate=$db->shownamefromidAlt("billstate","fin_voucher","id=$inv_id");
    			}
    			else if($srch_head==3){
    				$compdtlqry2=$db->getRecordsfromDatabase("transport_name,transport_address,gstin,bilstate","prj_transport","id=$cust_id","","");
	    			while($compdtlrec2=$compdtlqry2->fetch_assoc()){
	    				$user_sid=$compdtlrec2['bilstate'];
	    				$user_name=$compdtlrec2['transport_name'];
	    				$user_address=$compdtlrec2['transport_address'];
	    				$gstin=$compdtlrec2['gstin'];
	    			}
    				$invoice_no=$db->shownamefromidAlt("invno","transport_entry","id=$inv_id");
    				$billstate=$db->shownamefromidAlt("billstate","transport_entry","id=$inv_id");
    				//$prjname=$db->shownamefromidAlt("pname","prj_project","id=$prj_id");
    				//$prjname=ucwords(strtolower($prjname));
    				$subprjname=$db->shownamefromidAlt("spname","prj_subproject","id=$sub_prj_id");
    				$subprjname=ucwords(strtolower($subprjname));
    			}

    			$compdtlqry=$db->getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no","pur_address","sid=$billstate AND org_id=$to_org_id AND addrss_type='Billing Address' AND status='1'","","");
    			$orgadd=array();
    			while($compdtlrec=$compdtlqry->fetch_assoc()){
    				$sid=$compdtlrec['sid'];
    				$gst_no=$compdtlrec['gst_no'];
    				$orgadd[]=$compdtlrec['addrs_1'];
    				$orgadd[]=$compdtlrec['addrs_2'];
    				$orgadd[]=$compdtlrec['addrs_3'];
    			}
    			$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");
    			$orgadd=array_filter($orgadd);
    			$orgaddress=implode(',', $orgadd);    			

    			$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
    			$user_state=$db->shownamefromidAlt("sname","prj_state","id=$user_sid");
    			$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
    		//==============
    		
    	}
    } ?>
    <style type='text/css'>
        .addrs{width: 30%;word-wrap: break-word;vertical-align: top;}
    </style>
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload2.php">
    				<input type="hidden" name="action" value="vDbnDtl">
    				<input type="hidden" name="usrtype" value="<?=$srch_head?>">
    				<input type="hidden" name="debid" value="<?=$debid?>">
    				<input type="hidden" name="inv_id" value="<?=$inv_id?>">
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="vDbnDtl">
    				<input type="hidden" name="usrtype" value="<?=$srch_head?>">
    				<input type="hidden" name="debid" value="<?=$debid?>">
    				<input type="hidden" name="inv_id" value="<?=$inv_id?>">
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>
    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="3"><strong>Debit Note Details</strong></td></tr>
				<tr>
					<td>
						<strong>Debit Note No : </strong><?=$cnno?><br>
						<!-- <strong>Head : </strong><?=$usertype_name?><br> -->
						<strong>Invoice No : </strong><?=$invoice_no?><br>
						<!-- <strong>Challan No : </strong><?=$challan_no?><br> -->
						<strong>Return Date : </strong><?=$format_return_date?><br>
						<strong>Entered By : </strong><?=$fullname?><br>
						<!-- <strong>Project : </strong><?=$prjname?><br> -->
						<?php if($srch_head==3){ ?><strong>Sub Project : </strong><?=$subprjname?><?php } ?>
					</td>
					<td class="addrs">
						<strong>Organisation</strong><br>
						<?=$organisation?><br>
						<?=$orgaddress?><br>
						<!-- <?=$orgstatename?><br> -->
						<strong>GST No : </strong><?=$gst_no?>
					</td>
					<td class="addrs">
						<strong><?=$usertype_name?></strong><br>
						<?=$user_name?><br>
						<?=$user_address?><br>
						<!-- <?=$user_state?><br> -->
						<strong>GST No : </strong><?=$gstin?>
					</td>
					
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<?php if($srch_head==1){ ?>
							<th width="15%" align="center">Particulars</th>
							<th width="7%" align="center">HSN</th>
							<th width="7%" align="center">UOM</th>
						<?php }else if($srch_head==2){ ?>
							<th width="15%" align="center">Sub Project</th>
							<th width="14%" align="center">B.M.</th>
						<?php }else if($srch_head==3){ ?>
							<th width="20%" align="center">Transporting</th>
							<th width="9%" align="center">HSN</th>
						<?php } ?>
						<th width="8%" class="alright">Quantity Returned</th>
						<th width="8%" class="alright">Rate per Quantity</th>
						<th width="10%" class="alright">Taxable Value</th>
						<th width="10%" class="alright">IGST</th>
						<th width="10%" class="alright">CGST</th>
						<th width="10%" class="alright">SGST</th>
						<th width="10%" class="alright">Amount</th>
					</tr>
				</thead>
				<tbody>	
					<?php 
					$sl = 0;
					$tot_qnt=0;

					if($credcnt>0){
						$tot_taxable=0;
						$tot_igst=0;
						$tot_cgst=0;
						$tot_sgst=0;
				    	while($creditrec=$creditqry->fetch_assoc()){
				    		$id=$creditrec['id'];
				    		$creditnote_id=$creditrec['debitnote_id'];
				    		$mat_id=$creditrec['mat_id'];
				    		if($srch_head==1){
				    			$colsppn=11;
					    		$model_name=$db->shownamefromidAlt("descp","fin_inv_proc_meterial","id=$mat_id");
					    		$hsn=$creditrec['hsn'];
					    		$uom=$creditrec['uom'];
					    	}
				    		else if($srch_head==2){
				    			$colsppn=10;
				    			$sub_mat_id=$creditrec['sub_mat_id'];
					    		$model_name=$db->shownamefromidAlt("spname","prj_subproject","id=$mat_id");
					    		$sub_model_name=$db->shownamefromidAlt("sub_bms","prj_sub_bms","id=$sub_mat_id");
					    	}
				    		else if($srch_head==3){
				    			$colsppn=10;
					    		$model_name=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$mat_id");
					    		$hsn=$creditrec['hsn'];
					    	}
				    		$model_name=ucwords(strtolower($model_name));
				    		//$uom=$db->shownamefromidAlt("uom","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id");
				    		//$hsn=$db->shownamefromidAlt("hsn","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id");
				    		//$rate=$db->shownamefromidAlt("rate","crmwtp_po_items","id=$po_id");
				    		
				    		$ret_qty=$creditrec['ret_qty'];
				    		$rate_per_qty=$creditrec['rate_per_qty'];
				    		$tot_taxable+=$ret_qty_amt=$creditrec['ret_qty_amt'];
				    		$igst=$creditrec['igst'];
				    		if($igst>0){
				    			$igst_amnt=($igst/100)*$ret_qty_amt;
				    			$tot_igst+=$igst_amnt=number_format((float)$igst_amnt, 2, '.', '');
				    		}else $igst_amnt='0.00';
				    		$cgst=$creditrec['cgst'];
				    		if($cgst>0){
				    			$cgst_amnt=($cgst/100)*$ret_qty_amt;
				    			$tot_cgst+=$cgst_amnt=number_format((float)$cgst_amnt, 2, '.', '');
				    		}else $cgst_amnt='0.00';
				    		$sgst=$creditrec['sgst'];
				    		if($sgst>0){
				    			$sgst_amnt=($sgst/100)*$ret_qty_amt;
				    			$tot_sgst+=$sgst_amnt=number_format((float)$sgst_amnt, 2, '.', '');
				    		}else $sgst_amnt='0.00';
				    		$total=$creditrec['total'];
				    		$tot_qnt+=$total;
				    		$sl++;
				    		?>
				    		<tr>
				    			<td><?=$sl?></td>
				    			<td><?=$model_name?></td>
				    			<?php if($srch_head==2){ ?>
				    				<td><?=$sub_model_name?></td>
				    			<?php }else if($srch_head==1 || $srch_head==3){ ?>
				    				<td><?=$hsn?></td>
				    			<?php }if($srch_head==1){ ?>
				    				<td><?=$uom?></td>
				    			<?php } ?>
				    			<td class="alright"><?=$ret_qty?></td>
				    			<td class="alright">&#8377;<?=$rate_per_qty?></td>
				    			<td class="alright">&#8377;<?=$ret_qty_amt?></td>
				    			<td class="alright">
				    				&#8377;<?php if($igst>0)echo $igst_amnt."<br>@".(int)$igst."%";
				    				else echo $igst; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($cgst>0)echo $cgst_amnt."<br>@".(int)$cgst."%";
				    				else echo $cgst; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($sgst>0)echo $sgst_amnt."<br>@".(int)$sgst."%";
				    				else echo $sgst; ?>
				    			</td>
				    			<td class="alright">&#8377;<?=$total?></td>
				    		</tr>
				    		<?php
				    	}
				    	$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
				    	$tot_taxable=number_format((float)$tot_taxable, 2, '.', '');
				    	$tot_igst=number_format((float)$tot_igst, 2, '.', '');
				    	$tot_cgst=number_format((float)$tot_cgst, 2, '.', '');
				    	$tot_sgst=number_format((float)$tot_sgst, 2, '.', '');
				    	$tot_qnt_frmt=number_format((float)$tot_qnt, 2, '.', '');
				    	$tot_gst=number_format((float)$tot_gst, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="<?=$colsppn-5?>" class="alright"><strong>Total</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_igst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_cgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_sgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="<?=$colsppn-1?>" class="alright"><strong>Total Taxable</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="<?=$colsppn-1?>" class="alright"><strong>Total GST</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_gst?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="<?=$colsppn-1?>" class="alright"><strong>Total Amount</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="<?=$colsppn?>"><strong>Narration : </strong><?=$narration?></td>
				    	</tr>
				    	<?php if($status==1){ ?>
				    		<tr>
				    			<td colspan="<?=$colsppn?>"><strong>Narration 2 : </strong><?=$narr2?></td>
				    		</tr>
				    	<?php } ?>
				    	<tr>
				    		<td colspan="<?=$colsppn?>">
				    			<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
				    			  	<strong><?=$stname?></strong>
				    			</div>
				    		</td>
				    	</tr>
				    	<?php if($status==-1){ ?>
					    	<tr class="noprint">
					    		<td colspan="<?=$colsppn?>">
					    			<form name="apprform" method="POST">
					    				<div class="form-group">
					    					<label for="narr2">Narration 2</label>
					    					<textarea name="narr2" id="narr2" class="form-control"></textarea>
					    				</div>
					    				<div class="form-group" style="padding:0px;">
					    					<div class="col-md-10">
					    						<div id="errordiv" style="display:none;">
						    						<strong style="color:red;font-size: 12px;" id="errormsg"></strong>
						    					</div>
					    					</div>
					    					<div class="col-md-2" align="right" style="padding: 0px;">
						    					<input type="button" class="btn btn-info" name="approveDN" value="Update" onclick="approveDebitnote(<?=$debid?>,<?=$srch_head?>)">
						    				</div>
					    				</div>
					    			</form>					    			
					    		</td>
					    	</tr>
				    	<?php }
				    }else{ ?>
				    	<tr>
				    		<td colspan="<?=$colsppn?>" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php } ?>
			    </tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;} .addrs{width: 30%;word-wrap: break-word;vertical-align: top;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}

		function approveDebitnote(debid,srch_head){
			var narr2=$("#narr2").val();
			if(narr2==""){
				$("#errormsg").html("! Narration 2 Required");
				$("#errordiv").show();
				$("#narr2").focus();
				return false;
			}else{
				$("#errormsg").html("");
				$("#errordiv").hide();
				var isconfirm=confirm("Are you sure to Approve the Debit Note ?");
				if(isconfirm==true){
					$.ajax({
						url: "util2.php",
						type: "POST",
						data: {action : "DbnApproval",debid:debid,srch_head:srch_head,narr2:narr2},
						success: function(res){
						    $(".modal-body").html(res);
						}
					});
				}	
			}			
		}
	</script>
	<?php
}
else if($action=="DbnApproval"){
	$debid = $_REQUEST['debid'];

	//============Approval=============
	$dbdate=$db->shownamefromidAlt("return_date","debit_notes","id=$debid");
	$dbyear=date("Y",strtotime($dbdate));
	$creditnocount=$db->shownamefromidAlt("COUNT(debit_note_no)","debit_notes","status=1 AND YEAR(return_date)=$dbyear");
	$nextcreditnocount=$creditnocount+1;
	$updatepost['debit_note_no']="DBN".date("y",strtotime($dbdate)).sprintf('%06d', $nextcreditnocount);
	$updatepost['narr2'] = $_REQUEST['narr2'];
	$updatepost['status'] = 1;//Approved
	$updatepost['approved_by'] = $_SESSION['ERP_SESS_ID'];
	$updatepost['updated'] = date("Y-m-d H:i:s");
	$updateqry=$db->updaterecord($updatepost,"debit_notes","id=$debid");
	//============Approval=============

	$srch_head = $_REQUEST['srch_head'];
	if($srch_head==1)$usertype_name="Supplier";
	else if($srch_head==2)$usertype_name="Vendor";
	else if($srch_head==3)$usertype_name="Transporter";
	else if($srch_head==4)$usertype_name="Employee";
	$creditqry=$db->getRecordsfromDatabase("*","debit_note_items","debitnote_id=$debid","id DESC","");
	$crednoteqry=$db->getRecordsfromDatabase("*","debit_notes","id=$debid","","");
	$credcnt=$creditqry->num_rows;
	if($credcnt>0){
    	while($crenoterec=$crednoteqry->fetch_assoc()){
    		$inv_id=$crenoterec['inv_id'];
    		$cust_id=$crenoterec['user_id'];
    		$creditnote_no=$crenoterec['debit_note_no'];
    		if($creditnote_no=="")$cnno="XXXXXXXXXXXX";
    		else $cnno=$creditnote_no;
    		$total_amt=$crenoterec['total_amt'];
    		$total_amt_frmt=number_format((float)$total_amt, 2, '.', '');
    		$narration=$crenoterec['narration'];
    		$return_date=$crenoterec['return_date'];
    		$to_org_id=$crenoterec['org_id'];
    		$head_id=$crenoterec['user_type'];
    		$status=$crenoterec['status'];
    		$created_by=$crenoterec['created_by'];
    		$format_return_date=date("d M Y",strtotime($return_date));
    		if($status==1){
    			$stname="Approved";
    			$ststyle="success";
    		}else if($status==-1){
    			$stname="! Pending";
    			$ststyle="warning";    			
    		}else{
    			$stname="! Rejected";
    			$ststyle="danger";
    		}

    		$billstate=$db->shownamefromidAlt("billstate","fin_voucher","id=$inv_id");

    		//==============
    			$compdtlqry=$db->getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no","pur_address","sid=$billstate AND org_id=$to_org_id AND addrss_type='Billing Address' AND status='1'","","");
    			$orgadd=array();
    			while($compdtlrec=$compdtlqry->fetch_assoc()){
    				$sid=$compdtlrec['sid'];
    				$gst_no=$compdtlrec['gst_no'];
    				$orgadd[]=$compdtlrec['addrs_1'];
    				$orgadd[]=$compdtlrec['addrs_2'];
    				$orgadd[]=$compdtlrec['addrs_3'];
    			}
    			$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");
    			$orgadd=array_filter($orgadd);
    			$orgaddress=implode(',', $orgadd);
    			
    			$compdtlqry2=$db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no,bilstate","prj_vendor","id=$cust_id","","");
    			while($compdtlrec2=$compdtlqry2->fetch_assoc()){
    				$user_sid=$compdtlrec2['bilstate'];
    				$user_name=$compdtlrec2['vendor_name'];
    				$user_address=$compdtlrec2['vendor_address'];
    				$gstin=$compdtlrec2['tin_no'];
    			}

    			$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
    			$invoice_no=$db->shownamefromidAlt("invno","fin_voucher","id=$inv_id");
    			$user_state=$db->shownamefromidAlt("sname","prj_state","id=$user_sid");
    			$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
    		//==============
    		
    	}
    } ?>    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload2.php">
    				<input type="hidden" name="action" value="vDbnDtl">
    				<input type="hidden" name="usrtype" value="<?=$srch_head?>">
    				<input type="hidden" name="debid" value="<?=$debid?>">
    				<input type="hidden" name="inv_id" value="<?=$inv_id?>">
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="vDbnDtl">
    				<input type="hidden" name="usrtype" value="<?=$srch_head?>">
    				<input type="hidden" name="debid" value="<?=$debid?>">
    				<input type="hidden" name="inv_id" value="<?=$inv_id?>">
    				<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
    			</form>
    		</div>
    		<div class="col-md-1" align="right" style="padding-left:0px;">
    			<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
    		</div>
    	</div>
    </div>    
	<div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
		<!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
		<div class="panel-body" style="padding:5px;">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="3"><strong>Debit Note Details</strong></td></tr>
				<tr>
					<td>
						<strong>Debit Note No : </strong><?=$cnno?><br>
						<!-- <strong>Head : </strong><?=$usertype_name?><br> -->
						<strong>Invoice No : </strong><?=$invoice_no?><br>
						<!-- <strong>Challan No : </strong><?=$challan_no?><br> -->
						<strong>Return Date : </strong><?=$format_return_date?><br>
						<strong>Entered By : </strong><?=$fullname?><br>
					</td>
					<td>
						<strong>Organisation</strong><br>
						<?=$organisation?><br>
						<?=$orgaddress?><br>
						<!-- <?=$orgstatename?><br> -->
						<strong>GST No : </strong><?=$gst_no?>
					</td>
					<td>
						<strong><?=$usertype_name?></strong><br>
						<?=$user_name?><br>
						<?=$user_address?><br>
						<!-- <?=$user_state?><br> -->
						<strong>GST No : </strong><?=$gstin?>
					</td>
					
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<thead>
					<tr class="success">
						<th width="5%" align="center">S/N</th>
						<th width="15%" align="center">Sub Project</th>
						<th width="14%" align="center">B.M.</th>
						<th width="8%" class="alright">Quantity Returned</th>
						<th width="8%" class="alright">Rate per Quantity</th>
						<th width="10%" class="alright">Taxable Value</th>
						<th width="10%" class="alright">IGST</th>
						<th width="10%" class="alright">CGST</th>
						<th width="10%" class="alright">SGST</th>
						<th width="10%" class="alright">Amount</th>
					</tr>
				</thead>
				<tbody>	
					<?php 
					$sl = 0;
					$tot_qnt=0;

					if($credcnt>0){
						$tot_taxable=0;
						$tot_igst=0;
						$tot_cgst=0;
						$tot_sgst=0;
				    	while($creditrec=$creditqry->fetch_assoc()){
				    		$id=$creditrec['id'];
				    		$creditnote_id=$creditrec['debitnote_id'];
				    		$mat_id=$creditrec['mat_id'];
				    		$sub_mat_id=$creditrec['sub_mat_id'];
				    		$model_name=$db->shownamefromidAlt("spname","prj_subproject","id=$mat_id");
				    		$sub_model_name=$db->shownamefromidAlt("sub_bms","prj_sub_bms","id=$sub_mat_id");
				    		
				    		//$uom=$db->shownamefromidAlt("uom","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id");
				    		//$hsn=$db->shownamefromidAlt("hsn","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id");
				    		//$rate=$db->shownamefromidAlt("rate","crmwtp_po_items","id=$po_id");
				    		$ret_qty=$creditrec['ret_qty'];
				    		$rate_per_qty=$creditrec['rate_per_qty'];
				    		$tot_taxable+=$ret_qty_amt=$creditrec['ret_qty_amt'];
				    		$igst=$creditrec['igst'];
				    		if($igst>0){
				    			$igst_amnt=($igst/100)*$ret_qty_amt;
				    			$tot_igst+=$igst_amnt=number_format((float)$igst_amnt, 2, '.', '');
				    		}else $igst_amnt='0.00';
				    		$cgst=$creditrec['cgst'];
				    		if($cgst>0){
				    			$cgst_amnt=($cgst/100)*$ret_qty_amt;
				    			$tot_cgst+=$cgst_amnt=number_format((float)$cgst_amnt, 2, '.', '');
				    		}else $cgst_amnt='0.00';
				    		$sgst=$creditrec['sgst'];
				    		if($sgst>0){
				    			$sgst_amnt=($sgst/100)*$ret_qty_amt;
				    			$tot_sgst+=$sgst_amnt=number_format((float)$sgst_amnt, 2, '.', '');
				    		}else $sgst_amnt='0.00';
				    		$total=$creditrec['total'];
				    		$tot_qnt+=$total;
				    		$sl++;
				    		?>
				    		<tr>
				    			<td><?=$sl?></td>
				    			<td><?=$model_name?></td>
				    			<td><?=$sub_model_name?></td>
				    			<td class="alright"><?=$ret_qty?></td>
				    			<td class="alright">&#8377;<?=$rate_per_qty?></td>
				    			<td class="alright">&#8377;<?=$ret_qty_amt?></td>
				    			<td class="alright">
				    				&#8377;<?php if($igst>0)echo $igst_amnt."<br>@".(int)$igst."%";
				    				else echo $igst; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($cgst>0)echo $cgst_amnt."<br>@".(int)$cgst."%";
				    				else echo $cgst; ?>
				    			</td>
				    			<td class="alright">
				    				&#8377;<?php if($sgst>0)echo $sgst_amnt."<br>@".(int)$sgst."%";
				    				else echo $sgst; ?>
				    			</td>
				    			<td class="alright">&#8377;<?=$total?></td>
				    		</tr>
				    		<?php
				    	}
				    	$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
				    	$tot_taxable=number_format((float)$tot_taxable, 2, '.', '');
				    	$tot_igst=number_format((float)$tot_igst, 2, '.', '');
				    	$tot_cgst=number_format((float)$tot_cgst, 2, '.', '');
				    	$tot_sgst=number_format((float)$tot_sgst, 2, '.', '');
				    	$tot_qnt_frmt=number_format((float)$tot_qnt, 2, '.', '');
				    	$tot_gst=number_format((float)$tot_gst, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="5" class="alright"><strong>Total</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_igst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_cgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_sgst?></strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="9" class="alright"><strong>Total Taxable</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="9" class="alright"><strong>Total GST</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_gst?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="9" class="alright"><strong>Total Amount</strong></td>
				    		<td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10"><strong>Narration : </strong><?=$narration?></td>
				    	</tr>
				    	<tr>
				    		<td colspan="10">
				    			<div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
				    			  	<strong><?=$stname?></strong>
				    			</div>
				    		</td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="10" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php } ?>
			    </tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript">
		function printit(){
			var divToPrint=document.getElementById('divtoprint');
			var newWin=window.open('','Print-Window');
			newWin.document.open();
			newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
			newWin.document.close();
			setTimeout(function(){newWin.close();},10);
		}

		$('#myModal').on('hide.bs.modal', function () {
		  	//hidden.bs.modal
		  	location.reload();
		});
	</script>
	<?php
}
?>