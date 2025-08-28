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

   	employmentcertificate();

   	function idCertificateCategoryList(){

   		var mes_particular = $('#idEmploymentStatusParticular').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_certificate.php',
	        data:{ 	master_key:"idCertificateCategoryList", mes_particular:mes_particular },
	        success: function(data) {
	        	$('#coe_mccID').empty();
                $('#coe_mccID').append(data);
	        }
	    });

	}

	function getEmployee(){
		
		var idSearchEmployee = $('#idSearchEmployee').val();
		var x = document.getElementById("idSearchEmployeeDiv");
		if(idSearchEmployee === ""){

			$('#getEmployee').empty();
			x.style.display = "none";
			$('#EmpID').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"getEmployee", searchemployee:idSearchEmployee},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                if(data == 0){
						$('#getEmployee').empty();
						x.style.display = "none";
						$('#EmpID').html('0');
					}else{
						x.style.display = "block";
						$('#getEmployee').empty();
	                	$('#getEmployee').append(data);
	                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
					}

		        }
		    });

		}
	}


	$('#coe_mccID').change(function(){

		var getempStatus 	= $('#idEmploymentStatusParticular').html();
		var coe_mccID 		= $(this).children(":selected").attr("id");

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_certificate.php',
	        data:{ 	master_key:"idInitialPurpose", coe_mccID:coe_mccID },
	        success: function(data) {
	        	$('#coe_purpose').val(data);
	        }
	    });
		
		
	});

	$('#idSearchEmployee').on('input', function() {

		getEmployee();

	});

	$('#getEmployee').on('click','a',function(){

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
	    var compID			= idEmployee[12];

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
	    $('#idSearchEmployee').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#compName').html(compName);
	    $('#compID').html(compID);
	    var x = document.getElementById("idSearchEmployeeDiv");
	    x.style.display = "none";
	    employmentcertificate();

	  	// empd_mdepID();

	});

	function employmentcertificate(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_certificate.php',
	        data:{ 	master_key:"employmentcertificate", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#employmentcertificate').empty();
                $('#employmentcertificate').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                idCertificateCategoryList();
                ErrorTimer = 0;
	        }
	    });

	}

	//  ----------- Start Search Employee Here ---------------

		$('#idsearchEmployee').on('input', function() {

			idSearchEmployeeName();

		});

		$('#idSearchEmployeeName').on('click','a',function(){

		    var idInterviewInfo = $(this).attr('id');
		    var idInterview 	= idInterviewInfo.split("*+*+*");
		    var idKey 			= idInterview[0];
		    var idEmpID 		= idInterview[1];
		    var idEmpName 		= idInterview[2];
		    var idEmpStatus 	= idInterview[3];
		    var idEmpImage 		= idInterview[4];
		    $('#idsearchEmployee').val(idEmpName);
		    $('#idSearchEmployeeID').html(idEmpID);
		    var x = document.getElementById("idSearchEmployeeNameDiv");
		    x.style.display = "none";
		   
		});

		function idSearchEmployeeName(){
			
			var idsearchEmployee = $('#idsearchEmployee').val();
			var x = document.getElementById("idSearchEmployeeNameDiv");

			if(idsearchEmployee === ""){

				$('#idSearchEmployeeName').empty();
				x.style.display = "none";
				$('#idSearchEmployeeID').html('0');

			}else{

				$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_masterfileQuery.php',
			        data:{ 	master_key:"idSearchEmployeeNameHR", idsearchEmployee:idsearchEmployee},
			        success: function(data) {
			        	// alert(data);
			        	// console.log(data);
						if(data == 0){
							$('#idSearchEmployeeName').empty();
							x.style.display = "none";
							$('#idSearchEmployeeID').html('0');
						}else{
							x.style.display = "block";
							$('#idSearchEmployeeName').empty();
		                	$('#idSearchEmployeeName').append(data);
						}
			        	
			        }
			    });
			}
		}

	//  ----------- End of Search Employee Here ---------------


	$('#btnNewEmpCertificate').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
		var EmpWSParticular = $('#idEmploymentWorkStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		// }else if(EmpWSParticular != "Regular"){

		// 	$('#idErrorMessage').html('Data-Relation : Certificate is for Regular Employee Only!');
		// 	$('#idErrorModal').modal('show');
		// 	ErrorTimer = 0;

		}else{

			$('#coe_id').html('0');
			$('#coe_purpose').val('');
			$('#idsearchEmployee').val('');
			$('#idSearchEmployeeID').html('0');
			$('#coe_appID').html(EmpAppID);
			$('#coe_mccID').val('Select Certificate Category');
			$('#modalemploymentcertificateTitle').html("New Request Certificate ("+EmpParticular+")");
			$('#modalemploymentcertificate').modal('show');
			
		}

	});

	$('#modalemploymentcertificateSave').on('click',function(){

		var coe_id 				= $('#coe_id').html();
		var coe_appID 			= $('#coe_appID').html();
		var coe_mccID 			= $('#coe_mccID').children(":selected").attr("id");
		var coe_mccIDDetails 	= $('#coe_mccID').val();
		var coe_purpose 		= $('#coe_purpose').val();
		var idSearchEmployeeID 	= $('#idSearchEmployeeID').html();
		var coe_posName 		= $('#coe_posName').html();

		if(coe_posName === ""){

			$('#idErrorMessage').html('Data-Relation : No Designation Found!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else if(coe_purpose === "" 
				|| idSearchEmployeeID == null 
					|| coe_mccID == 0 || coe_mccID == null 
						|| idSearchEmployeeID == 0){

			$('#idErrorMessage').html('Data-Relation : Please complete the Required Information!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modalemploymentcertificateConfirmationTitle').html('Certificate : '+coe_mccIDDetails+' is Ready');
			$('#modalemploymentcertificateConfirmation').modal('show');

		}

	});

	$('#modalemploymentcertificateConfirmationEvent').on('click',function(){

		var EmpID 				= $('#idEmpID').html();
		var EmpAppID 			= $('#EmpAppID').html();
		var coe_id 				= $('#coe_id').html();
		var coe_appID 			= $('#coe_appID').html();
		var coe_mccID 			= $('#coe_mccID').children(":selected").attr("id");
		var coe_mccIDDetails 	= $('#coe_mccID').val();
		var coe_purpose 		= $('#coe_purpose').val();
		var idSearchEmployeeID 	= $('#idSearchEmployeeID').html();
		var coe_posName 		= $('#coe_posName').html();
		var compName 			= $('#compName').html();
		var compID 				= $('#compID').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_certificate.php',
	        data:{ 	master_key:"modalemploymentcertificateConfirmationEvent", coe_id:coe_id, coe_appID:coe_appID, coe_mccID:coe_mccID, 
	        		coe_purpose:coe_purpose, idSearchEmployeeID:idSearchEmployeeID, EmpAppID:EmpAppID, coe_posName:coe_posName, 
	        		compName:compName, EmpID:EmpID, compID:compID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalemploymentcertificateConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#modalemploymentcertificate').modal('hide');
					employmentcertificate();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modalemploymentcertificate').modal('hide');
					employmentcertificate();

	        	}

	        }
	    });

	});


	$('#employmentcertificate').on('click','a',function(){

	    var idTempCertificate 	= $(this).attr('id');
	    var idCertificate 		= idTempCertificate.split("*+*+*");
	    var idCertificateKey 	= idCertificate[0];
	    var coe_id				= idCertificate[1];
	    var mcc_particular 		= idCertificate[2];
	    var coe_purpose			= idCertificate[3];
	    var coe_signatory		= idCertificate[4];
	    var empSignatoryName 	= idCertificate[5];
	    var coe_serial 			= idCertificate[6];
	    var mcc_status 			= idCertificate[7];
	    var coe_mccID 			= idCertificate[8];
	    var coe_compID 			= idCertificate[9];
	    var config_category 	= $('#config_category').html();

	    if(idCertificateKey === "remove"){

	    	$('#modalemploymentcertificateConfirmationRemoveID').html(coe_id);
		    $('#modalemploymentcertificateConfirmationRemoveTitle').html('Category : '+mcc_particular+', Force Deletion is Ready');
		    $('#modalemploymentcertificateConfirmationRemove').modal('show');

	    }else if(idCertificateKey === "edit"){

	    	$('#coe_id').html(coe_id);
	    	$('#coe_mccID').val(mcc_particular);
	    	$('#coe_purpose').val(coe_purpose);
	    	$('#idsearchEmployee').val(empSignatoryName);
	    	$('#idSearchEmployeeID').html(coe_signatory);
	    	$('#modalemploymentcertificateTitle').html("Alteration Request Serial#"+coe_serial);
			var x = document.getElementById("idSearchEmployeeDiv");
	   		 x.style.display = "none";
	    	$('#modalemploymentcertificate').modal('show');

	    }else if(idCertificateKey === "print"){

	    	var mes_particular = $('#idEmploymentStatusParticular').html();
	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_certificate.php',
		        data:{ 	master_key:"employmentcertificateprint", coe_id:coe_id, mcc_status:mcc_status, mes_particular:mes_particular, 
		        		coe_serial:coe_serial, coe_compID:coe_compID },
		        success: function(data){
					// alert(data);
					// console.log(data);
					if(mcc_status === "active"){
						if(coe_mccID == 4){
							window.open( "../reports/printemploymentCertificate.php", "_blank");
						}else if(coe_mccID == 5){
							window.open( "../reports/printemploymentCertificateSalary.php", "_blank");
						}else if(coe_mccID == 3){
							window.open( "../reports/printemploymentCertificateMotorcycle.php", "_blank");
						}else{
							window.open( "../reports/printemploymentCertificate.php", "_blank");
						}
						
					}else{
						window.open( "../reports/printemploymentCertificateInactive.php", "_blank");
					}
						
				}

			});
		    	
	    }

	});

	$('#modalemploymentcertificateConfirmationRemoveEvent').on('click',function(){

		var coe_id = $('#modalemploymentcertificateConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_certificate.php',
	        data:{ 	master_key:"modalemploymentcertificateConfirmationRemoveEvent", coe_id:coe_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modalemploymentcertificateConfirmationRemove').modal('hide');
		        employmentcertificate();
	        }
	    });

	});


});