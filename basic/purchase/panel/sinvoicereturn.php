<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php $ide = $_POST['sinvid'];
$result = mysqli_query($con, "SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`inv_no` = x.`inv_no` AND a.`ordr_dte` = x.`ordr_dt` AND `mrn_status` = '3' AND x.`id`='$ide'");

                       

                      $fetch = mysqli_fetch_object($result);
                      ?>

   <div class="col-lg-12">
      <div class="col-lg-4">
         <div class="form-group">
            <label for="Date">Supplier Name :</label>
            <?php echo $fetch->supplier_name; ?>
         </div>
      </div>
      <div class="col-lg-4">
         <div class="form-group">
            <label for="Supplier Name">Invoice No :</label>
            <?php echo $fetch->inv_no; ?>
         </div>
      </div>
      <div class="col-lg-4">
         <div class="form-group">
            <label for="Supplier Name">Invoice Date :</label>
            <?php  echo date('d/m/Y', strtotime($fetch->invc_dte)); ?>
         </div>
      </div>
      
   </div>
   <div class="col-lg-12">
      <div class="col-lg-4">
         <div class="form-group">
            <label for="Date">Godown Name :</label>
            <?php echo $fetch->inventory_name; ?>
         </div>
      </div>
      
      <div class="col-lg-4">
         <div class="form-group">
            <label for="Date">MRN No. :</label>
            <?php echo $fetch->mrn_no; ?>
         </div>
      </div>
      <div class="col-lg-4">
         <div class="form-group">
            <label for="Date">MRN Date :</label>
            <?php echo date('d/m/Y', strtotime($fetch->mrn_dte)); ?>
         </div>
      </div>
      
   </div>
   

   <?php if (($fetch->godown_keeper == $_SESSION['ERP_SESS_ID'] || $fetch->godown_mngr == $_SESSION['ERP_SESS_ID'] || $fetch->godown_incharge == $_SESSION['ERP_SESS_ID'])){   

   ?>
   <div class="table-responsive">
      <form method="post">
   <table class="table table-striped table-bordered">
                                                   <thead>  
                                       <?php                                    
                                          $mtrl_nw_qry = mysqli_query($con, "SELECT x.*,y.`material_name`,a.`status` as 'smrn_stockstatus' FROM `prj_smrn_material_received` x,`prj_material` y,`prj_smrn` a  WHERE x.`smrn_matid`=y.`id` AND x.`unique_id` = a.`unique_id` AND a.`ref_mrn_id` ='".$fetch->id."'") ;
                                          if(mysqli_affected_rows($con)>0){
                                             $unq_qry = mysqli_query($con,"SELECT `status`,`unique_id` FROM `prj_smrn` WHERE `ref_mrn_id` = ".$fetch->id);
                                          $unq=mysqli_fetch_object($unq_qry); ?>
                                          
                                            <tr class="bg-dark">
                                              <th>Sl. No.</th>
                                              <th>Material</th>
                                              <th>UOM</th>
                                              <th>Qty. Dispatch</th>
                                              <th>Prv. Received</th>                            
                                             <th>Pending</th>
                                              <th>Qty Received</th>
                                              <th>Shot</th>
                                            </tr>
                                                   </thead>                                                   
                                                   <tbody>
<?php 
                                                      $k = 1;
                                         ?>                                      
                                          <?php while($row2 = mysqli_fetch_object($mtrl_nw_qry)){
                                                      ?>
                                         <input type="hidden" name="smrn_status" value="<?php echo $unq->status; ?>" />
                                                     <input type="hidden" name="id" value="<?php echo $fetch->id; ?>" />
                                        <input type="hidden" name="random" value="<?php echo $unq->unique_id; ?>" />
                                                      <tr>
                                             <td> <?php echo $k; ?></td>
                                             <input type="hidden" name="apndnw_id[]" id="apndnw_id" value="<?php echo $row2->id; ?>">
                                             <td><input type="hidden" name="smrn_matid[]" id="smrn_matid" value="<?php echo $row2->smrn_matid; ?>"><?php echo $row2->material_name; ?></td>
                                             <td><input type="text" name="smrn_uom[]" id="smrn_uom" value="<?php echo $row2->smrn_uom; ?>" class="form-control" readonly></td>
                                             <td><input type="text" name="smrn_qty_disp[]" id="smrn_qty_disp" value="<?php echo $row2->smrn_qty_disp; ?>" class="form-control" readonly></td>
                                             <td><input type="text" name="smrn_qty_recv[]" id="smrn_qty_recv" value="<?php echo $row2->smrn_qty_prev_recv + $row2->smrn_qty_recv;; ?>" class="form-control" readonly ></td>
                                             <td><input type="text" name="smrn_qty_pend[]" id="smrn_qty_pend" value="<?php echo $row2->smrn_qty_disp - ($row2->smrn_qty_prev_recv + $row2->smrn_qty_recv ) ?>" class="form-control" readonly ></td>
                                             <td><input type="text" name="smrn_qty_vrtl[]" id="smrn_qty_vrtl"  class="form-control" onkeyup="getValues()" autocomplete="off" <?php if($row2->smrn_qty_disp - ($row2->smrn_qty_prev_recv + $row2->smrn_qty_recv) == '0'){ echo 'readonly' ;} ?> ></td>                                        
                                             <td><input type="text" name="shrt_excs[]" id="shrt_excs" value="<?php echo $row2->shrt_excs; ?>" class="form-control" readonly></td>
                                          </tr>
                                          <script>
                                             function getValues() {  
                                                var obj = document.getElementsByTagName("input");
                                                   for(var i=0; i<obj.length; i++) {
                                                      if(obj[i].name == "smrn_qty_pend[]"){ 
                                                         var qty = obj[i].value;}
                                                         if(obj[i].name == "smrn_qty_vrtl[]"){ 
                                                         var smrn_qty_vrtl = obj[i].value;}                 
                                                      if(obj[i].name == "shrt_excs[]") {
                                                         var shrt = obj[i].value;
                                                         if(qty >= 0  && smrn_qty_vrtl > 0){
                                                          obj[i].value = qty - smrn_qty_vrtl;}
                                                      else {
                                                                                  obj[i].value = qty;
                                                      }
                                                                               }
                                                                           }
                                                            }
                                          </script>                                         
                                             <?php $k++;}} else {?>  
                                             <tr class="bg-dark">
                                                <th>Sl. No.</th>
                                                <th>Material</th>
                                                <th>UOM</th>
                                                <th>Qty. Dispatch</th>
                                                <th>Prv. Received</th>
                                                <th>Pending</th>
                                                <th>Qty Received</th>
                                                <th>Shot</th>
                                             </tr>
                                                   </thead>                                                   
                                                   <tbody> 
                                       <input type="hidden" name="id" value="<?php echo $fetch->id; ?>" />
                                       <?php $po_qry_in = mysqli_query($con,"SELECT x.*,y.`material_name` FROM `prj_mrn_material_received` x,`prj_material` y WHERE x.`mrn_matid`=y.`id` AND x.`unique_id`=".$fetch->id); 
                                                      $k = 1;                                
                                                      while($fetchs=mysqli_fetch_object($po_qry_in)){ ?>  
                                          <tr>
                                             <td> <?php echo $k; ?></td>
                                             <td><input type="hidden" name="smrn_matid[]" id="smrn_matid" value="<?php echo $fetchs->mrn_matid; ?>"><?php echo $fetchs->material_name; ?></td>
                                             <td><input type="text" name="smrn_uom[]" id="smrn_uom" value="<?php echo $fetchs->mrn_uom; ?>" class="form-control" readonly></td>
                                             <td><input type="text" name="smrn_qty_disp[]" id="smrn_qty_disp" value="<?php echo $fetchs->mrn_qty_disp; ?>" class="form-control" readonly></td>
                                             <td><input type="text" name="smrn_qty_recv[]" id="smrn_qty_recv" value="<?php echo $fetchs->mrn_qty_recv; ?>" class="form-control" readonly ></td>
                                             <td><input type="text" name="smrn_qty_pend[]" id="smrn_qty_pend" value="<?php echo $fetchs->mrn_qty_disp - $fetchs->mrn_qty_recv; ?>" class="form-control" readonly ></td>
                                             <td><input type="text" name="smrn_qty_vrtl[]" id="smrn_qty_vrtl"  class="form-control" onkeyup="getValues()" autocomplete="off" <?php if($fetchs->mrn_qty_disp - $fetchs->mrn_qty_recv == '0'){ echo 'readonly' ;} ?>></td>
                                             <td><input type="text" name="shrt_excs[]" id="shrt_excs" value="<?php echo $fetchs->shrt_excs; ?>" class="form-control" readonly></td>
                                          </tr>
                                         <script>
                                          function getValues() {  
                                              var obj = document.getElementsByTagName("input");
                                                for(var i=0; i<obj.length; i++) {
                                                   if(obj[i].name == "smrn_qty_pend[]"){ 
                                                      var qty = obj[i].value;
                                                                              }
                                                      if(obj[i].name == "smrn_qty_vrtl[]"){ 
                                                      var smrn_qty_vrtl = obj[i].value;
                                                                                 }

                                                   if(obj[i].name == "shrt_excs[]") {
                                                      var shrt = obj[i].value;
                                                      if(qty >= 0  && smrn_qty_vrtl > 0){
                                                        obj[i].value = qty - smrn_qty_vrtl;
                                                                               } else {
                                                                                  obj[i].value = shrt;
                                                                               }
                                                                             }

                                                                        }
                                                         }

                                          </script> 
                                         <?php $k++;}} ?>
                                                   </tbody>  
                                                  
                                                   </table> 
                                                   </div>                                                
                                               
                                       <div class="row">
                                                   <div class="form-group col-lg-6 col-md-6">
                                                      <label>Message</label>
                                                      <textarea name="msg" id="msg" class="form-control" placeholder="Message" required></textarea>
                                                   </div>                                                   
                                                   <div class="form-group col-lg-6 col-md-6">
                                                      <input type="submit" name="sbmtsinv" value="SUBMIT" class="btn btn-success" id="sbmtsinv">
                                                   </div>
                                    </div>                                       
                                    </form>                                      
                        
                       <?php 


               } else {       ?>
               <div class="table-responsive">
   <table class="table table-striped table-bordered">
   
   
      <thead>           
 <?php 
                                          $mtrl_nw_qry = mysqli_query($con, "SELECT x.*,y.`material_name` FROM `prj_smrn_material_received` x,`prj_material` y,`prj_smrn` a  WHERE x.`smrn_matid`=y.`id` AND x.`unique_id` = a.`unique_id` AND a.`ref_mrn_id` ='".$fetch->id."'") ;

                                          if(mysqli_affected_rows($con)>0){

                                             
        
            $k = 1;
            
            ?>
         <tr class="bg-dark">
            <th>Sl. No.</th>
            <th>Material</th>
            <th>UOM</th>
            <th>Qty. Dispatched</th>
            <th>Prv. Received</th>
            <th>Pending</th>
            <th>Qty. Received</th>
            <th>Shot</th>
         </tr>
      </thead>
      <tbody>
         <?php 
            
            
            while($row2 = mysqli_fetch_object($mtrl_nw_qry)){
            
                   
            
            ?>                                                   
         <tr>
            <td> <?php echo $k; ?></td>
            <td><?php echo $row2->material_name; ?></td>
            <td><?php echo $row2->smrn_uom; ?></td>
            <td><?php echo $row2->smrn_qty_disp; ?></td>
            <td><?php echo $row2->smrn_qty_prev_recv; ?></td>
            
            <td><?php echo $row2->smrn_qty_disp - $row2->smrn_qty_prev_recv; ?></td>
            <td><?php echo $row2->smrn_qty_recv; ?></td>
            <td><?php echo $row2->shrt_excs; ?></td>
         </tr>
         <?php $k++;} } else {?>                                           

                                                      <tr class="bg-dark">
                                                         <th>Sl. No.</th>

                                                         <th>Material</th>

                                                         <th>UOM</th>

                                                         <th>Qty. Dispatched</th>

                                           <th>Qty. Received</th>                                  

                                           <th>Shot</th>

                                                      </tr>

                                                   </thead>                                                   

                                                   <tbody> 

                                       <?php $k = 1;

                                       $po_qry_in = mysqli_query($con,"SELECT x.*,y.`material_name` FROM `prj_mrn_material_received` x,`prj_material` y WHERE x.`mrn_matid`=y.`id` AND x.`unique_id`=".$fetch->id);

                                                      while($fetchs=mysqli_fetch_object($po_qry_in)){  ?>

                                          <tr>

                                                         <td> <?php echo $k; ?></td>

                                                         <td><?php echo $fetchs->material_name; ?></td>

                                                         <td><?php echo $fetchs->mrn_uom; ?></td>

                                                         <td><?php echo $fetchs->mrn_qty_disp; ?></td>

                                                         <td><?php echo $fetchs->mrn_qty_recv; ?></td>       

                                                         <td><?php echo $fetchs->shrt_excs; ?></td>

                                                      </tr>

                                         <?php $k++;}}} ?>
      </tbody>
   </table>
