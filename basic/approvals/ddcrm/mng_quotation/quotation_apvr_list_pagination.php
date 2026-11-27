<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
?>
<?php
/*if (session_id() == "") {
      session_start();
}*/
$action = $_REQUEST['action'];
$sessionid=$_SESSION['ERP_SESS_ID'];

if($action=="quotnList_dtls"){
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

    $response = array();

    $_SESSION['maxRow']=$limit;
    $_SESSION['pgNum']=$page;

    $searchall = $_POST['search_input_all'];
    $tab_listdata = $_POST['tab_listdata'];
    $menuid = $_POST['menuid'];
    $col = $_POST['col'];
    $ord = $_POST['ord'];
    $wherecon = "";
    $wherecon1 = "";
    $all_data_arr = array();
    
    //- for all search
    if ($searchall != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $searchall);
            if ($date !== false) {
                // Successfully parsed the date
                $searchall1 = $date->format('Y-m-d');
                //$wherecon .= " AND (date(x.aplicbl_dt) = '" . $searchall1 . "' OR date(x.created_date) = '" . $searchall1 . "')";
                $wherecon .= " AND ( (date(x.created_date) = '" . $searchall1 . "') OR (x.created_date = '" . $searchall1 . "') )";
                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            
            // Treat as a text search if not a number
            $wherecon .= " AND (
                x.quotation_no LIKE '%$searchall%' OR 
                x.offer_validity LIKE '%$searchall%' OR 
                x.delivery_periods LIKE '%$searchall%' OR 
                o.organisation LIKE '%$searchall%' OR 
                s.sname LIKE '%$searchall%' OR 
                m.fullname LIKE '%$searchall%' OR
                (x.aproval_status IN ('0', '2') AND 'Pending' LIKE '%$searchall%') OR 
                (x.aproval_status = '1' AND 'Approved' LIKE '%$searchall%') OR 
                (x.aproval_status = '3' AND 'Recheck' LIKE '%$searchall%') OR 
                (x.aproval_status = '6' AND 'Reject' LIKE '%$searchall%') OR 
                (x.aproval_status = '4' AND 'Hold' LIKE '%$searchall%') OR
                (
                    (x.customer_type LIKE '%$searchall%' OR
                    CASE 
                        WHEN x.customer_type = '1' THEN 'Existing' 
                        WHEN x.customer_type = '2' THEN 'New' 
                    END LIKE '%$searchall%')
                )OR
                (
                    x.customer_type LIKE '%$searchall%' OR
                    CASE 
                        WHEN x.customer_type = '1' THEN y.companynm
                        WHEN x.customer_type = '2' THEN z.firm
                    END LIKE '%$searchall%'
                )
            )";
            
        }
    }

    if($tab_listdata =="hold_tab"){
  
        $wherecon1 .=" AND x.`aproval_status` ='4' AND x.`approved_by`='$sessionid'";
  
    }else{
        $wherecon1 .=" AND x.`aproval_status` IN ('0','2') ";
    }
    
    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY t.`id` desc";
        
    } else {
        $order_by = " ORDER BY " . $col .' '. $ord;
       
    }

    /*$query = "SELECT x.`id`, x.`aplicbl_dt`, x.`mesg`, x.`created_by`, x.`created_date`, x.`aproval_status`, x.`stage_no`, y.firm AS dealer_nm, z.firm AS existdisbtr_nm, n.firm AS newdisbtr_nm,m.fullname FROM `dd_changedistributor` x 
        LEFT JOIN `rtl_add_retailer` y ON x.`dealer_id`= y.`id`
        LEFT JOIN `rtl_add_retailer` z ON x.`exist_disbtrId`= z.`id`
        LEFT JOIN `rtl_add_retailer` n ON x.`new_disbtrId`= n.`id`
         LEFT JOIN `mstr_emp` m ON x.`created_by`= m.`id` WHERE x.`status`='1' AND x.`chngdistributr_type`='1' $wherecon $wherecon1 $order_by";*/

    $query = "SELECT t.* FROM ( SELECT 
                    x.`id`, 
                    x.`quotation_no`, 
                    x.`quotation_date`, 
                    x.`offer_validity`, 
                    x.`customer_type`, 
                    x.`customer_id`,
                    x.`delivery_periods`,
                    x.`created_by`,
                    x.`created_date`,
                    x.`stage_no`,
                    x.`aproval_status`,
                    CASE 
                        WHEN x.`customer_type` = 1 THEN y.`companynm`
                        WHEN x.`customer_type` = 2 THEN z.`firm`
                        ELSE NULL
                    END AS `customer_name`,
                    o.`organisation` AS `companyNm`,
                    s.`sname` AS `stateNm`,
                    m.`fullname` AS `createbyNm`
                FROM 
                    `dd_crmwtp_quotation_list` x 
                LEFT JOIN 
                    `fin_customers` y ON x.`customer_id` = y.`id` AND x.`customer_type` = 1
                LEFT JOIN 
                    `rtl_add_retailer` z ON x.`customer_id` = z.`id` AND x.`customer_type` = 2
                LEFT JOIN 
                    `prj_organisation` o ON x.`organisation_id` = o.`id`
                LEFT JOIN 
                    `prj_state` s ON x.`state` = s.`id`
                LEFT JOIN 
                    `mstr_emp` m ON x.`created_by` = m.`id` 
                WHERE x.`status`='1' AND x.`type`='1' $wherecon $wherecon1 ) AS t $order_by ";
    //$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
    $statement = mysqli_query($con, $query);
   
    $total_data = $statement->num_rows;

    //$statement = mysqli_query($con, $filter_query);
    $pend_cunt = 0;
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {
            $main_id = $fetchp->id;
            $createbyNm = $fetchp->createbyNm;
            $quotation_no = $fetchp->quotation_no;
            $quotation_date = date("d-m-Y", strtotime($fetchp->quotation_date));
            $offer_validity = ($fetchp->offer_validity ) ? $fetchp->offer_validity.' days ':'';
            $companyNm = $fetchp->companyNm;
            $stateNm = $fetchp->stateNm;
            if($fetchp->customer_type == 1)$customer_type ='Existing';
            else $customer_type= 'New';
            $customer_name = $fetchp->customer_name;
            $delivery_periods = $fetchp->delivery_periods;
            $created_by = $fetchp->created_by;

            $created_date = date('d-m-Y h:i:s A', strtotime($fetchp->created_date));
            $aproval_status = $fetchp->aproval_status;
            $stage_no = $fetchp->stage_no;

            //- status with
            $histrytable = "dd_crmwtp_quotation_list_history"; //- history table 
            $history_fornid = "quote_id";
            //$maintbl_id = $main_id; // - main table id
            $histry_apvlid = "approved_by"; //= history table aproval_status by id
            $histry_act_status = 'status'; //= history table where aproval_status status store
            $histry_remrk = "remark"; //history table 
            $stagenocol = "apvl_stage"; //- history table stage no
    
            $deptid = getdeptid($con, $created_by);

            if ($aproval_status == '0' || $aproval_status == '2') {
                $data =  payliststatuswith($con, $menuid, $stage_no, $aproval_status, $main_id, '', $deptid, '', $created_by);
                
                $labelcolor = 'style="color:#cf8e09';
                $style = 'class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;"';
            } else {
                $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $aproval_status, $histry_apvlid);
                if($aproval_status == '1'){
                    $labelcolor = 'style="color:#419f0f"';
                    $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                }
                if($aproval_status == '3'){
                    $labelcolor = 'style="color:#ed063ed6"';
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                }
                if($aproval_status == '6'){
                    $labelcolor = 'style="color:#ed063ed6"';
                    $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                } 
                if($aproval_status == '4'){
                    $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                    $labelcolor = 'style="color:#696cff"';
                } 
            }
           
            if($aproval_status == '0'){
                $stat = 'Request Raised';
                $labelcolor = 'style="color:#cf8e09';
            }else{
                $stat = getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
                if($aproval_status == 1) {
                    $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                    $labelcolor = 'style="color:#419f0f"';
                }
                if($aproval_status == 2){
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    $labelcolor = 'style="color:#cf8e09';
                }
                if($aproval_status == 3){
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    $labelcolor = 'style="color:#ed063ed6"';
                }
                if($aproval_status == '6'){
                    $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                    $labelcolor = 'style="color:#ed063ed6"';
                } 
                if($aproval_status == '4'){
                    $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                    $labelcolor = 'style="color:#696cff"';
                } 
              
            }
            $view_html = '<a href="../../basic/dd_crm/panel/mangeQuotation/view_quotationAprover.php?id='.$main_id.'&types=pending "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
            //-- get approver pending 
            $prj_id='';
            $subprj_id='';
            $request_amount ='';

            $approver = checkbutton($con, $menuid,$stage_no,$aproval_status,$prj_id,$subprj_id,$deptid,$request_amount,$histrytable='',$history_fornid='',$main_id,$histry_apvlid='',$histry_act_status='',$created_by);
            $approvers_array = explode(',', $approver);
            
            if($tab_listdata =="hold_tab"){
                $all_data_arr[] = array(
                    "id" => $i,
                    "quotation_no" => $quotation_no,
                    "quotation_date" => $quotation_date,
                    "offer_validity" => $offer_validity,
                    "companyNm" => $companyNm,
                    "stateNm" => $stateNm,
                    "customer_type" => $customer_type,
                    "customer_name" => $customer_name,
                    "delivery_periods" => $delivery_periods,
                    "createbyNm" => $createbyNm,
                    "created_date" => $created_date,
                    "status_all" => '<span '.$style.' data-toggle="tooltip" data-placement="top" title="'.$stat.'"><b>'.$stat.'</b></span>',
                    "data_all" => '<span '.$labelcolor.'"><b>'.$data.'</b></span>',
                    "action_html_all" => $view_html
                );
                $i++;
            }else{
                if(in_array($sessionid, $approvers_array)){   
                    $all_data_arr[] = array(
                        "id" => $i,
                        "quotation_no" => $quotation_no,
                        "quotation_date" => $quotation_date,
                        "offer_validity" => $offer_validity,
                        "companyNm" => $companyNm,
                        "stateNm" => $stateNm,
                        "customer_type" => $customer_type,
                        "customer_name" => $customer_name,
                        "delivery_periods" => $delivery_periods,
                        "createbyNm" => $createbyNm,
                        "created_date" => $created_date,
                        "status_all" => '<span '.$style.' data-toggle="tooltip" data-placement="top" title="'.$stat.'"><b>'.$stat.'</b></span>',
                        "data_all" => '<span '.$labelcolor.'"><b>'.$data.'</b></span>',
                        "action_html_all" => $view_html
                    );
                    $i++;
                }
            }
            
        }
        
    }
    $ke = $sl = 0;
    $end = $limit * $page;
    
    if ($total_data > 0) {
        foreach ($all_data_arr as $key => $value) {
            $sl++;  
            if ($ke >= $start && $ke < $end) {
                $output .= '
                <tr>
                    <td>'.$sl.'</td>
                    <td>'.$value['quotation_no'].'</td>
                    <td>'.$value['quotation_date'].'</td>
                    <td>'.$value['offer_validity'].'</td>
                    <td>'.$value['companyNm'].'</td>
                    <td>'.$value['stateNm'].'</td>
                    <td>'.$value['customer_type'].'</td>
                    <td>'.$value['customer_name'].'</td>
                    <td>'.$value['delivery_periods'].'</td>
                    <td>'.$value['createbyNm'].'</td>
                    <td>'.$value['created_date'].'</td>
                    <td>'.$value['status_all'].'</td>
                    <td>'.$value['data_all'].'</td>
                    <td>'.$value['action_html_all'].'</td>
                </tr>';
            }
            $ke++;
        }
        if ($sl == 0) {
            $output .= '<tr><td colspan="14" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
    } else {
        $output .= '<tr><td colspan="14" style="color:red;"><center>Record Not Found</center></td></tr>';
    }

    
    
    //echo $table_data;
    //echo $count_num ;
    //changes end here 
    /*<tr>
        <td>'.$i.'</td>
        <td>'.$quotation_no.'</td>
        <td>'.$quotation_date.'</td>
        <td>'.$offer_validity.'</td>
        <td>'.$companyNm.'</td>
        <td>'.$stateNm.'</td>
        <td>'.$customer_type.'</td>
        <td>'.$customer_name.'</td>
        <td>'.$delivery_periods.'</td>
        <td>'.$createbyNm.'</td>
        <td>'.$created_date.'</td>
        <td><span '.$style.' data-toggle="tooltip" data-placement="top" title="'.$stat.'"><b>'.$stat.'</b></span></td>
        <td><span '.$labelcolor.'"><b>'.$data.'</b></span></td>
        <td>'.$view_html.'</td>
        
    </tr>*/
    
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