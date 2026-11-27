<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
require_once ('../../new_header.php'); ?>

<title>View MRN Details: Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h5 class="alert-success fw-bolder p-3 text-center">
                        MRN Details
                        <span class="pull-right">
                           <!--<a class="alert-success border-0" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>-->
                           <a onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-lg"></i></a>
                        </span>
                     </h5>
                </div> 
                <!-- /.col-lg-12 -->
            </div>
    <?php   

    $id=$_GET['id'];

     $result = mysqli_query($con,"SELECT x.*,y.`inventory_name`,z.`supplier_name`,a.`fullname`, c.`organisation`, d.`pname`, e.`spname`, b.`transporter`, b.`consgnmnt_no`, b.`unique_id` as trnId, b.`dispatch_from` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`mstr_emp` a, `prj_dispatch` b, `prj_organisation` c, `prj_project` d, `prj_subproject` e WHERE x.`suplr_name_id` = z.`id` AND x.`rspnb_prsn_id`=a.`id` AND x.`godwn_id` = y.`id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND d.`id` = b.`prj_id` AND e.`id` = b.`sp_id` AND x.`status`='1' AND x.`id`=".$id);
        $fetch = mysqli_fetch_object($result);

    ?>
                <!-- /.row -->
                <div class="row" id="mrnpdf">
                <!-- Body Starts Here -->  
                
                    
                      <h5 class="fw-bolder border-bottom p-2">Basic:-</h5>
                    
                    <div class="col-lg-12">

                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Date">Transit Date :</label>

                                <?php echo date('d/m/Y' , strtotime($fetch->ordr_dt)); ?>

                            </div>

                        </div>

                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Supplier Name">Supplier Name :</label>

                                <?php echo $fetch->supplier_name; ?>

                            </div>

                        </div>
               

                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Date">Invoice No. :</label>

                                <?php echo $fetch->inv_no; ?>                                

                            </div>

                        </div>

                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Supplier Name">Godown Name :</label>

                                <?php echo $fetch->inventory_name; ?>                                  

                            </div>

                        </div>

               </div>

                <div class="col-lg-12">

                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Date">Receiver Contact No. :</label>

                                <?php echo $fetch->dispatch_cntact_no; ?>                                

                            </div>

                        </div>

                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Supplier Name">Arrival Date :</label>

                                <?php echo date('d/m/Y' , strtotime($fetch->arrival_dte)); ?>
                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Supplier Name">Dispatch From :</label>

                                <?php echo $fetch->dispatch_from; ?>
                            </div>

                        </div>
               

                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Date">MRN No. :</label>

                                <?php echo $fetch->mrn_no; ?>                                

                            </div>

                        </div>
            </div>

            <div class="col-lg-12">

                <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Supplier Name">MRN Date :</label>

                                <?php echo date('d/m/Y' , strtotime($fetch->mrn_dte)); ?>

                            </div>

                </div>

            

                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Date">Responsible Person :</label>

                                <?php echo $fetch->fullname; ?>

                            </div>

                        </div>

                        

                    

                        
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label>Organisation :</label>

                              

                                <?php echo $fetch->organisation; ?>                              

                            </div>

                        </div>
                        </div>

                    <div class="col-lg-12">
                        
                    

                        <div class="col-lg-3">

                            <div class="form-group">

                                <label>Project :</label>

                              

                                <?php echo $fetch->pname; ?>                                

                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label>Sub Project :</label>

                              

                                <?php echo $fetch->spname; ?>                              

                            </div>

                        </div>
                    

                        <div class="col-lg-3">

                            <div class="form-group">

                                <label>BU :</label>

                              

                                <?php if($fetch->bu!=''){echo $fetch->bu;} else{echo 'NA';} ?>                              

                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label>Zone :</label>

                              

                                <?php if($fetch->zone!=''){echo $fetch->zone;} else{echo 'NA';} ?>                              

                            </div>

                        </div>
                    </div>
                    <div class="col-lg-12">
                        
                    

                        <div class="col-lg-3">

                            <div class="form-group">

                                <label>BU Head :</label>

                              

                                <?php if($fetch->bu_head!=''){echo $fetch->bu_head;} else{echo 'NA';} ?>                                

                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label>Zone Head :</label>

                              

                                <?php if($fetch->zone_head!=''){echo $fetch->zone_head;} else{echo 'NA';} ?>                              

                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label>Transporter :</label>

                              

                                <?php if($fetch->transporter!=''){echo $fetch->transporter;} else{echo 'NA';} ?>                              

                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label>LR No :</label>

                              

                                <?php if($fetch->consgnmnt_no!=''){echo $fetch->consgnmnt_no;} else{echo 'NA';} ?>                              

                            </div>

                        </div>
                    </div>
                    <div class="col-lg-12">
                        
                    

                        <div class="col-lg-3">

                            <div class="form-group">

                                <label>Driver/Delivery Person Name :</label>

                              

                                <?php if($fetch->driver_nm!=''){echo $fetch->driver_nm; } else{echo 'NA';}?>                               

                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label>Driver DL:</label>

                              

                                <?php if($fetch->driver_dl!=''){echo $fetch->driver_dl;} else{echo 'NA';} ?>                              

                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label>Driver/Delivery Person Contact No. :</label>

                              

                                <?php if($fetch->driver_contact!=''){echo $fetch->driver_contact;} else{echo 'NA';} ?>                              

                            </div>

                        </div>
                        <div class="col-lg-3">

                                <div class="form-group">

                                    <label>Transit No. :</label>

                                  

                                    <?php if($fetch->trnId!=''){ echo $fetch->trnId;} else{echo 'NA';} ?>                              

                                </div>

                            </div>
                    </div>
                    
                    <?php $po_no = array();
                              $pr_no = array();
                                    $po_qry = mysqli_query($con, "SELECT y.`pr_no`, y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$fetch->inv_no' AND x.`suplr_name_id` = '$fetch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$fetch->unique_id' AND x.`status` = '1' GROUP BY y.`pr_no`");
                    while ($ft_po = mysqli_fetch_object($po_qry)){
                        array_push($pr_no, $ft_po->pr_no);
                        array_push($po_no, $ft_po->ref_po_no);
                    }
    $listPr = implode(' <br /> ', $pr_no);
    
    $listPo = implode(' <br /> ', $po_no);?> 
                    <div class="col-lg-12">

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label>PO No. :</label>

                              

                                <?php echo $listPo; ?>                               

                            </div>

                        </div>
                        <div class="col-lg-6">

                            <div class="form-group">

                                <label>PR No. :</label>

                              

                                <?php echo $listPr; ?>                              

                            </div>

                        </div>
                    </div> 
                    
                      <h5 class="fw-bolder border-bottom p-2">Attachments:-</h5>
                    
                    <div class="col-lg-12">


                        <div class="col-lg-4">

                            <div class="form-group">

                                <label>Loaded Vehicle :</label>

                              <?php if($fetch->loaded_vehicle!=''){?>

                                <a href="uploads/toll_document/<?php echo $fetch->loaded_vehicle;?>" target="_blank">

                              <?php echo $fetch->loaded_vehicle; ?></a><?php } else{ echo 'NA';}?>
                            

                                                           

                            </div>

                        </div>
                        <div class="col-lg-4">

                            <div class="form-group">

                                <label>Unloaded Vehicle :</label>

                              <?php if($fetch->unloaded_vehicle!=''){?>

                                <a href="uploads/toll_document/<?php echo $fetch->unloaded_vehicle;?>" target="_blank">

                              <?php echo $fetch->unloaded_vehicle; ?></a><?php } else{ echo 'NA';}?>
                            

                                                            

                            </div>

                        </div>
                        <div class="col-lg-4">

                            <div class="form-group">

                                <label>Storage Space before Store :</label>

                              <?php if($fetch->store_space_before!=''){?>

                                <a href="uploads/toll_document/<?php echo $fetch->store_space_before;?>" target="_blank">

                              <?php echo $fetch->store_space_before; ?></a><?php } else{ echo 'NA';}?>
                            

                                                            

                            </div>

                        </div>
                        <div class="col-lg-4">

                            <div class="form-group">

                                <label>Storage Space after Store :</label>

                              <?php if($fetch->store_space_after!=''){?>

                                <a href="uploads/toll_document/<?php echo $fetch->store_space_after;?>" target="_blank">

                              <?php echo $fetch->store_space_after; ?></a><?php } else{ echo 'NA';}?>
                            

                                                            

                            </div>

                        </div>
                        <div class="col-lg-4">

                            <div class="form-group">

                                <label>Way Slip with Load :</label>

                              <?php if($fetch->way_slip_load!=''){?>

                                <a href="uploads/toll_document/<?php echo $fetch->way_slip_load;?>" target="_blank">

                              <?php echo $fetch->way_slip_load; ?></a><?php } else{ echo 'NA';}?>
                            

                                                            

                            </div>

                        </div>         <div class="col-lg-4">

                            <div class="form-group">

                                <label>Way Slip without Load :</label>

                              <?php if($fetch->way_slip_wo_load!=''){?>

                                <a href="uploads/toll_document/<?php echo $fetch->way_slip_wo_load;?>" target="_blank">

                              <?php echo $fetch->way_slip_wo_load; ?></a><?php } else{ echo 'NA';}?>
                            

                                                          

                            </div>

                        </div>
                        <div class="col-lg-4">

                            <div class="form-group">

                                <label>Invoice Attachment :</label>

                              <a href="mrn_acceptance_attachment/<?php echo $fetch->mrn_attachment;?>" target="_blank">

                                <?php echo $fetch->mrn_attachment; ?></a>                                

                            </div>

                        </div> 
                        <div class="col-lg-4">

                            <div class="form-group">

                                <label>LR Attachment :</label>

                              <?php if($fetch->lr_attach!=''){?>                              

                                <a href="uploads/toll_document/<?php echo $fetch->lr_attach;?>" target="_blank">

                              <?php echo $fetch->lr_attach; ?></a><?php } else{ echo 'NA';}?>
                            

                                                           

                            </div>

                        </div> 
                        <div class="col-lg-4">

                            <div class="form-group">

                                <label>E-Way Bill Attachment :</label>

                              <?php if($fetch->eway_bill!=''){?>

                                <a href="uploads/toll_document/<?php echo $fetch->eway_bill;?>" target="_blank">

                              <?php echo $fetch->eway_bill; ?></a><?php } else{ echo 'NA';}?> 
                                                           

                            </div>

                        </div>
                    <div class="col-lg-4">

                            <div class="form-group">

                                <label for="Supplier Name">MRN Attachment :</label>

        <?php $sql2 = "SELECT x.* FROM `prj_mrn_attachment` x, `prj_mrn` y  WHERE x.`mrn_id`='$id'  AND y.`id`=x.`mrn_id`  AND x.`status`='1' ";

          $res2 = mysqli_query($con, $sql2);

          if(mysqli_num_rows($res2)>0){

          while($row2 = mysqli_fetch_object($res2)){             

            ?>

            <a href="mrn_attachment/<?php echo $row2->mrn_attach;?>" target="_blank">

          <?php echo $row2->mrn_attach; ?></a><br>
        

        <?php } } ?> 

                            </div>

                        </div>
                        <div class="col-lg-4">

                            <div class="form-group">

                                <label for="Supplier Name">Toll Gate Attachment :</label>

        <?php $sql2 = "SELECT x.* FROM `prj_mrn_toll_attachment` x, `prj_mrn` y  WHERE x.`mrn_id`='$id'  AND y.`id`=x.`mrn_id`";

          $res2 = mysqli_query($con, $sql2);

          if(mysqli_num_rows($res2)>0){

          while($row2 = mysqli_fetch_object($res2)){             

            ?>

            <a href="uploads/toll_document/<?php echo $row2->toll_attach;?>" target="_blank">

          <?php echo $row2->toll_attach; ?></a><br>
        

        <?php } } else{ echo 'NA';}?>

                            </div>

                        </div>
                        <div class="col-lg-4">

                            <div class="form-group">

                                <label for="Supplier Name">Other Attachment :</label>

        <?php $sql2 = "SELECT x.* FROM `prj_mrn_all_attachment` x, `prj_mrn` y  WHERE x.`mrn_id`='$id'  AND y.`id`=x.`mrn_id`";

          $res2 = mysqli_query($con, $sql2);

          if(mysqli_num_rows($res2)>0){

          while($row2 = mysqli_fetch_object($res2)){             

            ?>

            <a href="uploads/toll_document/<?php echo $row2->attach;?>" target="_blank">

          <?php echo $row2->name; ?></a><br>
        

        <?php } } else{ echo 'NA';} ?>

                            </div>

                        </div> 


                </div>

                    <h5 class="fw-bolder border-bottom p-2">MRN Material info:-</h5>

                    <div class="table-responsive">

                    <table class="table table-bordered table-hover" width="100%" border="1" cellpadding="10" cellspacing="0">

                      <thead>

                           <tr class="bg-dark">

                                <th>Sl. No.</th>

                                <th>Materials</th>

                                <th>UOM</th>

                                <th>Quantity Dispatched</th>

                                <th>Quantity Received</th>

                                <th>Short / Excess</th>

                                <th>Attachment</th>

                        </tr>

                      </thead>

                      <?php                         

                        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name` FROM `prj_mrn_material_received` x,`prj_material` y WHERE x.`mrn_matid`=y.`id` AND x.`status` = '1' AND x.`mrn_qty_recv` <> 'No' AND x.`unique_id`=".$fetch->id);

                        $i = 1;

                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>                            

                            <tbody>

                              <tr>

                                <td><?php echo $i; ?></td>

                                <td><?php echo $fetchs->material_name; ?></td>

                                <td><?php echo $fetchs->mrn_uom; ?></td>

                                <td><?php echo $fetchs->mrn_qty_disp; ?></td>

                                <td><?php echo $fetchs->mrn_qty_recv; ?></td>

                                <td><?php echo $fetchs->shrt_excs; ?></td>

                                <td><?php if($fetchs->matrl_attach!=''){?><a href="uploads/toll_document/<?php echo $fetchs->matrl_attach;?>" target="_blank"><img src="images/pdf.png" width="20" height="20"></a><?php } else{echo 'NA';}?></td>

                              </tr>

                            </tbody>

                        <?php

                          $i++; 

                          } ?>
                    

                    </table>
                </div>

               

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                     <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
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
                                    
                                <?php  $unique_id = $_GET['id'];
                                $nm_qry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `prj_mrn_updates` x,`mstr_emp` y WHERE x.`unique_id`='$unique_id' AND x.`updt_by_id`=y.`id` ");


                                $j = 1;

                                while($emp_ft=mysqli_fetch_object($nm_qry)) {?>
                                    <tr>
                                       <td><?php echo $j; ?></td> 
                                       <?php
                                      if ($emp_ft->act_status == '3') {

                                       echo '<td class="fw-bolder text-secondary">RECHECKED</td>';
                                    } else if ($emp_ft->act_status == '6') {

                                       echo '<td class="fw-bolder text-danger">CANCELED</td>';
                                    }else if ($emp_ft->act_status == '4') {

                                       echo '<td class="fw-bolder text-default">HOLD</td>';
                                    } else if ($emp_ft->act_status == '1') {

                                       echo '<td class="fw-bolder text-success">APPROVED</td>';
                                    } else if ($emp_ft->act_status == '10') {

                                       echo '<td class="fw-bolder text-primary">RAISED</td>';
                                    }else{
                                            echo '<td class="fw-bolder text-success">' . $emp_ft->remark . '</td>';
                                      
                                    } ?>                                      
                                       <td><?php echo $emp_ft->fullname; ?></td>
                                       <td><?php echo date('d/m/Y h:i A', strtotime($emp_ft->updt_dt)); ?></td>
                                       <td><?php echo $emp_ft->up_msg; ?></td>
                                       
                                       <td><?php echo $emp_ft->ip_address; ?></td>
                                    </tr>
                                    <?php $j++; } ?>
                                 </tbody>
                              </table>
                           </div>
                                    
                     </div>
                  </div>
               </div>   

                 <!-- //Body Ends Here -->      

                </div>

                <!-- /.row -->
</section>
            </div>

            <!-- /#page-wrapper -->

        <?php require_once('../../new_footer.php'); ?>
        <script type="text/javascript">
   $('#datapdfformat').click(function(){ 
            var divToPrint = document.getElementById("mrnpdf");
            var content = '<html><head><title>MRN Details: Suryam Group</title></head><body><h1 style="text-align:center;">MRN Data</h1>' + divToPrint.outerHTML + '</body></html>';
            var newWin = window.open();
            newWin.document.write(content);
            newWin.document.close();
            newWin.print();
            newWin.close();
        });     

      </script>