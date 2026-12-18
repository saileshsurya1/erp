<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if (isset($_GET['id'])) {
   $id = $_GET['id'];
   $date = date('Y-m-d H:i:s');

   $upqry = mysqli_query($con, "UPDATE `rent_entry_details` SET `currenr_rent_status` = '2',`currenr_rent_status_dt`='$date' WHERE `id`= '$id'");
   if ($upqry) {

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
   <title>Manage Rent Report : Suryam Group</title>
   <link href="../../css/bootstrap.min.css" rel="stylesheet">
   <!-- MetisMenu CSS -->
   <link href="../../css/metisMenu.min.css" rel="stylesheet">
   <!-- Timeline CSS -->
   <link href="../../css/timeline.css" rel="stylesheet">
   <!-- Custom CSS -->
   <!-- Morris Charts CSS -->
   <link href="../../css/morris.css" rel="stylesheet">
   <!-- Custom Fonts -->
   <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
   <!-- jQuery -->
   <script src="../../js/jquery.min.js"></script>
   <!-- Bootstrap Core JavaScript -->
   <script src="../../js/bootstrap.min.js"></script>
   <link rel="shortcut icon" href="images/favicon.png" />
   <!--Clock-->
   <script src="../../js/clock.js" type="text/javascript"></script>
   <!-- Data tables-->
   <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
   <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
   <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
   <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
   <link href="../../css/startmin.css" rel="stylesheet">
   <!-- // -->
   <!--   <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script> -->
   <script>
      $(document).ready(function() {
         startclock();
      })
   </script>
   <script>
      if (window.history.replaceState) {
         history.replaceState(null, null, window.location.href);
      }
   </script>
</head>

<body>
   <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
         <?php require_once('../../header.php'); // include Header Portion 
         ?>
         <?php require_once('../../menu.php'); // include Menu Portion 
         ?>
      </nav>
      <div id="page-wrapper">
         <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h4 class="page-header alert-success p-3 fw-bolder">Manage Rent Report</h4>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 mb-2">
                  <label for="orgnstn_id">Organisation</label>
                  <select name="orgnstn_id" class="form-control" id="orgnstn_id">
                     <option value="">--Select--</option>
                     <?php $orgn = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status` = '1' ");
                     while ($roworg = mysqli_fetch_object($orgn)) {
                        echo "<option value='" . $roworg->id . "'>" . $roworg->organisation . "</option>";
                     } ?>
                  </select>
                  <script>
                     $(document).ready(function() {
                        $("#orgnstn_id").change(function() {

                           var orgn = $(this).val();
                           //var prj = $("#prj_id").val();
                           if (orgn != "") {
                              $("#bttn").show();
                              $.ajax({
                                 url: "get_pending_details_report.php",
                                 data: {
                                    org: orgn
                                 },
                                 type: 'POST',
                                 success: function(response) {
                                    var resp = $.trim(response);
                                    $("#bind").html(resp);

                                 }
                              });
                           } else {
                              $("#bind").html('');
                              $("#bttn").hide();
                           }
                           $("#ongoing").addClass(".btn btn-default btn-md active");
                           $("#ongoing").removeClass(".btn btn-info btn-xs");
                           $("#closed").addClass(".btn btn-info btn-xs");
                           $("#closed").removeClass(".btn btn-default btn-md active");
                        });
                     });
                  </script>
                  <tr id="a"></tr>
               </div>
            </div>
            <div class="row">
               <!-- Body Starts Here -->
               <?php if (isset($msg)) {
                  echo "<b style=color:green;>" . $msg . "</b>";
               } ?>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12'">
                  <div class="panel panel-default">
                     <div class="panel-heading">
                        <span id="bttn" style="display:none; ">
                           <button type="button" class="btn btn-default active" id="ongoing">Ongoing</button>
                           <button type="button" class="btn btn-info" id="closed">Closed</button>
                        </span>
                        <script>
                           $(document).ready(function() {
                              $("#closed").click(function() {
                                 var orgn = $("#orgnstn_id").val();
                                 $.ajax({
                                    url: "get_renewal_status_report.php",
                                    data: {
                                       org: orgn,
                                       rent_s: 2
                                    },
                                    type: 'POST',
                                    success: function(response) {
                                       var resp = $.trim(response);
                                       $("#bind").html(resp)
                                    }
                                 });
                                 $(this).addClass(".btn btn-default btn-md active");
                                 $(this).removeClass(".btn btn-info btn-xs");
                                 $("#ongoing").addClass(".btn btn-info btn-xs");
                                 $("#ongoing").removeClass(".btn btn-default btn-md active");
                              });
                              $("#ongoing").click(function() {
                                 var orgn = $("#orgnstn_id").val();
                                 $.ajax({
                                    url: "get_renewal_status_report.php",
                                    data: {
                                       org: orgn,
                                       rent_s: 1
                                    },
                                    type: 'POST',
                                    success: function(response) {
                                       var resp = $.trim(response);
                                       $("#bind").html(resp)
                                    }
                                 });
                                 $(this).addClass(".btn btn-default btn-md active");
                                 $(this).removeClass(".btn btn-info btn-xs");
                                 $("#closed").addClass(".btn btn-info btn-xs");
                                 $("#closed").removeClass(".btn btn-default btn-md active");
                              });
                           });
                        </script>
                     </div>
                     <!-- /.panel-heading -->
                     <div class="panel-body p-1" id="bind">
                     </div>
                  </div>
               </div>
               <!-- //Body Ends Here -->
            </div>
         </section>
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