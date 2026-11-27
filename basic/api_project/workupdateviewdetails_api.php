<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if( !empty($data->dpr_id) && !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 

    $folderPathmat         = "public_html/basic/project/panel/local_material_receipt";
    $folderPathothr         = "public_html/basic/project/panel/other_receipt";
    $dpr_id = $data->dpr_id; 
    $dprviewdetailsList=array();
    $dprviewmatdetailsList=array();
    $dprviewdpicetailsList=array();
    $dprviewissuedetailsList=array();
    $dprviewexpdetailsList=array();
    $dprviewprjdetailsList=array();
    $dprviewexpncdetailsList=array();
    $dprviewremarksdetailsList=array();
    $prjdata=array();
    $expencedata=array();
    $fetchmatdata=array();
    $fetchpicdata=array();
    $issuedata=array();
    $expnc=array();
    $remarksdata=array();

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

         $sql="SELECT dpr_value,remarks,unique_id FROM `prj_dpr_work` WHERE `id` = $dpr_id AND `status` = '1'";
         $res = mysqli_query($con,$sql);
         $resultset = $res -> fetch_all(MYSQLI_ASSOC);
         $work_val = $resultset[0]['dpr_value'];
         $unique_id = $resultset[0]['unique_id'];

         if($work_val == 'yes'){
            $i =0;
            $j = 1;


            $sqlwrkval="SELECT x.*,y.*,d.sub_work as su,z.distname,a.blockname,b.gpname,c.villagename,d.habitat,d.work_remark,d.*,e.sub_bms,f.vendor_name FROM `prj_dpr_work` x , `prj_project` y, `prj_district` z, `prj_block` a, `prj_gpanchayat` b, `prj_village` c, `prj_dpr_subwork` d, `prj_sub_bms` e, `prj_vendor` f WHERE x.id = $dpr_id AND x.unique_id = d.unique_id AND d.project_name = y.id AND d.did = z.id AND d.bid = a.id AND d.gid=b.id AND d.vid=c.id AND d.sub_work = e.id AND d.vendor_name = f.id AND x.status='1'";

            $sql_fetch = mysqli_query($con,$sqlwrkval);

            while($row = mysqli_fetch_assoc($sql_fetch)){
            $dprviewdetailsList[$i] = array_merge($dprviewdetailsList,$row);

                $subwrk=$row['su'];
                $habitat=$row['habitat'];
                
                
                $sqlfetchmat="SELECT z.*,a.* FROM `prj_dpr_work` x , `prj_dpr_material` z, `prj_material` a WHERE x.`id` = $dpr_id AND z.`sub_work` = $subwrk AND x.`unique_id` = z.`unique_id` AND z.`material_name` = a.`id` AND x.`status`='1'";
                $sql_fetchm = mysqli_query($con,$sqlfetchmat);
                $fetchmatdata=$sql_fetchm -> fetch_all(MYSQLI_ASSOC);
                //$dprviewmatdetailsList[$i] = array_merge($dprviewmatdetailsList,$fetchmatdata);

                   
                $sqlpic="SELECT z.* FROM `prj_dpr_work` x , `prj_dpr_sitepic` z WHERE x.`id` = $dpr_id AND z.`site_name` = '$habitat' AND x.`unique_id` = z.`unique_id` AND x.`status`='1'";
                $sql_fetchpic = mysqli_query($con,$sqlpic);
                $fetchpicdata=$sql_fetchpic -> fetch_all(MYSQLI_ASSOC);
                //$dprviewdpicetailsList[$i] = array_merge($dprviewdpicetailsList,$fetchpicdata);
                     

            }
            $issues="SELECT x.*,y.* FROM `prj_dpr_site_issue` x , `prj_dpr_work` y WHERE y.id=$dpr_id AND x.unique_id = y.unique_id AND x.status='1' ";
            $sql_fetchise = mysqli_query($con,$issues);
            $issuedata=$sql_fetchise -> fetch_all(MYSQLI_ASSOC);
            //$dprviewissuedetailsList[$i] = array_merge($dprviewissuedetailsList,$issuedata);
      
            $sqlexp="SELECT x.*,y.* FROM `prj_dpr_expense` x , `prj_dpr_work` y WHERE y.id=$dpr_id AND x.unique_id = y.unique_id AND x.status='1' ";
            $sql_fetchexp = mysqli_query($con,$sqlexp);
            $expnc = $sql_fetchexp -> fetch_all(MYSQLI_ASSOC);
            //$dprviewexpdetailsList[$i] = array_merge($dprviewexpdetailsList,$expnc);
       

         }else{
            $prjsql="SELECT x.`reason`, z.`pname` FROM `prj_dpr_work` x, `prj_dpr_subwork` y, `prj_project` z WHERE x.`id` = $dpr_id AND x.`unique_id` = y.`unique_id` AND y.`project_name` = z.`id` AND x.`status` = '1' ";
            $prj = mysqli_query($con,$prjsql);
            $prjdata = $prj -> fetch_all(MYSQLI_ASSOC);
            //$dprviewprjdetailsList[$i] = array_merge($dprviewprjdetailsList[$i],$prjdata);
         

            $sqlexpence="SELECT x.*,y.* FROM `prj_dpr_expense` x , `prj_dpr_work` y WHERE y.`id`=$dpr_id AND x.`unique_id` = y.`unique_id` AND x.`status`='1' ";
            $sql_fetchexp = mysqli_query($con,$sqlexpence);
            $expencedata=$sql_fetchexp -> fetch_all(MYSQLI_ASSOC);
            //$dprviewexpncdetailsList[$i] = array_merge($dprviewexpncdetailsList[$i],$expencedata);

         }
         $remarks="SELECT * from prj_dpr_aprrove where prjm_id='$unique_id'";
         $resultapp = mysqli_query($con,$remarks);
         $remarksdata=$resultapp -> fetch_all(MYSQLI_ASSOC);
         //$dprviewremarksdetailsList[$i] = array_merge($dprviewremarksdetailsList,$remarksdata);


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['workdeatils'] = $dprviewdetailsList;
        $result['materialdetails'] = $fetchmatdata;
        $result['mat_picturedetails'] = $fetchpicdata;
        $result['issuedetails'] = $issuedata;
        $result['expencedetails'] = $expnc;
        $result['projectdetails_no'] = $prjdata;
        $result['expencedetail_no'] = $expencedata;
        $result['remarksdata'] = $remarksdata;
        $result['materialpath'] = $folderPathmat;
        $result['otherpath'] = $folderPathothr;
        //$result['query'] = $i;
        }else{
                http_response_code(401);
                $result['status'] = "401";
                $result['message'] = "Credential mis Matched.";    
            } 
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>