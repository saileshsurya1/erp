<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">

      <title>Village Assign Report : Suryam Group</title>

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

      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      
      <link rel="shortcut icon" href="../images/favicon.png">
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
    <!-- jQuery -->

      <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

      <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous">
        
      </script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    
    <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">

     <script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
    $('#prjct').selectize();
  });
</script>
<style>
.notes {
  background-color: lightgrey;
  width: 300px;
  border: 3px solid red;
  padding: 5px;
  margin: 5px;
  font-style: italic;
}
</style>
  </head>


  <script>
    $(document).ready(function() {
        $("#prjct").change(function() { 
           
          var p_id = $(this).val();
          if(p_id != "") {
              $.ajax({
                url:"getsub.php",
                data:{prid:p_id},
                type:'POST',
                success:function(response) {
                    var resp = $.trim(response);
                    $("#sprjct").html(resp);
                }
              });
          } else {
              $("#sprjct").html("<p>NO RECORDS FOUND</p>");
          }
        });

        
    });
</script>
 <script>
    $(document).ready(function() {
       $("#sprjct").change(function() { 
          var p_id = $("#prjct").val();

          var sp_id = $(this).val();
        
              $.ajax({
                url:"getbutt.php",
                data:{prid:p_id,sprid:sp_id},
                type:'POST',
                success:function(response) {
                    var resp = $.trim(response);
                    $("#butt").html(resp);
                   
                }
              });
        });
    });
</script>
    <body>
 <?php include("../../includes/loader.php"); ?>
        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
           <?php require_once('../../header.php'); // include Header Portion ?>
                 
           <?php require_once('../../menu.php'); // include Menu Portion ?>    
            </nav>


<div id="page-wrapper">
        <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Add BOM</h4>
           
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
          
             <div class="col-lg-12">
           
              <div class="panel-heading">
                <div class="row">
               <div class="col-lg-12">
                  <div class="col-lg-4">
                   <select name="prjct" id="prjct" class="form-control">
                    <option value="">Select Project</option>
                    <?php

                    $prjqry =  mysqli_query($con,"SELECT x.*,y.pname FROM `prj_order` x, `prj_project` y WHERE x.project_name = y.id AND x.`status`='1' AND x.approve_status='1' ORDER BY `pname` ASC ");
                        while($ftprj = mysqli_fetch_object($prjqry)){
                          echo "<option value=".$ftprj->project_name.">".$ftprj->pname."</option>";
                        }
                      ?>
                  </select>
                       
                    </div>

                  <div class="col-lg-4">
					<select name="sprjct" id="sprjct" class="form-control">
                     <option value="">Select Subproject</option>
					</select> 
				 </div>
                  
				 <div class="col-lg-4" id="butt">
		
				 </div>

                 </div>
                  </div>

                </div>
           
   
            </div>
          </div>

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