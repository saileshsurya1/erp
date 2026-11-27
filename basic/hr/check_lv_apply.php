<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('function.php'); ?>
<?php
if(isset($_POST['frmdate']) || isset($_POST['todate']))
{
	$frmdate = $_POST['frmdate'];
	$todate = $_POST['todate'];
	$loc_type = $_POST['loc_type'];
	//echo $todate;
 $sesid =$_SESSION['ERP_SESS_ID'];
 if(isset($_POST['edit_id'])){
    $edit_id = $_POST['edit_id'];
 }
?>

<!-- <script>
    var fulla= 0;
</script>
  		 -->					

                           <div class="col-lg-12" style="padding-top: 20px;">
                          <div class="table-responsive">
                                    <table class="table table-striped"  id="tblid">
                                        <thead> 
                      <tr> 
                        <!-- <th>SL.NO.</th> -->
                        <th>DATE</th>
                        <th>FULL DAY</th>
                        <th>1ST HALF</th>
                        <th>2ND HALF</th>
                      </tr> 
                    </thead> 
                        <tbody>
                        	<?php
                        	$Date1 = $frmdate; 
                          $Date2 = $todate; 
                            
                          // Declare an empty array 
                          $array = array(); 
                            
                          // Use strtotime function 
                          $Variable1 = strtotime($Date1); 
                          $Variable2 = strtotime($Date2); 
                            
                          // Use for loop to store dates into array 
                          // 86400 sec = 24 hrs = 60*60*24 = 1 day 
                          for($currentDate = $Variable1; $currentDate <= $Variable2;  	
                                                          $currentDate += (86400)) { 
                                                                
                          $Store = date('Y-m-d', $currentDate); 
                          $array[] = $Store; 

                          } 
				$startDate = new DateTime($frmdate);
				$endDate = new DateTime($todate);

				$sundays = array();

				while ($startDate <= $endDate) {
				    if ($startDate->format('w') == 0) {
				        $sundays[] = $startDate->format('Y-m-d');
				    }
				    
				    $startDate->modify('+1 day');
				}

				
				$result= array_intersect($sundays,$array);
				//var_dump($result);
				//echo $sundays[3];

			$sql_common = mysqli_query($con,"SELECT y.dated,y.program FROM hr_holidays x,hr_common_holidays y WHERE x.unique_id = y.unique_id AND x.office='$loc_type' GROUP BY dated");

			if(mysqli_num_rows($sql_common) > 0 ){
				$cmn = array();
				
				while($fetch_common = mysqli_fetch_object($sql_common)){

					$date =  $fetch_common->dated;
					$cmn[] = $date;
					
				}
					//print_r($cmn);
			}

		$sql_addtional = mysqli_query($con,"SELECT dated FROM hr_addional_holidays x,hr_holidays y WHERE y.id = x.holiday_id AND y.office='$loc_type'  GROUP BY dated");

			if(mysqli_num_rows($sql_addtional) > 0 ){
				$ntf=1;
				$addtional = array();
				
				while($fetch_addtional = mysqli_fetch_object($sql_addtional)){

					$dated =  $fetch_addtional->dated;
					$addtional[] = $dated;
					
				}
					//print_r($cmn);
			}else{
				$addtional[] = 0;
			}
                if(isset($edit_id)){
                      $sql_check_emp = mysqli_query($con,"SELECT x.created_by,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.created_by='$sesid' AND x.id='$edit_id' AND x.first_approve_status !='2' AND y.cancel_status !='1' GROUP BY y.dated");
                       //echo "SELECT x.created_by,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.created_by='$sesid'";
                  }else{
            $sql_check_emp = mysqli_query($con,"SELECT x.created_by,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.created_by='$sesid' AND first_approve_status !='2' AND y.cancel_status !='1' GROUP BY y.dated");
               //echo "SELECT x.created_by,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.created_by='$sesid' AND first_approve_status !='2' GROUP BY y.dated";
        }
            if(mysqli_num_rows($sql_check_emp) > 0 ){
               
                $emp = array();
                
                while($fetch_check_emp = mysqli_fetch_object($sql_check_emp)){

                    $dated =  $fetch_check_emp->dated;
                    $emp[] = $dated;
                    
                }
                    //print_r($emp);
            }else{
                $emp[] = 0;
            }

           
						
				$i = 1;

$sql_chk = mysqli_query($con,"SELECT loc_type FROM hr_location WHERE id = '$loc_type'");
//echo "SELECT loc_type FROM hr_location WHERE id = '$office'";
$fetch_chk  = mysqli_fetch_object($sql_chk);
                          if(isset($edit_id)){
                            $array = $emp;
                          }
                          foreach($array as $key => $value){ 
                          	
                          	?>
                        	
                        	<tr> 
                        		<?php if($fetch_chk->loc_type == "office"){ ?>
                        		<td><?php 
                        		if(in_array($value,$result)){
                        			//print_r($array[$key]);
                        			//echo $value;
                        			echo "<span style='color:red;'  data-toggle='tooltip' data-placement='top' title='Sunday' class='tool'><b>$value</b></span>";
                        			$a1  = 'Sun';
                        			?>
                        			<input type="hidden" name="spn" value="<?php echo $value;?>" id="spn<?php echo $i;?>">
                        		       <?php }
                                elseif (in_array($value,$cmn)) {
                                        $yr = date('Y', strtotime($value));
                                       $resultrs = dynamicAccess($con);
                      
                                    $daynm = mysqli_query($con,"SELECT y.program FROM hr_holidays x, hr_common_holidays y WHERE x.unique_id=y.unique_id AND x.year='$yr' AND x.office='$resultrs[6]' AND y.dated='$value' ");
                                    //echo "SELECT y.program FROM hr_holidays x, hr_common_holidays y WHERE x.unique_id=y.unique_id AND x.year='$yr' AND x.office='$result[7]' AND y.dated='$value' ";
                                    $daynmrs = mysqli_fetch_object($daynm);
                                    $dynm = $daynmrs->program;
                        			echo "<span style='color:green;'  data-toggle='tooltip' data-placement='top' title='$dynm' class='tool'><b>$value</b></span>";
                        			$a1  = 'comhol';
                        		}
                                elseif (in_array($value,$addtional)) {
                                     $yrr = date('Y', strtotime($value));
                                      
                      
                                    $addhlnm = mysqli_query($con,"SELECT program FROM hr_addional_holidays  WHERE dated='$value' ");
                                    //echo "SELECT y.program FROM hr_holidays x, hr_common_holidays y WHERE x.unique_id=y.unique_id AND x.year='$yr' AND x.office='$result[7]' AND y.dated='$value' ";
                                    $addhlnmrs = mysqli_fetch_object($addhlnm);
                                    $dynm2 = $addhlnmrs->program;
                        			echo "<span style='color:orange;'  data-toggle='tooltip' data-placement='top' title='$dynm2' class='tool'><b>$value</b></span>";
                        			$a1  = 'addt';
                        		}
                                elseif(in_array($value,$emp)){
                                 echo "<span style='color:#C311D0;'  data-toggle='tooltip' data-placement='top' title='You Applied' class='tool'><b>$value</b></span>";
                                 $a1  = 'check_emp';
                                }
                                // elseif(in_array($value,$emp_cancel)){
                                //  echo "<span style='color:#C311D0;'  data-toggle='tooltip' data-placement='top' title='You Applied' class='tool'><b>$value</b></span>";
                                //  $a1  = 'check_cancel';
                                // }

                        		else{ echo $value;$a1 = 'nor';?>

                        			<input type="hidden" name="ssd" value="<?php echo $value;?>" id="ssd<?php echo $i;?>">
                        			
                        	<?php
                        		}
                        		?>
                        		</td>
                        	<?php }if($fetch_chk->loc_type == "project"){?>
                        		<td>

                              <?php 
                                if(in_array($value,$result)){
                        			//print_r($array[$key]);
                        			//echo $value;
                        			echo "<span style='color:red;'  data-toggle='tooltip' data-placement='top' title='Sunday' class='tool'><b>$value</b></span>";
                        			$a1  = 'Sun';
                        			?>
                        			<input type="hidden" name="spn" value="<?php echo $value;?>" id="spn<?php echo $i;?>">
                        		       <?php }
                              else if(in_array($value,$emp)){
                                 echo "<span style='color:#C311D0;'  data-toggle='tooltip' data-placement='top' title='You Applied' class='tool'><b>$value</b></span>";
                                 $a1  = 'pro';
                                }else{
                                  echo $value;$a1 = 'nor';
                                } ?>
                        			<input type="hidden" name="ssd" value="<?php echo $value;?>" id="ssd<?php echo $i;?>">
                        		</td>
                        	<?php } ?>
                          <?php 
                          if(isset($edit_id)){
                                $t1 = mysqli_query($con,"SELECT x.created_by,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.created_by='$sesid' AND y.dated = '$value' AND x.id='$edit_id' GROUP BY y.dated");
                                //echo "<br><br><br>SELECT x.created_by,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.created_by='$sesid' AND y.dated = '$value' AND x.id='$edit_id' GROUP BY y.dated";
                                if(mysqli_num_rows($t1) > 0){
                                $f1 = mysqli_fetch_object($t1);

                                if(isset($f1->dated)){$ddt = $f1->dated;}else{ $ddt = '';}
                                if(isset($f1->fullday)){$full = $f1->fullday;}else{ $full = '';}
                                if(isset($f1->first_half)){$fsthf = $f1->first_half;}else{ $fsthf = '';}
                                if(isset($f1->second_half)){$scndhf = $f1->second_half;}else{ $scndhf = '';}
                                }
                            }
                            ?> 
                        		<td>
                                    <?php if($a1 != 'check_emp' && $a1 != 'pro'){?>
                                    <input type="checkbox" name="check_full[]" class="check_full<?php echo $a1; ?>" id="full<?php echo $i;?>" value="fullday#<?php echo $value;?>">
                                <?php }elseif (isset($edit_id)) {?>
                                   <input type="checkbox" name="check_full[]" class="check_full<?php echo $a1; ?>" id="full<?php echo $i;?>" value="fullday#<?php echo $value;?>" <?php if(isset($full) && $full != ''){ echo "checked";}?>>
                                <?php }
                                else{ echo "<b style='color:red;'>You Already Applied</b>";}?>
                                </td>
                        		<td><?php if($a1 != 'check_emp' && $a1 != 'pro'){?>
                                    <input type="checkbox" name="check_1st[]" class="check_1st<?php echo $a1; ?>" id="1st<?php echo $i;?>" value="1st_half#<?php echo $value;?>">
                                 <?php }elseif (isset($edit_id)) {?>
                                   <input type="checkbox" name="check_1st[]" class="check_1st<?php echo $a1; ?>" id="1st<?php echo $i;?>" value="1st_half#<?php echo $value;?>" <?php if(isset($fsthf) && $fsthf != ''){ echo "checked";}?>>
                                <?php }

                                 else{ echo "<b style='color:red;'>You Already Applied</b>";}?></td>
                        		<td> <?php if($a1 != 'check_emp' && $a1 != 'pro'){?>
                                    <input type="checkbox" name="check_2nd[]" class="check_2nd<?php echo $a1; ?>" id="2nd<?php echo $i;?>" value="2nd_half#<?php echo $value;?>">
                                <?php }elseif (isset($edit_id)) {?>
                                   <input type="checkbox" name="check_2nd[]" class="check_2nd<?php echo $a1; ?>" id="2nd<?php echo $i;?>" value="2nd_half#<?php echo $value;?>" <?php if(isset($scndhf) && $scndhf != ''){ echo "checked";}?>>
                                <?php }
                                else{ echo "<b style='color:red;'>You Already Applied</b>";}?></td>
                               
                        		<script>
                        			$(document).ready(function(){
                        			
  										$('.tool').tooltip() // used

                        				$('.check_fullSun').hide();
                        				$('.check_1stSun').hide();
                        				$('.check_2ndSun').hide();
                        				$('.check_fullcomhol').hide();
                        				$('.check_1stcomhol').hide();
                        				$('.check_2ndcomhol').hide();
                        				$('.check_fulladdt').hide();
                        				$('.check_1staddt').hide();
                        				$('.check_2ndaddt').hide();

                        				$("#full<?php echo $i;?>").click(function(){
                        					$("#1st<?php echo $i;?>").prop('checked',false);
                        					$("#2nd<?php echo $i;?>").prop('checked',false);

                        					
                        				});
                        				
                        				$("#1st<?php echo $i;?>").click(function(){
                        					$("#full<?php echo $i;?>").prop('checked',false);
                        					$("#2nd<?php echo $i;?>").prop('checked',false);
                        				});

                        				$("#2nd<?php echo $i;?>").click(function(){
                        					$("#1st<?php echo $i;?>").prop('checked',false);
                        					$("#full<?php echo $i;?>").prop('checked',false);

                        				});
                                         
                        				//count full day
                        				 $('.check_full<?php echo $a1;?>').change(function(){
                        				 	var a = $('.check_full<?php echo $a1;?>').filter(":checked").length;
                        				 	 $('#full_day').val(a);
                        				 	 var b = $('.check_1st<?php echo $a1;?>').filter(":checked").length;
                        				 	 
                        				 	 var c = $('.check_2nd<?php echo $a1;?>').filter(":checked").length;
                        				 	var  z = b + c;
                        				 	 $('#half_day').val(z);
                        				 	 var apply = a + z * 0.5;
                        				 	 $('#lv_apply').val(apply);

                        				 });
                        				
                        				$('.check_1st<?php echo $a1;?>').change(function(){
                        				 	var b = $('.check_1st<?php echo $a1;?>').filter(":checked").length;
                        				 	var c = $('.check_2nd<?php echo $a1;?>').filter(":checked").length;
                        				 	var  z = b + c;
                        				 	 $('#half_day').val(z);
                        				 	 var a = $('.check_full<?php echo $a1;?>').filter(":checked").length;
                        				 	 $('#full_day').val(a);
                        				 	  var apply = a + z * 0.5;
                        				 	   $('#lv_apply').val(apply);

                        				 });

                        				$('.check_2nd<?php echo $a1;?>').change(function(){
                        				 	var b = $('.check_1st<?php echo $a1;?>').filter(":checked").length;
                        				 	var c = $('.check_2nd<?php echo $a1;?>').filter(":checked").length;
                        				 	var  z = b + c;
                        				 	 $('#half_day').val(z);
                        				 	 var a = $('.check_full<?php echo $a1;?>').filter(":checked").length;
                        				 	 $('#full_day').val(a);
                        				 	 var apply  =  a + z * 0.5;
                        				 	 $('#lv_apply').val(apply);
                        				 });
                        				
                        			});
                        		</script>
                        		

                        	</tr>
                        	<?php  $i++;} ?>
                        		
                                <?php

    $sql_off = mysqli_query($con,"SELECT loc_type FROM hr_location WHERE id = '$loc_type'");
   
    $fetch_off  = mysqli_fetch_object($sql_off);
                                ?>
                                 <?php if(isset($edit_id) && $fetch_off->loc_type == "office"){?>
                                <script>
                                    $(document).ready(function(){
                                        // edit autofecth for offfice
                                        var a = $('.check_fullcheck_emp').filter(":checked").length;
                                        
                                        //alert(fulla);
                                             $('#full_day').val(a);
                                             var b = $('.check_1stcheck_emp').filter(":checked").length;
                                             
                                             var c = $('.check_2ndcheck_emp').filter(":checked").length;
                                            var  z = b + c;
                                             $('#half_day').val(z);
                                             var apply = a + z * 0.5;
                                             $('#lv_apply').val(apply);

                                              $('.check_fullcheck_emp').change(function(){
                                            var a = $('.check_fullcheck_emp').filter(":checked").length;
                                             $('#full_day').val(a);
                                             var b = $('.check_1stcheck_emp').filter(":checked").length;
                                             
                                             var c = $('.check_2ndcheck_emp').filter(":checked").length;
                                            var  z = b + c;
                                             $('#half_day').val(z);
                                             var apply = a + z * 0.5;
                                             $('#lv_apply').val(apply);

                                         });
                                        
                                        $('.check_1stcheck_emp').change(function(){
                                            var b = $('.check_1stcheck_emp').filter(":checked").length;
                                            var c = $('.check_2ndcheck_emp').filter(":checked").length;
                                            var  z = b + c;
                                             $('#half_day').val(z);
                                             var a = $('.check_fullcheck_emp').filter(":checked").length;
                                             $('#full_day').val(a);
                                              var apply = a + z * 0.5;
                                               $('#lv_apply').val(apply);

                                         });

                                        $('.check_2ndcheck_emp').change(function(){
                                            var b = $('.check_1stcheck_emp').filter(":checked").length;
                                            var c = $('.check_2ndcheck_emp').filter(":checked").length;
                                            var  z = b + c;
                                             $('#half_day').val(z);
                                             var a = $('.check_fullcheck_emp').filter(":checked").length;
                                             $('#full_day').val(a);
                                             var apply  =  a + z * 0.5;
                                             $('#lv_apply').val(apply);
                                         });
                                       

                                        });
                                </script>
                            <?php }elseif(isset($edit_id) && $fetch_off->loc_type == "project"){?>
                          <script>
                                     // edit autofecth for project
                                                var a = $('.check_fullpro').filter(":checked").length;
                                        
                                  
                                             $('#full_day').val(a);
                                             var b = $('.check_1stpro').filter(":checked").length;
                                             
                                             var c = $('.check_2ndpro').filter(":checked").length;
                                            var  z = b + c;
                                             $('#half_day').val(z);
                                             var apply = a + z * 0.5;
                                             $('#lv_apply').val(apply);

                                              $('.check_fullpro').change(function(){
                                            var a = $('.check_fullpro').filter(":checked").length;
                                             $('#full_day').val(a);
                                             var b = $('.check_1stpro').filter(":checked").length;
                                             
                                             var c = $('.check_2ndpro').filter(":checked").length;
                                            var  z = b + c;
                                             $('#half_day').val(z);
                                             var apply = a + z * 0.5;
                                             $('#lv_apply').val(apply);

                                         });
                                        
                                        $('.check_1stpro').change(function(){
                                            var b = $('.check_1stpro').filter(":checked").length;
                                            var c = $('.check_2ndpro').filter(":checked").length;
                                            var  z = b + c;
                                             $('#half_day').val(z);
                                             var a = $('.check_fullpro').filter(":checked").length;
                                             $('#full_day').val(a);
                                              var apply = a + z * 0.5;
                                               $('#lv_apply').val(apply);

                                         });

                                        $('.check_2ndpro').change(function(){
                                            var b = $('.check_1stpro').filter(":checked").length;
                                            var c = $('.check_2ndpro').filter(":checked").length;
                                            var  z = b + c;
                                             $('#half_day').val(z);
                                             var a = $('.check_fullpro').filter(":checked").length;
                                             $('#full_day').val(a);
                                             var apply  =  a + z * 0.5;
                                             $('#lv_apply').val(apply);
                                         });
                                </script>                               
                            <?php } ?>
                        	
                        </tbody>
                    </table>
                	</div>
            		</div>

                         
                          
<?php } ?>
