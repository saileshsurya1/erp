<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    //echo mysqli_error($con);
    $action = $_REQUEST['action'];
    //print_r($_POST); exit();
    if ($action == "list_dtls") {
        $limit = $_POST['limit'];
        $page = 1;
        if ($_POST['page']) {
            if ($_POST['page'] > 1) {
                $start = (($_POST['page'] - 1) * $limit);
                $page = $_POST['page'];
            } else {
                $start = 0;
            }
        } else if (isset($_SESSION['pgNum'])) {
            if ($_POST['start'] == 0) {
                $start = 0;
            } else {
                $start = (($_SESSION['pgNum'] - 1) * $limit);
                $page = $_SESSION['pgNum'];
            }
        } else {
            $start = 0;
        }

        $response = array();

        $_SESSION['maxRow'] = $limit;
        $_SESSION['pgNum'] = $page;
        
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $output = "";
        $output1 = "";
        $wherecon = "";
        $wherecon1 = "";
        $all_data_arr = array();
        
        $pdate     = date('Y-m-d');  //--current date
        $menuid    = $_POST['menuid'];
        $reqNo     = $_POST['reqNo'];
        $chequeNo  = $_POST['chequeNo'];
        $amnt      = $_POST['amnt'];
        $orgId     = $_POST['orgId'];
        $prjId     = $_POST['prjId'];
        $subPrjId  = $_POST['subPrjId'];
        $deptmntId = $_POST['deptmntId'];
        $chqTyp    = $_POST['chqTyp'];
        $purposId  = $_POST['purposId'];
        $prtyNmId  = $_POST['prtyNmId'];
        $createdId = $_POST['createdId'];
        $issueById = $_POST['issueById'];
        $from_dt   = $_POST['from_dt'];
        $to_dt     = $_POST['to_dt'];
        $recivedId = $_POST['recivedId'];
        $recive_sts= $_POST['recive_sts'];
        $sts       = $_POST['sts'];
        $searchall = trim($_POST['searchall']);
        $tab_listdata =  $_POST['tab_listdata'];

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
            /*$wherecon .= "AND (CASE 
                        WHEN x.prps_typ = '0' THEN x.party_other_nm 
                        ELSE s.supplier_name 
                       END) = '$prtyNmId' ";*/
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
        $col = $_POST['col'];
        $ord = $_POST['ord'];

        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY x.`id` desc";
            
        } else {
            if($col == 'x.reqno'){
                $order_by = "ORDER BY CAST(SUBSTRING_INDEX(y.`chquniqnm`, '-', -1) AS UNSIGNED) ". $ord;
            }elseif ($col == 'party_name') {
                //$order_by = "ORDER BY CASE WHEN x.prps_typ = 0 THEN x.party_other_nm ELSE s.supplier_name END " . $ord;
                 $order_by = "ORDER BY CASE WHEN x.prps_typ = '0' THEN x.party_other_nm WHEN x.prps_typ = '1' THEN s.supplier_name WHEN x.prps_typ = '8' THEN v.vendor_name ELSE '' END " . $ord;
            }else{
                $order_by = " ORDER BY " . $col .' '. $ord;
            }
            
           
        }

        if($tab_listdata=="live_tab"){
            //-old query for live
            //$result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus`='1' AND x.validupto >= '$pdate' AND NOT EXISTS (SELECT p.`id`, p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id= q.payent_id and p.pay_approval_stat='2' AND q.chqno=x.id ORDER BY x.id desc)");
            
            /* $wherecon1 .=" AND x.`approvestatus` = '1' AND (x.`chequ_cncl_retrnType` = '0' OR x.`chequ_cncl_retrnType` IS NULL) AND (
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
                    )"; */
            //-------------demo------------
            $wherecon1 .=" AND x.`approvestatus` = '1' AND (x.`chequ_cncl_retrnType` = '0' OR x.`chequ_cncl_retrnType` IS NULL) 
                            AND NOT EXISTS (
                                SELECT p.`id`, p.`pay_approval_stat`, q.`payent_id`, q.`chqno` 
                                FROM `fin_payment_entry` p, `fin_payment_entry_chq` q 
                                WHERE p.id = q.payent_id 
                                AND p.pay_approval_stat = '2' 
                                AND q.chqno = x.id
                            )";
            //----------------------------
        }else if($tab_listdata=="issue_tab"){
            //--old query for my issue cheque 
            //$result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno LEFT JOIN fin_payment_entry p ON p.id=q.payent_id INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`=b.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` WHERE x.`status`='1' and x.`created_by`='$sessionid' and x.`approvestatus`='1' and x.`recvdstatus`='2' AND x.validupto >= '$pdate' order by x.`id` desc");
      
            $wherecon1 .=" AND x.`approvestatus`='1' AND x.`recvdstatus`='1' AND (x.validupto = '0000-00-00' OR x.validupto >= '$pdate') ";
            //$wherecon1 .=" AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND (x.chqtyp = '1' OR (x.chqtyp != '1' AND x.validupto >= '$pdate')) ";
      
        }else if($tab_listdata =="accept_tab"){
            //--old query for my accept cheque
            //$result = mysqli_query($con, "SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b,`chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`created_by`=b.`id` and x.`chqno`=c.`id` AND x.`status`='1' AND x.`rcvdby`= '$sessionid' AND x.`recvdstatus`='1' and x.`approvestatus`='1' AND x.validupto >= '$pdate' order by x.`id` DESC ");
      
            $wherecon1 .="AND x.`approvestatus` ='1' AND x.`recvdstatus`='2' AND (x.validupto = '0000-00-00' OR x.validupto >= '$pdate') ";
            //$wherecon1 .="AND x.`approvestatus` ='1' AND x.`recvdstatus`='1' AND (x.chqtyp = '1' OR (x.chqtyp != '1' AND x.validupto >= '$pdate')) ";
      
        }else if($tab_listdata =="expired_tab"){
            //--- Old query for expired
            //$wherecon1 .=" AND x.`approvestatus` ='1' AND x.validupto IS NOT NULL AND x.validupto != '' AND x.validupto < '$pdate' AND x.id NOT IN(SELECT chqno FROM fin_payment_entry_chq)";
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

        $test = "SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, m.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno AS finPaymntEntyChq,o.organisation, CASE WHEN x.prps_typ = 0 THEN x.party_other_nm WHEN x.prps_typ = '1' THEN s.supplier_name WHEN x.prps_typ = '8' THEN v.vendor_name ELSE '' END AS party_name,CASE WHEN x.rcvdby = 0 THEN '' ELSE emp.fullname END AS rcvdby_name, CASE WHEN x.prj_id != 0 THEN prj.pname ELSE ''  END AS project_name, CASE WHEN x.subprj_id != 0 THEN sp.spname ELSE ''  END AS subproject_name FROM `chqissueentry` x 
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
                LEFT JOIN `prj_project` prj ON x.`prj_id`=prj.`id` 
                LEFT JOIN `prj_subproject` sp ON x.`subprj_id`=sp.`id`
                LEFT JOIN `mstr_emp` emp_isuBy ON x.`chq_issueById`=emp_isuBy.`id`
                WHERE x.`status`='1' AND x.`created_by`='$sessionid' $wherecon $wherecon1 $order_by";
        //echo  $test;
            
        $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        $result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        $result = mysqli_query($con, $filter_query);
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($result)) {
                $main_id       = $fetch->id;
                $chqRequniqnm  = $fetch->chquniqnm;
                $no_ofchq      = $fetch->no_ofchq;
                $amount        = $fetch->amount;
                $entrydate     = ($fetch->entrydate !='') ? date('d-m-Y',strtotime($fetch->entrydate)) :'';
                $issuedate     = ($fetch->issuedate !='0000-00-00') ? date('d-m-Y',strtotime($fetch->issuedate)) :'';
                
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
                
               
                if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate)) {
                    $validcolorDtls = "<span style='color:green' data-toggle='tooltip' data-placement='top' title='Cheque Live'>" . htmlspecialchars($validupto) . "</span>";
                } else {
                    $validcolorDtls = "<span style='color:red' data-toggle='tooltip' data-placement='top' title='Cheque Date Expired'>" . htmlspecialchars($validupto) . "</span>";
                }
                
                
                $organisation   = $fetch->organisation;
                $project_name   = $fetch->project_name;
                $subproject_name= $fetch->subproject_name;
                $prj_id         = $fetch->prj_id;
                $subprj_id      = $fetch->subprj_id;
                $dept_name      = $fetch->dept_name;
                //-- purpose 
                $prps_rl_nm     = $fetch->prps_rl_nm;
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
                    $forLiv = "<b style='color:green'>Active</b> <br/>"; 
                }

                //--check cheque expired
                $chqStatusDtails ='';
                $expireddtls     = '';
                $dtls            ='';
                if ($approvestatus == '1' && !empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $pay_approval_stat != '2' && $canclRetrn_aproval_stats!='1' ) { 
                    $chqStatusDtails = "<b style='color:green'>Active</b>";
                }
                if ($approvestatus == '1' && !empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) && $pay_approval_stat != '2' && $canclRetrn_aproval_stats!='1' ) { 
                    $chqStatusDtails = "<b style='color:red'>Expired</b>";
                }
                if($approvestatus=='1' && $pay_approval_stat=='2' && $recvdstatus=='2' && $canclRetrn_aproval_stats!='1'){ 
                    $chqStatusDtails = "<b style='color:green'>Completed</b>"; 
                }
                if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats=='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='1' ){
                    /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                        $expireddtls = "<b style='color:red'>Expired</b><br/>";
                    }*/ 
                    $chqStatusDtails = $expireddtls . "<b style='color:red'>Returned</b>";
                }
                if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats=='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='2'){ 
                    /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                        $expireddtls = "<b style='color:red'>Expired</b><br/>";
                    }*/ 
                    $chqStatusDtails = $expireddtls . "<b style='color:red'>Cancelled</b>";
                }
                if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats!='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='1'){

                    if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $canclRetrn_aproval_stats=='6'){
                        $dtls = "<b style='color:green'>Active</b><br/>";
                    }else{
                        $dtls = "<b style='color:orange'>Return Initiated</b>";
                    }
                    /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                        $expireddtls = "<b style='color:red'>Expired</b><br/>";
                    }*/   
                    $chqStatusDtails = $expireddtls . $dtls;
                }
                if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats!='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='2'){

                    if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $canclRetrn_aproval_stats=='6'){
                        $dtls = "<b style='color:green'>Active</b><br/>";
                    }else{
                        $dtls = "<b style='color:orange'>Cancel Initiated</b>";
                    } 

                    /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                        $expireddtls = "<b style='color:red'>Expired</b><br/>";
                    }*/  
                    $chqStatusDtails = $expireddtls . $dtls;
                }

                $chequeStatus = $forLiv . " " . $chqStatusDtails;  

                //--Recevied or Issued by status
                if($recvdstatus=='1'){
                    $IssuedByNm     = getAllemployeedetails($con, $chq_issueById);
                    $receive        = "<b style='color:green'> Issued </b>";
                    $acptanceStatus = "<i style='color:orange'>Pending With " . getAllemployeedetails($con, $rcvdbyID) . "</i>";
                }else if($recvdstatus=='2'){
                    $receive        = "<b style='color:blue'> Accepted </b>";
                    $IssuedByNm     = getAllemployeedetails($con, $chq_issueById);
                    $acptanceStatus = "<i style='color:blue'>Accepted By " . getAllemployeedetails($con, $rcvdbyID) . "</i>";
                }else{
                    $receive        = "";
                    $IssuedByNm     = "";
                    $acptanceStatus = "";
                }
                //--for add issue person
                $add_IssuPrsn_html = ''; 

                if ($tab_listdata == "live_tab") {
                    if($rcvdbyID == '0' && $recvdstatus == '0' && $created_by == $sessionid){
                        $add_IssuPrsn_html = '<a href="view_cheque_pending_For_Issue.php?id='.$main_id.'&view=addata"><button type="button" class="btn btn-info btn-xs mb-1"><i class="fa-solid fa-plus"></i> Add Receive Person</button></a>';
                    }else if($rcvdbyID != '0' && $recvdstatus == '1' && $created_by == $sessionid){
                        $add_IssuPrsn_html = '<a href="view_cheque_pending_For_Issue.php?id='.$main_id.'&view=addata"><button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-plus"></i> Re-issue Person</button></a>';
                    }
                }
                $view_html = '<a href="view_cheque_pending_For_Issue.php?id='.$main_id.' "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

                $output .='
                    <tr>
                        <td>'.$i.'</td>
                        <td>'.$chqRequniqnm.'</td>
                        <td>'.$no_ofchq.'</td>
                        <td>'.$amount.'</td>
                        <td>'.$issuedate.'</td>
                        <td>'.$validcolorDtls.'</td>
                        <td>'.$chqtypDetail.'</td>
                        <td>'.$organisation.'</td>
                        <td>'.$project_name.'</td>
                        <td>'.$subproject_name.'</td>
                        <td>'.$dept_name.'</td>
                        <td>'.$purpose_dtls.'</td>
                        <td>'.$party_name.'</td>
                        <td>'.$createdNam.'</td>
                        <td>'.$created_on.'</td>
                        <td>'.$chequeStatus.'</td>
                        <td>'. $receive.'</td>
                        <td>'.$recvd_Date.'</td>
                        <td>'.$IssuedByNm.'</td>
                        <td>'.$acptanceStatus.'</td>
                        <td>'.$view_html.$add_IssuPrsn_html.'</td>
                        
                    </tr>';
                $i++;
            }
        }else{
            $output .='<tr><td colspan="20" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
        
        //echo $table_data;
        //echo $count_num ;
    
        $end = $limit * $page;
        $string = "Showing ". $start ." to ". $end ." of ". $total_data ." entries";
    
        $output1 .= '
        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
            <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                <div class="pagination-container">
                    <nav>
                        <ul class="pagination">';
            
                            $total_links = ceil($total_data/$limit);
                            $previous_link = '';
                            $next_link = '';
                            $page_link = '';

                            //echo $total_links;
            
                            if($total_links > 4)
                            {
                                if($page < 5)
                                {
                                    for($count = 1; $count <= 5; $count++)
                                    {
                                          $page_array[] = $count;
                                    }
                                    $page_array[] = '...';
                                    $page_array[] = $total_links;
                                }
                                else
                                {
                                    $end_limit = $total_links - 5;
                                    if($page > $end_limit)
                                    {
                                        $page_array[] = 1;
                                        $page_array[] = '...';
                                        for($count = $end_limit; $count <= $total_links; $count++)
                                        {
                                            $page_array[] = $count;
                                        }
                                    }else{
                                        $page_array[] = 1;
                                        $page_array[] = '...';
                                        for($count = $page - 1; $count <= $page + 1; $count++)
                                        {
                                            $page_array[] = $count;
                                        }
                                        $page_array[] = '...';
                                        $page_array[] = $total_links;
                                    }
                                }
                            }else{  
                                for($count = 1; $count <= $total_links; $count++)
                                {
                                  $page_array[] = $count;
                                }
                            }
                
                            for($count = 0; $count < count($page_array); $count++)
                            { 
                                if($page == $page_array[$count])
                                {
                                    $page_link .= '
                                    <li class="page-item active">
                                      <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
                                    </li>';
                
                                    $previous_id = $page_array[$count] - 1;
                                    if($previous_id > 0)
                                    {
                                        $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
                                    }else{
                                        $previous_link = '
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#">Previous</a>
                                        </li>
                                      ';
                                    }
                                    $next_id = $page_array[$count] + 1;
                                    if($next_id >= $total_links)
                                    {
                                        $next_link = '
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#">Next</a>
                                        </li>';
                                    }
                                    else
                                    {
                                        $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
                                    }
                                }else{
                                  if($page_array[$count] == '...')
                                  {
                                    $page_link .= '
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">...</a>
                                    </li>';
                                  }
                                  else
                                  {
                                    $page_link .= '
                                    <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>';
                                  }
                                }  
                            }
                
                            $output1 .= $previous_link . $page_link . $next_link;
                            $output1 .= '
                        </ul>
                    </nav>
                </div>
            </div>
        </div>';
    
        //$response["tbl"] = $d;
        //$response["tbl"] = $query ;
        $response["tbl"] = $output;
        $response["pgHtml"] = $output1;
        echo json_encode($response);
    }
?>
