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
$filename = "price_listdata_report_sheet.csv";

$file = fopen($filename,"w");

      $lineData = array("","","","",""," "," "," ","Transportation Charge","","","","FOR RATE ACTUAL PRICE","","","","OFFER  PRICE- FOR AT SITE","","","");
    fputcsv($file,$lineData);                  

    $lineData = array("Sl No","Material","Uom","Rate","Vary By","Current rate","Offer Rate","Offer Hike","200 Km","400 Km","600 Km","800 Km","200 Km","400 Km","600 Km","800 Km","200 Km","400 Km","600 Km","800 Km");
    fputcsv($file,$lineData);


  $sql="SELECT x.model_name,x.id as pid,y.*,z.attachment,z.approved_date FROM `crmwtp_product_details` x,crmwtp_price_list_details y,crmwtp_price_list z WHERE z.`id` = '$pid' and x.id=y.material_id and y.price_request_id=z.id and z.request_status='3' and z.status='1' $cond order by y.id desc  "; 
  $result=mysqli_query($con,$sql);
$i=1;
 while($fetch=mysqli_fetch_object($result))
                          {

	
$lineData = array($i,$fetch->model_name,$fetch->uom,$fetch->rate,$fetch->vary_by,$fetch->crate,$fetch->offer_rate,$fetch->offer_hike,$fetch->transport_1st,$fetch->transport_2nd,$fetch->transport_3rd,$fetch->transport_4th,$fetch->for_rate1st_transport,$fetch->for_rate2nd_transport,$fetch->for_rate3rd_transport,$fetch->for_rate4th_transport,$fetch->offer_rate1st_transport,$fetch->offer_rate2nd_transport,$fetch->offer_rate3rd_transport,$fetch->offer_rate4th_transport);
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