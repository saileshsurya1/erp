<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>
<?php
if(isset($_GET['approveid']))
{
    //echo $_GET['approveid'];
    //echo 'hi';
    $approve_id = $_GET['approveid'];
    $act_prsn = $_SESSION['ERP_SESS_ID'];
    $act_time = date('Y-m-d H:i:s');
    $act_date = date('Y-m-d');
    //Fetching resignation details.
    $fetchresig = mysqli_query($con,"SELECT * FROM fin_fnf WHERE id='$approve_id'");
    $fetchresigrs = mysqli_fetch_object($fetchresig);
    $regndt = $fetchresigrs->regndt;
    $lastdt = $fetchresigrs->lastdt;
    $mstr_id = $fetchresigrs->emp;
    
    
    $sql_updateap = mysqli_query($con,"UPDATE hr_fin_fnf_appr SET appr_status ='1', act_prsn='$act_prsn', act_time='$act_time' WHERE fin_fnf_id='$approve_id'");
    
    if($sql_updateap){
   echo 'hi';
    //Updating resignation date in service register...
        
        $empdtl = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$mstr_id'");
        $res = mysqli_fetch_object($empdtl);
        $m_ref = $res->mstr_ref_id;
        if($m_ref == 0){
			
            $ftchempdtl = mysqli_query($con,"UPDATE hr_employee_service_register SET addnl_resignation_dt='$regndt' WHERE emp_name='$mstr_id'");
            echo mysqli_error($con);
                                                           
                       
              } 
        else {
          
            $ftchempdtl = mysqli_query($con,"UPDATE hr_employee_service_register SET addnl_resignation_dt='$regndt' WHERE ref_id='$m_ref'");
            echo mysqli_error($con);
                                                               
               }
        
        
        
    //Condition for updating closing status.
   
      if($regndt == $lastdt && $lastdt <= $act_date )
      {
         $closing_status = '0'; 
      }
      else if($regndt > $lastdt)
      {
         $closing_status = '0'; 
      }
      else if($act_date > $lastdt)
      {
         $closing_status = '0'; 
      }
      else{
          $closing_status = '1'; 
      }
    
    $update = mysqli_query($con,"UPDATE fin_fnf SET closing_status='$closing_status' WHERE id = '$approve_id'");
    
    //Condition for updating active and inactive status in mstr_emp.
    if(($regndt == $lastdt && $lastdt <= $act_time) || $regndt > $lastdt || $act_time > $lastdt)
        {
           $blklgin = mysqli_query($con,"UPDATE mstr_emp SET status='0' WHERE id = '$mstr_id'");
        echo mysqli_error($con);
        
        
         //Update last working day in service register....
    if($blklgin)
    {
        $empdtl = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$mstr_id'");
        $res = mysqli_fetch_object($empdtl);
        $m_ref = $res->mstr_ref_id;
        if($m_ref == 0){
			
            $ftchempdtl = mysqli_query($con,"UPDATE hr_employee_service_register SET addnl_lst_wrking_dt='$lastdt' WHERE emp_name='$mstr_id'");
               echo mysqli_error($con);                                            
                       
              } 
        else {
          
            $ftchempdtl = mysqli_query($con,"UPDATE hr_employee_service_register SET addnl_lst_wrking_dt='$lastdt' WHERE ref_id='$m_ref'");
            echo mysqli_error($con);
                                                               
               }

    }
        
        
        
        }
    }
    
   
//}
}
?>
