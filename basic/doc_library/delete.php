
<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 

$id=$_POST['id'];
$sql="delete from  doc_entrytouser  where id=$id";
mysqli_query($con,$sql);

?>