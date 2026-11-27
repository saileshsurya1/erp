<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Job Order : Suryam Group</title>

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

        
        
        <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
    startclock();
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
                        <h4 class="page-header">Job order type:</h4>
                       
                
                         <span style="float:right;">
                            <a href="vw_job_order_rqst.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span> 
                 </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div  class="row">
                <!-- Body Starts Here --> 


                <div class="col-lg-12">
                  <div class="col-lg-4">
                                <div class="form-group">
                                </div>
                              </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="job_type"><span style="color:#35535B;margin-left:115px;font-size: 15px;">Choose Job order type</span></label>
                                    <select name="job_type" id="job_type" class="form-control" required>
                                      <option value="">--Select--</option>
                                       
                                    <option value="1">Normal</option>
                                    <option value="2">Rate contract</option>
                                      
                                    </select>
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                </div>
                              </div>
                            
     <script>
    $(document).ready(function() {
      $("#job_type").change(function() { 
        var sals = $(this).val();
        if(sals != "") {
            if(sals=='1')
                {
                    window.location.href = "job_order_rqst.php?job_type="+sals;
                }
                else{
                     window.location.href = "job_order_rqst_ratecont.php?job_type="+sals;
                }          
        }
      });
    });
</script>                     </div>
             	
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
        
        <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
<script>
$(document).ready(function() {  
  
  $('#proid').DataTable();
});

</script>
    </body>
</html>
