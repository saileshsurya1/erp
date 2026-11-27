<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reject Cheque : Suryam Group</title>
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
    <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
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

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>

    <!--//Clock-->

    <script>
    $(document).ready(function(){
      startclock ();
    })
    </script>
    <script>
      $(document).ready(function(){
        //Pagination numbers
        $('#dlrtbl,#dolrtbl,#dollartbl,#chqrchk,#chqecr').DataTable({
            dom: 'lBfrtip',
             pagingType: "simple_numbers",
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

  </head>
  <body>
    <div id="wrapper">
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
       <?php require_once('../header.php'); // include Header Portion ?>
       <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header">Reject Cheque List</h4>
            <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <div class ="row">
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="height: 40px;">
                <button onClick='javascript:location.href="addcheqrejct.php"' class="btn btn-success" style="font-weight: bold;">Reject</button>
              </div>
              <div class="panel-body">
                <!-- uy -->
                <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix">
                    <div style="margin-left:20px;">
                      <ul class="nav nav-tabs" style="font-weight: bold">
                        <li class="active"><a href="#all" data-toggle="tab">
                          <?php
                          $result = mysqli_query($con,"SELECT x.*,b.`fullname`,c.`organisation` as orgstn, a.`no_ofchq`, d.`chkbk_no`, y.`bankname`, z.accnum FROM `chq_rejectdtls` x,`mstr_emp` b ,`prj_organisation` c, `chq_bkno_list` a, `chq_bkentry` d, `fin_bankname` y,`fin_bank` z  WHERE x.`orgnm`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`chq_no`=a.`id` AND x.`chqbk_no`=d.`id` AND x.`bankname`=y.`id` AND x.`bank_acno`=z.`id` ORDER BY x.`id` desc ");
                            $total_results = mysqli_num_rows($result); ?>
                          All (<?php echo "$total_results"?>)</a>
                        </li>
                        <li><a href="#pending" data-toggle="tab">
                          <?php
                          $result = mysqli_query($con,"SELECT x.*,b.`fullname`,c.`organisation` as orgstn, a.`no_ofchq`, d.`chkbk_no`, y.`bankname`, z.accnum FROM `chq_rejectdtls` x,`mstr_emp` b ,`prj_organisation` c, `chq_bkno_list` a, `chq_bkentry` d, `fin_bankname` y,`fin_bank` z WHERE x.`orgnm`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`chq_no`=a.`id` AND x.`chqbk_no`=d.`id` AND x.`bankname`=y.`id` AND x.`bank_acno`=z.`id` AND x.`apvlstatus`='0' ORDER BY x.`id` DESC ");
                            $total_results = mysqli_num_rows($result); ?>
                          Pending (<?php echo "$total_results"?>)</a>
                        </li>
                        <li><a href="#approved" data-toggle="tab">
                          <?php
                          $result = mysqli_query($con,"SELECT x.*,b.`fullname`,c.`organisation` as orgstn, a.`no_ofchq`, d.`chkbk_no`, y.`bankname`, z.accnum FROM `chq_rejectdtls` x,`mstr_emp` b ,`prj_organisation` c, `chq_bkno_list` a, `chq_bkentry` d, `fin_bankname` y,`fin_bank` z WHERE x.`orgnm`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`chq_no`=a.`id` AND x.`chqbk_no`=d.`id` AND x.`bankname`=y.`id` AND x.`bank_acno`=z.`id` AND x.`apvlstatus`='1' ORDER BY x.`id` DESC ");
                          $total_results = mysqli_num_rows($result); ?>
                          Approved (<?php echo $total_results; ?>)</a>
                        </li>
                        <li><a href="#cancel" data-toggle="tab">
                          <?php
                          $result = mysqli_query($con,"SELECT x.*,b.`fullname`,c.`organisation` as orgstn, a.`no_ofchq`, d.`chkbk_no`, y.`bankname`, z.accnum FROM `chq_rejectdtls` x,`mstr_emp` b ,`prj_organisation` c, `chq_bkno_list` a, `chq_bkentry` d, `fin_bankname` y,`fin_bank` z WHERE x.`orgnm`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`chq_no`=a.`id` AND x.`chqbk_no`=d.`id` AND x.`bankname`=y.`id` AND x.`bank_acno`=z.`id` AND x.`apvlstatus`='2' ORDER BY x.`id` DESC ");
                          $total_results = mysqli_num_rows($result); ?>
                          Cancelled (<?php echo $total_results; ?>)</a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div class="panel-body">
                    <div class="tab-content">
                      <!------------------all------------------->
                      <div class="tab-pane fade in active" id="all">
                        <div class="table-responsive">
                          <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SL.No.</th>
                                <th>ORGANIZATION</th>
                                <th>BANK</th>
                                <th>ACCOUNT NO</th>
                                <th>CHEQUE BOOK NO</th>
                                <th>CHEQUE NO</th>
                                <th>STATUS</th>
                                <th>VIEW</th>
                              </tr> 
                            </thead>
                            <tbody>
                            <?php 
                            $result = mysqli_query($con,"SELECT x.*,b.`fullname`,c.`organisation` as orgstn, a.`no_ofchq`, d.`chkbk_no`, y.`bankname`, z.accnum FROM `chq_rejectdtls` x,`mstr_emp` b ,`prj_organisation` c, `chq_bkno_list` a, `chq_bkentry` d, `fin_bankname` y,`fin_bank` z  WHERE x.`orgnm`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`chq_no`=a.`id` AND x.`chqbk_no`=d.`id` AND x.`bankname`=y.`id` AND x.`bank_acno`=z.`id` ORDER BY x.`id` desc ");
                            $total_results = mysqli_num_rows($result);
                            $i=0;
                            while($fetch=mysqli_fetch_object($result))  
                            {
                              $i++; ?>
                              <tr>
                                <td><?php  echo $i; ?></td>
                                <td><?php echo $fetch->orgstn;?></td>
                                <td><?php  echo $fetch->bankname; ?></td>
                                <td><?php  echo $fetch->accnum; ?></td>
                                <td><?php  echo $fetch->chkbk_no; ?></td>
                                <td><?php  echo $fetch->no_ofchq; ?></td>
                                <th>
                                  <?php 
                                  if($fetch->apvlstatus=='0'){ echo "<span style='color:blue'>Pending</span>"; }if($fetch->apvlstatus=='2'){ echo "<span style='color:red'>Cancel</span>"; }if($fetch->apvlstatus=='1'){ echo "<span style='color:green'>Approved </span>"; } ?>
                                </th>
                                <td>
                                  <a href="cheqrejctview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                  <?php
                                  if($fetch->apvlstatus=='0' && $fetch->createdby == $sessionid)
                                  { ?>
                                  <a href="addcheqrejct.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>  
                                  <?php
                                  }?>
                                </td>
                              </tr>
                            <?php
                            }
                            // Error Message For Record Not Found. 
                            ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!-----------------pedding----------------->
                      <div class="tab-pane" id="pending">
                        <div class="table-responsive">
                          <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SL.No.</th>
                                <th>ORGANIZATION</th>
                                <th>BANK</th>
                                <th>ACCOUNT NO</th>
                                <th>CHEQUE BOOK NO</th>
                                <th>CHEQUE NO</th>
                                <th>STATUS</th>
                                <th>VIEW</th>
                              </tr> 
                            </thead>
                            <tbody>
                            <?php 
                            $result = mysqli_query($con,"SELECT x.*,b.`fullname`,c.`organisation` as orgstn, a.`no_ofchq`, d.`chkbk_no`, y.`bankname`, z.accnum FROM `chq_rejectdtls` x,`mstr_emp` b ,`prj_organisation` c, `chq_bkno_list` a, `chq_bkentry` d, `fin_bankname` y,`fin_bank` z WHERE x.`orgnm`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`chq_no`=a.`id` AND x.`chqbk_no`=d.`id` AND x.`bankname`=y.`id` AND x.`bank_acno`=z.`id` AND x.`apvlstatus`='0' ORDER BY x.`id` DESC ");
                            $total_results = mysqli_num_rows($result);
                            $i=0;
                            while($fetch=mysqli_fetch_object($result))  
                            {
                              $i++; ?>
                              <tr>
                                <td><?php  echo $i; ?></td>
                                <td><?php echo $fetch->orgstn;?></td>
                                <td><?php  echo $fetch->bankname; ?></td>
                                <td><?php  echo $fetch->accnum; ?></td>
                                <td><?php  echo $fetch->chkbk_no; ?></td>
                                <td><?php  echo $fetch->no_ofchq; ?></td>
                                <th>
                                  <?php 
                                  if($fetch->apvlstatus=='0'){ echo "<span style='color:blue'>Pending</span>"; }if($fetch->apvlstatus=='2'){ echo "<span style='color:red'>Cancel</span>"; }if($fetch->apvlstatus=='1'){ echo "<span style='color:green'>Approved </span>"; } ?>
                                </th>
                                <td>
                                  <a href="cheqrejctview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                  <?php
                                  if($fetch->apvlstatus=='0' && $fetch->createdby == $sessionid)
                                  { ?>
                                  <a href="addcheqrejct.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>  
                                  <?php
                                  }?>
                                </td>
                              </tr>
                            <?php
                            }
                            // Error Message For Record Not Found. 
                            ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------------approvel------------->
                      <div class="tab-pane" id="approved">
                        <div class="table-responsive">
                          <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SL.No.</th>
                                <th>ORGANIZATION</th>
                                <th>BANK</th>
                                <th>ACCOUNT NO</th>
                                <th>CHEQUE BOOK NO</th>
                                <th>CHEQUE NO</th>
                                <th>STATUS</th>
                                <th>VIEW</th>
                              </tr> 
                            </thead>
                            <tbody>
                            <?php 
                            $result = mysqli_query($con,"SELECT x.*,b.`fullname`,c.`organisation` as orgstn, a.`no_ofchq`, d.`chkbk_no`, y.`bankname`, z.accnum FROM `chq_rejectdtls` x,`mstr_emp` b ,`prj_organisation` c, `chq_bkno_list` a, `chq_bkentry` d, `fin_bankname` y,`fin_bank` z WHERE x.`orgnm`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`chq_no`=a.`id` AND x.`chqbk_no`=d.`id` AND x.`bankname`=y.`id` AND x.`bank_acno`=z.`id` AND x.`apvlstatus`='1' ORDER BY x.`id` DESC");
                            $total_results = mysqli_num_rows($result);
                            $i=0;
                            while($fetch=mysqli_fetch_object($result))  
                            {
                              $i++; ?>
                              <tr>
                                <td><?php  echo $i; ?></td>
                                <td><?php  echo $fetch->orgstn;?></td>
                                <td><?php  echo $fetch->bankname; ?></td>
                                <td><?php  echo $fetch->accnum; ?></td>
                                <td><?php  echo $fetch->chkbk_no; ?></td>
                                <td><?php  echo $fetch->no_ofchq; ?></td>
                                <th>
                                  <?php 
                                  if($fetch->apvlstatus=='0'){ echo "<span style='color:blue'>Pending</span>"; }if($fetch->apvlstatus=='2'){ echo "<span style='color:red'>Cancel</span>"; }if($fetch->apvlstatus=='1'){ echo "<span style='color:green'>Approved </span>"; } ?>
                                </th>
                                <td>
                                  <a href="cheqrejctview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                </td>
                              </tr>
                            <?php
                            }
                            // Error Message For Record Not Found. 
                            ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!-----------colse approvel------------->
                      <!--------------- start cancel---------->
                      <div class="tab-pane fade" id="cancel">
                        <div class="table-responsive">
                          <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SL.No.</th>
                                <th>ORGANIZATION</th>
                                <th>BANK</th>
                                <th>ACCOUNT NO</th>
                                <th>CHEQUE BOOK NO</th>
                                <th>CHEQUE NO</th>
                                <th>STATUS</th>
                                <th>VIEW</th>
                              </tr> 
                            </thead>
                            <tbody>
                            <?php 
                            $result = mysqli_query($con,"SELECT x.*,b.`fullname`,c.`organisation` as orgstn, a.`no_ofchq`, d.`chkbk_no`, y.`bankname`, z.accnum FROM `chq_rejectdtls` x,`mstr_emp` b ,`prj_organisation` c, `chq_bkno_list` a, `chq_bkentry` d, `fin_bankname` y,`fin_bank` z WHERE x.`orgnm`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`chq_no`=a.`id` AND x.`chqbk_no`=d.`id` AND x.`bankname`=y.`id` AND x.`bank_acno`=z.`id` AND x.`apvlstatus`='2' ORDER BY x.`id` DESC");
                            $total_results = mysqli_num_rows($result);
                            $i=0;
                            while($fetch=mysqli_fetch_object($result))  
                            {
                              $i++; ?>
                              <tr>
                                <td><?php  echo $i; ?></td>
                                <td><?php echo $fetch->orgstn;?></td>
                                <td><?php  echo $fetch->bankname; ?></td>
                                <td><?php  echo $fetch->accnum; ?></td>
                                <td><?php  echo $fetch->chkbk_no; ?></td>
                                <td><?php  echo $fetch->no_ofchq; ?></td>
                                <th>
                                  <?php 
                                  if($fetch->apvlstatus=='0'){ echo "<span style='color:blue'>Pending</span>"; }if($fetch->apvlstatus=='2'){ echo "<span style='color:red'>Cancel</span>"; }if($fetch->apvlstatus=='1'){ echo "<span style='color:green'>Approved </span>"; } ?>
                                </th>
                                <td>
                                  <a href="cheqrejctview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                </td>
                              </tr>
                            <?php
                            }
                            // Error Message For Record Not Found. 
                            ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------------close cancel------------->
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
      <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->   
    <script src="../js/startmin.js"></script>
  </body>
</html>