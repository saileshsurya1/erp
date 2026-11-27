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
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo totalprocmntReq($con,$sessionid); ?>)</a></li>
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
                        <th>Req Date</th>
                        <th>RESCO Pr No.</th>
                        <th>Project</th>
                        <th>Sub Project</th>
                        <th>Placed By</th>
                        <th>Status</th>
                        <th>ST Date</th>
                        <th>STBY</th>
                        <th>Operation</th>
                       </tr> 
                    </thead>
                    <tbody>
                       <?php
                        $fstapp = array("89"); //89-ajeet kumar singh
                        $sendapp = array("1","12"); //12-akhilesh sir // 1 kk sir 
                        $session_id = $_SESSION['ERP_SESS_ID'];
                        if(in_array($session_id, $fstapp)){
                          $get_apvl = mysqli_query($con,"SELECT * FROM `resco_pr_req` WHERE `status` = '1' AND approval='0' ORDER BY id DESC");
                        }
                        else if(in_array($session_id, $sendapp)){
                          $get_apvl = mysqli_query($con,"SELECT * FROM `resco_pr_req` WHERE `status` = '1' AND approval='1' ORDER BY id DESC ");
                        }
                        $i = 0;
                        if(mysqli_num_rows($get_apvl) > 0)
                        {
                          while($fetch = mysqli_fetch_object($get_apvl))
                          {
                            $i++;
                            ?>
                            <tr>  
                              <td><?php echo $i;?></td> 
                              <td><?php echo $fetch->present_date;?></td> 
                              <td><?php echo $fetch->rescopr_no;?></td> 
                              <td>
                                <?php 
                                $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`= '$fetch->project_id'");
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
                              <td>
                                <?php
                                $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->placed_by'");
                                $fetch_name = mysqli_fetch_object($name);
                                  echo $fetch_name->fullname;
                                ?>
                              </td>
                              <td>
                                <?php 
                                if($fetch->approval == '0')
                                {
                                  echo "<i style=color:#0f6d69;>Pending With Ajeet Kumar Singh</i> ";
                                }
                                if($fetch->approval == '1')
                                {
                                  echo "<i style=color:#0f6d69;>Pending With Kamlesh K Singh,Akhilesh Kumar Singh</i> ";
                                }
                                if($fetch->approval == '2')
                                {
                                  echo "<i style=color:#008000;><b>Approved</b></i>";
                                }
                                if($fetch->approval == '3')
                                {
                                  echo "<i style=color:red;>1st Stage (Reject)</i>";
                                }
                                if($fetch->approval == '4')
                                {
                                  echo "<i style=color:red;>2nd Stage (Reject)</i>";
                                }
                                ?>
                              </td> 
                              <td>
                                <?php if( $fetch->update_date != '0000-00-00'){echo $fetch->update_date;}?>
                              </td>
                              <td>
                                <?php
                                if($fetch->approval!= '0'){
                                  $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->approved_by'");
                                  $fetch_name = mysqli_fetch_object($name);
                                    echo $fetch_name->fullname;
                                }
                                ?>
                              </td>
                              <td>
                                <a href="../resco/resco_panel/pr_detaileddata.php?p_id=<?php echo $fetch->id; ?>&ex=1&pg=pndng" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a>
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