<?php
    ob_start();
    require_once('../../auth.php');
    require_once('../../config.php'); 
    include_once('../../approvalmatrixfunction.php');
    include_once("../../mpdf/mpdf/mpdf.php");
    
    $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
    $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="16" align="center">Purchase Order Credit Limit List Details</h2>
        </div>');
    $mpdf->setFooter('{PAGENO}');

    $action = $_REQUEST['action'];
    if($action == "purchaseOrderCreditList_dtls"){
        //print_r($_REQUEST); exit();
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $wherecon = "";
        $wherecon1 = ""; 

        $org_id = $_REQUEST['org_id'];
        $prj_id = $_REQUEST['prj_id'];
        $supplier_id = $_REQUEST['supplier_id'];
        $po_id = $_REQUEST['po_id'];
        $po_type = $_REQUEST['po_type'];
        $searchall = trim($_REQUEST['searchall']);
        $tab_listdata =  $_REQUEST['tab_listdata'];
        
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
            $order_by = "ORDER BY x.`id` desc";
            
        } else {
            $order_by = " ORDER BY " . $col .' '. $ord;
           
        }


        /*$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
        $mpdf->SetHTMLHeader('
            <div style="text-align: center; font-weight: 600;">
                <h2 colspan="7" align="center">MANAGE ORDER RECEIPT PDF</h2>
            </div>');
        $mpdf->setFooter('{PAGENO}');

        ob_start();*/
        ?>

        <div id="page_print">
           <div id="print_header"></div>
            <div id="print_body">
                <div class="full_page">
                    <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr>
                                <th class="text-center">Sl.no</th>
                                <th class="text-center">Organisation </th>
                                <th class="text-center">Project Name</th>
                                <th class="text-center">Supplier Name</th>
                                <th class="text-center">PO No</th>
                                <th class="text-center">PR No</th>
                                <th class="text-center">PO Type</th>
                                <th class="text-center">PO Term Type</th>
                                <th class="text-center">PO Value</th>
                                <th class="text-center">LC Amount</th>
                                <th class="text-center">Cheque Amount</th>
                                <th class="text-center">Credit</th>
                                <th class="text-center">Advance Cash</th>
                                <th class="text-center">In between Cash</th>
                                <th class="text-center">Final Amount</th>
                                <th class="text-center">Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            
                            $test = "SELECT y.`complt_dte`, y.`po_acceptance_status`, y.`currency`,y.`po_type`,y.`quote_no`,y.`po_no`,y.`total_sum_all`,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation`,d.`sname`,y.`follow_up_status`,x.`lc`, x.`lc_amnt`,x.`chque_amnt`,x.`crdt_amnt`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt`, x.`dsptch_dt`,y.`unique_id`,prj_q.`po_term_type` FROM `prj_po_order` y 
                                INNER JOIN `prj_project` z ON y.`prj_id` = z.`id` 
                                INNER JOIN `pur_po_terms` x ON y.`quote_no`= x.`quotn_id` 
                                INNER JOIN `mstr_emp` a ON y.`approved_by` = a.`id` 
                                INNER JOIN `prj_supplier` b ON y.`supl_name`=b.`id` 
                                INNER JOIN `prj_organisation` c ON y.`org_id` = c.`id` 
                                INNER JOIN `master_status` d ON y.`follow_up_status` =d.`id` 
                                LEFT JOIN `prj_quotation` prj_q ON y.`quote_no` =prj_q.`quote_no`
                                WHERE y.`po_acceptance_status` ='1' $wherecon ORDER BY y.`id` DESC";

                            $result = mysqli_query($con, $test);
                            if (!$result) {
                                die('SQL Error: ' . mysqli_error($con));
                            }

                            $i = 1;
                            $total_data = mysqli_num_rows($result);
                            if($total_data > 0){
                                while ($fetchp = mysqli_fetch_object($result)) {
                                    $main_id = $fetchp->po_id;
                                    $unique_id = $fetchp->unique_id;
                                    $org_nm = $fetchp->organisation;
                                    $prj_nm = $fetchp->pname;
                                    $supplier_name = $fetchp->supplier_name;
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
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $org_nm; ?></td>
                                        <td><?php echo $prj_nm; ?></td>
                                        <td><?php echo $supplier_name; ?></td>
                                        <td><?php echo $po_no; ?></td>
                                        <td><?php echo $pr_number; ?></td>
                                        <td><?php echo $po_type; ?></td>
                                        <td><?php echo $poType; ?></td>
                                        <td><?php echo $po_value; ?></td>
                                        <td><?php echo $lc_amnt; ?></td>
                                        <td><?php echo $chque_amnt; ?></td>
                                        <td><?php echo $crdt_amnt; ?></td>
                                        <td><?php echo $advnc_amt; ?></td>
                                        <td><?php echo $intrm_amt; ?></td>
                                        <td><?php echo $final_amt; ?></td>
                                        <td><?php echo $balance_amount; ?></td>
                                    </tr>
                                    <?php
                                   $i++;
                                }
                            }else{
                                echo '<tr><td colspan="16"><center>No Record Found</center></td></tr>';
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
        ';

        $mpdf->WriteHTML($customCss, 1);
        $mpdf->WriteHTML($content, 2);

        $mpdf->Output('PurchaseOrderCreditList_dtls'.date(dmYHis).'.pdf', 'D');
    }
?>
