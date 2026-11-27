<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php $ide = $_POST['smrnid'];
$result = mysqli_query($con, "SELECT x.`mrn_no`, x.`inv_no`, y.`inventory_name`, z.`supplier_name`, c.`organisation`, a.* FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_smrn` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND a.`ref_mrn_id` = x.`id` AND a.`id`='$ide'");

                       

                      $fetch = mysqli_fetch_object($result);
                      ?>
                      <div class="list_icon text-right mr-1"> 
                      <a class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>
                      </div>
<div id="smrnpdf">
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
            <label for="Date">Godown Name :</label>
            <?php echo $fetch->inventory_name; ?>
         </div>
      </div>
   </div>
   <div class="col-lg-12">
      
      <div class="col-lg-4">
         <div class="form-group">
            <label for="Date">MRN No. :</label>
            <?php echo $fetch->mrn_no; ?>
         </div>
      </div>
      <div class="col-lg-4">
         <div class="form-group">
            <label for="Date">SMRN No. :</label>
            <?php echo $fetch->id; ?>
         </div>
      </div>
      <div class="col-lg-4">
         <div class="form-group">
            <label for="Supplier Name">SMRN Date :</label>
            <?php  echo date('d/m/Y', strtotime($fetch->created_on)); ?>
         </div>
      </div>
      <div class="col-lg-12">
         <div class="form-group">
            <label for="Supplier Name">Organisation :</label>
            <?php  echo $fetch->organisation; ?>
         </div>
      </div>
   </div>
   
   <div class="table-responsive">
   <table class="table table-striped table-bordered">
      <thead style="top: 0;">
         <?php 
            $k = 1;
            
            ?>
         <tr class="bg-dark">
            <th>Sl. No.</th>
            <th>Material</th>
            <th>UOM</th>
            <th>Qty. Shortage</th>
            <th>Prv. Received</th>
            <th>Pending</th>
            <th>Qty. Received</th>
            <th>Pending</th>
         </tr>
      </thead>
      <tbody>
         <?php 
            $mtrl_nw_qry = mysqli_query($con, "SELECT x.*,y.`material_name` FROM `prj_smrn_material_received` x,`prj_material` y,`prj_smrn` a  WHERE x.`smrn_matid`=y.`id` AND x.`unique_id` = a.`unique_id` AND a.`id` = ".$fetch->id."  AND a.`ref_mrn_id` ='".$fetch->ref_mrn_id."' GROUP BY x.`smrn_matid`") ;
            
            while($row2 = mysqli_fetch_object($mtrl_nw_qry)){
            
                $mrn_mtrl_qry=mysqli_query($con, "SELECT SUM(p.`totl`) as k FROM (SELECT x.`smrn_qty_recv` as totl FROM `prj_smrn_material_received` x,`prj_smrn` a WHERE x.unique_id = a.`unique_id` AND x.`smrn_matid`=".$row2->smrn_matid." AND a.`ref_mrn_id` = ".$fetch->ref_mrn_id."  AND a.`status` <> 0 AND a.`id`< ".$fetch->id.") AS p") ;
            
            $mrn_qty_qry = mysqli_fetch_object($mrn_mtrl_qry);   
            
            ?>                                                   
         <tr>
            <td> <?php echo $k; ?></td>
            <td><?php echo $row2->material_name; ?></td>
            <td><?php echo $row2->smrn_uom; ?></td>
            <td><?php echo $row2->smrn_qty_disp; ?></td>
            <td> <?php if($mrn_qty_qry->k == NULL){echo 0;}else{echo $mrn_qty_qry->k;} ?></td>
            <td><?php echo $row2->smrn_qty_disp - $mrn_qty_qry->k; ?></td>
            <td><?php echo $row2->smrn_qty_recv; ?></td>
            <td><?php echo $row2->smrn_qty_disp - ($mrn_qty_qry->k + $row2->smrn_qty_recv); ?></td>
         </tr>
         <?php $k++;} ?>
      </tbody>
   </table>
</div>
</div>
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
      <thead style="top: 0;">
         <tr class="bg-dark">
            <th>Sl. No.</th>
            <th>Date</th>
            <th>Message</th>
            <th>By</th>
         </tr>
      </thead>
      <tbody>
         <?php
            $unq_qry = mysqli_query($con,"SELECT `unique_id` FROM `prj_smrn` WHERE `id` = ".$fetch->id);
            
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
   
   <script type="text/javascript">
   $('#datapdfformat').click(function(){ 
            var divToPrint = document.getElementById("smrnpdf");
            var content = '<html><head><title>All Invoice List: Suryam Group</title></head><body><h1 style="text-align:center;">SMRN Data</h1>' + divToPrint.outerHTML + '</body></html>';
            var newWin = window.open();
            newWin.document.write(content);
            newWin.document.close();
            newWin.print();
            newWin.close();
        });

     

      </script>

