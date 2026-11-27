<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>


 <?php 
if(isset($_POST['add_route']))
{

  $date_time =  date("Y-m-d H:i:s", strtotime($_POST['need_date']));
    $firm=mysqli_real_escape_string($con,$_POST['firm']);
    $firm_type=mysqli_real_escape_string($con,$_POST['firm_type']);

    $route=$_POST['route'];
    $location=mysqli_real_escape_string($con,$_POST['location']);
    $contact_person=mysqli_real_escape_string($con,$_POST['contact_person']);
    $position = mysqli_real_escape_string($con,$_POST['position']);
    $contact_no=$_POST['contact_no'];
    $e_mail=$_POST['e_mail'];
    $owner=mysqli_real_escape_string($con,$_POST['owner']);
    $owner_cont_no=$_POST['owner_cont_no'];
    $mail=$_POST['mail'];

    $extq = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $img = time().rand(1000,9999).'.'.$extq;
    $upload = move_uploaded_file($_FILES["image"]["tmp_name"], 'image_store/'.$img);

    
    $brand=mysqli_real_escape_string($con,$_POST['brand']);
     $demand=mysqli_real_escape_string($con,$_POST['demand']);
    $others=mysqli_real_escape_string($con,$_POST['others']);

    $prod_uni_id = date('ymdhis');

 $query= mysqli_query($con,"INSERT INTO rtl_add_retailer(date_time,firm, firm_type,route,location ,contact_person, position ,contact_no ,e_mail ,owner,owner_cont_no ,mail ,img, prod_uni_id, brand, demand, others, status)values('$date_time','$firm','$firm_type', '$route', '$location' ,'$contact_person','$position' ,'$contact_no' ,'$e_mail' ,'$owner','$owner_cont_no' ,'$mail' ,'$img', '$prod_uni_id', '$brand',' $demand', '$others','1')");

 if($query)
 {
$coun = count($_POST['products']);
for($i=0; $i<$coun; $i++)
    {
$products=mysqli_real_escape_string($con,$_POST['products'][$i]);

$nw_qry = mysqli_query($con,"INSERT INTO `rtl_retailer_product`(`products`, `prod_uni_id`, `status`) VALUES ('$products', '$prod_uni_id', '1')");

      }
    

  }
if(!$query)

  {
    $msg="value not inserted".mysqli_error($con);
  }
  else{
    $msg="Retailer details added successfully";
  }
}



 ?>
 <?php
 if(isset($_POST['update_route']))
 {
      $id=$_GET['id'];

    $date_time =  date("Y-m-d H:i:s", strtotime($_POST['need_date']));
    $firm=mysqli_real_escape_string($con,$_POST['firm']);
    $firm_type=mysqli_real_escape_string($con,$_POST['firm_type']);

    $route=$_POST['route'];
    $location=mysqli_real_escape_string($con,$_POST['location']);
    $contact_person=mysqli_real_escape_string($con,$_POST['contact_person']);
    $position = mysqli_real_escape_string($con,$_POST['position']);
    $contact_no=$_POST['contact_no'];
    $e_mail=$_POST['e_mail'];
    $owner=mysqli_real_escape_string($con,$_POST['owner']);
    $owner_cont_no=$_POST['owner_cont_no'];
    $mail=$_POST['mail'];

 if($_POST['image_u']!='' && $_FILES['image']['name']== FALSE)

    {

            $img = $_POST['image_u']; // hidden value

    }

else {

    $extq = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $img = time().rand(1000,9999).'.'.$extq;
    $upload = move_uploaded_file($_FILES["image"]["tmp_name"], 'image_store/'.$img);
    //$img=$_POST['image'];
  }

    $products=$_POST['products'];
    $brand=mysqli_real_escape_string($con,$_POST['brand']);
     $demand=mysqli_real_escape_string($con,$_POST['demand']);
    $others=mysqli_real_escape_string($con,$_POST['others']);


   $query= mysqli_query($con,"UPDATE rtl_add_retailer SET date_time='$date_time',firm='$firm',firm_type='$firm_type',route='$route',location='$location' ,contact_person='$contact_person' ,position='$position',contact_no='$contact_no' ,e_mail='$e_mail' ,owner='$owner',owner_cont_no='$owner_cont_no' ,mail='$mail' ,img='$img',  brand='$brand', demand='$demand', others='$others' where status='1' and id=".$id);
if($query)
{
  $delete1 = mysqli_query($con , "DELETE from `rtl_retailer_product` where `prod_uni_id`='$_POST[prod_uni_id]'");

  $coun = count($_POST['products']);
  for($i=0; $i<$coun; $i++)
    {

          $prod_uni_id = $_POST['prod_uni_id'];

       $products=mysqli_real_escape_string($con,$_POST['products'][$i]);

       $nw_qry = mysqli_query($con,"INSERT INTO `rtl_retailer_product`(`products`, `prod_uni_id`, `status`) VALUES ('$products', '$prod_uni_id', '1')");

      }
}

if(!$query)

  {
    $msg="Unable to update Retailer details..".mysqli_error($con);
  }
  else{
    $msg="Retailer details Updated successfully";
  }


 }
 ?>

 <?php 
 if(isset($_GET['id'])){ 

    $id=$_GET['id'];

    $qry = mysqli_query($con, "SELECT x.*,y.`id` as `rt_no`, p.`loc` FROM rtl_add_retailer x, rtl_route y , crmwtp_product_details z ,rtl_mid_loc p where x.route=y.unique_id and x.location=p.id and x.status='1' and x.id=".$id);
    $result =mysqli_fetch_object($qry);

                      
}

 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Retailer Details "; } else { echo "Retailer Approval " ;} ?> : Suryam Group</title>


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

            <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

