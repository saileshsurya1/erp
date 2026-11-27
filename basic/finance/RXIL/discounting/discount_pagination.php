<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');


    if (session_id() == ""){
        session_start(); 
    }
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $tabValue = $_POST['tabValue'];
    $tab_ID = $_POST['tab_ID'];
    // echo "$tabValue";exit;
    $limit = $_POST['limit'];
    $page = 1;
    if($_POST['page']){
        if($_POST['page'] > 1){
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
        }else{
            $start = 0;
        }
    } 
    else if(isset($_SESSION['pgNum'])){
        if($_POST['start']==0){
            $start = 0;
        }else{
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
        }
    
    }
    else{
        $start = 0;
    }

    $response = array();
    $query    = $_POST['query'];
    $pageName = $_POST['pageName'];

    $_SESSION['maxRow']=$limit;
    $_SESSION['pgNum']=$page;
    $filter_query = $query;
    $statement    = mysqli_query($con, $query);
    $total_data   = mysqli_num_rows($statement);
    $output       = "";
    $output1      = "";
    $cutoff       = '2026-03-15';

    if ($pageName == "discount_dtls") { 
        if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $invoiceNo = [];
            $poNo      = [];
            $po_data   = '';
            if($tab_ID == 0){
                $orgn_id = $fetch->organ_id;
                $mainId  = $fetch->xid;
                $url     = 'finance/RXIL/discounting/pending_discounting.php';
                $menuid  = getMenuById($con,$url);
                $stage_no= $fetch->stage;
                $stat    = $fetch->status;
                $createddate = $fetch->created_on;
                $created_by  = $fetch->created_by;
                $requestamt  = $fetch->request_amount;
                $prj_id      = $fetch->prj_id;
                $subprj_id   = $fetch->subprj_id;
                $prj_nm      = $fetch->pname;
                $subprj_nm   = $fetch->spname;
                /*$prj_id    = '';
                $subprj_id   = '';*/
                $table       = 'fin_rxil_discounting_history';
                $fieldname   = 'discounting_id';
                $refid       = $fetch->xid;
                $refcolmn    = 'app_status';
                $stage_nm    = 'stage_no';
                $getfield_id = "approved_by";
                $dept_id     = getdeptid($con,$created_by);
                $approver_array = [];
                $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by,$table,$fieldname,$refid,$refcolmn,$stage_nm,$getfield_id,$orgn_id);
                $approver_array[] = $approvar;
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values)) {

                    $empid     = $fetch->created_by;
                    $deptid    = getdeptid($con, $empid);
                    $stage_no  = $fetch->stage;
                    $stat      = $fetch->status;
                    /*$project_id = '';
                    $subproj_id = '';*/
                    $request_amount = $fetch->request_amount;
                    $getfield_id = "approved_by";
                    $statuscol = "app_status";
                    $tblid     = 'id';
                    $url       = 'finance/RXIL/discounting/pending_discounting.php';
                    $menuid    = getMenuById($con, $url); // provide menu id
                    $table     = "fin_rxil_discounting_history"; // details table name
                    $fieldname = "discounting_id"; // parent id column name in details table
                    $refid     = $fetch->xid; // parent id of main table
                    $refcolmn  = "app_status";
                    $getfield  = "stage_remark"; // to fetch approved by id from details table
                    $stageColumnHistory = "stage_no";

                    // if ($stat == '0') {
                    //     $status = 'Raised';
                    // } else {
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);  
                    //}

                    if ($stat == 0 || $stat == 2 ) {
                        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid,$request_amount, $empid,$table,$fieldname,$getfield_id,$statuscol,$tblid,$refid,$stageColumnHistory,$orgn_id);
                    }else {
                        $data = statuswithother($con, 'fin_rxil_discounting_history', 'discounting_id', $refid, $stat, 'approved_by');
                    }
                    //for status color...  
                    $st_style = '';

                    switch ($stat) {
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
                    switch ($stat) {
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

                    $action_edit_all = ''; 
                    if ($fetch->created_by == $sessionid && $stat == 0) { 
                        $action_edit_all = '<a href="update_discounting.php?id='. $refid .'"><button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';

                    }

                    $create          = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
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
                        $poColor = 'color: red;';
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
                                $getsup = mysqli_query($con, "SELECT x.`joborder` AS jobordrId , z.`jon` FROM `fin_voucher` x INNER JOIN `prj_joborder_req` z ON x.`joborder`= z.`id` WHERE x.`id`='$invoice_no' AND x.`vendornm`='$perticulrTypeId' ");
                                while($ftch_sup = mysqli_fetch_assoc($getsup)){
                                    $poNo[] = $ftch_sup['jon'];
                                }
                            } else if($invoice_type =='3'){
                                $poNo[] = '';
                            }

                        }

                        
                    } else {
                        $poColor = 'color: green;';
                        $getDtls = mysqli_query($con, "SELECT `invoice_no`,`invoice_name`,`po_no` FROM `fin_rxil_discounting_details` WHERE `discounting_id`='$mainId'");
                        while ($ftch_dtls = mysqli_fetch_assoc($getDtls)) {
                            $invoiceNo[]  = $ftch_dtls['invoice_no']; 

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
                        $po_data = !empty($poNo) ? '<ul>' . implode('', array_map(function($po) use ($poColor) {
                            return '<li style="' . $poColor . '">' . htmlspecialchars($po) . ' <span style="color: maroon; font-weight: 600;">(PO No)</span></li>';
                        }, $poNo)) . '</ul>' : '<span>No PO Found</span>';
                    } else if ($invoice_type == '2') {
                        $po_data = !empty($poNo) ? '<ul>' . implode('', array_map(function($po) use ($poColor) {
                            return '<li style="' . $poColor . '">' . htmlspecialchars($po) . ' <span style="color: maroon; font-weight: 600;">(JO Order No)</span></li>';
                        }, $poNo)) . '</ul>' : '<span>No Job Order Found</span>';
                    } else {
                        $po_data = '<span></span>';
                    }

                    $arr_asset_all[] = array(
                        "req_no" => $fetch->discount_req_no, 
                        "created_by" => $fetch->fullname,  
                        "created_on" => $create, 
                        "organisation" => $fetch->organisation,  
                        "financer" => $fetch->companynm, 
                        "prj_nm" => $prj_nm,  
                        "subprj_nm" => $subprj_nm,
                        "req_amount" =>  '₹' . number_format($fetch->request_amount, 2),
                        "Type" => $Type,
                        "party_name" => $party_name,
                        "invoice_data" => $invoice_data,
                        "po_data" => $po_data,
                        "status_all" => '<span class= "badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>',
                        "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
                        "action_html_all" => '<a href="discounting_view.php?id='. $refid .'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
                        "action_edit_all" => $action_edit_all,
                    );
                }
            }else{
                
                $orgn_id     = $fetch->organ_id;
                $mainId      = $fetch->xid;
                $empid       = $fetch->created_by;
                $deptid      = getdeptid($con, $empid);
                $stage_no    = $fetch->stage;
                $stat        = $fetch->status;
                $prj_id      = $fetch->prj_id;
                $subprj_id   = $fetch->subprj_id;
                $prj_nm      = $fetch->pname;
                $subprj_nm   = $fetch->spname;
                //$project_id = '';
                //$subproj_id = '';
                $request_amount = $fetch->request_amount;
                $getfield_id    = "approved_by";
                $statuscol = "app_status";
                $tblid     = 'id';
                $url       = 'finance/RXIL/discounting/pending_discounting.php';
                $menuid    = getMenuById($con, $url); // provide menu id
                $table     = "fin_rxil_discounting_history"; // details table name
                $fieldname = "discounting_id"; // parent id column name in details table
                $refid     = $fetch->xid; // parent id of main table
                $refcolmn  = "app_status";
                $getfield  = "stage_remark"; // to fetch approved by id from details table
                $stageColumnHistory = "stage_no";

                // if ($stat == '0') {
                //     $status = 'Raised';
                // } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);  
                //}

                if ($stat == 0 || $stat == 2 ) {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid,$request_amount, $empid,$table,$fieldname,$getfield_id,$statuscol,$tblid,$refid,$stageColumnHistory,$orgn_id);
                }else {
                    $data = statuswithother($con, 'fin_rxil_discounting_history', 'discounting_id', $refid, $stat, 'approved_by');
                }
                //for status color...  
                $st_style = '';

                switch ($stat) {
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
                switch ($stat) {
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

                $action_edit_all = ''; // Initialize the variable
                $action_html_all = '';

                if ($tab_ID == 3 && $fetch->created_by == $sessionid) { 
                    $action_edit_all = '<a href="update_discounting.php?id='. $refid .'"><button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';

                }
                if ($tab_ID == 44) { 
                    $action_view_all = '<a href="discounting_view.php?id='. $refid .'&pgnm=pending"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
                }else{
                    $action_view_all = '<a href="discounting_view.php?id='. $refid .'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
                }

                // if ($tab_ID == 10 && $fetch->status == 0 && $fetch->created_by == $sessionid) { 
                //     $action_edit_all = '<a href="update_discounting.php?id='. $refid .'"><button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';

                // }
                $qry = mysqli_query($con,"SELECT * FROM `fin_rxil_discounting_history` WHERE `discounting_id`='$fetch->xid' AND app_status != '0' ORDER BY `id` DESC LIMIT 1;");
                $qryfetch = mysqli_fetch_object($qry);
                if (($qryfetch->app_status !=99) && ($stat == 0 || $stat == 3) && $tab_ID == 10) { 
                    $action_edit_all = '<a href="update_discounting.php?id='. $refid .'"><button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
                }

                $create          = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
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
                    $poColor = 'color: red;';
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
                    $poColor = 'color: green;';
                    $getDtls = mysqli_query($con, "SELECT `invoice_no`,`invoice_name`,`po_no` FROM `fin_rxil_discounting_details` WHERE `discounting_id`='$mainId'");
                    while ($ftch_dtls = mysqli_fetch_assoc($getDtls)) {
                        $invoiceNo[]  = $ftch_dtls['invoice_no']; 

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
                    $po_data = !empty($poNo) ? '<ul>' . implode('', array_map(function($po) use ($poColor) {
                        return '<li style="' . $poColor . '">' . htmlspecialchars($po) . ' <span style="color: maroon; font-weight: 600;">(PO No)</span></li>';
                    }, $poNo)) . '</ul>' : '<span>No PO Found</span>';
                } else if ($invoice_type == '2') {
                    $po_data = !empty($poNo) ? '<ul>' . implode('', array_map(function($po) use ($poColor) {
                        return '<li style="' . $poColor . '">' . htmlspecialchars($po) . ' <span style="color: maroon; font-weight: 600;">(JO Order No)</span></li>';
                    }, $poNo)) . '</ul>' : '<span>No Job Order Found</span>';
                } else {
                    $po_data = '<span></span>';
                }
                    
                $arr_asset_all[] = array(
                    "req_no" => $fetch->discount_req_no,
                    "created_by" => $fetch->fullname,  
                    "created_on" => $create,  
                    "organisation" => $fetch->organisation,  
                    "financer" => $fetch->companynm, 
                    "prj_nm" => $prj_nm,  
                    "subprj_nm" => $subprj_nm,
                    "req_amount" =>  '₹' . number_format($fetch->request_amount, 2),
                    "Type" => $Type,
                    "party_name" => $party_name,
                    "invoice_data" => $invoice_data,
                    "po_data" => $po_data,
                    "status_all" => '<span class= "badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>',
                    "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
                    //"action_html_all" => '<a href="discounting_view.php?id='. $refid .'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
                    "action_html_all" => $action_view_all,
                    "action_edit_all" => $action_edit_all,
                );
            }
        } 
    }  
    $ke = $sl = 0;
    $end = $limit * $page;
    if ($total_data > 0) {
        foreach ($arr_asset_all as $key => $value) {
            $sl++;
            if($ke>=$start && $ke<$end){
                $output .= '<tr>
                    <td>' . $sl . '</td>
                    <td>' . $value['req_no'] . '</td>
                    <td>' . $value['organisation'] . '</td>
                    <td><span style="white-space: pre-wrap;">' . htmlspecialchars($value['financer']) . '</span></td>
                    <td>' . $value['prj_nm'] . '</td>
                    <td>' . $value['subprj_nm'] . '</td>
                    <td>' . $value['req_amount'] . '</td>
                    <td>' . $value['Type'] . '</td>
                    <td>' . $value['party_name'] . '</td>
                    <td>' . $value['invoice_data'] . '</td>
                    <td>' . $value['po_data'] . '</td>
                    <td>' . $value['created_by'] . '</td>
                    <td>' . $value['created_on'] . '</td>
                    <td>'.$value['status_all'].'</td>
                    <td>'.$value['data_all'].'</td>
                    <td class="side">'.$value['action_html_all']. '&nbsp' .$value['action_edit_all'].'</td>                
                </tr>';
            }
            $ke++;
        }

    }
}
  
