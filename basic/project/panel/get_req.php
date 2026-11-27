<?php include("../../config.php"); ?>


                      <legend><h5><b>Requisition Details:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Req No</th>
                            <th>Req Date</th>
                            <th>Placed By</th>
                            <th>Approval Date</th>
                            <th>Approved By</th>
                            <th>Operations</th>
                          </tr>
                        </thead>

                        <?php  

                        $prjid = $_POST['prid'];
                        $subid = $_POST['sid'];
                        if(isset($_POST['prid'])) { 
                          $sql_fetchm = mysqli_query($con,"SELECT x.reqno,x.req_date,x.id as req_id,a.approval_date,b.fullname FROM `prj_requisition` x, `prj_order` y, `prj_order_details` z, `prj_req_approval` a, `mstr_emp` b WHERE y.id = x.project_name AND y.`project_name` = $prjid AND z.`sp_name` = $subid AND x.unique_id = a.unique_id AND y.unique_id = z.unique_id AND a.`approved_by` = b.`id`");
                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->reqno)){ 
                                        echo $fetchm->reqno; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->req_date)){ 
                                        echo $fetchm->req_date; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php
                                      $place = mysqli_query($con, "SELECT b.fullname FROM `prj_requisition` x, `prj_order` y, `prj_order_details` z, `mstr_emp` b WHERE y.`project_name` = $prjid AND z.`sp_name` = $subid AND x.reqno = $fetchm->reqno AND x.`placed_by` = b.`id` ");
                                      // echo "SELECT b.fullname FROM `prj_requisition` x, `prj_order` y, `prj_order_details` z, `mstr_emp` b WHERE y.`project_name` = $prjid AND z.`sp_name` = $subid AND x.reqno = $fetchm->reqno AND x.`placed_by` = b.`id`";
                                      $placeby = mysqli_fetch_object($place);

                                      echo $placeby->fullname;
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->approval_date)) { 
                                      echo $fetchm->approval_date; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->fullname)) { 
                                      echo $fetchm->fullname; } 
                                    ?>
                                  </td>
                                  <td>
                                    <a class="btn btn-primary btn-xs" href="view_rfq.php?id=<?php echo $fetchm->req_id; ?>" style="text-decoration: none;">View</a>
                                  </td>
                                </tr>
                              </tbody>
              
                          <?php
                            $i++; 
                            } } ?>
                          </table>
                        