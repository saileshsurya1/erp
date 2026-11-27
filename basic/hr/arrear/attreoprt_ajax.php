<?php require_once('../../config.php'); 
include('../attendance_function.php'); 
?>
<style>
.disable{
pointer-events:none;
background:grey;
}
</style>
<?php
$month = $_POST['month'];
$year = $_POST['year'];
$emp_id = $_POST['emp_id'];
$pmonth = sprintf("%02d", $month);
$app_month = mysqli_query($con,"SELECT x.*,y.* FROM hr_attendance_appr_details x,hr_attendance_monthly_details y WHERE y.mstr_id = $emp_id AND y.pyear = '$year' AND y.pmonth = '$pmonth' AND y.unique_id = x.hamd_req_id AND x.m_actn = '1'");
$app_month_count = mysqli_num_rows($app_month); 
if($app_month_count > 0){
$valc = mysqli_query($con,"SELECT * FROM hr_arrear_enrty WHERE emp_id = $emp_id AND year = $year AND month = $month");
$count = mysqli_num_rows($valc); 
     if($count == 0){ ?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <script>
            function checkAll() {
              const mainCheckbox = document.getElementById('checkbox-all');
                const tableBody = document.getElementById('table-body');
                mainCheckbox.addEventListener('change', function() {
                  if (this.checked === true){
                    tableBody.querySelectorAll('input[type="checkbox"]').forEach(function(element) {
                      element.checked = true;
                    });
                    tableBody.querySelectorAll('input[type="text"]').forEach(function(element) {
                      element.disabled = false;
                    });
                    tableBody.querySelectorAll('.selectpicker').forEach(function(element) {
                      element.disabled = false;
                    });
                      let selectedCount = 0;
                                            // let checked_num =  $('input[type="checkbox"]:checked');
                                            let checked_num =  $('.checkselect:checked');
                                             for(let i=0;i<checked_num.length;i++){
                                                let leave_value = checked_num[i].getAttribute("data-type");
                                                 if(leave_value == 'A')
                                            selectedCount+= 1;
                                            else
                                            selectedCount+= 0.5;
                                            }
                                           
                                          document.getElementById("t_days_n").innerHTML = selectedCount;
                                          document.getElementById("t_days_n_v").value = selectedCount;
                   // document.getElementById("t_days_n").innerHTML = tableBody.querySelectorAll('input[type="checkbox"]:checked').length;
                    // $('.checkselect').attr("disabled", true);
                    calculationall();
                  $('.checkselect').addClass("disable");  
                  }else{
                    tableBody.querySelectorAll('input[type="checkbox"]').forEach(function(element) {
                      element.checked = false;
                    });
                    tableBody.querySelectorAll('input[type="text"]').forEach(function(element) {
                      element.disabled = true;
                    });
                    tableBody.querySelectorAll('.selectpicker').forEach(function(element) {
                      element.disabled = true;
                    });
                    
                    $('.checkselect').removeClass("disable");  
                    document.getElementById("t_days_n").innerHTML = 0
                    // $('.checkselect').attr("disabled", false);
                    document.getElementById('l_adjast').innerHTML = 0; 
                                               document.getElementById('ab').innerHTML = 0;
                                               document.getElementById('total_no_days').innerHTML = 0;
                                               document.getElementById('wol').innerHTML = 0;
                                               
                                               document.getElementById('l_adjast_v').value = 0; 
                                               document.getElementById('ab_v').value = 0;
                                               document.getElementById('total_no_days_v').value = 0;
                                               document.getElementById('wol_v').value = 0;
                  }
                });
                            }
          
              </script>
                   <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover order_teb" id="subhan_vali">
                       <thead>
                          <tr>
                                                <th><input type="checkbox" id="checkbox-all" class="check_number" onclick="checkAll();"></th>
                                                <!--<th>Select</th>-->
												<th>Date of Absents</th>
												<th>Type of Leave</th>
												<th>Manual/Auto</th>
												<th>Punch In</th>
												<th>Punch OUT</th>
												<th>Deduction Type</th>
                                                <th>Leave Adjustment</th>
                                                <th>Remarks</th> 
                        </tr>
                       </thead>
                       <tbody id="table-body">
                           <?php 
                              if(isset($_POST['month']) && isset($_POST['year'])) {
                                  $month = mysqli_real_escape_string($con, $_POST['month']);
                                  $year = mysqli_real_escape_string($con, $_POST['year']);
                                  $loc_id = mysqli_real_escape_string($con, $_POST['loc_id']);
                                  $loc_type = mysqli_real_escape_string($con, $_POST['loc_type']);
                                  $emp_id = mysqli_real_escape_string($con, $_POST['emp_id']);
                                  $f_date = date('Y-m-d', strtotime(date("$year-$month")));
                                  $l_date = date('Y-m-t', strtotime(date("$year-$month")));
                                  $lcdcnt=0;
                                  $egdcnt=0;
                                  for ($x = (date($f_date)); $x <= (date($l_date)); $x++) {
                                    $date = date('d', strtotime($x));
                              ?>
                          <tr>
                              <?php 
                               $array = attStatus($con, $x, $year, $loc_id, $loc_type,$emp_id,$lcdcnt,$egdcnt);
                                      $lcdcnt=$array['ltcnt'];
                                      $egdcnt=$array['egocnt'];
                                      
                                $tdatacnt= count($array['status']);
                                
                                
                                
                                for($j=0;$j<=$tdatacnt;$j++)
                                {
                              if(($array['status'][$j] == A) || ($array['status'][$j] == HD) || ($array['status'][$j] == FHD) || ($array['status'][$j] == SHD) || ($array['status'][$j] == FHP) || ($array['status'][$j] == SHP)){?>
                                         <td>
                                             <input class="check_number checkselect" type="checkbox" data-type="<?php print_r($array['status'][$j]);?>" id="check<?php echo $date; ?>" name="check_name[]" class="form-check-input old" value="<?php echo $x; ?>" onClick="checkboxes(this);calculation(this)">
                                             
                                             </td>
                                         
                                         <script>
                                         $("#check<?php echo $date ?>").change(function() {
                                           if (this.checked) {
                                               document.getElementById("remarkstable<?php echo $date ?>").disabled = false;
                                              document.getElementById("lvad<?php echo $date ?>").disabled = false;
                                           }else {
                                             document.getElementById("remarkstable<?php echo $date ?>").disabled = true; 
                                            document.getElementById("lvad<?php echo $date ?>").disabled = true; 
                                           }
                                        });
                                        </script>
                                        <script>
                                        
                                        function checkboxes(e){
                                             let selectedCount = 0;
                                             let checked_num =  $('input[type="checkbox"]:checked');
                                             for(let i=0;i<checked_num.length;i++){
                                                let tdNodes = [];
                                                let tds = checked_num[i].parentNode.parentNode.childNodes;
                                                for(let j=0;j<tds.length;j++){
                                                if(tds[j].nodeName.toLowerCase() === 'td')
                                                tdNodes.push(tds[j])
                                                }
                                                let leave_value = tdNodes[0].childNodes[1].getAttribute('data-type');
                                            if(leave_value == 'A')
                                            selectedCount+= 1;
                                            else
                                            selectedCount+= 0.5;
                                            }
                                           
                                          document.getElementById("t_days_n").innerHTML = selectedCount;
                                          document.getElementById("t_days_n_v").value = selectedCount;
                                        }
                                        </script>
                     
										 <td>
										     
										 <?php 
										 $newDate = date("d-m-Y", strtotime($x)); echo $newDate;?></td>
										 <td><?php 
										 
										 
										  if($array['status'][$j] == A){echo "Full Day Deduction";}else if($array['status'][$j] == HD){echo "Half Day Deduction";}else if($array['status'][$j] == FHD){echo "1ST Half Deduction";}else if($array['status'][$j] == SHD){echo "2ND Half Deduction";}
										  else if($array['status'][$j] == SHP){echo "1ST Half Deduction";}else if($array['status'][$j] == FHP){echo "2ND Half Deduction";}
										 
										 ?>
										 <input type="hidden" id="datatype<?php echo $j;?>" name ="status[]" value="<?php echo $array['status'][$j]; ?>">
										 
										 </td> 
										 <td>
										     <?php
										     $morp=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate = '$x' AND status='1'");
										     $morp_e = mysqli_fetch_object($morp);
										     $entydatatype = $morp_e->in_status;
										     $location_status = strtoupper($morp_e->loc_type);
										     if($location_status == 'OFFICE'){
										     if($entydatatype == '1'){
										         echo "Bio Entry";
										     }else if($entydatatype == '2'){
										         echo "Manual Entry";
										     }else{
										         echo "NA";
										     }
										     }else{
										        echo "DPR"; 
										     }
										     ?>
										 </td>
										 <td>
										     <?php
										      $ftch=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate = '$x' AND status='1'");
										      $row=mysqli_fetch_array($ftch);
										      $newDate = $row['pdate']; 
										      
										      
										         if($loc_type == 'office')
                                                {
                                                $ftchtm = mysqli_query($con,"SELECT in_time FROM hr_timing WHERE office='$loc_id' AND dated = '$newDate'");
                                                $ftchtmrs = mysqli_fetch_object($ftchtm);
                                                $mstrin = $ftchtmrs->in_time;
                                                $mstrin2 =date('H:i:s',strtotime($mstrin));
                                                //echo $row['p_in_time'];
                                                       if($row['f_in_time'] != '0000-00-00 00:00:00' )
                                                       {
                                                          //echo 'hi';
                                                           $fptm=$row['f_in_time'];
                                                              $oin=date('H:i:s',strtotime($fptm));
                                                              echo $oin;
                                                       }
                                                     else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']==$mstrin2)
                                                           {
                                                         //echo 'hlo';
                                                              $ptm=$row['p_in_time'];
                                                              $oin=date('H:i:s',strtotime($ptm));
                                                              echo $oin;
                                                    
                                                             }
                                                      else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']>$mstrin2)
                                                            {
                                                            //echo 'df';
                                                                 $chkod = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_status='Approved' AND ((od_type='Onduty' AND date(intime)='$newDate' AND ofc_intime='Before') OR (od_type='Outstation Duty' AND date(outtime)='$newDate' AND ofc_outtime='Before'))");
                                                                 $chkodrw = mysqli_num_rows($chkod);
                                                                 if($chkodrw>0)
                                                                   {
                                                           
                                                                     $oin =$mstrin2;
                                                                      echo $oin;
                                                        
                                                                    }
                                                                 else{
                                                                     $ptm=$row['p_in_time'];
                                                                     $oin=date('H:i:s',strtotime($ptm));
                                                                      echo $oin;
                                                                      }
                                                    
                                                    
                                                            }
                                                       else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']<$mstrin2)
                                                            {
                                                           //echo 'gh';
                                                                 $ptm=$row['p_in_time'];
                                                                $oin=date('H:i:s',strtotime($ptm));
                                                                 echo $oin;
                                                            }
                                                      else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']==$mstrin2)
                                                             {
                                                          //echo 'kl';
                                                                 $mtm=$row['m_in_time'];
                                                                 $oin=date('H:i:s',strtotime($mtm));
                                                                echo $oin;
                                                             } 
                                                      else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']>$mstrin2)
                                                             {
                                                          //echo 'jk';
                                                     
                                                                 $chkodmin = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate' BETWEEN intime AND outtime AND ofc_intime='Before' AND od_status='Approved' and p_name = '$emp_id'");
                                                                 $chkodminrw = mysqli_num_rows($chkodmin);
                                                                 if($chkodminrw>0)
                                                                   {
                                                         
                                                                      $oin =$mstrin2;
                                                                      echo $oin;
                                                                     }
                                                                 else{
                                                                     $mtm=$row['m_in_time'];
                                                                     $oin=date('H:i:s',strtotime($mtm));
                                                                     echo $oin;
                                                                     }
                                                
                                                                }
                                                      else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']<$mstrin2)
                                                                {
                                                         // echo 'lm';
                                                                   $mtm=$row['m_in_time'];
                                                                   $oin=date('H:i:s',strtotime($mtm));
                                                                    echo $oin;
                                                                  }
                                                      else {
                                                              $oin='00:00:00';
                                                              echo $oin;
                                                            }
                                                }
                                                else
                                                {
                                                    $oin='00:00:00';
                                                    echo $oin;
                                                }
                                                ?>
										 </td>
										 <td>
										     <?php 
										      $ftch=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate = '$x' AND status='1'");
										      $row=mysqli_fetch_array($ftch);
										      $newDate = $row['pdate']; 
                                                if($loc_type == 'office')
                                                {
                                                  if($row['in_app_status'] == '1' || $row['in_app_status'] == '3' )
                                                   {
                                                    //echo $row['p_out_time'].'<br>';
                                                    $ftchotm = mysqli_query($con,"SELECT out_time FROM hr_timing WHERE office='$loc_id'");
                                                    $ftchotmrs = mysqli_fetch_object($ftchotm);
                                                    $mstrout=$ftchotmrs->out_time;
                                                    $mstrout2 =date('H:i:s',strtotime($mstrout));
                                                    //echo $mstrout2;
                                                    if($row['f_out_time'] != '0000-00-00 00:00:00' )
                                                   {
                                                     $fotm=$row['f_out_time'];
                                                     $oout=date('H:i:s',strtotime($fotm));
                                                     echo $oout;
                                                
                                                    } 
                                                    else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']==$mstrout2 )
                                                    {
                                                              $potm=$row['p_out_time'];
                                                                $oout=date('H:i:s',strtotime($potm));
                                                                echo $oout;
                                                    }
                                                    else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']<$mstrout2)
                                                      {
                                                        $chkodotm = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate'=DATE(outtime) AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                                                        $chkodotmrw = mysqli_num_rows($chkodotm);
                                                           if($chkodotmrw>0)
                                                              {
                                                               
                                                                $oout =$mstrout2;
                                                                echo $oout;
                                                            
                                                              }
                                                           else{
                                                                 
                                                                $potm=$row['p_out_time'];
                                                                $oout=date('H:i:s',strtotime($potm));
                                                                echo $oout;
                                                               }
                                                        
                                                        
                                                      }
                                                    else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']==$mstrout2)
                                                      {
                                                          
                                                        $potm=$row['p_out_time'];
                                                                $oout=date('H:i:s',strtotime($potm));
                                                                echo $oout;
                                                    }
                                                    else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']>$mstrout2)
                                                      {
                                                          
                                                        $potm=$row['p_out_time'];
                                                                $oout=date('H:i:s',strtotime($potm));
                                                                echo $oout;
                                                    }
                                                    else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']==$mstrout2 && $row['out_app_status'] == '3')
                                                      {
                                                         
                                                         $motm=$row['m_out_time'];
                                                             $oout=date('H:i:s',strtotime($motm));
                                                             echo $oout;
                                                     }
                                                    else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']<$mstrout2 && $row['out_app_status'] == '3')
                                                       {
                                                        
                                                         $chkodmout = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate' BETWEEN intime AND outtime AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                                                        $chkodmoutrw = mysqli_num_rows($chkodmout);
                                                         if($chkodmoutrw>0)
                                                         {
                                                                $oout =$mstrout2;
                                                                echo $oout;
                                                         }
                                                         else{
                                                             $motm=$row['m_out_time'];
                                                             $oout=date('H:i:s',strtotime($motm));
                                                             echo $oout;
                                                             }
                                                         //echo 'hi';
                                                
                                                        }
                                                    else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']>$mstrout2 && $row['out_app_status'] == '3')
                                                      {
                                                         
                                                             $motm=$row['m_out_time'];
                                                             $oout=date('H:i:s',strtotime($motm));
                                                             echo $oout;
                                                    }
                                                    else if($row['p_out_time'] == '00:00:00' && $row['m_out_time'] == '0000-00-00 00:00:00')
                                                       {
                                                         
                                                        $chkodotm = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate'=DATE(intime) AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                                                        $chkodotmrw = mysqli_num_rows($chkodotm);
                                                           if($chkodotmrw>0)
                                                              {
                                                                 $oout =$mstrout2;
                                                                echo $oout;
                                                            
                                                              }
                                                           else{
                                                                
                                                                $potm=$row['p_out_time'];
                                                                $oout=date('H:i:s',strtotime($potm));
                                                                echo $oout;
                                                               }
                                                       }
                                                    else {
                                                        $oout='00:00:00';
                                                       echo $oout;
                                                      }
                                                
                                                }
                                                  else
                                                   {
                                                    echo '00:00:00';
                                                   }
                                                }
                                                else
                                                {
                                                  echo '00:00:00';   
                                                }
                                                ?>
										 </td>
										 <td><?php echo $message = $array['desc'][$j];?>
										 <input type="hidden" name="message[]" value="<?php echo $array['desc'][$j];?>">
										 </td>
                                         <td>
                                             <?php
                                             
                                             $status = $array['status'][$j];
                                             $chkleaveapply = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$emp_id' AND ((x.from_date BETWEEN '$x' AND '$x') OR (x.to_date BETWEEN '$x' AND '$x')) AND x.unique_id=y.unique_id AND y.dated BETWEEN '$x' AND '$x' AND (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='0' AND y.cancel_status='0'");
                                             $chkodotmrw = mysqli_num_rows($chkleaveapply);
                                              
                                         
                                             $chkleaveapplyhalf = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$emp_id' AND x.from_date BETWEEN '$x' AND '$x' AND x.unique_id=y.unique_id AND y.dated BETWEEN '$x' AND '$x' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='0' AND (x.cncl_status='0' OR x.cncl_status='0')");
                                             $chkodotmrwh = mysqli_num_rows($chkleaveapplyhalf); 
                                                                                       
                                             if($chkodotmrwh == 0 && $chkodotmrw == 0 ){
                                            //  echo "NO"; 
                                                
                                             ?>
                                             <select class="form-control selectpicker" data-type="<?php echo $status ;?>" name="lvad[]" id="lvad<?php echo $date ?>" onchange="select_data()" disabled>
                                                 <option value="NO">NO</option>
                                              <option value="YES">YES</option>
                                            </select>
                                            <input type="hidden" name ="status_location[]" value="<?php echo $location_status; ?>">
                                            <?php }else{
                                                //  echo "YES";
                                                 ?>
                                                  <select class="form-control selectpicker" data-type="<?php echo $status ;?>" name="lvad[]" id="lvad<?php echo $date ?>" disabled>
                                              <option selected value="YES">YES</option>
                                            </select>
                                            <input type="hidden" name ="status_location[]" value="<?php echo "leave"; ?>">
                                                 <!--<input type="hidden" name="lvad[]" id="lvad<?php echo $i ?>" value="YES">-->
                                           <?php  }
                                             
                                                 ?>
                                                
                                           
                                         </td>
                                         <script>
                                          function count_data(){
                                          var count_yes = 0;
                                          var count_no = 0;
                                          $.each($(".option option:selected"), function(){
                                            if ( $(this).val() == 1) {
                                              ++count_yes;
                                            }else if($(this).val() == 2){
                                                ++count_no;
                                            }
                                          });
                                          document.getElementById('l_adjast').innerHTML = count_yes;
                                          document.getElementById('l_adjast_v').value = count_yes;
                                          document.getElementById('ab').innerHTML = count_no;
                                          document.getElementById('ab_v').value = count_no;
                                          var math= count_yes + count_no;
                                          document.getElementById("total_no_days").innerHTML = math;
                                          document.getElementById("total_no_days_v").value = math;
                                        }
                                         $(document).ready( function () {
                                              count_data();
                                            });
                                         function leve_adj(){
                                          var count_yes = 0;
                                          var count_no = 0;
                                          $.each($(".option option:selected"), function(){
                                            if ( $(this).val() == 1) {
                                              ++count_yes;
                                            }else if($(this).val() == 2){
                                                ++count_no;
                                            }
                                          });
                                          document.getElementById('l_adjast').innerHTML = count_yes;
                                          document.getElementById('ab').innerHTML = count_no;
                                          document.getElementById('l_adjast_v').value = count_yes;
                                          document.getElementById('ab_v').value = count_no;
                                          var math= count_yes + count_no;
                                          document.getElementById("total_no_days").innerHTML = math; 
                                          document.getElementById("total_no_days_v").value = math;
                                        }
                                        
                                        </script>
                                         <td>
                                         <input type="text" name="messagechild[]" id="remarkstable<?php echo $date ?>" class="form-control" disabled>
                                         <div class="col-md-12" id="errch_message_remrk" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="remrk_message"></strong>
                                        </div>
                                         </td>
                                         <?php }} ?>
                                         
                             </tr>
                        <?php 
                        
                       }  } ?>
                    
                       </tbody>
                    </table>
                   </div>
                </div>
                <?php }
     else{?>
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover order_teb" id="subhan_vali">
                       <thead>
                          <tr>
                                                <th>Select</th>
												<th>Date of Absents</th>
												<th>Type of Leave</th>
												<th>Manual/Auto</th>
												<th>Punch In</th>
												<th>Punch OUT</th>
												<th>Deduction Type</th>
                                                <th>Leave Adjustment</th>
                                                <th>Remarks</th> 
                        </tr>
                       </thead>
                       <tbody>
                           <tr>
                               <td colspan='30' style="color:red"><center><b>This Request Already Created.</b></center></td>
                           </tr>
                            </tbody>
                    </table>
                   </div>
                </div>
     <?php } }else{?>
     <center style="color:red"><b>This Month Attdance Not Approved</b></center>
     <?php } ?>
