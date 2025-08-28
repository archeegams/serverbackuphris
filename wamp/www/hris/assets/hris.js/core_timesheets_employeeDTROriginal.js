$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });
   	
	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#idErrorModal').modal('hide');
	    	$('#dataloading').modal('hide');
	    }
   	}

   	$('#dataloadingTitle').html("Please Wait!");
	$('#dataloading').modal('show');
	selectlistofmasterfilecompanyfirstresult();
	selectlistofmasterfilecompany();
	showtimekeepingperiodcoverDTR();

	function selectlistofmasterfilecompany(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilecompany", },
	        success: function(data) {
	        	$('#selectlistofmasterfilecompany').empty();
                $('#selectlistofmasterfilecompany').append(data);
	        }
	    });

	}

	function showtimekeepingperiodcoverDTR(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showtimekeepingperiodcoverDTR", },
	        success: function(data) {
	        	$('#showtimekeepingperiodcoverDTR').empty();
                $('#showtimekeepingperiodcoverDTR').append(data);
	        }
	    });

	}

	$('#selectlistofmasterfilecompany').change(function(){

		var comp_id = $('#selectlistofmasterfilecompany').children(":selected").attr("id");
		$('#comp_id').html(comp_id);
		selectlistofmasterfilebranch();
		selectlistofmasterfilebranchfirstresult();

	});

	function selectlistofmasterfilebranch(){

		var comp_id = $('#comp_id').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilebranch", comp_id:comp_id },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#selectlistofmasterfilebranch').empty();
                $('#selectlistofmasterfilebranch').append(data);
	        }
	    });

	}

	function selectlistofmasterfilecompanyfirstresult(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilecompanyfirstresult", },
	        success: function(data) {
	        	$('#comp_id').html(data);
	        	selectlistofmasterfilebranchfirstresult();
	        	selectlistofmasterfilebranch();
	        }
	    });

	}

	function selectlistofmasterfilebranchfirstresult(){

		var comp_id = $('#comp_id').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilebranchfirstresult", comp_id:comp_id },
	        success: function(data) {
	        	$('#branch_id').html(data);
	        	selectlistofmasterfiledepartment();
	        }
	    });

	}

	$('#selectlistofmasterfilebranch').change(function(){

		var branch_id = $('#selectlistofmasterfilebranch').children(":selected").attr("id");
		$('#branch_id').html(branch_id);
		selectlistofmasterfiledepartment();

	});


	function selectlistofmasterfiledepartment(){

		var comp_id 	= $('#comp_id').html();
		var branch_id 	= $('#branch_id').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfiledepartment", comp_id:comp_id, branch_id:branch_id },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#selectlistofmasterfiledepartment').empty();
                $('#selectlistofmasterfiledepartment').append(data);
                showlistofmasterfileemployeewithdepartment();
	        }
	    });

	}

	$('#selectlistofmasterfiledepartment').change(function(){

		showlistofmasterfileemployeewithdepartment();

	});


	function showlistofmasterfileemployeewithdepartment(){
		
		var comp_id 	= $('#selectlistofmasterfilecompany').children(":selected").attr("id");
		var branch_id 	= $('#selectlistofmasterfilebranch').children(":selected").attr("id");
		var dep_ID 		= $('#selectlistofmasterfiledepartment').children(":selected").attr("id");
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showlistofmasterfileemployeewithdepartment", comp_id:comp_id, branch_id:branch_id, dep_ID:dep_ID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showlistofmasterfileemployeewithdepartment').empty();
                $('#showlistofmasterfileemployeewithdepartment').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}

	$('#showlistofmasterfileemployeewithdepartment').on('click','a',function(){

	    var temployeeinfo  	= $(this).attr('id');
	    var employeeinfo 	= temployeeinfo.split("*+*+*");
	    var employeeKey 	= employeeinfo[0];
	    var employeeID 		= employeeinfo[1];
	    var employeeName 	= employeeinfo[2];
	    $('#dtrEmpID').html(employeeID);
	    $('#dtremployeeName').html('<i class="ri-user-3-fill align-middle me-1 text-muted"></i> '+employeeName);
		showlistofmasterfilebiometric();
	  
	});


	function showlistofmasterfilebiometric() {

	    var employeeID 		= $('#dtrEmpID').html();
	    var arrperiodcover 	= $('#showtimekeepingperiodcoverDTR').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split("*+*+*");
		var resperiondstart = resperiodcover[0];
		var resperiondend 	= resperiodcover[1];
		$('#dataloadingTitle').html("Please Wait!");
		$('#dataloading').modal('show');

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
	        data:{ 	master_key:"showlistofmasterfilebiometric", EmpID:employeeID, resperiondstart:resperiondstart, resperiondend:resperiondend },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var isResultData = data.split('*+*+*');
	        	$('#showlistofmasterfilebiometric tbody').empty();
				$('#showlistofmasterfilebiometric tbody').append(isResultData[0]);
				$('#attlogSummary').empty();
				$('#attlogSummary').append(isResultData[1]);
				$('#totalnumDays').html(isResultData[2]);
				$('#summaryparticular').html(isResultData[3]);
				// alert(isResultData[3]);
				// $('#recentactivities').empty();
				// $('#recentactivities').append(isResultData[1]);
				setTimeout(() => { $('#dataloading').modal('hide'); }, 100);
	        }
	    });
	}
























	$('#showlistofmasterfilebiometric').on('click','button',function(){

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
		    
		    if(idKey === 'edit'){

		    	$('#idAttloglist_date').html('ATTLOG DATE : ' + idPeriodDate);
		    	$('#idAttloglist_modal').modal('show');
		    	$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_timesheets_current_all.php',
			        data:{ 	master_key:"idAttloglist", idKey:idKey, idEmpID:idEmpID, 
			        		idPeriodDate:idPeriodDate },
			        success: function(data) {
			        	// alert(data);
			        	// console.log(data);
			        	var isResultData = data.split('*#*#*');
						$('#idAttloglist_table tbody').empty();
						$('#idAttloglist_table tbody').append(isResultData[0]);
						$('#idAttloglist_count').html(isResultData[1]);
			        }
			    });

		    }else if(idKey === 'idEntrynoinout'){

		    	var idPeriodStart 	= idAttloglist[3];
		    	var idPeriodEnd 	= idAttloglist[4];
		    	idNoinout();
		    	$('#timepicker-example').val('');
		    	$('#idmtnio_date').html(idPeriodDate);
		    	$('#idAttloglist_noinouttime').html('<i class="ph-clock-afternoon-bold ' + 
		    								'align-middle me-1"></i> ' 
		    								+ idPeriodStart + ' • ' + idPeriodEnd);
		    	$('#idAttloglist_noinoutDate').html('NOINOUT DATE : ' + idPeriodDate);
		    	$('#idAttloglist_noinout').modal('show');
		    
		    }else if(idKey === 'idEntrynoinoutErr'){

		    	var idPeriodStart 	= idAttloglist[3];
		    	idNoinout();
		    	$('#timepicker-example').val('');
		    	$('#idmtnio_date').html(idPeriodDate);
		    	$('#idAttloglist_noinouttime').html('<i class="ph-clock-afternoon-bold ' + 
		    								'align-middle me-1"></i> ' 
		    								+ idPeriodStart);
		    	$('#idAttloglist_noinoutDate').html('NOINOUT DATE : ' + idPeriodDate);
		    	$('#idAttloglist_noinout').modal('show');

		    }

		}
	  
	});


	$('#idNoinout').change(function(){

		var idEmpID 		= $('#getBionumber').html();
		var idNoinouttemp 	= $(this).children(":selected").attr("id");
	    var idNoinout 		= idNoinouttemp.split("*+*+*");
	    var idmtnio_id 		= idNoinout[0];
	    var idmtnio_remark 	= idNoinout[1];
	    var idmtnio_time 	= idNoinout[2];
	    var idmtnio_penalty = idNoinout[3];
	    $('#timepicker-example').val(idmtnio_time);
	    $('#idmtnio_id').html(idmtnio_id);
	    $('#idmtnio_remark').html(idmtnio_remark);
	    $('#idmtnio_time').html(idmtnio_time);
	    $('#idmtnio_penalty').html(idmtnio_penalty);

	});

	$('#idAttloglist_noinoutConfirm').on('click', function() {
		
		var idEmpID 		= $('#getBionumber').html();
	    var idmtnio_id 		= $('#idmtnio_id').html();
	    var idmtnio_remark 	= $('#idmtnio_remark').html();
	    var idmtnio_time 	= $('#timepicker-example').val();
	    var idmtnio_penalty = $('#idmtnio_penalty').html();
	    var idmtnio_date 	= $('#idmtnio_date').html();
	    
	    // var tniotimetracker = idmtnio_time.split(":");

	    if(idmtnio_time === ""){

	    	alert("Data-Relation : empty field are not allowed!");

	    }else{

	    	if(isNaN(idmtnio_time)){

		    }else{

		    	if(idmtnio_time.toString().length != 4 || idmtnio_time > 2400){

		    		alert("Data-Relation : Hours must be 4 Digits & > 24Hrs!");

		    	}else{

		    		var idmtnio_hour = idmtnio_time.substring(0, 2);
		    		var idmtnio_mins = idmtnio_time.substring(2, 4);
		    		idmtnio_time = idmtnio_hour + ':'+idmtnio_mins;
		    	}
		    	
		    }

		    // alert(idmtnio_date);

			var msgbox 	= confirm('Are you sure you want to Deduct ' + idmtnio_remark 
						+ '?!');
	        if(msgbox === true){

	        	$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_timesheets_current_all.php',
			        data:{ 	master_key:"idAttloglist_noinoutConfirm", idEmpID:idEmpID, 
			        		idmtnio_id:idmtnio_id, idmtnio_remark:idmtnio_remark, 
			        		idmtnio_time:idmtnio_time, idmtnio_penalty:idmtnio_penalty, 
			        		idmtnio_date:idmtnio_date},
			        success: function(data) {
			        	// alert(data);
			        	console.log(data);
			        	if(data == 1){
			        		alert('Data-Relation : ' + idmtnio_remark 
			        				+ ' is Successfully Deducted!');
			        		setTimeout(() => { $('#idAttloglist_noinout').modal('hide'); }, 100);
			        		showlistofmasterfilebiometric();
			        	}else if(data == 2){
			        		alert('Data-Relation : Failed Deduction, ' + idmtnio_remark 
			        				+ ' is Already Deducted!');
			        		setTimeout(() => { $('#idAttloglist_noinout').modal('hide'); }, 100);
			        	}
			        	
			        }
			    });
	        }

	    }

	});


	$('#showlistofmasterfilebiometric').on('click','a',function(){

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


		    	if(idPeriodMinutes == 1){
			    	var numberoflates = idPeriodMinutes+' minute';
			    }else{
			    	var numberoflates = idPeriodMinutes+' minutes';
			    }

		    	$('#idEmpID').html(idEmpID);
			    $('#idPeriodDate').html(idPeriodDate);
			    $('#idPeriodTime').html(idPeriodTime);
			    $('#idPeriodTimein').html(idPeriodTimein);
			    $('#idPeriodMinutes').html(idPeriodMinutes);
			    $('#idAttloglist_remark').html('Office Hour');

			    $('#idAttloglist_tardinessdate').html('Tardiness Date : ' + idPeriodDate);
			    $('#idAttloglist_tardinesstime').html('<i class="ph-clock-afternoon-bold ' + 
			    								'align-middle me-1"></i>' 
			    								+ idPeriodTime + ' • ' + idPeriodTimein);
			    $('#idAttloglist_tardinessdminutes').html('Note : Please Double check before to ' 
			    								+ 'Confirm<br/><b class="text-danger-emphasis">' 
			    								+ numberoflates + '</b> Tardiness!');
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

			    if(idDeductionLate == 1){
			    	var numberoflates = idDeductionLate+' minute';
			    }else{
			    	var numberoflates = idDeductionLate+' minutes';
			    }

				$('#bidEmpID').html(idEmpID);
			    $('#bidPeriodDate').html(idPeriodDate);
			    $('#bidPeriodTime').html(idPeriodTime);
			    $('#bidPeriodTimein').html(idPeriodTimein);
			    $('#bidPeriodMinutes').html(idDeductionLate);
			    $('#bidMinDeduction').html(idDeductionMin);
			    $('#bidMinTotal').html(idPeriodMinutes);

			    $('#bidAttloglist_tardinessdate').html('Tardiness Date : ' + idPeriodDate);
			    $('#bidAttloglist_tardinesstime').html('<i class="ph-clock-afternoon-bold ' + 
			    								'align-middle me-1"></i>' 
			    								+ idPeriodTime + ' • ' + idPeriodTimein);
			    $('#bidAttloglist_tardinessdminutes').html('Note : Please Double check before to ' 
			    								+ 'Confirm<br/><b class="text-danger-emphasis">' 
			    								+ numberoflates + '</b> Tardiness!');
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

			    if(idDeductionLate == 1){
			    	var numberoflates = idDeductionLate+' minute';
			    }else{
			    	var numberoflates = idDeductionLate+' minutes';
			    }

				$('#bidEmpID').html(idEmpID);
			    $('#bidPeriodDate').html(idPeriodDate);
			    $('#bidPeriodTime').html(idPeriodTime);
			    $('#bidPeriodTimein').html(idPeriodTimein);
			    $('#bidPeriodMinutes').html(idDeductionLate);
			    $('#bidMinDeduction').html(idDeductionMin);
			    $('#bidMinTotal').html(idPeriodMinutes);

			    $('#bidAttloglist_tardinessdate').html('Tardiness Date : ' + idPeriodDate);
			    $('#bidAttloglist_tardinesstime').html('<i class="ph-clock-afternoon-bold ' + 
			    								'align-middle me-1"></i>' 
			    								+ idPeriodTime + ' • ' + idPeriodTimein);
			    $('#bidAttloglist_tardinessdminutes').html('Note : Please Double check before to ' 
			    								+ 'Confirm<br/><b class="text-danger-emphasis">' 
			    								+ numberoflates + '</b> Tardiness!');
			    $('#idAttloglist_tardinessBreakTime').modal('show');

			}else if(idKey === "EventViewer"){

				var idViewerKey = idAttloglist[1];
		    	var idEventID 	= idAttloglist[2];

		    	if(idViewerKey === "tardiness"){
		    		
		    		$.ajax({
				        type: 	'POST',
				        url: 	'../assets/hris.php/core_timesheets_current_all.php',
				        data:{ 	master_key:"idEventViewer", idViewerKey:idViewerKey, 
				        		idEventID:idEventID },
				        success: function(data) {
				        	// alert(data);
				        	// console.log(data);
				        	var idEventN = data.split('*+*+*');
				        	$('#idEventTitle').html("Tardiness Deduction");
				        	$('#idEventDate').html(idEventN[1]);
				        	$('#idEventTStart').html(idEventN[2]);
				        	$('#idEventTEnd').html(idEventN[3]);
				        	$('#idEventSerial').html(idEventN[0]);
				        	$('#idEventParticular').html(idEventN[5]);
				        	$('#EventButton').html(idEventN[6]);
				        	$('#idEventViewer').modal('show');
				        }
				    });

				}else if(idViewerKey === "notimeinout"){

					$.ajax({
				        type: 	'POST',
				        url: 	'../assets/hris.php/core_timesheets_current_all.php',
				        data:{ 	master_key:"idEventViewer", idViewerKey:idViewerKey, 
				        		idEventID:idEventID },
				        success: function(data) {
				        	// alert(data);
				        	// console.log(data);
				        	var idEventN = data.split('*+*+*');
				        	$('#idEventTitle').html(idEventN[4] + ' Deduction');
				        	$('#idEventDate').html(idEventN[1]);
				        	$('#idEventTStart').html(idEventN[2]);
				        	$('#idEventTEnd').html(idEventN[3]);
				        	$('#idEventSerial').html(idEventN[0]);
				        	$('#idEventParticular').html(idEventN[5]);
				        	$('#EventButton').html(idEventN[6]);
				        	$('#idEventViewer').modal('show');
				        }
				    });

				// }else if(idViewerKey === "absent"){

				// 	$.ajax({
				//         type: 	'POST',
				//         url: 	'../assets/hris.php/core_timesheets_current_all.php',
				//         data:{ 	master_key:"idEventViewer", idViewerKey:idViewerKey, 
				//         		idEventID:idEventID },
				//         success: function(data) {
				//         	// alert(data);
				//         	// console.log(data);
				//         	var idEventN = data.split('*+*+*');
				//         	$('#idEventTitle').html(idEventN[4] + ' Deduction');
				//         	$('#idEventDate').html(idEventN[1]);
				//         	$('#idEventTStart').html(idEventN[2]);
				//         	$('#idEventTEnd').html(idEventN[3]);
				//         	$('#idEventSerial').html(idEventN[0]);
				//         	$('#idEventParticular').html(idEventN[5]);
				//         	$('#EventButton').html(idEventN[6]);
				//         	$('#idEventViewer').modal('show');
				//         }
				//     });

		    	}else{

		    		$.ajax({
				        type: 	'POST',
				        url: 	'../assets/hris.php/core_timesheets_current_all.php',
				        data:{ 	master_key:"idEventViewer", idViewerKey:idViewerKey, 
				        		idEventID:idEventID },
				        success: function(data) {
				        	// alert(data);
				        	// console.log(data);
				        	var idEventN = data.split('*+*+*');
				        	$('#idEventHeaderDiv').html(idEventN[0]);
				        	$('#idEventDateActivities').html(idEventN[1]);
				        	$('#idEventSerialActivities').html(idEventN[2]);
				        	$('#idEventDays').html(idEventN[3]);
				        	$('#idEventParticularActivities').html(idEventN[4]);
				        	// $('#idEventDate').html(idEventN[1]);
				        	// $('#idEventTStart').html(idEventN[2]);
				        	// $('#idEventTEnd').html(idEventN[3]);
				        	// $('#idEventSerial').html(idEventN[0]);
				        	// $('#idEventParticular').html(idEventN[5]);
				        	// $('#EventButton').html(idEventN[6]);
				        	$('#idEventViewerActivities').modal('show');
				        }
				    });

		    	}

		    }
			    

		}
	  
	});
	
	$('#EventButton').on('click','a', function() {

		var idEventbtnTemp  = $(this).attr('id');
		var idEventbutton 	= idEventbtnTemp.split("*#*#*");
		var idEventKey 		= idEventbutton[0];
		var idEventAction 	= idEventbutton[1]; 
		var idEventLinkID 	= idEventbutton[2];

		if(idEventKey === "tardiness"){

			var msgbox 	= confirm('Are you sure you want to Remove Tardiness Deduction?!');
	        if(msgbox === true){

	            $.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_timesheets_current_all.php',
			        data:{ 	master_key:"EventButton", idEventKey:idEventKey, 
			        		idEventAction:idEventAction, idEventLinkID:idEventLinkID, },
			        success: function(data) {
			        	alert(data);
			        	console.log(data);
			        	setTimeout(() => { $('#idEventViewer').modal('hide'); }, 100);
			        	showlistofmasterfilebiometric();
			        }
			    });

	        }

	    }else if(idEventKey === "notimeinout"){

			var msgbox 	= confirm('Are you sure you want to Remove No In & Out Deduction?!');
	        if(msgbox === true){

	            $.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_timesheets_current_all.php',
			        data:{ 	master_key:"EventButton", idEventKey:idEventKey, 
			        		idEventAction:idEventAction, idEventLinkID:idEventLinkID, },
			        success: function(data) {
			        	alert(data);
			        	console.log(data);
			        	setTimeout(() => { $('#idEventViewer').modal('hide'); }, 100);
			        	showlistofmasterfilebiometric();
			        }
			    });

	        }

		}

	});
