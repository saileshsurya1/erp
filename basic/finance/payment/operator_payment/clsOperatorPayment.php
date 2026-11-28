<?php

ob_start();
// 12-11-2026 start by sailesh
require_once __DIR__ . '/../../individual_Operator_rate/rate_helpers.php';
// 12-11-2026 end by sailesh

class clsOperatorPayment{

	public $conn;

	public function __construct($con){

		$this->conn = $con;

	}

	public function getProjectName($projid){

		try{

			$sql = "SELECT pname FROM prj_project WHERE status='1' AND id='$projid'";

			$result = mysqli_query($this->conn, $sql);



			if($result->num_rows > 0){

				$projdata = mysqli_fetch_object($result);

				$data = $projdata->pname;



				return $data;

			}

			else{

				return false;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}



	public function getSubProjectName($subprojid, $projid){

		try{

			$sql = "SELECT spname FROM prj_subproject WHERE status='1' AND id='$subprojid' AND pid='$projid'";

			$result = mysqli_query($this->conn, $sql);


			if($result->num_rows > 0){

				$subprojdata = mysqli_fetch_object($result);

				$data = $subprojdata->spname;

				return $data;

			}

			else{

				return false;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}



	public function getStateName($stateid){

		try{

			$sql = "SELECT sname FROM prj_state WHERE status='1' AND id='$stateid'";

			$result = mysqli_query($this->conn, $sql);



			if($result->num_rows > 0){

				$statedata = mysqli_fetch_object($result);

				$data = $statedata->sname;

				return $data;

			}

			else{

				return false;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}



	public function getDistrictName($distid, $stateid){

		try{

			$sql = "SELECT distname FROM prj_district WHERE id='$distid' AND sid='$stateid' AND status='1'";

			$result = mysqli_query($this->conn, $sql);

			if($result->num_rows > 0){

				$distdata = mysqli_fetch_object($result);

				$data = $distdata->distname;

				return $data;

			}

			else{

				return false;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}



	public function getBlockName($blkid, $stateid, $distid){

		try{

			$sql = "SELECT blockname FROM prj_block WHERE id='$blkid' AND sid='$stateid' AND did='$distid' AND status='1'";

			$result = $this->conn->query($sql);

			if($result->num_rows > 0){

				$blockdata = mysqli_fetch_object($result);

				$data = $blockdata->blockname;

				return $data;

			}

			else{

				$data = "NA";

				return $data;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}



	public function getPanchayatName($gpid, $stateid, $distid, $blkid){

		try{

			$sql = "SELECT gpname FROM `prj_gpanchayat` WHERE id='$gpid' AND sid='$stateid' AND did='$distid' AND bid='$blkid' AND status='1'";

			$result = $this->conn->query($sql);

			if($result->num_rows > 0){

				$gpdata = mysqli_fetch_object($result);

				$data = $gpdata->gpname;

				return $data;

			}

			else{

				$data = "NA";

				return $data;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}



	public function getVillageName($vlgid, $stateid, $distid, $blkid, $gpid){

		try{

			$sql = "SELECT villagename FROM `prj_village` WHERE id='$vlgid' AND sid='$stateid' AND did='$distid' AND bid='$blkid' AND gid='$gpid' AND status='1'";

			$result = $this->conn->query($sql);

			if($result->num_rows > 0){

				$villagedata = mysqli_fetch_object($result);

				$data = $villagedata->villagename;

				return $data;

			}

			else{

				$data = "NA";

				return $data;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}

	public function getHabitatName($habid, $stateid, $distid, $blkid){
		try{
			//$sql = "SELECT habitatname FROM prj_order_add WHERE id='$habid' AND sid='$stateid' AND did='$distid' AND bid='$blkid' AND status='1'";

			$sql = "SELECT habitatname FROM main_prj_add WHERE id='$habid' AND status='1'";

			//prj_habitat

			$result = $this->conn->query($sql);

			if($result->num_rows > 0){
				$habitatdata = mysqli_fetch_object($result);
				$data = $habitatdata->habitatname;
				return $data;
			}
			else{
				$sql = "SELECT habitatname FROM prj_order_add WHERE id='$habid' AND status='1'";
				$result = $this->conn->query($sql);
				if($result->num_rows > 0){
					$habitatdata = mysqli_fetch_object($result);
					$data = $habitatdata->habitatname;
					return $data;
				}
			}
		}

		catch(Exception $ex){
			echo $ex->getMessage();
		}
	}

    public function fetchAllDatas($sts){

		try{

			/*$mainsql = "SELECT 
						pom.id, pom.operatorid, pom.operatorname, pom.status, pom.approvalstatus, pom.holdstatus, podtls.prjid, podtls.subprjid, podtls.stateid, 
						podtls.distid, podtls.blockid, podtls.habitatid, pom.enteredby
						FROM prj_optr_master pom, prj_optr_prjdetails podtls
						WHERE pom.operatorid=podtls.optrid";*/

			$mainsql = "SELECT 
						pom.id, pom.operatorid, pom.operatorname, pom.status, pom.approvalstatus, pom.holdstatus, podtls.habitatid, pom.enteredby, 
						pj.pname, spj.spname, pjs.id AS stateid, pjs.sname, pjd.id AS distid, pjd.distname, pjb.id AS blockid, pjb.blockname,pom.operatorcontact

						FROM prj_optr_master pom 
						JOIN prj_optr_prjdetails podtls ON pom.operatorid=podtls.optrid
						JOIN prj_project pj ON pj.id=podtls.prjid
						JOIN prj_subproject spj ON spj.id=podtls.subprjid
						JOIN prj_state pjs ON pjs.id=podtls.stateid
						JOIN prj_district pjd ON pjd.id=podtls.distid
						JOIN prj_block pjb ON pjb.id=podtls.blockid";

			if($sts=='All'){
				$sql = $mainsql." ORDER BY pom.createdon DESC";
			}

			if($sts=='Pend'){
				$sql = $mainsql." AND pom.approvalstatus='0' AND pom.holdstatus='0' AND pom.status='1' ORDER BY pom.createdon DESC";
			}

			if($sts=='1'){
				$sql = $mainsql." AND pom.approvalstatus='1' ORDER BY pom.createdon DESC";
			}

			if($sts=='Pass'){
				$sql = $mainsql." AND pom.approvalstatus='1' ORDER BY pom.createdon DESC";
			}

			if($sts=='Approved'){
				$sql = $mainsql." AND pom.approvalstatus='2' AND pom.holdstatus='0' AND pom.status='1' ORDER BY pom.createdon DESC";
			}

			if($sts=='Rechecked'){
				$sql = $mainsql." AND pom.approvalstatus='0' AND pom.holdstatus='1' AND pom.status='1' ORDER BY pom.createdon DESC";
			}

			if($sts=='Cancelled'){
				$sql = $mainsql." AND pom.approvalstatus='3' AND pom.holdstatus='0' AND pom.status='0' ORDER BY pom.createdon DESC";
			}

			$result = $this->conn->query($sql);
			if($result->num_rows > 0){

				$data = array(); 
			    while($arrData = mysqli_fetch_object($result)){
			       $data[] = $arrData; 
			    }

				return $data;
			}

			else{
				return false;
			}
		}

		catch(Exception $ex){
			echo $ex->getMessage();
		}
	}


	public function fetchApprovalStatus($rowid, $optrid){

		try{

			$sql = "SELECT * FROM prj_optr_master WHERE id='$rowid' AND operatorid='$optrid' ORDER BY approvalstatus DESC";

			$result = $this->conn->query($sql);

			if($result->num_rows > 0){

				//$aprvdata = mysqli_fetch_object($result);

				//$data = $aprvdata->approvalstatus;


				$data = array();

				while($arrData = mysqli_fetch_object($result)){

					$data[] = $arrData; 

				}

				return $data;

			}

			else{

				return false;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}


	public function fetchApprovalDetails($optrid){

		try{

			$sql = "SELECT * FROM `prj_optr_approval_details` WHERE `optrid`='$optrid'";

			$result = $this->conn->query($sql);

			if($result->num_rows > 0){

				$data = array(); 

			    while($arrData = mysqli_fetch_object($result)){

			       $data[] = $arrData; 

			    }

				return $data;

			}

			else{

				return false;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}



	public function fetchEmpNameById($empid){

		try{

			$sql = "SELECT fullname FROM mstr_emp WHERE status='1' AND id ='$empid'";

			$result = $this->conn->query($sql);

			if($result->num_rows > 0){

				$empdata = mysqli_fetch_object($result);

				$data = $empdata->fullname;

				

				return $data;

			}

			else{

				return false;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}



	public function fetchOperatorNameById($optrid){

		try{

			$sql = "SELECT operatorname FROM prj_optr_master WHERE status='1' AND operatorid ='$optrid'";

			$result = $this->conn->query($sql);

			if($result->num_rows > 0){

				$optrdata = mysqli_fetch_object($result);

				$data = $optrdata->operatorname;

				

				return $data;

			}

			else{

				return false;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}



	public function fetchOperatorRateApprovalStatus($optrid){

		try{

			$sql = "SELECT approvalstatus, holdstatus FROM `prj_optr_rate_approval_details` WHERE optrid='$optrid' ORDER BY id DESC";

			$result = $this->conn->query($sql);

			if($result->num_rows > 0){

				$aprvdata = mysqli_fetch_object($result);

				$data = $aprvdata->approvalstatus;

				return $data;

			}

			else{

				return false;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}



	public function fetchOperatorApprovalDetails($optrid,$rid){

		try{

			$sql = "SELECT * FROM `prj_optr_rate_approval_details` WHERE `optrid`='$optrid' AND `porid`='$rid'";

			$result = $this->conn->query($sql);

			if($result->num_rows > 0){

				$data = array(); 

			    while($arrData = mysqli_fetch_object($result)){

			       $data[] = $arrData; 

			    }

				return $data;

			}

			else{

				return false;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}

	

	// 11-10-2026 start by sailesh
	
	public function fetchOperatorCostDetails($optrid='', $projid='', $subprojid='', $stateid='', $distid='', $blockid='', $gpid='', $from_date=null, $to_date=null, $optr_master_id=''){
		try{
			if($optrid != '' || $optr_master_id != ''){
				if($optr_master_id != ''){
					$optrCond = "(operatorid='$optrid' OR operatorid='$optr_master_id')";
				}else{
					$optrCond = "(operatorid='$optrid' OR operatorid IN (SELECT id FROM `prj_optr_master` WHERE operatorid='$optrid'))";
				}

				$locCond = "";
				if($stateid != '') $locCond .= " AND stateid='$stateid'";
				if($distid != '')  $locCond .= " AND distid='$distid'";
				if($blockid != '') $locCond .= " AND blockid='$blockid'";
				if($gpid != '')    $locCond .= " AND gpid='$gpid'";

				$indSql = "SELECT optrrate, fromdate, todate FROM `fin_individual_operator_rate` 
				           WHERE $optrCond AND projectid='$projid' AND subprojectid='$subprojid' $locCond 
				           AND aprvstatus='1' AND is_renew='1' 
				           ORDER BY id DESC LIMIT 1";
				$indResult = $this->conn->query($indSql);

				if($indResult && $indResult->num_rows > 0){
					$indData = mysqli_fetch_object($indResult);
					if($from_date !== null || $to_date !== null){
						if($from_date != '' && $to_date != '' && $indData->fromdate != '' && $indData->todate != ''){
							$reqFromTs = strtotime($from_date);
							$reqToTs   = strtotime($to_date);
							$indFromTs = function_exists('parseRateBoundaryTimestamp') ? parseRateBoundaryTimestamp($indData->fromdate, false) : strtotime($indData->fromdate);
							$indToTs   = function_exists('parseRateBoundaryTimestamp') ? parseRateBoundaryTimestamp($indData->todate, true) : strtotime($indData->todate);
							if($reqFromTs !== false && $reqToTs !== false && $indFromTs !== false && $indToTs !== false && $reqFromTs <= $reqToTs && $reqFromTs >= $indFromTs && $reqToTs <= $indToTs){
								$rate = ($indData->optrrate != "" && $indData->optrrate != null && $indData->optrrate > 0) ? $indData->optrrate : "0";
								return ['rate' => $rate, 'source' => 'Individual Operator Rate'];
							}else{
								$sql1 = "SELECT optrrate FROM `prj_optr_rate` 
									WHERE projectid='$projid' AND subprojectid='$subprojid' AND aprvstatus='2'";
								$result1 = $this->conn->query($sql1);
								if($result1 && $result1->num_rows > 0){
									$optrdata = mysqli_fetch_object($result1);
									$optrrate = $optrdata->optrrate;
									$rate = ($optrrate != "" && $optrrate != null && $optrrate > 0) ? $optrrate : "0";
									return ['rate' => $rate, 'source' => 'Project / Subproject Rate'];
								}else{
									return ['rate' => "0", 'source' => 'Project / Subproject Rate'];
								}
							}
						}else{
							return ['rate' => "0", 'source' => 'Project / Subproject Rate'];
						}
					}
					$rate = ($indData->optrrate != "" && $indData->optrrate != null && $indData->optrrate > 0) ? $indData->optrrate : "0";
					return ['rate' => $rate, 'source' => 'Individual Operator Rate'];
				}
			}

			$sql1 = "SELECT optrrate FROM `prj_optr_rate` 
			WHERE projectid='$projid' AND subprojectid='$subprojid' AND aprvstatus='2'";
			$result1 = $this->conn->query($sql1);
			if($result1 && $result1->num_rows > 0){
				$optrdata = mysqli_fetch_object($result1);
				$optrrate = $optrdata->optrrate;
				$rate = ($optrrate != "" && $optrrate != null && $optrrate > 0) ? $optrrate : "0";
				return ['rate' => $rate, 'source' => 'Project / Subproject Rate'];
			}else{
				return ['rate' => "0", 'source' => 'Project / Subproject Rate'];
			}
		}
		catch(Exception $ex){
			return ['rate' => "0", 'source' => 'Project / Subproject Rate'];
		}
	}

	public function fetchOperatorCost($optrid='', $projid='', $subprojid='', $stateid='', $distid='', $blockid='', $gpid='', $from_date=null, $to_date=null, $optr_master_id=''){

		try{
			if($optrid != '' || $optr_master_id != ''){
				if($optr_master_id != ''){
					$optrCond = "(operatorid='$optrid' OR operatorid='$optr_master_id')";
				}else{
					$optrCond = "(operatorid='$optrid' OR operatorid IN (SELECT id FROM `prj_optr_master` WHERE operatorid='$optrid'))";
				}

				$locCond = "";
				if($stateid != '') $locCond .= " AND stateid='$stateid'";
				if($distid != '')  $locCond .= " AND distid='$distid'";
				if($blockid != '') $locCond .= " AND blockid='$blockid'";
				if($gpid != '')    $locCond .= " AND gpid='$gpid'";

				$indSql = "SELECT optrrate, fromdate, todate FROM `fin_individual_operator_rate` 
				           WHERE $optrCond AND projectid='$projid' AND subprojectid='$subprojid' $locCond 
				           AND aprvstatus='1' AND is_renew='1' 
				           ORDER BY id DESC LIMIT 1";
				$indResult = $this->conn->query($indSql);

				if($indResult && $indResult->num_rows > 0){
					$indData = mysqli_fetch_object($indResult);
					if($from_date !== null || $to_date !== null){
						if($from_date != '' && $to_date != '' && $indData->fromdate != '' && $indData->todate != ''){
							$reqFromTs = strtotime($from_date);
							$reqToTs   = strtotime($to_date);
							// 12-11-2026 start by sailesh
							$indFromTs = parseRateBoundaryTimestamp($indData->fromdate, false);
							// 12-11-2026 end by sailesh
							// 12-11-2026 start by sailesh
							$indToTs   = parseRateBoundaryTimestamp($indData->todate, true);
							// 12-11-2026 end by sailesh
							// 12-11-2026 start by sailesh
							if($reqFromTs !== false && $reqToTs !== false && $indFromTs !== false && $indToTs !== false && $reqFromTs <= $reqToTs && $reqFromTs >= $indFromTs && $reqToTs <= $indToTs){
							// 12-11-2026 end by sailesh
								return ($indData->optrrate != "" && $indData->optrrate != null && $indData->optrrate > 0) ? $indData->optrrate : "0";
							}else{
								$sql1 = "SELECT optrrate FROM `prj_optr_rate` 
									WHERE projectid='$projid' AND subprojectid='$subprojid' AND aprvstatus='2'";

									$result1 = $this->conn->query($sql1);

									if($result1 && $result1->num_rows > 0){

										$optrdata = mysqli_fetch_object($result1);

										$optrrate = $optrdata->optrrate;

										if($optrrate!="" || $optrrate!=null || $optrrate > 0){

											$data = $optrrate;

										}else{

											$data = "0";

										}

										return $data;

									}else{
										return "0";
									}
							}
						}else{
							return "0";
						}
					}
					return ($indData->optrrate != "" && $indData->optrrate != null && $indData->optrrate > 0) ? $indData->optrrate : "0";
				}
			}

			$sql1 = "SELECT optrrate FROM `prj_optr_rate` 
			WHERE projectid='$projid' AND subprojectid='$subprojid' AND aprvstatus='2'";

			$result1 = $this->conn->query($sql1);

			if($result1 && $result1->num_rows > 0){

				$optrdata = mysqli_fetch_object($result1);

				$optrrate = $optrdata->optrrate;

				if($optrrate!="" || $optrrate!=null || $optrrate > 0){

					$data = $optrrate;

				}else{

					$data = "0";

				}

				return $data;

			}else{
				return "0";
			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}
	// 11-10-2026 end by sailesh

	

	public function BankNameByOptrId($optrid){

		try{

			$sql = "SELECT bankname FROM prj_optr_bankdetails WHERE optrid ='$optrid'";

			$result = $this->conn->query($sql);

			if($result->num_rows > 0){

				$optrdata = mysqli_fetch_object($result);

				$data = $optrdata->bankname;

				

				return $data;

			}

			else{

				return false;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}

	

	public function BankAccNoByOptrId($optrid){

		try{

			$sql = "SELECT bankaccntno FROM prj_optr_bankdetails WHERE optrid ='$optrid'";

			$result = $this->conn->query($sql);

			if($result->num_rows > 0){

				$optrdata = mysqli_fetch_object($result);

				$data = $optrdata->bankaccntno;

				return $data;

			}

			else{

				return false;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}

	

	public function BankIFSCByOptrId($optrid){

		try{

			$sql = "SELECT bankifsc FROM prj_optr_bankdetails WHERE optrid ='$optrid'";

			$result = $this->conn->query($sql);

			if($result->num_rows > 0){

				$optrdata = mysqli_fetch_object($result);

				$data = $optrdata->bankifsc;

				

				return $data;

			}

			else{

				return false;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}

	

	public function fetchOperatorRqstedMonth($optr_ID, $bankaccntno, $projid, $subprojid){

		try{

			$sql = "SELECT noofmonth, status, is_paid FROM prj_optr_payrqst WHERE operatorid ='$optr_ID' AND optr_acntno='$bankaccntno' AND projectid='$projid' AND subprojectid='$subprojid'";

			$result = $this->conn->query($sql);

			if($result->num_rows > 0){

				$optrdata = mysqli_fetch_object($result);

				$data1 = $optrdata->noofmonth;

				$data2 = $optrdata->status;

				$data3 = $optrdata->is_paid;

				

				$data = $data1."#".$data2."#".$data3;

				

				return $data;

			}

			else{

				return false;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}



	# Calculation of Operator Total Paid Amount

	public function optrTotalPaidAmnt($optrid){

		try{

			$sql = "SELECT SUM(amountpaid) AS totalpaid FROM `fin_payment_entry_operator` WHERE `operatorid`='$optrid' AND `aprovalstate`=1";

			$result = $this->conn->query($sql);

			$resp = mysqli_fetch_object($result);

			$totpaid = $resp->totalpaid;

			if($totpaid > 0){

				$totpaid = $totpaid;

			}

			else{

				$totpaid = 0;

			}

			return $totpaid;

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}


	# Calculation of Operator Total Paid Month

	public function optrTotalPaidMonth($optrid,$optcost){

		try{

			$sql = "SELECT SUM(amountpaid) AS totalpaid FROM `fin_payment_entry_operator` WHERE `operatorid`='$optrid' AND `aprovalstate`=1";

			$result = $this->conn->query($sql);

			$resp = mysqli_fetch_object($result);

			$totpaid = $resp->totalpaid;

			// 11-10-2026 start by sailesh
			if($totpaid > 0 && $optcost > 0){

				$totpaid = $totpaid;

				$paidmonth = ($totpaid / $optcost);

			}
			// 11-10-2026 end by sailesh

			else{

				$totpaid = 0;

				$paidmonth = 0;

			}

			

			return $paidmonth;

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}


	# Calculation of Operator Total UnPaid Month

	public function optrTotalPendingMonth($optrid,$noofmonths,$optcost){

		try{

			$sql = "SELECT SUM(amountpaid) AS totalpaid FROM `fin_payment_entry_operator` WHERE `operatorid`='$optrid' AND `aprovalstate`=1";

			$result = $this->conn->query($sql);

			$resp = mysqli_fetch_object($result);

			$totpaid = $resp->totalpaid;

			if($totpaid > 0){

				$totpaid = $totpaid;

			}

			else{

				$totpaid = 0;

			}



			// 11-10-2026 start by sailesh
			if($optcost > 0){
				$yrlyAmnt = $optcost * $noofmonths;

				$remamnt = ($yrlyAmnt - $totpaid);

				$remmonth = ($remamnt / $optcost);
			}else{
				$remmonth = 0;
			}
			// 11-10-2026 end by sailesh

			return $remmonth;

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}



	# Fetch all Payment Date of an Operator

	public function optrPaymentDate($optrid){

		try{

			$sql = "SELECT `aprvldate` FROM `fin_payment_entry_operator` WHERE operatorid='$optrid' AND aprovalstate='1' ORDER BY aprvldate";

			$result = $this->conn->query($sql);

			if($result->num_rows > 0){

				$data = array(); 

			    while($arrData = mysqli_fetch_assoc($result)){

			       $data[] = $arrData; 

			    }

				return $data;

			}

			else{

				return false;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}

}

?>