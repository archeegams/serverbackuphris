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

   	// $('#dataloadingTitle').html("Please Wait!");
	// $('#dataloading').modal('show');
	listofmasterfileYear();
   	listofmasterfilePassbook();

	function listofmasterfilePassbook() {
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfilePassbook"},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#mpbID').empty();
				$('#mpbID').append(data);
			}
		});
   	}

   	$('#mpbID').change(function(){
   		totalbeginningbalance();
   	});

   	function listofmasterfileYear() {
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "listofmasterfileYear"},
            success: function(data){
                $('#listofYear').empty();
                $('#listofYear').append(data);
            }
        });
    }

    $('#listofYear').change(function(){
   		listofmasterfileMonth();
   		var listofYear 	= $('#listofYear').val();
   		$('#tlistofYear').html(listofYear);
   		$('#tlistofMonth').html('01');
    	$('#cashinbankTotal').html('0.00');
   		$('#tcashinbankTotal').html('0.00');
   		totalbeginningbalance();
   	});

   	function listofmasterfileMonth() {
   		var listofYear = $('#listofYear').val();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfileMonth", listofYear:listofYear},
			success: function(data){
				$('#listofMonth').empty();
				$('#listofMonth').append(data);
			}
		});
   	}

   	$('#listofMonth').change(function(){
   		var listofMonth = $('#listofMonth').children(":selected").attr("id");
   		$('#tlistofMonth').html(listofMonth);
   		totalbeginningbalance();
   		$('#cashinbankTotal').html('0.00');
   		$('#tcashinbankTotal').html('0.00');
   	});

   	function totalbeginningbalance() {

   		var mpbID 		= $('#mpbID').children(":selected").attr("id");
   		var listofMonth = $('#tlistofMonth').html();
        var listofYear 	= $('#tlistofYear').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_cfmonitoringCashinBankPostingTransaction.php',
			data: 	{ master_key: "totalbeginningbalance", listofYear:listofYear, listofMonth:listofMonth, mpbID:mpbID },
			success: function(data){
				var data = data.split('*+*+*');
				$('#idtotalbeginningbalance').html(data[0]);
				$('#totalbeginningbalance').html(data[1]);
			}
		});
   	}

   	$('#idendingbalancegeneratebtn').on('click', function(){

		totalbeginningbalance();
		listofcashinbank_Transaction();

   	});


   	function listofcashinbank_Transaction() {
   		
        var mpbID 		= $('#mpbID').children(":selected").attr("id");
        var listofMonth = $('#tlistofMonth').html();
        var listofYear 	= $('#tlistofYear').html();
        var beginAmount = $('#idtotalbeginningbalance').html();

        if(listofYear == 0){

        	$('#idErrorMessage').html('Data-Relation : Please select Year and Month!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

        }else{

			$('#dataloadingTitle').html("Please Wait!");
			$('#dataloading').modal('show');
        	$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_cfmonitoringCashinBankPostingTransaction.php',
				data: 	{ master_key: "listofcashinbank_Transaction", mpbID:mpbID, listofMonth:listofMonth, listofYear:listofYear, 
						beginAmount:beginAmount},
				success: function(data){
					// alert(data);
					// console.log(data);
					var data = data.split('*+*+*');
					$('#tllistofcashinbankTransaction tbody').empty();
					$('#tllistofcashinbankTransaction tbody').append(data[0]);
					$('#cashinbankTotal').html(data[1]);
					$('#tcashinbankTotal').html(data[2]);
					ErrorTimer = 0;
				}
			});
        }

   	}

   	$('#idendingbalancepostingbtn').on('click', function(){

		totalbeginningbalance();
		listofcashinbank_closedTransaction();

   	});


   	function listofcashinbank_closedTransaction() {
   		
        var mpbID 		= $('#mpbID').children(":selected").attr("id");
        var listofMonth = $('#tlistofMonth').html();
        var listofYear 	= $('#tlistofYear').html();
        var closeAmount = $('#tcashinbankTotal').html();
        var mpbID 		= $('#mpbID').val();
        var monthName 	= $('#listofMonth').val();
        var yearName 	= $('#listofYear').val();
        var cashinbankTotal = $('#cashinbankTotal').html();

        if(listofYear == 0){

        	$('#idErrorMessage').html('Data-Relation : Please select Year and Month!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else if(closeAmount == 0){

        	$('#idErrorMessage').html('Data-Relation : Sorry Total Balance is Zero');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

        }else{

        	$('#idmasterfileendingbalancepostingconfirmationTitle').html(mpbID+', '+monthName+', '+yearName+'<br/>with the balance of '+cashinbankTotal);
			$('#idmasterfileendingbalancepostingconfirmation').modal('show');



			// $('#dataloadingTitle').html("Please Wait!");
			// $('#dataloading').modal('show');
        	// $.ajax({
			// 	type: 	'POST',
			// 	url: 	'../assets/hris.php/core_cfmonitoringCashinBankPostingTransaction.php',
			// 	data: 	{ master_key: "listofcashinbank_closedTransaction", mpbID:mpbID, listofMonth:listofMonth, listofYear:listofYear, 
			// 			closeAmount:closeAmount},
			// 	success: function(data){
			// 		// alert(data);
			// 		// console.log(data);
			// 		var data = data.split('*+*+*');
			// 		$('#tllistofcashinbankTransaction tbody').empty();
			// 		$('#tllistofcashinbankTransaction tbody').append(data[0]);
			// 		$('#cashinbankTotal').html(data[1]);
			// 		$('#tcashinbankTotal').html(data[2]);
			// 		ErrorTimer = 0;
			// 	}
			// });
        }

   	}


   	$('#idmasterfileendingbalancepostingconfirmationEvent').on('click', function(){

   		var mpbID 		= $('#mpbID').children(":selected").attr("id");
        var listofMonth = $('#tlistofMonth').html();
        var listofYear 	= $('#tlistofYear').html();
        var closeAmount = $('#tcashinbankTotal').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_cfmonitoringCashinBankPostingTransaction.php',
			data: 	{ master_key: "idmasterfileendingbalancepostingconfirmationEvent", mpbID:mpbID, listofMonth:listofMonth, 
					listofYear:listofYear, closeAmount:closeAmount, },
			success: function(data){
				// alert(data);
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idmasterfileendingbalancepostingconfirmation').modal('hide');
		        listofcashinbank_Transaction();
			}

		});

   	});


   	

});