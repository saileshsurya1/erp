    <?php require_once('../auth.php'); ?>
    <?php require_once('../config.php'); ?>
    <!-- 
                ::Page Nomenclature::

                # Module Name: HR
                # Page Name: department_hl.php
                # About Page: This page is used for assign hierarchy level.

                # Creation By: Sradha Suman Behera
                # Creation Date: 2021-09-17 

                # Modification By: 
                # Modification Date: 

                # Linked Page(s): 
                # Database Tables: hr_dept_hierarchy_assign
            -->
    <!---------------------Starting of Insert Code------------------->
    <?php //----------------------- Code for verify deduction.
    /*if (isset($_POST['hsbmt'])) {//------check the function.
    //--------Loop Starts here.

    $verifykey = 0; 
    echo "<pre>";print_r(count($_REQUEST['h_level']));
     foreach($_REQUEST["srvc_id"] as $value){//------loop for checked data
      //$srvc_id=$_REQUEST['srvc_id'][$value];
         //echo $srvc_id;
          $h_level = $_REQUEST['h_level'][$verifykey];

          $access_type = $_REQUEST['access_type'][$verifykey];
          $reporting_person = $_REQUEST['reporting_person'][$verifykey];
          $vertical_head = $_POST['vrtclhead'];
        // echo $vertical_head; 
        //echo "UPDATE `hr_employee_service_register` SET `hierarchy_level`='$h_level', `access_type`='$access_type',`reporting_person` = '$reporting_person', `vertical_head`='$vertical_head'  WHERE `id`='$value'"; exit;
      $assign_hl=mysqli_query($con,"UPDATE `hr_employee_service_register` SET `hierarchy_level`='$h_level', `access_type`='$access_type',`reporting_person` = '$reporting_person', `vertical_head`='$vertical_head'  WHERE `id`='$value'");
        $verifykey++; 
     }

     //added by smita mishra...dt:15/03/2022...for updating in promotion table...start... 
     //TO UPDATE VERTICAL HEAD IN 'hr_employee_service_register_demo_promot' TABLE(Promotion Section)... 
    foreach($_REQUEST["srvc_id"] as $verifykey=>$value){
     $srvc_id=$_REQUEST['srvc_id'][$verifykey];
     $vertical_head = $_POST['vrtclhead'];
     //echo $srvc_id;
     $gt_id = mysqli_query($con,"SELECT ref_id, emp_name FROM `hr_employee_service_register` WHERE id='$srvc_id'");
     $ftch_id = mysqli_fetch_object($gt_id);
     $emp_name= $ftch_id->emp_name;
     $ref_id = $ftch_id->ref_id;
     $dptmnt = $_POST['dept'];
     //echo $dptmnt;

     //if($assign_hl){
         if($ref_id == '0'){
            $assign_hl1=mysqli_query($con,"UPDATE `hr_employee_service_register_demo_promot` SET `vert_head`='$vertical_head' WHERE `emp_name`='$emp_name' AND `department_id`='$dptmnt'");
         } else if($ref_id != '0'){
            $assign_hl1=mysqli_query($con,"UPDATE `hr_employee_service_register_demo_promot` SET `vert_head`='$vertical_head' WHERE `ref_id`='$ref_id' AND `department_id`='$dptmnt'");

         }

    //}
    }

    //TO UPDATE VERTICAL HEAD IN 'hr_employee_service_register_demo' TABLE(Leave Assignment Section)...
    foreach($_REQUEST["srvc_id"] as $verifykey=>$value){
     $srvc_id=$_REQUEST['srvc_id'][$verifykey];
     $vertical_head = $_POST['vrtclhead'];
     //echo $srvc_id;
     $gt_id = mysqli_query($con,"SELECT ref_id, emp_name FROM `hr_employee_service_register` WHERE id='$srvc_id'");
     $ftch_id = mysqli_fetch_object($gt_id);
     $emp_name= $ftch_id->emp_name;
     $ref_id = $ftch_id->ref_id;
     $dptmnt = $_POST['dept'];
     //echo $dptmnt;

     //if($assign_hl){
         if($ref_id == '0'){
            $assign_hl1=mysqli_query($con,"UPDATE `hr_employee_service_register_demo` SET `vrticl_hd`='$vertical_head' WHERE `emp_name`='$emp_name' AND `department_id`='$dptmnt'");
         } else if($ref_id != '0'){
            $assign_hl1=mysqli_query($con,"UPDATE `hr_employee_service_register_demo` SET `vrticl_hd`='$vertical_head' WHERE `ref_id`='$ref_id' AND `department_id`='$dptmnt'");

         }

    //}
    }
    //added by smita mishra...dt:15/03/2022...for updating in promotion table...end... 
     //------------------------------------------Loop Ends Here
        $vertical_head = $_POST['vrtclhead'];
          $dept = $_POST['dept'];
         $assign_vhead=mysqli_query($con,"UPDATE `hr_department` SET `vertical_head`='$vertical_head' WHERE `id`='$dept'");

        ?>
      <script>window.location.href = "<?php echo SITE_URL; ?>/basic/hr/department_hl.php";</script>

    <?php } */?>
    <!---------------------Ending of Insert Code------------------->
    <!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="utf-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1">

            <title>Department Planning : Suryam Group</title>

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
            <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
            <![endif]-->


            <link rel="shortcut icon" href="../images/favicon.png" />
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

            <!-- moment.js CDNs -->
            <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
            <!-- moment.js CDNs -->
            <script src="https://code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
            <!-- selectize CDNs -->
            <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
            <!-- selectize CDNs -->

            <!--Clock-->
            <script src="../js/clock.js" type="text/javascript"></script>

            <script>

            $(document).ready(function() { 

            startclock ();

            })

            </script>


    <!------------------------------------------Script for Show and Hide side menu -->
      <script>
      function myFunction() {
      var x = document.getElementById("myDIV");
         var y = document.getElementById("page-wrapper");
      if (x.style.display === "none") {
        x.style.display = "block";
          y.style.marginLeft = "";

      } else {
        x.style.display = "none";

          y.style.marginLeft = "0";
      }
    }

    </script>

    <style>
    .tabs-left, .tabs-right {
        border-bottom: none;
        padding-top: 2px;
    }
    .tabs-left {
        border-right: 1px solid #ddd;
    }
    .tabs-right {
        border-left: 1px solid #ddd;
    }
    .tabs-left>li, .tabs-right>li {
        float: none;
        margin-bottom: 2px;
    }
    .tabs-left>li {
        margin-right: -1px;
    }
    .tabs-right>li {
        margin-left: -1px;
    }
    .tabs-left>li.active>a, .tabs-left>li.active>a:hover, .tabs-left>li.active>a:focus {
        border-bottom-color: #ddd;
        border-right-color: transparent;

    }
    .tabs-right>li.active>a, .tabs-right>li.active>a:hover, .tabs-right>li.active>a:focus {
        border-bottom: 1px solid #ddd;
        border-left-color: transparent;
    }
    .tabs-left>li>a {
        border-radius: 4px 0 0 4px;
        margin-right: 0;
        display:block;
    }
    .tabs-right>li>a {
        border-radius: 0 4px 4px 0;
        margin-right: 0;
    }
    .vertical-text {
        margin-top:50px;
        border: none;
        position: relative;
    }
    .vertical-text>li {
        height: 20px;
        width: 120px;
        margin-bottom: 100px;
    }
    .vertical-text>li>a {
        border-bottom: 1px solid #ddd;
        border-right-color: transparent;
        text-align: center;
        border-radius: 4px 4px 0px 0px;
    }
    .vertical-text>li.active>a, .vertical-text>li.active>a:hover, .vertical-text>li.active>a:focus {
        border-bottom-color: transparent;
        border-right-color: #ddd;
        border-left-color: #ddd;
    }
    .vertical-text.tabs-left {
        left: -50px;
    }
    .vertical-text.tabs-right {
        right: -50px;
    }
    .vertical-text.tabs-right>li {
        -webkit-transform: rotate(90deg);
        -moz-transform: rotate(90deg);
        -ms-transform: rotate(90deg);
        -o-transform: rotate(90deg);
        transform: rotate(90deg);
    }
    .vertical-text.tabs-left>li {
        -webkit-transform: rotate(-90deg);
        -moz-transform: rotate(-90deg);
        -ms-transform: rotate(-90deg);
        -o-transform: rotate(-90deg);
        transform: rotate(-90deg);
    }

    .table-responsive {

      overflow-x: auto;
          overflow-y: hidden;

    }
        </style>


      </head>
        <body>
            <div id="wrapper">

                                                     <!-- Navigation -->
                                                     <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">

                                                           <?php require_once('../header.php'); // include Header Portion ?>

                                                            <div id="myDIV">

                                                                 <?php require_once('../menu.php'); // include Menu Portion ?>
                                                            </div>

                                                     </nav>

                               <div id="page-wrapper">
                                                     <div class="row">
                                                        <div class="col-lg-12">
                                                           <h4 class="page-header" style="color:#296c77;">Department</h4>
                                                        </div><!-- /.col-lg-12 -->

                                                     </div>


                                                      <div class="row"><!-- /.row -->
                                                           <!-- Body Starts Here -->
                                                             <span style="float:right;">
                                                               <!-- <a href="mng_fnfsettlement_statement.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button></a>-->
                                                             </span>
                                                             <span style="float:left;">
                                                              <button onclick="myFunction()"><i class="fa fa fa-arrows-h" aria-hidden="true"></i></button>
                                                             </span>
                                                                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>";} ?>

                                                      </div>


    <!--Row for tab content-->             
                                        <div class="row" style="min-height:600px; margin-top:20px;">
                                                               <div class="col-lg-12">
                                                                  <div class="col-lg-2">
                                                           <!-- required for floating -->
                                                           <!-- Nav tabs -->
                                                                       <ul class="nav nav-tabs tabs-left">
                                                            <!-- Here the while loop used for fetching department id and name for inner side navigation bar ---------->                   
                                                                          <?php
                                                                            $i = 1;
                                                                              $sql = mysqli_query($con,"SELECT id, dept_name FROM `hr_department` WHERE id!='n\a' ");
                                                                              while($fetch = mysqli_fetch_object($sql)){
                                                                           ?>
                                                                             <li class="tab" id="ac<?php echo $i;?>"  > <a href="#tab_default<?php echo $fetch->id;?>"  data-toggle="tab"><b style><?php echo $fetch->dept_name;?></b></a> </li>

                                                                                <script>
                                                                                  $(document).ready(function(){
                                                                                  $("#ac1").addClass("active");
                                                                                  $("#tab_default<?php echo $fetch->id;?>:first-child").addClass("active");


                                                                                   //$(this).closest('li').addClass('active');
                                                                                  });
                                                                               </script>


                                                                           <?php $i++;} ?>
                                                                       </ul>
                                                                  </div>

                                                                  <div class="col-lg-10">
                                                          <!-- Tab panes -->



            <?php 
            //Fetching access type and hierarchy level to give access.
            $session_id = $_SESSION['ERP_SESS_ID'];
            //echo $session_id;
            $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
            $res = mysqli_fetch_object($qry);
            $a = $res->mstr_ref_id;
            if($a == 0){
              $qry1 = mysqli_query($con, "SELECT department_id, hierarchy_level, access_type FROM hr_employee_service_register WHERE emp_name='$session_id'");
              $res1 = mysqli_fetch_object($qry1);

              $dept = $res1->department_id;
              $h_level = $res1->hierarchy_level;
              $access_type = $res1->access_type;

            } else {
              $qry2 = mysqli_query($con, "SELECT department_id, hierarchy_level, access_type FROM hr_employee_service_register WHERE ref_id='$a'");
              $res2 = mysqli_fetch_object($qry2);
              $dept = $res2->department_id;
              $h_level = $res2->hierarchy_level;
              $access_type = $res2->access_type;


            }

            ?>


                                                                      <div class="tab-content">
                                                          <!--Here the while loop used for fetching department id to use in fetching employee details as per department id. >
                                                                         <?php
                                                                           $j = 1;
                                                                           $sql1 = mysqli_query($con,"SELECT id, dept_name FROM `hr_department` WHERE id!='n\a' ");
                                                                           while($fetch1 = mysqli_fetch_object($sql1)){

                                                                          ?>
        <!---------------Tab details-------->                          <div class="tab-pane fade in" id="tab_default<?php echo $fetch1->id;?>">
            <div id="sndmsg<?php echo $fetch1->id;?>"></div>

                                                    <form action="" method="post">
                                                                     <div class="table-responsive">

                                                                           <table class="table table-striped" id="<?php echo $fetch1->id;?>">

                                                                           <thead style="background-color:#296c77;color:white; height:100%"> 

                                                                              <tr> 

                                                                                <th>#</th>

                                                                                <th>Name</th>

                                                                                <th>Designation</th>

                                                                                <th>Location</th>

                                                                                <th>Location Type</th>

                                                                                <th>Mob.</th>


                                                                                <th>Email</th>

                                                                                <th>Hierarchy Level</th> 

                                                                                <th>Access Type</th> 

                                                                                <th>Reporting Person</th> 


                                                                             </tr> 

                                                                          </thead> 

                                                                         <tbody>



    <?php 

            $sdept = $fetch1->id;
            $current_dt = date('Y-m-d');                      
            //echo $sdept;
            $result = mysqli_query($con,"SELECT x.id, x.ref_id, x.emp_name, x.position, x.location_id, x.hierarchy_level, x.access_type, x.reporting_person,x.department_id, y.lname, y.loc_type FROM hr_employee_service_register x, hr_location y WHERE x.location_id=y.id AND x.department_id= '$sdept' AND (x.addnl_lst_wrking_dt = '0000-00-00' OR x.addnl_lst_wrking_dt>'$current_dt' )");
        /*echo "SELECT x.id, x.ref_id, x.emp_name, x.position, x.location_id, x.hierarchy_level, x.access_type, x.reporting_person,x.department_id, y.lname, y.loc_type FROM hr_employee_service_register x, hr_location y WHERE x.location_id=y.id AND x.department_id= '$sdept' AND (x.addnl_lst_wrking_dt>'$current_dt' OR x.addnl_lst_wrking_dt = '0000-00-00' OR x.addnl_lst_wrking_dt!='$current_dt')";
    */

    $a=1;

        while($fetch=mysqli_fetch_object($result))

            {
            //Conditions for data entry access
    if($dept=='11' && $h_level=='1'){$readonly = '';} else if($session_id == '74'){$readonly = '';}else if($session_id == '1'){$readonly = '';}else if($session_id == '2'){$readonly = '';}else if($session_id == '427'){$readonly = '';}else if($session_id == '312'){$readonly = '';} else if($dept!=$sdept){$readonly = 'disabled';}else{$readonly = '';}
    $items = array();
    $result1 = mysqli_query($con,"SELECT `hierarchy_level` FROM `hr_employee_service_register` WHERE `department_id`= '$sdept' AND (`addnl_lst_wrking_dt` = '0000-00-00' OR `addnl_lst_wrking_dt`>'$current_dt' ) AND `hierarchy_level` <> '0'");
    while($fetch1=mysqli_fetch_object($result1))

            {
                $items[] = $fetch1->hierarchy_level;
            }
    ?>

                                                                          <tr> 

                                                                            <td><?php echo $a; ?></td> 

                                                                            <td><?php 
                                                                            //Fetching names as per service register ID's.

                                                                                    if($fetch->ref_id != 0){
                                                                                       echo $fetch->emp_name; 
                                                                                      } else{
                                                                                         $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->emp_name'");
                                                                                         $ftchnmres = mysqli_fetch_object($ftchnmqry);
                                                                                         echo $ftchnmres->fullname;
                                                                                        }

                                                                                     if($fetch->ref_id == 0)
                                                                                        {
                                                                                         $mstr_id = $fetch->emp_name; 
                                                                                      }else{
                                                                                          $ftchidqry = mysqli_query($con, "SELECT id FROM mstr_emp WHERE mstr_ref_id = '$fetch->ref_id'");
                                                                                          //echo mysqli_error($con);
                                                                                          $ftchidqry_rs = mysqli_fetch_object($ftchidqry);
                                                                                           $mstr_id = $ftchidqry_rs->id;
                                                                                           }


                                                                                ?>
                                                                                <input type="hidden" name="srvc_id[]" value="<?php echo $fetch->id; ?>">
                                                                            </td>

                                                                            <td><?php echo $fetch->position; ?></td>

                                                                            <td><?php echo $fetch->lname; ?></td>

                                                                            <td><?php echo $fetch->loc_type; ?></td>

                                                                            <td>Mob.</td>

                                                                            <td>Email</td>



                                                                            <td >                                                                           
                                                                                <div id="fields-list">
                                                                                <select class="form-control sel_hlevel" name="h_level[]" id ="h_level1<?php echo $a.$sdept;?>" <?php echo $readonly;?>>
                                                                                 <?php
                                                                                //Fetching hierarchy level as per service register.
                                                                                    $hlvl = $fetch->hierarchy_level;
                                                                                    $ftch_hl_desig = mysqli_query($con,"SELECT habbreviation FROM hr_mstr_hierarchy WHERE id = '$hlvl'");
                                                                                    //echo mysqli_error($con);
                                                                                    $ftch_hl_desig_rs = mysqli_fetch_object($ftch_hl_desig);
                                                                                 ?>
                                                                                   <option value="<?php echo $fetch->hierarchy_level;?>"><?php echo $ftch_hl_desig_rs->habbreviation;?></option>

                                                                                   <option>Select </option>

                                                                               <?php 
                                                                                //Fetching all hierarchy levels from hr_mstr_hierarchy.
                                                                                  $hir = mysqli_query($con,"SELECT * FROM hr_mstr_hierarchy");
                                                                                    while($hir_ftch = mysqli_fetch_object($hir)){?>
                                                                                <option value="<?php echo $hir_ftch->id;?>" <?php if (in_array($hir_ftch->id, $items)) { echo "disabled";}?>><?php echo $hir_ftch->habbreviation;?></option>
                                                                               <?php } ?>
                                                                                    </select></div>

                                                                           </td>  

                                                                           <td><select class="form-control" name="access_type[]" <?php echo $readonly;?>>
                                                                               <?php
                                                                                //Fetching access type as per service register.
                                                                                    $access_t = $fetch->access_type;
                                                                                    $ftch_access = mysqli_query($con,"SELECT access_type FROM hr_mstr_accesstype WHERE id = '$access_t'");
                                                                                    //echo mysqli_error($con);
                                                                                    $ftch_access_rs = mysqli_fetch_object($ftch_access);
                                                                                 ?>
                                                                                   <option value="<?php echo $fetch->access_type;?>"><?php echo $ftch_access_rs->access_type;?></option>

                                                                                   <option>Select </option>
                                                                               <?php 
                                                                                  //Fetching all access type from hr_mstr_accesstype.

                                                                                   $acc = mysqli_query($con,"SELECT * FROM hr_mstr_accesstype");
                                                                                       while($acc_ftch = mysqli_fetch_object($acc)){?>
                                                                                       <option value="<?php echo $acc_ftch->id;?>"><?php echo $acc_ftch->access_type;?></option>
                                                                                       <?php } ?>
                                                                               </select>
                                                                            </td>
                                                                            <td>


                                                                            <div id="reporting_person">

                                                                      <!-- //Used For Auto Typing Search -->
                                                                                     <?php 
                                                                                    if($dept != '11'){
                                                                                  ?>


                                                                                <script type="text/javascript">
                                                                                   $(document).ready(function()  {

                                                                                    $('#reporting_person1<?php echo $a.$sdept;?>').selectize();
                                                                                     });
                                                                                </script>
                                                                                <?php }?>
                                                                        <!-- Used For Auto Typing Search end -->
                                                                                <?php 
                                                                                    if($dept=='11' && $h_level=='1'){
                                                                                  ?>
                                                                           <!--Script to show reporting person for DH.-->
                                                                                <script>
                                                                                  /* $(document).ready(function(){
                                                                                    $(".xyz<?php echo $a.$sdept;?>").hide();
                                                                                    $('#h_level1<?php echo $a.$sdept;?>').on('change', function() {

                                                                                    var xyz = $("#h_level1<?php echo $a.$sdept?>").val();

                                                                                    if ( xyz == '1')
                                                                                     {

                                                                                      $(".xyz<?php echo $a.$sdept;?>").show();
                                                                                       $('#reporting_person1<?php echo $a.$sdept;?>').selectize();  

                                                                                     }

                                                                                    else{
                                                                                       $(".xyz<?php echo $a.$sdept;?>").hide();
                                                                                      }
                                                                                     });
                                                                                     });*/

                                                                                </script>


                                                                                <?php } ?>


                                                                                <select name="reporting_person[]" id="reporting_person1<?php echo $a.$sdept;?>" class="form-control xyz<?php echo $a.$sdept;?>"   style="height:100%" <?php echo $readonly; ?>>
                                                                                   <?php
                                                                                //Fetching reporting person as per service register.
                                                                                    $rp = $fetch->reporting_person;
                                                                                    $ftch_rp = mysqli_query($con,"SELECT id, fullname FROM mstr_emp WHERE id = '$rp'");
                                                                                    //echo mysqli_error($con);
                                                                                    $ftch_rp_rs = mysqli_fetch_object($ftch_rp);
                                                                                 ?>
                                                                                   <option value="<?php echo $fetch->reporting_person;?>"><?php echo $ftch_rp_rs->fullname;?></option>

                                                                                        <option value=''>Type to Select Name</option>
                                                                                        <?php
                                                                                        //Fetching full name and id for entry  of reporting person.
                                                                                           $qry = "SELECT x.* FROM `mstr_emp` x WHERE x.`status`='1'  order by x.`fullname` ASC";

                                                                                           $fqry = mysqli_query($con, $qry);

                                                                                            while ($getqry = mysqli_fetch_object($fqry)) {?>


                                                                                    <?php echo '<option value="'. $getqry->id . '">' . $getqry->fullname .'</option>';
                                                                                              }
                                                                                          ?>


                                                                                </select>

                                                                          </div>

                                                                          </td>

                                                                        </tr>

    <?php $a++; } ?>


                                                                                <script type="text/javascript">
                                                                                   $(document).ready(function()  {

                                                                                    $('#vrtclhead<?php echo $sdept;?>').selectize();
                                                                                     });
                                                                                </script>
                                                                             <tr><td colspan="10"><div  class="form-group"  style="display:flex; flex-direction: row; justify-content: left; align-items: left"><lable><b><span style="text-size:70px;">Vertical Head</span></b></lable>&nbsp;&nbsp;
                                                                                 <select name="vrtclhead" class="form-control" id="vrtclhead<?php echo $sdept;?>" style="width:250px;">

                                                                                 <?php 

                                                                                 $ftchvhead = mysqli_query($con,"SELECT x.vertical_head, y.fullname FROM hr_department x, mstr_emp y WHERE x.vertical_head=y.id AND x.id='$sdept'");
                                                                                 $ftchvheadrs = mysqli_fetch_object($ftchvhead);
                                                                                 if($ftchvheadrs->vertical_head != 0)
                                                                                 {
                                                                                 ?>


                                                                                 <option value='<?php echo $ftchvheadrs->vertical_head; ?>'><?php echo $ftchvheadrs->fullname; ?></option>

                                                                                 <?php }else{


                                                                                 ?>
                                                                                 <option>--Select Name--</option>
                                                                                 <?php 

                                                                                 $ftchemp = mysqli_query($con,"SELECT x.ref_id, x.emp_name FROM hr_employee_service_register x WHERE x.addnl_lst_wrking_dt = '0000-00-00' OR x.addnl_lst_wrking_dt>'$current_dt'");
                                                                                 while($ftchemprs = mysqli_fetch_object($ftchemp))
                                                                                 {
                                                                                 if($ftchemprs->ref_id == 0)
                                                                                 {
                                                                                     $ftchempname = mysqli_query($con,"SELECT x.id, x.fullname FROM mstr_emp x, hr_employee_service_register y WHERE y.emp_name='$ftchemprs->emp_name' AND x.id=y.emp_name");
                                                                                     echo "SELECT x.id, x.fullname FROM mstr_emp x, hr_employee_service_register WHERE y.emp_name='$ftchemprs->emp_name' AND x.id=y.emp_name";
                                                                                 }
                                                                                 else{
                                                                                     $ftchempname = mysqli_query($con,"SELECT x.id, x.fullname FROM mstr_emp x, hr_employee_service_register y WHERE y.ref_id='$ftchemprs->ref_id' AND x.mstr_ref_id=y.ref_id");
                                                                                   }
                                                                                $ftchempnamers = mysqli_fetch_object($ftchempname);


                                                                  ?>



                                                                                 <option value="<?php echo $ftchempnamers->id; ?>"><?php echo $ftchempnamers->fullname; ?></option>
                                                                                 <?php } } ?></select></div></td></tr>
                                                                             <!-- script to check form submission -->
        <!--    <script>
                if (isset($_POST['hsbmt'])) {
                    echo "GeeksforGeeks";
                }
            </script>-->

                                            </tbody>

                                        </table> 


                            <input type="hidden" name="dept" value="<?php echo $sdept;?>">                          
                            <input type="button" name="hsbmt" id="hsbmt1" onClick="hsbmt2('<?php echo $sdept;?>');" value="ADD" class="btn btn-success " style="float:right;">


                                                                           </div><!-- Table responsive tab -->
        </form>

       <!------------------End  OF HR Tab-->                                  </div>


                                                                       <?php $j++;} ?>  


    <!------------------End  tab Content -->                       </div>

                            <!------------------End  OF Col-xs-10--> </div>
                          <!------------------End  OF Col-sm-12--></div>

                  <!------------------End  OF Col-row--></div>

                      <p style="padding-top:150px;">&nbsp;</p>


                </div>



            <!-- /#page-wrapper -->
                <?php require_once('../footer.php'); ?>
                </div>

            <!-- /#wrapper -->      





               <!-- Metis Menu Plugin JavaScript -->
               <script src="../js/metisMenu.min.js"></script>

               <!-- Custom Theme JavaScript -->
               <script src="../js/startmin.js"></script>
               <script type="text/javascript">
                function timedHide(element, seconds)
        {
            if (element) {
                setTimeout(function() {
                    element.style.display = 'none';
                }, seconds*1000);
            }
        }
                function hsbmt2(h) {
                    //alert('hi');
        $.ajax({
                             type: 'POST',
                             url: 'h_level_submit.php',
                             data: $('#tab_default'+ h + ' form').serialize(),
                             success: function (response) { 
                                   console.log(response);              

                                     $("#sndmsg" + h).html("<h5 class='alert alert-success'>All Data is Set Successfully</h5>");





                             }
                         });
             }
                function disableenableselectfields(data) {
            var sel_data = [];    


             $('#tab_default' + data + ' .sel_hlevel').each(function () {
             //console.log($(this).children("option:selected").val());   
             //sel_data.push($(this).val());
             sel_data.push($(this).children("option:selected").val());

            })

            var arr_data = JSON.parse(JSON.stringify(sel_data)); //parsing data to access key wise manually

            var sel_field_count = $(arr_data).length;


            var optioncounts = $(".sel_hlevel:eq(0) option").length;
            /*if (data == 0) {

              for (var rw = 0; rw < sel_field_count; rw++)  //loop over selectfield counts e.g:6 
              {

                for (var r = 0; r < optioncounts; r++) //loop over option count on a selectfield, 
                {
                  if (sel_data[r] == "Select") //removing disable attibute on each options option key=Select
                  {
                    $("#tab_default" + data2 + " .sel_hlevel:eq(" + rw + ") option[value=" + r + "]").prop("disabled", false);
                  }

                }

              }

            } else {*/

              for (var rw = 0; rw < sel_field_count; rw++) //rw is starting postion as index starts from 0 in rows or anyfields
              {


                for (var r = 0; r < optioncounts; r++) //loop over option count on a selectfield, 
                {


                  $("#tab_default" + data + " .sel_hlevel:eq(" + rw + ") option[value=" + r + "]" ).removeAttr('disabled');


                }


                for (var i in sel_data) {  //row wise looping in parent // inside this loop disabling//adding disable on every option which are in object keys
                  // alert('key'+i); // alerts key
                  //alert('val'+sel_data[i]); //alerts key's value

                  //$("#tab_default" + data + ".sel_hlevel:eq(" + rw + ") option[value=" + sel_data[i] + "]").prop('disabled', 'true');  //tr is the current row number of table so selectfield countnumber is same
                if (sel_data[i] != "0"){
                  $("#tab_default" + data + " .sel_hlevel:eq(" + rw + ") option[value=" + sel_data[i] + "]").prop('disabled', 'true');
                  }
              }
                  for (var s = 0; s < optioncounts; s++) //loop over option count on a selectfield, 
                {

                  if(s == sel_data[rw]){
                  $("#tab_default" + data + " .sel_hlevel:eq(" + rw + ") option[value=" + s + "]" ).removeAttr('disabled');


                }
                  }



              }
            //}


          }


        $(document).on('change', '.sel_hlevel', function () {
            var currentval = $(this).val();
            var tBlId = $(this).closest('table').attr('id');

            //if (currentval == "Select" || currentval == "" || currentval == null) {
              //delete sel_data[tr];
              //disableenableselectfields(0, tBlId); //when select clicked
            //} else { 
            disableenableselectfields(tBlId); //when other option selected clicked //
            //}
            //$(this).find('option[value="'+ currentval +'"]').removeAttr('disabled');
            var massage_view = "sndmsg" + tBlId;
            timedHide(document.getElementById(massage_view), 10);
          });

         /*$(document).on('click', '.sel_hlevel', function () {        

               var objkey=Object.keys(sel_data).length;

              if (objkey == 4 || objkey == 5) {
                let exists = Object.values(sel_data).includes("Select,0,1,2,3");

                if(exists==false)
                {
                  $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                        $("#success-alert").slideUp(500);

                    });
                }

              }
              //console.table(sel_data);
          });*/



        $( document ).ready(function() {
              $("#success-alert").hide();
        });
               </script>           
               </body>
    </html>