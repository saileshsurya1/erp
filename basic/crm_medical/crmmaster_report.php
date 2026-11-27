<?php
error_reporting(0);

 require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); // Set This Page For Only Super Admin Accessible ?>
<?php require_once('../config.php'); ?>
 <?php

if(isset($_POST['sbmtenqry'])){

$enquiry_id = $_POST['enquiry_id'];

 $follow_msg = mysqli_real_escape_string($con, $_POST['follow_msg']);

 $new_follow_date = $_POST['new_follow_date'];

 $e_status = $_POST['e_status'];
 $cncl_reasn = $_POST['cncl_reasn'];

 $created_on = date('Y-m-d H:i:s');



$sql = mysqli_query($con, "INSERT INTO crmmed_enquiry_updates(enquiry_id,follow_msg,new_follow_date,created_on,status)VALUES('$enquiry_id','$follow_msg','$new_follow_date','$created_on','1')");

if($sql){





    $insqry = mysqli_query($con, "UPDATE crmmed_enquiry SET follow_date='$new_follow_date',enqry_status='$e_status',cncl_reasn='$cncl_reasn',enqry_follwup_dt='$created_on' WHERE id=".$enquiry_id);

}



if($sql){



$msg="Updated Enquiry Added Successfully ";

}
else{ 
$msg = "Enquiry Already Added";
}




}



 ?>
 <?php
if(isset($_POST['sbmtfrwd'])){

$enq_id = $_POST['enq_id'];
$forwardto_id = $_POST['forwardto_id'];

$frwdqry = mysqli_query($con, "UPDATE crmmed_enquiry SET createdby_id='$forwardto_id' WHERE id=".$enq_id);


if($frwdqry){

    $msg = "Enquiry Forwared Successfully";
}

}


  ?>


<?php

if(isset($_GET['id'])) 

{

$id = $_GET['id'];

$sls="UPDATE `crmmed_enquiry` SET `sls_stg`='HOT' WHERE `id`=".$id;

$sls_sql = mysqli_query($con , $sls);

if($sls_sql) { $msg="Sales Stage Updated Successfully."; }

}



?>  

<?php
if(isset($_GET['del_id'])) // Delete query
{
$id = $_GET['del_id'];
$del="UPDATE `crmmed_enquiry` SET `status`='0' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
if($delsql) { $delmsg="Enquiry Deleted Successfully."; }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Master Data Report : Suryam Group</title>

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
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

<style>
label{
    text-align: center;
}
.glyphicon{
    line-height: 0 !important;
}

.dropbtn {
  background-color: #3498DB;
  color: white;
  padding: 5px;
  font-size: 11px;
  border: none;
  cursor: pointer;
}

.dropbtn:hover, .dropbtn:focus {
  background-color: #2980B9;
}

.dropdown2 {
  display: inline-block;
}

.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f1f1f1;
  min-width: auto;
  overflow: auto;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}

.dropdown-content a {
  color: black;
  padding: 5px 5px;
  text-decoration: none;
  display: block;
}

