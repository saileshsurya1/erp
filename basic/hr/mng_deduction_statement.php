<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Deduction Statement: Suryam Group</title>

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

		<!-- DATETIMEPICKER CDNs -->
		<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

		<link rel="stylesheet" href=
		"https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
		<!-- DATETIMEPICKER CDNs -->

		<link rel="shortcut icon" href="../images/favicon.png" />
		
		<link rel="stylesheet" type="text/css" href="css/jquery.ajaxcomplete.css" />
		<script type="text/javascript" src="js/jquery.js"></script>
		<script type="text/javascript" src="js/jquery.ajaxcomplete.js"></script>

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
        $('#datepicker1').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });
    </script>

<script>
      $(function () {
        $('#datepicker2').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });
</script>

<script type="text/javascript">
    $(function () {
        $("#cltrackselect").change(function () {
            if ($(this).val() !== "") {
                $("#cltrckfname").show();
            } else {
                $("#cltrckfname").hide();
            }
        });
    });
</script>

<script>
$(function () {
        $("#cltrackselect").change(function () {
            if ($(this).val() !== "") {
                document.getElementById("submitdt").style.position = "absolute";
            } 
        });
    });
</script>
<style>
   
    .tabtop li a:hover{color:#2874A6 !important;text-decoration:none;}
.tabtop .active a:hover{color:#fff !important;}
.tabtop .active a{background-color:#2874A6 !important;color:#FFF !important;}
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
                                                       <h4 class="page-header">Deduction </h4>
      
                                                </div><!-- /.col-lg-12 -->
              

                                           </div>
       
         
                <!-- /.row -->
                <!-- Body Starts Here -->  
                                           <div class="row">
              
                                             <?php //if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                                                   <form name="form" method="post" class="forms-sample">
        
                    
                                                   <div class="col-lg-12" style="margin-top:10px;">
                                                              <section class="home-content-top">
                                         
    
    <!--our-quality-shadow-->
    
    
    
                          <div class="tabbable-panel margin-tops4 ">
                            <div class="tabbable-line">
                                              <ul class="nav nav-tabs tabtop  tabsetting">
                                                          <?php
                                                            $i = 1;
                                                            $sql = mysqli_query($con,"SELECT `id`, `deduction_type`, `status` FROM `hr_mstr_deductions` ");
                                                            while($fetch = mysqli_fetch_object($sql)){
                                                            ?>
                                                           <li class="tab" id="ac<?php echo $i;?>"  > <a href="#tab_default<?php echo $fetch->id;?>" <?php if($fetch->status == '0'){ ?> style="background-color:#FA8072 !important;color:#FFF !important;" <?php }?> data-toggle="tab"><b><?php echo $fetch->deduction_type;?></b></a> </li>

                                                          <script>
                                                              $(document).ready(function(){
                                                              $("#ac1").addClass("active");
                                                              $("#tab_default<?php echo $fetch->id;?>:first-child").addClass("active");  
                
                                                               //$(this).closest('li').addClass('active');
                                                               });
                                                          </script>
            

                                                             <?php $i++;} ?>
                                                </ul>
                             <div class="tab-content " style="top-margin:20px;"><!--Starting of 1st panel content-->
                                                           <?php
                                                              $j = 1;
                                                            $sql1 = mysqli_query($con,"SELECT `id`, `deduction_type`, `status` FROM `hr_mstr_deductions` ");
                                                           while($fetch1 = mysqli_fetch_object($sql1)){
                                                               ?>
                                             <div class="tab-pane fade in" id="tab_default<?php echo $fetch1->id;?>" style="margin-top:20px;"><!--Starting of panel box.-->
           
                                                 <div class="col-lg-12" >

                                                       <div class="panel panel-default" ><!--Panel Default of 2nd panel starts-->

                                                                <div class="panel-heading" style="height:70px;"><!-- panel heading of 2nd panel starts-->

                                                                     <div class="col-lg-12">
                                                                     <div class="col-lg-3">
	                                                                     <?php if($fetch1->status == "1"){
              
                                                                         /*$h_admin = array("24","74","312","427","329");  //Admin's ID.
                                                                             if(in_array($_SESSION['ERP_SESS_ID'], $h_admin))*/
                                                                   if($_SESSION['ERP_SESS_ID'] == '43')
                                                                             {?>
                                                                         <span><button  class="btn btn-success btn-xs" style="font-weight: bold; margin-left:15px;"><a href="<?php echo SITE_URL; ?>/basic/hr/raise_deduction.php?id=<?php echo $fetch1->id; ?>&&flw_id=papp" style="color:white; text-decoration: none;" >Raise</a></button><?php }} ?>
                                                                         </span>
                                                                    </div>		
                                                                     </div>

                                                                </div><!-- panel heading ends-->


							
                                                      <div class="panel-body" style="top-margin:20px;">
														  <?php if($fetch1->status == "1"){?><!--Condition for showing only active-->
														  
														  <!-- panel body of 2nd panel starts-->   


                                                                   <ul class="nav nav-tabs" style="margin:10px;"><!-- panel Navigation-->
							                                           <?php //--------------------------------Section for panel navigation----------------------------------
							                                                     /*$adminID = array("1","2","8", "12","16","18","19","24","42","43","53","74","82","89","174","175","312","427","215","216","329","345"); // Setting Up the user id's who gonna access this.
		                                                                          if (in_array($_SESSION['ERP_SESS_ID'], $adminID)) */ 
                                                                                   if($_SESSION['ERP_SESS_ID'] == '72' || $_SESSION['ERP_SESS_ID'] == '43' || $_SESSION['ERP_SESS_ID'] == '584')
		                                                                             { ?>
                                                                          <li class="active"><a href="#all<?php echo $j;?>" data-toggle="tab"><b>All</b></a>
                                                                          </li>
                                                                                      
                                    
                                                                           <!--Condition for Employee Pending-->
	                                                                                   <?php //if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  { ?>
                                                                           <li><a href="#pendings<?php echo $j;?>" data-toggle="tab"><b>Pendings</b></a>
                                                                                          </li><?php } ?>
                                    
                                                                   </ul>
	 
                                                      <div class="tab-content" style="margin:10px;"><!-- Tab content of 2nd pannel -->
                                                          
                                    
<!--------------------------------------------------- All tabs table start----------------------------------------------------------------->
                                                             <?php
                                                                  //if (in_array($_SESSION['ERP_SESS_ID'], $adminID)) 
                                                                   if($_SESSION['ERP_SESS_ID'] == '72' || $_SESSION['ERP_SESS_ID'] == '43' || $_SESSION['ERP_SESS_ID'] == '584'){ ?>

                                                                   <div class="tab-pane fade in active" id="all<?php echo $j;?>"><!-- All data table panel start-->
                                                                         <div class="table-responsive" style="margin-top:10px;"><!-- All data table_responsive-->
								

		                                                                             <table class="table table-striped" id="all_table<?php echo $fetch1->id;?>">

								 		                                                    <thead> 

											                                                    <tr> 

												                                                   <th>#1</th>

												                                                    <th>Year</th>

												                                                    <th>Month</th>

												                                                    <th>ORG</th>
                                                
                                                                                                    <th>Location</th>
                                                
                                                                                                    <th>No of Employee</th>

												                                                     <th>Amount</th>
                                                
                                                                                                     <th>Status</th>
                                                
                                                                                                      <th>Operations</th>
											                                                     </tr> 

										                                                      </thead> 

										                                             <tbody>

										 	

<?php 

//----------------------------------------------------Code for Search Bar.-------------------------------------------------------
//Code for Search Bar.

                            
                         $all_result = mysqli_query($con,"SELECT x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status, k.lname,l.organisation,m.fst_stg_status, m.scnd_stg_status,m.trd_stg_status,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction x, hr_monthly_deduction_list y, hr_monthly_deduction z, hr_location k, prj_organisation l, hr_monthly_deduction_apvl m WHERE x.uniqueid=y.uniqueid AND x.uniqueid=z.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' GROUP By x.uniqueid");
          // echo "SELECT x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status, k.lname,l.organisation,m.fst_stg_status, m.scnd_stg_status,m.trd_stg_status,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount,SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount,SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction x, hr_monthly_deduction_list y, hr_monthly_deduction z, hr_location k, prj_organisation l, hr_monthly_deduction_apvl m WHERE x.uniqueid=y.uniqueid AND x.uniqueid=z.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' GROUP By x.uniqueid";
	   
	  
//Search Query Starts Ends       
                                         
 
					$total_results = mysqli_num_rows($all_result);

		

					if($total_results == 0) // Set For Record Not Found 

						{

							$Error_message1="NO RECORDS FOUND.";

						}

						$i=1;

				    while($fetch=mysqli_fetch_object($all_result))

					    {

				?>

	                        <tr> 

				               <td><?php echo $i; ?></td> 

				               <td><?php $date1 = $fetch->month;
								         $year=date('Y', strtotime($date1));
								        echo $year;?></td> 
				               <td> <?php $date2=$fetch->month;
								      $month=date('F', strtotime($date2)); 
	                                   echo $month; ?></td>

				               <td><?php echo $fetch->organisation;  ?></td>

				               <td><?php echo $fetch->lname;  ?> </td>
                                                                                                     
                                <td><?php 
                                         $chkempno = mysqli_query($con,"SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list WHERE uniqueid='$fetch->uniqueid'");
                                        $chkempnoors = mysqli_fetch_object($chkempno);
                        
                                        echo $chkempnoors->empno;  ?> </td>
                                <td><?php 
                                         if($fetch->approval_status == '0')
                                         {
                                             echo $chkempnoors->sumamount;
                                         }
                                        else if($fetch->approval_status == '1' && $chkempnoors->sumverifiedamount != '0.00' ){ echo $chkempnoors->sumverifiedamount; }
                                        else if($fetch->approval_status == '1' && $chkempnoors->sumverifiedamount == '0.00'){ echo $chkempnoors->sumamount;} 
                                        else if($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00'){ echo $chkempnoors->sumappramount; }
                                        else if($fetch->approval_status == '4' && $chkempnoors->sumverifiedamount != '0.00'){ echo $chkempnoors->sumverifiedamount; }
                                        else if($fetch->approval_status == '2'){ echo $chkempnoors->sumappramount; }
                                        else if($fetch->approval_status == '3' && $chkempnoors->sumrchkamount != '0.00'){
                                        echo '0';
                                       }
                                        else{ $chkempnoors->sumamount; } ?>
                                                    </td>
                                <td><?php 
                                        if($fetch->approval_status == '0')
                                        {
                                         echo 'Raised';
                                        }
                                       else if($fetch->approval_status == '1'){
                                        echo 'Cleared 1st stage approval.';
                                        }
                                       else if($fetch->approval_status == '2'){
                                        echo 'Approved.';
                                        }
                                        else if($fetch->approval_status == '3'){
                                        echo 'Pending for recheck.';
                                       }
                                        else if($fetch->approval_status == '4'){
                                        echo 'Rechecked and verified.';
                                     }
                        
                                    ?> </td>
                                   
                                    <?php
                                       /*$h_adminvb = array("24","74","312","427","329");  //Admin's ID.
                    
                                        if(in_array($_SESSION['ERP_SESS_ID'], $h_adminvb))*/
                                       if($_SESSION['ERP_SESS_ID'] == '43'){?>
                                                                     <td><a href="<?php echo SITE_URL; ?>/basic/approvals/hr/view_monthly_deduction_details.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                     <?php if($fetch->approval_status == '0'){ ?>
                                                                                                     <a href="<?php echo SITE_URL; ?>/basic/hr/actionpg_monthly_deduction.php?month=<?php echo $fetch->month;?>&org=<?php echo $fetch->org_id;?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Update</b></a><?php } ?></td><?php } 
                                                                                                                         
                                                                                                                /*$f_adminvb = array("8","216");  //Admin's ID.
                    
                                                                                                                if(in_array($_SESSION['ERP_SESS_ID'], $f_adminvb))*/
                                                                                                               else if($_SESSION['ERP_SESS_ID'] == '72' || $_SESSION['ERP_SESS_ID'] == '584'){?>
                                                                                                      <td><a href="<?php echo SITE_URL; ?>/basic/approvals/hr/view_monthly_deduction_details.php?org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&month=<?php echo $fetch->month; ?>&ddoc_type=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
												                                                      </td><?php } ?>

												
										                                                      </tr>  
<?php $i++; } ?>

<?php /* Error Message For Record Not Found.

  if(isset($Error_message1))

    {

  echo "<tr align='center'> $Error_message1</tr>";

    }*/

?>
											 
                                                                                    </tbody>
                                                                                   </table>
                                                                        </div><!-- All data table_responsive ends-->
                                                            </div><!-- All data table panel end-->
								 
<?php } ?><!-- /.All Task Panel-->
	

                        
<!--------------------------------------- Starting of pending table panel ---------------------------------------------------------------------->  
						
<!--Pending Request Table Panel start--><div class="tab-pane fade" id="pendings<?php echo $j;?>">
<!--Pending Request Table Panel_responsive start--><div class="table-responsive" style="margin-top:10px;">
                              
								 	<table class="table table-striped" id="pending_table<?php echo $fetch1->id;?>">

								 		<thead> 

											<tr> 

												<th>#</th>

												<th>Year</th>

												<th>Month</th>

												<th>ORG</th>
                                                
                                                <th>Location</th>
                                                
                                                <th>No of Employee</th>

												<th>Amount</th>
                                                
                                                <th>Status</th>
                                                
                                                <th>Operations</th>
											</tr> 



										</thead> 

										 <tbody>

<?php 

/*$hrviewe = array("24","74","312","427","329"); // Setting Up the user id's who gonna access this.
		                                  if (in_array($_SESSION['ERP_SESS_ID'], $hrviewe)) */
                                        if($_SESSION['ERP_SESS_ID'] == '72'){

				$result2 = mysqli_query($con,"SELECT x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id, k.lname,l.organisation,x.approval_status FROM hr_monthly_deduction x, hr_monthly_deduction_apvl y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' AND (x.approval_status='0' OR x.approval_status='4') GROUP By x.uniqueid");
               
                     
                                          }
                                         else if($_SESSION['ERP_SESS_ID'] == '43'){
				$result2 = mysqli_query($con,"SELECT x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status, k.lname,l.organisation FROM hr_monthly_deduction x, hr_monthly_deduction_apvl y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' AND x.approval_status='3' GROUP By x.uniqueid");
                                          }
                                        else if($_SESSION['ERP_SESS_ID'] == '584'){
				$result2 = mysqli_query($con,"SELECT x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status, k.lname,l.organisation FROM hr_monthly_deduction x, hr_monthly_deduction_apvl y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' AND x.approval_status='1' GROUP By x.uniqueid");
                                          }
			 /*$fviewe = array("8","216"); // Setting Up the user id's who gonna access this.
		                                  if (in_array($_SESSION['ERP_SESS_ID'], $fviewe))*/
                                          
//-----------------------------------------------------------------------------------------------------------------------------------------------
					$total_results2 = mysqli_num_rows($result2);

	

					if($total_results2 == 0) // Set For Record Not Found 

						{

							$Error_message3="NO RECORDS FOUND.";

						}

						
$i=1;
				    while($fetchpendingtab=mysqli_fetch_object($result2))

					    {

				?>
                          
	                                                                                   <tr> 

												                                                        <td><?php echo $i; ?></td> 

												                                                        <td><?php $date1 = $fetchpendingtab->month;
													                                                           $year=date('Y', strtotime($date1));
													                                                           echo $year;?></td> 
												                                                        <td> <?php $date2=$fetchpendingtab->month;
													                                                           $month=date('F', strtotime($date2)); 
	                                                                                                            echo $month; ?></td>

												                                                       <td><?php echo $fetchpendingtab->organisation;  ?></td>

												                                                       <td><?php echo $fetchpendingtab->lname;  ?> </td>
                                                                                                     
                                                                                                       <td><?php 
                                         $chkempno1 = mysqli_query($con,"SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list WHERE uniqueid='$fetchpendingtab->uniqueid'");
                                        $chkempnoors1 = mysqli_fetch_object($chkempno1);
                        
                                        echo $chkempnoors1->empno;  ?> </td>
                                                                                                       <td><?php 
                                         if($fetchpendingtab->approval_status == '0')
                                         {
                                             echo $chkempnoors1->sumamount;
                                         }
                                        else if($fetchpendingtab->approval_status == '1' && $chkempnoors1->sumverifiedamount != '0.00' ){ echo $chkempnoors1->sumverifiedamount; }
                                        else if($fetchpendingtab->approval_status == '1' && $chkempnoors1->sumverifiedamount == '0.00'){ echo $chkempnoors1->sumamount;} 
                                        else if($fetchpendingtab->approval_status == '2' && $chkempnoors1->sumverifiedamount == '0.00'){ echo $chkempnoors1->sumappramount; }
                                        else if($fetchpendingtab->approval_status == '4' && $chkempnoors1->sumverifiedamount != '0.00'){ echo $chkempnoors1->sumverifiedamount; }
                                         else if($fetchpendingtab->approval_status == '3' && $chkempnoors1->sumrchkamount != '0.00'){
                                        echo '0';
                                       }
                                        else{ $chkempnoors1->sumamount; } ?></td>
                                                                                                      <td><?php 
                                                                                                              if($fetchpendingtab->approval_status == '0')
                                                                                                                  {
                                                                                                                  echo 'Raised';
                                                                                                                   }
                                                                                                                else if($fetchpendingtab->approval_status == '1'){
                                                                                                                     echo 'Cleared 1st stage approval.';
                                                                                                                }
                                                                                                                else if($fetchpendingtab->approval_status == '2'){
                                                                                                                     echo 'Approved.';
                                                                                                                }
                                                                                                                else if($fetchpendingtab->approval_status == '3'){
                                                                                                                     echo 'Pending for recheck';
                                                                                                                }
                                                                                                                   else if($fetchpendingtab->approval_status == '4'){
                                                                                                                     echo 'Rechecked and verified.';
                                                                                                                }
                        
                                                                                                               ?> </td>
                                                                                                            <?php
                                                                                                           /*$h_adminvb = array("24","74","312","427","329");  //Admin's ID.
                    
                                                                                                         if(in_array($_SESSION['ERP_SESS_ID'], $h_adminvb))*/
                                                                                                          if($_SESSION['ERP_SESS_ID'] == '43'){?>
                                                                                                      <td><a href="<?php echo SITE_URL; ?>/basic/hr/actionpg_monthly_deduction.php?month=<?php echo $fetchpendingtab->month; ?>& org=<?php echo $fetchpendingtab->org_id; ?> & loc=<?php echo $fetchpendingtab->loc_id; ?> & ddoc_type=<?php echo $fetchpendingtab->deduction_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a></td><?php } ?>
                                                                                                                         <?php
                                                                                                                /*$f_adminvb = array("8","216");  //Admin's ID.
                    
                                                                                                                if(in_array($_SESSION['ERP_SESS_ID'], $f_adminvb))*/
                                                                                                                 if($_SESSION['ERP_SESS_ID'] == '584' || $_SESSION['ERP_SESS_ID'] == '72'){?>
                                                                                                      <td><a href="<?php echo SITE_URL; ?>/basic/hr/approve_deduction.php?month=<?php echo $fetchpendingtab->month; ?>& org=<?php echo $fetchpendingtab->org_id; ?> & loc=<?php echo $fetchpendingtab->loc_id; ?> & ddoc_type=<?php echo $fetchpendingtab->deduction_id; ?>"  style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
												                                                      </td><?php } ?>

												
										                                                      </tr>  
                                        

<?php $i++; } ?>
<?php /* Error Message For Record Not Found.

  if(isset($Error_message3))

    {

  echo "<tr align='center'> $Error_message3 </tr>";

    }
*/
					?>

                                                                                               </tbody>

                                                                                              </table>

                                                                               </div><!-- Ending of My Request Table_responsive -->
                                                                       </div><!-- Ending of Pending Request Table Panel -->

                                    
                                                        </div><!-- Tab Contentof 2nd panel Ends-->
								

                                                   
														   <?php }
														  else{ ?>
															  
															   <div class="tab-content" style="margin:10px;"><!-- Tab content of 2nd pannel -->
                                    
<!--------------------------------------------------- All tabs for inactive data table start----------------------------------------------------------------->
                                                             

                                                                   
                                                                         <div class="table-responsive" style="margin-top:10px;"><!-- All data table_responsive-->
								

		                                                                             <table class="table table-striped" id="inactive_all<?php echo $fetch1->id;?>">

								 		                                                    <thead> 

											                                                       <tr> 

												                                                      <th>#</th>

												                                                       <th>Year</th>

												                                                        <th>Month</th>

												                                                        <th>ORG</th>
                                                
                                                                                                        <th>Location</th>
                                                
                                                                                                         <th>No of Employee</th>

												                                                         <th>Amount</th>
                                                
                                                                                                          <th>Status</th>
                                                
                                                                                                          <th>Operations</th>
											                                                         </tr> 


										                                                      </thead> 

										                                             <tbody>

										 	

<?php 


                           
                         $all_result2 = mysqli_query($con,"SELECT SUM(x.amount) as amount, SUM(x.verified_amount) as verified_amount, SUM(x.appr_amount) as appr_amount, COUNT(*) as noof_emp, x.month, x.org_id, x.loc_id, x.created_on, x.appr_status, y.lname, z.organisation FROM hr_monthly_deduction x, hr_location y, prj_organisation z WHERE x.deduction_id = '$fetch1->id' AND x.loc_id = y.id AND x.org_id = z.id  GROUP BY x.loc_id, x.org_id, x.month ORDER BY x.month DESC");
	   
	   
	  
//Search Query Starts Ends       
                                         
 
					$total_results = mysqli_num_rows($all_result2);

		

					if($total_results == 0) // Set For Record Not Found 

						{

							$Error_message1="NO RECORDS FOUND.";

						}

						$i=1;

				    while($fetch2=mysqli_fetch_object($all_result2))

					    {

				?>

	                                                                                             <tr> 

												                                                        <td><?php echo $i; ?></td> 

												                                                        <td><?php $date1 = $fetch2->month;
													                                                           $year=date('Y', strtotime($date1));
													                                                           echo $year;?></td> 
												                                                        <td> <?php $date2=$fetch2->month;
													                                                           $month=date('F', strtotime($date2)); 
	                                                                                                            echo $month; ?></td>

												                                                       <td><?php echo $fetch2->organisation;  ?></td>

												                                                       <td><?php echo $fetch2->lname;  ?> </td>
                                                                                                     
                                                                                                       <td><?php echo $fetch2->noof_emp;  ?> </td>
                                                                                                       <td><?php 
                                                                                                             if($fetch2->appr_status == "2"){
                                                                                                                 echo $fetch2->verified_amount;
                                                                                                                }
                                                                                                              else if($fetch2->appr_status == "3"){
                                                                                                                  echo $fetch2->appr_amount;
                                                                                                                }
                                                                                                                
                                                                                                              else{echo $fetch2->amount;
                                                                                                                }
                        
                                                                                                                ?> </td>
                                                                                                      <td><?php 
                                                                                                            if($fetch2->appr_status == '0')
                                                                                                               {echo 'Raise';}
                                                                                                            elseif($fetch2->appr_status == '1'){echo 'Recheck';}
                                                                                                            elseif($fetch2->appr_status == '2'){echo 'Verified';}
                                                                                                            elseif($fetch2->appr_status == '3'){echo 'Cleared';}
                                                                                                            else{echo 'N/A';}?> </td>
                                                                                                            <?php
                                                                                                           /*$h_adminvb = array("24","74","312","427","329");  //Admin's ID.
                    
                                                                                                         if(in_array($_SESSION['ERP_SESS_ID'], $h_adminvb))*/
                                                                                                         //if($depts == '11'){?>
                                                                                                      <td><a href="<?php echo SITE_URL; ?>/basic/approvals/hr/view_monthly_deduction_details.php?month=<?php echo $fetch2->month; ?>& org=<?php echo $fetch2->org_id; ?> & loc=<?php echo $fetch2->loc_id; ?> & ddoc_type=<?php echo $fetch1->id; ?> & flw_id=papp" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a></td><?php //} ?>
                                                                                                                         <?php
                                                                                                                /*$f_adminvb = array("8","216");  //Admin's ID.
                    
                                                                                                                if(in_array($_SESSION['ERP_SESS_ID'], $f_adminvb))*/
                                                                                                               // if($depts == '2' && $h_levels == 1){?>
                                                                                                     <!-- <td><a href="<?php echo SITE_URL; ?>/basic/hr/approve_deduction.php? org=<?php echo $fetch2->org_id; ?> & loc=<?php echo $fetch2->loc_id; ?> & month=<?php echo $fetch2->month; ?> & ddoc_type=<?php echo $fetch1->id; ?> & flw_id=papp" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
												                                                      </td>--><?php //} ?>

												
										                                                      </tr>  
<?php $i++; } ?>

<?php /* Error Message For Record Not Found.

  if(isset($Error_message1))

    {

  echo "<tr align='center'> $Error_message1</tr>";

    }*/

?>
											 
                                                                                    </tbody>
                                                                                   </table>
                                                                        </div><!-- All data table_responsive ends-->
                                                            
								 
<!-- /.All Task Panel-->
	

                        
                                    
                                                        </div><!-- Tab Contentof 2nd panel Ends-->
															  
														 <?php }?></div><!-- panel body of 2nd panel ends-->

                                                 </div><!--Panel Default of 2nd panel Ends-->	
                                           </div><!--Col-12 of 2nd panel box-->
      
                                    </div><!--Ending of panel box-->
                                 
                                 
                           <!-- All Request Tables - call -->
        <script>
            $(document).ready(function() {
                
                $('#all_table<?php echo $fetch1->id; ?>').DataTable({
                    
                    "dom": '<"pull-left"l><"pull-right"f>tip'
                });
				$('#pending_table<?php echo $fetch1->id; ?>').DataTable({
                    "dom": '<"pull-left"l><"pull-right"f>tip'
                });
				$('#inactive_all<?php echo $fetch1->id; ?>').DataTable({
                    "dom": '<"pull-left"l><"pull-right"f>tip'
                });
                
				
            })
        </script>

           <?php $j++; } ?>                
            
                          </div><!--Content of 1st Panel-->
          </div>
        </div>
</section>
                            </div>

   
<!-- Used For Auto Typing Search -->        

<!-- //Used For Auto Typing Search -->      
        


  
        
          </form>
        
        <p style="padding-top:20px;">&nbsp;</p>
              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div></div>
            <!-- /#page-wrapper -->
      
        <?php require_once('../footer.php'); ?>
        
    
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
        <!-- DataTables JavaScript -->
        <script src="../js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../js/dataTables/dataTables.bootstrap.min.js"></script>
	

        
    </body>
</html>