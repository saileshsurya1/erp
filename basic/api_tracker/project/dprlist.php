<?php require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();
$result   =array();

 ?>

<?php 

if(isset($_POST['emplyID']) ){

     $emplyID   = $_POST['emplyID'];

     $totemoId = array("1","2","16","215","8","74","90","392","202");

  if(in_array( $emplyID , $totemoId)) 

   {
 
             $test = "SELECT DISTINCT z.pname,x.unique_id,x.*, x.id as viewid,x.dpr_value, x.approve,x.created_on as report_date,d.fullname, f.spname FROM `prj_dpr_work` x , `prj_dpr_subwork` y, `prj_project` z, `mstr_emp` d, `prj_subproject` f WHERE x.report_submit_by = d.id AND x.unique_id = y.unique_id AND y.project_name = z.id AND y.sub_prj_id = f.id AND x.status ='1' ORDER BY x.`id` DESC ";

             $result = mysqli_query($con,$test);
             $cou = mysqli_num_rows($result);

    }

     else{

           $usid =  $emplyID ;

             $test = "SELECT DISTINCT z.pname,x.unique_id, x.id as viewid,x.*,x.created_on as report_date,d.fullname, e.pmid as approval_id, f.spname FROM `prj_dpr_work` x , `prj_dpr_subwork` y, `prj_project` z, `mstr_emp` d , `prj_dpr_pm` e, `prj_subproject` f, `prj_manpower` g, `prj_order` h WHERE x.unique_id = e.unique_id AND x.report_submit_by = d.id AND x.unique_id = y.unique_id AND y.project_name = z.id AND y.sub_prj_id = f.id AND x.status ='1' AND g.`prj_id` = h.`id` AND h.project_name = z.id AND (x.report_submit_by = $usid OR e.pmid = $usid OR g.project_crdntr=$usid) ORDER BY x.`id` DESC ";

    $result = mysqli_query($con,$test);
      $cou = mysqli_num_rows($result);


        }

            


		 while($fetchs = mysqli_fetch_object($result))

			{
			
			array_push($response,$fetchs);

		    }

		    $response1['status']='success';
		    if($cou>0)
		    {

		    $response1['dpr_list']=$response;	
		  }else{
		  	$response1['dpr_list']=$response;

		  }

}else{


       $response1['status'] = 'failed';

	 $response1['message'] = 'DPR list not found';

	}
					

 echo json_encode($response1);

?>