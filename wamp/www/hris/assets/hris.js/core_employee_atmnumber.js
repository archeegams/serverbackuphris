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
	    }
   	}

   	listofmasterfilatmnumber();

   	function listofmasterfilatmnumber(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_atmnumber.php',
	        data:{ 	master_key:"listofmasterfilatmnumber", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#listofmasterfilatmnumber').empty();
                $('#listofmasterfilatmnumber').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}


});