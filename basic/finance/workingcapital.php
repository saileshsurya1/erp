<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Working Capital : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
       <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <!-- // -->
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
        $(document).ready(function() { 
        startclock ();
        })
      </script>
      <script>
        $(document).ready(function() {
          $('#allLoans').DataTable({
            dom: 'lBfrtip',
            //scrollX: true,
            buttons: [
              {extend: 'copy'},
              {extend: 'csv'},
              {extend: 'excel'},
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
              {extend: 'print',
                customize: function(win) {
                  $(win.document.body).addClass('white-bg');
                  $(win.document.body).css('font-size', '10px');
                  $(win.document.body).find('table')
                      .addClass('compact')
                      .css('font-size', 'inherit');
                  }
              }
            ]
          });
        });
      </script>
      <script>
        function GetDataFromDB(tab_type)
        {
         //alert(tab_type);
          $.post('wrk_ajaxapi/get_wrkcap_tabdata.php',
          {
              tab_type: tab_type
          },
          function(data){
            //var response = JSON.parse(data);
            //$.each(response, function(key,value) {
            //   alert(value.aplicbl_date);
            // });
              //alert(data);
              $('#all').html(data);
          });
        }
      </script>
    </head>
    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
          <?php require_once('../header.php'); // include Header Portion ?>
          <?php require_once('../menu.php'); // include Menu Portion ?>
        </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="row">
              <div class="col-lg-10 col-md-8 col-sm-8 col-xs-8">
                <h4 class="page-header"><span style="color: #6b1010;"></span> Working Capital</h4>
              </div>
              <!-- /.col-lg-12 -->
            </div>
            <div class="row">
            <!-- Body Starts Here -->
              <div class="col-lg-12">
                <div class="panel panel-default">
                  <div class="panel-heading">
                    <span><button onClick='javascript:location.href="addwrkcaptl_loan.php"' class="btn btn-success" style="font-weight: bold;">ADD LOAN</button>
                    </span>
                  </div>
                  <!-- /.panel-heading -->
                  <div class="panel-body">
                  <!-- Approvals -->
                  <?php if(isset($msge)) { echo "<b><p style=color:#05b832;>".$msge."</p></b>"; } ?>
                    <div class="panel tabbed-panel panel-success">
                      <div class="panel-heading clearfix">
                        <div class="pull-right">
                          <ul class="nav nav-tabs" style="font-weight: bold;">
                            <li class="active"><a href="#all" data-toggle="tab" onClick="GetDataFromDB('all');">All</a></li>
                            <li><a href="#pending" data-toggle="tab" onClick="GetDataFromDB('pending');">PENDING</a></li>
                            <li><a href="#recheck" data-toggle="tab" onClick="GetDataFromDB('recheck');">RECHECK</a></li>
                            <li><a href="#live" data-toggle="tab" name="live" onClick="GetDataFromDB('live');">LIVE</a></li>
                            <li><a href="#closed" data-toggle="tab" onClick="GetDataFromDB('closed');">CLOSED</a></li>
                          </ul>
                        </div>
                      </div>
                      <div class="panel-body">
                        <div class="tab-content">
                          <div class="tab-pane fade in active" id="all">
                          <!------------------- Initial Assignment Table ------------------->
                            <div class="table-responsive">
                              <table class="table table-striped table-bordered" id="allLoans">
                                <thead>
                                  <tr>
                                    <th>SL.NO.</th>
                                    <th>ORGANISATION</th>
                                    <th>LOAN TYPE</th>
                                    <th>INST TYPE</th>
                                    <th>INST NAME</th>
                                    <th>SANCTION ID</th>
                                    <th>LOAN AC NO</th>
                                    <th>LOAN SUB TYPE</th>
                                    <th>SANCTIONED AMT</th>
                                    <th>UTILIZED LIMIT</th>
                                    <th>RATE OF INT</th>
                                    <th>CREATED BY</th>
                                    <th>STATUS</th>
                                    <th>DETAILS</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php
                                  $session_id = $_SESSION['ERP_SESS_ID'];
                                  $empId = array('43');
                                  $empId1 = array('8');
                                  $result = mysqli_query($con,"SELECT * FROM `fin_work_capital` WHERE `status`='1' ORDER BY `id` DESC");
                                  $i=1;
                                  while($fetch=mysqli_fetch_object($result))
                                  {
                            
                                  ?>
                                  <tr>
                                    <td><?php echo $i; ?></td>
                                    <td>
                                        <?php
                                          $getorg = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                          $fthorg = mysqli_fetch_object($getorg);
                                          echo $fthorg->organisation;
                                        ?>
                                    </td>
                                    <td><?php echo $fetch->loantype; ?></td>
                                    <td><?php echo $fetch->intitnfrom_typ; ?></td>
                                    <td><?php echo $fetch->bnkname;?></td>
                                    <td>
                                      <?php
                                        $getsanc = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `id`='$fetch->sanctnid'");
                                        $ftch_sanc = mysqli_fetch_object($getsanc); 
                                          echo $ftch_sanc->sanc_id;  
                                       ?>
                                    </td>
                                    <td><?php echo $fetch->bnkaccno; ?></td>
                                    <td><?php echo $fetch->loansub_typ; ?></td>
                                    <td><?php echo $fetch->lmt_amt; ?></td>
                                    <td><?php //echo $fetch->lmt_amt; ?></td>
                                    <td><?php echo $fetch->rtofintrst; ?></td>
                                    <td>
                                      <?php
                                        $getcretby = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch->created_by'");
                                        $ftch_crtby = mysqli_fetch_object($getcretby);
                                        echo $ftch_crtby->fullname;
                                      ?>
                                    </td>
                                    <td>
                                      <?php if($fetch->firstg_apv == 0 && $fetch->scndstg_apv == 0)
                                    {
                                      echo "<b style=color:#FF8C00;> Waiting For Approval </b>";
                                    } 
                                    elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 0) 
                                    {
                                      echo "<b style=color:#DAA520;> First Stage(Approve)</b>";
                                    }
                                    elseif($fetch->firstg_apv == 2 && $fetch->scndstg_apv == 0)
                                    {
                                    echo "<b style=color:#2D7A68;>First Stage(Recheck)</b>";
                                    }
                                    elseif ($fetch->firstg_apv == 3 && $fetch->scndstg_apv == 0)
                                    {
                                      echo "<b style=color:red;>First Stage(Cancel)</b>";
                                    }
                                    elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 1) 
                                    {
                                      echo "<b style=color:blue;>Live</b>";
                                    }
                                    elseif($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2)
                                    {
                                      echo "<b style=color:#2D7A68;> Second Stage(Recheck)</b>";
                                    }
                                    elseif($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 3)
                                    {
                                      echo "<b style=color:red;> Second Stage(Cancel)</b>";
                                    }
                                    ?>
                                    </td>
                                    <td>
                                      <?php 
                                      if(in_array($session_id, $empId) || in_array($session_id, $empId1))
                                      {
                                      ?>
                                      <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary">View</a>
                                      <?php
                                        if($fetch->created_by == $session_id  && $fetch->firstg_apv == '2' && $fetch->scndstg_apv == '0')
                                        {
                                        ?>
                                        <a href="addwrkcaptl_loan.php?id=<?php echo $fetch->id; ?>&sanc_id=<?php echo $fetch->sanctnid; ?>" style="text-decoration:none;" class="btn btn-warning">Edit</a> 
                                        <?php 
                                        }
                                        else if($fetch->created_by == $session_id  && $fetch->firstg_apv == '1' && $fetch->scndstg_apv == '2')
                                        {
                                        ?>
                                        <a href="addwrkcaptl_loan.php?id=<?php echo $fetch->id; ?>&sanc_id=<?php echo $fetch->sanctnid; ?>" style="text-decoration:none;" class="btn btn-warning">Edit</a> 
                                        <?php 
                                        }   
                                      }
                                      else if($fetch->firstg_apv == '0' && $fetch->scndstg_apv == '0')
                                      {
                                      ?>
                                      <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary">View</a>
                                      <?php
                                      }
                                      else if($fetch->firstg_apv == '1' && $fetch->scndstg_apv == '0')
                                      {
                                      ?>
                                      <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary">View</a>
                                      <?php
                                      }
                                      else if($fetch->firstg_apv == '1' && $fetch->scndstg_apv == '1')
                                      {
                                      ?>
                                      <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary">View</a>
                                      <?php
                                      }
                                      else if($fetch->firstg_apv == '3' && $fetch->scndstg_apv == '0')
                                      {
                                      ?>
                                      <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary">View</a>
                                      <?php
                                      }
                                      else if($fetch->firstg_apv == '1' && $fetch->scndstg_apv == '3')
                                      {
                                      ?>
                                      <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary">View</a>
                                      <?php
                                      }
                                      else if($fetch->firstg_apv == '2' && $fetch->scndstg_apv == '0')
                                      {
                                      ?>
                                      <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary">View</a>
                                      <?php
                                        if($fetch->created_by == $session_id)
                                        {
                                        ?>
                                        <a href="addwrkcaptl_loan.php?id=<?php echo $fetch->id; ?>&sanc_id=<?php echo $fetch->sanctnid; ?>" style="text-decoration:none;" class="btn btn-warning">Edit</a> 
                                        <?php 
                                        }
                                        
                                      }
                                      else if($fetch->firstg_apv == '1' && $fetch->scndstg_apv == '2')
                                      {
                                      ?>
                                      <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary">View</a>
                                      <?php
                                        if($fetch->created_by == $session_id)
                                        {
                                        ?>
                                        <a href="addwrkcaptl_loan.php?id=<?php echo $fetch->id; ?>&sanc_id=<?php echo $fetch->sanctnid; ?>" style="text-decoration:none;" class="btn btn-warning">Edit</a> 
                                        <?php 
                                        }
                                      }
                                      ?>
                                      
                                    </td>
                                  </tr>
                                  <?php $i++; } ?>
                                </tbody>
                              </table>
                            </div>
                          <!------------------- Initial Assignment End ------------------->
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                <!-- /.panel-body -->
                </div>
              <!-- /.panel -->
              </div>
            <!-- //Body Ends Here -->
            </div>
          </div>
        <!-- /.row -->
        </div>
      <!-- /#page-wrapper -->
      <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
    </body>
  </html>