</div>
<?php                                    

                                          $mtrl_nw_qry = mysqli_query($con, "SELECT x.*,y.`material_name` FROM `prj_smrn_material_received` x,`prj_material` y,`prj_smrn` a  WHERE x.`smrn_matid`=y.`id` AND x.`unique_id` = a.`unique_id` AND a.`ref_mrn_id` ='".$fetch->id."'") ;

                                          if(mysqli_affected_rows($con)>0){?>
<div class="row">
   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <div class="panel panel-default">
         <div class="panel-heading bg-dark">
            <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
         </div>
         <!-- /.panel-heading -->
         <div class="panel-body">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
<div class="table-responsive">
   <table class="table table-striped table-bordered">
      <thead>
         <tr class="bg-success">
            <th>Sl. No.</th>
            <th>Date</th>
            <th>Message</th>
            <th>By</th>
         </tr>
      </thead>
      <tbody>
         <?php
            $unq_qry = mysqli_query($con,"SELECT `unique_id` FROM `prj_smrn` WHERE `ref_mrn_id` = ".$fetch->id);

                                          $unq=mysqli_fetch_object($unq_qry);                                           

                                          $nm_qry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `prj_smrn_updates` x,`mstr_emp` y WHERE x.`unique_id`=".$unq->unique_id." AND x.`updt_by_id`=y.`id` ");
            
            $j = 1;
            
            while($emp_ft=mysqli_fetch_object($nm_qry)) {?>
         <tr>
            <td><?php echo $j; ?></td>
            <td><?php echo date('d/m/Y', strtotime($emp_ft->updt_dt)); ?></td>
            <td ><?php $str = $emp_ft->up_msg; 
               echo wordwrap($str,50,"<br>\n");?></td>
            <td><?php echo $emp_ft->fullname; ?></td>
         </tr>
         <?php $j++;}?>
      </tbody>
   </table>
</div>
</div>            
         </div>
      </div>
   </div>
   </div>
<?php }?>

