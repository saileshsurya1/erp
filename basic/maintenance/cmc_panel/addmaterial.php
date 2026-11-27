<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php if(isset($_GET['p_id']) && isset($_GET['sub_id']))
{
    $p_id = $_GET['p_id'];
    $s_id = $_GET['sub_id'];
    ?>
    <?php
    if(isset($_POST['unitsbmt']))
    {
     $material = $_POST['mname'];
     
    $select = mysqli_query($con,"SELECT x.id as xid,y.material_name,z.*  FROM prj_order x,prj_material_info y,prj_material z WHERE x.project_name = '$p_id' AND  x.id  = y.project_id AND y.sub_id = '$s_id' AND y.material_name = z.id AND z.id = '$material'");
   // echo "SELECT x.id as xid,y.material_name,z.*  FROM prj_order x,prj_material_info y,prj_material z WHERE x.project_name = '$p_id' AND  x.id  = y.project_id AND y.sub_id = '$s_id' AND y.material_name = z.id AND z.id = '$material'";

    $select_count = mysqli_num_rows($select);

    $select_alt = mysqli_query($con,"SELECT x.*,x.id as xid,y.* FROM main_material_add x,prj_material y WHERE x.project_id ='$p_id' AND x.subproject_id = '$s_id' AND x.material = y.id AND x.material = '$material'");
    $select_alt_count = mysqli_num_rows($select_alt);
 
   

    if($select_count == 0 && $select_alt_count == 0)
    {
   
    $insert = mysqli_query($con,"INSERT INTO `main_material_add` (`project_id`,`subproject_id`,`material`) VALUES ('$p_id', '$s_id','$material')");
       if($insert){
      $msg="CMC added";
    echo "<script>window.location.href = 'addmaterial.php?msg=$msg&p_id=$p_id&sub_id=$s_id';</script>";

      // header("Location:addmaterial.php?msg=$msg&p_id=$p_id&sub_id=$s_id");

  }

  else {
       $msgel="Denied CMC...retry again";
}
}
  else {
      $msgel="Material Already Exists ";
}

                           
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

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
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
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>
      <div id="page-wrapper">
         <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header">Assign Material</h4>
                <span><button onClick='javascript:location.href="materialdetails.php?p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id;?>"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
                  </span>
                  <?php if(isset($_GET['msg'])) { 
                   $msg = $_GET['msg'];
                  echo "<i style=color:#33D15B;>".$msg."</i>";
                   } ?>
                   <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
                         
              </div>
                    <!-- /.col-lg-12 -->
          </div>
          <div class="row">
           
           <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                    <div class="col-lg-12">
                      <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="mname">Material</label>

                <select name="mname" class="form-control material" id="mname"  > 

                                    <option value="">--Select Material--</option>

                  <?php

                    $prjqry = "SELECT * FROM `prj_material` where `status`='1' ORDER BY `material_name` ASC"; 

                    $fetprjqry=mysqli_query($con,$prjqry); 



                    while ($getprj = mysqli_fetch_object($fetprjqry))

                      { 

                        echo '<option value="'. $getprj->id . '">' . $getprj->material_name .'</option>';

                      }

                  ?>

                </select>
                      <script type="text/javascript">
  $(document).ready(function () {
      $('#mname').selectize({
          sortField: 'text'
      });
  });
</script>
                            </div>

                        </div>
                       
            
            </div>
                                  <div>
                                


        </div>
            
            <div class="col-lg-12">
                <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;" >    
            </div>
            
           
           </form>
        
          
         
        

      </div>
    </div>

      
  
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
      
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <script src="../../js/startmin.js"></script>
    </body>
       <!--  <script>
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
</script> -->
<script type="text/javascript">
  $(document).ready(function(){
    $('#unitsbmt').hide();
    $("#mname").change(function(){
       $('#unitsbmt').show();
});
  });
</script>
        </html>

        <?php
      }
      ?>
