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
	    }
	    // if(ErrorTimer == 3){
	    // 	window.print();
	    // }
   	}

   	$('#dataloading').modal('show');
   	printableHeader();
   	showlistofpayrollpayslipdetails();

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

	function showlistofpayrollpayslipdetails(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printpayrollpayslipcompany.php',
	        data:{ 	master_key:"showlistofpayrollpayslipdetails" },
	        success: function(data) {
	        	// alert(data);
	        	console.log(data);
	        	// var data = data.split('*+*+*');
	        	
	        	$('#showlistofmasterfilecompanypayslip').html(data);
	        	// $('#showlistofpayrollpayslipdetails tbody').empty();
	        	// $('#showlistofpayrollpayslipdetails tbody').append(data[0]);
	        	// $('#showlistofmasterfilegoverment tbody').empty();
	        	// $('#showlistofmasterfilegoverment tbody').append(data[1]);
	        	// $('#showlistofmasterfileforinoutdeduction tbody').empty();
	        	// $('#showlistofmasterfileforinoutdeduction tbody').append(data[2]);
	        	// $('#showtotalnetpay tbody').empty();
	        	// $('#showtotalnetpay tbody').append(data[3]);
	        	// $('#payrolldate').html(data[4]);
	        	// $('#payrollincharge').html(data[5]);
	        	// $('#prsserial').html(data[6]);
	        	// $('#dataloading').modal('hide');
				ErrorTimer = 0;
	        }
	    });

	}


});core_printpayrollpayslipcompany