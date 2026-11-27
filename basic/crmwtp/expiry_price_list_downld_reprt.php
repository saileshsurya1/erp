<?php
error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['smtdown_treport']))
{
	 $cond='';
        $from_date=$_GET['from_date'];
        $to_date=$_GET['to_date'];
       
        $sid=$_GET['product_category'];
         $search='&product_category='.$sid;
     
      
      if($from_date!='' and $to_date!=''){
        $cond.="AND y.valid_upto between '$from_date' and '$to_date'";
        $search.='&from_date='.$from_date.'&to_date='.$to_date;
      }
      if(isset($_GET['p_name'])) {
         $p_name=$_GET['p_name'];
      if($p_name!=''){
        $cond.="AND x.model_name like '%$p_name%'";
        $search.='&p_name='.$p_name;
      }
      }
$filename = "Expiry_price_listdata_report_sheet.csv";

$file = fopen($filename,"w");


    $lineData = array("Approved Date","Material","Specification","Uom","Valid Upto","Min rate","Max rate","LP Min","LP Max");
    fputcsv($file,$lineData);


 $sql="SELECT x.model_name,x.id as pid,y.*,z.attachment,z.approved_date FROM `crmwtp_product_details` x,crmwtp_price_list_details y,crmwtp_price_list z WHERE z.`category_id` = '$sid' and x.id=y.material_id and y.price_request_id=z.id and z.request_status='3' and z.status='1' $cond order by y.id desc "; 
            $result=mysqli_query($con,$sql);
$i=1;
 while($fetch=mysqli_fetch_object($result))
                          {

$approved_date=$fetch->approved_date;
$model_name=$fetch->model_name;
$specification=$fetch->specification;
$uom=$fetch->uom;
$validupto=$fetch->valid_upto;
$min_rate=$fetch->min_rate;
$max_rate=$fetch->max_rate;
$lp_min=$fetch->lp_min;
$lp_max=$fetch->lp_max;

	
$lineData = array($approved_date,$model_name,$specification,$uom,$validupto,$min_rate,$max_rate,$lp_min,$lp_max);//,$totalcompleted,$totalquotation,$totalso,$orderamot,$collectionamt
fputcsv($file,$lineData);


unset($hold_datas); // Emptying an Array before start a new loop.
unset($hold_datas2); // Emptying an Array before start a new loop.
$start_date = date ("Y-m-d", strtotime("+1 days", strtotime($start_date)));
}
$lineData = array('',$tottotalsearched,$tottotalcontacted);//,$totalcompleted,$totalquotation,$totalso,$orderamot,$collectionamt
fputcsv($file,$lineData);

fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
unlink($filename);
exit();
										
} 

?>