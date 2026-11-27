<?php //require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
session_start();
 require_once('functions.php'); //function for global access

if(!isset($_SESSION['ERP_SESS_ID']) || (trim($_SESSION['ERP_SESS_ID']) == '')) {
    echo"<script>";
    echo"window.location.reload(true)";
    echo"</script>";
    /*header("location:".SITE_URL."/index.php?msg=3");
    exit();*/
  }

define("API_KEY", "AIzaSyD2yKxsf9uvFjVs9CWeYN9BdI2ZtG3t6ls");


$date=$_POST['timeline_date'];
$user_id=$_POST['emp_id'];

$sql="SELECT * FROM `mstr_emp` where `status`='1'  and id='$user_id'";
$res= mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($res);
$user_name=$row['fullname'];

$query_loc="SELECT * FROM `api_user_location` WHERE user_id='$user_id' and `date`='$date' and `status`='1'";
$result_loc=mysqli_query($con , $query_loc);


$query_loc2="SELECT * FROM `api_user_location` WHERE user_id='$user_id' and `date`='$date' and `status`='1'";
$result_loc2=mysqli_query($con , $query_loc2);
$data_loc2 = mysqli_fetch_array($result_loc2);

$sql_phn="SELECT * FROM `api_user_phone_details` where `status`='1' and user_id='$user_id' and date='$date'";
  $res_phn= mysqli_query($con,$sql_phn);
  $row_phn = mysqli_fetch_assoc($res_phn);

  $query2="SELECT * FROM `api_user_punchin` WHERE `user_id`='$user_id' and  `date`='$date' ";
