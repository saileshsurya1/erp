<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
      require_once('../../new_header.php');
?>
<?php
   $id = $_GET['p_id'];
    ?>

      <title>Procurement Form: Suryam Group</title>
      <link rel="shortcut icon" href="../../images/favicon.png" />
         <div id="page-wrapper">
            <section class="top-sec">
                  <div class="row">
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h5 class="alert-success p-3 fw-bolder text-center">Procurement Request Details
                     
                       <!-- Body Starts Here -->  
                        <span class="pull-right">
                           <?php
                              if(isset($_GET['ex']))
                              {
                              ?>
                              <a href="javascript:void(0)" onclick="history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                           
                           <?php
                              }
                              else{
                                ?>
                                <a href="javascript:void(0)" onclick="history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                         
                           <?php
                              }
                              ?>
                        </span> 
                        </h5>
                        </div>
                  </div>
                        <?php if(isset($_GET['msg'])) { 
                           $msg = $_GET['msg'];
                           echo "<i style=color:#33D15B;>".$msg."</i>";
                           } ?>
                        <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
                        <?php if(isset($_GET['msger'])) { 
                           $msg = $_GET['msger'];
                           echo "<i style=color:#D71313;>".$msg."</i>";
                           } ?>
                     

                  <div class="row">
                     <?php
                        $query = mysqli_query($con,"SELECT * FROM `resco_pr_req` WHERE  id ='$id'");
                        $fetch = mysqli_fetch_object($query);
                     ?>
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h5 class="border-bottom">
                           <b>Information:</b>
                        </h5>

                        <div class="form-row">
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="serial">Organisation:</label>
                                 <?php if(mysqli_num_rows($query) > 0)
                                    {
                                       $org = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `id`= '$fetch->org'AND status='1'");
                                    $fetch_orj = mysqli_fetch_object($org);
                                    echo $fetch_orj->organisation;
                                    } ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="serial">RESCO Request No:</label>
                                 <?php if(mysqli_num_rows($query) > 0) {echo $fetch->rescopr_no;} ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="serial">Project:</label>
                                 <?php if(mysqli_num_rows($query) > 0) {
                                    $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`= '$fetch->project_id'AND status='1'");
                                    $fetch_prj = mysqli_fetch_object($project);
                                    echo $fetch_prj->pname;
                                    } ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="serial">Sub Project:</label>
                                 <?php if(mysqli_num_rows($query) > 0) {
                                    $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`= '$fetch->subprj_id'AND status='1'");
                                     $fetch_subprj = mysqli_fetch_object($sub_project);
                                     echo $fetch_subprj->spname;
                                    } ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="serial">Placed By:</label>
                                 <?php if(mysqli_num_rows($query) > 0) {
                                    $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->placed_by'AND status='1'");
                                     $fetch_name = mysqli_fetch_object($name);
                                     echo $fetch_name->fullname;
                                    } ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="serial">RESCO Request Date:</label>
                                 <?php if(mysqli_num_rows($query) > 0) {echo date('d/m/Y', strtotime($fetch->present_date));} ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="serial">RESCO Shipping Address:</label>
                                 <?php if(mysqli_num_rows($query) > 0) {echo $fetch->shipping;} ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="serial">RESCO Contact Person:</label>
                                 <?php if(mysqli_num_rows($query) > 0) { $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->contact_person'AND status='1'");
                                    $fetch_name = mysqli_fetch_object($name);
                                    echo $fetch_name->fullname;} ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="serial">RESCO Contact Number:</label>
                                 <?php if(mysqli_num_rows($query) > 0) {echo $fetch->contact_no;} ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="serial">RESCO Request Message:</label>
                                 <?php if(mysqli_num_rows($query) > 0) {echo $fetch->message;} ?>
                              </div>
                           </div>
                        </div>
                     
                         <h5 class="border-bottom">
                           <b>Materials:</b>
                        </h5>
                        <div class="table-responsive">
                           <table class="table table-striped">
                              <thead>
                                 <tr class="bg-dark">
                                    <th >Slno</th>
                                    <th >Material</th>
                                    <th>Description</th>
                                    <th>UOM</th>
                                    <th>HSN</th>
                                    <th>QTY</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                    $query1 = mysqli_query($con,"SELECT * FROM `resco_pr_req_details` WHERE `rel_id` = '$id'");
                                     $i=1;
                                      while ($ftch_req = mysqli_fetch_object($query1))
                                      {
                                        ?>
                                 <tr>
                                    <td  ><?php echo $i; ?></td>
                                    <td >
                                       <?php 
                                          if(mysqli_num_rows($query1)>0)
                                          {
                                          $material = mysqli_query($con,"SELECT * FROM `prj_material` WHERE `id` = '$ftch_req->material'AND status='1'");
                                          $fetch_mat = mysqli_fetch_object($material);
                                          echo $fetch_mat->material_name;
                                          }
                                          ?>
                                    </td>
                                    <td><?php if(mysqli_num_rows($query1)>0){
                                       echo $ftch_req->description ;
                                       } ?></td>
                                    <td><?php if(mysqli_num_rows($query1)>0){
                                       echo $ftch_req->uom ;
                                       } ?></td>
                                    <td><?php if(mysqli_num_rows($query1)>0){
                                       echo $ftch_req->hsn ;
                                       } ?></td>
                                    <td><?php if(mysqli_num_rows($query1)>0){
                                       echo $ftch_req->qty ;
                                       } ?></td>
                                 </tr>
                                 <?php
                                    $i++;
                                    }
                                    
                                     ?>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
            </section>
         </div>
   
      <!-- /#page-wrapper -->
   <?php require_once('../../new_footer.php'); ?>