$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#dataloading').modal('hide');
	    	// $('#idConfirmationRemove').modal('hide');
	    }
   	}

   	$('#dataloading').modal('show');

   	// EmployeePeriodCover();
   	employeeList();

	function employeeList(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printtimekeepingEmployeeCategory.php',
	        data:{ 	master_key:"employeeList" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#employeeList tbody').empty();
				$('#employeeList tbody').append(data);
				ErrorTimer = 0;
	        	// $('#dataloading').modal('hide');
	        }
	    });

	}

});