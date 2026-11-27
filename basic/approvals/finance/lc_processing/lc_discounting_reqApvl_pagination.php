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

if($action=="Lc_Discunt_dtls"){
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
                $wherecon .= " AND (date(x.lc_dt) = '" . $searchall1 . "' OR date(x.created_dt) = '" . $searchall1 . "')";
                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            // Filter other fields (pname, id, ptype, organisation) if not a date
            $wherecon .= " AND (p.pname LIKE '%$searchall%' OR 
            o.organisation LIKE '%$searchall%' OR  
            x.boe_no LIKE '%$searchall%' OR 
            y.lcnum LIKE '%$searchall%' OR 
            x.totl_amt_discunt LIKE '%$searchall%' OR 
            x.lc_amnt LIKE '%$searchall%' OR 
            m.fullname LIKE '%$searchall%')";
        }
    }

    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` desc";
        
    } else {
        $order_by = " ORDER BY " . $col .' '. $ord;
       
    }

    if($tab_listdata =="hold_tab"){
  
        $wherecon1 .=" AND x.`aproval_status`='4' AND x.`approved_by`='$sessionid'";
  
    }else{
        $wherecon1 .=" AND x.`aproval_status` IN ('0','2') ";
        
    }

    $query = "SELECT x.*,y.lcnum AS lc_number,p.pname,o.`organisation`, z.`account_no`, z.`fin_bankacc_id`, a.`bank_nbfc_id`,a.`fin_inst_type`, b.`supplier_name`,m.fullname FROM `fin_lc_discunt` x
            INNER JOIN `fin_lce` y ON x.`lc_no_id`=y.`id`
            LEFT JOIN `fin_lcr` Lcr ON x.`lcreqID`=Lcr.`id`
            LEFT JOIN `prj_organisation` o ON x.`org_id`=o.`id`
            LEFT JOIN `prj_project` p ON x.`prj_id`=p.`id`
            LEFT JOIN `lclimitentry_type` z ON (y.`issuebank`=z.`fin_lclimit_id` AND y.`limits_type`=z.`limits`)
            LEFT JOIN `fin_loan_sanction` a ON z.`sanc_id_name`= a.`sanc_id`
            LEFT JOIN `prj_supplier` b ON x.`suplr_id`=b.`id`
            LEFT JOIN `mstr_emp` m ON x.`created_by`=m.`id`
            WHERE x.`status`='1' $wherecon1 $wherecon $order_by";
    //$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
    $statement = mysqli_query($con, $query);
   
    $total_data = $statement->num_rows;

    //$statement = mysqli_query($con, $filter_query);
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {
            $main_id = $fetchp->id;
            // organization
            $org_nm = $fetchp->organisation;
            $prj_nm = $fetchp->pname;
            $prj_id = $fetchp->prj_id;
            //$subprj_nm = $fetchp->sname; //-subproject name
            //- suplire name 
            $supplier_name = $fetchp->supplier_name;
            $boe_no = $fetchp->boe_no;
            $boe_dt = date('d-m-Y',strtotime($fetchp->boe_dt));
            $lc_number = $fetchp->lc_number;
            $lc_amnt = $fetchp->lc_amnt;
            $totl_amt_discunt = $fetchp->totl_amt_discunt;
            $created_by = $fetchp->created_by;
            $createdbyFulnm = $fetchp->fullname;
            $created_dt = date('d-m-Y H:i:s A', strtotime($fetchp->created_dt));
            $aproval_status = $fetchp->aproval_status;
            $stage_no = $fetchp->stage_no;

            //- status with
            $histrytable = "fin_lc_discunt_history"; //- history table 
            $history_fornid = "lc_discunt_id";
            $histry_apvlid = "approve_by"; //= history table approval by id
            $histry_act_status = 'status'; //= history table where approval status store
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
    
            $view_html = '<a href="../../basic/finance/LC_Processing/lc_discount/view_procurment_aprover.php?id='.$main_id.'&types=pending "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
    
            //- for non parallel approval
            $subprj_id = 0;
            $approver = checkbutton($con, $menuid, $stage_no, $aproval_status, $prj_id, $subprj_id, $deptid, "", $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $created_by);
            $approvers_array = explode(",", $approver);
            //print_r($approvers_array);
            $cntapprvrs = count($approvers_array);

            if($tab_listdata =="hold_tab"){
                $all_data_arr[] = array(
                    "org_name" => $org_nm,
                    "prj_name" => $prj_nm,
                    "boe_number" => $boe_no,
                    "boe_date" => $boe_dt,
                    "lc_num" => $lc_number,
                    "lc_amount" => $lc_amnt,
                    "totl_amt_discunt1" => $totl_amt_discunt,
                    "createdbyFulname" => $createdbyFulnm,
                    "created_date" => $created_dt,
                    "status_all" => '<span '.$style.' data-toggle="tooltip" data-placement="top" title="'.$stat.'"><b>'.$stat.'</b></span>',
                    "data_all" => '<span '.$labelcolor.'"><b>'.$data.'</b></span>',
                    "action_html_all" => $view_html,
                );
                $i++;
            }else{
                if (in_array($sessionid, $approvers_array)) {
                    $all_data_arr[] = array(
                        "org_name" => $org_nm,
                        "prj_name" => $prj_nm,
                        "boe_number" => $boe_no,
                        "boe_date" => $boe_dt,
                        "lc_num" => $lc_number,
                        "lc_amount" => $lc_amnt,
                        "totl_amt_discunt1" => $totl_amt_discunt,
                        "createdbyFulname" => $createdbyFulnm,
                        "created_date" => $created_dt,
                        "status_all" => '<span '.$style.' data-toggle="tooltip" data-placement="top" title="'.$stat.'"><b>'.$stat.'</b></span>',
                        "data_all" => '<span '.$labelcolor.'"><b>'.$data.'</b></span>',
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
                $output .='
                <tr>
                    <td>'.$sl.'</td>
                    <td>'.$value['org_name'].'</td>
                    <td>'.$value['prj_name'].'</td>
                    <td></td>
                    <td>'.$value['boe_number'].'</td>
                    <td>'.$value['boe_date'].'</td>
                    <td>'.$value['lc_num'].'</td>
                    <td>'.$value['lc_amount'].'</td>
                    <td>'.$value['totl_amt_discunt1'].'</td>
                    <td>'.$value['createdbyFulname'].'</td>
                    <td>'.$value['created_date'].'</td>
                    <td>'.$value['status_all'].'</td>
                    <td>'.$value['data_all'].'</td>
                    <td>'.$value['action_html_all'].'</td>
                </tr>';
            }
            $ke++;
        }
        if($sl==0){
            $output .='<tr><td colspan="14" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
    }else{
        $output .='<tr><td colspan="14" style="color:red;"><center>Record Not Found</center></td></tr>';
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