<?php
require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php 

function getDistance($lat1, $lon1, $lat2, $lon2) {

  $pi80 = M_PI / 180;
  $lat1 *= $pi80;
  $lon1 *= $pi80;
  $lat2 *= $pi80;
  $lon2 *= $pi80;

  $r = 6372.797; // mean radius of Earth in km
  $dlat = $lat2 - $lat1;
  $dlon = $lon2 - $lon1;
  $a = sin($dlat / 2) * sin($dlat / 2) + cos($lat1) * cos($lat2) * sin($dlon / 2) * sin($dlon / 2);
  $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
  $km = $r * $c;

  //echo '<br/>'.$km;
  return $km;
}
function hoursandmins($time, $format = '%02d:%02d')
{
    if ($time < 60) {
       $res = $time. ' Min';
        return $res;
    }
    $hours = floor($time / 60);
    $minutes = ($time % 60);
    return sprintf($format, $hours, $minutes);
}

?>
<?php
if(isset($_POST['s_d']))
{
   $_SESSION['s_d'] = $_POST['s_d'];
  $ChkGPS = $ChkInter = $ChkStop = 0;
  $year = $_POST['s_d'];
     $erpid = $_SESSION['ERP_SESS_ID'];
    ?>
    <input type="hidden" name="year" id="year" value="<?php echo $year; ?>">

      <div class="table-responsive" id="vn1">
            <table class="table table-striped"  style="width:100%" border="1px solid">


              <thead>
                            <tr style="background-color:#80e5ff;">
                              <th class="text-center">#</th> 
                               
                              <th class="text-center">From Time </th>  
                              <th class="text-center">To Time </th>  
                              <th class="text-center">Activities</th> 
                              <th class="text-center">Taken Time</th> 
                              <th class="text-center">Remark</th>  
                            </tr>
                            
                          </thead>             
             <tbody>
                            <?php
                            $i =1;
                            
                            $sql2 = "SELECT * FROM api_user_gps_status 
                            WHERE user_id='$erpid' AND gps='GPS OFF' AND date='$year'";
                            $query2 = mysqli_query($con,$sql2);
                            while ($fetchGPSDeta = mysqli_fetch_object($query2)) {?>
                              <tr>
                                <td><?=$i?> </td>  
                                
                                <td><?=$fetchGPSDeta->created_on?> </td>  
                                <td><?=$fetchGPSDeta->ended_on?></td>  
                                <td>GPS OFF</td> 
                                <td><?php if($fetchGPSDeta->time_gap<60){echo $fetchGPSDeta->time_gap.' Min';}else{echo hoursandmins(round($fetchGPSDeta->time_gap,0), '%02d Hr, %02d Min');} ?></td> 
                                
                                <?php 
                                 $sql21 = "SELECT * FROM mstr_emp WHERE id = '$erpid'";
                              $query21 = mysqli_query($con,$sql21);
                              $fetchUserDetas=mysqli_fetch_object($query21);
                               $flnm= $fetchUserDetas->fullname;?>
                                <td>
                                  <?php
                                    if($fetchGPSDeta->remarks == "")
                                    {
                                      $ChkGPS = $ChkGPS+1;
                                      echo '<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#GPSModal_'.$fetchGPSDeta->id.'">
                                              Give Remark
                                            </button>';
                                    }
                                    else
                                    {
                                      $ChkGPS = $ChkGPS+0;
                                      if($fetchGPSDeta->remarks_stat == 1){$color = "green";}else{$color = "orange";}
                                      echo '<p style="color:'.$color.';">'.$fetchGPSDeta->remarks.'</p>';
                                    }
                                  ?>
                                </td> 
                              </tr>
                          <tr>
                            <td colspan="6">
                             <form action="" method="post" class="myrownw<?=$i?>" method="post" id="myformnw<?=$i?>">
                              <div class="modal" id="GPSModal_<?=$fetchGPSDeta->id?>">
                                <div class="modal-dialog">
                                  <div class="modal-content">
                                      <!-- Modal Header -->
                                      <div class="modal-header">
                                        <input type="hidden" class="form-control" id="mydate" name="mydate" value="<?=$fetchGPSDeta->date?>" readonly>
                                        <input type="hidden" class="form-control" name="id" value="<?=$fetchGPSDeta->id?>" readonly>
                                        <h4 class="modal-title">Highlight Remarks For GPS OFF</h4>
                                      </div>

                                      <!-- Modal body -->
                                      <div class="modal-body">
                                        <textarea class="form-control" name="RemarkData"></textarea>
                                      </div>

                                      <!-- Modal footer -->
                                      <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary" name="gpsRemark" value="<?=$fetchGPSDeta->id?>">Submit</button> 
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                      </div>
                                   
                                  </div>
                                </div>
                              </div>
                               </form>

</td>
</tr>
<script type="text/javascript">
  $(document).ready(function() {
  $("#myformnw<?=$i?>").submit(function(e) {
    e.preventDefault();
    $.ajax({
      type: "POST",
      url: "updt_ltcn.php",
      data: $('form.myrownw<?=$i?>').serialize(),
      success: function(data) {
        console.log(data);
        $("#GPSModal_<?=$fetchGPSDeta->id?>").modal("hide");
        $("#myformnw<?=$i?>")[0].reset();
         var mydt = $("#mydate").val();
        $.ajax({
                  url:"daily_travel.php",
                  data:{s_d:mydt},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#vn2").html(sd);
         }
        });
      }
    });
  });
});
  </script> 
                            <?php
                            
                            $i++;
                            }
                            $sql2 = "SELECT * FROM api_user_internet_status 
                            WHERE user_id='$erpid' AND time_gap >=1 AND date='$year'";
                            $query2 = mysqli_query($con,$sql2);
                            while ($fetchInterDeta = mysqli_fetch_object($query2)) {
                            ?>
                              <tr>
                                <td><?=$i?> </td>  
                                
                                <td><?=$fetchInterDeta->created_on?> </td>  
                                <td><?=$fetchInterDeta->ended_on?></td> 
                                <td>INTERNET OFF</td> 
                                <td><?php if($fetchInterDeta->time_gap<60){echo $fetchInterDeta->time_gap.' Min';}else{echo hoursandmins(round($fetchInterDeta->time_gap,0), '%02d Hr, %02d Min');} ?></td> 
                                
                                <?php 
                                 $sql21 = "SELECT * FROM mstr_emp WHERE id = '$erpid'";
                              $query21 = mysqli_query($con,$sql21);
                              $fetchUserDetas=mysqli_fetch_object($query21);
                               $flnm= $fetchUserDetas->fullname;?>
                                <td>
                                  <?php
                                    if($fetchInterDeta->remarks == "")
                                    {
                                      $ChkInter = $ChkInter+1;
                                      echo '<button type="button" class="btn btn-primary give_remark" data-toggle="modal" data-target="#InterModal_'.$fetchInterDeta->id.'">
                                              Give Remark
                                            </button>';
                                    }
                                    else
                                    {
                                      $ChkInter = $ChkInter+0;
                                      if($fetchInterDeta->remarks_stat == 1){$color = "green";}else{$color = "orange";}
                                      echo '<p style="color:'.$color.';">'.$fetchInterDeta->remarks.'</p>';
                                    }
                                  ?>
                                </td> 
                              </tr>
 <tr>
                            <td colspan="6">
                              <?php //echo $date; ?>
                                    <form action="" class="myrow<?=$i?>" method="post" id="myform<?=$i?>">
                              <div class="modal" id="InterModal_<?=$fetchInterDeta->id?>">

                                <div class="modal-dialog">
                                  <div class="modal-content">
                                   
                                      <!-- Modal Header -->
                                      <div class="modal-header">
                                         <input type="hidden" class="form-control" id="mydate" name="mydate" value="<?=$fetchInterDeta->date?>" readonly>
                                         <input type="hidden" class="form-control" name="id" value="<?=$fetchInterDeta->id?>" readonly>
                                        <h4 class="modal-title">Highlight Remarks For Internet OFF</h4>
                                      </div>

                                      <!-- Modal body -->
                                      <div class="modal-body">
                                        <textarea class="form-control" name="RemarkData"></textarea>
                                      </div>

                                      <!-- Modal footer -->
                                      <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary" name="interRemark" value="<?=$fetchInterDeta->id?>">Submit</button> 
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                      </div>
                                   

                                  </div>
                                </div>
                              </div>

 </form>
</td>
</tr>
         <script type="text/javascript">
  $(document).ready(function() {
  $("#myform<?=$i?>").submit(function(e) {
    e.preventDefault();
    $.ajax({
      type: "POST",
      url: "updt_gps.php",
      data: $('form.myrow<?=$i?>').serialize(),
      success: function(data) {
        console.log(data);
        $("#InterModal_<?=$fetchInterDeta->id?>").modal("hide");
        $("#myform<?=$i?>")[0].reset();
        var mydt = $("#mydate").val();
        $.ajax({
                  url:"daily_travel.php",
                  data:{s_d:mydt},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#vn2").html(sd);
         }
        });
      }
    });
  });
});
  </script>  
                    <?php 
                            $i++;} ?>
                          </tbody>
                                        
            </table>
      
    </div>
    <div class="table-responsive">
                        
                      <table class="table table-striped" style="width:100%" border="1px solid" id="example">
                        <thead>
                          <tr style="background-color:#80e5ff;">
                            <th rowspan="2" class="text-center">#</th> 
                            
                            <th colspan="4" class="text-center">Stopages</th> 
                            <th rowspan="2" class="text-center"> Work Update</th>
                          </tr>
                          <tr style="background-color:#99ff99;">
                            <th>Duration </th> 
                            <th>From </th> 
                            <th>To </th> 
                            <th>Stoppage Description</th> 
                          </tr>
                        </thead>
                        <tbody>

                          <!-- Data -->
                          <?php
                          // echo "SELECT api_user_location.*,A.fullname FROM mstr_emp A INNER JOIN api_user_location ON A.id = api_user_location.user_id  WHERE api_user_location.date = '$year' AND api_user_location.user_id='$erpid'";exit();
                          //  $mysql1 = "SELECT api_user_location.*,A.fullname FROM mstr_emp A INNER JOIN api_user_location ON A.id = api_user_location.user_id  WHERE api_user_location.date = '$year' AND api_user_location.user_id='$erpid' ";
                          //   $mysql1 = mysqli_query($con,$mysql1);
                          //   $ftchdt=mysqli_fetch_object($mysql1);

                            $sql1 = "SELECT api_user_location.*,A.fullname
                            FROM mstr_emp A 
                            INNER JOIN api_user_location ON A.id = api_user_location.user_id 
                            WHERE api_user_location.date = '$year' AND api_user_location.user_id='$erpid' ";
                        
                            $query1 = mysqli_query($con,$sql1);
                            $i=1;
                            while($fetchDeta=mysqli_fetch_object($query1)){

                            $seconds = strtotime($fetchDeta->end_time) - strtotime($fetchDeta->created_on);
                            if($seconds>900){
    
                              $sql2 = "SELECT * FROM mstr_emp WHERE id = '$fetchDeta->user_id'";
                              $query2 = mysqli_query($con,$sql2);
                              $fetchUserDeta=mysqli_fetch_object($query2);
                              if($fetchUserDeta->mstr_ref_id != 0){
                                $condition = 'hr_employee_service_register.ref_id = '.$fetchUserDeta->mstr_ref_id;
                              }else{
                                $condition = 'hr_employee_service_register.emp_name = '.$fetchDeta->user_id;
                              }
                              $sql2 = "SELECT hr_department.dept_name FROM hr_department 
                              INNER JOIN hr_employee_service_register ON hr_department.id = hr_employee_service_register.department_id
                              WHERE $condition";
                              $query2 = mysqli_query($con,$sql2);
                              $fetchDepartDeta=mysqli_fetch_object($query2);
                              
                              $flgg = 0;
                              $sql3 = "SELECT * FROM api_sur_stoppage WHERE stoppage_stage = 2";                        
                              $query3 = mysqli_query($con,$sql3);
                              while($fetchStoppage=mysqli_fetch_object($query3)){
                                $siteLat = $fetchStoppage->stoppage_lat;             
                                $siteLng = $fetchStoppage->stoppage_lng;                              
                                $dist = getDistance($siteLat,$siteLng,$fetchDeta->latitude,$fetchDeta->longitude) * 1000; 
                                                   
                                if($dist <= $fetchStoppage->stoppage_radius){
                                  $flgg = 1;
                                  $stoppage_name = $fetchStoppage->stoppage_name;
                                  break;
                                }
                              }

                              
                              $flg = $dist = 0;
                              if($flgg == 0){
                                $sql2 = "SELECT * FROM api_sur_upstoppage";                        
                                $query2 = mysqli_query($con,$sql2);
                                while($fetchStoppage=mysqli_fetch_object($query2)){
                                  $siteLat = $fetchStoppage->upstoppage_lat;             
                                  $siteLng = $fetchStoppage->upstoppage_lng;                              
                                  $dist = getDistance($siteLat,$siteLng,$fetchDeta->latitude,$fetchDeta->longitude) * 1000;                    
                                  if($dist <= 200){
                                    $flg = 1;
                                    if($fetchStoppage->status != '2' ){$appr = 0;}else{$appr = 1;}
                                    $upstoppage_name = $fetchStoppage->upstoppage_name;
                                    break;
                                  }
                                }
                              }
                      ?>
                          <tr>
                            <td><?=$i?></td>  
                            
                            <td><?= hoursandmins(round($fetchDeta->time_taken,0), '%02d Hr, %02d Min'); ?> </td> 

                            <td><?=$fetchDeta->created_on?></td> 
                            <td><?=$fetchDeta->end_time?></td> 
                            <td>
                              
                              <?php
                                if($flgg == 1){
                                  echo "<b>".round($dist,0). "</b> Meter Away from <b>".$stoppage_name."</b><br>";
                                }
                                else if($flg == 1){
                                  echo "<b>".round($dist,0). "</b> Meter Away from <b>".$upstoppage_name."</b><br>";
                                  if($appr == 0){ echo '<b><i>Pending for approval</i></b>'; }
                                }
                                else if($fetchDeta->identified_stopage != ""){
                                  echo $fetchDeta->identified_stopage;
                                }
                                else{
                                echo "Un-Planned Stoppage";
                                    }
                              ?>
                            
                            </td> 
                            <td>
                              <?php if($flg != 1 && $flgg != 1 && $fetchDeta->identified_stopage == ""){ $ChkStop = $ChkStop+1; ?>
                                
                                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#myModal<?=$fetchDeta->id?>">Update</button>
                              <?php }else{$ChkStop = $ChkStop+0;} ?>
                            </td> 
                          </tr>
                           <tr>
                            <td colspan="6">
                          <!-- Modal --> 
                          <form action="" class="row<?=$fetchDeta->id?>" method="post" id="myfrm<?=$fetchDeta->id?>">
                          <div class="modal fade" id="myModal<?=$fetchDeta->id?>" role="dialog">
                           
                            <div class="modal-dialog modal-md">
                              <div class="modal-content">
                                <div class="modal-header">

                                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                                  <h4 class="modal-title">Highlight Unplanned Stoppage</h4>
                                </div>
                                <div class="modal-body">
                                  
                                    <div class="form-group col-md-8">
                                      <label for="email">Stoppage Name:</label>
                                       <input type="hidden" class="form-control" id="mypldate" name="mypldate" value="<?=$fetchDeta->date?>" readonly>
                                      <input type="text" name="stoppageName" class="form-control" id="stoppageName" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                      <label for="email">Stoppage Type:</label>
                                      <select name="stoppageType" class="form-control" id="stoppageType" required>
                                         <option value="Official">Official</option>
                                         <option value="Personal">Non-Official</option>
                                      </select>
                                    </div>
                                    <div class="form-group col-md-12">
                                      <label for="email">Stoppage Purpose:</label>
                                      <textarea class="form-control" name="stoppagePurpose" id="stoppagePurpose"></textarea>
                                    </div>
                                    <div class="form-group col-md-6">
                                      <label for="email">Lattitude:</label>
                                      <input type="text" class="form-control" name="stoppageLat" id="stoppageLat" value="<?=$fetchDeta->latitude?>" readonly>
                                    </div>
                                    <div class="form-group col-md-6">
                                      <label for="email">Longitude:</label>
                                      <input type="text" class="form-control" name="stoppageLng" id="stoppageLng" value="<?=$fetchDeta->longitude?>" readonly>
                                    </div>
                                    <div class="text-right">
                                      <input type="hidden" class="form-control" name="id" value="<?=$fetchDeta->id?>" readonly>
                                      <input type="hidden" class="form-control" name="UserId" value="<?=$fetchDeta->user_id?>" readonly>
                                      <button type="submit" name="UpdateUPStoppage" class="btn btn-success" value="<?= $fetchDeta->id?>">Submit</button>
                                    </div>
                                
                                </div>
                              </div>
                            </div>
                           
                          </div> 
                       </form>
                 
              </td>
              </tr>

 <script type="text/javascript">
  $(document).ready(function() {
  $("#myfrm<?=$fetchDeta->id?>").submit(function(e) {
    e.preventDefault();
    $.ajax({
      type: "POST",
      url: "updt_stpge.php",
      data: $('form.row<?=$fetchDeta->id?>').serialize(),
      success: function(data) {
        //console.log(data);
        $("#myModal<?=$fetchDeta->id?>").modal('hide');
        $("body").removeClass('modal-open');
        $("#myfrm<?=$fetchDeta->id?>")[0].reset();
        var mypldate = $("#mypldate").val();
        $.ajax({
                  url:"daily_travel.php",
                  data:{s_d:mypldate},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#vn2").html(sd);
         }
        });
      }
    });
  });
});
  </script>
                          <?php $i++; } }  ?>


                        </tbody>
                        
                      </table>
                      
                    </div>
    <?php }

               $_SESSION['ChkGPS'] = $ChkGPS;
               $_SESSION['ChkInter'] = $ChkInter;
               $_SESSION['ChkStop'] = $ChkStop;

?>

  

    