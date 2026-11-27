<?php require_once('../config.php');
//Fetch all open outstation od.............

$ftchosod = mysqli_query($con,"SELECT * FROM `hr_outstation_duty` WHERE `od_type`='Outstation Duty' AND `outtime`='0000-00-00 00:00:00' AND `od_status`='Approved' ");
//echo "SELECT * FROM `hr_outstation_duty` WHERE `od_type`='Outstation Duty' AND `outtime`='0000-00-00 00:00:00' AND `od_status`='Approved'";

while($ftchosodrs = mysqli_fetch_object($ftchosod)) {
    $rwid               = $ftchosodrs->id;
    $intime             = $ftchosodrs->intime;
    $estimateouttime    = $ftchosodrs->estimateouttime;
    $estout             = date('Y-m-d', strtotime($estimateouttime));
    $outdatec           = date('Y-m-d', strtotime('+1 day', strtotime($estout)));

    //Office timing....
    $ftchofctime        = mysqli_query($con,"SELECT outtime FROM hr_timing WHERE office='$ftchosodrs->location_id' AND dated < '$estout' ORDER BY dated DESC LIMIT 1");
    $ftchofctimers      = mysqli_fetch_object($ftchofctime);
    $esttime            = date('H:s:i', strtotime($estimateouttime));
    $oouttime           = date('H:s:i', strtotime($ftchofctimers->outtime));

    if($esttime < $oouttime) {
        $ofc_outtime    = 'Before';
    } else {
        $ofc_outtime    = 'After';
    }
    //Duration Calculation.
    $outtmr             = new DateTime($estimateouttime);
    $intmr              = new DateTime($intime);
    $duration           = $intmr ->diff($outtmr);
    echo $durationr     = $duration ->format('%d')." days ".$duration ->format('%h')." hrs ".$duration->format('%i')." min";
    
    $cdate              = date('Y-m-d');
    if($estout < $cdate) {
        $updtodout = mysqli_query($con,"UPDATE `hr_outstation_duty` SET `outtime`='$estimateouttime',`outtime_status`='Approved',`ofc_outtime`='$ofc_outtime', `outod_apprv_dt`='$cdate', `duration`='$durationr' WHERE `id`='$rwid' ");
    } else {
        echo 'Hello';
    }
}
?>