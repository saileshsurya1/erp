<?php

require_once('index.php');

$mat_id = $input_files->mat_id;



if(!empty($mat_id)){

    $eqd = mysqli_query($con,"SELECT prj_matid FROM aset_item_creation WHERE status='1' AND id='$mat_id'");

    if(!$eqd){
        echo json_encode(["error"=>mysqli_error($con)]);
        exit;
    }

    $sql = mysqli_fetch_object($eqd);

    if($sql){

        $matid = $sql->prj_matid;

        $mtrl_fetch = mysqli_query($con,"
        SELECT MAX(L.created_on) as yy 
        FROM (
            SELECT z.created_on
            FROM prj_cs_approval x
            JOIN prj_cs_approval_msg y ON x.rfq_no = y.rfq_no
            JOIN prj_cs_quotation z ON z.quote_no = y.quote_no
            JOIN prj_cs_quotation_material a ON z.unique_id = a.unique_id
            WHERE a.matid='$matid'
            AND x.status='1'
            AND y.id=(SELECT MAX(y2.id) FROM prj_cs_approval_msg y2 WHERE y2.rfq_no=x.rfq_no)

            UNION

            SELECT s.created_on
            FROM pur_rate_request s
            JOIN pur_rate_request_materials t ON s.unique_id=t.unique_id
            WHERE s.no_of_stgs=s.current_no_of_stages
            AND s.status='1'
            AND t.material_id='$matid'
        ) as L
        ");

        if($mtrl_fetch && mysqli_num_rows($mtrl_fetch) > 0){

            $fetchp2 = mysqli_fetch_object($mtrl_fetch);

            if(!empty($fetchp2->yy)){

                $rate_ftQry = mysqli_query($con,"
                SELECT a.rate
                FROM prj_cs_approval x
                JOIN prj_cs_approval_msg y ON x.rfq_no=y.rfq_no
                JOIN prj_cs_quotation z ON z.quote_no=y.quote_no
                JOIN prj_cs_quotation_material a ON z.unique_id=a.unique_id
                WHERE z.created_on='$fetchp2->yy'
                AND a.matid='$matid'
                AND x.status='1'
                AND y.id=(SELECT MAX(y2.id) FROM prj_cs_approval_msg y2 WHERE y2.rfq_no=x.rfq_no)

                UNION

                SELECT t.rate
                FROM pur_rate_request s
                JOIN pur_rate_request_materials t ON s.unique_id=t.unique_id
                WHERE s.created_on='$fetchp2->yy'
                AND s.no_of_stgs=s.current_no_of_stages
                AND s.status='1'
                AND t.material_id='$matid'
                ");

                if($rate_ftQry){

                    while($row = mysqli_fetch_object($rate_ftQry)){
                        $data['status'] = 'Success';
                        $data['lppamount'] = $row->rate;
                    }

                }

            }

        }

    }

}

echo json_encode($data);

?>