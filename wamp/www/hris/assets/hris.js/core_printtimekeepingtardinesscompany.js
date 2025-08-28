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

   	$('#dataloading').modal('show');
   	showlistofmasterfiletardinesscompany();

	function showlistofmasterfiletardinesscompany(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printtimekeepingtardinesscompany.php',
	        data:{ 	master_key:"showlistofmasterfiletardinesscompany" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showlistofmasterfiletardinesscompany').empty();
				$('#showlistofmasterfiletardinesscompany').append(data);
				ErrorTimer = 0;
	        }
	    });

	}

});