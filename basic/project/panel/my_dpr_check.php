<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
 require_once('../../new_header.php');
?>

   <title><?php if(isset($_GET['id'])) { echo "Daily Progress Report :"; } else { echo "Daily Progress Report :" ;} ?> : Suryam Group</title>
   <link rel="shortcut icon" href="images/favicon.png" />
      <style>
         label{
         text-align: center;
         }
      </style>
      
      <script type="text/javascript">
         $(document).ready(function(){
           $("[id='dpr']").click(function(){
             //alert(this.value);
             if($(this).val()=="Yes"){
               window.location.href = "prj_dpr.php?value=YES";
             }
             else{
               window.location.href = "prj_dpr.php?value=NO";
             }
             });
         });
      </script>
   
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <h4 class="alert-success p-3 fw-bolder"><?php if(isset($_GET['id'])) { echo "Daily Progress Report :"; } else { echo "Daily Progress Report :" ;} ?>
                         <span class="float-right list_icon mt-1">
                             <a href="##" onClick='javascript:location.href="view_prj_dpr.php"'><i class="fa-duotone fa-square-left fa-xl"></i></a>
                         </span>
                      </h4>
                   </div>
               </div>
             
               <!-- /.row -->
               <div class="row">
                  <!-- Body Starts Here -->    
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <?php 
                        if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
                        ?>
                     <!-- <div class="col-lg-12"> -->
                     <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                        <fieldset>
                           <legend>
                              <h5 class="fw-bolder">Work Details</h5>
                           </legend>
                        </fieldset>
                        <input type="radio" name="dpr" id="dpr" value="Yes"> Having Work &nbsp; &nbsp;
                        <input type="radio" name="dpr" id="dpr" value="No"> No Work &nbsp; &nbsp;                    
                     </form>
                     <p style="padding-top:20px;">&nbsp;</p>
                   </div>
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../../new_footer.php'); ?>
      