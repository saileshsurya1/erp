<?php
// Set response headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// DB connection
include_once '../../../config.php';
$data = json_decode(file_get_contents("php://input"));

// Utility function to fetch a field value based on condition
function shownamefromidAlt($fieldname, $table, $where) {
    global $con;
    $qry = "SELECT $fieldname FROM $table WHERE $where";
    $result = mysqli_query($con, $qry);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row[$fieldname];
    }
    return '';
}

// Initialize response arrays
$response = [];
$response1 = [];

// Input parameters
$orgns = $data->orgns;
$custid = $data->custid;
$fmdate = $data->fdts;
$fdts = date("Y-m-d", strtotime($fmdate));
$todate = $data->tdts;
$tdts = date("Y-m-d", strtotime($todate));

if(isset($custid)){
	if(isset($custid) && $custid!=""){
		$idstmt="AND a.employee_name=$custid";
		$idstmt2="AND a.expense_reasons_subgroup=$custid";
		$idstmt3="AND c.nm=$custid";//2
		$idstmt4="AND b.expns_for=$custid";//2
		$idstmt5="AND b.particlr=$custid";//2
		$idstmt6="AND a.seltypname=$custid";
	}
	else{ 
		$idstmt="";
		$idstmt2="";
		$idstmt3="";
		$idstmt4="";
		$idstmt5="";
		$idstmt6="";
		$idstmt7="";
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
		$orgstmt7="";
		$orgstmt8="";
		$orgstmt9="";
		$orgnname = "All";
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
		$orgnname=shownamefromidAlt("organisation","prj_organisation","id=$orgns");
	}

	//==========details===============
		$ledgrres=mysqli_query($con,"SELECT * FROM (
	    	(SELECT 4 AS usertype, 1 AS type, a.id, a.employee_name AS userid, d.fullname AS username, NULL AS gstin, a.ref_no AS invoice_no, b.amount AS cr, NULL AS dr, b.exp_dt AS createddate 
	    	FROM exp_journal_entry a 
	    	RIGHT JOIN exp_journal_expenditure b ON a.id=b.journal_id
	    	LEFT JOIN mstr_emp d ON d.id=a.employee_name 
	    	WHERE d.status='1' AND a.finl_aprvl='1' $orgstmt6 $idstmt)
	    	UNION ALL
	    	(SELECT 4 AS usertype, 2 AS type, b.id, a.expense_reasons_subgroup, d.fullname AS username, NULL AS gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN mstr_emp d ON d.id=a.expense_reasons_subgroup WHERE d.status='1' AND b.finl_aprvl='1' AND a.expense_reasons=78 $orgstmt2 $idstmt2)
	    	UNION ALL
	    	(SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate FROM adjustment_entry a
	    	LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id 
	    	LEFT JOIN mstr_emp d ON c.nm=d.id  
	    	WHERE a.status=1 $orgstmt1 AND c.dc_typ=1 AND c.inv_typ=78 $idstmt3)
	    	UNION ALL
	    	(SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a 
	    	LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id 
	    	LEFT JOIN mstr_emp d ON c.nm=d.id  
	    	WHERE a.status=1 $orgstmt1 AND c.dc_typ=2 AND c.inv_typ=78 $idstmt3)
	    	UNION ALL
		    (SELECT 4 AS usertype, 6 AS type, a.id, b.expns_for, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.expns_for WHERE a.pay_approval_stat='2' AND d.status='1' $orgstmt5 $idstmt4 AND a.trnscto='Expense' AND a.trnsc_type='Credit')
		    UNION ALL
		    (SELECT 4 AS usertype, 6 AS type, a.id, b.expns_for, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.expns_for WHERE a.pay_approval_stat='2' AND d.status='1' $orgstmt5 $idstmt4 AND a.trnscto='Expense' AND a.trnsc_type='Debit')
	    	UNION ALL
		    (SELECT 4 AS usertype, 6 AS type, a.id, b.particlr, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.particlr WHERE a.pay_approval_stat='2' AND d.status='1' $orgstmt5 $idstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=78)
	    	UNION ALL
		    (SELECT 4 AS usertype, 6 AS type, a.id, b.particlr, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.particlr WHERE a.pay_approval_stat='2' AND d.status='1' $orgstmt5  $idstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=78)
	    	UNION ALL
	    	(SELECT 4 AS usertype, 7 AS type, a.id, a.seltypname, d.fullname AS username, NULL AS gstin, 'Opening Balance' AS invoice_no,
	    		CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,
	    		CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr,
	    		a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN mstr_emp d ON d.id=a.seltypname WHERE a.status='1' AND d.status='1' $orgstmt4 AND a.opnbalfor=78 AND a.opnbal_date>='$fdts' $idstmt6)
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
        $period = $fmdate.' to '.$todate;
        $organisation = $orgnname;
        $sl=0;
        $all_obamnt=0;
        $all_dramnt=0;
        $all_cramnt=0;
        $all_cbamnt=0;
        $hdname="Employee";
        foreach ($finreport as $usrnm => $usrdtl) {
                $usrid=$usrdtl[0]['userid'];
                $sl++;
                $tot_cr=0;
                $tot_db=0;
                if($orgns==1000){
                    $opnbalamt=shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$usrid AND opnbalfor=$usertype AND opnbal_date<'$fdts'");
                }else{
                    $opnbalamt=shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$usrid AND opnbalfor=$usertype AND orgnsn=$orgns AND opnbal_date<'$fdts'");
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
                                $dbcnt=shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=1");
                                if($dbcnt>1){
                                    $ledg['dr']=shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=$usertype AND nm=$usrid");
                                }
                            }
                            else if($ledg['cr']!=NULL){
                                $cdcnt=shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=2");
                                if($cdcnt>1){
                                    $ledg['cr']=shownamefromidAlt("crdt","adjustment_entry_details","adj_id=$adjid AND dc_typ=2 AND inv_typ=$usertype AND nm=$usrid");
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
                $opening_balamnt=number_format((float)$opening_balamnt, 2, '.', '');
                $tot_db=number_format((float)$tot_db, 2, '.', '');
                $tot_cr=number_format((float)$tot_cr, 2, '.', '');
                $closing_balance=number_format((float)$closing_balance, 2, '.', '');
                $list = array("name"=>$usrnm,"head"=>$hdname,"gstin"=>$gstin,"opening_bal"=>$opening_balamnt,"total_debit"=>$tot_db,"total_credit"=>$tot_cr,"closing_bal"=>$closing_balance,"period"=> $period,"organization"=>$organisation);
                array_push($response,$list);
        }
        $response1['status']='success';
        $response1['my_statement']=$response;
    }else{
        $response1['status'] = 'failed';
        $response1['my_statement'] = [];
    }
    // Output JSON
    echo json_encode($response1);
    ?>
    
        