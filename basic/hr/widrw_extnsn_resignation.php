<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: widrw_extnsn_resignation.php
            # About Page: This page is used for withdraw and extention of resignation.
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2021-08-10 

            # Modification By:Sradha Suman Behera 
            # Modification Date: 2021-08-23

            # Linked Page(s): mng_resignation.php
            # Database Tables: fin_fnf

          -->
 <?php 
    // code to get resig details.
    $ftchdtls = mysqli_query($con,"SELECT * FROM fin_fnf WHERE id='$_GET[id]'");
    $ftchdtlsrs = mysqli_fetch_object($ftchdtls);
   if($ftchdtlsrs->extnsn_date == '0000-00-00') 
   {
       $ddate = $ftchdtlsrs->lastdt;
   }
    else if($ftchdtlsrs->extnsn_date != '0000-00-00'){
        $ddate = $ftchdtlsrs->extnsn_date;
        
    }
  $disabled = date('Y-m-d', strtotime('+1 day', strtotime($ddate)))
    
    
    ?>

<?php                                                   //Withdraw Update
if(isset($_POST['withdraw'])){    

 $id = $_POST['id'];

       $widrw_date = date("Y-m-d", strtotime($_POST['widrw_date']));
       $widrw_msg = mysqli_real_escape_string($con, $_POST['widrw_msg']);
	   $sql1 = mysqli_query($con, "UPDATE `fin_fnf` SET `widrw_date` = '$widrw_date', `widrw_msg` = '$widrw_msg', `closing_status` = '2' WHERE `id`='$id'");
        if($sql1){
            //fetching employee id from resignation....
            $ftchid = mysqli_query($con,"SELECT `emp` FROM `fin_fnf` WHERE `id`='$id'");
            $ftchidrs = mysqli_fetch_object($ftchid);
    
            //Updating resignation date in service register...
        
            $empdtl = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$ftchidrs->emp'");
            $res = mysqli_fetch_object($empdtl);
            $m_ref = $res->mstr_ref_id;
           if($m_ref == 0){
			
                 $ftchempdtl = mysqli_query($con,"UPDATE hr_employee_service_register SET addnl_resignation_dt='0000-00-00' WHERE emp_name='$ftchidrs->emp'");
                         } 
           else {
          
                 $ftchempdtl = mysqli_query($con,"UPDATE hr_employee_service_register SET addnl_resignation_dt='0000-00-00' WHERE ref_id='$m_ref'");
                                                               
                }
        
              }
    echo "<script>
   window.opener.location.href='mng_resignation.php';window.close();</script>";
}
                      //--------------------------Withdraw Update End
?>  
<?php                                                   //Extention Update
if(isset($_POST['extension'])){    

 $id2 = $_POST['id'];
$extnsn_date = date("Y-m-d", strtotime($_POST['extnsn_date']));
    
$extnsn_msg = mysqli_real_escape_string($con, $_POST['extnsn_msg']);
//$ldate = $ftchdtlsrs->lastdt;
$to_date = strtotime($extnsn_date); // Input your date here e.g. strtotime("2014-01-02")
$from_date = strtotime($ftchdtlsrs->regndt);
$day_diff = $to_date - $from_date;
$np = floor($day_diff/(60*60*24));

$sql2 = mysqli_query($con, "UPDATE fin_fnf SET noticeprd = '$np', extnsn_date = '$extnsn_date', extnsn_msg = '$extnsn_msg' WHERE id='$id2'");
   
echo "<script>
   window.opener.location.href='mng_resignation.php';window.close();</script>";
       
}

                      //--------------------------Extention Update End
