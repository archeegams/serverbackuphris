$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	var ErrorTimer = setInterval(timerIncrement, 2000);
	function timerIncrement(){
     	ErrorTimer++;
     	if(ErrorTimer == 2){
	    	$('#idErrorMax').modal('hide');
	    	$('#idErrorSchedule').modal('hide');
	    	$('#idSuccessLogs').modal('hide');
	    }
   	}

	getEmployeeInformation();
	getWFHChecker();

	function getWFHChecker(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_workfromhomeSchedule.php',
	        data:{ 	master_key:"getWFHChecker", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var activeWFH = document.getElementById('activeWFH');
	        	var getWFHSchedule = data.split('*+*+*');
	        	if(getWFHSchedule[0] == 0){
					activeWFH.style.display = "none";
	        	}else if(getWFHSchedule[0] == 1){
	        		activeWFH.style.display = "block";
				}
	        	$('#getWFHSchedule').empty();
                $('#getWFHSchedule').append(getWFHSchedule[1]);
	        }
	    });

	}

	function getEmployeeInformation(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_workfromhomeSchedule.php',
	        data:{ 	master_key:"getEmployeeInformation", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var idEmployee = data.split('*+*+*');
	        	var idEmpID 		= idEmployee[0];
			    var idFullname 		= idEmployee[1];
			    var idWorkStatus 	= idEmployee[2];
			    var idEmployeeImage = idEmployee[3];
	        	$('#idFullname').html(idFullname);
			    $('#idEmpID').html(idEmpID);
			    $('#idWorkStatus').html(idWorkStatus);
			    $('#idBiometric').html('<span class="badge bg-warning-subtle text-warning"'+
			    				'><i class="bi bi-hand-index align-baseline me-1"></i> '+ idEmpID 
			    				+'</span>');
			    $('#idImageDiv').html('<div class="card-body bg-info-subtle text-center'+
			    				' learning-widgets'+
			    				' d-flex align-items-center justify-content-center h-100">'+ 
			    				'<img src="'+ idEmployeeImage +'" alt="" class="avatar-lg">' + 
			    				'<img src="'+ idEmployeeImage +'" alt="" class="effect" ></div>');
	        	// $('#getWFHSchedule').empty();
                // $('#getWFHSchedule').append(data);
	        }
	    });

	}


	$('#activeWFH').on('click',function(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_workfromhomeSchedule.php',
	        data:{ 	master_key:"activeWFH", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);

	        	if(data == 0){
	        		
	        		ErrorTimer 	= 0;
					$('#idErrorSchedule').modal('show');

				}else if(data == 1){

					ErrorTimer 	= 0;
					$('#idSuccessLogs').modal('show');
					getWFHChecker();
					
	        	}else if(data == 10){

	        		ErrorTimer 	= 0;
					$('#idErrorMax').modal('show');

	        	}
	        	
	        }
	    });

    });


});