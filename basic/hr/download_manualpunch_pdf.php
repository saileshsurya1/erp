<?php
require_once('../auth.php');
require_once('../config.php');
include_once("../mpdf/mpdf/mpdf.php");
//require_once("../finance/html2pdf/html2pdf.class.php");
include_once('../approvalmatrixfunction.php');

  $mpdf = $mpdf = new mPDF('c','', 0,'Arial',5,5,8,8,5,5,'P');
  $mpdf->setFooter('{PAGENO}');      
  ob_start();
  $sl=1;
   $created_by = $_SESSION['ERP_SESS_ID'];
     ?>
 <style type='text/css'>

   table {
       border-collapse: collapse;
       font-size: 12px;
     }

     table, td, th {
       border: 1px solid lightgrey;
     }

     table>tbody>tr>td{
         padding-top: 15px !important;padding-bottom: 15px !important;
     }
</style>
 <div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table width="100%">
                  <thead class='bg-dark'>
                     <tr bgcolor="#bce8f1;" style="font-size:5%;">
                        <td colspan="15" align="center" ><strong >WFH LIST PDF REPORT</strong></td>
                     </tr>
                      <tr bgcolor="#bce8f1;">
                         <th style="width:5%;">S/N</th>
                         <th style="width:2%;">REQUEST DATE</th>
                         <th style="width:2%;">EMPLOYEE NAME</th>
                         <th>DEPARTMENT</th>
                         <th class=>DEPARTMENT HEAD</th>
                         <th class=>APPLIED FOR DATE</th>
                         <th class=>TYPE</th>
                         <th class=>IN/OUT TIME</th>
                         <th class=>AGING</th>
                         <th class=>STATUS</th>
                         
                      </tr>
                  </thead>
                  <tbody>
                     <?php
                     $sl=1;
   $result = mysqli_query($con,"SELECT x.*,y.`fullname`, z.`dept_name` FROM `hr_attendance_mstr` x, `mstr_emp` y, `hr_department` z WHERE x.`mstr_emp_id`= y.`id` AND x.`dept`= z.`id` AND (x.`in_status`='2' OR x.`out_status`='2') ORDER BY x.created_on DESC");
  
                       while ($row = mysqli_fetch_object($result)) {
                      if($sitedetails->in_status == '2' )
                                                {
                                             ?>   
                                          <tr>
                                             <td><?php echo $k;?></td>
                                             <!-- Request Date -->
                                             <td><?php if($sitedetails->in_status == '2' && $sitedetails->min_entry_time != '0000-00-00 00:00:00'){ $indttime = $sitedetails->min_entry_time; echo $requestdt = date('Y-m-d', strtotime($indttime)); 
                                                }else{ echo '0000-00-00 00:00:00'; } ?></td>
                                               
                                             <!-- Full Name -->
                                             <td><?php echo $sitedetails->fullname; ?></td>
                                             <!-- Department Name -->
                                             <td><?php echo $sitedetails->dept_name; ?></td>
                                             <!-- Department Head Name -->
                                             <td><?php 
                                                $namecl = ftchname($con,$sitedetails->r_authority);
                                                
                                                echo $namecl;?></td>
                                             <!-- Applied for date -->
                                             <td><?php echo $sitedetails->pdate; ?></td>
                                             <!-- Type -->
                                             <td><?php echo 'IN'; ?></td>
                                             <!-- IN/OUT Time -->
                                             <td><?php if($sitedetails->in_status == '2'){ echo $sitedetails->m_in_time; }else if($sitedetails->out_status == '2'){ echo $outtime = date('H:i:s', strtotime($sitedetails->m_out_time)); }?></td>
                                             <!-- Ageing -->
                                             <td><?php //date difference of applied date and final approval date
                                                if((isset($fnlapprdt) && $fnlapprdt != '0000-00-00 00:00:00') && (isset($requestdt) && $requestdt !='0000-00-00' )){
                                                 $fnlapprdtt = date('Y-m-d', strtotime($fnlapprdt));
                                                 $origin = new DateTime($fnlapprdtt);
                                                 $target = new DateTime($requestdt);
                                                 $interval = $origin->diff($target);
                                                 echo $interval->format('%R%a days');
                                                   
                                                // echo $days  = (strtotime($fnlapprdt) - strtotime($requestdt))
                                                }
                                                else
                                                { echo '0 days'; }
                                                ?></td>
                                             <!-- Status -->
                                             <td><?php 
                                                if($sitedetails->in_status == '2'){ 
                                                    if($sitedetails->in_app_status == '0'){ echo 'Pending at '.$namecl; }
                                                    else if($sitedetails->in_app_status == '2'){ echo 'Pending at Babita Singh'; }
                                                    else if($sitedetails->in_app_status == '3'){ echo 'Approved'; }
                                                    else if($sitedetails->in_app_status == '4'){ $nameclrin = ftchname($con,$sitedetails->dept_appr_by_in);
                                                     echo 'Rejected by '.$nameclrin; }
                                                    else if($sitedetails>in_app_status == '5'){ $nameclrin = ftchname($con,$sitedetails->hr_appr_by_in);
                                                     echo 'Rejected by '.$nameclrin; }
                                                   }
                                                  ?>
                                             </td>
                                             <td class="text-center"><a href="viewdetailpunchreport.php?emp_id=<?php echo $sitedetails->mstr_emp_id; ?>&datep=<?php echo $sitedetails->pdate;?>&type=in" style="text-decoration:none;"  ><button class="btn btn-success btn-xs"><b>VIEW</b></button></a></td>
                                          </tr>
                                          <?php 
                                             }
                                             if($sitedetails->out_status == '2'){
                                             
                                             ?>
                                          <tr>
                                             <td><?php if($sitedetails->in_status == '2'){$j= $k+1; echo $j; $k=$j; }else{echo $k;}?></td>
                                             <!-- Request Date -->
                                             <td><?php if($sitedetails->out_status == '2' && $sitedetails->mout_entry_time != '0000-00-00 00:00:00'){ $outdttime = $sitedetails->mout_entry_time; echo $requestdt = date('Y-m-d', strtotime($outdttime)); 
                                                }else{ echo '0000-00-00 00:00:00'; } ?></td>
                                                
                                             <!-- Full Name -->
                                             <td><?php echo $sitedetails->fullname; ?></td>
                                             <!-- Department Name -->
                                             <td><?php echo $sitedetails->dept_name; ?></td>
                                             <!-- Department Head Name -->
                                             <td><?php 
                                                $namecl = ftchname($con,$sitedetails->r_authority);
                                                
                                                echo $namecl;?></td>
                                             <!-- Applied for date -->
                                             <td><?php echo $sitedetails->pdate; ?></td>
                                             <!-- Type -->
                                             <td><?php echo 'OUT'; ?></td>
                                             <!-- IN/OUT Time -->
                                             <td><?php if($sitedetails->out_status == '2'){ echo $outtime = date('H:i:s', strtotime($sitedetails->m_out_time)); }else{ echo '00:00:00'; } ?></td>
                                             <!-- Ageing -->
                                             <td><?php //date difference of applied date and final approval date
                                                if((isset($fnlapprdt) && $fnlapprdt != '0000-00-00 00:00:00') && (isset($requestdt) && $requestdt !='0000-00-00' )){
                                                 $fnlapprdtt = date('Y-m-d', strtotime($fnlapprdt));
                                                 $origin = new DateTime($fnlapprdtt);
                                                 $target = new DateTime($requestdt);
                                                 $interval = $origin->diff($target);
                                                 echo $interval->format('%R%a days');
                                                   
                                                // echo $days  = (strtotime($fnlapprdt) - strtotime($requestdt))
                                                }
                                                else
                                                { echo '0 days';}
                                                ?></td>
                                             <!-- Status -->
                                             <td><?php  if($sitedetails->out_status == '2'){ 
                                                if($sitedetails->out_app_status == '0'){ echo 'Pending at '.$namecl; }
                                                else if($sitedetails->out_app_status == '2'){ echo 'Pending at Babita Singh'; }
                                                else if($sitedetails->out_app_status == '3'){ echo 'Approved'; }
                                                else if($sitedetails->out_app_status == '4'){ $nameclrout = ftchname($con,$sitedetails->dept_appr_by_out);
                                                 echo 'Rejected by '.$nameclrout; }
                                                else if($sitedetails>out_app_status == '5'){ $nameclrout = ftchname($con,$sitedetails->hr_appr_by_out);
                                                 echo 'Rejected by '.$nameclrout; }
                                                } ?>
                                             </td>
                                             <td class="text-center"><a href="viewdetailpunchreport.php?emp_id=<?php echo $sitedetails->mstr_emp_id; ?>&datep=<?php echo $sitedetails->pdate;?>&type=out" style="text-decoration:none;"><button class="btn btn-success btn-xs"><b>VIEW</b></button></a></td>
                                          </tr>
                                          <?php 
                                             }
                        $sl++;    
                           } 
                        ?> 
                  </tbody>
                </table>
            </div>
         </div>
      </div>
               
<?php
 $html = ob_get_contents();
 ob_end_clean();
 $mpdf->WriteHTML($html);
 //$mpdf->Output('wfh_report_list'.time().'.pdf','I'); 
 $mpdf->Output('wfh_list'.time().'.pdf','D');
 exit();
?>
 