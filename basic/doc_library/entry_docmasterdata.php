<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
error_reporting(0);



$total_count = count($_POST['field']);
     for ($j=0; $j<$total_count ; $j++) 
     {
    
      $fieldtype[]= $_POST['fieldtype'][$j];

     } 
if(in_array('Attachment', $fieldtype))
 {
 $department     = mysqli_real_escape_string($con,$_POST['department']); 
 $document       = mysqli_real_escape_string($con,$_POST['document']);
 $no_field       = mysqli_real_escape_string($con,$_POST['no_field']);
 $created_by     = $_SESSION['ERP_SESS_ID'];
 $created_date   = date("Y-m-d");
 $insert_record  = mysqli_query($con,"INSERT INTO doc_library(dept_id,doc_name,no_field,created_by,created_date) VALUES('$department','$document',
  '$no_field','$created_by','$created_date')");
 //$msg=" Document add successfuly ";
if($insert_record)
    {
    $msg="Document add successfuly";
    $last_insert_id=mysqli_insert_id($con);
     $total_count = count($_POST['field']);
     for ($j=0; $j<$total_count ; $j++) 
     {
     $field = $_POST['field'][$j];
      $fieldtype = $_POST['fieldtype'][$j];
     $sequence  = $_POST['sequence'][$j];

$insert_records = mysqli_query($con,"INSERT INTO doc_field(doc_id,field,fieldtype,sequence,created_date) VALUES('$last_insert_id',
        '$field','$fieldtype','$sequence','$created_date')");

     }
  }
   $msg="Form Has Been  Successfuly Submitted.";

}
else
{
      $msgs="Add At Least one Attachment type";

}

   // $total_count    = count($_POST['field_type']);
echo $msg.'*'.$msgs;


 
?>


 