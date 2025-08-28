$(document).ready(function(){

	$(document).bind("contextmenu",function(e){
        return false;
   	});

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#modalerrorhandler').modal('hide');
	    	$('#dataloading').modal('hide');
	    	$('#idConfirmationRemove').modal('hide');
	    }
   	}

   	showlistofmasterfilescheduler();

   	function showlistofmasterfilescheduler(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_shiftingschedule.php',
	        data:{ 	master_key:"showlistofmasterfilescheduler",},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showlistofmasterfilescheduler').empty();
                $('#showlistofmasterfilescheduler').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}




});