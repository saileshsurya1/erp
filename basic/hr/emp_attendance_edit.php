<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php require_once '../new_header.php' ?>
<title>View Details: Suryam Group</title>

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
   });
   </script>
<?php

//FOR PARALLEL APPROVAL 

if(isset($_POST['updtdetails'])) {  
  
  
  $uid = $_REQUEST['uid'];
  
  $shifts = array();
  
  
  $updated_on = date('Y-m-d H:i:s');
  $total_sum_duty = $_POST['total_sum_duty'];
     $total_sum_overtime = $_POST['total_sum_overtime'];
     
     

  foreach($_REQUEST['duty_no'] as $key => $value){ 
      
      $mstr_emp_id = $_REQUEST['mstr_emp_id'][$key];

  $duty_no = $_REQUEST['duty_no'][$key];
     $over_time = $_REQUEST['over_time'][$key];
     $total_time = $_REQUEST['totl_time'][$key];
     $shift = $_REQUEST['shift'][$key];
  

  $shifts[] = $_REQUEST['shift'][$key];

  
  $insqry = mysqli_query($con, "UPDATE `hr_mnuf_attendance_report` SET `duty_no` = '$duty_no',`over_time`='$over_time', `total_time` = '$total_time', `shift` = '$shift', `updated_on` = '$updated_on' WHERE `unique_id`='$uid' AND `mstr_id` = '$mstr_emp_id' ");

 
  }
  

   $shifts = array_unique($shifts);

    $all_shift = implode(',', $shifts);
     $query2 = "UPDATE `hr_mnuf_attendance_processing` SET `duty_no` = '$total_sum_duty' , `over_time` = '$total_sum_overtime', `shift` = '$all_shift', `status_action` = '0' WHERE `unique_id` = '$uid' ";
 
 $delsql= mysqli_query($con, $query2);
 


 
 
 if($delsql) { $apvmsg="Factory Attendance Updated Successfully.";
   

         echo '<script type="text/javascript">location.href="mng_emp_attendance.php?apvmsg=1"</script>';
     
  }
  
  
  
  
}
?>



