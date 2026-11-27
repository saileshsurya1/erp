<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<style>
/* Modal styles */
.modal-body {
    padding: 1rem; /* Add some padding to the modal body */
}

.modal-header {
    border-bottom: 1px solid #ddd;
}

/* Image container styles */
.image-container {
    position: relative;
    width: 100%; /* Full width of the column */
    max-width: 300px; /* Adjust based on design needs */
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Shadow for better visibility */
    margin: 0 auto; /* Center the image container */
}

.image-container img {
    width: 100%;
    height: auto; /* Maintain aspect ratio */
    border-radius: 15px;
    transition: transform 0.3s, box-shadow 0.3s; /* Smooth transition for hover effects */
}

/* Hover effects */
.image-container:hover img {
    transform: scale(1.05); /* Slight zoom effect */
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3); /* More pronounced shadow on hover */
}

/* Image overlay styles */
.image-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(255, 255, 255, 0.8); /* Semi-transparent white background */
    color: #333;
    padding: 10px;
    text-align: left; /* Align text to the left for better readability */
    border-top: 1px solid #ddd; /* Thin border on top */
    box-sizing: border-box; /* Include padding in element’s total width and height */
}
.image-overlay p {
    margin: 0;
    font-size: 10px; /* Adjust this value to make the text smaller */
    line-height: 1.2; /* Adjust line height for better readability */
}
.date-time {
    margin: 0;
    font-size: 12px; /* Adjust size as needed */
    line-height: 1.2; /* Adjust line height for better readability */
    color: #333; /* Adjust text color if needed */
}

/* Button styles */
.btn-red {
    background-color: red;
    color: white;
}

.btn-red:hover {
    background-color: darkred;
}

.modal-header .close {
    color: red;
}

.modal-header .close:hover {
    color: darkred;
}

.btn-custom {
    background-color: #e39d2e; /* Custom background color */
    color: #ffffff; /* Custom text color */
    border-color: #f39c12; /* Custom border color */
}

/* File input container styles */
.custom-file-input {
    display: none; /* Hide the actual file input */
}

.file-input-container {
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    display: flex;
    align-items: center;
    cursor: pointer;
    padding: 0.5rem;
    background-color: #f8f9fa;
    height: 40px; /* Adjust based on your design */
}

.file-input-container img {
    max-height: 40px;
    margin-right: 0.5rem;
    display: block; /* Ensure the image is displayed correctly */
}

.file-input-container span {
    flex: 1;
    color: #495057;
}

.file-input-container:hover {
    background-color: #e9ecef;
}

