<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<?php 
          $id=$_GET['id'];
          $query = mysqli_query($con,"SELECT x.*,y.*,a.`sname`,b.`distname` FROM `crmwtp_quotation` x,`crmwtp_enquiry` y,`crmwtp_state` a,`crmwtp_district` b WHERE x.`customer_id`=y.`id` AND y.`state_id`=a.`id` AND y.`district_id`=b.`id` AND x.`status`='1' AND x.`id`=".$id);
          $fetch = mysqli_fetch_object($query);
?> 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Quotation: Suryam Group</title>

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

    </head>
    <body>

                <!-- Body Starts Here -->    
	 	<div class="container">
				<fieldset>
          <span style="float:right;">
                            <a  class="btn btn-success btn-xs" onclick="javascript:window.print();" style="font-weight: bold;">Print</a>
                         </span>  
                    <legend><h5></h5></legend>	
                    <div class="col-lg-12" align="center">
                     <p><img src="../images/quote.png" align="center" width="350" class="center" height="80" ></p>
                     <p ><b><u>Plot No.6,Gali No.6,Ashok Vihar,Phase-3,Gurgaon-122001,Call Us:7377432535 / 7377125121</u></b></p>
                      <p ><b><u>E-Mail:surya.infra001@gmail.com</u></b></p>

                    </div >
                    

                    <div class="col-lg-12">
                      <div class="col-lg-3">        
                         <div class="form-group">
                      <p style="color: red;text-decoration-line: underline;"><b>Ref No:<?php echo $fetch->ref_no; ?></b></p>
                      
                    </div>
                    </div>
                    <div class="col-lg-6">        
                         <div class="form-group">
                    
                        
                    </div>
                    </div>
                    
                    <div class="col-lg-3">        
                         <div class="form-group">
                          <span style="float:right;">
                      <p style="color: red;text-decoration-line: underline;"><b>Date:<?php echo $fetch->quote_date; ?> </b></p>
                   </span>
                    </div>
                    </div>
                    </div>
                    <div class="col-lg-12">
                      <div class="col-lg-3">        
                         <div class="form-group">
                      <p><b>TO,</b></p>
                      <p><b>Mr. / Mrs. <?php echo $fetch->custmr_name; ?></b></p>
                      <p><b><?php echo $fetch->place; ?> , <?php echo $fetch->distname; ?></b></p>
                      <p><b><?php echo $fetch->sname; ?></b></p>
                      <p><b>Email:<?php echo $fetch->email_id; ?></b></p>
                      <p><b>Mobile:<?php echo $fetch->mob_no; ?></b></p>
                    </div>
                    </div>
                    
                    </div>
                  

                    <div class="col-lg-12">
                      <div class="col-lg-1">        
                         <div class="form-group">
                   
                    </div>
                    </div>
                    <!-- <div class="col-lg-10" >        
                         <div class="form-group">
                   <p style="background-color: yellow;font-size:20px;color:red;"><b>Subject-“<?php //echo $fetch->model_name; ?>”</b></p>
                    </div>
                    </div> -->
                    
                    </div>
                    

                    <div class="col-lg-12">
                      <div class="col-lg-3">        
                         <div class="form-group">
                     <p style="color: red;"><b>Dear Sir / Mam , </b></p>
                     <p></p>
                    </div>
                    </div>
                    
                    
                    </div>
                

                    <div class="col-lg-12">
                      <div class="col-lg-12">        
                         <div class="form-group">
                     This has reference to our discussion and video screening of our product. I am attaching herewith quotation of the machine for your kind approval and onward processing.
                    </div>
                    </div>
                    
                    
                    </div>
                    <div class="col-lg-12">
                      <div class="col-lg-12">        
                         <div class="form-group">
                    I would like to brief the product feature and benefit once again.
                    </div>
                    </div>
                    
                    
                    </div>
                     
                    <?php

$uid = $fetch->unique_id;

 $sql = "SELECT x.*,y.`model_id` FROM `crmwtp_product_details` x,`crmwtp_enquiry_prdcts` y WHERE y.`unique_id`=".$uid." AND x.`id`=y.`model_id` AND y.`status`='1' ";
  $res = mysqli_query($con, $sql);

    
    while($fetchs = mysqli_fetch_object($res)) {?>
<div class="col-lg-12" style="margin-top: 20px;">       
      <div class="col-lg-12" style="margin-top: 20px;">
                    <div class="col-lg-6">        
            <div class="form-group">
                      <label for="Product">Product Name: </label>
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
                        
                      $tfeatnquery = mysqli_query($con , "SELECT x.`unique_id`,y.* FROM `crmwtp_product_details` x , `crmwtp_product_features` y WHERE x.`unique_id` = y.`unique_id` AND x.`id` = $model_id AND y.`status` = '1'");
                          
               while($rows = mysqli_fetch_object($tfeatnquery)){
                     
                    echo "<ul><li>".$rows->features."</li></ul>";}?>
                    </div>
                    </div>
                    <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Benefits: </label>
                      <?php 
                      
                      $benftquery = mysqli_query($con , "SELECT x.`unique_id`,y.* FROM `crmwtp_product_details` x , `crmwtp_product_benefits` y WHERE x.`unique_id` = y.`unique_id` AND x.`id` = $model_id AND y.`status` = '1'");
                          
               while($row = mysqli_fetch_object($benftquery)){
                     
                    echo "<ul><li>".$row->benefits."</li></ul>";
                  }?>
                     
                      </div>
                    </div>
                </div>
               
                </div>
<?php   
 }
