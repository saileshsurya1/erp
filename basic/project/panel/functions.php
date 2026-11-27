<?php 

function getCustomerName($con,$cusid)
  {
    $splyqr = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `id`='$cusid'");
    $fthst = mysqli_fetch_object($splyqr);
    return $fthst->companynm;
  }
  function getPurposeName($con,$pusid)
  {
    $splyqr = mysqli_query($con, "SELECT * FROM `api_purpose` WHERE `id`='$pusid'");
    $fthst = mysqli_fetch_object($splyqr);
    return $fthst->purpose;
  }
  function getEmployeeName($con,$empid)
  {
    $splyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empid'");
    $fthst = mysqli_fetch_object($splyqr);
    return $fthst->fullname;
  }

  // Employee email details fetch from service register

    function getEmailID($con,$empid)
  {
    $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$empid'");
    $res = mysqli_fetch_object($qry);
    $m_ref = $res->mstr_ref_id;
    if($m_ref == 0){
    $ftchmstrdata = mysqli_query($con,"SELECT y.mail_id FROM mstr_emp x, hr_employee_service_register y WHERE x.id=y.emp_name AND y.emp_name='$empid' ");
               
    } else {

    $ftchmstrdata = mysqli_query($con,"SELECT y.mail_id FROM mstr_emp x, hr_employee_service_register y WHERE x.mstr_ref_id=y.ref_id AND y.ref_id='$m_ref' ");
                                                       
    }
    $afmstrdata =mysqli_fetch_object($ftchmstrdata);
    return $afmstrdata->mail_id;
  }
  function convertToHoursMins($time, $format = '%02d:%02d') {
         /* if ($time < 1) {
              return;
          }*/
          $hours = floor($time / 60);
          $minutes = ($time % 60);
          return sprintf($format, $hours, $minutes);
      }
  function DateDiffInterval($sDate1, $sDate2, $sUnit='H') {
//subtract $sDate2-$sDate1 and return the difference in $sUnit (Days,Hours,Minutes,Seconds)
    $nInterval = strtotime($sDate2) - strtotime($sDate1);
    if ($sUnit=='D') { // days
        $nInterval = $nInterval/60/60/24;
    } else if ($sUnit=='H') { // hours
        $nInterval = $nInterval/60/60;
    } else if ($sUnit=='M') { // minutes
        $nInterval = $nInterval/60;
    } else if ($sUnit=='S') { // seconds
    }
    return round($nInterval,2);
} //DateDiffInterval