// }else if(idKey === "tardinessRemove"){

// 		    	alert(idEmpID)

	$('#idAttloglist_tardinessFirstInConfirm').on('click', function() {
		
		var idParticular 	= "";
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
		        url: 	'../assets/hris.php/core_timesheets_current_all.php',
		        data:{ 	master_key:"idAttloglist_TardinessFirstIn", idEmpID:idEmpID, 
		        		idPeriodDate:idPeriodDate, idPeriodTime:idPeriodTime, 
		        		idPeriodTimein:idPeriodTimein, idPeriodMinutes:idPeriodMinutes, 
		        		idMinDeduction:idMinDeduction, idMinTotal:idMinTotal, 
		        		idPeriodRemarks:idPeriodRemarks, },
		        success: function(data) {
		        	// alert(data);
		        	if(idPeriodMinutes == 1){
		        		idParticular = "minute";
		        	}else{
		        		idParticular = "minutes";
		        	}
		        	if(data == 1){
		        		alert('Data-Relation : ' + idPeriodMinutes 
		        				+ ' ' + idParticular + ' Tardiness is Successfully Deducted!');
		        		setTimeout(() => { $('#idAttloglist_tardinessFirstIn').modal('hide'); }, 100);
		        		showlistofmasterfilebiometric();
		        	}else if(data == 2){
		        		alert('Data-Relation : Failed Deduction, ' + idPeriodMinutes 
		        				+ ' ' + idParticular + ' Tardiness is Already Deducted!');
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
		        url: 	'../assets/hris.php/core_timesheets_current_all.php',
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
		        		showlistofmasterfilebiometric();
		        	}else if(data == 2){
		        		alert('Data-Relation : Failed Deduction, ' + idPeriodMinutes 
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
		        url: 	'../assets/hris.php/core_timesheets_current_all.php',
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

			showlistofmasterfilebiometric();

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
	        url: 	'../assets/hris.php/core_timesheets_current_all.php',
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




	// $('#showlistofmasterfileemployeewithdepartment').on('click','a',function(){

	//     var idTimekeepingn  = $(this).attr('id');
	//     var idTimekeeping 	= idTimekeepingn.split("*+*+*");
	//     var idKey 			= idTimekeeping[0];
	//     var idEmpID 		= idTimekeeping[1];
	//     var idPeriodStart 	= idTimekeeping[2];
	//     var idPeriodEnd 	= idTimekeeping[3];
	//     var idFullname 		= idTimekeeping[4];
	//     var idSummaryID 	= idTimekeeping[5];
	//     var tks_remarks 	= idTimekeeping[6];
	//     $('#getBionumber').html(idEmpID);
	//     $('#dtremployeeName').html('<i class="ri-user-3-fill align-middle me-1 text-muted"></i> '+idFullname);
	//     $('#tks_remarks').html(tks_remarks);

	//     if(idKey === "idAttlogRemove"){

	//     	$('#idAttloglist_remove').modal('show');

	//     }else if(idKey === "idAttlogStatus"){

	// 		$('#dtremployeeName').html('<i class="ri-user-3-fill align-middle me-1 text-muted"></i> '+idFullname);
	// 		$('#tks_id').html(idSummaryID);
	// 		$('#tks_empID').html(idEmpID);
	// 		$('#tks_periodStart').html(idPeriodStart);
	// 		$('#tks_periodEnd').html(idPeriodEnd);
	//     	$('#idAttloglist_Posting').modal('show');

	//     }
	  
	// });











	

	


	

	

	

	

	



































































	

	

	function idNoinout(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
	        data:{ 	master_key:"idNoinout", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idNoinout').empty();
                $('#idNoinout').append(data);
				// setTimeout(() => { $('#dataloading').modal('hide'); }, 100);
	        }
	    });

	}


	

















	

	$('#showlistofmasterfilebiometric').on('click','button',function(){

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
		    
		    if(idKey === 'edit'){

		    	$('#idAttloglist_date').html('ATTLOG DATE : ' + idPeriodDate);
		    	$('#idAttloglist_modal').modal('show');
		    	$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
			        data:{ 	master_key:"idAttloglist", idKey:idKey, idEmpID:idEmpID, 
			        		idPeriodDate:idPeriodDate },
			        success: function(data) {
			        	// alert(data);
			        	// console.log(data);
			        	var isResultData = data.split('*#*#*');
						$('#idAttloglist_table tbody').empty();
						$('#idAttloglist_table tbody').append(isResultData[0]);
						$('#idAttloglist_count').html(isResultData[1]);
			        }
			    });

		    }else if(idKey === 'idEntrynoinout'){

		    	var idPeriodStart 	= idAttloglist[3];
		    	var idPeriodEnd 	= idAttloglist[4];
		    	idNoinout();
		    	$('#timepicker-example').val('');
		    	$('#idmtnio_date').html(idPeriodDate);
		    	$('#idAttloglist_noinouttime').html('<i class="ph-clock-afternoon-bold ' + 
		    								'align-middle me-1"></i> ' 
		    								+ idPeriodStart + ' • ' + idPeriodEnd);
		    	$('#idAttloglist_noinoutDate').html('NOINOUT DATE : ' + idPeriodDate);
		    	$('#idAttloglist_noinout').modal('show');
		    
		    }else if(idKey === 'idEntrynoinoutErr'){

		    	var idPeriodStart 	= idAttloglist[3];
		    	idNoinout();
		    	$('#timepicker-example').val('');
		    	$('#idmtnio_date').html(idPeriodDate);
		    	$('#idAttloglist_noinouttime').html('<i class="ph-clock-afternoon-bold ' + 
		    								'align-middle me-1"></i> ' 
		    								+ idPeriodStart);
		    	$('#idAttloglist_noinoutDate').html('NOINOUT DATE : ' + idPeriodDate);
		    	$('#idAttloglist_noinout').modal('show');

		    }

		}
	  
	});


	$('#idNoinout').change(function(){

		var idEmpID 		= $('#getBionumber').html();
		var idNoinouttemp 	= $(this).children(":selected").attr("id");
	    var idNoinout 		= idNoinouttemp.split("*+*+*");
	    var idmtnio_id 		= idNoinout[0];
	    var idmtnio_remark 	= idNoinout[1];
	    var idmtnio_time 	= idNoinout[2];
	    var idmtnio_penalty = idNoinout[3];
	    $('#timepicker-example').val(idmtnio_time);
	    $('#idmtnio_id').html(idmtnio_id);
	    $('#idmtnio_remark').html(idmtnio_remark);
	    $('#idmtnio_time').html(idmtnio_time);
	    $('#idmtnio_penalty').html(idmtnio_penalty);

	});

	$('#idAttloglist_noinoutConfirm').on('click', function() {
		
		var idEmpID 		= $('#getBionumber').html();
	    var idmtnio_id 		= $('#idmtnio_id').html();
	    var idmtnio_remark 	= $('#idmtnio_remark').html();
	    var idmtnio_time 	= $('#timepicker-example').val();
	    var idmtnio_penalty = $('#idmtnio_penalty').html();
	    var idmtnio_date 	= $('#idmtnio_date').html();
	    
	    // var tniotimetracker = idmtnio_time.split(":");

	    if(idmtnio_time === ""){

	    	alert("Data-Relation : empty field are not allowed!");

	    }else{

	    	if(isNaN(idmtnio_time)){

		    }else{

		    	if(idmtnio_time.toString().length != 4 || idmtnio_time > 2400){

		    		alert("Data-Relation : Hours must be 4 Digits & > 24Hrs!");

		    	}else{

		    		var idmtnio_hour = idmtnio_time.substring(0, 2);
		    		var idmtnio_mins = idmtnio_time.substring(2, 4);
		    		idmtnio_time = idmtnio_hour + ':'+idmtnio_mins;
		    	}
		    	
		    }

		    // alert(idmtnio_date);

			var msgbox 	= confirm('Are you sure you want to Deduct ' + idmtnio_remark 
						+ '?!');
	        if(msgbox === true){

	        	$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
			        data:{ 	master_key:"idAttloglist_noinoutConfirm", idEmpID:idEmpID, 
			        		idmtnio_id:idmtnio_id, idmtnio_remark:idmtnio_remark, 
			        		idmtnio_time:idmtnio_time, idmtnio_penalty:idmtnio_penalty, 
			        		idmtnio_date:idmtnio_date},
			        success: function(data) {
			        	// alert(data);
			        	console.log(data);
			        	if(data == 1){
			        		alert('Data-Relation : ' + idmtnio_remark 
			        				+ ' is Successfully Deducted!');
			        		setTimeout(() => { $('#idAttloglist_noinout').modal('hide'); }, 100);
			        		showlistofmasterfilebiometric();
			        	}else if(data == 2){
			        		alert('Data-Relation : Failed Deduction, ' + idmtnio_remark 
			        				+ ' is Already Deducted!');
			        		setTimeout(() => { $('#idAttloglist_noinout').modal('hide'); }, 100);
			        	}
			        	
			        }
			    });
	        }

	    }

	});


	$('#showlistofmasterfilebiometric').on('click','a',function(){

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

		    	if(idPeriodMinutes == 1){
			    	var numberoflates = idPeriodMinutes+' minute';
			    }else{
			    	var numberoflates = idPeriodMinutes+' minutes';
			    }

		    	$('#idEmpID').html(idEmpID);
			    $('#idPeriodDate').html(idPeriodDate);
			    $('#idPeriodTime').html(idPeriodTime);
			    $('#idPeriodTimein').html(idPeriodTimein);
			    $('#idPeriodMinutes').html(idPeriodMinutes);
			    $('#idAttloglist_remark').html('Office Hour');

			    $('#idAttloglist_tardinessdate').html('Tardiness Date : ' + idPeriodDate);
			    $('#idAttloglist_tardinesstime').html('<i class="ph-clock-afternoon-bold ' + 
			    								'align-middle me-1"></i>' 
			    								+ idPeriodTime + ' • ' + idPeriodTimein);
			    $('#idAttloglist_tardinessdminutes').html('Note : Please Double check before to ' 
			    								+ 'Confirm<br/><b class="text-danger-emphasis">' 
			    								+ numberoflates + '</b> Tardiness!');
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

			    if(idDeductionLate == 1){
			    	var numberoflates = idDeductionLate+' minute';
			    }else{
			    	var numberoflates = idDeductionLate+' minutes';
			    }

				$('#bidEmpID').html(idEmpID);
			    $('#bidPeriodDate').html(idPeriodDate);
			    $('#bidPeriodTime').html(idPeriodTime);
			    $('#bidPeriodTimein').html(idPeriodTimein);
			    $('#bidPeriodMinutes').html(idDeductionLate);
			    $('#bidMinDeduction').html(idDeductionMin);
			    $('#bidMinTotal').html(idPeriodMinutes);

			    $('#bidAttloglist_tardinessdate').html('Tardiness Date : ' + idPeriodDate);
			    $('#bidAttloglist_tardinesstime').html('<i class="ph-clock-afternoon-bold ' + 
			    								'align-middle me-1"></i>' 
			    								+ idPeriodTime + ' • ' + idPeriodTimein);
			    $('#bidAttloglist_tardinessdminutes').html('Note : Please Double check before to ' 
			    								+ 'Confirm<br/><b class="text-danger-emphasis">' 
			    								+ numberoflates + '</b> Tardiness!');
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

			    if(idDeductionLate == 1){
			    	var numberoflates = idDeductionLate+' minute';
			    }else{
			    	var numberoflates = idDeductionLate+' minutes';
			    }

				$('#bidEmpID').html(idEmpID);
			    $('#bidPeriodDate').html(idPeriodDate);
			    $('#bidPeriodTime').html(idPeriodTime);
			    $('#bidPeriodTimein').html(idPeriodTimein);
			    $('#bidPeriodMinutes').html(idDeductionLate);
			    $('#bidMinDeduction').html(idDeductionMin);
			    $('#bidMinTotal').html(idPeriodMinutes);

			    $('#bidAttloglist_tardinessdate').html('Tardiness Date : ' + idPeriodDate);
			    $('#bidAttloglist_tardinesstime').html('<i class="ph-clock-afternoon-bold ' + 
			    								'align-middle me-1"></i>' 
			    								+ idPeriodTime + ' • ' + idPeriodTimein);
			    $('#bidAttloglist_tardinessdminutes').html('Note : Please Double check before to ' 
			    								+ 'Confirm<br/><b class="text-danger-emphasis">' 
			    								+ numberoflates + '</b> Tardiness!');
			    $('#idAttloglist_tardinessBreakTime').modal('show');

			}else if(idKey === "EventViewer"){

				var idViewerKey = idAttloglist[1];
		    	var idEventID 	= idAttloglist[2];

		    	if(idViewerKey === "tardiness"){
		    		
		    		$.ajax({
				        type: 	'POST',
				        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
				        data:{ 	master_key:"idEventViewer", idViewerKey:idViewerKey, 
				        		idEventID:idEventID },
				        success: function(data) {
				        	// alert(data);
				        	// console.log(data);
				        	var idEventN = data.split('*+*+*');
				        	$('#idEventTitle').html("Tardiness Deduction");
				        	$('#idEventDate').html(idEventN[1]);
				        	$('#idEventTStart').html(idEventN[2]);
				        	$('#idEventTEnd').html(idEventN[3]);
				        	$('#idEventSerial').html(idEventN[0]);
				        	$('#idEventParticular').html(idEventN[5]);
				        	$('#EventButton').html(idEventN[6]);
				        	$('#idEventViewer').modal('show');
				        }
				    });

				}else if(idViewerKey === "notimeinout"){

					$.ajax({
				        type: 	'POST',
				        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
				        data:{ 	master_key:"idEventViewer", idViewerKey:idViewerKey, 
				        		idEventID:idEventID },
				        success: function(data) {
				        	// alert(data);
				        	// console.log(data);
				        	var idEventN = data.split('*+*+*');
				        	$('#idEventTitle').html(idEventN[4] + ' Deduction');
				        	$('#idEventDate').html(idEventN[1]);
				        	$('#idEventTStart').html(idEventN[2]);
				        	$('#idEventTEnd').html(idEventN[3]);
				        	$('#idEventSerial').html(idEventN[0]);
				        	$('#idEventParticular').html(idEventN[5]);
				        	$('#EventButton').html(idEventN[6]);
				        	$('#idEventViewer').modal('show');
				        }
				    });

				// }else if(idViewerKey === "absent"){

				// 	$.ajax({
				//         type: 	'POST',
				//         url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
				//         data:{ 	master_key:"idEventViewer", idViewerKey:idViewerKey, 
				//         		idEventID:idEventID },
				//         success: function(data) {
				//         	// alert(data);
				//         	// console.log(data);
				//         	var idEventN = data.split('*+*+*');
				//         	$('#idEventTitle').html(idEventN[4] + ' Deduction');
				//         	$('#idEventDate').html(idEventN[1]);
				//         	$('#idEventTStart').html(idEventN[2]);
				//         	$('#idEventTEnd').html(idEventN[3]);
				//         	$('#idEventSerial').html(idEventN[0]);
				//         	$('#idEventParticular').html(idEventN[5]);
				//         	$('#EventButton').html(idEventN[6]);
				//         	$('#idEventViewer').modal('show');
				//         }
				//     });

		    	}else{

		    		$.ajax({
				        type: 	'POST',
				        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
				        data:{ 	master_key:"idEventViewer", idViewerKey:idViewerKey, 
				        		idEventID:idEventID },
				        success: function(data) {
				        	// alert(data);
				        	// console.log(data);
				        	var idEventN = data.split('*+*+*');
				        	$('#idEventHeaderDiv').html(idEventN[0]);
				        	$('#idEventDateActivities').html(idEventN[1]);
				        	$('#idEventSerialActivities').html(idEventN[2]);
				        	$('#idEventDays').html(idEventN[3]);
				        	$('#idEventParticularActivities').html(idEventN[4]);
				        	// $('#idEventDate').html(idEventN[1]);
				        	// $('#idEventTStart').html(idEventN[2]);
				        	// $('#idEventTEnd').html(idEventN[3]);
				        	// $('#idEventSerial').html(idEventN[0]);
				        	// $('#idEventParticular').html(idEventN[5]);
				        	// $('#EventButton').html(idEventN[6]);
				        	$('#idEventViewerActivities').modal('show');
				        }
				    });

		    	}

		    }
			    

		}
	  
	});
	
	$('#EventButton').on('click','a', function() {

		var idEventbtnTemp  = $(this).attr('id');
		var idEventbutton 	= idEventbtnTemp.split("*#*#*");
		var idEventKey 		= idEventbutton[0];
		var idEventAction 	= idEventbutton[1]; 
		var idEventLinkID 	= idEventbutton[2];

		if(idEventKey === "tardiness"){

			var msgbox 	= confirm('Are you sure you want to Remove Tardiness Deduction?!');
	        if(msgbox === true){

	            $.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
			        data:{ 	master_key:"EventButton", idEventKey:idEventKey, 
			        		idEventAction:idEventAction, idEventLinkID:idEventLinkID, },
			        success: function(data) {
			        	alert(data);
			        	console.log(data);
			        	setTimeout(() => { $('#idEventViewer').modal('hide'); }, 100);
			        	showlistofmasterfilebiometric();
			        }
			    });

	        }

	    }else if(idEventKey === "notimeinout"){

			var msgbox 	= confirm('Are you sure you want to Remove No In & Out Deduction?!');
	        if(msgbox === true){

	            $.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
			        data:{ 	master_key:"EventButton", idEventKey:idEventKey, 
			        		idEventAction:idEventAction, idEventLinkID:idEventLinkID, },
			        success: function(data) {
			        	alert(data);
			        	console.log(data);
			        	setTimeout(() => { $('#idEventViewer').modal('hide'); }, 100);
			        	showlistofmasterfilebiometric();
			        }
			    });

	        }

		}

	});
