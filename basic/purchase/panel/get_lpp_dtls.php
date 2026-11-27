<?php include("../../config.php");?>
<?php
if(isset($_POST['prj_id'])) {
  $prj_id = $_POST['prj_id'];
  $mtr_id = $_POST['mtr_id'];
  
  $mtrl_fetch = mysqli_query($con,"SELECT MAX(L.created_on) as yy FROM (SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and z.prj_id = $prj_id and a.matid='$mtr_id' UNION SELECT s.created_on FROM pur_rate_request s,pur_rate_request_materials t WHERE s.unique_id=t.unique_id AND s.no_of_stgs=s.current_no_of_stages and s.status='1' and s.prj_id = $prj_id and t.material_id='$mtr_id' ) as L  ORDER BY L.created_on DESC "); 
    
  //if($rw = mysqli_num_rows($mtrl_fetch) > 0){

    $fetchp2=mysqli_fetch_object($mtrl_fetch);
       // echo $fetchp2->yy; 


    $rate_ft = mysqli_query($con,"SELECT a.id,a.matid,a.rate,z.created_on,z.supl_name,z.prj_id FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.created_on='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and z.prj_id = $prj_id and a.matid='$mtr_id' UNION SELECT t.id,t.material_id,t.rate,s.created_on,s.supplier,s.prj_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.unique_id=t.unique_id and s.created_on='$fetchp2->yy' and s.no_of_stgs=s.current_no_of_stages and s.prj_id = $prj_id and t.material_id='$mtr_id'");
       
    $rt=mysqli_fetch_object($rate_ft);

    if(isset($rt->rate)){
      $lpp_vlu = $rt->rate;
    }else{
      $lpp_vlu = "";
    }

    if(isset($rt->created_on)){
      $lpp_dt = $rt->created_on;
    }else{
      $lpp_dt = "";
    }

    if(isset($rt->supl_name)){
      $spl_nm = $rt->supl_name;
    }else{
      $spl_nm = "";
    }
  echo $lpp_vlu.'*'.$lpp_dt.'*'.$spl_nm;
  //}
  
   
} 
?>