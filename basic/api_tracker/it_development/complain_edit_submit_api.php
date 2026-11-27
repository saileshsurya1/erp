<?php 
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));
// echo json_encode($data);
// exit();

if(!empty($data->user_id) && !empty($data->auth)){   
    $user_id = $data->user_id;
    $auth = $data->auth; 
    
    $id = $data->data_id;
    $module = $data->module;
    // $imagefile = $data->file;
    $imagefile = $data->attach;

  
    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){
       if(!empty($data->update)) { 
   
            if($data->sub_module == ''){
            $sub_module = 0;
            }
            else{
             $sub_module = $data->sub_module;
            }
            if($data->s_sub_module == ''){
            $s_sub_module = 0;
            }
            else{
             $s_sub_module = $data->s_sub_module;
            }
            if($data->ss_sub_module == ''){
            $ss_sub_module = 0;
            }
            else{
             $ss_sub_module = $data->ss_sub_module;
            }
               $sss_sub_module      = $data->sss_sub_module;
               $reqty        = $data->req_type;
               $title             = $data->title;
               $description      = $data->desc;
               $url            = $data->url;
               //$sessionid = $_SESSION['ERP_SESS_ID'];
               
               //---------Sanjay
                switch ($reqty) {
                 case 'New':
                     $reqty = "`task_type` = '1', ";
                     break;
                 case 'Modification':
                     $reqty = "`task_type` = '2', ";
                     break;
                 case 'Rectification':
                     $reqty = "`task_type` = '3', ";
                     break;
                 case 'Complain':
                     $reqty = "`task_type` = '4', ";
                     break;
                 case 'Issue':
                     $reqty = "`task_type` = '5', ";
                     break;
                 case 'Improvement':
                     $reqty = "`task_type` = '6', ";
                     break;
                 default:
                     $reqty = ""; // Optional: handle unexpected values
               }
               
                //---------Sanjay

                $targetDir = "attcomplain/";
                //$targetDir = "../../../it_development/erp_complain/attcomplain/";
                //$targetDir = $_SERVER['DOCUMENT_ROOT'] . "/basic/it_development/erp_complain/attcomplain/";
                $allowTypes = array('jpg', 'png', 'jpeg', 'gif' , 'jfif','pdf','xlsx');
                $errorUpload = '';
                $errorUploadType = '';
                if(!empty($imagefile)) {   
                $count1 = count($imagefile);
                    $attachment=[];
                    for($j=0;$j<$count1;$j++){
                        $file_type = $imagefile[$j]->file_type;
                        $file_name3File64    = base64_decode($imagefile[$j]->file);
                        // $file_name3File      = $targetDir. time() .$j. '.png';
                        // $file_name3FileName  = time() .$j. '.png';
                        
                        if($file_type=="img"){
                            $file_name3File = $targetDir. time() .$j. '.png'; 
                        }
                        if($file_type=="pdf"){
                            $file_name3File = $targetDir. time() .$j. '.pdf';
                        }
                        if($file_type=="docx"){
                            $file_name3File = $targetDir. time() .$j. '.docx';
                        }
                        if($file_type=="xlsx"){
                            $file_name3File = $targetDir. time() .$j. '.xlsx';
                        }
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3File;
                    }
                }
                else{
                    $attachment = '';
                }
                $insertedFiles = !empty($attachment) ? implode(', ', $attachment) : '';
                    if(!empty($imagefile)) {
                        $qry = "UPDATE `it_dev_task_create` SET $reqty `modul`='$module',`sub_modul`='$sub_module',`sub_sub_module`='$s_sub_module',`next_sub_module`='$ss_sub_module',`title`='$title',`description`='$description',`attachment`='$insertedFiles',`url`='$url' WHERE  id ='$id'";
                    }
                    else{
                        $qry = "UPDATE `it_dev_task_create` SET $reqty `modul`='$module',`sub_modul`='$sub_module',`sub_sub_module`='$s_sub_module',`next_sub_module`='$ss_sub_module',`title`='$title',`description`='$description',`url`='$url' WHERE  id ='$id'";
                    }
                    
                    $sql = mysqli_query($con, $qry);
                  if($sql){
                      if(!empty($imagefile)) {
                        $qry1 = "UPDATE `it_dev_complain_message` SET `message`='$description',`attachment`='$insertedFiles' WHERE  task_id ='$id'";
                      }else{
                          $qry1 = "UPDATE `it_dev_complain_message` SET `message`='$description' WHERE  task_id ='$id'";
                      }
                   $sql1 = mysqli_query($con,$qry1);
                  }
                  if ($sql && $sql1) {
                      $result['status'] = "200";
                      $result['message'] = "Updated Successfully...!!";
                      
                  }else{
                      $result['message'] = "Data not submited.";
                  }
                       
         }
        else{
        $result['message'] = "Post data not fetched.";    
        }
    }
    else{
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