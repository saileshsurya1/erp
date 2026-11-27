<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));
function getDistance($lat1, $lon1, $lat2, $lon2) {

  $pi80 = M_PI / 180;
  $lat1 *= $pi80;
  $lon1 *= $pi80;
  $lat2 *= $pi80;
  $lon2 *= $pi80;

  $r = 6372.797; // mean radius of Earth in km
  $dlat = $lat2 - $lat1;
  $dlon = $lon2 - $lon1;
  $a = sin($dlat / 2) * sin($dlat / 2) + cos($lat1) * cos($lat2) * sin($dlon / 2) * sin($dlon / 2);
  $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
  $km = $r * $c;

  //echo '<br/>'.$km;
  return $km;
}
function hoursandmins($time, $format = '%02d:%02d')
{
    if ($time < 60) {
       $res = $time. ' Min';
        return $res;
    }
    $hours = floor($time / 60);
    $minutes = ($time % 60);
    return sprintf($format, $hours, $minutes);
}

/* ── ADDED: parse State / Pincode out of a free-text address
   like "87a, New Jail Road, Madurai, Tamil Nadu, India - 625016" ── */
function parseAddressComponents($address) {
    $result = array('state' => '', 'pincode' => '');
    if (!$address) return $result;

    $address = trim($address);

    // Pull the trailing 6-digit pincode off the end
    if (preg_match('/(\d{6})\s*$/', $address, $m)) {
        $result['pincode'] = $m[1];
        $address = preg_replace('/(\d{6})\s*$/', '', $address);
    }
    $address = rtrim($address, " -\t\n\r\0\x0B");

    // Split remaining "house, street, city, state[, India]" into parts
    $parts = array_map('trim', explode(',', $address));
    $parts = array_values(array_filter($parts, function ($p) { return $p !== ''; }));

    // Drop a trailing country name if present
    if (!empty($parts) && strcasecmp(end($parts), 'India') == 0) {
        array_pop($parts);
    }

    // State is the last remaining part (right before country)
    if (!empty($parts)) $result['state'] = end($parts);

    return $result;
}

