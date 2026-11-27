<?php 
        function Mydetails($emp_id,$con)
   {
   //fetching data for basic details.........        
   //$emp_id=$_SESSION['ERP_SESS_ID'];

   $qry2 = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$emp_id'");

   $res2 = mysqli_fetch_object($qry2);
   $m_ref2 = $res2->mstr_ref_id;
   if($m_ref2 == 0){

   $ftchmstrdata2 = mysqli_query($con,"SELECT x.id, x.fullname,y.date_of_joining, y.position,z.dept_name, k.lname, k.loc_type, y.addnl_lst_wrking_dt FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$emp_id'");


   } else {

   $ftchmstrdata2 = mysqli_query($con,"SELECT x.id, x.fullname, y.date_of_joining,  y.position,z.dept_name, k.lname,k.loc_type, y.addnl_lst_wrking_dt FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$m_ref2'");

   }
   $afmstrdata2 = mysqli_fetch_array($ftchmstrdata2);
   return $afmstrdata2;

   //fetching data for basic details.........   
   }
        
        function dynamicAccess($con,$user_id)
{
    //Fetching data for dynamic access.
               $slid = $user_id;

               $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");
   

               $res = mysqli_fetch_object($qry);
               $m_ref = $res->mstr_ref_id;
               if($m_ref == 0){
			
               $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND x.id='$slid'");
                   
                                     
                     
               } else {
          
               $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND y.ref_id='$m_ref'");
                                                               
               }
               $afmstrdata =mysqli_fetch_object($ftchmstrdata);
                $mstr_id = $afmstrdata->id;
                $srvc_id = $afmstrdata->srvcid;
                $full_name = $afmstrdata->fullname;
                $dateofj = $afmstrdata->date_of_joining;
                $ttlctc = $afmstrdata->total_ctc;
                $org_id = $afmstrdata->org_nm;
                $loc_id = $afmstrdata->location_id;
                $loc_type = $afmstrdata->loc_type;
                $dept_id = $afmstrdata->department_id;
                $hlevel = $afmstrdata->hierarchy_level;
                $accesstyp = $afmstrdata->access_type;
                $dept_name = $afmstrdata->dept_name;
                $reprtngp = $afmstrdata->reporting_person;
                $org = $afmstrdata->organisation;
                $ftchfrmsrvcsite = mysqli_query($con,"SELECT y.id FROM  hr_employee_service_register y WHERE y.reporting_person='$slid'");
                $mstrdatasite =mysqli_num_rows($ftchfrmsrvcsite);
                 $emp_dtl = array($mstr_id,$srvc_id,$full_name,$dateofj,$ttlctc,$org_id,$loc_id,$loc_type,$dept_id,$hlevel,$accesstyp,$dept_name,$reprtngp, $mstrdatasite,$org);
    
      return $emp_dtl;
  }
        function get_godown_stock($con,$org_id,$godown_id,$material_id)
      {
        //Godown stock fetch
          $query_chk2="SELECT * FROM `prj_godown_stock` WHERE `godown_id`='$godown_id' AND `material_id`='$material_id'  and `org_id`='$org_id' and status='1' ";
          $result_chk2=mysqli_query($con , $query_chk2);
          $row_chk2=mysqli_fetch_object($result_chk2);
          $stock_qty=$row_chk2->stock_qty;
    
          //Issue pending qty
          $qry_isu = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isdqt FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`godown` = '$godown_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$material_id' AND x.`orgn_id`='$org_id' AND x.`first_stage_aprrove`='0'");
         $ftc_isu = mysqli_fetch_object($qry_isu);
         $issue_pend=$ftc_isu->isdqt;
    
         //store to store dispatch pending qty
    
         $pqt = mysqli_query($con,"SELECT SUM(y.`dsptch_qty`) as dqty FROM `prj_str_ttl` x, `prj_str_ttl_mat` y, prj_str_dsptch z WHERE x.`row_id` = z.`id` AND z.`orgn_id` = '$org_id' AND z.`frm_str`='$godown_id' AND x.`unique_id` = y.`unique_id` AND y.`mtrl_name` = '$material_id' AND (x.`first_stage_aprrove`='0' OR x.`second_stage_aprrove`='0') ");
          $ftpq = mysqli_fetch_object($pqt);
          $dis_pend=$ftpq->dqty;
    
          //Rtn to supplier stock pending
          $qry_isu = mysqli_query($con,"SELECT SUM(y.`rtrn_qty`) as rtrnd_qty FROM `prj_mtrl_rtrn_splr` x, `prj_suplr_rtrn_dtls` y WHERE x.`gdwn_id` = '$godown_id' AND x.`orgn_id`='$org_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$material_id'  AND x.`first_stage_aprrove`='0'");
                  $ftc_isu = mysqli_fetch_object($qry_isu);
          $supppend_qty=$ftc_isu->rtrnd_qty;
    
          $actual_stock=$stock_qty-($issue_pend+$dis_pend+$supppend_qty);
    
          return $actual_stock;
      }
    function getEmpName($con,$empid)
    {
      $splyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empid' and `status`='1' ");
        $fthst = mysqli_fetch_object($splyqr);
      return $fthst->fullname;
    }
  function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn)
  {
  	$sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
  	 while ($fetchs = mysqli_fetch_object($sqlqry)) 
  	 {
  		 $returnfld = $fetchs->$scrchfld;
  	 }
  	 return $returnfld;
  }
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
  function getEmpStatusId($con,$empstnm)
  {
    if($empstnm)
    {
     $splyqr = mysqli_query($con, "SELECT * FROM `api_emp_status` WHERE `emp_status`='$empstnm'");
    $fthst = mysqli_fetch_object($splyqr);
    return $fthst->id; 
    }
    else{
      return '';
    }
    
  }
   function getEmpStatusName($con,$empstnm)
  {
    if($empstnm)
    {
     $splyqr = mysqli_query($con, "SELECT * FROM `api_emp_status` WHERE `emp_status`='$empstnm'");
    $fthst = mysqli_fetch_object($splyqr);
    return $fthst->emp_status; 
    }
    else{
      return '';
    }
    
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
 /*function getTotalDistance($con,$user_id,$date)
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
        $i++;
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
    }*/
    //Distance claculate between two points for decimal two pints
 function distancemtr($latitudeFrom, $longitudeFrom,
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

  /**
 * find address using lat long
 */
/*function geolocationaddress($lat, $long)
    {
      define("API_KEY", "AIzaSyD2yKxsf9uvFjVs9CWeYN9BdI2ZtG3t6ls");
        $geocode = "https://maps.googleapis.com/maps/api/geocode/json?latlng=$lat,$long&sensor=false&key=".API_KEY;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $geocode);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_PROXYPORT, 3128);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        $response = curl_exec($ch);
        curl_close($ch);
        $output = json_decode($response);
        $dataarray = get_object_vars($output);
        if ($dataarray['status'] != 'ZERO_RESULTS' && $dataarray['status'] != 'INVALID_REQUEST') {
            if (isset($dataarray['results'][0]->formatted_address)) {

                $address = $dataarray['results'][0]->formatted_address;

            } else {
                $address = 'Not Found';

            }
        } else {
            $address = 'Not Found';
        }

        return $address;
    }*/
//Message for push notification
    function send_notification($token,$msg,$title=null)
    {
        //echo 'Hello';
    define( 'API_ACCESS_KEY', 'AAAAHUDHZy0:APA91bH1qysR52h3zYTWKk1W1LdJ9m6lBgy9DH5hiOdxLUvgodVbmMI7k_Zw7yGOV5sC8gLcnu6xn48CAYvvlc3kKSqQed83EbBtMq0VrrgNnW062plxGaMP5bGb7d6J9ZmlaZ_3PVsQ');
     //   $registrationIds = ;
    #prep the bundle
    $title=$title;
     $notification = array("text" => "test",'badge' => "1",'sound' => 'shutter.wav','body'=>$msg,'icon'=>'notif_icn','title'=>$title,'priority'=>'high','tag'=>'test','vibrate'=> 1,'alert'=> $msg);
         
        $fields = array
                (
                    'notification' => $notification,
                    'to'        => $token,
                    'data'  => array (
                            "message" => $msg
                     )
                );
        
        
        $headers = array
                (
                    'Authorization: key=' . API_ACCESS_KEY,
                    'Content-Type: application/json'
                );
    #Send Reponse To FireBase Server    
            $ch = curl_init();
            curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
            curl_setopt( $ch,CURLOPT_POST, true );
            curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
            curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
            curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
            curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );
            $result = curl_exec($ch );
             //json_encode( $fields );
            //echo $result; exit();
            curl_close( $ch );
    }
    //Above 50 km this function will call
    function send_distance_alert($token,$msg,$title=null)
    {
        //echo 'Hello';
    define( 'API_ACCESS_KEY', 'AAAAHUDHZy0:APA91bH1qysR52h3zYTWKk1W1LdJ9m6lBgy9DH5hiOdxLUvgodVbmMI7k_Zw7yGOV5sC8gLcnu6xn48CAYvvlc3kKSqQed83EbBtMq0VrrgNnW062plxGaMP5bGb7d6J9ZmlaZ_3PVsQ');
     //   $registrationIds = ;
    #prep the bundle
    $title=$title;
     $notification = array("text" => "test",'badge' => "1",'sound' => 'shutter.wav','body'=>$msg,'icon'=>'notif_icn','title'=>$title,'priority'=>'high','tag'=>'test','vibrate'=> 1,'alert'=> $msg);
         
        $fields = array
                (
                    'notification' => $notification,
                    'to'        => $token,
                    'data'  => array (
                            "message" => $msg
                     )
                );
        
        
        $headers = array
                (
                    'Authorization: key=' . API_ACCESS_KEY,
                    'Content-Type: application/json'
                );
    #Send Reponse To FireBase Server    
            $ch = curl_init();
            curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
            curl_setopt( $ch,CURLOPT_POST, true );
            curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
            curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
            curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
            curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );
            $result = curl_exec($ch );
             //json_encode( $fields );
            //echo $result; exit();
            curl_close( $ch );
    }
 ?>