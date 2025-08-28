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
	idYear();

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

	// $('#listofmasterfilecompany').on('change', function(){

	//     idemploymentStatuslist();

	// });

	function idMonthName(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idMonthName", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idMonthStart').empty();
                $('#idMonthStart').append(data);
                $('#idMonthEnd').empty();
                $('#idMonthEnd').append(data);
	        }
	    });

	}

	function idYear(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idYear", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idYear').empty();
                $('#idYear').append(data);
	        }
	    });

	}


   	function idemploymentStatuslist() {

   		var listofmasterfilecompany 		= $('#listofmasterfilecompany').children(":selected").attr("id");
   		var listofmasterfilecompanyName 	= $('#listofmasterfilecompany').val();
   		var idMonthStart 	= $('#idMonthStart').children(":selected").attr("id");
   		var idMonthEnd 		= $('#idMonthEnd').children(":selected").attr("id");
   		var idYear 			= $('#idYear').val();

   		if(listofmasterfilecompany == 0){

   			ErrorTimer = 0;
   			$('#idErrorMessage').html("Data-Relation : Please Select Company!");
			$('#idErrorModal').modal('show');

   		}else{

   			$('#dataloading').modal('show');

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_reports_employmentstatus.php',
				data: 	{ master_key: "idemploymentStatuslist", listofmasterfilecompany:listofmasterfilecompany, idMonthStart:idMonthStart, 
						idMonthEnd:idMonthEnd, idYear:idYear, listofmasterfilecompanyName:listofmasterfilecompanyName},
				success: function(data){
					// alert(data);
					// console.log(data);
					$('#idemploymentStatuslist').empty();
					$('#idemploymentStatuslist').append(data);
					$('[data-bs-toggle="tooltip"]').tooltip("hide");
					ErrorTimer = 0;
				}

			});
   		}

   	}

   	$('#idbtngenerate').on('click', function(){

	    idemploymentStatuslist();

	});

	$('#idemploymentStatuslist').on('click','a',function(){

	    var listofempStatus 	= $(this).attr('id');
	    var memploymentStatus 	= listofempStatus.split("*+*+*");
	    var empstatusKey		= memploymentStatus[0];
	    var empstatusID 		= memploymentStatus[1];
	    var empstatusParticular = memploymentStatus[2];
	    var listofmasterfilecompany 			= memploymentStatus[3];
	    var idYearMonthStart 	= memploymentStatus[4];
	    var idYearMonthEnd 		= memploymentStatus[5];
	    var empstatusTotal 		= memploymentStatus[6];
	    var listofmasterfilecompanyName 		= memploymentStatus[7];
	    var mesIDInactivelist 	= memploymentStatus[8];
	   
	    if(empstatusKey === "printEmpStatus"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_employmentstatus.php',
		        data:{ 	master_key:"printEmpStatus", empstatusKey:empstatusKey, empstatusID:empstatusID, 
		        		empstatusParticular:empstatusParticular, listofmasterfilecompany:listofmasterfilecompany, idYearMonthStart:idYearMonthStart, 
		        		idYearMonthEnd:idYearMonthEnd, empstatusTotal:empstatusTotal, listofmasterfilecompanyName:listofmasterfilecompanyName, 
		        		mesIDInactivelist:mesIDInactivelist },
		        success: function(data) {
		        	// window.open( "https://www.geeksforgeeks.org", "_self");
		        	// window.open( "../reports/printemploymentStatus.php", "_blank");
		        	window.open( "../reports/printlistofEmploymentStatus.php", "_blank");
		        	
		        }
		    });

	    }

	});























	// function idBloodType(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_masterfileQuery.php',
	//         data:{ 	master_key:"idBloodType", },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#idBloodType').empty();
    //             $('#idBloodType').append(data);
	//         }
	//     });

	// }


	// $('#idBloodType').change(function(){

	// 	getlistofEmployee();

	// });

	// $('#listofmasterfilecompany').change(function(){

	// 	getlistofEmployee();

	// });

	// function getlistofEmployee(){

	// 	var listofmasterfilecompany 	= $('#listofmasterfilecompany').children(":selected").attr("id");
	// 	var idBloodType = $('#idBloodType').children(":selected").attr("id");

	// 	if(listofmasterfilecompany == 0){

	// 		$('#idErrorModal').modal('show');
	// 		ErrorTimer = 0;

	// 	}else{

	// 		$('#dataloading').modal('show');
	// 		$.ajax({
	// 	        type: 	'POST',
	// 	        url: 	'../assets/hris.php/core_reports_employmentstatus.php',
	// 	        data:{ 	master_key:"getlistofEmployee", listofmasterfilecompany:listofmasterfilecompany, idBloodType:idBloodType },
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

	// 	var idBloodType 		= $('#idBloodType').val();
	//     var listofEmployeeAction 	= $(this).attr('id');
	//     var listofEmployee 		= listofEmployeeAction.split("*+*+*");
	//     var branchKey 			= listofEmployee[0];
	//     var branchID 			= listofEmployee[1];
	//     var branchname 			= listofEmployee[2];

	//     if(branchKey === "generate"){

	//     	$.ajax({
	// 	        type: 	'POST',
	// 	        url: 	'../assets/hris.php/core_reports_employmentstatus.php',
	// 	        data:{ 	master_key:"generateAttlog", idBloodType:idBloodType, branchID:branchID },
	// 	        success: function(data) {
	// 	        	// window.open( "https://www.geeksforgeeks.org", "_self");
	// 	        	window.open( "../reports/printtimekeepingMultiple.php", "_blank");
	// 	        }
	// 	    });

	//     }

	// });



});