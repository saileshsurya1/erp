<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Material Receive Report : Suryam Group</title>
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
         $(document).ready(function() {
             $("#godown").change(function() { 
               var gdwn_id = $(this).val();
               if(gdwn_id != "") {
                 $.ajax({
                   url:"get_issue_dtls.php",
                   data:{godown_id:gdwn_id},
                   type:'POST',
                   success:function(response) {
                       var resp = $.trim(response);
                       $("#mat_dtls").animate({top: '20px'});
                       $("#mat_dtls").fadeIn(3000);
                       $("#mat_dtls").html(resp);
                   }
                 });
                 $.ajax({
                   url:"get_str_inchrg.php",
                   data:{godown_id:gdwn_id},
                   type:'POST',
                   success:function(response) {
                       var resp = $.trim(response);
                       $("#str_inchrg").val(resp);
                   }
                 });
               }
             });
         });
      </script>
      <script>
         $(document).ready(function() {
             $("#godown_vndr").change(function() { 
               var gdwn_id = $(this).val();
               if(gdwn_id != "") {
                 $.ajax({
                   url:"get_issue_dtls.php",
                   data:{gdwn_vndr_id:gdwn_id},
                   type:'POST',
                   success:function(response) {
                       var resp = $.trim(response);
                       $("#vndrs_dtls").animate({top: '20px'});
                       $("#vndrs_dtls").fadeIn(3000);
                       $("#vndrs_dtls").html(resp);
                   }
                 });
                 $.ajax({
                   url:"get_str_inchrg.php",
                   data:{godown_id:gdwn_id},
                   type:'POST',
                   success:function(response) {
                       var resp = $.trim(response);
                       $("#str_inchrg_vndr").val(resp);
                   }
                 });
               }
             });
         });
      </script>
      <script>
         $(document).ready(function() {
             $("#godown_store_id").change(function() { 
               var gdwn_id = $(this).val();
               if(gdwn_id != "") {
                 $.ajax({
                   url:"get_issue_dtls.php",
                   data:{gdwn_str_id:gdwn_id},
                   type:'POST',
                   success:function(response) {
                       var resp = $.trim(response);
                       $("#store_dtls").animate({top: '20px'});
                       $("#store_dtls").fadeIn(3000);
                       $("#store_dtls").html(resp);
                   }
                 });
                 $.ajax({
                   url:"get_str_inchrg.php",
                   data:{godown_id:gdwn_id},
                   type:'POST',
                   success:function(response) {
                       var resp = $.trim(response);
                       $("#str_inchrg_store").val(resp);
                   }
                 });
               }
             });
         });
      </script>
      <script>
         $(document).ready(function() {
             $("#to_dt").blur(function() { 
               var gdwn_id = $('#godown').val();
               var frm = $('#frm_dt').val();
               var to = $('#to_dt').val();
               if(to != "") {
                 $.ajax({
                   url:"get_dt_issue.php",
                   data:{godown_id:gdwn_id,frm_dt:frm,to_dt:to},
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
             $("#to_dt_vndr").blur(function() { 
               var gdwn_vndr_id = $('#godown_vndr').val();
               var frm = $('#frm_dt_vndr').val();
               var to = $('#to_dt_vndr').val();
               if(to != "") {
                 $.ajax({
                   url:"get_dt_issue1.php",
                   data:{godown_vndr_id:gdwn_vndr_id,frm_dt_vndr:frm,to_dt_vndr:to},
                   type:'POST',
                   success:function(response) {
                       var resp = $.trim(response);
                       $("#vndrs_dtls").animate({top: '20px'});
                       $("#vndrs_dtls").fadeIn(3000);
                       $("#vndrs_dtls").html(resp);
                   }
                 });
               }
             });
         });
      </script>
      <script>
         $(document).ready(function() {
             $("#to_dt_str").blur(function() { 
               var godown_store_id = $('#godown_store_id').val();
               var frm = $('#frm_dt_str').val();
               var to = $('#to_dt_str').val();
               if(to != "") {
                 $.ajax({
                   url:"get_dt_issue2.php",
                   data:{godown_store_id:godown_store_id,frm_dt_str:frm,to_dt_str:to},
                   type:'POST',
                   success:function(response) {
                       var resp = $.trim(response);
                       $("#store_dtls").animate({top: '20px'});
                       $("#store_dtls").fadeIn(3000);
                       $("#store_dtls").html(resp);
                   }
                 });
               }
             });
         });
      </script>
      <script>
         $(document).ready(function(){
           $("#suplr").click(function(){
             $("#collapse1").toggle();
             $("#suplr").css({"background-color": "#4CAF50","color": "white"});
             $("#vndrs").css({"background-color": "white","color": "black"});
             $("#store").css({"background-color": "white","color": "black"});
             $("#collapse2,#collapse3").hide();
           });
           $("#vndrs").click(function(){
             $("#collapse2").toggle();
             $("#vndrs").css({"background-color": "#4CAF50","color": "white"});
             $("#store").css({"background-color": "white","color": "black"});
             $("#suplr").css({"background-color": "white","color": "black"});
             $("#collapse1,#collapse3").hide();
           });
           $("#store").click(function(){
             $("#collapse3").toggle();
             $("#store").css({"background-color": "#4CAF50","color": "white"});
             $("#vndrs").css({"background-color": "white","color": "black"});
             $("#suplr").css({"background-color": "white","color": "black"});
             $("#collapse1,#collapse2").hide();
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
                 <h4 class="page-header alert-success p-3">Material Issue Report</h4>
              </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                   <span style="float:right; padding-right:10px;">
                      <!-- <form method="post" class="form-inline" action="downld_reprt.php"> 
                         <input type="submit" name="smtdown_treport" value="Download ALL" class="btn btn-warning btn-xs"> 
                         
                         </form>  -->
                   </span>
                   <button class="btn btn-default" id="suplr">Supplier</button>
                   <button class="btn btn-default" id="vndrs">Vendor</button>
                   <button class="btn btn-default" id="store">Store</button>
                   <a href="new_material_issue_report.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                   <div class="accordion">
                      <div class="col-lg-12" id="collapse1" style="display: none;margin-top: 25px;">
                         <div class="row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="godown">Godown</label>
                                  <select name="godown" id="godown" class="form-control" style="width:100% !important;">
                                     <option value="">Select Godown</option>
                                     <?php
                                        $qryorg = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1' ");
                                        
                                        while ($rorg = mysqli_fetch_object($qryorg)) {
                                          echo "<option value='". $rorg->id."'>" . $rorg->inventory_name."</option>";
                                        }
                                        ?>
                                  </select>
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group"> 
                                  <label for="godown">Store Incharge</label>
                                  <input type="text" name="str_inchrg" id="str_inchrg" class="form-control" readonly>
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="frm_dt">From Date</label>
                                  <div class='input-group date' id='datetimepicker1'>
                                     <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="" name="frm_dt" id="frm_dt">
                                     <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="to_dt">To Date</label>
                                  <div class='input-group date' id='datetimepicker2'>
                                     <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="" name="to_dt" id="to_dt">
                                     <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                  </div>
                               </div>
                            </div>
                         </div>
                         <br>
                         <div class="row" id="mat_dtls">
                         </div>
                      </div>
                      <div class="col-lg-12" id="collapse2" style="display: none;margin-top: 25px;">
                         <div class="row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="godown_vndr">Godown</label>
                                  <select name="godown_vndr" id="godown_vndr" class="form-control">
                                    <option value="">Select Godown</option>
                                     <?php
                                        $qryorg = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1' ");
                                        
                                        while ($rorg = mysqli_fetch_object($qryorg)) {
                                          echo "<option value='". $rorg->id."'>" . $rorg->inventory_name."</option>";
                                        }
                                        ?>
                                  </select>
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group"> 
                                  <label for="str_inchrg_vndr">Store Incharge</label>
                                  <input type="text" name="str_inchrg_vndr" id="str_inchrg_vndr" class="form-control" readonly>
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="frm_dt_vndr">From Date</label>
                                  <div class='input-group date' id='datetimepicker1'>
                                     <input type="text" class="form-control" name="frm_dt_vndr" id="frm_dt_vndr" required placeholder="Select From Date">
                                     <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="to_dt_vndr">To Date</label>
                                  <div class='input-group date' id='datetimepicker2'>
                                     <input type="text" class="form-control" name="to_dt_vndr" id="to_dt_vndr" required placeholder="Select To Date">
                                     <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                  </div>
                               </div>
                            </div>
                         </div>
                         <br>
                         <div class="row" id="vndrs_dtls">
                         </div>
                      </div>
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="collapse3" style="display: none;margin-top: 25px;">
                        <div class="row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="godown">Godown</label>
                                  <select name="godown_store_id" id="godown_store_id" class="form-control">
                                     <option value="">Select Godown</option>
                                     <?php
                                        $qryorg = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1' ");
                                        
                                        while ($rorg = mysqli_fetch_object($qryorg)) {
                                          echo "<option value='". $rorg->id."'>" . $rorg->inventory_name."</option>";
                                        }
                                        ?>
                                  </select>
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group"> 
                                  <label for="godown">Store Incharge</label>
                                  <input type="text" name="str_inchrg_store" id="str_inchrg_store" class="form-control" readonly>
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="frm_dt_str">From Date</label>
                                  <div class='input-group date' id='datetimepicker1'>
                                     <input type="text" class="form-control" name="frm_dt_str" id="frm_dt_str" required placeholder="Select From Date">
                                     <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="to_dt_str">To Date</label>
                                  <div class='input-group date' id='datetimepicker2'>
                                     <input type="text" class="form-control" name="to_dt_str" id="to_dt_str" required placeholder="Select To Date">
                                     <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                  </div>
                               </div>
                            </div>
                        </div>
                         <br>
                         <div class="row" id="store_dtls">
                         </div>
                      </div>
                   </div>
                </div>
            </div>
          </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <script>
         $(document).ready(function() {
         $('#godown').select2();
         });
      </script>
      <script>
         $(document).ready(function() {
         $('#godown_vndr').select2();
         });
      </script>
      <script>
         $(document).ready(function() {
         $('#godown_store_id').select2();
         });
      </script>
      <script>
         $(function () {
          $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
         });
      </script>
 <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
   </body>
</html>