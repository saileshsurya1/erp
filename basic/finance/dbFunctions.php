<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: dbFunctions.php
# About Page: This page is used for DB and Ledger Functions.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2021-10-12
# Modification By: Sreedhar Panigrahi 
# Modification Date: 19-02-2026
# Linked Page(s): This is File is Updated as per live and dev equal is presnet on [19-02-2026]
# Database Tables: 
//======================================================================================
ob_start();
error_reporting(0); //Supress error messages
date_default_timezone_set("Asia/Kolkata");


// ini_set('display_errors', 1);
//  ini_set('display_startup_errors', 1);
//  error_reporting(E_ALL);
 

//==========enc==========
$enc_ciphering = "AES-128-CTR";
$enc_options = 0;
$enc_iv = '36807291011121';
$enc_key = "qTRyshkFighvZodks";
//==========enc==========

class Dbfunctions
{

    public $mysqli;
    public function __construct($con)
    {

        $this->mysqli = $con;
    }
    //Select Records from database
    public function  getRecordsfromDatabase($fields, $table, $where = '', $orderby = '', $limit = '')
    {
        if ($where != '') $where = " WHERE $where";
        if ($orderby != '') $orderby = " ORDER BY $orderby";
        if ($limit != '') $limit = " LIMIT $limit";
        $recordSet = $this->mysqli->query("SELECT $fields FROM $table" . $where . $orderby . $limit);
        if (!$recordSet) return "Record Set Error";
        else return $recordSet;
    }

    public function getSubtypeIds($lnkwith)
    {
        $subtypeIds = [];
        $query = "SELECT id FROM fin_grouping_subtype WHERE lnkwith LIKE '%$lnkwith%'";
        $recordSet = $this->mysqli->query($query);

        if ($recordSet) {
            while ($row = $recordSet->fetch_assoc()) {
                $subtypeIds[] = $row['id'];
            }
        } else {
            return "Query Error";
        }

        return implode(',', $subtypeIds);
    }

    public function noofRecordcheck($fields, $table, $where = '', $limit = '')
    {
        if ($where != '') $where = " WHERE $where";
        if ($limit != '') $limit = " LIMIT $limit";
        $sql = "SELECT $fields FROM $table " . $where . " " . $limit;
        $result = $this->mysqli->query($sql);
        if ($result->num_rows > 0) return $result->num_rows;
        else return false;
    }

    public function addRecordtoDatabase($post, $tablename)
    {
        $fields = $this->buildFields($post, ", "); // take the post array and break it into a string.
        $insertid = $this->insertrecords($tablename, $fields);
        if ($insertid) return $insertid;
        else return false;
    }

    public function buildFields($post, $sep = " ")
    {
        $i = 0;
        $fields = "";
        foreach ($post as $key => $value) {
            if ($i == 0) $fields .= "$key='$value'";
            else $fields .= $sep . "$key='$value'";
            $i++;
        }
        return $fields; // Return the string, $fields.
    }

    public function insertrecords($table, $fields, $where = '')
    {
        if ($where != '') $where = " WHERE $where";
        $query = $this->mysqli->query("INSERT INTO $table SET $fields" . $where);
        if ($query) {
            return $this->mysqli->insert_id;
        } else return false;
    }
    public function AmountInWords($amount)
    {
        $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;
        // Check if there is any number after decimal
        $amt_hundred = null;
        $count_length = strlen($num);
        $x = 0;
        $string = array();
        $change_words = array(
            0 => '',
            1 => 'One',
            2 => 'Two',
            3 => 'Three',
            4 => 'Four',
            5 => 'Five',
            6 => 'Six',
            7 => 'Seven',
            8 => 'Eight',
            9 => 'Nine',
            10 => 'Ten',
            11 => 'Eleven',
            12 => 'Twelve',
            13 => 'Thirteen',
            14 => 'Fourteen',
            15 => 'Fifteen',
            16 => 'Sixteen',
            17 => 'Seventeen',
            18 => 'Eighteen',
            19 => 'Nineteen',
            20 => 'Twenty',
            30 => 'Thirty',
            40 => 'Forty',
            50 => 'Fifty',
            60 => 'Sixty',
            70 => 'Seventy',
            80 => 'Eighty',
            90 => 'Ninety'
        );
        $here_digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
        while ($x < $count_length) {
            $get_divider = ($x == 2) ? 10 : 100;
            $amount = floor($num % $get_divider);
            $num = floor($num / $get_divider);
            $x += $get_divider == 10 ? 1 : 2;
            if ($amount) {
                $add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;
                $amt_hundred = ($counter == 1 && $string[0]) ? ' and ' : null;
                $string[] = ($amount < 21) ? $change_words[$amount] . ' ' . $here_digits[$counter] . $add_plural . ' ' . $amt_hundred : $change_words[floor($amount / 10) * 10] . ' ' . $change_words[$amount % 10] . ' ' . $here_digits[$counter] . $add_plural . ' ' . $amt_hundred;
            } else $string[] = null;
        }
        $implode_to_Rupees = implode('', array_reverse($string));

        // ✅ Fixed paise conversion
        if ($amount_after_decimal > 0) {
            if ($amount_after_decimal < 21) {
                $get_paise = "And " . $change_words[$amount_after_decimal] . ' Paise';
            } else {
                $get_paise = "And " . $change_words[floor($amount_after_decimal / 10) * 10] . ' ' . $change_words[$amount_after_decimal % 10] . ' Paise';
            }
        } else {
            $get_paise = '';
        }

        return ($implode_to_Rupees ? $implode_to_Rupees . 'Rupees ' : '') . $get_paise;
    }

    public function updaterecord($post, $table, $where = '')
    {
        $fields = $this->buildFields($post, ", ");
        if ($where != '') $where = " WHERE $where";
        $query = $this->mysqli->query("UPDATE $table SET $fields" . $where);
        if ($query) return true;
        else return false;
    }
    public function deleterecords($table, $where)
    {
        $query = $this->mysqli->query("DELETE FROM " . $table . " WHERE " . $where);
        if ($query) return true;
        else return false;
    }
    public function selectrecords($fields, $table, $where = '', $orderby = '', $limit = '')
    {
        if ($where != '') $where = " WHERE $where";
        if ($orderby != '') $orderby = " ORDER BY $orderby";
        if ($limit != '') $limit = " LIMIT $limit";
        $qry = "SELECT $fields FROM $table" . $where . $orderby . $limit;
        $recordSet = $this->mysqli->query($qry) or die(mysqli_connect_errno() . "Data cannot be fetched");
        return $recordSet;
    }
    public function getRecordById($field, $table, $where)
    {
        $rset = $this->selectrecords($field, $table, $where);
        return $rset;
    }
    // public function shownamefromidAlt($fieldname, $table, $where)
    // {
    //     $qry = " SELECT $fieldname FROM $table WHERE $where ";
    //     $result = $this->mysqli->query($qry);
    //     if ($result->num_rows > 0) {
    //         while ($row = $result->fetch_assoc()) {
    //             if (($row[$fieldname]) != NULL) {
    //                 $fieldname = $row[$fieldname];
    //             } else {
    //                 $fieldname = '0.00';
    //             }
    //         }
    //         return $fieldname;
    //     }
    // }

