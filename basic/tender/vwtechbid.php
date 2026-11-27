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

        <title>View Tech Bid Details: Suryam Group</title>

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
            $sql_fetch = mysqli_query($con,"SELECT x.*, y.* FROM `tend_techbid` x, `tend_searching` y WHERE x.`srch_id`=y.`id` AND x.`unique_code`=y.`unique_code` AND x.`status`='1' AND x.`id`=".$id);
		
            $fetch = mysqli_fetch_object($sql_fetch);
          ?>

          <div id="page-wrapper">
				    <div class="row">
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Tech Bid Details</h3>
                </div>
              </div>
              <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

            <div class="row">
            <!-- Body Starts Here -->    

        		  <span style="float:right;">
                <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
        		  </span>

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
								
								<div class="col-lg-3 col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label for="tndorg">Tender Organisation/Company: </label>
                                        <?php 
										 $orgs = $fetch->tndorg;
                                            $orgnsqr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$orgs'");
                                            $fthorgns = mysqli_fetch_object($orgnsqr);
                                            echo $fthorgns->department;
											 ?>
										
                                    </div>
                                </div>
								
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label for="state">State: </label>
                                        <?php
										  
                                            $st = $fetch->state;
                                            $stsqr = mysqli_query($con, "SELECT `sname` FROM `tend_state` WHERE `id`='$st'");
                                            $fthst = mysqli_fetch_object($stsqr);
                                            echo $fthst->sname;
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
							<div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label for="bdipubdt">Bidding Publish Date: </label>
                                        <?php echo $fetch->bdipubdt; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label for="onlstdt">Last Date (Online): </label>
                                        <?php echo $fetch->onsubdt; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label for="offlstdt">Last Date (Offline): </label>
                                        <?php  echo $fetch->offsubdt; ?>
                                    </div>
                                </div>
								</div>
								<div class="col-lg-12">
								<div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label for="bidmeetdt">Pre-Bid Meeting Date & Time: </label>
                                        <?php echo $fetch->bidmeetdt; ?>
                                    </div>
                                </div>
								<div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label for="bidopdt">Bidding Opening Date: </label>
                                        <?php echo $fetch->bidopdt; ?>
                                    </div>
                                </div>
								<div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label for="compldt">Completion Period: </label>
                                        <?php echo $fetch->compldt; ?>
                                    </div>
                                </div>
								</div>
								<div class="col-lg-12">
								<div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label for="tendocmnt">Tender Document Executive: </label>
                                        <?php  
										
                                            $tndexe = $fetch->tendocmnt;
                                            $tndexeqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$tndexe'");
                                            $fthexe = mysqli_fetch_object($tndexeqr);
                                            echo $fthexe->fullname;
                                        ?>
										
                                    </div>
                                </div>
								<div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label for="lisondoc">Liasion Executive: </label>
                                        <?php 
										 $lisexe = $fetch->lisondoc;
                                            $lisexeqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$lisexe'");
                                            $fthlsexe = mysqli_fetch_object($lisexeqr);
                                            echo $fthlsexe->fullname;
										?>
                                    </div>
                                </div>
								<div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label for="lisonagt">Liasion Agent: </label>
                                        <?php echo $fetch->lisonagt; ?>
                                    </div>
                                </div>
								</div>
								<div class="col-lg-12">
								 <div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label for="submode">Submission Mode: </label>
                                        <?php echo $fetch->submode; ?>
                                    </div>
                                </div>
								<div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label for="anpblmon">Any Problem Online: </label>
                                        <?php echo $fetch->anpblmon; ?>
                                    </div>
                                </div>
								<div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label for="hlpdk">Help Desk: </label>
                                        <?php echo $fetch->hlpdk; ?>
                                    </div>
                                </div>
								</div>
								<div class="col-lg-12">
								<div class="col-lg-3 col-md-6">
                                    <div class="form-group">
                                        <label for="tndqnty">Tender Quantity: </label>
                                        <?php echo $fetch->tndqnty; ?>
                                    </div>
                                </div>
								<div class="col-lg-3 col-md-6">
                                    <div class="form-group">
                                        <label for="tndvle">Tender Value: </label>
                                        <?php echo $fetch->tndvle; ?>
                                    </div>
                                </div>
								<div class="col-lg-3 col-md-6">
                                    <div class="form-group">
                                        <label for="apldqnty">Applied Quantity: </label>
                                        <?php echo $fetch->apldqnty; ?>
                                    </div>
                                </div>
								<div class="col-lg-3 col-md-6">
                                    <div class="form-group">
                                        <label for="apldvle">Applied Value: </label>
                                        <?php echo $fetch->apldvle; ?>
                                    </div>
                                </div>
								</div>
								<div class="col-lg-12">
								<div class="col-lg-3 col-md-6">
                                    <div class="form-group">
                                        <label for="emdvle">EMD Value: </label>
                                        <?php echo $fetch->emdvle; ?>
                                    </div>
                                </div>
								<div class="col-lg-3 col-md-6">
                                    <div class="form-group">
                                        <label for="emdshp">EMD Value Shape: </label>
                                        <?php echo $fetch->emdshp; ?>
                                    </div>
                                </div>
								<div class="col-lg-3 col-md-6">
                                    <div class="form-group">
                                        <label for="docfee">Document Fee: </label>
                                        <?php echo $fetch->docfee; ?>
                                    </div>
                                </div>
								<div class="col-lg-3 col-md-6">
                                    <div class="form-group">
                                        <label for="docshp">Document Fee Shape: </label>
                                        <?php echo $fetch->docshp; ?>
                                    </div>
                                </div>
								</div>
								<div class="col-lg-12">
								<div class="col-lg-3 col-md-6">
                                    <div class="form-group">
                                        <label for="prcsfee">Processing Fee: </label>
                                        <?php echo $fetch->prcsfee; ?>
                                    </div>
                                </div>
								<div class="col-lg-3 col-md-6">
                                    <div class="form-group">
                                        <label for="prcshp">Processing Fee Shape: </label>
                                        <?php echo $fetch->prcshp; ?>
                                    </div>
                                </div>
								<div class="col-lg-3 col-md-6">
                                    <div class="form-group">
                                        <label for="rgstfee">Registration Fee: </label>
                                        <?php echo $fetch->rgstfee; ?>
                                    </div>
                                </div>
								<div class="col-lg-3 col-md-6">
                                    <div class="form-group">
                                        <label for="rgstshp">Registration Fee Shape: </label>
                                        <?php echo $fetch->rgstshp; ?>
                                    </div>
                                </div>
                            </div>
							
                        </fieldset>

                        <fieldset>
                            <legend><h5><b style="color: #148c98; margin-left: 20px;">Bidding Details</b></h5></legend>
                            <div class="col-lg-12">
                                <div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label>Bidding Company: </label>
                                        <?php
                                            $bidcmp = $fetch->bidcmpny;
                                            $cmpqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$bidcmp'");
                                            $fthcmp = mysqli_fetch_object($cmpqr);
                                            echo $fthcmp->organisation;
                                        ?>
                                    </div>
                                </div>
								<div class="col-lg-4">
                                    <div class="form-group">
                                        <label>IS JV REQUIRED: </label>
                                        <?php echo $fetch->jvrq; ?> 
                                    </div>
							   </div>
							   
							   <div class="col-lg-4">
									<div class="form-group">
                                        <label>JV Name:</label>
                                        <?php echo $fetch->jvname; ?> 
                                    </div>
									</div>
							   
								</div>
								<div class="col-lg-12">
								
									<div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label style="text-decoration: underline;">Scope Of Work: </label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                   
													<th>Scope of Work</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $scpqr = mysqli_query($con, "SELECT * FROM `tend_techbid_workscope` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_scp = mysqli_num_rows($scpqr);

                                                if ($count_scp > 0) {
                                                   while ($scp = mysqli_fetch_object($scpqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
                                                   
													 <td>
                                                        <strong><?php echo $scp->scpwrk; ?></strong>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>                                                    
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
							
                                <div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label>Check List Prepared ?: </label>
                                        <?php echo $fetch->chklst; ?>
                                    </div>
                                </div>
								<div class="col-lg-4">
                                    <div class="form-group">
                                        <label style="text-decoration: underline;">Check List </label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                    <th>Attachments</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $lstbdqr = mysqli_query($con, "SELECT * FROM `tend_techbid_checklist` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_lstbd = mysqli_num_rows($lstbdqr);

                                                if ($count_lstbd > 0) {
                                                   while ($lstbd = mysqli_fetch_object($lstbdqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="dwnldlist.php?id=<?php echo $lstbd->id; ?>&&download_file=<?php echo $lstbd->upldlstsht; ?>"><?php echo $lstbd->upldlstsht; ?></a></strong>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
								
								</div>
								<div class="col-lg-12">
								
									<div class="col-lg-6">
                                    <div class="form-group">
                                        <label style="text-decoration: underline;">Corrigendum Date Extension</label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                    
													<th>Last Date Online</th>
													<th>Last Date Offline</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $crgqr = mysqli_query($con, "SELECT * FROM `tend_techbid_crgdmdate` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_crgd = mysqli_num_rows($crgqr);

                                                if ($count_crgd > 0) {
                                                   while ($crgd = mysqli_fetch_object($crgqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
                                                    
													 <td>
                                                        <strong><?php echo $crgd->onlstdtc; ?></strong>
                                                    </td>
													
													
													 <td>
                                                        <strong><?php echo $crgd->offlstdtc; ?></strong>
                                                    </td>
													
                                                </tr>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
								<div class="col-lg-6 col-md-6">
							  <label style="text-decoration: underline;">Person Responsable</label>
                                    <div class="form-group">
                                        <label>Bidding Engineer: </label>
                                        <?php
                                            $bideng = $fetch->bideng;
                                            $bidqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$bideng'");
                                            $fthbid = mysqli_fetch_object($bidqr);
                                            echo $fthbid->fullname;
                                        ?>
                                    </div>
                                </div>
								
                            </div>
							
							
                        </fieldset>

                        <fieldset>
                      <legend><h5><b style="color: #148c98; margin-left: 20px;">Attachments</b></h5></legend>
                     <div class="col-lg-12">
					<div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            
                            <!-- .panel-heading -->
                            <div class="panel-body">
                                <div class="panel-group" id="accordion">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Technical</a>
                                            </h4>
                                        </div>
                                   <div id="collapseOne" class="panel-collapse collapse">
                                    <div class="panel-body">
                                     <div class="col-lg-12">
                                       <div class="form-group">
                                        <label style="text-decoration: underline;">Technical Documents</label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
													<th>Requirement</th>
													<th>Reference Page No.</th>
                                                    <th>Attachments</th>
													<th>Document In Support Of Eligibility</th>
													<th>Person Responsable</th>
													<th>Upload Document</th>
													<th>Remark</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
												
                                                $tdqr = mysqli_query($con, "SELECT * FROM `tend_techbid_techdocs` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_td = mysqli_num_rows($tdqr);

                                                if ($count_td > 0) {
                                                   while ($td = mysqli_fetch_object($tdqr)) {
                                            ?>
                                            <tbody>
                                                <?php if ($td->tchtype!=2) {
                                                    ?>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
													<td><?php echo $td->docname; ?></td>
													<td><?php echo $td->rfcpgno; ?></td>
													
                                                    <td>
                                                        <strong><a href="dwnldtech.php?id=<?php echo $td->id; ?>&&download_file=<?php echo $td->uptechdocs; ?>"><?php echo $td->uptechdocs; ?></a></strong>
                                                    </td>
                                                   <td><?php echo $td->tdisos; ?></td>
												   <td><?php echo $td->tprsp; ?></td>
												   <td>
                                                        <strong><a style="text-decoration: none;" href="dwnldtchscdoc.php?id=<?php echo $td->id; ?>&&download_file=<?php echo $td->tupdoc; ?>"><?php echo $td->tupdoc; ?></a></strong>
                                                    </td>
												   <td><?php echo $td->trmk; ?></td>
                                                </tr>
                                            <?php } else{ ?>
                                                   <tr style="background-color:#FFA500;">
                                                    <td><?php echo $sl; ?></td>
                                                    <td><?php echo $td->docname; ?></td>
                                                    <td><?php echo $td->rfcpgno; ?></td>
                                                    
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="dwnldtech.php?id=<?php echo $td->id; ?>&&download_file=<?php echo $td->uptechdocs; ?>"><?php echo $td->uptechdocs; ?></a></strong>
                                                    </td>
                                                   <td><?php echo $td->tdisos; ?></td>
                                                   <td><?php echo $td->tprsp; ?></td>
                                                   <td>
                                                        <strong><a style="text-decoration: none;" href="dwnldtchscdoc.php?id=<?php echo $td->id; ?>&&download_file=<?php echo $td->tupdoc; ?>"><?php echo $td->tupdoc; ?></a></strong>
                                                    </td>
                                                   <td><?php echo $td->trmk; ?></td>
                                                </tr>

                                            <?php } ?>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="8" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
								<div class="col-lg-12">
                                       <div class="form-group">
                                        <label style="text-decoration: underline;">Technical Corrigendum</label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
													<th>Requirement</th>
													<th>Reference Page No.</th>
                                                    <th>Attachments</th>
													<th>Document In Support Of Eligibility</th>
													<th>Person Responsable</th>
													<th>Upload Document</th>
													<th>Remark</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
												
                                                $tcdqr = mysqli_query($con, "SELECT * FROM `tend_techbid_tcrgndm` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_tcd = mysqli_num_rows($tcdqr);

                                                if ($count_tcd > 0) {
                                                   while ($tcd = mysqli_fetch_object($tcdqr)) {
                                            ?>
                                            <tbody>
                                                 <?php if ($tcd->tchctype!=2) {
                                                    ?>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
													<td><?php echo $tcd->cdocname; ?></td>
													<td><?php echo $tcd->crfcpgno; ?></td>
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="dwnltchcrgdoc.php?id=<?php echo $tcd->id; ?>&&download_file=<?php echo $tcd->cuptechdocs; ?>"><?php echo $tcd->cuptechdocs; ?></a></strong>
                                                    </td>
													<td><?php echo $tcd->ctdisos; ?></td>
													<td><?php echo $tcd->ctprsp; ?></td>
													<td>
													 <strong><a style="text-decoration: none;" href="dwnldtchcrscd.php?id=<?php echo $tcd->id; ?>&&download_file=<?php echo $tcd->ctupdoc; ?>"><?php echo $tcd->ctupdoc; ?></a></strong>
													</td>
													<td><?php echo $tcd->ctrmk; ?></td>
                                                   
                                                </tr>
                                            <?php } else{?>
                                                 <tr style="background-color:#FFA500;">
                                                    <td><?php echo $sl; ?></td>
                                                    <td><?php echo $tcd->cdocname; ?></td>
                                                    <td><?php echo $tcd->crfcpgno; ?></td>
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="dwnltchcrgdoc.php?id=<?php echo $tcd->id; ?>&&download_file=<?php echo $tcd->cuptechdocs; ?>"><?php echo $tcd->cuptechdocs; ?></a></strong>
                                                    </td>
                                                    <td><?php echo $tcd->ctdisos; ?></td>
                                                    <td><?php echo $tcd->ctprsp; ?></td>
                                                    <td>
                                                     <strong><a style="text-decoration: none;" href="dwnldtchcrscd.php?id=<?php echo $tcd->id; ?>&&download_file=<?php echo $tcd->ctupdoc; ?>"><?php echo $tcd->ctupdoc; ?></a></strong>
                                                    </td>
                                                    <td><?php echo $tcd->ctrmk; ?></td>
                                                   
                                                </tr>
                                            <?php } ?>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="8" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
                              </div>
                           </div>
                         </div>
                       </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">Financial</a>
                                            </h4>
                                        </div>
                                        <div id="collapseTwo" class="panel-collapse collapse">
                                            <div class="panel-body">
                                
                                  <div class="col-lg-12">
                                    <div class="form-group">
                                        <label style="text-decoration: underline;">Financial Documents</label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
													<th>Requirement</th>
													<th>Reference Page No.</th>
                                                    <th>Attachments</th>
													<th>Document In Support Of Eligibility</th>
													<th>Person Responsable</th>
													<th>Upload Document</th>
													<th>Remark</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $findqr = mysqli_query($con, "SELECT * FROM `tend_techbid_findocs` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_find = mysqli_num_rows($findqr);

                                                if ($count_find > 0) {
                                                   while ($find = mysqli_fetch_object($findqr)) {
                                            ?>
                                            <tbody>
                                                <?php if ($find->fnctype!=2) {
                                                    ?>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
													<td><?php echo  $find->docnamef; ?></td>
													<td><?php echo  $find->frfcpgno; ?></td>
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="dwnldfin.php?id=<?php echo $find->id; ?>&&download_file=<?php echo $find->upfindocs; ?>"><?php echo $find->upfindocs; ?></a></strong>
                                                    </td>
													<td><?php echo  $find->ftdisos; ?></td>
													<td><?php echo  $find->ftprsp; ?></td>
													<td>
                                                        <strong><a style="text-decoration: none;" href="dwnldfinscdoc.php?id=<?php echo $find->id; ?>&&download_file=<?php echo $find->ftupdoc; ?>"><?php echo $find->ftupdoc; ?></a></strong>
                                                    </td>
													<td><?php echo  $find->ftrmk; ?></td>
                                                </tr>
                                            <?php } else{ ?>
                                                 <tr style="background-color:#FFA500;">
                                                    <td><?php echo $sl; ?></td>
                                                    <td><?php echo  $find->docnamef; ?></td>
                                                    <td><?php echo  $find->frfcpgno; ?></td>
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="dwnldfin.php?id=<?php echo $find->id; ?>&&download_file=<?php echo $find->upfindocs; ?>"><?php echo $find->upfindocs; ?></a></strong>
                                                    </td>
                                                    <td><?php echo  $find->ftdisos; ?></td>
                                                    <td><?php echo  $find->ftprsp; ?></td>
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="dwnldfinscdoc.php?id=<?php echo $find->id; ?>&&download_file=<?php echo $find->ftupdoc; ?>"><?php echo $find->ftupdoc; ?></a></strong>
                                                    </td>
                                                    <td><?php echo  $find->ftrmk; ?></td>
                                                </tr>
                                            <?php } ?>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="8" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                                 </div>
								
								  <div class="col-lg-12">
                                    <div class="form-group">
                                        <label style="text-decoration: underline;">Financial Corrigendum</label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
													<th>Requirement</th>
													<th>Reference Page No.</th>
                                                    <th>Attachments</th>
													<th>Document In Support Of Eligibility</th>
													<th>Person Responsable</th>
													<th>Upload Document</th>
													<th>Remark</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $fincdqr = mysqli_query($con, "SELECT * FROM `tend_techbid_fcrgndm` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_fincd = mysqli_num_rows($fincdqr);

                                                if ($count_fincd > 0) {
                                                   while ($fincd = mysqli_fetch_object($fincdqr)) {
                                            ?>
                                            <tbody>
                                                <?php if ($fincd->fncrtype!=2) {
                                                    ?>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
													<td><?php echo  $fincd->docnamefc; ?></td>
													<td><?php echo  $fincd->fcrfcpgno; ?></td>
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="dwnfincrgdoc.php?id=<?php echo $fincd->id; ?>&&download_file=<?php echo $fincd->upfincdocs; ?>"><?php echo $fincd->upfincdocs; ?></a></strong>
                                                    </td>
													<td><?php echo  $fincd->fctdisos; ?></td>
													<td><?php echo  $fincd->fctprsp; ?></td>
													<td>
                                                        <strong><a style="text-decoration: none;" href="dwnldfcrscdoc.php?id=<?php echo $fincd->id; ?>&&download_file=<?php echo $fincd->fctupdoc; ?>"><?php echo $fincd->fctupdoc; ?></a></strong>
                                                    </td>
													<td><?php echo  $fincd->fctrmk; ?></td>
                                                </tr>
                                            <?php } else{ ?>
                                               <tr style="background-color:#FFA500;">
                                                    <td><?php echo $sl; ?></td>
                                                    <td><?php echo  $fincd->docnamefc; ?></td>
                                                    <td><?php echo  $fincd->fcrfcpgno; ?></td>
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="dwnfincrgdoc.php?id=<?php echo $fincd->id; ?>&&download_file=<?php echo $fincd->upfincdocs; ?>"><?php echo $fincd->upfincdocs; ?></a></strong>
                                                    </td>
                                                    <td><?php echo  $fincd->fctdisos; ?></td>
                                                    <td><?php echo  $fincd->fctprsp; ?></td>
                                                    <td>
                                                        <strong><a style="text-decoration: none;" href="dwnldfcrscdoc.php?id=<?php echo $fincd->id; ?>&&download_file=<?php echo $fincd->fctupdoc; ?>"><?php echo $fincd->fctupdoc; ?></a></strong>
                                                    </td>
                                                    <td><?php echo  $fincd->fctrmk; ?></td>
                                                </tr>
                                            <?php } ?>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="8" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
								
								
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree">Sample Submission</a>
                                            </h4>
                                        </div>
                                        <div id="collapseThree" class="panel-collapse collapse">
                                            <div class="panel-body">
                                    <div class="col-lg-12">
                           
                                    <div class="form-group">
                                        <label style="text-decoration: underline;">Sample Submission: </label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
													<th>Sample Name:</th>
													<th>Technical Details:</th>
                                                    <th>Manufacturer:</th>
													<th>Address: </th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $samsub = mysqli_query($con, "SELECT * FROM `tend_techbid_sampsub` WHERE `unq_code`='$fetch->unique_code'");
												
                                                $count_sub = mysqli_num_rows($samsub);

                                                if ($count_sub > 0) {
                                                   while ($sub = mysqli_fetch_object($samsub)) {
                                            ?>
                                            <tbody>
                                                <?php if ($sub->smptype!=2) {
                                                    ?>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
													
													<?php //echo $sub ->smplsub; ?>
													<td>
													<strong><?php echo $sub->smlsubdtl; ?></strong>
													</td>
                                                    <td>
                                                        <strong><?php echo $sub->smptchdtl; ?></strong>
                                                    </td>
													<td>
                                                        <strong><?php echo $sub->smplmnf; ?></strong>
                                                    </td>
													<td>
                                                        <strong><?php echo $sub->smpadrs; ?></strong>
                                                    </td>
                                                </tr>
                                            <?php } else{ ?>
                                                 <tr style="background-color:#FFA500;">
                                                    <td><?php echo $sl; ?></td>
                                                    
                                                    <?php //echo $sub ->smplsub; ?>
                                                    <td>
                                                    <strong><?php echo $sub->smlsubdtl; ?></strong>
                                                    </td>
                                                    <td>
                                                        <strong><?php echo $sub->smptchdtl; ?></strong>
                                                    </td>
                                                    <td>
                                                        <strong><?php echo $sub->smplmnf; ?></strong>
                                                    </td>
                                                    <td>
                                                        <strong><?php echo $sub->smpadrs; ?></strong>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td>                                                    
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                               
								</div>
								
								  <div class="col-lg-12">
                           
                                    <div class="form-group">
                                        <label style="text-decoration: underline;">Sample Submission Corrigendum: </label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
													<th>Sample Name:</th>
													<th>Technical Details:</th>
                                                    <th>Manufacturer:</th>
													<th>Address: </th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                              $samsubc = mysqli_query($con, "SELECT * FROM `tend_techbid_smpcrgndm` WHERE `unq_code`='$fetch->unique_code'");
												
                                                $count_subc = mysqli_num_rows($samsubc);

                                                if ($count_subc > 0) {
                                                   while ($subc = mysqli_fetch_object($samsubc)) {
                                            ?>
                                            <tbody>
                                                 <?php if ($subc->smpctype!=2) {
                                                    ?>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
													
													<?php //echo $sub ->smplsub; ?>
													<td>
													<strong><?php echo $subc->csmlsubdtl; ?></strong>
													</td>
                                                    <td>
                                                        <strong><?php echo $subc->smpctchdtl; ?></strong>
                                                    </td>
													<td>
                                                        <strong><?php echo $subc->smpclmnf; ?></strong>
                                                    </td>
													<td>
                                                        <strong><?php echo $subc->smpcadrs; ?></strong>
                                                    </td>
                                                </tr>
                                            <?php } else { ?>
                                             <tr style="background-color:#FFA500;">
                                                    <td><?php echo $sl; ?></td>
                                                    
                                                    <?php //echo $sub ->smplsub; ?>
                                                    <td>
                                                    <strong><?php echo $subc->csmlsubdtl; ?></strong>
                                                    </td>
                                                    <td>
                                                        <strong><?php echo $subc->smpctchdtl; ?></strong>
                                                    </td>
                                                    <td>
                                                        <strong><?php echo $subc->smpclmnf; ?></strong>
                                                    </td>
                                                    <td>
                                                        <strong><?php echo $subc->smpcadrs; ?></strong>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td>                                                    
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                               
								</div>
								
                                            </div>
                                        </div>
                                    </div>
									
									<div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseFour">Important Point</a>
                                            </h4>
                                        </div>
                                        <div id="collapseFour" class="panel-collapse collapse">
                                            <div class="panel-body">
                                    <div class="col-lg-12">
                           
                                    <div class="form-group">
                                       <label style="text-decoration: underline;">Important Point: </label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
													<th>Important Point:</th>
													
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                              $imp = mysqli_query($con, "SELECT * FROM `tend_techbid_impoint` WHERE `unq_code`='$fetch->unique_code'");
											
                                                $count_imp = mysqli_num_rows($imp);

                                                if ($count_imp > 0) {
                                                   while ($impft = mysqli_fetch_object($imp)) {
                                            ?>
                                            <tbody>
                                                  <?php if ($impft->impcrtype!=2) {
                                                    ?>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
													
													<?php //echo $sub ->smplsub; ?>
													<td>
													<strong><?php echo $impft->impdata; ?></strong>
													</td>
                                                    
                                                    
                                                </tr>
                                            <?php } else { ?>
                                                   <tr style="background-color:#FFA500;">
                                                    <td><?php echo $sl; ?></td>
                                                    
                                                    <?php //echo $sub ->smplsub; ?>
                                                    <td>
                                                    <strong><?php echo $impft->impdata; ?></strong>
                                                    </td>
                                                    
                                                    
                                                </tr>
                                            <?php } ?>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>                                                    
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                               
								</div>
							<div class="col-lg-12">
                           
                                    <div class="form-group">
                                       <label style="text-decoration: underline;">Important Point Of Tender Corrigendum: </label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
													<th>Important Point:</th>
													
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                              $impc = mysqli_query($con, "SELECT * FROM `tend_techbid_impcrgndm` WHERE `unq_code`='$fetch->unique_code'");
												
                                                $count_impc = mysqli_num_rows($impc);

                                                if ($count_impc > 0) {
                                                   while ($impcft = mysqli_fetch_object($impc)) {
                                            ?>
                                            <tbody>
                                                <?php if ($impcft->imptype!=2) {
                                                    ?>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
													
													<?php //echo $sub ->smplsub; ?>
													<td>
													<strong><?php echo $impcft->cimpdata; ?></strong>
													</td>
                                                    
                                                    
                                                </tr>
                                            <?php } else { ?>
                                                 <tr style="background-color:#FFA500;">
                                                    <td><?php echo $sl; ?></td>
                                                    
                                                    <?php //echo $sub ->smplsub; ?>
                                                    <td>
                                                    <strong><?php echo $impcft->cimpdata; ?></strong>
                                                    </td>
                                                    
                                                    
                                                </tr>

                                            <?php } ?>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>                                                    
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                               
								</div>
                                       
								
                                            </div>
                                        </div>
                                    </div>
									
                                </div>
                            </div>
                            <!-- .panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                        </fieldset>

              
         <!--   JV Section -->
        <?php 
      
        if($fetch->qfyst == 'Qualified with JV'){ 
       
            ?>   



           <fieldset>

               <legend><h5><b style="color: #148c98; margin-left: 20px;">JV Details</b></h5></legend>
                   
                <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            
                            <div class="panel-body">
                                <div class="panel-group" id="accordion">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseFive">Company Details</a>
                                            </h4>
                                        </div>
                                        <div id="collapseFive" class="panel-collapse collapse">
                                        <div class="panel-body">

                                         <div class="col-lg-12">
                                       
             <?php

              $sl = 1;
                 $slcmperq= mysqli_query($con, "SELECT x.* FROM `tend_jv_client_finalsmnp` x ,`tend_jv_agremnt_assign` y  WHERE y.`srch_id`=x.`srch_id` AND y.`jv_company`= x.`select_id` AND x.`srch_id`='$fetch->srch_id' AND y.`finals_status`='1'");
           
                $cntjvmt = mysqli_num_rows($slcmperq);

               if ($cntjvmt > 0) {

            while ($fetchcmp = $getmjvoa= mysqli_fetch_object($slcmperq)) {

              $slcmpd = $fetchcmp->clscmp;
              ?>
                                          <?php if($slcmpd == "Private") { ?>
                            
                                         <div class="col-lg-12">

                                           <label style="text-decoration: underline;">Private:</label>

                                           <br>
                                            <div class="col-lg-6">

                                             <div class="form-group">

                                               <label for="cmp_ctg">Registration Firm Upload:</label>
                                              
                                                     <table class="table table-bordered">
                                                          <thead> 

                                                            <tr style="color: #900c09;">

                                                              <th>Attachments:</th>

                                                            </tr> 

                                                          </thead>    

                                                          <tbody>

                                                          <tr>
                                                       
                                                           <?php if($fetchcmp->prv_rupchk ==1){ ?>

                                                            <td><a style="text-decoration: none;" href="dwnljvclientprg.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->p_rupld; ?>"><strong><?php echo $fetchcmp->p_rupld; ?></strong></a></td>

                                                           <?php } else{ ?>

                                                             <td colspan="1" style="text-align: center;"><strong>No Records Found</strong></td>

                                                            <?php } ?>

                                                          </tr>    

                                                         </tbody>

                                                     </table>

                                                 </div> 

                                            </div>

                                         <div class="col-lg-6">

                                          <div class="form-group">
                                       
                                           <label for="cmp_ctg">Private Deed Upload:</label> 

                                                    <table class="table table-bordered">

                                                          <thead>

                                                            <tr style="color: #900c09;">

                                                              <th>Attachments:</th>

                                                            </tr>

                                                          </thead>

                                                          <tbody>

                                                          <tr>
                                                              
                                                            <?php if($fetchcmp->prv_dupchk =='1'){ ?>

                                                            <td><a style="text-decoration: none;" href="dwjvclntpvpd.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->p_pupld; ?>"><strong><?php echo $fetchcmp->p_pupld; ?></strong></a></td>

                                                           <?php } else{ ?>

                                                             <td colspan="1" style="text-align: center;"><strong>No Records Found</strong></td>

                                                            <?php } ?>

                                                          </tr>    

                                                         </tbody>

                                                     </table> 

                                                </div> 

                                      </div>

                                  </div>

                                <?php } elseif($slcmpd == "Proprietorship") { ?> 

                                       <div class="col-lg-12">

                                        <label style="text-decoration: underline;">Proprietorship:</label>
                                         <br>

                                        <div class="col-lg-6"> 

                                         <div class="form-group">

                                          <label for="crprogupl">Registration Firm Upload:</label>

                                             <table class="table table-bordered">

                                                          <thead>

                                                            <tr style="color: #900c09;">

                                                              <th>Attachments:</th>

                                                            </tr>

                                                          </thead>

                                                          <tbody>

                                                          <tr>
                                                        
                                                            <?php if($fetchcmp->pro_rupdchk ==1){ 
                                                           
                                                                ?>
                                                          
                                                            <td><a style="text-decoration: none;" href="dwjvclntptnrg.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pro_uplds; ?>"><strong><?php echo $fetchcmp->pro_uplds; ?></strong></a></td>

                                                            <?php } else{ ?>

                                                             <td colspan="1" style="text-align: center;"><strong>No Records Found</strong></td>

                                                            <?php  } ?>

                                                          </tr>    

                                                         </tbody>

                                                     </table>

                                                 </div>    

                                           </div>

                                       <div class="col-lg-6">

                                        <div class="form-group">

                                         <label for="cmptrpd">Proprietorship Deed Upload:</label>

                                                    <table class="table table-bordered">

                                                          <thead>

                                                            <tr style="color: #900c09;">

                                                              <th>Attachments:</th>

                                                            </tr>

                                                          </thead>

                                                          <tbody>

                                                          <tr>
                                                           
                                                             <?php if($fetchcmp->pro_pupldchk ==1){ ?>    

                                                            <td><a style="text-decoration: none;" href="dwjvclntpnpd.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pro_pupds; ?>"><strong><?php echo $fetchcmp->pro_pupds; ?></strong></a></td>

                                                            <?php } else{ ?>

                                                             <td colspan="1" style="text-align: center;"><strong>No Records Found</strong></td>

                                                            <?php  } ?>

                                                          </tr>    

                                                         </tbody>

                                                     </table>

                                                 </div>   

                                           </div>

                                        </div>

                             <?php } elseif($slcmpd == "Partnership") { ?>

                                        <div class="col-lg-12">

                                          <label style="text-decoration: underline;">Partnership:</label>
                                          <br>
                                         <div class="col-lg-6">

                                           <div class="form-group">
                                             <label>Registration Firm Upload</label>
                                                   <table class="table table-bordered">

                                                          <thead>

                                                            <tr style="color: #900c09;">

                                                              <th>Attachments:</th>

                                                            </tr>

                                                          </thead>

                                                          <tbody>

                                                          <tr>
                                                        
                                                            <?php if($fetchcmp->ptr_rupldchk =='1'){ ?>

                                                            <td><a style="text-decoration: none;" href="dwjvclntptrrg.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->ptr_rupds; ?>"><strong><?php echo $fetchcmp->ptr_rupds; ?></strong></a></td>

                                                           <?php } else{ ?>

                                                             <td colspan="1" style="text-align: center;"><strong>No Records Found</strong></td>

                                                            <?php  } ?>

                                                          </tr>    

                                                         </tbody>

                                                     </table> 

                                               </div>   

                                       </div>

                                     <div class="col-lg-6">

                                        <div class="form-group">

                                          <label for="cmptrpd">Partnership Deed Upload:</label>

                                              <table class="table table-bordered">

                                                          <thead>

                                                            <tr style="color: #900c09;">

                                                              <th>Attachments:</th>

                                                            </tr>

                                                          </thead>

                                                          <tbody>

                                                          <tr>
                                                           

                                                            <?php if($fetchcmp->ptr_pupdchk =='1'){ ?>

                                                            <td><a style="text-decoration: none;" href="dwjvclntptpd.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->ptr_pupds; ?>"><strong><?php echo $fetchcmp->ptr_pupds; ?></strong></a></td>

                                                           <?php } else{ ?>

                                                             <td colspan="1" style="text-align: center;"><strong>No Records Found</strong></td>

                                                            <?php  } ?>

                                                          </tr>    

                                                         </tbody>

                                                     </table> 

                                                </div>  

                                          </div>
                                      </div>
                                       
                                <?php } elseif ($slcmpd == "Private Limited") { ?>

                                <div class="col-lg-12">
                                 
                                <label style="text-decoration: underline;">Private Limited:</label>
                                   <br>
                                 <div class="col-lg-4">

                                   <div class="form-group">

                                    <label for="plrgupl">Certificate Of Incorporation Upload:</label> 

                                                   <table class="table table-bordered">

                                                      <thead>

                                                        <tr style="color: #900c09;">

                                                          <th>Attachments:</th>

                                                        </tr>

                                                      </thead>

                                                      <tbody>

                                                      <tr>

                                                      
                                                       <?php if($fetchcmp->pl_ruplchkv =='1'){ ?>

                                                        <td><a style="text-decoration: none;" href="dwjvclientplreg.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pl_rups; ?>"><strong><?php echo $fetchcmp->pl_rups; ?></strong></a></td>

                                                        <?php } else{ ?>

                                                         <td colspan="1" style="text-align: center;"><strong>No Records Found</strong></td>

                                                        <?php  } ?>

                                                      </tr>    

                                                     </tbody>

                                                 </table>

                                             </div>   

                                    </div>

                                <div class="col-lg-4">

                                 <div class="form-group">

                                   <label for="plmoaup">MOA Upload:</label>

                                            <table class="table table-bordered">

                                                      <thead>

                                                        <tr style="color: #900c09;">

                                                          <th>Attachments:</th>

                                                        </tr>

                                                      </thead>

                                                      <tbody>

                                                      <tr>
                                                     
                                                       <?php if($fetchcmp->pl_mupchk =='1'){ ?>

                                                        <td><a style="text-decoration: none;" href="dwjvclntplmoa.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pl_mupd; ?>"><strong><?php echo $fetchcmp->pl_mupd; ?></strong></a></td>

                                                        <?php } else{ ?>

                                                         <td colspan="1" style="text-align: center;"><strong>No Records Found</strong></td>

                                                        <?php  } ?>

                                                      </tr>    

                                                     </tbody>

                                                 </table>

                                               </div>   

                                        </div>

                                 <div class="col-lg-4">

                                 <div class="form-group">

                                   <label for="cmp_ctg">AOA Upload:</label>

                                           <table class="table table-bordered">

                                                      <thead>

                                                        <tr style="color: #900c09;">

                                                          <th>Attachments:</th>

                                                        </tr>

                                                      </thead>

                                                      <tbody>

                                                      <tr>
                                                   
                                                       <?php if($fetchcmp->upl_aupchk =='1'){ ?>

                                                        <td><a style="text-decoration: none;" href="dwjvclntplaoa.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pl_aupd; ?>"><strong><?php echo $fetchcmp->pl_aupd; ?></strong></a></td>

                                                       <?php } else{ ?>

                                                         <td colspan="1" style="text-align: center;"><strong>No Records Found</strong></td>

                                                        <?php }  ?>

                                                      </tr>    

                                                     </tbody>

                                                 </table>

                                             </div>      

                                       </div>
                                    </div>
                         <?php } elseif ($slcmpd == "Limited") { ?>

                                  <div class="col-lg-12">

                                   <label style="text-decoration: underline;">Limited:</label>
                                    <br>
                                     <div class="col-lg-4">

                                      <div class="form-group">

                                       <label for="plrgupl">Certificate Of Incorporation Upload:</label>

                                             <table class="table table-bordered">

                                                          <thead>

                                                            <tr style="color: #900c09;">

                                                              <th>Attachments:</th>

                                                            </tr>

                                                          </thead>

                                                          <tbody>

                                                          <tr>
                                                         
                                                            <?php if($fetchcmp->lm_rupchkv =='1'){ ?>

                                                            <td> <a style="text-decoration: none;" href="dwjvclntlmcoi.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->lm_rupls; ?>"><strong><?php echo $fetchcmp->lm_rupls; ?></strong></a></td>
                                                           <?php } else{ ?>

                                                             <td colspan="1" style="text-align: center;"><strong>No Records Found</strong></td>

                                                            <?php } ?>

                                                          </tr>    

                                                         </tbody>

                                                     </table>


                                                    </div>        

                                            </div>

                                     <div class="col-lg-4">

                                      <div class="form-group">

                                        <label for="plmoaup">MOA Upload:</label>

                                              <table class="table table-bordered">

                                                          <thead>

                                                            <tr style="color: #900c09;">

                                                              <th>Attachments:</th>

                                                            </tr>

                                                          </thead>

                                                          <tbody>

                                                          <tr>
                                                      
                                                             <?php if($fetchcmp->lm_mupchkv =='1'){ ?>

                                                            <td><a style="text-decoration: none;" href="dwjvclntlmoa.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->lm_mupls; ?>"><strong><?php echo $fetchcmp->lm_mupls; ?></strong></a></td>

                                                           <?php } else{ ?>

                                                             <td colspan="1" style="text-align: center;"><strong>No Records Found</strong></td>

                                                            <?php  } ?>

                                                          </tr>    

                                                         </tbody>

                                                     </table>

                                                 </div>  

                                             </div>

                                     <div class="col-lg-4">

                                      <div class="form-group">

                                       <label for="cmp_ctg">AOA Upload:</label>

                                             <table class="table table-bordered">

                                                          <thead>

                                                            <tr style="color: #900c09;">

                                                              <th>Attachments:</th>

                                                            </tr>

                                                          </thead>

                                                          <tbody>

                                                          <tr>
                                                        
                                                           <?php if($fetchcmp->up_almchkv =='1'){ ?>

                                                            <td><a style="text-decoration: none;" href="dwjvclntlmaoa.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->lm_aupls; ?>"><strong><?php echo $fetchcmp->lm_aupls; ?></strong></a></td>

                                                           <?php } else{ ?>

                                                             <td colspan="1" style="text-align: center;"><strong>No Records Found</strong></td>

                                                           <?php } ?>

                                                          </tr>    

                                                         </tbody>

                                                     </table>

                                                </div>     

                                       </div>
                                   </div>

                                   <?php } ?>

                              <div class="col-lg-12">
                                  <?php if($fetchcmp->cmprf_chkv == '1'){ ?>
                                  <div class="col-lg-6">

                                    <div class="form-group">
                            
                                     <label style="text-decoration: underline;">Company Profile: </label>

                                           <table class="table table-bordered">

                                                      <thead>

                                                        <tr style="color: #900c09;">

                                                          <th>Attachments:</th>

                                                        </tr>

                                                      </thead>

                                                      <tbody>

                                                      <tr>
                 
                                                   

                                                      

                                                        <td><a style="text-decoration: none;" href="dwjvclcmpprf.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->cprf_upls; ?>"><strong><?php echo $fetchcmp->cprf_upls; ?></strong></a></td>

                                                      

                                                      </tr>    

                                                     </tbody>

                                                 </table>

                                            </div>

                                      </div>
                                  <?php } ?>

                                    <?php if($fetchcmp->uppan_chkv){ ?>


                                      <div class="col-lg-6">

                                       <div class="form-group">

                                        <label style="text-decoration: underline;">Pan:</label>

                                             <table class="table table-bordered">

                                                          <thead>

                                                            <tr style="color: #900c09;">

                                                              <th>Attachments:</th>

                                                            </tr>

                                                          </thead>

                                                          <tbody>

                                                          <tr>
                     

                                                          
                                                            <td><a style="text-decoration: none;" href="dwjvclntcmpan.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pan_upls; ?>"><strong><?php echo $fetchcmp->pan_upls; ?></strong></a></td>
                                                            
                                                           
                                                          </tr>    

                                                         </tbody>

                                                     </table>

                                              </div>   

                                        </div>
                                    <?php }  ?>

                                     </div>
                                     <div class="col-lg-12">

                                    <?php if($fetchcmp->upmsme_chkv =='1'){ ?>

                                        <div class="col-lg-6">

                                         <div class="form-group">

                                           <label style="text-decoration: underline;">MSME: </label>
                                            
                                               <table class="table table-bordered">

                                                              <thead>

                                                                <tr style="color: #900c09;">

                                                                  <th>Attachments:</th>

                                                                </tr>

                                                              </thead>

                                                              <tbody>

                                                              <tr>
                         
                                                                <td><a style="text-decoration: none;" href="dwjvclntcmsme.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->msme_upls; ?>"><strong><?php echo $fetchcmp->msme_upls; ?></strong></a></td>
                                                                
                                                             

                                                              </tr>    

                                                             </tbody>

                                                         </table>

                                                       </div> 

                                                  </div>

                                            <?php }  ?>  


                                <?php if($fetchcmp->upgst_chkv =='1') { ?>
                                   <div class="col-lg-6">

                                     <div class="form-group">

                                       <label style="text-decoration: underline;">GST: </label>

                                          <table class="table table-bordered">

                                                          <thead>

                                                            <tr style="color: #900c09;">

                                                              <th>Attachments:</th>

                                                            </tr>

                                                          </thead>

                                                          <tbody>

                                                          <tr>
                     
                                                          

                                                         
                                                            
                                                            <td><a style="text-decoration: none;" href="dwjvclntcgst.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->gst_upls; ?>"><strong><?php echo $fetchcmp->gst_upls; ?></strong></a></td>
                                                            
                                                          

                                                          </tr>    

                                                         </tbody>

                                                     </table>

                                                 </div>

                                          </div>

                                           <?php }  ?>
                                         

                                     </div>

                                <div class="col-lg-12">
                             

                                     <?php if($fetchcmp->upcntlis_chkv =='1'){ ?>

                                          <div class="col-lg-6">

                                             <div class="form-group">

                                               <label style="text-decoration: underline;">Contractor Licence: </label>

                                                 <table class="table table-bordered">

                                                                  <thead>

                                                                    <tr style="color: #900c09;">

                                                                      <th>Attachments:</th>

                                                                    </tr>

                                                                  </thead>

                                                                  <tbody>

                                                                  <tr>
                             
                                                                 
                                                                  

                                                                    <td><a style="text-decoration: none;" href="dwjvclntcntorl.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->cnts_upls; ?>"><strong><?php echo $fetchcmp->cnts_upls; ?></strong></a></td>
                                                                    
                                                                

                                                                  </tr>    

                                                                 </tbody>

                                                             </table>

                                                         </div>   

                                                     </div>

                                                <?php } ?> 
 
                                          </div>

                                <?php $sl++; } } ?>

                                    </div>
 

                                        
                                          
                                         <div class="col-lg-12">
                                      
                                         <label style="text-decoration: underline;">Other Address: </label>

                                         <div class="form-group">

                                          <table class="table table-bordered">

                                              <thead>

                                                <tr style="color: #900c09;">

                                                  <th>#</th>

                                                  <th>Name:</th>

                                                  <th>Attachments:</th>

                                                </tr>

                                              </thead>

                                              <?php
                                                // $bid= $_GET['bid'];
                                                $sl = 1;
                                                $sljvqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalscothi` WHERE `srch_id`='$fetch->srch_id' AND `upothr_chkv`='1'");

                                                $cntjvmt = mysqli_num_rows($sljvqury);
                                                if ($cntjvmt > 0) {
                                               while ($getmjvoa = mysqli_fetch_object($sljvqury)) {
                                              ?>  

                                              <tbody>     

                                              <tr>

                                              <td><?php echo $sl; ?></td>

                                              <td>

                                              <strong><?php echo $getmjvoa->othernm; ?></strong>

                                              </td>

                                              <td>
                                                <strong><a href="dwjvclntcothrimfor.php?id=<?php echo $getmjvoa->id; ?>&&download_file=<?php echo $getmjvoa->othruplds; ?>"><?php echo $getmjvoa->othruplds; ?></a></strong>
                                            </td>

                                              </tr> 

                                             </tbody>

                                            <?php $sl++; } } else { ?>

                                            <tbody>

                                              <tr>

                                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td>
                                          </tr>
                                            </tbody>

                                          <?php } ?>

                                      </table>

                                   </div>

                                 </div>   


                                </div>

                              </div>

                            </div>
                                    <div class="panel panel-default">

                                        <div class="panel-heading">

                                            <h4 class="panel-title">

                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseEight">Manpower Details</a>

                                            </h4>

                                        </div>

                                        <div id="collapseEight" class="panel-collapse collapse">

                                            <div class="panel-body">

                                             <div class="col-lg-12">
                                             
                                              <label style="text-decoration: underline;">Manpower Details: </label>

                                                <div class="form-group">
                                                    
                                                  <table class="table table-bordered">

                                                              <thead>

                                                                <tr style="color: #900c09;">
                                                                 
                                                                  <th>#</th>
                                                                 
                                                                  <th>Name</th>

                                                                  <th>Designation</th>

                                                                  <th>Attachments Of CV</th>
                                                                   
                                                                </tr>

                                                              </thead>
                                                                <?php
                                                                $sl = 1;
                                                                  
                                                                $mndtlqr = mysqli_query($con, "SELECT * FROM `tend_jv_cllient_finalsmndtl` WHERE `srch_id`='$fetch->srch_id' AND `md_upchkv`='1'");
                                                                $count_mndt = mysqli_num_rows($mndtlqr);

                                                                if ($count_mndt > 0) {

                                                               while ($getmndtls = mysqli_fetch_object($mndtlqr)) {
                                                              ?>            
                                                          <tbody>

                                                          <tr>
                                                        
                                                          <td><?php echo $sl; ?></td>

                                                          <td><?php echo $getmndtls->mpdname;  ?></td>

                                                          <td><?php echo $getmndtls->mpdesgn;  ?></td>

                                                          <td><strong><a href="dwjvclntmnpdtl.php?id=<?php echo $getmndtls->id; ?>&&download_file=<?php echo $getmndtls->mnpd_upld; ?>"><?php echo $getmndtls->mnpd_upld; ?></a></strong></td>

                                                          </tr>       

                                                         </tbody>
                                                         
                                                        <?php $sl++; } } else { ?>

                                                        <tbody>

                                                          <tr>

                                                          <td colspan="4" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                                                        </tbody>

                                                      <?php } ?>

                                                      </table>

                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseSix">Credential Details</a>
                                            </h4>
                                        </div>
                                        <div id="collapseSix" class="panel-collapse collapse">

                                        <div class="panel-body">

                                        <div class="col-lg-12">

                                   <label style="text-decoration: underline;">Credential Details</label> 

                                    <div class="form-group">

                                           <table class="table table-bordered">

                                                  <thead>

                                                    <tr style="color: #900c09;">
                                                  
                                                      <th>#</th>

                                                      <th>Segment</th>

                                                      <th>Experience certificate</th>

                                                      <th>Work Order</th>

                                                    </tr>

                                                  </thead>

                                                    <?php
                                                  
                                                    $sl = 1;
                                                    $crdtlsqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalscrdtl` WHERE `srch_id`='$fetch->srch_id'");
                                                   
                                                    $count_crdtl = mysqli_num_rows($crdtlsqury);

                                                    if ($count_crdtl > 0) {
                                                   while ($getcrdtl = mysqli_fetch_object($crdtlsqury)) {
                                                  ?> 

                                                  <tbody> 

                                                  <tr>

                                                 <td><?php echo $sl; ?></td>

                                                 <td><?php echo $getcrdtl->csegment; ?></td>
                                                 
                                                  <td><strong><a href="dwjvclntcexpcrtf.php?id=<?php echo $getcrdtl->id; ?>&&download_file=<?php echo $getcrdtl->expupld; ?>"><?php echo $getcrdtl->expupld; ?></a></strong></td>

                                                  <td><strong><a href="dwjvclntcwrkodr.php?id=<?php echo $getcrdtl->id; ?>&&download_file=<?php echo $getcrdtl->wrkupld; ?>"><?php echo $getcrdtl->wrkupld; ?></a></strong></td>

                                                  </tr>  

                                                 </tbody>

                                                <?php $sl++; } } else { ?>

                                                <tbody>

                                                  <tr>

                                                  <td colspan="4" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                                                </tbody>

                                              <?php } ?>

                                            </table>

                                         </div>

                                       </div>
                                    </div>
                                  </div>
                               </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseSeven">Financial Details</a>
                                            </h4>
                                        </div>
                                        <div id="collapseSeven" class="panel-collapse collapse">
                                            <div class="panel-body">

                                           <div class="col-lg-12">

                                            <div class="col-lg-6">

                                             <label style="text-decoration: underline;">Balance Sheet:</label>

                                              <div class="form-group">

                                                <table class="table table-bordered">

                                                  <thead>

                                                    <tr style="color: #900c09;">

                                                      <th>#</th>
                                                      
                                                      <th>Financial Year</th>

                                                      <th>Attachments</th>

                                                    </tr>

                                                  </thead>
                                                  <?php
                                                    
                                                    $sl = 1;
                                                    $finblsqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsbals` WHERE `srch_id`='$fetch->srch_id' AND `bls_attchkv`='1'");
                                                    $cntbls = mysqli_num_rows($finblsqury);

                                                    if ($cntbls > 0) {
                                                   while ($getfbls = mysqli_fetch_object($finblsqury)) {
                                                  ?>            
                                                  <tbody> 

                                                  <tr>
                                                    
                                                  <td><?php echo $sl; ?></td>

                                                  <td><?php echo $getfbls->blns_year; ?></td>

                                                  <td><strong><a href="dwjvclntfbls.php?id=<?php echo $getfbls->id; ?>&&download_file=<?php echo $getfbls->balsupld; ?>"><?php echo $getfbls->balsupld; ?></a></strong></td>

                                                  </tr>  

                                                 </tbody>

                                                <?php $sl++; } } else { ?>

                                                <tbody>

                                                  <tr>

                                                  <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                                                </tbody>

                                             <?php } ?>

                                            </table>

                                          </div>

                                        </div>

                                      <div class="col-lg-6">

                                         <label style="text-decoration: underline;">Income Tax Return:</label>

                                         <div class="form-group">

                                           <table class="table table-bordered">

                                              <thead>

                                                <tr style="color: #900c09;">
                                                
                                                  <th>#</th>
                                                   
                                                   <th>Financial Year</th> 

                                                  <th>Attachments:</th>

                                                </tr>

                                              </thead>
                                              <?php
                                               
                                                $sl = 1;
                                                $fintrqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsincomt` WHERE `srch_id`='$fetch->srch_id' AND `itr_attchkv`='1'");
                                                $cntitr = mysqli_num_rows($fintrqury);

                                                if ($cntitr > 0) {
                                               while ($getinctr = mysqli_fetch_object($fintrqury)) {
                                              ?>            
                                              <tbody>

                                              <tr>

                                              <td><?php echo $sl; ?></td>
                                              
                                              <td><?php echo $getinctr->inctskyr; ?></td>

                                              <td><strong><a href="dwjvclntfitrt.php?id=<?php echo $getinctr->id; ?>&&download_file=<?php echo $getinctr->inctskupld; ?>"><?php echo $getinctr->inctskupld; ?></a></strong></td>

                                              </tr>

                                             </tbody>

                                            <?php $sl++; } } else { ?>

                                            <tbody>

                                              <tr>

                                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                                            </tbody>

                                          <?php } ?>

                                      </table>

                                     </div>

                                   </div> 

                                  </div>
                                 

                                <div class="col-lg-12">

                                 <div class="col-lg-6">

                                    <label style="text-decoration: underline;">Credit Limit:</label>

                                     <div class="form-group">

                                      <table class="table table-bordered">

                                          <thead>

                                            <tr style="color: #900c09;">

                                              <th>#</th>

                                              <th>Financial Year</th>

                                              <th>Attachments:</th>

                                            </tr>

                                          </thead>
                                          <?php
                                          
                                            $sl = 1;
                                            $fcrdlqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalscreditl` WHERE `srch_id`='$fetch->srch_id' AND `crd_attchkv`= '1'");
                                            $cntclm = mysqli_num_rows($fcrdlqury);
                                            if ($cntclm > 0) {
                                           while ($getcrdlmt = mysqli_fetch_object($fcrdlqury)) {
                                          ?>            
                                          <tbody> 

                                          <tr>
                                           
                                          <td><?php echo $sl; ?></td>

                                          <td><?php echo $getcrdlmt->clmtyear; ?></td>

                                          <td><strong><a href="dwjvclntfcrdlm.php?id=<?php echo $getcrdlmt->id; ?>&&download_file=<?php echo $getcrdlmt->crdlimup; ?>"><?php echo $getcrdlmt->crdlimup; ?></a></strong></td>

                                          </tr>   

                                         </tbody>

                                        <?php $sl++; } } else { ?>

                                        <tbody>

                                          <tr>

                                          <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                                        </tbody>

                                      <?php } ?>
                                  </table>

                               </div>

                             </div>

                        <div class="col-lg-6">

                        <label style="text-decoration: underline;">Cash Credit Limit:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>
                                <tr style="color: #900c09;">

                                  <th>#</th>

                                  <th>Financial Year</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>

                              <?php
                               
                                $sl = 1;
                                $fcclmqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalscshclm` WHERE `srch_id`='$fetch->srch_id' AND `ccl_attchkv`='1'");
                                $cntcclm = mysqli_num_rows($fcclmqury);
                                if ($cntcclm > 0) {
                               while ($getcclmt = mysqli_fetch_object($fcclmqury)) {
                              ?>  

                              <tbody> 

                              <tr>
                                
                              <td><?php echo $sl; ?></td>

                              <td><?php echo $getcclmt->cshlmyear; ?></td>
                              
                              <td><strong><a href="dwjvclntfcshclim.php?id=<?php echo $getcclmt->id; ?>&&download_file=<?php echo $getcclmt->ccrdlupl; ?>"><?php echo $getcclmt->ccrdlupl; ?></a></strong></td>

                              </tr>  

                             </tbody>

                            <?php $sl++; } } else { ?>

                            <tbody>

                              <tr>

                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                            </tbody>

                          <?php } ?>

                      </table>

                   </div>

                  </div>
                </div>

               <div class="col-lg-12">  

                
                    <div class="col-lg-6">

                        <label style="text-decoration: underline;">Solvency Certificate Limit:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">

                                  <th>#</th>
                                 
                                  <th>Financial Year</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>
                              <?php
                              
                                $sl = 1;
                                $fsclmqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsvcrtlm` WHERE `scl_attchkv`= '1' AND `srch_id`='$fetch->srch_id'");
                                $cntsclm = mysqli_num_rows($fsclmqury);
                                if ($cntsclm > 0) {
                               while ($getsclmt = mysqli_fetch_object($fsclmqury)) {
                              ?>            
                              <tbody>  

                              <tr>
                               
                              <td><?php echo $sl; ?></td>

                              <td><?php echo $getsclmt->scvlyear; ?></td>

                              <td><strong><a href="dwjvclntfsvclm.php?id=<?php echo $getsclmt->id; ?>&&download_file=<?php echo $getsclmt->svclupld; ?>"><?php echo $getsclmt->svclupld; ?></a></strong></td>

                              </tr> 

                             </tbody>

                            <?php $sl++; } } else { ?>

                            <tbody>

                              <tr>

                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                            </tbody>

                          <?php } ?>

                      </table>

                   </div>

                 </div>
                 
                    <div class="col-lg-6">

                        <label style="text-decoration: underline;">Turnover Summary Sheet:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>
                                <tr style="color: #900c09;">

                                  <th>#</th>

                                   <th>Financial Year</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>
                              <?php
                              
                                $sl = 1;
                                $ftsshqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsturnos` WHERE `tos_attchkv`='1' AND `srch_id`='$fetch->srch_id'");
                                $cntsht = mysqli_num_rows($ftsshqury);
                                if ($cntsht > 0) {
                               while ($getsht = mysqli_fetch_object($ftsshqury)) {
                              ?>  

                              <tbody>  

                              <tr>
                             
                                <td><?php echo $sl; ?></td>

                                <td><?php echo $getsht->tnsfyear; ?></td>
                        
                              <td><strong><a href="dwjvclntftsht.php?id=<?php echo $getsht->id; ?>&&download_file=<?php echo $getsht->turnovupld; ?>"><?php echo $getsht->turnovupld; ?></a></strong></td>

                              </tr>     

                             </tbody>

                            <?php $sl++; } } else { ?>
                            <tbody>

                              <tr>

                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                            </tbody>

                          <?php } ?>

                      </table>

                   </div>

                 </div>
             
             </div>
              


                    <div class="col-lg-12">

                     <div class="col-lg-6">

                        <label style="text-decoration: underline;">Net Worth:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">
                                
                                  <th>#</th>

                                   <th>Financial Year</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>

                              <?php
                                
                                $sl = 1;
                                $ftsshtqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsnetwrth` WHERE `nw_attchkv`='1' AND `srch_id`='$fetch->srch_id'");
                                $cnttsysh = mysqli_num_rows($ftsshtqury);
                                if ($cnttsysh > 0) {
                               while ($gettsysh = mysqli_fetch_object($ftsshtqury)) {
                              ?>            
                              <tbody>

                              <tr>
                            
                              <td><?php echo $sl; ?></td>

                              <td><?php echo $gettsysh->ntwfyear; ?></td>

                              <td><strong><a href="dwjvclntfnetwth.php?id=<?php echo $gettsysh->id; ?>&&download_file=<?php echo $gettsysh->netwrtupld; ?>"><?php echo $gettsysh->netwrtupld; ?></a></strong></td>


                              </tr>   

                             </tbody>

                            <?php $sl++; } } else { ?>

                            <tbody>

                              <tr>

                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                            </tbody>

                          <?php } ?>

                      </table>

                   </div>

                 </div>

                  <div class="col-lg-6">

                        <label style="text-decoration: underline;">Working Capital:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">
                                 
                                  <th>#</th>
                                  
                                   <th>Financial Year</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>

                              <?php
                               
                                $sl = 1;
                                $fwrkcqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalswrkcpt` WHERE `wrc_attchkv`='1' AND `srch_id`='$fetch->srch_id'");
                                $cntwrkc = mysqli_num_rows($fwrkcqury);
                                if ($cntwrkc > 0) {
                               while ($getwrkcptl = mysqli_fetch_object($fwrkcqury)) {
                              ?>            
                              <tbody>     

                              <tr>
                               
                              <td><?php echo $sl; ?></td>
                             
                               <td><?php echo $getwrkcptl->wcfyear; ?></td>
                              
                              <td><strong><a href="dwjvclntfwrkcptl.php?id=<?php echo $getwrkcptl->id; ?>&&download_file=<?php echo $getwrkcptl->wrkcupld; ?>"><?php echo $getwrkcptl->wrkcupld; ?></a></strong></td>

                              </tr> 

                             </tbody>

                            <?php $sl++; } } else { ?>
                            <tbody>

                              <tr>

                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                            </tbody>

                          <?php } ?>
                      </table>
                   </div>
                 </div>

              </div>




                                    </div>

                                    </div>

                                    </div>


                                </div>
                            </div>
                            <!-- .panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->

              

           </fieldset>

<?php } ?>
       <!--   End Of JV Section -->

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

