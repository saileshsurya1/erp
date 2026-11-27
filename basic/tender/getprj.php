<?php
error_reporting(0);
 include("../config.php"); ?>

<?php
  if(isset($_POST['prj_id']) && isset($_POST['mtrl_id'])){
  $prj_id= $_POST['prj_id'];
  //echo $prj_id; 
  $mtrl_id = $_POST['mtrl_id'];
  //echo $mtrl_id;
  	
$yr=date("Y");

 $prj_fetch = mysqli_query($con,"SELECT MAX(L.created_on) as yy FROM (SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and z.prj_id='$prj_id' and  a.matid='$mtrl_id' UNION SELECT s.created_on FROM pur_rate_request s,pur_rate_request_materials t WHERE s.unique_id=t.unique_id AND s.no_of_stgs=s.current_no_of_stages and s.status='1' and s.prj_id='$prj_id' and t.material_id='$mtrl_id' ) as L  ORDER BY L.created_on DESC "); 


if($rw = mysqli_num_rows($prj_fetch) > 0){

   $fetchp=mysqli_fetch_object($prj_fetch);
   // echo $fetchp2->yy; 


   $rate_ftp = mysqli_query($con,"SELECT a.id,a.matid,a.rate,z.created_on,z.supl_name,z.prj_id FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.created_on='$fetchp->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and z.prj_id='$prj_id' and  a.matid='$mtrl_id' UNION SELECT t.id,t.material_id,t.rate,s.created_on,s.supplier,s.prj_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.unique_id=t.unique_id and s.created_on='$fetchp->yy' and s.no_of_stgs=s.current_no_of_stages and s.prj_id='$prj_id' and t.material_id='$mtrl_id'");
   $rt=mysqli_fetch_object($rate_ftp);
   echo json_encode( array('ratep' =>$rt->rate,'datep'=>$rt->created_on,'supplierp'=>$rt->supl_name,'projectp'=>$rt->prj_id ));
   //echo $rt->rate.'#'.$rt->created_on.'#'.$rt->supl_name.'#'.$rt->prj_id;

}

 
}
?>