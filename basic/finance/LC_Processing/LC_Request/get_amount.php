<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>	
 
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
$perpose = $_REQUEST['perpose'];
if ($perpose == 'Supplier') {
	$sql_fetchs = mysqli_query($con, "SELECT * FROM prj_po_order WHERE id='$vl'");

	if (mysqli_num_rows($sql_fetchs) > 0) {
		$row = mysqli_fetch_object($sql_fetchs);
		$po_ord_uniq = $row->unique_id;

		$sql_po_terms = mysqli_query($con, "SELECT * FROM pur_po_terms WHERE unique_id='" . $po_ord_uniq . "' ");
		$row_po_trm = mysqli_fetch_object($sql_po_terms);

		$prcnt = $row_po_trm->lc_amnt;

		echo $prcnt;
	} else {
		echo 0;
	}
} else if ($perpose == 'Vendor') {
	$sql_fetchs = mysqli_query($con, "SELECT a.id, a.jon,b.id AS jrnLCid, b.uniqcode,b.lc_amnt FROM prj_joborder_req a INNER JOIN prj_joborder_lc b ON a.uniqval = b.uniqcode WHERE a.id='$vl' AND a.app_status='1' AND a.block_req_raise !='1'  AND a.jo_acceptance='1' AND b.lc = 'Yes'  GROUP BY a.jon  ");

	if (mysqli_num_rows($sql_fetchs) > 0) {
		$row = mysqli_fetch_object($sql_fetchs);
		$prcnt = $row->lc_amnt;

		echo $prcnt;
	} else {
		echo 0;
	}
}
?>


