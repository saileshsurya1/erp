<?php require_once('../../config.php'); ?>
 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Bill generation Report : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />

        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <style>
            label{
                text-align: center;
            }
            .glyphicon{
                line-height: 0 !important;
            }
        </style>

        <!-- DATETIMEPICKER CDNs -->
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
   $(function () {
    $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>
    </head>
    <body>
<script>
        $(document).ready(function(){
            $('#proj').change(function(){
                project = $(this).val();
                //alert(project);
                if(project != ''){
                    $.ajax({
                        url:'check.php',
                        data:{pro_id:project},
                        type:'POST',
                        success:function(bat){
                            var sd = $.trim(bat);
                            $('#ss').html(sd);

                        }

                    });
                }
            });

            
        });
    </script>
        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color:#2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Bill generation Report</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right; padding-right:10px;">
                                
                                <!-- <form method="post" class="form-inline" action="downld_reprt.php"> 
                                    
                                    <input type="submit" name="smtdown_treport" value="Download ALL" class="btn btn-warning btn-xs"> 
                                
                                </form>  -->
                                
                </span>  
				
			<form name="form" method="get" class="forms-sample">							
				<div class="col-lg-12">
                   
				   <div class="col-lg-3">   
                        <div class="form-group"> 
                            <label for="date">Project Name</label>
                            <div class='form-group'>
                                <select name="project" id="proj" class="form-control">
                                <option value="">SELECT PROJECT</option>
                                <?php
                                $sql = "SELECT * FROM prj_project WHERE status='1' ORDER BY pname ASC";
                                $res = mysqli_query($con,$sql);
                                while($row = mysqli_fetch_object($res)) { ?>
                                <option value="<?php echo $row->id;?>"><?php echo $row->pname;?></option>
                                <?php 
                            }
                                ?>
                            </select><br><br>
                            
                            </div>
                        </div>
                    </div>


					
					<!-- <input type="submit" id="search" value="Get Details" class="btn btn-success btn-xs" style="margin-top:23px;"> -->
												 
				</div>
                <div id="ss">
                                
                            </div>
                    
			</form>	
							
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