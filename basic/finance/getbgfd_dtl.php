<?php include("../config.php"); ?>
<?php 
if(isset($_POST['bfdid'])){

	$fdnumb= $_POST['bfdid'];

	$selctfdtl= mysqli_query($con, "SELECT `fd_amt`,`remaingfd_amt` FROM `fin_fddtls` WHERE `id`='$fdnumb'");

	$fetchfdamt = mysqli_fetch_object($selctfdtl);

	echo $fetchfdamt->fd_amt .'#'. $fetchfdamt->remaingfd_amt;

}
?>