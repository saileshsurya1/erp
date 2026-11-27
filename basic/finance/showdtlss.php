<?php 
require_once('../auth.php');
require_once('../config.php');
require_once('function.php');
$empid = $_SESSION['ERP_SESS_ID'];
 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>LC Request: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})

function pass(vvl,kkl)
{
	$('#ldtbls').load('lcupdt.php?vvl='+vvl+'&kkl='+kkl).fadeIn('fast');
}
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
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
         <div class="row">
                    <div class="col-lg-12">
                        <h5 class="page-header" style="color: black;"><b>LC Request approval</b></h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php 
          $lid=$_GET['vlm'];
		  
   $result = mysqli_query($con,"select * from lcr where id='$lid'"); 
		
		$total_results = mysqli_num_rows($result);
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="NO RECORDS FOUND.";
		}
	 
   $cnt = 1;
   
   $nrtn1 = "";
   $nrtn2 = "";
   $nrtn3 = "";
   
    while($fetchp=mysqli_fetch_object($result))
	    {
			//`org`, `perpose`, `lcrno`, `lcrdt`, `party`, `pr_id`, `cday`, `esd`, `eed`, `descpp`,
			
			$org = $fetchp->org;
			$perpose = $fetchp->perpose;
			$lcrno = $fetchp->lcrno;
			$lcrdt = $fetchp->lcrdt;
			$party = $fetchp->party;
			$pr_id = $fetchp->pr_id;
			$cday = $fetchp->cday;
			$esd = $fetchp->esd;
			$eed = $fetchp->eed;
			$descpp = $fetchp->descpp;
			$a_status = $fetchp->a_status;
			$c_status = $fetchp->c_status;
			$status = $fetchp->status;
			$nrtn1 = $fetchp->nrtn1;
			$nrtn2 = $fetchp->nrtn2;
			$nrtn3 = $fetchp->nrtn3;
			
			         if($status == '1')
					{
						$bg = 'Raise';
					}
					elseif($status == '2')
					{
						$bg = 'Pending';
					}
					elseif($status == '3')
					{
						$bg = 'Approved';
					}
			

			
            $lcrdt = date('d-m-Y',strtotime($lcrdt));
            $userdt = date('d-m-Y',strtotime($userdt));
            $esd = date('d-m-Y',strtotime($esd));
            $eed = date('d-m-Y',strtotime($eed));
			
			//$projnm = getDtls($con,'pname','prj_project','id',$projnm);
			//$vendor = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);
			
			$matt = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE id='$org'");
			while ($rowms = mysqli_fetch_object($matt))
			{ 
			$organisation = $rowms->organisation;
			}
			
			$matts = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id='$pr_id'");
			while ($rowmss = mysqli_fetch_object($matts))
			{ 
			$pname = $rowmss->pname;
			}
			
			$mattss = mysqli_query($con,"SELECT * FROM `prj_supplier` WHERE id='$party'");
			while ($rowmsss = mysqli_fetch_object($mattss))
			{ 
			$supplier_name = $rowmsss->supplier_name;
			}
					
						
   /* $proj_nm = getDtls($con,'pname','prj_project','id',$projnm);
   $org = getDtls($con,'organisation','prj_organisation','id',$orgn);
   $subprj = getDtls($con,'spname','prj_subproject','id',$subproj);
   $stt = getDtls($con,'sname','prj_state','id',$billstate);
   $transp = getDtls($con,'transport_name','prj_transport','id',$transporter);*/
					}
		  
        ?>      
			<span style="float:right;">
					<a onClick="javascript:history.go(-1)" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
				</span><br><br>
				
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   

        <fieldset>
                    <legend>
                      <h5>
                         <font size="3"><b><?php echo $organisation; ?></b></font><br>
                      </h5><br>
                    </legend>
                
                              <div class="col-lg-12">
							  
							      <div class="col-lg-6">
                                  <div class="form-group">
                                    
                                     <font size="5"><b><?php echo $supplier_name; ?></b></font>
                                  </div>
                                </div>
                                </div>
                            
								
							
								 <div class="col-lg-12">
								<div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="enterby">Perpose: </label>
                                           <?php echo $perpose; ?>
                                    </div>
                                </div>
								
					
								
								
                             
                              
                                <div class="col-lg-4">
                                  <div class="form-group">
                                      <label for="invtype">Project: </label>
                                        <?php echo $pname; ?>
                                  </div>
                                </div>            
                   
                                <div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="invno">Credit Days : </label>
                                           <?php echo $cday; ?>
                                    </div>
                                </div>
                              
                            
                                  <div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="proj_nm">Expected Supply Date: </label>
                                           <?php echo $esd; ?>
                                    </div>
                                </div>     
								
								<div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="subprj">Expected Expire Date: </label>
                                           <?php echo $eed; ?>
                                    </div>
                                </div>
								       

                             </div>
                                

                              
        </fieldset><br>
        
        <fieldset>
                    <legend><h5><b>PO Amount Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>

                        <tr id="disp">
                            <th>Sl. No</th>
                            <th>PO No.</th>
                            <th>Total Value</th>
                        </tr>
                      </thead>

