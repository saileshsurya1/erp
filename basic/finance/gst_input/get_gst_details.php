<?php
require_once('../../config.php');

if(isset($_POST['gst_id'])){
    $gst_id = mysqli_real_escape_string($con, $_POST['gst_id']);

    //error_log("Received GST ID: " . $gst_id);

    $sql = "SELECT 
                p.org_id, 
                p.sid, 
                o.organisation, 
                s.sname 
            FROM pur_address p
            LEFT JOIN prj_organisation o ON p.org_id = o.id
            LEFT JOIN prj_state s ON p.sid = s.id
            WHERE p.gst_no = '$gst_id' AND p.status = '1'
            LIMIT 1";

    $res = mysqli_query($con, $sql);

    if($res && mysqli_num_rows($res) > 0){
        $row = mysqli_fetch_assoc($res);
        
        echo json_encode([
            'org_id'    => isset($row['org_id']) ? $row['org_id'] : '0',
            'sid'       => isset($row['sid']) ? $row['sid'] : '0',
            'org_name'  => (!empty($row['organisation'])) ? $row['organisation'] : 'NA',
            'state_name'=> (!empty($row['sname'])) ? $row['sname'] : 'NA'
        ]);
    } else {
        echo json_encode([
            'org_id' => '0',
            'sid' => '0',
            'org_name' => 'NA',
            'state_name' => 'NA'
        ]);
    }
}
?>