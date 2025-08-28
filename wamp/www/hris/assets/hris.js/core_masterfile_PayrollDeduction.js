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

   	showlistofmasterfilededuction();

   	function showlistofmasterfilededuction() {
   		
   		var searchdeduction = $('#searchdeduction').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_PayrollDeduction.php',
			data: 	{ master_key: "showlistofmasterfilededuction", searchdeduction: searchdeduction },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#showlistofmasterfilededuction').empty();
				$('#showlistofmasterfilededuction').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#searchdeduction').on('input',function(){

		showlistofmasterfilededuction();

	});

	
	$('#idNewdeductionOutBtn').on('click', function(){

		$('#idNewdeductionOutModalTitle').html('New Deduction for OUT');
		$('#mdfo_id').html('0');
		$('#mdfo_particular').val('');
		$('#mdfo_abbreviation').val('');
		$('#mdfo_status').val('active');
		$('#idNewdeductionOutModal').modal('show');
	   		
   	});


   	$('#showlistofmasterfilededuction').on('click','a',function(){

   		var deductionOut 	= $(this).attr('id').split('*+*+*');
   		var mdfo_Key 		= deductionOut[0];
   		var mdfo_id 		= deductionOut[1];
   		var mdfo_particular = deductionOut[2];
   		var mdep_Count 		= deductionOut[3];
   		var mdfo_status 	= deductionOut[4];
   		var mdfo_privilege 	= deductionOut[5];
   		var mdfo_category 	= deductionOut[6];
   		var mdfo_abbreviation 	= deductionOut[7];
   		var mdfo_payeeID 	= deductionOut[8];
   		var employeePayee 	= deductionOut[9];
   		
   		if(mdfo_Key === "edit"){

   			$('#mdfo_id').html(mdfo_id);
			$('#idNewdeductionOutModalTitle').html('Deduction : '+mdfo_particular);
			$('#mdfo_particular').val(mdfo_particular);
			$('#mdfo_abbreviation').val(mdfo_abbreviation);
			$('#mdfo_status').val(mdfo_status);
			$('#mdfo_privilege').val(mdfo_privilege);
			$('#mdfo_category').val(mdfo_category);
		    $('#mdfo_payeeID').html(mdfo_payeeID);
			$('#searchEmployeePayee').val(employeePayee);
		    var x = document.getElementById("listofEmployeePayeeDiv");
		    x.style.display = "none";
			$('#idNewdeductionOutModal').modal('show');

   		}else if(mdfo_Key === "remove"){

   			if(mdep_Count == 0){

   				$('#idNewdeductionOutModalConfirmationRemoveID').html(mdfo_id);
				$('#idNewdeductionOutModalConfirmationRemoveTitle').html('Deduction : '+mdfo_particular);
				$('#idNewdeductionOutModalConfirmationRemove').modal('show');

   			}else{

   				$('#modalerrorhandlermessage').html('Data-Relation : sorry it is not permitted to remove!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewdeductionOutModalConfirmationRemoveEvent').on('click', function(){

   		var mdfo_id = $('#idNewdeductionOutModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_PayrollDeduction.php',
			data: 	{ master_key: "idNewdeductionOutModalConfirmationRemoveEvent", mdfo_id: mdfo_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewdeductionOutModalConfirmationRemove').modal('hide');
		        showlistofmasterfilededuction();
			}

		});

   	});




   	$('#idNewdeductionOutModalSave').on('click', function(){

   		var mdfo_id 		= $('#mdfo_id').html();
		var mdfo_particular = $('#mdfo_particular').val();
		var mdfo_status 	= $('#mdfo_status').val();
		var mdfo_privilege 	= $('#mdfo_privilege').val();
		var mdfo_category 	= $('#mdfo_category').val();
		var mdfo_abbreviation = $('#mdfo_abbreviation').val();
		var mdfo_payeeID 	= $('#mdfo_payeeID').html();

		if(mdfo_particular === "" || mdfo_status === "" || mdfo_status == null || mdfo_privilege === "" || mdfo_privilege == null || 
				mdfo_category === "" || mdfo_category == null){

			$('#modalerrorhandlermessage').html('Data-Relation : empty fields are not allowed!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			if(mdfo_category === "forout"){

				if(mdfo_payeeID == 0 || mdfo_payeeID === ""){
					$('#modalerrorhandlermessage').html('Data-Relation : empty fields are not allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;
				}else{
					$('#idNewdeductionOutModalConfirmationTitle').html('Deduction : '+mdfo_particular);
					$('#idNewdeductionOutModalConfirmation').modal('show');
				}
					
			}else{
				$('#mdfo_payeeID').html('0');
				$('#idNewdeductionOutModalConfirmationTitle').html('Deduction : '+mdfo_particular);
				$('#idNewdeductionOutModalConfirmation').modal('show');

			}
				
		}

   	});

   	$('#idNewdeductionOutModalConfirmationEvent').on('click',function(){

   		var mdfo_id 		= $('#mdfo_id').html();
		var mdfo_particular = $('#mdfo_particular').val();
		var mdfo_status 	= $('#mdfo_status').val();
		var mdfo_privilege 	= $('#mdfo_privilege').val();
		var mdfo_category 	= $('#mdfo_category').val();
		var mdfo_abbreviation = $('#mdfo_abbreviation').val();
		var mdfo_payeeID 	= $('#mdfo_payeeID').html();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_PayrollDeduction.php',
			data: 	{ master_key: "idNewdeductionOutModalConfirmationEvent", mdfo_id:mdfo_id, mdfo_category:mdfo_category, 
					mdfo_particular:mdfo_particular, mdfo_status:mdfo_status, mdfo_privilege:mdfo_privilege, 
					mdfo_abbreviation:mdfo_abbreviation, mdfo_payeeID:mdfo_payeeID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewdeductionOutModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewdeductionOutModal').modal('hide');
					showlistofmasterfilededuction();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewdeductionOutModal').modal('hide');
					showlistofmasterfilededuction();

	        	}

			}

		});
	   		
   	});


   	function listofEmployeePayee(){
		
		var searchEmployeePayee = $('#searchEmployeePayee').val();
		var x = document.getElementById("listofEmployeePayeeDiv");

		if(searchEmployeePayee === ""){

			$('#listofEmployeePayee').empty();
			x.style.display = "none";
			$('#mdfo_payeeID').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfile_PayrollDeduction.php',
		        data:{ 	master_key:"idEmployee", idSearchEmployee:searchEmployeePayee},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#listofEmployeePayee').empty();
						x.style.display = "none";
						$('#mdfo_payeeID').html('0');
					}else{
						x.style.display = "block";
						$('#listofEmployeePayee').empty();
	                	$('#listofEmployeePayee').append(data);
					}
		        	
		        }
		    });

		}
	}

	$('#searchEmployeePayee').on('input', function() {

		listofEmployeePayee();

	});


	$('#listofEmployeePayee').on('click','a',function(){

	    var idInterviewInfo = $(this).attr('id');
	    var idInterview 	= idInterviewInfo.split("*+*+*");
	    var idKey 			= idInterview[0];
	    var idEmpID 		= idInterview[1];
	    var idEmpName 		= idInterview[2];
	    var idEmpStatus 	= idInterview[3];
	    var idEmpImage 		= idInterview[4];
	    $('#searchEmployeePayee').val(idEmpName);
	    $('#mdfo_payeeID').html(idEmpID);
	    var x = document.getElementById("listofEmployeePayeeDiv");
	    x.style.display = "none";
	   
	});


   	

});