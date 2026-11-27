<?php
    ob_start();
    require_once('../../../auth.php');
    require_once('../../../config.php'); 
    include_once('../../../approvalmatrixfunction.php');
    include_once("../../../mpdf/mpdf/mpdf.php");
    
    $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');

    // Set a simple Footer including the page number
    $mpdf->setFooter('{PAGENO}'); 
    
    
    $action = $_REQUEST['action'];
    if ($action == "list_dtls"){
        //print_r($_REQUEST); exit();
        $sessionid    = $_SESSION['ERP_SESS_ID'];
        $wherecon     = "";
        $wherecon1    = "";
        $havingcon    = '';
        $all_data_arr = array();
        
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
        ?>

        <div id="page_print">
           <div id="print_header"></div>
            <div id="print_body">
                <div class="full_page">
                    <h2 align="center">Cheque Book Register List Details</h2>
                    <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr>
                                <th class="text-center">Sl. No.</th>
                                <th class="text-center">Organisation</th>
                                <th class="text-center">Bank Name</th>
                                <th class="text-center">Account Number</th>
                                <th class="text-center">Cheque Book Number</th>
                                <th class="text-center">Issue  Date</th>
                                <th class="text-center">Total Cheque</th>
                                <th class="text-center">No. Of Cheque Used</th>
                                <th class="text-center">No. Of Cheque Remaining</th>
                                <th class="text-center">No. Of Cheque Reject</th>
                                <th class="text-center">No. Of Cheque Reject Pending</th>
                                <th class="text-center">Created By</th>
                                <th class="text-center">Created Date</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            //---all query tab wise
                            if ($tab_listdata == "available_tab") {
                                //--old code for available tab
                                //$test = "SELECT x.*,a.`bankname`,b.`fullname`,c.`organisation` as orgstn, d.accnum FROM `chq_bkentry` x,`fin_bankname` a,`mstr_emp` b ,prj_organisation c,`fin_bank` d WHERE x.`orgs`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`banknm`=a.`id` AND x.`bankacno`=d.`id` AND x.`apvl_status`='1' ".$wher." ORDER BY x.`id` desc";
                                
                                $test = "SELECT n.*, m.totl, 
                                    (SELECT COUNT(x1.id) FROM chq_bkno_list x1 JOIN chqissueentry y1 ON x1.id = y1.chqno WHERE x1.chqbkenty_id = n.id AND x1.status = '4' AND y1.approvestatus!='6') AS totlusdchq, (SELECT COUNT(*) FROM chq_bkno_list x2 WHERE x2.chqbkenty_id = n.id AND x2.status = '1' AND NOT EXISTS (SELECT 1 FROM chqissueentry y2 WHERE y2.chqno = x2.id AND y2.approvestatus!='6')) AS totlrmainchq, 
                                    (SELECT COUNT(x3.id) FROM chq_bkno_list x3 WHERE x3.chqbkenty_id = n.id AND x3.status = '2') AS totlrjctchq,
                                    (SELECT COUNT(x5.id) FROM chq_bkno_list x5 WHERE x5.chqbkenty_id = n.id AND x5.status = '5') AS totlrjctchq_pending, 
                                    (CASE WHEN (SELECT COUNT(x4.id) FROM chq_bkno_list x4 WHERE x4.chqbkenty_id = n.id AND (x4.status = '4' OR x4.status = '2')) = IFNULL(n.no_of_leaf, 0) THEN 'Complete' ELSE 'Available' END) AS chqbk_status 
                                FROM (SELECT x.*, a.bankname,b.`fullname`, c.organisation AS orgstn, d.accnum FROM chq_bkentry x JOIN fin_bankname a ON x.banknm = a.id JOIN prj_organisation c ON x.orgs = c.id JOIN fin_bank d ON x.bankacno = d.id JOIN `mstr_emp` b ON x.createdby=b.id WHERE x.status = '1' AND x.apvl_status = '1' $wherecon) AS n 
                                JOIN (SELECT chqbkenty_id, COUNT(no_ofchq) AS totl FROM chq_bkno_list WHERE status = '1' GROUP BY chqbkenty_id) AS m ON n.id = m.chqbkenty_id ORDER BY n.id DESC";
                    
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
                                JOIN (SELECT x.chqbkenty_id, COUNT(x.no_ofchq) AS totl FROM chq_bkno_list x JOIN chq_bkentry y ON x.chqbkenty_id = y.id WHERE (x.status = '4' OR x.status = '2') GROUP BY x.chqbkenty_id) AS m ON n.id = m.chqbkenty_id WHERE m.totl = n.no_of_leaf ORDER BY n.id DESC";
                        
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
                                JOIN fin_bank d ON n.bankacno = d.id  WHERE  n.status = '1' AND n.apvl_status = '1' $wherecon1 ORDER BY n.id DESC ";
                            }
                            $result = mysqli_query($con, $test);
                            if (!$result) {
                                die('SQL Error: ' . mysqli_error($con));
                            }

                            $i = 1;
                            $total_data = mysqli_num_rows($result);
                            if($total_data > 0){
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
                                    echo '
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
                                        </tr>';
                                    $i++;
                                }
                            }else{
                                echo '<tr><td colspan="14" style="color:red;"><center>Record Not Found</center></td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php
        $content = ob_get_contents();
        ob_end_clean();
        $customCss = '
            table, th, td {
                border: 1px solid black;
                border-collapse: collapse;
            }
            .table td, .table th {
                font-size: 11px;
            }
            .bordn {
                border-bottom: none;
            }
            th {
                background-color: #bce8f1;
            }
        ';

        $mpdf->WriteHTML($customCss, 1);
        $mpdf->WriteHTML($content, 2);
        $mpdf->Output('Cheque_Book_Register_Report_List.pdf', 'D');
        
        
    }
?>
