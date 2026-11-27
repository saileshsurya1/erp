<?php 
	require_once('../../../config.php');
	$action = $_REQUEST['action']; 

    //= for filter beneficiary list 
	if($action =="beneficiary_filter"){
		$subtyp_id = $_POST['subtyp_id'];
		$qry1 = "SELECT x.`subtype`,x.`beneficiary_nm` FROM `fin_beneficiary_bencode_details` a INNER JOIN `fin_beneficiary_accuntdtls` x ON a.`bene_req_id`= x.`id` LEFT JOIN `fin_grouping_subtype` y ON x.`subtype`= y.`id` WHERE x.`entry_stats`='1' AND x.`apvl_status`='1' AND x.`apvl_status`='1' AND x.`subtype`='$subtyp_id' GROUP BY x.`beneficiary_nm`";
		$srch_ben=mysqli_query($con,$qry1);
		echo '<option value="">--Select Beneficiary--</option>';
		while ($beni = mysqli_fetch_object($srch_ben)) {
			$subtype=$beni->subtype;
			$beneficiary_nmid = $beni->beneficiary_nm;
			$sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
			$res = mysqli_fetch_object($sql);
			$lnkwith=$res->lnkwith;
			$col_nm=$res->col_nm;
			$gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
			$fthbnficiary = mysqli_fetch_object($gtbnficiary);
			//$selected = ( $prj->yid==$_GET['prj_id'] ? ' selected' : '' );
			echo '<option value="'. $fthbnficiary->id.'">'. $fthbnficiary->$col_nm.'</option>';
		}
	}
?>





