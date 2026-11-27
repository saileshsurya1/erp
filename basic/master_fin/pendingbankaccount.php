<?php 
   require_once('../auth.php');
   require_once('../authadmin.php'); // Set This Page For Only Super Admin Accessible 
   require_once('../config.php');
   ?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Finance Module <Listing Page>
   # Page Name: mngbank.php <self page name>
   # About Page: This page For Listing Page Of Bank Name.
           
   # Creation By: Reemarani Prusty <who created the page>
   # Creation Date: 2021-11-13 <page creation date>
   
   # Modification By: Gayatri Gochhayat <who modify the page>
   # Modification Date: 2022-09-15 <page modification date>
   
   # Linked Page(s): mngbank.php <pages name that link with this page>
   # Database Tables: fin_bank.
    <tables name that link with this page>
   -->
<?php
   if(isset($_GET['id'])) // Delete query
   {
     $id = $_GET['id'];
     $del="UPDATE `fin_bank` SET `status`='0' WHERE `id`=".$id;
     $delsql = mysqli_query($con , $del);
     if($delsql) { $delmsg="Bank Name Deleted Successfully."; }
   }
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Bank : Suryam Group</title>

      <!-- Bootstrap Core CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">

      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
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
      <!-- script and css for search select box -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <script>
         $(document).ready(function () {
           $('#org_id, #createdby').selectize({
             sortField: 'text'
           });
         });
      </script>
      <style type="text/css">
         .mt-4 {
         margin-top: 22px!important;
         }
          input.form-control.branch {
             padding: 17px 12px;
         }
      </style>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">    
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                   <div class="col-lg-12 col-md-12">
                     <h4 class="page-header alert-success p-3">Pending Bank Account Number</h4>
                  </div>
                  <?php if($_GET['msg']) { echo "<i style=color:#33D15B;>"."<strong>".$_GET['msg']."</strong>"."</i>"; } ?> 
               </div>
                 <div class="row">
                  <div class="col-lg-12 col-md-12">
                     <div class="billentry-topsec">
                        <div class="float-right mb-2">
                          <button onClick='javascript:location.href="mngbankaccount.php"' class="btn btn-success btn-xs" style="font-weight: bold;">All List</button>
                        </div> 
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12">
                     <div class="panel panel-default">
                        <div class="panel-heading">
                           <?php
                             $whr_bankname = "";
                             $whr_creatby = "";
                             if (isset($_GET['srcbtn']) && $_GET['srcbtn'] = 'Search') {
                                if (isset($_GET['org_id']) && $_GET['org_id'] != '') {
                                   $org_id = $_GET['org_id'];
                                   // echo "<br>$org<br>";
                                   $whr_orgid .= "  AND   x.`orgname` = '" . $org_id . "'";
                                 }
                                 if (isset($_GET['branch']) && $_GET['branch'] != '') {
                                   $branch = $_GET['branch'];
                                   $whr_bankname .= "  AND   x.`branch` Like '" . $branch . "'";
                                 }
                                 if (isset($_GET['accnum']) && $_GET['accnum'] != '') {
                                   $accountnumber = $_GET['accnum'];
                                   $whr_accountnumber .= "  AND   x.`accnum` Like '" . $accountnumber . "'";
                                 }
                                 if (isset($_GET['createdby']) && $_GET['createdby'] != '') {
                                   $createdby = $_GET['createdby'];
                                   $whr_creatby .= " AND x.`created_by` = '" . $createdby . "'";
                                 }
                             }
                             ?>
                           <div class="row">
                              <form name='search' method='get' action="">
                                 <div class="col-lg-3">
                                    <div class="form-group">
                                       <label for="pname">Organisation Name</label>
                                       <select name="org_id" id="org_id" class="form-control">
                                          <?php
                                             if (isset($_GET['org_id'])) {
                                               $org_id = $_GET['org_id'];
                                               if ($org_id != '') {
                                                 $organdtls= mysqli_query($con, "select * from prj_organisation where id='$org_id' order by id desc");
                                                 $organdetails = mysqli_fetch_object($organdtls);
                                                 echo "<option value='" . $organdetails->id . "'>" . $organdetails->organisation . "</option>";
                                               }
                                             }
                                             ?>
                                          <option value="">-- Select Bank Name-- </option>
                                          <?php
                                             $dptqry = "SELECT * FROM `prj_organisation` where `status`='1' AND id != 0";
                                             $fetdptqry = mysqli_query($con, $dptqry);
                                             while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->id . '">' . $getdptj->organisation . '</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2">
                                     <div class="form-group">
                                       <label for="pname">Branch Name</label>
                                       <input type='text' name='branch' placeholder='Search Branch' autocomplete='off' class="form-control branch" value="<?php if (isset($_GET['branch'])) { echo $_GET['branch'];}?>">
                                    </div>
                                 </div>
                                 <div class="col-lg-2">
                                    <div class="form-group">
                                       <label for="pname">Account Number</label>
                                       <input type='text' name='accnum' placeholder='Search Account Number' autocomplete='off'class="form-control branch" value="<?php if (isset($_GET['accnum'])) { echo $_GET['accnum'];}?>">
                                    </div>
                                 </div>
                                 <div class="col-lg-3">
                                     <div class="form-group">
                                       <label for="pname">Created By</label>
                                       <select name="createdby" id="createdby" class="form-control">
                                          <?php
                                             if (isset($_GET['createdby'])) {
                                               $createdby = $_GET['createdby'];
                                               if ($createdby != '') {
                                                 $orgnm = mysqli_query($con, "select * from mstr_emp where  id='$createdby'");
                                                 $orgdetl = mysqli_fetch_object($orgnm);
                                                 echo "<option value='" . $orgdetl->id . "'>" . $orgdetl->fullname . "</option>";
                                               }
                                             }
                                             ?>
                                          <option value="">--- Select Created By ---</option>
                                          <?php
                                             $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                             $efq = mysqli_query($con, $eq);
                                             while ($egq = mysqli_fetch_object($efq)) {
                                               echo '<option value="' . $egq->id . '">' . $egq->fullname . '(' . $egq->designation . ')</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 mt-4">
                                    <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-success" >
                                    <?php
                                       if (isset($_GET['bank_id']) || isset($_GET['createdby']) ||isset($_GET['assignby']) || isset($_GET['assignto']) || isset($_GET['status'])) { ?>
                                 </div>
                                 <div class="col-lg-1 mt-4">
                                     <form name='refresh' method='get' action="mngbankaccount.php">
                                       <input type="submit" name="refresh" id="refresh" value="refresh" class="btn btn-primary">
                                    </form>
                                    <?php } ?>
                                 </div>
                              </form>
                           </div><!-- End row-->
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                           <div class="table-responsive">
                              <table class="table table-striped">
                                 <thead>
                                    <tr>
                                       <th>#</th>
                                       <th>Organisation</th>
                                       <th>Bank Name</th>
                                       <th>Alias Name</th>
                                       <th>Branch</th>
                                       <th>Account Number</th>
                                       <th>IFSC Code</th>
                                       <th>Location</th>
                                       <th>CIF No/ CRN No</th>
                                       <th>Status</th>
                                       <th>Created By</th>
                                       <th>Created On</th>
                                       <th>Operations</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                    // Pagination
                                    if($_SESSION['ERP_SESS_ID'] == '43'){
                                        $status = 0;
                                    }elseif($_SESSION['ERP_SESS_ID'] == '1'){
                                        $status = 2;
                                    }
                                    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `fin_bank` where `status`='".$status."'");
                                    $total_pages = mysqli_fetch_array($query);
                                    $total_pages = $total_pages['num'];
                                    
                                      $limit = 15;                                 // How many items to show per page
                                        
                                      
                                      if(isset($_GET['page'])) { 
                                        $page = $_GET['page'];
                                      } else {
                                        $page = 0;
                                      }
                                      
                                      if($page) 
                                          $start = ($page - 1) * $limit;          // First item to display on this page
                                      else
                                          $start = 0;                             // If no page var is given, set start to 
                                       
                                       
                                      /* Setup page vars for display. */
                                      if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
                                      $prev = $page - 1;                          // Previous page is page - 1
                                      
                                      $first_number = $prev+1;                    // Mid Portion 
                                      $showing_limit = $first_number+2;           // Pagination
                                      
                                      $next = $showing_limit + 1;               // Next page is page + 1
                                    
                                      $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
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
                                      $result = mysqli_query($con, "SELECT x.*,y.lname,z.organisation FROM fin_bank x,`fin_location` y, `prj_organisation` z WHERE x.`location`= y.`id` AND x.`orgname` = z.`id` AND x.`status`= '".$status."' $whr_orgid $whr_bankid $whr_bankname $whr_accountnumber  $whr_creatby ORDER BY x.id DESC");




                                      $total_results = mysqli_num_rows($result);
                                        
                                      if($total_results == 0) // Set For Record Not Found 
                                      {
                                        $Error_message="NO RECORDS FOUND.";
                                      }
                                       
                                      $i=1;
                                        while($fetch=mysqli_fetch_object($result))
                                        {
                                    ?>
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td><?php echo $fetch->organisation; ?></td>
                                       <td><?php
                                          $slctnkm= mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$fetch->nickname'");
                                          $fetnknm= mysqli_fetch_object($slctnkm);
                                          echo $fetnknm->bankname;
                                          ?></td>
                                       <td><?php echo $fetch->bnkname; ?></td>
                                       <td><?php echo $fetch->branch; ?></td>
                                       <td><?php echo $fetch->accnum; ?></td>
                                       <td><?php echo $fetch->ifsc; ?></td>
                                       <td><?php echo $fetch->lname; ?></td>
                                       <td><?php echo $fetch->cifno; ?></td>
                                       <td <?php if($fetch->status == 3){?>style="color: red;font-weight:600"<?php }?>><?php 
                                          if($fetch->status == 0){
                                              echo "Waiting For Approval";
                                          }elseif ($fetch->status == 2) {
                                              echo "First Stage (Approve)";
                                          }elseif ($fetch->status == 1) {
                                              echo "Approved";
                                          }elseif ($fetch->status == 3) {
                                              echo "Cancelled";
                                          }
                                          ?>   
                                       </td>
                                       <td><?php 
                                          if($fetch->created_by != ''){
                                              $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                              $fetche= mysqli_fetch_object($emps);
                                              echo $fetche->fullname;
                                          }else{
                                              echo "Not Available"; 
                                          }
                                          
                                          ?>
                                       </td>
                                       <td><?php echo $fetch->created_on; ?></td>
                                       <td>
                                          <a href="viewbankaccount.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" style="margin-right:20px;"><b>View</b></a></br></br>
                                          <?php 
                                             if($fetch->created_by == $_SESSION['ERP_SESS_ID']){?>
                                          <a href="addbank.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                          <?php }?>
                                       </td>
                                    </tr>
                                    <?php $i++; } ?>
                                    <?php // Error Message For Record Not Found.
                                       if(isset($Error_message))
                                       {
                                         echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";
                                       }
                                       ?>
                                 </tbody>
                              </table>
                              <?php 
                                 //Displaying Pagination. 
                                 if(!isset($_GET['bnkname']))
                                 {
                                   echo $pagination;
                                 }
                                 ?>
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
</html>