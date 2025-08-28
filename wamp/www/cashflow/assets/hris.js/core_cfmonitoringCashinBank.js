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

   	$('#dataloadingTitle').html("Please Wait!");
	$('#dataloading').modal('show');

   	listofmasterfilePassbookTransaction();
	listofmasterfilePassbooknoselection();
   	listofmasterfilePassbookCategorynoselection();
   	listofmasterfilePassbookTypeTransaction();
   	listofmasterfilePassbookCategoryTransaction();
   	listofmasterfilePassbookTypenoselection();
   	listofmasterfilepassbooksubcategoryTransaction();
   	listofcashinbankTransaction();

   	function listofmasterfilePassbookTypeTransaction() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfilePassbookTypeTransaction"},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#mpbtID').empty();
				$('#mpbtID').append(data);
			}

		});

   	}


   	function listofmasterfilePassbookCategoryTransaction() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfilePassbookCategoryTransaction"},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#mpbcID').empty();
				$('#mpbcID').append(data);
			}

		});

   	}

   	$('#mpbcID').change(function(){
   		listofmasterfilepassbooksubcategoryTransaction();
   	});
   	$('#mpbtID').change(function(){
   		listofmasterfilepassbooksubcategoryTransaction();
   	});

   	function listofmasterfilepassbooksubcategoryTransaction() {

   		var mpbtID = $('#mpbtID').children(":selected").attr("id");
   		var mpbcID = $('#mpbcID').children(":selected").attr("id");
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfilepassbooksubcategoryTransaction", mpbtID:mpbtID, mpbcID:mpbcID, },
			success: function(data){
				$('#mpbscID').empty();
				$('#mpbscID').append(data);
			}

		});
   	}

   	function listofmasterfilePassbookTransaction() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfilePassbookTransaction"},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#mpbID').empty();
				$('#mpbID').append(data);
			}

		});

   	}

   	function listofmasterfilePassbooknoselection() {
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfilePassbooknoselection"},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#cibt_mpbID').empty();
				$('#cibt_mpbID').append(data);
			}
		});
   	}

   	function listofmasterfilePassbookTypenoselection() {
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfilePassbookTypenoselection"},
			success: function(data){
				$('#cibt_mpbtID').empty();
				$('#cibt_mpbtID').append(data);
				listofmasterfilepassbooksubcategorynoselection();
			}

		});
   	}

   	function listofmasterfilePassbookCategorynoselection() {
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfilePassbookCategorynoselection"},
			success: function(data){
				$('#cibt_mpbcID').empty();
				$('#cibt_mpbcID').append(data);
			}

		});
   	}

   	$('#cibt_mpbtID').change(function(){
   		listofmasterfilepassbooksubcategorynoselection();
   	});

   	$('#cibt_mpbcID').change(function(){
   		listofmasterfilepassbooksubcategorynoselection();
   	});

   	$('#mpbID').change(function(){
   		var mpbID = $('#mpbID').val();
   		$('#cashinbankName').html(mpbID);
   		listofmasterfilepassbooksubcategorynoselection();
   	});


   	function listofmasterfilepassbooksubcategorynoselection() {

   		var cibt_mpbtID = $('#cibt_mpbtID').children(":selected").attr("id");
		var cibt_mpbcID = $('#cibt_mpbcID').children(":selected").attr("id");
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfilepassbooksubcategorynoselection", cibt_mpbtID:cibt_mpbtID, cibt_mpbcID:cibt_mpbcID, },
			success: function(data){
				$('#cibt_mpbscID').empty();
				$('#cibt_mpbscID').append(data);
			}

		});
   	}

   	$('#idmpbscategorynewbtn').on('click', function(){

		$('#idmasterfilepassbookModalTitle').html('New Cash-in-Bank Transaction');
		$('#cibt_id').html('0');
		$('#cibt_particular').val('');
		$('#cibt_amount').val('');
		$('#idmasterfilepassbookModal').modal('show');
	   		
   	});

   	$('#idmasterfilepassbookModalSave').on('click', function(){

   		var cibt_id 		= $('#cibt_id').html();
		var cibt_particular = $('#cibt_particular').val();
		var cibt_amount 	= $('#cibt_amount').val();
		var cibt_mpbID 		= $('#cibt_mpbID').children(":selected").attr("id");
		var cibt_mpbtID 	= $('#cibt_mpbtID').children(":selected").attr("id");
		var cibt_mpbcID 	= $('#cibt_mpbcID').children(":selected").attr("id");
		var cibt_mpbscID 	= $('#cibt_mpbscID').children(":selected").attr("id");
		var cibt_mpbscName 	= $('#cibt_mpbscID').val();
		var cibt_mpbName 	= $('#cibt_mpbID').val();

		if(cibt_mpbtID == 0  || cibt_mpbtID === null || cibt_mpbcID == 0 || cibt_mpbcID == null || cibt_mpbscID == 0
			|| cibt_mpbscID == null || cibt_amount === "" || cibt_amount == 0 || cibt_mpbID == null || cibt_mpbID == 0){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idmasterfilepassbookModalConfirmationTitle').html(cibt_mpbName+'<br/>Subcategory: '+cibt_mpbscName+'<br/>with the amount of '+cibt_amount);
			$('#idmasterfilepassbookModalConfirmation').modal('show');

		}

   	});

   	$('#idmasterfilepassbookModalConfirmationEvent').on('click',function(){

   		var cibt_id 		= $('#cibt_id').html();
		var cibt_particular = $('#cibt_particular').val();
		var cibt_amount 	= $('#cibt_amount').val();
		var cibt_mpbID 		= $('#cibt_mpbID').children(":selected").attr("id");
		var cibt_mpbtID 	= $('#cibt_mpbtID').children(":selected").attr("id");
		var cibt_mpbcID 	= $('#cibt_mpbcID').children(":selected").attr("id");
		var cibt_mpbscID 	= $('#cibt_mpbscID').children(":selected").attr("id");

		var pdTempStart     = new Date($('#cibt_periodDate').val());
        var getmonthStart   = pdTempStart.getMonth() + 1;
        var cibt_periodDate = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_cfmonitoringCashinBank.php',
			data: 	{ master_key: "idmasterfilepassbookModalConfirmationEvent", cibt_id:cibt_id, cibt_particular:cibt_particular, 
					cibt_amount:cibt_amount, cibt_mpbtID:cibt_mpbtID, cibt_mpbcID:cibt_mpbcID, cibt_mpbscID:cibt_mpbscID, 
					cibt_periodDate:cibt_periodDate, cibt_mpbID:cibt_mpbID},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idmasterfilepassbookModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idmasterfilepassbookModal').modal('hide');
					listofcashinbankTransaction();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idmasterfilepassbookModal').modal('hide');
					listofcashinbankTransaction();

	        	}

			}

		});
	   		
   	});

   	$('#idmpbscategorygeneratebtn').on('click', function(){

   		var mpbID = $('#mpbID').val();
   		$('#cashinbankName').html(mpbID);
   		$('#dataloadingTitle').html("Please Wait!");
		$('#dataloading').modal('show');
		listofcashinbankTransaction();

   	});

   	$('#cibtransactionsearch').on('input',function(){
		listofcashinbankTransaction();
	});

   	function listofcashinbankTransaction() {
   		
   		var cibtransactionsearch = $('#cibtransactionsearch').val();
   		var pdTempStart     	= new Date($('#cibt_periodDateStart').val());
        var getmonthStart   	= pdTempStart.getMonth() + 1;
        var cibt_periodDateStart = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
        var pdTempEnd     		= new Date($('#cibt_periodDateEnd').val());
        var getmonthEnd   		= pdTempEnd.getMonth() + 1;
        var cibt_periodDateEnd 	= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();
        var mpbID 				= $('#mpbID').children(":selected").attr("id");
        var mpbtID 				= $('#mpbtID').children(":selected").attr("id");
        var mpbcID 				= $('#mpbcID').children(":selected").attr("id");
        var mpbscID 			= $('#mpbscID').children(":selected").attr("id");

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_cfmonitoringCashinBank.php',
			data: 	{ master_key: "listofcashinbankTransaction", cibtransactionsearch: cibtransactionsearch, 
					cibt_periodDateStart:cibt_periodDateStart, cibt_periodDateEnd:cibt_periodDateEnd, mpbID:mpbID, mpbtID:mpbtID, 
					mpbcID:mpbcID, mpbscID:mpbscID, },
			success: function(data){
				// alert(data);
				// console.log(data);
				var data = data.split('#*#*#');
				$('#listofcashinbankTransaction').empty();
				$('#listofcashinbankTransaction').append(data[0]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				$('#cashinbankTotal').html(data[1]);
				ErrorTimer = 0;
			}

		});

   	}

   	$('#listofcashinbankTransaction').on('click','a',function(){

   		var cibtransaction 	= $(this).attr('id').split('*+*+*');
   		var cibt_Key 		= cibtransaction[0];
   		var cibt_id 		= cibtransaction[1];
   		var cibt_particular = cibtransaction[2];
   		var mpbt_particular = cibtransaction[3];
   		var mpbsc_particular = cibtransaction[4];
   		var numparticular 	= cibtransaction[5];
   		var mpbc_particular = cibtransaction[6];
   		var cibt_periodDate = cibtransaction[7];
   		var cibt_amount 	= cibtransaction[8];
   		$('#cibt_mpbtID').val(mpbt_particular);
		$('#cibt_mpbcID').val(mpbc_particular);

   		if(cibt_Key === "edit"){

   			var cibt_mpbtID = $('#cibt_mpbtID').children(":selected").attr("id");
			var cibt_mpbcID = $('#cibt_mpbcID').children(":selected").attr("id");
			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_masterfileQuery.php',
				data: 	{ master_key: "listofmasterfilepassbooksubcategorynoselection", cibt_mpbtID:cibt_mpbtID, cibt_mpbcID:cibt_mpbcID, },
				success: function(data){
					$('#cibt_mpbscID').empty();
					$('#cibt_mpbscID').append(data);
					$('#cibt_mpbscID').val(mpbsc_particular);
				}

			});
   			$('#cibt_id').html(cibt_id);
			$('#cibt_mpbID').val(numparticular);
			$('#cibt_particular').val(cibt_particular);
			$('#cibt_periodDate').val(cibt_periodDate);
			$('#cibt_amount').val(cibt_amount);
			$('#idmasterfilepassbookModalTitle').html('Cash-in-Bank: '+numparticular);
			$('#idmasterfilepassbookModal').modal('show');

   		}else if(cibt_Key === "remove"){

   			$('#idmasterfilepassbookModalConfirmationRemoveID').html(cibt_id);
			$('#idmasterfilepassbookModalConfirmationRemoveTitle').html(numparticular+'<br/>Subcategory: '+mpbsc_particular
																+'<br/>with the amount of '+cibt_amount);
			$('#idmasterfilepassbookModalConfirmationRemove').modal('show');

   		}
	   		
   	});


   	$('#idmasterfilepassbookModalConfirmationRemoveEvent').on('click', function(){

   		var cibt_id = $('#idmasterfilepassbookModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_cfmonitoringCashinBank.php',
			data: 	{ master_key: "idmasterfilepassbookModalConfirmationRemoveEvent", cibt_id: cibt_id },
			success: function(data){
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idmasterfilepassbookModalConfirmationRemove').modal('hide');
		        listofcashinbankTransaction();
			}

		});

   	});























   	

   	
	
	


   	

   	




   	


   	

});