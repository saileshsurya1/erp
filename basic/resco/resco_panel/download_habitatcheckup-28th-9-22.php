<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
$p_id = $_GET['p_id'];
$sub_id = $_GET['sub_id'];
$filename = "sia_operator_habitat.csv";

$file = fopen($filename,"w");
$lineData = array("Slno.","Habitat","Unit","Assigned Date","Period Complete","Scedule Date","Complete","Pending");
 fputcsv($file,$lineData);
    if(isset($_GET['spname']) && isset($_GET['select_search'])) // For Search
                    {
                       $search = $_GET['select_search'];
                       if($search == 1)
                {
                  $spname = mysqli_real_escape_string($con,$_GET['spname']);
                   $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.*,w.unique_id as wunique FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND x.id='$p_id' AND y.id = '$sub_id' AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND z.unit LIKE '%$spname%' ORDER BY x.id ASC");
                 
                }
                else if($search == 2)
                {

                  $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.*,w.unique_id as wunique FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND x.id='$p_id' AND y.id = '$sub_id' AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND w.month_checkup='$spname' ORDER BY x.id ASC");
                }
                    }
   else{

                $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.*,w.unique_id as wunique FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.checkup_cleaning ='yes' AND x.id='$p_id' AND y.id = '$sub_id'  AND x.status='1' AND z.status = '1'AND y.status='1' ORDER BY x.id ASC");
              }
                    

        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND.";
        }
     
