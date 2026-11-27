<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['abc'])&&isset($_POST['bcd'])&& isset($_POST['cde']))
 {
 	$from_date = $_POST['abc'];
 	$to_date = $_POST['bcd'];
 	$tech_id = $_POST['cde'];

?>
 <div class="row">
                <div class="col-lg-4">
                  <label for="tech_name">Technician Name:</label>
                  <?php $emp = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$tech_id'");
       
     
      $fetch_name = mysqli_fetch_object($emp);
      echo $fetch_name->fullname;?>

                </div>
                <div class="col-lg-4">
                  <label for="from_date">FROM DATE:</label>
                  <?php echo $from_date;?>

                </div>
                <div class="col-lg-4">
                  <label for="from_date">To DATE:</label>
                  <?php echo $to_date;?>

                </div>
                 
                 </div>

 <?php
}
?>