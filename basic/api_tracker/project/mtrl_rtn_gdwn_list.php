<?php 

header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");

require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();
$result   =array();

 ?>

<?php 

if(isset($_POST['emplyID']) ){

     $emplyID   = $_POST['emplyID'];

     $result = mysqli_query($con,"SELECT x.`id`,x.`pmr_no`,x.`date_req`, y.`pname`,z.`spname`, d.`fullname`, e.`vendor_name`, f.`sub_bms`,x.`first_stage_aprrove`,x.`unique_id` FROM `prj_mtrl_rtrn_gdwn` x, `prj_project` y, `prj_subproject` z, `mstr_emp` d, `prj_vendor` e, `prj_sub_bms` f WHERE x.`prj_id` = y.`id` AND x.`sp_id` = z.`id` AND x.`vndr_id` = e.`id` AND x.`bms` = f.`id` AND x.`rspn_by_id` = d.`id` ORDER BY x.`created_on`");
		$cou = mysqli_num_rows($result);

     

            


		 while($fetchs = mysqli_fetch_object($result))

			{
				if($fetchs->first_stage_aprrove == '1'){
                          $status= "Approved";
                          $color='green';
                        }
                          if($fetchs->first_stage_aprrove == '2'){
                          $status= "Recheck";
                          $color='orange';
                        }
                        if($fetchs->first_stage_aprrove == '0'){
                          $status= "Pending";
                          $color='orange';
                        }
                         
                        if($fetchs->first_stage_aprrove == '3'){
                          $status= "Rejected";
                           $color='red';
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

	 $response1['message'] = 'Material rtn to godown list not found';

	}
					

 echo json_encode($response1);

?>