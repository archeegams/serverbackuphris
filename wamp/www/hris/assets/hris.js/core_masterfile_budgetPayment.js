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
   	// $('#dataloadingTitle').html('Please Wait!');
   	idlistofBudgetPayment();

   	function idlistofBudgetPayment() {
   		
   		var idSearchBudgetPayment = $('#idSearchBudgetPayment').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_budgetPayment.php',
			data: 	{ master_key: "idlistofBudgetPayment", idSearchBudgetPayment: idSearchBudgetPayment },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idlistofBudgetPayment').empty();
				$('#idlistofBudgetPayment').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchBudgetPayment').on('input',function(){

		idlistofBudgetPayment();

	});

	
	$('#idNewBudgetPaymentButton').on('click', function(){

		$('#idNewBudgetPaymentTitle').html('New Budget Payment');
		$('#mby_id').html('0');
		$('#mby_particular').val('');
		$('#mby_description').val('');
		$('#mby_status').val('active');
		$('#mby_rank').val('middle');
		$('#idNewBudgetPaymentModal').modal('show');
	   		
   	});


   	$('#idlistofBudgetPayment').on('click','a',function(){

   		var budgetpayment 	= $(this).attr('id').split('*+*+*');
   		var mbyKey 			= budgetpayment[0];
   		var mby_id 			= budgetpayment[1];
   		var mby_particular 	= budgetpayment[2];
   		var mby_count 		= budgetpayment[3];
   		var mby_status 		= budgetpayment[4];

   		if(mbyKey === "edit"){

   			$('#mby_id').html(mby_id);
			$('#idNewBudgetPaymentTitle').html('Payment : '+mby_particular);
			$('#mby_particular').val(mby_particular);
			$('#mby_status').val(mby_status);
			$('#idNewBudgetPaymentModal').modal('show');

   		}else if(mbyKey === "remove"){

   			if(mby_count == 0){

   				$('#idNewBudgetPaymentModalConfirmationRemoveID').html(mby_id);
				$('#idNewBudgetPaymentModalConfirmationRemoveTitle').html('Payment : '+mby_particular);
				$('#idNewBudgetPaymentModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewBudgetPaymentModalConfirmationRemoveEvent').on('click', function(){

   		var mby_id = $('#idNewBudgetPaymentModalConfirmationRemoveID').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_budgetPayment.php',
			data: 	{ master_key: "idNewBudgetPaymentModalConfirmationRemoveEvent", mby_id: mby_id },
			success: function(data){
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewBudgetPaymentModalConfirmationRemove').modal('hide');
		        idlistofBudgetPayment();
			}

		});

   	});




   	$('#idNewBudgetPaymentSave').on('click', function(){

   		var mby_id 			= $('#mby_id').html();
		var mby_particular 	= $('#mby_particular').val();
		var mby_status 		= $('#mby_status').val();

		if(mby_particular === "" || mby_status === "" || mby_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewBudgetPaymentModalConfirmationTitle').html('Payment : '+mby_particular);
			$('#idNewBudgetPaymentModalConfirmation').modal('show');

		}

   	});

   	$('#idNewBudgetPaymentModalConfirmationEvent').on('click',function(){

   		var mby_id 			= $('#mby_id').html();
		var mby_particular 	= $('#mby_particular').val();
		var mby_status 		= $('#mby_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_budgetPayment.php',
			data: 	{ master_key: "idNewBudgetPaymentModalConfirmationEvent", mby_id:mby_id, mby_particular:mby_particular, mby_status:mby_status },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewBudgetPaymentModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewBudgetPaymentModal').modal('hide');
					idlistofBudgetPayment();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewBudgetPaymentModal').modal('hide');
					idlistofBudgetPayment();

	        	}

			}

		});
	   		
   	});


   	

});