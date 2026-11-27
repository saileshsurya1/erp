<?php

//======================================================================================
# Module Name: resco Module
# Page Name: util2.php
# About Page: This page is used for Functionalities of unit wise Reports.
# Creation By: puja verma
# Creation Date: 2023-04-15
# Modification By: 
# Modification Date: 
# Linked Page(s): unit_wise_report.php, dbFunctions.php, etc
# Database Tables: resco_bill_unitvalu_invice, resco_unitbill, fin_customers, fin_opening_balance etc
//======================================================================================

//=======functions for unit, orgnisation and client unit wise report.

require_once('../../../../auth.php');
require_once('../../../../config.php');
include "../../dbFunctions.php";
$db = new Dbfunctions($con);

$action=$_REQUEST['action'];

if($action=="all_untwiscalcution_dtls"){
	
	$type = $_REQUEST['type'];
	$actual_id = $_REQUEST['expid'];
	$usrtype = $_REQUEST['usrtype'];//2:vendor
	// if($usrtype==1)$user_type_name="Supplier";
	// else if($usrtype==2)$user_type_name="Vendor";
	// else if($usrtype==3)$user_type_name="Transporter";
	// else if($usrtype==4)$user_type_name="Employee";
	// else if($usrtype==11)$user_type_name="Customer";

	if($usrtype==12 && $type==1)$typee="Invoice";
	//else if($usrtype==4 && $type==2)$typee="Payment";
	else $typee="Invoice";

	//echo"<br>actual_id=".$actual_id; exit();
	$get_bilinvc_dtls=$db->getRecordsfromDatabase("*","resco_bill_unitvalu_invice","id=$actual_id","","");
	$bil_invc_cnt=$get_bilinvc_dtls->num_rows;

	if($bil_invc_cnt>0)
	{
    	//while($ftch_bilinvc=$get_bilinvc_dtls->fetch_assoc())
    	//{
		$ftch_bilinvc=$get_bilinvc_dtls->fetch_object();
		$inveno=$ftch_bilinvc->bil_invicnumbr;
		$p_id=$ftch_bilinvc->p_id;
		$sub_id=$ftch_bilinvc->sub_id;
		$client_id=$ftch_bilinvc->client_id;
		$unt_id=$ftch_bilinvc->grupbmsid;
		$invice_dat=$ftch_bilinvc->invice_dat;
		
		// if($status==1){
		// 	$stname="Approved";
		// 	$ststyle="success";
		// }else if($status==0){
		// 	$stname="! Pending";
		// 	$ststyle="warning";
		// }

		$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
		$exp_for_empname=$db->shownamefromidAlt("fullname","mstr_emp","id=$exp_for_id");
		//project name
		$prj_name = $db->shownamefromidAlt("pname","prj_project","id=$p_id");
		//orgnization id
		$to_org_id = $db->shownamefromidAlt("ptype_org","prj_project","id=$p_id");
		//orgnization name
		$organisation = $db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id"); 
		//sub project name
		$subprj_name=$db->shownamefromidAlt("spname","prj_subproject","id=$sub_id");

		//valuation state  
        $get_valstat = mysqli_query($con,"SELECT * FROM resco_valuation_add WHERE status='1' AND `org_nm`='".$to_org_id."' AND `project_id`='".$p_id."' AND `subproject_id`='".$sub_id."' AND apvl_status='1' ");

        $ftcho_valstat = mysqli_fetch_object($get_valstat);
        $state_id = $ftcho_valstat->state_nm;

        /// get Consigneer GST No and address
        $get_gstno = mysqli_query($con,"SELECT addrs_1,addrs_2,addrs_3,pin_code,gst_no FROM `pur_address` WHERE `sid`='".$state_id."'  AND `org_id`='".$to_org_id."' AND `addrss_type`='Billing Address' AND `status`='1' ");
        $ftch_gstno = mysqli_fetch_object($get_gstno);
        $consigneer_gstno = $ftch_gstno->gst_no;
        $consigneer_addrs_1 = $ftch_gstno->addrs_1;
        $consigneer_addrs_2 = $ftch_gstno->addrs_2;
        $consigneer_addrs_3 = $ftch_gstno->addrs_3;
        $consigneer_pin_code = $ftch_gstno->pin_code;
        
        /// get Consignee client NAME, GST NO details
        $consignee_dtls=mysqli_query($con, "SELECT prmcontnm,gstin FROM `fin_customers` WHERE id=$client_id");
        $ftch_consignee = $consignee_dtls->fetch_object();
        $consigne_clintnm = $ftch_consignee->prmcontnm;
        $consigne_gstno = $ftch_consignee->gstin;

        $get_untnm  = mysqli_query($con, "SELECT unitname, unt_address FROM `resco_unitbill` WHERE `id`= '".$unt_id."' ");
        $fetch_untnm = $get_untnm->fetch_object();
        $consigne_untnm = ucfirst(strtolower($fetch_untnm->unitname));
        $consigneer_addrs = $fetch_untnm->unt_address;

        ///get present, previouse, generation reading and date

        //$get_bildtls=$db->getRecordsfromDatabase("*","resco_bill_unitvalu","bil_invic_id=$actual_id","id DESC","1");
        $get_bildtls = mysqli_query($con, "SELECT *, SUM(plant_capcity) AS plnt_capcty FROM resco_bill_unitvalu WHERE `bil_invic_id`='".$actual_id."' AND `status`='1' ");
        $ftch_bildtls = $get_bildtls->fetch_object();
        $prev_dt_rd = $ftch_bildtls->prev_dt; 
        $bill_dt_rd = $ftch_bildtls->bill_dt;
        $total_presntrd = $ftch_bildtls->totl_presnt_rd;
        $total_genratn=  $ftch_bildtls->totl_genratn;
        $total_prevrd = $total_presntrd - $total_genratn;
        $total_plnt_capcty = ($ftch_bildtls->plnt_capcty !='') ? $ftch_bildtls->plnt_capcty : '0';
    	//}

    	//// Get calculation Details
    	$get_flddtls=$db->getRecordsfromDatabase("*","resco_bill_unitvalu_calcutn","bil_invic_id_one=$actual_id","","");
    	while($row=$get_flddtls->fetch_assoc()){
    		$fild_cod[] = $row['fild_cod'];
            $caculatn_nm[] = $row['caculatn_nm'];
            $details_nm[] = $row['details_nm'];
            $rate_nm[] = $row['rate_nm'];
            $all_dataval[] = number_format((float)$row['totl_data_calcultn'], 2, '.', '');
    	}
    	/*$indx_elec1 = array_search("Electricity Duty",$details_nm);
        $electricty_val = $all_dataval[$indx_elec1];
        $elect_rate1 = $rate_nm[$indx_elec1];

        $indx_elec3 = array_search("Penalty",$details_nm);
        $penlty_val = $all_dataval[$indx_elec3];
        $penlty_rate3 = $rate_nm[$indx_elec3];

        $indx_elec4 = array_search("Int on Arrear",$details_nm);
        $intonarear_val = $all_dataval[$indx_elec4];
        $intonarear_rate4 = $rate_nm[$indx_elec4]; */

        $h_indx_fildcod = array_search("H",$fild_cod);
        $h_details_nm = $details_nm[$h_indx_fildcod];
        $h_fildcod_val = $all_dataval[$h_indx_fildcod];
        $h_fildcod_rate1 = $rate_nm[$h_indx_fildcod];

        $i_indx_fildcod = array_search("I",$fild_cod);
        $i_details_nm = $details_nm[$i_indx_fildcod];
        $i_fildcod_val = $all_dataval[$i_indx_fildcod];
        $i_fildcod_rate1 = $rate_nm[$i_indx_fildcod];

        $j_indx_fildcod = array_search("J",$fild_cod);
        $j_details_nm = $details_nm[$j_indx_fildcod];
        $j_fildcod_val = $all_dataval[$j_indx_fildcod];
        $j_fildcod_rate1 = $rate_nm[$j_indx_fildcod];

        $paymnt_befordue_dt = $all_dataval[5];
        $paymnt_aftrdue_dt = $all_dataval[6];
        $total = $all_dataval[3];
        $get_roundoff=fmod($total, 1);
        $totl_vlu = (round($total));

    }   ?>
    
    <div class="row" style="padding:5px 0px;">
    	<div class="col-md-12" style="padding:0px;">
    		<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
    		  	<strong><?=$stname?></strong>
    		</div> -->
    		<div class="col-md-9" align="right">
    			<form method="POST" action="resco_ajax/unt_wis_rprt_ajx/pdfdownload.php">
    				<input type="hidden" name="action" value="all_calcutndtls">
    				<input type="hidden" name="usrtype" value="<?=$usrtype?>">
    				<input type="hidden" name="type" value="<?=$type?>">
    				<input type="hidden" name="actual_id" value="<?=$actual_id?>">
    				<!-- <input type="hidden" name="dispatchid" value="<?=$dispatchid?>"> -->
    				<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
    			</form>
    		</div>
    		<div class="col-md-2" align="right">
    			<form method="POST" action="resco_ajax/unt_wis_rprt_ajx/excelexport1.php">
    				<input type="hidden" name="action" value="all_calcutndtls">
    				<input type="hidden" name="usrtype" value="<?=$usrtype?>">
    				<input type="hidden" name="type" value="<?=$type?>">
    				<input type="hidden" name="actual_id" value="<?=$actual_id?>">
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
			<table width="100%" class="table table-bordered">
				<tr>
					<td><strong>Project: </strong> <?=$prj_name?></td>
					<td><strong>Sub Project: </strong> <?=$subprj_name?></td>
				</tr>
				<tr>
					<td colspan="2">
						<strong><center><?=$organisation?></center></strong>
						<p style="text-align: center;">
							<?= $consigneer_addrs_1; ?>
							<?=$consigneer_addrs_2;?>
							<?=$consigneer_addrs_3;?>
							<?=$consigneer_pin_code;?>
						</p>
					</td>
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr>
					<td style="width: 25%">
						<strong>Consigneer </strong><br>
						<strong><?=$organisation?></strong><br>
						<strong>Address: </strong>
						<?= $consigneer_addrs_1; ?>
						<?=$consigneer_addrs_2;?>
						<?=$consigneer_addrs_3;?>
						<?=$consigneer_pin_code;?>
						<br>
						<strong>GSTIN No. : </strong><?=$consigneer_gstno?>
					</td>
					<td style="width: 25%">
						<strong>Consignee</strong><br>
                        <strong>Client Name : </strong><?=$consigne_clintnm?><br>
						<strong>Unit Name : </strong><?=$consigne_untnm?><br>
						<strong>Address : </strong><?=$consigneer_addrs?><br>
						<strong>GSTIN No. : </strong><?=$consigne_gstno?>
					</td>
					<td style="width: 25%">
                        <strong>Invoice No : </strong><?=$inveno?><br>
						<strong>Invoice Date : </strong><?=date('d-m-Y',strtotime($invice_dat));?><br>
						<strong>Due Date : </strong><?=date('d-m-Y',strtotime($bill_dt_rd));?><br>
						<strong>Before Due Date : </strong><span class="">Rs.</span> <?= $paymnt_befordue_dt ?><br>
						<strong>After Due Date: : </strong><span class="">Rs.</span> <?=$paymnt_aftrdue_dt ?>
					</td>
				</tr>
			</table>
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr>
                    <td>Product</td>
                    <td>Solar Electricity Charge</td>
                    <td>Tax</td>
                    <td><!--&#x20B9;--> </td>
                </tr>
                <tr>
                    <td>Plant Capacity</td>
                    <td> <?=$total_plnt_capcty;?> KWP</td>
                    <td><?=$h_details_nm;?> @ <?=$h_fildcod_rate1;?></td>
                    <td class='alright'><span class="">Rs.</span> <?=$h_fildcod_val?></td>
                </tr>
                <tr>
                    <td>Previous Reading</td>
                    <td><?=$total_prevrd ?></td>
                    <td>Total</td>
                    <td class='alright'><span class="">Rs.</span> <?=$total ?></td>
                   
                </tr>
                <tr>
                    <td>Previous Reading Date</td>
                    <td><?=date('d-m-Y', strtotime($prev_dt_rd))?></td>
                    <td>Round Off </td>
                    <td class='alright'><span class="">Rs.</span> <?=$get_roundoff ?></td>
                </tr> 
                <tr>
                    <td>Present Reading</td>
                    <td><?=$total_presntrd ?></td>
                    <td style='font-weight: 600;'>Total Value</td>
                    <td class='alright'><span class="">Rs.</span> <?=$totl_vlu ?></td>
                </tr>
                <tr>
                    <td>Present Reading Date</td>
                    <td> <?=date('d-m-Y', strtotime($bill_dt_rd)) ?></td>
                    <td>Arrear Due</td>
                    <td class='alright'><span class="">Rs.</span> <?=$all_dataval[4] ?></td>
                </tr>
                <tr>
                    <td>Energy Used (Kwh)</td>
                    <td> <?= $total_genratn ?></td>
                    <td> <?=$j_details_nm ?> @ <?=$i_fildcod_rate1 ?></td>
                    <td class='alright'><span class="">Rs.</span> <?=$j_fildcod_val ?></td>
                </tr>
                <tr>
                    <td>Tariff (Rs./Kwh)</td>
                    <td class='alright'> <?=round(($all_dataval[0]), 2) ?></td>
                    <td><?= $i_details_nm ?> After due date @  <?=$i_fildcod_rate1 ?></td>
                    <td class='alright'><span class="">Rs.</span> <?=$i_fildcod_val ?></td>
                </tr>
                <tr>
                    <td>Gross Amount</td>
                    <td class='alright'><span class="">Rs.</span> <?=$all_dataval[2] ?></td>
                    <td>Payment before Due date</td>
                    <td class='alright'><span class="">Rs.</span> <?=$paymnt_befordue_dt ?></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td>Payment after Due date</td>
                    <td class='alright'><span class="">Rs.</span> <?=$paymnt_aftrdue_dt ?></td>
                </tr>
            </table>
            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
            	<tr>
                    <td><span style="font-weight: 600;">AMOUNT IN WORDS </span>:<?php echo AmountInWords($totl_vlu);?></td>
                </tr>
                <tr>
                    <td style="font-weight: 600;">Our bank Details : A/c No. 1122566321155, IFSC Code: SBIN0004553, State bank of india, Lewis Road, BBSR</td>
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

if($action=="newemplist4ledgr"){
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
		$idstmt1="AND a.grupbmsid='$custid'";
		$idstmt2="AND a.seltypname='$custid'";
	}
	else {
		$idstmt1="";
		$idstmt2="";
		
	}
	//$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

	if($orgns==1000){
		$orgnname="All";
		$orgstmt1="";
		$orgstmt2="";
		
	}else{
		$orgstmt1=" AND org.id=$orgns"; 
		$orgstmt2=" AND a.orgnsn=$orgns";
		
		$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
	}
	

	$ledgrres=mysqli_query($con,"SELECT * FROM (
		(SELECT 12 AS usertype, 1 AS type, a.id, b.id AS userid, b.unitname AS username, a.client_id, d.prmcontnm AS client_nm, a.bil_invicnumbr AS invoice_no, NULL AS cr, a.total_value_amnt AS dr, a.bill_dat AS createddate FROM resco_bill_unitvalu_invice a 
		LEFT JOIN `resco_unitbill` b ON a.grupbmsid=b.id 
		LEFT JOIN `prj_project` prj ON (a.p_id=prj.id AND prj.ptype='RESCO') 
		LEFT JOIN `prj_organisation` org ON prj.ptype_org=org.id 
		LEFT JOIN `fin_customers` d ON d.id=a.client_id WHERE a.apval_status='1' $orgstmt1 $idstmt1)

    	UNION ALL
    	(SELECT 12 AS usertype, 7 AS type, a.id, a.seltypname AS userid, d.unitname AS username, NULL AS client_id, NULL AS client_nm, 'Opening Balance' AS invoice_no,
    		CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,
    		CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr,
    		a.opnbal_date AS createddate FROM resco_opening_balance a 
            LEFT JOIN resco_unitbill d ON d.id=a.seltypname WHERE a.status='1' $orgstmt2 AND a.opnbalfor=12 AND a.opnbal_date>='$fdts' $idstmt2)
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
		//echo"<br><pre>";print_r($usrrec);echo"</pre>";exit();
	?>
	<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
		<form id="cfr_frm" method="POST">
			<input type="hidden" id="from_date" name="from_date" value="<?=$fdts?>">
			<input type="hidden" id="to_date" name="to_date" value="<?=$tdts?>">
			<input type="hidden" id="orgns" name="orgns" value="<?=$orgns?>">
			<input type="hidden" id="cust_id" name="cust_id" value="<?=$custid?>">
		</form>

		<form method="POST" id="excelpdfrm2">
			<input type="hidden" name="action" value="allist_ledgr2">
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
					foreach ($finreport as $usrtyp => $usrtypdtl) 
					{
						foreach ($usrtypdtl as $usrid => $usrdtl) 
						{
                            //echo "<pre>";print_r($usrdtl);
							$sl++;
							$tot_cr=0;
							$tot_db=0;
							if($orgns==1000){
								$opnbalamt=$db->shownamefromidAlt("opnbalamt","resco_opening_balance","seltypname=$usrid AND opnbalfor=12 AND opnbal_date<'$fdts'");
							}else{
								$opnbalamt=$db->shownamefromidAlt("opnbalamt","resco_opening_balance","seltypname=$usrid AND opnbalfor=12 AND orgnsn=$orgns AND opnbal_date<'$fdts'");
							}
							//echo $opnbalamt;
							if($opnbalamt=="")$opnbalamt=0;
							$opening_balamnt=$opnbalamt;
							foreach ($usrdtl as $usrrec) {
								//==========conditions============
                                //echo"<br><pre>";print_r($usrrec);echo"</pre>";
									$ledg=$usrrec;
									$adjid=$ledg['id'];
                                    $type=$ledg['type'];
									$userid=$ledg['userid'];
									$usrnm=$ledg['username'];
									if($type==1)$client_nm=$ledg['client_nm'];
									$client_id=$ledg['client_id'];
									$contact=$ledg['contact'];
									//========for Adjustment entry========
									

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
	<?php
}

if($action=="showepcledgerstmt"){
	//print_r($_POST); exit();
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
				<!-- <div class="col-md-5">
				    <strong>Customer Name : </strong><?=$companynm?><br>
					<strong>Organisation : </strong><?=$organisation?>
				</div>
				<div class="col-md-4">
				    <strong>Period : </strong><?=$fromdate?> to <?=$todate?><br>
					<?php if(isset($ob)){ ?><strong>Opening Balance : </strong>&#8377;<?=$ob?><?php } ?>
				</div> -->				
				<div class="col-md-9"><strong>EPC Debtor's Ledger</strong></div>
				<div class="col-md-1" align="right">
					<button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1)">PDF</button>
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
			    		<td colspan="3">
			    			<strong>Unit Name : </strong><?=$companynm?><br>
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
				    	foreach ($filter_ledg_array as $key => $custrec) {
				    		$type=$custrec['type'];
				    		$id=$custrec['id'];
				    		$invoice_no=$custrec['invoice_no'];
				    		$all_dr+=$dr=$custrec['dr'];
				    		if($dr=="")$dr='0.00';
				    		$all_cr+=$cr=$custrec['cr'];
				    		if($cr=="")$cr='0.00';
				    		$all_bal+=$bal=$custrec['bal'];
				    		$bal=number_format((float)$bal, 2, '.', '');
				    		$createddate=$custrec['createddate'];
				    		$createddate=date("d-m-Y",strtotime($createddate));
				    		$sl++;
				    		if($type==7){ ?>
				    			<tr>
			    			<?php }else{ ?>
				    			<tr onclick="showInvDtls(<?=$type?>,<?=$id?>,12)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal16">
				    		<?php } ?>
				    			<td align="center"><?=$sl?></td>
				    			<td align="center"><?=$createddate?></td>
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
				    		<td colspan="3" align="right"><strong>Total</strong></td>
				    		<td align="right">&#8377;<strong><?=$all_dr?></strong></td>
				    		<td align="right">&#8377;<strong><?=$all_cr?></strong></td>
				    		<td align="right">&#8377;<strong><?=$bal?></strong></td>
				    	</tr>
				    <?php }else{ ?>
				    	<tr>
				    		<td colspan="3" align="center"><strong style="color:red;">! No Transactions</strong></td>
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

?>