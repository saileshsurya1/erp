<?php
//======================================================================================
# Module Name: Resco Module
# Page Name: dbFunctions.php
# About Page: This page is used for DB and Ledger Functions.
# Creation By: Puja verma
# Creation Date: 2023-03-12
# Modification By: Puja verma
# Modification Date: 2023-06-09
# Linked Page(s): unt_bilvalu_dtls.php,unit_wise_report.php, unit_wise_reportfiltr.php, excelexport.php, pdfdownload.php etc
# Database Tables: resco_opening_balance, resco_bill_unitvalu_invice, resco_unitbill, prj_project, prj_organisation, fin_customers, adjustment_entry, adjustment_entry_details,fin_payment_entry, fin_payment_entry_collection, fin_banking_imports, fin_payment_entry_others,  etc
//======================================================================================

ob_start();
//require_once 'encryptfile.php'; 
//error_reporting(E_ALL);
//ini_set('display_errors', 1);	//Do not show error messages if set to 0
error_reporting(0);//Supress error messages
date_default_timezone_set("Asia/Kolkata");

//==========enc==========
	$enc_ciphering = "AES-128-CTR";
	$enc_options = 0;
	$enc_iv = '36807291011121';
	$enc_key = "qTRyshkFighvZodks";
//==========enc==========

class Dbfunctions
{
	public $mysqli;
	public function __construct($con) {
		//=======local========
		// $localhost = 'localhost';
		// $root = 'root';
		// $password = '';
		// $dbname = 'erp';			
		//=======local========
		//$this->mysqli = new mysqli($localhost,$root,$password,$dbname) or die(mysqli_error());

		$this->mysqli = $con; 
	}
	//Select Records from database
	public function  getRecordsfromDatabase($fields,$table,$where='',$orderby='',$limit=''){
		if($where != '') $where = " WHERE $where";
		if($orderby != '') $orderby = " ORDER BY $orderby";
		if($limit != '') $limit = " LIMIT $limit";
		$recordSet = $this->mysqli->query("SELECT $fields FROM $table" . $where . $orderby . $limit);
		if (!$recordSet)return "Record Set Error";
		else return $recordSet;
	}
	public function noofRecordcheck($fields,$table,$where='',$limit=''){
		if($where != '') $where = " WHERE $where";
		if($limit != '') $limit = " LIMIT $limit";
		$sql="SELECT $fields FROM $table ". $where." ".$limit ;
		$result=$this->mysqli->query($sql);
		if ($result->num_rows>0)return $result->num_rows;
		else return false;
	}

	public function addRecordtoDatabase($post,$tablename){
		$fields = $this->buildFields($post, ", "); // take the post array and break it into a string.
		$insertid=$this->insertrecords($tablename,$fields);
		if($insertid)return $insertid;
		else return false;
	}

	public function buildFields($post, $sep=" "){  
		$i = 0 ;
		$fields = "";
		foreach($post as $key => $value){
			if($i == 0)$fields .= "$key='$value'";
			else $fields .= $sep . "$key='$value'";
			$i++;
		}
		return $fields; // Return the string, $fields.
	}

	public function insertrecords($table, $fields, $where=''){
		if($where != '') $where = " WHERE $where";
		$query = $this->mysqli->query( "INSERT INTO $table SET $fields" . $where );
		if($query){
			return $this->mysqli->insert_id;
		}else return false;
	}
	
