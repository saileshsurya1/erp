<?php
error_reporting(0);
require_once('html2pdf/html2pdf.class.php');
require_once('../../auth.php');
require_once('../../config.php');

       
    $pr_type = $_REQUEST['pr_id'];
    
     $i=1;
        $msgg='';
        $msgg.="
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
                $msgg.="
                <table align='center' style='background-color:#EFEFEF;'>
                    <thead>
                        <tr><td colspan='9' align='center'><strong>PR Status Report</strong></td></tr>
                        <tr>
                            <td colspan='9' align='center'>
                                <strong>PR Type : </strong>$pr_type
                            </td>
                        </tr>
                        <tr class='success'>
                            <th align='center'>Sl. No.</th>
                                      <th align='center'>PR No.</th>
									  <th align='center'>PR Date</th>
                                      <th align='center'>PR Type</th>
                                      <th align='center'>Request By</th>
                                      <th align='center'>Approved Date</th>
                                      <th align='center'>Complete Date</th>
                                      <th align='center'>Status</th>
                                      <th align='center'>Ageing</th>
                        </tr>
                    </thead>
                    <tbody>";
    
if($pr_type=="EPC"){
$result = mysqli_query($con,"SELECT x.*, a.`approval_date`, b.`fullname` FROM `prj_requisition` x, `prj_req_approval` a, `mstr_emp` b WHERE x.`unique_id` = a.`unique_id` AND x.`req_person` = b.`id` AND x.`project_type` in('EPC', 'Office')  AND x.`req_type` NOT IN('Manually') AND a.`approve` NOT IN('0') GROUP BY x.`reqno` ORDER BY x.`reqno` asc");               


                    

                    while($fetch=mysqli_fetch_object($result))

                        {
       $c_date = date('d-m-Y',strtotime($fetch->created_on)); 
       $a_date = date('d-m-Y',strtotime($fetch->approval_date));
    $msgg.="<tr>
    <td>$i</td>
    <td>$fetch->reqno</td>
	<td>$c_date</td>
    <td>$fetch->project_type</td>
    <td>$fetch->fullname</td>
    <td>$a_date</td>	
    <td>";
        
            $qrt1 = mysqli_query($con,"SELECT SUM(x.`final_qty`) as fnq FROM prj_requisition_bom x, prj_requisition y WHERE x.`unique_id` = y.`unique_id`AND y.`project_type` in('EPC', 'Office')  AND y.`req_type` NOT IN('Manually') AND x.`unique_id` = '$fetch->unique_id' ");
            $ftc2 = mysqli_fetch_object($qrt1);

            $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'EPC' AND y.`pr_no` = '$fetch->reqno'") ;            
            $ftc1 = mysqli_fetch_object($qrt2);

            $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'EPC' AND x.`pr_no` = '$fetch->reqno' ORDER BY a.`created_on` DESC");
              $ftc3 = mysqli_fetch_object($qrt3);
              if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
                $com_dt =date('d-m-Y', strtotime($ftc3->created_on));
              }
              else{
                $com_dt = '';
              }
       
    $msgg.="$com_dt</td>
    <td>";
     if($ftc1->dsq==0) { $stus = "<b style='color:red;font-weight:bold;'>Pending</b>"; } else if($ftc1->dsq>=$ftc2->fnq){ $stus = "<b style='color:green;font-weight:bold;'>Completed</b>"; } else{  $stus = "<b style='color:orange;font-weight:bold;'>In Progress</b>"; }  $msgg.="$stus</td>
     <td>";
        
        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

            $start_dte = new DateTime($fetch->approval_date);
            $end_dte = new DateTime($ftc3->created_on);
            $interval = $start_dte->diff($end_dte);
            $int_dt = $interval->days." days";
            }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($fetch->approval_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            $int_dt = $interval->days." days";
            }
        
     $msgg.="$int_dt</td>   
