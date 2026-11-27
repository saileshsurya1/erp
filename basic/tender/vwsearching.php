<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php

    $history="-1";
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>View Searching Details: Suryam Group</title>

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

        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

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
          <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
		   <?php require_once('../header.php'); // include Header Portion ?>
		   <?php require_once('../menu.php'); // include Menu Portion ?>
          </nav>

          <?php   

            $id=$_GET['id'];
             
            $sql_fetch = mysqli_query($con,"SELECT x.*, y.fullname, z.sname FROM `tend_searching` x, `mstr_emp` y, `tend_state` z WHERE x.`searchby`=y.`id` AND x.`state`=z.`id` AND x.`status`='1' AND x.`id`='$id'");
			//echo "SELECT x.*, y.fullname, z.sname FROM `tend_searching` x, `mstr_emp` y, `tend_state` z WHERE x.`searchby`=y.`id` AND x.`state`=z.`id` AND x.`status`='1' AND x.`id`='$id'";

            $fetch = mysqli_fetch_object($sql_fetch);
			//$fteng = $fetch->qfyst;
          ?>
		  <?php
           //if (isset($_POST['upusrsbmt']))
		   //{	
           	  //$id = $_GET['id'];
			  
	          //$bideng = mysqli_real_escape_string($con, $_POST['bideng']);
	   
        // $updtsr = "UPDATE `tend_searching` SET `bideng`='$bideng' WHERE `is_bid_done`= '0' AND `id`=".$id; 
		// $updsql = mysqli_query($con, $updtsr);
		// if($updsql) 
		 //{
		 //$msg = "Assign Bidding Engineer successfully.";
		// }
        //else {
        // $msg = "Problem occurs during updation of Bidding Engineer";
         //}
		  // }
          	   
		  ?>

          <div id="page-wrapper">
				    <div class="row">
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Searching Details</h3>
                </div>
              </div>
              <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

            <div class="row">
            <!-- Body Starts Here -->    

        		  <span style="float:right;">
                <!-- <a href="mngapproval.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a> -->
                <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				</span>
				<!--<a href="mngsearching.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
        		  -->
               
              <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>

              <div class="row">
                <div class="col-lg-12">
                  <fieldset>
                    <legend><h5><b style="color: #148c98; margin-left: 20px;">Tender Details</b></h5></legend>
                    <div class="col-lg-12">
                      <div class="col-lg-12">
                        <div class="form-group">
                            <label for="tname" style="text-decoration: underline;">Tender Name: </label>
                            <?php echo $fetch->tndrname; ?>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-12">    
                      <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="form-group">
                          <label for="tcode">Tender Code: </label>
                          <?php echo $fetch->tndrcode; ?>
                        </div>
                      </div>
                      <div class="col-lg-4 col-md-6 col-sm-6">
                          <div class="form-group">
                              <label for="tnum">Tender Number: </label>
                              <?php echo $fetch->tndrnum; ?>
                          </div>
                      </div>
					   <div class="col-lg-4 col-md-6">
                        <div class="form-group">
                          <label for="tid">Tender ID: </label>
                          <?php echo $fetch->tndrid; ?>
                        </div>
                      </div>
					   <!--<div class="col-lg-3 col-md-6">
                        <div class="form-group">
                          <label for="tid">Tender Organisation: </label>
                          <?php //echo $fetch->tndorg;
						             //$organisation = $fetch->tndorg;
                                            //$orgqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$organisation'");
                                            //$fthorg = mysqli_fetch_object($orgqr);
                                            //echo $fthorg->organisation;
											 ?>
                        </div>
                      </div>-->
					 
                    </div>
                    <div class="col-lg-12">
					<div class="col-lg-2">
                        <div class="form-group">
                          <label for="stat">State: </label>
                          <?php echo $fetch->sname; ?>
                        </div>
                      </div>
					   <div class="col-lg-2">
                          <div class="form-group">
                            <label for="pdt">Publish Date: </label>
                            <?php echo $fetch->pubdt; ?>
                          </div>
                        </div>
                     
                      <div class="col-lg-4 col-md-6">
                        <div class="form-group">
                          <label for="onsublast">Submission Last Date (Online): </label>
                          <?php echo $fetch->onsubdt; ?>
                        </div>
                      </div>
                      <div class="col-lg-4 col-md-6">
                        <div class="form-group">
                          <label for="offsublast">Submission Last Date (Offline): </label>
                          <?php echo $fetch->offsubdt; ?>
                        </div>
                      </div>
                    </div>
					
					<div class="col-lg-12">
					<div class="col-lg-4">
                          <div class="form-group">
                            <label for="predttm">Pre-Bid Meeting Date & Time: </label>
                            <?php echo $fetch->bidmeetdt; ?>
                          </div>
                        </div>
					<div class="col-lg-4">
                          <div class="form-group">
                            <label for="bdopndt">Bid Opening Date: </label>
                            <?php echo $fetch->tchbidodt; ?>
                          </div>
                        </div>
						
						<div class="col-lg-4">
                          <div class="form-group">
                            <label for="tsmode">Submission Mode: </label>
                            <?php echo $fetch->tndrsubmode; ?>
                          </div>
                        </div>
						
					
					</div>
					
                  </fieldset>
                
                  <fieldset>
                    <legend><h5><b style="color: #148c98; margin-left: 20px;">Search Details</b></h5></legend>
                    <div class="col-lg-12">
				  <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="form-group">
                          <label for="srchby">Search By: </label>
                          <?php echo $fetch->fullname; ?>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="form-group">
                          <label for="srchdt">Search Date: </label>
                          <?php echo $fetch->searchdt; ?>
                        </div>
                      </div>
					   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="sweb">Source Website: </label>
                          <?php echo $fetch->srcweb; ?>
                        </div>
                      </div>
					  <div class="col-lg-3">
                        <div class="form-group">
                          <label for="epweb">E-Procurement Website: </label>
                          <?php echo $fetch->eprcrweb; ?>
                        </div>
                      </div>
					  </div>
					  
					  <div class="col-lg-12">
					   <div class="col-lg-4">
                        <div class="form-group">
                          <label for="dweb">Department Website: </label>
                          <?php echo $fetch->departweb; ?>
                        </div>
                      </div>    
					  <div class="col-lg-4">
                        <div class="form-group">
                          <label for="cntr">Country: </label>
                          <?php echo $fetch->cntry; ?>
                        </div>
                      </div>
					  <div class="col-lg-4">
                        <div class="form-group">
                          <label for="depart">Department: </label>
                          <?php
                            $dprtid = $fetch->dprtmnt;
                            $getdprt = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$dprtid'");
                            $getnmdprt = mysqli_fetch_object($getdprt);
                            echo $getnmdprt->department;
                          ?>
                        </div>
                      </div>
					  </div>
					  
					  <div class="col-lg-12">
					  <div class="col-lg-3">
                          <div class="form-group">
                            <label for="add">Address: </label>
                            <?php echo $fetch->address; ?>
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="cntct">Contact Person: </label>
                            <?php echo $fetch->conprsn; ?>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label for="cnprsn">Contact Number of The Person: </label>
                            <?php echo $fetch->contact; ?>
                          </div>
                        </div>
                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="cnmail">Email ID of The Contact Person: </label>
                            <?php echo $fetch->conemail; ?>
                          </div>
                        </div>
					  
					  </div>
					 
                  </fieldset>
                               
                        <fieldset>
                            <legend><h5><b style="color: #148c98; margin-left: 20px;">Others</b></h5></legend>
                            <div class="col-lg-12">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="gelig">Project Type: </label>
                                        <?php echo $fetch->prjtyp; ?>
                                    </div>
                                </div>
								<div class="col-lg-3">
                                   <div class="form-group">
                                    <label for="sgmnt">Segment: </label>
                                     <?php echo $fetch->segment; ?>
                                   </div>
                                 </div>
								 <div class="col-lg-3">
                                   <div class="form-group">
                                     <label for="ttype">Type of Tender: </label>
                                      <?php echo $fetch->tndrtype; ?>
                                     </div>
                                     </div>
							   <div class="col-lg-3">
                                  <div class="form-group">
                                   <label for="tpstd">Actual Tender Type: </label>
                                    <?php echo $fetch->slcttd; ?>
                                  </div>
                                 </div>
								</div>
                               
                        </fieldset>

                        <fieldset>
                           <legend><h5><b style="color: #148c98; margin-left: 20px;">Finance</b></h5></legend>
						 <div class="col-lg-12">
						   <div class="col-lg-3">
                          <div class="form-group">
                            <label for="equan">Estimated Quantity: </label>
                            <?php echo $fetch->estquan; ?>
                          </div>
                        </div>
						<div class="col-lg-3">
                          <div class="form-group">
                            <label for="einrcost">Estimated Cost (INR): </label>
                            <?php echo "₹ ".$fetch->inrecost; ?>
                          </div>
                        </div>
						<div class="col-lg-3">
                          <div class="form-group">
                            <label for="secdpst">EMD/Security Deposit (INR): </label>
                            <?php echo "₹ ".$fetch->secdpst; ?>
                          </div>
                        </div>
						<div class="col-lg-3">
                              <div class="form-group">
                                  <label for="shpofemd">Shape of EMD: </label>
                                  <?php echo $fetch->emdshp; ?>
                              </div>
                          </div>
				      </div>
					  <div class="col-lg-12">
					        <div class="col-lg-4">
                               <div class="form-group">
                                <label for="telig" style="text-decoration: underline;">Technical Eligibility: </label>
                                   <?php echo $fetch->techelig; ?>
                                </div>
                             </div>
							<div class="col-lg-4">
                            <div class="form-group">
                                <label for="felig" style="text-decoration: underline;">Financial Eligibility: </label>
                                  <?php echo $fetch->finelig; ?>
                                   </div>
                            </div>
							<div class="col-lg-4">
                                <div class="form-group">
                                <label for="geligjv" style="text-decoration: underline;">General Eligibility: </label>
                                  <?php echo $fetch->genelig; ?>
                                 </div>
                                </div>
					     </div>
						 
						 <div class="col-lg-12">
						 <div class="col-lg-6">
                                    <div class="form-group">
                                      <label style="text-decoration: underline;">Tender Documents: </label>
                                      <table class="table table-bordered">
                                        <thead>
                                          <tr style="color: #900c09;">
                                            <th>#</th>
                                            <th>Attachments</th>
                                          </tr>
                                        </thead>
                                        <?php
                                          $sl = 1;
                                          $tdocsq = mysqli_query($con, "SELECT * FROM `tend_searching_tendocs` WHERE `unique_code`='$fetch->unique_code'");

                                          $count_tdocs = mysqli_num_rows($tdocsq);

                                          if ($count_tdocs > 0) {
                                             while ($td = mysqli_fetch_object($tdocsq)) {
                                        ?>
                                        <tbody>
                                          <tr>
                                            <td><?php echo $sl; ?></td>
                                            <td>
                                              <strong><a style="text-decoration: none;" href="dwnldtd.php?id=<?php echo $td->id; ?>&&download_file=<?php echo $td->updtendocs; ?>"><?php echo $td->updtendocs; ?></a></strong>
                                            </td>
                                          </tr>
                                        </tbody>
                                        <?php
                                            $sl++;
                                            }
                                          }
                                        ?>
                                      </table>
                                    </div>
                                  </div>
								  
								 <div class="col-lg-6">
                                    <div class="form-group">
                                      <label style="text-decoration: underline;">Corrigendums: </label>
                                      <table class="table table-bordered">
                                        <thead>
                                          <tr style="color: #900c09;">
                                            <th>#</th>
                                            <th>Attachments</th>
                                          </tr>
                                        </thead>
                                        <?php
                                          $slno = 1;
                                          $que = mysqli_query($con, "SELECT * FROM `tend_searching_upldcrgndm` WHERE `unique_code`='$fetch->unique_code'");

                                          $count = mysqli_num_rows($que);

                                          if ($count > 0) {
                                             while ($res = mysqli_fetch_object($que)) {
                                        ?>
                                        <tbody>
                                          <tr>
                                            <td><?php echo $slno; ?></td>
                                            <td>
                                              <strong><a style="text-decoration: none;" href="dwnldcr.php?id=<?php echo $res->id; ?>&&download_file=<?php echo $res->updcrgndm; ?>"><?php echo $res->updcrgndm; ?></a></strong>
                                            </td>
                                          </tr>
                                        </tbody>
                                        <?php
                                            $slno++;
                                            }
                                          }
                                        ?>
                                      </table>
                                    </div>
                                  </div>
								  <div class="col-lg-3">
                              <div class="form-group">
                                  <label for="qlst">Qualifying Status: </label>
                                  <?php echo $fetch->qfyst; ?>
                              </div>
                          </div>
								  
						 </div>
                        </fieldset>
						
						<?php
					//if($fetch->qfyst == 'Yes')//// Show the form if addsearching's Qualifying Status=yes 
						//{
							?>
		    <!-- <form name="form" method="post"  class="forms-sample" enctype="multipart/form-data">
            		
			<div class="col-lg-12">
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="bideng">Alloted Bidding Engineer</label>
				  
                  <select name="bideng" class="form-control" id="bideng">
				 
                    <option value="">--- Select Bidding Engineer ---</option>
                  <?php
                    //$bidqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                   // while ($getbid = mysqli_fetch_object($bidqry)) {
                     // echo "<option value='".$getbid->id."'>".$getbid->fullname."</option>";
                   // }
                    ?>

                  </select>
                </div>
              </div>
            </div>   
         <div class="col-lg-12">
  	     <input type="submit" name="upusrsbmt" id="upusrsbmt" value="submit" class="btn btn-success mr-2" style="float:right;">
  				</div>
			
   </form>	-->
		 
   <?php
		//}
        ?>
						
                    </div>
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

