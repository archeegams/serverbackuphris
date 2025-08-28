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
	// listofmasterfilecompany();
	// idMonthName();

	// var pdTempStart 			= new Date($('#ta_periodStart').val());
	// var getmonthStart 		= pdTempStart.getMonth() + 1;
	// var ta_periodStart 		= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

   	var datetodayformat = $('#datetodayformat').html();
   	$('#ta_periodStart').val(datetodayformat);
	listofmasterfilecompany();
	idSpanYearStart();
	idSpanYearEnd();

	function listofmasterfilecompany() {
   	
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfilecompany", },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#listofmasterfilecompany').empty();
				$('#listofmasterfilecompany').append(data);
				$('#listofmasterfilecompanyBase').empty();
				$('#listofmasterfilecompanyBase').append(data);
				
			}

		});

   	}

	function idSpanYearStart(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_reports_spanofService.php',
	        data:{ 	master_key:"idSpanYearStart", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idSpanYearStart').empty();
                $('#idSpanYearStart').append(data);
                $('#idSpanYearStartBase').empty();
                $('#idSpanYearStartBase').append(data);
                $('#idSpanYearEnd').empty();
                $('#idSpanYearEnd').append(data);
	        }
	    });
			

	}

	function idSpanYearEnd(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_reports_spanofService.php',
	        data:{ 	master_key:"idSpanYearEnd", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
                $('#idSpanYearEndBase').empty();
                $('#idSpanYearEndBase').append(data);
	        }
	    });
			

	}

	$('#ta_periodStart').change(function(){

		var pdTempStart 	= new Date($('#ta_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var ta_periodStart 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_reports_spanofService.php',
	        data:{ 	master_key:"ta_periodStart", ta_periodStart:ta_periodStart },
	        success: function(data) {
	        	// alert(data);
	        	var dateSplit = data.split("*+*+*");
	        	$('#idSpanYearStartBase').empty();
                $('#idSpanYearStartBase').append(dateSplit[0]);
                $('#idSpanYearEndBase').empty();
                $('#idSpanYearEndBase').append(dateSplit[1]);
	        }
	    });

	});

	$('#printYearEndPrint').on('click',function(){

		var idSpanYearStart = $('#idSpanYearStart').val();
		var idSpanYearEnd 	= $('#idSpanYearEnd').val();
		var listofmasterfilecompany 		= $('#listofmasterfilecompany').children(":selected").attr("id");

		if(idSpanYearStart === "" || idSpanYearEnd === ""){

			$('#idErrorMessage').html('Data-Relation : Please complete the Details');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_spanofService.php',
		        data:{ 	master_key:"printYearEndPrint", idSpanYearStart:idSpanYearStart, idSpanYearEnd:idSpanYearEnd, listofmasterfilecompany:listofmasterfilecompany },
		        success: function(data) {
		        	// alert(data);
		        	// window.open( "https://www.geeksforgeeks.org", "_self");
		        	window.open( "../reports/printemploymentSpanofService.php", "_blank");
		        }
		    });
		}
	    	

	});


	$('#printYearEndPrintBase').on('click',function(){

		var idSpanYearStart = $('#idSpanYearStartBase').val();
		var idSpanYearEnd 	= $('#idSpanYearEndBase').val();
		var listofmasterfilecompany 		= $('#listofmasterfilecompanyBase').children(":selected").attr("id");
		var pdTempStart 	= new Date($('#ta_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var ta_periodStart 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		if(idSpanYearStart === "" || idSpanYearEnd === ""){

			$('#idErrorMessage').html('Data-Relation : Please complete the Details');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_spanofService.php',
		        data:{ 	master_key:"printYearEndPrintBase", idSpanYearStart:idSpanYearStart, idSpanYearEnd:idSpanYearEnd, 
		        		listofmasterfilecompany:listofmasterfilecompany, ta_periodStart:ta_periodStart },
		        success: function(data) {
		        	// alert(data);
		        	// window.open( "https://www.geeksforgeeks.org", "_self");
		        	window.open( "../reports/printemploymentSpanofServiceBaseDate.php", "_blank");
		        }
		    });
		}
	    	

	});

	$('#excelYearEndPrintBase').on('click',function(){

		var idSpanYearStart = $('#idSpanYearStartBase').val();
		var idSpanYearEnd 	= $('#idSpanYearEndBase').val();
		var listofmasterfilecompany 		= $('#listofmasterfilecompanyBase').children(":selected").attr("id");
		var pdTempStart 	= new Date($('#ta_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var ta_periodStart 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		if(idSpanYearStart === "" || idSpanYearEnd === ""){

			$('#idErrorMessage').html('Data-Relation : Please complete the Details');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_spanofService.php',
		        data:{ 	master_key:"printYearEndPrintBase", idSpanYearStart:idSpanYearStart, idSpanYearEnd:idSpanYearEnd, 
		        		listofmasterfilecompany:listofmasterfilecompany, ta_periodStart:ta_periodStart },
		        success: function(data) {
		        	// alert(data);
		        	// window.open( "https://www.geeksforgeeks.org", "_self");
		        	window.open( "../reports/printemploymentSpanofServiceBaseDateExcel.php", "_blank");
		        }
		    });
		}
	    	

	});













	// function idSpanYear(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_masterfileQuery.php',
	//         data:{ 	master_key:"idSpanYear", },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#idSpanYear').empty();
    //             $('#idSpanYear').append(data);
	//         }
	//     });

	// }

	// $('#idSpanYear').change(function(){

	// 	idSpanYearStartEnd();

	// });


	// function idSpanYearStartEnd(){

	// 	var idSpanYear = $('#idSpanYear').val();

	// 	if(idSpanYear === "Select Year"){

	// 		$('#idSpanYearStart').empty();
    //         $('#idSpanYearStart').append("<option value='Select Year'>Select Years of Service</option>");
    //         $('#idSpanYearEnd').empty();
    //         $('#idSpanYearEnd').append("<option value='Select Year'>Select Years of Service</option>");

	// 	}else{

	// 		$.ajax({
	// 	        type: 	'POST',
	// 	        url: 	'../assets/hris.php/core_reports_spanofService.php',
	// 	        data:{ 	master_key:"idSpanYearStartEnd", idSpanYear:idSpanYear },
	// 	        success: function(data) {
	// 	        	// alert(data);
	// 	        	// console.log(data);
	// 	        	$('#idSpanYearStart').empty();
	//                 $('#idSpanYearStart').append(data);
	//                 $('#idSpanYearEnd').empty();
	//                 $('#idSpanYearEnd').append(data);
	//                 $('#idSpanYearStartBase').empty();
	//                 $('#idSpanYearStartBase').append(data);
	//                 $('#idSpanYearEndBase').empty();
	//                 $('#idSpanYearEndBase').append(data);
	// 	        }
	// 	    });

	// 	}
			

	// }

	
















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

	// function listofmasterfilecompany(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_masterfileQuery.php',
	//         data:{ 	master_key:"listofmasterfilecompany", },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#listofmasterfilecompany').empty();
    //             $('#listofmasterfilecompany').append(data);
	//         }
	//     });

	// }

	// function idMonthName(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_masterfileQuery.php',
	//         data:{ 	master_key:"idMonthName", },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#idMonthName').empty();
    //             $('#idMonthName').append(data);
	//         }
	//     });

	// }


	
	// $('#listofmasterfilecompany').change(function(){

	// 	getlistofEmployee();

	// });

	// function getlistofEmployee(){

	// 	var listofmasterfilecompany 	= $('#listofmasterfilecompany').children(":selected").attr("id");
	// 	var idMonthName = $('#idMonthName').children(":selected").attr("id");

	// 	if(listofmasterfilecompany == 0){

	// 		$('#idErrorModal').modal('show');
	// 		ErrorTimer = 0;

	// 	}else{

	// 		$('#dataloading').modal('show');
	// 		$.ajax({
	// 	        type: 	'POST',
	// 	        url: 	'../assets/hris.php/core_reports_spanofService.php',
	// 	        data:{ 	master_key:"getlistofEmployee", listofmasterfilecompany:listofmasterfilecompany, idMonthName:idMonthName },
	// 	        success: function(data) {
	// 	        	// alert(data);
	// 	        	// console.log(data);
	// 	        	$('#listofEmployee').empty();
	//             	$('#listofEmployee').append(data);
	//             	ErrorTimer = 0;
	//             	$('[data-bs-toggle="tooltip"]').tooltip("hide");
	// 	        }
	// 	    });

	// 	}

	// }

	

	// $('#listofEmployee').on('click','a',function(){

	// 	var idMonthName 		= $('#idMonthName').val();
	//     var listofEmployeeAction 	= $(this).attr('id');
	//     var listofEmployee 		= listofEmployeeAction.split("*+*+*");
	//     var branchKey 			= listofEmployee[0];
	//     var branchID 			= listofEmployee[1];
	//     var branchname 			= listofEmployee[2];

	//     if(branchKey === "generate"){

	//     	$.ajax({
	// 	        type: 	'POST',
	// 	        url: 	'../assets/hris.php/core_reports_spanofService.php',
	// 	        data:{ 	master_key:"generateAttlog", idMonthName:idMonthName, branchID:branchID },
	// 	        success: function(data) {
	// 	        	// window.open( "https://www.geeksforgeeks.org", "_self");
	// 	        	window.open( "../reports/printtimekeepingMultiple.php", "_blank");
	// 	        }
	// 	    });

	//     }

	// });



});