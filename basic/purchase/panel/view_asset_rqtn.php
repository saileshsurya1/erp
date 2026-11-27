<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
      require_once '../../new_header.php';
?>
<?php
   $id = $_GET['p_id'];
   
   $qry = mysqli_query($con,"SELECT x.*,y.`pname`,a.`fullname`,b.`organisation`,(select a.`fullname` from `mstr_emp` a WHERE a.`id` = x.`req_by`) as `c_prsn` FROM `aset_pr` x,`prj_project` y,`mstr_emp` a,`prj_organisation` b WHERE x.`req_by`=a.`id` AND x.`organization_id`=b.`id` AND x.`project`=y.`id` AND x.`id`=".$id);
   
   $fetch = mysqli_fetch_object($qry);
   
?>

   <title>ASSET Requisition Details: Suryam Group</title>
     
      <div id="wrapper">
   
         <div id="page-wrapper">
            <section class="top-sec">
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h5 class="alert-success fw-bolder p-3 text-center">
                        ASSET Requisition Details
                     
                  <span class="pull-right">
                     <a href="#" onclick="location.href = document.referrer; return false;"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                  </span>
                  </h5>
                  </div>
               </div>

             

               <div class="row">
                   
                 
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="warranty">Organisation : </label>
                              <?php echo $fetch->organisation; ?>
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="warranty">Project : </label>
                              <?php echo $fetch->pname; ?>
                           </div>
                        </div>
                    
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="warranty">Placed By : </label>
                              <?php echo $fetch->fullname; ?>
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="warranty">Req Date : </label>
                              <?php echo date('d/m/Y h:i A', strtotime($fetch->created_on)); ?>
                           </div>
                        </div>
                     
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="warranty">Contact Person : </label>
                              <?php echo $fetch->c_prsn; ?>
                           </div>
                        </div>
                     </div>
                
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h5 class="fw-bolder border-bottom">Material Details:-</h5>
                   
                     <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                           <thead class="bg-dark">
                              <tr id="disp">
                                 <th>Sl. No</th>
                                 <th>Material Name</th>
                                 <th>UOM</th>
                                 <th>Description</th>
                                 <th>Qty</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php
                                 $mtqry = mysqli_query($con, "SELECT x.*, y.`material_name` FROM `aset_pr_detail` x,`prj_material` y WHERE x.`aset_name`=y.`id` AND x.`last_id`=".$fetch->id);
                                 
                                 $i=1;
                                 while($mtrl_ft = mysqli_fetch_object($mtqry)){
                                                                ?>
                              <tr>
                                 <td><?php echo $i; ?></td>
                                 <td><?php echo $mtrl_ft->material_name; ?></td>
                                 <td><?php echo $mtrl_ft->uom; ?></td>
                                 <td><?php echo $mtrl_ft->description; ?></td>
                                 <td><?php echo $mtrl_ft->qty; ?></td>
                              </tr>
                              <?php $i++; } ?>
                           </tbody>
                        </table>
                     </div>
                 </div>
                  <!-- //Body Ends Here -->      
               </div>
            </section>
         </div>

      </div>
<?php require_once('../../new_footer.php'); ?>