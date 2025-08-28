$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#modalerrorhandler').modal('hide');
	    	$('#dataloading').modal('hide');

	    }
   	}


   	idlistofBudgetSignatory();
   	executiveSignatory();
   	executiveCutoffDays();

   	function idlistofBudgetSignatory() {
   		
   		var idSearchCompany = $('#idSearchCompany').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_BudgetSignatory.php',
			data: 	{ master_key: "idlistofBudgetSignatory", idSearchCompany: idSearchCompany },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idlistofBudgetSignatory').empty();
				$('#idlistofBudgetSignatory').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	function executiveSignatory() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idExecutiveDepartment" },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#executiveSignatory').empty();
				$('#executiveSignatory').append(data);
			}

		});

   	}


   	function executiveCutoffDays() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idExecutiveCutoffDays" },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#executiveCutoffDays').empty();
				$('#executiveCutoffDays').append(data);
			}

		});

   	}

   	$('#idSearchCompany').on('input',function(){

		idlistofBudgetSignatory();

	});

   	$('#idlistofBudgetSignatory').on('click','a',function(){

   		var signatoryInfo 	= $(this).attr('id').split('*+*+*');
   		var signatoryKey 	= signatoryInfo[0];
   		var comp_id 		= signatoryInfo[1];
   		var comp_name 		= signatoryInfo[2];
   		var bsign_status 	= signatoryInfo[3];
   		var bsign_id 		= signatoryInfo[4];
   		var SignatoryTest 	= signatoryInfo[5];
   		var bsign_cutoff 	= signatoryInfo[6];
   		var bsign_minamount = signatoryInfo[7];

   		if(signatoryKey === "edit"){

   			$('#bsign_id').html(bsign_id);
   			$('#bsign_compID').html(comp_id);
			$('#bsign_compName').html(comp_name);
			$('#idNewBudgetSignatoryTitle').html('Company : '+comp_name);
			$('#bsign_status').val(bsign_status);
			$('#executiveSignatory').val(SignatoryTest);
			$('#executiveCutoffDays').val(bsign_cutoff);
			$('#bsign_minamount').val(bsign_minamount);
			$('#idNewBudgetSignatory').modal('show');

   		// }else if(signatoryKey === "remove"){

   		// 	if(compCount == 0){

   		// 		$('#idNewBudgetSignatoryConfirmationRemoveID').html(compID);
		// 		$('#idNewBudgetSignatoryConfirmationRemoveTitle').html('Company : '+compName);
		// 		$('#idNewBudgetSignatoryConfirmationRemove').modal('show');

   		// 	}else{

   		// 		$('#modalerrorhandlermessage').html('Data-Relation : not allowed to remove!');
		// 		$('#modalerrorhandler').modal('show');
		// 		ErrorTimer = 0;

   		// 	}

   		}
	   		
   	});

   	$('#idNewBudgetSignatorySave').on('click', function(){

   		var bsign_id 		= $('#bsign_id').html();
   		var bsign_compID 	= $('#bsign_compID').html();
   		var bsign_compName 	= $('#bsign_compName').html();
		var bsign_cutoff 	= $('#executiveCutoffDays').children(":selected").attr("id");
		var bsign_signEmpID = $('#executiveSignatory').children(":selected").attr("id");
		var bsign_status 	= $('#bsign_status').val();
		var bsign_minamount = $('#bsign_minamount').val();

		if(bsign_status === "" || bsign_status == null || bsign_signEmpID == null || bsign_cutoff == null 
				|| bsign_minamount == "" || bsign_minamount == null){

			$('#modalerrorhandlermessage').html('Data-Relation : please complete the details');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewBudgetSignatoryConfirmationTitle').html('Company : '+bsign_compName);
			$('#idNewBudgetSignatoryConfirmation').modal('show');

		}

   	});

   	$('#idNewBudgetSignatoryConfirmationEvent').on('click',function(){

   		var bsign_id 		= $('#bsign_id').html();
   		var bsign_compID 	= $('#bsign_compID').html();
   		var bsign_compName 	= $('#bsign_compName').html();
		var bsign_cutoff 	= $('#executiveCutoffDays').children(":selected").attr("id");
		var bsign_signEmpID = $('#executiveSignatory').children(":selected").attr("id");
		var bsign_status 	= $('#bsign_status').val();
		var bsign_minamount = $('#bsign_minamount').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_BudgetSignatory.php',
			data: 	{ master_key: "idNewBudgetSignatoryConfirmationEvent", bsign_id:bsign_id, bsign_compID:bsign_compID, bsign_cutoff:bsign_cutoff, 
					bsign_signEmpID:bsign_signEmpID, bsign_status:bsign_status, bsign_minamount:bsign_minamount},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewBudgetSignatoryConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewBudgetSignatory').modal('hide');
					idlistofBudgetSignatory();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : Duplicate not Allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewBudgetSignatory').modal('hide');
					idlistofBudgetSignatory();

	        	}

			}

		});
	   		
   	});





























   	

	
	// $('#idNewCompanyButton').on('click', function(){

	// 	executiveSignatory();
   	// 	$('#bsign_id').html('0');
	// 	$('#idNewBudgetSignatoryTitle').html('New Company');
	// 	// $('#bsign_name').val('');
	// 	$('#bsign_status').val('active');
	// 	$('#idNewBudgetSignatory').modal('show');
	   		
   	// });


   	

   	$('#idNewBudgetSignatoryConfirmationRemoveEvent').on('click', function(){

   		var bsign_id = $('#idNewBudgetSignatoryConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_BudgetSignatory.php',
			data: 	{ master_key: "idNewBudgetSignatoryConfirmationRemoveEvent", bsign_id: bsign_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewBudgetSignatoryConfirmationRemove').modal('hide');
		        idlistofBudgetSignatory();
			}

		});

   	});




   	

   	


   	











   	

});