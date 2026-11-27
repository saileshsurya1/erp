<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../conditionsformatrix.php'); ?>
<?php include_once('../functions.php'); ?>
<?php
$apprv_dt = date('Y-m-d H:i:s');
$sid = $_SESSION['ERP_SESS_ID'];

if (isset($_GET['aid']))
{
    $aid = $_GET['aid'];

    // Fetching last OD record for request no generation.
    $last_id_qry = mysqli_query($con, "SELECT `od_req_no` FROM `hr_outstation_duty` WHERE `od_status` = 'Approved' ORDER BY `od_req_no` DESC LIMIT 1");

    $count = mysqli_num_rows($last_id_qry);
    if ($count >= 1)
    {
        $get_last_id = mysqli_fetch_object($last_id_qry);
        $req_auto_id = $get_last_id->od_req_no + 1;
    }
    else
    {
        $req_auto_id = 1;
    }
    
    //  current OD's details.
      $ftchoddetail = mysqli_query($con,"SELECT `p_name`,`od_type`,`estimateouttime` FROM `hr_outstation_duty` WHERE `id` = '$aid'");
      $ftchoddetailrs = mysqli_fetch_object($ftchoddetail);
      $estdate = date('Y-m-d', strtotime($ftchoddetailrs->estimateouttime));
      $esttime = date('H:i:s', strtotime($ftchoddetailrs->estimateouttime));
      if($ftchoddetailrs->od_type != 'Outstation Duty' ){
            // Updating current OD's approval details
            $sql_update = mysqli_query($con, "UPDATE `hr_outstation_duty` SET `od_status` = 'Approved', `od_apprv_date` = '$apprv_dt', `od_apprv_by` = '$sid', `od_req_no` = '$req_auto_id' WHERE `id` = '$aid'");
        }else if($ftchoddetailrs->od_type == 'Outstation Duty' && $estdate < $apprv_dt){
            echo 'hi';exit;
                    // Checking whether location for the date is available or not
                    $chklocfrdt = mysqli_query($con, "SELECT loc_id FROM `hr_attendance_mstr` WHERE `mstr_emp_id` = '".$res_od_details->p_name."' AND `pdate` = '$oddate'");
                    $chklocfrdtrs = mysqli_fetch_object($chklocfrdt);
                    //Checking office in and out time...
                        $get_locationwise_ofcintime = mysqli_query($con, "SELECT in_time, out_time FROM hr_timing WHERE `office` = '".$chklocfrdtrs->loc_id."' AND `dated` < '$oddate' ORDER BY `dated` DESC LIMIT 1");
                        $res_locationwise_ofcintimers = mysqli_fetch_object($get_locationwise_ofcintime);
                        
                        $ointm = date('H:i:s', strtotime($res_locationwise_ofcintimers->in_time));
                        $oouttm = date('H:i:s', strtotime($res_locationwise_ofcintimers->out_time));
                        if($oouttm < $esttime){
                            $outtimests = 'Before';
                        }else{
                            $outtimests = 'After';
                        }
                        
            // Updating current OD's approval details
            $sql_update = mysqli_query($con, "UPDATE `hr_outstation_duty` SET `od_status` = 'Approved', `od_apprv_date` = '$apprv_dt', `od_apprv_by` = '$sid', `od_req_no` = '$req_auto_id',`outtime_status`='Approved',`outod_apprv_dt`='$apprv_dt',`outtime`='$ftchoddetailrs->estimateouttime',`ofc_outtime`='$outtimests' WHERE `id` = '$aid'");
        }else{echo 'hlo';exit;
            // Updating current OD's approval details
            $sql_update = mysqli_query($con, "UPDATE `hr_outstation_duty` SET `od_status` = 'Approved', `od_apprv_date` = '$apprv_dt', `od_apprv_by` = '$sid', `od_req_no` = '$req_auto_id' WHERE `id` = '$aid'");
        }
    
    if ($sql_update)
    {
        // Fetching same OD's details
        $get_od_details = mysqli_query($con, "SELECT DATE(`intime`) AS datee, TIME(`intime`) AS timee, `p_name`, `od_type`, `intime`, `estimateouttime` FROM `hr_outstation_duty` WHERE `id` = '$aid'");
        $res_od_details = mysqli_fetch_object($get_od_details);

        // Fetching all approved OD for the same date
        $get_od = mysqli_query($con, "SELECT TIME(`intime`) AS odintime, DATE(`intime`) AS odindate, `intime`, `estimateouttime`, `od_type`, `p_name` FROM `hr_outstation_duty` WHERE DATE(`intime`) = '" . $res_od_details->datee . "' AND `p_name` = '" . $res_od_details->p_name . "' AND `od_status` = 'Approved'");

        if (mysqli_num_rows($get_od) >= 1)
        {
            /* $get_all_ondutyod = mysqli_query($con, "SELECT TIME(`intime`) AS odintime, DATE(`intime`) AS odindate, `intime`, `estimateouttime`, `od_type`, `p_name` FROM `hr_outstation_duty` WHERE DATE(`intime`) = '".$res_od_details->datee."' AND `p_name` = '".$res_od_details->p_name."' AND `od_status` = 'Approved' ORDER BY TIME(`intime`) ASC LIMIT 1");
            echo "SELECT TIME(`intime`) AS odintime, DATE(`intime`) AS odindate, `intime`, `estimateouttime`, `od_type`, `p_name` FROM `hr_outstation_duty` WHERE DATE(`intime`) = '".$res_od_details->datee."' AND `p_name` = '".$res_od_details->p_name."' AND `od_status` = 'Approved' ORDER BY TIME(`intime`) ASC LIMIT 1";
            $res_all_ondutyod = mysqli_fetch_object($get_all_ondutyod);*/

            if ($res_od_details->od_type == 'Onduty' || $res_od_details->od_type == 'Offduty')
            {
                $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_in_time` = '" . $res_od_details->intime . "', `od_in_type` = '" . $res_od_details->od_type . "' WHERE `pdate` = '" . $res_od_details->datee . "' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_in_time` > '" . $res_od_details->intime . "' OR `od_in_time` ='0000-00-00 00:00:00')");
            }
            else
            {
                $outtime = $res_od_details->estimateouttime;
                $odouttimes = 'Outstation Duty';
                $outdate = date('Y-m-d', strtotime($outtime));
                $currentdt = date('Y-m-d');
                if ($outtime <= $currentdt)
                {
                    // Define the start and end dates
                    $start_date = new DateTime($res_od_details->datee);
                    $end_date = new DateTime($outdate);

                    // Create a DateInterval object for one day
                    $interval = new DateInterval('P1D');

                    // Create a DatePeriod object with the start date, interval, and end date
                    $date_period = new DatePeriod($start_date, $interval, $end_date->modify('+1 day'));

                    // Loop through the DatePeriod object to get all dates
                    foreach ($date_period as $date)
                    {
                        echo $oddate = $date->format('Y-m-d');
                        // Checking whether location for the date is available or not
                        $chklocfrdt = mysqli_query($con, "SELECT loc_id FROM `hr_attendance_mstr` WHERE `mstr_emp_id` = '" . $res_od_details->p_name . "' AND `pdate` = '$oddate'");
                        $chklocfrdtrs = mysqli_fetch_object($chklocfrdt);

                        if ($chklocfrdtrs && $chklocfrdtrs->loc_id != 0)
                        {
                            $get_locationwise_ofcintime = mysqli_query($con, "SELECT in_time, out_time FROM hr_timing WHERE `office` = '" . $chklocfrdtrs->loc_id . "' AND `dated` < '$oddate' ORDER BY `dated` DESC LIMIT 1");
                            $res_locationwise_ofcintimers = mysqli_fetch_object($get_locationwise_ofcintime);

                            $ointm = date('H:i:s', strtotime($res_locationwise_ofcintimers->in_time));
                            $oouttm = date('H:i:s', strtotime($res_locationwise_ofcintimers->out_time));

                            if ($oddate == $res_od_details->datee)
                            {
                                $odouttime = $oddate . ' ' . $oouttm;
                                $estdt = date('Y-m-d', strtotime($res_od_details->estimateouttime));
                                if ($oddate == $estdt)
                                {
                                    $odouttime = $res_od_details->estimateouttime;
                                }
                                $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_in_time` = '" . $res_od_details->intime . "', `od_in_type` = '" . $res_od_details->od_type . "' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_in_time` > '" . $res_od_details->intime . "' OR `od_in_time` ='0000-00-00 00:00:00')");
                                //echo "uUPDATE `hr_attendance_mstr` SET `od_in_time` = '".$res_od_details->intime."', `od_in_type` = '".$res_od_details->od_type."' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '".$res_od_details->p_name."' AND (`od_in_time` > '".$res_od_details->intime."' OR `od_in_time` ='0000-00-00 00:00:00')";
                                if ($odouttime > $res_od_details->intime)
                                {

                                    $update_outtime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_out_time` = '" . $odouttime . "', `od_out_type` = '" . $res_od_details->od_type . "' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_out_time` < '" . $odouttime . "' OR `od_out_time`='0000-00-00 00:00:00')");
                                    //echo "UPDATE `hr_attendance_mstr` SET `od_out_time` = '".$odouttime."', `od_out_type` = '".$res_od_details->od_type."' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '".$res_od_details->p_name."' AND (`od_out_time` < '".$odouttime."' OR `od_out_time`='0000-00-00 00:00:00')";
                                    
                                }

                            }
                            elseif ($oddate == $outdate)
                            {

                                $odintime = $oddate . ' ' . $ointm;
                                $update_outtime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_out_time` = '$outtime', `od_out_type` = '$odouttimes' WHERE `pdate` = '$outdate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_out_time` < '$outtime' OR `od_out_time`='0000-00-00 00:00:00')");

                                if ($odintime < $outtime)
                                {
                                    $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_in_time` = '$odintime', `od_in_type` = '$odouttimes' WHERE `pdate` = '$outdate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_in_time` > '" . $odintime . "' OR `od_in_time` ='0000-00-00 00:00:00') ");
                                    //echo "UPDATE `hr_attendance_mstr` SET `od_in_time` = '$odintime', `od_in_type` = '$odouttimes' WHERE `pdate` = '$outdate' AND `mstr_emp_id` = '".$res_od_details->p_name."' AND (`od_in_time` > '".$res_od_details->intime."' OR `od_in_time` ='0000-00-00 00:00:00') ";
                                    
                                }

                            }
                            else
                            {
                                $odintime = $oddate . ' ' . $ointm;
                                $odouttime = $oddate . ' ' . $oouttm;

                                $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_in_time` = '$odintime', `od_in_type` = '$odouttimes',`od_out_time` = '$odouttime', `od_out_type` = '$odouttimes' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_in_time` > '" . $res_od_details->intime . "' OR `od_in_time` ='0000-00-00 00:00:00')");
                                //echo "UPDATE `hr_attendance_mstr` SET `od_in_time` = '$odintime', `od_in_type` = '$odouttimes',`od_out_time` = '$odouttime', `od_out_type` = '$odouttimes' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '".$res_od_details->p_name."' AND (`od_in_time` > '".$res_od_details->intime."' OR `od_in_time` ='0000-00-00 00:00:00')";
                                
                            }
                        }
                    }
                }
                else
                {

                    // Define the start and end dates
                    $start_date = new DateTime($res_od_details->datee);
                    $end_date = new DateTime($outdate);

                    // Create a DateInterval object for one day
                    $interval = new DateInterval('P1D');

                    // Create a DatePeriod object with the start date, interval, and end date
                    $date_period = new DatePeriod($start_date, $interval, $end_date->modify('+1 day'));

                    // Loop through the DatePeriod object to get all dates
                    foreach ($date_period as $date)
                    {
                        echo $oddate = $date->format('Y-m-d');
                        // Checking whether location for the date is available or not
                        $chklocfrdt = mysqli_query($con, "SELECT loc_id FROM `hr_attendance_mstr` WHERE `mstr_emp_id` = '" . $res_od_details->p_name . "' AND `pdate` = '$oddate'");
                        $chklocfrdtrs = mysqli_fetch_object($chklocfrdt);

                        if ($chklocfrdtrs && $chklocfrdtrs->loc_id != 0)
                        {
                            $get_locationwise_ofcintime = mysqli_query($con, "SELECT in_time, out_time FROM hr_timing WHERE `office` = '" . $chklocfrdtrs->loc_id . "' AND `dated` < '$oddate' ORDER BY `dated` DESC LIMIT 1");
                            $res_locationwise_ofcintimers = mysqli_fetch_object($get_locationwise_ofcintime);

                            $ointm = date('H:i:s', strtotime($res_locationwise_ofcintimers->in_time));
                            $oouttm = date('H:i:s', strtotime($res_locationwise_ofcintimers->out_time));

                            if ($oddate == $res_od_details->datee && $oddate < $currentdt)
                            {
                                $odouttime = $oddate . ' ' . $oouttm;

                                $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_in_time` = '" . $res_od_details->intime . "', `od_in_type` = '" . $res_od_details->od_type . "' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_in_time` > '" . $res_od_details->intime . "' OR `od_in_time` ='0000-00-00 00:00:00')");
                                // echo "UPDATE `hr_attendance_mstr` SET `od_in_time` = '".$res_od_details->intime."', `od_in_type` = '".$res_od_details->od_type."' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '".$res_od_details->p_name."' AND (`od_in_time` > '".$res_od_details->intime."' OR `od_in_time` ='0000-00-00 00:00:00')";
                                $update_outtime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_out_time` = '" . $odouttime . "', `od_out_type` = '" . $res_od_details->od_type . "' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_out_time` < '" . $odouttime . "' OR `od_out_time`='0000-00-00 00:00:00')");
                                //echo "UPDATE `hr_attendance_mstr` SET `od_out_time` = '".$odouttime."', `od_out_type` = '".$res_od_details->od_type."' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '".$res_od_details->p_name."' AND (`od_out_time` < '".$odouttime."' OR `od_out_time`='0000-00-00 00:00:00')";
                                
                            }
                            elseif ($oddate < $currentdt && $oddate != $res_od_details->datee)
                            {

                                $odintime = $oddate . ' ' . $ointm;
                                $odouttime = $oddate . ' ' . $oouttm;
                                $update_outtime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_out_time` = '$odouttime', `od_out_type` = '$res_od_details->od_type' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_out_time` < '$odouttime' OR `od_out_time`='0000-00-00 00:00:00')");
                                //echo "UPDATE `hr_attendance_mstr` SET `od_out_time` = '$odouttime', `od_out_type` = '$res_od_details->od_type' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '".$res_od_details->p_name."' AND (`od_out_time` < '$odouttime' OR `od_out_time`='0000-00-00 00:00:00')";
                                

                                $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_in_time` = '$odintime', `od_in_type` = '$res_od_details->od_type' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_in_time` > '" . $res_od_details->intime . "' OR `od_in_time` ='0000-00-00 00:00:00') ");
                                //echo "UPDATE `hr_attendance_mstr` SET `od_in_time` = '$odintime', `od_in_type` = '$res_od_details->od_type' WHERE `pdate` = '$outdate' AND `mstr_emp_id` = '".$res_od_details->p_name."' AND (`od_in_time` > '".$res_od_details->intime."' OR `od_in_time` ='0000-00-00 00:00:00') ";
                                

                                
                            }
                            elseif ($oddate == $currentdt && $oddate != $res_od_details->datee)
                            {

                                $odintime = $oddate . ' ' . $ointm;

                                $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_in_time` = '$odintime', `od_in_type` = '$res_od_details->od_type' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_in_time` > '" . $odintime . "' OR `od_in_time` ='0000-00-00 00:00:00') ");
                                //echo "UPDATE `hr_attendance_mstr` SET `od_in_time` = '$odintime', `od_in_type` = '$odouttimes' WHERE `pdate` = '$outdate' AND `mstr_emp_id` = '".$res_od_details->p_name."' AND (`od_in_time` > '".$res_od_details->intime."' OR `od_in_time` ='0000-00-00 00:00:00') ";
                                

                                
                            }
                        }
                    }
                    $oddate = date('Y-m-d', strtotime($res_od_details->intime));
                    $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_in_time` = '" . $res_od_details->intime . "', `od_in_type` = '" . $res_od_details->od_type . "' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_in_time` > '" . $res_od_details->intime . "' OR `od_in_time` ='0000-00-00 00:00:00')");
                    // echo "UPDATE `hr_attendance_mstr` SET `od_in_time` = '".$res_od_details->intime."', `od_in_type` = '".$res_od_details->od_type."' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '".$res_od_details->p_name."' AND (`od_in_time` > '".$res_od_details->intime."' OR `od_in_time` ='0000-00-00 00:00:00')";
                    
                }
            }
        }
        else
        {
            if ($res_od_details->od_type == 'Onduty' || $res_od_details->od_type == 'Offduty')
            {
                $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_in_time` = '" . $res_od_details->intime . "', `od_in_type` = '" . $res_od_details->od_type . "' WHERE `pdate` = '" . $res_od_details->datee . "' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_in_time` > '" . $res_od_details->intime . "' OR `od_in_time` ='0000-00-00 00:00:00')");
                //echo "UPDATE `hr_attendance_mstr` SET `od_in_time` = '".$res_od_details->intime."', `od_in_type` = '".$res_od_details->od_type."' WHERE `pdate` = '".$res_od_details->datee."' AND `mstr_emp_id` = '".$res_od_details->p_name."'";
                
            }
            else
            {
                $outtime = $res_od_details->estimateouttime;
                $odouttimes = 'Outstation Duty';
                $outdate = date('Y-m-d', strtotime($outtime));

                $currentdt = date('Y-m-d');
                if ($outtime <= $currentdt)
                {
                    // Define the start and end dates
                    $start_date = new DateTime($res_od_details->datee);
                    $end_date = new DateTime($outdate);

                    // Create a DateInterval object for one day
                    $interval = new DateInterval('P1D');

                    // Create a DatePeriod object with the start date, interval, and end date
                    $date_period = new DatePeriod($start_date, $interval, $end_date->modify('+1 day'));

                    // Loop through the DatePeriod object to get all dates
                    foreach ($date_period as $date)
                    {
                        $oddate = $date->format('Y-m-d');
                        // Checking whether location for the date is available or not
                        $chklocfrdt = mysqli_query($con, "SELECT loc_id FROM `hr_attendance_mstr` WHERE `mstr_emp_id` = '" . $res_od_details->p_name . "' AND `pdate` = '$oddate'");
                        $chklocfrdtrs = mysqli_fetch_object($chklocfrdt);

                        if ($chklocfrdtrs && $chklocfrdtrs->loc_id != 0)
                        {
                            $get_locationwise_ofcintime = mysqli_query($con, "SELECT in_time, out_time FROM hr_timing WHERE `office` = '" . $chklocfrdtrs->loc_id . "' AND `dated` < '$oddate' ORDER BY `dated` DESC LIMIT 1");
                            $res_locationwise_ofcintimers = mysqli_fetch_object($get_locationwise_ofcintime);

                            $ointm = date('H:i:s', strtotime($res_locationwise_ofcintimers->in_time));
                            $oouttm = date('H:i:s', strtotime($res_locationwise_ofcintimers->out_time));

                            if ($oddate == $res_od_details->datee)
                            {
                                echo 'hi';
                                $odouttime = $oddate . ' ' . $oouttm;
                                if ($oddate == $outtime)
                                {
                                    $odouttime = $res_od_details->estimateouttime;
                                }
                                $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_in_time` = '" . $res_od_details->intime . "', `od_in_type` = '" . $res_od_details->od_type . "' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_in_time` > '" . $res_od_details->intime . "' OR `od_in_time` ='0000-00-00 00:00:00')");
                                if ($odouttime > $res_od_details->intime)
                                {
                                    $update_outtime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_out_time` = '" . $odouttime . "', `od_out_type` = '" . $res_od_details->od_type . "' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_out_time` < '" . $odouttime . "' OR `od_out_time`='0000-00-00 00:00:00')");
                                    //echo "UPDATE `hr_attendance_mstr` SET `od_out_time` = '".$odouttime."', `od_out_type` = '".$res_od_details->od_type."' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '".$res_od_details->p_name."'";
                                    
                                }
                            }
                            elseif ($oddate == $outdate)
                            {
                                echo hllo;
                                $odintime = $oddate . ' ' . $ointm;
                                $update_outtime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_out_time` = '$outtime', `od_out_type` = '$odouttimes' WHERE `pdate` = '$outdate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_out_time` < '$outtime' OR `od_out_time`='0000-00-00 00:00:00')");
                                //echo "UPDATE `hr_attendance_mstr` SET `od_out_time` = '$outtime', `od_out_type` = '$odouttimes' WHERE `pdate` = '$outdate' AND `mstr_emp_id` = '".$res_od_details->p_name."' AND `od_out_time` < '$outtime'";
                                if ($odintime < $outtime)
                                {
                                    $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_in_time` = '$odintime', `od_in_type` = '$odouttimes' WHERE `pdate` = '$outdate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_in_time` > '" . $res_od_details->intime . "' OR `od_in_time` ='0000-00-00 00:00:00') ");
                                }

                            }
                            else
                            {
                                echo 'kl';
                                $odintime = $oddate . ' ' . $ointm;
                                $odouttime = $oddate . ' ' . $oouttm;

                                $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_in_time` = '$odintime', `od_in_type` = '$odouttimes',`od_out_time` = '$odouttime', `od_out_type` = '$odouttimes' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_in_time` > '" . $res_od_details->intime . "' OR `od_in_time` ='0000-00-00 00:00:00')");
                            }
                        }
                    }
                }
                else
                {
                    $update_intime = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `od_in_time` = '" . $res_od_details->intime . "', `od_in_type` = '" . $res_od_details->od_type . "' WHERE `pdate` = '$oddate' AND `mstr_emp_id` = '" . $res_od_details->p_name . "' AND (`od_in_time` > '" . $res_od_details->intime . "' OR `od_in_time` ='0000-00-00 00:00:00')");
                }
            }
        }
        $msg = '1';
        
        //******************** */
        $get_date = date('Y-m', strtotime($res_od_details->datee));
        // $get_date = $res_od_details->datee;
        $empIds = $res_od_details->p_name;

        //include_once("https://erpsurya.co.in/basic/hr/attendance/attendance_replace_qry_noPrint.php?get_date=$get_date&empIds=$empIds");
        include_once $_SERVER['DOCUMENT_ROOT']."/basic/hr/attendance/attendance_replace_qry_noPrint.php";
        //******************** */
        

        echo '<script>window.location.href = "../pendingapprovals.php";</script>';
    }
}

