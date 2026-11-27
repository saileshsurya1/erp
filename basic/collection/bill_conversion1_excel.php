<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
error_reporting(0);


$action = $_REQUEST['action'];
//== beneficiary account list filter
if($action == "billconversionexcel"){

    $output='';
    $header = ""."\t".""."\t".""."\t"."<center><b>Bill Conversion</b></center>";
    
    $test = "SELECT * FROM prj_subproject WHERE status='1' ORDER BY `id` DESC";
         
    
              $result = mysqli_query($con,$test); // Modified later
          
          
          
              // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");
          
              // $fetchp=mysqli_fetch_object($resultp);
          
              
          
          
                                                    
                                                                        
                                                    
          $total_results = mysqli_num_rows($result);
        
        // $test = "SELECT x.*,x.id as xid,y.*,y.id as yid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='RESCO' AND x.status = '1' AND y.status = '1' $wherecon";

        $i=1;
   
   
   
   
        $output.= 
        
        '<table border=1>
            <thead>
            <tr class="bg-dark"> 
                           <th id = "id">SL.NO</th>
                           <th id= "pid">PROJECT</th>
                           <th id= "spname">SUBPROJECT</th>
                           <th id = "id">UNIT TILL NO.</th>
                           <th id = "id">PASSED</th>
                           <th id = "id">BILLED</th>
                           <th id = "id">UNBILLED</th>
                           <th id="lbd"><b>Last Bill Date</b></th>
            </tr>
            </thead>';




            $test = "SELECT * FROM prj_subproject WHERE status='1' ORDER BY `id` DESC";
             


            // $test = "SELECT x.*,x.id as xid,y.*,y.id as yid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='RESCO' AND x.status = '1' AND y.status = '1' $wherecon";
            
            
            
            
            
            $result = mysqli_query($con, $test);
            $total_data = mysqli_num_rows($result);
            
            
            
            if($total_data > 0){
                $i= $start + 1;
                while($fetch=mysqli_fetch_object($result)){
            
                   
                  $ab = mysqli_query($con, "SELECT * FROM prj_project WHERE id = $fetch->pid ");
                  $abc = mysqli_fetch_object($ab);
                              
                     $b =  $abc->pname ;
            
            
                $c =$fetch->spname;
            
            
                    
                 
                $sql_billprint = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE project_id='$fetch->pid' AND sp_id='$fetch->id'".$wheredt." ORDER BY dated DESC LIMIT 0,1");
                if(mysqli_num_rows($sql_billprint)>0){
                    $billprint_fetch=mysqli_fetch_object($sql_billprint);
                    $crt_dt=$billprint_fetch->dated;
                    $created_dt=strtotime($crt_dt);
                    $last_bill_date=date('Y/m/d', $created_dt);
                }else{
                    $last_bill_date="-NA-";
                }
                
                $query2 = mysqli_query($con,"SELECT main_time,select_main_mode FROM prj_valuation  WHERE project_id='$project_id' AND subprj_id='$fetch->id'");
                              if(mysqli_num_rows($query2) > 0){
                                $fetch_perioud =  mysqli_fetch_object($query2);
                                if(isset($fetch_perioud->main_time)){
                                    $cmc_per  = $fetch_perioud->main_time;
                                   //echo  $cmc_per ;
                                $mode = $fetch_perioud->select_main_mode;
                               
                                }
                               
                              }else{
                                $query2 = mysqli_query($con,"SELECT cmc_per,mode FROM main_valuation_add  WHERE project_id='$project_id' AND subproject_id='$fetch->id'");
                                 $fetch_perioud =  mysqli_fetch_object($query2);
                                 if(isset($fetch_perioud->cmc_per)){
                                  $cmc_per  = $fetch_perioud->cmc_per;
                                  //echo  $cmc_per;
                                  $mode = $fetch_perioud->mode;
            
                                 }
                              }
                            
                            
                            
                              if(isset($mode)){ 
                              if( $mode == 'Monthly')
                                         {
                                          $time_period = 1;
                                         }
                                         else if( $mode == 'Quarterly')
                                         {
                                          $time_period = 3;
                                         }
                                          else if( $mode == 'Half Yearly')  //for mode
                                         {
                                          $time_period = 6;
                                         }
                                          else if( $mode == 'Yearly')
                                         {
                                          $time_period = 12;
                                         }
                             }
            
                              
                             if(isset($mode)){
                              if($mode == 'Monthly'){
                                 
                                     $count_per = ($cmc_per * 12)/1;
                                     
                                  }
                                  else if($mode == 'Quarterly')
                                    {
                                    $count_per = ($cmc_per * 12)/3;
                                      
                                  }                   //for number of periods
                                   else if($mode == 'Half Yearly')
                                    {
                                    $count_per = ($cmc_per * 12)/6;
                                      
                                  }
                                    else if($mode == 'Yearly')
                                    {
                                    $count_per = ($cmc_per * 12)/12;
                                      
                                  }
                               }
                          
                          
            
            
                             $res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE   y.sp_name = '$fetch->id' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id ");
                             if(mysqli_num_rows($res) > 0)
                             {
                           while($fetch1 = mysqli_fetch_object($res)){
                               $sql_comp_dt = mysqli_query($con,"SELECT x.*,y.* FROM main_prj x,main_prj_details y WHERE x.id = y.p_id AND x.project = ' $project_id' AND x.sub_project = '$fetch->id' AND y.habitat = '$fetch1->habitatname' AND x.status = '1' AND x.unique_id=y.unique_id ORDER BY y.id DESC LIMIT 1");
                                     if(mysqli_num_rows($sql_comp_dt) > 0 )
                                     {
                                      $fetch_comp_dt = mysqli_fetch_object($sql_comp_dt);
                                        if(isset($fetch_comp_dt->date)){
                                         $compl_dt = $fetch_comp_dt->date;
                                           //echo $compl_dt;
                                        }
                                     }else{
                                          $sql_comp_dt = mysqli_query($con,"SELECT * FROM main_prj_add WHERE project_id =' $project_id' AND subprj_id='$fetch->id' AND habitatname='$fetch1->habitatname' ORDER BY id DESC LIMIT 1");
                                           if(mysqli_num_rows($sql_comp_dt) > 0 ){
                                            $fetch_comp_dt = mysqli_fetch_object($sql_comp_dt);
                                                 if(isset($fetch_comp_dt->start_date)){
                                                $compl_dt = $fetch_comp_dt->start_date;
                                                 //echo $compl_dt;
                                              }
                                           }else{
                                            $compl_dt = '';
                                           }              
                                        }
                                //Adding cmc period to the complete date
                                        if($compl_dt != ''){
                                      $date = new DateTime($compl_dt);
                                      $date->modify('+'.$cmc_per.'Year');
                                      $last_date = $date->format('Y-m-d');
                                      //echo $last_date;
                                        //echo $compl_dt;
                                       }else{
                                     $last_date = '';
                                         }
                               // To know that today date is less than last date that within cmc period and to calculate how many periods are there in cmc periodes with mode wise.
                                $today_date = date('Y-m-d');
                               if($today_date < $last_date){
                                  $date = new DateTime($compl_dt);
                                    for($i = 0;$i < $count_per;$i++)
                                    {
                                      $date->modify('+'.$time_period.'month');
                                      $modewise = $date->format('Y-m-d');
                                      $arr[] = $modewise;
                                    }
                   //To count which periods are passed upto today date  (TO COUNT COMPLTE PERIOD)
                                 $per=array();
                                 foreach ($arr as  $value)
                                  {
                                   if( $value < $today_date ){
                                       array_push($per,$value);
                                        }
                                  }
                                if(!empty($per))
                                {
                                  $cnt = count($per);
                                  $per_period[] = $cnt; //count periods that stored in array
                                }else{
                                  $cnt = 0;
                                  $per_period = []; 
                                }
                                //for unit 
                              if(isset($fetch_comp_dt->unit_no)){
                                $unit = $fetch_comp_dt->unit_no;
                                $unit_ar[] = $unit;
                              }
                            }
                         }
                           //to calculate unit till now
                          if(isset($per_period)){
                            $total =array();
                          foreach ($per_period as $key => $pr) {
                            $total[$key] = $per_period[$key] *  $unit_ar[$key];
                          }
                          $sum_total  = array_sum($total);
                          $d = $sum_total;
                          }
                          unset($per_period);
                          unset($per);
                          unset($arr);
                          unset($unit_ar);
                          unset($total);
                       }
                         else{
                                $res2 = mysqli_query($con,"SELECT * FROM main_prj_add WHERE project_id ='$project_id' AND subprj_id='$fetch->id' ORDER BY id");
                                    if(mysqli_num_rows($res2) > 0)
                                     {
                                   while($fetch1 = mysqli_fetch_object($res2)){
                                 $sql_comp_dt = mysqli_query($con,"SELECT x.*,y.* FROM main_prj x,main_prj_details y WHERE x.id = y.p_id AND x.project = ' $project_id' AND x.sub_project = '$fetch->id' AND y.habitat = '$fetch1->habitatname' AND x.status = '1' AND x.unique_id=y.unique_id ORDER BY y.id DESC LIMIT 1");
                                     if(mysqli_num_rows($sql_comp_dt) > 0 ){
                                      $fetch_comp_dt = mysqli_fetch_object($sql_comp_dt);
                                      if(isset($fetch_comp_dt->date)){
                                       $compl_dt = $fetch_comp_dt->date;
                                         //echo $compl_dt;
                                      }
                                     }else{
                                       $sql_comp_dt = mysqli_query($con,"SELECT * FROM main_prj_add WHERE project_id =' $project_id' AND subprj_id='$fetch->id' AND habitatname='$fetch1->habitatname' ORDER BY id DESC LIMIT 1");
                                       //echo"SELECT * FROM main_prj_add WHERE project_id ='$prj_id' AND subprj_id='$sub_prj_id' AND habitatname='$fetch->habitatname' ORDER BY id DESC LIMIT 1";
                                       if(mysqli_num_rows($sql_comp_dt) > 0 ){
                                        $fetch_comp_dt = mysqli_fetch_object($sql_comp_dt);
                                         if(isset($fetch_comp_dt->start_date)){
                                        $compl_dt = $fetch_comp_dt->start_date;
                                         //echo $compl_dt;
                                      }
                                    }else{
                                        $compl_dt = '';
                                       }
                          }
                                   //Adding cmc period to the complete date
                                      if($compl_dt != ''){
                                      $date = new DateTime($compl_dt);
                                      $date->modify('+'.$cmc_per.'Year');
                                      $last_date = $date->format('Y-m-d');
                                    }else{
                                     $last_date = '';
                                    }
                                    // To know that today date is less than last date that within cmc period and to calculate how many periods are there in cmc periodes with mode wise.
                                         $today_date = date('Y-m-d');
                                         if($today_date < $last_date){
                                             $date = new DateTime($compl_dt);
                                            for($i = 0;$i < $count_per;$i++){
                                              $date->modify('+'.$time_period.'month');
                                              $modewise = $date->format('Y-m-d');
                                              $arr[] = $modewise;
                                           }
                           //To count which periods are passed upto today date  (TO COUNT COMPLTE PERIOD)
                                $per=array();
                                  foreach ($arr as  $value) {
                                    if( $value < $today_date ){
                                        array_push($per,$value);
                                       }            
                                     }
                                  if(!empty($per))
                                  {
                                  $cnt = count($per);
                                   $per_period[] = $cnt; //count periods that stored in array
                                  }else{
                                    $cnt = 0;
                                    $per_period = []; 
                                  }
                                   //for unit 
                                    if(isset($fetch_comp_dt->qty)){
                                      $unit = $fetch_comp_dt->qty;
                                      $unit_ar[] = $unit;
                                    }
                                  }
                                }
                             //to calculate unit till now
                                if(isset($per_period)){
                                  $total =array();
                                foreach ($per_period as $key => $pr) {
                                  $total[$key] = $per_period[$key] *  $unit_ar[$key];
                                }
                                $sum_total  = array_sum($total);
                                $d = $sum_total;
                                }
                                   unset($per_period);
                                   unset($per);
                                   unset($arr);
                                   unset($unit_ar);
                                   unset($total);
                                }          
                              }        
                          
                       
                          
                            $sql_passed = mysqli_query($con,"SELECT SUM(conversion) AS sm_convert FROM main_bill_conversion WHERE project_id='$project_id' AND subprj_id='$fetch->id'");
                            $fetch_passed = mysqli_fetch_object($sql_passed);
                               if(isset($fetch_passed->sm_convert)){
                                   $total_conversion = $fetch_passed->sm_convert;
                                    $f =  $total_conversion;
                                }else{
                                    $total_conversion = 0;
                                    $f = $total_conversion;
                               }
                            
                        
                            
                            $sql_bill_unitraised = mysqli_query($con,"SELECT SUM(y.total_unit) AS sum_t_unit FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$project_id' AND x.sp_id='$fetch->id'  AND x.unique_id=y.unique_id AND x.first_approve_status='1' AND x.second_approve_status='1'");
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
      

            $output .=  '</table>';



         


    header("Content-type: application/octet-stream");
    header("Content-Disposition: attachment; filename=Bill_Conversion_Project.xls");
    header("Pragma: no-cache");
    header("Expires: 0"); 
    echo $header."\n".$output;
    // echo $headers."\n".$outputs;
    // echo $headersd."\n".$outputsd;
}
?>