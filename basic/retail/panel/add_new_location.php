<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php 
if(isset($_POST['update_route']))
{
  $id=mysqli_real_escape_string($con,$_GET['id']);
  $state=mysqli_real_escape_string($con,$_POST['state']);
  $distance=mysqli_real_escape_string($con,$_POST['distance']);
  $location=mysqli_real_escape_string($con,$_POST['location']);


  $query=mysqli_query($con,"UPDATE  rtl_route SET state='$state',distance='$distance', location='$location' WHERE id='$id'");
  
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

  $msg="Location Details Updated Successfully";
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
       
        <title><?php if(isset($_GET['id'])) { echo "Update New Location Details "; } ?> : Suryam Group</title>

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
<!--
  //Clock-->

<script>
  $(document).ready(function() { 
    startclock ();
  })
</script>


<!-- <script>
  $(document).ready(function(){
    $(".sush").hide();

$("#show_more").click(function(){
    $(".sush").show();

    var locations = 1;
    var loc = locations + +$(".location").val();
    $(".location").val(loc);
  }) 
})

</script> -->

<!-- <script>
   $(document).ready(function(){ 
  for (var counter = 1; counter < 5; counter++)
    {
        $("#show_more").click(function()
        {
         var tobe_added =1;
         var loc = tobe_added + +$(".location").val();;
         $(".location").val(loc);
    });
    }
  });
</script>   -->

<!--          -------------------        subtract button  ------------   --->

<!-- <script>
 
  function subst() {
    var b = $(".location").val();
        b--;
        $(".location").val(b);
    }
</script>   -->
        


<script type="text/javascript">
  
$(document).ready(function(){
 $("#retail_appvl").click(function(){

var state = $("#state").val();
var distance = $("#distance").val();
var location= $("#location").val();
var cal_dis=$("#calc_dist").val();
//var total_dis=$("#t_dis").val();
    

    if( state ==''){
            $('#state').css("border","2px solid #ec1313");
            alert("Select State.");
            $('#state').focus();
            return false;
            }
      
    else if( distance ==''){
           $('#state').css("border","1px solid #D3D3D3");

            $('#distance').css("border","2px solid #ec1313");
            alert("Enter Distance.");
            $('#distance').focus();
            return false;
            } 


    else if( location ==''){
           $('#state,#distance').css("border","1px solid #D3D3D3");

            $('#location').css("border","2px solid #ec1313");
            alert("Enter Location.");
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

 });

});
</script>
 <script type="text/javascript">

$(document).ready(function() {

   var max         = 5; 
    var wrap        = $(".sush"); 
    var add         = $(".add_field_button"); 
    var x = 1;
    var y = 200;

  $(add).click(function(e)
  { 

        e.preventDefault();


      if(x < max){ 

            x++; 
            y++; 


           $(wrap).append('<div class="col-lg-12" id="dd"><div class="col-lg-4"><div class="form-group"><label for="loc_available">Locations Available</label><input type="text" name="loc[]" id="loc" placeholder="Location" value="" class="form-control" autocomplete="off" required></div></div><div class="col-lg-4"><div class="form-group"><label for="distance">Distance</label><input type="text" name="dis[]" id="" placeholder="Distance" class="form-control dis" value="" autocomplete="off" required></div></div><div class="col-lg-3"><div class="form-group"><label for="sl">Order No</label><input type="text" name="order_no[]" id="order_no'+y+'" placeholder="Order No" value="" class="form-control order_no" autocomplete="off" required></div></div><button type="button"  class="btn btn-danger btn-xs remove">X</button></div>'); 

               var locations = 1;
    var loc = locations + +$(".location").val();
    $(".location").val(loc);

        }
        else 
        {

          alert("max no reached.");
        }
    });


    $(wrap).on("click",".remove",function(e){

      e.preventDefault();
      $(this).parent('#dd').remove(); x--;
      var b = $(".location").val();
        b--;
        $(".location").val(b);
    });

});

    $(document).on("keyup",".order_no",function()
    {
        var c = $(this).val();
        //alert('c= '+c);
        var cid = $(this).attr('id');
        //alert('cid= '+cid);

        $( ".order_no" ).each(function() {
            var a = $(this).val();
            //alert('a = '+a);
            var aid = $(this).attr('id');
            //alert('aid = '+aid);
         if(c <= a && aid!=cid)
         {

          $(this).val( +a+1 );
        
        }
    });
   

   // alert(a);
//}


   });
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update New Location Details :"; } ?></h4>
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
                   <div class="col-lg-6">
                          <div class="form-group">
                               <label for="distance">Distance</label>
                                   <input type="text" placeholder="distance" name="distance" class="form-control" id="distance" value="<?php if(isset($_GET['id'])){ echo $result->distance;} ?>" autocomplete="off">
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
                    

        </div>

        <div class="col-lg-12">
                    
                   <div class="col-lg-6">  
                                    <div class="form-group">
                                        <label for="location">No Of Locations</label>
                                        <input type="text" placeholder="location" name="location" class="form-control location" id="location" value="<?php if(isset($_GET['id'])){ echo $result->location;} ?>" <?php if(isset($_GET['id'])){ echo 'readonly';} ?> autocomplete="off" required >

                                    </div>

                  </div>
                        
        </div>
               
   <!--     another form ----->

<div class="col-lg-12"> <!-- for update purpose -->
                           <?php 

                                if(isset($_GET['id'])){

                                    $new = mysqli_query($con, "SELECT y.* FROM `rtl_route` x,`rtl_mid_loc` y WHERE x.id='$id' AND y.unique_id=x.unique_id AND x.status='1' ORDER BY y.order_no");
                                    $cnt = mysqli_num_rows($new);
                                    
                            $i = 1;
                                      while($req = mysqli_fetch_object($new)){

                                      ?>


                                      <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id;?>">
                             

                            <div class="col-lg-4">  
                                    <div class="form-group">
                                     <label for="loc_available">Locations Available</label>
                                     <input type="text" name="loc[]" id="loc<?php echo $i;?>" placeholder="Location" value="<?php if(isset($_GET['id'])){ echo $req->loc;} ?>" class="form-control" autocomplete="off" required readonly>
                                                    
                                    </div>
                            </div> 
                                  
                            <div class="col-lg-4">  
                                    <div class="form-group">
                                     <label for="distance">Distance</label>
                                    <input type="text" name="dis[]" id="dis<?php echo $i;?>" placeholder="Distance" class="form-control dis" value="<?php if(isset($_GET['id'])){ echo $req->dis;} ?>" autocomplete="off" required>
                                  </div>

                            </div>
                            <div class="col-lg-3">  
                                    <div class="form-group">
                                      <label for="sl">Order No</label>
                                      <input type="text" name="order_no[]" id="order_no<?php echo $i; ?>" placeholder="Order No" value="<?php if(isset($_GET['id'])){ echo $req->order_no;} ?>" class="form-control order_no" autocomplete="off" required readonly>
              
                                </div>
                         </div>
                         
                                  
                 <?php $i++; }  }?>

    </div>


<div class="col-lg-12">
                            <div class="form-group" style="float:right">
                               <button id="show_more" class="add_field_button btn btn-primary btn-xs">+</button>
                            </div>
</div> 


<!--   APPEND----------------------------------->    
<div class="sush">

      
</div>
<!-- End of APPEND             ----------------------------------------            -->


     <script>
  $(document).on("keyup", "input[type='text']", function() { //input type added due to multiple field key up......

          var dist = 0;
      
  
          $(".dis").each(function(){

              dist = dist + +$(this).val();

          });
         

          $(".calc_dist").val(dist);
 
        

      });

</script>
        
   <div class="col-lg-12">
    <div class="col-lg-6">
                          <div class="form-group">
                               <label for="t_dis">Total Diatance</label>
                                   <!-- <input type="text" name="t_dis" class="form-control" id="t_dis" autocomplete="off" value="<?php if(isset($_GET['id'])){ echo $result->distance;} ?>" readonly> -->
                                      <input type="text" name="calc_dist" id="calc_dist" placeholder="distance" class="form-control calc_dist" value="<?php if(isset($_GET['id'])){ echo $result->distance;} ?>" autocomplete="off">
            </div>
           </div>
   </div>

            </fieldset>
        
        <div class="col-lg-12" >
           <input type="submit" name="<?php if(isset($_GET['id'])){echo 'update_route';} ?>" id="retail_appvl" value="<?php if(isset($_GET['id'])) { echo 'UPDATE'; } ?>" class="btn btn-success mr-2" style="float:right;">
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