<!--<script src="../../js/bootstrap.min.js"></script> -->

        <!-- DATETIMEPICKER CDNs -->
  <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
    
    <link rel="shortcut icon" href="images/favicon.png" />

          <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
  $(document).ready(function() { 
    startclock ();
  })
</script>
<script type="text/javascript">
  
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
</script>


<script type="text/javascript">
  
$(document).ready(function(){
 $("#retailer_add").click(function(){

var need_date = $("#need_date").val();
var firm = $("#firm").val();
var firmExp = /^[a-zA-Z\s]*$/;
var route = $("#route").val();
var loc = $("#loc").val();
var contact_person= $("#contact_person").val();

var position=$("#position").val();
var contact_no=$("#contact_no").val();
var contact_noReg = /^\d{10}$/;
var e_mail=$("#e_mail").val();
var filter = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
var owner=$("#owner").val();
var owner_cont_no=$("#owner_cont_no").val();
var mail=$("#mail").val();
var filter2 = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;


var products=$("#products").val();
var brand=$("#brand").val();

    
if( need_date ==''){
            $('#need_date').css("border","2px solid #ec1313");
            alert("Select Date.");
            $('#need_date').focus();
            return false;
            }
   else if( firm ==''){
           $('#need_date').css("border","1px solid #D3D3D3");

            $('#firm').css("border","2px solid #ec1313");
            alert("Enter Firm.");
            $('#firm').focus();
            return false;
            }
    else if(!firmExp.test(firm))
           {
            $('#need_date').css("border","1px solid #D3D3D3");
            $('#firm').css("border","2px solid #ec1313");
            alert("Only Alphabets are allowed");
            $('#firm').focus();
            return false;
           }
     else if( route ==''){
           $('#need_date,#firm').css("border","1px solid #D3D3D3");

            $('#route').css("border","2px solid #ec1313");
            alert("Enter Route.");
            $('#route').focus();
            return false;
            }    
    else if( loc ==''){
           $('#need_date,#firm,#route').css("border","1px solid #D3D3D3");

            $('#loc').css("border","2px solid #ec1313");
            alert("Enter Location.");
            $('#loc').focus();
            return false;
            } 


  else if( contact_person ==''){
           $('#need_date, #firm, #route, #loc').css("border","1px solid #D3D3D3");

            $('#contact_person').css("border","2px solid #ec1313");
            alert("Enter Contact Person Name.");
            $('#contact_person').focus();
            return false;
            } 
    else if(!firmExp.test(contact_person))
           {
            $('#need_date, #firm, #route, #loc').css("border","1px solid #D3D3D3");

            $('#contact_person').css("border","2px solid #ec1313");
            alert("Only Alphabets are allowed");
            $('#contact_person').focus();
            return false;
           }



 else if( position ==''){
           $('#need_date, #firm, #route, #loc,#contact_person').css("border","1px solid #D3D3D3");

            $('#position').css("border","2px solid #ec1313");
            alert("Enter Position of the Contact Person.");
            $('#position').focus();
            return false;
            } 
  else if(!firmExp.test(position)){
           $('#need_date, #firm, #route, #loc,#contact_person').css("border","1px solid #D3D3D3");

            $('#position').css("border","2px solid #ec1313");
            alert("Position should consists of only alphabets.");
            $('#position').focus();
            return false;
            }

       else if( contact_no ==''){
           $('#need_date, #firm, #route, #loc, #contact_person, #position').css("border","1px solid #D3D3D3");
            $('#contact_no').css("border","2px solid #ec1313");
            alert("Enter Contact No Of Contact Person.");
            $('#contact_no').focus();
            return false;
            } 
       else if(!contact_noReg.test(contact_no)){
        
           $('#need_date, #firm, #route, #loc, #contact_person, #position').css("border","1px solid #D3D3D3");
            $('#contact_no').css("border","2px solid #ec1313");
            alert("Contact no should consists of only 10 digits.");
            $('#contact_no').focus();
            return false;
         
         }
    else if( e_mail ==''){
           $('#need_date, #firm, #route, #loc,#contact_person, #position, #contact_no').css("border","1px solid #D3D3D3");
            $('#e_mail').css("border","2px solid #ec1313");
            alert("Enter email of the Contact Person .");
            $('#e_mail').focus();
            return false;
            } 

 else if(!filter.test(e_mail))
           {
            
            $('#e_mail').css("border","2px solid #ec1313");
            alert("invalid mail id");
            $('#e_mail').focus();
            return false;
           }
  else if( owner ==''){
           $('#need_date, #firm, #route, #loc,#contact_person, #position, #contact_no, #e_mail').css("border","1px solid #D3D3D3");

            $('#owner').css("border","2px solid #ec1313");
            alert("Enter Owner Name.");
            $('#owner').focus();
            return false;
            }
  else if(!firmExp.test(owner)){
           $('#need_date, #firm, #route, #loc,#contact_person, #position, #contact_no, #e_mail').css("border","1px solid #D3D3D3");

            $('#owner').css("border","2px solid #ec1313");
            alert("Enter Only the alphbets.");
            $('#owner').focus();
            return false;
            }
  else if( owner_cont_no ==''){
           $('#need_date, #firm, #route, #loc,#contact_person, #position, #contact_no, #e_mail,#owner').css("border","1px solid #D3D3D3");

            $('#owner_cont_no').css("border","2px solid #ec1313");
            alert("Enter Owner Contact No.");
            $('#owner_cont_no').focus();
            return false;
            } 
 else if(!contact_noReg.test(owner_cont_no)){
           $('#need_date, #firm, #route, #loc,#contact_person, #position, #contact_no, #e_mail,#owner').css("border","1px solid #D3D3D3");

            $('#owner_cont_no').css("border","2px solid #ec1313");
            alert("Enter a valid Contact number.");
            $('#owner_cont_no').focus();
            return false;
            } 

else if( mail ==''){
           $('#need_date, #firm, #route, #loc,#contact_person, #position, #contact_no, #e_mail,#owner, #owner_cont_no').css("border","1px solid #D3D3D3");

            $('#mail').css("border","2px solid #ec1313");
            alert("Enter Owner Mail Id.");
            $('#mail').focus();
            return false;
            } 
  else if(!filter2.test(mail))
           {
            $('#need_date, #firm, #route, #loc,#contact_person, #position, #contact_no, #e_mail,#owner, #owner_cont_no').css("border","1px solid #D3D3D3");
            $('#mail').css("border","2px solid #ec1313");
            alert("invalid mail id");
            $('#mail').focus();
            return false;
          }

     else if( products ==''){
           $('#need_date, #firm, #route, #loc,#contact_person, #position, #contact_no, #e_mail,#owner, #owner_cont_no, #mail').css("border","1px solid #D3D3D3");

            $('#products').css("border","2px solid #ec1313");
            alert("Enter Product Name");
            $('#products').focus();
            return false;
            }
 else if( brand ==''){
           $('#need_date, #firm, #route, #loc,#contact_person, #position, #contact_no, #e_mail,#owner, #owner_cont_no, #mail, #products').css("border","1px solid #D3D3D3");

            $('#brand').css("border","2px solid #ec1313");
            alert("Enter Product Brand.");
            $('#brand').focus();
            return false;
            } 

          
    
      else
      {

        return true;
      }          

 })

})
</script>


   </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
        <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Retailer Details :"; } else { echo "Retailer Details :" ;} ?></h4>
            <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
        
        <span style="float:right;">
          <button onClick='javascript:location.href="mng_retailer_dtls.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        </span>

        <?php 
          if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
        ?>
      <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
        <fieldset> 
          <legend><h5><b>Details:</b></h5></legend>

        <div class="col-lg-12">
     <div class="col-lg-6">
        <div class="form-group">
            <label>Date</label>
              <div class='input-group date' id='datetimepicker1'>
                    <input type="text" class="form-control" name="need_date" id="need_date" value="<?php if(isset($_GET['id'])){echo $result->date_time;}?>" placeholder="Need By Date">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
              </div>
        </div>
    </div>
                    

        </div>
        <div class="col-lg-12">
                 <div class="col-lg-6">
                          <div class="form-group">
                               <label for="fr_om">Name Of the Firm </label>
                                   <input type="text" placeholder="Enter Firm" name="firm" class="form-control"  id="firm"  value="<?php if(isset($_GET['id']))  { echo $result->firm; } ?>"  autocomplete="off">
                            </div>
                   </div>
                    <div class="col-lg-6">
                          <div class="form-group">
                               <label for="fr_om">Firm Type </label>
                                   <select name="firm_type" placeholder="Select Firm Type" class="form-control"  id="firm"   autocomplete="off">
                                     <?php if(isset($_GET['id']))  {


                                            echo '<option>'.$result->firm_type.'</option> ';

                                            }?>
                                    <option>--Select Firm Type--</option>
                                    <option>Retailer</option>
                                    <option>Distributer</option>
                                   </select>
                            </div>
                   </div>
        </div>

        <div class="col-lg-12">
                    <div class="col-lg-6">
                          <div class="form-group">
                               <label>Route No </label>
                                  <select type="text" name="route" class="form-control" id="route" >

                        <?php if(isset($_GET['id']))  {


                                            echo '<option value="'. $result->route .'">'. "Route No- ".$result->rt_no.'</option> ';

                                            }?>
                                    <option value="">--Select route--</option>
                                    <?php
                                    $route="SELECT * FROM rtl_route where status=1";
                                    $query=mysqli_query($con,$route);
                                    while($run=mysqli_fetch_object($query))
                                    {
                                        echo '<option value="'.$run->unique_id.'">Route No - '.$run->id.'</option>';
                                    }


                                    ?>

                                  </select>

                      </div>
                    </div>

                    <script>
            $(document).ready(function() 
            {
              $("#route").change(function() 
              { 
         //alert('hi');
                var route1 = $(this).val();
                //if(state != "") {
                 // alert(route1);
                  $.ajax({
                    url:"ajax_location.php",
                    data:{a:route1},
                    type:'POST',
                    success:function(e) {
                      var resp = $.trim(e);
                      $("#loc").html(resp);

                    }
                  });
               // }
        

              });
            });
        </script>

                <script>
