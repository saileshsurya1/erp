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

        <style>
  @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);
  .heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
  .heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
  .content-quality{float:left;width:193px;}
  .content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
  .content-quality p span{display:block;}
  .tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
  .tabtop .active a:before{content:"";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}
  .tabtop li a:hover{color:#e31837 !important;text-decoration:none;}
  .tabtop .active a:hover{color:#fff !important;}
  .tabtop .active a{background-color:#e31837 !important;color:#FFF !important;}
  .margin-tops{margin-top:30px;}
  .tabtop li a:last-child{padding:10px 22px;}
  .thbada{padding:10px 28px !important;}
  section p{font-family:'Lato', sans-serif;}
  .margin-tops4{margin-top:20px;}
  .tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}
  .services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}
  .services a:hover{color:#000;}
  .services h1{margin-top:0px !important;}
  .heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}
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
              url:"get_assign_report.php",
              data:{vndr_id:vn_id},
              type:'POST',
              success:function(response) {
                var resp = $.trim(response);
                $("#mat_dtls").animate({top: '20px'});
                $("#mat_dtls").fadeIn(3000);
                $("#mat_dtls").html(resp);
                $("#headdiv").show();
              }
            });

           
          }
        });
    });
</script>
<script>
    $(document).ready(function() {
        $("#vndr").change(function() { 

          var vn_id = $(this).val();
          if(vn_id != "") {
              $.ajax({
              url:"get_vndrassign_prj.php",
              data:{vndr_id:vn_id},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);
                  $("#prjct").html(resp);
                }
              });
          } 
        });
    });
</script>
<script>
    $(document).ready(function() {
        $("#vndr").change(function() { 

          var vn_id = $(this).val();
          if(vn_id != "") {
              $.ajax({
              url:"vendorassign_download.php",
              data:{vndr_id:vn_id},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);
                  $("#download").html(resp);
                }
              });
          } 
        });
    });
</script>
<script>
    $(document).ready(function() {
        $("#prjct").change(function() { 
          var p_id = $(this).val();
          if(p_id != "") {
              $.ajax({
                url:"getasignsub.php",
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
        $("#prjct").change(function() { 
          var prj_id = $(this).val();
           var vndr_id = $("#vndr").val();
          if(prj_id != "") {
              $.ajax({
                url:"get_assign_report.php",
                data:{pct_id:prj_id,vnd_id:vndr_id},
                type:'POST',
                success:function(response) {

                    var resp = $.trim(response);
                   $("#mat_dtls").html(resp);
                }
              });
          } 
        });
    });
</script>


<script>
    $(document).ready(function() {
        $("#prjct").change(function() { 
          var prj_id = $(this).val();
           var vndr_id = $("#vndr").val();
          if(prj_id != "") {
              $.ajax({
                url:"vendorassign_download.php",
                data:{pct_id:prj_id,vnd_id:vndr_id},
                type:'POST',
                success:function(response) {

                    var resp = $.trim(response);
                   $("#download").html(resp);
                }
              });
          } 
        });
    });
</script>

<script>
  $(document).ready(function() {
    $("#sprjct").change(function() { 
      var sprj_id = $(this).val();
      var prj_id = $("#prjct").val();
      var vndr_id = $("#vndr").val();
      if(sprj_id != "") {
        $.ajax({
          url:"get_assign_report.php",
          data:{pct_id:prj_id,spct_id:sprj_id,vnd_id:vndr_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#mat_dtls").html(resp);
          }
        });
      }
    });
  });
</script>

<script>
  $(document).ready(function() {
    $("#sprjct").change(function() { 
      var sprj_id = $(this).val();
      var prj_id = $("#prjct").val();
      var vndr_id = $("#vndr").val();
      if(sprj_id != "") {
        $.ajax({
          url:"vendorassign_download.php",
          data:{pct_id:prj_id,spct_id:sprj_id,vnd_id:vndr_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#mat_dtls").html(resp);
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
                <h4 class="page-header">Vendor Assign Report</h4>
              </div>
             <span>
                <div id="download"></div>
              </span>
              <!--<div class="col-lg-6">
                
                <form method="post" class="form-inline" action="vndr_stck_ftch.php" style="margin-top: 40px;float: right;">
                  <input type="submit" name="stck_rprt" value="Download" class="btn btn-warning btn-xs" style="font-weight: bold;"> <br></br>
                </form>
              </div>-->
            </div> 
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right; padding-right:10px;">
                                
                </span>  
                   
        <div class="col-lg-12" style="background-color:#d9edf7;padding: 5px;border-radius:20px 20px;">
         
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
          <div style="display:none;padding-left:0px;" id="headdiv">
          <div class="col-lg-3">   
              <div class="form-group" > 
                  <label for="prjct">Project</label>
                  <select name="prjct" id="prjct" class="form-control">
                    <option value="">---------------------</option>
                  </select>
              </div>
          </div>

          <div class="col-lg-3">   
              <div class="form-group"> 
                  <label for="sprjct">Sub Project</label>
                  <select name="sprjct" id="sprjct" class="form-control">
                    <option value="">---------------------</option>
                  </select>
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