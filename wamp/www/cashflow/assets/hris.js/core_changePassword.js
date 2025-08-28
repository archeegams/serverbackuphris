$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
		var mutrycatch 	= $('#mutrycatch').html();
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#idErrorModal').modal('hide');
	    	$('#dataloading').modal('hide');
	    	$('#idConfirmationRemove').modal('hide');
	    	if(mutrycatch === "success"){
	    		window.location.href = "index.php";
	    	}else{
	    		$('#mutrycatch').html('error');
	    	}
	    }
   	}

	$('#changePassword').on('click', function() {
		
	    var mu_emp_id 		= $('#mu_emp_id').html();
		var oldpassword 	= $('#oldpassword').val();
	    var newpassword 	= $('#newpassword').val();
	    var reenterpassword = $('#reenterpassword').val();

	    if(newpassword === "" || newpassword === "" || reenterpassword === ""){

	    	$('#idErrorMessage').html("Error : Please Complete the Details!");
   			$('#idErrorModal').modal('show');
   			ErrorTimer = 0;

	    }else if(newpassword != reenterpassword){

	    	$('#idErrorMessage').html("Data-Relation : New Password & Re-Enter must be the Same!");
   			$('#idErrorModal').modal('show');
   			ErrorTimer = 0;

   		}else if(oldpassword === reenterpassword){

	    	$('#idErrorMessage').html("Data-Relation : Old Password & New Password must not be the Same!");
   			$('#idErrorModal').modal('show');
   			ErrorTimer = 0;

	    }else{

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_changePassword.php',
		        data:{ 	master_key:"changePassword", mu_emp_id:mu_emp_id, oldpassword:oldpassword, 
		        		newpassword:newpassword, },
		        success: function(data) {
		        	// alert(data);
		        	if(data === "nodata"){

		        		$('#idErrorMessage').html("Data-Relation : Sorry Wrong Password!");
			   			$('#idErrorModal').modal('show');
			   			ErrorTimer = 0;

		        	}else if(data === "altered"){

		        		$('#dataloadingTitle').html("Successfully Change Pasword");
			   			$('#dataloading').modal('show');
			   			ErrorTimer = 0;
			   			$('#mutrycatch').html('success');

		        	}
		        	
		        	
		        }
		    });


	    }



	});



















	$('#getEmployee').on('click','a',function(){

	    var idEmployeeInfo  = $(this).attr('id');
	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    var idEmployee 		= idEmployeeInfo.split("*+*+*");
	    var idKey 			= idEmployee[0];
	    var idEmpID 		= idEmployee[1];
	    var idFullname 		= idEmployee[2];
	    var idWorkStatus 	= idEmployee[3];
	    var idEmployeeImage = idEmployee[4];
	    var idAppID 		= idEmployee[5];
	    var idBirthDate 	= idEmployee[6];
	    var idPeriodDate 	= idEmployee[7];
	    var idPeriodRemarks = idEmployee[8];
	    var idAmount 		= idEmployee[9];
	    var idEmpRate 		= idEmployee[10];
	    var idMESparticular = idEmployee[11];
	    $('#idFullname').html(idFullname);
	    $('#idEmpID').html(idEmpID);
	    $('#idAppID').html(idAppID);
	    $('#idBirthDate').html('BirthDate : '+idBirthDate);
	    $('#idWorkStatus').html(idWorkStatus);
	    $('#idPeriodRemarks').html(idPeriodRemarks);
	    $('#idAmount').html('Php ' + idAmount);
	    $('#idEmpRate').html(idEmpRate);
	    if(idMESparticular === "Active"){
	    	$('#idMESparticular').html('<span class="badge bg-success-subtle text-success">'
	    						+ idMESparticular +'</span>');
	    }else{
	    	$('#idMESparticular').html('<span class="badge bg-danger-subtle text-danger">'
	    						+ idMESparticular +'</span>');

	    }
	    
	    $('#idBiometric').html('<span class="badge bg-warning-subtle text-warning"'+
	    				'><i class="bi bi-hand-index align-baseline me-1"></i> '+ idEmpID +'</span>');
	    $('#idImageDiv').html('<div class="card-body bg-info-subtle text-center learning-widgets'+
	    					' d-flex align-items-center justify-content-center h-100">'+ 
	    					'<img src="'+ idEmployeeImage +'" alt="" class="avatar-lg">' + 
	    					'<img src="'+ idEmployeeImage +'" alt="" class="effect" ></div>');
	    getSalaryRate();
	    getAllowances();
	  
	});

	function getSalaryRate(){
		
		var idAppID 	= $('#idAppID').html();
		var idEmpRate 	= $('#idEmpRate').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_changePassword.php',
	        data:{ 	master_key:"getSalaryRate", idAppID:idAppID, idEmpRate:idEmpRate },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#getSalaryRate').empty();
                $('#getSalaryRate').append(data);
	        }
	    });

	}

	function getAllowances(){
		
		var idAppID = $('#idAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_changePassword.php',
	        data:{ 	master_key:"getAllowances", idAppID:idAppID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#getAllowances').empty();
                $('#getAllowances').append(data);
	        }
	    });

	}




























	$('#idCompany').change(function(){

		var comp_id = $(this).children(":selected").attr("id");
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_changePassword.php',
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
	        url: 	'../assets/hris.php/core_changePassword.php',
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
		        url: 	'../assets/hris.php/core_changePassword.php',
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
		        url: 	'../assets/hris.php/core_changePassword.php',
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
	        url: 	'../assets/hris.php/core_changePassword.php',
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