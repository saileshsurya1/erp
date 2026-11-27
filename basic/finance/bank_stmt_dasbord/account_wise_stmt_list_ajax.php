<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');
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

        $url    = "finance/bankassign/confirmation_approval.php";
        $menuid = getMenuById($con, $url);
        
        $pdate     = date('Y-m-d');  
        $accid     = $_POST['accid'];
        $accNo     = $_POST['accNo'];
        $trstnyp   = $_POST['trstnyp'];
        $impId     = $_POST['impId'];
        $from_dt   = $_POST['from_dt'];
        $to_dt     = $_POST['to_dt'];
        $searchall = trim($_POST['searchall']);

        // Calculate total days between dates
        $date1 = new DateTime($from_dt);
        $date2 = new DateTime($to_dt);
        $total_days = $date2->diff($date1)->days + 1;

        //--Import Id
        if ($impId != ""){
            $wherecon .= " AND imp.`id`='$impId' ";
        }
        //-- Transaction Type
        if ($trstnyp != ""){
            $wherecon .= " AND imp.`transac_type`='$trstnyp' ";
        }
        
        //-- Date wise filter
        if($from_dt !='' && $to_dt !=''){
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $date_filter .= " AND imp.`transac_dt` BETWEEN '".$fdt."' AND '".$tdt."' ";  
            $wherecon1 .= " imp.`transac_dt` BETWEEN '".$fdt."' AND '".$tdt."' ";  
        }else{
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $date_filter .= " AND imp.`transac_dt` BETWEEN '".$fdt."' AND '".$tdt."' ";
            $wherecon1 .= " imp.`transac_dt` BETWEEN '".$fdt."' AND '".$tdt."' ";
        }

        //- for all search
        if ($searchall != '') {
            $clean_search = str_replace(',', '', $searchall);
            $havingcon = " HAVING (
                imp.id LIKE '%$searchall%' OR
                imp.transac_type LIKE '%$searchall%' OR
                REPLACE(CAST(imp.transac_amt AS CHAR), ',', '') LIKE '%$clean_search%' OR
                DATE_FORMAT(imp.transac_dt, '%d-%m-%Y') LIKE '%$searchall%' OR 
                DATE_FORMAT(imp.transac_dt, '%Y-%m-%d') LIKE '%$searchall%'
            ) ";
        }      
        $col = $_POST['col'];
        $ord = $_POST['ord'];

        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY imp.`id` desc";
            
        } else {
            if ($col == 'erp_upload_CB') { 
                $order_by = " ORDER BY CAST(imp.transac_amt AS UNSIGNED) $ord";
            } else{
                $order_by = " ORDER BY " . $col .' '. $ord;
            }
        }
        //-----------Only display for main page start-----------------//
        $qryDtls = mysqli_query($con, "SELECT x.`id`, x.`accnm`, x.`accamount`, SUM(imp.transac_amt) AS display_erp_uploaded_cb, MAX(imp.transac_dt) AS last_transctn_dt,MAX(stmt.upload_dt) AS last_upload_dt, SUM(CASE WHEN imp.transac_type = 'credit' THEN imp.transac_amt ELSE 0 END) AS display_total_credit, SUM(CASE WHEN imp.transac_type = 'debit' THEN imp.transac_amt ELSE 0 END) AS display_total_debit, COUNT(DISTINCT CASE WHEN $wherecon1 THEN DATE(imp.transac_dt) END) AS match_days_count, " . $total_days . " - COUNT(DISTINCT CASE WHEN $wherecon1 THEN DATE(imp.transac_dt) 
            END) AS display_mismatch_days  FROM `fin_bankaccount` x 
            LEFT JOIN `fin_bank` fb ON fb.`id` = x.`bnkname` 
            LEFT JOIN `fin_work_capital` wc ON wc.`id` = x.`bnkname`   
            LEFT JOIN `fin_banking_imports` imp ON imp.`account_num` = x.`accntnum`
            INNER JOIN `fin_payment_entry` p ON (p.`bnkimprt_id` = imp.`id` AND p.`pay_approval_stat` NOT IN ('6','3'))
            LEFT JOIN `fin_statement_preview` stmt ON stmt.`id` = imp.`preview_id` WHERE x.`status`='1' AND x.`id`='$accid' $date_filter");
        $ftch_Dtls = mysqli_fetch_object($qryDtls);
        
        $Total_erp_uploaded_cb   = $ftch_Dtls->display_erp_uploaded_cb;
        $display_erp_uploaded_cb = ($Total_erp_uploaded_cb !='') ? "&#8377; " . number_format($Total_erp_uploaded_cb, 2) : '0.00';
        
        $display_total_credit    = ($ftch_Dtls->display_total_credit !='') ? "&#8377; " . number_format($ftch_Dtls->display_total_credit, 2) : '0.00';
        $display_total_debit     = ($ftch_Dtls->display_total_debit !='') ? "&#8377; " . number_format($ftch_Dtls->display_total_debit, 2) : '0.00';
        $display_mismatch_days   = ($ftch_Dtls->display_mismatch_days =='1') ? $ftch_Dtls->display_mismatch_days . ' day ' : $ftch_Dtls->display_mismatch_days . ' days ';
        //--ONLY Assigned Approved - 2
        $qryasign = mysqli_query($con, "SELECT SUM(imp.transac_amt) AS display_erp_assigned_cb FROM fin_payment_entry x JOIN fin_banking_imports imp ON (x.bnkimprt_id = imp.id ) JOIN fin_bankaccount b ON x.bankacc_id = b.id WHERE x.pay_approval_stat = '2' AND x.status = '1' AND x.bankacc_id='$accid' $date_filter");
        $ftch_asign = mysqli_fetch_object($qryasign);
        $Totl_erp_assigned_cb = $ftch_asign->display_erp_assigned_cb;

        $display_erp_assigned_cb = ($Totl_erp_assigned_cb !='') ? "&#8377; " . number_format($Totl_erp_assigned_cb, 2) : '0.00';
        $pending                 = $Total_erp_uploaded_cb - $Totl_erp_assigned_cb;
        $display_assignment_pending= "&#8377; " . number_format($pending, 2);
        //-----------------Only display for main page end--------------------//

        /* $test = "SELECT imp.id, imp.transac_type, imp.transac_amt, imp.transac_dt, imp.`transac_amt` AS erp_upload_CB, p.`id` AS payentid, p.`pay_approval_stat`, p.`bnkimprt_id`, stmt.`upload_dt`, p.`confirmation_stage`, p.`confirmation_status`, p.`frst_apprv` FROM `fin_banking_imports` imp 
        LEFT JOIN `fin_payment_entry` p ON (p.`bnkimprt_id` = imp.`id` AND p.`pay_approval_stat` != '6')
        LEFT JOIN `fin_statement_preview` stmt ON stmt.`id` = imp.`preview_id` 
        WHERE imp.account_num='$accNo' $wherecon $date_filter $havingcon $order_by "; */

        $test = "SELECT imp.id, imp.transac_type, imp.transac_amt, imp.transac_dt, imp.`transac_amt` AS erp_upload_CB, p.`id` AS payentid, p.`pay_approval_stat`, p.`bnkimprt_id`, stmt.`upload_dt`, p.`confirmation_stage`, p.`confirmation_status`, p.`frst_apprv`,COALESCE(fb.orgname, fwc.org_id) AS orgId FROM `fin_banking_imports` imp 
        INNER JOIN `fin_payment_entry` p ON (p.`bnkimprt_id` = imp.`id` AND p.`pay_approval_stat` NOT IN ('6','3'))
        LEFT JOIN `fin_statement_preview` stmt ON stmt.`id` = imp.`preview_id`
        LEFT JOIN fin_bankaccount ba ON ba.id ='$accid'
        LEFT JOIN fin_bank fb ON fb.id = ba.bnkname AND ba.acc_type = '1' 
        LEFT JOIN fin_work_capital fwc ON fwc.id = ba.bnkname AND ba.acc_type = '2' 
        LEFT JOIN prj_organisation org ON org.id = COALESCE(fb.orgname, fwc.org_id) 
        WHERE imp.account_num='$accNo' $wherecon $date_filter $havingcon $order_by ";

        $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        $result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        $result = mysqli_query($con, $filter_query);
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($result)) {
                $main_id       = $fetch->id;
                $transac_type  = $fetch->transac_type;
                $TransAmnt     = $fetch->transac_amt;
                $transac_amt   = "&#8377; " . number_format( $fetch->transac_amt, 2);
                $erp_upload_CB = ($fetch->erp_upload_CB !='') ? "&#8377; " . number_format($fetch->erp_upload_CB, 2) : '0.00';

                //--ONLY Not Cancel 
                $qry = mysqli_query($con, "SELECT y.transac_amt AS transac_amt_Data  FROM fin_payment_entry x JOIN fin_banking_imports y ON (x.bnkimprt_id = y.id ) JOIN fin_bankaccount b ON x.bankacc_id = b.id WHERE x.pay_approval_stat != '6' AND x.status = '1' AND x.bnkimprt_id = '$main_id' AND x.bankacc_id='$accid' ");
                $ftch_data = mysqli_fetch_object($qry);
                $transac_amt_Data = $ftch_data->transac_amt_Data;

                $erp_assigned_CB  = ($transac_amt_Data !='') ? "&#8377; " . number_format($transac_amt_Data, 2) : '0.00';
                $transac_dt       = ($fetch->transac_dt !='') ? date('d-m-Y',strtotime($fetch->transac_dt)) :'';
                
                $payentid         = $fetch->payentid; 
                $orgId            = $fetch->orgId; 
                $pay_approval_stat= $fetch->pay_approval_stat; 
                $stage_no         = $fetch->confirmation_stage; //stage no 
                $stat             = $fetch->confirmation_status;
                $CrbyId           = $fetch->frst_apprv;
                $CreatorDptId     = getdeptid($con, $CrbyId);
                $project_id       = '';
                $subproj_id       = '';
                $data             = '';

                if($pay_approval_stat =='' || $pay_approval_stat=='NULL'){
                    $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                    $statusNM   = 'Un-Assign';
                }elseif($pay_approval_stat =='1' && $stat=='0'){
                    $st_style .= '--bg-clr: #09c1e63d;--font-clr-white-rglr:#cf8e09;--width100';
                    $statusNM   = 'Initiated';
                }else{
                    $statusNM = ($stat == '0') ? 'Request Raised' : getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $payentid, 'stage_remark', 'status');

                    if ($stat == 0 || $stat == 2) {
                        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $CreatorDptId, $TransAmnt, $CrbyId, 'payment_assign_cnfm_htry', 'parent_id', 'stat_msg_by', 'status', 'id', $payentid, 'aprvstg', $orgId);
                    } else {
                        $data = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $payentid, $stat, 'stat_msg_by', 'status');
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
                }

                $output .='
                    <tr>
                        <td>'.$i.'</td>
                        <td>'.$main_id.'</td>
                        <td>'.$transac_dt.'</td>
                        <td>'.$transac_type.'</td>
                        <td class="text-center" style="color:blue;">'.$transac_amt.'</td>
                        <td></td>
                        <td>'.$erp_assigned_CB.'</td>
                        <td>'.$erp_upload_CB.'</td>
                        <td><span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$statusNM.'">'.$statusNM.'</span></td>
                        <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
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

        // Add the new summary variables to the response array
        $response["total_credit"] = $display_total_credit;
        $response["total_debit"] = $display_total_debit;
        $response["erp_assigned_cb"] = $display_erp_assigned_cb;
        $response["erp_uploaded_cb"] = $display_erp_uploaded_cb;
        $response["assignment_pending"] = $display_assignment_pending;
        $response["mismatch_days"] = $display_mismatch_days;
        $response["all_tab"] = $total_data;
        $response["from_dt"] = $from_dt;
        $response["to_dt"] = $to_dt;

        echo json_encode($response);
    }

?>