?>
                    

                    <div class="col-lg-12" style="margin-top: 20px;">
                      <div class="col-lg-12">        
                         <div class="form-group">
                     <p>We have attached the complete product quotation for your onward action.</p>
                     <p>Request you to Kindly process the same and arrange for the supply order.</p>
                    </div>
                    </div>
                    
                    
                    </div>
                   
                   

                    <div class="col-lg-12">
                      <div class="col-lg-12">        
                         <div class="form-group">
                    <p style="font-size:15px;color:green;"><b>Thanking You,</b></p>
                    <p style="font-size:15px;color:red;"><b><u>Surya Industries</u></b></p>
                     <p style="font-size:15px;color:red;"><b><u>Mobile: 7377125121<u></b></p>
                    </div>
                    </div>
                    
                    
                    </div>


				
                </fieldset>
                <fieldset style="margin-top:100px;">
                    <legend><p style="text-align: center;color:blue;"><b><u>QUOTATION</u></b></p></legend>
                    
                    <div class="col-lg-12">
                                 <div class="table-responsive">
                                    <table class="table table-bordered" >
                                        
                                         <tbody>
                                                        
                     

<tr><td>Transit Insurance</td><td><?php echo $fetch->transt_ins; ?></td></tr>
<tr><td>Transportation</td><td><p> <?php echo $fetch->transport; ?></p></td></tr>
<tr><td>Packing and forwarding</td><td><?php echo $fetch->packaging; ?></td></tr>
<tr><td>Onsite Installation charges</td><td><p><span style="color: red;"><b><?php echo $fetch->instl_chrg; ?></b></span></p></td>
</tr>
<tr><td>Payment Term</td><td> <?php echo $fetch->pymnt_trm; ?></td></tr>
<tr><td>Delivery Period</td><td><p><b><?php echo $fetch->delivery_prd; ?></b></p></td></tr>
<tr><td>Price Escalation Guarantees</td><td> <?php echo $fetch->escltn_grnte; ?></td></tr>
<tr><td>Minimum Order Quantity</td><td><?php echo $fetch->min_ordr; ?></td></tr>
                                               

                                             </tbody>
                                            </table>
                                    </div>
                                  </div>
                    <div class="col-lg-12">
                      <div class="col-lg-12">        
                         <div class="form-group">
                     <p><b><u>TERMS AND CONDITIONS</u></b></p>
                      
                    </div>
                    </div>
                   
                    </div>
                     <div class="col-lg-12">
                      <div class="col-lg-0.5">        
                         <div class="form-group">
                      
                    </div>
                    </div>
                      <div class="col-lg-11">        
                         <div class="form-group">
                     <ul>
                       
                       <li><b>MATERIALS CARRY WARRENTY FOR 90 DAYS .<span style="background-color:#00ff44;">AFTER 90 DAYS IF SERVICE REQUIRED CHARGES AT RS.1000/- WILL HAVE TO BE PAID BY CUSTOMERS</span> FOR DEPUTING OUR TECHNICIANS.</b></li>
                       <li><b><span style="background-color:yellow;color:red; ">IF ANY MODIFICATION / ALTERNATION OR WEILDING REQUIRED DURING THE COURSE OF INSTALLATION, CUSTOMERS ARE REQUESTED TO ARRANGE THE SAME LOCALLY & ASSIST OUR TECHNICIAN TO CARRY THE JOB SATISFACTORILY.</span></b></li>
                       <li><b>WARRENTY DONOT COVER UNIVERSAL JOINTS, CUTTING BLADES, CONSUMABLES, NORMAL WEAR AND TEAR, MISHANDLING OR ACCIDENT AND DAMAGE DUE TO ROCK STRIKE.</b></li>
                       <li><b>MATERIALS DESPTCHED THROUGH TRANSPORT ARE TO BE TAKEN DELIVERY WITHIN 7DAYS. WE ARE NOT RESPONSIBLE FOR DEMMURAGE OR ANY OTHER ADDITIONAL CHARGES LEVIED BY TRANSPORT COMPANY DUE TO DELAY ON YOUR SIDE.</b></li>
                       <li><b><span style="color:red; ">IT IS YOUR SOLE RESPONSIBILITY TO COMPLETE THE FORMALITIES IF ANY FROM THE LOCAL AUTHORITY OF YOUR PLACE IN USING THIS MACHINE ATTACHED TO TRACTOR.WE ARE NOT RESPONSIBLE FOR ANY KIND OF OBJECTIONS.</span></b></li>
                       <li><b>MACHINE ONCE SUPPLIED WILL NOT BE TAKEN BACK IN ANY CIRCUMSTANCES.</b></li>
                     </ul>
                      
                    </div>
                    </div>
                   
                    </div>
             
                    <div class="col-lg-12">
                      <div class="col-lg-12">        
                         <div class="form-group">
                     <p><b><span style="color:blue;"><u>Surya International</u></span></b></p>
                     <p><b><span style="color:red;">Plot no-4, gali no-5,</span></b></p>
                     <p><b><span style="color:red;">Ashok Vihar Phase-3</span></b></p>
                     <p><b><span style="color:red;">Gurgaon-122001, New Delhi</span></b></p>
                     <p><b><span style="color:blue;"><u>Mobile: 7377125121 /7377432535</u></span></b></p>

                      
                    </div>
                    </div>
                   
                    </div>

                   

                  </fieldset>
							</div>
				
    </body>
</html>