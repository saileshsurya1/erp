<?php require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();
$result   =array();

 ?>
  <?php
  if(isset($_POST['id']) ){

    $ftc_id = $_POST['id'];
    $rtrn_qry = mysqli_query($con,"SELECT x.*,y.`supplier_name`,y.`id` as supl_id, DATE(x.`created_on`) as cdt, z.`transport_name`,z.`id` as trans_id, a.`inventory_name`,a.`id` as godown_id,p.`organisation`,p.`id` as orgid FROM `prj_mtrl_rtrn_splr` x, `prj_supplier` y, `prj_transport` z, `prj_inventory` a,`prj_organisation` p WHERE x.`id` = '$ftc_id' AND x.`suplr_id` = y.`id` AND x.`trns_id` = z.`id` AND x.`gdwn_id` = a.`id` AND x.`orgn_id`=p.`id`");
    $ftch_qry = mysqli_fetch_object($rtrn_qry);

    $response1['status']='success';
    
     $response1['date']=$ftch_qry->cdt;
     $response1['smrn_no']=$ftch_qry->smrn_no;
     $response1['supplier_name']=$ftch_qry->supplier_name;
     $response1['no_bags']=$ftch_qry->no_bags;
     $response1['inventory_name']=$ftch_qry->inventory_name;
     $response1['vhcl']=$ftch_qry->vhcl;
     $response1['cnsgn_no']=$ftch_qry->cnsgn_no;
     $response1['dsptch_frm']=$ftch_qry->dsptch_frm;
     $response1['req_date']=$ftch_qry->req_date;
     $response1['dsptch_frm_cntct']=$ftch_qry->dsptch_frm_cntct;
     $response1['dsptch_to']=$ftch_qry->dsptch_to;
     $response1['arrvl_date']=$ftch_qry->arrvl_date;
     $response1['dsptch_to_cntct']=$ftch_qry->dsptch_to_cntct;
     $response1['frght_amnt']=$ftch_qry->frght_amnt;
     $response1['frght_type']=$ftch_qry->frght_type;
     $response1['advnc_amnt']=$ftch_qry->advnc_amnt;
     $response1['final_amnt']=$ftch_qry->final_amnt;
     $response1['arrvl_last_date']=$ftch_qry->arrvl_last_date;
     $response1['trns_status']=$ftch_qry->trns_status;
     $response1['trns_name']=$ftch_qry->transport_name;
     $response1['mat_mode']=$ftch_qry->mode;
     $response1['supl_id']=$ftch_qry->supl_id;
     $response1['godown_id']=$ftch_qry->godown_id;
     $response1['trans_id']=$ftch_qry->trans_id;
     $response1['organisation_name']=$ftch_qry->organisation;
     $response1['organisation_id']=$ftch_qry->orgid;
     $response1['unq_id']=$ftch_qry->unique_id;

     //Material list fetch
	$sql_fetchs = mysqli_query($con,"SELECT y.`invc_no` as invoiceNumber,y.`uom`,y.`invc_qty` as inv_qty,y.`rtrn_qty` as return_qty, z.`material_name`,z.`id` as material_id FROM `prj_suplr_rtrn_dtls` y, `prj_material` z WHERE y.`unique_id` = '$ftch_qry->unique_id' AND y.`material_name` = z.`id` ");
	$cou = mysqli_num_rows($sql_fetchs);
        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {

        	array_push($response,$fetchs);
        }

        
         if($cou>0)
		   {

		    $response1['mtrl_rtn_list']=$response;	
		  }else{
		  	$response1['mtrl_rtn_list']=[];

		  }
		  //Approval history fetch
	 	$resultapp = mysqli_query($con,"SELECT x.approve_date,x.dtlmsg as reason_msg,y.fullname as emp_name,x.`status` from prj_mtrl_rtrn_splr_aprrove x, mstr_emp y  where prjm_id='$ftc_id' AND x.`approve_by`=y.`id`");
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