$(document).ready(function(){
              $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD LT'});
});
          </script>
                        <div class="col-lg-6">
                        <div class="form-group">
                            <label>Location</label>
                            <select name="location" class="form-control"  id="loc" class="loc">
                                <?php

if(isset($_GET['id']))
{

      echo "<option value='".$result->location."'>".$result->loc."</option>";
    
} 
?>
                                <option value="">--select location--</option>

                              
                            </select>
                        </div>
                    </div>

        </div>
        <div class="col-lg-12">
                    <div class="col-lg-6">
                          <div class="form-group">
                               <label for="distance">Contact Person</label>
                                   <input type="text" placeholder="Enter Contact Person Name" name="contact_person" class="form-control" id="contact_person" value="<?php if(isset($_GET['id'])){echo $result->contact_person;}?>" autocomplete="off">

                            </div>
                   </div>
                   <div class="col-lg-6">
                          <div class="form-group">
                               <label for="distance">Position </label>
                                   <input type="text" placeholder="Enter the Position of Contact Person" name="position" class="form-control" id="position" value="<?php if(isset($_GET['id'])){echo $result->position;}?>" autocomplete="off">

                            </div>
                   </div>
        </div>
                   

    <div class="col-lg-12">
         <div class="col-lg-6">  
                                    <div class="form-group">
                                        <label for="location">Contact No </label>
                                        <input type="text"  placeholder="Enter Contact No" name="contact_no" class="form-control" id="contact_no" value="<?php if(isset($_GET['id'])){echo $result->contact_no;}?>"  autocomplete="off" required>

                                    </div>

        </div>
        <div class="col-lg-6">  
                                    <div class="form-group">
                                        <label for="location">Email </label>
                                        <input type="text" placeholder="Enter mail of Contact Person" name="e_mail" class="form-control" id="e_mail" value="<?php if(isset($_GET['id'])){echo $result->e_mail;}?>"  autocomplete="off" required>

                                    </div>

        </div>

  </div>
 
 
