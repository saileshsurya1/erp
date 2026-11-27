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
   $table="target_mstr_district";
   $table2="target_mstr_state";
   $table3="target_mstr_zone";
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
      <!-- <link rel="shortcut icon" href="images/favicon.png" /> -->
     
      <!-- Calendar -->
      <!-- <script type="text/javascript" src="../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/> -->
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
                     <h4 class="float-left"><b>District Master</b></h4>
                  </div>
                  <!-- <div class="col-lg-2">
                     <a class="btn btn-primary float-right" href="add_target.php">Add Target</a>
                  </div> -->
               </div><!-- /.row -->
               <div class="row">
                   <form name="form" method="post" class="forms-sample" >
                       <div class="col-lg-6">
                           <div class="panel panel-default">
                              <div class="panel-heading"><strong>District List</strong></div>
                              <div class="panel-body">
                                  <div class="table-responsive">
                                      <table class="table table-bordered table-hover">
                                          <thead> 
                                              <tr> 
                                                  <th width="5%">S/N</th>
                                                  <th>District</th>
                                                  <th width="10%">Status</th>
                                                  <th width="20%">Action</th>
                                                  <th>State</th>
                                                  <th>Zone</th>
                                              </tr> 
                                          </thead> 
                                          <tbody id="mstrbody">
                                              <?php
                                              $sl=0;
                                              $districtarray = $db->getAchMasterDistValues();
                                              //echo"<pre>";print_r($districtarray);echo"</pre>";
                                              //echo"<br>statecnt=".count($districtarray);

                                                foreach ($districtarray as $zonename => $zonedtls) {
                                                    //echo $zonename." has ".count($zonedtls). " elements<br>";
                                                    $discont=0;
                                                    foreach($zonedtls as $statename => $statedtls) {
                                                        $discont+=count($statedtls);
                                                    }
                                                    $cntarry[$zonename]=$discont;
                                                }

                                              if(count($districtarray) > 0) {
                                                foreach($districtarray as $zonename => $zonedtls) {
                                                    //$cntst=count($zonedtls);
                                                    $totdis=$cntarry[$zonename];
                                                    //echo"<br>conut=".$totdis;
                                                    $rwspn2=0;
                                                    foreach($zonedtls as $statename => $statedtls) {
                                                        $cntdis=count($statedtls);
                                                        $rwspn=0;                                                        
                                                        foreach($statedtls as $district_id => $districtname) {
                                                            $sl++; 
                                                            $rwspn++;
                                                            $rwspn2++; 
                                                            ?>
                                                              <tr>
                                                                  <td><?=$sl?></td>
                                                                  <td><?=$districtname?></td>
                                                                  <td><strong style="color:green">Active</strong> </td>
                                                                  <td>
                                                                      <input type="button" value="Edit" class="btn btn-xs btn-primary" onclick="editMaster(<?=$district_id?>)" data-toggle="modal" data-target="#myModal">
                                                                      <input type="button" value="Delete" class="btn btn-xs btn-danger" onclick="deleteMaster(<?=$district_id?>)">
                                                                  </td>
                                                                  <?php if($rwspn==1){ ?>
                                                                    <td rowspan="<?=$cntdis?>"><?=$statename?></td>
                                                                  <?php }
                                                                  if($rwspn2==1){ ?>
                                                                        <td rowspan="<?=$totdis?>"><?=$zonename?></td>
                                                                    <?php } ?>
                                                              </tr>
                                                        <?php }
                                                        
                                                    }
                                                }
                                              } ?>
                                          </tbody>
                                      </table>

                                  </div>
                              </div>
                           </div>
                       </div>
                        <div class="col-lg-6">
                           <div class="panel panel-default">
                              <div class="panel-heading"><strong>Add District</strong></div>
                              <div class="panel-body">
                                 <div class="col-lg-12">
                                     <div class="col-lg-3">              
                                        <div class="form-group">
                                            <label for="zone">Zone</label>
                                            <select name="zone" id="zone" class="form-control" onchange="getstate(this.value)">
                                                <option value="">Select Zone</option>
                                                <?php $gradearray = $db->getAchMasterAllValues($table3);
                                                if($gradearray && count($gradearray)>0) {
                                                  foreach($gradearray as $gradeid => $gradename) { ?>
                                                      <option value="<?=$gradeid?>"><?=$gradename?></option>
                                                  <?php }
                                                } ?>
                                            </select>
                                        </div>
                                     </div>
                                     <div class="col-lg-3">              
                                        <div class="form-group">
                                            <label for="state">State</label>
                                            <select name="state" id="state" class="form-control">
                                                <option value="">Select State</option>
                                            </select>
                                        </div>
                                     </div>
                                     <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="district">District</label>
                                            <input type="text" class="form-control" name="name" id="district">
                                        </div>
                                    </div>
                                     <div class="col-lg-2">  
                                         <div class="form-group">
                                         <input type="button" value="SUBMIT" name="sbmt" id="sbmt" class="btn btn-success mr-2" style="margin-top: 24px;"> 
                                         </div>
                                     </div>
                                     <div class="col-lg-3">  
                                         <div class="form-group" id="errordiv" style="display:none;padding-top: 28px;">
                                         <strong style="color:red;" id="errstr"></strong>
                                         </div>
                                     </div>
                                 </div>
                              </div>
                           </div>
                       </div>
                   </form>
               </div>
            </section>
         </div>

        <!-- Modal -->
        <div class="modal fade" id="myModal" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Edit Master</h4>
                    </div>
                    <div class="modal-body">
                        <form method="POST">    
                            <div class="form-group">
                                <label for="namme">Name :</label>
                                <input type="text" class="form-control" id="editname" name="editname" value="">
                                <input type="hidden" class="form-control" id="editid" value="">
                            </div>
                            <div class="row">
                                <div class="col-lg-3">
                                    <input type="button" name="update" id="update" value="update" class="btn btn-primary btn-sm">  
                                </div>
                                <div class="col-lg-7">  
                                    <div class="form-group" id="errordiv2" style="display:none;padding-top: 5px;">
                                        <strong style="color:red;" id="errstr2"></strong>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </div>

            </div>
        </div>
        <!-- Modal -->


         <!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->

      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
      <script type="text/javascript">
        function getstate(zone){
            if(zone!=""){
                $.ajax({
                    url: "../target_utility.php",
                    type: "POST",
                    data: {action : "getzonestate",zone_id:zone},
                    success: function(res){
                        //alert(res);
                        $("#state").html(res);
                    }
                });
            }
        }
        function deleteMaster(id){
            var cnfrm= confirm("Are you sure to delete ?");
            if(cnfrm){
                var table='<?=$table?>';
                $.ajax({
                    url: "../target_utility.php",
                    type: "POST",
                    data: {action : "deleteMaster",id:id,table:table},
                    success: function(res){
                        if(res==1){
                            $("#errstr").text("Deleted Successfully");
                            $("#errordiv").show().delay(6000).fadeOut();
                            $.ajax({
                                url: "../target_utility.php",
                                type: "POST",
                                data: {action : "getAchMasterList3",table:table},
                                success: function(res){
                                    $("#mstrbody").html(res);
                                }
                            });
                        }else{
                            $("#errstr").text("! Failed to delete.");
                            $("#errordiv").show().delay(6000).fadeOut();
                        }
                    }
                });
            }else return false;
        }
        function editMaster(id){
            var table='<?=$table?>';
            $.ajax({
                url: "../target_utility.php",
                type: "POST",
                data: {action : "editMaster",id:id,table:table},
                success: function(res){
                    //$(".modal-body").html(res);
                    $("#editid").val(id);
                    $("#editname").val(res.trim());
                }
            });
        }

        $(document).on('click', '#update', function() {
            var table='<?=$table?>';
            var editname=$("#editname").val();
            //alert(editname);
            var editid=$("#editid").val();
            if(editname==""){
                $("#errstr2").text("! Name is required");
                $("#errordiv2").show().delay(6000).fadeOut();
                $("#editname").focus();
            }else{
                $.ajax({
                    url: "../target_utility.php",
                    type: "POST",
                    data: {action : "updateMaster",editid:editid,editname:editname,table:table},
                    success: function(res){
                        //alert(res);
                        if(res==1){
                            $("#errstr2").text("Updated Successfully");
                            $("#errordiv2").show().delay(6000).fadeOut();
                            setTimeout(function() {
                                $('#myModal').modal('hide');
                                window.location.reload();
                            }, 2000);
                        }else if(res==2){
                            $("#errstr2").text("! Failed to update.");
                            $("#errordiv2").show().delay(6000).fadeOut();
                        }else if(res==3){
                            $("#errstr2").text("! Name already exist.");
                            $("#errordiv2").show().delay(6000).fadeOut();
                        }
                    }
                });
            } 
        });

        $(document).ready(function () {
             //$('#example').DataTable();
             $("#sbmt").click(function(){        
                 var state = $("#state").val();
                 var zone = $("#zone").val();
                 var district = $("#district").val();
                 var table='<?=$table?>';
                 if(zone==""){
                     $("#zone").focus();
                     $("#errstr").text("Zone is Required");
                     $("#errordiv").show().delay(6000).fadeOut();
                     return false;
                 }else if(state==""){
                     $("#state").focus();
                     $("#errstr").text("State is Required");
                     $("#errordiv").show().delay(6000).fadeOut();
                     return false;
                 }else if(district==""){
                     $("#district").focus();
                     $("#errstr").text("District is Required");
                     $("#errordiv").show().delay(6000).fadeOut();
                     return false;
                 }else{
                     //return true;
                     $.ajax({
                        url: "../target_utility.php",
                        type: "POST",
                        data: {action : "addAchMaster2",para:"3",name:district,state:state,zone:zone,table:table},
                        success: function(res){
                            if(res==1){
                                $("#state").val("");
                                $("#errstr").text("District added successfully.");
                                $("#errordiv").show().delay(6000).fadeOut();
                                $.ajax({
                                    url: "../target_utility.php",
                                    type: "POST",
                                    data: {action : "getAchMasterList3",table:table},
                                    success: function(res){
                                        $("#mstrbody").html(res);
                                    }
                                });
                            }else if(res==2){
                                $("#state").focus();
                                $("#errstr").text("! Failed to add District.");
                                $("#errordiv").show().delay(6000).fadeOut();
                            }else if(res==3){
                                $("#state").focus();
                                $("#errstr").text("! District already exist.");
                                $("#errordiv").show().delay(6000).fadeOut();
                            }
                        }
                     });
                 }
             });
         });
           
      </script>
   </body>
</html>