<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>

<!-- 
   ::Page Nomenclature::
  
  # Module Name: RESCO Module <Module name for which is it used>
  # Page Name: unt_bilvalu_dtlsview.php <self page name>
  # About Page: Show UNIT BILL list 
           
  # Creation By: PUJA VERMA  <who created the page>
  # Creation Date: 2023-01-18 <page creation date>
  # Linked Page(s): NA
   
   -->
    <?php 
        $p_id = $_GET['p_id'];
        $sub_id = $_GET['sub_id'];
        $unt_id = $_GET['unt_id'];
        $bill_date = $_GET['bill_dt']; 
        $id = $_GET['id'];


    ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Units Bill Values Details</title>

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
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>
    <script>
      $(document).ready(function() {
      $('#site_id').select2();
      });
      
    </script>
        <script>
    $(function()
    {
        $('#datepicker1, #datepicker2').datetimepicker({
        format:'YYYY-MM-DD',
        });
    });
    </script>
    <script>
      $(document).ready(function() {
        $('#bnkaccs').DataTable({
          dom: 'lBfrtip',
              scrollY: 400,
              scrollX: true,
              buttons: [
              {extend: 'copy'},
              {extend: 'csv'},
              {extend: 'excel'},
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'A2'},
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
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <?php require_once('../../header.php'); // include Header Portion ?>
      <?php require_once('../../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header mark  alert-success p-3">Units Bill Values Details</h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        
        <!-- /.row -->
        <div class="row">
          <!-- Body Starts Here -->  
          <button class="btn btn-primary" onClick="window.open('unit_bill_listdownload.php?id=<?php echo $id;?>&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $sub_id; ?>&unt_id=<?php echo $unt_id; ?>&bill_dt=<?php echo $bill_date;?>', '_blank')" style="font-weight: bold; float: right;margin-bottom: 20px;">Print Preview</button>
          
          <a href="unt_billist_dtls.php?p_id=<?php echo $p_id; ?>&sub_id=<?php echo $sub_id; ?>&unt_id=<?php echo $unt_id;?>" onClick='javascript:void(0)' class="btn btn-warning" style="font-weight: bold; float: right;margin-bottom: 20px;margin-right: 20px; ">Back</a>

          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
        </div>
        <div class="row">
          <!-- Body Starts Here -->
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="height: 40%;">
                <div class ="row">
                  <div class="col-lg-12" >
                    <div class="col-lg-3">
                      <label for="project">Project:</label> 
                      <?php
                        $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'");
                        $f_prj_name = mysqli_fetch_object($prj_name);
                        echo $f_prj_name->pname;
                        $ptype_org = $f_prj_name->ptype_org;
                      ?>
                    </div>
                    <div class="col-lg-3">
                      <label for="sub_project">Sub Project:</label> 
                      <?php 
                        $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'");
                        $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                        echo $f_subprj_name->spname;
                      ?>
                    </div>
                    <div class="col-lg-3">
                      <label for="unit_name">UNIT NAME:</label> 
                      <?php 
                        $get_untnm  = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `id`= '$unt_id'");
                        $fetch_untnm = mysqli_fetch_object($get_untnm);
                        echo $fetch_untnm->unitname;
                      ?> 
                    </div>
                    <div class="col-lg-3">
                      <label for="sub_project">Organization:</label> 
                      <?php 
                      $sorg = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status='1' AND id='$ptype_org' ");
                      $ftchorg = mysqli_fetch_object($sorg);
                      echo $ftchorg->organisation;
                      ?>
                    </div> 
                  </div>
                </div>
              </div>
              <!-- /.panel-heading -->
              <fieldset>
                <div class="panel-body">
                  <div class="table-responsive">
                    <!-- <table border="1px solid" class="table table-striped" id="dolrtbl"> -->
                    <table id="dolrtbl" class="table table-striped table-hover table-bordered">
                      <thead style="background-color:#bec3ac;">
                        <th>Sl No.</th>
                        <th>UNIT/BMS</th>
                        <th>Capacity</th>
                        <th>Bill Date</th>
                        <th>Previous Date</th>
                        <th>Previous Reading</th>
                        <th>Present Reading</th>
                        <th>Gen</th>
                      </thead>
                      <tbody>
                        <?php
                        $get_dtlsview = mysqli_query($con, "SELECT x.* ,y.unit FROM `resco_bill_unitvalu` x 
                          LEFT JOIN resco_prjdetails y ON x.indibisulbms_id = y.id WHERE x.`bil_invic_id`='$id' ORDER BY y.unit ASC");
                        $i = 0; 
                        $toal_prvrd = $total_pr_reading = $total_gentn = 0;     
                        while ($fetch = $get_dtlsview->fetch_object())
                        {
                          $i++;
                          $pr_reading = $fetch->pr_reading;
                          $genration=  $fetch->genration;
                          $prevrd = $pr_reading - $genration;
                          ?>
                          <tr>
                          <td><?= $i ?></td>
                          <td><?= $fetch->unit ?></td>
                          <td><?= $fetch->plant_capcity; ?></td>
                          <td><?= $fetch->bill_dt ?></td>
                          <td><?=$fetch->prev_dt ?></td>
                          <td><?= number_format((float)$prevrd, 2, '.', ''); ?></td>
                          <td><?= number_format((float)$pr_reading, 2, '.', ''); ?></td>
                          <td><?= number_format((float)$genration, 2, '.', ''); ?></td>
                        </tr>
                          <?php
                          $toal_prvrd +=$prevrd;
                          $total_pr_reading += $pr_reading;
                          $total_gentn +=$genration;
                        }    
                        ?>
                      </tbody>
                      <?php 
                        // $sql_totprev_read = mysqli_query($con,"SELECT SUM(pr_reading) AS total_prevrd FROM resco_bill_unitvalu WHERE `prj_id`='$p_id' AND `sub_pid`='$sub_id' AND `grupbms`='$unt_id' AND bill_dt='$bill_date'");
                        // $ftch_totprev_read = mysqli_fetch_object($sql_totprev_read);
                      ?>
                      <tfoot>
                        <td colspan="4"></td>
                        <td style="font-weight: bold">TOTAL</td>
                        <td style="font-weight: bold"><?= number_format((float)$toal_prvrd, 2, '.', ''); ?></td>
                        <td style="font-weight: bold"><?= number_format((float)$total_pr_reading, 2, '.', ''); ?></td>
                        <td style="font-weight: bold"><?= number_format((float)$total_gentn, 2, '.', ''); ?></td>
                      </tfoot>
                    </table>
                  </div>
                  <!-- uy -->
                  <!-- /.table-responsive -->
                </div>
              </fieldset>
              <fieldset style=" margin-top: 20px;">
                <div class="col-lg-12">
                  <table class="table table-striped">
                    <thead>
                      <tr style="background-color: #eca0a0; ">
                        <th>Field Code</th>
                        <th>Details</th>
                        <th>Rate</th>
                        <th>Calculation</th>
                        <th>Total</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $j=0;
                      $get_details= mysqli_query($con, "SELECT * FROM `resco_bill_unitvalu_calcutn` WHERE `bil_invic_id_one`='$id' AND `status`='1' ");
                      
                        while($fetch_fld=mysqli_fetch_object($get_details))
                        {
                        ?>    
                          <tr>
                            <td>
                              <b><?php echo $fetch_fld->fild_cod;?></b>
                            </td>
                            <td>
                              <b><?php echo $fetch_fld->details_nm;?></b>
                            </td>
                            <td width="15%">
                              <div class="form-group">
                                <div class="input-group">
                                  <?php 
                                  if($j>=0 && $j<=6)
                                  {
                                    ?>
                                    <b><?php echo $fetch_fld->rate_nm;?></b>
                                    <input type="hidden" id="rate_nm<?php echo $j;?>" name="rate_nm[]" value="<?php echo $fetch_fld->rate_nm;?>" class="form-control" autocomplete="off" readonly="readonly">
                                  <?php      
                                  }
                                  else
                                  {
                                  ?>
                                    <input type="text" name="rate_nm[]" id="rate_nm<?php echo $j;?>" class="form-control rat" placeholder="Rate" autocomplete="off" value="<?php echo $fetch_fld->rate_nm;?>"  readonly="readonly" onkeypress="return isNumberKey(this, event);"> <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                                  <?php
                                  }
                                  ?>  
                                </div>
                              </div>
                            </td>
                            <td width="15%">
                              <input type="text" id="caculatn_nm<?php echo $j;?>" class="form-control caculatn_nm" name="caculatn_nm[]" autocomplete="off" oninput="this.value = this.value.toUpperCase()" value="<?php echo $fetch_fld->caculatn_nm;?>" readonly>
                              
                            </td>
                            <td width="20%">
                              <input type="text" name="totl_data_calcultn[]" id="totl_data_calcultn<?php echo $j;?>" class="form-control caculatn_nm totl_data_calcultn" readonly value='<?php echo $fetch_fld->totl_data_calcultn;?>'>
                                
                            </td>
                          </tr>
                        <?php
                        //$totl_data_calcultn +=$fetch_fld->totl_data_calcultn;
                        $j++;
                        }
                        $get_totl_cal = mysqli_query($con, "SELECT total_value_amnt FROM `resco_bill_unitvalu_invice` WHERE id='$id' "); 
                        $ftch_totl_cal = mysqli_fetch_object($get_totl_cal);
                        
                        ?>
                        <tr style="background-color: #d9d7d7;">
                          <td colspan="3"></td>
                          <th>Bill Value (D)</th>
                          <th><input type="text" name="totl_calc" id="totl_calc" class="form-control" readonly value="<?= number_format((float)$ftch_totl_cal->total_value_amnt, 2, '.', '');?>"></th>
                        </tr>
                    </tbody>
                  </table>
                </div>
              </fieldset>
              <!-- /.panel-body -->
              <fieldset>
                <?php
                $rsl = 0;
                $resultsr = mysqli_query($con, "SELECT * FROM `resco_bill_unitvalu_apvl` WHERE `untbil_cal_id`='$id' ");
                $numrows = mysqli_num_rows($resultsr);
                if ($numrows > 0) 
                {
                  ?>
                  <legend><h5><b style="color: #5bc0de;">Action History List:</b></h5></legend> 
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="table-responsive">
                      <table class="table table-striped w-100"border='2'>
                        <tr style="background-color:#bfc1ba;">
                          <td style="width:100px;">SI NO</td>
                          <td>Status</td>
                          <td>Action By</td>
                          <td>Comments</td>
                          <td>Date & Time</td>
                        </tr>
                        <?php
                        while ($rowsr = mysqli_fetch_object($resultsr)) 
                        {
                          $rsl++;
                          ?>
                          <tr>
                            <td style="width:100px;"><?= $rsl; ?></td>
                            <td>
                              <?php
                                if($rowsr->status == 0) 
                                { echo "Bill Raised";} 
                                if($rowsr->status == 1) 
                                { echo "Approved";} 
                                if($rowsr->status == 2) 
                                {echo "1st Stage Approved";} 
                                if($rowsr->status == 3) 
                                {echo "2nd Stage Approved";}
                                if($rowsr->status == 4) 
                                {echo "3rd Stage Approved";}
                                if($rowsr->status == 5) 
                                { echo "4rd Stage Approved";}
                                if($rowsr->status == 6) 
                                { echo "Recheck";}
                                if($rowsr->status == 7) 
                                { echo "Rejected";}
                                if($rowsr->status == 8) 
                                { echo "Updated";}    
                              ?>
                            </td>
                            <td>
                              <?php
                              $emp = $rowsr->approve_by;

                              $resulthe = mysqli_query($con, "SELECT * FROM  `mstr_emp`  WHERE id='$emp'");
                              $fetchhe = mysqli_fetch_object($resulthe);
                              echo $fetchhe->fullname;
                              ?> 
                            </td>
                            <td><?= $rowsr->msg; ?> </td>
                            <td><?= date('d-m-Y H:i:s', strtotime($rowsr->approve_dt)); ?> </td>
                          </tr>
                          <?php 
                        } 
                        ?>
                      </table>
                    </div>
                  </div>
                  <?php
                } ?>
              </fieldset>
            </div>
            <!-- /.panel -->
          </div>
          <!-- //Body Ends Here -->
        </div>
      <!-- /.row -->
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
