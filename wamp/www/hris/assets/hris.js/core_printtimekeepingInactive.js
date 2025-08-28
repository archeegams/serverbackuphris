$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	if(ErrorTimer == 2){
	    	$('#dataloading').modal('hide');
	    }
   	}


   	$('#dataloading').modal('show');

   	EmployeePeriodCover();
   	EmployeeAttlogSummary();

	function EmployeePeriodCover(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printtimekeepingInactive.php',
	        data:{ 	master_key:"EmployeePeriodCover" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var periodTemp = data.split('*+*+*');
	        	$('#Startinactive').html(periodTemp[0]);
	        	$('#Endinactive').html(periodTemp[1]);
	        }
	    });

	}

	function EmployeeAttlogSummary(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printtimekeepingInactive.php',
	        data:{ 	master_key:"EmployeeAttlogSummary" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#attlogSummary').empty();
	        	$('#attlogSummary').append(data);
	        	$('#dataloading').modal('hide');
	        	ErrorTimer = 0;
	        }
	    });

	}



});