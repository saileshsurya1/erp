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
    if($action == "list_dtls"){
        //print_r($_REQUEST); exit();
        $sessionid = $_SESSION['ERP_SESS_ID'];

        $wherecon = "";
        $wherecon1 = "";
        $all_data_arr = array();

        $menuid    = $_REQUEST['menuid'];
        $reqNo     = $_REQUEST['reqNo'];
        $orgId     = $_REQUEST['orgId'];
        $prjId     = $_REQUEST['prjId'];
        $subPrjId  = $_REQUEST['subPrjId'];
        $po_noId   = trim($_REQUEST['po_noId']);
        $deparmntId= $_REQUEST['deparmntId'];
        $purposId  = $_REQUEST['purposId'];
        $prtyNmId  = $_REQUEST['prtyNmId'];
        $chqTyp    = $_REQUEST['chqTyp'];
        $amnt      = $_REQUEST['amnt'];
        $createdId = $_REQUEST['createdId'];
        $from_dt   = $_REQUEST['from_dt'];
        $to_dt     = $_REQUEST['to_dt'];
        $sts       = $_REQUEST['sts'];
        $searchall = trim($_REQUEST['searchall']);
        $tab_listdata =  $_REQUEST['tab_listdata'];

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
        //---for common 
        $comnQury = "SELECT x.*,x.organisation AS orgId, CASE WHEN x.`propstyp` != '1' THEN x.`prtyother` ELSE s.`supplier_name` END AS `party_name`,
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
                    ELSE ''
                END AS `pono_data`,
                dpt.`dept_name`
            FROM `chq_rqentry` x
            LEFT JOIN `prj_supplier` s ON x.`prtynm` = s.`id` AND s.`status` = '1'
            LEFT JOIN `mstr_emp` m ON x.created_by = m.id 
            LEFT JOIN `prj_organisation` o ON x.organisation = o.id
            LEFT JOIN `prj_project` p ON x.`prjct` = p.`id`
            LEFT JOIN `prj_subproject` sp ON x.`subprjct` = sp.`id`
            LEFT JOIN `hr_department` dpt ON x.`dprtmnt` = dpt.`id`";

        if($tab_listdata =="hold_tab"){
      
            $wherecon1 .=" AND x.`aprvl_status` ='4' AND h.`aprvr_stg` ='4' AND h.`aprvr_id`='$sessionid' ";

            /* $test = "SELECT x.`id`, x.`entrydate`, x.`chquniqnm`, x.`propstyp`, x.`prpsnm`, x.`prjct`, x.`prtynm`, x.`prtyother`, x.`chqtyp`, x.`amount`,x.`created_by`, x.`created_on`, x.`aprvl_status` , CASE WHEN x.`propstyp` != '1' THEN x.`prtyother` ELSE s.`supplier_name` END AS `party_name`,m.`fullname` AS `createdNam`,o.organisation FROM `chq_rqentry` x
            LEFT JOIN `prj_supplier` s ON x.`prtynm` = s.`id` AND s.`status` = '1'
            LEFT JOIN `mstr_emp` m ON x.created_by=m.id 
            LEFT JOIN `prj_organisation` o ON x.organisation=o.id 
            LEFT JOIN `chq_rqentry_aprvl` h ON x.id=h.chq_rqentry_id 
            WHERE x.`status` = '1' $wherecon $wherecon1 ORDER BY x.`id` DESC"; */
            $test = $comnQury . "LEFT JOIN `chq_rqentry_aprvl` h ON x.id=h.chq_rqentry_id WHERE x.`status` = '1' $wherecon $wherecon1 ORDER BY x.`id` DESC";
      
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
                    $wherecon1 .=" AND x.`aprvl_status` IN ('0','2') ";
                }else{
                    
                    $wherecon1 .=" AND x.`aprvl_status` IN ('0','2') ";
                }       
            }


            /* $test = "SELECT x.`id`, x.`entrydate`, x.`chquniqnm`, x.`propstyp`, x.`prpsnm`, x.`prjct`, x.`prtynm`, x.`prtyother`, x.`chqtyp`, x.`amount`,x.`created_by`, x.`created_on`, x.`aprvl_status` , CASE WHEN x.`propstyp` != '1' THEN x.`prtyother` ELSE s.`supplier_name` END AS `party_name`,m.`fullname` AS `createdNam`,o.organisation FROM `chq_rqentry` x
            LEFT JOIN `prj_supplier` s ON x.`prtynm` = s.`id` AND s.`status` = '1'
            LEFT JOIN `mstr_emp` m ON x.created_by=m.id 
            LEFT JOIN `prj_organisation` o ON x.organisation=o.id   
            WHERE x.`status` = '1' $wherecon $wherecon1 ORDER BY x.`id` DESC"; */
            $test = $comnQury . " WHERE x.`status` = '1' $wherecon $wherecon1 ORDER BY x.`id` DESC";
            
        }


        ?>

        <div id="page_print">
           <div id="print_header"></div>
            <div id="print_body">
                <div class="full_page">
                    <h2 align="center">Cheque Request Approval List Details </h2>
                    <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr>
                                <th class="text-center">SN</th>
                                <th class="text-center">Request Date</th>
                                <th class="text-center">Cheques Request Number</th>
                                <th class="text-center">Organisation </th>
                                <th class="text-center">Purpose</th>
                                <th class="text-center">Project</th>
                                <th class="text-center">Sub Project</th>
                                <th class="text-center">Po No.</th>
                                <th class="text-center">Department</th>
                                <th class="text-center">Party Name</th>
                                <th class="text-center">Cheque Type</th>
                                <th class="text-center">Amount</th>
                                <th class="text-center">Created By</th>
                                <th class="text-center">Created Date</th>
                                <th class="text-center">Approval Status</th>
                                <th class="text-center">Approval Status Details</th>
                                <th class="text-center">Stage Remark</th>
                           
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = mysqli_query($con, $test);
                            if (!$result) {
                                die('SQL Error: ' . mysqli_error($con));
                            }

                            $i = 1;
                            $total_data = mysqli_num_rows($result);
                            if($total_data > 0){
                                while ($fetch = mysqli_fetch_object($result)) {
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
                                    
                                    $pono_data      = $fetch->pono_data; //- po no
                                    $dept_name      = $fetch->dept_name; //- department name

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

                                    //--stage remark
                                    $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid,$stagenocol, $histry_act_status, $amount);
                                    //---get pending ---
                                    $approver_dtls = checkbutton($con, $menuid, $stage_no, $aprvl_status, $prj_id, $subprj_id, $deptid, $amount, $histrytable='', $history_fornid='', $main_id, $histry_apvlid='', $histry_act_status='', $created_by, $stagenocol,$orgId);

                                    $approvers_array = explode(",", $approver_dtls);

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
                                    }else{
                                        if(in_array($sessionid, $approvers_array)){   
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
                            if($total_data > 0){
                                foreach ($all_data_arr as $key => $value) {
                                    $sl++;
                                    ?>
                                    <tr>
                                        <td><?php echo $sl;?></td>
                                        <td><?php echo $value['entrydate'];?></td>
                                        <td><?php echo $value['chquniqnm'];?></td>
                                        <td><?php echo $value['organisation'];?></td>
                                        <td><?php echo $value['purpose'];?></td>
                                        <td><?php echo $value['prjNameLI'];?></td>
                                        <td><?php echo $value['sub_prjNameLI'];?></td>
                                        <td><?php echo $value['pono_data'];?></td>
                                        <td><?php echo $value['dept_name'];?></td>
                                        <td><?php echo $value['party_name'];?></td>
                                        <td><?php echo $value['chqtypDetail'];?></td>
                                        <td><?php echo $value['amount'];?></td>
                                        <td><?php echo $value['createdNam'];?></td>
                                        <td><?php echo $value['created_on'];?></td>
                                        <td><?php echo $value['status_all'];?></td>
                                        <td><?php echo $value['data_all'];?></td>
                                        <td><?php echo $value['stage_Remark'];?></td>
                                    </tr>
                                    <?php
                                    $ke++;
                                }
                                if($sl==0){
                                    $output .='<tr><td colspan="17" style="color:red;"><center>Record Not Found</center></td></tr>';
                                }
                            }else{
                                $output .='<tr><td colspan="17" style="color:red;"><center>Record Not Found</center></td></tr>';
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

        //$mpdf->Output('OrderReceipt.pdf', 'I');
        $mpdf->Output('ChequeRequest_Approval_List.pdf', 'D');
    }
?>
