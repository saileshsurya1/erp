<?php require_once('../../auth.php');?>
<?php require_once('../../config.php');?>
<?php require_once('function.php'); ?>

<?php
    if(isset($_POST['edit_id'])){
        $edit_id = $_POST['edit_id'];
    }
    if(isset($_POST['uniq'])){
        $uniq = $_POST['uniq'];
    }
    if(isset($_POST['req_no']))
    {
   	 $req_no = $_POST['req_no'];
   	 //echo $req_no;
   	 $sesid = $_SESSION['ERP_SESS_ID'];
?>

      <div class="table-responsive">
         <table class="table table-striped table-bordered table-hover w-100"  id="tblid">
            <thead class="bg-dark"> 
               <tr> 
                  <!-- <th>SL.NO.</th> -->
                  <th>DATE</th>
                  <th>FULL DAY</th>
                  <th>1ST HALF</th>
                  <th>2ND HALF<?php echo $uniq;
                               ?></th>
               </tr> 
            </thead> 
            <tbody>                       	
       		   <?php
                   if(isset($_POST['edit_id'])){

                        $sql_check_emp = mysqli_query($con,"SELECT y.* FROM hr_leave_cancel x,hr_chk_lv_cancel y WHERE x.unique_id=y.unique_id AND x.created_by='$sesid' AND x.lv_app_req='$req_no' GROUP BY y.dated");

                   }else{
                     $sql_check_emp = mysqli_query($con,"SELECT y.* FROM hr_leave_cancel x,hr_chk_lv_cancel y WHERE x.unique_id=y.unique_id AND x.created_by='$sesid' AND x.lv_app_req='$req_no' GROUP BY y.dated");
                     }
                
                    if(mysqli_num_rows($sql_check_emp) > 0 ){
                       $emp = array();
                       while ($fetch_emp = mysqli_fetch_object($sql_check_emp)) {
                           $dated = $fetch_emp->dated;
                           $emp[] = $dated;
                       }
                    }else{
                       $emp[] = 0;
                    }


             		$i = 1;
             		$sql = mysqli_query($con,"SELECT x.created_by,x.first_approve_status,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.created_by='$sesid' AND first_approve_status !='6' AND x.req_no='$req_no' GROUP BY y.dated");
       		
               		while($fetch = mysqli_fetch_object($sql)){
                         // Fetch last date of last attendance processed month.........                                                
                       $result = dynamicAccess($con);
                       $ftchatdmonth = mysqli_query($con,"SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE l_id='$result[6]' AND (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");
                       $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
                       $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);

                       if($ftchatdmonthrw>0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )
                        {
                       $month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;
                       //echo $month;
                       $date = new DateTime($month);
                       $date->modify('last day of this month');
                       $ldt1 = $date->format('Y-m-d');
                       $ldt = $ldt1;
                         }
                       else{
                       $ldt = '2020-12-31';
                           }
                           if($fetch->dated<=$ldt){
                               $actn = 'disabled';
                           }
                           else{
                               $actn = '';
                           }
                           // Fetch last date of last attendance processed month.........                  
         		?>
            		<tr>
               		<td>
                    <?php
                      if(in_array($fetch->dated,$emp)){
                        $a1 = 'check_emp';

                        }else{ $a1 = 'nor';}
                        
                      if($a1 != 'check_emp'){ 
                    ?>
                        <input type="checkbox" name="check[]" value="<?php echo $fetch->dated;?>"<?php if($fetch->first_approve_status !='1'){ echo"required"; }?> <?php echo $actn; ?>>
                        <?php $dt = $fetch->dated;
                        echo $dt;
                      }else{
                          if(isset($_POST['edit_id'])){
                             // AND $fetch->unique_id == $uniq
                            $sql_checkbox = mysqli_query($con, "SELECT * FROM `hr_chk_lv_cancel` WHERE dated='$fetch->dated' AND unique_id='$uniq' AND cl_lv_app_req='$req_no'");
                            $rowCheck = mysqli_num_rows($sql_checkbox);
                            if ($rowCheck>0) {
                        ?>
                          <input type="checkbox" name="check[]" value="<?php echo $fetch->dated;?>" checked>
                        <?php
                            } else {
                        ?>
                            <input type="checkbox" name="check[]" value="<?php echo $fetch->dated;?>" disabled>
                        <?php
                            }
                          ?>
                            
                        <?php } else { ?>
                         <input type="checkbox" name="check[]" value="<?php echo $fetch->dated;?>" disabled>
                      <?php
                            } 
                        echo $fetch->dated;
                          }
                      ?>
                          
                  </td>             
               		<td>
                        <?php if($a1 != 'check_emp' || isset($edit_id)){ ?>
                        <input type="checkbox" name="check_full" class="check_full" id="full<?php echo $i;?>"<?php if($fetch->fullday !=''){ echo"checked";}?> disabled>
                        <?php if($fetch->fullday !=''){ $full = $fetch->fullday;}else{$full = '';}?>
                         <input type="hidden" name="check_full<?php echo $fetch->dated?>" class="check_full" id="full<?php echo $i;?>" value="<?php echo $full;?>">
                        <?php }else{ ?>
                            <b style='color:red;'>You Already Applied For Cancellation</b>
                        <?php } ?>
                     </td>
               		<td> 
                        <?php if($a1 != 'check_emp' || isset($edit_id)){ ?>
                           <input type="checkbox" name="check_1st" class="check_1st" id="1st<?php echo $i;?>" value="1st_half" <?php if($fetch->first_half !=''){ echo"checked"; }?> disabled>
                            <?php if($fetch->first_half !=''){ $first = $fetch->first_half;}else{$first = '';}?>
                            <input type="hidden" name="check_1st<?php echo $fetch->dated?>" class="check_1st" id="1st<?php echo $i;?>" value="<?php echo $first;?>">
                        <?php }else{ ?>
                            <b style='color:red;'>You Already Applied For Cancellation</b>
                        <?php } ?>
                     </td>
               		<td>
                        <?php if($a1 != 'check_emp' || isset($edit_id)){ ?>
                        <input type="checkbox" name="check_2nd" class="check_2nd" id="2nd<?php echo $i;?>" value="2nd_half" <?php if($fetch->second_half !=''){ echo"checked"; }?> disabled>
                        <?php if($fetch->second_half !=''){ $second = $fetch->second_half;}else{$second = '';}?>
                        <input type="hidden" name="check_2nd<?php echo $fetch->dated?>" class="check_2nd" id="2nd<?php echo $i;?>" value="<?php echo $second;?>">
                        <?php }else { ?>
                            <b style='color:red;'>You Already Applied For Cancellation</b>
                        <?php } ?>
                        </td>
               		</tr>
                           		
            	<?php $i++;} ?>
                        	
            </tbody>
         </table>
      </div>
            


<?php } ?>