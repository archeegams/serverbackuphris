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
   	showlistofmasterfileemployeeconverter();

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

	function showlistofmasterfileemployeeconverter(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printpayrollsummaryoverviewforoutbydetails.php',
	        data:{ 	master_key:"showlistofmasterfileemployeeconverter" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('*+*+*');
	        	$('#showlistofmasterfileemployeeconverter').empty();
	        	$('#showlistofmasterfileemployeeconverter').append(data[0]);
	        	$('#totalAmountDivision tbody').empty();
                $('#totalAmountDivision tbody').append(data[1]);
	        	$('#payrolldate').html(data[2]);
	        	$('#prsserial').html(data[3]);
	        	$('#dataloading').modal('hide');
				ErrorTimer = 0;
	        }
	    });

	}


});