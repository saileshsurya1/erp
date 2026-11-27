<?php require_once('../../auth.php'); ?>

<?php 

  require_once('../../config.php'); 

  //require_once('PHPMailer/PHPMailer_v5.1/class.phpmailer.php'); //library added in download source.

?>


<?php

// if(isset($_POST['rfqsbmt'])) // Add query

// {


//                $last_id_qry = mysqli_query($con,"SELECT `rfq_no` FROM `prj_rfq` order by `id` DESC limit 1;");

//                             $count = mysqli_num_rows($last_id_qry);

                             

//                              if($count >= 1) {

//                             $get_last_id = mysqli_fetch_object($last_id_qry);

//                             $rfq_no = $get_last_id->rfq_no+1;

//                              } else {

//                             $rfq_no = 1;

//                              }

//   $rfq_no = $rfq_no;

//   $maker_id = $_SESSION['ERP_SESS_ID'];

//   $need_date = $_POST['need_date'];

//   $organisation = $_POST['organisation'];

//   $sup_loc = $_POST['sup_loc'];

//   $prj_id = $_POST['prj_id'];

//   $sp_id = $_POST['sp_id'];

//   $sub_work_id = $_POST['sub_work'];

//   $req_no = $_POST['req_no'];

//   $billing_address_name = $_POST['billing_address_name'];

//   $billing_address = $_POST['billing_address'];

//   $shipping_address_name = $_POST['shipping_address_name'];

//   $shipping_address = $_POST['shipping_address'];

//   $gst_no = $_POST['gst_no'];

//   $created_on = date('Y-m-d H:i:s');

//   $random = date('Ymdhis');



//   $query = "INSERT INTO `prj_rfq` (`rfq_no`, `maker_id`, `need_date`, `organisation`, `sup_loc`,`prj_id`, `sp_id`, `sub_work_id`, `req_no`, `billing_address_name`, `billing_address`, `shipping_address_name`, `shipping_address`, `gst_no`, `unique_id`, `created_on`, `status`) VALUES ('$rfq_no', '$maker_id', '$need_date', '$organisation', '$sup_loc','$prj_id', '$sp_id', '$sub_work_id', '$req_no', '$billing_address_name', '$billing_address', '$shipping_address_name', '$shipping_address', '$gst_no', '$random' ,'$created_on', '1')";



//   $sql = mysqli_query($con , $query);



//   if ($sql) {





//     if(isset($_POST['choose_mat'])){



//       $nm = count($_POST['choose_mat']);

    

//       for ($i=0; $i <$nm ; $i++) { 



//         $numat = $_POST['choose_mat'][$i];

//         //echo $numat;



//         $qmat = mysqli_query($con,"SELECT * FROM `prj_requisition_bom` WHERE id = $numat");

//         $ftmat = mysqli_fetch_object($qmat);



//         $mat = $ftmat->material_name;

//         $qty = $ftmat->final_qty;



//         $remark = $_POST["remark$numat"];



//         // echo $mat;

//         // echo "<br>";

//         // echo $qty;

//         // echo "<br>";

//         // echo $remark;

//         // echo "<br>";



//         $itemq = mysqli_query($con,"INSERT INTO `prj_item_req_all` (`unique_id`, `material_id`, `qty`, `remarks`, `status`, `created_on`) VALUES ('$random' , '$mat', '$qty', '$remark' , '1', '$created_on')");

//       }

//     }

      

    



//     $suplml = count($_POST['supl_mail']);

//     for ($i=0; $i < $suplml ; $i++) { 



//         $supl_mail = $_POST['supl_mail'][$i];

//         $req_no = $_POST['req_no'];



//         $new_query = "INSERT INTO `prj_rfq_supl_mail` (`supl_mail`, `req_no`, `unique_id`, `status`, `created_on`) VALUES ('$supl_mail' , '$req_no', '$random', '1', '$created_on')";



//         $new_sql = mysqli_query($con, $new_query);

//     }

    





// //Mail Integration

// $supml = count($_POST['supl_mail']);

//         for($j=0;$j<$supml;$j++){

    

//  $to = $_POST['supl_mail'][$j];



//       $from = 'noreply@groupsurya.co.in'; // Constant

//       $from_name = 'Surya International';

    

//       $subject = 'Enquiry For Quotation';



//       $msg = file_get_contents('quotation_mail_format.php');

