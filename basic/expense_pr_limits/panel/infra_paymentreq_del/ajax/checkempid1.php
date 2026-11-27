<?php 
    require_once('../../../../auth.php');
    require_once('../../../../config.php');
    include "../dbFunctions.php";
    $db = new Dbfunctions($con);
?>
<?php
    if(isset($_POST['s_nm'])) {
        $nm = $_POST['s_nm'];
        $sql = "SELECT * from hr_assign_department where empname_id=$nm";
        $res = mysqli_query($con, $sql);
        if(mysqli_num_rows($res) > 0) 
        {
            $row = mysqli_fetch_object($res);
            $empcode = $row->emp_cre_id;   
            $dept = $row->department_id;   
        }else{
            $empcode = "NA";
            $dept = "NA";   
        }
        $deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$nm' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$nm')");
        $fetchdept = mysqli_fetch_object($deptquery);
        $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
        $fetchdptnm = mysqli_fetch_object($dptnmquery);
        $department = $fetchdptnm->dept_name;


        $infrpay = mysqli_query($con,"SELECT SUM(y.amount) AS d_amount FROM exp_payment_request x,exp_expenditure y WHERE x.id= y.payreq_id AND req_for_emp_code='$empcode' AND dept_id='$fetchdept->department_id'");
        if (mysqli_num_rows($infrpay)>0)
        {
            $fetch_infra = mysqli_fetch_object($infrpay);
            $d_amount = $fetch_infra->d_amount;
        }else{
            $d_amount = 0;
        }

        
        echo $empcode.'*'.$department.'*'.$fetchdept->department_id;
    }
