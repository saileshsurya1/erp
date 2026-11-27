<?php
// require_once('../../auth.php');
session_start();
require_once('../config.php');
include_once('../mpdf/mpdf/mpdf.php');
include_once('../approvalmatrixfunction.php');


    $mpdf = new mPDF('c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Calibri',    // default font family
    10,    // margin_left
    10,    // margin right
    10,    // margin top
    10,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L');  // L - landscape, P - portrait

    // Set a simple Footer including the page number
    $mpdf->setFooter('{PAGENO}'); 
    ob_start();
    ?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">Manual punch in/out report....</h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                  <thead>
                     <tr>
                       <th>S/N</th>
                       <th>REQUEST DATE</th>
                       <th>EMPLOYEE NAME</th>
                       <th>DEPARTMENT</th>
                       <th>DEPARTMENT HEAD</th>
                       <th>APPLIED FOR DATE</th>
                       <th>TYPE</th>
                       <th>IN/OUT TIME</th>
                       <th>AGING</th>
                       <th>STATUS</th>
                     </tr>
                  </thead>
                  <tbody>
                     <?php
                        $result = mysqli_query($con,"SELECT x.*,y.`fullname`, z.`dept_name`,a.`dept_head` FROM `hr_attendance_mstr` x, `mstr_emp` y, `hr_department` z, `hr_employee_service_register` a WHERE x.`mstr_emp_id`= y.`id` AND x.`dept`= z.`id` AND x.`srvc_reg_id`=a.`id` AND (x.`in_status`='2' OR x.`out_status`='2') ORDER BY x.`created_on` DESC");
                        $k =1;
                        $b ="";
                        $a="";
                        while ($sitedetails = mysqli_fetch_object($result)) {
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

                              if($sitedetails->in_status == '2'){ 
                                  if($sitedetails->in_app_status == '0'){ 
                                    $pendWith = 'Pending at '.$a; 
                                  }else if($sitedetails->in_app_status == '2'){ 
                                    $pendWith = 'Pending at Babita Singh'; 
                                  }else if($sitedetails->in_app_status == '3'){ 
                                    $pendWith = 'Approved'; 
                                  }else if($sitedetails->in_app_status == '4'){ 
                                    $nameclrin = ftchname($con,$sitedetails->dept_appr_by_in);
                                    $pendWith = 'Rejected by '.$nameclrin; 
                                  }else if($sitedetails>in_app_status == '5'){
                                    $nameclrin = ftchname($con,$sitedetails->hr_appr_by_in);
                                    $pendWith = 'Rejected by '.$nameclrin; 
                                  }
                                } 
                      ?>   
                            <tr>
                               <td><?php echo $k;?></td>
                               <td><?php echo $requestdt;?></td>
                               <td><?php echo $sitedetails->fullname; ?></td>
                               <td><?php echo $sitedetails->dept_name; ?></td>
                               <td><?php echo $sitedetails->dept_name; ?></td>
                               <td><?php echo date('d-m-Y', strtotime($sitedetails->pdate)); ?></td>
                               <td><?php echo $b; ?></td>
                               <td><?php echo $outtime; ?></td>
                               <td><?php echo $diff1; ?></td>
                               <td><?php echo $pendWith; ?></td>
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

                            if($sitedetails->out_status == '2'){
                              $b="OUT"; 
                              $typ="out"; 
                            }

                           if($sitedetails->out_status == '2'){
                            $outtime = date('H:i:s', strtotime($sitedetails->m_out_time));
                           }else{ 
                            $outtime = '00:00:00'; 
                            }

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

                              if($sitedetails->out_status == '2'){ 
                                if($sitedetails->out_app_status == '0'){ 
                                  $pendWith = 'Pending at '.$a; 
                                }else if($sitedetails->out_app_status == '2'){ $pendWith = 'Pending at Babita Singh'; 
                                }else if($sitedetails->out_app_status == '3'){ 
                                  $pendWith = 'Approved'; 
                                }else if($sitedetails->out_app_status == '4'){ 
                                  $nameclrout = ftchname($con,$sitedetails->dept_appr_by_out);
                                  $pendWith = 'Rejected by '.$nameclrout; 
                                }else if($sitedetails>out_app_status == '5'){ 
                                  $nameclrout = ftchname($con,$sitedetails->hr_appr_by_out);
                                  $pendWith = 'Rejected by '.$nameclrout;
                                }
                              }

                      ?>
                            <tr>
                               <td><?php echo $k;?></td>
                               <td><?php echo $requestdt;?></td>
                               <td><?php echo $sitedetails->fullname; ?></td>
                               <td><?php echo $sitedetails->dept_name; ?></td>
                               <td><?php echo $sitedetails->dept_name; ?></td>
                               <td><?php echo date('d-m-Y', strtotime($sitedetails->pdate)); ?></td>
                               <td><?php echo $b; ?></td>
                               <td><?php echo $outtime; ?></td>
                               <td><?php echo $diff1; ?></td>
                               <td><?php echo $pendWith; ?></td>
                            </tr>
                      <?php 
                               }
                            $k++;    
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
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); 
$stylesheet = '<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        border: 1px solid black;
       
        text-align: left;
    }
    th {
        background-color: #bce8f1;
    }
    
</style>';

$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Manual_punch_in_out_report.pdf', 'D'); 
exit;
?>