?>  
<?php                                                   //Forcefully Withdraw Update
if(isset($_POST['withdraw_f'])){    

 $id3 = $_POST['id'];
$widraw_date = date("Y-m-d", strtotime($_POST['fwidrw_date']));
    
$fwidrw_msg = mysqli_real_escape_string($con, $_POST['fwidrw_msg']);
	 
$sql3 = mysqli_query($con, "UPDATE `fin_fnf` SET `fwidrw_date` = '$widraw_date', `fwidrw_msg` = '$fwidrw_msg', `closing_status` = '3' WHERE `id`='$id3'");
    if($sql3){
        echo 'hi';
        //fetching employee id from resignation....
    $ftchidfw = mysqli_query($con,"SELECT `emp` FROM `fin_fnf` WHERE `id`='$id3'");
    $ftchidfwrs = mysqli_fetch_object($ftchidfw);
        
        //Updating status in mstr_emp table.
        
        $updtmstr = mysqli_query($con,"UPDATE `mstr_emp` SET `status`='1' WHERE `id`='$ftchidfwrs->emp'");
                                                           
    
        //Updating resignation and last working date in service register...
        
        $empdtlfw = mysqli_query($con,"SELECT `mstr_ref_id` FROM `mstr_emp` WHERE `id` = '$ftchidfwrs->emp'");
        $resfw = mysqli_fetch_object($empdtlfw);
        $m_ref = $resfw->mstr_ref_id;
        if($m_ref == 0){
			
            $ftchempdtl = mysqli_query($con,"UPDATE `hr_employee_service_register` SET `addnl_resignation_dt`='0000-00-00', `addnl_lst_wrking_dt`='0000-00-00' WHERE `emp_name`='$ftchidfwrs->emp'");
                                                           
                       
              } 
        else {
          
            $ftchempdtl = mysqli_query($con,"UPDATE `hr_employee_service_register` SET `addnl_resignation_dt`='0000-00-00', `addnl_lst_wrking_dt`='0000-00-00' WHERE `ref_id`='$m_ref'");
                                                               
               }
        
   
        }
         
        
        
echo "<script>
   window.opener.location.href='mng_resignation.php';window.close();</script>";
}

                      //--------------------------Forcefully Withdraw Update End
?>  
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Withdraw &amp; Extention: Suryam Group</title>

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

        
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <script src="js/test.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
		

<script>//Code for date time picker.
   
   $(function () {
    $('#datetimepicker1').datetimepicker({
      format:'DD-MM-YYYY',
       
        minDate: new Date('<?php echo $disabled;?>'),
    });
       
       $('#datetimepicker2').datetimepicker({
      format:'DD-MM-YYYY',
       
        
    });
       $('#datetimepicker3').datetimepicker({
      format:'DD-MM-YYYY',
       
        
    });
  });
</script>

    </head>
    <body>

                              <div id="wrapper">
