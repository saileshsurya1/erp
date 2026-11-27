<?php require_once('../auth.php');
include("../config.php"); ?>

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
    background-color: #a2fc8b;
    padding: 10px 40px;
    z-index: 10;
}

.table-responsive td {
    white-space: nowrap;
}

.table-responsive .stickones th {
    position: sticky;
    top: 0px;
    z-index: 10;
}

.notfound {
    display: none;
}

.table-responsive tfoot th {
    position: sticky;
    bottom: 0;
    white-space: nowrap;
    background: #d43f3a;
    font-weight: 600;
    color: #fff;
}
</style>
<script>
$(document).ready(function() {

    $('table thead tr th').each(function(i) {
        if (i > 11) {
            calculateColumn(i);
        }
    });


    $('#emp_nm').keyup(function() {
        var search = $(this).val();
        $('table tbody tr').hide();

        var len = $('table tbody tr:not(.notfound) td:nth-child(2):contains("' + search + '")').length;

        if (len > 0) {
            $('table tbody tr:not(.notfound) td:contains("' + search + '")').each(function() {
                $(this).closest('tr').show();
            });
        } else {
            $('.notfound').show();
        }
    });
    $.expr[":"].contains = $.expr.createPseudo(function(arg) {
        return function(elem) {
            return $(elem).text().toUpperCase().indexOf(arg.toUpperCase()) >= 0;
        };
    });
});

function calculateColumn(index) {
    var total = 0;
    $('table tbody tr:not(.notfound)').each(function() {
        var value = $('td', this).eq(index).text();
        if (!isNaN(index)) {
            price = parseFloat(value.replace(/,/g, ''));
            total += price;
        }
    });
    $('table tfoot tr th').eq(index).text(total.toFixed(2));
}
</script>


