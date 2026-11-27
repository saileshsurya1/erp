<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); 



$dep_id  = mysqli_real_escape_string($con,$_POST['dep_id']);
$doc_id  = mysqli_real_escape_string($con,$_POST['doc_id']);
$created_by     = $_SESSION['ERP_SESS_ID'];
$created_date   = date("Y-m-d");
 $total_count    = count($_POST['entryto']);
 $total_countv   = count($_POST['view']);
 $total_countd   = count($_POST['down']);

for ($j=0; $j<$total_count; $j++) {

    $entry_name = $_POST['entryto'][$j];
    $insert_data = mysqli_query($con,"INSERT INTO doc_entrytouser(dep_id,doc_id,entry_name,created_by,created_date) VALUES('$dep_id','$doc_id','$entry_name','$created_by','$created_date')");


}
for ($k=0; $k<$total_countv; $k++) {

    $view_name = $_POST['view'][$k];
    $insert_data = mysqli_query($con,"INSERT INTO doc_viewtouser(dep_id,doc_id,view_name,created_by,created_date) VALUES('$dep_id','$doc_id','$view_name','$created_by','$created_date')");


}

for ($i=0; $i<$total_countd ; $i++) {

    $download_name = $_POST['down'][$i];
    $insert_data = mysqli_query($con,"INSERT INTO doc_downloadtouser(dep_id,doc_id,download_name,created_by,created_date) VALUES('$dep_id','$doc_id','$download_name','$created_by','$created_date')");


}

$mssg="Access privilege assign successfuly";




?>