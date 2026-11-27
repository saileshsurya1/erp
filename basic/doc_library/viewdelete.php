
<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 

$id=$_POST['id'];

$get_data=mysqli_query($con,"SELECT * FROM `doc_viewtouser` where id='$id' ");

$res=mysqli_fetch_object($get_data);

 $doc_id = $res->doc_id;
 $dep_id = $res->dep_id;
 $view_name = $res->view_name;

$sql="delete from  doc_viewtouser  where id=$id";
mysqli_query($con,$sql);

$req="delete from  doc_entrytouser  where entry_name='$view_name' and doc_id='$doc_id' and dep_id='$dep_id'";
mysqli_query($con,$req);

$rev="delete from  doc_downloadtouser  where download_name='$view_name' and doc_id='$doc_id' and dep_id='$dep_id'";
mysqli_query($con,$rev);


?>