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

   	// idDeductionforOutlist();
   	listofmasterfiledeductionoutbenefits();
   	listofmasterfileTerms();
   	listofmasterfileYears();

   	function listofmasterfiledeductionoutbenefits(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfiledeductionoutbenefits" },
	        success: function(data) {
	        	$('#dfo_mdfoID').empty();
                $('#dfo_mdfoID').append(data);
	        }
	    });

	}

	function listofmasterfileTerms(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfileTerms" },
	        success: function(data) {
	        	$('#dfo_totalTerm').empty();
                $('#dfo_totalTerm').append(data);
	        }
	    });

	}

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
		var idEmpID 	= $('#idEmpID').html();
		$('#idTodayYear').html(idTodayYear);
		if(idEmpID == 0){
			$('#modalerrorhandlermessage').html('Data-Relation : please select employee');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;
		}else{
			idDeductionforOutlist();
		}

	});

	$('#dfo_totalAmount').on('input', function() {
		getdfo_totalDeduct();
	});

	$('#dfo_totalTerm').change(function(){
		getdfo_totalDeduct();
		getenddeductiondate();
	});

	function getdfo_totalDeduct(){
		var dfo_totalTerm 		= $('#dfo_totalTerm').val();
		var dfo_totalAmount 	= $('#dfo_totalAmount').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_benefits_governmentloan.php',
	        data:{ 	master_key:"gettotalquencina", dfo_totalTerm:dfo_totalTerm, dfo_totalAmount:dfo_totalAmount,},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
                $('#dfo_totalDeduct').val(data)
	        }
	    });
	}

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

	$('#dfo_startedDate').change(function(){
		getenddeductiondate();
	});

	function getenddeductiondate() {
		var pdTempPeriod 	= new Date($('#dfo_startedDate').val());
        var getmonthPeriod  = pdTempPeriod.getMonth() + 1;
        var dfo_startedDate = pdTempPeriod.getFullYear()+'-'+getmonthPeriod+'-'+pdTempPeriod.getDate();
        var dfo_totalTerm 	= $('#dfo_totalTerm').val();

        $.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_benefits_governmentloan.php',
	        data:{ 	master_key:"dfo_startedDateplusyears", dfo_startedDate:dfo_startedDate, dfo_totalTerm:dfo_totalTerm },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#dfo_endedDate').val(data);
	        }
	    });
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
	    var yearLength 		= idEmployee[15];
	    var comp_id 		= idEmployee[16];
	    var empstatusBadge 	= idEmployee[17];

	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID);
	    $('#EmpAppID').html(EmpAppID);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-'+empstatusBadge+' ms-1"></i></h5>');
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
	    idDeductionforOutlist();

	});

   	function idDeductionforOutlist(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		var periodYear 	= $('#idTodayYear').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_benefits_governmentloan.php',
	        data:{ 	master_key:"idDeductionforOutlist", EmpID:EmpID, EmpAppID:EmpAppID, periodYear:periodYear },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idDeductionforOutlist').empty();
                $('#idDeductionforOutlist').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}

	$('#idDeductionforOutlist').on('click','a',function(){

	    var idDForOUTsplit 	= $(this).attr('id');
	    var idDForOUT 		= idDForOUTsplit.split("*+*+*");
	    var idDForOUTKey 	= idDForOUT[0];
	    var dfo_id			= idDForOUT[1];
	    var mdfo_particular = idDForOUT[2];
	    var dfo_periodDate 	= idDForOUT[3];
	    var dfo_startedDate	= idDForOUT[4];
	    var dfo_endedDate	= idDForOUT[5];
	    var dfo_particular 	= idDForOUT[6];
	    var dfo_totalTerm	= idDForOUT[7];
	    var dfo_totalAmount = idDForOUT[8];
	    var dfo_totalDeduct	= idDForOUT[9];
	    var historycount 	= idDForOUT[10];


	    var config_category = $('#config_category').html();
	    var compName 		= $('#compName').html();
	    var idEmpFullName 	= $('#idEmpFullName').html();
	    var currentAddress 	= $('#currentAddress').html();

	    if(idDForOUTKey === "edit"){

	    	$('#dfo_id').html(dfo_id);
	    	$('#dfo_mdfoID').val(mdfo_particular);
	    	$('#dfo_startedDate').val(dfo_startedDate);
	    	$('#dfo_endedDate').val(dfo_endedDate);
	    	$('#dfo_periodDate').val(dfo_periodDate);
	    	$('#dfo_particular').val(dfo_particular);
	    	$('#dfo_totalTerm').val(dfo_totalTerm);
	    	$('#dfo_totalAmount').val(dfo_totalAmount);
	    	$('#dfo_totalDeduct').val(dfo_totalDeduct);
	    	$('#idDeductionforOutModalTitle').html('Alter Category: '+mdfo_particular+', QUINCENA Deduction: '+dfo_totalDeduct);
	    	$('#idDeductionforOutModal').modal('show');

	    }else if(idDForOUTKey === "remove"){

	    	$('#idDeductionforOutModalRemoveID').html(dfo_id);
		    $('#idDeductionforOutModalRemoveTitle').html('Category: '+mdfo_particular+', QUINCENA Deduction: '+dfo_totalDeduct+'<br/>Under '+
															idEmpFullName+', Force Deletion is Ready');
		    $('#idDeductionforOutModalRemove').modal('show');

		    
	    }else if(idDForOUTKey === "printwaiver"){

	    	var mes_particular = $('#idEmploymentStatusParticular').html();
	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_benefits_governmentloan.php',
		        data:{ 	master_key:"idDeductionforOutlistprint", dfo_id:dfo_id, dfo_startedDate:dfo_startedDate, dfo_totalAmount:dfo_totalAmount, 
		        		dfo_particular:dfo_particular, dfo_EmpIDFirst:dfo_EmpIDFirst, memployeeNameFirst:memployeeNameFirst, 
		        		dfo_EmpIDSecond:dfo_EmpIDSecond, memployeeNameSecond:memployeeNameSecond, dfo_memoNumber:dfo_memoNumber, dfo_EmpID:dfo_EmpID, 
		        		compName:compName, idEmpFullName:idEmpFullName, dfo_totalAmountWrd:dfo_totalAmountWrd, dfo_particularWrd:dfo_particularWrd, 
		        		dfo_startedDateExt:dfo_startedDateExt, currentAddress:currentAddress },
		        success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printemploymentInactiveWaiver.php", "_blank");
						
				}

			});

	    }else if(idDForOUTKey === "printauthority"){

	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_benefits_governmentloan.php',
		        data:{ 	master_key:"idDeductionforOutlistprint", dfo_id:dfo_id, dfo_startedDate:dfo_startedDate, dfo_totalAmount:dfo_totalAmount, 
		        		dfo_particular:dfo_particular, dfo_EmpIDFirst:dfo_EmpIDFirst, memployeeNameFirst:memployeeNameFirst, 
		        		dfo_EmpIDSecond:dfo_EmpIDSecond, memployeeNameSecond:memployeeNameSecond, dfo_memoNumber:dfo_memoNumber, dfo_EmpID:dfo_EmpID, 
		        		compName:compName, idEmpFullName:idEmpFullName, dfo_totalAmountWrd:dfo_totalAmountWrd, dfo_particularWrd:dfo_particularWrd, 
		        		dfo_startedDateExt:dfo_startedDateExt, currentAddress:currentAddress },
		        success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printemploymentInactiveAuthorityConsent.php", "_blank");
						
				}

			});

	    }

	});



	$('#idDForOUTNewBtn').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpName 		= $('#idEmployeeInactiveSearch').val();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
		var EmpWSParticular = $('#idEmploymentWorkStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : please select employee!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#dfo_id').html('0');
			$('#dfo_particular').val('');
			$('#dfo_totalAmount').val('');
			$('#dfo_totalDeduct').val('0.00');
			$('#dfo_totalTerm').val('24');
			getenddeductiondate();
			$('#idDeductionforOutModalTitle').html("New Loan under "+EmpName);
			$('#idDeductionforOutModal').modal('show');
			
		}

	});

	$('#idDeductionforOutModalSave').on('click',function(){

		var idEmpFullName 	= $('#idEmpFullName').html();
		var dfo_id 			= $('#dfo_id').html();
		var dfo_EmpID 		= $('#EmpID').html();
		var dfo_mdfoID 		= $('#dfo_mdfoID').children(":selected").attr("id");
		var dfo_mdfoIDName 	= $('#dfo_mdfoID').val();
		var dfo_periodDate 	= $('#dfo_periodDate').val();
		var dfo_startedDate = $('#dfo_startedDate').val();
		var dfo_endedDate 	= $('#dfo_endedDate').val();
		var dfo_particular 	= $('#dfo_particular').val();
		var dfo_totalTerm 	= $('#dfo_totalTerm').val();
		var dfo_totalAmount = $('#dfo_totalAmount').val();
		var dfo_totalDeduct = $('#dfo_totalDeduct').val();

		if(dfo_mdfoID === null || dfo_mdfoID == 0 || dfo_startedDate === "" || dfo_endedDate === "" || dfo_totalTerm == 0 
				|| dfo_totalAmount == 0 || dfo_totalAmount === "0.00" || dfo_totalDeduct == 0 || dfo_totalDeduct === "0.00" 
					|| dfo_particular === "" || dfo_periodDate === ""){

			$('#modalerrorhandlermessage').html('Data-Relation : please complete the requirements!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idDeductionforOutModalConfirmationTitle').html('Category: '+dfo_mdfoIDName+', QUINCENA Deduction: '+dfo_totalDeduct+'<br/>Under '+
															idEmpFullName+' is Ready');
			$('#idDeductionforOutModalConfirmation').modal('show');

		}

	});

	$('#idDeductionforOutModalConfirmationEvent').on('click',function(){

		var dfo_id 			= $('#dfo_id').html();
		var dfo_EmpID 		= $('#EmpID').html();
		var dfo_mdfoID 		= $('#dfo_mdfoID').children(":selected").attr("id");

		var pdTempPeriod 	= new Date($('#dfo_periodDate').val());
        var getmonthPeriod  = pdTempPeriod.getMonth() + 1;
        var dfo_periodDate  = pdTempPeriod.getFullYear()+'-'+getmonthPeriod+'-'+pdTempPeriod.getDate();

        var pdTempStart     = new Date($('#dfo_startedDate').val());
        var getmonthStart   = pdTempStart.getMonth() + 1;
        var dfo_startedDate = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempEnded     = new Date($('#dfo_endedDate').val());
        var getmonthEnded   = pdTempEnded.getMonth() + 1;
        var dfo_endedDate 	= pdTempEnded.getFullYear()+'-'+getmonthEnded+'-'+pdTempEnded.getDate();

		var dfo_particular 	= $('#dfo_particular').val();
		var dfo_totalTerm 	= $('#dfo_totalTerm').val();
		var dfo_totalAmount = $('#dfo_totalAmount').val();
		var dfo_totalDeduct = $('#dfo_totalDeduct').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_benefits_governmentloan.php',
	        data:{ 	master_key:"idDeductionforOutModalConfirmationEvent", dfo_id:dfo_id, dfo_EmpID:dfo_EmpID, dfo_mdfoID:dfo_mdfoID, 
	        		dfo_periodDate:dfo_periodDate, dfo_startedDate:dfo_startedDate, dfo_endedDate:dfo_endedDate, 
	        		dfo_particular:dfo_particular, dfo_totalTerm:dfo_totalTerm, dfo_totalAmount:dfo_totalAmount, 
	        		dfo_totalDeduct:dfo_totalDeduct, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idDeductionforOutModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idDeductionforOutModal').modal('hide');
					idDeductionforOutlist();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idDeductionforOutModal').modal('hide');
					idDeductionforOutlist();

	        	}

	        }
	    });

	});

	$('#idDeductionforOutModalRemoveEvent').on('click',function(){

		var dfo_id = $('#idDeductionforOutModalRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_benefits_governmentloan.php',
	        data:{ 	master_key:"idDeductionforOutModalRemoveEvent", dfo_id:dfo_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idDeductionforOutModalRemove').modal('hide');
		        idDeductionforOutlist();
	        }
	    });

	});


});