<div class="col-lg-12">
    <div class="col-lg-6">
                          <div class="form-group">
                               <label for="t_dis">Owner</label>
                                 
                            <input type="text" name="owner" id="owner" placeholder="Owner" class="form-control" value="<?php if(isset($_GET['id'])){echo $result->owner;}?>" autocomplete="off" >
                         </div>
    </div>
</div>
<div  class="col-lg-12">
    <div class="col-lg-6">
                          <div class="form-group">
                               <label for="t_dis">Owner's Contact No</label>
                                  
                            <input type="text" name="owner_cont_no" id="owner_cont_no"  placeholder="Contact No" class="form-control" value="<?php if(isset($_GET['id'])){echo $result->owner_cont_no;}?>" autocomplete="off" >
                         </div>
    </div>
     <div class="col-lg-6">  
                                    <div class="form-group">
                                        <label for="location">Email </label>
                                        <input type="text" placeholder="Enter mail of the Owner" name="mail" class="form-control" id="mail" value="<?php if(isset($_GET['id'])){echo $result->mail;}?>"  autocomplete="off" required>

                                    </div>

        </div>


</div>

<div class="col-lg-12">
    <div class="col-lg-6">
                          <div class="form-group">
                               <label>Image  </label>
                                 
                            <input type="file" name="image" id="image" class="form-control"   accept=".jpg, .jpeg, .png">
