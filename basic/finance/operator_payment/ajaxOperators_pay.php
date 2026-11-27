<?php require_once('../../config.php'); ?>

<?php require_once('../../auth.php'); ?>

<?php

include "clsOperatorPayment.php";

$objOptrPayment = new clsOperatorPayment($con);

?>

<?php

# Auto Asign Operators Amount if Request Number is Available

if(isset($_POST['bimpid']) && isset($_POST['peid']) && isset($_POST['reqnum']))

{

	$bnkimprt_id = $_POST['bimpid'];

	$id = $_POST['peid'];

	$rqstno = $_POST['reqnum'];


	//$sql = mysqli_query($con, "SELECT fapr.pay_request_id AS requestid FROM `fin_all_pay_request` fapr JOIN `fin_payment_entry` fpe ON fapr.pr_num=fpe.preqnum WHERE fpe.`bnkimprt_id`='$bnkimprt_id' AND fpe.`id`='$id'");

	$sql = mysqli_query($con, "SELECT *  FROM `fin_payment_entry` WHERE `bnkimprt_id`='$bnkimprt_id' AND preqnum LIKE '$rqstno'");

	$numrows = mysqli_num_rows($sql);

	if($numrows > 0){

		$result= mysqli_fetch_object($sql);

		$payRqstID = $result->preqnum;



		if($payRqstID!=""){

			$sql1 = mysqli_query($con, "SELECT * FROM `prj_optr_payrqst` WHERE `rqstno`='$payRqstID'");

			$num_rows = mysqli_num_rows($sql1);

			if($num_rows > 0){

				echo '<div class="table-responsive well well-sm">';

				echo "<table class='table table-bordered table-condensed'>

					<tr>

						<th>Sl No</th>

						<th>Operator Name</th>

						<th>Bank Name</th>

						<th>A/C No</th>

						<th>IFSC Code</th>

						<th>Project</th>

						<th>Sub-Project</th>

						<th>No of Month</th>

						<th>Rate</th>

						<th>Total Amount</th>

					</tr><tbody>";

				$i = 1;

				while($allData = mysqli_fetch_object($sql1))

				{?>

					<tr>

						<td> <?php echo $i; ?> </td>

						<td> <?php echo $objOptrPayment->fetchOperatorNameById($allData->operatorid); ?> </td>



						<td> <?php echo $objOptrPayment->BankNameByOptrId($allData->operatorid); ?> </td>

						<td> <?php echo base64_decode($objOptrPayment->BankAccNoByOptrId($allData->operatorid)); ?> </td>

						<td> <?php echo $objOptrPayment->BankIFSCByOptrId($allData->operatorid); ?> </td>



						<td> <?php echo $objOptrPayment->getProjectName($allData->projectid); ?> </td>

						<td> <?php echo $objOptrPayment->getSubProjectName($allData->subprojectid, $allData->projectid); ?> </td>



						<td> <?php echo $allData->noofmonth; ?> </td>

						<td> <?php echo $allData->optramount; ?> </td>

						<td> <?php echo $allData->totalamnt; ?> </td>

					</tr>

				<?php

				$i++;

				}

				echo "</tbody></table>";

				echo '</div>';

			}

		}

	}

}?>





<?php

# Manually Asign Operators Amount if Request Number is Not Available

