<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>: : Suryam Group : :</title>

    <!-- Bootstrap Core CSS -->

    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->

    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->

    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Morris Charts CSS -->

    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->

    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

    <!--[if lt IE 9]>

    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

    <![endif]-->


    <!-- jQuery -->

    <script src="../js/jquery.min.js"></script>

    <!-- Bootstrap Core JavaScript -->

    <script src="../js/bootstrap.min.js"></script>


    <link rel="shortcut icon" href="../images/favicon.png" />

    <!--Clock-->

    <script src="../js/clock.js" type="text/javascript"></script>

    <!--//Clock-->

    <!-- Data tables-->

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">

    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

    <!-- Custom CSS -->

    <link href="../css/startmin.css" rel="stylesheet">

    <script>

      $(document).ready(function(){
        startclock ();
        $('#heads').DataTable({
          pagingType: "full_numbers",
          // stateSave: true
        }); 
      });
    </script>
  </head>

  <body>

    <div id="wrapper">

      <!-- Navigation -->

      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php require_once('../header.php'); // include Header Portion ?>
        <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">

        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header"> ADD OPERATOR RATE</h4>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-12 text-right">
            <a href="optrrateaprvllist.php" class="btn btn-xs btn-info"> << Back </a>
          </div>
        </div>

        <!-- /.row -->

        <div class="row">

        <!-- Body Starts Here -->   

          <div class="col-lg-12">
            <div class="panel panel-info">
              <div class="panel-heading">
                <ul class="nav nav-tabs" role="tablist" style="border-bottom:none">
                  <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#home" id="allopnav"> For All Operator</a>
                  </li>

                  <!-- <li class="nav-item">

                    <a class="nav-link" data-toggle="tab" href="#menu1" id="snglopnav"> For Single Operator </a>

                  </li> -->
                </ul>
              </div>

              <div class="panel-body">
                <div class="tab-content well well-sm"> <!-- Tab Content Starts Here --> 

                  <div id="home" class="container-fluid tab-pane active">
                    <div class='well well-sm text-center' id='msgalrt' style='color:#fff;background-color:#37d0c8;font-weight:bold;display:none'></div>

                    <form method="POST" id="frmalloptr">

                      <div class="row">
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="project">Project Name:</label>
                            <select class="form-control" id="selprojname1" required></select>
                          </div>
                        </div>

                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="subprj">Sub Project:</label>
                            <select class="form-control" id="selsubprj1" required onchange="funSubProj(this.value)"></select>
                          </div>
                        </div>

                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="rate">Rate/Month:</label>
                            <input type="text" class="form-control" placeholder="Enter rate per month" id="projrate1" required autocomplete="off" pattern="[0-9]+" />
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="rate">CMC Rate/Month:</label>
                            <input type="text" class="form-control" placeholder="Enter CMC rate" id="rate" readonly />
                          </div>
                        </div>

                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="rate">Other Terms:</label>
                            <input type="text" class="form-control" placeholder="Enter other terms" id="terms1" required autocomplete="off" />
                          </div>

                        </div>

                        <div class="col-sm-4">
                          <div class="form-group">
                            <input type="hidden" name="hidoptrid" id="hidoptrid" readonly />
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-sm-2">
                          <div class="form-group">
                            <button type="submit" class="btn btn-primary" id="alloptrbtn"> Save </button>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>

                  <!-- <div id="menu1" class="container-fluid tab-pane fade">

                    <div class='well well-sm text-center' id='msgalrt1' style='color:#fff;background-color:#37d0c8;font-weight:bold;display:none'></div>

                    <form method="post" id="frmsngloptr">

                      <div class="row">

                        <div class="col-sm-4">

                          <div class="form-group">

                            <label for="project">Project Name:</label>

                            <select class="form-control" id="selprojname2" name="selprojname2" required></select>

                          </div>

                        </div>


                        <div class="col-sm-4">

                          <div class="form-group">

                            <label for="subprj">Sub Project:</label>

                            <select class="form-control" id="selsubprj2" name="selsubprj2" required></select>

                          </div>

                        </div>


                        <div class="col-sm-4">

                          <div class="form-group">

                            <label for="Operator">Operator:</label>

                            <select class="form-control" id="seloperator" name="seloperator" required></select>

                          </div>

                        </div>

                      </div>


                      <div class="row">

                        <div class="col-sm-3">

                          <div class="form-group">

                            <label for="State">State:</label>

                            <input type="text" class="form-control" id="textstate" name="textstate" readonly />

                            <input type="hidden" id="hidstate" name="hidstate" readonly />

                          </div>

                        </div>


                        <div class="col-sm-3">

                          <div class="form-group">

                            <label for="District">District:</label>

                            <input type="text" class="form-control" id="textdist" name="textdist" readonly />

                            <input type="hidden" id="hiddist" name="hiddist" readonly />

                          </div>

                        </div>


                        <div class="col-sm-3">

                          <div class="form-group">

                            <label for="block">Block:</label>

                            <input type="text" class="form-control" id="textblock" name="textblock" readonly />

                            <input type="hidden" id="hidblock" name="hidblock" readonly />

                          </div>

                        </div>


                        <div class="col-sm-3">

                          <div class="form-group">

                            <label for="GP">GP:</label>

                            <input type="text" class="form-control" id="textgp" name="textgp" readonly />

                            <input type="hidden" id="hidgp" name="hidgp" readonly />

                          </div>

                        </div>

                      </div>


                      <div class="row">

                        <div class="col-sm-3">

                          <div class="form-group">

                            <label for="village">Village:</label>

                            <input type="text" class="form-control" id="textvillage" name="textvillage" readonly />

                            <input type="hidden" id="hidvillage" name="hidvillage" readonly />

                          </div>

                        </div>


                        <div class="col-sm-3">

                          <div class="form-group">

                            <label for="Habitat">Habitat:</label> 

                            <input type="text" class="form-control" id="texthabitat" name="texthabitat" readonly />

                            <input type="hidden" id="hidhabitat" name="hidhabitat" readonly />

                          </div>

                        </div>


                        <div class="col-sm-3">

                          <div class="form-group">

                            <label for="rtmonth">Rate/Month:</label> 

                            <input type="text" class="form-control" placeholder="Enter rate per month" id="projrate2" name="projrate2" required autocomplete="off" pattern="[0-9]+" />

                          </div>

                        </div>

                        
                        <div class="col-sm-3">

                          <div class="form-group">

                            <label for="rtmonth">Previously Assigned Rate/Month:</label> 

                            <input type="text" class="form-control" name="txtassignedrate" id="txtassignedrate" readonly />

                            <input type="hidden" name="hidratefor" id="hidratefor" readonly />

                          </div>

                        </div>

                      </div>


                      <div class="row">

                        <div class="col-sm-2">

                          <div class="form-group">

                           <input type='submit' class='btn btn-primary' id='sngloptrbtn' value='Save' />

                          </div>

                        </div>

                      </div>

                    </form>

                  </div> -->

                </div> <!-- Tab Content Ends Here -->

              </div>

              <!-- /.panel-body -->

            </div>

            <!-- /.panel -->

          </div>              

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

  <script language="javascript">
    $(document).ready(function(){
      $('#allopnav').click(function(){
        $("#frmalloptr").trigger("reset");
      });

      $('#snglopnav').click(function(){
        $("#frmsngloptr").trigger("reset");
      });


      //Fetching Operator Details

      $('#seloperator').on('change', function() {

        //$("#seloperator").empty();

        var operatorid = $("#seloperator").val();
        var optrid = $.trim(operatorid);

        $.ajax({
          url: "operator_payment/ajaxprojdetails.php",
          type: "GET",
          data: {optr_id:optrid},

          success: function(response){

            var obj = JSON.parse(response);

            $('#textstate').val(obj.statename);

            $('#hidstate').val(obj.stateid);


            $('#textdist').val(obj.distname);

            $('#hiddist').val(obj.distid);


            $('#textblock').val(obj.blockname);

            $('#hidblock').val(obj.blockid);


            $('#textgp').val(obj.panchayatname);

            $('#hidgp').val(obj.panchayatid);


            $('#textvillage').val(obj.villagename);

            $('#hidvillage').val(obj.villageid);


            $('#texthabitat').val(obj.habitatname);

            $('#hidhabitat').val(obj.habitatid);


            $('#txtassignedrate').val(obj.operatorcost);

            $('#hidratefor').val(obj.optrratefor);


            //if($('#txtassignedrate').val() > 0 && $('#hidratefor').val()!='sngl_optr'){

            if($('#txtassignedrate').val() > 0){

              $("#sngloptrbtn").val('Update');

            }else{

              $("#sngloptrbtn").val('Save');

            }

          }

        });

      });

      //Saving Operator rate for all operator

      $("#frmalloptr").submit(function(e){

        e.preventDefault();

        $.ajax({
          type: "POST",
          url: "operator_payment/ajaxprojdetails.php",
          data: {prjid:$("#selprojname1").val(), subprjid:$("#selsubprj1").val(), prjrate:$("#projrate1").val(), prjterm:$("#terms1").val(), hidopid:$("#hidoptrid").val()},

          success: function(resp){

            //console.log(resp);

            if(resp==1){
              $("#msgalrt").text('Data saved successfully');
            }

            else if(resp==2){
              $("#msgalrt").text('Rate is already assigned for this Operator for this Project and Subproject');
            }

            else{
              $("#msgalrt").text('Data not saved or may be available.');
            }

            $("#frmalloptr").trigger("reset");

            $('#msgalrt').fadeIn('fast').delay(2500).fadeOut('slow');
          }
        });
      });


      //Saving Operator Rate for Individual Operator

      $("#frmsngloptr").submit(function (e){
        e.preventDefault();

        $.ajax({
          type: "POST",
          url: "operator_payment/ajaxsavesngloptr.php",
          data: $('#frmsngloptr').serialize(),
          success: function(resp)
          {
            if(resp==1){
              $("#msgalrt1").text('Data saved successfully');
            }

            else if(resp==2){
              $("#msgalrt1").text('Operator is already assigned.');
            }

            else if(resp==3){
              $("#msgalrt1").text('Operator rate is already approved. Not Possible to modify.');
            }

            else{
              $("#msgalrt1").text('Data not saved. Try again !');
            }

            $("#frmsngloptr").trigger("reset");
            $('#msgalrt1').fadeIn('fast').delay(2500).fadeOut('slow');
          }
        });
      });


      //Fetch All Operator names according to Project and Sub-project name

      $('#selsubprj2').on('change', function(){

        var prjid = $("#selprojname2").val();

        var subprjid = $("#selsubprj2").val();

        $("#seloperator").empty();

        $.ajax({

          url: "operator_payment/ajaxprojdetails.php",

          type: "POST",

          data: {projectid:prjid, subprojectid:subprjid},

          success: function(response){

            $("#seloperator").html(response);

          }

        });

      });


      var pid = "fetchpid";

      $.ajax({

        url: "operator_payment/ajaxprojdetails.php",

        type: "GET",

        data: {p_id:pid},

        success: function(data){

          $("#selprojname1").html(data);

          $("#selprojname2").html(data);

        }

      });


      $('#selprojname1').on('change', function() {

        var optVal1 = $("#selprojname1 option:selected").val();

        var opt1 = 1;

        getSubProj(optVal1,opt1);

      });


      $('#selprojname2').on('change', function() {

        var optVal2 = $("#selprojname2 option:selected").val();

        var opt2 = 2;

        getSubProj(optVal2,opt2);


        $("#selsubprj2").empty();

        $("#seloperator").empty();

      });

    });


    function getSubProj(prj_id,opt){

      $.ajax({

        url: "operator_payment/ajaxprojdetails.php",

        type: "GET",

        data: {proj_id:prj_id},

        success: function(data){

          if(opt==1){

            $("#selsubprj1").html(data);

          }

          if(opt==2){

            $("#selsubprj2").html(data);

          }

        }

      });

    }


    function funSubProj(subpid){

      var pjid1 = $("#selprojname1 option:selected").val();

      var spjid1 = subpid;

      $.ajax({

        url: "operator_payment/ajaxprojdetails.php",

        type: "POST",

        data: {pj_id:pjid1,sp_id:spjid1},

        success: function(resp){

          if(resp==0){

            $('#hidoptrid').val('');

            $("#msgalrt").text('No Operator is assigned with this Project and Sub-project. Try another !');

            $('#msgalrt').fadeIn('fast').delay(2500).fadeOut('slow');

            $('#selsubprj1').prop('selectedIndex',0);

          }else{

            $('#hidoptrid').val(resp);

          }

        }

      });

    }

  </script>

</html>