<!-- accept attribute in input type file will show only allowed extensions when the choose file button is clicked -->
                                         <?php

                                        if(isset($_GET['id'])){



                                        if($result->img!='')

                                                { 

                                                ?>

                                                <img src="<?php echo 'image_store/'.$result->img; ?>" height=120 width=150 class="thumbnail" >

                                                <input type="hidden" name="image_u" value="<?php echo $result->img; ?> "class= "form-control">

                                        <?php    }  } ?>
                         </div>
    </div>

</div>

 <script>
  $(document).ready(function(e){
    var lim  = 5;
    var wrap = $(".sushmita");
    var add= $(".add_field_button");
     var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();
        if(x<lim)
        {
          x++;
          $(wrap).append('<div class="col-lg-12" id="dd"><div class="col-lg-6"><div class="form-group"><label for="t_dis">Products </label><select type="text" name="products[]" id="products" placeholder="Distance" class="form-control" value="" autocomplete="off" ><?php if(isset($_GET['id']))  { echo '<option value="'. $result->id.'">'. $result->model_name.'</option> '; }?><option value="">--Select product--</option><?php $route="SELECT * FROM crmwtp_product_details where status= '1'"; $query=mysqli_query($con,$route); while($run=mysqli_fetch_object($query)){ echo '<option value="'.$run->id.'">'.$run->model_name.'</option>';}?></select></div></div><button class="btn btn-danger btn-xs subtract" style="margin-top:3px;">X</button> </div>');

        }
        else
        {
          alert('Maximum 5 appends can be done');
        }

      });

   $(wrap).on("click",".subtract",function(e){

      e.preventDefault();
      $(this).parent('#dd').remove(); x--;
    })
  });
 </script>

 <div class="sushmita">

