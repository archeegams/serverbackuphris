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
	    }else if(ErrorTimer == 3){
	    	window.print();
	    }
   	}

   	$('#dataloadingTitle').html('Please Wait!');
	$('#dataloading').modal('show');
   	getEmpInformation();

   	function getEmpInformation(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printemployeeID.php',
	        data:{ 	master_key:"getEmpInformation" },
	        success: function(data) {
	        	// alert(data);
	        	var infodata = data.split('*+*+*');
	        	$('#barcodeValue').val(infodata[15]);
	        	$('#idFrontBG').html('<img src="'+infodata[0]+'" class="card-logo" alt="logo light" width="100%">');
	        	$('#idBackBG').html('<img src="'+infodata[1]+'" class="card-logo" alt="logo light" width="100%">');
	        	$('#me_imageLink').html('<img src="'+infodata[4]+'" alt="" class="img-fluid rounded-circle" style="border: solid '+infodata[18]+' 5px; height:160px;">');
	        	$('#FullName').html(infodata[2]);
	        	$('#positionName').html(infodata[3]);
	        	$('#idPrintSSS').html(infodata[5]);
	        	$('#idPrintTIN').html(infodata[6]);
	        	$('#idPrintPHILHEALTH').html(infodata[7]);
	        	$('#idPrintBIRTHDATE').html(infodata[8]);
	        	$('#idPrintBLOODTYPE').html(infodata[9]);
	        	$('#idPrintEXPIRYDATE').html(infodata[10]);
	        	// $('#idLogo').html('<img src="'+infodata[11]+'" class="card-logo" alt="logo light" width="100%">');
	        	$('#idLogo').html('<img src="'+infodata[11]+'" alt="" style="height:30px;">');
	        	$('#ice_name').html(infodata[12]);
	        	$('#ice_address').html(infodata[13]);
	        	$('#ice_mobile').html(infodata[14]);
	        	$('#idSignature').html('<img src="'+infodata[16]+'" alt="" style="height:40px;">');
	        	$('#idSignatureName').html(infodata[2]);
	        	$('#idQrCode').html('<img src="'+infodata[17]+'" alt="" style="height:40px;">');
	        	
	        	// console.log(data);
	        	// $('#listofEmployee').empty();
            	// $('#listofEmployee').append(data);
            	ErrorTimer = 0;
	        	generateBarcode();
	        }
	    });

	}

	function generateBarcode() {
		
		var barcodeValue = $('#barcodeValue').val();
		JsBarcode("#barcode", barcodeValue);

	}

});