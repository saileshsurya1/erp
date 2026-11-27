<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
 if(isset($_POST['usrsbmt'])) {
	 $id=$_GET['id'];
    
	 //$bidtgdate = date("Y-m-d", strtotime($_POST['bidtgdate']));
	 $cost_by_id = mysqli_real_escape_string($con, $_POST['cost_by_id']);
	 $trgcst_date = date("Y-m-d", strtotime( $_POST['trgcst_date']));
   $tstrq = mysqli_real_escape_string($con, $_POST['tstrq']);
   if($tstrq == "Yes"){
     $test_by_id = mysqli_real_escape_string($con, $_POST['test_by_id']);
   $trgtst_date = date("Y-m-d", strtotime($_POST['trgtst_date']));
   }
   else{
    //$tstrq='';
     $test_by_id ='';
      $trgtst_date='';
   }
	
	 $assign_date= date("Y-m-d");
	 
   $upquery = "UPDATE `tend_approve_tenders` SET `tstrq`='$tstrq',`cost_by_id`='$cost_by_id',`trgcst_date`='$trgcst_date',`test_by_id`='$test_by_id',`trgtst_date`='$trgtst_date',`assign_date`='$assign_date',`re_status`='1' WHERE `id`=".$id;
   $updsql = mysqli_query($con, $upquery);

   if ($updsql) {
 $slcctre= mysqli_query($con, "SELECT * FROM `tend_approve_tenders` WHERE id=$id");
     $ftchassign= mysqli_fetch_object($slcctre);
    $tnder_num= $ftchassign->tend_num;
    $instqu= "INSERT INTO `tend_approve_tenders_emp_name`(`taid`, `tnder_num`, `cst_eng_id`, `ctrg_dt`, `tst_eng_id`, `ttrg_dt`, `status`) VALUES ('$id', '$tnder_num', '$cost_by_id', '$trgcst_date', '$test_by_id', '$trgtst_date', '1')"; 
    
    $inft = mysqli_query($con, $instqu);
    //echo $inft;
   
	?>
	<!-- After Assign The COSTING And TESTING Engineers Alert a Message -->
<script>
      alert("Assign Successfully");
      window.close();
      window.opener.location.reload();

    </script>
<?php	
	  
    }

	 
 }
?>
<?php 
if(isset($_POST['upusrsbmt'])){
   $tid= $_GET['tid'];
   $cstid= $_GET['cstid'];
   $cost_by_id = mysqli_real_escape_string($con, $_POST['cost_by_id']);
   $trgcst_date = date("Y-m-d", strtotime( $_POST['trgcst_date']));
   $tstrq = mysqli_real_escape_string($con, $_POST['tstrq']);
   if($tstrq == "Yes"){
     $test_by_id = mysqli_real_escape_string($con, $_POST['test_by_id']);
   $trgtst_date = date("Y-m-d", strtotime($_POST['trgtst_date']));
   }
   else{
     $test_by_id ='';
      $trgtst_date='';
   }
   $slctre= mysqli_query($con, "SELECT * FROM `tend_approve_tenders` WHERE id=$tid");
   $fetchasign= mysqli_fetch_object($slctre);
   if(mysqli_num_rows($slctre) > 0){

  $reupdate= mysqli_query($con, "UPDATE `tend_approve_tenders` SET `tstrq`='$tstrq',`cost_by_id`='$cost_by_id',`trgcst_date`='$trgcst_date',`test_by_id`='$test_by_id',`trgtst_date`='$trgtst_date',`re_status`='2' WHERE `id`=".$tid);
 if($reupdate){
 
   $tnder_num= $fetchasign->tend_num;
  $instqura= "INSERT INTO `tend_approve_tenders_emp_name`(`taid`, `tnder_num`, `cst_eng_id`, `ctrg_dt`, `tst_eng_id`, `ttrg_dt`, `status`) VALUES ('$tid', '$tnder_num', '$cost_by_id', '$trgcst_date', '$test_by_id', '$trgtst_date', '1')";
 
    $inftra = mysqli_query($con, $instqura);
  ?>
  <script>
      alert("Re-Assign Successfully");
      window.close();
      window.opener.location.reload();

    </script>
  <?php
 }

   }


}


