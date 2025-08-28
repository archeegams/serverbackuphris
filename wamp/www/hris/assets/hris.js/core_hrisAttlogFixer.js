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
	listofmasterfileARdeductions();

   	function listofmasterfileARdeductions(){

		$.ajax({
	        type: 	'POST',
	        url: 	'assets/hris.php/core_hrisAttlogFixer.php',
	        data:{ 	master_key:"listofmasterfileARdeductions" },
	        success: function(data) {
	        	// alert(data)
                // console.log(data);
	        	$('#listofmasterfileARdeductions').empty();
                $('#listofmasterfileARdeductions').append(data);
                ErrorTimer = 0;
	        }
	    });

	}



});