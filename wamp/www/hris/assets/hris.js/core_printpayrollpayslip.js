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
	        url: 	'../assets/hris.php/core_printpayrollpayslip.php',
	        data:{ 	master_key:"showlistofpayrollpayslipdetails" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('*+*+*');
	        	$('#showlistofpayrollpayslipdetails tbody').empty();
	        	$('#showlistofpayrollpayslipdetails tbody').append(data[0]);
	        	$('#showlistofpayrolladdback tbody').empty();
	        	$('#showlistofpayrolladdback tbody').append(data[1]);
	        	$('#showlistofmasterfilegoverment tbody').empty();
	        	$('#showlistofmasterfilegoverment tbody').append(data[2]);
	        	$('#showlistofmasterfileforinoutdeduction tbody').empty();
	        	$('#showlistofmasterfileforinoutdeduction tbody').append(data[3]);
	        	$('#showtotalnetpay tbody').empty();
	        	$('#showtotalnetpay tbody').append(data[4]);
	        	$('#payrolldate').html(data[5]);
	        	$('#payrollincharge').html(data[6]);
	        	$('#prsserial').html(data[7]);
	        	$('#pysubject').html(data[8]+' PAYSLIP');
	        	$('#dataloading').modal('hide');
				ErrorTimer = 0;
	        }
	    });

	}


});