</style>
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
             <table class="table table-striped" style="width:95%; margin:auto;" border="1px solid" id="example">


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
    <table class="table table-striped" style="width:95%; margin:auto;" border="1px solid" id="example">
    <!-- <table class="table table-striped" style="width:100%" border="1px solid" id="example"> -->
        <thead>
            <tr style="background-color:#80e5ff;">
                <th rowspan="2" class="text-center">#</th>
                <th colspan="4" class="text-center">Stopages</th>
                <th rowspan="2" class="text-center">Work Update</th>
            </tr>
            <tr style="background-color:#99ff99;">
                <th>Duration</th>
                <th>From</th>
                <th>To</th>
                <th>Stoppage Description</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT user_pic, address, click_time, click_date,id as imgid FROM image_device_information WHERE user_id = '$erpid' AND click_date = '$year'";
                $result = mysqli_query($con, $sql);

                $images = [];
                $addresses = [];
                $times = [];
                $dates = [];
                $imgid = [];

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $images[] = $row['user_pic'];
                        $addresses[] = $row['address'];
                        $times[] = $row['click_time'];
                        $dates[] = $row['click_date'];
                        $imgid = $row['imgid'];
                    }
                } else {
                   echo "<strong>No Image Available for This Day</strong>";
                }

                $sql1 = "SELECT api_user_location.*, A.fullname
                         FROM mstr_emp A 
                         INNER JOIN api_user_location ON A.id = api_user_location.user_id 
                         WHERE api_user_location.date = '$year' AND api_user_location.user_id='$erpid'";

                $query1 = mysqli_query($con, $sql1);
                $i = 1;
                while ($fetchDeta = mysqli_fetch_object($query1)) {
                    $seconds = strtotime($fetchDeta->end_time) - strtotime($fetchDeta->created_on);
                    if ($seconds > 600) {
                        $sql2 = "SELECT * FROM mstr_emp WHERE id = '$fetchDeta->user_id'";
                        $query2 = mysqli_query($con, $sql2);
                        $fetchUserDeta = mysqli_fetch_object($query2);
                        if ($fetchUserDeta->mstr_ref_id != 0) {
                            $condition = 'hr_employee_service_register.ref_id = ' . $fetchUserDeta->mstr_ref_id;
                        } else {
                            $condition = 'hr_employee_service_register.emp_name = ' . $fetchDeta->user_id;
                        }
                        $sql2 = "SELECT hr_department.dept_name FROM hr_department 
                                 INNER JOIN hr_employee_service_register ON hr_department.id = hr_employee_service_register.department_id
                                 WHERE $condition";
                        $query2 = mysqli_query($con, $sql2);
                        $fetchDepartDeta = mysqli_fetch_object($query2);

                        $flgg = 0;
                        $sql3 = "SELECT * FROM api_sur_stoppage WHERE stoppage_stage = 2";
                        $query3 = mysqli_query($con, $sql3);
                        while ($fetchStoppage = mysqli_fetch_object($query3)) {
                            $siteLat = $fetchStoppage->stoppage_lat;
                            $siteLng = $fetchStoppage->stoppage_lng;
                            $dist = getDistance($siteLat, $siteLng, $fetchDeta->latitude, $fetchDeta->longitude) * 1000;

                            if ($dist <= $fetchStoppage->stoppage_radius) {
                                $flgg = 1;
                                $stoppage_name = $fetchStoppage->stoppage_name;
                                $stoppage_address=$fetchStoppage->stoppage_address;
                                break;
                            }
                        }

                        $flg = $dist = 0;
                        if ($flgg == 0) {
                            $sql2 = "SELECT * FROM api_sur_upstoppage";
                            $query2 = mysqli_query($con, $sql2);
                            while ($fetchStoppage = mysqli_fetch_object($query2)) {
                                $siteLat = $fetchStoppage->upstoppage_lat;
                                $siteLng = $fetchStoppage->upstoppage_lng;
                                $unid = $fetchStoppage->upstoppage_id;
                                $dist = getDistance($siteLat, $siteLng, $fetchDeta->latitude, $fetchDeta->longitude) * 1000;
                                if ($dist <= 200) {
                                    $flg = 1;
                                    $appr = ($fetchStoppage->status != '2') ? 0 : 1;
                                    $upstoppage_name = $fetchStoppage->upstoppage_name;
                                    $stoppagePur=$fetchStoppage->stoppagePur;
                                    $stoppageCat=$fetchStoppage->stoppageCat;
                                    $upstoppage_purpose=$fetchStoppage->upstoppage_purpose;
                                    break;
                                }
                            }
                        }
            ?>
            <tr>
                <td><?= $i ?></td>
                <td><?= hoursandmins(round($fetchDeta->time_taken, 0), '%02d Hr, %02d Min'); ?></td>
                <td><?= $fetchDeta->created_on ?></td>
                <td><?= $fetchDeta->end_time ?></td>
                <td>
                    <?php
                        $st = '';
                        $add='';
                        $dtls='';
                        if ($flgg == 1) {
                            echo "<b>" . round($dist, 0) . "</b> Meter Away from <b>" . $stoppage_name . "</b><br>";
                            $st = $stoppage_name;
                            $add=$stoppage_address;
                        } else if ($flg == 1) {
                            echo "<b>" . round($dist, 0) . "</b> Meter Away from <b>" . $upstoppage_name . "</b><br>";
                            $st = $upstoppage_name;
                            $add=$upstoppage_purpose;
                            if ($appr == 0) {
                                echo '<b><i>Pending for approval</i></b>';
                            }
                        } else if ($fetchDeta->identified_stopage != "") {
                            echo $dtls=$fetchDeta->identified_stopage;
                        } else {
                            echo "Un-Planned Stoppage";
                        }
                    ?>
                </td>
                <td>
                    <input type="hidden" id="actionType<?= $fetchDeta->id ?>" name="actionType" value="">
                    <?php if (($st == "" || $fetchDeta->identified_stopage == "") && $fetchDeta->stopage_type != 'Personal') { $ChkStop = $ChkStop + 1; ?>
                        <button type="button" name="update" value="update" data-action="update" class="btn btn-success" data-toggle="modal" data-target="#myModal<?= $fetchDeta->id ?>" onclick="setAction('update', <?= $fetchDeta->id ?>)">Update</button>
                    <?php } else { $ChkStop = $ChkStop + 0; ?>
                        <button type="button" name="edit" value="edit" data-action="edit" class="btn" style="background-color: #a42e14; color: white;" data-toggle="modal" data-target="#myModal<?= $fetchDeta->id ?>" onclick="setAction('edit', <?= $fetchDeta->id ?>)">Edit</button>
                    <?php } ?>
                </td>
            </tr>
  <tr>
    <td colspan="8">
        <!-- Modal -->
        <form action="" class="row<?= $fetchDeta->id ?>" method="post" id="myfrm<?= $fetchDeta->id ?>" enctype="multipart/form-data" onsubmit="return validateForm(<?= $fetchDeta->id ?>)">
            <div class="modal fade" id="myModal<?= $fetchDeta->id ?>" role="dialog">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                           <h5 class="modal-title" id="exampleModalLabel" style="color: <?= ($st == "" || $fetchDeta->identified_stopage == "" && $fetchDeta->stopage_type != 'Personal') ? 'green' : 'red' ?>; font-weight: bold; text-decoration: underline;">
                                <?= ($st == "" || $fetchDeta->identified_stopage == "" && $fetchDeta->stopage_type != 'Personal') ? 'UPDATE STOPPAGE' : 'EDIT STOPPAGE' ?>
                            </h5>


                        </div>
                        <?php if(($st == "" || $fetchDeta->identified_stopage == "") && $fetchDeta->stopage_type != 'Personal'){?>
                        <div class="modal-body">
                          <div class="form-row">
                              <div class="col-lg-4 col-md-6 col-sm-12 form-group">
                                  <label for="stoppageName">Stoppage Name:</label>
                                  <input type="hidden" class="form-control" id="mypldate" name="mypldate" value="<?= $fetchDeta->date ?>" readonly>
                                  <input type="text" name="stoppageName" class="form-control" value="<?= ($st != '') ? $st : ($dtls != '' ? $dtls : '') ?>" <?= ($st != '') ? 'readonly' : '' ?> id="stoppageName<?= $fetchDeta->id ?>" required>
                              </div>
                            
                                <?php if ($flg != 1 && $flgg != 1 && $fetchDeta->identified_stopage == "") { 
                                  ?>
                                  <div class="col-lg-4 col-md-6 col-sm-12 form-group">
                                      <label for="stoppageType">Stoppage Type:</label>
                                      <select name="stoppageType" class="form-control" id="stoppageType<?= $fetchDeta->id ?>" required onchange="toggleFields(<?= $fetchDeta->id ?>)">
                                          <option value="">Select</option>
                                          <option value="Official">Official</option>
                                          <option value="Personal">Non-Official</option>
                                      </select>
                                  </div>
                                <?php } else { ?>
                                  <div class="form-group col-md-3">
                                      <label for="stoppageType">Stoppage Type:</label>
                                    <input type="text" name="stoppageTypep" class="form-control" value="<?= 'Official' ?>" id="stoppageType<?= $fetchDeta->id ?>" readonly>
                                      <?php //echo"$fetchDeta->stopage_type";?>
                                      <!-- <textarea class="form-control" name="stoppagePurpose" id="stoppagePurpose<?= $fetchDeta->id ?>" required></textarea> -->
                                  </div>
                                   <?php if ($stoppageCat && $stoppagePur) { 
                                    $efqs = mysqli_query($con, "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE parent_name='master-maintenancedprcategory' AND id='$stoppageCat'");
                                         $egqs = mysqli_fetch_object($efqs);
                                         $gets=$egqs->mstr_type_name;
                                         $efqp = mysqli_query($con, "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE parent_name='master-maintenancedprpurpose' AND id='$stoppagePur'");
                                         $egqp = mysqli_fetch_object($efqp);
                                         $getp=$egqp->mstr_type_name;
                                         ?>
                                      <div class="col-lg-4 col-md-6 col-sm-12 form-group">
                                          <label for="stoppageCat">Stoppage Category:</label>
                                          <input type="text" class="form-control" name="stoppageCatpName" id="stoppageCat<?= $fetchDeta->id ?>" value="<?= $gets ?>" readonly>
                                          <input type="hidden" name="stoppageCatp" value="<?= $egqs->id ?>">
                                      </div>
                                      <div class="col-lg-4 col-md-6 col-sm-12 form-group">
                                          <label for="stoppagePur">Purpose:</label>
                                          <input type="text" class="form-control" name="stoppagePurpName" id="stoppagePur<?= $fetchDeta->id ?>" value="<?= $getp ?>" readonly>
                                          <input type="hidden" name="stoppagePurp" value="<?= $egqp->id ?>">
                                      </div>
                                  <?php } else { ?>
                                      <div class="col-lg-4 col-md-6 col-sm-12 form-group">
                                          <label for="stoppageCat">Stoppage Category:</label>
                                          <select name="stoppageCatp" class="form-control" id="stoppageCat<?= $fetchDeta->id ?>">
                                              <option value=''>--SELECT Category--</option>
                                              <?php
                                              $efq = mysqli_query($con, "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE parent_name='master-maintenancedprcategory'");
                                              while ($egq = mysqli_fetch_object($efq)) {
                                              ?>
                                                  <option value="<?= $egq->id ?>"><?= $egq->mstr_type_name ?></option>
                                              <?php } ?>
                                          </select>
                                      </div>
                                      <div class="col-lg-4 col-md-6 col-sm-12 form-group">
                                          <label for="stoppagePur">Purpose:</label>
                                          <select name="stoppagePurp" class="form-control" id="stoppagePur<?= $fetchDeta->id ?>">
                                              <option value=''>--SELECT Purpose--</option>
                                              <?php
                                              $efq = mysqli_query($con, "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE `parent_name`='master-maintenancedprpurpose'");
                                              while ($egq = mysqli_fetch_object($efq)) {
                                              ?>
                                                  <option value="<?= $egq->id ?>"><?= $egq->mstr_type_name ?></option>
                                              <?php } ?>
                                          </select>
                                      </div>
                                  <?php } ?>
                                  
                                  <div class="form-group col-md-3">
                                      <label for="stoppagePurpose">Description:</label>
                                      <input type="text" name="stoppagePurposep" class="form-control" value="<?= ($add != '') ? $add : '' ?>" <?= ($add != '') ? 'readonly' : '' ?> id="stoppagePurpose<?= $fetchDeta->id ?>" required>
                                      <?php //echo"$fetchDeta->stopage_type";?>
                                      <!-- <textarea class="form-control" name="stoppagePurpose" id="stoppagePurpose<?= $fetchDeta->id ?>" required></textarea> -->
                                  </div>
                                <?php } ?>

                              <div id="additionalFields<?= $fetchDeta->id ?>" style="display:none;">
                                  <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                      <label for="stoppageCat">Stoppage Category:</label>
                                      <select name="stoppageCat" class="form-control" id="stoppageCat<?= $fetchDeta->id ?>">
                                          <option value=''>--SELECT Category--</option>
                                          <?php
                                              $efq = mysqli_query($con, "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE parent_name='master-maintenancedprcategory'");
                                              while ($egq = mysqli_fetch_object($efq)) {
                                          ?>
                                          <option value="<?= $egq->id ?>"><?= $egq->mstr_type_name ?></option>
                                          <?php } ?>
                                      </select>
                                  </div>
                                  <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                      <label for="stoppagePur">Purpose:</label>
                                      <select name="stoppagePur" class="form-control" id="stoppagePur<?= $fetchDeta->id ?>">
                                          <option value=''>--SELECT Purpose--</option>
                                          <?php
                                              $efq = mysqli_query($con, "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE `parent_name`='master-maintenancedprpurpose'");
                                              while ($egq = mysqli_fetch_object($efq)) {
                                          ?>
                                          <option value="<?= $egq->id ?>"><?= $egq->mstr_type_name ?></option>
                                          <?php } ?>
                                      </select>
                                  </div>
                              </div>
                             <?php if ($flg != 1 && $flgg != 1 && $fetchDeta->identified_stopage == "") { ?>
                              <div class="form-group col-md-6">
                                  <label for="stoppagePurpose">Description:</label>
                                  <textarea class="form-control" name="stoppagePurpose" id="stoppagePurpose<?= $fetchDeta->id ?>" required></textarea>
                              </div>
                              <?php } ?>
                              <div class="form-group col-md-3">
                                  <label for="stoppageLat">Latitude:</label>
                                  <input type="text" class="form-control" name="stoppageLat" id="stoppageLat" value="<?= $fetchDeta->latitude ?>" readonly>
                              </div>
                              <div class="form-group col-md-3">
                                  <label for="stoppageLng">Longitude:</label>
                                  <input type="text" class="form-control" name="stoppageLng" id="stoppageLng" value="<?= $fetchDeta->longitude ?>" readonly>
                              </div>
                            <div class="col-lg-6 col-md-6 col-sm-12">
                              <label for="stoppageAtt">Attachment:</label>
                                  <div class="d-flex align-items-center">
                                      <div class="file-input-container" onclick="openImageModal(<?= $fetchDeta->id ?>)">
                                          <img id="selectedImage<?= $fetchDeta->id ?>" src="image.png" alt="Choose File" class="img-thumbnail">
                                          <span id="fileInputText<?= $fetchDeta->id ?>">No File Chosen</span>
                                      </div>
                                  </div>
                                  <input type="hidden" name="stoppageAtt" id="stoppageAtt<?= $fetchDeta->id ?>" class="form-control" readonly required>
                              </div>
                              <div class="col-lg-6 col-md-2 col-sm-2 mt-2">
                                  <input type="hidden" name="year" id="year" value="<?php echo $year; ?>">
                                  <input type="hidden" class="form-control" name="id" value="<?= $fetchDeta->id ?>" readonly>
                                  <input type="hidden" class="form-control" name="UserId" value="<?= $fetchDeta->user_id ?>" readonly>
                                  <button type="submit" name="UpdateUPStoppage" class="btn btn-success pull-right" value="<?= $fetchDeta->id ?>">Submit</button>
                              </div>
                            </div>
                        </div>
                      <?php }else{?>
                      <div class="modal-body">
                          <div class="form-row">
                              <div class="col-lg-4 col-md-6 col-sm-12 form-group">
                                  <label for="stoppageName">Stoppage Name:</label>
                                  <input type="hidden" class="form-control" id="mypldate" name="mypldate" value="<?= $fetchDeta->date ?>" readonly>
                                  <?php if ($fetchDeta->stopage_type == 'Official') { ?>
                                  <input type="text" name="stoppageName" class="form-control" value="<?= ($st != '') ? $st : '' ?>" id="stoppageName<?= $fetchDeta->id ?>" required>
                                  <?php } elseif($fetchDeta->stopage_type == 'Personal') { ?>
                                   <input type="text" name="stoppageName" class="form-control" value="<?php echo $fetchDeta->identified_stopage; ?>" id="stoppagePurpose<?php echo $fetchDeta->id; ?>" required>
                                <?php } ?>                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-12 form-group">
                                      <label for="stoppageType">Stoppage Type:</label>
                                      <select name="stoppageType" class="form-control" id="stoppageType<?= $fetchDeta->id ?>" required onchange="toggleFieldss(<?= $fetchDeta->id ?>)">
                                          <option value="">Select</option>
                                          <option value="Official" <?= ($fetchDeta->stopage_type == 'Official') ? 'selected' : '' ?>>Official</option>
                                          <option value="Personal" <?= ($fetchDeta->stopage_type == 'Personal') ? 'selected' : '' ?>>Non-Official</option>
                                      </select>
                                  </div>

                                  <?php
                                      $stoppageCat = '';
                                      $stoppagePur = '';

                                      // Fetching stoppage category and purpose from the database
                                      $defaultDataQuery = mysqli_query($con, "SELECT stoppageCat, stoppagePur FROM api_user_location WHERE id = '{$fetchDeta->id}'");
                                      if ($defaultData = mysqli_fetch_assoc($defaultDataQuery)) {
                                          $stoppageCat = $defaultData['stoppageCat'];
                                          $stoppagePur = $defaultData['stoppagePur'];
                                      }

                                      // Fetching category and purpose names based on IDs
                                      $catQuery = mysqli_query($con, "SELECT `id`, `mstr_type_name` FROM `master_type_dtls` WHERE parent_name='master-maintenancedprcategory'");
                                      $catOptions = [];
                                      while ($row = mysqli_fetch_object($catQuery)) {
                                          $catOptions[$row->id] = $row->mstr_type_name;
                                      }

                                      $purQuery = mysqli_query($con, "SELECT `id`, `mstr_type_name` FROM `master_type_dtls` WHERE parent_name='master-maintenancedprpurpose'");
                                      $purOptions = [];
                                      while ($row = mysqli_fetch_object($purQuery)) {
                                          $purOptions[$row->id] = $row->mstr_type_name;
                                      }
                                  ?>

                                  <div class="col-lg-4 col-md-6 col-sm-12 form-group" id="stoppageCatContainer<?= $fetchDeta->id ?>" style="display: <?= ($fetchDeta->stopage_type == 'Official') ? 'block' : 'none' ?>;">
                                      <label for="stoppageCat">Stoppage Category:</label>
                                      <select name="stoppageCatp" class="form-control" id="stoppageCat<?= $fetchDeta->id ?>">
                                          <option value=''>--SELECT Category--</option>
                                          <?php foreach ($catOptions as $id => $name): ?>
                                              <option value="<?= $id ?>" <?= ($id == $stoppageCat) ? 'selected' : '' ?>><?= $name ?></option>
                                          <?php endforeach; ?>
                                      </select>
                                  </div>

                                  <div class="col-lg-4 col-md-6 col-sm-12 form-group" id="stoppagePurContainer<?= $fetchDeta->id ?>" style="display: <?= ($fetchDeta->stopage_type == 'Official') ? 'block' : 'none' ?>;">
                                      <label for="stoppagePur">Purpose:</label>
                                      <select name="stoppagePurp" class="form-control" id="stoppagePur<?= $fetchDeta->id ?>">
                                          <option value=''>--SELECT Purpose--</option>
                                          <?php foreach ($purOptions as $id => $name): ?>
                                              <option value="<?= $id ?>" <?= ($id == $stoppagePur) ? 'selected' : '' ?>><?= $name ?></option>
                                          <?php endforeach; ?>
                                      </select>
                                  </div>

                               <div class="form-group col-md-3">
                                <label for="stoppagePurpose">Description:</label>
                                <?php if ($fetchDeta->stopage_type == 'Official') { ?>
                                    <input type="text" name="stoppagePurposep" class="form-control" value="<?php echo ($add != '') ? $add : ''; ?>" id="stoppagePurpose<?php echo $fetchDeta->id; ?>" required>
                                <?php } elseif($fetchDeta->stopage_type == 'Personal') { ?>
                                    <input type="text" name="stoppagePurposep" class="form-control" value="<?php echo $fetchDeta->stopage_purpose; ?>" id="stoppagePurpose<?php echo $fetchDeta->id; ?>" required>
                                <?php } ?>
                            </div>
                                <div class="form-group col-md-3">
                                  <label for="stoppageLat">Latitude:</label>
                                  <input type="text" class="form-control" name="stoppageLat" id="stoppageLat" value="<?= $fetchDeta->latitude ?>" readonly>
                              </div>
                              <div class="form-group col-md-3">
                                  <label for="stoppageLng">Longitude:</label>
                                  <input type="text" class="form-control" name="stoppageLng" id="stoppageLng" value="<?= $fetchDeta->longitude ?>" readonly>
                              </div>
                              <?php
                                // Fetch the image filename from the database
                                $ftch_att = mysqli_query($con, "SELECT stoppageAtt,upstoppage_id as alldprid FROM dpr_all_stoppage WHERE upstoppage_lat='{$fetchDeta->latitude}' AND upstoppage_lng='{$fetchDeta->longitude}'");
                                $getresult = mysqli_fetch_object($ftch_att);
                                $get_attch = $getresult->stoppageAtt;
                                $get_alldprid = $getresult->alldprid;

                                // Define the path to the image and filename
                                $image_path = '../site_user_pic/' . $get_attch;
                                $filename = basename($get_attch);
                                ?>
                               <div class="col-lg-6 col-md-6 col-sm-12">
                                    <label for="stoppageAtt">Attachment:</label>
                                    <div class="d-flex align-items-center">
                                        <div class="file-input-container" onclick="openImageModal(<?= $fetchDeta->id ?>)">
                                            <!-- Display the image if filename is available, otherwise show default image -->
                                            <img id="selectedImage<?= $fetchDeta->id ?>" src="<?= ($get_attch) ? $image_path : 'image.png' ?>" alt="Choose File" class="img-thumbnail">
                                            <span id="fileInputText<?= $fetchDeta->id ?>"><?= ($filename) ? $filename : 'No File Chosen' ?></span>
                                        </div>
                                    </div>
                                    <input type="hidden" name="stoppageAtt" id="stoppageAtt<?= $fetchDeta->id ?>" class="form-control" value="<?= $get_attch ?>" readonly required>
                                </div>

                              <div class="col-lg-6 col-md-2 col-sm-2 mt-2">
                                  <input type="hidden" name="year" id="year" value="<?php echo $year; ?>">
                                  <input type="hidden" class="form-control" name="unid" value="<?= $unid ?>" readonly>
                                  <input type="hidden" class="form-control" name="id" value="<?= $fetchDeta->id ?>" readonly>
                                  <input type="hidden" class="form-control" name="unallid" value="<?= $get_alldprid ?>" readonly>
                                  <input type="hidden" class="form-control" name="UserId" value="<?= $fetchDeta->user_id ?>" readonly>
                                  <button type="submit" name="UpdateUPStoppage" class="btn btn-success pull-right" value="<?= $fetchDeta->id ?>">Update</button>
                              </div>
                            </div>
                          </div>
                       <?php } ?>
                    </div>
                </div>
            </div>
              <!-- Modal for Image Selection -->
            <div id="imageModal<?= $fetchDeta->id ?>" class="modal fade" role="dialog">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Please Select an Image</h4>
                            <button type="button" class="close" data-dismiss="modal">X</button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <?php foreach ($images as $index => $image): ?>
                                  <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                                      <div class="image-container">
                                          <input type="hidden" class="form-control" name="imgid" value="<?= $imgid ?>" readonly>
                                          <img src="../site_user_pic/<?= htmlspecialchars($image) ?>" class="img-thumbnail" alt="Image" onclick="selectImage('../site_user_pic/<?= htmlspecialchars($image) ?>', '<?= htmlspecialchars($image) ?>', <?= $fetchDeta->id ?>)">
                                          <div class="image-overlay">
                                              <p class="address"><?= htmlspecialchars($addresses[$index]) ?></p>
                                              <p class="date-time"><?= htmlspecialchars($dates[$index]) ?> <?= htmlspecialchars($times[$index]) ?></p>
                                          </div>
                                      </div>
                                  </div>
                              <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-red" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
     </form>
    </td>
</tr>

                <script>
                  function setAction(action, id) {
                    $("#actionType" + id).val(action);
                }
                function openImageModal(id) {
                    $('#imageModal' + id).modal('show');
                }

                function selectImage(imageSrc, imageName, id) {
                    // Update the image preview and file name text
                    document.getElementById('selectedImage' + id).src = imageSrc;
                    document.getElementById('fileInputText' + id).textContent = imageName;
                    
                    // Store the file name in a hidden input
                    document.getElementById('stoppageAtt' + id).value = imageName;
                    
                    // Close the modal
                    $('#imageModal' + id).modal('hide');
                }

                    function toggleFields(id) {
                        var stoppageType = document.getElementById('stoppageType' + id).value;
                        var additionalFields = document.getElementById('additionalFields' + id);
                        var stoppageCat = document.getElementById('stoppageCat' + id);
                        var stoppagePur = document.getElementById('stoppagePur' + id);
                        var stoppagePurpose = document.getElementById('stoppagePurpose' + id);
                        var stoppageAtt = document.getElementById('stoppageAtt' + id);

                        if (stoppageType === 'Official') {
                            additionalFields.style.display = 'block';
                            stoppageCat.required = true;
                            stoppagePur.required = true;
                        } else {
                            additionalFields.style.display = 'none';
                            stoppageCat.required = false;
                            stoppagePur.required = false;
                        }

                        // Make all relevant fields required for both types
                        document.getElementById('stoppageName' + id).required = true;
                        document.getElementById('stoppageType' + id).required = true;
                        stoppagePurpose.required = true;
                        //stoppageAtt.required = true;
                    }

                    // function validateForm(id) {
                    //     var stoppageAtt = document.getElementById('stoppageAtt' + id).value;
                    //     if (stoppageAtt === "") {
                    //         alert("Attachment is required");
                    //         return false;
                    //     }
                    //     return true;
                    // }
                </script>
                 <script>
                function toggleFieldss(id) {
                    var stoppageTypes = document.getElementById('stoppageType' + id).value;
                    var stoppageCatContainer = document.getElementById('stoppageCatContainer' + id);
                    var stoppagePurContainer = document.getElementById('stoppagePurContainer' + id);

                    if (stoppageTypes === 'Official') {
                        stoppageCatContainer.style.display = 'block';
                        stoppagePurContainer.style.display = 'block';
                    } else {
                        stoppageCatContainer.style.display = 'none';
                        stoppagePurContainer.style.display = 'none';
                    }
                }

                // Call toggleFields on page load to set the initial visibility
                document.addEventListener('DOMContentLoaded', function() {
                    var id = <?= $fetchDeta->id ?>;
                    toggleFields(id);
                });
                </script>
                <script type="text/javascript">
                    $(document).ready(function() {
                        $("#myfrm<?= $fetchDeta->id ?>").submit(function(e) {
                            e.preventDefault();
                            var actionType = $("#actionType<?= $fetchDeta->id ?>").val(); // Get the action type
                           // alert(actionType);
                            $.ajax({
                                type: "POST",
                                url: "updt_stpge.php",
                                data: $(this).serialize() + '&actionType=' + actionType, // Include action type in the data
                                success: function(data) {
                                    $("#myModal<?= $fetchDeta->id ?>").modal('hide');
                                    $("body").removeClass('modal-open');
                                    $("#myfrm<?= $fetchDeta->id ?>")[0].reset();
                                    var mypldate = $("#mypldate").val();
                                    $.ajax({
                                        url: "daily_travel.php",
                                        data: {s_d: mypldate},
                                        type: 'POST',
                                        success: function(data) {
                                            var sd = $.trim(data);
                                            $("#vn2").html(sd);
                                        }
                                    });
                                }
                            });
                        });
                    });
                </script>
            <?php $i++; } } ?>
        </tbody>
    </table>
</div>

    <?php }

               $_SESSION['ChkGPS'] = $ChkGPS;
               $_SESSION['ChkInter'] = $ChkInter;
               $_SESSION['ChkStop'] = $ChkStop;

?>

  

    