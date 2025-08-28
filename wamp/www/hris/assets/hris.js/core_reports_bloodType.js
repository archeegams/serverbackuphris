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
	idBloodType();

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

	function idBloodType(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idBloodType", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idBloodType').empty();
                $('#idBloodType').append(data);
	        }
	    });

	}


	$('#idBloodType').change(function(){

		getlistofEmployee();

	});

	$('#listofmasterfilecompany').change(function(){

		getlistofEmployee();

	});

	function getlistofEmployee(){

		var listofmasterfilecompany 	= $('#listofmasterfilecompany').children(":selected").attr("id");
		var idBloodType = $('#idBloodType').children(":selected").attr("id");

		if(listofmasterfilecompany == 0){

			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#dataloading').modal('show');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_bloodType.php',
		        data:{ 	master_key:"getlistofEmployee", listofmasterfilecompany:listofmasterfilecompany, idBloodType:idBloodType },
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

	

	$('#listofEmployee').on('click','a',function(){

		var idBloodType 		= $('#idBloodType').val();
	    var listofEmployeeAction 	= $(this).attr('id');
	    var listofEmployee 		= listofEmployeeAction.split("*+*+*");
	    var branchKey 			= listofEmployee[0];
	    var branchID 			= listofEmployee[1];
	    var branchname 			= listofEmployee[2];

	    if(branchKey === "generate"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_bloodType.php',
		        data:{ 	master_key:"generateAttlog", idBloodType:idBloodType, branchID:branchID },
		        success: function(data) {
		        	// window.open( "https://www.geeksforgeeks.org", "_self");
		        	window.open( "../reports/printtimekeepingMultiple.php", "_blank");
		        }
		    });

	    }

	});



});