<?php require_once('../auth.php'); ?>
<?php //require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>
<?php
   if(isset($_GET['dipatch_apprv'])) // Delete query
   {
   $id = $_GET['dipatch_apprv'];
   $apprv_id = $_SESSION['ERP_SESS_ID'];
   $procesed_on = date('Y-m-d H:i:s');
   
   $result = mysqli_query($con,"SELECT x.*,d.*,z.`fullname`,z.`contact`,z.`uemail`,c.`companynm`,c.`prmcontnm`,l.`so_no` as do_no,l.`so_date` as do_date,f.`factory_incharge` FROM `crmwtp_po_details` x,`mstr_emp` z,fin_customers c,crmwtp_dispatch_details d,crmwtp_solist l, crmwtp_factory f WHERE  x.`created_by`=z.`id` AND x.`status`='1'  AND c.`id`=x.`customer` AND x.`ref_id`=d.`so_no` AND l.`po_no`=x.`po_no` AND f.`id`=l.`factory` AND d.`id`=".$id." ORDER BY x.`id` DESC ");
   $row=mysqli_fetch_object($result);
   
   if($row->invoice_no=='')
     {
         $msg="<span style='color:red;'>Please update Invoice No in edit section before approve.</span>"; 
         header("Location: dispatch_details.php?msg=$msg");
     }
     else
     {
   
   
       $del="UPDATE `crmwtp_dispatch_details` SET `processed_by`='$apprv_id',`dispatch_status`='1',`process_date`='$procesed_on' WHERE `id`=".$id;
       $delsql = mysqli_query($con , $del);
       if($delsql) {
   
               //Telegram Notifacation for Challan Approve
           require_once('TelegramNotification.php');
           challanApproveNotification($con,$id);
   
           if($_GET['types']=='dsptch_pending')
           {
           $types=$_GET['types']; 
           header("Location: ".SITE_URL."/basic/approvals/pendingapprovals.php?types=$types");
           }
           else{
   
            $msg="Dispatch  Approved Successfully."; 
           header("Location: dispatch_details.php?msg=$msg");
           }
        }
     }
   }
   ?>
<?php
   if(isset($_GET['dispatch_cancel'])) // Delete query
   {
   $id = $_GET['dispatch_cancel'];
   $apprv_id = $_SESSION['ERP_SESS_ID'];
   $procesed_on = date('Y-m-d H:i:s');
   
   $del="UPDATE `crmwtp_dispatch_details` SET `processed_by`='$apprv_id',`dispatch_status`='2',`process_date`='$procesed_on' WHERE `id`=".$id;
   $delsql = mysqli_query($con , $del);
   if($delsql) {
   
           //Telegram Notifacation for Challan Reject
     require_once('TelegramNotification.php');
     challanRejectNotification($con,$id);
   
     if($_GET['types']=='dsptch_pending')
     {
     $types=$_GET['types']; 
     header("Location: ".SITE_URL."/basic/approvals/pendingapprovals.php?types=$types");
     }
     else{
   
        $msg="Dispatch  Rejected Successfully.";
       header("Location: dispatch_details.php?msg=$msg");
     }
    }
   }
   ?>