    public function shownamefromidAlt($fieldname, $table, $where)
    {
        $qry = " SELECT $fieldname FROM $table WHERE $where ";
        $result = $this->mysqli->query($qry);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // Extract the alias or actual column name from expressions like "SUM(x) AS alias"
            if (stripos($fieldname, ' AS ') !== false) {
                $parts = preg_split('/\s+AS\s+/i', $fieldname);
                $key = trim(end($parts));
            } else {
                $key = $fieldname;
            }
            return isset($row[$key]) ? ($row[$key] ?? '0.00') : '0.00';
        }
        return null;
    }

    //manufacture debtor ledger statement.
    public function getLedgerstatement($from_date, $to_date, $orgns, $cust_id)
    {
        //Manufacture Debtor
        $fromdate = date("d-m-Y", strtotime($from_date));
        $todate = date("d-m-Y", strtotime($to_date));
        $companynm = $this->shownamefromidAlt("companynm", "fin_customers", "id=$cust_id");
        $Debtors = $this->getSubtypeIds('fin_customers');
        if ($orgns == 1000) {
            $orgstmt1 = "";
            $orgstmt2 = "";
            $orgstmt3 = "";
            $orgstmt6 = "";
            $orgstmt4 = "";
            $orgstmt5 = "";
            $orgstmt77 = "";
            $orgstmt66 = "";
            $orgstmt87 = "";
            $orgstmt99 = "";
            $opnbalamt = $this->shownamefromidAlt("SUM(opnbalamt) AS opnbalamt", "fin_opening_balance", "seltypname=$cust_id AND opnbalfor=11 AND opnbal_date<'$from_date'");
            $organisation = "All";
        } else {
            $orgstmt1 = "AND b.to_org_id=$orgns";
            $orgstmt2 = "AND c.organisation=$orgns";
            $orgstmt3 = "AND orgnsn=$orgns";
            $orgstmt4 = "AND a.org_id=$orgns";
            $orgstmt5 = "AND a.orgnsn_name=$orgns";
            $orgstmt6 = "AND b.organisation=$orgns";
            $orgstmt66 = "AND b.org_id= $orgns";
            $orgstmt77 = "AND a.organization_name= $orgns";
            $orgstmt87 = "AND a.organization_name= $orgns";
            $orgstmt99 = " AND x.orgId= '$orgns'";
            $opnbalamt = $this->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$cust_id AND opnbalfor=11 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
            $organisation = $this->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
        }

        //$opnbalamt=$this->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$cust_id AND opnbalfor=11 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
        if ($opnbalamt == "") $opnbalamt = 0;
        $opening_balamnt = $opnbalamt;
        $ledgrres = $this->mysqli->query("SELECT * FROM (
									    (SELECT 1 AS type, a.id, a.invoice_no, NULL AS cr, a.challan_amount AS dr, a.invoice_date AS createddate, NULL AS invtype, 'CRMWTP' AS particulars FROM dd_crmwtp_dispatch_details a RIGHT JOIN dd_crmwtp_po_details c ON a.so_no=c.ref_id WHERE a.invoice_no!='' AND a.dispatch_status='1' AND a.customer=$cust_id $orgstmt2 )

                                        UNION ALL
                                        (SELECT 1 AS type, a.id, a.invoice_no, NULL AS cr, a.challan_amount AS dr, a.invoice_date AS createddate, NULL AS invtype, 'Factory CRMWTP' AS particulars FROM factorycrm_dd_crmwtp_dispatch_details a RIGHT JOIN factorycrm_dd_crmwtp_po_details c ON a.so_no=c.ref_id WHERE a.invoice_no!='' AND a.dispatch_status='1' AND a.customer=$cust_id $orgstmt2 )
                                        
									    UNION ALL
									    (SELECT 2 AS type, b.id, b.creditnote_no AS invoice_no, b.total_amt AS cr, NULL AS dr, b.return_date AS createddate, b.dispatch_id AS invtype, b.cn_type AS particulars FROM credit_notes b WHERE b.cust_id=$cust_id AND b.status='1' $orgstmt1)
                                        
									    UNION ALL
								    	(SELECT 3 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate, b.employee_name AS invtype, 'Journal Expense' AS particulars FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE   b.finl_aprvl='1' AND a.expense_reasons IN($Debtors) $orgstmt6 AND a.expense_reasons_subgroup=$cust_id)
								    	
                                        UNION ALL 
                                        (SELECT 90 AS type, x.id, x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate, 'Debit Payment' AS invtype, x.paymentType  AS particulars FROM `fin_direct_payments` x  WHERE x.paymentLdrHdId IN($Debtors) AND  x.status='1' AND x.paymentType_code IN ('5') AND x.paymentLedgerTo_no='$cust_id'  $orgstmt99 )

                                        UNION ALL
								    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt4 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ IN($Debtors) AND dc_typ=1 AND nm=$cust_id))
								    	
                                        UNION ALL
								    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt4 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ IN($Debtors) AND dc_typ=2 AND nm=$cust_id))
					    			    
                                        UNION ALL
					    			    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, a.bankacc_id AS invtype, 'Bank Payment' AS particulars  FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnsc_type='Credit' AND b.clientnm=$cust_id AND b.debtor_typ IN($Debtors))
					    			    
                                        UNION ALL
					    			    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, a.bankacc_id AS invtype, 'Bank Payment' AS particulars  FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnsc_type='Debit' AND b.clientnm=$cust_id AND b.debtor_typ IN($Debtors))
					    	    	    
                                        UNION ALL
					    	    	    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, a.bankacc_id AS invtype, 'Bank Payment' AS particulars  FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.particlr=$cust_id AND b.othrhd IN($Debtors))
					    	        	
                                        UNION ALL
					    	    	    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, a.bankacc_id AS invtype, 'Bank Payment' AS particulars  FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.particlr=$cust_id AND b.othrhd IN($Debtors))
                                    
                                        UNION ALL
					    	    	    (SELECT 60 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, a.bankacc_id AS invtype, 'Bank Payment' AS particulars  FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt66 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.payment_creditor=$cust_id AND b.head_id  IN($Debtors))
					    	        	
                                        UNION ALL
					    	    	    (SELECT 60 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, a.bankacc_id AS invtype, 'Bank Payment' AS particulars  FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt66 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.payment_creditor=$cust_id AND b.head_id  IN($Debtors))
					    	    	    
                                        UNION ALL
                                        (SELECT 77 AS type, a.id, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate, NULL AS invtype, 'Penalty' AS particulars FROM prj_penalty_dtls a WHERE a.status='1' $orgstmt77 AND a.party_name IN($Debtors) AND a.penalty_hldr_name =$cust_id)
                                        
                                        UNION ALL
                                        (SELECT 87 AS type, f.`id`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate, NULL AS invtype, 'Waveoff' AS particulars FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name IN($Debtors) WHERE f.status='1' $orgstmt87 AND a.penalty_hldr_name =$cust_id )
								    	
                                        UNION ALL
								    	(SELECT 7 AS type, id, 'Opening Balance' AS invoice_no,
								    		CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr,
								    		CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr,
								    		opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE status='1' $orgstmt3 AND opnbalfor IN($Debtors) AND seltypname=$cust_id AND opnbal_date>='$from_date')
									) results
									ORDER BY createddate ASC");
        while ($ledgrrec = $ledgrres->fetch_assoc()) {
            $ledg = $ledgrrec;
            $adjid = $ledg['id'];
            $aeinvtyp = $ledg['invtype'];
            $aesupid = $ledg['particulars'];
            //========for Adjustment entry========
            if ($ledg['type'] == 5) {
                if ($ledg['dr'] != NULL) {
                    $dbcnt = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                    if ($dbcnt > 1) {
                        $ledg['dr'] = $this->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=11 AND nm=$cust_id");
                    }
                } else if ($ledg['cr'] != NULL) {
                    $cdcnt = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                    if ($cdcnt > 1) {
                        $ledg['cr'] = $this->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=11 AND nm=$cust_id");
                    }
                }

                //particulars

                $subtypeqry = $this->getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=$aeinvtyp", "", "");
                while ($subtyperec = $subtypeqry->fetch_assoc()) {
                    $subtypenm = $subtyperec['subtypenm'];
                    $subtypenm = ucwords(strtolower($subtypenm));
                    $lnkwith = $subtyperec['lnkwith'];
                    $col_nm = $subtyperec['col_nm'];
                }

                if ($col_nm != '' && $lnkwith != '') {
                    $supplier_name = $this->shownamefromidAlt($col_nm, $lnkwith, "id=$aesupid");
                    $supplier_name = ucwords(strtolower($supplier_name));
                } else {
                    $supplier_name = '';
                }
                $ledg['particular_name'] = $supplier_name;
            }
            //========for Adjustment entry========
            else if ($ledg['type'] == 2) {
                $challan_no = $this->shownamefromidAlt("challan_no", "dd_crmwtp_dispatch_details", "id=$aeinvtyp");
                $ledg['particular_name'] = $challan_no;
            } else if ($ledg['type'] == 3) {
                $supplier_name = $this->shownamefromidAlt("fullname", "mstr_emp", "id=$aeinvtyp");
                $ledg['particular_name'] = $supplier_name;
            } else if ($ledg['type'] == 6 || $ledg['type'] == 60) {
                $supplier_name = $this->shownamefromidAlt("accnm", "fin_bankaccount", "id=$aeinvtyp");
                $ledg['particular_name'] = $supplier_name;
            }

            $dr = $ledg['dr'];
            $cr = $ledg['cr'];
            $ledg['bal'] = $opening_balamnt + $ledg['cr'] - $ledg['dr'];
            $ledg_array[] = $ledg;
            $opening_balamnt = $ledg['bal'];
            unset($ledg);

            // $ledg=$ledgrrec;
            // $dr=$ledg['dr'];
            // $cr=$ledg['cr'];
            // $ledg['bal']=$opening_balamnt+$ledg['cr']-$ledg['dr'];
            // $ledg_array[]=$ledg;
            // $opening_balamnt=$ledg['bal'];
            // unset($ledg);
        }
        $count_ledgarray = count($ledg_array);

        //echo"<br>opening_balamnt=".$opening_balamnt;
        //echo"<br>count_ledgarray=".$count_ledgarray;
        //echo"<pre>";print_r($ledg_array);echo"</pre>";

        if ($count_ledgarray > 0) {
            $filteredkeys = array();
            $obarray = array();
            foreach ($ledg_array as $kk => $la) {
                if (strtotime($la['createddate']) >= strtotime($from_date) && strtotime($la['createddate']) <= strtotime($to_date)) {
                    $filteredkeys[] = $kk;
                    $filter_ledg_array[] = $la;
                }
                if (strtotime($la['createddate']) < strtotime($from_date)) {
                    $obarray[] = $la;
                }
            }
            if (count($obarray) > 0) {
                $end_obarray = end($obarray);
                $ob = $end_obarray['bal'];
            } else {
                $ob = $opnbalamt;
            }
        } else $ob = $opnbalamt;

        $json['fromdate'] = $fromdate;
        $json['todate'] = $todate;
        $json['organisation'] = $organisation;
        $json['companynm'] = $companynm;
        $json['ob'] = number_format((float)$ob, 2, '.', '');
        if (isset($filter_ledg_array)) $json['filter_ledg_array'] = $filter_ledg_array;
        $encodeddata = json_encode($json);
        return $encodeddata;
    }

    public function getEPCstatement($from_date, $to_date, $orgns, $cust_id)
    {

        $fromdate = date("d-m-Y", strtotime($from_date));
        $todate = date("d-m-Y", strtotime($to_date));
        //$organisation=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
        $companynm = $this->shownamefromidAlt("companynm", "fin_customers", "id=$cust_id");

        if ($orgns == 1000) {
            $orgstmt1 = "";
            $orgstmt2 = "";
            $orgstmt3 = "";
            $orgstmt6 = "";
            $orgstmt4 = "";
            $orgstmt5 = "";
            $orgstmt77 = "";
            $orgstmt66 = "";
            $orgstmt87 = "";
            $orgstmt99 = "";
            $opnbalamt = $this->shownamefromidAlt("SUM(opnbalamt) AS opnbalamt", "fin_opening_balance", "seltypname=$cust_id AND opnbalfor=12 AND opnbal_date<'$from_date'");
            $organisation = "All";
        } else {
            $orgstmt1 = "AND a.org_id=$orgns";
            $orgstmt6 = "AND b.organisation=$orgns";
            $orgstmt2 = "AND c.organisation=$orgns";
            $orgstmt3 = "AND orgnsn=$orgns";
            $orgstmt4 = "AND a.org_id=$orgns";
            $orgstmt5 = "AND a.orgnsn_name=$orgns";
            $orgstmt77 = "AND a.organization_name= $orgns";
            $orgstmt66 = "AND b.org_id=$orgns";
            $orgstmt87 = "AND a.organization_name= $orgns";
            $orgstmt99 = " AND x.orgId= '$orgns'";
            $opnbalamt = $this->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$cust_id AND opnbalfor=12 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
            $organisation = $this->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
        }

        //$opnbalamt=$this->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$cust_id AND opnbalfor=12 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
        if ($opnbalamt == "") $opnbalamt = 0;
        $opening_balamnt = $opnbalamt;

        $ledgrres = $this->mysqli->query("SELECT * FROM (
									    (SELECT 1 AS type, a.id, a.EI_inv_no AS invoice_no, NULL AS cr, a.tot_EI_amnt dr, a.EI_invoice_date AS createddate, 'Bill Print EI' AS invtype, a.billprint_type AS particulars FROM prj_billprint_ei a WHERE a.approve_status='7' AND a.client_id='$cust_id' $orgstmt1)
									    
                                        UNION ALL
								    	(SELECT 3 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate, 'Journal Expense' AS invtype, b.employee_name AS particulars FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE   b.finl_aprvl='1' AND a.expense_reasons=12 $orgstmt6 AND a.expense_reasons_subgroup=$cust_id)
								    	
                                        UNION ALL 
                                        (SELECT 90 AS type,x.id, x.reqNo AS invoice_no, NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate, x.paymentType AS invtype, 'Debit Payment' AS particulars FROM `fin_direct_payments` x  WHERE x.paymentLdrHdId='12' AND  x.status='1' AND x.paymentType_code IN ('5') AND x.paymentLedgerTo_no='$cust_id'  $orgstmt99 )

                                        UNION ALL
								    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ AS invtype, b.nm AS particulars FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt4 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=12 AND dc_typ=1 AND nm=$cust_id))
								    	
                                        UNION ALL
								    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ AS invtype, b.nm AS particulars FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt4 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=12 AND dc_typ=2 AND nm=$cust_id))
					    			    
                                        UNION ALL
					    			    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, 'Bank Payment' AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnsc_type='Credit' AND b.clientnm=$cust_id AND b.debtor_typ='12')
					    			    
                                        UNION ALL
					    			    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, 'Bank Payment' AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnsc_type='Debit' AND b.clientnm=$cust_id AND b.debtor_typ='12')
					    	    	    
                                        UNION ALL
					    	    	    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, 'Bank Payment' AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.particlr=$cust_id AND b.othrhd=12)
					    	        	
                                        UNION ALL
					    	    	    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, 'Bank Payment' AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.particlr=$cust_id AND b.othrhd=12)
                                        
                                        UNION ALL
					    	    	    (SELECT 60 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, 'Bank Payment' AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt66 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.payment_creditor=$cust_id AND b.head_id=12)
					    	        	
                                        UNION ALL
					    	    	    (SELECT 60 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, 'Bank Payment' AS invtype, a.bankacc_id AS particulars FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt66 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.payment_creditor=$cust_id AND b.head_id=12)
								    	
                                        UNION ALL
                                        (SELECT 77 AS type, a.id, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate, 'Penalty' AS invtype, NULL AS particulars FROM prj_penalty_dtls a WHERE a.status='1' $orgstmt77 AND a.party_name=12 AND a.penalty_hldr_name =$cust_id)
                                        
                                        UNION ALL
                                        (SELECT 87 AS type, f.`id`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate, 'Weveoff' AS invtype, NULL AS particulars FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = 12 WHERE f.status='1' $orgstmt87 AND a.penalty_hldr_name =$cust_id )
								    	
                                        UNION ALL
								    	(SELECT 7 AS type, id, 'Opening Balance' AS invoice_no, CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr, CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr, opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE status='1' $orgstmt3 AND opnbalfor=12 AND seltypname=$cust_id AND opnbal_date>='$from_date')
									) results
									ORDER BY createddate ASC");
        while ($ledgrrec = $ledgrres->fetch_assoc()) {

            $ledg = $ledgrrec;
            $adjid = $ledg['id'];
            $aeinvtyp = $ledg['invtype'];
            $aesupid = $ledg['particulars'];
            //========for Adjustment entry========
            if ($ledg['type'] == 5) {
                if ($ledg['dr'] != NULL) {
                    $dbcnt = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                    if ($dbcnt > 1) {
                        $ledg['dr'] = $this->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=12 AND nm=$cust_id");
                    }
                } else if ($ledg['cr'] != NULL) {
                    $cdcnt = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                    if ($cdcnt > 1) {
                        $ledg['cr'] = $this->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=12 AND nm=$cust_id");
                    }
                }

                //particulars

                $subtypeqry = $this->getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=$aeinvtyp", "", "");
                while ($subtyperec = $subtypeqry->fetch_assoc()) {
                    $subtypenm = $subtyperec['subtypenm'];
                    $subtypenm = ucwords(strtolower($subtypenm));
                    $lnkwith = $subtyperec['lnkwith'];
                    $col_nm = $subtyperec['col_nm'];
                }

                if ($col_nm != '' && $lnkwith != '') {
                    $partiCularNm = $this->shownamefromidAlt($col_nm, $lnkwith, "id=$aesupid");
                    $partiCularNm = ucwords(strtolower($partiCularNm));
                } else {
                    $partiCularNm = '';
                }
                $ledg['particular_name'] = $partiCularNm;
            }
            //========for Adjustment entry========
            else if ($ledg['type'] == 3) {
                $partiCularNm = $this->shownamefromidAlt("fullname", "mstr_emp", "id=$aesupid");
                $ledg['particular_name'] = $partiCularNm;
            } else if ($ledg['type'] == 6) {
                $partiCularNm = $this->shownamefromidAlt("accnm", "fin_bankaccount", "id=$aesupid");
                $ledg['particular_name'] = $partiCularNm;
            } else {
                $ledg['particular_name'] = $ledg['invtype'];
            }

            $dr = $ledg['dr'];
            $cr = $ledg['cr'];
            $ledg['bal'] = $opening_balamnt + $ledg['cr'] - $ledg['dr'];
            $ledg_array[] = $ledg;
            $opening_balamnt = $ledg['bal'];
            unset($ledg);
        }

        $count_ledgarray = count($ledg_array);

        //echo"<br>opening_balamnt=".$opening_balamnt;
        //echo"<br>count_ledgarray=".$count_ledgarray;
        //echo"<pre>";print_r($ledg_array);echo"</pre>";

        if ($count_ledgarray > 0) {
            $filteredkeys = array();
            $obarray = array();
            foreach ($ledg_array as $kk => $la) {
                if (strtotime($la['createddate']) >= strtotime($from_date) && strtotime($la['createddate']) <= strtotime($to_date)) {
                    $filteredkeys[] = $kk;
                    $filter_ledg_array[] = $la;
                }
                if (strtotime($la['createddate']) < strtotime($from_date)) {
                    $obarray[] = $la;
                }
            }

            if (count($obarray) > 0) {
                $end_obarray = end($obarray);
                $ob = $end_obarray['bal'];
            } else {
                $ob = $opnbalamt;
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
        } else $ob = $opnbalamt;

        $json['fromdate'] = $fromdate;
        $json['todate'] = $todate;
        $json['organisation'] = $organisation;
        $json['companynm'] = $companynm;
        $json['ob'] = number_format((float)$ob, 2, '.', '');
        if (isset($filter_ledg_array)) $json['filter_ledg_array'] = $filter_ledg_array;
        $encodeddata = json_encode($json);
        return $encodeddata;
    }

    public function getSupplierLedgerstatement($from_date, $to_date, $orgns, $cust_id)
    {

        $from_date = date("Y-m-d", strtotime($from_date));

        $todate = date("Y-m-d", strtotime($to_date));
        if ($orgns == 1000) {
            $organisation = "All";
            $orgstmt = "";
            $orgstmt2 = "";
            $orgstmt3 = "";
            $orgstmt4 = "";
            $orgstmt88 = "";
            $orgstmt55 = "";
            $orgstmt75 = "";
            $orgstmt87 = "";
            $orgstmt211 = "";

            $opnbalamt = $this->shownamefromidAlt("SUM(opnbalamt) AS opnbalamt", "fin_opening_balance", "seltypname=$cust_id AND opnbalfor=1 AND opnbal_date<'$from_date'");
        } else {
            $orgstmt = "AND a.org_id=$orgns";
            $orgstmt2 = "AND b.org_id=$orgns";
            $orgstmt3 = "AND a.orgnsn_name=$orgns";
            $orgstmt4 = "AND orgnsn=$orgns";
            $orgstmt55 = " AND a.orgId= '$orgns'";
            $orgstmt88 = " AND b.organ_id= '$orgns'";
            $orgstmt75 = " AND a.organization_name= '$orgns'";
            $orgstmt87 = " AND a.organization_name= '$orgns'";
            $orgstmt211 = "AND b.organisation=$orgns";

            $organisation = $this->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
            $opnbalamt = $this->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$cust_id AND opnbalfor=1 $orgstmt4 AND opnbal_date<'$from_date'");
        }

        $companynm = $this->shownamefromidAlt("supplier_name", "prj_supplier", "id=$cust_id");
        if ($opnbalamt == "") $opnbalamt = 0;
        $opening_balamnt = $opnbalamt;

        $ledgrres = $this->mysqli->query("SELECT * FROM (
									    (SELECT 1 AS type, a.id, a.challan_no AS invoice_no,   b.actl_tot AS cr,  NULL AS dr, DATE_FORMAT(a.challan_dt, '%Y-%m-%d') AS createddate, NULL AS invtype, NULL AS particulars  FROM fin_inv_proc_supplier a  RIGHT JOIN fin_inv_proc_supplier_tcs b ON a.id=b.sup_id  RIGHT JOIN fin_inv_proc_meterial c ON a.id=c.inv_supplier_id  WHERE a.apv_status='1' AND a.challan_no!='' $orgstmt AND a.suplr_id=$cust_id GROUP BY a.id)
									    
                                        UNION ALL
                                        (SELECT 56 AS type, a.id, a.invNo AS invoice_no,a.totinvoiceAmnt AS cr, NULL AS dr,DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate, 'Short Supply Supplier Invoice' AS invtype, NULL AS particulars FROM fin_inv_proc_supplier_SHMRN a LEFT JOIN prj_supplier d ON (a.suplr_id = d.id) WHERE a.status ='1' $orgstmt AND a.suplr_id=$cust_id)
                                        
                                        UNION ALL
									    (SELECT 2 AS type, b.id, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate, b.dn_type AS invtype, b.inv_id AS particulars FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id WHERE b.user_type=1 AND b.user_id=$cust_id $orgstmt2 AND b.status=1 GROUP BY c.debitnote_id)
									   
                                        UNION ALL
									    (SELECT 3 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate, NULL AS invtype, b.employee_name AS particulars FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE  b.finl_aprvl='1' AND a.expense_reasons=1 $orgstmt211 AND a.expense_reasons_subgroup=$cust_id)

									    UNION ALL
									    (SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=1 AND dc_typ=1 AND nm=$cust_id))
									    
                                        UNION ALL
									    (SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=1 AND dc_typ=2 AND nm=$cust_id))
									    
									   UNION ALL
									    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt3 AND a.trnsc_type='Credit' AND b.debtor_typ='1' AND b.clientnm=$cust_id GROUP BY b.payent_id)
                                        
                                        UNION ALL
									    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt3 AND a.trnsc_type='Debit' AND b.debtor_typ='1' AND b.clientnm=$cust_id GROUP BY b.payent_id)
									    
                                        UNION ALL
									    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt3 AND a.trnsc_type='Credit' AND b.suplrnm=$cust_id GROUP BY b.payent_id)
									    
                                        UNION ALL
									    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt3 AND a.trnsc_type='Debit' AND b.suplrnm=$cust_id GROUP BY b.payent_id)

							    	    UNION ALL
							    	    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt3 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.particlr=$cust_id AND b.othrhd=1)

							        	UNION ALL
							    	    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt3 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.particlr=$cust_id AND b.othrhd=1)

							    	    UNION ALL
							    	    (SELECT 60 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt2 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.payment_creditor=$cust_id AND b.head_id IN ('1'))

                                        UNION ALL
							    	    (SELECT 60 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt2 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.payment_creditor=$cust_id AND b.head_id IN ('1'))
							    	    
							    	    UNION ALL
							    	    (SELECT 30 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt3 AND a.trnscto='Cheque' AND a.trnsc_type='Credit' AND b.purpose='SUPPLY' AND b.chqclient=$cust_id )

                                        UNION ALL
							    	    (SELECT 30 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_chq b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt3 AND a.trnscto='Cheque' AND b.purpose='SUPPLY' AND a.trnsc_type='Debit' AND b.chqclient=$cust_id )

								    	UNION ALL
								    	(SELECT 90 AS type, a.id, a.lcd_uniqueId AS invoice_no,  NULL AS cr,a.totl_amt_discunt AS dr, DATE(a.created_dt) AS createddate, NULL AS invtype, NULL AS particulars FROM `fin_lc_discunt` a WHERE a.aproval_status = '1' AND a.suplr_id = '$cust_id' AND a.partyType ='1' $orgstmt)
								    	
                                        UNION ALL
                                        (SELECT 80 AS type, b.id, b.discount_req_no as invoice_no, NULL AS cr, c.amount AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate, NULL AS invtype, NULL AS particulars FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id INNER JOIN prj_supplier d ON d.id = c.invoice_name WHERE a.status = '1' AND c.invoice_type='1' AND c.invoice_name='$cust_id'  $orgstmt88)
                                        
                                        UNION ALL
	                                    (SELECT  50 AS type, a.id, a.reqNo AS invoice_no, NULL AS cr, a.reqAmount AS dr, DATE_FORMAT(a.createdDt, '%Y-%m-%d') AS createddate, NULL AS invtype, NULL AS particulars FROM fin_direct_payments a WHERE a.paymentLdrHdId='1' AND  a.paymentType_code IN ('2','5') AND a.status='1' AND a.paymentLedgerTo_no = '$cust_id' $orgstmt55 )
                                        
                                        UNION ALL
    	                                (SELECT 75 AS type, a.id, s.supplier_name AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate, 'Penalty' AS invtype, NULL AS particulars FROM prj_penalty_dtls a INNER JOIN `prj_supplier` AS s ON a.`penalty_hldr_name` = s.`id` WHERE a.status='1' AND a.party_name='1' AND a.penalty_hldr_name = '$cust_id' $orgstmt75)
                                        
                                        UNION ALL
		                                (SELECT 87 AS type, f.`id`, s.supplier_name AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate, 'Waveoff' AS invtype, NULL AS particulars FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '1' INNER JOIN `prj_supplier` AS s ON a.`penalty_hldr_name` = s.`id` WHERE f.status='1' AND a.penalty_hldr_name = '$cust_id' $orgstmt87)
                                        
                                        UNION ALL
								    	(SELECT 7 AS type, id, 'Opening Balance' AS invoice_no,
								    		CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr,
								    		CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr,
								    		opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE status='1' $orgstmt4 AND opnbalfor=1 AND seltypname=$cust_id AND opnbal_date>='$from_date')
									) results
									ORDER BY createddate ASC");

        while ($ledgrrec = $ledgrres->fetch_assoc()) {
            $ledg = $ledgrrec;
            $adjid = $ledg['id'];
            $aeinvtyp = $ledg['invtype'];
            $aesupid = $ledg['particulars'];
            //========for Adjustment entry========
            if ($ledg['type'] == 5) {
                if ($ledg['dr'] != NULL) {
                    $dbcnt = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                    if ($dbcnt > 1) {
                        $ledg['dr'] = $this->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=1 AND nm=$cust_id");
                    }
                } else if ($ledg['cr'] != NULL) {
                    $cdcnt = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                    if ($cdcnt > 1) {
                        $ledg['cr'] = $this->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=1 AND nm=$cust_id");
                    }
                }

                //particulars

                $subtypeqry = $this->getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=$aeinvtyp", "", "");
                while ($subtyperec = $subtypeqry->fetch_assoc()) {
                    $subtypenm = $subtyperec['subtypenm'];
                    $subtypenm = ucwords(strtolower($subtypenm));
                    $lnkwith = $subtyperec['lnkwith'];
                    $col_nm = $subtyperec['col_nm'];
                }

                if ($col_nm != '' && $lnkwith != '') {
                    $supplier_name = $this->shownamefromidAlt($col_nm, $lnkwith, "id=$aesupid");
                    $supplier_name = ucwords(strtolower($supplier_name));
                } else {
                    $supplier_name = '';
                }
                $ledg['particular_name'] = $supplier_name;
            }
            //========for Adjustment entry========
            else if ($ledg['type'] == 2) {
                $challan_no = $this->shownamefromidAlt("challan_no", "fin_inv_proc_supplier", "id=$aesupid");
                $ledg['particular_name'] = $challan_no;
            } else if ($ledg['type'] == 3) {
                $supplier_name = $this->shownamefromidAlt("fullname", "mstr_emp", "id=$aesupid");
                $ledg['particular_name'] = $supplier_name;
            } else if ($ledg['type'] == 6) {
                $supplier_name = $this->shownamefromidAlt("accnm", "fin_bankaccount", "id=$aesupid");
                $ledg['particular_name'] = $supplier_name;
            } else if ($ledg['type'] == 75) {
                $ledg['particular_name'] = $ledg['particulars'];
            } else if ($ledg['type'] == 87) {
                $ledg['particular_name'] = $ledg['particulars'];
            }

            $dr = $ledg['dr'];
            $cr = $ledg['cr'];
            $ledg['bal'] = $opening_balamnt + $ledg['cr'] - $ledg['dr'];
            $ledg_array[] = $ledg;
            $opening_balamnt = $ledg['bal'];
            unset($ledg);
        }
        $count_ledgarray = count($ledg_array);

        //echo"<br>opening_balamnt=".$opening_balamnt;
        //echo"<br>count_ledgarray=".$count_ledgarray;
        //echo'<pre>';print_r($ledg_array);echo"</pre>";

        if ($count_ledgarray > 0) {
            $filteredkeys = array();
            $obarray = array();
            foreach ($ledg_array as $kk => $la) {
                if (strtotime($la['createddate']) >= strtotime($from_date) && strtotime($la['createddate']) <= strtotime($to_date)) {
                    $filteredkeys[] = $kk;
                    $filter_ledg_array[] = $la;
                }
                if (strtotime($la['createddate']) < strtotime($from_date)) {
                    $obarray[] = $la;
                }
            }

            if (count($obarray) > 0) {
                $end_obarray = end($obarray);
                $ob = $end_obarray['bal'];
            } else {
                $ob = $opnbalamt;
            }
        } else $ob = $opnbalamt;

        $json['fromdate'] = $from_date;
        $json['todate'] = $todate;
        $json['organisation'] = $organisation;
        $json['companynm'] = $companynm;
        $json['ob'] = number_format((float)$ob, 2, '.', '');
        if (isset($filter_ledg_array)) $json['filter_ledg_array'] = $filter_ledg_array;
        $encodeddata = json_encode($json);
        return $encodeddata;
    }

    public function getVendorLedgerstatement($from_date, $to_date, $orgns, $cust_id)
    {
        // $empid = $_SESSION['ERP_SESS_ID']; //Sreedhar 11-04-2025
        $fromdate = date("d-m-Y", strtotime($from_date));
        $todate = date("d-m-Y", strtotime($to_date));

        if ($orgns == 1000) {
            $organisation = "All";
            $orgstmt1 = "";
            $orgstmt = "";
            $orgstmt2 = "";
            $orgstmt3 = "";
            $orgstmt4 = "";
            $orgstmt88 = "";
            $orgstmt99 = "";
            $orgstmt75 = "";
            $orgstmt87 = "";
            $orgstmt44 = "";

            $opnbalamt = $this->shownamefromidAlt("SUM(opnbalamt) AS opnbalamt", "fin_opening_balance", "seltypname=$cust_id AND opnbalfor=2 AND opnbal_date<'$from_date'");
        } else {
            $orgstmt = "AND a.org=$orgns";
            $orgstmt1 = "AND a.org_id=$orgns";
            $orgstmt2 = "AND b.org_id=$orgns";
            $orgstmt3 = "AND a.orgnsn_name=$orgns";
            $orgstmt4 = "AND orgnsn=$orgns";
            $orgstmt88 = " AND b.organ_id= '$orgns'";
            $orgstmt99 = " AND x.orgId= '$orgns'";
            $orgstmt75 = " AND a.organization_name= '$orgns'";
            $orgstmt87 = " AND a.organization_name= '$orgns'";
            $orgstmt44 = " AND a.org_id= '$orgns'";
            $organisation = $this->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
            $opnbalamt = $this->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$cust_id AND opnbalfor=2 $orgstmt4 AND opnbal_date<'$from_date'");
        }


        $companynm = $this->shownamefromidAlt("vendor_name", "prj_vendor", "id=$cust_id");
        if ($opnbalamt == "") $opnbalamt = 0;
        $opening_balamnt = $opnbalamt;

        $ledgrres = $this->mysqli->query("SELECT *
		FROM (
				(
					SELECT 1 AS type,
						a.id,a.joborder AS JoId,NULL as PmtReqNo,
						a.invno AS invoice_no,
						SUM(b.totl) AS cr,
						NULL AS dr,
						a.userdt AS createddate,
						a.invtype,
						NULL AS particulars
					FROM fin_voucher a
						LEFT JOIN fin_voucher_details b ON a.id = b.voucher_id
					WHERE a.status = 1 $orgstmt
						AND a.vendornm = $cust_id
					GROUP BY a.id
				)
				UNION ALL
				(
					SELECT 2 AS type,
						b.id, 000 AS JoId,NULL as PmtReqNo,
						b.debit_note_no AS invoice_no,
						NULL AS cr,
						b.total_amt AS dr,
						b.return_date AS createddate,
						b.dn_type AS invtype,
						b.inv_id AS particulars
					FROM debit_notes b
						RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id
					WHERE b.user_type = 2
						AND b.user_id = $cust_id $orgstmt2
						AND b.status = 1
					GROUP BY c.debitnote_id
				)
				UNION ALL
				(
					SELECT 3 AS type,
						b.id, 000 AS JoId,NULL as PmtReqNo,
						b.ref_no AS invoice_no,
						NULL AS cr,
						a.amount AS dr,
						a.exp_dt AS createddate,
						NULL AS invtype,
						b.employee_name AS particulars
					FROM exp_journal_expenditure a
						LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
					WHERE  b.finl_aprvl = '1'
						AND a.expense_reasons = 2
						AND a.expense_reasons_subgroup = $cust_id
				)
				UNION ALL
				(
					SELECT 4 AS type,
						a.id, a.joborder AS JoId,NULL as PmtReqNo,
						a.invno AS invoice_no,
						NULL AS cr,
						a.trspamnt AS dr,
						a.userdt AS createddate,
						a.invtype,
						d.subtypenm AS particulars
					FROM fin_voucher a
						RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id
						LEFT JOIN fin_grouping_subtype d ON d.id = a.trs
					WHERE a.status = 1 $orgstmt
						AND a.vendornm = $cust_id
						AND a.is_tds = 1
					GROUP BY a.id
				)
                UNION ALL
                (
                    SELECT 5 AS type,
                        a.id, 000 AS JoId,NULL as PmtReqNo,
                        a.adj_no AS invoice_no,
                        NULL AS cr,
                        b.crdt AS dr,
                        a.entry_date AS createddate,
                        b.inv_typ,
                        b.nm
                    FROM adjustment_entry a
                        RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
                    WHERE a.status = 1 $orgstmt1
                        AND b.dc_typ = 2
                        AND a.id IN(
                            SELECT adj_id
                            FROM adjustment_entry_details
                            WHERE inv_typ = 2
                                AND dc_typ = 1
                                AND nm = $cust_id
                        )
                )
                UNION ALL
                (
                    SELECT 5 AS type,
                        a.id, 000 AS JoId,NULL as PmtReqNo,
                        a.adj_no AS invoice_no,
                        b.dbt AS cr,
                        NULL AS dr,
                        a.entry_date AS createddate,
                        b.inv_typ,
                        b.nm
                    FROM adjustment_entry a
                        RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id
                    WHERE a.status = 1 $orgstmt1
                        AND b.dc_typ = 1
                        AND a.id IN(
                            SELECT adj_id
                            FROM adjustment_entry_details
                            WHERE inv_typ = 2
                                AND dc_typ = 2
                                AND nm = $cust_id
                        )
                )
				UNION ALL
				(
					SELECT 6 AS type,
						a.id, b.jobodr_num AS JoId,a.preqnum as PmtReqNo,
						a.pmt_no AS invoice_no,
						c.transac_amt AS cr,
						NULL AS dr,
						c.transac_dt AS createddate,
						NULL AS invtype,
						a.bankacc_id
					FROM fin_payment_entry a
						INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id
						INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
					WHERE a.pay_approval_stat = '2' $orgstmt3
						AND a.trnsc_type = 'Credit'
						AND b.vndrnm = $cust_id
				)
				UNION ALL
				(
					SELECT 6 AS type,
						a.id, b.jobodr_num AS JoId,a.preqnum as PmtReqNo,
						a.pmt_no AS invoice_no,
						NULL AS cr,
						c.transac_amt AS dr,
						c.transac_dt AS createddate,
						NULL AS invtype,
						a.bankacc_id
					FROM fin_payment_entry a
						INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id
						INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
					WHERE a.pay_approval_stat = '2' $orgstmt3
						AND a.trnsc_type = 'Debit'
						AND b.vndrnm = $cust_id
				)


                UNION ALL
                (SELECT 6 AS type, a.id, 000 AS JoId,a.preqnum as PmtReqNo, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt3 AND a.trnsc_type='Credit' AND b.clientnm=$cust_id AND b.debtor_typ='2' GROUP BY b.payent_id)
                
                UNION ALL
                (SELECT 6 AS type, a.id, 000 AS JoId,a.preqnum as PmtReqNo, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt3 AND a.trnsc_type='Debit' AND b.clientnm=$cust_id AND b.debtor_typ='2' GROUP BY b.payent_id)


				UNION ALL
				(SELECT 40 AS type, a.id, b.po_num AS JoId, NULL as PmtReqNo, a.lcd_uniqueId AS invoice_no,  NULL AS cr,a.totl_amt_discunt AS dr, DATE(a.created_dt) AS createddate, 'LC Discounting' AS invtype, b.invoice_number AS particulars FROM `fin_lc_discunt` a INNER JOIN fin_lc_discunt_invcdtls b ON (a.id = b.lc_discunt_id)  WHERE a.aproval_status = '1' AND a.suplr_id = '$cust_id' AND a.partyType ='2' $orgstmt44)

				UNION ALL 
				(SELECT  80 AS type, b.id, 000 AS JoId,NULL as PmtReqNo, b.discount_req_no as invoice_no, NULL AS cr, c.amount AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate, 'Bill Discounting' AS invtype, e.companynm AS particulars FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id INNER JOIN prj_vendor d ON d.id = c.invoice_name INNER JOIN prj_creditor e ON (b.finacer_id = e.id) WHERE a.status = '1' AND e.group_subtype='141' AND c.invoice_type='2' AND c.invoice_name = '$cust_id' $orgstmt88  )

                UNION ALL 
                (SELECT 90 AS type,x.id, x.paymentTypTo_no AS JoId,NULL as PmtReqNo,x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate, x.paymentType AS invtype, 'Debit Payment' AS nm FROM `fin_direct_payments` x  WHERE x.paymentLdrHdId='2' AND  x.status='1' AND x.paymentType_code IN ('4','5') AND x.paymentLedgerTo_no='$cust_id'  $orgstmt99 )

                UNION ALL
    	        (SELECT 75 AS type, a.id, 000 AS JoId, a.order_value AS PmtReqNo, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate, a.order_value AS invtype, v.vendor_name AS particulars FROM prj_penalty_dtls a INNER JOIN `prj_vendor` AS v ON a.`penalty_hldr_name` = v.`id` WHERE a.status='1' AND a.party_name='2' AND a.penalty_hldr_name = '$cust_id' $orgstmt75 AND a.penalty_for='creditor')

                UNION ALL
                (SELECT 87 AS type, f.`id`, 000 AS JoId, a.order_value AS PmtReqNo, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate, a.order_value AS invtype, v.vendor_name AS particulars FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '2' AND a.penalty_hldr_name = '$cust_id' INNER JOIN `prj_vendor` AS v ON a.`penalty_hldr_name` = v.`id` WHERE f.status='1' $orgstmt87 AND a.penalty_for='creditor')

                UNION ALL
                (SELECT 60 AS type, a.id, 000 AS JoId,a.preqnum as PmtReqNo, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt2 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.payment_creditor=$cust_id AND b.head_id IN ('2'))

                UNION ALL
                (SELECT 60 AS type, a.id, 000 AS JoId,a.preqnum as PmtReqNo, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt2 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.payment_creditor=$cust_id AND b.head_id IN ('2'))
                
				UNION ALL
				(
					SELECT 6 AS type,
						a.id, 000 AS JoId,a.preqnum as PmtReqNo,
						a.pmt_no AS invoice_no,
						c.transac_amt AS cr,
						NULL AS dr,
						c.transac_dt AS createddate,
						NULL AS invtype,
						a.bankacc_id
					FROM fin_payment_entry a
						INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
						INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
					WHERE a.pay_approval_stat = '2' $orgstmt3
						AND a.trnscto = 'Others'
						AND a.trnsc_type = 'Credit'
						AND b.particlr = $cust_id
						AND b.othrhd = 2
				)
				UNION ALL
				(
					SELECT 6 AS type,
						a.id, 000 AS JoId,a.preqnum as PmtReqNo,
						a.pmt_no AS invoice_no,
						NULL AS cr,
						c.transac_amt AS dr,
						c.transac_dt AS createddate,
						NULL AS invtype,
						a.bankacc_id
					FROM fin_payment_entry a
						INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
						INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
					WHERE a.pay_approval_stat = '2' $orgstmt3
						AND a.trnscto = 'Others'
						AND a.trnsc_type = 'Debit'
						AND b.particlr = $cust_id
						AND b.othrhd = 2
				)
				UNION ALL
				(
					SELECT 7 AS type,
						id, 000 AS JoId,NULL as PmtReqNo,
						'Opening Balance' AS invoice_no,
						CASE
							WHEN amt_type = 'Credit' THEN ABS(opnbalamt)
							ELSE NULL
						END AS cr,
						CASE
							WHEN amt_type = 'Debit' THEN ABS(opnbalamt)
							ELSE NULL
						END AS dr,
						opnbal_date AS createddate,
						NULL AS invtype,
						NULL AS particulars
					FROM fin_opening_balance
					WHERE status = '1' $orgstmt4
						AND opnbalfor = 2
						AND seltypname = $cust_id
						AND opnbal_date >= '$from_date'
				)
			) results
		ORDER BY createddate ASC");

        while ($ledgrrec = $ledgrres->fetch_assoc()) {
            $ledg = $ledgrrec;
            $adjid = $ledg['id'];
            $invoice_no = $ledg['invoice_no'];
            $aeinvtyp = $ledg['invtype'];
            $aesupid = $ledg['particulars'];




            //========for Adjustment entry========
            if ($ledg['type'] == 1) {
                $ledg['invoice_no'] = $invoice_no;
            }
            if ($ledg['type'] == 5) {
                if ($ledg['dr'] != NULL) {
                    $dbcnt = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                    if ($dbcnt > 1) {
                        $ledg['dr'] = $this->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=2 AND nm=$cust_id");
                    }
                } else if ($ledg['cr'] != NULL) {
                    $cdcnt = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                    if ($cdcnt > 1) {
                        $ledg['cr'] = $this->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=2 AND nm=$cust_id");
                    }
                }

                //particulars
                //  This code also wrong for the get the name to find the in Adjsutment entry changed on 25-10-2024
                $subtypeqry = $this->getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=2", "", "");
                while ($subtyperec = $subtypeqry->fetch_assoc()) {
                    $subtypenm = $subtyperec['subtypenm'];
                    $subtypenm = ucwords(strtolower($subtypenm));
                    $lnkwith = $subtyperec['lnkwith'];
                    $col_nm = $subtyperec['col_nm'];
                }
                if ($col_nm != '' && $lnkwith != '') {
                    $particular = $this->shownamefromidAlt($col_nm, $lnkwith, "id=$cust_id");
                    $particular = ucwords(strtolower($particular));
                } else {
                    $particular = '';
                }
                $ledg['particular_name'] = $particular;
            }
            //========end for Adjustment entry========

            else if ($ledg['type'] == 2) {
                $invno = $this->shownamefromidAlt("invno", "fin_voucher", "id=$aesupid");
                $ledg['particular_name'] = $invno;
            } else if ($ledg['type'] == 3) {
                $supplier_name = $this->shownamefromidAlt("fullname", "mstr_emp", "id=$aesupid");
                $ledg['particular_name'] = $supplier_name;
            } else if ($ledg['type'] == 6 || $ledg['type'] == 60) {
                $supplier_name = $this->shownamefromidAlt("accnm", "fin_bankaccount", "id=$aesupid");
                $ledg['particular_name'] = $supplier_name;
            } else if ($ledg['type'] == 80 || $ledg['type'] == 75 || $ledg['type'] == 87 || $ledg['type'] == 40) {
                $ledg['particular_name'] = $ledg['particulars'];
            }

            $dr = $ledg['dr'];
            $cr = $ledg['cr'];
            $ledg['bal'] = $opening_balamnt + $ledg['cr'] - $ledg['dr'];
            $ledg_array[] = $ledg;
            $opening_balamnt = $ledg['bal'];
            unset($ledg);
        }
        $count_ledgarray = count($ledg_array);

        if ($count_ledgarray > 0) {
            $filteredkeys = array();
            $obarray = array();
            foreach ($ledg_array as $kk => $la) {
                if (strtotime($la['createddate']) >= strtotime($from_date) && strtotime($la['createddate']) <= strtotime($to_date)) {
                    $filteredkeys[] = $kk;
                    $filter_ledg_array[] = $la;
                }
                if (strtotime($la['createddate']) < strtotime($from_date)) {
                    $obarray[] = $la;
                }
            }
            if (count($obarray) > 0) {
                $end_obarray = end($obarray);
                $ob = $end_obarray['bal'];
            } else {
                $ob = $opnbalamt;
            }
        } else $ob = $opnbalamt;

        $json['fromdate'] = $fromdate;
        $json['todate'] = $todate;
        $json['organisation'] = $organisation;
        $json['companynm'] = $companynm;
        $json['ob'] = number_format((float)$ob, 2, '.', '');
        if (isset($filter_ledg_array)) $json['filter_ledg_array'] = $filter_ledg_array;
        $encodeddata = json_encode($json);
        return $encodeddata;
    }

    public function getTDSVendLdgrStmt($from_date, $to_date, $orgns, $cust_id, $trs = '')
    {
        $empid = $_SESSION['ERP_SESS_ID'];

        $fromdate = date("d-m-Y", strtotime($from_date));
        $todate   = date("d-m-Y", strtotime($to_date));

        $companynm = $this->shownamefromidAlt("vendor_name", "prj_vendor", "id=$cust_id");

        // Initialize variables
        $ledg_array = [];
        $ob = 0;

        if ($trs != '') {
            $trsstmt = " AND a.trs='$trs' ";
        } else {
            $trsstmt = "";
        }

        if ($orgns == 1000) {
            $organisation = "All";
            $orgstmt = "";
        } else {
            $orgstmt = " AND a.org='$orgns' ";
            $organisation = $this->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
        }

        $sql = "SELECT a.id, a.vendornm, a.invno AS invoice_no, SUM(b.totl) AS invamnt, a.trs AS tdshdid, d.subtypenm, a.tprs AS tdsprcnt, a.trspamnt AS tdsamnt, c.vendor_name, c.vendor_pan, a.userdt AS crtdt FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id LEFT JOIN prj_vendor c ON c.id = a.vendornm LEFT JOIN fin_grouping_subtype d ON d.id = a.trs WHERE a.status = 1 $orgstmt AND a.vendornm = '$cust_id' AND a.is_tds = 1 $trsstmt AND a.userdt BETWEEN '$from_date' AND '$to_date' GROUP BY a.id ORDER BY a.userdt ASC";

        $ledgrres = $this->mysqli->query($sql);

        if ($ledgrres && $ledgrres->num_rows > 0) {

            while ($ledgrrec = $ledgrres->fetch_assoc()) {

                $vendornm = $ledgrrec['vendornm'];
                $tdshdid  = $ledgrrec['tdshdid'];

                $ledg_array[$vendornm][$tdshdid][] = $ledgrrec;
            }
        }

        $count_ledgarray = count($ledg_array);

        //========echo 4 error========
        /*
        if($empid==74){
            echo '<br><pre>ledg_array=';
            print_r($ledg_array);
            echo "</pre>";
    
            echo '<br><pre>filter_ledg_array=';
            print_r($filter_ledg_array);
            echo "</pre>";
        }
        */
        //========echo 4 error========

        $json = [];

        $json['fromdate'] = $fromdate;
        $json['todate'] = $todate;
        $json['organisation'] = $organisation;
        $json['companynm'] = $companynm;
        $json['ob'] = number_format((float)$ob, 2, '.', '');
        $json['filter_ledg_array'] = $ledg_array;
        $json['count_ledgarray'] = $count_ledgarray;

        return json_encode($json);
    }

    public function getTDSColLdgrStmt($from_date, $to_date, $orgns, $cust_id, $trs = '')
    {
        $empid = $_SESSION['ERP_SESS_ID'];
        $fromdate = date("d-m-Y", strtotime($from_date));
        $todate = date("d-m-Y", strtotime($to_date));
        //$organisation=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
        $companynm = $this->shownamefromidAlt("companynm", "fin_customers", "id=$cust_id");
        if ($trs != '') $trsstmt = "AND a.trs=$trs";
        else $trsstmt = "";

        if ($orgns == 1000) {
            $organisation = "All";
            $orgstmt = "";
        } else {
            $orgstmt = "AND a.orgn=$orgns";
            $organisation = $this->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
        }

        $ledgrres = $this->mysqli->query("SELECT a.id, f.id AS custid, a.client_name, a.inv_no AS invoice_no, SUM(b.amount) AS invamnt, c.collt_deduction AS tdshdid, e.subtypenm, NULL AS tdsprcnt, c.amount AS tdsamnt, a.client_name, f.pan, d.coll_date AS crtdt FROM prj_billprint a
			INNER JOIN prj_amt_details b ON a.unique_id=b.unique_id
	    	INNER JOIN coll_collection d ON a.id=d.bill_id
	    	LEFT JOIN coll_cllt_deduction c ON c.unique_id=d.unique_id
            LEFT JOIN fin_grouping_subtype e ON e.id=c.collt_deduction
            LEFT JOIN fin_customers f ON f.companynm=a.client_name
	    	WHERE  a.approve_status='7'  $orgstmt AND a.client_name='$companynm' AND c.collt_deduction=59 AND d.coll_date BETWEEN '$from_date' AND '$to_date' GROUP BY a.id ORDER BY d.coll_date ASC");

        while ($ledgrrec = $ledgrres->fetch_assoc()) {
            $ledg = $ledgrrec;
            $custid = $ledg['custid'];
            $tdshdid = $ledg['tdshdid'];
            $ledg_array[$custid][$tdshdid][] = $ledg;
            unset($ledg);
        }
        $count_ledgarray = count($ledg_array);

        //echo'<pre>';print_r($ledg_array);echo"</pre>";exit();	

        //========echo 4 error========
        // if($empid==74){
        // 	echo'<br><pre>ledg_array=';print_r($ledg_array);echo"</pre>";
        // 	echo'<br><pre>filter_ledg_array=';print_r($filter_ledg_array);echo"</pre>";
        // }
        //========echo 4 error========

        $json['fromdate'] = $fromdate;
        $json['todate'] = $todate;
        $json['organisation'] = $organisation;
        $json['companynm'] = $companynm;
        $json['ob'] = number_format((float)$ob, 2, '.', '');
        if (isset($ledg_array)) $json['filter_ledg_array'] = $ledg_array;
        $encodeddata = json_encode($json);
        return $encodeddata;
    }

    public function getTDSSalLdgrStmt($from_date, $to_date, $orgns, $cust_id, $trs = '')
    {
        $empid = $_SESSION['ERP_SESS_ID'];
        $fromdate = date("d-m-Y", strtotime($from_date));
        $todate = date("d-m-Y", strtotime($to_date));
        //$organisation=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

        if ($orgns == 1000) {
            $organisation = "All";
            $orgstmt = "";
        } else {
            $orgstmt = "AND a.org_id=$orgns";
            $organisation = $this->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
        }

        $ledgrres = $this->mysqli->query("SELECT a.id, b.emp_name AS custid, c.fullname AS client_name, a.month, b.total_ctc AS ctcamnt, d.subtype_id AS tdshdid, e.subtypenm, a.appr_amount AS tdsamnt, b.statutory_pan_no AS pan, a.created_on AS crtdt FROM hr_monthly_deduction a
			INNER JOIN hr_employee_service_register b ON a.emp_srvc_reg_id=b.id
	    	INNER JOIN mstr_emp c ON b.emp_name=c.id
	    	INNER JOIN hr_mstr_deductions d ON a.deduction_id=d.id
	    	LEFT JOIN fin_grouping_subtype e ON d.subtype_id=e.id
	    	WHERE  a.appr_status='3' AND a.status='1' $orgstmt AND b.emp_name=$cust_id AND d.subtype_id IN(25,60) AND DATE(a.created_on) BETWEEN '$from_date' AND '$to_date' GROUP BY a.id ORDER BY a.created_on ASC");

        while ($ledgrrec = $ledgrres->fetch_assoc()) {
            $ledg = $ledgrrec;
            $custid = $ledg['custid'];
            $tdshdid = $ledg['tdshdid'];
            $ledg_array[$custid][$tdshdid][] = $ledg;
            unset($ledg);
        }
        $count_ledgarray = count($ledg_array);

        //echo'<pre>';print_r($ledg_array);echo"</pre>";	

        //========echo 4 error========
        // if($empid==74){
        // 	echo'<br><pre>ledg_array=';print_r($ledg_array);echo"</pre>";
        // 	echo'<br><pre>filter_ledg_array=';print_r($filter_ledg_array);echo"</pre>";
        // }
        //========echo 4 error========

        $json['fromdate'] = $fromdate;
        $json['todate'] = $todate;
        $json['organisation'] = $organisation;
        //$json['companynm']=$companynm;
        //$json['ob']=number_format((float)$ob, 2, '.', '');
        if (isset($ledg_array)) $json['filter_ledg_array'] = $ledg_array;
        $encodeddata = json_encode($json);
        return $encodeddata;
    }

    public function getTrnsprtrLedgerstatement($from_date, $to_date, $orgns, $cust_id)
    {
        // Convert incoming dates to MySQL format (YYYY-MM-DD) for queries
        $from_date_sql = date("Y-m-d", strtotime($from_date));
        $to_date_sql   = date("Y-m-d", strtotime($to_date));

        // Display format (DD-MM-YYYY) for output only
        $fromdate = date("d-m-Y", strtotime($from_date));
        $todate   = date("d-m-Y", strtotime($to_date));

        $companynm = $this->shownamefromidAlt("transport_name", "prj_transport", "id=$cust_id");

        if ($orgns == 1000) {
            $orgstmt   = "";
            $orgstmt1 = "";
            $orgstmt2  = "";
            $orgstmt3  = "";
            $orgstmt4  = "";
            $orgstmt5  = "";
            $orgstmt77 = "";
            $orgstmt99 = "";
            $orgstmt75 = "";
            $orgstmt87 = "";
            $opnbalamt = $this->shownamefromidAlt(
                "SUM(opnbalamt) AS opnbalamt",
                "fin_opening_balance",
                "seltypname=$cust_id AND opnbalfor=3 AND opnbal_date<'$from_date_sql'"
            );
            $organisation = "All";
        } else {
            $orgstmt   = "AND a.org=$orgns";
            $orgstmt2  = "AND b.organisation=$orgns";
            $orgstmt1  = "AND a.org_id=$orgns";
            $orgstmt3  = "AND b.org_id=$orgns";
            $orgstmt4  = "AND orgnsn=$orgns";
            $orgstmt5  = "AND a.orgnsn_name=$orgns";
            $orgstmt77 = " AND b.organ_id='$orgns'";
            $orgstmt99 = " AND x.orgId='$orgns'";
            $orgstmt75 = " AND a.organization_name='$orgns'";
            $orgstmt87 = " AND a.organization_name='$orgns'";
            $opnbalamt = $this->shownamefromidAlt(
                "opnbalamt",
                "fin_opening_balance",
                "seltypname=$cust_id AND opnbalfor=3 AND orgnsn=$orgns AND opnbal_date<'$from_date_sql'"
            );
            $organisation = $this->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
        }

        if ($opnbalamt == "") $opnbalamt = 0;
        $opening_balamnt = $opnbalamt;

        // Use $from_date_sql and $to_date_sql in the query
        $sql = "SELECT *
        FROM (
              (SELECT 1 AS type, a.id, a.invno AS invoice_no, SUM(b.totalamnt) AS cr, NULL AS dr, a.userdate AS createddate, 'Transport Bill' AS invtype, NULL AS particulars FROM transport_entry a RIGHT JOIN transport_details b ON a.id = b.trans_inv_id WHERE a.status = '1' $orgstmt AND a.transporter = $cust_id GROUP BY a.id )
              
              UNION ALL
              (SELECT 2 AS type, b.id, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate, b.dn_type AS invtype, b.inv_id AS particulars FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id WHERE b.user_type = 3 AND b.user_id = $cust_id $orgstmt3 AND b.status = 1 GROUP BY c.debitnote_id )
              
              UNION ALL 
              (SELECT 70 AS usertype, b.id, b.discount_req_no as invoice_no, NULL AS cr, c.amount AS dr, a.created_on AS createddate,'Bill Discounting' AS invtype, NULL AS particulars FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id INNER JOIN prj_transport d ON d.id = c.invoice_name  WHERE a.status = '1' AND c.invoice_type='3'  $orgstmt77  AND c.invoice_name = '$cust_id' )
              
              UNION ALL 
              (SELECT 90 AS type,x.id, x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate, x.paymentType AS invtype, 'Debit Payment' AS particulars FROM `fin_direct_payments` x  WHERE x.paymentLdrHdId='3' AND  x.status='1' AND x.paymentType_code IN ('4','5') AND x.paymentLedgerTo_no='$cust_id'  $orgstmt99 )
              
              UNION ALL
              (SELECT 3 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate, NULL AS invtype, b.employee_name AS particulars FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id = b.id WHERE b.finl_aprvl = '1' AND a.expense_reasons = 3 $orgstmt2 AND a.expense_reasons_subgroup = $cust_id )
              
              UNION ALL
              ( SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id WHERE a.status = 1 $orgstmt1 AND b.dc_typ = 2 AND a.id IN( SELECT adj_id FROM adjustment_entry_details WHERE inv_typ = 3 AND dc_typ = 1 AND nm = $cust_id ) 

              UNION ALL
              ( SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id WHERE a.status = 1 $orgstmt1 AND b.dc_typ = 1 AND a.id IN( SELECT adj_id FROM adjustment_entry_details WHERE inv_typ = 3 AND dc_typ = 2 AND nm = $cust_id ) )
              
              UNION ALL
              ( SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnsc_type = 'Credit' AND b.trnsprtrnm = $cust_id )
              
              UNION ALL
              (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a  INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnsc_type = 'Debit' AND b.trnsprtrnm = $cust_id )
              
              UNION ALL
              (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.particlr = $cust_id AND b.othrhd = 3 )
              
              UNION ALL
              (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' $orgstmt5 AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.particlr = $cust_id AND b.othrhd = 3 )

              UNION ALL
              (SELECT 6 AS type, a.id, 000 AS JoId,a.preqnum as PmtReqNo, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt3 AND a.trnsc_type='Credit' AND b.debtor_typ='3' AND b.clientnm=$cust_id GROUP BY b.payent_id)
                
              UNION ALL
              (SELECT 6 AS type, a.id, 000 AS JoId,a.preqnum as PmtReqNo, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt3 AND a.trnsc_type='Debit'  AND b.debtor_typ='3' AND b.clientnm=$cust_id GROUP BY b.payent_id)


              
              UNION ALL 
              (SELECT 60 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' $orgstmt3 AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Credit' AND b.payment_creditor = $cust_id AND b.head_id IN ('3') )
              
              UNION ALL
              (SELECT 60 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' $orgstmt3 AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Debit' AND b.payment_creditor = $cust_id AND b.head_id IN ('3') )
              
              UNION ALL
              (SELECT 75 AS type, a.id, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate, 'Penalty' AS invtype, NULL AS particulars FROM prj_penalty_dtls a WHERE a.status='1' $orgstmt75 AND a.party_name='3' AND a.penalty_hldr_name = '$cust_id' AND a.penalty_for='creditor')
              
              UNION ALL
              (SELECT 87 AS type, f.`id`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate, 'Waveoff' AS invtype, NULL AS particulars FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '3' AND a.penalty_hldr_name = '$cust_id' WHERE f.status='1' $orgstmt87 AND a.penalty_for='creditor')
              
              UNION ALL
              (SELECT 7 AS type, id, 'Opening Balance' AS invoice_no, CASE WHEN amt_type = 'Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr, CASE WHEN amt_type = 'Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr, opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE status = '1' $orgstmt4 AND opnbalfor = 3 AND seltypname = $cust_id AND opnbal_date >= '$from_date_sql' )
            ) results
        ORDER BY createddate ASC";

        $ledgrres = $this->mysqli->query($sql);

        // ✅ Check if query failed and log the actual error
        if ($ledgrres === false) {
            error_log("getTrnsprtrLedgerstatement query failed: " . $this->mysqli->error);
            error_log("SQL: " . $sql);
            $json['error']        = $this->mysqli->error;
            $json['fromdate']     = $fromdate;
            $json['todate']       = $todate;
            $json['organisation'] = $organisation ?? '';
            $json['companynm']    = $companynm;
            $json['ob']           = '0.00';
            return json_encode($json);
        }

        $ledg_array = [];

        while ($ledgrrec = $ledgrres->fetch_assoc()) {
            $ledg  = $ledgrrec;
            $adjid = $ledg['id'];

            $aeinvtyp = $ledg['invtype'];
            $aesupid  = $ledg['particulars'];

            if ($ledg['type'] == 5) {
                if ($ledg['dr'] != NULL) {
                    $dbcnt = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                    if ($dbcnt > 1) {
                        $ledg['dr'] = $this->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=3 AND nm=$cust_id");
                    }
                } else if ($ledg['cr'] != NULL) {
                    $cdcnt = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                    if ($cdcnt > 1) {
                        $ledg['cr'] = $this->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=3 AND nm=$cust_id");
                    }
                }

                $col_nm  = '';
                $lnkwith = '';
                $subtypeqry = $this->getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=$aeinvtyp", "", "");
                while ($subtyperec = $subtypeqry->fetch_assoc()) {
                    $subtypenm = ucwords(strtolower($subtyperec['subtypenm']));
                    $lnkwith   = $subtyperec['lnkwith'];
                    $col_nm    = $subtyperec['col_nm'];
                }

                if ($col_nm != '' && $lnkwith != '') {
                    $supplier_name = ucwords(strtolower($this->shownamefromidAlt($col_nm, $lnkwith, "id=$aesupid")));
                } else {
                    $supplier_name = '';
                }
                $ledg['particular_name'] = $supplier_name;
            } else if ($ledg['type'] == 2) {
                $ledg['particular_name'] = $this->shownamefromidAlt("invno", "transport_entry", "id=$aesupid");
            } else if ($ledg['type'] == 3) {
                $ledg['particular_name'] = $this->shownamefromidAlt("fullname", "mstr_emp", "id=$aesupid");
            } else if ($ledg['type'] == 6 || $ledg['type'] == 60) {
                $ledg['particular_name'] = $this->shownamefromidAlt("accnm", "fin_bankaccount", "id=$aesupid");
            }

            $ledg['bal'] = $opening_balamnt + $ledg['cr'] - $ledg['dr'];
            $ledg_array[] = $ledg;
            $opening_balamnt = $ledg['bal'];
            unset($ledg);
        }

        $count_ledgarray = count($ledg_array);

        $filter_ledg_array = [];
        if ($count_ledgarray > 0) {
            $obarray = [];
            foreach ($ledg_array as $kk => $la) {
                if (
                    strtotime($la['createddate']) >= strtotime($from_date_sql) &&
                    strtotime($la['createddate']) <= strtotime($to_date_sql)
                ) {
                    $filter_ledg_array[] = $la;
                }
                if (strtotime($la['createddate']) < strtotime($from_date_sql)) {
                    $obarray[] = $la;
                }
            }
            $ob = count($obarray) > 0 ? end($obarray)['bal'] : $opnbalamt;
        } else {
            $ob = $opnbalamt;
        }

        $json['fromdate']     = $fromdate;
        $json['todate']       = $todate;
        $json['organisation'] = $organisation;
        $json['companynm']    = $companynm;
        $json['ob']           = number_format((float)$ob, 2, '.', '');
        if (!empty($filter_ledg_array)) {
            $json['filter_ledg_array'] = $filter_ledg_array;
        }

        return json_encode($json);
    }

    public function getEmpLedgerstatement($from_date, $to_date, $orgns, $cust_id)
    {
        $fromdate = date("d-m-Y", strtotime($from_date));
        $todate = date("d-m-Y", strtotime($to_date));
        //$organisation=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
        $companynm = $this->shownamefromidAlt("fullname", "mstr_emp", "id=$cust_id");

        $lnkwith = 'mstr_emp';
        $subtypes = $this->getSubtypeIds($lnkwith);
        $array = explode(',', $subtypes);
        $array[] = 38;
        $subtypes2 = implode(',', $array);


        if ($orgns == 1000) {
            $orgstmt66 = "";
            $orgstmt1 = "";
            $orgstmt2 = "";
            $orgstmt6 = "";
            $orgstmt4 = "";
            $orgstmt5 = "";
            $orgstmt99 = "";
            $orgstmt75 = "";
            $orgstmt87 = "";

            $opnbalamt = $this->shownamefromidAlt("SUM(opnbalamt) AS opnbalamt", "fin_opening_balance", "seltypname=$cust_id AND opnbalfor=78 AND opnbal_date<'$from_date'");
            $organisation = "All";
        } else {
            $orgstmt66 = "AND b.org_id=$orgns";
            $orgstmt1 = "AND a.org_id=$orgns";
            $orgstmt2 = "AND a.organisation=$orgns";
            $orgstmt4 = "AND orgnsn=$orgns";
            $orgstmt5 = "AND a.orgnsn_name=$orgns";
            $orgstmt6 = "AND b.organisation=$orgns";
            $orgstmt99 = " AND x.orgId= '$orgns'";
            $orgstmt75 = " AND a.organization_name= '$orgns'";
            $orgstmt87 = " AND a.organization_name= '$orgns'";
            $opnbalamt = $this->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$cust_id AND opnbalfor=78 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
            $organisation = $this->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
        }

        //$opnbalamt=$this->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$cust_id AND opnbalfor=78 AND orgnsn=$orgns AND opnbal_date<'$from_date'");
        if ($opnbalamt == "") $opnbalamt = 0;
        $opening_balamnt = $opnbalamt;
        //type= 1:invoice, 2:payment by employee, 5:AE, 6:Payment by bank, 7:OB
        $ledgrres = $this->mysqli->query("SELECT * FROM (
									    	(SELECT 1 AS type, a.id, a.ref_no AS invoice_no, b.amount AS cr, NULL AS dr, b.exp_dt AS createddate, 'Journal Expense' AS invtype, NULL AS particulars  FROM exp_journal_entry a  RIGHT JOIN exp_journal_expenditure b ON a.id=b.journal_id WHERE  a.finl_aprvl='1' $orgstmt2 AND a.employee_name=$cust_id)
									    	
                                            UNION ALL
									    	(SELECT 2 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate, 'Journal Expense' AS invtype, b.employee_name AS particulars FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE b.finl_aprvl='1' AND FIND_IN_SET(a.expense_reasons , '$subtypes2') $orgstmt6 AND a.expense_reasons_subgroup=$cust_id)
                                            
                                            UNION ALL 
                                            (SELECT 90 AS type,x.id, x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate, x.paymentType AS invtype, 'Debit Payment' AS particulars FROM `fin_direct_payments` x  WHERE FIND_IN_SET(x.paymentLdrHdId , '$subtypes2') AND  x.status='1' AND x.paymentType_code IN ('5') AND x.paymentLedgerTo_no='$cust_id'  $orgstmt99 )

									    	UNION ALL
									    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE FIND_IN_SET(inv_typ , '$subtypes') AND dc_typ=1 AND nm=$cust_id))
									    	
                                            UNION ALL
									    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE FIND_IN_SET(inv_typ , '$subtypes') AND dc_typ=2 AND nm=$cust_id))
									    	
                                            UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, a.trnscto AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Expense' AND a.trnsc_type='Credit' AND b.expns_for=$cust_id)
										    
                                            UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, a.trnscto AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Expense' AND a.trnsc_type='Debit' AND b.expns_for=$cust_id)
									    	
                                            UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, a.trnscto AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.particlr=$cust_id AND FIND_IN_SET(b.othrhd , '$subtypes2'))
									    	
                                            UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, a.trnscto AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.particlr=$cust_id AND FIND_IN_SET(b.othrhd , '$subtypes2'))
                                            
                                            UNION ALL
										    (SELECT 60 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, a.trnscto AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.payment_creditor=$cust_id AND FIND_IN_SET(b.head_id , '$subtypes2'))
									    	
                                            UNION ALL
										    (SELECT 60 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, a.trnscto AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.payment_creditor=$cust_id AND FIND_IN_SET(b.head_id , '$subtypes2'))

                                            UNION ALL
										    (SELECT 69 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, a.trnscto AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_fnf b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='FNF' AND a.trnsc_type='Credit' AND b.emp_id=$cust_id )
									    	
                                            UNION ALL
										    (SELECT 69 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, a.trnscto AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_fnf b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='FNF' AND a.trnsc_type='Debit' AND b.emp_id=$cust_id )

									    	
									    	UNION ALL
                                            (SELECT 75 AS type, a.id, a.id AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, 
                                            DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate, 
                                            'Penalty' AS invtype, a.penalty_hldr_name AS particulars 
                                            FROM prj_penalty_dtls a 
                                            LEFT JOIN mstr_emp d ON d.id = a.penalty_hldr_name 
                                            WHERE a.status='1' $orgstmt75 
                                            AND a.penalty_hldr_name = '$cust_id' 
                                            AND a.penalty_for='employee')
                                            
                                            UNION ALL
		                                    (SELECT 87 AS type, f.id, f.id AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, 
                                            DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate, 
                                            'Waveoff' AS invtype, a.penalty_hldr_name AS particulars 
                                            FROM prj_waveoff f 
                                            INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id 
                                            LEFT JOIN mstr_emp d ON d.id = a.penalty_hldr_name 
                                            WHERE f.status='1' $orgstmt87 
                                            AND a.penalty_hldr_name = '$cust_id' 
                                            AND a.penalty_for='employee')
                                            
                                            UNION ALL
									    	(SELECT 7 AS type, id, 'Opening Balance' AS invoice_no,
									    		CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr,
									    		CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr,
									    		opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE status='1' $orgstmt4 AND  FIND_IN_SET(opnbalfor , '$subtypes2') AND seltypname=$cust_id AND opnbal_date>='$from_date')
									) results
									ORDER BY createddate ASC");
        while ($ledgrrec = $ledgrres->fetch_assoc()) {
            $ledg = $ledgrrec;
            $adjid = $ledg['id'];
            //echo"adjid=".$adjid;
            $aeinvtyp = $ledg['invtype'];
            $aesupid = $ledg['particulars'];
            //========for Adjustment entry========
            if ($ledg['type'] == 5) {
                if ($ledg['dr'] != NULL) {
                    $dbcnt = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                    if ($dbcnt > 1) {
                        $ledg['dr'] = $this->shownamefromidAlt("SUM(dbt)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=78 AND nm=$cust_id");
                    }
                } else if ($ledg['cr'] != NULL) {
                    $cdcnt = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                    if ($cdcnt > 1) {
                        $ledg['cr'] = $this->shownamefromidAlt("SUM(crdt)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=78 AND nm=$cust_id");
                    }
                }

                //particulars

                $subtypeqry = $this->getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=$aeinvtyp", "", "");
                while ($subtyperec = $subtypeqry->fetch_assoc()) {
                    $subtypenm = $subtyperec['subtypenm'];
                    $subtypenm = ucwords(strtolower($subtypenm));
                    $lnkwith = $subtyperec['lnkwith'];
                    $col_nm = $subtyperec['col_nm'];
                }

                if ($col_nm != '' && $lnkwith != '') {
                    $supplier_name = $this->shownamefromidAlt($col_nm, $lnkwith, "id=$aesupid");
                    $supplier_name = ucwords(strtolower($supplier_name));
                } else {
                    $supplier_name = '';
                }
                $ledg['particular_name'] = $supplier_name;
            }
            //========for Adjustment entry========
            else if ($ledg['type'] == 2) {
                $empname = $this->shownamefromidAlt("fullname", "mstr_emp", "id=$aesupid");
                $ledg['particular_name'] = $empname;
            } else if ($ledg['type'] == 6 || $ledg['type'] == 60 ||  $ledg['type'] == 69) {
                // $supplier_name = $this->shownamefromidAlt("accnm", "fin_bankaccount", "id=$aesupid");  // 25-04-2026 Sreedhar Commented this
                $ledg['particular_name'] = $ledg['invtype'];
            } else if ($ledg['type'] == 75) {
                $ledg['particular_name'] = $ledg['particulars'];
            } else if ($ledg['type'] == 87) {
                $empname = $this->shownamefromidAlt("fullname", "mstr_emp", "id=$aesupid");
                $ledg['particular_name'] = $ledg['particulars'];
            }

            $dr = $ledg['dr'];
            $cr = $ledg['cr'];
            $ledg['bal'] = $opening_balamnt + $ledg['cr'] - $ledg['dr'];
            $ledg_array[] = $ledg;
            $opening_balamnt = $ledg['bal'];
            unset($ledg);
        }
        $count_ledgarray = count($ledg_array);

        //echo"<br>opening_balamnt=".$opening_balamnt;
        //echo"<br>count_ledgarray=".$count_ledgarray;
        //echo'<pre>';print_r($ledg_array);echo"</pre>";

        if ($count_ledgarray > 0) {
            $filteredkeys = array();
            $obarray = array();
            foreach ($ledg_array as $kk => $la) {
                if (strtotime($la['createddate']) >= strtotime($from_date) && strtotime($la['createddate']) <= strtotime($to_date)) {
                    $filteredkeys[] = $kk;
                    $filter_ledg_array[] = $la;
                }
                if (strtotime($la['createddate']) < strtotime($from_date)) {
                    $obarray[] = $la;
                }
            }

            if (count($obarray) > 0) {
                $end_obarray = end($obarray);
                $ob = $end_obarray['bal'];
            } else {
                $ob = $opnbalamt;
            }
        } else $ob = $opnbalamt;

        //echo'<pre>';print_r($filter_ledg_array);echo"</pre>";
        //echo'<pre>';print_r($filter_ledg_array);echo"</pre>";

        $json['fromdate'] = $fromdate;
        $json['todate'] = $todate;
        $json['organisation'] = $organisation;
        $json['companynm'] = $companynm;
        $json['ob'] = number_format((float)$ob, 2, '.', '');
        if (isset($filter_ledg_array)) $json['filter_ledg_array'] = $filter_ledg_array;
        $encodeddata = json_encode($json);
        return $encodeddata;
    }

    public function getGeneralLedgerstatement($from_date, $to_date, $orgns, $cust_id)
    {
        $empid = $_SESSION['ERP_SESS_ID'];
        $fromdate = date("d-m-Y", strtotime($from_date));
        $todate = date("d-m-Y", strtotime($to_date));
        //$organisation=$this->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
        $companynm = $this->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$cust_id");

        if ($orgns == 1000) {
            $orgstmt66 = "";
            $orgstmt1 = "";
            $orgstmt2 = "";
            $orgstmt6 = "";
            $orgstmt4 = "";
            $orgstmt5 = "";
            $opnbalamt = $this->shownamefromidAlt("SUM(opnbalamt) AS opnbalamt", "fin_opening_balance", "opnbalfor=$cust_id AND opnbal_date<'$from_date'");
            $organisation = "All";
        } else {
            $orgstmt66 = "AND b.org_id=$orgns";
            $orgstmt1 = "AND a.org_id=$orgns";
            $orgstmt2 = "AND b.org_nm=$orgns";
            $orgstmt4 = "AND orgnsn=$orgns";
            $orgstmt5 = "AND a.orgnsn_name=$orgns";
            $orgstmt6 = "AND b.organisation=$orgns";
            $opnbalamt = $this->shownamefromidAlt("opnbalamt", "fin_opening_balance", "opnbalfor=$cust_id AND orgnsn=$orgns AND opnbal_date<'$from_date'");
            $organisation = $this->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
        }

        if ($opnbalamt == "") $opnbalamt = 0;
        $opening_balamnt = $opnbalamt;
        $ledgrres = $this->mysqli->query("SELECT * FROM (
									    	(SELECT 3 AS type, b.id, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate, NULL AS invtype, b.employee_name AS particulars FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id WHERE   b.finl_aprvl='1' $orgstmt6 AND a.expense_reasons=$cust_id)									    	
									    	
                                            UNION ALL
									    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=$cust_id AND dc_typ=1))
									    	
                                            UNION ALL
									    	(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=1 $orgstmt1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=$cust_id AND dc_typ=2))
									    	
                                            UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=$cust_id)
									    	
                                            UNION ALL
										    (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=$cust_id)

                                            UNION ALL
										    (SELECT 60 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt66 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id=$cust_id)
									    	
                                            UNION ALL
										    (SELECT 60 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat='2' $orgstmt66 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id=$cust_id)
									    	
                                            UNION ALL
									    	(SELECT 7 AS type, id, 'Opening Balance' AS invoice_no, CASE WHEN amt_type='Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr, CASE WHEN amt_type='Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr, opnbal_date AS createddate, NULL AS invtype, NULL AS particulars FROM fin_opening_balance WHERE status='1' $orgstmt4 AND opnbalfor=$cust_id AND opnbal_date>='$from_date')

									    	UNION ALL
									    	(SELECT 10 AS type, a.id, 'epf employee' AS invoice_no, NULL AS cr, b.epf AS dr, a.created_on AS createddate, b.emp_id, a.epf_employee FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id WHERE a.status='1' $orgstmt2 AND a.f_appr='3' AND b.epf>0 AND a.epf_employee=$cust_id)
									    	
                                            UNION ALL
									    	(SELECT 11 AS type, a.id, 'esi employee' AS invoice_no, NULL AS cr, b.esi_emye AS dr, a.created_on AS createddate, b.emp_id, a.esi_employee FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id WHERE a.status='1' $orgstmt2 AND a.f_appr='3' AND b.esi_emye>0 AND a.esi_employee=$cust_id)
									    	
                                            UNION ALL
									    	(SELECT 12 AS type, a.id, 'esi employer' AS invoice_no, NULL AS cr, b.esi_empr AS dr, a.created_on AS createddate, b.emp_id, a.esi_employer FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id WHERE a.status='1' $orgstmt2 AND a.f_appr='3' AND b.esi_empr>0 AND a.esi_employer=$cust_id)
									) results
									ORDER BY createddate ASC");
        while ($ledgrrec = $ledgrres->fetch_assoc()) {
            $ledg = $ledgrrec;
            $adjid = $ledg['id'];
            $aeinvtyp = $ledg['invtype'];
            $aesupid = $ledg['particulars'];
            //========for Adjustment entry========
            if ($ledg['type'] == 5) {
                if ($ledg['dr'] != NULL) {
                    $dbcnt = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                    if ($dbcnt > 1) {
                        $ledg['dr'] = $this->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$cust_id");
                    }
                } else if ($ledg['cr'] != NULL) {
                    $cdcnt = $this->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                    if ($cdcnt > 1) {
                        $ledg['cr'] = $this->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$cust_id");
                    }
                }

                //particulars

                $subtypeqry = $this->getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=$aeinvtyp", "", "");
                while ($subtyperec = $subtypeqry->fetch_assoc()) {
                    $subtypenm = $subtyperec['subtypenm'];
                    $subtypenm = ucwords(strtolower($subtypenm));
                    $lnkwith = $subtyperec['lnkwith'];
                    $col_nm = $subtyperec['col_nm'];
                }

                if ($col_nm != '' && $lnkwith != '') {
                    $supplier_name = $this->shownamefromidAlt($col_nm, $lnkwith, "id=$aesupid");
                    $supplier_name = ucwords(strtolower($supplier_name));
                } else {
                    $supplier_name = '';
                }
                $ledg['particular_name'] = $supplier_name;
            }
            //========for Adjustment entry========
            else if ($ledg['type'] == 3) {
                $supplier_name = $this->shownamefromidAlt("fullname", "mstr_emp", "id=$aesupid");
                $ledg['particular_name'] = $supplier_name;
            } else if ($ledg['type'] == 6) {
                $supplier_name = $this->shownamefromidAlt("accnm", "fin_bankaccount", "id=$aesupid");
                $ledg['particular_name'] = $supplier_name;
            } else if ($ledg['type'] == 10 || $ledg['type'] == 11 || $ledg['type'] == 12) {
                $empname = ucwords(strtolower($this->shownamefromidAlt("fullname", "mstr_emp", "id=$aeinvtyp")));
                $ledg['particular_name'] = $empname;
            }

            $dr = $ledg['dr'];
            $cr = $ledg['cr'];
            $ledg['bal'] = $opening_balamnt + $ledg['cr'] - $ledg['dr'];
            $ledg_array[] = $ledg;
            $opening_balamnt = $ledg['bal'];
            unset($ledg);
        }
        $count_ledgarray = count($ledg_array);


        if ($count_ledgarray > 0) {
            $filteredkeys = array();
            $obarray = array();
            foreach ($ledg_array as $kk => $la) {
                if (strtotime($la['createddate']) >= strtotime($from_date) && strtotime($la['createddate']) <= strtotime($to_date)) {
                    $filteredkeys[] = $kk;
                    $filter_ledg_array[] = $la;
                }
                if (strtotime($la['createddate']) < strtotime($from_date)) {
                    $obarray[] = $la;
                }
            }

            if (count($obarray) > 0) {
                $end_obarray = end($obarray);
                $ob = $end_obarray['bal'];
            } else {
                $ob = $opnbalamt;
            }
        } else $ob = $opnbalamt;

        $json['fromdate'] = $fromdate;
        $json['todate'] = $todate;
        $json['organisation'] = $organisation;
        $json['companynm'] = $companynm;
        $json['ob'] = number_format((float)$ob, 2, '.', '');
        if (isset($filter_ledg_array)) $json['filter_ledg_array'] = $filter_ledg_array;
        $encodeddata = json_encode($json);
        return $encodeddata;
    }

    public function getGSTstatement($from_date, $to_date, $orgns, $tin_no = '')
    {
        $empid = $_SESSION['ERP_SESS_ID'];
        $fromdate = date("d-m-Y", strtotime($from_date));
        $todate = date("d-m-Y", strtotime($to_date));

        if ($orgns == 1000) {
            $orgstmt1 = "";
            $orgstmt2 = "";
            $orgstmt6 = "";
            $orgstmt4 = "";
            $orgstmt5 = "";
            //$opnbalamt=$this->shownamefromidAlt("SUM(opnbalamt) AS opnbalamt","fin_opening_balance","opnbalfor=$cust_id AND opnbal_date<'$from_date'");
            $organisation = "All";
        } else {
            $orgstmt1 = "AND a.org_id=$orgns";
            $orgstmt2 = "AND a.org=$orgns";
            $orgstmt4 = "AND a.orgid=$orgns";
            $orgstmt5 = "AND c.organisation=$orgns";
            $orgstmt6 = "AND e.organisation=$orgns";
            //$opnbalamt=$this->shownamefromidAlt("opnbalamt","fin_opening_balance","opnbalfor=$cust_id AND orgnsn=$orgns AND opnbal_date<'$from_date'");
            $organisation = $this->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
        }

        $ledgrres = $this->mysqli->query("SELECT * FROM (
				(SELECT 1 AS type, a.id, NULL AS po_id, a.challan_no AS invoice_no, d.supplier_name AS username,
				SUM(c.igstamnt) as totigst, SUM(c.cgstamnt) AS totcgst, SUM(c.sgstamnt) AS totsgst, 
				CASE WHEN a.is_tcs=1 THEN b.billed_tot 
				ELSE SUM(c.totl) 
				END AS invamnt,
                
                 SUM(c.total) AS taxableamnt, SUM(c.gstamnt) AS ipgst, NULL AS opgst, a.challan_dt AS createddate, 'Supplier' AS invtype, d.sup_tin_no AS gstno, d.bilstate, f.gst_no AS orggst, f.sid AS orgsid 
				FROM fin_inv_proc_supplier a 
				RIGHT JOIN fin_inv_proc_supplier_tcs b ON a.id=b.sup_id 
				RIGHT JOIN fin_inv_proc_meterial c ON a.id=c.inv_supplier_id
				LEFT JOIN prj_supplier d ON a.suplr_id=d.id 
				LEFT JOIN prj_po_order e ON a.po_no=e.po_no
				LEFT JOIN pur_address f ON e.bill_addrss_id=f.id
				WHERE a.apv_status='1' AND a.challan_no!='' $orgstmt1 GROUP BY type, a.id)

				UNION ALL
				(SELECT 2 AS type, a.id, NULL AS po_id, a.invno AS invoice_no, c.vendor_name AS username, SUM(b.igstamnt) as totigst, SUM(b.cgstamnt) AS totcgst, SUM(b.sgstamnt) AS totsgst, SUM(b.totl) AS invamnt, SUM(b.amnt) AS taxableamnt, (SUM(b.igstamnt)+SUM(b.cgstamnt)+SUM(b.sgstamnt)) AS ipgst, NULL AS opgst, a.userdt AS createddate, a.invtype, c.tin_no AS gstno, c.bilstate, d.gst_no AS orggst, d.sid AS orgsid FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id=b.voucher_id LEFT JOIN prj_vendor c ON a.vendornm=c.id LEFT JOIN pur_address d ON (a.org=d.org_id AND a.billstate=d.sid AND d.addrss_type='Billing Address') WHERE a.status=1 $orgstmt2 GROUP BY type, a.id)

				UNION ALL
				(SELECT 3 AS type, a.id, NULL AS po_id, a.invno AS invoice_no, c.transport_name AS username, SUM(b.igstamnt) as totigst, SUM(b.cgstamnt) AS totcgst, SUM(b.sgstamnt) AS totsgst, SUM(b.totalamnt) AS invamnt, SUM(b.amnt) AS taxableamnt, (SUM(b.igstamnt)+SUM(b.cgstamnt)+SUM(b.sgstamnt)) AS ipgst, NULL AS opgst, a.userdate AS createddate, 'Transporter' AS invtype, c.gstin AS gstno, c.bilstate, d.gst_no AS orggst, d.sid AS orgsid  
		    	FROM transport_entry a 
		    	RIGHT JOIN transport_details b ON a.id=b.trans_inv_id
		    	RIGHT JOIN prj_transport c ON a.transporter=c.id
		    	LEFT JOIN pur_address d ON (a.org=d.org_id AND a.billstate=d.sid AND d.addrss_type='Billing Address')
		    	WHERE a.status='1' $orgstmt2 GROUP BY type, a.id)

		    	UNION ALL
		    	(SELECT 5 AS type, a.id, NULL AS po_id, a.invc_no, b.companynm AS username, SUM(c.igstamnt) as totigst, SUM(c.cgstamnt) AS totcgst, SUM(c.sgstamnt) AS totsgst, a.total_amount AS invamnt, SUM(c.amount) AS taxableamnt, SUM(c.ttlgstamnt) AS ipgst, NULL AS opgst, a.suplr_dt AS createddate, 'Local Supplier' AS invtype, b.gstin AS gstno, b.bilstate, a.gstin AS orggst, a.stateid AS orgsid FROM exp_suplr_bill_entry a LEFT JOIN fin_local_supplier b ON a.suplr_comp_nm=b.id RIGHT JOIN exp_splrbill_amount_dtl c ON c.splrbllentryid=a.id WHERE a.invc_no!='' AND a.status='1' $orgstmt4 GROUP BY type, a.id)

				UNION ALL
				(SELECT 6 AS type, f.id, NULL AS po_id, f.pmt_no AS invoice_no, g.accnm AS username, NULL as totigst, NULL AS totcgst, NULL AS totsgst, e.gst_req_amt AS invamnt, NULL AS taxableamnt, e.gst_req_amt AS ipgst, NULL AS opgst, a.payreqdt AS createddate, a.payreqfor AS invtype, NULL AS gstno, NULL AS bilstate, e.gstnum AS orggst, e.state_nm AS orgsid 
					FROM fin_payment_request a
					LEFT JOIN fin_payment_entry_gst e ON a.id=e.pay_rqst_id 
					LEFT JOIN fin_payment_entry f ON e.payent_id=f.id  
					LEFT JOIN fin_bankaccount g ON g.id=f.bankacc_id  
					LEFT JOIN mstr_emp d ON a.reqbyid=d.id 
					WHERE f.pay_approval_stat='2' $orgstmt6 GROUP BY type, a.id)

		    	UNION ALL
		    	(SELECT 11 AS type, a.id, d.po_id, a.invoice_no, b.companynm AS username, SUM(d.igst_amt) as totigst, SUM(d.cgst_amt) AS totcgst, SUM(d.sgst_amt) AS totsgst, a.challan_amount AS invamnt, SUM(d.amount) AS taxableamnt, NULL AS ipgst, SUM(d.total_gst) AS opgst, a.invoice_date AS createddate, 'Manufacture Debtor' AS invtype, b.gstin AS gstno, b.bilstate, f.gst_no AS orggst, f.sid AS orgsid FROM dd_crmwtp_dispatch_details a LEFT JOIN fin_customers b ON a.customer=b.id LEFT JOIN dd_crmwtp_po_details c ON a.so_no=c.ref_id LEFT JOIN dd_crmwtp_po_items d ON d.po_id=c.id LEFT JOIN pur_address f ON c.company_address=f.id WHERE a.invoice_no!='' AND a.dispatch_status='1' $orgstmt5 GROUP BY type, a.id)
		) results
		ORDER BY createddate ASC");

        while ($ledgrrec = $ledgrres->fetch_assoc()) {
            $orggst = $ledgrrec['orggst'];
            if ($orggst == "") continue;
            $gstwiseledg_array[$orggst][] = $ledgrrec;
        }

        //echo'<pre>';print_r($gstwiseledg_array);echo"</pre>";

        foreach ($gstwiseledg_array as $orggst => $gstwiserec) {
            $opening_balamnt = 0;
            $ipgst = 0;
            $opgst = 0;
            foreach ($gstwiserec as $gstinvlist) {
                $ledg = $gstinvlist;
                $opgst = $gstinvlist['opgst'];
                $ipgst = $gstinvlist['ipgst'];
                $ledg['cumm'] = $opening_balamnt + $ipgst - $opgst;

                if ($gstinvlist['type'] == 11) {
                    $po_id = $gstinvlist['po_id'];
                    $disptchid = $gstinvlist['id'];
                    //$material_id=$this->shownamefromidAlt("material_id","prj_organisation","id=$orgns");
                    $tot_taxableamnt = 0;
                    $totigst = 0;
                    $totcgst = 0;
                    $totsgst = 0;

                    //===========new==========
                    $disdtlres = $this->mysqli->query("SELECT a.material_id, a.dispatch_qty, b.rate, b.igst, b.cgst, b.sgst FROM dd_crmwtp_dispatch_items a LEFT JOIN dd_crmwtp_po_items b ON a.material_id=b.material_id WHERE a.dispatch_id=$disptchid AND b.po_id=$po_id");
                    while ($disdtlrec = $disdtlres->fetch_assoc()) {
                        $material_id = $disdtlrec['material_id'];
                        $dispatch_qty = $disdtlrec['dispatch_qty'];
                        $rate = $disdtlrec['rate'];
                        $igst = $disdtlrec['igst'];
                        $cgst = $disdtlrec['cgst'];
                        $sgst = $disdtlrec['sgst'];
                        $taxableamnt = ($dispatch_qty * $rate);
                        if ($igst == 0) {
                            $totigst += 0;
                            $totcgst += $taxableamnt * $cgst / 100;
                            $totsgst += $taxableamnt * $sgst / 100;
                        } else {
                            $totigst += $taxableamnt * $igst / 100;
                            $totcgst += 0;
                            $totsgst += 0;
                        }
                        $tot_taxableamnt += $taxableamnt;
                    }
                    //===========new==========

                    /*$disdtlres=$this->mysqli->query("SELECT material_id, dispatch_qty FROM dd_crmwtp_dispatch_items WHERE dispatch_id=$disptchid");
					while($disdtlrec=$disdtlres->fetch_assoc()){
						$material_id=$disdtlrec['material_id'];
						$dispatch_qty=$disdtlrec['dispatch_qty'];
						$disdtlcalres=$this->mysqli->query("SELECT rate, igst, cgst, sgst FROM dd_crmwtp_po_items WHERE po_id=$po_id AND material_id=$material_id");
						while($disdtlcalrec=$disdtlcalres->fetch_assoc()){
							$rate=$disdtlcalrec['rate'];
							$igst=$disdtlcalrec['igst'];
							$cgst=$disdtlcalrec['cgst'];
							$sgst=$disdtlcalrec['sgst'];
							$taxableamnt=($dispatch_qty*$rate);
							if($igst==0){
								$totigst+=0;
								$totcgst+=$taxableamnt*$cgst/100;
								$totsgst+=$taxableamnt*$sgst/100;
							}else{
								$totigst+=$taxableamnt*$igst/100;
								$totcgst+=0;
								$totsgst+=0;
							}
							$tot_taxableamnt+=$taxableamnt;
						}
					}*/

                    $ledg['totigst'] = $totigst;
                    $ledg['totcgst'] = $totcgst;
                    $ledg['totsgst'] = $totsgst;
                    $ledg['opgst'] = $ledg['totgst'] = $totigst + $totcgst + $totsgst;
                    $ledg['taxableamnt'] = $tot_taxableamnt;
                    $ledg['cumm'] = $opening_balamnt - $ledg['opgst'];
                } else if ($gstinvlist['type'] == 6) {
                    $ledg['totgst'] = $ledg['ipgst'];
                } else {
                    $ledg['ipgst'] = $ledg['totgst'] = $ledg['totigst'] + $ledg['totcgst'] + $ledg['totsgst'];
                }


                $ledg_array[$orggst][] = $ledg;
                $opening_balamnt = $ledg['cumm'];
                unset($ledg);
            }
        }

        $count_ledgarray = count($ledg_array);


        $filter_ledg_array = $ledg_array;
        $ob = $opnbalamt;

        $json['fromdate'] = $fromdate;
        $json['todate'] = $todate;
        $json['organisation'] = $organisation;
        //$json['companynm']=$companynm;
        $json['ob'] = number_format((float)$ob, 2, '.', '');
        if (isset($filter_ledg_array)) $json['filter_ledg_array'] = $filter_ledg_array;
        $encodeddata = json_encode($json);
        return $encodeddata;
    }

    public function formatIndianCurrencySP($amount, $style)
    {
        $amount = number_format((float)$amount, 2, '.', '');

        // Split into the whole number and decimal parts
        $parts = explode('.', $amount);
        $wholeNumber = $parts[0];
        $decimalPart = isset($parts[1]) ? '.' . $parts[1] : '';

        // Format the digits according to Indian grouping system
        $lastThreeDigits = substr($wholeNumber, -3);
        $remainingDigits = substr($wholeNumber, 0, -3);

        if ($remainingDigits != '') {
            $remainingDigits = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remainingDigits);
            $formattedAmount = $remainingDigits . ',' . $lastThreeDigits;
        } else {
            $formattedAmount = $lastThreeDigits;
        }
        if ($style == '1') {
            return '₹ ' . $formattedAmount . $decimalPart;
        } else {
            return 'sree';
        }
    }
    public function getStsandStsdtlsStyle($status)
    {
        if ($status == 0) {
            $ststyle = 'penstyles';
            $stsbatch = 'badgepending';
            $detststyle = 'pensdatasts';
        } else if ($status == 2) {
            $ststyle = 'initialstyle';
            $stsbatch = 'badgereview';
            $detststyle = 'initialdatasts';
        } else if ($status == 6) {
            $ststyle = 'canstyle';
            $detststyle = 'candatasts';
            $stsbatch = 'badgecancelled';
        } else if ($status == 1) {
            $ststyle = 'appstyle';
            $detststyle = 'appdatasts';
            $stsbatch = 'badgeapproved';
        } else if ($status == 3) {
            $ststyle = 'rchkstyles';
            $detststyle = 'rchksdatasts';
            $stsbatch = 'badgepending';
        } else if ($status == 4) {
            $ststyle = 'hldstyles';
            $detststyle = 'hldsdatasts';
            $stsbatch = 'badgereview';
        } else if ($status == 101) { //form not submited sts (for specific need)
            $ststyle = 'notststyles';
            $stsbatch = 'badgepending';
            $detststyle = 'notsdatasts';
        }
        return array(
            "ststyle" => $ststyle,
            "stsbatch" => $stsbatch,
            "detststyle" => $detststyle,
        );
    }

    public function getAllemployeedetailsRsp($employeeid, $isExcelExport = false)
    {
        if ($employeeid == '0') {
            return 'Other';
        }

        $query = "SELECT x.id AS empID, x.position AS desig, y.fullname AS name, d.dept_name, x.employee_id, y.status  FROM hr_employee_service_register x  JOIN mstr_emp y ON x.emp_name = y.id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id = 0 AND y.id = '$employeeid' 
        UNION 
        SELECT x.id AS empID, x.position AS desig, x.emp_name AS name, d.dept_name, x.employee_id, y.status  FROM hr_employee_service_register x  JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id <> 0 AND y.id = '$employeeid' ";

        $result = $this->mysqli->query($query);

        if ($result && $fetch = $result->fetch_object()) {
            $statusDisplay = ($fetch->status == '1') ? '' : ($isExcelExport ? '(Resigned Employee)' : '<span style="color: red; font-weight: bold;">(Resigned Employee)</span>');

            return $fetch->name . ' (' . $fetch->desig . ', ' . $fetch->dept_name . ', ' . $fetch->employee_id . ') ' . $statusDisplay;
        }
        return null;
    }

    public function getAllemployeedetailsRspDown($employeeid)
    {
        if ($employeeid == '0') {
            return [
                'name'    => 'Other',
                'details' => '',
                'status'  => null
            ];
        }

        $query = "SELECT x.id AS empID, x.position AS desig, y.fullname AS name, d.dept_name, x.employee_id, y.status  
                  FROM hr_employee_service_register x  
                  JOIN mstr_emp y ON x.emp_name = y.id  
                  JOIN hr_department d ON x.department_id = d.id  
                  WHERE x.ref_id = 0 AND y.id = '$employeeid' 
                  UNION 
                  SELECT x.id AS empID, x.position AS desig, x.emp_name AS name, d.dept_name, x.employee_id, y.status  
                  FROM hr_employee_service_register x  
                  JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id  
                  JOIN hr_department d ON x.department_id = d.id  
                  WHERE x.ref_id <> 0 AND y.id = '$employeeid'";

        $result = $this->mysqli->query($query);

        if ($result && $fetch = $result->fetch_object()) {

            $empName = $fetch->name;
            $details = '(' . $fetch->desig . ', ' . $fetch->dept_name . ', ' . $fetch->employee_id . ')';

            $statusDisplay = ($fetch->status == '1')
                ? ''
                : '(Resigned Employee)';

            return [
                'name'    => $empName,
                'details' => $details,
                'status'  => $statusDisplay
            ];
        }

        return null;
    }


    public function getApproverAndApprovalDt($submoduleMainTable, $id)
    {
        $finalAprpDtls = [];

        if ($submoduleMainTable == 'exp_journal_entry') {
            $isnew = $this->shownamefromidAlt("is_new", "exp_journal_entry", "id='$id'");
            if ($isnew == '1') {
                $sql = " SELECT x.created_on, y.fullname FROM exp_journal_approval_new x INNER JOIN mstr_emp y ON x.aprvl_id = y.id WHERE x.jrnl_id='$id' AND x.aprvl_stg='3' ORDER BY x.id DESC LIMIT 1";
                $result = $this->mysqli->query($sql);
                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_object();
                    $finalAprpDtls[] = $row->created_on;
                    $finalAprpDtls[] = $row->fullname;
                }
            } else {
                $sql = " SELECT fin_emp_status, fin_emp_appv_dt, fin_emp_id, fin_hd_status, fin_hd_appv_dt, fin_hd_id FROM exp_journal_approval WHERE journal_id='$id' ";
                $result = $this->mysqli->query($sql);
                if ($result && ($row = $result->fetch_object())) {

                    if ($row->fin_hd_status != '0') {
                        $finalAprpDtls[] = $row->fin_hd_appv_dt;
                        $finalAprpDtls[] = $this->shownamefromidAlt("fullname", "mstr_emp", "id='{$row->fin_hd_id}'");
                    } elseif ($row->fin_emp_status != '0') {
                        $finalAprpDtls[] = $row->fin_emp_appv_dt;
                        $finalAprpDtls[] = $this->shownamefromidAlt("fullname", "mstr_emp", "id='{$row->fin_emp_id}'");
                    }
                }
            }
        } elseif ($submoduleMainTable == 'adjustment_entry') {
            $sql = " SELECT b.createdDt, a.fullname FROM adjustment_actn_history b LEFT JOIN mstr_emp a ON a.id = b.CreatedBy WHERE b.adj_id='$id' AND b.status='1' ORDER BY b.id DESC LIMIT 1 ";
            $result = $this->mysqli->query($sql);
            if ($result && $result->num_rows > 0) {

                $rowc = $result->fetch_object();
                $finalAprpDtls[] = $rowc->createdDt;
                $finalAprpDtls[] = $rowc->fullname;
            } else {
                $sql2 = " SELECT x.approval_date, y.fullname FROM adjustment_entry x INNER JOIN mstr_emp y ON x.approved_by = y.id WHERE x.id='$id' AND x.status='1' ";
                $result2 = $this->mysqli->query($sql2);
                if ($result2 && ($fetchp3 = $result2->fetch_object())) {
                    $finalAprpDtls[] = $fetchp3->approval_date;
                    $finalAprpDtls[] = $fetchp3->fullname;
                }
            }
        } elseif ($submoduleMainTable == 'fin_payment_entry') {
            $sql = " SELECT x.sec_apprv_date, y.fullname FROM fin_payment_entry x INNER JOIN mstr_emp y ON x.sec_apprv = y.id WHERE x.id='$id' ";
            $result = $this->mysqli->query($sql);
            if ($result && $result->num_rows > 0) {
                $rowc = $result->fetch_object();
                $finalAprpDtls[] = $rowc->sec_apprv_date;
                $finalAprpDtls[] = $rowc->fullname;
            }
        } elseif ($submoduleMainTable == 'fin_direct_payments') {
            $sql = " SELECT b.createdDt, a.fullname FROM fin_direct_payments_his b LEFT JOIN mstr_emp a ON a.id = b.createdBy WHERE b.directPayid='$id' AND b.status='1' ORDER BY b.id DESC LIMIT 1 ";
            $result = $this->mysqli->query($sql);
            if ($result && $result->num_rows > 0) {

                $rowc = $result->fetch_object();
                $finalAprpDtls[] = $rowc->createdDt;
                $finalAprpDtls[] = $rowc->fullname;
            } else {
                $finalAprpDtls[] = 'Not Available';
                $finalAprpDtls[] = 'Not Available';
            }
        } elseif ($submoduleMainTable == 'prj_penalty_dtls') {
            $sql = " SELECT y.created_on, z.fullname FROM prj_penalty_history_dtls y LEFT JOIN mstr_emp z ON y.created_by = z.id WHERE y.penalty_id='$id' ";
            $result = $this->mysqli->query($sql);
            if ($result && $result->num_rows > 0) {
                $rowc = $result->fetch_object();
                $finalAprpDtls[] = $rowc->created_on;
                $finalAprpDtls[] = $rowc->fullname;
            }
        } elseif ($submoduleMainTable == 'prj_waveoff') {
            $sql = " SELECT y.created_on, z.fullname FROM prj_waveoff_history_dtls y LEFT JOIN mstr_emp z ON y.created_by = z.id WHERE y.waveoff_id='$id' ";
            $result = $this->mysqli->query($sql);
            if ($result && $result->num_rows > 0) {
                $rowc = $result->fetch_object();
                $finalAprpDtls[] = $rowc->created_on;
                $finalAprpDtls[] = $rowc->fullname;
            }
        }

        return $finalAprpDtls;
    }

    // Sreedhar Newy funcation for dynamic name 
    // Sreedhar Newy funcation for dynamic name 
    public function getGroupingSubtypeName($ityp, $nameId)
    {
        $ityp = (int)$ityp;
        $nameId = (int)$nameId;

        if ($ityp <= 0 || $nameId <= 0) {
            return 'No Head Avilable';
        }

        $recordSet = $this->mysqli->query("SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '$ityp' LIMIT 1");

        if (!$recordSet) {
            return "Record Set Error";
        }

        if ($recordSet->num_rows == 0) {
            return 'In-Valid Request';
        }

        $subtype = $recordSet->fetch_assoc();

        $lnkwith = $subtype['lnkwith'] ?? '';
        $col_nm = $subtype['col_nm'] ?? '';

        if ($lnkwith == '' || $col_nm == '') {
            return 'Individual';
        }

        if ($lnkwith == 'fin_gst_slab') {

            $query = $this->mysqli->query("SELECT `$col_nm` FROM `$lnkwith` WHERE id = '$nameId' AND status = '1' LIMIT 1");

            if (!$query) {
                return "Record Set Error";
            }

            if ($query->num_rows == 0) {
                return 'Party Name Not Found';
            }

            $row = $query->fetch_assoc();

            return $row[$col_nm] ?? '';
        }

        if ($lnkwith == 'mstr_emp') {

            $query = $this->mysqli->query("SELECT  x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0  AND y.id = '$nameId' 
        UNION
        SELECT  x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0  AND y.id = '$nameId'  LIMIT 1 ");

            if (!$query) {
                return "Record Set Error";
            }

            if ($query->num_rows == 0) {
                return 'Party Name Not Found';
            }

            $row = $query->fetch_assoc();

            $fullname = $row['name'] ?? '';
            $position = $row['position'] ?? '';
            $employee_id = $row['employee_id'] ?? '';
            $dept_name = $row['dept_name'] ?? '';
            $employeeStatus = (int)($row['status'] ?? 1);

            if ($fullname == '') {
                return 'Full Name Not Avilable';
            }

            $statusText = '';

            if ($employeeStatus === 0) {
                $statusText = ' - Inactive';
            } elseif ($employeeStatus === 2) {
                $statusText = ' - Blocked';
            }

            return "$fullname - $position, ($employee_id), ($dept_name)$statusText";
        }

        $pan_col = '';
        $tan_col = '';
        $tin_col = '';

        $columns = $this->mysqli->query("SHOW COLUMNS FROM `$lnkwith`");

        if (!$columns) {
            return "Column Set Error";
        }

        while ($col = $columns->fetch_assoc()) {

            $colname = strtolower($col['Field']);

            if (in_array($colname, ['pan', 'supplier_pan', 'vendor_pan']) && $pan_col == '') {
                $pan_col = $col['Field'];
            }

            if (in_array($colname, ['tan', 'supplier_tan', 'tsnprt_tan', 'vendor_tan']) && $tan_col == '') {
                $tan_col = $col['Field'];
            }

            if (in_array($colname, ['gstin', 'sup_tin_no', 'tin_no']) && $tin_col == '') {
                $tin_col = $col['Field'];
            }
        }

        if ($pan_col == '' || $tan_col == '' || $tin_col == '') {

            $query = $this->mysqli->query("SELECT `$col_nm` FROM `$lnkwith` WHERE id = '$nameId' LIMIT 1");

            if (!$query) {
                return "Record Set Error";
            }

            if ($query->num_rows == 0) {
                return 'No Record Found';
            }

            $row = $query->fetch_assoc();

            return $row[$col_nm] ?? 'Party Name Not Found';
        }

        $statusCondition = '';

        if ($lnkwith == 'prj_vendor') {
            $statusCondition = "AND vendor_status = '1'";
        } elseif ($lnkwith == 'prj_supplier') {
            $statusCondition = "AND sup_status = '1'";
        } elseif ($lnkwith == 'prj_transport') {
            $statusCondition = "AND tport_status = '1'";
        } elseif ($lnkwith == 'fin_customers') {
            $statusCondition = "AND cust_status = '1'";
        } elseif ($lnkwith == 'prj_creditor') {
            $statusCondition = "AND cred_status = '1'";
        }

        $query = $this->mysqli->query("SELECT `$col_nm`, `$pan_col` AS pan, `$tan_col` AS tan, `$tin_col` AS tin, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt FROM `$lnkwith` WHERE id = '$nameId' AND status = '1' $statusCondition LIMIT 1 ");

        if (!$query) {
            return "Record Set Error";
        }

        if ($query->num_rows == 0) {
            return '';
        }

        $row = $query->fetch_assoc();

        $partyName = $row[$col_nm] ?? '';

        if (($row['pan_or_tan_prefer'] ?? 0) == 0) {
            $panTan = $row['pan'] ?? '';
        } else {
            $panTan = $row['tan'] ?? '';
        }

        $tin = $row['tin'] ?? '';

        $state = '';
        $state_id = (int)($row['supplyplace'] ?? 0);

        if ($state_id > 0) {

            $stateQuery = $this->mysqli->query("SELECT sname FROM prj_state WHERE id = '$state_id' LIMIT 1");

            if ($stateQuery && $stateQuery->num_rows > 0) {
                $stateRow = $stateQuery->fetch_assoc();
                $state = $stateRow['sname'] ?? '';
            }
        }

        $phone = $row['bilphone'] ?? '';
        $dept = $row['dprtmnt'] ?? '';

        return "$partyName (PAN: $panTan / TIN: $tin / State: $state / Phone: $phone / Dept: $dept)";
    }
}
