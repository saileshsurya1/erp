<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
  if(isset($_POST['exp'])) {

	$exp = $_POST['exp'];

	$sql = mysqli_query($con,"SELECT lnkwith,col_nm from fin_grouping_subtype where `id`='$exp'");

	$res = mysqli_fetch_object($sql);
	$lnkwith=$res->lnkwith;
	$col_nm=$res->col_nm;
   	if($col_nm!='')
	{ 
  		// if($exp==11 || $exp==12 || $exp==70 || $exp==73 || $exp==108)$where=" WHERE group_subtype=$exp";
  		// else $where="";
		//==========updated 31/01/2023=============
		if($exp==1 || $exp==2 || $exp==3 || $exp==10 || $exp==38 || $exp==65 || $exp==66 || $exp==67 || $exp==78)$where="";
		else $where=" WHERE group_subtype=$exp";
		//==========updated 31/01/2023=============
	   $qury=mysqli_query($con,"select id,$col_nm from $lnkwith".$where);
	   ?>
	  <option value=''>--SELECT--</option>";
	  <?php  while($row = mysqli_fetch_object($qury)) 
	   {
		  echo "<option value='".$row->id."'>".$row->$col_nm."</option>";
	   }
	}else
	{
	  echo "<option value='0'>NA</option>";
	}
  }
?>