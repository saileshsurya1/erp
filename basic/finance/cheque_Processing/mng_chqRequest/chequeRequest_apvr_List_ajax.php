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
        
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $output = "";
        $output1 = "";
        $wherecon = "";
        $wherecon1 = "";
        $all_data_arr = array();

        $menuid    = $_POST['menuid'];
        $reqNo     = $_POST['reqNo'];
        $orgId     = $_POST['orgId'];
        $prjId     = $_POST['prjId'];
        $subPrjId  = $_POST['subPrjId'];
        $po_noId   = trim($_POST['po_noId']);
        $deparmntId= $_POST['deparmntId'];
        $purposId  = $_POST['purposId'];
        $prtyNmId  = $_POST['prtyNmId'];
        $chqTyp    = $_POST['chqTyp'];
        $amnt      = $_POST['amnt'];
        $createdId = $_POST['createdId'];
        $from_dt   = $_POST['from_dt'];
        $to_dt     = $_POST['to_dt'];
        $sts       = $_POST['sts'];
        $searchall = trim($_POST['searchall']);
        $tab_listdata =  $_POST['tab_listdata'];

        //--Request no
        if ($reqNo != ""){
            $wherecon .= "AND x.`chquniqnm`='$reqNo' ";
        }
        //--Organisation
        if ($orgId != ""){
            $wherecon .= "AND x.organisation='$orgId' ";
        }
        //- project id 
        if ($prjId!='') { 
            $wherecon .= " AND (x.prjct = '$prjId' OR x.id IN (SELECT chq_rqentryid FROM chq_rqentry_apnd WHERE project = '$prjId'))";
        }
        //- Sub project id 
        if ($subPrjId!='') { 
            $wherecon .= " AND (x.subprjct = '$subPrjId' OR x.id IN (SELECT chq_rqentryid FROM chq_rqentry_apnd WHERE subprjId = '$subPrjId'))";
        }
        //- PO No Data 
        if ($po_noId!='') { 
            $wherecon .= " AND EXISTS (SELECT 1 FROM chq_rqentry_apnd a WHERE a.chq_rqentryid = x.id AND a.pono = '$po_noId')";
        }
        //- department id 
        if ($deparmntId!='') { 
            $wherecon .= " AND x.dprtmnt = '$deparmntId' ";
        }
        //--Purpose
        if ($purposId != ""){
            if ($purposId == '1') {
                $wherecon .= "AND x.propstyp = '1' ";
            } else {
                $wherecon .= "AND x.prpsnm = '$purposId' ";
            }
        }
        //--Party Name
        if ($prtyNmId != ""){
            $wherecon .= "AND (CASE 
                        WHEN x.propstyp != '1' THEN x.prtyother 
                        ELSE s.supplier_name 
                       END) = '$prtyNmId' ";
        }
        //--Cheque Type
        // if ($chqTyp != "") {  
        //     if ($chqTyp == '1') {
        //         $filterchque = 'Security Deposit';
        //         $wherecon .= " AND x.`chqtyp` = '$filterchque' ";
        //     } elseif ($chqTyp == '2') {
        //         $filterchque = 'Current Cheque';
        //         $wherecon .= " AND x.`chqtyp` = '$filterchque' ";
        //     } elseif ($chqTyp == '3') {  
        //         $filterchque = 'PDC Cheque';
        //         $wherecon .= " AND x.`chqtyp` = '$filterchque' ";
        //     }
        // }
        if ($chqTyp != "") {  
            $wherecon .= " AND x.`chqtyp` = '$chqTyp' ";
        }
        //--Amount 
        if ($amnt != ""){
            $wherecon .= "AND x.`amount`='$amnt' ";
        }
        //--craeted by 
        if ($createdId != ""){
            $wherecon .= "AND x.`created_by`='$createdId' ";
        }
        //-status
        if($sts !=''){
            if($sts =='0'){
                $wherecon .= " AND x.aprvl_status IN ('0','2')";
            }else{
                $wherecon .= " AND x.aprvl_status='".$sts."'";
            }
              
        }

        if($from_dt !='' && $to_dt !=''){
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND ( (date(x.`created_on`) BETWEEN '".$fdt."' AND '".$tdt."') OR (x.`entrydate` BETWEEN '".$fdt."' AND '".$tdt."') )";  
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
                    $wherecon .= " AND ( (date(x.created_on) = '" . $searchall1 . "')  OR (date(x.entrydate) = '" . $searchall1 . "') )";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $wherecon .= " AND (
                    x.`chquniqnm` LIKE '%$searchall%' OR 
                    o.organisation LIKE '%$searchall%' OR 
                    x.amount LIKE '%$searchall%' OR 
                    m.fullname LIKE '%$searchall%' OR
                    dpt.dept_name LIKE '%$searchall%' OR
                    (x.aprvl_status IN ('0', '2') AND 'Pending' LIKE '%$searchall%') OR 
                    (x.aprvl_status = '1' AND 'Approved' LIKE '%$searchall%') OR 
                    (x.aprvl_status = '3' AND 'Recheck' LIKE '%$searchall%') OR 
                    (x.aprvl_status = '6' AND 'Reject' LIKE '%$searchall%') OR 
                    (x.aprvl_status = '4' AND 'Hold' LIKE '%$searchall%') OR
                    (CASE 
                        WHEN x.`propstyp` != '1' THEN x.`prtyother` 
                        ELSE s.`supplier_name` 
                    END) LIKE '%$searchall%' OR
                    (CASE 
                        WHEN x.`propstyp` = '1' THEN 'SUPPLY'
                        WHEN x.`prpsnm` = '0' THEN 'OTHERS(SPECIFY DETAILS)'
                        WHEN x.`prpsnm` = '2' THEN 'Insurance'
                        WHEN x.`prpsnm` = '3' THEN 'Finance'
                        WHEN x.`prpsnm` = '4' THEN 'New account Opening'
                        WHEN x.`prpsnm` = '5' THEN 'For Unsecured Loan'
                        WHEN x.`prpsnm` = '6' THEN 'DD'
                        WHEN x.`prpsnm` = '7' THEN 'FD'
                        WHEN x.`prpsnm` = '8' THEN 'Vendor'
                        WHEN x.`prpsnm` = '9' THEN 'Transporter'
                        WHEN x.`prpsnm` = '10' THEN 'Employee'
                        ELSE ''
                    END) LIKE '%$searchall%' OR
                    (CASE 
                        WHEN x.`chqtyp` = '1' THEN 'Security Deposit'
                        WHEN x.`chqtyp` = '2' THEN 'Current Cheque'
                        WHEN x.`chqtyp` = '3' THEN 'PDC Cheque'
                        ELSE x.`chqtyp`
                    END) LIKE '%$searchall%' OR
                    p.pname LIKE '%$searchall%' OR 
                    EXISTS (
                        SELECT 1 
                        FROM chq_rqentry_apnd a
                        JOIN prj_project y ON a.project = y.id
                        WHERE a.chq_rqentryid = x.id
                        AND y.pname LIKE '%$searchall%'
                    )OR
                    sp.spname LIKE '%$searchall%' OR 
                    EXISTS (
                        SELECT 1 
                        FROM chq_rqentry_apnd a
                        JOIN prj_subproject b ON a.subprjId = b.id
                        WHERE a.chq_rqentryid = x.id
                        AND b.spname LIKE '%$searchall%'
                    ) OR
                    EXISTS (
                        SELECT 1 
                        FROM chq_rqentry_apnd a
                        WHERE a.chq_rqentryid = x.id
                        AND a.pono LIKE '%$searchall%'
                    )
                )";
            }
        }

        $col = $_POST['col'];
        $ord = $_POST['ord'];

        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY x.`id` desc";
            
        } else {
            if ($col == 'party_name') {
                $order_by = "ORDER BY LOWER(TRIM(IFNULL(CASE WHEN x.propstyp != '1' THEN x.prtyother ELSE s.supplier_name END, ''))) " . $ord;
            } else {
                $order_by = "ORDER BY $col $ord";
            }
           
        }

        

        if($tab_listdata =="hold_tab"){
            $wherecon1 .=" AND x.`aprvl_status` ='4' AND h.`aprvr_stg` ='4' AND h.`aprvr_id`='$sessionid' ";

            /* $test = "SELECT x.`id`, x.`entrydate`, x.`chquniqnm`, x.`propstyp`, x.`prpsnm`, x.`prjct`, x.`prtynm`, x.`prtyother`, x.`chqtyp`, x.`amount`,x.`created_by`, x.`created_on`, x.`aprvl_status` , CASE WHEN x.`propstyp` != '1' THEN x.`prtyother` ELSE s.`supplier_name` END AS `party_name`,m.`fullname` AS `createdNam`,o.organisation FROM `chq_rqentry` x
            LEFT JOIN `prj_supplier` s ON x.`prtynm` = s.`id` AND s.`status` = '1'
            LEFT JOIN `mstr_emp` m ON x.created_by=m.id 
            LEFT JOIN `prj_organisation` o ON x.organisation=o.id 
            LEFT JOIN `chq_rqentry_aprvl` h ON x.id=h.chq_rqentry_id 
            WHERE x.`status` = '1' $wherecon $wherecon1 $order_by"; */
            
            //---for common 
            $comnQury = "SELECT x.*,x.organisation AS orgId, CASE
                    WHEN x.propstyp = '1' THEN s.supplier_name
                    WHEN x.propstyp = '8' THEN v.vendor_name
                    ELSE x.prtyother
                END AS party_name,
                m.`fullname` AS `createdNam`, o.organisation, CASE 
                    WHEN x.`prjct` = 0 AND x.`propstyp` = '1' THEN 
                        (SELECT GROUP_CONCAT(y.`pname` ORDER BY y.`pname` ASC SEPARATOR ', ') 
                        FROM `chq_rqentry_apnd` a 
                        JOIN `prj_project` y ON a.`project` = y.`id` 
                        WHERE a.`chq_rqentryid` = x.`id`)
                    WHEN x.`prjct` != 0 THEN p.`pname`
                    WHEN x.`propstyp` != '1' AND x.`prjct` IS NULL THEN 'NA'
                END AS `project_names`, 
                CASE 
                    WHEN x.`prjct` != 0 THEN p.`id` 
                    WHEN x.`prjct` = 0 AND x.`propstyp` = '1' THEN 
                        (SELECT GROUP_CONCAT(y.`id` ORDER BY y.`pname` ASC SEPARATOR ', ') 
                        FROM `chq_rqentry_apnd` a 
                        JOIN `prj_project` y ON a.`project` = y.`id` 
                        WHERE a.`chq_rqentryid` = x.`id`)
                    ELSE NULL 
                END AS `project_id`, 
                CASE 
                    WHEN x.`subprjct` != 0 AND x.`subprjct` IS NOT NULL THEN sp.`id`
                    WHEN x.`propstyp` = '1' THEN 
                        (SELECT GROUP_CONCAT(s.`id` ORDER BY s.`spname` ASC SEPARATOR ', ') 
                        FROM `chq_rqentry_apnd` b 
                        JOIN `prj_subproject` s ON b.`subprjId` = s.`id` 
                        WHERE b.`chq_rqentryid` = x.`id`)
                    ELSE NULL 
                END AS `subproject_id`,
                CASE 
                    WHEN x.`propstyp` = '1' THEN 
                        (SELECT GROUP_CONCAT(s.`spname` ORDER BY s.`spname` ASC SEPARATOR ', ') 
                        FROM `chq_rqentry_apnd` b 
                        JOIN `prj_subproject` s ON b.`subprjId` = s.`id` 
                        WHERE b.`chq_rqentryid` = x.`id`)
                    WHEN x.`subprjct` != 0 OR x.`subprjct` IS NOT NULL THEN sp.`spname`
                END AS `Subproject_names`,
                CASE 
                    WHEN x.`propstyp` = '1' THEN 
                        (SELECT GROUP_CONCAT(a.`pono` ORDER BY a.`pono` ASC SEPARATOR ', ') 
                        FROM `chq_rqentry_apnd` a 
                        WHERE a.`chq_rqentryid` = x.`id`)
                    WHEN x.`propstyp` = '8' THEN 
                        (SELECT GROUP_CONCAT(a.`pono` ORDER BY a.`pono` ASC SEPARATOR ', ') 
                        FROM `chq_rqentry_apnd` a 
                        WHERE a.`chq_rqentryid` = x.`id`)
                    ELSE ''
                END AS `pono_data`,
                dpt.`dept_name`
            FROM `chq_rqentry` x
            LEFT JOIN `prj_supplier` s ON x.`prtynm` = s.`id` AND s.`status` = '1'
            LEFT JOIN prj_vendor v ON x.prtynm = v.id AND v.status = '1'
            LEFT JOIN `mstr_emp` m ON x.created_by = m.id 
            LEFT JOIN `prj_organisation` o ON x.organisation = o.id
            LEFT JOIN `prj_project` p ON x.`prjct` = p.`id`
            LEFT JOIN `prj_subproject` sp ON x.`subprjct` = sp.`id`
            LEFT JOIN `hr_department` dpt ON x.`dprtmnt` = dpt.`id`";

            $test = $comnQury . "LEFT JOIN `chq_rqentry_aprvl` h ON x.id=h.chq_rqentry_id WHERE x.`status` = '1' $wherecon $wherecon1 $order_by";
            
      
        }else{
            //$wherecon1 .=" AND x.`aprvl_status` IN ('0','2') AND x.`created_by`='$sessionid' ";
            $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
            $res = mysqli_query($con, $sql);
            $stage_details = mysqli_fetch_object($res);
            $stage_no = $stage_details->stage_no;
            $prllel_id = $stage_details->is_parallel;
            $min_amnt = $stage_details->min_amt;
            $max_amnt = $stage_details->max_amt;
            $totalapprovalstage =  getTotalapprovalstage($con, $menuid,$min_amnt,$max_amnt);
    
            if ($stage_no == 0) {
            
                if($prllel_id == '1'){
                    $stagevalue = $totalapprovalstage - 1;
                    $wherecon1 .=" AND x.`aprvl_status` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no < '" . $stagevalue . "')";
                }else{
                    $wherecon1 .=" AND x.`aprvl_status` IN ('0','2') ";
                }
    
            
            } else {  
                if($prllel_id == '1'){
                    $stagevalue = $stage_no - 1;
                    $stageval = $totalapprovalstage - 1;
                    //$wherecon1 .=" AND x.`aprvl_status` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no = '" . $stageval . "')";
                    $wherecon1 .=" AND x.`aprvl_status` IN ('0','2')";
                    //echo "e";
                }else{
                    //echo "f";
                    $wherecon1 .=" AND x.`aprvl_status` IN ('0','2') ";
                }       
            }

            //---for common 
            $test = "SELECT x.*,x.organisation AS orgId, CASE
                    WHEN x.propstyp = '1' THEN s.supplier_name
                    WHEN x.propstyp = '8' THEN v.vendor_name
                    ELSE x.prtyother
                END AS party_name,
                m.`fullname` AS `createdNam`, o.organisation, CASE 
                    WHEN x.`prjct` = 0 AND x.`propstyp` = '1' THEN 
                        (SELECT GROUP_CONCAT(y.`pname` ORDER BY y.`pname` ASC SEPARATOR ', ') 
                        FROM `chq_rqentry_apnd` a 
                        JOIN `prj_project` y ON a.`project` = y.`id` 
                        WHERE a.`chq_rqentryid` = x.`id`)
                    WHEN x.`prjct` != 0 THEN p.`pname`
                    WHEN x.`propstyp` != '1' AND x.`prjct` IS NULL THEN 'NA'
                END AS `project_names`, 
                CASE 
                    WHEN x.`prjct` != 0 THEN p.`id` 
                    WHEN x.`prjct` = 0 AND x.`propstyp` = '1' THEN 
                        (SELECT GROUP_CONCAT(y.`id` ORDER BY y.`pname` ASC SEPARATOR ', ') 
                        FROM `chq_rqentry_apnd` a 
                        JOIN `prj_project` y ON a.`project` = y.`id` 
                        WHERE a.`chq_rqentryid` = x.`id`)
                    ELSE NULL 
                END AS `project_id`, 
                CASE 
                    WHEN x.`subprjct` != 0 AND x.`subprjct` IS NOT NULL THEN sp.`id`
                    WHEN x.`propstyp` = '1' THEN 
                        (SELECT GROUP_CONCAT(s.`id` ORDER BY s.`spname` ASC SEPARATOR ', ') 
                        FROM `chq_rqentry_apnd` b 
                        JOIN `prj_subproject` s ON b.`subprjId` = s.`id` 
                        WHERE b.`chq_rqentryid` = x.`id`)
                    ELSE NULL 
                END AS `subproject_id`,
                CASE 
                    WHEN x.`propstyp` = '1' THEN 
                        (SELECT GROUP_CONCAT(s.`spname` ORDER BY s.`spname` ASC SEPARATOR ', ') 
                        FROM `chq_rqentry_apnd` b 
                        JOIN `prj_subproject` s ON b.`subprjId` = s.`id` 
                        WHERE b.`chq_rqentryid` = x.`id`)
                    WHEN x.`subprjct` != 0 OR x.`subprjct` IS NOT NULL THEN sp.`spname`
                END AS `Subproject_names`,
                CASE 
                    WHEN x.`propstyp` = '1' THEN 
                        (SELECT GROUP_CONCAT(a.`pono` ORDER BY a.`pono` ASC SEPARATOR ', ') 
                        FROM `chq_rqentry_apnd` a 
                        WHERE a.`chq_rqentryid` = x.`id`)
                WHEN x.`propstyp` = '8' THEN 
                        (SELECT GROUP_CONCAT(a.`pono` ORDER BY a.`pono` ASC SEPARATOR ', ') 
                        FROM `chq_rqentry_apnd` a 
                        WHERE a.`chq_rqentryid` = x.`id`)
                    ELSE ''
                END AS `pono_data`,
                dpt.`dept_name`
            FROM `chq_rqentry` x
            LEFT JOIN `prj_supplier` s ON x.`prtynm` = s.`id` AND s.`status` = '1'
            LEFT JOIN prj_vendor v ON x.prtynm = v.id AND v.status = '1'
            LEFT JOIN `mstr_emp` m ON x.created_by = m.id 
            LEFT JOIN `prj_organisation` o ON x.organisation = o.id
            LEFT JOIN `prj_project` p ON x.`prjct` = p.`id`
            LEFT JOIN `prj_subproject` sp ON x.`subprjct` = sp.`id`
            LEFT JOIN `hr_department` dpt ON x.`dprtmnt` = dpt.`id` WHERE x.`status` = '1' $wherecon $wherecon1 $order_by";
            //echo $test = $comnQury . " WHERE x.`status` = '1' $wherecon $wherecon1 $order_by";
            
            
        }


        /* $test = "SELECT x.`id`, x.`entrydate`, x.`chquniqnm`, x.`propstyp`, x.`prpsnm`, x.`prjct`, x.`prtynm`, x.`prtyother`, x.`chqtyp`, x.`amount`,x.`created_by`, x.`created_on`, x.`aprvl_status` , CASE WHEN x.`propstyp` != '1' THEN x.`prtyother` ELSE s.`supplier_name` END AS `party_name`,m.`fullname` AS `createdNam`,o.organisation FROM `chq_rqentry` x
            LEFT JOIN `prj_supplier` s ON x.`prtynm` = s.`id` AND s.`status` = '1'
            LEFT JOIN `mstr_emp` m ON x.created_by=m.id 
            LEFT JOIN `prj_organisation` o ON x.organisation=o.id   
            WHERE x.`status` = '1' $wherecon $wherecon1 $order_by"; */
        
        
        
        $result1 = mysqli_query($con, $test);
        //$filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        //$result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        //$result = mysqli_query($con, $filter_query);
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($result1)) {
                $main_id       = $fetch->id;
                $entrydate     = ($fetch->entrydate !='') ? date('d-m-Y',strtotime($fetch->entrydate)) :'';
                $chquniqnm     = $fetch->chquniqnm;
                $organisation  = $fetch->organisation;
                $propstyp      = $fetch->propstyp;
                $prpsnm        = $fetch->prpsnm;
                $party_name    = $fetch->party_name;
                $orgId         = $fetch->orgId;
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
                $amount        = $fetch->amount;
                $createdNam    = $fetch->createdNam;
                $crdt          = $fetch->created_on;
                $created_on    = ($crdt != '') ? date('d-m-Y H:i:s', strtotime($crdt)) : '';
                $created_by    = $fetch->created_by;
                $aprvl_status  = $fetch->aprvl_status;
                $stage_no      = $fetch->stage_no;

                if($propstyp=='1') {
                    $purpose =  "SUPPLY";
                }else{
                    if($prpsnm==0) {
                        $purpose = "OTHERS(SPECIFY DETAILS)";
                    }else if($prpsnm==2){  
                        $purpose = "Insurance";
                    }else if($prpsnm==3){  
                        $purpose = "Finance";                       
                    }else if($prpsnm==4){  
                        $purpose = "New account Opening";                       
                    }else if($prpsnm==5){  
                        $purpose = "For Unsecured Loan";                     
                    }else if($prpsnm==6){  
                        $purpose = "DD";                       
                    }else if($prpsnm==7){  
                        $purpose = "FD";                       
                    }else if($prpsnm==8){  
                        $purpose = "Vendor";                       
                    }else if($prpsnm==9){  
                        $purpose = "Transporter";                       
                    }else if($prpsnm==10){ 
                        $purpose = "Employee";                      
                    }
                }
                //--- project wise  old -----------
                /* $prjNameLI = "<ul>";
                if ($fetch->prjct == 0 && $propstyp == '1') {
                    $prjnm = mysqli_query($con, "SELECT y.`pname` FROM `chq_rqentry_apnd` x JOIN `prj_project` y ON x.`project` = y.`id` WHERE x.`chq_rqentryid` = '$main_id'  ORDER BY x.`project` ASC");
                    while ($row = mysqli_fetch_object($prjnm)) {
                        $prjNameLI .= "<li>{$row->pname}</li>";
                    }
                } 
                elseif ($fetch->prjct != 0) {
                    $prjnm = mysqli_query($con, "SELECT `pname` FROM `prj_project` WHERE id = '$fetch->prjct'");
                    $prjdetl = mysqli_fetch_object($prjnm);
                    $prjNameLI .= "<li>{$prjdetl->pname}</li>";
                } 
                elseif ($propstyp != '1' && empty($main_id)) {
                    $prjNameLI .= "<li>NA</li>";
                }
                $prjNameLI .= "</ul>"; */
                //---Project wiese New------------
                if($fetch->project_names!=''){
                    $prjNameLI = "<ul>";
                        $projects = explode(', ', $fetch->project_names);
                        foreach ($projects as $project) {
                            $prjNameLI .="<li>" . htmlspecialchars($project) . "</li>";
                        }
                    $prjNameLI .="</ul>";
                }else{
                    $prjNameLI ='';
                }

                //---Sub Project wiese New------------
                if($fetch->Subproject_names!=''){
                    $sub_prjNameLI = "<ul>";
                        $subprojects = explode(', ', $fetch->Subproject_names);
                        foreach ($subprojects as $subproject) {
                            $sub_prjNameLI .="<li>" . htmlspecialchars($subproject) . "</li>";
                        }
                    $sub_prjNameLI .="</ul>";
                }else{
                    $sub_prjNameLI ='';
                }

                $pono_data = $fetch->pono_data; //- po no
                $dept_name = $fetch->dept_name; //- department name

                $deptid      = getdeptid($con, $created_by); //- department id 
                //- status with
                $main_id_name      = "id";
                $histrytable       = "chq_rqentry_aprvl"; //- history table 
                $history_fornid    = "chq_rqentry_id";
                $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id
                $histry_act_status = 'aprvr_stg'; //= history table where aproval_status status store
                $histry_remrk      = "remarks"; //history table 
                $stagenocol        = "history_stage_no"; //- history table stage no
                $prj_id            = $fetch->project_id;
                $subprj_id         = $fetch->subproject_id;
                if($aprvl_status == '0'){
                    $stat = 'Request Raised';
                }else{
                    $stat = getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
                }

                if ($aprvl_status == '0' || $aprvl_status == '2') {
                    //$data =  payliststatuswith($con, $menuid, $stage_no, $pi_status, $main_id, '', $deptid, '', $processedById);
                    $data =  payliststatuswith($con, $menuid, $stage_no, $aprvl_status,$prj_id,$subprj_id, $deptid,$amount,$created_by,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status, $main_id_name,$main_id,$stagenocol,$orgId); 
                } else {
                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $aprvl_status, $histry_apvlid);
                }

                //for status color...  
                $st_style = '';

                switch ($aprvl_status) {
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
                switch ($aprvl_status) {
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
                $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid,$stagenocol, $histry_act_status, $amount);
                
                $view_html = '<a href="view_chequeRequest_Approver.php?id='.$main_id.' "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
                //---get pending ---
                //$approver_dtls = checkbutton($con, $menuid, $stage_no, $aprvl_status, $prj_id, $subprj_id, $deptid, $amount, $histrytable='', $history_fornid='', $main_id, $histry_apvlid='', $histry_act_status='', $created_by, $stagenocol,$orgId);
                $approver_dtls = checkbutton($con, $menuid, $stage_no, $aprvl_status, $prj_id, $subprj_id, $deptid, $amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol,$orgId);

                $approvers_array = explode(",", $approver_dtls);
                //print_r($employeeid);
                //echo "-1*". $menuid."-2*". $stage_no."-3*". $aprvl_status."-4*". $prj_id."-5*". $subprj_id."-6*". $deptid."-7*". $created_by."-8*". $histrytable."-9*". $history_fornid."-10*". $main_id."-11*". $histry_act_status."-12*". $stagenocol."-13*". $histry_apvlid."-14*"; exit();
                if($tab_listdata =="hold_tab"){
                    $all_data_arr[] = array(
                        "id" => $main_id,
                        "entrydate" => $entrydate,
                        "chquniqnm" => $chquniqnm,
                        "organisation" => $organisation,
                        "purpose" => $purpose,
                        "prjNameLI" => $prjNameLI,
                        "sub_prjNameLI" => $sub_prjNameLI,
                        "pono_data" => $pono_data,
                        "dept_name" => $dept_name,
                        "party_name" => $party_name,
                        "chqtypDetail" => $chqtypDetail,
                        "amount" => $amount,
                        "createdNam" => $createdNam,
                        "created_on" => $created_on,
                        "status_all" => '<span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span>',
                        "data_all" => '<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                        "stage_Remark" => '<font color="#057c87">' . $parallel_stageremark . '</font>',
                        "action_html_all" => $view_html,
                    );
                    $i++;
                }else {
                    //$approver_values = explode(',', $approver_array[0]);
                    if (in_array($sessionid, $approvers_array)){
                        
                        $all_data_arr[] = array(
                            "id" => $main_id,
                            "entrydate" => $entrydate,
                            "chquniqnm" => $chquniqnm,
                            "organisation" => $organisation,
                            "purpose" => $purpose,
                            "prjNameLI" => $prjNameLI,
                            "sub_prjNameLI" => $sub_prjNameLI,
                            "pono_data" => $pono_data,
                            "dept_name" => $dept_name,
                            "party_name" => $party_name,
                            "chqtypDetail" => $chqtypDetail,
                            "amount" => $amount,
                            "createdNam" => $createdNam,
                            "created_on" => $created_on,
                            "status_all" => '<span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span>',
                            "data_all" => '<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                            "stage_Remark" => '<font color="#057c87">' . $parallel_stageremark . '</font>',
                            "action_html_all" => $view_html,
                        );
                        $i++;
                    }
                }
                
            }
        }

        $ke = $sl = 0;
        $end = $limit * $page;
        if($total_data > 0){
            foreach ($all_data_arr as $key => $value) {
                $sl++;  
                if($ke>=$start && $ke<$end){
                    
                    $rowAttr_Color = ($value['purpose'] != 'SUPPLY') ? 'style="background-color:#ff6f005e!important;"' : '';
                    
                    $output .='
                    <tr '.$rowAttr_Color.'>
                        <td>'.$sl.'</td>
                        <td>'.$value['entrydate'].'</td>
                        <td>'.$value['chquniqnm'].'</td>
                        <td>'.$value['organisation'].'</td>
                        <td>'.$value['purpose'].'</td>
                        <td>'.$value['prjNameLI'].'</td>
                        <td>'.$value['sub_prjNameLI'].'</td>
                        <td>'.$value['pono_data'].'</td>
                        <td>'.$value['dept_name'].'</td>
                        <td>'.$value['party_name'].'</td>
                        <td>'.$value['chqtypDetail'].'</td>
                        <td>'.$value['amount'].'</td>
                        <td>'.$value['createdNam'].'</td>
                        <td>'.$value['created_on'].'</td>
                        <td>'.$value['status_all'].'</td>
                        <td>'.$value['data_all'].'</td>
                        <td>'.$value['stage_Remark'].'</td> 
                        <td>'.$value['action_html_all'].'</td>
                    </tr>';
                }
                $ke++;
            }
            if($sl==0){
                $output .='<tr><td colspan="18" style="color:red;"><center>Record Not Found</center></td></tr>';
            }
        }else{
            $output .='<tr><td colspan="18" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
        
        //echo $table_data;
        //echo $count_num ;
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
                            $page_array = array();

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
