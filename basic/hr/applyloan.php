<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<?php 
if (isset($_POST['apploan'])) { //insert query
     $name_id = $_SESSION['ERP_SESS_ID'];
     $loan_amt = $_POST['loan_amt'];
     $loan_resn = mysqli_real_escape_string($con, $_POST['loan_resn']);
     $bank_name = mysqli_real_escape_string($con, $_POST['bank_name']);
     $check_no = mysqli_real_escape_string($con, $_POST['check_no']);
     $repayment_month = $_POST['repayment_month'];
     $any_default = mysqli_real_escape_string($con, $_POST['any_default']);
     $created_on = date('Y-m-d H:i:s');
     $unique_id = "LO".rand(10000,99999)."AN";

$insqry = "INSERT INTO hr_loan_application (name_id,loan_amt,loan_resn,bank_name,check_no,repayment_month,any_default,created_on,unique_id,status) VALUES('$name_id','$loan_amt','$loan_resn','$bank_name','$check_no','$repayment_month','$any_default','$created_on','$unique_id','1')";
$sql=mysqli_query($con, $insqry);

if($sql){
    $lend = count($_POST['lender']);



    for($i=0; $i<$lend; $i++)
    {
          if ($_POST['lender'][0] != ''){
          $lender = mysqli_real_escape_string($con, $_POST['lender'][$i]);
          $amount_taken = $_POST['amount_taken'][$i];
          $tenure = $_POST['tenure'][$i];
          $reason = mysqli_real_escape_string($con, $_POST['reason'][$i]);

          $ins = "INSERT INTO hr_ongoing_loan(lender,amount_taken,tenure,reason,unique_id,status) VALUES ('$lender','$amount_taken','$tenure','$reason','$unique_id','1')";
          $qryy = mysqli_query($con, $ins);
      
}
    }
}
if ($sql) {
    $msg="Loan Application Added Successfully";
}

}


?>
<?php 
if(isset($_POST['upapploan'])){ //update query
    
    $id=$_GET['id'];
    $loan_amt = $_POST['loan_amt'];
     $loan_resn = mysqli_real_escape_string($con, $_POST['loan_resn']);
     $bank_name = mysqli_real_escape_string($con, $_POST['bank_name']);
     $check_no = mysqli_real_escape_string($con, $_POST['check_no']);
     $repayment_month = $_POST['repayment_month'];
     $any_default = mysqli_real_escape_string($con, $_POST['any_default']);


     $upqry= "UPDATE hr_loan_application SET loan_amt='$loan_amt',loan_resn='$loan_resn',bank_name='$bank_name',check_no='$check_no',repayment_month='$repayment_month',any_default='$any_default' WHERE id=".$id;
     $upsql =mysqli_query($con, $upqry);

     if($upsql){

        $deleteqry =mysqli_query($con , "DELETE from `hr_ongoing_loan` where `unique_id`='$_POST[unique_id]'");

        $lend1 = count($_POST['lender']);

         for($i=0; $i<$lend1; $i++){
           if ($_POST['lender'][0] != ''){

         $unique_id = $_POST['unique_id'];  
          $lender = mysqli_real_escape_string($con, $_POST['lender'][$i]);
          $amount_taken = $_POST['amount_taken'][$i];
          $tenure = $_POST['tenure'][$i];
          $reason = mysqli_real_escape_string($con, $_POST['reason'][$i]);

          $insqryy =mysqli_query($con, "INSERT INTO hr_ongoing_loan(lender,amount_taken,tenure,reason,unique_id,status) VALUES ('$lender','$amount_taken','$tenure','$reason','$unique_id','1' )");
         
}
         }

     }

if($upsql) { 
$msg="Loan Application Updated Successfully."; 

}



}




?>

<?php 
if(isset($_GET['id'])){ //fetch query

    $id=$_GET['id'];

    $ftqry = mysqli_query($con, "SELECT x.*,z.`fullname` FROM `hr_loan_application` x,`mstr_emp` z WHERE x.id='$id' AND x.name_id=z.id AND x.status='1'");
    $result =mysqli_fetch_object($ftqry);

}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Loan Application :" ;} ?> : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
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