	public function updaterecord($post,$table,$where=''){
		$fields = $this->buildFields($post, ", ");
		if($where != '') $where = " WHERE $where";
		$query = $this->mysqli->query( "UPDATE $table SET $fields" . $where );
		if($query)return true;
		else return false;
	}
	public function deleterecords($table,$where){
		$query = $this->mysqli->query("DELETE FROM " . $table ." WHERE " . $where);
		if($query)return true;
		else return false;		
	}
	public function selectrecords($fields,$table,$where='',$orderby='',$limit=''){
		if($where != '') $where = " WHERE $where";
		if($orderby != '') $orderby = " ORDER BY $orderby";
		if($limit != '') $limit = " LIMIT $limit";
		$qry ="SELECT $fields FROM $table" . $where . $orderby . $limit ;
		$recordSet= $this->mysqli->query($qry) or die(mysqli_connect_errno()."Data cannot be fetched");
		return $recordSet;
	}
	public function getRecordById($field,$table,$where){
		$rset = $this->selectrecords($field,$table,$where);
		return $rset;
	}
	public function shownamefromidAlt($fieldname,$table,$where){
		$qry = " SELECT $fieldname FROM $table WHERE $where ";
		$result = $this->mysqli->query($qry);
		if($result->num_rows > 0){
			while($row = $result->fetch_assoc()){
				$fieldname = $row[$fieldname];
			}
			return $fieldname;
		}
	}
    /////////////////////////////////////////////////////////////////////////////////////////////
	public function getEPCstatement($from_date,$to_date,$orgns,$cust_id)
	{
		$from_date=date("Y-m-d",strtotime($from_date));
		$to_date=date("Y-m-d",strtotime($to_date));
		$fromdate=date("d-m-Y",strtotime($from_date));
		$todate=date("d-m-Y",strtotime($to_date));
		//$organisation=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
		//$companynm=$this->shownamefromidAlt("companynm","fin_customers","id=$cust_id");
		$companynm=$this->shownamefromidAlt("unitname","resco_unitbill","id=$cust_id");
        //echo $cust_id;
		if($orgns=='1000'){

			//$orgnname="All";
			$orgstmt1="";
			$orgstmt2="";
			$orgstmt5="";
		    $orgstmt6="";
			$opnbalamt=$this->shownamefromidAlt("SUM(opnbalamt)","resco_opening_balance","seltypname=$cust_id AND opnbalfor=12 AND opnbal_date<'$from_date'");
			$organisation="All";
			//echo"<br>opnbalamt=".$opnbalamt;
		}else{

			$orgstmt1=" AND org.id='$orgns' "; 
		    $orgstmt2=" AND a.orgnsn='$orgns' ";
		    $orgstmt5="AND a.orgnsn_name=$orgns";
		    $orgstmt6="AND a.org_id=$orgns";
			$opnbalamt=$this->shownamefromidAlt("opnbalamt","resco_opening_balance","seltypname=$cust_id AND opnbalfor=12 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
			$organisation=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
		}
        //echo"<br>companynm=".$companynm;  
          
        //echo"<br>cust_id=".$cust_id;  
		//$opnbalamt=$this->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$cust_id AND opnbalfor=12 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
		if($opnbalamt=="")$opnbalamt=0;
		$opening_balamnt=$opnbalamt;
		$ledgrres=$this->mysqli->query("SELECT * FROM (
				(SELECT 12 AS usertype, 1 AS type, a.id, a.bil_invicnumbr AS invoice_no, NULL AS cr, a.total_value_amnt AS dr, a.bill_dat AS createddate, NULL AS invtype, NULL AS particulars FROM resco_bill_unitvalu_invice a 
					LEFT JOIN `resco_unitbill` b ON a.grupbmsid=b.id 
					LEFT JOIN `prj_project` prj ON (a.p_id=prj.id AND prj.ptype='RESCO') 
					LEFT JOIN `prj_organisation` org ON prj.ptype_org=org.id 
					LEFT JOIN `fin_customers` d ON d.id=a.client_id WHERE a.apval_status='1' $orgstmt1 AND b.id=$cust_id)
				UNION ALL

				(SELECT 12 AS usertype, 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ AS invtype, b.nm AS particulars FROM adjustment_entry a 
                RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id
                LEFT JOIN resco_unitbill d ON b.unit=d.id
                LEFT JOIN fin_customers f ON b.nm=f.id  
                WHERE a.status=1 $orgstmt6 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=12 AND dc_typ=1 AND trans_for=2 AND unit='$cust_id'))
                UNION ALL
                (SELECT 12 AS usertype, 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ AS invtype, b.nm AS particulars FROM adjustment_entry a 
                RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id
                LEFT JOIN resco_unitbill d ON b.unit=d.id
                LEFT JOIN `fin_customers` f ON b.nm=f.id 
                WHERE a.status=1 $orgstmt6 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=12 AND dc_typ=2 AND trans_for=2 AND unit='$cust_id'))

                UNION ALL
                
			    (SELECT 12 AS usertype, 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN resco_unitbill d ON d.id='$cust_id' LEFT JOIN resco_bill_unitvalu_invice e ON (b.clientnm=e.client_id AND b.unit_nmid=e.grupbmsid) WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnsc_type='Credit' AND b.unit_nmid='$cust_id' AND b.debtor_typ='12' AND b.transaction_for='RESCO'GROUP BY a.pmt_no)
			    UNION ALL
			    (SELECT 12 AS usertype, 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN resco_unitbill d ON d.id='$cust_id' LEFT JOIN resco_bill_unitvalu_invice e ON (b.clientnm=e.client_id AND b.unit_nmid=e.grupbmsid) WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnsc_type='Debit' AND b.unit_nmid='$cust_id' AND b.debtor_typ='12' AND b.transaction_for='RESCO' GROUP BY a.pmt_no)
	    	    UNION ALL
	    	    (SELECT 12 AS usertype, 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN resco_unitbill d ON d.id='$cust_id' LEFT JOIN resco_bill_unitvalu_invice e ON (b.particlr=e.client_id AND b.unitnm_id=e.grupbmsid) WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.unitnm_id='$cust_id' AND b.othrhd=12 AND b.transctn_for_othr='RESCO'GROUP BY a.pmt_no)
	        	UNION ALL
	    	    (SELECT 12 AS usertype, 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN resco_unitbill d ON d.id='$cust_id' LEFT JOIN resco_bill_unitvalu_invice e ON (b.particlr=e.client_id AND b.unitnm_id=e.grupbmsid) WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.unitnm_id='$cust_id' AND b.othrhd=12 AND b.transctn_for_othr='RESCO' GROUP BY a.pmt_no)
		    	UNION ALL
		    	(SELECT 12 AS usertype, 7 AS type, a.id, 'Opening Balance' AS invoice_no,
		    		CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,
		    		CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr,
		    		a.opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM resco_opening_balance a WHERE a.status='1' $orgstmt2 AND a.opnbalfor=12 AND a.seltypname=$cust_id AND a.opnbal_date>='$from_date' )
				) results
				ORDER BY createddate ASC");
	
