<?php
    session_start();
    require_once('../../../config.php');
    include_once('../../../mpdf/mpdf/mpdf.php');
    include_once('../../../approvalmatrixfunction.php');
    if(isset($_POST['tabValue'])) {
        $mpdf = new mPDF('c',    // mode - default ''
         'A4-L',    // format - A4, for example, default ''
         10,     // font size - default 0
         'Calibri',    // default font family
         10,    // margin_left
         10,    // margin right
         10,    // margin top
         10,    // margin bottom
         5,     // margin header
         5,     // margin footer
         'L');  // L - landscape, P - portrait
    
        $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 500;">
            <h3 colspan="7" align="center">Manage Discounting</h3>
        </div>');
        $mpdf->setFooter('{PAGENO}'); 
        ob_start();
        ?> 
        <div id="page_print">
            <div id="print_header"></div>
            <div id="print_body">
                <div class="full_page">
                    <table border="1" cellpadding="5" cellspacing="2" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr bgcolor="#bcf5f2">
                                <th id="id" class="text-center">SL No</th>
                                <th id="reqno" class="text-center">Request No</th>
                                <th id="organisation" class="text-center">Organisation</th>
                                <th id="financer" class="text-center">Financer</th>
                                <th id="projectnm" class="text-center">Project Name</th>
                                <th id="subprojectnm" class="text-center">Sub Project Name</th>
                                <th class="text-center" id="req_amnt">Request Amount</th>
                                <th class="text-center" id="invType">Invoice Type</th>
                                <th class="text-center" id="partyName">Party Name</th>
                                <th class="text-center" id="id">Invoice No</th>
                                <th class="text-center" id="id">PO No / JO Order No</th>
                                <th id="creatby" class="text-center">Created By</th>
                                <th id="creaton" class="text-center">Created On</th>
                                <th class="text-center" id="sts">Status</th>    
                                <th class="text-center" id="stg">Status By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $cutoff           = '2026-03-15';
                            $sl=1;
                            $tabId            = $_POST["tabValue"];
                            $query            = base64_decode($_POST['query']);
                            $search_input_all = $_POST['search_input_all'];
                            $sortby           =  " ORDER BY x.`id` DESC";
                            $wherecon         = "";
                            if ($_POST["reqno"] == '') {
                                $wherecon .="";
                            }else{
                                $wherecon .=" AND x.id = '".$_POST["reqno"]."' ";
                            }
                            if ($_POST["reqamount"] == '') {
                                $wherecon .="";
                            }else{
                                $wherecon .=" AND x.id = '".$_POST["reqamount"]."' ";
                            }
                            if ($_POST["organisation"] == '') {
                                $wherecon .="";
                            }else{
                                $wherecon .=" AND x.organ_id = '".$_POST["organisation"]."' ";
                            }
                            if ($_POST["financer"] == '') {
                                $wherecon .="";
                            }else{
                                $wherecon .=" AND x.finacer_id = '".$_POST["financer"]."' ";
                            }
                            if ($_POST["prjId"] == '') {
                                $wherecon .="";
                            }else{
                                $wherecon .=" AND x.prj_id = '".$_POST["prjId"]."' ";
                            }
                            if ($_POST["subprjId"] == '') {
                                $wherecon .="";
                            }else{
                                $wherecon .=" AND x.subprj_id = '".$_POST["subprjId"]."' ";
                            }
                            if ($_POST["creatby"] == '') {
                                $wherecon .= "";
                            } else {
                                $wherecon .=" AND x.created_by = '".$_POST["creatby"]."' ";
                            }
                            if ($_POST["status"] == '') {
                                $wherecon .= "";
                            } else {
                                $wherecon .=" AND x.status = '".$_POST["status"]."' ";
                            }
                            if (!empty($_POST["invocity_type"])) {
                                $wherecon .= " AND x.invoice_type = '" . mysqli_real_escape_string($con, $_POST["invocity_type"]) . "' ";
                            }
                            
                            // Party Name
                            if (!empty($_POST['prtyname'])) {
                                $prtyname = mysqli_real_escape_string($con, $_POST['prtyname']);
                                $wherecon .= " AND x.invoice_name = '" . $prtyname . "' ";
                            }
                            
                            if ($_POST["fromDate"] && $_POST["toDate"]) {
                                $fdate = str_replace('/', '-', $_POST["fromDate"]);
                                $tdate = str_replace('/', '-', $_POST["toDate"]);  
                                $date1 = date("Y-m-d", strtotime($fdate));
                                $date2 = date("Y-m-d", strtotime($tdate));
                                $wherecon .="  AND DATE(x.created_on) BETWEEN '$date1' AND '$date2' ";
                                //echo "$wherecon";exit;
                            }

                            if ($search_input_all != '') {
                                $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
                                $is_date = false;
                                foreach ($possible_formats as $format) {
                                    $date = DateTime::createFromFormat($format, $search_input_all);
                                    if ($date !== false && !array_sum($date::POSTLastErrors())) {
                                        $search_input_all1 = $date->format('Y-m-d');
                                        $query .= " AND DATE(x.created_on) = '" . $search_input_all1 . "'";
                                        $is_date = true;
                                        // break;
                                    }
                                }
                                if (!$is_date) {
                                    //$query .= " AND (x.discount_req_no LIKE '%" . $search_input_all . "%' OR y.organisation LIKE '%" . $search_input_all . "%' OR a.companynm LIKE '%" . $search_input_all . "%' OR b.fullname LIKE '%" . $search_input_all . "%' OR x.status LIKE '%" . $search_input_all . "%' OR x.request_amount LIKE '%" . $search_input_all . "%')";
                                    $query .= " AND (
                                                x.discount_req_no LIKE '%" . $search_input_all . "%' OR
                                                y.organisation LIKE '%" . $search_input_all . "%' OR
                                                a.companynm LIKE '%" . $search_input_all . "%' OR
                                                b.fullname LIKE '%" . $search_input_all . "%' OR
                                                x.status LIKE '%" . $search_input_all . "%' OR
                                                x.request_amount LIKE '%" . $search_input_all . "%' OR
                                                prj.pname LIKE '%" . $search_input_all . "%' OR
                                                sp.spname LIKE '%" . $search_input_all . "%' OR
                                                COALESCE(
                                                    sup.supplier_name,
                                                    ven.vendor_name,
                                                    trans.transport_name
                                                ) LIKE '%" . $search_input_all . "%' OR
                                                (x.invoice_type = 1 AND 'Supplier'  LIKE '%" . $search_input_all . "%') OR
                                                (x.invoice_type = 2 AND 'Vendor'    LIKE '%" . $search_input_all . "%') OR
                                                (x.invoice_type = 3 AND 'Transporter' LIKE '%" . $search_input_all . "%')
                                            )";
                                    
                                    
                                }
                            }
                            $query.= $wherecon; 
                            $query.=$sortby;
                            $result =mysqli_query($con,$query);
                            $w = mysqli_num_rows($result);
                            while ($fetch = mysqli_fetch_object($result)) {
                                $invoiceNo = [];
                                $poNo      = [];
                                $po_data   = '';
                                $orgn_id = $fetch->organ_id;
                                $mainId  = $fetch->xid;
                                $prj_id      = $fetch->prj_id;
                                $subprj_id   = $fetch->subprj_id;
                                $prj_nm      = $fetch->pname;
                                $subprj_nm   = $fetch->spname;
                                $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
                                if($tabId == '0') {
                                    $sessionid  = $_SESSION['ERP_SESS_ID'];
                                    $url        = 'finance/RXIL/discounting/pending_discounting.php';
                                    $menuid     = getMenuById($con,$url);
                                    $stage_no   = $fetch->stage;
                                    $stat       = $fetch->status;
                                    $createddate= $fetch->created_on;
                                    $created_by = $fetch->created_by;
                                    $requestamt = $fetch->request_amount;
                                    $created_dt_data = date('Y-m-d',strtotime($fetch->created_on));
                                    $party_name      = $fetch->party_name;
                                    $invoice_type    = $fetch->invoice_type;
                                    switch ($invoice_type) {
                                        case '1':
                                            $Type = "Supplier";
                                            break;
                                        case '2':
                                            $Type = "Vendor";
                                            break;
                                        case '3':
                                            $Type = "Transporter";
                                            break;
                                        default:
                                            $Type = "";
                                    }
                                    //--$cutoff before '2026-03-15'; 
                                    if ($created_dt_data < $cutoff) {
                                        $getDtls = mysqli_query($con, "SELECT `invoice_no`, `invoice_name` FROM `fin_rxil_discounting_details` WHERE `discounting_id`='$mainId'");
                
                                        //--- Table & column map per invoice type
                                        $queryMap = [
                                            '1' => ['table' => 'fin_inv_proc_supplier', 'col' => 'challan_no', 'where_col' => 'suplr_id'],
                                            '2' => ['table' => 'fin_voucher',            'col' => 'invno',      'where_col' => 'vendornm'],
                                            '3' => ['table' => 'transport_entry',         'col' => 'invno',      'where_col' => 'transporter'],
                                        ];
                
                                        while ($ftch_dtls = mysqli_fetch_assoc($getDtls)) {
                                            $perticulrTypeId = $ftch_dtls['invoice_name'];
                                            $invoice_no      = $ftch_dtls['invoice_no'];
                
                                            if (isset($queryMap[$invoice_type])) {
                                                $q   = $queryMap[$invoice_type];
                                                $res = mysqli_query($con, "SELECT `{$q['col']}` AS invoiceNo FROM `{$q['table']}` y WHERE y.`{$q['where_col']}` = '$perticulrTypeId' AND y.id = '$invoice_no'");
                                                if ($row = mysqli_fetch_assoc($res)) {
                                                    $invoiceNo[] = $row['invoiceNo'];
                                                }
                                            }

                                            //---For get supplier =po_no, vendor = joborder no
                                            if($invoice_type =='1'){
                                                $getsup = mysqli_query($con, "SELECT `po_no` FROM `fin_inv_proc_supplier` WHERE `suplr_id`='$perticulrTypeId' AND `id`='$invoice_no'");
                                                while($ftch_sup = mysqli_fetch_assoc($getsup)){
                                                    $poNo[] = $ftch_sup['po_no'];
                                                }
                                            } else if($invoice_type =='2'){
                                                $getsup = mysqli_query($con, "SELECT x.`joborder` AS jobordrId , z.`jon`  FROM `fin_voucher` x INNER JOIN `prj_joborder_req` z ON x.`joborder`= z.`id`  WHERE x.`id`='$invoice_no' AND x.`vendornm`='$perticulrTypeId' ");
                                                while($ftch_sup = mysqli_fetch_assoc($getsup)){
                                                    $poNo[] = $ftch_sup['jon'];
                                                }
                                            } else if($invoice_type =='3'){
                                                $poNo[] = '';
                                            }
                                        }
                                    } else {
                                        $getDtls = mysqli_query($con, "SELECT `invoice_no`,`invoice_name`,`po_no` FROM `fin_rxil_discounting_details` WHERE `discounting_id`='$mainId'");
                                        while ($ftch_dtls = mysqli_fetch_assoc($getDtls)) {
                                            $invoiceNo[] = $ftch_dtls['invoice_no']; 

                                            //---For get supplier =po_no, vendor = joborder no
                                            $invoice_no   = $ftch_dtls['invoice_no']; 
                                            $perticulrTypeId = $ftch_dtls['invoice_name']; 
                                            if ($invoice_type == '1') {
                                                $poNo[] = $ftch_dtls['po_no'];  // collect po_no only for Supplier type
                                            } else if ($invoice_type == '2') {

                                                $getsup = mysqli_query($con, "SELECT x.`id` AS mainvId, y.`joborder` AS jobordrId, z.`jon` FROM `prj_vendor` x INNER JOIN `fin_voucher` y ON y.vendornm = x.`id` INNER JOIN `prj_joborder_req` z ON y.`joborder`= z.`id` WHERE x.`id` = '$perticulrTypeId' AND y.`invno`='$invoice_no' ");
                                                while($ftch_sup = mysqli_fetch_assoc($getsup)){
                                                    $poNo[] = $ftch_sup['jon'];
                                                }
                                            } else if($invoice_type =='3'){
                                                $poNo[] = '';
                                            }
                                        }
                                    }
                                    // Build <li> format
                                    $invoice_data = !empty($invoiceNo) ? '<ul>' . implode('', array_map(function($inv) {
                                            return '<li>' . htmlspecialchars($inv) . '</li>';
                                        }, $invoiceNo)) . '</ul>'
                                        : '<span>No Invoice Found</span>';

                                    if ($invoice_type == '1') {
                                        $po_data = !empty($poNo) ? '<ul>' . implode('', array_map(function($po) {
                                            return '<li>' . htmlspecialchars($po) . ' (PO No)</li>';
                                        }, $poNo)) . '</ul>' : '<span>No PO Found</span>';
                                    } else if ($invoice_type == '2') {
                                        $po_data = !empty($poNo) ? '<ul>' . implode('', array_map(function($po) {
                                            return '<li>' . htmlspecialchars($po) . ' (JO Order No)</li>';
                                        }, $poNo)) . '</ul>' : '<span>No Job Order Found</span>';
                                    } else {
                                        $po_data = '<span></span>';
                                    }
                                    //$prj_id     = $fetch->prj_id;
                                    //$subprj_id  = $fetch->subprj_id;
                                    $table      = 'fin_rxil_discounting_history';
                                    $fieldname  = 'discounting_id';
                                    $refid      = $fetch->xid;
                                    $refcolmn   = 'app_status';
                                    $stage_nm   = 'stage_no';
                                    $dept_id    = getdeptid($con,$created_by);
                                    $approver_array = [];
                                    $approvar   =getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by,$table,$fieldname,$refid,$refcolmn,$stage_nm);
                                    $approver_array[] = $approvar;
                                    $approver_values  = explode(',', $approver_array[0]);
                                    if (in_array($sessionid, $approver_values)) {
                                        ?>
                                        <tr>
                                            <td><?php echo $sl++; ?></td>
                                            <td><?php echo $fetch->discount_req_no; ?></td>
                                            <td><?php echo $fetch->organisation; ?></td>
                                            <td><?php echo $fetch->companynm; ?></td>
                                            <td><?php echo $prj_nm; ?></td>
                                            <td><?php echo $subprj_nm; ?></td>
                                            <td><?php echo number_format($fetch->request_amount, 2); ?></td>
                                            <td><?php echo $Type; ?></td>
                                            <td><?php echo $party_name; ?></td>
                                            <td><?php echo $invoice_data; ?></td>
                                            <td><?php echo $po_data; ?></td>
                                            <td><?php echo $fetch->fullname; ?></td>
                                            <td><?php echo $create; ?></td>
                                            
                                            <td><?php
                                                $table     = "fin_rxil_discounting_history"; // details table name
                                                $fieldname = "discounting_id"; // parent id column name in details table
                                                $refid     = $fetch->xid; // parent id of main table
                                                $refcolmn  = "app_status";
                                                $POSTfield  = "stage_remark"; // to fetch approved by id from details table

                                                if ($stat == '0') {
                                                    $status = 'Raised';
                                                } else {
                                                    $status = getstatus($con, $table, $fieldname, $refid, $POSTfield, $refcolmn);  
                                                }
                                                ?>
                                                <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                            </td>
                                            <td>
                                                <?php
                                                $empid     = $fetch->created_by;
                                                $deptid    = getdeptid($con, $empid);
                                                $stage_no  = $fetch->stage;
                                                $stat      = $fetch->status;
                                                //$project_id = $fetch->prj_id;
                                                //$subproj_id = $fetch->subprj_id;
                                                $request_amount = $fetch->request_amount;
                                                $POSTfield_id = "approved_by";
                                                $statuscol = "app_status";
                                                $tblid     = 'id';
                                                $url       = 'finance/RXIL/discounting/pending_discounting.php';
                                                $menuid    = getMenuById($con, $url); // provide menu id
                                                $table     = "fin_rxil_discounting_history"; // details table name
                                                $fieldname = "discounting_id"; // parent id column name in details table
                                                $refid     = $fetch->xid; // parent id of main table
                                                $refcolmn  = "app_status";
                                                $POSTfield  = "stage_remark"; // to fetch approved by id from details table
                                                $stageColumnHistory = "stage_no";

                                                if ($stat == 0 || $stat == 2 ) {
                                                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid,$request_amount, $empid,$table,$fieldname,$POSTfield_id,$statuscol,$tblid,$refid,$stageColumnHistory,$orgn_id);
                                                }else {
                                                    $data = statuswithother($con, 'fin_rxil_discounting_history', 'discounting_id', $refid, $stat, 'approved_by');
                                                }
                                                ?>
                                                <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                                            </td>
                                        </tr>
                                        <?php
                                        $i++;    
                                    } 
                                }else{
                                    /*$prj_id     = $fetch->prj_id;
                                    $subprj_id  = $fetch->subprj_id;
                                    $prj_nm      = $fetch->pname;
                                    $subprj_nm   = $fetch->spname;*/
                                    $created_dt_data = date('Y-m-d',strtotime($fetch->created_on));
                                    $party_name      = $fetch->party_name;
                                    $invoice_type    = $fetch->invoice_type;
                                    switch ($invoice_type) {
                                        case '1':
                                            $Type = "Supplier";
                                            break;
                                        case '2':
                                            $Type = "Vendor";
                                            break;
                                        case '3':
                                            $Type = "Transporter";
                                            break;
                                        default:
                                            $Type = "";
                                    }
                                    //--$cutoff before '2026-03-15'; 
                                    if ($created_dt_data < $cutoff) {
                                        $getDtls = mysqli_query($con, "SELECT `invoice_no`, `invoice_name` FROM `fin_rxil_discounting_details` WHERE `discounting_id`='$mainId'");
                
                                        //--- Table & column map per invoice type
                                        $queryMap = [
                                            '1' => ['table' => 'fin_inv_proc_supplier', 'col' => 'challan_no', 'where_col' => 'suplr_id'],
                                            '2' => ['table' => 'fin_voucher',            'col' => 'invno',      'where_col' => 'vendornm'],
                                            '3' => ['table' => 'transport_entry',         'col' => 'invno',      'where_col' => 'transporter'],
                                        ];
                
                                        while ($ftch_dtls = mysqli_fetch_assoc($getDtls)) {
                                            $perticulrTypeId = $ftch_dtls['invoice_name'];
                                            $invoice_no      = $ftch_dtls['invoice_no'];
                
                                            if (isset($queryMap[$invoice_type])) {
                                                $q   = $queryMap[$invoice_type];
                                                $res = mysqli_query($con, "SELECT `{$q['col']}` AS invoiceNo FROM `{$q['table']}` y WHERE y.`{$q['where_col']}` = '$perticulrTypeId' AND y.id = '$invoice_no'");
                                                if ($row = mysqli_fetch_assoc($res)) {
                                                    $invoiceNo[] = $row['invoiceNo'];
                                                }
                                            }

                                            //---For get supplier =po_no, vendor = joborder no
                                            if($invoice_type =='1'){
                                                $getsup = mysqli_query($con, "SELECT `po_no` FROM `fin_inv_proc_supplier` WHERE `suplr_id`='$perticulrTypeId' AND `id`='$invoice_no'");
                                                while($ftch_sup = mysqli_fetch_assoc($getsup)){
                                                    $poNo[] = $ftch_sup['po_no'];
                                                }
                                            } else if($invoice_type =='2'){
                                                $getsup = mysqli_query($con, "SELECT x.`joborder` AS jobordrId , z.`jon`  FROM `fin_voucher` x INNER JOIN `prj_joborder_req` z ON x.`joborder`= z.`id`  WHERE x.`id`='$invoice_no' AND x.`vendornm`='$perticulrTypeId' ");
                                                while($ftch_sup = mysqli_fetch_assoc($getsup)){
                                                    $poNo[] = $ftch_sup['jon'];
                                                }
                                            } else if($invoice_type =='3'){
                                                $poNo[] = '';
                                            }
                                        }
                                    } else {
                                        $getDtls = mysqli_query($con, "SELECT `invoice_no`,`invoice_name`,`po_no` FROM `fin_rxil_discounting_details` WHERE `discounting_id`='$mainId'");
                                        while ($ftch_dtls = mysqli_fetch_assoc($getDtls)) {
                                            $invoiceNo[] = $ftch_dtls['invoice_no']; 

                                            //---For get supplier =po_no, vendor = joborder no
                                            $invoice_no   = $ftch_dtls['invoice_no']; 
                                            $perticulrTypeId = $ftch_dtls['invoice_name']; 
                                            if ($invoice_type == '1') {
                                                $poNo[] = $ftch_dtls['po_no'];  // collect po_no only for Supplier type
                                            } else if ($invoice_type == '2') {

                                                $getsup = mysqli_query($con, "SELECT x.`id` AS mainvId, y.`joborder` AS jobordrId, z.`jon` FROM `prj_vendor` x INNER JOIN `fin_voucher` y ON y.vendornm = x.`id` INNER JOIN `prj_joborder_req` z ON y.`joborder`= z.`id` WHERE x.`id` = '$perticulrTypeId' AND y.`invno`='$invoice_no' ");
                                                while($ftch_sup = mysqli_fetch_assoc($getsup)){
                                                    $poNo[] = $ftch_sup['jon'];
                                                }
                                            } else if($invoice_type =='3'){
                                                $poNo[] = '';
                                            }
                                        }
                                    }
                                    // Build <li> format
                                    $invoice_data = !empty($invoiceNo) ? '<ul>' . implode('', array_map(function($inv) {
                                            return '<li>' . htmlspecialchars($inv) . '</li>';
                                        }, $invoiceNo)) . '</ul>'
                                        : '<span>No Invoice Found</span>';

                                    if ($invoice_type == '1') {
                                        $po_data = !empty($poNo) ? '<ul>' . implode('', array_map(function($po) {
                                            return '<li>' . htmlspecialchars($po) . ' (PO No)</li>';
                                        }, $poNo)) . '</ul>' : '<span>No PO Found</span>';
                                    } else if ($invoice_type == '2') {
                                        $po_data = !empty($poNo) ? '<ul>' . implode('', array_map(function($po) {
                                            return '<li>' . htmlspecialchars($po) . ' (JO Order No)</li>';
                                        }, $poNo)) . '</ul>' : '<span>No Job Order Found</span>';
                                    } else {
                                        $po_data = '<span></span>';
                                    }
                                    ?>
                                    <tr>
                                        <td><?php echo $sl++; ?></td>
                                        <td><?php echo $fetch->discount_req_no; ?></td>
                                        <td><?php echo $fetch->organisation; ?></td>
                                        <td><?php echo $fetch->companynm; ?></td>
                                        <td><?php echo $prj_nm; ?></td>
                                        <td><?php echo $subprj_nm; ?></td>
                                        <td><?php echo number_format($fetch->request_amount, 2); ?></td>
                                        <td><?php echo $Type; ?></td>
                                        <td><?php echo $party_name; ?></td>
                                        <td><?php echo $invoice_data; ?></td>
                                        <td><?php echo $po_data; ?></td>
                                        <td><?php echo $fetch->fullname; ?></td>
                                        <td><?php echo $create; ?></td>
                                        <td>
                                            <?php
                                            $table     = "fin_rxil_discounting_history"; // details table name
                                            $fieldname = "discounting_id"; // parent id column name in details table
                                            $refid     = $fetch->xid; // parent id of main table
                                            $refcolmn  = "app_status";
                                            $POSTfield  = "stage_remark"; // to fetch approved by id from details table

                                            if ($stat == '0') {
                                                $status = 'Raised';
                                            } else {
                                                $status = getstatus($con, $table, $fieldname, $refid, $POSTfield, $refcolmn);  
                                            }
                                            ?>
                                            <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                        </td>
                                        <td>
                                            <?php
                                            $empid     = $fetch->created_by;
                                            $deptid    = getdeptid($con, $empid);
                                            $stage_no  = $fetch->stage;
                                            $stat      = $fetch->status;
                                            //$project_id = $fetch->prj_id;
                                            //$subproj_id = $fetch->subprj_id;
                                            $request_amount = $fetch->request_amount;
                                            $POSTfield_id = "approved_by";
                                            $statuscol = "app_status";
                                            $tblid     = 'id';
                                            $url       = 'finance/RXIL/discounting/pending_discounting.php';
                                            $menuid    = getMenuById($con, $url); // provide menu id
                                            $table     = "fin_rxil_discounting_history"; // details table name
                                            $fieldname = "discounting_id"; // parent id column name in details table
                                            $refid     = $fetch->xid; // parent id of main table
                                            $refcolmn  = "app_status";
                                            $POSTfield = "stage_remark"; // to fetch approved by id from details table
                                            $stageColumnHistory = "stage_no";

                                            if ($stat == 0 || $stat == 2 ) {
                                                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid,$request_amount, $empid,$table,$fieldname,$POSTfield_id,$statuscol,$tblid,$refid,$stageColumnHistory,$orgn_id);
                                            }else {
                                                $data = statuswithother($con, 'fin_rxil_discounting_history', 'discounting_id', $refid, $stat, 'approved_by');
                                            }
                                            ?>
                                            <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                                        </td>
                                    </tr>
                                    <?php
                                    $i++;    
                                }
                            }
                            ?> 
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- </div>  -->              
        <?php
    }
    $html = ob_get_contents();
    //$html = ob_get_contents();
    ob_end_clean();
    $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); // By Jitendra
    $stylesheet = '<style>.table td, .table th {
            font-size: 10px;
        }
    .bordn{
        border-bottom:none;
    }</style>';
    $mpdf->WriteHTML($stylesheet,1);
    // send the captured HTML from the output buffer to the mPDF class for processing.
    $mpdf->WriteHTML($html, 2);
    // D is for download, I is for browser output, F is for local save, S is to return as string.
    $mpdf->Output('Discounting.pdf', 'D'); 
    exit;
?>