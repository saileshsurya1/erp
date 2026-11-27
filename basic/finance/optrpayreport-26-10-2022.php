<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
include "operator_payment/clsOperatorPayment.php";
$objOptrPayment = new clsOperatorPayment($con);
$sesid = $_SESSION['ERP_SESS_ID'];
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>: : Suryam Group : :</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->

    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    <style type="text/css">
      .table-responsive {
        /* overflow-x: hidden; */
        font-size:11px;
      }
      .table-responsive::-webkit-scrollbar{
        background: #CCC;
        border-radius:10px;
        height:10px;
      }
    </style>
  </head>

  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php require_once('../header.php'); // include Header Portion ?>
        <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12"><h4 class="page-header"> Operator's Payment Report </h4></div>
        </div>
         
        <div class="row well well-sm">

          <div class="col-lg-12">

            <div class="col-lg-3">
              <div class="form-group">
                <label for="rate">Project</label>
                <select class="form-control" name="selproject" id="selproject">
                  <option value="">--Select--</option>
                  <?php
                  $sqlproj = "SELECT id, pname FROM `prj_project` WHERE status='1' ORDER BY pname";
                  $result = mysqli_query($con, $sqlproj);
                  $numrows = mysqli_num_rows($result);
                  if($numrows > 0){
                    while($projdata = mysqli_fetch_object($result)){
                      echo "<option value='$projdata->id'> $projdata->pname </option>";
                    }
                  }?>
                </select>
              </div>
            </div>

            <div class="col-lg-3">
              <div class="form-group">
                <label for="rate">Sub Project</label>
                <select class="form-control" name="selsubproject" id="selsubproject">
                  <option value="">--Select--</option>
                </select>
              </div>
            </div>
            
            <div class="col-lg-2">
              <div class="form-group">
                <button onclick="javascript:location.href='optrpayreport.php'" class="btn btn-xs btn-default" style="margin-top:22px">
                  <i class="fa fa-refresh" aria-hidden="true"></i> Refresh 
                </button>
              </div>
            </div>
          </div>

          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped table-condensed table-bordered" id="optrdatatbl"> 
                    <thead>
                      <tr class="bg-primary">
                        <th></th>
                        <th>District</th>
                        <th>Block</th>
                        <th>Panchayat</th>
                        <th>Village</th>
                        <th>Operator Name</th>
                        <th>Contact No</th>
                        <th>Rate</th>
                        <th>No of Month Covered</th>
                        <th>No of Month Paid</th>
                        <th>No of Month Pending</th>
                        <!-- <th>No of Month Requested</th> -->
                        <th>Total Amount Paid</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody id="tbody"></tbody>
                  </table>
                </div> <!-- /.table-responsive -->
              </div> <!-- /.panel-body -->
              
            </div>
            <!-- /.panel -->
          </div>              
        <!-- //Body Ends Here -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->
   
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>
  </body>

  <script>
    $(document).ready(function(){ 
      startclock ();
     
      // When Page is Load, then following function will call
      var pid = "All"; var sbpid = "All";
      OperatorsPaymentStatus(pid,sbpid);

      //Fetching Sub Project Name
      $('#selproject').on('change', function() {
        var prjid = $("#selproject").val();
        $.ajax({
          url: "operator_payment/ajaxprojdetails.php",
          type: "GET",
          data: {proj_id:prjid},
          success: function(data){
            $("#selsubproject").html(data);
          }
        });
      });

      //Fetch Operators Payment Details when Sub-project will change
      $('#selsubproject').on('change', function(){
        var projectid = $("#selproject").val();
        var subprojectid = $("#selsubproject").val();
        if(projectid!="" && subprojectid!=""){
          OperatorsPaymentStatus(projectid,subprojectid);
        }
      });
    });

    function OperatorsPaymentStatus(projectid,subprojectid){
      if(projectid!="All" && subprojectid!="All"){
        var pjid = projectid;
        var subpjid = subprojectid;
      }
      else{
        var pjid = "All";
        var subpjid = "All";
      }
      $.ajax({
        url: "operator_payment/ajaxprojdetails.php",
        type: "POST",
        data: {project_id:pjid, subproj_id:subpjid},
        success: function(response){
          $("#tbody").html(response);
          $('#optrdatatbl').DataTable({
            pagingType: "full_numbers"
          });
        }
      });
    }
  </script>
</html>
