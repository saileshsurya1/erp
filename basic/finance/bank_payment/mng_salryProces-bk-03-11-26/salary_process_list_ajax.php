<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    //echo mysqli_error($con);
    $action = $_REQUEST['action'];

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
        
        $sessionid    = $_SESSION['ERP_SESS_ID'];
        $output       = "";
        $output1      = "";
        $wherecon     = "";
        $wherecon1    = "";
        
        $currMonth    = $_POST['currMonth'];
        $orgId        = $_POST['orgId'];
        $loctonId     = $_POST['loctonId'];
        $dptId        = $_POST['dptId'];
        $searchall    = trim($_POST['searchall']);
        
        //--Organisation
        if ($orgId != ""){
            $wherecon  .= "AND x.org_nm='$orgId' ";
        }
        //--location Name
        if ($loctonId != ""){
            $wherecon  .= "AND x.`loc_id`='$loctonId' ";
        }
        //-- Department name
        if ($dptId != ""){
            $wherecon  .= "AND x.`dept_id`='$dptId' ";
        } 
        
        //- for all search
        if ($searchall != '') {
            $wherecon .= " AND (
                    o.organisation LIKE '%$searchall%' OR 
                    l.lname LIKE '%$searchall%' OR
                    d.dept_name LIKE '%$searchall%' OR 
                    x.total_epf LIKE '%$searchall%' OR 
                    x.total_gross LIKE '%$searchall%' OR 
                    x.total_net LIKE '%$searchall%'
                )";
        }

        $col = $_POST['col'];
        $ord = $_POST['ord'];

        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY x.`id` desc";
        } else {
                if($col == 'createdDate'){
                    $order_by = "ORDER BY x.created_on ". $ord; 
                }elseif($col == 'grass_salary'){
                    $order_by = "ORDER BY CAST(x.total_gross AS UNSIGNED) $ord"; 
                }elseif($col == 'epf'){
                    $order_by = "ORDER BY CAST(x.total_epf AS UNSIGNED) $ord"; 
                }elseif($col == 'netqty'){
                    $order_by = "ORDER BY CAST(x.total_net AS UNSIGNED) $ord";
                }else{
                    $order_by = " ORDER BY " . $col .' '. $ord;
                }
           
            
        }

        //$test = "SELECT x.* FROM  `hr_employee_salary_processing` x WHERE  x.`f_appr` = '3' AND x.`month`= '".$currMonth."' AND x.`status` = '1'";
        $test = "SELECT x.*, o.`organisation`,l.`lname`,d.`dept_name`,(SELECT COUNT(id) FROM `hr_employee_salary_report` r WHERE r.`unique_id` = x.`id`) AS numemp,(x.`total_esi_emye` + x.`total_esi_empr`) AS total_esi_sum FROM  `hr_employee_salary_processing` x 
        LEFT JOIN `prj_organisation` o ON x.`org_nm`=o.`id`
        LEFT JOIN `hr_location` l ON x.`loc_id`=l.`id` 
        LEFT JOIN `hr_department` d ON x.`dept_id`=d.`id` WHERE  x.`f_appr` = '3' AND x.`status` = '1' AND x.`month`= '".$currMonth."' $wherecon $order_by";
        
        $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit; 
        $result1 = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result1);
        $result = mysqli_query($con, $filter_query);
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($result)) {
                $main_id         = $fetch->id;
                $month           = explode("-",$fetch->month);
                $month_year      = $month[0];
                $mnth_Nm         = date('F', mktime(0, 0, 0, $month[1], 10));
                $orgNm           = $fetch->organisation;
                $lname           = $fetch->lname;
                $dept_name       = $fetch->dept_name;
                $numemp          = $fetch->numemp;
                $total_gross     = $fetch->total_gross;
                $total_epf       = $fetch->total_epf;
                $total_esi_sum   = $fetch->total_esi_sum;
                $total_net       = $fetch->total_net;
                $created_on      = ($fetch->created_on !='') ? date('d-m-Y',strtotime($fetch->created_on)) :'';

                //---Get all amount 
                $ftchamt   = mysqli_query($con, "SELECT SUM(`meta_value`) AS meta_value FROM `hr_employee_total_deduction` WHERE `req_id`='$main_id'");
                $ftchamtrs = mysqli_fetch_object($ftchamt);
                $deduction = $ftchamtrs->meta_value + $fetch->total_s_adv + $fetch->total_l_adv + $fetch->total_ast_fin;

                $view_html = '<a href="viewempsalarynt.php?id='.$main_id.' "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
                
                $output .='
                    <tr>
                        <td>'.$i.'</td>
                        <td>'.$created_on.'</td>
                        <td>'.$month_year.'</td>
                        <td>'.$mnth_Nm.'</td>
                        <td>'.$orgNm.'</td>
                        <td>'.$lname.'</td>
                        <td>'.$dept_name.'</td>
                        <td>'.$numemp.'</td>
                        <td>'.$total_gross.'</td>
                        <td>'.$total_epf.'</td>
                        <td>'.$total_esi_sum.'</td>
                        <td &#8377;>'.$deduction.'</td>
                        <td>'.$total_net.'</td>
                        <td>'.$view_html.'</td>
                    </tr>';
                $i++;
            }
        }else{
            $output .='<tr><td colspan="15" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
        
        //echo $table_data;
    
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