<script type="text/javascript">
$(document).ready(function(){
$("#apploan").click(function(){

 var loan_amt = $("#loan_amt").val();
 var loan_resn = $("#loan_resn").val();
 var bank_name = $("#bank_name").val();
 var check_no = $("#check_no").val();
 var repayment_month = $("#repayment_month").val();
 var any_default = $("#any_default").val();
 var no = /^[0-9]+\.?[0-9]*$/;

 // alert(loan_amt);
if (loan_amt == ''){
$('#loan_amt').css("border","2px solid #ec1313");
alert("Enter Loan Amount");
$('#loan_amt').focus();
return false;
}
else if (!loan_amt.match(no)){
$('#loan_amt').css("border","2px solid #ec1313");
alert("Enter Loan Amount In Numbers");
$('#loan_amt').focus();
return false;
}

else if (loan_resn == ''){
$('#loan_amt').css("border","1px solid #D3D3D3");

$('#loan_resn').css("border","2px solid #ec1313");
alert("Enter Loan Reason");
$('#loan_resn').focus();
return false;
}
else if (bank_name == ''){
$('#loan_amt,#loan_resn').css("border","1px solid #D3D3D3");

$('#bank_name').css("border","2px solid #ec1313");
alert("Enter Bank Name");
$('#bank_name').focus();
return false;
}
else if (check_no == ''){
$('#loan_amt,#loan_resn,#bank_name').css("border","1px solid #D3D3D3");

$('#check_no').css("border","2px solid #ec1313");
alert("Enter Check Number");
$('#check_no').focus();
return false;
}
else if (repayment_month == ''){
$('#loan_amt,#loan_resn,#bank_name,#check_no').css("border","1px solid #D3D3D3");

$('#repayment_month').css("border","2px solid #ec1313");
alert("Select Repayment Month");
$('#repayment_month').focus();
return false;
}
else if (any_default == ''){
$('#loan_amt,#loan_resn,#bank_name,#check_no,#repayment_month').css("border","1px solid #D3D3D3");

$('#any_default').css("border","2px solid #ec1313");
alert("Enter Any Default");
$('#any_default').focus();
return false;
}



else{
    return true;
}






    })
    })



