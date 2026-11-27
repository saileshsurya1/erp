<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php include_once "../../erp_reports/all_activity/function.php"; ?>
<?php if(isset($_GET['p_id']) && isset($_GET['sub_id']))
   {
    $session_id = $_SESSION['ERP_SESS_ID']; //- session id 
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $p_id = $_GET['p_id'];
    $s_id = $_GET['sub_id'];
       if(isset($_POST['unitsbmt']))
       {
        $p_id = $p_id;
        $s_id = $s_id;
        $organisation=$_POST['organisationid'];
        $sid = $_POST['sid'];
        $empid = $_SESSION['ERP_SESS_ID'];
        $start_date = $_POST['stdate'];
        $total =count($_POST['d_id']);
          for($i=0 ; $i<$total ; $i++)
          {
              $did = $_POST['d_id'][$i];
              $bid = $_POST['b_id'][$i];
              $gid = $_POST['g_id'][$i];
              $vid = $_POST['v_id'][$i];
              $habitat =mysqli_escape_string($con, $_POST['habitatname'][$i]);
              $qty = mysqli_escape_string($con, $_POST['qty'][$i]);
              $update_date = date('Y-m-d');
              $add = mysqli_query($con,"INSERT INTO `main_prj_add` (`organisation`,`project_id`,`subprj_id`,`sid`, `did`, `bid`,`gid`,`vid`,`raise_unit`,`habitatname`,`qty`,`start_date`,`status`,`present_date`,`create_by`) VALUES ('$organisation','$p_id', '$s_id','$sid','$did','$bid','$gid','$vid','$qty','$habitat','$qty','$start_date','1','$update_date','$empid')");
              $last_id = mysqli_insert_id($con);
          }
          $module ="Maintenance";
          $sub_module = "CMC Project"; 
          $sts_dtls = "Raised"; // put action status details
          $module_dtls = "maintenance/cmc_panel/main_cmc_details.php?p_id=" . $p_id . "&sub_id=" . $s_id;
          storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
              if($add){
                 $msg="CMC added";
                 echo "<script>window.location.href = 'addumit.php?msg=$msg&p_id=$p_id&sub_id=$s_id';</script>";
                   }
              else {
                 $msgel="Denied CMC...retry again";
                   }
             $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
             $efq=mysqli_fetch_object($eq);
             $prj_name=$efq->pname;
             $frstapprvr =615;
             $status_type = "Added";
             $notmsg = "New Habitat ". $habitat . " ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME']." for ". $prj_name  ;
             sendWfnotification($con,$notmsg,$last_id,"CMC Add Unit",$habitat ,"",$frstapprvr,"maintenance/cmc_panel/main_prj.php",$empid);
       }
        ?>
    <!DOCTYPE html>
    <html lang="en">
        <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>CMC add unit : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="../../images/favicon.png" />
        <!-- Calendar -->
        <!-- <script type="text/javascript" src="../../calendar/datepicker.js"></script>
        <link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/> -->
        <!-- //Calendar -->
        <!-- Used For Auto Typing Search -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
        <!-- // Used For Auto Typing Search-->    
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <!-- DATETIMEPICKER CDNs -->
         <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
         <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <script type="text/javascript">
        $(document).ready(function(){
          $("#sid").change(function(){
            var state = $("#sid").val();
            if(state != '')
            {
               $.ajax({
                        url:"district.php",
                        data:{s_id:state,ide:1},
                        type:'POST',
                        success:function(data) {
                        var sd = $.trim(data);
                        $("#dist").html(sd);
                }
              });
             }
          });
      $("#dist").change(function(){
            var dist = $("#d_id1").val();
            if(dist != '')
            {
               $.ajax({
                        url:"block.php",
                        data:{b_id:dist,ide:1},
                        type:'POST',
                        success:function(data) {
                        var sd = $.trim(data);
                        $("#block").html(sd);
                 }
               });
             }
          });
      $("#block").change(function(){
            var block = $("#b_id1").val();
            if(block != '')
            {
               $.ajax({
                        url:"grampanchayat.php",
                        data:{g_id:block,ide:1},
                        type:'POST',
                        success:function(data) {
                        var sd = $.trim(data);
                        $("#gp").html(sd);
                 }
              });
             }
          });
      $("#gp").change(function(){
            var gp = $("#g_id1").val();
            if(gp != '')
            {
               $.ajax({
                        url:"village.php",
                        data:{v_id:gp,ide:1},
                        type:'POST',
                        success:function(data) {
                        var sd = $.trim(data);
                        $("#village").html(sd);
                 }
               });
             }      
          });
        });
      </script>
      <script type="text/javascript">
      $(document).ready(function() {
          var max_fields1      = 200; //Maximum input boxes allowed
          var wrapper1         = $(".append_feild"); //Fields wrapper
          var add_button1      = $(".add_append_button"); //Add button ID
         var y = 10;
          var x = 1; //initlal text box count
          $(add_button1).click(function(e){ //on add input button click
              e.preventDefault();
              if(x < max_fields1){ //max input box allowed
                  x++; //text box increment
                 var item = x;
                 $(wrapper1).append('<tr id="append"><td ><div class="form-group" id="dist'+y+'" ><select name="did" class="form-control" id="did'+y+'" required><option value="">--Select State First--</option> </select></div></td><td> <div class="form-group" id="block'+y+'"> <select name="bid[]" id="bid" class="form-control"> <option value="">--Select District First--</option></select></div></td><td><div class="form-group" id="gp'+y+'"><select name="gid[]" id="gid" class="form-control" ><option value="">--Select Block First--</option></select></div></td><td><div class="form-group" id="village'+y+'"><select name="vid[]" id="vid" class="form-control"><option value="">--Select Grama Panchayat First--</option></select></div></td><td><div class="form-group"><input type="text" class="form-control" name="habitatname[]" id="habitatname" autocomplete="off"  required> </div></td><td ><div class="form-group"  required><input type="text" class="form-control" name="qty[]" id="qty" autocomplete="off"></div></td><td></td> <td><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></td></tr>'); //add input box
          } 
          $('#add_append_button').on('click',function() {
            var z = y-1;
            var state_id = $("#sid").val(); 
              if(state_id != "") {
                $.ajax({
                        url:"district.php",
                        data:{s_id:state_id,ide:z},
                        type:'POST',
                        success:function(data) {
                        var sd = $.trim(data);
                        $("#dist"+z).html(sd);
                    }  
                  });
                 }
               });
           $('#add_append_button').on('click',function() {
            var z = y-1;
            $("#dist"+z).change(function() { 
              var district_id = $("#d_id"+z).val();
              if(district_id != "") {
                $.ajax({
                  url:"block.php",
                        data:{b_id:district_id,ide:z},
                        type:'POST',
                        success:function(data) {
                        var sd = $.trim(data);
                        $("#block"+z).html(sd);
                  }
                });
              }
            });
          });
      $('#add_append_button').on('click',function() {
            var z = y-1;
            $("#block"+z).change(function() { 
              var block_id = $("#b_id"+z).val();
              if(block_id != "") {
                $.ajax({
                        url:"grampanchayat.php",
                        data:{g_id:block_id,ide:z},
                        type:'POST',
                        success:function(data) {
                        var sd = $.trim(data);
                        $("#gp"+z).html(sd);
                  }
                });
              }
            });
          });
      $('#add_append_button').on('click',function() {
            var z = y-1;
            $("#gp"+z).change(function() { 
              var gp_id = $("#g_id"+z).val();
              if(gp_id != "") {
                $.ajax({
                        url:"village.php",
                        data:{v_id:gp_id,ide:z},
                        type:'POST',
                        success:function(data) {
                        var sd = $.trim(data);
                        $("#village"+z).html(sd);
                   }
                });
              }
            });
          });
          y++;
        });
          $(wrapper1).on("click",".remove_field", function(e){ //user click on remove text
              e.preventDefault(); 
          $(this).closest('#append').remove(); x--;
          })
      });
      </script>
      <script>
      $(document).ready(function() { 
        startclock ();
      })
      </script>
      <script type="text/javascript">
        $(document).ready(function() { 

        $('#stdate').datetimepicker({

              format:'YYYY-MM-DD',

              widgetPositioning:{
                  horizontal: 'auto',
                  vertical: 'bottom'

              }
          });
      });
      </script>
      <style>
       #fetch_id{
         width: 20%;
           }
     </style>
  </head>
    <body>
        <div id="wrapper">
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
         <?php require_once('../../header.php'); // include Header Portion ?>
         <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>
      <div id="page-wrapper">
         <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header">Add Unit</h4>
                <span><button onClick='javascript:location.href="main_cmc_details.php?p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id;?>"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
                </span>
                  <?php if(isset($_GET['msg'])) { 
                   $msg = $_GET['msg'];
                  echo "<i style=color:#33D15B;>".$msg."</i>";
                   } ?>
                   <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
            </div>
          </div>
          <div class="row">
           <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                    <div class="col-lg-12">
                      <div class="col-lg-3">        
                       <div class="form-group"> 
                         <label for="sname">Organization Name</label>
                          <select name="organisationid" class="form-control organisation" id="organisationid" > 
                             <option value="">--Select Organization--</option>
                            <?php
                              $organisationqry = "SELECT * FROM `prj_organisation` where `status`='1' ORDER BY `organisation` ASC"; 
                              $fetorganisationqry=mysqli_query($con,$organisationqry); 
                              while ($getorganisation = mysqli_fetch_object($fetorganisationqry))
                                { 
                                  echo '<option value="'. $getorganisation->id . '">' . $getorganisation->organisation .'</option>';
                                }
                            ?>
                          </select>
                          <script type="text/javascript">
                              $(document).ready(function () {
                                  $('#organisation').selectize({
                                      sortField: 'text'
                                  });
                              });
                         </script>
                        </div>
                      </div>
                      <div class="col-lg-3">        
                        <div class="form-group"> 
                          <label for="sname">State Name</label>
                            <select name="sid" class="form-control state" id="sid" > 
                              <option value="">--Select State--</option>
                              <?php
                                 $prjqry = "SELECT * FROM `prj_state` where `status`='1' ORDER BY `sname` ASC"; 
                                 $fetprjqry=mysqli_query($con,$prjqry); 
                                  while ($getprj = mysqli_fetch_object($fetprjqry))
                                      { 
                                    echo '<option value="'. $getprj->id . '">' . $getprj->sname .'</option>';
                                      }
                              ?>
                            </select>
                            <script type="text/javascript">
                            $(document).ready(function () {
                                $('#sid').selectize({
                                    sortField: 'text'
                                });
                            });
                          </script>
                        </div>
                      </div>
                      <div class="col-lg-3">        
                        <div class="form-group"> 
                          <label for="stdate">Start Date</label>
                            <input type="text" name="stdate" id="stdate" class="form-control" required>
                        </div>
                     </div>
                   </div>
                 <div>
                <table class="table table-striped append_feild">
                    <thead> 
                          <tr> 
                               <th>District</th>
                                <th>Block</th>
                                <th>Grama Panchayat</th>
                                <th>Village</th>
                                <th>Habitat</th>
                                <th>QTY</th>
                                <th id="add_append_button"><button class="btn btn-primary btn-xs add_append_button">+</button></th>
                          </tr> 
                    </thead>
                    <tbody>
                      <tr id="append">
                        <td  id="fetch_id">
                          <div class="form-group" id="dist" >  
                           <select name="did" class="form-control" id="did" >              
                            <option value="">--Select State First--</option>   
                           </select>
                          </div>
                        </td>
                        <td id="fetch_id"> 
                          <div class="form-group" id="block">
                           <select name="bid[]" id="bid" class="form-control" >
                            <option value="">--Select District First--</option>
                           </select>
                          </div>
                        </td>
                        <td id = "fetch_id" > 
                          <div class="form-group" id="gp">
                           <select name="gid[]" id="gid" class="form-control" >
                            <option value="">--Select Block First--</option>
                           </select>
                          </div>
                        </td>
                        <td id = "fetch_id"> 
                          <div class="form-group" id="village">
                           <select name="vid[]" id="vid" class="form-control" >
                            <option value="">--Select Grama Panchayat First--</option>                      
                           </select>
                          </div>
                        </td>
                       <td>
                          <div class="form-group">
                             <input type="text" class="form-control" name="habitatname[]" id="habitatname" autocomplete='off'>
                          </div>
                       </td>
                       <td>
                          <div class="form-group">
                               <input type="text" class="form-control" name="qty[]" id="qty" autocomplete="off">
                          </div>
                       </td>
                       <td></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            <div class="col-lg-12">
                <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;" >    
            </div>
          </form>
      </div>
    </div>
