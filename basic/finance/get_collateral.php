<?php 
include("../config.php");?>
<?php     
	if(isset($_GET['coll_type']) && isset($_GET['orgid'])) {
		$coll_type = mysqli_real_escape_string($con, $_GET['coll_type']);
		$orgid = mysqli_real_escape_string($con, $_GET['orgid']);
		$tdatel= date('Y-m-d');
		if ($coll_type=="FD") {
			$sql = mysqli_query($con,"SELECT * FROM `fin_fddtls` WHERE `id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1') AND `scnd_stgapv`='2' AND `status`='1' AND `orgnist`='$orgid' ORDER BY `id` DESC");

			if (mysqli_num_rows($sql) > 0) {
				$bglist = "<option value=''>--- Select FD ---</option>";
				while ($row = mysqli_fetch_object($sql)) { 
				echo $bglist .= "<option value='" .$row->id."'>" .$row->fd_no."</option>";
				}
			}
		}elseif($coll_type=="BG"){
			$sql = mysqli_query($con,"SELECT * FROM `fin_bgdtls` WHERE `bgexpr_dt` > '$tdatel' AND `finalbg_status`='0' AND `scnds_aprvl`='2' AND `status`='1' AND `orgnstion`='$orgid' ORDER BY `id` DESC");

			if (mysqli_num_rows($sql) > 0) { 
				$bglist = "<option value=''>--- Select BG ---</option>";
				while ($row = mysqli_fetch_object($sql)) { 
				echo $bglist .= "<option value='" .$row->id."'>" .$row->bgdoc_no."</option>";
				}
			}
		}elseif($coll_type=="DD"){
			$sql = mysqli_query($con,"SELECT * FROM `fin_ddtls` WHERE '$tdatel' < `ddexpr_date` AND `scndstg_apv`='2' AND `finaldd_status`='1' AND `status`='1' AND `orgns_dd`='$orgid' ORDER BY `id` DESC");

			if (mysqli_num_rows($sql) > 0) {
				$bglist = "<option value=''>--- Select DD ---</option>";
				while ($row = mysqli_fetch_object($sql)) { 
				echo $bglist .= "<option value='" .$row->id."'>" .$row->dd_no."</option>";
				}
			}
		}elseif($coll_type=="TC"){
			
		}elseif($coll_type=="TD"){
			
		}elseif($coll_type=="RTGS"){
			
		}elseif($coll_type=="Others"){
			
		}
	} 
?>