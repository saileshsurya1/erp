<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Collection Report : Suryam Group</title>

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

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->

    <link rel="shortcut icon" href="../images/favicon.png" />

    <!-- Calendar Date Picker-->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

    <!-- //Calendar -->
    <!-- Used For Auto Typing Search -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
    <!-- // Used For Auto Typing Search-->    

    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
        startclock ();

        $('#organisation,#bill_type,#client_name').selectize({
          sortField: 'text'
        });
      })
    </script>

    <script>
      $(function () {
        $('.datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
            //$('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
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
        <!-- /.row -->
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header" style="text-align: center;">COLLECTION REPORT</h4>
          </div>
          <div class="col-lg-6">
            <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page.</span>
          </div>
          <div class="col-lg-6" style="display: flex;align-items: center;">
            <div class="col-lg-4">
              <div class="form-group">
                <label for="amount">From Date</label>
                <div class='input-group datetimepicker1' id='datepicker1'> 
                  <input type="text" name="frmdate" id="fromdate" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date">  
                  <span class="input-group-addon">                          
                    <span class="glyphicon glyphicon-calendar"></span>                        
                  </span>               
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label for="amount">To Date</label>
                <div class='input-group datetimepicker1' id='datepicker2'> 
                  <input type="text" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off"  placeholder="From Date">  
                  <span class="input-group-addon">                          
                    <span class="glyphicon glyphicon-calendar"></span>                        
                  </span>               
                </div>
              </div>
            </div>
            <div class="col-lg-2" >    
                <button name="submitd" id="date_checker" type="button" class="btn btn-primary" onclick="return getCollectionValue()">Search</button>
            </div> 

            <div class="col-lg-2" > 
                <button onClick='location.href="new_collection_report.php"' class="btn btn-primary">Refresh</button> 
            </div> 
          </div>
        </div>

        <div class="row">
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading">
                <div class="row">

                  <div class="col-lg-2">
                    <select class="form-control" name="organisation" id="organisation" onchange="getprojectname(this.value);">
                      <option value="">Select Oragnisation</option>
                      <?php
                      $sql_org = mysqli_query($con,"SELECT id,organisation FROM prj_organisation");
                      while($fetch_org = mysqli_fetch_object($sql_org))
                      { 
                      ?>
                        <option value="<?php echo $fetch_org->id;?>"><?php echo $fetch_org->organisation;?></option>
                      <?php 
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-lg-2" id="projectdiv" style="">
                    <select id="project" class="form-control" onchange="getSubproject(this.value);">
                      <option value="">No Project</option>
                    </select>
                  </div>
                  <div class="col-lg-2" id="subprojectdiv" style="">
                    <select id="subproject" class="form-control" onchange="return getCollectionValue();">
                      <option value="">No Sub Project</option>
                    </select>
                  </div>
                  <div class="col-lg-2" id="billtype">
                    <select name="bill_type" id="bill_type" class="form-control" onchange="return getCollectionValue();">
                      <option value="">SELECT Bill Type</option>
                      <option value="1">Work</option>
                      <option value="2">Supply</option>
                      <option value="3">Trial run</option>
                      <option value="4">CMC</option>
                    </select>
                  </div>
                  <div class="col-lg-2" >
                    <select name="client_name" id="client_name" class="form-control" onchange="return getCollectionValue();">
                      <option value="">SELECT PARTY NAME</option>
                      <?php
                      $sql_partyname = mysqli_query($con,"SELECT * from fin_customers WHERE group_subtype = '12' AND cust_status = '1' AND status= '1' ORDER BY companynm ASC");
                      while($fetch_partyname = mysqli_fetch_object($sql_partyname))
                      { 
                      ?>
                        <option value="<?php echo $fetch_partyname->companynm;?>"><?php echo $fetch_partyname->companynm;?></option>
                      <?php 
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-lg-1" align="right">
                    <form action="Excel_Collection_Report.php" method="post">
                      <input type="hidden" name="excel_fromdate">
                      <input type="hidden" name="excel_todate">
                      <input type="hidden" name="organisation_id">
                      <input type="hidden" name="excel_project">
                      <input type="hidden" name="excel_subproject">
                      <input type="hidden" name="excel_billtype">
                      <input type="hidden" name="excel_clientname">
                      <button type="submit" name="collection_excel" class="btn btn-warning"  style="font-weight:600;">Excel</button>
                    </form>
                    <!-- <a href="javascript:void(0);" class="btn btn-primary" style="font-weight:600" onclick="downloadExcel('excel')">Excel</a> -->
                  </div>

                </div>
              </div>
            </div>
            <div class="panel-body">
              <div class="table-responsive">
                <table class="table table-striped" >
                  <thead style="background: #5cb85c40;"> 
                    <tr> 
                      <th>S/N.</th>
                      <th>DATE</th>
                      <th>BILL NO</th>
                      <th>INSTRUMENT DATE</th>
                      <th>BILL TYPE</th>
                      <th>PARTY NAME</th>
                      <th>ORGANIZATION</th>  
                      <th>PROJECT</th>
                      <th>SUB PROJECT</th>
                      <th style="text-align: right;">TOTAL BILL VALUE</th> 
                      <th style="text-align: right;">COLLECTION AMOUNT</th> 
                      <th style="text-align: right;">CASH RECEIVED</th>
                      <th style="text-align: right;">SECURITY DEPOSIT</th>
                      <th style="text-align: right;">EOT</th>
                      <th style="text-align: right;">WITH HELD</th>
                      <th style="text-align: right;">INCOME TAX TDS</th>
                      <th style="text-align: right;">WORK CONTRACT TAX (WCT)</th>
                      <th style="text-align: right;">GST TDS</th>
                      <th style="text-align: right;">LABOUR CESS</th>
                      <th style="text-align: right;">ROYALTY</th>
                      <th style="text-align: right;">PENALTY</th>
                      <th style="text-align: right;">OTHER CHARGES</th>
                      <th>ACTION</th> 
                    </tr> 
                  </thead> 
                  <tbody id="collection_data">

                  </tbody>
                </table>

                <div class="modal fade" id="m1" role="dialog" style="display: none;">
                  <div class="modal-dialog modal-lg verybigmodal">
                  
                    <!-- Modal content-->
                    <div class="modal-content">
                      <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">×</button>
                        <h4 class="modal-title">Collectable & Non Collectable Deduction</h4>
                      </div>
                      <div class="modal-body">
                        <table class="table table-striped">
                          <thead>
                            <tr>
                              <th>S/N</th>
                              <th>COLLECTION DATE</th>
                              <th style="text-align: right;">COLLECTION AMOUNT</th>
                              <th style="text-align: right;">CASH RECEIVED</th>
                              <th style="text-align: right;">SECURITY DEPOSIT</th>
                              <th style="text-align: right;">EOT</th>
                              <th style="text-align: right;">WITH HELD</th>
                              <th style="text-align: right;">INCOME TAX TDS</th>
                              <th style="text-align: right;">WORK CONTRACT TAX (WCT)</th>
                              <th style="text-align: right;">GST TDS</th>
                              <th style="text-align: right;">LABOUR CESS</th>
                              <th style="text-align: right;">ROYALTY</th>
                              <th style="text-align: right;">PENALTY</th>
                              <th style="text-align: right;">OTHER CHARGES</th>
                            </tr>
                          </thead>
                          <tbody id="modal_body">

                          </tbody>
                        </table>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      </div>
                    </div>
                    
                  </div>
                </div>

              </div>
            </div>
          </div>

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

    <script>
      $(document).ready(function(){
        getCollectionValue();
      });

      function getprojectname(org_id)
      {
          // alert(org_id);
        let projecthtml='';

        $.ajax({
          url:"get_project_org.php",
          data:{orgid:org_id},
          dataType: "json",
          type:'POST',
          beforeSend: function() {
            //alert(this.data);return false;
          },
          success:function(data) 
          {
            $.each(data.arr_project_all, function() 
            {
              if(this.nody == "1")
              {
                projecthtml+='<option value="'+this.projectid+'">'+this.projectname+'</option>';
              }

              if(this.nody == "0")
              {
                projecthtml+='<option value="">No Data Found...</option>';
              }

              $('#projectdiv #project').html('<option value="">--Select Project--</option>'+projecthtml); 

              $('#subproject').html('<option value="">No Sub Project</option>');
            });

            getCollectionValue();
          }
        });
      }

      function getSubproject(prj_id)
      {
             // alert(prj_id);
        let subprojecthtml='';
        $.ajax({
            url:"load_sub_project.php",
            data:{prjid:prj_id},
            dataType: "json",
            type:'POST',
            success:function(data) 
            {
              $.each(data.arr_subproj_all, function() 
              {
                if(this.nody == "1")
                {
                  subprojecthtml+='<option value="'+this.subproj_id+'">'+this.subproj_name+'</option>';
                }

                if(this.nody == "0" )
                {
                    subprojecthtml+='<option value="">No Sub Project Found..</option>';
                }

                $('#subprojectdiv #subproject').html('<option value="">--Select Sub Project--</option>'+subprojecthtml);
              });

              getCollectionValue();
            }
        });
      }

      function getCollectionValue()
      {
        var organization=$('#organisation').val(), project=$('#project').val(), subproject=$('#subproject').val(), billtype=$('#bill_type').val(), fromdate=$('#fromdate').val(), todate=$('#todate').val(), client_name=$('#client_name').val(), i=0;
        // alert(organization);

        $.ajax({
            url:"ajax_collection_report.php",
            data:{organ_id:organization, project_id:project, subproject_id:subproject, bill_type:billtype, from_date:fromdate, to_date:todate, client_name:client_name},
            dataType: "html",
            type:'POST',
            beforeSend: function() {
              // alert(this.data); return false;
            },
            success:function(data) 
            {
              $('#collection_data').html(data);

              //for form EXCEL download
              $('input[name="excel_fromdate"]').val(fromdate);
              $('input[name="excel_todate"]').val(todate);
              $('input[name="organisation_id"]').val(organization);
              $('input[name="excel_project"]').val(project);
              $('input[name="excel_subproject"]').val(subproject);
              $('input[name="excel_billtype"]').val(billtype);
              $('input[name="excel_clientname"]').val(client_name);
            }
        });
      }

      $('#date_checker').click(function(e){ 
          e.preventDefault();
          let fromdate=$('#fromdate').val(), todate=$('#todate').val(), error=0;
          if (fromdate=='') 
          {
            error += 1;
            $( "#fromdate" ).css('border','1px solid red');         
          }
          else
          {
            $( "#fromdate" ).css('border','1px solid green'); 
          }

          if (todate=='') 
          {
            error += 1;
            $( "#todate" ).css('border','1px solid red');         
          }
          else
          {
            $( "#todate" ).css('border','1px solid green'); 
          }

          if(error > 0)
          {
            return false; 
          }
      });

    $('#m1').on('show.bs.modal', function (e) {
        var billid= $(e.relatedTarget).data('billid');
        var billtype= $(e.relatedTarget).data('billtype');
        // alert(billtype);
        $.ajax({
            url:"ajax_modal_collection_deduct.php",
            method: "POST",
            data:{bill_id:billid, bill_type:billtype},
            dataType:"html",
            beforeSend: function() {
              // alert(this.data); return false;
            },
            success:function(data)
            {   
              $('#modal_body').html(data);
            }
        })
    });
    </script>

    <style type="text/css">
      table tr th
      {
        font-size: 11px;
      }
      table tr td
      {
        font-size: 10px;
      }
      button
      {
        font-weight: 600 !important;
      }
      .verybigmodal
      {
        width: 90%;
      }
      .verybigmodal table thead
      {
        background-color: #10e9e952;
      }
      .verybigmodal table tbody tr:last-child
      {
        background: #d9534f40;
      }
    </style>

  </body>
</html>
