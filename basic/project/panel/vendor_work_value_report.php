<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Vendor Work Value Report : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <script src="jquery.table2excel.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
        <link rel="shortcut icon" href="images/favicon.png" />

        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

        <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <style>
            label{
                text-align: center;
            }
            .glyphicon{
                line-height: 0 !important;
            }
            #download{
              margin-top: 50px;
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
    $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>

<script>
    $(document).ready(function () {
        $('#vndr,#orgntn').selectize({
          sortField: 'text'
        });
    });
</script>

<script>
    $(document).ready(function() {
        $("#vndr").change(function() {
          var vn_id = $(this).val();
          if(vn_id != "") {
            $.ajax({
              url:"get_work_value_report.php",
              data:{vndr_id:vn_id},
              type:'POST',
              success:function(response) {
                var resp = $.trim(response);
                $("#mat_dtls").animate({top: '20px'});
                $("#mat_dtls").fadeIn(3000);
                $("#mat_dtls").html(resp);
              }
            });
          }
        });
    });
</script>

<script>
  $(document).ready(function() {
    $("#to_dt").blur(function() {
      var to_dte = $(this).val();
      var from_dte = $("#frm_dt").val();
      var vnd_id = $("#vndr").val();

      if(to_dte != "") {
        $.ajax({
          url:"get_dt_wrkvlu.php",
          data:{vndr_id:vnd_id,to_dt:to_dte,from_dt:from_dte},
          type:'POST',
          success:function(response) {
            //alert(response);
            var resp = $.trim(response);
            $("#mat_dtls").animate({top: '20px'});
            $("#mat_dtls").fadeIn(3000);
            $("#mat_dtls").html(resp);
          }
        });
      }
    });
  });
</script>

<script>
    $(document).ready(function() {
        $("#vndr").change(function() {
          var ven_id = $(this).val();
          if(ven_id != "") {
            $.ajax({                                                           
              url:"vendor_download.php",
              data:{vnd_id:ven_id},
              type:'POST',
              success:function(response) {
                var td = $.trim(response);
                $("#download").html(td);
              }
            });
          }
        });
    });
</script>

<script>
  $(document).ready(function() {
    $("#to_dt").blur(function() {
      var to_date = $(this).val();
      var from_date = $("#frm_dt").val();
      var vend_id = $("#vndr").val();

      if(to_dte != "") {
        $.ajax({
          url:"get_dt_wrkvlu.php",
          data:{vndr_id:vend_id,to_dt:to_date,from_dt:from_date},
          type:'POST',
          success:function(response) {
            //alert(response);
            var res = $.trim(response);
            $("#download").html(res);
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color:#2e5f77;">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

      <div id="page-wrapper">
         <div class="row">
            <div class="col-lg-12">
              <div class="col-lg-6">
                <h4 class="page-header">Vendor Work Value Report</h4>
              </div>
              <span>
                <div id="download"></div>
              </span>
              <!-- <div class="col-lg-6">
                
                <form method="post" class="form-inline" action="vndr_stck_ftch.php" style="margin-top: 40px;float: right;">
                  <input type="submit" name="stck_rprt" value="Download" class="btn btn-warning btn-xs" style="font-weight: bold;">
                </form>
              </div> -->
            </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right; padding-right:10px;">
                                
                </span>  
                   
        <div class="col-lg-12" style="background-color: #a9a9a9;padding: 20px;border-radius: 15px 30px;">
         
          <div class="col-lg-3">   
              <div class="form-group">
                  <label for="vndr">Vendor</label>
                  <select name="vndr" id="vndr" class="form-control">
                    <option value="">Select Vendor</option>
                    <?php
                      $qryvndr = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' ");
                    
                      while ($rvndr = mysqli_fetch_object($qryvndr)) { 
                        echo "<option value='". $rvndr->id."'>" . $rvndr->vendor_name."</option>";
                      }
                    ?>
                  </select>
              </div>
          </div>
          
          <div class="col-lg-3">   
              <div class="form-group"> 
                  <label for="frm_dt">From Date</label>
                  <div class='input-group date' id='datetimepicker1'>
                      <input type="text" class="form-control" name="frm_dt" id="frm_dt" required placeholder="Select From Date">
                      <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                  </div>
              </div>
          </div>

          <div class="col-lg-3">
              <div class="form-group">
                  <label for="to_dt">To Date</label>
                  <div class='input-group date' id='datetimepicker2'>
                      <input type="text" class="form-control" name="to_dt" id="to_dt" required placeholder="Select To Date">
                      <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                  </div>
              </div>
          </div>
        </div>

        <div class="col-lg-12" style="padding: 20px;" id="mat_dtls">
          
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