function getVisitNo($con,$status)
{
  $date=date('Y-m-d');
  if($status==4)
  {
$splyqr = mysqli_query($con, "SELECT * FROM `api_user_visit` WHERE `visit_status`='1' and `checkin_status`='0' and `start_date`='$date'");
    //$fthst = mysqli_fetch_object($splyqr);
    return mysqli_num_rows($splyqr);
  }
   else if($status==5){
    $splyqr = mysqli_query($con, "SELECT * FROM `api_user_visit` WHERE  `start_date`='$date'");
    //$fthst = mysqli_fetch_object($splyqr);
    return mysqli_num_rows($splyqr);
  }
  else{
    $splyqr = mysqli_query($con, "SELECT * FROM `api_user_visit` WHERE `visit_status`='$status' and `start_date`='$date'");
    //$fthst = mysqli_fetch_object($splyqr);
    return mysqli_num_rows($splyqr);
  }
   
}
function getTraveltime($con,$user_id,$date)
{
  $query_loctt="SELECT * FROM `api_user_location` WHERE `user_id`='$user_id' AND `date`='$date' AND  `status`='1' and time_taken>15 ";
  $result_loctt=mysqli_query($con , $query_loctt);
  $data_loctt = mysqli_fetch_assoc($result_loctt);
  $numchk=mysqli_num_rows($result_loctt);
   $query_loc3="SELECT * FROM `api_user_location` WHERE user_id='$user_id' and `date`='$date' and `status`='1'";
    $result_loc3=mysqli_query($con , $query_loc3);
    $numchktotal=mysqli_num_rows($result_loc3);
    $traveltime=0;
    $i++;
    while($data_loc3 = mysqli_fetch_array($result_loc3))
    {
      if($starttravel=='' and $data_loc3['time_taken']<15)
      {
      $starttravel=$data_loc3['created_on'];
      }
      if($data_loc3['time_taken']>15 )
      {
        $endtravel=$data_loc3['created_on'];
        if($starttravel!='' and $endtravel!='')
          {
            $traveltime += DateDiffInterval($starttravel,$endtravel, 'M');
            $starttravel='';
            $endtravel='';
          }
          $i++;
      }
       else if($i==1 and $j==1 and $numchk==0  and $starttravel!=''){
        $query_loctt="SELECT * FROM `api_user_location` WHERE `user_id`='$user_id' AND `date`='$date' AND  `status`='1' and time_taken<15 order by id desc LIMIT 1";
        $result_loctt=mysqli_query($con , $query_loctt);
        $data_loctt = mysqli_fetch_assoc($result_loctt);
        $endtravel=$data_loctt['created_on'];
        $traveltime+= DateDiffInterval($starttravel,$endtravel, 'M');
        $starttravel='';
        $endtravel='';
       }
      else if($starttravel!='' and $numchktotal-1==$j and $i>1)
          {
             $endtravel=$data_loc3['created_on'];
              $endlat=$data_loc3['latitude'];
              $endlong=$data_loc3['longitude'];
              $traveltime += DateDiffInterval($starttravel,$endtravel, 'M');
              $traveldistance += distance($startlat,$startlong,$endlat,$endlong,'k');
              $starttravel='';
              $endtravel='';
          }
       $j++;

    }
    return convertToHoursMins($traveltime, '%02d hr %02d min');
}
function getVisitNoDatewise($con,$status,$date,$user_id)
{
  if($status==4)
  {
$splyqr = mysqli_query($con, "SELECT * FROM `api_user_visit` WHERE `visit_status`='1' and `checkin_status`='0' and `start_date`='$date' and user_id='$user_id'");
    //$fthst = mysqli_fetch_object($splyqr);
    return mysqli_num_rows($splyqr);
  }
   else if($status==5){
    $splyqr = mysqli_query($con, "SELECT * FROM `api_user_visit` WHERE  `start_date`='$date' and user_id='$user_id'");
    //$fthst = mysqli_fetch_object($splyqr);
    return mysqli_num_rows($splyqr);
  }
  else{
    $splyqr = mysqli_query($con, "SELECT * FROM `api_user_visit` WHERE `visit_status`='$status' and `start_date`='$date' and user_id='$user_id'");
    //$fthst = mysqli_fetch_object($splyqr);
    return mysqli_num_rows($splyqr);
  }
   
}
function getAttendanceNo($con,$type)
{
  $date=date('Y-m-d');
  if($type==1)
  {
$splyqr = mysqli_query($con, "SELECT * FROM `api_user_punchin` v, mstr_emp e WHERE  v.`date`='$date' and e.id=v.user_id  ");
    //$fthst = mysqli_fetch_object($splyqr);
    return mysqli_num_rows($splyqr);
  }
  else if($type==2){
    $splyqr = mysqli_query($con, "SELECT * FROM `api_user_punchin` v, mstr_emp e,api_user_profile_details p WHERE  v.`date`='$date' and e.id=v.user_id and p.emp_id=e.id and p.`emp_type`='On-field'");
    //$fthst = mysqli_fetch_object($splyqr);
    return mysqli_num_rows($splyqr);
  }
  else if($type==3){
    $splyqr = mysqli_query($con, "SELECT * FROM `api_user_punchin` v, mstr_emp e,api_user_profile_details p WHERE  v.`date`='$date' and e.id=v.user_id and p.emp_id=e.id and p.`emp_type`='In-office'  ");
    //$fthst = mysqli_fetch_object($splyqr);
    return mysqli_num_rows($splyqr);
  }
   
}
function getEmployeeNo($con)
{
  $date=date('Y-m-d');
$splyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ");
    //$fthst = mysqli_fetch_object($splyqr);
    return mysqli_num_rows($splyqr);
  
   
}
//Distance claculate between two points
 function distance($latitudeFrom, $longitudeFrom,
                                    $latitudeTo,  $longitudeTo,$unit)
      {
           $long1 = deg2rad($longitudeFrom);
           $long2 = deg2rad($longitudeTo);
           $lat1 = deg2rad($latitudeFrom);
           $lat2 = deg2rad($latitudeTo);
             
           //Haversine Formula
           $dlong = $long2 - $long1;
           $dlati = $lat2 - $lat1;
             
           $val = pow(sin($dlati/2),2)+cos($lat1)*cos($lat2)*pow(sin($dlong/2),2);
             
           $res = 2 * asin(sqrt($val));
             
           $radius = 3958.756;
             
           $dist=($res*$radius);
           if ($unit == "k") {
                $dist = $dist * 1.609344;
            }
            if ($unit == "N") {
                $dist = $dist * 0.8684;
            }
            return round($dist,2);
      }
