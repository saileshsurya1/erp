<?php require_once('../auth.php');?>
<?php require_once('../config.php');?>

<?php
  $from_date = $_POST['fr_date'];
  $u_id = $_POST['name_s'];
  $too_date = $_POST['todate'];
   ?>
   <?php
   if($from_date != '' && $too_date != '' && $u_id == ''){


    $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y 
    WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' ORDER BY x.id"); 
            
$i=1;
while($fetch=mysqli_fetch_object($result))
    {
?>
                                     <tr class="point" src="pj_report2.php?p_id=<?php echo $fetch->xid;?>&sub_id=<?php echo $fetch->yid;?>"> 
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
                        //                         $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						// nxt_date BETWEEN '$from_date' AND '$too_date' AND nxt_date < '$too_date' AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
						//  $f_prj_bn = mysqli_num_rows($prj_bn);
                        //  echo $f_prj_bn;
                        $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"); 					
                                     $fetch1=mysqli_num_rows($result1);
                                     echo $fetch1;
                         ?>
												</td>
<td class="tableRow">
<?php 
                            $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND nxt_date = '$too_date'
                            AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                             echo $f_prj_bn;
                             ?>

</td>
<td class="tableRow">
<?php 
                           $prj_bn_c = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                           `status_update` = 1 AND nxt_date BETWEEN '$from_date' AND '$too_date' AND nxt_date <= '$too_date'
                           AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                            $f_prj_bn_c = mysqli_num_rows($prj_bn_c);
                            echo $f_prj_bn_c;
                             ?>


</td>
<td class="tableRow">
<?php 
                            $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND nxt_date <= '$too_date'
                            AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                             echo $f_prj_bn;
                             ?>

</td>
<!-- clint end -->
<!-- officer start -->
<td class="tableRow">
<?php 
                            // $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            // nxt_date BETWEEN '$from_date' AND '$too_date' AND nxt_date < '$too_date'
                            // AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                            //  $f_prj_of = mysqli_num_rows($prj_of);
                            //  echo $f_prj_of;
                            $result1 = mysqli_query($con,"SELECT * FROM main_officer_contact WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"); 					
                                       $fetch1=mysqli_num_rows($result1);
                                       echo $fetch1;
                             ?>
		</td>
<td class="tableRow">

<?php 
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                             nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND nxt_date = '$too_date'
                             AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                              $f_prj_of = mysqli_num_rows($prj_of);
                              echo $f_prj_of;
                             ?>
</td>
<td class="tableRow">

<?php 
                            $prj_of_c = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `status_update` = 1 AND nxt_date BETWEEN '$from_date' AND '$too_date' AND nxt_date <= '$too_date'
                            AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_of_c = mysqli_num_rows($prj_of_c);
                             echo $f_prj_of_c;
                             ?>
</td>
<td class="tableRow">

<?php 
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                             nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND nxt_date <= '$too_date'
                             AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                              $f_prj_of = mysqli_num_rows($prj_of);
                              echo $f_prj_of;
                             ?>
</td>

<!-- officer end -->





										</tr>
<?php $i++; } ?>



   <?php }else if($from_date != '' && $too_date != '' && $u_id != ''){


$result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y 
WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' AND x.id = $u_id ORDER BY x.id"); 
        
$i=1;
while($fetch=mysqli_fetch_object($result))
{
?>
                                 <tr class="point" src="pj_report2.php?p_id=<?php echo $fetch->xid;?>&sub_id=<?php echo $fetch->yid;?>"> 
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
                        //                         $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						// nxt_date BETWEEN '$from_date' AND '$too_date' AND nxt_date < '$too_date' AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
						//  $f_prj_bn = mysqli_num_rows($prj_bn);
                        //  echo $f_prj_bn;
                        $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"); 					
                                     $fetch1=mysqli_num_rows($result1);
                                     echo $fetch1;
                         ?>
												</td>
<td class="tableRow">
<?php 
                            $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND nxt_date = '$too_date'
                            AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                             echo $f_prj_bn;
                             ?>

</td>
<td class="tableRow">
<?php 
                           $prj_bn_c = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                           `status_update` = 1 AND nxt_date BETWEEN '$from_date' AND '$too_date' AND nxt_date <= '$too_date'
                           AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                            $f_prj_bn_c = mysqli_num_rows($prj_bn_c);
                            echo $f_prj_bn_c;
                             ?>


</td>
<td class="tableRow">
<?php 
                            $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND nxt_date <= '$too_date'
                            AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                             echo $f_prj_bn;
                             ?>

</td>
<!-- clint end -->
<!-- officer start -->
<td class="tableRow">
<?php 
                            // $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            // nxt_date BETWEEN '$from_date' AND '$too_date' AND nxt_date < '$too_date'
                            // AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                            //  $f_prj_of = mysqli_num_rows($prj_of);
                            //  echo $f_prj_of;
                            $result1 = mysqli_query($con,"SELECT * FROM main_officer_contact WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"); 					
                                       $fetch1=mysqli_num_rows($result1);
                                       echo $fetch1;
                             ?>
		</td>
<td class="tableRow">

<?php 
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                             nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND nxt_date = '$too_date'
                             AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                              $f_prj_of = mysqli_num_rows($prj_of);
                              echo $f_prj_of;
                             ?>
</td>
<td class="tableRow">

<?php 
                            $prj_of_c = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `status_update` = 1 AND nxt_date BETWEEN '$from_date' AND '$too_date' AND nxt_date <= '$too_date'
                            AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_of_c = mysqli_num_rows($prj_of_c);
                             echo $f_prj_of_c;
                             ?>
</td>
<td class="tableRow">

<?php 
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                             nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND nxt_date <= '$too_date'
                             AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                              $f_prj_of = mysqli_num_rows($prj_of);
                              echo $f_prj_of;
                             ?>
</td>

<!-- officer end -->





										</tr>
<?php $i++; } ?>


 <?php  }
   ?>
   <!-- 
            ::Page Nomenclature::

            # Module Name: Telecaller
            # Page Name: pj_report1_ajax.php
            # About Page: Project wish Telecaller report search.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-10-07 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: main_project_flow_ben_history,main_project_flow_contact_history
        -->