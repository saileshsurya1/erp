<?php 
require_once('../auth.php');
require_once('../config.php'); ?>

<?php
   //session_start();
   
   if(isset($_GET['cred_lim_apprv'])) // Delete query
   {
   $id = $_GET['cred_lim_apprv'];
   //$utr_no = $_GET['utr_no'];
   $apprv_id = $_SESSION['ERP_SESS_ID'];
   $app="UPDATE `crmwtp_credit_limit` SET `approved_by`='$apprv_id',`approval_status`='1' WHERE `unique_id`=".$id;
   $appsql = mysqli_query($con , $app);
     if($appsql) {
       //Telegram Notifacation for Collection amount approve
         //require_once('TelegramNotification.php');
         //collectionApproveNotification($con,$id);
   
         $msg="Credit Limit Approved Successfully."; 
         header("Location: mng_cred_lim_list.php?msg=$msg");
   
      }
   }
   ?>
<?php
   if(isset($_GET['po_cancel'])) // Delete query
   {
   $id = $_GET['po_cancel'];
   $apprv_id = $_SESSION['ERP_SESS_ID'];
   $del="UPDATE `crmwtp_credit_limit` SET `approved_by`='$apprv_id',`approval_status`='0' WHERE `unique_id`=".$id;
   $delsql = mysqli_query($con , $del);
     if($delsql) {
           //Telegram Notifacation for collection amount reject
         //require_once('TelegramNotification.php');
         //collectionRejectNotification($con,$id);
   
         $msg="Credit Limit Rejected .";
         header("Location: mng_cred_lim_list.php?msg=$msg");
      }
   }
   ?>
