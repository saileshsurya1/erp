<div class="accordion">
    <fieldset>
        <a data-toggle="collapse" data-parent="#accordion" href="#collapse3" style="color: brown; text-decoration: none;">
            <h5><b>SITE WISE PLANNING DETAILS</b>  <span><i class="fa fa-arrow-down"></i></span></h5>
        </a>
        
        <?php
          $id = $_GET['id'];

          $newfetch = mysqli_query($con,"SELECT x.`unique_id` FROM `prj_site_subwork` x, `prj_ppr_project` y, `prj_site_plan` z, `prj_order` a WHERE y.`id` = $id AND z.`project_name` = a.`project_name` AND a.`project_name` = y.`project_name` AND x.`unique_id` = z.`unique_id` AND x.`status` = '1' ");

          $fetchnewu = mysqli_fetch_object($newfetch);
        ?>

    <!-- <?php if(isset($fetchnewu->unique_id)){ ?>

        <span style="float: right;">
          <a href="site_planning.php?unique=<?php echo $fetchnewu->unique_id; ?>" class="btn btn-warning btn-xs">EDIT SITE PLAN</a>
        </span>
    <?php }else{ ?>
        <span style="float: right;">
          <a href="site_planning.php?unique=<?php echo $fetchnewu->unique_id; ?>" class="btn btn-warning btn-xs" disabled>EDIT SITE PLAN</a>
        </span>
    <?php } ?> -->
    </fieldset>

    <div id="collapse3" class="panel-collapse collapse">
        <!-- <div class="col-lg-12"> -->

            <fieldset>
                <legend>
                    <h5><b>Site Planning:</b></h5>
                </legend>

                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Project Name</th>
                            <th>State</th>
                            <th>District</th>
                            <th>Block</th>
                            <th>Grampanchayat</th>
                            <th>Village</th>
                        </tr>
                    </thead>
                    <?php

                    $prid = $_GET['id'];

                $sit = mysqli_query($con,"SELECT y.`pname`,z.`sname`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename` FROM `prj_site_plan` x, `prj_project` y, `prj_state` z, `prj_district` a, `prj_block` b, `prj_gpanchayat` c, `prj_village` d, `prj_ppr_project` k WHERE k.`id` = $prid AND k.project_name = y.id AND k.project_name = x.project_name AND k.sub_id = x.sub_id AND x.`state` = z.`id` AND x.`district` = a.`id` AND x.`bid` = b.`id` AND x.`gid` = c.`id` AND x.`vid` = d.`id` AND x.`status` = '1'");

                $i = 1;

                while($fet = mysqli_fetch_object($sit)){
                  
              ?>

                        <tbody>
                            <tr>
                                <td>
                                    <?php if (isset($fet->pname)) { echo $fet->pname; } ?>
                                </td>
                                <td>
                                    <?php if (isset($fet->sname)) { echo $fet->sname; } ?>
                                </td>
                                <td>
                                    <?php if (isset($fet->distname)) { echo $fet->distname; } ?>
                                </td>
                                <td>
                                    <?php if (isset($fet->blockname)) { echo $fet->blockname; } ?>
                                </td>
                                <td>
                                    <?php if (isset($fet->gpname)) { echo $fet->gpname; } ?>
                                </td>
                                <td>
                                    <?php if (isset($fet->villagename)) { echo $fet->villagename; } ?>
                                </td>
                            </tr>
                        </tbody>

                        <?php $i++; } ?>
                </table>

                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                          <th>Site Name</th>
                          <th>Quantity</th>
                          <th>Date</th>
                          <th>Sub Work</th>
                          <th>Plan Start Date</th>
                          <th>Plan End Date</th>
                          <th>Actual Start Date</th>
                          <th>Actual End Date</th>
                          <th>Deviation</th>
                          <th>Reason</th>
                          <th>Any Previous Plan</th>
                        </tr>
                    </thead>
                    <?php

                    $prid = $_GET['id'];

                $sit = mysqli_query($con,"SELECT y.*, a.`sub_bms`,b.*, y.`site_name` as snm FROM `prj_site_plan` x, `prj_site_subwork` y, `prj_sub_bms` a, `prj_site_assign` b, `prj_ppr_project` c WHERE x.`unique_id` = y.`unique_id` AND y.`sub_work` = a.`id` AND y.`site_name` = b.`id` AND c.id = $prid AND x.project_name = c.project_name AND x.sub_id = c.sub_id AND y.`status` = '1'");

                $i = 1;

                while($fet = mysqli_fetch_object($sit)){
                      $site = $fet->snm;
                      $sub = $fet->sub_work;
              ?>

                        <tbody>
                            <tr>
                                <td>
                                    <?php if (isset($fet->site_name)) { echo $fet->site_name; } ?>
                                </td>
                                <td>
                                    <?php if (isset($fet->quantity)) { echo $fet->quantity; } ?>
                                </td>
                                <td>
                                    <?php if (isset($fet->sitedate)) { echo $fet->sitedate; } ?>
                                </td>
                                <td>
                                    <?php if (isset($fet->sub_bms)) { echo $fet->sub_bms; } ?>
                                </td>
                                <td>
                                    <?php if (isset($fet->plan_stdate)) { echo $fet->plan_stdate; } ?>
                                </td>
                                <td>
                                    <?php if (isset($fet->plan_enddate)) { echo $fet->plan_enddate; } ?>
                                </td>
                                <td>
                                    <?php if (isset($fet->plan_enddate)) { echo $fet->actual_stdate; } ?>
                                </td>
                                <td>
                                    <?php if (isset($fet->plan_enddate)) { echo $fet->actual_enddate; } ?>
                                </td>
                                <td>
                                    <?php if (isset($fet->plan_enddate)) { echo $fet->deviation; } ?>
                                </td>
                                <td>
                                    <?php if (isset($fet->plan_enddate)) { echo $fet->reason; } ?>
                                </td>
                                <td>
                                    <div class="accordion">
                                      <a data-toggle="collapse" data-parent="#accordion" href="#collapse5-<?php echo $i;?>" style="text-decoration: none;">More Details</a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>

                        <tr>
                            <td colspan='11'>
                                <div id="collapse5-<?php echo $i;?>" class="panel-collapse collapse">
                                  <br>
                                  <div class="col-lg-12">
            <?php

                $datenew = mysqli_query($con, "SELECT * FROM `prj_site_plandate` WHERE `site_name` = $site AND `sub_work` = $sub ");
                    while($fetchdt = mysqli_fetch_object($datenew)){

            ?>

                                        <div class="col-md-4">
                                            <b>Plan Start Date: </b><?php echo $fetchdt->plan_stdate; ?>
                                        </div>
                                        <div class="col-md-4">
                                            <b>Plan End Date: </b><?php echo $fetchdt->plan_enddate; ?>
                                        </div>
                                        <div class="col-md-4">
                                            <b>Reason: </b><?php echo $fetchdt->reason; ?>
                                        </div><br><br>

                                    <?php } ?>
                                  </div>
                                </div>
                            </td>
                        </tr>

                        <?php $i++; } ?>
                </table>
            </fieldset>
        <!-- </div> -->
    </div>
</div>