</tr>";
 $i++; } 
}else if($pr_type=="CMC"){
$result = mysqli_query($con,"SELECT x.*, b.`fullname` FROM `main_pr_req` x, `mstr_emp` b WHERE x.`contact_person` = b.`id` AND x.`approval` = '2' GROUP BY x.`cmcpr_no` ORDER BY x.`cmcpr_no` asc");               


                    

                    while($fetch=mysqli_fetch_object($result))

                        {
                            $qrt4 = mysqli_query($con,"SELECT x.`approve_dt` as approve_date FROM main_approval_accept x, main_pr_req y WHERE x.`rel_id` = y.`id` AND x.`id` = '$fetch->id' GROUP BY x.`id` DESC ");
            $ftc4 = mysqli_fetch_object($qrt4);
            $c_dt = date('d-m-Y',strtotime($fetch->present_date)); 
            $a_dt = date('d-m-Y',strtotime($ftc4->approve_date));
    $msgg.="<tr>
    <td>$i</td>
    <td>$fetch->cmcpr_no</td>
    <td>$c_dt</td>
    <td>CMC</td>
    <td>$fetch->fullname</td>
    <td>$a_dt</td>   
    <td>";
        
            $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM main_pr_req_detail x, main_pr_req y WHERE x.`rel_id` = y.`id` AND x.`rel_id` = '$fetch->id' ");
            $ftc2 = mysqli_fetch_object($qrt1);

            $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'CMC' AND y.`pr_no` = '$fetch->cmcpr_no'") ;            
            $ftc1 = mysqli_fetch_object($qrt2);

            $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'CMC' AND x.`pr_no` = '$fetch->cmcpr_no' ORDER BY a.`created_on` DESC");
              $ftc3 = mysqli_fetch_object($qrt3);
              if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
                $c_date = date('d-m-Y', strtotime($ftc3->created_on));
              }
              else{
               $c_date = '';
              }
            
       
     $msgg.="$c_date</td>
    <td>"; if($ftc1->dsq==0) { $stus = "<b style='color:red;font-weight:bold;'>Pending</b>"; } else if($ftc1->dsq>=$ftc2->fnq){ $stus = "<b style='color:green;font-weight:bold;'>Completed</b>"; } else{ $stus = "<b style='color:orange;font-weight:bold;'>In Progress</b>"; } $msgg.="$stus</td>
    <td>";
        
        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

            $start_dte = new DateTime($ftc4->approve_date);
            $end_dte = new DateTime($ftc3->created_on);
            $interval = $start_dte->diff($end_dte);
            $int_dt = $interval->days." days";
            }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($ftc4->approve_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            $int_dt = $interval->days." days";
            }
       
     $msgg.="$int_dt</td>    
</tr>";
 $i++; } 
} else if($pr_type=="RESCOCMC"){
$result = mysqli_query($con,"SELECT x.*,  b.`fullname` FROM `resco_pr_req` x, `mstr_emp` b WHERE x.`contact_person` = b.`id` AND x.`approval` = '2' GROUP BY x.`rescopr_no` ORDER BY x.`rescopr_no` asc");               


                    

                    while($fetch=mysqli_fetch_object($result))

                        {
                            $qrt4 = mysqli_query($con,"SELECT x.`approve_dt` as approve_date FROM resco_approval_accept x, resco_pr_req y WHERE x.`rel_id` = y.`id` AND x.`id` = '$fetch->id' GROUP BY x.`id` DESC ");
            $ftc4 = mysqli_fetch_object($qrt4);
                            
         $c_date = date('d-m-Y',strtotime($fetch->present_date));
        $a_dt = date('d-m-Y',strtotime($ftc4->approve_date));
     $msgg.="<tr>
    <td>$i</td>
    <td>$fetch->rescopr_no</td>
    <td>$c_date</td>
    <td>RESCO CMC</td>
    <td>$fetch->fullname</td>
    <td>$a_dt</td>   
    <td>";
       
            $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM resco_pr_req_details x, resco_pr_req y WHERE x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$fetch->unique_id' ");
            $ftc2 = mysqli_fetch_object($qrt1);

            $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'RESCO CMC' AND y.`pr_no` = '$fetch->rescopr_no'") ;            
            $ftc1 = mysqli_fetch_object($qrt2);

            $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'RESCO CMC' AND x.`pr_no` = '$fetch->rescopr_no' ORDER BY a.`created_on` DESC");
              $ftc3 = mysqli_fetch_object($qrt3);
              if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
                $com_date = date('d-m-Y', strtotime($ftc3->created_on));
              }
              else{
               $com_date = '';
              }
       
     $msgg.="$com_date</td>
    <td>"; if($ftc1->dsq==0) { $stus = "<b style='color:red;font-weight:bold;'>Pending</b>"; } else if($ftc1->dsq>=$ftc2->fnq){ $stus = "<b style='color:green;font-weight:bold;'>Completed</b>"; } else{  $stus = "<b style='color:orange;font-weight:bold;'>In Progress</b>"; } $msgg.="$stus</td>
    <td>";
        
        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

            $start_dte = new DateTime($ftc4->approve_date);
            $end_dte = new DateTime($ftc3->created_on);
            $interval = $start_dte->diff($end_dte);
            $int_dt = $interval->days." days";
            }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($ftc4->approve_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
           $int_dt = $interval->days." days";
            }
       
    $msgg.="$int_dt</td>   