<?php 
   function customer_name($con,$c_id){
   
  $qry = mysqli_query($con, "SELECT * FROM fin_customers WHERE id='$c_id' ");
         $fthe = mysqli_fetch_object($qry);
         return $fthe->companynm;
   
   
    }
   
   function getStatusName($con='',$status)
   {
     if($status=='0')
     {
       return ' <a style="text-decoration:none;" class="btn btn-warning"><b>Pending</b></a>';
     } 
     else if($status=='2')
     {
       return '<a style="text-decoration:none;" class="btn btn-danger"><b>Rejeted</b></a>';
     }
     else if($status=='1')
     {
       return '<a style="text-decoration:none;"  class="btn btn-success"><b>Approved</b></a>';
     }
   
   } 
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Credit Limit Details : Suryam Group</title>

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
      <script src="../js/jquery.min.js"></script>
      <script src="../js/bootstrap.min.js"></script> 
      <link rel="shortcut icon" href="../images/favicon.png" />
      <script src="../js/clock.js" type="text/javascript"></script>
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

      <!-- // -->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <script>
         $(document).ready(function() {
             
            $('#pro_id').DataTable({
            
             pagingType: "full_numbers",
             stateSave: true
            
            });
            
         } );
      </script>
      <script>
         if(window.history.replaceState){
           history.replaceState(null, null, window.location.href);
         }
      </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h4 class="page-header alert-success p-3 mb-2">Manage Credit Limit Details</h4>
                  </div>
               </div>

            
               <div class="row">
                  <!-- Body Starts Here -->    
                  <?php if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>"; } ?>    
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="panel panel-default">

                        <div class="panel-heading p-2">
                           <!--  <span><button onClick='javascript:location.href="add_credit_limit.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD CREDIT / LIMIT</button></span> -->
                           <span>
                              <!--  <?php
                                 // $empappfinID = array("2","74","316","219","358","272","280","337","19","33","35","34","70");
                                           // if (in_array($_SESSION['ERP_SESS_ID'], $empappfinID)) { 
                                    ?> -->
                              <button onClick='javascript:location.href="add_credit_limit.php"' class="btn btn-primary fw-bolder my-1">ADD CREDIT LIMIT</button>
                              <!--  <?php //}  ?> -->
                              &nbsp;
                           </span>
                           <span>
                           <button onClick='javascript:location.href="mng_cred_lim_list.php"' class="btn btn-info fw-bolder">ALL</button>
                           </span>
                           <span>
                           <button onClick='javascript:location.href="mng_cred_lim_list_pend.php"' class="btn btn-warning fw-bolder">PENDING</button>
                           </span>
                           <span>
                           <button onClick='javascript:location.href="mng_cred_lim_list_appr.php"' class="btn btn-default active fw-bolder">APPROVED</button>
                           </span>
                        </div>

                        <!-- /.panel-heading -->
                        <div class="panel-body p-2">
                           <div class="table-responsive">
                              <table class="table table-striped" id='pro_id' border='2'>
                                 <thead>
                                    <tr class="bg-dark">
                                       <th>Sl.No.</th>
                                       <th>Customer</th>
                                       <th>Customer Status</th>
                                       <th>Credit Amt.</th>
                                       <th>Status</th>
                                       <th>Operation</th>
                                    </tr>
                                 </thead>
                                 <?php 
                                    $emplyID = array("1","12","2","215","216","272","273","42","219","19","74","6","323","16","175","70","18","316","33","352","528","292","351","382","397","315","358");
                                     if (in_array($_SESSION['ERP_SESS_ID'], $emplyID))// start of if 1
                                      { 
                                    ?>
                                 <tbody>
                                    <?php
                                       $view = mysqli_query($con,"SELECT * from crmwtp_credit_limit where approval_status='1' order by cre_lim_id desc");
                                       $i=1;
                                       
                                       while($fetch=mysqli_fetch_object($view))
                                       
                                       {
                                       ?>
                                    <tr>
                                       <td><?php echo $i;?></td>
                                       <td>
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
                                       </td>
                                       <td><?php echo $fetch->credit_for;?></td>
                                       <td>
                                          <?php echo$fetch->t_amount;?>
                                       </td>
                                       <td><?php echo getStatusName($con,$fetch->approval_status);?>
                                          <?php
                                             if($fetch->all_cust_id!='0' &&  $fetch->allCustId_enteredBy!='0')
                                             {
                                                 echo '<a class="btn btn-success my-1"><b>Updated</b></a>';
                                             }
                                             ?>
                                       </td>
                                       <td><a href="view_cred_lim_dtls.php?id=<?php echo $fetch->cre_lim_id; ?>" class="btn btn-primary  text-decoration-none my-1 fw-bolder">View</a>
                                          <?php
                                             if($fetch->credit_for=='New Customer'  && $fetch->all_cust_id=='0' &&  $fetch->allCustId_enteredBy=='0' )    
                                              {
                                                 ?><a href="update_cred_lim_dtls.php?id=<?php echo $fetch->cre_lim_id; ?>"class="btn btn-primary text-decoration-none my-1 fw-bolder">Update</a>';
                                          <?php
                                             }
                                             ?>
                                       </td>
                                    </tr>
                                    <?php $i++; }?>
                                 </tbody>
                                 <?php 
                                    }
                                    else
                                    {
                                    
                                      ?>
                                 <tbody>
                                    <?php
                                       $id = $_SESSION['ERP_SESS_ID'];
                                       
                                       $view = mysqli_query($con,"SELECT * from crmwtp_credit_limit where approval_status='1' and entered_by=".$id." order by cre_lim_id desc");
                                       
                                       
                                       $i=1;
                                       
                                       while($fetch=mysqli_fetch_object($view))
                                       
                                       {
                                       ?>
                                    <tr>
                                       <td><?php echo $i;?></td>
                                       <td>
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
                                       </td>
                                       <td><?php echo $fetch->credit_for;?></td>
                                       <td>
                                          <?php echo$fetch->t_amount;?>
                                       </td>
                                       <td><?php echo getStatusName($con,$fetch->approval_status);?>
                                          <?php
                                             if($fetch->all_cust_id!='0' &&  $fetch->allCustId_enteredBy!='0')
                                             {
                                                 echo '<a class="btn btn-success text-decoration-none my-1"><b>Updated</b></a>';
                                             }
                                             ?>
                                       </td>
                                       <td>
                                          <a href="view_cred_lim_dtls.php?id=<?php echo $fetch->cre_lim_id; ?>" class="btn btn-primary text-decoration-none my-1 fw-bolder">View</a>
                                          <?php
                                             if($fetch->credit_for=='New Customer'  && $fetch->all_cust_id=='0' &&  $fetch->allCustId_enteredBy=='0' )    
                                           {
                                              ?><a href="update_cred_lim_dtls.php?id=<?php echo $fetch->cre_lim_id; ?>" class="btn btn-primary text-decoration-none mt-1 fw-bolder">Update</a>';
                                          <?php
                                             }
                                             ?>
                                       </td>
                                    </tr>
                                    <?php $i++; }?>
                                 </tbody>
                                 <?php
                                    }
                                    
                                      ?>                                        
                              </table>
                           </div>
                           <!-- /.table-responsive -->
                        </div>
                        <!-- /.panel-body -->
                     </div>
                     <!-- /.panel -->
                  </div>
                  <!-- //Body Ends Here -->      
               </div>
            </section>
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
   }
   }
</html>

<!-- 
   ::Page Nomenclature::
   
   # Module Name: Retail Module <Module name for which is it used>
   # Page Name: mng_cred_lim_list.php <self page name>
   # About Page: This page is used for showing the list of credit limit added.
           
   # Creation By: Sushmita Bhadra <who created the page>
   # Creation Date: 2021-11-12 <page creation date>
   
   # Modification By: <who recently modified this page>
   # Modification Date:<page modification date>
   
   # Linked Page(s): add_credit_limit.php, view_cred_lim_dtls.php<pages name that link with this page>
   # Database Tables: rtl_credit_limit, rtl_cred_limit_terms <tables name that link with this page>
   
   -->