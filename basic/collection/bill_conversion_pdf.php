<?php 


require_once("../config.php"); 
require_once("../mpdf/mpdf/mpdf.php"); 
//print_r($_GET); exit;

$action = $_REQUEST['action'];
//== beneficiary account list filter
if($action == "billconversionpdf"){
  //print_r($_GET); exit;

  $where_con = '';
  //===
  // $maintable = "fin_beneficiary_accuntdtls";
  // $histrytable = "fin_beneficiary_accunt_apvl";
  // $mainstatus = "apvl_status"; //= main table
  // $mainstage = "stage_no"; //= main table
  // $maincreated_by = "created_by";
  //===
  // if($prj_id!=""){
  //   $wherecon .="AND x.id='$prj_id'";
  // }else{
  //   $wherecon .="";
  // }
  // if($subprj_id!=""){
  //   $wherecon .="AND y.id='$subprj_id'";
  // }else{
  //   $wherecon .="";
  // }
  

  //print_r($arr_mainid);
  $mpdf = $mpdf = new mPDF('c',    // mode - default ''
     '',    // format - A4, for example, default ''
     0,     // font size - default 0
     '',    // default font family
     15,    // margin_left
     15,    // margin right
     16,    // margin top
     16,    // margin bottom
     9,     // margin header
     9,     // margin footer
     'P');  // L - landscape, P - portrait

    $mpdf->setFooter('{PAGENO}');    
     ob_start();  
  ?>
  <style>
    *{
      margin: 0 !important;
      box-sizing: border-box;
      font-family: sans-serif;
    }
    table {
      font-size: 10px !important;
      font-family: sans-serif;
      vertical-align: top;
      border-collapse: collapse;
      text-align: left;
      width: 100%;
      border: 1px solid #000;
    }
    .bor-0{
      border: unset !important;
    }
    th ,td{
      border: 1px solid #000 ;
      text-align: left;
      padding: 5px;
    }
    .wid-50{width: 50%;}
    .text_center{text-align: center;}
    .border-bottom-2 {
      border-bottom: 1px solid #cbcbcb !important;
    }
    .bg-gray{
      background-color: #ccc !important;
    }
    .mb-1 {
      margin-bottom: 0.25rem!important;
    }
    .border-bottom-0 {
      border-bottom: 0!important;
    }
  </style> 
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <table class="mb-1">
      <tr class="success border_round border-bottom-2">
        <td class="bor-0 wid-50">
          <h3><center>Bill Conversion - Project</center></h3>
        </td>
      </tr>
    </table>
    <table class="mb-1">
      <tr class="success border_round border-bottom-2">
      <th  rowspan="2" >Sl No.</th>    
			<th  rowspan="2" >PROJECT</th>
			<th  rowspan="2" >SUBPROJECT</th>
      <td colspan="3" style="text-align: center;"><b>TOTAL QTY</b></th>
			<td colspan="3" style="text-align: center;"><b>CONVERSION TOTAL</b></th>
			<td colspan="3" style="text-align: center;"><b>BILL COMPLETED</b></th>
			<td colspan="3" style="text-align: center;"><b>BILL PENDING</b></th>
      <th rowspan="2"><b>Last Bill Date</b></th>
		</tr> 
		<tr>
      <th >WORK</th>
			<th >SUPPLY</th>
			<th >TRIAL RUN</th>
			<th >WORK</th>
			<th >SUPPLY</th>
			<th >TRIAL RUN</th>
			<th >WORK</th>
			<th >SUPPLY</th>
			<th >TRIAL RUN</th>
			<th >WORK</th>
			<th >SUPPLY</th>
			<th >TRIAL RUN</th>
		
      </tr>
      <?php






  
      // $result = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `client_name` ASC limit $start,$limit"); // Original one
            




 
    //   $test = "SELECT x.*,y.`pname`,z.`spname` FROM `prj_valuation` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status` = '1' $cond $wherecon ORDER BY x.`id` DESC";
  
     
        $test = "SELECT * FROM prj_subproject WHERE status='1' ORDER BY `id` DESC";
    


      $result = mysqli_query($con,$test); // Modified later
  
  
  
      // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");
  
      // $fetchp=mysqli_fetch_object($resultp);
  
      
  
  
                                            
                                                                
                                            
  $total_results = mysqli_num_rows($result);

// $test = "SELECT x.*,x.id as xid,y.*,y.id as yid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='RESCO' AND x.status = '1' AND y.status = '1' $wherecon";







if($total_results > 0){
    $i= 1;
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

?>
        <tr>
            <td><?php echo $i ?></td>
            <td><?php echo $b ?></td>
            <td><?php echo $c ?></td>
            

            <td><?php echo $total_vlg_work_qty ?></td>
            <td><?php echo $total_vlg_sply_qty ?></td>
            <td><?php echo $trial_qty ?></td>
            
            <td><?php echo $d ?></td>
            <td><?php echo $e ?></td>
            <td><?php echo $f ?></td>
            <td><?php echo $g ?></td>
            <td><?php echo $h ?></td>
            <td><?php echo $j ?></td>
            <td><?php echo $k ?></td>
            <td><?php echo $l ?></td>
            <td><?php echo $m ?></td>
            <td><?php echo $last_bill_date ?></td>
            
            </tr>;
     <?php 
      
        $i++;
    
    }  
}
else{
        echo'<tr><td colspan="11" class="text_center">No Record Found</td></tr>';
      }
      ?>
    </table>
    
  </div>
  <?php
  $content = ob_get_contents();
  ob_end_clean();
  $mpdf->WriteHTML($content);

  //save the file put which location you need folder/filname
  $mpdf->Output("Bill_Conversion_Project".date("Y-m-d").".pdf", 'D');

  //out put in browser below output function
  //$mpdf->Output();
  exit;
}

?>


