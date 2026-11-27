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
                <!-- /.row -->
                <div class="row" id="mrnpdf">
                <!-- Body Starts Here -->                   
            
<fieldset> 
                    <legend><h5><b>Basic:</b></h5></legend>
<?php
$id = $_GET['id'];

$mrn_qry = mysqli_query($con,"SELECT x.*,y.`inventory_name`,z.`supplier_name`, c.`organisation`,a.`fullname`, d.`pname`, e.`spname`,  b.`prj_id`, b.`transporter`, b.`dispatch_from`, b.`consgnmnt_no`, b.`unique_id` as trnId  FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `prj_dispatch` b, `prj_organisation` c,`mstr_emp` a, `prj_project` d, `prj_subproject` e WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND x.`rspnb_prsn_id`=a.`id` AND d.`id` = b.`prj_id` AND e.`id` = b.`sp_id` AND x.`id`=".$id);

$mrn_ftch = mysqli_fetch_object($mrn_qry);


 ?>
<div class="col-lg-12">
          <div class="col-lg-3">
              <div class="form-group">
                <label for="mrn_no">Organisation</label>
                  <?php echo $mrn_ftch->organisation; ?>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="inv_no">Invoice No.</label>
                  <?php echo $mrn_ftch->inv_no; ?>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label>Supplier Name</label>
                  <?php echo $mrn_ftch->supplier_name; ?>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="inv_no">Godown Name</label>
                  <?php echo $mrn_ftch->inventory_name; ?>
              </div>
            </div>
            <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Date">Receiver Contact No. :</label>

                                <?php echo $mrn_ftch->dispatch_cntact_no; ?>                                

                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Supplier Name">Arrival Date :</label>

                                <?php echo date('d/m/Y' , strtotime($mrn_ftch->arrival_dte)); ?>
                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Supplier Name">Dispatch From :</label>

                                <?php echo $mrn_ftch->dispatch_from; ?>
                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Date">Responsible Person :</label>

                                <?php echo $mrn_ftch->fullname; ?>

                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Date">Project :</label>

                                <?php echo $mrn_ftch->pname; ?>

                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Date">Sub Project :</label>

                                <?php echo $mrn_ftch->spname; ?>

                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Date">BU :</label>

                                <?php $srch_uname=mysqli_query($con,"SELECT y.`unit_name` FROM `module_prj_assignment` x, `module_bsns_unit` y WHERE x.`bsnsunit_id`=y.`id` AND x.`prj_id` = '$mrn_ftch->prj_id' AND x.`status` = '1'");
                            if(mysqli_num_rows($srch_uname)>0){
                                             $uname = mysqli_fetch_object($srch_uname);
                                         $unit_name = $uname->unit_name;
                                     }else{
                                            $unit_name = 'NA';
                                     }

                                      echo $unit_name;?>

                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Date">Zone :</label>

                                <?php $srch_zname=mysqli_query($con,"SELECT y.`zone_name` FROM `module_prj_assignment` x, `module_zone` y WHERE x.`zone_id` =y.`id` AND x.`prj_id` = '$mrn_ftch->prj_id' AND x.`status` = '1'");
                                if(mysqli_num_rows($srch_zname)>0){
                                             $zname = mysqli_fetch_object($srch_zname);
                                             $zone_name = $zname->zone_name;
                                         }else{
                                            $zone_name = 'NA';
                                     } 
                                      echo $zone_name;?>

                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Date">BU Head :</label>

                                <?php $bsnsunit_head = mysqli_query($con, "SELECT z.`fullname` FROM `module_set_position` x, `module_prj_assignment` y,  `mstr_emp` z WHERE x.`abbreviation` = 'BH' AND x.`position`=y.`id` AND y.`prj_id` = '$mrn_ftch->prj_id' AND x.`head_name` = z.`id` AND x.`status` = '1'");
                                if (mysqli_num_rows($bsnsunit_head)>0) {
                                $get = mysqli_fetch_object($bsnsunit_head);
                                
                                    $bushead = $get->fullname;
                                } else {
                                    $bushead = 'NA';
                                }
                ?>

                                <?php echo $bushead; ?>

                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label for="Date">Zone Head :</label>

                                <?php $zone_head = mysqli_query($con, "SELECT z.`fullname` FROM `module_set_position` x, `module_prj_assignment` y,  `mstr_emp` z WHERE x.`abbreviation` = 'ZH' AND x.`position`=y.`id` AND y.`prj_id` = '$mrn_ftch->prj_id' AND x.`head_name` = z.`id` AND x.`status` = '1'");
                                if (mysqli_num_rows($zone_head)>0) {
                                        $get = mysqli_fetch_object($zone_head);
                                        
                                            $zonehd = $get->fullname;
                                        } else {
                                            $zonehd = 'NA';
                                        }
                ?>

                                <?php echo $zonehd; ?>

                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label>Transporter :</label>

                              

                                <?php if($mrn_ftch->transporter!=''){echo $mrn_ftch->transporter;} else{echo 'NA';} ?>                              

                            </div>

                        </div>
                        <div class="col-lg-3">

                            <div class="form-group">

                                <label>LR No :</label>

                              

                                <?php if($mrn_ftch->consgnmnt_no!=''){echo $mrn_ftch->consgnmnt_no;} else{echo 'NA';} ?>                              

                            </div>

                        </div>
                        <div class="col-lg-3">

                                <div class="form-group">

                                    <label>Transit No. :</label>

                                  

                                    <?php if($mrn_ftch->trnId!=''){ echo $mrn_ftch->trnId;} else{echo 'NA';} ?>                              

                                </div>

                            </div>
