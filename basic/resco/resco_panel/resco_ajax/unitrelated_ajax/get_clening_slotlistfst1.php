<?php
  require_once('../../../../auth.php');
  require_once('../../../../config.php'); 
?>
<?php
if(isset($_POST['p_id']))
{
  $p_id = $_POST['p_id'];
  $s_id = $_POST['s_id'];
  $duratn = $_POST['duratn'];
  $weekdate = $_POST['manualy_dt'];
  $data = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$p_id' AND `subprj_id` = '$s_id'");
  //echo "SELECT * FROM prj_valuation WHERE `project_id`='$p_id' AND `subprj_id` = '$s_id'";
  $alt_data = mysqli_query($con,"SELECT * FROM resco_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id' AND apvl_status='1' AND status='1' ");

  if(mysqli_num_rows($data)>0)
  {
  	$fetch_details = mysqli_fetch_object($data);

  }
  else
  {
    if(mysqli_num_rows($alt_data)>0)
  	{
  		$fetch_details = mysqli_fetch_object($alt_data);
  		$last_date = $fetch_details->completion_date;
  		$duration = $fetch_details->resco_per;
  		$final_date = new DateTime($last_date);
      $final_date->modify('+'.$duration.'Year');
      $last_dur = $final_date->format('Y-m-d');

      //while ($weekdate <= $last_dur) 
      //{
        if( $duratn !='')
        {
          // $in_date1 = $weekdate;
          // $in_num = $duratn;
          // $in_date2 = date('Y-m-d', strtotime($in_date1. ' +'.$in_num.' days'));

          // // Function to get all the dates in given range
          // function getDatesFromRange($start, $end, $format = 'Y-m-d') 
          // {
                
          //    // Declare an empty array
          //    $array = array();
                
          //    // Variable that store the date interval
          //    // of period 1 day
          //    $interval = new DateInterval('P1D');
            
          //    $realEnd = new DateTime($end);
          //    $realEnd->add($interval);
            
          //    $period = new DatePeriod(new DateTime($start), $interval, $realEnd);
            
          //    // Use loop to store date into array
          //   foreach($period as $date) {  
          //     //$array[]= $date->format("l Y-m-d "); 
          //     $array[]= $date->format("l Y-m-d ");
          //   }
            
          //   // Return the array elements
          //   return $array;
          // }
            
          // // Function call with passing the start date and end date
          // $Date = getDatesFromRange($in_date1, $in_date2);
            
          // // echo "<pre>";
          // // print_r($Date);
          // //foreach ($Date as $key => $value)
          // foreach ($Date as $value)  
          // {
          //   if (strpos($value, 'Sunday') !== false) {
          //     continue;
          //   }
          //   else
          //   {
          //     //echo $value."<br>";
          //     $next_day = date("d-m-Y", strtotime($value));
          //     $arr_date[] = $next_day;
          //     $weekdate = $next_day;
          //   }
          // }

          //////////////////////////////////////////
           $startDate = $weekdate;

           $endDate = $last_dur;

          $diff = date_diff(date_create($startDate),date_create($endDate));
          $s = $diff->format("%R%a");

          //exit;
          for(; $s > 0;){
            
            $startDate =  date('Y-m-d', strtotime($startDate. ' +'.$duratn.' days'));
            $dayName =date("l", strtotime($startDate));
           
            if( $dayName!= "Sunday"){
              //echo $startDate;
              //echo $dayName; 
              //echo '<br>';
              $arr_date[]=$startDate;
              $weekdate = $startDate;
            }

            $diff = date_diff(date_create($startDate),date_create($endDate));
            $s = $diff->format("%R%a");
          }
          // $arr_date[] = end($next_day);
          // $weekdate = end($next_day);
          // $weekdays= new DateTime($weekdate);
          // $weekdays->modify('+1day');
          // $next_day = $weekdays->format('Y-m-d');
          // $arr_date[]=$next_day;
          // $weekdate = $next_day;
          //echo "1";
        }
        else{
          $weekdate = 0;
        }
      //}
      // $last_comp = implode(" ",$comp_date);
      // print_r($arr_date);
    }
    else
    {
      echo "The Timepiod is not given";
    }
  }
  if(mysqli_num_rows($alt_data)>0)
  { ?>
    <label>CHECK Your Sceduled Dates:</label>
    <p style="border-style: double; overflow-y : scroll;height: 100px;">
    	<?php
    	$today_date = date('Y-m-d');

    	foreach($arr_date as $each_date)
      {
      	 if($each_date >= $today_date)
        {
        	echo "<font color=green>".$each_date."</font></br>";


        }
        else if($each_date < $today_date)
        {
          echo "<font color=red>".$each_date."</font></br>";
          $last_comp[] = $each_date; 
        }

      }
      if(!empty($last_comp))
      {
       $last_comp_clean = implode(" ",$last_comp);
      }
      else
      {
        $last_comp_clean = '';
      }
      $d = 1;
  	  ?>
    </p>
  <?php
  }
  ?>
  <input type="hidden" name="comp_date_initial_mnth" id="comp_date_initial_mnth" value="<?php  if(isset($last_comp_clean)){echo $last_comp_clean;}else echo ' '; ?>">

<?php 
}  
?>
