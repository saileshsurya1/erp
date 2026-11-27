<?php 
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
include_once '../../approvalmatrixfunction.php';

$data = json_decode(file_get_contents("php://input"));
$ip_address = $_SERVER['REMOTE_ADDR'];

if( !empty($data->ftc_id)){    

     $ftc_id   = $data->ftc_id;

    $sql = "SELECT prj_mtrl_rtn_supp_svp.*,prj_transport.transport_name,prj_organisation.organisation,mstr_emp.fullname,
        prj_inventory.inventory_name,prj_supplier.supplier_name,prj_dispatch.unique_id AS dispatchUnique FROM prj_mtrl_rtn_supp_svp 
        LEFT JOIN prj_organisation ON prj_mtrl_rtn_supp_svp.orgId = prj_organisation.id 
        LEFT JOIN prj_transport ON prj_mtrl_rtn_supp_svp.transport = prj_transport.id 
        LEFT JOIN prj_inventory ON prj_mtrl_rtn_supp_svp.gdwnId = prj_inventory.id 
        LEFT JOIN mstr_emp ON prj_mtrl_rtn_supp_svp.created_by = mstr_emp.id 
        LEFT JOIN prj_supplier ON prj_mtrl_rtn_supp_svp.suplrId = prj_supplier.id 
        LEFT JOIN prj_dispatch ON (prj_mtrl_rtn_supp_svp.invNo = prj_dispatch.inv_no  AND prj_dispatch.status = '1' ) 
        WHERE prj_mtrl_rtn_supp_svp.id = '$ftc_id'";

    $result = mysqli_query($con,$sql);
    
    $sql2 = "SELECT prj_rtn_supp_mtrl_list_svp.*,prj_material.material_name FROM prj_rtn_supp_mtrl_list_svp 
    INNER JOIN prj_material ON prj_rtn_supp_mtrl_list_svp.mat_id = prj_material.id 
    WHERE prj_rtn_supp_mtrl_list_svp.req_id='$ftc_id'";

    $result2 = mysqli_query($con,$sql2);
    
    $sql3 = "SELECT prj_rtrn_supp_trail_svp.*,mstr_emp.fullname FROM prj_rtrn_supp_trail_svp 
    INNER JOIN mstr_emp ON prj_rtrn_supp_trail_svp.created_by = mstr_emp.id 
    WHERE prj_rtrn_supp_trail_svp.req_id='$ftc_id'";

    $result3 = mysqli_query($con,$sql3);

	

     
$response = array();
$response2 = array();
$response3 = array();
$data1 = array();
$data2 = array();
            


    		 while($fetchs = mysqli_fetch_object($result))
    		{
                $emp_host = $fetchs->created_by;
                $emp_name = getAllemployeedetails($con, $emp_host);
                $data1['created_by_name'] = $emp_name;
                $data1['id'] = $fetchs->id;
                $data1['created_date'] = $fetchs->created_date;
                $data1['orgId'] = $fetchs->orgId;
                $data1['suplrId'] = $fetchs->suplrId;
                $data1['gdwnId'] = $fetchs->gdwnId;
                $data1['invNo'] = $fetchs->invNo;
                $data1['unq'] = $fetchs->unq;
                $data1['bags'] = $fetchs->bags;
                $data1['transport'] = $fetchs->transport;
                $data1['mode'] = $fetchs->mode;
                $data1['vehicle'] = $fetchs->vehicle;
                $data1['consgn'] = $fetchs->consgn;
                $data1['dsptch_from'] = $fetchs->dsptch_from;
                $data1['req_date'] = $fetchs->req_date;
                $data1['dsptch_contact'] = $fetchs->dsptch_contact;
                $data1['dsptch_to'] = $fetchs->dsptch_to;
                $data1['arrvl_date'] = $fetchs->arrvl_date;
                $data1['dsptch_to_cntct'] = $fetchs->dsptch_to_cntct;
                $data1['frght_amnt'] = $fetchs->frght_amnt;
                $data1['frght_type'] = $fetchs->frght_type;
                $data1['advnc_amnt'] = $fetchs->advnc_amnt;
                $data1['final_amnt'] = $fetchs->final_amnt;
                $data1['arrvl_last_date'] = $fetchs->arrvl_last_date;
                $data1['trns_status'] = $fetchs->trns_status;
                $data1['created_by'] = $fetchs->created_by;
                $data1['transport_name'] = $fetchs->transport_name;
                $data1['organisation'] = $fetchs->organisation;
                $data1['appr_stat'] = $fetchs->appr_stat;
                $data1['inventory_name'] = $fetchs->inventory_name;
                $data1['supplier_name'] = $fetchs->supplier_name;
    		    array_push($response,$data1);
    	    }
		    $i= 0;
		    while($fetchs1 = mysqli_fetch_object($result2))
			{
				 $sqq = "SELECT SUM(`rtrnqty`)AS asignQty FROM `prj_rtn_supp_mtrl_assgn_list_svp` WHERE `material` = '$fetchs1->mat_id' AND `req_id` = '$ftc_id'";
                    $asignQry = mysqli_query($con,$sqq);
                    $asignResults = mysqli_fetch_object($asignQry);
			
			    //array_push($response2,$fetchs1);
			    $response2[$i]['material_id'] = $fetchs1->mat_id;
			    $response2[$i]['material_name'] = $fetchs1->material_name;
			    $response2[$i]['inv_qty'] = $fetchs1->inv_qty;
			    $response2[$i]['return_qty'] = $fetchs1->return_qty;
			    $response2[$i]['asignQty'] = $asignResults->asignQty;
			    $response2[$i]['pending'] = $asignResults->asignQty - $fetchs1->return_qty;
			    
			    $i++;
		    }
             while($fetchs3 = mysqli_fetch_object($result3))
    		{
                $emp_host = $fetchs3->created_by;
                $emp_name = getAllemployeedetails($con, $emp_host);
                $data2['id'] = $fetchs3->id;
                $data2['req_id'] = $fetchs3->req_id;
                $data2['action'] = $fetchs3->action;
                $data2['created_by'] = $fetchs3->created_by;
                $data2['created_at'] = $fetchs3->created_at;
                $data2['dtlmsg'] = $fetchs3->dtlmsg;
                $data2['status'] = $fetchs3->status;
                $data2['stage'] = $fetchs3->stage;
                $data2['hold_days'] = $fetchs3->hold_days;
                $data2['hold_end_dt'] = $fetchs3->hold_end_dt;
                $data2['ip_address'] = $ip_address;
                $data2['group_id'] = $fetchs3->group_id;
                $data2['fullname'] = $emp_name;
    		    array_push($response3,$data2);
    	    }
		    

        $response1['status']='success';
		    $response1['mtrl_rtn_dtls']=$response;	
		    $response1['mtrl_rtn_mtrls']=$response2;
		    $response1['appr_trail']=$response3;	
		 

}else{


       $response1['status'] = 'failed';

	 $response1['message'] = 'List not found';

	}
					

 echo json_encode($response1);

?>