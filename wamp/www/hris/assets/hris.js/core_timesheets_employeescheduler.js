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

   	selectlistofmasterfiledutyhours();
   	// showlistofmasterfilescheduler();

   	function showlistofmasterfilescheduler(){

		var EmpID 	= $('#EmpID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_employeescheduler.php',
	        data:{ 	master_key:"showlistofmasterfilescheduler", EmpID:EmpID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showlistofmasterfilescheduler').empty();
                $('#showlistofmasterfilescheduler').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}

   	function selectlistofmasterfiledutyhours(){
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfiledutyhours",},
	        success: function(data) {
	        	$('#ttsd_tdhID').empty();
                $('#ttsd_tdhID').append(data);
	        }
	    });
	}

   	$('#searchemployee').on('input', function() {
		showlistofmasterfileemployee();
	});

	$('#showlistofmasterfileemployee').on('click','a',function(){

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
	    var AppID			= idEmployee[8];
	    var mes_particular	= idEmployee[9];
	    var compName		= idEmployee[10];

	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID);
	    $('#AppID').html(AppID);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-info ms-1"></i></h5>');

	    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
	    $('#idEmpCompanyID').html(idEmpCompanyID);
	    $('#idEmploymentWorkStatusParticular').html(idEmpWorkStatus);
	    $('#ttsd_posName').html(idEmpPosition);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#searchemployee').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#compName').html(compName);
	    var x = document.getElementById("searchemployeedivision");
	    x.style.display = "none";
	    showlistofmasterfilescheduler();

	});


	function showlistofmasterfileemployee(){
		
		var searchemployee = $('#searchemployee').val();
		var x = document.getElementById("searchemployeedivision");
		if(searchemployee === ""){

			$('#showlistofmasterfileemployee').empty();
			x.style.display = "none";
			$('#EmpID').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_employeescheduler.php',
		        data:{ 	master_key:"getEmployee", searchemployee:searchemployee},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                if(data == 0){
						$('#showlistofmasterfileemployee').empty();
						x.style.display = "none";
						$('#EmpID').html('0');
					}else{
						x.style.display = "block";
						$('#showlistofmasterfileemployee').empty();
	                	$('#showlistofmasterfileemployee').append(data);
	                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
					}

		        }
		    });

		}
	}


	$('#btnNewscheduler').on('click',function(){

		var EmpID 	= $('#EmpID').html();
		if(EmpID == 0){
			$('#modalerrorhandlermessage').html('Data-Relation : please select employee!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;
		}else{
			$('#ttsd_id').html('0');
			$('#modaldutyhoursscheduleTitle').html("New Shifting Hours");
			$('#modaldutyhoursschedule').modal('show');
		}

	});

	$('#modaldutyhoursscheduleSave').on('click',function(){

		var EmpID 				= $('#EmpID').html();
		var ttsd_id 			= $('#ttsd_id').html();
		var ttsd_tdhID 			= $('#ttsd_tdhID').children(":selected").attr("id");
		var ttsd_tdhName 		= $('#ttsd_tdhID').val();
		var ttsd_periodDays 	= $('#ttsd_periodDays').val();

		var pdTempStart 		= new Date($('#ta_periodStart').val());
		var getmonthStart 		= pdTempStart.getMonth() + 1;
		var ttsd_periodStart 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempEnd 			= new Date($('#ta_periodEnd').val());
		var getmonthEnd 		= pdTempEnd.getMonth() + 1;
		var ttsd_periodEnd 		= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

		if(ttsd_periodStart === ""  || ttsd_periodEnd === "" || ttsd_tdhID == 0 || ttsd_tdhID == null || ttsd_periodDays == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : please complete the requirements');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modaldutyhoursscheduleconfirmationTitle').html('Schedule : '+ttsd_tdhName+' is Ready');
			$('#modaldutyhoursscheduleconfirmation').modal('show');

		}

	});

	$('#modaldutyhoursscheduleconfirmationEvent').on('click',function(){

		var EmpID 				= $('#EmpID').html();
		var ttsd_id 			= $('#ttsd_id').html();
		var ttsd_tdhID 			= $('#ttsd_tdhID').children(":selected").attr("id");
		var ttsd_tdhName 		= $('#ttsd_tdhID').val();
		var ttsd_periodDays 	= $('#ttsd_periodDays').val();

		var arrschedule 		= ttsd_tdhID.split('*+*+*');

		var tdh_id 				= arrschedule[0];
		var tdh_timein  		= arrschedule[1];
		var tdh_timeout 		= arrschedule[2];
		var tdh_break 			= arrschedule[3];
		var tdh_hours 			= arrschedule[4];

		var pdTempStart 		= new Date($('#ta_periodStart').val());
		var getmonthStart 		= pdTempStart.getMonth() + 1;
		var ttsd_periodStart 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempEnd 			= new Date($('#ta_periodEnd').val());
		var getmonthEnd 		= pdTempEnd.getMonth() + 1;
		var ttsd_periodEnd 		= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_employeescheduler.php',
	        data:{ 	master_key:"modaldutyhoursscheduleconfirmationEvent", EmpID:EmpID, ttsd_id:ttsd_id, ttsd_periodDays:ttsd_periodDays, 
	        		tdh_id:tdh_id, tdh_timein:tdh_timein, tdh_timeout:tdh_timeout, tdh_break:tdh_break, tdh_hours:tdh_hours, 
	        	ttsd_periodStart:ttsd_periodStart, ttsd_periodEnd:ttsd_periodEnd, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modaldutyhoursscheduleconfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#modaldutyhoursschedule').modal('hide');
					showlistofmasterfilescheduler();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : Duplicate not Allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modaldutyhoursschedule').modal('hide');
					showlistofmasterfilescheduler();

	        	}

	        }
	    });

	});

	$('#showlistofmasterfilescheduler').on('click','a',function(){

	    var arrtschedule 	= $(this).attr('id');
	    var arrschedule 	= arrtschedule.split("*+*+*");
	    var arrscheduleKey 	= arrschedule[0];
	    var ttsd_id			= arrschedule[1];
	    var ttsd_periodStart= arrschedule[2];
	    var ttsd_periodEnd 	= arrschedule[3];
	    var ttsd_periodDays	= arrschedule[4];
	    var ttsd_timein		= arrschedule[5];
	    var ttsd_timeout 	= arrschedule[6];
	    var ttsd_break		= arrschedule[7];
	    var ttsd_hours		= arrschedule[8];
	    var ttsd_tdhID 		= arrschedule[9];
	    var tdh_particular	= arrschedule[10];




	    if(arrscheduleKey === "remove"){

	    	$('#modaldutyhoursscheduleconfirmationRemoveID').html(ttsd_id);
		    $('#modaldutyhoursscheduleconfirmationRemoveTitle').html('Schedule : '+tdh_particular+', Force Deletion is Ready');
		    $('#modaldutyhoursscheduleconfirmationRemove').modal('show');

	    }else if(arrscheduleKey === "edit"){

	    	$('#ttsd_id').html(ttsd_id);
	    	$('#ttsd_tdhID').val(tdh_particular);
	    	$('#ta_periodStart').val(ttsd_periodStart);
	    	$('#ta_periodEnd').val(ttsd_periodEnd);
	    	$('#ttsd_periodDays').val(ttsd_periodDays);
	    	$('#modaldutyhoursscheduleTitle').html("Alteration Shifting #"+ttsd_id);
			var x = document.getElementById("searchemployeedivision");
	   		 x.style.display = "none";
	    	$('#modaldutyhoursschedule').modal('show');

	    // }else if(arrscheduleKey === "print"){

	    // 	var mes_particular = $('#idEmploymentStatusParticular').html();
	    // 	$.ajax({
	    //     	type: 	'POST',
		//         url: 	'../assets/hris.php/core_timesheets_employeescheduler.php',
		//         data:{ 	master_key:"showlistofmasterfileschedulerprint", ttsd_id:ttsd_id, mcc_status:mcc_status, mes_particular:mes_particular, 
		//         		ttsd_serial:ttsd_serial },
		//         success: function(data){
		// 			// alert(data);
		// 			// console.log(data);
		// 			if(mcc_status === "active"){
		// 				if(ttsd_mccID == 4){
		// 					window.open( "../reports/printshowlistofmasterfilescheduler.php", "_blank");
		// 				}else if(ttsd_mccID == 5){
		// 					window.open( "../reports/printshowlistofmasterfileschedulerSalary.php", "_blank");
		// 				}else if(ttsd_mccID == 3){
		// 					window.open( "../reports/printshowlistofmasterfileschedulerMotorcycle.php", "_blank");
		// 				}else{
		// 					window.open( "../reports/printshowlistofmasterfilescheduler.php", "_blank");
		// 				}
						
		// 			}else{
		// 				window.open( "../reports/printshowlistofmasterfileschedulerInactive.php", "_blank");
		// 			}
						
		// 		}

		// 	});
		    	
	    }

	});


	$('#modaldutyhoursscheduleconfirmationRemoveEvent').on('click',function(){

		var ttsd_id = $('#modaldutyhoursscheduleconfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_employeescheduler.php',
	        data:{ 	master_key:"modaldutyhoursscheduleconfirmationRemoveEvent", ttsd_id:ttsd_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modaldutyhoursscheduleconfirmationRemove').modal('hide');
		        showlistofmasterfilescheduler();
	        }
	    });

	});


	$('#ta_periodStart').on('input', function() {
		periodnumberofdays();
	});

   	$('#ta_periodEnd').on('input', function() {
		periodnumberofdays();
	});

   	function periodnumberofdays() {

   		var ta_periodStart 	= $('#ta_periodStart').val();
   		var ta_periodEnd 	= $('#ta_periodEnd').val();
		var FirstDate 		= new Date(ta_periodStart);
		var SecondDate 		= new Date(ta_periodEnd);

		if(FirstDate > SecondDate){
			// $('#modalerrorhandlermessage').html("Data-Relation : The beginning date must be less than the ending date.");
			// $('#modalerrorhandler').modal('show');
			// ErrorTimer = -1;
			$('#ttsd_periodDays').val('1');
			$('#ta_periodEnd').val(ta_periodStart);
		}else{
			const diffTime 		= Math.abs(SecondDate - FirstDate);
			const diffDays 		= Math.ceil(diffTime / (1000 * 60 * 60 * 24));
			const totaldays 	= diffDays + 1;
			$('#ttsd_periodDays').val(totaldays);
		}
			

   	}



});