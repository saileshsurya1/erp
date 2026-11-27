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
      <link href="../../css/responsive.css" rel="stylesheet">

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
      <link rel="shortcut icon" href="../../images/favicon.png" />
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
      <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <!--Data Table-->  
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <!--End Data Table-->
      <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">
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
         $(document).ready(function() {
             $("#vndr").change(function() {
         
               var vn_id = $(this).val();
               //var prj_id = $("#prjct").val();
               //var sprj_id = $("#sprjct").val();
         
               if(vn_id != "") {
                 $.ajax({
                   url:"getassign_rpt.php",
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
      <script>
         function vndassign_close_report(){
           var sprj_id = $("#sprjct").val();
           var prj_id = $("#prjct").val();
           var vndr_id = $("#vndr").val();
           //alert(vndr_id);  
               $.ajax({
               url:"getvendor_assign_close_report.php",
               data:{pct_id:prj_id,spct_id:sprj_id,vnd_id:vndr_id},
               type:'POST',
               success:function(response) {
                 var resp = $.trim(response);
                 $("#mat_dtls").html(resp);
               }
             });
           }
      </script>
      <script>
         function vndassign_all_report(){
           var sprj_id = $("#sprjct").val();
           var prj_id = $("#prjct").val();
           var vndr_id = $("#vndr").val();
           //alert(prj_id);
               $.ajax({
               url:"getassign_rpt.php",
               data:{pct_id:prj_id,spct_id:sprj_id,vndr_id:vndr_id},
               type:'POST',
               success:function(response) {
                 var resp = $.trim(response);
                 $("#mat_dtls").html(resp);
               }
             });
           }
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
            <section class="top-sec">
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="page-header alert-success p-3">Vendor Assign Report</h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12">
                      <div id="download"></div>
                  </div>
               </div>

                <div class="row">
                   <!-- Body Starts Here -->  
                   <span style="float:right; padding-right:10px;">
                   </span>  
                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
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
                         <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="prjct">Project</label>
                               <select name="prjct" id="prjct" class="form-control" onchange="vndassign_all_report()">
                                  <option value="">---------------------</option>
                               </select>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="sprjct">Sub Project</label>
                               <select name="sprjct" id="sprjct" class="form-control" onchange="vndassign_all_report()">
                                  <option value="">---------------------</option>
                               </select>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-3 col-sm-6 col-xs-3">
                             <div class="form-group text-right">
                                <div style="margin-top: 23px;">
                                   <a href="new_vendor_assign_report.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                                </div>
                             </div>
                         </div>
                      </div>
                   </div>    
                </div>

                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="mat_dtls"></div>
                </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <script>
         $(document).ready(function() {
         $('#vndr').select2();
         });
      </script>
     
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
   </body>
</html>