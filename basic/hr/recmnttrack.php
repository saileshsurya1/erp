<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>


<?php
if(isset($_POST['reqmnttrc'])){
 $month_name= $_POST['month_name'];
 $year = $_POST['year'];
 $dept_id = $_POST['dept_id'];
 $reqd_pos = mysqli_real_escape_string($con, $_POST['reqd_pos']);
 $authority_id = $_POST['authority_id'];
 $reqst_date = $_POST['reqst_date'];
 $cv_nos = $_POST['cv_nos'];
 $cont_persn = $_POST['cont_persn'];
 $intvw_nos = $_POST['intvw_nos'];
 $candidate_shrtlst = $_POST['candidate_shrtlst'];
 $mngmt_intvw = $_POST['mngmt_intvw'];
 $final_cndate = $_POST['final_cndate'];
 $created_on = date('Y-m-d H:i:s');
 $unique_id = rand(1000000,9999999);

 $insqry = "INSERT INTO hr_recruitment_tracker(month_name,year,dept_id,reqd_pos,authority_id,reqst_date,cv_nos,cont_persn,intvw_nos,candidate_shrtlst,mngmt_intvw,final_cndate,created_on,unique_id,status) VALUES('$month_name','$year','$dept_id','$reqd_pos','$authority_id','$reqst_date','$cv_nos','$cont_persn','$intvw_nos','$candidate_shrtlst','$mngmt_intvw','$final_cndate','$created_on','$unique_id','1')";

 $sql=mysqli_query($con, $insqry);



 if($sql){
  $interview = count($_POST['interviewer_id']);
   for($i=0; $i<$interview; $i++){

    $interviewer_id = $_POST['interviewer_id'][$i];

    $inss = mysqli_query($con, "INSERT INTO hr_recruitment_intvw (interviewer_id,unique_id,status) VALUES ('$interviewer_id','$unique_id','1') ");
   }

   $cnd = count($_POST['cnd_name']);
   for($i=0; $i<$cnd; $i++){

    $cnd_name = mysqli_real_escape_string($con, $_POST['cnd_name'][$i]);
    $fianlise_date = $_POST['fianlise_date'][$i];
    $offer_date = $_POST['offer_date'][$i];
    $appnt_date = $_POST['appnt_date'][$i];


    $inssss = mysqli_query($con, "INSERT INTO hr_recruitment_finalise (cnd_name,fianlise_date,offer_date,appnt_date,unique_id,status) VALUES('$cnd_name','$fianlise_date','$offer_date','$appnt_date','$unique_id','1')");
   }

 }

 if($sql){

  $msg="Recruitment Tracker Added Successfully";
 }
}



 ?>
 <?php
 if(isset($_POST['upreqmnttrc'])){ //update query

  $id=$_GET['id'];
  $month_name= $_POST['month_name'];

 $dept_id = $_POST['dept_id'];
 $reqd_pos = mysqli_real_escape_string($con, $_POST['reqd_pos']);
 $authority_id = $_POST['authority_id'];
 $reqst_date = $_POST['reqst_date'];
 $cv_nos = $_POST['cv_nos'];
 $cont_persn = $_POST['cont_persn'];
 $intvw_nos = $_POST['intvw_nos'];
 $candidate_shrtlst = $_POST['candidate_shrtlst'];
 $mngmt_intvw = $_POST['mngmt_intvw'];

$updatequery="UPDATE hr_recruitment_tracker SET month_name='$month_name',dept_id='$dept_id', reqd_pos='$reqd_pos',authority_id='$authority_id', reqst_date='$reqst_date' ,cv_nos='$cv_nos',cont_persn='$cont_persn', intvw_nos='$intvw_nos',candidate_shrtlst='$candidate_shrtlst',mngmt_intvw='$mngmt_intvw' ";
$upsql=mysqli_query($con, $updatequery);



if($upsql){

  $delete1 = mysqli_query($con , "DELETE from `hr_recruitment_intvw` where `unique_id`='$_POST[unique_id]'");
  $delete2 = mysqli_query($con , "DELETE from `hr_recruitment_finalise` where `unique_id`='$_POST[unique_id]'");

  $interview = count($_POST['interviewer_id']);
   for($i=0; $i<$interview; $i++){
    $unique_id = $_POST['unique_id'];

    $interviewer_id = $_POST['interviewer_id'][$i];

    $inss = mysqli_query($con, "INSERT INTO hr_recruitment_intvw (interviewer_id,unique_id,status) VALUES ('$interviewer_id','$unique_id','1') ");
   }

   $cnd = count($_POST['cnd_name']);
   for($i=0; $i<$cnd; $i++){
    
    $unique_id = $_POST['unique_id'];

    $cnd_name = mysqli_real_escape_string($con, $_POST['cnd_name'][$i]);
    $fianlise_date = $_POST['fianlise_date'][$i];
    $offer_date = $_POST['offer_date'][$i];
    $appnt_date = $_POST['appnt_date'][$i];


    $inssss = mysqli_query($con, "INSERT INTO hr_recruitment_finalise (cnd_name,fianlise_date,offer_date,appnt_date,unique_id,status) VALUES('$cnd_name','$fianlise_date','$offer_date','$appnt_date','$unique_id','1')");
   }




}


if($upsql){

  $msg="Recruitment Tracker Updated Successfully";
}


 }



  ?>

 <?php 
 if(isset($_GET['id'])){ //fetch query

    $id=$_GET['id'];

    $ftqry = mysqli_query($con, "SELECT x.*,y.`dept_name`,z.`fullname` FROM `hr_recruitment_tracker` x,`hr_department` y,`mstr_emp` z WHERE x.id='$id' AND x.dept_id=y.id AND x.authority_id=z.id AND x.status='1'");
    $result =mysqli_fetch_object($ftqry);

}

 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Recruitment Tracker :" ;} ?> : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <!-- <script src="../js/bootstrap.min.js"></script> -->

           <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
    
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
   $(function () {
    $('#datetimepicker1,#datetimepicker6,#datetimepicker7,#datetimepicker8').datetimepicker({

      format:'YYYY-MM-DD',
    });
  });
