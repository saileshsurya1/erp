<html>
	<head>
		<script>
			function add(){

			        var tt = document.getElementById('start_date').value;
			        var	dayst = parseInt(document.getElementById("days").value);

				    //var date = new Date(tt);
				    var newdate = new Date(tt);

				    newdate.setDate(newdate.getDate() + dayst);
				    
				    var dd = newdate.getDate();
				    var mm = newdate.getMonth() + 1;
				    var y = newdate.getFullYear();

				    var someFormattedDate = mm + '/' + dd + '/' + y;
				    document.getElementById('end_date').value = someFormattedDate;
			}
		</script>
	</head>

	<body>
		<input type="date" id="start_date" placeholder="Start Date"/>
		<input type="number" id="days" placeholder="Days"/>
		 <input type="button" value="Fill Follow Date" />
		<input type="text" id="end_date" placeholder="End Date" readonly/ onclick="add()">
	</body>
</html>





