<?php
  require_once('../../../../auth.php');
  require_once('../../../../config.php'); 
  error_reporting(0);
?>
<?php
if(isset($_POST['p_id']))
{
  $p_id = $_POST['p_id'];
  $s_id = $_POST['s_id'];
  $mode = $_POST['mode'];
  $duratn = $_POST['duratn'];
  $over_date = $_POST['over'];
  $comp_date = explode(" ", $over_date);
  //print_r($comp_date);
  $weekdate = end($comp_date);

  $data = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$p_id' AND `subprj_id` = '$s_id'");
  $arr_date = array();
  if(mysqli_num_rows($data)>0)
  {
    $fetch_details = mysqli_fetch_object($data);

  }
  else{
    $alt_data = mysqli_query($con,"SELECT * FROM resco_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'");
    //$mode_data= mysqli_query($con,"SELECT * FROM resco_valuation_update WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id' ORDER BY `id` DESC LIMIT 1");
    if(mysqli_num_rows($alt_data)>0)
    {
      $fetch_details = mysqli_fetch_object($alt_data);
      //$data_mode = mysqli_fetch_object($mode_data);
      $last_date = $fetch_details->completion_date;
      $duration = $fetch_details->resco_per;
      $final_date = new DateTime($last_date);
      $final_date->modify('+'.$duration.'Year');
      $last_dur = $final_date->format('Y-m-d');

      // while ($weekdate <= $last_dur) {
      //   if( $mode == 'Daily')
      //   {
 
      //     $weekdays= new DateTime($weekdate);
      //     $weekdays->modify('+1day');
      //     $next_day = $weekdays->format('Y-m-d');
      //     $arr_date[]=$next_day;
      //     $weekdate = $next_day;
      //     //echo "1";
      //   }
      //   else if($mode == 'Weekly')
      //   {
      //     $weekdays= new DateTime($weekdate);
      //     $weekdays->modify('+7day');
      //     $next_day = $weekdays->format('Y-m-d');
      //     $arr_date[]=$next_day;
      //     $weekdate = $next_day;
      //     //echo "2";
      //   }
      //   else if($mode == 'fortnight')
      //   {
      //     $weekdays= new DateTime($weekdate);
      //     $weekdays->modify('+15day');
      //     $next_day = $weekdays->format('Y-m-d');
      //     $arr_date[]=$next_day;
      //     $weekdate = $next_day;
      //     //echo "2";
      //   }
      //   else if($mode == 'Monthly')
      //   {
      //     $weekdays= new DateTime($weekdate);
      //     $weekdays->modify('+1month');
      //     $next_day = $weekdays->format('Y-m-d');
      //     $arr_date[]=$next_day;
      //     $weekdate = $next_day;
      //     //echo "3";
      //   }
      //   else if($mode == 'Quaterly')
      //   {
      //     $weekdays= new DateTime($weekdate);
      //     $weekdays->modify('+3month');
      //     $next_day = $weekdays->format('Y-m-d');
      //     $arr_date[]=$next_day;
      //     $weekdate = $next_day;
      //     //echo "4";
      //   }
      //   else if($mode == 'Half Yearly')
      //   {
      //     $weekdays= new DateTime($weekdate);
      //     $weekdays->modify('+6month');
      //     $next_day = $weekdays->format('Y-m-d');
      //     $arr_date[]=$next_day;
      //     $weekdate = $next_day;
      //     //echo "5";
      //   }
      //   else if($mode == 'Yearly')
      //   {
      //     $weekdays= new DateTime($weekdate);
      //     $weekdays->modify('+12month');
      //     $next_day = $weekdays->format('Y-m-d');
      //     $arr_date[]=$next_day;
      //     $weekdate = $next_day;
      //     //echo "6";
      //   }
      //   else{
      //     $weekdate = 0;
      //   }
      // }
      ////////////////////////////////////////////////////
      //print_r($arr_date);
      if( $duratn !='')
      {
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
    }
  }
  ?>
  <label>CHECK Your Sceduled Dates:</label>
  <p style="border-style: double; overflow-y : scroll;height: 100px;">
    <?php
    $today_date = date('Y-m-d');
    foreach($comp_date as $comp_dates)
    {
      echo "<font color=red>".$comp_dates."</font></br>";
    }
    if(!empty($arr_date))
    {
      foreach($arr_date as $upcome_date)
      {
        if($upcome_date >= $today_date)
        {
          echo "<font color=green>".$upcome_date."</font></br>";
        }
        else if($upcome_date < $today_date)
        {
          echo "<font color=red>".$upcome_date."</font></br>";
        }
      }
    }
    ?>
  </p>
  <input type="hidden" name="comp_date" id="comp_date" value="<?php echo $over_date; ?>">
  <!-- <input type="hidden" name="comp_date_initial_mnth" id="comp_date_initial_mnth" value="<?php //echo $over_date; ?>"> -->
<?php
}
?>