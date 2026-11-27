<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');

 

?>
<?php

$sessionid = $_SESSION['ERP_SESS_ID'];
 $action = $_REQUEST['action'];
  if($action=="userlist_ajax"){
    //print_r($_POST); exit;
    $limit = $_POST['limit'];
    $page = 1;
    if($_POST['page']){
        if($_POST['page'] > 1)
        {
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
        }else{
            $start = 0;
        }
    } else if(isset($_SESSION['pgNum'])){
        if($_POST['start']==0){
            $start = 0;
        }else{
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
        }
    }else{
        $start = 0;
    }
    function getCustomerName($con,$custid)
    {
    $splyqr = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `id`='$custid'");
    $fthst = mysqli_fetch_object($splyqr);
    return $fthst->companynm;
    }

    $response = array();

    $_SESSION['maxRow']=$limit;
    $_SESSION['pgNum']=$page;

    
    $firmnm =  $_POST['firmnm'];
    $route =  $_POST['route'];
    $diltodis_type =  $_POST['tab_listdata'];
    $formattedfrom_date = $_POST['formattedfrom_date'];
    $formattedto_date = $_POST['formattedto_date'];
    $searchall =  $_POST['search_input_all'];
    $menuid = $_POST['menuid'];
    $output = "";
    $output1 = "";
    $wherecon = "";
    $wherecon1 = "";


    $col = $_POST['col'];
    $ord = $_POST['ord'];


   
    if ($firmnm == "" || $firmnm == "null") {
    $wherecon .= "";
    } else {
        $wherecon .= "AND y.id ='$firmnm' ";
    }

    if ($route == "" || $route == "null") {
    $wherecon .= "";
    } else {
        $wherecon .= "AND r.unique_id ='$route' ";
    }

    if ($formattedfrom_date == "" || $formattedfrom_date == "null") {
        $wherecon .= "";
      } else {
          $wherecon .= "AND x.created_at BETWEEN '$formattedfrom_date' AND '$formattedto_date' ";
      }

   

      if ($searchall != "") {
        $search_term = $searchall;
        $searchCondition = " AND (
            x.request_no LIKE '%$search_term%' OR
            y.cat_name LIKE '%$search_term%' OR
            b.mstr_type LIKE '%$search_term%' OR
            (x.transportation = '1' AND 'For' LIKE '%$search_term%') OR
            (x.transportation = '3' AND 'Ex-price' LIKE '%$search_term%') OR
            z.fullname LIKE '%$search_term%'
        )";
    } else {
        $searchCondition = '';
    }


     if($diltodis_type == 'hold_tab'){
        // $query="SELECT x.*,y.`cat_name`,z.`fullname` FROM `dd_crmwtp_discount_list` x,`dd_category` y,`mstr_emp` z WHERE x.`category_id`=y.`id` AND x.`requested_by`=z.`id` AND x.`apprv_status`='4' $searchCondition ORDER BY x.`id` desc";
        
        //   $query="SELECT x.*,y.`cat_name`,z.`fullname`,b.mstr_type FROM `dd_crmwtp_discount_list` x,`dd_category` y,`mstr_emp` z,master_type b,dd_crmwtp_discount_list_history h  WHERE x.`category_id`=y.`id` AND x.`requested_by`=z.`id` AND x.`b_type` = b.`id` AND x.`apprv_status`='4' AND h.created_by='$sessionid' AND x.id=h.parent_id AND h.`approve_status`='4' $searchCondition ORDER BY x.`id` desc";
            
              $query= "SELECT x.*, y.cat_name, z.fullname, b.mstr_type 
            FROM dd_crmwtp_discount_list x
            JOIN dd_category y ON x.category_id = y.id
            JOIN mstr_emp z ON x.requested_by = z.id
            JOIN master_type b ON x.b_type = b.id
            JOIN (
                SELECT h1.parent_id, h1.id
                FROM dd_crmwtp_discount_list_history h1
                WHERE h1.created_by = '$sessionid'
                AND h1.id = (
                    SELECT MAX(h2.id) 
                    FROM dd_crmwtp_discount_list_history h2 
                    WHERE h2.parent_id = h1.parent_id
                )
            ) latest_history ON latest_history.parent_id = x.id
            JOIN dd_crmwtp_discount_list_history h ON h.id = latest_history.id
            WHERE x.apprv_status = '4' $searchCondition ORDER BY x.`id` desc";


    }else{
          $query = "SELECT x.*,y.`cat_name`,z.`fullname`,b.`mstr_type` FROM 
            `dd_crmwtp_discount_list` x
          JOIN `dd_category` y ON x.`category_id` = y.`id`
          JOIN  `mstr_emp` z ON x.`requested_by` = z.`id`
          JOIN  `master_type` b ON x.`b_type` = b.`id`
          WHERE (x.apprv_status = '0' OR x.apprv_status = '2') 
            $searchCondition ORDER BY x.`id` desc";
        // $query="SELECT x.*,y.`cat_name`,z.`fullname` FROM `dd_crmwtp_discount_list` x,`dd_category` y,`mstr_emp` z WHERE x.`category_id`=y.`id` AND x.`requested_by`=z.`id` AND x.apprv_status = '0' OR x.apprv_status = '2' $searchCondition ORDER BY x.`id` desc";

    }



    $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';

    $statement = mysqli_query($con, $query);
   
     $total_data = mysqli_num_rows($statement);

    $result = mysqli_query($con, $filter_query);

    if ($total_data > 0) {
        $url = "dd_crm/panel/discountlist.php";
	    $menuid = getMenuById($con, $url);
        $pcount=0;
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($result)) {
            $stat = $fetch->apprv_status;
            $stage_no = $fetch->stage_no;
            $projectid= '';
            $subprjectid= '';
            $requestamt = '';
            $dt = $fetch->created_at;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $table = "dd_crmwtp_discount_list_history";
            $fieldname = "parent_id";
            $refid = $fetch->id;
            $refcolmn = "approve_status";
            $empid = $fetch->requested_by;
            $deptid = getdeptid($con, $empid);
            $approver_array=[];
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
            $approver_array[] = $employeeid;


            if ($stat == 0) {
                $status = 'Request Raised';
                //$color = 'color:orange';
            } else {
                $getfield = "remark";
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                //$color = 'color:green';
            }
            if ($stat == 0 || $stat == 2) {
                
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                $color1 = 'color:Red';
            } else {
                $data = statuswithother($con, 'dd_crmwtp_discount_list_history', 'parent_id', $fetch->id, $stat, 'created_by');
                $color1 = 'color:Green';
            }
          $btns = '<a href="../../basic/dd_crm/panel/view_discount_list.php?id='.$fetch->id.'&types=pending "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
         // <a href="add_retailers.php?id='.$fetch->id.'" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>';
            if($diltodis_type == 'pending_tab'){
             
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values)){
                        if ($stat == '0') {
                            $pend_status = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100; padding: 3px; display: inline-block; max-width: 100px; overflow: hidden; text-overflow: ellipsis;">' . $status . '</span>';
                        } elseif ($stat == '6') {
                            $pend_status = '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;">' . $status . '</span>';
                        } elseif ($stat == '3') {
                            $pend_status = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;">' . $status . '</span>';
                        } elseif ($stat == '1') {
                            $pend_status = '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';
                        } else {
                            $pend_status = '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status .'</span>';
                        }
                   
                    $appvl_status = '<font color="' . $color1 . '">' . (!empty($data) ? $data : 'Not Available') . '</font>';
                    $output .= '
                    <tr>
                    <td class="text-center">'.$i.'</td>
                    <td class="text-center">'.$fetch->request_no.'</td>
                    <td class="text-center">'.$fetch->request_date.'</td>
                    <td class="text-center">'.getCustomerName($con,$fetch->customer_id).'</td>
                    <td class="text-center"> '.$fetch->discount.'</td>
                    <td class="text-center"> '.$fetch->cat_name.'</td>
                    <td class="text-center"> '.($fetch->customer_type == 1 ? 'Existing' : 'New').'</td>
                    <td class="text-center"> '.$fetch->fullname.'</td>
                    <td class="text-center">'.$pend_status.'</td>
                    <td class="text-center">'.$appvl_status.'</td>
                    <td class="text-center">'.$btns.'</td>
                </tr>';
                        $pcount++;
                        $i++;
                    
                }
                //}
            }else{
                    
                        if ($stat == '0') {
                            $pend_status = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100; padding: 3px; display: inline-block; max-width: 100px; overflow: hidden; text-overflow: ellipsis;">' . $status . '</span>';
                        } elseif ($stat == '6') {
                            $pend_status = '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;">' . $status . '</span>';
                        } elseif ($stat == '3') {
                            $pend_status = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;">' . $status . '</span>';
                        } elseif ($stat == '1') {
                            $pend_status = '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';
                        } else {
                            $pend_status = '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status .  '</span>';
                        }
                  
                    $appvl_status = '<font color="' . $color1 . '">' . (!empty($data) ? $data : 'Not Available') . '</font>';
                     $output .= '
                        <tr>
                        <td class="text-center">'.$i.'</td>
                        <td class="text-center">'.$fetch->request_no.'</td>
                        <td class="text-center">'.$fetch->request_date.'</td>
                        <td class="text-center">'.getCustomerName($con,$fetch->customer_id).'</td>
                        <td class="text-center"> '.$fetch->discount.'</td>
                        <td class="text-center"> '.$fetch->cat_name.'</td>
                        <td class="text-center"> '.($fetch->customer_type == 1 ? 'Existing' : 'New').'</td>
                        <td class="text-center"> '.$fetch->fullname.'</td>
                        <td class="text-center">'.$pend_status.'</td>
                        <td class="text-center">'.$appvl_status.'</td>
                        <td class="text-center">'.$btns.'</td>
                    </tr>';
                            $i++;
                    	
                
            }


 
                
            }
    } else {
        $output .= '<tr><td colspan="8"><center>No Records Found</center></td></tr>';
    }
    if($diltodis_type == 'pending_tab'){
    $total_data = $pcount;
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
                        if($total_data!=0){
                          $total_links = ceil($total_data/$limit);
                        }else{
                          $total_links = 1;
                        }
                        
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
                        }
                        else
                        {  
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
        </div>';

        

    //$response["tbl"] = $query;
    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
}
?>