//       $msg = str_replace("[\]",'',$msg);



//       $rfqno = $rfq_no;

//       $sender_name = $_SESSION['ERP_SESS_FULLNAME'];

//       $msg = str_replace("#RFQNO",$rfqno,$msg);

//       $msg = str_replace("#UNIQUE",$random,$msg);

//       $msg = str_replace("#NAMES",$sender_name,$msg);

//       //echo $j;

//       $newsmtp =  'smtpmailer'.$j;

//     //  echo $newsmtp;

//     $$newsmtp = function ($from,$to, $from_name, $subject, $msg)

//       {



//           global $message;

//           $mail = new PHPMailer();

//           $mail->IsSMTP();

//           //$mail->SMTPDebug = 1;

//           $mail->SMTPAuth = true;

    

//           $mail->SMTPSecure = 'ssl';

//           $mail->Host = 'mail.groupsurya.co.in';

//           $mail->Port = 465;

//           $mail->Username = 'noreply@groupsurya.co.in';

//           $mail->Password = 'C$-3X~;byihR';   

          

//           $mail->WordWrap = 50; // set word wrap to 50 characters // break to new line after 50 characters.

//           $mail->IsHTML(true);

//           $mail->From = $from;

//           $mail->FromName = $from_name;

//           $mail->Sender=$from; // indicates ReturnPath header

//           $mail->AddReplyTo($from, $from_name); // indicates ReplyTo headers

//       //  $mail->AddCC('jitendra@syonindia.com', 'ziten');

//           $mail->Subject = $subject;

//           $mail->Body = $msg;



//           $mail->AddAddress($to);

          



//           if(!$mail->Send())

//           {

//               $message = 'Mail error: '.$mail->ErrorInfo;

//               return true;

//           }

//           else

//           {

//               $message = 'Mail sent successfully!';

//               //echo $message;

//               return false;

//           }

       



//     };

  

//    $$newsmtp($from,$to, $from_name ,$subject, $msg);

//    }



// //Mail Integration



//   }



//   if($sql) {

//     $msg="RFQ Added Successfully.";

//     //header( "refresh:3;url=view_orders.php" );

//   } 

// }

?>



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Entry For Quotation: Suryam Group</title>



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



        <style>

          .glyphicon{

            line-height: 0 !important;

          }

        </style>

		

		    <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>



        <!-- DATETIMEPICKER CDNs -->

          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

          <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

       

          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->

		

      		<link rel="shortcut icon" href="images/favicon.png" />

          <!--Clock-->

          <script src="../../js/clock.js" type="text/javascript"></script>

          <!--//Clock-->

          <script>

          $(document).ready(function() { 

            startclock ();

          })

          </script>

