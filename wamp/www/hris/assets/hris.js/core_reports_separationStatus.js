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
	idYear();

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


   	function listofSeparationStatus() {

   		var idCompany 		= $('#idCompany').children(":selected").attr("id");
   		var idMonthStart 	= $('#idMonthStart').children(":selected").attr("id");
   		var idMonthEnd 		= $('#idMonthEnd').children(":selected").attr("id");
   		var idYear 			= $('#idYear').val();

   		if(idCompany == 0){

   			ErrorTimer = 0;
   			$('#idErrorMessage').html("Data-Relation : Please Select Company!");
			$('#idErrorModal').modal('show');

   		}else{

   			$('#dataloading').modal('show');

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_reports_separationStatus.php',
				data: 	{ master_key: "listofSeparationStatus", idCompany:idCompany, idMonthStart:idMonthStart, 
						idMonthEnd:idMonthEnd, idYear:idYear,},
				success: function(data){
					// alert(data);
					// console.log(data);
					$('#listofSeparationStatus').empty();
					$('#listofSeparationStatus').append(data);
					ErrorTimer = 0;
				}

			});
   		}

   	}

   	$('#generateEmpStatus').on('click', function(){

	    listofSeparationStatus();

	});

	$('#listofSeparationStatus').on('click','a',function(){

	    var listofemploymentArr = $(this).attr('id');
	    var listofemployment 	= listofemploymentArr.split("*+*+*");
	    var EmpStatusKey		= listofemployment[0];
	    var EmploymentStatusID 	= listofemployment[1];
	    var EmploymentStatusN 	= listofemployment[2];
	    var idCompany 			= listofemployment[3];
	    var idYearMonthStart 	= listofemployment[4];
	    var idYearMonthEnd 		= listofemployment[5];
	    var EmpStatusTotal 		= listofemployment[6];

	    if(EmpStatusKey === "printEmpStatus"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_separationStatus.php',
		        data:{ 	master_key:"printEmpStatus", EmpStatusKey:EmpStatusKey, EmploymentStatusID:EmploymentStatusID, 
		        		EmploymentStatusN:EmploymentStatusN, idCompany:idCompany, idYearMonthStart:idYearMonthStart, 
		        		idYearMonthEnd:idYearMonthEnd, EmpStatusTotal:EmpStatusTotal, },
		        success: function(data) {
		        	// window.open( "https://www.geeksforgeeks.org", "_self");
		        	window.open( "../reports/printemploymentStatus.php", "_blank");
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

	// $('#idCompany').change(function(){

	// 	getlistofEmployee();

	// });

	// function getlistofEmployee(){

	// 	var idCompany 	= $('#idCompany').children(":selected").attr("id");
	// 	var idBloodType = $('#idBloodType').children(":selected").attr("id");

	// 	if(idCompany == 0){

	// 		$('#idErrorModal').modal('show');
	// 		ErrorTimer = 0;

	// 	}else{

	// 		$('#dataloading').modal('show');
	// 		$.ajax({
	// 	        type: 	'POST',
	// 	        url: 	'../assets/hris.php/core_reports_separationStatus.php',
	// 	        data:{ 	master_key:"getlistofEmployee", idCompany:idCompany, idBloodType:idBloodType },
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
	// 	        url: 	'../assets/hris.php/core_reports_separationStatus.php',
	// 	        data:{ 	master_key:"generateAttlog", idBloodType:idBloodType, branchID:branchID },
	// 	        success: function(data) {
	// 	        	// window.open( "https://www.geeksforgeeks.org", "_self");
	// 	        	window.open( "../reports/printtimekeepingMultiple.php", "_blank");
	// 	        }
	// 	    });

	//     }

	// });



});