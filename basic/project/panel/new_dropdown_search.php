<html>
	<head>
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/../css/bootstrap.min.css">
	    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.../js/0.12.6/../js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.../js/0.12.6/../css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<script>
	$(document).ready(function () {
      $('select').selectize({
          sortField: 'text'
      });
  });
</script>
	</head>

	<body>
		<div class="container">
			<div class="col-lg-12">
				<form action="" method="GET">
					<select name="search">
					<option value="">Select</option>
				    <option value="4444">4444</option>
				    <option value="Fedex">Fedex</option>
				    <option value="Elite">Elite</option>
				    <option value="Interp">Interp</option>
				    <option value="Test">Test</option>
				</select>
				<input type="submit">
				</form>
			</div>
		</div>
	</body>
</html>