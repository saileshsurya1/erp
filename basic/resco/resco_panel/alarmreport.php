<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Trackso Alarm Report</title>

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
<link rel="stylesheet" href=
"https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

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
        $('#bnkaccs tfoot th').each(function () {
                var title = $(this).text();
                $(this).html('<input type="text" placeholder="Search ' + title + '" />');
            });
        $('#bnkaccs').DataTable({
          initComplete: function () {
                    this.api()
                        .columns()
                        .every(function () {
                            var that = this;
        
                            $('input', this.footer()).on('keyup change clear', function () {
                                if (that.search() !== this.value) {
                                    that.search(this.value).draw();
                                }
                            });
                        });
                },
          dom: 'lBfrtip',
              scrollY: 300,
             
              scrollX: true,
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
    <style>
        .py-2 {

        padding-top: 8px!important;

        padding-bottom: 8px!important;

        }
        .w-100 {

        width: 100%!important; 

        }
    </style>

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
            <h4 class="page-header mark  alert-success p-3">Trackso Alarm Report</h4>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12">
              
          <form name='search' method='get'>
                    <div class="form-group  col-sm-12 col-lg-3">
                      <label for="pid"><b>SITE NAME</b></label>
                          <select name="site_id[]" id="site_id" class="form-control " multiple="multiple">
                          <option value="">--All Sites--</option>
                          <?php
                           $pq= "SELECT site_key,site_name FROM `resco_site`";
                          $pfq=mysqli_query($con,$pq); 
                            while ($pgq = mysqli_fetch_object($pfq)){
                              if(isset($_GET['site_id'])){
                                foreach($_GET['site_id'] as $sitee){
                                  $selected = ( $pgq->site_key==$sitee ? ' selected' : '' );
                                  echo '<option value="'.$pgq->site_key.'"'.$selected.'>'.$pgq->site_name.'</option>';
                                }
                              }
                              else{
                                echo '<option value="'.$pgq->site_key.'">'.$pgq->site_name.'</option>';
                              }
                            }
                          ?>
                      </select>
                    </div>
                  
                  <div class="form-group col-sm-12 col-lg-3">
                 
                    <label for="pid"><b>Choose Your Date</b></label>
                    <div class='input-group date' id='datepicker1'>
                    <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1" required>
                          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                  
                  </div>
                  <div class="form-group col-sm-12 col-lg-3">
                  
                  <label for="pid"><b>To Date</b></label>
                    <div class='input-group date' id='datepicker2'>
                    <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                
                  </div>
                  <div class="col-sm-12 col-lg-2">
                  <input type="submit" id="srcbtn" name="search" value="search" class="btn btn-success" style="margin-top: 20px;">
                  </div>
                  <div class="col-sm-12 col-lg-1">
                    <a href="alarmreport.php" type="button" class="btn btn-info" style="margin-top: 20px;"><span class = "glyphicon glyphicon-refresh"><span></a>
                  </div>
                </form>
              </div>
          <!-- /.col-lg-12 -->
        </div>
        
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="height: 40px;">
              <?php 
                          if(isset($_GET['site_id'])){ 
                              $_SESSION['site_id'] = $site_id = $_GET['site_id'];
                              $date_1 = $_GET['date1'];
                              $date_2 = $_GET['date2']; 
                              $edt = date('Y-m-d');
                              $bf1year=date('Y-m-d', strtotime('-365 day', strtotime($edt)));
                               $page="trackso_alarm_pdfdownload.php?date1=". $date_1."&date2=". $date_2 ;
                               $page2="trackso_alarm_excelexport.php?date1=". $date_1."&date2=". $date_2 ;
                      ?>    

                      <form method="post" class="form-inline" action=<?php echo $page ?> >
                          <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                      </form>
                      <form method="post" class="form-inline" action=<?php echo $page2 ?> >
                          <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                      </form>
                  <?php } ?> 
              </div>
              <?php //if(isset($_GET['date1'])){ ?>
              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                    <table border="1px solid" class="table table-striped w-100" id="bnkaccs">
                        <thead style="background-color:#bec3ac;">
                           <tr>
                                <th>Sl No.</th>
                                <th>START TIME</th>
                                <th>END TIME</th>
                                <th>SITE KEY</th>
                                <th>SITE NAME</th>
                                <th>UNIT KEY</th>
                                <th>UNIT NAME</th>
                                <th>FAULT CODE</th>
                                <th>DESCRIPTION</th>
                          </tr>
                        </thead>
                            <?php
                             
                             $date1 = date("Y-m-d");
                              if(isset($_GET['date1']) && $_GET['date1']!=''){
                                  $date1=$_GET['date1'];
                                  $date2=$_GET['date2'];
                                  $dtstmt="WHERE DATE(resco_tracso_alaram_data.start_time) BETWEEN '$date1' AND '$date2'";
                              }else $dtstmt="WHERE 1=1";
                              if(!isset($_GET['site_id'])){
                                $siteqry="1=1";
                              }else{
                              foreach ($_GET['site_id'] as $siteid){
                                  $siteqry=$siteqry." OR site_key='".$siteid."'";
                                }
                                $siteqry=ltrim($siteqry,' OR ');
                              }
                                  
                                  $alaramdetails="SELECT * FROM `resco_tracso_alaram_data` $dtstmt AND ( $siteqry)";
                                  $alaramdetailsqry=mysqli_query($con,$alaramdetails);
                            
                              
                                ?>
                            
                          <tbody>
                                <?php 
                                $i=0;
                                while($alaramdetailsql =mysqli_fetch_object($alaramdetailsqry))
                                {
                                $i++;
                             
                              
                                            ?>
                                            <?php // if($checkrowkey >0){ ?>
                                              <tr>
                                                    <td><?php  echo $i; ?></td> 
                                                    <td><?php echo $alaramdetailsql->start_time; ?></td>  
                                                    <td><?php echo $alaramdetailsql->end_time; ?></td>  
                                                    <td><?php echo $alaramdetailsql->site_key; ?></td>  
                                                    <td><?php echo $alaramdetailsql->sitename; ?></td>  
                                                    <td><?php echo $alaramdetailsql->unit_key; ?></td>  
                                                    <td><?php echo $alaramdetailsql->unitname; ?></td>  
                                                    <td><?php echo $alaramdetailsql->Fault_Code; ?></td>  
                                                    <td><?php echo $alaramdetailsql->description; ?></td>  
                                                   
                                              </tr>
                                              <?php } 
                                              //}?>
                           
                          </tbody>
                          <tfoot>
                                  <tr>
                                    <th>Sl No.</th>
                                    <th>START TIME</th>
                                    <th>END TIME</th>
                                    <th>SITE KEY</th>
                                    <th>SITE NAME</th>
                                    <th>UNIT KEY</th>
                                    <th>UNIT NAME</th>
                                    <th>FAULT CODE</th>
                                    <th>DESCRIPTION</th>
                                </tr>
                          </tfoot>
                                    
                    </table>
                                                
                </div>
       
              </div>
              <?php // } ?>
           
              <!-- /.panel-body -->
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
