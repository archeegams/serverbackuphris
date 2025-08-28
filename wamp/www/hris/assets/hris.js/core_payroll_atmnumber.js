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

   	// listofatmNumber();
   	listofmasterfileatmnumber();

   	function listofmasterfileatmnumber(){

   		var mes_particular = $('#idEmploymentStatusParticular').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfileatmnumber", mes_particular:mes_particular },
	        success: function(data) {
	        	$('#atm_mbnID').empty();
                $('#atm_mbnID').append(data);
	        }
	    });

	}

	function getEmployee(){
		
		var searchemployee = $('#searchemployee').val();
		var x = document.getElementById("searchemployeeDiv");
		if(searchemployee === ""){

			$('#getEmployee').empty();
			x.style.display = "none";
			$('#EmpID').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"getEmployee", searchemployee:searchemployee},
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

	$('#searchemployee').on('input', function() {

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
	    var getbadgecolor	= idEmployee[13];

	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID);
	    $('#EmpAppID').html(EmpAppID);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-'+getbadgecolor+' ms-1"></i></h5>');

	    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
	    $('#idEmpCompanyID').html(idEmpCompanyID);
	    $('#idEmploymentWorkStatusParticular').html(idEmpWorkStatus);
	    $('#atm_posName').html(idEmpPosition);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#searchemployee').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#compName').html(compName);
	    var x = document.getElementById("searchemployeeDiv");
	    x.style.display = "none";
	    listofatmNumber();

	  	// empd_mdepID();

	});

	$('#btnNewAtmNumber').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
		var EmpWSParticular = $('#idEmploymentWorkStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : please select employee!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#atm_id').html('0');
			$('#atm_number').val('');
			$('#idATMNumberModalTitle').html("New Payment Converter ("+EmpParticular+")");
			$('#idATMNumberModal').modal('show');
			
		}

	});

	$('#idATMNumberModalSave').on('click',function(){

		var atm_id 			= $('#atm_id').html();
		var atm_mbnName 	= $('#atm_mbnID').val();
		var atm_mbnID 		= $('#atm_mbnID').children(":selected").attr("id");
		var atm_number 		= $('#atm_number').val();
		var atm_status 		= $('#atm_status').val();
		var pdTempStart 	= new Date($('#ta_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var effectiveDate 	= getmonthStart+'-'+pdTempStart.getDate()+'-'+pdTempStart.getFullYear();

		if(atm_number === "" || atm_status == null || ta_periodStart == null){

			$('#modalerrorhandlermessage').html('Data-Relation :please complete the requirements!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idATMNumberModalConfirmationTitle').html('Converter: '+atm_mbnName+'<br/>with #: '+atm_number+' is Ready');
			$('#idATMNumberModalConfirmation').modal('show');

		}

	});

	$('#idATMNumberModalConfirmationEvent').on('click',function(){

		var atm_id 			= $('#atm_id').html();
		var atm_EmpID 		= $('#idEmpID').html();
		var atm_mbnName 	= $('#atm_mbnID').val();
		var atm_mbnID 		= $('#atm_mbnID').children(":selected").attr("id");
		var atm_number 		= $('#atm_number').val();
		var atm_status 		= $('#atm_status').val();
		var pdTempStart 	= new Date($('#ta_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var effectiveDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_atmnumber.php',
	        data:{ 	master_key:"idATMNumberModalConfirmationEvent", atm_id:atm_id, atm_EmpID:atm_EmpID, atm_mbnName:atm_mbnName, 
	        		atm_mbnID:atm_mbnID, atm_number:atm_number, atm_status:atm_status, effectiveDate:effectiveDate},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idATMNumberModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idATMNumberModal').modal('hide');
					listofatmNumber();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idATMNumberModal').modal('hide');
					listofatmNumber();

	        	}

	        }
	    });

	});


	function listofatmNumber(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_atmnumber.php',
	        data:{ 	master_key:"listofatmNumber", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#listofatmNumber').empty();
                $('#listofatmNumber').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}


	$('#idATMNumberModalConfirmationRemoveEvent').on('click',function(){

		var atm_id = $('#idATMNumberModalConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_atmnumber.php',
	        data:{ 	master_key:"idATMNumberModalConfirmationRemoveEvent", atm_id:atm_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idATMNumberModalConfirmationRemove').modal('hide');
		        listofatmNumber();
	        }
	    });

	});

	$('#listofatmNumber').on('click','a',function(){

	    var arratmNumber 	= $(this).attr('id').split("*+*+*");
	    var atm_Key 		= arratmNumber[0];
	    var atm_id			= arratmNumber[1];
	    var atm_mbnID 		= arratmNumber[2];
	    var atm_number		= arratmNumber[3];
	    var atm_status		= arratmNumber[4];
	    var effectiveDate	= arratmNumber[5];

	    var config_category = $('#config_category').html();

	    if(atm_Key === "remove"){

	    	$('#idATMNumberModalConfirmationRemoveID').html(atm_id);
		    $('#idATMNumberModalConfirmationRemoveTitle').html('Converter #'+atm_number+',<br/>Force Deletion is Ready');
		    $('#idATMNumberModalConfirmationRemove').modal('show');

	    }else if(atm_Key === "edit"){

	    	$('#atm_id').html(atm_id);
	    	$('#atm_mbnID').val(atm_mbnID);
	    	$('#atm_number').val(atm_number);
	    	$('#atm_status').val(atm_status);
	    	$('#ta_periodStart').val(effectiveDate);
	    	$('#idATMNumberModalTitle').html("Converter #"+atm_number);
	    	$('#idATMNumberModal').modal('show');

	    }else if(atm_Key === "print"){

	    	var mes_particular = $('#idEmploymentStatusParticular').html();
	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_payroll_atmnumber.php',
		        data:{ 	master_key:"listofatmNumberprint", atm_id:atm_id, mcc_status:mcc_status, mes_particular:mes_particular, 
		        		atm_serial:atm_serial },
		        success: function(data){
					// alert(data);
					// console.log(data);
					if(mcc_status === "active"){
						if(atm_mbnID == 4){
							window.open( "../reports/printlistofatmNumber.php", "_blank");
						}else if(atm_mbnID == 5){
							window.open( "../reports/printlistofatmNumberSalary.php", "_blank");
						}else if(atm_mbnID == 3){
							window.open( "../reports/printlistofatmNumberMotorcycle.php", "_blank");
						}else{
							window.open( "../reports/printlistofatmNumber.php", "_blank");
						}
						
					}else{
						window.open( "../reports/printlistofatmNumberInactive.php", "_blank");
					}
						
				}

			});
		    	
	    }

	});



});