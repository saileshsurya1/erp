<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RESCO Device List : Suryam Group</title>
    <!-- Bootstrap Core CSS -->
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../../css/timeline.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="../../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!-- Data tables-->
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>

    <!--//Clock-->

    <script>
    $(document).ready(function(){
      startclock ();
    })
    </script>
    <script>
      $(document).ready(function(){
        //Pagination numbers
        $('#dlrtbl, #dlrtbl1').DataTable({
        "pagingType": "simple_numbers"
        });
      });
    </script>
  </head>
  <body>
    <div id="wrapper">
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
         <?php require_once('../../header.php'); // include Header Portion ?>
         <?php require_once('../../menu.php'); // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header">Device List</h4>
            <?php $sessionid=$_SESSION['ERP_SESS_ID']; ?>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <div class ="row">
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="height: 40px;">
                <button onClick='javascript:location.href="resco_add_device.php"' class="btn btn-success" style="font-weight: bold;">ADD DEVICE</button>
              </div>
              <div class="panel-body">
                <!-- uy -->
                <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix">
                    <div style="margin-left:20px;" id="tabs_div">
                      <ul class="nav nav-tabs" style="font-weight: bold">
                        <li class="active"><a href="#all" data-toggle="tab">
                          <?php
                            $result = mysqli_query($con,"SELECT COUNT(id) AS all_count FROM `resco_device_details` WHERE status ='1' ORDER BY id DESC ");
                            $total_results = mysqli_fetch_object($result);
                            ?>
                            All (<?php echo $total_results->all_count; ?>)</a>
                        </li>

                        <li><a href="#pending" data-toggle="tab">
                          <?php 
                            $peding_stg = '';
                            // $admin_1stapvl = array("89","74"); //89-ajeet kumar singh 74-sushant sir 
                            // $admin_2ndapvl = array("456"); //456-Gopal ji mishra
                            $admin_1stapvl = array("489");  // deepika biswal
                            $admin_2ndapvl = array("615"); //615=jogasish sir 
                            if (in_array($sessionid, $admin_1stapvl)) {
                              $peding_stg .= " AND x.`apval_status` IN ('0') ";
                            }
                            else if (in_array($sessionid, $admin_2ndapvl)) {
                              $peding_stg .= " AND x.`apval_status` IN ('1') ";
                            }
                            else{
                              $peding_stg .= "AND x.created_by='$sessionid' AND `apval_status` IN ('0','1')";
                            }
                            $result = mysqli_query($con,"SELECT COUNT(x.id) AS peding_count FROM `resco_device_details` x WHERE x.status='1' ".$peding_stg." ORDER BY x.id DESC");
                            $total_results = mysqli_fetch_object($result);
                               
                            if($peding_stg!=''){
                              $total = $total_results->peding_count;
                            }else{
                              $total = 0;
                            }
                          ?>
                          Pendings (<?php echo $total; ?>)</a>
                        </li>
                        

                        <li><a href="#recheck" data-toggle="tab">
                          <?php
                          $result = mysqli_query($con,"SELECT COUNT(id) AS rechek_count FROM `resco_device_details` WHERE status='1' AND created_by='$sessionid' AND `apval_status` IN ('3','5') ORDER BY `id` DESC");
                            $total_results = mysqli_fetch_object($result); ?>
                            
                          Recheck (<?php echo $total_results->rechek_count; ?>)</a>
                        </li>
                        <li><a href="#approve" data-toggle="tab">
                          <?php
                          $result = mysqli_query($con,"SELECT COUNT(id) AS apvl_count FROM `resco_device_details` WHERE status='1' AND `apval_status` IN ('2') ORDER BY `id` DESC");
                            $total_results = mysqli_fetch_object($result); ?>
                          Approve (<?php echo $total_results->apvl_count; ?>)</a>
                        </li>
                        <li><a href="#rejct" data-toggle="tab">
                          <?php
                          $result = mysqli_query($con,"SELECT COUNT(id) AS rejct_count FROM `resco_device_details` WHERE `apval_status` IN ('4','6') ORDER BY `id` DESC");
                          $total_results = mysqli_fetch_object($result); ?>
                          Reject (<?php echo $total_results->rejct_count; ?>)</a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div class="panel-body">
                    <div class="tab-content">
                      <!---------Start All ----------->
                      <div class="tab-pane fade in active" id="all">
                        <div class="table-responsive">
                          <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SlNO</th>
                                <th>Project</th>
                                <th>SubProject</th>
                                <th>Billing Milestone</th>
                                <th>Category</th>
                                <th>Device Name</th>
                                <th>Unit Key</th>
                                <td>Status</td>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php 
                              $result = mysqli_query($con,"SELECT x.*, y.pname, z.spname,d.unit AS unt_nm FROM `resco_device_details` x 
                                  LEFT JOIN prj_project y ON x.project = y.id 
                                  LEFT JOIN prj_subproject z ON x.sub_project = z.id
                                  LEFT JOIN `resco_prjdetails` d ON x.unit = d.id  
                                  WHERE x.status ='1' ORDER BY x.id DESC ");
                              $i= '0';
                              if(mysqli_num_rows($result) > 0)
                              {
                                while($fetch = mysqli_fetch_object($result))
                                {
                                  $i++; 
                                ?>
                                <tr> 
                                  <td><?php echo $i; ?></td> 
                                  <td><?php echo $fetch->pname; ?> </td>
                                  <td><?php echo $fetch->spname; ?></td>
                                  <td><?php echo $fetch->unt_nm;?></td>
                                  <td><?php echo $fetch->category;?></td>
                                  <td><?php echo $fetch->device_name;?></td>
                                  <td><?php echo $fetch->device_key;?></td>
                                  <td>
                                    <?php
                                    $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->aproval_by'");
                                    $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                    $emp_fullname = $ftch_empnm->fullname;

                                    if($fetch->apval_status == '0')
                                    {
                                     
                                      echo "<i style=color:#FF8C00;>Pending With DEEPIKA BISWAL</i> ";
                                    }
                                    if($fetch->apval_status == '1')
                                    {
                                      echo "<i style=color:#DAA520;>Pending With JOGASHISH BARIK</i>";
                                    }
                                    if($fetch->apval_status == '2')
                                    {
                                      echo "<i style=color:#008000;><b>Approved With " . $emp_fullname . " </b></i>";
                                    }
                                    if($fetch->apval_status == '3')
                                    {
                                      echo "<i style=color:#025a56;>Recheck With " . $emp_fullname . "</i>";
                                    }
                                    if($fetch->apval_status == '4')
                                    {
                                      echo "<i style=color:red;>Reject With " . $emp_fullname . "</i>";
                                    }
                                    if($fetch->apval_status == '5')
                                    {
                                      echo "<i style=color:#025a56;>Recheck With " . $emp_fullname . "</i>";
                                    }
                                    if($fetch->apval_status == '6')
                                    {
                                      echo "<i style=color:red;>Reject With " . $emp_fullname . "</i>";
                                    }
                                    ?>
                                  </td>
                                  <td>
                                    <a href="resco_device_view.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a>
                                    <?php //if($fetch->apval_status=='0' && $fetch->created_by==$sessionid) { ?>
                                    <a href="resco_add_device.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" >Update</a>
                                   <?php //} ?>
                                  </td>
                                </tr>
                                <?php 
                                }
                              } ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------End All----->
                      <!----Start Pending----->
                      <div class="tab-pane" id="pending">
                        <div class="table-responsive">
                          <table id="dlrtbl1" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SlNO</th>
                                <th>Project</th>
                                <th>SubProject</th>
                                <th>Billing Milestone</th>
                                <th>Category</th>
                                <th>Device Name</th>
                                <th>Unit Key</th>
                                <td>Status</td>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php 
                              $result = mysqli_query($con,"SELECT x.*, y.pname, z.spname,d.unit AS unt_nm FROM `resco_device_details` x 
                                  LEFT JOIN prj_project y ON x.project = y.id 
                                  LEFT JOIN prj_subproject z ON x.sub_project = z.id
                                  LEFT JOIN `resco_prjdetails` d ON x.unit = d.id 
                                  WHERE x.status ='1' ".$peding_stg." ORDER BY x.id DESC ");
                              $i= '0';
                              if(mysqli_num_rows($result) > 0)
                              {
                                while($fetch = mysqli_fetch_object($result))
                                {
                                  $i++; 
                                ?>
                                <tr> 
                                  <td><?php echo $i; ?></td> 
                                  <td><?php echo $fetch->pname; ?> </td>
                                  <td><?php echo $fetch->spname; ?></td>
                                  <td><?php echo $fetch->unt_nm;?></td>
                                  <td><?php echo $fetch->category;?></td>
                                  <td><?php echo $fetch->device_name;?></td>
                                  <td><?php echo $fetch->device_key;?></td>
                                  <td>
                                    <?php 
                                    $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->aproval_by'");
                                    $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                    $emp_fullname = $ftch_empnm->fullname;

                                    if($fetch->apval_status == '0')
                                    {
                                      echo "<i style=color:#FF8C00;>Pending With DEEPIKA BISWAL</i> ";
                                    }
                                    if($fetch->apval_status == '1')
                                    {
                                      echo "<i style=color:#DAA520;>Pending With JOGASHISH BARIK</i>";
                                    }
                                    ?>
                                  </td>
                                  <td>
                                    <a href="resco_device_view.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a>
                                    <?php if($fetch->apval_status=='0' && $fetch->created_by==$sessionid) {?>
                                    <a href="resco_add_device.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" >Update</a>
                                   <?php } ?>
                                  </td>
                                </tr>
                                <?php 
                                }
                              } ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------End Pending----->

                      <!----Start Recheck----->
                      <div class="tab-pane" id="recheck">
                        <div class="table-responsive">
                          <table id="dlrtbl1" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SlNO</th>
                                <th>Project</th>
                                <th>SubProject</th>
                                <th>Billing Milestone</th>
                                <th>Category</th>
                                <th>Device Name</th>
                                <th>Unit Key</th>
                                <td>Status</td>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php
                              $result = mysqli_query($con,"SELECT x.*, y.pname, z.spname,d.unit AS unt_nm FROM `resco_device_details` x 
                                  LEFT JOIN prj_project y ON x.project = y.id 
                                  LEFT JOIN prj_subproject z ON x.sub_project = z.id
                                  LEFT JOIN `resco_prjdetails` d ON x.unit = d.id 
                                  WHERE x.status ='1' AND x.created_by='$sessionid' AND x.apval_status IN ('3','5') ORDER BY x.id DESC "); 
                              $i= '0';
                              if(mysqli_num_rows($result) > 0)
                              {
                                while($fetch = mysqli_fetch_object($result))
                                {
                                  $i++; 
                                ?>
                                <tr> 
                                  <td><?php echo $i; ?></td> 
                                  <td><?php echo $fetch->pname; ?> </td>
                                  <td><?php echo $fetch->spname; ?></td>
                                  <td><?php echo $fetch->unt_nm;?></td>
                                  <td><?php echo $fetch->category;?></td>
                                  <td><?php echo $fetch->device_name;?></td>
                                  <td><?php echo $fetch->device_key;?></td>
                                  <td>
                                    <?php
                                    $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->aproval_by'");
                                    $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                    $emp_fullname = $ftch_empnm->fullname;

                                    if($fetch->apval_status == '3')
                                    {
                                      echo "<i style=color:#025a56;>Recheck With " . $emp_fullname . "</i>";
                                    }
                                    if($fetch->apval_status == '5')
                                    {
                                      echo "<i style=color:#025a56;>Recheck With " . $emp_fullname . "</i>";
                                    }
                                    
                                    ?>
                                  </td>
                                  <td>
                                    <a href="resco_device_view.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a>
                                    <?php if(($fetch->apval_status=='3' || $fetch->apval_status=='5') && $fetch->created_by==$sessionid) { ?>
                                    <a href="resco_add_device.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" >Update</a>
                                   <?php } ?>
                                  </td>
                                </tr>
                                <?php 
                                }
                              } ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------End Recheck-----> 
                      <!----Start Approve----->
                      <div class="tab-pane" id="approve">
                        <div class="table-responsive">
                          <table id="dlrtbl1" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SlNO</th>
                                <th>Project</th>
                                <th>SubProject</th>
                                <th>Billing Milestone</th>
                                <th>Category</th>
                                <th>Device Name</th>
                                <th>Unit Key</th>
                                <td>Status</td>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php 
                              $result = mysqli_query($con,"SELECT x.*, y.pname, z.spname,d.unit AS unt_nm FROM `resco_device_details` x 
                                  LEFT JOIN prj_project y ON x.project = y.id 
                                  LEFT JOIN prj_subproject z ON x.sub_project = z.id 
                                  LEFT JOIN `resco_prjdetails` d ON x.unit = d.id
                                  WHERE x.status ='1' AND x.apval_status IN ('2') ORDER BY x.id DESC ");
                              $i= '0';
                              if(mysqli_num_rows($result) > 0)
                              {
                                while($fetch = mysqli_fetch_object($result))
                                {
                                  $i++; 
                                ?>
                                <tr> 
                                  <td><?php echo $i; ?></td> 
                                  <td><?php echo $fetch->pname; ?> </td>
                                  <td><?php echo $fetch->spname; ?></td>
                                  <td><?php echo $fetch->unt_nm;?></td>
                                  <td><?php echo $fetch->category;?></td>
                                  <td><?php echo $fetch->device_name;?></td>
                                  <td><?php echo $fetch->device_key;?></td>
                                  <td>
                                    <?php
                                    $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->aproval_by'");
                                    $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                    $emp_fullname = $ftch_empnm->fullname;

                                    if($fetch->apval_status == '2')
                                    {
                                      echo "<i style=color:#008000;><b>Approved With " . $emp_fullname . " </b></i>";
                                    }
                                    ?>
                                  </td>
                                  <td>
                                    <a href="resco_device_view.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a>
                                  </td>
                                </tr>
                                <?php 
                                }
                              } ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------End Approve-----> 
                      <!----Start Reject----->
                      <div class="tab-pane" id="rejct">
                        <div class="table-responsive">
                          <table id="dlrtbl1" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SlNO</th>
                                <th>Project</th>
                                <th>SubProject</th>
                                <th>Billing Milestone</th>
                                <th>Category</th>
                                <th>Device Name</th>
                                <th>Unit Key</th>
                                <td>Status</td>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php 
                              $result = mysqli_query($con,"SELECT x.*, y.pname, z.spname,d.unit AS unt_nm FROM `resco_device_details` x 
                                  LEFT JOIN prj_project y ON x.project = y.id 
                                  LEFT JOIN prj_subproject z ON x.sub_project = z.id
                                  LEFT JOIN `resco_prjdetails` d ON x.unit = d.id 
                                  WHERE x.status ='1' AND x.apval_status IN ('4','6') ORDER BY x.id DESC ");
                              $i= '0';
                              if(mysqli_num_rows($result) > 0)
                              {
                                while($fetch = mysqli_fetch_object($result))
                                {
                                  $i++; 
                                ?>
                                <tr> 
                                  <td><?php echo $i; ?></td> 
                                  <td><?php echo $fetch->pname; ?> </td>
                                  <td><?php echo $fetch->spname; ?></td>
                                  <td><?php echo $fetch->unt_nm;?></td>
                                  <td><?php echo $fetch->category;?></td>
                                  <td><?php echo $fetch->device_name;?></td>
                                  <td><?php echo $fetch->device_key;?></td>
                                  <td>
                                    <?php
                                    $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->aproval_by'");
                                    $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                    $emp_fullname = $ftch_empnm->fullname;
                                    
                                    if($fetch->apval_status == '4')
                                    {
                                      echo "<i style=color:red;>Reject With " . $emp_fullname . "</i>";
                                    }
                                    if($fetch->apval_status == '6')
                                    {
                                      echo "<i style=color:red;>Reject With " . $emp_fullname . "</i>";
                                    }
                                    ?>
                                  </td>
                                  <td>
                                    <a href="resco_device_view.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a>
                                  </td>
                                </tr>
                                <?php 
                                }
                              } ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------End Reject----->                                  
                                                    
                   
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
      <!-- /row ends here -->
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../../footer.php'); ?>
    </div>
    <!-- /#wrapper -->
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->   
    <script src="../../js/startmin.js"></script>
  </body>
</html>
<script>
  
   // $(function(){
   //  $("a[data-toggle='tab']").click(function() {
   //    alert($(this).attr("id"));
   // });
  //}); 
  /////////////////////////////
    // $(function () {
    //   $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
    //   //var target = $(e.target).attr("href");
    //   var target = $(this).attr("href");
    //   alert(target);
    //   });
    // });

    ////////////////////////////

//     $( "#tabs_div" ).tabs({
//    select: function(event, ui) {
//         if(ui.index == myTabIndex) {
//             $.post(URL, function(data){
//               ...
//             });
//         }
//    }
// });
 
</script>