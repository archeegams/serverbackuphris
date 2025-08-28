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
	    }
   	}

	selectlistofmasterfilecompanyonlyfirstresult();
	selectlistofmasterfilecompanyonly();
	showtimekeepingperiodcoverDTR();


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
                showlistofmasterfileemployeewithdepartmentpayroll();
	        }
	    });

	}

	$('#selectlistofmasterfiledepartment').change(function(){

		showlistofmasterfileemployeewithdepartmentpayroll();

	});


	function showlistofmasterfileemployeewithdepartmentpayroll(){
		
		var comp_id 	= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var branch_id 	= $('#selectlistofmasterfilebranch').children(":selected").attr("id");
		var dep_ID 		= $('#selectlistofmasterfiledepartment').children(":selected").attr("id");
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showlistofmasterfileemployeewithdepartmentpayroll", comp_id:comp_id, branch_id:branch_id, dep_ID:dep_ID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var arrData = data.split('#*#*#');
	        	$('#showlistofmasterfileemployeewithdepartmentpayroll').empty();
                $('#showlistofmasterfileemployeewithdepartmentpayroll').append(arrData[0]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                $('#payrollprogress').html(arrData[1]);
                ErrorTimer = 0;
	        }
	    });

	}

	$('#showlistofmasterfileemployeewithdepartmentpayroll').on('click','a',function(){

	    var temployeeinfo  	= $(this).attr('id');
	    var employeeinfo 	= temployeeinfo.split("*+*+*");
	    var employeeKey 	= employeeinfo[0];
	    var employeeID 		= employeeinfo[1];
	    var employeeName 	= employeeinfo[2];
	    var employeeAppID 	= employeeinfo[3];
	    var prs_id 			= employeeinfo[4];
	    var dtr_status 		= employeeinfo[5];
	    var prs_status 		= employeeinfo[6];
	    var ratetype 		= employeeinfo[7];
	    var ratebasic 		= employeeinfo[8];
	    var lateallowance 	= employeeinfo[9];
	    var payrollDate 	= employeeinfo[10];
	    var pyc_EmpName 	= employeeinfo[11];
	    var prs_branchID 	= employeeinfo[12];
	    var prs_compID 		= employeeinfo[13];
	    var workType 		= employeeinfo[14];
	    var mmecID 			= employeeinfo[15];
	    var ratecola 		= employeeinfo[16];
	    var converteratmID 	= employeeinfo[17];
	    var converteratmNm 	= employeeinfo[18];
	    var mpositionID 	= employeeinfo[19];
	    
	    $('#dtr_status').html(dtr_status);
	    $('#pyc_EmpName').html(pyc_EmpName);
	    $('#prs_branchID').html(prs_branchID);
	    $('#prs_compID').html(prs_compID);
	    $('#workType').html(workType);
	    $('#mmecID').html(mmecID);
	    $('#converteratmID').html(converteratmID);
	    $('#converteratmNm').html(converteratmNm);
	    $('#mpositionID').html(mpositionID);
	    $('#showlistofmasterfiledtrsummary tbody').empty();
		$('#showlistofmasterfiledtrsummary tbody').append('<tr class="table-dark"><td colspan="5" class="text-center">'+
                                                        	'* no data found *</td></tr>');
		$('#showlistofmasterfilegoverment tbody').empty();
		$('#showlistofmasterfilegoverment tbody').append('<tr class="table-dark"><td colspan="5" class="text-center">'+
                                                        	'* no data found *</td></tr>');
		$('#showlistofpayrolladdback tbody').empty();
		$('#showlistofpayrolladdback tbody').append('<tr class="table-dark"><td colspan="5" class="text-center">'+
                                                        	'* no data found *</td></tr>');
		if(ratebasic == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : I apologize, but the employee is not currently paid.');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = -1;

	    }else if(dtr_status === "closed" && prs_status === "open"){

	    	ErrorTimer = 1000;
			$('#dtrEmpID').html(employeeID);
		    $('#dtrAppID').html(employeeAppID);
		    $('#prs_id').html(prs_id);
		    $('#prs_status').html(prs_status);
		    
		    $('#ratetype').html(ratetype);
		    $('#ratecategory').html('<i class="ri-stack-line align-middle me-1 lh-1"></i> '+ratetype.toUpperCase());
		    $('#ratebasic').html(ratebasic);
		    $('#ratecola').html(ratecola);
		    $('#lateallowance').html(lateallowance);
		    $('#payrollDate').html(payrollDate);
		    $('#dtremployeeName').html('<i class="ri-user-3-fill align-middle me-1 text-primary"></i> '+employeeName+', '+converteratmNm);

			$('#salarypermonth').html("0.00");
		    $('#insalarypermonth').html("0.00");
		    $('#grosstotal').html("0.00");
		    $('#prs_grosspay').html("0.00");
		    $('#dtremployeeservice').html("*");
		    showlistofmasterfiledtrsummary();

		}else if(dtr_status === "closed" && prs_status === "closed"){

	    	$('#modalerrorhandlermessage').html('Data-Relation : '+employeeName+' is already published, please contact administrator '+
	    										'to open payroll summary with alteration!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = -1;

	    }else{

	    	$('#modalerrorhandlermessage').html('Data-Relation : '+employeeName+' is not yet done for timekeeping reading!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = -1;

			$('#dtrEmpID').html("0");
			$('#dtrAppID').html("0");
			$('#prs_id').html("0");
			$('#dtremployeeName').html('<i class="ri-user-3-fill align-middle me-1 text-primary"></i> EMPLOYEE NAME');
			$('#grosstotal').html('*');
			$('#showlistofmasterfiledtrsummary tbody').empty();
			$('#showlistofmasterfiledtrsummary tbody').append('<tr class="table-success"><td class="">GROSS PAY</td>'+
														'<td class="text-end" colspan="4">0.00</td></tr>');
			$('#salarypermonth').html('*');
			$('#showlistofmasterfilegoverment tbody').empty();
			$('#showlistofmasterfilegoverment tbody').append('<tr class="table-danger"><td class="">TOTAL</td>'+
														'<td class="text-end" colspan="4">0.00</td></tr>');
			$('#showlistofpayrolladdback tbody').empty();
			$('#showlistofpayrolladdback tbody').append('<tr class="table-danger"><td class="">TOTAL</td>'+
														'<td class="text-end">0.00</td></tr>');
			$('#loansalaryremaining').html('*');
			$('#showlistofmasterfileloanassistance tbody').empty();
			$('#showlistofmasterfileloanassistance tbody').append('<tr class="table-dark"><td class="">TOTAL</td>'+
														'<td class="text-end" colspan="4">0.00</td></tr>');
			$('#forinsalaryremaining').html('*');
			$('#showlistofmasterfileforinternaldeduction tbody').empty();
			$('#showlistofmasterfileforinternaldeduction tbody').append('<tr class="table-dark"><td class="">TOTAL</td>'+
														'<td class="text-end" colspan="4">0.00</td></tr>');
			$('#foroutsalaryremaining').html('*');
			$('#showlistofmasterfileforoutdeduction tbody').empty();
			$('#showlistofmasterfileforoutdeduction tbody').append('<tr class="table-dark"><td class="">TOTAL</td>'+
														'<td class="text-end" colspan="4">0.00</td></tr>');
			$('#dtrsummary').html("DTR Summary :");
			$('#dtremployeeservice').html("Hired");

			$('#grosstotal').html('Basic : 0.00');
			$('#salarypermonth').html('Contribution : 0.00');
			$('#loansalaryremaining').html('Partial : 0.00');
			$('#forinsalaryremaining').html('Partial : 0.00');
			$('#foroutsalaryremaining').html('Partial : 0.00');
			$('#totalnetpay').html('Net Pay : 0.00');
			
	    }
		    
	  
	});


	function showlistofmasterfiledtrsummary() {

	    var EmpID 			= $('#dtrEmpID').html();
	    var AppID 			= $('#dtrAppID').html();
	    // var dtrdutyHours 	= $('#dtrdutyHours').html();
	    var BranchName 		= $('#selectlistofmasterfilebranch').val();
	    var arrperiodcover 	= $('#showtimekeepingperiodcoverDTR').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split("*+*+*");
		var resperiondstart = resperiodcover[0];
		var resperiondend 	= resperiodcover[1];
		var dtremployeeName = $('#dtremployeeName').html();
		var ratetype 		= $('#ratetype').html();
		var ratebasic 		= $('#ratebasic').html();
		var ratecola 		= $('#ratecola').html();

		$('#dataloadingTitle').html(dtremployeeName+"<br/><br/>Please be patient as it takes a few seconds to generate the summary DTR.");
		$('#dataloading').modal('show');

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
	        data:{ 	master_key:"showlistofmasterfiledtrsummary", EmpID:EmpID, AppID:AppID, BranchName:BranchName, 
	        		resperiondstart:resperiondstart, resperiondend:resperiondend, ratetype:ratetype, ratebasic:ratebasic, 
	        		ratecola:ratecola },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('*+*+*');
	        	$('#showlistofmasterfiledtrsummary tbody').empty();
				$('#showlistofmasterfiledtrsummary tbody').append(data[0]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				$('#dtremployeeservice').html('<i class="ri-calendar-line align-bottom me-1 text-success"></i> '+data[1]);
				$('#grosstotal').html(data[2]);
				$('#prs_grosspay').html(data[3]);
				$('#salarypermonth').html('Monthly : '+data[4]);
				$('#insalarypermonth').html(data[5]);
				$('#lateremaining').html(data[6]);
				$('#prs_totallate').html(data[7]);
				$('#prs_payroll').html(data[8]);
				$('#prs_totalbasic').html(data[9]);
				$('#forthirteenth').html(data[10]);
				showlistofmasterfilegoverment();
				ErrorTimer = 0;
	        }
	    });
	}


	function showlistofmasterfilegoverment(){

		var EmpName 			= $('#pyc_EmpName').html();
		var EmpID 				= $('#dtrEmpID').html();
		var insalarypermonth 	= $('#insalarypermonth').html();
		var insalarygrosstotal 	= $('#prs_grosspay').html();
		var arrperiodcover 		= $('#showtimekeepingperiodcoverDTR').children(":selected").attr("id");
		var resperiodcover 		= arrperiodcover.split("*+*+*");
		var resperiondstart 	= resperiodcover[0];
		var resperiondend 		= resperiodcover[1];
		var payrollDate 		= $('#payrollDate').html();
		var workType 			= $('#workType').html();
		var mmecID 				= $('#mmecID').html();
		
    	$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
	        data:{ 	master_key:"showlistofmasterfilegoverment", EmpID:EmpID, insalarypermonth:insalarypermonth, 
	        		resperiondstart:resperiondstart, resperiondend:resperiondend, insalarygrosstotal:insalarygrosstotal, 
	        		payrollDate:payrollDate, EmpName:EmpName, workType:workType, mmecID:mmecID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('*#*#*');
				$('#showlistofmasterfilegoverment tbody').empty();
				$('#showlistofmasterfilegoverment tbody').append(data[0]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				$('#prs_tcontribution').html(data[1]);
				$('#addbackpartialremaining').html('Partial : '+data[2]);
				$('#inaddbackpartialremaining').html(data[3]);
				// $('#loansalaryremaining').html('Partial : '+data[2]);
				// $('#inloansalaryremaining').html(data[3]);
				showlistofpayrolladdback();
    			
	        }
	    });

	}


	function showlistofpayrolladdback(){

		var EmpName 			= $('#pyc_EmpName').html();
		var EmpID 				= $('#dtrEmpID').html();
		var insalarypermonth 	= $('#insalarypermonth').html();
		var insalarygrosstotal 	= $('#inaddbackpartialremaining').html();
		var arrperiodcover 		= $('#showtimekeepingperiodcoverDTR').children(":selected").attr("id");
		var resperiodcover 		= arrperiodcover.split("*+*+*");
		var resperiondstart 	= resperiodcover[0];
		var resperiondend 		= resperiodcover[1];
		var payrollDate 		= $('#payrollDate').html();
		var workType 			= $('#workType').html();
		var mmecID 				= $('#mmecID').html();
		
    	$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
	        data:{ 	master_key:"showlistofpayrolladdback", EmpID:EmpID, insalarypermonth:insalarypermonth, 
	        		resperiondstart:resperiondstart, resperiondend:resperiondend, insalarygrosstotal:insalarygrosstotal, 
	        		payrollDate:payrollDate, EmpName:EmpName, workType:workType, mmecID:mmecID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('*#*#*');
				$('#showlistofpayrolladdback tbody').empty();
				$('#showlistofpayrolladdback tbody').append(data[0]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				$('#prs_payrolladdback').html(data[1]);
				// $('#addbackpartialremaining').html('Partial : '+data[2]);
				// $('#inaddbackpartialremaining').html(data[3]);
				$('#loansalaryremaining').html('Partial : '+data[2]);
				$('#inloansalaryremaining').html(data[3]);
				showlistofmasterfileloanassistance();
    			
	        }
	    });

	}


	$('#showlistofmasterfilegoverment').on('click','a',function(){

	    var arrtdeduct  = $(this).attr('id');
	    var arrdeduct 	= arrtdeduct.split("*+*+*");
	    var pyc_key 	= arrdeduct[0];
	    var pyc_id 		= arrdeduct[1];
	    var pyc_counter = arrdeduct[2];
	    var mgov_code 	= arrdeduct[3];

	    if(pyc_key === "pass"){

	    	if(pyc_counter == 0){
	    		
	    		$('#modalcontributionconfirmationTitle').html(mgov_code+" execution of <b class='text-primary'>Pass Contribution</b> is imminent.");
	    		$('#modalcontributionconfirmationCategory').html("pass");
	    		$('#modalcontributionconfirmationID').html(pyc_id);
	    		$('#modalcontributionconfirmation').modal('show');

	    	}else{

	    		$('#modalerrorhandlermessage').html('Data-Relation : <b class="text-dark">Pass Contribution</b> is already executed!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

	    	}

	    }else if(pyc_key === "deduct"){

	    	if(pyc_counter == 0){

	    		$('#modalcontributionconfirmationTitle').html(mgov_code+" execution of <b class='text-danger'>Deduct Contribution</b> is imminent.");
	    		$('#modalcontributionconfirmationCategory').html("deduct");
	    		$('#modalcontributionconfirmationID').html(pyc_id);
	    		$('#modalcontributionconfirmation').modal('show');

	    	}else{

	    		$('#modalerrorhandlermessage').html('Data-Relation : <b class="text-dark">Deduct Contribution</b> is already executed!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

	    	}

	    }else if(pyc_key === "admin"){

	    	if(pyc_counter == 0){

	    		$('#modalcontributionconfirmationTitle').html(mgov_code+" execution of <b class='text-danger'>Admin Contribution</b> is imminent.");
	    		$('#modalcontributionconfirmationCategory').html("admin");
	    		$('#modalcontributionconfirmationID').html(pyc_id);
	    		$('#modalcontributionconfirmation').modal('show');

	    	}else{

	    		$('#modalerrorhandlermessage').html('Data-Relation : <b class="text-dark">Admin Contribution</b> is already executed!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

	    	}

	    }

	  
	});


	$('#modalcontributionconfirmationEvent').on('click',function(){
		
		var EmpID 			= $('#dtrEmpID').html();
		var pyc_id 			= $('#modalcontributionconfirmationID').html();
		var pyc_category 	= $('#modalcontributionconfirmationCategory').html();

		if(EmpID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : please select employee for Contribution!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
		        data:{ 	master_key:"modalcontributionconfirmationEvent", EmpID:EmpID, pyc_id:pyc_id, pyc_category:pyc_category, },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	$('#modalcontributionconfirmation').modal('hide');
		        	if(data === "altered"){
						showlistofmasterfilegoverment();
		        		$('#dataloadingTitle').html('Successfully Executed, Remark: '+pyc_category.toUpperCase());
						$('#dataloading').modal('show');
						ErrorTimer = 0;
					}else{
						$('#modalerrorhandlermessage').html('Data-Relation : error in execution');
						$('#modalerrorhandler').modal('show');
						ErrorTimer = 0;
		        	}
						
		        }
		    });

		}
		
	});

	function showlistofmasterfileloanassistance(){
		
		var EmpID 				= $('#dtrEmpID').html();
		var insalaryremaining 	= $('#inloansalaryremaining').html();
		var arrperiodcover 		= $('#showtimekeepingperiodcoverDTR').children(":selected").attr("id");
		var resperiodcover 		= arrperiodcover.split("*+*+*");
		var resperiondstart 	= resperiodcover[0];
		var resperiondend 		= resperiodcover[1];
		var payrollDate 		= $('#payrollDate').html();
		var mmecID 				= $('#mmecID').html();
		var prs_compID 			= $('#prs_compID').html();
		var prs_branchID 		= $('#prs_branchID').html();

    	$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
	        data:{ 	master_key:"showlistofmasterfileloanassistance", EmpID:EmpID,insalaryremaining:insalaryremaining, 
	        		resperiondstart:resperiondstart, resperiondend:resperiondend, payrollDate:payrollDate, mmecID:mmecID, 
	        		prs_compID:prs_compID, prs_branchID:prs_branchID},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('*#*#*');
				$('#showlistofmasterfileloanassistance tbody').empty();
				$('#showlistofmasterfileloanassistance tbody').append(data[0]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				$('#forinsalaryremaining').html('Partial : '+data[1]);
				$('#inforinsalaryremaining').html(data[2]);
				$('#prs_tgovtloan').html(data[3]);
				showlistofmasterfileforinternaldeduction();
	        }
	    });

	}

	$('#showlistofmasterfileloanassistance').on('click','a',function(){

	    var arrtdeduct  	= $(this).attr('id');
	    var arrdeduct 		= arrtdeduct.split("*+*+*");
	    var pout_key 		= arrdeduct[0];
	    var pout_id 		= arrdeduct[1];
	    var pout_counter 	= arrdeduct[2];
	    var pout_amount 	= arrdeduct[3];
	    var pout_deduct 	= arrdeduct[4];

	    if(pout_key === "pass"){

	    	if(pout_counter == 0){
	    		
	    		$('#modalgovtloanconfirmationTitle').html("execution of <b class='text-primary'>Pass HMO & Loan Assistance</b> is imminent.");
	    		$('#modalgovtloanconfirmationCategory').html(pout_key);
	    		$('#modalgovtloanconfirmationID').html(pout_id);
	    		$('#modalgovtloanconfirmationAmount').html(pout_amount);
	    		$('#modalgovtloanconfirmationDeduct').html(pout_deduct);
	    		$('#modalgovtloanconfirmation').modal('show');

	    	}else{

	    		$('#modalerrorhandlermessage').html('Data-Relation : <b class="text-dark">Pass HMO & Loan Assistance</b> is already executed!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

	    	}

	    }else if(pout_key === "deduct"){

	    	if(pout_counter == 0){

	    		$('#modalgovtloanconfirmationTitle').html("execution of <b class='text-danger'>Deduct HMO & Loan Assistance</b> is imminent.");
	    		$('#modalgovtloanconfirmationCategory').html(pout_key);
	    		$('#modalgovtloanconfirmationID').html(pout_id);
	    		$('#modalgovtloanconfirmationAmount').html(pout_amount);
	    		$('#modalgovtloanconfirmationDeduct').html(pout_deduct);
	    		$('#modalgovtloanconfirmation').modal('show');

	    	}else{

	    		$('#modalerrorhandlermessage').html('Data-Relation : <b class="text-dark">Deduct HMO & Loan Assistance</b> is already executed!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

	    	}

	    }else if(pout_key === "admin"){

	    	if(pout_counter == 0){

	    		$('#modalgovtloanconfirmationTitle').html("execution of <b class='text-danger'>Admin HMO & Loan Assistance</b> is imminent.");
	    		$('#modalgovtloanconfirmationCategory').html(pout_key);
	    		$('#modalgovtloanconfirmationID').html(pout_id);
	    		$('#modalgovtloanconfirmationAmount').html(pout_amount);
	    		$('#modalgovtloanconfirmationDeduct').html(pout_deduct);
	    		$('#modalgovtloanconfirmation').modal('show');

	    	}else{

	    		$('#modalerrorhandlermessage').html('Data-Relation : <b class="text-dark">Deduct HMO & Loan Assistance</b> is already executed!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

	    	}

	    }

	  
	});


	$('#modalgovtloanconfirmationEvent').on('click',function(){
		
		var EmpID 			= $('#dtrEmpID').html();
		var pout_id 		= $('#modalgovtloanconfirmationID').html();
		var pout_category 	= $('#modalgovtloanconfirmationCategory').html();
		var pout_amount 	= $('#modalgovtloanconfirmationAmount').html();
		var pout_deduct 	= $('#modalgovtloanconfirmationDeduct').html();

		if(EmpID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : please select employee for HMO & Loan Assistance!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
		        data:{ 	master_key:"modalgovtloanconfirmationEvent", EmpID:EmpID, pout_id:pout_id, pout_category:pout_category, 
		        		pout_amount:pout_amount, pout_deduct:pout_deduct,},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	$('#modalgovtloanconfirmation').modal('hide');
		        	if(data === "altered"){
						showlistofmasterfileloanassistance();
		        		$('#dataloadingTitle').html('Successfully Executed, Remark: '+pout_category.toUpperCase());
						$('#dataloading').modal('show');
						ErrorTimer = 0;
					}else{
						$('#modalerrorhandlermessage').html('Data-Relation : error in execution');
						$('#modalerrorhandler').modal('show');
						ErrorTimer = 0;
		        	}
						
		        }
		    });

		}
		
	});


	function showlistofmasterfileforinternaldeduction(){
		
		var EmpID 				= $('#dtrEmpID').html();
		var insalaryremaining 	= $('#inforinsalaryremaining').html();
		var arrperiodcover 		= $('#showtimekeepingperiodcoverDTR').children(":selected").attr("id");
		var resperiodcover 		= arrperiodcover.split("*+*+*");
		var resperiondstart 	= resperiodcover[0];
		var resperiondend 		= resperiodcover[1];
		var payrollDate 		= $('#payrollDate').html();
		var mmecID 				= $('#mmecID').html();
		var pout_compID 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var prs_branchID 		= $('#prs_branchID').html();

    	$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
	        data:{ 	master_key:"showlistofmasterfileforinternaldeduction", EmpID:EmpID,insalaryremaining:insalaryremaining, 
	        		resperiondstart:resperiondstart, resperiondend:resperiondend, payrollDate:payrollDate, mmecID:mmecID, 
	        		pout_compID:pout_compID, prs_branchID:prs_branchID},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('*#*#*');
				$('#showlistofmasterfileforinternaldeduction tbody').empty();
				$('#showlistofmasterfileforinternaldeduction tbody').append(data[0]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				$('#foroutsalaryremaining').html('Partial : '+data[1]);
				$('#inforoutsalaryremaining').html(data[2]);
				$('#prs_indeduction').html(data[3]);
				showlistofmasterfileforoutdeduction();
				// $('#prs_tcontribution').html(data[1]);
    			
	        }
	    });

	}


	$('#showlistofmasterfileforinternaldeduction').on('click','a',function(){

	    var arrtdeduct  	= $(this).attr('id');
	    var arrdeduct 		= arrtdeduct.split("*+*+*");
	    var pout_key 		= arrdeduct[0];
	    var pout_id 		= arrdeduct[1];
	    var pout_counter 	= arrdeduct[2];
	    var pout_amount 	= arrdeduct[3];
	    var pout_deduct 	= arrdeduct[4];
	    var dfo_particular 	= arrdeduct[5];

	    if(pout_key === "pass"){

	    	if(pout_counter == 0){
	    		
	    		$('#modalinternaldeductionconfirmationTitle').html(dfo_particular+
	    												"<br/><br/>execution of <b class='text-primary'>Pass Internal Deduction</b> is imminent.");
	    		$('#modalinternaldeductionconfirmationCategory').html(pout_key);
	    		$('#modalinternaldeductionconfirmationID').html(pout_id);
	    		$('#modalinternaldeductionconfirmationAmount').html(pout_amount);
	    		$('#modalinternaldeductionconfirmationDeduct').html(pout_deduct);
	    		$('#modalinternaldeductionconfirmation').modal('show');

	    	}else{

	    		$('#modalerrorhandlermessage').html('Data-Relation : <b class="text-dark">Pass Internal Deduction</b> is already executed!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

	    	}

	    }else if(pout_key === "deduct"){

	    	if(pout_counter == 0){

	    		$('#modalinternaldeductionconfirmationTitle').html(dfo_particular+
	    												"<br/><br/>execution of <b class='text-danger'>Deduct Internal Deduction</b> is imminent.");
	    		$('#modalinternaldeductionconfirmationCategory').html(pout_key);
	    		$('#modalinternaldeductionconfirmationID').html(pout_id);
	    		$('#modalinternaldeductionconfirmationAmount').html(pout_amount);
	    		$('#modalinternaldeductionconfirmationDeduct').html(pout_deduct);
	    		$('#modalinternaldeductionconfirmation').modal('show');

	    	}else{

	    		$('#modalerrorhandlermessage').html('Data-Relation : <b class="text-dark">Deduct Internal Deduction</b> is already executed!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

	    	}

	    }else if(pout_key === "admin"){

	    	if(pout_counter == 0){

	    		$('#modalinternaldeductionconfirmationTitle').html(dfo_particular+
	    												"<br/><br/>execution of <b class='text-danger'>Admin Internal Deduction</b> is imminent.");
	    		$('#modalinternaldeductionconfirmationCategory').html(pout_key);
	    		$('#modalinternaldeductionconfirmationID').html(pout_id);
	    		$('#modalinternaldeductionconfirmationAmount').html(pout_amount);
	    		$('#modalinternaldeductionconfirmationDeduct').html(pout_deduct);
	    		$('#modalinternaldeductionconfirmation').modal('show');

	    	}else{

	    		$('#modalerrorhandlermessage').html('Data-Relation : <b class="text-dark">Admin Internal Deduction</b> is already executed!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

	    	}

	    }

	  
	});


	$('#modalinternaldeductionconfirmationEvent').on('click',function(){
		
		var EmpID 			= $('#dtrEmpID').html();
		var pout_id 		= $('#modalinternaldeductionconfirmationID').html();
		var pout_category 	= $('#modalinternaldeductionconfirmationCategory').html();
		var pout_amount 	= $('#modalinternaldeductionconfirmationAmount').html();
		var pout_deduct 	= $('#modalinternaldeductionconfirmationDeduct').html();

		if(EmpID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : please select employee for Internal Deduction!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
		        data:{ 	master_key:"modalinternaldeductionconfirmationEvent", EmpID:EmpID, pout_id:pout_id, pout_category:pout_category, 
		        		pout_amount:pout_amount, pout_deduct:pout_deduct,},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	$('#modalinternaldeductionconfirmation').modal('hide');
		        	if(data === "altered"){
						showlistofmasterfileforinternaldeduction();
		        		$('#dataloadingTitle').html('Successfully Executed, Remark: '+pout_category.toUpperCase());
						$('#dataloading').modal('show');
						ErrorTimer = 0;
					}else{
						$('#modalerrorhandlermessage').html('Data-Relation : error in execution');
						$('#modalerrorhandler').modal('show');
						ErrorTimer = 0;
		        	}
						
		        }
		    });

		}
		
	});


	function showlistofmasterfileforoutdeduction(){
		
		var EmpID 				= $('#dtrEmpID').html();
		var insalaryremaining 	= $('#inforoutsalaryremaining').html();
		var arrperiodcover 		= $('#showtimekeepingperiodcoverDTR').children(":selected").attr("id");
		var resperiodcover 		= arrperiodcover.split("*+*+*");
		var resperiondstart 	= resperiodcover[0];
		var resperiondend 		= resperiodcover[1];
		var payrollDate 		= $('#payrollDate').html();
		var mmecID 				= $('#mmecID').html();
		var pout_compID 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var prs_branchID 		= $('#prs_branchID').html();

    	$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
	        data:{ 	master_key:"showlistofmasterfileforoutdeduction", EmpID:EmpID,insalaryremaining:insalaryremaining, 
	        		resperiondstart:resperiondstart, resperiondend:resperiondend, payrollDate:payrollDate, mmecID:mmecID, 
	        		pout_compID:pout_compID, prs_branchID:prs_branchID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('*#*#*');
				$('#showlistofmasterfileforoutdeduction tbody').empty();
				$('#showlistofmasterfileforoutdeduction tbody').append(data[0]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				$('#totalnetpay').html(data[1]);
				$('#prs_netpay').html(data[2]);
				$('#prs_fodeduction').html(data[3]);
				// $('#prs_tcontribution').html(data[1]);
    			
	        }
	    });

	}


	$('#showlistofmasterfileforoutdeduction').on('click','a',function(){

	    var arrtdeduct  	= $(this).attr('id');
	    var arrdeduct 		= arrtdeduct.split("*+*+*");
	    var pout_key 		= arrdeduct[0];
	    var pout_id 		= arrdeduct[1];
	    var pout_counter 	= arrdeduct[2];
	    var pout_amount 	= arrdeduct[3];
	    var pout_deduct 	= arrdeduct[4];

	    if(pout_key === "pass"){

	    	if(pout_counter == 0){
	    		
	    		$('#modalforoutdeductionconfirmationTitle').html("execution of <b class='text-primary'>Pass for out Deduction</b> is imminent.");
	    		$('#modalforoutdeductionconfirmationCategory').html(pout_key);
	    		$('#modalforoutdeductionconfirmationID').html(pout_id);
	    		$('#modalforoutdeductionconfirmationAmount').html(pout_amount);
	    		$('#modalforoutdeductionconfirmationDeduct').html(pout_deduct);
	    		$('#modalforoutdeductionconfirmation').modal('show');

	    	}else{

	    		$('#modalerrorhandlermessage').html('Data-Relation : <b class="text-dark">Pass for out Deduction</b> is already executed!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

	    	}

	    }else if(pout_key === "deduct"){

	    	if(pout_counter == 0){

	    		$('#modalforoutdeductionconfirmationTitle').html("execution of <b class='text-danger'>Deduct for out Deduction</b> is imminent.");
	    		$('#modalforoutdeductionconfirmationCategory').html(pout_key);
	    		$('#modalforoutdeductionconfirmationID').html(pout_id);
	    		$('#modalforoutdeductionconfirmationAmount').html(pout_amount);
	    		$('#modalforoutdeductionconfirmationDeduct').html(pout_deduct);
	    		$('#modalforoutdeductionconfirmation').modal('show');

	    	}else{

	    		$('#modalerrorhandlermessage').html('Data-Relation : <b class="text-dark">Deduct for out Deduction</b> is already executed!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

	    	}

	    }else if(pout_key === "admin"){

	    	if(pout_counter == 0){

	    		$('#modalforoutdeductionconfirmationTitle').html("execution of <b class='text-danger'>Admin for out Deduction</b> is imminent.");
	    		$('#modalforoutdeductionconfirmationCategory').html(pout_key);
	    		$('#modalforoutdeductionconfirmationID').html(pout_id);
	    		$('#modalforoutdeductionconfirmationAmount').html(pout_amount);
	    		$('#modalforoutdeductionconfirmationDeduct').html(pout_deduct);
	    		$('#modalforoutdeductionconfirmation').modal('show');

	    	}else{

	    		$('#modalerrorhandlermessage').html('Data-Relation : <b class="text-dark">Admin for out Deduction</b> is already executed!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

	    	}

	    }

	  
	});


	$('#modalforoutdeductionconfirmationEvent').on('click',function(){
		
		var EmpID 			= $('#dtrEmpID').html();
		var pout_id 		= $('#modalforoutdeductionconfirmationID').html();
		var pout_category 	= $('#modalforoutdeductionconfirmationCategory').html();
		var pout_amount 	= $('#modalforoutdeductionconfirmationAmount').html();
		var pout_deduct 	= $('#modalforoutdeductionconfirmationDeduct').html();

		if(EmpID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : please select employee for out Deduction!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
		        data:{ 	master_key:"modalforoutdeductionconfirmationEvent", EmpID:EmpID, pout_id:pout_id, pout_category:pout_category, 
		        		pout_amount:pout_amount, pout_deduct:pout_deduct,},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	$('#modalforoutdeductionconfirmation').modal('hide');
		        	if(data === "altered"){
						showlistofmasterfileforoutdeduction();
		        		$('#dataloadingTitle').html('Successfully Executed, Remark: '+pout_category.toUpperCase());
						$('#dataloading').modal('show');
						ErrorTimer = 0;
					}else{
						$('#modalerrorhandlermessage').html('Data-Relation : error in execution');
						$('#modalerrorhandler').modal('show');
						ErrorTimer = 0;
		        	}
						
		        }
		    });

		}
		
	});



	$('#btnpublish').on('click',function(){
		
		var EmpID 			= $('#dtrEmpID').html();
		var dtremployeeName = $('#dtremployeeName').html();
		var dtrsummary 		= $('#dtrsummary').html();
		var prs_netpay 		= $('#prs_netpay').html();
		var totalnetpay 	= $('#totalnetpay').html();

		if(EmpID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : please select employee to publish!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else if(prs_netpay < 0){

			$('#modalerrorhandlermessage').html('Data-Relation : net salary should not be less than zero.');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modaldtrpostingTitle').html(dtremployeeName+'<br/><br/>Total Net Pay is '+totalnetpay+
									'; payslip will be accessible upon publication.');
			$('#modaldtrposting').modal('show');

		}
		
	});


	$('#modaldtrpostingconfirmation').on('click',function(){

		var prs_id 				= $('#prs_id').html();
		var EmpID 				= $('#dtrEmpID').html();
		var lateremaining 		= $('#lateremaining').html();
		var arrperiodcover 		= $('#showtimekeepingperiodcoverDTR').children(":selected").attr("id");
		var resperiodcover 		= arrperiodcover.split("*+*+*");
		var resperiondstart 	= resperiodcover[0];
		var resperiondend 		= resperiodcover[1];
		var prs_grosspay 		= $('#prs_grosspay').html();
		var prs_tcontribution 	= $('#prs_tcontribution').html();
		var prs_tgovtloan 		= $('#prs_tgovtloan').html();
		var prs_indeduction 	= $('#prs_indeduction').html();
		var prs_fodeduction 	= $('#prs_fodeduction').html();
		var prs_netpay 			= $('#prs_netpay').html();
		var payrollDate 		= $('#payrollDate').html();
		var lateallowance 		= $('#lateallowance').html();
		var prs_totallate 		= $('#prs_totallate').html();
		var prs_payroll 		= $('#prs_payroll').html();
		var prs_totalbasic 		= $('#prs_totalbasic').html();
		var prs_branchID 		= $('#prs_branchID').html();
		var prs_compID 			= $('#prs_compID').html();
		var converteratmID 		= $('#converteratmID').html();
		var forthirteenth 		= $('#forthirteenth').html();
		var mpositionID 		= $('#mpositionID').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
	        data:{ 	master_key:"modaldtrpostingconfirmation", prs_id:prs_id, EmpID:EmpID, resperiondstart:resperiondstart, 
	        		resperiondend:resperiondend, prs_grosspay:prs_grosspay, prs_tcontribution:prs_tcontribution, 
	        		prs_tgovtloan:prs_tgovtloan, prs_indeduction:prs_indeduction, prs_fodeduction:prs_fodeduction, 
	        		prs_netpay:prs_netpay, payrollDate:payrollDate, lateremaining:lateremaining, prs_totallate:prs_totallate, 
	        		prs_payroll:prs_payroll, prs_totalbasic:prs_totalbasic, prs_branchID:prs_branchID, prs_compID:prs_compID, 
	        		converteratmID:converteratmID, forthirteenth:forthirteenth, mpositionID:mpositionID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modaldtrposting').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Published');
					$('#dataloading').modal('show');
					$('#dtrEmpID').html("0");
					$('#dtrAppID').html("0");
					$('#prs_id').html("0");
					$('#dtremployeeName').html('<i class="ri-user-3-fill align-middle me-1 text-primary"></i> EMPLOYEE NAME');
					$('#grosstotal').html('*');
					$('#showlistofmasterfiledtrsummary tbody').empty();
					$('#showlistofmasterfiledtrsummary tbody').append('<tr class="table-success"><td class="">GROSS PAY</td>'+
																'<td class="text-end" colspan="4">0.00</td></tr>');
					$('#salarypermonth').html('*');
					$('#showlistofmasterfilegoverment tbody').empty();
					$('#showlistofmasterfilegoverment tbody').append('<tr class="table-danger"><td class="">TOTAL</td>'+
																'<td class="text-end" colspan="4">0.00</td></tr>');
					$('#addbackpartialremaining').html('*');
					$('#showlistofpayrolladdback tbody').empty();
					$('#showlistofpayrolladdback tbody').append('<tr class="table-dark"><td class="">TOTAL</td>'+
																'<td class="text-end">0.00</td></tr>');
					$('#loansalaryremaining').html('*');
					$('#showlistofmasterfileloanassistance tbody').empty();
					$('#showlistofmasterfileloanassistance tbody').append('<tr class="table-dark"><td class="">TOTAL</td>'+
																'<td class="text-end" colspan="4">0.00</td></tr>');
					$('#forinsalaryremaining').html('*');
					$('#showlistofmasterfileforinternaldeduction tbody').empty();
					$('#showlistofmasterfileforinternaldeduction tbody').append('<tr class="table-dark"><td class="">TOTAL</td>'+
																'<td class="text-end" colspan="4">0.00</td></tr>');
					$('#foroutsalaryremaining').html('*');
					$('#showlistofmasterfileforoutdeduction tbody').empty();
					$('#showlistofmasterfileforoutdeduction tbody').append('<tr class="table-dark"><td class="">TOTAL</td>'+
																'<td class="text-end" colspan="4">0.00</td></tr>');
					$('#dtrsummary').html("DTR Summary :");
					$('#dtremployeeservice').html("Hired");

					$('#grosstotal').html('Basic : 0.00');
					$('#salarypermonth').html('Contribution : 0.00');
					$('#loansalaryremaining').html('Partial : 0.00');
					$('#forinsalaryremaining').html('Partial : 0.00');
					$('#foroutsalaryremaining').html('Partial : 0.00');
					$('#totalnetpay').html('Net Pay : 0.00');
					showlistofmasterfileemployeewithdepartmentpayroll();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate not allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Published, Remark: Alteration');
					$('#dataloading').modal('show');
					$('#dtrEmpID').html("0");
					$('#dtrAppID').html("0");
					$('#prs_id').html("0");
					$('#dtremployeeName').html('<i class="ri-user-3-fill align-middle me-1 text-primary"></i> EMPLOYEE NAME');
					$('#grosstotal').html('*');
					$('#showlistofmasterfiledtrsummary tbody').empty();
					$('#showlistofmasterfiledtrsummary tbody').append('<tr class="table-success"><td class="">GROSS PAY</td>'+
																'<td class="text-end" colspan="4">0.00</td></tr>');
					$('#salarypermonth').html('*');
					$('#showlistofmasterfilegoverment tbody').empty();
					$('#showlistofmasterfilegoverment tbody').append('<tr class="table-danger"><td class="">TOTAL</td>'+
																'<td class="text-end" colspan="4">0.00</td></tr>');
					$('#addbackpartialremaining').html('*');
					$('#showlistofpayrolladdback tbody').empty();
					$('#showlistofpayrolladdback tbody').append('<tr class="table-dark"><td class="">TOTAL</td>'+
																'<td class="text-end">0.00</td></tr>');
					$('#loansalaryremaining').html('*');
					$('#showlistofmasterfileloanassistance tbody').empty();
					$('#showlistofmasterfileloanassistance tbody').append('<tr class="table-dark"><td class="">TOTAL</td>'+
																'<td class="text-end" colspan="4">0.00</td></tr>');
					$('#forinsalaryremaining').html('*');
					$('#showlistofmasterfileforinternaldeduction tbody').empty();
					$('#showlistofmasterfileforinternaldeduction tbody').append('<tr class="table-dark"><td class="">TOTAL</td>'+
																'<td class="text-end" colspan="4">0.00</td></tr>');
					$('#foroutsalaryremaining').html('*');
					$('#showlistofmasterfileforoutdeduction tbody').empty();
					$('#showlistofmasterfileforoutdeduction tbody').append('<tr class="table-dark"><td class="">TOTAL</td>'+
																'<td class="text-end" colspan="4">0.00</td></tr>');
					$('#dtrsummary').html("DTR Summary :");
					$('#dtremployeeservice').html("Hired");

					$('#grosstotal').html('Basic : 0.00');
					$('#salarypermonth').html('Contribution : 0.00');
					$('#loansalaryremaining').html('Partial : 0.00');
					$('#forinsalaryremaining').html('Partial : 0.00');
					$('#foroutsalaryremaining').html('Partial : 0.00');
					$('#totalnetpay').html('Net Pay : 0.00');
					showlistofmasterfileemployeewithdepartmentpayroll();

	        	}
					
	        }
	    });
		
	});







































































	$('#showlistofmasterfiledtrsummary').on('click','a',function(){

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
		
		if(attlogKey === "lattlog"){

			var attlogEmployeeName = $('#dtremployeeName').html();
			$('#attlogcount').html(activecount);
			$('#attlogEmployeeName').html(attlogEmployeeName);
			$('#attlogDate').html(attlogDate);
			showlistofmasterfilegoverment();
			$('#modalistofmasterfileattlog').modal('show');

		}else if(attlogKey === "trackingedit"){

			// var attlogEmployeeName = $('#dtremployeeName').html();
			// $('#attlogcount').html(activecount);
			// $('#attlogEmployeeName').html(attlogEmployeeName);
			// $('#attlogDate').html(attlogDate);
			// showlistofmasterfilegoverment();
			// $('#modalistofmasterfileattlog').modal('show');

		}else if(attlogKey === "noinout"){

			var noinoutEmployeeName = $('#dtremployeeName').html();
			$('#noinoutEmployeeName').html(noinoutEmployeeName);
			$('#tnio_id').html("0");
			$('#mtnio_category').html("new");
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
			$('#mtnio_category').html("alteration");
			$('#selectlistofmasterfilenoinout').val(noinouttype);
			$('#one_periodTime').val(attlogTime);
			$('#tnoinoutDate').val(attlogDate);
			$('#noinoutDate').html(attlogDate);
			showlistofmasterfileattlognoinout();
			$('#modalnologinandout').modal('show');

		}else if(attlogKey === "noinoutdelete"){

			$('#modalnologinandoutdeletionTitle').html(noinouttype.toLowerCase()+" last<br/>"+attlogDate+", "+attlogTime+"<br/>is ready for Deletion");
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
		        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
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
			

		}else{

			alert(attlogKey);

		}
		
	  
	});















































	

	$('#modalistofmasterfileattlogClose').on('click',function(){

		var attlogcount 			= $('#attlogcount').html();
		var attlogcountgenerated 	= $('#attlogcountgenerated').html();
		$('#showlistofmasterfilegoverment tbody').empty();
		if(attlogcount != attlogcountgenerated){
			showlistofmasterfiledtrsummary();
		}
		
	});

	$('#showlistofmasterfilegoverment').on('click','a',function(){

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
			        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
			        data:{ 	master_key:"updateattlog", attstatus:attstatus, attlogID:attlogID, attdate:attdate, EmpID:EmpID },
			        success: function(data) {
			        	alert(data);
						showlistofmasterfilegoverment();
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
	        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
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

	    if(tnio_periodTime === "" || tnio_periodTime == null || tnio_periodTime === "00:00" 
	    	|| penaltycategory == null || penaltycategory == 0){
	    	alert("response: empty field are not allowed!");
	    }else{

			var msgbox 	= confirm('Are you certain you want to impose a '+mtnio_penalty+' penalty for '+tnio_remark+'?');
	        if(msgbox === true){
	        	$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
			        data:{ 	master_key:"modalnologinandoutconfirm", tnio_id:tnio_id, EmpID:EmpID, mtnio_id:mtnio_id, mtnio_penalty:mtnio_penalty, 
			        		tnio_periodTime:tnio_periodTime, tnio_remark:tnio_remark, noinoutDate:noinoutDate, mtnio_category:mtnio_category},
			        success: function(data) {
			        	// alert(data);
			        	// console.log(data);
			        	if(data === "success"){
			        		alert('response: '+tnio_remark.toLowerCase()+' with the penalty of '+mtnio_penalty+' is successfully posted!');
			        		showlistofmasterfiledtrsummary();
			        		$('#modalnologinandout').modal('hide');
			        		ErrorTimer = 1000;
			        	}else if(data === "duplicate"){
			        		alert('response: duplicate not allowed!');
							ErrorTimer = 0;
			        	}else if(data === "altered"){
			        		alert('response: '+tnio_remark.toLowerCase()+' with the penalty of '+mtnio_penalty+' is successfully altered!');
							showlistofmasterfiledtrsummary();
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
			url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
			data: 	{ master_key: "modalnologinandoutdeletionconfirm", tk_id:tk_id, tnio_id:tnio_id, tk_date:tk_date, tk_time:tk_time },
			success: function(data){
		        $('#modalnologinandoutdeletion').modal('hide');
		        showlistofmasterfiledtrsummary();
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
	        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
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
			        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
			        data:{ 	master_key:"btnupdateundertimeconfirm", tou_id:tou_id, tuo_breakDeduction:tuo_breakDeduction, 
			        		tuo_periodStartTime:tuo_periodStartTime, tuo_periodEndTime:tuo_periodEndTime, tuo_consume:tuo_consume,},
			        success: function(data) {
			        	// alert(data);
			        	// console.log(data);
			        	if(data === "success"){
			        		alert('response: successfully update deduction '+tuo_consume+' hrs');
			        		showlistofmasterfiledtrsummary();
			        		$('#modalundertimealteration').modal('hide');
			        		ErrorTimer = 1000;
			        	}else if(data === "duplicate"){
			        		alert('response: duplicate not allowed!');
							ErrorTimer = 0;
			        	}else if(data === "altered"){
			        		alert('response: successfully update deduction '+tuo_consume+' hrs');
							showlistofmasterfiledtrsummary();
							$('#modalundertimealteration').modal('hide');
							ErrorTimer = 1000;
			        	}

			        }
			    });

	        }

   		}
   		
   	});


   	$('#btnupdatelate').on('click', function(){
   		
   		var EmpID 			= $('#dtrEmpID').html();
   		var late_timestart 	= $('#two_startperiodTime').val();
   		var late_timesend 	= $('#two_endperiodTime').val();
   		var late_periodDate = $('#late_periodDate').val();
   		var late_minutes 	= $('#late_minutes').val();

   		var msgbox 	= confirm('Are you certain you want to add late penalty of '+late_minutes+' mins ?');
        if(msgbox === true){
        	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
		        data:{ 	master_key:"btnupdatelateconfirm", EmpID:EmpID, late_timestart:late_timestart, late_timesend:late_timesend, 
		        		late_periodDate:late_periodDate, late_minutes:late_minutes,},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	if(data === "success"){
		        		alert('response: successfully add late penalty of '+late_minutes+' min(s)');
		        		showlistofmasterfiledtrsummary();
		        		$('#modallatepenalty').modal('hide');
		        		ErrorTimer = 1000;
		        	}else if(data === "duplicate"){
		        		alert('response: duplicate not allowed!');
						ErrorTimer = 0;
		        	}else if(data === "altered"){
		        		alert('response: successfully update late penalty of '+late_minutes+' min(s)');
						showlistofmasterfiledtrsummary();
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
			url: 	'../assets/hris.php/core_payroll_employeeDTR.php',
			data: 	{ master_key: "modalremovelateconfirmation", late_id:late_id },
			success: function(data){
		        $('#modalremovelate').modal('hide');
		        showlistofmasterfiledtrsummary();
			}
		});

   	});


	

});