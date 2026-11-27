<?php
    require_once('../../auth.php'); 
    require_once('../../config.php');
    date_default_timezone_set("Asia/Kolkata");
    require_once '../../new_header.php' ;
?>
<?php    
   $id= $_GET['id'];//-----------Fetching Request id from loan advance statement.
    $query = mysqli_query($con, "SELECT x.`req_id`,x.`l_amount`, x.`loan_id`, x.`loan_date`, y.`fullname`, z.`approved_amount`, z.`emi`, z.`tenure`, p.organisation, k.dept_name, l.lname FROM  `hr_advanceloan_request` x, `mstr_emp` y, `hr_advanceloan_cheque_details` z,`prj_organisation` p,`hr_department` k,`hr_location` l WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = y.`id` AND x.org_id=p.id AND x.department_id=k.id AND x.location_id=l.id  AND x.`loan_id` != '' AND x.`req_id` = '$id'");
    $fetch =mysqli_fetch_object($query);
//-------------------------Fetching Loan Detals.
?>

    <div id="page-wrapper">
      <section class="top-sec">
          <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">Monthly EMI Details
                 <span class="float-right list_icon mt-1">
                     <a href="" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
           </div>
         </div>
        <div class="row">      
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel panel-default">
                   <div class="panel-heading clearfix p-1 bg-dark">
                      <div class="pull-left">
                         <div class="nav nav-pills">
                            <h5 class="fw-bolder">EMI DETAILS:-</h5>
                         </div>
                     </div>
                      <div class="panel-title pull-right p-0">
                          <div class="list_icon text-right">
                             <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                             <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexcel_all_selected()" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a>
                          </div>
                      </div>
                  </div>
                  <div class="panel-body">
                     <div class="panel-group" id="accordion">
                        <div class="panel panel-default">
                           <div class="panel-heading">
                              <h4 class="panel-title">
                                 <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i>EMI Details:</a>
                              </h4>
                           </div>
                           <div id="collapseOne" class="panel-collapse collapse in">
                              <div class="panel-body p-0">
                                 <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                       <thead>
                                          <tr class="bg-success">
                                             <th style="width: 73px;">Sl.NO</th>
                                             <th>Req ID</th>
                                             <th>Loan ID</th>
                                             <th>Employee</th>
                                             <th>Location</th>
                                             <th>Organisation</th>
                                             <th>EMI Amount</th>
                                             <th>Payment_Status</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php 
                                            $my_details= $_GET['id'];
                                            $emidetails = mysqli_query($con , "SELECT x.req_id,x.loan_id,x.emi_amount,x.pay_status,y.fullname,k.organisation,l.lname FROM `hr_advloan_emi_month_details` x,`mstr_emp` y, `hr_advanceloan_request` z ,`prj_organisation` k ,`hr_location` l WHERE z.org_id=k.id AND z.location_id=l.id AND x.loan_id=z.loan_id AND z.fullname_id=y.id AND x.my_details = '$my_details' AND x.pay_status='1' ORDER BY x.id DESC");
                                              $i=1;

                                             while($fetchemidetails = mysqli_fetch_object($emidetails)){
                                          ?>
                            
                                           <tr>
                                              <td><?php echo $i;  ?></td>
                                              <td><?php echo $fetchemidetails->req_id;  ?></td> 
                                              <td><?php echo $fetchemidetails->loan_id;  ?></td> 
                                              <td><?php echo $fetchemidetails->fullname;  ?></td>
                                              <td><?php echo $fetchemidetails->lname;  ?></td>
                                              <td><?php echo $fetchemidetails->organisation;  ?></td>
                                              <td>&#8377;<?php echo $fetchemidetails->emi_amount;  ?></td>
                                              <td><?php
                                                     if($fetchemidetails->pay_status == '0'){echo 'PENDING';}
                                                     elseif($fetchemidetails->pay_status == '1'){echo 'PASSED';}
                                                     elseif($fetchemidetails->pay_status == '2'){echo 'CANCELLED';}
                                                     elseif($fetchemidetails->pay_status == '3'){echo 'PAID';}
                                                     else{echo 'N/A';}
                                                  ?>
                                              </td>
                                           </tr>
                                          <?php $i++;} ?>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
        </div>
      </section>
   </div>
    <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script type="text/javascript">
      function downloadpdf(){
        var view_id = <?php echo json_encode($_GET['id']); ?>;
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/loan_advance/monthly_view_pdf.php?view_id=" + view_id);
      }


      function downloadexcel_all_selected() {
        var view_id = <?php echo json_encode($_GET['id']); ?>;
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/loan_advance/monthly_view_excel.php?view_id=" + view_id);
      }
</script>

 


