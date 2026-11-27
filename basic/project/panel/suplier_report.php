<?php require_once('../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Suplier Report Details: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />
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
      $("#sp_name").change(function() { 
        var p_id = $("#project_name").val();
        var sp_id = $("#sp_name").val();
        if(p_id != "") {
          $.ajax({
            url:"get_rfq.php",
            data:{prid:p_id,sid:sp_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#req").html(resp);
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">   
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">

				 <div class="row">

          
                    <div class="col-lg-12">
                        <h5 class="page-header" style="color: brown;">SUPPLIER REPORT DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                    <span style="float:right;">
                      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
                    </span>
                </div>

            <div class="col-lg-3">
              <?php
                $sel = "SELECT * from prj_supplier WHERE status= '1' ORDER BY `supplier_name` ASC  ";
                $res = mysqli_query($con,$sel); 
              ?>
              <div class="form-group">
                  <label for="suplr_name">Supplier Name</label>
                  <select name="suplr_name" id="suplr_name" class="form-control">
                    <option value="">Select Supplier Name</option>
                  <?php while ($row = mysqli_fetch_array($res)) { ?>
                    <?php echo "<option value='" . $row['id'] ."'>" . $row['supplier_name']."</option>";
                  } ?>
                </select>
            </div>
          </div>

            <div class="col-lg-3">
              <?php
                $sel = "SELECT * from prj_subproject";
                $res = mysqli_query($con,$sel); 
              ?>
              <div class="form-group">
                <label for="sp_name">Sub Project Name</label>
                <select name="sp_name" id="sp_name" class="form-control">
                  <!-- <?php
                    //if(isset($_GET['id'])) { // Only for Update Purpose
                    //$idp = $_GET['id'];
                    //$unitor=mysqli_query($con,"SELECT x.*,y.* FROM `prj_order` x, `prj_subproject` y, `prj_order_details` z WHERE x.`unique_id` = $idp AND z.sp_name = y.id AND z.`status`='1'");
                    //$getunitor = mysqli_fetch_object($unitor);

                    //echo '<option value="'. $getunitor->id. '">' . $getunitor->spname .'</option>';
                    //}
                  ?> -->
                  <option value="">---------------</option>
                  
                </select>
              </div>
            </div>

            <div class="col-lg-12 req" id="req"></div>
          

        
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
