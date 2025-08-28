$(document).ready(function(){

	$(document).bind("contextmenu",function(e){
        return false;
   	});

	var ErrorTimer = setInterval(timerIncrement, 2000);
	function timerIncrement(){
     	ErrorTimer++;
     	if(ErrorTimer == 2){
	    	$('#idErrorModal').modal('hide');
	    	$('#dataloading').modal('hide');
	    }
   	}

   	// $('#dataloadingTitle').html('Please Wait!');
	// $('#dataloading').modal('show');
	// getEmployeeInformation();
	listofWorkfromhomelogs();

	function listofWorkfromhomelogs(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_workfromhomeSchedule.php',
	        data:{ 	master_key:"listofWorkfromhomelogs", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#listofWorkfromhomelogs').empty();
                $('#listofWorkfromhomelogs').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}

	// function getEmployeeInformation(){
		
	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_timesheets_workfromhomeSchedule.php',
	//         data:{ 	master_key:"getEmployeeInformation", },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	var idEmployee = data.split('*+*+*');
	//         	var idEmpID 		= idEmployee[0];
	// 		    var idFullname 		= idEmployee[1];
	// 		    var idWorkStatus 	= idEmployee[2];
	// 		    var idEmployeeImage = idEmployee[3];
	//         	$('#idFullname').html(idFullname);
	// 		    $('#idEmpID').html(idEmpID);
	// 		    $('#idWorkStatus').html(idWorkStatus);
	// 		    $('#idBiometric').html('<span class="badge bg-warning-subtle text-warning"'+
	// 		    				'><i class="bi bi-hand-index align-baseline me-1"></i> '+ idEmpID 
	// 		    				+'</span>');
	// 		    $('#idImageDiv').html('<div class="card-body bg-info-subtle text-center'+
	// 		    				' learning-widgets'+
	// 		    				' d-flex align-items-center justify-content-center h-100">'+ 
	// 		    				'<img src="'+ idEmployeeImage +'" alt="" class="avatar-lg">' + 
	// 		    				'<img src="'+ idEmployeeImage +'" alt="" class="effect" ></div>');
	//         	// $('#listofWorkfromhomelogs').empty();
    //             // $('#listofWorkfromhomelogs').append(data);
	//         }
	//     });

	// }


	$('#btnscheduleWorkFromHome').on('click',function(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_workfromhomeSchedule.php',
	        data:{ 	master_key:"scheduleWorkFromHome", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var timeCurrent = data.split('*+*+*');
	        	if(timeCurrent[0] == 0){
	        		
	        		$('#idErrorMessage').html('Data-Relation : Sorry for any inconvenience, we are unable to accommodate that request.<br/>'+
	   											'Remarks : No Schedule, Please contact Timekeeping Staff immediately!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

				}else if(timeCurrent[0] == 1){

					$('#dataloadingTitle').html('Successfully ' + timeCurrent[1]);
					$('#dataloading').modal('show');
					listofWorkfromhomelogs();
					
	        	}else if(timeCurrent[0] == 10){

	        		$('#idErrorMessage').html('Data-Relation : Sorry for any inconvenience, we are unable to accommodate that request.<br/>'+
	   											'Remarks : You exceed the Maximum Attlog Limits, Please contact Timekeeping Staff immediately!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}
	        	
	        }
	    });

    });


});