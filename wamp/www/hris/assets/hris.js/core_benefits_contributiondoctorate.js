$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 3){
	    	$('#modalerrorhandler').modal('hide');
	    	$('#dataloading').modal('hide');
	    	$('#idConfirmationRemove').modal('hide');
	    }
   	}

   	listofmasterfileGovernementfirstresult();
   	listofmasterfileGovernement();
   	selectlistofmasterfilecompanyactive();
   	// listofmasterfilecompany();

   	function listofmasterfileGovernement(){

   		var mes_particular = $('#idEmploymentStatusParticular').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfileGovernement", mes_particular:mes_particular },
	        success: function(data) {
	        	$('#bcd_mgovID').empty();
                $('#bcd_mgovID').append(data);
                $('#listofmasterfilegovt').empty();
                $('#listofmasterfilegovt').append(data);
	        }
	    });

	}

	function listofmasterfileGovernementfirstresult(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfileGovernementfirstresult", },
	        success: function(data) {
	        	$('#tbcd_mgovID').html(data);
	        	listofmasterfilecompany();
	        }
	    });

	}

	function selectlistofmasterfilecompanyactive(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilecompanyactive",},
	        success: function(data) {
	        	$('#modalcompanylist').empty();
                $('#modalcompanylist').append(data);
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
	    var bagdecolor		= idEmployee[13];

	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID);
	    $('#EmpAppID').html(EmpAppID);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-'+bagdecolor+' ms-1"></i></h5>');

	    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
	    $('#idEmpCompanyID').html(idEmpCompanyID);
	    $('#idEmploymentWorkStatusParticular').html(idEmpWorkStatus);
	    $('#bcd_posName').html(idEmpPosition);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#idSearchEmployee').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#compName').html(compName);
	    var x = document.getElementById("idSearchEmployeeDiv");
	    x.style.display = "none";
	    listofmasterfilecontributiondoctorate();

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

			$('#bcd_id').html('0');
			$('#bcd_amount').val('');
			$('#modalbenefitscontributionTitle').html("New Contribution ("+EmpParticular+")");
			$('#modalbenefitscontribution').modal('show');
			
		}

	});

	$('#modalbenefitscontributionSave').on('click',function(){

		var bcd_id 			= $('#bcd_id').html();
		var bcd_mbnName 	= $('#bcd_mgovID').val();
		var bcd_mgovID 		= $('#bcd_mgovID').children(":selected").attr("id");
		var bcd_amount 		= $('#bcd_amount').val();
		var bcd_status 		= $('#bcd_status').val();
		var pdTempStart 	= new Date($('#ta_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var bcd_periodDate 	= getmonthStart+'-'+pdTempStart.getDate()+'-'+pdTempStart.getFullYear();

		if(bcd_amount === "" || bcd_amount <= 0 || bcd_status == null || bcd_periodDate == null || bcd_periodDate === ""){

			$('#modalerrorhandlermessage').html('Data-Relation : please complete the requirements!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modalbenefitscontributionConfirmationTitle').html("Gov't: "+bcd_mbnName+"<br/>with the deduction of "+bcd_amount+" is Ready");
			$('#modalbenefitscontributionConfirmation').modal('show');

		}

	});

	$('#modalbenefitscontributionConfirmationEvent').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var bcd_id 			= $('#bcd_id').html();
		var bcd_mbnName 	= $('#bcd_mgovID').val();
		var bcd_mgovID 		= $('#bcd_mgovID').children(":selected").attr("id");
		var bcd_amount 		= $('#bcd_amount').val();
		var bcd_status 		= $('#bcd_status').val();
		var pdTempStart 	= new Date($('#ta_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var bcd_periodDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_benefits_contributiondoctorate.php',
	        data:{ 	master_key:"modalbenefitscontributionConfirmationEvent", EmpID:EmpID, EmpAppID:EmpAppID, bcd_id:bcd_id, bcd_mgovID:bcd_mgovID, 
	        		bcd_amount:bcd_amount, bcd_status:bcd_status, bcd_periodDate:bcd_periodDate,},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalbenefitscontributionConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#modalbenefitscontribution').modal('hide');
					listofmasterfilecontributiondoctorate();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modalbenefitscontribution').modal('hide');
					listofmasterfilecontributiondoctorate();

	        	}

	        }
	    });

	});


	function listofmasterfilecontributiondoctorate(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_benefits_contributiondoctorate.php',
	        data:{ 	master_key:"listofmasterfilecontributiondoctorate", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#listofmasterfilecontributiondoctorate').empty();
                $('#listofmasterfilecontributiondoctorate').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}


	$('#modalbenefitscontributionConfirmationRemoveEvent').on('click',function(){

		var bcd_id = $('#modalbenefitscontributionConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_benefits_contributiondoctorate.php',
	        data:{ 	master_key:"modalbenefitscontributionConfirmationRemoveEvent", bcd_id:bcd_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modalbenefitscontributionConfirmationRemove').modal('hide');
		        listofmasterfilecontributiondoctorate();
	        }
	    });

	});

	$('#listofmasterfilecontributiondoctorate').on('click','a',function(){

	    var bcd_numT 		= $(this).attr('id');
	    var bcd_num 		= bcd_numT.split("*+*+*");
	    var bcd_Key 		= bcd_num[0];
	    var bcd_id			= bcd_num[1];
	    var bcd_mgovID 		= bcd_num[2];
	    var bcd_amount		= bcd_num[3];
	    var bcd_status		= bcd_num[4];
	    var ta_periodStart	= bcd_num[5];
	    var bcd_compName	= bcd_num[6];
	    var bcd_compID		= bcd_num[7];
	    var daystoday		= bcd_num[8];
	    var config_category = $('#config_category').html();

	    if(bcd_Key === "remove"){

	    	$('#modalbenefitscontributionConfirmationRemoveID').html(bcd_id);
		    $('#modalbenefitscontributionConfirmationRemoveTitle').html('ATM #: '+bcd_amount+',<br/>Force Deletion is Ready');
		    $('#modalbenefitscontributionConfirmationRemove').modal('show');

	    }else if(bcd_Key === "edit"){

	    	$('#bcd_id').html(bcd_id);
	    	$('#bcd_mgovID').val(bcd_mgovID);
	    	$('#bcd_amount').val(bcd_amount);
	    	$('#bcd_status').val(bcd_status);
	    	$('#ta_periodStart').val(ta_periodStart);
	    	$('#modalbenefitscontributionTitle').html("Agency: "+bcd_mgovID);
	    	$('#modalbenefitscontribution').modal('show');

	    }else if(bcd_Key === "company"){

	    	if(daystoday >= 8){

	    		$('#modalerrorhandlermessage').html('Data-Relation : Every first week of the month, from the first to the seventh day,'+
	    										' the contribution change company will be activated.');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

        	}else{
        		var idEmpName = $('#idSearchEmployee').val();
		    	$('#modalcompanyID').html(bcd_compID);
		    	$('#modalcompanyName').html(idEmpName);
		    	$('#modalcompanylist').val(bcd_compName);
		    	$('#modalcompany').modal('show');
        	}

	    }

	});


	$('#modalcompanySubmit').on('click',function(){

   		var bcc_id 		= $('#modalcompanyID').html();
   		var bcd_compID 	= $('#modalcompanylist').children(":selected").attr("id");

   		if(bcd_compID == 0){

   			$('#modalerrorhandlermessage').html('Data-Relation : please select company!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

   		}else{

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_benefits_contributiondoctorate.php',
				data: 	{ master_key: "modalcompanySubmit", bcc_id:bcc_id, bcd_compID:bcd_compID },
				success: function(data){
					// alert(data);
					// console.log(data);
					if(data === "altered"){
		        		$('#dataloadingTitle').html('Successfully Altered');
						$('#dataloading').modal('show');
						$('#modalcompany').modal('hide');
						listofmasterfilecontributiondoctorate();
						listofmasterfilecompany();
					}

				}

			});
   		}

   	});


   	function listofmasterfilecompany() {
   		
   		var idSearchCompany = $('#idSearchCompany').val();
   		var bcd_mgovID 		= $('#tbcd_mgovID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_benefits_contributiondoctorate.php',
			data: 	{ master_key: "listofmasterfilecompany", idSearchCompany: idSearchCompany, bcd_mgovID:bcd_mgovID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#listofmasterfilecompany').empty();
				$('#listofmasterfilecompany').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchCompany').on('input',function(){

		listofmasterfilecompany();

	});

	$('#listofmasterfilegovt').change(function(){

		var bcd_mgovID = $(this).children(":selected").attr("id");
		$('#tbcd_mgovID').html(bcd_mgovID);
		listofmasterfilecompany();

	});

	$('#listofmasterfilecompany').on('click','a',function(){

   		var companyInfo = $(this).attr('id').split('*+*+*');
   		var compKey 	= companyInfo[0];
   		var compID 		= companyInfo[1];
   		var compName 	= companyInfo[2];
   		var compStatus 	= companyInfo[3];
   		var compCount 	= companyInfo[4];
   		var bcd_mgovID 	= companyInfo[5];

   		if(compKey === "edit"){

   			$('#comp_id').html(compID);
			$('#idNewCompanyModalTitle').html('Company : '+compName);
			$('#comp_name').val(compName);
			$('#comp_status').val(compStatus);
			$('#comp_pafEmpID').val(compExecute);
			$('#idNewCompanyModal').modal('show');

   		}else if(compKey === "remove"){

   			if(compCount == 0){

   				$('#idNewCompanyModalConfirmationRemoveID').html(compID);
				$('#idNewCompanyModalConfirmationRemoveTitle').html('Company : '+compName);
				$('#idNewCompanyModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}else if(compKey === "print"){

   			var bcd_mgovID = $('#listofmasterfilegovt').children(":selected").attr("id");
   			var bcd_mgovNm = $('#listofmasterfilegovt').val();

	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_benefits_contributiondoctorate.php',
		        data:{ 	master_key:"benefits_contributiondoctorateprint", compID:compID, compName:compName, bcd_mgovID:bcd_mgovID, 
		        		bcd_mgovNm:bcd_mgovNm },
		        success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printlistofBenefitsContributionDoctorate.php", "_blank");
				}
			});

   		}
	   		
   	});

});