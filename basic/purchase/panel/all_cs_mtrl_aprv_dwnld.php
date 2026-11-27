<?php
$filename = 'all_cs_mtrl_aprv_dwnld.csv';
header("Content-Description: File Transfer");
 header("Content-Disposition: attachment; filename=" . $filename);
 header("Content-Type: application/csv");
 header("Content-Type: text/html");
    require_once('../../auth.php');
    require_once('../../config.php');
    
    $file = fopen($filename, 'w');    
    
    $column_headers = array("Sl.No", "RFQ No.","Requested Date","Requested By", "Project Type", "Project","Sub Project","PR No.","Organisation", "No of Quotations","Status","RFQ Status","Last Approved By","Last Approved Date","Supplier Name","Material Name","Specification","Quantity","Rate","Amount","GST Amount","Total Amount","LPP","LPP Supplier","Transport Amount","Transport GST","Purchase Meet No.","Purchase Meet Sl. No.","Purchase Meet Date");    
    
    fputcsv($file, $column_headers);

    
    $query = "SELECT x.`rfq_no`, x.`created_on`, x.`rfq_status`, y.`pname`, a.`prj_type` as ptype, b.`apprvl_flag_dt`, b.`pur_meet_no`, b.`pur_meet_sl_no`, b.`pur_meet_dt`, d.`spname`, x.`pr_no`, e.`fullname`, o.`organisation`, f.`fullname` as aprvBy, z.`unique_id` ,z.`supl_name`, z.`transport_amount`, z.`transport_gst_amount` FROM `prj_cs_approval` b, `prj_project` y, `prj_rfq` x, `mstr_rate_rqst_type` a,`mstr_emp` e, `mstr_emp` f, `prj_subproject` d, `prj_organisation` o, (SELECT `prsn_id`, `rfq_no`, `quote_no` FROM `prj_cs_approval_msg` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`) ) c, `prj_cs_quotation` z WHERE b.`prjct_id`= y.`id` AND x.`rfq_no`= b.`rfq_no` AND x.`prj_type`= a.`id` AND x.`sp_id`=d.`id` AND x.`maker_id`= e.`id` AND c.`prsn_id` = f.`id`  AND c.`rfq_no` = x.`rfq_no` AND c.`quote_no` = z.`quote_no` AND y.`ptype_org`= o.`id` AND b.`status` = '1' AND z.`rfq_no` = x.`rfq_no` ORDER BY x.`id` DESC";    
               
               
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {

            $cntqry = mysqli_query($con, "SELECT `id` FROM prj_cs_quotation WHERE `rfq_no` = " . $fetch->rfq_no);
            $cntftch = mysqli_num_rows($cntqry);

            if($fetch->created_on=='0000-00-00 00:00:00'){$created_dt='';}else{$created_dt=date('d/m/Y', strtotime($fetch->created_on));}
            $cs_dt = $fetch->apprvl_flag_dt;

            $result1 = mysqli_query($con, "SELECT w.`matid`, w.`specs`, w.`uom`, w.`qty`, w.`rate`, w.`amount`, w.`gst_amount`, w.`total_amount`, u.`material_name` FROM `prj_cs_quotation_material` w, `prj_cs_quotation` z, `prj_material` u WHERE  w.`unique_id` = z.`unique_id` AND w.`unique_id` = '$fetch->unique_id' AND u.`id` = w.`matid`");
            while($fetch1 = mysqli_fetch_object($result1)){

            $m_id = $fetch1->matid;

                                 

                                       $rate_ft = mysqli_query($con, "SELECT a.`rate`, z.`supl_name`, z.`created_on` FROM `prj_cs_approval` x, `prj_cs_approval_msg` y, `prj_cs_quotation` z,`prj_cs_quotation_material` a WHERE x.`rfq_no`= y.`rfq_no` AND z.`quote_no`= y.`quote_no` AND z.`unique_id`= a.`unique_id` AND x.`status`='1' AND a.`matid`='$m_id' AND z.`created_on` < '$cs_dt' AND y.`id` IN(SELECT max(`id`) FROM  `prj_cs_approval_msg` GROUP BY `rfq_no`) UNION ALL SELECT t.`rate`, s.`supplier`, s.`created_on` FROM `pur_rate_request` s, `pur_rate_request_materials` t WHERE s.`unique_id`= t.`unique_id` AND s.`no_of_stgs`= s.`current_no_of_stages` AND t.`material_id`= '$m_id' AND s.`status`='1' AND s.`created_on` < '$cs_dt' ORDER BY created_on DESC LIMIT 0,1");

                                       //if ($rww = mysqli_num_rows($rate_ft) > 0) {

                                          $rt = mysqli_fetch_object($rate_ft);                                            

                                          $data = array(
                                            $i,
                                            $fetch->rfq_no,
                                            date('d/m/Y', strtotime($fetch->created_on)),
                                            $fetch->fullname,
                                            $fetch->ptype,
                                            $fetch->pname,
                                            $fetch->spname,
                                            $fetch->pr_no,
                                            $fetch->organisation,
                                            $cntftch,
                                            "Approved",
                                            $fetch->rfq_status, 
                                            $fetch->aprvBy, 
                                            $cs_dt,
                                            $fetch->supl_name,
                                            $fetch1->material_name,
                                            $fetch1->specs,
                                            $fetch1->qty,                                            
                                            $fetch1->rate,
                                            $fetch1->amount,
                                            $fetch1->gst_amount,
                                            $fetch1->total_amount,
                                            $rt->rate,
                                            $rt->spl_nm,
                                            $fetch->transport_amount,
                                            $fetch->transport_gst_amount,
                                            $fetch->pur_meet_no,
                                            $fetch->pur_meet_sl_no,
                                            $fetch->pur_meet_dt,                                           

                                        );                                    
                                    
                                        fputcsv($file, $data);  
                                        $i++;
                                    }
        
        }
    }

    fclose($file);
   
    readfile($filename);
    unlink($filename);
    exit();
?>