<?php include("../config.php"); ?>



<script <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

       <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/../js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/../css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->



        <script>

   $(function () {

    $('#datetimepicker2,#datetimepicker3,#datetimepicker4').datetimepicker({



      format:'YYYY-MM-DD',

    });

  });

</script>

<?php

if(isset($_POST['fin_id'])) { 

  $id = $_POST['fin_id'];

  for($i=0;$i<$id;$i++){

  ?>                      





                                <div class="col-lg-3">  

                                    <div class="form-group">

                                      <label for="cnd_name">Candidate Name</label>

                                    <input type="text" name="cnd_name[]" id="cnd_name" placeholder="Candidate Name" value="" class="form-control datepicker" autocomplete="off" required="">





                                    </div>

                                  </div>

                                  <div class="col-lg-3">  

                                    <div class="form-group">

                                     <label for="fianlise_date">Candidate Finalisation Date</label>

                                     <div class='input-group date' id='datetimepicker2'>

                                    <input type="text" name="fianlise_date[]" id="fianlise_date" placeholder="YYYY-MM-DD" value="" class="form-control datepicker" autocomplete="off" required="">

                                <span class="input-group-addon">

                                    <span class="glyphicon glyphicon-calendar"></span>

                                </span>

                          </div>

                                                    

                                    </div>

                                </div> 

                                  

                         <div class="col-lg-3">  

                                    <div class="form-group">

                                     <label for="offer_date">Date Of offer release</label>

                                     <div class='input-group date' id='datetimepicker3'>

                                    <input type="text" name="offer_date[]" id="offer_date" placeholder="YYYY-MM-DD" value="" class="form-control datepicker" autocomplete="off" required="">

                                <span class="input-group-addon">

                                    <span class="glyphicon glyphicon-calendar"></span>

                                </span>

                          </div>

                                                    

                                    </div>

                                </div>

                                <div class="col-lg-3">  

                                    <div class="form-group">

                                     <label for="appnt_date">Date Of Appointment Letter Release</label>

                                     <div class='input-group date' id='datetimepicker4'>

                                    <input type="text" name="appnt_date[]" id="appnt_date" placeholder="YYYY-MM-DD" value="" class="form-control datepicker" autocomplete="off" required="">

                                <span class="input-group-addon">

                                    <span class="glyphicon glyphicon-calendar"></span>

                                </span>

                          </div>

                                                    

                                    </div>

                                </div>

                                 



                            







                



 <?php } } ?>



