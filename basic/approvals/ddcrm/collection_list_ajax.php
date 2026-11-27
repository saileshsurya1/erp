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
            y.fullname LIKE '%$search_term%'
        )";
    } else {
        $searchCondition = '';
    }

     if($diltodis_type == 'hold_tab'){
        $query="SELECT x.*,z.`fullname`,c.`companynm`,f.`factory_name` FROM `dd_crmwtp_collection_list` x,`mstr_emp` z,fin_customers c,crmwtp_factory f WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`factory`=f.`id` AND x.`status`='1' AND x.`finance_status`='4' AND x.created_by != '0' AND x.`approved_by_id` = '$sessionid' $searchCondition ORDER BY x.`id` desc";

    }else{
        $query="SELECT x.*,z.`fullname`,c.`companynm`,f.`factory_name` FROM `dd_crmwtp_collection_list` x,`mstr_emp` z,fin_customers c,crmwtp_factory f WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`factory`=f.`id` AND x.`status`='1' AND x.finance_status = '0' OR x.finance_status = '2' AND x.created_by != '0'  $searchCondition ORDER BY x.`id` desc";

    }


    $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';

    $statement = mysqli_query($con, $query);
   
    $total_data = mysqli_num_rows($statement);

    $result = mysqli_query($con, $filter_query);

    if ($total_data > 0) {
        $url = "dd_crm/panel/collection/pending_collection.php?lo_type=pending";
	    $menuid = getMenuById($con, $url);

        $i = $start + 1;
        $pcount=0;
        
        while ($fetch = mysqli_fetch_object($result)) {
            $stat = $fetch->finance_status;
            $stage_no = $fetch->stage;
            $projectid= '';
            $subprjectid= '';
            $requestamt = '';
            $dt = $fetch->created_at;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $table = "dd_crmwtp_collection_list_history";
            $fieldname = "co_id";
            $refid = $fetch->id;
            $refcolmn = "app_status";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $approver_array=[];
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
            $approver_array[] = $employeeid;
            //print_r($approver_array);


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
                $data = statuswithother($con, 'dd_crmwtp_collection_list_history', 'parent_id', $fetch->id, $stat, 'created_by');
                $color1 = 'color:Green';
            }
            $btns = '<a href="../../basic/dd_crm/panel/collection/view_collection_list.php?view_id='.$fetch->id.'&types=pending "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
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
                        <td class="text-center">'.$fetch->coll_date.'</td>
                        <td class="text-center">'.$fetch->companynm.'</td>
                        <td class="text-center">'.$fetch->factory_name.'</td>
                        <td class="text-center"> '.$fetch->collected_amount.'</td>
                        <td class="text-center"> '.$fetch->fullname.'</td>
                        <td class="text-center">'.$pend_status.'</td>
                        <td class="text-center"> '.$fetch->created_at.'</td>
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
                        <td class="text-center">'.$fetch->coll_date.'</td>
                        <td class="text-center">'.$fetch->companynm.'</td>
                        <td class="text-center">'.$fetch->factory_name.'</td>
                        <td class="text-center"> '.$fetch->collected_amount.'</td>
                        <td class="text-center"> '.$fetch->fullname.'</td>
                        <td class="text-center">'.$pend_status.'</td>
                        <td class="text-center"> '.$fetch->created_at.'</td>
                        <td class="text-center">'.$appvl_status.'</td>
                        <td class="text-center">'.$btns.'</td>
                    </tr>';
                        $i++;
                    	
                
            }


        

            //$btns = '<a href="view_price_list.php?id='.$fetch->id.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';
                    // <a href="add_retailers.php?id='.$fetch->id.'" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>';
              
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


