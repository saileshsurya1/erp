<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Manage TDS : Suryam Group</title>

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
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>

    <script>
      // Form Validation
      $(document).ready(function(){
        
        $("#shwvndr").click(function(){
            
          var vname = $("#vname").val();
          var finyear = $("#finyear").val();

          if(vname ==''){
            $('#vname').css("border","2px solid #ec1313");
            alert("Select The Vendor Name");
            $('#vname').focus();
            return false;
          }

          else if (finyear == '') {
            $('#vname').css("border","1px solid #D3D3D3");

            $('#finyear').css("border","2px solid #ec1313");
            alert("Provide The Financial Year of Whom You Want To See The Vendor's TDS");
            $('#finyear').focus();
            return false;
          }

          else {
            return true;
          }
        });
      });
    </script>

    <!-- Financial Year According To Vendor TDS -->
    <script>
      $(document).ready(function() {
        $("#vname").change(function() {
          var vndr = $(this).val();
          
          if(vndr != "") {
            $.ajax({
              url:"tds_finyr.php",
              data:{vname:vndr},
              type:'POST',
              success:function(response) {
                var resp = $.trim(response);
                $("#finyr").html(resp);
              }
            });
          }
        });
      });
    </script>

    <!-- Fetch of Vendor Details -->
    <script>
      $(document).ready(function() {
        $("#shwvndr").click(function() {
          var vndr = $(vname).val();
          var fyear = $(finyr).val();
          
          if(vndr != "" && fyear != "") {
            $.ajax({
              url:"vendor_tds.php",
              data:{vendor:vndr, fnyr:fyear},
              type:'POST',
              success:function(response) {
                var resp = $.trim(response);
                $("#vndrtds").html(resp);
              }
            });
          }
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
          <div class="col-lg-12">
            <h4 class="page-header">Manage TDS</h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
					<div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading">
                <span>
                  <button onClick='javascript:location.href="addtds.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD TDS</button>
								</span>
							</div>

              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="row">
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label>Select Vendor Name</label>
                      <select class="form-control" name="vname" id="vname">
                        <option value="">--- Select ---</option>
                        <?php
                          $vndrs = mysqli_query($con, "SELECT x.*, y.* FROM `fin_tds_vendor` x, `prj_vendor` y WHERE x.`vendor_id`=y.`id` ORDER BY y.`vendor_name` ASC");
                          while ($fthvndr = mysqli_fetch_object($vndrs)) {
                            echo "<option value='".$fthvndr->id."'>".$fthvndr->vendor_name."</option>";
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label>Financial Year</label>
                      <select class="form-control" name="finyr" id="finyr">
                        <option value="">--- Select ---</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-2">
                    <div class="form-group">
                      <input type="button" class="btn btn-danger" name="shwvndr" id="shwvndr" value="Get Details" style="margin-top: 22px;">
                    </div>
                  </div>
                </div>

                <div id="vndrtds">
                  
                </div>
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
