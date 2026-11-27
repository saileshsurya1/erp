<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RESCO Value Evaluation : Suryam Group</title>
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
            <h4 class="page-header">Value Evaluation List</h4>
            <?php $sessionid=$_SESSION['ERP_SESS_ID']; ?>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <div class ="row">
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="height: 40px;">
                <button onClick='javascript:location.href="addvalue.php"' class="btn btn-success" style="font-weight: bold;">ADD VALUE</button>
              </div>
              <div class="panel-body">
                <!-- uy -->
                <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix">
                    <div style="margin-left:20px;" id="tabs_div">
                      <ul class="nav nav-tabs" style="font-weight: bold">
                        <li class="active"><a href="#all" data-toggle="tab">
                          <?php
                            $result = mysqli_query($con,"SELECT COUNT(id) AS all_count FROM `resco_valuation_add` WHERE status ='1' ORDER BY id DESC ");
                            $total_results = mysqli_fetch_object($result);
                            // $result1 = mysqli_query($con,"SELECT COUNT(x.id) AS all_count1 FROM `prj_valuation` x LEFT JOIN prj_project y ON x.project_id = y.id LEFT JOIN prj_subproject z ON x.subprj_id = z.id WHERE x.status ='1' AND y.ptype = 'RESCO'  ");
                            // $total_results1 = mysqli_fetch_object($result1); 
                            // $all_count1 = $total_results1->all_count1; 
                            $all_count = $total_results->all_count;
                            ?>
                            All (<?php echo $all_count; ?>)</a>
                        </li>

                        <li><a href="#pending" data-toggle="tab">
                          <?php 
                            $peding_stg = '';
                            $admin_apvl = array("489","615");  // deepika biswal , 615- jogasish barik 
                            if (in_array($sessionid, $admin_apvl)) {
                              $peding_stg .= " AND x.`apvl_status` IN ('0') ";
                            }else{
                              $peding_stg .= "AND x.created_by='$sessionid' AND x.`apvl_status` IN ('0','2')";
                            }
                            $result = mysqli_query($con,"SELECT COUNT(x.id) AS peding_count FROM `resco_valuation_add` x WHERE x.status='1' ".$peding_stg." ORDER BY x.id DESC");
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
                          $result = mysqli_query($con,"SELECT COUNT(id) AS rechek_count FROM `resco_valuation_add` WHERE status='1' AND created_by='$sessionid' AND `apvl_status` IN ('2') ORDER BY `id` DESC");
                            $total_results = mysqli_fetch_object($result); ?>
                            
                          Recheck (<?php echo $total_results->rechek_count; ?>)</a>
                        </li>
                        <li><a href="#approve" data-toggle="tab">
                          <?php
                          $result = mysqli_query($con,"SELECT COUNT(id) AS all_count FROM `resco_valuation_add` WHERE status ='1' AND apvl_status='1' ORDER BY id DESC ");
                          $total_results = mysqli_fetch_object($result);
                          // $result1 = mysqli_query($con,"SELECT COUNT(x.id) AS all_count1 FROM `prj_valuation` x LEFT JOIN prj_project y ON x.project_id = y.id LEFT JOIN prj_subproject z ON x.subprj_id = z.id WHERE x.status ='1' AND y.ptype = 'RESCO'  ");
                          // $total_results1 = mysqli_fetch_object($result1);
                          // $all_count1 = $total_results1->all_count1; 
                          // $totl = $all_count+$all_count1; 
                          ?>
                          Approve (<?php echo $total_results->all_count; ?>)</a>
                        </li>
                        <li><a href="#rejct" data-toggle="tab">
                          <?php
                          $result = mysqli_query($con,"SELECT COUNT(id) AS rejct_count FROM `resco_valuation_add` WHERE `apvl_status` IN ('3') ORDER BY `id` DESC");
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
                                <th>Organization</th>
                                <th>Project</th>
                                <th>SubProject</th>
                                <th>State</th>
                                <th>RESCO Value</th>
                                <th style="display: none;">GST</th>
                                <th style="display: none;">Basic</th>
                                <th style="display: none;">GST Value</th>
                                <th>RESCO Per</th>
                                <th>MODE</th>
                                <th>NO. Of Per </th>
                                <th>Billing Name</th>
                                <td>Status</td>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php
                              $i = 1;
                              $abs = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype = 'RESCO' "); 
                              while($fetch_data = mysqli_fetch_object($abs))
                              {
                                $result1 = mysqli_query($con,"SELECT * FROM resco_valuation_add WHERE `project_id`='$fetch_data->xid' AND `subproject_id` = '$fetch_data->yid' ORDER BY id DESC");
                                //// project valuation start////
                                ///$result = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$fetch_data->xid' AND `subprj_id` = '$fetch_data->yid' ORDER BY id DESC"); 
                                /*while($fetch=mysqli_fetch_object($result))
                                { 
                                  ?>
                                  <tr>  
                                    <td><?php echo $i; ?></td>
                                    <td>
                                      <?php 
                                      $get_org = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `id`='".$fetch->org_nm."' ");
                                      $ftch_org = mysqli_fetch_object($get_org);

                                      echo $org_name = ( $get_org->num_rows > 0 ) ? $ftch_org->organisation : 'NA';
                                      ?>
                                    </td>
                                    <td>
                                      <?php 
                                      $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->project_id."'AND status='1'");
                                      $f_prj_name = mysqli_fetch_object($prj_name);
                                      echo $f_prj_name->pname;
                                      ?>
                                    </td>
                                    <td>
                                      <?php 
                                      $subprj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->subprj_id."'AND status='1'");
                                      $f_subprj_name = mysqli_fetch_object($subprj_name);
                                      echo $f_subprj_name->spname;
                                      ?>
                                    </td>
                                    <td><?php echo $fetch->main_vlu;?></td>
                                    <td style="display: none;"><?php echo $fetch->main_gst;?></td>
                                    <td style="display: none;"><?php echo $fetch->main_basic;?></td>
                                    <td style="display: none;"><?php echo $fetch->main_gst_val;?></td>
                                    <td><?php echo $fetch->main_time;?></td>
                                    <td><?php echo $fetch->select_main_mode;?></td>
                                    <td>
                                      <?php
                                      if($fetch->select_main_mode == 'Monthly')
                                      {
                                        $val = ($fetch->main_time*12)/1;
                                        echo $val;
                                      }  
                                      if($fetch->select_main_mode == 'Quarterly')
                                      {
                                        $val = ($fetch->main_time*12)/3;
                                        echo $val;
                                      }
                                      if($fetch->select_main_mode == 'Half Yearly')
                                      {
                                        $val = ($fetch->main_time*12)/6;
                                        echo $val;
                                      }
                                      if($fetch->select_main_mode == 'Yearly')
                                      {
                                        $val = ($fetch->main_time*12)/12;
                                        echo $val;
                                      }
                                      ?>
                                    </td>
                                    <td><?php echo $fetch->main_bill_name;?></td>
                                    <td>
                                      <?php echo "<span style='color:green'>Approved</span>"; ?>
                                    </td>
                                    <td>
                                      <a href="view_valueevalutn.php?p_id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a>
                                    </td>
                                  </tr>
                                <?php 
                                $i++; 
                                }*/
                                //// project valuation end ////
                                if(mysqli_num_rows($result1) > 0)  
                                {
                             
                                  while($fetch_back=mysqli_fetch_object($result1))
                                  { ?>
                                    <tr> 
                                      <td><?php echo $i; ?></td> 
                                      <td>
                                        <?php
                                        if($fetch_back->org_nm !='') 
                                        {
                                          $get_org = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `id`='".$fetch_back->org_nm."' ");
                                          $ftch_org = mysqli_fetch_object($get_org);

                                          $org_name = ( $get_org->num_rows > 0 ) ? $ftch_org->organisation : 'NA';
                                          echo $org_name; 
                                        }
                                        else{
                                          echo 'NA';
                                        }
                                        ?>
                                      </td>
                                      <td>
                                      <?php 
                                      $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch_back->project_id."'AND status='1'");
                                      $f_prj_name = mysqli_fetch_object($prj_name);
                                      echo $f_prj_name->pname;
                                      ?>
                                      </td>
                                      <td>
                                        <?php 
                                        $subprj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch_back->subproject_id."'AND status='1'");
                                        $f_subprj_name = mysqli_fetch_object($subprj_name);
                                        echo $f_subprj_name->spname;
                                        ?>
                                      </td>
                                      <td>
                                        <?php
                                        if($fetch_back->state_nm !='') 
                                        { 
                                          $get_stat = mysqli_query($con, "SELECT sname FROM `prj_state` WHERE `status`='1' AND `id`='".$fetch_back->state_nm."' ");

                                          $ftchstat = mysqli_fetch_object($get_stat);

                                          $stat_name = ( $get_stat->num_rows > 0 ) ? $ftchstat->sname : 'NA';
                                          echo $stat_name; 
                                        }else{
                                          echo 'NA';
                                        }
                                        ?>
                                      </td>
                                      <td><?php echo $fetch_back->unit_value;?></td>
                                      <td style="display: none;"><?php echo $fetch_back->gst;?></td>
                                      <td style="display: none;"><?php echo $fetch_back->basic_amount;?></td>
                                      <td style="display: none;"><?php echo $fetch_back->gst_amount;?></td>
                                      <td><?php echo $fetch_back->resco_per;?></td>
                                      <td><?php echo $fetch_back->mode;?></td>
                                      <td>
                                        <?php
                                        if($fetch_back->mode == 'Monthly')
                                        {
                                          $val = ($fetch_back->resco_per*12)/1;
                                          echo $val;
                                        }
                                        if($fetch_back->mode == 'Quarterly' )
                                        {
                                          $val = ($fetch_back->resco_per*12)/3;
                                          echo $val;
                                        }
                                        if($fetch_back->mode == 'Half Yearly')
                                        {
                                          $val = ($fetch_back->resco_per*12)/6;
                                          echo $val;
                                        }
                                        if($fetch_back->mode == 'Yearly')
                                        {
                                          $val = ($fetch_back->resco_per*12)/12;
                                          echo $val;
                                        }
                                        ?>
                                      </td>
                                      <td><?php echo $fetch_back->billing_name;?></td>
                                      <td>
                                        <?php
                                        if($fetch_back->approvl_by !='')
                                        {
                                          $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_back->approvl_by' ");
                                          $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                          $emp_fullname = " By " .$ftch_empnm->fullname;
                                        }
                                        else
                                        {
                                          $emp_fullname='';
                                        }
                                        if($fetch_back->apvl_status=='0'){ echo "<span style='color:orange'>Pending With DEEPIKA BISWAL,JOGASHISH BARIK </span>"; } 
                                        if($fetch_back->apvl_status=='1'){ echo "<span style='color:green'>Approved " . $emp_fullname . "</span>"; }
                                        if($fetch_back->apvl_status=='2'){ echo "<span style='color:#025a56'>Recheck " . $emp_fullname . "</span>"; }  
                                        if($fetch_back->apvl_status=='3') { echo "<span style='color:red'>Reject " . $emp_fullname . "</span>"; }  
                                        ?>
                                      </td>
                                      <td>
                                        <a href="view_valueevalutn.php?id=<?php echo $fetch_back->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a>
                                        <?php //if(($fetch_back->apvl_status=='0' || $fetch_back->apvl_status=='2') && $fetch_back->created_by==$sessionid) {?>
                                        <!-- <a href="addvalue.php?p_id=<?php //echo $fetch_back->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" >Update</a> -->
                                       <?php //} ?>
                                      </td>
                                    </tr>
                                  <?php $i++; 
                                  }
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
                                <th>Organization</th>
                                <th>Project</th>
                                <th>SubProject</th>
                                <th>State</th>
                                <th>RESCO Value</th>
                                <th style="display: none;">GST</th>
                                <th style="display: none;">Basic</th>
                                <th style="display: none;">GST Value</th>
                                <th>RESCO Per</th>
                                <th>MODE</th>
                                <th>NO. Of Per </th>
                                <th>Billing Name</th>
                                <td>Status</td>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php 
                              $result = mysqli_query($con,"SELECT x.*, y.pname, z.spname FROM `resco_valuation_add` x 
                                  LEFT JOIN prj_project y ON x.project_id = y.id 
                                  LEFT JOIN prj_subproject z ON x.subproject_id = z.id 
                                  WHERE x.status ='1' ".$peding_stg." ORDER BY id DESC ");
                              $i= '0';
                              if(mysqli_num_rows($result) > 0)
                              {
                                while($fetch = mysqli_fetch_object($result))
                                {
                                  $i++; 
                                ?>
                                <tr> 
                                  <td><?php echo $i; ?></td> 
                                  <td>
                                    <?php
                                    if($fetch->org_nm !='') 
                                    {
                                      $get_org = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `id`='".$fetch->org_nm."' ");
                                      $ftch_org = mysqli_fetch_object($get_org);

                                      $org_name = ( $get_org->num_rows > 0 ) ? $ftch_org->organisation : 'NA';
                                      echo $org_name; 
                                    }
                                    else{
                                      echo 'NA';
                                    }
                                    ?>
                                  </td>
                                  <td><?php echo $fetch->pname; ?> </td>
                                  <td><?php echo $fetch->spname; ?></td>
                                  <td>
                                    <?php
                                    if($fetch->state_nm !='') 
                                    { 
                                      $get_stat = mysqli_query($con, "SELECT sname FROM `prj_state` WHERE `status`='1' AND `id`='".$fetch->state_nm."' ");

                                      $ftchstat = mysqli_fetch_object($get_stat);

                                      $stat_name = ( $get_stat->num_rows > 0 ) ? $ftchstat->sname : 'NA';
                                      echo $stat_name; 
                                    }else{
                                      echo 'NA';
                                    }
                                    ?>
                                  </td>
                                  <td><?php echo $fetch->unit_value;?></td>
                                  <td style="display:none;"><?php echo $fetch->gst;?></td>
                                  <td style="display: none;"><?php echo $fetch->basic_amount;?></td>
                                  <td style="display:none;"><?php echo $fetch->gst_amount;?></td>
                                  <td><?php echo $fetch->resco_per;?></td>
                                  <td><?php echo $fetch->mode;?></td>
                                  <td>
                                    <?php
                                    if($fetch->mode == 'Monthly')
                                    {
                                      $val = ($fetch->resco_per*12)/1;
                                      echo $val;
                                    }
                                    if($fetch->mode == 'Quarterly' )
                                    {
                                      $val = ($fetch->resco_per*12)/3;
                                      echo $val;
                                    }
                                    if($fetch->mode == 'Half Yearly')
                                    {
                                      $val = ($fetch->resco_per*12)/6;
                                      echo $val;
                                    }
                                    if($fetch->mode == 'Yearly')
                                    {
                                      $val = ($fetch->resco_per*12)/12;
                                      echo $val;
                                    }
                                    ?>
                                  </td>
                                  <td><?php echo $fetch->billing_name;?></td>
                                  <td>
                                    <?php
                                    if($fetch->apvl_status=='0'){ echo "<span style='color:orange'>Pending With DEEPIKA BISWAL,JOGASHISH BARIK</span>"; } 
                                    ?>
                                  </td>
                                  <td>
                                    <a href="view_valueevalutn.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a>
                                    <?php if($fetch->apvl_status=='0' && $fetch->created_by==$sessionid) {?>
                                    <a href="addvalue.php?p_id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" >Update</a>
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
                                <th>Organization</th>
                                <th>Project</th>
                                <th>SubProject</th>
                                <th>state_nm</th>
                                <th>RESCO Value</th>
                                <th style="display: none;">GST</th>
                                <th style="display: none;">Basic</th>
                                <th style="display: none;">GST Value</th>                                
                                <th>RESCO Per</th>
                                <th>MODE</th>
                                <th>NO. Of Per </th>
                                <th>Billing Name</th>
                                <td>Status</td>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php 
                              $result = mysqli_query($con,"SELECT x.*, y.pname, z.spname FROM `resco_valuation_add` x 
                                  LEFT JOIN prj_project y ON x.project_id = y.id 
                                  LEFT JOIN prj_subproject z ON x.subproject_id = z.id 
                                  WHERE x.status ='1' AND x.created_by='$sessionid' AND `apvl_status` IN ('2') ORDER BY id DESC ");
                              $i= '0';
                              if(mysqli_num_rows($result) > 0)
                              {
                                while($fetch = mysqli_fetch_object($result))
                                {
                                  $i++; 
                                ?>
                                <tr> 
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php
                                    if($fetch->org_nm !='') 
                                    {
                                      $get_org = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `id`='".$fetch->org_nm."' ");
                                      $ftch_org = mysqli_fetch_object($get_org);

                                      $org_name = ( $get_org->num_rows > 0 ) ? $ftch_org->organisation : 'NA';
                                      echo $org_name; 
                                    }
                                    else{
                                      echo 'NA';
                                    }
                                    ?>
                                  </td> 
                                  <td><?php echo $fetch->pname; ?> </td>
                                  <td><?php echo $fetch->spname; ?></td>
                                  <td>
                                    <?php
                                    if($fetch->state_nm !='') 
                                    { 
                                      $get_stat = mysqli_query($con, "SELECT sname FROM `prj_state` WHERE `status`='1' AND `id`='".$fetch->state_nm."' ");

                                      $ftchstat = mysqli_fetch_object($get_stat);

                                      $stat_name = ( $get_stat->num_rows > 0 ) ? $ftchstat->sname : 'NA';
                                      echo $stat_name; 
                                    }else{
                                      echo 'NA';
                                    }
                                    ?>
                                  </td>
                                  <td><?php echo $fetch->unit_value;?></td>
                                  <td style="display:none;"><?php echo $fetch->gst;?></td>
                                  <td style="display:none;"><?php echo $fetch->basic_amount;?></td>
                                  <td style="display:none;"><?php echo $fetch->gst_amount;?></td>
                                  <td><?php echo $fetch->resco_per;?></td>
                                  <td><?php echo $fetch->mode;?></td>
                                  <td>
                                    <?php
                                    if($fetch->mode == 'Monthly')
                                    {
                                      $val = ($fetch->resco_per*12)/1;
                                      echo $val;
                                    }
                                    if($fetch->mode == 'Quarterly' )
                                    {
                                      $val = ($fetch->resco_per*12)/3;
                                      echo $val;
                                    }
                                    if($fetch->mode == 'Half Yearly')
                                    {
                                      $val = ($fetch->resco_per*12)/6;
                                      echo $val;
                                    }
                                    if($fetch->mode == 'Yearly')
                                    {
                                      $val = ($fetch->resco_per*12)/12;
                                      echo $val;
                                    }
                                    ?>
                                  </td>
                                  <td><?php echo $fetch->billing_name;?></td>
                                  <td>
                                    <?php
                                    if($fetch->approvl_by !=''){
                                      $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->approvl_by' ");
                                      $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                      $emp_fullname = " By " .$ftch_empnm->fullname;
                                    }
                                    else
                                    {
                                      $emp_fullname='';
                                    }
                                    if($fetch->apvl_status=='2'){ echo "<span style='color:#025a56'>Recheck " . $emp_fullname . " </span>"; } 
                                    ?>
                                  </td>
                                  <td>
                                    <a href="view_valueevalutn.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a>
                                    <?php if($fetch->apvl_status=='2' && $fetch->created_by==$sessionid) {?>
                                    <a href="addvalue.php?p_id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" >Update</a>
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
                                <th>Organization</th>
                                <th>Project</th>
                                <th>SubProject</th>
                                <th>State</th>
                                <th>RESCO Value</th>
                                <th style="display: none;">GST</th>
                                <th style="display: none;">Basic</th>
                                <th style="display: none;">GST Value</th>
                                <th>RESCO Per</th>
                                <th>MODE</th>
                                <th>NO. Of Per </th>
                                <th>Billing Name</th>
                                <td>Status</td>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php
                              $i = 1;
                              $abs = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype = 'RESCO' "); 
                              while($fetch_data = mysqli_fetch_object($abs))
                              {
                                $result1 = mysqli_query($con,"SELECT * FROM resco_valuation_add WHERE `project_id`='$fetch_data->xid' AND `subproject_id` = '$fetch_data->yid' AND apvl_status='1' ORDER BY id DESC");
                                //// project valuation start////
                                /*
                                $result = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$fetch_data->xid' AND `subprj_id` = '$fetch_data->yid' ORDER BY id DESC"); 
                                while($fetch=mysqli_fetch_object($result))
                                { 
                                  ?>
                                  <tr>  
                                    <td><?php echo $i; ?></td>
                                    <td>
                                      <?php 
                                      $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->project_id."'AND status='1'");
                                      $f_prj_name = mysqli_fetch_object($prj_name);
                                      echo $f_prj_name->pname;
                                      ?>
                                    </td>
                                    <td>
                                      <?php 
                                      $subprj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->subprj_id."'AND status='1'");
                                      $f_subprj_name = mysqli_fetch_object($subprj_name);
                                      echo $f_subprj_name->spname;
                                      ?>
                                    </td>
                                    <td><?php echo $fetch->main_vlu;?></td>
                                    <td style="display:none;"><?php echo $fetch->main_gst;?></td>
                                    <td style="display:none;"><?php echo $fetch->main_basic;?></td>
                                    <td style="display:none;"><?php echo $fetch->main_gst_val;?></td>
                                    <td><?php echo $fetch->main_time;?></td>
                                    <td><?php echo $fetch->select_main_mode;?></td>
                                    <td>
                                      <?php
                                      if($fetch->select_main_mode == 'Monthly')
                                      {
                                        $val = ($fetch->main_time*12)/1;
                                        echo $val;
                                      }  
                                      if($fetch->select_main_mode == 'Quarterly')
                                      {
                                        $val = ($fetch->main_time*12)/3;
                                        echo $val;
                                      }
                                      if($fetch->select_main_mode == 'Half Yearly')
                                      {
                                        $val = ($fetch->main_time*12)/6;
                                        echo $val;
                                      }
                                      if($fetch->select_main_mode == 'Yearly')
                                      {
                                        $val = ($fetch->main_time*12)/12;
                                        echo $val;
                                      }
                                      ?>
                                    </td>
                                    <td><?php echo $fetch->main_bill_name;?></td>
                                    <td>
                                      <?php echo "<span style='color:green'>Approved</span>"; ?>
                                    </td>
                                    <td>
                                      <a href="view_valueevalutn.php?p_id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a>
                                    </td>
                                  </tr>
                                <?php 
                                $i++; 
                                } */
                                //// project valuation END ////
                                if(mysqli_num_rows($result1) > 0)  
                                {
                             
                                  while($fetch_back=mysqli_fetch_object($result1))
                                  { ?>
                                    <tr> 
                                      <td><?php echo $i; ?></td> 
                                      <td>
                                        <?php
                                        if($fetch_back->org_nm !='') 
                                        {
                                          $get_org = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `id`='".$fetch_back->org_nm."' ");
                                          $ftch_org = mysqli_fetch_object($get_org);

                                          $org_name = ( $get_org->num_rows > 0 ) ? $ftch_org->organisation : 'NA';
                                          echo $org_name; 
                                        }
                                        else{
                                          echo 'NA';
                                        }
                                        ?>
                                      </td>
                                      <td>
                                      <?php 
                                      $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch_back->project_id."'AND status='1'");
                                      $f_prj_name = mysqli_fetch_object($prj_name);
                                      echo $f_prj_name->pname;
                                      ?>
                                      </td>
                                      <td>
                                        <?php 
                                        $subprj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch_back->subproject_id."'AND status='1'");
                                        $f_subprj_name = mysqli_fetch_object($subprj_name);
                                        echo $f_subprj_name->spname;
                                        ?>
                                      </td>
                                      <td>
                                        <?php
                                        if($fetch_back->state_nm !='') 
                                        { 
                                          $get_stat = mysqli_query($con, "SELECT sname FROM `prj_state` WHERE `status`='1' AND `id`='".$fetch_back->state_nm."' ");

                                          $ftchstat = mysqli_fetch_object($get_stat);

                                          $stat_name = ( $get_stat->num_rows > 0 ) ? $ftchstat->sname : 'NA';
                                          echo $stat_name; 
                                        }else{
                                          echo 'NA';
                                        }
                                        ?>
                                      </td>
                                      <td><?php echo $fetch_back->unit_value;?></td>
                                      <td style="display:none;"><?php echo $fetch_back->gst;?></td>
                                      <td style="display:none;"><?php echo $fetch_back->basic_amount;?></td>
                                      <td style="display:none;"><?php echo $fetch_back->gst_amount;?></td>
                                      <td><?php echo $fetch_back->resco_per;?></td>
                                      <td><?php echo $fetch_back->mode;?></td>
                                      <td>
                                        <?php
                                        if($fetch_back->mode == 'Monthly')
                                        {
                                          $val = ($fetch_back->resco_per*12)/1;
                                          echo $val;
                                        }
                                        if($fetch_back->mode == 'Quarterly' )
                                        {
                                          $val = ($fetch_back->resco_per*12)/3;
                                          echo $val;
                                        }
                                        if($fetch_back->mode == 'Half Yearly')
                                        {
                                          $val = ($fetch_back->resco_per*12)/6;
                                          echo $val;
                                        }
                                        if($fetch_back->mode == 'Yearly')
                                        {
                                          $val = ($fetch_back->resco_per*12)/12;
                                          echo $val;
                                        }
                                        ?>
                                      </td>
                                      <td><?php echo $fetch_back->billing_name;?></td>
                                      <td>
                                        <?php
                                        if($fetch_back->approvl_by !=''){
                                          $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_back->approvl_by' ");
                                          $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                          $emp_fullname = " By " .$ftch_empnm->fullname;
                                        }
                                        else
                                        {
                                          $emp_fullname='';
                                        } 
                                        if($fetch_back->apvl_status=='1'){ echo "<span style='color:green'>Approved " . $emp_fullname . " </span>"; }
                                        ?>
                                      </td>
                                      <td>
                                        <a href="view_valueevalutn.php?id=<?php echo $fetch_back->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a>
                                        <?php if(($fetch_back->apvl_status=='0' || $fetch_back->apvl_status=='2') && $fetch_back->created_by==$sessionid) {?>
                                        <a href="addvalue.php?p_id=<?php echo $fetch_back->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" >Update</a>
                                       <?php } ?>
                                      </td>
                                    </tr>
                                  <?php $i++; 
                                  }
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
                                <th>Organization</th>
                                <th>Project</th>
                                <th>SubProject</th>
                                <th>State</th>
                                <th>RESCO Value</th>
                                <th style="display: none;">GST</th>
                                <th style="display: none;">Basic</th>
                                <th style="display: none;">GST Value</th>
                                <th>RESCO Per</th>
                                <th>MODE</th>
                                <th>NO. Of Per </th>
                                <th>Billing Name</th>
                                <td>Status</td>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php 
                              $result = mysqli_query($con,"SELECT x.*, y.pname, z.spname FROM `resco_valuation_add` x 
                                  LEFT JOIN prj_project y ON x.project_id = y.id 
                                  LEFT JOIN prj_subproject z ON x.subproject_id = z.id 
                                  WHERE x.status ='1' AND `apvl_status` IN ('3') ORDER BY id DESC ");
                              $i= '0';
                              if(mysqli_num_rows($result) > 0)
                              {
                                while($fetch = mysqli_fetch_object($result))
                                {
                                  $i++; 
                                ?>
                                <tr> 
                                  <td><?php echo $i; ?></td> 
                                  <td>
                                    <?php
                                    if($fetch->org_nm !='') 
                                    {
                                      $get_org = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `id`='".$fetch->org_nm."' ");
                                      $ftch_org = mysqli_fetch_object($get_org);

                                      $org_name = ( $get_org->num_rows > 0 ) ? $ftch_org->organisation : 'NA';
                                      echo $org_name; 
                                    }
                                    else{
                                      echo 'NA';
                                    }
                                    ?>
                                  </td>
                                  <td><?php echo $fetch->pname; ?> </td>
                                  <td><?php echo $fetch->spname; ?></td>
                                  <td>
                                    <?php
                                    if($fetch->state_nm !='') 
                                    { 
                                      $get_stat = mysqli_query($con, "SELECT sname FROM `prj_state` WHERE `status`='1' AND `id`='".$fetch->state_nm."' ");

                                      $ftchstat = mysqli_fetch_object($get_stat);

                                      $stat_name = ( $get_stat->num_rows > 0 ) ? $ftchstat->sname : 'NA';
                                      echo $stat_name; 
                                    }else{
                                      echo 'NA';
                                    }
                                    ?>
                                  </td>
                                  <td><?php echo $fetch->unit_value;?></td>
                                  <td style="display:none;"><?php echo $fetch->gst;?></td>
                                  <td style="display:none;"><?php echo $fetch->basic_amount;?></td>
                                  <td style="display:none;"><?php echo $fetch->gst_amount;?></td>
                                  <td><?php echo $fetch->resco_per;?></td>
                                  <td><?php echo $fetch->mode;?></td>
                                  <td>
                                    <?php
                                    if($fetch->mode == 'Monthly')
                                    {
                                      $val = ($fetch->resco_per*12)/1;
                                      echo $val;
                                    }
                                    if($fetch->mode == 'Quarterly' )
                                    {
                                      $val = ($fetch->resco_per*12)/3;
                                      echo $val;
                                    }
                                    if($fetch->mode == 'Half Yearly')
                                    {
                                      $val = ($fetch->resco_per*12)/6;
                                      echo $val;
                                    }
                                    if($fetch->mode == 'Yearly')
                                    {
                                      $val = ($fetch->resco_per*12)/12;
                                      echo $val;
                                    }
                                    ?>
                                  </td>
                                  <td><?php echo $fetch->billing_name;?></td>
                                  <td>
                                    <?php
                                    if($fetch->approvl_by !=''){
                                      $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->approvl_by' ");
                                      $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                      $emp_fullname = " By " .$ftch_empnm->fullname;
                                    }
                                    else
                                    {
                                      $emp_fullname='';
                                    } 
                                    if($fetch->apvl_status=='3'){ echo "<span style='color:red'>Reject " .$emp_fullname. "</span>"; } 
                                    ?>
                                  </td>
                                  <td>
                                    <a href="view_valueevalutn.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a>
                                    <?php if($fetch->apvl_status=='2' && $fetch->created_by==$sessionid) {?>
                                    <a href="addvalue.php?p_id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" >Update</a>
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