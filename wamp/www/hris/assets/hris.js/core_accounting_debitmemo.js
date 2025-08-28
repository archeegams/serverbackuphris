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
	    	$('#idConfirmationRemove').modal('hide');
	    }
   	}

   	// showlistofmasterfiledebitmemo();
   	listofmasterfileYears();

   	function listofmasterfileYears(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfileYears" },
	        success: function(data) {
	        	$('#listofmasterfileYears').empty();
                $('#listofmasterfileYears').append(data);
	        }
	    });

	}

	$('#listofmasterfileYears').change(function(){
		var idTodayYear = $('#listofmasterfileYears').val();
		$('#idTodayYear').html(idTodayYear);
		showlistofmasterfiledebitmemo();
	});

   	function idEmployeeInactivelist(){
		
		var idEmployeeInactiveSearch = $('#idEmployeeInactiveSearch').val();
		var x = document.getElementById("idEmployeeInactiveDivision");
		if(idEmployeeInactiveSearch === ""){

			$('#idEmployeeInactivelist').empty();
			x.style.display = "none";
			$('#EmpID').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"idEmployeeInactive", idEmployeeInactiveSearch:idEmployeeInactiveSearch},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                if(data == 0){
						$('#idEmployeeInactivelist').empty();
						x.style.display = "none";
						$('#EmpID').html('0');
					}else{
						x.style.display = "block";
						$('#idEmployeeInactivelist').empty();
	                	$('#idEmployeeInactivelist').append(data);
	                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
					}

		        }
		    });

		}
	}

	$('#idEmployeeInactiveSearch').on('input', function() {

		idEmployeeInactivelist();

	});

	$('#idEmployeeInactivelist').on('click','a',function(){

	    var idEmployeeInfo 	= $(this).attr('id');
	    var idEmployee 		= idEmployeeInfo.split("*+*+*");
	    var idKey 			= idEmployee[0];
	    var idEmpID 		= idEmployee[1];
	    var idEmpName 		= idEmployee[2];
	    var idEmpWorkStatus = idEmployee[3];
	    var imagesource 	= idEmployee[4];
	    var idEmpPosition	= idEmployee[5];
	    var idEmpStatus		= idEmployee[6];
	    var idEmpCompanyID	= idEmployee[7];
	    var EmpAppID		= idEmployee[8];
	    var mes_particular	= idEmployee[9];
	    var compName		= idEmployee[10];
	    var idsssNumber		= idEmployee[12];
	    var currentAddress 	= idEmployee[13];
	    var branch_id 		= idEmployee[14];

	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID);
	    $('#EmpAppID').html(EmpAppID);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-info ms-1"></i></h5>');
	    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
	    $('#idEmpCompanyID').html(idEmpCompanyID);
	    $('#idEmploymentWorkStatusParticular').html(idEmpWorkStatus);
	    $('#coe_posName').html(idEmpPosition);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#idEmployeeInactiveSearch').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#currentAddress').html(currentAddress);
	    $('#compName').html(compName);
	    $('#idEmpFullName').html(idEmpName);
	    $('#branch_id').html(branch_id);
	    
	    var x = document.getElementById("idEmployeeInactiveDivision");
	    x.style.display = "none";
	    showlistofmasterfiledebitmemo();

	});

   	function showlistofmasterfiledebitmemo(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		var idTodayYear = $('#idTodayYear').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_accounting_debitmemo.php',
	        data:{ 	master_key:"showlistofmasterfiledebitmemo", EmpID:EmpID, EmpAppID:EmpAppID, idTodayYear:idTodayYear },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showlistofmasterfiledebitmemo').empty();
                $('#showlistofmasterfiledebitmemo').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}

	$('#showlistofmasterfiledebitmemo').on('click','a',function(){

	    var arrtdebitmemo 	= $(this).attr('id');
	    var arrdebitmemo 	= arrtdebitmemo.split("*+*+*");
	    var dbm_Key 		= arrdebitmemo[0];
	    var dbm_id			= arrdebitmemo[1];
	    var dbm_memoNumber 	= arrdebitmemo[2];
	    var dbm_particular	= arrdebitmemo[3];
	    var dbm_periodDate	= arrdebitmemo[4];
	    var dbm_amount 		= arrdebitmemo[5];
	    var historycount 	= arrdebitmemo[6];
	    var config_category = $('#config_category').html();
	    var compName 		= $('#compName').html();
	    var idEmpFullName 	= $('#idEmpFullName').html();
	    var currentAddress 	= $('#currentAddress').html();
	    if(dbm_Key === "edit"){

	    	$('#dbm_id').html(dbm_id);
	    	$('#dbm_memoNumber').val(dbm_memoNumber);
	    	$('#dbm_particular').val(dbm_particular);
	    	$('#dbm_periodDate').val(dbm_periodDate);
	    	$('#dbm_amount').val(dbm_amount);
	    	$('#idAcctgDebitMemoModalTitle').html("Alter Debit Memo ("+dbm_memoNumber+")");
	    	$('#idAcctgDebitMemoModal').modal('show');

	    }else if(dbm_Key === "remove"){

	    	$('#idAcctgDebitMemoModalRemoveID').html(dbm_id);
		    $('#idAcctgDebitMemoModalRemoveTitle').html('Debit Memo #: '+dbm_memoNumber+' & Deduction: '+dbm_amount+'<br/>Under '+
															idEmpFullName+', Force Deletion is Ready');
		    $('#idAcctgDebitMemoModalRemove').modal('show');


	    }else if(dbm_Key === "print"){

	    	$('#modalerrorhandlermessage').html('Data-Relation : Sorry, we are currently working on the print feature. We will get back to you soon.');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

	    	// $.ajax({
	        // 	type: 	'POST',
		    //     url: 	'../assets/hris.php/core_accounting_debitmemo.php',
		    //     data:{ 	master_key:"showlistofmasterfiledebitmemoprint", dbm_id:dbm_id, dbm_periodDate:dbm_periodDate, dbm_amount:dbm_amount, 
		    //     		dbm_particular:dbm_particular, dbm_EmpIDFirst:dbm_EmpIDFirst, memployeeNameFirst:memployeeNameFirst, 
		    //     		dbm_EmpIDSecond:dbm_EmpIDSecond, memployeeNameSecond:memployeeNameSecond, dbm_memoNumber:dbm_memoNumber, dbm_EmpID:dbm_EmpID, 
		    //     		compName:compName, idEmpFullName:idEmpFullName, dbm_amountWrd:dbm_amountWrd, dbm_particularWrd:dbm_particularWrd, 
		    //     		dbm_periodDateExt:dbm_periodDateExt, currentAddress:currentAddress },
		    //     success: function(data){
			// 		// alert(data);
			// 		// console.log(data);
			// 		window.open( "../reports/printemploymentInactiveAuthorityConsent.php", "_blank");
						
			// 	}
			// });

	    }

	});



	$('#idDebitMemoNewBtn').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
		var EmpWSParticular = $('#idEmploymentWorkStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : please select employee');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#dbm_id').html('0');
			$('#dbm_particular').val('');
			$('#dbm_amount').val('');
			$('#dbm_memoNumber').val('');
			$('#idAcctgDebitMemoModalTitle').html("New Debit Memo ("+EmpParticular+")");
			$('#idAcctgDebitMemoModal').modal('show');
			
		}

	});

	$('#idAcctgDebitMemoModalSave').on('click',function(){

		var idEmpFullName 	= $('#idEmpFullName').html();
		var dbm_id 			= $('#dbm_id').html();
		var dbm_EmpID 		= $('#EmpID').html();
		var dbm_branchID 	= $('#branch_id').html();
		var dbm_periodDate 	= $('#dbm_periodDate').val();
		var dbm_memoNumber 	= $('#dbm_memoNumber').val();
		var dbm_particular 	= $('#dbm_particular').val();
		var dbm_amount 		= $('#dbm_amount').val();

		if(dbm_periodDate === ""  || dbm_memoNumber === "" || dbm_particular == null || dbm_amount == 0 || dbm_amount == null || dbm_EmpID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : please complete the requirements');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idAcctgDebitMemoModalConfirmationTitle').html('Debit Memo #: '+dbm_memoNumber+' & Deduction: '+dbm_amount+'<br/>Under '+
															idEmpFullName+' is Ready');
			$('#idAcctgDebitMemoModalConfirmation').modal('show');

		}

	});

	$('#idAcctgDebitMemoModalConfirmationEvent').on('click',function(){

		var dbm_id 			= $('#dbm_id').html();
		var dbm_EmpID 		= $('#EmpID').html();
		var dbm_branchID 	= $('#branch_id').html();
		var pdTempStart     = new Date($('#dbm_periodDate').val());
        var getmonthStart   = pdTempStart.getMonth() + 1;
        var dbm_periodDate  = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
		var dbm_memoNumber 	= $('#dbm_memoNumber').val();
		var dbm_particular 	= $('#dbm_particular').val();
		var dbm_amount 		= $('#dbm_amount').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_accounting_debitmemo.php',
	        data:{ 	master_key:"idAcctgDebitMemoModalConfirmationEvent", dbm_id:dbm_id, dbm_EmpID:dbm_EmpID, dbm_branchID:dbm_branchID, 
	        		dbm_periodDate:dbm_periodDate, dbm_memoNumber:dbm_memoNumber, dbm_particular:dbm_particular, dbm_amount:dbm_amount, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idAcctgDebitMemoModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idAcctgDebitMemoModal').modal('hide');
					showlistofmasterfiledebitmemo();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

				}else if(data === "alteredpayroll"){
					$('#idAcctgDebitMemoModal').modal('hide');
	        		$('#modalerrorhandlermessage').html('Data-Relation : Apologies, but the debit memo is currently in ongoing status. '+
	        								'Please reach out to payroll for any adjustments.');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = -1;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idAcctgDebitMemoModal').modal('hide');
					showlistofmasterfiledebitmemo();

	        	}

	        }
	    });

	});

	$('#idAcctgDebitMemoModalRemoveEvent').on('click',function(){

		var dbm_id = $('#idAcctgDebitMemoModalRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_accounting_debitmemo.php',
	        data:{ 	master_key:"idAcctgDebitMemoModalRemoveEvent", dbm_id:dbm_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Deleted');
					$('#dataloading').modal('show');
			        $('#idAcctgDebitMemoModalRemove').modal('hide');
			        showlistofmasterfiledebitmemo();

				}else if(data === "alteredpayroll"){
					$('#idAcctgDebitMemoModalRemove').modal('hide');
	        		$('#modalerrorhandlermessage').html('Data-Relation : Apologies, but the debit memo is currently in ongoing status. '+
	        								'Please reach out to payroll for any adjustments.');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = -1;

	        	}
		        
	        }
	    });

	});


});