<?php require_once('../auth.php');
include("../config.php"); ?>
<?php 
$d=cal_days_in_month(CAL_GREGORIAN,$_POST['month'],$_POST['year']);
$yr = $_POST['year'];
$mnth = $_POST['month'];
$montharray = array($yr,$mnth);
$yrmonth = implode('-', $montharray);
?>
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
      thead tr:first-child th {
       background-color:#ed7b88;       
     }
     .table-responsive td {      
       white-space: nowrap;
    }
.table-responsive .stickones th{  
   position: sticky;
   top: 0px;
   z-index: 10;
}
 .notfound{
            display: none;
          }
  <?php if(in_array($_SESSION['ERP_SESS_ID'], array('43'))){?>
                          .table-responsive .stickones th{  
  
   top: 30px;
 }<?php }?>
</style>
<script>
            $(document).ready(function() {
              $('#choose_all_emp').click(function() {
                $(this.form.elements).filter(':checkbox:enabled').prop('checked', this.checked);
                $('table thead tr:nth-child(2) th').each(function(i) { 
              if(i==9 || i>10){
                calculateColumn(i);
              }              
            });  
              });
              $('td .form-check-input').click(function() {                
                $('#choose_all_emp').prop('checked', false);
                $('table thead tr:nth-child(2) th').each(function(i) {
              if(i==9 || i>10){
                calculateColumn(i);
              }              
            });  
          });calculateColumn1();
                $('#emp_nm').keyup(function(){                  
                    var search = $(this).val();                    
                    $('table tbody tr').hide();
                   
                    var len = $('table tbody tr:not(.notfound) td:nth-child(3):contains("'+search+'")').length; 
                                                        
                    if(len > 0){
                      $('table tbody tr:not(.notfound) td:contains("'+search+'")').each(function(){
                          $(this).closest('tr').show();
                      });
                    }else{
                      $('.notfound').show();
                    }                    
                });                
            $.expr[":"].contains = $.expr.createPseudo(function(arg) {
                return function( elem ) {
                    return $(elem).text().toUpperCase().indexOf(arg.toUpperCase()) >= 0;
                };
            });
            });
            function calculateColumn(index) {
            var total = 0;            
            $('table tbody tr:not(.notfound)').each(function() {
                var value = $('td', this).eq(index).text();
                if (!isNaN(index) && $('td .form-check-input',this).eq(0).is(':checked')) {
                    price = parseFloat(value.replace(/,/g, ''));                                                            
                    total += price;                                       
                }
            });
            $('table thead tr:first-child th').eq(index).text(total.toFixed(2));
            $('table thead tr:first-child th').eq(index).next().val(total.toFixed(2));
        }
        function calculateColumn1() {
            var total = 0;            
            $('table tbody tr:not(.notfound)').each(function() {
              
                     var value = $('td', this).eq(28).text();
                     if (value!='' && $('td .form-check-input',this).eq(0).is(':enabled')){ 
                 price = parseFloat(value.replace(/,/g, ''));
                    total += price; 
                  }

                           
               
                
            });
            $('#total_net').text(total.toFixed(2));
        }
     
          </script>

          
                <div class="container-fluid">
                <!-- Body Starts Here -->
                
                <?php
                $whr5='';
                $whr4='';
                $whr1='';
                        if( isset($_POST['orgntn'])){
                          $orgntn1 = $_POST['orgntn'];
                          if($orgntn1!='' && $orgntn1!=0){
                            $whr1.=" AND z.`org_nm` = $orgntn1 ";
                          }
                        }
                        if( isset($_POST['emptype']) && $_POST['emptype'] == 'office' ){
                          $loc1 = $_POST['ofcdptid'];
                          if($loc1!=''){
                            $whr1.=" AND z.`loc_id` = $loc1 ";
                          }
                        } 
                        else if( isset($_POST['emptype']) && $_POST['emptype'] == 'project' ){
                          $dept = $_POST['ofcdptid'];
                          if($loc1!=''){
                            $whr1.=" AND z.`loc_id` = $loc1 ";
                          }
                        } 
                        else{
                            $whr1.=" 1=1 ";
                        }
                        $year = $_POST['year'];
                        $month = $_POST['month'];
                        $currmont = $year.'-'.$month;
                                     

                  $result8 = mysqli_query($con,"SELECT COUNT(*) as processed  FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` z WHERE x.`unique_id` = z.`id` AND z.`status`='1' AND z.`month`= '$currmont' $whr1");
                  $count2 = mysqli_num_rows($result8);
                          if($count2 > 0) {
                           $rs8 = mysqli_fetch_object($result8); 
                           $process =  $rs8->processed;
                           } 
                          else {
                            $process = 0;
                           } 
                           $whr='';
                        if( isset($_POST['orgntn'])){
                          $orgntn = $_POST['orgntn'];
                          if($orgntn!='' && $orgntn!=0){
                            $whr.=" AND `org_nm` = $orgntn ";
                            $whr4.=" AND x.`org_nm` =$orgntn ";
                            $whr5.=" AND x.`org_nm` NOT IN ($orgntn) ";
                          }
                        }
                        if( isset($_POST['emptype'])){
                          $loct = $_POST['emptype'];
                          if($loct!=''){
                            $whr.=" AND y.`loc_type` = '".$loct."'" ;
                            $whr4.=" AND z.`loc_type` ='".$loct."'" ;
                            $whr5.=" AND x.`location` NOT IN ($loc) ";
                          }
                        }
                        if( isset($_POST['emptype']) && $_POST['emptype'] == 'office' ){
                          $loc = $_POST['ofcdptid'];
                          $loct = $_POST['emptype'];
                          if($loc!=''){
                            $whr.=" AND x.`location_id` = ".$loc." AND y.`loc_type`= '".$loct."'";
                            $whr4.=" AND x.`location` =".$loc." AND z.`loc_type`= '".$loct."'";
                             $whr5.=" AND x.`location` NOT IN ($loc) ";
                          }
                        }
                       else if( isset($_POST['emptype']) && $_POST['emptype'] == 'project' ){
                          $loc = $_POST['ofcdptid'];
                          $loct = $_POST['emptype'];
                          if($loc!=''){
                            $whr.=" AND x.`department_id` = ".$loc." AND y.loc_type='".$loct."'";
                            $whr4.=" AND x.`department` =".$loc." AND z.`loc_type`='". $loct."'";
                             $whr5.=" AND x.`department` NOT IN ($loc) ";
                          }
                        }
                    
                    
                         if( isset($_POST['orgntn']) && isset($_POST['emptype']) && $_POST['emptype'] == 'office' ){
                             $whr5='';
                             $whr5.=" AND ( x.`org_nm` NOT IN ($orgntn) OR x.`location` NOT IN ($loc)) ";
                         }
                         else if( isset($_POST['orgntn']) && isset($_POST['emptype']) && $_POST['emptype'] == 'project' ){
                             $whr5='';
                             $whr5.=" AND ( x.`org_nm` NOT IN ($orgntn) OR x.`department` NOT IN ($loc)) ";
                         }
                          if($year!='' && $month!=''){
                            $last_date = $year.'-'.$month.'-'.$d.' 00:00:00';
                            
                          }                         
                           if( isset($_POST['emp'])){
                          $emp = $_POST['emp'];
                          if($emp!=''){
                            //$whr.=" AND `emp_name` LIKE '%$emp%' ";
                          }
                        }
                        $empID=array();
                        $empID1=array();
                        
                        $sql_fetchm1 = mysqli_query($con,"SELECT x.* FROM  hr_assignment_promotion_archive x, hr_employee_service_register y, hr_location z WHERE x.`location`=z.`id` AND x.`promotion_final_status`='Raised' AND  x.`from_dt` >= '$currmont' AND x.row_id = y.id  $whr4 AND (y.`addnl_lst_wrking_dt`='0000-00-00' OR y.`addnl_lst_wrking_dt`>'$last_date') AND y.`date_of_joining`< '$last_date' AND y.`emp_srvc_reg_update` = '1' GROUP BY x.`row_id`  DESC");
                         while ($fetchm1 = mysqli_fetch_object($sql_fetchm1)) {
                             array_push($empID, $fetchm1->row_id);
                         }
                         $output = implode(', ', $empID);
                         if(!$output==''){
                             $whr2="OR (`id` IN ($output))";}
                             
                             $sql_fetchm2 = mysqli_query($con,"SELECT x.* FROM  hr_assignment_promotion_archive x,  hr_employee_service_register y, hr_location z WHERE x.`location`=z.`id` AND x.`promotion_final_status`='Raised' AND  x.`from_dt` >= '$currmont' AND x.row_id = y.id $whr5  AND (y.`addnl_lst_wrking_dt`='0000-00-00' OR y.`addnl_lst_wrking_dt`>'$last_date') AND y.`date_of_joining`< '$last_date' AND y.`emp_srvc_reg_update` = '1' GROUP BY x.`row_id` DESC ");
                         while ($fetchm2 = mysqli_fetch_object($sql_fetchm2)) {
                             array_push($empID1, $fetchm2->row_id);
                         }
                         $output1 = implode(', ', $empID1);
                         if(!$output1==''){
                             $whr3="AND `id` NOT IN ($output1)";  }
                        $sql_fetchm = mysqli_query($con,"SELECT x.* FROM `hr_employee_service_register` x, `hr_location` y WHERE x.`location_id`=y.`id` AND ((x.`addnl_lst_wrking_dt`='0000-00-00' OR x.`addnl_lst_wrking_dt`>'$last_date') AND x.`date_of_joining`< '$last_date' AND x.`emp_srvc_reg_update` = '1'  $whr $whr3) $whr2"); 
                        $count3 = mysqli_num_rows($sql_fetchm);
                         
                            
                           $emp_count =  $count3 - $process ;
                                                  
                                     ?>
                <div class="row">
            <div class="col-lg-8"><div class="row"><div class="col-lg-3"><h6><strong>Total Working Days: <?php echo $d;?></strong></h6></div><div class="col-lg-3"><a href="javascript:void(0)" onClick="showlist1();"><h6><strong>Total Employee Processed: <?php echo $process;?></strong></h6></a></div><div class="col-lg-3"><a href="javascript:void(0)" onClick="showlist2();"><h6><strong>Total Employee Pending: <?php echo $emp_count;?></strong></h6></a></div><div class="col-lg-3"><h6><strong>Net Pending: <span id="total_net"></span></strong></h6></div></div></div>
            <?php if(!in_array($_SESSION['ERP_SESS_ID'], array('43'))){?>
            <form method="post" action="all_download_csv_report.php"><input type="hidden" name="org" value="<?php echo $_POST['orgntn'];?>" />
                                    <input type="hidden" name="loc" value="<?php echo $_POST['loc'];?>" />
                                    <input type="hidden" name="month" value="<?php echo $_POST['month'];?>" />
                                    <input type="hidden" name="year" value="<?php echo $_POST['year'];?>" />
            <div class="col-lg-4 text-right"><h5><input type="submit" class="btn btn-primary" style="font-weight:600" value="Download CSV" /></h5></div></form><?php }?>
          </div>
                    <div class="row">
                        <div class="panel panel-default">
                          <form method="post" class="form-inline" action="empsalarydownld_reprt.php"> 
                                    <input type="hidden" name="org" value="<?php echo $_POST['orgntn'];?>" />
                                    <input type="hidden" name="loc" value="<?php echo $_POST['loc'];?>" />
                                    <input type="hidden" name="month" value="<?php echo $_POST['month'];?>" />
                                    <input type="hidden" name="year" value="<?php echo $_POST['year'];?>" />                            
                            <!-- /.panel-heading --> 
                            <script>
                              function printlist(divname){
        
        var divToPrint=document.getElementById(divname);
        var newWin=window.open('','Print-Window');
        newWin.document.open();
        newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()"><table width="100%" class="table table-hover table-bordered"><tr><td colspan="3" align="center"><strong>Month: <?php echo  $currmont;?></strong></td></tr><tr><td align="center"><strong>Total Working Days: <?php echo $d;?></strong></td><td align="center"><strong>Total Employee Processed: <?php echo $process;?></strong></td><td align="center"><strong>Total Employee Pending: <?php echo $emp_count;?></strong></td></tr></table>'+divToPrint.innerHTML+'</body></html>');
        newWin.document.close();
        setTimeout(function(){newWin.close();},10);
      }
                            </script>                           
                            <div class="panel-body" id="empsalprocessdiv" style="padding:0;">
                                <div class="table-responsive">
                      <table class="table table-striped table-bordered table-hover">                        
                        <thead>
                          <?php if(in_array($_SESSION['ERP_SESS_ID'], array('43')))
                        {?>
                          <tr class="stickone" style="background-color:#ed7b88;">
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
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_ctc" value="0" />
                            <th></th>
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_ctc_pay" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_basic" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_hra" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_ca" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_ma" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_sp" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_food_deduction" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_gross" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_esi_emye" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_epf" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_esi_empr" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_epf1" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_s_adv" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_l_adv" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_ast_fin" value="0" />
                           
                            <?php $result1 = mysqli_query($con,"SELECT x.* FROM `hr_mstr_deductions` x, `hr_monthly_deduction` y WHERE y.`deduction_id` = x.`id` AND y.month = '$currmont' GROUP BY x.`id` ");
                                  while($fetch1=mysqli_fetch_object($result1))
      { echo '<th align="right"><strong>0.00</strong></th><input type="hidden" name="total_deductions[]"  />';
   
      }                                  ?>
                            <th align="right"><strong>0.00</strong> </th><input type="hidden" name="total_net_amount" value="0" />
                            <th align="right"><strong>0.00</strong> </th><input type="hidden" name="total_netwfood_amount" value="0" />
                          </tr>
                          
                        <?php }?>
                          <tr class="stickones"style="background-color:#a2fc8b;"> 
                            
                            <th scope="col" <?php if(!in_array($_SESSION['ERP_SESS_ID'], array('43')))
                        {?>class="hide"<?php } ?>><input type="checkbox" class="form-check-input" <?php if($emp_count==0){ echo 'disabled';}?> id="choose_all_emp" name="choose_all_emp"></th>
                          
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
                            <th scope="col">CTC PAY</th>
                            <th scope="col">BASIC</th>
                            <th scope="col">HRA</th>
                            <th scope="col">CA</th>
                            <th scope="col">MA</th>
                            <th scope="col">SP</th>
                            <th scope="col">FOODING</th>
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
      { echo '<th scope="col">'. $fetch1->deduction_type .'</th><input type="hidden" name="deductions[]" value="'. $fetch1->id .'" />';
   
      }                                  ?>
                            <th scope="col">NET</th>
                            <th scope="col">NET WITH FOODING</th>
                          </tr>
                        </thead>
                        <tbody>
                         
                        <?php
                        
                          $i = 1;
                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) {
                              
                            //Getting mstr_emp id..
                            if($fetchm->ref_id==0) {
                          $emp_id = $fetchm->emp_name;                          
                          } 
                            else {
                               $query6 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status`='1' AND `mstr_ref_id` = '$fetchm->ref_id'");
                               $exp6 = mysqli_fetch_object($query6);
                               $emp_id = $exp6->id;
                             } 
                              
                              
                            // Getting grade name..
                            $grdp= mysqli_query($con, "SELECT `grade_name` FROM `hr_mstr_grade` WHERE `id`='$fetchm->grade'");
                            $ftpgrd= mysqli_fetch_object($grdp);
                            $grd = $ftpgrd->grade_name; 
                            //Getting total present days from attendance table..  
                            $query7 = mysqli_query($con,"SELECT x.`pd` FROM `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE y.`m_actn`='1' AND y.`hamd_req_id` = x.`unique_id` AND x.`pyear` = '$year' AND x.`pmonth` = '$month' AND x.`mstr_id` = '$emp_id'"); 
                            $count1 = mysqli_num_rows($query7);
                            if($count1 > 0) {
                               $exp7 = mysqli_fetch_object($query7);
                               $working_days =  $exp7->pd;
                             }
                            else{
                            $working_days =  0;
                        }
                              
                              
                            //Getting basic compponents of salary..
                            $query9 = mysqli_query($con, "SELECT `basic`, `inc_present_ctc`, `consolidated_or_not`, `ca`, `ma`, `hra` FROM `hr_assignment_increment_archive` WHERE `inc_final_status`='Raised' AND `row_id` = '$fetchm->id' AND `from_dt` >= '$currmont' ORDER BY `id` DESC");
                             //$query = mysqli_query($con,"SELECT * FROM `hr_mstr_sal_component_copy` WHERE `status`='1' AND `grade` = '$grd' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                             $count4 = mysqli_num_rows($query9);
                             if ($count4 > 0)
                                {
                                 $exp = mysqli_fetch_object($query9);
                                 $basic = $exp->basic;
                                 $ca = $exp->ca; 
                                 $ma = $exp->ma;
                                 $hra = $exp->hra;
                                 $ctc = $exp->inc_present_ctc;
                                 $consolidated=$exp->consolidated_or_not;
                                }
                             else{
                                 $basic = $fetchm->basic; 
                                 $ca = $fetchm->ca; 
                                 $ma = $fetchm->ma;
                                 $hra = $fetchm->hra;
                                 $ctc = $fetchm->total_ctc;
                                 $consolidated=$fetchm->consolidated_or_not;  
                                } 
                              
                            // CTC for the month...
                             $ctc_pay = $ctc/$d*$working_days;  
                              
                          //If employee is not consolidated.....    
                          if (isset($consolidated) && ($consolidated=='No' || $consolidated=='n/a')) {
                            $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                             $exp1 = mysqli_fetch_object($query1);
                             $epf_rate = $exp1->value;
                             $epf = $basic*$epf_rate/100;                           
                             $query2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                             $exp2 = mysqli_fetch_object($query2);
                             $esi_rate = $exp2->value;                         
                             $gross =  ($ctc - $epf) * 100 / (100 + $esi_rate);
                              
                             $query3 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI APPLICABLE UPTO' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                              $exp3 = mysqli_fetch_object($query3);
                              $esi_upto = $exp3->value;
                              if($gross>$esi_upto) {                            
                            $total_gross = $ctc - $epf;
                            $esi_appli = 'No';
                            $esi_emye = 0;
                            $esi_empr=0;
                          }  
                              else { $total_gross = $gross;
                                $esi_appli = 'Yes';
                                $query4 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                  $exp4 = mysqli_fetch_object($query4);
                                   $esi_emye = $total_gross * $exp4->value/100;
                                   $esi_empr = $gross*$esi_rate/100;         
                                   }
                           } 
                          else{ $epf = 0; $esi = 0; $total_gross = $ctc;$esi_emye=0; $esi_empr=0; }
                          $basic1 = $basic/$d*$working_days; 
                          $ca = $ma/$d*$working_days; 
                          $ma = $ma/$d*$working_days;
                          $hra = $hra/$d*$working_days;
                          $sp = $ctc_pay - ( $basic1 + $hra + $ca + $ma ); 
                           
                              
                          //Getting details for early salary request..
                          $result = mysqli_query($con,"SELECT SUM(z.emi) as paid  FROM  `hr_earlysalary_request` x, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = $emp_id AND z.`espay_status` IN('1','3')  AND x.`esadv_id` != '' AND z.month= '$currmont' GROUP BY z.`early_sal_req_id`");
                           $rs =mysqli_fetch_object($result); 
                              
                              
                          //Getting details for advance loan request..
                           $result1 = mysqli_query($con,"SELECT SUM(z.emi_amount) as paid  FROM  `hr_advanceloan_request` x, `hr_advloan_emi_month_details` z WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = $emp_id AND z.`pay_status` IN('1','3')AND z.`my_details`= '$currmont' GROUP BY z.`req_id`");
                           $rs1 =mysqli_fetch_object($result1); 
                              
                              
                          // Getthing details for assetfinance request..
                           $result2 = mysqli_query($con,"SELECT SUM(z.amount_paid) as paid  FROM  `hr_assetfinance_request` x, `hr_assetfinance_emi_month_details` z WHERE x.`af_req_id` = z.`af_req_id` AND x.`name_id` = $emp_id AND  z.`pay_status`  IN('1','3')AND z.`my_details`= '$currmont' GROUP BY z.`req_id`");
                           $rs2 =mysqli_fetch_object($result2); 
                           $total_gross1 = $total_gross/$d*$working_days;
                           $esi_emye1 = $esi_emye/$d*$working_days;
                           $epf1 = $epf/$d*$working_days;
                           $net = $total_gross1 - ($esi_emye1 + $epf1 + $rs->paid + $rs1->paid + $rs2->paid);                           
                          
                              
                          //Getting details for salary processing or not...
                           $result7 = mysqli_query($con,"SELECT *  FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` z WHERE x.`unique_id` = z.`id` AND x.`emp_id` = $emp_id AND z.`status`='1' AND z.month= '$currmont'");
                           $rs7 = mysqli_affected_rows($con);                           
                            ?>                                    
                                    
                                <tr> 
                                                           
                                  <td <?php if(!in_array($_SESSION['ERP_SESS_ID'], array('43'))){ ?> class="hide"<?php }?>>
                                    <input type="hidden" name="grade[]" value="<?php echo $ftpgrd->grade_name;?>" />
                                    <input type="hidden" name="emp_id[]" value="<?php echo $emp_id;?>" />
                                    <input type="hidden" name="employ_id[]" value="<?php echo $fetchm->employee_id;?>" />                                    
                                    <input type="hidden" name="ctc[]" value="<?php echo $ctc;?>" />
                                    <input type="hidden" name="pay_day[]" value="<?php echo $working_days;?>" />
                                    <input type="hidden" name="ctc_pay[]" value="<?php echo round($ctc_pay);?>" />
                                    <input type="hidden" name="consol[]" value="<?php echo $consolidated;?>" />
                                    <input type="hidden" name="epfappli[]" value="<?php if ($consolidated=='No' || $consolidated=='n/a') { echo 'Yes';} else { echo 'No';} ?>" />
                                    <input type="hidden" name="esi[]" value="<?php if ($consolidated=='Yes') { echo 'NA';} else {echo $esi_appli; }?>" />
                                    <input type="hidden" name="basic[]" value="<?php echo round($basic1);?>" />
                                    <input type="hidden" name="hra[]" value="<?php echo round($hra);?>" />
                                    <input type="hidden" name="ca[]" value="<?php echo round($ca);?>" />
                                    <input type="hidden" name="ma[]" value="<?php echo round($ma);?>" />
                                    <input type="hidden" name="sp[]" value="<?php echo round($sp);?>" />
                                    <input type="hidden" name="gross[]" value="<?php echo round($total_gross/$d*$working_days);?>" />
                                    <input type="hidden" name="esi_emye[]" value="<?php echo round($esi_emye/$d*$working_days);?>" />
                                    <input type="hidden" name="epf[]" value="<?php echo round($epf/$d*$working_days);?>" />
                                    <input type="hidden" name="esi_empr[]" value="<?php echo round($esi_empr/$d*$working_days);?>" />
                                    <input type="hidden" name="sadv[]" value="<?php if($rs->paid){echo $rs->paid;}else{echo '0';}?>" />
                                    <input type="hidden" name="ladv[]" value="<?php if($rs1->paid){echo $rs1->paid;}else{echo '0';}?>" />
                                    <input type="hidden" name="astfin[]" value="<?php if($rs2->paid){echo $rs2->paid;}else{echo '0';}?>" />
                                     
                                    <input type="checkbox" <?php if($working_days==0 || $rs7 > 0){ echo "disabled";}?> class="form-check-input" id="choose_emp<?php echo $i; ?>" name="choose_emp[]" value="<?php echo $i;?>"></td>
                                 
                                  <td><?php echo $i; ?></td>                                                                    
                                  <td>
                                    <?php 
                                      if (isset($fetchm->emp_name)){
                                      if($fetchm->ref_id==0) {
                                        $emp_name = $fetchm->emp_name;
                                        $query5 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$emp_name'");
                                        $exp5 = mysqli_fetch_object($query5);
                                        echo $exp5->fullname;
                                      } else {
                                        echo $fetchm->emp_name;
                                      } 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->employee_id)){ 
                                        echo $fetchm->employee_id; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php
                                    $query10 = mysqli_query($con, "SELECT `org_nm` FROM `hr_assignment_promotion_archive` WHERE `promotion_final_status`='Raised' AND `row_id` = '$fetchm->id' AND `from_dt` >= '$currmont' ORDER BY `id` DESC");
                                        $count5 = mysqli_num_rows($query10);
                                           if ($count5 > 0)
                                              {
                                                $exp1 = mysqli_fetch_object($query10);
                                                $orgn_nm = $exp1->org_nm;
                                              }
                                           else{
                                                $orgn_nm = $fetchm->org_nm;  
                                               }
                                        $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$orgn_nm'");
                                          $ftporg= mysqli_fetch_object($orgp);                                      
                                           echo $ftporg->organisation; 
                                     ?>
                                  </td>
                                  <td>
                                    <?php 
                                       $query11 = mysqli_query($con, "SELECT `location` FROM `hr_assignment_promotion_archive` WHERE `promotion_final_status`='Raised' AND `row_id` = '$fetchm->id' AND `from_dt` >= '$currmont' ORDER BY `id` DESC");
                                        
                          
                                        $count6 = mysqli_num_rows($query11);
                                         if ($count6 > 0)
                                           {
                                            $exp2 = mysqli_fetch_object($query11);
                                            $loc = $exp2->location;
                                           }
                                         else{
                                            $loc = $fetchm->location_id;  
                                             }
                                        $locp= mysqli_query($con, "SELECT `lname`,`loc_type` FROM `hr_location` WHERE `id`='$loc'");
                                        $ftploc= mysqli_fetch_object($locp);                                      
                                        echo $ftploc->lname; 
                                    ?>
                                  </td> 
                                   <td>
                                    <?php 
                                       $query12 = mysqli_query($con, "SELECT `department` FROM `hr_assignment_promotion_archive` WHERE `promotion_final_status`='Raised' AND `row_id` = '$fetchm->id' AND `from_dt` >= '$currmont' ORDER BY `id` DESC");
                              
                          
                                        $count7 = mysqli_num_rows($query12);
                                         if ($count7 > 0)
                                           {
                                            $exp2 = mysqli_fetch_object($query12);
                                            $dept = $exp2->department;
                                           }
                                         else{
                                            $dept = $fetchm->department_id;  
                                             }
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
                                    <?php echo round($ctc);?>
                                  </td>
                                  <td><?php echo $working_days;?></td>
                                  <td align="right"><?php echo round($ctc_pay);?></td>
                                  <td align="right"><?php echo round($basic1);?></td>
                                  <td align="right"><?php echo round($hra);?></td>                                  
                                  <td align="right"><?php echo round($ca);?></td>
                                  <td align="right"><?php echo round($ma);?></td>
                                  <td align="right"><?php echo round($sp);?></td>
                                  <td>
                                    <?php 
                                      if($ftploc->loc_type == 'project' && $working_days != 0){
                                          $timestamp    = strtotime($yrmonth);
                                         $first_dt = date('Y-m-01', $timestamp);
                                         $last_dt  = date('Y-m-t', $timestamp);
                             
                              
                                      //Fetching fooding amount from fooding module.....
                                      $ftchfood = mysqli_query($con,"SELECT x.id, x.current_rate FROM `fin_food_expense_details_prev` x WHERE x.emp_id='$emp_id' AND x.status='1' AND x.`applicable_date` < '$last_dt' ORDER BY x.id DESC LIMIT 1");
                                      
                                      $ftchfoodrw = mysqli_num_rows($ftchfood);
                                      $ftchfoodrs = mysqli_fetch_object($ftchfood);
                                         if($ftchfoodrw >0)
                                           { $foodc = $ftchfoodrs->current_rate;   }
                                         else{
                                              $foodc = 0.00;
                                            }
                                      }
                                      else{ $foodc = 0.00; }
                                        
                                      
                                             $totalfulldprdy = mysqli_query($con,"SELECT COUNT(*) AS fddpr FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$emp_id' AND `pdate` BETWEEN '$first_dt' AND '$last_dt' AND `in_app_status`='1' AND `out_app_status`='1'");
                             
                                             $totalfulldprdyrs = mysqli_fetch_object($totalfulldprdy);
                                             
                              
                                             $totalhalfdprdy = mysqli_query($con,"SELECT COUNT(*) AS hfddpr FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$emp_id' AND `pdate` BETWEEN '$first_dt' AND '$last_dt' AND ((`in_app_status`='1' AND `out_app_status`='0') OR (`in_app_status`='0' AND `out_app_status`='1'))");
                                             $totalhalfdprdyrs = mysqli_fetch_object($totalhalfdprdy);
                                             $fooddy = $totalfulldprdyrs->fddpr + $totalhalfdprdyrs->hfddpr;
                                            
                                             if($fooddy >0){
                                                
                                             //$prdyfd = $foodc/$d;
                                             $food = $fooddy * $foodc;
                                             }else{
                                                 $food = 0.00;
                                             }
                                             echo round($food);
                                       
                                      ?><input type="hidden" name="food[]" value="<?php echo round($food);?>" />
                                    </td> 
                                  <td align="right"><?php echo round($total_gross/$d*$working_days);?></td>                                  
                                  <td align="right"><?php echo round($esi_emye/$d*$working_days);?></td>
                                  <td align="right"><?php echo round($epf/$d*$working_days);?></td>
                                  <td align="right"><?php echo round($esi_empr/$d*$working_days);?></td>
                                  <td><?php echo round($epf/$d*$working_days);?></td>
                                  <td align="right"><?php if($rs->paid){echo $rs->paid;}else{echo '0.00';}?></td>                                  
                                  <td align="right"><?php if($rs1->paid){echo $rs1->paid;}else{echo '0.00';}?></td>
                                  <td align="right"><?php if($rs2->paid){echo $rs2->paid;}else{echo '0.00';}?></td>
                                  
                                  <?php $result2 = mysqli_query($con,"SELECT x.* FROM `hr_mstr_deductions` x, `hr_monthly_deduction` y WHERE y.`deduction_id` = x.`id` AND y.month = '$currmont' AND x.`status` = '1' GROUP BY x.`id` ");
                                   $total_appr_amount = 0; $j=1;
                                  while($fetch2=mysqli_fetch_object($result2))
                                     { 
                                       $emidetails = mysqli_query($con , "SELECT SUM(y.`appr_amount`) as amount FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid` = y.`uniqueid` AND x.`deduction_id` = '$fetch2->id' AND x.`month` = '$currmont' AND x.`approval_status` = '2' AND y.`emp_srvc_reg_id` = '$fetchm->id' GROUP BY y.`emp_srvc_reg_id`");
                                       $fetchemidetails = mysqli_fetch_object($emidetails);
                                       $appr_amount = $fetchemidetails->amount;
                                       if($appr_amount==''){  $appr_amount = 0; }        
                                       echo '<td align="right">'.round($appr_amount).'<input type="hidden" name="'.$j.$i.'deduct_amount" value="'.$appr_amount.'" /></td>';                     
                                       $total_appr_amount = $total_appr_amount + round($appr_amount);       
                                       $j++; } $total_net = $net - $total_appr_amount;
                                       $total_netwfood = $net + round($food) - $total_appr_amount;
                                  ?>
                                  
                                  <td align="right"><?php echo round($total_net);?><input type="hidden" name="total_net[]" value="<?php echo $total_net;?>" /></td>    
                                 
                                    <td align="right"><?php echo round($total_netwfood);?><input type="hidden" name="total_netwfooding[]" value="<?php echo $total_netwfood;?>" /></td>    
                                </tr>                                
                            <?php
                            $i++; 
                            }?>
                            <tr class='notfound'>
                                <td colspan='30'><center>No Record Found</center></td>
                            </tr>
                            </tbody>  
                          </table>
                          </div>                                                
                                <!-- /.table-responsive -->                                
                            </div>
                            <!-- /.panel-body -->
                            <?php if(in_array($_SESSION['ERP_SESS_ID'], array('43')))
                                   { ?>
                                     <div class="panel-heading text-right">
                                      <input type="submit" name="adddetails" value="RAISE" class="btn btn-success mr-2" />             <input type="reset" name="resetdetails" value="RESET" class="btn btn-warning mr-2" />
                                     </div>
                  <?php }?>
                    </form>    
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->