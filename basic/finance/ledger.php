<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Manage Ledger : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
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

    <!-- Used For Auto Typing Search -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />     -->
    <!-- // Used For Auto Typing Search-->  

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
      $("#ledgtyp").change(function() {
        var ldgrt = $(this).val();
        
        if(ldgrt != "") {
          $.ajax({
            url:"get_persons.php",
            data:{ledgtyp:ldgrt},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#ledgerof").html(resp);
            }
          });
        }
      });
    });
  </script>

  <!-- Fetch of Vendor Details -->
  <script>
    $(document).ready(function() {
      $("#shwlgr").click(function() {
        var lgrtyp = $(ledgtyp).val();
        var lgrof = $(ledgerof).val();
        
        if(lgrtyp != "" && lgrof != "") {
          $.ajax({
            url:"get_ledger.php",
            data:{lgrtype:lgrtyp, lgof:lgrof},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#ledgerdetails").html(resp);
            }
          });
        }
      });
    });
  </script>

  <!-- Used For Auto Typing Search -->        
  <!-- <script type="text/javascript">
    $(document).ready(function () {
        $('#ledgerof').selectize({
            sortField: 'text'
        });
    });
  </script> -->
  <!-- //Used For Auto Typing Search -->  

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
          <div class="col-lg-12">
            <h4 class="page-header">Manage Ledger</h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
			   
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
					<div class="col-lg-12">
            <div class="panel panel-default">
              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="row">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label>Ledger Type</label>
                      <select class="form-control" name="ledgtyp" id="ledgtyp" required>
                        <option value="">Select The Type of Ledger</option>
                        <option value="Vendor">Vendor</option>
                        <option value="Supplier">Supplier</option>
                        <option value="Customer">Customer</option>
                        <option value="Employee">Employee</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">  
                      <label>Ledger Of</label>
                      <select name="ledgerof" id="ledgerof" class="form-control" required>
                        <option value=''>Type to Select Name</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <input type="button" name="shwlgr" id="shwlgr" value="Show Ledger" class="btn btn-danger mr-2" style="margin-top: 20px;">
                  </div>
                </div>

                <div id="ledgerdetails">
                  
                </div>
              </div>
            </div>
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