<?php require_once('../../footer.php'); ?>
  </div>
    <script src="../../js/metisMenu.min.js"></script>
    <script src="../../js/startmin.js"></script>
</body>
            <script>
            // Form Validation
            $(document).ready(function(){
                
            $("#unitsbmt").click(function(){
            var state = $("#sid").val(); 

            var district = $("#d_id1").val();
            var block = $("#b_id1").val();
            var gp = $("#g_id1").val();
            var village = $("#v_id1").val();
            var habitat = $("#habitatname").val();
            var qty = $("#qty").val();
            if(state == 0)
            {
            $('.state').css("border","2px solid #ec1313");
            alert("Please provide state");
            $('#sid').focus();
            return false;
            }
            if( district == 0){
              $('.state').css("border","1px solid #D3D3D3");
            $('.district').css("border","2px solid #ec1313");
            alert("Please provide distict");
            $('#d_id1').focus();
            return false;
            }
            if( block == 0){
              $('.state,.district').css("border","1px solid #D3D3D3");
            $('.block').css("border","2px solid #ec1313");
            alert("Please provide block");
            $('#b_id1').focus();
            return false;
            }
            if( gp == 0){
              $('.state,.district,.block').css("border","1px solid #D3D3D3");
            $('.gram').css("border","2px solid #ec1313");
            alert("Please provide grampanchayat");
            $('#g_id1').focus();
            return false;
            }
            if( village == 0){
              $('.state,.district,.block,.gram').css("border","1px solid #D3D3D3");

            $('.village').css("border","2px solid #ec1313");
            alert("Please provide village");
            $('#v_id1').focus();
            return false;
            }

            if( habitat == 0){
            $('.state,.district,.block,.gram,.village').css("border","1px solid #D3D3D3");
            $('#habitatname').css("border","2px solid #ec1313");
            alert("Please provide habitat");
            $('#habitatname').focus();
            return false;
            }
            if( qty == 0){
            $('.state,.district,.block,.gram,.village').css("border","1px solid #D3D3D3");
            $('#habitatname').css("border","1px solid #D3D3D3");
            $('#qty').css("border","2px solid #ec1313");
            alert("Please provide quantity");
            $('#qty').focus();
            return false;
            }

            else {
                return true;
            }

            });
            });
            </script>
        </html>

        <?php
      }
      ?>
