<?php include "../config.php";
require_once('attendance_function.php'); ?>
<?php $d = cal_days_in_month(CAL_GREGORIAN, $_POST["month"], $_POST["year"]);

  
function convertDateFormat($inputDate)
   {
       $dateArray = explode('/', $inputDate);
   
       $result = $dateArray['2'] . '-' . $dateArray['1'] . '-' . $dateArray['0'];
       return $result;
   }


?> 
<style>
   .table-responsive td {      
    white-space: nowrap;
   }  
   .notfound{
    display: none;
   }
   /*table sticky Deenabandhu*/
   table thead{
     position: sticky;
     top: 50px;
     z-index: 999;
     background: #f9f9f9;
   }
   .table-responsive {
     overflow-x: unset;
   }
   @media (min-width: 320px) and (max-width: 767px){
     table thead{
       position: sticky;
       top: 0px;
       z-index: 999;
       background: #f9f9f9;
     }
   }
   /*table sticky End*/
</style>
<script>
   $(document).ready(function() {

       
$('select[name="duty_no[]"]').on('change', function() {
  
                   var addoptarr = [];
                   var id = $(this).data('id');
                $("#over_time"+id).children('option').remove();
                addoptarr.push('<option value="0">Select Over Time</option>');
                var opt = 0.5;
                var duty_no = $(this).val();
                if(duty_no == '0.5'){
         while (opt < 4) {
            addoptarr.push('<option value="'+ opt +'">'+ opt +'</option>');
            opt = opt + 0.5;
        }
        

              } else{
                while (opt < 8) {
            addoptarr.push('<option value="'+ opt +'">'+ opt +'</option>');
            opt = opt + 0.5;
        }  
              }
              $("#over_time"+id).html(addoptarr.join('')); 
                });                 
    

       $('#choose_all_emp').click(function() {
         $(this.form.elements).filter(':checkbox:enabled').prop('checked', this.checked); 
         $(this.form.elements).filter('select').attr('disabled', !this.checked);         
         //$('input[type="submit"]').removeAttr('disabled', !this.checked);   
       });     
      calculateColumn();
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
   
   function calculateColumn() {
   var total = 0;            
   /*$('table tbody tr:not(.notfound)').each(function() {              
          var value = $('td', this).eq(7).val();
          if (value!='' && $('td .form-check-input',this).eq(0).is(':enabled')){ 
            price = parseFloat(value.replace(/,/g, ''));
            total += price; 
         }
         if(total>0) {
          $('input[type="submit"]').removeAttr('disabled');
         }
         else{
           $('input[type="submit"]').attr('disabled','true');
         }       
   }); */ 
}
   function clearAll(){          
     $('table thead tr:first-child th').text('');
     $('table thead tr:first-child th').next().val('');             
   }     
</script>          
<div class="container-fluid">
   <!-- Body Starts Here -->                
   <?php
      $whr8 = "";
      $whr7 = "";
      $whr9 = "";
      if (isset($_POST["loc"])) {
          $loc1 = $_POST["loc"];
          if ($loc1 != "") {
              $whr9 = " AND z.`l_id` = $loc1 ";
          }
      }
      $year = $_POST["year"];
      $month = $_POST["month"];
      $currmont = $year . "-" . $month;
      
      $result8 = mysqli_query($con, "SELECT COUNT(*) as processed  FROM  `hr_attendance_monthly_details` x, `hr_attendance_appr_details` z WHERE x.`unique_id` = z.`hamd_req_id` AND z.`fyear`= '$year' AND z.`fmonth`= '$month' AND (SELECT MAX(`id`) FROM `hr_attendance_appr_details` WHERE `hamd_req_id`=z.`hamd_req_id`) =z.`id` $whr9 GROUP BY `hamd_req_id`");
      $count2 = mysqli_num_rows($result8);
      if ($count2 > 0) {
          $rs8 = mysqli_fetch_object($result8);
          $process = $rs8->processed;
      } else {
          $process = 0;
      }
      $whr = "";
      if (isset($_POST["loc"])) {
          $loc = $_POST["loc"];
          if ($loc != "") {
              $whr7 = " AND z.`loc_id` = $loc ";
          }
      }
      if ($year != "" && $month != "") {
          $last_date = $year . "-" . $month . "-" . $d;
          if($_POST['date']==''){
          $first_date = $year . "-" . $month . "-1";
         
        }else{
          $first_date = convertDateFormat($_POST['date']);
        }
      }
      if (isset($_POST["emp"])) {
          $emp = $_POST["emp"];
          if ($emp != "") {
          }
      }

      $sql_fetchm = mysqli_query($con, "SELECT z.* FROM `hr_location` y, `hr_attendance_mstr` z WHERE z.`loc_id`=y.`id` AND z.`pdate` = '$first_date' AND z.`loc_type` = 'fact' $whr7");
      $count3 = mysqli_num_rows($sql_fetchm);
      $emp_count = $count3 - $process;
      ?>
   <!--<div class="row">
      <div class="col-lg-8">
         <div class="row">
            
            <div class="col-lg-3">
               <a href="javascript:void(0)">
                  <h6><strong>Total Employee Processed: <?php echo $process; ?></strong></h6>
               </a>
            </div>
            <div class="col-lg-3">
               <a href="javascript:void(0)">
                  <h6><strong>Total Employee Pending: <?php echo $emp_count; ?></strong></h6>
               </a>
            </div>
         </div>
      </div>
   </div>-->
   <div class="row">
      <div class="panel panel-default">
         <form method="post" class="form-inline" action="">
            <input type="hidden" name="loc" value="<?php echo $_POST["loc"]; ?>" />
            
            <input type="hidden" name="pdate" value="<?php echo $_POST["date"]; ?>" />                            
            <!-- /.panel-heading --> 
            <script>
               function printlist(divname){        
                 var divToPrint=document.getElementById(divname);
                 var newWin=window.open('','Print-Window');
                 newWin.document.open();
                 newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()"><table width="100%" class="table table-hover table-bordered"><tr><td colspan="3" align="center"><strong>Month: <?php echo $currmont; ?></strong></td></tr><tr><td align="center"><strong>Total Working Days: <?php echo $d; ?></strong></td><td align="center"><strong>Total Employee Processed: <?php echo $process; ?></strong></td><td align="center"><strong>Total Employee Pending: <?php echo $emp_count; ?></strong></td></tr></table>'+divToPrint.innerHTML+'</body></html>');
                 newWin.document.close();
                 setTimeout(function(){newWin.close();},10);
               }
            </script>                           
            <div class="panel-body" id="empsalprocessdiv">
               <div class="table-responsive">
                  <table class="table table-striped table-bordered table-hover">
                     <thead>
                        <tr class="stickone btn-warning">
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>                            
                            <th align="right"><strong id="total_sum_duty_text">0.00</strong> Hrs.</th><input type="hidden" id="total_sum_duty" name="total_sum_duty" value="0" />
                            <th align="right"><strong id="total_sum_overtime_text">0.00</strong> Hrs.</th><input type="hidden" id="total_sum_overtime" name="total_sum_overtime" value="0" />
                            <th align="right"><strong id="total_sum_time_text">0.00</strong> Hrs.</th><input type="hidden" id="total_sum_time" name="total_sum_time" value="0" />                           
                            <th></th>
                          </tr>
                        <tr class="bg-dark">
                           <th scope="col"><input type="checkbox" class="form-check-input" <?php if(isset($emp_count) && $emp_count == 0) { echo "disabled"; } ?> id="choose_all_emp" name="choose_all_emp"></th>
                           <th scope="col">#</th>
                           <th scope="col">EMPLOYEE NAME</th>
                           <th scope="col">IN TIME</th>
                           <th scope="col">OUT TIME</th>
                           <th scope="col">BIO TIMING</th>
                           <th scope="col">DUTY NO.</th>
                           <th scope="col">OVER TIME</th>
                           <th scope="col">TOTAL TIMING</th>
                           <th scope="col">PRIMARY SHIFT</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php
                           $i = 0;
                           while ($fetchm = mysqli_fetch_object($sql_fetchm)) {                           
                              /* if ($fetchm->ref_id == 0) {
                                   $emp_id = $fetchm->emp_name;
                               } else {
                                   $query6 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `mstr_ref_id` = '$fetchm->ref_id'");
                                   $exp6 = mysqli_fetch_object($query6);
                                   $emp_id = $exp6->id;
                               }*/
                               $emp_id = $fetchm->mstr_emp_id;
                               $result7 = mysqli_query($con,"SELECT *  FROM  `hr_attendance_monthly_details` x, `hr_attendance_appr_details` z WHERE x.`unique_id` = z.`hamd_req_id` AND x.`mstr_id` = $emp_id  AND z.`fyear`= '$year' AND z.`fmonth`= '$month' AND (SELECT MAX(`id`) FROM `hr_attendance_appr_details` WHERE `hamd_req_id`=z.`hamd_req_id`) =z.`id` GROUP BY `hamd_req_id`");
                               $rs7 = mysqli_affected_rows($con);

                               $result8 = mysqli_query($con,"SELECT *  FROM  `hr_mnuf_attendance_report` x, `hr_mnuf_attendance_processing` z WHERE x.`unique_id` = z.`unique_id` AND x.`mstr_id` = $emp_id  AND z.`fdate`= '$first_date' AND z.`status` = '1'");
                               $rs8 = mysqli_affected_rows($con);

                               $dsbl ='';
                               $rdnl ='';
                               $limit = 0;
                               $ftch1sthl = mysqli_query($con,"SELECT COUNT(*) AS fsthlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$first_date' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$first_date' AND (y.first_half='1st_half' OR y.first_half='0.5')");
                                $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
                                $fhl = $ftch1sthlrw->fsthlf;
                                //Checking wheather 2nd half leave exist or not
                                $ftch2ndhl = mysqli_query($con,"SELECT COUNT(y.id) AS scndhlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$first_date' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$first_date' AND (y.second_half='2nd_half' OR y.second_half='0.5')");
                                $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
                                $shl = $ftch2ndhlrw->scndhlf;

                               $ftch = mysqli_query($con,"SELECT * FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$emp_id' AND `pdate` = '$first_date' AND `status`='1' ORDER BY `id` ASC");
                               $ftchflrs = FullLeaveornot($con,$first_date,$emp_id);
                               $ftchtm = mysqli_query($con,"SELECT `in_time` FROM `hr_timing` WHERE `office`='$loc1' AND dated < '$first_date' ORDER BY `dated` DESC LIMIT 1");
                              $ftchtmrs = mysqli_fetch_object($ftchtm);
                              $mstrin = $ftchtmrs->in_time;
                              $mstrin2 = date("H:i:s", strtotime($mstrin));
                              $row = mysqli_fetch_array($ftch);
                              if ((isset($rs7) && $rs7 > 0) || (isset($rs8) && $rs8 > 0) || ($ftchflrs > 0) || ($row["f_in_time"] =="0000-00-00 00:00:00" && $row["p_in_time"] == "00:00:00" && $row["m_in_time"] == "00:00:00" && $row["f_out_time"] == "0000-00-00 00:00:00" && $row["p_out_time"] == "00:00:00" && $row["m_out_time"] == "0000-00-00 00:00:00")) {
                                $dsbl = "disabled";
                                $rdnl = "readonly";
                              }
                              if(($fhl>0 || $shl>0) && ($row["f_in_time"] !="0000-00-00 00:00:00" || $row["p_in_time"] != "00:00:00" || $row["m_in_time"] != "00:00:00" || $row["f_out_time"] != "0000-00-00 00:00:00" || $row["p_out_time"] != "00:00:00" || $row["m_out_time"] != "0000-00-00 00:00:00")){
                                $limit = 1;
                              }
                               ?>    
                        <tr>
                           <td>
                              <input type="hidden" name="mstr_emp_id[]" value="<?php echo $emp_id; ?>" />                                      
                              <input type="checkbox" <?php  echo $dsbl;  ?> class="form-check-input" id="choose_emp<?php echo $i; ?>" name="choose_emp[]" value="<?php echo $i; ?>">
                           </td>
                           <td><?php echo $i+1;?></td>
                           <td><?php //if (isset($fetchm->emp_name)) {
                                     //if ($fetchm->ref_id == 0) {
                                        // $emp_name = $fetchm->emp_name;
                                         $query5 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$emp_id'");
                                         $exp5 = mysqli_fetch_object($query5);
                                         echo $exp5->fullname;
                                     /*} else {
                                         echo $fetchm->emp_name;
                                     }
                                 } */?></td>                           
                           <td><?php
                              
                              if ($row["f_in_time"] !="0000-00-00 00:00:00") {
                                  $fptm = $row["f_in_time"];
                                  $oin = date("H:i:s", strtotime($fptm));
                                  echo $oin;
                              } elseif ($row["p_in_time"] != "00:00:00" &&$row["p_in_time"] == $mstrin2) {
                                  $ptm = $row["p_in_time"];
                                  $oin = date("H:i:s", strtotime($ptm));
                                  echo $oin;
                              } elseif ($row["p_in_time"] != "00:00:00" && $row["p_in_time"] > $mstrin2) {

                                  $chkod = mysqli_query($con,"SELECT `id` FROM `hr_outstation_duty` WHERE `p_name` = '$emp_id' AND `od_status`='Approved' AND ((`od_type`='Onduty' AND date(`intime`)='$first_date' AND `ofc_intime`='Before') OR (`od_type`='Outstation Duty' AND date(`outtime`)='$first_date' AND `ofc_outtime`='Before'))");
                                  $chkodrw = mysqli_num_rows($chkod);
                                  if ($chkodrw > 0) {
                                      $oin = $mstrin2;
                                      echo $oin;
                                  } else {
                                      $ptm = $row["p_in_time"];
                                      $oin = date("H:i:s",strtotime($ptm));
                                      echo $oin;
                                  }
                              } elseif ($row["p_in_time"] != "00:00:00" && $row["p_in_time"] < $mstrin2) {
                                  $ptm = $row["p_in_time"];
                                  $oin = date("H:i:s", strtotime($ptm));
                                  echo $oin;
                              } elseif ($row["m_in_time"] != "00:00:00" && $row["m_in_time"] == $mstrin2) {
                                  $mtm = $row["m_in_time"];
                                  $oin = date("H:i:s", strtotime($mtm));
                                  echo $oin;
                              } elseif ($row["m_in_time"] != "00:00:00" && $row["m_in_time"] > $mstrin2) {
                                  $chkodmin = mysqli_query($con,"SELECT `id` FROM `hr_outstation_duty` WHERE '$first_date' BETWEEN `intime` AND `outtime` AND `ofc_intime`='Before' AND `od_status`='Approved' AND `p_name` = '$emp_id'");
                                  $chkodminrw = mysqli_num_rows($chkodmin);
                                  if ($chkodminrw > 0) {
                                      $oin = $mstrin2;
                                      echo $oin;
                                  } else {
                                      $mtm = $row["m_in_time"];
                                      $oin = date("H:i:s",strtotime($mtm));
                                      echo $oin;
                                  }
                              } elseif ($row["m_in_time"] != "00:00:00" && $row["m_in_time"] < $mstrin2) {
                                  $mtm = $row["m_in_time"];
                                  $oin = date("H:i:s", strtotime($mtm));
                                  echo $oin;
                              } elseif ($row["f_in_time"] =="0000-00-00 00:00:00" && $row["p_in_time"] == "00:00:00" && $row["m_in_time"] == "00:00:00") {
                                  $onodexist = mysqli_query($con,"SELECT date(`intime`) AS pdate FROM `hr_outstation_duty` WHERE date(`intime`)='$first_date' AND `od_type`='Onduty' AND `ofc_intime`='Before' AND `ofc_outtime`='After' AND `p_name`='$emp_id' AND DAYNAME(`intime`) NOT IN ('Sunday') AND date(`intime`) NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc1' AND y.`year`='$year') AND date(`intime`) NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc1' AND k.`year`='$year')");
                                  $onodexist2 = mysqli_query($con,"SELECT date(p.`intime`) AS pdate FROM `hr_outstation_duty` p WHERE date(p.`intime`)='$first_date' AND p.`od_type`='Onduty' AND p.`ofc_intime`='Before' AND TIME(p.`outtime`)>(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$loc1' AND dated < date(p.`intime`) ORDER BY `dated` DESC LIMIT 1 ) AND TIME(p.`outtime`)<(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$loc1' AND dated < date(p.`intime`) ORDER BY `dated` DESC LIMIT 1 ) AND `p_name`='$emp_id' AND DAYNAME(`intime`) NOT IN ('Sunday') AND date(`intime`) NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc1' AND y.`year`='$year') AND date(`intime`) NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc1' AND k.`year`='$year')");                              
                                  $onodexistrw = mysqli_num_rows($onodexist);
                                  $onodexist2rw = mysqli_num_rows($onodexist2);
                                  if ($onodexistrw > 0 || $onodexist2rw > 0) {
                                      $oin = $mstrin2;
                                      echo $oin;
                                  } else {
                                      $oin = "00:00:00";
                                      echo $oin;
                                  }
                              } else {
                                  $oin = "00:00:00";
                                  echo $oin;
                              }
                              ?>
                           </td>                        
                            <td><?php
                                  $ftchotm = mysqli_query($con,"SELECT `out_time` FROM `hr_timing` WHERE `office`='$loc1' ORDER BY `id` DESC LIMIT 1");
                                  $ftchotmrs = mysqli_fetch_object($ftchotm);
                                  $mstrout = $ftchotmrs->out_time;
                                  $mstrout2 = date("H:i:s", strtotime($mstrout));
                                  if ($row["in_app_status"] == "1" || $row["in_app_status"] == "3") {
                                      if ($row["f_out_time"] != "0000-00-00 00:00:00") {
                                          $fotm = $row["f_out_time"];
                                          $oout = date("H:i:s", strtotime($fotm));
                                          echo $oout;
                                      } elseif ($row["p_out_time"] != "00:00:00" && $row["p_out_time"] == $mstrout2) {
                                          $potm = $row["p_out_time"];
                                          $oout = date("H:i:s", strtotime($potm));
                                          echo $oout;
                                      } elseif ($row["p_out_time"] != "00:00:00" && $row["p_out_time"] < $mstrout2) {
                                          $chkodotm = mysqli_query($con,"SELECT `id` FROM `hr_outstation_duty` WHERE '$first_date'=DATE(`outtime`) AND `ofc_outtime`='After' AND `od_status`='Approved' AND `p_name` = '$emp_id'");
                                          $chkodotmrw = mysqli_num_rows($chkodotm);
                                          if ($chkodotmrw > 0) {
                                              $oout = $mstrout2;
                                              echo $oout;
                                          } else {
                                              $potm = $row["p_out_time"];
                                              $oout = date("H:i:s", strtotime($potm));
                                              echo $oout;
                                          }
                                      } elseif ($row["p_out_time"] != "00:00:00" && $row["p_out_time"] == $mstrout2) {
                                          $potm = $row["p_out_time"];
                                          $oout = date("H:i:s", strtotime($potm));
                                          echo $oout;
                                      } elseif ($row["p_out_time"] != "00:00:00" && $row["p_out_time"] > $mstrout2) {
                                          $potm = $row["p_out_time"];
                                          $oout = date("H:i:s", strtotime($potm));
                                          echo $oout;
                                      } elseif ($row["m_out_time"] != "0000-00-00 00:00:00" && $row["m_out_time"] == $mstrout2 && $row["out_app_status"] == "3") {
                                          $motm = $row["m_out_time"];
                                          $oout = date("H:i:s", strtotime($motm));
                                          echo $oout;
                                      } elseif ($row["m_out_time"] != "0000-00-00 00:00:00" && $row["m_out_time"] < $mstrout2 && $row["out_app_status"] == "3") {
                                          $chkodmout = mysqli_query($con,"SELECT `id` FROM `hr_outstation_duty` WHERE '$first_date' BETWEEN `intime` AND `outtime` AND `ofc_outtime`='After' AND `od_status`='Approved' AND `p_name` = '$emp_id'");
                                          $chkodmoutrw = mysqli_num_rows($chkodmout);
                                          if ($chkodmoutrw > 0) {
                                              $oout = $mstrout2;
                                              echo $oout;
                                          } else {
                                              $motm = $row["m_out_time"];
                                              $oout = date("H:i:s", strtotime($motm));
                                              echo $oout;
                                          }
                                          
                                      } elseif ($row["m_out_time"] != "0000-00-00 00:00:00" && $row["m_out_time"] > $mstrout2 && $row["out_app_status"] == "3") {
                                          $motm = $row["m_out_time"];
                                          $oout = date("H:i:s", strtotime($motm));
                                          echo $oout;
                                      } elseif ($row["p_out_time"] == "00:00:00" && $row["m_out_time"] == "0000-00-00 00:00:00") {
                                          $chkodotm = mysqli_query($con,"SELECT `id` FROM `hr_outstation_duty` WHERE '$first_date'=DATE(`intime`) AND `ofc_outtime`='After' AND `od_status`='Approved' AND `p_name` = '$emp_id'");
                                          $chkodotmrw = mysqli_num_rows($chkodotm);
                                          if ($chkodotmrw > 0) {
                                              $oout = $mstrout2;
                                              echo $oout;
                                          } else {
                                              $potm = $row["p_out_time"];
                                              $oout = date("H:i:s", strtotime($potm));
                                              echo $oout;
                                          }
                                      } else {
                                          $oout = "00:00:00";
                                          echo $oout;
                                      }
                                  } else {
                                      if ($row["f_out_time"] == "0000-00-00 00:00:00" && $row["p_out_time"] == "00:00:00" && $row["m_out_time"] == "0000-00-00 00:00:00") {
                                          $onodexist = mysqli_query($con,"SELECT date(`intime`) AS pdate FROM `hr_outstation_duty` WHERE date(`intime`)='$first_date' AND `od_type`='Onduty' AND `ofc_intime`='Before' AND `ofc_outtime`='After' AND `p_name`='$emp_id' AND DAYNAME(`intime`) NOT IN ('Sunday') AND date(`intime`) NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc1' AND y.`year`='$year') AND date(`intime`) NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc1' AND k.`year`='$year')");
                                          $onodexistrw = mysqli_num_rows($onodexist);
                                          if ($onodexistrw > 0) {
                                              $oout = $mstrout2;
                                              echo $oout;
                                          } else {
                                              $oout = "00:00:00";
                                              echo $oout;
                                          }
                                      } else {
                                          $oout = "00:00:00";
                                          echo $oout;
                                      }
                                  }?>

                            </td>
                            <td><?php if($row['duration'] == '')
                                                    {
                                                      echo '0Hrs 0Min';
                                                    }else{
                                                      echo $row['duration'];
                                                    }?>
                            </td>
                            <td>
                              <select name="duty_no[]" id="duty_no<?php echo $i;?>" class="form-control" data-id="<?php echo $i;?>" required disabled onchange="return getValues(<?php echo $i;?>);" <?php echo $rdnl;  ?>>
<option value="0">Select Duty No.</option>
                              <?php if($limit==1){
                                $result = mysqli_query($con,"SELECT * FROM `hr_mstr_duty_no` WHERE `status`='1' AND `duty_no` < '1' ORDER BY `duty_no` ASC");
                              } else{ 
                                $result = mysqli_query($con,"SELECT * FROM `hr_mstr_duty_no` WHERE `status`='1' ORDER BY `duty_no` ASC");
                          }
                                while($fetch=mysqli_fetch_object($result))
      {
                                ?>
<option value="<?php echo $fetch->duty_no; ?>"><?php echo $fetch->duty_no; ?></option>
                                    
<?php }?>      

      </select>
                            </td>
                            <td><select name="over_time[]" id="over_time<?php echo $i;?>" class="form-control" data-id="<?php echo $i;?>" required disabled onchange="return getValues(<?php echo $i;?>);" <?php echo $rdnl;  ?>>
                                <option value="0">Select Over Time</option>
                                <option value="0.5">0.5</option>
                                <option value="1">1</option>
                                <option value="1.5">1.5</option>
                                <option value="2">2</option>
                                <option value="2.5">2.5</option>
                                <option value="3">3</option>
                                <option value="3.5">3.5</option>
                                <?php if($limit==0){?>
                                <option value="4">4</option>
                                <option value="4.5">4.5</option>
                                <option value="5">5</option>
                                <option value="5.5">5.5</option>
                                <option value="6">6</option>
                                <option value="6.5">6.5</option>
                                <option value="7">7</option>
                                <option value="7.5">7.5</option>
                            <?php }?>
                            </select>
                            </td>
                            <td><input type="text" name="totl_time[]" id="totl_time<?php echo $i;?>" class="form-control" value="0" readonly />
                            </td>
                            <td>
                              <select name="shift[]" id="shift<?php echo $i;?>" class="form-control" required disabled <?php echo $rdnl; ?>>
                                <?php $result = mysqli_query($con,"SELECT * FROM `hr_mstr_shift` WHERE `status`='1' ORDER BY `shift` ASC");
                                while($fetch=mysqli_fetch_object($result))
      {
                                ?>
<option value="<?php echo $fetch->shift; ?>"><?php echo $fetch->shift; ?></option>
                                    
<?php }?>
      </select>
                            </td>
                        </tr>
                        <script type="text/javascript">
                            $(document).ready(function() {
                                $('#choose_emp<?php echo $i; ?>').click(function() {
                                    $('#duty_no<?php echo $i; ?>,#over_time<?php echo $i; ?>,#shift<?php echo $i; ?>').attr('disabled', !this.checked);

                                  });
                            });
                            




          

          function getValues(n) {

            var total_time = 0;

            var total = 0;

            var total_over_time = 0;

            var total_duty = 0;

            var inputs = document.getElementsByName('totl_time[]');
            var inputs1 = document.getElementsByName('duty_no[]');
            var inputs2 = document.getElementsByName('over_time[]');

                      

            var obj = document.getElementsByTagName("*");

            

            for(var i=0; i<obj.length; i++) {
                
               
                

              if(obj[i].id == "duty_no"+n){ 

                var duty_no = obj[i].value;
                
              }



              if(obj[i].id == "over_time"+n){

                var over_time = obj[i].value;

              }

              if(obj[i].id == "totl_time"+n) {

                if(duty_no > 0 && over_time > 0){
                  
                  obj[i].value = (duty_no*8)+ +over_time;

                }

                else{

                  obj[i].value = 0;

                }

              }

              

              

            }

            

            for(var j=0; j<inputs.length; j++) {

            var ip = inputs[j];



            

                total_time += parseFloat(ip.value);

            }

            for(var k=0; k<inputs1.length; k++) {

            var ip1 = inputs1[k];



            

                total_duty += parseFloat(ip1.value);


            }

            for(var l=0; l<inputs2.length; l++) {

            var ip2 = inputs2[l];



            

                total_over_time += parseFloat(ip2.value);

            }

          

            total_duty = total_duty*8;

                jQuery("#total_sum_time").val(total_time);
                jQuery("#total_sum_time_text").text(total_time);
                jQuery("#total_sum_duty").val(total_duty);
                jQuery("#total_sum_duty_text").text(total_duty);
                jQuery("#total_sum_overtime").val(total_over_time);
                jQuery("#total_sum_overtime_text").text(total_over_time);

        
               
   if(total_time>0) {
          $('input[type="submit"]').removeAttr('disabled');
         }
         else{
           $('input[type="submit"]').attr('disabled','true');
         }  
   
                            

          }

        
                        </script>                      
                        <?php $i++;
                           }
                           ?>
                        <tr class='notfound'>
                           <td colspan='9'>
                              <center>No Record Found</center>
                           </td>
                        </tr>
                     </tbody>
                  </table>                  
               </div>
               <!-- /.table-responsive -->  
               <div class="text-right">
                  <input type="submit" name="adddetails" value="RAISE" class="btn btn-success mr-2" disabled />                            
                  <input type="reset" name="resetdetails" value="RESET" class="btn btn-warning mr-2" />
               </div>
            </div>
            <!-- /.panel-body -->
         </form>
      </div>
      <!-- /.panel -->
   </div>
   <!-- //Body Ends Here -->      
</div>
<!-- /.row -->