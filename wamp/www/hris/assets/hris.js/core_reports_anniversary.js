$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#idErrorModal').modal('hide');
	    	$('#dataloading').modal('hide');

	    }
   	}
   	
	// $('#dataloading').modal('show');

	listofmasterfilecompany();
	idMonthName();

	function listofmasterfilecompany(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfilecompany", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#listofmasterfilecompany').empty();
                $('#listofmasterfilecompany').append(data);
	        }
	    });

	}

	function idMonthName(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idMonthName", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idMonthName').empty();
                $('#idMonthName').append(data);
	        }
	    });

	}


	$('#idMonthName').change(function(){

		getlistofEmployee();

	});

	$('#listofmasterfilecompany').change(function(){

		getlistofEmployee();

	});

	function getlistofEmployee(){

		var listofmasterfilecompany 	= $('#listofmasterfilecompany').children(":selected").attr("id");
		var idMonthName = $('#idMonthName').children(":selected").attr("id");

		if(listofmasterfilecompany == 0){

			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#dataloading').modal('show');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_anniversary.php',
		        data:{ 	master_key:"getlistofEmployee", listofmasterfilecompany:listofmasterfilecompany, idMonthName:idMonthName },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	$('#listofEmployee').empty();
	            	$('#listofEmployee').append(data);
	            	ErrorTimer = 0;
	            	$('[data-bs-toggle="tooltip"]').tooltip("hide");
		        }
		    });

		}

	}

	

	$('#printAnniversary').on('click',function(){

		var listofmasterfilecompany 	= $('#listofmasterfilecompany').children(":selected").attr("id");
		var idMonthName = $('#idMonthName').children(":selected").attr("id");

		if(listofmasterfilecompany == 0){

			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_anniversary.php',
		        data:{ 	master_key:"printAnniversary", listofmasterfilecompany:listofmasterfilecompany, idMonthName:idMonthName },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	window.open( "../reports/printemploymentAnniversary.php", "_blank");
		        }
		    });

		}

	});



});