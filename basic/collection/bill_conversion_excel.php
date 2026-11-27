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
            <th id = "id" rowspan="2" >SL.NO</th>
            <th id= "pid" rowspan="2" >PROJECT</th>
            <th id="spname" rowspan="2" >SUBPROJECT</th>
            <td colspan="3" style="text-align: center;"><b>TOTAL QTY</b></th>
            <td colspan="3" style="text-align: center;"><b>CONVERSION TOTAL</b></th>
            <td colspan="3" style="text-align: center;"><b>BILL COMPLETED</b></th>
            <td colspan="3" style="text-align: center;"><b>BILL PENDING</b></th>
            <th rowspan="2"><b>Last Bill Date</b></th>
        </tr> 
        <tr class="bg-dark">
            <th id = "id" >WORK</th>
            <th id = "id" >SUPPLY</th>
            <th id = "id" >TRIAL RUN</th>
            <th id = "id" >WORK</th>
            <th id = "id" >SUPPLY</th>
            <th id = "id" >TRIAL RUN</th>
            <th id = "id" >WORK</th>
            <th id = "id" >SUPPLY</th>
            <th id = "id" >TRIAL RUN</th>
            <th id = "id" >WORK</th>
            <th id = "id" >SUPPLY</th>
            <th id = "id" >TRIAL RUN</th>
        </tr>
            </thead>';




        $statement = mysqli_query($con, $test);
       
        $total_data = mysqli_num_rows($statement);
    
                                    
    
        if($total_data > 0){
            $i= $start + 1;
            while($fetch=mysqli_fetch_object($result)){
              
    
    
    
    
    
               
              $ab = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = $fetch->pid ");
              $abc = mysqli_fetch_object($ab);
              
           
    
    
                
                 $b =  $abc->pname;
    
    
            $c =$fetch->spname;
    
    
    
    
    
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
      

            $output .=  '</table>';



         

       // exit;
    header("Content-type: application/octet-stream");
    header("Content-Disposition: attachment; filename=Bill_Conversion_Project.xls");
    header("Pragma: no-cache");
    header("Expires: 0"); 
    echo $header."\n".$output;
    // echo $headers."\n".$outputs;
    // echo $headersd."\n".$outputsd;
}
?>