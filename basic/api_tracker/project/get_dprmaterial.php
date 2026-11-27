<?php require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();
$result   =array();

 ?>

<?php 

if(isset($_POST['project_id']) && isset($_POST['subproject_id']) && isset($_POST['habitat-id']) && isset($_POST['subbms'])&& isset($_POST['vendor_name'])){

     $pid           = $_POST['project_id'];
     $sp_id         = $_POST['subproject_id'];
     $hab_nmd       = $_POST['habitat-id'];
     $id            = $_POST['subbms'];
     $vndrn         = $_POST['vendor_name'];


    $qry = mysqli_query($con,"SELECT SUM(y.`qty`) as asqty FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`vendor_id` = '$vndrn' AND x.`unique_id` = y.`unique_id` AND y.`habitat` = '$hab_nmd' AND y.`bms` = '$id' ");

            $ftch_qry = mysqli_fetch_object($qry);



            if(isset($ftch_qry->asqty)){

            	$add_qt = $ftch_qry->asqty;

            }else{

            	$add_qt = "0";

            }

	                          

   $sql_fetchs = mysqli_query($con,"SELECT DISTINCT z.* FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_material` z, `prj_order` a WHERE x.`project_name` = a.`id` AND a.`project_name` = $pid AND x.`sp_id` = $sp_id AND x.`sub_work_new` = $id AND x.`unique_id` = y.`unique_id` AND y.`material_name` = z.`id` ");


	if(mysqli_num_rows($sql_fetchs) > 0) 

	{

		 while($fetchs = mysqli_fetch_object($sql_fetchs))

			{

		
			$result['material_name']= $fetchs->material_name;
			$result['uom']= $fetchs->uom;


	$mt_qry = mysqli_query($con,"SELECT qty FROM prj_material_info WHERE sub_id = '$sp_id' AND sub_work_new = '$id' AND material_name = '$fetchs->id' AND aprv_status='1' ");

	$ft_mt = mysqli_fetch_object($mt_qry);

	$aqty = $ft_mt->qty; 
       $mix_qty = $add_qt*$aqty;

       		$result['total_Qty']= $mix_qty;


			array_push($response,$result);

		    }


		    $response1['status']='success';

		    $response1['dprmaterial_list']=$response;

	}else{

		$response1['status'] = 'failed';

		$response1['message'] = 'material number  not found';
	}

}else{


       $response1['status'] = 'failed';

	 $response1['message'] = 'material number  not found';

	}
					

 echo json_encode($response1);

?>