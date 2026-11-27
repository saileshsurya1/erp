<?php
error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['smtdown_treport']))
{
	 if (isset($_GET['id'])) {
                           
            $pid=$_GET['id'];
             $search='id='.$sid;
          ?>
          <?php
          $cond='';
         
          if(isset($_GET['p_name'])) {
             $p_name=$_GET['p_name'];
          if($p_name!=''){
            $cond.="AND x.model_name like '%$p_name%'";
            $search.='&p_name='.$p_name;
          }
          }
        }
$filename = "discount_listdata_report_sheet.csv";

$file = fopen($filename,"w");

      $lineData = array("","","","",""," "," ","TOTAL AMOUNT WO GST","","","","TOTAL AMOUNT WITH GST","","");
    fputcsv($file,$lineData);                  

    $lineData = array("Sl No","Material","Uom","Qty","Rate","Discount","Discount Rate","B Discount","A Discount","Total Discount","GST","B Discount","A Discount","Total");
    fputcsv($file,$lineData);


  $sql="SELECT x.model_name,x.id as pid,y.*,z.approved_date FROM `crmwtp_product_details` x,crmwtp_discount_list_details y,crmwtp_discount_list z WHERE z.`id` = '$pid' and x.id=y.material_id and y.discount_request_id=z.id and z.request_status='3' and z.status='1' $cond order by y.id desc  "; 
  $result=mysqli_query($con,$sql);
$i=1;
 while($fetch=mysqli_fetch_object($result))
                          {

	
$lineData = array($i,$fetch->model_name,$fetch->uom,$fetch->qty,$fetch->rate,$fetch->discount,$fetch->discount_rate,$fetch->before_discount_wog,$fetch->after_discount_wog,$fetch->total_discount_wog,$fetch->gst,$fetch->before_discount_wg,$fetch->after_discount_wg,$fetch->total_discount_wg);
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
unlink($filename);
exit();
										
} 

?>