</div>
<?php $po_no = array();
                              $pr_no = array();
                                    $po_qry = mysqli_query($con, "SELECT y.`pr_no`, y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$mrn_ftch->inv_no' AND x.`suplr_name_id` = '$mrn_ftch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$mrn_ftch->unique_id' AND x.`status` = '1' GROUP BY y.`pr_no`");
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
<div class="col-lg-12">

  <div class="table-responsive">
            <table class="table table-bordered table-hover">
                      <thead>
                        <tr class="bg-dark">
                                <th>Sl. No.</th>
                                <th>Materials</th>
                                <th>UOM</th>
                                <th>Quantity Dispatched</th>
                              
                        </tr>
                      </thead>
                <?php
                $id = $_GET['id'];                
				$ftqry = mysqli_query($con, "SELECT z.`modl_id`,z.`uom`,z.`ref_inv_no`,a.`material_name` FROM `prj_mrn` x,`prj_dispatch_initial_po_material` z, `prj_material` a,`prj_dispatch` y WHERE  x.`inv_no` = z.`ref_inv_no` AND x.`suplr_name_id` = y.`suplr_name_id` AND z.`modl_id`=a.`id` AND y.`unique_id`= z.`unique_id` AND y.`ordr_dte`= x.`ordr_dt`  AND z.`dispatched_qty` <> 0 AND x.`id`=".$id." GROUP BY z.`modl_id`"); 
                $i = 1;
while ($fetch= mysqli_fetch_object($ftqry)) {
	
	$inv_mtrl_qry=mysqli_query($con, "SELECT SUM(o.total) as k FROM (SELECT x.`dispatched_qty` AS total FROM `prj_dispatch_initial_po_material` x,`prj_dispatch` z WHERE x.`ref_inv_no` = '".$fetch->ref_inv_no."' AND z.`status`='1' AND x.`unique_id`= z.`unique_id` AND x.`ref_inv_no`= z.`inv_no` AND x.`modl_id` = ".$fetch->modl_id.") AS o") ;
	$disp_qty_qry = mysqli_fetch_object($inv_mtrl_qry);

                 ?>                            
                            <tbody>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><input type="hidden" name="mrn_matid[]" id="mrn_matid" value="<?php echo $fetch->modl_id; ?>"><?php echo $fetch->material_name; ?></td>
                                <td><input type="text" name="mrn_uom[]" id="mrn_uom" value="<?php echo $fetch->uom; ?>" class="form-control" readonly></td>
                                <td><input type="text" name="mrn_qty_disp[]" id="mrn_qty_disp" value="<?php echo $disp_qty_qry->k; ?>" class="form-control" readonly></td>
                              </tr>
                    </tbody>
      <?php $i++ ; }?>
                      </table>

                    </div>               
                </fieldset> 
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