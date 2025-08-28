$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	
	// $('#dataloading').modal('show');

	idCompany();
	idPeriodCover();

	function idCompany(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_current_all.php',
	        data:{ 	master_key:"idCompany", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idCompany').empty();
                $('#idCompany').append(data);
				// setTimeout(() => { $('#dataloading').modal('hide'); }, 100);
	        }
	    });

	}

	function idPeriodCover(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_current_all.php',
	        data:{ 	master_key:"idPeriodCover", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idPeriodCover').empty();
                $('#idPeriodCover').append(data);
	        }
	    });

	}

	// function getAttlog() {

	// 	$('#dataloading').modal('show');
	// 	var idPeriodCovern 	= $('#idPeriodCover').children(":selected").attr("id");
	// 	var idPeriodCover 	= idPeriodCovern.split("*+*+*");
	// 	var idEmpID 		= $('#getBionumber').html();
	// 	var idPeriodStart 	= idPeriodCover[1];
	// 	var idPeriodEnd 	= idPeriodCover[2];
	// 	var idKey 			= "timekeeping";
	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_payroll_current_all.php',
	//         data:{ 	master_key:"getPeriodCover", idKey:idKey, idEmpID:idEmpID, 
	//         		idPeriodStart:idPeriodStart, idPeriodEnd:idPeriodEnd },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	// var isResultData = data.split('*+*+*');
	//         	// $('#biometricLogs tbody').empty();
	// 			// $('#biometricLogs tbody').append(isResultData[0]);
	// 			// $('#recentactivities').empty();
	// 			// $('#recentactivities').append(isResultData[1]);
	// 			var isResultData = data.split('*+*+*');
	//         	$('#biometricLogs tbody').empty();
	// 			$('#biometricLogs tbody').append(isResultData[0]);
	// 			$('#attlogSummary').empty();
	// 			$('#attlogSummary').append(isResultData[1]);
	// 			$('#totalnumDays').html(isResultData[2]);
	// 			setTimeout(() => { $('#dataloading').modal('hide'); }, 100);
	//         }
	//     });

	// }


	$('#idCompany').change(function(){

		var comp_id = $(this).children(":selected").attr("id");
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_current_all.php',
	        data:{ 	master_key:"idBranch", comp_id:comp_id },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idBranch').empty();
                $('#idBranch').append(data);
                $('#idDeparment').empty();
                $('#idDeparment').append("<option selected id='0'>Select Your Department</option>");
                getEmployee();
	        }
	    });

	});


	$('#idBranch').change(function(){

		var branch_id = $(this).children(":selected").attr("id");
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_current_all.php',
	        data:{ 	master_key:"idDeparment", branch_id:branch_id },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idDeparment').empty();
                $('#idDeparment').append(data);
                getEmployee();
	        }
	    });

	});

	$('#idDeparment').change(function(){

		getEmployee();

	});

	function getEmployee(){
		
		var branch_id = $('#idBranch').children(":selected").attr("id");
		var depart_id = $('#idDeparment').children(":selected").attr("id");
		var period_id = $('#idPeriodCover').children(":selected").attr("id");
		var period_idn 	= period_id.split("*+*+*");
		var periodstart = period_idn[1];
		var periodend 	= period_idn[2];
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_current_all.php',
	        data:{ 	master_key:"getEmployee", branch_id:branch_id, depart_id:depart_id, 
	        		periodstart:periodstart, periodend:periodend },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#getEmployee').empty();
                $('#getEmployee').append(data);
                $('#biometricLogs tbody').empty();
                $('#totalnumDays').html('<i class="ph-calendar align-middle me-1"></i> Total Days');
                $('#attlogSummary').html('<div class="text-muted">' + 
                						'<i class="mdi mdi-checkbox-blank-circle font-size-11'+
                						' text-success me-2"></i>WD </div> <div class="vr"></div> ' + 
                						'<div class="text-muted">Sunday </div><div class="vr"></div>'
                						+'<div class="text-muted">W-PAY</div> <div class="vr"></div>' + 
                						' <div class="text-muted">Absent</div> <div class="vr"></div> '
                						+' <div class="text-muted">Undertime</div>');
	        }
	    });

	}


	$('#getEmployee').on('click','a',function(){

	    var idTimekeepingn  = $(this).attr('id');
	    var idTimekeeping 	= idTimekeepingn.split("*+*+*");
	    var idKey 			= idTimekeeping[0];
	    var idEmpID 		= idTimekeeping[1];
	    var idPeriodStart 	= idTimekeeping[2];
	    var idPeriodEnd 	= idTimekeeping[3];
	    var idFullname 		= idTimekeeping[4];
	    var idSummaryID 	= idTimekeeping[5];
	    var tks_remarks 	= idTimekeeping[6];
	    var idEmployeeImage = idTimekeeping[7];
	    $('#getBionumber').html(idEmpID);
	    $('#idFullname').html(idFullname);
	    $('#idImageDiv').html('<div class="card-body bg-info-subtle text-center learning-widgets'+
	    					' d-flex align-items-center justify-content-center h-100">'+ 
	    					'<img src="'+ idEmployeeImage +'" alt="" class="avatar-lg">' + 
	    					'<img src="'+ idEmployeeImage +'" alt="" class="effect" ></div>');
	    // $('#dataloading').modal('show');

	    // $.ajax({
	    //     type: 	'POST',
	    //     url: 	'../assets/hris.php/core_payroll_current_all.php',
	    //     data:{ 	master_key:"getPeriodCover", idKey:idKey, idEmpID:idEmpID, 
	    //     		idPeriodStart:idPeriodStart, idPeriodEnd:idPeriodEnd },
	    //     success: function(data) {
	    //     	// alert(data);
	    //     	console.log(data);
	    //     	var isResultData = data.split('*+*+*');
	    //     	$('#biometricLogs tbody').empty();
		// 		$('#biometricLogs tbody').append(isResultData[0]);
		// 		$('#attlogSummary').empty();
		// 		$('#attlogSummary').append(isResultData[1]);
		// 		$('#totalnumDays').html(isResultData[2]);
		// 		// $('#recentactivities').empty();
		// 		// $('#recentactivities').append(isResultData[1]);
		// 		setTimeout(() => { $('#dataloading').modal('hide'); }, 100);
	    //     }
	    // });
	  
	});


	




































	
	$('#biometricLogs').on('click','a',function(){

		var tks_remarks = $('#tks_remarks').html();

		if(tks_remarks === "posted"){

			$('#error_msg').html('Data-Relation : Timekeeping Attlog is Already ' 
							+ tks_remarks.toUpperCase() + '!');
			$('#iderrorModal').modal('show');

		}else{

		    var idAttloglistn  	= $(this).attr('id');
		    var idAttloglist 	= idAttloglistn.split("*#*#*");
		    var idKey 			= idAttloglist[0];
		    var idEmpID 		= idAttloglist[1];
		    var idPeriodDate 	= idAttloglist[2];
		    var idPeriodTime 	= idAttloglist[3];
		    var idPeriodTimein 	= idAttloglist[4];
		    var idPeriodMinutes = idAttloglist[5];

		    if(idKey === "idFirstInLate"){

		    	$('#idEmpID').html(idEmpID);
			    $('#idPeriodDate').html(idPeriodDate);
			    $('#idPeriodTime').html(idPeriodTime);
			    $('#idPeriodTimein').html(idPeriodTimein);
			    $('#idPeriodMinutes').html(idPeriodMinutes);
			    $('#idAttloglist_remark').html('Office Hour');

			    $('#idAttloglist_tardinessdate').html('TARDINESS DATE : ' + idPeriodDate);
			    $('#idAttloglist_tardinesstime').html('<i class="ph-clock-afternoon-bold ' + 
			    								'align-middle me-1"></i>' 
			    								+ idPeriodTime + ' • ' + idPeriodTimein);
			    $('#idAttloglist_tardinessdminutes').html('Note : Please Double check before to ' 
			    								+ 'Confirm <b class="text-primary-emphasis">' 
			    								+ idPeriodMinutes + ' minute(s)</b> Tardiness!');
			    $('#idAttloglist_tardinessFirstIn').modal('show');

			}else if(idKey === "idBreakTimeLate"){

				var idDeductionLate = 0;
				var idDeductionMin 	= 0;
				if(idPeriodMinutes > 60){
					idDeductionMin 	= 60;
					idDeductionLate = idPeriodMinutes - 60;
			    	
			    	$('#bidAttloglist_remark').html('Lunchtime');

			    }else{
			    	idDeductionLate = idPeriodMinutes;
			    }

				$('#bidEmpID').html(idEmpID);
			    $('#bidPeriodDate').html(idPeriodDate);
			    $('#bidPeriodTime').html(idPeriodTime);
			    $('#bidPeriodTimein').html(idPeriodTimein);
			    $('#bidPeriodMinutes').html(idDeductionLate);
			    $('#bidMinDeduction').html(idDeductionMin);
			    $('#bidMinTotal').html(idPeriodMinutes);

			    $('#bidAttloglist_tardinessdate').html('TARDINESS DATE : ' + idPeriodDate);
			    $('#bidAttloglist_tardinesstime').html('<i class="ph-clock-afternoon-bold ' + 
			    								'align-middle me-1"></i>' 
			    								+ idPeriodTime + ' • ' + idPeriodTimein);
			    $('#bidAttloglist_tardinessdminutes').html('Note : Please Double check before to ' 
			    								+ 'Confirm <b class="text-primary-emphasis">' 
			    								+ idDeductionLate + ' minute(s)</b> Tardiness!');
			    $('#idAttloglist_tardinessBreakTime').modal('show');

			}else if(idKey === "idSnackTimeLate"){

				var idDeductionLate = 0;
				var idDeductionMin 	= 0;
				if(idPeriodMinutes > 15){
					idDeductionMin 	= 15;
					idDeductionLate = idPeriodMinutes - 15;
			    	
			    	$('#bidAttloglist_remark').html('Breaktime');

			    }else{
			    	idDeductionLate = idPeriodMinutes;
			    }

				$('#bidEmpID').html(idEmpID);
			    $('#bidPeriodDate').html(idPeriodDate);
			    $('#bidPeriodTime').html(idPeriodTime);
			    $('#bidPeriodTimein').html(idPeriodTimein);
			    $('#bidPeriodMinutes').html(idDeductionLate);
			    $('#bidMinDeduction').html(idDeductionMin);
			    $('#bidMinTotal').html(idPeriodMinutes);

			    $('#bidAttloglist_tardinessdate').html('TARDINESS DATE : ' + idPeriodDate);
			    $('#bidAttloglist_tardinesstime').html('<i class="ph-clock-afternoon-bold ' + 
			    								'align-middle me-1"></i>' 
			    								+ idPeriodTime + ' • ' + idPeriodTimein);
			    $('#bidAttloglist_tardinessdminutes').html('Note : Please Double check before to ' 
			    								+ 'Confirm <b class="text-primary-emphasis">' 
			    								+ idDeductionLate + ' minute(s)</b> Tardiness!');
			    $('#idAttloglist_tardinessBreakTime').modal('show');

		    }
			    

		}
	  
	});

	$('#idAttloglist_tardinessFirstInConfirm').on('click', function() {
		
		var idEmpID 		= $('#idEmpID').html();
	    var idPeriodDate 	= $('#idPeriodDate').html();
	    var idPeriodTime 	= $('#idPeriodTime').html();
	    var idPeriodTimein 	= $('#idPeriodTimein').html();
	    var idPeriodMinutes = $('#idPeriodMinutes').html();
	    var idMinDeduction 	= 0;
	    var idMinTotal 		= $('#idPeriodMinutes').html();
	    var idPeriodRemarks = $('#idAttloglist_remark').html();
		var msgbox 	= confirm('Are you sure you want to Deduct ' + idPeriodMinutes 
					+ ' minute(s) Tardiness?!');
        if(msgbox === true){

            $.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_payroll_current_all.php',
		        data:{ 	master_key:"idAttloglist_TardinessFirstIn", idEmpID:idEmpID, 
		        		idPeriodDate:idPeriodDate, idPeriodTime:idPeriodTime, 
		        		idPeriodTimein:idPeriodTimein, idPeriodMinutes:idPeriodMinutes, 
		        		idMinDeduction:idMinDeduction, idMinTotal:idMinTotal, 
		        		idPeriodRemarks:idPeriodRemarks, },
		        success: function(data) {
		        	// alert(data);
		        	if(data == 1){
		        		alert('Data-Relation : ' + idPeriodMinutes 
		        				+ ' minute(s) Tardiness is Successfully Deducted!');
		        		setTimeout(() => { $('#idAttloglist_tardinessFirstIn').modal('hide'); }, 100);
		        		getAttlog();
		        	}else if(data == 2){
		        		alert('Data-Relation : Failed Deduction , ' + idPeriodMinutes 
		        				+ ' minute(s) Tardiness is Already Deducted!');
		        		setTimeout(() => { $('#idAttloglist_tardinessFirstIn').modal('hide'); }, 100);
		        	}
		        	
		        	
		        }
		    });

        }


	});

	$('#idAttloglist_tardinessBreakTimeConfirm').on('click', function() {
		
		var idEmpID 		= $('#bidEmpID').html();
	    var idPeriodDate 	= $('#bidPeriodDate').html();
	    var idPeriodTime 	= $('#bidPeriodTime').html();
	    var idPeriodTimein 	= $('#bidPeriodTimein').html();
	    var idPeriodMinutes = $('#bidPeriodMinutes').html();
	    var idPeriodRemarks = $('#bidAttloglist_remark').html();
	    var idMinDeduction 	= $('#bidMinDeduction').html();
	    var idMinTotal 		= $('#bidMinTotal').html();
		var msgbox 	= confirm('Are you sure you want to Deduct ' + idPeriodMinutes 
					+ ' minute(s) Tardiness?!');
        if(msgbox === true){

            $.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_payroll_current_all.php',
		        data:{ 	master_key:"idAttloglist_TardinessFirstIn", idEmpID:idEmpID, 
		        		idPeriodDate:idPeriodDate, idPeriodTime:idPeriodTime, 
		        		idPeriodTimein:idPeriodTimein, idPeriodMinutes:idPeriodMinutes, 
		        		idMinDeduction:idMinDeduction, idMinTotal:idMinTotal, 
		        		idPeriodRemarks:idPeriodRemarks, },
		        success: function(data) {
		        	// alert(data);
		        	if(data == 1){
		        		alert('Data-Relation : ' + idPeriodMinutes 
		        				+ ' minute(s) Tardiness is Successfully Deducted!');
		        	setTimeout(() => { $('#idAttloglist_tardinessBreakTime').modal('hide'); }, 100);
		        		getAttlog();
		        	}else if(data == 2){
		        		alert('Data-Relation : Failed Deduction , ' + idPeriodMinutes 
		        				+ ' minute(s) Tardiness is Already Deducted!');
		        	setTimeout(() => { $('#idAttloglist_tardinessBreakTime').modal('hide'); }, 100);
		        	}
		        	
		        	
		        }
		    });

        }


	});



	$('#idAttloglist_table').on('click','a',function(){

	    var idAttloglisttn  = $(this).attr('id');
	    var idAttloglistt 	= idAttloglisttn.split("*+*+*");
	    var idStatus 		= idAttloglistt[0];
	    var idAttlogID 		= idAttloglistt[1];
	    var idDate 			= idAttloglistt[2];
	    var idEmpID 		= idAttloglistt[3];
	    var idTime 			= idAttloglistt[4];

	    var msgbox 	= confirm("Are you sure you want to " + idStatus + " attlog time : " 
	    			+ idTime + " ?");
        if(msgbox === true){

            $.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_payroll_current_all.php',
		        data:{ 	master_key:"idAttloglist_table", idStatus:idStatus, idAttlogID:idAttlogID, 
		        		idDate:idDate, idEmpID:idEmpID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					// $('#idAttloglist_table tbody').empty();
					// $('#idAttloglist_table tbody').append(data);
					var isResultData = data.split('*#*#*');
					$('#idAttloglist_table tbody').empty();
					$('#idAttloglist_table tbody').append(isResultData[0]);
					$('#idAttloglist_count').html(isResultData[1]);
		        }
		    });

        }

	  
	});


	$('#idAttloglist_modalClose').on('click',function(){

		var idInactivecnt 	= $('#idAttloglist_count').html();
		
		if(idInactivecnt != 0){

			getAttlog();

		}
		

	});
	


	$('#getEmployee').on('click','button',function(){

	    var idTimekeepingn  = $(this).attr('id');
	    var idTimekeeping 	= idTimekeepingn.split("*+*+*");
	    var idKey 			= idTimekeeping[0];
	    var idEmpID 		= idTimekeeping[1];
	    var idPeriodStart 	= idTimekeeping[2];
	    var idPeriodEnd 	= idTimekeeping[3];
	    var idFullname 		= idTimekeeping[4];
	    var idSummaryID 	= idTimekeeping[5];
	    var tks_remarks 	= idTimekeeping[6];
	    $('#getBionumber').html(idEmpID);
	    $('#getFullname').html(idFullname);
	    $('#tks_remarks').html(tks_remarks);

	    if(idKey === "idAttlogRemove"){

	    	$('#idAttloglist_remove').modal('show');

	    }else if(idKey === "idAttlogStatus"){

			$('#EmployeeName').html(idFullname);
			$('#tks_id').html(idSummaryID);
			$('#tks_empID').html(idEmpID);
			$('#tks_periodStart').html(idPeriodStart);
			$('#tks_periodEnd').html(idPeriodEnd);
	    	$('#idAttloglist_Posting').modal('show');

	    }
	  
	});

	$('#idAttloglist_PostingConfirm').on('click', function() {
		
		var tks_id 			= $('#tks_id').html();
		var tks_empID 		= $('#tks_empID').html();
		var tks_periodStart = $('#tks_periodStart').html();
		var tks_periodEnd 	= $('#tks_periodEnd').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_current_all.php',
	        data:{ 	master_key:"idAttloglist_PostingConfirm", tks_id:tks_id, 
	        		tks_empID:tks_empID, tks_periodStart:tks_periodStart, 
	        		tks_periodEnd:tks_periodEnd, },
	        success: function(data) {
	        	// alert(data);
	        	getEmployee();
	        	setTimeout(() => { $('#idAttloglist_Posting').modal('hide'); }, 100);
	        }
	    });


	});
	

	

});