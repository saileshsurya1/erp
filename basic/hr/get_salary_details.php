<?php require_once('../auth.php');
include("../config.php"); ?>
<?php 
$d=cal_days_in_month(CAL_GREGORIAN,$_POST['month'],$_POST['year']);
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
    }
<?php }?>
</style>
<script>
            $(document).ready(function() {
              $('#choose_all_emp').click(function() {
                $(this.form.elements).filter(':checkbox:enabled').prop('checked', this.checked);
                $('table thead tr:nth-child(2) th').each(function(i) { 
              if(i==10 || i>12){
                calculateColumn(i);
              }              
            });  
              });
              $('td .form-check-input').click(function() {                
                $('#choose_all_emp').prop('checked', false);
                $('table thead tr:nth-child(2) th').each(function(i) {
              if(i==10 || i>12){
                calculateColumn(i);
              }              
            });  
          });
              calculateColumn1();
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
            if(total>0) {
                $('input[type="submit"]').removeAttr('disabled');
              }
              else{
                $('input[type="submit"]').attr('disabled','true');
              }
        }
        function calculateColumn1() {
            var total = 0;            
            $('table tbody tr:not(.notfound)').each(function() {
              
                     var value = $('td', this).eq(30).text();
                     if (value!='' && $('td .form-check-input',this).eq(0).is(':enabled')){ 
                 price = parseFloat(value.replace(/,/g, ''));
                    total += price; 
                  }
                
            });
            $('#total_net').text(total.toFixed(2));
        }
        function clearAll(){          
            $('table thead tr:first-child th').text('');
            $('table thead tr:first-child th').next().val('');             
        }     
          </script>          
                <div class="container-fluid">
                <!-- Body Starts Here -->                
                <?php
                $whr8='';
                $whr7='';
                $whr6='';
                $whr9='';
                $whr5='';
                $whr4='';
                $whr1='';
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
                            $whr9=" AND z.`loc_id` = $loc1 ";
                          }
                        }
                      }
                         if(isset($_POST['loc_type']) && $_POST['loc_type']=="project"){ 
                        if( isset($_POST['dept_id'])){
                          $dept_id1 = $_POST['dept_id'];                          
                          if($dept_id1!=''){
                            $whr9=" AND z.`dept_id` = $dept_id1 ";
                          }
                        }
                      }
                        $year = $_POST['year'];
                          $month = $_POST['month'];
                        $currmont = $year.'-'.$month;                                     

                  $result8 = mysqli_query($con,"SELECT COUNT(*) as processed  FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` z WHERE x.`unique_id` = z.`id` AND z.`status`='1' AND z.`month`= '$currmont' $whr1 $whr9");
                  $count2 = mysqli_num_rows($result8);
                          if($count2 > 0) {
                           $rs8 = mysqli_fetch_object($result8); 
                           $process =  $rs8->processed;
                           } else {
                            $process = 0;
                           } 
                           $whr='';
                        if( isset($_POST['orgntn'])){
                          $orgntn = $_POST['orgntn'];
                          if($orgntn!='' && $orgntn!=0){
                            $whr.=" AND x.`org_nm` = $orgntn ";
                            $whr4.=" AND x.`org_nm` =$orgntn ";
                             $whr5.=" AND x.`org_nm` NOT IN ($orgntn) ";
                          }
                        }
                        if( isset($_POST['loc_type'])){
                          $loc_type = $_POST['loc_type'];
                          if($loc_type!=''){
                            
                            $whr.=" AND y.`loc_type` = '$loc_type' ";
                            $whr4.=" AND z.`loc_type` ='$loc_type' ";
                             $whr5.=" AND z.`loc_type` NOT IN ('$loc_type') ";
                          }
                        }
                        if(isset($_POST['loc_type']) && $_POST['loc_type']=="office"){
                        if( isset($_POST['loc']) ){
                          $loc = $_POST['loc'];
                          if($loc!=''){
                            $whr7=" AND x.`location_id` = $loc ";
                            $whr8=" AND x.`location` =$loc ";
                             $whr6=" AND x.`location` NOT IN ($loc) ";
                          }
                        }
                      }
                      if(isset($_POST['loc_type']) && $_POST['loc_type']=="project"){
                        if( isset($_POST['dept_id'])){
                          $dept_id = $_POST['dept_id'];
                          if($dept_id!=''){
                            $whr7=" AND x.`department_id` = $dept_id ";
                            $whr8=" AND x.`department` =$dept_id ";
                             $whr6=" AND x.`department` NOT IN ($dept_id) ";
                          }
                        }
                      }
                         if( isset($_POST['orgntn']) && isset($_POST['loc_type']) && isset($_POST['loc']) && isset($_POST['dept_id'])){
                             $whr5='';
                             $whr5.=" AND ( x.`org_nm` NOT IN ($orgntn) OR x.`location` NOT IN ($loc) OR x.`department` NOT IN ($dept_id) OR z.`loc_type` NOT IN ('$loc_type')) ";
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

                        $d1 = new \DateTimeImmutable($last_date, new \DateTimeZone('UTC')); 
                        $firstDay = $d1->modify('first day of previous month');
                        $year1 = $firstDay->format('Y');
                        $month1 = $firstDay->format('m');

                        $currmont1 = $year1.'-'.$month1;

                        $d2=cal_days_in_month(CAL_GREGORIAN,$month1,$year1);

                        $last_date1 = $year1.'-'.$month1.'-'.$d2.' 00:00:00';

                        $empID=array();
                        $empID1=array();
                        
                        $sql_fetchm1 = mysqli_query($con,"SELECT x.* FROM  `hr_assignment_promotion_archive_new` x, `hr_employee_service_register` y, `hr_location` z WHERE x.`location`=z.`id` AND x.`status_action` IN ('1','') AND  x.`from_mnt` <= '$currmont' AND x.`row_id` = y.`id`  $whr4.' '.$whr8 AND (y.`addnl_lst_wrking_dt`='0000-00-00' OR y.`addnl_lst_wrking_dt`>'$last_date') AND y.`date_of_joining`< '$last_date' AND y.`emp_srvc_reg_update` = '1' GROUP BY x.`row_id`  DESC");
                         while ($fetchm1 = mysqli_fetch_object($sql_fetchm1)) {
                             array_push($empID, $fetchm1->row_id);
                         }
                         $output = implode(', ', $empID);
                         if(!$output==''){
                             $whr2="OR (`id` IN ($output))";}
                             
                             $sql_fetchm2 = mysqli_query($con,"SELECT x.* FROM  `hr_assignment_promotion_archive_new` x,  `hr_employee_service_register` y, `hr_location` z WHERE x.`location`=z.`id` AND x.`status_action` IN ('1','') AND  x.`from_mnt` <= '$currmont' AND x.`row_id` = y.`id` $whr5.' '.$whr6  AND (y.`addnl_lst_wrking_dt`='0000-00-00' OR y.`addnl_lst_wrking_dt`>'$last_date') AND y.`date_of_joining`< '$last_date' AND y.`emp_srvc_reg_update` = '1' GROUP BY x.`row_id` DESC ");
                         while ($fetchm2 = mysqli_fetch_object($sql_fetchm2)) {
                             array_push($empID1, $fetchm2->row_id);
                         }
                         $output1 = implode(', ', $empID1);
                         if(!$output1==''){
                             $whr3="AND `id` NOT IN ($output1)";  } 

                        $sql_fetchm = mysqli_query($con,"SELECT x.* FROM `hr_employee_service_register` x, `hr_location` y WHERE x.`location_id`=y.`id` AND ((x.`addnl_lst_wrking_dt`='0000-00-00' OR x.`addnl_lst_wrking_dt`>'$last_date') AND x.`date_of_joining`< '$last_date' AND x.`emp_srvc_reg_update` = '1' $whr $whr7 $whr3) $whr2"); 
                        //echo "SELECT * FROM `hr_employee_service_register` WHERE ((`addnl_lst_wrking_dt`='0000-00-00' OR `addnl_lst_wrking_dt`>'$last_date') AND `date_of_joining`< '$last_date' AND `emp_srvc_reg_update` = '1' $whr $whr3) $whr2";
                        $count3 = mysqli_num_rows($sql_fetchm);                       
                            
                        $emp_count =  $count3 - $process ;                                                  
                  ?>
                <div class="row">
            <div class="col-lg-8"><div class="row"><div class="col-lg-3"><h6><strong>Total Working Days: <?php echo $d;?></strong></h6></div><div class="col-lg-3"><a href="javascript:void(0)" onClick="showlist1();"><h6><strong>Total Employee Processed: <?php echo $process;?></strong></h6></a></div><div class="col-lg-3"><a href="javascript:void(0)" onClick="showlist2();"><h6><strong>Total Employee Pending: <?php echo $emp_count;?></strong></h6></a></div><div class="col-lg-3"><h6><strong>Net Pending: <span id="total_net"></span></strong></h6></div></div></div>
            <?php if(!in_array($_SESSION['ERP_SESS_ID'], array('43'))){?>
            <form method="post" action="all_download_csv_report.php"><input type="hidden" name="org" value="<?php echo $_POST['orgntn'];?>" />
              <input type="hidden" name="loc_type" value="<?php echo $_POST['loc_type'];?>" />
                                    <input type="hidden" name="loc" value="<?php echo $_POST['loc'];?>" />
                                    <input type="hidden" name="dept_id" value="<?php echo $_POST['dept_id'];?>" />
                                    <input type="hidden" name="month" value="<?php echo $_POST['month'];?>" />
                                    <input type="hidden" name="year" value="<?php echo $_POST['year'];?>" />
            <div class="col-lg-4 text-right"><h5><input type="submit" class="btn btn-primary" style="font-weight:600" value="Download CSV" /></h5></div></form><?php }?>
          </div>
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
                            <th></th>
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_ctc_pay" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_ctc_arrear_pay" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_basic" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_hra" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_ca" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_ma" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_inc" value="0" />
                            <th align="right"><strong>0.00</strong></th><input type="hidden" name="total_sp" value="0" />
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
                            <th align="right"><strong>0.00</strong> </th><input type="hidden" name="total_fooding" value="0" />
                            <th align="right"><strong>0.00</strong> </th><input type="hidden" name="total_net_pay" value="0" />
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
                            <th scope="col">ARR. PAY DAYS</th>
                            <th scope="col">CTC PAY</th>
                            <th scope="col">ARR. CTC PAY</th>
                            <th scope="col">BASIC</th>
                            <th scope="col">HRA</th>
                            <th scope="col">CA</th>
                            <th scope="col">MA</th>
                            <th scope="col">INSENTIVE</th>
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
                                  { echo '<th scope="col">'. $fetch1->deduction_type .'</th><input type="hidden" name="deductions[]" value="'. $fetch1->id .'" />';
                               
                                  }                                  ?>
                            <th scope="col">NET SAL</th>
                            <th scope="col">FDA</th>
                            <th scope="col">NET PAY</th>                                                       
                          </tr>
                        </thead>
                        <tbody>                         
                        <?php                        
                          $i = 1;
                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) {  
                            if($fetchm->ref_id==0) {
                          $emp_id = $fetchm->emp_name;                          
                          } else {
                          $query6 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `mstr_ref_id` = '$fetchm->ref_id'");
                          $exp6 = mysqli_fetch_object($query6);
                          $emp_id = $exp6->id;
                          } 
                          
                            $grdp= mysqli_query($con, "SELECT `grade_name` FROM `hr_mstr_grade` WHERE `id`='$fetchm->grade'");
                            $ftpgrd= mysqli_fetch_object($grdp);
                          $grd = $ftpgrd->grade_name; 

                           $query7 = mysqli_query($con,"SELECT x.`pd` FROM `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE y.`m_actn`='1' AND y.`hamd_req_id` = x.`unique_id` AND x.`pyear` = '$year' AND x.`pmonth` = '$month' AND x.`mstr_id` = '$emp_id'"); 
                           $count1 = mysqli_num_rows($query7);
                          if($count1 > 0) {
                          $exp7 = mysqli_fetch_object($query7);
                          $working_days =  $exp7->pd;
                        }else{
                            $working_days =  0;
                        }

                        $query12 = mysqli_query($con,"SELECT (SUM(`l_adjast`)+SUM(`wol`)) AS ad FROM `hr_arrear_enrty` WHERE `year` = '$year1' AND `month` = '$month1' AND `emp_id` = '$emp_id'");  
                           $count7 = mysqli_num_rows($query12);
                          if($count7 > 0) {
                          $exp12 = mysqli_fetch_object($query12);
                          $arrear_days =  $exp12->ad;
                        }else{
                            $arrear_days =  0;
                        }
                        $query9 = mysqli_query($con, "SELECT `basic`, `inc_present_ctc`, `consolidated_or_not`, `ca`, `ma`, `hra`, `from_mnt` FROM `hr_assignment_promotion_archive_new` WHERE `row_id` = '$fetchm->id' AND `from_mnt` <= '$currmont' AND `status_action` IN ('1','') ORDER BY `id` DESC LIMIT 0, 1");

                          //$query = mysqli_query($con,"SELECT * FROM `hr_mstr_sal_component_copy` WHERE `status`='1' AND `grade` = '$grd' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                           $count4 = mysqli_num_rows($query9);
                          if ($count4 > 0)
                          {
                          $exp = mysqli_fetch_object($query9);
                          $basic = (int)str_replace(',', '',$exp->basic); 
                           $ca = (int)str_replace(',', '',$exp->ca); 
                           $ma = (int)str_replace(',', '',$exp->ma);
                           $hra = (int)str_replace(',', '',$exp->hra);
                           $ctc = (int)str_replace(',', '',$exp->inc_present_ctc); 
                          $consolidated=$exp->consolidated_or_not;
                          }
                          else{         
                    
                           $basic = (int)str_replace(',', '',$fetchm->basic); 
                           $ca = (int)str_replace(',', '',$fetchm->ca); 
                           $ma = (int)str_replace(',', '',$fetchm->ma);
                           $hra = (int)str_replace(',', '',$fetchm->hra);
                           $ctc = (int)str_replace(',', '',$fetchm->total_ctc);
                           $consolidated=$fetchm->consolidated_or_not;  
                          }       

        $query13 = mysqli_query($con, "SELECT `basic`, `inc_present_ctc`, `consolidated_or_not`, `ca`, `ma`, `hra`, `from_mnt` FROM `hr_assignment_promotion_archive_new` WHERE `row_id` = '$fetchm->id' AND `from_mnt` <= '$currmont1' AND `status_action` IN ('1','') ORDER BY `id` DESC LIMIT 0, 1");
                          
                           $count8 = mysqli_num_rows($query13);
        if ($count8 > 0)
        {
        $exp8 = mysqli_fetch_object($query13);
        $basic2 = (int)str_replace(',', '',$exp8->basic); 
         $ca2 = (int)str_replace(',', '',$exp8->ca); 
         $ma2 = (int)str_replace(',', '',$exp8->ma);
         $hra2 = (int)str_replace(',', '',$exp8->hra);
         $ctc1 = (int)str_replace(',', '',$exp8->inc_present_ctc); 
        $consolidated1=$exp8->consolidated_or_not;
        }
        else{         
  
         $basic2 = (int)str_replace(',', '',$fetchm->basic); 
         $ca2 = (int)str_replace(',', '',$fetchm->ca); 
         $ma2 = (int)str_replace(',', '',$fetchm->ma);
         $hra2 = (int)str_replace(',', '',$fetchm->hra);
         $ctc1 = (int)str_replace(',', '',$fetchm->total_ctc);
         $consolidated1=$fetchm->consolidated_or_not; 
        }


                          $ctc_pay = round($ctc/$d*$working_days); 
                          $arrear_ctc_pay =  round($ctc1/$d2*$arrear_days);                                              
                          if (isset($consolidated) && ($consolidated=='No' || $consolidated=='n/a')) {
                            $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp1 = mysqli_fetch_object($query1);
                          $epf_rate = $exp1->value;
                         $epf = $basic*$epf_rate/100; 
                         $query_1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYER EPF' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp_1 = mysqli_fetch_object($query_1);
                          $epf_rate_empr = $exp_1->value;
                         $empr_rate = $basic*$epf_rate_empr/100;
                         $query_2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYER EPS' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp_2 = mysqli_fetch_object($query_2);
                          $epf_rate_empe = $exp_2->value;
                         $empe_rate = $basic*$epf_rate_empe/100;                          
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
                          } else{ $epf = 0; $empr_rate=0; $empe_rate=0; $esi = 0; $total_gross = $ctc;$esi_emye=0; $esi_empr=0; }

                          if (isset($consolidated1) && ($consolidated1=='No' || $consolidated1=='n/a')) {
                            $query14 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date1' ORDER BY `id` ASC LIMIT 0, 1");
                          $exp9 = mysqli_fetch_object($query14);
                          $epf_rate1 = $exp9->value;
                         $epf4 = $basic2*$epf_rate1/100;  
                         $query_11 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYER EPF' AND `created_on` < '$last_date1' ORDER BY `id` DESC");
                          $exp_11 = mysqli_fetch_object($query_11);
                          $epf_rate_empr1 = $exp_11->value;
                         $empr_rate1 = $basic2*$epf_rate_empr1/100;
                         $query_21 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYER EPS' AND `created_on` < '$last_date1' ORDER BY `id` DESC");
                          $exp_21 = mysqli_fetch_object($query_21);
                          $epf_rate_empe1 = $exp_21->value;
                         $empe_rate1 = $basic2*$epf_rate_empe1/100;                          
                          $query15 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' AND `created_on` < '$last_date1' ORDER BY `id` DESC");
                          $exp10 = mysqli_fetch_object($query15);
                          $esi_rate1 = $exp10->value;                         
                          $gross3 =  ($ctc1 - $epf4) * 100 / (100 + $esi_rate1);
                          $gross4 = $ctc1 - $epf4;
                          $query16 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI APPLICABLE UPTO' AND `created_on` < '$last_date1' ORDER BY `id` DESC");
                          $exp11 = mysqli_fetch_object($query16);
                          $esi_upto1 = $exp11->value;
                          if($gross4>$esi_upto1) {                            
                            $total_gross2 = $gross4;
                            $esi_appli1 = 'No';
                            $esi_emye4 = 0;
                            $esi_empr4=0;
                          }  else {
                           $total_gross2 = $gross3;
                            $esi_appli1 = 'Yes';
                            $query16 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' AND `created_on` < '$last_date1' ORDER BY `id` ASC LIMIT 0, 1");
                          $exp16 = mysqli_fetch_object($query16);
                          $esi_emye4 = $total_gross2 * $exp16->value/100;
                          $esi_empr4 = $gross3*$esi_rate1/100;         
                          }
                          } else{ $epf4 = 0; $empr_rate1=0; $empe_rate1=0; $esi4 = 0; $total_gross2 = $ctc1;$esi_emye4=0; $esi_empr4=0; }

                          $basic1 = round($basic/$d*$working_days); 
                          $ca = round($ca/$d*$working_days); 
                          $ma = round($ma/$d*$working_days);
                          $hra = round($hra/$d*$working_days);

                          $basic2 = round($basic2/$d2*$arrear_days); 
                          $ca2 = round($ca2/$d2*$arrear_days); 
                          $ma2 = round($ma2/$d2*$arrear_days);
                          $hra2 = round($hra2/$d2*$arrear_days);                          
                                                                                                   
                          $result = mysqli_query($con,"SELECT SUM(z.emi) as paid  FROM  `hr_earlysalary_request` x, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = $emp_id AND z.`espay_status` IN('1','3')  AND x.`esadv_id` != '' AND z.month= '$currmont' GROUP BY z.`early_sal_req_id`");
                           $rs =mysqli_fetch_object($result); 
                           $result1 = mysqli_query($con,"SELECT SUM(z.emi_amount) as paid  FROM  `hr_advanceloan_request` x, `hr_advloan_emi_month_details` z WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = $emp_id AND z.`pay_status` IN('1','3')AND z.`my_details`= '$currmont' GROUP BY z.`req_id`");
                           $rs1 =mysqli_fetch_object($result1); 
                           $result2 = mysqli_query($con,"SELECT SUM(z.amount_paid) as paid  FROM  `hr_assetfinance_request` x, `hr_assetfinance_emi_month_details` z WHERE x.`af_req_id` = z.`af_req_id` AND x.`name_id` = $emp_id AND  z.`pay_status`  IN('1','3')AND z.`my_details`= '$currmont' GROUP BY z.`req_id`");
                           $rs2 =mysqli_fetch_object($result2); 
                           $total_gross1 = $total_gross/$d*$working_days;
                           $esi_emye1 = $esi_emye/$d*$working_days;
                           $epf1 = $epf/$d*$working_days;
                           $epf_empr = $empr_rate/$d*$working_days;
                           $epf_empe = $empe_rate/$d*$working_days;
                           if($fetchm->appointed_for=="Site"){
                              $inc = $total_gross1*0.1;                             
                            } else{
                               $inc = 0;     
                            }
                           $sp = $total_gross1 - ( $basic1 + $hra + $ca + $ma + $inc );
                           $net = $total_gross1 - ($esi_emye1 + $epf1 + $rs->paid + $rs1->paid + $rs2->paid); 

                           $total_gross3 = $total_gross2/$d2*$arrear_days;
                           $esi_emye2 = $esi_emye4/$d2*$arrear_days;
                           $esi_empr2 = $esi_empr4/$d2*$arrear_days;
                           $epf2 = $epf4/$d2*$arrear_days;
                           $epf_empr2 = $empr_rate1/$d2*$arrear_days;
                           $epf_empe2 = $empe_rate1/$d2*$arrear_days;
                           if($fetchm->appointed_for=="Site"){
                              $inc1 = $total_gross3*0.1;                             
                            } else{
                               $inc1 = 0;     
                            }
                           $sp1 = $total_gross3 - ( $basic2 + $hra2 + $ca2 + $ma2 + $inc1 );
                           $net1 = $total_gross3 - ($esi_emye2 + $epf2);                          
                           ?>  
                           <?php 
                                    $result7 = mysqli_query($con,"SELECT *  FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` z WHERE x.`unique_id` = z.`id` AND x.`emp_id` = $emp_id AND z.`status`='1' AND z.month= '$currmont'");
                           $rs7 = mysqli_affected_rows($con);                           
                                     ?> 
                                <tr> 
                                                           
                                  <td <?php if(!in_array($_SESSION['ERP_SESS_ID'], array('43')))
                        { ?> class="hide"<?php }?>><input type="hidden" name="grade[]" value="<?php echo $ftpgrd->grade_name;?>" />
                                    <input type="hidden" name="emp_id[]" value="<?php echo $emp_id;?>" />
                                    <input type="hidden" name="employ_id[]" value="<?php echo $fetchm->employee_id;?>" />                                    
                                    <input type="hidden" name="ctc[]" value="<?php echo $ctc;?>" />
                                    <input type="hidden" name="pay_day[]" value="<?php echo $working_days;?>" />
                                    <input type="hidden" name="arrear_pay_day[]" value="<?php echo $arrear_days;?>" />
                                    <input type="hidden" name="ctc_pay[]" value="<?php echo $ctc_pay;?>" />
                                    <input type="hidden" name="arrear_ctc_pay[]" value="<?php echo $arrear_ctc_pay;?>" />
                                    <input type="hidden" name="consol[]" value="<?php echo $consolidated;?>" />
                                    <input type="hidden" name="epfappli[]" value="<?php if ($consolidated=='No' || $consolidated=='n/a') { echo 'Yes';} else { echo 'No';} ?>" />
                                    <input type="hidden" name="esi[]" value="<?php if ($consolidated=='Yes') { echo 'NA';} else {echo $esi_appli; }?>" />
                                    <input type="hidden" name="basic_pay[]" value="<?php echo $basic1+$basic2;?>" />
                                    <input type="hidden" name="basic[]" value="<?php echo $basic1;?>" />
                                    <input type="hidden" name="basic_arrear[]" value="<?php echo $basic2;?>" />
                                    <input type="hidden" name="hra_pay[]" value="<?php echo $hra+$hra2;?>" />
                                    <input type="hidden" name="hra[]" value="<?php echo $hra;?>" />
                                    <input type="hidden" name="hra_arrear[]" value="<?php echo $hra2;?>" />
                                    <input type="hidden" name="ca_pay[]" value="<?php echo $ca+$ca2;?>" />
                                    <input type="hidden" name="ca[]" value="<?php echo $ca;?>" />
                                    <input type="hidden" name="ca_arrear[]" value="<?php echo $ca2;?>" />
                                    <input type="hidden" name="ma_pay[]" value="<?php echo $ma+$ma2;?>" />
                                    <input type="hidden" name="ma[]" value="<?php echo $ma;?>" />
                                    <input type="hidden" name="ma_arrear[]" value="<?php echo $ma2;?>" />
                                    <input type="hidden" name="inc_pay[]" value="<?php echo round($inc+$inc1);?>" />
                                    <input type="hidden" name="inc[]" value="<?php echo round($inc);?>" />
                                    <input type="hidden" name="inc_arrear[]" value="<?php echo round($inc1);?>" />
                                    <input type="hidden" name="sp_pay[]" value="<?php echo round($sp+$sp1);?>" />
                                    <input type="hidden" name="sp[]" value="<?php echo round($sp);?>" />
                                    <input type="hidden" name="sp_arrear[]" value="<?php echo round($sp1);?>" />
                                    <input type="hidden" name="gross_pay[]" value="<?php echo round($total_gross/$d*$working_days+$total_gross3);?>" />
                                    <input type="hidden" name="gross[]" value="<?php echo round($total_gross/$d*$working_days);?>" />
                                    <input type="hidden" name="gross_arrear[]" value="<?php echo round($total_gross3);?>" />
                                    <input type="hidden" name="esi_emye_pay[]" value="<?php echo round($esi_emye/$d*$working_days+$esi_emye2);?>" />
                                    <input type="hidden" name="esi_emye[]" value="<?php echo round($esi_emye/$d*$working_days);?>" />
                                    <input type="hidden" name="esi_emye_arrear[]" value="<?php echo round($esi_emye2);?>" />
                                    <input type="hidden" name="epf_pay[]" value="<?php echo round($epf/$d*$working_days+$epf2);?>" />
                                    <input type="hidden" name="epf[]" value="<?php echo round($epf/$d*$working_days);?>" />
                                    <input type="hidden" name="epf_arrear[]" value="<?php echo round($epf2);?>" />
                                    <input type="hidden" name="epf_empe_pay[]" value="<?php echo round($epf_empr+$epf_empe+$epf_empr2+$epf_empe2);?>" />
                                    <input type="hidden" name="epf_empr[]" value="<?php echo round($epf_empr);?>" />
                                    <input type="hidden" name="epf_empr_arrear[]" value="<?php echo round($epf_empr2);?>" />
                                    <input type="hidden" name="epf_empe[]" value="<?php echo round($empe_rate);?>" />
                                    <input type="hidden" name="epf_empe_arrear[]" value="<?php echo round($epf_empe2);?>" />
                                    <input type="hidden" name="esi_empr_pay[]" value="<?php echo round($esi_empr/$d*$working_days+$esi_empr2);?>" />
                                    <input type="hidden" name="esi_empr[]" value="<?php echo round($esi_empr/$d*$working_days);?>" />
                                    <input type="hidden" name="esi_empr_arrear[]" value="<?php echo round($esi_empr2);?>" />
                                    <input type="hidden" name="sadv[]" value="<?php if($rs->paid){echo round($rs->paid);}else{echo '0';}?>" />
                                    <input type="hidden" name="ladv[]" value="<?php if($rs1->paid){echo round($rs1->paid);}else{echo '0';}?>" />
                                    <input type="hidden" name="astfin[]" value="<?php if($rs2->paid){echo round($rs2->paid);}else{echo '0';}?>" />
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
                                    }?>
                                  </td>
                                  <td>
                                    <?php
                                    $query10 = mysqli_query($con, "SELECT `orgn_nm` FROM `hr_assignment_promotion_archive_new` WHERE `row_id` = '$fetchm->id'AND `from_mnt` <= '$currmont' AND `status_action` IN ('1','') ORDER BY `id` DESC LIMIT 0, 1");
                          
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
                                     <input type="hidden" name="emp_org[]" value="<?php echo $orgn_nm;?>" />
                                  </td>
                                  <td>
                                    <?php 
                                    $query11 = mysqli_query($con, "SELECT `location` FROM `hr_assignment_promotion_archive_new` WHERE `row_id` = '$fetchm->id' AND  `from_mnt` <= '$currmont' AND `status_action` IN ('1','') ORDER BY `id` DESC LIMIT 0, 1");
                          $count6 = mysqli_num_rows($query11);
                          if ($count6 > 0)
                          {
                          $exp2 = mysqli_fetch_object($query11);
                          $loc = $exp2->location;
                          }
                          else{
                           $loc = $fetchm->location_id;  
                          }
                                    $locp= mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$loc'");
                                       $ftploc= mysqli_fetch_object($locp);                                      
                                       echo $ftploc->lname; 
                                    ?>
                                  </td> 
                                  <td>
                                    <?php 
                                    $query11 = mysqli_query($con, "SELECT `department` FROM `hr_assignment_promotion_archive_new` WHERE `row_id` = '$fetchm->id' AND `from_mnt` <= '$currmont' AND `status_action` IN ('1','') ORDER BY `id` DESC LIMIT 0, 1");
                          
                          
                          $count6 = mysqli_num_rows($query11);
                                    if ($count6 > 0)
                                    {
                                    $exp2 = mysqli_fetch_object($query11);
                                    $dept = $exp2->department;
                                    }
                                    else{
                                     $dept = $fetchm->department_id;  
                                    }
                                    $locp= mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$dept'");
                                       $ftploc= mysqli_fetch_object($locp);                                      
                                       echo $ftploc->dept_name; 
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
                                  <td><?php echo $arrear_days;?></td>
                                  <td align="right"><?php echo $ctc_pay;?></td>
                                  <td align="right"><?php echo $arrear_ctc_pay;?></td>
                                  <td align="right"><?php echo $basic1+$basic2;?></td>
                                  <td align="right"><?php echo $hra+$hra2;?></td>                                  
                                  <td align="right"><?php echo $ca+$ca2;?></td>
                                  <td align="right"><?php echo $ma+$ma2;?></td>
                                  <td align="right"><?php echo round($inc+$inc1);?></td>
                                  <td align="right"><?php echo round($sp+$sp1);?></td>
                                  <td align="right"><?php echo round($total_gross/$d*$working_days+$total_gross3);?></td>                                  
                                  <td align="right"><?php echo round($esi_emye/$d*$working_days+$esi_emye2);?></td>
                                  <td align="right"><?php echo round($epf/$d*$working_days+$epf2);?></td>
                                  <td align="right"><?php echo round($esi_empr/$d*$working_days+$esi_empr2);?></td>
                                  <td><?php echo round($epf_empr+$epf_empe+$epf_empr2+$epf_empe2);?></td>
                                  <td align="right"><?php if($rs->paid){echo round($rs->paid);}else{echo '0.00';}?></td>                                  
                                  <td align="right"><?php if($rs1->paid){echo round($rs1->paid);}else{echo '0.00';}?></td>
                                  <td align="right"><?php if($rs2->paid){echo round($rs2->paid);}else{echo '0.00';}?></td>
                                  <?php $result2 = mysqli_query($con,"SELECT x.* FROM `hr_mstr_deductions` x, `hr_monthly_deduction` y WHERE y.`deduction_id` = x.`id` AND y.month = '$currmont' AND x.`status` = '1' GROUP BY x.`id` ");
                                   $total_appr_amount = 0; $j=1;
                                  while($fetch2=mysqli_fetch_object($result2))
                                      {        
                                        $emidetails = mysqli_query($con , "SELECT SUM(y.`appr_amount`) as amount FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid` = y.`uniqueid` AND x.`deduction_id` = '$fetch2->id' AND x.`month` = '$currmont' AND x.`approval_status` = '2' AND y.`emp_srvc_reg_id` = '$fetchm->id' GROUP BY y.`emp_srvc_reg_id`");
                                                   $fetchemidetails = mysqli_fetch_object($emidetails);
                                $appr_amount = $fetchemidetails->amount;
                                if($appr_amount==''){  $appr_amount = 0; 
                                                 }        
                                               echo '<td align="right">'.round($appr_amount).'<input type="hidden" name="'.$j.$i.'deduct_amount" value="'.round($appr_amount).'" /></td>';                     
                                 $total_appr_amount = $total_appr_amount + round($appr_amount);       
                                    $j++; } $total_net = $net - $total_appr_amount;
                                                                  ?>
                                  <?php 
                                      //if($ftploc->loc_type == 'project' && $working_days != 0){
                                          $timestamp    = strtotime($currmont);
                                         $first_dt = date('Y-m-01', $timestamp);
                                         $last_dt  = date('Y-m-t', $timestamp);
                                        $food = calFoodA($first_dt, $last_dt, $emp_id, $con);                             
                                      

                                             

                                         $food1 = calFoodA2($year1, $month1, $emp_id, $con);                                      
                                            
                                       
                                      ?> 
                                  <td align="right"><?php echo round($total_net+$net1);?><input type="hidden" name="total_net[]" value="<?php echo round($total_net+$net1);?>" /></td> 
                                  <td align="right"><?php echo round($food+$food1);?><input type="hidden" name="fooding[]" value="<?php echo round($food);?>" /><input type="hidden" name="fooding_pay[]" value="<?php echo round($food+$food1);?>" /><input type="hidden" name="fooding_arrear[]" value="<?php echo round($food1);?>" /></td>
                                  <td align="right"><?php echo round($total_net+$net1+$food+$food1);?></td><input type="hidden" name="net_pay[]" value="<?php echo round($total_net+$net1+$food+$food1);?>" />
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
                        {?>
                            <div class="panel-heading text-right">
                            <input type="submit" name="adddetails" value="RAISE" class="btn btn-success mr-2" disabled />                            
                    <input type="reset" name="resetdetails" value="RESET" class="btn btn-warning mr-2" onClick="return clearAll();" />
                  </div>
                  <?php }?>
                    </form>    
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
<?php
function calFoodA($startDt, $endDt, $empId, $con){
    $sqlQry = mysqli_query($con,"SELECT * FROM `fin_food_expense_details_prev` WHERE `id` IN (SELECT MAX(`id`) AS id FROM `fin_food_expense_details_prev` WHERE `emp_id` = '$empId' AND `status` = '1' AND (`applicable_date` BETWEEN '$startDt' AND '$endDt') GROUP BY `applicable_date`)");
    $rowCnt = mysqli_num_rows($sqlQry);
    
    $ftchfood = mysqli_query($con,"SELECT `current_rate` FROM `fin_food_expense_details_prev` WHERE `emp_id`='$empId' AND `status`='1' AND `applicable_date` < '$startDt' ORDER BY `id` DESC LIMIT 0, 1");
        $ftchfoodrw = mysqli_num_rows($ftchfood);
        if($ftchfoodrw >0){             
            $ftchfoodrs = mysqli_fetch_object($ftchfood);
            $foodc = $ftchfoodrs->current_rate;
        }else{
            $foodc = 0.00;
        }
        if($rowCnt==0){
        $fooddy = calFoodA1($startDt, $endDt, $empId, $con);
            if($fooddy >0){
                $food = $fooddy * $foodc;
            }else{
                $food = 0.00;
            }
            return $food;
           
        }else{
            $foodye = 0;
            $ALLDATA = array();
             
                while ($fethQry = mysqli_fetch_array($sqlQry)) {
                  array_push($ALLDATA, $fethQry);
                }
                $startDt1 = $startDt;
               for($j=0; $j<=$rowCnt; $j++){
                   
                if($startDt1>=$ALLDATA[0]['applicable_date']){
                
                  $foodc = $ALLDATA[$j-1]['current_rate'];
                  
               } else{
                $foodc = $foodc;
               }

                
                           
                if($j==$rowCnt){
                  $endDt1  = $endDt;
                }else {
                    $endDt1  = date('Y-m-d', strtotime('-1 day', strtotime($ALLDATA[$j]['applicable_date'])));
                }
                 // $startDt1.'/'.$endDt1.'<br>';
                $fooddy = calFoodA1($startDt1, $endDt1, $empId, $con);
                if($fooddy >0){
                  $foody = $fooddy * $foodc;
                }else{
                    $foody = 0.00;
                }
                $foodye = $foodye + $foody; 
               
                
                $startDt1 = $ALLDATA[$j]['applicable_date'];
            } 
            
             
            return $foodye;
            
    }
}

