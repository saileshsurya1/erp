<?php require_once ('../auth.php'); ?>

<?php require_once ('../config.php'); ?>

<?php

   if (isset($_POST['menusbmt'])) // Add query

   

   {

       $parent_id = $_POST['parent_id'];

       $super_mnu = $_POST['super_mnu_id'];

       $url = $_POST['url'];

       

       $is_approval = $_POST['is_approval'];

       $menu_nme = mysqli_real_escape_string($con, $_POST['menu_nme']);

       $menu_link = mysqli_real_escape_string($con, $_POST['menu_link']);

       $menu_icon = addslashes($_POST['menu_icon']);

       $created_on = date('Y-m-d H:i:s');

       $created_by = $_SESSION['ERP_SESS_ID'];

   

      $query = "INSERT INTO `master_live_menu` (`menu_nme`,`menu_link`,`icon`,`parent_id`,`super_menu`,`position`,`url`, `is_approval`, `created_on`, `created_by`,`modify_on`,`modify_by`, `active_status`, `status`) 

      VALUES ('$menu_nme','$menu_link','$menu_icon','$parent_id','$super_mnu','0','$url', '$is_approval', '$created_on','$created_by','0000-00-00','0','1', '1')";

       $sql = mysqli_query($con, $query);

      $mnuID = mysqli_insert_id();

       if ($sql)

       {

        include('update_super_menu.php');

           $msg = "Menu Added Successfully.";

       }

   }

   ?>

<?php

   if (isset($_POST['upmenusbmt'])) // Update query

   

   {

       $id = $_GET['id'];

       $parent_id = $_POST['parent_id'];

       $url = $_POST['url'];
       $super_mnu = $_POST['super_mnu_id'];

       

       $is_approval = $_POST['is_approval'];

       $menu_nme = mysqli_real_escape_string($con, $_POST['menu_nme']);

       $menu_link = mysqli_real_escape_string($con, $_POST['menu_link']);

       $menu_icon = addslashes($_POST['menu_icon']);

       $modify_on = date('Y-m-d H:i:s');

       $modify_by = $_SESSION['ERP_SESS_ID'];

      $up = "UPDATE `master_live_menu` SET `menu_nme`='$menu_nme', `menu_link`='$menu_link',  `icon`='$menu_icon', `parent_id`='$parent_id', `super_menu` = '$super_mnu',`url`='$url',`is_approval`='$is_approval',`modify_on` = '$modify_on', `modify_by`='$modify_by' WHERE `id`=" . $id; 

       $upsql = mysqli_query($con, $up);

       $mnuID = $_GET['id'];

       if ($upsql)

       {

        include('update_super_menu.php');

           $msg = "Menu Updated Successfully.";

       }

   }

   ?>

<?php

   if (isset($_GET['id'])) // Fetch query w.r.t `id`

   

   {

       $id = $_GET['id'];

       $fetch = mysqli_query($con, "SELECT * FROM `master_live_menu` WHERE `active_status`='1' AND `id`=" . $id);

       $row = mysqli_fetch_object($fetch);

   }

   ?>

<!DOCTYPE html>

