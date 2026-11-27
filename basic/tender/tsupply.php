<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
   $history="-1";
?>
<?php 
if(isset($_POST['msgsubmt'])){
$flw_id=$_POST['flw_id'];
$unq_id= mysqli_real_escape_string($con, $_POST['unq_id']);
$msg_by = mysqli_real_escape_string($con, $_POST['msg_by']);
 $folw_msg= mysqli_real_escape_string($con, $_POST['folw_msg']);
  $created_on = date('Y-m-d H:i:s');
 $insertqr= "INSERT INTO tend_testing_followupmsg(`f_id`,`unique_id`,`msg_by`,`folw_msg`,`created_on`,`status`) VALUES ('$flw_id','$unq_id','$msg_by','$folw_msg','$created_on','1')";
  $sql = mysqli_query($con, $insertqr);
  if($sql){
$msg="Inserted Successfully ";
}
else{ 
$msg = "Not Inserted";
}
}
?>
<?php 
if(isset($_POST['arvsubmt'])){
$flw_id=$_POST['flw_id'];
$receby = mysqli_real_escape_string($con, $_POST['receby']);
$recivdt =  $_POST['recivdt'];
$updatef ="UPDATE tend_testing_matrial_sflowup SET `receby`='$receby',`recivdt`='$recivdt',`is_arrive`='1' WHERE id=$flw_id";
$updsql = mysqli_query($con, $updatef);
if($updsql){
  $msg="Successfully Update";
}  
else{
$msg="Not Update";
}
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Testing follow up : Suryam Group</title>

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
         <script src="../js/bootstrap.min.js"></script>
          <link rel="shortcut icon" href="../images/favicon.png" />

              <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
        <link href = "https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css"

         rel = "stylesheet"/>

      <script src = "https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
    
<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
    <script>
    $(document).ready(function() { 
      startclock ();
    })
    </script>

    <script>
      $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();
      });
    </script>

    <style>
      .tooltip-inner {
        background-color: #0c967c;
      }
    </style>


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
              <?php if(isset($msg)) { echo $msg; } ?>
              <h4 class="page-header">Supply Follow Up</h4>

              <?php 
              $tid=$_GET['id'];
              //echo "$tid";
               $tend_num = $_GET['tend_num'];
              // echo "$tend_num";
              $tstqrf = mysqli_query($con, "SELECT * FROM `tend_testing` WHERE `status`='1'  AND `id`=".$tid);
              $fthtstqr = mysqli_fetch_object($tstqrf);
               ?>
               <a href="tsupply.php?id=<?php echo $fthtstqr->id;?>&tend_num=<?php echo $fthtstqr->tndrnum; ?>" style="text-decoration: none;" class="btn btn-default btn-md active"><b>Supply</b></a>
               <a href="treturn.php?id=<?php echo $fthtstqr->id;?>&tend_num=<?php echo $fthtstqr->tndrnum; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Return</b></a>
               <a href="ttesting_folwup.php?id=<?php echo $fthtstqr->id;?>&tend_num=<?php echo $fthtstqr->tndrnum; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>Testing</b></a>
               <a href="t_handover.php?id=<?php echo $fthtstqr->id;?>&tend_num=<?php echo $fthtstqr->tndrnum; ?>" style="text-decoration: none;" class="btn btn-success btn-xs"><b>Report Hand Over</b></a>
          	</div>

          	<!-- /.col-lg-12 -->
        	</div>
			  
          <!-- /.row -->
          <div class="row">
          <!-- Body Starts Here -->
            <span style="float:right;">
                  <a href="tfollowup.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                </span>

						<div class="col-lg-12">

              <div class="panel panel-default">
                <div class="panel-heading">
               
                 <span>
                <a href="addtsupply.php?id=<?php echo $fthtstqr->id;?>&tend_num=<?php echo $fthtstqr->tndrnum; ?>" style="text-decoration: none;" class="btn btn-success btn-xs"><b>ADD Supply Follow Up </b></a>
									</span>
					
                  <br>
								</div>

                <!-- /.panel-heading -->
                <div class="panel-body">
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
    										<tr>
    											<th>#</th>
                          <th>Tender Number</th>
    											<th>Sample Name</th>
                          <th>Dispatch Dt</th>
                          <th>Tr</th>
                          <th>Docket No.</th>
                          <th>Lab</th>
                          <th>Returnable</th>
                          <th>Received By</th>
                          <th>Received Dt</th>
    											<th>Operations</th>
    										</tr>
    									</thead>
                            
                      <tbody>
