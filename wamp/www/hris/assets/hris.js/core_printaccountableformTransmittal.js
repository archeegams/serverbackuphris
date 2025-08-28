$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#idErrorModal').modal('hide');
	    	$('#dataloading').modal('hide');
	    	// $('#idConfirmationRemove').modal('hide');

	    }
   	}

   	snInformation();
   	seriesheaderdetailslist();

   	function snInformation(){

		$('#dataloading').modal('show');
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printaccountableformTransmittal.php',
	        data:{ 	master_key:"snInformation" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var snInformation = data.split("*+*+*");
	        	$('#tmNumber').html(snInformation[0]);
	        	$('#sh_serial').html(snInformation[1]+' • '+snInformation[10]);
	        	$('#sh_periodDate').html(snInformation[2]);
	        	$('#sh_compbranchIDFrom').html(snInformation[3]);
	        	$('#sh_compbranchIDTo').html(snInformation[4]);
	        	$('#createdName').html(snInformation[5]);
	        	$('#createdPosition').html(snInformation[6]);
	        	$('#PostedName').html(snInformation[7]);
	        	$('#PostedPosition').html(snInformation[8]);
	        	$('#sh_notation').html(snInformation[9]);
	        	$('#sh_remarks').html(snInformation[10]);

	        	$('#tmNumber1').html(snInformation[0]);
	        	$('#sh_serial1').html(snInformation[1]+' • '+snInformation[10]);
	        	$('#sh_periodDate1').html(snInformation[2]);
	        	$('#sh_compbranchIDFrom1').html(snInformation[3]);
	        	$('#sh_compbranchIDTo1').html(snInformation[4]);
	        	$('#createdName1').html(snInformation[5]);
	        	$('#createdPosition1').html(snInformation[6]);
	        	$('#PostedName1').html(snInformation[7]);
	        	$('#PostedPosition1').html(snInformation[8]);
	        	$('#sh_notation1').html(snInformation[9]);
	        	$('#sh_remarks1').html(snInformation[10]);
	        }
	    });

	}

   	function seriesheaderdetailslist(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printaccountableformTransmittal.php',
	        data:{ 	master_key:"seriesheaderdetailslist" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#seriesheaderdetailslist tbody').empty();
            	$('#seriesheaderdetailslist tbody').append(data);
            	ErrorTimer = 0;
	        }
	    });

	}


});