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
	// showtimekeepingperiodcoverHistoryclosed();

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
		showtimekeepingperiodcoverHistoryclosed();


	});

	function showtimekeepingperiodcoverHistoryclosed(){

		var pcperiodYear = $('#pcperiodYear').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showtimekeepingperiodcoverHistoryclosed", pcperiodYear:pcperiodYear},
	        success: function(data) {
	        	// alert(data)
	        	// console.log(data);
	        	$('#showtimekeepingperiodcoverHistoryclosed').empty();
                $('#showtimekeepingperiodcoverHistoryclosed').append(data);
                showlistofmasterfileemployeewithdepartmenthistory();
	        }
	    });

	}

	$('#showtimekeepingperiodcoverHistoryclosed').change(function(){

		showlistofmasterfileemployeewithdepartmenthistory();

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
                showtimekeepingperiodcoverHistoryclosed();
                showlistofmasterfileemployeewithdepartmenthistory();
	        }
	    });

	}

	$('#selectlistofmasterfiledepartment').change(function(){

		showlistofmasterfileemployeewithdepartmenthistory();

	});


	function showlistofmasterfileemployeewithdepartmenthistory(){
		
		var arrperiodcover 	= $('#showtimekeepingperiodcoverHistoryclosed').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split("*+*+*");
		var resperiondstart = resperiodcover[0];
		var resperiondend 	= resperiodcover[1];
		var comp_id 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var branch_id 		= $('#selectlistofmasterfilebranch').children(":selected").attr("id");
		var branch_name 	= $('#selectlistofmasterfilebranch').val();
		var dep_ID 			= $('#selectlistofmasterfiledepartment').children(":selected").attr("id");
	
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showlistofmasterfileemployeewithdepartmenthistory", comp_id:comp_id, branch_id:branch_id, dep_ID:dep_ID, 
	        		resperiondstart:resperiondstart, resperiondend:resperiondend, branch_name:branch_name },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showlistofmasterfileemployeewithdepartmenthistory').empty();
                $('#showlistofmasterfileemployeewithdepartmenthistory').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}

	$('#showlistofmasterfileemployeewithdepartmenthistory').on('click','a',function(){

	    var temployeeinfo  	= $(this).attr('id');
	    var employeeinfo 	= temployeeinfo.split("*+*+*");
	    var employeeKey 	= employeeinfo[0];
	    var EmployeeID 		= employeeinfo[1];
	    var EmployeeAppID 	= employeeinfo[2];
	    var EmployeeName 	= employeeinfo[3];
	    var payrollStart 	= employeeinfo[4];
	    var payrollEnd 		= employeeinfo[5];
	    var payrollDate 	= employeeinfo[6];
	    var companyID 		= employeeinfo[7];
	    var branchID 		= employeeinfo[8];
	    var payrollmmecID 	= employeeinfo[9];

	    if(employeeKey === "dtrhistory"){

	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_employeeDTRHistory.php',
		        data:{ 	master_key:"periodcoverhistoryDetails", EmployeeID:EmployeeID, EmployeeAppID:EmployeeAppID, EmployeeName:EmployeeName, 
		        		payrollStart:payrollStart, payrollEnd:payrollEnd, payrollDate:payrollDate, companyID:companyID, payrollmmecID:payrollmmecID },
		        success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printdailytimerecordattendance.php", "_blank");
						
				}

			});

	    }else if(employeeKey === "payslip"){

	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_employeeDTRHistory.php',
		        data:{ 	master_key:"periodcoverpayslipDetails", EmployeeID:EmployeeID, EmployeeAppID:EmployeeAppID, EmployeeName:EmployeeName, 
		        		payrollStart:payrollStart, payrollEnd:payrollEnd, payrollDate:payrollDate, companyID:companyID, payrollmmecID:payrollmmecID },
		        success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printpayrollpayslip.php", "_blank");
						
				}

			});

	    }
		    
	  
	});
	

});