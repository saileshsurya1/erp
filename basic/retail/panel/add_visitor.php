
<?php require_once('../../config.php'); ?>


<?php 
session_start();
if(isset($_POST['add_visitor']))
{
  $date_time =  date("Y-m-d H:i:s", strtotime($_POST['need_date']));
 $visitor_id = $_SESSION['ERP_SESS_ID'];
  $retailer=mysqli_real_escape_string($con,$_POST['retailer']);
  $route=mysqli_real_escape_string($con,$_POST['route']);
  $loc=mysqli_real_escape_string($con,$_POST['loc']);
  $points_discussed=mysqli_real_escape_string($con,$_POST['points_discussed']);
  $demands=mysqli_real_escape_string($con,$_POST['demands']);
  $create_on=date('Y-m-d H:i:s');

  $query= mysqli_query($con,"INSERT into rtl_add_visitor(visitor_date, visitor_id,retailer, route, loc,points_discussed, demands, created_on, status) value ('$date_time','$visitor_id','$retailer','$route','$loc','$points_discussed','$demands','$create_on','1')");
  if($query)
  {
    $msg= "Data entered successfully";
  }


}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Visitor Details "; } else { echo "New Visitor  " ;} ?> : Suryam Group</title>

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

<!--<script src="../../js/bootstrap.min.js"></script> -->

        <!-- DATETIMEPICKER CDNs -->
  <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
    
    <link rel="shortcut icon" href="images/favicon.png" />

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


<script type="text/javascript">
  
$(document).ready(function(){
 $("#visitor_add").click(function(){

var need_date = $("#need_date").val();
var retailer = $("#retailer").val();
var route = $("#route").val();
var loc = $("#loc").val();
var points_discussed= $("#points_discussed").val();

var demands=$("#demands").val();

    

    if( need_date ==''){
            $('#need_date').css("border","2px solid #ec1313");
            alert("Select Date.");
            $('#need_date').focus();
            return false;
            }
    else if( retailer ==''){
           $('#need_date').css("border","1px solid #D3D3D3");

            $('#retailer').css("border","2px solid #ec1313");
            alert("Select Retailer.");
            $('#retailer').focus();
            return false;
            }
    else if( route ==''){
           $('#need_date,#retailer').css("border","1px solid #D3D3D3");

            $('#route').css("border","2px solid #ec1313");
            alert("Enter Route.");
            $('#route').focus();
            return false;
            }    
    else if( loc ==''){
           $('#need_date,#retailer,#route').css("border","1px solid #D3D3D3");

            $('#loc').css("border","2px solid #ec1313");
            alert("Enter Location.");
            $('#loc').focus();
            return false;
            } 


    else if( points_discussed ==''){
           $('#need_date, #retailer, #route, #loc').css("border","1px solid #D3D3D3");

            $('#points_discussed').css("border","2px solid #ec1313");
            alert("Enter the discussed points.");
            $('#points_discussed').focus();
            return false;
            } 


 else if( demands ==''){
           $('#need_date, #retailer, #route, #loc,#points_discussed').css("border","1px solid #D3D3D3");

            $('#demands').css("border","2px solid #ec1313");
            alert("Enter the demands.");
            $('#demands').focus();
            return false;
            } 

      
    
      else
      {

        return true;
      }            

 })

})
</script>
<script>

$(document).ready(function(){

$("#retailer").change(function() { 

       if ($(this).val()==""){

        $("#rou_te").hide();
        $("#loc_ation").hide();
       

      }
      else {

          $("#rou_te").show();
         $("#loc_ation").show();
        
      }    
    });
  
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Retailer Details :"; } else { echo "Visitor Details :" ;} ?></h4>
            <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
        
        <span style="float:right;">
          <button onClick='javascript:location.href="mng_visitor_dtls.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        </span>

        <?php 
          if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
        ?>
      <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
        <fieldset> 
          <legend><h5><b>Details:</b></h5></legend>

        <div class="col-lg-12">
     <div class="col-lg-6">
        <div class="form-group">
            <label>Date </label>
              <div class='input-group date' id='datetimepicker1'>
                    <input type="text" class="form-control" name="need_date" id="need_date" value="" placeholder="YYYY-MM-DD">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
              </div>
        </div>
    </div>
                    

        </div>
        <div class="col-lg-12">
                 <div class="col-lg-6">
                          <div class="form-group">
                               <label for="retailer">Retailer </label>
                                   <select placeholder="Select Retailer" name="retailer" class="form-control"  id="retailer"  value="<?php if(isset($_GET['id']))  { echo $result->firm; } ?>"  autocomplete="off">
                                   <option value="">--Select Retailer--</option>
                                    <?php
                                    $retailer="SELECT * FROM `rtl_add_retailer` where firm_type='Retailer' and status='1' ORDER BY firm";
                                    $query=mysqli_query($con,$retailer);
                                    while($fetch=mysqli_fetch_object($query))
                                    {
                                        echo '<option value="'.$fetch->id.'">'.$fetch->firm.'</option>';
                                    }


                                    ?>
                                  </select>
                            </div>
                   </div>
          </div>
          <script>



  $(document).ready(function() {

    $("#retailer").change(function() { 

      var cust = $(this).val();

      

      if(cust != "") {

        $.ajax({

          url:"ajax1_visitor.php",

          data:{cust_id:cust},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;

            var empinfo = str.split("*");

            document.getElementById("route").value = empinfo[0];

            document.getElementById("loc").value = empinfo[1];

            // alert(str);

          }

        });

      } 

 });

  });

</script>


         
         <div class="col-lg-12">
                    <div class="col-lg-6" id="rou_te">
                          <div class="form-group">
                               <label for="fr_om">Route </label>
                                   <input type="text" name="route" placeholder="Select Firm Type" class="form-control"  id="route"   autocomplete="off" readonly>
                            </div>
                   </div>
        </div>
        

        <div class="col-lg-12">
                    <div class="col-lg-6" id="loc_ation">
                          <div class="form-group">
                               <label>Location </label>
                                  <input type="text" type="text" name="loc" class="form-control" id="loc" readonly>

                      </div>
                    </div>
          </div>


                <script>
$(document).ready(function(){
              $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD LT'});
});
          </script>

           <div class="col-lg-12">
                        <div class="col-lg-6">
                        <div class="form-group">
                            <label>Points Discussed</label>
                            <textarea class="form-control" id="points_discussed" name="points_discussed" rows="4" cols="50"></textarea>
                        </div>
                    </div>

        </div>
        <div class="col-lg-12">
                    <div class="col-lg-6">
                          <div class="form-group">
                               <label for="distance">Demands</label>
                                  <textarea class="form-control" id="demands" name="demands" rows="4" cols="50"></textarea>

                            </div>
                   </div>
                  
        </div>
                   
 
            </fieldset>
        
        <div class="col-lg-12" >
           <input type="submit" name="<?php if(isset($_GET['id'])){echo "update_visitor";} else{echo "add_visitor";}?>" id="visitor_add" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
