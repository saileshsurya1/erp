<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Transport Invoice Processing : Suryam Group</title>

      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script> 
      <link rel="shortcut icon" href="images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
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
      <script>
         $(document).ready(function() { 
         
           startclock ();
         
         })
         
      </script>
      <script>
         $(document).ready(function() {
            $('#pro_id').DataTable({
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
         
         function getDtls()
         {
            var vl = document.getElementById('org').value;
            $('#lddtl').load('getdtl_transport.php?vl='+vl).fadeIn('fast');
         }
         
      </script>
   </head>
   <body>
      <script>
         $(function () {
            $("select#org").val('1000').trigger('change');
         });
      </script>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12">
                     <h4 class="page-header alert-success p-3">Transport Invoice Processing</h4>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-3 col-xs-12">
                    <select name="org" id="org" class="form-control" onchange="getDtls()">
                     <option value="1000">All</option>
                     <?php
                        $sqr = mysqli_query($con,"select * from prj_organisation where status='1'") or die(mysqli_error($con));
                        while($rrr = mysqli_fetch_object($sqr))
                        {
                            $oid = $rrr->id;
                            $organisation_nm = $rrr->organisation;
                            ?>
                     <option value="<?php echo $oid; ?>"><?php echo $organisation_nm; ?></option>
                     <?php
                        }
                        ?>
                  </select>
                 </div>
               </div>
               <div class="row">  
                <div class="col-lg-12 col-md-12 mt-2">
                  <div class="panel panel-default panel-info">
                     <div class="panel-heading clearfix pb-0">
                       <ul class="nav nav-tabs">
                           <li class="active"><a href="#pndng" data-toggle="tab">Pending  &nbsp; <?php /*if($empids == '74' || $empids == '72' || $empids == '287'){ echo '<b><font color="red" size="2">'.$firstcounta.'</font></b>'; }else{  echo '<b><font color="red" size="2">'.$secondcounta.'</font></b>'; }*/ ?></a></li>
                           <li><a href="#cmpltd" data-toggle="tab">Completed &nbsp; <?php /*if($empids == '74' || $empids == '72' || $empids == '287'){ echo '<b><font color="green" size="2">'.$firstcountp.'</font></b>'; }else{ echo '<b><font color="green" size="2">'.$secondcountp.'</font></b>'; }*/ ?></a></li>
                        </ul>
                    </div>
                     <div class="panel-body">
                       <div id="lddtl" class="table-responsive"></div> 
                    </div>
                  </div><!-- /panel-default-->
                </div><!-- /col-lg-12 -->                         
              </div><!-- /.row -->
                 
            </section>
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