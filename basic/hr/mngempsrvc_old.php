<?php require_once('../auth.php'); ?>
<?php //require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Employee Service: Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
          <!----Deenabandhu----->
      <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">
       <!----End Deenabandhu----->
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
         	startclock ();
         });
      </script>
      <script>
         $(document).ready(function() { 
            	startclock ();
           		// $('#proid').DataTable();
         $('#proid').dataTable( { // By Jitendra
         "pageLength": 50
         });
          	})
      </script>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
             <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12">
                  <h4 class="alert-success p-3 fw-bolder">Manage Old Employee Service Register</h4>
                  <div class="list_icon text-right mb-2">
                     <a href="mngempsrvc.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                  </div>

              </div>
            </div>
            <div class="row">
               <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>  
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                     <!--<div class="panel-heading" style="height:60px;">                    
                        <div class="col-lg-12" style="margin-left: 55%;">
                        
                           <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">                 
                              <form>
                                 <div class="col-lg-3 col-md-5 col-sm-5 col-xs-5">                 
                                    <select name='colname' class="form-control" id="cltrackselect" required>         
                                       <option value="">--Select--</option>                              
                                       <option value="fullname">Employee Name</option>                            
                                       <option value="dept_name">Dept Name</option>
                                       <option value="position">Position</option>
                                       <option value="lname">Location</option>
                                    </select>                  
                                 </div>
                        
                                 <div class="col-lg-3 col-md-5 col-sm-5 col-xs-5" id="cltrckfname">
                                    <input type='text' name='fname' id="fname" class="form-control" placeholder='Search' autocomplete='off' required>
                                 </div>                                                                           <div>    
                                 <input name="submitdt" id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs"/></div>
                              </form>                 
                        
                              <?php 
                           //if(isset($_GET['colname']) || isset($_GET['fname'])) { ?>
                                 <span>                     
                                    <button onClick='javascript:location.href="mngempsrvc_old.php"' class="btn btn-primary btn-xs">Refresh</button>   
                                 </span>
                              <?php 
                           //} ?>               
                           </div>            
                        </div>      
                        </div>-->
                     <!-- panel heading ends-->
                     <div class="panel-body">
                        <div class="table-responsive">
                           <table class="table table-striped" id="proid">
                              <thead class="bg-dark">
                                 <tr>
                                    <th style="width:20px;">#</th>
                                    <th>Employee Name</th>
                                    <th>Employee ID</th>
                                    <th>Department Name</th>
                                    <th>Position</th>
                                    <th>Location</th>
                                    <th>Operations</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php 
                                    // pagination
                                    /*$query = mysqli_query($con , "SELECT COUNT(*) as num  FROM `hr_employee_service_register` w, `hr_location` x, `hr_department` z, mstr_emp e, mstr_emp f WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`dept_head` = e.`id` AND w.`status`='1' AND f.`id` = w.`emp_name` AND w.`old_or_new` = 'old'");
                                    $pages = mysqli_fetch_array($query);
                                    $pages = $pages['num'];
                                    
                                    $limit =20;
                                       if (isset($_GET['page'])){
                                             $page = $_GET['page'];
                                          }
                                          else {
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
                                    
                                             $next = $showing_limit + 1;                  // Next page is page + 1
                                    
                                       $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
                                    
                                       $last_number = $lastpage-2;
                                       $pagination = "";
                                    
                                       if($lastpage > 1)
                                       {   
                                           $pagination .= "<div class=\"pagination\">";
                                       // Previous button
                                           if ($page > 1){
                                          $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                                          $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
                                       }
                                           else{
                                               $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
                                               $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 
                                       }
                                    
                                       if ($page > $last_number){
                                          for($i = $last_number; $i <= $last_number+2; $i++){
                                                   $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                          }
                                           }
                                       else{
                                           for($i = $first_number; $i <= $showing_limit; $i++){
                                                   $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                          }
                                       }
                                           // Next button
                                           if ($page < $last_number){
                                               $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
                                           $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
                                       }
                                           else{
                                               $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
                                           $pagination.= "<span class=\"disabled\">Last »|</span>";
                                       }
                                          $pagination.= "</div>\n";       
                                       }*/
                                    
                                    
                                             //if(isset($_GET['submitdt'])) // For Search 
                                     //{   
                                    
                                     //if(isset($_GET['colname'])) { $select = mysqli_real_escape_string($con,$_GET['colname']); } // Prevent SQL-Injection             
                                    
                                                 //if(isset($_GET['fname'])) { $field_name  = mysqli_real_escape_string($con,$_GET['fname']); } // Prevent SQL-Injection               
                                    
                                                 //if(isset($_GET['frmdate'])) { $frmdate   = $_GET['frmdate']; }                
                                    
                                                 //if(isset($_GET['todate'])) { $todate   = $_GET['todate']; }    
                                    
                                                 //$whr="";             
                                    
                                                 //if(isset($select) && $select!== "" && isset($field_name) && $field_name!== "" && $select !== "fullname"){$whr .= "AND `$select` LIKE '%$field_name%' ";}
                                    
                                      //else if(isset($select) && $select!== "" && isset($field_name) && $field_name!== "" && $select == "fullname"){$whr .= "AND f.`$select` LIKE '%$field_name%' ";}
                                    
                                                 //if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){$whr .= "AND `creation_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                                    
                                                 //}
                                    
                                                 //$result = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name, e.fullname, f.fullname FROM `hr_employee_service_register` w, `hr_location` x, `hr_department` z, mstr_emp e, mstr_emp f WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND f.id = w.emp_name AND w.`dept_head` = e.`id` AND w.`status`='1' AND w.`old_or_new` = 'old' ". $whr ." ");  
                                    
                                     //echo "SELECT w.*, x.lname, z.dept_name, e.fullname, f.fullname FROM `hr_employee_service_register` w, `hr_location` x, `hr_department` z, mstr_emp e, mstr_emp f WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND f.id = w.emp_name AND w.`dept_head` = e.`id` AND w.`status`='1' AND w.`old_or_new` = 'old' ". $whr ." ";
                                    
                                    //}      
                                    
                                    //else // For Normal
                                       //{
                                    if($_SESSION['ERP_SESS_ID']=='449'){
                                       $result = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name, e.fullname, f.fullname FROM `hr_employee_service_register` w, `hr_location` x, `hr_department` z, mstr_emp e, mstr_emp f WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`dept_head` = e.`id` AND w.`status`='1' AND w.`old_or_new` = 'old' AND `location_id`=2 AND `addnl_lst_wrking_dt`='0000-00-00' AND f.id = w.emp_name ORDER BY w.id DESC");
                                    }
                                    else {
                                       $result = mysqli_query($con,"SELECT w.*, w.employee_id AS empcode, x.lname, z.dept_name, e.fullname, f.fullname FROM `hr_employee_service_register` w, `hr_location` x, `hr_department` z, mstr_emp e, mstr_emp f WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND `addnl_lst_wrking_dt`='0000-00-00' AND w.`dept_head` = e.`id` AND w.`status`='1' AND w.`old_or_new` = 'old' AND f.id = w.emp_name ORDER BY w.id DESC");  
                                    }           
                                       //} 
                                    
                                    //$total_results = mysqli_num_rows($result); 
                                    
                                    //if($total_results == 0) // Set For Record Not Found 
                                    //{
                                    //$Error_message="NO RECORDS FOUND.";
                                    //}
                                    
                                    $i=1;
                                          while($fetch = mysqli_fetch_object($result))
                                          {?>
                                 <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->fullname;  ?></td>
                                    <td class="text-success"><?php echo $fetch->empcode; ?></td>
                                    <td><?php echo $fetch->dept_name; ?></td>
                                    <td><?php echo $fetch->position; ?></td>
                                    <td><?php echo $fetch->lname; ?></td>
                                    <td>
                                       <?php
                                          $dta_qry = mysqli_query($con,"SELECT `emp_name` FROM `hr_employee_service_register` WHERE `id`='$fetch->id'");
                                          $ftch_qry = mysqli_fetch_object($dta_qry);
                                          $dta = $ftch_qry->emp_name;
                                          ?>
                                       <a href="empreg_oldemp.php?id=<?php echo $dta; ?>" class="btn btn-warning btn-xs fw-bolder my-1"><i class="fa-solid fa-pen-to-square fa-sm"></i> Edit</a>
                                       <a href="viewempsvc_old.php?id=<?php echo $fetch->id; ?>" class="btn btn-primary btn-xs fw-bolder my-1"><i class="fa-solid fa-eye fa-sm"></i> View</a>
                                    </td>
                                 </tr>
                                 <?php 
                                    $i++; 
                                    } ?>
                                 <?php // Error Message For Record Not Found.
                                    //if(isset($Error_message))
                                       //{
                                       //echo "<tr align='center'><td colspan='7'> $Error_message </td></tr>";
                                       // }
                                    ?>
                              </tbody>
                           </table>
                           <?php 
                              //Displaying Pagination. 
                              //if(!isset($_GET['fname']))
                                  //{
                                 //echo $pagination;
                                 // } 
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
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <script src="<?php echo SITE_URL;?>/basic/js/custom-menu.js"></script>
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>

   </body>
</html>