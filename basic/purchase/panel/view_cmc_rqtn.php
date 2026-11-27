<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
      require_once('../../new_header.php');
 ?>
<?php
   $id = $_GET['id'];
   $qry = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`fullname`,b.`organisation`,(select a.`fullname` from `mstr_emp` a WHERE a.`id` = x.`contact_person`) as `c_prsn` FROM `main_pr_req` x,`prj_project` y,`prj_subproject` z,`mstr_emp` a,`prj_organisation` b WHERE x.`placed_by`=a.`id` AND x.`org`=b.`id` AND x.`project_id`=y.`id` AND x.`subprj_id`=z.`id` AND x.`id`=".$id);
   
   $fetch = mysqli_fetch_object($qry);
?>

      <title>CMC Requisition Details: Suryam Group</title>
      <link rel="shortcut icon" href="images/favicon.png" />


      <div id="page-wrapper">
         <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h5 class="alert-success p-3 fw-bolder text-center">CMC Requisition Details
                     <span class="pull-right list_icon">
                        <a href="#" onclick="location.href = document.referrer; return false;"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                     </span>
                     </h5>
               </div>
            </div>
          
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="form-row">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="warranty">Organisation : </label>
                              <?php echo $fetch->organisation; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="warranty">Project : </label>
                              <?php echo $fetch->pname; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="warranty">Sub Project : </label>
                              <?php echo $fetch->spname; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="warranty">Req No. : </label>
                              <?php echo $fetch->cmcpr_no; ?>
                           </div>
                        </div>
                   
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="warranty">Placed By : </label>
                              <?php echo $fetch->fullname; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="warranty">Req Date : </label>
                              <?php echo date('d/m/Y', strtotime($fetch->present_date)); ?>
                           </div>
                        </div>
                  
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="warranty">Shipping Address : </label>
                              <?php echo $fetch->shipping; ?>
                           </div>
                        </div>
                  
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="warranty">Contact Person : </label>
                              <?php echo $fetch->c_prsn; ?>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="warranty">Contact No. : </label>
                              <?php echo $fetch->contact_no; ?>
                           </div>
                        </div>
                  </div>
              
                  <div class="clearfix"></div>
                  <fieldset>
                     <h5 class="border-bottom">
                        <b>Order info:-</b>
                     </h5>
                  <div class="table-responsive">
                     <table class="table table-bordered table-hover">
                        <thead>
                           <tr id="disp" class="bg-dark">
                              <th>Sl. No</th>
                              <th>Material Name</th>
                              <th>UOM</th>
                              <th>HSN</th>
                              <th>Description</th>
                              <th>Qty</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                              $mtqry = mysqli_query($con, "SELECT x.*, y.`material_name` FROM `main_pr_req_detail` x,`prj_material` y WHERE x.`material`=y.`id` AND x.`unique_id`=".$fetch->unique_id);
                              
                              $i=1;
                              while($mtrl_ft = mysqli_fetch_object($mtqry)){
                                                             ?>
                           <tr>
                              <td><?php echo $i; ?></td>
                              <td><?php echo $mtrl_ft->material_name; ?></td>
                              <td><?php echo $mtrl_ft->uom; ?></td>
                              <td><?php echo $mtrl_ft->hsn; ?></td>
                              <td><?php echo $mtrl_ft->description; ?></td>
                              <td><?php echo $mtrl_ft->qty; ?></td>
                           </tr>
                           <?php $i++; } ?>
                        </tbody>
                     </table>
                  </div>
                  </fieldset>
               </div>
            </div>
        
         </section>
      </div>
   <?php require_once('../../new_footer.php'); ?>

