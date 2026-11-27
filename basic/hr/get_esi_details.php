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
      
     .table-responsive td {      
       white-space: nowrap;
    }

 .notfound{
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
              if(i>5){
                calculateColumn(i);
              }              
            }); 
            var org_nm = $('#org_nm').val();
         var loc = $('#loc').val();
         var year = $('#yearpicker').val();         
         var month = $('#monthpicker').val(); 
        $.ajax({
        type:"POST",
       dataType: 'json',
        url:'get_total_amt.php',
        data:{orgntn:org_nm,loc:loc,year:year,month:month,totamt:'esi'},
        success:function(resp){
                  //console.log(resp);        
                  $("#amtpaid").html(resp[0]);
                   $("#amtpay").html(resp[1]);

        }
        }); 
          

                $('#emp_nm').keyup(function(){                  
                    var search = $(this).val();                    
                    $('table tbody tr').hide();
                   
                    var len = $('table tbody tr:not(.notfound) td:nth-child(2):contains("'+search+'")').length; 
                    var len1 = $('table tbody tr:not(.notfound) td:nth-child(5):contains("'+search+'")').length;                                     
                    if(len > 0){
                      $('table tbody tr:not(.notfound) td:contains("'+search+'")').each(function(){
                          $(this).closest('tr').show();
                      });
                    }else if(len1 > 0){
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
                $whr5='';
                $whr4='';
                        if( isset($_POST['orgntn'])){
                          $orgntn1 = $_POST['orgntn'];
                          if($orgntn1!='' && $orgntn1!=0){
                            $whr1.=" AND z.`org_nm` = $orgntn1 ";
                          }
                        }
                        if( isset($_POST['loc'])){
                          $loc1 = $_POST['loc'];
                          if($loc1!=''){
                            $whr1.=" AND z.`loc_id` = $loc1 ";
                          }
                        } 
                        $year = $_POST['year'];
                          $month = $_POST['month'];
                        $currmont = $year.'-'.$month;
                                     

                  
                           $whr='';
                        if( isset($_POST['orgntn'])){
                          $orgntn = $_POST['orgntn'];
                          if($orgntn!='' && $orgntn!=0){
                            $whr.=" AND `org_nm` = $orgntn ";
                            $whr4.=" AND x.`org_nm` =$orgntn ";
                             $whr5.=" AND x.`org_nm` NOT IN ($orgntn) ";
                          }
                        }
                        if( isset($_POST['loc'])){
                          $loc = $_POST['loc'];
                          if($loc!=''){
                            $whr.=" AND `location_id` = $loc ";
                            $whr4.=" AND x.`location` =$loc ";
                             $whr5.=" AND x.`location` NOT IN ($loc) ";
                          }
                        }
                         if( isset($_POST['orgntn']) && isset($_POST['loc'])){
                             $whr5='';
                             $whr5.=" AND ( x.`org_nm` NOT IN ($orgntn) OR x.`location` NOT IN ($loc)) ";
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
                        $sql_fetchm1 = mysqli_query($con,"SELECT x.* FROM  hr_assignment_promotion_archive x, hr_employee_service_register y WHERE x.`promotion_final_status`='Raised' AND  x.`from_dt` >= '$currmont' AND x.row_id = y.id  $whr4 AND (y.`addnl_lst_wrking_dt`='0000-00-00' OR y.`addnl_lst_wrking_dt`>'$last_date') AND y.`date_of_joining`< '$last_date' AND y.`emp_srvc_reg_update` = '1' GROUP BY x.`row_id`  DESC");
                         while ($fetchm1 = mysqli_fetch_object($sql_fetchm1)) {
                             array_push($empID, $fetchm1->row_id);
                         }
                         $output = implode(', ', $empID);
                         if(!$output==''){
                             $whr2="OR (`id` IN ($output))";}
                             
                             $sql_fetchm2 = mysqli_query($con,"SELECT x.* FROM  hr_assignment_promotion_archive x,  hr_employee_service_register y WHERE x.`promotion_final_status`='Raised' AND  x.`from_dt` >= '$currmont' AND x.row_id = y.id $whr5  AND (y.`addnl_lst_wrking_dt`='0000-00-00' OR y.`addnl_lst_wrking_dt`>'$last_date') AND y.`date_of_joining`< '$last_date' AND y.`emp_srvc_reg_update` = '1' GROUP BY x.`row_id` DESC ");
                         while ($fetchm2 = mysqli_fetch_object($sql_fetchm2)) {
                             array_push($empID1, $fetchm2->row_id);
                         }
                         $output1 = implode(', ', $empID1);
                         if(!$output1==''){
                             $whr3="AND `id` NOT IN ($output1)";  }
                        $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE ((`addnl_lst_wrking_dt`='0000-00-00' OR `addnl_lst_wrking_dt`>'$last_date') AND `date_of_joining`< '$last_date' AND `emp_srvc_reg_update` = '1' $whr $whr3) $whr2");                         
                                                  
                                     ?>

                                     <div class="row text-right">
                 <div class="col-lg-8"><div class="row"><div class="col-lg-3"><h6><strong>Total ESI Paid: <span id="amtpaid"></span></strong></h6></div><div class="col-lg-3"><h6><strong>Total ESI Payable: <span id="amtpay"></span></strong></h6></a></div></div></div>
              <h5 style="display: flex;">
              <form method="post" action="pdfdownload.php" style="flex:1 0 0; margin-right: 10px;"><input type="hidden" name="org" value="<?php echo $_POST['orgntn'];?>" />
                                    <input type="hidden" name="loc" value="<?php echo $_POST['loc'];?>" />
                                    <input type="hidden" name="month" value="<?php echo $_POST['month'];?>" />
                                    <input type="hidden" name="year" value="<?php echo $_POST['year'];?>" />
           <input type="submit" class="btn btn-primary" style="font-weight:600; " value="PDF" />
         </form>
         <input type="button" onClick="printlist('empsalprocessdiv')" class="btn btn-primary" style="font-weight:600; margin-right: 10px;" value="Print" />    
            <form method="post" action="all_download_csv_esi_report.php" style="margin-right: 10px;"><input type="hidden" name="org" value="<?php echo $_POST['orgntn'];?>" />
                                    <input type="hidden" name="loc" value="<?php echo $_POST['loc'];?>" />
                                    <input type="hidden" name="month" value="<?php echo $_POST['month'];?>" />
                                    <input type="hidden" name="year" value="<?php echo $_POST['year'];?>" />
           <input type="submit" class="btn btn-primary" style="font-weight:600" value="Download CSV" />
         </form>
          </h5>
        </div>


               
                    <div class="row">
                        <div class="panel panel-default">                                                 
                            <!-- /.panel-heading --> 
                            <script>
                              function printlist(divname){
        
        var divToPrint=document.getElementById(divname);
        var newWin=window.open('','Print-Window');
        newWin.document.open();
        newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
        newWin.document.close();
        setTimeout(function(){newWin.close();},10);
      }
                            </script>                           
                            <div class="panel-body" id="empsalprocessdiv" style="padding:0;">
                                <div class="table-responsive">
                      <table class="table table-striped table-bordered table-hover">                        
                        <thead>
                          
                          <tr class="stickones"style="background-color:#a2fc8b;"> 
                            <th scope="col">Sl. No</th>                            
                            <th scope="col">EMPLOYEE NAME</th>
                            
                            <th scope="col">ORGANISATION</th>
                            <th scope="col">LOCATION</th>
                            <th scope="col">ESI NO.</th>                            
                            <th scope="col">PRESENT DAYS</th>                            
                            <th scope="col">GROSS</th>
                            <th scope="col">GROSS PAY</th> 
                            <th scope="col">ESI EMYE</th>                            
                            <th scope="col">ESI EMPR</th>                      
                          </tr>
                        </thead>
                        <tbody>                         
                        <?php                        
                          $i = 1;
                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) {

                            if($fetchm->ref_id==0) {
                          $emp_id = $fetchm->emp_name;                          
                          } else {
                          $query6 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status`='1' AND `mstr_ref_id` = '$fetchm->ref_id'");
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
                        
                        $query9 = mysqli_query($con, "SELECT `basic`, `inc_present_ctc`, `consolidated_or_not` FROM `hr_assignment_increment_archive` WHERE `inc_final_status`='Raised' AND `row_id` = '$fetchm->id' AND `from_dt` >= '$currmont' ORDER BY `id` DESC");
                          //$query = mysqli_query($con,"SELECT * FROM `hr_mstr_sal_component_copy` WHERE `status`='1' AND `grade` = '$grd' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          
                          $count4 = mysqli_num_rows($query9);
        if ($count4 > 0)
        {
        $exp = mysqli_fetch_object($query9);
        $basic = $exp->basic;
         $ctc = $exp->inc_present_ctc;
        $consolidated=$exp->consolidated_or_not;
        }
        else{
         $basic = $fetchm->basic;  
         $ctc = $fetchm->total_ctc;
         $consolidated=$fetchm->consolidated_or_not;  
        }
                       
                          
                                                  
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
                            
                            $esi_emye = 0;
                            $esi_empr=0;
                          }  else {
                            $total_gross = $gross;
                            
                            $query4 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp4 = mysqli_fetch_object($query4);
                          $esi_emye = $total_gross * $exp4->value/100;
                          $esi_empr = $gross*$esi_rate/100;         
                          }
                          } else{  $esi = 0; $total_gross = $ctc;$esi_emye=0; $esi_empr=0; }
                         
                                                                                                   
                          

                           
                           
                           
                             if(!$esi_emye==0) {                        
                           ?>  
                          
                                <tr> 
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
                                    <?php $locp= mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$fetchm->location_id'");
                                       $ftploc= mysqli_fetch_object($locp);                                      
                                       echo $ftploc->lname; 
                                    ?>
                                  </td>
                                  <td align="right"><?php echo $fetchm->exp_esi_no;?></td>
                                  <td align="right"><?php echo $working_days;?></td>
                                  <td al align="right"ign="right"><?php echo number_format($total_gross,2);?></td> 
                                  <td align="right"><?php echo number_format($total_gross/$d*$working_days,2);?></td> 
                                  <td align="right"><?php echo number_format($esi_emye/$d*$working_days,2);?></td>                                  
                                  <td align="right"><?php echo number_format($esi_empr/$d*$working_days,2);?></td>
                                </tr>                                
                          <?php
                            $i++; 
                            } }?>
                            <tr class='notfound'>
                                <td colspan='30'><center>No Record Found</center></td>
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
                            
                       
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->