//changes end here
//$end = $limit * $page;
$string = "Showing ". $start ." to ". $end ." of ". $sl ." entries";

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';
                $total_links = ceil($sl/$limit);
                $previous_link = '';
                $next_link = '';
                $page_link = '';

                //echo $total_links;

                if($total_links > 4){
                    if($page < 5){
                        for($count = 1; $count <= 5; $count++){
                            $page_array[] = $count;
                        }
                        $page_array[] = '...';
                        $page_array[] = $total_links;
                    }else{
                        $end_limit = $total_links - 5;
                        if($page > $end_limit){
                            $page_array[] = 1;
                            $page_array[] = '...';
                            for($count = $end_limit; $count <= $total_links; $count++){
                                $page_array[] = $count;
                            }
                        }else{
                            $page_array[] = 1;
                            $page_array[] = '...';
                            for($count = $page - 1; $count <= $page + 1; $count++){
                                $page_array[] = $count;
                            }
                            $page_array[] = '...';
                            $page_array[] = $total_links;
                        }
                    }
                }else{
                    for($count = 1; $count <= $total_links; $count++){
                        $page_array[] = $count;
                    }
                }

                for($count = 0; $count < count($page_array); $count++){ 
                    if($page == $page_array[$count]){
                        $page_link .= '
                        <li class="page-item active">
                        <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
                        </li>
                        ';

                        $previous_id = $page_array[$count] - 1;
                        if($previous_id > 0){
                            $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
                        }else{
                            $previous_link = '
                            <li class="page-item disabled">
                                <a class="page-link" href="#">Previous</a>
                            </li>
                            ';
                        }
                        $next_id = $page_array[$count] + 1;
                        if($next_id >= $total_links){
                            $next_link = '
                            <li class="page-item disabled">
                                <a class="page-link" href="#">Next</a>
                            </li>';
                        }else{
                            $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
                        }
                    }else{
                        if($page_array[$count] == '...'){
                            $page_link .= '
                            <li class="page-item disabled">
                                <a class="page-link" href="#">...</a>
                            </li>
                            ';
                        }else {
                            $page_link .= '
                            <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>
                            ';
                        }
                    }  
                }

                $output1 .= $previous_link . $page_link . $next_link;
                $output1 .= '
            </ul>
        </nav>
    </div>
</div>';
$response["tbl"] = $output;
 //If any page you don't want to show pagination
if($pageName == "PTI Apprv"){$response["pgHtml"] = '';}
else{$response["pgHtml"] = $output1;} 
echo json_encode($response);
?>
