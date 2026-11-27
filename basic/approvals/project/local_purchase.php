<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php include('../conditionsformatrix.php'); ?>

<?php require_once('../../project/panel/function.php');

error_reporting(0);

$empid = $_SESSION['ERP_SESS_ID'];



function empname($con,$emp_id){



     $empname = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id'");

            $fthe = mysqli_fetch_object($empname);

            return $fthe->fullname;

 }

 ?>

<!-- Custom CSS -->

<script>

$(document).ready(function() {  

  $('#bmsm').DataTable();





});

</script>

               <div class="tab-pane fade in" id="tab_default2">

                <!-- Body Starts Here -->    

            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>     

                    <div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                            

                                

                            </div>

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped" id="bmsm">

                                        <thead> 

                                            <tr> 

                                                <th>Sl.no</th>

                                                <th>Requisition No</th>

                                                <th>Req Date</th>

                                                <th>Req Type</th>

                                                <th>Placed By</th>

                                                <th>Project Name</th>

                                                <th>Sub Project</th>

                                                <th>BMS Amount</th>

                                                <th>Status</th>

                                                <th>Placed Date</th>

                                                <th>Operations</th>  


                                           

                                            </tr> 

                                        </thead> 

                                        <tbody>



        <?php

          $z = 1;        

        if($_SESSION['ERP_SESS_ID'] == '90' || $_SESSION['ERP_SESS_ID'] == '615' || $_SESSION['ERP_SESS_ID'] == '624') 
        {   


           

              $result =  mysqli_query($con,"SELECT x.*,y.fullname,z.pname,c.spname FROM `prj_local_purchase` x, `mstr_emp` y, `prj_project` z,  `prj_order` b, `prj_subproject` c WHERE x.placed_by = y.id AND x.project_name = b.id AND b.project_name = z.id AND x.sp_id = c.id  AND x.`project_type` = 'EPC' AND x.status='1' AND x.first_stage_aprrove='0' AND x.second_stage_aprrove='0' ORDER BY x.`id`");

          }

           if($_SESSION['ERP_SESS_ID'] == '1') //For Normal

          {

            

         $result =  mysqli_query($con,"SELECT x.*,y.fullname,z.pname,c.spname FROM `prj_local_purchase` x, `mstr_emp` y, `prj_project` z,  `prj_order` b, `prj_subproject` c WHERE x.placed_by = y.id AND x.project_name = b.id AND b.project_name = z.id AND x.sp_id = c.id  AND x.`project_type` = 'EPC' AND x.status='1' AND x.first_stage_aprrove='1' AND x.second_stage_aprrove='0' ORDER BY x.`id`");


          }

       

     while($fetchp = mysqli_fetch_object($result)){

     ?>

         <tr>

                <td><?php echo $z; ?></td> 

                <td><?php echo $fetchp->reqno; ?></td>

                <td><?php echo $fetchp->req_date; ?></td>

                <td>

                  <?php

                    $req_type = $fetchp->req_type;

                    if($req_type == '1'){

                      echo "<b style='color:red;'>Local purchase</b>";

                    }

                    

                  ?>

                </td>

                <td><?php echo $fetchp->fullname; ?></td>

                <td><?php echo $fetchp->pname; ?></td>

                <td><?php echo $fetchp->spname; ?></td>

                <td><?php 

                $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_local_purchase_matrl` x WHERE x.`unique_id` ='$fetchp->unique_id'  AND x.`status`='1'");

                  $tftch = mysqli_fetch_object($sql_fetchs);

                                               echo $tftch->tlvlu;

                 ?></td>

                  <td><?php 

           if($fetchp->first_stage_aprrove == '1' && $fetchp->second_stage_aprrove == '1'){

                      echo "<b style='color:green;'>Approved</b>";

                    }

                      if($fetchp->first_stage_aprrove == '2' || $fetchp->second_stage_aprrove == '2'){

                      echo "<b style='color:orange;'>Recheck</b>";

                    }

                    if($fetchp->first_stage_aprrove == '0' && $fetchp->second_stage_aprrove == '0'){

                      echo "<b style='color:orange;'>Pending</b>";

                    }

                     if($fetchp->first_stage_aprrove == '1' && $fetchp->second_stage_aprrove == '0'){

                      echo "<b style='color:orange;'>PASSED</b>";

                    }

                    if($fetchp->first_stage_aprrove == '3' || $fetchp->second_stage_aprrove == '3'){

                      echo "<b style='color:red;'>Rejected </b>";

                    } 

         ?></td>

                

                <td><?php echo $fetchp->created_on; ?></td>

                <td>

                    <a href="../../basic/project/panel/view_local_purchase.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

             <?php if($fetchp->first_stage_aprrove == '2' || $fetchp->second_stage_aprrove == '2'){

                ?>

                <a href="../../basic/project/panel/local_purchase.php?unique_id=<?php echo $fetchp->unique_id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>

                <?php

                 } ?>

    

                    

                </td>

            </tr> 


<?php $z++; } ?>

<?php // Error Message For Record Not Found.

  if(isset($Error_message))

    {

  echo "<tr align='center'><td colspan='5'> $Error_message </td></tr>";

    }

?>

                                        </tbody>

                                    </table>

                                </div>

                                <!-- /.table-responsive -->

                            </div>

                            <!-- /.panel-body -->

                        </div>

                        <!-- /.panel -->

                    </div>                          

                 <!-- //Body Ends Here -->      

                </div>

<!-- /row ends here -->