<script>
  $(document).keypress(
  function(event){
    if (event.which == '13') {
      event.preventDefault();
    }
});
</script>

          <script>

              $(document).ready(function() {

                //$("#organisation").change(function() { 

                  var org = $("#organisation").val();

                  var state = $("#stid").val();

                  if(org != "") {

                    $.ajax({

                      url:"getgst.php",

                      data:{org_id:org, stid:state},

                      type:'POST',

                      success:function(response) {

                        var resp = $.trim(response);

                        $("#gst").html(resp);

                      }

                    });

                  }

                //});

              });

          </script>



          <script>

            // Form Validation

            $(document).ready(function(){

              

            $("#rfqsbmt").click(function(){

              

            var need_date = $("#need_date").val();

            var supl_mail = $("#supl_mail").val();



            // Checking for Blank Fields.



            if( need_date ==''){

            $('#need_date').css("border","2px solid #ec1313");

            alert("Enter Need By Date");

            $('#need_date').focus();

            return false;

            }

            else if( supl_mail ==''){

            $('#need_date').css("border","1px solid #D3D3D3");



            $('#supl_mail').css("border","2px solid #ec1313");

            alert("Enter Supplier Mail ID");

            $('#supl_mail').focus();

            return false;

            }



            else {

              return true;

            }



            });

            });



          </script>



          <script>

            $(document).ready(function() {

              var max_fields      = 10; //Maximum input boxes allowed

              var wrapper         = $(".addSupplier"); //Fields wrapper

              var add_button      = $(".addv"); //Add button ID

             

              var x = 1; //initlal text box count

              $(add_button).click(function(e){ //on add input button click

                  e.preventDefault();

                  if(x < max_fields){ //max input box allowed

                      x++; //text box increment

                

                     $(wrapper).append('<div class="col-lg-12 append"><div class="col-lg-3"><div class="form-group"><input type="email" name="supl_mail[]" id="supl_mail" class="form-control" required></div></div><button id="addrem" class="btn btn-danger btn-xs remove_field" style="margin-top: 3px;">X</button></div>');

                

              }else{

                alert('Maximum '+max_fields+' groups are allowed.');

              }

              });

             

              $(wrapper).on("click",".remove_field", function(e){ //user click on remove text

                  e.preventDefault(); 

              $(this).parent('.append').remove(); x--;

              });

          });

            

          </script>



          <script>

             $(function () {

              $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});

            });

          </script>



          <script>

            $(document).ready(function() {

              $('#choose_all_mat').click(function() {

                $(this.form.elements).filter(':checkbox').prop('checked', this.checked);

              });

            });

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

                        <h5 class="page-header" style="color: brown;font-weight: bold;text-align: center;">ENQUIRY FOR QUOTATIONS</h5>

                    </div>

                    <!-- /.col-lg-12 -->

                  </div>

        <?php	

          $id=$_GET['id'];

          $sql_fetch = mysqli_query($con,"SELECT x.*,y.*, x.id as mat_id FROM `prj_order` x , `prj_project` y WHERE x.id = $id AND x.project_name = y.id AND x.status='1' ");

          $fetch = mysqli_fetch_object($sql_fetch);

        ?>			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here --> 

                   

		<span style="float:right;">

	

    <button onClick='javascript:location.href="view_req.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>

		</span>	 	

				

				<?php 

          if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br><br>"; }

          if(isset($message)) { echo "<b style=color:green;>".$message."</b>";echo "<br>"; }

        ?>

				<form name="form" method="POST" class="forms-sample">

        <fieldset>

          <?php 

              $reqid = $_GET['id'];

              $sql_fetchs = mysqli_query($con,"SELECT x.*, y.pname,y.id as prid,a.spname,a.id as spjid,c.sname,c.id as sti, d.fullname,d.uemail,e.sub_bms,f.organisation FROM `prj_requisition` x, `prj_project` y, `prj_order` z, `prj_subproject` a, `prj_order_details` b, `prj_state` c, `mstr_emp` d, `prj_sub_bms` e, `prj_organisation` f WHERE x.id = $reqid AND x.`project_name` = z.`id` AND z.`project_name` = y.`id` AND z.`unique_id` = b.`unique_id` AND b.`sp_name` = a.`id` AND b.`sid` = c.`id` AND x.`req_person` = d.`id` AND x.`sub_work` = e.`id` AND x.`org_id` = f.`id` ");



              $i = 1;



                    while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>



                      <div class="col-lg-2" style="margin-bottom: 20px;">

                          <label>RFQ No</label>

                          

                          <?php

                            $last_id_qry = mysqli_query($con,"SELECT `rfq_no` FROM `prj_rfq` order by `id` DESC limit 1;");

                            $count = mysqli_num_rows($last_id_qry);

                             

                             if($count >= 1) {

                            $get_last_id = mysqli_fetch_object($last_id_qry);

                            $req_auto_id = $get_last_id->rfq_no+1;

                             } else {

                            $req_auto_id = 1;

                             }

                          ?>                        

                            <input type="text" class="form-control" name="rfq_no" id="rfq_no" value="<?php echo $req_auto_id; ?>" readonly>

                            

                        </div>



                    <legend><h5><b>Requisition Details info:-</b></h5></legend>



                    <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;">

                      <!-- <thead> -->



                        <tr style="margin-top: 30px;">

                          <th>Requisition No</th>

                          <td><?php echo $fetchs->reqno; ?>

                            <input type="hidden" name="req_no" id="req_no" value="<?php echo $fetchs->reqno; ?>">

                          </td>



                          <?php

                            $req_no = $fetchs->reqno;

                            $sel_add = mysqli_query($con,"SELECT x.*, y.* FROM `pur_address` x, `prj_requisition` y WHERE y.`reqno` = $req_no AND y.`billing_address_name` = x.`id` ");

                            $que = mysqli_fetch_object($sel_add);



                            $sel_sadd = mysqli_query($con,"SELECT x.*, y.* FROM `pur_address` x, `prj_requisition` y WHERE y.`reqno` = $req_no AND y.`shipping_address_name` = x.`id` ");

                            $ques = mysqli_fetch_object($sel_sadd); 

                          ?>

                          <input type="hidden" name="billing_address_name" id="billing_address_name" value="<?php echo $que->billing_address_name; ?>">

                          <input type="hidden" name="billing_address" id="billing_address" value="<?php echo $que->billing_address; ?>">



                          <input type="hidden" name="shipping_address_name" id="shipping_address_name" value="<?php echo $ques->shipping_address_name; ?>">

                          <input type="hidden" name="shipping_address" id="shipping_address" value="<?php echo $ques->shipping_address; ?>">



                          <th>Requisition Date</th>

                          <td><?php echo $fetchs->req_date; ?></td>



                          <th>Need By Date</th>

                          <td style="width: 200px;">

