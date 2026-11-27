<?php 
   require_once('../auth.php');
   require_once('../config.php'); 
   include "dbFun.php";
   $db = new Dbfun($con);
   $sessionid = $_SESSION['ERP_SESS_ID'];
   //======================================================================================
   # Module Name: Achievement Module
   # Page Name: achievement_list.php
   # About Page: This page is used by management team and employee for viewing List of Targets.
   # Creation By: Chinmayee Majhi
   # Creation Date: 2023-04-05
   # Modification By: Sandeep Kumar Jena
   # Modification Date: 2023-04-08
   # Linked Page(s): achv_dtls.php
   # Database Tables: target, target_dtls
   //======================================================================================
   
   
   ?>
   <!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Achievement : Suryam Group</title>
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

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->      
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>          
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <link rel="shortcut icon" href="images/favicon.png" />
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
      <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap.min.js"></script>
      <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap.min.css">
     
      <!-- Calendar -->
      <script type="text/javascript" src="../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
      <!-- //Calendar -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <!-- date picker -->
      <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
      <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
      <!-- date picker -->

      <style type="text/css">
         .form-control { padding: 5px 5px; }
      </style>
    
      <script>
         $(document).ready(function() { 
           startclock ();
         });         
      </script>
      <script>
         if ( window.history.replaceState ) {
               window.history.replaceState( null, null, window.location.href );
           }
      </script>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php');  ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row pt-2">
                  <div class="col-lg-10">
                     <h4 class="float-left"><b id="talisthdng"></b><b>Target Vs Achievement</b></h4>
                  </div>
                  <div class="col-lg-2">
                        <a class="btn btn-primary float-right" href="target_list.php">Target List</a>
                  </div>
               </div><!-- /.row -->
               <div class="row">
                    <div class="panel-body" >
                        <div class="col-lg-12" style="padding: 0px;">
                            <div class="col-lg-2" id="custoptions" style="padding-left: 0px;">
                                <!-- <label for="date">Category</label> -->
                                <select name="tcat" id="tcat" class="form-control" onchange="tvafilter()">
                                    <option value="">Select Target Category</option>
                                    <option value="1">Physical</option>
                                    <option value="2">Financial</option>
                                    <option value="3">TAT</option>
                                    <option value="4">All</option>
                                </select>
                            </div>
                            <div class="col-lg-2">
                                            <div class="form-group">
                                                <select name="dept" id="dept" class="form-control select" aria-describedby="basic-addon1" data-toggle="tooltip">
                                                    <option value="">Select Department</option>
                                                    <?php
                                                    $sql = "SELECT * FROM `hr_department` WHERE `status`='1' AND id>0 ORDER BY dept_name ASC";
                                                    $result = mysqli_query($con, $sql);

                                                    while ($row = mysqli_fetch_object($result)) {
                                                        echo '<option value="' . $row->id . '">' . $row->dept_name . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                            
                            <div class="col-lg-2">
                                    <div class="form-group">
                                        <!-- <label for="date">From Date</label> -->
                                        <input type="text" name="fdate" id="fdate" class="form-control input-sm dtt" value="<?=$created?>" readonly placeholder="Select From Date">
                                    </div>
                                 </div>
                                 <div class="col-lg-2">
                                    <div class="form-group">
                                       <!-- <label for="date">To Date</label> -->
                                       <input type="text" name="tdate" id="tdate" class="form-control input-sm dtt" value="<?=$updated?>" readonly placeholder="Select To Date">
                                    </div>
                                 </div>
                        </div>
                    </div>
            
                    <div class="panel panel-default">
                        <!-- <div class="panel-heading">
                            <strong id="talisthdng"></strong><strong> Target Vs Achievement</strong>
                        </div> -->
                        <div class="panel-body" >
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" id="talist">
                                    <thead> 
                                        <tr>
                                            <th colspan="5" style="text-align:center;">Target Details</th>
                                            <th colspan="4" style="text-align:center;">Physical (Quantity)</th>
                                            <th colspan="4" style="text-align:center;">Financial (Amount)</th>
                                            <th colspan="4" style="text-align:center;">TAT (Days)</th>
                                            <th colspan="2" style="text-align:center;">Total</th>
                                            <th></th>
                                            <th></th> 
                                        </tr>  
                                        <tr>
                                            <th>S/N</th>
                                            <th>Target No</th>
                                            <th>Target Type</th> 
                                            <th>Employee Name</th>
                                            <th>Department Name</th>
                                            <th>Target</th> 
                                            <th>Achieved</th> 
                                            <th>Achieved %</th> 
                                            <th>Wtg Achieved %</th> 
                                            <th>Target</th>
                                            <th>Achieved</th> 
                                            <th>Achieved %</th> 
                                            <th>Wtg Achieved %</th> 
                                            <th>Target</th>
                                            <th>Achieved</th> 
                                            <th>Achieved %</th> 
                                            <th>Wtg Achieved %</th> 
                                            <th>Achieved %</th> 
                                            <th>Wtg Achieved %</th> 
                                            <th>Created</th>
                                            <th>Updated</th>
                                            <th>Operation</th> 
                                        </tr> 
                                    </thead>
                                    <tbody>
                                     <?php
                                        $sql = "SELECT a.id as targetid,a.emp_id,a.tar_no,a.tar_cat,a.created,e.created as updated,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat, f.department_id,g.dept_name,d.* FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id INNER JOIN target_totals d ON d.tar_id=a.id where a.tar_no IS NOT NULL GROUP BY a.tar_no"; 
                                        $result = $con->query($sql);
                                        if($result->num_rows>0){
                                           $sl=0;
                                           $tot_ach=0;
                                           $tot_wtg_ach=0;
                                           while ($row = $result->fetch_assoc()) {
                                            $tot_ach=0;
                                            $tot_wtg_ach=0;
                                              $id=$row['targetid'];
                                              $is_ach_added=$db->shownamefromidAlt("COUNT(id)","target_achieved","tar_id='$id' LIMIT 1");
                                              $tar_no=$row['tar_no'];
                                              $tar_cat=$row['tar_cat'];
                                              $tarcatname=$db->getCatName($tar_cat);
                                              $fullname=$row['fullname'];
                                              $department=$row['dept_name'];
                                              $created=$row['created'];
                                              $created=date("h:i A, d M Y",strtotime($created));
                                              $updated = $row['updated'];
                                              $updated=date("h:i A, d M Y",strtotime($updated));
                                              $amnt=$row['tar_amnt'];

                                            $qnty=$row['tar_qty'];
                                            $tat=$row['tar_tat'];
                                            $ach_qty=$row['ach_qty'];
                                            $ach_amnt=$row['ach_amnt'];
                                            $ach_tat=$row['ach_tat'];

                                            $tot_ach+=$phy_ach_cent=$row['phy_ach_cent'];
                                            $tot_wtg_ach+=$phy_wt_ach_cent=$row['phy_wt_ach_cent'];
                                            $tot_ach+=$fin_ach_cent=$row['fin_ach_cent'];
                                            $tot_wtg_ach+=$fin_wt_ach_cent=$row['fin_wt_ach_cent'];
                                            $tot_ach+=$tat_ach_cent=$row['tat_ach_cent'];
                                            $tot_wtg_ach+=$tat_wt_ach_cent=$row['tat_wt_ach_cent'];
                                            
                                              $sl++;
                                              ?>

                                              <tr>
                                                 <td><?=$sl?></td>
                                                 <td><?=$tar_no?></td>
                                                 <td><?=$tarcatname?></td>
                                                 <td><?=$fullname?></td>
                                                 <td><?=$department?></td>
                                                 <td><?=$qnty?></td>
                                                 <td><?=$ach_qty?></td>
                                                 <td><?=$phy_ach_cent?></td>
                                                 <td><?=$phy_wt_ach_cent?></td>

                                                 <td><?=$amnt?></td>
                                                 <td><?=$ach_amnt?></td>
                                                 <td><?=$fin_ach_cent?></td>
                                                 <td><?=$fin_wt_ach_cent?></td>

                                                 <td><?=$tat?></td>
                                                 <td><?=$ach_tat?></td>
                                                 <td><?=$tat_ach_cent?></td>
                                                 <td><?=$tat_wt_ach_cent?></td>

                                                 <td><?=$tot_ach?></td>
                                                 <td><?=$tot_wtg_ach?></td>

                                                 <td><?=$created?></td>
                                                 <td><?=$updated?></td> 

                                                 <td>
                                                    <a class="btn btn-info" href="achv_dtls.php?id=<?=$id?>">Details</a>
                                                    
                                                 </td>
                                              </tr>
                                              <?php
                                           }
                                        }
                                        ?>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
       
         </div>

        <script type="text/javascript">
            $( ".dtt" ).datepicker({
                dateFormat:"yy-mm-dd",
                maxDate: 0,
                onSelect: function(dateText) {
                    //alert("hello");
                    tvafilter();                
                }
            });

            function tvafilter(){
                var tcat=$("#tcat").val();
                var fdate=$("#fdate").val();
                //alert(fdate);
                var tdate=$("#tdate").val();
                var dept=$("#dept").val();
                if(tcat==1){
                    $("#talisthdng").html("Physical ");
                }else if(tcat==2){
                    $("#talisthdng").html("Financial ");
                }else if(tcat==3){
                    $("#talisthdng").html("TAT ");
                }else if(tcat==4){
                    $("#talisthdng").html("All ");
                }else{
                    $("#talisthdng").html("");
                }
                // if(dept!='')||(dept==''){

                if((fdate!='' && tdate!='') || (fdate=='' && tdate=='')){
                    $.ajax({
                        url: "target_utility.php",
                        type: "POST",
                        data: {action : "getFltrTAList",tcat:tcat,fdate:fdate,tdate:tdate,dept:dept},
                        success: function(res){
                            //console.log(res);
                            $("#talist").html(res);
                        }

                    });
                
                }else{
                    alert("please enter from date and to date");
                }

                /*if(dept!=''){
                    $.ajax({
                        url: "target_utility.php",
                        type: "POST",
                        data: {action : "getFltrTAList",tcat:tcat,dept:dept},
                        success: function(res){
                            //console.log(res);
                            $("#talist").html(res);
                        }

                    });
                }else{
                    alert("please enter department name");

                }*/
            }

        </script>
        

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
else if (isset($action) && $action == "getFltrTAList") {
    //print_r($_POST);exit();
    $tcat = $_POST["tcat"];
    $fromdt=$_POST['fdate'];
    $todt=$_POST['tdate'];
    $department=$_POST['dept'];

    if($tcat!=''){
        $catstmt=" AND a.tar_cat='$tcat'";
    }else $catstmt='';

    if($fromdt!='' && $todt!=''){
        $dtstmt="AND a.created BETWEEN '$fromdt' AND '$todt'";
    }else $dtstmt='';

    if($department!=''){
        $deptstmt=" AND g.id='$department'";
    }else $deptstmt='';
    

    if($tcat==4)$colspn=20;
    else $colspn=12;

    $sql = "SELECT a.id as targetid,a.tar_no,a.tar_cat,a.emp_id,a.created,e.created as updated,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty, f.department_id,g.dept_name,d.* FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id INNER JOIN target_totals d ON d.tar_id=a.id where a.tar_no IS NOT NULL $catstmt $dtstm $deptstmt GROUP BY a.tar_no"; 
    //echo $sql;exit();
    $result = $con->query($sql);
    ?>
    <thead> 
        <tr>
            <th colspan="5" style="text-align:center;">Target Details</th>
            <?php if($tcat==1 || $tcat==4 || $tcat==''){ ?><th colspan="4" style="text-align:center;">Physical (Quantity)</th><?php } ?>
            <?php if($tcat==2 || $tcat==4 || $tcat==''){ ?><th colspan="4" style="text-align:center;">Financial (Amount)</th><?php } ?>
            <?php if($tcat==3 || $tcat==4 || $tcat==''){ ?><th colspan="4" style="text-align:center;">TAT (Days)</th><?php } ?>
            <th colspan="2" style="text-align:center;">Total</th>
            <th></th>
            <th></th> 
            <th></th> 
        </tr>  
        <tr>
            <th>S/N</th>
            <th>Target No</th>
            <th>Target Type</th> 
            <th>Employee Name</th>
            <th>Department Name</th>
            <?php if($tcat==4 || $tcat==''){
                for($i=0;$i<3;$i++){ ?>
                    <th>Target</th> 
                    <th>Achieved</th> 
                    <th>Achieved %</th> 
                    <th>Wtg Achieved %</th> 
                <?php }
            }else{ ?>
                <th>Target</th>
                <th>Achieved</th> 
                <th>Achieved %</th> 
                <th>Wtg Achieved %</th> 
            <?php } ?>

            <th>Achieved %</th> 
            <th>Wtg Achieved %</th> 
            <th>Created</th>
            <th>Updated</th>
            <th>Operation</th> 
        </tr> 
    </thead>
    <tbody>
        <?php
        if($result->num_rows>0){
           $sl=0;
           $tot_ach=0;
           $tot_wtg_ach=0;
           while ($row = $result->fetch_assoc()) {
              $id=$row['targetid'];
              $is_ach_added=$db->shownamefromidAlt("COUNT(id)","target_achieved","tar_id='$id' LIMIT 1");
              $tar_no=$row['tar_no'];
              $tar_cat=$row['tar_cat'];
              $tarcatname=$db->getCatName($tar_cat);
              $fullname=$row['fullname'];
              $department=$row['dept_name'];
              $created=$row['created'];
              $created=date("h:i A, d M Y",strtotime($created));
              $updated = $row['updated'];
              $updated=date("h:i A, d M Y",strtotime($updated));
              
              $amnt=$row['tar_amnt'];
              $qnty=$row['tar_qty'];
              $tat=$row['tar_tat'];
              $ach_qty=$row['ach_qty'];
              $ach_amnt=$row['ach_amnt'];
              $ach_tat=$row['ach_tat'];

              $tot_ach+=$phy_ach_cent=$row['phy_ach_cent'];
              $tot_wtg_ach+=$phy_wt_ach_cent=$row['phy_wt_ach_cent'];
              $tot_ach+=$fin_ach_cent=$row['fin_ach_cent'];
              $tot_wtg_ach+=$fin_wt_ach_cent=$row['fin_wt_ach_cent'];
              $tot_ach+=$tat_ach_cent=$row['tat_ach_cent'];
              $tot_wtg_ach+=$tat_wt_ach_cent=$row['tat_wt_ach_cent'];
              $sl++;
              ?>

              <tr>
                 <td><?=$sl?></td>
                 <td><?=$tar_no?></td>
                 <td><?=$tarcatname?></td>
                 <td><?=$fullname?></td>
                 <td><?=$department?></td>
                <?php if($tcat==1 || $tcat==4 || $tcat==''){ ?>
                     <td><?=$qnty?></td>
                     <td><?=$ach_qty?></td>
                     <td><?=$phy_ach_cent?></td>
                     <td><?=$phy_wt_ach_cent?></td>
                <?php }if($tcat==2 || $tcat==4 || $tcat==''){ ?>
                     <td><?=$amnt?></td>
                     <td><?=$ach_amnt?></td>
                     <td><?=$fin_ach_cent?></td>
                     <td><?=$fin_wt_ach_cent?></td>
                <?php }if($tcat==3 || $tcat==4 || $tcat==''){ ?>
                     <td><?=$tat?></td>
                     <td><?=$ach_tat?></td>
                     <td><?=$tat_ach_cent?></td>
                     <td><?=$tat_wt_ach_cent?></td>
                <?php } ?>
                 <td><?=$tot_ach?></td>
                 <td><?=$tot_wtg_ach?></td>
                 <td><?=$created?></td>
                 <td><?=$updated?></td>                                              
                 <td>
                    <a class="btn btn-info" href="achv_dtls.php?id=<?=$id?>">Details</a>
                    
                 </td>
              </tr>
              <?php
           }
        }else{
            ?><tr><td colspan="<?=$colspn?>" align="center"><strong style="color:red;">! Record not found</strong></td> </tr><?php
        }
        ?>
    </tbody><?php
}
                               <div class="col-md-2">
                                <div class="form-group">
                                    <label for="cat">Department</label>
                                    <select name="dept" id="dept" class="form-control select" aria-describedby="basic-addon1" data-toggle="tooltip" onchange="tlfilter()">
                                        <option value="">Select Department</option>
                                        <?php
                                        if (in_array($sessionid, $mgmtemp)) {
                                        $sql4 = "SELECT g.id,g.dept_name FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id group by g.id ORDER BY g.dept_name ASC";
                                     }else{
                                       $sql4 = "SELECT g.id,g.dept_name FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id INNER JOIN target_achieved e ON a.id=e.tar_id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where a.emp_id=$sessionid group by g.id ORDER BY g.dept_name ASC";
                                     }

                                        $result = mysqli_query($con, $sql4);
                                        while ($row = mysqli_fetch_object($result)) {
                                            echo '<option value="' . $row->id . '">' . $row->dept_name . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>                                       