<!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

         <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>

<!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/moment../js/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/../js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/../js/bootstrap-datetimepicker.min.js"></script>
     
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/../css/bootstrap-datetimepicker.min.css">
<!-- DATETIMEPICKER CDNs -->

<script>
   $(function () {
    $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>

<div class="col-lg-3">
				<div class="form-group">
					<label for="delivery">Late Delivery</label>
					<div class='input-group date' id='datetimepicker1'>
						<input type="text" class="form-control" name="delivery[]" id="delivery" required>
						<span class="input-group-addon">
					        <span class="glyphicon glyphicon-calendar"></span>
					    </span>
				    </div>
				</div>
			</div>