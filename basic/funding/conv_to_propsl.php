<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['conv'])){

    $id = $_GET['id'];

    $unique_id = $_POST['u_id'];
    
    
    $company_name = mysqli_real_escape_string($con, $_POST['company_name']);
    $brnch_addrss = mysqli_real_escape_string($con, $_POST['brnch_addrss']);
    $discn_point = mysqli_real_escape_string($con, $_POST['discn_point']);
    $durn_rply = mysqli_real_escape_string($con, $_POST['durn_rply']);
    $follw_up_dt = date("Y-m-d H:i:s", strtotime($_POST['follw_up_dt']));
   


    $upqry = "UPDATE fund_investor_details SET `inv_stg`='PROPOSAL' ,`company_name`='$company_name',`brnch_addrss`='$brnch_addrss',`discn_point`='$discn_point',`durn_rply`='$durn_rply',`follw_up_dt`='$follw_up_dt',`enqry_status`='1' Where id =".$id;

    $upsql = mysqli_query($con, $upqry);

if($upsql){


  $askdocs = count($_POST['askd_docs']);

  for($i=0; $i<$askdocs; $i++){




    $askd_docs = mysqli_real_escape_string($con, $_POST['askd_docs'][$i]);

    $askqry = mysqli_query($con, "INSERT INTO `fund_investor_askdocs`(`askd_docs`, `unique_id`, `status`) VALUES ('$askd_docs', '$unique_id', '1')");
  }

  $sntdocs = count($_POST['snt_docs']);


  for($i=0; $i<$sntdocs; $i++){

 if ($_POST['snt_docs'][0] != ''){   

    $snt_docs = mysqli_real_escape_string($con, $_POST['snt_docs'][$i]);

       if($_FILES['attachment']['name'][$i]!='') {



    $exn = pathinfo($_FILES['attachment']['name'][$i], PATHINFO_EXTENSION);

    $attchmnt_pic = time().rand(1000,9999).'.'.$exn;

    $ottupl = move_uploaded_file($_FILES["attachment"]["tmp_name"][$i], 'sent_docs/'.$attchmnt_pic);

          }

         else {



    $attchmnt_pic = '';

          }

    $sntqry = mysqli_query($con, "INSERT INTO `fund_investor_sntdocs`(`snt_docs`,`attachment` ,`unique_id`, `status`) VALUES ('$snt_docs', '$attchmnt_pic','$unique_id', '1')");
  }
}
}
if($upsql){

  $msg= "Database Converted To Proposal Successfully.";
  header("refresh:2;url=mngcmpltdenqinvstr.php");
}

  }

?>





<?php
 $id = $_GET['id'];


 $ftqry = mysqli_query($con, "SELECT * FROM fund_investor_details where status ='1' AND id=".$id);

 $result = mysqli_fetch_object($ftqry);



 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Convert To Proposal: Suryam Group</title>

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
        <!-- <script src="../js/bootstrap.min.js"></script> -->

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>

   $(function () {

    $('#datetimepicker1').datetimepicker({



      format:'YYYY-MM-DD LT',

    });

  });

</script>