// }else if(idKey === "tardinessRemove"){

// 		    	alert(idEmpID)

	$('#idAttloglist_tardinessFirstInConfirm').on('click', function() {
		
		var idParticular 	= "";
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
		        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
		        data:{ 	master_key:"idAttloglist_TardinessFirstIn", idEmpID:idEmpID, 
		        		idPeriodDate:idPeriodDate, idPeriodTime:idPeriodTime, 
		        		idPeriodTimein:idPeriodTimein, idPeriodMinutes:idPeriodMinutes, 
		        		idMinDeduction:idMinDeduction, idMinTotal:idMinTotal, 
		        		idPeriodRemarks:idPeriodRemarks, },
		        success: function(data) {
		        	// alert(data);
		        	if(idPeriodMinutes == 1){
		        		idParticular = "minute";
		        	}else{
		        		idParticular = "minutes";
		        	}
		        	if(data == 1){
		        		alert('Data-Relation : ' + idPeriodMinutes 
		        				+ ' ' + idParticular + ' Tardiness is Successfully Deducted!');
		        		setTimeout(() => { $('#idAttloglist_tardinessFirstIn').modal('hide'); }, 100);
		        		showlistofmasterfilebiometric();
		        	}else if(data == 2){
		        		alert('Data-Relation : Failed Deduction, ' + idPeriodMinutes 
		        				+ ' ' + idParticular + ' Tardiness is Already Deducted!');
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
		        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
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
		        		showlistofmasterfilebiometric();
		        	}else if(data == 2){
		        		alert('Data-Relation : Failed Deduction, ' + idPeriodMinutes 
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
		        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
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

			showlistofmasterfilebiometric();

		}
		

	});
	


	

	$('#idAttloglist_PostingConfirm').on('click', function() {
		
		var tks_id 			= $('#tks_id').html();
		var tks_empID 		= $('#tks_empID').html();
		var tks_periodStart = $('#tks_periodStart').html();
		var tks_periodEnd 	= $('#tks_periodEnd').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
	        data:{ 	master_key:"idAttloglist_PostingConfirm", tks_id:tks_id, 
	        		tks_empID:tks_empID, tks_periodStart:tks_periodStart, 
	        		tks_periodEnd:tks_periodEnd, },
	        success: function(data) {
	        	// alert(data);
	        	showlistofmasterfileemployeewithdepartment();
	        	setTimeout(() => { $('#idAttloglist_Posting').modal('hide'); }, 100);
	        }
	    });


	});
	

	

});