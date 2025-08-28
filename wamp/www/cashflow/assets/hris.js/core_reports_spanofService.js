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
	// idCompany();
	// idMonthName();

	idSpanYear();

	function idSpanYear(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idSpanYear", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idSpanYear').empty();
                $('#idSpanYear').append(data);
	        }
	    });

	}

	$('#idSpanYear').change(function(){

		idSpanYearStartEnd();

	});


	function idSpanYearStartEnd(){

		var idSpanYear = $('#idSpanYear').val();

		if(idSpanYear === "Select Year"){

			$('#idSpanYearStart').empty();
            $('#idSpanYearStart').append("<option value='Select Year'>Select Years of Service</option>");
            $('#idSpanYearEnd').empty();
            $('#idSpanYearEnd').append("<option value='Select Year'>Select Years of Service</option>");

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_spanofService.php',
		        data:{ 	master_key:"idSpanYearStartEnd", idSpanYear:idSpanYear },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	$('#idSpanYearStart').empty();
	                $('#idSpanYearStart').append(data);
	                $('#idSpanYearEnd').empty();
	                $('#idSpanYearEnd').append(data);
		        }
		    });

		}
			

	}


	// idYearsService();

	// function idYearsService(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_masterfileQuery.php',
	//         data:{ 	master_key:"idYearsService", },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#idYearsServiceStart').empty();
    //             $('#idYearsServiceStart').append(data);
	//         }
	//     });

	// }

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
		        url: 	'../assets/hris.php/core_reports_spanofService.php',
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

	

	$('#listofEmployee').on('click','a',function(){

		var idMonthName 		= $('#idMonthName').val();
	    var listofEmployeeAction 	= $(this).attr('id');
	    var listofEmployee 		= listofEmployeeAction.split("*+*+*");
	    var branchKey 			= listofEmployee[0];
	    var branchID 			= listofEmployee[1];
	    var branchname 			= listofEmployee[2];

	    if(branchKey === "generate"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_spanofService.php',
		        data:{ 	master_key:"generateAttlog", idMonthName:idMonthName, branchID:branchID },
		        success: function(data) {
		        	// window.open( "https://www.geeksforgeeks.org", "_self");
		        	window.open( "../reports/printtimekeepingMultiple.php", "_blank");
		        }
		    });

	    }

	});



});