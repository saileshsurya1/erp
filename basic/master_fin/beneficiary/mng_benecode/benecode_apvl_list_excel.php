<?php 
    ob_start();
    $filename = "Benecode_Enquiry_List.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv");
    header("Pragma: no-cache");
    header("Expires: 0");

    require_once('../../../auth.php');
    require_once('../../../config.php'); 
    include_once('../../../approvalmatrixfunction.php');
    
    error_reporting(E_ALL);
    $output = fopen('php://output', 'w');
    $lineData = ["Sl. No.", "Organisation", "Demat Account No.", "Batch Id", "BeneCode", "SubType", "Beneficiary Name", "Beneficiary Account No.", "IFSC/SWIFT Code", "Batch Reference No.", "Status Code", "Status Desc", "Request By", "Request Date", "Enquiry Code", "Enquiry Desc"];

    fputcsv($output, $lineData);
    
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $wherecon = "";
    $havingcon = "";
        
    $orgId       = $_POST['orgId'];
    $demat_acunt = $_POST['demat_acunt'];
    $batchId     = $_POST['batchId'];
    $banecode    = $_POST['banecode'];
    $subtype_id  = $_POST['subtype_id'];
    $Bene_id     = $_POST['Bene_id'];
    $ben_acc_num = $_POST['ben_acc_num'];
    $Ifsc_code   = $_POST['Ifsc_code'];
    $batch_refNo = $_POST['batch_refNo'];
    $createdId   = $_POST['createdId'];
    $from_dt     = $_POST['from_dt'];
    $to_dt       = $_POST['to_dt'];
    //$sts         = $_POST['sts']; 
    $searchall   = trim($_POST['searchall']);
    $tab_listdata=  $_POST['tab_listdata'];

    //--Organisation
    if ($orgId != ""){
        $wherecon .= "AND x.org_id='$orgId' ";
    }
    //--Demat Account
    if ($demat_acunt != ""){
        $wherecon .= "AND x.`demant_account`='$demat_acunt' ";
    }
    //--Batch id
    if ($batchId != ""){
        $wherecon .= "AND x.`BatchId`='$batchId' ";
    }
    //--Banecode
    if ($banecode != ""){
        $wherecon .= "AND x.`BenCode`='$banecode' ";
    }
    //-- subtype and benename
    if($subtype_id =='' || $subtype_id =='NULL'){
        $wherecon .= "";
    }else{
        if($Bene_id =='' || $Bene_id =='NULL'){
        $wherecon .= "";
        }else{
            $wherecon .= " AND y.beneficiary_nm='".$Bene_id."'";
        }
        $wherecon .= " AND x.subtype_id='".$subtype_id."'";
    }
    //------------------------
    //-- subtype 
    // if($subtype_id !=''){
    //     $wherecon .= " AND x.subtype_id='".$subtype_id."'";
    // }
    // //--beneficiary name
    // if($Bene_id !=''){
    //     $wherecon .= " AND x.beneficiary_nm='".$Bene_id."'";
    // }
    //------------------------
    //--BeneficiaryAccount No.
    if ($ben_acc_num != ""){
        $wherecon .= "AND x.`BenAcctNo`='$ben_acc_num' ";
    }
    //--IFSC code
    if ($Ifsc_code != ""){
        $wherecon .= "AND x.`BenIFSC`='$Ifsc_code' ";
    }
    //--Batch Referance no.
    if ($batch_refNo != ""){
        $wherecon .= "AND x.`BatchRefNo`='$batch_refNo' ";
    }
    //--created by 
    if ($createdId != ""){
        $wherecon .= "AND x.`created_by`='$createdId' ";
    }

    if($from_dt !='' && $to_dt !=''){
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .= " AND ( (date(x.`created_date`) BETWEEN '".$fdt."' AND '".$tdt."'))";  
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
                $wherecon .= " AND ( (date(x.`created_date`) = '" . $searchall1 . "') )";
                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            $clean_search = mysqli_real_escape_string($con, $searchall);
            $wherecon .= " AND (
                o.`organisation` LIKE '%$clean_search%' OR 
                x.`demant_account` LIKE '%$clean_search%' OR
                x.`BatchId` LIKE '%$clean_search%' OR 
                x.`BenCode` LIKE '%$clean_search%' OR 
                m.`fullname` LIKE '%$clean_search%' OR
                x.`BenCode` LIKE '%$clean_search%' OR
                x.`BatchRefNo` LIKE '%$clean_search%' OR
                x.`BenName` LIKE '%$clean_search%' OR
                x.`StatusCode` LIKE '%$clean_search%' OR
                x.`StatusDesc` LIKE '%$clean_search%' OR
                z.`subtypenm` LIKE '%$clean_search%' OR
                x.`StatusDesc_enqry` LIKE '%$clean_search%'
            )";
        } 
    }    
    $col = $_POST['col'];
    $ord = $_POST['ord'];

    // Allowed Session IDs Array
    $allowed_sessions = array('42', '520', '514', '1');
    if (in_array($sessionid, $allowed_sessions)) {
        $test = "SELECT x.*, z.`subtypenm`, o.`organisation`, COUNT(x.BatchId) OVER (PARTITION BY x.BatchId) as batch_count FROM `fin_beneficiary_bencode_details` x INNER JOIN `fin_beneficiary_accuntdtls` y ON x.`bene_req_id`= y.`id` LEFT JOIN `fin_grouping_subtype` z ON x.`subtype_id` = z.`id` LEFT JOIN `prj_organisation` o ON x.`org_id` = o.`id` LEFT JOIN `mstr_emp` m ON  x.`created_by` = m.`id` WHERE x.`enquiry_status` IN ('2','3') AND (x.`StatusCode_enqry` = 'I' OR x.`StatusCode_enqry` = '' OR x.`StatusCode_enqry` IS NULL) $wherecon ORDER BY x.`id` DESC";
        
        $result = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result);
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($result)) {
                $main_id       = $fetch->id;
                $orgnm         = $fetch->organisation;
                $org_id        = $fetch->org_id;
                $bene_req_id   = $fetch->bene_req_id;
                $demant_account= $fetch->demant_account;
                $BatchId       = $fetch->BatchId;
                $BenCode       = $fetch->BenCode;
                $subtypenm     = $fetch->subtypenm;
                $Bene_id       = $fetch->Bene_id;
                $subtype_id    = $fetch->subtype_id;
                $BenName       = $fetch->BenName; //---Direct get name of beneficiary name 
                $BenAcctNo     = $fetch->BenAcctNo;
                $BenIFSC       = $fetch->BenIFSC;
                $BatchRefNo    = $fetch->BatchRefNo;
                $StatusCode    = $fetch->StatusCode;
                $StatusDesc    = $fetch->StatusDesc;
                $created_by    = $fetch->created_by;
                $createdNam    = getAllemployeedetails($con, $created_by);
                $created_date  = ($fetch->created_date != '') ? date('d-m-Y H:i:s', strtotime($fetch->created_date)) : '';
                $StatusCode_enqry= $fetch->StatusCode_enqry;
                $StatusDesc_enqry= $fetch->StatusDesc_enqry;

                // --- Duplicate Check Logic ---
                $row_style = "";
                $row_title = "";
                if ($fetch->batch_count > 1) {
                    $row_style = 'style="background-color: #ffcccc; color: #900000;"'; //-- Soft Red Row
                    $row_title = 'title="Duplicate Batch ID Found: '.$BatchId.'" data-toggle="tooltip"';
                }

                //== Benificiary name
                $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype_id'");
                $res = mysqli_fetch_object($sql);
                $lnkwith=$res->lnkwith;
                $col_nm=$res->col_nm;

                $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$Bene_id'");
                $fthbnficiary = mysqli_fetch_object($gtbnficiary);
                $benificiary_name = $fthbnficiary->$col_nm;

                //Active inactive code
                if ($lnkwith == 'mstr_emp') {
                    $gtbnficiary = mysqli_query($con, "SELECT id, $col_nm FROM $lnkwith WHERE id='$Bene_id' AND status = '0'");
                    $gtbnficiary1 = mysqli_query($con, "SELECT id, $col_nm FROM $lnkwith WHERE id='$Bene_id'");
                    $rslt_gtbnficiary = mysqli_fetch_object($gtbnficiary1);
                    $empIds = $rslt_gtbnficiary->id;
                    $sqlEmp1 = "SELECT x.id AS empID, x.position AS desig, y.fullname AS name,d.dept_name, x.employee_id, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.id = '" . $empIds . "' UNION  SELECT x.id AS empID,x.position AS desig, x.emp_name AS name,d.dept_name,x.employee_id,y.status FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = '" . $empIds . "'";
                    $empRes1 = mysqli_query($con, $sqlEmp1);
                    $empData1 = mysqli_fetch_object($empRes1);
                    if (mysqli_num_rows($empRes1)) {
                        $mstr_emp = "(" . (!empty($empData1->dept_name) ? $empData1->dept_name : 'NA') . ", " . (!empty($empData1->desig) ? $empData1->desig : 'NA') . ", " . (!empty($empData1->employee_id) ? $empData1->employee_id : 'NA') . ")";
                    } else {
                        $mstr_emp = "(Not Available)";
                    }
                    if (mysqli_num_rows($gtbnficiary) > 0) {
                        $active_status = $mstr_emp . '(Resigned)';
                    } else {
                        $active_status = $mstr_emp . '(Active)';
                    }
                } else {
                    $active_status = '';
                }
                
                $lineData = [$i, $orgnm, $demant_account, $BatchId, $BenCode, $subtypenm, $benificiary_name . ' ' . $active_status, $BenAcctNo, $BenIFSC, $BatchRefNo, $StatusCode, $StatusDesc, $createdNam, $created_date, $StatusCode_enqry, $StatusDesc_enqry];

                fputcsv($output, $lineData);
                $i++;

            }
        }
    } 
    fclose($output);
    ob_end_flush();
    exit();
?>