<?php
   if(isset($_GET['challan_apprv'])) // Delete query
   {
     $id = $_GET['challan_apprv'];
     $apprv_id = $_SESSION['ERP_SESS_ID'];
   
       $last_id_qry2 = mysqli_query($con,"SELECT x.`invoice_no`,y.`factory`  FROM `crmwtp_dispatch_details` x,crmwtp_solist y where x.`invoice_no`!='' AND x.`do_id`=y.`id` order by x.`id` DESC limit 1;");
       $count = mysqli_num_rows($last_id_qry2);
   
       if($count >= 1) {
       $get_last_id = mysqli_fetch_object($last_id_qry2);
   
       $q_no = $get_last_id->invoice_no; 
   
       $get_last = explode("/", $q_no);
   
       $inc_id= $get_last[3]+1;
   
       } 
       else {
         $last_id_qry = mysqli_query($con,"SELECT x.`invoice_no`,y.`factory`  FROM `crmwtp_dispatch_details` x,crmwtp_solist y where x.`id`='$id' AND x.`do_id`=y.`id` order by x.`id` DESC limit 1;");
         $get_last_id = mysqli_fetch_object($last_id_qry);
   
   
       $inc_id= 1;
   
       }
                                 
        if (date('m') > 3) 
         { $year = date('Y')."-".(date('y') +1); } 
       else { $year = (date('Y')-1)."-".date('y'); } 
   
      $factory_name = getFactoryName($con,$get_last_id->factory); 
     $fact_code=strtoupper(substr($factory_name, 0,3)); 
   
     $result = mysqli_query($con,"SELECT x.*,d.*,z.`fullname`,z.`contact`,z.`uemail`,c.`companynm`,c.`prmcontnm`,l.`so_no` as do_no,l.`so_date` as do_date,f.`factory_incharge` FROM `crmwtp_po_details` x,`mstr_emp` z,fin_customers c,crmwtp_dispatch_details d,crmwtp_solist l, crmwtp_factory f WHERE  x.`created_by`=z.`id` AND x.`status`='1'  AND c.`id`=x.`customer` AND x.`ref_id`=d.`so_no` AND l.`po_no`=x.`po_no` AND f.`id`=l.`factory` AND d.`id`=".$id." ORDER BY x.`id` DESC LIMIT 1 ");
     $row=mysqli_fetch_object($result);
   
     if($row->invoice_no=='')
     {
   
     $invoice_no='SI/'.$fact_code.'/'.$year.'/'.$inc_id;
     $inv_date = date('Y-m-d');
   $del="UPDATE `crmwtp_dispatch_details` SET `approved_by_id`='$apprv_id',`dispatch_status`='3',`challan_status`='1',`invoice_no`='$invoice_no',`invoice_date`='$inv_date' WHERE `id`=".$id;
     }
     else{
       $del="UPDATE `crmwtp_dispatch_details` SET `approved_by_id`='$apprv_id',`dispatch_status`='3',`challan_status`='1' WHERE `id`=".$id;
     }
   
   
   
   $delsql = mysqli_query($con , $del);
   if($delsql) { 
     
        //Telegram Notifacation for Invoice Generation
     require_once('TelegramNotification.php');
     InvoiceGenerateNotification($con,$id);
     if($_GET['types']=='dsptch_pending')
     {
     $types=$_GET['types']; 
     header("Location: ".SITE_URL."/basic/approvals/pendingapprovals.php?types=$types");
     }
     else{
   
     $msg="Challan  Approved Successfully."; 
     header("Location: dispatch_details.php?msg=$msg");
       }
    }
   }
   ?>
