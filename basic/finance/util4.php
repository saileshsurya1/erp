<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);

ini_set('display_errors', 1);
 ini_set('display_startup_errors', 1);
 error_reporting(E_ALL);
//======================================================================================
# Module Name: Finance Module
# Page Name: util4.php
# About Page: This page is used for Functionalities of tds Ledger,Epf Finance Reports.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2022-04-26
# Modification By: Sandeep Kumar Jena
# Modification Date: 2022-12-07
# Linked Page(s): finreport.php, dbFunctions.php, etc
# Database Tables: fin_voucher, fin_voucher_details, etc
//======================================================================================

//=======functions for Vendor, transporter and employees financial report.
$action=$_REQUEST['action'];
if($action=="genoptions"){ //general ledger
	$custqry=$db->getRecordsfromDatabase("id,subtypenm","fin_grouping_subtype","(lnkwith='Indivisual' OR lnkwith='') AND status='1'","subtypenm ASC","");
	$credcnt=$custqry->num_rows;
	//echo"credcnt=".$credcnt;exit();
	if($credcnt>0){
		?>
		<select name="custid" id="custid" class="form-control select2" onchange="userfilter()">
			<option value="">Select Head</option><?php
			$sl=0;
	    	while($custrec=$custqry->fetch_assoc()){
	    		$id=$custrec['id'];
	    		$subtypenm=$custrec['subtypenm'];
	    		$subtypenm=ucwords(strtolower($subtypenm));
	    		if($custid==$id)$sell="selected";
	    		else $sell="";
	    		?>
	    		<option value="<?=$id?>" <?=$sell?>><?=$subtypenm?></option>
	    		<?php
	    	}
    	?></select>
    	<script type="text/javascript">
			$(document).ready(function() { 
				$('.select2').select2();
			});
		</script>
		<?php
    }
}
else if($action=="tdsvendoptions"){
	
	$custid = $_REQUEST['custid'] ?? '';
	$orgns = $_REQUEST['orgns'];

	if($custid!="")$custstmt="AND vendornm=$custid";
	else $custstmt="";

	if($orgns==1000){
		$orgstmt1="";
	}else{
		$orgstmt1="AND org=$orgns";
	}

	$custqry=$db->getRecordsfromDatabase("id,vendor_name","prj_vendor","id IN(SELECT vendornm FROM fin_voucher WHERE status=1 $orgstmt1 AND is_tds='1' $custstmt)","vendor_name ASC","");
	$credcnt=$custqry->num_rows;

	if($credcnt>0){
		?>
		<select name="custid" id="custid" class="form-control select2" onchange="userfilter()">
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
    		<?php } ?>
		</select>
		<script type="text/javascript">
			$(document).ready(function() { 
				$('.select2').select2();
			});
		</script>
		<?php
    }
}
else if($action=="tdscolloptions"){
	$cstmrtype = $_REQUEST['cstmrtype'];
	$custid = $_REQUEST['custid'] ?? '';
	$orgns = $_REQUEST['orgns'];
	$fdts = $_REQUEST['fdts'];
	$fdts=date("Y-m-d",strtotime($fdts));
	$tdts = $_REQUEST['tdts'];
	$tdts=date("Y-m-d",strtotime($tdts));
	// if($cstmrtype!="")$typstmt="AND cstmrtype='$cstmrtype'";
	// else $typstmt="";
	$companynm=$db->shownamefromidAlt("companynm","fin_customers","id=$custid");

	if($custid!="")$custstmt="AND companynm='$companynm'";
	else $custstmt="";

	if($orgns==1000){
		//$organisation="All";
		$orgstmt="";
	}else{
		$orgstmt="AND a.orgn=$orgns";
		//$organisation=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
	}

	$custqry=$db->getRecordsfromDatabase("id,companynm","fin_customers","companynm IN(SELECT a.client_name FROM prj_billprint a
	LEFT JOIN coll_collection b ON a.id=b.bill_id
	LEFT JOIN coll_cllt_deduction c ON c.unique_id=b.unique_id
	WHERE c.collt_deduction=59 AND a.approve_status='7' $orgstmt) $custstmt","companynm ASC","");

	//$custqry=$db->getRecordsfromDatabase("id,vendor_name","prj_vendor","id IN(SELECT vendornm FROM fin_voucher WHERE status=3 AND org=$orgns AND is_tds='1' $custstmt)","vendor_name ASC","");
	$credcnt=$custqry->num_rows;

	if($credcnt>0){
		?>
		<select name="custid" id="custid" class="form-control" onchange="userfilter()">
			<option value="">Select Customer</option><?php
			$sl=0;
	    	while($custrec=$custqry->fetch_assoc()){
	    		$id=$custrec['id'];
	    		$companynm=$custrec['companynm'];
	    		$companynm=ucwords(strtolower($companynm));
	    		if($custid==$id)$sell="selected";
	    		else $sell="";
	    		?>
	    		<option value="<?=$id?>" <?=$sell?>><?=$companynm?></option>
    		<?php } ?>
		</select><?php
    }
}
else if($action=="tdssaloptions"){
	$cstmrtype = $_REQUEST['cstmrtype'];
	$custid = $_REQUEST['custid'] ?? '';
	$orgns = $_REQUEST['orgns'];
	if($custid!="")$custstmt="AND id='$custid'";
	else $custstmt="";

	if($orgns==1000){
		//$orgnname="All";
		$orgstmt="";
	}else{
		$orgstmt="AND org_id=$orgns";
		//$orgnname=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
	}

	$custqry=$db->getRecordsfromDatabase("id,fullname","mstr_emp","id IN(SELECT emp_name FROM hr_employee_service_register WHERE id IN(SELECT emp_srvc_reg_id FROM hr_monthly_deduction WHERE appr_status='3' AND status='1' $orgstmt)) $custstmt","fullname ASC","");
	$credcnt=$custqry->num_rows;

	if($credcnt>0){
		?>
		<select name="custid" id="custid" class="form-control" onchange="userfilter()">
			<option value="">Select Customer</option><?php
			$sl=0;
	    	while($custrec=$custqry->fetch_assoc()){
	    		$id=$custrec['id'];
	    		$fullname=$custrec['fullname'];
	    		$fullname=ucwords(strtolower($fullname));
	    		if($custid==$id)$sell="selected";
	    		else $sell="";
	    		?>
	    		<option value="<?=$id?>" <?=$sell?>><?=$fullname?></option>
    		<?php } ?>
		</select><?php
    }
}
else if($action=="tdslist4ledger"){
	
	$us_type = $_REQUEST['us_type'] ?? '';
	$cstmrtype = $_REQUEST['cstmrtype'] ?? '';
	$custid = $_REQUEST['custid'] ?? '';
	$orgns = $_REQUEST['orgns'] ?? '';
	$fmdate = $_REQUEST['fdts'];
	$fdts=date("Y-m-d",strtotime($fmdate));
	$todate = $_REQUEST['tdts'];
	$tdts=date("Y-m-d",strtotime($todate));
	if(isset($cstmrtype) && $cstmrtype!="")$typstmt="AND cstmrtype='$cstmrtype'";
	else $typstmt="";
	if($custid!="")$custstmt="AND vendornm=$custid";
	else $custstmt="";
	
	if($orgns==1000){
		$orgnname="All";
		$orgstmt="";
	}else{
		$orgstmt=" AND org=$orgns";
		$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
	}


	$custqry=$db->getRecordsfromDatabase("id,vendor_name,cstmrtype,tin_no,vendor_contact,vendor_pan","prj_vendor","id IN(SELECT vendornm FROM fin_voucher WHERE status=1 $orgstmt AND is_tds=1 $custstmt)","vendor_name ASC","");
	$credcnt=$custqry->num_rows;
	//print_r($credcnt);exit();
	?>
	<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
		<form id="cfr_frm" method="POST">
			<input type="hidden" id="from_date" name="from_date" value="<?=$fdts?>">
			<input type="hidden" id="to_date" name="to_date" value="<?=$tdts?>">
			<input type="hidden" id="orgns" name="orgns" value="<?=$orgns?>">
			<input type="hidden" id="cust_id" name="cust_id">
		</form>

		<form method="POST" id="excelpdfrm3">
			<input type="hidden" name="action" id="action" value="tdslist4ledger">
			<input type="hidden" id="us_type" name="us_type" value="<?=$us_type?>">
			<input type="hidden" id="organisation_id2" name="organisation_id" value="">
			<input type="hidden" id="frm_date2" name="frm_date" value="">
			<input type="hidden" id="t_date2" name="t_date" value="">
			<input type="hidden" id="c_id2" name="c_id" value="">
			<input type="hidden" id="section_id" name="section_id" value="">
		</form>

		<script type="text/javascript">//$('#mdfr').DataTable();</script>
		<table class="table table-hover table-bordered" id="mdfr" width="100%">
		    <thead>
		    	<tr>
		    	    <td colspan="3" align="center">
		    	        <strong>Period : </strong><?=$fmdate?> to <?=$todate?>
		    	    </td>
		    	    <td colspan="2" align="center">
		    	        <strong>Organisation : </strong><?=$orgnname?>
		    	    </td>
		    	</tr>
				<tr class="info">
					<th>S/N</th>
					<th>Vendor Name</th>
					<th>PAN No</th>
					<th>Section</th>
					<th style="text-align: right;width:10%;">Amount</th>
				</tr>
		    </thead>
		    <tbody>
				<?php

				if($credcnt>0){
					$sl=0;
					$all_tot_tds_amount=0;
					$rec=0;
			    	while($custrec=$custqry->fetch_assoc()){
			    		$id=$custrec['id'];
			    		$vendor_name=$custrec['vendor_name'];
			    		$vendor_name=ucwords(strtolower($vendor_name));
			    		$vendor_pan=$custrec['vendor_pan'];

			    		$en_ledgdtls=$db->getTDSVendLdgrStmt($fdts,$tdts,$orgns,$id);
			    		$ledgdtls = json_decode($en_ledgdtls, true);

                        $filter_ledg_array = $ledgdtls['filter_ledg_array'][$id] ?? [];

			    		$cntsec=count($filter_ledg_array);
			    		$rec+=$cntsec;
			    		//echo"cntsec=".$cntsec;
			    		//echo'<pre>';print_r($filter_ledg_array);echo"</pre>";    		
			    		$sl++;   			
		    			
		    			$ssl=0;
		    			foreach ($filter_ledg_array as $tdshdid => $invcsed) {
		    				$sec_tds_amount=0;
		    				$netsec_tds_amount=0;
		    				foreach ($invcsed as $key => $invcs) {
			    				$netsec_tds_amount+=$sec_tds_amount=$invcs['tdsamnt'];
			    				$all_tot_tds_amount+=$sec_tds_amount;
			    				$subtypenm=$invcs['subtypenm'];
			    				$netsec_tds_amount=number_format((float)$netsec_tds_amount, 2, '.', '');
	    				 	}
				    		?>
				    		<tr>
				    			<?php if($ssl==0){ ?>
					    			<td rowspan="<?=$cntsec?>"><?=$sl?></td>
					    			<td rowspan="<?=$cntsec?>"><?=$vendor_name?></td>
					    			<td rowspan="<?=$cntsec?>"><?=$vendor_pan?></td>
				    			<?php } ?>
	 		    				<td><a onclick="showTdsVenDtl(<?=$id?>,<?=$tdshdid?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?=$subtypenm?></a></td>
	 		    				<td align="right">&#8377;<strong><?=$netsec_tds_amount?></strong></td>
	 		    			</tr>
 	    					<?php 
 	    					$ssl++;
 	    				}		    		
			    	}
			    	$all_tot_tds_amount=number_format((float)$all_tot_tds_amount, 2, '.', '');

			    	if($rec>0){ ?>
				    	<tr>
				    		<td colspan="4" align="right"><strong>TOTAL</strong></td>
				    		<td align="right">&#8377;<strong><?=$all_tot_tds_amount?></strong></td>
				    	</tr>
			    	<?php }else{ ?>
				    	<tr>
				    		<td colspan="5" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php }
		    	}else{ ?>
		    		<tr>
		    			<td colspan="5" align="center">
		    				<strong style="color:red;">! No Record Found</strong>
		    			</td>
		    		</tr>
		    	<?php } ?>
			</tbody>
		</table>
	</div>
	<?php
}
else if($action=="tdsRecLst4Ldgr"){
	
	$us_type = $_REQUEST['us_type'];
	$cstmrtype = $_REQUEST['cstmrtype'];
	$custid = $_REQUEST['custid'] ?? '';
	$orgns = $_REQUEST['orgns'];
	$fmdate = $_REQUEST['fdts'];
	$fdts=date("Y-m-d",strtotime($fmdate));
	$todate = $_REQUEST['tdts'];
	$tdts=date("Y-m-d",strtotime($todate));
	if(isset($cstmrtype) && $cstmrtype!="")$typstmt="AND cstmrtype='$cstmrtype'";
	else $typstmt="";

	$companynm=$db->shownamefromidAlt("companynm","fin_customers","id=$custid");
	//$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

	if($orgns==1000){
		$orgnname="All";
		$orgstmt="";
	}else{
		$orgstmt="AND a.orgn=$orgns";
		$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
	}

	if($custid!="")$custstmt="AND companynm='$companynm'";
	else $custstmt="";

	$custqry=$db->getRecordsfromDatabase("id,companynm,cstmrtype,gstin,pan","fin_customers","companynm IN(SELECT a.client_name FROM prj_billprint a
	LEFT JOIN coll_collection b ON a.id=b.bill_id
	LEFT JOIN coll_cllt_deduction c ON c.unique_id=b.unique_id
	WHERE c.collt_deduction=59 AND a.approve_status='7' $orgstmt) $custstmt","companynm ASC","");
	$credcnt=$custqry->num_rows;
	//echo"<br>credcnt=".$credcnt;exit();
	?>
	<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
		<form id="cfr_frm" method="POST">
			<input type="hidden" id="from_date" name="from_date" value="<?=$fdts?>">
			<input type="hidden" id="to_date" name="to_date" value="<?=$tdts?>">
			<input type="hidden" id="orgns" name="orgns" value="<?=$orgns?>">
			<input type="hidden" id="cust_id" name="cust_id">
		</form>

		<form method="POST" id="excelpdfrm3">
			<input type="hidden" name="action" id="action" value="tdsreclist4ledger">
			<input type="hidden" id="us_type" name="us_type" value="<?=$us_type?>">
			<input type="hidden" id="organisation_id2" name="organisation_id" value="">
			<input type="hidden" id="frm_date2" name="frm_date" value="">
			<input type="hidden" id="t_date2" name="t_date" value="">
			<input type="hidden" id="c_id2" name="c_id" value="">
			<input type="hidden" id="section_id" name="section_id" value="">
		</form>

		<script type="text/javascript">//$('#mdfr').DataTable();</script>
		<table class="table table-hover table-bordered" id="mdfr" width="100%">
		    <thead>
		    	<tr>
		    	    <td colspan="3" align="center">
		    	        <strong>Period : </strong><?=$fmdate?> to <?=$todate?>
		    	    </td>
		    	    <td colspan="2" align="center">
		    	        <strong>Organisation : </strong><?=$orgnname?>
		    	    </td>
		    	</tr>
				<tr class="info">
					<th>S/N</th>
					<th>Customer Name</th>
					<th>PAN No</th>
					<th>Section</th>
					<th style="text-align: right;width:10%;">Amount</th>
				</tr>
		    </thead>
		    <tbody>
				<?php

				if($credcnt>0){
					$sl=0;
					$all_tot_tds_amount=0;
			    	while($custrec=$custqry->fetch_assoc()){
			    		$id=$custrec['id'];
			    		$gstin=$custrec['gstin'];
			    		$companynm=$custrec['companynm'];
			    		$companynm=ucwords(strtolower($companynm));
			    		$pan=$custrec['pan'];

			    		$en_ledgdtls=$db->getTDSColLdgrStmt($fdts,$tdts,$orgns,$id);
			    		$ledgdtls=json_decode($en_ledgdtls,true);
			    		$filter_ledg_array=$ledgdtls['filter_ledg_array'][$id];
			    		
			    		$filter_ledg_array = $filter_ledg_array ?? []; // Sreedhar Cahgned this on 04-07-2026
			    		$cntsec=count($filter_ledg_array);
			    		//echo'<pre>';print_r($filter_ledg_array);echo"</pre>";    		
			    		$sl++;   			
		    			
		    			$ssl=0;
		    			foreach ($filter_ledg_array as $tdshdid => $invcsed) {
		    				$sec_tds_amount=0;
		    				$netsec_tds_amount=0;
		    				foreach ($invcsed as $key => $invcs) {
			    				$netsec_tds_amount+=$sec_tds_amount=$invcs['tdsamnt'];
			    				$all_tot_tds_amount+=$sec_tds_amount;
			    				$subtypenm=$invcs['subtypenm'];
			    				$netsec_tds_amount=number_format((float)$netsec_tds_amount, 2, '.', '');
	    				 	}
				    		?>
				    		<tr>
				    			<?php if($ssl==0){ ?>
					    			<td rowspan="<?=$cntsec?>"><?=$sl?></td>
					    			<td rowspan="<?=$cntsec?>"><?=$companynm?></td>
					    			<td rowspan="<?=$cntsec?>"><?=$pan?></td>
				    			<?php } ?>
	 		    				<td><a onclick="showTdsCollDtl(<?=$id?>,<?=$tdshdid?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?=$subtypenm?></a></td>
	 		    				<td align="right">&#8377;<strong><?=$netsec_tds_amount?></strong></td>
	 		    			</tr>
 	    					<?php 
 	    					$ssl++;
 	    				}		    		
			    	}
			    	$all_tot_tds_amount=number_format((float)$all_tot_tds_amount, 2, '.', '');

			    	if($cntsec>0){ ?>
				    	<tr>
				    		<td colspan="4" align="right"><strong>TOTAL</strong></td>
				    		<td align="right">&#8377;<strong><?=$all_tot_tds_amount?></strong></td>
				    	</tr>
			    	<?php }else{ ?>
				    	<tr>
				    		<td colspan="5" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php }
		    	}else{ ?>
		    		<tr>
		    			<td colspan="5" align="center">
		    				<strong style="color:red;">! No Record Found</strong>
		    			</td>
		    		</tr>
		    	<?php } ?>
			</tbody>
		</table>
	</div>
	<?php
}
else if($action=="tdsSalLst4Ldgr"){
	
	$us_type = $_REQUEST['us_type'];
	$cstmrtype = $_REQUEST['cstmrtype'];
	$custid = $_REQUEST['custid'] ?? '';
	$orgns = $_REQUEST['orgns'];
	$fmdate = $_REQUEST['fdts'];
	$fdts=date("Y-m-d",strtotime($fmdate));
	$todate = $_REQUEST['tdts'];
	$tdts=date("Y-m-d",strtotime($todate));
	if(isset($cstmrtype) && $cstmrtype!="")$typstmt="AND cstmrtype='$cstmrtype'";
	else $typstmt="";

	//$companynm=$db->shownamefromidAlt("companynm","fin_customers","id=$custid");
	//$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

	if($custid!="")$custstmt="AND a.id='$custid'";
	else $custstmt="";

	if($orgns==1000){
		$orgnname="All";
		$orgstmt="";
	}else{
		$orgstmt="AND org_id=$orgns";
		$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
	}

	$custqry=$db->getRecordsfromDatabase("a.id,a.fullname AS companynm,b.statutory_pan_no AS pan","mstr_emp a LEFT JOIN hr_employee_service_register b ON a.id=b.emp_name","a.id IN(SELECT emp_name FROM hr_employee_service_register WHERE id IN(SELECT emp_srvc_reg_id FROM hr_monthly_deduction WHERE appr_status='3' AND status='1' $orgstmt)) $custstmt","a.fullname ASC","");

	$credcnt=$custqry->num_rows;
	//echo"<br>credcnt=".$credcnt;exit();
	?>
	<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
		<form id="cfr_frm" method="POST">
			<input type="hidden" id="from_date" name="from_date" value="<?=$fdts?>">
			<input type="hidden" id="to_date" name="to_date" value="<?=$tdts?>">
			<input type="hidden" id="orgns" name="orgns" value="<?=$orgns?>">
			<input type="hidden" id="cust_id" name="cust_id">
		</form>

		<form method="POST" id="excelpdfrm3">
			<input type="hidden" name="action" id="action" value="tdssallist4ledger">
			<input type="hidden" id="us_type" name="us_type" value="<?=$us_type?>">
			<input type="hidden" id="organisation_id2" name="organisation_id" value="">
			<input type="hidden" id="frm_date2" name="frm_date" value="">
			<input type="hidden" id="t_date2" name="t_date" value="">
			<input type="hidden" id="c_id2" name="c_id" value="">
			<input type="hidden" id="section_id" name="section_id" value="">
		</form>

		<script type="text/javascript">//$('#mdfr').DataTable();</script>
		<table class="table table-hover table-bordered" id="mdfr" width="100%">
		    <thead>
		    	<tr>
		    	    <td colspan="3" align="center">
		    	        <strong>Period : </strong><?=$fmdate?> to <?=$todate?>
		    	    </td>
		    	    <td colspan="2" align="center">
		    	        <strong>Organisation : </strong><?=$orgnname?>
		    	    </td>
		    	</tr>
				<tr class="info">
					<th>S/N</th>
					<th>Employee Name</th>
					<th>PAN No</th>
					<th>Section</th>
					<th style="text-align: right;width:10%;">Amount</th>
				</tr>
		    </thead>
		    <tbody>
				<?php

				if($credcnt>0){
					$sl=0;
					$all_tot_tds_amount=0;
			    	while($custrec=$custqry->fetch_assoc()){
			    		$id=$custrec['id'];
			    		//$gstin=$custrec['gstin'];
			    		$companynm=$custrec['companynm'];
			    		$companynm=ucwords(strtolower($companynm));
			    		$pan=$custrec['pan'];

			    		$en_ledgdtls=$db->getTDSSalLdgrStmt($fdts,$tdts,$orgns,$id);
			    		$ledgdtls=json_decode($en_ledgdtls,true);
			    		$filter_ledg_array=$ledgdtls['filter_ledg_array'][$id];
			    		
			    		$filter_ledg_array = $filter_ledg_array ?? []; // Sreedhar Cahgned this on 04-07-2026
			    		$cntsec=count($filter_ledg_array);
			    		//echo'<pre>';print_r($filter_ledg_array);echo"</pre>";    		
			    		$sl++;   			
		    			
		    			$ssl=0;
		    			foreach ($filter_ledg_array as $tdshdid => $invcsed) {
		    				//$sec_tds_amount=0;
		    				//$netsec_tds_amount=0;
		    				//$client_name=$invcsed['client_name'];
		    				
		    				//$tdsamnt=$invcsed['tdsamnt'];		    				
		    				//$subtypenm=$invcsed['subtypenm'];		    				
		    				//$all_tot_tds_amount+=$tdsamnt=number_format((float)$tdsamnt, 2, '.', '');

		    				$sec_tds_amount=0;
		    				$netsec_tds_amount=0;
		    				foreach ($invcsed as $key => $invcs) {
		    					$pan=$invcs['pan'];
			    				$netsec_tds_amount+=$sec_tds_amount=$invcs['tdsamnt'];
			    				$all_tot_tds_amount+=$sec_tds_amount;
			    				$subtypenm=$invcs['subtypenm'];
			    				$netsec_tds_amount=number_format((float)$netsec_tds_amount, 2, '.', '');
	    				 	}
				    		?>
				    		<tr>
				    			<?php if($ssl==0){ ?>
					    			<td rowspan="<?=$cntsec?>"><?=$sl?></td>
					    			<td rowspan="<?=$cntsec?>"><?=$companynm?></td>
					    			<td rowspan="<?=$cntsec?>"><?=$pan?></td>
				    			<?php } ?>
	 		    				<td><a onclick="showTdsSalDtl(<?=$id?>,<?=$tdshdid?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?=$subtypenm?></a></td>
	 		    				<td align="right">&#8377;<strong><?=$netsec_tds_amount?></strong></td>
	 		    			</tr>
 	    					<?php 
 	    					$ssl++;
 	    				}		    		
			    	}
			    	$all_tot_tds_amount=number_format((float)$all_tot_tds_amount, 2, '.', '');

			    	if($cntsec>0){ ?>
				    	<tr>
				    		<td colspan="4" align="right"><strong>TOTAL</strong></td>
				    		<td align="right">&#8377;<strong><?=$all_tot_tds_amount?></strong></td>
				    	</tr>
			    	<?php }else{ ?>
				    	<tr>
				    		<td colspan="5" align="center">
				    			<strong style="color:red;">! No Record Found</strong>
				    		</td>
				    	</tr>
				    <?php }
		    	}else{ ?>
		    		<tr>
		    			<td colspan="5" align="center">
		    				<strong style="color:red;">! No Record Found</strong>
		    			</td>
		    		</tr>
		    	<?php } ?>
			</tbody>
		</table>
	</div>
	<?php
}
else if($action=="showTdsCollDtl"){
	$from_date=$_POST['from_date'];
	$to_date=$_POST['to_date'];
	$orgns=$_POST['orgns'];
	$cust_id=$_POST['vendid'];
	$secid=$_POST['secid'];
	$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
	$fromdate=date("d-m-Y",strtotime($from_date));
	$todate=date("d-m-Y",strtotime($to_date));

	//==============use function=========
		$en_ledgdtls=$db->getTDSColLdgrStmt($from_date,$to_date,$orgns,$cust_id,$secid);
		$ledgdtls=json_decode($en_ledgdtls,true);
		$filter_ledg_array=$ledgdtls['filter_ledg_array'][$cust_id];
		$client_name=$filter_ledg_array[$secid][0]['client_name'];
		$subtypenm=$filter_ledg_array[$secid][0]['subtypenm'];
		//echo'<pre>';print_r($filter_ledg_array);echo"</pre>";
	//==============use function=========
	?>
	<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-heading">
			<div class="row">
				<!-- <div class="col-md-5">
				    <strong>Customer Name : </strong><?=$companynm?><br>
					<strong>Organisation : </strong><?=$organisation?>
				</div>
				<div class="col-md-4">
				    <strong>Period : </strong><?=$fromdate?> to <?=$todate?><br>
					<?php if(isset($ob)){ ?><strong>Opening Balance : </strong>&#8377;<?=$ob?><?php } ?>
				</div> -->				
				<div class="col-md-9"><strong>TDS Receivable Invoice List</strong></div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1,18)">PDF</button>
					<input type="hidden" id="secid" value="<?=$secid?>">
				</div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf2(2,18)">Excel</button>
				</div>
					
				<div class="col-md-1" align="right">
				    <button onclick="printlist('showledgerstmtdiv','TDS Receivable Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
				</div>
			</div>
		</div>
		<div class="panel-body" id="showledgerstmtdiv">
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
			    	<tr class="warning">
			    		<td colspan="3">
							<strong>Organisation : </strong><?=$organisation?><br>
			    			<strong>Period : </strong><?=$fromdate?> to <?=$todate?>
			    		</td>
			    		<td colspan="2">
							<strong>Customer : </strong><?=$client_name?><br>
							<strong>Section : </strong><?=$subtypenm?>
			    		</td>
			    	</tr>
					<tr class="info">
						<th style="text-align: center;">S/N</th>
						<th style="text-align: center;">Date</th>
						<th style="text-align: center;">Invoice No.</th>
						<th style="text-align: right;">Invoice Amount</th>
						<th style="text-align: right;">TDS Amount</th>
					</tr>
			    </thead>
			    <tbody>
					<?php

                    $filter_ledg_array = $filter_ledg_array ?? []; // Sreedhar Cahgned this on 04-07-2026
					if(count($filter_ledg_array[$secid])>0){
						$sl=0;
						$tot_tds_amount=0;
						$tot_inv_amount=0;
		    			foreach ($filter_ledg_array[$secid] as $keyy => $invcs) {
		    				$invid=$invcs['id'];
		    				$crtdt=$invcs['crtdt'];
		    				$createddate=date("d-m-Y",strtotime($crtdt));
		    				$invoice_no=$invcs['invoice_no'];
		    				$tot_inv_amount+=$invamnt=$invcs['invamnt'];
		    				$tot_tds_amount+=$sec_tds_amount=$invcs['tdsamnt'];
		    				//$subtypenm=$invcs['subtypenm'];
		    				$invamnt=number_format((float)$invamnt, 2, '.', '');
		    				$sec_tds_amount=number_format((float)$sec_tds_amount, 2, '.', '');
				    		$sl++;
				    		?>
			    			<tr onclick="showInvDtls(12,1,<?=$invid?>)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
				    			<td align="center"><?=$sl?></td>
				    			<td align="center"><?=$createddate?></td>
				    			<td align="center"><?=$invoice_no?></td>
				    			<td align="right">&#8377;<?=$invamnt?></td>
				    			<td align="right">&#8377;<?=$sec_tds_amount?></td>
				    		</tr>
				    		<?php
				    		
				    	}
				    	$tot_tds_amount=number_format((float)$tot_tds_amount, 2, '.', '');
				    	$tot_inv_amount=number_format((float)$tot_inv_amount, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="3" align="right"><strong>Total</strong></td>
				    		<td align="right">&#8377;<strong><?=$tot_inv_amount?></strong></td>
				    		<td align="right">&#8377;<strong><?=$tot_tds_amount?></strong></td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="5" align="center"><strong style="color:red;">! No Records Found</strong></td>
				    	</tr>
				    <?php } ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}
else if($action=="showTdsSalDtl"){
	$from_date=$_POST['from_date'];
	$to_date=$_POST['to_date'];
	$orgns=$_POST['orgns'];
	$cust_id=$_POST['vendid'];
	$secid=$_POST['secid'];
	$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
	$fromdate=date("d-m-Y",strtotime($from_date));
	$todate=date("d-m-Y",strtotime($to_date));

	//==============use function=========
		$en_ledgdtls=$db->getTDSSalLdgrStmt($from_date,$to_date,$orgns,$cust_id,$secid);
		$ledgdtls=json_decode($en_ledgdtls,true);
		$filter_ledg_array=$ledgdtls['filter_ledg_array'][$cust_id];
		$client_name=$filter_ledg_array[$secid][0]['client_name'];
		$subtypenm=$filter_ledg_array[$secid][0]['subtypenm'];
		//echo'<pre>';print_r($filter_ledg_array);echo"</pre>";
	//==============use function=========
	?>
	<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-heading">
			<div class="row">
				<!-- <div class="col-md-5">
				    <strong>Customer Name : </strong><?=$companynm?><br>
					<strong>Organisation : </strong><?=$organisation?>
				</div>
				<div class="col-md-4">
				    <strong>Period : </strong><?=$fromdate?> to <?=$todate?><br>
					<?php if(isset($ob)){ ?><strong>Opening Balance : </strong>&#8377;<?=$ob?><?php } ?>
				</div> -->				
				<div class="col-md-9"><strong>TDS on Salary Details</strong></div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1,19)">PDF</button>
					<input type="hidden" id="secid" value="<?=$secid?>">
				</div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf2(2,19)">Excel</button>
				</div>
					
				<div class="col-md-1" align="right">
				    <button onclick="printlist('showledgerstmtdiv','TDS Receivable Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
				</div>
			</div>
		</div>
		<div class="panel-body" id="showledgerstmtdiv">
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
			    	<tr class="warning">
			    		<td colspan="3">
							<strong>Organisation : </strong><?=$organisation?><br>
			    			<strong>Period : </strong><?=$fromdate?> to <?=$todate?>
			    		</td>
			    		<td colspan="2">
							<strong>Customer : </strong><?=$client_name?><br>
							<strong>Section : </strong><?=$subtypenm?>
			    		</td>
			    	</tr>
					<tr class="info">
						<th style="text-align: center;">S/N</th>
						<th style="text-align: center;">Date</th>
						<th style="text-align: center;">Month/Year</th>
						<th style="text-align: right;">Salary</th>
						<th style="text-align: right;">TDS Amount</th>
					</tr>
			    </thead>
			    <tbody>
					<?php

                    $filter_ledg_array = $filter_ledg_array ?? []; // Sreedhar Cahgned this on 04-07-2026
					if(count($filter_ledg_array[$secid])>0){
						$sl=0;
						$tot_tds_amount=0;
						$totctc_amount=0;
		    			foreach ($filter_ledg_array[$secid] as $keyy => $invcs) {
		    				$invid=$invcs['id'];
		    				$crtdt=$invcs['crtdt'];
		    				$createddate=date("d-m-Y",strtotime($crtdt));
		    				$month=$invcs['month'];
		    				$monthyear=date("M/Y",strtotime($month.'-01'));
		    				$totctc_amount+=$ctcamnt=$invcs['ctcamnt'];
		    				$tot_tds_amount+=$sec_tds_amount=$invcs['tdsamnt'];
		    				//$subtypenm=$invcs['subtypenm'];
		    				$ctcamnt=number_format((float)$ctcamnt, 2, '.', '');
		    				$sec_tds_amount=number_format((float)$sec_tds_amount, 2, '.', '');
				    		$sl++;
				    		?>
			    			<tr>
				    			<td align="center"><?=$sl?></td>
				    			<td align="center"><?=$createddate?></td>
				    			<td align="center"><?=$monthyear?></td>
				    			<td align="right">&#8377;<?=$ctcamnt?></td>
				    			<td align="right">&#8377;<?=$sec_tds_amount?></td>
				    		</tr>
				    		<?php
				    		
				    	}
				    	$tot_tds_amount=number_format((float)$tot_tds_amount, 2, '.', '');
				    	$totctc_amount=number_format((float)$totctc_amount, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="3" align="right"><strong>Total</strong></td>
				    		<td align="right">&#8377;<strong><?=$totctc_amount?></strong></td>
				    		<td align="right">&#8377;<strong><?=$tot_tds_amount?></strong></td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="5" align="center"><strong style="color:red;">! No Records Found</strong></td>
				    	</tr>
				    <?php } ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}
else if($action=="showTdsVenDtl"){
	$from_date=$_POST['from_date'];
	$to_date=$_POST['to_date'];
	$orgns=$_POST['orgns'];
	$cust_id=$_POST['vendid'];
	$secid=$_POST['secid'];
	$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
	$fromdate=date("d-m-Y",strtotime($from_date));
	$todate=date("d-m-Y",strtotime($to_date));

	//==============use function=========
		$en_ledgdtls=$db->getTDSVendLdgrStmt($from_date,$to_date,$orgns,$cust_id,$secid);
		$ledgdtls=json_decode($en_ledgdtls,true);
		$filter_ledg_array=$ledgdtls['filter_ledg_array'][$cust_id];
		$vendor_name=$filter_ledg_array[$secid][0]['vendor_name'];
		$subtypenm=$filter_ledg_array[$secid][0]['subtypenm'];
		//echo'<pre>';print_r($filter_ledg_array);echo"</pre>";
	//==============use function=========
	?>
	<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-heading">
			<div class="row">
				<!-- <div class="col-md-5">
				    <strong>Customer Name : </strong><?=$companynm?><br>
					<strong>Organisation : </strong><?=$organisation?>
				</div>
				<div class="col-md-4">
				    <strong>Period : </strong><?=$fromdate?> to <?=$todate?><br>
					<?php if(isset($ob)){ ?><strong>Opening Balance : </strong>&#8377;<?=$ob?><?php } ?>
				</div> -->				
				<div class="col-md-9"><strong>TDS Invoice List</strong></div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1,17)">PDF</button>
					<input type="hidden" id="secid" value="<?=$secid?>">
				</div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf2(2,17)">Excel</button>
				</div>
					
				<div class="col-md-1" align="right">
				    <button onclick="printlist('showledgerstmtdiv','EPC Debtors Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
				</div>
			</div>
		</div>
		<div class="panel-body" id="showledgerstmtdiv">
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
			    	<tr class="warning">
			    		<td colspan="3">
							<strong>Organisation : </strong><?=$organisation?><br>
			    			<strong>Period : </strong><?=$fromdate?> to <?=$todate?>
			    		</td>
			    		<td colspan="2">
							<strong>Vendor : </strong><?=$vendor_name?><br>
							<strong>Section : </strong><?=$subtypenm?>
			    		</td>
			    	</tr>
					<tr class="info">
						<th style="text-align: center;">S/N</th>
						<th style="text-align: center;">Date</th>
						<th style="text-align: center;">Invoice No.</th>
						<th style="text-align: right;">Invoice Amount</th>
						<th style="text-align: right;">TDS Amount</th>
					</tr>
			    </thead>
			    <tbody>
					<?php
					
                    $filter_ledg_array = $filter_ledg_array ?? []; // Sreedhar Cahgned this on 04-07-2026    
					if(count($filter_ledg_array[$secid])>0){
						$sl=0;
						$tot_tds_amount=0;
						$tot_inv_amount=0;
		    			foreach ($filter_ledg_array[$secid] as $keyy => $invcs) {
		    				$invid=$invcs['id'];
		    				$crtdt=$invcs['crtdt'];
		    				$createddate=date("d-m-Y",strtotime($crtdt));
		    				$invoice_no=$invcs['invoice_no'];
		    				$tot_inv_amount+=$invamnt=$invcs['invamnt'];
		    				$tot_tds_amount+=$sec_tds_amount=$invcs['tdsamnt'];
		    				//$subtypenm=$invcs['subtypenm'];
		    				$invamnt=number_format((float)$invamnt, 2, '.', '');
		    				$sec_tds_amount=number_format((float)$sec_tds_amount, 2, '.', '');
				    		$sl++;
				    		?>
			    			<tr onclick="showVendInvDtls(1,<?=$invid?>,2)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
				    			<td align="center"><?=$sl?></td>
				    			<td align="center"><?=$createddate?></td>
				    			<td align="center"><?=$invoice_no?></td>
				    			<td align="right">&#8377;<?=$invamnt?></td>
				    			<td align="right">&#8377;<?=$sec_tds_amount?></td>
				    		</tr>
				    		<?php
				    		
				    	}
				    	$tot_tds_amount=number_format((float)$tot_tds_amount, 2, '.', '');
				    	$tot_inv_amount=number_format((float)$tot_inv_amount, 2, '.', '');
				    	?>
				    	<tr>
				    		<td colspan="3" align="right"><strong>Total</strong></td>
				    		<td align="right">&#8377;<strong><?=$tot_inv_amount?></strong></td>
				    		<td align="right">&#8377;<strong><?=$tot_tds_amount?></strong></td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="5" align="center"><strong style="color:red;">! No Records Found</strong></td>
				    	</tr>
				    <?php } ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}
else if($action=="genlist4ledger"){
	$orgns = $_REQUEST['orgns'];
	$custid = $_REQUEST['custid'] ?? '';
	$fmdate = $_REQUEST['fdts'];
	$fdts=date("Y-m-d",strtotime($fmdate));
	$todate = $_REQUEST['tdts'];
	$tdts=date("Y-m-d",strtotime($todate));

	if(isset($custid) && $custid!=""){
		$idstmt="AND a.expense_reasons=$custid";
		$idstmt2="AND inv_typ=$custid";//2
		$idstmt3="AND b.othrhd=$custid";//2
		$idstmt4="AND a.opnbalfor=$custid";
		$idstmt5="AND a.epf_employee=$custid";
		$idstmt6="AND a.esi_employee=$custid";
		$idstmt7="AND a.esi_employer=$custid";
		$idstmt66="AND b.payment_creditor=$custid";
	}
	else{ 
		$idstmt="";
		$idstmt2="";
		$idstmt3="";
		$idstmt4="";
		$idstmt5="";
		$idstmt6="";
		$idstmt7="";
		$idstmt66="";
	}

	if($orgns==1000){
		$orgnname="All";
		$orgstmt="";
		$orgstmt1="";
		$orgstmt2="";
		$orgstmt3="";
		$orgstmt4="";
		$orgstmt5="";
		$orgstmt6="";
		$orgstmt7="";
		$orgstmt8="";
		$orgstmt9="";
		$orgstmt10="";
	}else{
		$orgstmt="AND a.org=$orgns";
		$orgstmt1="AND a.org_id=$orgns";
		$orgstmt2="AND b.organisation=$orgns";
		$orgstmt3="AND b.org_id=$orgns";
		$orgstmt4="AND a.orgnsn=$orgns";
		$orgstmt5="AND a.orgnsn_name=$orgns";
		$orgstmt6="AND a.organisation=$orgns";
		$orgstmt7="AND c.organisation=$orgns";
		$orgstmt8="AND b.to_org_id=$orgns";
		$orgstmt9="AND a.orgn=$orgns";
		$orgstmt10="AND b.org_nm=$orgns";
		$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
	}	

	//==========details===============
		$ledgrres=mysqli_query($con,"SELECT * FROM (
			(SELECT 15 AS usertype, 3 AS type, b.id, a.expense_reasons AS userid, d.subtypenm AS username, NULL AS gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN fin_grouping_subtype d ON d.id=a.expense_reasons WHERE b.finl_aprvl='1' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt2 $idstmt)									    	
	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 5 AS type, a.id, b.inv_typ AS userid, d.subtypenm AS username, NULL AS gstin, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id LEFT JOIN fin_grouping_subtype d ON d.id=b.inv_typ WHERE a.status=1 AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE dc_typ=1 $idstmt2))
	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 5 AS type, a.id, b.inv_typ AS userid, d.subtypenm AS username, NULL AS gstin, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id LEFT JOIN fin_grouping_subtype d ON d.id=b.inv_typ WHERE a.status=1 AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE dc_typ=2 $idstmt2))
	    	
            UNION ALL
		    (SELECT 15 AS usertype, 6 AS type, a.id, b.othrhd AS userid, d.subtypenm AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_grouping_subtype d ON d.id=b.othrhd WHERE a.pay_approval_stat='2' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' $idstmt3)
	    	
            UNION ALL
		    (SELECT 15 AS usertype, 6 AS type, a.id, b.othrhd AS userid, d.subtypenm AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_grouping_subtype d ON d.id=b.othrhd WHERE a.pay_approval_stat='2' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' $idstmt3)

            UNION ALL
		    (SELECT 15 AS usertype, 6 AS type, a.id, b.head_id AS userid, d.subtypenm AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_grouping_subtype d ON d.id=b.head_id WHERE a.pay_approval_stat='2' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt5 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' $idstmt66)
	    	
            UNION ALL
		    (SELECT 15 AS usertype, 6 AS type, a.id, b.head_id AS userid, d.subtypenm AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_grouping_subtype d ON d.id=b.head_id WHERE a.pay_approval_stat='2' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt5 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' $idstmt66)

	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 7 AS type, a.id, a.opnbalfor AS userid, d.subtypenm AS username, NULL AS gstin, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN fin_grouping_subtype d ON d.id=a.opnbalfor WHERE a.status='1' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt4 $idstmt4 AND a.opnbal_date>='$fdts')
	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 10 AS type, a.id, a.epf_employee AS userid, d.subtypenm AS username, NULL AS gstin, 'epf employee' AS invoice_no, NULL AS cr, b.epf AS dr, a.created_on AS createddate FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id LEFT JOIN fin_grouping_subtype d ON d.id=a.epf_employee WHERE a.status='1' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt10 AND a.f_appr='3' AND b.epf>0 $idstmt5)
	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 11 AS type, a.id, a.esi_employee AS userid, d.subtypenm AS username, NULL AS gstin, 'esi employee' AS invoice_no, NULL AS cr, b.esi_emye AS dr, a.created_on AS createddate FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id LEFT JOIN fin_grouping_subtype d ON d.id=a.esi_employee WHERE a.status='1' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt10 AND a.f_appr='3' AND b.esi_emye>0 $idstmt6)
	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 12 AS type, a.id, a.esi_employer AS userid, d.subtypenm AS username, NULL AS gstin, 'esi employer' AS invoice_no, NULL AS cr, b.esi_empr AS dr, a.created_on AS createddate FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id LEFT JOIN fin_grouping_subtype d ON d.id=a.esi_employer WHERE a.status='1' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt10 AND a.f_appr='3' AND b.esi_empr>0 $idstmt7)
		) results
		ORDER BY createddate ASC");
		$credcnt = mysqli_num_rows($ledgrres);
		$finreport=array();
		while($ledgrrec=mysqli_fetch_assoc($ledgrres)){
			$usertype=$ledgrrec['usertype'];
			$username=ucwords(strtolower(trim($ledgrrec['username'])));
			if($username!="")$finreport[$username][]=$ledgrrec;
		}
		//echo"<br><pre>";print_r($finreport);echo"</pre>";
		ksort($finreport);

	//==========details===============


	?>
	<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
		<form id="cfr_frm" method="POST">
			<input type="hidden" id="from_date" name="from_date" value="<?=$fdts?>">
			<input type="hidden" id="to_date" name="to_date" value="<?=$tdts?>">
			<input type="hidden" id="orgns" name="orgns" value="<?=$orgns?>">
			<input type="hidden" id="cust_id" name="cust_id">
		</form>

		<form method="POST" id="excelpdfrm2">
			<input type="hidden" name="action" value="genledgstmt">
			<input type="hidden" id="us_type" name="us_type" value="<?=$usertype?>">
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
					<th>Sub Type</th>
					<th>Head</th>
					<th style="text-align: right;">Opening Balance</th>
					<th style="text-align: right;">Total Debit</th>
					<th style="text-align: right;">Total Credit</th>
					<th style="text-align: right;">Closing Balance</th>
				</tr>
		    </thead>
		    <tbody>
				<?php
				//=========general ledger report==========
					$sl=0;
					$all_obamnt=0;
					$all_dramnt=0;
					$all_cramnt=0;
					$all_cbamnt=0;
					$hdname="General Ledger";
					foreach ($finreport as $usrnm => $usrdtl) {
						$usrid=$usrdtl[0]['userid'];
						$sl++;
						$tot_cr=0;
						$tot_db=0;
						if($orgns==1000){
							$opnbalamt=$db->shownamefromidAlt("opnbalamt","fin_opening_balance","opnbalfor=$usrid AND opnbal_date<'$fdts'");
						}else{
							$opnbalamt=$db->shownamefromidAlt("opnbalamt","fin_opening_balance","opnbalfor=$usrid AND orgnsn=$orgns AND opnbal_date<'$fdts'");
						}
						if($opnbalamt=="")$opnbalamt=0;
						$opening_balamnt=$opnbalamt;
						foreach ($usrdtl as $usrrec) {

							//==========conditions============
								$ledg=$usrrec;
								$adjid=$ledg['id'];
								$gstin=$ledg['gstin'];
								//========for Adjustment entry========
								if($ledg['type']==5){
									if($ledg['dr']!=NULL){
										$dbcnt=$db->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=1");
										if($dbcnt>1){
											$ledg['dr']=$db->shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=$usrid");
										}
									}
									else if($ledg['cr']!=NULL){
										$cdcnt=$db->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=2");
										if($cdcnt>1){
											$ledg['cr']=$db->shownamefromidAlt("crdt","adjustment_entry_details","adj_id=$adjid AND dc_typ=2 AND inv_typ=$usrid");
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
							<td><a onclick="showgeneralledger(<?=$usrid?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?=$usrnm?></a></td>
							<td><?=$hdname?></td>
							<td align="right">&#8377;<?=$opening_balamnt?></td>
							<td align="right">&#8377;<?=$tot_db?></td>
							<td align="right">&#8377;<?=$tot_cr?></td>
							<td align="right">&#8377;<?=$closing_balance?></td>
						</tr>
						<?php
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
					//exit();
				//=========general ledger report==========
				?>
			</tbody>
		</table>
	</div>
	<script type="text/javascript">
		function excelpdf2(optn){
			//alert("inside fucntion");
			if(optn==1){
				$("#excelpdfrm2").attr('action', 'pdfdownload2.php');
				$("#excelpdfrm2").submit();
			}
			else if(optn==2){
				$("#excelpdfrm2").attr('action', 'excelexport.php');
				$("#excelpdfrm2").submit();
			}
		}
	</script>
	<?php
}
else if($action=="showvgeneralledgerstmt"){
	$from_date=$_POST['from_date'];
	$to_date=$_POST['to_date'];
	$orgns=$_POST['orgns'];
	$cust_id=$_POST['cust_id'];

	$fmfd=date("d-m-Y",strtotime($from_date));
	$fmtd=date("d-m-Y",strtotime($to_date));
	//echo"<br>from_date=".$from_date;
	//==============use function=========
		$en_ledgdtls=$db->getGeneralLedgerstatement($from_date,$to_date,$orgns,$cust_id);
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
				    <button onclick="printlist('showledgerstmtdiv','General Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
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
			    			<strong>Ledger Name : </strong><?=$companynm?><br>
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

                    $filter_ledg_array = $filter_ledg_array ?? []; // Sreedhar Cahgned this on 04-07-2026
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

				    		
				    		if($type==6 || $type==5 || $type==3 || $type==10 || $type==11 || $type==12){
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
				    		if($type==7 || $type==10 || $type==11 || $type==12){ ?>
				    			<tr>
			    			<?php }else{ ?>
				    			<tr onclick="showGeneralInvDtls(<?=$type?>,<?=$id?>,2)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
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
else if($action=="gstoptions"){
	$orgns = $_REQUEST['orgns'];
	/*$custqry=$db->mysqli->query("SELECT * FROM (
			(SELECT sup_tin_no as gstno FROM prj_supplier WHERE id IN(SELECT suplr_id FROM fin_inv_proc_supplier WHERE status=3 AND challan_no!='' AND org_id=$orgns))
			UNION ALL
			(SELECT tin_no as gstno FROM prj_vendor WHERE id IN(SELECT vendornm FROM fin_voucher WHERE status=3 AND org=$orgns))
			UNION ALL
			(SELECT gstin as gstno FROM prj_transport WHERE id IN(SELECT transporter FROM transport_entry WHERE status=3 AND org=$orgns))
			UNION ALL
			(SELECT gstin as gstno FROM fin_customers WHERE id IN(SELECT a.customer FROM dd_crmwtp_dispatch_details a RIGHT JOIN dd_crmwtp_po_details c ON a.so_no=c.ref_id WHERE a.invoice_no!='' AND a.dispatch_status=3 AND c.organisation=$orgns))
			UNION ALL
			(SELECT gstin as gstno FROM fin_local_supplier WHERE id IN(SELECT a.suplr_comp_nm FROM exp_suplr_bill_entry a WHERE a.invc_no!='' AND a.status=1 AND a.orgid=$orgns))
	) results
	ORDER BY gstno ASC");*/
	$custqry=$db->mysqli->query("SELECT a.sid, b.sname FROM pur_address a LEFT JOIN prj_state b ON a.sid=b.id WHERE a.org_id=$orgns AND a.addrss_type='Billing Address' AND a.status='1'");
	$credcnt=$custqry->num_rows;

	if($credcnt>0){
		?>
		<select name="custid" id="custid" class="form-control" onchange="userfilter()">
			<option value="">Select State</option><?php
			$sl=0;
	    	while($custrec=$custqry->fetch_assoc()){
	    		$sid=$custrec['sid'];
	    		$sname=$custrec['sname'];
	    		//$gstno=strtoupper($gstno);
	    		//if($custid==$id)$sell="selected";
	    		//else $sell="";
	    		?>
	    		<option value="<?=$sid?>"><?=$sname?></option>
	    		<?php
	    	}
    	?></select><?php
    }
}
else if($action=="gstlist4ledger"){
	$orgns = $_REQUEST['orgns'];
	$fmdate = $_REQUEST['fdts'];
	$fdts=date("Y-m-d",strtotime($fmdate));
	$todate = $_REQUEST['tdts'];
	$tdts=date("Y-m-d",strtotime($todate));
	if($orgns==1000){
		$orgnname="All";
	}else{
		$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
	}
	$en_ledgdtls=$db->getGSTstatement($fdts,$tdts,$orgns,'');
	$en_en_ledgdtls=base64_encode($en_ledgdtls);
	$ledgdtls=json_decode($en_ledgdtls,true);
	//echo'<pre>';print_r($ledgdtls);echo"</pre>";
	$filter_ledg_array=$ledgdtls['filter_ledg_array'];
	
	$filter_ledg_array = $filter_ledg_array ?? []; // Sreedhar Cahgned this on 04-07-2026
	$credcnt=count($filter_ledg_array);

	//echo"<pre>";print_r($filter_ledg_array);echo"</pre>";exit();

	?>
	<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
		<form id="cfr_frm" method="POST">
			<input type="hidden" id="from_date" name="from_date" value="<?=$fdts?>">
			<input type="hidden" id="to_date" name="to_date" value="<?=$tdts?>">
			<input type="hidden" id="orgns" name="orgns" value="<?=$orgns?>">
			<input type="hidden" id="cust_id" name="cust_id">
		</form>

		<form method="POST" id="excelpdfrm3">
			<input type="hidden" name="action" value="gstlist4ledgr">
			<!-- <input type="hidden" id="us_type" name="us_type" value="<?=$us_type?>"> -->
			<input type="hidden" id="en_en_ledgdtls" name="en_en_ledgdtls" value="<?=$en_en_ledgdtls?>">
			<input type="hidden" id="orgnname" name="orgnname" value="<?=$orgnname?>">
		</form>

		<script type="text/javascript">//$('#mdfr').DataTable();</script>
		<table class="table table-hover table-bordered" id="mdfr" width="100%">
		    <thead>
		    	<tr>
		    	    <td colspan="4">
		    	        <strong>Organisation : </strong><?=$orgnname?>
		    	    </td>
		    	    <td class="noprint"></td>
		    	</tr>
				<tr class="info">
					<th>S/N</th>
					<th>State</th>
					<th>GST No.</th>
					<th style="text-align: right;">Balance</th>
					<th class="noprint">Action</th>
				</tr>
		    </thead>
		    <tbody>
				<?php

				if($credcnt>0){
					$sl=0;
					$all_cumm=0;
			    	foreach ($filter_ledg_array as $orggst => $invlist) {
			    		$totcumm=0;
			    		foreach ($invlist as $invrec) {
			    			$orgsid=$invrec['orgsid'];
			    			$totcumm=$invrec['cumm'];
			    		}
			    		$all_cumm+=$totcumm;			    		
			    		$en_invlist=json_encode($invlist);			    		
			    		$en_en_invlist=base64_encode($en_invlist);
			    		if(isset($orgsid) && $orgsid>0)$userstatename=$db->shownamefromidAlt("sname","prj_state","id=$orgsid");
			    		else $userstatename='';
			    		$totcumm=number_format((float)$totcumm, 2, '.', '');			    		
			    		$sl++;
			    		?>
			    		<tr>
			    			<td><?=$sl?></td>
			    			<td><?=$userstatename?></td>
			    			<td><?=$orggst?></td>
			    			<td align="right">&#8377;<?=$totcumm?></td>
			    			<td class="noprint">
			    				<form method="POST" action="gstmonthwisereport.php">
			    					<input type="hidden" name="en_en_ledgdtls" value="<?=$en_en_invlist?>">
			    					<input type="hidden" name="userstatename" value="<?=$userstatename?>">
			    					<input type="hidden" name="orgnname" value="<?=$orgnname?>">
			    					<input type="hidden" name="orggst" value="<?=$orggst?>">
			    					<input type="submit" class="btn btn-success" value="Details">
			    				</form>
			    			</td>
			    		</tr>
			    		<?php			    		
			    	}
			    	$all_cumm=number_format((float)$all_cumm, 2, '.', '');
			    	?>
			    	<tr>
			    		<td colspan="3" align="right"><strong>TOTAL</strong></td>
			    		<td align="right">&#8377;<strong><?=$all_cumm?></strong></td>
			    		<td class="noprint"></td>
			    	</tr>
			    <?php } ?>
			</tbody>
		</table>
	</div>
	<script type="text/javascript">
		function excelpdf2(optn){
			//alert("inside fucntion");
			if(optn==1){
				$("#excelpdfrm2").attr('action', 'pdfdownload2.php');
				$("#excelpdfrm2").submit();
			}
			else if(optn==2){
				$("#excelpdfrm2").attr('action', 'excelexport.php');
				$("#excelpdfrm2").submit();
			}
		}
	</script>
	<?php
}
else if($action=="showmonthwisegstreport"){
	$financial_year = $_POST['financial_year'];
	$userstname = $_POST['userstname'] ?? '';
	$en_en_ledgdtls = $_POST['en_en_ledgdtls'] ?? '';
	$en_ledgdtls=base64_decode($en_en_ledgdtls);
	$ledgdtls=json_decode($en_ledgdtls,true);
	$orgnname=$_POST['orgnname'];
	$orggst=$_POST['orggst'];
	//$gstno=$ledgdtls[0]['gstno'];

	$fyarry=explode("-", $financial_year);
	$curryr=$fyarry[0];
	$nextyr=$fyarry[1];
	$fcyear=$curryr.'-'.$nextyr;
	require_once("fin_year.php");

	$mothwise_gst_ledger=array();
	foreach ($finYearArray as $key => $monarray) {
		$tobeserch=$monarray['year'].'-'.sprintf("%02d", $monarray['month']);
		foreach ($ledgdtls as $fvalue) {
			$digitmonth=sprintf("%02d", $monarray['month']);
			$mname=date("F",strtotime("2022-".$digitmonth.'-01'));		
			if(stripos($fvalue['createddate'], $tobeserch)!==false){
				$mothwise_gst_ledger[$mname."-".$monarray['year']][]=$fvalue;
				//$mothwise_gst_ledger[$monarray['month']."/".$monarray['day']."/".$monarray['year']][]=$fvalue;
			}
		}
		if(!isset($mothwise_gst_ledger[$mname."-".$monarray['year']])){
			$mothwise_gst_ledger[$mname."-".$monarray['year']]='';
		}
	}

	$en_mothwise_gst_ledger=json_encode($mothwise_gst_ledger);
	$encen_mothwise_gst_ledger=base64_encode($en_mothwise_gst_ledger);
	//echo"<pre>";print_r($mothwise_gst_ledger);echo"</pre>";exit();
	
	?>
	<table class="table table-hover table-bordered" id="mdfr" width="100%">
	    <thead>
	    	<tr>
	    	    <td colspan="2" align="center">
	    	        <strong>Period : </strong><?=$fcyear?>
	    	    </td>
	    	    <td colspan="2" align="center">
	    	        <strong>Organisation : </strong><?=$orgnname?>
	    	    </td>
	    	    <td colspan="2" align="center">
	    	        <strong>State : </strong><?=$userstname?>
	    	    </td>
	    	    <td colspan="2" align="center">
	    	        <strong>GST No : </strong><?=$orggst?>
	            	<form method="POST" id="excelpdfrm">
	        			<input type="hidden" name="action" value="gstmonthwiserpt">
	        			<input type="hidden" id="fcyear" name="fcyear" value="<?=$fcyear?>">
	        			<input type="hidden" id="orgnname" name="orgnname" value="<?=$orgnname?>">
	        			<input type="hidden" id="orggst" name="orggst" value="<?=$orggst?>">
	        			<input type="hidden" id="userstatename" name="userstatename" value="<?=$userstname?>">
	        			<input type="hidden" id="encen_mothwise_gst_ledger" name="encen_mothwise_gst_ledger" value="<?=$encen_mothwise_gst_ledger?>">
	        		</form>
	    	    </td>
	    	</tr>
			<tr class="info">
				<th width="2%">S/N</th>
				<th width="10%">Month</th>
				<th width="16%" style="text-align: right;">Opening Balance</th>
				<th width="16%" style="text-align: right;">Input GST</th>
				<th width="16%" style="text-align: right;">Output GST</th>
				<th width="16%" style="text-align: right;">Payments</th>
				<th width="16%" style="text-align: right;">Cummulative</th>
				<th>Action</th>
			</tr>
	    </thead>
	    <tbody>
	    	
			<?php

			//if($credcnt>0){
				$sl=0;
				$obbb=0;
				$all_pmt=0;
				$all_ipgst=0;
				$all_opgst=0;
				$all_cumm=0;
				$cumm='0.00';
		    	foreach ($mothwise_gst_ledger as $datekey => $finv) {
		    		if($finv!=''){
		    			$tot_ipgst=0;
		    			$tot_opgst=0;
		    			$tot_pmt=0;
		    			foreach ($finv as $key => $custrec) {
			    			if($custrec['type']==6){
		    					$tot_pmt+=$custrec['ipgst'];
		    				}else if($custrec['type']==11){
		    					$tot_opgst+=$custrec['opgst'];
		    				}else if($custrec['type']==12){
		    					$tot_opgst+=$custrec['opgst'];
		    				}else{
		    					$tot_ipgst+=$custrec['ipgst'];
		    				}
			    		}
			    		$all_ipgst+=$tot_ipgst;
			    		$all_opgst+=$tot_opgst;
			    		$all_pmt+=$tot_pmt;
			    		$cnt=count($finv);
			    		$cumm=$finv[$cnt-1]['cumm'];
			    		$all_cumm+=$cumm;
		    		}else{
		    			$tot_ipgst=0;
		    			$tot_opgst=0;
		    			$tot_pmt=0;
		    			//$cumm='';
		    		}

		    		if($sl==0){
		    			$obbb=$cumm+$tot_opgst-$tot_ipgst-$tot_pmt;
		    		}
			    		
		    		if($tot_ipgst!='')$tot_ipgst=number_format((float)$tot_ipgst, 2, '.', '');			    		
		    		if($tot_opgst!='')$tot_opgst=number_format((float)$tot_opgst, 2, '.', '');			    		
		    		if($tot_pmt!='')$tot_pmt=number_format((float)$tot_pmt, 2, '.', '');			    		
		    		if($cumm!='')$cumm=number_format((float)$cumm, 2, '.', '');			    		
		    		$obbb=number_format((float)$obbb, 2, '.', '');			    		
		    		$sl++;
		    		?>
		    		<tr>
		    			<td align="center"><?=$sl?></td>
		    			<!-- <td><a onclick="showvendorledger(<?=$id?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?=$vendor_name?></a></td> -->
		    			<td><?=$datekey?></td>
		    			<td align="right"><?php if($sl==1)echo'&#8377;'.$obbb; ?></td>
		    			<td align="right"><?php if($tot_ipgst!='')echo'&#8377;'.$tot_ipgst;else echo'0.00'; ?></td>
		    			<td align="right"><?php if($tot_opgst!='')echo'&#8377;'.$tot_opgst;else echo'0.00'; ?></td>
		    			<td align="right"><?php if($tot_pmt!='')echo'&#8377;'.$tot_pmt;else echo'0.00'; ?></td>
		    			<td align="right"><?php if($cumm!='')echo'&#8377;'.$cumm;else echo'0.00'; ?></td>
		    			<!-- <td align="right">&#8377;<?=$tot_ipgst?></td> -->
		    			<td class="noprint">
		    				<?php if($finv!=''){
		    					$je_finv=json_encode($finv,true);
		    					$en_je_finv=base64_encode($je_finv);
		    					?>
		    					<form method="POST" action="gstinvlist.php">
		    						<input type="hidden" name="en_je_finv" value="<?=$en_je_finv?>">
		    						<input type="hidden" name="en_en_ledgdtls" value="<?=$en_en_ledgdtls?>">
		    						<input type="hidden" name="fcyear" value="<?=$fcyear?>">
		    						<input type="hidden" name="orgnname" value="<?=$orgnname?>">
		    						<input type="hidden" name="orggst" value="<?=$orggst?>">
		    						<input type="hidden" name="userstatename" value="<?=$userstname?>">
		    						<input type="submit" class="btn btn-success btn-xs" value="Details" style="padding:0px 5px;">
		    					</form>
		    				<?php } ?>
		    			</td>
		    		</tr>
	    		<?php } ?>
	    		
		    <input type="hidden" name="en_en_ledgdtls" id="en_en_ledgdtls" value="<?=$en_en_ledgdtls?>">
		    <input type="hidden" name="userstname" id="userstname" value="<?=$userstname?>">
		    <input type="hidden" name="orgnname" id="orgnname" value="<?=$orgnname?>">
		    <input type="hidden" name="orggst" id="orggst" value="<?=$orggst?>">
		</tbody>
	</table>
	<?php
} else if ($action == "epclist4ledger") {

    $custid = $_REQUEST['custid'] ?? '';
    $orgns  = (int)($_REQUEST['orgns']);
    $fmdate = $_REQUEST['fdts'] ?? '';
    $todate = $_REQUEST['tdts'] ?? '';

    $fdts = date("Y-m-d", strtotime($fmdate));
    $tdts = date("Y-m-d", strtotime($todate));

    /* ================= ORGANISATION FILTER ================= */

    if ($orgns == 1000) {
        $orgstmt1  = "";
        $orgstmt2  = "";
        $orgstmt3  = "";
        $orgstmt4  = "";
        $orgstmt5  = "";
        $orgstmt6  = "";
        $orgstmt99 = "";
        $orgstmt77 = "";
        $orgnname  = "All";
    } else {
        $orgstmt1  = " AND org_id = $orgns ";
        $orgstmt6  = " AND d.organisation = $orgns ";
        $orgstmt2  = " AND c.organisation = $orgns ";
        $orgstmt3  = " AND orgnsn = $orgns ";
        $orgstmt4  = " AND b.org_id = $orgns ";
        $orgstmt5  = " AND f.orgnsn_name = $orgns ";
        $orgstmt99 = " AND x.orgId = $orgns ";
        $orgstmt77 = " AND a.organization_name = $orgns ";

        $orgnname = $db->shownamefromidAlt(
            "organisation",
            "prj_organisation",
            "id = $orgns"
        );
    }

    /* ================= CUSTOMER FILTER ================= */

    if ($custid !== '' && is_numeric($custid)) {
        $custid = (int)$custid;

        $idstmt   = " AND seltypname = $custid ";
        $idstmt2  = " AND c.expense_reasons_subgroup = $custid ";
        $idstmt3  = " AND a.nm = $custid ";
        $idstmt4  = " AND e.clientnm = $custid ";
        $idstmt5  = " AND e.particlr = $custid ";
        $idstmt6  = " AND client_id = '$custid' ";
        $idstmt99 = " AND x.paymentLedgerTo_no = $custid ";
        $idstmt66 = " AND b.payment_creditor = $custid ";
        $idstmt77 = " AND a.penalty_hldr_name = $custid ";
    } else {
        $idstmt   = "";
        $idstmt2  = "";
        $idstmt3  = "";
        $idstmt4  = "";
        $idstmt5  = "";
        $idstmt6  = "";
        $idstmt99 = "";
        $idstmt66 = "";
        $idstmt77 = "";
    }

    /* ================= CUSTOMER LIST QUERY ================= */

    $customerSql = " SELECT id, companynm, cstmrtype, gstin, workph FROM fin_customers WHERE group_type = 5 AND group_subtype = 12 AND (
            id IN (

                    SELECT seltypname FROM fin_opening_balance WHERE opnbalfor = 12 $orgstmt3 $idstmt
    
                    UNION ALL
    
                    SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d     ON c.journal_id = d.id WHERE d.finl_aprvl = '1' $orgstmt6 AND c.expense_reasons = 12 $idstmt2
    
                    UNION ALL
    
                    SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b     ON a.adj_id = b.id WHERE a.status = '1' AND a.inv_typ = 12 $orgstmt4 $idstmt3
    
                    UNION ALL
    
                    SELECT x.paymentLedgerTo_no FROM fin_direct_payments x WHERE x.paymentLdrHdId = '12' AND x.status = '1' AND x.paymentType_code IN ('5') $orgstmt99 $idstmt99
    
                    UNION ALL
    
                    SELECT e.clientnm FROM fin_payment_entry_collection e INNER JOIN fin_payment_entry f     ON e.payent_id = f.id WHERE f.trnscto = 'Collection' $orgstmt5 AND f.pay_approval_stat = '2' AND e.debtor_typ = 12 $idstmt4
    
                    UNION ALL
    
                    SELECT e.particlr FROM fin_payment_entry_others e INNER JOIN fin_payment_entry f     ON e.payent_id = f.id WHERE f.trnscto = 'Others' $orgstmt5 AND f.pay_approval_stat = '2' AND e.othrhd = 12 $idstmt5
    
                    UNION ALL
    
                    SELECT b.payment_creditor FROM fin_payment_entry_patty_cash b INNER JOIN fin_payment_entry a     ON b.parent_id = a.id WHERE a.trnscto = 'Patty_Cash' $orgstmt4 AND a.pay_approval_stat = '2' AND b.head_id = 12 $idstmt66
    
                    UNION ALL
    
                    SELECT a.penalty_hldr_name FROM prj_penalty_dtls a WHERE a.status = '1' $orgstmt77 AND a.party_name = 12 $idstmt77
    
                    UNION ALL
    
                    SELECT a.penalty_hldr_name FROM prj_waveoff f INNER JOIN prj_penalty_dtls a     ON f.pnlty_id = a.id WHERE f.status = '1' AND a.party_name = 12 $orgstmt77 $idstmt77
                )
            OR companynm IN ( SELECT client_id FROM prj_billprint_ei WHERE approve_status = '7' AND client_id != '' $orgstmt1 $idstmt6 )
        ) ORDER BY companynm ASC ";

    $custqry = mysqli_query($con, $customerSql);

    if (!$custqry) {
        die("Customer Ledger Query Error: " . mysqli_error($con));
    }

    $credcnt = mysqli_num_rows($custqry); ?>
    <div class="panel-body" id="custlist4ledgerdiv" style="padding:5px; max-height:420px; overflow:auto;">

        <form id="cfr_frm" method="POST" action="cust_ledg_stmt.php">
            <input type="hidden" id="from_date" name="from_date" value="<?= htmlspecialchars($fdts) ?>">
            <input type="hidden" id="to_date" name="to_date" value="<?= htmlspecialchars($tdts) ?>">
            <input type="hidden" id="orgns" name="orgns" value="<?= $orgns ?>">
            <input type="hidden" id="cust_id" name="cust_id">
        </form>

        <form method="POST" id="excelpdfrm2">
            <input type="hidden" name="action" value="epcledgstmt">
            <input type="hidden" id="organisation_id2" name="organisation_id" value="">
            <input type="hidden" id="frm_date2" name="frm_date" value="">
            <input type="hidden" id="t_date2" name="t_date" value="">
            <input type="hidden" id="c_id2" name="c_id" value="">
        </form>

        <table class="table table-hover table-bordered" id="mdfr" width="100%">
            <thead>
                <tr>
                    <td colspan="4" align="center">
                        <strong>Period:</strong>
                        <?= htmlspecialchars($fmdate) ?> to <?php echo htmlspecialchars($todate); ?>
                    </td>
                    <td colspan="5" align="center">
                        <strong>Organisation:</strong>
                        <?= htmlspecialchars($orgnname) ?>
                    </td>
                </tr>
                <tr class="info">
                    <th style="text-align:center !important;">S/N</th>
                    <th style="text-align:center !important;">Customer/ Company Name</th>
                    <th style="text-align:center !important;">Type</th>
                    <th style="text-align:center !important;">GSTIN</th>
                    <th style="text-align:center !important;">PAN</th>
                    <th style="text-align:right;">Opening Balance</th>
                    <th style="text-align:right;">Total Debit</th>
                    <th style="text-align:right;">Total Credit</th>
                    <th style="text-align:right;">Closing Balance</th>
                </tr>
            </thead>

            <tbody>
                <?php
                if ($credcnt > 0) {

                    $sl          = 0;
                    $all_obamnt  = 0;
                    $all_dramnt  = 0;
                    $all_cramnt  = 0;
                    $all_cbamnt  = 0;

                    while ($custrec = $custqry->fetch_assoc()) {

                        $id = (int)$custrec['id'];

                        $en_ledgdtls = $db->getEPCstatement($fdts, $tdts, $orgns, $id);
                        $ledgdtls    = json_decode($en_ledgdtls, true);

                        if (!is_array($ledgdtls)) {
                            $ledgdtls = array();
                        }

                        $opnbalamt = (float)($ledgdtls['ob'] ?? 0);

                        $totdebamnt  = 0;
                        $totcredamnt = 0;

                        if (
                            isset($ledgdtls['filter_ledg_array']) &&
                            is_array($ledgdtls['filter_ledg_array'])
                        ) {
                            foreach ($ledgdtls['filter_ledg_array'] as $fla) {
                                $totdebamnt  += (float)($fla['dr'] ?? 0);
                                $totcredamnt += (float)($fla['cr'] ?? 0);
                            }
                        }

                        $companynm = ucwords(strtolower($custrec['companynm'] ?? ''));
                        $cstmrtype = $custrec['cstmrtype'] ?? '';
                        $gstin     = $custrec['gstin'] ?? '';

                        if ($gstin === '') {
                            $gstin = '<span style="color:red;">Not Available</span>';
                        } else {
                            $gstin = htmlspecialchars($gstin);
                        }

                        /* ================= PAN / TAN FIX ================= */

                        $CustmerPan = "Not Available";
                        $pan_attach = "";

                        $custqry2 = mysqli_query(
                            $con,
                            "SELECT pan, tan, pan_attach, pan_or_tan_prefer
                             FROM fin_customers
                             WHERE id = $id
                             LIMIT 1"
                        );

                        if ($custqry2 && mysqli_num_rows($custqry2) > 0) {

                            $row2 = mysqli_fetch_assoc($custqry2);

                            /*
                             * mysqli_fetch_assoc() returns an array.
                             * Therefore use ['column_name'], not ->column_name.
                             */
                            $pan_or_tan_prefer = $row2['pan_or_tan_prefer'] ?? '';
                            $tan               = $row2['tan'] ?? '';
                            $pan_attach        = $row2['pan_attach'] ?? '';
                            $pan               = $row2['pan'] ?? '';

                            if ($pan_or_tan_prefer === '0') {
                                $CustmerPan = $pan;
                            } else {
                                $CustmerPan = $tan;
                            }

                            if (empty($CustmerPan)) {
                                $CustmerPan = "Not Available";
                            }
                        }

                        $balance = $opnbalamt + $totcredamnt - $totdebamnt;

                        $all_obamnt += $opnbalamt;
                        $all_dramnt += $totdebamnt;
                        $all_cramnt += $totcredamnt;
                        $all_cbamnt += $balance;

                        $displayOpening = number_format($opnbalamt, 2, '.', '');
                        $displayDebit   = number_format($totdebamnt, 2, '.', '');
                        $displayCredit  = number_format($totcredamnt, 2, '.', '');
                        $displayBalance = number_format($balance, 2, '.', '');

                        $sl++; ?>
                    <tr>
                        <td><?= $sl ?></td>

                        <td>
                            <a onclick="showepcledger(<?= $id ?>)" style="text-decoration:none; cursor:pointer;" data-toggle="modal" data-target="#myModal">
                                <?php echo htmlspecialchars($companynm); ?>
                            </a>
                        </td>

                        <td><?= htmlspecialchars($cstmrtype) ?></td>
                        <td><?= $gstin ?></td>

                        <td>
                            <?php if (!empty($pan_attach)) { ?>
                                <a href="fileDownloader.php?action=PanDownload&file=<?= urlencode($pan_attach) ?>&pan=<?= urlencode($CustmerPan) ?>&loc=2"
                                   target="_blank">
                                    <i class="fa-solid fa-download"></i>
                                    <?php echo htmlspecialchars($CustmerPan); ?>
                                </a>
                            <?php } else { ?>
                                <p style="color:red; margin:0;">
                                    <?php echo htmlspecialchars($CustmerPan); ?>
                                </p>
                            <?php } ?>
                        </td>

                        <td align="right">&#8377;<?php echo $displayOpening; ?></td>
                        <td align="right">&#8377;<?php echo $displayDebit; ?></td>
                        <td align="right">&#8377;<?php echo $displayCredit; ?></td>
                        <td align="right">&#8377;<?php echo $displayBalance; ?></td>
                    </tr>
                <?php
                    }

                    $all_obamnt = number_format($all_obamnt, 2, '.', '');
                    $all_dramnt = number_format($all_dramnt, 2, '.', '');
                    $all_cramnt = number_format($all_cramnt, 2, '.', '');
                    $all_cbamnt = number_format($all_cbamnt, 2, '.', '');
                ?>
                    <tr>
                        <td colspan="5" align="right"><strong>TOTAL</strong></td>
                        <td align="right">&#8377;<strong><?php echo $all_obamnt; ?></strong></td>
                        <td align="right">&#8377;<strong><?php echo $all_dramnt; ?></strong></td>
                        <td align="right">&#8377;<strong><?php echo $all_cramnt; ?></strong></td>
                        <td align="right">&#8377;<strong><?php echo $all_cbamnt; ?></strong></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
<?php
} else if($action=="showepcledgerstmt"){
	$from_date=$_POST['from_date'];
	$to_date=$_POST['to_date'];
	$orgns=$_POST['orgns'];
	$cust_id=$_POST['cust_id'];

	//==============use function=========
		$en_ledgdtls=$db->getEPCstatement($from_date,$to_date,$orgns,$cust_id);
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
	<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-heading">
			<div class="row">
		
				<div class="col-md-9"><strong>EPC Debtor's Ledger</strong></div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1,12)">PDF</button>
				</div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf2(2)">Excel</button>
				</div>
					
				<div class="col-md-1" align="right">
				    <button onclick="printlist('showledgerstmtdiv','EPC Debtors Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
				</div>
			</div>
		</div>
		<div class="panel-body" id="showledgerstmtdiv">

			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
			    	<tr class="warning">
			    		<td colspan="4">
			    			<strong>Customer Name : </strong><?=$companynm?><br>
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
						<th style="text-align: center;">Referance</th>
						<th style="text-align: center;">Particulars</th>
						<th style="text-align: right;">Dr.</th>
						<th style="text-align: right;">Cr.</th>
						<th style="text-align: right;">Balance</th>
					</tr>
			    </thead>
			    <tbody>
					<?php
                    $filter_ledg_array = $filter_ledg_array ?? [];
					if(count($filter_ledg_array)>0){
						$sl=0;
						$all_dr=0;
						$all_cr=0;
						$all_bal=0;
				    	foreach ($filter_ledg_array as $key => $custrec) {
				    		$type=$custrec['type'];
				    		$id=$custrec['id'];
				    		$invoice_no=$custrec['invoice_no'];
				    		$reference=$custrec['particular_name'];
				    		$all_dr+=$dr=$custrec['dr'];
				    		if($dr=="")$dr='0.00';
				    		$all_cr+=$cr=$custrec['cr'];
				    		if($cr=="")$cr='0.00';
				    		$all_bal+=$bal=$custrec['bal'];
				    		$bal=number_format((float)$bal, 2, '.', '');
				    		$createddate=$custrec['createddate'];
				    		$createddate=date("d-m-Y",strtotime($createddate));
				    		
				    		if($type =='1'){
				    		    $prtculr = $custrec['particulars'];
				    		    if($prtculr =='0'){
				    		        $unique_id = '';
				    		        $url = "../collection/direct_ei_view.php?view_id=" . urlencode($id) . "&unique_id=" . urlencode($unique_id) . "&tabtype=all_request";
				    		    }else {
				    		        $unique_id = '';
				    		        $url = "../collection/EI_view.php?view_id=" . urlencode($id) . "&tabtype=1";
				    		    }
				    		}
				    		$sl++;
				    		if($type==7){ ?>
				    			<tr>
			    			<?php } else if ($type==1){ ?>
				    			<tr onclick="window.open('<?php echo $url; ?>', '_blank')"  style="cursor: pointer;" >
				    	    <?php
			    			}else{ ?>
				    			<tr onclick="showInvDtls(12,<?php echo $type; ?>,<?php echo $id; ?>)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
				    		<?php } ?>
				    			<td align="center"><?=$sl?></td>
				    			<td align="center"><?=$createddate?></td>
				    			<td align="center"><?=$reference?></td>
				    			<td align="center"><?=$invoice_no?></td>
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
else if($action=="empEpfLdgr"){
	$from_date=date("Y-m-d",strtotime($_REQUEST['fdts']));
	$to_date=date("Y-m-d",strtotime($_REQUEST['tdts']));
	$uniqueidres=$db->getRecordsfromDatabase("fyear,fmonth,hamd_req_id","hr_attendance_appr_details","m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'","","");
	$salprocescnt=$uniqueidres->num_rows;
	?>
		<div class="panel-body" id="empepfldgdiv" style="padding: 5px;max-height: 420px;overflow: auto;">
			<form id="epfpayable" method="POST" action="">
				<input type="hidden" id="action" name="action" value="dlempepf">
				<input type="hidden" name="fdts" value="<?=$from_date?>">
				<input type="hidden" name="tdts" value="<?=$to_date?>">
			</form>
			<script type="text/javascript">
				/*$(document).ready(function() { 
					startclock ();
					$('#example2').DataTable();
				});*/
			</script>
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
			    	<!-- <tr class="warning">
                        <td colspan="7" align="center"><strong>EPF Payable</strong></td>
                    </tr> -->
                    <tr class="success">
                       <th>S/N</th>
                       <th>Date</th>
                       <th>Ref. No.</th>
                       <th>Particulars</th>
                       <th class="alright">Dr.</th>
                       <th class="alright">Cr.</th>
                       <th class="alright">Balance</th>
                    </tr>
			    </thead>
			    <tbody>
					<?php
                    $epfpay_array=array();
                    if($salprocescnt>0){
                        while($salpcsdtl=$uniqueidres->fetch_assoc()){
                        	$hamd_req_id=$salpcsdtl['hamd_req_id'];
                        	$fyear=$salpcsdtl['fyear'];
                        	$fmonth=$salpcsdtl['fmonth'];
                        	$tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);
                        	$created_on="$fyear-$fmonth-$tot_days";

                        	$temparry['created_on']=$created_on;
	                        //=========tot_emp_epf=============

	                            $epf_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='EPF EMPLOYEE' AND status='1' ORDER BY id DESC LIMIT 1");
	                            $tot_emp_epf=0;
                        		$temparry['type']=1;
	                            $temparry['particulars']="Employee EPF @ ".$epf_rate."%";

	                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id","c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'","","");
	                            $gstcnt=$gstres->num_rows;
	                            while($gstdtl=$gstres->fetch_assoc()){
	                                $working_days=$gstdtl['working_days'];
	                                $basic=$gstdtl['basic'];
	                                $total_ctc=$gstdtl['total_ctc'];
	                                $gross=$gstdtl['gross'];
							        $basic=str_replace(",", "", $basic);
							        $total_ctc=str_replace(",", "", $total_ctc);
							        $gross=str_replace(",", "", $gross);
	                                $epf_actual=$basic*$epf_rate/100;
	                                $epf_payable=($epf_actual/$tot_days)*$working_days;
	                                $tot_emp_epf+=$epf_payable;
	                            }

	                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
	                            $epfpay_array[$hamd_req_id][]=$temparry;
	                            unset($temparry);
	                            $gstres->data_seek(0);
	                            //echo"<br>epf_payable_bal=".$epf_payable_bal;
	                        //=========tot_emp_epf=============
                        }

                        $slno=0;
                        //echo"<pre>";print_r($epfpay_array);echo"</pre>";
                        $epf_payable_bal=0;
                        foreach($epfpay_array as $unique_id => $epfval){
                        	foreach($epfval as $epfrec){
	                            $type=$epfrec['type'];
	                            $created_on=$epfrec['created_on'];
	                            $createdMonth=date("M",strtotime($created_on));
	                            //$unique_id=$epfrec['unique_id'];
	                            $particulars=$epfrec['particulars'];
	                            $tot_emp_epf=$epfrec['tot_emp_epf'];
	                            $epf_payable_bal+=$tot_emp_epf;
	                            $slno++;
	                            ?>
	                            <tr onclick="showEpfDtls(<?=$type?>,'<?=$unique_id?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal">
	                                <td><?=$slno?></td>
	                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
	                                <td><?=$unique_id?></td>
	                                <td><?=$createdMonth?></td>
	                                <td></td>
	                                <td align="right"><?=$tot_emp_epf?></td>
	                                <td align="right"><?=$epf_payable_bal?></td>
	                            </tr>
	                            <?php $slno++;
	                            $epf_payable_bal=$epf_payable_bal-$tot_emp_epf; ?>
	                            <tr>
	                                <td><?=$slno?></td>
	                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
	                                <td><?=$unique_id?></td>
	                                <td>EPF Payable</td>
	                                <td align="right"><?=$tot_emp_epf?></td>
	                                <td align="right"></td>
	                                <td align="right"><?=$epf_payable_bal?></td>
	                            </tr>
                        	<?php }
                        }
                    }else{ ?>
                        <tr>
                            <td colspan="7"><strong style="color:red;">! No Record Found !</strong></td>
                        </tr>
                    <?php } ?>
				</tbody>
			</table>
		</div>
	<?php
}
else if($action=="emprEpfLdgr"){
	$from_date=date("Y-m-d",strtotime($_REQUEST['fdts']));
	$to_date=date("Y-m-d",strtotime($_REQUEST['tdts']));
	$uniqueidres=$db->getRecordsfromDatabase("fyear,fmonth,hamd_req_id","hr_attendance_appr_details","m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'","","");
	$salprocescnt=$uniqueidres->num_rows;
	?>
		<div class="panel-body" id="emprepfldgdiv" style="padding: 5px;max-height: 420px;overflow: auto;">
			<form id="epfpayable" method="POST" action="">
				<input type="hidden" id="action" name="action" value="dlemprepf">
				<input type="hidden" name="fdts" value="<?=$from_date?>">
				<input type="hidden" name="tdts" value="<?=$to_date?>">
			</form>
			<script type="text/javascript">
				/*$(document).ready(function() { 
					startclock ();
					$('#example2').DataTable();
				});*/
			</script>
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
			    	<!-- <tr class="warning">
                        <td colspan="7" align="center"><strong>EPF Payable</strong></td>
                    </tr> -->
                    <tr class="success">
                       <th>S/N</th>
                       <th>Date</th>
                       <th>Ref. No.</th>
                       <th>Particulars</th>
                       <th class="alright">Dr.</th>
                       <th class="alright">Cr.</th>
                       <th class="alright">Balance</th>
                    </tr>
			    </thead>
			    <tbody>
					<?php
                    $epfpay_array=array();
                    if($salprocescnt>0){
                        while($salpcsdtl=$uniqueidres->fetch_assoc()){
                        	$hamd_req_id=$salpcsdtl['hamd_req_id'];
                        	$fyear=$salpcsdtl['fyear'];
                        	$fmonth=$salpcsdtl['fmonth'];
                        	$tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);
                        	$created_on="$fyear-$fmonth-$tot_days";
                        	$temparry['created_on']=$created_on;
	                        //=========tot_empr_epf=============
	                            $epf_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='EPF EMPLOYER EPF' AND status='1' ORDER BY id DESC LIMIT 1");
	                            $tot_emp_epf=0;
	                            $temparry['created_on']=$created_on;
	                            $temparry['type']=2;
	                            $temparry['particulars']="Employer EPF @ ".$epf_rate."%";
	                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id","c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'","","");
	                            while($gstdtl=$gstres->fetch_assoc()){
	                                $working_days=$gstdtl['working_days'];
	                                $basic=$gstdtl['basic'];
	                                $total_ctc=$gstdtl['total_ctc'];
	                                $gross=$gstdtl['gross'];
							        $basic=str_replace(",", "", $basic);
							        $total_ctc=str_replace(",", "", $total_ctc);
							        $gross=str_replace(",", "", $gross);

	                                $epf_actual=$basic*$epf_rate/100;
	                                $epf_payable=($epf_actual/$tot_days)*$working_days;
	                                $tot_emp_epf+=$epf_payable;
	                            }
	                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
	                            //$temparry['epf_payable_bal']=number_format((float)$epf_payable_bal, 2, '.', '');
	                            $epfpay_array[$hamd_req_id][]=$temparry;
	                            unset($temparry);
	                            $gstres->data_seek(0);
	                        //=========tot_empr_epf=============
                        }

                        $slno=0;
                        //echo"<pre>";print_r($epfpay_array);echo"</pre>";
                        $epf_payable_bal=0;
                        foreach($epfpay_array as $unique_id => $epfval){
                        	foreach($epfval as $epfrec){
	                            $type=$epfrec['type'];
	                            $created_on=$epfrec['created_on'];
	                            $createdMonth=date("M",strtotime($created_on));
	                            $particulars=$epfrec['particulars'];
	                            $tot_emp_epf=$epfrec['tot_emp_epf'];
	                            $epf_payable_bal+=$tot_emp_epf;
	                            $slno++;
	                            ?>
	                            <tr onclick="showEpfDtls(<?=$type?>,'<?=$unique_id?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal">
	                                <td><?=$slno?></td>
	                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
	                                <td><?=$unique_id?></td>
	                                <td><?=$createdMonth?></td>
	                                <td></td>
	                                <td align="right"><?=$tot_emp_epf?></td>
	                                <td align="right"><?=$epf_payable_bal?></td>
	                            </tr>
	                            <?php $slno++;
	                            $epf_payable_bal=$epf_payable_bal-$tot_emp_epf; ?>
	                            <tr>
	                                <td><?=$slno?></td>
	                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
	                                <td><?=$unique_id?></td>
	                                <td>EPF Payable</td>
	                                <td align="right"><?=$tot_emp_epf?></td>
	                                <td align="right"></td>
	                                <td align="right"><?=$epf_payable_bal?></td>
	                            </tr>
                        	<?php }
                        }
                    }else{ ?>
                        <tr>
                            <td colspan="7"><strong style="color:red;">! No Record Found !</strong></td>
                        </tr>
                    <?php } ?>
				</tbody>
			</table>
		</div>
	<?php
}
else if($action=="emprEpsLdgr"){
	$from_date=date("Y-m-d",strtotime($_REQUEST['fdts']));
	$to_date=date("Y-m-d",strtotime($_REQUEST['tdts']));
	$uniqueidres=$db->getRecordsfromDatabase("fyear,fmonth,hamd_req_id","hr_attendance_appr_details","m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'","","");
	$salprocescnt=$uniqueidres->num_rows;
	?>
		<div class="panel-body" id="emprepsldgdiv" style="padding: 5px;max-height: 420px;overflow: auto;">
			<form id="epfpayable" method="POST" action="">
				<input type="hidden" id="action" name="action" value="dlempreps">
				<input type="hidden" name="fdts" value="<?=$from_date?>">
				<input type="hidden" name="tdts" value="<?=$to_date?>">
			</form>
			<script type="text/javascript">
				/*$(document).ready(function() { 
					startclock ();
					$('#example2').DataTable();
				});*/
			</script>
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
			    	<!-- <tr class="warning">
                        <td colspan="7" align="center"><strong>EPF Payable</strong></td>
                    </tr> -->
                    <tr class="success">
                       <th>S/N</th>
                       <th>Date</th>
                       <th>Ref. No.</th>
                       <th>Particulars</th>
                       <th class="alright">Dr.</th>
                       <th class="alright">Cr.</th>
                       <th class="alright">Balance</th>
                    </tr>
			    </thead>
			    <tbody>
					<?php
                    $epfpay_array=array();
                    if($salprocescnt>0){
                        while($salpcsdtl=$uniqueidres->fetch_assoc()){
                        	$hamd_req_id=$salpcsdtl['hamd_req_id'];
                        	$fyear=$salpcsdtl['fyear'];
                        	$fmonth=$salpcsdtl['fmonth'];
                        	$tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);
                        	$created_on="$fyear-$fmonth-$tot_days";
                        	$temparry['created_on']=$created_on;
	                        //=========tot_empr_eps=============
	                            $epf_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='EPF EMPLOYER EPS' AND status='1' ORDER BY id DESC LIMIT 1");
	                            $tot_emp_epf=0;
	                            $temparry['created_on']=$created_on;
	                            $temparry['type']=3;
	                            $temparry['particulars']="Employer EPS @ ".$epf_rate."%";

	                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id","c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'","","");
	                            while($gstdtl=$gstres->fetch_assoc()){
	                                $working_days=$gstdtl['working_days'];
	                                $basic=$gstdtl['basic'];
	                                $total_ctc=$gstdtl['total_ctc'];
	                                $gross=$gstdtl['gross'];
							        $basic=str_replace(",", "", $basic);
							        $total_ctc=str_replace(",", "", $total_ctc);
							        $gross=str_replace(",", "", $gross);

	                                $epf_actual=$basic*$epf_rate/100;
	                                $epf_payable=($epf_actual/$tot_days)*$working_days;
	                                $tot_emp_epf+=$epf_payable;
	                            }
	                            
	                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
	                            //$temparry['epf_payable_bal']=number_format((float)$epf_payable_bal, 2, '.', '');
	                            $epfpay_array[$hamd_req_id][]=$temparry;
	                            unset($temparry);
	                        //=========tot_empr_eps=============
                        }

                        $slno=0;
                        //echo"<pre>";print_r($epfpay_array);echo"</pre>";
                        $epf_payable_bal=0;
                        foreach($epfpay_array as $unique_id => $epfval){
                        	foreach($epfval as $epfrec){
	                            $type=$epfrec['type'];
	                            $created_on=$epfrec['created_on'];
	                            $createdMonth=date("M",strtotime($created_on));
	                            $particulars=$epfrec['particulars'];
	                            $tot_emp_epf=$epfrec['tot_emp_epf'];
	                            $epf_payable_bal+=$tot_emp_epf;
	                            $slno++;
	                            ?>
	                            <tr onclick="showEpfDtls(<?=$type?>,'<?=$unique_id?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal">
	                                <td><?=$slno?></td>
	                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
	                                <td><?=$unique_id?></td>
	                                <td><?=$createdMonth?></td>
	                                <td></td>
	                                <td align="right"><?=$tot_emp_epf?></td>
	                                <td align="right"><?=$epf_payable_bal?></td>
	                            </tr>
	                            <?php $slno++;
	                            $epf_payable_bal=$epf_payable_bal-$tot_emp_epf; ?>
	                            <tr>
	                                <td><?=$slno?></td>
	                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
	                                <td><?=$unique_id?></td>
	                                <td>EPF Payable</td>
	                                <td align="right"><?=$tot_emp_epf?></td>
	                                <td align="right"></td>
	                                <td align="right"><?=$epf_payable_bal?></td>
	                            </tr>
                        	<?php }
                        }
                    }else{ ?>
                        <tr>
                            <td colspan="7"><strong style="color:red;">! No Record Found !</strong></td>
                        </tr>
                    <?php } ?>
				</tbody>
			</table>
		</div>
	<?php
}
else if($action=="epfPayLdgr"){
	$from_date=date("Y-m-d",strtotime($_REQUEST['fdts']));
	$to_date=date("Y-m-d",strtotime($_REQUEST['tdts']));
	$uniqueidres=$db->getRecordsfromDatabase("fyear,fmonth,hamd_req_id","hr_attendance_appr_details","m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'","","");
	$salprocescnt=$uniqueidres->num_rows;
	?>
		<div class="panel-body" id="epfpbleldgdiv" style="padding: 5px;max-height: 420px;overflow: auto;">
			<form id="epfpayable" method="POST" action="">
				<input type="hidden" id="action" name="action" value="dlepfpayable">
				<input type="hidden" name="fdts" value="<?=$from_date?>">
				<input type="hidden" name="tdts" value="<?=$to_date?>">
			</form>
			<script type="text/javascript">
				/*$(document).ready(function() { 
					startclock ();
					$('#example2').DataTable();
				});*/
			</script>
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
			    	<!-- <tr class="warning">
                        <td colspan="7" align="center"><strong>EPF Payable</strong></td>
                    </tr> -->
                    <tr class="success">
                       <th>S/N</th>
                       <th>Date</th>
                       <th>Ref. No.</th>
                       <th>Particulars</th>
                       <th class="alright">Dr.</th>
                       <th class="alright">Cr.</th>
                       <th class="alright">Balance</th>
                    </tr>
			    </thead>
			    <tbody>
					<?php
                    $epfpay_array=array();
                    if($salprocescnt>0){
                       while ($salpcsdtl = $uniqueidres->fetch_assoc()) {
                            $hamd_req_id = $salpcsdtl['hamd_req_id'];
                            $fyear = (int)$salpcsdtl['fyear'];
                            $fmonth = (int)$salpcsdtl['fmonth'];
                            $tot_days = (int)cal_days_in_month(CAL_GREGORIAN, $fmonth, $fyear);
                        
                            $created_on = "$fyear-$fmonth-$tot_days";
                        
                            //=========================
                            // Employee EPF
                            //=========================
                        
                            $temparry = array();
                            $temparry['created_on'] = $created_on;
                        
                            $epf_rate = $db->shownamefromidAlt(
                                "value",
                                "hr_mstr_statutory_copy",
                                "segment='EPF EMPLOYEE' AND status='1' ORDER BY id DESC LIMIT 1"
                            );
                        
                            $epf_rate = (float)preg_replace('/[^0-9.\-]/', '', (string)$epf_rate);
                        
                            $tot_emp_epf = 0;
                        
                            $temparry['type'] = 1;
                            $temparry['particulars'] = "Employee EPF @ ".$epf_rate."%";
                        
                            $gstres = $db->getRecordsfromDatabase(
                                "a.mstr_id,a.emp_name,a.pd AS working_days,a.created_on,b.basic,b.total_ctc,b.gross",
                                "hr_attendance_monthly_details a
                                LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id
                                LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id",
                                "c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'",
                                "",
                                ""
                            );
                        
                            while($gstdtl = $gstres->fetch_assoc()){
                        
                                $working_days = (float)$gstdtl['working_days'];
                                $basic = (float)preg_replace('/[^0-9.\-]/', '', (string)$gstdtl['basic']);
                        
                                $epf_actual = ($basic * $epf_rate) / 100;
                        
                                $epf_payable = 0;
                                if($tot_days>0){
                                    $epf_payable = ($epf_actual / $tot_days) * $working_days;
                                }
                        
                                $tot_emp_epf += $epf_payable;
                            }
                        
                            $temparry['tot_emp_epf'] = number_format($tot_emp_epf,2,'.','');
                            $epfpay_array[$hamd_req_id][] = $temparry;
                        
                            unset($temparry);
                        
                            $gstres->data_seek(0);
                        
                            //=========================
                            // Employer EPF
                            //=========================
                        
                            $temparry = array();
                            $temparry['created_on'] = $created_on;
                        
                            $epf_rate = $db->shownamefromidAlt(
                                "value",
                                "hr_mstr_statutory_copy",
                                "segment='EPF EMPLOYER EPF' AND status='1' ORDER BY id DESC LIMIT 1"
                            );
                        
                            $epf_rate = (float)preg_replace('/[^0-9.\-]/', '', (string)$epf_rate);
                        
                            $tot_emp_epf = 0;
                        
                            $temparry['type'] = 2;
                            $temparry['particulars'] = "Employer EPF @ ".$epf_rate."%";
                        
                            $gstres = $db->getRecordsfromDatabase(
                                "a.mstr_id,a.emp_name,a.pd AS working_days,a.created_on,b.basic,b.total_ctc,b.gross",
                                "hr_attendance_monthly_details a
                                LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id
                                LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id",
                                "c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'",
                                "",
                                ""
                            );
                        
                            while($gstdtl = $gstres->fetch_assoc()){
                        
                                $working_days = (float)$gstdtl['working_days'];
                                $basic = (float)preg_replace('/[^0-9.\-]/', '', (string)$gstdtl['basic']);
                        
                                $epf_actual = ($basic * $epf_rate) / 100;
                        
                                $epf_payable = 0;
                                if($tot_days>0){
                                    $epf_payable = ($epf_actual / $tot_days) * $working_days;
                                }
                        
                                $tot_emp_epf += $epf_payable;
                            }
                        
                            $temparry['tot_emp_epf'] = number_format($tot_emp_epf,2,'.','');
                            $epfpay_array[$hamd_req_id][] = $temparry;
                        
                            unset($temparry);
                        
                            $gstres->data_seek(0);
                        
                            //=========================
                            // Employer EPS
                            //=========================
                        
                            $temparry = array();
                            $temparry['created_on'] = $created_on;
                        
                            $epf_rate = $db->shownamefromidAlt(
                                "value",
                                "hr_mstr_statutory_copy",
                                "segment='EPF EMPLOYER EPS' AND status='1' ORDER BY id DESC LIMIT 1"
                            );
                        
                            $epf_rate = (float)preg_replace('/[^0-9.\-]/', '', (string)$epf_rate);
                        
                            $tot_emp_epf = 0;
                        
                            $temparry['type'] = 3;
                            $temparry['particulars'] = "Employer EPS @ ".$epf_rate."%";
                        
                            $gstres = $db->getRecordsfromDatabase(
                                "a.mstr_id,a.emp_name,a.pd AS working_days,a.created_on,b.basic,b.total_ctc,b.gross",
                                "hr_attendance_monthly_details a
                                LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id
                                LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id",
                                "c.hamd_req_id='$hamd_req_id' AND c.m_actn='1' AND a.status='1'",
                                "",
                                ""
                            );
                        
                            while($gstdtl = $gstres->fetch_assoc()){
                        
                                $working_days = (float)$gstdtl['working_days'];
                                $basic = (float)preg_replace('/[^0-9.\-]/', '', (string)$gstdtl['basic']);
                        
                                $epf_actual = ($basic * $epf_rate) / 100;
                        
                                $epf_payable = 0;
                                if($tot_days>0){
                                    $epf_payable = ($epf_actual / $tot_days) * $working_days;
                                }
                        
                                $tot_emp_epf += $epf_payable;
                            }
                        
                            $temparry['tot_emp_epf'] = number_format($tot_emp_epf,2,'.','');
                            $epfpay_array[$hamd_req_id][] = $temparry;
                        
                            unset($temparry);
                        }

                        $slno=0;
                        //echo"<pre>";print_r($epfpay_array);echo"</pre>";
                        $epf_payable_bal=0;
                        foreach($epfpay_array as $unique_id => $epfval){
                        	foreach($epfval as $epfrec){
	                            $type=$epfrec['type'];
	                            $created_on=$epfrec['created_on'];
	                            if($slno==0)$in_created_on=$created_on;
	                            //$unique_id=$epfrec['unique_id'];
	                            $particulars=$epfrec['particulars'];
	                            $tot_emp_epf=$epfrec['tot_emp_epf'];
	                            $epf_payable_bal+=$tot_emp_epf;
	                            $slno++;
	                            ?>
	                            <tr onclick="showEpfDtls(<?=$type?>,'<?=$unique_id?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal">
	                                <td><?=$slno?></td>
	                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
	                                <td><?=$unique_id?></td>
	                                <td><?=$particulars?></td>
	                                <td></td>
	                                <td align="right"><?=$tot_emp_epf?></td>
	                                <td align="right"><?=$epf_payable_bal?></td>
	                            </tr>
	                            <?php
                        	}
                        }

                        if(count($epfpay_array)>0){
	                        $epfsalres=$db->getRecordsfromDatabase("a.id, a.pmt_no, b.othrhd, b.paid_othr_amt, a.sec_apprv_date AS createddate, a.bankacc_id, d.accnm","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_bankaccount d ON a.bankacc_id=d.id","a.pay_approval_stat='2' AND a.trnscto='Others' AND b.othrhd IN(21) AND a.sec_apprv_date>'$in_created_on'","","");
	                        while($epfsalrec=$epfsalres->fetch_assoc()){
	                        	$pmt_id=$epfsalrec['id'];
	                        	$pmt_no=$epfsalrec['pmt_no'];
	                        	$othrhd=$epfsalrec['othrhd'];
	                        	$createddate=$epfsalrec['createddate'];
	                        	$accnm=$epfsalrec['accnm'];
	                        	$paid_othr_amt=$epfsalrec['paid_othr_amt'];
	                        	//$ref="EPF Payable";
	                        	//else if($othrhd==19)$ref="Employer EPF @ 3.67%";
	                        	//else if($othrhd==18)$ref="Employer EPS @ 8.33%";
	                            $slno++;
	                            $epf_payable_bal=$epf_payable_bal-$paid_othr_amt; ?>
	                            <tr onclick="epfesipmtdetails(21,'<?=$pmt_id?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal">
	                                <td><?=$slno?></td>
	                                <td><?=date("d-m-Y",strtotime($createddate))?></td>
	                                <td><?=$pmt_no?></td>
	                                <td><?=$accnm?></td>
	                                <td align="right"><?=$paid_othr_amt?></td>
	                                <td align="right"></td>
	                                <td align="right"><?=$epf_payable_bal?></td>
	                            </tr>
	                		<?php }
	                	}
                    }else{ ?>
                        <tr>
                            <td colspan="7"><strong style="color:red;">! No Record Found !</strong></td>
                        </tr>
                    <?php } ?>
				</tbody>
			</table>
		</div>
	<?php
}
else if($action=="empEsiLdgr"){
	$from_date=date("Y-m-d",strtotime($_REQUEST['fdts']));
	$to_date=date("Y-m-d",strtotime($_REQUEST['tdts']));
	$uniqueidres=$db->getRecordsfromDatabase("fyear,fmonth,hamd_req_id","hr_attendance_appr_details","m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'","","");
	$salprocescnt=$uniqueidres->num_rows;
	?>
		<div class="panel-body" id="empesildgdiv" style="padding: 5px;max-height: 420px;overflow: auto;">
			<form id="epfpayable" method="POST" action="">
				<input type="hidden" id="action" name="action" value="dlempesi">
				<input type="hidden" name="fdts" value="<?=$from_date?>">
				<input type="hidden" name="tdts" value="<?=$to_date?>">
			</form>
			<script type="text/javascript">
				/*$(document).ready(function() { 
					startclock ();
					$('#example2').DataTable();
				});*/
			</script>
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
			    	<!-- <tr class="warning">
                        <td colspan="7" align="center"><strong>EPF Payable</strong></td>
                    </tr> -->
                    <tr class="success">
                       <th>S/N</th>
                       <th>Date</th>
                       <th>Ref. No.</th>
                       <th>Particulars</th>
                       <th class="alright">Dr.</th>
                       <th class="alright">Cr.</th>
                       <th class="alright">Balance</th>
                    </tr>
			    </thead>
			    <tbody>
					<?php
                    $epfpay_array=array();
                    if($salprocescnt>0){
                        while($salpcsdtl=$uniqueidres->fetch_assoc()){
                        	$hamd_req_id=$salpcsdtl['hamd_req_id'];
                        	$fyear=$salpcsdtl['fyear'];
                        	$fmonth=$salpcsdtl['fmonth'];
                        	$tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);
                        	$created_on="$fyear-$fmonth-$tot_days";
                        	$temparry['created_on']=$created_on;
	                        //=========tot_esi_emp=============

	                            $esi_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='ESI EMPLOYEE' AND status='1' ORDER BY id DESC LIMIT 1");
	                            $tot_emp_epf=0;
                        		$temparry['type']=1;
	                            $temparry['particulars']="Employee ESI @ ".$esi_rate."%";

	                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id","REPLACE(b.gross, ',', '')<21000 AND a.unique_id='$hamd_req_id' AND a.status='1'","","");
	                            $gstcnt=$gstres->num_rows;
	                            while($gstdtl=$gstres->fetch_assoc()){
	                                $working_days=$gstdtl['working_days'];
	                                $basic=$gstdtl['basic'];
	                                $total_ctc=$gstdtl['total_ctc'];
	                                $gross=$gstdtl['gross'];
							        $basic=str_replace(",", "", $basic);
							        $total_ctc=str_replace(",", "", $total_ctc);
							        $gross=str_replace(",", "", $gross);
	                                $epf_actual=$gross*$esi_rate/100;
	                                $epf_payable=($epf_actual/$tot_days)*$working_days;
	                                $tot_emp_epf+=$epf_payable;
	                            }

	                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
	                            $epfpay_array[$hamd_req_id][]=$temparry;
	                            unset($temparry);
	                            $gstres->data_seek(0);
	                            //echo"<br>epf_payable_bal=".$epf_payable_bal;
	                        //=========tot_esi_emp=============
                        }

                        $slno=0;
                        //echo"<pre>";print_r($epfpay_array);echo"</pre>";
                        $epf_payable_bal=0;
                        foreach($epfpay_array as $unique_id => $epfval){
                        	foreach($epfval as $epfrec){
	                            $type=$epfrec['type'];
	                            $created_on=$epfrec['created_on'];
	                            $createdMonth=date("M",strtotime($created_on));
	                            $particulars=$epfrec['particulars'];
	                            $tot_emp_epf=$epfrec['tot_emp_epf'];
	                            $epf_payable_bal+=$tot_emp_epf;
	                            $slno++;
	                            ?>
	                            <tr onclick="showEsiDtls(<?=$type?>,'<?=$unique_id?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal">
	                                <td><?=$slno?></td>
	                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
	                                <td><?=$unique_id?></td>
	                                <td><?=$createdMonth?></td>
	                                <td></td>
	                                <td align="right"><?=$tot_emp_epf?></td>
	                                <td align="right"><?=$epf_payable_bal?></td>
	                            </tr>
	                            <?php $slno++;
	                            $epf_payable_bal=$epf_payable_bal-$tot_emp_epf; ?>
	                            <tr>
	                                <td><?=$slno?></td>
	                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
	                                <td><?=$unique_id?></td>
	                                <td>ESI Payable</td>
	                                <td align="right"><?=$tot_emp_epf?></td>
	                                <td align="right"></td>
	                                <td align="right"><?=$epf_payable_bal?></td>
	                            </tr>
                        	<?php }
                        }
                    }else{ ?>
                        <tr>
                            <td colspan="7"><strong style="color:red;">! No Record Found !</strong></td>
                        </tr>
                    <?php } ?>
				</tbody>
			</table>
		</div>
	<?php
}
else if($action=="emprEsiLdgr"){
	$from_date=date("Y-m-d",strtotime($_REQUEST['fdts']));
	$to_date=date("Y-m-d",strtotime($_REQUEST['tdts']));
	$uniqueidres=$db->getRecordsfromDatabase("fyear,fmonth,hamd_req_id","hr_attendance_appr_details","m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'","","");
	$salprocescnt=$uniqueidres->num_rows;
	?>
		<div class="panel-body" id="empresildgdiv" style="padding: 5px;max-height: 420px;overflow: auto;">
			<form id="epfpayable" method="POST" action="">
				<input type="hidden" id="action" name="action" value="dlempresi">
				<input type="hidden" name="fdts" value="<?=$from_date?>">
				<input type="hidden" name="tdts" value="<?=$to_date?>">
			</form>
			<script type="text/javascript">
				/*$(document).ready(function() { 
					startclock ();
					$('#example2').DataTable();
				});*/
			</script>
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
			    	<!-- <tr class="warning">
                        <td colspan="7" align="center"><strong>EPF Payable</strong></td>
                    </tr> -->
                    <tr class="success">
                       <th>S/N</th>
                       <th>Date</th>
                       <th>Ref. No.</th>
                       <th>Particulars</th>
                       <th class="alright">Dr.</th>
                       <th class="alright">Cr.</th>
                       <th class="alright">Balance</th>
                    </tr>
			    </thead>
			    <tbody>
					<?php
                    $epfpay_array=array();
                    if($salprocescnt>0){
                        while($salpcsdtl=$uniqueidres->fetch_assoc()){
                        	$hamd_req_id=$salpcsdtl['hamd_req_id'];
                        	$fyear=$salpcsdtl['fyear'];
                        	$fmonth=$salpcsdtl['fmonth'];
                        	$tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);
                        	$created_on="$fyear-$fmonth-$tot_days";
                        	$temparry['created_on']=$created_on;
	                        //=========tot_esi_empr=============
	                            $esi_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='ESI EMPLOYER' AND status='1' ORDER BY id DESC LIMIT 1");
	                            $tot_emp_epf=0;
	                            $temparry['created_on']=$created_on;
	                            $temparry['type']=2;
	                            $temparry['particulars']="Employer ESI @ ".$esi_rate."%";
	                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id","REPLACE(b.gross, ',', '')<21000 AND a.unique_id='$hamd_req_id' AND a.status='1'","","");
	                            while($gstdtl=$gstres->fetch_assoc()){
	                                $working_days=$gstdtl['working_days'];
	                                $basic=$gstdtl['basic'];
	                                $total_ctc=$gstdtl['total_ctc'];
	                                $gross=$gstdtl['gross'];
							        $basic=str_replace(",", "", $basic);
							        $total_ctc=str_replace(",", "", $total_ctc);
							        $gross=str_replace(",", "", $gross);

	                                $epf_actual=$gross*$esi_rate/100;
	                                $epf_payable=($epf_actual/$tot_days)*$working_days;
	                                $tot_emp_epf+=$epf_payable;
	                            }
	                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
	                            //$temparry['epf_payable_bal']=number_format((float)$epf_payable_bal, 2, '.', '');
	                            $epfpay_array[$hamd_req_id][]=$temparry;
	                            unset($temparry);
	                            $gstres->data_seek(0);
	                        //=========tot_esi_empr=============
                        }

                        $slno=0;
                        //echo"<pre>";print_r($epfpay_array);echo"</pre>";
                        $epf_payable_bal=0;
                        foreach($epfpay_array as $unique_id => $epfval){
                        	foreach($epfval as $epfrec){
	                            $type=$epfrec['type'];
	                            $created_on=$epfrec['created_on'];
	                            $createdMonth=date("M",strtotime($created_on));
	                            $particulars=$epfrec['particulars'];
	                            $tot_emp_epf=$epfrec['tot_emp_epf'];
	                            $epf_payable_bal+=$tot_emp_epf;
	                            $slno++;
	                            ?>
	                            <tr onclick="showEsiDtls(<?=$type?>,'<?=$unique_id?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal">
	                                <td><?=$slno?></td>
	                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
	                                <td><?=$unique_id?></td>
	                                <td><?=$createdMonth?></td>
	                                <td></td>
	                                <td align="right"><?=$tot_emp_epf?></td>
	                                <td align="right"><?=$epf_payable_bal?></td>
	                            </tr>
	                            <?php $slno++;
	                            $epf_payable_bal=$epf_payable_bal-$tot_emp_epf; ?>
	                            <tr>
	                                <td><?=$slno?></td>
	                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
	                                <td><?=$unique_id?></td>
	                                <td>ESI Payable</td>
	                                <td align="right"><?=$tot_emp_epf?></td>
	                                <td align="right"></td>
	                                <td align="right"><?=$epf_payable_bal?></td>
	                            </tr>
                        	<?php }
                        }
                    }else{ ?>
                        <tr>
                            <td colspan="7"><strong style="color:red;">! No Record Found !</strong></td>
                        </tr>
                    <?php } ?>
				</tbody>
			</table>
		</div>
	<?php
}
else if($action=="esiPayLdgr"){
	$from_date=date("Y-m-d",strtotime($_REQUEST['fdts']));
	$to_date=date("Y-m-d",strtotime($_REQUEST['tdts']));
	$uniqueidres=$db->getRecordsfromDatabase("fyear,fmonth,hamd_req_id","hr_attendance_appr_details","m_actn='1' AND CONCAT(fyear,'-',fmonth,'-',DAY(LAST_DAY(CONCAT(fyear,'-',fmonth,'-','01')))) BETWEEN '$from_date' AND '$to_date'","","");
	$salprocescnt=$uniqueidres->num_rows;
	?>
		<div class="panel-body" id="esipbleldgdiv" style="padding: 5px;max-height: 420px;overflow: auto;">
			<form id="epfpayable" method="POST" action="">
				<input type="hidden" id="action" name="action" value="dlesipble">
				<input type="hidden" name="fdts" value="<?=$from_date?>">
				<input type="hidden" name="tdts" value="<?=$to_date?>">
			</form>
			<script type="text/javascript">
				/*$(document).ready(function() { 
					startclock ();
					$('#example2').DataTable();
				});*/
			</script>
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
			    	<!-- <tr class="warning">
                        <td colspan="7" align="center"><strong>EPF Payable</strong></td>
                    </tr> -->
                    <tr class="success">
                       <th>S/N</th>
                       <th>Date</th>
                       <th>Ref. No.</th>
                       <th>Particulars</th>
                       <th class="alright">Dr.</th>
                       <th class="alright">Cr.</th>
                       <th class="alright">Balance</th>
                    </tr>
			    </thead>
			    <tbody>
					<?php
                    $epfpay_array=array();
                    if($salprocescnt>0){
                        while($salpcsdtl=$uniqueidres->fetch_assoc()){
                        	$hamd_req_id=$salpcsdtl['hamd_req_id'];
                        	$fyear=$salpcsdtl['fyear'];
                        	$fmonth=$salpcsdtl['fmonth'];
                        	$tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);
                        	$created_on="$fyear-$fmonth-$tot_days";
                        	$temparry['created_on']=$created_on;
	                        //=========tot_esi_emp=============

	                            $esi_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='ESI EMPLOYEE' AND status='1' ORDER BY id DESC LIMIT 1");
	                            $tot_emp_epf=0;
                        		$temparry['type']=1;
	                            $temparry['particulars']="Employee ESI @ ".$esi_rate."%";

	                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id","REPLACE(b.gross, ',', '')<21000 AND a.unique_id='$hamd_req_id' AND a.status='1'","","");
	                            $gstcnt=$gstres->num_rows;
	                            while($gstdtl=$gstres->fetch_assoc()){
	                                $working_days=$gstdtl['working_days'];
	                                $basic=$gstdtl['basic'];
	                                $total_ctc=$gstdtl['total_ctc'];
	                                $gross=$gstdtl['gross'];
							        $basic=str_replace(",", "", $basic);
							        $total_ctc=str_replace(",", "", $total_ctc);
							        $gross=str_replace(",", "", $gross);
	                                $epf_actual=$gross*$esi_rate/100;
	                                $epf_payable=($epf_actual/$tot_days)*$working_days;
	                                $tot_emp_epf+=$epf_payable;
	                            }

	                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
	                            $epfpay_array[$hamd_req_id][]=$temparry;
	                            unset($temparry);
	                            $gstres->data_seek(0);
	                            //echo"<br>epf_payable_bal=".$epf_payable_bal;
	                        //=========tot_esi_emp=============
	                        //=========tot_esi_empr=============
	                            $esi_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='ESI EMPLOYER' AND status='1' ORDER BY id DESC LIMIT 1");
	                            $tot_emp_epf=0;
	                            $temparry['created_on']=$created_on;
	                            $temparry['type']=2;
	                            $temparry['particulars']="Employer ESI @ ".$esi_rate."%";
	                            $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id","REPLACE(b.gross, ',', '')<21000 AND a.unique_id='$hamd_req_id' AND a.status='1'","","");
	                            while($gstdtl=$gstres->fetch_assoc()){
	                                $working_days=$gstdtl['working_days'];
	                                $basic=$gstdtl['basic'];
	                                $total_ctc=$gstdtl['total_ctc'];
	                                $gross=$gstdtl['gross'];
							        $basic=str_replace(",", "", $basic);
							        $total_ctc=str_replace(",", "", $total_ctc);
							        $gross=str_replace(",", "", $gross);

	                                $epf_actual=$gross*$esi_rate/100;
	                                $epf_payable=($epf_actual/$tot_days)*$working_days;
	                                $tot_emp_epf+=$epf_payable;
	                            }
	                            $temparry['tot_emp_epf']=number_format((float)$tot_emp_epf, 2, '.', '');
	                            //$temparry['epf_payable_bal']=number_format((float)$epf_payable_bal, 2, '.', '');
	                            $epfpay_array[$hamd_req_id][]=$temparry;
	                            unset($temparry);
	                            $gstres->data_seek(0);
	                        //=========tot_esi_empr=============
                        }

                        //============sorting===========
                        	// $created_on = array();
                        	// foreach ($epfpay_array as $key => $row){
                        	//     $created_on[$key] = $row['created_on'];
                        	// }
                        	// array_multisort($created_on, SORT_ASC, $epfpay_array);
                        //============sorting===========

                        $slno=0;
                        //echo"<pre>";print_r($epfpay_array);echo"</pre>";
                        $epf_payable_bal=0;
                        foreach($epfpay_array as $unique_id => $epfval){
                        	foreach($epfval as $epfrec){
	                            $type=$epfrec['type'];
	                            $created_on=$epfrec['created_on'];
	                            //$unique_id=$epfrec['unique_id'];
	                            $particulars=$epfrec['particulars'];
	                            $tot_emp_epf=$epfrec['tot_emp_epf'];
	                            $epf_payable_bal+=$tot_emp_epf;
	                            $slno++;
	                            ?>
	                            <tr onclick="showEsiDtls(<?=$type?>,'<?=$unique_id?>')" style="cursor: pointer;" data-toggle="modal" data-target="#myModal">
	                                <td><?=$slno?></td>
	                                <td><?=date("d-m-Y",strtotime($created_on))?></td>
	                                <td><?=$unique_id?></td>
	                                <td><?=$particulars?></td>
	                                <td></td>
	                                <td align="right"><?=$tot_emp_epf?></td>
	                                <td align="right"><?=$epf_payable_bal?></td>
	                            </tr>
                        	<?php }
                        }
                        $epfpay_array = $epfpay_array ?? [];
                        if(count($epfpay_array)>0){
	                        $epfsalres=$db->getRecordsfromDatabase("a.id, a.pmt_no, b.othrhd, b.paid_othr_amt, a.sec_apprv_date AS createddate, a.bankacc_id, d.accnm","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_bankaccount d ON a.bankacc_id=d.id","a.pay_approval_stat='2' AND a.trnscto='Others' AND b.othrhd IN(26) AND a.sec_apprv_date>'$in_created_on'","","");
	                        while($epfsalrec=$epfsalres->fetch_assoc()){
	                        	$pmt_no=$epfsalrec['pmt_no'];
	                        	$othrhd=$epfsalrec['othrhd'];
	                        	$createddate=$epfsalrec['createddate'];
	                        	$accnm=$epfsalrec['accnm'];
	                        	$paid_othr_amt=$epfsalrec['paid_othr_amt'];
	                        	// if($othrhd==23)$ref="Employee ESI @ 0.75%";
	                        	// else if($othrhd==22)$ref="Employer ESI @ 3.25%";
	                            $slno++;
	                            $epf_payable_bal=$epf_payable_bal-$paid_othr_amt; ?>
	                            <tr>
	                                <td><?=$slno?></td>
	                                <td><?=date("d-m-Y",strtotime($createddate))?></td>
	                                <td><?=$pmt_no?></td>
	                                <td><?=$accnm?></td>
	                                <td align="right"><?=$paid_othr_amt?></td>
	                                <td align="right"></td>
	                                <td align="right"><?=$epf_payable_bal?></td>
	                            </tr>
	                		<?php }
	                	}
                    }else{ ?>
                        <tr>
                            <td colspan="7"><strong style="color:red;">! No Record Found !</strong></td>
                        </tr>
                    <?php } ?>
				</tbody>
			</table>
		</div>
	<?php
}
else if($action=="epfesipmtdtl"){
	$type = $_REQUEST['type'];//21:epf,26:esi
	$pmtid = $_REQUEST['pmtid'];
	//$trnscto=$db->shownamefromidAlt("trnscto","fin_payment_entry","id=$pmtid");
	$pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,a.preqnum AS ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=$type","","");

	
	//$crednoteqry=$db->getRecordsfromDatabase("*","fin_payment_entry","id=$pmtid","","");
	$pdtcnt=$pdtlqry->num_rows;
	if($pdtcnt>0){
    	while($pdtlrec=$pdtlqry->fetch_assoc()){
    		//echo"<pre>";print_r($pdtlrec);echo"</pre>";
    		$orgnsn_name=$pdtlrec['orgnsn_name'];
    		$bankacc_id=$pdtlrec['bankacc_id'];
    		//$suplrnm=$pdtlrec['suplrnm'];
    		$ponum=$pdtlrec['ponum'];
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
    		$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$type");
    		$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$upload_by");
    	}
    } ?>
    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="pdfdownload.php">
    				<input type="hidden" name="action" value="epfesipmtdtl">
    				<input type="hidden" name="pmtid" value="<?=$pmtid?>">
    				<input type="hidden" name="type" value="<?=$type?>">
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="excelexport.php">
    				<input type="hidden" name="action" value="epfesipmtdtl">
    				<input type="hidden" name="pmtid" value="<?=$pmtid?>">
    				<input type="hidden" name="type" value="<?=$type?>">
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
						<!-- <strong>PO No : </strong><?=$ponum?><br>
						<strong>PR No : </strong><?=$pr_num?><br> -->						
						<strong>Head : </strong><?=$subtypenm?><br>
						<strong>Transaction Type : </strong><?=$transac_type?><br>
						<strong>Transaction Amount : </strong><?=$transac_amt?><br>
						<strong>Transaction Date : </strong><?=$transac_dt?><br>
						<strong>Description : </strong><?=$dscrptn?><br>						
					</td>
					<td>
						<strong>Organisation : </strong><?=$organisation?><br>
						<strong>Payee Name : </strong><?=$payee_name?><br>
						<strong>Bank Name : </strong><?=$accnm?><br>						
						<strong>Account No : </strong><?=$account_num?><br>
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
?>