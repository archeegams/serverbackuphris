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
	    	// $('#modalprintindividualattlog').modal('hide');
	    	$('#dataloading').modal('hide');
	    }
   	}

	selectlistofmasterfilecompanyonlyfirstresult();
	selectlistofmasterfilecompanyonly();
	selectlistofmasterfilenoinout();
	showtimekeepingperiodcoverDTR();
	showlistofmasterfiletrackingcategory();

	function selectlistofmasterfilenoinout(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilenoinout", },
	        success: function(data) {
	        	$('#selectlistofmasterfilenoinout').empty();
                $('#selectlistofmasterfilenoinout').append(data);
	        }
	    });

	}

	function selectlistofmasterfilecompanyonly(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilecompanyonly", },
	        success: function(data) {
	        	$('#selectlistofmasterfilecompanyonly').empty();
                $('#selectlistofmasterfilecompanyonly').append(data);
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

	$('#selectlistofmasterfilecompanyonly').change(function(){

		var comp_id = $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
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

	function selectlistofmasterfilecompanyonlyfirstresult(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilecompanyonlyfirstresult", },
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
		
		var comp_id 	= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var branch_id 	= $('#selectlistofmasterfilebranch').children(":selected").attr("id");
		var dep_ID 		= $('#selectlistofmasterfiledepartment').children(":selected").attr("id");
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showlistofmasterfileemployeewithdepartment", comp_id:comp_id, branch_id:branch_id, dep_ID:dep_ID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var arrData = data.split('#*#*#');
	        	$('#showlistofmasterfileemployeewithdepartment').empty();
                $('#showlistofmasterfileemployeewithdepartment').append(arrData[0]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                $('#payrollprogress').html(arrData[1]);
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
	    var employeeYears 	= employeeinfo[3];
	    var employeeHired 	= employeeinfo[4];
	    var employeeAppID 	= employeeinfo[5];
	    var dtrReadingID 	= employeeinfo[6];
	    var dtrReadingStat 	= employeeinfo[7];
	    var dtrdutyHours 	= employeeinfo[8];
	    var dtrdutyDetails 	= employeeinfo[9];
	    var dtrrateperiod 	= employeeinfo[10];
	    var dtrrateamount 	= employeeinfo[11];
	    var dtrlallowance 	= employeeinfo[12];
	    var payrollDate 	= employeeinfo[13];
	    var payrollcompID 	= employeeinfo[14];

	    $('#dtrEmpID').html(employeeID);
	    $('#dtrAppID').html(employeeAppID);
	    $('#dtrReadingID').html(dtrReadingID);
	    $('#dtrReadingStatus').html(dtrReadingStat);
	    $('#dtrdutyHours').html(dtrdutyHours);
	    $('#dtrdutyDetails').html(dtrdutyDetails);

	    $('#dtrrateperiod').html(dtrrateperiod);
	    $('#dtrrateamount').html(dtrrateamount);
	    $('#dtrlallowance').html(dtrlallowance);
	    $('#payrollDate').html(payrollDate);
	    $('#dtrfullname').html(employeeName);

	    $('#dtremployeeName').html('<i class="ri-user-3-fill align-middle me-1 text-primary"></i> '+employeeName);
	    $('#dtremployeeservice').html('<i class="ri-calendar-line align-bottom me-1 text-success"></i> '+
	    						dtrReadingStat.toUpperCase()+', '+employeeHired+', '+employeeYears);
	    $('#dtrsummary').html("DTR Summary :");
	    $('#showlistofmasterfilebiometric tbody').empty();

	    if(dtrrateamount == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : I apologize, but the employee is not currently paid.');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = -1;

	    }else if(dtrReadingStat === "open"){

	    	ErrorTimer = 1000;
			showlistofmasterfilebiometric();

	    }else{

	    	$('#modalprintindividualattlogmessage').html('Data-Relation : '+employeeName+' is already '+dtrReadingStat+
	    								', please contact your Administrator to open for alteration!');
			$('#modalprintindividualattlog').modal('show');
			ErrorTimer = -1;
	    }
		    
	  
	});


	function showlistofmasterfilebiometric() {

	    var EmpID 			= $('#dtrEmpID').html();
	    var AppID 			= $('#dtrAppID').html();
	    var dtrdutyHours 	= $('#dtrdutyHours').html();
	    var BranchName 		= $('#selectlistofmasterfilebranch').val();
	    var companyID 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
	    
	    var arrperiodcover 	= $('#showtimekeepingperiodcoverDTR').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split("*+*+*");
		var resperiondstart = resperiodcover[0];
		var resperiondend 	= resperiodcover[1];
		var dtremployeeName = $('#dtremployeeName').html();
		$('#dataloadingTitle').html(dtremployeeName+"<br/><br/>Please be patient as it takes a few seconds to generate the attendance.");
		$('#dataloading').modal('show');

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
	        data:{ 	master_key:"showlistofmasterfilebiometric", EmpID:EmpID, AppID:AppID, BranchName:BranchName, 
	        		resperiondstart:resperiondstart, resperiondend:resperiondend, dtrdutyHours:dtrdutyHours, companyID:companyID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('*+*+*');
	        	$('#showlistofmasterfilebiometric tbody').empty();
				$('#showlistofmasterfilebiometric tbody').append(data[0]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				$('#dtrsummary').html(data[1]);
				$('#dtr_dutyhours').html(data[2]);
				$('#dtr_dutyamount').html(data[3]);
				$('#dtr_sunday').html(data[4]);
				$('#dtr_holiday').html(data[5]);
				$('#dtr_absent').html(data[6]);
				$('#dtr_tardiness').html(data[7]);
				$('#dtr_undertime').html(data[8]);
				$('#dtr_overtime').html(data[9]);
				$('#dtr_suspension').html(data[10]);
				$('#dtr_prorate').html(data[11]);
				$('#tamortization').html(data[12]);
				$('#dtr_workingdays').html(data[13]);
				$('#dtr_blankdays').html(data[14]);
				$('#dtr_cola').html(data[15]);
				$('#dtr_word').html(data[16]);
				ErrorTimer = 1;
	        }
	    });
	}

	$('#showlistofmasterfilebiometric').on('click','a',function(){

		var arrtAttlog 	= $(this).attr("id");
		var arrAttlog 	= arrtAttlog.split("#*#*#");
		var attlogKey 	= arrAttlog[0];
		var attlogID 	= arrAttlog[1];
		var attlogDate 	= arrAttlog[2];
		var attlogcount = arrAttlog[3];
		var activecount = arrAttlog[4];
		var attlogTime 	= arrAttlog[5];
		var noinouttype = arrAttlog[6];
		var tk_linkid 	= arrAttlog[7];
		var wageperday 	= arrAttlog[8];
		
		if(attlogKey === "lattlog"){

			var attlogEmployeeName = $('#dtremployeeName').html();
			$('#attlogcount').html(activecount);
			$('#attlogEmployeeName').html(attlogEmployeeName);
			$('#attlogDate').html(attlogDate);
			showlistofmasterfileattlogtable();
			$('#modalistofmasterfileattlog').modal('show');

		}else if(attlogKey === "noinout"){

			var noinoutEmployeeName = $('#dtremployeeName').html();
			$('#noinoutEmployeeName').html(noinoutEmployeeName);
			$('#tnio_id').html("0");
			$('#mtnio_category').html("new");
			$('#wageperday').html(wageperday);
			$('#one_periodTime').val("08:00");
			$('#tnoinoutDate').val(attlogDate);
			$('#noinoutDate').html(attlogDate);
			selectlistofmasterfilenoinout();
			showlistofmasterfileattlognoinout();
			$('#modalnologinandout').modal('show');

		}else if(attlogKey === "noinoutedit"){

			var noinoutEmployeeName = $('#dtremployeeName').html();
			$('#noinoutEmployeeName').html(noinoutEmployeeName);
			$('#tnio_id').html(tk_linkid);
			$('#wageperday').html(wageperday);
			$('#mtnio_category').html("alteration");
			$('#selectlistofmasterfilenoinout').val(noinouttype);
			$('#one_periodTime').val(attlogTime);
			$('#tnoinoutDate').val(attlogDate);
			$('#noinoutDate').html(attlogDate);
			showlistofmasterfileattlognoinout();
			$('#modalnologinandout').modal('show');

		}else if(attlogKey === "noinoutdelete"){

			$('#modalnologinandoutdeletionTitle').html(noinouttype.toLowerCase()+" last<br/>"+attlogDate+", "
												+attlogTime+"<br/>is ready for Deletion");
			$('#modalnologinandoutdeletionattlogID').html(attlogID);
			$('#modalnologinandoutdeletionlinkID').html(tk_linkid);
			$('#modalnologinandoutdeletionDate').html(attlogDate);
			$('#modalnologinandoutdeletionTime').html(attlogTime);
			$('#modalnologinandoutdeletion').modal('show');

		}else if(attlogKey === "Undertime"){

			$('#noinoutDate').html(attlogDate);
			$('#tou_id').html(attlogID);
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
		        data:{ 	master_key:"modalundertimealterationdetails", tou_id:attlogID, },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	var data = data.split('*+*+*');
					$('#tuo_periodStartDate').val(data[0]);
					$('#tuo_particular').val('Reason: '+data[1]);
					$('#tuo_periodStartTime').val(data[2]);
					$('#tuo_periodEndTime').val(data[3]);
					$('#tuo_consume').val(data[4]);
					$('#tuo_breakDeduction').val(data[5]);
					showlistofmasterfileattlognoinout();
	    			$('#modalundertimealteration').modal('show');
		        }
		    });

		}else if(attlogKey === "newlate"){

			document.getElementById("two_startperiodTime").disabled = true;
			document.getElementById("two_endperiodTime").disabled = true;
			$('#late_periodDate').val(attlogDate);
			$('#late_minutes').val(tk_linkid);
			$('#two_startperiodTime').val(noinouttype);
			$('#two_endperiodTime').val(attlogTime);
			$('#modallatepenalty').modal('show');

		}else if(attlogKey === "removelate"){
			
			var latenotation = 'Date : '+attlogDate+'<br/>Remove Late: '+attlogTime+' - '+noinouttype+',<br/>'+tk_linkid+' minutes';
			$('#modalremovelateID').html(attlogID);
			$('#modalremovelateTitle').html(latenotation);
			$('#modalremovelate').modal('show');

		}else if(attlogKey === "trackingremove"){
			
			var trackingnotation = 'Date : '+attlogDate+'<br/>Tracking Slip Cancellation: '+attlogcount+'<br/>'+activecount;
			$('#modaltrackingremoveID').html(attlogID);
			$('#modaltrackingremoveTitle').html(trackingnotation);
			$('#modaltrackingremove').modal('show');

		}else if(attlogKey === "trackingedit"){
				
			var x = document.getElementById("onetimedivision");
			var y = document.getElementById("twotimedivision");
			$('#tktr_mtkthIDlogs').html(noinouttype);
			$('#modaltrackingslipID').html(attlogID);
			$('#modaltrackingslipTitle').html("Alteration Tracking Slip");

			$('#tktr_mtkthID').val(attlogTime);
			$('#tktr_periodDate').val(attlogDate);
			if(noinouttype == 0){
				x.style.display = "none";
	   			y.style.display = "none";
			}else if(noinouttype == 1){
				$('#one_trackTime').val(attlogcount);
				x.style.display = "block";
	   			y.style.display = "none";
			}else if(noinouttype == 2){
				x.style.display = "none";
	   			y.style.display = "block";
				$('#two_starttrackTime').val(attlogcount);
				$('#two_endtrackTime').val(activecount);
				$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_timesheets_activities.php',
			        data:{ 	master_key:"two_periodTotal", tktr_periodDate:attlogDate, two_startperiodTime:attlogcount, 
			        		two_endperiodTime:activecount,},
			        success: function(data) {
			        	$('#two_periodTotal').val(data);
			        }
			    });
			}
			$('#tktr_particular').val(tk_linkid);
			$('#modaltrackingslip').modal('show');
			
		}else{

			// alert(attlogKey);

		}
		
	  
	});
		
	function showlistofmasterfiletrackingcategory() {
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "showlistofmasterfiletrackingcategory" },
			success: function(data){
				$('#tktr_mtkthID').empty();
				$('#tktr_mtkthID').append(data);
			}

		});
   	}

   	$('#tktr_mtkthID').change(function(){

		var x = document.getElementById("onetimedivision");
		var y = document.getElementById("twotimedivision");
   		var tktr_mtkthIDlogs = $('#tktr_mtkthID').children(":selected").attr("id");
   		var tktr_mtkthIDTemp = tktr_mtkthIDlogs.split('*+*+*');
   		$('#tktr_mtkthIDlogs').html(tktr_mtkthIDTemp[1]);
   		if(tktr_mtkthIDTemp[1] == 0){
   			x.style.display = "none";
   			y.style.display = "none";
   		}else if(tktr_mtkthIDTemp[1] == 1){
   			x.style.display = "block";
   			y.style.display = "none";
   		}else if(tktr_mtkthIDTemp[1] == 2){
   			x.style.display = "none";
   			y.style.display = "block";
   		}

   	});

   	$('#two_starttrackTime').on('input', function() {
		two_periodTotal();
	});

   	$('#two_endtrackTime').on('input', function() {
		two_periodTotal();
	});

   	function two_periodTotal(){
		
		var tktr_periodDate 	= $('#tktr_periodDate').val();
		var two_starttrackTime 	= $('#two_starttrackTime').val();
		var two_endtrackTime 	= $('#two_endtrackTime').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activities.php',
	        data:{ 	master_key:"two_periodTotal", tktr_periodDate:tktr_periodDate, two_startperiodTime:two_starttrackTime, 
	        		two_endperiodTime:two_endtrackTime,},
	        success: function(data) {
	        	$('#two_periodTotal').val(data);
	        }
	    });

	}


	$('#modaltrackingslipSave').on('click', function(){

   		var tktr_id 		= $('#modaltrackingslipID').html();
   		var tktr_empID 		= $('#dtrEmpID').html();
   		var tktr_startTime 	= "";
   		var tktr_endTime 	= "";

   		var pdTempStart 	= new Date($('#tktr_periodDate').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var tktr_periodDate = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

   		var tktr_mtkthIDlogs = $('#tktr_mtkthID').children(":selected").attr("id");
   		var tktr_mtkthIDTemp = tktr_mtkthIDlogs.split('*+*+*');
   		var tktr_mtkthID 	 = tktr_mtkthIDTemp[0];
   		var tktr_mtkthAttlog = tktr_mtkthIDTemp[1];
   		var one_trackTime 		= $('#one_trackTime').val();
   		var two_starttrackTime 	= $('#two_starttrackTime').val();
   		var two_endtrackTime 	= $('#two_endtrackTime').val();

   		if(tktr_mtkthAttlog == 0){
   			tktr_startTime 	= "00:00:00";
   			tktr_endTime 	= "00:00:00";
   		}else if(tktr_mtkthAttlog == 1){
   			tktr_startTime 	= one_trackTime;
   			tktr_endTime 	= "00:00:00";
   		}else if(tktr_mtkthAttlog == 2){
   			tktr_startTime 	= two_starttrackTime;
   			tktr_endTime 	= two_endtrackTime;
   		}

   		var tktr_particular = $('#tktr_particular').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
			data: 	{ master_key: "modaltrackingslipSave", tktr_id:tktr_id, tktr_empID:tktr_empID, tktr_periodDate:tktr_periodDate, 
					tktr_startTime:tktr_startTime, tktr_endTime:tktr_endTime, tktr_particular:tktr_particular, tktr_mtkthID:tktr_mtkthID, 
					tktr_mtkthAttlog:tktr_mtkthAttlog,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#modaltrackingslip').modal('hide');
	        	if(data === "altered"){
	        		alert("Successfully Altered Tracking Slip");
					showlistofmasterfilebiometric();

	        	}else{

	        		$('#modalerrorhandlermessage').html('Data-Relation : Tracking not available this time.');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;
	        	}

			}

		});
   		
   	});

	//end of tracking alteration herer--------------------------->

	$('#btnpublish').on('click',function(){
		
		var EmpID 			= $('#dtrEmpID').html();
		var dtremployeeName = $('#dtremployeeName').html();
		var dtrsummary 		= $('#dtrsummary').html();

		if(EmpID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : please select employee to publish!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			var dtrlallowance 	= $('#dtrlallowance').html();
			var arrperiodcover 	= $('#showtimekeepingperiodcoverDTR').children(":selected").attr("id");
			var resperiodcover 	= arrperiodcover.split("*+*+*");
			var resperiondstart = resperiodcover[0];
			var resperiondend 	= resperiodcover[1];

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
		        data:{ 	master_key:"insertlateallowance", EmpID:EmpID, dtrlallowance:dtrlallowance, 
		        		resperiondstart:resperiondstart, resperiondend:resperiondend, },
		        success: function(data) {
		        	// alert(data);
		        	$('#modaldtrpostingTitle').html(dtremployeeName+'<br/><br/>'+dtrsummary+'<br/>ready to publish!');
					$('#modaldtrposting').modal('show');
		        }
		    });

		}
		
	});


	$('#modaldtrpostingconfirmation').on('click',function(){

		var dtrlallowance 	= $('#dtrlallowance').html();

		var dtr_id 			= $('#dtrReadingID').html();
		var EmpID 			= $('#dtrEmpID').html();
		var dtr_summary 	= $('#dtrsummary').html();
		var arrperiodcover 	= $('#showtimekeepingperiodcoverDTR').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split("*+*+*");
		var resperiondstart = resperiodcover[0];
		var resperiondend 	= resperiodcover[1];
		var dtr_dutyhours 	= $('#dtr_dutyhours').html();
		var dtr_dutyamount 	= $('#dtr_dutyamount').html();
		var dtr_sunday 		= $('#dtr_sunday').html();
		var dtr_holiday 	= $('#dtr_holiday').html();
		var dtr_absent 		= $('#dtr_absent').html();
		var dtr_tardiness 	= $('#dtr_tardiness').html();
		var dtr_overtime 	= $('#dtr_overtime').html();
		var dtr_undertime 	= $('#dtr_undertime').html();
		var dtr_suspension 	= $('#dtr_suspension').html();
		var dtr_prorate 	= $('#dtr_prorate').html();
		var tamortization 	= $('#tamortization').html();
		var dtr_blankdays 	= $('#dtr_blankdays').html();
		var dtr_cola 		= $('#dtr_cola').html();
		var dtr_word 		= $('#dtr_word').html();
		var dtr_workingdays 	= $('#dtr_workingdays').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
	        data:{ 	master_key:"modaldtrpostingconfirmation", dtr_id:dtr_id, EmpID:EmpID, dtr_summary:dtr_summary, 
	        		resperiondstart:resperiondstart, resperiondend:resperiondend, dtr_dutyhours:dtr_dutyhours, 
	        		dtr_dutyamount:dtr_dutyamount, dtr_sunday:dtr_sunday, dtr_holiday:dtr_holiday, dtr_absent:dtr_absent, 
	        		dtr_tardiness:dtr_tardiness, dtr_overtime:dtr_overtime, dtr_undertime:dtr_undertime, 
	        		dtr_suspension:dtr_suspension, dtr_prorate:dtr_prorate, tamortization:tamortization, 
	        		dtr_blankdays:dtr_blankdays, dtr_workingdays:dtr_workingdays, dtrlallowance:dtrlallowance, 
	        		dtr_cola:dtr_cola, dtr_word:dtr_word },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modaldtrposting').modal('hide');
	        	if(data === "success"){

					showlistofmasterfileemployeewithdepartment();
	        		$('#dataloadingTitle').html('Successfully Published');
					$('#dataloading').modal('show');
					$('#dtrEmpID').html("0");
					$('#dtrAppID').html("0");
					$('#dtrReadingID').html("0");
					$('#dtremployeeName').html('<i class="ri-user-3-fill align-middle me-1 text-primary"></i> EMPLOYEE NAME');
					$('#showlistofmasterfilebiometric tbody').empty();
					$('#dtrsummary').html("DTR Summary :");
					$('#dtremployeeservice').html("Hired");

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate not allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

					showlistofmasterfileemployeewithdepartment();
	        		$('#dataloadingTitle').html('Successfully Published, Remark: Alteration');
					$('#dataloading').modal('show');
					$('#dtrEmpID').html("0");
					$('#dtrAppID').html("0");
					$('#dtrReadingID').html("0");
					$('#dtremployeeName').html('<i class="ri-user-3-fill align-middle me-1 text-primary"></i> EMPLOYEE NAME');
					$('#showlistofmasterfilebiometric tbody').empty();
					$('#dtrsummary').html("DTR Summary :");
					$('#dtremployeeservice').html("Hired");

	        	}
					
				
    			
	        }
	    });
		
	});


	function showlistofmasterfileattlogtable(){

		var EmpID 		= $('#dtrEmpID').html();
		var attlogDate 	= $('#attlogDate').html();
    	$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
	        data:{ 	master_key:"showlistofmasterfileattlogtable", attlogKey:"lattlog", EmpID:EmpID, attlogDate:attlogDate },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('*#*#*');
				$('#showlistofmasterfileattlogtable tbody').empty();
				$('#showlistofmasterfileattlogtable tbody').append(data[0]);
				$('#attlogcountgenerated').html(data[1]);
    			
	        }
	    });

	}

	$('#modalistofmasterfileattlogClose').on('click',function(){

		var attlogcount 			= $('#attlogcount').html();
		var attlogcountgenerated 	= $('#attlogcountgenerated').html();
		$('#showlistofmasterfileattlogtable tbody').empty();
		if(attlogcount != attlogcountgenerated){
			showlistofmasterfilebiometric();
		}
		
	});

	$('#showlistofmasterfileattlogtable').on('click','a',function(){

	    var arrtAttlog  = $(this).attr('id');
	    var arrAttlog 	= arrtAttlog.split("*+*+*");
	    var attstatus 	= arrAttlog[0];
	    var attlogID 	= arrAttlog[1];
	    var attdate 	= arrAttlog[2];
	    var EmpID 		= arrAttlog[3];
	    var attTime 	= arrAttlog[4];

	    if(attstatus === "inactive" || attstatus === "active"){

	    	var msgbox 	= confirm("Are you sure you want to " + attstatus + " attlog time : " + attdate+', '+ attTime + " ?");
	        if(msgbox === true){
	            $.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
			        data:{ 	master_key:"updateattlog", attstatus:attstatus, attlogID:attlogID, attdate:attdate, EmpID:EmpID },
			        success: function(data) {
			        	alert(data);
						showlistofmasterfileattlogtable();
			        }
			    });
	        }

	    }
	  
	});

	$('#selectlistofmasterfilenoinout').change(function(){

		var arrtnoinout 	= $(this).children(":selected").attr("id");
	    var arrnoinout 		= arrtnoinout.split("*+*+*");
	    var mtnio_id 		= arrnoinout[0];
	    var mtnio_time 		= arrnoinout[1];
	    var mtnio_penalty 	= arrnoinout[2];
	    $('#one_periodTime').val(mtnio_time);
	    $('#mtnio_id').html(mtnio_id);
	    $('#mtnio_penalty').html(mtnio_penalty);

	});


	function showlistofmasterfileattlognoinout(){

		var EmpID 		= $('#dtrEmpID').html();
		var noinoutDate = $('#noinoutDate').html();
    	$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
	        data:{ 	master_key:"showlistofmasterfileattlognoinout", EmpID:EmpID, noinoutDate:noinoutDate },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
				$('#showlistofmasterfileattlognoinout tbody').empty();
				$('#showlistofmasterfileattlognoinout tbody').append(data);
				$('#showlistofmasterfileattlogundertime tbody').empty();
				$('#showlistofmasterfileattlogundertime tbody').append(data);
    			
	        }
	    });

	}

	$('#modalnologinandoutconfirm').on('click', function() {
		
		var tnio_id 		= $('#tnio_id').html();
		var EmpID 			= $('#dtrEmpID').html();
	    var penaltycategory = $('#selectlistofmasterfilenoinout').children(":selected").attr("id");
	    var arrnoinout 		= penaltycategory.split("*+*+*");
	    var mtnio_id 		= arrnoinout[0];
	    var mtnio_time 		= arrnoinout[1];
	    var mtnio_penalty 	= arrnoinout[2];
	    var tnio_periodTime = $('#one_periodTime').val();
	    var tnio_remark 	= $('#selectlistofmasterfilenoinout').val();
	    var noinoutDate 	= $('#noinoutDate').html();
	    var mtnio_category 	= $('#mtnio_category').html();
	    var wageperday 		= $('#wageperday').html();
	    var comp_id 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var branch_id 		= $('#selectlistofmasterfilebranch').children(":selected").attr("id");
	    

	    if(tnio_periodTime === "" || tnio_periodTime == null || tnio_periodTime === "00:00" 
	    	|| penaltycategory == null || penaltycategory == 0 || wageperday == 0){
	    	alert("response: empty field are not allowed!");
	    }else{

			var msgbox 	= confirm('Are you certain you want to impose a '+mtnio_penalty+' penalty for '+tnio_remark+'?');
	        if(msgbox === true){
	        	$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
			        data:{ 	master_key:"modalnologinandoutconfirm", tnio_id:tnio_id, EmpID:EmpID, mtnio_id:mtnio_id, 
			        		mtnio_penalty:mtnio_penalty, tnio_periodTime:tnio_periodTime, tnio_remark:tnio_remark, 
			        		noinoutDate:noinoutDate, mtnio_category:mtnio_category, wageperday:wageperday, comp_id:comp_id, 
			        		branch_id:branch_id },
			        success: function(data) {
			        	// alert(data);
			        	// console.log(data);
			        	if(data === "success"){
			        		alert('response: '+tnio_remark.toLowerCase()+' with the penalty of '+mtnio_penalty+' is successfully posted!');
			        		showlistofmasterfilebiometric();
			        		$('#modalnologinandout').modal('hide');
			        		ErrorTimer = 1000;
			        	}else if(data === "duplicate"){
			        		alert('response: duplicate not allowed!');
							$('#modalnologinandout').modal('hide');
			        	}else if(data === "altered"){
			        		alert('response: '+tnio_remark.toLowerCase()+' with the penalty of '+mtnio_penalty+' is successfully altered!');
							showlistofmasterfilebiometric();
							$('#modalnologinandout').modal('hide');
							ErrorTimer = 1000;
			        	}

			        }
			    });

	        }

	    }

	});


	$('#modalnologinandoutdeletionconfirm').on('click', function(){

   		var tk_id 	= $('#modalnologinandoutdeletionattlogID').html();
		var tnio_id = $('#modalnologinandoutdeletionlinkID').html();
	    var tk_date = $('#modalnologinandoutdeletionDate').html();
	    var tk_time = $('#modalnologinandoutdeletionTime').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
			data: 	{ master_key: "modalnologinandoutdeletionconfirm", tk_id:tk_id, tnio_id:tnio_id, tk_date:tk_date, tk_time:tk_time },
			success: function(data){
				// alert(data);
		        $('#modalnologinandoutdeletion').modal('hide');
		        showlistofmasterfilebiometric();
			}
		});

   	});

	$('#tuo_periodStartTime').on('input', function() {
		totalundertimeconsume();
	});
	$('#tuo_periodEndTime').on('input', function() {
		totalundertimeconsume();
	});

	$('#tuo_breakDeduction').change(function(){
   		totalundertimeconsume();
   	});

	function totalundertimeconsume(){

		var tuo_breakDeduction 	= $('#tuo_breakDeduction').val();
		var tuo_periodStartDate = $('#tuo_periodStartDate').val();
		var tuo_periodStartTime = $('#tuo_periodStartTime').val();
		var tuo_periodEndTime 	= $('#tuo_periodEndTime').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
	        data:{ 	master_key:"totalundertimeconsume", tuo_periodStartDate:tuo_periodStartDate, tuo_periodStartTime:tuo_periodStartTime, 
	        		tuo_periodEndTime:tuo_periodEndTime, tuo_breakDeduction:tuo_breakDeduction},
	        success: function(data) {
	        	$('#tuo_consume').val(data);
	        }
	    });

	}


	$('#btnupdateundertime').on('click', function(){
   		
   		var tou_id 				= $('#tou_id').html();
   		var tuo_breakDeduction 	= $('#tuo_breakDeduction').val();
   		var tuo_periodStartTime = $('#tuo_periodStartTime').val();
   		var tuo_periodEndTime 	= $('#tuo_periodEndTime').val();
   		var tuo_consume 		= $('#tuo_consume').val();

   		if(tou_id == 0 || tuo_periodStartTime == null || tuo_periodStartTime === "00:00" || tuo_periodEndTime == null || 
   			tuo_periodEndTime == "00:00" || tuo_consume == 0 || tuo_consume === "0.00"){
	    	alert("response: empty field are not allowed!");
	   	}else if(tuo_consume > 3){
	   		alert("response: sorry undertime more than 3 Hours is not allowed!");
	    }else{
	    	var msgbox 	= confirm('Are you certain you want to update udertime '+tuo_periodStartTime+'-'+tuo_periodEndTime+'?');
	        if(msgbox === true){
	        	$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
			        data:{ 	master_key:"btnupdateundertimeconfirm", tou_id:tou_id, tuo_breakDeduction:tuo_breakDeduction, 
			        		tuo_periodStartTime:tuo_periodStartTime, tuo_periodEndTime:tuo_periodEndTime, tuo_consume:tuo_consume,},
			        success: function(data) {
			        	// alert(data);
			        	// console.log(data);
			        	if(data === "success"){
			        		alert('response: successfully update deduction '+tuo_consume+' hrs');
			        		showlistofmasterfilebiometric();
			        		$('#modalundertimealteration').modal('hide');
			        		ErrorTimer = 1000;
			        	}else if(data === "duplicate"){
			        		alert('response: duplicate not allowed!');
			        		$('#modalundertimealteration').modal('hide');
			        	}else if(data === "altered"){
			        		alert('response: successfully update deduction '+tuo_consume+' hrs');
							showlistofmasterfilebiometric();
							$('#modalundertimealteration').modal('hide');
							ErrorTimer = 1000;
			        	}

			        }
			    });

	        }

   		}
   		
   	});

   	$('#two_startperiodTime').on('input', function() {
		two_periodTotal();
	});

   	$('#two_endperiodTime').on('input', function() {
		two_periodTotal();
	});

   	function two_periodTotal(){
		
		var late_periodDate 	= $('#late_periodDate').val();
		var two_startperiodTime = $('#two_startperiodTime').val();
		var two_endperiodTime 	= $('#two_endperiodTime').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
	        data:{ 	master_key:"two_periodTotal", tktr_periodDate:late_periodDate, two_startperiodTime:two_startperiodTime, 
	        		two_endperiodTime:two_endperiodTime,},
	        success: function(data) {
	        	$('#late_minutes').val(data);
	        }
	    });

	}

   	$('#btnenabledlate').on('click', function(){
   		
		document.getElementById("two_startperiodTime").disabled = false;
		document.getElementById("two_endperiodTime").disabled = false;
		
   	});


   	$('#btnupdatelate').on('click', function(){
   		
   		var EmpID 			= $('#dtrEmpID').html();
   		var late_timestart 	= $('#two_startperiodTime').val();
   		var late_timesend 	= $('#two_endperiodTime').val();
   		var late_periodDate = $('#late_periodDate').val();
   		var late_minutes 	= $('#late_minutes').val();
   		var comp_id 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var branch_id 		= $('#selectlistofmasterfilebranch').children(":selected").attr("id");

   		var msgbox 	= confirm('Are you certain you want to add late penalty of '+late_minutes+' mins ?');
        if(msgbox === true){
        	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
		        data:{ 	master_key:"btnupdatelateconfirm", EmpID:EmpID, late_timestart:late_timestart, late_timesend:late_timesend, 
		        		late_periodDate:late_periodDate, late_minutes:late_minutes, comp_id:comp_id, branch_id:branch_id },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	if(data === "success"){
		        		alert('response: successfully add late penalty of '+late_minutes+' min(s)');
		        		showlistofmasterfilebiometric();
		        		$('#modallatepenalty').modal('hide');
		        		ErrorTimer = 1000;
		        	}else if(data === "duplicate"){
		        		alert('response: duplicate not allowed!');
						$('#modallatepenalty').modal('hide');
		        	}else if(data === "altered"){
		        		alert('response: successfully update late penalty of '+late_minutes+' min(s)');
						showlistofmasterfilebiometric();
						$('#modallatepenalty').modal('hide');
						ErrorTimer = 1000;
		        	}

		        }
		    });

        }
   		
   	});


   	$('#modalremovelateconfirmation').on('click', function(){

   		var late_id = $('#modalremovelateID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
			data: 	{ master_key: "modalremovelateconfirmation", late_id:late_id },
			success: function(data){
		        $('#modalremovelate').modal('hide');
		        showlistofmasterfilebiometric();
			}
		});

   	});

   	$('#modaltrackingremoveconfirmation').on('click', function(){

   		var trackingID = $('#modaltrackingremoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
			data: 	{ master_key: "modaltrackingremoveconfirmation", trackingID:trackingID },
			success: function(data){
				// alert(data);
		        $('#modaltrackingremove').modal('hide');
		        showlistofmasterfilebiometric();
			}
		});

   	});


	$('#btngenerateattendance').on('click',function(){

		var comp_id 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var branch_id 		= $('#selectlistofmasterfilebranch').children(":selected").attr("id");
		var dep_ID 			= $('#selectlistofmasterfiledepartment').children(":selected").attr("id");
		var compName 		= $('#selectlistofmasterfilecompanyonly').val();
		var branchName 		= $('#selectlistofmasterfilebranch').val();
		var depName 		= $('#selectlistofmasterfiledepartment').val();
		var arrperiodcover 	= $('#showtimekeepingperiodcoverDTR').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split("*+*+*");
		var payrollStart 	= resperiodcover[0];
		var payrollEnd 		= resperiodcover[1];
		var payrollDate 	= $('#payrollDate').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
	        data:{ 	master_key:"btngenerateattendanceperbranch", comp_id:comp_id, branch_id:branch_id, dep_ID:dep_ID, 
	        		payrollStart:payrollStart, payrollEnd:payrollEnd, payrollDate:payrollDate, compName:compName, 
	        		branchName:branchName, depName:depName,},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	window.open( "../reports/printdailytimerecordattendancecurrentbranch.php", "_blank");
				$('#modalprintindividualattlog').modal('hide');
	        }
	    });

	});


   	$('#modalprintindividualattlogconfirmation').on('click',function(){

		var EmployeeID 		= $('#dtrEmpID').html();
		var EmployeeAppID 	= $('#dtrAppID').html();
		var EmployeeName 	= $('#dtrfullname').html();
		var arrperiodcover 	= $('#showtimekeepingperiodcoverDTR').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split("*+*+*");
		var payrollStart 	= resperiodcover[0];
		var payrollEnd 		= resperiodcover[1];
		var payrollDate 	= $('#payrollDate').html();
		var comp_id 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var branch_id 		= $('#selectlistofmasterfilebranch').children(":selected").attr("id");

		$.ajax({
        	type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_employeeDTR.php',
	        data:{ 	master_key:"modalprintindividualattlogconfirmation", EmployeeID:EmployeeID, EmployeeAppID:EmployeeAppID, 
	        		EmployeeName:EmployeeName, payrollStart:payrollStart, payrollEnd:payrollEnd, payrollDate:payrollDate, 
	        		comp_id:comp_id, branch_id:branch_id },
	        success: function(data){
				// alert(data);
				// console.log(data);
				window.open( "../reports/printdailytimerecordattendancecurrent.php", "_blank");
				$('#modalprintindividualattlog').modal('hide');
					
			}

		});

	});

	

});