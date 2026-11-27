<?php require_once('../auth.php'); 
 require_once('../config.php'); 
 ?>
<?php
//Excel sheet download for completed enquery

if (isset($_POST['cmpltdqry_report'])){
    $filename = "cmpltdqry_report.csv";

$file = fopen($filename,"w");


    $lineData = array("sl no.","By","Customer Name","District","Created Date","Mobile No.","Follow Up Date", "Enquiry Status");
    fputcsv($file,$lineData);

 $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,y.`fullname`,z.`sname`,a.`distname` FROM `crmwtp_enquiry` x, `mstr_emp` y,`mstr_status` z,`crmwtp_district` a WHERE  x.`assign_to`=y.`id` AND x.`district_id`=a.`id` AND x.`enqry_status`=z.`id` AND x.`status`= '1' AND x.`enqry_status` IN (4,5) ORDER BY x.`id` DESC");
$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
$name = $fetch->fullname; 
$cust_name = $fetch->custmr_name; 
$dist_name = $fetch->distname;
// $dt=new DateTime($fetch->created_on);
// $dt->format('Y-m-d');
$dt=$fetch->created_on;
$mob_no = $fetch->mob_no;
$follow_date = $fetch->follow_date;
$sname = $fetch->sname;

$lineData = array($slno,$name,$cust_name,$dist_name,$dt,$mob_no,$follow_date,$sname);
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

//Excel sheet download for discount list

if (isset($_POST['discountlist_report'])){

$filename = "discountlist_report.csv";

$file = fopen($filename,"w");


    $lineData = array("sl no.","Req no.","Req Date","Customer","Discount","Sub category","Customer type","Req By","Status");
    fputcsv($file,$lineData);

 $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,y.`sub_prdct_nme`,z.`fullname` FROM `crmwtp_discount_list` x,`crmwtp_subprdct` y,`mstr_emp` z WHERE x.`category_id`=y.`id` AND x.`requested_by`=z.`id` AND x.`status`='1' ORDER BY x.`id` DESC");
$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
$req_no = $fetch->request_no; 
$req_date = $fetch->request_date;
// $dt=new DateTime($fetch->request_date);
// $dt->format('Y-m-d'); 
// $customer = $fetch->companynm;
$customer = $fetch->customer_id;
$splyqr = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `id`='$customer'");
$fthst = mysqli_fetch_object($splyqr);
$cust = $fthst->companynm;

$discount = $fetch->discount;
$sub_category = $fetch->sub_prdct_nme;
if($fetch->customer_type==1){ 
    $cust_type = 'Existing'; 
}else{ 
    $cust_type = 'New';
}
$fullname = $fetch->fullname;
if($fetch->request_status =='1'){ 
    $request_status = 'Pending'; 
}else if($fetch->request_status =='2'){ 
    $request_status = 'Cancelled';
}else if($fetch->request_status =='3'){
    $request_status = 'Approved';
}

$lineData = array($slno,$req_no,$req_date,$cust,$discount,$sub_category,$cust_type,$fullname,$request_status);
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


// Excel sheet download for Dispatch against warrenty

if (isset($_POST['dispatchwarrenty_report'])){

$filename = "dispatchwarrenty_report.csv";

$file = fopen($filename,"w");

$lineData = array("sl no.","Date","DO warranty No.","Customer","DIS. QTY.","Factory","Raised By","Doc Type","Status");
    fputcsv($file,$lineData);

 $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`  FROM `crmwtp_dispatch_warranty` x,`mstr_emp` z,fin_customers c WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id`  AND x.`status`='1'    ORDER BY x.`id` DESC ");
$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
$date = $fetch->date; 
$dispatch_no = $fetch->dispatch_no;
// $dt=new DateTime($fetch->request_date);
// $dt->format('Y-m-d'); 
$companynm = $fetch->companynm;
// $total_qty = $fetch->total_qty;

$sql34 = "SELECT SUM(x.qty) as total_qty FROM `crmwtp_dispatch_warranty_items` x ,crmwtp_dispatch_warranty y  WHERE  x.`dispatch_warranty_id`=y.`id` and x.`dispatch_warranty_id`='$fetch->id'  ";
$res34 = mysqli_query($con, $sql34);
$row34 = mysqli_fetch_object($res34);
$discount = $row34->total_qty;
$factory = $fetch->factory;
$splyqr = mysqli_query($con, "SELECT * FROM `crmwtp_factory` WHERE `id`='$factory'");
$fthst = mysqli_fetch_object($splyqr);
$fact = $fthst->factory_name;

$fullname = $fetch->fullname;

$type = $fetch->doc_type;
if($type =='1'){
    $doc_type ='Invoice';
}else if($type =='2'){
    $doc_type = 'Challan';
}

$status=$fetch->dispatch_status;
if($status =='0'){
    $stat ='Pending';
}else if($status =='2'){
    $stat = 'Rejected';
}else if($status =='1'){
    $stat = 'Approved';
}


$lineData = array($slno,$date,$dispatch_no,$companynm,$discount,$fact,$fullname,$doc_type,$stat);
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

//Excel sheet download for collection

if (isset($_POST['collectionlist_report'])){

$filename = "collectionlist_report.csv";

$file = fopen($filename,"w");

$lineData = array("sl no.","Date","Coll. Date","Collected Amount","Processed By","Customer","Factory","FInance Status");
    fputcsv($file,$lineData);

 $qry = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm` FROM `crmwtp_collection_list` x,`mstr_emp` z,fin_customers c WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`status`='1'  GROUP BY unique_code ORDER BY x.`id` DESC");

$i = 1;
while($fetch = mysqli_fetch_object($qry)){ 
$slno = $i;
$date = $fetch->date; 
// $dt = $fetch->date;
// $date = str_replace('/', '-', $dt);
// $d= date("Y-m-d", strtotime($date) );
$coll_date = $fetch->coll_date;
$total_amount = $fetch->total_amount;

$ucode=$fetch->unique_code;
$qry_soentry = mysqli_query($con, "SELECT SUM(x.collected_amount) as total_amount FROM `crmwtp_collection_list` x where  x.unique_code = '$ucode'");
$fch_soentry = mysqli_fetch_object($qry_soentry);
$total_amount = $fch_soentry->total_amount;
$fullname = $fetch->fullname;
$companynm = $fetch->companynm;
$factory = $fetch->factory;
$splyqr = mysqli_query($con, "SELECT * FROM `crmwtp_factory` WHERE `id`='$factory'");
$fthst = mysqli_fetch_object($splyqr);
$fact = $fthst->factory_name;
if($fetch->finance_status == '0'){
    $status = 'Pending';
}else if($fetch->finance_status == '2'){
    $status = 'Rejected';
}else if($fetch->finance_status == '1'){
    $status = 'Approved';
}


$lineData = array($slno,$date,$coll_date,$total_amount,$fullname,$companynm,$fact,$status);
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
 //Excel sheet download for credit limit

if (isset($_POST['creditlimit_report'])){

$filename = "creditlimit_report.csv";

$file = fopen($filename,"w");

$lineData = array("sl no.","Customer","Customer status","Credit Amount","status");
    fputcsv($file,$lineData);

 $ofrltr_dtlsqry = mysqli_query($con,"SELECT * from crmwtp_credit_limit ORDER BY cre_lim_id DESC");
$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
if($fetch->cust=='0')
 {
    $customer = $fetch->new_cust;
 }
 else
 {
    $customer = $fetch->new_cust;
 }
$credit_for = $fetch->credit_for; 
$t_amount = $fetch->t_amount;
// $dt=new DateTime($fetch->request_date);
// $dt->format('Y-m-d'); 
// $approval_status = $fetch->approval_status;
if($fetch->approval_status =='0'){
    $approval_status = 'Pending';
}else {
     $approval_status = 'Approved';
}

$lineData = array($slno,$customer,$credit_for,$t_amount,$approval_status);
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

//Excel sheet download for PI details

if (isset($_POST['pidtlslist_report'])){

$filename = "pidtlslist_report.csv";

$file = fopen($filename,"w");

$lineData = array("sl no.","Date","PI NO","SO NO","Processed By","Customer","Organisation","SO Amount","SO Status");
    fputcsv($file,$lineData);

 $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,d.`organisation` FROM `crmwtp_po_details` x,`mstr_emp` z,`fin_customers` c,`prj_organisation` d WHERE x.`processed_by`=z.`id` AND c.`id`=x.`customer` AND x.`organisation` = d.`id` AND x.`status`='1' ORDER BY x.`id` DESC");
$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
$date = $fetch->date;
$pi_no = $fetch->pi_no;
$ref_id = $fetch->ref_id;
$fullname = $fetch->fullname;
$companynm = $fetch->companynm;
$organisation = $fetch->organisation;
$po_amount = $fetch->po_amount;
if($fetch->po_status =='0'){
    $po_status = 'Pending';
}else {
     $po_status = 'Approved';
}

$lineData = array($slno,$date,$pi_no,$ref_id,$fullname,$companynm,$organisation,$po_amount,$po_status);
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

//Excel sheet download for PO details list

if (isset($_POST['podtlslist_report'])){

$filename = "podtlslist_report.csv";

$file = fopen($filename,"w");

$lineData = array("sl no.","Date","SO NO","Processed By","Customer","Organisation","SO Amount","SO Status");
    fputcsv($file,$lineData);

 $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,d.`organisation` FROM `crmwtp_po_details` x,`mstr_emp` z,`fin_customers` c,`prj_organisation` d WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer` AND x.`organisation` = d.`id` AND x.`status`='1' ORDER BY x.`id` DESC");

$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
$date = $fetch->date;
// $pi_no = $fetch->pi_no;
$ref_id = $fetch->ref_id;
$fullname = $fetch->fullname;
$companynm = $fetch->companynm;
$organisation = $fetch->organisation;
$po_amount = $fetch->po_amount;
if($fetch->po_status =='0'){
    $po_status = 'Pending';
}else {
     $po_status = 'Approved';
}

$lineData = array($slno,$date,$ref_id,$fullname,$companynm,$organisation,$po_amount,$po_status);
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


// Excel sheet download for pricelist

if (isset($_POST['pricelist_report'])){

$filename = "pricelist_report.csv";

$file = fopen($filename,"w");

$lineData = array("sl no.","Request Date","Request No","Category","Requested By","Status");
    fputcsv($file,$lineData);

 $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,y.`sub_prdct_nme`,z.`fullname` FROM `crmwtp_price_list` x,`crmwtp_subprdct` y,`mstr_emp` z WHERE x.`category_id`=y.`id` AND x.`requested_by`=z.`id` AND x.`status`='1' ORDER BY x.`id` DESC");

$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
$request_date = $fetch->request_date;
// $pi_no = $fetch->pi_no;
$request_no = $fetch->request_no;
$sub_prdct_nme = $fetch->sub_prdct_nme;
$fullname = $fetch->fullname;
if($fetch->request_status =='1'){
    $request_status = 'Pending';
}else if($fetch->request_status =='3'){
     $request_status = 'Approve';
}else if($fetch->request_status =='2'){
    $request_status = 'Cancel';
}

$lineData = array($slno,$request_date,$request_no,$sub_prdct_nme,$fullname,$request_status);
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

//Excel sheet download for quotationlist

if (isset($_POST['quotationlist_report'])){

$filename = "quotationlist_report.csv";

$file = fopen($filename,"w");

$lineData = array("sl no.","Quoted By","Quotation Number","Quotation Date","Quotation Valid Till","Customer Name","Location","Status");
    fputcsv($file,$lineData);

 $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,z.fullname,s.sname FROM `crmwtp_quotation_list` x , mstr_emp z, crmwtp_state s WHERE  x.`status`='1'  AND z.id=x.created_by AND x.state_id=s.id ORDER BY x.`id` DESC");

$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
$fullname = $fetch->fullname;
// $pi_no = $fetch->pi_no;
$quotation_no = $fetch->quotation_no;
$quotation_date = $fetch->quotation_date;
$offer_validity = $fetch->offer_validity.' days';
      
$cu = $fetch->customer_type;
$customer = $fetch->customer_id;
$query = mysqli_query($con,"SELECT companynm  FROM fin_customers WHERE id='$customer' order by id DESC limit 1;");
$row = mysqli_fetch_object($query);
$cust = $row->companynm;
if($cu == 1){
    $cus = $row->companynm;

}else{
    $cus = $fetch->customer_name;
}


$location = $fetch->sname;
if($fetch->quote_status =='1'){
    $quote_status = 'Pending';
}else if($fetch->quote_status =='3'){
     $quote_status = 'Approve';
}else if($fetch->quote_status =='2'){
    $quote_status = 'Cancel';
}

$lineData = array($slno,$fullname,$quotation_no,$quotation_date,$offer_validity,$cus,$location,$quote_status);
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

//Excel sheet download for return dispatch list

if (isset($_POST['returndispatchlist_report'])){

$filename = "returndispatchlist_report.csv";

$file = fopen($filename,"w");

$lineData = array("sl no.","Date","Disp No.","Raised By","Customer","Factory","Status");
    fputcsv($file,$lineData);

 $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,d.`factory_name`  FROM `crmwtp_dispatch_warranty` x,`mstr_emp` z,fin_customers c,crmwtp_factory d WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`factory` = d.`id` AND x.`status`='1'  AND x.`dispatch_status`='1'  ORDER BY x.`id` DESC");

$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
$date = $fetch->date;
// $pi_no = $fetch->pi_no;
$dispatch_no = $fetch->dispatch_no;
$fullname = $fetch->fullname;
$companynm = $fetch->companynm;
$factory_name = $fetch->factory_name;

$disp =$fetch->dispatch_no;
$id=$fetch->id;
$sql34 = "SELECT SUM(x.dispatch_qty) as total_disp FROM `crmwtp_return_dispatch_items` x ,crmwtp_return_dispatch_details y  WHERE x.`do_id`='$id'   and x.`dispatch_id`=y.`id` and y.dispatch_status!='2' ";
$res34 = mysqli_query($con, $sql34);
$row34 = mysqli_fetch_object($res34);

$sql2 = "SELECT SUM(qty) as total_issue FROM `crmwtp_dispatch_warranty_items`  WHERE dispatch_warranty_id='$id'  ";
$res2 = mysqli_query($con, $sql2);
$row2 = mysqli_fetch_object($res2);
$pending=$row2->total_issue-$row34->total_disp;
 if($row34->total_disp==0) {
    $status = 'Pending';
  } 
  else if($row34->total_disp>0)
  {
    if($pending==0)
    {
      $status = 'Complete';
    }
    else{
        $status = 'In progress';
    }
   
  }


$lineData = array($slno,$date,$dispatch_no,$fullname,$companynm,$factory_name,$status);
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


//Excel sheet download for so details report

if (isset($_POST['sodtlslist_report'])){

$filename = "sodtlslist_report.csv";

$file = fopen($filename,"w");

$lineData = array("sl no.","Date","DO No.","Raised By","Customer","SO No","Factory","DO Status");
    fputcsv($file,$lineData);

 $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,d.`factory_name` FROM `crmwtp_solist` x,`mstr_emp` z,fin_customers c,crmwtp_po_details p,crmwtp_factory d  WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`customer_id`=p.`customer` AND x.`factory` = d.`id` AND x.`status`='1' AND p.`po_status`='1'  AND x.`po_no`=p.`po_no` ORDER BY x.`id` DESC");

$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
$date = $fetch->date;
// $pi_no = $fetch->pi_no;
$so_no = $fetch->so_no;
$fullname = $fetch->fullname;
$companynm = $fetch->companynm;
$ref_id = $fetch->ref_id;
$factory_name = $fetch->factory_name;
if($fetch->so_status =='0'){
    $so_status = 'Pending';
}else if($fetch->so_status =='1'){
     $so_status = 'Approved';
}else if($fetch->so_status =='2'){
    $so_status = 'Rejected';
}

$lineData = array($slno,$date,$so_no,$fullname,$companynm,$ref_id,$factory_name,$so_status);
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

//Excel sheet download for so factory list

if (isset($_POST['sofactorylist_report'])){

$filename = "sofactorylist_report.csv";

$file = fopen($filename,"w");

$lineData = array("sl no.","Date","DO No.","Raised By","Customer","SO No","Factory","Status");
    fputcsv($file,$lineData);

 $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,d.`factory_name`  FROM `crmwtp_solist` x,`mstr_emp` z,fin_customers c,crmwtp_po_details p,crmwtp_factory d WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`customer_id`=p.`customer` AND x.`factory` = d.`id` AND x.`status`='1'  AND x.`so_status`='1' and x.`po_no`=p.`po_no` ORDER BY x.`id` DESC");

$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
$date = $fetch->date;
// $pi_no = $fetch->pi_no;
$so_no = $fetch->so_no;
$fullname = $fetch->fullname;
$companynm = $fetch->companynm;
$ref_id = $fetch->ref_id;
$factory_name = $fetch->factory_name;


$disp =$fetch->ref_id;
$id=$fetch->id;
$sql34 = "SELECT SUM(x.dispatch_qty) as total_disp FROM `crmwtp_dispatch_items` x ,crmwtp_dispatch_details y  WHERE x.`do_id`='$id'   and x.`dispatch_id`=y.`id` and y.dispatch_status!='2' ";
$res34 = mysqli_query($con, $sql34);
$row34 = mysqli_fetch_object($res34);

$sql2 = "SELECT SUM(qty_apprv) as total_issue FROM `crmwtp_soitems`  WHERE so_id='$id'  ";
$res2 = mysqli_query($con, $sql2);
$row2 = mysqli_fetch_object($res2);
$pending=$row2->total_issue-$row34->total_disp;
 if($row34->total_disp==0) {
    $status = 'Pending';
  } 
  else if($row34->total_disp>0)
  {
    if($pending==0)
    {
      $status = 'Complete';
    }
    else{
        $status = 'In progress';
    }
   
  }

$lineData = array($slno,$date,$so_no,$fullname,$companynm,$ref_id,$factory_name,$status);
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

//Excel sheet download for return inward list

if (isset($_POST['returninwardlist_report'])){

$filename = "returninwardlist_report.csv";

$file = fopen($filename,"w");

$lineData = array("sl no.","Date","Return Inward No.","Customer","RET. QTY.","Factory","Raised By","    Quality","Status");
    fputcsv($file,$lineData);

 $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,d.`factory_name` FROM `crmwtp_return_inward` x,`mstr_emp` z,fin_customers c,crmwtp_factory d WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`factory` = d.`id` AND x.`status`='1'    ORDER BY x.`id` DESC");

$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
$date = $fetch->date;
// $pi_no = $fetch->pi_no;
$return_inward_no = $fetch->return_inward_no;
$companynm = $fetch->companynm;

$sql34 = "SELECT SUM(x.qty) as total_qty FROM `crmwtp_return_inward_items` x ,crmwtp_return_inward y  WHERE  x.`return_id`=y.`id` and x.`return_id`='$fetch->id'  ";
$res34 = mysqli_query($con, $sql34);
$row34 = mysqli_fetch_object($res34);
$total_qty = $row34->total_qty;

$factory_name = $fetch->factory_name;
$fullname = $fetch->fullname;
if($fetch->stock_qlty =='1'){
    $stock_qlty = 'SCRAP';
}else {
     $stock_qlty = 'STOCK';
}

if($fetch->return_status =='0'){
    $status = 'Pending';
}else if($fetch->return_status == '2'){
    $status = 'Rejected';
}else if($fetch->return_status == '3'){
    $status ='Pass Approval';
}else if($fetch->return_status == '1'){
    $status = 'Approved';
}

$lineData = array($slno,$date,$return_inward_no,$companynm,$total_qty,$factory_name,$fullname,$stock_qlty,$status);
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

//Excel sheet download for dispatch details report

if (isset($_POST['dispatchdtls_report'])){

$filename = "dispatchdtls_report.csv";

$file = fopen($filename,"w");

$lineData = array("sl no.","Date","Chalan No.","Chalan Amount","DO No.","Raised By","Customer","SO No","Amount","Transporter","LR No","Vehicle","Driver","Driver No","Status");
    fputcsv($file,$lineData);

 $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,p.`po_amount`,s.`so_no` as do_no  FROM `crmwtp_dispatch_details` x,`mstr_emp` z,fin_customers c,crmwtp_po_details p ,crmwtp_solist s WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer` AND x.`status`='1' and x.`so_no`=p.`ref_id`  AND s.`id`=x.`do_id` ORDER BY x.`id` DESC");

$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
$date = $fetch->date;
$challan_no = $fetch->challan_no;
$challan_amount = $fetch->challan_amount;
$do_no = $fetch->do_no;
$fullname = $fetch->fullname;
$companynm = $fetch->companynm;
$ref_id = $fetch->ref_id;
$po_amount = $fetch->po_amount;
$transporter = $fetch->transporter;
$lr_no = $fetch->lr_no;
$vehicle_no = $fetch->vehicle_no;
$driver_name = $fetch->driver_name;
$driver_contno = $fetch->driver_contno;
$status = $fetch->dispatch_status;
if($status=='0')
  {
    $stat ='Raised';
  } 
  else if($status=='2')
  {
    $stat ='Rejected';
  }
  else if($status=='1')
  {
    $stat ='Finance Approved';
  }
  else if($status=='3')
  {
    $stat ='Invoiced';
  }


$lineData = array($slno,$date,$challan_no,$challan_amount,$do_no,$fullname,$companynm,$ref_id,$po_amount,$transporter,$lr_no,$vehicle_no,$driver_name,$driver_contno,$stat);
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




//code start by bikash


//Excel sheet download for do list with material

if (isset($_POST['do_type'])){

    $filename = "Do_material_Excel.csv";
    $file = fopen($filename,"w");

    $lineData = ["SL.NO", "CREATED BY", "DATE","DO NO", "SO NO","CUSTOMER","FACTORY","DO STATUS", "MATERIAL", "HSN", "QUANTITY", "UOM", "DO ISSUE", "QTY PENDING", "QTY APPROVE"];
    fputcsv($file, $lineData);

    $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,d.`factory_name` FROM `crmwtp_solist` x,`mstr_emp` z,fin_customers c,crmwtp_po_details p,crmwtp_factory d  WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`customer_id`=p.`customer` AND x.`factory` = d.`id` AND x.`status`='1' AND p.`po_status`='1'  AND x.`po_no`=p.`po_no` ORDER BY x.`id` DESC");

    $i = 1;
    while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 

       $createdby = $fetch->fullname;
        $id = $fetch->id;
        $date = date('d-m-Y', strtotime($fetch->date));
        $do_no = $fetch->so_no;
        $so_no = $fetch->ref_id;
        $companynm = $fetch->companynm;
        $factory_name = $fetch->factory_name;
        if($fetch->so_status =='0'){
            $so_status = 'Pending';
        }else if($fetch->so_status =='1'){
             $so_status = 'Approved';
        }else if($fetch->so_status =='2'){
            $so_status = 'Rejected';
        }

        $po_no=$fetch->po_no;
        $soid=$fetch->id;
        $cusid=$fetch->customer_id;
        $result2 = mysqli_query($con,"SELECT x.*,c.*,m.`model_name`,s.`qty_apprv`,s.`so_id` as soid FROM `crmwtp_po_details` x,crmwtp_po_items c,crmwtp_product_details m, crmwtp_soitems s  WHERE  x.`po_no`=s.`po_no` AND x.`status`='1'  AND c.`po_id`=x.`id` AND c.`material_id`=m.`id` and s.`material_id`=m.`id` AND x.`customer`='$cusid' and s.`so_id`='$soid' ORDER BY x.`id` DESC ");

        
        while ($row3 = mysqli_fetch_object($result2)) {

            $matid=$row3->material_id;
            $soid=$row3->soid;
             $sql2 = "SELECT SUM(x.qty_apprv) as total_issue,x.qty_balance FROM `crmwtp_soitems` x, crmwtp_solist y  WHERE x.`po_no`='$po_no' and x.material_id='$matid' and x.so_id='$soid' and y.id=x.so_id  and y.so_status!=2  ";
              $res2 = mysqli_query($con, $sql2);
              $row2 = mysqli_fetch_object($res2);

            

            $slno = $i++;
            $emp_name = $createdby;

            $m_name=$row3->model_name;
            $hsn = $row3->hsn;
            $qty = $row3->qty;
            $uom = $row3->uom;

            $total_issue = $row2->total_issue;
            $qty_balance = $row2->qty_balance;
            $qty_apprv = $row3->qty_apprv;
            
            $lineData = [$slno, $emp_name, $date,$do_no, $so_no,$companynm,$factory_name,$so_status, $m_name, $hsn, $qty, $uom, $total_issue, $qty_balance, $qty_apprv];
            fputcsv($file, $lineData);
        }
    }
    fclose($file); 
    // Download
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=".$filename);
    header("Content-Type: application/csv"); 
    readfile($filename);
    exit();
                                        
}


//Excel sheet download for so factory list with material

if (isset($_POST['factory_DO_material'])){

    $filename = "sofactorylist_report_material.csv";
    $file = fopen($filename,"w");

    $lineData = array("SL.NO", "CREATED BY", "DATE","DO NO", "SO NO","CUSTOMER","FACTORY","STATUS", "MATERIAL", "HSN", "QUANTITY", "UOM", "DO ISSUE(Total)", "DO QTY","DISP", "QTY APPROVE");
      fputcsv($file,$lineData);

    $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,d.`factory_name`  FROM `crmwtp_solist` x,`mstr_emp` z,fin_customers c,crmwtp_po_details p,crmwtp_factory d WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`customer_id`=p.`customer` AND x.`factory` = d.`id` AND x.`status`='1'  AND x.`so_status`='1' and x.`po_no`=p.`po_no` ORDER BY x.`id` DESC");

    $i = 1;
    while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 


        $date = date('d-m-Y', strtotime($fetch->date));
        // $pi_no = $fetch->pi_no;
        $do_no = $fetch->so_no;
        $fullname = $fetch->fullname;
        $companynm = $fetch->companynm;
        $so_no = $fetch->ref_id;
        $factory_name = $fetch->factory_name;


        $disp =$fetch->ref_id;
        $id=$fetch->id;
        $sql34 = "SELECT SUM(x.dispatch_qty) as total_disp FROM `crmwtp_dispatch_items` x ,crmwtp_dispatch_details y  WHERE x.`do_id`='$id'   and x.`dispatch_id`=y.`id` and y.dispatch_status!='2' ";
        $res34 = mysqli_query($con, $sql34);
        $row34 = mysqli_fetch_object($res34);

        $sql2 = "SELECT SUM(qty_apprv) as total_issue FROM `crmwtp_soitems`  WHERE so_id='$id'  ";
        $res2 = mysqli_query($con, $sql2);
        $row2 = mysqli_fetch_object($res2);
        $pending=$row2->total_issue-$row34->total_disp;
         if($row34->total_disp==0) {
            $status = 'Pending';
          } 
          else if($row34->total_disp>0)
          {
            if($pending==0)
            {
              $status = 'Complete';
            }
            else{
                $status = 'In progress';
            }
           
          }

          $po_no=$fetch->po_no;
          $ref_id=$fetch->ref_id;
          $soid=$fetch->id;
          $cusid=$fetch->customer_id;
          $result2 = mysqli_query($con,"SELECT x.*,c.*,m.`model_name`,s.`qty_apprv` FROM `crmwtp_po_details` x,crmwtp_po_items c,crmwtp_product_details m, crmwtp_soitems s  WHERE  x.`po_no`=s.`po_no` AND x.`status`='1'  AND c.`po_id`=x.`id` AND c.`material_id`=m.`id` and s.`material_id`=m.`id` AND x.`customer`='$cusid' and s.`so_id`='$soid' ORDER BY x.`id` DESC ");

          
          while ($row3 = mysqli_fetch_object($result2)) {

            $matid=$row3->material_id;
            $sql2 = "SELECT SUM(x.qty_apprv) as total_issue FROM `crmwtp_soitems` x, crmwtp_solist y  WHERE x.`po_no`='$po_no' and x.material_id='$matid' and x.so_id='$soid' and y.id=x.so_id  and y.so_status!='2' ";
            $res2 = mysqli_query($con, $sql2);
            $row2 = mysqli_fetch_object($res2);
          
            $sql34 = "SELECT SUM(x.dispatch_qty) as total_disp FROM `crmwtp_dispatch_items` x,crmwtp_dispatch_details y  WHERE x.`do_id`='$soid' and x.`dispatch_id`=y.`id` and x.material_id='$matid'  and y.dispatch_status!='2' ";
            $res34 = mysqli_query($con, $sql34);
            $row34 = mysqli_fetch_object($res34);

            $slno = $i++;
            $m_name=$row3->model_name;
            $hsn = $row3->hsn;
            $qty = $row3->qty;
            $uom = $row3->uom;
            $total_issue = $row2->total_issue;
            $do_qty = $row3->qty_apprv;
            $qty_disp = $row34->total_disp;
            $pending=$row3->qty_apprv-$row34->total_disp;
              
              $lineData = [$slno, $fullname, $date,$do_no, $so_no,$companynm,$factory_name,$status, $m_name, $hsn, $qty, $uom, $total_issue, $do_qty, $qty_disp,$pending];
              fputcsv($file, $lineData);
          }
    }
    fclose($file); 
    // Download
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=".$filename);
    header("Content-Type: application/csv"); 
    readfile($filename);
    exit();
                                        
}


//Excel sheet download for so factory list with material

if (isset($_POST['factory_DO_DISP_material'])){

    $filename = "Factory_DO_DISP_material.csv";
    $file = fopen($filename,"w");

    $lineData = array("SL.NO", "DATE","CHALAN NO","CHALAN AMOUNT","DO NO", "CREATED BY","CUSTOMER", "SO NO","AMOUNT","TRANSPORTER","LR NO","VEHICLE","DRIVER","DRIVER NO","STATUS", "MATERIAL", "HSN", "QUANTITY", "UOM", "RATE","BASIC","GST","IGST", "CGST", "SGST", "GST Amount", "TOTAL Amount");
      fputcsv($file,$lineData);

    $ofrltr_dtlsqry = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,p.`po_amount`,s.`so_no` as do_no  FROM `crmwtp_dispatch_details` x,`mstr_emp` z,fin_customers c,crmwtp_po_details p ,crmwtp_solist s WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer` AND x.`status`='1' and x.`so_no`=p.`ref_id`  AND s.`id`=x.`do_id` ORDER BY x.`id` DESC");

    $i = 1;
    while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 

        $slno = $i;
        $date = $fetch->date;
        $challan_no = $fetch->challan_no;
        $challan_amount = $fetch->challan_amount;
        $do_no = $fetch->do_no;
        $fullname = $fetch->fullname;
        $companynm = $fetch->companynm;
        $ref_id = $fetch->ref_id;
        $po_amount = $fetch->po_amount;
        $transporter = $fetch->transporter;
        $lr_no = $fetch->lr_no;
        $vehicle_no = $fetch->vehicle_no;
        $driver_name = $fetch->driver_name;
        $driver_contno = $fetch->driver_contno;
        $status = $fetch->dispatch_status;
        if($status=='0')
          {
            $stat ='Raised';
          } 
          else if($status=='2')
          {
            $stat ='Rejected';
          }
          else if($status=='1')
          {
            $stat ='Finance Approved';
          }
          else if($status=='3')
          {
            $stat ='Invoiced';
          }

          $id = $fetch->id;

          $total_igst = 0;
          $total_cgst = 0;o
          $total_sgst = 0;
          $total_gst = 0;
          $total_amt = 0;
          $total_basic = 0;

          $result2 = mysqli_query($con,"SELECT x.*,y.* FROM `crmwtp_po_items` x,crmwtp_dispatch_items y ,crmwtp_po_details z WHERE  z.`id`=x.`po_id` AND  z.`ref_id`=y.`so_no`  AND  y.`material_id`=x.`material_id` AND y.`dispatch_id`='$id' ORDER BY x.`id` ASC");

          while ($row2 = mysqli_fetch_object($result2)) {

            $id_m=$row2->material_id;
            $query1 = mysqli_query($con, "SELECT model_name FROM crmwtp_product_details WHERE id = '$id_m' ORDER BY id DESC LIMIT 1");
            $row = mysqli_fetch_object($query1);
            $m_name=$row->model_name;

            if ($row2->material_type == 2) {
              $material=$row2->material_id;
            } else {
              $material=$m_name;
            }

             $amount=$row2->dispatch_qty*$row2->rate;
             $igst=($amount*$row2->igst)/100;
             $cgst=($amount*$row2->cgst)/100;
             $sgst=($amount*$row2->sgst)/100;
             $tot_gst=$igst+$cgst+$sgst;
             $tot_amount=$amount+$tot_gst;

            $slno = $i++;

            $hsn = $row2->hsn;
            $qty = $row2->dispatch_qty;
            $uom = $row2->uom;
            $rate = $row2->rate;
            $bastic_total=$row2->rate*$row2->dispatch_qty;
            $gst=($row2->igst)?$row2->igst:$row2->cgst*2;
              
            $lineData = [$slno, $date,$challan_no,$challan_amount,$do_no, $fullname,$companynm, $ref_id,$po_amount,$transporter,$lr_no,$vehicle_no,$driver_name,$driver_contno,$stat, $material, $hsn, $qty, $uom, $rate, $bastic_total, $gst,$igst,$cgst,$sgst,$tot_gst,$tot_amount];
              fputcsv($file, $lineData);
          }



        $result2 = mysqli_query($con,"SELECT y.*,z.subtypenm FROM crmwtp_dispatch_otheritems y ,fin_grouping_subtype z WHERE    y.`material_id`=z.`id` AND y.`dispatch_id`='$id' ORDER BY y.`id` ASC ");

          while ($row2 = mysqli_fetch_object($result2)) {

             $amount=$row2->qty*$row2->rate;
             $igst=($amount*$row2->igst)/100;
             $cgst=($amount*$row2->cgst)/100;
             $sgst=($amount*$row2->sgst)/100;
             $tot_gst=$igst+$cgst+$sgst;
             $tot_amount=$amount+$tot_gst;

            $slno = $i++;
            $material=$row2->subtypenm;
            $hsn = $row2->hsn;
            $qty = $row2->qty;
            $uom = $row2->uom;
            $rate = $row2->rate;
            $bastic_total=$row2->amount;
            $gst=($row2->igst)?$row2->igst:$row2->cgst*2;
              
            $lineData = [$slno, $date,$challan_no,$challan_amount,$do_no, $fullname,$companynm, $ref_id,$po_amount,$transporter,$lr_no,$vehicle_no,$driver_name,$driver_contno,$stat, $material, $hsn, $qty, $uom, $rate, $bastic_total, $gst,$igst,$cgst,$sgst,$tot_gst,$tot_amount];
              fputcsv($file, $lineData);
          }
    }
    fclose($file); 
    // Download
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=".$filename);
    header("Content-Type: application/csv"); 
    readfile($filename);
    exit();
                                        
}


//code end by bikash



?>