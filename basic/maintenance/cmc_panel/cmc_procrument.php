<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  
error_reporting(0);

// Workflow Notification ?>

<?php
if(isset($_POST['unitsbmt'])) // Add query
{
                        $qu = "SELECT id FROM main_pr_req ORDER BY id DESC LIMIT 1";
                        $qu_con = mysqli_query($con, $qu);
                        $fetch_ser = mysqli_fetch_object($qu_con);
                        if($fetch_ser->id != '')
                        {
                        $ser_id = $fetch_ser->id + 1;
                        }
                        else
                        {
                        $ser_id = 1;
                        }
                        $string = "CMCPR00";
                        $auto_ser = $string . $ser_id;
                        $project =$_POST['project'];
                        $sub_project =$_POST['sub_project'];
                        $message = mysqli_real_escape_string($con,$_POST['msg']);
                        $shipping_location = mysqli_real_escape_string($con,$_POST['shp_loc']);
                        $contact_person = $_POST['con_person'];
                        $mobile = mysqli_real_escape_string($con,$_POST['co_per']);
                        $updated_by = $_SESSION['ERP_SESS_ID'];
                        $org = $_POST['organisation'];
                        $created_on = date('Y-m-d');
                        $unique = date("Ymdhis"); 
                        $sql=  "INSERT INTO main_pr_req (`unique_id`,`org`, `project_id`, `subprj_id`, `cmcpr_no`,`placed_by`, `message`, `shipping`,`contact_person`,`contact_no`,`status`,`present_date`,`approval`) VALUES ('$unique ','$org','$project', '$sub_project','$auto_ser','$updated_by', '$message', '$shipping_location', '$contact_person', '$mobile','1','$created_on','0')"; 
                        $sql2 = mysqli_query($con, $sql);
                        $last_insert = mysqli_insert_id($con);
                        $total = count($_POST['mat_name']);
                        for($i = 0; $i < $total; $i++)
                         {
                            $add_item = $_POST['mat_name'][$i];
                            $add_item_desc = mysqli_real_escape_string($con, $_POST['itemdesc'][$i]);
                            $add_item_uom =  $_POST['uom'][$i];
                            $add_item_hsn =  $_POST['hsn'][$i];
                            $add_item_qty =  mysqli_real_escape_string($con,$_POST['qty'][$i]);
                             if(isset($_POST['mat_name'][$i]) )
                                         {
                                          $sql3=  "INSERT INTO main_pr_req_detail (`unique_id`, `rel_id`, `material`, `description`, `uom`, `hsn`,`qty`,`insert_date` ) VALUES ('$unique','$last_insert', '$add_item','$add_item_desc','$add_item_uom','$add_item_hsn','$add_item_qty', '$created_on')";
                                          $sql4 = mysqli_query($con, $sql3);
                                          if( $sql4){
                                                 $msg="Procurement request created successfully";
                                                 echo "<script>window.location.href = 'cmc_procrument_details.php?msg=$msg';</script>";
                                                   }
                                           else {
                                                $msgel="Unsuccessfull in creating procurement request...retry again";
                                                }
                                         }
                              }
                            $efg=mysqli_query($con, "SELECT material_name FROM prj_material WHERE `id`=$add_item");
                            $ghi=mysqli_fetch_object($efg);
                            $material_name= $ghi->material_name;
                             $eq =mysqli_query($con,"SELECT pname FROM `prj_project` WHERE `id`=".$project);
                             $efq=mysqli_fetch_object($eq);
                             $prj_name=$efq->pname;
                           $frstapprvr ="89,16,202";
                           $status_type = "Added";
                           $notmsg = "Material ". $material_name . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." for ". $prj_name;
                             sendWfnotification($con,$notmsg,$last_insert,"CMC Procurement Request",$add_item,"",$frstapprvr,"maintenance/cmc_panel/pr_approval.php",$updated_by);
                                   }
                            if(isset($_GET['p_id']))
                            {
                              $id = $_GET['p_id'];
                            if(isset($_POST['unitupdate']))
                            {
                                    $project =$_POST['project'];
                                    $sub_project =$_POST['sub_project'];
                                    $message = $_POST['msg'];
                                    $shipping_location = $_POST['shp_loc'];
                                    $contact_person = $_POST['con_person'];
                                    $mobile = $_POST['co_per'];
                                    $created_on = date('Y-m-d ');
                                    $update = mysqli_query($con,"UPDATE main_pr_req SET `project_id`='$project',`subprj_id`='$sub_project',`message`='$message',`shipping`='$shipping_location',`contact_person`='$contact_person',`contact_no`='$mobile',`approval`='0',`update_date` = '$created_on' WHERE `id`='$id'");
                                         $total = count($_POST['mat_name']);
                                        for($i = 0; $i < $total; $i++)
                                                 { 
                                                 if(isset($_POST['mat_en'][$i]))
                                                  {
                                                      $add_item = $_POST['mat_name'][$i];
                                              $id_no = $_POST['mat_en'][$i];
                                               $id_no;
                                                $add_item_desc =  $_POST['itemdesc'][$i];
                                                $add_item_uom =  $_POST['uom'][$i];
                                                $add_item_hsn =  $_POST['hsn'][$i];
                                                $add_item_qty =  $_POST['qty'][$i];
                                        $update_app = mysqli_query($con,"UPDATE main_pr_req_detail SET `material`='$add_item',`description`='$add_item_desc',`uom`='$add_item_uom',`hsn`='$add_item_hsn',`qty`='$add_item_qty' WHERE `id`='$id_no'");
                                                  }
                                                  else{
                                                $add_item = $_POST['mat_name'][$i];
                                                $add_item_desc =  $_POST['itemdesc'][$i];
                                                $add_item_uom =  $_POST['uom'][$i];
                                                $add_item_hsn =  $_POST['hsn'][$i];
                                                $add_item_qty =  $_POST['qty'][$i];
                                            $data_1 = mysqli_query($con,"SELECT * FROM `main_pr_req` WHERE  id ='$id'");
                                                          $fetch_d = mysqli_fetch_object($data_1);
                                                          $unique =  $fetch_d->unique_id;
                                                          $created_on = date('Y-m-d');       
                                         $sql3=  "INSERT INTO main_pr_req_detail (`unique_id`, `rel_id`, `material`, `description`, `uom`, `hsn`,`qty`,`insert_date` ) VALUES ('$unique','$id', '$add_item','$add_item_desc','$add_item_uom','$add_item_hsn','$add_item_qty', '$created_on')";
                                                      $sql4 = mysqli_query($con, $sql3);
                                                  }
                                                 }
                                                
                                                  if($update){
                                              $msg="Procurement request updated successfully";
                                              // header("Location: cmc_procrument.php?msg=$msg&p_id=$id");
                                        echo "<script>window.location.href = 'cmc_procrument_details.php';</script>";

                                          }
                                          else {
                                               $msgel="Unsuccessfull in updating procurement request...retry again";
                                               }      
                          }
                        }
                   ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Procurement Form: Suryam Group</title>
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
    
        <!-- Calendar -->
        <script type="text/javascript" src="../../calendar/datepicker.js"></script>
        <link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
        <!-- //Calendar -->
        <!-- Used For Auto Typing Search -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
        <!-- // Used For Auto Typing Search-->    
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
                <script>
                $(document).ready(function() { 
                  startclock ();
                })
                </script>
             <!--    <script type="text/javascript">
                   $(document).ready(function(){
                    $("#organisation").change(function(){
                      var organisation = $("#organisation").val();
                      if(organisation != '')
                      {
                         $.ajax({
                                  url:"cmclistingorganisation.php",
                                  data:{organisation_id:organisation},
                                  type:'POST',
                                  success:function(data) {
                                  var sd = $.trim(data);
                                  $("#project_id").html(sd);
                       }
                      });
                     }
                    });

                  });
                </script> -->
                <script type="text/javascript">
                   $(document).ready(function(){
                    $("#project").change(function(){
                      var project = $("#project").val();
                      if(project != '')
                      {
                         $.ajax({
                                  url:"cmclistingsub.php",
                                  data:{s_id:project},
                                  type:'POST',
                                  success:function(data) {
                                  var sd = $.trim(data);
                                  $("#sub").html(sd);
                                   }
                                });
                              }
                           });
                        });
                </script>
                <script type="text/javascript">
                   $(document).ready(function(){
                    $("#sub").change(function(){
                      var project = $("#project").val();
                      var subproject = $("#sub_project").val();
                      if(project != '')
                      {
                         $.ajax({
                                  url:"cmc_procrument_subproject.php",
                                  data:{m_id:project, m_d:subproject,ide:1,ze:1},
                                  type:'POST',
                                  success:function(data) {
                                  var sd = $.trim(data);
                                  $("#material").html(sd);
                                    }
                                });
                               }
                             });
                           });
                </script>
                <?php
                $eqd = "SELECT * FROM `prj_material` where `status`='1' ORDER BY `material_name` ASC";
                $sql=mysqli_query($con,$eqd);?>
                <script type="text/javascript">
                $(document).ready(function() {
                    var max_fields1      = 100; //Maximum input boxes allowed
                    var wrapper1         = $(".append_feild"); //Fields wrapper
                    var add_button1      = $(".add_append_button"); //Add button ID
                   
                    var x = 1; //initlal text box count
                    var y = 9000;
                    $(add_button1).click(function(e){ //on add input button click
                        e.preventDefault();
                        if(x < max_fields1){ //max input box allowed
                            x++;
                             //text box increment
                           var item = x;
                           $(wrapper1).append('<tr id="append"><td><div class="form-group" id ="material'+y+'" data-id="'+y+'"><select name="mat_name[]" id="mat_name1" class="form-control mat_name"><option value="">Select</option></select> </div></td><td><div class="form-group"><textarea name="itemdesc[]" id="itemdesc" class="form-control" rows="1" required></textarea></div></td><td><div class="form-group"><input type="text" name="uom[]" id="uom'+y+'" class="form-control uom" autocomplete="off" required readonly></div></td><td><div class="form-group"><input type="text" name="hsn[]" id="hsn'+y+'" class="form-control hsn" autocomplete="off" required readonly></div></td><td><div class="form-group"><input type="text" name="qty[]" id="qty"class="form-control"autocomplete="off"required></div></td><td><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></td></tr>'); //add input box
                    } 
                    $('#mat_name'+y).selectize({
                        sortField: 'text'
                          });
                    $('#add_append_button').on('click',function() {
                    var z = y-1;
                    var project = $("#project").val();
                    var subproject = $("#sub_project").val();
                    if(project != "") {
                          $.ajax({
                            url:"cmc_procrument_subproject.php",
                            data:{m_id:project,m_d:subproject,ide:z},
                            type:'POST',
                            success:function(data) {
                            var sd = $.trim(data);
                            $("#material"+z).html(sd);
                            }
                          });
                         }
                     });
                     $('#add_append_button').on('click',function() {
                      var z = y-1;
                      $("#material"+z).change(function() { 
                        var material = $('#mat_name'+z).val();
                        var dataId = $(this).attr("data-id");
                           if( material != '')
                            {
                              $.ajax({
                                   url:"cmcmaterialdetails.php",
                                  data:{pid:material},
                                  type:'POST',
                                  success:function(data) {
                                    var sd = $.trim(data);
                                    $('#uom'+dataId).val(sd);
                                      }
                                    });
                              $.ajax({
                                  url:"cmcmaterialdetails.php",
                                  data:{hid:material},
                                  type:'POST',
                                  success:function(data) {
                                  var sd = $.trim(data);
                                  $('#hsn'+dataId).val(sd);
                                  }
                                });
                               }
                             });
                           });
                       y++;
                    });
                    $(wrapper1).on("click",".remove_field", function(e){ //user click on remove text
                        e.preventDefault(); 
                    $(this).closest('#append').remove(); x--;
                    })
                });
                </script>
                <script type="text/javascript">
                       $(document).ready(function(){
                         $("#material").change(function(){
                         var material = $("#mat_name1").val();
                      if(material != '')
                      {
                         $.ajax({
                                  url:"cmcmaterialdetails.php",
                                  data:{pid:material},
                                  type:'POST',
                                  success:function(data) {
                                  var sd = $.trim(data);
                                  $("#uom1").val(sd);
                                  }
                                });
                                  $.ajax({
                                  url:"cmcmaterialdetails.php",
                                  data:{hid:material},
                                  type:'POST',
                                  success:function(data) {
                                  var sd = $.trim(data);
                                  $("#hsn1").val(sd);
                                   }
                                });
                               }
                             });
                          });
                </script>
                <script type="text/javascript">
                    function getuom(str)
                       {
                       var material = $('#mat_name'+str).val();
                           if( material != '')
                              {
                              $.ajax({
                                   url:"cmcmaterialdetails.php",
                                  data:{pid:material},
                                  type:'POST',
                                  success:function(data) {
                                    var sd = $.trim(data);
                                    $('#uom'+str).val(sd);
                                      }
                                    });
                              $.ajax({
                                  url:"cmcmaterialdetails.php",
                                  data:{hid:material},
                                  type:'POST',
                                  success:function(data) {
                                  var sd = $.trim(data);
                                  $('#hsn'+str).val(sd);
                                    }
                                });
                              }
                            }
                    </script>
                 </head>
                 <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
         <?php require_once('../../header.php'); // include Header Portion ?>
         <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>
              <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Procurement Request Form</h4>
                    </div>
                </div>
                <div class="row">
                    <span style="float:right;">
                      <button onClick='javascript:location.href="cmc_procrument_details.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
                    </span> 
                      <?php
                     if(isset($_GET['msg']))
                      { 
                      $msg = $_GET['msg'];
                      echo "<i style=color:#33D15B;>".$msg."</i>";
                       }
                      ?>
                       <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
                 </div>
                <?php
                if(isset($_GET['p_id']))
                {
                  $id = $_GET['p_id'];
                  $data = mysqli_query($con,"SELECT * FROM `main_pr_req` WHERE  id ='$id'");
                  $fetch = mysqli_fetch_object($data);
                }
                ?>         
          <form name="form" method="post" class="forms-sample" >
            <div class="container-fluid" style="margin-top: 20px; border: 3px double coral; border-radius: 15px 40px;">
            <div class="col-lg-12" >
                     <div class="col-lg-4">
                <div class="form-group">
                  <label for="orgnisation">Organisation</label>
                    <select name="organisation" id="organisation" class="form-control org">
                      <option value=''>--SELECT ORGANISATION--</option>
                       <?php
                         if(isset($_GET['p_id']))
                         {

                          $eq = "SELECT * FROM `prj_organisation` WHERE `id`='$fetch->org'";
                            $efq=mysqli_query($con,$eq); 
                          $select = "selected";
                           while($egq = mysqli_fetch_object($efq))
                           {
                            echo '<option value="'. $egq->id . '" '.$select.'>'.$egq->organisation.'</option>';
                           }
                          // $eq = "SELECT * FROM `prj_organisation` WHERE `status`='1'";
                          //   $efq=mysqli_query($con,$eq); 
                          
                          //  while($egq = mysqli_fetch_object($efq))
                          //  {
                          //   echo '<option value="'. $egq->id . '">'.$egq->organisation.'</option>';
                          // }
                         }else{
                           $org = "SELECT * FROM `prj_organisation` WHERE `status`='1'";
                            $orgco=mysqli_query($con,$org); 
                          
                           while($org_name = mysqli_fetch_object($orgco))
                           {
                            echo '<option value="'. $org_name->id . '">'.$org_name->organisation.'</option>';
                          }
                        }
                            ?>  
                      </select> 
                 
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="project">Project</label>
                    <select name="project" id="project" class="form-control project">
                      <option value=''>--SELECT PROJECT--</option>
                       <?php
                         if(isset($_GET['p_id']))
                         {

                          $eq = "SELECT * FROM `prj_project` WHERE `id`='$fetch->project_id'";
                            $efq=mysqli_query($con,$eq); 
                          $select = "selected";
                           while($egq = mysqli_fetch_object($efq))
                           {
                            echo '<option value="'. $egq->id . '" '.$select.'>'.$egq->pname.'</option>';
                          }
                          $eq = "SELECT * FROM `prj_project` WHERE `status`='1'";
                            $efq=mysqli_query($con,$eq); 
                          
                           while($egq = mysqli_fetch_object($efq))
                           {
                            echo '<option value="'. $egq->id . '">'.$egq->pname.'</option>';
                          }
                         }else{
                           $eq = "SELECT * FROM `prj_project` WHERE `status`='1' AND `ptype`='EPC'";
                            $efq=mysqli_query($con,$eq); 
                          
                           while($egq = mysqli_fetch_object($efq))
                           {
                            echo '<option value="'. $egq->id . '">'.$egq->pname.'</option>';
                          }
                        }
                            ?>
                      </select> 
                 
                </div>
                <script type="text/javascript">
                      $(document).ready(function () {
                          $('#project,#sub_p').selectize({
                              sortField: 'text'
                          });
                      });
                    </script>
                    </div>
             <div class="col-lg-3">  
                     
                                <div class="form-group" id="sub"> 
                                        <label for="sub_project">Sub Project</label>
                                        <select name="sub_project" id="sub_p" class="form-control">
                                            <?php
                      if(isset($_GET['p_id']))
                      {
                         $eq = "SELECT * FROM `prj_subproject` WHERE `id`='$fetch->subprj_id'";
                            $efq=mysqli_query($con,$eq); 
                          $select = "selected";
                           while($egq = mysqli_fetch_object($efq))
                           {
                            echo '<option value="'. $egq->id . '" '.$select.'>'.$egq->spname.'</option>';
                          }
                      }else
                      {
                      ?> 
                                         <option>--Select-Sub-Project--</option>
                                          <?php 
                        }
                        ?>
                                        </select> 
                                       <!--  <script type="text/javascript">
                            $(document).ready(function () {
                                $('#serch1').selectize({
                                    sortField: 'text'
                                });
                            });
                          </script> -->
                                        
                          </div>

                    </div>
             </div>                     
                <script type="text/javascript">
                  $(document).ready(function () {
                      $('#ass_name1').selectize({
                          sortField: 'text'
                      });
                    });
                </script>   
                                <div class="table-responsive" style="overflow: unset;">
                                    <table class="table table-striped append_feild" >
                                        <thead> 
                                            <tr> 
                                               <!-- <th>Slno</th> -->
                                                <th>Materials</th>
                                                <th>Description</th>
                                                <th>UOM</th>
                                                <th>HSN</th>
                                                <th>QTY</th>
                                                <th id="add_append_button"><button class="btn btn-primary btn-xs add_append_button" >+</button></th>
                                            </tr> 
                                        </thead>
                                        <tbody>
                                           <?php
                                            if(isset($_GET['p_id']))
                                            {
                                              $mat_data = mysqli_query($con,"SELECT * FROM `main_pr_req_detail` WHERE `rel_id` = '$id'");
                                              $i = 1;
                                              if(mysqli_num_rows($mat_data)>0)
                                              {
                                              while ($fetch_data = mysqli_fetch_object($mat_data)) {
                                               ?>
                                               <tr>
                                                 <td>
                                                       <select name="mat_name[]" id="mat_name<?php echo $i;?>" class="form-control mat_name">
                                                       <?php
                                                         $prjqry = "SELECT * FROM `prj_material` where `status`='1' AND `id` = '$fetch_data->material' ORDER BY `material_name` ASC"; 
                                                            $fetprjqry=mysqli_query($con,$prjqry); 
                                                            $select ="selected";
                                                                while ($getprj = mysqli_fetch_object($fetprjqry))
                                                              { 
                                                                echo '<option value="'. $getprj->id . '">' . $getprj->material_name .'</option>';
                                                              }
                                                              $prjqry = "SELECT * FROM `prj_material` where `status`='1' ORDER BY `material_name` ASC"; 
                                                            $fetprjqry=mysqli_query($con,$prjqry); 
                                                            while ($getprj = mysqli_fetch_object($fetprjqry))
                                                              { 
                                                                echo '<option value="'. $getprj->id . '">' . $getprj->material_name .'</option>';
                                                              }
                                                           ?>
                                                        </select>
                                                        <script type="text/javascript">
                                                          $(document).ready(function () {
                                                         
                                                              $('#mat_name<?php echo $i;?>').selectize({
                                                                  sortField: 'text'
                                                              });
                                                            });
                                                        </script>   
                                                        <input type="hidden" name="mat_en[]" id="mat_en" value="<?php echo $fetch_data->id;?>">
                                                 </td>
                                                 <td>
                                                   <div class="form-group">
                                                    <textarea name="itemdesc[]" id="itemdesc" class="form-control" rows="1" required><?php echo $fetch_data->description;?></textarea>
                                                    </div>
                                                 </td>
                                                  <td> 
                                                  <div class="form-group">
                                                     <input type="text" name="uom[]" id="uom<?php echo $i;?>" class="form-control uom"autocomplete="off" required="" value="<?php echo $fetch_data->uom;?>" readonly> 
                                                  </div>
                                                </td>
                                                <td> 
                                                   <div class="form-group">
                                                      <input type="text" name="hsn[]" id="hsn<?php echo $i;?>" class="form-control hsn"autocomplete="off" required value="<?php echo $fetch_data->hsn;?>" readonly> 
                                                   </div>
                                                </td>
                                                 <td> 
                                                    <div class="form-group">
                                                       <input type="text" name="qty[]" id="qty" class="form-control" autocomplete="off" required value="<?php echo $fetch_data->qty;?>"> 
                                                    </div>
                                                </td>
                                           </tr>
                                               <script type="text/javascript">
                                                   $(document).ready(function(){
                                                     $("#mat_name<?php echo$i;?>").change(function(){
                                                  var material = $("#mat_name<?php echo$i;?>").val();  
                                                  if(material != '')
                                                  {
                                                     $.ajax({
                                                              url:"cmcmaterialdetails.php",
                                                              data:{pid:material},
                                                              type:'POST',
                                                              success:function(data) 
                                                               {
                                                              var sd = $.trim(data);
                                                              $("#uom<?php echo $i;?>").val(sd);
                                                               }
                                                            });
                                                              $.ajax({
                                                              url:"cmcmaterialdetails.php",
                                                              data:{hid:material},
                                                              type:'POST',
                                                              success:function(data) 
                                                              {
                                                              var sd = $.trim(data);
                                                              $("#hsn<?php echo $i;?>").val(sd);
                                                               }
                                                            });
                                                           }
                                                        });
                                                     });
                                                 </script>
                                               <?php
                                               $i++;
                                              }
                                            }
                                          }
                                      else{
                                            ?>
                                          <tr id="append">
                                             <td style="width: 300px;">
                                                <div class="form-group" id="material">  
                                                   <select name="mat_name[]" id="mat_name1" class="form-control mat_name">
                                                      <option value="">Select</option>
                                                    </select>
                                                 </div>
                                                   <input type="hidden" name="mat_en[]" id="mat_en" >
                                              </td>
                                              <td>
                                                 <div class="form-group">
                                                     <textarea name="itemdesc[]" id="itemdesc" class="form-control" rows="1" required></textarea>
                                                 </div>
                                              </td>
                                               <td> 
                                                  <div class="form-group">
                                                     <input type="text" name="uom[]" id="uom1" class="form-control uom"autocomplete="off" required="" readonly> 
                                                  </div>
                                              </td>
                                               <td> 
                                                   <div class="form-group">
                                                      <input type="text" name="hsn[]" id="hsn1" class="form-control hsn"autocomplete="off" required readonly> 
                                                   </div>
                                               </td>
                                                <td> 
                                                    <div class="form-group">
                                                       <input type="text" name="qty[]" id="qty" class="form-control" autocomplete="off" required> </div>
                                                </td>
                                          </tr>
                                          <?php
                                           }
                                          ?>
                                        </tbody>
                                      </table>
                                    </div>
                                      <div class="col-lg-12">
                                         <div class="col-lg-6">
                                        <div class="form-group">
                                          <label for="message">Message</label>
                                          <textarea name="msg" id="pr_msg" class="form-control" rows="2" ><?php if(isset($_GET['p_id'])){ echo $fetch->message;}?></textarea>
                                        </div>
                                      </div>
                                        <div class="col-lg-6">
                                        <div class="form-group">
                                          <label for="shp_loc">Shipping Location</label>
                                          <textarea name="shp_loc" id="shp_loc" class="form-control" rows="2" ><?php if(isset($_GET['p_id'])){ echo $fetch->shipping;}?></textarea>
                                        </div>
                                      </div>
                                      </div>
                                      <div class="col-lg-12">
                                        <div class="col-lg-4">
                                          <div class="form-group">
                                          <label for="con_person">Contact Person</label>
                                         <select name="con_person" id="con_person" class="form-control con_person" required>
                                          <?php
                                          if(isset($_GET['p_id']))
                                          {
                                            $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' AND `id` = '$fetch->contact_person' order by `fullname` ASC";
                                            $efq=mysqli_query($con,$eq); 
                                            $select = "selected";
                                            while ($egq = mysqli_fetch_object($efq))
                                                { 
                                              echo '<option value="'. $egq->id . '" '.$select.'>' . $egq->fullname .'('.$egq->designation.')</option>';
                                                }
                                             $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
                                            $efq=mysqli_query($con,$eq); 
                                            while ($egq = mysqli_fetch_object($efq))
                                                { 
                                              echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
                                                }
                                             } else
                                             {
                                           ?>
                                            <option value=''>Type to Select Name</option>
                                           <?php
                                            $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
                                             $efq=mysqli_query($con,$eq); 
                                                  while ($egq = mysqli_fetch_object($efq))
                                                         { 
                                                 echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
                                                         }
                                             }
                                           ?>
                                     </select>
                                        <script type="text/javascript">
                                           $(document).ready(function () {
                                             $('#con_person').selectize({
                                               sortField: 'text'
                                               });
                                             });
                                        </script>   
                                    </div>
                                   </div>
                                    <div class="col-lg-4">
                                      <div class="form-group">
                                      <label for="con_per">Phone Number</label>
                                      <input type="text" name="co_per" id="co_per" class="form-control" onkeypress="return validateNumber(event);" autocomplete="off" value="<?php if(isset($_GET['p_id'])){ echo $fetch->contact_no;}?>">
                                      </div>
                                    </div>
                                 </div>
                        <div class="col-lg-12">
                            <input type="submit" name="<?php if(isset($_GET['p_id'])){echo "unitupdate";}else{ echo "unitsbmt";} ?>"  id="unitsbmt" value="<?php if(isset($_GET['p_id'])){echo "UPDATE";}else{ echo "SUBMIT";} ?>"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;" >    
                        </div>
                    </div>
                    </form>
        <p style="padding-top:20px;">&nbsp;</p>
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
    </body>
