<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Vendor Payment Approval : Suryam Group</title>

          <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
         <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
    <!-- Bootstrap Core CSS -->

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
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <!-- fetch of Amount Ranges -->
      <script type="text/javascript">
         function getAmounts(stat) {
           $.ajax({
             url:"vndr_amounts.php",
             data:{sts:stat},
             type:'POST',
             success:function(result) {
               var res = $.trim(result);
               $("#vwAmts").html(res);
             }
           });
         }
      </script>
      <!-- End of fetching Amount Ranges -->
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                       <h4 class="page-header alert-success p-3 mb-2">Vendor Payment Approval</h4><!-- D -->
                    </div>
                 </div>

               <div class="row">
                  <!-- Body Starts Here -->
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix">
                           <div class="panel-title pull-left p-0">
                               <ul class="nav nav-tabs fw-bolder" style="font-size: 14px;">
                                    <li><a data-toggle="tab" href="#pending" onclick="getAmounts('pending')">Pending</a></li>
                                    <?php // if ($_SESSION['ERP_SESS_ID'] == '215') { ?>
                                    <li><a data-toggle="tab" href="#holdobj" onclick="getAmounts('holdobj')">Hold / Object</a></li>
                                    <?php // } ?>
                               </ul>
                           </div>
                           <div class="pull-right"></div>
                        </div>

                        <!-- /.panel-heading -->
                        <div class="panel-body p-0">  
                           <div class="tab-content" id="vwAmts"></div>
                        </div>
                        <!-- /.panel-body -->
                     </div>
                     <!-- /.panel -->
                  </div>
                  <!-- //Body Ends Here -->
               </div>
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