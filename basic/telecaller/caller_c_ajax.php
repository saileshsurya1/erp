<script>
$(document).ready(function(){
    $('table tr').click(function(){
        window.location = $(this).attr('src');
        return false;
    });
});
</script>
<style>
        table, th, td {
  border: 1px solid #ddd;;
        }
tr.point { cursor: pointer; }
        </style>
<?php require_once('../auth.php');?>
<?php require_once('../config.php'); ?>
<?php
  
  $project_search = $_POST['project_search'];
  $sub_search = $_POST['sub_search'];
  if($project_search != '' && $sub_search == ''){ ?>

<table class="table table-striped">
                                        <thead> 
										<tr> 
										<th rowspan="3">Sl No</th><th rowspan="3">Project</th> <th rowspan="3">Sub project</th>
                                            <th rowspan="1" colspan="4">Clint</th> <th rowspan="1" colspan="4">Officers</th> 
										</tr> 
                                        <tr> <td>Total</td> <td>Scheduled</td> <td>Comp</td><td>Overdue</td>
										<td>Total</td> <td>Scheduled</td> <td>Comp</td><td>Overdue</td> </tr> 
										</thead> 
                                        <tbody>
  <?php
  $data = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y 
  WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' AND x.pname LIKE '%$project_search%'");
  
  $i=1;

  while($fetch=mysqli_fetch_object($data))

      {
?>



<tr class="point" src="bo_flowup.php?p_id=<?php echo $fetch->xid;?>&sub_id=<?php echo $fetch->yid;?>"> 
												<td class="tableRow"><?php echo $i; ?></td> 
												
												<td class="tableRow">
												<?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->xid."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
												</td> 
                                              
												<td class="tableRow">
												<?php 
                            $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->yid."'AND status='1'");

                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
												</td>
												<!-- Clint start -->
												<td class="tableRow">
												<?php 
                            // $prj_bn = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
                            // `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid");
                            //  $f_prj_bn = mysqli_num_rows($prj_bn);
                            //  echo $f_prj_bn;
                            $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"); 					
                            $fetch1=mysqli_num_rows($result1);
                            echo $fetch1;
                             ?>
												</td>
<td class="tableRow">
<?php 
                            $prj_bn_sc = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date = DATE(NOW()) AND status_update != 1");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;
                             ?>

</td>
<td class="tableRow">
<?php 
                            // $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            // `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date < CURRENT_TIMESTAMP AND status_update = 1");
                            //  $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                            //  echo $f_prj_bn_com;
                            $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND status_update = 1");
                             $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                             echo $f_prj_bn_com;
                             ?>


</td>
<td class="tableRow">
<?php 
                            $prj_bn_ovr = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date < DATE(NOW()) AND status_update = 0");
                             $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                             echo $f_prj_bn_ovr;
                             ?>

</td>
<!-- clint end -->
<!-- officer start -->
<td class="tableRow">
<?php 
                            // $prj_of = mysqli_query($con,"SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                            //  $f_prj_of = mysqli_num_rows($prj_of);
                            //  echo $f_prj_of;
                            $result1 = mysqli_query($con,"SELECT * FROM main_officer_contact WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"); 					
                            $fetch1=mysqli_num_rows($result1);
                            echo $fetch1;
                             ?>
		</td>
<td class="tableRow">

<?php 
                            $prj_bn_sc = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date = DATE(NOW()) AND status_update != 1");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;
                             ?>
</td>
<td class="tableRow">

<?php 
                            $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND status_update = 1");
                             $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                             echo $f_prj_bn_com;
                             ?>
</td>
<td class="tableRow">

<?php 
                            $prj_bn_ovr = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date < DATE(NOW()) AND status_update = 0");
                             $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                             echo $f_prj_bn_ovr;
                             ?>
</td>

<!-- officer end -->





										</tr>

								<?php $i++; } ?>
      </tbody>
      </table>
                                <?php }else if($project_search == '' && $sub_search != ''){?>

                                    <table class="table table-striped">
                                        <thead> 
										<tr> 
										<th rowspan="3">Sl No</th><th rowspan="3">Project</th> <th rowspan="3">Sub project</th>
                                            <th rowspan="1" colspan="4">Clint</th> <th rowspan="1" colspan="4">Officers</th> 
										</tr> 
                                        <tr> <td>Total</td> <td>Scheduled</td> <td>Comp</td><td>Overdue</td>
										<td>Total</td> <td>Scheduled</td> <td>Comp</td><td>Overdue</td> </tr> 
										</thead> 
                                        <tbody>

                                    <?php
  $data = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y 
  WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' AND y.spname LIKE '%$sub_search%'");
  
  $i=1;

  while($fetch=mysqli_fetch_object($data))

      {
?>



<tr class="point" src="bo_flowup.php?p_id=<?php echo $fetch->xid;?>&sub_id=<?php echo $fetch->yid;?>"> 
												<td class="tableRow"><?php echo $i; ?></td> 
												
												<td class="tableRow">
												<?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->xid."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
												</td> 
                                              
												<td class="tableRow">
												<?php 
                            $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->yid."'AND status='1'");

                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
												</td>
												<!-- Clint start -->
												<td class="tableRow">
												<?php 
                            // $prj_bn = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
                            // `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid");
                            //  $f_prj_bn = mysqli_num_rows($prj_bn);
                            //  echo $f_prj_bn;
                            $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"); 					
                            $fetch1=mysqli_num_rows($result1);
                            echo $fetch1;
                             ?>
												</td>
<td class="tableRow">
<?php 
                            $prj_bn_sc = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date = DATE(NOW()) AND status_update != 1");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;
                             ?>

</td>
<td class="tableRow">
<?php 
                            // $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            // `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date < CURRENT_TIMESTAMP AND status_update = 1");
                            //  $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                            //  echo $f_prj_bn_com;
                            $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND status_update = 1");
                             $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                             echo $f_prj_bn_com;
                             ?>


</td>
<td class="tableRow">
<?php 
                            $prj_bn_ovr = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date < DATE(NOW()) AND status_update = 0");
                             $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                             echo $f_prj_bn_ovr;
                             ?>

</td>
<!-- clint end -->
<!-- officer start -->
<td class="tableRow">
<?php 
                            // $prj_of = mysqli_query($con,"SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                            //  $f_prj_of = mysqli_num_rows($prj_of);
                            //  echo $f_prj_of;
                            $result1 = mysqli_query($con,"SELECT * FROM main_officer_contact WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"); 					
                            $fetch1=mysqli_num_rows($result1);
                            echo $fetch1;
                             ?>
		</td>
<td class="tableRow">

<?php 
                            $prj_bn_sc = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date = DATE(NOW()) AND status_update != 1");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;
                             ?>
</td>
<td class="tableRow">

<?php 
                            $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND status_update = 1");
                             $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                             echo $f_prj_bn_com;
                             ?>
</td>
<td class="tableRow">

<?php 
                            $prj_bn_ovr = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date < DATE(NOW()) AND status_update = 0");
                             $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                             echo $f_prj_bn_ovr;
                             ?>
</td>

<!-- officer end -->





										</tr>

								<?php $i++; } ?>

                                <tbody>
      </table>

                                <?php }else if($project_search != '' && $sub_search != ''){?>

                                    <table class="table table-striped">
                                        <thead> 
										<tr> 
										<th rowspan="3">Sl No</th><th rowspan="3">Project</th> <th rowspan="3">Sub project</th>
                                            <th rowspan="1" colspan="4">Clint</th> <th rowspan="1" colspan="4">Officers</th> 
										</tr> 
                                        <tr> <td>Total</td> <td>Scheduled</td> <td>Comp</td><td>Overdue</td>
										<td>Total</td> <td>Scheduled</td> <td>Comp</td><td>Overdue</td> </tr> 
										</thead> 
                                        <tbody>

                                    <?php
  $data = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y 
  WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' AND y.spname LIKE '%$sub_search%' AND x.pname LIKE '%$project_search%'");
  
  $i=1;

  while($fetch=mysqli_fetch_object($data))

      {
?>



<tr class="point" src="bo_flowup.php?p_id=<?php echo $fetch->xid;?>&sub_id=<?php echo $fetch->yid;?>"> 
												<td class="tableRow"><?php echo $i; ?></td> 
												
												<td class="tableRow">
												<?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->xid."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
												</td> 
                                              
												<td class="tableRow">
												<?php 
                            $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->yid."'AND status='1'");

                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
												</td>
												<!-- Clint start -->
												<td class="tableRow">
												<?php 
                            // $prj_bn = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
                            // `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid");
                            //  $f_prj_bn = mysqli_num_rows($prj_bn);
                            //  echo $f_prj_bn;
                            $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"); 					
                            $fetch1=mysqli_num_rows($result1);
                            echo $fetch1;
                             ?>
												</td>
<td class="tableRow">
<?php 
                            $prj_bn_sc = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date = DATE(NOW()) AND status_update != 1");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;
                             ?>

</td>
<td class="tableRow">
<?php 
                            // $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            // `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date < CURRENT_TIMESTAMP AND status_update = 1");
                            //  $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                            //  echo $f_prj_bn_com;
                            $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND status_update = 1");
                             $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                             echo $f_prj_bn_com;
                             ?>


</td>
<td class="tableRow">
<?php 
                            $prj_bn_ovr = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date < DATE(NOW()) AND status_update = 0");
                             $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                             echo $f_prj_bn_ovr;
                             ?>

</td>
<!-- clint end -->
<!-- officer start -->
<td class="tableRow">
<?php 
                            // $prj_of = mysqli_query($con,"SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                            //  $f_prj_of = mysqli_num_rows($prj_of);
                            //  echo $f_prj_of;
                            $result1 = mysqli_query($con,"SELECT * FROM main_officer_contact WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"); 					
                            $fetch1=mysqli_num_rows($result1);
                            echo $fetch1;
                             ?>
		</td>
<td class="tableRow">

<?php 
                            $prj_bn_sc = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date = DATE(NOW()) AND status_update != 1");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;
                             ?>
</td>
<td class="tableRow">

<?php 
                            $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND status_update = 1");
                             $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                             echo $f_prj_bn_com;
                             ?>
</td>
<td class="tableRow">

<?php 
                            $prj_bn_ovr = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date < DATE(NOW()) AND status_update = 0");
                             $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                             echo $f_prj_bn_ovr;
                             ?>
</td>

<!-- officer end -->





										</tr>

								<?php $i++; } ?>
      </tbody>
      <table>
                                <?php } ?>