if (isset($_GET['rid'])) // Update query for od reject

{
    $rid = $_GET['rid'];
    $sql_update1 = mysqli_query($con, "UPDATE `hr_outstation_duty` SET `od_status` ='Rejected',`od_apprv_date`='$apprv_dt',`od_apprv_by`='$sid' WHERE `id`='$rid'");
    if ($sql_update1)
    {
        $msg = '2';
?>
<script>window.location.href = "../pendingapprovals.php";</script>
<?php
    }
}

?>


<!DOCTYPE html>
<html>
<head>
<link href="../../css/startmin.css" rel="stylesheet">	
<!-- Custom CSS -->

<style>
.nav-tabs>li.active>a, .nav-tabs>li.active>a:focus, .nav-tabs>li.active>a:hover {
    color: #555;
    cursor: default;
    background-color: #f0ad4e;
    border: 1px solid #ddd;
    border-bottom-color: transparent;
}
.nav-tabs>li>a {
    margin-right: 2px;
    line-height: 1.42857143;
    border: 2px solid transparent;
    border-radius: 15px 15px 0 0;
}
</style>
<script>
          $(document).ready(function() { 
            //startclock ();
            $('#all_request_table').DataTable();
			$('#my_request_table').DataTable();
			$('#pending_request_table').DataTable();
			$('#all_cl_request_table').DataTable();
			$('#my_request_cl_table').DataTable();
			$('#pending_cl_tl_request_table').DataTable();
			$('#pending_cl_hr_request_table').DataTable();
          })
