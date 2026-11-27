<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>All Journal Expense List : Suryam Group</title>

        <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->

        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->

        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>

        <![endif]-->

         <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

        <link rel="shortcut icon" href="../../images/favicon.png" />

        <!-- Data tables-->

        <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">

        <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

        <!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>



<script>

    $(document).ready(function () {

      //Pagination numbers

      $('#dlrtbl').DataTable({

        "pagingType": "simple_numbers"

      });

    });

</script>



</head>



<body>

   <div id="wrapper">



            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               <?php require_once('../../header.php'); // include Header Portion ?>

               <?php require_once('../../menu.php'); // include Menu Portion ?>

            </nav>

        <div id="page-wrapper">

            <section class="top-sec">

               <div class="row">

                  <div class="col-lg-12 col-md-12">

                     <h4 class="page-header alert-success p-3">All Journal Expense List</h4>

                  </div>

               </div>

               <div class ="row">

                  <div class="col-lg-12 col-md-12">

                     <div class="panel panel-default">

                        <div class="panel-heading p-3">

                        </div>

                        <div class="panel-body p-2">

                           <div class="table-responsive">

                              <table id="dlrtbl" class="table table-striped table-bordered">

                                 <thead class="bg-info">

                                    <tr>

                                       <th>Slno</th>

                                       <th>Ref No.</th>

                                       <th>Expense date</th>

                                       <th>Expense Sheet Number</th>

                                       <th>Expense For</th>

                                       <th>Total Amount</th>

                                       <th>Status</th>

                                       <th>Created By</th>

                                       <th>Created On</th>

                                       <th>Operations</th>

                                    </tr>

                                 </thead>

                                 <tbody>

                                    <?php            

                                       $enteredid=$_SESSION['ERP_SESS_ID'];

                                         //$result = mysqli_query($con,"SELECT * FROM `dolr_pymnt_entry` WHERE status='1' ORDER BY `id` desc ");

                                       $result = mysqli_query($con,"SELECT * FROM `exp_journal_entry` WHERE `status`='1' ORDER BY `id` desc");

                                       $total_results = mysqli_num_rows($result); 

                                       $st=1;

                                       while($fetch=mysqli_fetch_object($result))  

                                       { ?>

                                    <tr>

                                       <td><?php  echo $st; ?></td>

                                       <?php           

                                          $empname=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");

                                          $fetchempname=mysqli_fetch_object($empname);  ?>

                                       <td><?php echo $fetch->ref_no; ?></td>

                                       <td><?php $dt = $fetch->dt; echo $dt; ?></td>

                                       <td><?php echo $fetch->shtno; ?></td>

                                       <?php

                                          $qry = mysqli_query($con,"SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");

                                                     $res = mysqli_fetch_object($qry);

                                                     if(mysqli_num_rows($qry) > 0){

                                                       //$prj_co = "mstr_emp";  

                                                       $prj_co = $res->fullname;

                                                     }else{

                                                       $qry = mysqli_query($con,"SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");

                                                       $res = mysqli_fetch_object($qry);

                                                       $prj_co = $res->emp_name;

                                                     }

                                           ?>

                                       <td><?php echo $prj_co; ?></td>

                                       <td>&#x20B9;<?php echo $fetch->total_amount; ?></td>

                                       <td>

                                   <?php
                                          $sid =$_SESSION['ERP_SESS_ID']; // $_SESSION['ERP_SESS_ID'];
                                          $expfordetail=mysqli_query($con,"SELECT * FROM mstr_emp_type WHERE emp_id='$fetch->employee_name'");
                                           $mstrdata=mysqli_fetch_object($expfordetail);
                                           $emp_type=$mstrdata->emp_type; 
                                           $prj_co=$mstrdata->prj_co; 
                                           $dept_head=$mstrdata->dept_head;
                                          if ($fetch->is_new=='1') {
                                            $sql=mysqli_query($con,"SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$fetch->id' ORDER BY `id` DESC");
                                            $fetchqapprv=mysqli_fetch_object($sql);
                                            if ($emp_type=="0") {
                                              $sqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                                              $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                              $frstapprvrid = $fetchqwerty->id;
                                              $frstapprvr = $fetchqwerty->fullname;
                                              $secsqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                                              $secfetchqwerty=mysqli_fetch_object($secsqlqwerty);
                                              $sectapprvrid = $secfetchqwerty->id;
                                              $sectapprvr = $secfetchqwerty->fullname;

                                            }else{
                                              $secsqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                                              $secfetchqwerty=mysqli_fetch_object($secsqlqwerty);
                                              $sectapprvrid = $secfetchqwerty->id;
                                              $sectapprvr = $secfetchqwerty->fullname;
                                            }
                                           
                                            if ($fetchqapprv->aprvl_stg=="0" && $emp_type=="0" && $fetch->finl_aprvl=='0') {
                                              echo '<span style="color:red">Pending with </b>'; 
                                              echo $frstapprvr;
                                              echo '</span>'; 
                                             
                                            }
                                            if ($fetchqapprv->aprvl_stg=="1" && $emp_type=="0" && $fetch->finl_aprvl=='0') {
                                              
                                              echo '<span style="color:red">Pending with </b>'; 
                                              echo $sectapprvr;
                                              echo '</span>'; 
                                            }
                                            if ($fetchqapprv->aprvl_stg=="0" && $emp_type=="1" && $fetch->finl_aprvl=='0') {
                                              echo '<span style="color:red">Pending with </b>'; 
                                              echo $sectapprvr;
                                              echo '</span>'; 

                                            }
                                            if ($fetchqapprv->aprvl_stg=="1" && $emp_type=="1" && $fetch->finl_aprvl=='0') {
                                              echo '<span style="color:red">Pending with </b>'; 
                                              echo $sectapprvr;
                                              echo '</span>'; 
                                              
                                            }
                                            if ($fetchqapprv->aprvl_stg=="2" && $fetch->finl_aprvl=='0') {
                                             echo '<span style="color:red">Pending with Sasmita Pradhan</b></span>';

                                            }
                                            if($fetch->finl_aprvl=='1'){
                                            echo '<span style="color:green"><b>Approved</b></span>';
                                            }else if($fetch->finl_aprvl=='2'){
                                            echo '<span style="color:red"><b>Cancelled</b></span>';
                                            }else if($fetch->finl_aprvl=='3'){
                                            echo '<span style="color:red"><b>Rechecked</b></span>';
                                            }
                                          }else{
                                            
                                          $sql=mysqli_query($con,"SELECT * FROM exp_journal_approval WHERE journal_id='$fetch->id'");
                                          $fetchqapprv=mysqli_fetch_object($sql);
                                            if ($emp_type=="0") {
                                              $sqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                                              $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                              $frstapprvrid = $fetchqwerty->id;
                                              $frstapprvr = $fetchqwerty->fullname;
                                              $secsqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                                              $secfetchqwerty=mysqli_fetch_object($secsqlqwerty);
                                              $sectapprvrid = $secfetchqwerty->id;
                                              $sectapprvr = $secfetchqwerty->fullname;

                                            }else{
                                              $secsqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                                              $secfetchqwerty=mysqli_fetch_object($secsqlqwerty);
                                              $sectapprvrid = $secfetchqwerty->id;
                                              $sectapprvr = $secfetchqwerty->fullname;
                                            }

                                            if($emp_type=="0" && $fetchqapprv->pro_co_status=="0" && $fetch->finl_aprvl=='0'){
                                              echo '<span style="color:red">Pending with </b>'; 
                                              echo $frstapprvr;
                                              echo '</span>'; 
                                            }
                                            if($emp_type=="0" && $fetchqapprv->pro_co_status=="1" && $fetchqapprv->depthd_status=="0" && $fetch->finl_aprvl=='0'){
                                              echo '<span style="color:red">Pending with </b>'; 
                                              echo $sectapprvr;
                                              echo '</span>'; 
                                            }

                                            if($emp_type=="1" && $fetchqapprv->depthd_status=="0" && $fetch->finl_aprvl=='0'){ 
                                              echo '<span style="color:red">Pending with </b>'; 
                                              echo $sectapprvr;
                                              echo '</span>'; 
                                            }
                                            if($fetchqapprv->depthd_status=="1" && $fetchqapprv->comm_emp_status=="0" && $fetch->finl_aprvl=='0'){ 
                                              echo '<span style="color:red">Pending with Sasmita Pradhan</b></span>'; 
                                            }
                                            if($fetch->finl_aprvl=='1'){
                                            echo '<span style="color:green"><b>Approved</b></span>';
                                            }else if($fetch->finl_aprvl=='2'){
                                            echo '<span style="color:red"><b>Cancelled</b></span>';
                                            }else if($fetch->finl_aprvl=='3'){
                                            echo '<span style="color:red"><b>Rechecked</b></span>';
                                            }
                                          }
                                        ?>

                                       </td>

                                       <td><?php  echo  $fetchempname->fullname;  ?></td>

                                       <td><?php $crtd=$fetch->created_on; echo date('Y-m-d',strtotime($crtd)); ?></td>

                                       <th class="text-center">

                                          <a href="viewjournalentry.php?id=<?php echo $fetch->id; ?>" class="text-decoration-none">

                                             <button type="button" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> VIEW</button>

                                          </a>

                                       </th>

                                    </tr>

                                    <?php $st++; 

                                       }

                                       // Error Message For Record Not Found.

                                       ?>

                                 </tbody>

                              </table>

                           </div>

                           <!-- /.table-responsive -->

                        </div>

                        <!-- panel body ends-->

                     </div>

                  </div>

               </div><!-- /row ends here -->

            </section>

         </div><!-- /#page-wrapper -->

<?php require_once('../../footer.php'); ?>

   </div>



<!-- /#wrapper -->

 <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->     

        <script src="../../js/startmin.js"></script>

</body>



</html>