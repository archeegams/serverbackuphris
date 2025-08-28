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
	// showtimekeepingperiodcoverHistoryopen();

	function showlistofmasterfileyearhistoryclosed(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_employeeDTRCurrentAlteration.php',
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
		showtimekeepingperiodcoverHistoryopen();


	});

	function showtimekeepingperiodcoverHistoryopen(){

		var pcperiodYear = $('#pcperiodYear').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showtimekeepingperiodcoverHistoryopen", pcperiodYear:pcperiodYear},
	        success: function(data) {
	        	// alert(data)
	        	// console.log(data);
	        	$('#showtimekeepingperiodcoverHistoryopen').empty();
                $('#showtimekeepingperiodcoverHistoryopen').append(data);
                showlistofmasterfileemployeewithdepartmenthistory();
	        }
	    });

	}

	$('#showtimekeepingperiodcoverHistoryopen').change(function(){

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
                showtimekeepingperiodcoverHistoryopen();
                showlistofmasterfileemployeewithdepartmenthistory();
	        }
	    });

	}

	$('#selectlistofmasterfiledepartment').change(function(){

		showlistofmasterfileemployeewithdepartmenthistory();

	});


	function showlistofmasterfileemployeewithdepartmenthistory(){
		
		var arrperiodcover 	= $('#showtimekeepingperiodcoverHistoryopen').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split("*+*+*");
		var resperiondstart = resperiodcover[0];
		var resperiondend 	= resperiodcover[1];
		var comp_id 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var branch_id 		= $('#selectlistofmasterfilebranch').children(":selected").attr("id");
		var branch_name 	= $('#selectlistofmasterfilebranch').val();
		var dep_ID 			= $('#selectlistofmasterfiledepartment').children(":selected").attr("id");
	
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_employeeDTRCurrentAlteration.php',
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
	    var dpayrollStart 	= employeeinfo[7];
	    var dpayrollEnd 	= employeeinfo[8];

	    if(employeeKey === "dtrsummary"){

	    	$('#modalopenemployeedtrsummaryEmpID').html(EmployeeID);
	    	$('#modalopenemployeedtrsummaryStart').html(payrollStart);
	    	$('#modalopenemployeedtrsummaryEnd').html(payrollEnd);
	    	$('#modalopenemployeedtrsummaryTitle').html(EmployeeName+",<br/>Unpublishing a Daily Time Record<br/>Period Cover : "+
	    											dpayrollStart+' - '+dpayrollEnd);
			$('#modalopenemployeedtrsummary').modal('show');

	    }else if(employeeKey === "dtrreading"){

	    	$('#modalerrorhandlermessage').html('Data-Relation : Apologies, DTR is not accessible. Ongoing DTR Reading');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

	    }
		    
	});

	$('#modalopenemployeedtrsummaryconfirmation').on('click', function(){

   		var EmpID 	= $('#modalopenemployeedtrsummaryEmpID').html();
   		var pyStart = $('#modalopenemployeedtrsummaryStart').html();
   		var pyEnd 	= $('#modalopenemployeedtrsummaryEnd').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_employeeDTRCurrentAlteration.php',
			data: 	{ master_key: "modalopenemployeedtrsummaryconfirmation", EmpID:EmpID, pyStart:pyStart, pyEnd:pyEnd, },
			success: function(data){
		        $('#modalopenemployeedtrsummary').modal('hide');
		        $('#dataloadingTitle').html("Successfully Unpublished");
		        $('#dataloading').modal('show');
		        showlistofmasterfileemployeewithdepartmenthistory();
			}
		});

   	});

});