</html>
 <script type="text/javascript">
  function validateNumber(event) {
    var key = window.event ? event.keyCode : event.which;
    if (event.keyCode === 8 || event.keyCode === 46) {
        return true;
    } else if ( key < 48 || key > 57 ) {
        return false;
    } else {
        return true;
    }
};
</script>
     <script type="text/javascript">
    $(document).ready(function(){
    $("#unitsbmt").click(function(){
var project = $("#project").val();
var sub_project = $("#sub_project").val();
var material = $("#mat_name1").val();
var description = $("#itemdesc").val();
var qty = $("#qty").val();
var qty = $("#qty").val();
var pr_msg = $("#pr_msg").val();
var shp_loc = $("#shp_loc").val();
var con_per = $("#co_per").val();
var contact_person = $("#con_person").val();
var org = $("#organisation").val();
if(org ==''){
$('.org').css("border","2px solid #ec1313");
alert("Please mention organisation");
$('#organisation').focus();
return false;
}
if( project ==''){
$('.project').css("border","2px solid #ec1313");
$('.org').css("border","1px solid #D3D3D3");
alert("Please mention project name");
$('#project').focus();
return false;
}
if( sub_project ==''){
$('.sub_project').css("border","2px solid #ec1313");
$('.project,.org').css("border","1px solid #D3D3D3");
alert("Please mention Sub Project");
$('#sub_project').focus();
return false;
}
if( material ==''){
$('.mat_name').css("border","2px solid #ec1313");
$('.project, .sub_project,.org').css("border","1px solid #D3D3D3");
alert("Please mention your material");
$('#mat_name').focus();
return false;
}
if( description ==''){
  $('.project, .sub_project,.mat_name').css("border","1px solid #D3D3D3");
$('#itemdesc').css("border","2px solid #ec1313");
alert("Provide description ");
$('.itemdesc').focus();
return false;
}
if( qty ==''){
  $('.project, .sub_project,.org,.mat_name,#itemdesc').css("border","1px solid #D3D3D3");
$('#qty').css("border","2px solid #ec1313");
alert("Provide qty");
$('#qty').focus();
return false;
}
if( pr_msg ==''){
  $('.project, .sub_project,.org,.mat_name,#itemdesc,#qty').css("border","1px solid #D3D3D3");  
$('#pr_msg').css("border","2px solid #ec1313");
alert("Provide message.");
$('#pr_msg').focus();
return false;
}
if(  shp_loc ==''){
$('#shp_loc').css("border","2px solid #ec1313");
$('.project, .sub_project,.org,.mat_name,#itemdesc,#qty,#pr_msg').css("border","1px solid #D3D3D3");
alert("Please provide shipping Location");
$('#shp_loc').focus();
return false;
}
if(contact_person == '')
{
    $('.project, .sub_project,.org,.mat_name,#itemdesc,#qty,#pr_msg,#shp_loc').css("border","1px solid #D3D3D3");
$('.con_person').css("border","2px solid #ec1313");
alert("Provide name of contact person");
$('#con_person').focus();
return false;
}
if(  con_per ==''){
$('#co_per').css("border","2px solid #ec1313");
$('.project, .sub_project,.org,.mat_name,#itemdesc,#qty,#pr_msg,#shp_loc,#con_person').css("border","1px solid #D3D3D3");

alert("Please provide contact number");
$('#co_per').focus();
return false;
}
if(con_per.length!=10){
$('#co_per').css("border","2px solid #ec1313");
$('.project, .sub_project,.org,.mat_name,#itemdesc,#qty,#pr_msg,#shp_loc,#con_person').css("border","1px solid #D3D3D3");

alert("Please provide correct contact number");
$('#co_per').focus();
return false;
}
else{
  return true;
}
});
  });
    </script>


