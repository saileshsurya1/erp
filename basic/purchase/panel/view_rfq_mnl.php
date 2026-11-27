<?php  require_once('../../auth.php');
   require_once('../../config.php'); 
   require_once '../../new_header.php';
?>

      <title>View Details: Suryam Group</title>
 
      <div id="wrapper">
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h5 class="alert-success fw-bolder p-3 text-center">
                        View Details
                     
                  <span class="pull-right">
                     <a href="#" onclick="location.href = document.referrer; return false;"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                  </span>
                  </h5>
                  </div>
               </div>

               <div class="row">
                  <!-- Body Starts Here --> 
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <?php 
                     $rfq_no = $_GET['rfq_no'];
                     
                     $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`pname`,z.`fullname`, a.prj_type as `ptype`, o.`organisation` as orgnm FROM `prj_rfq` x,`prj_project` y,`mstr_emp` z,`mstr_rate_rqst_type` a,  `prj_organisation` o WHERE x.`prjct_cntct_prsn_id` =z.`id` AND x.`prj_type`= a.`id` AND x.`prj_id`=y.`id` AND y.`ptype_org`=o.`id` AND x.`rfq_no`='$rfq_no'"); 
                     
                     $fetchs = mysqli_fetch_object($sql_fetchs);  ?>
                     <h5 class="fw-bolder border-bottom">RFQ Details info:-</h5>
                     <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                           <!-- <thead> -->
                           <tr>
                              <th>RFQ No</th>
                              <td colspan="3">
                                 <?php echo $fetchs->rfq_no;  ?>
                                 <input type="hidden" name="rfq_no" id="rfq_no" value="<?php echo $fetchs->rfq_no; ?>">
                              </td>
                              <th>RFQ Date</th>
                              <td colspan="3">
                                 <?php 
                                    $dt=new DateTime($fetchs->created_on);
                                    
                                    echo $dt->format('d/m/Y'); 
                                    ?>
                              </td>
                              <th>Organisation</th>
                              <td colspan="3">
                                 <?php 
                                    
                                    
                                   echo $fetchs->orgnm; 
                                    ?>
                              </td>
                           </tr>
                           <!--  </thead> -->
                           <tr>
                              <th>Project Type</th>
                              <td colspan="5">
                                 <?php echo $fetchs->ptype;  ?>
                                 <input type="hidden" name="prj_type" id="prj_type" value="<?php echo $fetchs->prj_type; ?>">
                              </td>
                              <th>Project Name</th>
                              <td colspan="5">
                                 <?php echo $fetchs->pname;  ?>
                                 <input type="hidden" name="prj_id" id="prj_id" value="<?php echo $fetchs->prj_id; ?>">
                              </td>
                           </tr>
                           <tr>
                              <th>Sub Project Name</th>
                              <td colspan="5">
                                 <?php $out = array();
       
        $sprjcts = explode(',',$fetchs->sp_id);
        foreach($sprjcts as $sprjct){
          $sqlp = mysqli_query($con, "SELECT  `spname` FROM `prj_subproject` WHERE status= '1' AND `id` = '$sprjct'");
          $resp = mysqli_fetch_object($sqlp);          
          array_push($out, $resp->spname);
      } 
      $sub_prjct = implode(',',$out);
      echo $sub_prjct;  ?>
                                 
                              </td>
                              <th>Supply Location</th>
                              <td colspan="5"><?php echo $fetchs->sup_loc;  ?></td>
                           </tr>
                           <tr>
                              <th>Project Contact</th>
                              <td colspan="5">
                                 <?php echo $fetchs->fullname;?>
                                 <input type="hidden" name="project_contact" id="project_contact" value="<?php echo $fetchs->prjct_cntct_prsn_id; ?>">
                              </td>
                              <th>Phone No</th>
                              <td colspan="5">
                                 <?php echo $fetchs->prjct_conact_no; ?>
                                 <input type="hidden" name="phone_no" id="phone_no" value="<?php echo $fetchs->prjct_conact_no; ?>"> 
                              </td>
                           </tr>
                           <tr>
                              <td colspan="12">
                              </td>
                           </tr>
                           <tr class="bg-dark">
                              <th>Sl. No</th>
                              <th colspan="4">Materials</th>
                              <th colspan="4">Specification</th>
                              <th colspan="3">Qty</th>
                           </tr>
                           <?php 
                              $rfqid = $_GET['rfq_no'];
                              

                                $sql_fetchm = mysqli_query($con,"SELECT x.*,y.`material_name`, y.`uom` FROM `prj_item_req_all` x,`prj_material` y,`prj_rfq` z WHERE x.`unique_id`=z.`unique_id`  AND z.`rfq_no` = '$rfqid'  AND x.`material_id` =y.`id`");

                                $j = 1;
                              
                              while($show = mysqli_fetch_object($sql_fetchm)){
                              
                              ?>
                           <tr>
                              <td><?php echo $j;?></td>
                              <td colspan="4">
                                 <?php echo $show->material_name;?>
                                 <input type="hidden" name="matid[]" id="matid" value="<?php echo $show->material_id;?>">
                              </td>
                              <td colspan="4">
                                 <?php echo stripcslashes($show->spec);?>
                              </td>
                              <td colspan="3">
                                 <div class="input-group">
                                    <input type="text" name="qty[]" id="qty" class="form-control" placeholder="Enter Quantity" value="<?php echo $show->qty;?>" onkeyup="return getValues()" required readonly>
                                    <span class="input-group-addon"><?php echo $show->uom;?></span>
                                 </div>
                              </td>
                           </tr>
                           <?php $j++; } ?>
                        </table>
                     </div>
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h5>List of Supplier Mail Id</h5>
                     </div>
                     <?php if(isset($_GET['rfq_no'])) {
                        $rfq_no = $_GET['rfq_no'];

                        $mail_qry = mysqli_query($con, "SELECT x.*, z.`supplier_mail` FROM `prj_rfq_supl_mail` x,`prj_rfq` y, `pur_supplier` z WHERE x.`unique_id`=y.`unique_id` AND x.`supl_id` = z.`id` AND y.`rfq_no`=".$rfq_no);
                        
                        
                        
                        while($mailftch = mysqli_fetch_object($mail_qry)){
                        
                        ?>
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-4">
                           <div class="form-group"> 
                              
                              <input type="text" class="form-control" value="<?php echo $mailftch->supplier_mail;  ?>" readonly autocomplete="off">
                           </div>
                        </div>
                        <!--<div class="col-lg-4">
                           <div class="form-group"> 
                              <label for="expctd_arrvl_date">CC</label>
                              <input type="text" class="form-control" value="<?php echo $mailftch->cc_mail_id;  ?>" readonly autocomplete="off">
                           </div>
                        </div>
                        <div class="col-lg-4">
                           <div class="form-group"> 
                              <label for="expctd_arrvl_date">BCC</label>
                              <input type="text" class="form-control" value="<?php echo $mailftch->bcc_mail_id;  ?>" readonly autocomplete="off">
                           </div>
                        </div>-->
                     </div>
                     <?php } }?> 
                  </div>
               </div>
            </section>
         </div>     
      </div>
<?php require_once('../../new_footer.php'); ?>