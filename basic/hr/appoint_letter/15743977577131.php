<?php require_once('auth.php'); ?>
<?php require_once('config.php'); ?>
<?php 
if(isset($_POST['hrtask'])){

$justi_req =  mysqli_real_escape_string($con , $_POST['justi_req']);
$indept_prom =  $_POST['indept_prom'];
$who_promotion =  mysqli_real_escape_string($con, $_POST['who_promotion']);
$department  =   $_POST['department'];
$job_title  =  mysqli_real_escape_string($con , $_POST['job_title']);
$repo_person =   $_POST['repo_person'];
$pay_grade =  mysqli_real_escape_string($con , $_POST['pay_grade']);
$job_loc = $_POST['job_loc'];
$high_qual = mysqli_real_escape_string($con , $_POST['high_qual']);
$experience =  mysqli_real_escape_string($con , $_POST['experience']);
$expertise = mysqli_real_escape_string($con , $_POST['expertise']);
$hier_level = mysqli_real_escape_string($con , $_POST['hier_level']);
$unique_id = rand(10000,100000);
$created_on = date('Y-m-d H:i:s');

$query="INSERT INTO hr_manpower_requisition (justi_req , indept_prom , who_promotion , department , created_on , job_title , repo_person , pay_grade , job_loc , high_qual , experience , expertise , hier_level , unique_id , status) VALUES ('$justi_req' , '$indept_prom' , '$who_promotion' , '$department', '$created_on' , '$job_title' , '$repo_person' , '$pay_grade' , '$job_loc' , '$high_qual' , '$experience' , '$expertise', '$hier_level' , '$unique_id' , '1')";
 
$sql = mysqli_query($con , $query);

if ($sql){

    $skill_name = $_POST['skill_name'];
    $goal_name = $_POST['goal_name'];
    $role_name = $_POST['role_name'];

       for($i=0; $i < count($skill_name); $i++){

        $s_name=$_POST['skill_name'][$i];

        $inss="INSERT INTO hr_manpower_skill (skill_name , unique_id , status) VALUES('$s_name','$unique_id' , '1')";
        $q = mysqli_query($con,$inss);
    }

    for($i=0; $i < count($goal_name); $i++){

        $t_name=$_POST['goal_name'][$i];

        $ins="INSERT INTO hr_manpower_goal (goal_name , unique_id , status) VALUES('$t_name','$unique_id' , '1')";
        $z = mysqli_query($con,$ins);
    }
    for($i=0; $i < count($role_name); $i++){

        $r_name=$_POST['role_name'][$i];

        $ine="INSERT INTO hr_manpower_role (role_name , unique_id , status) VALUES('$r_name','$unique_id' , '1')";
        $r = mysqli_query($con,$ine);
    }
}
else {
    $msg="Failed... Kindly Try Again.";
}
if($sql) { 
$msg="Manpower Requisition Added Successfully."; 
$history="-2";
}
}





?>