function calFoodA1($startDt, $endDt, $empId, $con){
    $totalhalfdprdy = mysqli_query($con,"SELECT COUNT(*) AS hfddpr FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$empId' AND `loc_type`='project' AND `pdate` BETWEEN '$startDt' AND '$endDt' AND ((`in_app_status`='1' AND `out_app_status`='0') OR (`in_app_status`='0' AND `out_app_status`='1') OR (`in_app_status`='1' AND `out_app_status`='1'))");
    $totalhalfdprdyrs = mysqli_fetch_object($totalhalfdprdy);
    return $totalhalfdprdyrs->hfddpr;   
}
function calFoodA2($year, $month, $empId, $con){
  $totalhalfdprdy1 = mysqli_query($con,"SELECT x.`date` AS hfddpr1 FROM `hr_arrear_enrty` y, `hr_arrear_detail` x WHERE y.`year` = '$year' AND y.`month` = '$month' AND y.`emp_id` = '$empId' AND x.`arrear_att_type` = 'project' AND x.`leave_adjest` = 'NO' AND x.`arrear_id` = y.`id`");
    $foodye1 = 0;                                         
    while($totalhalfdprdyrs1 = mysqli_fetch_object($totalhalfdprdy1)){
    $fooddy1 = $totalhalfdprdyrs1->hfddpr1;
                                              
           
    
        $ftchfood = mysqli_query($con,"SELECT `current_rate` FROM `fin_food_expense_details_prev` WHERE `emp_id`='$empId' AND `status`='1' AND `applicable_date` <= '$fooddy1' ORDER BY `id` DESC LIMIT 0, 1");
        $ftchfoodrw = mysqli_num_rows($ftchfood);
        if($ftchfoodrw >0){            
            $ftchfoodrs = mysqli_fetch_object($ftchfood);
            $foodc = $ftchfoodrs->current_rate;
        }else{
            $foodc = 0.00;
        }
        
      

      $foodye1 = $foodye1 + $foodc; 
  }
  return $foodye1;  
}
?>