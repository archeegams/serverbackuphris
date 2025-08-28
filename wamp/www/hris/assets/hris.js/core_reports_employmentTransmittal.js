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

	idMonthName();
	idYear();

	function idMonthName(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idMonthName", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idMonthStart').empty();
                $('#idMonthStart').append(data);
                $('#idMonthEnd').empty();
                $('#idMonthEnd').append(data);
	        }
	    });

	}

	function idYear(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idYear", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idYear').empty();
                $('#idYear').append(data);
	        }
	    });

	}


   	function listofEmploymentTransmittal() {

   		var idCompany 		= $('#idCompany').children(":selected").attr("id");
   		var idCompanyName 	= $('#idCompany').val();
   		var idMonthStart 	= $('#idMonthStart').children(":selected").attr("id");
   		var idMonthEnd 		= $('#idMonthEnd').children(":selected").attr("id");
   		var idYear 			= $('#idYear').val();

   		if(idCompany == 0){

   			ErrorTimer = 0;
   			$('#idErrorMessage').html("Data-Relation : Please Select Company!");
			$('#idErrorModal').modal('show');

   		}else{

   			$('#dataloading').modal('show');

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_reports_employmentstatus.php',
				data: 	{ master_key: "listofEmploymentTransmittal", idCompany:idCompany, idMonthStart:idMonthStart, 
						idMonthEnd:idMonthEnd, idYear:idYear, idCompanyName:idCompanyName},
				success: function(data){
					// alert(data);
					// console.log(data);
					$('#listofEmploymentTransmittal').empty();
					$('#listofEmploymentTransmittal').append(data);
					$('[data-bs-toggle="tooltip"]').tooltip("hide");
					ErrorTimer = 0;
				}

			});
   		}

   	}

   	$('#generateEmpStatus').on('click', function(){

	    listofEmploymentTransmittal();

	});



   	$('#idnewtransmittal').on('click', function(){

		executiveSignatory();
   		$('#bsign_id').html('0');
		$('#idnewTransmittalModalTitle').html('New Company');
		// $('#bsign_name').val('');
		$('#bsign_status').val('active');
		$('#idnewTransmittalModal').modal('show');
	   		
   	});
   	












   	// idlistofBudgetSignatory();
   	// executiveSignatory();
   	// executiveCutoffDays();

   	function idlistofBudgetSignatory() {
   		
   		var idSearchCompany = $('#idSearchCompany').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_reports_employmentTransmittal.php',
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

   		if(signatoryKey === "edit"){

   			$('#bsign_id').html(bsign_id);
   			$('#bsign_compID').html(comp_id);
			$('#bsign_compName').html(comp_name);
			$('#idnewTransmittalModalTitle').html('Company : '+comp_name);
			$('#bsign_status').val(bsign_status);
			$('#executiveSignatory').val(SignatoryTest);
			$('#executiveCutoffDays').val(bsign_cutoff);
			$('#idnewTransmittalModal').modal('show');

   		// }else if(signatoryKey === "remove"){

   		// 	if(compCount == 0){

   		// 		$('#idnewTransmittalModalConfirmationRemoveID').html(compID);
		// 		$('#idnewTransmittalModalConfirmationRemoveTitle').html('Company : '+compName);
		// 		$('#idnewTransmittalModalConfirmationRemove').modal('show');

   		// 	}else{

   		// 		$('#idErrorMessage').html('Data-Relation : not allowed to remove!');
		// 		$('#idErrorModal').modal('show');
		// 		ErrorTimer = 0;

   		// 	}

   		}
	   		
   	});

   	$('#idnewTransmittalModalSave').on('click', function(){

   		var bsign_id 		= $('#bsign_id').html();
   		var bsign_compID 	= $('#bsign_compID').html();
   		var bsign_compName 	= $('#bsign_compName').html();
		var bsign_cutoff 	= $('#executiveCutoffDays').children(":selected").attr("id");
		var bsign_signEmpID = $('#executiveSignatory').children(":selected").attr("id");
		var bsign_status 	= $('#bsign_status').val();

		if(bsign_status === "" || bsign_status == null || bsign_signEmpID == null || bsign_signEmpID == 0 || bsign_cutoff == null){

			$('#idErrorMessage').html('Data-Relation : empty field are not allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idnewTransmittalModalConfirmationTitle').html('Company : '+bsign_compName);
			$('#idnewTransmittalModalConfirmation').modal('show');

		}

   	});

   	$('#idnewTransmittalModalConfirmationEvent').on('click',function(){

   		var bsign_id 		= $('#bsign_id').html();
   		var bsign_compID 	= $('#bsign_compID').html();
   		var bsign_compName 	= $('#bsign_compName').html();
		var bsign_cutoff 	= $('#executiveCutoffDays').children(":selected").attr("id");
		var bsign_signEmpID = $('#executiveSignatory').children(":selected").attr("id");
		var bsign_status 	= $('#bsign_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_reports_employmentTransmittal.php',
			data: 	{ master_key: "idnewTransmittalModalConfirmationEvent", bsign_id:bsign_id, bsign_compID:bsign_compID, 
					bsign_cutoff:bsign_cutoff, bsign_signEmpID:bsign_signEmpID, bsign_status:bsign_status, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idnewTransmittalModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idnewTransmittalModal').modal('hide');
					idlistofBudgetSignatory();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idnewTransmittalModal').modal('hide');
					idlistofBudgetSignatory();

	        	}

			}

		});
	   		
   	});





























   	

	
	


   	

   	$('#idnewTransmittalModalConfirmationRemoveEvent').on('click', function(){

   		var bsign_id = $('#idnewTransmittalModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_reports_employmentTransmittal.php',
			data: 	{ master_key: "idnewTransmittalModalConfirmationRemoveEvent", bsign_id: bsign_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idnewTransmittalModalConfirmationRemove').modal('hide');
		        idlistofBudgetSignatory();
			}

		});

   	});




   	

   	


   	











   	

});