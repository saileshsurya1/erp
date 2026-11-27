
<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php 
if(isset($_POST['add_route']))
{
  $state=mysqli_real_escape_string($con,$_POST['state']);
  $fr_om=mysqli_real_escape_string($con,$_POST['fr_om']);
  $to_to=mysqli_real_escape_string($con,$_POST['to']);
  $distance=mysqli_real_escape_string($con,$_POST['distance']);
  $location=mysqli_real_escape_string($con,$_POST['location']);
  $create_on=date('Y-m-d H:i:s');
  $unique_id = date('Ymdhis');


  $query=mysqli_query($con,"INSERT INTO rtl_route(state,fr_om, to_to, distance, location, created_on,unique_id,status) values ('$state','$fr_om','$to_to','$distance','$location','$create_on','$unique_id','1')");


  if($query){
  
  $cnd = count($_POST['order_no']);
   for($i=0; $i<$cnd; $i++)
   {
     $order_no = $_POST['order_no'][$i];
    $loc = mysqli_real_escape_string($con,$_POST['loc'][$i]);
    $dis = mysqli_real_escape_string($con,$_POST['dis'][$i]);
    


    $query1 = mysqli_query($con, "INSERT INTO rtl_mid_loc(order_no,loc,dis,unique_id,status) VALUES('$order_no','$loc','$dis','$unique_id','1')");
   }

 }

 if($query){

  $msg=" New route Added Successfully";
 }
  else
  {
    $msg="Route not inserted :".mysqli_error($con);
  }
}

?>
<?php 
if(isset($_POST['update_route']))
{
  $id=mysqli_real_escape_string($con,$_GET['id']);
  $state=mysqli_real_escape_string($con,$_POST['state']);
  $fr_om=mysqli_real_escape_string($con,$_POST['fr_om']);
  $to_to=mysqli_real_escape_string($con,$_POST['to']);
  $distance=mysqli_real_escape_string($con,$_POST['distance']);
  $location=mysqli_real_escape_string($con,$_POST['location']);
  


  $query=mysqli_query($con,"UPDATE  rtl_route SET state='$state',fr_om='$fr_om', to_to='$to_to', distance='$distance', location='$location' WHERE id='$id'");


  
if($query){


  $delete1 = mysqli_query($con , "DELETE from `rtl_mid_loc` where `unique_id`='$_POST[unique_id]'");


 $cnd = count($_POST['order_no']);
   for($i=0; $i<$cnd; $i++){

    $unique_id = $_POST['unique_id'];


     $order_no = $_POST['order_no'][$i];
    $loc = mysqli_real_escape_string($con,$_POST['loc'][$i]);
    $dis = mysqli_real_escape_string($con,$_POST['dis'][$i]);
    


    $query1 = mysqli_query($con, "INSERT INTO rtl_mid_loc(order_no,loc,dis,unique_id,status) VALUES('$order_no','$loc','$dis','$unique_id','1')");
   }

  $msg="Route Details Updated Successfully";
}


}

  ?>

 <?php 
 if(isset($_GET['id'])){ 

    $id=$_GET['id'];

    $ftqry = mysqli_query($con, "SELECT x.*,y.sname from rtl_route x,prj_state y where y.id=x.state and x.id ='$id'");
    $result =mysqli_fetch_object($ftqry);



                          
}

 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Retail Details "; } else { echo "Retail Approval " ;} ?> : Suryam Group</title>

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
    
    <link rel="shortcut icon" href="images/favicon.png" />
<!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
           <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
          <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
  $(document).ready(function() { 
    startclock ();
  })
</script>
<script type="text/javascript">
  
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
</script>


<script> // binding
    $(document).ready(function() {
      $("#location").keyup(function() { 

        var final = $(this).val();
        
       // alert(final);
       var frm = $("#fr_om").val();
       var dest =$("#to").val();
        if(final != "") {
          $.ajax({
            url:"get_location.php",
            data:{x:final,from:frm,to:dest},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#location_details").html(resp);
            }
          });
        } else {
          $("#location_details").html('');
        }
      });
    });
</script>

<script type="text/javascript">
  
