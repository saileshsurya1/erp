<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php');

   $date=date('Y-m-d');

   

    ?>

<!DOCTYPE html>

<html lang="en">

   <head>

      <meta charset="utf-8">

      <meta http-equiv="X-UA-Compatible" content="IE=edge">

      <meta name="viewport" content="width=device-width, initial-scale=1">

      <title>Vendor Stock Report : Suryam Group</title>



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

             $("#prjct").change(function() { 

               var p_id = $(this).val();

               if(p_id != "") {

                   $.ajax({

                     url:"getbm.php",

                     data:{prj_id:p_id},

                     type:'POST',

                     success:function(response) {

                         var resp = $.trim(response);

                         $("#bms").html(resp);

                     }

                   });

               }

             });

         });

      </script>


<script>

         $(document).ready(function() {

             $("#orgntn").change(function() {

               var to_dte = $("#to_dt").val();               
      
               var orgntn = $("#orgntn").val();

               var frm_dte = $("#frm_dt").val();

               if(orgntn != "") {

                 $.ajax({

                   type:"POST",

                   url:"get_vnd_stck_rpt.php",

                   cache:false,

                   data:{orgntn:orgntn,frm_dt:frm_dte,to_dt:to_dte},

                   success:function(data){

                     $("#mat_dtls").html(data);

                   }

                 });

         
                }

          });


         });

      </script>

      <script>

         $(document).ready(function() {

             $("#vndr").change(function() {

               var to_dte = $("#to_dt").val();

               var vn_id = $(this).val();

               var orgntn = $("#orgntn").val();

               var frm_dte = $("#frm_dt").val();

               if(vn_id != "") {

                 $.ajax({

                   type:"POST",

                   url:"get_vnd_stck_rpt.php",

                   cache:false,

                   data:{type:2,vndr_id:vn_id,orgntn:orgntn,frm_dt:frm_dte,to_dt:to_dte},

                   success:function(data){

                     $("#mat_dtls").html(data);

                 
                     }

                   });

                   $.ajax({

                   url:"get_vndr_prj.php",

                   data:{vndr_id:vn_id,orgntn:orgntn},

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

           $("#prjct").change(function() {

           var to_dt = $("#to_dt").val();
   
             var prj_id = $(this).val();

             var vndr_id = $("#vndr").val();

             var frm_dt = $("#frm_dt").val();

             var orgntn = $("#orgntn").val();

             if(prj_id != "") {

               $.ajax({

                 url:"get_vnd_stck_rpt.php",

                 data:{type:3,prjct:prj_id,vndr_id:vndr_id,frm_dt:frm_dt,orgntn:orgntn,to_dt:to_dt},

                 type:'POST',

                 success:function(data){

                       $("#mat_dtls").html(data);

                 }

               });

             }
          
           });

         });

      </script>

      <script>

         $(document).ready(function() {

           $("#sprjct").change(function() {

         

             var to_dt = $("#to_dt").val();

         

             var sprj_id = $(this).val();

             var prj_id = $("#prjct").val();

             var vndr_id = $("#vndr").val();

              var frm_dt = $("#frm_dt").val();

               var orgntn = $("#orgntn").val();

             if(sprj_id != "") {

               $.ajax({

                 url:"get_vnd_stck_rpt.php",


                 data:{type:4,prjct:prj_id,spct_id:sprj_id,vndr_id:vndr_id,frm_dt:frm_dt,orgntn:orgntn,to_dt:to_dt},

                 type:'POST',

                 success:function(data){

                       $("#mat_dtls").html(data);

                 }

               });

             }

       
           });

         });

      </script>

      <script>

         $(document).ready(function() {

           $("#bms").change(function() {

             var to_dt = $("#to_dt").val();

             var bms = $("#bms").val(); 

             var sprj_id = $("#sprjct").val();

             var prj_id = $("#prjct").val();

             var vndr_id = $("#vndr").val();

              var frm_dt = $("#frm_dt").val();

               var orgntn = $("#orgntn").val();

             if(bms != "") {

               $.ajax({

                 url:"get_vnd_stck_rpt.php",

                 data:{type:5,pct_id:prj_id,spct_id:sprj_id,vndr_id:vndr_id,bms_id:bms,frm_dt:frm_dt,orgntn:orgntn,to_dt:to_dt},

                 type:'POST',

                 success:function(data){

                       $("#mat_dtls").html(data);

                 }

               });

             }

        

           });

         });

      </script>

      <script>

         $(document).ready(function() {

           $("#frm_dt").blur(function() { 

             var frm_dt = $(this).val();

             var to_dt = $("#to_dt").val();

             //alert(frm_dt);

             if(frm_dt!=''){

               //alert(frm_dt);

             if(to_dt!=''){

               //alert(to_dt);

               todateSearch(to_dt);

             }

           }

           });

         });

         

         $(document).ready(function() {

           $("#to_dt").blur(function() { 

             var to_dte = $(this).val();

             todateSearch(to_dte);

           });

         });

         

         function todateSearch(to_date){

             var to_dte = to_date;

             var from_dte = $("#frm_dt").val();

             //alert(from_dte);

             var vndr_id = $("#vndr").val();

             var spji_id = $("#sprjct").val();

             var pji_id = $("#prjct").val();

             var bms = $("#bms").val();

             var orgntn = $("#orgntn").val();

         
             if(to_dte != "") {

               $.ajax({

                 url:"get_vnd_stck_rpt.php",

                 data:{type:6,prjct:pji_id,spct_id:spji_id,vndr_id:vndr_id,to_dt:to_dte,frm_dt:from_dte,bms_id:bms,orgntn:orgntn},

                 type:'POST',

                 success:function(data) {

                   //alert(response);

                   $("#mat_dtls").html(data);

                 }

               });

             }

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

                 <h4 class="page-header alert-success p-3">Vendor Stock Report</h4>

              </div>

            </div>



            <div class="row">

               <div class="col-lg-12 col-md-12 col-sm-12">

                  <form name="form" method="get" onsubmit="return valid_form();">

                     <div class="form-row">

                        <div class="form-group col-xs-12 col-sm-6 col-lg-3">

                           <label for="orgntn">Organisation</label>

                           <select name="orgntn" id="orgntn" class="form-control">

                              <option value="">Select Organisation</option>

                              <?php

                                 $qryorg = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' ");

                                 

                                 while ($rorg = mysqli_fetch_object($qryorg)) { 

                                   echo "<option value='". $rorg->id."'>" . $rorg->organisation."</option>";

                                 }

                                 ?>

                           </select>

                        </div>

                        <div class="form-group col-xs-12 col-sm-6 col-lg-3">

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

                        <div id="test"></div>

                        <div class="form-group col-xs-12 col-sm-6 col-lg-3">

                           <label for="prjct">Project</label>

                           <select name="prjct" id="prjct" class="form-control">

                              <option value="">---------------------</option>

                           </select>

                        </div>

                        <div class="form-group col-xs-12 col-sm-6 col-lg-3">

                           <label for="sprjct">Sub Project</label>

                           <select name="sprjct" id="sprjct" class="form-control">

                              <option value="">---------------------</option>

                           </select>

                        </div>

                        <div class="form-group col-xs-12 col-sm-6 col-lg-3">

                           <label for="bms">BMS</label>

                           <select name="bms" id="bms" class="form-control">

                              <option value="">---------------------</option>

                           </select>

                        </div>

                        <div class="form-group col-xs-12 col-sm-6 col-lg-3">

                           <label for="frm_dt">From Date</label>

                           <div class='input-group date' id='datetimepicker1'>

                              <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo date('Y-m-d', strtotime('-30 day', strtotime($date))); ?>" name="frm_dt" id="frm_dt">

                              <span class="input-group-addon"><i class="fa fa-calendar"></i></span>

                           </div>

                        </div>

                        <div class="form-group col-xs-12 col-sm-6 col-lg-3">

                           <label for="to_dt">To Date</label>

                           <div class='input-group date' id='datetimepicker2'>

                              <input type="text" class="form-control" placeholder="To Date" autocomplete="off" name="to_dt" id="to_dt" value="<?php echo $date;?>">

                              <span class="input-group-addon"><i class="fa fa-calendar"></i></span>

                           </div>

                        </div>

                        <div class="form-group col-xs-12 col-sm-6 col-lg-2 text-right">

                           <div style="margin-top: 23px;">

                              <a href="new_vnd_stck_report.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>

                           </div>

                        </div>



                     </div>

                  </form>

               </div>

            </div>

            <div class="row" id="mat_dtls">

            </div>

          </section>

         </div>

       <?php require_once('../../footer.php'); ?>

      </div>

      <!-- /#wrapper -->

      

      <!-- Metis Menu Plugin JavaScript -->

      <script src="../../js/metisMenu.min.js"></script>

      <!-- Custom Theme JavaScript -->

      <script src="../../js/startmin.js"></script>

      <script>

         $(document).ready(function() {

         $('#orgntn').select2();

         });

      </script>

      <script>

         $(document).ready(function() {

         $('#vndr').select2();

         });

      </script>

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

      <script>

         $(function () {

          $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});

         });

      </script>

   </body>

</html>