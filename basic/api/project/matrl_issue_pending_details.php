<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
include_once('../functions.php');

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id)){    

    $gid = $data->id; 
    $detailsList=array();
    $fetchmatdata=array();
    $result = array();
    $result1= array();
    $response=array();
    $response1=array();
    $result2=array();


 $sql_fetchdata = mysqli_query($con,"SELECT x.*,y.organisation,z.vendor_name,a.inventory_name,b.fullname FROM `prj_material_rqst` x,prj_organisation y,prj_vendor z,prj_inventory a,mstr_emp b,prj_mtrl_issue c,prj_mtrl_issue_details d WHERE  y.`id` = x.`orgn_id` AND z.id=x.vndr_id AND a.id=x.godown AND b.id=x.req_by AND c.unique_id=d.unique_id and c.id='$gid' and d.reqno=x.req_no "); 

  $row = mysqli_fetch_object($sql_fetchdata);

        $response1['status'] = "200";
        $response1['message'] = "Credential Matched.";
        $response1['req_no'] = $row->req_no;
        $response1['organisation'] = $row->organisation;
        $response1['vendor_name'] = $row->vendor_name;
        $response1['fullname'] = $row->fullname;
        $response1['inventory_name'] = $row->inventory_name;
        $response1['date_req'] = $row->date_req;
        

    $sql_fetchs = mysqli_query($con,"SELECT y.*, z.`material_name` FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y, `prj_material` z WHERE x.`id` = $gid AND x.`unique_id` = y.`unique_id` AND y.`matid` = z.`id` ");

               
        $i = 1;
                       
                        
   while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 



             $result1['reqno']= $fetchs->reqno; 
             $result1['material_name']= $fetchs->material_name;
             $result1['stock_godown']=  $fetchs->stock_godown; 
             $result1['reqd_qty']= $fetchs->reqd_qty;
             $result1['issued_qty']= $fetchs->issued_qty;

             array_push($response,$result1);

          }
          
          
         
         $response1['material_details']=$response;

         


 $qry2 = mysqli_query($con,"SELECT drvr_nm,vhcl_no,drvr_nmbr FROM prj_mtrl_issue WHERE id = '$gid' ");

 $ftc2 = mysqli_fetch_object($qry2);    


                     $response1['drvr_nm'] =$ftc2->drvr_nm;
                       
                     $response1['drvr_nmbr']  =$ftc2->drvr_nmbr; 
                       
                     $response1['vhcl_no']  =$ftc2->vhcl_no; 
                                          

                    


}
else{
    $response1['status'] = "400";
    $response1['message'] = "Data is incomplete.";
}

    echo json_encode($response1);

?>