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
            $wherecon .="AND id='$subprj_id'";
        } 
    }else{
        $wherecon .="AND pid='$prj_id'";
        if($subprj_id=="" || $subprj_id=="null"){
        $wherecon .="";
        }else{
            $wherecon .="AND id='$subprj_id'";
        }   
        
    }



    
      
      	// $result = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `client_name` ASC limit $start,$limit"); // Original one
                




        $col = $_POST['col'];
        $ord = $_POST['ord'];

        //   $test = "SELECT x.*,y.`pname`,z.`spname` FROM `prj_valuation` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status` = '1' $cond $wherecon ORDER BY x.`id` DESC";
      
        if($col == "" && $ord == "desc"){
            $test = "SELECT * FROM prj_subproject WHERE status='1'".$wherecon." ORDER BY `id` DESC";
        }else{
            $test = "SELECT * FROM prj_subproject WHERE status='1'".$wherecon."  ORDER BY ".$col." ".$ord;
        }



      	$result = mysqli_query($con,$test); // Modified later
      
      
      
          // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");
      
          // $fetchp=mysqli_fetch_object($resultp);
      
      	
      
      
                                                
                                                					
                                                
      $total_results = mysqli_num_rows($result);
    
    // $test = "SELECT x.*,x.id as xid,y.*,y.id as yid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='RESCO' AND x.status = '1' AND y.status = '1' $wherecon";

    $filter_query = $test . ' LIMIT '.$start.', '.$limit.'';
    $statement = mysqli_query($con, $test);
   
    $total_data = mysqli_num_rows($statement);

    $result = mysqli_query($con, $filter_query);

    if($total_data > 0){
        $i= $start + 1;
        while($fetch=mysqli_fetch_object($result)){
          





           
          $ab = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = $fetch->pid ");
          $abc = mysqli_fetch_object($ab);
          
       


            
             $b =  $abc->pname ;


        $c ='<a style="text-decoration: none;" href="billing_report.php?pid='.$fetch->pid.'&spid='.$fetch->id.'&tab_type='.$tab_type.'">'.$fetch->spname.'</a>';







        $sql_billprint = mysqli_query($con,"SELECT * FROM prj_billprint WHERE project_id='$fetch->pid' AND sp_id='$fetch->id' ORDER BY created_date DESC LIMIT 0,1");
        if(mysqli_num_rows($sql_billprint)>0){
            $billprint_fetch=mysqli_fetch_object($sql_billprint);
            $crt_dt=$billprint_fetch->created_date;
            $created_dt=strtotime($crt_dt);
            $last_bill_date=date('Y/m/d', $created_dt);
        }else{
            $last_bill_date="-NA-";
        }

        $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = '$fetch->pid' AND  FIND_IN_SET('$fetch->id',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");
        $j=1;
        $total_vlg_sply_qty=0;
        $total_bms=mysqli_num_rows($sql_fetchs);
        while ($fetchs2 = mysqli_fetch_object($sql_fetchs)) {

        $fetchupd = mysqli_query($con,"SELECT SUM(y.qty) as tqty FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`project_id` = '$fetch->pid' AND subprj_id='$fetch->id' AND x.id = y.prj_vill_id and  y.bm='$fetchs2->id' and y.bm_type='Supply'");

        $rowupd = mysqli_fetch_array($fetchupd);

        $total_vlg_sply_qty=$total_vlg_sply_qty+$rowupd['tqty'];

        $j++;
        }

        $trial_sql=mysqli_query($con,"SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_order` y, `prj_order_details` z, `prj_subproject` a WHERE x.`id`='$fetch->pid' AND x.id = y.project_name AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND y.status ='1' ORDER BY y.`id`");
        if(mysqli_num_rows($trial_sql)>0){
            $trial_fetch=mysqli_fetch_object($trial_sql);
            $order_id=$trial_fetch->id;
            $results= mysqli_query($con,"SELECT SUM(x.qty) AS totalqty FROM prj_order_add x, `prj_order` y WHERE y.`id` = $order_id AND x.`unique_id` = y.`unique_id`");
            $rowbase = mysqli_fetch_assoc($results); 
            $trial_qty = $rowbase['totalqty'];
        }else{
            $trial_qty=0;
        }
        

        $sql_fetchs1 = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`project_id` = '$fetch->pid' AND  FIND_IN_SET('$fetch->id',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");
		$j=1;
        $total_vlg_work_qty=0;
        $total_bmw=mysqli_num_rows($sql_fetchs1);
        while ($fetchs3 = mysqli_fetch_object($sql_fetchs1)) { 
        $fetchupd1 = mysqli_query($con,"SELECT SUM(y.qty) as tqty1 FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`project_id` = '$fetch->pid' AND subprj_id='$fetch->id' AND x.id = y.prj_vill_id and y.bm='$fetchs3->id' and y.bm_type='Work'");

        $rowupd1 = mysqli_fetch_array($fetchupd1);

        $total_vlg_work_qty=$total_vlg_work_qty+$rowupd1['tqty1'];
        }

        $sql_conversion_complete = mysqli_query($con,"SELECT SUM(cc) AS sum_cc FROM prj_add_conversion WHERE project_id='$fetch->pid' AND subproject_id='$fetch->id'");
          $fetch_conversion_complete = mysqli_fetch_object($sql_conversion_complete);
           $wrk_conv_complete = $fetch_conversion_complete->sum_cc;
           //echo $wrk_conv_complete;
           if(isset($wrk_conv_complete))
                     {
                         $d = $wrk_conv_complete;
                     }else{
                        $d =  '0';
                     }
       
                                   
             
                 $sql_complete_supply = mysqli_query($con,"SELECT SUM(unit_raised) AS tunit FROM prj_raise_bms WHERE prj_id='$fetch->pid'AND sp_id='$fetch->id'");
                         
                     $fetch_unit_raised = mysqli_fetch_object($sql_complete_supply);
                     $total_unit_raised = $fetch_unit_raised->tunit;	
                     if(isset($total_unit_raised))
                     {
                         $e = $total_unit_raised;
                     }else{
                         $e = '0';
                     }
               
      $sql_trial_conversion_complete = mysqli_query($con,"SELECT SUM(cc) AS sum_cc FROM prj_add_trial_conversion WHERE project_id='$fetch->pid' AND subproject_id='$fetch->id'");
          $fetch_trial_conversion_complete = mysqli_fetch_object($sql_trial_conversion_complete);
           $trial_conv_complete = $fetch_trial_conversion_complete->sum_cc;
           //echo $trial_conv_complete;
           if(isset($trial_conv_complete))
                     {
                         $f = $trial_conv_complete;
                     }else{
                         $f = '0';
                     }
         
                 $sql_bill_unitraised = mysqli_query($con,"SELECT SUM(y.total_unit) AS sum_t_unit FROM prj_billprint x,prj_amt_details y WHERE x.project_id='$fetch->pid' AND x.sp_id='$fetch->id' AND x.bill_type='1' AND x.unique_id=y.unique_id AND x.first_approve_status='1' AND x.second_approve_status='1'");
                 $fetch_sql_bill_unitraised = mysqli_fetch_object($sql_bill_unitraised);
                  $bill_unitraised = $fetch_sql_bill_unitraised->sum_t_unit;
                  //echo $bill_unitraised;
                  if(isset($bill_unitraised))
                     {
                         $g = $bill_unitraised;
                     }else{
                         $g = '0';
                     }
               
                 $sql_supply_bill_unitraised = mysqli_query($con,"SELECT SUM(y.total_unit) AS sum_supply_unit FROM prj_billprint x,prj_amt_details y WHERE x.project_id='$fetch->pid' AND x.sp_id='$fetch->id' AND x.bill_type='2' AND x.unique_id=y.unique_id AND x.first_approve_status='1' AND x.second_approve_status='1'");
                 $fetch_supply_bill_unitraised = mysqli_fetch_object($sql_supply_bill_unitraised);
                  $supply_bill_unitraised = $fetch_supply_bill_unitraised->sum_supply_unit;
                  //echo $supply_bill_unitraised;
                   if(isset($supply_bill_unitraised))
                     {
                         $h = $supply_bill_unitraised;
                     }else{
                         $h = '0';
                     }
           
                 $sql_trial_bill_unitraised = mysqli_query($con,"SELECT SUM(y.total_unit) AS sum_trial_unit FROM prj_billprint x,prj_amt_trial_details y WHERE x.project_id='$fetch->pid' AND x.sp_id='$fetch->id' AND x.bill_type='3' AND x.unique_id=y.unique_id AND x.first_approve_status='1' AND x.second_approve_status='1'");
                 $fetch_trial_bill_unitraised = mysqli_fetch_object($sql_trial_bill_unitraised);
                  $trial_bill_unitraised = $fetch_trial_bill_unitraised->sum_trial_unit;
                  //echo $trial_bill_unitraised;
                  //echo "SELECT SUM(y.total_unit) AS sum_trial_unit FROM prj_billprint x,prj_amt_trial_details y WHERE x.project_id='$project_id' AND x.sp_id='$fetch->id' AND x.bill_type='3' AND x.unique_id=y.unique_id";
                  if(isset($trial_bill_unitraised))
                     {
                         $j = $trial_bill_unitraised;
                     }else{
                         $j = '0';
                     }
              
                 
                     $pending_wrk =  $wrk_conv_complete - $bill_unitraised;
                     $k = $pending_wrk;
           
                 
                     $pending_supply = $total_unit_raised - $supply_bill_unitraised;
                     $l = $pending_supply;
                
        
                 
                     $pending_trial = $trial_conv_complete - $trial_bill_unitraised;
                     $m = $pending_trial;
             


                $sql1 = mysqli_query($con,"Select bmqty_allvill from prj_village_qty WHERE project_id = $fetch->pid AND subprj_id = $fetch->id");
                 $fetch1 = mysqli_fetch_object($sql_trial_bill_unitraised);
                  $trial = $fetch1->bmqty_allvill;
                     $z = $trial;



            

            $output .='<tr>
                <td>'.$i.'</td>
                <td>'.$b.'</td>
                <td>'. $c.'</td>
                
                <td>'.$total_vlg_work_qty.'</td>
                <td>'.$total_vlg_sply_qty.'</td>
                <td>'.$trial_qty.'</td>

                <td>'. $d.'</td>
                <td>'. $e.'</td>
                <td>'.$f.'</td>
                <td>'. $g.'</td>
                <td>'.$h.'</td>
                <td>'.$j.'</td>
                <td>'. $k.'</td>
                <td>'.$l.'</td>
                <td>'.$m.'</td>
                <td>'. $last_bill_date.'</td>
                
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