$result2=mysqli_query($con , $query2);
$data2 = mysqli_fetch_assoc($result2);
?>
<div id="map-layer"></div>
          <!-- <img src="map.jpg" style="position: absolute;"> -->
          <span class="box-visit" >
            <div class="row">
            <div class="col-lg-1"><button type="button" id="hi" name="hi"><i class="fa fa-arrow-right"></i></button></div>
            
            <div id="hello" class="col-lg-11">
              <div class="panel panel-default">
                            <div class="panel-heading" style="color: #fffdfd;background-color: #2e5f77; padding: 10px;">
                            <span style="padding: 5px;">
                             <i class="fa fa-user" style="font-size: 20px;"></i> <span style="font-size: 14px;"><?php echo $user_name; ?> <br> Punched in @ <?php echo ($data2['punch_in']=='')?'--':date('h:i A',strtotime($data2['punch_in'])); ?></span>
                             <div class="dropdown" style="float: right;">
                              <a class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-mobile" style="font-size: 20px;color:#fff;"></i>
                              </a>
                              <ul class="dropdown-menu" style="margin-left: -142px;">
                                <li ><a href="#">Phone details</a></li>
                                <li class="divider"></li>
                                <li><a href="#"><i class="fa fa-battery-<?php
                                $batt=explode('%',$row_phn['batery_percent']);
                                 echo ($batt['0'])?floor($batt['0']/25):0; ?>"></i> <?php echo $row_phn['batery_percent']; ?></a></li>
                                <li class="divider"></li>
                                <li><a href="#"><i class="fa fa-crosshairs"></i> <?php echo ($row_phn['gps'])?$row_phn['gps']:'--'; ?></a></li>
                                <li class="divider"></li>
                                <li><a href="#"><i class="fa fa-wifi"></i> <?php echo ($row_phn['network'])? $row_phn['network']:'--'; ?></a></li>
                                <li class="divider"></li>
                                <li><a href="#"><i class="fa fa-map-marker"></i> <?php echo ($row_phn['app_version'])?$row_phn['app_version']:'--'; ?></a></li>
                                <li class="divider"></li>
                                <li><a href="#"><i class="fa fa-android"></i> <?php echo ($row_phn['android_version'])?$row_phn['android_version']:'--'; ?></a></li>
                                <li class="divider"></li>
                                <li><a href="#"><i class="fa fa-mobile" style="font-size: 20px;"></i> <?php echo ($row_phn['phone_model'])?$row_phn['phone_model']:'--'; ?></a></li>
                              </ul>
                            </div>
                            
                           </span>
                             <legend></legend>
                             <span>
                               <table class="table borderless">
                                <tr>
                                  <td><i class="fa fa-circle" style="font-size: 20px;"></i></td>
                                  <td><i class="fa fa-briefcase" style="font-size: 20px;"></i> </td>
                                  <td><i class="fa fa-road" style="font-size: 20px;"></i></td>
                                  <td><i class="fa fa-building" style="font-size: 20px;"></i></td>
                                </tr>
                                 <tr>
                                  <td>FTR</td>
                                  <td><?php echo getVisitNoDatewise($con,3,$date,$user_id); ?> VISITS<br><?php echo TotalVisitcomplttime($con,3,$date,$user_id); ?></td>
                                  <td><?php echo getTotalDistancePointwise($con,$user_id,$date).' kms';?><?php //echo  getTotalDistance($con,$user_id,$date).' kms'; ?>
                                  <br><?php echo getTraveltime($con,$user_id,$date); ?></td>
                                  <td>OFFICE<br>0 min</td>
                                </tr>
                               </table>
                               
                           </span>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body" >
                              <table class="table borderless">
                                <thead>
                                        <tr>
                                                <td>TIMELINE<span style="float: right;"><input type="text" name="timeline_date" id="timeline_date" value="<?php echo $date;?>" style="border: none;" onblur="getloadmap();"> </span>
                                                  <input type="hidden" name="employee_id" id="employee_id" value="<?php echo $user_id; ?>">
                                                </td>
                                            </tr>
                                            <tr>
                                              <td><hr></td>
                                            </tr>
                                        </thead>
                              </table>
                                <div class="table-responsive timelinelist">
                                    <table class="table borderless">
                                       
                                            
                                          <tbody>
                                            <tr style="background-color: #eee; padding: 5px;">
                                              <td>
                                              <span >PUNCH-IN        <span style="float: right;"><?php echo ($data2['punch_in']=='')?'--':date('h:i A',strtotime($data2['punch_in'])); ?></span><br>
                                               <span><?php echo $data2['punchin_address']; ?></span>
                                              </span>
                                            </td>
                                            </tr>
                                            <tr>
                                              <td>&nbsp;</td>
                                            </tr>
                                             <?php 
                                             $query_loctt="SELECT * FROM `api_user_location` WHERE `user_id`='$user_id' AND `date`='$date' AND  `status`='1' and time_taken>15 ";
                                            $result_loctt=mysqli_query($con , $query_loctt);
                                            $data_loctt = mysqli_fetch_assoc($result_loctt);
                                            $numchk=mysqli_num_rows($result_loctt);

                                            $query_loc3="SELECT * FROM `api_user_location` WHERE user_id='$user_id' and `date`='$date' and `status`='1'";
                                            $result_loc3=mysqli_query($con , $query_loc3);
                                            $numchktotal=mysqli_num_rows($result_loc3);
                                            $i=1;
                                            $j=1;
                                             $data=array();
                                            while($data_loc3 = mysqli_fetch_assoc($result_loc3))
                                            {
                                              if($starttravel=='' and $data_loc3['time_taken']<15)
                                              {
                                              $starttravel=$data_loc3['created_on'];
                                              $startlat=$data_loc3['latitude'];
                                              $startlong=$data_loc3['longitude'];
                                              }
                                              array_push($data,$data_loc3);
                                              

                                              if($data_loc3['time_taken']>15 )
                                              {
                                                $endtravel=$data_loc3['created_on'];
                                                 $endlat=$data_loc3['latitude'];
                                                $endlong=$data_loc3['longitude'];
                                                 if($starttravel!='' and $endtravel!='')
                                                {
                                              ?>
                                              <tr style="background-color: #daedf6; padding: 5px;">
                                                  <td>
                                                  <span >Travel   (<?php echo travelDistance($data,$numchktotal); ?> km)      <span style="float: right;"><?php echo ($starttravel=='')?'--':date('h:i A',strtotime($starttravel)); ?> - <?php echo ($endtravel=='')?'--':date('h:i A',strtotime($endtravel)); ?>
                                                    <br>(<?php $traveltime= DateDiffInterval($starttravel,$endtravel, 'M'); echo convertToHoursMins($traveltime, '%02d hr %02d min'); ?>)
                                                  </span><br>
                                                    
                                                  </span>
                                                </td>
                                                </tr>
                                                <tr>
                                                  <td>&nbsp;</td>
                                                </tr>
                                              <?php
                                              $starttravel='';
                                              $endtravel='';
                                              $data=array();
                                                  }
                                                 ?>
                                            <tr style="background-color: #ecfbe0; padding: 5px;">
                                              <td>
                                              <span >UNPLANNED STOP         <span style="float: right;"><?php echo ($data_loc3['created_on']=='')?'--':date('h:i A',strtotime($data_loc3['created_on'])); ?> - <?php echo ($data_loc3['end_time']=='')?'--':date('h:i A',strtotime($data_loc3['end_time'])); ?>
                                                <br>(<?php echo convertToHoursMins($data_loc3['time_taken'], '%02d hr %02d min'); ?>)
                                              </span><br>
                                                <?php if($data_loc3['latitude']!=null and $data_loc3['longitude']!=null)
                                                { ?>
                                              
                                              <?php } ?>
                                                <span ><?php echo $data_loc3['unplannedstop_address']; ?></span>
                                              </span>
                                            </td>
                                            </tr>
                                            <tr>
                                              <td>&nbsp;</td>
                                            </tr>
                                          <?php
                                           $i++;
                                           }
                                             else if($i==1 and $j==$numchktotal and $numchk==0  and $starttravel!=''){
                                            $query_loctt="SELECT * FROM `api_user_location` WHERE `user_id`='$user_id' AND `date`='$date' AND  `status`='1' and time_taken<15 order by id desc LIMIT 1";
                                            $result_loctt=mysqli_query($con , $query_loctt);
                                            $data_loctt = mysqli_fetch_assoc($result_loctt);
                                            $endtravel=$data_loctt['created_on'];
                                            $endlat=$data_loctt['latitude'];
                                            $endlong=$data_loctt['longitude'];
                                            ?>
                                              <tr style="background-color: #daedf6; padding: 5px;">
                                                  <td>
                                                  <span >Travel   (<?php echo travelDistance($data,$numchktotal); ?> km)      <span style="float: right;"><?php echo ($starttravel=='')?'--':date('h:i A',strtotime($starttravel)); ?> - <?php echo ($endtravel=='')?'--':date('h:i A',strtotime($endtravel)); ?>
                                                    <br>(<?php $traveltime= DateDiffInterval($starttravel,$endtravel, 'M'); echo convertToHoursMins($traveltime, '%02d hr %02d min'); ?>)
                                                  </span><br>
                                                    
                                                  </span>
                                                </td>
                                                </tr>
                                                <tr>
                                                  <td>&nbsp;</td>
                                                </tr>
                                            <?php
                                            $starttravel='';
                                              $endtravel='';
                                              //$data=array();
                                           }
                                           else if($starttravel!='' and $numchktotal==$j and $i>1)
                                            {
                                              $endtravel=$data_loc3['created_on'];
                                                $endlat=$data_loc3['latitude'];
                                                $endlong=$data_loc3['longitude'];
                                              ?>
                                              <tr style="background-color: #daedf6; padding: 5px;">
                                                  <td>
                                                  <span >Travel (<?php echo travelDistance($data,$numchktotal); ?> km)        <span style="float: right;"><?php echo ($starttravel=='')?'--':date('h:i A',strtotime($starttravel)); ?> - <?php echo ($endtravel=='')?'--':date('h:i A',strtotime($endtravel)); ?>
                                                    <br>(<?php $traveltime= DateDiffInterval($starttravel,$endtravel, 'M'); echo convertToHoursMins($traveltime, '%02d hr %02d min'); ?>)
                                                  </span><br>
                                                    
                                                  </span>
                                                </td>
                                                </tr>
                                                <tr>
                                                  <td>&nbsp;</td>
                                                </tr>
                                              <?php
                                              $starttravel='';
                                              $endtravel='';
                                              $data=array();
                                                  }
                                           $j++;
                                            } ?>
                                            <?php  if($data2['punch_out']!=null and $data2['punch_out']!='0000-00-00 00:00:00') { ?>
                                            <tr style="background-color: #f1d0d0; padding: 5px;">
                                              <td>
                                              <span >PUNCH-OUT        <span style="float: right;"><?php echo ($data2['punch_out']=='')?'--':date('h:i A',strtotime($data2['punch_out'])); ?></span><br>
                                               <span><?php echo $data2['punchout_address']; ?></span>
                                              </span>
                                            </td>
                                            </tr>
                                          <?php } ?>
                                            <tr>
                                              <td><legend><p style="font-size: 15px;color: #ddd;text-align: center;">Pending visit</p></legend></td>
                                            </tr>
                                            <?php  
                                              $query="SELECT * FROM `api_user_visit` WHERE `start_date`='$date' and `user_id`='$user_id'  and `visit_status`='1' order by created_on ASC";
                                              $result=mysqli_query($con , $query); 
                                              while($data = mysqli_fetch_array($result))
                                               {

                                              ?>
                                            
                                            <tr style="background-color:#7c9eea;">
                                              <td>Scheduled visit <span style="float: right;"><?php echo date('h:i A',strtotime($data['start_time'])); ?>-<?php echo date('h:i A',strtotime($data['end_time'])); ?><br>(<?php $scheduletime= DateDiffInterval($data['start_time'],$data['end_time'], 'M'); echo convertToHoursMins($scheduletime, '%02d hr %02d min'); ?>)</span><br>
                                                <span><?php echo getCustomerName($con,$data['customer_id']); ?></span><br>
                                                <span><?php echo getPurposeName($con,$data['purpose_id']); ?></span><br>
                                                <span>Description: <?php echo $data['description']; ?></span>
                                              </td>
                                            </tr>
                                            <!-- <tr><td>
                                              <textarea>UNPLANNED STOP        11:04 am
                                               CLICK here to show Address
                                              </textarea>
                                            </td></tr>
                                            <tr>
                                              <td>
                                              <textarea>LAST KNOWN LOCATION       11:04 am
                                               CLICK here to show Address
                                              </textarea></td></tr> -->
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
          </div>
          </span>
<script async defer
    src="https://maps.googleapis.com/maps/api/js?key=<?php echo API_KEY; ?>&callback=initMap">
    </script>
    <script>
        var map;
        var address;
    var pathCoordinates = Array();
    var ploylineArray = Array();
        function initMap() {
              var countryLength;

              var mapLayer = document.getElementById("map-layer"); 
              var centerCoordinates = new google.maps.LatLng(<?php echo ($data_loc2['latitude'])?$data_loc2['latitude']:20.2399; ?>, <?php echo ($data_loc2['longitude'])?$data_loc2['longitude']:85.8086; ?>);
            var defaultOptions = { center: centerCoordinates, zoom: 14,mapTypeId: google.maps.MapTypeId.ROADMAP,zoomControlOptions: {
                  position: google.maps.ControlPosition.LEFT_BOTTOM
              },
              streetViewControlOptions: {
                  position: google.maps.ControlPosition.LEFT_BOTTOM
              },
              fullscreenControlOptions: {
                  position: google.maps.ControlPosition.LEFT_BOTTOM
              }
         }
            map = new google.maps.Map(mapLayer, defaultOptions);
            geocoder = new google.maps.Geocoder();
            var countryLength=<?php echo mysqli_num_rows($result_loc);?>;
              <?php
            if (mysqli_num_rows($result_loc)>0) {

            ?>
            <?php
            $i=1;
            while($data_latlong = mysqli_fetch_array($result_loc))
                //foreach ($data_loc as $data_latlong)
                {
                  if($data_latlong['latitude']!='' and $data_latlong['longitude']!=''){
            ?>  
             /* geocoder.geocode( { 'address': '<?php //echo $address; ?>' }, function(LocationResult, status) {

                if (status == google.maps.GeocoderStatus.OK) {*/
                           
                  var latitude = <?php echo $data_latlong['latitude']; ?>;
                  var longitude = <?php echo $data_latlong['longitude']; ?>;

                  //address get from lat long
                   /*var latlng = new google.maps.LatLng(latitude, longitude);
                    // This is making the Geocode request
                    //var geocoder = new google.maps.Geocoder();
                    geocoder.geocode({ 'latLng': latlng },  (results, status) =>{
                        if (status !== google.maps.GeocoderStatus.OK) {
                            //alert(status);
                        }
                        // This is checking to see if the Geoeode Status is OK before proceeding
                        if (status == google.maps.GeocoderStatus.OK) {
                            //console.log(results);
                            var address = results[0].formatted_address;
                            //alert(address);
                        }
                    });*/
                  pathCoordinates.push({lat: latitude, lng: longitude});
                  
                new google.maps.Marker({
                              position: new google.maps.LatLng(latitude, longitude),
                              icon: {
                                path: google.maps.SymbolPath.CIRCLE,
                                scale: 3,
                                strokeColor: "#57b5e3",
                              },
                              map: map,
                              title: '<?php echo date('h:i A',strtotime($data_latlong['created_on'])); ?>'
                          });
                          
                  if(countryLength == pathCoordinates.length) {
                      drawPath();
                  }
                      
                /*} 
              });*/
              <?php
              if($i==1){
                ?>
                 new google.maps.Marker({
                    position: { lat: latitude, lng: longitude },
                    map,
                   
                    label: {
                      text: "Start",
                      fontFamily: "Material Icons",
                      color: "#ffffff",
                      fontSize: "12px",
                    },
                    title: "Start the visit @ <?php echo date('h:i A',strtotime($data_latlong['created_on'])); ?>",
                  });
                  
                <?php
              }
              if($i==mysqli_num_rows($result_loc)){
                ?>
                //drawPath();
                 new google.maps.Marker({
                    position: { lat: latitude, lng: longitude },
                    map,
                   
                    label: {
                      text: "End",
                      fontFamily: "Material Icons",
                      color: "#ffffff",
                      fontSize: "12px",
                    },
                    title: "End the visit @ <?php echo date('h:i A',strtotime($data_latlong['created_on'])); ?>",
                  });
                  
                <?php
              }
              $i++;
            }
                }

            }
            ?>  
        }
       function drawPath() {
        
        var symbolTwo = {
                            path: 'M-4,-4 L0,-8 L4,-4',
                            strokeColor: '#000000',
                            strokeWeight: 1
                        };
          for (var i = 0; i < pathCoordinates.length - 1; i++) {
              var line= new google.maps.Polyline({
                  path: [{lat: pathCoordinates[i].lat, lng: pathCoordinates[i].lng}, {lat: pathCoordinates[i + 1].lat, lng: pathCoordinates[i + 1].lng}],
                  strokeColor: '#000000',
                  strokeWeight: 1,
                  icons: [
                    {
                      icon: symbolTwo,
                      offset: "50%",
                    },
                  ],
                  map: map
            });
              ploylineArray.push(line);
          }
        }
         function fullscreen()
          {
            $('.sidebar').hide();
            $('#page-wrapper').css("margin-left","0px");
            $('#maxim').hide();
            $('#minim').show();
          } 
          function miniscreen()
          {
            $('.sidebar').show();
            $('#page-wrapper').css("margin-left","200px");
            $('#minim').hide();
            $('#maxim').show();
          }
           function searchEmployee(val)
         {
             var emp_name = val;

              $.ajax({
                url:"search_employee.php",
                data:{emp_name:emp_name},
                type:'POST',

                success:function(response) {

                  var resp = $.trim(response);

                  $('#emp_list').html(resp);


                }

              });

            
         }
         function setEmployeeId(empid)
         {
            $('#employee_id').val(empid);
            LoadEmpMap();
         } 
         function getloadmap()
         {
            LoadEmpMap();
         }
         function LoadEmpMap()
         {
             var timeline_date = $('#timeline_date').val();
             var emp_id = $('#employee_id').val();

              $.ajax({
                url:"load_employee_roadmap.php",
                data:{timeline_date:timeline_date,emp_id:emp_id},
                type:'POST',
                beforeSend: function() {
                    $("#road_map_search").html('<img id="loading-image" src="img/loader.gif"/>');
                 },

                success:function(response) {

                  var resp = $.trim(response);

                  $('#road_map_search').html(resp);


                }

              });

            
         }
  </script>
  <script>
   $(function () {
    $('#timeline_date,#datetimepicker2').datetimepicker({

           format:'YYYY-MM-DD',
      
      widgetPositioning:{
        horizontal: 'auto',
        vertical: 'bottom'
       
    }
    });
  });
</script>
<script> 
$(document).ready(function(){
  $("#hi").click(function(){
    $("#hello").toggle("slow");
  });
});
</script>
<script type="text/javascript">
      function getAddress(latitude,longitude,val){

        //address get from lat long
         var latlng =  new google.maps.LatLng(latitude, longitude);
          // This is making the Geocode request
          //var geocoder = new google.maps.Geocoder();
          geocoder.geocode({ 'latLng': latlng },  (results, status) =>{
              if (status !== google.maps.GeocoderStatus.OK) {
                  //alert(status);
              }
              // This is checking to see if the Geoeode Status is OK before proceeding
              if (status == google.maps.GeocoderStatus.OK) {
                  //console.log(results);
                  var address = results[0].formatted_address;
                  $('#unplanstop_address'+val).html(address);
                  //alert(address);
              }
          });
      }

  function calcDistance (fromLat, fromLng, toLat, toLng) {
      return google.maps.geometry.spherical.computeDistanceBetween(
        new google.maps.LatLng(fromLat, fromLng), new google.maps.LatLng(toLat, toLng));
   }
       
    </script>    