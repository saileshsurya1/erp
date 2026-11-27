<?php require_once('../auth.php');?>
<?php require_once('../config.php'); ?>

<?php
  
  $project_search = $_POST['project_search'];
  $sub_search = $_POST['sub_search'];
  if($project_search != '' && $sub_search == ''){ ?>
  <?php
  $data = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' AND  x.pname LIKE '%$project_search%'");
  
  $i=1;

  while($fetch=mysqli_fetch_object($data))

      {
?>



<tr>  
                        <td><?php echo $i; ?></td> 
                        <!--Column for project-->
                        <td>
                            <?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->xid."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
                                
                            </td>
                        <!--Column for subproject-->
                       <td>
                            <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->yid."'AND status='1'");

                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
                                
                            </td>
                        <!--Column for total units-->
                        <td><?php 
                        $unit = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid  FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '".$fetch->xid."' AND y.sp_name = '".$fetch->yid."' ");
                        if(mysqli_num_rows($unit) > 0)
                        {
                         $last_no = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid ,sum(z.qty) as zqty FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '".$fetch->xid."' AND y.sp_name = '".$fetch->yid."' ");
                         
                         $fetch_u = mysqli_fetch_object($last_no);
                         echo $fetch_u->zqty;
                         $unit = $fetch_u->zqty;
                     }
                     else {
                        $qty = mysqli_query($con,"SELECT *,id as zid,SUM(raise_unit) as untall FROM `main_prj_add` WHERE `project_id` = '$fetch->xid' AND `subprj_id` = '$fetch->yid'");
                       if(mysqli_num_rows($qty) > 0)
                       {
                                     
                             $fetch_u = mysqli_fetch_object($qty);
                             echo $fetch_u->untall;
                             $unit = $fetch_u->qty;
                             //echo 0;
                      }
                      else{
                        $unit = 0;
                      }
                         }
                         ?></td>
                         <td>
                         <?php 
                            $prj_of = mysqli_query($con,"SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             echo $f_prj_of;
                             ?>
                         </td>
                         <td><?php 
                            $prj_bn = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                             echo $f_prj_bn;
                             ?></td>
                         <td><a href="list_ben_off.php?p_id=<?php echo $fetch->xid;?>&sub_id=<?php echo $fetch->yid;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>Assign Contacts</b></a></td>
                        </tr>

								<?php $i++; } ?>
                              
                                <?php }else if($project_search == '' && $sub_search != ''){?>
                                    <?php
  $data = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' AND y.spname LIKE '%$sub_search%'");
  
  $i=1;

  while($fetch=mysqli_fetch_object($data))

      {
?>



<tr>  
                        <td><?php echo $i; ?></td> 
                        <!--Column for project-->
                        <td>
                            <?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->xid."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
                                
                            </td>
                        <!--Column for subproject-->
                       <td>
                            <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->yid."'AND status='1'");

                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
                                
                            </td>
                        <!--Column for total units-->
                        <td><?php 
                        $unit = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid  FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '".$fetch->xid."' AND y.sp_name = '".$fetch->yid."' ");
                        if(mysqli_num_rows($unit) > 0)
                        {
                         $last_no = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid ,sum(z.qty) as zqty FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '".$fetch->xid."' AND y.sp_name = '".$fetch->yid."' ");
                         
                         $fetch_u = mysqli_fetch_object($last_no);
                         echo $fetch_u->zqty;
                         $unit = $fetch_u->zqty;
                     }
                     else {
                        $qty = mysqli_query($con,"SELECT *,id as zid,SUM(raise_unit) as untall FROM `main_prj_add` WHERE `project_id` = '$fetch->xid' AND `subprj_id` = '$fetch->yid'");
                       if(mysqli_num_rows($qty) > 0)
                       {
                                     
                             $fetch_u = mysqli_fetch_object($qty);
                             echo $fetch_u->untall;
                             $unit = $fetch_u->qty;
                            // echo 0;
                      }
                      else{
                        $unit = 0;
                      }
                         }
                         ?></td>
                         <td>
                         <?php 
                            $prj_of = mysqli_query($con,"SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             echo $f_prj_of;
                             ?>
                         </td>
                         <td><?php 
                            $prj_bn = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                             echo $f_prj_bn;
                             ?></td>
                         <td><a href="list_ben_off.php?p_id=<?php echo $fetch->xid;?>&sub_id=<?php echo $fetch->yid;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>Assign Contacts</b></a></td>
                        </tr>

								<?php $i++; } ?>
                                <?php }else if($project_search != '' && $sub_search != ''){?>
                                    <?php
  $data = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' 
  AND y.spname LIKE '%$sub_search%' AND x.pname LIKE '%$project_search%'");
  
  $i=1;

  while($fetch=mysqli_fetch_object($data))

      {
?>



<tr>  
                        <td><?php echo $i; ?></td> 
                        <!--Column for project-->
                        <td>
                            <?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->xid."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
                                
                            </td>
                        <!--Column for subproject-->
                       <td>
                            <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->yid."'AND status='1'");

                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
                                
                            </td>
                        <!--Column for total units-->
                        <td><?php 
                        $unit = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid  FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '".$fetch->xid."' AND y.sp_name = '".$fetch->yid."' ");
                        if(mysqli_num_rows($unit) > 0)
                        {
                         $last_no = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid ,sum(z.qty) as zqty FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '".$fetch->xid."' AND y.sp_name = '".$fetch->yid."' ");
                         
                         $fetch_u = mysqli_fetch_object($last_no);
                         echo $fetch_u->zqty;
                         $unit = $fetch_u->zqty;
                     }
                     else {
                        $qty = mysqli_query($con,"SELECT *,id as zid,SUM(raise_unit) as untall FROM `main_prj_add` WHERE `project_id` = '$fetch->xid' AND `subprj_id` = '$fetch->yid'");
                       if(mysqli_num_rows($qty) > 0)
                       {
                                     
                             $fetch_u = mysqli_fetch_object($qty);
                             echo $fetch_u->untall;
                             $unit = $fetch_u->qty;
                             //echo 0;
                      }
                      else{
                        $unit = 0;
                      }
                         }
                         ?></td>
                         <td>
                         <?php 
                            $prj_of = mysqli_query($con,"SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             echo $f_prj_of;
                             ?>
                         </td>
                         <td><?php 
                            $prj_bn = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                             echo $f_prj_bn;
                             ?></td>
                         <td><a href="list_ben_off.php?p_id=<?php echo $fetch->xid;?>&sub_id=<?php echo $fetch->yid;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>Assign Contacts</b></a></td>
                        </tr>

								<?php $i++; } ?>
                                <?php } ?>