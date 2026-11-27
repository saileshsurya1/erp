<?php include("../../config.php"); ?>
<?php
$siid = $_POST['s_id'];
$prid = $_POST['pid'];
if(isset($_POST['s_id']) && $_POST['pid']) { ?>

<fieldset>
              <legend><h5><b>Material Details info:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Material Name</th>
                            <th>Supplier</th>
                            <th>UOM</th>
                            <th>Quantity</th>
                            <th>Sub Work</th>
                            <th>Basic Amount</th>
                            <th>Total Basic</th>
                            <th>GST %</th>
                            <th>GST Value</th>
                            <th>Total Amount</th>
                            <th>Attachment From Tender</th>
                            <th>More Details</th>
                          </tr>
                        </thead>

                        <?php   
                          
                          
                          $sql_fetchs = mysqli_query($con,"SELECT x.*,y.*,z.*,a.* FROM `prj_material_info` x, `prj_material` y, `prj_supplier` z, `prj_manpower_tow` a WHERE x.site_name = $siid AND x.project_id= $prid AND x.material_name = y.id AND x.supplier = z.id AND x.sub_work = a.id AND x.status='1'");
                          $i = 1;
                          // $fetchs = mysqli_fetch_object($sql_fetchs);

                          while ($fetchs = mysqli_fetch_object($sql_fetchs)) {?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td><?php if (isset($fetchs->material_name)) { echo $fetchs->material_name; } ?></td>
                                  <td><?php if (isset($fetchs->supplier_name)) { echo $fetchs->supplier_name; } ?></td>
                                  <td><?php echo $fetchs->uom; ?></td>
                                  <td><?php echo $fetchs->qty; ?></td>
                                  <td><?php echo $fetchs->type_of_work; ?></td>
                                  <td><?php echo "<b>Rs. " .number_format($fetchs->per_pc)."</b>"; ?></td>
                                  <td><?php echo "<b>Rs. " .number_format($fetchs->total_pc). "</b>"; ?></td>
                                  <td><?php echo $fetchs->gst_percent; ?> %</td>
                                  <td><?php echo "<b>Rs. " .number_format($fetchs->gst_value). "</b>"; ?></td>
                                  <td><?php echo "<b>Rs. " .number_format($fetchs->total_amount). "</b>"; ?></td>
                                  <td><a href="downloadfile.php?id=<?php echo $fetchs->id; ?>&&download_file=<?php echo $fetchs->tender_file; ?>"><?php echo $fetchs->tender_file; ?></a></td>
                                  <td>
                                    <div class="accordion">
                                      <a data-toggle="collapse" data-parent="#accordion" href="#collapse6-<?php echo $i;?>" style="text-decoration: none;">Click For More</a>
                                    </div>
                                  </td>
                                </tr>
                              </tbody>

                              <tr>
                <td colspan='13'>
                  <div id="collapse6-<?php echo $i;?>" class="panel-collapse collapse"><br>
                      <div class="col-lg-6">
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Tech Specs: </b> <?php echo $fetchs->tech_spec;?></p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Tech Requirements: </b> <?php echo $fetchs->tech_req;?></p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Consumption Type: </b> <?php echo $fetchs->consumption;?></p>
                      </div>
                      <div class="col-lg-6">
                        <h5>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Procurement Lead Time:  <?php echo $fetchs->process_time + $fetchs->process_time_to + $fetchs->transport_time ;?> Days</b></h5>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Processing Time: </b> <?php echo $fetchs->process_time;?> Days</p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Processing Time To: </b> <?php echo $fetchs->process_time_to;?> Days</p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Transportation Time: </b> <?php echo $fetchs->transport_time;?> Days</p>
                      </div>
                  </div>
                </td>
              </tr>
                          <?php
                            $i++; 
                            } ?>

                                <tr>
                                  <td colspan="7"><b>Total Material Cost</b></td>
                                  <td colspan="1">
                                    <?php
                                      $results= mysqli_query($con,"SELECT SUM(total_pc) AS totalbasic FROM prj_material_info WHERE `project_id`=$prid AND `site_name` = $siid");
                                      $rowbase = mysqli_fetch_assoc($results); 
                                      $sums = $rowbase['totalbasic'];
                                    ?>
                                      <h5><b></b><?php echo "<b>Rs. " . number_format($sums). "<b>" ?></h5>
                                  </td>
                                  <td colspan="2"></td>
                                  <td colspan="1">
                                    <?php
                                      $resultmat= mysqli_query($con,"SELECT SUM(total_amount) AS total FROM prj_material_info WHERE `project_id`=$prid AND `site_name` = $siid");
                                      $rowto = mysqli_fetch_assoc($resultmat); 
                                      $sumtotal = $rowto['total'];
                                    ?>
                                      <h5><b></b><?php echo "<b>Rs. " .number_format($sumtotal). "</b>" ?></h5>
                                  </td>
                                  <td colspan="2"></td>
                                </tr>
                      
                      </table>
          </fieldset>

          <?php } ?>