<div id="page-wrapper">
   <section class="top-sec">
         <div class="row">
           
           <div class="panel-heading clearfix  mt-3 p-0 alert-success">
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                              
                             </div>
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                             <h5 class="fw-bolder m-0 pt-1 text-center">Employee Attendance Details</h5>

                             </div>
                             <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                              
                                 
                             
                                <div class="list_icon text-right mr-1">
                                   
                                          <a class="border-0 btn btn-social-icon" href="#" onclick="location.href = document.referrer; return false;"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                                          </div>                                    
                                </div>
                                
                             </div>
                          <div class="panel-body">
          <form method="post">
               
                  <div class="table-responsive">
                     <table class="table table-bordered">
                        <thead>
                           <tr class="bg-dark">
                              <th>#</th>
                              <th>Employee Name</th>
                              <th>Date</th>                              
                              <th>Location</th>
                              <th>In Time</th>
                           <th>Out Time</th>
                           <th>Bio Timing</th>
                              <th>Duty No.</th>
                              <th>Over Time</th>
                              <th>Total Time</th>
                              <th>Shift</th>
                              
                           </tr>
                        </thead>
                        <tbody>
                           <?php 
                              $viewid = $_GET['uid'];                      
                              $dataquery = mysqli_query($con , "SELECT y.*, a.`fullname`, d.`lname`  FROM `hr_location` d, `mstr_emp` a, `hr_mnuf_attendance_report` y WHERE y.`mstr_id` = a.`id` AND y.`l_id` = d.`id` AND y.`unique_id` = '$viewid'");                        
                              
                              
                              $i=1;
                              while($nrow = mysqli_fetch_object($dataquery))
                              { $first_date = $nrow->pdate;
                                 $emp_id = $nrow->mstr_id;
                                 $loc1 = $nrow->l_id;
                                 $year = date('Y', strtotime($nrow->pdate));
                                 $limit = 0;
                               $ftch1sthl = mysqli_query($con,"SELECT COUNT(*) AS fsthlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$first_date' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$first_date' AND (y.first_half='1st_half' OR y.first_half='0.5')");
                                $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
                                $fhl = $ftch1sthlrw->fsthlf;
                                //Checking wheather 2nd half leave exist or not
                                $ftch2ndhl = mysqli_query($con,"SELECT COUNT(y.id) AS scndhlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$first_date' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$first_date' AND (y.second_half='2nd_half' OR y.second_half='0.5')");
                                $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
                                $shl = $ftch2ndhlrw->scndhlf;
                                 $ftch = mysqli_query($con,"SELECT * FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$emp_id' AND `pdate` = '$first_date' AND `status`='1' ORDER BY `id` ASC");
                                  
                                  if(($fhl>0 || $shl>0) && ($row["f_in_time"] !="0000-00-00 00:00:00" || $row["p_in_time"] != "00:00:00" || $row["m_in_time"] != "00:00:00" || $row["f_out_time"] != "0000-00-00 00:00:00" || $row["p_out_time"] != "00:00:00" || $row["m_out_time"] != "0000-00-00 00:00:00")){
                                $limit = 1;
                              }
                                  ?>                  
                           <tr>
                              <td><?php echo $i; ?></td>
                              <td>
                                 <?php
                                    
                                    echo $nrow->fullname;  
                                    ?>
                                    <input type="hidden" name="mstr_emp_id[]" value="<?php echo $emp_id; ?>" />
                              </td>
                              <td><?php echo date('d/m/Y', strtotime($nrow->pdate));?></td>
                              
                              <td><?php echo $nrow->lname;  ?></td>
                              <td><?php 
                              $ftchtm = mysqli_query($con,"SELECT `in_time` FROM `hr_timing` WHERE `office`='$loc1' AND dated < '$first_date' ORDER BY `dated` DESC LIMIT 1");
                              $ftchtmrs = mysqli_fetch_object($ftchtm);
                              $mstrin = $ftchtmrs->in_time;
                              $mstrin2 = date("H:i:s", strtotime($mstrin));
                              $row = mysqli_fetch_array($ftch);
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
                              <td> <select name="duty_no[]" id="duty_no<?php echo $i;?>" class="form-control" data-id="<?php echo $i;?>" required onchange="return getValues(<?php echo $i;?>);" >
                                  
                                  <option value="<?php echo $nrow->duty_no;  ?>"><?php echo $nrow->duty_no;  ?></option>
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

      </select></td>
                              <td><select name="over_time[]" id="over_time<?php echo $i;?>" class="form-control" data-id="<?php echo $i;?>" required onchange="return getValues(<?php echo $i;?>);">
                                  <option value="<?php echo $nrow->over_time;?>"><?php echo $nrow->over_time;?></option>
                                <option value="0">Select Over Time</option>
                                <option value="0.5">0.5</option>
                                <option value="1">1</option>
                                <option value="1.5">1.5</option>
                                <option value="2">2</option>
                                <option value="2.5">2.5</option>
                                <option value="3">3</option>
                                <option value="3.5">3.5</option>
                                <?php if($limit==0 && $fetch->duty_no > 1){?>
                                <option value="4">4</option>
                                <option value="4.5">4.5</option>
                                <option value="5">5</option>
                                <option value="5.5">5.5</option>
                                <option value="6">6</option>
                                <option value="6.5">6.5</option>
                                <option value="7">7</option>
                                <option value="7.5">7.5</option>
                            <?php }?>
                            </select></td>
                              <td><input type="text" name="totl_time[]" id="totl_time<?php echo $i;?>" class="form-control" value="<?php echo $nrow->total_time; ?>" readonly /></td>
                              <td><select name="shift[]" id="shift<?php echo $i;?>" class="form-control" required>
                                  <option value="<?php echo $nrow->shift; ?>"><?php echo $nrow->shift; ?></option>
                                <?php $result = mysqli_query($con,"SELECT * FROM `hr_mstr_shift` WHERE `status`='1' ORDER BY `shift` ASC");
                                while($fetch=mysqli_fetch_object($result))
      {
                                ?>
<option value="<?php echo $fetch->shift; ?>"><?php echo $fetch->shift; ?></option>
                                    
<?php }?>
      </select></td>
                              
                              
                           </tr>
                           <?php 
                              $i++;
                              } ?>
                              <input type="hidden" id="total_sum_duty" name="total_sum_duty" value="0" />
                            <input type="hidden" id="total_sum_overtime" name="total_sum_overtime" value="0" />
                            <input type="hidden" id="total_sum_time" name="total_sum_time" value="0" />                           
                            <th></th>
                        </tbody>
                     </table>
                  </div>
                  <div class="text-right">
                  <input type="submit" name="updtdetails" value="UPDATE" class="btn btn-success mr-2" />                            
                  
               </div>
               </form>
               </div>
            
               
          <script type="text/javascript">
                            
          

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
                
                jQuery("#total_sum_duty").val(total_duty);
                
                jQuery("#total_sum_overtime").val(total_over_time);
                
            

           

          

           

               

        
               
 
   
                            

          }

        
                        </script>     
                
               
               
            
      </div>
   </section>
</div>
<!-- /# page wrapper -->
<?php require_once('../new_footer.php'); ?>
<script>
  
      $('[data-toggle="tooltip"]').tooltip();
  </script>