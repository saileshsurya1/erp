<?php 
require_once('../../../auth.php');
require_once('../../../config.php'); 
require_once('function_api.php');


?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>Unit API : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../../../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../../../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../../../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../../../css/startmin.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../../../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <!-- <script src="../js/bootstrap.min.js"></script> -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->
    
    <link rel="shortcut icon" href="../../../images/favicon.png" />
    <!--Clock-->
    <script src="../../../js/clock.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script> 
    <!--//Clock-->
    <script>
      $(document).ready(function() {
        startclock ();
      })
    </script>


   

    <!-- Script for DateTimepickers -->
    <script>
      $(function () {
        $('#from_dt,#to_date').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });
    </script>
    </head>
    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
        <?php require_once('../../../header.php'); // include Header Portion ?>

        <?php require_once('../../../menu.php'); // include Menu Portion ?>

        </nav>

        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">INSERT WMS DATA MANUALLY</h3>
            </div>
            <!-- /.col-lg-12 -->
          </div>

          <!-- /.row -->
          <div class="row" style="margin: auto;">
          <!-- Body Starts Here -->
          <span style="float:right;">
      
          </span>
          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            <fieldset>
              <div class="row">
                <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="from_dt">From Date</label>
                    <input type="text" class="form-control" name="from_dt" id="from_dt" placeholder="Mention From Date" autocomplete="off" required>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="to_date">To Date</label>
                    <input type="text" class="form-control" name="to_date" id="to_date" placeholder="Mention To Date" autocomplete="off" required>
                  </div>
                </div>
                <div class="col-lg-4"> 
                  <div class="form-group">
                    <input type="submit" name="insert" id="insert" value="Insert WMS DATA" class="btn btn-success mr-2" onclick="insertData()" style="margin-top: 20px; float: right;">
                  </div>
                </div>
              </div>
              </div>
            </fieldset>
          
          <p style="padding-top:20px;">&nbsp;</p>


        <!-- //Body Ends Here -->     
        </div>
        <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
    <?php require_once('../../../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../../../js/startmin.js"></script>
    <script>
      $(function() {
        $("#unit_key").chosen();
        $("#parmnm").chosen();
        // $("#mat_name").chosen();
      });
      function insertData(){
            var fromdate = $('#from_dt').val();
            var todate = $('#to_date').val();
        
                $.ajax({
                    url:"ajaxManualWmsdatainsert.php",
                    data:{from_dt:fromdate,to_dt:todate},
                    type:'POST',
                    success:function(response){
                        
                    }
                });
            
        }
    </script>
   
  </body>
</html>
