<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_GET['p_id'])) // Fetch query w.r.t `id` 
{
$p_id = $_GET['p_id'];
}
?>
<?php
if(isset($_GET['sub_id'])) // Fetch query w.r.t `id` 
{
$sub_id = $_GET['sub_id'];
}
?>
<?php
if(isset($_GET['units'])) // Fetch query w.r.t `id` 
{
$units = $_GET['units'];
}
?>
<?php
if(isset($_GET['unik'])) // Fetch query w.r.t `id` 
{
$unik = $_GET['unik'];
}
?>
<?php
if(isset($_GET['block_id'])) // Fetch query w.r.t `id` 
{
$block_id = $_GET['block_id'];
}
?>
<?php
if(isset($_GET['gp_id'])) // Fetch query w.r.t `id` 
{
$gp_id = $_GET['gp_id'];
}
?>
<?php
if(isset($_GET['vill_id'])) // Fetch query w.r.t `id` 
{
$vill_id = $_GET['vill_id'];
}
?>
<?php
if(isset($_GET['habi'])) // Fetch query w.r.t `id` 
{
$habi = $_GET['habi']; 
}
?>
<?php
if(isset($_GET['state_id'])) // Fetch query w.r.t `id` 
{
$state_id = $_GET['state_id'];
}
?>
<?php
if(isset($_GET['dist_id'])) // Fetch query w.r.t `id` 
{
$dist_id = $_GET['dist_id']; 
}
?>
<?php
$data_addon_count = mysqli_query($con,"SELECT COUNT(id) AS number FROM main_ben_project_subject_wish WHERE project_id = '$p_id'
AND sub_project_id = '$sub_id' AND oder_add_u_id = '$unik'");
while($row=mysqli_fetch_array($data_addon_count)){
    $n_addon = $row['number'];
   
}
$addon_unit = ($units - $n_addon);
?>




<?php
if(isset($_POST['Add_c'])) // Add query
{

    $num2 = count($_POST['u_no']);
    for($i = 0; $i < $num2; $i++) {
        $p_id = $_GET['p_id'];
        $sub_id = $_GET['sub_id'];
        $state_id = $_GET['state_id'];
        $dist_id = $_GET['dist_id'];
        $block_id = $_GET['block_id'];
        $gp_id = $_GET['gp_id'];
        $vill_id = $_GET['vill_id'];
        $habi = $_GET['habi'];
        $units = $_GET['units'];
        $unik = $_GET['unik'];
        $u_no = $_POST['u_no'][$i];
        $c_name = $_POST['c_name'][$i];
        $position = $_POST['position'][$i];
        $contact = $_POST['contact'][$i];
        $alt_contact = $_POST['alt_contact'][$i];
        $created_on = date('Y-m-d H:i:s');
        

        $query="INSERT INTO `main_ben_project_subject_wish` (`project_id`, `sub_project_id`,`state_id`,`dist_id`,`block_id`,`gp_id`,`vill_id`,`habi_id`,`units`,`oder_add_u_id`,`sl_no`,`name`,`position`,`contact`,`alt_contact`,`created_on`,`status`) 
        VALUES ('$p_id', '$sub_id','$state_id','$dist_id','$block_id','$gp_id','$vill_id','$habi','$units','$unik','$u_no','$c_name','$position','$contact','$alt_contact','$created_on','1')";
        
        $sql = mysqli_query($con , $query);

      

        if($sql) {
        $msg="Position Name Added Successfully."; 
        header( 'Location: add_beneficiary.php?p_id='.$p_id.'&sub_id='.$sub_id.'&units='.$units.'&unik='.$unik.'&state_id='.$state_id.'&dist_id='.$dist_id.'&block_id='.$block_id.'&gp_id='.$gp_id.'&vill_id='.$vill_id.'&habi_id='."$habi");
        
        }

      }

}
?>




<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Position :"; } else { echo "Add Position :" ;} ?> : Suryam Group</title>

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
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>


<script>
// Form Validation
$(document).ready(function(){
	
$("#tsksbmt").click(function(){
	
var c_name = $("#c_name").val();
var position = $("#position").val();
var contact = $("#contact").val();
var alt_contact = $("#alt_contact").val();

// Checking for Blank Fields.

if(c_name ==''){
$('#c_name').css("border","2px solid #ec1313");
alert("Enter the Name");
$('#c_name').focus();
return false;
}
else if(position ==''){
$('#position').css("border","2px solid #ec1313");
alert("Enter the Position");
$('#position').focus();
return false;
}
else if(contact ==''){
$('#contact').css("border","2px solid #ec1313");
alert("Enter the Contact Number");
$('#contact').focus();
return false;
}
// else if(alt_contact ==''){
// $('#alt_contact').css("border","2px solid #ec1313");
// alert("Enter the Alt Contact Number");
// $('#alt_contact').focus();
// return false;
// }
// else if(alt_contact.length != 10){
// $('#alt_contact').css("border","2px solid #ec1313");
// alert("Enter the Proper Alt Contact Number");
// $('#alt_contact').focus();
// return false;
// }
else if(alt_contact != ''){
  if( alt_contact.length != 10){
$('#alt_contact').css("border","1px solid #D3D3D3");

$('#alt_contact').css("border","2px solid #ec1313");
alert("Enter Valid Alt Contact Number");
$('#alt_contact').focus();
return false;}else{}
}
else if(contact.length != 10){
$('#contact').css("border","2px solid #ec1313");
alert("Enter the Proper Contact Number");
$('#contact').focus();
return false;
}
else if(isNaN(contact)){
$('#contact').css("border","1px solid #D3D3D3");

$('#contact').css("border","2px solid #ec1313");
alert("Enter Right Contact Number");
$('#contact').focus();
return false;
}
// else if(isNaN(alt_contact)){
// $('#alt_contact').css("border","1px solid #D3D3D3");

// $('#alt_contact').css("border","2px solid #ec1313");
// alert("Enter Right Alt Contact Number");
// $('#alt_contact').focus();
// return false;
// }
else if(alt_contact !=''){
  if(isNaN(alt_contact)){
    $('#alt_contact').css("border","1px solid #D3D3D3");
$('#alt_contact').css("border","2px solid #ec1313");
alert("Enter Right Alternative Contact Number");
$('#alt_contact').focus();
return false;
  }else{

  }

}
else if( contact == alt_contact){
$('#contact').css("border","1px solid #D3D3D3");

$('#contact').css("border","2px solid #ec1313");
alert("Alternative Contact Number And Contact Number Are Same");
$('#contact').focus();
return false;
}
else {
	return true;
}

});
});

</script>
<script type="text/javascript">

$(document).ready(function() {

    var max         = <?php echo $addon_unit;?>; //Educational  Field

    var wrap        = $(".input_fields_wrap"); 

    var add         = $(".add_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

$(wrap).append(`<div id="append" class="col-lg-12"><div class="col-lg-3"><div class="form-group">
<select  name="u_no[]" id="u_no" class="form-control">
<?php $i=1;
    for($j=1;$j<=$units;$j++)
    {
        $fetch = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE
        project_id = $p_id  AND sub_project_id =$sub_id AND oder_add_u_id = '$unik' AND sl_no = $j");
        $fetchrw = mysqli_num_rows($fetch);
        if($fetchrw <= 0)
        {
            echo '<option>'.$j.'</option>';
          
        }
}?></select></div></div><div class="col-lg-3"><div class="form-group"><input type="text" name="c_name[]" id="displ_name" value="" class="form-control" required="" autocomplete="off" placeholder="Clint Name">
</div></div><div class="col-lg-3"><div class="form-group"><input type="text" name="position[]" id="board_name" value="" class="form-control" required="" autocomplete="off" placeholder="Position"></div></div><div class="col-lg-3"><div class="form-group"><input type="text" name="contact[]" id="contact" value="" pattern="[789][0-9]{9}" class="form-control" required="" autocomplete="off" placeholder="Contact Number"></div></div><div class="col-lg-3"><div class="form-group"><input type="text" name="alt_contact[]" id="alt_contact" pattern="[789][0-9]{9}" value="" class="form-control" autocomplete="off" placeholder="Alt Contact Number"></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>`); 

          

        }



        

    });

   

    $(wrap).on("click",".remove_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#append').remove(); x--;

    })

});