<!--                             <div class="form-group">

                              <div class='input-group date' id='datetimepicker1'>

                                <input type="text" class="form-control" name="need_date" id="need_date" required placeholder="Enter Need By Date">

                                <span class="input-group-addon">

                                  <span class="glyphicon glyphicon-calendar"></span>

                                </span>

                              </div>

                            </div> -->

                          </td>

                        </tr>

                     <!--  </thead> -->



                      <tr>

                        <th>Project Name</th>

                        <td colspan="5"><?php echo $fetchs->pname; ?>

                          <input type="hidden" name="prj_id" id="prj_id" value="<?php echo $fetchs->prid; ?>">

                        </td>

                      </tr>

                      <tr>

                        <th>Sub-Project Name</th>

                        <td colspan="2"><?php echo $fetchs->spname; ?>

                          <input type="hidden" name="sp_id" id="sp_id" value="<?php echo $fetchs->spjid; ?>">

                        </td>

                        <th>BMS Name</th>

                        <td colspan="2"><?php echo $fetchs->sub_bms; ?>

                          <input type="hidden" name="sub_work" id="sub_work" value="<?php echo $fetchs->sub_work; ?>">

                        </td>

                      </tr>



                      <tr>

                        <th>Organisation Name</th>

                        <td colspan="2">

                          <div class="form-group">

                            <select name="organisation" id="organisation" class="form-control" readonly>

                              

                              

                                <?php echo "<option value='" . $fetchs->org_id ."'>" . $fetchs->organisation."</option>";?>

                              

                            </select>

                          </div>

                        </td>

                        <th>State</th>

                        <td colspan="2">

                          <?php echo $fetchs->sname; ?>

                           <input type="hidden" name="stid" id="stid" value="<?php echo $fetchs->sti; ?>"> 

                        </td>

                      </tr>



                      <tr>

                        <th>Supply Location</th>

                        <td colspan="6">

                          <?php echo $fetchs->shipping_address; ?>

                          <input type="hidden" name="sup_loc" id="sup_loc" value="<?php echo $fetchs->shipping_address; ?>">

                        </td>

                        

                      </tr>



                      <tr>

                        <th>Project GST No</th>

                        <td colspan="5" id="gst">

            

                        </td>

                      </tr>



                      <tr>

                        <th>Project Contact</th>

                        <td colspan="1"><?php echo $fetchs->fullname; ?></td>

                        <th>Phone No</th>

                        <td colspan="1"><?php echo $fetchs->req_phone; ?></td>

                        <th>Email</th>

                        <td colspan="1"><?php echo $fetchs->uemail; ?></td>

                      </tr>



                      <tr>

                        <?php

                          $newfetch = mysqli_query($con,"SELECT x.*, y.pname,a.spname,c.sname,c.id as sti, d.fullname,d.uemail FROM `prj_requisition` x, `prj_project` y, `prj_order` z, `prj_subproject` a, `prj_order_details` b, `prj_state` c, `mstr_emp` d WHERE x.id = $reqid AND x.`project_name` = z.`id` AND z.`project_name` = y.`id` AND z.`unique_id` = b.`unique_id` AND b.`sp_name` = a.`id` AND b.`sid` = c.`id` AND x.`placed_by` = d.`id` "); 

                          $newf = mysqli_fetch_object($newfetch);

                        ?>

                        <th>Placed By</th>

                        <td colspan="1"><?php echo $newf->fullname; ?></td>

                        <th>Checked By</th>

                        <td colspan="1">Paresh Samantray</td>



                        <?php

                          $newfetcha = mysqli_query($con,"SELECT x.*, y.pname,a.spname,c.sname,c.id as sti, d.fullname,d.uemail,e.`approval_date` FROM `prj_requisition` x, `prj_project` y, `prj_order` z, `prj_subproject` a, `prj_order_details` b, `prj_state` c, `mstr_emp` d, `prj_req_approval` e WHERE x.id = $reqid AND x.`project_name` = z.`id` AND z.`project_name` = y.`id` AND z.`unique_id` = b.`unique_id` AND b.`sp_name` = a.`id` AND b.`sid` = c.`id` AND e.`approved_by` = d.`id` AND x.`unique_id` = e.`unique_id` "); 

                          $newfa = mysqli_fetch_object($newfetcha);

                        ?>

                        <th>Approved By</th>

                        <td colspan="1"><?php echo $newfa->fullname; ?></td>

                      </tr>



                      <tr>

                        <th>Date</th>

                        <td>

                          <?php 

                            $dt=new DateTime($fetchs->created_on);

                            echo $dt->format('Y-m-d');

                          ?>

                        </td>

                        <th>Date</th>

                        <td colspan="1"><?php echo $dt->format('Y-m-d'); ?></td>

                        <th>Date</th>

                        <td colspan="1"><?php $dt_nw = new DateTime($newfa->approval_date); echo $dt_nw->format('Y-m-d'); ?></td>

                      </tr>



                      <tr>

                        

                        <td colspan="6">

                          

                        </td>

                        

                      </tr>



                      <tr>

                        <th>Sl. No</th>

                        <th>

                          <input type="checkbox" class="form-check-input" id="choose_all_mat" name="choose_all_mat">

                          Materials

                        </th>

                        <th>Specification</th>

                        <th>Quantity</th>

                        <th>UOM</th>

                        <th>Remarks</th>

                      </tr>



                      <?php 

                        $rid = $_GET['id'];

                        $sql_fetchm = mysqli_query($con,"SELECT x.*,y.*,y.id as mat_id,z.sub_bms,b.fullname, c.material_name as mname, SUM(y.final_qty) as fnl FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_sub_bms` z, `mstr_emp` b, `prj_material` c, `prj_req_approval` d WHERE x.id= $rid AND x.unique_id = y.unique_id AND x.reqno=y.reqno AND x.unique_id = d.unique_id AND d.approve = '1' AND x.sub_work = z.id AND x.req_person = b.id AND y.material_name = c.id AND x.status='1' GROUP BY(y.material_name)");



                        

                          $j = 1;

                          $n = 0;

                        while($show = mysqli_fetch_object($sql_fetchm)){

                      ?>



                      <tr>

                        <td><?php echo $j; ?></td>

                        <td>

                          <input type="checkbox" class="form-check-input" id="choose_mat" name="choose_mat[]" value="<?php echo $show->mat_id; ?>">

                          <input type="hidden" class="form-control" id="material_id" name="material_id[]" value="<?php echo $show->material_name; ?>"> 

                            

                          <?php echo $show->mname; ?></td>



                        <td><?php echo $show->specs; ?></td>

                        <td><input type="hidden" name="qty[]" id="qty" value="<?php echo $show->final_qty; ?>"><?php echo $show->fnl; ?></td>

                        <td><?php echo $show->uom; ?></td>

                        <td>

                          <textarea name="remark<?php echo $show->mat_id; ?>" id="remark" class="form-control" placeholder="Enter Remarks"></textarea>

                        </td>

                      </tr>



                      <?php $j++; } ?>



                    </table>

                    <?php

                      $i++; 

                    } ?>

        </fieldset>

        
<!-- 
        <fieldset>

          <div class="addSupplier">

            <div class="col-lg-12">

              <div class="col-lg-3">

                <div class="form-group">

                  <label for="supl_mail">Supplier Mail Id</label>

                  <input type="email" name="supl_mail[]" id="supl_mail" class="form-control">

                </div>

              </div>

              <button id="addrem" class="btn btn-primary btn-xs addv" style="margin-top: 25px;">+</button>

            </div>

          </div>

        </fieldset> -->


<!-- 
        <div class="col-lg-12">

          <div class="form-group">

            <input type="submit" name="rfqsbmt" id="rfqsbmt" value="SEND LINK" class="btn btn-success mr-2" style="float:right;">

          </div>

        </div> -->

        

        </form>



        

          </div>

        </div>

							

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

