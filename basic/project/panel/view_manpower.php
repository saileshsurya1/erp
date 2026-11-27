<?php include("../../config.php"); ?>
<?php
$siid = $_POST['s_id'];
$prid = $_POST['pid'];
if(isset($_POST['s_id']) && $_POST['pid']) { ?>


            <fieldset>
                      <legend><h5><b>Assigned Manpower Details:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>List of Manpower Work</th>
                            <th>Type of Work</th>
                            <th>Quantity</th>
                          </tr>
                        </thead>

                        <?php   
                          
                          $sql_fetchm = mysqli_query($con,"SELECT z.`mname`, a.`type_of_work`, x.`quantity` FROM `prj_manpower_work_assign` x, `prj_manpower_person_assign` y, `prj_manpower` z, `prj_manpower_tow` a WHERE y.`project_id`= $prid AND y.`site_name` = $siid AND x.`unique_id` = y.`unique_id` AND x.`list_of_work` = z.`id` AND x.`type_of_work` = a.`id`");
                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->mname)){ 
                                        echo $fetchm->mname; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->type_of_work)) { 
                                      echo $fetchm->type_of_work; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->quantity)) { 
                                      echo $fetchm->quantity; } 
                                    ?>
                                  </td>
                                </tr>
                              </tbody>
                          <?php
                            $i++; 
                            } ?>
                          </table>

                          <?php   
                          
                          $sql_fetchm = mysqli_query($con,"SELECT x.*,y.fullname FROM `prj_manpower_person_assign` x, `mstr_emp` y WHERE x.`project_id`= $prid AND x.`site_name` = $siid AND x.project_manager = y.id");
                         
                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>

                            <div class="col-lg-12" style="border: 2px solid #2e5f77;">
                              <div class="col-lg-4">
                                <h5><b>Project Manager :</b> <?php if (isset($fetchm->fullname)) { echo $fetchm->fullname; } ?></h5>
                              </div>
                              <?php
                                $sql_fetchname = mysqli_query($con,"SELECT x.*,y.fullname FROM `prj_manpower_person_assign` x, `mstr_emp` y WHERE x.`project_id`= $prid AND x.`site_name` = $siid AND x.company_supervisor = y.id");
                                $vname = mysqli_fetch_object($sql_fetchname); 
                              ?>
                              <div class="col-lg-4">
                                <h5><b>Company Supervisor :</b> <?php if (isset($vname->fullname)) { echo $vname->fullname; } ?></h5>
                              </div>
                              <!-- <?php
                                //$sql_fetchname = mysqli_query($con,"SELECT x.*,y.vendor_name FROM `prj_manpower_person_assign` x, `prj_vendor` y WHERE x.`project_id`= $prid AND x.`site_name` = $siid AND x.vendor_supervisor = y.id");
                                //$supname = mysqli_fetch_object($sql_fetchname); 
                              ?>
                              <div class="col-lg-4">
                                <h5><b>Vendor Supervisor :</b> <?php //if (isset($supname->vendor_name)) { echo $supname->vendor_name; } ?></h5>
                              </div> -->
                              <!-- <div class="col-lg-3">
                                <h5><b>Site Incharge :</b> <?php if (isset($fetchm->site_incharge)) { echo $fetchm->site_incharge; } ?></h5>
                              </div> -->
                            </div><br>

                          <?php } ?>
                        </fieldset>
      

          <?php } ?>