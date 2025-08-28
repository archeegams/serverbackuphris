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
	    	window.print()
	    }
   	}

   	$('#dataloading').modal('show');

   	// mroTransactionlistInformation();
   	mroServiceSection();
   	mroNotedBy();
   	mroSubmittedTo();

   	function mroNotedBy(){
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printservicePerformance.php',
	        data:{ 	master_key:"mroNotedBy"},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var noteby = data.split('*+*+*');
	        	$('#notedByName').html(noteby[0]);
            	$('#notedByPosition').html(noteby[1]);
	        }
	    });

	}

	function mroSubmittedTo(){
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printservicePerformance.php',
	        data:{ 	master_key:"mroSubmittedTo"},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var noteby = data.split('*+*+*');
	        	$('#submittedToName').html(noteby[0]);
            	$('#submittedToPosition').html(noteby[1]);
	        }
	    });

	}

   	function mroServiceSection(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printservicePerformance.php',
	        data:{ 	master_key:"mroServiceSection" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#mroServiceSection').empty();
            	$('#mroServiceSection').append(data);
            	ErrorTimer = 0;
	        }
	    });

	}


});