//Get total Travel distance
 function getTotalDistance($con,$user_id,$date)
    {
      $query_loctt="SELECT * FROM `api_user_location` WHERE `user_id`='$user_id' AND `date`='$date' AND  `status`='1' and time_taken>15 ";
      $result_loctt=mysqli_query($con , $query_loctt);
      $data_loctt = mysqli_fetch_assoc($result_loctt);
      $numchk=mysqli_num_rows($result_loctt);

       $query_loc3="SELECT * FROM `api_user_location` WHERE user_id='$user_id' and `date`='$date' and `status`='1'";
        $result_loc3=mysqli_query($con , $query_loc3);
        $numchktotal=mysqli_num_rows($result_loc3);
        $traveltime=0;
        $traveldistance=0;
        $i=1;
        $j=1;
        while($data_loc3 = mysqli_fetch_array($result_loc3))
        {
          if($starttravel=='' and $data_loc3['time_taken']<15)
          {
          $starttravel=$data_loc3['created_on'];
          $startlat=$data_loc3['latitude'];
          $startlong=$data_loc3['longitude'];
          }

          

          if($data_loc3['time_taken']>15 )
          {
            $endtravel=$data_loc3['created_on'];
            $endlat=$data_loc3['latitude'];
            $endlong=$data_loc3['longitude'];
            if($starttravel!='' and $endtravel!='')
              {
                $traveltime += DateDiffInterval($starttravel,$endtravel, 'M');
                $traveldistance += distance($startlat,$startlong,$endlat,$endlong,'k');

                $starttravel='';
                $endtravel='';
              }
              $i++;
          }
           else if($i==1 and $j==1 and $numchk==0  and $starttravel!=''){
            $query_loctt="SELECT * FROM `api_user_location` WHERE `user_id`='$user_id' AND `date`='$date' AND  `status`='1' and time_taken<15 order by id desc LIMIT 1";
            $result_loctt=mysqli_query($con , $query_loctt);
            $data_loctt = mysqli_fetch_assoc($result_loctt);
            $endtravel=$data_loctt['created_on'];
            $endlat=$data_loctt['latitude'];
            $endlong=$data_loctt['longitude'];

            $traveltime+= DateDiffInterval($starttravel,$endtravel, 'M');
            $traveldistance += distance($startlat,$startlong,$endlat,$endlong,'k');
            $starttravel='';
            $endtravel='';

           }
            else if($starttravel!='' and $numchktotal-1==$j and $i>1)
            {
               $endtravel=$data_loc3['created_on'];
                $endlat=$data_loc3['latitude'];
                $endlong=$data_loc3['longitude'];

                $traveltime += DateDiffInterval($starttravel,$endtravel, 'M');
                $traveldistance += distance($startlat,$startlong,$endlat,$endlong,'k');

                $starttravel='';
                $endtravel='';

            }

           $j++;

        }

        return round($traveldistance);
    }
