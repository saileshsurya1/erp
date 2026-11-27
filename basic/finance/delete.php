
<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php



// if (isset($_GET['del_id'])) {
//  $id = $_GET['id'];
//   $select="delete from chq_entry_imgdtls where id='".$_GET['del_id']."'";
// $query=mysqli_query($con, $select);
// //header("Location:cheqissueentry.php?id=$id");
// }

?>
<?php 


$id = 0;
if(isset($_POST['id'])){
  $id = mysqli_real_escape_string($con,$_POST['id']);
}
if($id > 0){

  // Check record exists
  $checkRecord = mysqli_query($con,"SELECT * FROM chq_entry_imgdtls WHERE id=".$id);
  $totalrows = mysqli_num_rows($checkRecord);

  if($totalrows > 0){
    // Delete record
    $query = "DELETE FROM chq_entry_imgdtls WHERE id=".$id;
    mysqli_query($con,$query);
    echo 1;
    exit;
  }else{
    echo 0;
    exit;
  }
}

// echo 0;
// exit;
?>