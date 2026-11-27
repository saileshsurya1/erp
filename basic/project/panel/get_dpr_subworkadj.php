<?php include("../../config.php"); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: get_dpr_subwork.php <self page name>
# About Page: This page is used to fetch BMS from daily_progress_report.php as per the Project and Subproject.
        
# Creation By: jyoti rani  panda 
# Creation Date: 2020-11-20


# Linked Page(s): 
# Database Tables: 

-->
<?php

	if(isset($_POST['p_id'])) { 
		$prj_id = $_POST['p_id'];
		$unique_val = $_POST['unique'];
		$sub_prj_id = $_POST['sub_project'];
		$ptype =$_POST['ptype'];
?>

  	<!-- <div class="form-group">
		<label for="sub_work">Sub Work</label> -->
		<!-- <select name="sub_work[]" id="sub_work" class="form-control"> -->
			<option value="">Select Sub Work</option>
			<?php 

				if($ptype == "1" || $ptype == "5"){
						$qry3="SELECT prj_joborder_req_dtls.sub_proj_id,prj_joborder_req_dtls.bm,prj_project.pname,prj_subproject.spname,prj_sub_bms.sub_bms,prj_sub_bms.alias_name AS alias_nm,prj_vendor.vendor_name as vendname FROM prj_joborder_req 
						LEFT JOIN prj_joborder_req_dtls ON prj_joborder_req_dtls.uniqcode = prj_joborder_req.uniqval
							LEFT JOIN prj_project ON prj_project.id = prj_joborder_req.proj_id
							LEFT JOIN prj_subproject ON prj_subproject.id = prj_joborder_req_dtls.sub_proj_id
							LEFT JOIN prj_sub_bms ON prj_sub_bms.id = prj_joborder_req_dtls.bm 
							LEFT JOIN prj_vendor ON prj_vendor.id = prj_joborder_req.vendor
							WHERE prj_joborder_req.proj_id = '$prj_id' AND prj_joborder_req_dtls.sub_proj_id='$sub_prj_id' AND prj_joborder_req.uniqval='$unique_val'";
					    $res3 = mysqli_query($con,$qry3);
					}else{
						  $qry3="SELECT prj_joborder_req_dtls.sub_proj_id,prj_joborder_req_dtls.bm,prj_project.pname,prj_subproject.spname,prj_sub_bms_rate.sub_bms,prj_sub_bms_rate.alias_name AS alias_nm,prj_vendor.vendor_name as vendname FROM prj_joborder_req 
						LEFT JOIN prj_joborder_req_dtls ON prj_joborder_req_dtls.uniqcode = prj_joborder_req.uniqval
							LEFT JOIN prj_project ON prj_project.id = prj_joborder_req.proj_id
							LEFT JOIN prj_subproject ON prj_subproject.id = prj_joborder_req_dtls.sub_proj_id
							LEFT JOIN prj_sub_bms_rate ON prj_sub_bms_rate.id = prj_joborder_req_dtls.bm 
							LEFT JOIN prj_vendor ON prj_vendor.id = prj_joborder_req.vendor
							WHERE prj_joborder_req.proj_id = '$prj_id' AND prj_joborder_req_dtls.sub_proj_id='$sub_prj_id' AND prj_joborder_req.uniqval='$unique_val'";
					    $res3 = mysqli_query($con,$qry3);
					}

				$resb = mysqli_query($con,$res3);
             while ($rowb = mysqli_fetch_object($res3)) {
                echo '<option value="' . htmlspecialchars($rowb->bm, ENT_QUOTES, 'UTF-8') . '">'
                    . htmlspecialchars($rowb->sub_bms, ENT_QUOTES, 'UTF-8') . ' ( ' 
                    . htmlspecialchars($rowb->alias_nm, ENT_QUOTES, 'UTF-8') . ' )</option>';
            }
			?>
		<!--	</select> --> 
	<!-- </div> -->

<?php } ?>


