<?php include("../../config.php"); ?>

<?php
 /*ddd
::Page Nomenclature::

# Module Name: Retail Module <Module name for which is it used>
# Page Name: get_invoice_material_details.php <self page name>
# About Page: This page is used for showing the HSN and UOM no of the particular material when the challan no is selected in the view_return_inward_list.php page.
        
# Creation By: Sushmita Bhadra <who created the page>
# Creation Date: 2021-09-25 <page creation date>

# Modification By:  <who recently modified this page>
# Modification Date:  <page modification date>

# Linked Page(s): eg-> view_retrun_inward_list.php?rtn_approve=3&id=3 <pages name that link with this page>
# Database Tables: rtl_dispatch_items <tables name that link with this page>

-->*/
//echo 'helllo';
//print_r($_POST);
	if(isset($_POST['challan_id'])) {
		$challan_id = $_POST['challan_id'];
	    $sql = "SELECT SUM(dispatch_qty) as total_qty FROM `rtl_dispatch_items` x WHERE x.`status` = '1' AND x.`dispatch_id`='$challan_id'   "; //exit();
		$res = mysqli_query($con, $sql);
		$row = mysqli_fetch_object($res);
		echo  json_encode(array('dispatch_qty' => $row->total_qty));
	  
	}
?>