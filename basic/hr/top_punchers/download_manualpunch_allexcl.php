<?php
  header("Cache-Control: no-cache, must-revalidate");
  header("Content-type: application/x-msdownload");
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Type: application/x-msexcel');
  require_once('../auth.php');
  require_once('../config.php');
  include_once('../approvalmatrixfunction.php');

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
            <th class="text-center operations">RA</th>
            <th class="text-center operations">Applied Time</th>
            <th class="text-center operations">In/Out Bio Time</th>
            <th class="text-center operations">User Msg</th>
         </tr>
      </thead>
      <tbody>
         <?php
            $result = mysqli_query($con,"SELECT x.*,y.`fullname`, z.`dept_name`,a.`dept_head` FROM `hr_attendance_mstr` x, `mstr_emp` y, `hr_department` z, `hr_employee_service_register` a WHERE x.`mstr_emp_id`= y.`id` AND x.`dept`= z.`id` AND x.`srvc_reg_id`=a.`id` AND (x.`in_status`='2' OR x.`out_status`='2') ORDER BY x.`created_on` DESC");
            $k =1;
            $b ="";
            $a="";
            while ($sitedetails = mysqli_fetch_object($result)) {
              $dh_name=$sitedetails->dept_head;
              $ftchname = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$dh_name'");
              $ftchnamers = mysqli_fetch_object($ftchname);

              $raftch = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$sitedetails->r_authority'");
              $raftchrs = mysqli_fetch_object($raftch);

              if($sitedetails->in_status == '2' ){
                if($sitedetails->in_status == '2' && $sitedetails->min_entry_time != '0000-00-00 00:00:00'){
                  $indttime = $sitedetails->min_entry_time;
                  $requestdt = date('d-m-Y', strtotime($indttime)); 
                }else{ 
                  $requestdt = '0000-00-00 00:00:00'; 
                }

                if($sitedetails->in_status == '2'){
                 $b="IN"; $typ="in"; 
                }else if($sitedetails->out_status == '2'){
                  $b="OUT"; $typ="out"; 
                }

                if($sitedetails->in_status == '2'){
                  $outtime = $sitedetails->m_in_time;
                }else{ 
                  $outtime = '00:00:00'; 
                }

                
          ?>   
                <tr>
                   <td><?php echo $k;?></td>
                   <td><?php echo $requestdt;?></td>
                   <td><?php echo $sitedetails->fullname; ?></td>
                   <td><?php echo $sitedetails->dept_name; ?></td>
                   <td><?php echo $ftchnamers->fullname; ?></td>
                   <td><?php echo date('d-m-Y', strtotime($sitedetails->pdate)); ?></td>
                   <td><?php echo $b; ?></td>
                   <td><?php echo $outtime; ?></td>
                   <?php
                      $fnlapprdt = $sitedetails->hr_appr_time_in;
                      $requestdt = $sitedetails->min_entry_time;
                      $cdate = date('Y-m-d h:i:s');
                      if((isset($fnlapprdt) && $fnlapprdt != '0000-00-00 00:00:00') && (isset($requestdt) && $requestdt !='0000-00-00 00:00:00' )){
                           
                            $origin = new DateTime($fnlapprdt);
                            $target = new DateTime($requestdt);
                            $interval = $origin->diff($target);
                            $diff1 = $interval->format('%R%a days');
                         } else {  
                          
                          $origin = new DateTime($cdate);
                          $target = new DateTime($requestdt);
                          $interval = $origin->diff($target);
                          $diff1 = $interval->format('%R%a days');
                        }
                    ?>
                   <td><?php echo $diff1; ?></td>

                   <?php 
                       $dh_name1=$sitedetails->dept_appr_by_in;
                       $dh_name2=$sitedetails->hr_appr_by_in;
                       $ftchname1 = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$dh_name1'");
                       $ftchnamers1 = mysqli_fetch_object($ftchname1);
                       $ftchname2 = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$dh_name2'");
                       $ftchnamers2 = mysqli_fetch_object($ftchname2);

                      if($sitedetails->in_status == '2'){ 
                        if($sitedetails->in_app_status == '0'){ 
                          $pendWith = 'Pending at '.$raftchrs->fullname; 
                        }else if($sitedetails->in_app_status == '2'){ 
                          $pendWith = 'Pending at Babita Singh'; 
                        }else if($sitedetails->in_app_status == '3'){ 
                          $pendWith = 'Approved'; 
                        }else if($sitedetails->in_app_status == '4'){ 
                          $nameclrin = $ftchnamers1->fullname;
                          $pendWith = 'Rejected by '.$nameclrin; 
                        }else if($sitedetails->in_app_status == '5'){
                          $nameclrin = $ftchnamers2->fullname;
                          $pendWith = 'Rejected by '.$nameclrin; 
                        }
                      }
                   ?>
                   <td><?php echo $pendWith; ?></td>
                   <td><?php echo $raftchrs->fullname; ?></td>
                    <?php 
                      if($typ == 'in'){
                        $app_time= date('d-m-Y H:i:s', strtotime($sitedetails->min_entry_time));
                      }else if($typ == 'out'){
                       $app_time= date('d-m-Y H:i:s', strtotime($sitedetails->mout_entry_time)); 
                      }
                      
                    ?>
                   <td><?php echo $app_time; ?></td>
                     <?php  
                        $ftchbiodata = mysqli_query($con,"SELECT MIN(`attend_time`) AS intime, MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$sitedetails->mstr_emp_id' AND date(`attend_time`)='$sitedetails->pdate'");
                        $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
                          if(isset($ftchbiodatars->intime) || isset($ftchbiodatars->outtime)){
                            if($typ == 'in' && ($ftchbiodatars->intime != '0000-00-00 00:00:00')) $bio_time =date('H:i:s' ,(strtotime($ftchbiodatars->intime)));
                            else if($typ == 'out' && ($ftchbiodatars->outtime != '0000-00-00 00:00:00')) $bio_time =date('H:i:s' ,(strtotime($ftchbiodatars->outtime)));
                            else if(isset($ftchbiodatars->intime) || isset($ftchbiodatars->outtime)) $bio_time ='00:00:00';
                       }else{
                           $bio_time ='00:00:00';
                       }
                     ?>
                   <td><?php echo $bio_time; ?></td>
                   <?php 
                    if($typ == 'in')$msg= $sitedetails->user_msgi;
                    else if($typ == 'out')$msg= $sitedetails->user_msgo;
                   ?> 
                   <td><?php echo $msg; ?></td>

                </tr>
          <?php 
              }
              if($sitedetails->out_status == '2'){

                if($sitedetails->out_status == '2' && $sitedetails->mout_entry_time != '0000-00-00 00:00:00'){
                  $outdttime = $sitedetails->mout_entry_time; 
                  $requestdt = date('d-m-Y', strtotime($outdttime)); 
                }else{ 
                  $requestdt = '0000-00-00 00:00:00'; 
                }
                
                if($sitedetails->out_status == '2'){$b="OUT"; $typ="out"; }

                if($sitedetails->out_status == '2'){
                 $outtime = date('H:i:s', strtotime($sitedetails->m_out_time));
                 }else{ $outtime = '00:00:00'; }

          ?>
                <tr>
                   <td><?php echo $k;?></td>
                   <td><?php echo $requestdt;?></td>
                   <td><?php echo $sitedetails->fullname; ?></td>
                   <td><?php echo $sitedetails->dept_name; ?></td>
                   <td><?php echo $ftchnamers->fullname; ?></td>
                   <td><?php echo date('d-m-Y', strtotime($sitedetails->pdate)); ?></td>
                   <td><?php echo $b; ?></td>
                   <td><?php echo $outtime; ?></td>
                   <?php
                      $fnlapprdt = $sitedetails->hr_appr_time_out;
                      $requestdt = $sitedetails->mout_entry_time;
                      $cdate = date('Y-m-d h:i:s');

                      if((isset($fnlapprdt) && $fnlapprdt != '0000-00-00 00:00:00') && (isset($requestdt) && $requestdt !='0000-00-00 00:00:00' )){
                            $fnlapprdtt = date('Y-m-d', strtotime($fnlapprdt));
                            $origin = new DateTime($fnlapprdtt);
                            $target = new DateTime($requestdt);
                            $interval = $origin->diff($target);
                            $diff1 = $interval->format('%R%a days');
                         } else {  
                          $diff1 = '0 days';
                         }
                    ?>
                   <td><?php echo $diff1; ?></td>

                   <?php 

                   $dh_name1=$sitedetails->dept_appr_by_out;
                   $dh_name2=$sitedetails->hr_appr_by_out;
                   $ftchname1 = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$dh_name1'");
                   $ftchnamers1 = mysqli_fetch_object($ftchname1);
                   $ftchname2 = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$dh_name2'");
                   $ftchnamers2 = mysqli_fetch_object($ftchname2);

                      if($sitedetails->out_status == '2'){ 
                        if($sitedetails->out_app_status == '0'){ 
                          $pendWith = 'Pending at '.$raftchrs->fullname; 
                        }else if($sitedetails->out_app_status == '2'){ $pendWith = 'Pending at Babita Singh'; 
                        }else if($sitedetails->out_app_status == '3'){ 
                          $pendWith = 'Approved'; 
                        }else if($sitedetails->out_app_status == '4'){ 
                          $nameclrout = $ftchnamers1->fullname;
                          $pendWith = 'Rejected by '.$nameclrout; 
                        }else if($sitedetails->out_app_status == '5'){ 
                          $nameclrout = $ftchnamers2->fullname;
                          $pendWith = 'Rejected by '.$nameclrout;
                        }
                      }
                   ?>
                   <td><?php echo $pendWith; ?></td>
                   <td><?php echo $raftchrs->fullname; ?></td>
                   <?php 
                      if($typ == 'in'){
                        $app_time= date('d-m-Y H:i:s', strtotime($sitedetails->min_entry_time));
                      }else if($typ == 'out'){
                       $app_time= date('d-m-Y H:i:s', strtotime($sitedetails->mout_entry_time)); 
                      }
                      
                    ?>
                   <td><?php echo $app_time; ?></td>
                   <?php  
                        $ftchbiodata = mysqli_query($con,"SELECT MIN(`attend_time`) AS intime, MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$sitedetails->mstr_emp_id' AND date(`attend_time`)='$sitedetails->pdate'");
                        $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
                          if(isset($ftchbiodatars->intime) || isset($ftchbiodatars->outtime)){
                            if($typ == 'in' && ($ftchbiodatars->intime != '0000-00-00 00:00:00')) $bio_time =date('H:i:s' ,(strtotime($ftchbiodatars->intime)));
                            else if($typ == 'out' && ($ftchbiodatars->outtime != '0000-00-00 00:00:00')) $bio_time =date('H:i:s' ,(strtotime($ftchbiodatars->outtime)));
                            else if(isset($ftchbiodatars->intime) || isset($ftchbiodatars->outtime)) $bio_time ='00:00:00';
                       }else{
                           $bio_time ='00:00:00';
                       }
                     ?>
                   <td><?php echo $bio_time; ?></td>
                   <?php 
                    if($typ == 'in')$msg= $sitedetails->user_msgi;
                    else if($typ == 'out')$msg= $sitedetails->user_msgo;
                   ?> 
                   <td><?php echo $msg; ?></td>
                </tr>
          <?php 
                   }
                $k++;    
               } 
          ?> 
      </tbody>
    </table>
