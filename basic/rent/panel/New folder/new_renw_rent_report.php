<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
   if(isset($_GET['id'])){
   $id= $_GET['id'];
   $date = date('Y-m-d H:i:s');
   echo $sql_upd="UPDATE `rent_entry_details` SET `currenr_rent_status` = '2',`currenr_rent_status_dt`='$date' WHERE `id`= '$id'";   exit;
   $upqry = mysqli_query($con,$sql_upd);
   if($upqry){
   
   $msg = "Rent Closed Successfully.";
   }
   
   }
   
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Rent Report : Suryam Group</title>

      <link href="../../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <!-- Morris Charts CSS -->
      <link href="../../css/morris.css" rel="stylesheet">
      <link href="../../css/startmin.css" rel="stylesheet">

      <!-- Custom Fonts -->
      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="images/favicon.png" />
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>

      <!--   <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script> -->
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <script>
         if(window.history.replaceState){
           history.replaceState(null, null, window.location.href);
         }
      </script>
      <script>
         $(document).ready(function() {
             $("#date2").blur(function() {
             var date2 = $(this).val();
             var date1 = $("#date1").val();
             var org = $("#orgnstn_id").val();
             var val1 = $("#type1").val();
             if(val1==1){
                 val=2;
             }else{
                 val=1; 
             }
                 if(date1 != "" && date2 != "" && org != "") {
                 $.ajax({
                   url:"get_renew_details_report.php",
                   data:{type:val,date2:date2,date1:date1,org:org},
                   type:'POST',
                   success:function(response) {
                     var res = $.trim(response);
                     $("#bind").html(res);
                     $("#bttn").show();
                   }
                 });
                 }
             });
         });
         $(document).ready(function() {
         $("#orgnstn_id").change(function() { 
              
           var orgn = $(this).val();
           //var prj = $("#prj_id").val();
           var date1=$("#date1").val();
           var date2=$("#date2").val();
              if(orgn != "") {
                $.ajax({
                  url:"get_renew_details_report.php",
                  data:{type:1,org:orgn,date2:date2,date1:date1},
                  type:'POST',
                  success:function(response) {
                  var resp = $.trim(response);
                 $("#bind").html(resp);
                 $("#bttn").show();
                   }
                 });
                
               }
               else {
                   $("#bind").html('');
                     $("#bttn").hide();
               }
             });
           });
         
         
         
             function Details_close() { 
                 var orgn =  $("#orgnstn_id").val();
                 var date1=$("#date1").val();
                 var date2=$("#date2").val();
                 var val1 = $("#type1").val();
                 $.ajax({
                  url:"get_renew_details_report.php",
                  data:{type:val1,org:orgn,date2:date2,date1:date1},
                  type:'POST',
                  success:function(response) {
                     var resp = $.trim(response);
                        $("#bind").html(resp);
                        $("#bttn").show();
                     }
                 });
                 
             }
            function Details_ongo() {
                 var orgn =  $("#orgnstn_id").val();
                 var date1=$("#date1").val();
                 var date2=$("#date2").val();
                 var val1 = $("#type1").val();
                 $.ajax({
                     url:"get_renew_details_report.php",
                     data:{type:val1,org:orgn,date2:date2,date1:date1},
                     type:'POST',
                     success:function(response) {
                         var resp = $.trim(response);
                         $("#bind").html(resp);
                         $("#bttn").show();
                     }
                 });
                 
             }
      </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../../header.php'); // include Header Portion ?>
            <?php require_once('../../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="page-header alert-success p-3 fw-bolder">Rent Report</h4>
                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <form name="form" method="get" onsubmit="return valid_form();">
                        <div class="form-row">
                           <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                              <label for="frm_dt">From Date</label>
                              <div class='input-group date' id='datetimepicker1'>
                                 <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                                 <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                              </div>
                           </div>
                           <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                              <label for="to_dt">To Date</label>
                              <div class='input-group date' id='datetimepicker2'>
                                 <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                                 <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                              </div>
                           </div>
                           <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                              <label>Organisation</label><br>
                              <select name="orgnstn_id" class="form-control" id="orgnstn_id">
                                 <option value="">--Select--</option>
                                 <?php
                                    $mstr_org = "SELECT * FROM `prj_organisation` WHERE `status` = '1' "; 
                                      $mstr_org=mysqli_query($con,$mstr_org); 
                                      
                                      while ($roworg = mysqli_fetch_object($mstr_org))
                                           { 
                                       $selected = ( $roworg->id==$_GET['orgnstn_id'] ? ' selected' : '' );
                                       echo '<option value="'.$roworg->id.'"'.$selected.'>'.$roworg->organisation.'</option>';
                                           }
                                      ?>
                              </select>
                           </div>
                           <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3 text-right">
                              <div style="margin-top: 23px;">
                                 <input type="button" class="btn btn-primary" value="Search">
                                 <a href="new_renw_rent_report.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"></span></a>
                              </div>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
            
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="bind"></div>
               </div>
            </section>
         </div><!-- //page-wrapper -->
   
      <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
      <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script> 
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script>
         $(document).ready(function () {
           //Pagination numbers
           $('#dlrtbl').DataTable({
                     dom: 'lBfrtip',
                     scrollY: 300,
                     scrollX: true,
                     buttons: [
                   {extend: 'copy'},
                   {extend: 'csv'},
                   {extend: 'excel'},
                   {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
                   {extend: 'print',
                       customize: function(win) {
                           $(win.document.body).addClass('white-bg');
                           $(win.document.body).css('font-size', '10px');
                           $(win.document.body).find('table')
                                   .addClass('compact')
                                   .css('font-size', 'inherit');
               }
                 }
             ]
           });
         });
      </script>
      <script>
         $(document).ready(function() {
         $('#orgnstn_id').select2();
         });
      </script>
      <script>
         $(function () {
          $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
         });
      </script>
   </body>
</html>