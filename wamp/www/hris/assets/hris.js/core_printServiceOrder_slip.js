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
	    	window.print()

	    }
   	}


   	$('#dataloading').modal('show');

   	companyName();
   	orderSlipTransaction();

	function companyName(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printServiceOrder_slip.php',
	        data:{ 	master_key:"companyName" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idcompanyName').html(data);
	        }
	    });

	}

	function orderSlipTransaction(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printServiceOrder_slip.php',
	        data:{ 	master_key:"orderSlipTransaction" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var orderslipArray = data.split('*+*+*');
	        	$('#transMRO').html('MRO#' + orderslipArray[0]);
	        	$('#transSerial').html('TRANS#' + orderslipArray[1]);
	        	$('#transDate').html('DATE : ' + orderslipArray[2]);
	        	$('#transTime').html('TIME : ' + orderslipArray[3]);
	        	$('#customerName').html(orderslipArray[4]);
	        	$('#brandName').html(orderslipArray[5]);
	        	$('#mileage').html(orderslipArray[6]);
	        	$('#inputedby').html(orderslipArray[7]);
	        	$('#mroTransactionlistdetails').empty();
                $('#mroTransactionlistdetails').append(orderslipArray[8]);
                $('#contactNumber').html(orderslipArray[9]);
                // $('#mroTransactionlistEmployee').empty();
                // $('#mroTransactionlistEmployee').append(orderslipArray[9]);
	        	ErrorTimer = 0;
	        }
	    });

	}



});