//total Visit completed time
function TotalVisitcomplttime($con,$status,$date,$user_id)
{
  $totalvisittime=0;
  if($status==4)
  {
$splyqr = mysqli_query($con, "SELECT * FROM `api_user_visit` WHERE `visit_status`='1' and `checkin_status`='0' and `start_date`='$date' and user_id='$user_id'");
    //$fthst = mysqli_fetch_object($splyqr);
     while($fthst = mysqli_fetch_assoc($splyqr))
    {
      $startvisit=$fthst['checkin_time'];
      $endvisit=$fthst['checkout_time'];
      $totalvisittime+=DateDiffInterval($startvisit,$endvisit, 'M');
    }
  }
   else if($status==5){
    $splyqr = mysqli_query($con, "SELECT * FROM `api_user_visit` WHERE  `start_date`='$date' and user_id='$user_id'");
    //$fthst = mysqli_fetch_object($splyqr);
    while($fthst = mysqli_fetch_assoc($splyqr))
    {
      $startvisit=$fthst['checkin_time'];
      $endvisit=$fthst['checkout_time'];
      $totalvisittime+=DateDiffInterval($startvisit,$endvisit, 'M');
    }
  }
  else{
  $splyqr = mysqli_query($con, "SELECT * FROM `api_user_visit` WHERE `visit_status`='$status' and `start_date`='$date' and user_id='$user_id'");
    while($fthst = mysqli_fetch_assoc($splyqr))
    {
      $startvisit=$fthst['checkin_time'];
      $endvisit=$fthst['checkout_time'];
      $totalvisittime+=DateDiffInterval($startvisit,$endvisit, 'M');
    }
    
  }
  return convertToHoursMins($totalvisittime, '%02d hr %02d min');
   
}
//Get total distance using point to point method
 function getTotalDistancePointwise($con,$user_id,$date)
    {
       $query_loc3="SELECT * FROM `api_user_location` WHERE user_id='$user_id' and `date`='$date' and `status`='1'";
        $result_loc3=mysqli_query($con , $query_loc3);
        $numchktotal=mysqli_num_rows($result_loc3);
        $traveldistance=0;
        $data=array();
        while($data_loc3 = mysqli_fetch_assoc($result_loc3))
        {
          
          array_push($data,$data_loc3);

        }
        //print_r($data);exit();
        for($i=0;$i<$numchktotal;$i++)
        {
        if($i!=$numchktotal-1){
          $startlat=$data[$i]['latitude'];
          $startlong=$data[$i]['longitude'];
          $endlat=$data[$i+1]['latitude'];
          $endlong=$data[$i+1]['longitude'];
          if($endlat!='' and $endlong!='')
            {
          $traveldistance += distance($startlat,$startlong,$endlat,$endlong,'k');
            }
        }
          //echo $traveldistance.'<br/>'; 

        }

        return round($traveldistance);
    }
    function travelDistance($data,$numchktotal)
    {
      $traveldistance=0;
      for($i=0;$i<$numchktotal;$i++)
        {
        if($i!=$numchktotal-1){
          $startlat=$data[$i]['latitude'];
          $startlong=$data[$i]['longitude'];
          $endlat=$data[$i+1]['latitude'];
          $endlong=$data[$i+1]['longitude'];
          if($endlat!='' and $endlong!='')
            {
          $traveldistance += distance($startlat,$startlong,$endlat,$endlong,'k');
            }
        }
          //echo $traveldistance.'<br/>'; 

        }

        return round($traveldistance,2);
    }
 ?>