<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Manage Type : Suryam Group</title>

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
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->

    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <!-- Data tables End-->

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">


    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>

    <script>
      $(document).ready(function() {
        $('#types').DataTable({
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
          <div class="col-md-10">
              <h4 class="page-header"><b>Manage Type</b></h4>
          </div>
          <div class="col-md-2" style="padding-top: 35px;" align="right">
              <a class="btn btn-primary" href="addtype.php" style="font-weight: 600;">Add Type</a>
          </div>
        </div>
			   
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->		
					<div class="col-lg-12">
            <div class="panel panel-default">
              <!-- <div class="panel-heading">
                <span>
                  <button onClick='javascript:location.href="addtype.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD A TYPE</button>
		            </span>

								<span style="float:right;">
  								<form name='search' method='get'>
  									<input type='text' name='typesearch' placeholder='Search Type' autocomplete='off' style="width:100px;" required>
  									<input type='submit' value='Search' class="btn btn-success btn-xs">
  								</form>
								</span>
							<?php //if(isset($_GET['typesearch']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
								  <button onClick='javascript:location.href="mngtype.php"' class="btn btn-primary btn-xs">Refresh</button>
								</span>
							<?php //} ?>
							</div> -->

              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped table-bordered" id="types">
                    <thead>
											<tr>
												<th>#</th>
                        <th>Head</th>
                        <th>Group</th>
                        <th>Sub Group</th>
                        <th>Type</th>
                        <th>Created By</th>
                        <th>Created On</th>
                        <th>Operations</th>
											</tr>
										</thead> 
                    <tbody>
<?php

  $result = mysqli_query($con, "SELECT x.*, y.subgrpnm, z.groupnm, a.headnm, b.fullname FROM `fin_grouping_type` x, `fin_grouping_subgroup` y, `fin_grouping_group` z, `fin_grouping_head` a, `mstr_emp` b WHERE x.`subgrpid`=y.`id` AND x.`groupid`=z.`id` AND x.`headid`=a.`id` AND x.`created_by`=b.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC");

  $i=1;
  while($fetch=mysqli_fetch_object($result))
  {
?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetch->headnm; ?></td>
                        <td><?php echo $fetch->groupnm; ?></td>
                        <td><?php echo $fetch->subgrpnm; ?></td>
                        <td><?php echo $fetch->typenm; ?></td>
                        <td><?php echo $fetch->fullname; ?></td>
                        <td><?php echo $fetch->created_on; ?></td>
                        <td>
                          <!-- <a href="addtype.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                        </td>
		                  </tr>
<?php $i++; } ?>
                    </tbody>
                  </table>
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
