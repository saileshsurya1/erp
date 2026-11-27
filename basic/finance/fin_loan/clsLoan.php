<?php
ob_start();
class clsLoan{

	public $conn;

	public function __construct($con){
		$this->conn = $con;
	}

	public function getOrganisationName($orgid){
		try{
			$sql = "SELECT organisation FROM prj_organisation WHERE status='1' AND id='$orgid'";
			$result = mysqli_query($this->conn, $sql);

			if($result->num_rows > 0){
				$data = mysqli_fetch_object($result);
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

	public function getBankName($bankid){
		try{
			$sql = "SELECT bankname FROM fin_bankname WHERE status='1' AND id='$bankid'";
			$result = mysqli_query($this->conn, $sql);

			if($result->num_rows > 0){
				$data = mysqli_fetch_object($result);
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

	public function getNBFCName($nbfcid){
		try{
			$sql = "SELECT nbfcname FROM fin_nbfc WHERE status='1' AND id='$nbfcid'";
			$result = mysqli_query($this->conn, $sql);

			if($result->num_rows > 0){
				$data = mysqli_fetch_object($result);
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

	public function getEMIPayBankName($emibankid){
		try{
			$sql = "SELECT id, bnkname, branch, accnum FROM fin_bank WHERE id='$emibankid'";
			$result = mysqli_query($this->conn, $sql);
			if($result->num_rows > 0){
				while($data = mysqli_fetch_object($result)){
					$bankid = $data->id;
					$bankname = $data->bnkname;
					$branchname = $data->branch;
					$accntnum = $data->accnum;
					$bankDetails = $bankname.'-'.$branchname.'-'.$accntnum;
				}
				return $bankDetails;
			}
			else{
				return false;
			}
		}
		catch(Exception $ex){
			echo $ex->getMessage();
		}
	}

	public function totalRows(){
		try{
			$sql = "SELECT * FROM fin_loan_master";
			if($result = mysqli_query($this->conn, $sql)){
  				$rowcount = mysqli_num_rows($result);
			}
			if($rowcount > 0){
				return $rowcount;
			}
			else{
				$rowcount = 0;
				return $rowcount;
			}
		}
		catch(Exception $ex){
			echo $ex->getMessage();
		}
	}
    
    public function fetchAllDatas($sts){
		try{
			// $mainsql = "SELECT 
			// flm.id AS id, flm.reffno AS reffno, po.organisation AS orgid, flm.loan_category AS loan_category, flm.loan_type AS loan_type,
			// flm.inst_type AS inst_type, flm.bankname AS bankname, flm.nbfcname AS nbfcname, flm.loan_accntno AS loan_accntno, flm.rcvamnt AS rcvamnt, flm.sancdate AS sancdate, flm.approvalstatus AS approvalstatus, flm.userid AS userid,
			// fled.tenure AS tenure, fled.emi_type AS emi_type, fled.emi_startdate AS emi_startdate, fled.emi_enddate AS emi_enddate, flm.approvalstatus AS approvalstatus, p.pname AS prj, sp.spname AS subprj
			// FROM fin_loan_master flm, prj_organisation po, fin_loan_emi_details fled , prj_project p, prj_subproject sp WHERE flm.orgid=po.id AND flm.reffno=fled.flmreffno AND p.id = flm.prj_id AND sp.id = flm.subprj_id";
			$mainsql = "SELECT flm.id, flm.reffno, po.organisation AS orgid, flm.loan_category, flm.loan_type, flm.inst_type, flm.bankname, flm.nbfcname, flm.loan_accntno, flm.rcvamnt, flm.sancdate, flm.approvalstatus, flm.userid, fled.tenure, fled.emi_type, fled.emi_startdate, fled.emi_enddate, p.pname AS prj, sp.spname AS subprj FROM fin_loan_master AS flm LEFT JOIN prj_organisation AS po ON po.id = flm.orgid LEFT JOIN fin_loan_emi_details AS fled ON fled.flmreffno = flm.reffno LEFT JOIN prj_project AS p ON p.id = flm.prj_id LEFT JOIN prj_subproject AS sp ON sp.id = flm.subprj_id";

			if($sts=='All'){
				$sql = $mainsql." ORDER BY flm.id DESC";
			}

			if($sts=='Pend'){
				$sql = $mainsql." AND flm.approvalstatus='0' ORDER BY flm.id DESC";
			}

			if($sts=='Pass'){
				$sql = $mainsql." AND flm.approvalstatus='1' ORDER BY flm.id DESC";
			}

			if($sts=='Approved'){
				$sql = $mainsql." AND flm.approvalstatus='2' ORDER BY flm.id DESC";
			}

			if($sts=='Cancelled'){
				$sql = $mainsql." AND flm.approvalstatus='3' ORDER BY flm.id DESC";
			}

			if($sts=='Rechecked'){
				$sql = $mainsql." AND flm.approvalstatus='4' ORDER BY flm.id DESC";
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

	public function fetchReffNo($rowid){
		try{
			$sql = "SELECT reffno, loan_category, createdon FROM fin_loan_master WHERE ID='$rowid'";
			$result = $this->conn->query($sql);
			if($result->num_rows > 0){
				$data = mysqli_fetch_object($result);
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

	public function fetchApprvStatus($reffno){
		try{
			$sql = "SELECT approvalstatus FROM fin_loan_master WHERE reffno='$reffno'";
			$result = $this->conn->query($sql);
			if($result->num_rows > 0){
				$data = mysqli_fetch_object($result);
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

	public function insertApprvStatus($reffno, $createdon, $apprvsts, $apprvby, $approveRemark){
		try{
			date_default_timezone_set("Asia/Calcutta");
			$aprvdate = date('Y-m-d H:i:s');
			$sql = "INSERT INTO fin_loan_approval_remarks (flmreffno, createdon, approvaldate, approvalstatus, approvedby, remarks) 
					VALUES('$reffno','$createdon','$aprvdate','$apprvsts','$apprvby','$approveRemark')";
			$inserted = $this->conn->query($sql);
			if($inserted){
				return true;
			}
			else{
				return false;
			}
		}
		catch(Exception $ex){
			echo $ex->getMessage();
		}
	}

	public function updateApprvStatus($reffno, $apprvsts, $apprvby, $loancat){
		try{
			date_default_timezone_set("Asia/Calcutta");
			$aprvdate = date('Y-m-d H:i:s');

			# Approval Status Update for `fin_loan_master` Table
			$sql1 = "UPDATE fin_loan_master SET approvaldate='$aprvdate', approvalstatus='$apprvsts', approvedby='$apprvby' WHERE reffno='$reffno'";

			# Approval Status Update for `fin_loan_emi_details` Table
			$sql2 = "UPDATE fin_loan_emi_details SET approvaldate='$aprvdate', approvalstatus='$apprvsts', approvedby='$apprvby' WHERE flmreffno='$reffno'";

			# Approval Status Update for `fin_loan_approval_details` Table
			$sql3 = "UPDATE fin_loan_approval_details SET approvaldate='$aprvdate', approvalstatus='$apprvsts', approvedby='$apprvby' WHERE flmreffno='$reffno'";
			
			# Approval Status Update for `fin_loan_collateral_details` Table if Loan Category is SECURED
			if($loancat=='SECURED'){
				$sql4 = "UPDATE fin_loan_collateral_details SET approvaldate='$aprvdate', approvalstatus='$apprvsts', approvedby='$apprvby' WHERE flmreffno='$reffno'";
				$this->conn->query($sql4);
			}

			$updated = $this->conn->query($sql1);
			$updated = $this->conn->query($sql2);
			$updated = $this->conn->query($sql3);
			if($updated){
				return true;
			}
			else{
				return false;
			}
		}
		catch(Exception $ex){
			echo $ex->getMessage();
		}
	}

	public function fetchApproveStatus($ReffNo){
		try{
			$sql = "SELECT * FROM fin_loan_approval_remarks WHERE flmreffno='$ReffNo'";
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
				$data = mysqli_fetch_object($result);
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

	/** Santosh
	 * Fetch project records based on organisation configuration.
	 * Mandatory fields: org_id
	 * Returns an array ($projectData)
	 */ 
	public function getProjectRecords($org_id)
	{
		$org_id = mysqli_real_escape_string($this->conn, $org_id);

		if (empty($org_id)) {
			return [];
		}

		$query = mysqli_query($this->conn, "SELECT id, pname FROM `prj_project` WHERE status ='1' AND ptype_org = '$org_id' OR ptype = 'Corporate' ORDER BY pname");

		if (!$query) {
			return [];
		}

		$projectData = [];

		while ($row = mysqli_fetch_assoc($query)) {
			$projectData[] = [
				'id'   => $row['id'],
				'name' => $row['pname']
			];
		}

		return $projectData;
	}

	/** Santosh
	 * Fetch sub-project records based on project configuration.
	 * Mandatory fields: prj_id
	 * Returns an array ($subProjectData)
	 */
	public function getSubprojectRecords($prj_id)
	{
		$prj_id = mysqli_real_escape_string($this->conn, $prj_id);

		if (empty($prj_id)) {
			return false;
		}

		$query = mysqli_query($this->conn, "SELECT id, spname FROM prj_subproject WHERE pid = '$prj_id' AND status = '1' ORDER BY spname ASC");

		if (!$query) {
			return false;
		}

		$subProjectData = [];

		while ($row = mysqli_fetch_assoc($query)) {
			$subProjectData[] = [
				'id'   => $row['id'],
				'name' => $row['spname']
			];
		}

		return $subProjectData;
	}
}
?>