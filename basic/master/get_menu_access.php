<?php require_once ('../auth.php');
   include ("../config.php"); ?>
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
<div class="container-fluid">
   <!-- Body Starts Here -->
   <?php
      $whr = '';
      if (isset($_POST['dept']))
      {
          $dept = $_POST['dept'];
          if ($dept != '')
          {
              $whr .= " AND `department_id` = $dept ";
      
          }
      }
      if (isset($_POST['loc']))
      {
          $loc = $_POST['loc'];
          if ($loc != '')
          {
              $whr .= " AND `location_id` = $loc ";
      
          }
      }
      
      $last_date = date('Y-m-d');
      
      $sql_fetchm = mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE ((`addnl_lst_wrking_dt`='0000-00-00' OR `addnl_lst_wrking_dt`>'$last_date') AND `emp_srvc_reg_update` = '1' $whr) ");
      
      ?>
   <div class="row">
      <div class="panel panel-default">
         <!-- /.panel-heading --> 
         <div class="panel-body" style="padding:0;">
            <div class="table-responsive">
               <table class="table table-striped table-bordered table-hover">
                  <thead>
                     <tr class="stickones"style="background-color:#a2fc8b;">
                        <th scope="col">Sl. No</th>
                        <th scope="col">EMPLOYEE NAME</th>
                        <th scope="col">DEPARTMENT</th>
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
                        <td>
                           <?php
                              $dept = mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$fetchm->department_id'");
                              $ftpdept = mysqli_fetch_object($dept);
                              echo $deptNm = $ftpdept->dept_name;
                              ?>
                        </td>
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
            <!-- /.table-responsive -->                                
         </div>
         <!-- /.panel-body -->
      </div>
      <!-- /.panel -->
   </div>
   <!-- //Body Ends Here -->      
</div>
<!-- /.row -->
