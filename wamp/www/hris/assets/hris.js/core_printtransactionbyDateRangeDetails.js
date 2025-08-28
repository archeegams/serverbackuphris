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

   	mroTransactionlistInformation();
   	mroTransactionlistdetails();

   	function mroTransactionlistInformation(){
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printtransactionbyDateRangeDetails.php',
	        data:{ 	master_key:"mroTransactionlistInformation"},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#mroTransactionlistInformation tbody').empty();
            	$('#mroTransactionlistInformation tbody').append(data);
	        }
	    });

	}

   	function mroTransactionlistdetails(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printtransactionbyDateRangeDetails.php',
	        data:{ 	master_key:"mroTransactionlistdetails" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var mroArray = data.split('*+*+*');
	        	$('#mroTransactionlistdetails tbody').empty();
            	$('#mroTransactionlistdetails tbody').append(mroArray[0]);
            	$('#mroTransactionlistdetailsAmount tbody').empty();
                $('#mroTransactionlistdetailsAmount tbody').append(mroArray[1]);
                $('#receptionistName').html(mroArray[2]);
            	ErrorTimer = 0;
	        }
	    });

	}


});