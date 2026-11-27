<?php include("../../config.php"); ?>


                      <legend><h5><b>Quotation Details:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Quotation No</th>
                            <th>Supplier Name</th>
                            <th>Date Of Quotation</th>
                            <th>Operations</th>
                          </tr>
                        </thead>

                        <?php  

                        $prjid = $_POST['prid'];
                        $reid = $_POST['rid'];
                        if(isset($_POST['prid'])) { 
                          $sql_fetchm = mysqli_query($con,"SELECT * FROM `prj_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1'");
                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->quote_no)){ 
                                        echo $fetchm->quote_no; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->supl_name)){ 
                                        echo $fetchm->supl_name; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->created_on)) { 
                                      
                                      $dt=new DateTime($fetchm->created_on);
                                      echo $dt->format('Y-m-d'); 
                          
                                      } 
                                    ?>
                                  </td>
                                  <td>
                                    <a class="btn btn-primary btn-xs" href="view_quote.php?id=<?php echo $fetchm->id; ?>" style="text-decoration: none;">View</a>
                                  </td>
                                </tr>
                              </tbody>
              
                          <?php
                            $i++; 
                            } } ?>
                          </table>
                        