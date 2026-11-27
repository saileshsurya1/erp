<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Rate Request Details: Suryam Group</title>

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

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<style>
  #disp th{
    text-align: center;
  }
</style>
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
                        <h5 class="page-header" style="color: brown;">Rate Request Details</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
  		   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
		<span style="float:right;">
		
		<button onclick="history.back()" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
		</span>	 	
				<fieldset>
<?php  

$id = $_GET['id'];

$ft_qry = mysqli_query($con,"SELECT x.*,y.`pname`,z.`fullname` FROM `pur_rate_request` x,`prj_project`y,`mstr_emp` z WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`id`=".$id);

$fetch = mysqli_fetch_object($ft_qry);

?>
			    <div class="col-lg-12">

			    		<div class="col-lg-6">
						    <div class="form-group">
						    	<label for="Date">Project Type :</label>
						    	<?php 
						    	$typ_t = mysqli_query($con,"SELECT prj_type as nw_id from mstr_rate_rqst_type WHERE id=".$fetch->prj_type);

$typ_ftch = mysqli_fetch_object($typ_t);
  
                                    echo $typ_ftch->nw_id; ?>
						    	
						    </div>
						</div>
     					<div class="col-lg-6">
						    <div class="form-group">
						    	<label for="Date">REQ No. :</label>
						    	<?php echo $fetch->req_no_rr; ?>
						    	
						    </div>
						</div>
				

               </div>
               	    <div class="col-lg-12">
               	    					<div class="col-lg-6">
						    <div class="form-group">
						    	<label for="Supplier Name">REQ Date :</label>
						    	
						    	
						    	  <?php echo $fetch->req_dte_rr; ?>
						    </div>
						</div>
     					<div class="col-lg-6">
						    <div class="form-group">
						    	<label for="Date">REQ By. :</label>
						    	
						    	 <?php echo $fetch->fullname; ?>
						    </div>
						</div>
		

               </div>
              <div class="col-lg-12">

     					<div class="col-lg-6">
						    <div class="form-group">
						    	<label for="Date">Project Name :</label>
						    	
						    	 <?php echo $fetch->pname; ?>
						    </div>
						</div>
								<div class="col-lg-6">
						    <div class="form-group">
						    	<label for="Supplier Name">Sub Project :</label>
						    	
						    	 <?php echo $fetch->sub_prjct; ?>
						    	  
						    </div>
						</div>

               </div>    
                             <div class="col-lg-12">
     					<div class="col-lg-6">
						    <div class="form-group">
						    	<label for="Date">Materials :</label>
						    	
						    	 <?php echo $fetch->mtrls; ?>
						    </div>
						</div>
								<div class="col-lg-6">
						    <div class="form-group">
						    	<label for="Supplier Name">Supplier Name :</label>
						    	
						    	 <?php echo $fetch->supplier; ?>
						    	  
						    </div>
						</div>

               </div>  
                     <div class="col-lg-12">
     					<div class="col-lg-6">
						    <div class="form-group">
						    	<label for="Date">Location :</label>
						    	 <?php echo $fetch->location; ?>
						    	
						    </div>
						</div>
	

               </div>      
				</fieldset><br><br>

					<fieldset>
                    <legend><h5><b>Material Details info:-</b></h5></legend>
                    <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
                                <th>Sl. No</th>
							    <th>Materials</th>
							    <th>Spec</th>
							    <th>UOM</th>
							    <th>Quantity</th>
							    <th>Rate</th>
							    <th>Amount</th>
							    <th>GST %</th>
							    <th>GST Amount</th>
							    <th>Total Amount</th>
							     <th>LPP Amount</th>


                        </tr>
                      </thead>

                      <?php 
                        
                        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name` FROM `pur_rate_request_materials` x,`prj_material` y WHERE x.`material_id`=y.`id` AND x.`unique_id`=".$fetch->unique_id);

                        $i = 1;
                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?> 
                            
                            <tbody>
                              <tr>
                              	<td><?php echo $i; ?></td>
                              	<td><?php echo $fetchs->material_name; ?></td>
                              		<td><?php echo $fetchs->specfn; ?></td>
                              			<td><?php echo $fetchs->uom; ?></td>
                              				<td><?php echo $fetchs->qty; ?></td>
                              					<td><?php echo $fetchs->rate; ?></td>
                              						<td><?php echo $fetchs->amnt; ?></td>
                              							<td><?php echo $fetchs->gst; ?></td>
                              								<td><?php echo $fetchs->gst_amnt; ?></td>
                              									<td><?php echo $fetchs->ttl_amnt; ?></td>
                              									<td>
                              										<?php $m_id = $fetchs->material_id;
//$test2 = "SELECT MAX(z.created_on),a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id'    UNION SELECT MAX(s.`created_on`),t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id' "; 
$mtrl_fetch = mysqli_query($con,"SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id' ) as L  ORDER BY L.created_on DESC ");	


   $fetchp2=mysqli_fetch_object($mtrl_fetch);
   


   $result2 = mysqli_query($con,"SELECT a.`rate` FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.`created_on`='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id' UNION SELECT t.`rate` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` and s.`created_on`='$fetchp2->yy' AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id'");


  

	

 //$result2 = mysqli_query($con,$test2);

