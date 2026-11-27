<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>		                         
<?php

if(isset($_REQUEST['ityp'])) {
	$ityp = $_REQUEST['ityp'];
   

	$matt = mysqli_query($con,"SELECT lnkwith,col_nm from fin_grouping_subtype where `id`='$ityp'");	
    $res = mysqli_fetch_object($matt);
    $lnkwith=$res->lnkwith;
    $col_nm=$res->col_nm;
	
	?>
	<!-- <select name="nm[]" id="nm" class="form-control" onchange="get_prjdtls(this.value, 1);" required> -->
	<option value="">---Select---</option>
	<?php
	if($col_nm!=''){
		// if($ityp==11 || $ityp==12 || $ityp==70 || $ityp==73 || $ityp==108)$where=" WHERE group_subtype=$ityp";
		// else $where="";
		//==========updated 31/01/2023=============
		if($ityp==1 || $ityp==2 || $ityp==3 || $ityp==10 || $ityp==38 || $ityp==65 || $ityp==66 || $ityp==67 || $ityp==78)$where="";
		else $where=" WHERE group_subtype=$ityp";
		//==========updated 31/01/2023=============

		$qury=mysqli_query($con,"select id,$col_nm from $lnkwith".$where);
		
		while($row = mysqli_fetch_object($qury)){
			$usrname=$row->$col_nm;
			$usrname=ucwords(strtolower($usrname));
			if($row->id!=0){ ?>
				<option value="<?php echo $row->id; ?>"><?=$usrname?></option>
			<?php }
		}
	}else{ ?>
		<option value='0'>NA</option>
	<?php  }  
} ?>