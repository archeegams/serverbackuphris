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
	    	// $('#idConfirmationRemove').modal('hide');

	    }
   	}

   	// $('#dataloading').modal('show');

   	$('#dataloading').modal('show');
   	getlistofEmployee();
   	headerLink();

   	function headerLink(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"headerLink" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
            	$('#headerLink').html('<img src="'+data+'" class="card-logo" alt="logo light" width="100%">');
	        }
	    });

	}

   	function getlistofEmployee(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printemploymentAnniversary.php',
	        data:{ 	master_key:"getlistofEmployee" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#listofEmployee').empty();
            	$('#listofEmployee').append(data);
            	ErrorTimer = 0;
	        }
	    });

	}

   	// printsalaryIncreaseMonitoringDetails();
   	// branchEmployeelist();

	// function printsalaryIncreaseMonitoringDetails(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_printemploymentAnniversary.php',
	//         data:{ 	master_key:"printsalaryIncreaseMonitoringDetails" },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#printsalaryIncreaseMonitoringDetails').empty();
	//         	$('#printsalaryIncreaseMonitoringDetails').append(data);
	//         }
	//     });

	// }

	// function branchEmployeelist(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_printemploymentAnniversary.php',
	//         data:{ 	master_key:"branchEmployeelist" },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#branchEmployeelist tbody').empty();
	//         	$('#branchEmployeelist tbody').append(data);
	//         	// $('#dataloading').modal('hide');
	//         }
	//     });

	// }

});