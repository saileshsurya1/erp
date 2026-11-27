<?php require_once ('../auth.php'); ?>
<?php require_once ('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Live Menu Access Details : Suryam Group</title>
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
      
      <script type="text/javascript">
         $(function(){
         $('#sbmt2').click(function(){
            $(this).addClass('hide');
            $('#sbmt1').removeClass('hide');
            $('input[type=checkbox]').each(function () {
           
            });
            $('input[type=checkbox]').removeClass('chkBoxDisable1');
            
            $('select').removeAttr('disabled');
         });
         });

         function setAllCheck(role){
               


             
             var allchk = $('table').find('td:nth-child('+(role+1)+')').find('input:checkbox:not(.chkBoxDisable)');
           
           $(allchk).each(function(i){
           
           
          
           if ($('input.form-check-input'+role).is(':checked')) {
            $(allchk[i]).removeAttr("disabled"); 
            $(allchk[i]).prop('checked', 'checked');            
           
         }else{
            
             
            $(allchk[i]).removeAttr("checked");
           
         }
           
             });  
               
           
         
               
           }
         
           

           
      </script>
      <style>
         .chkBoxDisable, .chkBoxDisable1 {
            pointer-events: none;
            opacity: 0.5;
         }
      </style>
   </head>
   <body>
      <div id="wrapper">
         <div id="page-wrapper" style="margin-left: 0;">
            <i style="color:#D71313;"><?php if ($_GET['msg'] == '1')
                  {
                      echo 'All Access is Set';
                  }
                  else if ($_GET['msg'] == '2')
                  {
                      echo 'Access is Unset.';
                  } ?></i>
            <div class="row">
               <!-- Body Starts Here -->  
               <?php
                  $emp_id = $_GET['id'];
                  $last_date = date('Y-m-d');
                  
                  $sql_fetchm = mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE ((`addnl_lst_wrking_dt`='0000-00-00' OR `addnl_lst_wrking_dt`>'$last_date') AND `emp_srvc_reg_update` = '1' AND `id`= '$emp_id') ");
                  $fetchm = mysqli_fetch_object($sql_fetchm);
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
                  
                  $access_t = $fetchm->access_type;
                  
                  
                  ?>
               <div class="col-lg-12">
                  <div class="col-lg-6">
                     <div class="form-group">
                        <label for="Date">Name :</label>
                        <?php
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
                           ?>        
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="form-group">
                        <label for="Supplier Name">Department :</label>
                        <?php
                           $dept = mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$fetchm->department_id'");
                           $ftpdept = mysqli_fetch_object($dept);
                           echo $deptNm = $ftpdept->dept_name;
                           ?>
                     </div>
                  </div>
               </div>
               <div class="col-lg-12">
                  <div class="col-lg-6">
                     <div class="form-group">
                        <label for="Date">Access Type :</label>
                        
                           
                           
                           
                           <?php
                              //Fetching all access type from hr_mstr_accesstype.
                              $acc = mysqli_query($con, "SELECT * FROM hr_mstr_accesstype WHERE id='$access_t'");
                              $acc_ftch = mysqli_fetch_object($acc);
                              echo $acc_ftch->access_type; ?>
                          
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="form-group">
                        <label for="Supplier Name">Location :</label>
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
                     </div>
                  </div>
               </div>                                          
               <form method="post" action="set_live_access_check.php" style="clear:both;">
                  <input type="hidden" name="specialEmpID" value="<?php echo $fetchm->id; ?>" />
                                    
                  <h5 style="float:right;"><input type="button" name="edit" id="sbmt2" value="EDIT" class="btn btn-success "><input type="submit" name="sbmt" id="sbmt1" value="SAVE" class="btn btn-success hide"></h5>
                  <table class="table table-striped">
                     <thead>
                        <tr>
                           <th>Name of the Department</th>
                           <?php $acc = mysqli_query($con, "SELECT * FROM hr_mstr_accesstype WHERE `id`!='0'");
                                                   $a = 1;
                                                      while ($acc_ftch = mysqli_fetch_object($acc))
                                                      { ?>
                                                   <th><input type="checkbox" class="form-check-input<?php echo $a; ?> chkBoxDisable1" name="choose_user[]" value="<?php echo $_GET['id']; ?>" onChange="setAllCheck(<?php echo $a; ?>);"><?php echo $acc_ftch->access_type; ?></th>
                                                   <?php
                                                      $a++;} ?> 
                        </tr>
                     </thead>
                     <tbody id="getAccess">
                       
                                       <?php
                                       $i = 1;
                                       $sql = mysqli_query($con, "SELECT id, dept_name FROM `hr_department` WHERE id!='n\a'  ORDER BY `id`");
                                       while ($fetch = mysqli_fetch_object($sql))
                                       {
                                       ?>
                                        <tr>
                                    <td><strong><?php echo $fetch->dept_name; ?></strong> </td>
                                    <?php $acc1 = mysqli_query($con, "SELECT * FROM hr_mstr_accesstype WHERE `id`!='0'");
                                                   
                                                      while ($acc_ftch1 = mysqli_fetch_object($acc1))
                                                      {   
                                                      $rId = $acc_ftch1->id;                                                       
                                                   $query1 = mysqli_query($con, "SELECT * FROM `master_live_emp_mnu_access` WHERE `emp_id`=" . $_GET['id']);
                                                   $sql1 = mysqli_fetch_object($query1);
                                                   $arr = unserialize($sql1->dept_id);                                                   
                                                   $index = array_search($fetch->id, array_column($arr, 'deptID'));
                                                   $role = $arr[$index]['role'];
                                                   $index1 = array_search($acc_ftch1->id, array_column($role, 'roleID'));
                                                   $accType = $role[$index1]['accType'];
                                                   
                                                    
                                                   if ($accType == '1')
                                                   {
                                                       $chk = "checked";
                                                   }
                                                   else
                                                   {
                                                       $chk = "";
                                                   }
                                                   ?>
                                                   <td><input type="checkbox" class="form-check-input chkBoxDisable1" name="chk<?php echo $i.$rId;?>" value="1"  <?php echo $chk;?> /></td>
                                                   <?php
                                                      } ?> 
                                     </tr>
                                    <?php
                                     $i++;  } ?>

                       
                     </tbody>
                  </table>
               </form>
                                                         
               <!-- //Body Ends Here -->     
            </div>
            <!-- /.row -->
         </div>
         <!-- /#page-wrapper -->       
      </div>      
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>