</script>
<script type="text/javascript">
$(document).ready(function() {
    var max         = 10; //Loan Field
    var wrap        = $(".input_fields_wrap"); 
    var add         = $(".add_field_button"); 
   
    var x = 1; 
    $(add).click(function(e){ 
        e.preventDefault();
        if(x < max){ 
            x++; 
            
           $(wrap).append('<div id="append" class="col-lg-12"><div class="col-lg-3"><div class="form-group"><input type="text" name="lender[]" id="lender" value="" class="form-control" required="" autocomplete="off" placeholder="Lender"></div></div><div class="col-lg-2"><div class="form-group"><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" name="amount_taken[]" id="amount_taken" value="" class="form-control" required="" autocomplete="off" placeholder="Amount"></div></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="tenure[]" id="tenure" value="" class="form-control" required="" autocomplete="off" placeholder="Tenure"></div></div><div class="col-lg-4"><div class="form-group"><input type="text" name="reason[]" id="reason"  class="form-control" required="" autocomplete="off" placeholder="Reason"></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); 
          
        }
    });
   
    $(wrap).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('#append').remove(); x--;
    })
});
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                       <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Loan Application :" ;} ?></h4>
               <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                            <a href="mngapplyloan.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->   
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample">
                        <fieldset><legend><h5><b>Basic:</b></h5></legend>
                            <div class="col-lg-12">                                                              
                                   <div class="col-lg-6">
                                       <div class="form-group">
                                         <label for="name_id">Name</label>
                                        
                                          <input type="text" name="name_id" id="name_id"  class="form-control" value="<?php if(isset($_GET['id'])){echo $result ->fullname ;}else{ echo $_SESSION['ERP_SESS_FULLNAME'];} ?>" autocomplete="off" readonly placeholder="Name"> 
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-lg-6">
                                     <div class="form-group">
                                        <label for="loan_amt">Loan Amount</label>
                                        <div class="input-group">
                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        
                                          <input type="text" name="loan_amt" id="loan_amt"  class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->loan_amt;} ?>" autocomplete="off" placeholder="Loan Amount">
                                          </div> 
                                  
                                     </div>
                                </div> 
                                                   

                        </div>
                         <div class="col-lg-12">                                                              
                                   <div class="col-lg-6">
                                       <div class="form-group">
                                         <label for="loan_resn">Reason</label>
                                        
                                          <input type="text" name="loan_resn" id="loan_resn"  class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->loan_resn;} ?>" autocomplete="off" placeholder="Reason"> 
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-lg-6">
                                     <div class="form-group">
                                        <label for="bank_name">Bank Name</label>
                                      <input type="text" name="bank_name" id="bank_name"  class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->bank_name;} ?>" autocomplete="off" placeholder="Bank Name">
                                          
                                  
                                     </div>
                                </div>

                        </div>
                        <div class="col-lg-12">                                                              
                                   <div class="col-lg-6">
                                       <div class="form-group">
                                         <label for="check_no">Security Cheque Number</label>
                                        
                                          <input type="text" name="check_no" id="check_no"  class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->check_no;} ?>" autocomplete="off" placeholder="Security Cheque Number"> 
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-lg-6">
                                     <div class="form-group">
                                        <label for="repayment_month">Repayment Month</label>
                                <select name="repayment_month" id="repayment_month" class="form-control">
                                    <?php 
                                    if (isset($_GET['id'])) {
                                        echo '<option value="'.$result->repayment_month.'">'.$result->repayment_month.'</option>';
                                    }


                                    ?>
                                

                                <option value="">--Select--</option>
                                <option value="January">January</option>
                                <option value="February">February</option>
                                <option value="March">March</option>
                                <option value="April">April</option>
                                <option value="May">May</option>
                                <option value="June">June</option>
                                <option value="July">July</option>
                                <option value="August">August</option>
                                <option value="September">September</option>
                                <option value="October">October</option>
                                <option value="November">November</option>
                                <option value="December">December</option>
                                  

                              </select>
                                          
                                  
                                     </div>
                                </div>

                        </div>






                        </fieldset>
                        <fieldset><legend><h5><b>Ongoing Loan Details / Credit Card Details:</b></h5></legend>
    <div class="input_fields_wrap">
                <div class="col-lg-12">

                           <div class="col-lg-3">
                             <div class="form-group">
                                <label for="lender">Lender</label>
                               <?php if (!isset($_GET['id'])) {?>
                                   <input type="text" name="lender[]" id="lender" value="" class="form-control" autocomplete="off" placeholder="Lender"> 
                             <?php } ?>

                             </div> 
                          </div>
                          <div class="col-lg-2">
                             <div class="form-group">
                                <label for="amount_taken">Amount</label>
                                <?php if (!isset($_GET['id'])) {?>
                                <div class="input-group">
                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                
                                   <input type="text" name="amount_taken[]" id="amount_taken" value="" class="form-control" autocomplete="off" placeholder="Amount"> 
                               </div>
                               <?php } ?>
                               

                             </div> 
                          </div>
                          <div class="col-lg-2">
                             <div class="form-group">
                                <label for="tenure">Tenure (In Months)</label>
                                <?php if (!isset($_GET['id'])) {?>
                               
                                   <input type="text" name="tenure[]" id="tenure" value="" class="form-control" autocomplete="off" placeholder="Tenure"> 
                             <?php } ?>

                             </div> 
                          </div>
                          <div class="col-lg-4">
                             <div class="form-group">
                                <label for="reason">Reason</label>
                                <?php if (!isset($_GET['id'])) {?>
                                   <input type="text" name="reason[]" id="reason"  class="form-control" autocomplete="off" placeholder="Reason"> 
                              <?php } ?>

                             </div> 
                             
                          </div>
                          <div class="col-lg-1">
                            <div class="form-group">
                               <button class="btn btn-primary btn-xs add_field_button">+</button>

                            </div>

                          </div> 

                          

                </div> 
                <?php 
                            if (isset($_GET['id'])) {
                                $ftcqry=mysqli_query($con, "SELECT x.*,y.* FROM hr_loan_application x, hr_ongoing_loan y WHERE x.id=$id AND y.unique_id = x.unique_id");

                                 $coun = mysqli_num_rows($ftcqry);
                      
                               if($coun > 0) {
                               $k = 1;      
                           while($req=mysqli_fetch_object($ftcqry)) {   ?>
 
                  <div id="append" class="col-lg-12">
                  <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>">
                           <div class="col-lg-3">
                             <div class="form-group">
                                   <input type="text" name="lender[]" id="lender" value="<?php if(isset($_GET['id'])){ echo $req->lender; } ?>" class="form-control" autocomplete="off" placeholder="Lender"> 
                             </div> 
                          </div>
                          <div class="col-lg-2">
                             <div class="form-group">
                                
                                <div class="input-group">
                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                
                                   <input type="text" name="amount_taken[]" id="amount_taken" value="<?php if(isset($_GET['id'])){ echo $req->amount_taken; } ?>" class="form-control" autocomplete="off" placeholder="Amount"> 
                               </div>
                             </div> 
                          </div>
                          <div class="col-lg-2">
                             <div class="form-group">
                                   <input type="text" name="tenure[]" id="tenure" value="<?php if(isset($_GET['id'])){ echo $req->tenure; } ?>" class="form-control" autocomplete="off" placeholder="Tenure"> 
                             </div> 
                          </div>
                          <div class="col-lg-4">
                             <div class="form-group">
                                   <input type="text" name="reason[]" id="reason"  value="<?php if(isset($_GET['id'])){ echo $req->reason; } ?>" class="form-control" autocomplete="off" placeholder="Reason"> 
                             </div> 
                          </div>
                          
                        <?php if($k > 1) { ?>            
                         <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button> 
                                <?php } ?>
</div> 
                   <?php $k++; } }  else { ?>
                    <div id="append" class="col-lg-12">
                     <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>">
                           <div class="col-lg-3">
                             <div class="form-group">
                                
                               
                                   <input type="text" name="lender[]" id="lender" value="" class="form-control" autocomplete="off" placeholder="Lender"> 
                             

                             </div> 
                          </div>
                          <div class="col-lg-2">
                             <div class="form-group">
                                
                                <div class="input-group">
                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                
                                   <input type="text" name="amount_taken[]" id="amount_taken" value="" class="form-control" autocomplete="off" placeholder="Amount"> 
                               </div>
                               

                             </div> 
                          </div>
                          <div class="col-lg-2">
                             <div class="form-group">
                                
                               
                                   <input type="text" name="tenure[]" id="tenure" value="" class="form-control" autocomplete="off" placeholder="Tenure"> 
                             

                             </div> 
                          </div>
                          <div class="col-lg-4">
                             <div class="form-group">
                                
                               
                                   <input type="text" name="reason[]" id="reason"  class="form-control" autocomplete="off" placeholder="Reason"> 
                             

                             </div> 
                             
                          </div>
                          

                          

                </div> 
            <?php } }  ?>
            </div>

                        </fieldset>
                        <fieldset><legend><h5><b></b></h5></legend>
                        <div class="col-lg-12">                                                              
                                   <div class="col-lg-6">
                                       <div class="form-group">
                                         <label for="any_default">Any Default ?</label><br>

            <span style="font-size:10px; color: #c23611;">* If Yes Then Provide Full Details.</span>
                                          <input type="text" name="any_default" id="any_default"  class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->any_default;} ?>" autocomplete="off" placeholder="Any Default"> 
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-lg-6">
                                     <div class="form-group">
                                        
                                          
                                  
                                     </div>
                                </div>

                        </div>
                        </fieldset>

                            <div class="col-lg-12">
                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upapploan"; } else { echo "apploan" ;} ?>" id="apploan"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>




                        </form>
                        <p style="padding-top:20px;">&nbsp;</p> 
					
					
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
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