<div class="container-fluid">
    <!-- Body Starts Here -->

    <?php
                
                $whr1='';
                $whr2='';
                        if( isset($_POST['orgntn'])){
                          $orgntn1 = $_POST['orgntn'];
                          if($orgntn1!='' && $orgntn1!=0){
                            $whr1.=" AND z.`org_nm` = $orgntn1 ";
                          }
                        }
                        if( isset($_POST['loc_type'])){
                          $loc_type1 = $_POST['loc_type'];                          
                          if($loc_type1!=''){
                            $whr1.=" AND z.`loc_type` = '$loc_type1' ";
                          }
                        } 
                        if(isset($_POST['loc_type']) && $_POST['loc_type']=="office"){
                        if( isset($_POST['loc'])){
                          $loc1 = $_POST['loc'];                          
                          if($loc1!=''){
                            $whr2=" AND z.`loc_id` = $loc1 ";
                          }
                        }
                      }
                         if(isset($_POST['loc_type']) && $_POST['loc_type']=="project"){ 
                        if( isset($_POST['dept_id'])){
                          $dept_id1 = $_POST['dept_id'];                          
                          if($dept_id1!=''){
                            $whr2=" AND z.`dept_id` = $dept_id1 ";
                          }
                        }
                      }
                        $year = $_POST['year'];
                          $month = $_POST['month'];
                        $currmont = $year.'-'.$month;
                   
                      
                            $d=cal_days_in_month(CAL_GREGORIAN, $month,$year);
                         $last_date = $currmont.'-'.$d.' 00:00:00';
                        
                                                  
                                     ?>

    <div class="row">
        <div class="panel panel-default">
            <form method="post" class="form-inline" action="empsalarydownld_reprt.php">
                <input type="hidden" name="org" value="<?php echo $_POST['orgntn'];?>" />
                <input type="hidden" name="loc_type" value="<?php echo $_POST['loc_type'];?>" />
                <input type="hidden" name="loc" value="<?php echo $_POST['loc'];?>" />
                <input type="hidden" name="dept_id" value="<?php echo $_POST['dept_id'];?>" />
                <input type="hidden" name="month" value="<?php echo $_POST['month'];?>" />
                <input type="hidden" name="year" value="<?php echo $_POST['year'];?>" />
                <!-- /.panel-heading -->

                <div class="panel-body" id="empsalprocessdiv" style="padding:0;">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>

                                <tr class="stickones" style="background-color:#a2fc8b;">



                                    <th scope="col">Sl. No</th>
                                    <th scope="col">EMPLOYEE NAME</th>
                                    <th scope="col">EMP ID</th>
                                    <th scope="col">ORGANISATION</th>
                                    <th scope="col">LOCATION</th>
                                    <th scope="col">DEPARTMENT</th>
                                    <th scope="col">CONSOL</th>
                                    <th scope="col">PF</th>
                                    <th scope="col">ESI</th>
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
                                    <?php $result1 = mysqli_query($con,"SELECT x.* FROM `hr_mstr_deductions` x, `hr_monthly_deduction` y WHERE y.`deduction_id` = x.`id` AND y.month = '$currmont' GROUP BY x.`id` ");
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
                        
                        $sql_fetchm = mysqli_query($con,"SELECT x.*, z.`id` as rowId  FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` z WHERE x.`unique_id` = z.`id` AND z.`f_appr` = '3' AND z.`month`= '$currmont' $whr1 $whr2");
                  
                    
                          $i = 1;
                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) {
                              

                           
                          $emp_id = $fetchm->emp_id;                          
                          
                          
                             

                           $query7 = mysqli_query($con,"SELECT x.`pd` FROM `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE y.`m_actn`='1' AND y.`hamd_req_id` = x.`unique_id` AND x.`pyear` = '$year' AND x.`pmonth` = '$month' AND x.`mstr_id` = '$emp_id'"); 
                           $count1 = mysqli_num_rows($query7);
                          if($count1 > 0) {
                          $exp7 = mysqli_fetch_object($query7);
                          $working_days =  $exp7->pd;
                        }else{
                            $working_days =  0;
                        }
          $basic = (int)str_replace(',', '',$fetchm->basic); 
         $ca = (int)str_replace(',', '',$fetchm->ca_pay); 
         $ma = (int)str_replace(',', '',$fetchm->ma_pay);
         $hra = (int)str_replace(',', '',$fetchm->hra_pay);
         $ctc = (int)str_replace(',', '',$fetchm->ctc);
         $consolidated=$fetchm->console; 

         $basic1 = (int)str_replace(',', '',$fetchm->basic_arrear);
         $esi_empr2 = (int)str_replace(',', '',$fetchm->esi_empr_arrear);
         $esi_emye2 = (int)str_replace(',', '',$fetchm->esi_emye_arrear);         
         $total_gross2 = (int)str_replace(',', '',$fetchm->gross_arrear);

                                                                          
                          if (isset($consolidated) && ($consolidated=='No' || $consolidated=='n/a')) {
                            $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp1 = mysqli_fetch_object($query1);
                          $epf_rate = $exp1->value;
                         $epf = $basic*$epf_rate/100;                           
                          $query2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp2 = mysqli_fetch_object($query2);
                          $esi_rate = $exp2->value;                         
                          $gross =  ($ctc - $epf) * 100 / (100 + $esi_rate);
                          $gross2 = $ctc - $epf;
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
                          } else{ $epf = 0; $esi = 0; $total_gross = $ctc;$esi_emye=0; $esi_empr=0; } 
                           
                           $total_gross1 = $total_gross/$d*$working_days;
                           $esi_emye1 = $esi_emye/$d*$working_days;
                           
                           $sp = ((float)$total_gross1 + (float)$total_gross2) - ((float)$basic + (float)$basic1 + (float)$hra + (float)$ca + (float)$ma);
                           $net = ($total_gross1 + $total_gross2) - ($esi_emye1 + $fetchm->esi_emye_arrear  + $fetchm->epf_pay + $fetchm->s_adv + $fetchm->l_adv + $fetchm->ast_fin);                           
                           ?>


                                <tr>



                                    <td><?php echo $i; ?></td>
                                    <td>
                                        <?php 
                                      $query5 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$emp_id'");
                                      $exp5 = mysqli_fetch_object($query5);
                                      echo $exp5->fullname;
                                     ?>
                                    </td>
                                    <td>
                                        <?php 
                                      if (isset($fetchm->employ_id)){ 
                                        echo $fetchm->employ_id; 
                                    } ?>
                                    </td>
                                    <td>
                                        <?php
                                    
         $orgn_nm = $fetchm->org_nm;  
        
                                    $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$orgn_nm'");
                                       $ftporg= mysqli_fetch_object($orgp);                                      
                                       echo $ftporg->organisation; 
                                     ?>
                                    </td>
                                    <td>
                                        <?php 
                                    
         $loc = $fetchm->location_id;  
        
                                    $locp= mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$loc'");
                                       $ftploc= mysqli_fetch_object($locp);                                      
                                       echo $ftploc->lname; 
                                    ?>
                                    </td>
                                    <td>
                                        <?php 
                                    
         $dept = $fetchm->department_id;  
        
                                    $deptp= mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$dept'");
                                       $ftpdept= mysqli_fetch_object($deptp);                                      
                                       echo $ftpdept->dept_name; 
                                    ?>
                                    </td>
                                    <td>
                                        <?php if (isset($consolidated)) { 
                                      echo $consolidated; 
                                      } 
                                    ?>
                                    </td>
                                    <td>
                                        <?php if ($consolidated=='No' || $consolidated=='n/a') { 
                                      echo 'Yes'; 
                                      } else {
                                      echo 'No';
                                      }
                                    ?>
                                    </td>
                                    <td>
                                        <?php if ($consolidated=='Yes') { 
                                      echo 'NA'; 
                                      } else { 
                                      echo $esi_appli;                                       
                                      }
                                    ?>
                                    </td>
                                    <td align="right">
                                        <?php echo $ctc;?>
                                    </td>
                                    <td><?php echo $working_days;?></td>
                                    <td><?php echo $fetchm->arrear_day;?></td>
                                    <td align="right"><?php echo $fetchm->ctc_pay;?></td>
                                    <td align="right"><?php echo $fetchm->arrear_ctc_pay;?></td>
                                    <td align="right"><?php echo $basic+$basic1;?></td>
                                    <td align="right"><?php echo $hra;?></td>
                                    <td align="right"><?php echo $ca;?></td>
                                    <td align="right"><?php echo $ma;?></td>
                                    <td align="right"><?php echo round($sp);?></td>
                                    <td align="right"><?php echo round($total_gross1+$total_gross2);?></td>
                                    <td align="right"><?php echo round(($esi_emye/$d*$working_days)+$esi_emye2);?></td>
                                    <td align="right"><?php echo round($fetchm->epf_pay);?></td>
                                    <td align="right"><?php echo round(($esi_empr/$d*$working_days)+$esi_empr2);?></td>
                                    <td align="right"><?php echo round($fetchm->epf_pay);?></td>
                                    <td align="right"><?php echo $fetchm->s_adv;?></td>
                                    <td align="right"><?php echo $fetchm->l_adv;?></td>
                                    <td align="right"><?php echo $fetchm->ast_fin;?></td>
                                    <?php $result2 = mysqli_query($con,"SELECT x.* FROM `hr_mstr_deductions` x, `hr_monthly_deduction` y WHERE y.`deduction_id` = x.`id` AND y.month = '$currmont' AND x.`status` = '1' GROUP BY x.`id` ");
                                  
                                   $total_appr_amount = 0; 

        
                                  while($fetch2=mysqli_fetch_object($result2))
      {        
        //$emidetails = mysqli_query($con , "SELECT SUM(y.`appr_amount`) as amount FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid` = y.`uniqueid` AND x.`deduction_id` = '$fetch2->id' AND x.`month` = '$currmont' AND x.`approval_status` = '2' AND y.`emp_srvc_reg_id` = '$fetchm->id' GROUP BY y.`emp_srvc_reg_id`");
        $emidetails = mysqli_query($con,"SELECT * FROM `hr_employee_salary_deduction` WHERE `req_id` = '$fetchm->rowId' AND `emp_id` = '$emp_id' AND `meta_key` = '$fetch2->id' ");
        $count1 = mysqli_num_rows($emidetails); 
        if($count1 > 0) {  
                   $fetchemidetails = mysqli_fetch_object($emidetails);
                   echo '<td align="right">'.$fetchemidetails->meta_value.'</td>';$appr_amount = $fetchemidetails->meta_value;

      } else{ echo '<td align="right">0.00</td>'; $appr_amount = 0;} $total_appr_amount = $total_appr_amount + round($appr_amount);
 } $total_net = $net - $total_appr_amount; $fooding = $fetchm->fooding_pay;
                                  ?>
                                    <td align="right"><?php echo round($total_net);?></td>
                                    <td align="right"><?php echo round($fooding);?></td>
                                    <td align="right"><?php echo round($total_net-$fooding);?></td>
                                </tr>
                                <?php
                            $i++; 
                            }?>
                                <tr class='notfound'>
                                    <td colspan='30'>
                                        <center>No Record Found</center>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr style="background-color:#ed7b88;">
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                    <th align="right"><strong>0.00</strong></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <!-- /.table-responsive -->
                </div>
                <!-- /.panel-body -->

            </form>
        </div>
        <!-- /.panel -->
    </div>
    <!-- //Body Ends Here -->
</div>
<!-- /.row -->