</script>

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
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Client :"; } else { echo "Add beneficiary  :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<a href="add_beneficiary.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&units=<?php echo $units;?>&unik=<?php echo $unik?>&block_id=<?php echo $block_id;?>&gp_id=<?php echo $gp_id;?>&vill_id=<?php echo $vill_id;?>&habi=<?php echo $habi;?>&state_id=<?php echo $state_id?>&dist_id=<?php echo $dist_id;?>" 
                    class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
				</span>					
				<?php if(isset($msg)) { echo "<i style=color:#33D15B; id='massage_view'>".$msg."</i>"; } ?>
                <?php if(isset($msg1)) { echo "<i style=color:red; id='massage_view'>".$msg1."</i>"; } ?>
                <br><br>

					<form name="form" method="post" class="forms-sample">
				<fieldset>


<div class="input_fields_wrap">

<div class="col-lg-12">	





<div class="col-lg-3">

<div class="form-group">

   <label for="displ_name">Unit No</label>
   <select name="u_no[]" id="u_no" class="form-control">
   <?php $i=1;
    for($j=1;$j<=$units;$j++)
    {
        $fetch = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
        `project_id` = $p_id  AND `sub_project_id`=$sub_id AND `oder_add_u_id` = '$unik' AND `sl_no` = $j");
        $fetchrw = mysqli_num_rows($fetch);
        if($fetchrw <= 0)
        {
            echo '<option>'.$j.'</option>';
          
        }
}?>
</select>