</script>


<script> // binding
    $(document).ready(function() {
      $("#final_cndate").keyup(function() { 
        var final = $(this).val();
        if(final != "") {
          $.ajax({
            url:"check_recmnt.php",
            data:{fin_id:final},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#cndfinal").html(resp);
            }
          });
        } //else {
          //$("#gid").html("No records");
        //}
      });
    });
</script>
<script type="text/javascript">
    $(document).ready(function(){
    $("#reqmnttrc").click(function(){

        var month_name = $("#month_name").val();
        var dept_id = $("#dept_id").val();
        var reqd_pos = $("#reqd_pos").val();
        var authority_id = $("#authority_id").val();
        var reqst_date = $("#reqst_date").val();
        var cv_nos = $("#cv_nos").val();
        var cont_persn = $("#cont_persn").val();
        var intvw_nos = $("#intvw_nos").val();
        var candidate_shrtlst = $("#candidate_shrtlst").val();
        var interviewer_id = $("#interviewer_id").val();
        var mngmt_intvw = $("#mngmt_intvw").val();
        var final_cndate = $("#final_cndate").val();

        if (month_name == ''){
$('#month_name').css("border","2px solid #ec1313");
alert("Select Month");
$('#month_name').focus();
return false;
}
else if (dept_id == '' ) {
$('#month_name').css("border","1px solid #D3D3D3");

$('#dept_id').css("border","2px solid #ec1313");
alert("Select Required Department");
$('#dept_id').focus();
return false;
} 

else if (reqd_pos == '' ) {
$('#month_name,#dept_id').css("border","1px solid #D3D3D3");

$('#reqd_pos').css("border","2px solid #ec1313");
alert("Enter Required Position");
$('#reqd_pos').focus();
return false;
}  

else if (authority_id == '' ) {
$('#month_name,#dept_id,#reqd_pos').css("border","1px solid #D3D3D3");

$('#authority_id').css("border","2px solid #ec1313");
alert("Select Reporting Authority");
$('#authority_id').focus();
return false;
}  

else if (reqst_date == '' ) {
$('#month_name,#dept_id,#reqd_pos,#authority_id').css("border","1px solid #D3D3D3");

$('#reqst_date').css("border","2px solid #ec1313");
alert("Enter Request Date");
$('#reqst_date').focus();
return false;
} 

else if (cv_nos == '' ) {
$('#month_name,#dept_id,#reqd_pos,#authority_id,#reqst_date').css("border","1px solid #D3D3D3");

$('#cv_nos').css("border","2px solid #ec1313");
alert("Enter No. Of CV Shortlisted");
$('#cv_nos').focus();
return false;
}

else if (cont_persn == '' ) {
$('#month_name,#dept_id,#reqd_pos,#authority_id,#reqst_date,#cv_nos').css("border","1px solid #D3D3D3");

$('#cont_persn').css("border","2px solid #ec1313");
alert("Enter No. Person Contacted Through Call");
$('#cont_persn').focus();
return false;
}
else if (intvw_nos == '' ) {
$('#month_name,#dept_id,#reqd_pos,#authority_id,#reqst_date,#cv_nos,#cont_persn').css("border","1px solid #D3D3D3");

$('#intvw_nos').css("border","2px solid #ec1313");
alert("Enter No. Of Interview");
$('#intvw_nos').focus();
return false;
}

else if (candidate_shrtlst == '' ) {
$('#month_name,#dept_id,#reqd_pos,#authority_id,#reqst_date,#cv_nos,#cont_persn,#intvw_nos').css("border","1px solid #D3D3D3");

$('#candidate_shrtlst').css("border","2px solid #ec1313");
alert("Enter No. Of Candidate Shortlisted");
$('#candidate_shrtlst').focus();
return false;
}
else if (interviewer_id == '' ) {
$('#month_name,#dept_id,#reqd_pos,#authority_id,#reqst_date,#cv_nos,#cont_persn,#intvw_nos,#candidate_shrtlst').css("border","1px solid #D3D3D3");

$('#interviewer_id').css("border","2px solid #ec1313");
alert("Enter Name Of Interviewer");
$('#interviewer_id').focus();
return false;
}

else if (mngmt_intvw == '' ) {
$('#month_name,#dept_id,#reqd_pos,#authority_id,#reqst_date,#cv_nos,#cont_persn,#intvw_nos,#candidate_shrtlst,#interviewer_id').css("border","1px solid #D3D3D3");

$('#mngmt_intvw').css("border","2px solid #ec1313");
alert("Select Management Interview");
$('#mngmt_intvw').focus();
return false;
}
else if (final_cndate == '' ) {
$('#month_name,#dept_id,#reqd_pos,#authority_id,#reqst_date,#cv_nos,#cont_persn,#intvw_nos,#candidate_shrtlst,#interviewer_id,#mngmt_intvw').css("border","1px solid #D3D3D3");

$('#final_cndate').css("border","2px solid #ec1313");
alert("Enter No. of Candidate Finalised");
$('#final_cndate').focus();
return false;
}


else{
    return true;
}




        })
    })