if(isset($_GET['data']) && $_GET['data']!="")
{
	$rqstdata = $_GET['data'];

	$count = substr_count($rqstdata,"#");

	if($count==1){

		$getdata = explode("#",$rqstdata);

		$projid = $getdata[0];

		$subprojid = $getdata[1];
	}

	if($count==2){

		$getdata = explode("#",$rqstdata);

		$projid = $getdata[0];

		$subprojid = $getdata[1];

		$keydata = $getdata[2];

		$key = substr($keydata,0,1);

		$keyid = filter_var($keydata, FILTER_SANITIZE_NUMBER_INT);
	}


	# ------OLD Code, Modified on 18-10-2022--------------

	/*$sql = "SELECT 

	pom.operatorid, pom.operatorname, pom.operatorcontact, pom.operatorname AS ACCHOLDERNAME,

	pob.relationship, pob.bankname, pob.bankaccntno, pob.bankifsc, pop.stateid, pop.distid, pop.blockid, pop.gpid, pop.villageid, pop.fromdate, pop.todate

	FROM prj_optr_master pom 

	JOIN prj_optr_bankdetails pob ON pom.operatorid=pob.optrid

	JOIN prj_optr_prjdetails pop ON pom.operatorid=pop.optrid

	WHERE pom.approvalstatus='2' AND pom.status='1' AND pop.prjid='$projid' AND pop.subprjid='$subprojid' ";*/

	#---------------------------------------------------

	$sql = "SELECT 

  	por.operatorid, pom.operatorname, pom.operatorcontact,

  	pob.beneficiaryname AS ACCHOLDERNAME, pob.relationship, pob.bankname, pob.bankaccntno, pob.bankifsc, 

  	/*pop.stateid, pop.distid, pop.blockid, pop.gpid, pop.villageid, */

  	por.stateid, por.distid, por.blockid, por.gpid, por.villageid,

  	pop.fromdate, pop.todate

	FROM prj_optr_rate por

	JOIN prj_optr_master pom ON por.operatorid=pom.operatorid

	JOIN prj_optr_bankdetails pob ON por.operatorid=pob.optrid

	JOIN prj_optr_prjdetails pop ON por.operatorid=pop.optrid

	WHERE por.aprvstatus='2' AND por.status='1' AND por.projectid='$projid' AND por.subprojectid='$subprojid' ";

	if($projid!='' && $subprojid!=''){
		$query = $sql;
	}

	# For Stateid

	if(isset($key) && $key=='S'){

		$query = $sql." AND pop.stateid='$keyid' ";

	}

	# For Districtid

	if(isset($key) && $key=='D'){

		$query = $sql." AND pop.distid='$keyid' ";

	}

	# For Blockid

	if(isset($key) && $key=='B'){

		$query = $sql." AND pop.blockid='$keyid' ";
	}

	# For GPid

	if(isset($key) && $key=='G'){

		$query = $sql." AND pop.gpid='$keyid' ";
	}


	echo $query;

	$fetchdata = mysqli_query($con, $query);

	$numrows = mysqli_num_rows($fetchdata);

	if($numrows > 0)
	{
		echo '<tr><td colspan="22"><h6 style="color:#FF0000"> Hint : Select only an option and put number of month to be pay for payment </h6></td></tr>';

		$i = 1;

		while($resultData = mysqli_fetch_object($fetchdata))

		{

			$optr_ID = $resultData->operatorid;

			$bankaccntno = base64_decode($resultData->bankaccntno);

			$distname = $objOptrPayment->getDistrictName($resultData->distid, $resultData->stateid);

			$blockname = $objOptrPayment->getBlockName($resultData->blockid, $resultData->stateid, $resultData->distid);

			$gpname = $objOptrPayment->getPanchayatName($resultData->gpid, $resultData->stateid, $resultData->distid, $resultData->blockid);

			$villagename = $objOptrPayment->getVillageName($resultData->villageid, $resultData->stateid, $resultData->distid, $resultData->blockid, $resultData->gpid);

			$optrcost = $objOptrPayment->fetchOperatorCost($optr_ID, $projid, $subprojid);

			$arrData = $objOptrPayment->fetchOperatorRqstedMonth($optr_ID, $bankaccntno, $projid, $subprojid);

			$getData = explode("#", $arrData);

			$nummnthrqsted = $getData[0];

			$chkstatus = $getData[1];

			$ispaid = $getData[2];

			if($optrcost!="" || $optrcost!=null){

				$optrcost = $optrcost;

			}

			else{

				$optrcost = 0;

			}

			$fromdate = $resultData->fromdate;

			$todate = $resultData->todate;

			$ts1 = strtotime($fromdate);

			$ts2 = strtotime($todate);

			$year1 = date('Y', $ts1);

			$year2 = date('Y', $ts2);

			$month1 = date('m', $ts1);

			$month2 = date('m', $ts2);

			$noofmonths = (($year2 - $year1) * 12) + ($month2 - $month1) + 1;

			$totrequested = sprintf('%.2f', $nummnthrqsted*$optrcost);

			$totpaidmonth = $objOptrPayment->optrTotalPaidMonth($optr_ID,$optrcost);

	        $totpendmonth = $objOptrPayment->optrTotalPendingMonth($optr_ID,$noofmonths,$optrcost);

	        $paidAmnt = $objOptrPayment->optrTotalPaidAmnt($optr_ID);

	        $amountPaid = round($paidAmnt, 2);

		?>

			<tr>
				<td> <?php echo $i; ?> </td>
				<td>
					<?php
					if($chkstatus=='0' && $ispaid=='0'){
						$key = $i."#";
						echo "<input type='radio' name='optrcode' id='optrID$i' data-id='$i' value='$key$optr_ID' onclick='javascript:getOptrID()' />";
					}
					else{
						//echo "<input type='radio' name='optrcode' id='optrID$i' data-id='$i' value='$optr_ID' disabled />";
					}?>
				</td>

				<?php		
				echo "<td> <input type='text' name='txtoptrname$i' value='$resultData->operatorname' class='optrtxtfld' readonly /> </td>

				<td> $resultData->operatorcontact </td>

				<td> $resultData->ACCHOLDERNAME </td>

				<td> $resultData->relationship </td>

				<td> $resultData->bankname </td>

				<td> <input type='text' name='txtbankno$i' value='$bankaccntno' class='optrtxtfld' readonly /> </td>

				<td> <input type='text' name='txtbankifsc$i' value='$resultData->bankifsc' class='optrtxtfld' readonly /> </td>

				<td> $distname </td>

				<td> $blockname </td>

				<td> $gpname </td>

				<td> $villagename </td>

				<td> <input type='text' name='totmonth$i' class='form-control totmonth' value='$noofmonths' readonly style='width:40px' /> </td>

				<td> $totpaidmonth </td>

	          	<td> $totpendmonth </td>

	          	<td> $amountPaid </td>

				<td> <input type='text' name='totrqstmonth$i' id='rqstmonth$i' value='$nummnthrqsted' readonly class='form-control' style='width:40px' /> </td>

				<td> <input type='text' name='ratepermonth$i' id='permonthrate$i' class='form-control permonthrate' value='$optrcost' readonly style='width:80px' /> </td>

				<td> <input type='text' name='totrqstamount$i' id='rqstamount$i' class='form-control rqstamount' value='$totrequested' readonly style='width:100px' /> </td>

				<td> <input type='number' name='monthpaid$i' id='monthpd$i' min='1' class='form-control nummonth' onkeyup='setTotMonth(this.value)' readonly style='width:60px' /> </td>

				<td> <input type='text' name='amntpaid$i' id='amntpd$i' class='form-control paidamnt' readonly style='width:100px' /> </td>

			</tr>";

			$i++;

		}

		echo "<tr> <td colspan='19'></td> <td>Net Amount</td> <td colspan='2'><input type='text' name='nettotamount' id='nettotamount' value='0.00' class='form-control' readonly /></td> </tr>";

	}

	else{

		echo "<tr><td colspan='20' class='text-center text-danger'> No records found </td></tr>";

		//echo $numrows = 0;
	}
}
?>

