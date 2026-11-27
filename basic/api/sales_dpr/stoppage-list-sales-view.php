<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));
if(!empty($data->user_id) && !empty($data->auth) && !empty($data->date)){    
    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $date = $data->date; 
    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    $resultset = array();
    if($count1 > 0){ 
     $sql = "SELECT 
    api_user_location.id,
    api_user_location.date,
    api_user_location.latitude,
    api_user_location.longitude,
    api_user_location.created_on,
    api_user_location.end_time,
    api_user_location.time_taken,
    api_user_location.identified_stopage,
    api_user_location.stopage_type,
    api_user_location.stopage_purpose,
    dpr_all_stoppage.upstoppage_name as unplannedstname,
    dpr_all_stoppage.upstoppage_lat,
    dpr_all_stoppage.upstoppage_lng,
    dpr_all_stoppage.imgid,
    image_device_information.langitude,
    image_device_information.longitude as longit,
    image_device_information.address,
    image_device_information.user_pic,
    image_device_information.device_id,
    image_device_information.brand,
    image_device_information.model,
    image_device_information.created_at,
    image_device_information.click_date,
    image_device_information.click_time,
    api_sur_upstoppage.upstoppage_id,
    api_sur_upstoppage.upstoppage_name,

    /* ── salesdpr_all_stoppage fields (explicit, aliased to avoid collisions) ── */
    salesdpr_all_stoppage.id AS sales_id,
    salesdpr_all_stoppage.upstoppage_id AS sales_upstoppage_id,
    salesdpr_all_stoppage.state,
    salesdpr_all_stoppage.district,
    salesdpr_all_stoppage.block,
    salesdpr_all_stoppage.phone,
    salesdpr_all_stoppage.visit_status,
    salesdpr_all_stoppage.interest_status,
    salesdpr_all_stoppage.pinCode,
    salesdpr_all_stoppage.asmBdmName,
    salesdpr_all_stoppage.rsmName,
    salesdpr_all_stoppage.zsmName,
    salesdpr_all_stoppage.productDiscuss,
    salesdpr_all_stoppage.existingRelation,
    salesdpr_all_stoppage.pptPresentation,
    salesdpr_all_stoppage.brandDealing1,
    salesdpr_all_stoppage.brandDealing2,
    salesdpr_all_stoppage.brandDealing3,
    salesdpr_all_stoppage.successChance,
    salesdpr_all_stoppage.closeOrLost,

    /* ── master_type_dtls resolved labels, matches dpr_approve.php's Details modal ── */
    master_type_dtls_pur.mstr_type_name          AS stoppagePur_name,
    master_type_dtls_cat.mstr_type_name          AS stoppageCat_name,
    master_type_dtls_leadsource.mstr_type_name   AS leadSource_name,
    master_type_dtls_discussionfor.mstr_type_name AS discussionFor_name,
    master_type_dtls_businesscat.mstr_type_name  AS businessCatMarket_name,
    master_type_dtls_majorhurdles.mstr_type_name AS majorHurdles_name

FROM 
    api_user_location
LEFT JOIN 
    dpr_all_stoppage 
    ON dpr_all_stoppage.upstoppage_id = api_user_location.id
LEFT JOIN 
    salesdpr_all_stoppage
    ON salesdpr_all_stoppage.upstoppage_id = api_user_location.id
LEFT JOIN 
    image_device_information 
    ON image_device_information.id = dpr_all_stoppage.imgid 
LEFT JOIN 
    api_sur_upstoppage  
    ON api_sur_upstoppage.upstoppage_lat = dpr_all_stoppage.upstoppage_lat
    AND api_sur_upstoppage.upstoppage_lng = dpr_all_stoppage.upstoppage_lng

/* ── stoppage purpose / category: sourced from api_user_location, matched on id only
     (parent_name filter dropped — was silently failing the match; add it back once
     the exact parent_name string is confirmed against your master_type_dtls data) ── */
LEFT JOIN 
    master_type_dtls AS master_type_dtls_pur 
    ON CAST(master_type_dtls_pur.id AS CHAR) = CAST(NULLIF(api_user_location.stoppagePur, '') AS CHAR)
LEFT JOIN 
    master_type_dtls AS master_type_dtls_cat 
    ON CAST(master_type_dtls_cat.id AS CHAR) = CAST(NULLIF(api_user_location.stoppageCat, '') AS CHAR)

/* ── sales-form dropdown labels: sourced from salesdpr_all_stoppage, matched on id + parent_name ── */
LEFT JOIN 
    master_type_dtls AS master_type_dtls_leadsource 
    ON master_type_dtls_leadsource.id = salesdpr_all_stoppage.leadSource
    AND master_type_dtls_leadsource.parent_name = 'master-leadsource'
LEFT JOIN 
    master_type_dtls AS master_type_dtls_discussionfor 
    ON master_type_dtls_discussionfor.id = salesdpr_all_stoppage.discussionFor
    AND master_type_dtls_discussionfor.parent_name = 'master-discussionfor'
LEFT JOIN 
    master_type_dtls AS master_type_dtls_businesscat 
    ON master_type_dtls_businesscat.id = salesdpr_all_stoppage.businessCatMarket
    AND master_type_dtls_businesscat.parent_name = 'master-businescataspermarket'
LEFT JOIN 
    master_type_dtls AS master_type_dtls_majorhurdles 
    ON master_type_dtls_majorhurdles.id = salesdpr_all_stoppage.majorHurdles
    AND master_type_dtls_majorhurdles.parent_name = 'master-majorhurdles'

WHERE 
    api_user_location.user_id = '$user_id' 
    AND api_user_location.date = '$date'";
        $res = $con -> query($sql);
        $UnplannedStoppage = $res -> fetch_all(MYSQLI_ASSOC);
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";    
        $result['UnplannedStoppage'] = $UnplannedStoppage;   
    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";    
        $result['resultset'] = $resultset;    
    }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}
echo json_encode($result);
?>