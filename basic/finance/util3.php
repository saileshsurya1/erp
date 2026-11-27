<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);
/*$myPublicIp = $_SERVER['REMOTE_ADDR'];
if($myPublicIp=="115.246.161.171" && $_SESSION['ERP_SESS_ID']==484){
	ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);
}*/


	
$lnkwith = 'mstr_emp';
$Empsubtypes = $db->getSubtypeIds($lnkwith);
$array = explode(',', $Empsubtypes);
$array[] = 38;
$Empsubtypes2 = implode(',', $array);


$action=$_REQUEST['action'];
if($action=="getorggst"){
	$stateid = $_REQUEST['stateid'];
	$org = $_REQUEST['org'];
	$gst_no=$db->shownamefromidAlt("gst_no","pur_address","sid=$stateid AND org_id=$org AND addrss_type='Billing Address' AND status='1'");
	echo json_encode($gst_no);exit();
}
else if($action=="getvendor"){
	$stateid = $_REQUEST['stateid'];
	$org = $_REQUEST['org'];
	$matt="SELECT id AS vid,TRIM(vendor_name) AS vendor_name FROM prj_vendor WHERE status='1' AND id IN(SELECT vendor FROM prj_joborder_req WHERE jo_acceptance='1' AND block_req_raise !='1'  AND orgn='$org' AND (jo_status='0' OR jo_status='2') AND jon>0 GROUP BY vendor) AND bilstate>0 ORDER BY vendor_name ASC";  // AND raise_reqs !='1' this Condition is removed as JO Closed and Cancled this will be 1 
	$ftchmatt = mysqli_query($con,$matt); 
	?>
	<option value="">Select Vendor</option>
	<?php while ($rowmt = mysqli_fetch_object($ftchmatt)) {
		$vendor_name=ucwords(strtolower($rowmt->vendor_name));
		echo "<option value='" . $rowmt->vid ."'>" . $vendor_name."</option>";
	}
	exit();
}
else if($action=="getadjentries"){
	 $sts = $_POST['sts'];
	 if ($sts=="0") {
	 	 $id="example2";
	 }else if($sts=="2"){
	 	 $id="example3";
	 }else if($sts=="3"){
	 	 $id="example4";
	  }
	  else if($sts=="1"){
	 	 $id="example5";
	  }
	?>
    <div class="row"> 
		<?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>		
		<div class="col-lg-12">
            <div class="panel panel-default">
            	<script type="text/javascript">
            	$(document).ready(function() {
            	 //$('.table-bordered').DataTable();
	            	 $('#example2').DataTable({
		               dom: 'lBfrtip',
		               //scrollX: true,
		               buttons: [
		                 {extend: 'copy'},
		                 {extend: 'csv'},
		                 {extend: 'excel'},
		                 {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
		                 {extend: 'print',
		                   customize: function(win) {
		                     $(win.document.body).addClass('white-bg');
		                     $(win.document.body).css('font-size', '10px');
		                     $(win.document.body).find('table')
		                         .addClass('compact')
		                         .css('font-size', 'inherit');
		                     }
		                 }
		               ],
		               bDestroy: true
		             });
	            	 $('#example3').DataTable({
		               dom: 'lBfrtip',
		               //scrollX: true,
		               buttons: [
		                 {extend: 'copy'},
		                 {extend: 'csv'},
		                 {extend: 'excel'},
		                 {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
		                 {extend: 'print',
		                   customize: function(win) {
		                     $(win.document.body).addClass('white-bg');
		                     $(win.document.body).css('font-size', '10px');
		                     $(win.document.body).find('table')
		                         .addClass('compact')
		                         .css('font-size', 'inherit');
		                     }
		                 }
		               ],
		               bDestroy: true
		             });
	            	 $('#example4').DataTable({
		               dom: 'lBfrtip',
		               //scrollX: true,
		               buttons: [
		                 {extend: 'copy'},
		                 {extend: 'csv'},
		                 {extend: 'excel'},
		                 {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
		                 {extend: 'print',
		                   customize: function(win) {
		                     $(win.document.body).addClass('white-bg');
		                     $(win.document.body).css('font-size', '10px');
		                     $(win.document.body).find('table')
		                         .addClass('compact')
		                         .css('font-size', 'inherit');
		                     }
		                 }
		               ],
		               bDestroy: true
		             });
	            	 $('#example5').DataTable({
		               dom: 'lBfrtip',
		               //scrollX: true,
		               buttons: [
		                 {extend: 'copy'},
		                 {extend: 'csv'},
		                 {extend: 'excel'},
		                 {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
		                 {extend: 'print',
		                   customize: function(win) {
		                     $(win.document.body).addClass('white-bg');
		                     $(win.document.body).css('font-size', '10px');
		                     $(win.document.body).find('table')
		                         .addClass('compact')
		                         .css('font-size', 'inherit');
		                     }
		                 }
		               ],
		               bDestroy: true
		             });
            	  });
            </script>
                <div class="panel-body">
                    <div class="table-responsive">
						<table id='<?php echo $id; ?>' class="table table-bordered table-hover" cellspacing="0" width="100%">
							<thead> 
								<tr class="active">
									<th style="text-align:center;">Sl.no</th>
									<th style="text-align:center;">Entry No.</th>
									<th style="text-align:center;">Description</th> 
									<th style="text-align:center;">Entry Date</th>
									<th style="text-align:center;">Entry By</th>
									<th style="text-align:center;">Organization</th>     
									<th style="text-align:center;">Status</th>
									<th style="text-align:center;">Action</th>
								</tr> 
							</thead> 
							<tbody>
								<?php
								$result = mysqli_query($con,"select * from adjustment_entry where status=$sts order by id desc"); 
								$total_results = mysqli_num_rows($result);
								if($total_results>0){
									$cnt = 0;
									while($fetchp=mysqli_fetch_object($result)){
										$cnt++;
										$adjid = $fetchp->id;
										$adj_no = $fetchp->adj_no;
										if($adj_no=="")$adj_no="XXXXXXXX";
										$org_id = $fetchp->org_id;
										$refno = $fetchp->refno;
										$empcode = $fetchp->empcode;
										$entry_date = $fetchp->entry_date;
										$descp = $fetchp->descp;
										$uniqid = $fetchp->uniqid;
										$status = $fetchp->status;
										if($status==0)$status_name="<strong style='color:orange;'>Pending</strong>";
										else if($status==1)$status_name="<strong style='color:green;'>Approved</strong>";
										else if($status==3)$status_name="<strong style='color:yellowgreen;'>Initially Approved</strong>";
										else if($status==2)$status_name="<strong style='color:red;'>Cancelled</strong>";

										$sq = mysqli_query($con,"select * from mstr_emp where id='$empcode'") or die(mysqli_error($con));
										while($rrs=mysqli_fetch_array($sq)){
											$cnnn = $rrs['fullname'];
										}
										$sqs = mysqli_query($con,"select * from prj_organisation where id='$org_id'") or die(mysqli_error($con));
										while($rrss=mysqli_fetch_array($sqs)){
											$orgnm = $rrss['organisation'];
										}
										$entry_date = date('d-m-Y',strtotime($entry_date));
										?>
										<tr> 
											<td style="text-align:center;"><?=$cnt?></td> 	
											<td style="text-align:center;"><?=$adj_no?></td>
											<td style="text-align:center;"><?=$descp?></td> 
											<td style="text-align:center;"><?=$entry_date?></td>	
											<td style="text-align:center;"><?=$cnnn?></td>
											<td style="text-align:center;"><?=$orgnm?></td>
											<td style="text-align:center;"><?=$status_name?></td>
											<td style="text-align:center;">
												<a href="vw_adjmnt.php?id=<?=$adjid?>" class="btn btn-success btn-xs">Details</a>	
											</td>
										</tr> 
										<?php 
									}
								}else{ ?>
									<tr><td colspan="8"><strong style="color:red;"> ! No Record Found ! </strong></td></tr>
								<?php } ?>
			       			</tbody>
			         	</table>
                    </div>	
                </div>
            </div>
        </div>	
    </div>
	<?php
	exit();
}
else if($action=="getSubPrjfromJobordr"){
	$jobordrid = $_POST['jobordrid'];
	//$vendnm = $_POST['vendnm'];
	//$pr_id = $_POST['pr_id'];
	$uniqval=$db->shownamefromidAlt("uniqval","prj_joborder_req","id=$jobordrid");
	//$joborder_type=$db->shownamefromidAlt("joborder_type","prj_joborder_req","id=$jobordrid");
	$matts = mysqli_query($con,"SELECT id,spname FROM `prj_subproject` WHERE id IN(SELECT sub_proj_id FROM `prj_joborder_req_dtls` WHERE uniqcode='$uniqval' )");
	?><option value="">Select</option><?php
	while ($rowms = mysqli_fetch_object($matts)){ 
		$spid = $rowms->id;
		$spname = $rowms->spname;
		?><option value="<?php echo $spid; ?>"><?php echo $spname; ?></option><?php
	}

	//$jsonarray['totqty']=$availQnty;
	//echo json_encode($jsonarray);
	exit();
}
else if($action=="getbm"){
	$subprjid = $_POST['subprjid'];
	$jobordrid = $_POST['jobordrid'];
	//$vendnm = $_POST['vendnm'];
	//$pr_id = $_POST['pr_id'];
	$uniqval=$db->shownamefromidAlt("uniqval","prj_joborder_req","id=$jobordrid");
	$joborder_type=$db->shownamefromidAlt("joborder_type","prj_joborder_req","id=$jobordrid");
	if($joborder_type==1 || $joborder_type==4 || $joborder_type==5 || $joborder_type==7){ //normal and loose
		$matt = mysqli_query($con,"SELECT y.`sub_bms`, y.`id` as bmid FROM `prj_joborder_req_dtls` x,`prj_sub_bms` y WHERE x.`sub_proj_id` = '$subprjid' AND x.`uniqcode`='$uniqval' AND x.`bm` = y.`id` AND y.`id`!=''");
	}else{
		//$matt = mysqli_query($con,"SELECT y.`sub_bms`, y.`id` as bmid FROM `prj_joborder_req_dtls` x,`prj_sub_bms` y WHERE x.`sub_proj_id` = '$subprjid' AND x.`uniqcode`='$uniqval' AND x.`bm` = y.`id` AND y.`id`!=''");//for testing purpose
		$matt = mysqli_query($con,"SELECT y.`sub_bms`, y.`id` as bmid FROM `prj_joborder_req_dtls` x,`prj_sub_bms_rate` y WHERE x.`sub_proj_id` = '$subprjid' AND x.`uniqcode`='$uniqval' AND x.`bm` = y.`id` AND y.`id`!=''");//actual query
	}
	?><option value="">Select B.M</option><?php
	while ($rowms = mysqli_fetch_object($matt)){ 
       	$bmid = $rowms->bmid;
	   	$sub_bms = $rowms->sub_bms;
		?><option value="<?php echo $bmid; ?>"><?php echo $sub_bms;?></option><?php 

	}
	exit();
}
else if($action=="getaliasnqnty"){
	// 30-10-2024
	$recheckid = $_POST['recheckid'];
	if ($recheckid != ''){
		$add = "1";
	} else $add = "0";

	$bm = $_POST['bm'];
	$jobordrid = $_POST['jobordrid'];
	$subproj = $_REQUEST['subproj'];
	$jon = $_REQUEST['jon'];
	$pr_id = $_REQUEST['pr_id'];
	$ptype=$db->shownamefromidAlt("ptype","prj_project","id=$pr_id");
	
	$uniqval=$db->shownamefromidAlt("uniqval","prj_joborder_req","id=$jobordrid");
	$joborder_type=$db->shownamefromidAlt("joborder_type","prj_joborder_req","id=$jobordrid");
	if($joborder_type==1 || $joborder_type==4 || $joborder_type==5 || $joborder_type==7){ //normal and loose
		$alias_name=$db->shownamefromidAlt("alias_name","prj_sub_bms","id=$bm");
	}else{
		$alias_name=$db->shownamefromidAlt("alias_name","prj_sub_bms_rate","id=$bm");
	}
	$availQnty='';
	if($joborder_type!=2){ // Job order type =2 is a rate contact job order this job order can't be raise 
		$totqty=$db->shownamefromidAlt("sum(qty)","prj_joborder_req_dtls","sub_proj_id=$subproj AND bm=$bm AND uniqcode='$uniqval' AND status='1'");

		$qty_invoiced_Vprtl=$db->shownamefromidAlt("sum(b.qty)","fin_voucher_vportl a RIGHT JOIN fin_voucher_details_vportl b ON a.id=b.fin_voucher_id","a.jo_id=$jobordrid  AND a.spj_id=$subproj AND b.bm=$bm AND a.status!='6' "); // While Live hear fin_voucher_vportl have to reove if vendor portal was not live. (Sree) 27-02-2025

        $qty_invoiced=$db->shownamefromidAlt("sum(b.qty)","fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id=b.voucher_id","a.joborder=$jobordrid  AND b.subproj=$subproj AND b.bm=$bm AND a.status!='6' AND a.invoice_from='0'"); // While Live hear invoice_form have to reove if vendor portal was not live. (Sree) 27-02-2025

		$qty_invoiced1 = 0;
		if($add =='1'){
			$qty_invoiced1=$db->shownamefromidAlt("sum(b.qty)","fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id=b.voucher_id","a.joborder=$jobordrid  AND b.subproj=$subproj AND b.bm=$bm AND a.status IN ('0','3') AND a.id='$recheckid'");
		}
		if($qty_invoiced=='' || $qty_invoiced==NULL || $qty_invoiced<=0)$qty_invoiced=0;
        if ($qty_invoiced_Vprtl == '' || $qty_invoiced_Vprtl == NULL || $qty_invoiced_Vprtl <= 0) $qty_invoiced_Vprtl = 0;
        
		$availQnty=$totqty- ($qty_invoiced + $qty_invoiced_Vprtl);
		$availQnty +=$qty_invoiced1;

	}

	//========avlbl work val========
	$avwrkval=0;
	if ($joborder_type == 3 || $joborder_type == 6 || ($joborder_type == 1 && $ptype == "Corporate") || ($joborder_type == 5 && $ptype == "Corporate") || (($joborder_type == 4 || $joborder_type == 7) && $ptype == "Corporate")) { //Additional job order

		$wrkvalqry = mysqli_query($con, "SELECT SUM(x.work_value) as work_value FROM prj_adj_job_subwork x LEFT JOIN prj_adj_job_dpr_work y ON  x.unique_id = y.unique_id WHERE x.sub_prj_id=$subproj AND x.sub_work=$bm AND x.jo_no=$jon AND x.status='1' AND activity LIKE '%Completed%' AND y.app_status='1'");
		$wrkvalress = mysqli_fetch_assoc($wrkvalqry);
		$avwrkval = $wrkvalress['work_value'];
		if (is_null($avwrkval)) {
			$wrkvalqry2 = mysqli_query($con, "SELECT SUM(x.work_value) as work_value FROM prj_adj_job_subwork x LEFT JOIN prj_adj_job_dpr_work y ON x.unique_id = y.unique_id WHERE  x.sub_prj_id=$subproj AND x.sub_work=$bm AND x.jo_no=$jon AND x.status='1' AND y.app_status='1'");

			$wrkvalress2 = mysqli_fetch_assoc($wrkvalqry2);
			$avwrkval = $wrkvalress2['work_value'];
		}
	} else if ($joborder_type == 8) {
		$wrkvalqry = mysqli_query($con, "SELECT SUM(x.work_value) as work_value FROM prj_d2c_subwork x LEFT JOIN prj_d2c_dpr_work y ON  x.unique_id = y.unique_id WHERE x.sub_prj_id=$subproj AND x.sub_work=$bm AND x.jo_no=$jon AND x.status='1' AND activity LIKE '%Completed%' AND y.app_status='1'");
		$wrkvalress = mysqli_fetch_assoc($wrkvalqry);
		$avwrkval = $wrkvalress['work_value'];
		if (is_null($avwrkval)) {
			$wrkvalqry2 = mysqli_query($con, "SELECT SUM(x.work_value) as work_value FROM prj_d2c_subwork x LEFT JOIN prj_d2c_dpr_work y ON x.unique_id = y.unique_id WHERE  x.sub_prj_id=$subproj AND x.sub_work=$bm AND x.jo_no=$jon AND x.status='1' AND y.app_status='1'");

			$wrkvalress2 = mysqli_fetch_assoc($wrkvalqry2);
			$avwrkval = $wrkvalress2['work_value'];
		}
	} else {
		//$testing=1;
		// $wrkvalqry = mysqli_query($con,"SELECT SUM(a.work_value) as work_value FROM prj_dpr_subwork a LEFT JOIN prj_dpr_approval b ON a.unique_id=b.unique_id WHERE a.sub_prj_id=$subproj AND a.sub_work=$bm AND a.jo_no=$jon AND a.status='1' AND a.activity LIKE '%Completed%' AND b.approve= '1'");  /// this is commented by jyoti mam as per drp approval multiple entries while approve

		// ------------- This is Removed As per Jyoti Mam Request on 18-09-2025 ---------------
		// $wrkvalqry = mysqli_query($con,"SELECT SUM(a.work_value) AS work_value FROM prj_dpr_subwork a JOIN ( SELECT unique_id, MAX(approve) AS approve FROM prj_dpr_work GROUP BY unique_id ) b ON a.unique_id = b.unique_id WHERE a.sub_prj_id = $subproj AND a.sub_work =$bm AND a.jo_no = $jon AND a.status = '1' AND a.activity LIKE '%Completed%' AND b.approve = '1' ORDER BY b.unique_id");

		$wrkvalqry = mysqli_query($con, "SELECT SUM(a.work_value) AS work_value FROM prj_dpr_subwork a JOIN prj_dpr_work b ON a.dprwrk_id = b.id WHERE a.sub_prj_id = '$subproj' AND a.sub_work ='$bm' AND a.jo_no = '$jon' AND a.status = '1' AND a.activity LIKE '%Completed%' AND b.approve = '1' ORDER BY b.unique_id");

		$wrkvalress = mysqli_fetch_assoc($wrkvalqry);
		$avwrkval = $wrkvalress['work_value'];
	}

	if(is_null($avwrkval))$avwrkval=0;
	$wrkbal=0;
	$totvouchval=0;

	// 30-10-2024
	$totvouchval=$db->shownamefromidAlt("sum(b.totl)","fin_voucher_details b LEFT JOIN fin_voucher a ON b.voucher_id=a.id","b.subproj=$subproj AND b.bm=$bm AND a.joborder=$jobordrid  AND a.status!='6' AND a.invoice_from='0' "); // While Live hear invoice_from have to reove if vendor portal was not live. (Sree) 27-02-2025

    $totvouchval_Vprtl=$db->shownamefromidAlt("sum(b.total_amount)","fin_voucher_details_vportl b LEFT JOIN fin_voucher_vportl a ON b.fin_voucher_id=a.id","a.spj_id=$subproj AND b.bm=$bm AND a.jo_id=$jobordrid  AND a.status!='6'"); // While Live hear fin_voucher_vportl have to reove if vendor portal was not live. (Sree) 27-02-2025

	$totvouchval1 =0;
	if($add =='1'){
		$totvouchval1=$db->shownamefromidAlt("sum(b.totl)","fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id=b.voucher_id","a.joborder=$jobordrid  AND b.subproj=$subproj AND b.bm=$bm AND a.status IN ('0','3') AND a.id='$recheckid'");
	}

	if(is_null($totvouchval))$totvouchval=0;
	if(is_null($totvouchval_Vprtl))$totvouchval_Vprtl=0;
    
	$wrkbal=$avwrkval-($totvouchval + $totvouchval_Vprtl);
	$wrkbal +=$totvouchval1;
	$wrkbal= round($wrkbal,2);
	//========avlbl work val========
	$totvouchval = ($totvouchval + $totvouchval_Vprtl);

	$unit_price = 0;
	$ratecntqry = mysqli_query($con,"SELECT unit_price,gst_percent FROM prj_joborder_req_dtls WHERE sub_proj_id=$subproj AND bm=$bm AND uniqcode='$uniqval' AND status='1'");
	while ($ratecntres = mysqli_fetch_assoc($ratecntqry)){
		$unit_price=$ratecntres['unit_price'];
		$gst_percent=$ratecntres['gst_percent'];
	}
	// 	$unit_price=number_format((float)$unit_price, 2, '.', ''); 
	
	$jsonarray['joborder_type']=$joborder_type;
	$jsonarray['unit_price']=$unit_price;
	$jsonarray['gst_percent']=$gst_percent;
	$jsonarray['alias_name']=$alias_name;
	$jsonarray['totqty']=$availQnty;
	$jsonarray['avwrkval']=$wrkbal;
	$jsonarray['totwrkval']=$avwrkval;
	$jsonarray['totvouchval']=$totvouchval;
	echo json_encode($jsonarray);
	exit();
}
else if($action=="showAvlblQnty"){
	$jobreqid = $_REQUEST['jobreqid'];
	$subprjid = $_REQUEST['subprjid'];
	$bm = $_REQUEST['bm'];
	$uniqval=$db->shownamefromidAlt("uniqval","prj_joborder_req","id=$jobreqid");
	$totqty=$db->shownamefromidAlt("sum(qty)","prj_joborder_req_dtls","sub_proj_id=$subprjid AND bm=$bm AND uniqcode='$uniqval' AND status='1'");
	$qty_invoiced=$db->shownamefromidAlt("sum(b.qty)","fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id=b.voucher_id","a.joborder=$jobreqid AND a.status!='6' AND b.subproj=$subprjid AND b.bm=$bm");
	if($qty_invoiced=='' || $qty_invoiced==NULL || $qty_invoiced<=0)$qty_invoiced=0;
	$availQnty=$totqty-$qty_invoiced;

	// $jsonarray['jobreqid']=$jobreqid;
	// $jsonarray['subprjid']=$subprjid;
	// $jsonarray['bm']=$bm;
	// $jsonarray['uniqval']=$uniqval;
	//$jsonarray['qty_invoiced']=$qty_invoiced;
	$jsonarray['totqty']=$availQnty;
	echo json_encode($jsonarray);exit();
}
else if($action=="getvenddtl"){
	$vendorid = $_REQUEST['vendorid'];
	//$org = $_REQUEST['org'];
	$gst_no=$db->shownamefromidAlt("tin_no","prj_vendor","id=$vendorid AND status='1'");
	$bilstate=$db->shownamefromidAlt("bilstate","prj_vendor","id=$vendorid AND status='1' AND bilstate!=0");
	$sname=$db->shownamefromidAlt("sname","prj_state","id=$bilstate AND status='1'");
	$jsonarray['gst_no']=$gst_no;
	$jsonarray['bilstate']=$bilstate;
	$jsonarray['sname']=$sname;
	echo json_encode($jsonarray);exit();
}
else if($action=="gettransdtl"){
	$transid = $_REQUEST['transid'];
	//$org = $_REQUEST['org'];
	$gst_no=$db->shownamefromidAlt("gstin","prj_transport","id=$transid AND tport_status='1' AND status='1'");
	$bilstate=$db->shownamefromidAlt("bilstate","prj_transport","id=$transid AND tport_status='1' AND status='1' AND bilstate!=0");
	$sname=$db->shownamefromidAlt("sname","prj_state","id=$bilstate AND status='1'");
	$jsonarray['gst_no']=$gst_no;
	$jsonarray['bilstate']=$bilstate;
	$jsonarray['sname']=$sname;
	echo json_encode($jsonarray);exit();
}
else if($action=="chkinvno"){
	$invno = $_REQUEST['invno'];
	$transporter = $_REQUEST['transporter'];
	$invcnt=$db->shownamefromidAlt("count(id)","transport_entry","invno='$invno' and transporter=$transporter");
	//$jsonarray['invcnt']=$invcnt;
	echo json_encode($invcnt);exit();
}
else if($action=="getsubprj"){
	$pid = $_REQUEST['pid'];
	$mattsw = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE pid='$pid' AND `status`= '1'");
	?>
	<select name="subproj" id="subproj" class="form-control select2" onchange="getmatdtl(this.value)">
		<option value="">Select Sub Project</option>
		<?php while ($rowmsw = mysqli_fetch_object($mattsw)){ 
			$spid = $rowmsw->id;
			$spname = $rowmsw->spname;
			echo "<option value='" . $spid ."'>" . $spname."</option>";			
		} ?>
	</select>
	<script type="text/javascript">
		$('.select2').select2();
	</script>
	<?php
}
else if($action=="getbillstate"){
	$org_id = $_REQUEST['org_id'];
	$org_id = mysqli_real_escape_string($con, $org_id);
	$sql = "SELECT x.*,y.sname FROM `pur_address` x, `prj_state` y WHERE x.`sid`=y.`id` AND x.`addrss_type`='Billing Address' AND x.`org_id`='$org_id' AND y.`status`='1' GROUP BY x.`sid`";
	$res = mysqli_query($con, $sql);
	if(mysqli_num_rows($res) > 0){
		echo "<option value=''>--- Pick A State --- </option>";
    	while($row = mysqli_fetch_object($res)){
      		echo "<option value='".$row->sid."'>".$row->sname."</option>";
    	}
    }else echo "<option value=''>No Bill State Found</option>";
}
else if($action=="showepfldgdtls"){
	$type=$_POST['type'];
	$unique_id=$_POST['unique_id'];
	$fyear=$db->shownamefromidAlt("fyear","hr_attendance_appr_details","hamd_req_id='$unique_id' AND m_actn='1'");
	$fmonth=$db->shownamefromidAlt("fmonth","hr_attendance_appr_details","hamd_req_id='$unique_id' AND m_actn='1'");
	$tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);

	if($type==1){
		$segment="EPF EMPLOYEE";
		$epfhead="Employee EPF";
	}else if($type==2){
		$segment="EPF EMPLOYER EPF";
		$epfhead="Employer EPF";
	}else if($type==3){
	    $segment="EPF EMPLOYER EPS";
	    $epfhead="Employer EPS";
	    //$title="Employer EPS Details";
	}
    $epf_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='$segment' AND status='1' ORDER BY id DESC LIMIT 1");
    //$gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id","b.gross<21000 AND b.gross>0 AND a.unique_id='$unique_id' AND a.status='1'","","");

    $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id","a.unique_id='$unique_id' AND a.status='1'","a.emp_name","");
    $gstcnt=$gstres->num_rows;
	//=========total epf=============
	    $tot_basic=0;
	    $tot_basic_payable=0;
	    $tot_epf_payable=0;
	    while($gstdtl=$gstres->fetch_assoc()){
	        //$unique_id=$gstdtl['unique_id'];
	        $created_on=$gstdtl['created_on'];
	        $working_days=$gstdtl['working_days'];
	        $basic=$gstdtl['basic'];
	        $total_ctc=$gstdtl['total_ctc'];
	        $gross=$gstdtl['gross'];
	        $basic=str_replace(",", "", $basic);
	        $total_ctc=str_replace(",", "", $total_ctc);
	        $gross=str_replace(",", "", $gross);

	        $epf_actual=$basic*$epf_rate/100;
	        $epf_payable=($epf_actual/$tot_days)*$working_days;
	        $tot_basic+=$basic;
	        $tot_basic_payable+=($basic/$tot_days)*$working_days;
	        $tot_epf_payable+=$epf_payable;
	    }
	    $tot_basic=number_format((float)$tot_basic, 2, '.', '');
	    $tot_basic_payable=number_format((float)$tot_basic_payable, 2, '.', '');
	    $tot_epf_payable=number_format((float)$tot_epf_payable, 2, '.', '');
	//=========total epf=============
	$gstres->data_seek(0);
	?>
		<div class="row" style="padding:5px 0px;">
			<div class="col-md-12" style="padding:0px;">
				<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
				  	<strong><?=$stname?></strong>
				</div> -->
				<div class="col-md-9" align="right">
					<form method="POST" action="mpdfdownld.php">
						<input type="hidden" name="action" value="epfldrdtl">
						<input type="hidden" name="type" value="<?=$type?>">
						<input type="hidden" name="unique_id" value="<?=$unique_id?>">
						<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
					</form>
				</div>
				<div class="col-md-2" align="right">
					<form method="POST" action="exptocsv.php">
						<input type="hidden" name="action" value="epfldrdtl">
						<input type="hidden" name="type" value="<?=$type?>">
						<input type="hidden" name="unique_id" value="<?=$unique_id?>">
						<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
					</form>
				</div>
				<div class="col-md-1" align="right" style="padding-left:0px;">
					<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
				</div>
			</div>
		</div>
		<div class="panel-body" id="showledgerstmtdiv">
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
                    <tr class="warning">
                        <td colspan="3" align="right"><strong>Total</strong></td>
                        <td align="right"><strong><?=$tot_basic?></strong></td>
                        <td align="right"><strong><?=$tot_basic_payable?></strong></td>
                        <td align="right"><strong><?=$tot_epf_payable?></strong></td>
                    </tr>
                    <tr class="success">
                       <th>S/N</th>
                       <th>Name of the Employee</th>
                       <th>Present Days</th>
                       <th style="text-align: right;">Basic</th>
                       <th style="text-align: right;">Basic Pay</th>
                       <th style="text-align: right;"><?=$epfhead?> @ <?=$epf_rate?>%</th>
                    </tr>
                </thead>
			    <tbody>
					<?php if($gstcnt>0){
                        $slno=0;
                        while($gstrec=$gstres->fetch_assoc()){
                            $emp_name=$gstrec['emp_name'];
                            $working_days=$gstrec['working_days'];
                            $basic=$gstrec['basic'];
					        $basic=str_replace(",", "", $basic);
                            $basic_payable=($basic/$tot_days)*$working_days;
                            $epf_actual=$basic*$epf_rate/100;
                            $epf_payable=($epf_actual/$tot_days)*$working_days;
                            $basic=number_format((float)$basic, 2, '.', '');
                            $basic_payable=number_format((float)$basic_payable, 2, '.', '');
                            $epf_payable=number_format((float)$epf_payable, 2, '.', '');
                           	$slno++;
                            ?>
                            <tr>
                                <td><?=$slno?></td>
                                <td><?=$emp_name?></td>
                                <td><?=$working_days?></td>
                                <td align="right"><?=$basic?></td>
                                <td align="right"><?=$basic_payable?></td>
                                <td align="right"><?=$epf_payable?></td>
                            </tr>
                        <?php }
                    } else{ ?>
                        <tr>
                            <td colspan="6"><strong style="color:red;">! No Record Found !</strong></td>
                        </tr>
                    <?php } ?>
				</tbody>
			</table>
		</div>
	<?php
}
else if($action=="showesildgdtls"){
	$type=$_POST['type'];
	$unique_id=trim($_POST['unique_id']);
	$fyear=$db->shownamefromidAlt("fyear","hr_attendance_appr_details","hamd_req_id='$unique_id' AND m_actn='1'");
	$fmonth=$db->shownamefromidAlt("fmonth","hr_attendance_appr_details","hamd_req_id='$unique_id' AND m_actn='1'");
	$tot_days=cal_days_in_month(CAL_GREGORIAN,$fmonth,$fyear);

	if($type==1){
		$segment="ESI EMPLOYEE";
		$esihead="Employee ESI";
	}
	else if($type==2){
		$segment="ESI EMPLOYER";
		$esihead="Employer ESI";
	}
    $esi_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='$segment' AND status='1' ORDER BY id DESC LIMIT 1");
    $gstres=$db->getRecordsfromDatabase("a.mstr_id, a.emp_name, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross","hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id","REPLACE(b.gross, ',', '')<21000 AND b.gross>0 AND a.unique_id='$unique_id' AND a.status='1'","a.emp_name","");
    $gstcnt=$gstres->num_rows;
	//=========total esi=============
	    $tot_gross=0;
	    $tot_gross_payable=0;
	    $tot_esi_payable=0;
	    while($gstdtl=$gstres->fetch_assoc()){
	        //$unique_id=$gstdtl['unique_id'];
	        $created_on=$gstdtl['created_on'];
	        $working_days=$gstdtl['working_days'];
	        //$basic=$gstdtl['basic'];
	        $total_ctc=$gstdtl['total_ctc'];
	        $gross=$gstdtl['gross'];
	        $total_ctc=str_replace(",", "", $total_ctc);
	        $gross=str_replace(",", "", $gross);

	        $esi_actual=$gross*$esi_rate/100;
	        $esi_payable=($esi_actual/$tot_days)*$working_days;
	        $tot_gross+=$gross;
	        $tot_gross_payable+=($gross/$tot_days)*$working_days;
	        $tot_esi_payable+=$esi_payable;
	    }
	    $tot_gross=number_format((float)$tot_gross, 2, '.', '');
	    $tot_gross_payable=number_format((float)$tot_gross_payable, 2, '.', '');
	    $tot_esi_payable=number_format((float)$tot_esi_payable, 2, '.', '');
	//=========total esi=============
	$gstres->data_seek(0);
	?>
		<div class="row" style="padding:5px 0px;">
			<div class="col-md-12" style="padding:0px;">
				<!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
				  	<strong><?=$stname?></strong>
				</div> -->
				<div class="col-md-9" align="right">
					<form method="POST" action="mpdfdownld.php">
						<input type="hidden" name="action" value="esildrdtl">
						<input type="hidden" name="type" value="<?=$type?>">
						<input type="hidden" name="unique_id" value="<?=$unique_id?>">
						<button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
					</form>
				</div>
				<div class="col-md-2" align="right">
					<form method="POST" action="exptocsv.php">
						<input type="hidden" name="action" value="esildrdtl">
						<input type="hidden" name="type" value="<?=$type?>">
						<input type="hidden" name="unique_id" value="<?=$unique_id?>">
						<button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
					</form>
				</div>
				<div class="col-md-1" align="right" style="padding-left:0px;">
					<button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
				</div>
			</div>
		</div>
		<div class="panel-body" id="divtoprint">

			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
                    <tr class="warning">
                        <td colspan="3" align="right"><strong>Total</strong></td>
                        <td align="right"><strong><?=$tot_gross?></strong></td>
                        <td align="right"><strong><?=$tot_gross_payable?></strong></td>
                        <td align="right"><strong><?=$tot_esi_payable?></strong></td>
                    </tr>
                    <tr class="success">
                       <th>S/N</th>
                       <th>Name of the Employee</th>
                       <th>Present Days</th>
                       <th style="text-align: right;">Gross</th>
                       <th style="text-align: right;">Gross Pay</th>
                       <th style="text-align: right;"><?=$esihead?> @ <?=$esi_rate?>%</th>
                    </tr>
                </thead>
			    <tbody>
					<?php if($gstcnt>0){
                        $slno=0;
                        while($gstrec=$gstres->fetch_assoc()){
                            $emp_name=$gstrec['emp_name'];
                            $working_days=$gstrec['working_days'];
                            $gross=$gstrec['gross'];
					        $gross=str_replace(",", "", $gross);
                            $gross_payable=($gross/$tot_days)*$working_days;
                            $esi_actual=$gross*$esi_rate/100;
                            $esi_payable=($esi_actual/$tot_days)*$working_days;
                            $gross=number_format((float)$gross, 2, '.', '');
                            $gross_payable=number_format((float)$gross_payable, 2, '.', '');
                            $esi_payable=number_format((float)$esi_payable, 2, '.', '');
                           	$slno++;
                            ?>
                            <tr>
                                <td><?=$slno?></td>
                                <td><?=$emp_name?></td>
                                <td><?=$working_days?></td>
                                <td align="right"><?=$gross?></td>
                                <td align="right"><?=$gross_payable?></td>
                                <td align="right"><?=$esi_payable?></td>
                            </tr>
                        <?php }
                    }else{ ?>
                        <tr>
                            <td colspan="6"><strong style="color:red;">! No Record Found !</strong></td>
                        </tr>
                    <?php } ?>
				</tbody>
			</table>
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
else if($action=="AllLdgr"){
	
	$orgns = $_REQUEST['orgns'];
	$fmdate = $_REQUEST['fdts'];
	$fdts=date("Y-m-d",strtotime($fmdate));
	$todate = $_REQUEST['tdts'];
	$tdts=date("Y-m-d",strtotime($todate));

	if($orgns==1000){
		$orgnname="All";
		$orgstmt="";
		$orgstmt1  ="";
		$orgstmt2  ="";
		$orgstmt3  ="";
		$orgstmt4  ="";
		$orgstmt5  ="";
		$orgstmt6  ="";
		$orgstmt7  ="";
		$orgstmt8  ="";
		$orgstmt9  ="";
		$orgstmt66 = "";
		$orgstmt99 = "";
		$orgstmt88 = "";
		$orgstmt55 = "";
		$orgstmt77 = "";
		$orgstmt87 = "";
		$orgstmt30 = "";
	}else{
		$orgstmt	=" AND a.org=$orgns";
		$orgstmt1	=" AND a.org_id=$orgns";
		$orgstmt2	=" AND b.organisation=$orgns";
		$orgstmt3	=" AND b.org_id=$orgns";
		$orgstmt4	=" AND a.orgnsn=$orgns";
		$orgstmt5	=" AND a.orgnsn_name=$orgns";
		$orgstmt6	=" AND a.organisation=$orgns";
		$orgstmt7	=" AND c.organisation=$orgns";
		$orgstmt8	=" AND b.to_org_id=$orgns";
		$orgstmt9	=" AND a.orgn=$orgns";
		$orgstmt30	=" AND a.orgn=$orgns";

		$orgstmt66	=" AND b.org_id='$orgns'";
		$orgstmt99	=" AND a.org_id='$orgns'";
		$orgstmt88	=" AND b.organ_id='$orgns'";
		$orgstmt55	=" AND a.orgId='$orgns'";
		$orgstmt77	=" AND a.organization_name='$orgns'";
		$orgstmt87	=" AND a.organization_name='$orgns'";
        $orgstmt75  =" AND a.organization_name='$orgns'";
        $orgstmt99V =" AND x.orgId= '$orgns'";
        $orgstmt77T =" AND b.organ_id= '$orgns'";   
		$orgstmt1E  =" AND orgn=$orgns";
		$orgstmt6E="AND d.organisation=$orgns";
		$orgstmt2E="AND c.organisation=$orgns";
		$orgstmt3E="AND orgnsn=$orgns";
		$orgstmt5E="AND f.orgnsn_name=$orgns";


		$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
	}

	//==========details===============
		$ledgrres = mysqli_query($con,"SELECT *
		FROM (
			SELECT 1 AS usertype, 1 AS type, a.id, a.suplr_id AS userid, d.supplier_name AS username, d.sup_tin_no AS gstin, a.challan_no AS invoice_no, b.actl_tot AS cr, NULL AS dr, DATE_FORMAT(a.challan_dt, '%Y-%m-%d') AS createddate 
			FROM fin_inv_proc_supplier a 
			RIGHT JOIN fin_inv_proc_supplier_tcs b ON a.id=b.sup_id 
			RIGHT JOIN fin_inv_proc_meterial c ON a.id=c.inv_supplier_id 
			LEFT JOIN prj_supplier d ON d.id=a.suplr_id 
			WHERE a.apv_status='1' AND a.challan_no!='' AND d.sup_status='1' $orgstmt1 GROUP BY a.id
			
			UNION ALL
			SELECT 1 AS usertype, 1 AS type, a.id, a.suplr_id AS userid, d.supplier_name AS username, d.sup_tin_no AS gstin, a.invNo AS invoice_no, a.totinvoiceAmnt AS cr, NULL AS dr, DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate 
			FROM fin_inv_proc_supplier_SHMRN a 
			LEFT JOIN prj_supplier d ON (a.suplr_id = d.id) 
			WHERE a.status ='1' $orgstmt1

			UNION ALL
			SELECT 1 AS usertype, 2 AS type, b.id, b.user_id AS userid, d.supplier_name AS username, d.sup_tin_no, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, DATE_FORMAT(b.return_date, '%Y-%m-%d') AS createddate 
			FROM debit_notes b 
			RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id 
			LEFT JOIN prj_supplier d ON d.id=b.user_id 
			WHERE b.user_type=1 AND d.sup_status='1' $orgstmt3 AND b.status=1 GROUP BY c.debitnote_id

			UNION ALL
			SELECT 1 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup AS userid, c.supplier_name AS username, c.sup_tin_no, b.ref_no AS invoice_no,  NULL AS cr, a.amount AS dr, DATE_FORMAT(a.exp_dt, '%Y-%m-%d') AS createddate 
			FROM exp_journal_expenditure a 
			LEFT JOIN exp_journal_entry b ON a.journal_id=b.id 
			LEFT JOIN prj_supplier c ON c.id=a.expense_reasons_subgroup 
			WHERE b.finl_aprvl='1' AND a.expense_reasons=1 AND c.sup_status='1' $orgstmt2

			UNION ALL
			SELECT 1 AS usertype, 5 AS type, a.id, c.nm, d.supplier_name, d.sup_tin_no, a.adj_no AS invoice_no,  NULL AS cr, c.dbt AS dr, DATE_FORMAT(a.entry_date, '%Y-%m-%d') AS createddate 
			FROM adjustment_entry a
			LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id 
			LEFT JOIN prj_supplier d ON c.nm=d.id  
			WHERE a.status=1 $orgstmt1 AND c.dc_typ=1 AND c.inv_typ=1

			UNION ALL
			SELECT 1 AS usertype, 5 AS type, a.id, c.nm, d.supplier_name, d.sup_tin_no, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, DATE_FORMAT(a.entry_date, '%Y-%m-%d') AS createddate 
			FROM adjustment_entry a 
			LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id 
			LEFT JOIN prj_supplier d ON c.nm=d.id  
			WHERE a.status=1 $orgstmt1 AND c.dc_typ=2 AND c.inv_typ=1
				
			UNION ALL
			SELECT 1 AS usertype, 6 AS type, a.id, b.suplrnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
			FROM fin_payment_entry a 
			INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id 
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
			LEFT JOIN prj_supplier d ON d.id=b.suplrnm 
			WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnsc_type='Credit'
				
			UNION ALL
			SELECT 1 AS usertype, 6 AS type, a.id, b.suplrnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
			FROM fin_payment_entry a 
			INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id 
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
			LEFT JOIN prj_supplier d ON d.id=b.suplrnm 
			WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnsc_type='Debit'
				
			UNION ALL
			SELECT 1 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
			FROM fin_payment_entry a 
			INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id 
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
			LEFT JOIN prj_supplier d ON d.id=b.particlr 
			WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=1
		
			UNION ALL
			SELECT 1 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate 
			FROM fin_payment_entry a 
			INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id 
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id 
			LEFT JOIN prj_supplier d ON d.id=b.particlr 
			WHERE a.pay_approval_stat='2' AND d.sup_status='1' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=1

			UNION ALL
			(SELECT 1 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_supplier d ON d.id = b.clientnm  WHERE a.pay_approval_stat = '2' AND d.sup_status = '1' $orgstmt5 AND a.trnsc_type = 'Credit' AND b.debtor_typ='1' )

			UNION ALL
			(SELECT 1 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id  LEFT JOIN prj_supplier d ON d.id = b.clientnm WHERE a.pay_approval_stat = '2' AND d.sup_status = '1' $orgstmt5  AND a.trnsc_type = 'Debit' AND b.debtor_typ='1' )

			UNION ALL	
    		(SELECT 1 AS usertype, 90 AS type, a.id, a.suplr_id AS userid, d.supplier_name AS username, d.sup_tin_no AS gstin, a.lcd_uniqueId AS invoice_no, NULL AS cr, a.totl_amt_discunt AS dr, DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate  FROM `fin_lc_discunt` a  LEFT JOIN `prj_supplier` d ON a.`suplr_id` = d.`id`  WHERE a.aproval_status = '1'  AND a.partyType ='1' $orgstmt99)

			UNION ALL
			SELECT 1 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) LEFT JOIN prj_supplier d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('1') $orgstmt5

			UNION ALL
			SELECT 1 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('1') $orgstmt5

            UNION ALL
            (SELECT 1 AS usertype, 30 AS type, a.id, b.chqclient AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON (a.id = b.payent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) LEFT JOIN prj_supplier d ON (d.id = b.chqclient) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Credit' $orgstmt5)

            UNION ALL
            (SELECT 1 AS usertype, 30 AS type, a.id, b.chqclient AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON (a.id = b.payent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON (d.id = b.chqclient) WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Debit' $orgstmt5)


			UNION ALL 
			SELECT 1 AS usertype, 80 AS type, a.id, c.invoice_name AS userid, d.supplier_name AS username, d.sup_tin_no,  b.discount_req_no as invoice_no, NULL AS cr, c.amount AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate  FROM fin_rxil_bankerupdate a  INNER JOIN fin_rxil_discounting b ON a.request_no = b.id  INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id  INNER JOIN prj_supplier d ON d.id = c.invoice_name  WHERE a.status = '1' AND c.invoice_type='1' $orgstmt88
		
			UNION ALL
			SELECT 1 AS usertype, 50 AS type, a.id,a.paymentLedgerTo_no AS userid, d.supplier_name AS username, d.sup_tin_no,a.reqNo AS invoice_no, NULL AS cr, a.reqAmount AS dr, DATE_FORMAT(a.createdDt, '%Y-%m-%d') AS createddate FROM fin_direct_payments a INNER JOIN prj_supplier d ON (a.paymentLedgerTo_no = d.id) WHERE a.paymentLdrHdId='1' AND  a.paymentType_code IN ('2','5') AND a.status='1' $orgstmt55
			
			UNION ALL
			SELECT 1 AS usertype, 35 AS type, a.id, a.`penalty_hldr_name` AS userid, d.`supplier_name` AS `username`, d.`sup_tin_no`, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a INNER JOIN prj_supplier d ON (a.penalty_hldr_name = d.id) WHERE a.status='1' AND a.party_name='1' $orgstmt77
			
			UNION ALL
			SELECT  1 AS usertype, 45 AS type, f.`id`, a.`penalty_hldr_name` AS userid, d.`supplier_name` AS username, d.`sup_tin_no`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '1' INNER JOIN prj_supplier d ON a.penalty_hldr_name = d.id WHERE f.status='1' $orgstmt87

			
			UNION ALL
			SELECT 1 AS usertype, 7 AS type, a.id, a.seltypname AS userid, c.supplier_name AS username, c.sup_tin_no, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, DATE_FORMAT(a.opnbal_date, '%Y-%m-%d') AS createddate 
			FROM fin_opening_balance a 
			LEFT JOIN prj_supplier c ON c.id=a.seltypname 
			WHERE a.status='1' AND c.sup_status='1' $orgstmt4 AND a.opnbalfor=1 AND a.opnbal_date>='$fdts'
			-- Supplier End Hear from top

			UNION ALL
			SELECT 2 AS usertype,  1 AS type,  a.id,  a.vendornm AS userid,  c.vendor_name AS username,  c.tin_no AS gstin,  a.invno AS invoice_no,  SUM(b.totl) AS cr,  NULL AS dr,  a.userdt AS createddate
			FROM fin_voucher a
			RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id
			LEFT JOIN prj_vendor c ON c.id = a.vendornm
			WHERE a.status = '1' AND c.vendor_status = '1' $orgstmt GROUP BY a.id 

			UNION ALL
			SELECT 2 AS usertype, 2 AS type, b.id, b.user_id AS userid, d.vendor_name AS username, d.tin_no, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate
			FROM debit_notes b
			RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id
			LEFT JOIN prj_vendor d ON d.id = b.user_id
			WHERE b.user_type = 2 AND d.vendor_status = '1' $orgstmt3  AND b.status = 1 GROUP BY c.debitnote_id
			
			UNION ALL
			SELECT 2 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup AS userid, c.vendor_name AS username, c.tin_no, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate
			FROM exp_journal_expenditure a
			LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
			LEFT JOIN prj_vendor c ON c.id = a.expense_reasons_subgroup
			WHERE b.finl_aprvl = '1' AND a.expense_reasons = '2' AND c.vendor_status = '1' $orgstmt2

			UNION ALL
			SELECT 2 AS usertype, 4 AS type, a.id, a.vendornm AS userid, c.vendor_name AS username, c.tin_no, a.invno AS invoice_no, NULL AS cr, a.trspamnt AS dr, a.userdt AS createddate
			FROM fin_voucher a
			RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id
			LEFT JOIN fin_grouping_subtype d ON d.id = a.trs
			LEFT JOIN prj_vendor c ON c.id = a.vendornm
			WHERE a.status = '1' AND c.vendor_status = '1' $orgstmt AND a.is_tds = '1' GROUP BY a.id

			UNION ALL
			SELECT 2 AS usertype, 5 AS type, a.id, c.nm, d.vendor_name, d.tin_no, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate
			FROM adjustment_entry a
			LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
			LEFT JOIN prj_vendor d ON c.nm = d.id
			WHERE a.status = '1' $orgstmt1 AND c.dc_typ = '1' AND c.inv_typ = '2'
			
			UNION ALL
			SELECT 2 AS usertype, 5 AS type, a.id, c.nm, d.vendor_name, d.tin_no, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate
			FROM adjustment_entry a
			LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
			LEFT JOIN prj_vendor d ON c.nm = d.id
			WHERE a.status = '1' $orgstmt1 AND c.dc_typ = '2' AND c.inv_typ = '2'
			
			UNION ALL
			SELECT 2 AS usertype, 6 AS type, a.id, b.vndrnm AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_vendor d ON d.id = b.vndrnm
			WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnsc_type = 'Credit' AND d.vendor_status = '1'
			
			UNION ALL
			SELECT 2 AS usertype, 6 AS type, a.id, b.vndrnm AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_vendor d ON d.id = b.vndrnm
			WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnsc_type = 'Debit' AND d.vendor_status = '1'

			UNION ALL
			(SELECT 2 AS usertype, 6 AS type, a.id, b.clientnm AS userid,  d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_vendor d ON d.id = b.clientnm  WHERE a.pay_approval_stat = '2' AND d.vendor_status = '1' $orgstmt5 AND a.trnsc_type = 'Credit' AND b.debtor_typ='2' )
    
            UNION ALL
            (SELECT 2 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id  LEFT JOIN prj_vendor d ON d.id = b.clientnm WHERE a.pay_approval_stat = '2' AND d.vendor_status = '1' $orgstmt5  AND a.trnsc_type = 'Debit' AND b.debtor_typ='2' )
			
			UNION ALL
			SELECT 2 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_vendor d ON d.id = b.particlr
			WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = 2 AND d.vendor_status = '1'
				
			UNION ALL
			SELECT 2 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_vendor d ON d.id = b.particlr
			WHERE a.pay_approval_stat = '2' $orgstmt5  AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = 2 AND d.vendor_status = '1'

			UNION ALL (SELECT 2 AS usertype, 40 AS type, a.id, a.suplr_id AS userid, d.vendor_name AS username, d.tin_no AS tin_no, a.lcd_uniqueId AS invoice_no, NULL AS cr, a.totl_amt_discunt AS dr, DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate  FROM `fin_lc_discunt` a  LEFT JOIN `prj_vendor` d ON a.`suplr_id` = d.`id`  WHERE a.aproval_status = '1'  AND a.partyType ='2' $orgstmt99)

			UNION ALL
			SELECT 2 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) LEFT JOIN prj_vendor d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.vendor_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('2') $orgstmt5

			UNION ALL
			SELECT 2 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_vendor d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.vendor_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('2') $orgstmt5

			UNION ALL
			SELECT 2 AS usertype, 80 AS type, a.id, c.invoice_name AS userid, d.vendor_name AS username, d.tin_no, b.discount_req_no as invoice_no, NULL AS cr, c.amount AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id INNER JOIN prj_vendor d ON d.id = c.invoice_name WHERE a.status = '1' AND c.invoice_type='2' $orgstmt88

			UNION ALL
			SELECT 2 AS usertype, 90 AS type,x.id, x.paymentLedgerTo_no AS userid, d.vendor_name AS username,d.tin_no,x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN prj_vendor d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='2' AND x.status='1' AND x.paymentType_code IN ('4','5') $orgstmt99V
				
			UNION ALL
			SELECT 2 AS usertype, 35 AS type, a.id, a.`penalty_hldr_name` AS userid, d.`vendor_name` AS username, d.`tin_no`, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a INNER JOIN prj_vendor d ON (a.penalty_hldr_name = d.id) WHERE a.party_name='2' AND a.status='1' $orgstmt75

			UNION ALL
			SELECT 2 AS usertype, 45 AS type, f.`id`, a.`penalty_hldr_name` AS userid, d.`vendor_name` AS username, d.`tin_no`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '2' INNER JOIN prj_vendor d ON a.penalty_hldr_name = d.id WHERE f.status='1' $orgstmt87

			UNION ALL
			SELECT 2 AS usertype, 7 AS type, a.id, a.seltypname AS userid, d.vendor_name AS username, d.tin_no, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE NULL  END AS cr, CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, opnbal_date AS createddate
			FROM fin_opening_balance a
			LEFT JOIN prj_vendor d ON d.id = a.seltypname
			WHERE a.status = '1' $orgstmt4 AND a.opnbalfor = 2 AND a.opnbal_date >= '$fdts' AND d.vendor_status = '1'
			--   Vendor Rerort End Hear

			UNION ALL
			SELECT 3 AS usertype, 1 AS type, a.id, a.transporter AS userid, c.transport_name AS username, c.gstin, a.invno AS invoice_no, SUM(b.totalamnt) AS cr, NULL AS dr, a.userdate AS createddate
			FROM transport_entry a
			RIGHT JOIN transport_details b ON a.id = b.trans_inv_id
			LEFT JOIN prj_transport c ON c.id = a.transporter
			WHERE a.status = '1' AND c.tport_status = '1' $orgstmt
			GROUP BY a.id

			UNION ALL
			SELECT 3 AS usertype, 2 AS type, b.id, b.user_id, d.transport_name AS username, d.gstin, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate
			FROM debit_notes b
			RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id
			LEFT JOIN prj_transport d ON d.id = b.user_id
			WHERE b.user_type = 3 AND d.tport_status = '1' $orgstmt3 AND b.status = '1' GROUP BY b.user_id

			UNION ALL
			SELECT 3 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup, d.transport_name AS username, d.gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate
			FROM exp_journal_expenditure a
			LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
			LEFT JOIN prj_transport d ON d.id = a.expense_reasons_subgroup
			WHERE d.tport_status = '1' AND b.finl_aprvl = '1' AND a.expense_reasons = '3' $orgstmt2

			UNION ALL
			SELECT 3 AS usertype, 5 AS type, a.id, c.nm, d.transport_name, d.gstin, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate
			FROM adjustment_entry a
			LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
			LEFT JOIN prj_transport d ON c.nm = d.id
			WHERE a.status = 1 $orgstmt1 AND c.dc_typ = '1' AND c.inv_typ = '3'

			UNION ALL
			SELECT 3 AS usertype, 5 AS type, a.id, c.nm, d.transport_name, d.gstin, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate
			FROM adjustment_entry a
			LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
			LEFT JOIN prj_transport d ON c.nm = d.id
			WHERE a.status = '1' $orgstmt1 AND c.dc_typ = '2' AND c.inv_typ = '3'

			UNION ALL
			SELECT 3 AS usertype, 6 AS type, a.id, b.trnsprtrnm, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_transport d ON d.id = b.trnsprtrnm
			WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 AND a.trnsc_type = 'Credit'

			UNION ALL
			SELECT 3 AS usertype, 6 AS type, a.id, b.trnsprtrnm, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_transport d ON d.id = b.trnsprtrnm
			WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 AND a.trnsc_type = 'Debit'

			UNION ALL
			SELECT 3 AS usertype, 6 AS type, a.id, b.particlr, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_transport d ON d.id = b.particlr
			WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = '3'

			UNION ALL
			SELECT 3 AS usertype, 6 AS type, a.id, b.particlr, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_transport d ON d.id = b.particlr
			WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = '3'

			UNION ALL
			SELECT 3 AS usertype, 6 AS type, a.id, b.payment_creditor, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_transport d ON d.id = b.payment_creditor
			WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Credit' AND b.head_id IN ('3')

			UNION ALL
			SELECT 3 AS usertype, 6 AS type, a.id, b.payment_creditor, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
			FROM fin_payment_entry a
			INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id
			INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
			LEFT JOIN prj_transport d ON d.id = b.payment_creditor
			WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Debit' AND b.head_id IN ('3')

			UNION ALL
			SELECT 3 AS usertype, 70 AS type, a.id, c.invoice_name AS userid, d.transport_name AS username, d.gstin, b.discount_req_no AS invoice_no, NULL AS cr, c.amount AS dr, a.created_on AS createddate
			FROM fin_rxil_bankerupdate a
			INNER JOIN fin_rxil_discounting b ON a.request_no = b.id
			INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id
			INNER JOIN prj_transport d ON d.id = c.invoice_name
			WHERE a.status = '1' AND c.invoice_type = '3' $orgstmt77T

			UNION ALL
			SELECT 2 AS usertype, 90 AS type,x.id, x.paymentLedgerTo_no AS userid, d.transport_name AS username, d.gstin, x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN prj_transport d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='3' AND x.status='1' AND x.paymentType_code IN ('5') $orgstmt99V

			UNION ALL
			SELECT 3 AS usertype, 35 AS type, a.id, a.`penalty_hldr_name` AS userid, d.`transport_name` AS username, d.`gstin`, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a INNER JOIN prj_transport d ON (a.penalty_hldr_name = d.id) WHERE a.party_name='3' AND a.status='1' $orgstmt75

			UNION ALL
			SELECT 3 AS usertype, 45 AS type, f.`id`, a.`penalty_hldr_name` AS userid, d.`transport_name` AS username, d.`gstin`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '3' INNER JOIN prj_transport d ON a.penalty_hldr_name = d.id WHERE f.status='1' $orgstmt87

			UNION ALL
			SELECT 3 AS usertype, 7 AS type, a.id, a.seltypname, d.transport_name AS username, d.gstin, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN prj_transport d ON d.id = a.seltypname WHERE a.status = '1' AND d.tport_status = '1' $orgstmt4 AND a.opnbalfor = 3 AND a.opnbal_date >= '$fdts'
			-- Transport Report End hear 

			UNION ALL
			SELECT 4 AS usertype, 1 AS type, a.id, a.employee_name AS userid, d.fullname AS username, NULL AS gstin, a.ref_no AS invoice_no, b.amount AS cr, NULL AS dr, b.exp_dt AS createddate  FROM exp_journal_entry a  RIGHT JOIN exp_journal_expenditure b ON a.id=b.journal_id LEFT JOIN mstr_emp d ON d.id=a.employee_name  WHERE a.finl_aprvl='1' $orgstmt6
			
			UNION ALL
			SELECT 4 AS usertype, 2 AS type, b.id, a.expense_reasons_subgroup, d.fullname AS username, NULL AS gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN mstr_emp d ON d.id=a.expense_reasons_subgroup WHERE  b.finl_aprvl='1' AND FIND_IN_SET(a.expense_reasons , '$Empsubtypes') $orgstmt2

			UNION ALL 
			SELECT 4 AS usertype, 90 AS type,x.id, x.paymentLedgerTo_no AS userid, d.fullname AS username,NULL AS gstin,x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN mstr_emp d ON (x.paymentLedgerTo_no= d.id) WHERE FIND_IN_SET(x.paymentLdrHdId , '$Empsubtypes') AND x.status='1' AND x.paymentType_code IN ('5') $orgstmt99V
			
			UNION ALL 
			SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status='1' $orgstmt1 AND c.dc_typ='1' AND FIND_IN_SET(c.inv_typ , '$Empsubtypes')

			-- (SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, NULL AS cr, c.crdt AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status=1 $orgstmt1 AND c.dc_typ=2  AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE FIND_IN_SET(b.inv_typ , '$Empsubtypes') AND dc_typ=1) ) )

			UNION ALL
			SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a  LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id  LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status='1' $orgstmt1 AND c.dc_typ='2' AND FIND_IN_SET(c.inv_typ , '$Empsubtypes')

			-- (SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, c.dbt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a  LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id  LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status=1 $orgstmt1 AND c.dc_typ=1  AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE FIND_IN_SET(b.inv_typ , '$Empsubtypes') AND dc_typ=1 ))
			
			UNION ALL
			SELECT 4 AS usertype, 6 AS type, a.id, b.expns_for, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.expns_for WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Expense' AND a.trnsc_type='Credit'
			
			UNION ALL
			SELECT 4 AS usertype, 6 AS type, a.id, b.expns_for, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.expns_for WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Expense' AND a.trnsc_type='Debit'
			
			UNION ALL
			SELECT 4 AS usertype, 6 AS type, a.id, b.particlr, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.particlr WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND FIND_IN_SET(b.othrhd, '$Empsubtypes2')
			
			UNION ALL
			SELECT 4 AS usertype, 6 AS type, a.id, b.particlr, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.particlr WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND FIND_IN_SET(b.othrhd, '$Empsubtypes2')

			UNION ALL
			(SELECT 4 AS usertype, 6 AS type, a.id, b.clientnm AS userid,  d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN mstr_emp d ON d.id=b.clientnm  WHERE a.pay_approval_stat = '2' AND  $orgstmt5  AND a.trnsc_type = 'Credit' AND FIND_IN_SET(b.debtor_typ , '$Empsubtypes2'))

			UNION ALL
			(SELECT 4 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id  LEFT JOIN mstr_emp d ON d.id=b.clientnm WHERE a.pay_approval_stat = '2' AND  $orgstmt5  AND a.trnsc_type = 'Debit' AND FIND_IN_SET(b.debtor_typ , '$Empsubtypes2'))
			
			UNION ALL
			SELECT 4 AS usertype, 60 AS type, a.id, b.payment_creditor, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND FIND_IN_SET(b.head_id, '$Empsubtypes2')
			
			UNION ALL
			SELECT 4 AS usertype, 60 AS type, a.id, b.payment_creditor, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' $orgstmt5  AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND FIND_IN_SET(b.head_id, '$Empsubtypes2')

			UNION ALL
			SELECT 4 AS usertype, 69 AS type, a.id, b.emp_id, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_fnf b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.emp_id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='FNF' AND a.trnsc_type='Credit'
			
			UNION ALL
			SELECT 4 AS usertype, 69 AS type, a.id, b.emp_id, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_fnf b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.emp_id WHERE a.pay_approval_stat='2' $orgstmt5  AND a.trnscto='FNF' AND a.trnsc_type='Debit'

			UNION ALL
			(SELECT 4 AS usertype, 75 AS type, a.id, a.penalty_hldr_name, d.fullname AS username,  NULL AS gstin, a.id AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr,  DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate  FROM prj_penalty_dtls a  LEFT JOIN mstr_emp d ON d.id = a.penalty_hldr_name  WHERE a.status='1' $orgstmt75  AND a.penalty_for='employee')

			UNION ALL
			(SELECT 4 AS usertype, 87 AS type, f.id, a.penalty_hldr_name, d.fullname AS username,  NULL AS gstin, f.id AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr,  DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate  FROM prj_waveoff f  INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id  LEFT JOIN mstr_emp d ON d.id = a.penalty_hldr_name  WHERE f.status='1' $orgstmt87  AND a.penalty_for='employee')


			UNION ALL
			SELECT 4 AS usertype, 7 AS type, a.id, a.seltypname, d.fullname AS username, NULL AS gstin, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN mstr_emp d ON d.id=a.seltypname WHERE a.status='1' $orgstmt4 AND FIND_IN_SET(a.opnbalfor, '$Empsubtypes') AND a.opnbal_date>='$fdts'
			-- End of Employee Ledger 

			UNION ALL
			SELECT 11 AS usertype, 1 AS type, a.id, a.customer AS userid, d.companynm AS username, d.gstin AS gstin, a.invoice_no, NULL AS cr, a.challan_amount AS dr, a.invoice_date AS createddate FROM dd_crmwtp_dispatch_details a RIGHT JOIN dd_crmwtp_po_details c ON a.so_no=c.ref_id LEFT JOIN fin_customers d ON d.id=a.customer WHERE a.invoice_no!='' AND d.cust_status='1' AND a.dispatch_status='1' $orgstmt7

            UNION ALL
            (SELECT 11 AS usertype, 1 AS type, a.id, a.customer AS userid, d.companynm AS username, d.gstin AS gstin, a.invoice_no, NULL AS cr, a.challan_amount AS dr, a.invoice_date AS createddate FROM factorycrm_dd_crmwtp_dispatch_details a RIGHT JOIN factorycrm_dd_crmwtp_po_details c ON a.so_no = c.ref_id LEFT JOIN fin_customers d ON d.id = a.customer WHERE a.invoice_no != '' AND d.cust_status = '1' AND a.dispatch_status = '1' $orgstmt7)
				
			UNION ALL
			SELECT 11 AS usertype, 2 AS type, b.id, b.cust_id, d.companynm AS username, d.gstin AS gstin, b.creditnote_no AS invoice_no, b.total_amt AS cr, NULL AS dr, b.return_date AS createddate FROM credit_notes b LEFT JOIN fin_customers d ON d.id=b.cust_id WHERE b.status='1' AND d.cust_status='1' $orgstmt8
						
			UNION ALL
			SELECT 11 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup, d.companynm AS username, d.gstin AS gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN fin_customers d ON d.id=a.expense_reasons_subgroup WHERE b.apprvl_stg='6' AND d.cust_status='1' AND b.finl_aprvl='1' AND a.expense_reasons=11 $orgstmt2
				
			UNION ALL
			SELECT 11 AS usertype, 90 AS type, x.id, NULL AS userid, d.companynm AS username,d.gstin AS gstin, x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN fin_customers d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='11' AND x.status='1' AND x.paymentType_code IN ('5') $orgstmt99V
				
			UNION ALL
			SELECT 11 AS usertype, 5 AS type, a.id, c.nm, d.companynm, d.gstin, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id  LEFT JOIN fin_customers d ON c.nm=d.id   WHERE a.status='1' $orgstmt1 AND c.dc_typ='1' AND c.inv_typ='11'
				
			UNION ALL
			SELECT 11 AS usertype, 5 AS type, a.id, c.nm, d.companynm, d.gstin, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a  LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id  LEFT JOIN fin_customers d ON c.nm=d.id   WHERE a.status='1' $orgstmt1 AND c.dc_typ='2' AND c.inv_typ='11'
				
			UNION ALL
			SELECT 11 AS usertype, 6 AS type, a.id, b.clientnm, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.clientnm WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt5 AND a.trnsc_type='Credit' AND b.debtor_typ='11'
				
			UNION ALL
			SELECT 11 AS usertype, 6 AS type, a.id, b.clientnm, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.clientnm WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt5 AND a.trnsc_type='Debit' AND b.debtor_typ='11'
				
			UNION ALL
			SELECT 11 AS usertype, 6 AS type, a.id, b.particlr, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.particlr WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt5  AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd='11'
				
			UNION ALL
			SELECT 11 AS usertype, 6 AS type, a.id, b.particlr, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.particlr WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd='11'

			UNION ALL
			SELECT 11 AS usertype, 60 AS type, a.id, b.payment_creditor, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt5 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id='11'
				
			UNION ALL
			SELECT 11 AS usertype, 60 AS type, a.id, b.payment_creditor, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_customers d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' AND d.cust_status='1' $orgstmt5 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id='11'
				
			UNION ALL
			SELECT 11 AS usertype, 35 AS type, a.id, a.penalty_hldr_name, d.companynm AS username, d.gstin AS gstin, a.request_no AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a LEFT JOIN fin_customers d ON a.penalty_hldr_name = d.id WHERE a.status='1' AND d.cust_status='1' $orgstmt77 AND a.party_name='11'

			UNION ALL
			SELECT 11 AS usertype, 45 AS type, f.`id`, a.penalty_hldr_name, d.companynm AS username, d.gstin AS gstin, f.pnlty_rqst_no AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '11' LEFT JOIN fin_customers d ON a.penalty_hldr_name = d.id WHERE f.status='1' AND d.cust_status='1' $orgstmt87

			UNION ALL
			SELECT 11 AS usertype, 7 AS type, a.id, a.seltypname, d.companynm AS username, d.gstin AS gstin, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN fin_customers d ON d.id=a.seltypname WHERE a.status='1' AND d.cust_status='1' $orgstmt4 AND a.opnbalfor=11 AND a.opnbal_date>='$fdts'
			-- End of Manufacture Debtors Report

			UNION ALL
			SELECT 12 AS usertype, 1 AS type, a.id, a.client_id AS userid, a.client_name AS username, d.gstin AS gstin, a.inv_no AS invoice_no, NULL AS cr, SUM(c.amount) AS dr, a.ins_date AS createddate FROM prj_billprint a LEFT JOIN fin_customers d ON d.id = a.client_id RIGHT JOIN prj_amt_details c ON a.unique_id = c.unique_id	WHERE a.approve_status = '7' $orgstmt9

			UNION ALL
			SELECT 12 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup, d.companynm AS username, d.gstin AS gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id = b.id LEFT JOIN fin_customers d ON d.id = a.expense_reasons_subgroup WHERE b.finl_aprvl = '1' AND a.expense_reasons = 12 $orgstmt2

			UNION ALL 
			SELECT 12 AS usertype, 3 AS type,x.id, x.paymentLedgerTo_no, d.companynm AS username, d.gstin AS gstin, x.reqNo AS invoice_no, NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x LEFT JOIN fin_customers d ON (d.id = x.paymentLedgerTo_no)  WHERE x.paymentLdrHdId='12' AND  x.status='1' AND x.paymentType_code IN ('5') $orgstmt99V

			UNION ALL
			SELECT 12 AS usertype, 5 AS type, a.id, b.nm, d.companynm AS username, d.gstin AS gstin, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id LEFT JOIN fin_customers d ON d.id = b.nm WHERE a.status = '1' $orgstmt1 AND b.dc_typ = '2' AND a.id IN( SELECT adj_id FROM adjustment_entry_details WHERE inv_typ = '12' AND dc_typ = '1')

			UNION ALL
			SELECT 12 AS usertype, 5 AS type, a.id, b.nm, d.companynm AS username, d.gstin AS gstin, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id LEFT JOIN fin_customers d ON d.id = b.nm WHERE a.status = '1' $orgstmt1 AND b.dc_typ = '1' AND a.id IN( SELECT adj_id FROM adjustment_entry_details WHERE inv_typ = '12' AND dc_typ = '2' )
				
			UNION ALL
			SELECT 12 AS usertype, 6 AS type, a.id, b.clientnm, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.clientnm WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnsc_type = 'Credit' AND b.debtor_typ = '12'
				
			UNION ALL
			SELECT 12 AS usertype, 6 AS type, a.id, b.clientnm, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.clientnm WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnsc_type = 'Debit' AND b.debtor_typ = '12'
			
			UNION ALL
			SELECT 12 AS usertype, 6 AS type, a.id, b.particlr, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.particlr WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = '12'
			
			UNION ALL
			SELECT 12 AS usertype, 6 AS type, a.id, b.particlr, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.particlr WHERE a.pay_approval_stat = '2' $orgstmt5  AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = '12'

			UNION ALL
			SELECT 12 AS usertype, 6 AS type, a.id, b.payment_creditor, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.payment_creditor WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Credit' AND b.head_id = '12'
			
			UNION ALL
			SELECT 12 AS usertype, 6 AS type, a.id, b.payment_creditor, d.companynm AS username, d.gstin AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_customers d ON d.id = b.payment_creditor WHERE a.pay_approval_stat = '2' $orgstmt5  AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Debit' AND b.head_id = '12'

			UNION ALL
			SELECT 12 AS usertype, 35 AS type, a.id, a.penalty_hldr_name, d.companynm AS username, d.gstin AS gstin, a.request_no AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a LEFT JOIN fin_customers d ON a.penalty_hldr_name = d.id WHERE a.status='1' AND d.cust_status='1' $orgstmt77 AND a.party_name='12'

			UNION ALL
			SELECT 12 AS usertype, 45 AS type, f.`id`, a.penalty_hldr_name, d.companynm AS username, d.gstin AS gstin, f.pnlty_rqst_no AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '12' LEFT JOIN fin_customers d ON a.penalty_hldr_name = d.id WHERE f.status='1' AND d.cust_status='1' $orgstmt87

				
			UNION ALL
			SELECT 12 AS usertype, 7 AS type, a.id, a.seltypname, d.companynm AS username, d.gstin AS gstin, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN fin_customers d ON d.id = a.seltypname WHERE a.status = '1' $orgstmt4 AND a.opnbalfor = '12' AND a.opnbal_date >= '$fdts'
		) results ORDER BY createddate ASC");


		$credcnt = mysqli_num_rows($ledgrres);
		$finreport=array();
		while($ledgrrec=mysqli_fetch_assoc($ledgrres)){
			$usertype=$ledgrrec['usertype'];
			// $username=ucwords(strtolower(trim($ledgrrec['username'])));
			$username=ucwords(strtolower(trim($ledgrrec['userid'])));
			if($username!="")$finreport[$username][$usertype][]=$ledgrrec;
		}
		ksort($finreport); ?>
	<div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
		<form id="cfr_frm" method="POST">
			<input type="hidden" id="from_date" name="from_date" value="<?php echo $fdts;?>">
			<input type="hidden" id="to_date" name="to_date" value="<?php echo $tdts;?>">
			<input type="hidden" id="orgns" name="orgns" value="<?php echo $orgns;?>">
		</form>

		<form method="POST" id="excelpdfrm2">
			<input type="hidden" name="action" value="userledgstmt">
			<input type="hidden" id="us_type" name="us_type" value="<?=$us_type?>">
			<input type="hidden" id="organisation_id2" name="organisation_id" value="">
			<input type="hidden" id="frm_date2" name="frm_date" value="">
			<input type="hidden" id="t_date2" name="t_date" value="">
			<input type="hidden" id="c_id2" name="c_id" value="">
		</form>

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
					<th style="text-align:center">S/N</th>
					<th style="text-align:center">Name</th>
					<th style="text-align:center">Head</th>
					<th style="text-align:center">GSTIN</th>
					<th style="text-align:center">PAN</th>
					<th style="text-align: right;">Opening Balance</th>
					<th style="text-align: right;">Total Debit</th>
					<th style="text-align: right;">Total Credit</th>
					<th style="text-align: right;">Closing Balance</th>
				</tr>
		    </thead>
		    <tbody>
				<?php
					$sl=0;
					$all_obamnt=0;
					$all_dramnt=0;
					$all_cramnt=0;
					$all_cbamnt=0;
					foreach ($finreport as $usrnm => $usrnmdtl) {
						
						foreach ($usrnmdtl as $usrtyp => $usrdtl) {
							$usrid=$usrdtl[0]['userid'];
                            $display_text = 'Not Found';
                            $panNumber    = 'Not Available';
                            $panAttch     = '';

                            if ($usrtyp == 1) {
                                $utype = $usrtyp;
                                $hdname = "Supplier";
                                $custqry = mysqli_query($con, "SELECT x.id AS splrrid, x.supplier_name, x.supplier_pan, x.pan_attach, IFNULL(y.sname,'NA') AS state_name, x.sup_status FROM prj_supplier x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' ORDER BY x.supplier_name ASC") or die(mysqli_error($con));
                                if ($custrec = mysqli_fetch_assoc($custqry)) {

                                    $supplier_name = ucwords(strtolower($custrec['supplier_name']));
                                    $panNumber     = strtoupper(trim($custrec['supplier_pan']));
                                    $panAttch      = $custrec['pan_attach'];
                                    $state_name    = ucwords(strtolower($custrec['state_name']));
                                    $status        = $custrec['sup_status'];

                                    if (empty($panNumber)) {
                                        $panNumber = 'Not Available';
                                    }
                                    $status_text = ($status == 1) ? "" : " -<span style='color:red;'>[Inactive / Not Verified]</span>";
                                    $display_text = "$supplier_name ($panNumber), $state_name $status_text";
                                }

                                $loc = 1;
                            } elseif ($usrtyp == 2) {

                                $utype = $usrtyp;
                                $hdname = "Vendor";

                                $custqry = mysqli_query($con, "SELECT x.id AS vendorid, x.vendor_name, x.vendor_pan, x.pan_attach, IFNULL(y.sname,'NA') AS state_name, x.vendor_status FROM prj_vendor x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' ORDER BY x.vendor_name ASC") or die(mysqli_error($con));

                                if ($custrec = mysqli_fetch_assoc($custqry)) {

                                    $vendor_name = ucwords(strtolower($custrec['vendor_name']));
                                    $panNumber   = strtoupper(trim($custrec['vendor_pan']));
                                    $panAttch    = $custrec['pan_attach'];
                                    $state_name  = ucwords(strtolower($custrec['state_name']));
                                    $status      = $custrec['vendor_status'];

                                    if (empty($panNumber)) {
                                        $panNumber = 'Not Available';
                                    }

                                    $status_text = ($status == 1) ? "" : " -<span style='color:red;'>[Inactive / Not Verified]</span>";
                                    $display_text = "$vendor_name ($panNumber), $state_name $status_text";
                                }

                                $loc = 1;
                            } elseif ($usrtyp == 3) {

                                $utype = $usrtyp;
                                $hdname = "Transporter";

                                $custqry = mysqli_query($con, "SELECT x.id AS trnsId, x.transport_name, x.pan_attach, x.pan, IFNULL(y.sname,'NA') AS state_name, x.tport_status FROM prj_transport x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' ORDER BY x.transport_name ASC") or die(mysqli_error($con));

                                if ($custrec = mysqli_fetch_assoc($custqry)) {

                                    $transport_name = ucwords(strtolower($custrec['transport_name']));
                                    $panNumber      = strtoupper(trim($custrec['pan']));
                                    $panAttch       = $custrec['pan_attach'];
                                    $state_name     = ucwords(strtolower($custrec['state_name']));
                                    $status         = $custrec['tport_status'];

                                    if (empty($panNumber)) {
                                        $panNumber = 'Not Available';
                                    }

                                    $status_text = ($status == 1) ? "" : " -<span style='color:red;'>[Inactive / Not Verified]</span>";
                                    $display_text = "$transport_name ($panNumber), $state_name $status_text";
                                }

                                $loc = 1;
                            } elseif ($usrtyp == 4) {

                                $utype = 78;
                                $hdname = "Employee";

                                $display_text = trim($db->getAllemployeedetailsRsp($usrid));

                                if (empty($display_text)) {
                                    $display_text = 'Not Found';
                                }

                                $loc = 0;
                            } elseif ($usrtyp == 11) {

                                $utype = $usrtyp;
                                $hdname = "Manufacture Debtor";

                                $sql = "SELECT companynm, pan, tan, pan_attach, pan_or_tan_prefer FROM fin_customers WHERE id='$usrid'";

                                $custqry2 = mysqli_query($con, $sql) or die(mysqli_error($con));

                                if ($row2 = mysqli_fetch_assoc($custqry2)) {

                                    $display_text = trim($row2['companynm']);
                                    $panAttch     = $row2['pan_attach'];

                                    if ($row2['pan_or_tan_prefer'] == '0') {
                                        $panNumber = trim($row2['pan']);
                                    } else {
                                        $panNumber = trim($row2['tan']);
                                    }

                                    if (empty($panNumber)) {
                                        $panNumber = 'Not Available';
                                    }
                                }

                                if (empty($display_text)) {
                                    $display_text = 'Not Found';
                                }

                                $loc = 2;
                            } elseif ($usrtyp == 12) {

                                $utype = $usrtyp;
                                $hdname = "EPC Debtor";

                                $sql = "SELECT companynm, pan, tan, pan_attach, pan_or_tan_prefer FROM fin_customers WHERE id='$usrid'";

                                $custqry2 = mysqli_query($con, $sql) or die(mysqli_error($con));

                                if ($row2 = mysqli_fetch_assoc($custqry2)) {

                                    $display_text = trim($row2['companynm']);
                                    $panAttch     = $row2['pan_attach'];

                                    if ($row2['pan_or_tan_prefer'] == '0') {
                                        $panNumber = trim($row2['pan']);
                                    } else {
                                        $panNumber = trim($row2['tan']);
                                    }

                                    if (empty($panNumber)) {
                                        $panNumber = 'Not Available';
                                    }
                                }

                                if (empty($display_text)) {
                                    $display_text = 'Not Found';
                                }

                                $loc = 2;
                            }

                            /* Final Safety Check */
                            if (empty(trim($display_text))) {
                                $display_text = 'Not Found';
                            }

                            if (empty(trim($panNumber))) {
                                $panNumber = 'Not Available';
                            }

							$sl++;
							$tot_cr=0;
							$tot_db=0;
							if($orgns==1000){
								if($usrtyp == 4){
									$opnbalamt=$db->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$usrid AND  FIND_IN_SET(opnbalfor, '$Empsubtypes') AND opnbal_date<'$fdts'");
								} else {
									$opnbalamt=$db->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$usrid AND opnbalfor=$utype AND opnbal_date<'$fdts'");
								}
							}else{
								if($usrtyp == 4){
									$opnbalamt=$db->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$usrid AND  FIND_IN_SET(opnbalfor, '$Empsubtypes') AND orgnsn=$orgns AND opnbal_date<'$fdts'");
								} else {
									$opnbalamt=$db->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$usrid AND opnbalfor=$utype AND orgnsn=$orgns AND opnbal_date<'$fdts'");
								}
							}
							if($opnbalamt=="")$opnbalamt=0;
							$opening_balamnt=$opnbalamt;
							foreach ($usrdtl as $usrrec) {
								//echo"<br>usrdtl=".$usrrec['id'];
									$ledg=$usrrec;
									$adjid=$ledg['id'];
									$gstin=$ledg['gstin'];

									if($ledg['type']==5){
										if($ledg['dr']!=NULL){
											$dbcnt=$db->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=1");
											if($dbcnt>1){
												$ledg['dr']=$db->shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=$utype AND nm=$usrid");
											}
										}
										else if($ledg['cr']!=NULL){
											$cdcnt=$db->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=2");
											if($cdcnt>1){
												$ledg['cr']=$db->shownamefromidAlt("crdt","adjustment_entry_details","adj_id=$adjid AND dc_typ=2 AND inv_typ=$utype AND nm=$usrid");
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
								<?php if($usrtyp==1){ ?>
									<td><a onclick="showsupplierledger(<?=$usrid?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?php echo $display_text;?></a></td>
								<?php }else if($usrtyp==2){ ?>
									<td><a onclick="showvendorledger(<?php echo $usrid;?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?php echo $display_text;?></a></td>
								<?php }else if($usrtyp==3){ ?>
									<td><a onclick="showtransledger(<?php echo $usrid;?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?php echo $display_text;?></a></td>
								<?php }else if($usrtyp==4){ ?>
									<td><a onclick="showempledger(<?php echo $usrid;?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?php echo $display_text;?></a></td>
								<?php }else if($usrtyp==11){ ?>
									<td><a onclick="showledger(<?php echo $usrid;?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?php echo $display_text;?></a></td>
								<?php }else if($usrtyp==12){ ?>
									<td><a onclick="showepcledger(<?php echo $usrid;?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?php echo $display_text;?></a></td>
								<?php } ?>
								<td><?php echo $hdname;?></td>
								<td><?php if (empty($gstin)) echo 'Not Available'; else  echo $gstin;?></td>
								<td style="text-align: center;">
									<?php if (!empty($panAttch) && $loc != 0){?>
									<a href="fileDownloader.php?action=PanDownload&file=<?php echo urlencode($panAttch); ?>&pan=<?php echo urlencode($panNumber); ?>&loc=<?php echo $loc;?>" target="_blank">
										<i class="fa-solid fa-download"></i> <?php echo $panNumber; ?>
									</a>
									<?php } else {echo '<p style="color:red">'.$panNumber.'</p>';}?>
								</td>
								<td align="right">&#8377;<?php echo $opening_balamnt;?></td>
								<td align="right">&#8377;<?php echo $tot_db;?></td>
								<td align="right">&#8377;<?php echo $tot_cr;?></td>
								<td align="right">&#8377;<?php echo $closing_balance;?></td>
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
							<td colspan="5" align="right"><strong>TOTAL</strong></td>
							<td align="right">&#8377;<strong><?=$all_obamnt?></strong></td>
							<td align="right">&#8377;<strong><?=$all_dramnt?></strong></td>
							<td align="right">&#8377;<strong><?=$all_cramnt?></strong></td>
							<td align="right">&#8377;<strong><?=$all_cbamnt?></strong></td>
						</tr>
						<?php
					}
				?>
			</tbody>
		</table>
	</div>
	<?php
}
?>