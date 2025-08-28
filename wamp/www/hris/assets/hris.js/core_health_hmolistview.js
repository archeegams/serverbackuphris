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

   	// showlistofmasterfileemployeehmo();
   	// listofmasterfileHMO();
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
			// listofemploymentHMORenewal();
		}
	});
























	


   	function listofmasterfileHMO(){

   		var mes_particular = $('#idEmploymentStatusParticular').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfileHMO", mes_particular:mes_particular },
	        success: function(data) {
	        	$('#ehmo_mbhID').empty();
                $('#ehmo_mbhID').append(data);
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


	$('#ehmo_mbhID').change(function(){

		var getempStatus 	= $('#idEmploymentStatusParticular').html();
		var ehmo_mbhID 		= $(this).children(":selected").attr("id");

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_health_hmolistview.php',
	        data:{ 	master_key:"idInitialPurpose", ehmo_mbhID:ehmo_mbhID },
	        success: function(data) {
	        	$('#ehmo_purpose').val(data);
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
	    $('#ehmo_posName').html(idEmpPosition);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#searchemployee').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#compName').html(compName);
	    var x = document.getElementById("searchemployeeDiv");
	    x.style.display = "none";
	    showlistofmasterfileemployeehmo();

	});

	function showlistofmasterfileemployeehmo(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_health_hmolistview.php',
	        data:{ 	master_key:"showlistofmasterfileemployeehmo", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showlistofmasterfileemployeehmo').empty();
                $('#showlistofmasterfileemployeehmo').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}

	$('#employmentHMOnewbutton').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
		var EmpWSParticular = $('#idEmploymentWorkStatusParticular').html();
		var searchemployee 	= $('#searchemployee').val();

		if(EmpID == 0 && EmpAppID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation :  please select employee');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else if(EmpWSParticular != "Regular"){

			$('#modalerrorhandlermessage').html('Data-Relation : HMO is for regular employee only!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#ehmo_id').html('0');
			$('#ehmo_EmpName').val(searchemployee);
			$('#ehmo_particular').val('');
			$('#modalemploymentHMOTitle').html("New HMO ("+EmpParticular+")");
			$('#modalemploymentHMO').modal('show');
			
		}

	});

	$('#modalemploymentHMOSave').on('click',function(){

		var ehmo_id 		= $('#ehmo_id').html();
		var ehmo_EmpID 		= $('#EmpID').html();
		var ehmo_mbhID 		= $('#ehmo_mbhID').children(":selected").attr("id");
		var ehmo_mbhIDName 	= $('#ehmo_mbhID').val();
		var ehmo_particular = $('#ehmo_particular').val();
		var ehmo_EmpName 	= $('#ehmo_EmpName').val();
		var ehmo_status 	= $('#ehmo_status').val();
		var ehmo_category 	= $('#ehmo_category').val();

		var pdTempPeriod 	= new Date($('#dfo_periodDate').val());
        var getmonthPeriod  = pdTempPeriod.getMonth() + 1;
        var ehmo_periodDate  = pdTempPeriod.getFullYear()+'-'+getmonthPeriod+'-'+pdTempPeriod.getDate();

		if(ehmo_status == null 
					|| ehmo_mbhID == 0 || ehmo_mbhID == null 
						|| ehmo_particular === "" || ehmo_EmpName === "" 
							|| ehmo_category === "" || ehmo_category == null ){

			$('#modalerrorhandlermessage').html('Data-Relation : Please complete the Required Information!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modalemploymentHMOConfirmationTitle').html('HMO : '+ehmo_mbhIDName+', Details:'+ehmo_particular+' is Ready');
			$('#modalemploymentHMOConfirmation').modal('show');

		}

	});

	$('#modalemploymentHMOConfirmationEvent').on('click',function(){

		var ehmo_id 		= $('#ehmo_id').html();
		var ehmo_EmpID 		= $('#EmpID').html();
		var ehmo_mbhID 		= $('#ehmo_mbhID').children(":selected").attr("id");
		var ehmo_mbhIDName 	= $('#ehmo_mbhID').val();
		var ehmo_particular = $('#ehmo_particular').val();
		var ehmo_EmpName 	= $('#ehmo_EmpName').val();
		var ehmo_status 	= $('#ehmo_status').val();
		var ehmo_category 	= $('#ehmo_category').val();

		var pdTempPeriod 	= new Date($('#dfo_periodDate').val());
        var getmonthPeriod  = pdTempPeriod.getMonth() + 1;
        var ehmo_periodDate  = pdTempPeriod.getFullYear()+'-'+getmonthPeriod+'-'+pdTempPeriod.getDate();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_health_hmolistview.php',
	        data:{ 	master_key:"modalemploymentHMOConfirmationEvent", ehmo_id:ehmo_id, ehmo_EmpID:ehmo_EmpID, ehmo_mbhID:ehmo_mbhID, 
	        		ehmo_particular:ehmo_particular, ehmo_EmpName:ehmo_EmpName, ehmo_status:ehmo_status, ehmo_periodDate:ehmo_periodDate, 
	        		ehmo_category:ehmo_category},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalemploymentHMOConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#modalemploymentHMO').modal('hide');
					showlistofmasterfileemployeehmo();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modalemploymentHMO').modal('hide');
					showlistofmasterfileemployeehmo();

	        	}

	        }
	    });

	});


	$('#showlistofmasterfileemployeehmo').on('click','a',function(){

	    var idEmpHMOTemp 	= $(this).attr('id');
	    var idEmpHMO 		= idEmpHMOTemp.split("*+*+*");
	    var idEmpHMOKey 	= idEmpHMO[0];
	    var ehmo_id			= idEmpHMO[1];
	    var mbh_particular 	= idEmpHMO[2];
	    var ehmo_particular	= idEmpHMO[3];
	    var ehmo_status		= idEmpHMO[4];
	    var historycount 	= idEmpHMO[5];
	    var dfo_periodDate	= idEmpHMO[6];
	    var ehmo_category 	= idEmpHMO[7];
	    var ehmo_EmpName 	= idEmpHMO[8];

	    if(idEmpHMOKey === "remove"){

	    	$('#modalemploymentHMOConfirmationRemoveID').html(ehmo_id);
		    $('#modalemploymentHMOConfirmationRemoveTitle').html('HMO : '+mbh_particular+',<br/>Details: '+
		    												ehmo_particular+',<br/>Force Deletion is Ready');
		    $('#modalemploymentHMOConfirmationRemove').modal('show');

	    }else if(idEmpHMOKey === "edit"){

	    	$('#ehmo_id').html(ehmo_id);
	    	$('#ehmo_mbhID').val(mbh_particular);
	    	$('#ehmo_particular').val(ehmo_particular);
	    	$('#ehmo_status').val(ehmo_status);
	    	$('#dfo_periodDate').val(dfo_periodDate);
	    	$('#ehmo_category').val(ehmo_category);
	    	$('#ehmo_EmpName').val(ehmo_EmpName);
	    	$('#modalemploymentHMOTitle').html('Alteration of HMO : '+mbh_particular+',<br/>Details: '+ehmo_particular);
			var x = document.getElementById("searchemployeeDiv");
	   		 x.style.display = "none";
	    	$('#modalemploymentHMO').modal('show');

	    }else if(idEmpHMOKey === "print"){

	    	var mes_particular = $('#idEmploymentStatusParticular').html();
	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_health_hmolistview.php',
		        data:{ 	master_key:"showlistofmasterfileemployeehmoprint", ehmo_id:ehmo_id, mcc_status:mcc_status, mes_particular:mes_particular, 
		        		ehmo_serial:ehmo_serial },
		        success: function(data){
					// alert(data);
					// console.log(data);
					if(mcc_status === "active"){
						if(ehmo_mbhID == 4){
							window.open( "../reports/printshowlistofmasterfileemployeehmo.php", "_blank");
						}else if(ehmo_mbhID == 5){
							window.open( "../reports/printshowlistofmasterfileemployeehmoSalary.php", "_blank");
						}else if(ehmo_mbhID == 3){
							window.open( "../reports/printshowlistofmasterfileemployeehmoMotorcycle.php", "_blank");
						}else{
							window.open( "../reports/printshowlistofmasterfileemployeehmo.pshp", "_blank");
						}
						
					}else{
						window.open( "../reports/printshowlistofmasterfileemployeehmoInactive.php", "_blank");
					}
						
				}

			});
		    	
	    }

	});

	$('#modalemploymentHMOConfirmationRemoveEvent').on('click',function(){

		var ehmo_id = $('#modalemploymentHMOConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_health_hmolistview.php',
	        data:{ 	master_key:"modalemploymentHMOConfirmationRemoveEvent", ehmo_id:ehmo_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modalemploymentHMOConfirmationRemove').modal('hide');
		        showlistofmasterfileemployeehmo();
	        }
	    });

	});


});