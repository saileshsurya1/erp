<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
error_reporting(0);

 $doc_id = mysqli_real_escape_string($con,$_POST['doc_id']);
 $dep_id = mysqli_real_escape_string($con,$_POST['dep_id']);
 $orgnstn_id = mysqli_real_escape_string($con,$_POST['orgnstn_id']);
$created_by     = $_SESSION['ERP_SESS_ID'];
 $created_date   = date("Y-m-d");

 $unique_id=rand(100,999).time();

 $field_name    = $_POST['field_name'];
 $field_type    = $_POST['field_type'];



foreach($field_name as $key=>$val)
{

  $fieldtype = $field_type[$key];  

    $vals = $val;
     
  $input_type = $_POST[$vals];

  if($field_type[$key] =="Attachment"){

      //$newfilename = "upload";
      $file_name = $_FILES[$vals]['name'];
    
      $file_tmp =$_FILES[$vals]['tmp_name'];
      
    
      $input_type=$file_name;
     
      move_uploaded_file($file_tmp,"upload/".$input_type);

}


 $insert_data = mysqli_query($con,"INSERT INTO doc_formdata(orgnstn_id,doc_id, dep_id,fields_data,fields_value,unique_id,created_by,created_date,fieldtype) VALUES('$orgnstn_id','$doc_id','$dep_id','$val','$input_type','$unique_id','$created_by','$created_date','$fieldtype')");


}




   // $total_count    = count($_POST['field_type']);



 
?>


 