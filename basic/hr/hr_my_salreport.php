<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php require_once('../new_header.php'); ?>
<title>View Details: Suryam Group</title>

   <style>
      .table-responsive {
      overflow: scroll;
      height: 40em;
      }
      .table-responsive th {
      position: sticky;
      top: 0;
      white-space: nowrap;
      }
      thead tr th {
      background-color:#a2fc8b;
      padding: 10px 40px;
      z-index: 10;
      }
      .table-responsive td, .table-responsive th {      
      white-space: nowrap;
      }
      .table-responsive tfoot td {
      position: sticky;
      bottom: 0;
      white-space: nowrap;
      background: #d43f3a;
      font-weight: 600;
      color: #fff;
      }
   </style>
   

         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3">Employee Salary Info:-</h4>
                   
                  </div>
               </div>

               <div class="row">

                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <?php
                           $emp_id = $_SESSION['ERP_SESS_ID'];
                           
                           $ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$emp_id'");
                           
                           $ftchres = mysqli_fetch_object($ftchqry);
                           
                           $nm = $ftchres->fullname;                 
                        ?>
                        <h4>SALARY REPORT DETAILS OF - <i><?php echo strtoupper($nm); ?></i></h4>
                  
                   
                        <div class="panel panel-default">
                           <!-- /.panel-heading -->                            
                           <div class="panel-body" style="padding:0;">
                              <div class="table-responsive">
                                 <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                       <tr class="stickones" style="background-color:#a2fc8b;">
                                          <th scope="col">Sl. No</th>
                                          <th scope="col">MONTH</th>
                                          <th scope="col">LOCATION</th>
                                          <th scope="col">GRADE</th>
                                          <th scope="col">CONSOL</th>
                                          <th scope="col">PF</th>
                                          <th scope="col">CTC</th>
                                          <th scope="col">PAY DAYS</th>
                                          <th scope="col">CTC PAY</th>
                                          <th scope="col">BASIC</th>
                                          <th scope="col">HRA</th>
                                          <th scope="col">CA</th>
                                          <th scope="col">MA</th>
                                          <th scope="col">INCENTIVE</th>
                                          <th scope="col">SP</th>
                                          <th scope="col">GROSS</th>
                                          <th scope="col">ESI EMYE</th>
                                          <th scope="col">EPF EMYE</th>
                                          <th scope="col">ESI EMPR</th>
                                          <th scope="col">EPF EMPR</th>
                                          <th scope="col">S. ADV</th>
                                          <th scope="col">L. ADV</th>
                                          <th scope="col">AST FIN</th>
                                          <?php $result1 = mysqli_query($con,"SELECT * FROM `hr_mstr_deductions` WHERE `status` = '1'");
                                             while($fetch1=mysqli_fetch_object($result1))
                                             
                                             { echo '<th scope="col">'. $fetch1->deduction_type .'</th>';
                                             
                                             
                                             
                                             }                                  ?>
                                          <th scope="col">NET</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php
                                          $emp_id = $_SESSION['ERP_SESS_ID'];   
                                          
                                          $deptp= mysqli_query($con, "SELECT `basic` FROM `hr_assignment_increment_archive_new` WHERE `employee_name` = '$emp_id'");
                                          
                                                $ftpdept= mysqli_fetch_object($deptp);
                                          
                                                $basic = (int)str_replace(',', '',$ftpdept->basic);                       
                                          
                                          $viewquery = mysqli_query($con, "SELECT x.*, y.`month`, y.`id` as rowId FROM `hr_employee_salary_report` x, `hr_employee_salary_processing` y WHERE x.`unique_id` = y.`id` AND y.`f_appr` = '3' AND x.`emp_id` = '$emp_id' ORDER BY y.`id` DESC");

                                            $i = 1;
                                          
                                            while ($fetchview =mysqli_fetch_object($viewquery)) {
                                          

                                             $time = explode('-', $fetchview->month);
                                          
                                              $d=cal_days_in_month(CAL_GREGORIAN,$time[1],$time[0]);
                                          
                                              $last_date = $fetchview->month.'-'.$d.' 00:00:00';  
                                          
                                              $query7 = mysqli_query($con,"SELECT x.`pd` FROM `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE y.`m_actn`='1' AND y.`hamd_req_id` = x.`unique_id` AND x.`pyear` = '$time[0]' AND x.`pmonth` = '$time[1]' AND x.`mstr_id` = '$emp_id'"); 
                                          
                                                 $count1 = mysqli_num_rows($query7);
                                          
                                                if($count1 > 0) {
                                          
                                                $exp7 = mysqli_fetch_object($query7);
                                          
                                                $working_days =  $exp7->pd;
                                          
                                              }else{
                                          
                                                  $working_days =  0;
                                          
                                              }  
                                          
                                          
                                          
                                                if (isset($fetchview->console) && ($fetchview->console=='No' || $fetchview->console=='n/a')) {
                                 
                                                    $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                 
                                                  $exp1 = mysqli_fetch_object($query1);
                                 
                                                  $epf_rate = $exp1->value;
                                 
                                                  $epf = $basic*$epf_rate/100;                           
                                 
                                                  $query2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                 
                                                  $exp2 = mysqli_fetch_object($query2);
                                 
                                                  $esi_rate = $exp2->value;                         
                                 
                                                  $gross =  ($fetchview->ctc - $epf) * 100 / (100 + $esi_rate);
                                 
                                                  $gross2 = $fetchview->ctc - $epf;
                                 
                                                  $query3 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI APPLICABLE UPTO' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                 
                                                  $exp3 = mysqli_fetch_object($query3);
                                 
                                                  $esi_upto = $exp3->value;
                                 
                                                  if($gross2>$esi_upto) {                            
                                 
                                                    $total_gross = $gross2;
                                 
                                                    $esi_appli = 'No';
                                 
                                                    $esi_emye = 0;
                                 
                                                    $esi_empr=0;
                                 
                                                  }  else {
                                 
                                                    $total_gross = $gross;
                                 
                                                    $esi_appli = 'Yes';
                                 
                                                    $query4 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                 
                                                  $exp4 = mysqli_fetch_object($query4);
                                 
                                                  $esi_emye = $total_gross * $exp4->value/100;
                                 
                                                  $esi_empr = $gross*$esi_rate/100;         
                                 
                                                  }
                                 
                                                  } else{ $epf = 0; $esi = 0; $esi_emye=0; $esi_empr=0; $total_gross = $fetchview->ctc; }
                                 
                                 
                                 
                                                 $total_gross1 = $total_gross/$d*$working_days;
                                 
                                                  $esi_emye1 = $esi_emye/$d*$working_days;
                                 
                                                  $sp1 = (float)$total_gross1 - ((float)$fetchview->basic + (float)$fetchview->hra + (float)$fetchview->ca + (float)$fetchview->ma + (float)$fetchview->inc);

                                                  $net = $total_gross1 - ($esi_emye1 + $fetchview->epf + $fetchview->s_adv + $fetchview->l_adv + $fetchview->ast_fin);    
                                          
                                             ?>                           
                                       <tr style="cursor: pointer;" onclick="window.open('print_salary_slip.php?id=<?php echo $fetchview->id;?>', '_blank');">
                                          <td><?php echo $i; ?></td>
                                          <td>
                                             <?php 
                                                if (isset($fetchview->req_id)){ 
                                                
                                                  echo $fetchview->month; 
                                                
                                                } ?>
                                          </td>
                                          <td>
                                             <?php $locp= mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$fetchview->location_id'");
                                                $ftploc= mysqli_fetch_object($locp);                                      
                                                
                                                echo $ftploc->lname; 
                                                
                                                ?>
                                          </td>
                                          <td>
                                             <?php echo $fetchview->grade;?>
                                          </td>
                                          <td>
                                             <?php if (isset($fetchview->console)) { 
                                                echo $fetchview->console; 
                                                
                                                } 
                                                
                                                ?>
                                          </td>
                                          <td>
                                             <?php if (isset($fetchview->epfappli)) { 
                                                echo $fetchview->epfappli; 
                                                
                                                } 
                                                
                                                ?>
                                          </td>
                                          <td align="right">
                                             <?php echo $fetchview->ctc;?>
                                          </td>
                                          <td align="right"><?php echo $fetchview->pay_days;?></td>
                                          <td align="right"><?php echo $fetchview->ctc_pay;?></td>
                                          <td align="right"><?php echo $fetchview->basic;?></td>
                                          <td align="right"><?php echo $fetchview->hra;?></td>
                                          <td align="right"><?php echo $fetchview->ca;?></td>
                                          <td align="right"><?php echo $fetchview->ma;?></td>
                                          <td align="right"><?php echo $fetchview->inc;?></td>
                                          <td align="right"><?php echo round($sp1);?></td>
                                          <td align="right"><?php echo round($total_gross1);?></td>
                                          <td align="right"><?php echo round($esi_emye/$d*$working_days);?></td>
                                          <td align="right"><?php echo round($fetchview->epf);?></td>
                                          <td align="right"><?php echo round($esi_empr/$d*$working_days);?></td>
                                          <td align="right"><?php echo round($fetchview->epf_empr);?></td>
                                          <td align="right"><?php echo $fetchview->s_adv;?></td>
                                          <td align="right"><?php echo $fetchview->l_adv;?></td>
                                          <td align="right"><?php echo $fetchview->ast_fin;?></td>
                                          <?php //$result3 = mysqli_query($con,"SELECT x.* FROM `hr_employee_total_deduction` x, `hr_mstr_deductions` y WHERE x.`meta_key` = y.`id` AND  `req_id`= '".$fetchview->rowId."'");
                                             $result3 = mysqli_query($con,"SELECT * FROM `hr_mstr_deductions` WHERE `status` = '1'");
                                             
                                             $total_appr_amount = 0;
                                             
                                             while($fetch3=mysqli_fetch_object($result3))
                                             
                                             {
                                             
                                             
                                             
                                             $result2 = mysqli_query($con,"SELECT * FROM `hr_employee_salary_deduction` WHERE `req_id` = '$fetchview->rowId' AND `emp_id` = '$emp_id' AND `meta_key` = '$fetch3->id' "); 
                                             
                                             $count1 = mysqli_num_rows($result2); 
                                             
                                             if($count1 > 0) {                                 
                                             
                                             $fetch2=mysqli_fetch_object($result2);
                                             
                                             echo '<td align="right">'.$fetch2->meta_value.'</td>';$appr_amount = $fetch2->meta_value;
                                             
                                             
                                             } else{ echo '<td align="right">0.00</td>'; $appr_amount = 0;}  $total_appr_amount = $total_appr_amount + round($appr_amount);}     ?>                           
                                          <td align="right"><?php echo round($net - $total_appr_amount);?></td>
                                       </tr>
                                       <?php
                                          $i++; 
                                          
                                          }?>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                           <!-- /.panel-body -->
                        </div>

                     <!-- //Body Ends Here -->      
                  </div>
                  <!-- //Body Ends Here -->      
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
   <?php require_once('../new_footer.php'); ?>