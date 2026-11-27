<?php include("../../config.php"); ?>
<?php
$siid = $_POST['s_id'];
$prid = $_POST['pid'];
if(isset($_POST['s_id']) && $_POST['pid']) { ?>

<fieldset>
                      <legend><h5><b>Consumption Report:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Sub Work</th>
                            <th>Material Name</th>
                            <th>UOM</th>
                            <th>Supplier</th>
                            <th>Quantity</th>
                            <th>Tech Specs</th>
                            <th>Use Material Qty</th>
                            <th>Damage Material Qty</th>
                            <th>Total Consumption Qty</th>
                          </tr>
                        </thead>

                <?php   
                  $sql_fetch_con = mysqli_query($con,"SELECT a.* FROM `prj_consumption_report_details` a, `prj_consumption_report_project` b, `prj_order` c WHERE c.id= $prid AND b.project_name = c.project_name AND b.site_name= $siid AND a.unique_id=b.unique_id");

                  
                  $i = 1;

                          while ($fetchcon = mysqli_fetch_object($sql_fetch_con)) {
                           
                            ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td><?php if (isset($fetchcon->sub_work)) { echo $fetchcon->sub_work; } ?></td>
                                  <td><?php if (isset($fetchcon->material_name)) { echo $fetchcon->material_name; } ?></td>
                                  <td><?php if (isset($fetchcon->uom)) { echo $fetchcon->uom; } ?></td>
                                  <td><?php if (isset($fetchcon->supplier)) { echo $fetchcon->supplier; } ?></td>
                                  <td><?php if (isset($fetchcon->quantity)) { echo $fetchcon->quantity; } ?></td>
                                  <td><?php if (isset($fetchcon->tech_spec)) { echo $fetchcon->tech_spec; } ?></td>
                                  <td><?php if (isset($fetchcon->use_material_qty)) { echo $fetchcon->use_material_qty; } ?></td>
                                  <td><?php if (isset($fetchcon->damage_material_qty)) { echo $fetchcon->damage_material_qty; } ?></td>
                                  <td><?php if (isset($fetchcon->total_consumption_qty)) { echo $fetchcon->total_consumption_qty; } ?></td>
                                </tr>
                              </tbody>
                          
                              <?php
                                $i++; 
                              } ?>
                          </table>
                        </fieldset>
                        <?php } ?>