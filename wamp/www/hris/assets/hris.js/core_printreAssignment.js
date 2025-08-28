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
	    	// $('#idConfirmationRemove').modal('hide');
	    }
	    if(ErrorTimer == 3){
	    	window.print();
	    }
   	}

   	$('#dataloading').modal('show');
   	idEmploymentReAssignmentHeader();
   	idEmploymentReAssignment();

	function idEmploymentReAssignment(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printreAssignment.php',
	        data:{ 	master_key:"idEmploymentReAssignment" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idEmploymentReAssignment').empty();
                $('#idEmploymentReAssignment').append(data);
                ErrorTimer = 0;
	        }
	    });

	}

	function idEmploymentReAssignmentHeader(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printreAssignment.php',
	        data:{ 	master_key:"idEmploymentReAssignmentHeader" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var raHeader = data.split('*+*+*');
	        	$('#hrisSerial').html(raHeader[0]);
	        	$('#hrisHRSerial').html(raHeader[1]);
	        	$('#hrisDate').html(raHeader[2]);
	        	$('#EmpNamePrep').html(raHeader[3]);
	        	$('#mpos_particularPrep').html(raHeader[4]);
	        	$('#EmpNameNoted').html(raHeader[5]);
	        	$('#mpos_particularNoted').html(raHeader[6]);
	        }
	    });

	}



});