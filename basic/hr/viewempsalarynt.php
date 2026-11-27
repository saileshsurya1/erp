<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
   $id= $_GET['id'];
   
   ?>
<?php require_once('../new_header.php'); ?>
<title>View Details: Suryam Group</title>
   <style>
      .table-responsive {
      overflow: scroll;
      height: 40em;
      }
      .table-responsive th {
      position: sticky;
      top: 0;
      white-space: nowrap;
      }
      thead tr th {
      background-color:#a2fc8b;
      padding: 10px 40px;
      z-index: 10;
      }
      .table-responsive td, .table-responsive th {      
      white-space: nowrap;
      }
      .table-responsive tfoot td {
      position: sticky;
      bottom: 0;
      white-space: nowrap;
      background: #d43f3a;
      font-weight: 600;
      color: #fff;
      }
   </style>
   
   <div id="page-wrapper">
      <section class="top-sec">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <h4 class="alert-success p-3">View Details</h4>
               <div class="list_icon text-right mb-2">
                  <a href="download_csv_report.php?id=<?php echo $id;?>" class="btn btn-warning btn-xs fw-bolder">Download CSV</a>
                  <a onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
               </div>

            </div>
         </div>

   
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <!-- Body Starts Here -->   
               <legend>
                  <h5><b> Employee Salary Info:-</b></h5>
               </legend>

               <div class="panel panel-default">
               <!-- /.panel-heading -->                            
                  <div class="panel-body" style="padding:0;">
                     <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                           <thead>
                              <tr class="stickones" style="background-color:#a2fc8b;">
                                 <th scope="col">Sl. No</th>
                                 <th scope="col">REQ. ID</th>
                                 <th scope="col">EMPLOYEE NAME</th>
                                 <th scope="col">EMP ID</th>
                                 <th scope="col">ORGANISATION</th>
                                 <th scope="col">LOCATION</th>
                                 <th scope="col">DEPARTMENT</th>
                                 <th scope="col">GRADE</th>
                                 <th scope="col">CONSOL</th>
                                 <th scope="col">PF</th>
                                 <th scope="col">ESI</th>
                                 <th scope="col">CTC</th>
                                 <th scope="col">PAY DAYS</th>
                                 <th scope="col">ARR. PAY DAYS</th>
                            <th scope="col">CTC PAY</th>
                            <th scope="col">ARR. CTC PAY</th>
                                 <th scope="col">BASIC</th>
                                 <th scope="col">HRA</th>
                                 <th scope="col">CA</th>
                                 <th scope="col">MA</th>
                                 <th scope="col">INCENTIVE</th>
                                 <th scope="col">SP</th>
                                 <th scope="col">GROSS</th>
                                 <th scope="col">ESI EMYE</th>
                                 <th scope="col">EPF EMYE</th>
                                 <th scope="col">ESI EMPR</th>
                                 <th scope="col">EPF EMPR</th>
                                 <th scope="col">S. ADV</th>
                                 <th scope="col">L. ADV</th>
                                 <th scope="col">AST FIN</th>
                                 <?php $result1 = mysqli_query($con,"SELECT y.* FROM `hr_employee_total_deduction` x, `hr_mstr_deductions` y WHERE x.`req_id` = '$id' AND x.`meta_key` = y.`id` ");
                                    while($fetch1=mysqli_fetch_object($result1))
                                    
                                    { echo '<th scope="col">'. $fetch1->deduction_type .'</th>';
                                    
                                    
                                    
                                    }                            ?>
                                 <th scope="col">NET SAL</th>
                            <th scope="col">FDA</th>
                            <th scope="col">NET PAY</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php
                                 $viewquery = mysqli_query($con, "SELECT * FROM `hr_employee_salary_report` WHERE `unique_id` = '$id'");
                                 
                                   $i = 1;
                                 
                                   while ($fetchview =mysqli_fetch_object($viewquery)) {

                                    if($fetchview->arrear_day=='0.00'){ 
                           ?> <tr><?php }else{?>                          
                                    
                                <tr  class="openpomodal" data-toggle="modal" data-target="#poopenmodal"  data-rowid="<?php echo $fetchview->id;?>" style="cursor: pointer;">                                  
                              <?php }?> 
                                 <td><?php echo $i; ?></td>
                                 <td>
                                    <?php 
                                       if (isset($fetchview->req_id)){ 
                                       
                                         echo $fetchview->req_id; 
                                       
                                       } ?>
                                 </td>
                                 <td>
                                    <?php 
                                       if (isset($fetchview->emp_id)){
                                       
                                         $query5 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$fetchview->emp_id'");
                                       
                                         $exp5 = mysqli_fetch_object($query5);
                                       
                                         echo $exp5->fullname;                                      
                                       
                                       } ?>
                                 </td>
                                 <td>
                                    <?php 
                                       if (isset($fetchview->employ_id)){ 
                                       
                                         echo $fetchview->employ_id; 
                                       
                                       } ?>
                                 </td>
                                 <td>
                                    <?php
                                       $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetchview->org_nm'");
                                       
                                          $ftporg= mysqli_fetch_object($orgp);                                      
                                       
                                          echo $ftporg->organisation; 
                                       
                                        ?>
                                 </td>
                                 <td>
                                    <?php $locp= mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$fetchview->location_id'");
                                       $ftploc= mysqli_fetch_object($locp);                                      
                                       
                                       echo $ftploc->lname; 
                                       
                                       ?>
                                 </td>
                                 <td>
                                    <?php $dept= mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$fetchview->department_id'");
                                       $ftdept= mysqli_fetch_object($dept);                                      
                                       echo $ftdept->dept_name; 
                                    ?>
                                  </td>
                                 <td>
                                    <?php echo $fetchview->grade;?>
                                 </td>
                                 <td>
                                    <?php if (isset($fetchview->console)) { 
                                       echo $fetchview->console; 
                                       
                                       } 
                                       
                                       ?>
                                 </td>
                                 <td>
                                    <?php if (isset($fetchview->epfappli)) { 
                                       echo $fetchview->epfappli; 
                                       
                                       } 
                                       
                                       ?>
                                 </td>
                                 <td>
                                    <?php if (isset($fetchview->esi)) { 
                                       echo $fetchview->esi; 
                                       
                                       } 
                                       
                                       ?>
                                 </td>
                                 <td align="right">
                                    <?php echo $fetchview->ctc;?>
                                 </td>
                                 <td align="right"><?php echo $fetchview->pay_days;?></td>
                                  <td align="right"><?php echo $fetchview->arrear_day;?></td>
                                  <td align="right"><?php echo $fetchview->ctc_pay;?></td>
                                  <td align="right"><?php echo $fetchview->arrear_ctc_pay;?></td>
                                  <td align="right"><?php echo $fetchview->basic_pay;?></td>
                                  <td align="right"><?php echo $fetchview->hra_pay;?></td>                                  
                                  <td align="right"><?php echo $fetchview->ca_pay;?></td>
                                  <td align="right"><?php echo $fetchview->ma_pay;?></td>
                                  <td align="right"><?php echo $fetchview->inc_pay;?></td>
                                  <td align="right"><?php echo $fetchview->sp_pay;?></td>
                                  <td align="right"><?php echo $fetchview->gross_pay;?></td>                                  
                                  <td align="right"><?php echo $fetchview->esi_emye_pay;?></td>
                                  <td align="right"><?php echo $fetchview->epf_pay;?></td>
                                  <td align="right"><?php echo $fetchview->esi_empr_pay;?></td>
                                  <td align="right"><?php echo $fetchview->epf_pay;?></td>
                                  <td align="right"><?php echo $fetchview->s_adv;?></td>                                  
                                  <td align="right"><?php echo $fetchview->l_adv;?></td>
                                  <td align="right"><?php echo $fetchview->ast_fin;?></td>
                                 <?php $result1 = mysqli_query($con,"SELECT x.* FROM `hr_employee_total_deduction` x, `hr_mstr_deductions` y WHERE x.`req_id` = '$id' AND y.`status` = '1' AND x.`meta_key` = y.`id` ");
                                    while($fetch1=mysqli_fetch_object($result1))
                                    
                                    {
                                    
                                    $result2 = mysqli_query($con,"SELECT * FROM `hr_employee_salary_deduction` WHERE `req_id` = '$id' AND `emp_id` = '$fetchview->emp_id' AND `meta_key` = '$fetch1->meta_key' "); 
                                    
                                    $count1 = mysqli_num_rows($result2); 
                                    
                                    if($count1 > 0) {                                 
                                    
                                    $fetch2=mysqli_fetch_object($result2);
                                    
                                    echo '<td align="right">'.$fetch2->meta_value.'</td>';
                                    
                                    } else{ echo '<td align="right">0.00</td>';} }     ?>                           
                                 <td align="right"><?php echo $fetchview->net;?></td>
                                  <td align="right"><?php echo $fetchview->fooding_pay;?></td> 
                                  <td align="right"><?php echo $fetchview->net_pay;?></td>
                                 <?php 
                                    $mnth= mysqli_query($con, "SELECT `month` FROM `hr_employee_salary_processing` WHERE `id`='$fetchview->unique_id'");
                                    
                                         $ftmnth= mysqli_fetch_object($mnth);
                                    
                                         $result5 = mysqli_query($con,"SELECT y.* FROM `fin_payment_entry` x, `fin_payment_entry_sal_pro` y WHERE y.`orgname` = '$fetchview->org_nm' AND y.`location` = '$fetchview->location_id' AND y.`month` = '$ftmnth->month' AND y.`benif_acc`='$fetchview->emp_id' AND x.`id` = y.`payent_id` AND x.`pay_approval_stat`='2'");
                                    
                                         $count2 = mysqli_num_rows($result5); 
                                    
                                    if($count2 > 0) {   echo '<td>PAID</td>'; } else { echo '<td>UNPAID</td>'; } ?>                                                           
                              </tr>
                              <?php
                                 $i++; 
                                 
                                 }?>
                           </tbody>
                           <tfoot>
                              <tr>
                                 <td colspan="11"></td>
                                 <?php $result3 = mysqli_query($con,"SELECT * FROM `hr_employee_salary_processing` WHERE `id` = '$id' ");
                                    $fetch3=mysqli_fetch_object($result3);
                                    
                                    ?>
                                 <td align="right"><?php echo $fetch3->total_ctc;?></td>
                                 <td></td>
                                 <td></td>
                                 
                                 <td align="right"><?php echo $fetch3->total_ctc_pay;?></td>
