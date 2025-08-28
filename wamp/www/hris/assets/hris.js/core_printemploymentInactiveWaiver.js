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
   	ErrorTimer = 0;

   	// EmployeePeriodCover();
   	// certificateDetails();

	// function certificateDetails(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_printemploymentInactiveWaiver.php',
	//         data:{ 	master_key:"certificateDetails" },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	var idCertificate 	= data.split("*+*+*");
	//         	$('#empnamefirst').html(idCertificate[0]);
	//         	$('#empnamesecond').html(idCertificate[0]);
	//         	$('#empcompanyName').html(idCertificate[1]);
	//         	$('#empdesignation').html(idCertificate[2]);
	//         	$('#emppurpose').html(idCertificate[3]);
	//         	$('#givendate').html(idCertificate[4]);
	//         	$('#empSignatoryName').html(idCertificate[5]);
	//         	$('#periodDate').html(idCertificate[6]);
	//         	// $('#secondparagraph').html(idCertificate[7]);
	// 			ErrorTimer = 0;
	//         }
	//     });

	// }

});