<?php 
if(isset($_POST['uphrtask'])) // Update query
{
$id = $_GET['id'];
$justi_req =  mysqli_real_escape_string($con , $_POST['justi_req']);
$indept_prom =  $_POST['indept_prom'];
$who_promotion =  mysqli_real_escape_string($con, $_POST['who_promotion']);
$department  =  mysqli_real_escape_string($con , $_POST['department']);
$job_title  =  mysqli_real_escape_string($con , $_POST['job_title']);
$repo_person =   $_POST['repo_person'];
$pay_grade =  mysqli_real_escape_string($con , $_POST['pay_grade']);
$job_loc = $_POST['job_loc'];
$high_qual = mysqli_real_escape_string($con , $_POST['high_qual']);
$experience =  mysqli_real_escape_string($con , $_POST['experience']);
$expertise = mysqli_real_escape_string($con , $_POST['expertise']);
$hier_level = mysqli_real_escape_string($con , $_POST['hier_level']);



$up="UPDATE hr_manpower_requisition SET justi_req = '$justi_req', indept_prom = '$indept_prom ', who_promotion = '$who_promotion' ,
department ='$department', job_title ='$job_title', repo_person ='$repo_person',  pay_grade ='$pay_grade' , job_loc = '$job_loc' ,high_qual ='$high_qual' ,experience = '$experience' , expertise = '$expertise' , hier_level='$hier_level' WHERE `id`=".$id;

$upsql = mysqli_query($con , $up);


if($upsql)
    {
     // First Flush Table ` Then Insert.
    $delete_qry = mysqli_query($con , "DELETE from `hr_manpower_skill` where `unique_id`='$_POST[unique_id]'"); 
    $delete_qry1 = mysqli_query($con , "DELETE from `hr_manpower_goal` where `unique_id`='$_POST[unique_id]'");
    $delete_qry2 = mysqli_query($con , "DELETE from `hr_manpower_role` where `unique_id`='$_POST[unique_id]'");
    
   

   $num_results = count($_POST['skill_name']);
for($i = 0; $i < $num_results;  $i++)
  {
    $unique_id = $_POST['unique_id'];
    $skill = $_POST['skill_name'][$i];
    
$insQry = mysqli_query($con, "INSERT INTO `hr_manpower_skill` (`skill_name`, `unique_id`, `status`) VALUES ('$skill','$unique_id', '1')");
  }

$num_results1 = count($_POST['goal_name']);
  for($i = 0; $i < $num_results1;  $i++)
  {
    $unique_id = $_POST['unique_id'];
    $goal = $_POST['goal_name'][$i];
    
$insQry1 = mysqli_query($con, "INSERT INTO `hr_manpower_goal` (`goal_name`, `unique_id`, `status`) VALUES ('$goal','$unique_id', '1')");
  }
  
$num_results2 = count($_POST['role_name']);
  for($i = 0; $i < $num_results2;  $i++)
  {
    $unique_id = $_POST['unique_id'];
    $role = $_POST['role_name'][$i];
    
$insQry2 = mysqli_query($con, "INSERT INTO `hr_manpower_role` (`role_name`, `unique_id`, `status`) VALUES ('$role','$unique_id', '1')");
  }
  

  
    }

if($upsql) { 
$msg="Requisition Details Updated Successfully."; 
$history="-2";
}
}
?>



