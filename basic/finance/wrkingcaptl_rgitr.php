<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Registered  Working Capital : Suryam Group</title>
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
      <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <!-- // -->
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>

    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>
    <script>
      $(document).ready(function() {
        $('#allLoans').DataTable({
          dom: 'lBfrtip',
          //scrollX: true,
          buttons: [
            {extend: 'copy'},
            {extend: 'csv'},
            {extend: 'excel'},
            {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
            {extend: 'print',
              customize: function(win) {
                $(win.document.body).addClass('white-bg');
                $(win.document.body).css('font-size', '10px');
                $(win.document.body).find('table')
                    .addClass('compact')
                    .css('font-size', 'inherit');
                }
            }
          ]
        });
      });
    </script>
    <script>
      function GetDataFromDB(tab_type)
      {
        alert(tab_type);
        $.post('wrk_ajaxapi/get_wrkcap_tabdata.php',
        {
            tab_type: tab_type
        },
        function(data){
          //var response = JSON.parse(data);
          //$.each(response, function(key,value) {
          //   alert(value.aplicbl_date);
          // });wrkingcaptl_rgitr.php
            //alert(data);
            $('#all').html(data);
        });
      }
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
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header">Registered Working Capital </h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <div class="row" id="errdiv"> 
            <div class="col-lg-12">
              <div class="alert alert-danger text-center">
                  <strong> Alert ! </strong> Please Select Organization.
              </div>
            </div>
          </div>
          <div class="row" id="msgDiv"> 
            <div class="col-lg-12">
              <div class="alert alert-info text-center">
                  <strong> Info ! </strong> This facility will come soon.
              </div>
            </div>
          </div>
          <div class="row"> 
            <div class="col-lg-12">
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="slctorg">Oraganisation:</label>
                  <select name="slctorg" id="slctorg" class="form-control">
                    <option value="">--Select--</option>
                    <?php
                    $getorg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                    while($ftchorg = mysqli_fetch_object($getorg))
                    {
                    ?>
                    <option value="<?php echo $ftchorg->id; ?>"><?php echo $ftchorg->organisation; ?></option>
                    <?php
                    }
                    ?>                               
                  </select>
                </div>
              </div>
              <div class="col-lg-4">
                <label>Loan Status:</label> <br/>
                <button class="btn btn-xs btn-success stsbtn" id="livedata" onClick="fetchData('active_data')"> Active </button>
                <button class="btn btn-xs btn-danger stsbtn" id="closedata" onClick="fetchData('expire_data')"> Close </button>
              </div>
            </div>
          </div>
          <!-- /.row -->
          <div class="row">
            <!-- Body Starts Here -->
            <div class="col-lg-12" id="showdlsDataDiv">
              <div class="panel panel-default">
                
                <!-- Approvals -->
                <?php if(isset($msge)) { echo "<b><p style=color:#05b832;>".$msge."</p></b>"; } ?>
                  <div class="panel tabbed-panel panel-success">
                    
                    <div class="panel-body">
                      <div class="tab-content">
                        <div class="tab-pane fade in active" id="all">
                        <!------------------- Initial Assignment Table ------------------->
                          <div class="table-responsive">
                            <table class="table table-striped table-bordered" id="allLoans">
                              <thead>
                                <tr>
                                  <th>SL.NO.</th>
                                  <th>ORGANISATION</th>
                                  <th>LOAN TYPE</th>
                                  <th>INST TYPE</th>
                                  <th>INST NAME</th>
                                  <th>SANCTION ID</th>
                                  <th>LOAN AC NO</th>
                                  <th>LOAN SUB TYPE</th>
                                  <th>SANCTIONED AMT</th>
                                  <th>UTILIZED LIMIT</th>
                                  <th>RATE OF INT</th>
                                  <th>CREATED BY</th>
                                  <th>LOAN STATUS</th>
                                  <th>DETAILS</th>
                                </tr>
                              </thead>
                              <tbody id="tbodydata">
                              </tbody>
                            </table>
                          </div>
                          <!------------------- Initial Assignment End ------------------->
                        </div>
                      </div>
                    </div>
                    <!-- /.panel-body -->
                  </div>
                 
              </div>
              <!-- /.panel -->
            </div>
            <!-- //Body Ends Here -->
          </div>
        </div>
        <!--/row-->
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
<script>
  $(document).ready(function(){
    $('#errdiv,#msgDiv').hide();
    $('#showdlsDataDiv').hide();

    $('.stsbtn').click(function(){
      var sts = $('#slctorg').val();
      if(sts==''){
          $('#errdiv').show();
          $("#slctorg").focus();
          $('#showdlsDataDiv').hide();
      }else{
          $('#errdiv').hide();
      }
    });
    /////////////////////////////////////////
    $('#livedata').click(function(){
      var org = $('#slctorg').val();
      if(org!=''){
          $('#msgDiv').hide();
          $('#showdlsDataDiv').show();
          //$('#add_loan_action').show();
      }
    });
     $('#closedata').click(function(){
      var org = $('#slctorg').val();
      if(org!=''){
          $('#msgDiv').hide();
          $('#showdlsDataDiv').show();
          //$('#add_loan_action').hide();
      }
    });

  });


  function fetchData(type_data)
  {
    // alert(type_data);return false;
    //alert(type_data);
    var org = $('#slctorg').val();
    if(org!='')
    {
        $.ajax({
            url:'wrk_ajaxapi/get_wrkcaptl_rgidtls.php',
            data:{orgid:org, typedata:type_data},
            type:'GET',
            success:function(response){
                $('#tbodydata').html(response);
            }
        });
    }
    // else{
    //     $('#errdiv').show();
    //     $("#slctorg").focus();
    //     $('#tbodydata').empty();
    // }
  }
</script>