</script>

<script type="text/javascript">
$(document).ready(function() {
    var max         = 5; //Interviewer  Field
    var wrap        = $(".input_fields_wrap"); 
    var add         = $(".add_field_button"); 
   
    var x = 1; 
    $(add).click(function(e){ 
        e.preventDefault();
        if(x < max){ 
            x++; 
            
           $(wrap).append('<div id="append" class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <select name="interviewer_id[]" id="interviewer_id" class="form-control" required="" > <option value="">--Select--</option> <?php $intqry="SELECT * FROM mstr_emp WHERE status='1' "; $reint=mysqli_query($con, $intqry); while ($int=mysqli_fetch_object($reint)){echo '<option value="'. $int->id .'">'. $int->fullname .'</option> ';}?> </select> </div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); 
          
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
         <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Recruitment Tracker :" ;} ?></h4>
               <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                            <a href="mngrecmnt.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                 <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                    <fieldset>
                         <legend><h5><b>Basic:</b></h5></legend>

                          <div class="col-lg-12">
                                <div class="col-lg-6">              
                                    <div class="form-group">
                                        <label for="month_name">Month</label>
                                          <select name="month_name" id="month_name"  class="form-control" >

                                            <?php if(isset($_GET['id']))  {

                                             echo '<option value="'. $result->month_name .'">'. $result->month_name.'</option> ';

                                            }?>

                                          <option value="">--Select--</option>
                                <option value="January">January</option>
                                <option value="February">February</option>
                                <option value="March">March</option>
                                <option value="April">April</option>
                                <option value="May">May</option>
                                <option value="June">June</option>
                                <option value="July">July</option>
                                <option value="August">August</option>
                                <option value="September">September</option>
                                <option value="October">October</option>
                                <option value="November">November</option>
                                <option value="December">December</option> 
                                           
                                            </select> 
                                                            
                                         </div>
                                </div>
                                <div class="col-lg-6">  
                                    <div class="form-group">
                                     <label for="year">Year </label>
                                     <input type="text" name="year" id="year" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->year;} else { echo date('Y'); } ?>" readonly>
                                                    
                                    </div>
                                </div>
                        </div>
                        <div class="col-lg-12">  

                          <div class="col-lg-6">  
                                    <div class="form-group">
                                     <label for="dept_id">Required Department</label>
                                    <select name="dept_id" id="dept_id"  class="form-control" >

                                      <?php if(isset($_GET['id']))  {

                                             echo '<option value="'. $result->dept_id .'">'. $result->dept_name.'</option> ';

                                            }?>

                                          <option value="">--Select--</option>

                                          <?php
                                                $deptqry = "SELECT * FROM hr_department WHERE status='1' ";
                                                $req = mysqli_query($con,$deptqry );
                                                while ($ret = mysqli_fetch_object($req))
                                                {
                                                    echo '<option value="'. $ret->id .'">'. $ret->dept_name .'</option> ';
                                                }
                                             ?>
                                      </select>
                                                    
                                    </div>
                                </div>

                                <div class="col-lg-6">  
                                    <div class="form-group">
                                     <label for="reqd_pos">Required Position </label>
                                     <input type="text" name="reqd_pos" id="reqd_pos" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->reqd_pos ; } ?>" autocomplete="off" placeholder="Required Position">
                                                    
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-12">  

                          <div class="col-lg-6">  
                                    <div class="form-group">
                                     <label for="authority_id">Reporting Authority</label>
                                    <select name="authority_id" id="authority_id"  class="form-control" >
                                       <?php if(isset($_GET['id']))  {

                                             echo '<option value="'. $result->authority_id .'">'. $result->fullname.'</option> ';

                                            }?>

                                          <option value="">--Select--</option>

                                          <?php
                                                $empqry = "SELECT * FROM mstr_emp WHERE status='1' ";
                                                $reemp= mysqli_query($con, $empqry);
                                                while ($emp = mysqli_fetch_object($reemp))
                                                {
                                                    echo '<option value="'. $emp->id .'">'. $emp->fullname .'</option> ';
                                                }
                                             ?>
                                      </select>
                                                    
                                    </div>
                                </div>

                                <div class="col-lg-6">  
                                    <div class="form-group">
                                     <label for="reqst_date">Request Date</label>
                                     <div class='input-group date' id='datetimepicker1'>
                                    <input type="text" name="reqst_date" id="reqst_date" placeholder="YYYY-MM-DD" value="<?php if(isset($_GET['id'])){ echo $result->reqst_date ; } ?>" class="form-control datepicker" autocomplete="off">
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
                                     <label for="cv_nos">No. Of CV Shortlisted</label>
                                     <input type="text" name="cv_nos" id="cv_nos" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->cv_nos ; } ?>" autocomplete="off" placeholder="No. of CV Shortlisted">
                                                    
                                    </div>
                                </div>
                                <div class="col-lg-6">  
                                    <div class="form-group">
                                     <label for="cont_persn">No. Person Contacted (Call)</label>
                                     <input type="text" name="cont_persn" id="cont_persn" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->cont_persn ; } ?>" autocomplete="off" placeholder="No. Person Contacted (Call)">
                                                    
                                    </div>
                                </div>

                        </div>

                        <div class="col-lg-12">  
                               <div class="col-lg-6">  
                                    <div class="form-group">
                                     <label for="intvw_nos">No. Of Interview</label>
                                     <input type="text" name="intvw_nos" id="intvw_nos" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->intvw_nos ; } ?>" autocomplete="off" placeholder="No. Of Interview">
                                                    
                                    </div>
                                </div>
                                <div class="col-lg-6">  
                                    <div class="form-group">
                                     <label for="candidate_shrtlst">No. Of Candidate Shortlisted</label>
                                     <input type="text" name="candidate_shrtlst" id="candidate_shrtlst" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->candidate_shrtlst ; } ?>" autocomplete="off" placeholder="No. Person Contacted (Call)">
                                                    
                                    </div>
                                </div>

                        </div>
