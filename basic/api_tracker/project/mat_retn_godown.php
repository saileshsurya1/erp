<?php require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();
$result   =array();

 ?>

<?php 

if(isset($_POST['project_id']) && isset($_POST['subproject_id'])  && isset($_POST['subbms'])&& isset($_POST['vendor_name'])&& isset($_POST['godown'])&& isset($_POST['orgn_id'])){

     $id           = $_POST['project_id'];
     $spid         = $_POST['subproject_id'];
     $bms_id       = $_POST['subbms'];
     $vndr_id      = $_POST['vendor_name'];
     $godown       = $_POST['godown'];
     $orgn_id      = $_POST['orgn_id'];

    $qry = mysqli_query($con,"SELECT x.`material_name`,x.`id`, x.`uom` FROM `prj_material` x, `prj_material_info` y, `prj_order` z WHERE y.`project_id` = z.`id` AND z.`project_name` = $id AND y.`sub_id` = $spid AND y.`sub_work_new` = '$bms_id' AND y.`material_name` = x.`id` ");

            

if(mysqli_num_rows($qry) > 0) 

	{

		 while($fetchs = mysqli_fetch_object($qry))

			{
			$result['material_id']= $fetchs->id;
			$result['material_name']= $fetchs->material_name;
			$result['uom']= $fetchs->uom;


	   $query_chk2="SELECT * FROM `prj_vendor_stock` WHERE  `material_id`='$fetchs->id'  and `org_id`='$orgn_id' and `vendor_id`='$vndr_id' and prj_id='$id' and `subprj_id`='$spid'and `bms_id`='$bms_id' and status='1' ";

                    $result_chk2=mysqli_query($con , $query_chk2);

                    $row_chk2=mysqli_fetch_object($result_chk2);

                    $row_chk3 = mysqli_num_rows($result_chk2);

             if($row_chk3>0) {

             	$stock_qty=$row_chk2->stock_qty;

             }else{

             	$stock_qty=0;

             }
            
       		$result['stock_qty']=  $stock_qty;

			array_push($response,$result);

		    }

		    $response1['status']='success';

		    $response1['material_returnto_godown_list']=$response;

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