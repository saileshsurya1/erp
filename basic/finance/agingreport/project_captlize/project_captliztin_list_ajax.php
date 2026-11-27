<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    //echo mysqli_error($con);
    $action = $_REQUEST['action'];

    //============ get Date Function 
    function timeAgoFull($datetime){
        if (empty($datetime)) return '';

        $created = new DateTime($datetime);
        $now     = new DateTime();

        $diff = $created->diff($now);

        $result = [];

        if ($diff->y > 0) {
            $result[] = $diff->y . ' year' . ($diff->y > 1 ? 's' : '');
        }
        if ($diff->m > 0) {
            $result[] = $diff->m . ' month' . ($diff->m > 1 ? 's' : '');
        }
        if ($diff->d > 0) {
            $result[] = $diff->d . ' day' . ($diff->d > 1 ? 's' : '');
        }

        if (empty($result)) {
            return 'Today';
        }

        return implode(' ', $result) . ' ago';
    }
    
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
        $havingcon  = "";
        $havingArr  = [];
        
        $pdate     = date('Y-m-d');  
        $orgid     = $_POST['orgid'];
        $prjId     = $_POST['prjId'];
        $prj_type  = $_POST['prj_type'];
        $prj_val   = $_POST['prj_val'];
        $prj_crdit = $_POST['prj_crdit'];
        $from_dt   = $_POST['from_dt'];
        $to_dt     = $_POST['to_dt'];
        $searchall = trim($_POST['searchall']);

        //--Orgnisation Name
        if ($orgid != ""){
            $wherecon .= " AND p.`ptype_org`='$orgid' ";
        }
        //--Project Name
        if ($prjId != ""){
            $wherecon .= " AND p.`id`='$prjId' ";
        }
        //-- Proect Type 
        if ($prj_type != ""){
            $wherecon .= " AND p.`ptype`='$prj_type' ";
        }
        //--Project value
        if ($prj_val != "") {
            $havingArr[] = "total_projectval = '$prj_val'";
        }
        
        //--Project Credit limit 
        if ($prj_crdit != "") {
            $havingArr[] = "proj_credit_amount = '$prj_crdit'";
        }
        
        //-- Date wise filter
        if ($from_dt != '' && $to_dt != '') {

            $fdt = date('Y-m-d', strtotime($from_dt)) . " 00:00:00";
            $tdt = date('Y-m-d', strtotime($to_dt)) . " 23:59:59";
            $wherecon .= " AND p.created_on BETWEEN '$fdt' AND '$tdt' ";
        
        } else if ($from_dt != '') {
            $fdt = date('Y-m-d', strtotime($from_dt)) . " 00:00:00";
            $wherecon .= " AND p.created_on >= '$fdt' ";
        } else if ($to_dt != '') {
            $tdt = date('Y-m-d', strtotime($to_dt)) . " 23:59:59";
            $wherecon .= " AND p.created_on <= '$tdt' ";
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
                    $wherecon .= " AND (date(p.created_on) = '" . $searchall1 . "') ";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $clean_search = str_replace(',', '', $searchall);
            
                if (is_numeric($clean_search)) {
                    $havingArr[] = "(
                        total_projectval = '$clean_search' OR
                        proj_credit_amount = '$clean_search'
                    )";
                } else {
                    $wherecon .= " AND (
                        p.`pname` LIKE '%$searchall%' OR
                        p.`ptype` LIKE '%$searchall%' OR
                        o.organisation LIKE '%$searchall%'
                    )";
                }
            }
        }
        //-- Build HAVING condition
        if (!empty($havingArr)) {
            $havingcon = " HAVING " . implode(" AND ", $havingArr);
        }

        $col = $_POST['col'];
        $ord = $_POST['ord'];

        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY p.`id` desc";
            
        } else {
            if ($col == 'prjVal') { 
                $order_by = " ORDER BY total_projectval $ord";
            }elseif ($col == 'prjCredit') { 
                $order_by = " ORDER BY proj_credit_amount $ord";
            }elseif ($col == 'created_on') { 
                $order_by = " ORDER BY p.`created_on` $ord";
            }elseif ($col == 'total_debit') { 
                $order_by = " ORDER BY total_debit $ord";
            }else{
                $order_by = " ORDER BY " . $col .' '. $ord;
            }
            
           
        }
        //--AND p.`ptype` IN ('EPC','RESCO','Powerplant')
        $test = "SELECT p.`id` AS prj_id, p.`pname`, p.`ptype`,p.`ptype_org`, p.`created_on`, o.`id` AS org_id, COALESCE(o.organisation, '') AS organisation, pv.`id` AS valuation_id, SUM(pv.project_value) AS total_projectval, COALESCE(pcrl.credit_amount, 0) AS proj_credit_amount FROM `prj_project` p 
        LEFT JOIN `prj_organisation` o ON o.id = NULLIF(p.ptype_org, '') 
        LEFT JOIN `prj_valuation` pv ON pv.`project_id` = p.`id` 
        LEFT JOIN `project_cr_limit` pcrl ON pcrl.id = ( SELECT pc2.id FROM project_cr_limit pc2 WHERE pc2.project_id = p.id AND pc2.status = 1 AND pc2.credit_type = '1' AND CURDATE() BETWEEN pc2.form_date AND pc2.exp_date  ORDER BY pc2.exp_date DESC LIMIT 1 )
        WHERE p.`status` ='1' $wherecon GROUP BY p.id $havingcon $order_by";

        $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        $result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        $result = mysqli_query($con, $filter_query);
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($result)) {
                $prj_id        = $fetch->prj_id;
                $prj_nm        = $fetch->pname;
                $org_id        = $fetch->org_id;
                $orgNm         = $fetch->organisation;
                $ptype         = $fetch->ptype;
                $total_projectval_js = (!empty($fetch->total_projectval) ? (float)$fetch->total_projectval : 0);
                
                $total_projectval = !empty($fetch->total_projectval) ? (float)$fetch->total_projectval : 'Not available';
                $created_on       = !empty($fetch->created_on) ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '';
                $durtin_dt        = date('Y-m-d', strtotime($fetch->created_on));
                $duratin_ago      = timeAgoFull($durtin_dt);
                $proj_credit_amount = $fetch->proj_credit_amount;
                
                //<td class="text-center paid_' . $prj_id . ' " data-prjid="' . $prj_id . '" onclick="extractDetails(\'sprjOveralPaidAmount\', \'getSubdetails\')" data-toggle="modal" data-target="#myModal69" style="cursor:pointer;color:blue;"><i class="fa fa-spinner fa-spin text-muted"></i></td>
                $output .='
                    <tr class="export-project-row" data-project-id="' . $prj_id . '" data-credit-limit="' . $proj_credit_amount . '" data-prj_val="' . $fetch->total_projectval . '">
                        <td>'.$i.'</td>
                        <td>'.$orgNm.'</td>
                        <td class="text-center" onclick="openSubPrjpup(' . $prj_id . ', \'' . addslashes($prj_nm) . '\', ' . $total_projectval_js . ', \'subprject_dtails\')" style="cursor:pointer;color:blue;">'.$prj_nm.'</td>
                        <td>'.$ptype.'</td>
                        <td onclick="openSubPrjpup(' . $prj_id . ', \'' . addslashes($prj_nm) . '\', ' . $total_projectval_js . ', \'ProjctValue_Details\')"><b style=cursor:pointer;color:green> ' . $total_projectval . '</b></td>
                        <td>'.$created_on.'</td>
                        <td><b style=color:purple> ' . $duratin_ago . '</b></td>
                        <td>'.$proj_credit_amount.'</td>
                        <td class="text-center" id="totInprcesAmntSubprjwise_' . $prj_id . '" onclick="window.open(\'' . SITE_URL . '/basic/finance/PayLifyCycle/Project_Payment/ProjectAnomalyDetails.php?prj_id=' . $prj_id . '\', \'_blank\')" style="cursor:pointer;"><i class="fa fa-spinner fa-spin text-muted"></i></td>
                        
                        <td class="text-center paid_' . $prj_id . ' "  onclick="openPaidPopup(' . $prj_id . ', \'' . addslashes($prj_nm) . '\', ' . $proj_credit_amount . ', \'Paid_type\')" style="cursor:pointer;color:blue;"><i class="fa fa-spinner fa-spin text-muted"></i></td>

                        <td class="text-center collection_' . $prj_id . '" onclick="openSourcePopup(' . $prj_id . ', \'Collection\', \'' . addslashes($prj_nm) . '\')" style="cursor:pointer;"><i class="fa fa-spinner fa-spin text-muted"></i></td>
                        <td class="text-center" id="DRCRbalance_' . $prj_id . '"><i class="fa fa-spinner fa-spin text-muted"></i></td>
                        <td class="text-center limit_available_' . $prj_id . '"><i class="fa fa-spinner fa-spin text-muted"></i></td>
                    </tr>';
                $i++;
            }
        }else{
            $output .='<tr><td colspan="21" style="color:red;"><center>Record Not Found</center></td></tr>';
        }


    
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
    
        //$response["tbl"] = $test;
        //$response["tbl"] = $query ;
        $response["tbl"] = $output;
        $response["pgHtml"] = $output1;
        echo json_encode($response);
    }
?>