<div class="input_fields_wrap">
                        <div class="col-lg-12">  
                               <div class="col-lg-6">  
                                    <div class="form-group">
                                     <label for="interviewer_id">Name Of Interviewer</label>
                                    <?php if(!isset($_GET['id'])) {?>
                                       <select name="interviewer_id[]" id="interviewer_id"  class="form-control" >



                                          <option value="">--Select--</option>

                                          <?php
                                                $intqry = "SELECT * FROM mstr_emp WHERE status='1' ";
                                                $reint= mysqli_query($con, $intqry);
                                                while ($int = mysqli_fetch_object($reint))
                                                {
                                                    echo '<option value="'. $int->id .'">'. $int->fullname .'</option> ';
                                                }
                                             ?>
                                      </select>  <?php } ?>           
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
                                $ftcqry=mysqli_query($con, "SELECT x.*,y.unique_id,z.fullname FROM hr_recruitment_intvw x, hr_recruitment_tracker y,mstr_emp z WHERE x.interviewer_id=z.id  AND y.id=$id AND y.unique_id = x.unique_id AND x.status='1' order by x.id ASC");
                     $k = 1;      
                           while($req=mysqli_fetch_object($ftcqry)) {   ?>

                        <div id="append" class="col-lg-12">
                           <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id ?>">
                          <div class="col-lg-6">
                              <div class="form-group">
                                  <select name="interviewer_id[]" id="interviewer_id" class="form-control">
                                    <?php 
                                    if(isset($_GET['id'])){

                                    echo '<option value="'. $req->interviewer_id .'">'. $req->fullname .'</option> '; }?>
                                      <option value="">--Select--</option>
                                      <?php 
                                      $intqry="SELECT * FROM mstr_emp WHERE status='1' "; 
                                      $reint=mysqli_query($con, $intqry); 
                                      while ($int=mysqli_fetch_object($reint)){
                                        echo '<option value="'. $int->id .'">'. $int->fullname .'</option> ';}
                                        ?> 
                                  </select>
                              </div>
                          </div>
                          <?php if($k > 1) { ?> 
                          <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
                            <?php } ?>
                    </div>
                      <?php $k++; } } ?>