</div>	

</div>


   <div class="col-lg-3">

     <div class="form-group">

        <label for="displ_name">Clint Name</label>

       

           <input type="text" name="c_name[]" id="c_name" value="" class="form-control" autocomplete="off" placeholder="Clint Name"> 

      



     </div>	

  </div>

  <div class="col-lg-3">

     <div class="form-group">

        <label for="board_name">Position</label>

        <?php if (!isset($_GET['id'])) {?>

           <input type="text" name="position[]" id="position" value=""  class="form-control" autocomplete="off" placeholder="Position"> 

       <?php }?>



     </div>	

  </div>

  <div class="col-lg-3">

     <div class="form-group">

        <label for="insti_name">Contact Number</label>

        

           <input type="text" name="contact[]" id="contact" value="" class="form-control" autocomplete="off" placeholder="Contact Number"> 

     



     </div>	

  </div>

  <div class="col-lg-3">

     <div class="form-group">

        <label for="mark_seq">Alt Contact Number</label>

        <?php if (!isset($_GET['id'])) {?>

           <input type="text" name="alt_contact[]" id="alt_contact"  class="form-control" autocomplete="off" placeholder="Alt Contact Number"> 

      <?php }?>



     </div>	

     

  </div>

  <div class="col-lg-2">

    <div class="form-group">

       <button class="btn btn-primary btn-xs add_field_button">+</button>



    </div>



  </div> 



  



</div>  



</div>

    





<div class="col-lg-12">
				  
                  <center> <input type="submit" name="Add_c" id="tsksbmt"
						value="Add Client" class="btn btn-success mr-2" style="float:right;">
                        </center> 
				</div>        


				</fieldset> 
					</form> 
				
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
<!-- msg time manage -->
       <script>

window.onload = function()
    {
        timedHide(document.getElementById('massage_view'), 10);
        function timedHide(element, seconds)
    {
        if (element) {
            setTimeout(function() {
                element.style.display = 'none';
            }, seconds*1000);
        }
    }
    }
</script>


        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
