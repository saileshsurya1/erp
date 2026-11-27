<?php include("../../config.php"); ?>


                      <legend><h5><b>PO Details:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>PO No</th>
                            <th>PO Date</th>
                            <th>PO Value</th>
                            <th>Supplier Name</th>
                            <!-- <th>Operations</th> -->
                          </tr>
                        </thead>

                        <?php  

                        $prjid = $_POST['prid'];
                        $subid = $_POST['sid'];
                        if(isset($_POST['prid'])) { 
                          $sql_fetchm = mysqli_query($con,"SELECT y.*,DATE(y.created_on) as apprv_date,y.id as po_id FROM `prj_po_order` y WHERE y.prj_id = $prjid AND y.`sp_id` = $subid AND y.approve = '1'");

                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->po_no)){ 
                                        echo $fetchm->po_no; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->apprv_date)){ 
                                        echo $fetchm->apprv_date; 
                                    } ?>
                                  </td>

                                  <td>
                                    <?php 
                                      if (isset($fetchm->total_sum_all)){ 
                                        echo "Rs. " .$fetchm->total_sum_all; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->supl_name)){ 
                                        echo $fetchm->supl_name; 
                                    } ?>
                                  </td>

                                  <!-- <td>
                                    <a class="btn btn-success btn-xs" href="purchase_order.php?id=<?php //echo $fetchm->po_id; ?>" style="text-decoration: none;">PRINT PO</a>
                                  </td> -->
                                  
                                </tr>
                              </tbody>
              
                          <?php
                            $i++; 
                            } } ?>
                          </table>
                        