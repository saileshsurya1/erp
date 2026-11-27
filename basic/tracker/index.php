<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
require_once('functions.php');

define("API_KEY", "AIzaSyD2yKxsf9uvFjVs9CWeYN9BdI2ZtG3t6ls");

 ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>Suryam finder Dashboard : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <!-- <script src="../js/bootstrap.min.js"></script> -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script> -->
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->

    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
    $(document).ready(function() { 
      startclock ();
    })
    </script>
    <style type="text/css">
      .colt
      {
        text-align: center;
        font-size: 12px;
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
          <br><br><br>
          <div class="col-lg-12" style="margin-left: 20px;">
          <div class="col-lg-3">
                          <div class="panel panel-default">
                            <div class="panel-heading">
                               <strong>Visits <span style="float: right;">  
                                                    <h4><strong><?php echo getVisitNo($con,3); ?></strong>/<?php echo getVisitNo($con,5); ?></h4>
                                                  </span>
                                                </strong> 
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                       
                                        <tbody>
                                            
                                            <tr>
                                                <td>Completed</td> 
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo getVisitNo($con,3); ?></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>   
                                            </tr>
                                            <tr>
                                                <td>In-Progess</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo getVisitNo($con,2); ?></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                             <tr>
                                                <td>Pending</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                             <tr>
                                                <td><?php echo getVisitNo($con,1); ?></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                             <tr>
                                                <td>Missed</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                             <tr>
                                                <td><?php echo getVisitNo($con,4); ?></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                        
          </div>
          <!-- /.col-lg-4 -->
           <div class="col-lg-4">

                         <div class="panel panel-default">
                            <div class="panel-heading">
                                 <strong>Attendance <span style="float: right;">  
                                                    <h4><strong><?php echo getAttendanceNo($con,1); ?></strong>/<?php echo getEmployeeNo($con); ?></h4>
                                                  </span>
                              </strong>
                                 
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body" style="height: 130px;">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <td class="colt">Attendees</td>
                                                <td class="colt">On-Field</td>
                                                <td class="colt">In-Office</td>
                                                
                                            </tr>
                                            <tr>
                                                <td  class="colt"><h4><?php echo getAttendanceNo($con,1); ?></h4></td>
                                                <td class="colt"> <h4><?php echo getAttendanceNo($con,2); ?></h4></td>
                                                <td class="colt"> <h4><?php echo getAttendanceNo($con,3); ?></h4></td>
                                            </tr>
                                        </thead>
                                        
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                        <br><br>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                               <strong>Expenses <span style="float: right;">  
                                                    <h4><strong>0</strong>/0</h4>
                                                  </span>
                                                </strong> 
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body" style="height: 130px;">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <td  class="colt">Pending Approval</td>
                                                <td class="colt"> Claimed</td>
                                            </tr>
                                            <tr>
                                                <td  class="colt"><h4>0</h4></td>
                                                <td class="colt"> <h4>0</h4></td>
                                            </tr>
                                            
                                            
                                        </thead>
                                        
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>

                     <div class="col-lg-2">

                         <div class="panel panel-default">
                            <div class="panel-heading">
                              <strong> New customers</strong> 
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body" style="height: 130px;">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            
                                             <tr>
                                                <td  class="colt"><h4>0</h4></td>
                                            </tr>
                                             
                                        </thead>
                                        
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                        <br><br>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                              <strong>Forms Filled</strong>  
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body" style="height: 130px;">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <td  class="colt"><h4>0</h4></td>
                                            </tr>
                                            
                                        </thead>
                                        
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>

                       <div class="col-lg-3" >
                         <div class="panel panel" style="background-color:DodgerBlue;">
                            <div class="panel-heading">
                               <strong>LederBoard</strong> 
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body" style="height: 340px;background-color:DodgerBlue;">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <tbody style="color: bule;">
                                           <tr>
                                             No Visit Has Been Completed Yet
                                           </tr>
                                        </tbody>       
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->    
                    </div>
                 
               
        </div>
        </div>
        <div class="col-lg-12" style="margin-left: 2px;">
          <div class="col-lg-6">
                       <div class="panel panel-default" >
                          <div class="panel-heading">
                            <strong>Current Visits</strong>
                             <span style="float: right;">  
                               <select class="form-control" name="visit_status" id="visit_status" onchange="searchVisitStatus(this.value);">
                                  <option value="5">All</option>
                                  <option value="3">Completed</option>
                                  <option value="2">In-progress</option>
                                  <option value="1">Pending</option>
                                  <option value="4">Missed</option>
                                  
                                </select>
                              
                        </span>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body" style="height: 313px; overflow: scroll;width: 100%">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <tbody  id="visit_list">
                                          <?php 
                                          $date=date('Y-m-d');
                                          $splyqr = mysqli_query($con, "SELECT * FROM `api_user_visit` v, mstr_emp e,fin_customers c WHERE  `start_date`='$date' and e.id=v.user_id and c.id=v.customer_id ");
                                            while($fthst = mysqli_fetch_object($splyqr))
                                            {
                                           ?>
                                           <tr>
                                            <td><b><?php echo $fthst->companynm; ?></b> | <?php echo $fthst->fullname; ?>
                                            <span style="float: right;"> <?php echo $fthst->start_time; ?></span></td>
                                            
                                            </tr>
                                          <?php } ?>
                                        </tbody>       
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->    
                    </div>

          <div class="col-lg-6">
                 <div class="panel panel-default" >
                            <div class="panel-heading">
                             <strong>My Team</strong>
                             <span style="float: right;">  
                              <select class="form-control" name="team_status" id="team_status" onchange="searchTeamStatus(this.value);">
                                  <option value="1">Punched-in</option>
                                  <option value="2">On-field</option>
                                  <option value="3">In-office</option>
                                  <option value="4">Punched-out</option>
                                  <option value="5">Not punched-in</option>
                                  
                                </select>
                        </span>
                            </div>
                            <!-- .panel-heading -->
                            <div class="panel-body" style="height: 313px; overflow: scroll; width: 100%">
                                <div class="panel-group" id="accordion">
                                  <?php 
                                      $date=date('Y-m-d');
                                      $splyqr = mysqli_query($con, "SELECT * FROM `api_user_punchin` v, mstr_emp e WHERE  v.`date`='$date' and e.id=v.user_id  ");
                                      $i=1;
                                        while($fthst = mysqli_fetch_object($splyqr))
                                        {
                                    ?>
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne<?php echo $i ?>"><?php echo $fthst->fullname; ?> <span>| Punched-in:<?php echo date('h:i A',strtotime($fthst->punch_in)); ?><span style="float: right;"><?php if($fthst->punch_out!='0000-00-00 00:00:00'){ echo date('h:i A',strtotime($fthst->punch_out));} ?></span></span></a>
                                            </h4>
                                        </div>
                                        <div id="collapseOne<?php echo $i ?>" class="panel-collapse collapse">
                                          <div class="panel-body">
                                              <?php echo $fthst->punchin_address;  ?> 
                                           </div>
                                        </div>
                                    </div>
                                  <?php $i++; } ?>
                                  
                                </div>
                            </div>
                            <!-- .panel-body -->
                        </div>
                        <!-- /.panel -->
          </div>
          
        </div>
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
    
        
        
        <p style="padding-top:20px;">&nbsp;</p>
              
        <!-- //Body Ends Here -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->      
    <script type="text/javascript">
      function searchVisitStatus(val)
         {
             var visit_status = val;

            if(visit_status != "") {
              $.ajax({
                url:"getvisitstatus.php",
                data:{visit_status:visit_status},
                type:'POST',

                success:function(response) {

                  var resp = $.trim(response);

                  $('#visit_list').html(resp);


                }

              });

            } 
            else if(visit_status ==''){
               
               $('#visit_list').html('');

            }
         }
         function searchTeamStatus(val)
         {
             var team_status = val;

            if(team_status != "") {
              $.ajax({
                url:"getteamstatus.php",
                data:{team_status:team_status},
                type:'POST',

                success:function(response) {

                  var resp = $.trim(response);

                  $('#accordion').html(resp);


                }

              });

            } 
            else if(team_status ==''){
               
               $('#accordion').html('');

            }
         }
         /*function getReverseGeocodingData(lat, lng) {
            var latlng = new google.maps.LatLng(lat, lng);
            // This is making the Geocode request
            var geocoder = new google.maps.Geocoder();
            geocoder.geocode({ 'latLng': latlng },  (results, status) =>{
                if (status !== google.maps.GeocoderStatus.OK) {
                    alert(status);
                }
                // This is checking to see if the Geoeode Status is OK before proceeding
                if (status == google.maps.GeocoderStatus.OK) {
                    console.log(results);
                    var address = (results[0].formatted_address);
                    alert(address);
                }
            });
        }
       function initMap(){
        getReverseGeocodingData(20.2396919,85.8085197);
        }*/
    </script>
   <!--  <script async defer
    src="https://maps.googleapis.com/maps/api/js?key=<?php echo API_KEY; ?>&callback=initMap">
    </script> -->
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

  </body>
</html>
