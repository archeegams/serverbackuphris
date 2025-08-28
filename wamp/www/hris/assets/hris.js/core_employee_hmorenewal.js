$(document).ready(function(){

	$(document).bind("contextmenu",function(e){
        return false;
   	});

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#dataloading').modal('hide');
	    }
   	}

   	showlistofmasterfileemployeehmo();

   	function showlistofmasterfileemployeehmo(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_hmorenewal.php',
	        data:{ 	master_key:"showlistofmasterfileemployeehmo",},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showlistofmasterfileemployeehmo').empty();
                $('#showlistofmasterfileemployeehmo').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}


});