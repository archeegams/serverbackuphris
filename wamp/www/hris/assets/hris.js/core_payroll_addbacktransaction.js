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

   	listofoldperiodpayrollcover();
   	listofcurrentperiodpayrollcover();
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
		listofmasterfilepayrolladdback();
	});

   	function listofcurrentperiodpayrollcover(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofcurrentperiodpayrollcover" },
	        success: function(data) {
	        	$('#padd_curpycoverID').empty();
                $('#padd_curpycoverID').append(data);
	        }
	    });

	}

	function listofoldperiodpayrollcover(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofoldperiodpayrollcover" },
	        success: function(data) {
	        	$('#padd_oldpycoverID').empty();
                $('#padd_oldpycoverID').append(data);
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
	    $('#comp_id').html(comp_id);
	    
	    var x = document.getElementById("idEmployeeInactiveDivision");
	    x.style.display = "none";
	    listofmasterfilepayrolladdback();

	});


	function listofmasterfilepayrolladdback(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		var idTodayYear = $('#idTodayYear').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_addbacktransaction.php',
	        data:{ 	master_key:"listofmasterfilepayrolladdback", EmpID:EmpID, EmpAppID:EmpAppID, idTodayYear:idTodayYear },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#listofmasterfilepayrolladdback').empty();
                $('#listofmasterfilepayrolladdback').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}

	$('#listofmasterfilepayrolladdback').on('click','a',function(){

	    var arraddbacksplit 	= $(this).attr('id').split("*+*+*");
	    var arraddbackKey 		= arraddbacksplit[0];
	    var padd_id				= arraddbacksplit[1];
	    var padd_category 		= arraddbacksplit[2];
	    var padd_oldpycoverDate = arraddbacksplit[3];
	    var padd_curpycoverDate	= arraddbacksplit[4];
	    var padd_particular		= arraddbacksplit[5];
	    var padd_amount 		= arraddbacksplit[6];
	    var config_category 	= $('#config_category').html();
	    var compName 			= $('#compName').html();
	    var padd_EmpName 		= $('#idEmpFullName').html();
	    var currentAddress 		= $('#currentAddress').html();

	    if(arraddbackKey === "edit"){

	    	$('#padd_id').html(padd_id);
	    	$('#padd_oldpycoverID').val(padd_oldpycoverDate);
	    	$('#padd_curpycoverID').val(padd_curpycoverDate);
	    	$('#padd_particular').val(padd_particular);
	    	$('#padd_category').val(padd_category);
	    	$('#padd_amount').val(padd_amount);
	    	$('#idmodalnewaddbackTitle').html('Alter Add Back  under '+idEmpFullName);
	    	$('#idmodalnewaddback').modal('show');

	    }else if(arraddbackKey === "remove"){

	    	$('#idmodalconfirmationaddbackRemoveID').html(padd_id);
		    $('#idmodalconfirmationaddbackRemoveTitle').html('Addback '+padd_category+ ' : '+padd_particular+', <br/>Amount: '+padd_amount+'<br/>Under '
														+padd_EmpName+' is ready for cancellation');
		    $('#idmodalconfirmationaddbackRemove').modal('show');

		}else if(arraddbackKey === "return"){

	    	$('#idmodalconfirmationaddbackReturnID').html(padd_id);
		    $('#idmodalconfirmationaddbackReturnTitle').html('Addback '+padd_category+ ' : '+padd_particular+', <br/>Amount: '+padd_amount+'<br/>Under '
														+padd_EmpName+' is ready for return posting');
		    $('#idmodalconfirmationaddbackReturn').modal('show');

	    }else if(arraddbackKey === "print"){

	    	var employeeName 	= $('#idEmpFullName').html();
	    	var comp_id 		= $('#comp_id').html();
	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_payroll_addbacktransaction.php',
		        data:{ 	master_key:"printForout", padd_id:padd_id, employeeName:employeeName, comp_id:comp_id },
		        success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printdedcutionAcknowledgementReceipt.php", "_blank");
						
				}

			});

	    // }else if(arraddbackKey === "printauthority"){

	    // 	$.ajax({
	    //     	type: 	'POST',
		//         url: 	'../assets/hris.php/core_payroll_addbacktransaction.php',
		//         data:{ 	master_key:"listofmasterfilepayrolladdbackprint", padd_id:padd_id, dfo_startedDate:dfo_startedDate, dfo_totalAmount:dfo_totalAmount, 
		//         		dfo_particular:dfo_particular, padd_EmpIDFirst:padd_EmpIDFirst, memployeeNameFirst:memployeeNameFirst, 
		//         		padd_EmpIDSecond:padd_EmpIDSecond, memployeeNameSecond:memployeeNameSecond, dfo_memoNumber:dfo_memoNumber, padd_EmpID:padd_EmpID, 
		//         		compName:compName, idEmpFullName:idEmpFullName, dfo_totalAmountWrd:dfo_totalAmountWrd, dfo_particularWrd:dfo_particularWrd, 
		//         		dfo_startedDateExt:dfo_startedDateExt, currentAddress:currentAddress },
		//         success: function(data){
		// 			// alert(data);
		// 			// console.log(data);
		// 			window.open( "../reports/printemploymentInactiveAuthorityConsent.php", "_blank");
						
		// 		}

		// 	});

	    }

	});

	$('#idbtnNewAddback').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var idEmpFullName 	= $('#idEmpFullName').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
		var EmpWSParticular = $('#idEmploymentWorkStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : please select employee!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#padd_id').html('0');
			$('#padd_particular').val('');
			$('#padd_amount').val('');
			$('#idmodalnewaddbackTitle').html(" Add Back under " + idEmpFullName);
			$('#idmodalnewaddback').modal('show');
			
		}

	});

	$('#idbtnSaveAddback').on('click',function(){

		var padd_EmpName 		= $('#idEmpFullName').html();
		var padd_id 			= $('#padd_id').html();
		var padd_EmpID 			= $('#EmpID').html();
		var padd_oldpycoverID 	= $('#padd_oldpycoverID').children(":selected").attr("id");
		var padd_curpycoverID 	= $('#padd_curpycoverID').children(":selected").attr("id");
		var padd_particular 	= $('#padd_particular').val();
		var padd_amount 		= $('#padd_amount').val();
		var padd_category 		= $('#padd_category').val();
		
		if(padd_oldpycoverID === "" || padd_curpycoverID === "" || padd_particular === "" 
				|| padd_amount == 0 || padd_amount === "0.00" || padd_category === ""){

			$('#modalerrorhandlermessage').html('Data-Relation : please complete the requirements!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idmodalconfirmationaddbackTitle').html('Addback '+padd_category+ ' : '+padd_particular+', <br/>Amount: '+padd_amount+'<br/>Under '
														+padd_EmpName+' is Ready');
			$('#idmodalconfirmationaddback').modal('show');

		}

	});

	$('#idmodalconfirmationaddbackEvent').on('click',function(){

		var padd_EmpName 		= $('#idEmpFullName').html();
		var padd_id 			= $('#padd_id').html();
		var padd_compID 		= $('#comp_id').html();
		var padd_EmpID 			= $('#EmpID').html();
		var padd_oldpycoverID 	= $('#padd_oldpycoverID').children(":selected").attr("id");
		var padd_curpycoverID 	= $('#padd_curpycoverID').children(":selected").attr("id");
		var padd_particular 	= $('#padd_particular').val();
		var padd_amount 		= $('#padd_amount').val();
		var padd_category 		= $('#padd_category').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_addbacktransaction.php',
	        data:{ 	master_key:"idmodalconfirmationaddbackEvent", padd_id:padd_id, padd_compID:padd_compID, padd_EmpID:padd_EmpID, 
	        		padd_oldpycoverID:padd_oldpycoverID, padd_curpycoverID:padd_curpycoverID, padd_particular:padd_particular, 
	        		padd_amount:padd_amount, padd_category:padd_category},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idmodalconfirmationaddback').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idmodalnewaddback').modal('hide');
					listofmasterfilepayrolladdback();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idmodalnewaddback').modal('hide');
					listofmasterfilepayrolladdback();

	        	}

	        }
	    });

	});


	$('#idmodalconfirmationaddbackRemoveEvent').on('click',function(){

		var padd_id = $('#idmodalconfirmationaddbackRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_addbacktransaction.php',
	        data:{ 	master_key:"idmodalconfirmationaddbackRemoveEvent", padd_id:padd_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idmodalconfirmationaddbackRemove').modal('hide');
		        listofmasterfilepayrolladdback();
	        }
	    });

	});

	$('#idmodalconfirmationaddbackReturnEvent').on('click',function(){

		var padd_id = $('#idmodalconfirmationaddbackReturnID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_addbacktransaction.php',
	        data:{ 	master_key:"idmodalconfirmationaddbackReturnEvent", padd_id:padd_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idmodalconfirmationaddbackReturn').modal('hide');
		        listofmasterfilepayrolladdback();
	        }
	    });

	});



























































































   	// listofmasterfilepayrolladdback();
   	// listofmasterfiledeductionout();


   	

	

	// $('#listofmasterfileYears').change(function(){
	// 	var idTodayYear = $('#listofmasterfileYears').val();
	// 	$('#idTodayYear').html(idTodayYear);
	// 	listofmasterfilepayrolladdback();
	// });

	// $('#dfo_totalAmount').on('input', function() {
	// 	getdfo_totalDeduct();
	// });

	// $('#dfo_totalTerm').change(function(){
	// 	getdfo_totalDeduct();
	// 	getenddeductiondate();
	// });

	function getdfo_totalDeduct(){
		var dfo_totalTerm 		= $('#dfo_totalTerm').val();
		var dfo_totalAmount 	= $('#dfo_totalAmount').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_addbacktransaction.php',
	        data:{ 	master_key:"gettotalquencina", dfo_totalTerm:dfo_totalTerm, dfo_totalAmount:dfo_totalAmount,},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
                $('#dfo_totalDeduct').val(data)
	        }
	    });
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
	        url: 	'../assets/hris.php/core_payroll_addbacktransaction.php',
	        data:{ 	master_key:"dfo_startedDateplusyears", dfo_startedDate:dfo_startedDate, dfo_totalTerm:dfo_totalTerm },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#dfo_endedDate').val(data);
	        }
	    });
	}

	

   	



	

	


});