if($rw = mysqli_num_rows($result2) > 0){
   $fetchp2=mysqli_fetch_object($result2);
                                                echo 'RS:'.$fetchp2->rate; }

         ?></td>
                             
                              </tr>
                            </tbody>

                            <?php
                          $i++; 
                          } ?>
                    
                    </table>
                </div>
				</fieldset>

				<fieldset>
					
						    <div class="col-lg-12">
     					<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Date">Sum Total Amount :</label>
						    	<?php echo $fetch->sum_ttl_amnt; ?>
						    	
						    </div>
						</div>
								<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Supplier Name">Total GST Amount :</label>
						    	
						    	
						    	  <?php echo $fetch->ttl_gst_amnt; ?>
						    </div>
						</div>
											<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Supplier Name">Final Amount :</label>
						    	
						    	
						    	  <?php echo $fetch->final_amount; ?>
						    </div>
						</div>

               </div>
               						    <div class="col-lg-12">
     					<div class="col-lg-6">
						    <div class="form-group">
						    	<label for="Date">Transportation :</label>
						    	<?php echo $fetch->transrport; ?>
						    	
						    </div>
						</div>
								<div class="col-lg-6">
						    <div class="form-group">
						    	<label for="Supplier Name">Pay Terms :</label>
						    	
						    	
						    	  <?php echo $fetch->pay_terms; ?>
						    </div>
						</div>


               </div>
                <div class="col-lg-12">
     					<div class="col-lg-6">
						    <div class="form-group">
						    	<label for="Date">Delivery Schedule :</label>
						    	<?php echo $fetch->dlvry_schdle; ?>
						    	
						    </div>
						</div>
								<div class="col-lg-6">
						    <div class="form-group">
						    	<label for="Supplier Name">Others :</label>
						    	
						    	
						    	  <?php echo $fetch->others; ?>
						    </div>
						</div>


               </div>              
				</fieldset>
        <!-- </div> -->
        <?php 
        $prsn_id = $_SESSION['ERP_SESS_ID'];

$result = mysqli_query($con,"SELECT * FROM `mstr_rate_rqst_stg_aaprvl` WHERE `stage_nm`='$fetch->next_stage' AND `apprvl_emp_id`='$prsn_id'");
if(mysqli_num_rows($result) > 0){

                                                      if($fetch->cncl_flag != '1' && $fetch->no_of_stgs !=$fetch->current_no_of_stages ) {?>

                                                        

                                                      <a href="javascript:void(0)" id="rr_cncl" class="btn btn-danger"><b>Cancel</b></a>

                                                     

                                                     <a href="pending_rate_rqst.php?apprv_id=<?php echo $fetch->id; ?>" onClick="return confirm('Are you sure to Approve?');" class="btn btn-success"><b>Approve</b></a>

                                                      <a href="javascript:void(0)" id="rr_revise" class="btn btn-info"><b>Revise</b></a>
                                                      <?php }
        }?>
				
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
                <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;">
    

  
  <tr style="background-color:#a2fc8b;">
    <th>Sl. No</th>
     
    <th>Stage</th>
    <th>By</th>
    <th>Date</th>
    
     
    
  </tr>

<?php
 $sql_fetchm = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `pur_rate_request_apprvl` x,`mstr_emp` y WHERE x.`approved_by`=y.`id` AND x.`rate_req_id`='$id' ");

    $j = 1;
  while($show = mysqli_fetch_object($sql_fetchm)){
 ?>

  <tr>
    <td><?php echo $j; ?></td>
    <td><?php echo $show->stage_name; ?></td>
    
    <td><?php echo $show->fullname; ?></td>
    <td><?php echo date('Y-m-d', strtotime($show->created_on)); ?></td>
    
  </tr>


    <?php $j++; } ?>
</table>
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

        <script>

     $(document).ready(function(){





        $("#rr_cncl").click(function(e){



                        //e.preventDefault();



                        var cncl = prompt( 'Why Do You Want To Cancel?');

                         var id = '<?php echo $fetch->id; ?>';



                       if (cncl != null) {

                      $.ajax({

                    url:"cncl_rate_rqst.php",

                    data:{cancel_rsn:cncl,nw_id:id},

                    type:'POST',

                    success:function(e) {

                     alert('Rate Request Cancelled Successfully');

                    }

                  });

           

} 



 else {

 prompt.close();



 }



          

           

        })

     })





</script>       



    <script>

     $(document).ready(function(){





        $("#rr_revise").click(function(e){



                        //e.preventDefault();



                        var rvise = prompt( 'Why Do You Want To Revise?');

                         var id = '<?php echo $fetch->id; ?>';



                       if (rvise != null) {

                      $.ajax({

                    url:"rvise_rate_rqst.php",

                    data:{revise_rsn:rvise,nww_id:id},

                    type:'POST',

                    success:function(e) {

                     alert('Rate Request Revised Successfully');

                    }

                  });

           

} 



 else {

 prompt.close();



 }



          

           

        })

     })





</script> 

    </body>
</html>
