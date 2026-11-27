<?php
  require_once ('../../auth.php');
  require_once('../../config.php'); 
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO Checkup Operator Report: Suryam Group</title>
        <!-- Bootstrap Core CSS -->     <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->         <link href="../../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->         <link href="../../css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->          <link href="../../css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->  <link href="../../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
      
        <!-- jQuery -->                      <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->  <script src="../../js/bootstrap.min.js"></script>
        <!-- Clock-->                      <script src="../../js/clock.js" type="text/javascript"></script><!--//Clock-->
        <link rel="shortcut icon" href="../../images/favicon.png" />

      <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
         <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
                 <script src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript" charset="utf8"></script>
                <script src="//cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" type="text/css" charset="utf8"></script>
               <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
              <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
             <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
            <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
           <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
         <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
        <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


      <!-- DATETIMEPICKER CDNs -->
         <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

      <!-- //startclock -->
        <script> 
          $(document).ready(function() { 
          startclock (); 
          });
        </script>

      <!-- //DataTable -->
        <script>
          $(document).ready(function() {
            $('#datatable').DataTable({
              responsive: true,
              pagingType: "full_numbers", //'First', 'Previous', 'Next' and 'Last' buttons, plus page numbers.
              dom: 'lBfrtip',
              scrollY: 320,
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
              }]
            }); 
          });
        </script>

      <style>   /*<!-- Style -->*/
        div.form-control{
          color: transparent;
          text-shadow: 0 0 1.5px #000;
        }
        .select2-container .select2-selection--single .select2-selection__rendered {
          display: block;
          padding-left: 75px;
          white-space: nowrap;
        }
      </style>

    </head>
    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
          <?php require_once ('../../header.php'); // include Header Portion ?>
          <?php require_once('../../menu.php');   // include Menu Portion ?>
        </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header">CHECKUP OPERATOR REPORT</h4>
            </div>            <!-- /.col-lg-12 -->
          </div> <!-- // row -->

          <div class="row">
            <div class="col-lg-8">    
              <form name='search' method='get'>
                <!-- operator -->
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="spname"><b style="font-size: 13px; color:#191976;"> Assigned Operator :</b></label>
                    <select type='text' name='spname' placeholder='Search Operator-Name' autocomplete='off' required class="form-control">
                      <option value="">-- Select Operator --</option>
                      <?php
                          $qry2 = "SELECT x.*, y.fullname, y.id AS yid FROM resco_assignment x, mstr_emp y WHERE x.checkup_cleaning ='yes' AND x.status ='1' AND x.person_assigned = y.id GROUP BY y.id";
                          $pby=mysqli_query($con,$qry2); 
                          while ($prepare = mysqli_fetch_object($pby)) { 
                              $selected = ( $prepare->yid==$_GET['spname'] ? ' selected' : '' );
                              echo '<option value="'.$prepare->yid.'"'.$selected.'>'.$prepare->fullname.'</option>';
                          }
                      ?>
                    </select>
                  </div>
                </div>
                <!-- search -->
                <div class="col-sm-12 col-lg-2">
                  <button type="submit" id="search_sbmt" class="btn btn-success btn-sm" name="search_sbmt" style="width:100%; font-family:system-ui; margin-top: 23px; font-weight: bold; font-size:14px;">Search <i class="fa fa-search"></i></button>
                </div>
                <!-- refresh -->
                <div class="col-sm-12 col-lg-2">
                  <a href="checkup_report_operator_new.php" type="reset" class="btn btn-info btn-sm" style="margin-top: 23px; width:55%; padding: 4px;"><span class = "glyphicon glyphicon-refresh"><span></a>
                </div>
              </form> 
      
            </div>
          </div> <!-- // row -->

          <?php
            if(isset($_GET['spname'])) {
              $spname = $_GET['spname'];
              if($spname != '') { 
                ?>
                <a href="download_checkupreport.php?spname=<?php echo $spname; ?>" class="btn btn-success" style="text-decoration:none;float: right; margin-bottom: 5px;">
                  <button class="btn btn-success btn-m float-right" style="background-color:green;">
                    <i class="fa fa-download" aria-hidden="true">_</i>Save as Excel_<i class="fa fa-file-excel-o"></i>
                  </button>
                </a>
                <a href="download_checkupreport_pdf.php?spname=<?php echo $spname; ?>" class="btn btn-danger" style="text-decoration:none;float: right; margin-bottom: 5px;">
                  <button class="btn btn-success btn-m float-right" style="background-color:#9d0606;">
                    <i class="fa fa-download" aria-hidden="true">_</i>Save as PDF_<i class="fa fa-file-pdf-o"></i>
                  </button>
                </a>
                <?php 
              } else {  
                ?>
                <a href="download_checkupreport.php" class="btn btn-info" style="text-decoration:none;float: right; margin-bottom: 5px;"><b>Download</b></a>
                <?php }

            } else {
              ?>
              <a href="download_checkupreport.php" class="btn btn-warning" style="text-decoration:none;float: right; margin-bottom: 5px;">
                <button class="btn btn-warning btn-m float-right" style="background-color:orange; color:black;">
                  <i class="fa fa-download" aria-hidden="true">_</i>Download
                </button>
              </a>
              <?php 
            } ?>
          <!-- /.row -->
          <div class="row">
            <!-- Body Starts Here -->    
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height: 50px;">  </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                  <div class="table-responsive">
                    <table class="table table-striped" id="datatable">
                      <thead> 
                        <tr> 
                          <th>SlNO</th>
                          <th>Assigned Operator</th>
                          <th>Assigned Sites</th>
                          <th>Total Unit</th>
                          <th>View</th>
                        </tr> 
                      </thead> 
                      <tbody>
                        <?php
                        if(isset($_GET['search_sbmt']))
                        {
                          if(isset($_GET['spname']) && $_GET['spname'] !="") {
                            $spname = $_GET['spname'];
                            $spnameS = "person_assigned = '$spname'"; 
                          }
                          else{$spnameS = '1=1';}

                            // $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT x.* FROM resco_assignment x,mstr_emp y WHERE x.checkup_cleaning ='yes' AND x.status ='1' AND x.person_assigned = y.id AND $spnameS GROUP BY x.person_assigned");
                        
                        } else{
                          $result = mysqli_query($con,"SELECT * FROM `resco_assignment` WHERE `checkup_cleaning` ='yes' AND `status` ='1' GROUP BY `person_assigned`");
                        }  
                        $a=1; 
                        while($fetch_prj=mysqli_fetch_object($result))
                        {
                          ?>
                          <tr>
                            <td><?php echo $a; ?></td>
                            <td>
                              <?php 
                              $emp_name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$fetch_prj->person_assigned' AND `status` = '1'");
                              $fetch_emp_name = mysqli_fetch_object($emp_name);
                              echo $fetch_emp_name->fullname;
                              ?>
                            </td>
                            <td>
                              <?php
                              $total_site = mysqli_query($con,"SELECT * FROM `resco_assignment` WHERE `checkup_cleaning` ='yes' AND `person_assigned` = '$fetch_prj->person_assigned' AND `status` ='1'");
                              echo $total_count = mysqli_num_rows($total_site);

                              ?>
                            </td>
                            <td><?php echo $total_count;?> </td>
                            <td> 
                              <a href="project_checkup_report_operator.php?unique=<?php echo $fetch_prj->unique_id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" id='view' ><b>VIEW</b></a>
                            </td>
                          </tr>
                          <?php $a++; 
                        }?>
                      </tbody>
                    </table>
                </div>         <!-- //.table-responsive -->
              </div>          <!-- //.panel-body -->
            </div>           <!-- //.panel -->
          </div>            <!-- //Body Ends Here -->      
        </div>             <!-- //.row -->
      </div>              <!-- //.page-wrapper -->
      <?php require_once('../../footer.php'); ?>
    </div>              <!-- //.wrapper -->
    <!-- Metis Menu Plugin JavaScript -->     <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->         <script src="../../js/startmin.js"></script>
  </body>
</html>
