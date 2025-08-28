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

   	showlistofmasterfileyearhistoryclosed();
	selectlistofmasterfilecompanyonlyfirstresult();
	selectlistofmasterfilecompanyonly();
	showtimekeepingperiodcoverHistoryclosedopen();

	function showlistofmasterfileyearhistoryclosed(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showlistofmasterfileyearhistoryclosed", },
	        success: function(data) {
	        	$('#showlistofmasterfileyearhistoryclosed').empty();
                $('#showlistofmasterfileyearhistoryclosed').append(data);
	        }
	    });

	}

	$('#showlistofmasterfileyearhistoryclosed').change(function(){

		var pcperiodYear = $('#showlistofmasterfileyearhistoryclosed').val();
		$('#pcperiodYear').html(pcperiodYear);
		showtimekeepingperiodcoverHistoryclosedopen();

	});

	function showtimekeepingperiodcoverHistoryclosedopen(){

		var pcperiodYear = $('#pcperiodYear').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showtimekeepingperiodcoverHistoryclosedopen", pcperiodYear:pcperiodYear},
	        success: function(data) {
	        	// alert(data)
	        	// console.log(data);
	        	$('#showtimekeepingperiodcoverHistoryclosedopen').empty();
                $('#showtimekeepingperiodcoverHistoryclosedopen').append(data);
                // showlistofmasterfileemployeewithdepartmentpayslip();
	        }
	    });

	}

	$('#showtimekeepingperiodcoverHistoryclosedopen').change(function(){

		showlistofmasterfileemployeewithdepartmentpayslip();

	});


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
                // showtimekeepingperiodcoverHistoryclosedopen();
                showlistofmasterfileemployeewithdepartmentpayslip();
	        }
	    });

	}

	$('#selectlistofmasterfiledepartment').change(function(){

		showlistofmasterfileemployeewithdepartmentpayslip();

	});

	function showlistofmasterfileemployeewithdepartmentpayslip(){
		
		var arrperiodcover 	= $('#showtimekeepingperiodcoverHistoryclosedopen').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split('*+*+*');
		var resperiondstart = resperiodcover[0];
		var resperiondend 	= resperiodcover[1];
		var comp_id 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var branch_id 		= $('#selectlistofmasterfilebranch').children(":selected").attr("id");
		var branch_name 	= $('#selectlistofmasterfilebranch').val();
		var dep_ID 			= $('#selectlistofmasterfiledepartment').children(":selected").attr("id");
	
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showlistofmasterfileemployeewithdepartmentpayslip", comp_id:comp_id, branch_id:branch_id, dep_ID:dep_ID, 
	        		resperiondstart:resperiondstart, resperiondend:resperiondend, branch_name:branch_name },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('arrsplit');
	        	$('#showlistofmasterfileemployeewithdepartmentpayslip').empty();
                $('#showlistofmasterfileemployeewithdepartmentpayslip').append(data[0]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                $('#counterdisplay').html(data[1]);
                $('#counterdisplaycompany').html(data[2]);
                ErrorTimer = 0;
	        }
	    });

	}

	$('#showlistofmasterfileemployeewithdepartmentpayslip').on('click','a',function(){

	    var temployeeinfo  	= $(this).attr('id');
	    var employeeinfo 	= temployeeinfo.split("*+*+*");
	    var employeeKey 	= employeeinfo[0];
	    var EmployeeID 		= employeeinfo[1];
	    var EmployeeAppID 	= employeeinfo[2];
	    var EmployeeName 	= employeeinfo[3];
	    var payrollStart 	= employeeinfo[4];
	    var payrollEnd 		= employeeinfo[5];
	    var payrollDate 	= employeeinfo[6];
	    var payrollcompID 	= employeeinfo[7];
	    var payrollbranchID = employeeinfo[8];
	    var payrollmmecID 	= employeeinfo[9];

	    if(employeeKey === "payslip"){

	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_payslipSummary.php',
		        data:{ 	master_key:"periodcoverpayslipDetails", EmployeeID:EmployeeID, EmployeeAppID:EmployeeAppID, EmployeeName:EmployeeName, 
		        		payrollStart:payrollStart, payrollEnd:payrollEnd, payrollDate:payrollDate, payrollcompID:payrollcompID, 
		        		payrollbranchID:payrollbranchID, payrollmmecID:payrollmmecID },
		        success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printpayrollpayslip.php", "_blank");
						
				}

			});

	    }
	  
	});

	$('#btnPrintable').on('click', function(){

   		var counter = $('#counterdisplay').html();

   		if(counter == 0){

   			$('#modalerrorhandlermessage').html("Data-Relation : sorry, there isn't a payslip available.");
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

   		}else{

   			var arrperiodcover 	= $('#showtimekeepingperiodcoverHistoryclosedopen').children(":selected").attr("id");
			var resperiodcover 	= arrperiodcover.split("*+*+*");
			var resperiondstart = resperiodcover[0];
			var resperiondend 	= resperiodcover[1];
			var comp_id 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
			var comp_Name 		= $('#selectlistofmasterfilecompanyonly').val();
			var branch_id 		= $('#selectlistofmasterfilebranch').children(":selected").attr("id");
			var branch_name 	= $('#selectlistofmasterfilebranch').val();
			var dep_ID 			= $('#selectlistofmasterfiledepartment').children(":selected").attr("id");
			var dep_Name 		= $('#selectlistofmasterfiledepartment').val();
		
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_payslipSummary.php',
		        data:{ 	master_key:"showlistofmasterfilepayslipsummary", comp_id:comp_id, branch_id:branch_id, dep_ID:dep_ID, 
		        		resperiondstart:resperiondstart, resperiondend:resperiondend, branch_name:branch_name, comp_Name:comp_Name, 
		        		dep_Name:dep_Name, },
		        success: function(data) {
		        	// alert(data);
		        	console.log(data);
		        	// var data = data.split('arrsplit');
		        	// $('#showlistofmasterfileemployeewithdepartmentpayslip').empty();
	                // $('#showlistofmasterfileemployeewithdepartmentpayslip').append(data[0]);
	                // $('[data-bs-toggle="tooltip"]').tooltip("hide");
	                // $('#counterdisplay').html(data[1]);
	                // ErrorTimer = 0;
	                window.open( "../reports/printpayrollpayslipbranch.php", "_blank");
		        }
		    });

   		}
			

   	});

   	$('#btnPrintableCompany').on('click', function(){

   		var counter = $('#counterdisplaycompany').html();

   		if(counter == 0){

   			$('#modalerrorhandlermessage').html("Data-Relation : sorry, there isn't a payslip available.");
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

   		}else{

   			var arrperiodcover 	= $('#showtimekeepingperiodcoverHistoryclosedopen').children(":selected").attr("id");
			var resperiodcover 	= arrperiodcover.split("*+*+*");
			var resperiondstart = resperiodcover[0];
			var resperiondend 	= resperiodcover[1];
			var comp_id 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
			var comp_Name 		= $('#selectlistofmasterfilecompanyonly').val();
			var branch_id 		= $('#selectlistofmasterfilebranch').children(":selected").attr("id");
			var branch_name 	= $('#selectlistofmasterfilebranch').val();
			var dep_ID 			= $('#selectlistofmasterfiledepartment').children(":selected").attr("id");
			var dep_Name 		= $('#selectlistofmasterfiledepartment').val();
		
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_payslipSummary.php',
		        data:{ 	master_key:"showlistofmasterfilepayslipsummaryCompany", comp_id:comp_id, branch_id:branch_id, dep_ID:dep_ID, 
		        		resperiondstart:resperiondstart, resperiondend:resperiondend, branch_name:branch_name, comp_Name:comp_Name, 
		        		dep_Name:dep_Name, },
		        success: function(data) {
		        	// alert(data);
		        	console.log(data);
		        	// var data = data.split('arrsplit');
		        	// $('#showlistofmasterfileemployeewithdepartmentpayslip').empty();
	                // $('#showlistofmasterfileemployeewithdepartmentpayslip').append(data[0]);
	                // $('[data-bs-toggle="tooltip"]').tooltip("hide");
	                // $('#counterdisplay').html(data[1]);
	                // ErrorTimer = 0;
	                window.open( "../reports/printpayrollpayslipcompany.php", "_blank");
		        }
		    });

   		}
			

   	});


   	$('#btnPrintableAcctg').on('click', function(){

   		var counter = $('#counterdisplay').html();

   		if(counter == 0){

   			$('#modalerrorhandlermessage').html("Data-Relation : sorry, there isn't a payslip available.");
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

   		}else{

   			var arrperiodcover 	= $('#showtimekeepingperiodcoverHistoryclosedopen').children(":selected").attr("id");
			var resperiodcover 	= arrperiodcover.split("*+*+*");
			var resperiondstart = resperiodcover[0];
			var resperiondend 	= resperiodcover[1];
			var comp_id 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
			var comp_Name 		= $('#selectlistofmasterfilecompanyonly').val();
			var branch_id 		= $('#selectlistofmasterfilebranch').children(":selected").attr("id");
			var branch_name 	= $('#selectlistofmasterfilebranch').val();
			var dep_ID 			= $('#selectlistofmasterfiledepartment').children(":selected").attr("id");
			var dep_Name 		= $('#selectlistofmasterfiledepartment').val();
		
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_payslipSummary.php',
		        data:{ 	master_key:"showlistofmasterfilepayslipsummary", comp_id:comp_id, branch_id:branch_id, dep_ID:dep_ID, 
		        		resperiondstart:resperiondstart, resperiondend:resperiondend, branch_name:branch_name, comp_Name:comp_Name, 
		        		dep_Name:dep_Name, },
		        success: function(data) {
		        	// alert(data);
		        	console.log(data);
		        	// var data = data.split('arrsplit');
		        	// $('#showlistofmasterfileemployeewithdepartmentpayslip').empty();
	                // $('#showlistofmasterfileemployeewithdepartmentpayslip').append(data[0]);
	                // $('[data-bs-toggle="tooltip"]').tooltip("hide");
	                // $('#counterdisplay').html(data[1]);
	                // ErrorTimer = 0;
	                window.open( "../reports/printpayrollpayslipbranchacctg.php", "_blank");
		        }
		    });

   		}
			

   	});

});