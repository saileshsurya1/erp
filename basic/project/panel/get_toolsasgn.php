<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$sid = $_POST['sub_id'];
	$bmsi = $_POST['bm_id'];
	$zi = $_POST['nz'];
	if(isset($_POST['p_id'])) { $k = 0; ?>

<div class="accordion" style="margin-top: 20px;">
    <fieldset>

        <a data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $zi; ?>" style="color: brown; text-decoration: none;"><h6><b>MACHINE/TOOLS DETAILS</b>  <span><i class="fa fa-arrow-down"></i></span></h6></a>

    </fieldset>

    <div id="collapse<?php echo $zi; ?>" class="panel-collapse collapse">
        <!-- <div class="col-lg-12"> -->

            <fieldset>
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Sl. No</th>
                            <th>Type</th>
                            <th>Machine/ Tools Name</th>
                            <th>UOM</th>
                            <th>Quantity</th>
                        </tr>
                    </thead>
                    <?php

                $sql_fetchs = mysqli_query($con,"SELECT x.*, a.`toolname` FROM `prj_machinary_tools` x, `prj_order` y, `prj_order_details` z, `prj_tool` a WHERE y.`project_name` = $id AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = $sid AND y.`id` = x.`order_id` AND x.`usedbm` = $bmsi AND x.`toolss` = a.`id` ");

                $i = 1;
                

                while ($row = mysqli_fetch_object($sql_fetchs)) {
                  
              ?>

                        <tbody>
                            <tr>
                                <td>
                                    <?php echo $i; ?>
                                </td>
                                <td>
                                	<?php echo $row->typ; ?>
                                		
                                </td>
                                <td>
                                	<?php echo $row->toolname; ?>
                                		
                                </td>
                                <td>
                                    <?php echo $row->uom; ?>
                                        
                                </td>
                                <td>
                                    <?php echo $row->qty; ?>
                                        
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


