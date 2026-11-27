<?php include("../../config.php"); ?>

<?php
$id = $_POST['sub_id'];
$pid = $_POST['pid'];
$newi = $_POST['newi'];
$spj_id = $_POST['spj_id'];
//$count = $_POST['row_count'];
//echo $newi;
if(isset($_POST['sub_id'])) { ?>



	<div class="accordion" style="margin-top: 20px;">
    <fieldset>

        <a data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $newi; ?>" style="color: brown; text-decoration: none;"><h6><b>MATERIAL DETAILS</b>  <span><i class="fa fa-arrow-down"></i></span></h6></a>

    </fieldset>

    <div id="collapse<?php echo $newi; ?>" class="panel-collapse collapse">
        <!-- <div class="col-lg-12"> -->

            <fieldset>
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Sl. No</th>
                            <th>Material Name</th>
                            <th>Quantity</th>
                        </tr>
                    </thead>
                    <?php

                $sql_fetchs = mysqli_query($con,"SELECT x.qty,y.material_name,y.id FROM `prj_material_info` x, `prj_material` y , `prj_order` m WHERE (x.sub_work = $id OR x.sub_work_new = $id) AND m.project_name= $pid AND x.sub_id = $spj_id AND m.id = x.project_id AND x.material_name = y.id ");

                $i = 1;

                while ($row = mysqli_fetch_object($sql_fetchs)) {
                  
              ?>

                        <tbody>
                            <tr>
                                <td>
                                    <?php echo $i; ?>
                                </td>
                                <td><?php echo $row->material_name; ?></td>
                                <td><?php echo $row->qty; ?></td>
                            </tr>
                        </tbody> 

                        <?php $i++; } ?>
                </table>
            </fieldset>
        <!-- </div> -->
    </div>
</div>






                        

	<?php } ?>