.dropdown2 a:hover {background-color: #ddd;}

.show {display: block;}
</style>
        <!-- DATETIMEPICKER CDNs -->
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
    $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
    //$('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
     var setval=$('#from_date').val();
     if(setval!=''){
       var today = new Date(setval);
      $('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
        }
    $("#from_date").blur(function() {
      var setval=$('#from_date').val();
       var today = new Date(setval);
      $('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD',minDate:today,defaultDate:today});
    });
  }); 
  
    
   function myFunction(str) {
      document.getElementById("myDropdown"+str).classList.toggle("show");
    }

    // Close the dropdown if the user clicks outside of it
    window.onclick = function(event) {
      if (!event.target.matches('.dropbtn')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        var i;
        for (i = 0; i < dropdowns.length; i++) {
          var openDropdown = dropdowns[i];
          if (openDropdown.classList.contains('show')) {
            openDropdown.classList.remove('show');
          }
        }
      }
    }
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">    
                            <a href="crmmaster_report.php" class="btn btn-default btn-md active">Master Data</a>  
                            <a href="allreports.php" class="btn btn-info btn-xs ">Searched</a>  
                            <a href="followup_report.php" class="btn btn-info btn-xs">Follow up</a>
                        </h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right; padding-right:10px;">
                     <?php 
                     $emplyID = array("1","2","215","216","219","74","316","53","283","296","324","325","326");  
                      //Dynamic Search Section start
                       if(isset($_REQUEST['empid'])) // Show only if `search` is made
                          {
                                  $cond3='';
                                  $search ='';
                                  if($_REQUEST['empid']){
                                      $empid=$_REQUEST['empid'];
                                      if($empid=='ALL'){
                                          $cond3=" ";
                                          $search='&empid='.$empid; 
                                      }else{
                                          $cond3=" and  x.createdby_id='$empid' ";
                                          $search='&empid='.$empid; 
                                      }
                                      
                                  }else{
                                      $id = $_SESSION['ERP_SESS_ID'];
                                      $cond3=" and  x.createdby_id='$empid' ";
                                      $search ='';
                                  }
                                  if($_REQUEST['from_date']!='' and $_REQUEST['to_date']!='')
                                  {
                                      $start_date=$_REQUEST['from_date'];
                                      $end_date=$_REQUEST['to_date'];
                                      if($_REQUEST['loop_date']==''){
                                        $loop_start_date=$_REQUEST['from_date'];
                                      }else{
                                        $loop_start_date=$_REQUEST['loop_date'];
                                      }
                                      $date3 = strtotime($loop_start_date); 
                                      $date4 = strtotime($end_date); 
                                        
                                      // Get the difference and divide into  
                                        $totl = ($date4 - $date3)/60/60/24;//$pages['num'];
                                       if($totl>30){
                                        $loop_end_date = date ("Y-m-d", strtotime("+29 days", strtotime($loop_start_date)));
                                       }
                                       else{
                                        $loop_end_date = date ("Y-m-d", strtotime("+".$totl." days", strtotime($loop_start_date)));
                                       }
                                      $loop_date=$loop_start_date;

                                                                        
                                      $search.='&from_date='.$start_date.'&to_date='.$end_date;
                                  }


                                  //end dynamic search section
                           if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){ 

                            ?>
                                 <div class="col-lg-4">
                                <form method="post" class="form-inline" action="crmmastrprint_reprt.php?<?php echo $search; ?>" target="_blank"> 
                                    
                                    <input type="submit" name="smtprint_treport" value="Print" class="btn btn-warning btn-xs"> 
                                
                                </form> 
                            </div>
                            <div class="col-lg-4">
                                <form method="post" class="form-inline" action="crmmastrpdf_report.php?<?php echo $search; ?>" target="_blank"> 
                                    
                                    <input type="submit" name="smtpdf_treport" value="Pdf" class="btn btn-warning btn-xs"> 
                                
                                </form> 
                            </div>
                             <div class="col-lg-4">
                                <form method="post" class="form-inline" action="crmmastrdownld_reprt.php?<?php echo $search; ?>"> 
                                    
                                    <input type="submit" name="smtdown_treport" value="Download" class="btn btn-warning btn-xs"> 
                                
                                </form> 
                            </div>
                            <?php }
                            }
                            else {
                                if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){ 
                                 $_REQUEST['empid']='ALL';
                                 $cond3='';
                               }
                               else{
                                $_REQUEST['empid']=$_SESSION['ERP_SESS_ID'];
                                 $empid=$_REQUEST['empid'];
                                $cond3=" and  x.createdby_id='$empid' ";
                               }
                               $loop_start_date=date('Y-m-01');
                               $loop_end_date=date('Y-m-d');
                            }
                             ?>
                                
                </span>  
				
			<form name="form" method="get" class="forms-sample">							
				<div class="col-lg-12">
                   
				   <div class="col-lg-4">	
					<div class="form-group">
                      <label for="empid">Employee Name</label>	
                        <select name="empid" id="empid" class="form-control" required>									
                            <option selected value="">Select Employee</option>
                           <?php if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){ ?>
                            <option  value="ALL" <?php if($_REQUEST['empid']=='ALL'){ echo 'selected';}?>>ALL</option>
                        <?php } ?>
                             <?php
                                    $eq = "SELECT *,x.id FROM `mstr_emp` x INNER JOIN crmmed_enquiry y ON x.id=y.createdby_id WHERE x.`status`='1' group by y.createdby_id order by `fullname` ASC";
                                    $efq=mysqli_query($con,$eq); 

                                    while ($egq = mysqli_fetch_object($efq))
                                            { 
                                                $select='';
                                                if($egq->id==$_REQUEST['empid']){
                                                    $select='selected';
                                                }
                                        echo '<option value="'. $egq->id . '"'.$select.'>' . $egq->fullname .'('.$egq->designation.')</option>';
                                            }                                           
                                            ?>
                           	
                            					
                                     </select>
                                     <!-- //Manipulate Block END -->
                    </div>
					</div>
                    <div class="col-lg-3">   
                        <div class="form-group"> 
                            <label for="date">From Date</label>
                            <div class='input-group date' id='datetimepicker1'>
                                <input type="text" class="form-control" name="from_date" id="from_date"  placeholder="Select Date" value="<?php echo ($_REQUEST['from_date'])?$_REQUEST['from_date']:date('Y-m-01');?>" autocomplete="off">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                        </div>
                    </div>
                   <div class="col-lg-3">   
                        <div class="form-group"> 
                            <label for="date">To Date</label>
                            <div class='input-group date' id='datetimepicker2'>
                                <input type="text" class="form-control" name="to_date" id="to_date"  placeholder="Select Date" value="<?php echo ($_REQUEST['to_date'])?$_REQUEST['to_date']:date('Y-m-d');?>" autocomplete="off">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                        </div>
                    </div>
					
					
					<input type="submit" id="search" value="Get Details" class="btn btn-success btn-xs" style="margin-top:23px;">
												 
				</div>
			</form>	
