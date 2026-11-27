<?php

ob_start();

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

	

	public function fetchOperatorCost($optrid,$projid,$subprojid){

		try{

			$sql1 = "SELECT optrrate FROM `prj_optr_rate` 

			WHERE operatorid='$optrid' AND projectid='$projid' AND subprojectid='$subprojid' AND aprvstatus='2'";



			$result1 = $this->conn->query($sql1);

			if($result1->num_rows > 0){

				$optrdata = mysqli_fetch_object($result1);

				$optrrate = $optrdata->optrrate;



				if($optrrate!="" || $optrrate!=null || $optrrate > 0){

					$data = $optrrate;

				}else{

					$data = "0.00";

				}

				return $data;

			}

		}

		catch(Exception $ex){

			echo $ex->getMessage();

		}

	}

	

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

			if($totpaid > 0){

				$totpaid = $totpaid;

				$paidmonth = ($totpaid / $optcost);

			}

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



			$yrlyAmnt = $optcost * $noofmonths;

			$remamnt = ($yrlyAmnt - $totpaid);

			$remmonth = ($remamnt / $optcost);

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