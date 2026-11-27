<?php 
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';

$data = json_decode(file_get_contents("php://input"));

if( !empty($data->emplyID)){    

     $emplyID   = $data->emplyID;

    $sql = "SELECT prj_mtrl_rtn_supp_svp.id,prj_mtrl_rtn_supp_svp.req_date,prj_mtrl_rtn_supp_svp.created_date,prj_organisation.organisation,
            prj_inventory.inventory_name,prj_supplier.supplier_name,prj_mtrl_rtn_supp_svp.appr_stat FROM prj_mtrl_rtn_supp_svp 
            INNER JOIN prj_organisation ON prj_mtrl_rtn_supp_svp.orgId = prj_organisation.id 
            INNER JOIN prj_inventory ON prj_mtrl_rtn_supp_svp.gdwnId = prj_inventory.id 
            INNER JOIN prj_supplier ON prj_mtrl_rtn_supp_svp.suplrId = prj_supplier.id 
            WHERE prj_mtrl_rtn_supp_svp.created_by = '$emplyID' AND prj_mtrl_rtn_supp_svp.appr_stat = '0' OR prj_mtrl_rtn_supp_svp.appr_stat = '3'";

    $result = mysqli_query($con,$sql);

		$cou = mysqli_num_rows($result);

     
$response = array();
            


		 while($fetchs = mysqli_fetch_object($result))

			{
				if($fetchs->appr_stat == '1'){
                          $status= "Approved";
                          $color='green';
                        }
                        if($fetchs->appr_stat == '0'){
                          $status= "Pending";
                           $color='orange';
                        }
                         
                        if($fetchs->appr_stat == '2'){
                          $status= "Rejected";
                           $color='red';
                        } 
                          if($fetchs->appr_stat == '3'){
                          $status= "1st Stage Approved";
                           $color='orange';
                        }
             	$fetchs->status=$status;
             	$fetchs->color=$color;
			
			array_push($response,$fetchs);

		    }

		    
		    if($cou>0)
		    {
        $response1['status']='success';
		    $response1['mtrl_rtn_list']=$response;	
		  }else{
        $response1['status']='failed';
		  	$response1['mtrl_rtn_list']=[];

		  }

}else{


       $response1['status'] = 'failed';

	 $response1['message'] = 'List not found';

	}
					

 echo json_encode($response1);

?>