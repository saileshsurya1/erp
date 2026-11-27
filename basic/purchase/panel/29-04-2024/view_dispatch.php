<?php require_once('../../auth.php'); ?>

 <!-- authadmin.php Set This Page For Only Admin Accessible --> 

<?php require_once('../../config.php'); ?>



<!-- <?php

// if(isset($_GET['id'])) // Delete query

// {

// $id = $_GET['id'];

// $del="UPDATE `prj_dispatch` SET `status`='0' WHERE `id`=".$id;





// $delsql = mysqli_query($con , $del);

// if($sql) { $msg="Dispatch Order Deleted Successfully."; }

// }

?> -->



<?php



if(isset($_POST['sbmtdisptch'])){



    $dispatch_id = $_POST['dispatch_id'];



    $currnt_pos_date = $_POST['currnt_pos_date'];

    $currnt_postion = mysqli_real_escape_string($con, $_POST['currnt_postion']);



 $created_on = date('Y-m-d H:i:s');







$sql = mysqli_query($con, "INSERT INTO `prj_dispatch_updates`(`dispatch_id`,`ref_unq_id`, `currnt_pos_date`, `currnt_postion`, `created_on`, `status`) VALUES ('0','$dispatch_id', '$currnt_pos_date', '$currnt_postion', '$created_on', '1')" );





$last_id = mysqli_insert_id($con);





//echo $last_id;

if($sql){

include_once('mtrlmvmntupdatentfcn.php'); 



$msg="Updated Current Position Successfully.";





}

else{ 

$msg = "Current Position Already Added.";

}









}

 ?>



<?php

if(isset($_POST['arrivedisptch'])){



        $dispatch_id = $_POST['dispatch_id'];

$rspnb_prsn_id = $_POST['rspnb_prsn_id'];

    $currnt_pos_date = $_POST['currnt_pos_date'];

    $currnt_postion = mysqli_real_escape_string($con, $_POST['currnt_postion']);



 $created_on = date('Y-m-d H:i:s');







$sql = mysqli_query($con, "INSERT INTO `prj_dispatch_updates`(`dispatch_id`,`ref_unq_id`, `currnt_pos_date`, `currnt_postion`, `created_on`, `status`) VALUES ('0','$dispatch_id', '$currnt_pos_date', '$currnt_postion', '$created_on', '1')" );

$last_id = mysqli_insert_id($con);

if($sql){



    $upsql = mysqli_query($con, "UPDATE `prj_dispatch` SET `arrval_date` = '$currnt_pos_date',`arrvl_flag` = '1' WHERE `unique_id`='".$dispatch_id."'");





     $sel = mysqli_query($con, "SELECT * FROM `prj_dispatch` WHERE `unique_id` = $dispatch_id");

        while($ftch = mysqli_fetch_object($sel)){

//$prsn_id = $_SESSION['ERP_SESS_ID'];

    $ordr_dt = $ftch->ordr_dte;

    $suplr_name_id = $ftch->suplr_name_id;

	$org_name_id = $ftch->org_name_id;

    $inv_no = $ftch->inv_no;

    $godwn_id = $ftch->godwn_id;

    $dispatch_cntact_no = $ftch->dsptch_to_cntct_no;

    $unique_id = date('Ymdhis');

    $created_on = date('Y-m-d H:i:s');
    
    

     $last_id_qry = mysqli_query($con,"SELECT `mrn_no` FROM `prj_mrn` WHERE `godwn_id` = ".$godwn_id." AND `status` = '1' order by `id` DESC limit 1");

              $count = mysqli_num_rows($last_id_qry);

               

               if($count >= 1) {

              $chck_mrn_no = mysqli_fetch_object($last_id_qry);

              $mrn_no = $chck_mrn_no->mrn_no+1;

               } else {

              $mrn_no = 1;

               }
               

	
	$gt_mnth=date('m', strtotime($ordr_dt));
	if($gt_mnth<=3) {
	$gt_yearzz = date('Y', strtotime($ordr_dt));
	$gt_year=$gt_yearzz-1;
	}else{
	$gt_year=date('Y', strtotime($ordr_dt));	
	}
$result = mysqli_query($con,"SELECT `id` FROM `prj_mrn` WHERE `status`='1' AND `suplr_name_id`=" . $suplr_name_id. " AND `inv_no` = '" .$inv_no."' AND YEAR(`ordr_dt`) = '".$gt_year."'");
        $cnt1 = mysqli_num_rows($result);
   if($cnt1==0){

    $ins_qry = mysqli_query($con,"INSERT INTO `prj_mrn`(`createdby_id`,`ordr_dt`, `suplr_name_id`, `inv_no`, `godwn_id`, `rspnb_prsn_id`,  `dispatch_cntact_no`, `arrival_dte`,`mrn_attachment`, `mrn_status`,`mrn_no`,`mrn_dte` ,`created_on`, `unique_id`,`is_supplier_assign`, `status`,`is_cancel`,`cancel_by`,`cancel_date`) VALUES ('0','$ordr_dt', '$suplr_name_id', '$inv_no', '$godwn_id', '0', '$dispatch_cntact_no', '$currnt_pos_date','', '0','$mrn_no','0000-00-00' ,'$created_on', '$dispatch_id','0', '1','0','0','0000-00-00')");
    

		}
    }

}

if($sql){





include_once('mtrlmvmntupdatentfcn.php'); 

$msg="Dispatch Items Reached Successfully.";





}





else{ 

$msg = "Dispatch Items Already Reached.";

}



}



 ?>

