<?php include("../config.php"); ?>
<?php
if(isset($_POST['asign_id']) && isset($_POST['serhid']))  {

$id = $_POST['asign_id']; 

$serhid= $_POST['serhid'];


?>
 
             <?php
                 $slcmperq= mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsmnp` WHERE `select_id`='$id' AND `srch_id`='$serhid'");
               
                 $fetchcmp= mysqli_fetch_object($slcmperq);

              $slcmpd = $fetchcmp->clscmp;
              ?>
            <form name="selajx" method="post" enctype="multipart/form-data" action="vwjv_agrement.php">
            	
               <input type="hidden" name="sbasicid" id="sbasicid" value="<?php echo $id; ?>">
                   <div class="col-lg-12">

 	                  <legend><h5><b style="color: #148c98;">Comapany Details</b></h5></legend>

 	                  <br>
                        
                      <?php if($slcmpd == "Private") { ?>
        
                     <div class="col-lg-12">

                       <label>Private:</label>

                       <br>
                        <div class="col-lg-6">

                         <div class="form-group">

                           <label for="cmp_ctg">Registration Firm Upload:</label>
                          
		                         <table class="table table-bordered">
		                              <thead>

		                                <tr style="color: #900c09;">

		                                  <th></th>   

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>    

		                              <tbody>

		                              <tr>
                                      <?php $chkvprvr= $fetchcmp->prv_rupchk; ?>
		                              <td><input type="checkbox" id="prv_rupchk" name="prv_rupchk" class="check" value="" <?php if($chkvprvr==1){ echo 'checked';} ?> ></td>
		                               
		                            

                                       <?php if($fetchcmp->p_rupld !=''){ ?>

		                                <td><a style="text-decoration: none;" href="dwnljvclientprg.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->p_rupld; ?>"><strong><?php echo $fetchcmp->p_rupld; ?></strong></a></td>

		                               <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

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

		                                  <th></th>   

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>

		                              <tbody>

		                              <tr>
                                          <?php $chkvprvd= $fetchcmp->prv_dupchk; ?>
		                              <td><input type="checkbox" id="prv_dupchk" name="prv_dupchk" value="" <?php if($chkvprvd ==1){ echo 'checked';} ?> class="check" ></td> 
		                               

		                              	<?php if($fetchcmp->p_pupld !=''){ ?>

		                                <td><a style="text-decoration: none;" href="dwjvclntpvpd.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->p_pupld; ?>"><strong><?php echo $fetchcmp->p_pupld; ?></strong></a></td>

		                               <?php }  else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

		                                <?php  }  ?>

		                              </tr>    

		                             </tbody>

		                         </table> 

                            </div> 

                  </div>

              </div>

                  <?php } elseif($slcmpd == "Proprietorship") { ?> 

                   <div class="col-lg-12">

                    <label>Proprietorship:</label>
                     <br>

                	<div class="col-lg-6">

                     <div class="form-group">

                      <label for="crprogupl">Registration Firm Upload:</label>

                         <table class="table table-bordered">

		                              <thead>

		                                <tr style="color: #900c09;">

		                                  <th></th>   

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>

		                              <tbody>

		                              <tr>
                                      <?php $chkpror= $fetchcmp->pro_rupdchk;  ?>
		                              <td><input type="checkbox" id="pro_rupdchk" name="pro_rupdchk" value="" <?php if($chkpror == 1){ echo 'checked';}  ?> ></td>
		                                  

                                        <?php if($fetchcmp->pro_uplds !=''){ ?>

		                                <td><a style="text-decoration: none;" href="dwjvclntptnrg.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pro_uplds; ?>"><strong><?php echo $fetchcmp->pro_uplds; ?></strong></a></td>

		                                <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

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

		                                  <th></th>   

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>

		                              <tbody>

		                              <tr>
                                       <?php $chkprod= $fetchcmp->pro_pupldchk;  ?>

		                              <td><input type="checkbox" id="pro_pupldchk" name="pro_pupldchk"  value="" <?php if($chkprod == 1){ echo 'checked';} ?> ></td>
		                               
		                            

                                         <?php if($fetchcmp->pro_pupds !=''){ ?>	

		                                <td><a style="text-decoration: none;" href="dwjvclntpnpd.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pro_pupds; ?>"><strong><?php echo $fetchcmp->pro_pupds; ?></strong></a></td>

		                                <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

		                                <?php  } ?>

		                              </tr>    

		                             </tbody>

		                         </table>

                             </div>   

                       </div>

                	</div>

                <?php } elseif($slcmpd == "Partnership") { ?>

                	<div class="col-lg-12">

                      <label>Partnership:</label>
                      <br>
                     <div class="col-lg-6">

                       <div class="form-group">
                         <label>Registration Firm Upload</label>
                               <table class="table table-bordered">

		                              <thead>

		                                <tr style="color: #900c09;">

		                                  <th></th>   

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>

		                              <tbody>

		                              <tr>
                                     <?php $chckptrrv= $fetchcmp->ptr_rupldchk; ?>
		                              <td><input type="checkbox" id="ptr_rupldchk" name="ptr_rupldchk" class="check" value="" <?php if($chckptrrv==1){echo 'checked';} ?> ></td>
		                               
		                            

                                        <?php if($fetchcmp->ptr_rupds !=''){ ?>

		                                <td><a style="text-decoration: none;" href="dwjvclntptrrg.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->ptr_rupds; ?>"><strong><?php echo $fetchcmp->ptr_rupds; ?></strong></a></td>

		                               <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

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

		                                  <th></th>   

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>

		                              <tbody>

		                              <tr>
                                        <?php $chckptrdv= $fetchcmp->ptr_pupdchk; ?>
		                              <td><input type="checkbox" id="ptr_pupdchk" name="ptr_pupdchk" class="check" value="" <?php if($chckptrdv==1){ echo 'checked';} ?> ></td>
		                               
		                           

		                              	<?php if($fetchcmp->ptr_pupds !=''){ ?>

		                                <td><a style="text-decoration: none;" href="dwjvclntptpd.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->ptr_pupds; ?>"><strong><?php echo $fetchcmp->ptr_pupds; ?></strong></a></td>

		                               <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

		                                <?php  } ?>

		                              </tr>    

		                             </tbody>

		                         </table> 

                            </div>  

                      </div>
                  </div>
                   
                <?php } elseif ($slcmpd == "Private Limited") { ?>

                <div class="col-lg-12">
                 
                <label>Private Limited:</label>
                   <br>
                 <div class="col-lg-3">

                   <div class="form-group">

                    <label for="plrgupl">Cretificate Of Incorpation Upload:</label>

                                   <table class="table table-bordered">

		                              <thead>

		                                <tr style="color: #900c09;">

		                                  <th></th>   

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>

		                              <tbody>

		                              <tr>

                                        <?php $chckplci= $fetchcmp->pl_ruplchkv; ?>

		                              <td><input type="checkbox" id="pl_ruplchkv" name="pl_ruplchkv" class="check" value="" <?php if($chckplci== 1){ echo 'checked';} ?> ></td>
		                               
		                           
                                      
                                       <?php if($fetchcmp->pl_rups !=''){ ?>

		                                <td><a style="text-decoration: none;" href="dwjvclientplreg.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pl_rups; ?>"><strong><?php echo $fetchcmp->pl_rups; ?></strong></a></td>

		                                <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

		                                <?php  } ?>

		                              </tr>    

		                             </tbody>

		                         </table>

                             </div>   

                    </div>

                <div class="col-lg-3">

                 <div class="form-group">

                   <label for="plmoaup">MOA Upload:</label>

                            <table class="table table-bordered">

		                              <thead>

		                                <tr style="color: #900c09;">

		                                  <th></th>   

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>

		                              <tbody>

		                              <tr>
                                      <?php $chckplmo= $fetchcmp->pl_mupchk; ?>
		                              <td><input type="checkbox" id="pl_mupchk" name="pl_mupchk" class="check" value="" <?php if($chckplmo== 1){ echo 'checked' ;} ?> ></td>
		                               
		                              

                                       <?php if($fetchcmp->pl_mupd !=''){ ?>

		                                <td><a style="text-decoration: none;" href="dwjvclntplmoa.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pl_mupd; ?>"><strong><?php echo $fetchcmp->pl_mupd; ?></strong></a></td>

		                                <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

		                                <?php  } ?>

		                              </tr>    

		                             </tbody>

		                         </table>

                               </div>   

                        </div>

                 <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmp_ctg">AOA Upload:</label>

                           <table class="table table-bordered">

		                              <thead>

		                                <tr style="color: #900c09;">

		                                  <th></th>   

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>

		                              <tbody>

		                              <tr>
                                     <?php $chkplao= $fetchcmp->upl_aupchk; ?>

		                              <td><input type="checkbox" id="upl_aupchk" name="upl_aupchk" class="check" value="" <?php if($chkplao== 1){ echo 'checked';} ?> ></td>
		                               
		                            
                                       <?php if($fetchcmp->pl_aupd !=''){ ?>

		                                <td><a style="text-decoration: none;" href="dwjvclntplaoa.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pl_aupd; ?>"><strong><?php echo $fetchcmp->pl_aupd; ?></strong></a></td>

		                               <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

		                                <?php }  ?>

		                              </tr>    

		                             </tbody>

		                         </table>

                             </div>      

                       </div>
                    </div>
               <?php } elseif ($slcmpd == "Limited") { ?>

              <div class="col-lg-12">

               <label>Limited:</label>
                <br>
               	 <div class="col-lg-3">

                  <div class="form-group">

                   <label for="plrgupl">Cretificate Of Incorpation Upload:</label>

                         <table class="table table-bordered">

		                              <thead>

		                                <tr style="color: #900c09;">

		                                  <th></th>   

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>

		                              <tbody>

		                              <tr>
                                      <?php $chklmcoi= $fetchcmp->lm_rupchkv; ?>

		                              <td><input type="checkbox" id="lm_rupchkv" name="lm_rupchkv" value="" <?php if($chklmcoi ==1){echo 'checked';} ?> ></td>
		                               
                                        <?php if($fetchcmp->lm_rupls !=''){ ?>

		                                <td> <a style="text-decoration: none;" href="dwjvclntlmcoi.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->lm_rupls; ?>"><strong><?php echo $fetchcmp->lm_rupls; ?></strong></a></td>
		                               <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

		                                <?php } ?>

		                              </tr>    

		                             </tbody>

		                         </table>


                                </div>        

                        </div>

                 <div class="col-lg-3">

                  <div class="form-group">

                    <label for="plmoaup">MOA Upload:</label>

                          <table class="table table-bordered">

		                              <thead>

		                                <tr style="color: #900c09;">

		                                  <th></th>   

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>

		                              <tbody>

		                              <tr>
                                    <?php $chklplmoa= $fetchcmp->lm_mupchkv; ?>
		                              <td><input type="checkbox" id="lm_mupchkv" name="lm_mupchkv" class="check" value="" <?php if($chklplmoa ==1){ echo 'checked';} ?> ></td>
		                               
                                         <?php if($fetchcmp->lm_mupls !=''){ ?>

		                                <td><a style="text-decoration: none;" href="dwjvclntlmoa.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->lm_mupls; ?>"><strong><?php echo $fetchcmp->lm_mupls; ?></strong></a></td>

		                               <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

		                                <?php  } ?>

		                              </tr>    

		                             </tbody>

		                         </table>

                             </div>  

                         </div>

                 <div class="col-lg-3">

                  <div class="form-group">

                   <label for="cmp_ctg">AOA Upload:</label>

                         <table class="table table-bordered">

		                              <thead>

		                                <tr style="color: #900c09;">

		                                  <th></th>   

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>

		                              <tbody>

		                              <tr>
                                      <?php $chkplaoa= $fetchcmp->up_almchkv; ?>

		                              <td><input type="checkbox" id="up_almchkv" name="up_almchkv" class="check" value="" <?php if($chkplaoa== 1){ echo 'checked';} ?> ></td>
		                               
                                       <?php if($fetchcmp->lm_aupls !=''){ ?>

		                                <td><a style="text-decoration: none;" href="dwjvclntlmaoa.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->lm_aupls; ?>"><strong><?php echo $fetchcmp->lm_aupls; ?></strong></a></td>

		                               <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

		                               <?php } ?>

		                              </tr>    

		                             </tbody>

		                         </table>

                            </div>     

                   </div>
               </div>

               <?php } ?>

                </div>

                <div class="col-lg-12">

                  <div class="col-lg-4">

                	<div class="form-group">

                	 <label for="cmp_prof">Company Profile: </label>

                	       <table class="table table-bordered">

		                              <thead>

		                                <tr style="color: #900c09;">

		                                  <th></th>   

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>

		                              <tbody>

		                              <tr>
 
		                           

                                        <?php if($fetchcmp->cprf_upls != ''){ ?>

                                        	<?php $chkvcmpf= $fetchcmp->cmprf_chkv; ?>

                                         <td><input type="checkbox" id="cmprf_chkv" name="cmprf_chkv" class="check" value="" <?php if($chkvcmpf==1){ echo 'checked';} ?> ></td>

		                                <td><a style="text-decoration: none;" href="dwjvclcmpprf.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->cprf_upls; ?>"><strong><?php echo $fetchcmp->cprf_upls; ?></strong></a></td>

		                               <?php } else{ ?>

                                        <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

		                               <?php  } ?>

		                              </tr>    

		                             </tbody>

		                         </table>

                	        </div>

                      </div>
                  <div class="col-lg-4">

                   <div class="form-group">

                    <label for="panc">Pan:</label>

                         <table class="table table-bordered">

		                              <thead>

		                                <tr style="color: #900c09;">

		                                  <th></th>   

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>

		                              <tbody>

		                              <tr>
 

                                        <?php if($fetchcmp->pan_upls){ ?>

                                       <?php $chkpanv =$fetchcmp->uppan_chkv; ?>
                                         <td><input type="checkbox" id="uppan_chkv" name="uppan_chkv" class="check" value="" <?php if($chkpanv ==1){echo 'checked';} ?> ></td>

		                                <td><a style="text-decoration: none;" href="dwjvclntcmpan.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pan_upls; ?>"><strong><?php echo $fetchcmp->pan_upls; ?></strong></a></td>
		                                
		                                <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

		                                <?php  } ?>

		                              </tr>    

		                             </tbody>

		                         </table>

                          </div>   

                 </div>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="msmec">MSME: </label>
                    
                       <table class="table table-bordered">

		                              <thead>

		                                <tr style="color: #900c09;">

		                                  <th></th>   

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>

		                              <tbody>

		                              <tr>
 
		                            
                                        <?php if($fetchcmp->msme_upls !=''){ ?>

                                        <?php $chkmsmev= $fetchcmp->upmsme_chkv; ?> 

                                         <td><input type="checkbox" id="upmsme_chkv" name="upmsme_chkv" class="check" value="" <?php if($chkmsmev==1){echo 'checked';} ?> ></td>

		                                <td><a style="text-decoration: none;" href="dwjvclntcmsme.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->msme_upls; ?>"><strong><?php echo $fetchcmp->msme_upls; ?></strong></a></td>
		                                
		                                <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

		                                <?php  } ?>

		                              </tr>    

		                             </tbody>

		                         </table>

                               </div> 

                          </div>

                    </div>

              <div class="col-lg-12">

               <div class="col-lg-3">

                 <div class="form-group">

                   <label for="gstc">GST: </label>

                      <table class="table table-bordered">

		                              <thead>

		                                <tr style="color: #900c09;">

		                                  <th></th>   

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>

		                              <tbody>

		                              <tr>
 
		                              

                                       <?php if($fetchcmp->gst_upls !='') { ?>
                                       	<?php $chklgstv= $fetchcmp->upgst_chkv; ?>

                                         <td><input type="checkbox" id="upgst_chkv" name="upgst_chkv"  value="" <?php if($chklgstv==1){ echo 'checked'; } ?> ></td>

		                                <td><a style="text-decoration: none;" href="dwjvclntcgst.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->gst_upls; ?>"><strong><?php echo $fetchcmp->gst_upls; ?></strong></a></td>
		                                
		                               <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

		                                <?php  } ?>

		                              </tr>    

		                             </tbody>

		                         </table>

                             </div>

                      </div>

              <div class="col-lg-3">

                 <div class="form-group">

                   <label for="contlc">Contractor Licence: </label>

                     <table class="table table-bordered">

		                              <thead>

		                                <tr style="color: #900c09;">

		                                  <th></th>

		                                  <th>Attachments:</th>

		                                </tr>

		                              </thead>

		                              <tbody>

		                              <tr>
 
		                             
                                       <?php if($fetchcmp->cnts_upls !=''){ ?>

                                       <?php $chkcntlv= $fetchcmp->upcntlis_chkv; ?>

                                         <td><input type="checkbox" id="upcntlis_chkv" name="upcntlis_chkv" class="check" value="" <?php if($chkcntlv==1){echo 'checked';} ?> ></td>

		                                <td><a style="text-decoration: none;" href="dwjvclntcntorl.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->cnts_upls; ?>"><strong><?php echo $fetchcmp->cnts_upls; ?></strong></a></td>
		                                
		                               <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

		                                <?php  } ?>

		                              </tr>    

		                             </tbody>

		                         </table>

                             </div>   

                         </div> 
 
              </div>

           <div class="col-lg-12">

                     <div class="form-group">

                    <label>Other Attachments:</label>

                    <br>

               

               	     <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">
                                  <th></th>

                                  <th>#</th>
                                   
                                   <th>Name</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>
                                <?php
                                $sl = 1;
                               
                                $cmothinf = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalscothi`  WHERE `select_id`='$id' AND `srch_id`='$serhid'");

                                $count_othi = mysqli_num_rows($cmothinf);

                                if ($count_othi > 0) {

                               while ($getothi = mysqli_fetch_object($cmothinf)) {
                              ?>            
                              <tbody>

                              <tr>
                               <?php $chkcntcmpo= $getothi->upothr_chkv; ?>
                               <input type="hidden" name="othid[]" id="othid" value="<?php echo $getothi->id; ?>">

                              <td>
                              	<input type="checkbox" id="upothr_chkv" name="upothr_chkv<?php echo  $sl; ?>" class="check" value="" <?php if($chkcntcmpo== 1){ echo 'checked';} ?> ></td>

                              <td><?php echo $sl; ?></td>

                              <td><?php echo $getothi->othernm; ?></td>

                              <td><strong><a href="dwjvclntcothrimfor.php?id=<?php echo $getothi->id; ?>&&download_file=<?php echo $getothi->othruplds; ?>"><?php echo $getothi->othruplds; ?></a></strong></td>

                              </tr>    

                             </tbody>

                            <?php $sl++; } } else { ?>

                            <tbody>

                              <tr>

                              <td colspan="4" style="text-align: center;"><strong>No Records Found</strong></td>

                            </tr>

                            </tbody>

                          <?php } ?>


                         </table>


                    </div>

       </div>
          
              <div class="col-lg-12">
              	
              	<legend><h5><b style="color: #148c98;">Manapower Details</b></h5></legend>

              	<div class="form-group">
              		
                  <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">
                                  <th></th>

                                  <th>#</th>
                                 
                                  <th>Name</th>

                                  <th>Designation</th>

                                  <th>Attachments Of CV</th>
                                   
                                </tr>

                              </thead>
                                <?php
                                $sl = 1;
                                  
                                $mndtlqr = mysqli_query($con, "SELECT * FROM `tend_jv_cllient_finalsmndtl` WHERE `mselect_id`='$id' AND `srch_id`='$serhid'");
                                $count_mndt = mysqli_num_rows($mndtlqr);

                                if ($count_mndt > 0) {
                               while ($getmndtls = mysqli_fetch_object($mndtlqr)) {
                              ?>            
                          <tbody>

                          <tr>
                          	<?php $chkbvmnpan= $getmndtls->md_upchkv; ?>

                        <input type="hidden" name="mnpwaid[]" id="mnpwaid" value="<?php echo $getmndtls->id; ?>">

                          <td><input type="checkbox" id="md_upchkv" name="md_upchkv<?php echo $sl; ?>"  value="" <?php if($chkbvmnpan == 1){echo 'checked';} ?> ></td>

                          <td><?php echo $sl; ?></td>

                          <td><?php echo $getmndtls->mpdname;  ?></td>

                          <td><?php echo $getmndtls->mpdesgn;  ?></td>

                          <td><strong><a href="dwjvclntmnpdtl.php?id=<?php echo $getmndtls->id; ?>&&download_file=<?php echo $getmndtls->mnpd_upld; ?>"><?php echo $getmndtls->mnpd_upld; ?></a></strong></td>

                          </tr>       

                         </tbody>
                         
                        <?php $sl++; } } else { ?>

                        <tbody>

                          <tr>

                          <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                        </tbody>

                      <?php } ?>

                      </table>

              	</div>

              </div>

              <div class="col-lg-12">

              	<legend><h5><b style="color: #148c98;">Credential Details</b></h5></legend>

              	<div class="form-group">

              		   <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">
                                  <th></th>

                                  <th>#</th>

                                  <th>Segement</th>

                                  <th>Experience cert</th>

                                  <th>Work Order</th>

                                </tr>

                              </thead>

                                <?php
                              
                                $sl = 1;
                                $crdtlsqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalscrdtl` WHERE `select_id`='$id' AND `srch_id`='$serhid'");
                               
                                $count_crdtl = mysqli_num_rows($crdtlsqury);

                                if ($count_crdtl > 0) {
                               while ($getcrdtl = mysqli_fetch_object($crdtlsqury)) {
                              ?> 

                              <tbody> 

                              <tr>
                              	<?php $chkvcrdex= $getcrdtl->crddtls_chkv; ?>

                               <input type="hidden" name="crdeaid[]" id="crdeaid" value=<?php echo $getcrdtl->id; ?> >

                             <td><input type="checkbox" id="crddtls_chkv" name="crddtls_chkv<?php echo $sl; ?>" value="" <?php if($chkvcrdex== 1){ echo 'checked';}  ?> ></td>
                             
                             <td><?php echo $sl; ?></td>

                             <td><?php echo $getcrdtl->csegment; ?></td>
                             
                              <td><strong><a href="dwjvclntcexpcrtf.php?id=<?php echo $getcrdtl->id; ?>&&download_file=<?php echo $getcrdtl->expupld; ?>"><?php echo $getcrdtl->expupld; ?></a></strong></td>

                              <td><strong><a href="dwjvclntcwrkodr.php?id=<?php echo $getcrdtl->id; ?>&&download_file=<?php echo $getcrdtl->wrkupld; ?>"><?php echo $getcrdtl->wrkupld; ?></a></strong></td>

                              </tr>  

                             </tbody>

                            <?php $sl++; } } else { ?>

                            <tbody>

                              <tr>

                              <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                            </tbody>

                          <?php } ?>

                        </table>

              	   </div>

              </div>

              <div class="col-lg-12"> 

              	<legend><h5><b style="color: #148c98;">Financial Details</b></h5></legend>
                  
                       <div class="col-lg-4">

                         <label>Balance Sheet:</label>

                          <div class="form-group">

                            <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">

                                  <th></th>

                                  <th>#</th>
                                  
                                  <th>Financial Year</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>
                              <?php
                                
                                $sl = 1;
                                $finblsqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsbals` WHERE `select_id`='$id' AND `srch_id`='$serhid'");
                                $cntbls = mysqli_num_rows($finblsqury);

                                if ($cntbls > 0) {
                               while ($getfbls = mysqli_fetch_object($finblsqury)) {
                              ?>            
                              <tbody> 

                              <tr>
                              	<?php $chkblsh= $getfbls->bls_attchkv;?>
                               <input type="hidden" name="blncstid[]" id="blncstid" value=<?php echo $getfbls->id; ?> >
                              <td><input type="checkbox" id="bls_attchkv" name="bls_attchkv<?php echo $sl; ?>" value="" <?php if($chkblsh== 1){echo 'checked';} ?> ></td>

                              <td><?php echo $sl; ?></td>

                              <td><?php echo $getfbls->blns_year; ?></td>

                              <td><strong><a href="dwjvclntfbls.php?id=<?php echo $getfbls->id; ?>&&download_file=<?php echo $getfbls->balsupld; ?>"><?php echo $getfbls->balsupld; ?></a></strong></td>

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

                      <div class="col-lg-4">

                         <label>Income Tax Return:</label>

                         <div class="form-group">

                           <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">
                                  <th></th>

                                  <th>#</th>
                                   
                                   <th>Financial Year</th> 

                                  <th>Attachments:</th>

                                </tr>

                              </thead>
                              <?php
                               
                                $sl = 1;
                                $fintrqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsincomt` WHERE `select_id`='$id' AND `srch_id`='$serhid'");
                                $cntitr = mysqli_num_rows($fintrqury);

                                if ($cntitr > 0) {
                               while ($getinctr = mysqli_fetch_object($fintrqury)) {
                              ?>            
                              <tbody>

                              <tr>
                              	<?php $chkvintskrtn= $getinctr->itr_attchkv; ?>
                               <input type="hidden" name="intrid[]" id="intrid" value="<?php echo $getinctr->id; ?>">
                              <td><input type="checkbox" id="itr_attchkv" name="itr_attchkv<?php echo $sl; ?>" value="" <?php if($chkvintskrtn == 1){ echo 'checked';} ?> ></td>

                              <td><?php echo $sl; ?></td>
                              
                              <td><?php echo $getinctr->inctskyr; ?></td>

                              <td><strong><a href="dwjvclntfitrt.php?id=<?php echo $getinctr->id; ?>&&download_file=<?php echo $getinctr->inctskupld; ?>"><?php echo $getinctr->inctskupld; ?></a></strong></td>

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

                     <div class="col-lg-4">

                        <label>Credit Limit:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">

                                  <th></th>

                                  <th>#</th>

                                  <th>Financial Year</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>
                              <?php
                              
                                $sl = 1;
                                $fcrdlqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalscreditl` WHERE `select_id`='$id' AND `srch_id`='$serhid'");
                                $cntclm = mysqli_num_rows($fcrdlqury);
                                if ($cntclm > 0) {
                               while ($getcrdlmt = mysqli_fetch_object($fcrdlqury)) {
                              ?>            
                              <tbody> 

                              <tr>
                              	<?php $chkbcrdlmt= $getcrdlmt->crd_attchkv; ?>

                              <input type="hidden" name="crdlmtid[]" id="crdlmtid" value=<?php echo $getcrdlmt->id; ?> >
                              <td><input type="checkbox" id="crd_attchkv" name="crd_attchkv<?php echo $sl; ?>" value="" <?php if($chkbcrdlmt== 1){ echo 'checked'; } ?> ></td>

                              <td><?php echo $sl; ?></td>

                              <td><?php echo $getcrdlmt->clmtyear; ?></td>

                              <td><strong><a href="dwjvclntfcrdlm.php?id=<?php echo $getcrdlmt->id; ?>&&download_file=<?php echo $getcrdlmt->crdlimup; ?>"><?php echo $getcrdlmt->crdlimup; ?></a></strong></td>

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
                
                <div class="col-lg-12">  
                       <div class="col-lg-4">

                        <label>Cash Credit Limit:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>
                                <tr style="color: #900c09;">

                                  <th></th>

                                  <th>#</th>

                                  <th>Financial Year</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>

                              <?php
                               
                                $sl = 1;
                                $fcclmqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalscshclm` WHERE `select_id`='$id' AND `srch_id`='$serhid'");
                                $cntcclm = mysqli_num_rows($fcclmqury);
                                if ($cntcclm > 0) {
                               while ($getcclmt = mysqli_fetch_object($fcclmqury)) {
                              ?>  

                              <tbody> 

                              <tr>
                              	<?php $chkcshcrd= $getcclmt->ccl_attchkv; ?>

                               <input type="hidden" name="cshcrdid[]" id="cshcrdid" value="<?php echo $getcclmt->id; ?>" >

                              <td><input type="checkbox" id="ccl_attchkv" name="ccl_attchkv<?php echo $sl; ?>" value="" <?php if($chkcshcrd== 1){ echo 'checked'; } ?> ></td>

                              <td><?php echo $sl; ?></td>

                              <td><?php echo $getcclmt->cshlmyear; ?></td>
                              
                              <td><strong><a href="dwjvclntfcshclim.php?id=<?php echo $getcclmt->id; ?>&&download_file=<?php echo $getcclmt->ccrdlupl; ?>"><?php echo $getcclmt->ccrdlupl; ?></a></strong></td>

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
              	
              	    <div class="col-lg-4">

                        <label>Sovency Certificate Limit:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">

                                  <th></th>

                                  <th>#</th>
                                 
                                  <th>Financial Year</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>
                              <?php
                              
                                $sl = 1;
                                $fsclmqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsvcrtlm` WHERE `select_id`='$id' AND `srch_id`='$serhid'");
                                $cntsclm = mysqli_num_rows($fsclmqury);
                                if ($cntsclm > 0) {
                               while ($getsclmt = mysqli_fetch_object($fsclmqury)) {
                              ?>            
                              <tbody>  

                              <tr>
                              	<?php $chkvsclv= $getsclmt->scl_attchkv; ?>

                              <input type="hidden" name="sclid[]" id="sclid" value="<?php echo $getsclmt->id; ?>">

                              <td><input type="checkbox" id="scl_attchkv" name="scl_attchkv<?php echo $sl; ?>" value="" <?php if($chkvsclv == 1){ echo 'checked';}  ?>></td>

                              <td><?php echo $sl; ?></td>

                              <td><?php echo $getsclmt->scvlyear; ?></td>

                              <td><strong><a href="dwjvclntfsvclm.php?id=<?php echo $getsclmt->id; ?>&&download_file=<?php echo $getsclmt->svclupld; ?>"><?php echo $getsclmt->svclupld; ?></a></strong></td>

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
                 
                    <div class="col-lg-4">

                        <label>Turnover Summary Sheet:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>
                                <tr style="color: #900c09;">

                                  <th></th>

                                  <th>#</th>

                                   <th>Financial Year</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>
                              <?php
                              
                                $sl = 1;
                                $ftsshqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsturnos` WHERE `select_id`='$id' AND `srch_id`='$serhid'");
                                $cntsht = mysqli_num_rows($ftsshqury);
                                if ($cntsht > 0) {
                               while ($getsht = mysqli_fetch_object($ftsshqury)) {
                              ?>  

                              <tbody>  

                              <tr>
                               <?php $chktunosv= $getsht->tos_attchkv; ?>
                              
                              <input type="hidden" name="tnosid[]" id="tnosid" value=<?php echo $getsht->id; ?> >

                              <td><input type="checkbox" name="tos_attchkv<?php echo $sl; ?>" id="tos_attchkv" value="" <?php if($chktunosv == 1){ echo 'checked';} ?> ></td>

                                <td><?php echo $sl; ?></td>

                                <td><?php echo $getsht->tnsfyear; ?></td>
                        
                              <td><strong><a href="dwjvclntftsht.php?id=<?php echo $getsht->id; ?>&&download_file=<?php echo $getsht->turnovupld; ?>"><?php echo $getsht->turnovupld; ?></a></strong></td>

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
             
             <div class="col-lg-12">

                     <div class="col-lg-4">

                        <label>Net Worth:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">
                                  <th></th>

                                  <th>#</th>

                                   <th>Financial Year</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>

                              <?php
                                
                                $sl = 1;
                                $ftsshtqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsnetwrth` WHERE `select_id`='$id' AND `srch_id`='$serhid'");
                                $cnttsysh = mysqli_num_rows($ftsshtqury);
                                if ($cnttsysh > 0) {
                               while ($gettsysh = mysqli_fetch_object($ftsshtqury)) {
                              ?>            
                              <tbody>

                              <tr>
                              	<?php $chkvlnetwt= $gettsysh->nw_attchkv; ?>
                              	<input type="hidden" name="ntwrtid[]" id="ntwrtid" value="<?php echo $gettsysh->id; ?>">
                              <td><input type="checkbox" name="nw_attchkv<?php echo $sl; ?>" id="nw_attchkv" value="" <?php if($chkvlnetwt==1){ echo 'checked';} ?> ></td>

                              <td><?php echo $sl; ?></td>

                              <td><?php echo $gettsysh->ntwfyear; ?></td>

                              <td><strong><a href="dwjvclntfnetwth.php?id=<?php echo $gettsysh->id; ?>&&download_file=<?php echo $gettsysh->netwrtupld; ?>"><?php echo $gettsysh->netwrtupld; ?></a></strong></td>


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

                  <div class="col-lg-4">

                        <label>Working Capital:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">
                                  
                                  <th></th>

                                  <th>#</th>
                                  
                                   <th>Financial Year</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>

                              <?php
                               
                                $sl = 1;
                                $fwrkcqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalswrkcpt` WHERE `select_id`='$id' AND `srch_id`='$serhid'");
                                $cntwrkc = mysqli_num_rows($fwrkcqury);
                                if ($cntwrkc > 0) {
                               while ($getwrkcptl = mysqli_fetch_object($fwrkcqury)) {
                              ?>            
                              <tbody>     

                              <tr>
                                <?php $chkvwrkc= $getwrkcptl->wrc_attchkv; ?>

                                <input type="hidden" name="wrcid[]" id="wrcid" value="<?php echo $getwrkcptl->id; ?>">
                              <td><input type="checkbox" name="wrc_attchkv<?php echo $sl; ?>" id="wrc_attchkv" value="" <?php if($chkvwrkc == 1){ echo 'checked';} ?> ></td>

                              <td><?php echo $sl; ?></td>
                             
                               <td><?php echo $getwrkcptl->wcfyear; ?></td>
                              
                              <td><strong><a href="dwjvclntfwrkcptl.php?id=<?php echo $getwrkcptl->id; ?>&&download_file=<?php echo $getwrkcptl->wrkcupld; ?>"><?php echo $getwrkcptl->wrkcupld; ?></a></strong></td>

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
 <div class="col-lg-12" id="userins">
   <input type="submit" name="userins"  value="Submit" class="btn btn-success btn-md" style="float: right;">
</div>
</form>

<?php

	}
?>
