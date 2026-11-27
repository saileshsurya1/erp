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
                        
                    
                         <td>
                         <?php 
                            $prj_of = mysqli_query($con,"SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_of = mysqli_num_rows($prj_of);
                            //  echo $f_prj_of;
                             ?>
                             <a href="tele_caller_contact.php?p_id=<?php echo $fetch->xid;?>&sub_id=<?php echo $fetch->yid;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b><?php echo $f_prj_of;?></b></a>
                         </td>
                         <td>
                         <?php
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             echo $f_prj_of;
                             ?>  
        </td>
        <td>
        <?php
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 0");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             echo $f_prj_of;
                             ?>  
        </td>
             
                         <td><?php 
                            $prj_bn = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                            //  echo $f_prj_bn;
                             ?>
                             <a href="tele_caller_beneficiary.php?p_id=<?php echo $fetch->xid;?>&sub_id=<?php echo $fetch->yid;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b><?php echo $f_prj_bn;?></b></a></td>
                             <td>
                                <?php
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             echo $f_prj_of;
                             ?>     
                             </td>
                         <td>

                         <?php
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 0");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             echo $f_prj_of;
                             ?>
                         </td>
                                                    <tr>

								<?php $i++; } ?>
                              
                                <?php }else if($project_search == '' && $sub_search != ''){?>
                                    <?php
  $data = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1'  AND y.spname LIKE '%$sub_search%'");
  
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
                        
                    
                         <td>
                         <?php 
                            $prj_of = mysqli_query($con,"SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_of = mysqli_num_rows($prj_of);
                            //  echo $f_prj_of;
                             ?>
                             <a href="tele_caller_contact.php?p_id=<?php echo $fetch->xid;?>&sub_id=<?php echo $fetch->yid;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b><?php echo $f_prj_of;?></b></a>
                         </td>
                         <td>
                         <?php
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             echo $f_prj_of;
                             ?>  
        </td>
        <td>
        <?php
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 0");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             echo $f_prj_of;
                             ?>  
        </td>
             
                         <td><?php 
                            $prj_bn = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                            //  echo $f_prj_bn;
                             ?>
                             <a href="tele_caller_beneficiary.php?p_id=<?php echo $fetch->xid;?>&sub_id=<?php echo $fetch->yid;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b><?php echo $f_prj_bn;?></b></a></td>
                             <td>
                                <?php
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             echo $f_prj_of;
                             ?>     
                             </td>
                         <td>

                         <?php
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 0");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             echo $f_prj_of;
                             ?>
                         </td>
                                                    <tr>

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
                        
                    
                         <td>
                         <?php 
                            $prj_of = mysqli_query($con,"SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_of = mysqli_num_rows($prj_of);
                            //  echo $f_prj_of;
                             ?>
                             <a href="tele_caller_contact.php?p_id=<?php echo $fetch->xid;?>&sub_id=<?php echo $fetch->yid;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b><?php echo $f_prj_of;?></b></a>
                         </td>
                         <td>
                         <?php
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             echo $f_prj_of;
                             ?>  
        </td>
        <td>
        <?php
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 0");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             echo $f_prj_of;
                             ?>  
        </td>
             
                         <td><?php 
                            $prj_bn = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                            //  echo $f_prj_bn;
                             ?>
                             <a href="tele_caller_beneficiary.php?p_id=<?php echo $fetch->xid;?>&sub_id=<?php echo $fetch->yid;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b><?php echo $f_prj_bn;?></b></a></td>
                             <td>
                                <?php
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             echo $f_prj_of;
                             ?>     
                             </td>
                         <td>

                         <?php
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 0");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             echo $f_prj_of;
                             ?>
                         </td>
                                                    <tr>

								<?php $i++; } ?>
                                <?php } ?>