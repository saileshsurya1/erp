<?php require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();
$result   =array();

 ?>
  <?php
  if(isset($_POST['id']) ){

     $gid = $_POST['id'];
      $sql_fetchdata = mysqli_query($con,"SELECT x.*,y.organisation,y.id as organisation_id,z.vendor_name,z.id as vend_id,a.inventory_name,a.id as inv_id,b.fullname,p.pname,p.id as prj_id,s.spname,s.id as subprj_id,sb.sub_bms,sb.id as bms_id FROM `prj_mtrl_rtrn_gdwn` x,prj_organisation y,prj_vendor z,prj_inventory a,mstr_emp b,prj_project p,prj_subproject s,prj_sub_bms sb WHERE x.`id` = '$gid'  AND y.`id` = x.`orgn_id` AND z.id=x.vndr_id AND a.id=x.godown_id AND b.id=x.rspn_by_id AND x.`prj_id`=p.`id` and x.`sp_id`=s.`id` and x.`bms`=sb.`id` "); 
      $row = mysqli_fetch_object($sql_fetchdata);

    $response1['status']='success';
    
     $response1['pmr_no']=$row->pmr_no;
     $response1['organisation']=$row->organisation;
     $response1['pname']=$row->pname;
     $response1['date_req']=$row->date_req;
     $response1['vendor_name']=$row->vendor_name;
     $response1['spname']=$row->spname;
     $response1['fullname']=$row->fullname;
     $response1['inventory_name']=$row->inventory_name;
     $response1['sub_bms']=$row->sub_bms;
     $response1['organisation_id']=$row->organisation_id;
     $response1['vend_id']=$row->vend_id;
     $response1['inv_id']=$row->inv_id;
     $response1['prj_id']=$row->prj_id;
     $response1['subprj_id']=$row->subprj_id;
     $response1['bms_id']=$row->bms_id;
     $response1['unique_id']=$row->unique_id;
     $response1['vhcl_no']=$row->vhcl_no;
     $response1['drvr_nm']=$row->drvr_nm;
     $response1['drvr_no']=$row->drvr_no;

     

     //Material list fetch

    $sql_fetchs = mysqli_query($con,"SELECT y.`stock_qty`,y.`returned_qty`,y.`balance_qty`, z.`material_name`,z.id as mat_id,z.`uom`,x.`godown_id`,x.`orgn_id` FROM `prj_mtrl_rtrn_gdwn` x, `prj_mtrl_rtrn_gdwn_dtl` y, `prj_material` z WHERE x.`id` = $gid AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = z.`id` ");


	$cou = mysqli_num_rows($sql_fetchs);
        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
            
            $resultmat['mat_id']= $fetchs->mat_id;
			$resultmat['material_name']= $fetchs->material_name;
			$resultmat['uom']= $fetchs->uom;
			$resultmat['returned_qty']= $fetchs->returned_qty;
			$resultmat['balance_qty']= $fetchs->balance_qty;
			$resultmat['godown_id']= $fetchs->godown_id;
			$resultmat['orgn_id']= $fetchs->orgn_id;
            
            $query_chk2="SELECT prj_godown_stock.stock_qty as stq FROM `prj_godown_stock` WHERE `godown_id`='$fetchs->godown_id' AND `material_id`='$fetchs->mat_id'  and `org_id`='$fetchs->orgn_id' and status='1' ";
            $result_chk2=mysqli_query($con , $query_chk2);
            $row_chk2=mysqli_fetch_object($result_chk2);

                 if($row_chk2>0) {
                 	$stock_qty=$row_chk2->stq;
    
                 }else{
    
                 	$stock_qty="0";
    
                 }
            
       		$resultmat['stock_qty']=  $stock_qty;
        	array_push($response,$resultmat);
        }

        
         if($cou>0)
		   {

		    $response1['mtrl_rtn_list']=$response;	
		  }else{
		  	$response1['mtrl_rtn_list']=[];

		  }
		  //Approval history fetch
	 	$resultapp = mysqli_query($con,"SELECT x.approve_date,x.dtlmsg as reason_msg,y.fullname as emp_name,x.`status` from prj_mtrl_rtn_gdwn_aprrove x, mstr_emp y  where prjm_id='$gid' AND x.`approve_by`=y.`id`");
	 	$cou2 = mysqli_num_rows($resultapp);
        while($ftchappv = mysqli_fetch_object($resultapp)){

        	if($ftchappv->status == '0'){
                  $status= "Raised";
                  $color='orange';
                }
                if($ftchappv->status == '1'){
                  $status= "Approved";
                  $color='green';
                }
                if($ftchappv->status == '3'){
                  $status= "Recheck";
                  $color='orange';
                }
                if($ftchappv->status == '4'){
                  $status= "Rejected";
                  $color='red';
                }
                  
             	$ftchappv->status=$status;
             	$ftchappv->color=$color;

        	array_push($result,$ftchappv);
        }

         if($cou2>0)
		   {

		    $response1['apprv_trail_list']=$result;	
		  }else{
		  	$response1['apprv_trail_list']=[];

		  }


}
else{


   $response1['status'] = 'failed';

 $response1['message'] = 'Material rtn to supplier details list not found';

}
					

 echo json_encode($response1);
?>