<script>
   $(document).ready(function(){

    $("#conv").click(function(){

   var company_name = $("#company_name").val();
   var brnch_addrss = $("#brnch_addrss").val(); 
   var discn_point = $("#discn_point").val();
   var askd_docs = $("#askd_docs").val();
   var durn_rply = $("#durn_rply").val();
   var follw_up_dt = $("#follw_up_dt").val();


   if (company_name == ''){
$('#company_name').css("border","2px solid #ec1313");

alert("Enter Company Name.");
$('#company_name').focus();
return false;

}

else if (brnch_addrss == '') {
$('#company_name').css("border","1px solid #D3D3D3");

$('#brnch_addrss').css("border","2px solid #ec1313");
alert("Enter Processing Branch Office Address.");
$('#brnch_addrss').focus();
return false;

}

else if (discn_point == '') {
$('#company_name,#brnch_addrss').css("border","1px solid #D3D3D3");

$('#discn_point').css("border","2px solid #ec1313");
alert("Enter Discussion Point.");
$('#discn_point').focus();
return false;

}
else if (askd_docs == '') {
$('#company_name,#brnch_addrss,#discn_point').css("border","1px solid #D3D3D3");

$('#askd_docs').css("border","2px solid #ec1313");
alert("Enter Asked Documents.");
$('#askd_docs').focus();
return false;

}

else if (durn_rply == '') {
$('#company_name,#brnch_addrss,#discn_point,#askd_docs').css("border","1px solid #D3D3D3");

$('#durn_rply').css("border","2px solid #ec1313");
alert("Enter Duration of Reply.");
$('#durn_rply').focus();
return false;

}

else if (follw_up_dt == '') {
$('#company_name,#brnch_addrss,#discn_point,#askd_docs,#durn_rply').css("border","1px solid #D3D3D3");

$('#follw_up_dt').css("border","2px solid #ec1313");
alert("Enter Follow Up Date.");
$('#follw_up_dt').focus();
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
    var max         = 10; 
    var wrap        = $(".input_fields_wrap"); 
    var add         = $(".add_field_button"); 
   
    var x = 1; 
    $(add).click(function(e){ 
        e.preventDefault();
        if(x < max){ 
            x++; 
            
           $(wrap).append('<div id="append" class="col-lg-12"> <div class="col-lg-4"> <div class="form-group"> <input type="text" name="askd_docs[]" id="askd_docs" class="form-control"  value= ""placeholder="Asked Documents" required autocomplete="off"> </div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); 
          
        }

        
    });
   
    $(wrap).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('#append').remove(); x--;
    })
});
</script>
<script type="text/javascript">
$(document).ready(function() {
    var max         = 10; 
    var wrap        = $(".input_fields_wrapone"); 
    var add         = $(".addone_field_button"); 
   
    var x = 1; 
    $(add).click(function(e){ 
        e.preventDefault();
        if(x < max){ 
            x++; 
            
           $(wrap).append('<div id="appendone" class="col-lg-12"> <div class="col-lg-4"> <div class="form-group"> <input type="text" name="snt_docs[]" id="snt_docs" class="form-control"  value= ""placeholder="Sent Documetns" required autocomplete="off"> </div></div><div class="col-lg-4"> <div class="form-group"> <input type="file" name="attachment[]" id="attachment" class="form-control" value="" required=""> </div></div><button class="btn btn-danger btn-xs removeone_field" style="margin-top:3px;">X</button></div>'); 
          
        }

        
    });
   
    $(wrap).on("click",".removeone_field", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('#appendone').remove(); x--;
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
                        <h4 class="page-header">Convert To Proposal:</h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
                
                         <span style="float:right;">
                            <a href="mngcmpltdenqinvstr.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span> 
                 </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">


                       <fieldset>
                    <legend><h5><b>Basic:</b></h5></legend>  

               <div class="col-lg-12">
                 
    
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="company_name">Company Name</label>
                          

                            <input type="text" class="form-control" name="company_name" id="company_name" value="" placeholder="Company Name" autocomplete='off'>
                            <input type="hidden"  name="u_id" id="u_id" value="<?php echo $result->unique_id; ?>" >

                          

                        </div>
                      </div>
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="brnch_addrss">Processing Branch Office Address</label>
                          
                              <textarea class="form-control" name="brnch_addrss" id="brnch_addrss" placeholder="Processing Branch Office Address" autocomplete='off'></textarea>


                        </div>
                      </div>
                    </div>
                    <div class="col-lg-12">
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="discn_point">Discussion Point</label>
                          
                              <textarea class="form-control" name="discn_point" id="discn_point" placeholder="Discussion Point" autocomplete='off'></textarea>


                        </div>
                      </div>
                 
    
                      
                    </div>
                  </fieldset>

                  <fieldset>
                    <legend><h5></h5></legend>  
<div class="input_fields_wrap">                         
                          <div class="col-lg-12">
                      
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="askd_docs">Document Checklist</label>
                                    
                                    <input type="text" name="askd_docs[]" id="askd_docs" class="form-control"  value= ""placeholder="Asked Documents" autocomplete="off">
                                    
                                </div>
                            </div>
                          


                                    <div class="col-lg-2">
                                     <div class="form-group">
                                    <button class="btn btn-primary btn-xs add_field_button">+</button>
                                     </div>
                                    </div>

                                 


                                    </div>
                                  </div>
  <div class="input_fields_wrapone">                         
                          <div class="col-lg-12">       
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="snt_docs">Sent Documetns</label>
                                    
                                    <input type="text" name="snt_docs[]" id="snt_docs" class="form-control"  value= ""placeholder="Sent Documetns" autocomplete="off">
                                    
                                </div>
                            </div>

                        

                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="attachment">Attachments</label>
                                 
                                    <input type="file" name="attachment[]" id="attachment" class="form-control"  value= "">
                                   
                                </div>
                            </div>
                            <div class="col-lg-2">
                                     <div class="form-group">
                                    <button class="btn btn-primary btn-xs addone_field_button">+</button>
                                     </div>
                                    </div>
                           
                          </div> 
      </div>                               

                  </fieldset>
             <fieldset>
                    <legend><h5></h5></legend>  

                       <div class="col-lg-12">
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="durn_rply">Duration of Reply</label>
                          
                             <input type="text" class="form-control" name="durn_rply" id="durn_rply" value="" placeholder="Duration of Reply" autocomplete='off'>

                           


                        </div>
                      </div>
                      <div class="col-lg-6">              
                        <div class="form-group">
                          <label for="follw_up_dt">Follow Up Date</label>
                          
                            

                              <div class='input-group date' id='datetimepicker1'>

                                    <input type="text" name="follw_up_dt" id="follw_up_dt" placeholder="YYYY-MM-DD" value="" class="form-control datepicker" autocomplete="off">

                                <span class="input-group-addon">

                                                          <span class="glyphicon glyphicon-calendar"></span>

                                                        </span>

                          </div>


                        </div>
                      </div>
                    </div> 





                  </fieldset>
                           
                       <div class="col-lg-12">

                                  <input type="submit" name="conv" id="conv"
                             value="Convert" class="btn btn-success mr-2" style="float:right;">
                            </div>

                        
                    </form>   
					
				
							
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
