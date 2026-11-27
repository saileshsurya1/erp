<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Daily Progress Report :"; } else { echo "Daily Progress Report :" ;} ?> : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}
		</style>
		
<!-- Calendar -->
<script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
<!-- //Calendar -->
		
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>


<script type="text/javascript">
  $(document).ready(function(){
    $("[id='dpr']").click(function(){
      //alert(this.value);
      if($(this).val()=="Yes"){
        window.location.href = "daily_progress_report.php?value=yes";
      }
      else if($(this).val()=="No") {
        window.location.href = "daily_progress_report.php?value=no";
      }else if($(this).val()=="Store"){
        window.location.href = "daily_progress_report.php?value=store";
      }
      else{
        window.location.href = "daily_progress_report.php?value=Site_Visit";
      }
      });
  });
</script>

   </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Daily Progress Report :"; } else { echo "Daily Progress Report :" ;} ?></h4>
						<br>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row col-lg-12">
                <!-- Body Starts Here -->  	
				
				<span style="float:right;">
					<button onClick='javascript:location.href="view_report.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
				?>
			<!-- <div class="col-lg-12"> -->
               <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                    <fieldset>
                        <legend><h5><b>Work Details</b></h5></legend>
                    </fieldset>
                        
                    <input type="radio" name="dpr" id="dpr" value="Yes"> Yes &nbsp; &nbsp;
                    <input type="radio" name="dpr" id="dpr" value="No"> No Work &nbsp; &nbsp;
                    <input type="radio" name="dpr" id="dpr" value="Store"> Store &nbsp;&nbsp;
                    <input type="radio" name="dpr" id="dpr" value="Site_Visit"> Site Visit                               
                </form>
                <p style="padding-top:20px;">&nbsp;</p>         
            <!-- </div> -->
							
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
