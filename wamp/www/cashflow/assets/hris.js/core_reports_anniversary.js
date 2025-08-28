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

	idCompany();
	idMonthName();

	function idCompany(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idCompany", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idCompany').empty();
                $('#idCompany').append(data);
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

	$('#idCompany').change(function(){

		getlistofEmployee();

	});

	function getlistofEmployee(){

		var idCompany 	= $('#idCompany').children(":selected").attr("id");
		var idMonthName = $('#idMonthName').children(":selected").attr("id");

		if(idCompany == 0){

			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#dataloading').modal('show');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_anniversary.php',
		        data:{ 	master_key:"getlistofEmployee", idCompany:idCompany, idMonthName:idMonthName },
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

		var idCompany 	= $('#idCompany').children(":selected").attr("id");
		var idMonthName = $('#idMonthName').children(":selected").attr("id");

		if(idCompany == 0){

			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_anniversary.php',
		        data:{ 	master_key:"printAnniversary", idCompany:idCompany, idMonthName:idMonthName },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	window.open( "../reports/printemploymentAnniversary.php", "_blank");
		        }
		    });

		}

		// var idMonthName 		= $('#idMonthName').val();
	    // var listofEmployeeAction 	= $(this).attr('id');
	    // var listofEmployee 		= listofEmployeeAction.split("*+*+*");
	    // var branchKey 			= listofEmployee[0];
	    // var branchID 			= listofEmployee[1];
	    // var branchname 			= listofEmployee[2];

	    // if(branchKey === "generate"){

	    // 	$.ajax({
		//         type: 	'POST',
		//         url: 	'../assets/hris.php/core_reports_anniversary.php',
		//         data:{ 	master_key:"generateAttlog", idMonthName:idMonthName, branchID:branchID },
		//         success: function(data) {
		//         	// window.open( "https://www.geeksforgeeks.org", "_self");
		//         	window.open( "../reports/printtimekeepingMultiple.php", "_blank");
		//         }
		//     });

	    // }

	});



});