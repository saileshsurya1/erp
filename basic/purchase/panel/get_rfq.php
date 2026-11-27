<?php include("../../config.php"); ?>


                      <legend><h5><b>CS Details:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>RFQ No</th>
                            <th>RFQ Date</th>
                            <th>CS Date</th>
                            <th>CS Approved Date</th>
                            <th>PO No</th>
                            <th>Operations</th>
                          </tr>
                        </thead>

                        <?php  

                        $prjid = $_POST['prid'];
                        $subid = $_POST['sid'];
                        if(isset($_POST['prid'])) { 
                          $sql_fetchm = mysqli_query($con,"SELECT x.rfq_no,DATE(x.created_on) as rfq_date,x.id as rfq_id,y.*,DATE(y.created_on) as apprv_date,y.id as po_id FROM `prj_rfq` x, `prj_po_order` y WHERE x.prj_id = $prjid AND x.`sp_id` = $subid AND x.rfq_no = y.rfq_no");

                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->rfq_no)){ 
                                        echo $fetchm->rfq_no; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->rfq_date)){ 
                                        echo $fetchm->rfq_date; 
                                    } ?>
                                  </td>

                                  <?php
                                    $sql_fetchcs = mysqli_query($con,"SELECT DATE(y.created_on) as cs_date FROM `prj_rfq` x, `prj_quotation` y WHERE x.prj_id = $prjid AND x.`sp_id` = $subid AND x.rfq_no = y.rfq_no AND y.rfq_no = $fetchm->rfq_no AND (y.approve = '1' OR y.approve = '2' OR y.approve = '3') ");

                                    $fetchcs = mysqli_fetch_object($sql_fetchcs);

                                  ?>

                                  <td>
                                    <?php 
                                      if (isset($fetchcs->cs_date)){ 
                                        echo $fetchcs->cs_date; 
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
                                      if (isset($fetchm->po_no)){ 
                                        echo $fetchm->po_no; 
                                    } ?>
                                  </td>

                                  <td>
                                    <a class="btn btn-success btn-xs" href="purchase_order.php?id=<?php echo $fetchm->po_id; ?>" style="text-decoration: none;">VIEW</a>
                                  </td>
                                  
                                </tr>
                              </tbody>
              
                          <?php
                            $i++; 
                            } } ?>
                          </table>
                        