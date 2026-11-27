

		// Script for multiplication two input fields and show in another field
			$('#per_pc').keyup(function() {
			    var a = $('#qty').val();
			    var b = $(this).val();
			    $('#total_pc').val(a * b);
			});

		//Script for calculate percentage
			$('#gst_percent').keyup(function() {
			    var a = $('#total_pc').val();
			    var b = $(this).val();
			    // var c = $('gst_percent').val();
			    $('#gst_value').val((b*a)/100);
			});

		//Script for calculate total amount
			$('#gst_value').keyup(function() {
			    var a = $('#total_pc').val();
			    var b = $(this).val();
			    // var c = $('gst_percent').val();
			    $('#total_amount').val(parseInt(b)+parseInt(a));
			});

			

		
		