</tr>";
$i++; }  
}else if($pr_type=="ASSETS"){
$result = mysqli_query($con,"SELECT x.*, y.`date` as approve_date,  b.`fullname` FROM `aset_pr` x, `aset_req_details` y, `mstr_emp` b WHERE x.`req_by` = b.`id` AND x.`status` = '1' AND x.id = y.asset_id GROUP BY x.`aset_pr_no` ORDER BY x.`aset_pr_no` asc");               


                    

                    while($fetch=mysqli_fetch_object($result))

                        {
                $c_dt = date('d-m-Y',strtotime($fetch->created_on));
                 $a_dt = date('d-m-Y',strtotime($fetch->approve_date));
    $msgg.="<tr>
    <td>$i</td>
    <td>$fetch->aset_pr_no</td>
    <td>$c_dt</td>
    <td>ASSETS</td>
    <td>$fetch->fullname</td>
    <td>$a_dt</td>   
    <td>";
       
            $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM aset_pr_detail x, aset_pr y WHERE x.`last_id` = y.`id` AND x.`id` = '$fetch->id' ");
            $ftc2 = mysqli_fetch_object($qrt1);

            $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'ASSETS' AND y.`pr_no` = '$fetch->aset_pr_no'") ;            
            $ftc1 = mysqli_fetch_object($qrt2);

            $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'ASSETS' AND x.`pr_no` = '$fetch->aset_pr_no' ORDER BY a.`created_on` DESC");
              $ftc3 = mysqli_fetch_object($qrt3);
              if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
                $com_dt = date('d-m-Y', strtotime($ftc3->created_on));
              }
              else{
                $com_dt = '';
              }
            
       
    $msgg.="$com_dt</td>
    <td>"; if($ftc1->dsq==0) { $stus = "<b style='color:red;font-weight:bold;'>Pending</b>"; } else if($ftc1->dsq>=$ftc2->fnq){ $stus = "<b style='color:green;font-weight:bold;'>Completed</b>"; } else{ $stus = "<b style='color:orange;font-weight:bold;'>In Progress</b>"; } $msgg.="$stus</td>
    <td>";
        
        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

            $start_dte = new DateTime($fetch->approve_date);
            $end_dte = new DateTime($ftc3->created_on);
            $interval = $start_dte->diff($end_dte);
            $int_dt = $interval->days." days";
            }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($fetch->approve_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            $int_dt = $interval->days." days";
            }
       
    $msgg.="$int_dt</td>   
</tr>";
 $i++; }
}
    
       
                       
                        $msgg.="
                    </tbody>
                </table>
            </body>
        </html>";
        //echo $msgg;exit();
        $pdfname="pr_list".time();        



if(isset($msgg) && isset($pdfname)){
    try{
        
        //$html2pdf = new HTML2PDF('P', 'A4', 'en', true, 'UTF-8', array(5, 10, 0, 0));
        $html2pdf = new HTML2PDF('P', 'A4', 'en', true, 'UTF-8', array(5, 5, 5, 5));
        $html2pdf->setDefaultFont("dejavuserif");
        $html2pdf->setTestTdInOnePage(false);
        $html2pdf->pdf->SetDisplayMode('real','continuous');
        //$html2pdf->pdf->SetDisplayMode('fullpage');
        $html2pdf->writeHTML($msgg);
        $pdffilename = "$pdfname.pdf";
        ob_end_clean();
        //$pdffilepath="./".$pdffilename;
        //$html2pdf->Output($pdffilepath,'F');//Save in Local Server
        $html2pdf->Output($pdffilename,'D');//Download Without Saving.

    }catch(HTML2PDF_exception $e){ echo $e; exit; }
}
            
?>
