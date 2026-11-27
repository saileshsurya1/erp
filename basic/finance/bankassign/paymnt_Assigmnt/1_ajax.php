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
        
        $sessionid  = $_SESSION['ERP_SESS_ID'];
        $output     = "";
        $output1    = "";
        $wherecon   = "";
        $wherecon1  = "";
        $date_filter= "";
        $havingcon  = "";
        
        $pdate     = date('Y-m-d');  
        $orgid     = $_POST['orgid'];
        $acc_nm    = $_POST['acc_nm'];
        $accNo     = $_POST['accNo'];
        $bnkNm     = $_POST['bnkNm'];
        $brnchNm   = $_POST['brnchNm'];
        $acctyp    = $_POST['acctyp'];
        $acc_amnt  = $_POST['acc_amnt'];
        $from_dt   = $_POST['from_dt'];
        $to_dt     = $_POST['to_dt'];
        $searchall = trim($_POST['searchall']);

        // Calculate total days between dates
        $date1 = new DateTime($from_dt);
        $date2 = new DateTime($to_dt);
        $total_days = $date2->diff($date1)->days + 1;

        //--Orgnisation Name
        if ($orgid != ""){
            $wherecon .= " AND x.`orgid`='$orgid' ";
        }
        //--Account Name
        if ($acc_nm != ""){
            $wherecon .= " AND x.`id`='$acc_nm' ";
        }
        //-- Account Number
        if ($accNo != ""){
            $wherecon .= " AND x.`accntnum`='$accNo' ";
        }
        //--Bank Name 
        if ($bnkNm != ""){
            $wherecon .= " AND x.`bnkname`='$bnkNm' ";
        }
        //-- Branch name 
        if ($brnchNm != "") {  
            $wherecon .= " AND ( (x.acc_type = '1' AND fb.branch = '$brnchNm') OR (x.acc_type = '2' AND wc.bnkloc = '$brnchNm') ) ";
        }
        //-- Account Type
        if ($acctyp != "") {  
            $wherecon .= " AND x.`acc_type` = '$acctyp' ";
        }
        //-- Account amount
        if ($acc_amnt != "") {  
            $wherecon .= " AND x.`accamount` = '$acc_amnt' ";
        }
        //-- Date wise filter
        if($from_dt !='' && $to_dt !=''){
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $date_filter .= " AND imp.`transac_dt` BETWEEN '".$fdt."' AND '".$tdt."' ";  
            $wherecon1 .= " imp.`transac_dt` BETWEEN '".$fdt."' AND '".$tdt."' ";  
        }

        //- for all search
        if ($searchall != '') {
            $clean_search = str_replace(',', '', $searchall);
            $havingcon = " HAVING (
                acctype LIKE '%$searchall%' OR
                branch_name LIKE '%$searchall%' OR
                bank_name LIKE '%$searchall%' OR
                accamount LIKE '%$searchall%' OR
                x.accnm LIKE '%$searchall%' OR 
                o.organisation LIKE '%$searchall%' OR 
                x.accntnum LIKE '%$searchall%' OR
                DATE_FORMAT(last_transctn_dt, '%Y-%m-%d') LIKE '%$searchall%' OR
                DATE_FORMAT(last_transctn_dt, '%d-%m-%Y') LIKE '%$searchall%' OR
                REPLACE(FORMAT(erp_upload_CB, 2), ',', '') LIKE '%$clean_search%' OR
                REPLACE(FORMAT(total_credit, 2), ',', '') LIKE '%$clean_search%' OR
                REPLACE(FORMAT(total_debit, 2), ',', '') LIKE '%$clean_search%' OR
                mismatch_days_count LIKE '%$searchall%'
            ) ";
        }      
        $col = $_POST['col'];
        $ord = $_POST['ord'];

        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY x.`id` desc";
            
        } else {
            if ($col == 'accnum') {
                $order_by = "ORDER BY CAST(x.accntnum AS UNSIGNED) $ord";
            }
            elseif($col == 'bnk'){
                $order_by = "ORDER BY CASE WHEN x.acc_type = '1' THEN fb.bnkname WHEN x.acc_type = '2' THEN wc.alies_name END $ord";
            }elseif ($col == 'branch') {
                $order_by = "ORDER BY CASE WHEN x.acc_type = '1' THEN fb.branch WHEN x.acc_type = '2' THEN wc.bnkloc END $ord";
            }elseif ($col == 'acctype') { 
                $order_by = "ORDER BY CASE WHEN x.acc_type = '1' THEN 'Bank' WHEN x.acc_type = '2' THEN 'Working Capital' END $ord";

            }elseif ($col == 'erp_upload_CB') { 
                $order_by = " ORDER BY erp_upload_CB $ord";
            }
            elseif ($col == 'total_credit') { 
                $order_by = " ORDER BY total_credit $ord";
            }
            elseif ($col == 'total_debit') { 
                $order_by = " ORDER BY total_debit $ord";
            }
            elseif ($col == 'mismatch_days_count') { 
                $order_by = " ORDER BY mismatch_days_count $ord";
            }elseif ($col == 'lsttransactdt') { 
                $order_by = " ORDER BY last_transctn_dt $ord";
            } 
            elseif ($col == 'lastuploaddt') { 
                $order_by = " ORDER BY last_upload_dt $ord";
            } else{
                $order_by = " ORDER BY " . $col .' '. $ord;
            }
            
           
        }

        $test = "SELECT x.`id`, x.`acc_type`, x.`bnkname` AS bnkid, x.`accnm`, x.`accntnum`, x.`accamount`, CASE 
                WHEN x.acc_type = '1' THEN fb.bnkname 
                WHEN x.acc_type = '2' THEN wc.alies_name
                ELSE 'Not Available'
            END AS bank_name,
            CASE 
                WHEN x.acc_type = '1' THEN fb.branch
                WHEN x.acc_type = '2' THEN wc.bnkloc
                ELSE 'Not Available'
            END AS branch_name,
            CASE 
                WHEN x.acc_type = '1' THEN 'Bank'
                WHEN x.acc_type = '2' THEN 'Working Capital'
                ELSE 'Not Available'
            END AS acctype, o.`organisation`, SUM(imp.transac_amt) AS erp_upload_CB, MAX(imp.transac_dt) AS last_transctn_dt,MAX(stmt.upload_dt) AS last_upload_dt,
            SUM(CASE WHEN imp.transac_type = 'credit' THEN imp.transac_amt ELSE 0 END) AS total_credit, SUM(CASE WHEN imp.transac_type = 'debit' THEN imp.transac_amt ELSE 0 END) AS total_debit, COUNT(DISTINCT CASE WHEN $wherecon1 THEN DATE(imp.transac_dt) 
            END) AS match_days_count, " . $total_days . " - COUNT(DISTINCT CASE WHEN $wherecon1 THEN DATE(imp.transac_dt) 
            END) AS mismatch_days_count  FROM `fin_bankaccount` x 
            LEFT JOIN `prj_organisation` o ON o.`id` = x.`orgid` 
            LEFT JOIN `fin_bank` fb ON fb.`id` = x.`bnkname` 
            LEFT JOIN `fin_work_capital` wc ON wc.`id` = x.`bnkname`   
            LEFT JOIN `fin_banking_imports` imp ON imp.`account_num` = x.`accntnum`
            INNER JOIN `fin_payment_entry` p ON (p.`bnkimprt_id` = imp.`id` AND p.`pay_approval_stat` NOT IN ('6','3'))
            LEFT JOIN `fin_statement_preview` stmt ON stmt.`id` = imp.`preview_id` WHERE x.`status`='1' $wherecon  $date_filter GROUP BY x.id  $havingcon $order_by ";

        $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        $result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        $result = mysqli_query($con, $filter_query);
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($result)) {
                $main_id       = $fetch->id;
                $accnm         = $fetch->accnm;
                $orgNm         = $fetch->organisation;
                $accntnum      = $fetch->accntnum;
                $bank_name     = $fetch->bank_name;
                $branch_name   = $fetch->branch_name;
                $acctype       = $fetch->acctype;
                $accamount     = ($fetch->accamount!='') ? "&#8377; " . number_format($fetch->accamount, 2) : '0.00'; ;
                $total_credit  = "&#8377; " . number_format( $fetch->total_credit, 2);
                $total_debit   = "&#8377; " . number_format( $fetch->total_debit, 2);
                $erp_upload_CB = ($fetch->erp_upload_CB !='') ? "&#8377; " . number_format($fetch->erp_upload_CB, 2) : '0.00';

                //--
                //$qry = mysqli_query($con, "SELECT SUM(y.transac_amt) AS transac_amt_Data, MAX(y.transac_dt) AS last_dt FROM fin_payment_entry x JOIN fin_banking_imports y ON (x.bnkimprt_id = y.id ) JOIN fin_bankaccount b ON x.bankacc_id = b.id WHERE x.pay_approval_stat = '2' AND x.status = '1' AND x.bankacc_id = '$main_id' AND y.`transac_dt` BETWEEN '$from_dt' AND '$to_dt' ");
                $qry = mysqli_query($con, "SELECT SUM(y.transac_amt) AS transac_amt_Data FROM fin_payment_entry x JOIN fin_banking_imports y ON (x.bnkimprt_id = y.id ) JOIN fin_bankaccount b ON x.bankacc_id = b.id WHERE x.pay_approval_stat = '2' AND x.status = '1' AND x.bankacc_id = '$main_id' AND y.`transac_dt` BETWEEN '$from_dt' AND '$to_dt' ");
                $ftch_data = mysqli_fetch_object($qry);
                $transac_amt_Data = $ftch_data->transac_amt_Data;

                $erp_assigned_CB  = ($transac_amt_Data !='') ? "&#8377; " . number_format($transac_amt_Data, 2) : '0.00';
                $pending          = $fetch->erp_upload_CB - $transac_amt_Data;
                $assignment_pend  = "&#8377; " . number_format($pending, 2);
                $last_upload_dt   = ($fetch->last_upload_dt !='') ? date('d-m-Y',strtotime($fetch->last_upload_dt)) :'';
                //$last_transctn_dt = ($ftch_data->last_dt !='') ? date('d-m-Y',strtotime($ftch_data->last_dt)) :''; 
                $last_transctn_dt = ($fetch->last_transctn_dt !='') ? date('d-m-Y',strtotime($fetch->last_transctn_dt)) :''; 
                
                //$match_days = $fetch->match_days_count;
                $mismatch_days = ($fetch->mismatch_days_count =='1') ? $fetch->mismatch_days_count . ' day ' : $fetch->mismatch_days_count . ' days ';
                
                $view_html = '<a href="account_wise_stmt.php?accid='.$main_id.'&acuntNo='.$accntnum.'&from_dt='.$from_dt.'&to_dt='.$to_dt.'&type=accuntDtls"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
                /*  */
                $output .='
                    <tr>
                        <td>'.$i.'</td>
                        <td>'.$accnm.'</td>
                        <td class="text-center" style="color:blue;">'.$accntnum.'</td>
                        <td>'.$bank_name.'</td>
                        <td>'.$branch_name.'</td>
                        <td>'.$orgNm.'</td>
                        <td>'.$acctype.'</td>
                        <td class="text-center" style="color:blue;">'.$accamount.'</td>
                        <td class="text-center" style="color:green;">'.$total_credit.'</td>
                        <td class="text-center" style="color:#a80d08ff;">'.$total_debit.'</td>
                        <td></td>
                        <td class="text-center" style="color:#ab05ab;">'.$erp_assigned_CB.'</td>
                        <td class="text-center" style="color:#ab1d08;">'.$erp_upload_CB.'</td>
                        <td>'.$last_transctn_dt.'</td>
                        <td>'.$last_upload_dt.'</td>
                        <td class="text-center" style="color:#d79307;">'.$assignment_pend.'</td>
                        <td>'.$mismatch_days.'</td>
                        <td>'.$view_html.'</td>
                        
                    </tr>';
                $i++;
            }
        }else{
            $output .='<tr><td colspan="21" style="color:red;"><center>Record Not Found</center></td></tr>';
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