<td align="right"><?php echo $fetch3->total_ctc_arrear_pay;?></td>
                                 <td align="right"><?php echo $fetch3->total_basic;?></td>
                                 <td align="right"><?php echo $fetch3->total_hra;?></td>
                                 <td align="right"><?php echo $fetch3->total_ca;?></td>
                                 <td align="right"><?php echo $fetch3->total_ma;?></td>
                                 <td align="right"><?php echo $fetch3->total_inc;?></td>
                                 <td align="right"><?php echo $fetch3->total_sp;?></td>
                                 <td align="right"><?php echo $fetch3->total_gross;?></td>
                                 <td align="right"><?php echo $fetch3->total_esi_emye;?></td>
                                 <td align="right"><?php echo $fetch3->total_epf;?></td>
                                 <td align="right"><?php echo $fetch3->total_esi_empr;?></td>
                                 <td align="right"><?php echo $fetch3->total_epf;?></td>
                                 <td align="right"><?php echo $fetch3->total_s_adv;?></td>
                                 <td align="right"><?php echo $fetch3->total_l_adv;?></td>
                                 <td align="right"><?php echo $fetch3->total_ast_fin;?></td>
                                 <?php  
                                    $result4 = mysqli_query($con,"SELECT * FROM `hr_employee_total_deduction` WHERE `req_id` = '$id' ");
                                    
                                          while($fetch4=mysqli_fetch_object($result4))
                                    
                                          {  echo '<td align="right">'.$fetch4->meta_value.'</td>';    
                                    
                                          } 
                                    
                                    ?>
                                 <td align="right"><?php echo $fetch3->total_net;?></td>