		while($ledgrrec=$ledgrres->fetch_assoc()){
			
			$ledg=$ledgrrec;
			$adjid=$ledg['id'];
			$aeinvtyp=$ledg['invtype'];
			$aesupid=$ledg['particulars'];
			//========for Adjustment entry========
			if($ledg['type']==5){
				if($ledg['dr']!=NULL){
					$dbcnt=$this->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=1");
					if($dbcnt>1){
						//$ledg['dr']=$this->shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=12 AND nm=$cust_id");
						$ledg['dr']=$this->shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=12 AND trans_for=2 AND unit=$cust_id");
					}
				}
				else if($ledg['cr']!=NULL){
					$cdcnt=$this->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=2");
					if($cdcnt>1){
						$ledg['cr']=$this->shownamefromidAlt("crdt","adjustment_entry_details","adj_id=$adjid AND dc_typ=2 AND inv_typ=12 AND trans_for=2 AND unit=$cust_id");
					}
				}

				//particulars
				
				$subtypeqry=$this->getRecordsfromDatabase("subtypenm,lnkwith,col_nm","fin_grouping_subtype","id=$aeinvtyp","","");
				while($subtyperec=$subtypeqry->fetch_assoc()){
					$subtypenm=$subtyperec['subtypenm'];
					$subtypenm=ucwords(strtolower($subtypenm));
					$lnkwith=$subtyperec['lnkwith'];
					$col_nm=$subtyperec['col_nm'];
				}

				if($col_nm!='' && $lnkwith!=''){
					$supplier_name=$this->shownamefromidAlt($col_nm,$lnkwith,"id=$aesupid");
					$supplier_name=ucwords(strtolower($supplier_name));
				}else{
					$supplier_name='';
				}
				$ledg['particular_name']=$supplier_name;
			}
			else if($ledg['type']==6){
				$supplier_name=$this->shownamefromidAlt("accnm","fin_bankaccount","id=$aesupid");
				$ledg['particular_name']=$supplier_name;
			}
			//========for Adjustment entry========
			
			$dr=$ledg['dr'];
			$cr=$ledg['cr'];
			$ledg['bal']=$opening_balamnt+$ledg['cr']-$ledg['dr'];
			$ledg_array[]=$ledg;
			$opening_balamnt=$ledg['bal'];
			unset($ledg);
		}

