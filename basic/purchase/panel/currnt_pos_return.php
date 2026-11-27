<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php $dte  = date('Y-m-d'); 
$ide = $_POST['unqId'];
$result = mysqli_query($con,"SELECT * FROM `prj_dispatch` WHERE `unique_id` = '$ide' AND `status`='1'");
$fetchp = mysqli_fetch_object($result);
   $result1 = mysqli_query($con,"SELECT `ref_id`, `emp_name` FROM `hr_employee_service_register` WHERE `department_id` IN ('10','6') AND (`addnl_lst_wrking_dt`>'$dte' OR `addnl_lst_wrking_dt` = '0000-00-00' OR `addnl_lst_wrking_dt`!='$dte')");
   
       while($prfq=mysqli_fetch_object($result1)){
   
           if($prfq->ref_id==0) {
   
               $emp_id = $prfq->emp_name;                          
   
           } else {
   
               $query6 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status`='1' AND `mstr_ref_id` = '$prfq->ref_id'");

               if(mysqli_num_rows( $query6)>0){
   
              $exp6 = mysqli_fetch_object($query6);


   
               $emp_id = $exp6->id;
            }
   
           } 
           $pr_no_ref[] = $emp_id;
      }       
   
           $pr_no_ref[] = "769";?>
 <table  class="table table-striped table-bordered">   
 <?php          if (in_array($_SESSION['ERP_SESS_ID'], $pr_no_ref))  {?>
<tr>
   <td colspan='5'>
      <?php if($fetchp->arrvl_flag == '0') {?>
      <form name="update" method="post">
         <input type="hidden" name="dispatch_id" value="<?php echo $fetchp->unique_id; ?>"> 
         <div class="col-lg-12">
            <div class="col-lg-4">
               <div class="form-group">
                  <label for="currnt_pos_date">Date</label>
                  <div class='input-group date' id='datetimepicker'>
                     <input type="text" name="currnt_pos_date"  id="currnt_pos_date" autocomplete="off" value= "" required="" class="form-control currnt_pos_date"  placeholder="DD-MM-YYYY">
                     <span class="input-group-addon">
                     <span class="glyphicon glyphicon-calendar"></span>
                     </span>
                  </div>
               </div>
            </div>
            <div class="col-lg-4">
               <div class="form-group">
                  <label for="currnt_postion">Current Position</label>
                  <input type="text" name="currnt_postion"  id="currnt_postion" autocomplete="off" value= "" required="" class="form-control"  placeholder="Current Position">
               </div>
            </div>
            <div class="col-lg-4">
               <div class="form-group">
                  <label for="resp_person">Responsible Person</label>
                  <select name="rspnb_prsn_id"  id="rspnb_prsn_id"  required="" class="form-control">
                     <option>Select Person</option>
                     <?php  $result1 = mysqli_query($con,"SELECT `godown_incharge`,`godown_mngr`,`godown_keeper` FROM `prj_inventory`  WHERE `id`= '$fetchp->godwn_id'");
                        $fetch=mysqli_fetch_object($result1); 
                            $inc = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id = $fetch->godown_incharge ");
                            $finc = mysqli_fetch_object($inc);
                        ?>
                     <option value="<?php echo $fetch->godown_incharge;?>"><?php echo $finc->fullname;?></option>
                     <?php
                        $inc1 = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id = $fetch->godown_mngr ");
                        $finc1 = mysqli_fetch_object($inc1);
                        
                        ?>
                     <option value="<?php echo $fetch->godown_mngr;?>"><?php echo $finc1->fullname;?></option>
                     <?php
                        $inc2 = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id = $fetch->godown_keeper ");
                        $finc2 = mysqli_fetch_object($inc2);
                        
                        ?>
                     <option value="<?php echo $fetch->godown_keeper;?>"><?php  echo $finc2->fullname;?></option>
                  </select>
               </div>
            </div>
         </div>
         <input type="submit" name="sbmtdisptch" id="sbmtdisptch" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
         <input type="submit" name="arrivedisptch" id="arrivedisptch" value="Dispatch Reached" class="btn btn-info mr-2" style="margin-top:5px;float: right;">
      </form>
      <?php } ?>                                               
   </td>
</tr>
<?php }?>
<tr class="bg-dark"> 
   <th>Sl. No.</th>
   <th>Date</th>
   <th>Current Position</th>
   <th>Created Date</th> 
   <th>Created By</th> 
</tr>
<?php  

   $qry_chat = mysqli_query($con, "SELECT * FROM `prj_dispatch_updates` WHERE `status` = '1' AND `ref_unq_id` ='". $ide."' ORDER BY `id` DESC");
   $p = 1;   
       while($fch_chat = mysqli_fetch_object($qry_chat)) 
   
           {$eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $fch_chat->created_by . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $creatornm = $egqcr->fullname;
   ?>   
<tr>
   <td><?php echo $p; ?></td>
   <td ><?php echo date('d/m/Y', strtotime($fch_chat->currnt_pos_date)); ?></td>
   <td ><?php echo $fch_chat->currnt_postion; ?></td>
   <td><?php echo date('d/m/Y h:i A', strtotime($fch_chat->created_on)); ?></td>
   <td><?php echo $creatornm; ?></td>
   
</tr>
<?php $p++; }  ?>  
</table> 

<script>
   $(function () {  
   
    $('#datetimepicker').datetimepicker({ 
   
      format:'YYYY-MM-DD',  
   
      widgetPositioning:{
   
        horizontal: 'auto',
   
        vertical: 'bottom'
   
    }
   
    });
   
   });  
   
</script>