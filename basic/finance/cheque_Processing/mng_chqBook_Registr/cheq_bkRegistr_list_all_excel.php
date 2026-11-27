<?php 
    ob_start();
    $action = $_REQUEST['action'];
    $filename = "Cheque_Book_Register_Report_All_List.csv";
    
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
    $lineData = ["Sl. No.", "Organisation", "Bank Name", "Account Number", "Cheque Book Number", "Issue Date", "Total Cheque", "No. Of Cheque Used", "No. Of Cheque Remaining", "No. Of Cheque Reject", "No. Of Cheque Reject Pending","Created By","Created Date", "Status","Cheque Number", "Cheque Request Number", "Cheque Issue Date", "Cheque Due Date", "Party Name", "Amount", "Purpose", "Cheque Status"];


    fputcsv($output, $lineData);
    if ($action == "list_dtls"){
        //print_r($_REQUEST); exit();
        $sessionid    = $_SESSION['ERP_SESS_ID'];
        $wherecon     = "";
        $wherecon1    = "";
        $havingcon    = '';
        $all_data_arr = array();
        $pdate        = date('Y-m-d');

        $menuid       = $_REQUEST['menuid'];
        $orgId        = $_REQUEST['orgId'];
        $bnkId        = $_REQUEST['bnkId'];
        $acuntNo      = $_REQUEST['acuntNo'];
        $chq_bkNo     = $_REQUEST['chq_bkNo'];
        $total_chq    = $_REQUEST['total_chq'];;
        $createdId    = $_REQUEST['createdId'];;
        $from_dt      = $_REQUEST['from_dt'];
        $to_dt        = $_REQUEST['to_dt'];
        $sts          = $_REQUEST['sts'];
        $searchall    = trim($_REQUEST['searchall']);
        $tab_listdata =  $_REQUEST['tab_listdata'];
        
        //--Organisation
        if ($orgId != ""){
            $wherecon  .= "AND x.orgs='$orgId' ";
            $wherecon1 .= "AND n.orgs='$orgId' ";
        }
        //--Bank Name
        if ($bnkId != ""){
            $wherecon  .= "AND x.`banknm`='$bnkId' ";
            $wherecon1 .= "AND n.`banknm`='$bnkId' ";
        }
        //-- Account Number
        if ($acuntNo != ""){
            $wherecon  .= "AND x.`bankacno`='$acuntNo' ";
             $wherecon1 .= "AND n.`bankacno`='$acuntNo' ";
        } 
        //--Cheque Book Number 
        if ($chq_bkNo != ""){
            $wherecon  .= "AND x.`chkbk_no`='$chq_bkNo' ";
            $wherecon1 .= "AND n.`chkbk_no`='$chq_bkNo' ";
        }
        //--Total Cheque	
        if ($total_chq != "") {  
            $wherecon  .= " AND x.`no_of_leaf` = '$total_chq' ";
            $wherecon1 .= " AND n.`no_of_leaf` = '$total_chq' ";
        }
        //--craeted by 
        if ($createdId != ""){
            $wherecon .= "AND b.`createdby`='$createdId' ";
            $wherecon1 .= "AND n.`createdby`='$createdId' ";
        }
        //-status
        if ($sts != "") {
            $status_text = ($sts == "1") ? "Available" : "Complete";

            $wherecon .= " AND (
                CASE 
                    WHEN (
                        SELECT COUNT(no_ofchq)
                        FROM chq_bkno_list x4
                        WHERE x4.chqbkenty_id = x.id AND (x4.status = '4' OR x4.status = '2')
                    ) = x.no_of_leaf THEN 'Complete'
                    ELSE 'Available'
                END
            ) = '$status_text'";

            $wherecon1 .= " AND (
                CASE 
                    WHEN (
                        SELECT COUNT(no_ofchq)
                        FROM chq_bkno_list x4
                        WHERE x4.chqbkenty_id = n.id AND (x4.status = '4' OR x4.status = '2')
                    ) = n.no_of_leaf THEN 'Complete'
                    ELSE 'Available'
                END
            ) = '$status_text'";
        }


        if($from_dt !='' && $to_dt !=''){
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            /*$wherecon .= " AND x.`issudt` BETWEEN '".$fdt."' AND '".$tdt."' ";  
            $wherecon1 .= " AND n.`issudt` BETWEEN '".$fdt."' AND '".$tdt."' ";*/ 
            $wherecon .= " AND ( (x.`issudt` BETWEEN '".$fdt."' AND '".$tdt."' ) OR(date(x.created_on) BETWEEN '".$fdt."' AND '".$tdt."') )  ";  
            $wherecon1 .= " AND ( (n.`issudt` BETWEEN '".$fdt."' AND '".$tdt."' ) OR(date(n.created_on) BETWEEN '".$fdt."' AND '".$tdt."') )  "; 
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
                    $wherecon .= " AND ( (x.issudt = '" . $searchall1 . "') OR (date(x.created_on)= '" . $searchall1 . "') ) ";

                    $wherecon1 .= " AND ( (n.issudt = '" . $searchall1 . "') OR (date(n.created_on)= '" . $searchall1 . "') )";

                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                
                $wherecon .= " AND (
                    c.organisation LIKE '%$searchall%' OR 
                    a.bankname LIKE '%$searchall%' OR
                    d.accnum LIKE '%$searchall%' OR 
                    x.chkbk_no LIKE '%$searchall%' OR 
                    x.no_of_leaf LIKE '%$searchall%' OR 
                    b.fullname LIKE '%$searchall%' OR 

                    CAST((
                        SELECT COUNT(*) 
                        FROM chq_bkno_list x1 
                        JOIN chqissueentry y1 ON x1.id = y1.chqno 
                        WHERE x1.chqbkenty_id = x.id AND x1.status = '4' AND y1.approvestatus!='6'
                    ) AS CHAR) LIKE '%$searchall%' OR 

                    CAST((
                        SELECT COUNT(*) 
                        FROM chq_bkno_list x2 
                        WHERE x2.chqbkenty_id = x.id AND x2.status = '1' 
                        AND NOT EXISTS (
                            SELECT 1 FROM chqissueentry y2 WHERE y2.chqno = x2.id AND y2.approvestatus!='6'
                        )
                    ) AS CHAR) LIKE '%$searchall%' OR 

                    CAST((
                        SELECT COUNT(*) 
                        FROM chq_bkno_list x3 
                        WHERE x3.chqbkenty_id = x.id AND x3.status = '2'
                    ) AS CHAR) LIKE '%$searchall%' OR 
                    CAST((
                        SELECT COUNT(*) 
                        FROM chq_bkno_list x3 
                        WHERE x3.chqbkenty_id = x.id AND x3.status = '5'
                    ) AS CHAR) LIKE '%$searchall%' OR 
                    (
                        CASE 
                            WHEN (
                                SELECT COUNT(*) 
                                FROM chq_bkno_list x4 
                                WHERE x4.chqbkenty_id = x.id AND (x4.status = '4' OR x4.status = '2')
                            ) = IFNULL(x.no_of_leaf, 0)
                            THEN 'Complete'
                            ELSE 'Available'
                        END
                    ) LIKE '%$searchall%'
                )";

                $wherecon1 .= " AND (
                    c.organisation LIKE '%$searchall%' OR 
                    a.bankname LIKE '%$searchall%' OR
                    d.accnum LIKE '%$searchall%' OR 
                    n.chkbk_no LIKE '%$searchall%' OR 
                    n.no_of_leaf LIKE '%$searchall%' OR 
                    b.fullname LIKE '%$searchall%' OR 

                    CAST((
                        SELECT COUNT(*) 
                        FROM chq_bkno_list x1 
                        JOIN chqissueentry y1 ON x1.id = y1.chqno 
                        WHERE x1.chqbkenty_id = n.id AND x1.status = '4' AND y1.approvestatus!='6'
                    ) AS CHAR) LIKE '%$searchall%' OR 

                    CAST((
                        SELECT COUNT(*) 
                        FROM chq_bkno_list x2 
                        WHERE x2.chqbkenty_id = n.id AND x2.status = '1' 
                        AND NOT EXISTS (
                            SELECT 1 FROM chqissueentry y2 WHERE y2.chqno = x2.id AND y2.approvestatus!='6'
                        )
                    ) AS CHAR) LIKE '%$searchall%' OR 

                    CAST((
                        SELECT COUNT(*) 
                        FROM chq_bkno_list x3 
                        WHERE x3.chqbkenty_id = n.id AND x3.status = '2'
                    ) AS CHAR) LIKE '%$searchall%' OR 
                    CAST((
                        SELECT COUNT(*) 
                        FROM chq_bkno_list x5 
                        WHERE x5.chqbkenty_id = n.id AND x5.status = '5'
                    ) AS CHAR) LIKE '%$searchall%' OR 
                    (
                        CASE 
                            WHEN (
                                SELECT COUNT(*) 
                                FROM chq_bkno_list x4 
                                WHERE x4.chqbkenty_id = n.id AND (x4.status = '4' OR x4.status = '2')
                            ) = IFNULL(n.no_of_leaf, 0)
                            THEN 'Complete'
                            ELSE 'Available'
                        END
                    ) LIKE '%$searchall%'
                )";
                
            }
        }

        //---all query tab wise
        if ($tab_listdata == "available_tab") {
            
            $test = "SELECT n.*, m.totl, 
                (SELECT COUNT(x1.id) FROM chq_bkno_list x1 JOIN chqissueentry y1 ON x1.id = y1.chqno WHERE x1.chqbkenty_id = n.id AND x1.status = '4' AND y1.approvestatus!='6') AS totlusdchq, (SELECT COUNT(*) FROM chq_bkno_list x2 WHERE x2.chqbkenty_id = n.id AND x2.status = '1' AND NOT EXISTS (SELECT 1 FROM chqissueentry y2 WHERE y2.chqno = x2.id AND y2.approvestatus!='6')) AS totlrmainchq, 
                (SELECT COUNT(x3.id) FROM chq_bkno_list x3 WHERE x3.chqbkenty_id = n.id AND x3.status = '2') AS totlrjctchq,
                (SELECT COUNT(x5.id) FROM chq_bkno_list x5 WHERE x5.chqbkenty_id = n.id AND x5.status = '5') AS totlrjctchq_pending, 
                (CASE WHEN (SELECT COUNT(x4.id) FROM chq_bkno_list x4 WHERE x4.chqbkenty_id = n.id AND (x4.status = '4' OR x4.status = '2')) = IFNULL(n.no_of_leaf, 0) THEN 'Complete' ELSE 'Available' END) AS chqbk_status 
            FROM (SELECT x.*, a.bankname,b.`fullname`, c.organisation AS orgstn, d.accnum FROM chq_bkentry x JOIN fin_bankname a ON x.banknm = a.id JOIN prj_organisation c ON x.orgs = c.id JOIN fin_bank d ON x.bankacno = d.id JOIN `mstr_emp` b ON x.createdby=b.id WHERE x.status = '1' AND x.apvl_status = '1' $wherecon) AS n 
            JOIN (SELECT chqbkenty_id, COUNT(no_ofchq) AS totl FROM chq_bkno_list WHERE status = '1' GROUP BY chqbkenty_id) AS m ON n.id = m.chqbkenty_id ORDER BY n.id DESC";

        }
        else if($tab_listdata =="complete_tab"){
            
            $test = "SELECT n.*, m.totl, 
                (SELECT COUNT(x.no_ofchq) FROM chq_bkno_list x JOIN chqissueentry y ON x.id = y.chqno WHERE x.chqbkenty_id = n.id AND x.status = '4' AND y.approvestatus!='6') AS totlusdchq, (SELECT COUNT(id) FROM chq_bkno_list cb WHERE cb.chqbkenty_id = n.id AND cb.status = '1' AND NOT EXISTS (SELECT 1 FROM chqissueentry ci WHERE ci.chqno = cb.id AND ci.approvestatus!='6') ) AS totlrmainchq, 
                (SELECT COUNT(x.no_ofchq) FROM chq_bkno_list x WHERE x.chqbkenty_id = n.id AND x.status = '2') AS totlrjctchq,
                (SELECT COUNT(x.no_ofchq) FROM chq_bkno_list x WHERE x.chqbkenty_id = n.id AND x.status = '5') AS totlrjctchq_pending, 
                CASE WHEN ((SELECT COUNT(no_ofchq) FROM chq_bkno_list WHERE chqbkenty_id = n.id AND (status = '4' OR status = '2')) = n.no_of_leaf) THEN 'Complete' ELSE 'Available' END AS chqbk_status 
            FROM (SELECT x.*, a.bankname,b.`fullname`, c.organisation AS orgstn, d.accnum FROM chq_bkentry x JOIN fin_bankname a ON x.banknm = a.id JOIN prj_organisation c ON x.orgs = c.id JOIN fin_bank d ON x.bankacno = d.id JOIN `mstr_emp` b ON x.createdby=b.id WHERE x.status = '1' AND x.apvl_status = '1' $wherecon) AS n 
            JOIN (SELECT x.chqbkenty_id, COUNT(x.no_ofchq) AS totl FROM chq_bkno_list x JOIN chq_bkentry y ON x.chqbkenty_id = y.id WHERE (x.status = '4' OR x.status = '2') GROUP BY x.chqbkenty_id) AS m ON n.id = m.chqbkenty_id WHERE m.totl = n.no_of_leaf ORDER BY n.id DESC";
    
        }else{
            $test = "SELECT n.*, a.`bankname`, b.`fullname`, c.`organisation` AS orgstn, d.accnum, 
                ( SELECT COUNT(x1.no_ofchq) FROM chq_bkno_list x1 JOIN chqissueentry y1 ON x1.id = y1.chqno  WHERE x1.chqbkenty_id = n.id AND x1.status = '4' AND y1.approvestatus!='6') AS totlusdchq, 
                ( SELECT COUNT(x2.id) FROM chq_bkno_list x2 WHERE x2.chqbkenty_id = n.id AND x2.status = '1' AND NOT EXISTS ( SELECT 1 FROM chqissueentry y2 WHERE y2.chqno = x2.id AND y2.approvestatus!='6') ) AS totlrmainchq,
                ( SELECT COUNT(x3.no_ofchq) FROM chq_bkno_list x3 WHERE x3.chqbkenty_id = n.id AND x3.status = '2' ) AS totlrjctchq,
                ( SELECT COUNT(x5.no_ofchq) FROM chq_bkno_list x5 WHERE x5.chqbkenty_id = n.id AND x5.status = '5' ) AS totlrjctchq_pending,
                (CASE WHEN (SELECT COUNT(no_ofchq) FROM chq_bkno_list x4 WHERE x4.chqbkenty_id = n.id AND (x4.status = '4' OR x4.status = '2') ) = n.no_of_leaf THEN 'Complete' ELSE 'Available'  END ) AS chqbk_status 
            FROM chq_bkentry n  JOIN fin_bankname a ON n.banknm = a.id 
            JOIN mstr_emp b ON n.createdby = b.id 
            JOIN prj_organisation c ON n.orgs = c.id 
            JOIN fin_bank d ON n.bankacno = d.id  WHERE  n.status = '1' AND n.apvl_status = '1' $wherecon1 ORDER BY n.id DESC ";
        }
        $cheque_books = [];
        $ids = [];

        $result_main = mysqli_query($con, $test);
        if (!$result_main) die('Main Query Error: ' . mysqli_error($con));

        
        while ($row = mysqli_fetch_assoc($result_main)) {
            $row['leaves'] = [];
            $cheque_books[$row['id']] = $row;
            $ids[] = (int)$row['id'];
        }

        if (empty($ids)) {
            echo "No cheque books found.";
            exit;
        }

        $ids_in = implode(',', $ids);

        // Fetch all leaves in one go
        $leaf_sql = "SELECT x.no_ofchq, x.chqbkenty_id, x.status,  y.issuedate, y.validupto, y.prps_typ, y.party_other_nm, y.party_rl_nm, y.amount, y.prps_rl_nm, y.approvestatus, y.chqtyp, y.recvdstatus, y.canclRetrn_aproval_stats, y.chequ_cncl_retrnType, chqR.chquniqnm, p.pay_approval_stat FROM chq_bkno_list x
        LEFT JOIN chqissueentry y ON y.chqno = x.id AND y.approvestatus != '6'
        LEFT JOIN chq_rqentry chqR ON y.reqno = chqR.id
        LEFT JOIN fin_payment_entry_chq q ON y.id = q.chqno
        LEFT JOIN fin_payment_entry p ON p.id = q.payent_id WHERE x.chqbkenty_id IN ($ids_in) ";

        $leaf_result = mysqli_query($con, $leaf_sql);
        if (!$leaf_result) die('Leaf Query Error: ' . mysqli_error($con));

        // Organize leaves into their respective cheque books
        while ($leaf = mysqli_fetch_assoc($leaf_result)) {
            $book_id = $leaf['chqbkenty_id'];
            if (isset($cheque_books[$book_id])) {
                $cheque_books[$book_id]['leaves'][] = $leaf;
            }
        }
        

        $serial = 1;
        foreach ($cheque_books as $book) {
            $createdby   = $book['createdby']; // assuming it exists in $book
            $createdbyNm = getAllemployeedetails($con, $createdby); // get name by ID
            $issudt      = ($book['issudt']) ? date('d-m-Y', strtotime($book['issudt'])) : '';
            $created_on  = ($book['created_on']) ? date('d-m-Y H:i:s', strtotime($book['created_on'])) : '';
            
            /*$bookFields = [
                $book['orgstn'], $book['bankname'], $book['accnum'], $book['chkbk_no'],
                ($book['issudt']) ? date('d-m-Y', strtotime($book['issudt'])) : '',
                $book['no_of_leaf'], $book['totlusdchq'], $book['totlrmainchq'], $book['totlrjctchq'],
                $book['totlrjctchq_pending'], $book['chqbk_status']
            ];*/
            
            $bookFields = [
                $book['orgstn'],
                $book['bankname'],
                $book['accnum'],
                $book['chkbk_no'],
                $issudt,
                $book['no_of_leaf'],
                $book['totlusdchq'],
                $book['totlrmainchq'],
                $book['totlrjctchq'],
                $book['totlrjctchq_pending'],
                $book['chqbk_status'],
                $createdbyNm, 
                $created_on
            ];

            foreach ($book['leaves'] as $leaf) {
                $main_status      = $leaf['status'];
                $chqnumberData    = $leaf['no_ofchq'];
                $prps_rl_nm       = $leaf['prps_rl_nm'];
                $approvestatus    = $leaf['approvestatus'];
                $pay_approval_stat= $leaf['pay_approval_stat'];
                $recvdstatus      = $leaf['recvdstatus'];
                $chqtyp           = $leaf['chqtyp'];
                
                //--cheque retuen or cancle approve
                $canclRetrn_aproval_stats= $leaf['canclRetrn_aproval_stats'];  

                //-cheque return aur cancle type  1-Return Type Request, 2- Cancel Type Request
                $chequ_cncl_retrnType    = $leaf['chequ_cncl_retrnType'];

                //--valid upto date for checking
                $forLiv          = " ";
                if($main_status == '2'){
                    $issuedate       = "Reject";
                    $validcolorDtls  = "Reject";
                    $suplrnm         = "Reject";
                    $purpose_dtls    = "Reject";
                    $chequeStatus    = "Reject";
                    $chqRequniqnm    = "Reject";
                    $amount_data     = "Reject";
                
                    
                }else if($main_status == '5'){
                    $issuedate       = "Not Used";
                    $validcolorDtls  = "Not Used";
                    $suplrnm         = "Not Used";
                    $purpose_dtls    = "Not Used";
                    $chequeStatus    = "Cheque Reject Pending from Reject Cheque Book";
                    $chqRequniqnm    = "Not Used";
                    $amount_data     = "Not Used";
                
                    
                }else{
                    
                    $chqRequniqnm    = $leaf['chquniqnm'];
                    $issuedate       = ($leaf['issuedate'] !='') ? date('d-m-Y',strtotime($leaf['issuedate'])) :'';
                    $validupto = ($leaf['validupto'] != '0000-00-00' && $leaf['validupto'] != '') ? date('d-m-Y', strtotime($leaf['validupto'])) : '';

                    $validcolorDtls = htmlspecialchars($validupto);
                    
                    
                    //--party Name
                    if($leaf['prps_typ']==0){
                        $suplrnm     =   $leaf['party_other_nm'];
                    }else{
                        $sql = "SELECT `supplier_name` FROM prj_supplier WHERE `status`='1' AND `id`='" . $leaf['party_rl_nm'] . "'";
                        $res = mysqli_query($con, $sql);
                        $fthsplr = mysqli_fetch_assoc($res);
                        $suplrnm = isset($fthsplr['supplier_name']) ? $fthsplr['supplier_name'] : '';
                    }

                    //--Amount 
                    $amount_data = $leaf['amount'];

                    //-- purpose 
                    if($prps_rl_nm == ''){
                        $purpose_dtls = '';
                    }else{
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
                    }

                    //for cheque status 
                    if($approvestatus=='1' && ($chqtyp=='1' && empty($check_validupto)) && (empty($chequ_cncl_retrnType) || $chequ_cncl_retrnType=='0')){
                        $forLiv = "Used"; 
                    }

                    //--check cheque expired
                    $chqStatusDtails ='';
                    $expireddtls     = '';
                    $dtls            ='';
                    if (!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $pay_approval_stat != '2' && $canclRetrn_aproval_stats!='1' ) { 
                        $chqStatusDtails = "Used";
                    }
                    if (!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) && $pay_approval_stat != '2' && $canclRetrn_aproval_stats!='1' ) { 
                        $chqStatusDtails = "Expired";
                    }
                    if($approvestatus=='1' && $pay_approval_stat=='2' && $recvdstatus=='2' && $canclRetrn_aproval_stats!='1'){ 
                        $chqStatusDtails = "Completed"; 
                    }
                    if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats=='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='1' ){
                        
                        $chqStatusDtails = $expireddtls . "Returned";
                    }
                    if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats=='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='2'){ 
                        
                        $chqStatusDtails = $expireddtls . "Cancelled";
                    }
                    if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats!='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='1'){

                        if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $canclRetrn_aproval_stats=='6'){
                            $dtls = "Used";
                        }else{
                            $dtls = "Return Initiated";
                        }  
                        $chqStatusDtails = $expireddtls . $dtls;
                    }
                    if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats!='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='2'){

                        if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $canclRetrn_aproval_stats=='6'){
                            $dtls = "Active";
                        }else{
                            $dtls = "Cancel Initiated";
                        } 
                        $chqStatusDtails = $expireddtls . $dtls;
                    }
                    
                    
                    $chequeStatus = $forLiv . " " . $chqStatusDtails;
                    
                    
                }
                
                // Final line
                $lineData = array_merge([
                    $serial++,
                ], $bookFields, [
                    $chqnumberData,
                    $chqRequniqnm,
                    $issuedate,
                    $validupto,
                    $suplrnm,
                    $amount_data,
                    $purpose_dtls,
                    $chequeStatus,
                    
                ]);

                fputcsv($output, $lineData);
            }
        }
       

    }
    fclose($output);
    ob_end_flush();
    exit();
?>