$i=1; 
while($fetch_prj =mysqli_fetch_object($result))
{
  $slno =  $i;
 $habitat = $fetch_prj->unit;
$unit = 1;
$accept_date = mysqli_query($con,"SELECT created_on FROM `resco_accept` WHERE unique_id = '$fetch_prj->unique' AND status='1'");
                             
                             $fetch_date = mysqli_fetch_object($accept_date);
                              if(mysqli_num_rows($accept_date)>0)
                               {
                               $last_date = $fetch_date->created_on; 
                             }
                             $assign_date =  $fetch_prj->month_checkup;
  
 $value_period = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$fetch_prj->xid' AND `subprj_id` = '$fetch_prj->yid'");
                              if(mysqli_num_rows($value_period)>0)
                              {
                               
                                $fetch_mode = mysqli_fetch_object($period);
                                $duration = $fetch_mode->main_time;
                              }
                              else
                              {

                                $period = mysqli_query($con,"SELECT * FROM resco_valuation_add WHERE `project_id`='$fetch_prj->xid' AND `subproject_id` = '$fetch_prj->yid'");
                               $mode_data= mysqli_query($con,"SELECT x.mode_cleaning FROM resco_assign_archive x,resco_prjdetails y WHERE x.unique_id = y.unique AND y.prj_id = $fetch_prj->xid AND y.subprj_id = $fetch_prj->yid AND y.unit ='$fetch_prj->unit'");
                             
                                if(mysqli_num_rows($period)>0)
                                {
                                  if(mysqli_num_rows($mode_data)>0)
                                  {
                                    
                                  $fetch_mode = mysqli_fetch_object($period);
                                  $duration = $fetch_mode->resco_per;
                                  //  while($data_mode = mysqli_fetch_object($mode_data))
                                  // {
                                  //     $arr_mode[]=$data_mode->mode_cleaning;

                                  //  }
                                    $cleaning_date = mysqli_query($con,"SELECT x.* FROM resco_assignment x,resco_prjdetails y WHERE x.unique_id = y.unique AND y.prj_id = '$fetch_prj->xid' AND y.subprj_id = '$fetch_prj->yid' AND y.unit = '$fetch_prj->unit'  ORDER BY x.id ASC LIMIT 1 ");
                               if(mysqli_num_rows($cleaning_date)>0)
                               {
                                  $fetch_cleaningmonth = mysqli_fetch_object($cleaning_date);
                                    $over_date = $fetch_cleaningmonth->mode_update_chkup;

                                     if($over_date != ' ')
                                    {
                                      $comp_date_cleaning = explode(" ", $over_date);
                                     //print_r($comp_date_cleaning);
                                      $weekdate = end($comp_date_cleaning);
                                    }
                                    else
                                    {
                                       $weekdate = $fetch_cleaningmonth->month_checkup;
                                       $comp_date_cleaning = array();
                                    }
                                    $mode = $fetch_cleaningmonth->mode_checkup;
                                                                 if(mysqli_num_rows($accept_date)>0)
                               
                               {
                                 if($last_date != '')
                        {
                         
                          $date = new DateTime($last_date);
                            $date->modify('+'.$duration.'Year');
                            $last_dur = $date->format('Y-m-d');
                           // $weekdate = $fetch_prj->initial_month;
                           $today_date = date('Y-m-d');
                         }
                       
                              
                               
  // echo $mode;
  // $i=1;
 
  // $weekdate = $up_data->cleaning_month;
    while ($weekdate <= $last_dur) {
       
   if( $mode == 'Daily')
    {
 
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+1day');
     $next_day = $weekdays->format('Y-m-d');
     $arr_date[]=$next_day;
 $weekdate = $next_day;
 // echo "1";
    }
    else if($mode == 'Weekly')
    {
      
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+7day');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
       $weekdate = $next_day;
       

    }
    else if($mode == 'fortnight')
    {
      
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+15day');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
       $weekdate = $next_day;
       

    }
    else if($mode == 'Monthly')
    {
$weekdays= new DateTime($weekdate);
      $weekdays->modify('+1month');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
      $weekdate = $next_day;
      
    }
    else if($mode == 'Quaterly')
    {
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+3month');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
       $weekdate = $next_day;
       
    }
    else if($mode == 'Half Yearly')
    {
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+6month');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
       $weekdate = $next_day;
       
    }
    else if($mode== 'Yearly')
    {
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+12month');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
       $weekdate = $next_day;
       // echo "6";
    }
    else{
     
      $weekdate = 0;
    }
$today_date = date('Y-m-d');


  

}


// 
foreach ($arr_date as $scedule_comp) 
{
    if( $scedule_comp < $today_date)
  {
    // ${"arr" . $mode} = $scedule_comp;
    $comp_date_cleaning[] = $scedule_comp; 


  }
   else if($scedule_comp >= $today_date)
  {

    $scedule_arr[] = $scedule_comp;

  }
}

 $total_period = count($comp_date_cleaning);
$current_scedule= end($comp_date_cleaning);
$complete_date = implode(" ",$comp_date_cleaning);

}

                                
                                }
                              }
                              }
                               else
                                {
                                  echo "<p style='color:red;'>Project Maintainance Completion Period is Not Added</p>";
                                }


                              }
                              $scedule_date = array_values($scedule_arr)[0];

                              $total= sizeof($comp_date_cleaning);
                              for($a=0; $a < $total; $a++)
                              {
                                $first_date = array_values($comp_date_cleaning)[$a];
                                 if(($a + 1) == $total)
                {
                    $next_date = $current_scedule;
                }
                else{
                $next_date = array_values($comp_date_cleaning)[$a+1];
            }

                              $completed = mysqli_query($con,"SELECT count(*) as `num` FROM `resco_checkup_followup` WHERE `follow_date` BETWEEN '$first_date' AND '$next_date'  AND status ='1' AND `unique_id` = '$fetch_prj->unique'");

                             $b =1;
                              if(mysqli_num_rows($completed)>0)
                              {
                                $total_complete = mysqli_fetch_object($completed);
                                echo $comp = $total_complete->num;
                              }
                              else
                              {
                              echo $comp = 0;
                            }
                             
                          }
                              
  $pending = $total_period - $comp;
                       
                       $lineData = array($slno,$habitat,$unit,$assign_date,$total_period,$scedule_date,$comp,$pending);

                     
                
                    
  
fputcsv($file,$lineData);
$i++;

}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
unlink($filename);
exit();
                                        
 


?>