<html lang="en">

   <head>

      <meta charset="utf-8">

      <meta http-equiv="X-UA-Compatible" content="IE=edge">

      <meta name="viewport" content="width=device-width, initial-scale=1">

      <title><?php if (isset($_GET['id']))

         {

             echo "Update Menu :";

         }

         else

         {

             echo "Add Menu :";

         } ?> : Suryam Group</title>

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

      <link href="../css/fontawesome-iconpicker.css" rel="stylesheet" type="text/css">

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



      <!-- SELECTIZE CDN -->



        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />



         <!-- SELECTIZE CDN -->



      <!--Clock-->

      <script src="../js/clock.js" type="text/javascript"></script>

      <!--//Clock-->

      <script>

         $(document).ready(function() { 

           startclock ();

         })

      </script>

      <script>

      $(document).ready(function() {           

          $('#parent_id').selectize({

            //sortField: 'text'

          });

      });

      </script>

      <style type="text/css">

         .form-check-inline {

         display: inline-flex;

         align-items: center;

         padding-left: 0; 

         }

      </style>

      <script>

         // Form Validation

         /*$(document).ready(function(){    

         $("#menusbmt").click(function(){   

         var menu_nme = $("#menu_nme").val();

         var menu_link = $("#menu_link").val();

         var menu_icon = $("#menu_icon").val();

         var parent_menu = $("#parent_id").val();

         // Checking for Blank Fields.

         if(menu_nme ==''){

         $('#menu_nme').css("border","2px solid #ec1313");

         alert("Enter Navigation Name");

         $('#menu_nme').focus();

         return false;

         }

         else if(menu_link ==''){

         $('#menu_link').css("border","2px solid #ec1313");

         alert("Enter The Navigation URL");

         $('#menu_link').focus();

         return false;

         }

         else if(menu_icon ==''){

         $('#menu_icon').css("border","2px solid #ec1313");

         alert("Enter The Navigation Icon");

         $('#menu_icon').focus();

         return false;

         }

         else if(parent_menu ==''){

         $('#parent_id').css("border","2px solid #ec1313");

         alert("Select Parent Navigation");

         $('#parent_id').focus();

         return false;

         }

         else {

            return true;

         }

         });

         });*/

         function URLReq(){

             var reqUrl = $("input[name=url]:checked").val();

             

             if(reqUrl=='0'){

                 $("#menu_link").attr('disabled', 'disabled');
                 $("input[name=is_approval]").attr('disabled', 'disabled');
                  $("input[name=menu_link]").val('');
                 $("input[name=is_approval]").attr('checked', false);

             }

             else{

                 $("#menu_link").removeAttr('disabled');
                 $("input[name=is_approval]").removeAttr('disabled');

                 

             }

         }

         function URLReq1(a){

             var reqUrl1 = $("#parent_id").val();

             

             if(reqUrl1=='-1' || reqUrl1=='0'){

                 $("input[name=url]").attr('disabled', 'disabled');

               
                

                 $("#super_mnu_id").attr('disabled', 'disabled');
                 $("input[name=url]").attr('checked', false);
                 $("input[name=menu_link]").val('');
                 $("input[name=is_approval]").attr('checked', false);
                 $('#super_mnu_id option').removeAttr("selected");

             }

             else{

                  $("input[name=url]").removeAttr('disabled');

                 $("#menu_link").removeAttr('disabled');

                 //$("input[name=is_approval]").removeAttr('disabled');

                 $("#super_mnu_id").removeAttr('disabled');


                 $("input[name=url]").attr('checked', false);
                 $("input[name=menu_link]").val('');
                 $("input[name=is_approval]").attr('checked', false);
                 $('#super_mnu_id option').removeAttr("selected");

                 

             }
               $("#menu_link").attr('disabled', 'disabled');

              $("input[name=is_approval]").attr('disabled', 'disabled');


              $.ajax({url: "get_super_menu.php",
             type: 'POST', 
             data: { mnu: a },  
                 success: function(result) { 
                
                var last = result.split(',').pop();

                

                

                
                
                 $("#super_mnu_id option[value="+last+"]").prop('selected', true);
                 
                 
                     }});
        

              

         }

      </script>

   </head>

   <body>

      <div id="wrapper">

         <!-- Navigation -->

         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #2e5f77;" >               

            <?php require_once ('../header.php'); // include Header Portion

               ?>

         </nav>

         <div id="page-wrapper" style="margin-left:0;">

            <div class="row">

               <div class="col-lg-12">

                  <h4 class="page-header"><?php if (isset($_GET['id']))

                     {

                         echo "Update Navigation :";

                     }

                     else

                     {

                         echo "Add Navigation :";

                     } ?></h4>

               </div>

               <!-- /.col-lg-12 -->

            </div>

            <!-- /.row -->

            <div class="row">

               <!-- Body Starts Here -->  

               <span style="float:right;">

               <button onClick='javascript:location.href="mngmenu_live.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

               </span>                  

               <?php if (isset($msg))

                  {

                      echo "<i style=color:#33D15B;>" . $msg . "</i>";

                  } ?>

               <form name="form" method="post" class="forms-sample">

                  <fieldset>

                     <legend>

                        <h5><b>&nbsp;</b></h5>

                     </legend>

                     <div class="col-lg-12">

                        <div class="col-lg-6">

                           <div class="form-group">

                              <label for="sub_prdct_nme">Navigation Name</label>

                              <input type="text" class="form-control" name="menu_nme" id="menu_nme" value="<?php if (isset($_GET['id']))

                                 {

                                     echo $row->menu_nme;

                                 } ?>" placeholder="Navigation Name" autocomplete='off' required>

                           </div>

                        </div>

                        <div class="col-lg-6">

                           <label>URL</label>    

                           <fieldset class="form-group">

                              <div class="form-check-inline">

                                 <label class="form-check-label">

                                 <input type="radio" class="form-check-input" name="url" value="1" onClick="URLReq();" <?php if (isset($_GET['id']))

                                    {

                                      if ($row->parent_id == -1 || $row->parent_id == 0)

                                        {
                                          echo "disabled";
                                        }
                                     

                                        else if ($row->url == 1)

                                        {

                                            echo 'checked';

                                        }

                                    }

                                     ?> required>Yes

                                 </label>

                              </div>

                              <div class="form-check-inline">

                                 <label class="form-check-label">

                                 <input type="radio" class="form-check-input" name="url" value="0" onClick="URLReq();" <?php if (isset($_GET['id']))

                                    {

                                       if ($row->parent_id == -1 || $row->parent_id == 0)

                                        {
                                          echo "disabled";
                                        }

                                        else if ($row->url == 0)

                                        {

                                            echo 'checked';

                                        }

                                    } ?> required>No

                                 </label>

                              </div>

                           </fieldset>

                        </div>

                        <div class="col-lg-6" style="clear: both;">

                           <div class="form-group">

                              <label for="prdct_id">Parent Navigation</label>

                              <select name="parent_id" class="form-control" id="parent_id" required onChange="URLReq1(this.value);">

                                 <?php

                                    if (isset($_GET['id']))

                                    {
                                       if ($row->parent_id == -1)

                                        {

                                            echo '<option value="-1">Super Menu</option>';

                                        }
                                        else if ($row->parent_id == 0)

                                        {

                                            echo '<option value="0">Primary Menu</option>';

                                        }

                                        else

                                        {

                                    

                                            $mnameqry = mysqli_query($con, "SELECT * FROM `master_live_menu` WHERE `id` = " . $row->parent_id . "  and `status`='1'");

                                    

                                            $getmname = mysqli_fetch_object($mnameqry);

                                    

                                            echo '<option value="' . $getmname->id . '">' . createOptionView($getmname->parent_id, $con). ' ' . $getmname->menu_nme . '</option>';

                                        }

                                    

                                    }

                                    ?>

                                 <option value="">--Select Menu--</option>

                                 <option value="-1">Super Menu</option>

                                 <option value="0">Primary Menu</option>

                                 <?php

                                    $prjqry = "SELECT * FROM `master_live_menu` where `status`='1' and `url` = '0' ";

                                    $fetprjqry = mysqli_query($con, $prjqry);

                                    

                                    while ($getprj = mysqli_fetch_object($fetprjqry))

                                    {



                                        echo '<option value="' . $getprj->id . '">' . createOptionView($getprj->parent_id, $con). ' ' . $getprj->menu_nme . '</option>';

                                    }

                                    ?>

                              </select>

                           </div>

                        </div>

                        

                        <div class="col-lg-6">

                           <div class="form-group">                        

                              <label for="sub_prdct_nme">Navigation URL</label>

                              <input type="text" class="form-control" name="menu_link" id="menu_link" value="<?php if (isset($_GET['id']))

                                 {

                                     echo $row->menu_link;

                                 } ?>" placeholder="Navigation URL" autocomplete='off' <?php if (isset($_GET['id']))

                                 {


                                     if ($row->url == '0' || $row->url == '-1' || $row->parent_id == -1 || $row->parent_id == 0)

                                     {

                                         echo 'disabled';

                                     }

                                 } ?> required>

                                 Eg. purchase/panel/mngmrn.php

                           </div>

                        </div>

                        

                        <div class="col-lg-6" style="clear:both;">

                           <div class="form-group">

                              <label for="sub_prdct_nme">Navigation Icon</label>

                              <input type="text" class="form-control" name="menu_icon" id="menu_icon" placeholder="Navigation Icon" autocomplete='off' value="<?php if (isset($_GET['id']))

                                 {

                                     echo $row->icon;

                                 } ?>"  required/>

                                 Eg. fa-money

                           </div>

                        </div>

                                                

                        <div class="col-lg-6">

                           <div class="form-group">

                              <label>Having Approval Matrix</label>    

                              <fieldset class="form-group">

                                 <div class="form-check-inline">

                                    <label class="form-check-label">

                                    <input type="radio" class="form-check-input" name="is_approval" value="1" <?php if (isset($_GET['id']))

                                       {

                                          if ($row->url == '0' || $row->url == '-1' || $row->parent_id == -1 || $row->parent_id == 0)

                                     

                                           {

                                               echo 'disabled';

                                           }

                                           else if ($row->is_approval == 1)

                                           {

                                               echo 'checked';

                                           }

                                       }

                                        ?> required>Yes



                                    </label>

                                 </div>

                                 <div class="form-check-inline">

                                    <label class="form-check-label">

                                    <input type="radio" class="form-check-input" name="is_approval" value="0" <?php if (isset($_GET['id']))

                                       {

                                          if ($row->url == '0' || $row->url == '-1' || $row->parent_id == -1 || $row->parent_id == 0)

                                           {

                                               echo 'disabled';

                                           }

                                           else if ($row->is_approval == 0)

                                           {

                                               echo 'checked';

                                           }

                                       } ?> required>No

                                    </label>

                                 </div>

                              </fieldset> 

                           </div>

                        </div>


                        <div class="col-lg-6" style="clear: both;">

                           <div class="form-group">

                              <label for="prdct_id">Super Menu Type</label>

                              <select name="super_mnu_id" class="form-control" id="super_mnu_id" required
                              <?php if ($row->parent_id == -1 || $row->parent_id == 0 || !$row->super_menu =='')

                                        {
                                          echo "disabled";
                                        }
                                     ?>
                              >

                                 <?php

                                    if (isset($_GET['id']))

                                    {
                                       

                                        
                                    

                                            $mnameqry1 = mysqli_query($con, "SELECT * FROM `master_live_menu` WHERE `id` = " . $row->super_menu . "  AND `status`='1'");

                                    

                                            $getmname1 = mysqli_fetch_object($mnameqry1);

                                    

                                            echo '<option value="' . $getmname1->id . '">' . $getmname1->menu_nme . '</option>';

                                        

                                    

                                    }

                                    ?>

                                 <option value="">--Select Super Menu--</option>

                                 

                                 <?php

                                    $prjqry1 = "SELECT * FROM `master_live_menu` where `status`='1' and `parent_id` = '-1' ";

                                    $fetprjqry1 = mysqli_query($con, $prjqry1);

                                    

                                    while ($getprj1 = mysqli_fetch_object($fetprjqry1))

                                    {



                                        echo '<option value="' . $getprj1->id . '">' . $getprj1->menu_nme . '</option>';

                                    }

                                    ?>

                              </select>

                           </div>

                        </div>

                        

                        <div class="col-lg-6">

                           <div class="form-group">

                              <input type="submit" name="<?php if (isset($_GET['id']))

                                 {

                                     echo "upmenusbmt";

                                 }

                                 else

                                 {

                                     echo "menusbmt";

                                 } ?>" id="menusbmt"

                                 value="<?php if (isset($_GET['id']))

                                    {

                                        echo "UPDATE";

                                    }

                                    else

                                    {

                                        echo "ADD";

                                    } ?>" class="btn btn-success mr-2" style="float:right;">

                           </div>

                        </div>

                     </div>

                  </fieldset>

               </form>

               <p style="padding-top:20px;">&nbsp;</p>

               <!-- //Body Ends Here -->        

            </div>

            <!-- /.row -->

         </div>

         <?php

         function createOptionView($menu, $con)

         {                         

                     $query = mysqli_query($con, "SELECT * FROM `master_live_menu` WHERE `id`=" . $menu);

                     $sql = mysqli_fetch_object($query);

                     $j = 1;

                     if ($sql->parent_id==0)

                     {

                          $html = $sql->menu_nme.' &nbsp;&gt;&gt;&nbsp; ';                         

                     }

                     else

                     {

                         $html = $sql->menu_nme.' &nbsp;&gt;&gt;&nbsp; ';         

                     } 



                     if (!$sql->id==0)

                            {  

                            $html1 = createOptionView($sql->parent_id, $con);     

                           $html1 .= $html;

                            }

             return $html1;

         }

         ?>

         <!-- /#page-wrapper -->

         <?php require_once ('../footer.php'); ?>

      </div>

      <!-- /#wrapper -->

      <!-- Metis Menu Plugin JavaScript -->

      <script src="../js/metisMenu.min.js"></script>

      <!-- Custom Theme JavaScript -->

      <script src="../js/startmin.js"></script>

      <script src='../js/fontawesome-iconpicker.js'></script>

      <script>

      $('#menu_icon').iconpicker();

    </script>

   </body>

</html>