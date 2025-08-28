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
	    	$('#idConfirmationRemove').modal('hide');
	    }
   	}

   	idEmployeelastpPaylist();

   	function idEmployeelastpPaylist(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_clearedLastpay.php',
	        data:{ 	master_key:"idEmployeelastpPaylist", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idEmployeelastpPaylist').empty();
                $('#idEmployeelastpPaylist').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}

	$('#idEmployeelastpPaylist').on('click','a',function(){

	    var idemplastpaysplit 	= $(this).attr('id');
	    var idemplastpay 		= idemplastpaysplit.split("*+*+*");
	    var idemplastpayKey 	= idemplastpay[0];
	    var elp_id				= idemplastpay[1];
	    var elp_periodDate 		= idemplastpay[2];
	    var elp_totalAmount		= idemplastpay[3];
	    var elp_totalDeduction	= idemplastpay[4];
	    var elp_EmpIDFirst 		= idemplastpay[5];
	    var memployeeNameFirst 	= idemplastpay[6];
	    var elp_EmpIDSecond 	= idemplastpay[7];
	    var memployeeNameSecond = idemplastpay[8];
	    var elp_sssNumber 		= idemplastpay[9];
	    var elp_EmpID			= idemplastpay[10];
	    var elp_totalAmountWrd 	= idemplastpay[11];
	    var elp_totalDeductionWrd	= idemplastpay[12];
	    var elp_periodDateExt	= idemplastpay[13];
	    var exitcompanyName		= idemplastpay[14];
	    
	    var config_category 	= $('#config_category').html();
	    var compName 			= $('#compName').html();
	    var idEmpFullName 		= $('#idEmpFullName').html();
	    var currentAddress 		= $('#currentAddress').html();

	    if(idemplastpayKey === "edit"){

	    	$('#elp_id').html(elp_id);
	    	$('#elp_periodDate').val(elp_periodDate);
	    	$('#elp_totalAmount').val(elp_totalAmount);
	    	$('#elp_totalDeduction').val(elp_totalDeduction);
	    	$('#elp_EmpIDFirst').html(elp_EmpIDFirst);
	    	$('#idEmployeeHRSearchFirst').val(memployeeNameFirst);
	    	$('#elp_EmpIDSecond').html(elp_EmpIDSecond);
	    	$('#idEmployeeHRSearchSecond').val(memployeeNameSecond);
	    	$('#elp_sssNumber').val(elp_sssNumber);
	    	$('#idEmployeelastpPayModalTitle').html("Alter Waiver & Quitclaim ("+elp_periodDate+")");

			var x = document.getElementById("idEmployeeHRFirstDivision");
	   		x.style.display = "none";
	   		var y = document.getElementById("idEmployeeHRSecondDivision");
	   		y.style.display = "none";
	    	$('#idEmployeelastpPayModal').modal('show');

	    }else if(idemplastpayKey === "remove"){

	    	$('#idEmployeelastpPayModalRemoveID').html(elp_id);
		    $('#idEmployeelastpPayModalRemoveTitle').html("Waiver & Quitclaim last "+elp_periodDate+", Force Deletion is Ready");
		    $('#idEmployeelastpPayModalRemove').modal('show');

		    
	    }else if(idemplastpayKey === "printwaiver"){

	    	var mes_particular = $('#idEmploymentStatusParticular').html();
	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_clearedLastpay.php',
		        data:{ 	master_key:"idEmployeelastpPaylistprint", elp_id:elp_id, elp_periodDate:elp_periodDate, elp_totalAmount:elp_totalAmount, 
		        		elp_totalDeduction:elp_totalDeduction, elp_EmpIDFirst:elp_EmpIDFirst, memployeeNameFirst:memployeeNameFirst, 
		        		elp_EmpIDSecond:elp_EmpIDSecond, memployeeNameSecond:memployeeNameSecond, elp_sssNumber:elp_sssNumber, elp_EmpID:elp_EmpID, 
		        		exitcompanyName:exitcompanyName, idEmpFullName:idEmpFullName, elp_totalAmountWrd:elp_totalAmountWrd, 
		        		elp_totalDeductionWrd:elp_totalDeductionWrd, elp_periodDateExt:elp_periodDateExt, currentAddress:currentAddress },
		        success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printemploymentInactiveWaiver.php", "_blank");
						
				}

			});

	    }else if(idemplastpayKey === "printauthority"){

	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_clearedLastpay.php',
		        data:{ 	master_key:"idEmployeelastpPaylistprint", elp_id:elp_id, elp_periodDate:elp_periodDate, elp_totalAmount:elp_totalAmount, 
		        		elp_totalDeduction:elp_totalDeduction, elp_EmpIDFirst:elp_EmpIDFirst, memployeeNameFirst:memployeeNameFirst, 
		        		elp_EmpIDSecond:elp_EmpIDSecond, memployeeNameSecond:memployeeNameSecond, elp_sssNumber:elp_sssNumber, elp_EmpID:elp_EmpID, 
		        		compName:compName, idEmpFullName:idEmpFullName, elp_totalAmountWrd:elp_totalAmountWrd, elp_totalDeductionWrd:elp_totalDeductionWrd, 
		        		elp_periodDateExt:elp_periodDateExt, currentAddress:currentAddress },
		        success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printemploymentInactiveAuthorityConsent.php", "_blank");
						
				}

			});

	    }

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
	    $('#elp_sssNumber').val(idsssNumber);
	    $('#idEmpFullName').html(idEmpName);
	    var x = document.getElementById("idEmployeeInactiveDivision");
	    x.style.display = "none";
	    idEmployeelastpPaylist();

	});

	

	//  ----------- Start Search Employee Here First Witness ---------------

		$('#idEmployeeHRSearchFirst').on('input', function() {

			idEmployeeHRFirst();

		});

		$('#idEmployeeHRFirst').on('click','a',function(){

		    var idInterviewInfo = $(this).attr('id');
		    var idInterview 	= idInterviewInfo.split("*+*+*");
		    var idKey 			= idInterview[0];
		    var idEmpID 		= idInterview[1];
		    var idEmpName 		= idInterview[2];
		    var idEmpStatus 	= idInterview[3];
		    var idEmpImage 		= idInterview[4];
		    $('#idEmployeeHRSearchFirst').val(idEmpName);
		    $('#elp_EmpIDFirst').html(idEmpID);
		    var x = document.getElementById("idEmployeeHRFirstDivision");
		    x.style.display = "none";
		   
		});

		function idEmployeeHRFirst(){
			
			var idEmployeeHRSearchFirst = $('#idEmployeeHRSearchFirst').val();
			var x = document.getElementById("idEmployeeHRFirstDivision");

			if(idEmployeeHRSearchFirst === ""){

				$('#idEmployeeHRFirst').empty();
				x.style.display = "none";
				$('#elp_EmpIDFirst').html('0');

			}else{

				$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_masterfileQuery.php',
			        data:{ 	master_key:"idSearchEmployeeNameHREmpID", idsearchEmployee:idEmployeeHRSearchFirst },
			        success: function(data) {
			        	// alert(data);
			        	// console.log(data);
						if(data == 0){
							$('#idEmployeeHRFirst').empty();
							x.style.display = "none";
							$('#elp_EmpIDFirst').html('0');
						}else{
							x.style.display = "block";
							$('#idEmployeeHRFirst').empty();
		                	$('#idEmployeeHRFirst').append(data);
						}
			        	
			        }
			    });
			}
		}


		$('#idEmployeeHRSearchSecond').on('input', function() {

			idEmployeeHRSecond();

		});

		$('#idEmployeeHRSecond').on('click','a',function(){

		    var idInterviewInfo = $(this).attr('id');
		    var idInterview 	= idInterviewInfo.split("*+*+*");
		    var idKey 			= idInterview[0];
		    var idEmpID 		= idInterview[1];
		    var idEmpName 		= idInterview[2];
		    var idEmpStatus 	= idInterview[3];
		    var idEmpImage 		= idInterview[4];
		    $('#idEmployeeHRSearchSecond').val(idEmpName);
		    $('#elp_EmpIDSecond').html(idEmpID);
		    var x = document.getElementById("idEmployeeHRSecondDivision");
		    x.style.display = "none";
		   
		});

		function idEmployeeHRSecond(){
			
			var idEmployeeHRSearchSecond = $('#idEmployeeHRSearchSecond').val();
			var x = document.getElementById("idEmployeeHRSecondDivision");

			if(idEmployeeHRSearchSecond === ""){

				$('#idEmployeeHRSecond').empty();
				x.style.display = "none";
				$('#elp_EmpIDSecond').html('0');

			}else{

				$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_masterfileQuery.php',
			        data:{ 	master_key:"idSearchEmployeeNameHREmpID", idsearchEmployee:idEmployeeHRSearchSecond },
			        success: function(data) {
			        	// alert(data);
			        	// console.log(data);
						if(data == 0){
							$('#idEmployeeHRSecond').empty();
							x.style.display = "none";
							$('#elp_EmpIDSecond').html('0');
						}else{
							x.style.display = "block";
							$('#idEmployeeHRSecond').empty();
		                	$('#idEmployeeHRSecond').append(data);
						}
			        	
			        }
			    });
			}
		}

	//  ----------- End of Search Employee Here First Witness ---------------


	$('#idEmployeelastpPayBtn').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
		var EmpWSParticular = $('#idEmploymentWorkStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#elp_id').html('0');
			$('#elp_totalDeduction').val('');
			$('#elp_totalAmount').val('');
			$('#idEmployeelastpPayModalTitle').html("New Waiver & Quitclaim ("+EmpParticular+")");
			$('#idEmployeelastpPayModal').modal('show');
			
		}

	});

	$('#idEmployeelastpPayModalSave').on('click',function(){

		var elp_id 				= $('#elp_id').html();
		var elp_EmpID 			= $('#EmpID').html();
		var elp_periodDate 		= $('#elp_periodDate').val();
		var elp_totalAmount 	= $('#elp_totalAmount').val();
		var elp_totalDeduction 	= $('#elp_totalDeduction').val();
		var elp_EmpIDFirst 		= $('#elp_EmpIDFirst').html();
		var elp_EmpIDSecond 	= $('#elp_EmpIDSecond').html();
		var elp_sssNumber 		= $('#elp_sssNumber').val();

		if(elp_periodDate === ""  || elp_sssNumber === "" || elp_EmpIDFirst == null || elp_EmpIDFirst == 0  || 
				elp_EmpIDSecond == null || elp_EmpIDSecond == 0 || elp_totalAmount == 0 || elp_totalAmount == null || 
					elp_totalDeduction === "" || elp_EmpID == 0){

			$('#idErrorMessage').html('Data-Relation : Please complete the Required Information!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idEmployeelastpPayModalConfirmationTitle').html('Last Pay: '+elp_totalAmount+' & Deduction: '+elp_totalDeduction+'<br/>w/ SSS#'+
															elp_sssNumber+' is Ready');
			$('#idEmployeelastpPayModalConfirmation').modal('show');

		}

	});

	$('#idEmployeelastpPayModalConfirmationEvent').on('click',function(){

		var elp_id 				= $('#elp_id').html();
		var elp_EmpID 			= $('#EmpID').html();
		var pdTempStart     	= new Date($('#elp_periodDate').val());
        var getmonthStart   	= pdTempStart.getMonth() + 1;
        var elp_periodDate  	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
		var elp_totalAmount 	= $('#elp_totalAmount').val();
		var elp_totalDeduction 	= $('#elp_totalDeduction').val();
		var elp_EmpIDFirst 		= $('#elp_EmpIDFirst').html();
		var elp_EmpIDSecond 	= $('#elp_EmpIDSecond').html();
		var elp_sssNumber 		= $('#elp_sssNumber').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_clearedLastpay.php',
	        data:{ 	master_key:"idEmployeelastpPayModalConfirmationEvent", elp_id:elp_id, elp_EmpID:elp_EmpID, elp_periodDate:elp_periodDate, 
	        		elp_totalAmount:elp_totalAmount, elp_totalDeduction:elp_totalDeduction, elp_EmpIDFirst:elp_EmpIDFirst, 
	        		elp_EmpIDSecond:elp_EmpIDSecond, elp_sssNumber:elp_sssNumber, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idEmployeelastpPayModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idEmployeelastpPayModal').modal('hide');
					idEmployeelastpPaylist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idEmployeelastpPayModal').modal('hide');
					idEmployeelastpPaylist();

	        	}

	        }
	    });

	});


	

	$('#idEmployeelastpPayModalRemoveEvent').on('click',function(){

		var elp_id = $('#idEmployeelastpPayModalRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_clearedLastpay.php',
	        data:{ 	master_key:"idEmployeelastpPayModalRemoveEvent", elp_id:elp_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idEmployeelastpPayModalRemove').modal('hide');
		        idEmployeelastpPaylist();
	        }
	    });

	});


});