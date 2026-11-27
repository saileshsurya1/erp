<?php include("../../config.php"); ?>


          <legend><h5><b>Supplier Enquiry Details:-</b></h5></legend>

<!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                    
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <form method="post" class="form-inline" style="text-align:right;" action="supplierlistdownld_reprt.php"> 
                                    <input type="hidden" name="mtid" value="<?php echo $_POST['mid'];?>" />
                                    <input type="submit" name="supplierdown_treport" value="Download" class="btn btn-warning btn-xs"> 
                                
                                </form>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">


                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Supplier Name</th>
                            <th>Supplier GST No.</th>
                            <th>Supplier Address</th>
                            <th>Supplier Mail ID</th>
                            <th>Supplier Contact</th> 
                            <th>Last Date</th>
                          </tr>
                        </thead>

                        <?php  

                        $mtid = $_POST['mid'];
                        if(isset($_POST['mid'])) {
                        $sql_fetchm = mysqli_query($con,"SELECT p.* FROM (SELECT x.* FROM `prj_cs_quotation` x, `prj_cs_quotation_material` y WHERE y.`matid` = $mtid AND x.`unique_id` = y.`unique_id` AND x.`status`='1' GROUP BY x.`supl_contact` ORDER BY x.`created_on` DESC) AS p GROUP BY p.`supl_mail`");
                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->supl_name)){ 
                                        echo $fetchm->supl_name; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->supl_gst)){ 
                                        echo $fetchm->supl_gst; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->supl_address)){ 
                                        echo $fetchm->supl_address; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->supl_mail)) { 
                                      echo $fetchm->supl_mail; 
                                      } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->supl_contact)) { 
                                      echo $fetchm->supl_contact; 
                                      } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->created_on)) { 
                                      echo date('d/m/Y', strtotime($fetchm->created_on)); 
                                      } 
                                    ?>
                                  </td> 
                                </tr>
                              </tbody>
              
                          <?php
                            $i++; 
                            } } ?>
                          </table>
                          </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->