<?php
  require_once('../auth.php');
  require_once('../config.php');
  //include_once('../approvalmatrixfunction.php'); /// dynamic approval 
  $action = $_REQUEST['action'];
?>
<?php
  if($action=="view_valuation_ajax"){
    //print_r($_POST); exit;
    $limit = $_POST['limit'];
    $page = 1;
    if($_POST['page']){
        if($_POST['page'] > 1){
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


   
  
   
    $output ="";
    $output1 ="";
    $wherecon ="";

    $prj_id=$_POST['pro_id'];
    $subprj_id=$_POST['sub_id'];
    
    if($prj_id=="" || $prj_id=="null"){
        $wherecon .="";
        if($subprj_id=="" || $subprj_id=="null"){
        $wherecon .="";
        }else{
            $wherecon .="AND sub_prj.id='$subprj_id'";
        } 
    }else{
        $wherecon .="AND sub_prj.pid='$prj_id'";
        if($subprj_id=="" || $subprj_id=="null"){
        $wherecon .="";
        }else{
            $wherecon .="AND sub_prj.id='$subprj_id'";
        }   
        
    }




$col = $_POST['col'];
$ord = $_POST['ord'];
if($col == "" && $ord == "desc"){
$test = "SELECT sub_prj.*,prj_v.main_time,prj_v.select_main_mode FROM prj_subproject sub_prj,prj_valuation prj_v WHERE sub_prj.status='1' AND sub_prj.pid=prj_v.project_id AND sub_prj.id=prj_v.subprj_id AND prj_v.maintenance='Yes' ".$wherecon." ORDER BY sub_prj.`id` DESC";
}else{
$test = "SELECT sub_prj.*,prj_v.main_time,prj_v.select_main_mode FROM prj_subproject sub_prj,prj_valuation prj_v WHERE sub_prj.status='1' AND sub_prj.pid=prj_v.project_id AND sub_prj.id=prj_v.subprj_id AND prj_v.maintenance='Yes' ".$wherecon."  ORDER BY ".$col." ".$ord;
}
$query = mysqli_query($con,$test); 

$total_results = mysqli_num_rows($query);

$filter_query = $test . ' LIMIT '.$start.', '.$limit.'';
$statement = mysqli_query($con, $test);

$total_data = mysqli_num_rows($statement);

$result = mysqli_query($con, $filter_query);

$wheredt="";
if(isset($_POST['frmdate']) && isset($_POST['todate'])){
  $frmdate=$_POST['frmdate'];
  $todate=$_POST['todate'];
  $wheredt="AND x.dated BETWEEN $frmdate AND $todate";
}

if($total_data > 0){
  $i= $start + 1;
    while($fetch=mysqli_fetch_object($result)){

      $ab = mysqli_query($con, "SELECT * FROM prj_project WHERE id = $fetch->pid ");
      $abc = mysqli_fetch_object($ab);

      $b =  $abc->pname ;

      $c ='<a style="text-decoration: none;" href="cmc_billing_report.php?pid='.$fetch->pid.'&spid='.$fetch->id.'&tab_type='.$tab_type.'">'.$fetch->spname.'</a>';

      $sql_billprint = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE project_id='$fetch->pid' AND sp_id='$fetch->id' ORDER BY dated DESC LIMIT 0,1");
      if(mysqli_num_rows($sql_billprint)>0)
      {
        $billprint_fetch=mysqli_fetch_object($sql_billprint);
        $crt_dt=$billprint_fetch->dated;
        $created_dt=strtotime($crt_dt);
        $last_bill_date=date('Y/m/d', $created_dt);
      }else{
        $last_bill_date="-NA-";
      }
      ?> 
      <?php
      $d=0;
      $res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE y.sp_name = '$fetch->id' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id ");
      if(mysqli_num_rows($res) > 0)
      {
        while($fetch1 = mysqli_fetch_object($res)){
          $p_id=$fetch->pid;
          $s_id=$fetch->id;
          $habitat=$fetch1->habitatname;

          $cde = mysqli_query($con,"SELECT x.*,y.*,z.* FROM main_prj_details x,main_prj y,main_valuation_add z WHERE y.project='$p_id' AND y.sub_project = '$s_id' AND y.project=z.project_id AND y.sub_project= z.subproject_id AND x.habitat='$habitat' AND x.unique_id = y.unique_id ");
          $last = mysqli_query($con,"SELECT x.*,y.*,z.* FROM main_prj x,main_prj_details y,main_valuation_add z WHERE x.id = y.p_id AND x.project = '$p_id' AND x.sub_project = '$s_id' AND x.project=z.project_id AND x.sub_project= z.subproject_id AND  y.habitat = '$habitat'ORDER BY y.id DESC LIMIT 1");
          if(mysqli_num_rows($last) > 0)
          {                           
          $fetch_last = mysqli_fetch_object($last);
          $last_date = $fetch_last->date ;
          }
          if(mysqli_num_rows($cde)>0){
          $result1 = mysqli_query($con,"SELECT x.*,y.*,z.*,a.omdate FROM main_valuation_add x,main_prj_details y,main_prj z,main_accept a WHERE z.project='$p_id' AND z.sub_project = '$s_id' AND z.unique_id = y.unique_id AND y.habitat ='$habitat' AND x.project_id = z.project and x.subproject_id = z.sub_project AND x.project_id = a.p_id and x.subproject_id = a.s_id AND y.habitat=a.habitat AND a.omdate!='0000-00-00'  order by y.id DESC LIMIT 1");
          }
          else{
          $result1 = mysqli_query($con,"SELECT x.*,y.*,a.omdate FROM main_valuation_add x,main_prj_add y,main_accept a WHERE x.project_id='$p_id' AND x.subproject_id = '$s_id'AND y.habitatname='$habitat' AND x.project_id = y.project_id and x.subproject_id = y.subprj_id AND x.project_id = a.p_id and x.subproject_id = a.s_id AND y.habitatname=a.habitat AND a.omdate!='0000-00-00' LIMIT 1");
          }
          while($fetch1=mysqli_fetch_object($result1))
          {

            $mode_alt = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id' AND status = '1'");
            if(mysqli_num_rows($cde)>0)
            {
            $last_date=$fetch1->omdate;
            }
            else{
            $last_date=$fetch1->omdate;
            }
            if(mysqli_num_rows($mode_alt)>0)
            {
            $fetch_mode = mysqli_fetch_object($mode_alt);
            // echo $fetch_mode->mode;

            if( $fetch_mode->mode == 'Monthly')
            {
            $time_period = 1;
            }
            else if( $fetch_mode->mode == 'Quarterly')
            {
            $time_period = 3;
            }
            else if( $fetch_mode->mode == 'Half Yearly')
            {
            $time_period = 6;
            }
            else if( $fetch_mode->mode == 'Yearly')
            {
            $time_period = 12;
            }
            $duration = $fetch_mode->cmc_per;
            $date = new DateTime($last_date);
            $date->modify('+'.$duration.'Year');
            $last_dur = $date->format('Y-m-d');
            $today_date = date('Y-m-d');
            if($today_date < $date)
            {
            if($fetch_mode->mode == 'Monthly')
            {
            $count = ($duration*12)/1;
            }
            else if($fetch_mode->mode == 'Quarterly')
            {
            $count = ($duration*12)/3;
            }
            else if($fetch_mode->mode == 'Half Yearly')
            {
            $count = ($duration*12)/6;
            }
            else if($fetch_mode->mode == 'Yearly')
            {
            $count = ($duration*12)/12;
            }

            for($a = 0;$a < $count;$a++)
            {
            $date = new DateTime($last_date);

            $date->modify('+'.$time_period.'month');
            $last_date = $date->format('Y-m-d');
            // $last_date = new DateTime($date);

            // $today_date = date('Y-m-d');

            $arr[] = $last_date;
            }
            $count_all= count($arr);
            $today_date = date('Y-m-d');
            // $today_date = new DateTime("2021-05-24");

            }
            }
            else{
            $last_dur = '0000-00-00';
            $arr[]=0;
            $count_all= 0;
            $arr_normal[] = 0;
            $today_date = date('Y-m-d');
            }


            // $max = 1200;
            $newNumbers = array_filter(
            $arr,
            function ($value) use($today_date) {
            return ($value <= $today_date );
            }
            );

            if(!empty($newNumbers))
            {
            $dt_num = count($newNumbers);
            }
            else{
            $dt_num = 0;
            }
          }
          
          if(empty($newNumbers))
          {
          $count = 0;
          $qty = 0;
          $convert = 0;
          $pending = 0;
          }
          else{
            foreach ($newNumbers as $value) {
              $abc = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' AND z.habitatname = '$habitat'"); 
              if(mysqli_num_rows($abc)>0) 
              {
                $fetch_qty = mysqli_fetch_object($abc);
                $qty = $fetch_qty->qty;

              }else{

                $result = mysqli_query($con,"SELECT * FROM `main_prj_add` WHERE  `project_id`= '$p_id' AND`subprj_id` ='$s_id' AND `habitatname`= '$habitat'"); 
                if(mysqli_num_rows($result)>0) 
                {

                  $fetch_qty = mysqli_fetch_object($result);
                  $qty = $fetch_qty->qty;

                }else{
                $qty = 0;
                }
              }
              
              $d=$d+$qty;
            }
          }
        }    
      }


      $sql_passed = mysqli_query($con,"SELECT SUM(conversion) AS sm_convert FROM main_bill_conversion WHERE project_id='$p_id' AND subprj_id='$s_id'");
      $fetch_passed = mysqli_fetch_object($sql_passed);
      if(isset($fetch_passed->sm_convert)){
        $total_conversion = $fetch_passed->sm_convert;
        $f = $total_conversion;
      }else{
        $total_conversion = 0;
        $f = $total_conversion;
      }

      $sql_bill_unitraised = mysqli_query($con,"SELECT SUM(y.total_unit) AS sum_t_unit FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$p_id' AND x.sp_id='$s_id'  AND x.unique_id=y.unique_id AND x.approve_status NOT IN ('3','6','9') $wheredt");
      $fetch_sql_bill_unitraised = mysqli_fetch_object($sql_bill_unitraised);
      $bill_unitraised = $fetch_sql_bill_unitraised->sum_t_unit;
      if(isset($bill_unitraised))
      {
        $g = $bill_unitraised;
      }else{
        $g = '0';
      }


      $total_pending = $total_conversion - $bill_unitraised;
      $h = $total_pending;

      $output .='<tr>
      <td>'.$i.'</td>
      <td>'.$b.'</td>
      <td>'.$c.'</td>
      <td>'.$d.'</td>
      <td>'.$f.'</td>
      <td>'.$g.'</td>
      <td>'.$h.'</td>
      <td>'.$last_bill_date.'</td>
      </tr>';


      $i++;
    }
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

session_abort();
?>


