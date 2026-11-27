<?php 
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
include_once('../../approvalmatrixfunction.php');

$data = json_decode(file_get_contents("php://input"));

if( !empty($data->emplyID)){    

     $emplyID   = $data->emplyID;

    $sql = "SELECT x.id, x.req_date, x.created_date, x.appr_stat, x.stage, x.created_by, x.orgId, o.organisation,
            i.inventory_name,s.supplier_name FROM prj_mtrl_rtn_supp_svp x
            INNER JOIN prj_organisation o ON x.orgId = o.id 
            INNER JOIN prj_inventory i ON x.gdwnId = i.id 
            INNER JOIN prj_supplier s ON x.suplrId = s.id 
            WHERE x.created_by = '$emplyID'";

    $result = mysqli_query($con,$sql);

		$cou = mysqli_num_rows($result);
		

     
$response = array();
            


        while($fetchs = mysqli_fetch_object($result))

        {

            $table     = 'prj_rtrn_supp_trail_svp';
            $fieldname = 'req_id';
            $refid     = $fetchs->id;
            $getfield  = 'action';
            $statuscol = 'status';

            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

            $get_emp_ser_regt_data = mysqli_fetch_assoc(mysqli_query($con,
                "SELECT prj_id AS project_id, subprj_id AS subproject_id 
                FROM hr_employee_service_register 
                WHERE emp_name = '$emplyID'"));

            $menuurl  = "inventory/Material-Return-To-Supplier/vw_mtrl_rtrn.php";
            $menuid   = getMenuById($con, $menuurl);

            $stage_no = $fetchs->stage;       
            $stat     = $fetchs->appr_stat;   
            $empid    = $fetchs->created_by;  
            $emp_name = getAllemployeedetails($con, $empid);
            $org_id   = $fetchs->orgId;       

            $deptid         = getdeptid($con, $empid);
            $request_amount = "";
            $getfield_id    = 'created_by';
            $tblid          = 'id';
            $stage_nm       = "stage";
            $maintable      = "prj_mtrl_rtn_supp_svp";
            $maintable_status = "appr_stat";
            $maintable_stage  = "stage";
            $group_id_name  = "group_id";
            $prj_id         = (int) $get_emp_ser_regt_data['project_id'];
            $sub_prj_id     = (int) $get_emp_ser_regt_data['subproject_id'];

            $where    = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
            $group_id = getDbResult($con, 'group_id', $table, $where);

            if ($stat == 0 || $stat == 2) {
                $datas = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $sub_prj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $group_id, $maintable, $maintable_status, $maintable_stage);
            } else {
                $datas = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
            }

            $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);


            $fetchs->stageremark = $stageremark;  
            $fetchs->status      = $status;       
            $fetchs->datas        = $datas;
            $fetchs->empid       = $empid;
            $fetchs->emp_name    = $emp_name;
            

            array_push($response, $fetchs);
            
           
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