<td align="right"><?php echo $fetch3->total_fooding;?></td>
<td align="right"><?php echo $fetch3->total_net_pay;?></td>
                              </tr>
                           </tfoot>
                        </table>
                     </div>
                    <!--table-responsive --> 
                     <table class="table table-striped"  style="table-layout: auto; width: 100%" border='2'>
                        <thead>
                           <tr>
                              <th style="background-color:#b49d12a3;">Sl.No</th>
                              <th style="background-color:#b49d12a3;">Date</th>
                              <th style="background-color:#b49d12a3;">Message</th>
                              <th style="background-color:#b49d12a3;">Approved By</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php $ft_qry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `hr_approv_updates` x,`mstr_emp` y WHERE x.`updt_by_id` = y.`id` AND x.`unique_id`=".$id." ORDER BY `id` ASC");
                              $k =1;
                              
                              while($ftch = mysqli_fetch_object($ft_qry)) {?>
                           <tr>
                              <td><?php echo $k; ?></td>
                              <td><?php echo $ftch->updt_dt; ?></td>
                              <td ><?php $str = $ftch->up_msg; 
                                 echo wordwrap($str,50,"<br>\n");?></td>
                              <td><?php echo $ftch->fullname; ?></td>
                           </tr>
                           <?php $k++;}?>
                        </tbody>
                     </table>                           
                  </div>
               <!-- /.panel-body -->
              </div>
            </div>     
         </div>
      </section>
   </div>
   <div class="modal fade" id="poopenmodal" tabindex="-1" role="dialog">

               <div class="modal-dialog modal-lg">

                  <div class="modal-content">

                     <div class="modal-header">

                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                        

                     </div>

                     <div class="modal-body">

                     </div>

                     

                  </div>

                  <!-- /.modal-content -->

               </div>

         <!-- /.modal-dialog -->

      </div>

      <script type="text/javascript">

         $('.openpomodal').on('click',function() {

           var rowId = $(this).data("rowid");

            $.ajax({

                 type: 'POST',

                 url: "<?php echo SITE_URL; ?>/basic/hr/salreportdetail.php",

                 data: { rid : rowId },

                 cache: false,

                 success: function(html){

                   $("#poopenmodal").find(".modal-body").empty();

                   $("#poopenmodal").find(".modal-body").append(html);

               }

             });

         });

      </script>
   <?php require_once('../new_footer.php'); ?>






 



 


 


 


 


 


 
 

 

 
