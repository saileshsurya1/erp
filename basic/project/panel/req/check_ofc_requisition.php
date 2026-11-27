<?php require_once('../../auth.php'); ?>


<?php require_once('../../config.php'); ?>








<!DOCTYPE html>


<html lang="en">


    <head>


        <meta charset="utf-8">


        <meta http-equiv="X-UA-Compatible" content="IE=edge">


        <meta name="viewport" content="width=device-width, initial-scale=1">


       


        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Project Office Requisition :" ;} ?> </title>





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


        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>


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


<!-- SELECTIZE CDNs -->


            <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>


            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />


        <!-- SELECTIZE CDNs -->


		


<!--Clock-->


<script src="../../js/clock.js" type="text/javascript"></script>


<!--//Clock-->


<script>


	$(document).ready(function() { 


	  startclock ();


	})


</script>





<script>


   $(document).ready(function () {


                $('#project_name').selectize({


                    sortField: 'text'


                });


            });


    $(document).ready(function() {


      $("#project_name").change(function() { 


        var p_id = $(this).val();


        if(p_id != "") {


          $.ajax({


            url:"getsubproj.php",


            data:{proj:p_id},


            type:'GET',


            success:function(response) {


              var resp = $.trim(response);


              $("#sp_name").html(resp);


            }


          });


        } else {


          $("#sp_name").html("<option value=''>------- Select --------</option>");


        }


      });


    });


</script>


		


<script>


    $(document).ready(function() {


      $("#sp_name").change(function() { 


        var project_id = $("#project_name").val();


        var sub_id = $("#sp_name").val();


        if(project_id != "") {


          $.ajax({


            url:"get_req_form_check_ofc.php",


            data:{p_id:project_id,sid:sub_id},


            type:'POST',


            success:function(response) {


              var resp = $.trim(response);


              $("[id='check']").html(resp);			  


            }


          });


        }


      });


    });


</script>


<style>


.notes {


  background-color: lightgrey;


  width: 800px;


  border: 3px solid red;


  padding: 5px;


  margin: 5px;


  font-style: italic;


}


</style>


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


                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Project Office Requisition :" ;} ?></h4>


						<span style="font-size:10px; color: #c23611;"></span>


                    </div>


                    <!-- /.col-lg-12 -->


                </div>


			   


                <!-- /.row -->


                <div class="row">


                <!-- Body Starts Here -->  


				<!-- <span style="float:right;">


					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>


				</span> -->	


				


				<!-- <span style="float:right;">


					<button class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>


				</span><br> -->





			<form name="form" method="post" class="forms-sample">


				<fieldset>


					<div class="col-lg-12">


	                    <div class="col-lg-3">


	                    	<?php


								$sel = "SELECT * from prj_project WHERE status= '1' ";


								$res = mysqli_query($con,$sel);





								$new = "SELECT x.pname, y.spname,x.id as pid, y.id as spid FROM `prj_project` x, prj_subproject y WHERE x.ptype = 'Corporate' AND x.id = y.pid ";


								$ress = mysqli_query($con,$new);


								





							?>





							<div class="form-group">


		                      <label for="project_name">Project Name</label>


							  	<select name="project_name" id="project_name" class="form-control">


							  		<option value="">Select Project Name</option>


                                    <?php while ($row = mysqli_fetch_array($ress)) {


							  		 echo "<option value='" . $row['pid'] ."'>" . $row['pname']."</option>";


									} ?>


								</select>


		                    </div>


						</div>


                        <div class="col-lg-3">


                            <div class="form-group">


                                <label for="sp_name">Sub Project Name</label>


                                <select name="sp_name" id="sp_name" class="form-control">


                                    <option value="">---------------</option>


                                </select>


                            </div>


                        </div>


						<div id="check">


							


						</div>


					</div>


				</fieldset><br>


			</form>


				<p style="padding-top:20px;">&nbsp;</p>


							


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





<!-- <script>


	$(document).ready(function(){


  $("#addDays").click(function(event){


    event.preventDefault();


  });


});


</script>  -->





    </body>


</html>


