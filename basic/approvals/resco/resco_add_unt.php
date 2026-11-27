<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php //include('../conditionsformatrix.php'); ?>

<?php include('../functions.php'); ?>



<!-- Data tables-->

<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">

<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>



<!-- Custom CSS -->

<link href="../css/startmin.css" rel="stylesheet">



<script>

  $(document).ready(function(){

    //Pagination numbers

    $('#mypend').DataTable({

    "pagingType": "simple_numbers"

    });

  });

</script>

<div class ="row">

  <div class="col-lg-12">

    <div class="panel panel-default">

      <div class="panel-body">

        <!-- uy -->

        <div class="panel tabbed-panel panel-primary">

          <div class="panel-heading clearfix">

            <div style="margin-left:20px;">

              <ul class="nav nav-tabs" style="font-weight: bold">

                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo total_unt($con,$sessionid); ?>)</a></li>

              </ul>

            </div>

          </div>

          <div class="panel-body">

            <div class="tab-content">



              <div class="tab-pane fade active in" id="tab-primary-2">

                <div class="table-responsive">

                  <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">

                    <thead>

                      <tr style="background-color:#a2fc8b;">

                        <th>SlNO</th>

                        <th>Project</th>

                        <th>Sub Project</th>

                        <th>UNIT/BMS</th>

                        <th>Complete Date</th>

                        <th>Status</th>

                        <th>Update</th>

                       </tr> 

                    </thead>

                    <tbody>

                      <?php

                      $fstapp = array("489","615");  // deepika biswal , 615- jogasish barik 

                      $session_id = $_SESSION['ERP_SESS_ID'];;

                      if(in_array($session_id, $fstapp)){

                        $get_unt = mysqli_query($con,"SELECT * FROM `resco_prjdetails` WHERE status ='1' AND apvl_status='0' ORDER BY id DESC");

                      }

                      $i = 0;

                        if(mysqli_num_rows($get_unt) > 0)

                        {

                          while($fetch = mysqli_fetch_object($get_unt))

                          {

                            $i++;

                            ?>

                            <tr> 

                              <td><?php echo $i; ?></td>

                              <td>

                                <?php 

                                $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`= '$fetch->prj_id'");

                                $fetch_prj = mysqli_fetch_object($project);

                                  echo $fetch_prj->pname;?>

                              </td>

                              <td>

                                <?php

                                $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`= '$fetch->subprj_id'");

                                $fetch_subprj = mysqli_fetch_object($sub_project);

                                  echo $fetch_subprj->spname;

                                ?>

                              </td>

                              <td><?php echo $fetch->unit;?></td>

                              <td><?php echo $fetch->comp_date;?></td>

                              <td>

                                <?php

                                  if($fetch->apvl_status=='0'){ echo "<span style='color:#0f6d69'>Pending With DEEPIKA BISWAL,JOGASHISH BARIK</span>"; } 

                                  if($fetch->apvl_status=='1'){ echo "<span style='color:green'>Approved</span>"; } 

                                  if($fetch->apvl_status=='3') { echo "<span style='color:red'>Reject</span>"; }  

                                ?>

                              </td>

                              <td>

                                <a href="../resco/resco_panel/add_detail.php?p_id=<?php echo $fetch->prj_id;?>&sub_id=<?php echo $fetch->subprj_id;?>&types=pendings" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a>

                              </td>

                            </tr>

                            <?php

                          }

                        }

                        ?>

                    </tbody>

                  </table>

                </div>

              </div>



            </div>

          </div>

        </div>

        <!-- uy -->

        <!-- /.table-responsive -->

      </div>

      <!-- panel body ends-->

    </div>

  </div>

</div>

</div>





<!-- /row ends here -->