?>
<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
   $fetch = mysqli_query($con,"SELECT * FROM `tend_approve_tenders` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>
<?php 
if(isset($_GET['tid']) && isset($_GET['cstid'])){
  $tid= $_GET['tid'];
  $sreassign= mysqli_query($con, "SELECT * FROM `tend_approve_tenders` WHERE `id` =".$tid);
$fetchas= mysqli_fetch_object($sreassign);
} 

?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) {  echo "Assignment Form : Suryam Group" ;} ?></title>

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

		
		<script>
		   $(document).ready(function(){
			   
			   $("#usrsbmt").click(function(){
				   
			  var cost_by_id= $("#cost_by_id").val();
			  var trgcst_date= $("#trgcst_date").val();
        var tstrq = $("#tstrq").val();
			  var test_by_id= $("#test_by_id").val();
			  var trgtst_date= $("#trgtst_date").val();
			  
			  
			  
		if( cost_by_id =='' ){
        $('#cost_by_id').css("border","2px solid #ec1313");
      alert("Mention Costing Engineer name");
        $('#cost_by_id').focus();
        return false;
         }
		else if(trgcst_date ==''){
		  $('#cost_by_id').css("border","1px solid #D3D3D3");

          $('#trgcst_date').css("border","2px solid #ec1313");
          alert("Provide The Costing Target Date");
          $('#trgcst_date').focus();
          return false;
		}
    else if(tstrq == ''){
      $('#cost_by_id,#trgcst_date').css("border","1px solid #D3D3D3");

          $('#tstrq').css("border","2px solid #ec1313");
          alert("Check Testing Required Or Not");
          $('#tstrq').focus();
          return false; 
    }
		else if(tstrq == "Yes" && test_by_id ==''){
		 $('#cost_by_id,#trgcst_date,#tstrq').css("border","1px solid #D3D3D3");

          $('#test_by_id').css("border","2px solid #ec1313");
          alert("Mention Testing Engineer name");
          $('#test_by_id').focus();
          return false;
		}
		else if(tstrq == "Yes" && trgtst_date ==''){
		$('#cost_by_id,#trgcst_date,#test_by_id,#tstrq').css("border","1px solid #D3D3D3");

          $('#trgtst_date').css("border","2px solid #ec1313");
          alert("Provide The Testing Target Date");
          $('#trgtst_date').focus();
          return false;
		}
		
		 else {
        return true;
      }
		 
				   
			   });
			   });
		</script>
		
		<!-- Script for DateTimepickers -->
<script>
   $(function () {
   
    $('#datetimepicker1,#datetimepicker2,#datetimepicker3').datetimepicker({
      format:'YYYY-MM-DD',
    });
  });
</script>
<!-- End of Script for DateTimepickers -->
<script type="text/javascript">
  function display() {
    z = $('#tstrq').val();
    if(z == 'Yes')
    {
      $('#hi').show();
    }else{
      $('#hi').hide();
    }
  }
