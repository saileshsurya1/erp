<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<?php 
          $id=$_GET['id'];
          $query = mysqli_query($con,"SELECT x.*,y.`sname`,z.`distname`,b.`fullname`,c.`sname` as status_name FROM `crmretail_enquiry` x,`crmwtp_state` y,`crmwtp_district` z,`mstr_emp` b , `mstr_status` c WHERE x.`state_id`=y.`id` AND x.`createdby_id`=b.`id` AND x.`enqry_status`=c.`id` AND x.`district_id`=z.`id` AND x.`status`= '1' AND x.`id`=".$id);
          $fetch = mysqli_fetch_object($query);
?> 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Product Details: Suryam Group</title>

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



<script>
$(document).ready(function() { 
  startclock ();
})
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
                      <label for="Product">Sales Stage: </label>
					              <?php echo $fetch->sls_stg; ?>
                    </div>
					    </div>
		
				</div>
				<div class="col-lg-12">
                    <div class="col-lg-6">				
				    <div class="form-group">
                      <label for="Product">Created By: </label>
					              <?php echo $fetch->fullname; ?>
                    </div>
					    </div>
					<div class="col-lg-6">	
                    <div class="form-group">
                      <label for="Price">Costumer Name: </label>
                      <?php echo $fetch->custmr_name; ?>
                     
					  </div>
					</div>
				</div>
        <div class="col-lg-12">
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Email Id: </label>
                        <?php echo $fetch->email_id; ?>
                    </div>
              </div>
          <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Phone Number: </label>
                      <?php echo $fetch->mob_no; ?>
                     
            </div>
          </div>
        </div>
        <div class="col-lg-12">
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">State: </label>
                        <?php echo $fetch->sname; ?>
                    </div>
              </div>
          <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">District: </label>
                      <?php echo $fetch->distname; ?>
                     
            </div>
          </div>
        </div>
        <div class="col-lg-12">
          
                   <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Locality: </label>
                        <?php echo getLocalityName($con,$fetch->locality_id); ?>
                    </div>
              </div>
        </div>
        <div class="col-lg-12">
          
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Place: </label>
                        <?php echo $fetch->place; ?>
                    </div>
              </div>
          <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Follow Up Date: </label>
                      <?php echo $fetch->follow_date; ?>
                     
            </div>
          </div>
        </div>
        <div class="col-lg-12">
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Company Name: </label>
                        <?php echo $fetch->com_name; ?>
                    </div>
              </div>
          <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">GST No.: </label>
                      <?php echo $fetch->gst_no; ?>
                     
            </div>
          </div>
        </div>
        <div class="col-lg-12">
           <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Billing Address: </label>
                      <?php echo $fetch->bill_address; ?>
                     
            </div>
          </div>
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Shipping Address: </label>
                        <?php echo $fetch->ship_address; ?>
                    </div>
              </div>
         
        </div>

         <?php

$uid = $fetch->unique_id;

 $sql = "SELECT x.*,y.`prdct_name`,z.`sub_prdct_nme`,a.`model_name`,a.`price`  FROM `crmretail_enquiry_prdcts` x,`crmretail_prdct_ctg` y,`crmretail_subprdct` z,`crmretail_product_details` a WHERE x.`prdct_id`=y.`id` AND x.`sub_prdct_id`=z.`id` AND x.`model_id`=a.`id` AND x.`unique_id`=".$uid." AND x.`status`='1' ";

  $res = mysqli_query($con, $sql);

    
    while($fetchs = mysqli_fetch_object($res)) {?>
<div class="col-lg-12" style="margin-top: 20px;border:2px dotted grey;">       
      <div class="col-lg-12" style="margin-top: 20px;">
                    <div class="col-lg-6">				
				    <div class="form-group">
                      <label for="Product">Product Category: </label>
					  <?php echo $fetchs->prdct_name; ?>
                    </div>
					</div>
					<div class="col-lg-6">	
                    <div class="form-group">
                      <label for="Price">Sub Product: </label>
                      <?php echo $fetchs->sub_prdct_nme; ?>
					  </div>
					</div>
				</div>
        <div class="col-lg-12" >
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Model Name: </label>
            <?php echo $fetchs->model_name; ?>
                    </div>
          </div>
          <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Price: </label>
                      &#8377; <?php echo $fetchs->price; ?>
            </div>
          </div>
        </div>
				<div class="col-lg-12">
                    <div class="col-lg-6">              
                    <div class="form-group">
                      <label for="Product">Features: </label>
                   <?php 
                       
                        $model_id = $fetchs->model_id; 
                        
                      $tfeatnquery = mysqli_query($con , "SELECT x.`unique_id`,y.* FROM `crmretail_product_details` x , `crmretail_product_features` y WHERE x.`unique_id` = y.`unique_id` AND x.`id` = $model_id AND y.`status` = '1'");
                          
               while($rows = mysqli_fetch_object($tfeatnquery)){
                     
                    echo "<ol><li>".$rows->features."</li></ol>";}?>
                    </div>
                    </div>
                    <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Benefits: </label>
                      <?php 
                      
                      $benftquery = mysqli_query($con , "SELECT x.`unique_id`,y.* FROM `crmretail_product_details` x , `crmretail_product_benefits` y WHERE x.`unique_id` = y.`unique_id`  AND x.`id` = $model_id AND y.`status` = '1'");
                          
               while($row = mysqli_fetch_object($benftquery)){
                     
                    echo "<ol><li>".$row->benefits."</li></ol>";}?>
                     
                      </div>
                    </div>
                </div>
                <div class="col-lg-12">
                      <label for="Product">Images: </label><br>
                      <?php 
                      $imgquery = mysqli_query($con , "SELECT x.`unique_id`,y.* FROM `crmretail_product_details` x , `crmretail_product_image` y WHERE x.`unique_id` = y.`unique_id` AND x.`id` = $model_id AND y.`status` = '1'");
                          
               while($imgsql = mysqli_fetch_object($imgquery)){
                    $imgs = $imgsql->prdt_img;
                    ?>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <?php
                            if($imgs!=''){
                            echo '<a href="../master_hr/product_images/'.$imgs.'" data-lightbox="fa_idproof"><img src="../master_hr/product_images/'.$imgs.'" width="260" class="thumbnail" height="150"></a>';
                          }
                            ?>
                        </div>
                    </div>            
                    <?php } ?>
                </div>
                </div>
<?php   
 }
?>
<!-- for binding -->  



          <div class="col-lg-12" style="margin-top: 20px;">
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Enquiry Status: </label>
                        <?php echo $fetch->status_name; ?>
                    </div>
              </div>
          <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Mode Of Contact: </label>
                      <?php echo $fetch->mode_contact; ?>
                     
            </div>
          </div>
        </div> 
        <div class="col-lg-12">
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Where I Get?: </label>
                        <?php echo $fetch->portal_name; ?>
                    </div>
              </div>
              <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Final Price: </label>
                       &#8377; <?php echo $fetch->final_price; ?>
                    </div>
              </div>
          
          
        </div>  
  
         	
                </fieldset>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php');
        function getLocalityName($con,$locality_id)
        {
          $qry_soentry = mysqli_query($con, "SELECT x.* FROM `crmretail_locality` x where  x.id = '$locality_id'");
             $fch_soentry = mysqli_fetch_object($qry_soentry);
             return $fch_soentry->localityname;
        }
         ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>