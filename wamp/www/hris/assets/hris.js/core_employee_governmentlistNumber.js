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

   	// listofemploymentGovtNumber();
   	listofmasterfileGovernement();

   	function listofmasterfileGovernement(){

   		var mes_particular = $('#idEmploymentStatusParticular').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfileGovernement", mes_particular:mes_particular },
	        success: function(data) {
	        	$('#egovn_mgovID').empty();
                $('#egovn_mgovID').append(data);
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
	    $('#egovn_posName').html(idEmpPosition);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#idSearchEmployee').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#compName').html(compName);
	    $('#compID').html(compID);
	    var x = document.getElementById("idSearchEmployeeDiv");
	    x.style.display = "none";
	    listofemploymentGovtNumber();

	  	// empd_mdepID();

	});

	$('#employmentGovtNumberNewBtn').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
		var EmpWSParticular = $('#idEmploymentWorkStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : please select employee!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#egovn_id').html('0');
			$('#egovn_particular').val('');
			$('#employmentGovtNumberModalTitle').html("New Gov't Agency Number ("+EmpParticular+")");
			$('#employmentGovtNumberModal').modal('show');
			
		}

	});

	$('#employmentGovtNumberModalSave').on('click',function(){

		var egovn_id 		= $('#egovn_id').html();
		var egovn_mbnName 	= $('#egovn_mgovID').val();
		var egovn_mgovID 	= $('#egovn_mgovID').children(":selected").attr("id");
		var egovn_particular 	= $('#egovn_particular').val();
		var egovn_status 	= $('#egovn_status').val();

		if(egovn_particular === "" || egovn_status == null){

			$('#modalerrorhandlermessage').html('Data-Relation : please complete the requirements!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#employmentGovtNumberModalConfirmationTitle').html('Agency: '+egovn_mbnName+'<br/>with ATM #: '+egovn_particular+' is Ready');
			$('#employmentGovtNumberModalConfirmation').modal('show');

		}

	});

	$('#employmentGovtNumberModalConfirmationEvent').on('click',function(){

		var egovn_id 			= $('#egovn_id').html();
		var egovn_EmpID 		= $('#idEmpID').html();
		var egovn_mbnName 		= $('#egovn_mgovID').val();
		var egovn_mgovID 		= $('#egovn_mgovID').children(":selected").attr("id");
		var egovn_particular 	= $('#egovn_particular').val();
		var egovn_status 		= $('#egovn_status').val();
		var compID 				= $('#compID').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_governmentlistNumber.php',
	        data:{ 	master_key:"employmentGovtNumberModalConfirmationEvent", egovn_id:egovn_id, egovn_EmpID:egovn_EmpID, 
	        		egovn_mbnName:egovn_mbnName, egovn_mgovID:egovn_mgovID, egovn_particular:egovn_particular, egovn_status:egovn_status, 
	        		compID:compID},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#employmentGovtNumberModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#employmentGovtNumberModal').modal('hide');
					listofemploymentGovtNumber();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#employmentGovtNumberModal').modal('hide');
					listofemploymentGovtNumber();

	        	}

	        }
	    });

	});


	function listofemploymentGovtNumber(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_governmentlistNumber.php',
	        data:{ 	master_key:"listofemploymentGovtNumber", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#listofemploymentGovtNumber').empty();
                $('#listofemploymentGovtNumber').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}


	$('#employmentGovtNumberModalConfirmationRemoveEvent').on('click',function(){

		var egovn_id = $('#employmentGovtNumberModalConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_governmentlistNumber.php',
	        data:{ 	master_key:"employmentGovtNumberModalConfirmationRemoveEvent", egovn_id:egovn_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#employmentGovtNumberModalConfirmationRemove').modal('hide');
		        listofemploymentGovtNumber();
	        }
	    });

	});

	$('#listofemploymentGovtNumber').on('click','a',function(){

	    var egovn_numT 		= $(this).attr('id');
	    var egovn_num 		= egovn_numT.split("*+*+*");
	    var egovn_Key 		= egovn_num[0];
	    var egovn_id		= egovn_num[1];
	    var egovn_mgovID 	= egovn_num[2];
	    var egovn_particular	= egovn_num[3];
	    var egovn_status	= egovn_num[4];

	    var config_category = $('#config_category').html();

	    if(egovn_Key === "remove"){

	    	$('#employmentGovtNumberModalConfirmationRemoveID').html(egovn_id);
		    $('#employmentGovtNumberModalConfirmationRemoveTitle').html('ATM #: '+egovn_particular+',<br/>Force Deletion is Ready');
		    $('#employmentGovtNumberModalConfirmationRemove').modal('show');

	    }else if(egovn_Key === "edit"){

	    	$('#egovn_id').html(egovn_id);
	    	$('#egovn_mgovID').val(egovn_mgovID);
	    	$('#egovn_particular').val(egovn_particular);
	    	$('#egovn_status').val(egovn_status);
	    	$('#employmentGovtNumberModalTitle').html("ATM #"+egovn_particular);
	    	$('#employmentGovtNumberModal').modal('show');

	    }else if(egovn_Key === "print"){

	    	var mes_particular = $('#idEmploymentStatusParticular').html();
	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_employee_governmentlistNumber.php',
		        data:{ 	master_key:"listofemploymentGovtNumberprint", egovn_id:egovn_id, mcc_status:mcc_status, mes_particular:mes_particular, 
		        		egovn_serial:egovn_serial },
		        success: function(data){
					// alert(data);
					// console.log(data);
					if(mcc_status === "active"){
						if(egovn_mgovID == 4){
							window.open( "../reports/printlistofemploymentGovtNumber.php", "_blank");
						}else if(egovn_mgovID == 5){
							window.open( "../reports/printlistofemploymentGovtNumberSalary.php", "_blank");
						}else if(egovn_mgovID == 3){
							window.open( "../reports/printlistofemploymentGovtNumberMotorcycle.php", "_blank");
						}else{
							window.open( "../reports/printlistofemploymentGovtNumber.php", "_blank");
						}
						
					}else{
						window.open( "../reports/printlistofemploymentGovtNumberInactive.php", "_blank");
					}
						
				}

			});
		    	
	    }

	});



});