<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num`, x.*,y.`fullname`, x.`id` as t_id FROM `tend_testing_matrial_sflowup` x, `mstr_emp` y WHERE x.`testfeng`= y.`id` AND x.`testfeng`='$_SESSION[ERP_SESS_ID]' AND x.tend_num ='$tend_num' AND x.`status`='1'");

    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
    //echo $total_pages;
	
    $limit = 15;                                 // How many items to show per page
    
	
	if(isset($_GET['page'])) {
		$page = $_GET['page'];
	} else {
		$page = 0;
	}
	
    if($page) 
        $start = ($page - 1) * $limit;          // First item to display on this page
    else
        $start = 0;                             // If no page var is given, set start to 
   
   
    /* Setup page vars for display. */
    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
    $prev = $page - 1;                          // Previous page is page - 1
	
    $first_number = $prev+1;                    // Mid Portion 
	  $showing_limit = $first_number+2;           // Pagination
	
    $next = $showing_limit + 1;            		// Next page is page + 1
	
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
		// Previous button
    if ($page > 1) 
		{
			$pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
			$pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
		}
    else
 		{
    	$pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
    	$pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;";
 		}
		
		
		if ($page > $last_number)
		{
		  for($i = $last_number; $i <= $last_number+2; $i++)
    	{
        $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
			}
		}
		
		else
		  {
		    for($i = $first_number; $i <= $showing_limit; $i++)
        {
          $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
			  }
		  }
		
      // Next button
      if ($page < $last_number)
	     {
          $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
	    $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
	     }
      else
			{
      	$pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
	    	$pagination.= "<span class=\"disabled\">Last »|</span>";
	    }
		
      
	   $pagination.= "</div>\n";       
    }
	
		if(isset($_GET['tndrnum'])) // For Search
    {
	        
			$tend_num = mysqli_real_escape_string($con,$_GET['tend_num']); // Prevent SQL-Injection

	   	$result = mysqli_query($con,"SELECT x.*,y.fullname FROM `tend_testing_matrial_sflowup` x, `mstr_emp` y  WHERE x.`tend_num` LIKE '%$tend_num%' AND x.`testfeng`=y.`id` AND x.`testfeng`='$_SESSION[ERP_SESS_ID]' AND x.tend_num ='$tend_num' AND x.`status`='1' ORDER BY X.`created_on` DESC");
    }

		else // For Normal
	  {

  $result = mysqli_query($con,"SELECT x.*, y.`fullname`, x.`id` as t_id FROM `tend_testing_matrial_sflowup` x, `mstr_emp` y  WHERE x.`testfeng`=y.`id` AND x.`testfeng`='$_SESSION[ERP_SESS_ID]' AND x.tend_num ='$tend_num' AND x.`status`='1' ORDER BY x.`created_on` DESC limit $start,$limit");
   
	  }
				  
		$total_results = mysqli_num_rows($result);
		
		if($total_results == 0) // Set For Record Not Found
		{
			$Error_message="NO RECORDS FOUND";
		}
	 
		$i=$start;
    while($fetch=mysqli_fetch_object($result))
	  {
?>
              <tr>
			    <td><?php echo $i; ?></td>
                <td><?php echo $fetch->tend_num; ?></td>
                <td><?php echo $fetch->smpname; ?></td>
                <td><?php echo $fetch->disptdt; ?></td>
                <td><?php echo $fetch->sstr; ?></td>
                <td><?php echo $fetch->dcktno; ?></td>
                <td><?php echo $fetch->slab; ?></td>
                <td><?php echo $fetch->rtnab; ?></td>
                <td><?php echo $fetch->receby;  ?></td>
                <td><?php echo $fetch->recivdt; ?></td>
                <td>
                   <button type="button" class="btn btn-danger btn-xs" name="followup" id="followup<?php echo $fetch->t_id; ?>" style="margin-right:5px;float: right;">Follow up</button>
                </td>
							</tr>
 <script>
// This Script is Dynamic Hide/Show for "Tracking Report" Table.
$(document).ready(function(){
    $("#fdetail<?php echo $fetch->t_id; ?>").hide();
  $("#followup<?php echo $fetch->t_id; ?>").click(function(){
    $("#fdetail<?php echo $fetch->t_id; ?>").show();
  });
  $("#fmessage<?php echo $fetch->t_id; ?>").click(function(){
    $("#fdetail<?php echo $fetch->t_id; ?>").hide();
  });
});
</script>
<script type="text/javascript">
  $(document).ready(function(){
    $("#msgf<?php echo $fetch->t_id; ?>").hide();
     $("#tt<?php echo $fetch->t_id; ?>").hide();
     $("#uu<?php echo $fetch->t_id; ?>").hide();
    $("#msgsubmt<?php echo $fetch->t_id; ?>").hide();
    $("#arvsubmt<?php echo $fetch->t_id; ?>").hide();

    $("#msgsbmttfl<?php echo $fetch->t_id; ?>").click(function(){
       $("#msgf<?php echo $fetch->t_id; ?>").show();
       $("#msgsubmt<?php echo $fetch->t_id; ?>").show();
       $("#tt<?php echo $fetch->t_id; ?>").hide();
        $("#uu<?php echo $fetch->t_id; ?>").hide();
        $("#arvsubmt<?php echo $fetch->t_id; ?>").hide();

    });

    $("#arrive<?php echo $fetch->t_id; ?>").click(function(){
       $("#msgf<?php echo $fetch->t_id; ?>").hide();
        $("#msgsubmt<?php echo $fetch->t_id; ?>").hide();
        $("#tt<?php echo $fetch->t_id; ?>").show();
        $("#uu<?php echo $fetch->t_id; ?>").show();
         $("#arvsubmt<?php echo $fetch->t_id; ?>").show();
      });
  });
</script>
   

  <script>

 $(document).ready(function(){

$("#recivdt<?php echo $fetch->t_id; ?>").datepicker({



dateFormat:"yy-mm-dd",

});

});

</script>
       
                               <tr> 
                      <td colspan='12'>
                      <table class="table table-striped" id="fdetail<?php echo $fetch->t_id; ?>" border='5' bordercolor="darkred">
                        <tr>

                        <td colspan='6'>

                        <form name="followup" method="post">
                      <input type="hidden" name="flw_id" value="<?php echo $fetch->id; ?>"> 
                        <input type="hidden" name="unq_id" value="<?php echo $fetch->unq_code; ?>"> 
                         <input type="hidden" name="msg_by" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"> 


                        <div class="col-lg-12">

                                            <div id="msgf<?php echo $fetch->t_id; ?>" class="col-lg-4">

                                              <div class="form-group">

                                                <label for="follow_msg">Message</label>

                        <textarea name="folw_msg" id="folw_msg" class="form-control" rows="3"></textarea>

                      </div>

                        </div>
        
                      <div id="tt<?php echo $fetch->t_id; ?>" class="col-lg-4">
                       <div class="form-group">
                         <label for="receby">Receive By</label>
                         <input type="text" name="receby" id="receby" class="form-control" placeholder="Receive By" value="" autocomplete="off">
                       </div>
                      </div>
                       <div id="uu<?php echo $fetch->t_id; ?>" class="col-lg-4">
                       <div class="form-group">
                         <label for="recivdt">Received Date</label>
                       
                         <input type="text" name="recivdt" id="recivdt<?php echo $fetch->t_id; ?>" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off">
                         
                       </div>
                      </div>
                         <input type="Submit" name="msgsubmt" id="msgsubmt<?php echo $fetch->t_id; ?>" value="Submit" class="btn btn-danger mr-2" style="margin-top:35px;">
                    <input type="Submit" name="arvsubmt" id="arvsubmt<?php echo $fetch->t_id; ?>" value="Update" class="btn btn-danger mr-2" style="margin-top:20px;">           

                    </div>
                    <br><br>
 <?php if($fetch->is_arrive == 0) {?>                     
 <input type="button" name="msgsbmttfl" id="msgsbmttfl<?php echo $fetch->t_id; ?>" value="Update" class="btn btn-success mr-2" style="margin-top:5px;">
  <input type="button" name="arrive" id="arrive<?php echo $fetch->t_id; ?>" value="Arrive" class="btn btn-success mr-2" style="margin-top:5px;">

<?php } else{?>
  
<?php } ?>

                        </form>
                        </td>
                        </tr>
                        <tr> 
                        <th>#</th> 
                        <th>Creation Date</th>
                         <th>Message By</th>
                        <th>Message</th> 
                        <th><button id="fmessage<?php echo $fetch->t_id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
                        <th></th>

                        </tr>
                        
    
<?php   
$qryfolwp = mysqli_query($con, "SELECT x.*, y.fullname, DATE(x.created_on) as cdate FROM `tend_testing_followupmsg` x, `mstr_emp` y where x.msg_by = y.id AND `f_id` =". $fetch->id." ORDER BY `id` DESC");



              

$p = 1;

 while($fch_flwup = mysqli_fetch_object($qryfolwp))

    {

?>   

                        <tr> 
                        <td><?php echo $p; ?></td> 
                        <td ><?php echo $fch_flwup->cdate; ?></td>
                         <td><?php echo $fch_flwup->fullname; ?></td>
                        <td><?php echo $fch_flwup->folw_msg; ?></td>
                        <td></td>
                        <td>&nbsp;</td>                       
                        </tr> 

                        

 <?php $p++; }  ?> 

                        </table> 

                      </td>     

                    </tr> 
										 
               
                 

<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
    }
?>
            </tbody>
        </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['tend_num']))
    {
   echo $pagination;
    } 
?>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>							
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
