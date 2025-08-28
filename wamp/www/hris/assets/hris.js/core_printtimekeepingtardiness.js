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
	    }
   	}

   	$('#dataloading').modal('show');
   	showlistofmasterfiletardinessbranch();

	function showlistofmasterfiletardinessbranch(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printtimekeepingtardiness.php',
	        data:{ 	master_key:"showlistofmasterfiletardinessbranch" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showlistofmasterfiletardinessbranch tbody').empty();
				$('#showlistofmasterfiletardinessbranch tbody').append(data);
				ErrorTimer = 0;
	        }
	    });

	}

});