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
   	showlistofactivityevaluation();

	function showlistofactivityevaluation(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printemployeProbitionaryEvaluation.php',
	        data:{ 	master_key:"showlistofactivityevaluation" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('*+*+*');
	        	$('#employeeName').html(data[0]);
	        	$('#employeeID').html(data[1]);
	        	$('#showlistofactivityevaluation').empty();
				$('#showlistofactivityevaluation').append(data[2]);
				ErrorTimer = 0;
	        }
	    });

	}

});