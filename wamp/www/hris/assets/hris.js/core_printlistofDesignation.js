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

   	designationlist();

	function designationlist(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printlistofDesignation.php',
	        data:{ 	master_key:"designationlist" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#designationlist tbody').empty();
				$('#designationlist tbody').append(data);
				ErrorTimer = 0;
	        }
	    });

	}

});