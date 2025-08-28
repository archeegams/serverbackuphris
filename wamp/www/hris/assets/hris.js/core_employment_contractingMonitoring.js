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
	employmentFifthteen();
	employmentThirty();
	employmentSixty();
	employmentNinety();
	employmentRegularization();
	employmentExpiredContract();

	function employmentFifthteen(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_contractingMonitoring.php',
	        data:{ 	master_key:"employmentFifthteen" },
	        success: function(data) {
	        	$('#employmentFifthteen').empty();
                $('#employmentFifthteen').append(data);
	        }
	    });

	}

	function employmentThirty(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_contractingMonitoring.php',
	        data:{ 	master_key:"employmentThirty" },
	        success: function(data) {
	        	$('#employmentThirty').empty();
                $('#employmentThirty').append(data);
	        }
	    });

	}


	function employmentSixty(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_contractingMonitoring.php',
	        data:{ 	master_key:"employmentSixty" },
	        success: function(data) {
	        	$('#employmentSixty').empty();
                $('#employmentSixty').append(data);
	        }
	    });

	}

	function employmentNinety(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_contractingMonitoring.php',
	        data:{ 	master_key:"employmentNinety" },
	        success: function(data) {
	        	$('#employmentNinety').empty();
                $('#employmentNinety').append(data);
	        }
	    });

	}

	function employmentRegularization(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_contractingMonitoring.php',
	        data:{ 	master_key:"employmentRegularization" },
	        success: function(data) {
	        	$('#employmentRegularization').empty();
                $('#employmentRegularization').append(data);
	        }
	    });

	}

	function employmentExpiredContract(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_contractingMonitoring.php',
	        data:{ 	master_key:"employmentExpiredContract" },
	        success: function(data) {
	        	$('#employmentExpiredContract').empty();
                $('#employmentExpiredContract').append(data);
                ErrorTimer = 0;
	        }
	    });

	}

});