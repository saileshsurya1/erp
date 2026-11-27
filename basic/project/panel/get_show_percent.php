<?php include("../../config.php"); ?>
<?php
	$vid = $_POST['vid'];
	$sid = $_POST['sid'];
	$hab_nm = $_POST['hab_nm'];
    $zi = $_POST['zi'];
	if(isset($_POST['vid'])) { $k = 0; ?>

<div class="accordion" style="margin-top: 20px;">
    <fieldset>

        <a data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $zi; ?>" style="color: brown; text-decoration: none;"><h6><b>WORK PERCENT DETAILS</b>  <span><i class="fa fa-arrow-down"></i></span></h6></a>

    </fieldset>

    <div id="collapse<?php echo $zi; ?>" class="panel-collapse collapse">
        <!-- <div class="col-lg-12"> -->

            <fieldset>
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Sl. No</th>
                            <th>Date</th>
                            <th>Work Percent</th>
                            <th>Work Value</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <?php

                $sql_fetchs = mysqli_query($con,"SELECT date(created_on) as cdt, work_percent,work_value,work_remark FROM `prj_dpr_subwork` WHERE habitat = '$hab_nm' AND sub_work = '$sid' AND vendor_name = $vid ");

                $i = 1;
                

                while ($row = mysqli_fetch_object($sql_fetchs)) {
                  
              ?>

                        <tbody>
                            <tr>
                                <td>
                                    <?php echo $i; ?>
                                </td>
                                <td>
                                	<?php echo $row->cdt; ?>
                                		
                                </td>
                                <td>
                                	<?php echo $row->work_percent; ?>
                                		
                                </td>
                                <td>
                                    <?php echo $row->work_value; ?>
                                        
                                </td>
                                <td>
                                    <?php echo $row->work_remark; ?>
                                        
                                </td>
                            </tr>
                        </tbody> 

                        <?php $i++;} ?>
                </table>
            </fieldset>
        <!-- </div> -->
    </div>
</div>
				
					
					
<?php $k++; } ?>