<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT x.*,y.* , z.* ,w.* FROM `hr_manpower_requisition` y , `hr_location` x , hr_emp z , hr_department w WHERE y.id=$id AND y.job_loc = x.id AND y.department=w.id AND y.repo_person = z.id AND y.status='1' ");
$row = mysqli_fetch_array($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add Manpower Requisition :" ;} ?> : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
         <!-- jQuery -->
        <script src="js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="images/favicon.png" />
        
<!-- Calendar -->
<script type="text/javascript" src="calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="calendar/datepicker.css"/>
<!-- //Calendar -->
        
<!--Clock-->
<script src="js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script type="text/javascript">
$(document).ready(function() {
    var max_fields      = 5; //For Skill Field
    var wrapper         = $(".input_fields_wrap"); 
    var add_button      = $(".add_field_button"); 
   
    var x = 1; 
    $(add_button).click(function(e){ 
        e.preventDefault();
        if(x < max_fields){ 
            x++; 
            
           $(wrapper).append('<div id="append" class="col-lg-12"><div><div class="col-lg-6"><div class="form-group">&nbsp;</div></div><div class="col-lg-4"><div class="form-group"><input type="text" name="skill_name[]" id="skill_name" class="form-control" required="" autocomplete="off" placeholder="Skill"> </div></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); 
           
          
        }
    });
   
    $(wrapper).on("click",".remove_field", function(e){
        e.preventDefault(); 
        $(this).parent('#append').remove(); x--;
    })
});
</script>
<script type="text/javascript">
$(document).ready(function() {
    var max         = 3; //Goal position Field
    var wrap        = $(".input_fields_wrapo"); 
    var add         = $(".add1_field_button"); 
   
    var x = 1; 
    $(add).click(function(e){ 
        e.preventDefault();
        if(x < max){ 
            x++; 
            
           $(wrap).append('<div id="appendone" class="col-lg-12"><div><div class="col-lg-6"><div class="form-group">&nbsp;</div></div><div class="col-lg-4"><div class="form-group"><input type="text" name="goal_name[]" id="goal_name"value=""class="form-control" required=""autocomplete="off" placeholder="Goal"></div></div></div><button class="btn btn-danger btn-xs remove1_field" style="margin-top:3px;">X</button></div>'); //add input box
          
        }
    });
   
    $(wrapper).on("click",".remove1_field", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('#appendone').remove(); x--;
    })
});
</script>
<script type="text/javascript">
$(document).ready(function() {
    var maxx      = 5; //For Roles Field
    var wrapp     = $(".input_fields_wrap3"); 
    var add1      = $(".add2_field_button"); 
   
    var x = 1; 
    $(add1).click(function(e){ 
        e.preventDefault();
        if(x < maxx){ 
            x++; 
            
           $(wrapp).append('<div id="appendtwo" class="col-lg-12"><div><div class="col-lg-4"><div class="form-group"><input type="text" name="role_name[]" id="role_name"value="" class="form-control" required="" autocomplete="off" placeholder="Role"></div></div></div><button class="btn btn-danger btn-xs remove2_field" style="margin-top:3px;">X</button></div>'); 
          
        }
    });
   
    $(wrapp).on("click",".remove2_field", function(e){
        e.preventDefault(); 
        $(this).parent('#appendtwo').remove(); x--;
    })
});
</script>
<script>
// Form Validation
$(document).ready(function(){
    
$("#hrtask").click(function(){
 var justi_req = $("#justi_req").val();
 var indept_prom = $("#indept_prom").val();
 var who_promotion = $("#who_promotion").val();
 var department = $("#department").val();
 var job_title = $("#job_title").val();
 var repo_person = $("#repo_person").val();
 var pay_grade = $("#pay_grade").val();
 var job_loc = $("#job_loc").val();
 var high_qual = $("#high_qual").val();
 var experience = $("#experience").val();
 var skill_name = $("#skill_name").val();
 var goal_name = $("#goal_name").val();
 var expertise = $("#expertise").val();
 var hier_level = $("#hier_level").val();
 var role_name = $("#role_name").val();

 if( justi_req ==''){
$('#justi_req').css("border","2px solid #ec1313");
alert("Enter Justification for the Requirement");
$('#justi_req').focus();
return false;
}
else if( indept_prom ==''){
$('#justi_req').css("border","1px solid #D3D3D3");

$('#indept_prom').css("border","2px solid #ec1313");
alert("Select Interdepartmental promotion possible or not?");
$('#indept_prom').focus();
return false;
}
else if( who_promotion ==''){
$('#justi_req,#indept_prom').css("border","1px solid #D3D3D3");

$('#who_promotion').css("border","2px solid #ec1313");
alert("Enter Who Can Be Promote?");
$('#who_promotion').focus();
return false;
}
else if( department ==''){
$('#justi_req,#indept_prom,#who_promotion').css("border","1px solid #D3D3D3");

$('#department').css("border","2px solid #ec1313");
alert("Select Department Name");
$('#department').focus();
return false;
}

else if( job_title ==''){
$('#justi_req,#indept_prom,#who_promotion,#department').css("border","1px solid #D3D3D3");

$('#job_title').css("border","2px solid #ec1313");
alert("Enter Job Title");
$('#job_title').focus();
return false;
}
else if( repo_person ==''){
$('#justi_req,#indept_prom,#who_promotion,#department,#job_title').css("border","1px solid #D3D3D3");

$('#repo_person').css("border","2px solid #ec1313");
alert("Select Reporting Person");
$('#repo_person').focus();
return false;
}
else if( pay_grade ==''){
$('#justi_req,#indept_prom,#who_promotion,#department,#job_title,#repo_person').css("border","1px solid #D3D3D3");

$('#pay_grade').css("border","2px solid #ec1313");
alert("Enter Pay Grade");
$('#pay_grade').focus();
return false;
}
else if( job_loc ==''){
$('#justi_req,#indept_prom,#who_promotion,#department,#job_title,#repo_person,#pay_grade').css("border","1px solid #D3D3D3");

$('#job_loc').css("border","2px solid #ec1313");
alert("Choose Job Location");
$('#job_loc').focus();
return false;
}
else if( high_qual ==''){
$('#justi_req,#indept_prom,#who_promotion,#department,#job_title,#repo_person,#pay_grade,#job_loc').css("border","1px solid #D3D3D3");

$('#high_qual').css("border","2px solid #ec1313");
alert("Enter Highest Qualification");
$('#high_qual').focus();
return false;
}
else if( experience ==''){
$('#justi_req,#indept_prom,#who_promotion,#department,#job_title,#repo_person,#pay_grade,#job_loc,#high_qual').css("border","1px solid #D3D3D3");

$('#experience').css("border","2px solid #ec1313");
alert("Enter Experience");
$('#experience').focus();
return false;
}
else if( skill_name ==''){
$('#justi_req,#indept_prom,#who_promotion,#department,#job_title,#repo_person,#pay_grade,#job_loc,#high_qual,#experience').css("border","1px solid #D3D3D3");

$('#skill_name').css("border","2px solid #ec1313");
alert("Enter Skills");
$('#skill_name').focus();
return false;
}
else if( hier_level ==''){
$('#justi_req,#indept_prom,#who_promotion,#department,#job_title,#repo_person,#pay_grade,#job_loc,#high_qual,#experience,#skill_name').css("border","1px solid #D3D3D3");

$('#hier_level').css("border","2px solid #ec1313");
alert("Enter Hierarchy Level");
$('#hier_level').focus();
return false;
}
else if( expertise ==''){
$('#justi_req,#indept_prom,#who_promotion,#department,#job_title,#repo_person,#pay_grade,#job_loc,#high_qual,#experience,#skill_name,#hier_level').css("border","1px solid #D3D3D3");

$('#expertise').css("border","2px solid #ec1313");
alert("Enter Area Of Expertise");
$('#expertise').focus();
return false;
}
else if( goal_name ==''){
$('#justi_req,#indept_prom,#who_promotion,#department,#job_title,#repo_person,#pay_grade,#job_loc,#high_qual,#experience,#skill_name,#hier_level,#expertise').css("border","1px solid #D3D3D3");

$('#goal_name').css("border","2px solid #ec1313");
alert("Enter Top 3 Goals");
$('#goal_name').focus();
return false;
}
else if( role_name ==''){
$('#justi_req,#indept_prom,#who_promotion,#department,#job_title,#repo_person,#pay_grade,#job_loc,#high_qual,#experience,#skill_name,#goal_name,#expertise,#hier_level').css("border","1px solid #D3D3D3");

$('#role_name').css("border","2px solid #ec1313");
alert("Enter Roles");
$('#role_name').focus();
return false;
}
else {
    return true;
}
});
});
    </script>
</head>
<body>
<div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
               <?php require_once('header.php'); // include Header Portion ?>
               
               <?php require_once('menu.php'); // include Menu Portion ?>
              
            </nav>
            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Manpower Requisition Form :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                
                <div class="row">
                    <span style="float:right;">
        <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        </span> 

                    <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                   <form name="form" method="post" class="forms-sample">
                    <fieldset>
                         <legend><h5><b>Basic:</b></h5></legend>    
                <div class="col-lg-12">
                    <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="justi_req">Justification for the Requirement</label>
                            <textarea name="justi_req" id="justi_req"  class="form-control" rows="3" autocomplete="off"><?php if(isset($_GET['id'])) { echo $row['justi_req']; } ?></textarea>
                    </div>
                    </div> 
                    <div class="col-lg-6">  
                                <div class="form-group"> 
                                        <label for="indept_prom">Interdepartmental promotion possible or not?</label>
                                        <select name="indept_prom" id="indept_prom" class="form-control">
                                           <?php if(isset($_GET['id'])) {echo '<option value="'. $row['indept_prom'] .'">'. $row['indept_prom'] .'</option> '; }?>
                                           <<option value="">--Select--</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select> 
                                </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="who_promotion">Who Can Be Promote?</label>
                       <input type="text" name="who_promotion" id="who_promotion" value="<?php if(isset($_GET['id'])) { echo $row['who_promotion']; } ?>" class="form-control" placeholder="Who Can Be Promote?" autocomplete="off"> 
                    </div>
                    </div>
                    <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="department">Department</label>
                        <select name="department" id="department" class="form-control" >
                                            <?php 
                                                if(isset($_GET['id'])) {echo '<option value="'. $row['department'] .'">'. $row['dept_name'] .'</option> '; }
                                            ?>
                                            <option value="">--Select--</option>
                                            <?php
                                                $query_for_fetching_hr_department = "SELECT * FROM hr_department WHERE status='1' ORDER BY id DESC limit 10";
                                                $req = mysqli_query($con,$z);
                                                while ($ret = mysqli_fetch_object($req))
                                                {
                                                    echo '<option value="'. $ret->id .'">'. $ret->dept_name .'</option> ';
                                                }
                                            ?>
                        </select>  
                    </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="job_title">Job Title</label>
                      <input type="text" name="job_title" id="job_title" value="<?php if(isset($_GET['id'])) { echo $row['job_title']; } ?>" class="form-control" placeholder="Job Title" autocomplete="off"> 
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="repo_person">Reporting Person</label>
                        <select name="repo_person" id="repo_person" class="form-control" >
                                            <?php 
                                                if(isset($_GET['id'])) {echo '<option value="'. $row['repo_person'] .'">'. $row['fullname'] .'</option> '; }
                                            ?>
                                            <option value="">--Select--</option>
                                            <?php
                                                $q = "SELECT * FROM hr_emp WHERE status='1' ORDER BY id DESC limit 10";
                                                $res = mysqli_query($con,$q);
                                                while ($resu = mysqli_fetch_object($res))
                                                {
                                                    echo '<option value="'. $resu->id .'">'. $resu->fullname .'</option> ';
                                                }
                                            ?>
                        </select> 
                    </div>
                  </div>
                </div>
                <div class="col-lg-12">
                    
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="pay_grade">Pay Grade</label>
                      <input type="text" name="pay_grade" id="pay_grade" value="<?php if(isset($_GET['id'])) { echo $row['pay_grade']; } ?>" class="form-control" placeholder="Pay Grade" autocomplete="off"> 
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="job_loc">Job Location</label>
                        <select name="job_loc" id="job_loc" class="form-control" >
                                            <?php 
                                                if(isset($_GET['id'])) {echo '<option value="'. $row['job_loc'] .'">'. $row['lname'] .'</option> '; }
                                            ?>
                                            <option value="">--Select--</option>
                                            <?php
                                                $z = "SELECT * FROM hr_location WHERE status='1' ORDER BY id DESC limit 10";
                                                $req = mysqli_query($con,$z);
                                                while ($ret = mysqli_fetch_object($req))
                                                {
                                                    echo '<option value="'. $ret->id .'">'. $ret->lname .'</option> ';
                                                }
                                            ?>
                        </select> 
                    </div>
                  </div> 
                </div>
                <div class="col-lg-12">
                  
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="high_qual">Highest Qualification</label>
                      <input type="high_qual" name="high_qual" id="high_qual" value="<?php if(isset($_GET['id'])) { echo $row['high_qual']; } ?>" class="form-control" placeholder="Highest Qualification" autocomplete="off"> 
                    </div>
                  </div> 
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="experience">Experience</label>
                      <input type="experience" name="experience" id="experience" value="<?php if(isset($_GET['id'])) { echo $row['experience']; } ?>" class="form-control" placeholder="Experience" autocomplete="off"> 
                    </div>
                  </div> 
                </div>
<div class="input_fields_wrap">
                <div class="col-lg-12">
				 
				 <div class="col-lg-6">
                    <div class="form-group">
                      <label for="hier_level">Hierarchy Level</label>
                      <input type="text" name="hier_level" id="hier_level" value="<?php if(isset($_GET['id'])) { echo $row['hier_level']; } ?>" class="form-control" placeholder="Hierarchy Level" autocomplete="off"> 
                    </div>
                  </div>
				  
				 
                  <div class="col-lg-4">
                    <div class="form-group">
                        <label for="skill_name">Skills</label>
						<?php if(!isset($_GET['id'])) { ?> 
						   <input type="text" name="skill_name[]" id="skill_name" value="" class="form-control" autocomplete="off" placeholder="Skill">
						<?php } ?>
                       <!-- -->
                    </div>
                  </div>
                
  
                  <div class="col-lg-2">
                    <div class="form-group">
                        <button class="btn btn-primary btn-xs add_field_button">+</button>
                    </div>
                  </div>
                  
                  
                </div>
				
				
				
				 <?php 
                            if (isset($_GET['id'])) {
                                $ftcqry=mysqli_query($con, "SELECT x.*,y.* FROM hr_manpower_skill x, hr_manpower_requisition y WHERE y.id=$id AND y.unique_id = x.unique_id");
                     $k = 1;      
						   while($req=mysqli_fetch_assoc($ftcqry)) {   ?>
                          

<div id="append" class="col-lg-12">

             <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $row['unique_id']; ?>">      
                 
                <div class="col-lg-6">
                    <div class="form-group">
                      &nbsp;
                    </div>
                </div>

   				  <div class="col-lg-4">
                    <div class="form-group">
                          
                         <input type="text" name="skill_name[]" id="skill_name" value="<?php echo $req['skill_name']; ?>" class="form-control" autocomplete="off" placeholder="Skill"> 

                    </div>	
                  </div>
				  
				    
        <?php if($k > 1) { ?>            
 <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button> 
		<?php } ?>
                

</div>
        
                      
                            
                                

                        <?php $k++; } } ?>
				
				
				
				
				
</div>
<div class="input_fields_wrapo">

                 <div class="col-lg-12">
                      
                    <div class="col-lg-6">
                    <div class="form-group">
                      <label for="expertise">Expertise</label>
                      <input type="text" name="expertise" id="expertise" value="<?php if(isset($_GET['id'])) { echo $row['expertise']; } ?>" class="form-control" placeholder="Expertise" autocomplete="off"> 
                    </div>
                  </div>
                  <div class="col-lg-4">
                      <div class="form-group">    
                      <label for="goal_name">Top 3 Goals For The Position</label>
                      <?php
                        if(!isset($_GET['id'])){ ?>

                      
                      <input type="text" name="goal_name[]" id="goal_name" value="" class="form-control" autocomplete="off" placeholder="Goal">

                  <?php } ?>

                      <?php
                         if(isset($_GET['id'])) {

                             $b=mysqli_query($con, "SELECT x.*,y.* FROM hr_manpower_goal x, hr_manpower_requisition y WHERE y.id=$id AND y.unique_id = x.unique_id");
                            while($rel=mysqli_fetch_assoc($b)) {   ?>


                                <div id ="appendone">

                        <input type="text" name="goal_name[]" id="goal_name" value="<?php echo $rel['goal_name']; ?>" class="form-control" autocomplete="off" placeholder="Goal">
                        <button class="btn btn-danger btn-xs remove1_field" >X</button>

                                </div>                     
                            <?php }  }?>
                      </div>
                      </div>
                  
                    <div class="col-lg-2">
                    <div class="form-group">
                        <button class="btn btn-primary btn-xs add1_field_button">+</button>
                    </div>
                    </div>

                 </div>

</div>
<div class="input_fields_wrap3">
                
                 <div class="col-lg-12">
                    
                  <div class="col-lg-4">
                    <div class="form-group">    
                      <label for="role_name">Roles</label>
                      <?php if(!isset($_GET['id'])){ ?>

                        <input type="text" name="role_name[]" id="role_name" value="" class="form-control"  placeholder="Role" autocomplete="off">

                    <?php }?>
                     <?php if (isset($_GET['id'])){ 
                        $c=mysqli_query($con, "SELECT x.*,y.* FROM hr_manpower_role x, hr_manpower_requisition y WHERE y.id=$id  AND y.unique_id = x.unique_id ");
                            while($rem=mysqli_fetch_assoc($c)){
                                ?>
                       <div id="appendtwo">
                        <input type="text" name="role_name[]" id="role_name" value="<?php echo $rem['role_name']; ?>" class="form-control" autocomplete="off" placeholder="Role">
                        <button class="btn btn-danger btn-xs remove2_field" style="margin-top:3px;">X</button>
                           </div> 
                           <?php }}?>                    
                    </div>
                  </div>
                  
                  <div class="col-lg-2">
                    <div class="form-group">
                        <button class="btn btn-primary btn-xs add2_field_button">+</button>
                    </div>
                  </div>
                </div>



</div>


                    </fieldset>
                       
              <div class="col-lg-12">
                   <input type="submit" name="<?php if(isset($_GET['id'])) { echo "uphrtask"; } else { echo "hrtask" ;} ?>" id="hrtask"
                   value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                </div> 

                   </form>   
<p style="padding-top:20px;">&nbsp;</p>
                </div> <!-- /.row -->

 </div><!-- /#page-wrapper -->
            <?php require_once('footer.php'); ?>
</div><!-- /#wrapper --> 

<!-- Metis Menu Plugin JavaScript -->
        <script src="js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="js/startmin.js"></script>           
</body>
</html>