<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Manage Dispatch Order : Suryam Group</title>

  <!-- Bootstrap Core CSS -->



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







        <script src="../../js/jquery.min.js"></script>



        <!-- Bootstrap Core JavaScript -->



        <!-- <script src="../js/bootstrap.min.js"></script> -->





 <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>



        <!-- DATETIMEPICKER CDNs -->



        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>



        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>



       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>



     



        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">



        <!-- DATETIMEPICKER CDNs -->

    



        <link rel="shortcut icon" href="images/favicon.png" />



        <!--Clock-->



        <script src="../../js/clock.js" type="text/javascript"></script>



<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>



<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>







<script>

$(document).ready(function() { 

  startclock ();

})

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

                        <h4 class="page-header">Manage Transit Details</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>



                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

			<?php if(isset($msg)) { echo "<i style=color:#D71313;>".$msg."</i>"; } ?>		

					<div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                                <span><button onClick='javascript:location.href="dispatch.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD TRANSIT DETAILS</button> 

                                     <a href="view_dispatch.php" class="btn btn-default btn-md active">Pending</a>  

                                    <a href="compltd_dispatch.php" class="btn btn-info btn-xs">Completed</a>  

								</span>

								<a style="float:right; padding-left:10px;" href="pend_dispatchdownld_reprt.php" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-xl" style="color:#28c76f;"></i></a>

								<span style="float:right;">

								<form name='search' method='get'>

									<input type='text' name='project_name' placeholder='Search' autocomplete='off' style="width:115px;" required>

									<input type='submit' value='Search' class="btn btn-success btn-xs">

								</form>

								</span> 


							<?php if(isset($_GET['project_name']))	{ // Show Only if Search Action Performed ?>

								<span style="float:right; padding-right:10px;">

								<button onClick='javascript:location.href="view_dispatch.php"' class="btn btn-primary btn-xs">Refresh</button>

								</span> 

							<?php } ?>

								

                            </div>

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped">

                                        <thead> 

											<tr> 

												<th>Sl.no</th>

                                                <th>Dispatch Date</th>

												<th>Invoice No.</th>

                                                <th>Supplier Name</th>

                                                <th>Project Name</th>

												<th>Godown Name</th>

                                                <th>Operations</th>  

											</tr> 

										</thead> 

                                        <tbody>





<?php

// Pagination

    

    $query = mysqli_query($con, "SELECT COUNT(*) as `num` FROM (SELECT DISTINCT(x.`unique_id`) FROM `prj_dispatch` x,`prj_supplier` y, `prj_project` z WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`status`='1' AND x.`arrvl_flag`= '0' GROUP BY x.`unique_id`) as  z");

    $total_pages = mysqli_fetch_array($query);

    $total_pages = $total_pages['num'];

	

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

				if(isset($_GET['project_name'])) // For Search

					{

	        	$project_name = mysqli_real_escape_string($con,$_GET['project_name']); // Prevent SQL-Injection

			  

			    //$result = mysqli_query($con,"SELECT DISTINCT(x.unique_id), x.*,y.`supplier_name`,z.`pname`,a.`organisation` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a WHERE (y.`supplier_name` LIKE '%$project_name%' OR z.`pname` LIKE '%$project_name%' ) AND x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id`AND x.`status`='1' AND x.`arrvl_flag`= '0' GROUP BY x.`unique_id` ORDER BY x.`id` DESC"); 

$result = mysqli_query($con,"SELECT DISTINCT(x.`unique_id`), x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b WHERE (y.`supplier_name` LIKE '%$project_name%' OR z.`pname` LIKE '%$project_name%' OR a.`organisation` LIKE '%$project_name%' OR b.`inventory_name` LIKE '%$project_name%') AND x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '0' GROUP BY x.`unique_id` ORDER BY x.`id` DESC"); 				

					}

				else // For Normal

					{



                //$test = "SELECT DISTINCT(x.unique_id),x.*,y.`supplier_name`,z.`pname`,a.`organisation` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`status`='1' AND x.`arrvl_flag`= '0' GROUP BY x.`unique_id` ORDER BY x.`id` DESC limit $start,$limit";

				$test = "SELECT DISTINCT(x.`unique_id`),x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '0' GROUP BY x.`unique_id` ORDER BY x.`id` DESC limit $start,$limit";

				$result = mysqli_query($con,$test); 





					



                

				

				}

					

		$total_results = mysqli_num_rows($result);

		if($total_results == 0) // Set For Record Not Found 

		{

			$Error_message="NO RECORDS FOUND.";

		}

	 

