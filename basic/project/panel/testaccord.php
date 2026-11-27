<?php require_once('../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<div class="accordion">
          <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse4" style="color: brown; text-decoration: none;">Manpower Details</a>
            </legend>
          </fieldset>
          <div id="collapse4" class="panel-collapse collapse">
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
                          
                          $sql_fetchm = mysqli_query($con,"SELECT * FROM `prj_manpower_tow` WHERE `project_id`= $id");
                          $i = 1;
                          
                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->list_of_work)){ 
                                        echo $fetchm->list_of_work; 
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
                        </fieldset>
          </div>
        </div>