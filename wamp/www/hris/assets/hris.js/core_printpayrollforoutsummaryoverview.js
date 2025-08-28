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
   	showlistofforoutdeductionsummary();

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

	function showlistofforoutdeductionsummary(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printpayrollforoutsummaryoverview.php',
	        data:{ 	master_key:"showlistofforoutdeductionsummary" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('*+*+*');
	        	$('#showlistofforoutdeductionsummary').empty();
	        	$('#showlistofforoutdeductionsummary').append(data[0]);
	        	$('#totalAmountDivision tbody').empty();
                $('#totalAmountDivision tbody').append(data[1]);
	        	$('#payrolldate').html('Payroll Date : '+data[2]);
	        	$('#prsserial').html(data[3]);
	        	$('#dataloading').modal('hide');
	        	$('#tpayroll').html('For Out Deduction Overview, '+data[2]+' - Payroll');
				ErrorTimer = 0;
	        }
	    });

	}


});