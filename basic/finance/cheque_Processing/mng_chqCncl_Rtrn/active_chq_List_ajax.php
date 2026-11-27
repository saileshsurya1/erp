<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    //echo mysqli_error($con);
    $action = $_REQUEST['action'];
    //print_r($_POST); exit();
    if ($action == "activ_Chqlist_dtls" || $action == "Chq_Reprt_list_dtls" ) {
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
        
        $sessionid    = $_SESSION['ERP_SESS_ID'];
        $output       = "";
        $output1      = "";
        $wherecon     = "";
        $wherecon1    = "";
        $conditionData= "";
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
        $cncl_rtn_raisedId= $_POST['cncl_rtn_raisedId'];
        $apvl_sts  = $_POST['apvl_sts'];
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
            /*$wherecon .= "AND (CASE 
                        WHEN x.prps_typ = '0' THEN x.party_other_nm 
                        ELSE s.supplier_name 
                       END) = '$prtyNmId' ";*/
            $wherecon .= " AND (
                CASE 
                    WHEN x.prps_typ = '0' THEN x.party_other_nm
                    WHEN x.prps_typ = '1' THEN s.supplier_name
                    WHEN x.prps_typ = '8' THEN v.vendor_name
                    ELSE ''
                END
            ) = '$prtyNmId' ";
        }
        //--cheque entry by 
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
                    $wherecon .= " AND (x.validupto = '0000-00-00' OR x.validupto >= '$pdate') AND (x.`chequ_cncl_retrnType` = '0' OR x.`chequ_cncl_retrnType` IS NULL)";
                    break;
                case '2': // Expired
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
        //--Requested by 
        if ($cncl_rtn_raisedId != ""){
            $wherecon .= "AND x.`cncl_rtrn_raisedby`='$cncl_rtn_raisedId' ";
        }
        //-approval status
        if ($apvl_sts !== '') {
            switch ($apvl_sts) {
                case '0': //-Pending
                    $wherecon .= " AND x.`canclRetrn_aproval_stats` IN ('0','2') AND x.`chq_cncl_rtrn_typeReq`='1'";
                    break;
                case '1':  //-Returned Approved
                    $wherecon .= " AND x.`recvdstatus`='2' AND x.`chequ_cncl_retrnType`='1' AND x.`canclRetrn_aproval_stats`='1'";
                    break;
                case '2':  //- cancelled Approved
                    $wherecon .= " AND x.`chequ_cncl_retrnType`='2' AND x.`canclRetrn_aproval_stats`='1'";
                    break;
                case '4':  //- Hold
                    $wherecon .= " AND x.`canclRetrn_aproval_stats`='4' ";
                    break;
                default:
                    break;
            }
        }

        if($from_dt !='' && $to_dt !=''){
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND ( (date(x.`created_on`) BETWEEN '".$fdt."' AND '".$tdt."') OR (x.`issuedate` BETWEEN '".$fdt."' AND '".$tdt."') OR (x.`validupto` BETWEEN '".$fdt."' AND '".$tdt."') OR (date(x.`recvd_Date`) BETWEEN '".$fdt."' AND '".$tdt."') OR (date(x.`cncl_rtrn_raisedDt`) BETWEEN '".$fdt."' AND '".$tdt."'))";  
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
                    $wherecon .= " AND ( (date(x.created_on) = '" . $searchall1 . "') OR (x.issuedate = '" . $searchall1 . "') OR (x.validupto = '" . $searchall1 . "') OR (date(x.recvd_Date) = '" . $searchall1 . "') OR (date(x.cncl_rtrn_raisedDt) = '" . $searchall1 . "') )";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                    prj.`pname` LIKE '%$searchall%' OR 
                    sp.`spname` LIKE '%$searchall%' OR 
                    y.`chquniqnm` LIKE '%$searchall%' OR 
                    c.no_ofchq LIKE '%$searchall%' OR
                    o.organisation LIKE '%$searchall%' OR 
                    x.amount LIKE '%$searchall%' OR 
                    m.fullname LIKE '%$searchall%' OR
                    a.dept_name LIKE '%$searchall%' OR
                    emp.fullname LIKE '%$searchall%' OR
                    mstremp.fullname LIKE '%$searchall%' OR
                    emp_isuBy.fullname LIKE '%$searchall%' OR
                    (x.canclRetrn_aproval_stats IN ('0','2') AND x.chq_cncl_rtrn_typeReq = '1' AND 'Pending' LIKE '%$searchall%') OR 
                    (x.canclRetrn_aproval_stats = '1' AND 'Approved' LIKE '%$searchall%') OR 
                    (x.canclRetrn_aproval_stats = '3' AND 'Recheck' LIKE '%$searchall%') OR 
                    (x.canclRetrn_aproval_stats = '6' AND 'Reject' LIKE '%$searchall%') OR 
                    (x.canclRetrn_aproval_stats = '4' AND 'Hold' LIKE '%$searchall%') OR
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
                    END) LIKE '%$searchall%' OR
                    ((x.validupto = '0000-00-00' OR x.validupto >= '$pdate') AND (x.chequ_cncl_retrnType = '0' OR x.chequ_cncl_retrnType IS NULL) AND x.recvdstatus != '2' AND x.id NOT IN (SELECT chqno FROM fin_payment_entry_chq) AND 'Active' LIKE '%$searchall%') OR
                    (x.validupto IS NOT NULL AND x.validupto != '0000-00-00' AND (x.`chq_cncl_rtrn_typeReq` = 0 OR x.`chq_cncl_rtrn_typeReq` IS NULL) AND x.validupto < '$pdate' AND x.id NOT IN (SELECT chqno FROM fin_payment_entry_chq) AND 'Expired' LIKE '%$searchall%') OR
                    (p.pay_approval_stat = '2' AND x.recvdstatus = '2' AND 'Completed' LIKE '%$searchall%') OR
                    (x.canclRetrn_aproval_stats = '1' AND x.chequ_cncl_retrnType = '1' AND 'Returned' LIKE '%$searchall%') OR
                    (x.canclRetrn_aproval_stats = '1' AND x.chequ_cncl_retrnType = '2' AND 'Cancelled' LIKE '%$searchall%') OR
                    (x.canclRetrn_aproval_stats NOT IN ('1', '6') AND x.chequ_cncl_retrnType = '1' AND 'Return Initiated' LIKE '%$searchall%') OR
                    (x.canclRetrn_aproval_stats NOT IN ('1', '6') AND x.chequ_cncl_retrnType = '2' AND 'Cancel Initiated' LIKE '%$searchall%')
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
            }else if($col == 'c.no_ofchq'){
                $order_by = "ORDER BY CAST(c.no_ofchq AS UNSIGNED) $ord"; 
            }else if($col == 'x.amount'){
                $order_by = "ORDER BY CAST(x.amount AS UNSIGNED) $ord"; 
            }else if($col == 'purpose_Detls'){
                $order_by = "ORDER BY CASE x.prps_rl_nm WHEN 1 THEN 'SUPPLY'  WHEN 2 THEN 'Insurance' WHEN 3 THEN 'Finance' WHEN 4 THEN 'New account Opening' WHEN 5 THEN 'For Unsecured Loan' WHEN 6 THEN 'DD' WHEN 7 THEN 'FD' WHEN 8 THEN 'Vendor' WHEN 9 THEN 'Transporter'  WHEN 10 THEN 'Employee'  WHEN 0 THEN 'OTHERS(SPECIFY DETAILS)' ELSE '' END $ord";
            }else if($col == 'prj.pname'){
                $order_by = "ORDER BY CASE WHEN x.prj_id != 0 THEN prj.pname ELSE '' END $ord";
            }else if($col == 'project_name'){
                $order_by = "ORDER BY CASE WHEN x.prj_id != 0 THEN prj.pname ELSE '' END $ord";
            }else if($col == 'subproject_name'){
                $order_by = "ORDER BY CASE WHEN x.subprj_id != 0 THEN sp.spname ELSE '' END $ord";
            }else if ($col == "receiveStatus") {
                $order_by = "ORDER BY CASE x.`recvdstatus`  WHEN 1 THEN 'Issued'  WHEN 2 THEN 'Accepted' ELSE '' END $ord";
            }else if($col == 'IssuedByNm'){
                $order_by = "ORDER BY CASE WHEN x.recvdstatus = '2' THEN CONCAT('Cheque Accepted By ', emp.fullname) WHEN x.recvdstatus = '1' THEN CONCAT('Cheque Issued By ', emp_isuBy.fullname) ELSE '' END $ord";
            }else{
                $order_by = " ORDER BY " . $col .' '. $ord;
            }
            
           
        }
        //---ACTIVE CHEQUE PAGE----
        if ($action == "activ_Chqlist_dtls") {
            if($tab_listdata=="pending_tab"){
            
                $conditionData .=" AND x.`cncl_rtrn_raisedby` = '$sessionid' ";
            }else if($tab_listdata=="hold_tab"){
        
                $conditionData .=" AND x.`cncl_rtrn_raisedby` = '$sessionid' ";
        
            }else if($tab_listdata =="return_tab"){
                $conditionData .=" AND x.`cncl_rtrn_raisedby` = '$sessionid' ";
        
            }else if($tab_listdata =="cancel_tab"){
                $conditionData .=" AND x.`cncl_rtrn_raisedby` = '$sessionid' ";
        
            }else{
                $conditionData .=" ";
            
            }
        }
        //---CHEQUE REPORT PAGE----
        if ($action == "Chq_Reprt_list_dtls" ) {
            if($tab_listdata=="pending_tab"){
            
                $conditionData .=" ";
            }else if($tab_listdata=="hold_tab"){
        
                $conditionData .=" ";
        
            }else if($tab_listdata =="return_tab"){
                $conditionData .=" ";
        
            }else if($tab_listdata =="cancel_tab"){
                $conditionData .=" ";
        
            }else if($tab_listdata =="paidChq_tab"){
                $conditionData .=" AND x.`recvdstatus`='2' ";
        
            }else{
                $conditionData .=" ";
            
            }
        }

        if($tab_listdata=="pending_tab"){
            
            $wherecon1 .=" AND x.`approvestatus` = '1' AND x.`canclRetrn_aproval_stats` IN ('0','2') AND x.`chq_cncl_rtrn_typeReq`='1' $conditionData AND x.id NOT IN (SELECT chqno FROM fin_payment_entry_chq)";
        }else if($tab_listdata=="hold_tab"){
      
            $wherecon1 .=" AND x.`approvestatus`='1' AND x.`canclRetrn_aproval_stats`='4' $conditionData AND x.id NOT IN (SELECT chqno FROM fin_payment_entry_chq)";
      
        }else if($tab_listdata =="return_tab"){
            $wherecon1 .=" AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND x.`chequ_cncl_retrnType`='1' AND x.`canclRetrn_aproval_stats`='1' $conditionData AND x.id NOT IN (SELECT chqno FROM fin_payment_entry_chq)";
      
        }else if($tab_listdata =="cancel_tab"){
            $wherecon1 .=" AND x.`approvestatus`='1' AND x.`recvdstatus` IN ('0','1') AND x.`chequ_cncl_retrnType`='2' AND x.`canclRetrn_aproval_stats`='1' $conditionData AND x.id NOT IN (SELECT chqno FROM fin_payment_entry_chq)";
      
        }else if($tab_listdata =="paidChq_tab"){
            $wherecon1 .=" AND x.`approvestatus`='1' $conditionData AND x.id NOT IN (SELECT chqno FROM fin_payment_entry_chq)";
      
        }else{
            $wherecon1 .=" AND x.`approvestatus` ='1' AND x.id NOT IN (SELECT chqno FROM fin_payment_entry_chq)";
           
        }

        $test = "SELECT x.*,x.organisation AS orgId,y.`chquniqnm`,z.`bankname`,a.`dept_name`, m.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno AS finPaymntEntyChq,o.organisation, CASE WHEN x.prps_typ = 0 THEN x.party_other_nm WHEN x.prps_typ = '1' THEN s.supplier_name WHEN x.prps_typ = '8' THEN v.vendor_name ELSE '' END AS party_name, CASE WHEN x.rcvdby = 0 THEN '' ELSE emp.fullname END AS rcvdby_name, CASE WHEN x.prj_id != 0 THEN prj.pname ELSE ''  END AS project_name, CASE WHEN x.subprj_id != 0 THEN sp.spname ELSE ''  END AS subproject_name, mstremp.fullname AS cncl_rtrn_raisedbyNm FROM `chqissueentry` x 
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
                LEFT JOIN `mstr_emp` mstremp ON (x.`cncl_rtrn_raisedby`=mstremp.`id` AND x.`cncl_rtrn_raisedby`!='0')
                LEFT JOIN `mstr_emp` emp_isuBy ON x.`chq_issueById`=emp_isuBy.`id`
                WHERE x.`status`='1' $wherecon $wherecon1 $order_by";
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
                $orgId         = $fetch->orgId;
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
                $createdNam1       = $fetch->fullname;
                $crdt              = $fetch->created_on;
                $created_on        = ($crdt != '') ? date('d-m-Y H:i:s', strtotime($crdt)) : '';
                $created_by        = $fetch->created_by;
                $createdNam        = getAllemployeedetails($con, $created_by);
                $approvestatus     = $fetch->approvestatus;
                $stage_no          = $fetch->stage_no;
                $recvdstatus       = $fetch->recvdstatus;
                $rcvdbyID          = $fetch->rcvdby;
                $chq_issueById     = $fetch->chq_issueById;
                $rcvdby_name       = $fetch->rcvdby_name;
                $recvd_Date        = ($fetch->recvd_Date != '') ? date('d-m-Y H:i:s', strtotime($fetch->recvd_Date)) : '';
                $pay_approval_stat = $fetch->pay_approval_stat;

                //--cheque retuen or cancle approve
                $canclRetrn_aproval_stats = $fetch->canclRetrn_aproval_stats;  
                $canclRetrn_stage_no      = $fetch->canclRetrn_stage_no;  //- stage no of return/cancel 
                $chq_cncl_rtrn_typeReq    = $fetch->chq_cncl_rtrn_typeReq;  //- 1-Return/Cancel Type Request, 0 or null- not requested
                
                //-cheque return aur cancle type  1-Return Type Request, 2- Cancel Type Request
                $chequ_cncl_retrnType     = $fetch->chequ_cncl_retrnType;
                $cncl_rtrn_raisedby       = $fetch->cncl_rtrn_raisedby; //-cancel return raised by id
                $cncl_rtrn_raisedbyNm     = $fetch->cncl_rtrn_raisedbyNm; //-cancel return raised by name 
                $cncl_rtrn_raisedDt       = ($fetch->cncl_rtrn_raisedDt != '') ? date('d-m-Y H:i:s', strtotime($fetch->cncl_rtrn_raisedDt)) : '';
                $deptid                   = getdeptid($con, $cncl_rtrn_raisedby); //- department id 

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

                //----for approval related ----------
                /* $gethisty = mysqli_query($con, "SELECT `id`,`chq_issue_id` FROM `chq_issue_cnclrtrn_history` WHERE `chq_issue_id`='$main_id' ");
                if($gethisty->num_rows > 0){
                    
                } */
                if($chq_cncl_rtrn_typeReq=='1'){
                    //$cncl_rtrn_raisedbyNm1 = $cncl_rtrn_raisedbyNm;
                    $cncl_rtrn_raisedbyNm1 = getAllemployeedetails($con, $cncl_rtrn_raisedby);
                    $cncl_rtrn_raisedDt1   = $cncl_rtrn_raisedDt;

                    //- status with
                    $main_id_name      = "id";
                    $histrytable       = "chq_issue_cnclrtrn_history"; //- history table 
                    $history_fornid    = "chq_issue_id";
                    $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id
                    $histry_act_status = 'aprvr_status'; //= history table where aproval_status status store
                    $histry_remrk      = "remarks"; //history table 
                    $stagenocol        = "history_stage_no"; //- history table stage no
                    
                    if($canclRetrn_aproval_stats == '0'){
                        $stat = 'Request Raised';
                    }else{
                        $stat = getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
                    }

                    if ($canclRetrn_aproval_stats == '0' || $canclRetrn_aproval_stats == '2') {
                        $data =  payliststatuswith($con, $menuid, $canclRetrn_stage_no, $canclRetrn_aproval_stats,$prj_id,$subprj_id, $deptid,$amount,$cncl_rtrn_raisedby,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status, $main_id_name,$main_id,$stagenocol,$orgId); 
                    } else {
                        $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $canclRetrn_aproval_stats, $histry_apvlid);
                    }

                    //for status color...  
                    $st_style = '';

                    switch ($canclRetrn_aproval_stats) {
                        case '0':
                            $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                            break;
                        case '6':
                            $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                            break;
                        case '3':
                            $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                            break;
                        case '1':
                            $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                            break;
                        default:
                            $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    }
                    //for stage color...  

                    $stg_cl = '';
                    switch ($canclRetrn_aproval_stats) {
                        case '0':
                            $stg_cl .= 'color:#cf8e09';
                            break;
                        case '6':
                            $stg_cl .= 'color:#ed063ed6';
                            break;
                        case '3':
                            $stg_cl .= 'color:#a74402';
                            break;
                        case '1':
                            $stg_cl .= 'color:#419f0f';
                            break;
                        default:
                            $stg_cl .= 'color:#696cff';
                            break;
                    }
                    $apvl_statusDetails = '<span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span>';
                    $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $canclRetrn_stage_no, $history_fornid,$stagenocol, $histry_act_status, $amount);
                }else{
                    $cncl_rtrn_raisedbyNm1 = '';
                    $cncl_rtrn_raisedDt1   = '';
                    $stat                  = '';
                    $data                  = '';
                    $st_style              = '';
                    $stg_cl                = '';
                    $parallel_stageremark  = '';
                    $apvl_statusDetails    = '';
                }
                //--for cancle or return cheque request 
                $add_IssuPrsn_html = ''; 
                if ($action == "activ_Chqlist_dtls") {
                    if ($tab_listdata != "pending_tab" || $tab_listdata != "hold_tab" || $tab_listdata != "return_tab" || $tab_listdata != "cancel_tab") {
                        if(in_array($recvdstatus, ['0', '1']) && in_array($chequ_cncl_retrnType, ['0', ''])){
                            $add_IssuPrsn_html = '<a href="view_chqCncl_Retrn.php?id='.$main_id.'&view=addata"><button type="button" class="btn btn-danger btn-xs mb-1"><i class="fa-solid fa-pen"></i> Cancel</button></a>';
                        }else if($recvdstatus == '2' && in_array($chequ_cncl_retrnType, ['0', ''])){
                            $add_IssuPrsn_html = '<a href="view_chqCncl_Retrn.php?id='.$main_id.'&view=addata"><button type="button" class="btn btn-info btn-xs mb-1"><i class="fa-solid fa-pen"></i> Return</button></a>';
                        }
                    }
                }
                $view_html = '<a href="view_chqCncl_Retrn.php?id='.$main_id.' "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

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
                        <td>'.$cncl_rtrn_raisedbyNm1.'</td>
                        <td>'.$cncl_rtrn_raisedDt1.'</td>
                        <td>'.$apvl_statusDetails.'</td>
                        <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
                        <td><font color="#057c87">' . $parallel_stageremark . '</font></td>
                        <td>'.$view_html.$add_IssuPrsn_html.'</td>
                        
                    </tr>';
                $i++;
            }
        }else{
            $output .='<tr><td colspan="26" style="color:red;"><center>Record Not Found</center></td></tr>';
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
