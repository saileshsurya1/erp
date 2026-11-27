<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
?>
<!DOCTYPE html>
<html lang="en">
<head>	
	<meta charset="utf-8">        
	<meta http-equiv="X-UA-Compatible" content="IE=edge">        
	<meta name="viewport" content="width=device-width, initial-scale=1">        
	<title>Manage Job Description : Suryam Group</title>        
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
	<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->        <!--[if lt IE 9]>        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>        <![endif]-->				 <!-- jQuery -->        
	<script src="../js/jquery.min.js"></script>        
	<!-- Bootstrap Core JavaScript -->        
	<script src="../js/bootstrap.min.js"></script>				
	<!-- DATETIMEPICKER CDNs -->		
	<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>		
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>		
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">		
	<!-- DATETIMEPICKER CDNs -->				
	<link rel="shortcut icon" href="../images/favicon.png" />
	<!--Clock-->
	<script src="../js/clock.js" type="text/javascript"></script>
	<!--//Clock-->
	<script>
	$(document).ready(function() {   startclock ();})
</script>
<script>      
$(function () {$('#datepicker1').datetimepicker({format:'YYYY-MM-DD',});});</script>
<script>  
$(function () {        
$('#datepicker2').datetimepicker({
	format:'YYYY-MM-DD',        
});      
	});
</script>
<script type="text/javascript">
    $(function () {
        $("#salcomp").change(function () {
            if ($(this).val() !== "") {
                $("#cltrckfname").show();
            } else {
                $("#cltrckfname").hide();
            }
        });
    });
</script>
<script type="text/javascript">
    $(function () {
        $("#salcomp").change(function () {
            if ($(this).val() !== "") {
                document.getElementById("submitdt").style.position = "absolute";
            } 
        });
    });
</script>
</head>
<body>   
	<div id="wrapper">   	
		<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">               			   
		<?php require_once('../header.php'); // include Header Portion ?>               			   
		<?php require_once('../menu.php'); // include Menu Portion ?>                          
		</nav>        
		<div id="page-wrapper">        	            
			<div class="row">                    
				    <div class="col-lg-12">                        
					<h4 class="page-header">Manage Salary Component</h4>
					</div>                    
					<!-- /.col-lg-12 -->            
			</div>            
			<div class ="row">            	
					<div class="col-lg-12">            
						<div class="panel panel-default">            	
							<div class="panel-heading" style="height: 60px;">                    
								<?php 
								$cntt = mysqli_query($con, "SELECT COUNT(*) AS `count` FROM `hr_mstr_grade`");
								//mysqli_num_rows($cnt)
								$cntdtaa = mysqli_fetch_array($cntt);
								$dataa = $cntdtaa['count'];
								//echo $dataa;
								
								$cnt = mysqli_query($con, "SELECT COUNT(*) AS `count` FROM `hr_mstr_sal_component`");
								//mysqli_num_rows($cnt)
								$cntdta = mysqli_fetch_array($cnt);
								$data = $cntdta['count'];
								//echo $data;
								//$row = mysql_fetch_assoc($cnt);
								//$count = $row['num'];
								
								$grd_cnt = mysqli_query($con, "SELECT * FROM `hr_mstr_grade` WHERE `status`='1'");
								
								$sal_compnt_cnt = mysqli_query($con, "SELECT * FROM `hr_mstr_sal_component` WHERE `status`='1'");
								if((mysqli_num_rows($sal_compnt_cnt) > 0) && $dataa == $data) { 
								?>	
								<span><a href="addsalcompnt.php?id='type'" style="text-decoration:none;" class="btn btn-info btn-xs"><b>REVISE SALARY COMPONENT</b></a></span>
								<?php } else if(mysqli_num_rows($grd_cnt) > 0 && $dataa !== $data) {?>
								<span><button onClick='javascript:location.href="addsalcompnt.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD SALARY COMPONENT</button></span>
								<?php } ?>								
							</div>			
										<!-- panel heading ends--><div class="panel-body">	
										<div class="table-responsive">
											<table class="table table-striped">								 		
											<thead> 											
											<tr> 												
											<th>#</th>
											<th>Date</th>	
											<th>Operation</th>
											</tr> 										
											</thead> 										 
											<tbody>										 	
											<?php // pagination
			$query = mysqli_query($con , "SELECT COUNT(DISTINCT unique_id) as num from hr_mstr_sal_component_copy where status ='1'");
			$pages = mysqli_fetch_array($query);
			$pages = $pages['num'];
			
$limit = 30;



 if (isset($_GET['page']))

  {

  	$page = $_GET['page'];

  } else {

  	$page = 0;

  }

  if($page) 

        $start = ($page - 1) * $limit;

    else

        $start = 0;

    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.

    $prev = $page - 1;                          // Previous page is page - 1

	

	$first_number = $prev+1;                    // Mid Portion 

	$showing_limit = $first_number+2;           // Pagination

	

    $next = $showing_limit + 1;            		// Next page is page + 1

	

    $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.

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
				  $result = mysqli_query($con,"SELECT * FROM `hr_mstr_sal_component_copy` WHERE `status` = '1' GROUP BY `unique_id` ORDER BY `created_on` DESC limit $start,$limit");
                   
                  $total_results = mysqli_num_rows($result);							
                  if($total_results == 0) // Set For Record Not Found 						
                  {	$Error_message="NO RECORDS FOUND.";	}			
                  $i=$start;				    
                  while($fetch=mysqli_fetch_object($result)){?>
                  <tr> 																						
                  <td><?php echo $i; ?></td> 
				  <td><?php echo $fetch->created_on; ?></td>
				  <td><a href="viewsalcomp.php?uid=<?php echo $fetch->unique_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                  </td>						
                  </tr> 
				  <?php $i++; } ?>
				  <?php //Error Message For Record Not Found.  
				if(isset($Error_message))    
				{  
				echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";    
				}?>                                        
				
			<?php //Displaying Pagination. 
			 if(!isset($_GET['frmdate']))    
			 { echo $pagination; }?>										 
		    </tbody>								 										 	
			</table>								 
			</div>								
			<!-- /.table-responsive -->															
			</div>							
			<!-- panel body ends-->                       
			</div>                
			</div>            
			</div><!-- /row ends here -->        
			</div>        
			<!-- /#page-wrapper -->
			<?php require_once('../footer.php'); ?>   
			</div>
			<!-- /#wrapper --> <!-- Metis Menu Plugin JavaScript -->        
			<script src="../js/metisMenu.min.js"></script>        
			<!-- Custom Theme JavaScript -->        
			<script src="../js/startmin.js"></script>
			</body>
			</html>