/* ── ADDED: outside-radius check against employee's assigned office/work location ── */
function isPointOutsideAssignedRadius($con, $emp_id, $pdate, $checkLat, $checkLng) {
    if ($checkLat === null || $checkLat === '' || $checkLng === null || $checkLng === '') {
        return 'no_record';
    }

    $safeEmp   = mysqli_real_escape_string($con, $emp_id);
    $safePdate = mysqli_real_escape_string($con, $pdate);

    $locQ = mysqli_query($con,
        "SELECT ofc_lat, ofc_long, ofc_rad,
            wrk_lat, wrk_long, wrk_rad
     FROM sf_emp_loc_mstr
     WHERE emp_name = '$safeEmp'
       AND status = '1'
       AND actv_date <= '$safePdate'
     ORDER BY actv_date DESC
     LIMIT 1");

    if (!$locQ || mysqli_num_rows($locQ) == 0) return 'no_record';

    $loc = mysqli_fetch_object($locQ);

    $candidates = array(
        array(
            'lat'    => $loc->ofc_lat,
            'lng'    => $loc->ofc_long,
            'radius' => $loc->ofc_rad,
        ),
        array(
            'lat'    => $loc->wrk_lat,
            'lng'    => $loc->wrk_long,
            'radius' => $loc->wrk_rad,
        ),
    );

    foreach ($candidates as $c) {
        if ($c['lat'] !== null && $c['lat'] !== '' &&
            $c['lng'] !== null && $c['lng'] !== '' &&
            $c['radius'] !== null && $c['radius'] !== '') {
            $distM   = getDistance((float)$c['lat'], (float)$c['lng'],
                                   (float)$checkLat,  (float)$checkLng) * 1000;
            $radiusM = (float)$c['radius'] * 1000;
            if ($distM <= $radiusM) return false;
        }
    }

    return true;
}

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->date)){    

    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $date = $data->date; 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    $resultset = array();
    $result123=array();
    if($count1 > 0){ 
        
         $sql1 = "SELECT api_user_location.*, A.fullname
                         FROM mstr_emp A 
                         INNER JOIN api_user_location ON A.id = api_user_location.user_id 
                         WHERE api_user_location.date = '$date' AND api_user_location.user_id='$user_id' AND api_user_location.time_taken > 10";
                $query1 = mysqli_query($con, $sql1);
                $i = 0;
                 while ($fetchDeta = mysqli_fetch_object($query1)) {
                    $seconds = strtotime($fetchDeta->end_time) - strtotime($fetchDeta->created_on);
                        
                     $sql2 = "SELECT * FROM mstr_emp WHERE id = '$fetchDeta->user_id'";
                        $query2 = mysqli_query($con, $sql2);
                        $fetchUserDeta = mysqli_fetch_object($query2);
                        if ($fetchUserDeta->mstr_ref_id != 0) {
                            $condition = 'hr_employee_service_register.ref_id = ' . $fetchUserDeta->mstr_ref_id;
                        } else {
                            $condition = 'hr_employee_service_register.emp_name = ' . $fetchDeta->user_id;
                        }
                        $sql2 = "SELECT hr_department.dept_name FROM hr_department 
                                 INNER JOIN hr_employee_service_register ON hr_department.id = hr_employee_service_register.department_id
                                 WHERE $condition";
                        $query2 = mysqli_query($con, $sql2);
                        $fetchDepartDeta = mysqli_fetch_object($query2);

                        $flgg = 0;
                        $sql3 = "SELECT * FROM api_sur_stoppage WHERE stoppage_stage = 2";
                        $query3 = mysqli_query($con, $sql3);
                        while ($fetchStoppage = mysqli_fetch_object($query3)) {
                            $siteLat = $fetchStoppage->stoppage_lat;
                            $siteLng = $fetchStoppage->stoppage_lng;
                            $dist = getDistance($siteLat, $siteLng, $fetchDeta->latitude, $fetchDeta->longitude) * 1000;

                            if ($dist <= $fetchStoppage->stoppage_radius) {
                                $flgg = 1;
                                $stoppage_name = $fetchStoppage->stoppage_name;
                                $stoppage_address=$fetchStoppage->stoppage_address;
                                break;
                            }
                        }
                        
                        $flg = $dist = 0;
                        $upstoppage_name='';
                        $stoppagePur='';
                        $stoppageCat='';
                        $upstoppage_purpose='';
                        $unid='';
                        if ($flgg == 0) {
                             $sql2 = "SELECT * FROM api_sur_upstoppage";
                            $query2 = mysqli_query($con, $sql2);
                            while ($fetchStoppage = mysqli_fetch_object($query2)) {
                                $siteLat = $fetchStoppage->upstoppage_lat;
                                $siteLng = $fetchStoppage->upstoppage_lng;
                                $dist = getDistance($siteLat, $siteLng, $fetchDeta->latitude, $fetchDeta->longitude) * 1000;
                                if ($dist <= 200) {
                                    $flg = 1;
                                    $appr = ($fetchStoppage->status != '2') ? 0 : 1;
                                     $upstoppage_name = !empty($fetchStoppage->upstoppage_name) ? $fetchStoppage->upstoppage_name : null;
                                     $unid = $fetchStoppage->upstoppage_id;
                                     $stoppagePur=$fetchStoppage->stoppagePur;
                                     $stoppageCat=$fetchStoppage->stoppageCat;
                                    $upstoppage_purpose=$fetchStoppage->upstoppage_purpose;
                                    break;
                                }
                            }
                        }

                        /* ── ADDED: geo-fence check against employee's assigned office/work radius ── */
                        $outsideResult = isPointOutsideAssignedRadius(
                            $con, $fetchDeta->user_id, $date,
                            $fetchDeta->latitude, $fetchDeta->longitude
                        );
                        $isHighlighted = ($outsideResult === true);

                        if ($flgg == 1) {
                             $dtls="<b>" . round($dist, 0) . "</b> Meter Away from <b>" . $stoppage_name . "</b><br>";
                        } else if ($flg == 1) {
                             $dtls="<b>" . round($dist, 0) . "</b> Meter Away from <b>" . $upstoppage_name . "</b><br>";
                            if ($appr == 0) {
                                 $dtls='<b><i>Pending for approval</i></b>';
                            }
                        /* ── ADDED: highlighted label, mirrors daily_travel.php precedence ── */
                        } else if ($isHighlighted) {
                             $dtls="Outside assigned location radius";
                        } else if ($fetchDeta->identified_stopage != "") {
                             $dtls=$fetchDeta->identified_stopage;
                        } else {
                             $dtls="Un-Planned Stoppage";
                        }
                        $add='';
                        if ($fetchDeta->stopage_purpose != "") {
                             $add=$fetchDeta->stopage_purpose;
                        }elseif ($flgg == 1) {
                             $add=$stoppage_address;
                        } else if ($flg == 1) {
                             $add=$upstoppage_purpose;
                        }
                        $unallid ='';
                        $imgid='';
                          $sql212 = "SELECT * FROM dpr_all_stoppage WHERE upstoppage_lat='$fetchDeta->latitude' AND upstoppage_lng='$fetchDeta->longitude'";
                                $query212 = mysqli_query($con, $sql212);
                                if (mysqli_num_rows($query212) > 0) {
                                    while ($fetchStoppagedlldtls = mysqli_fetch_object($query212)) {
                                        $unallid = $fetchStoppagedlldtls->upstoppage_id;
                                         $imgid = $fetchStoppagedlldtls->imgid;
                                    }
                                } else {
                                    // No data found
                                    $unallid = null;
                                     $imgid=null;
                                }
                     $get_dtls="SELECT * FROM master_type_dtls WHERE id = '$stoppagePur'";
                    $query21 = mysqli_query($con, $get_dtls);
                        $fetchUserDeta21 = mysqli_fetch_object($query21);
                        $getpur=$fetchUserDeta21->mstr_type_name;
                        $get_dtls212="SELECT * FROM master_type_dtls WHERE id = '$stoppageCat'";
                    $query212 = mysqli_query($con, $get_dtls212);
                    $fetchUserDeta212 = mysqli_fetch_object($query212);
                        $getcat=$fetchUserDeta212->mstr_type_name;

                        /* ── ADDED: parsed State/Pincode fallback from unplannedstop_address ── */
                        $parsedAddr = parseAddressComponents(isset($fetchDeta->unplannedstop_address) ? $fetchDeta->unplannedstop_address : '');

                        $result123[$i]['id'] = $fetchDeta->id;
                        $result123[$i]['user_id'] = $fetchDeta->user_id;
                        $result123[$i]['date'] = $fetchDeta->date;
                        $result123[$i]['latitude'] = $fetchDeta->latitude;
                        $result123[$i]['longitude'] = $fetchDeta->longitude;
                        $result123[$i]['created_on'] = $fetchDeta->created_on;
                        $result123[$i]['end_time'] = $fetchDeta->end_time;
                        $result123[$i]['time_taken'] = $fetchDeta->time_taken;
                        $result123[$i]['identified_stopage'] = $fetchDeta->identified_stopage;
                        $result123[$i]['time_taken'] = $fetchDeta->time_taken;
                        $result123[$i]['unplannedstop_address'] = $fetchDeta->unplannedstop_address;
                        $result123[$i]['status'] = $fetchDeta->status;
                        //  if ($stoppagePur != '' && $stoppageCat != '') { 
                        //         $result123[$i]['stopage_type'] = 'Official'; // Set to 'official' if both are empty strings
                        //     }else {
                        $result123[$i]['stopage_type'] = $fetchDeta->stopage_type;
                        //}
                        $result123[$i]['stopage_purpose'] = $add;
                        $result123[$i]['stopage_stat'] = $fetchDeta->stopage_stat;
                        $result123[$i]['stoppagePur'] = $stoppagePur;
                        $result123[$i]['stoppageCat'] = $stoppageCat;
                        $result123[$i]['getcat']=$getcat;
                        $result123[$i]['getpur']= $getpur;
                        $result123[$i]['upstoppage_name'] = $upstoppage_name;
                        $result123[$i]['unid']=$unid;
                        $result123[$i]['unallid']=$unallid;
                        if(($upstoppage_name == '' || $fetchDeta->identified_stopage == "") && $fetchDeta->stopage_type != 'Personal') {
                                $result123[$i]['updatests'] = 'UPDATE';
                            } else {
                                $result123[$i]['updatests'] = 'EDIT';
                            }

                        $result123[$i]['imgid']=$imgid;
                        $result123[$i]['stoppagedtls']=$dtls;

                        /* ── ADDED: geo-fence highlight flag + parsed address fallbacks ── */
                        $result123[$i]['isHighlighted'] = $isHighlighted;
                        $result123[$i]['state'] = $parsedAddr['state'];
                        $result123[$i]['pincode'] = $parsedAddr['pincode'];
                        
                        $i++;
                 }
        $result['status'] = "201";
        $result['message'] = "Credential Matched.";    
        $result['UnplannedStoppage'] = $result123;   
    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";    
        $result['resultset'] = $resultset;    
    }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>