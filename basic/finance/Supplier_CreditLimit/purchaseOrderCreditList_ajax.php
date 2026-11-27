<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    //include_once('../../approvalmatrixfunction.php');
    //echo mysqli_error($con);
    $action = $_REQUEST['action'];

    if ($action == "purchaseOrderCreditList_dtls") {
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

        $org_id = $_POST['org_id'];
        $prj_id = $_POST['prj_id'];
        $supplier_id = $_POST['supplier_id'];
        $po_id = $_POST['po_id'];
        $po_type = $_POST['po_type'];
        $searchall = trim($_POST['searchall']);
        $tab_listdata =  $_POST['tab_listdata'];
        
        //- organisation
        if ($org_id != ""){
            $wherecon .= "AND y.org_id='$org_id' ";
        }
        //- project 
        if ($prj_id != ""){
            $wherecon .= "AND y.prj_id='$prj_id' ";
        }
        //- supplier  
        if ($supplier_id != ""){
            $wherecon .= "AND y.supl_name='$supplier_id' ";
        }
        //-po no
        if ($po_id != ""){
            $wherecon .= "AND y.po_no='$po_id' ";
        }
        //-status
        if($po_type !=''){
            $wherecon .= " AND y.po_type='$po_type' ";
        }

        //- for all search
        if ($searchall != '') {
            // Filter other fields (pname, id, ptype, organisation) if not a date
            $wherecon .= " AND (c.organisation LIKE '%$searchall%' OR z.pname LIKE '%$searchall%' OR b.supplier_name LIKE '%$searchall%' OR y.po_no LIKE '%$searchall%' OR y.po_no LIKE '%$searchall%' OR 
            CASE y.po_type 
                WHEN 'po_order' THEN 'Purchase Order' 
                WHEN 'job_order' THEN 'Job Order' 
                WHEN 'asset_purchase_order' THEN 'Asset Purchase Order' 
            END LIKE '%$searchall%' OR
            CASE prj_q.po_term_type 
                WHEN '1' THEN 'Additional' 
                WHEN '2' THEN 'Direct' 
                ELSE 'Regular'
            END LIKE '%$searchall%' OR y.total_sum_all LIKE '%$searchall%' OR x.lc_amnt LIKE '%$searchall%' OR x.chque_amnt LIKE '%$searchall%' OR x.crdt_amnt LIKE '%$searchall%' OR x.advnc_amt LIKE '%$searchall%' OR x.intrm_amt LIKE '%$searchall%' OR x.final_amt LIKE '%$searchall%')";
        }
        

        $col = $_POST['col'];
        $ord = $_POST['ord'];


        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY y.`id` desc";
            
        } else {
            $order_by = " ORDER BY " . $col .' '. $ord;
           
        }

        $test = "SELECT y.`complt_dte`, y.`po_acceptance_status`, y.`currency`,y.`po_type`,y.`quote_no`,y.`po_no`,y.`total_sum_all`,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,b.pan_or_tan_prefer,b.supplier_pan,b.supplier_tan,b.supplyplace,b.bilphone,c.`organisation`,d.`sname`,y.`follow_up_status`,x.`lc`, x.`lc_amnt`,x.`chque_amnt`,x.`crdt_amnt`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt`, x.`dsptch_dt`,y.`unique_id`,prj_q.`po_term_type` FROM `prj_po_order` y 
            INNER JOIN `prj_project` z ON y.`prj_id` = z.`id` 
            INNER JOIN `pur_po_terms` x ON y.`quote_no`= x.`quotn_id` 
            INNER JOIN `mstr_emp` a ON y.`approved_by` = a.`id` 
            INNER JOIN `prj_supplier` b ON y.`supl_name`=b.`id` 
            INNER JOIN `prj_organisation` c ON y.`org_id` = c.`id` 
            INNER JOIN `master_status` d ON y.`follow_up_status` =d.`id` 
            LEFT JOIN `prj_quotation` prj_q ON y.`quote_no` =prj_q.`quote_no`
            WHERE y.`po_acceptance_status` ='1' $wherecon $order_by ";
        //echo $test;
        $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        $result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        $result = mysqli_query($con, $filter_query);
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetchp = mysqli_fetch_object($result)) {
                $main_id = $fetchp->po_id;
                $unique_id = $fetchp->unique_id;
                
                if($fetchp->pan_or_tan_prefer == '0'){
                    $pan = $fetchp->supplier_pan;
                }else if($fetchp->pan_or_tan_prefer == '1'){
                    $pan = $fetchp->supplier_tan;
                }
                $phone = $fetchp->bilphone;
                $getstate = mysqli_query($con,"SELECT `sname`  FROM `prj_state` WHERE `id`= '".$fetchp->supplyplace."'");
                $statedeta = $getstate->fetch_object();
                $state = $statedeta->sname;
                $supplier_name = $fetchp->supplier_name.' ('.$pan.','.$phone.','.$state.')';
                
                $org_nm = $fetchp->organisation;
                $prj_nm = $fetchp->pname;
                $quote_no = $fetchp->quote_no;
                $po_no = $fetchp->po_no;
                //-pr no
                $pr_no = array('');
                $sql_fetch = mysqli_query($con,"SELECT `pr_no` FROM `prj_quote_material_vitual_table` WHERE `unique_id` = '$unique_id' GROUP BY `pr_no`");

                while($fetch = mysqli_fetch_object($sql_fetch)){
                    array_push($pr_no, $fetch->pr_no );
                }
                $pr_number = implode("<br />", $pr_no);
                //--po type 
                $ptype = $fetchp->po_type;
                if($ptype == 'po_order'){
                    $po_type = "Purchase Order";
                }if($ptype == 'job_order'){
                    $po_type = "Job Order";
                }if($ptype == 'asset_purchase_order'){
                    $po_type = "Asset Purchase Order";
                }
                //- Po term type 
                /*$typeq = mysqli_query($con,"SELECT `po_term_type` FROM `prj_quotation` WHERE `quote_no` = $quote_no");
                $ftch_type = mysqli_fetch_object($typeq);*/
                if($fetchp->po_term_type=='1') { 
                    $poType = "Additional"; 
                } else if($fetchp->po_term_type=='2'){
                    $poType = "Direct";
                } else {
                    $poType = "Regular";
                }
                //- po value
                $total_sum_all = $fetchp->total_sum_all;
                $po_value = $currencycode. ' ' .round($total_sum_all). ' ' .$currency;
                //-get currency code and currency
                if( $fetchp->currency == 'INR') { $currencycode = 'Rs.'; $currency = '';} 

                if( $fetchp->currency == 'USD') { $currencycode = '$'; $currency = '(USD)';} 

                if( $fetchp->currency == 'GBP') { $currencycode = '&pound;'; $currency = '(GBP)';}

                if( $fetchp->currency == 'CNY') { $currencycode = '&yen;'; $currency = '(CNY)';} 

                if( $fetchp->currency == 'EURO') { $currencycode = '&euro;'; $currency = '(EURO)';}           

                if( $fetchp->currency == NULL) { $currencycode = 'Rs.'; $currency = '';} 
                //-lc amount
                $lc_amnt = $currencycode. ' ' .round($fetchp->lc_amnt). ' ' .$currency;
                //--cheque amount
                $chque_amnt = $currencycode. ' ' .round($fetchp->chque_amnt). ' ' .$currency;
                //-credit amount
                $crdt_amnt = $currencycode. ' ' .round($fetchp->crdt_amnt). ' ' .$currency;
                //-advance amount
                $advnc_amt = $currencycode. ' ' .round($fetchp->advnc_amt). ' ' .$currency;
                //-In between amount
                $intrm_amt = $currencycode. ' ' .round($fetchp->intrm_amt). ' ' .$currency;
                //-final amount
                $final_amt = $currencycode. ' ' .round($fetchp->final_amt). ' ' .$currency;
                //-balance 
                $balance_amount = $currencycode. ' ' .round($total_sum_all - ($fetchp->lc_amnt + $fetchp->chque_amnt)). ' ' .$currency;
                
                $output .='
                    <tr>
                        <td>'.$i.'</td>
                        <td>'.$org_nm.'</td>
                        <td>'.$prj_nm.'</td>
                        <td>'.$supplier_name.'</td>
                        <td>'.$po_no.'</td>
                        <td>'.$pr_number.'</td>
                        <td>'.$po_type.'</td>
                        <td>'.$poType.'</td>
                        <td>'.$po_value.'</td>
                        <td>'.$lc_amnt.'</td>
                        <td>'.$chque_amnt.'</td>
                        <td>'.$crdt_amnt.'</td>
                        <td>'.$advnc_amt.'</td>
                        <td>'.$intrm_amt.'</td>
                        <td>'.$final_amt.'</td>
                        <td>'.$balance_amount.'</td>
                        
                    </tr>';
                $i++;
            }
        }else{
            $output .='<tr><td colspan="16" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
        
        //echo $table_data;
        //echo $count_num ;
        //changes end here 
    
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
