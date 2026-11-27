<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Details: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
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
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 

                <div class="row">
                <!-- Body Starts Here -->   
               
               <legend><h5><b> Employee Salary Info:-</b></h5></legend>
                <div class="container-fluid">
                <!-- Body Starts Here --> 
                <div class="row">
                
          <?php
            $emp_id = $_SESSION['ERP_SESS_ID'];
            $ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$emp_id'");
            $ftchres = mysqli_fetch_object($ftchqry);
            $nm = $ftchres->fullname;                
          ?>
            <h4>SALARY REPORT DETAILS OF - <i><?php echo strtoupper($nm); ?></i></h4>
          
        </div>
                    <div class="row">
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
                            <th scope="col">DEPARTMENT</th> 
                            <th scope="col">GRADE</th>
                            <th scope="col">CONSOL</th>
                            <th scope="col">PF</th>                            
                            <th scope="col">CTC</th>
                            <th scope="col">PAY DAYS</th>
                            <th scope="col">ARR. PAY DAYS</th>
                            <th scope="col">CTC PAY</th>
                            <th scope="col">ARR. CTC PAY</th>
                            <th scope="col">BASIC</th>
                            <th scope="col">HRA</th>
                            <th scope="col">CA</th>
                            <th scope="col">MA</th>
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
                            <th scope="col">NET SAL</th>
                            <th scope="col">FDA</th>
                            <th scope="col">NET PAY</th>                                                      
                          </tr>
                        </thead>
                        <tbody>
                         
                        <?php
                        $emp_id = $_SESSION['ERP_SESS_ID'];   


                        $deptp= mysqli_query($con, "SELECT z.`basic` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = '$emp_id' UNION ALL SELECT  z.`basic` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` AND k.`id` = '$emp_id'");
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
                                         } else{ $epf = 0; $esi = 0; $esi_emye=0; $esi_empr=0; }

                                        $total_gross1 = $total_gross/$d*$working_days;
                                         $esi_emye1 = $esi_emye/$d*$working_days;

                                         
                                         $esi_empr2 = (int)str_replace(',', '',$fetchview->esi_empr_arrear);
                                         $esi_emye2 = (int)str_replace(',', '',$fetchview->esi_emye_arrear);         
                                         $total_gross2 = (int)str_replace(',', '',$fetchview->gross_arrear);


                                         //$sp1 = (float)$total_gross1 - ((float)$fetchview->basic + (float)$fetchview->hra + (float)$fetchview->ca + (float)$fetchview->ma);

                                         $sp1 = ((float)$total_gross1 + (float)$total_gross2) - ((float)$fetchview->basic + (float)$basic1 + (float)$fetchview->hra_pay + (float)$fetchview->ca_pay + (float)$fetchview->ma_pay);
                                         
                                         $net = $total_gross1 + $total_gross2 - ($esi_emye1 + $fetchview->esi_emye_arrear + $fetchview->epf_pay + $fetchview->s_adv + $fetchview->l_adv + $fetchview->ast_fin);    

                         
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
                                    <?php         
                                    $deptp= mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$fetchview->department_id'");
                                       $ftpdept= mysqli_fetch_object($deptp);                                      
                                       echo $ftpdept->dept_name; 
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
                                  <td align="right"><?php echo $fetchview->arrear_day;?></td>
                                  <td align="right"><?php echo $fetchview->ctc_pay;?></td>
                                  <td align="right"><?php echo $fetchview->arrear_ctc_pay;?></td>
                                  <td align="right"><?php echo $fetchview->basic_pay;?></td> 
                                  <td align="right"><?php echo $fetchview->hra_pay;?></td>                                  
                                  <td align="right"><?php echo $fetchview->ca_pay;?></td>
                                  <td align="right"><?php echo $fetchview->ma_pay;?></td>
                                  <td align="right"><?php echo round($sp1);?></td>
                                  <td align="right"><?php echo round($total_gross1+$total_gross2);?></td>                                  
                                  <td align="right"><?php echo round(($esi_emye/$d*$working_days)+$esi_emye2);?></td>
                                  <td align="right"><?php echo round($fetchview->epf_pay);?></td>
                                  <td align="right"><?php echo round(($esi_empr/$d*$working_days)+$esi_empr2);?></td>
                                  <td align="right"><?php echo round($fetchview->epf_pay);?></td>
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

      } else{ echo '<td align="right">0.00</td>'; $appr_amount = 0;}  $total_appr_amount = $total_appr_amount + round($appr_amount);}  $total_net = $net - $total_appr_amount;  $fooding = $fetchview->fooding_pay; ?>                           
                                  <td align="right"><?php echo round($total_net);?></td>                                  
                                  <td align="right"><?php echo round($fooding);?></td>
                                  <td align="right"><?php echo round($total_net + $fooding);?></td>                                                                  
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
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
                
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