<script>

    function getOptrID(){

        //var slno = $('input[name="optrcode"]:checked').attr("data-id");

        //var slid = id;



        $('.nummonth').prop('readonly', true);

    	$('.nummonth').val('');

    	$('.paidamnt').val('');

    	$('#nettotamount').val('');



        if($("input:radio[name='optrcode']").is(":checked")){

        	var slno = $('input[name="optrcode"]:checked').attr("data-id");

        	if($('#optrID'+slno).is(':checked')){ 

	        	/*var rqstamnt = parseFloat($('#rqstamount'+slno).val());

	            rqstamnt = rqstamnt.toFixed(2);*/

	       

		        $('#monthpd'+slno).focus();

		        $('#monthpd'+slno).prop('readonly', false);

        	}

  		}

    }



    /*function setTotMonth(val){

    	var monthtobepay = val;



    	var slno = $('input[name="optrcode"]:checked').attr("data-id");

    	var rqstmonth = $('#rqstmonth'+slno).val();

    	if(monthtobepay > rqstmonth){

    		alert("Number of month can not be exceed than Requested month"); 

    		$('#monthpd'+slno).val('');

    	}

    	else{

    		var permonthcost = parseFloat($('#permonthrate'+slno).val());

    			permonthcost = permonthcost.toFixed(2);



    		var calAmnt = monthtobepay*permonthcost;

    		var	finalAmnt = calAmnt.toFixed(2);



    		$('#amntpd'+slno).val(finalAmnt);

    		$('#nettotamount').val(finalAmnt);

    	}

    }*/



    function setTotMonth(val){

    	var monthtobepay = val;



    	var paidamt = parseFloat($('#paidamt').val());



    	var slno = $('input[name="optrcode"]:checked').attr("data-id");

    	var rqstmonth = $('#rqstmonth'+slno).val();

    	if(monthtobepay > rqstmonth){

    		alert("Number of month can not be exceed than Requested month"); 

    		$('#monthpd'+slno).val('');

    		$('#nettotamount').val('');

    	}

    	else if(monthtobepay!="")

    	{

    		var permonthcost = parseFloat($('#permonthrate'+slno).val());

    			permonthcost = permonthcost.toFixed(2);



    		var calAmnt = monthtobepay*permonthcost;

    		var	finalAmnt = calAmnt.toFixed(2);



    		$('#amntpd'+slno).val(finalAmnt);



    		if(parseFloat($('#amntpd'+slno).val()) > paidamt){

    			alert("Amount can not be exceed than Approved Amount"); 

    			$('#monthpd'+slno).val('');

    			$('#amntpd'+slno).val('');

    			$('#nettotamount').val('');

    		}

    		else{

    			$('#amntpd'+slno).val(finalAmnt);

    			$('#nettotamount').val(finalAmnt);

    		}

    	}

    	else{

    		var permonthcost = parseFloat($('#permonthrate'+slno).val());

    			permonthcost = permonthcost.toFixed(2);



    		var calAmnt = monthtobepay*permonthcost;

    		var	finalAmnt = calAmnt.toFixed(2);



    		$('#amntpd'+slno).val(finalAmnt);

    		$('#nettotamount').val(finalAmnt);

    	}

    }

</script>

