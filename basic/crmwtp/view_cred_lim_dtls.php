<?php 
require_once('../auth.php');
require_once('../config.php'); ?>

<?php 
   session_start();
   
             $id=$_GET['id'];
   
             $query = mysqli_query($con,"SELECT x.*, y.fullname as 'ful_name' from crmwtp_credit_limit x, mstr_emp y WHERE  cre_lim_id=".$id." AND x.entered_by= y.id");
   
             $fetch = mysqli_fetch_object($query);
   ?>
<?php
   function customer_name($con,$c_id){
   
        $qry = mysqli_query($con, "SELECT * FROM fin_customers WHERE id='$c_id' ");
               $fthe = mysqli_fetch_object($qry);
               return $fthe->companynm;
   
   
    }
   
    function updated_customer_name($con, $u_c_id)
    {
      $qry = mysqli_query($con, "SELECT * FROM fin_customers WHERE id='$u_c_id' ");
               $fthe = mysqli_fetch_object($qry);
               return $fthe->companynm;
    }
    ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>View Details: Suryam Group</title>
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
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php');; // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h4 class="page-header alert-success p-3">View Details</h4>
                  </div>
               </div>
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <span class="float-right">
                     <a href="mng_cred_lim_list.php" class="btn btn-warning fw-bolder">Back to List</a>
                     </span>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                        <h5 class="fw-bolder">Basic info:-</h5>
                  </div>
                     
                     <div class="col-lg-12">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="mnth">Entered By: </label>
                              <b><?php 
                                 echo $fetch->ful_name; ?></b>
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="fid">Credit For : </label>
                              <?php echo $fetch->credit_for; ?> 
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="mnth">Customer Name: </label>
                              <?php
                                 if($fetch->cust=='0')
                                 {
                                     echo $fetch->new_cust;
                                 }
                                 else
                                 {
                                    echo  customer_name($con,$fetch->cust);
                                 }
                                 ?>
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="fid">Minimum Order Amt. : </label>
                              <?php
                                 if($fetch->cust=='0')
                                 {
                                     echo $fetch->MOA_Minimum_Order_Amount;
                                 }
                                 else
                                 {
                                   // echo  m_o_a_exist($con,$fetch->exist_trans_amt);
                                 }
                                 ?>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-12">
                        <?php if($fetch->all_cust_id!='0' && $fetch->allCustId_enteredBy!='0')
                           { ?>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="mnth">Updated Customer Name: </label>
                              <?php
                                 echo  updated_customer_name($con,$fetch->all_cust_id);
                                                            
                                 ?>
                           </div>
                        </div>
                        <?php 
                           }
                             ?>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="mnth">Highest Credit Limit: </label>
                              <?php
                                 if($fetch->cust=='0')
                                 {
                                     echo $fetch->HCL_new;
                                 }
                                 else
                                 {
                                   // echo  HCL_exist($con,$fetch->HCL_Existing);
                                 }
                                 ?>
                           </div>
                        </div>
                     </div>
                </div>
                <div class="row">    
                     <div class="col-lg-10">
                        <div class="panel-body">
                           <div class="table-responsive">
                              <table class="table table-bordered">
                                 <thead>
                                    <tr class="bg-dark">
                                       <th>Terms</th>
                                       <th>Amount</th>
                                       <th>Days</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php 
                                       $eduquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `crmwtp_credit_limit` x , `crmwtp_cred_limit_terms` y WHERE x.unique_id = y.unique_id AND x.cre_lim_id = $id AND y.status = '1' ORDER BY y.id");
                                       
                                           $i=1;
                                       
                                       while($row = mysqli_fetch_object($eduquery)){
                                       
                                       ?>                   
                                    <tr>
                                       <td><?php echo $row->terms;  ?></td>
                                       <td><?php echo $row->amount;  ?></td>
                                       <td><?php echo $row->days;  ?></td>
                                    </tr>
                                    <?php $i++;} ?> 
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-12">
                        <div class="col-lg-2">
                        </div>
                        <div class="col-lg-2 pt-1">
                           <label for="mnth">Total Amount: </label>
                        </div>
                        <div class="col-lg-3 pt-1">
                           <div class="form-group">
                              <input type="text" class="form-control" readonly value=" <?php echo $fetch->t_amount; ?>">
                           </div>
                        </div>
                     </div>
                     <?php 
                        $empappID = array("1","12", "2","215","216","74","316","219","358","8","43","352");
                         if (in_array($_SESSION['ERP_SESS_ID'], $empappID)) { 
                        if($fetch->approval_status==0){ ?>

                     <div class="col-lg-12 col-md-12 col-sm-12">
                        <form action="mng_cred_lim_list.php" method="get" id="acceptcol" class="d-inline">
                           <input type="hidden" name="cred_lim_apprv" value="<?php echo $fetch->unique_id?>">
                           <button type="submit"  class="btn btn-warning" onclick="return confirm('Are you sure to accept this Credit Limit?');">Accept</button>
                        </form>
                        <a href="mng_cred_lim_list.php?po_cancel=<?php echo $fetch->unique_id?>"> 
                           <button type="button"  class="btn btn-danger" onclick="return confirm('Are you sure to reject this Credit Limit?');">Reject</button>
                        </a>
                     </div>
                     <?php }  } ?>

               </div>
            </section>
         </div>
      </div>
   
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Retail Module <Module name for which is it used>
   # Page Name: view_cred_lim_dtls.php <self page name>
   # About Page: This page is used to show the details of each credit limit.
           
   # Creation By: Sushmita Bhadra <who created the page>
   # Creation Date:  <page creation date>
   
   # Modification By: <who recently modified this page>
   # Modification Date:<page modification date>
   
   # Linked Page(s): mng_cred_lim_list.php<pages name that link with this page>
   # Database Tables:  rtl_credit_limit, mstr_emp, fin_customers <tables name that link with this page>
   
   -->