<!--------------------- heading------------------------------------------------>
	                                             <!--<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

			                                          <?php //require_once('../header.php'); // include Header Portion ?>
			                                          <?php //require_once('../menu.php'); // include Menu Portion ?>         
		                                              <center><h4 style="color:white;">SURYAM GROUP</h4></center>
                                                </nav>
            -->
		                            <div id="page-wrapper" style="margin-left: 2px;margin-top:15px;">

            	
			   
                                               <!-- /.row -->
                                               <div class="row">
                <!-- Body Starts Here -->   
               
                                                     <form name="form" method="post" class="forms-sample">
                                                           <fieldset>
						                                        <legend style="margin-left:10px;"><h4><b>
                                                                       <?php
                                                                            $btn_id=$_GET['btn_id'];
                                                                             //echo $btn_id;
                                                                             if($btn_id == 'withdraw') { echo "Withdraw Details:"; }
                                                                             if($btn_id == 'extension'){ echo "Extension Details:";}
                                                                    if($btn_id == 'withdraw_f') { echo "Withdraw Details:"; }?>
                                                                 </b></h4></legend>
					                                          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
		
								    

	               
		                 <?php  $btn_id1=$_GET['btn_id'];//Getting button ID
				
	                            
                                if($btn_id1 == 'withdraw')
	                              {
							?>
                            <div class="col-lg-12">                                                              
                                   <div class="col-md-4">
                                       <div class="form-group">
                                         <label for="widrw_date">Withdraw Date</label>
										   
									      <!--Hidden Input of request id.-->
		                                  <input type="hidden" name="id" id="" value="<?php if(isset($_GET['id'])){ $id = $_GET['id'];echo $id;}?>" class="form-control" autocomplete="off" readonly> 
						                 
						 
								          <div class='input-group date' id='datetimepicker2'>
                                              <input type="text" name="widrw_date" id="widrw_date" class="form-control" autocomplete="off" placeholder="Withdraw Date" required>
                                              <span class="input-group-addon">
                                                  <span class="glyphicon glyphicon-calendar"></span>
                                               </span>
                                           </div>
                                       </div> 
                                     </div>                  
                                   
                                      <div class="col-md-6">
                                          <div class="form-group">
                                             <label for="widrw_msg">Message</label>
                                        
                                        
                                              <textarea name="widrw_msg" id="widrw_msg"  class="form-control" rows="3" autocomplete="off" required></textarea>
                                  
                                           </div>
                                      </div>
                               
								
                             </div>
                         
                        

                            <?php }
                              if($btn_id1 == 'extension')
	                           {
							?>
                            <div class="col-lg-12">                                                              
                                   <div class="col-md-4">
                                       <div class="form-group">
                                         <label for="extnsn_date">Extension Date</label>
										   
									      <!--Hidden Input of request id.-->
		                                  <input type="hidden" name="id" id="" value="<?php $id2 = $_GET['id']; echo $id2;?>"                                                                                             class="form-control" autocomplete="off" readonly> 
								          <div class='input-group date' id='datetimepicker1'>
                                                   <input type="text" name="extnsn_date" id="extnsn_date" class="form-control" autocomplete="off" placeholder="Extension Date" required> 
                                              <span class="input-group-addon">
                                                  <span class="glyphicon glyphicon-calendar"></span>
                                               </span>
                                           </div>
                                       </div> 
                                     </div>                  
                                   
                                      <div class="col-md-6">
                                          <div class="form-group">
                                             <label for="extnsn_msg">Message</label>
                                        
                                        
                                              <textarea name="extnsn_msg" id="extnsn_msg"  class="form-control" rows="3" autocomplete="off" required></textarea>
                                  
                                           </div>
                                      </div> 
								
                             </div>
                         
                        

                            <?php }
                                
                                if($btn_id1 == 'withdraw_f')
	                              {
							?>
                            <div class="col-lg-12">                                                              
                                   <div class="col-md-4">
                                       <div class="form-group">
                                         <label for="fwidrw_date">Withdraw Date</label>
										   
									      <!--Hidden Input for edit request id.-->
		                                  <input type="hidden" name="id" id="" value="<?php $id3 = $_GET['id']; echo $id3;?>"                                                                                             class="form-control" autocomplete="off" readonly> 
						                 
						 
								          <div class='input-group date' id='datetimepicker3'>
                                              <input type="text" name="fwidrw_date" id="fwidrw_date" class="form-control" autocomplete="off" placeholder="Withdraw Date" required>
                                              <span class="input-group-addon">
                                                  <span class="glyphicon glyphicon-calendar"></span>
                                               </span>
                                           </div>
                                       </div> 
                                     </div>                  
                                   
                                      <div class="col-md-6">
                                          <div class="form-group">
                                             <label for="fwidrw_msg">Message</label>
                                        
                                        
                                              <textarea name="fwidrw_msg" id="fwidrw_msg"  class="form-control" rows="3" autocomplete="off" required></textarea>
                                  
                                           </div>
                                      </div> 
								
                             </div>
                         
                        

                            <?php }?>
                        </fieldset>
                        
                        

                            <div class="col-lg-12">
                                  <input type="submit" name="<?php if($_GET['btn_id'] == 'withdraw'){echo 'withdraw';}
                                                             if($_GET['btn_id'] == 'extension'){echo 'extension';}
                                                             if($_GET['btn_id'] == 'withdraw_f'){echo 'withdraw_f';}?>" id="<?php if($_GET['btn_id'] == 'withdraw'){echo 'withdraw';}if($_GET['btn_id'] == 'extension'){echo 'extension';}?>"  value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
                                 
                            </div>




                        </form>
                        <p style="padding-top:20px;">&nbsp;</p> 
					
					
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
       <!-- <?php //require_once('../footer.php'); ?>-->
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
  
		<script src="../js/startmin.js"></script>
		
    </body>
</html>