		$count_ledgarray=count($ledg_array);

		if($count_ledgarray>0){
			$filteredkeys=array();
			$obarray=array();
			foreach($ledg_array as $kk => $la){
				if(strtotime($la['createddate'])>=strtotime($from_date) && strtotime($la['createddate'])<=strtotime($to_date)){
					$filteredkeys[]=$kk;
					$filter_ledg_array[]=$la;
				}
				if(strtotime($la['createddate'])<strtotime($from_date)){
					$obarray[]=$la;
				}
			}

			if(count($obarray)>0){
				$end_obarray=end($obarray);
				$ob=$end_obarray['bal'];
			}else{
				$ob=$opnbalamt;

			}

		}else $ob=$opnbalamt;



		$json['fromdate']=$fromdate;
		$json['todate']=$todate;
		$json['organisation']=$organisation;
		$json['companynm']=$companynm;
		$json['ob']=number_format((float)$ob, 2, '.', '');
		if(isset($filter_ledg_array))$json['filter_ledg_array']=$filter_ledg_array;
		$encodeddata=json_encode($json);
		return $encodeddata;
	}
	public function getEPCstatement1($from_date,$to_date,$orgns,$cust_id)
	{
		$from_date=date("Y-m-d",strtotime($from_date));
		$to_date=date("Y-m-d",strtotime($to_date));
		$fromdate=date("d-m-Y",strtotime($from_date));
		$todate=date("d-m-Y",strtotime($to_date));
		//$organisation=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
		//$companynm=$this->shownamefromidAlt("companynm","fin_customers","id=$cust_id");
		$companynm=$this->shownamefromidAlt("unitname","resco_unitbill","id=$cust_id");
        //echo $cust_id;
		if($orgns=='1000'){

			//$orgnname="All";
			$orgstmt1="";
			$orgstmt2="";
			$orgstmt5="";
		    $orgstmt6="";
			$opnbalamt=$this->shownamefromidAlt("SUM(opnbalamt)","resco_opening_balance","seltypname=$cust_id AND opnbalfor=12 AND opnbal_date<'$from_date'");
			$organisation="All";
			//echo"<br>opnbalamt=".$opnbalamt;
		}else{

			$orgstmt1=" AND org.id='$orgns' "; 
		    $orgstmt2=" AND a.orgnsn='$orgns' ";
		    $orgstmt5="AND a.orgnsn_name=$orgns";
		    $orgstmt6="AND a.org_id=$orgns";
			$opnbalamt=$this->shownamefromidAlt("opnbalamt","resco_opening_balance","seltypname=$cust_id AND opnbalfor=12 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
			$organisation=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
		}
        //echo"<br>companynm=".$companynm;  
          
        //echo"<br>cust_id=".$cust_id;  
		//$opnbalamt=$this->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$cust_id AND opnbalfor=12 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
		if($opnbalamt=="")$opnbalamt=0;
		/*else if($opnbalamt>0)$opnbalamt=-1 * abs($opnbalamt);
		else if($opnbalamt<0)$opnbalamt=abs($opnbalamt);*/
		$opening_balamnt=$opnbalamt;
		$ledgrres=$this->mysqli->query("SELECT * FROM (
				(SELECT 12 AS usertype, 1 AS type, a.id, a.bil_invicnumbr AS invoice_no, NULL AS cr, a.total_value_amnt AS dr, a.bill_dat AS createddate, NULL AS invtype, NULL AS particulars FROM resco_bill_unitvalu_invice a 
					LEFT JOIN `resco_unitbill` b ON a.grupbmsid=b.id 
					LEFT JOIN `prj_project` prj ON (a.p_id=prj.id AND prj.ptype='RESCO') 
					LEFT JOIN `prj_organisation` org ON prj.ptype_org=org.id 
					LEFT JOIN `fin_customers` d ON d.id=a.client_id WHERE a.status='1' AND a.apval_status!='7' $orgstmt1 AND b.id=$cust_id)
				UNION ALL

				(SELECT 12 AS usertype, 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ AS invtype, b.nm AS particulars FROM adjustment_entry a 
                RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id
                LEFT JOIN resco_unitbill d ON b.unit=d.id
                LEFT JOIN fin_customers f ON b.nm=f.id  
                WHERE a.status=1 $orgstmt6 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=12 AND dc_typ=1 AND trans_for=2 AND unit='$cust_id'))
                UNION ALL
                (SELECT 12 AS usertype, 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ AS invtype, b.nm AS particulars FROM adjustment_entry a 
                RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id
                LEFT JOIN resco_unitbill d ON b.unit=d.id
                LEFT JOIN `fin_customers` f ON b.nm=f.id 
                WHERE a.status=1 $orgstmt6 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=12 AND dc_typ=2 AND trans_for=2 AND unit='$cust_id'))

                UNION ALL
                
			    (SELECT 12 AS usertype, 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN resco_unitbill d ON d.id='$cust_id' LEFT JOIN resco_bill_unitvalu_invice e ON (b.clientnm=e.client_id AND b.unit_nmid=e.grupbmsid) WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnsc_type='Credit' AND b.unit_nmid='$cust_id' AND b.debtor_typ='12' AND b.transaction_for='RESCO'GROUP BY a.pmt_no)
			    UNION ALL
			    (SELECT 12 AS usertype, 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN resco_unitbill d ON d.id='$cust_id' LEFT JOIN resco_bill_unitvalu_invice e ON (b.clientnm=e.client_id AND b.unit_nmid=e.grupbmsid) WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnsc_type='Debit' AND b.unit_nmid='$cust_id' AND b.debtor_typ='12' AND b.transaction_for='RESCO' GROUP BY a.pmt_no)
	    	    UNION ALL
	    	    (SELECT 12 AS usertype, 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN resco_unitbill d ON d.id='$cust_id' LEFT JOIN resco_bill_unitvalu_invice e ON (b.particlr=e.client_id AND b.unitnm_id=e.grupbmsid) WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.unitnm_id='$cust_id' AND b.othrhd=12 AND b.transctn_for_othr='RESCO'GROUP BY a.pmt_no)
	        	UNION ALL
	    	    (SELECT 12 AS usertype, 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN resco_unitbill d ON d.id='$cust_id' LEFT JOIN resco_bill_unitvalu_invice e ON (b.particlr=e.client_id AND b.unitnm_id=e.grupbmsid) WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.unitnm_id='$cust_id' AND b.othrhd=12 AND b.transctn_for_othr='RESCO' GROUP BY a.pmt_no)
		    	UNION ALL
		    	(SELECT 12 AS usertype, 7 AS type, a.id, 'Opening Balance' AS invoice_no,
		    		CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,
		    		CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr,
		    		a.opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM resco_opening_balance a WHERE a.status='1' $orgstmt2 AND a.opnbalfor=12 AND a.seltypname=$cust_id AND a.opnbal_date>='$from_date' )
				) results
				ORDER BY createddate ASC");
	
		while($ledgrrec=$ledgrres->fetch_assoc()){
			
			$ledg=$ledgrrec;
			$adjid=$ledg['id'];
			$aeinvtyp=$ledg['invtype'];
			$aesupid=$ledg['particulars'];
			//========for Adjustment entry========
			if($ledg['type']==5){
				if($ledg['dr']!=NULL){
					$dbcnt=$this->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=1");
					if($dbcnt>1){
						//$ledg['dr']=$this->shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=12 AND nm=$cust_id");
						$ledg['dr']=$this->shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=12 AND trans_for=2 AND unit=$cust_id");
					}
				}
				else if($ledg['cr']!=NULL){
					$cdcnt=$this->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=2");
					if($cdcnt>1){
						$ledg['cr']=$this->shownamefromidAlt("crdt","adjustment_entry_details","adj_id=$adjid AND dc_typ=2 AND inv_typ=12 AND trans_for=2 AND unit=$cust_id");
					}
				}

				//particulars
				
				$subtypeqry=$this->getRecordsfromDatabase("subtypenm,lnkwith,col_nm","fin_grouping_subtype","id=$aeinvtyp","","");
				while($subtyperec=$subtypeqry->fetch_assoc()){
					$subtypenm=$subtyperec['subtypenm'];
					$subtypenm=ucwords(strtolower($subtypenm));
					$lnkwith=$subtyperec['lnkwith'];
					$col_nm=$subtyperec['col_nm'];
				}

				if($col_nm!='' && $lnkwith!=''){
					$supplier_name=$this->shownamefromidAlt($col_nm,$lnkwith,"id=$aesupid");
					$supplier_name=ucwords(strtolower($supplier_name));
				}else{
					$supplier_name='';
				}
				$ledg['particular_name']=$supplier_name;
			}
			else if($ledg['type']==6){
				$supplier_name=$this->shownamefromidAlt("accnm","fin_bankaccount","id=$aesupid");
				$ledg['particular_name']=$supplier_name;
			}
			//========for Adjustment entry========
			
			$dr=$ledg['dr'];
			$cr=$ledg['cr'];
			$ledg['bal']=$opening_balamnt+$ledg['cr']-$ledg['dr'];
			$ledg_array[]=$ledg;
			$opening_balamnt=$ledg['bal'];
			unset($ledg);
		}

		$count_ledgarray=count($ledg_array);

		if($count_ledgarray>0){
			$filteredkeys=array();
			$obarray=array();
			foreach($ledg_array as $kk => $la){
				if(strtotime($la['createddate'])>=strtotime($from_date) && strtotime($la['createddate'])<=strtotime($to_date)){
					$filteredkeys[]=$kk;
					$filter_ledg_array[]=$la;
				}
				if(strtotime($la['createddate'])<strtotime($from_date)){
					$obarray[]=$la;
				}
			}

			if(count($obarray)>0){
				$end_obarray=end($obarray);
				$ob=$end_obarray['bal'];
			}else{
				$ob=$opnbalamt;

			}

		}else $ob=$opnbalamt;

        //if($ob>0)$ob=-1 * abs($ob);
        if($ob>0)$ob=abs($ob);
        else if($ob<0)$ob=abs($ob);

		$json['fromdate']=$fromdate;
		$json['todate']=$todate;
		$json['organisation']=$organisation;
		$json['companynm']=$companynm;
		$json['ob']=number_format((float)$ob, 2, '.', '');
		if(isset($filter_ledg_array))$json['filter_ledg_array']=$filter_ledg_array;
		$encodeddata=json_encode($json);
		return $encodeddata;
	}
    //////////////////////////////////////////////////////////////////////////////////////////////
    
}
        ///*********convert no. to words**************///
        function AmountInWords($amount)
        {
            $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;
            // Check if there is any number after decimal
            $amt_hundred = null;
            $count_length = strlen($num);
            $x = 0;
            $string = array();
            $change_words = array(0 => '', 1 => 'One', 2 => 'Two',
             3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',
             7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
             10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
             13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
             16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
             19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
             40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
             70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety');
            $here_digits = array('', 'Hundred','Thousand','Lakh', 'Crore');
            while( $x < $count_length ) 
            {
	            $get_divider = ($x == 2) ? 10 : 100;
	            $amount = floor($num % $get_divider);
	            $num = floor($num / $get_divider);
	            $x += $get_divider == 10 ? 1 : 2;
	            if ($amount) 
	            {
	              $add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;
	              $amt_hundred = ($counter == 1 && $string[0]) ? '  ' : null;
	              $string [] = ($amount < 21) ? $change_words[$amount].' '. $here_digits[$counter]. $add_plural.' 
	               '.$amt_hundred:$change_words[floor($amount / 10) * 10].' '.$change_words[$amount % 10]. ' 
	               '.$here_digits[$counter].$add_plural.' '.$amt_hundred;
	            }
	            else $string[] = null;
            }
	        $implode_to_Rupees = implode('', array_reverse($string));
	        $get_paise = ($amount_after_decimal > 0) ? "And " . ($change_words[$amount_after_decimal / 10] . " 
	           " . $change_words[$amount_after_decimal % 10]) . ' Paise' : '';
	        return ($implode_to_Rupees ? $implode_to_Rupees . 'Rupees ' : '') . $get_paise;
        }
        ///*********convert no. to words**************///
?>		
		
		


