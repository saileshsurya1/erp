<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>	
 
<?php 
/*::Page Nomenclature::

# Module Name: Finance Module
# Page Name: get_amount.php
# About Page: This page is used for lc add page.
        
# Creation By: Saheb Chakrobarty
# Creation Date: 2021-08-02

# Modification By: Sambit Kumar Pati
# Modification Date: 2021-08-31 <page modification date>

# Linked Page(s): lcentry.php
# Database Tables: lcr, lcr_req_aprv,lcr_other_terms, lcr_po_dtls,prj_po_order   */

?>

<?php
	$vl = $_REQUEST['id'];
	//echo "SELECT * FROM prj_po_order WHERE id='$vl'";
	$sql_fetchs = mysqli_query($con, "SELECT * FROM prj_po_order WHERE id='$vl'");

	if(mysqli_num_rows($sql_fetchs) > 0) {
		$row = mysqli_fetch_object($sql_fetchs);
		$prcnt=$row->total_sum_all;
		echo $prcnt;
	}else{
		echo 0;
	}
?>


