<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>
<?php 
          $id=$_GET['id'];
          $query = mysqli_query($con,"SELECT x.*,y.`invstr_ctg`,z.`sname`,a.`fullname` FROM `fund_investor_details` x,`fund_investor_category` y,`mstr_status` z,`mstr_emp` a  WHERE x.`invstr_ctg_id`=y.`id` AND x.`createdby_id`=a.`id` AND x.`enqry_status`=z.`id` AND x.`status`='1' AND x.`id`=".$id);
          $fetch = mysqli_fetch_object($query);
?> 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Investors Details: Suryam Group</title>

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
<link href="../css/lightbox.css" rel="stylesheet">
    <script src="../js/lightbox.js"></script>
  <script>
        lightbox.option({
          'resizeDuration': 200,
          'wrapAround': true
        })
    </script>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;" >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">View Details</h4>
                         <span style="float:right;">
                              <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
                         </span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
  
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
	 	
				<fieldset>
                    <legend><h5><b>Basic info:-</b></h5></legend>	
              <div class="col-lg-12">
                    <div class="col-lg-6">        
                         <div class="form-group">
                            <label for="Bike">Company Name: </label>
                           <?php echo $fetch->company_name; ?>
                         </div>
              </div>

            </div>
                    <div class="col-lg-12">
                    <div class="col-lg-6">        
              <div class="form-group">
                      <label for="Bike">Created By: </label>
                     <?php echo $fetch->fullname; ?>
                </div>
              </div>
              <div class="col-lg-6">        
              <div class="form-group">
                      <label for="Bike">Catagory Of Investors: </label>
                     <?php echo $fetch->invstr_ctg; ?>
                </div>
              </div>
            </div>

                       <div class="col-lg-12">
                    
              <div class="col-lg-6">  
                  <div class="form-group">
                      <label for="Price">Institution Name: </label>
                       <?php echo $fetch->instin_nme; ?>
                </div>
              </div>
              <div class="col-lg-6">        
              <div class="form-group">
                      <label for="Bike">Head Office Address: </label>
                     <?php echo $fetch->ho_addrss; ?>
                </div>
              </div>
            </div>
            <div class="col-lg-12">
                    
              <div class="col-lg-6">  
                  <div class="form-group">
                      <label for="Price">Processing Branch Office Address: </label>
                      <?php echo $fetch->brnch_addrss; ?>
                </div>
              </div>
                  <div class="col-lg-6">  
                  <div class="form-group">
                      <label for="Price">Type Of Finance: </label>
                      <?php echo $fetch->financ_typ; ?>
                </div>
              </div>
             
            </div>
             <div class="col-lg-12">
           
           
            <div class="col-lg-6">  
                  <div class="form-group">
                      <label for="Price">Discussion Point: </label>
                      <?php echo $fetch->discn_point; ?>
                </div>
              </div>


             </div>
           </fieldset>

           <fieldset><legend><h5><b>Available product:</b></h5></legend>



                     <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 

                                            <tr> 

                                                <th>Sl. No.</th>

                                                <th>Product Name</th>

                                                <th>Sanction Limit</th>

                                        

                                                

                                            </tr> 

                                            

                                        </thead> 

                                         <tbody>

                                          <?php 

                      

                      $prdctqry = mysqli_query($con , "SELECT x.*,y.unique_id FROM fund_investor_avail_prdcts x, fund_investor_details y WHERE y.id=$id AND y.unique_id = x.unique_id AND y.status='1'");

                          $l=1;

                while($row_prdct = mysqli_fetch_object($prdctqry)){

                     ?>                  

                     <tr> 

                                                <td><?php echo $l; ?></td> 

                                                <td><?php echo $row_prdct->prdct_name;  ?></td>

                                                <td> <?php echo $row_prdct->sanctn_limit;  ?></td>

                                                
                                                

                                                

                                        </tr> 



                                          <?php $l++;} ?>

                                             </tbody>

                                            </table>

                                    </div>

                                  </div>
             

           </fieldset>

           <fieldset><legend><h5><b>Contact Details:</b></h5></legend>



                     <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 

                                            <tr> 

                                                <th>Sl. No.</th>

                                                <th>Contact Person</th>

                                                <th>Designation</th>

                                                <th>Contact Number</th>

                                                <th>Email</th>

                                                

                                            </tr> 

                                            

                                        </thead> 

                                         <tbody>

                                          <?php 

                      

                      $eduquery = mysqli_query($con , "SELECT x.*,y.unique_id FROM fund_investor_cntct_dtls x, fund_investor_details y WHERE y.id=$id AND y.unique_id = x.unique_id AND y.status='1'");

                          $i=1;

                while($row = mysqli_fetch_object($eduquery)){

                     ?>                  

                     <tr> 

                                                <td><?php echo $i; ?></td> 

                                                <td><?php echo $row->cntct_prsn;  ?></td>

                                                <td> <?php echo $row->designation;  ?></td>

                                                <td><?php echo $row->cntct_nmbr;  ?></td> 

                                                <td><?php echo $row->email_id;  ?></td>

                                                

                                                

                                        </tr> 











                                          <?php $i++;} ?>

                                             </tbody>

                                            </table>

                                    </div>

                                  </div>
             

           </fieldset>


<fieldset><legend></legend>
            <div class="col-lg-12">
                    <div class="col-lg-6">        
              <div class="form-group">
                      <label for="Bike">Asked Documents: </label>

                       <?php 

                      $qry = mysqli_query($con , "SELECT x.*,y.* FROM `fund_investor_details` x , `fund_investor_askdocs` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");

                          while ($rows = mysqli_fetch_object($qry)) {

                

                      echo "<li>".$rows->askd_docs."</li>";}?>
                     
                </div>
              </div>
             
            </div>
 </fieldset>
 <fieldset><legend><h5><b>Sent Documents:</b></h5></legend>



                     <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 

                                            <tr> 

                                                <th>Sl. No.</th>

                                                <th>Document</th>

                                                <th>Attachment</th>

                                            </tr> 


                                        </thead> 

                                         <tbody>

                                          <?php 

                      

                      $qrysnt = mysqli_query($con , "SELECT x.*,y.* FROM `fund_investor_details` x , `fund_investor_sntdocs` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");

                      $i=1;

                          while ($row_img = mysqli_fetch_object($qrysnt)){

                            $imgs = $row_img->attachment;

                     ?>                  

                     <tr> 

                                                <td><?php echo $i; ?></td> 

                                                <td><?php echo $row_img->snt_docs;  ?></td>

                                                <td> <?php  
 echo '<a href="sent_docs/'.$imgs.'" data-lightbox="attch"><img src="sent_docs/'.$imgs.'" width="260" class="thumbnail" height="150"></a>'; ?>  
             </td>

                                        </tr> 



                                          <?php $i++;} ?>

                                             </tbody>

                                            </table>

                                    </div>

                                  </div>
             

           </fieldset>
 <fieldset><legend></legend>           
            <div class="col-lg-12">
                    <div class="col-lg-6">        
              <div class="form-group">
                      <label for="Bike">Duration of Reply: </label>
                     <?php echo $fetch->durn_rply; ?>
                </div>
              </div>
              <div class="col-lg-6">  
                  <div class="form-group">
                      <label for="Price">Follow Up Date: </label>
                     <?php echo $fetch->follw_up_dt; ?> 
                </div>
              </div>
            </div>
            <div class="col-lg-12">
                    <div class="col-lg-6">        
              <div class="form-group">
                      <label for="Bike">Status: </label>
                     <?php echo $fetch->sname; ?>
                </div>
              </div>
            
            </div>
            

				
				
                </fieldset>
							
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
