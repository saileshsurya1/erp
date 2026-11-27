<?php 
  require_once('../../auth.php'); 
  require_once('../../config.php'); 
  //error_reporting('0');
?>
<?php 
    if(isset($_POST['sancid']))
    {
		//echo $id; exit();
		$get_dtls = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `id`='".$_POST['sancid']."' AND `status`='1'");
		$fetch = mysqli_fetch_object($get_dtls);
	
		if ($get_dtls->num_rows>0) 
		{
		?>
			<div class="col-lg-12"> 
		      <div class="col-lg-3">
		        <div class="form-group">
		          <label for="Institution Type">Institution Type</label>
		          <input type="text" class="form-control" name="intitnfrom" id="intitnfrom" value="<?php if(isset($_POST['sancid'])){ echo $fetch->fin_inst_type;} ?>" placeholder="Institution Type" autocomplete="off" readonly>
		        </div>
		      </div>
	      
		    <?php
		    if($fetch->fin_inst_type == 'Bank')
		    {
		    ?>
		       <div class="col-lg-3">
			        <div class="form-group">
			          <label for="Account Number">Account Number</label>
			          <input type="text" class="form-control numbers" name="bnkaccno" id="bnkaccno" placeholder="Account Number" autocomplete="off">
			        </div>
		       </div>
		        <div class="col-lg-3">
			        <div class="form-group">
			          <label for="Bank Name">Bank Name</label>
			          <?php
			            $getbnk = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`='$fetch->bank_nbfc_id'");
			            $ftchbnk = mysqli_fetch_object($getbnk);
			          ?>
			          <input type="text" class="form-control" name="bnkname" id="bnkname" value="<?php if(isset($_POST['sancid'])){ echo $ftchbnk->bankname; } ?>" placeholder="Bank Name" autocomplete="off" readonly>
			        </div>
		        </div>
		        <div class="col-lg-3">
			        <div class="form-group">
			          <label for="Branch">Branch</label>
			          <input type="text" class="form-control" name="bnkbranchnm" id="bnkbranchnm" value="<?php if(isset($_POST['sancid'])){ echo $fetch->branch_name;} ?>" placeholder="Branch Name" autocomplete="off" readonly>
			        </div>
		        </div>
			     <div class="col-lg-3">
			        <div class="form-group">
			          <label for="ifsc">IFSC Code</label>
			          <input type="text" class="form-control" name="ifsc" id="ifsc" placeholder="IFSC code of the branch" autocomplete="off">
			        </div>
			     </div>
		        <div class="col-lg-3">
			        <div class="form-group">
			          <label for="Location">Location</label>
			          <input type="text" class="form-control mycharloc" name="bnkloc" id="bnkloc" placeholder="Location of the branch" autocomplete="off" onkeydown="return /[a-z ]/i.test(event.key)">
			        </div>
		        </div>
	    
			<?php
			    //echo "string1";
			}
			else
			{
			    //echo "string2";
			?>
	    
			    <div class="col-lg-3">
			        <div class="form-group">
			          <label for="Account Number">Account Number</label>
			          <input type="text" class="form-control numbers" name="nbfc_accnm" id="nbfc_accnm" placeholder="Account Number of The NBFC" autocomplete="off">
			        </div>
			    </div>
			    <div class="col-lg-3">
			        <div class="form-group">
			          <label for="NBFC Name">NBFC Name</label>
			          <?php
			            $getnbfc = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`='$fetch->bank_nbfc_id'");
			            $ftchnbfc = mysqli_fetch_object($getnbfc);
			          ?>
			          <input type="text" class="form-control" name="nbfcnm" id="nbfcnm" value="<?php if(isset($_POST['sancid'])){ echo $ftchnbfc->nbfcname;}?>" placeholder="NBFC Name" autocomplete="off" readonly>
			        </div>
			    </div>
			    
			    <div class="col-lg-3">
			        <div class="form-group">
			          <label for="nbfcloc">Location</label>
			          <input type="text" class="form-control mycharloc" name="nbfcloc" id="nbfcloc" placeholder="Location of The NBFC" autocomplete="off" onkeydown="return /[a-z ]/i.test(event.key)">
			        </div>
			      </div>
			</div>
	        <?php
			}
		    
		}

	}
    else
    {
		if($_POST['captl_loan_id']!='' && $_POST['hide_sanc_id']!='')
		{
			//echo "string";
			$getln_typ = mysqli_query($con, "SELECT * FROM `fin_work_capital` WHERE `id`='".$_POST['captl_loan_id']."' AND `sanctnid`='".$_POST['hide_sanc_id']."' ");

            $fthln_typ = mysqli_fetch_object($getln_typ);
            if($getln_typ->num_rows>0)
            {
		    ?>
			    <div class="col-lg-12"> 
			        <div class="col-lg-3">
			        <div class="form-group">
			          <label for="Institution Type">Institution Type</label>
			          <input type="text" class="form-control" name="intitnfrom" id="intitnfrom" value="<?php echo $fthln_typ->intitnfrom_typ; ?>" placeholder="Institution Type" autocomplete="off" readonly>
			        </div>
		        </div>
			    <?php
			    if($fthln_typ->intitnfrom_typ == 'Bank')
			    {
			    ?>
			       <div class="col-lg-3">
				        <div class="form-group">
				          <label for="Account Number">Account Number</label>
				          <input type="text" class="form-control numbers" name="bnkaccno" id="bnkaccno" placeholder="Account Number" autocomplete="off" value="<?php echo $fthln_typ->bnkaccno ;?>">
				        </div>
			       </div>
			        <div class="col-lg-3">
				        <div class="form-group">
				          <label for="Bank Name">Bank Name</label>
				          <input type="text" class="form-control" name="bnkname" id="bnkname" value="<?php echo $fthln_typ->bnkname; ?>" placeholder="Bank Name" autocomplete="off" readonly>
				        </div>
			        </div>
			        <div class="col-lg-3">
				        <div class="form-group">
				          <label for="Branch">Branch</label>
				          <input type="text" class="form-control" name="bnkbranchnm" id="bnkbranchnm" value="<?php echo $fthln_typ->bnkbranchnm; ?>" placeholder="Branch Name" autocomplete="off" readonly>
				        </div>
			        </div>
				    <div class="col-lg-3">
				        <div class="form-group">
				          <label for="ifsc">IFSC Code</label>
				          <input type="text" class="form-control" name="ifsc" id="ifsc" placeholder="IFSC code of the branch" autocomplete="off" value="<?php echo $fthln_typ->ifsc; ?>">
				        </div>
				    </div>
			        <div class="col-lg-3">
				        <div class="form-group">
				          <label for="Location">Location</label>
				          <input type="text" class="form-control mycharloc" name="bnkloc" id="bnkloc" placeholder="Location of the branch" autocomplete="off" onkeydown="return /[a-z ]/i.test(event.key)" value="<?php echo $fthln_typ->bnkloc ; ?>">
				        </div>
			        </div>
		    
				<?php
				    //echo "string1";
				}
				else
				{
				    //echo "string2";
				?>
		    
				    <div class="col-lg-3">
				        <div class="form-group">
				          <label for="Account Number">Account Number</label>
				          <input type="text" class="form-control numbers" name="nbfc_accnm" id="nbfc_accnm" placeholder="Account Number of The NBFC" autocomplete="off" value="<?php echo $fthln_typ->bnkaccno ;?>">
				        </div>
				    </div>
				    <div class="col-lg-3">
				        <div class="form-group">
				          <label for="NBFC Name">NBFC Name</label>
				          <input type="text" class="form-control" name="nbfcnm" id="nbfcnm" value="<?php echo $fthln_typ->bnkname; ?>" placeholder="NBFC Name" autocomplete="off" readonly>
				        </div>
				    </div>
				    
				    <div class="col-lg-3">
				        <div class="form-group">
				          <label for="nbfcloc">Location</label>
				          <input type="text" class="form-control mycharloc" name="nbfcloc" id="nbfcloc" placeholder="Location of The NBFC" autocomplete="off" onkeydown="return /[a-z ]/i.test(event.key)" value="<?php echo $fthln_typ->bnkloc; ?>">
				        </div>
				      </div>
				</div>
		        <?php
				}
			}
	    }
    }
?> 
    
  
      <script>
      $(document).ready(function(){
        $('.numbers').each(function(){
          $(this).keyup(function(){
            this.value = this.value.replace(/[^0-9.]/g,'');
          });

        });
        // $('.mycharloc').each(function(){
        //   $(this).keyup(function(){
        //     this.value = this.value.replace(/^[a-zA-Z ]*$/,'');
        //   });

        // });
      });
    </script>
   