?>
<?php
    if(isset($_POST['actoid'])) {
        $nm = $_POST['actoid'];
        
        $sql = "SELECT * from hr_assign_department where empname_id=$nm";
        $res = mysqli_query($con, $sql);
        if(mysqli_num_rows($res) > 0) 
        {
            $row = mysqli_fetch_object($res);
            $empcode = $row->emp_cre_id;   
            $dept = $row->department_id;   
        }else{
            $empcode = "NA";
            $dept = "NA";   
        }
        $deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$nm' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$nm')");
        $fetchdept = mysqli_fetch_object($deptquery);
        $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
        $fetchdptnm = mysqli_fetch_object($dptnmquery);
        $department = $fetchdptnm->dept_name;


        $infrpay = mysqli_query($con,"SELECT SUM(y.amount) AS d_amount FROM exp_payment_request x,exp_expenditure y WHERE x.id= y.payreq_id AND req_for_emp_code='$empcode' AND dept_id='$fetchdept->department_id' AND x.is_approve_show !='6'");
        $infrpay1 = mysqli_query($con,"SELECT x.id FROM exp_payment_request x,exp_expenditure y WHERE x.id= y.payreq_id AND req_for_emp_code='$empcode' AND dept_id='$fetchdept->department_id'AND x.is_approve_show !='6'");
        if (mysqli_num_rows($infrpay1)>0)
        {
            $fetch_infra = mysqli_fetch_object($infrpay);
            $d_amount = $fetch_infra->d_amount;
        }else{
            $d_amount = 0;
        }

        
        $sql = "SELECT crdt_amt_spcl from prj_credit_lmt_empl where emp_name_spcl=$nm and `second_is_approve`='1' ORDER BY `id` DESC LIMIT 1";
        $res = mysqli_query($con, $sql);
        if(mysqli_num_rows($res) > 0) 
        {
            $row = mysqli_fetch_object($res);
            $crdlmt = $row->crdt_amt_spcl;   
        }else{
            $crdlmt = "NA";
            $sql = "SELECT x.id as empID,x.date_of_joining,x.total_ctc, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$nm' UNION (SELECT x.id as empID,x.date_of_joining,x.total_ctc, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$nm')";
            $res = mysqli_query($con, $sql);
            $row = mysqli_fetch_object($res);
            $ctc = $row->total_ctc;
            $doj = $row->date_of_joining;

            $from=date_create(date('Y-m-d'));
            $to=date_create($doj);
            $diff=date_diff($to,$from);
            $days = $diff->format('%a');

            $timestamp = (86400 * $days) / 31556926;
            $expyr = number_format(floor($timestamp*100)/100,2);

            $sql1 = "SELECT * FROM prj_credit_lmt_empl WHERE '$expyr'>=`s_period` AND `second_is_approve`='1' ORDER BY `id` DESC LIMIT 1";
            $res1 = mysqli_query($con, $sql1);
            if(mysqli_num_rows($res1) > 0) 
            {
                $row1 = mysqli_fetch_object($res1);
                $percentage = $row1->s_age;   
                $crdlmt = $row1->s_age*$ctc;
            }else{
                $crdlmt = "0";
            }
        }
        $crd_limit = number_format((float)$crdlmt, 2, '.', '');
        $sql = "SELECT opnbalamt from fin_opening_balance WHERE seltypname=$nm";
        $res = mysqli_query($con, $sql);
        if(mysqli_num_rows($res) > 0) 
        {
            $row = mysqli_fetch_object($res);
            $opnbal = $row->opnbalamt;   
        }else{
            $opnbal = "NA";
        }
        $from_date="2015-01-01";
        $to_date= date("Y-m-d");
        $orgns="1000";
        $cust_id=$_POST['actoid'];
        $fmfd=date("d-m-Y",strtotime($from_date));
        $fmtd=date("d-m-Y",strtotime($to_date));
        //echo"<br>from_date=".$from_date;
        //==============use function=========
        $en_ledgdtls=$db->getEmpLedgerstatement($from_date,$to_date,$orgns,$cust_id);
        $ledgdtls=json_decode($en_ledgdtls,true);
        $fromdate=$ledgdtls['fromdate'];
        $todate=$ledgdtls['todate'];
        $organisation=$ledgdtls['organisation'];
        $companynm=$ledgdtls['companynm'];
        $ob=$ledgdtls['ob'];
        if(isset($ledgdtls['filter_ledg_array'])){
            $filter_ledg_array=$ledgdtls['filter_ledg_array'];    
        }
        if(count($filter_ledg_array)>0){
            $sl=0;
            $all_dr=0;
            $all_cr=0;
            $all_bal=0;
            foreach ($filter_ledg_array as $key => $custrec) {
                $type=$custrec['type'];
                $id=$custrec['id'];
                $invoice_no=$custrec['invoice_no'];
                if($type==6 || $type==5 || $type==3 || $type==2){
                    $particular_name=$custrec['particular_name'];
                    $reference=$invoice_no;
                }else{
                    $particular_name=$invoice_no;
                    $reference='';
                }
                $all_dr+=$dr=$custrec['dr'];
                if($dr=="")$dr='0.00';
                $all_cr+=$cr=$custrec['cr'];
                if($cr=="")$cr='0.00';
                $all_bal+=$bal=$custrec['bal'];
                $dr=number_format((float)$dr, 2, '.', '');
                $cr=number_format((float)$cr, 2, '.', '');
                $bal=number_format((float)$bal, 2, '.', '');
                $createddate=$custrec['createddate'];
                $createddate=date("d-m-Y",strtotime($createddate));
                $sl++;
                if($type==7){ 
                }else{
                } 
            }
            $all_dr=number_format((float)$all_dr, 2, '.', '');
            $all_cr=number_format((float)$all_cr, 2, '.', '');
            $all_bal=number_format((float)$all_bal, 2, '.', '');
        }else{
            $bal="0.00";
        }
        $othrpayreq = mysqli_query($con,"SELECT * FROM (
                        (SELECT 2 AS type, b.id, b.req_no AS invoice_no, NULL AS cr, b.total_amount AS dr, b.created_on AS createddate, NULL AS invtype, b.req_for AS particulars FROM infra_exp_payment_request b, `fin_payment_entry_expense` a WHERE b.req_for=$nm AND  a.`expreqno`!='' AND a.`expreqno`!=b.`req_no` AND b.is_approve_show!='1' AND b.is_approve_show!='6' AND b.created_on>='2024-01-01' GROUP BY b.req_no)
                        UNION ALL
                        (SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=0  AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=78 AND dc_typ=1 AND a.entry_date>='2024-01-01' AND nm=$nm))
                        UNION ALL
                        (SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=0 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=78 AND dc_typ=2 AND a.entry_date>='2024-01-01' AND nm=$nm))
                        UNION ALL
                        (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat!='2' AND a.trnscto='Expense' AND a.trnsc_type='Credit' AND c.transac_dt>='2024-01-01' AND b.expns_for=$nm)
                        UNION ALL
                        (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat!='2' AND a.trnscto='Expense' AND a.trnsc_type='Debit' AND c.transac_dt>='2024-01-01' AND b.expns_for=$nm)
                        UNION ALL
                        (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat!='2' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND c.transac_dt>='2024-01-01' AND b.particlr=$nm AND b.othrhd=78)
                        UNION ALL
                        (SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat!='2' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND c.transac_dt>='2024-01-01' AND b.particlr=$nm AND b.othrhd=78)
                  ) results
                  ORDER BY createddate ASC");

        
        $payasstotal_amount = 0;
        while($othrpayfetch=mysqli_fetch_object($othrpayreq))  
        {
            $payasstotal_amount += $othrpayfetch->dr;
        }
        echo $crd_limit.'*'.$bal.'*'.$payasstotal_amount.'*'.$d_amount;
    }

?>