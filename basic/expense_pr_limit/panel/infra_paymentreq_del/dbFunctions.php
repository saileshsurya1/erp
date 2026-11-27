<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: dbFunctions.php
# About Page: This page is used for DB and Ledger Functions.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2021-10-12
# Modification By: Sandeep Kumar Jena
# Modification Date: 2022-01-12
# Linked Page(s): credit_note_list.php, util.php, util2.php, etc
# Database Tables: credit_notes, credit_notes_items, etc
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

	//customer ledger statement.
	public function getLedgerstatement($from_date,$to_date,$orgns,$cust_id){
		// echo"<br>from_date=".$from_date;
		// echo"<br>to_date=".$to_date;
		// echo"<br>orgns=".$orgns;
		// echo"<br>cust_id=".$cust_id;
		$fromdate=date("d-m-Y",strtotime($from_date));
		$todate=date("d-m-Y",strtotime($to_date));
		$organisation=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
		$companynm=$this->shownamefromidAlt("companynm","fin_customers","id=$cust_id");

		$trans_start_date=$this->shownamefromidAlt("a.invoice_date","crmwtp_dispatch_details a RIGHT JOIN crmwtp_po_details c ON a.so_no=c.ref_id"," a.invoice_no!='' AND a.dispatch_status=3 AND a.customer=$cust_id AND c.organisation=$orgns ORDER BY a.invoice_date ASC LIMIT 1");
		if($trans_start_date!=""){
			$opnbalamt=$this->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$cust_id AND opnbalfor=11 AND orgnsn=$orgns AND opnbal_date<'$trans_start_date' AND opnbal_date<'$from_date'");
		}
		else $opnbalamt=$this->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$cust_id AND opnbalfor=11 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
		if($opnbalamt=="")$opnbalamt=0;
		$opening_balamnt=$opnbalamt;
		$ledgrres=$this->mysqli->query("SELECT * FROM (
									    (SELECT 1 AS type, a.id, a.invoice_no, NULL AS cr, a.challan_amount AS dr, a.invoice_date AS createddate, NULL AS invtype, NULL AS particulars FROM crmwtp_dispatch_details a RIGHT JOIN crmwtp_po_details c ON a.so_no=c.ref_id WHERE a.invoice_no!='' AND a.dispatch_status=3 AND a.customer=$cust_id AND c.organisation=$orgns )
									    UNION ALL
									    (SELECT 2 AS type, b.id, b.creditnote_no AS invoice_no, b.total_amt AS cr, NULL AS dr, b.return_date AS createddate, NULL AS invtype, b.dispatch_id AS particulars FROM credit_notes b WHERE b.cust_id=$cust_id AND b.to_org_id=$orgns)
									    UNION ALL
								    	(SELECT 3 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, b.dt AS createddate, NULL AS invtype, b.employee_name AS particulars FROM exp_journal_expenditure a RIGHT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE b.finl_aprvl='1' AND a.expense_reasons=11 AND a.expense_reasons_subgroup=$cust_id GROUP BY a.journal_id)
								    	UNION ALL
								    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.org_id=$orgns AND a.status=1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=11 AND dc_typ=1 AND nm=$cust_id))
								    	UNION ALL
								    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.org_id=$orgns AND a.status=1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=11 AND dc_typ=2 AND nm=$cust_id))
					    			    UNION ALL
					    			    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.orgnsn_name=$orgns AND a.pay_approval_stat='2' AND a.trnsc_type='Credit' AND b.clientnm=$cust_id AND b.debtor_typ='11')
					    			    UNION ALL
					    			    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.orgnsn_name=$orgns AND a.pay_approval_stat='2' AND a.trnsc_type='Debit' AND b.clientnm=$cust_id AND b.debtor_typ='11')
					    	    	    UNION ALL
					    	    	    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.orgnsn_name=$orgns AND a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.particlr=$cust_id AND b.othrhd=11)
					    	        	UNION ALL
					    	    	    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.orgnsn_name=$orgns AND a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.particlr=$cust_id AND b.othrhd=11)
								    	UNION ALL
								    	(SELECT 7 AS type, id, 'Opening Balance' AS invoice_no,
								    		CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr,
								    		CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr,
								    		opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE orgnsn=$orgns AND status='1' AND opnbalfor=11 AND seltypname=$cust_id AND opnbal_date>='$from_date')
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
						$ledg['dr']=$this->shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=11 AND nm=$cust_id");
					}
				}
				else if($ledg['cr']!=NULL){
					$cdcnt=$this->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=2");
					if($cdcnt>1){
						$ledg['cr']=$this->shownamefromidAlt("crdt","adjustment_entry_details","adj_id=$adjid AND dc_typ=2 AND inv_typ=11 AND nm=$cust_id");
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
			//========for Adjustment entry========
			else if($ledg['type']==2){
				$challan_no=$this->shownamefromidAlt("challan_no","crmwtp_dispatch_details","id=$aesupid");
				$ledg['particular_name']=$challan_no;
			}
			else if($ledg['type']==3){
				$supplier_name=$this->shownamefromidAlt("fullname","mstr_emp","id=$aesupid");
				$ledg['particular_name']=$supplier_name;
			}
			else if($ledg['type']==6){
				$supplier_name=$this->shownamefromidAlt("accnm","fin_bankaccount","id=$aesupid");
				$ledg['particular_name']=$supplier_name;
			}
			
			$dr=$ledg['dr'];
			$cr=$ledg['cr'];
			$ledg['bal']=$opening_balamnt+$ledg['cr']-$ledg['dr'];
			$ledg_array[]=$ledg;
			$opening_balamnt=$ledg['bal'];
			unset($ledg);

			// $ledg=$ledgrrec;
			// $dr=$ledg['dr'];
			// $cr=$ledg['cr'];
			// $ledg['bal']=$opening_balamnt+$ledg['cr']-$ledg['dr'];
			// $ledg_array[]=$ledg;
			// $opening_balamnt=$ledg['bal'];
			// unset($ledg);
		}
		$count_ledgarray=count($ledg_array);

		//echo"<br>opening_balamnt=".$opening_balamnt;
		//echo"<br>count_ledgarray=".$count_ledgarray;
		//echo"<pre>";print_r($ledg_array);echo"</pre>";

		if($count_ledgarray>0){
			$filteredkeys=array();
			foreach($ledg_array as $kk => $la){
				if(strtotime($la['createddate'])>=strtotime($from_date) && strtotime($la['createddate'])<=strtotime($to_date)){
					$filteredkeys[]=$kk;
					// if($kk==0){
					// 	if($la['cr']!="")$ob=$la['bal']-$la['cr'];
					// 	else if($la['dr']!="")$ob=$la['bal']+$la['dr'];
					// 	$ob=number_format((float)$ob, 2, '.', '');
					// }
					$filter_ledg_array[]=$la;
				}
			}

			$end_filt_array=end($ledg_array);
			if(strtotime($end_filt_array['createddate'])<strtotime($from_date)){
				//echo"<br>endcreated=".$end_filt_array['createddate'];
				$ob=$end_filt_array['bal'];
			}else if(strtotime($end_filt_array['createddate'])>=strtotime($from_date)){
				if(count($filteredkeys)>0){
					$minfiltrkey=min($filteredkeys);
					if($minfiltrkey>0){
						$ob=$ledg_array[$minfiltrkey-1]['bal'];
					}else $ob=$opnbalamt;
				}else $ob=$opnbalamt;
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

	public function getSupplierLedgerstatement($from_date,$to_date,$orgns,$cust_id){
		$fromdate=date("d-m-Y",strtotime($from_date));
		//echo $from_date;
		$todate=date("d-m-Y",strtotime($to_date));
		$organisation=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
		$companynm=$this->shownamefromidAlt("supplier_name","prj_supplier","id=$cust_id");

		$trans_start_date=$this->shownamefromidAlt("challan_dt","fin_inv_proc_supplier","challan_no!='' AND status=3 AND suplr_id=$cust_id AND org_id=$orgns ORDER BY challan_dt ASC LIMIT 1");
		if($trans_start_date!=""){
			$opnbalamt=$this->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$cust_id AND opnbalfor=1 AND orgnsn=$orgns AND opnbal_date<'$trans_start_date' AND opnbal_date<'$from_date'");
		}
		else $opnbalamt=$this->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$cust_id AND opnbalfor=1 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
		if($opnbalamt=="")$opnbalamt=0;
		$opening_balamnt=$opnbalamt;
		$ledgrres=$this->mysqli->query("SELECT * FROM (
									    	(SELECT 1 AS type, a.id, a.challan_no AS invoice_no, 
									    	CASE WHEN a.is_tcs=1 THEN b.billed_tot 
									    	ELSE SUM(c.totl) 
									    	END AS cr, NULL AS dr, a.challan_dt AS createddate, NULL AS invtype, NULL AS particulars 
									    	FROM fin_inv_proc_supplier a 
									    	RIGHT JOIN fin_inv_proc_supplier_tcs b ON a.id=b.sup_id 
									    	RIGHT JOIN fin_inv_proc_meterial c ON a.id=c.inv_supplier_id 
									    	WHERE a.status=3 AND a.challan_no!='' AND a.org_id=$orgns AND a.suplr_id=$cust_id GROUP BY a.id)
									    UNION ALL
									    (SELECT 2 AS type, b.id, b.did AS invoice_no, NULL AS cr, SUM(c.totalamnt) AS dr, b.ddt AS createddate, NULL AS invtype, b.invno AS particulars FROM debitnote_supplier b RIGHT JOIN debitnote_supplier_list c ON b.id=c.debitnote_id WHERE b.nm=$cust_id AND b.org=$orgns AND b.status=2 GROUP BY c.debitnote_id)
									    UNION ALL
									    (SELECT 3 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, b.dt AS createddate, NULL AS invtype, b.employee_name AS particulars FROM exp_journal_expenditure a RIGHT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE b.finl_aprvl='1' AND a.expense_reasons=1 AND a.expense_reasons_subgroup=$cust_id GROUP BY a.journal_id)
									    UNION ALL
									    (SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.org_id=$orgns AND a.status=1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=1 AND dc_typ=1 AND nm=$cust_id))
									    UNION ALL
									    (SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.org_id=$orgns AND a.status=1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=1 AND dc_typ=2 AND nm=$cust_id))
									    UNION ALL
									    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.orgnsn_name=$orgns AND a.pay_approval_stat='2' AND a.trnsc_type='Credit' AND b.suplrnm=$cust_id)
									    UNION ALL
									    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.orgnsn_name=$orgns AND a.pay_approval_stat='2' AND a.trnsc_type='Debit' AND b.suplrnm=$cust_id)
							    	    UNION ALL
							    	    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.orgnsn_name=$orgns AND a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.particlr=$cust_id AND b.othrhd=1)
							        	UNION ALL
							    	    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.orgnsn_name=$orgns AND a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.particlr=$cust_id AND b.othrhd=1)
								    	UNION ALL
								    	(SELECT 7 AS type, id, 'Opening Balance' AS invoice_no,
								    		CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr,
								    		CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr,
								    		opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE orgnsn=$orgns AND status='1' AND opnbalfor=1 AND seltypname=$cust_id AND opnbal_date>='$from_date')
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
						$ledg['dr']=$this->shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=1 AND nm=$cust_id");
					}
				}
				else if($ledg['cr']!=NULL){
					$cdcnt=$this->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=2");
					if($cdcnt>1){
						$ledg['cr']=$this->shownamefromidAlt("crdt","adjustment_entry_details","adj_id=$adjid AND dc_typ=2 AND inv_typ=1 AND nm=$cust_id");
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
			//========for Adjustment entry========
			else if($ledg['type']==2){
				$challan_no=$this->shownamefromidAlt("challan_no","fin_inv_proc_supplier","id=$aesupid");
				$ledg['particular_name']=$challan_no;
			}
			else if($ledg['type']==3){
				$supplier_name=$this->shownamefromidAlt("fullname","mstr_emp","id=$aesupid");
				$ledg['particular_name']=$supplier_name;
			}
			else if($ledg['type']==6){
				$supplier_name=$this->shownamefromidAlt("accnm","fin_bankaccount","id=$aesupid");
				$ledg['particular_name']=$supplier_name;
			}
			
			$dr=$ledg['dr'];
			$cr=$ledg['cr'];
			$ledg['bal']=$opening_balamnt+$ledg['cr']-$ledg['dr'];
			$ledg_array[]=$ledg;
			$opening_balamnt=$ledg['bal'];
			unset($ledg);
		}
		$count_ledgarray=count($ledg_array);

		//echo"<br>opening_balamnt=".$opening_balamnt;
		//echo"<br>count_ledgarray=".$count_ledgarray;
		//echo'<pre>';print_r($ledg_array);echo"</pre>";

		if($count_ledgarray>0){
			$filteredkeys=array();
			foreach($ledg_array as $kk => $la){
				if(strtotime($la['createddate'])>=strtotime($from_date) && strtotime($la['createddate'])<=strtotime($to_date)){
					$filteredkeys[]=$kk;
					// if($kk==0){
					// 	if($la['cr']!="")$ob=$la['bal']-$la['cr'];
					// 	else if($la['dr']!="")$ob=$la['bal']+$la['dr'];
					// 	$ob=number_format((float)$ob, 2, '.', '');
					// }
					$filter_ledg_array[]=$la;
				}
			}

			$end_filt_array=end($ledg_array);
			if(strtotime($end_filt_array['createddate'])<strtotime($from_date)){
				//echo"<br>endcreated=".$end_filt_array['createddate'];
				$ob=$end_filt_array['bal'];
			}else if(strtotime($end_filt_array['createddate'])>=strtotime($from_date)){
				if(count($filteredkeys)>0){
					$minfiltrkey=min($filteredkeys);
					if($minfiltrkey>0){
						$ob=$ledg_array[$minfiltrkey-1]['bal'];
					}else $ob=$opnbalamt;
				}else $ob=$opnbalamt;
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

	public function getVendorLedgerstatement($from_date,$to_date,$orgns,$cust_id){
		$empid = $_SESSION['ERP_SESS_ID'];
		$fromdate=date("d-m-Y",strtotime($from_date));
		$todate=date("d-m-Y",strtotime($to_date));
		$organisation=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
		$companynm=$this->shownamefromidAlt("vendor_name","prj_vendor","id=$cust_id");

		$trans_start_date=$this->shownamefromidAlt("userdt","fin_voucher","status=3 AND vendornm=$cust_id AND org=$orgns ORDER BY userdt ASC LIMIT 1");
		if($trans_start_date!=""){
			$opnbalamt=$this->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$cust_id AND opnbalfor=2 AND orgnsn=$orgns AND opnbal_date<'$trans_start_date' AND opnbal_date<'$from_date'");
		}
		else $opnbalamt=$this->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$cust_id AND opnbalfor=2 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
		if($opnbalamt=="")$opnbalamt=0;
		$opening_balamnt=$opnbalamt;
		$ledgrres=$this->mysqli->query("SELECT * FROM (
									    	(SELECT 1 AS type, a.id, a.invno AS invoice_no, SUM(b.totl) AS cr, NULL AS dr, a.userdt AS createddate, a.invtype, NULL AS particulars 
									    	FROM fin_voucher a 
									    	RIGHT JOIN fin_voucher_details b ON a.id=b.voucher_id
									    	WHERE a.status=3 AND a.org=$orgns AND a.vendornm=$cust_id GROUP BY a.id)
									    	UNION ALL
									    	(SELECT 2 AS type, b.id, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate, NULL AS invtype, b.inv_id AS particulars FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id WHERE b.user_type=2 AND b.user_id=$cust_id AND b.org_id=$orgns AND b.status=1 GROUP BY c.debitnote_id)
									    	UNION ALL
									    	(SELECT 3 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, b.dt AS createddate, NULL AS invtype, b.employee_name AS particulars FROM exp_journal_expenditure a RIGHT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE b.finl_aprvl='1' AND a.expense_reasons=2 AND a.expense_reasons_subgroup=$cust_id GROUP BY a.journal_id)
									    	UNION ALL
									    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.org_id=$orgns AND a.status=1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=2 AND dc_typ=1 AND nm=$cust_id))
									    	UNION ALL
									    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.org_id=$orgns AND a.status=1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=2 AND dc_typ=2 AND nm=$cust_id))
									    	UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.orgnsn_name=$orgns AND a.pay_approval_stat='2' AND a.trnsc_type='Credit' AND b.vndrnm=$cust_id)
										    UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.orgnsn_name=$orgns AND a.pay_approval_stat='2' AND a.trnsc_type='Debit' AND b.vndrnm=$cust_id)
										    UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.orgnsn_name=$orgns AND a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.particlr=$cust_id AND b.othrhd=2)
									    	UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.orgnsn_name=$orgns AND a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.particlr=$cust_id AND b.othrhd=2)
									    	UNION ALL
									    	(SELECT 7 AS type, id, 'Opening Balance' AS invoice_no,
									    		CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr,
									    		CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr,
									    		opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE orgnsn=$orgns AND status='1' AND opnbalfor=2 AND seltypname=$cust_id AND opnbal_date>='$from_date')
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
						$ledg['dr']=$this->shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=2 AND nm=$cust_id");
					}
				}
				else if($ledg['cr']!=NULL){
					$cdcnt=$this->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=2");
					if($cdcnt>1){
						$ledg['cr']=$this->shownamefromidAlt("crdt","adjustment_entry_details","adj_id=$adjid AND dc_typ=2 AND inv_typ=2 AND nm=$cust_id");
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
			//========for Adjustment entry========
			else if($ledg['type']==2){
				$invno=$this->shownamefromidAlt("invno","fin_voucher","id=$aesupid");
				$ledg['particular_name']=$invno;
			}
			else if($ledg['type']==3){
				$supplier_name=$this->shownamefromidAlt("fullname","mstr_emp","id=$aesupid");
				$ledg['particular_name']=$supplier_name;
			}
			else if($ledg['type']==6){
				$supplier_name=$this->shownamefromidAlt("accnm","fin_bankaccount","id=$aesupid");
				$ledg['particular_name']=$supplier_name;
			}
			
			$dr=$ledg['dr'];
			$cr=$ledg['cr'];
			$ledg['bal']=$opening_balamnt+$ledg['cr']-$ledg['dr'];
			$ledg_array[]=$ledg;
			$opening_balamnt=$ledg['bal'];
			unset($ledg);
		}
		$count_ledgarray=count($ledg_array);

		//echo"<br>opening_balamnt=".$opening_balamnt;
		//echo"<br>count_ledgarray=".$count_ledgarray;
		//echo'<pre>';print_r($ledg_array);echo"</pre>";

		if($count_ledgarray>0){
			$filteredkeys=array();
			foreach($ledg_array as $kk => $la){
				if(strtotime($la['createddate'])>=strtotime($from_date) && strtotime($la['createddate'])<=strtotime($to_date)){
					$filteredkeys[]=$kk;
					$filter_ledg_array[]=$la;
				}
			}

			$end_filt_array=end($ledg_array);
			if(strtotime($end_filt_array['createddate'])<strtotime($from_date)){
				//echo"<br>endcreated=".$end_filt_array['createddate'];
				$ob=$end_filt_array['bal'];
			}else if(strtotime($end_filt_array['createddate'])>=strtotime($from_date)){
				if(count($filteredkeys)>0){
					$minfiltrkey=min($filteredkeys);
					if($minfiltrkey>0){
						$ob=$ledg_array[$minfiltrkey-1]['bal'];
					}else $ob=$opnbalamt;
				}else $ob=$opnbalamt;
			}
		}else $ob=$opnbalamt;

		//========echo 4 error========
			// if($empid==74){
			// 	echo'<br><pre>ledg_array=';print_r($ledg_array);echo"</pre>";
			// 	echo'<br><pre>filter_ledg_array=';print_r($filter_ledg_array);echo"</pre>";
			// }
		//========echo 4 error========

		$json['fromdate']=$fromdate;
		$json['todate']=$todate;
		$json['organisation']=$organisation;
		$json['companynm']=$companynm;
		$json['ob']=number_format((float)$ob, 2, '.', '');
		if(isset($filter_ledg_array))$json['filter_ledg_array']=$filter_ledg_array;
		$encodeddata=json_encode($json);
		return $encodeddata;
	}

	public function getTrnsprtrLedgerstatement($from_date,$to_date,$orgns,$cust_id){
		$fromdate=date("d-m-Y",strtotime($from_date));
		$todate=date("d-m-Y",strtotime($to_date));
		$organisation=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
		$companynm=$this->shownamefromidAlt("transport_name","prj_transport","id=$cust_id");

		$trans_start_date=$this->shownamefromidAlt("userdate","transport_entry","status=3 AND transporter=$cust_id AND org=$orgns ORDER BY userdate ASC LIMIT 1");
		if($trans_start_date!=""){
			$opnbalamt=$this->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$cust_id AND opnbalfor=3 AND orgnsn=$orgns AND opnbal_date<'$trans_start_date' AND opnbal_date<'$from_date'");
		}
		else $opnbalamt=$this->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$cust_id AND opnbalfor=3 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
		if($opnbalamt=="")$opnbalamt=0;
		$opening_balamnt=$opnbalamt;
		$ledgrres=$this->mysqli->query("SELECT * FROM (
									    	(SELECT 1 AS type, a.id, a.invno AS invoice_no, SUM(b.totalamnt) AS cr, NULL AS dr, a.userdate AS createddate, NULL AS invtype, NULL AS particulars 
									    	FROM transport_entry a 
									    	RIGHT JOIN transport_details b ON a.id=b.trans_inv_id
									    	WHERE a.status=3 AND a.org=$orgns AND a.transporter=$cust_id GROUP BY a.id)
									    	UNION ALL
									    	(SELECT 2 AS type, b.id, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate, NULL AS invtype, b.inv_id AS particulars FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id WHERE b.user_type=3 AND b.user_id=$cust_id AND b.org_id=$orgns AND b.status=1 GROUP BY c.debitnote_id)
									    	UNION ALL
									    	(SELECT 3 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, b.dt AS createddate, NULL AS invtype, b.employee_name AS particulars FROM exp_journal_expenditure a RIGHT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE b.finl_aprvl='1' AND a.expense_reasons=3 AND a.expense_reasons_subgroup=$cust_id GROUP BY a.journal_id)
									    	UNION ALL
									    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.org_id=$orgns AND a.status=1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=3 AND dc_typ=1 AND nm=$cust_id))
									    	UNION ALL
									    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.org_id=$orgns AND a.status=1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=3 AND dc_typ=2 AND nm=$cust_id))
									    	UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.orgnsn_name=$orgns AND a.pay_approval_stat='2' AND a.trnsc_type='Credit' AND b.trnsprtrnm=$cust_id)
										    UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.orgnsn_name=$orgns AND a.pay_approval_stat='2' AND a.trnsc_type='Debit' AND b.trnsprtrnm=$cust_id)
										    UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.orgnsn_name=$orgns AND a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.particlr=$cust_id AND b.othrhd=3)
									    	UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.orgnsn_name=$orgns AND a.pay_approval_stat='2' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.particlr=$cust_id AND b.othrhd=3)
									    	UNION ALL
									    	(SELECT 7 AS type, id, 'Opening Balance' AS invoice_no,
									    		CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr,
									    		CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr,
									    		opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE orgnsn=$orgns AND status='1' AND opnbalfor=3 AND seltypname=$cust_id AND opnbal_date>='$from_date')
									) results
									ORDER BY createddate ASC");
		while($ledgrrec=$ledgrres->fetch_assoc()){
			$ledg=$ledgrrec;
			$adjid=$ledg['id'];
			//echo"adjid=".$adjid;
			$aeinvtyp=$ledg['invtype'];
			$aesupid=$ledg['particulars'];
			//========for Adjustment entry========
			if($ledg['type']==5){
				if($ledg['dr']!=NULL){
					$dbcnt=$this->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=1");
					if($dbcnt>1){
						$ledg['dr']=$this->shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=3 AND nm=$cust_id");
					}
				}
				else if($ledg['cr']!=NULL){
					$cdcnt=$this->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=2");
					if($cdcnt>1){
						$ledg['cr']=$this->shownamefromidAlt("crdt","adjustment_entry_details","adj_id=$adjid AND dc_typ=2 AND inv_typ=3 AND nm=$cust_id");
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
			//========for Adjustment entry========
			else if($ledg['type']==2){
				$challan_no=$this->shownamefromidAlt("invno","transport_entry","id=$aesupid");
				$ledg['particular_name']=$challan_no;
			}
			else if($ledg['type']==3){
				$supplier_name=$this->shownamefromidAlt("fullname","mstr_emp","id=$aesupid");
				$ledg['particular_name']=$supplier_name;
			}
			else if($ledg['type']==6){
				$supplier_name=$this->shownamefromidAlt("accnm","fin_bankaccount","id=$aesupid");
				$ledg['particular_name']=$supplier_name;
			}
			
			$dr=$ledg['dr'];
			$cr=$ledg['cr'];
			$ledg['bal']=$opening_balamnt+$ledg['cr']-$ledg['dr'];
			$ledg_array[]=$ledg;
			$opening_balamnt=$ledg['bal'];
			unset($ledg);
		}
		$count_ledgarray=count($ledg_array);

		//echo"<br>opening_balamnt=".$opening_balamnt;
		//echo"<br>count_ledgarray=".$count_ledgarray;
		//echo'<pre>';print_r($ledg_array);echo"</pre>";

		if($count_ledgarray>0){
			$filteredkeys=array();
			foreach($ledg_array as $kk => $la){
				if(strtotime($la['createddate'])>=strtotime($from_date) && strtotime($la['createddate'])<=strtotime($to_date)){
					$filteredkeys[]=$kk;
					$filter_ledg_array[]=$la;
				}
			}

			$end_filt_array=end($ledg_array);
			if(strtotime($end_filt_array['createddate'])<strtotime($from_date)){
				//echo"<br>endcreated=".$end_filt_array['createddate'];
				$ob=$end_filt_array['bal'];
			}else if(strtotime($end_filt_array['createddate'])>=strtotime($from_date)){
				if(count($filteredkeys)>0){
					$minfiltrkey=min($filteredkeys);
					if($minfiltrkey>0){
						$ob=$ledg_array[$minfiltrkey-1]['bal'];
					}else $ob=$opnbalamt;
				}else $ob=$opnbalamt;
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

	public function getEmpLedgerstatement($from_date,$to_date,$orgns,$cust_id){
		$fromdate=date("Y-m-d",strtotime($from_date));
		$fromdate1=date("Y-m-d",strtotime($from_date));
		$todate=date("Y-m-d",strtotime($to_date));
		//$organisation=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
		$companynm=$this->shownamefromidAlt("fullname","mstr_emp","id=$cust_id");

		if($orgns==1000){
			$orgstmt1="";
			$orgstmt2="";
			$orgstmt6="";
			$orgstmt4="";
			$orgstmt5="";
			$opnbalamt=$this->shownamefromidAlt("SUM(opnbalamt) AS opnbalamt","fin_opening_balance","seltypname=$cust_id AND opnbalfor=78 AND opnbal_date<'$from_date'");
			$organisation="All";
		}else{
			$orgstmt1="AND a.org_id=$orgns";
			$orgstmt2="AND a.organisation=$orgns";
			$orgstmt4="AND orgnsn=$orgns";
			$orgstmt5="AND a.orgnsn_name=$orgns";
			$orgstmt6="AND b.organisation=$orgns";
			$opnbalamt=$this->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$cust_id AND opnbalfor=78 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
			$organisation=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
		}

		//$opnbalamt=$this->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$cust_id AND opnbalfor=78 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
		if($opnbalamt=="")$opnbalamt=0;
		$opening_balamnt=$opnbalamt;
		//type= 1:invoice, 2:payment by employee, 5:AE, 6:Payment by bank, 7:OB
		$ledgrres=$this->mysqli->query("SELECT * FROM (
									    	(SELECT 1 AS type, a.id, a.ref_no AS invoice_no, b.amount AS cr, NULL AS dr, b.exp_dt AS createddate, NULL AS invtype, NULL AS particulars 
									    	FROM exp_journal_entry a 
									    	RIGHT JOIN exp_journal_expenditure b ON a.id=b.journal_id
									    	WHERE a.finl_aprvl='1' $orgstmt2 AND a.employee_name=$cust_id)
									    	UNION ALL
									    	(SELECT 2 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate, NULL AS invtype, b.employee_name AS particulars FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE b.finl_aprvl='1' AND a.expense_reasons=78 $orgstmt6 AND a.expense_reasons_subgroup=$cust_id)
									    	UNION ALL
									    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=78 AND dc_typ=1 AND nm=$cust_id))
									    	UNION ALL
									    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=78 AND dc_typ=2 AND nm=$cust_id))
									    	UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Expense' AND a.trnsc_type='Credit' AND b.expns_for=$cust_id)
										    UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Expense' AND a.trnsc_type='Debit' AND b.expns_for=$cust_id)
									    	UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.particlr=$cust_id AND b.othrhd=78)
									    	UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.particlr=$cust_id AND b.othrhd=78)
									    	UNION ALL
									    	(SELECT 7 AS type, id, 'Opening Balance' AS invoice_no,
									    		CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr,
									    		CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr,
									    		opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE status='1' $orgstmt4 AND opnbalfor=78 AND seltypname=$cust_id AND opnbal_date>='$fromdate')
									) results
									ORDER BY createddate ASC");
								
		while($ledgrrec=$ledgrres->fetch_assoc()){
			$ledg=$ledgrrec;
			$adjid=$ledg['id'];
			//echo"adjid=".$adjid;
			$aeinvtyp=$ledg['invtype'];
			$aesupid=$ledg['particulars'];
			//========for Adjustment entry========
			if($ledg['type']==5){
				if($ledg['dr']!=NULL){
					$dbcnt=$this->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=1");
					if($dbcnt>1){
						$ledg['dr']=$this->shownamefromidAlt("SUM(dbt)","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=78 AND nm=$cust_id");
					}
				}
				else if($ledg['cr']!=NULL){
					$cdcnt=$this->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=2");
					if($cdcnt>1){
						$ledg['cr']=$this->shownamefromidAlt("SUM(crdt)","adjustment_entry_details","adj_id=$adjid AND dc_typ=2 AND inv_typ=78 AND nm=$cust_id");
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
			//========for Adjustment entry========
			else if($ledg['type']==2){
				$empname=$this->shownamefromidAlt("fullname","mstr_emp","id=$aesupid");
				$ledg['particular_name']=$empname;
			}
			// else if($ledg['type']==3){
			// 	$supplier_name=$this->shownamefromidAlt("fullname","mstr_emp","id=$aesupid");
			// 	$ledg['particular_name']=$supplier_name;
			// }
			else if($ledg['type']==6){
				$supplier_name=$this->shownamefromidAlt("accnm","fin_bankaccount","id=$aesupid");
				$ledg['particular_name']=$supplier_name;
			}
			
			$dr=$ledg['dr'];
			$cr=$ledg['cr'];
			$ledg['bal']=$opening_balamnt+$ledg['cr']-$ledg['dr'];
			$ledg_array[]=$ledg;
			$opening_balamnt=$ledg['bal'];
			unset($ledg);
		}
		$count_ledgarray=count($ledg_array);

		//echo"<br>opening_balamnt=".$opening_balamnt;
		//echo"<br>count_ledgarray=".$count_ledgarray;
		//echo'<pre>';print_r($ledg_array);echo"</pre>";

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

			/*$end_filt_array=end($ledg_array);
			if(strtotime($end_filt_array['createddate'])<strtotime($from_date)){
				//echo"<br>endcreated=".$end_filt_array['createddate'];
				$ob=$end_filt_array['bal'];
			}else if(strtotime($end_filt_array['createddate'])>=strtotime($from_date)){
				if(count($filteredkeys)>0){
					$minfiltrkey=min($filteredkeys);
					if($minfiltrkey>0){
						$ob=$ledg_array[$minfiltrkey-1]['bal'];
					}else $ob=$opnbalamt;
				}else $ob=$opnbalamt;
			}*/
		}else $ob=$opnbalamt;

		//echo'<pre>';print_r($filter_ledg_array);echo"</pre>";
		//echo'<pre>';print_r($filter_ledg_array);echo"</pre>";

		$json['fromdate']=$fromdate;
		$json['todate']=$todate;
		$json['organisation']=$organisation;
		$json['companynm']=$companynm;
		$json['ob']=number_format((float)$ob, 2, '.', '');
		if(isset($filter_ledg_array))$json['filter_ledg_array']=$filter_ledg_array;
		$encodeddata=json_encode($json);
		return $encodeddata;
	}
}
?>		
		
		


