<?php
 header("Cache-Control: no-cache, must-revalidate");
  header("Content-type: application/x-msdownload");
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Type: application/x-msexcel');
  require_once('../auth.php');
  require_once('../config.php');
  include_once('../approvalmatrixfunction.php');

  if(isset($_GET['tabValue'])) {
   $tabid = $_GET['id'];
   //print_r($_GET); exit;
      //==============use function=========
 $filename="manualpunch_report".time().".xls";
 //print_r($filename);
  header("Content-Disposition: attachment; filename=$filename"); 
  header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
  header("Expires: 0");
    ?>
    <table>
      <thead class="bg-dark">
         <tr><td colspan='14' align='center'><strong>MANUAL PUNCHER'S EXCEL REPORT</strong></td></tr>
         <tr>
            <th class=>S/N</th>
            <th class="invoicenum">REQUEST DATE</th>
            <th class="text-center rwqno">NAME</th>
            <th class="text-center pi">DEPARTMENT</th>
            <th class="invoicenum">DEPARTMENT HEAD</th>
            <th class="text-center rwqno">APPLIED FOR DATE</th>
            <th class="text-center rwqno">TYPE</th>
            <th class="text-center status">IN/OUT TIME</th>
            <th class="text-center operations">AGING</th>
            <th class="text-center operations">STATUS</th>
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
               } 
            ?> 
      </tbody>
    </table>
  <?php 
  } 
  ?>