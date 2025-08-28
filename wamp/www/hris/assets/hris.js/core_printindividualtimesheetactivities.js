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
   	printsheetactivitiesdetails();

	function printsheetactivitiesdetails(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printindividualtimesheetactivities.php',
	        data:{ 	master_key:"printsheetactivitiesdetails" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var idsheetactivity 	= data.split("*+*+*");
	        	$('#createdAt').html(idsheetactivity[0]);
	        	// $('#empnamesecond').html(idsheetactivity[0]);
	        	$('#idDateRange').html(idsheetactivity[1]);
	        	$('#idparticular').html(idsheetactivity[2]);
	        	$('#memployeeName').html(idsheetactivity[3]);
	        	$('#idCompName').html(idsheetactivity[4]);
	        	$('#iddateHired').html(idsheetactivity[5]);
	        	// $('#periodDate').html(idsheetactivity[6]);
	        	// $('#secondparagraph').html(idsheetactivity[7]);
				ErrorTimer = 0;
	        }
	    });

	}

});