$(document).ready(function(){
 $("#retail_appvl").click(function(){

var state = $("#state").val();
var fr_om = $("#fr_om").val();
var titleExp = /^[a-zA-Z\s]*$/;

var to = $("#to").val();
var distance = $("#distance").val();
var comparedis=/^[0-9]{1,10}$/g;

var location= $("#location").val();
var compare=/^[2-9]{1,10}$/g;

var cal_dis=$("#calc_dist").val();
    

    if( state ==''){
            $('#state').css("border","2px solid #ec1313");
            alert("Select State.");
            $('#state').focus();
            return false;
            }
    else if( fr_om ==''){
           $('#state').css("border","1px solid #D3D3D3");

            $('#fr_om').css("border","2px solid #ec1313");
            alert("Enter Source.");
            $('#fr_om').focus();
            return false;
            }
    else if( !titleExp.test(fr_om)){
           $('#state').css("border","1px solid #D3D3D3");

            $('#fr_om').css("border","2px solid #ec1313");
            alert("Enter only alphabets.");
            $('#fr_om').focus();
            return false;
            }
    else if( to ==''){
           $('#state,#fr_om').css("border","1px solid #D3D3D3");

            $('#to').css("border","2px solid #ec1313");
            alert("Enter Destination.");
            $('#to').focus();
            return false;
            }  
    else if(!titleExp.test(to)){
           $('#state,#fr_om').css("border","1px solid #D3D3D3");

            $('#to').css("border","2px solid #ec1313");
            alert("Enter only alphabets.");
            $('#to').focus();
            return false;
            }    
    else if( distance ==''){
           $('#state,#fr_om,#to').css("border","1px solid #D3D3D3");

            $('#distance').css("border","2px solid #ec1313");
            alert("Enter Distance.");
            $('#distance').focus();
            return false;
            }
     else if( !comparedis.test(distance)){
           $('#state,#fr_om,#to').css("border","1px solid #D3D3D3");

            $('#distance').css("border","2px solid #ec1313");
            alert("Enter Distance.");
            $('#distance').focus();
            return false;
            }
 

    else if( location ==''){
           $('#state,#fr_om,#to,#distance').css("border","1px solid #D3D3D3");

            $('#location').css("border","2px solid #ec1313");
            alert("Enter Location.");
            $('#location').focus();
            return false;
            } 
     else if( !compare.test(location)){
           $('#state,#fr_om,#to,#distance').css("border","1px solid #D3D3D3");

            $('#location').css("border","2px solid #ec1313");
            alert("Enter Location in numbers starting from 2.");
            $('#location').focus();
            return false;
            } 

    else if (cal_dis!=distance) {
        alert("Your Calculated distance and the total distance doesn't match with each other");
        return false;
    }
    else{

        return true;
    }            

 })

})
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
        <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Retail Details :"; } else { echo "Retail Details :" ;} ?></h4>
            <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
        
        <span style="float:right;">
          <button onClick='javascript:location.href="mng_route_dtls.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        </span>

        <?php 
          if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
        ?>
      <form name="form" method="post" class="forms-sample">
        <fieldset> 
          <legend><h5><b>Details:</b></h5></legend>

        <div class="col-lg-12">
                   <div class="col-lg-6">
                          <div class="form-group">
                               <label for="state">Select State </label>
                                   <select name="state" class="form-control" id="state"   >


                        <?php if(isset($_GET['id']))  {


                                             echo '<option value="'. $result->state .'">'. $result->sname.'</option> ';

                                            }?>

                                          <option value="">--Select--</option>

                                          <?php
                                                $empqry = "SELECT * FROM prj_state WHERE status='1' ";
                                                $reemp= mysqli_query($con, $empqry);
                                                while ($emp = mysqli_fetch_object($reemp))
                                                {
                                                    echo '<option value="'. $emp->id .'">'. $emp->sname .'</option> ';
                                                }
                                             ?>
                                    </select>
                            </div>
                   </div>
                    

        </div>
        <div class="col-lg-12">
                 <div class="col-lg-6">
                          <div class="form-group">
                               <label for="fr_om">From </label>
                                   <input type="text" placeholder="Enter source" name="fr_om" class="form-control"  id="fr_om" value="<?php if(isset($_GET['id'])){ echo $result->fr_om ; } ?>"  autocomplete="off">
                            </div>
                   </div>
                    <div class="col-lg-6">
                          <div class="form-group">
                               <label for="to">To </label>
                                  <input type="text" placeholder="Enter destination" name="to" class="form-control" id="to" value="<?php if(isset($_GET['id'])){ echo $result->to_to;} ?>" autocomplete="off">
                      </div>
                    </div>

        </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">
                          <div class="form-group">
                               <label for="distance">Distance</label>
                                   <input type="text" placeholder="Distance" name="distance" class="form-control" id="distance" value="<?php if(isset($_GET['id'])){ echo $result->distance;} ?>" autocomplete="off">
