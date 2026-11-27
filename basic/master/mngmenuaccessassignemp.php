<?php require_once ('../auth.php'); ?>
<?php require_once ('../config.php');?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Menu Access : Suryam Group</title>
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
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and retailia queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->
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
         
         
         .notfound{
         display: none;
         }
      </style>
      <script>
         function showlist()
         {
         $("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>');
          var dept_nm = $('#dept').val();
          var loc = $('#loc').val();          
          var emp = $('#emp_nm').val();
           
           $('#emp_nm').val('');
            $.ajax({
              url:"get_menu_access.php",
              data:{dept:dept_nm,loc:loc},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);                  
                  $("#suppdtls").html(resp);
              }
            });
                    
         } 
         
         function fullscreen()
         {
           $('.sidebar').hide();
           $('#page-wrapper').css("margin-left","0px");
           $('#maxim').hide();
           $('#minim').show();
         } 
         
         function miniscreen()
         {
           $('.sidebar').show();
           $('#page-wrapper').css("margin-left","200px");
           $('#minim').hide();
           $('#maxim').show();
         }
         
      </script>
      <script>
      $(document).ready(function() {
        
          $('#emp_nm').keyup(function(){                  
              var search = $(this).val();                    
              $('table tbody tr').hide();
             
              var len = $('table tbody tr:not(.notfound) td:nth-child(2):contains("'+search+'")').length; 
                                                  
              if(len > 0){
                $('table tbody tr:not(.notfound) td:contains("'+search+'")').each(function(){
                    $(this).closest('tr').show();
                });
              }else{
                $('.notfound').show();
              }                    
          });                
      $.expr[":"].contains = $.expr.createPseudo(function(arg) {
          return function( elem ) {
              return $(elem).text().toUpperCase().indexOf(arg.toUpperCase()) >= 0;
          };
      });
      });
      
      
   </script>
      
   </head>
   <body>
      <?php include("../includes/loader.php"); ?>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once ('../header.php'); // include Header Portion
               ?> 
            <?php require_once ('../menu.php'); // include Menu Portion
               ?>             
         </nav>
         <div id="page-wrapper">
            <div class="row">
               <div class="col-lg-12">
                  <h4 class="page-header"><button type="button" id="maxim" class="btn btn-default" onclick="fullscreen();" title="click here to fullscreen">
                     <i class="fa fa-arrow-left"></i>
                     </button>
                     <button type="button" id="minim" class="btn btn-default" onclick="miniscreen();" title="click here to smallscreen" style="display: none;">
                     <i class="fa fa-arrow-right" aria-hidden="true"></i>
                     </button>Manage Menu Access<span style="float:right;"><a href="mngmenuaccess.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a></span>
                  </h4>
               </div>
               <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
               <!-- Body Starts Here -->
               <!-- Body Starts Here --> 
               <div class="col-lg-12">
                  <div class="panel panel-default">
                     <div class="panel-heading">
                        <div class="row">
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                              <select name="dept" class="form-control" id="dept">
                                 <option value="">---Select Department---</option>
                                 <option value="0">On Assign</option>
                                 <?php $result = mysqli_query($con, "SELECT id, dept_name FROM `hr_department` WHERE id!='n\a'  ORDER BY `id`");
                                    while($fetch=mysqli_fetch_object($result))
                                       {?>
                                 <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->dept_name; ?></option>
                                 <?php   
                                    } ?>  
                              </select>
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                              <select name="loc" class="form-control" id="loc">
                                 <option value="">---Select Location---</option>
                                 <?php $result = mysqli_query($con,"SELECT * FROM `hr_location` WHERE `status`='1' ORDER BY `lname`"); 
                                    while($fetch=mysqli_fetch_object($result))
                                       {?>
                                 <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->lname; ?></option>
                                 <?php   
                                    } ?>  
                              </select>
                           </div>
                           <div class="col-lg-3">
                              <input type="button" name="submit" class="btn btn-primary" value="Search" onClick="showlist()" />
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">&nbsp;</div>
                           <div class="col-lg-3">
                              <input type="text" name="emp_nm" id="emp_nm" class="form-control" placeholder="Search by Employee Name" />
                           </div>
                           <!-- /.col-lg-12 -->
                        </div>
                     </div>
                     <div class="panel-body">
                        <form name="form" method="POST" class="forms-sample">
                           <?php $last_date = date('Y-m-d');
      
                           $sql_fetchm = mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE ((`addnl_lst_wrking_dt`='0000-00-00' OR `addnl_lst_wrking_dt`>'$last_date') AND `emp_srvc_reg_update` = '1') ");
                           ?>
                           <div class="panel panel-info" id="suppdtls">
                              <div class="table-responsive">
                                 <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                       <tr class="stickones"style="background-color:#a2fc8b;">
                                          <th scope="col">Sl. No</th>
                                          <th scope="col">EMPLOYEE NAME</th>
                                          <th scope="col">EMPLOYEE ID</th>
                                          <th scope="col">DEPARTMENT</th>
                                          <th scope="col">POSITION</th>
                                          <th scope="col">LOCATION</th>
                                          <th scope="col">ACCESS TYPE</th>
                                          <th scope="col">OPERATION</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                              <tr>
                              <?php
                                 $i = 1;
                                 while ($fetchm = mysqli_fetch_object($sql_fetchm))
                                 {
                                 
                                     if ($fetchm->ref_id == 0)
                                     {
                                         $emp_id = $fetchm->emp_name;
                                     }
                                     else
                                     {
                                         $query6 = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `mstr_ref_id` = '$fetchm->ref_id'");
                                         $exp6 = mysqli_fetch_object($query6);
                                         $emp_id = $exp6->id;
                                     }
                                 
                                 ?>
                                 <td><?php echo $i; ?></td>
                                 <td>
                                    <?php
                                       if (isset($fetchm->emp_name))
                                       {
                                           if ($fetchm->ref_id == 0)
                                           {
                                               $emp_name = $fetchm->emp_name;
                                               $query5 = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$emp_name'");
                                               $exp5 = mysqli_fetch_object($query5);
                                       
                                               echo $empNm = $exp5->fullname;
                                           }
                                           else
                                           {
                                               echo $empNm = $fetchm->emp_name;
                                           }
                                       } ?>
                                 </td>
                                 <td><?php echo $fetchm->employee_id;?></td>
                                 <td>
                                    <?php
                                       $dept = mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$fetchm->department_id'");
                                       $ftpdept = mysqli_fetch_object($dept);
                                       echo $deptNm = $ftpdept->dept_name;
                                       ?>
                                 </td>
                                 <td><?php echo $fetchm->position;?></td>
                                 <td>
                                    <?php
                                       $query11 = mysqli_query($con, "SELECT `location` FROM `hr_assignment_promotion_archive` WHERE `promotion_final_status`='Raised' AND `row_id` = '$fetchm->id' ORDER BY `id` DESC");
                                       
                                       $count6 = mysqli_num_rows($query11);
                                       if ($count6 > 0)
                                       {
                                           $exp2 = mysqli_fetch_object($query11);
                                           $loc = $exp2->location;
                                       }
                                       else
                                       {
                                           $loc = $fetchm->location_id;
                                       }
                                       $locp = mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$loc'");
                                       $ftploc = mysqli_fetch_object($locp);
                                       echo $locTyp = $ftploc->lname;
                                       ?>
                                 </td>
                                 <td>
                                    <?php
                                       $access_t = $fetchm->access_type;
                                       $ftch_access = mysqli_query($con, "SELECT access_type FROM hr_mstr_accesstype WHERE id = '$access_t'");
                                       $ftch_access_rs = mysqli_fetch_object($ftch_access);
                                       echo $accTyp = $ftch_access_rs->access_type;
                                       ?>
                                 </td>
                                 <td>
                                    <a onClick="window.open('getassignmnudetails.php?id=<?php echo $fetchm->id; ?>', '_blank','width=960,height=500')" style="text-decoration:none;" class="btn btn-success btn-xs"   ><b>View</b></a>                         
                                    <!-- Modal -->                           
                                 </td>
                              </tr>
                              <?php
                                 $i++;
                                 } ?>
                              <tr class='notfound'>
                                 <td colspan='30'>
                                    <center>No Record Found</center>
                                 </td>
                              </tr>
                              </tbody>
                        </table>
                     </div>
                           </div>
                        </form>
                     </div>
                     <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
               </div>
               <!-- //Body Ends Here -->      
            </div>
            <!-- /.row -->
         </div>
         <!-- /#page-wrapper -->  
         <?php require_once ('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>  
   </body>
</html>