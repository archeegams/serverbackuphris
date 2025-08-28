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

	    }
   	}

   	// $('#dataloading').modal('show');
   	// $('#dataloadingTitle').html("Please Wait!");

   	mroTransactionlist();

   	function mroTransactionlist(){
		
		var idSearchTransaction = $('#idSearchTransaction').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_tsdmonitoring_transaction.php',
	        data:{ 	master_key:"mroTransactionlist", idSearchTransaction:idSearchTransaction },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#mroTransactionlist').empty();
                $('#mroTransactionlist').append(data);
                ErrorTimer = 0;
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	$('#idSearchTransaction').on('input', function() {

		mroTransactionlist();

	});


	$('#mroTransactionlist').on('click','a',function(){

	    var mroTransactionTemp 	= $(this).attr('id');
	    var mroTransaction 		= mroTransactionTemp.split("*+*+*");
	    var mroKey 				= mroTransaction[0];
	    var mroTransID			= mroTransaction[1];

	    if(mroKey === "print"){
	    	
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_tsdmonitoring_transaction.php',
		        data:{ 	master_key:"mroTransactionlistPrint", mroTransID:mroTransID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	window.open( "../reports/printtransactionDetails.php", "_blank");
		        }
		    });

		}else if(mroKey === "printpos"){
	    	
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_tsdmonitoring_transaction.php',
		        data:{ 	master_key:"mroTransactionlist_printPos", mroTransID:mroTransID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	window.open( "../reports/printServiceOrder_slip.php", "_blank");
		        }
		    });

		// }else{

		// 	$('#idErrorMessage').html('Data-Relation : Error Transaction!');
		// 	$('#idErrorModal').modal('show');
		// 	ErrorTimer = 0;

	    }
	    
	});

   	

});