$i=$start; 

    while($fetchp=mysqli_fetch_object($result))

	    {

?>

	                                    <tr> 

												<td><?php echo $i; ?></td>

                                                <td><?php echo $fetchp->dispatch_date; ?></td> 

												<td><?php $fetqry = mysqli_query($con,"SELECT `inv_no` FROM `prj_dispatch` WHERE  `status`='1' AND `unique_id`=".$fetchp->unique_id);

while($fetres = mysqli_fetch_object($fetqry)){

    echo $fetres->inv_no."<br />";

}

                                                  ?></td>											

                                                <td><?php echo $fetchp->supplier_name;?></td>

                                                <td><?php echo $fetchp->pname;?></td>

                                                <td><?php echo $fetchp->inventory_name; ?></td>

												<td>

                                                    <a href="vw_dispatch.php?id=<?php echo $fetchp->unique_id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>

													<?php $dte  = date('Y-m-d'); 

													$result1 = mysqli_query($con,"SELECT emp_name FROM hr_employee_service_register WHERE department_id= '10' AND (addnl_lst_wrking_dt>'$dte' OR addnl_lst_wrking_dt = '0000-00-00' OR addnl_lst_wrking_dt!='$dte')");

													while($prfq=mysqli_fetch_object($result1)){

											$pr_no_ref[] = $prfq->emp_name;





													}		
$pr_no_ref[] = "769";


if (in_array($_SESSION['ERP_SESS_ID'], $pr_no_ref)) { 

                                                    if($fetchp->arrvl_flag == '0') {?>

                                                    <a href="dispatch.php?id=<?php echo $fetchp->unique_id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>

												   <!--  <a href="view_dispatch.php?id=<?php //echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->



                                                  <br><br>

<?php }} ?>

                                                    <button id="currnt_pos<?php echo $fetchp->unique_id; ?>" class="btn btn-primary btn-xs"><strong>Update Location</strong></button>

                                             

												</td> 

										</tr> 





                                        <script>



// This Script is Dynamic Hide/Show for "Message Box" Table.



$(document).ready(function(){



    $("#showdetail<?php echo $fetchp->unique_id; ?>").hide();



    



    $("#currnt_pos<?php echo $fetchp->unique_id; ?>").click(function(){



        $("#showdetail<?php echo $fetchp->unique_id; ?>").show();



    });



    $("#close<?php echo $fetchp->unique_id; ?>").click(function(){



        $("#showdetail<?php echo $fetchp->unique_id; ?>").hide();



    });



});



</script>

                                           



                                          <tr> 



                                            <td colspan='12'>



                                                <table class="table table-striped" id="showdetail<?php echo $fetchp->unique_id; ?>" border='5' bordercolor="darkred">



                                                <?php $dte  = date('Y-m-d'); 

												$result1 = mysqli_query($con,"SELECT ref_id FROM hr_employee_service_register WHERE department_id= '10' AND (addnl_lst_wrking_dt>'$dte' OR addnl_lst_wrking_dt = '0000-00-00' OR addnl_lst_wrking_dt!='$dte')");



													while($prfq=mysqli_fetch_object($result1)){

                                                        if($prfq->ref_id==0) {

                          $emp_id = $prfq->emp_name;                          

                          } else {

                          $query6 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status`='1' AND `mstr_ref_id` = '$prfq->ref_id'");

                          $exp6 = mysqli_fetch_object($query6);

                          $emp_id = $exp6->id;

                          } 

                                                        

											$pr_no_ref[] = $emp_id;





													}		

$pr_no_ref[] = "769";

											if (in_array($_SESSION['ERP_SESS_ID'], $pr_no_ref))  {?>



                                                <tr>



                                                <td colspan='5'>

                                                    <?php if($fetchp->arrvl_flag == '0') {?>



                                                <form name="update" method="post">



                                                



                                                



                                                <input type="hidden" name="dispatch_id" value="<?php echo $fetchp->unique_id; ?>"> 



                                            <div class="col-lg-12">



                                <div class="col-lg-4">



                                                <div class="form-group">



                                                    <label for="currnt_pos_date">Date</label>



                                                     <div class='input-group date' id='datetimepicker<?php echo $i; ?>'>



                         <input type="text" name="currnt_pos_date"  id="currnt_pos_date" autocomplete="off" value= "" required="" class="form-control currnt_pos_date"  placeholder="YYYY-MM-DD">



                        <span class="input-group-addon">



                          <span class="glyphicon glyphicon-calendar"></span>



                        </span>



                      </div>





                                                </div>



                                            </div>

                                               <div class="col-lg-4">



                                                <div class="form-group">



                                                    <label for="currnt_postion">Current Position</label>



                                                     <input type="text" name="currnt_postion"  id="currnt_postion" autocomplete="off" value= "" required="" class="form-control"  placeholder="Current Position">



                                                </div>

                                            </div>
                                            
                                            
                                            <div class="col-lg-4">



                                                <div class="form-group">



                                                    <label for="resp_person">Responsible Person</label>



                                                     <select name="rspnb_prsn_id"  id="rspnb_prsn_id"  required="" class="form-control">
                                                         <option>Select Person</option>
                                        <?php  $result1 = mysqli_query($con,"SELECT `godown_incharge`,`godown_mngr`,`godown_keeper` FROM `prj_inventory`  WHERE `id`= '$fetchp->godwn_id' ");
                    $fetch=mysqli_fetch_object($result1);
                    
                   
                        $inc = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id = $fetch->godown_incharge ");
                        $finc = mysqli_fetch_object($inc);
                         
                   

                             ?>
                        
                        <option value="<?php echo $fetch->godown_incharge;?>"><?php echo $finc->fullname;?></option>
                        
                        <?php
                        $inc1 = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id = $fetch->godown_mngr ");
                        $finc1 = mysqli_fetch_object($inc1);
                        
                    ?>
                        <option value="<?php echo $fetch->godown_mngr;?>"><?php echo $finc1->fullname;?></option>
                        
                        <?php
                        $inc2 = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id = $fetch->godown_keeper ");
                        $finc2 = mysqli_fetch_object($inc2);
                        
                    ?>
                        
                        <option value="<?php echo $fetch->godown_keeper;?>"><?php  echo $finc2->fullname;?></option>
                        
                        
                        
                                                         
                                                         
                                                         
                                                     </select>



                                                </div>

                                            </div>



  



                                        </div>



                                            

 <input type="submit" name="sbmtdisptch" id="sbmtdisptch" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">

<input type="submit" name="arrivedisptch" id="arrivedisptch" value="Dispatch Reached" class="btn btn-info mr-2" style="margin-top:5px;float: right;">

                                                </form>



 <?php } ?>                                               



                                                </td>



                                                </tr>

											<?php }?>

                                                



                                                <tr> 



                                                <th>Sl. No.</th> 

                                                <th>Date</th>



                                                <th>Current Position</th> 



                                                <th>Created Date</th>



                



                                        



                                                <th><button id="close<?php echo $fetchp->unique_id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>



                                                </th>



                                                </tr>



<?php       



$qry_chat = mysqli_query($con, "SELECT * FROM `prj_dispatch_updates` WHERE `status` = '1' AND `ref_unq_id` =". $fetchp->unique_id." ORDER BY `id` DESC");



                            



$p = 1;



    while($fch_chat = mysqli_fetch_object($qry_chat))



        {



?>   



                                                 <tr> 



                                                <td><?php echo $p; ?></td> 

                                                <td ><?php echo $fch_chat->currnt_pos_date; ?></td>



                                                <td ><?php echo $fch_chat->currnt_postion; ?></td>



                                                <td><?php echo $fch_chat->created_on; ?></td>



                                                



                                                <td>&nbsp;</td>                                             



                                                </tr> 



                                                



 <?php $p++; }  ?>  



                                                </table> 



                                            </td>           



                                        </tr> 



<script>



   $(function () {



    $('#datetimepicker<?php echo $i; ?>').datetimepicker({



      format:'YYYY-MM-DD',

      

      widgetPositioning:{

        horizontal: 'auto',

        vertical: 'bottom'

       

    }

      



    });



  });



</script>







<?php $i++; } ?>

<?php // Error Message For Record Not Found.

  if(isset($Error_message))

    {

  echo "<tr align='center'><td colspan='6'> $Error_message </td></tr>";

    }

?>

                                        </tbody>

                                    </table>

<?php 

//Displaying Pagination. 

 if(!isset($_GET['project_name']))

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

        <?php require_once('../../footer.php'); ?>

        </div>

        <!-- /#wrapper -->



       



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



    </body>

</html>

