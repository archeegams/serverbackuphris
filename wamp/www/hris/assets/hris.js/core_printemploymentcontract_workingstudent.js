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
   	
   	printableHeader();
   	getEmploymentContract();

   	function printableHeader(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printableHeader.php',
	        data:{ 	master_key:"printableHeader" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#printableHeader').html('<img src="'+data+'" class="card-logo" alt="logo light" width="100%">');
	        }
	    });

	}

	function getEmploymentContract(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printemploymentcontract_workingstudent.php',
	        data:{ 	master_key:"getEmploymentContract" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var arrcontract = data.split('*+*+*');
	        	$('#idHiredName').html(arrcontract[0]);
	        	$('#overPrintName').html(arrcontract[0]);
	        	$('#idHiredAddress').html(arrcontract[1]);
	        	$('#idHiredCity').html(arrcontract[2]);
	        	$('#empLastName').html(arrcontract[3]);
	        	$('#empPosition').html(arrcontract[4]);
	        	$('#periodStart').html(arrcontract[5]);
	        	$('#periodEnd').html(arrcontract[6]);
	        	$('#empr_period').html(arrcontract[7]);
	        	$('#empr_basic').html(arrcontract[8]);
	        	$('#headerLink').html('<img src="'+arrcontract[9]+'" class="card-logo" alt="logo light" width="100%">');
	        	$('#periodDateStarted').html(arrcontract[10]);
	        	$('#empmakerName').html(arrcontract[11]);
	        	$('#contractDescription').html(arrcontract[12]+' CONTRACT OF EMPLOYMENT');
	        	$('#companyName').html(arrcontract[13]);
	        	$('#companyName1').html(arrcontract[13]);
	        	$('#companyName2').html(arrcontract[13]);
	        	$('#empmakerPosition').html(arrcontract[14]);
				ErrorTimer = 0;
	        	// $('#dataloading').modal('hide');
	        }
	    });

	}

});