</script>
<?php if(isset($_GET['tid']) && isset($_GET['cstid'])){ ?>
   <script type="text/javascript">
    $(document).ready(function(){
      display();
       $("#tstrq").change(function(){
        display();
      });
    });
  </script>
  <?php } else{ ?>
<script type="text/javascript">
    $(document).ready(function(){
    $('#hi').hide();
    $("#tstrq").change(function(){
      display();
    });
  });
  </script>
<?php } ?>
		</head>
		
		
		
		<body>
		<div id="wrapper">
		

		   <div id="page-wrapper" style="margin-left:0;">

                <!-- /.row -->
				<div class="row">
                <!-- Body Starts Here -->
				
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?><!-- usefull for message-->
			<form name="form" method ="post" class="forms-sample" enctype="multipart/form-data">
		   <div class="col_lg_12">
			<div class="col-lg-4 col-md-4">
			  <div  class="form-group">
			    <label for="bid_by_id" style="color: #bb7614;">Bidder Name</label>
			    <select class="form-control" id="bid_by_id" name="bid_by_id" readonly>
			   <?php
                    if (isset($_GET['id'])) {
                      $bdengid = $row->bid_by_id;
                      $bdengqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$bdengid'");
                      $gtbdeng = mysqli_fetch_object($bdengqr);
                      echo "<option value='".$gtbdeng->id."'>".$gtbdeng->fullname."</option>";
                    }
                    elseif(isset($_GET['cstid'])){
                      $bddengid = $fetchas->bid_by_id;
                      $bddengqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$bddengid'");
                      $gtbddeng = mysqli_fetch_object($bddengqr);
                      echo "<option value='".$gtbddeng->id."'>".$gtbddeng->fullname."</option>";
                    }
                  ?>
			        <option value="">--- Select Employee Name ---</option>
			   
			     </select>
			   </div>
			</div>
	
			<div class="col-lg-4 col-md-4">
			<div  class="form-group">
			<label for="cost_by_id" style="color: #bb7614;">Costing Name</label>
			   <select class="form-control" id="cost_by_id" name="cost_by_id">
          <?php if(isset($_GET['cstid'])){ 

                    echo  $cstengid = $fetchas->cost_by_id;
                      $cstengqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$cstengid'");
                      $gtlsneng = mysqli_fetch_object($cstengqr);
                      echo "<option value='".$gtlsneng->id."'>".$gtlsneng->fullname."</option>";
                    }
            ?>

                    <option value="">--- Select Employee Name ---</option>
                  <?php
                    $cstqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                    while ($getcst = mysqli_fetch_object($cstqr)) {
                      echo "<option value='".$getcst->id."'>".$getcst->fullname."</option>";
                    }
                  ?>
			   
			   </select>
			</div>
			</div>
			
			<div class="col-lg-4 col-md-4">
                <div class="form-group">
                  <label for="trgcst_date" style="color: #bb7614;">Target Date</label>
                  <div class='input-group date' id='datetimepicker2'>
                    <input type="text" name="trgcst_date" id="trgcst_date" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php if(isset($_GET['cstid'])){ echo $fetchas->trgcst_date; } ?>">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div>
                </div>
              </div>
			 
                  <div class="col-lg-4">
                    <div class="form-group">
                    <label for="tstrq" style="color: #bb7614;">Testing Required or Not</label>
                    <select name="tstrq" id="tstrq" class="form-control" autocomplete="off">
                         <?php
                      if (isset($_GET['cstid'])) {
                        echo '<option value="'. $fetchas->tstrq . '">' . $fetchas->tstrq .'</option>';
                      }
                    ?>
                     <option value="">--- Select ---</option>
                      <option value="Yes">Yes</option>
                      <option value="No">No</option>
                    </select>
                    </div>
                  </div>
            
		
			<div id="hi">
			<div class="col-lg-4 col-sm-4 ">
			<div  class="form-group">
			<label for="test_by_id" style="color: #bb7614;">Testing Name</label>
			   <select class="form-control" id="test_by_id" name="test_by_id">
           <?php if(isset($_GET['cstid'])){ 

                    echo $tstengid = $fetchas->test_by_id;
                      $tstengqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$tstengid'");
                      $gttsteng = mysqli_fetch_object($tstengqr);
                      echo "<option value='".$gttsteng->id."'>".$gttsteng->fullname."</option>";
                    }
            ?>
			   <option value="">--- Select Employee Name ---</option>
			   <?php
			     $tstqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status` = '1' ORDER BY `fullname` ASC");
				 while($gettst= mysqli_fetch_object($tstqr)){
					 echo "<option value='".$gettst->id."'>".$gettst->fullname."</option>";
				 }
			   
			   ?>
			   
			   </select>
			</div>
			</div>
			<div class="col-lg-4 col-md-4 ">
                <div class="form-group">
                  <label for="trgtst_date" style="color: #bb7614;">Target Date</label>
                  <div class='input-group date' id='datetimepicker3'>
                    <input type="text" name="trgtst_date" id="trgtst_date" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php if(isset($_GET['cstid'])){ echo $fetchas->trgtst_date; } ?>">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div>
                </div>
              </div>
			
			</div>

			</div>
			<br><br>
			
			<div class="col-lg-12">
				 
  	            <input type="submit" name="<?php if(isset($_GET['cstid'])) { echo "upusrsbmt"; } else { echo "usrsbmt" ;} ?>" id="usrsbmt" value="<?php if(isset($_GET['cstid'])) { echo "Re-Assign"; } else { echo "Assign" ;} ?>" class="btn btn-success mr-2 tb" style="float:right;">

  				</div>
				
				</form>
	 </div>
        <!-- /.row -->
				</div>
    <!-- /#page-wrapper -->
 
    </div>
    <!-- /#wrapper -->      

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>
 </body>		  
	</html>