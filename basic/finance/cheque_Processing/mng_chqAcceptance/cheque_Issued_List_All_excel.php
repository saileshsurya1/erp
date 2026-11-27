<?php 
    ob_start();
    $filename = "chequeIssue_All_List.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv");
    header("Pragma: no-cache");
    header("Expires: 0");

    require_once('../../../auth.php');
    require_once('../../../config.php'); 
    include_once('../../../approvalmatrixfunction.php');

    error_reporting(E_ALL);
    $output = fopen('php://output', 'w');
    $lineData = [ "Sl. No.","Cheque Request Number","Cheque Number","Issue Date","Valid From","Cheque Valid Upto Date","Cheque Type","Organisation","Project","Sub Project","Department","Purpose","Party/Client Name","Cheque Entry By","Cheque Entry Date","Cheque Status","Received Status","Received Date","Issued By","Acceptance Status","Other Purpose if any","Issuing Bank","Bank A/C No","Cheque Request Amount","Previous Cheque Amount","Amount"];

    fputcsv($output, $lineData);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sessionid=$_SESSION['ERP_SESS_ID'];
        $wherecon = "";
        $wherecon1 = "";
        $all_data_arr = array();

        $pdate     = date('Y-m-d');  //--current date
        $menuid    = $_REQUEST['menuid'];
        $reqNo     = $_REQUEST['reqNo'];
        $chequeNo  = $_REQUEST['chequeNo'];
        $amnt      = $_REQUEST['amnt'];
        $orgId     = $_REQUEST['orgId'];
        $prjId     = $_REQUEST['prjId'];
        $subPrjId  = $_REQUEST['subPrjId'];
        $deptmntId = $_REQUEST['deptmntId'];
        $chqTyp    = $_REQUEST['chqTyp'];
        $purposId  = $_REQUEST['purposId'];
        $prtyNmId  = $_REQUEST['prtyNmId'];
        $createdId = $_REQUEST['createdId'];
        $issueById = $_REQUEST['issueById'];
        $from_dt   = $_REQUEST['from_dt'];
        $to_dt     = $_REQUEST['to_dt'];
        $recivedId = $_REQUEST['recivedId'];
        $recive_sts= $_REQUEST['recive_sts'];
        $sts       = $_REQUEST['sts'];
        $searchall = trim($_REQUEST['searchall']);
        $tab_listdata =  $_REQUEST['tab_listdata'];

        //--Request no
        if ($reqNo != ""){
            $wherecon .= "AND x.`reqno`='$reqNo' ";
        }
        //-- Cheque Number
        if ($chequeNo != ""){
            $wherecon .= "AND x.`chqno`='$chequeNo' ";
        } 
        //--Amount 
        if ($amnt != ""){
            $wherecon .= "AND x.`amount`='$amnt' ";
        }
        //--Cheque Type
        // if ($chqTyp != "") {  
        //     if ($chqTyp == '1') {
        //         $filterchque = 'Security Deposit';
        //         $wherecon .= " AND x.`chqtyp` = '$filterchque' ";
        //     } elseif ($chqTyp == '2') {
        //         $filterchque = 'Current Cheque';
        //         $wherecon .= " AND x.`chqtyp` = '$filterchque' ";
        //     } elseif ($chqTyp == '3') {  
        //         $filterchque = 'PDC Cheque';
        //         $wherecon .= " AND x.`chqtyp` = '$filterchque' ";
        //     }
        // }
        if ($chqTyp != "") {  
            $wherecon .= " AND x.`chqtyp` = '$chqTyp' ";
        }

        //--Organisation
        if ($orgId != ""){
            $wherecon .= "AND x.organisation='$orgId' ";
        }
        //--Project 
        if ($prjId != ""){
            $wherecon .= "AND x.prj_id='$prjId' ";
        }
        //--Subproject
        if ($subPrjId != ""){
            $wherecon .= "AND x.subprj_id='$subPrjId' ";
        }
        //--Department 
        if ($deptmntId != ""){
            $wherecon .= "AND x.dprtmnt='$deptmntId' ";
        }
        //--Purpose
        if ($purposId != ""){
            $wherecon .= "AND x.prps_rl_nm = '$purposId' ";
            
        }
        //--Party Name
        if ($prtyNmId != ""){
            $wherecon .= " AND (
                CASE 
                    WHEN x.prps_typ = '0' THEN x.party_other_nm
                    WHEN x.prps_typ = '1' THEN s.supplier_name
                    WHEN x.prps_typ = '8' THEN v.vendor_name
                    ELSE ''
                END
            ) = '$prtyNmId' ";
        }
        //--craeted by 
        if ($createdId != ""){
            $wherecon .= "AND x.`created_by`='$createdId' ";
        }
        //--Issued  by 
        if ($issueById != ""){
            $wherecon .= "AND x.`chq_issueById`='$issueById' ";
        }
        //--Received  by or Accepatance By
        if ($recivedId != ""){
            $wherecon .= "AND x.`rcvdby`='$recivedId' ";
        }
        //--Receive status 
        if ($recive_sts != ""){
            $wherecon .= "AND x.`recvdstatus`='$recive_sts' ";
        }
        //-cheque status
        if ($sts != '') { 
            switch ($sts) {
                case '1': // Live or Active
                    //$wherecon .= " AND ((x.chqtyp != '1' AND x.validupto >= '$pdate') OR (x.chqtyp = '1')) AND (x.validupto IS NOT NULL OR x.validupto IS NULL);
                    //$wherecon .= " AND ((x.chqtyp != '1' AND x.validupto >= '$pdate') OR (x.chqtyp = '1')) AND (x.`chequ_cncl_retrnType` = '0' OR x.`chequ_cncl_retrnType` IS NULL)";
                    //$wherecon .= " AND (x.validupto IS NULL OR x.validupto >= '$pdate') AND (x.`chequ_cncl_retrnType` = '0' OR x.`chequ_cncl_retrnType` IS NULL)";
                    $wherecon .= " AND (x.validupto = '0000-00-00' OR x.validupto >= '$pdate') AND (x.`chequ_cncl_retrnType` = '0' OR x.`chequ_cncl_retrnType` IS NULL)";
                    break;
                case '2': // Expired
                    //$wherecon .= " AND (x.chqtyp != '1' AND x.validupto < '$pdate') AND x.id NOT IN(SELECT chqno FROM fin_payment_entry_chq) ";
                    //$wherecon .= " AND x.validupto IS NOT NULL AND x.validupto != '0000-00-00' AND x.validupto < '$pdate' AND x.id NOT IN(SELECT chqno FROM fin_payment_entry_chq) ";
                    $wherecon .= " AND x.validupto IS NOT NULL AND x.validupto != '0000-00-00' AND x.validupto < '$pdate' AND (x.`chq_cncl_rtrn_typeReq` = 0 OR x.`chq_cncl_rtrn_typeReq` IS NULL) AND x.id NOT IN(SELECT chqno FROM fin_payment_entry_chq) ";
                    break;
                case '3': // Completed
                    $wherecon .= " AND p.pay_approval_stat = '2' AND x.recvdstatus = '2' ";
                    break;
                case '4': // Returned
                    $wherecon .= " AND x.canclRetrn_aproval_stats = '1' AND x.chequ_cncl_retrnType = '1' ";
                    break;
                case '5': // Cancelled
                    $wherecon .= " AND x.canclRetrn_aproval_stats = '1' AND x.chequ_cncl_retrnType = '2' ";
                    break;
                case '6': // Return Initiated
                    $wherecon .= " AND (x.canclRetrn_aproval_stats != '1' AND x.canclRetrn_aproval_stats != '6') AND x.chequ_cncl_retrnType = '1' ";
                    break;
                case '7': // Cancel Initiated
                    $wherecon .= " AND (x.canclRetrn_aproval_stats != '1' AND x.canclRetrn_aproval_stats != '6') AND x.chequ_cncl_retrnType = '2' ";
                    break;
                default:
                    break;
            }
        }
        

        if($from_dt !='' && $to_dt !=''){
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND ( (date(x.`created_on`) BETWEEN '".$fdt."' AND '".$tdt."') OR (x.`issuedate` BETWEEN '".$fdt."' AND '".$tdt."') OR (x.`validupto` BETWEEN '".$fdt."' AND '".$tdt."') OR (date(x.`recvd_Date`) BETWEEN '".$fdt."' AND '".$tdt."') )";  
        }
        //- for all search
        if ($searchall != '') {
            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
            $is_date = false;
            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $searchall);
                if ($date !== false) {
                    // Successfully parsed the date
                    $searchall1 = $date->format('Y-m-d');
                    $wherecon .= " AND ( (date(x.created_on) = '" . $searchall1 . "') OR (x.issuedate = '" . $searchall1 . "') OR (x.validupto = '" . $searchall1 . "') OR (date(x.recvd_Date) = '" . $searchall1 . "') )";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                    y.`chquniqnm` LIKE '%$searchall%' OR 
                    c.no_ofchq LIKE '%$searchall%' OR
                    o.organisation LIKE '%$searchall%' OR 
                    x.amount LIKE '%$searchall%' OR 
                    m.fullname LIKE '%$searchall%' OR
                    a.dept_name LIKE '%$searchall%' OR
                    emp.fullname LIKE '%$searchall%' OR
                    emp_isuBy.fullname LIKE '%$searchall%' OR
                    prj.pname LIKE '%$searchall%' OR
                    sp.spname LIKE '%$searchall%' OR
                    (x.approvestatus IN ('0', '2') AND 'Pending' LIKE '%$searchall%') OR 
                    (x.approvestatus = '1' AND 'Approved' LIKE '%$searchall%') OR 
                    (x.approvestatus = '3' AND 'Recheck' LIKE '%$searchall%') OR 
                    (x.approvestatus = '6' AND 'Reject' LIKE '%$searchall%') OR 
                    (x.approvestatus = '4' AND 'Hold' LIKE '%$searchall%') OR
                    (CASE 
                        WHEN x.recvdstatus = '1' THEN 'Issued'
                        WHEN x.recvdstatus = '2' THEN 'Accepted'
                        ELSE ''
                    END) LIKE '%$searchall%' OR
                    (CASE 
                        WHEN x.`prps_typ` = '0' THEN x.`party_other_nm`
                        WHEN x.`prps_typ` = '1' THEN s.`supplier_name`
                        WHEN x.`prps_typ` = '8' THEN v.`vendor_name`
                        ELSE ''
                    END) LIKE '%$searchall%' OR
                    (CASE 
                        WHEN x.`prps_rl_nm` = '1' THEN 'SUPPLY'
                        WHEN x.`prps_rl_nm` = '0' THEN 'OTHERS(SPECIFY DETAILS)'
                        WHEN x.`prps_rl_nm` = '2' THEN 'Insurance'
                        WHEN x.`prps_rl_nm` = '3' THEN 'Finance'
                        WHEN x.`prps_rl_nm` = '4' THEN 'New account Opening'
                        WHEN x.`prps_rl_nm` = '5' THEN 'For Unsecured Loan'
                        WHEN x.`prps_rl_nm` = '6' THEN 'DD'
                        WHEN x.`prps_rl_nm` = '7' THEN 'FD'
                        WHEN x.`prps_rl_nm` = '8' THEN 'Vendor'
                        WHEN x.`prps_rl_nm` = '9' THEN 'Transporter'
                        WHEN x.`prps_rl_nm` = '10' THEN 'Employee'
                        ELSE ''
                    END) LIKE '%$searchall%' OR
                    (CASE 
                        WHEN x.`chqtyp` = '1' THEN 'Security Deposit'
                        WHEN x.`chqtyp` = '2' THEN 'Current Cheque'
                        WHEN x.`chqtyp` = '3' THEN 'PDC Cheque'
                        ELSE x.`chqtyp`
                    END) LIKE '%$searchall%'
                )";
            }
        }

        if($tab_listdata=="live_tab"){
            //-old query for live
            //$result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus`='1' AND x.validupto >= '$pdate' AND NOT EXISTS (SELECT p.`id`, p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id= q.payent_id and p.pay_approval_stat='2' AND q.chqno=x.id ORDER BY x.id desc)");
      
            //-AND (x.`chequ_cncl_retrnType` = '0' OR x.`chequ_cncl_retrnType` IS NULL)
            $wherecon1 .=" AND x.`approvestatus` = '1' AND (x.`chequ_cncl_retrnType` = '0' OR x.`chequ_cncl_retrnType` IS NULL) AND (
                    (x.`validupto` = '0000-00-00' OR x.`validupto` IS NULL) 
                        OR (
                            x.`validupto` >= '$pdate' 
                            AND NOT EXISTS (
                                SELECT p.`id`, p.`pay_approval_stat`, q.`payent_id`, q.`chqno` 
                                FROM `fin_payment_entry` p, `fin_payment_entry_chq` q 
                                WHERE p.id = q.payent_id 
                                AND p.pay_approval_stat = '2' 
                                AND q.chqno = x.id
                            )
                        )
                    )";
        }else if($tab_listdata=="issue_tab"){
            //--old query for my issue cheque 
            //$result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno LEFT JOIN fin_payment_entry p ON p.id=q.payent_id INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`=b.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` WHERE x.`status`='1' and x.`created_by`='$sessionid' and x.`approvestatus`='1' and x.`recvdstatus`='2' AND x.validupto >= '$pdate' order by x.`id` desc");
      
            //$wherecon1 .=" AND x.`approvestatus`='1' AND x.`recvdstatus`='1' AND (x.chqtyp = '1' OR (x.chqtyp != '1' AND x.validupto >= '$pdate')) ";
            $wherecon1 .=" AND x.`approvestatus`='1' AND x.`recvdstatus`='1' AND (x.validupto = '0000-00-00' OR x.validupto >= '$pdate') ";
      
        }else if($tab_listdata =="accept_tab"){
            //--old query for my accept cheque
            //$result = mysqli_query($con, "SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b,`chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`created_by`=b.`id` and x.`chqno`=c.`id` AND x.`status`='1' AND x.`rcvdby`= '$sessionid' AND x.`recvdstatus`='1' and x.`approvestatus`='1' AND x.validupto >= '$pdate' order by x.`id` DESC ");
      
            $wherecon1 .="AND x.`approvestatus` ='1' AND x.`recvdstatus`='2' AND (x.validupto = '0000-00-00' OR x.validupto >= '$pdate') ";
            //$wherecon1 .="AND x.`approvestatus` ='1' AND x.`recvdstatus`='1' AND (x.chqtyp = '1' OR (x.chqtyp != '1' AND x.validupto >= '$pdate')) ";
      
        }else if($tab_listdata =="expired_tab"){
            //--- Old query for expired
            //$wherecon1 .=" AND x.`approvestatus` ='1' AND (x.chqtyp != '1' AND x.validupto < '$pdate') AND x.id NOT IN(SELECT chqno FROM fin_payment_entry_chq)";
            $wherecon1 .=" AND x.`approvestatus` ='1' AND (x.`chq_cncl_rtrn_typeReq` = 0 OR x.`chq_cncl_rtrn_typeReq` IS NULL) AND x.validupto IS NOT NULL AND x.validupto != '0000-00-00' AND x.validupto < '$pdate' AND x.id NOT IN(SELECT chqno FROM fin_payment_entry_chq)";
      
        }else if($tab_listdata =="complete_tab"){
            //--old query for complete cheque
            //$result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c,`fin_payment_entry` p, `fin_payment_entry_chq` q WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus`='1' and x.`recvdstatus`='2' and x.id=q.chqno and p.id=q.payent_id and p.pay_approval_stat='2' order by x.`id` desc");
      
            $wherecon1 .=" AND x.`approvestatus` ='1' AND x.`recvdstatus`='2' AND p.`pay_approval_stat`='2'";
      
        }else if($tab_listdata =="retrn_cancl_initiat_tab"){
            
            $wherecon1 .=" AND x.`approvestatus` ='1' AND x.`approvestatus`='1' AND x.`chequ_cncl_retrnType` IN ('1','2') AND x.`canclRetrn_aproval_stats`!='1' ";
            
        }else if($tab_listdata =="retrn_cancl_tab"){
            
            $wherecon1 .=" AND x.`approvestatus` ='1' AND x.`approvestatus`='1' AND x.`chequ_cncl_retrnType` IN ('1','2') AND x.`canclRetrn_aproval_stats`='1'";
            
        }else{
            $wherecon1 .=" AND x.`approvestatus` ='1' ";
           
        }

        $test = "SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, m.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno AS finPaymntEntyChq,o.organisation, CASE WHEN x.prps_typ = 0 THEN x.party_other_nm ELSE s.supplier_name  END AS party_name,CASE WHEN x.prps_typ = 0 THEN x.party_other_nm WHEN x.prps_typ = '1' THEN s.supplier_name WHEN x.prps_typ = '8' THEN v.vendor_name ELSE '' END AS party_name, CASE WHEN x.rcvdby = 0 THEN '' ELSE emp.fullname END AS rcvdby_name,d.accnum, CASE WHEN x.prj_id != 0 THEN prj.pname ELSE ''  END AS project_name, CASE WHEN x.subprj_id != 0 THEN sp.spname ELSE ''  END AS subproject_name  FROM `chqissueentry` x 
            LEFT JOIN `fin_payment_entry_chq` q ON x.id = q.chqno 
            LEFT JOIN `fin_payment_entry` p ON p.id=q.payent_id 
            INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
            INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
            INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
            INNER JOIN `mstr_emp` m ON x.`created_by`=m.`id` 
            INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` 
            LEFT JOIN `prj_organisation` o ON x.`organisation`=o.`id` 
            LEFT JOIN `prj_supplier` s ON x.party_rl_nm = s.id AND s.status = '1' 
            LEFT JOIN prj_vendor v ON x.party_rl_nm = v.id
            LEFT JOIN `mstr_emp` emp ON x.`rcvdby`=emp.`id`
            LEFT JOIN `fin_bank` d ON x.`bnkacountno`=d.`id`
            LEFT JOIN `prj_project` prj ON x.`prj_id`=prj.`id` 
            LEFT JOIN `prj_subproject` sp ON x.`subprj_id`=sp.`id`
            LEFT JOIN `mstr_emp` emp_isuBy ON x.`chq_issueById`=emp_isuBy.`id`
            WHERE x.`status`='1' $wherecon $wherecon1 ORDER BY x.id DESC";

        $result = mysqli_query($con, $test);
        if (!$result) {
            die('SQL Error: ' . mysqli_error($con));
        }
        $i = 0;
        $total_data = mysqli_num_rows($result);
        if($total_data > 0){
            while ($fetch = mysqli_fetch_object($result)) {
                $main_id       = $fetch->id;
                $chqRequniqnm  = $fetch->chquniqnm;
                $no_ofchq      = $fetch->no_ofchq;
                $amount        = $fetch->amount;
                $entrydate     = ($fetch->entrydate !='') ? date('d-m-Y',strtotime($fetch->entrydate)) :'';
                $issuedate     = ($fetch->issuedate !='0000-00-00') ? date('d-m-Y',strtotime($fetch->issuedate)) :'';
                //--valid From date
                $validfrom     = ($fetch->validfrom !='0000-00-00') ? date('d-m-Y',strtotime($fetch->validfrom)) :'NA';
                //--cheque type
                $chqtyp        = $fetch->chqtyp;
                if($chqtyp =='1'){
                    $chqtypDetail = 'Security Deposit';
                }else if($chqtyp =='2'){
                    $chqtypDetail = 'Current Cheque';
                }else if($chqtyp =='3'){
                    $chqtypDetail = 'PDC Cheque';
                }else{
                    $chqtypDetail = $chqtyp;
                }

                //--valid upto date
                $check_validupto = ($fetch->validupto !='0000-00-00') ? $fetch->validupto : ''; 
                $validupto       = ($fetch->validupto !='0000-00-00') ? date('d-m-Y',strtotime($fetch->validupto)) :''; 
                $validcolorDtls  = $validupto;
                
                $organisation   = $fetch->organisation;
                $project_name   = $fetch->project_name;
                $subproject_name= $fetch->subproject_name;
                $prj_id         = $fetch->prj_id;
                $subprj_id      = $fetch->subprj_id;
                $dept_name      = $fetch->dept_name;
                //-- purpose 
                $prps_rl_nm    = $fetch->prps_rl_nm;
                if($prps_rl_nm==0) {
                    $purpose_dtls = "OTHERS(SPECIFY DETAILS)";
                }else if($prps_rl_nm==2){  
                    $purpose_dtls = "Insurance";
                }else if($prps_rl_nm==3){  
                    $purpose_dtls = "Finance";          
                }else if($prps_rl_nm==4){  
                    $purpose_dtls = "New account Opening";
                }else if($prps_rl_nm==5){
                    $purpose_dtls = "For Unsecured Loan";
                }else if($prps_rl_nm==6){
                    $purpose_dtls = "DD";
                }else if($prps_rl_nm==7){
                    $purpose_dtls = "FD";
                }else if($prps_rl_nm==8){
                    $purpose_dtls = "Vendor";
                }else if($prps_rl_nm==9){
                    $purpose_dtls = "Transporter";
                }else if($prps_rl_nm==10){
                    $purpose_dtls = "Employee";
                }else if($prps_rl_nm==1){
                    $purpose_dtls = "SUPPLY";
                }
                //--party or client -----
                $party_name = $fetch->party_name;
                // if($fetch->prps_typ==0){
                //     echo $fetch->party_other_nm;
                // }else{
                //     $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                //     $res = mysqli_query($con, $sql);
                //     $fthsplr = mysqli_fetch_object($res);
                //     $suplrnm=$fthsplr->supplier_name;
                //     echo $suplrnm;
                // }

                //--------------------
                $createdNam1        = $fetch->fullname;
                $crdt              = $fetch->created_on;
                $created_on        = ($crdt != '') ? date('d-m-Y H:i:s', strtotime($crdt)) : '';
                $created_by        = $fetch->created_by;
                $createdNam        = getAllemployeedetails($con, $created_by);
                $approvestatus     = $fetch->approvestatus;
                $stage_no          = $fetchp->stage_no;
                $recvdstatus       = $fetch->recvdstatus;
                $rcvdbyID          = $fetch->rcvdby;
                $chq_issueById     = $fetch->chq_issueById;
                $rcvdby_name       = $fetch->rcvdby_name;
                $recvd_Date        = ($fetch->recvd_Date != '') ? date('d-m-Y H:i:s', strtotime($fetch->recvd_Date)) : '';
                $pay_approval_stat = $fetch->pay_approval_stat;

                //--cheque retuen or cancle approve
                $canclRetrn_aproval_stats = $fetch->canclRetrn_aproval_stats;  

                //-cheque return aur cancle type  1-Return Type Request, 2- Cancel Type Request
                $chequ_cncl_retrnType     = $fetch->chequ_cncl_retrnType;

                $deptid                   = getdeptid($con, $created_by); //- department id 

                $forLiv = " "; 

                if($approvestatus=='1' && ($chqtyp=='1' && empty($check_validupto)) && (empty($chequ_cncl_retrnType) || $chequ_cncl_retrnType=='0')){
                    $forLiv = "Active"; 
                }

                //--check cheque expired
                $chqStatusDtails ='';
                $expireddtls     = '';
                $dtls            ='';
                if ($approvestatus == '1' && !empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $pay_approval_stat != '2' && $canclRetrn_aproval_stats!='1' ) { 
                    $chqStatusDtails = "Active";
                }
                if ($approvestatus == '1' && !empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) && $pay_approval_stat != '2' && $canclRetrn_aproval_stats!='1' ) { 
                    $chqStatusDtails = "Expired";
                }
                if($approvestatus=='1' && $pay_approval_stat=='2' && $recvdstatus=='2' && $canclRetrn_aproval_stats!='1'){ 
                    $chqStatusDtails = "Completed"; 
                }
                if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats=='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='1' ){
                    /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                        $expireddtls = "Expired -";
                    }*/ 
                    $chqStatusDtails = $expireddtls . "Returned";
                }
                if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats=='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='2'){ 
                    /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                        $expireddtls = "Expired -";
                    } */
                    $chqStatusDtails = $expireddtls . "Cancelled";
                }
                if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats!='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='1'){

                    if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $canclRetrn_aproval_stats=='6'){
                        $dtls = "Active";
                    }else{
                        $dtls = "Return Initiated";
                    }
                    /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                        $expireddtls = "Expired -";
                    }*/   
                    $chqStatusDtails = $expireddtls . $dtls;
                }
                if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats!='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='2'){

                    if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $canclRetrn_aproval_stats=='6'){
                        $dtls = "Active";
                    }else{
                        $dtls = "Cancel Initiated";
                    } 

                    /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                        $expireddtls = "Expired -";
                    }*/  
                    $chqStatusDtails = $expireddtls . $dtls;
                }

                $chequeStatus = $forLiv . " " . $chqStatusDtails;

                //--Recevied or Issued by status
                if($recvdstatus=='1'){
                    $IssuedByNm     = getAllemployeedetails($con, $chq_issueById);
                    $receive        = "Issued";
                    $acptanceStatus = getAllemployeedetails($con, $rcvdbyID);
                }else if($recvdstatus=='2'){
                    $receive        = "Accepted";
                    $IssuedByNm     = getAllemployeedetails($con, $chq_issueById);
                    $acptanceStatus = getAllemployeedetails($con, $rcvdbyID);
                }else{
                    $receive        = "";
                    $IssuedByNm     = "";
                    $acptanceStatus = "";
                } 

                if($fetch->prps_other_nm!='' ){ 
                    $prps_other_nm = $fetch->prps_other_nm; 
                } else{
                    $prps_other_nm = ''; 
                }
                $bankname          = $fetch->bankname; //-Issue Bank Name
                $accnum            = $fetch->accnum; //- Account No   
                $chqrqamnt         = $fetch->chqrqamnt;  
                $prvchqisuamnt     = round($fetch->prvchqisuamnt);            
                $slno = $i++;
                $lineData = [$i,$chqRequniqnm,$no_ofchq,$issuedate,$validfrom,$validcolorDtls,$chqtypDetail,$organisation,$project_name,$subproject_name,$dept_name,$purpose_dtls,$party_name,$createdNam,$created_on,$chequeStatus, $receive, $recvd_Date, $IssuedByNm, $acptanceStatus,$prps_other_nm,$bankname,$accnum,$chqrqamnt,$prvchqisuamnt,$amount
                ];

                fputcsv($output,$lineData);
            }
        }
    }
    fclose($output);
    ob_end_flush();
    exit();
?>