<?php include("../../config.php"); ?>


          <legend><h5><b>Item Enquiry Details:-</b></h5></legend>

          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th>Group</th>
                <th>Wattage</th>
                <th>HSN Code</th>
                <th>GST Rate</th>
                <th>Category</th>
                <th>Operations</th>
              </tr>
            </thead>

            <?php  

              $mtid = $_POST['mid'];
              if(isset($_POST['mid'])) { 
                $sql_fetchmt = mysqli_query($con,"SELECT * FROM `prj_item_enq` WHERE `matid` = $mtid AND status='1'");
                $i = 1;

                $fetchmt = mysqli_fetch_object($sql_fetchmt); ?>

                <tbody>
                  <tr>
                    <td>
                      <?php if(isset($fetchmt->mat_group)){ echo $fetchmt->mat_group;}?>
                    </td>
                    <td><?php if(isset($fetchmt->wattage)){ echo $fetchmt->wattage." WP";}?></td>
                    <td><?php if(isset($fetchmt->hsn_code)){ echo $fetchmt->hsn_code;}?></td>
                    <td><?php if(isset($fetchmt->gst_rate)){ echo $fetchmt->gst_rate." %";}?></td>
                    <td>
                      <?php if(isset($fetchmt->category)){ echo $fetchmt->category;}?>
                    </td>
                    <td>
                      <?php
                        $count = mysqli_num_rows($sql_fetchmt);
                        if($count>0){ ?>
                          <a class="btn btn-primary btn-xs" href="enquiry_item.php?id=<?php echo $fetchmt->id; ?>" style="text-decoration: none;">EDIT</a>
                          <a class="btn btn-danger btn-xs" href="view_item_enquiry.php?del_id=<?php echo $fetchmt->id; ?>" style="text-decoration: none;">DELETE</a>
                      <?php  } 
                      ?>
                    </td>
                  </tr>
                </tbody>
              <?php } ?>
          </table>




                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Supplier Name</th>
                            <th>Supplier Address</th>
                            <th>Supplier Mail ID</th>
                            <th>Supplier Contact</th>
                            <th>Pay Conditions</th>
                            <th>Ratings</th>
                            <th>Remarks</th>
                          </tr>
                        </thead>

                        <?php  

                        $mtid = $_POST['mid'];
                        if(isset($_POST['mid'])) { 
                          $sql_fetchm = mysqli_query($con,"SELECT y.*,z.`supplier_name` FROM `prj_item_enq` x, `prj_item_details` y, `prj_supplier` z WHERE x.`matid` = $mtid AND x.`unique_id` = y.`unique_id` AND y.`suplr_id` = z.`id` AND y.`status`='1'");
                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->supplier_name)){ 
                                        echo $fetchm->supplier_name; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->suplr_add)){ 
                                        echo $fetchm->suplr_add; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->suplr_mail)) { 
                                      echo $fetchm->suplr_mail; 
                                      } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->suplr_contact)) { 
                                      echo $fetchm->suplr_contact; 
                                      } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->pay_cndtn)) { 
                                      echo $fetchm->pay_cndtn; 
                                      } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->rating)) { 
                                      echo $fetchm->rating; 
                                      } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->remarks)) { 
                                      echo $fetchm->remarks; 
                                      } 
                                    ?>
                                  </td>
                                </tr>
                              </tbody>
              
                          <?php
                            $i++; 
                            } } ?>
                          </table>
                        