<?php 
if(isset($_REQUEST['empid'])) // Show only if `search` is made
{
   
 ?>
    <div class="col-lg-12" style="margin-top: 25px;">

                    <div class="panel panel-default">

                        <div class="panel-heading">

                                <span> &nbsp;

                                </span>

                                <span style="float:right;">

                            <!--    <form name='search' method='get'>

                                    <input type='text' name='p_name' placeholder='Search' autocomplete='off' title="Search Employee Name or Created Date or Follow Up Date or Customer Name or Status" style="width:150px;" required>

                                    <input type='submit' value='Search' class="btn btn-success btn-xs">

                                </form> -->


                                </span>

                            <?php if(isset($_GET['p_name']))    { // Show Only if Search Action Performed ?>

                                <span style="float:right; padding-right:10px;">

                                    <button onClick='javascript:location.href="allreports.php"' class="btn btn-primary btn-xs">Refresh</button>

                                </span>

                            <?php } ?>

                            </div>

                            <!-- panel heading ends-->

                            <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-striped">

                                        <thead> 

                                            <tr> 

                                                <th>#</th>
                                                <th>Date</th>
                                                <th>Customer Searched</th>
                                                <th>No Of Customer Contacted</th>
                                                <th>No of Order Completed</th>
                                                <th>Quotation Prepared</th>
                                                <th>S.O Prepared</th>
                                                <th>Order Amount</th>
                                                <th>Collect Amount</th>
                                                

                                            </tr> 

                                        </thead>

                                        <tbody>

                                            

<?php 

// pagination


$date1 = strtotime($start_date); 
$date2 = strtotime($end_date); 
  
// Get the difference and divide into  
 $pages = (($date2 - $date1)/60/60/24)+1;//$pages['num'];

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

    
    $next = $showing_limit + 1;                 // Next page is page + 1

    $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.

    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)

    {   

        $pagination .= "<div class=\"pagination\">";

        // Previous button

        if ($page > 1) 

        {

            $pagination.= "<a href=\"?page=1&loop_date=$start_date$search\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
            $totlo=($prev-1)*30;
            $loop_date = date ("Y-m-d", strtotime("+".$totlo." days", strtotime($start_date)));
            $pagination.= "<a href=\"?page=$prev&loop_date=$loop_date$search\">« Previous</a> &nbsp;&nbsp;&nbsp;";

         }

        else

         {

            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 

            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 

         }

         if ($page > $last_number)

             {
              $loop_date=$loop_start_date;
              //echo $last_number;
               /* if($last_number==0)
                {
                  $last_number=1;
                  $chkcond=$last_number+1;
                }
                else{
                  $chkcond=$last_number+2;
                }*/
                for($i = $last_number; $i <=$last_number+2; $i++)

                {


                  $pagination .= '<a href="?page='.$i.'&loop_date='.$loop_date.''.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                 $totlo=$i*30;
                  $loop_date = date ("Y-m-d", strtotime("+".$totlo." days", strtotime($start_date)));

                }

             }

        else

          {
            $loop_date=$loop_start_date;
                 for($i = $first_number; $i <= $showing_limit; $i++)

             

                {
                  

                 $pagination .= '<a href="?page='.$i.'&loop_date='.$loop_date.''.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                 $totlo=$i*30;
                  $loop_date = date ("Y-m-d", strtotime("+".$totlo." days", strtotime($start_date)));
                }

          }

        

        // Next button

        if ($page < $last_number)

             {
              $totlo=$showing_limit*30;
              $loop_date = date ("Y-m-d", strtotime("+".$totlo." days", strtotime($start_date)));
              $totlo2=($lastpage-1)*30;
              $loop_date2 = date ("Y-m-d", strtotime("+".$totlo2." days", strtotime($start_date)));

            $pagination.= "<a href=\"?page=$next&loop_date=$loop_date$search\">Next »</a> &nbsp;&nbsp;&nbsp;";

            $pagination.= "<a href=\"?page=$lastpage&loop_date=$loop_date2$search\">Last »|</a>";

             }

        else

           {

            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";

            $pagination.= "<span class=\"disabled\">Last »|</span>";

           }

       $pagination.= "</div>\n";       

    }

