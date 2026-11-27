<?php
  require_once('../../../../auth.php');
  require_once('../../../../config.php'); 
?>
<?php
if(isset($_POST['p_id']))
{
  $p_id = $_POST['p_id'];
  $s_id = $_POST['s_id'];
  $mode = $_POST['mode'];
  $weekdate = $_POST['date'];
  $data = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$p_id' AND `subprj_id` = '$s_id'");
  // echo "SELECT * FROM prj_valuation WHERE `project_id`='$p_id' AND `subprj_id` = '$s_id'";
  $alt_data = mysqli_query($con,"SELECT * FROM resco_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id' AND apvl_status='1' AND status='1' ");
  if(mysqli_num_rows($data)>0)
  {
  	$fetch_details = mysqli_fetch_object($data);

  }
  else{
    if(mysqli_num_rows($alt_data)>0)
  	{
  		$fetch_details = mysqli_fetch_object($alt_data);
  		// $data_mode = mysqli_fetch_object($mode_data);
  		$last_date = $fetch_details->completion_date;
  		$duration = $fetch_details->resco_per;
  		$final_date = new DateTime($last_date);
      $final_date->modify('+'.$duration.'Year');
      $last_dur = $final_date->format('Y-m-d');
      while ($weekdate <= $last_dur)
      {
        if( $mode == 'Daily')
        {
     
          $weekdays= new DateTime($weekdate);
          $weekdays->modify('+1day');
          $next_day = $weekdays->format('Y-m-d');
          $arr_date[]=$next_day;
          $weekdate = $next_day;
          //echo "1";
        }
        else if($mode == 'Weekly')
        {
          
          $weekdays= new DateTime($weekdate);
          $weekdays->modify('+7day');
          $next_day = $weekdays->format('Y-m-d');
          $arr_date[]=$next_day;
          $weekdate = $next_day;
          //echo "2";
        }
        else if($mode == 'fortnight')
        {
          
          $weekdays= new DateTime($weekdate);
          $weekdays->modify('+15day');
          $next_day = $weekdays->format('Y-m-d');
          $arr_date[]=$next_day;
          $weekdate = $next_day;
          //echo "2";
        }
        else if($mode == 'Monthly')
        {
          $weekdays= new DateTime($weekdate);
          $weekdays->modify('+1month');
          $next_day = $weekdays->format('Y-m-d');
          $arr_date[]=$next_day;
          $weekdate = $next_day;
          //echo "3";
        }
        else if($mode == 'Quaterly')
        {
          $weekdays= new DateTime($weekdate);
          $weekdays->modify('+3month');
          $next_day = $weekdays->format('Y-m-d');
          $arr_date[]=$next_day;
          $weekdate = $next_day;
          //echo "4";
        }
        else if($mode == 'Half Yearly')
        {
          $weekdays= new DateTime($weekdate);
          $weekdays->modify('+6month');
          $next_day = $weekdays->format('Y-m-d');
          $arr_date[]=$next_day;
          $weekdate = $next_day;
          //echo "5";
        }
        else if($mode == 'Yearly')
        {
          $weekdays= new DateTime($weekdate);
          $weekdays->modify('+12month');
          $next_day = $weekdays->format('Y-m-d');
          $arr_date[]=$next_day;
          $weekdate = $next_day;
          //echo "6";
        }
        else{
          $weekdate = 0;
        }
      }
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
          $comp_date_chk[] = $each_date;
        }
      }
      if(!empty($comp_date_chk))
      {
        $last_comp_chk = implode(" ",$comp_date_chk);
      }
      else
      {
        $last_comp_chk = '';
      }
      ?>
    </p>
  <?php
  }
  ?>
  <input type="hidden" name="comp_date_chkup" id="comp_date_chkup" value="<?php if(isset($last_comp_chk)){ echo $last_comp_chk;}else{ echo " ";} ?>">
  <?php
  unset($arr_date);
}
?>