<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) ){    
    
    // AND a.`hir_respersonid` = '$empid' 
    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $unique = $data->unique; 
    $sp_name = $data->sp_name; 
    $select_search = $data->select_search; 
    $response=array();
    $response2=array();
    $response3=array();
    $response4=array();

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

                    if($sp_name != "") // For Search
                    {
                    $search = $select_search;
                        if($search == 1)
                    {
                        $spname = mysqli_real_escape_string($con,$sp_name);
                        $qut = "x.scedule_date = '$spname'";
                    }
                    else if($search == 2)
                    {
                        $spname = mysqli_real_escape_string($con,$sp_name);
                        $qut = "x.unit_no = '$spname'";
                    }
                    else if($search == 3)
                    {
                        $spname = mysqli_real_escape_string($con,$sp_name);
                        $qut = "x.raw_water_value = '$spname'";
                    }
                    else if($search == 4)
                    {
                        $spname = mysqli_real_escape_string($con,$sp_name);
                        $qut = "x.treated_water_value = '$spname'";
                    }
                    else if($search == 5)
                    {
                        $spname = mysqli_real_escape_string($con,$sp_name);
                        $qut = "x.sample_no = '$spname'";
                    }
                    else if($search == 6)
                    {
                        $spname = mysqli_real_escape_string($con,$sp_name);
                        $qut = "x.test_status LIKE '%$spname%'";
                    }
                    else if($search == 7)
                    {
                        $spname = mysqli_real_escape_string($con,$sp_name);
                    
                    }
                    // Prevent SQL-Injection
                    if($search != 7)
                    {
                    $result1 = mysqli_query($con,"SELECT x.*,y.* FROM main_test_report x,main_test y WHERE x.unique_id = y.unique_id  AND x.unique_id ='$unique' AND $qut GROUP BY x.scedule_date ORDER BY x.id");
                    }
                    else{
                        $result1 = mysqli_query($con,"SELECT * FROM `main_test_update` WHERE   unique_id ='$unique' AND `letter_no` = '$spname' AND `status` = '1'");
                        }
                    }
                    else // For Normal
                        {
                     $result1 = mysqli_query($con,"SELECT x.*,y.* FROM main_test_report x,main_test y WHERE x.unique_id = y.unique_id AND x.unique_id ='$unique' GROUP BY x.scedule_date ORDER BY x.id"); 
                        }
                        $total_results = mysqli_num_rows($result1);
                    if($total_results == 0) // Set For Record Not Found 
                    {
                       $Error_message="NO RECORDS FOUND.";
                    }
                                
                if(mysqli_num_rows($result1)>0)
                { 
                    $sl=0;
                    while($fetch=mysqli_fetch_object($result1))
                    {
                        $sl++;
                        $result2['sl_no']=$sl;
                        $result2['schedule_date']=$fetch->scedule_date;
                        $update_query = mysqli_query($con,"SELECT * FROM `main_test_update` WHERE `scedule_date` = '$fetch->scedule_date' AND `status` ='1'");
                        if(mysqli_num_rows($update_query)>0)
                        {
                        $fetch_update = mysqli_fetch_object($update_query);
                        $letter_no=$fetch_update->letter_no;
                        $id = $fetch_update->id;
                        }else
                        {
                            $letter_no=  "No Updates Available";
                            $id = 0;
                        }
                        $result2['letter_no']=$letter_no;
                        $arr_doc=array();
                        $update_doc = mysqli_query($con,"SELECT * FROM `main_test_pic_attach_update` WHERE `update_id` = '$id' AND `status` ='1'");
                        while($fetch_doc = mysqli_fetch_object($update_doc))
                        {
                        $arr_doc[]=$fetch_doc->picture_name;
                        }
                        if (!empty($arr_doc))
                        {
                            foreach ($arr_doc as $document)
                            {
                            $document_names= $document; 
                            }
                        }
                        else{
                            $document_names= "No Updates Available";
                        }
                        $result2['document_names']=$document_names;
                    
                        array_push($response2,$result2);
                                    if($sp_name != "")
                                    {
                                        $search = $select_search;
                                        if($search == '2')
                                        {
                                            $spname = mysqli_real_escape_string($con,$sp_name);
                                            $under_val = "`unit_no` = '$spname'";
                                        }
                                        else if($search == 3)
                                        {
                                            $spname = mysqli_real_escape_string($con,$sp_name);
                                            $under_val = "`raw_water_value` = '$spname'";
                                        }
                                        else if($search == 4)
                                        {
                                            $spname = mysqli_real_escape_string($con,$sp_name);
                                            $under_val = "`treated_water_value` = '$spname'";
                                        }
                                        else if($search == 5)
                                        {
                                            $spname = mysqli_real_escape_string($con,$sp_name);
                                            $under_val = "`sample_no` = '$spname'";
                                        }
                                        else if($search == 6)
                                        {
                                            $spname = mysqli_real_escape_string($con,$sp_name);
                                            $under_val = "`test_status` LIKE '%$spname%'";
                                        }
                                        if($search != '7' && $search != '1')
                                        {
                                        $res_query = mysqli_query($con,"SELECT * FROM `main_test_report` WHERE `scedule_date` = '$fetch->scedule_date' AND `unique_id` = '$fetch->unique_id' AND $under_val AND `status` ='1'"); 

                                        }
                                        else{
                                        $res_query = mysqli_query($con,"SELECT * FROM `main_test_report` WHERE `scedule_date` = '$fetch->scedule_date' AND `unique_id` = '$fetch->unique_id' AND `status` ='1'");
                                        }
                                    }
                                    else
                                    {
                                    $res_query = mysqli_query($con,"SELECT * FROM `main_test_report` WHERE `scedule_date` = '$fetch->scedule_date' AND `unique_id` = '$fetch->unique_id' AND `status` ='1'");
                                    }
                                            
                                            while($fetch_data = mysqli_fetch_object($res_query))

                                            {
                                                $result3['sl_no']=$sl;
                                                $result3['unit_no']=$fetch_data->unit_no;
                                                $result3['raw_water_value']=$fetch_data->raw_water_value;
                                                $result3['treated_water_value']=$fetch_data->treated_water_value;
                                                $result3['sample_no']=$fetch_data->sample_no;
                                                $result3['testing_status']=$fetch_data->testing_status;
                                                $result3['testing_status']=$fetch_data->testing_status;
                                                $file_array = $fetch_data->testing_photo;
                                                      $array = explode(",",$file_array);
                                                      foreach ($array as $value)
                                                      {
                                                          //print_r($array);
                                                        $result4['sl_no']=$sl;
                                                        $result4['unit_no']=$fetch_data->unit_no;
                                                        $result4['photo_names']=$value;
                                                        array_push($response4,$result4);
                                                      }
                                                $update_query = mysqli_query($con,"SELECT * FROM `main_test_update` WHERE `scedule_date` = '$fetch->scedule_date' AND `status` ='1'");
                                                if(mysqli_num_rows($update_query)>0)
                                                {
                                                    $fetch_update = mysqli_fetch_object($update_query);
                                                    $letter_no= $fetch_update->letter_no;
                                                    $id = $fetch_update->id;
                                                }else
                                                {
                                                    $letter_no= "No Updates Available";
                                                    $id = 0;
                                                }
                                                
                                                array_push($response3,$result3);
                                            }
                                        unset($arr_doc);

                        
                        
                    }
                }

              


$result['status'] = "200";
$result['message'] = "Credential Matched.";
$result['data_details'] = $response2;
$result['data_all_details'] = $response3;
$result['photo_details'] = $response4;

    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";    
    }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>