</div>
                    <div class="col-lg-12">  
                    <div class="col-lg-6">  
                                    <div class="form-group">
                                        <label for="mngmt_intvw">Management Interview</label>
                                    
                                       <select name="mngmt_intvw" id="mngmt_intvw"  class="form-control" >

                                        <?php if(isset($_GET['id']))  {

                                             echo '<option value="'. $result->mngmt_intvw .'">'. $result->mngmt_intvw.'</option> ';

                                            }?>

                                          <option value="">--Select--</option>
                                          <option value="Yes">Yes</option>
                                          <option value="No">No</option>

                                         
                                      </select>        
                                    
                                                    
                                    </div>
                                </div>

                                <div class="col-lg-6">  
                                    <div class="form-group">
                                        <label for="final_cndate">No. of Candidate Finalised</label>
                                        <input type="text" name="final_cndate" id="final_cndate" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->final_cndate ; } ?>" autocomplete="off" <?php if(isset($_GET['id'])){ echo "readonly"; } ?> placeholder="No. of Candidate Finalised">

                                    </div>
                                </div>





                                
                    </div>

                   
                          <div class="col-lg-12" id="cndfinal"> <!--for binding purpose-->
        
                          </div>
                           <div class="col-lg-12" > <!-- for update purpose -->
                           <?php 

                                if(isset($_GET['id'])){

                                    $new = mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_recruitment_finalise x, hr_recruitment_tracker y WHERE y.id=$id AND y.unique_id = x.unique_id AND x.status='1' ");
                                    $cnt = mysqli_num_rows($new);
                                    

                                    for($k=0; $k < $cnt; $k++){ 
                                      while($req = mysqli_fetch_object($new)){

                                      ?>
                                      <div class="col-lg-3">  
                                    <div class="form-group">
                                      <label for="cnd_name">Candidate Name</label>
                                    <input type="text" name="cnd_name[]" id="cnd_name" placeholder="Candidate Name" value="<?php echo $req->cnd_name; ?>" class="form-control" autocomplete="off" required="">


                                    </div>
                                  </div>
                                  <div class="col-lg-3">  
                                    <div class="form-group">
                                     <label for="fianlise_date">Candidate Finalisation Date</label>
                                     <div class='input-group date' id='datetimepicker6'>
                                    <input type="text" name="fianlise_date[]" id="fianlise_date" placeholder="YYYY-MM-DD" value="<?php echo $req->fianlise_date; ?>" class="form-control datepicker" autocomplete="off" required="">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                          </div>
                                                    
                                    </div>
                                </div> 
                                  
                         <div class="col-lg-3">  
                                    <div class="form-group">
                                     <label for="offer_date">Date Of offer release</label>
                                     <div class='input-group date' id='datetimepicker7'>
                                    <input type="text" name="offer_date[]" id="offer_date" placeholder="YYYY-MM-DD" value="<?php echo $req->offer_date; ?>" class="form-control datepicker" autocomplete="off" required="">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                          </div>
                                                    
                                    </div>
                                </div>
                                <div class="col-lg-3">  
                                    <div class="form-group">
                                     <label for="appnt_date">Date Of Appointment Letter Release</label>
                                     <div class='input-group date' id='datetimepicker8'>
                                    <input type="text" name="appnt_date[]" id="appnt_date" placeholder="YYYY-MM-DD" value="<?php echo $req->appnt_date; ?>" class="form-control datepicker" autocomplete="off" required="">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                          </div>
                                                    
                                    </div>
                                </div>


                                     <?php } } }?>

</div>



                         </fieldset>

                         <div class="col-lg-12">

                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upreqmnttrc"; } else { echo "reqmnttrc" ;} ?>" id="reqmnttrc"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>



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

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
