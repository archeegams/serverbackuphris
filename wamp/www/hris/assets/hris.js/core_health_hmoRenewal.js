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

   	listofmasterfileTermsoneyear();
   	selectlistofavailablehmoquotation();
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
		var idEmpID 	= $('#idEmpID').html();
		$('#idTodayYear').html(idTodayYear);
		if(idEmpID == 0){
			$('#modalerrorhandlermessage').html('Data-Relation : please select employee');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;
		}else{
			listofemploymentHMORenewal();
		}
	});

   	function listofemploymentHMOActive(){

   		var EmpID = $('#EmpID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_health_hmoRenewal.php',
	        data:{ 	master_key:"listofemploymentHMOActive", EmpID:EmpID },
	        success: function(data) {
	        	$('#rhmo_ehmoID').empty();
                $('#rhmo_ehmoID').append(data);
	        }
	    });

	}

	function selectlistofavailablehmoquotation(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofavailablehmoquotation", },
	        success: function(data) {
	        	$('#rhmo_quoID').empty();
                $('#rhmo_quoID').append(data);
	        }
	    });

	}

	function listofmasterfileTermsoneyear(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfileTermsoneyear" },
	        success: function(data) {
	        	$('#rhmo_totalterm').empty();
                $('#rhmo_totalterm').append(data);
	        }
	    });

	}

	$('#rhmo_ehmoID').change(function(){

		var rhmoehmoID 	= $('#rhmo_ehmoID').children(":selected").attr("id");
		var arrhmoID 	= rhmoehmoID.split('*+*+*');
		$('#ehmo_id').html(arrhmoID[0]);
		$('#ehmo_category').html(arrhmoID[1]);
		// selectlistofavailablehmoquotation();

	});

	$('#rhmo_quoID').change(function(){

		gettotalamountanddeduction();

	});

	$('#rhmo_totalterm').change(function(){
		var rhmoqouID 	= $('#rhmo_quoID').children(":selected").attr("id");
		if(rhmoqouID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : kindly choose the HMO bundle before selecting the number of terms.');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;
			getenddeductiondate();

		}else{
			gettotalamountanddeduction();
			getenddeductiondate();
		}
			
	});

	$('#dfo_startedDate').change(function(){
		getenddeductiondate();
	});

	function gettotalamountanddeduction() {

		var rhmoqouID 		= $('#rhmo_quoID').children(":selected").attr("id");
		var arrrhmoqouID 	= rhmoqouID.split('*+*+*');
		var rhmo_totalterm 	= $('#rhmo_totalterm').val();
        var ehmo_category 	= $('#ehmo_category').html();
        var monthlypayment 	= arrrhmoqouID[1];

        $.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_health_hmoRenewal.php',
	        data:{ 	master_key:"gettotalamountanddeduction", rhmo_totalterm:rhmo_totalterm, ehmo_category:ehmo_category, 
	        		monthlypayment:monthlypayment },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('*+*+*');
	        	$('#rhmo_membertamount').val(data[0]);
	        	$('#rhmo_membermonthly').val(data[1]);
	        	$('#rhmo_memberquincena').val(data[2]);
	        }
	    });

	}

	function getenddeductiondate() {

		var pdTempPeriod 	= new Date($('#dfo_startedDate').val());
        var getmonthPeriod  = pdTempPeriod.getMonth() + 1;
        var dfo_startedDate = pdTempPeriod.getFullYear()+'-'+getmonthPeriod+'-'+pdTempPeriod.getDate();
        var rhmo_totalterm 	= $('#rhmo_totalterm').val();
        $.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showplusyeardate", periodstarted:dfo_startedDate, numberofTerm:rhmo_totalterm },
	        success: function(data) {
	        	$('#dfo_endedDate').val(data);
	        }
	    });

	}

	function listofmasterfileActiveEmployee(){
		
		var searchemployee = $('#searchemployee').val();
		var x = document.getElementById("searchemployeeDiv");
		if(searchemployee === ""){

			$('#listofmasterfileActiveEmployee').empty();
			x.style.display = "none";
			$('#EmpID').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"listofmasterfileActiveEmployee", searchemployee:searchemployee},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                if(data == 0){
						$('#listofmasterfileActiveEmployee').empty();
						x.style.display = "none";
						$('#EmpID').html('0');
					}else{
						x.style.display = "block";
						$('#listofmasterfileActiveEmployee').empty();
	                	$('#listofmasterfileActiveEmployee').append(data);
	                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
					}

		        }
		    });

		}
	}


	$('#rhmo_ehmoID').change(function(){

		var getempStatus 	= $('#idEmploymentStatusParticular').html();
		var rhmo_ehmoID 		= $(this).children(":selected").attr("id");

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_health_hmoRenewal.php',
	        data:{ 	master_key:"idInitialPurpose", rhmo_ehmoID:rhmo_ehmoID },
	        success: function(data) {
	        	$('#rhmo_purpose').val(data);
	        }
	    });
		
		
	});

	$('#searchemployee').on('input', function() {

		listofmasterfileActiveEmployee();

	});

	$('#listofmasterfileActiveEmployee').on('click','a',function(){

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

	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID);
	    $('#EmpAppID').html(EmpAppID);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    							'align-baseline text-info ms-1"></i></h5>');

	    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
	    $('#idEmpCompanyID').html(idEmpCompanyID);
	    $('#idEmploymentWorkStatusParticular').html(idEmpWorkStatus);
	    $('#rhmo_posName').html(idEmpPosition);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#searchemployee').val(idEmpName);
	    $('#idEmpFullName').html(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#compName').html(compName);
	    var x = document.getElementById("searchemployeeDiv");
	    x.style.display = "none";
	    listofemploymentHMORenewal();
	    listofemploymentHMOActive();

	});

	function listofemploymentHMORenewal(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		var periodYear 	= $('#idTodayYear').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_health_hmoRenewal.php',
	        data:{ 	master_key:"listofemploymentHMORenewal", EmpID:EmpID, EmpAppID:EmpAppID, periodYear:periodYear },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#listofemploymentHMORenewal').empty();
                $('#listofemploymentHMORenewal').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}

	$('#employmentHMOnewbutton').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var idEmpFullName 	= $('#idEmpFullName').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
		var EmpWSParticular = $('#idEmploymentWorkStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : please select employee');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else if(EmpWSParticular != "Regular"){

			$('#modalerrorhandlermessage').html('Data-Relation : HMO is for regular employee only!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#rhmo_id').html('0');
			$('#rhmo_particular').val('');
			$('#rhmo_totalterm').val('12');
			$('#rhmo_membertamount').val('0');
			$('#rhmo_membermonthly').val('0');
			$('#rhmo_memberquincena').val('0');
			$('#rhmo_quoID').val('AVAILABLE HMO QUOTATION');
			getenddeductiondate();
			document.getElementById("rhmo_ehmoID").disabled = false;
			$('#modalemploymentHMOTitle').html('HMO Renewal under '+idEmpFullName);
			$('#modalemploymentHMO').modal('show');
			
		}

	});

	$('#modalemploymentHMOSave').on('click',function(){

		var rhmo_id 			= $('#rhmo_id').html();
		var rhmo_EmpID 			= $('#EmpID').html();
		var rhmo_ehmoID 		= $('#ehmo_id').html();
		var rhmo_quoName 		= $('#rhmo_quoID').val();
		var rhmo_ehmoName 		= $('#rhmo_ehmoID').val();
		var rhmo_quoID 			= $('#rhmo_quoID').children(":selected").attr("id");

		var pdTempPeriod     	= new Date($('#dfo_periodDate').val());
        var getmonthPeriod   	= pdTempPeriod.getMonth() + 1;
        var rhmo_periodDate  	= pdTempPeriod.getFullYear()+'-'+getmonthPeriod+'-'+pdTempPeriod.getDate();

		var pdTempStart     	= new Date($('#dfo_startedDate').val());
        var getmonthStart   	= pdTempStart.getMonth() + 1;
        var rhmo_periodStart  	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

        var pdTempEnd     		= new Date($('#dfo_endedDate').val());
        var getmonthEnd   		= pdTempEnd.getMonth() + 1;
        var rhmo_periodEnd  	= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

		var rhmo_membermonthly 	= $('#rhmo_membermonthly').val();
		var rhmo_memberquincena = $('#rhmo_memberquincena').val();
		var rhmo_totalterm 		= $('#rhmo_totalterm').val();
		var rhmo_membertamount 	= $('#rhmo_membertamount').val();
		var expiredate 			= $('#hmoExpirydate').html();

		const FirstDate 	= new Date(expiredate);
		const SecondDate 	= new Date(rhmo_periodEnd);
		const StartDate 	= new Date(rhmo_periodStart);

		var tempMessage 	= "Renewal Coverage Date<br/>"+StartDate.toDateString()+' to '+SecondDate.toDateString();
		if(FirstDate > SecondDate){
			
			if(rhmo_ehmoID == 0 || rhmo_quoID == 0 || rhmo_membertamount == 0 || rhmo_memberquincena == 0){

				$('#modalerrorhandlermessage').html('Data-Relation : please complete the requirements');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

			}else{

				$('#modalemploymentHMOConfirmationTitle').html(tempMessage+'<br/> with the package of '+rhmo_quoName);
				$('#modalemploymentHMOConfirmationDetails').html('<b class="text-dark">HMO '+rhmo_ehmoName+
														'</b> Renewal is prepared; kindly confirm activation.');
				$('#modalemploymentHMOConfirmation').modal('show');

			}
		}else{

			$('#rhmo_totalterm').val('12');
			$('#modalerrorhandlermessage').html('Data-Relation : I apologize, but the end date is later than the expiration date. '+
										'Please choose the precise date for renewal. Expiry Date : '+FirstDate);
			$('#modalerrorhandler').modal('show');
			ErrorTimer = -2;
			gettotalamountanddeduction();
			getenddeductiondate();
		}

	});

	$('#modalemploymentHMOConfirmationEvent').on('click',function(){

		var rhmo_id 			= $('#rhmo_id').html();
		var rhmo_EmpID 			= $('#EmpID').html();
		var rhmo_ehmoID 		= $('#ehmo_id').html();
		var rhmo_ehmoName 		= $('#rhmo_ehmoID').val();
		var rhmo_quoID 			= $('#rhmo_quoID').children(":selected").attr("id");

		var pdTempPeriod     	= new Date($('#dfo_periodDate').val());
        var getmonthPeriod   	= pdTempPeriod.getMonth() + 1;
        var rhmo_periodDate  	= pdTempPeriod.getFullYear()+'-'+getmonthPeriod+'-'+pdTempPeriod.getDate();

		var pdTempStart     	= new Date($('#dfo_startedDate').val());
        var getmonthStart   	= pdTempStart.getMonth() + 1;
        var rhmo_periodStart  	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

        var pdTempEnd     		= new Date($('#dfo_endedDate').val());
        var getmonthEnd   		= pdTempEnd.getMonth() + 1;
        var rhmo_periodEnd  	= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

		var rhmo_membermonthly 	= $('#rhmo_membermonthly').val();
		var rhmo_memberquincena = $('#rhmo_memberquincena').val();
		var rhmo_totalterm 		= $('#rhmo_totalterm').val();
		var rhmo_membertamount 	= $('#rhmo_membertamount').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_health_hmoRenewal.php',
	        data:{ 	master_key:"modalemploymentHMOConfirmationEvent", rhmo_id:rhmo_id, rhmo_EmpID:rhmo_EmpID, rhmo_ehmoID:rhmo_ehmoID, 
	        		rhmo_quoID:rhmo_quoID, rhmo_periodDate:rhmo_periodDate, rhmo_periodStart:rhmo_periodStart, rhmo_periodEnd:rhmo_periodEnd, 
	        		rhmo_membermonthly:rhmo_membermonthly, rhmo_memberquincena:rhmo_memberquincena, rhmo_totalterm:rhmo_totalterm, 
	        		rhmo_membertamount:rhmo_membertamount, rhmo_ehmoName:rhmo_ehmoName},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalemploymentHMOConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Renewed HMO Package');
					$('#dataloading').modal('show');
					$('#modalemploymentHMO').modal('hide');
					listofemploymentHMORenewal();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modalemploymentHMO').modal('hide');
					listofemploymentHMORenewal();

	        	}

	        }
	    });

	});


	$('#listofemploymentHMORenewal').on('click','a',function(){

	    var arrhmorenewal 		= $(this).attr('id').split("*+*+*");
	    var rhmo_Key 			= arrhmorenewal[0];
	    var rhmo_id				= arrhmorenewal[1];
	    var rhmo_ehmoParticular = arrhmorenewal[2];
	    var rhmo_quoParticular	= arrhmorenewal[3];
	    var rhmo_currentDate	= arrhmorenewal[4];
	    var rhmo_periodStart	= arrhmorenewal[5];
	    var rhmo_periodEnd 		= arrhmorenewal[6];
	    var rhmo_membermonthly	= arrhmorenewal[7];
	    var rhmo_memberquincena	= arrhmorenewal[8];
	    var rhmo_totalterm		= arrhmorenewal[9];
	    var rhmo_membertamount	= arrhmorenewal[10];
	    var benefitsmaxlimit 	= arrhmorenewal[11];
	    var ehmo_id				= arrhmorenewal[12];
	    var ehmo_category 		= arrhmorenewal[13];

		const SecondDate 	= new Date(rhmo_periodEnd);
		const StartDate 	= new Date(rhmo_periodStart);
		var tempMessage 	= "Renewal Coverage Date<br/>"+StartDate.toDateString()+' to '+SecondDate.toDateString();

	    if(rhmo_Key === "remove"){

	    	$('#modalemploymentHMOConfirmationRemoveID').html(rhmo_id);
	    	$('#modalemploymentHMOConfirmationRemoveTitle').html(tempMessage+'<br/> with the package of '+benefitsmaxlimit);
			$('#modalemploymentHMOConfirmationRemoveDetails').html('<b class="text-dark">HMO '+rhmo_quoParticular+
														'</b> is ready for cancellation; kindly confirm activation.');
		    $('#modalemploymentHMOConfirmationRemove').modal('show');

		}else if(rhmo_Key === "returnback"){

	    	$('#modalemploymentHMOConfirmationReturnID').html(rhmo_id);
	    	$('#modalemploymentHMOConfirmationReturnTitle').html(tempMessage+'<br/> with the package of '+benefitsmaxlimit);
			$('#modalemploymentHMOConfirmationReturnDetails').html('<b class="text-dark">HMO '+rhmo_quoParticular+
														'</b> is prepared to restore the active status; kindly confirm activation.');
		    $('#modalemploymentHMOConfirmationReturn').modal('show');

	    }else if(rhmo_Key === "edit"){

		   	$('#rhmo_id').html(rhmo_id);
			$('#ehmo_id').html(ehmo_id);
			$('#ehmo_category').html(ehmo_category);
			$('#rhmo_quoID').val(rhmo_ehmoParticular);
			$('#rhmo_ehmoID').val(rhmo_quoParticular);
			$('#dfo_periodDate').val(rhmo_currentDate);
			$('#dfo_startedDate').val(rhmo_periodStart);
	        $('#dfo_endedDate').val(rhmo_periodEnd);
			$('#rhmo_membermonthly').val(rhmo_membermonthly);
			$('#rhmo_memberquincena').val(rhmo_memberquincena);
			$('#rhmo_totalterm').val(rhmo_totalterm);
			$('#rhmo_membertamount').val(rhmo_membertamount);
	    	$('#modalemploymentHMOTitle').html('HMO : '+rhmo_quoParticular+', '+rhmo_ehmoParticular);
	    	document.getElementById("rhmo_ehmoID").disabled = true;
			// var x = document.getElementById("searchemployeeDiv");
	   		//  x.style.display = "none";
	    	$('#modalemploymentHMO').modal('show');

	    }else if(rhmo_Key === "print"){

	    	var mes_particular = $('#idEmploymentStatusParticular').html();
	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_health_hmoRenewal.php',
		        data:{ 	master_key:"listofemploymentHMORenewalprint", rhmo_id:rhmo_id, mcc_status:mcc_status, mes_particular:mes_particular, 
		        		rhmo_serial:rhmo_serial },
		        success: function(data){
					// alert(data);
					// console.log(data);
					if(mcc_status === "active"){
						if(rhmo_ehmoID == 4){
							window.open( "../reports/printlistofemploymentHMORenewal.php", "_blank");
						}else if(rhmo_ehmoID == 5){
							window.open( "../reports/printlistofemploymentHMORenewalSalary.php", "_blank");
						}else if(rhmo_ehmoID == 3){
							window.open( "../reports/printlistofemploymentHMORenewalMotorcycle.php", "_blank");
						}else{
							window.open( "../reports/printlistofemploymentHMORenewal.pshp", "_blank");
						}
						
					}else{
						window.open( "../reports/printlistofemploymentHMORenewalInactive.php", "_blank");
					}
						
				}

			});
		    	
	    }

	});

	$('#modalemploymentHMOConfirmationRemoveEvent').on('click',function(){

		var rhmo_id = $('#modalemploymentHMOConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_health_hmoRenewal.php',
	        data:{ 	master_key:"modalemploymentHMOConfirmationRemoveEvent", rhmo_id:rhmo_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modalemploymentHMOConfirmationRemove').modal('hide');
		        listofemploymentHMORenewal();
	        }
	    });

	});

	$('#modalemploymentHMOConfirmationReturnEvent').on('click',function(){

		var rhmo_id = $('#modalemploymentHMOConfirmationReturnID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_health_hmoRenewal.php',
	        data:{ 	master_key:"modalemploymentHMOConfirmationReturnEvent", rhmo_id:rhmo_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modalemploymentHMOConfirmationReturn').modal('hide');
		        listofemploymentHMORenewal();
	        }
	    });

	});


});