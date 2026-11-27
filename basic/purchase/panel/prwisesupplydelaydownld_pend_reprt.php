<?php

//error_reporting(0);

  require_once('../../config.php');

function convertDateFormat($inputDate) {        
        $dateArray = explode('/', $inputDate);
        
        
        
        $result = $dateArray['2'] . '-' . $dateArray['1'] . '-' . $dateArray['0'];
        return $result;
      }




$filename = "prwisesupplydelay_report_sheet.csv";


$file = fopen($filename,"w");   


    $lineData = array("Project Type","Project","Sub Project","PR No","Approve Date","PO No","Suppler Name","PO Date","OFR Date","Dispatch Date","Receive Date","PO Delay","OFR Delay","Dispatch Delay","Receive Delay","Total  Delay","Supplier Delay");

fputcsv($file,$lineData);

  

                    
$query = "SELECT * FROM (SELECT x.`reqno`, x.`project_type`, e.`pname`, c.`spname`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x JOIN `prj_order` y ON y.`id` = x.`project_name` JOIN `prj_req_approval` a ON x.`unique_id` = a.`unique_id` JOIN `prj_subproject` c ON x.`sp_id` = c.`id` JOIN `prj_project` e ON  y.`project_name` = e.`id` WHERE 1  AND x.`project_type` in('EPC')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`reqno`, x.`project_type`, e.`pname`, c.`spname`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x JOIN `prj_req_approval` a ON x.`unique_id` = a.`unique_id` JOIN `prj_subproject` c ON x.`sp_id` = c.`id` JOIN `prj_project` e ON x.`project_name` = e.`id` WHERE 1  AND x.`project_type` in('Office')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`cmcpr_no` as reqno, 'CMC' as project_type, e.`pname`, y.`spname`, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `main_pr_req` x JOIN `prj_subproject` y ON x.`subprj_id`=y.`id` JOIN `main_approval_accept` z ON z.`rel_id` = x.`id` JOIN `prj_project` e ON x.`project_id` = e.`id` WHERE 1  AND x.`approval`= '2' GROUP BY x.`cmcpr_no` UNION ALL SELECT x.`rescopr_no` as reqno, 'RESCOCMC' as project_type, e.`pname`, y.`spname`, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `resco_pr_req` x JOIN `prj_subproject` y ON x.`subprj_id`=y.`id` JOIN `resco_approval_accept` z ON z.`rel_id` = x.`id` JOIN `prj_project` e  ON x.`project_id` = e.`id` WHERE 1  AND x.`approval`= '2' GROUP BY x.`rescopr_no` UNION ALL SELECT x.`aset_pr_no` as reqno, 'ASSETS' as project_type, e.`pname`, '' as spname, x.`created_on`, y.`date` as approve_date FROM `aset_pr` x JOIN `aset_req_details` y ON x.`id` = y.`asset_id` JOIN `prj_project` e ON x.`project` = e.`id`WHERE 1  AND x.`status`= '1'  GROUP BY x.`aset_pr_no`) AS t WHERE 1";

                    

                     
                    
              
           
                              
                    $query .= " ORDER BY t.`created_on` DESC";
                          
                          $result = mysqli_query($con, $query);         
             while($fetch=mysqli_fetch_object($result)) {
                            $po_ofrdate = ''; $ageing2 = ''; $ageing3 = ''; $ageing4 = ''; $ageing5 = ''; $ageing6 = '';
                              
     $qrt61 = mysqli_query($con,"SELECT  a.`po_no` FROM `prj_quote_material_vitual_table` y JOIN `prj_po_order` a  ON y.`unique_id` = a.`unique_id` JOIN `prj_supplier` b ON a.`supl_name`=b.`id` WHERE a.`status`='1' AND a.`follow_up_status` NOT IN('4', '8') AND  y.`pr_no` = '$fetch->reqno' GROUP BY y.`unique_id`") ;
     $cnt61 = mysqli_num_rows($qrt61);
     
     $qrt71 = mysqli_query($con,"SELECT c.`updt_dt` FROM `prj_dispatch_initial_pr_material` y JOIN `prj_dispatch` a ON a.`unique_id` = y.`unique_id` AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') JOIN `prj_mrn` b ON a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` = b.`ordr_dt` JOIN `prj_mrn_updates` c ON c.`unique_id` = b.`id` WHERE a.`status`='1' AND b.`status` = '1' AND  y.`pr_no` = '$fetch->reqno'  GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')");
     
     $cnt71 = mysqli_num_rows($qrt71);
if($cnt71 < $cnt61){
                           
                          
$project_type = $fetch->project_type;


            $pname = $fetch->pname;

   $spname = $fetch->spname;

    $reqno = $fetch->reqno;
      

    $aprv_dt = date('d-m-Y',strtotime($fetch->approve_date));
    
    

    
    $qrt3 = mysqli_query($con,"SELECT  a.`po_no`,a.`supl_name`,a.`created_on`,b.`supplier_name` FROM `prj_quote_material_vitual_table` y JOIN `prj_po_order` a ON y.`unique_id` = a.`unique_id` JOIN `prj_supplier` b ON a.`supl_name`=b.`id` WHERE a.`status`='1' AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' GROUP BY y.`unique_id`") ;

            while($ftc5 = mysqli_fetch_object($qrt3)){


        
            
            $qrt7 = mysqli_query($con,"SELECT y.`ref_po_no`, a.`inv_no`, a.`created_on`, a.`unique_id` FROM `prj_dispatch_initial_pr_material` y JOIN `prj_dispatch` a ON IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` WHERE a.`status`='1' AND  y.`pr_no` = '$fetch->reqno' AND  y.`ref_po_no` = '$ftc5->po_no' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')");

        

         if(mysqli_num_rows($qrt7)>0){ 



            while($ftc7 = mysqli_fetch_object($qrt7)){ 



             

            $ref_po_no = $ftc7->ref_po_no;
            $supl_nm = $ftc5->supplier_name;

             if(isset($ftc5->created_on)){$po_dt = date('d-m-Y',strtotime($ftc5->created_on));}
              
             $get_date = mysqli_query($con,"SELECT x.`payreq_id` FROM `fin_payment_request_supplier` x JOIN `fin_all_pay_request` z ON x.`payreq_id`=z.`pay_request_id` WHERE x.`po_num` ='$ftc7->ref_po_no' ORDER BY  `po_num`  DESC LIMIT 1");
              if(mysqli_num_rows($get_date)>0){

              $ftc_get = mysqli_fetch_object($get_date);

              $get_payreq = $ftc_get->payreq_id;

               
          $ofrdate = mysqli_query($con,"SELECT `created_on` FROM  `fin_payreq_aprvl_msg` WHERE  `payreqid`='$get_payreq' ORDER BY  `created_on`  DESC LIMIT 1");
          if(mysqli_num_rows($ofrdate)>0){
              $ofrdates = mysqli_fetch_object($ofrdate);
             $getofrd =$ofrdates->created_on;

          $po_ofr_dt = date('d-m-Y',strtotime($ofrdates->created_on));
          } 
          

         

        }
            

             if(isset($ftc7->created_on)){$disp_dt= date('d-m-Y',strtotime($ftc7->created_on));}

              



    $qry4 = mysqli_query($con,"SELECT c.`updt_dt` FROM `prj_dispatch` a JOIN `prj_mrn` b ON a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` = b.`ordr_dt` JOIN `prj_mrn_updates` c ON c.`unique_id` = b.`id` WHERE a.`status`='1' AND b.`status` = '1' AND a.`inv_no` = '$ftc7->inv_no' AND a.`unique_id` = '$ftc7->unique_id'  ORDER BY c.`id` DESC LIMIT 0, 1");

                                           

                                             
                                             

                                             $ftc11 = mysqli_fetch_object($qry4);

                                            if(isset($ftc11->updt_dt)){

                                              $disp_rcv_dt = date('d-m-Y',strtotime($ftc11->updt_dt));

                                          } 

                                             

              if(isset($ftc5->created_on)){

                $start_dte = new DateTime($fetch->approve_date);

                $end_dte = new DateTime($ftc5->created_on);

                $interval = $start_dte->diff($end_dte);

           $po_delay = $interval->days + 1 ." days"; 

                }else{

            $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($fetch->approve_date);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $po_delay = $interval->days + 1 ." days";

            }  
              

        
           if(mysqli_num_rows($get_date)>0){

                $start_dtes = new DateTime($ftc5->created_on);
                  $end_dte = new DateTime($getofrd); 
               
               $interval = $end_dte->diff($start_dtes);

                $ofr_delay = $interval->days + 1 ." days";

     
              }

        

              if(isset($ftc7->created_on)){

                $start_dte = new DateTime($ftc5->created_on);

                $end_dte = new DateTime($ftc7->created_on);

                $interval = $start_dte->diff($end_dte);

            $disp_delay = $interval->days + 1 ." days"; 

                }else{

            $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($ftc5->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $disp_delay = $interval->days + 1 ." days";

            }           

              

       

                                             

                                             if(isset($ftc11->updt_dt)){

                                                $start_dte = new DateTime($ftc7->created_on);

                                                $end_dte = new DateTime($ftc11->updt_dt);

                                                $interval = $start_dte->diff($end_dte);

                                                $rcv_delay = $interval->days + 1 ." days"; 

                                               

                                                     }else{

            $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($ftc7->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $rcv_delay = $interval->days + 1 ." days";

            }    

                                                

                                             

                                             

                                             if(isset($ftc11->updt_dt)){

                                                $start_dte = new DateTime($fetch->created_on);

                                                $end_dte = new DateTime($ftc11->updt_dt);

                                                 $interval = $start_dte->diff($end_dte);

                                                $ttl_delay = $interval->days + 1 ." days";

                                                      }else{



           $to_dte = date('Y-m-d h:i:s');

           $start_dte = new DateTime($fetch->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $ttl_delay = $interval->days + 1 ." days";

            }    

                                                

            if(mysqli_num_rows($get_date)>0 && isset($ftc11->updt_dt)){

                $start_dtes = new DateTime($ftc11->updt_dt);
                  $end_dte = new DateTime($getofrd); 
               
               $interval = $end_dte->diff($start_dtes);

                $supl_delay = $interval->days + 1 ." days";

     
              }

          } }
          else{

        $qrt4 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y JOIN `prj_po_order` a ON y.`unique_id` = a.`unique_id`  WHERE a.`status`='1' AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' AND a.`po_no` = '$ftc5->po_no' GROUP BY y.`pr_no`") ;





            $ftc4 = mysqli_fetch_object($qrt4);



            



            

            $ref_po_no = $ftc5->po_no;
            $supl_nm = $ftc5->supplier_name;

             if(isset($ftc5->created_on)){$po_dt = date('d-m-Y',strtotime($ftc5->created_on));}

             
        $get_date = mysqli_query($con,"SELECT x.`payreq_id` FROM `fin_payment_request_supplier` x JOIN `fin_all_pay_request` z ON x.payreq_id=z.`pay_request_id`WHERE x.`po_num` ='$ftc5->po_no' ORDER BY  `po_num`  DESC LIMIT 1");

        if(mysqli_num_rows($get_date)>0){

          $ftc_get = mysqli_fetch_object($get_date);

          $get_payreq = $ftc_get->payreq_id;
          if($get_payreq!='')
          {

          $ofrdate = mysqli_query($con,"SELECT `created_on` FROM  `fin_payreq_aprvl_msg` WHERE  `payreqid`='$get_payreq' ORDER BY `created_on`  DESC LIMIT 1");
          if(mysqli_num_rows($ofrdate)>0){
              $ofrdates = mysqli_fetch_object($ofrdate);
             $getofrd =$ofrdates->created_on;

          $po_ofr_dt = date('d-m-Y',strtotime($ofrdates->created_on));
          }
          

        }
             
             $disp_dt = '';
             $disp_rcv_dt = '';
         

              if(isset($ftc5->created_on)){

                $start_dte = new DateTime($fetch->approve_date);

                $end_dte = new DateTime($ftc5->created_on);

                $interval = $start_dte->diff($end_dte);

            $po_delay = $interval->days + 1 ." days"; 

                }else{

            $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($fetch->approve_date);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $po_delay = $interval->days + 1 ." days";

            }           

              

        
         if(mysqli_num_rows($get_date)>0){

               $start_dtes = new DateTime($ftc5->created_on);
                  $end_dte = new DateTime($getofrd); 
               
               $interval = $end_dte->diff($start_dtes);

                $ofr_delay = $interval->days + 1 ." days";

            

     
              }


              

            $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($ftc5->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $disp_delay = $interval->days + 1 ." days";

                     

              

        

            $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($ftc5->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $rcv_delay = $interval->days + 1 ." days";

              

                                                

                                             

                                             



           $to_dte = date('Y-m-d h:i:s');

           $start_dte = new DateTime($fetch->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $ttl_delay = $interval->days + 1 ." days";

         $supl_delay = '';     

                                                
}
}
            $lineData = array($project_type,$pname,$spname,$reqno,$aprv_dt,$ref_po_no,$supl_nm,$po_dt,$po_ofr_dt,$disp_dt,$disp_rcv_dt,$po_delay,$ofr_delay,$disp_delay,$rcv_delay,$ttl_delay,$supl_delay);

          

fputcsv($file,$lineData);  



}}}


fclose($file);

// Download

header("Content-Description: File Transfer");

header("Content-Disposition: attachment; filename=".$filename);

header("Content-Type: application/csv"); 

readfile($filename);

// deleting file

unlink($filename);

exit();   

?>