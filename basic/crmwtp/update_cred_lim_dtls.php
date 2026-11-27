

<?php 
session_start();
require_once('../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Retail Module <Module name for which is it used>
# Page Name: view_cred_lim_dtls.php <self page name>
# About Page: This page is used to show the details of each credit limit.
        
# Creation By: Sushmita Bhadra <who created the page>
# Creation Date:  <page creation date>

# Modification By: <who recently modified this page>
# Modification Date:<page modification date>

# Linked Page(s): mng_cred_lim_list.php<pages name that link with this page>
# Database Tables:  rtl_credit_limit, mstr_emp, fin_customers <tables name that link with this page>

-->
<?php 

if(isset($_POST['Submit']))//update part(to update the ids of the new customers)
{

    $id=$_POST['unq_id'];
   $all_cust_id=$_POST['customer'];
  $allCustId_enteredBy= $_SESSION['ERP_SESS_ID']; 
     $app="UPDATE `crmwtp_credit_limit` SET `all_cust_id`='$all_cust_id',`allCustId_enteredBy`='$allCustId_enteredBy' WHERE `unique_id`='$id'"; 
   
    $appsql = mysqli_query($con , $app);
  if($appsql) {
    //Telegram Notifacation for Collection amount approve
      //require_once('TelegramNotification.php');
      //collectionApproveNotification($con,$id);

      $msg="Customer Id added Successfully."; 
      header("Location: mng_cred_lim_list.php?msg=$msg");

   }
   else
   {

      $msg="Customer Id could not be added.".mysqli_error($con); 
      header("Location: mng_cred_lim_list.php?msg=$msg");

   }

}




          $id=$_GET['id'];

          $query = mysqli_query($con,"SELECT x.*, y.fullname as 'ful_name' from crmwtp_credit_limit x, mstr_emp y WHERE  x. cre_lim_id=".$id." AND x.entered_by= y.id");

          $fetch = mysqli_fetch_object($query);
?>


<?php
function customer_name($con,$c_id){

     $qry = mysqli_query($con, "SELECT * FROM fin_customers WHERE id='$c_id' ");
            $fthe = mysqli_fetch_object($qry);
            return $fthe->companynm;


 }
 ?>
<!DOCTYPE html>

<html lang="en">
    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>View Details: Suryam Group</title>


        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <link href="../css/timeline.css" rel="stylesheet">

        <link href="../css/startmin.css" rel="stylesheet">



        <!-- Morris Charts CSS -->

        <link href="../css/morris.css" rel="stylesheet">

        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

     <!-- jQuery -->

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../js/bootstrap.min.js"></script>

    

    <link rel="shortcut icon" href="../images/favicon.png" />

<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>

</head>
    <body>

        <div id="wrapper">

        <!-- Navigation -->

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php');; // include Menu Portion ?>

              

            </nav>

<div id="page-wrapper">

				 <div class="row">

                    <div class="col-lg-12">

                       <h4 class="page-header">View Details</h4>

                        <span style="float:right;">

    <a href="mng_cred_lim_list.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
 <?php 
          if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
        ?>
    </span>

                  </div>

                </div>


                <div class="row">

 <fieldset>
          <form  method="POST" >


               <legend><h5><b>Basic info:-</b></h5></legend>
<div class="col-lg-12">

          <div class="col-lg-6"> 
            <div class="form-group">
              <label for="mnth">Entered By: </label>
                <b><?php 
                echo $fetch->ful_name; ?></b>
            </div>
          </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Credit For : </label>

                <?php echo $fetch->credit_for; ?> 
              </div>
          </div>

    </div>

        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="mnth">Customer Name: </label>

         
                 <?php
                                                    if($fetch->cust=='0')
                                                    {
                                                        echo $fetch->new_cust;
                                                    }
                                                    else
                                                    {
                                                       echo  customer_name($con,$fetch->cust);
                                                    }
               ?>


            </div>

           </div>

           <div class="col-lg-6"> 

              <div class="form-group">

                <label for="fid">Minimum Order Amt. : </label>

              
                  <?php
                                                    if($fetch->cust=='0')
                                                    {
                                                        echo $fetch->MOA_Minimum_Order_Amount;
                                                    }
                                                    else
                                                    {
                                                      // echo  m_o_a_exist($con,$fetch->exist_trans_amt);
                                                    }
               ?>

               </div>

             </div>

        </div>
        <div class="col-lg-12">
   
          <div class="col-lg-4">
              <div class="form-group">
            <label>Select Customer</label>
            <select name="customer" id="customer" class="form-control">
                    
                                     <?php
                                        $sql = "SELECT * FROM `fin_customers`  WHERE `status` = '1' AND `cust_status`='1'  AND `group_type`='5' and `group_subtype` = '11' ";
                                     $res = mysqli_query($con, $sql);
                                         echo "<option value=''>--Select--</option>";
                                              if(mysqli_num_rows($res) > 0)
                                               {
                                          while($row = mysqli_fetch_object($res)) {

                                                   echo "<option value='".$row->id."'>".$row->companynm."</option>"; 

                                              }
                                          } 
                                      ?>
            </select>
            </div>
          </div>
        </div>




        <div class="col-lg-12">

          <div class="col-lg-6">        

            <div class="form-group">

              <label for="mnth">Highest Credit Limit: </label>

             
                 <?php
                                                    if($fetch->cust=='0')
                                                    {
                                                        echo $fetch->HCL_new;
                                                    }
                                                    else
                                                    {
                                                      // echo  HCL_exist($con,$fetch->HCL_Existing);
                                                    }
               ?>

            </div>

           </div>

      </div>




        <div class="col-lg-10">



         <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <thead> 

                                            <tr> 

                                                <th>Terms</th>

                                                <th>Amount</th>

                                                <th>Days</th>

                                            </tr> 

                                            

                                        </thead> 

                                         <tbody>

                                           <?php 

                      

                      $eduquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `crmwtp_credit_limit` x , `crmwtp_cred_limit_terms` y WHERE x.unique_id = y.unique_id AND x.cre_lim_id = $id AND y.status = '1' ORDER BY y.id");

                          $i=1;

                while($row = mysqli_fetch_object($eduquery)){

                     ?>                   

                                 <tr> 

                                                <td><?php echo $row->terms;  ?></td>

                                                <td><?php echo $row->amount;  ?></td>

                                                <td><?php echo $row->days;  ?></td>

         

                                        </tr> 




                                          <?php $i++;} ?> 

                                             </tbody>

                                            </table>

                                    </div>

                                  </div>



</div>


<div class="col-lg-12">
          <div class="col-lg-2">
          </div>
          <div class="col-lg-2">
             <label for="mnth">Total Amount: </label>

          </div>

          <div class="col-lg-3">        

            <div class="form-group">

             <input type="text" class="form-control" readonly value=" <?php echo $fetch->t_amount; ?>">

            </div>

           </div>

      </div>

  <?php 
                           $empappID = array("1","12","2","215","216","74","316","219","358","8","43","352");
                            if (in_array($_SESSION['ERP_SESS_ID'], $empappID)) { 
                           ?>
                          <div class="col-lg-12">
                            <div class="col-lg-1">
                                  <input type="hidden" name="unq_id" value="<?php echo $fetch->unique_id?>"> 
                                 
                              
                             <input type="submit"  name="Submit" id="Submit" value="Submit"  class="btn btn-success mr-2"  >


                          
                            </div>
                         
                          </div>
                         <?php   } ?>


</form>

            </fieldset>

					    	

                </div>

              </div>


        </div>

    

        <script src="../js/metisMenu.min.js"></script>



        <!--Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>



    </body>

</html>