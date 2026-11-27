<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
   $history="-1";
?>
<?php 
if(isset($_POST['msgrsubmt'])){
$flwr_id=$_POST['flwr_id'];
$unqr_id= mysqli_real_escape_string($con, $_POST['unqr_id']);
$msgr_by = mysqli_real_escape_string($con, $_POST['msgr_by']);
 $folwr_msg= mysqli_real_escape_string($con, $_POST['folwr_msg']);
  $created_on = date('Y-m-d H:i:s');
 $insertqr= "INSERT INTO tend_testing_followup_rmsg (`fr_id`,`unique_id`,`rmsg_by`,`folw_rtn_msg`,`created_on`,`status`) VALUES ('$flwr_id','$unqr_id','$msgr_by','$folwr_msg','$created_on','1')";
  $sql = mysqli_query($con, $insertqr);
  if($sql){
$msg="Return Inserted Successfully";
}
else{ 
$msg = "Not Inserted";
}
}
?>

<?php 
if(isset($_POST['arvsubmt'])){
$flwr_id=$_POST['flwr_id'];
$recebyr = mysqli_real_escape_string($con, $_POST['recebyr']);;
$recivdtr =  $_POST['recivdtr'];
$updatef ="UPDATE tend_testing_return_flowup SET `r_rciveby`='$recebyr',`r_rcivedt`='$recivdtr',`is_arrive`='1' WHERE id=$flwr_id";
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

    <title>Add Testing : Suryam Group</title>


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
              <h4 class="page-header">Return Follow Up</h4>
              <?php
            $trid=$_GET['id'];
            $rtend_num = $_GET['tend_num'];
           
              $trqrf = mysqli_query($con, "SELECT * FROM `tend_testing` WHERE `status`='1'  AND `id`=".$trid);
              $fthtrqr = mysqli_fetch_object($trqrf);

               ?>
              <a href="tsupply.php?id=<?php echo $fthtrqr->id;?>&tend_num=<?php echo $fthtrqr->tndrnum; ?>" style="text-decoration: none;" class="btn btn-info btn-xs"><b>Supply</b></a>
               <a href="treturn.php?id=<?php echo $fthtrqr->id;?>&tend_num=<?php echo $fthtrqr->tndrnum; ?>" style="text-decoration: none;" class="btn btn-default btn-md active"><b>Return</b></a>
               <a href="ttesting_folwup.php?id=<?php echo $fthtrqr->id;?>&tend_num=<?php echo $fthtrqr->tndrnum; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>Testing</b></a>
               <a href="t_handover.php?id=<?php echo $fthtrqr->id;?>&tend_num=<?php echo $fthtrqr->tndrnum; ?>" style="text-decoration: none;" class="btn btn-success btn-xs"><b>Report Hand Over</b></a>
          	</div>
          	<!-- /.col-lg-12 -->
        	</div>
			  
          <!-- /.row -->
          <div class="row">
          <!-- Body Starts Here -->
            <span style="float:right;">
                  <a href="tfollowup.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a><br>
                </span>
						<div class="col-lg-12">
                 <?php
              // if(isset($_GET['msg'])) {
              //   $msg = $_GET['msg'];
              //  echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>";
              //   }
                ?>
					

              <div class="panel panel-default">
                <div class="panel-heading">
               
                 <span>
                <a href="addtreturn.php?id=<?php echo $fthtrqr->id;?>&tend_num=<?php echo $fthtrqr->tndrnum; ?>" style="text-decoration: none;" class="btn btn-success btn-xs"><b>ADD Return Follow Up</b></a>
          
									</span>
							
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
                          <th>Location</th>
                          <th>Returnable</th>
                          <th>Received By</th>
                          <th>Received Dt</th>
    					            <th>Operations</th>
    						</tr>
    					</thead>
                            
                      <tbody>
<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num`, x.*,y.`fullname`, x.`id` as r_id FROM `tend_testing_return_flowup` x, `mstr_emp` y WHERE x.`testingeng`= y.`id` AND x.`testingeng`='$_SESSION[ERP_SESS_ID]' AND x.tend_num ='$rtend_num' AND x.`status`='1'");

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
	        
			$tndrnum = mysqli_real_escape_string($con,$_GET['tndrnum']); // Prevent SQL-Injection

	   	$result = mysqli_query($con,"SELECT x.*,y.fullname FROM `tend_testing_return_flowup` x, `mstr_emp` y  WHERE x.`tend_num` LIKE '%$tend_num%' AND x.`testingeng`=y.`id` AND x.`testingeng`='$_SESSION[ERP_SESS_ID]' AND x.tend_num ='$rtend_num' AND x.`status`='1' ORDER BY X.`created_on` DESC");
    }

		else // For Normal
	  {

  $result = mysqli_query($con,"SELECT x.*, y.`fullname`, x.`id` as r_id FROM `tend_testing_return_flowup` x, `mstr_emp` y  WHERE x.`testingeng`=y.`id` AND x.`testingeng`='$_SESSION[ERP_SESS_ID]' AND x.tend_num ='$rtend_num' AND x.`status`='1' ORDER BY x.`created_on` DESC limit $start,$limit");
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
                <td><?php echo $fetch->smpnamer; ?></td>
                <td><?php echo $fetch->disptdtr; ?></td>
                <td><?php echo $fetch->sstrr; ?></td>
                <td><?php echo $fetch->dcktnor; ?></td>
                <td><?php echo $fetch->loctin; ?></td>
                <td><?php echo $fetch->rtnabr; ?></td>
                <td><?php echo $fetch->r_rciveby; ?></td>
                <td><?php echo $fetch->r_rcivedt; ?></td>
                <td><button type="button" class="btn btn-danger btn-xs" name="followupr" id="followupr<?php echo $fetch->r_id; ?>" style="margin-right:5px;float: right;">Follow up</button></td>
							</tr>
<script>
// This Script is Dynamic Hide/Show for "Tracking Report" Table.
$(document).ready(function(){
    $("#frdetail<?php echo $fetch->r_id; ?>").hide();
  $("#followupr<?php echo $fetch->r_id; ?>").click(function(){
    $("#frdetail<?php echo $fetch->r_id; ?>").show();
  });
  $("#frmessage<?php echo $fetch->r_id; ?>").click(function(){
    $("#frdetail<?php echo $fetch->r_id; ?>").hide();
  });
});
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $("#msgf_r<?php echo $fetch->r_id; ?>").hide();
     $("#ttr<?php echo $fetch->r_id; ?>").hide();
     $("#uur<?php echo $fetch->r_id; ?>").hide();
    $("#msgrsubmt<?php echo $fetch->r_id; ?>").hide();
    $("#arvsubmt<?php echo $fetch->r_id; ?>").hide();

    $("#msgsbmttfl<?php echo $fetch->r_id; ?>").click(function(){
       $("#msgf_r<?php echo $fetch->r_id; ?>").show();
       $("#msgrsubmt<?php echo $fetch->r_id; ?>").show();
       $("#ttr<?php echo $fetch->r_id; ?>").hide();
        $("#uur<?php echo $fetch->r_id; ?>").hide();
        $("#arvsubmt<?php echo $fetch->r_id; ?>").hide();

    });

    $("#arrive<?php echo $fetch->r_id; ?>").click(function(){
       $("#msgf_r<?php echo $fetch->r_id; ?>").hide();
        $("#msgrsubmt<?php echo $fetch->r_id; ?>").hide();
        $("#ttr<?php echo $fetch->r_id; ?>").show();
        $("#uur<?php echo $fetch->r_id; ?>").show();
         $("#arvsubmt<?php echo $fetch->r_id; ?>").show();
      });
  });
</script>
  
<script>

 $(document).ready(function(){

$("#recivdtr<?php echo $fetch->r_id; ?>").datepicker({



dateFormat:"yy-mm-dd",

});

});

</script>
       

                              <tr> 
                      <td colspan='12'>
                      <table class="table table-striped" id="frdetail<?php echo $fetch->r_id; ?>" border='5' bordercolor="darkred">
                        <tr>

                        <td colspan='6'>

                        <form name="followup" method="post">
                      <input type="hidden" name="flwr_id" value="<?php echo $fetch->id; ?>"> 
                        <input type="hidden" name="unqr_id" value="<?php echo $fetch->unique_id; ?>"> 
                         <input type="hidden" name="msgr_by" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"> 


                        <div class="col-lg-12">

                                            <div id="msgf_r<?php echo $fetch->r_id; ?>" class="col-lg-4">

                                              <div class="form-group">

                                                <label for="follow_msg">Message</label>

                        <textarea name="folwr_msg" id="folwr_msg" class="form-control" rows="3"></textarea>

                      </div>

                        </div>
        
                      <div id="ttr<?php echo $fetch->r_id; ?>" class="col-lg-4">
                       <div class="form-group">
                         <label for="recebyr">Receive By</label>
                         <input type="text" name="recebyr" id="recebyr" class="form-control" placeholder="Receive By" value="" autocomplete="off">
                       </div>
                      </div>
                       <div id="uur<?php echo $fetch->r_id; ?>" class="col-lg-4">
                       <div class="form-group">
                         <label for="recivdtr">Received Date</label>
                           
                         <input type="text" name="recivdtr" id="recivdtr<?php echo $fetch->r_id; ?>" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off">
                        
                        </div>
                       </div>
                       <input type="Submit" name="msgrsubmt" id="msgrsubmt<?php echo $fetch->r_id; ?>" value="Submit" class="btn btn-danger mr-2" style="margin-top:35px;">
                    <input type="Submit" name="arvsubmt" id="arvsubmt<?php echo $fetch->r_id; ?>" value="Update" class="btn btn-danger mr-2" style="margin-top:20px;">
                      </div>
                  
                    <br><br>
 <?php if($fetch->is_arrive == 0) {?>                     
 <input type="button" name="msgsbmttfl" id="msgsbmttfl<?php echo $fetch->r_id; ?>" value="Update" class="btn btn-success mr-2" style="margin-top:5px;">
  <input type="button" name="arrive" id="arrive<?php echo $fetch->r_id; ?>" value="Arrive" class="btn btn-success mr-2" style="margin-top:5px;">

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
                        <th><button id="frmessage<?php echo $fetch->r_id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
                        <th></th>

                        </tr>
                        
    
<?php   
$qryfolwpr = mysqli_query($con, "SELECT x.*, y.fullname, DATE(x.created_on) as cdate FROM `tend_testing_followup_rmsg` x, `mstr_emp` y where x.rmsg_by = y.id AND `fr_id` =". $fetch->id." ORDER BY `id` DESC");



              

$p = 1;

 while($fch_rflwup = mysqli_fetch_object($qryfolwpr))

    {

?>   

                        <tr> 
                        <td><?php echo $p; ?></td> 
                        <td ><?php echo $fch_rflwup->cdate; ?></td>
                        <td><?php echo $fch_rflwup->fullname; ?></td>
                        <td><?php echo $fch_rflwup->folw_rtn_msg; ?></td>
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
