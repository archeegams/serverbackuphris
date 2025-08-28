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
   	certificateDetails();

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

	function certificateDetails(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printemploymentCertificateInactive.php',
	        data:{ 	master_key:"certificateDetails" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var idCertificate 	= data.split("*+*+*");
	        	$('#empnamefirst').html(idCertificate[0]);
	        	$('#empnamesecond').html(idCertificate[0]);
	        	$('#empcompanyName').html(idCertificate[1]);
	        	$('#empdesignation').html(idCertificate[2]);
	        	$('#emppurpose').html(idCertificate[3]);
	        	$('#givendate').html(idCertificate[4]);
	        	$('#empSignatoryName').html(idCertificate[5]);
	        	$('#periodDate').html(idCertificate[6]);
	        	$('#secondparagraph').html(idCertificate[7]);
				ErrorTimer = 0;
	        }
	    });

	}

});