<?php
   if(isset($_GET['challan_cancel'])) // Delete query
   {
   $id = $_GET['challan_cancel'];
   $apprv_id = $_SESSION['ERP_SESS_ID'];
   $del="UPDATE `crmwtp_dispatch_details` SET `approved_by_id`='$apprv_id',`dispatch_status`='2' WHERE `id`=".$id;
   $delsql = mysqli_query($con , $del);
   if($delsql) { 
     if($_GET['types']=='dsptch_pending')
     {
     $types=$_GET['types']; 
     header("Location: ".SITE_URL."/basic/approvals/pendingapprovals.php?types=$types");
     }
     else{
     $msg="Challan  Rejected Successfully.";
   header("Location: dispatch_details.php?msg=$msg");
       }
    }
   }
   ?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Dispatch list: Suryam Group</title>
     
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
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <!-- <script src="../js/bootstrap.min.js"></script> -->
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
                <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12">
                  <h4 class="page-header alert-success p-3">Manage Dispatch list</h4>
               </div>
               <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pull-right">
                <form method="post" class="form-inline" action="crmwtpexcelreport.php"> 
                    <input type="submit" name="dispatchdtls_report" value="Download Excel" class="btn btn-warning btn-xs" style="float:right;margin:5px;"> 
                </form> 
                <form method="post" class="form-inline" action="Do_factory_Disp_material_excel.php"> 
                    <input type="submit" name="factory_DO_DISP_material" value="Download material" class="btn btn-warning btn-xs" style="float:right;margin:5px;"> 
                </form> 
            </div>
            </div>
       
            <div class="row">
               <div class="col-lg-12">
                  <?php if(isset($_GET['msg'])) { $msg = $_GET['msg']; echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                  <div class="panel panel-default">

                     <div class="panel-heading">
                        <div class="row">
                           <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12 my-1">
                              <span>
                                 <button onClick='javascript:location.href="sofactory_list.php"' class="btn btn-info fw-bolder">DO Details</button>
                              </span>
                              <span>
                                 <button onClick='javascript:location.href="dispatch_details.php"' class="btn btn-default fw-bolder active" 
                                 >Dispatch  Details</button>
                              </span>
                           </div>
                           <div class="col-lg-8 col-md-6 col-sm-12 col-xs-12 my-1">
                              <div class="text-right">
                                    <form name='search' method='get' class="form-inline">
                                       <div class="form-group col">
                                            <select name='colname' id="colname" required class="form-control">
                                                   <option value="">--Select--</option>
                                                   <option value="date">Date</option>
                                                   <option value="challan_no">Challan NO</option>
                                                   <option value="so_no">DO NO</option>
                                                   <option value="employee">Employee</option>
                                                   <option value="supplier">Customer</option>
                                                   <option value="po_no">SO NO</option>
                                                   <!--  <option value="factory">Factory</option> -->
                                                   <!--  <option value="segment">Segment</option> -->
                                             </select>
                                       </div>
                               
                                       <div class="form-group col">
                                          <span id="search_list">
                                             <input type='text' name='p_name' placeholder='Search DO No' autocomplete='off' class="form-control" required>
                                          </span>
                                       </div>

                                       <div class="form-group col">
                                         <input type='submit' value='Search' class="btn btn-success">
                                       </div>
                                      <?php if(isset($_GET['p_name']))  { // Show Only if Search Action Performed ?>

                                 
                                       <button onClick='javascript:location.href="dispatch_details.php"' class="btn btn-primary mr-2">Refresh</button>
                                 <?php } ?>
                                 </form>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!-- panel heading ends-->
                     <div class="panel-body">
                        <div class="table-responsive">
                           <table class="table table-striped">
                              <thead>
                                 <tr class="bg-dark">
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Chalan No.</th>
                                    <th>Chalan Amount</th>
                                    <th>DO No.</th>
                                    <th>Raised By</th>
                                    <th>Customer</th>
                                    <th>SO No</th>
                                    <th>Amount</th>
                                    <th>Transporter</th>
                                    <th>LR No</th>
                                    <th>Vehicle</th>
                                    <th>Driver</th>
                                    <th>Driver No</th>
                                    <th> Status</th>
                                    <th>Action</th>
                                    <!-- <th>View</th> -->
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php 
                                    // pagination
                                    $emplyID = array("1","12","2","215","216","272","273","42","219","19","74","6","323","16","175","70","18","316","352","528","351","382","292","397","611","582","53","283","637","72","686","687","740","765","407","558","293","853","835","84","787","52","910","907","909","997","87");
                                    $chkcond='';
                                    if (!in_array($_SESSION['ERP_SESS_ID'], $emplyID)) {
                                      $chkcond="AND `created_by`='".$_SESSION['ERP_SESS_ID']."'";
                                    }
                                    $query = mysqli_query($con , "SELECT COUNT(*) as num from crmwtp_dispatch_details where status ='1' $chkcond");
                                    $pages = mysqli_fetch_array($query);
                                    $pages = $pages['num'];
                                    
                                    
                                    $limit = 10;
                                    
                                     if (isset($_GET['page']))
                                      {
                                        $page = $_GET['page'];
                                      } else {
                                        $page = 0;
                                      }
                                      if($page) 
                                            $start = ($page - 1) * $limit;
                                        else
                                            $start = 0;
                                        if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
                                        $prev = $page - 1;                          // Previous page is page - 1
                                      
                                      $first_number = $prev+1;                    // Mid Portion 
                                      $showing_limit = $first_number+2;           // Pagination
                                      
                                        $next = $showing_limit + 1;               // Next page is page + 1
                                      
                                        $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
                                        $last_number = $lastpage-2;
                                    
                                        $pagination = "";
                                    
                                        if($lastpage > 1)
                                        {   
                                            $pagination .= "<div class=\"pagination\">";
                                           
                                        // Previous button
                                            if ($page > 1) 
                                         {
                                          $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                                          $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
                                         }
                                            else
                                         {
                                                $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
                                                $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 
                                    
                                         }
                                         if ($page > $last_number)
                                             {
                                              for($i = $last_number; $i <= $last_number+2; $i++)
                                                 
                                                  {
                                                      $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                              }
                                                 }
                                        
                                        else
                                          {
                                                 for($i = $first_number; $i <= $showing_limit; $i++)
                                                 
                                                  {
                                                     $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                              }
                                          }
                                        
                                            // Next button
                                            if ($page < $last_number)
                                             {
                                                $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
                                            $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
                                             }
                                            else
                                           {
                                                $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
                                            $pagination.= "<span class=\"disabled\">Last »|</span>";
                                           }
                                        
                                          
                                         $pagination.= "</div>\n";       
                                        }
                                    if(isset($_GET['colname'])) // For Search
                                    
                                                     {
                                                $cond='';
                                                $search='';
                                               if($_REQUEST['colname']!='' and $_REQUEST['p_name']!='')
                                                                    {
                                                          $colname=$_REQUEST['colname'];
                                                          $p_name=$_REQUEST['p_name'];
                                                          
                                                          if($colname=='date'){
                                                              $filed='x.date';
                                                          }
                                                          if($colname=='employee'){
                                                              $filed='x.created_by';
                                                          }
                                                          if($colname=='supplier'){
                                                              $filed='x.customer';
                                                          }
                                                          if($colname=='po_no'){
                                                              $filed='p.ref_id';
                                                          }
                                                          if($colname=='so_status'){
                                                              $filed='x.so_status';
                                                          }
                                                          if($colname=='so_no'){
                                                              $filed='s.so_no';
                                                          }
                                                           if($colname=='factory'){
                                                              $filed='x.factory';
                                                          }
                                                          if($colname=='challan_no'){
                                                              $filed='x.challan_no';
                                                          }
                                    
                                                          
                                    
                                                          $cond.=" and $filed= '$p_name'";
                                                          $search.='&colname='.$colname.'&p_name='.$p_name;
                                                      }
                                    
                                                
                                                    //$c_name = mysqli_real_escape_string($con,$_GET['c_name']); // Prevent SQL-Injection
                                    
                                                    if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) { 
                                    
                                                    $result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,p.`po_amount` ,s.`so_no` as do_no FROM `crmwtp_dispatch_details` x,`mstr_emp` z,fin_customers c,crmwtp_po_details p ,crmwtp_solist s WHERE x.`created_by`=z.`id` AND x.`status`='1' and x.`so_no`=p.`ref_id`  AND s.`id`=x.`do_id` AND c.`id`=x.`customer` $cond ");
                                                   
                                                         }
                                    
                                                         else {
                                    
                                                            $id = $_SESSION['ERP_SESS_ID'];
                                    
                                                                $result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,p.`po_amount` ,s.`so_no` as do_no FROM `crmwtp_dispatch_details` x,`mstr_emp` z,fin_customers c,crmwtp_po_details p  ,crmwtp_solist sWHERE  x.`created_by`=z.`id` AND x.`status`='1' and x.`so_no`=p.`ref_id`  AND s.`id`=x.`do_id` AND c.`id`=x.`customer` AND x.`created_by`=".$id." $cond ");
                                    
                                                         }
                                    
                                                     }
                                    
                                                     else // For Normal
                                    
                                                      {
                                    
                                                        if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){  // For Super Admin
                                                    
                                    
                                                    $result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,p.`po_amount`,s.`so_no` as do_no  FROM `crmwtp_dispatch_details` x,`mstr_emp` z,fin_customers c,crmwtp_po_details p ,crmwtp_solist s WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer` AND x.`status`='1' and x.`so_no`=p.`ref_id`  AND s.`id`=x.`do_id` ORDER BY x.`id` DESC limit $start,$limit ");
                                    
                                                      } 
                                    
                                                      else {
                                    
                                                            $id = $_SESSION['ERP_SESS_ID'];
                                    
                                                        $result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,p.`po_amount`,s.`so_no` as do_no  FROM `crmwtp_dispatch_details` x,`mstr_emp` z,fin_customers c,crmwtp_po_details p,crmwtp_solist s WHERE  x.`created_by`=z.`id` AND x.`status`='1' and x.`so_no`=p.`ref_id` AND s.`id`=x.`do_id`  AND c.`id`=x.`customer` AND x.`created_by`=".$id." ORDER BY x.`id` DESC limit $start,$limit");
                                    
                                                      }
                                    
                                                    }
                                              $total_results = mysqli_num_rows($result);
                                        
                                              if($total_results == 0) // Set For Record Not Found 
                                                {
                                                  $Error_message="NO RECORDS FOUND.";
                                                }
                                    
                                                $i=$start;
                                                while($fetch=mysqli_fetch_object($result))
                                                  {
                                    
                                            ?>
                                 <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->date; ?></td>
                                    <td><?php echo $fetch->challan_no; ?></td>
                                    <td><?php echo $fetch->challan_amount; ?></td>
                                    <td><?php echo $fetch->do_no; ?></td>
                                    <td><?php echo $fetch->fullname; ?></td>
                                    <td><?php echo $fetch->companynm; ?></td>
                                    <td><?php echo $fetch->ref_id; ?></td>
                                    <td><?php echo $fetch->po_amount; ?></td>
                                    <td><?php echo $fetch->transporter; ?></td>
                                    <td><?php echo $fetch->lr_no; ?></td>
                                    <td><?php echo $fetch->vehicle_no; ?></td>
                                    <td><?php echo $fetch->driver_name; ?></td>
                                    <td><?php echo $fetch->driver_contno; ?></td>
                                    <td><?php echo getStatusName($con,$fetch->dispatch_status); ?></td>
                                    <td nowrap="">
                                       <a href="view_dispatch_details.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary"><b>View</b></a>
                                    </td>
                                    <!-- <td nowrap=""> 
                                       <a href="view_podetails_list.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                       
                                       
                                       </td> -->
                                 </tr>
                                 <?php $i++; } ?>
                                 <?php  // Error Message For Record Not Found.
                                    if(isset($Error_message))
                                      {
                                    echo "<tr align='center'><td colspan='13'> $Error_message </td></tr>";
                                      }
                                    ?>
                              </tbody>
                           </table>
                           <?php
                              if($total_results > 0) // Set For Record Not Found 
                                { 
                              //Displaying Pagination. 
                               if(!isset($_GET['p_name']))
                                  {
                                 echo $pagination;
                                  } 
                                }
                              ?>
                        </div>
                        <!-- /.table-responsive -->
                     </div>
                     <!-- panel body ends-->
                  </div>
               </div>
            </div>
           </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php');
            function getStatusName($con='',$status)
            {
              if($status=='0')
              {
                return '<span style="background: orange;
                color: white; padding:5px;">Raised</span>';
              } 
              else if($status=='2')
              {
                return '<span style="background: red;
                color: white; padding:5px;">Rejected</span>';
              }
              else if($status=='1')
              {
                return '<span style="background: green;
                color: white; padding:5px;">Finance Approved</span>';
              }
              else if($status=='3')
              {
                return '<span style="background: green;
                color: white; padding:5px;">Invoiced</span>';
              }
            
            
            } 
            function getFactoryName($con,$factid)
                      {
                        $splyqr = mysqli_query($con, "SELECT * FROM `crmwtp_factory` WHERE `id`='$factid'");
                        $fthst = mysqli_fetch_object($splyqr);
                        return $fthst->factory_name;
                      }
             ?>
      </div>
      <!-- /#wrapper -->
      <script type="text/javascript">
         $("#colname").change(function() { 
         
            var sub = $(this).val();
            //alert(sub);
            if(sub != "") {
              $.ajax({
                url:"get_searchdata.php",
                data:{su_id:sub},
                type:'POST',
                beforeSend: function() {
                     $('#search_list').html('Loading...');
                  },
                success:function(response) {
                  var resp = $.trim(response);
                  $("#search_list").html(resp);
                  if(sub=='date'){
                  $('#p_name').datetimepicker({format:'YYYY-MM-DD'});
                  }
                 
                }
              });
            } 
         });
      </script>
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>