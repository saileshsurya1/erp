<?php
$filename = 'pr_tracker_dwnld.csv';
header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");
    header("Content-Type: text/html");
    require_once('../../auth.php');
    require_once('../../config.php');
    function convertDateFormat($inputDate) {        
        $dateArray = explode('/', $inputDate);
        
        
        
        $result = $dateArray['2'] . '-' . $dateArray['1'] . '-' . $dateArray['0'];
        return $result;
      }

    
    $file = fopen($filename, 'w');
    $column_headers = array("Sl.No.", "PR No.", "PR Date", "Organisation", "Project", "Sub Project", "BMS", "Request By", "Approved Date", "Ageing", "PO Date","Ageing", "Dispatch Date", "Ageing", "Receive Date", "Ageing", "Status" ,"Total Ageing");
    fputcsv($file, $column_headers);



    $query = "SELECT * FROM (SELECT x.`unique_id` as uid, y.`project_name` as pid, e.`pname`, x.`sp_id` as spid, x.`reqno`, x.`project_type`, c.`spname`,d.`alias_name`, f.`fullname`,   x.`req_person` as placed_by, x.`created_on`, a.`approval_date` as approve_date, g.`organisation`, x.`org_id` FROM `prj_requisition` x, `prj_order` y, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e,`mstr_emp` f,`prj_organisation` g WHERE y.`id` = x.`project_name` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`req_person`= f.`id` AND y.`project_name` = e.`id` AND x.`org_id` = g.`id`  AND x.`project_type` in('EPC') AND a.`approve` NOT IN('0','2')  GROUP BY x.`reqno`) as pt WHERE 1";
    if($_POST['fdate']){
                $fdt = convertDateFormat($_POST['fdate']);
            } if($_POST['edate']){
                $tdt = convertDateFormat($_POST['edate']);
            }
                
                $placed_by = $_POST['raised_by'];
                $project_name = $_POST['project'];
                $sproject_name = $_POST['spname'];
                $bms = $_POST['bms'];
                 $reqno = $_POST['pr_no'];
                 $altbsurch = $_POST['search_input_all'];
                 $organisation = $_POST['organisation'];
    
    if(isset($fdt) && isset($tdt)){
                   $query .= " AND date(pt.`approve_date`) BETWEEN '$fdt' AND '$tdt'";
               } else if(isset($fdt)){
                  $query .= " AND date(pt.`approve_date`) = '$fdt'";
              } else if(isset($tdt)){
                  $query .= " AND date(pt.`approve_date`) = '$tdt'";
               }
                if($placed_by!=''){
                  $query .= " AND pt.`placed_by`='$placed_by'";
               } 
               if($reqno!=''){ 
                  $query .= " AND pt.`reqno` LIKE '%$reqno%'";
               }
               
               if($project_name!=''){
                  $query .= " AND pt.`pid` = '$project_name'";
               }
               if($sproject_name!=''){
                  $query .= " AND pt.`spid` = '$sproject_name'";
               }    
                if($bms!=''){
                  $query .= " AND pt.`alias_name` LIKE '%$bms%'";
               } 
               if($organisation!=''){
         $query .= " AND pt.`org_id` = '$organisation'";
        }
               if($altbsurch !=""){
         $query .= " AND ( date(pt.`approve_date`) LIKE '%$altbsurch%' OR  pt.`reqno` LIKE '%$altbsurch%' OR pt.`project_type` LIKE '%$altbsurch%' OR pt.`fullname` LIKE '%$altbsurch%' OR pt.`alias_name` LIKE '%$altbsurch%' OR pt.`spname` LIKE '%$altbsurch%' OR pt.`pname` LIKE '%$altbsurch%' OR pt.`organisation` LIKE '%$altbsurch%')";
      } 
     
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {

 $start_dte = new DateTime($fetch->created_on);
                $end_dte = new DateTime($fetch->approve_date);
                $interval = $start_dte->diff($end_dte);
                $ageing = $interval->days + 1 ." days";
        //if(isset($result->alias_name)){ $aliasnm = $result->alias_name; } else { $aliasnm = 'No BMS available'; }
         

        $qrt1 = mysqli_query($con,"SELECT SUM(x.`final_qty`) as fnq FROM `prj_requisition_bom` x, `prj_requisition` y WHERE x.`unique_id` = y.`unique_id`AND y.`project_type` in('EPC', 'Office')  AND x.`unique_id` = '$fetch->uid' ");
      
      $ftc2 = mysqli_fetch_object($qrt1);

       $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$fetch->reqno' AND x.`mrn_id` = a.`id` AND a.mrn_status = '3'");

        if (mysqli_num_rows($qry6) > 0){
          $out1 = array();

          while($fetchs = mysqli_fetch_object($qry6)){

            
            array_push($out1, $fetchs->mrn_id);
          }
          $invs = implode(",", $out1); 
          $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';

          $qry7 = mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as `all_shrt` FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$fetch->reqno' AND x.`mrn_id` = a.`id`");
          $row2 = mysqli_fetch_object($qry7);
          $tot_shrt1 = $row2->all_shrt; 
        }else{
          $tot_shrt1 = 0;
          $qryinvs = '';
           }  
           $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'a.`unique_id` = y.`unique_id`')  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` $qryinvs AND  y.`pr_no` = '$fetch->reqno'");
           $ftc8 = mysqli_fetch_object($qrt8);
            $tot_recv1 = $ftc8->dsq + $tot_shrt1;
      $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno'") ;            
      $ftc1 = mysqli_fetch_object($qrt2);  
      $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$fetch->reqno' ORDER BY a.`created_on` DESC");
      $ftc3 = mysqli_fetch_object($qrt3);
      if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
          $po_dt = date('d-m-Y', strtotime($ftc3->created_on));
      }
      else{
          $po_dt = '';
      }

      if($ftc1->dsq==0) {         
        $stus = 'Pending';
      } else if($ftc2->fnq > 0 && $tot_recv1>=$ftc2->fnq){  
     //} else if($ftc2->fnq > 0){        
        $stus = 'Completed';
      } else{ 
        $stus = 'In Progress';        
      }

                    if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){
                      $start_dte = new DateTime($fetch->approve_date);
                      $end_dte = new DateTime($ftc3->created_on);
                      $interval = $start_dte->diff($end_dte);
                      $ageing1 = $interval->days." days";
                      }else{
                      $to_dte = date('Y-m-d h:i:s');
                      $start_dte = new DateTime($fetch->approve_date);
                      $end_dte = new DateTime($to_dte);            
                      $interval = $start_dte->diff($end_dte);
                      $ageing1 = $interval->days."days";
                      }
                      $qrt7 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'a.`unique_id` = y.`unique_id`')  AND  y.`pr_no` = '$fetch->reqno'");
                      $ftc7 = mysqli_fetch_object($qrt7);
                      $qry5 = mysqli_query($con,"SELECT x.`created_on` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`status`='1' AND y.`pr_no` = '$fetch->reqno' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = x.`inv_no`,'x.`unique_id` = y.`unique_id`')  ORDER BY x.`created_on` DESC LIMIT 1 ");
                      $ftc5 = mysqli_fetch_object($qry5);
                      if(($ftc7->dsq>=$ftc2->fnq) && isset($ftc5->created_on)){

                        $disp_dt = date('d-m-Y',strtotime($ftc5->created_on));

                         } else{
                          $disp_dt = '';
                         }

                         if(($ftc7->dsq>=$ftc2->fnq) && isset($ftc5->created_on)){ 
                          $start_dte = strtotime($ftc3->created_on);
                           $end_dte = strtotime($ftc5->created_on);
                           $sec = $end_dte-$start_dte;
                           $res = ceil($sec/86400);
                           $ageing3 = $res." days";
                            } else if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){
                              $to_dte = date('Y-m-d h:i:s');
                            $start_dte = new DateTime($ftc3->created_on);
                            $end_dte = new DateTime($to_dte);            
                            $interval = $start_dte->diff($end_dte);
                            $ageing3 = $interval->days + 1 ." days";
                            }
                            else{
                          $to_dte = date('Y-m-d h:i:s');
                          $start_dte = new DateTime($fetch->created_on);
                          $end_dte = new DateTime($to_dte);            
                          $interval = $start_dte->diff($end_dte);
                          $ageing3 = $interval->days + 1 ." days";
                         }


                            $qry4 = mysqli_query($con,"SELECT c.`updt_dt` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_mrn_updates` c WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'a.`unique_id` = y.`unique_id`')  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND c.`unique_id` = b.`id` AND y.`pr_no` = '$fetch->reqno'  ORDER BY c.`id` DESC LIMIT 1");
                             $ftc4 = mysqli_fetch_object($qry4);

                             if(($tot_recv1>=$ftc2->fnq) && isset($ftc4->updt_dt)){
                              $recv_dt = date('d-m-Y',strtotime($ftc4->updt_dt));
                            } 
                            else{
                              $recv_dt = '';
                             }

                            if(($tot_recv1>=$ftc2->fnq) && isset($ftc4->updt_dt)){
                              $start_dte = strtotime($ftc5->created_on);
                              $end_dte = strtotime($ftc4->updt_dt);
                              $sec = $end_dte-$start_dte;
                              $res = ceil($sec/86400);
                              $ageing4 = $res." days";
                            } else if(($ftc7->dsq>=$ftc2->fnq) && isset($ftc5->created_on)){
                              $to_dte = date('Y-m-d h:i:s');
                            $start_dte = new DateTime($ftc5->created_on);
                            $end_dte = new DateTime($to_dte);            
                            $interval = $start_dte->diff($end_dte);
                            $ageing4 = $interval->days + 1 ." days";
                             }
                            else if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){
                              $to_dte = date('Y-m-d h:i:s');
                            $start_dte = new DateTime($ftc3->created_on);
                            $end_dte = new DateTime($to_dte);            
                            $interval = $start_dte->diff($end_dte);
                            $ageing4 = $interval->days + 1 ." days";
                            }
                            else{
                              $to_dte = date('Y-m-d h:i:s');
                              $start_dte = new DateTime($fetch->created_on);
                              $end_dte = new DateTime($to_dte);            
                              $interval = $start_dte->diff($end_dte);
                              $ageing4 = $interval->days + 1 ." days";
                            }

                            if(($tot_recv1>=$ftc2->fnq) && isset($ftc4->updt_dt)){
                              //if(isset($ftc4->updt_dt)){
                              $start_dte = strtotime($fetch->created_on);
                               $end_dte = strtotime($ftc4->updt_dt);
                                $sec = $end_dte-$start_dte;
                                 $res = ceil($sec/86400);
                                  $totl_ageing = $res." days";
                                   } else{
                                      $totl_ageing = $ageing4;
                                   }
                                   
                                    $bms = $fetch->alias_name;
                                   

            
        
        $data = array(
            $i,
            $fetch->reqno,
            $fetch->created_on,
            $fetch->organisation,
            $fetch->pname,
            $fetch->spname,
            $fetch->alias_name,  
            $fetch->fullname,
            $fetch->approve_date,
            $ageing,
            $po_dt,
            $ageing1,
            $disp_dt,
            $ageing3,
            $recv_dt,
            $ageing4,
            $stus,
            $totl_ageing
        );
        fputcsv($file, $data);  
        $i++;
    }
}
    fclose($file);
    
    readfile($filename);
    unlink($filename);
    exit();
?>
