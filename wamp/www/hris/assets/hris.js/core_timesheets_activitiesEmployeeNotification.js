$(document).ready(function(){

	$(document).bind("contextmenu",function(e){
        return false;
   	});
   	
   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	if(ErrorTimer == 2){
	    	$('#dataloading').modal('hide');
	    }
   	}

   	showlistofnotificationsnotation();

	function showlistofnotificationsnotation(){
		
		$('#dataloading').modal('show');
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesEmployeeNotification.php',
	        data:{ 	master_key:"showlistofnotificationsnotation", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showlistofnotificationsnotation').empty();
                $('#showlistofnotificationsnotation').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}

});