<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
require_once ('../../new_header.php'); ?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];    
    $row= mysqli_query($con,"SELECT x.*, a.`fullname` FROM `pur_supplier` x LEFT JOIN `mstr_emp` a ON a.`id` = x.`created_by`  WHERE  x.`status`='1' AND x.`id` = ".$id);
    $fetch = mysqli_fetch_object($row);
  }
?>      

        <title>Manage Supplier : View Details</title>

        


    

            <div id="page-wrapper">
                <section class="top-sec">
                 <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h5 class="alert-success fw-bolder p-3 text-center">
                        View Details
                        <span class="pull-right">
                           <!--<a class="alert-success border-0" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>-->
                           <a class="alert-success border-0" data-toggle="tooltip" data-placement="top" title="Download PDF" href="dnload_supplier.php?id=<?php echo $_GET['id'];?>"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>
                           <a href="add_supplier.php?id=<?php echo $id;?>"><i class="fa-duotone fa-pencil fa-sm"></i></a>
                           <a onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-lg"></i></a>
                        </span>
                     </h5>
     
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
  
                <!-- /.row -->
                <div class="row" id="potermpdf">
                <!-- Body Starts Here -->    
        
                <h5 class="fw-bolder border-bottom p-2">Basic Info:-</h5>   
                                                                    <div class="col-lg-12">
                                                                        <div class="col-lg-3">
                            <div class="form-group">
                              <label for="supplier_name">Supplier Type: </label>
                               
                                        <?php 
                                            $efq = mysqli_query($con, "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE `parent_name` = 'master-suppliertype' AND `id` = '$fetch->supplier_type'");
                                            if(mysqli_num_rows($efq)>0){
                                                $egq = mysqli_fetch_object($efq);?>
                                            <?= $egq->mstr_type_name ?>
                                       <?php }
                                             ?>
                              
                            </div>
                        </div>
                              
                <div class="col-lg-3">  
                    <div class="form-group">
                      <label for="Price">Name of Supplier: </label>
                      <?php echo $fetch->supplier_name; ?>                     
                      </div>
                    </div>

                            
                                <div class="col-lg-3">  
                    <div class="form-group">
                      <label for="Price">Name of Contact Person: </label>
                      <?php echo $fetch->contact_person; ?>                     
                      </div>
                    </div>
                                <div class="col-lg-3">  
                    <div class="form-group">
                      <label for="Price">Designation: </label>
                      <?php echo $fetch->dsgntn; ?>
                     
                      </div>
                    </div>                     
                
                    <div class="col-lg-3">              
                    <div class="form-group">
                      <label for="Product">Contact No.: </label>
                                  <?php echo $fetch->supplier_contact; ?>
                    </div>
                        </div>
                        <div class="col-lg-3">              
                    <div class="form-group">
                      <label for="Product">Alt. Contact No.: </label>
                                  <?php echo $fetch->supplier_altno; ?>
                    </div>
                        </div>
                    <div class="col-lg-3">              
                    <div class="form-group">
                      <label for="Product">Supplier TIN No.: </label>
                                  <?php echo $fetch->sup_tin_no; ?>
                    </div>
                        </div>
                        <div class="col-lg-3">              
                    <div class="form-group">
                      <label for="Product">Supplier PAN No.: </label>
                                  <?php echo $fetch->supplier_pan; ?>
                    </div>
                        </div> 
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">Source of the Supplier: </label>
                                
                                    <?php 
                                            $efq = mysqli_query($con, "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE `parent_name` = 'master-sourceofsupplier' AND `id` = '$fetch->supplier_source'");
                                            if(mysqli_num_rows($efq)>0){
                                            $egq = mysqli_fetch_object($efq);
                                            ?>
                                            <?= $egq->mstr_type_name ?>
                                       <?php }
                                         ?>
                                
                            </div>
                        </div> 
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                               
                                <div class="row">
                                    <div class="col-lg-6">
                                        
                                                    <span class="label label-success">+VE Review</span>: <?php if (isset($_GET['id'])) {echo $fetch->positive_review;}?>
                                                    
                                               
                                        
                                    </div>
                                    <div class="col-lg-6">
                                        
                                            <span class="label label-danger">-VE Review</span>: <?php if (isset($_GET['id'])) {echo $fetch->negetive_review;}?>
                                            
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">GST Filing Study Attachment: </label>
                                
                                    <a href="../customer_attach/gst_attach/<?php echo $fetch->gst_file_attach;?>"><?php echo $fetch->gst_file_attach;?></a>
                                
                                
                            </div> 
                        </div>  
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">Filing Regular: </label>
                                
                                   
                                       <?php if (isset($_GET['id'])) {if($fetch->regular_file=='1'){echo 'Yes';}}?> 
                                      
                                   
                                      <?php if (isset($_GET['id'])) {if($fetch->regular_file=='0'){echo 'No';}}?> 
                                      
                                   
                                
                            </div> 
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">Legal Matter with the Supplier: </label>
                                <?php if (isset($_GET['id'])) {echo $fetch->legal_matter;}?>
                            </div> 
                        </div> 
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">Zuaba Corp Attachments: </label>
                                <?php 
                                    $efqs = mysqli_query($con, "SELECT `zuaba_attach` FROM `prj_supplier_attachment` WHERE `supl_id` ='$fetch->id'");
                                              while ($egqs = mysqli_fetch_object($efqs)) {?>
                                    <a class="mt-1" href="../customer_attach/other_attach/<?php echo $egqs->zuaba_attach;?>"><?php echo $egqs->zuaba_attach;?></a>
                                <?php }?>
                                
                            </div> 
                        </div>  
                         
                        <div class="col-lg-3" >                        
                            <div class="col-lg-12"> 
                                <div class="row">
                                <div class="form-group"> 
                                    <label for="sup_pan_no">Financial Study of Supplier (Turnover): </label>
                                    <div class="row"> 
                                    <div class="col-lg-12">
                                        <?php 
                                            $efqs = mysqli_query($con, "SELECT `year`,`amount` FROM `prj_supl_turnover` WHERE `supl_id` ='$fetch->id'");
                                                      while ($egqs = mysqli_fetch_object($efqs)) {?>
                                                        <div class="row">
                                                            <div class="col-lg-6">
                                                                
                                                                            <?php echo $egqs->year;?> Year
                                                                        
                                                                
                                                            </div>
                                                            <div class="col-lg-6">
                                                                
                                                                    <i class="fa-solid fa-indian-rupee-sign"></i> <?php echo $egqs->amount;?>
                                                                    
                                                                
                                                            </div>
                                                        </div>
                                            <?php }?>
                                        
                                    </div>
                                    
                                </div>
                                </div>
                            </div>
                        </div>
                        </div>
                        <div class="col-lg-3">
                         <div class="col-lg-12">
                            <div class="row">                            
                            <div class="form-group">
                              <label for="supplier_mail">Customer Email ID: </label>
                              <?php 
                                    $emailIds = explode(',',$fetch->supplier_mail);
                                    foreach($emailIds as $value){?>
                                    <?php echo $value;?>
                                <?php }?>
                                                   
                    </div> 
                        </div>
                        </div>
                        </div>            
                </div> 
                <h5 class="fw-bolder border-bottom p-2">Deals with the Material Type:-</h5>
                    
                    <div class="table-responsive">
                                    <table class="table table-bordered table-hover" border=1  cellpadding=5>
                                        <thead> 
                                            <tr class="bg-dark">
                                                <th>Sl. No.</th>
                                                <th>Material Name</th>
                                                <th>Category</th>
                                                <th>Sub Category</th>
                                                <th>Group</th>
                                                <th>Sub Group</th>
                                                <th>Brand</th>
                                            </tr>
                                        </thead> 
                                         <tbody>
                                            <?php  $new2 = mysqli_query($con, "SELECT x.*, y.`material_name` as matnm, a.`name` as catName, b.`name` as subCatName, c.`name` as grpName, d.`name` as subGrpName FROM `pur_supplier_material_info` x, `prj_material` y, `prj_category` a, `prj_subcategory` b, `prj_group` c, `prj_subgroup` d WHERE a.`id` = x.`category_name` AND b.`id` = x.`sub_category_name` AND c.`id` =x.`group_name` AND d.`id` = x.`sub_group_name` AND x.`supl_id` = $fetch->id AND x.`status`='1' AND x.`material_name` = y.`id`");
                                            $i = 1;
                              while ($fetchmX1 = mysqli_fetch_object($new2)) {?>
                            <tr>
                                <td><?php echo $i;?></td> 
                                <td><?php echo $fetchmX1->matnm;?></td>
                                <td><?php echo $fetchmX1->catName;?></td>
                                <td><?php echo $fetchmX1->subCatName;?></td>
                                <td><?php echo $fetchmX1->grpName;?></td>
                                <td><?php echo $fetchmX1->subGrpName;?></td>
                                <td><?php echo $fetchmX1->brand_name;?></td>
                            </tr>
                            <?php $i++;}?>

                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive --> 
                                
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                     <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Trail:</h5>
                     </div>
                     <!-- /.panel-heading -->
                     <div class="panel-body">
                        
                           <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover" width="100%" border="1" cellpadding="10" cellspacing="0">
                                 <thead>
                                    <tr class="bg-success">
                                       <th style="width: 73px;">Sl.NO</th> 
                                       <th>Status</th>                                      
                                       <th>By</th>
                                       <th>Date & Time</th>
                                       <th>Message</th>                                       
                                       <th>IP Address</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    
                                <?php  $suplr_id = $_GET['id'];
                                $nm_qry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `pur_supplier_details` x,`mstr_emp` y WHERE x.`suplr_id`='$suplr_id' AND x.`prsn_id`=y.`id` ");


                                $j = 1;

                                while($emp_ft=mysqli_fetch_object($nm_qry)) {?>
                                    <tr>
                                       <td><?php echo $j; ?></td> 
                                       <td class="fw-bolder text-success"><?php echo $emp_ft->remark;?></td>
                                      
                                                                       
                                       <td><?php echo $emp_ft->fullname; ?></td>
                                       <td><?php echo date('d/m/Y h:i A', strtotime($emp_ft->created_on)); ?></td>
                                       <td><?php echo $emp_ft->dtls_msg; ?></td>
                                       
                                       <td><?php echo $emp_ft->ip_address; ?></td>
                                    </tr>
                                    <?php $j++; } ?>
                                 </tbody>
                              </table>
                           </div>
                                    
                     </div>
                  </div>
               </div>
                

                <!-- Modal -->

                <!-- /.row -->
            </section>
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../new_footer.php'); ?>
        <script type="text/javascript">
   $('#datapdfformat').click(function(){ 
            var divToPrint = document.getElementById("potermpdf");
            var content = '<html><head><title>Supplier Details: Suryam Group</title></head><body><h1 style="text-align:center;">Supplier Details</h1>' + divToPrint.outerHTML + '</body></html>';
            var newWin = window.open();
            newWin.document.write(content);
            newWin.document.close();
            newWin.print();
            newWin.close();
        });

     

      </script>