<!--<script>
$(document).ready(function(){
  $("#distance").keyup(function(){
    var dist = $(this).val();
    $("#t_dis").val(dist);

  })
})
</script> -->

                            </div>
                   </div>
                   

                   <div class="col-lg-6">  
                                    <div class="form-group">
                                        <label for="location">No Of Locations</label>
                                        <input type="text" placeholder="No Of Locations" name="location" class="form-control" id="location" value="<?php if(isset($_GET['id'])){ echo $result->location;} ?>" <?php if(isset($_GET['id'])){ echo 'readonly';} ?> autocomplete="off" required>

                                    </div>

                                </div>

        </div>
        <script>
          $(document).ready(function()
          {
            $("#location").attr('readonly',true);
            $("#fr_om").keyup(function(){

              $("#to").keyup(function(){
              var from=$("#fr_om").val();
              var to=$("#to").val();
             if(from!='' && to!='')
             {
                 $("#location").attr('readonly',false);
             }
             else{
              $("#location").attr('readonly',true);
             }
              });
           });

          });
        </script>
               

<div class="col-lg-12" id="location_details"> <!--for binding purpose-->
        
</div>
<div class="col-lg-12" > <!-- for update purpose -->
                           <?php 

                                if(isset($_GET['id'])){

                                    $new = mysqli_query($con, "SELECT y.* FROM `rtl_route` x,`rtl_mid_loc` y WHERE x.id='$id' AND y.unique_id=x.unique_id AND x.status='1' ORDER BY y.order_no ");
                                    $cnt = mysqli_num_rows($new);
                                    

                                      while($req = mysqli_fetch_object($new)){

                                      ?>

                                      <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id;?>">
                             <div class="col-lg-4">  
                                    <div class="form-group">
                                      <label for="sl">SL NO</label>
              <input type="text" name="" id="" placeholder="Serial No" value="Location <?php if(isset($_GET['id'])){ echo $req->order_no;} ?>" class="form-control" autocomplete="off" readonly>

                                           </div>
                                  </div>

                                   <input type="hidden" name="order_no[]" id="order_no" placeholder="Serial No" value="<?php if(isset($_GET['id'])){ echo $req->order_no;} ?>" class="form-control" autocomplete="off" readonly>

                                  <div class="col-lg-4">  
                                    <div class="form-group">
                                     <label for="loc_available">Locations Available</label>
                                     <input type="text" name="loc[]" id="loc<?php echo $i;?>" placeholder="Location Name" value="<?php if(isset($_GET['id'])){ echo $req->loc;} ?>" class="form-control" autocomplete="off" required>
                                                    
                                    </div>
                                </div> 
                                  
                         <div class="col-lg-4">  
                                    <div class="form-group">
                                     <label for="distance">Distance</label>
                                    <input type="text" name="dis[]" id="dis<?php echo $i;?>" placeholder="Distance" class="form-control dis" value="<?php if(isset($_GET['id'])){ echo $req->dis;} ?>" autocomplete="off" required>
                                  </div>

                            </div>


        <?php }  }?>
 <script>
  $(document).on("keyup", "input[type='text']", function() { 

          var dist = 0;
      
        $(".dis").each(function(){

              dist = dist + +$(this).val();

          });
         

          $(".calc_dist").val(dist);
 
       });

</script>
         </div>
   <div class="col-lg-12">
    <div class="col-lg-6">
                          <div class="form-group">
                               <label for="t_dis">Total Diatance</label>
                                  <!--  <input type="text" name="t_dis" class="form-control" id="t_dis" autocomplete="off" value="<?php if(isset($_GET['id'])){ echo $result->distance;} ?>" readonly> -->
                            <input type="text" name="calc_dist" id="calc_dist" placeholder="Distance" class="form-control calc_dist" value="<?php if(isset($_GET['id'])){ echo $result->distance;} ?>" autocomplete="off" readonly>
            </div>
           </div>
   </div>

            </fieldset>
        
        <div class="col-lg-12" >
           <input type="submit" name="<?php if(isset($_GET['id'])){echo "update_route";} else{echo "add_route";}?>" id="retail_appvl" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
        </div> 
                        
      </form>
        <p style="padding-top:20px;">&nbsp;</p>
              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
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
