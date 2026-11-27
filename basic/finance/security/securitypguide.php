<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VIEW SOP Details : Suryam Group</title>
  <!-- Bootstrap Core CSS -->
  <link href="../css/bootstrap.min.css" rel="stylesheet">
  <!-- MetisMenu CSS -->
  <link href="../css/metisMenu.min.css" rel="stylesheet">
  <!-- Timeline CSS -->
  <link href="../css/timeline.css" rel="stylesheet">
  <!-- Custom CSS -->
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
  <!-- <script src="../js/bootstrap.min.js"></script> -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
  <!-- DATETIMEPICKER CDNs -->
  <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
  <!-- DATETIMEPICKER CDNs -->
  <link rel="shortcut icon" href="../images/favicon.png" />
  <!--Clock-->
  <script src="../js/clock.js" type="text/javascript"></script>
  <!--//Clock-->
  <!-- Data tables-->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <link href="../css/startmin.css" rel="stylesheet">
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() {
  startclock ();
})
</script>
    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion
      ?>
      <?php require_once('../menu.php'); // include Menu Portion
      ?>
            </nav>
            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Process Guide</h4>
	<span style="float:right;"><a href="uploads/Sop_Requirement.pptx" class="btn btn-success btn-xs">Download PPT</a></span>

                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
                    <h4><u>SOP Monitoring System </u><br><br></h4>
                    <ul>
                        <li>After Login, We first Manage SOP requirements.</br>
                    <strong>"Menu->Master Data->sop->manage sop requirement</strong>
                        </li>
                        <li>Then We Create sop</br>
                    <strong>"Menu->sop->Create sop"</strong></li></br>
                        <li>We Can View all the Created sop list .</br>
                    <strong>"Menu->sop->sop list->all list"</strong></li></br>
                        <li>We Can View all the sop list that have remaining review days.</br>
                    <strong>"Menu->sop->sop list->Review list"</strong></li></br>
                        <li>We Can View all the sop list that are pending for approvals .</br>
                    <strong>"Menu->sop->sop list->pending list"</strong></li></br>
                        <li>We Can View all the final approved sop list .</br>
                    <strong>"Menu->sop->sop list->final list"</strong></li></br>
                    </ul>
				<!-- //Body Ends Here -->
                </div>
                <!-- /.row -->
            </div>
  <?php require_once('../footer.php'); ?>
  </div>
  <!-- /#wrapper -->
  <!-- Metis Menu Plugin JavaScript -->
  <script src="../js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript -->
  <script src="../js/startmin.js"></script>
</body>

</html>

            </div>
            <!-- /.table-responsive -->
          </div>
          <!-- /.panel-body -->
        </div>
        <!-- /.panel -->
      </div>
      <!-- //Body Ends Here -->
    </div>
    <!-- /.row -->
  </div>
  <?php require_once('../footer.php'); ?>
  </div>
  <!-- /#wrapper -->
  <!-- Metis Menu Plugin JavaScript -->
  <script src="../js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript -->
  <script src="../js/startmin.js"></script>
</body>

</html>