<?php
$month = $_POST['month'];
$year = $_POST['year'];
$empid = $_POST['empid'];
$f_date = date('Y-m-d', strtotime(date("$year-$month")." +1 month"));
$qry_leave_frwd = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' AND `per_month_1st_date` < '$f_date'  ORDER BY `id` DESC LIMIT 1");
$lvf = mysqli_fetch_object($qry_leave_frwd);
$cb = $lvf->monthly_cb;

?>
<script>
// let nocount = $("table td:contains('NO')").length;
// document.getElementById('wol').innerHTML = nocount;
// document.getElementById('wol_v').value = nocount;
    function select_data(e){
            let lfv = <?php echo $cb;?>;
                                             
                                            let nocount = 0; 
                                             let count = 0;
                                             let leave_county = 0;
                                             let leave_countn = 0;
                                             let checked_num =  $('.checkselect:checked');
                                            // console.log(checked_num);
                                             for(let i=0;i<checked_num.length;i++){
                                                let tdNodes = [];
                                                let tds = checked_num[i].parentNode.parentNode.childNodes;
                                                for(let j=0;j<tds.length;j++){
                                                if(tds[j].nodeName.toLowerCase() === 'td')
                                                tdNodes.push(tds[j])
                                                }
                                                let leave_value = tdNodes[7].childNodes[1].getAttribute('data-type');
                                                //console.log(leave_value);
                                            if(tdNodes[7].childNodes[1].value.toLowerCase()==='yes'){
                                            count++;
                                             if(leave_value == 'A')
                                            leave_county+= 1;
                                            else
                                            leave_county+= 0.5;
                                            }
                                            if(tdNodes[7].childNodes[1].value.toLowerCase()==='no'){
                                            nocount++;
                                             if(leave_value == 'A')
                                            leave_countn+= 1;
                                            else
                                            leave_countn+= 0.5;
                                            }
                                            }
                                            //console.log(count);
                                            if(leave_county > lfv){
                                                let ab = leave_county - lfv;
                                                let no = Math.abs(leave_county - nocount);
                                                let total = lfv + leave_countn;
                                                // let total = lfv + ab + no;
                                               document.getElementById('l_adjast').innerHTML = lfv; 
                                               document.getElementById('ab').innerHTML = ab;
                                               document.getElementById('total_no_days').innerHTML = total;
                                               document.getElementById('wol').innerHTML = leave_countn;
                                               
                                               document.getElementById('l_adjast_v').value = lfv; 
                                               document.getElementById('ab_v').value = ab;
                                               document.getElementById('total_no_days_v').value = total;
                                               document.getElementById('wol_v').value = leave_countn;
                                            }else{
                                                let ab = 0;
                                                let no = Math.abs(leave_county - nocount);
                                                let total = leave_county + leave_countn;
                                                document.getElementById('l_adjast').innerHTML = leave_county;
                                               document.getElementById('ab').innerHTML = ab;
                                               document.getElementById('total_no_days').innerHTML = total;
                                               document.getElementById('wol').innerHTML = leave_countn;
                                               
                                               document.getElementById('l_adjast_v').value = leave_county;
                                               document.getElementById('ab_v').value = ab;
                                               document.getElementById('total_no_days_v').value = total;
                                               document.getElementById('wol_v').value = leave_countn;
                                            }
    
    
}

  function calculationall(){
                                             let lfv = <?php echo $cb;?>;
                                             let counth = 0;
                                             let nocounth = 0;
                                             let nocount = 0;
                                             let count = 0;
                                             let leave_county = 0;
                                             let leave_countn = 0;
                                             
                                             let checked_num =  document.querySelectorAll(".checkselect");
                                                 for(let i=0;i<checked_num.length;i++){
                                                let tdNodes = [];
                                                let tds = checked_num[i].parentNode.parentNode.childNodes;
                                                for(let j=0;j<tds.length;j++){
                                                if(tds[j].nodeName.toLowerCase() === 'td')
                                                tdNodes.push(tds[j])
                                                }
                                                let leave_value = tdNodes[0].childNodes[1].getAttribute('data-type');
                                            if(tdNodes[7].childNodes[1].value.toLowerCase()==='yes'){
                                            count++;
                                            if(leave_value == 'A')
                                            leave_county+= 1;
                                            else
                                            leave_county+= 0.5;
                                            }
                                            if(tdNodes[7].childNodes[1].value.toLowerCase()==='no'){
                                            nocount++;
                                            
                                            if(leave_value == 'A')
                                            leave_countn+= 1;
                                            else
                                            leave_countn+= 0.5;
                                            }
                                            }
                                            if(leave_county > lfv){
                                                let totaly = leave_county;
                                                let totaln = leave_countn;
                                                let ab = totaly - lfv;
                                                // let total = lfv + ab + nocount;
                                                let total = lfv + leave_countn;
                                               document.getElementById('l_adjast').innerHTML = lfv; 
                                               document.getElementById('ab').innerHTML = ab;
                                               document.getElementById('total_no_days').innerHTML = total;
                                               document.getElementById('wol').innerHTML = totaln;
                                               
                                               document.getElementById('l_adjast_v').value = lfv; 
                                               document.getElementById('ab_v').value = ab;
                                               document.getElementById('total_no_days_v').value = total;
                                               document.getElementById('wol_v').value = totaln;
                                            }else{
                                                let totaly = leave_county;
                                                let totaln = leave_countn;
                                                let ab = 0;
                                                let total = leave_county + leave_countn;
                                                document.getElementById('l_adjast').innerHTML = totaly;
                                               document.getElementById('ab').innerHTML = ab;
                                               document.getElementById('total_no_days').innerHTML = total;
                                               document.getElementById('wol').innerHTML = totaln;
                                               
                                               document.getElementById('l_adjast_v').value = totaly;
                                               document.getElementById('ab_v').value = ab;
                                               document.getElementById('total_no_days_v').value = total;
                                               document.getElementById('wol_v').value = totaln;
                                            }
                                            
             
//              let nocount = $("table td:contains('NO')").length;
//              let yescount = $("table td:contains('YES')").length;
//                           const mainCheckbox = document.getElementById('checkbox-all');
//                             const tableBody = document.getElementById('table-body');
//                             mainCheckbox.addEventListener('change', function() {
//                               if (this.checked === true){
//               if(yescount > lfv){
//                                                 let ab = yescount - lfv;
//                                                 // let total = lfv + ab + nocount;
//                                                 let total = lfv + nocount;
//                                               document.getElementById('l_adjast').innerHTML = lfv; 
//                                               document.getElementById('ab').innerHTML = ab;
//                                               document.getElementById('total_no_days').innerHTML = total;
                                               
//                                               document.getElementById('l_adjast_v').value = lfv; 
//                                               document.getElementById('ab_v').value = ab;
//                                               document.getElementById('total_no_days_v').value = total;
//                                             }else{
//                                                 let ab = 0;
//                                                 let total = yescount + nocount;
//                                                 document.getElementById('l_adjast').innerHTML = yescount;
//                                               document.getElementById('ab').innerHTML = ab;
//                                               document.getElementById('total_no_days').innerHTML = total;
                                               
//                                               document.getElementById('l_adjast_v').value = yescount;
//                                               document.getElementById('ab_v').value = ab;
//                                               document.getElementById('total_no_days_v').value = total;
//                                             }
//                               }else{
//                                               document.getElementById('l_adjast').innerHTML = 0;
//                                               document.getElementById('ab').innerHTML = 0;
//                                               document.getElementById('total_no_days').innerHTML = 0;
                                               
//                                               document.getElementById('l_adjast_v').value = 0;
//                                               document.getElementById('ab_v').value = 0;
//                                               document.getElementById('total_no_days_v').value = 0; 
//                               }
             
//   });
  }
 function calculation(e){
                                             let lfv = <?php echo $cb;?>;
                                             let counth = 0;
                                             let nocounth = 0;
                                             let nocount = 0;
                                             let count = 0;
                                             let leave_county = 0;
                                             let leave_countn = 0;
                                             let checked_num =  $('input[type="checkbox"]:checked');
                                             for(let i=0;i<checked_num.length;i++){
                                                let tdNodes = [];
                                                let tds = checked_num[i].parentNode.parentNode.childNodes;
                                                for(let j=0;j<tds.length;j++){
                                                if(tds[j].nodeName.toLowerCase() === 'td')
                                                tdNodes.push(tds[j])
                                                }
                                                let leave_value = tdNodes[0].childNodes[1].getAttribute('data-type');
                                            if(tdNodes[7].childNodes[1].value.toLowerCase()==='yes'){
                                            count++;
                                            if(leave_value == 'A')
                                            leave_county+= 1;
                                            else
                                            leave_county+= 0.5;
                                            }
                                            if(tdNodes[7].childNodes[1].value.toLowerCase()==='no'){
                                            nocount++;
                                            
                                            if(leave_value == 'A')
                                            leave_countn+= 1;
                                            else
                                            leave_countn+= 0.5;
                                            }
                                            }
                                            if(leave_county > lfv){
                                                let totaly = leave_county;
                                                let totaln = leave_countn;
                                                let ab = totaly - lfv;
                                                // let total = lfv + ab + nocount;
                                                let total = lfv + leave_countn;
                                               document.getElementById('l_adjast').innerHTML = lfv; 
                                               document.getElementById('ab').innerHTML = ab;
                                               document.getElementById('total_no_days').innerHTML = total;
                                               document.getElementById('wol').innerHTML = totaln;
                                               
                                               document.getElementById('l_adjast_v').value = lfv; 
                                               document.getElementById('ab_v').value = ab;
                                               document.getElementById('total_no_days_v').value = total;
                                               document.getElementById('wol_v').value = totaln;
                                            }else{
                                                let totaly = leave_county;
                                                let totaln = leave_countn;
                                                let ab = 0;
                                                let total = leave_county + leave_countn;
                                                document.getElementById('l_adjast').innerHTML = totaly;
                                               document.getElementById('ab').innerHTML = ab;
                                               document.getElementById('total_no_days').innerHTML = total;
                                               document.getElementById('wol').innerHTML = totaln;
                                               
                                               document.getElementById('l_adjast_v').value = totaly;
                                               document.getElementById('ab_v').value = ab;
                                               document.getElementById('total_no_days_v').value = total;
                                               document.getElementById('wol_v').value = totaln;
                                            }
                                        }
</script>