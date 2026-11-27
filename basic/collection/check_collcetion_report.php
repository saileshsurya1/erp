<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['org_id'])){

	$org_id = $_POST['org_id'];
	
}
if(isset($_POST['frmdate']) || isset($_POST['todate']) ){
$frmdate = $_POST['frmdate'];
$todate = $_POST['todate'];
} 
?>
<span style="float:right; padding-right:10px;">

                                

                                <form method="post" class="form-inline" action="download_report.php"> 

                                    
                                    <input type="hidden" name="orgn" value="<?php echo $org_id;?>">
                                    <input type="submit" name="smtdown_treport" value="Download ALL" class="btn btn-warning btn-xs"> 

                                

                                </form> 

                                

                </span>
<div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
                      <tr> 
                        <th>SL.NO.</th>
                        <th>COLLECTION DATE</th>
                        <th>BILL VALUE</th>
                        <th>BASIC</th> 
                        <th>GST</th>
                        <th>COLL AMT</th>
                        <th>DEDUCTION</th> 
                        <th>NCD</th> 
                        <th>CD</th> 
                        <th>BILL NO.</th>
                        <th>DATE</th>
                        <th>INSTRUMENT DATE</th>
                        <th>PROJECT</th>
                        <th>SUB PROJECT</th>
                        
                      </tr> 
                    </thead> 
                        <tbody>
                        	<?php
                        	$i = 1;
                        	$whr = "";
                        	 if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){
                        	 	  $whr .= "AND x.`coll_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                  				}
                        	$sql = mysqli_query($con,"SELECT y.*,x.id AS ids,x.unique_id AS coll_unique,x.bill_id,x.coll_date,x.amount,x.basi_value,x.gst_value,x.coll_amount,x.deduction,x.bank,x.paymode,x.chq_no,x.non_collt_total,x.collt_total FROM prj_billprint y,coll_collection x WHERE y.orgn = '$org_id' AND y.coll_status ='1' AND x.bill_id=y.id $whr");
                        	//echo"SELECT y.*,x.id AS ids,x.unique_id AS coll_unique,x.bill_id,x.coll_date,x.amount,x.basi_value,x.gst_value,x.coll_amount,x.deduction,x.bank,x.paymode,x.chq_no,x.non_collt_total,x.collt_total FROM prj_billprint y,coll_collection x WHERE y.orgn = '$org_id' AND y.coll_status ='1' AND x.bill_id=y.id $whr";
                        	while ($fetch = mysqli_fetch_object($sql)) {?>
                        		<tr>
                        		<td><?php echo $i;?></td>
                        		 <td>
                        		 	<?php
                        		 	// $sql_coll = mysqli_query($con,"SELECT * FROM coll_collection WHERE bill_id='$fetch->id'");
                        		 	// $fetch_coll = mysqli_fetch_object($sql_coll);
                        		 	echo $fetch->coll_date;
                        		 	?>
                        		 	
                        		 </td>
                        		 <td>
                        		 	<?php
	    				if($fetch->bill_type != '3'){

	    				$sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");
	    				//echo "SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'";
	    			}else{
	    				$sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_trial_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");
	    			}
	    				$fetch_total = mysqli_fetch_object($sql_total);
	    				echo $fetch_total->sum_amt;
	    				?>
                        		 </td>
                        		 <td><?php echo $fetch->basi_value;?></td>
                        		 <td><?php echo $fetch->gst_value;?></td>
                                 <td><?php echo $fetch->coll_amount;?></td>
                        		 <td><?php echo $fetch->deduction;?></td>
                        		 <td><a href="#"  data-toggle="modal" data-target="#m<?php echo $i;?>" style="text-decoration: none;"><?php echo $fetch->non_collt_total;?></a>
                        		 <!-- 	<button type="button" class="btn btn-info" data-toggle="modal" data-target="#m<?php echo $fetch->id;?>">Show NCD</button> -->
                        		 	
  
  <!-- Trigger the modal with a button -->
  

  <!-- Modal -->
  <div class="modal fade" id="m<?php echo $i;?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Non Collectable Deduction</h4>
        </div>
        <div class="modal-body">
         <table class="table table-striped">
         	<tr>
         		<th>NCD</th>
         		<th>AMOUNT</th>
         		 
         	</tr>
         
         	<tr>
         		<?php
         		$sql_non_cll_dec = mysqli_query($con,"SELECT * FROM coll_non_cllt_deduction WHERE unique_id='$fetch->coll_unique'");
         while($fetch_non_cll_dec = mysqli_fetch_object($sql_non_cll_dec)){ ?>
         		
         		<td>
         			
         		<?php
         		$sql1 = mysqli_query($con,"SELECT * FROM fin_grouping_subtype WHERE status = '1' AND id ='$fetch_non_cll_dec->non_collt_deduction'  ORDER BY  subtypenm ASC");
         		$fetch1 = mysqli_fetch_object($sql1);
         		echo $fetch1->subtypenm;
         		?>
         	
         		</td>
         		<td><?php echo $fetch_non_cll_dec->amount;?></td>
         	</tr>
         	
         <?php }?>
    <!--     <tr>
         		<td>TOTAL:<?php 
         			$sql_total_non = mysqli_query($con,"SELECT unique_id,non_collt_deduction,amount,SUM(amount) AS  sum1 FROM coll_non_cllt_deduction WHERE unique_id='20201109084040'");
         			$fetch_non_total = mysqli_fetch_object($sql_total_non);
         			echo $fetch_non_total->sum1;
         		?></td>
         	</tr> -->
         </table>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>
                        		 </td>
                        		 <td><a href="#"  data-toggle="modal" data-target="#ms<?php echo $i;?>" style="text-decoration: none;"><?php echo $fetch->collt_total;?></a>
                        		 	 <!-- Modal -->
  <div class="modal fade" id="ms<?php echo $i;?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"> Collectable Deduction</h4>
        </div>
        <div class="modal-body">
         <table class="table table-striped">
         	<tr>
         		<th>CD</th>
         		<th>AMOUNT</th>
         	</tr>
         	<tr>
         		<?php
         		$sql_non_cll_dec = mysqli_query($con,"SELECT * FROM coll_cllt_deduction WHERE unique_id='$fetch->coll_unique'");
         while($fetch_cll_dec = mysqli_fetch_object($sql_non_cll_dec)){ ?>
         		
         		<td>
         			
         		<?php
         		$sql1 = mysqli_query($con,"SELECT * FROM fin_grouping_subtype WHERE status = '1' AND id ='$fetch_cll_dec->collt_deduction'  ORDER BY  subtypenm ASC");
         		$fetch2 = mysqli_fetch_object($sql1);
         		echo $fetch2->subtypenm;
         		?>
         	
         		</td>
         		<td><?php echo $fetch_cll_dec->amount;?></td>
         	</tr>
         <?php }?>
         </table>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>
                        		 </td>
                        		 <td><?php echo $fetch->id;?></td>
                        		 <td><?php echo $fetch->dated;?></td>
                        		 <td><?php echo $fetch->ins_date;?></td>
                        		 <td>
                        		 	<?php
												$sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
												$fetch_project = mysqli_fetch_object($sql_pr);
												echo $fetch_project->pname;
												?>
                        		 </td>
                        		 <td>
                        		 	<?php
												$sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->sp_id'");
												$fetch_sub_project = mysqli_fetch_object($sql_sub_pr);
												echo $fetch_sub_project->spname;

												?>
                        		 </td>
                        		 <td>
                        		 	
  

                        		 </td>
                        		</tr>
                        	<!-- 	<tr>
                        			
                        		</tr> -->
                        		
                        	<?php $i++;}
                        	?>

                        </tbody>
                    </table>
                		</div>
           				 </div>

    