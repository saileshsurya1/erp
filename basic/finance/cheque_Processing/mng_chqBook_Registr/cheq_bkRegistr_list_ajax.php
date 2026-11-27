<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    //echo mysqli_error($con);
    $action = $_REQUEST['action'];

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
        
        $sessionid    = $_SESSION['ERP_SESS_ID'];
        $output       = "";
        $output1      = "";
        $wherecon     = "";
        $wherecon1    = "";
        $havingcon    = '';
        $all_data_arr = array();
        
        $menuid       = $_POST['menuid'];
        $orgId        = $_POST['orgId'];
        $bnkId        = $_POST['bnkId'];
        $acuntNo      = $_POST['acuntNo'];
        $chq_bkNo     = $_POST['chq_bkNo'];
        $total_chq    = $_POST['total_chq'];;
        $createdId    = $_POST['createdId'];;
        $from_dt      = $_POST['from_dt'];
        $to_dt        = $_POST['to_dt'];
        $sts          = $_POST['sts'];
        $searchall    = trim($_POST['searchall']);
        $tab_listdata =  $_POST['tab_listdata'];
        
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
        
        $col = $_POST['col'];
        $ord = $_POST['ord'];

        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY n.`id` desc";
        } else {
            if($tab_listdata == "available_tab" || $tab_listdata =="complete_tab"){
                if($col == 'organisation'){
                    $order_by = "ORDER BY n.orgstn ". $ord; 
                }elseif($col == 'bankname'){
                    $order_by = "ORDER BY n.bankname ". $ord; 
                }elseif($col == 'accnum'){
                    //$order_by = "ORDER BY n.accnum ". $ord; 
                    $order_by = "ORDER BY CAST(n.accnum AS DECIMAL(20,0)) $ord";
                }elseif($col == 'cheque_bookNo'){
                    $order_by = "ORDER BY CAST(n.chkbk_no AS UNSIGNED) $ord"; 
                }elseif($col == 'issudt'){
                    $order_by = "ORDER BY n.issudt ". $ord; 
                }elseif($col == 'createdDate'){
                    $order_by = "ORDER BY n.created_on ". $ord; 
                }elseif($col == 'createdBy'){
                    $order_by = "ORDER BY n.fullname ". $ord; 
                }elseif($col == 'no_of_leaf'){
                    $order_by = "ORDER BY CAST(n.no_of_leaf AS UNSIGNED) $ord"; 
                }elseif($col == 'totlusdchq'){
                    $order_by = "ORDER BY CAST(totlusdchq AS UNSIGNED) $ord"; 
                }elseif($col == 'totlrmainchq'){
                    $order_by = "ORDER BY CAST(totlrmainchq AS UNSIGNED) $ord";
                }elseif($col == 'totlrjctchq'){
                    $order_by = "ORDER BY CAST(totlrjctchq AS UNSIGNED) $ord";
                }elseif($col == 'totlrjctchq_pending'){
                    $order_by = "ORDER BY CAST(totlrjctchq_pending AS UNSIGNED) $ord";
                }elseif($col == 'chqbk_status'){
                    $order_by = "ORDER BY chqbk_status $ord";
                }
                else{
                    $order_by = " ORDER BY " . $col .' '. $ord;
                }
            }else{
                if($col == 'organisation'){
                    $order_by = "ORDER BY c.organisation ". $ord; 
                    
                }elseif($col == 'bankname'){
                    $order_by = "ORDER BY a.bankname ". $ord; 
                }elseif($col == 'accnum'){
                    //$order_by = "ORDER BY d.accnum ". $ord; 
                    $order_by = "ORDER BY CAST(d.accnum AS DECIMAL(20,0)) $ord";
                }elseif($col == 'cheque_bookNo'){
                    $order_by = "ORDER BY CAST(n.chkbk_no AS UNSIGNED) $ord"; 
                }elseif($col == 'issudt'){
                    $order_by = "ORDER BY n.issudt ". $ord; 
                }elseif($col == 'createdDate'){
                    $order_by = "ORDER BY n.created_on ". $ord; 
                }elseif($col == 'createdBy'){
                    $order_by = "ORDER BY b.fullname ". $ord; 
                }elseif($col == 'no_of_leaf'){
                    $order_by = "ORDER BY CAST(n.no_of_leaf AS UNSIGNED) $ord"; 
                }elseif($col == 'totlusdchq'){
                    $order_by = "ORDER BY CAST(totlusdchq AS UNSIGNED) $ord";
                }elseif($col == 'totlrmainchq'){
                    $order_by = "ORDER BY CAST(totlrmainchq AS UNSIGNED) $ord";
                }elseif($col == 'totlrjctchq'){
                    $order_by = "ORDER BY CAST(totlrjctchq AS UNSIGNED) $ord";
                }elseif($col == 'totlrjctchq_pending'){
                    $order_by = "ORDER BY CAST(totlrjctchq_pending AS UNSIGNED) $ord";
                }elseif($col == 'chqbk_status'){
                    $order_by = "ORDER BY chqbk_status $ord";
                }
                else{
                    $order_by = " ORDER BY " . $col .' '. $ord;
                }
            }
            
        }

        if ($tab_listdata == "available_tab") {
            //--old code for available tab
            //$test = "SELECT x.*,a.`bankname`,b.`fullname`,c.`organisation` as orgstn, d.accnum FROM `chq_bkentry` x,`fin_bankname` a,`mstr_emp` b ,prj_organisation c,`fin_bank` d WHERE x.`orgs`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`banknm`=a.`id` AND x.`bankacno`=d.`id` AND x.`apvl_status`='1' ".$wher." ORDER BY x.`id` desc";
            
            $test = "SELECT n.*, m.totl, 
                (SELECT COUNT(x1.id) FROM chq_bkno_list x1 JOIN chqissueentry y1 ON x1.id = y1.chqno WHERE x1.chqbkenty_id = n.id AND x1.status = '4' AND y1.approvestatus!='6') AS totlusdchq, (SELECT COUNT(*) FROM chq_bkno_list x2 WHERE x2.chqbkenty_id = n.id AND x2.status = '1' AND NOT EXISTS (SELECT 1 FROM chqissueentry y2 WHERE y2.chqno = x2.id AND y2.approvestatus!='6')) AS totlrmainchq, 
                (SELECT COUNT(x3.id) FROM chq_bkno_list x3 WHERE x3.chqbkenty_id = n.id AND x3.status = '2') AS totlrjctchq,
                (SELECT COUNT(x5.id) FROM chq_bkno_list x5 WHERE x5.chqbkenty_id = n.id AND x5.status = '5') AS totlrjctchq_pending, 
                (CASE WHEN (SELECT COUNT(x4.id) FROM chq_bkno_list x4 WHERE x4.chqbkenty_id = n.id AND (x4.status = '4' OR x4.status = '2')) = IFNULL(n.no_of_leaf, 0) THEN 'Complete' ELSE 'Available' END) AS chqbk_status 
            FROM (SELECT x.*, a.bankname,b.`fullname`, c.organisation AS orgstn, d.accnum FROM chq_bkentry x JOIN fin_bankname a ON x.banknm = a.id JOIN prj_organisation c ON x.orgs = c.id JOIN fin_bank d ON x.bankacno = d.id JOIN `mstr_emp` b ON x.createdby=b.id WHERE x.status = '1' AND x.apvl_status = '1' $wherecon) AS n 
            JOIN (SELECT chqbkenty_id, COUNT(no_ofchq) AS totl FROM chq_bkno_list WHERE status = '1' GROUP BY chqbkenty_id) AS m ON n.id = m.chqbkenty_id $order_by";

        }
        else if($tab_listdata =="complete_tab"){
            //--old code for complete tab
            //$test = "SELECT n.* FROM (SELECT x.*,a.`bankname`,c.organisation as orgstn, d.accnum FROM chq_bkentry x,`fin_bankname` a, prj_organisation c,`fin_bank` d WHERE x.orgs=c.id AND x.`banknm`=a.`id` AND x.`bankacno`=d.`id` AND x.status='1' AND x.apvl_status='1' ".$wher." ORDER BY x.`id` desc) AS n JOIN (SELECT x.chqbkenty_id, COUNT(x.no_ofchq) totl FROM chq_bkno_list x, chq_bkentry y WHERE x.chqbkenty_id = y.id AND ((x.status='4' OR x.status='2') OR (x.status='4' AND x.status='2')) GROUP BY x.chqbkenty_id) AS m ON n.id=m.chqbkenty_id WHERE m.`totl` = n.`no_of_leaf`"; 

            $test = "SELECT n.*, m.totl, 
                (SELECT COUNT(x.no_ofchq) FROM chq_bkno_list x JOIN chqissueentry y ON x.id = y.chqno WHERE x.chqbkenty_id = n.id AND x.status = '4' AND y.approvestatus!='6') AS totlusdchq, (SELECT COUNT(id) FROM chq_bkno_list cb WHERE cb.chqbkenty_id = n.id AND cb.status = '1' AND NOT EXISTS (SELECT 1 FROM chqissueentry ci WHERE ci.chqno = cb.id AND ci.approvestatus!='6') ) AS totlrmainchq, 
                (SELECT COUNT(x.no_ofchq) FROM chq_bkno_list x WHERE x.chqbkenty_id = n.id AND x.status = '2') AS totlrjctchq,
                (SELECT COUNT(x.no_ofchq) FROM chq_bkno_list x WHERE x.chqbkenty_id = n.id AND x.status = '5') AS totlrjctchq_pending, 
                CASE WHEN ((SELECT COUNT(no_ofchq) FROM chq_bkno_list WHERE chqbkenty_id = n.id AND (status = '4' OR status = '2')) = n.no_of_leaf) THEN 'Complete' ELSE 'Available' END AS chqbk_status 
            FROM (SELECT x.*, a.bankname,b.`fullname`, c.organisation AS orgstn, d.accnum FROM chq_bkentry x JOIN fin_bankname a ON x.banknm = a.id JOIN prj_organisation c ON x.orgs = c.id JOIN fin_bank d ON x.bankacno = d.id JOIN `mstr_emp` b ON x.createdby=b.id WHERE x.status = '1' AND x.apvl_status = '1' $wherecon) AS n 
            JOIN (SELECT x.chqbkenty_id, COUNT(x.no_ofchq) AS totl FROM chq_bkno_list x JOIN chq_bkentry y ON x.chqbkenty_id = y.id WHERE (x.status = '4' OR x.status = '2') GROUP BY x.chqbkenty_id) AS m ON n.id = m.chqbkenty_id WHERE m.totl = n.no_of_leaf $order_by";
    
        }else{
            //--old code for all 
            //$test = "SELECT x.*,a.`bankname`,b.`fullname`,c.`organisation` as orgstn, d.accnum FROM `chq_bkentry` x,`fin_bankname` a,`mstr_emp` b ,prj_organisation c,`fin_bank` d WHERE x.`orgs`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`banknm`=a.`id` AND x.`bankacno`=d.`id` AND x.`apvl_status`='1' ".$wher." ORDER BY x.`id` desc";
            $test = "SELECT n.*, a.`bankname`, b.`fullname`, c.`organisation` AS orgstn, d.accnum, 
                ( SELECT COUNT(x1.no_ofchq) FROM chq_bkno_list x1 JOIN chqissueentry y1 ON x1.id = y1.chqno  WHERE x1.chqbkenty_id = n.id AND x1.status = '4' AND y1.approvestatus!='6') AS totlusdchq, 
                ( SELECT COUNT(x2.id) FROM chq_bkno_list x2 WHERE x2.chqbkenty_id = n.id AND x2.status = '1' AND NOT EXISTS ( SELECT 1 FROM chqissueentry y2 WHERE y2.chqno = x2.id AND y2.approvestatus!='6') ) AS totlrmainchq,
                ( SELECT COUNT(x3.no_ofchq) FROM chq_bkno_list x3 WHERE x3.chqbkenty_id = n.id AND x3.status = '2' ) AS totlrjctchq,
                ( SELECT COUNT(x5.no_ofchq) FROM chq_bkno_list x5 WHERE x5.chqbkenty_id = n.id AND x5.status = '5' ) AS totlrjctchq_pending,
                (CASE WHEN (SELECT COUNT(no_ofchq) FROM chq_bkno_list x4 WHERE x4.chqbkenty_id = n.id AND (x4.status = '4' OR x4.status = '2') ) = n.no_of_leaf THEN 'Complete' ELSE 'Available'  END ) AS chqbk_status 
            FROM chq_bkentry n  JOIN fin_bankname a ON n.banknm = a.id 
            JOIN mstr_emp b ON n.createdby = b.id 
            JOIN prj_organisation c ON n.orgs = c.id 
            JOIN fin_bank d ON n.bankacno = d.id  WHERE  n.status = '1' AND n.apvl_status = '1' $wherecon1 $order_by ";
        }

       
       
        $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        $result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        $result = mysqli_query($con, $filter_query);
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($result)) {
                $main_id         = $fetch->id;
                $orgNm           = $fetch->orgstn;
                $bankname        = $fetch->bankname;
                $accNum          = $fetch->accnum;
                $chqbk_no        = $fetch->chkbk_no;
                $totl_chqNo      = $fetch->no_of_leaf;
                $createdby       = $fetch->createdby;
                $createdbyNm     = getAllemployeedetails($con, $createdby);
                $issudt          = ($fetch->issudt !='') ? date('d-m-Y',strtotime($fetch->issudt)) :'';
                $created_on      = ($fetch->created_on != '') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '';

                //--total used cheque old  
                /* $usdchq = mysqli_query($con, "SELECT COUNT(x.no_ofchq) as totlusdchq, y.chqno FROM `chq_bkno_list`x, `chqissueentry` y WHERE x.id=y.chqno AND x.chqbkenty_id='$main_id' AND x.status='4'");
                if(mysqli_num_rows($usdchq) > 0){
                    $ftchchqusd = mysqli_fetch_object($usdchq);
                    echo $ftchchqusd->totlusdchq;
                }else{
                    echo "0";
                } */
                $total_usedChq   = $fetch->totlusdchq;

                //--total remaining cheque old  
                /* $remanchq = mysqli_query($con, "SELECT COUNT(id) as totlrmainchq FROM `chq_bkno_list` WHERE `chq_bkno_list`.chqbkenty_id='$fetch->id' AND `chq_bkno_list`.status='1' AND NOT EXISTS (SELECT * FROM `chqissueentry` WHERE `chqissueentry`.chqno = `chq_bkno_list`.id)");
                if(mysqli_num_rows($remanchq) > 0){
                    $ftchreman_chq = mysqli_fetch_object($remanchq);
                    echo $ftchreman_chq->totlrmainchq;
                }else{
                    echo "0";
                } */
                $total_remainChq = $fetch->totlrmainchq;
                
                //--total reject cheque old  
                /* $rejctchq = mysqli_query($con, "SELECT COUNT(x.no_ofchq) as totlrjctchq FROM `chq_bkno_list`x WHERE x.chqbkenty_id='$fetch->id' AND x.status='2' ");
                if(mysqli_num_rows($rejctchq) > 0){
                    $ftchrejctchq = mysqli_fetch_object($rejctchq);
                    echo $ftchrejctchq->totlrjctchq;
                }else{
                    echo "0";
                } */
                $total_rejctChq  = $fetch->totlrjctchq;
                
                //--toal cheque available or complete 
                /*$totlchq = mysqli_query($con, "SELECT COUNT(no_ofchq) as totl FROM `chq_bkno_list` WHERE chqbkenty_id='$fetch->id' AND ((status='4' OR status='2') OR (status='4' AND status='2'))");
                $ftchtotlchq = mysqli_fetch_object($totlchq);
                if($ftchtotlchq->totl == $fetch->no_of_leaf){
                    echo "<span style='color:green'>Complete </span>";
                }else{
                    echo "<span style='color:blue'>Available</span>";
                }*/

                $totlrjctchq_pending = $fetch->totlrjctchq_pending;

                $chq_status      = "<span style='color:" . ($fetch->chqbk_status == 'Complete' ? 'green' : 'blue') . "'>" . $fetch->chqbk_status . "</span>"; 
                
                $view_html = '<a href="view_cheq_bkRegistr.php?id='.$main_id.' "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
                
                $output .='
                    <tr>
                        <td>'.$i.'</td>
                        <td>'.$orgNm.'</td>
                        <td>'.$bankname.'</td>
                        <td>'.$accNum.'</td>
                        <td>'.$chqbk_no.'</td>
                        <td>'.$issudt.'</td>
                        <td>'.$totl_chqNo.'</td>
                        <td>'.$total_usedChq.'</td>
                        <td>'.$total_remainChq.'</td>
                        <td>'.$total_rejctChq.'</td>
                        <td>'.$totlrjctchq_pending.'</td>
                        <td>'.$createdbyNm.'</td>
                        <td>'.$created_on.'</td>
                        <td>'.$chq_status.'</td>
                        <td>'.$view_html.'</td>
                        
                    </tr>';
                $i++;
            }
        }else{
            $output .='<tr><td colspan="15" style="color:red;"><center>Record Not Found</center></td></tr>';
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
