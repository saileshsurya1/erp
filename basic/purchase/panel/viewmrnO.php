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
                           <a class="alert-success border-0" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>
                           <a onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-lg"></i></a>
                        </span>
                     </h5>
                </div> 
                <!-- /.col-lg-12 -->
            </div>
    <?php   

    $id=$_GET['id'];

     $result = mysqli_query($con,"SELECT x.*,y.`inventory_name`,z.`supplier_name`,a.`fullname`, c.`organisation` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`mstr_emp` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`rspnb_prsn_id`=a.`id` AND x.`godwn_id` = y.`id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND x.`status`='1' AND x.`id`=".$id);
        $fetch = mysqli_fetch_object($result);

    ?>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <div id="mrnpdf">
                <fieldset>
                    <legend>
                      <h5><b>Basic:-</b></h5>
                    </legend> 
                    <div class="col-lg-12">

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Date">Order Date :</label>

                                <?php echo date('d/m/Y' , strtotime($fetch->ordr_dt)); ?>

                            </div>

                        </div>

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Supplier Name">Supplier Name :</label>

                                <?php echo $fetch->supplier_name; ?>

                            </div>

                        </div>
               </div>

              <div class="col-lg-12">

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Date">Invoice No. :</label>

                                <?php echo $fetch->inv_no; ?>                                

                            </div>

                        </div>

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Supplier Name">Godown Name :</label>

                                <?php echo $fetch->inventory_name; ?>                                  

                            </div>

                        </div>

               </div>

                <div class="col-lg-12">

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Date">Contact No. :</label>

                                <?php echo $fetch->dispatch_cntact_no; ?>                                

                            </div>

                        </div>

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Supplier Name">Arrival Date :</label>

                                <?php echo date('d/m/Y' , strtotime($fetch->arrival_dte)); ?>
                            </div>

                        </div>
               </div>

                <div class="col-lg-12">

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Date">MRN No. :</label>

                                <?php echo $fetch->mrn_no; ?>                                

                            </div>

                        </div>

                <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Supplier Name">MRN Date :</label>

                                <?php echo date('d/m/Y' , strtotime($fetch->mrn_dte)); ?>

                            </div>

                </div>

            </div>
            <div class="col-lg-12">

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Date">Responsible Person :</label>

                                <?php echo $fetch->fullname; ?>

                            </div>

                        </div>

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Supplier Name">MRN Attachment :</label>

        <?php $sql2 = "SELECT x.* FROM `prj_mrn_attachment` x, prj_mrn y  WHERE x.`mrn_id`='$id'  and y.id=x.mrn_id  and x.status='1' ";

          $res2 = mysqli_query($con, $sql2);

          while($row2 = mysqli_fetch_object($res2)){ 

            if($row2->mrn_attach!=''){

            ?>

            <a href="mrn_attachment/<?php echo $row2->mrn_attach;?>" target="_blank">

          <?php echo $row2->mrn_attach; ?></a><br>
        

        <?php } } ?>            

            <!--<a href="mrn_acceptance_attachment/<?php //echo $fetch->mrn_attachment;?>" target="_blank">

          <?php echo $fetch->mrn_attachment; ?></a>-->

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-12">

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label>Invoice Attachment :</label>

                              <a href="mrn_acceptance_attachment/<?php echo $fetch->mrn_attachment;?>" target="_blank">

                                <?php echo $fetch->mrn_attachment; ?></a>                                

                            </div>

                        </div>
                        <div class="col-lg-6">

                            <div class="form-group">

                                <label>Organisation :</label>

                              

                                <?php echo $fetch->organisation; ?>                              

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

                </fieldset><br>
                <fieldset>

                    <legend><h5><b>MRN Material info:-</b></h5></legend>

                    <div class="table-responsive">

                    <table class="table table-bordered table-hover">

                      <thead>

                           <tr class="bg-dark">

                                <th>Sl. No.</th>

                                <th>Materials</th>

                                <th>UOM</th>

                                <th>Quantity Dispatched</th>

                                <th>Quantity Received</th>

                                <th>Short / Excess</th>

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

                              </tr>

                            </tbody>

                        <?php

                          $i++; 

                          } ?>
                    

                    </table>
                </div>

                </fieldset>
</div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                     <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
                     </div>
                     <!-- /.panel-heading -->
                     <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-success">
                                       <th style="width: 73px;">Sl.NO</th>                                       
                                       <th>By</th>
                                       <th>Date</th>
                                       <th>Message</th>
                                       <th>Device ID</th>
                                       <th>IP Address</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    
                                <?php  $unique_id = $fetch->id;

                                $nm_qry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `prj_mrn_updates` x,`mstr_emp` y WHERE x.`unique_id`='$unique_id' AND x.`updt_by_id`=y.`id` ");


                                $j = 1;

                                while($emp_ft=mysqli_fetch_object($nm_qry)) {?>
                                    <tr>
                                       <td><?php echo $j; ?></td>                                       
                                       <td><?php echo $emp_ft->fullname; ?></td>
                                       <td><?php echo date('d/m/Y h:i A', strtotime($emp_ft->updt_dt)); ?></td>
                                       <td><?php echo $emp_ft->up_msg; ?></td>
                                       <td></td>
                                       <td><?php echo $emp_ft->ip_address; ?></td>
                                    </tr>
                                    <?php $j++; } ?>
                                 </tbody>
                              </table>
                           </div>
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
            var content = '<html><head><titleMRN Details: Suryam Group</title></head><body><h1 style="text-align:center;">MRN Data</h1>' + divToPrint.outerHTML + '</body></html>';
            var newWin = window.open();
            newWin.document.write(content);
            newWin.document.close();
            newWin.print();
            newWin.close();
        });

     

      </script>