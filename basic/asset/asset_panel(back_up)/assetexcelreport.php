<?php require_once('../../auth.php'); 
 require_once('../../config.php'); 
 ?>
 <?php
if (isset($_POST['stock_report'])){
    $filename = "stock_report.csv";

$file = fopen($filename,"w");


    $lineData = array("sl no.","Asset ","Serial No.","Name of asset","Sub type","Category","Sub Category", "Date of purcahse","Supplier","Invoice No.","qty","Item Subtype","Organisation","Current Location","Used By","From Date","Status");
    fputcsv($file,$lineData);

 $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,x.description as xdescription,y.sub_type FROM  aset_stock_entry x ,  aset_item_creation  y WHERE x.item_name = y.id AND x.asset_type = 'User' ORDER BY x.auto_serial ASC");
$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
$name = $fetch->auto_serial; 
$cust_name = $fetch->serial_no; 
$dist_name = $fetch->xdescription;

$sub_type = $fetch->sub_type;
$ass_subtype = mysqli_query($con, "SELECT x.*, y.* FROM aset_item_creation  x, fin_grouping_subtype y WHERE x.sub_type = '$sub_type' AND x.sub_type = y.id") ;
$fetch_type = mysqli_fetch_object($ass_subtype);
$subtype = $fetch_type->subtypenm;

$category = $fetch->aset_category;
$subcategory = $fetch->aset_subcatagory;
$dop = $fetch->date_purchase;
$supp = $fetch->supplier;
$inv = $fetch->inv_no;
$qty= $fetch->qty;

$serial = $fetch->item_name;
// echo $serial;
$ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$serial' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;
if(mysqli_num_rows($ass_data) > 0){
while($fetch_ass_data = mysqli_fetch_object($ass_data))
{
	$itemsub = $fetch_ass_data->name;
}
}

$serial = $fetch->auto_serial;
$org = mysqli_query($con,"SELECT x.*,y.* FROM  aset_stock_entry x ,prj_organisation  y WHERE x.organisation = y.id AND x.auto_serial = '$serial'  GROUP BY x.auto_serial");
while ($fetch_org = mysqli_fetch_object($org))
{
	$orgn = $fetch_org->organisation;
}


$serial = $fetch->auto_serial;
// echo $serial;
$ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no AND y.status = '1' ORDER BY y.id DESC LIMIT 1") ;
if(mysqli_num_rows($ass_data) > 0){
while($fetch_ass_data = mysqli_fetch_object($ass_data))
{
	$projectsite = $fetch_ass_data->project_site;
	$usedby = $fetch_ass_data->fullname;
	$dt = $fetch_ass_data->assaign_dt;
	$status = 'Assigned';
	 }
   } 
   
   else 
   {
   	$projectsite = $fetch->godowo;
   	$usedby = '';
   	$dt = '';
   	$status = 'Not assigned';
   }

$lineData = array($slno,$name,$cust_name,$dist_name,$subtype,$category,$subcategory,$dop,$supp,$inv,$qty,$itemsub,$orgn,$projectsite,$usedby,$dt,$status);
fputcsv($file,$lineData);
    $i++;
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
}



if (isset($_POST['procurementrequest_report'])){
    $filename = "procurementrequest_report.csv";

$file = fopen($filename,"w");


    $lineData = array("sl no.","Asset PR No ","Date","Placed By","Cost Center","Location","Position", "Status","Stdate");
    fputcsv($file,$lineData);

 $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,x.description as xdescription,y.sub_type FROM  aset_stock_entry x ,  aset_item_creation  y WHERE x.item_name = y.id AND x.asset_type = 'User' ORDER BY x.auto_serial ASC");
$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
$name = $fetch->auto_serial; 
$cust_name = $fetch->serial_no; 
$dist_name = $fetch->xdescription;

$sub_type = $fetch->sub_type;
$ass_subtype = mysqli_query($con, "SELECT x.*, y.* FROM aset_item_creation  x, fin_grouping_subtype y WHERE x.sub_type = '$sub_type' AND x.sub_type = y.id") ;
$fetch_type = mysqli_fetch_object($ass_subtype);
$subtype = $fetch_type->subtypenm;

$category = $fetch->aset_category;
$subcategory = $fetch->aset_subcatagory;
$dop = $fetch->date_purchase;
$supp = $fetch->supplier;
$inv = $fetch->inv_no;
$qty= $fetch->qty;

$serial = $fetch->item_name;
// echo $serial;
$ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$serial' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;
if(mysqli_num_rows($ass_data) > 0){
while($fetch_ass_data = mysqli_fetch_object($ass_data))
{
	$itemsub = $fetch_ass_data->name;
}
}

$serial = $fetch->auto_serial;
$org = mysqli_query($con,"SELECT x.*,y.* FROM  aset_stock_entry x ,prj_organisation  y WHERE x.organisation = y.id AND x.auto_serial = '$serial'  GROUP BY x.auto_serial");
while ($fetch_org = mysqli_fetch_object($org))
{
	$orgn = $fetch_org->organisation;
}


$serial = $fetch->auto_serial;
// echo $serial;
$ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no AND y.status = '1' ORDER BY y.id DESC LIMIT 1") ;
if(mysqli_num_rows($ass_data) > 0){
while($fetch_ass_data = mysqli_fetch_object($ass_data))
{
	$projectsite = $fetch_ass_data->project_site;
	$usedby = $fetch_ass_data->fullname;
	$dt = $fetch_ass_data->assaign_dt;
	$status = 'Assigned';
	 }
   } 
   
   else 
   {
   	$projectsite = $fetch->godowo;
   	$usedby = '';
   	$dt = '';
   	$status = 'Not assigned';
   }

$lineData = array($slno,$name,$cust_name,$dist_name,$subtype,$category,$subcategory,$dop,$supp,$inv,$qty,$itemsub,$orgn,$projectsite,$usedby,$dt,$status);
fputcsv($file,$lineData);
    $i++;
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
}
 ?>
