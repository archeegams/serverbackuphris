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
	idBranchArea();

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

	//     idBranchArealist();

	// });

	function idBranchArea(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idBranchArea", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idBranchArea').empty();
                $('#idBranchArea').append(data);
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


   	function idBranchArealist() {

   		var listofmasterfilecompany 		= $('#listofmasterfilecompany').children(":selected").attr("id");
   		var listofmasterfilecompanyNm 	= $('#listofmasterfilecompany').val();
   		var idBranchArea 	= $('#idBranchArea').children(":selected").attr("id");
   		var idBranchAreaNm 	= $('#idBranchArea').val();

   		if(listofmasterfilecompany == 0 || idBranchArea == 0){

   			$('#idErrorMessage').html("Data-Relation : Please Select Company & Branch Area!");
			$('#idErrorModal').modal('show');
   			ErrorTimer = 0;

   		}else{

   			// $('#dataloading').modal('show');

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_reports_branchAreaTally.php',
				data: 	{ master_key: "idBranchArealist", listofmasterfilecompany:listofmasterfilecompany, idBranchArea:idBranchArea, listofmasterfilecompanyNm:listofmasterfilecompanyNm, 
						idBranchAreaNm:idBranchAreaNm },
				success: function(data){
					// alert(data);
					// console.log(data);
					$('#idBranchArealist').empty();
					$('#idBranchArealist').append(data);
					$('[data-bs-toggle="tooltip"]').tooltip("hide");
					ErrorTimer = 0;
				}

			});
   		}

   	}

   	$('#idbtngenerate').on('click', function(){

	    idBranchArealist();

	});

	$('#idBranchArealist').on('click','a',function(){

	    var brancharealist 	= $(this).attr('id');
	    var mbrancharealist = brancharealist.split("*+*+*");
	    var mbranch_Key		= mbrancharealist[0];
	    var mbranch_compID 	= mbrancharealist[1];
	    var mbranch_baID 	= mbrancharealist[2];
	    var mbranch_compNm 	= mbrancharealist[3];
	    var mbranch_baNm 	= mbrancharealist[4];
	    var mbranch_tally 	= mbrancharealist[5];
	   
	    if(mbranch_Key === "print"){

	    	$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_reports_branchAreaTally.php',
				data: 	{ master_key: "idBranchArealist_print", mbranch_compID:mbranch_compID, mbranch_baID:mbranch_baID, 
						mbranch_compNm:mbranch_compNm, mbranch_baNm:mbranch_baNm, mbranch_tally:mbranch_tally, },
				success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printlistofEmployee.php", "_blank");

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
	// 	        url: 	'../assets/hris.php/core_reports_branchAreaTally.php',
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
	// 	        url: 	'../assets/hris.php/core_reports_branchAreaTally.php',
	// 	        data:{ 	master_key:"generateAttlog", idBloodType:idBloodType, branchID:branchID },
	// 	        success: function(data) {
	// 	        	// window.open( "https://www.geeksforgeeks.org", "_self");
	// 	        	window.open( "../reports/printtimekeepingMultiple.php", "_blank");
	// 	        }
	// 	    });

	//     }

	// });



});