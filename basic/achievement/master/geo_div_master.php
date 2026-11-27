<?php 
   require_once('../../auth.php');
   require_once('../../config.php'); 
   include "../dbFun.php";
   $db = new Dbfun($con);
   //======================================================================================
   # Module Name: Achievement Master Module
   # Page Name: grademaster.php
   # About Page: This page is used by management team for giving Targets.
   # Creation By: Chinmayee majhi
   # Creation Date: 2023-04-05
   # Modification By: Sandeep Kumar Jena
   # Modification Date: 2023-04-08
   # Linked Page(s): 
   # Database Tables: target_mstr_grade
   //======================================================================================
   $table1="target_mstr_zone";
   $table2="target_mstr_state";
   $table3="target_mstr_district";
   /*if(isset($_POST['sbmt'])){
       $value = $_POST['name'];
       
       //$query="INSERT INTO `target_mstr_grade` (`name`) VALUES ('$name')";
       //$sql = mysqli_query($con , $query);
       $sql = $db->addAchMaster($table,$value);
       if($sql) {
           //$msg="Grade Added Successfully."; 
           
       }
   }*/
   ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Achievement : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap.min.css">
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->		
        <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>          
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

        <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
        <link rel="shortcut icon" href="images/favicon.png" />

        <!-- Calendar -->
        <script type="text/javascript" src="../calendar/datepicker.js"></script>
        <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
        <!-- //Calendar -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->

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
            <?php require_once('../../header.php'); // include Header Portion ?>
            <?php require_once('../../menu.php');  ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row pt-2">
                  <div class="col-lg-12">
                     <h4 class="float-left"><b>Geographic Division Master</b></h4>
                  </div>
                  <!-- <div class="col-lg-2">
                     <a class="btn btn-primary float-right" href="add_target.php">Add Target</a>
                  </div> -->
               </div><!-- /.row -->
               <div class="row">
                   
                       <div class="col-lg-6">
                           <div class="panel panel-default">
                              <div class="panel-heading"><strong>Geographic Division List</strong></div>
                              <div class="panel-body">
                                  <div class="table-responsive">
                                      <table class="table table-bordered table-hover" id="example">
                                          <thead> 
                                              <tr> 
                                                  <th width="10%">S/N</th>
                                                  <th>District</th>
                                                  <th>State</th>
                                                  <th>Zone</th>
                                                  <th width="20%">Status</th>
                                                  <th width="20%">Action</th>
                                              </tr> 
                                          </thead> 
                                          <tbody id="mstrbody">
                                              <?php
                                              $sl=0;
                                              $gradearray = $db->getAchMasterAllValues($table);
                                              if($gradearray && count($gradearray)>0) {
                                                  foreach($gradearray as $gradeid => $gradename) {
                                                    $sl++; ?>
                                                      <tr>
                                                          <td><?=$sl?></td>
                                                          <td><?=$gradename?></td>
                                                          <td><?=$gradename?></td>
                                                          <td><?=$gradename?></td>
                                                          <td><strong style="color:green">Active</strong> </td>
                                                          <td></td>
                                                      </tr>
                                                  <?php }
                                              } ?>
                                          </tbody>
                                      </table>

                                  </div>
                              </div>
                           </div>
                       </div>
                        <div class="col-lg-6">
                           <div class="panel panel-default">
                              <div class="panel-heading"><strong>Add Zone</strong></div>
                              <div class="panel-body">
                                <form name="form1" method="post" class="forms-sample" >
                                     <div class="col-lg-12">
                                         <div class="col-lg-6">              
                                             <div class="form-group">
                                             <label for="zone">Zone</label>
                                             <input type="text" class="form-control" name="name" id="zone" >
                                             </div>
                                         </div>
                                         <div class="col-lg-2">  
                                             <div class="form-group">
                                             <input type="button" value="SUBMIT" name="sbmt" id="sbmt" class="btn btn-success mr-2" style="margin-top: 24px;"> 
                                             </div>
                                         </div>
                                         <div class="col-lg-4">  
                                             <div class="form-group" id="errordiv" style="display:none;padding-top: 28px;">
                                             <strong style="color:red;" id="errstr"></strong>
                                             </div>
                                         </div>
                                     </div>
                                 </form>
                              </div>
                           </div>
                            <div class="panel panel-default">
                                <div class="panel-heading"><strong>Add State</strong></div>
                                <div class="panel-body">
                                    <form name="form2" method="post" class="forms-sample" >
                                        <div class="col-lg-12">
                                            <div class="col-lg-6">              
                                                <div class="form-group">
                                                    <label for="zone">Zone</label>
                                                    <select class="form-control" id="zone" name="zone">
                                                        <option value="">Select Zone</option>
                                                        <?php $gradearray = $db->getAchMasterAllValues($table1);
                                                        if($gradearray && count($gradearray)>0) {
                                                          foreach($gradearray as $gradeid => $gradename) { ?>
                                                              <option value="<?=$gradeid?>"><?=$gradename?></option>
                                                          <?php }
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">              
                                                <div class="form-group">
                                                    <label for="state">State</label>
                                                    <input type="text" class="form-control" name="name" id="state" >
                                                </div>
                                            </div>
                                            <div class="col-lg-2">  
                                                <div class="form-group">
                                                    <input type="button" value="SUBMIT" name="sbmt" id="sbmt" class="btn btn-success mr-2" style="margin-top: 24px;"> 
                                                </div>
                                            </div>
                                            <div class="col-lg-10">  
                                                <div class="form-group" id="errordiv" style="display:none;padding-top: 28px;">
                                                    <strong style="color:red;" id="errstr"></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="panel panel-default">
                                <div class="panel-heading"><strong>Add District</strong></div>
                                <div class="panel-body">
                                    <form name="form3" method="post" class="forms-sample" >
                                        <div class="col-lg-12">
                                            <div class="col-lg-4">              
                                                <div class="form-group">
                                                    <label for="zone">Zone</label>
                                                    <select class="form-control" id="zone" name="zone">
                                                        <option value="">Select Zone</option>
                                                        <?php $gradearray = $db->getAchMasterAllValues($table1);
                                                        if($gradearray && count($gradearray)>0) {
                                                          foreach($gradearray as $gradeid => $gradename) { ?>
                                                              <option value="<?=$gradeid?>"><?=$gradename?></option>
                                                          <?php }
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">              
                                                <div class="form-group">
                                                    <label for="state">State</label>
                                                    <select class="form-control" id="state" name="state">
                                                        <option value="">Select State</option>
                                                        <?php $gradearray = $db->getAchMasterAllValues($table2);
                                                        if($gradearray && count($gradearray)>0) {
                                                          foreach($gradearray as $gradeid => $gradename) { ?>
                                                              <option value="<?=$gradeid?>"><?=$gradename?></option>
                                                          <?php }
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">              
                                                <div class="form-group">
                                                    <label for="district">District</label>
                                                    <input type="text" class="form-control" name="name" id="district" >
                                                </div>
                                            </div>
                                            <div class="col-lg-2">  
                                                <div class="form-group">
                                                    <input type="button" value="SUBMIT" name="sbmt3" id="sbmt3" class="btn btn-success mr-2" style="margin-top: 24px;"> 
                                                </div>
                                            </div>
                                            <div class="col-lg-4">  
                                                <div class="form-group" id="errordiv" style="display:none;padding-top: 28px;">
                                                    <strong style="color:red;" id="errstr"></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                       </div>
                   </form>
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->

      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
      <script type="text/javascript">
         $(document).ready(function () {
             $('#example').DataTable();
             $("#sbmt1").click(function(){        
                 var zone = $("#zone").val();
                 var table='<?=$table1?>';
                 if(zone==""){
                     $("#zone").focus();
                     $("#errstr1").text("zone is Required");
                     $("#errordiv1").show().delay(6000).fadeOut();
                     return false;
                 }else{
                     //return true;
                    $.ajax({
                        url: "../target_utility.php",
                        type: "POST",
                        data: {action : "addAchMaster",name:zone,table:table},
                        success: function(res){
                            if(res==1){
                                $("#zone").val("");
                                $("#errstr1").text("Zone Added Successfully.");
                                $("#errordiv1").show().delay(6000).fadeOut();

                                /*$.ajax({
                                    url: "../target_utility.php",
                                    type: "POST",
                                    data: {action : "getAchMasterList",table:table},
                                    success: function(res){
                                        $("#mstrbody1").html(res);
                                    }
                                });*/
                            }else if(res==2){
                                $("#zone").focus();
                                $("#errstr1").text("! Failed to Add zone.");
                                $("#errordiv1").show().delay(6000).fadeOut();
                            }else if(res==3){
                                $("#zone").focus();
                                $("#errstr1").text("! Zone Name is already exist.");
                                $("#errordiv1").show().delay(6000).fadeOut();
                            }
                        }
                    });
                 }
             });
             $("#sbmt2").click(function(){        
                 var state = $("#state").val();
                 var zone = $("#zone").val();
                 var table='<?=$table2?>';
                 if(zone==""){
                     $("#zone").focus();
                     $("#errstr2").text("zone is Required");
                     $("#errordiv2").show().delay(6000).fadeOut();
                     return false;
                 }else if(state==""){
                     $("#state").focus();
                     $("#errstr2").text("state is Required");
                     $("#errordiv2").show().delay(6000).fadeOut();
                     return false;
                 }else{
                     //return true;
                    $.ajax({
                        url: "../target_utility.php",
                        type: "POST",
                        data: {action : "addAchMaster2",name:state,zone:zone,table:table},
                        success: function(res){
                            if(res==1){
                                $("#state").val("");
                                $("#errstr2").text("State Added Successfully.");
                                $("#errordiv2").show().delay(6000).fadeOut();

                                $.ajax({
                                    url: "../target_utility.php",
                                    type: "POST",
                                    data: {action : "getAchMasterList",table:table},
                                    success: function(res){
                                        $("#mstrbody2").html(res);
                                    }
                                });
                            }else if(res==2){
                                $("#state").focus();
                                $("#errstr2").text("! Failed to Add State.");
                                $("#errordiv2").show().delay(6000).fadeOut();
                            }else if(res==3){
                                $("#state").focus();
                                $("#errstr2").text("! State Name is already exist.");
                                $("#errordiv2").show().delay(6000).fadeOut();
                            }
                        }
                    });
                 }
             });
             $("#sbmt3").click(function(){        
                 var zone = $("#zone3").val();
                 var state = $("#state3").val();
                 var district = $("#district").val();
                 var table='<?=$table3?>';
                 if(zone==""){
                     $("#zone").focus();
                     $("#errstr3").text("zone is Required");
                     $("#errordiv3").show().delay(6000).fadeOut();
                     return false;
                 }else if(state==""){
                     $("#state").focus();
                     $("#errstr3").text("state is Required");
                     $("#errordiv3").show().delay(6000).fadeOut();
                     return false;
                 }else if(district==""){
                     $("#district").focus();
                     $("#errstr3").text("district is Required");
                     $("#errordiv3").show().delay(6000).fadeOut();
                     return false;
                 }else{
                     //return true;
                    $.ajax({
                        url: "../target_utility.php",
                        type: "POST",
                        data: {action : "addAchMaster2",name:district,zone:zone,state:state,table:table},
                        success: function(res){
                            if(res==1){
                                $("#district").val("");
                                $("#errstr3").text("District Added Successfully.");
                                $("#errordiv3").show().delay(6000).fadeOut();

                                $.ajax({
                                    url: "../target_utility.php",
                                    type: "POST",
                                    data: {action : "getAchMasterList",table:table},
                                    success: function(res){
                                        $("#mstrbody3").html(res);
                                    }
                                });
                            }else if(res==2){
                                $("#district").focus();
                                $("#errstr3").text("! Failed to Add district.");
                                $("#errordiv3").show().delay(6000).fadeOut();
                            }else if(res==3){
                                $("#district").focus();
                                $("#errstr3").text("! District Name is already exist.");
                                $("#errordiv3").show().delay(6000).fadeOut();
                            }
                        }
                    });
                 }
             });
         });
           
      </script>
    </body>
</html>