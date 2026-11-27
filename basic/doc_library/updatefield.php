<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); 

if(isset($_POST['doc_id']))
{

    $doc_id = $_POST['doc_id'];
    $dep_id = $_POST['dep_id'];
    $no_of_field = $_POST['no_of_field'];
    $no_field = $_POST['no_field'];
    $created_date   = date("Y-m-d");

    $total_nofield = $no_of_field +  $no_field;

     $total_count = count($_POST['field']);
     for ($j=0; $j<$total_count ; $j++) 
     {
     $field = $_POST['field'][$j];
     $fieldtype = $_POST['fieldtype'][$j];
     $sequence  = $_POST['sequence'][$j];

$insert_records = mysqli_query($con,"INSERT INTO doc_field(doc_id,field,fieldtype,sequence,created_date) VALUES('$doc_id','$field','$fieldtype','$sequence','$created_date')");

$update_records = mysqli_query($con,"UPDATE `doc_library` SET no_field ='$total_nofield' where id='$doc_id' and dept_id='$dep_id'");


$get_data=mysqli_query($con,"SELECT * FROM `doc_formdata` where dep_id='$dep_id' and doc_id='$doc_id' ");
 $count = mysqli_num_rows($get_data);

 if($count>0){

//$insert_record = mysqli_query($con,"INSERT INTO doc_formdata(dep_id,doc_id,fields_data) VALUES('$dep_id','$doc_id','$field')");


 }

     }
  }

?>