<?php 
  $i = 1;
  $totam = 0;

  $sql = mysqli_query($con,"select * from lcr_po_dtls where status=1 and lcr_id='$lid'") or die(mysqli_error($con));
 while($row = mysqli_fetch_object($sql))
 {
	 
	 
	$rcid = $row->id;
	$po_no = $row->po_no;
	$amnt = $row->amnt;

    $totam += $amnt;
	
		$mattw = mysqli_query($con,"SELECT * FROM `prj_po_order` WHERE id='$po_no'");
			while ($rowmsw = mysqli_fetch_object($mattw))
			{ 
			$po_nos = $rowmsw->po_no;
			}
	

?>
                            
<tbody>
  <tr>
	<td style="text-align:center;"><?php echo $i; ?></td>
	<td><?php echo $po_nos; ?></td>
	<td style="text-align:right;"><?php echo $amnt; ?></td>

  </tr>
</tbody>

	<?php
	  $i++; 
	  }
	  ?>
<tr>

<td style="text-align:center;" colspan="2"><b>Total Amount :- </b></td>
<td style="text-align:right;" colspan=""><?php echo number_format($totam, 2); ?></td>
</tr>




</table>
</fieldset><br><br>

                    <table class="table table-bordered table-hover">
                      <thead>

                        <tr id="disp">
                            <th width="5%">#</th>
                            <th width="95%">Other Terms</th>
                           
                        </tr>
                      </thead>

<?php 
  $i = 1;

  $sql = mysqli_query($con,"select * from lcr_other_terms where status=1 and lcr_id='$lid'") or die(mysqli_error($con));
 while($row = mysqli_fetch_object($sql))
 {
	 
	 
	$rcid = $row->id;
	$txt = $row->txt;

?>
                            
<tbody>
  <tr>
	<td style="text-align:center;"><?php echo $i; ?></td>
	<td style="text-align:left;"><?php echo $txt; ?></td>
	

  </tr>
</tbody>

	<?php
	  $i++; 
	  }
	  ?>


</table>
</fieldset><br><br>

	<div class="col-lg-12">              
	<div class="form-group">
	<label for="abc"><h5><b>Description: </b></h5></label>
	</div>
	</div>
	
	<div class="col-lg-12">              
	<div class="form-group">
	<?php echo $descpp; ?>
	</div>
	</div>
	
	<?php
	if($c_status == '2' && $a_status=='0')
	{
		?>
		<div class="col-lg-12">              
		<div class="form-group">
		<label for="abc"><h5><b>Nerration : </b></h5></label>
		</div>
		</div>

		<div class="col-lg-12">              
		<div class="form-group">
		<?php echo $nrtn1; ?>
		</div>
		</div>
		<?php
	}
	else if($c_status == '2' && $a_status=='1')
	{
		?>
		<div class="col-lg-12">              
		<div class="form-group">
		<label for="abc"><h5><b>Nerration : </b></h5></label>
		</div>
		</div>

		<div class="col-lg-12">              
		<div class="form-group">
		<?php echo $nrtn2; ?>
		</div>
		</div>
		<?php
	}
	else if($c_status == '2' && $a_status=='2')
	{
		?>
		<div class="col-lg-12">              
		<div class="form-group">
		<label for="abc"><h5><b>Nerration : </b></h5></label>
		</div>
		</div>

		<div class="col-lg-12">              
		<div class="form-group">
		<?php echo $nrtn3; ?>
		</div>
		</div>
		<?php
	}
	?>
	

		<div class="col-lg-12"><br>
		<input type="button" name="back" id="back" value="Back" class="btn btn-warning" onclick="history.go(-1);">
		</div> 

				 

	<div id="ldtbls"></div>	
					

              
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