</script>

<!--sweet alert start-->
<script>
<?php
  if(isset($_GET['msg1'])){
  ?>
  
  $(document).ready(function(){
  swal({
	title: "Out of Office Duty Approval!",
	text: "Approved Successfully!",
	type: "success"
	}). then(function() {
	window. location = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php?>";
	});
	});

<?php } ?>
</script>
<script>
<?php
  if(isset($_GET['msg2'])){
  ?>
  
  $(document).ready(function(){
  swal({
	title: "Out of Office Duty Rejection!",
	text: "Rejected Successfully!",
	type: "success"
	}). then(function() {
	window. location = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php?>";
	});
	});

<?php } ?>
</script>
<script>
<?php
  if(isset($_GET['msg3'])){
  ?>
  
  $(document).ready(function(){
  swal({
	title: "Out of Office Duty Reapply!",
	text: "Reapplied Successfully!",
	type: "success"
	}). then(function() {
	window. location = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php?>";
	});
	});

<?php } ?>
</script>
<!--sweet alert end-->

</head>

<body>

					<div class="row">
					
					<div class="col-lg-12">
                       <div class="panel panel-default">
					        <div class="panel-heading">
                            </div>
                            <div class="panel-body" style="background-color:#ede3e3;">
							    <ul class="nav nav-tabs" style="margin:10px;">
							       <!---OD--->
									<?php 
									$sessionid = $_SESSION['ERP_SESS_ID'];
									if ($sessionid == '42' || $sessionid == '895') {
                                        $rpersonrod = 'r.reporting_person IN("1", "42","895")';
                                    } else {
                                        $rpersonrod = 'r.reporting_person = "' . $sessionid . '"';
                                    }
									$a = mysqli_query($con,"SELECT COUNT(*) as cnt FROM `hr_employee_service_register` r, `hr_outstation_duty` h, `mstr_emp` m, `hr_department` k, `hr_location` l WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND h.dept_id=k.id AND h.location_id=l.id AND date(h.intime) > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = h.p_name ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND $rpersonrod AND h.`od_status`='Pending'");
									$b = mysqli_fetch_object($a);
									$c = $b->cnt;
									if(isset($c) && $c != '0') {
									?>
									<li>
									<a href="#pendings" data-toggle="tab"><b>Pendings &nbsp;( <?php echo  $c ;?> )</b></a>
                                    </li>
									<?php } ?>
									<!---OD--->
							</ul>
	
								<div class="tab-content" style="margin:10px;">
    								<!--------------------------------------Pending Request panel --start----------------------------------------------------->
                                    <div class="tab-pane fade" id="pendings">
    								   <div class="table-responsive">
                                         <table class="table table-striped" id="pending_request_table">
                                           <thead> 
                                              <tr> 
    												<th>#</th>
    
    												<th>Creation Date</th>
    
    												<th>Name</th>
    
    												<th>Department</th>
    
    												<th>Location</th>
    												
    												<th>OD Type</th>
    												
    												<th>Authority to Meet</th>
    
    												<th>Status</th>
    												
                                                    <th>Operations</th> 
    
    											</tr> 
                                           </thead> 
                                      	   <tbody>
                								<?php 
                								$query = mysqli_query($con, "SELECT h.*, m.fullname, k.dept_name, l.lname FROM `hr_employee_service_register` r, `hr_outstation_duty` h, `mstr_emp` m, `hr_department` k, `hr_location` l WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND h.dept_id=k.id AND h.location_id=l.id AND date(h.intime) > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = h.p_name ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND $rpersonrod AND h.`od_status`='Pending'");
                							      $i=1;
                									while($fetch1=mysqli_fetch_object($query))
                										{ ?>
                										<tr> 
                
                												<td><?php echo $i; ?></td> 
                
                												<td><?php echo $fetch1->created_on;  ?></td>
                
                												<td><?php echo $fetch1->fullname;  ?></td> 
                                                            
                                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                                            
                                                                <td><?php echo $fetch1->lname;  ?></td> 
                                                            
                                                                <td><?php echo $fetch1->od_type;  ?></td> 
                
                												<td><?php echo $fetch1->auth_person;  ?></td>
                
                												<td><?php echo $fetch1->od_status; ?></td>
                
                												<td>
                												
                												<!--<a onclick="window.open('<?php echo SITE_URL; ?>/basic/approvals/hr/viewoutstation.php?id=<?php echo $fetch1->id; ?>&pgCheck=od1' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>-->
                                                                
                                                                     <a href="<?php echo SITE_URL; ?>/basic/approvals/hr/viewoutstation.php?id=<?php echo $fetch1->id; ?>&pgCheck=od1"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">VIEW</button></a>
                												
                												<!-- ****Approval Button*** -->
                
                												</td>
                                                                                              
                										</tr> 
                
                								<?php $i++; } ?>
                                        </tbody>
    									</table>
                                       </div><!-- /.table-responsive -->
    							    </div>
    							    <!--------------------------------------Pending Request panel --end------------------------------------------------------>
	                           </div>
							</div>	
                       </div>
                    </div>
					<!-- /#wrapper -->
                    <!-- Metis Menu Plugin JavaScript -->

					<script src="../../js/metisMenu.min.js"></script>
                    <!-- Custom Theme JavaScript -->
                    <script src="../../js/startmin.js"></script>
</body>
</html>