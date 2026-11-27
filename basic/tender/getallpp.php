<?php
error_reporting(0);
 include("../config.php"); ?>

<?php
  if(isset($_POST['mtrl_id'])){
  $mtrl_id= $_POST['mtrl_id'];
  //echo $mtrl_id; 	
$yr=date("Y");
//$mtrl_id = $_POST['mtrl_id_lpp'];

 $mtrl_fetch = mysqli_query($con,"SELECT MAX(L.created_on) as yy FROM (SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$mtrl_id' UNION SELECT s.created_on FROM pur_rate_request s,pur_rate_request_materials t WHERE s.unique_id=t.unique_id AND s.no_of_stgs=s.current_no_of_stages and s.status='1' and t.material_id='$mtrl_id' ) as L  ORDER BY L.created_on DESC "); 
//echo "SELECT MAX(L.created_on)as yy FROM (SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$mtrl_id' UNION SELECT s.created_on FROM pur_rate_request s,pur_rate_request_materials t WHERE s.unique_id=t.unique_id AND s.no_of_stgs=s.current_no_of_stages and s.status='1' and t.material_id='$mtrl_id' ) as L  ORDER BY L.created_on DESC"; 

if($rw = mysqli_num_rows($mtrl_fetch) > 0){

   $fetchp2=mysqli_fetch_object($mtrl_fetch);
   // echo $fetchp2->yy; 


   $rate_ft = mysqli_query($con,"SELECT a.id,a.matid,a.rate,z.created_on,z.supl_name,z.prj_id FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.created_on='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$mtrl_id' UNION SELECT t.id,t.material_id,t.rate,s.created_on,s.supplier,s.prj_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.unique_id=t.unique_id and s.created_on='$fetchp2->yy' and s.no_of_stgs=s.current_no_of_stages and t.material_id='$mtrl_id'");
   //echo "SELECT a.id,a.matid,a.rate,z.created_on,z.supl_name,z.prj_id FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.created_on='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$mtrl_id' UNION SELECT t.id,t.material_id,t.rate,s.created_on,s.supplier,s.prj_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.unique_id=t.unique_id and s.created_on='$fetchp2->yy' and s.no_of_stgs=s.current_no_of_stages and t.material_id='$mtrl_id'";
   $rt=mysqli_fetch_object($rate_ft);
   echo json_encode( array('rate' =>$rt->rate,'date'=>$rt->created_on,'supplier'=>$rt->supl_name,'project'=>$rt->prj_id ));
   //echo $rt->rate.'#'.$rt->created_on.'#'.$rt->supl_name.'#'.$rt->prj_id;

}

 
}
?>
