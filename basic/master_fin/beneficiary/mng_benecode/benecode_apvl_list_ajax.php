<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    //echo mysqli_error($con);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    $action = $_REQUEST['action'];

    if ($action == "user_list_dtls") {
        $limit = $_POST['limit'];
        $page = 1;
        //if ($_POST['page']) {
        if (isset($_POST['page'])) {
            if ($_POST['page'] > 1) {
                $start = (($_POST['page'] - 1) * $limit);
                $page = $_POST['page'];
            } else {
                $start = 0;
            }
        } else if (isset($_SESSION['pgNum'])) {
            if (isset($_POST['start']) && $_POST['start'] == 0) {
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
        
        $sessionid    = $_SESSION['ERP_SESS_ID'];
        $output       = "";
        $output1      = "";
        $wherecon     = "";
        $wherecon1    = "";
        $edit_html    = '';
        $all_data_arr = array();
        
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

        /* if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY x.`id` desc";
        } else {
            $order_by = " ORDER BY " . $col .' '. $ord;
        } */
        
        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY x.id DESC";
        } else {
            if ($col == "demat_acn") {
                $order_by = "ORDER BY CAST(x.demant_account AS UNSIGNED) $ord";
            }elseif ($col == "subtypeDetls") {
                $order_by = "ORDER BY z.subtypenm $ord";
            }elseif ($col == "ben_Name") {
                $order_by = "ORDER BY x.BenName $ord";
            }elseif ($col == "account_no") {
                $order_by = "ORDER BY CAST(x.BenAcctNo AS UNSIGNED) $ord";
            }elseif ($col == "BenIFSC") {
                //$order_by = "ORDER BY x.BenIFSC $ord";
                $order_by = "ORDER BY LENGTH(x.BenIFSC) $ord, x.BenIFSC $ord";
            }elseif ($col == "requstBy") {
                $order_by = "ORDER BY m.fullname $ord";
            }elseif ($col == "created_date") {
                $order_by = "ORDER BY x.`created_date` $ord";
            }else {
                $order_by = "ORDER BY $col $ord";
            }
        }
        
        // Allowed Session IDs Array
        $allowed_sessions = array('42', '520', '514', '1');

                
        // Check if current Session ID is authorized
        if (in_array($sessionid, $allowed_sessions)) {
            $test = "SELECT x.*, z.`subtypenm`, o.`organisation`, COUNT(x.BatchId) OVER (PARTITION BY x.BatchId) as batch_count FROM `fin_beneficiary_bencode_details` x INNER JOIN `fin_beneficiary_accuntdtls` y ON x.`bene_req_id`= y.`id` LEFT JOIN `fin_grouping_subtype` z ON x.`subtype_id` = z.`id` LEFT JOIN `prj_organisation` o ON x.`org_id` = o.`id` LEFT JOIN `mstr_emp` m ON  x.`created_by` = m.`id` WHERE x.`enquiry_status` IN ('2','3') AND (x.`StatusCode_enqry` = 'I' OR x.`StatusCode_enqry` = '' OR x.`StatusCode_enqry` IS NULL) $wherecon $order_by";

            $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
            $result1 = mysqli_query($con, $test);
            $total_data = mysqli_num_rows($result1);
            $result = mysqli_query($con, $filter_query);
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
                    
                    /* $view_html = '<a class="btn btn-primary btn-xs mb-1" style="cursor:pointer; font-size:12px"><i class="fa-solid fa-eye"></i>Raise Enquiry Status</a>'; */

                    $view_html = '<button type="button" class="btn btn-warning btn-xs mb-1" style="font-size:12px" onclick="raiseEnquiryStatus('.$main_id.', '.$bene_req_id.', '.$org_id.', \''.$demant_account.'\', \''.$BatchRefNo.'\', \''.$BenCode.'\', \''.$StatusCode.'\')">Raise Enquiry Status</button>';
                    
                    $output .='
                        <tr '.$row_style.' '.$row_title.'>
                            <td>'.$i.'</td>
                            <td>'.$orgnm.'</td>
                            <td>'.$demant_account.'</td>
                            <td style="color: blue; font-weight: bold;">'.$BatchId.'</td>
                            <td style="color: maroon; font-weight: bold;">'.$BenCode.'</td>
                            <td>'.$subtypenm.'</td>
                            <td>'.$benificiary_name . ' ' . $active_status . '</td>
                            <td>'.$BenAcctNo.'</td>
                            <td>'.$BenIFSC.'</td>
                            <td style="color: #6f42c1; font-weight: bold;">'.$BatchRefNo.'</td>
                            <td>'.$StatusCode.'</td>
                            <td>'.$StatusDesc.'</td>
                            <td>'.$createdNam.'</td>
                            <td>'.$created_date.'</td>
                            <td>'.$StatusCode_enqry.'</td>
                            <td>'.$StatusDesc_enqry.'</td>                            
                            <td>'.$view_html.'</td>
                            
                        </tr>';
                    $i++;
                }
            }else{
                $output .='<tr><td colspan="15" style="color:red;"><center>Record Not Found</center></td></tr>';
            }
        } else {
            // when user not Authorized Session ID then it will return 0 data  
            $total_data = 0;
            $output .='<tr><td colspan="18" style="color:red;"><center>Record Not Found</center></td></tr>';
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
                            $page_array = array();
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