$dte = date('Y-m-d');

   

                    $total_results = $pages;

        

                    if($total_results == 0) // Set For Record Not Found 

                        {

                            $Error_message="NO RECORDS FOUND.";

                        }

                        else{

                        $i=1;

                    while($loop_start_date<=$loop_end_date)

                        {
                            $uid = $fetch->unique_id;
                        //print_r($fetch) ;exit();
                            $date=$loop_start_date;
                           $sqlnm="SELECT x.* FROM crmmed_enquiry  x where x.status='1' and DATE(x.created_on)='$date' $cond3";
                           $resnm=mysqli_query($con,$sqlnm);
                           $totalsearched=mysqli_num_rows($resnm); 

                           $sqlnm="SELECT x.* FROM crmmed_enquiry x INNER JOIN crmmed_enquiry_updates y ON x.id=y.enquiry_id where y.status='1' and DATE(y.created_on)='$date' $cond3 group by y.enquiry_id";
                           $resnm=mysqli_query($con,$sqlnm);
                           $totalcontacted=mysqli_num_rows($resnm);

                           

                            $sqlnm="SELECT x.* FROM crmmed_enquiry x where x.status='1' and DATE(x.created_on)='$date' and x.enqry_status='5' $cond3 ";
                           $resnm=mysqli_query($con,$sqlnm);
                           $totalcompleted=mysqli_num_rows($resnm);

                            $sqlnm="SELECT x.* FROM crmmed_enquiry x INNER JOIN crmmed_quotation y ON x.id=y.customer_id where y.status='1' and DATE(y.created_on)='$date' and y.quote_status='Accepted' $cond3 ";
                           $resnm=mysqli_query($con,$sqlnm);
                           $totalquotation=mysqli_num_rows($resnm); 

                           $sqlnm="SELECT x.* FROM crmmed_enquiry x INNER JOIN crmmed_sales_order y ON x.id=y.customer_id where y.status='1' and DATE(y.created_on)='$date' and y.so_status='Approved' $cond3 ";
                           $resnm=mysqli_query($con,$sqlnm);
                           $totalso=mysqli_num_rows($resnm);

                           $sqlnm="SELECT SUM(grnd_totl_amnt) as total_orderamt FROM crmmed_enquiry x INNER JOIN crmmed_sales_order y ON x.id=y.customer_id where y.status='1' and DATE(y.created_on)='$date' and y.so_status='Approved' $cond3 ";
                           $resnm=mysqli_query($con,$sqlnm);
                           $resultso=mysqli_fetch_object($resnm);
                           $orderamot=$resultso->total_orderamt;

                            $sqlnm="SELECT SUM(amnt_val) as total_collamt FROM crmmed_enquiry x INNER JOIN crmmed_payment_entry y ON x.id=y.customer_id where y.status='1' and DATE(y.created_on)='$date' $cond3 ";
                           $resnm=mysqli_query($con,$sqlnm);
                           $resultso=mysqli_fetch_object($resnm);
                           $collectionamt=$resultso->total_collamt;
                          $empid=($empid)?$empid:'ALL';


                ?>


                                            <tr>

                                                    <td><?php echo $i+$start; ?></td> 
                                                    <td><?php 
                                                    $dt=new DateTime($loop_start_date);
                                                    $dat= $dt->format('Y-m-d');
                                                    echo  $dt->format('Y-m-d'); ?></td> 

                                                    <td>
                                                      <?php if($totalsearched!=0) {?>
                                                      <a href="allreports.php?<?php echo '&empid='.$empid.'&from_date='.$dat.'&to_date='.$dat;?>"><?php echo $totalsearched;  ?></a>
                                                    <?php }else{ echo $totalsearched;} ?>
                                                    </td>
                                                    <td>
                                                      <?php if($totalcontacted!=0){ ?>
                                                      <a href="followup_report.php?<?php echo '&empid='.$empid.'&from_date='.$dat.'&to_date='.$dat;?>&colname=status&p_name=followup"><?php echo $totalcontacted;  ?></a>
                                                    <?php }else { echo $totalcontacted; } ?>
                                                    </td>
                                                    <td><?php //echo $totalcompleted;  ?></td>
                                                    <td><?php //echo $totalquotation; ?></td>

                                                    <td><?php // echo $totalso;  ?></td>
                                                    <td><?php //echo $orderamot; ?></td>


                                                    <td><?php //echo $collectionamt; ?></td> 
                                                  

                                        </tr> 
                                             

<?php
$tottotalsearched+=$totalsearched;
$tottotalcontacted+=$totalcontacted;
$loop_start_date = date ("Y-m-d", strtotime("+1 days", strtotime($loop_start_date)));
 $i++; } }?>
 <tfoot>
   <tr>
    <td colspan="2">Total</td>
    <td><?php echo $tottotalsearched; ?></td>
    <td><?php echo $tottotalcontacted; ?></td>
    <td colspan="5"></td>
  </tr>
 </tfoot>


<?php // Error Message For Record Not Found.

  if(isset($Error_message))

    {

  echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";

    }

?>

                                        </tbody>

                                    </table>

<?php 

//Displaying Pagination. 



   echo $pagination;


?>

                                 </div>

                                <!-- /.table-responsive -->

                                

                            </div>

                            <!-- panel body ends-->



                     </div>



                </div>
            <?php } ?>
				

                                <!-- /.table-responsive -->
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php');
       
        ?>
        </div>
        <!-- /#wrapper -->
<script type="text/javascript">
     $("#colname").change(function() { 

        var sub = $(this).val();
        //alert(sub);
        if(sub != "") {
          $.ajax({
            url:"get_searchdata.php",
            data:{su_id:sub},
            type:'POST',
            beforeSend: function() {
                 $('#search_list').html('Loading...');
              },
            success:function(response) {
              var resp = $.trim(response);
              $("#search_list").html(resp);
             
            }
          });
        } 
    });
</script>
       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>