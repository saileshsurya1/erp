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
      <link href="../../css/responsive.css" rel="stylesheet">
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
             $("#prjct").change(function() { 
                $("#pend").val('');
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
             $("#sprjct").change(function() {
               $("#pend").val('');
             $("#mat_dtls").html('<div id="loader"></div><div id="pageoverlay"></div>'); 
               var p_id = $('#prjct').val();
               var sp_id = $(this).val();
         
               if(sp_id != "") {
                   $.ajax({
                     url:"get_village_assign.php",
                     data:{prid:p_id,sprid:sp_id},
                     type:'POST',
                     success:function(response) {
                         var resp = $.trim(response);
                         $("#mat_dtls").html(resp);
                     }
                   });
               } else {
                   $("#mat_dtls").html("<p>NO RECORDS FOUND</p>");
               }
             });
         });
      </script>
      <script>
         $(document).ready(function() {
             $("#sprjct").change(function() {
             $("#mat_dtls").html('<div id="loader"></div><div id="pageoverlay"></div>'); 
               var p_id = $('#prjct').val();
         
         
               var sp_id = $(this).val();
         
               if(sp_id != "") {
                   $.ajax({
                     url:"getvillagebm.php",
                     data:{prid:p_id,sprid:sp_id},
                     type:'POST',
                     success:function(response) {
                         var resp = $.trim(response);
                         $("#bms").html(resp);
                     }
                   });
               } else {
                   $("#bms").html("<p>NO RECORDS FOUND</p>");
               }
             });
         });
      </script>
      <script>
         $(document).ready(function() {
             $("#bms").change(function() {
             $("#pend").val('');
             $("#mat_dtls").html('<div id="loader"></div><div id="pageoverlay"></div>'); 
               var p_id = $('#prjct').val();
               var sp_id = $('#sprjct').val();
               var bms = $('#bms').val();
         
               if(sp_id != "") {
                   $.ajax({
                     url:"get_village_assign.php",
                     data:{prid:p_id,sprid:sp_id,bm:bms},
                     type:'POST',
                     success:function(response) {
                         var resp = $.trim(response);
                         $("#mat_dtls").html(resp);
                     }
                   });
               }else {
                   $("#mat_dtls").html("<p>NO RECORDS FOUND</p>");
               }
             });
         });
         
         
      </script>
      <script>
         $(document).ready(function() {
             $("#pend").change(function() {
             $("#mat_dtls").html('<div id="loader"></div><div id="pageoverlay"></div>'); 
               var p_id = $('#prjct').val();
                var pend = $('#pend').val();
               var sp_id = $('#sprjct').val();
               var bms = $('#bms').val();
               var pend = $('#pend').val();
         
               if(sp_id != "") {
                   $.ajax({
                     url:"get_pendvillage_assign.php",
                     data:{prid:p_id,sprid:sp_id,bm:bms,pend:pend},
                     type:'POST',
                     success:function(response) {
                         var resp = $.trim(response);
                         $("#mat_dtls").html(resp);
                     }
                   });
               }else {
                   $("#mat_dtls").html("<p>NO RECORDS FOUND</p>");
                   $("#pend").val('');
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
            <section class="top-sec">
                 <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="page-header alert-success p-3">Village Assign Report</h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div id="download"></div>
                  </div>
               </div>
               <div class="row">
                  <!-- Body Starts Here -->  
                   
                  <div class="col-lg-12">
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                        <div class="form-group">
                           <label for="vndr">Project</label>
                           <select name="prjct" id="prjct" class="form-control">
                              <option value="">Select Project</option>
                              <?php 
                                 $prjqry = mysqli_query($con,"SELECT * FROM prj_project WHERE status = '1'");
                                 while($ftprj = mysqli_fetch_object($prjqry)){
                                 echo "<option value=".$ftprj->id.">".$ftprj->pname."</option>";
                                 }
                                 ?>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                        <div class="form-group">
                           <label for="vndr">Sub Project</label>
                           <?php if(isset($_GET['spid'])){?>
                           <select name="sprjct" id="sprjct" class="form-control">
                           <?php 
                              $prj = $_GET['pid'];
                              $sql = "SELECT * FROM `prj_subproject` WHERE `pid` = $prj AND status='1'";
                              $res = mysqli_query($con, $sql);
                              if(mysqli_num_rows($res) > 0) {
                              
                              while($row = mysqli_fetch_object($res)) {
                              echo "<option value='".$row->id."'>".$row->spname."</option>";
                              }
                              } 
                              ?>
                           <?php  } else{?>
                           <select name="sprjct" id="sprjct" class="form-control">
                              <option value="">Select Subproject</option>
                           </select>
                           <?php } ?>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                        <div class="form-group">
                           <label for="vndr">BM</label>
                           <?php if(isset($_GET['spid'])){?>
                           <select name="bms" id="bms" class="form-control">
                           <?php
                              $prid = $_GET['pid'];
                              $sql = "SELECT * from `prj_sub_bms` where `project_id`=$prid   AND bms_type = 'Work'  ";
                              $res = mysqli_query($con, $sql);
                              if(mysqli_num_rows($res) > 0) {
                              echo "<option value=''>Select BM</option>";
                              while($row = mysqli_fetch_object($res)) {
                              echo "<option value='".$row->id."'>".$row->sub_bms."</option>";
                              }
                              }
                              
                              ?>
                           </select>
                           <?php } else{?>
                           <select name="bms" id="bms" class="form-control">
                              <option value="">Select BM</option>
                           </select>
                           <?php }?>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                        <div class="form-group">
                           <label for="vndr">Option</label>
                           <select name="pend" id="pend" class="form-control">
                              <option value="">Select Option</option>
                              <option value="pending">Pending</option>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                        <div class="form-group">
                           <div style="margin-top: 23px;">
                              <a href="new_village_assign_report.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- //Body Ends Here -->      
               </div>
               <div class="row" id="mat_dtls">
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <script>
         $(document).ready(function() {
         $('#prjct').select2();
         });
      </script>
      <script>
         $(document).ready(function() {
         $('#sprjct').select2();
         });
      </script>
      <script>
         $(document).ready(function() {
         $('#bms').select2();
         });
      </script>
       <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
   </body>
</html>