<div class="col-lg-12">


    <div class="col-lg-6">
                          <div class="form-group">
                               <label for="t_dis">Products </label>
                                
                                 <?php if (!isset($_GET['id'])) 
                                 {?>
                            <select type="text" name="products[]" id="products" placeholder="Distance" class="form-control" value="" autocomplete="off" >
                           

                              
                              <option value="">--Select product--</option>
                                    <?php
                                    $route="SELECT * FROM crmwtp_product_details where status= '1'";
                                    $query=mysqli_query($con,$route);
                                    while($run=mysqli_fetch_object($query))
                                    {
                                        echo '<option value="'.$run->id.'">'.$run->model_name.'</option>';
                                    }

                                  }
                                  ?>
                              </select>

                             
                         </div>
    </div>

    <div class="col-lg-2">
                            <div class="form-group">
                               <button class="btn btn-primary btn-xs add_field_button">+</button>
                            </div>
                          </div> 

</div>

<?php if(isset($_GET['id']))  
{
$id = $_GET['id'];
      $new = mysqli_query($con, "SELECT z.model_name , z.id as i_d FROM `rtl_add_retailer` x ,`rtl_retailer_product` y, `crmwtp_product_details` z WHERE x.id='$id' AND x.prod_uni_id= y.prod_uni_id AND z.id =y.products AND x.status='1' ");
             
                                    
          $l = 1; 
          while($req = mysqli_fetch_object($new)){

          ?>
          <div id="dd" class="col-lg-12">                                                              

                     <div class="col-lg-6">

                                       <div class="form-group">

                                         

                                 <input type="hidden" name="prod_uni_id" id="prod_uni_id" value="<?php echo $result->prod_uni_id;?>">
                                

                                  <select  name="products[]" id="products" placeholder="Distance" class="form-control" value="" autocomplete="off" >

                                      <?php  echo '<option value="'. $req->i_d.'">'. $req->model_name.'</option>';?>
                                     <option value="">--Select product--</option>
                                    <?php
                                    $route="SELECT * FROM crmwtp_product_details where status= '1'";
                                    $query=mysqli_query($con,$route);
                                    while($run=mysqli_fetch_object($query))
                                    {
                                        echo '<option value="'.$run->id.'">'.$run->model_name.'</option>';
                                    }

                                  
                                  ?></select>
                                   

                                       </div> 

                                    </div>                  
         

                              <?php if($l > 1) { ?>            

                                  <button class="btn btn-danger btn-xs subtract" style="margin-top:3px;">X</button> 

                                  <?php } ?>        



                        </div>



                    <?php $l++; } 
              } ?>                    

</div>

<div class="col-lg-12">
 
    <div class="col-lg-6">
                          <div class="form-group">
                               <label for="t_dis">Brand </label>
                                  
                            <input type="text" name="brand" id="brand" placeholder="Enter Product Brand" class="form-control" value="<?php if(isset($_GET['id'])){echo $result->brand;}?>" autocomplete="off" >
                         </div>
    </div>
     <div class="col-lg-6">
                          <div class="form-group">
                               <label for="t_dis">Demand </label>
                                 
                            <input type="text" name="demand" id="owner" placeholder="Demand" class="form-control" value="<?php if(isset($_GET['id'])){echo $result->demand;}?>" autocomplete="off">
                         </div>
    </div>

</div>


<div class="col-lg-12">
    <div class="col-lg-6">
                          <div class="form-group">
                               <label for="t_dis">Others </label>
                                  
                            <input type="text" name="others" id="others" placeholder="" class="form-control" value="<?php if(isset($_GET['id'])){echo $result->others;}?>" autocomplete="off" >
                         </div>
    </div>

</div>

            </fieldset>
        
        <div class="col-lg-12" >
           <input type="submit" name="<?php if(isset($_GET['id'])){echo "update_route";} else{echo "add_route";}?>" id="retailer_add" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
