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

   	// selectlistofmasterfilebankcashfirstresult();
   	showlistofmasterfileyearhistoryclosed();
	selectlistofmasterfilecompanyonly();
	showtimekeepingperiodcoverHistoryclosedopen();
	selectlistofmasterfilecompanyonlyfirstresult();
	selectlistofmasterfilebankcash();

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

	// function selectlistofmasterfilebankcashfirstresult(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_masterfileQuery.php',
	//         data:{ 	master_key:"selectlistofmasterfilebankcashfirstresult", },
	//         success: function(data) {
	//         	$('#converteratmID').html(data);
	//         	selectlistofmasterfilebankcash();
	//         }
	//     });

	// }

	$('#selectlistofmasterfilebankcash').change(function(){

		var converteratmID = $('#selectlistofmasterfilebankcash').children(":selected").attr("id");
		$('#converteratmID').html(converteratmID);
		showlistofmasterfileemployeewithdepartmentbankcashconverter();

	});

	function selectlistofmasterfilebankcash(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilebankconverter"},
	        success: function(data) {
	        	// alert(data)
	        	// console.log(data);
	        	$('#selectlistofmasterfilebankcash').empty();
                $('#selectlistofmasterfilebankcash').append(data);
                showlistofmasterfileemployeewithdepartmentbankcashconverter();
	        }
	    });

	}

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
                // showlistofmasterfileemployeewithdepartmentbankcashconverter();
	        }
	    });

	}

	$('#showtimekeepingperiodcoverHistoryclosedopen').change(function(){

		showlistofmasterfileemployeewithdepartmentbankcashconverter();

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
		showlistofmasterfileemployeewithdepartmentbankcashconverter();
		// selectlistofmasterfilebranch();

	});

	// function selectlistofmasterfilebranch(){

	// 	var comp_id = $('#comp_id').html();
	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_masterfileQuery.php',
	//         data:{ 	master_key:"selectlistofmasterfilebranch", comp_id:comp_id },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#selectlistofmasterfilebranch').empty();
    //             $('#selectlistofmasterfilebranch').append(data);
	//         }
	//     });

	// }

	function selectlistofmasterfilecompanyonlyfirstresult(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilecompanyonlyfirstresult", },
	        success: function(data) {
	        	$('#comp_id').html(data);
	        	// selectlistofmasterfilebankcash();
	        }
	    });

	}

	// function selectlistofmasterfilebranchfirstresult(){

	// 	var comp_id = $('#comp_id').html();
	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_masterfileQuery.php',
	//         data:{ 	master_key:"selectlistofmasterfilebranchfirstresult", comp_id:comp_id },
	//         success: function(data) {
	//         	$('#branch_id').html(data);
	//         	selectlistofmasterfiledepartment();
	//         }
	//     });

	// }

	// $('#selectlistofmasterfilebranch').change(function(){

	// 	var branch_id = $('#selectlistofmasterfilebranch').children(":selected").attr("id");
	// 	$('#branch_id').html(branch_id);
	// 	selectlistofmasterfiledepartment();

	// });


	// function selectlistofmasterfiledepartment(){

	// 	var comp_id 	= $('#comp_id').html();
	// 	var branch_id 	= $('#branch_id').html();
	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_masterfileQuery.php',
	//         data:{ 	master_key:"selectlistofmasterfiledepartment", comp_id:comp_id, branch_id:branch_id },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#selectlistofmasterfiledepartment').empty();
    //             $('#selectlistofmasterfiledepartment').append(data);
    //             // showtimekeepingperiodcoverHistoryclosedopen();
    //             showlistofmasterfileemployeewithdepartmentbankcashconverter();
	//         }
	//     });

	// }

	// $('#selectlistofmasterfiledepartment').change(function(){

	// 	showlistofmasterfileemployeewithdepartmentbankcashconverter();

	// });

	function showlistofmasterfileemployeewithdepartmentbankcashconverter(){
		
		var arrperiodcover 	= $('#showtimekeepingperiodcoverHistoryclosedopen').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split('*+*+*');
		var resperiondstart = resperiodcover[0];
		var resperiondend 	= resperiodcover[1];
		var comp_id 		= $('#comp_id').html();
		var bankID 			= $('#converteratmID').html();
	
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_reports_bankcashconverter.php',
	        data:{ 	master_key:"showlistofmasterfileemployeewithdepartmentbankcashconverter", comp_id:comp_id, 
	        		resperiondstart:resperiondstart, resperiondend:resperiondend, bankID:bankID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('arrsplit');
	        	$('#showlistofmasterfileemployeewithdepartmentbankcashconverter').empty();
                $('#showlistofmasterfileemployeewithdepartmentbankcashconverter').append(data[0]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                $('#counterdisplay').html(data[1]);
                $('#counterdisplaycompany').html(data[2]);
                $('#totalConverterAmount').html(data[3]);
                ErrorTimer = 0;
	        }
	    });

	}

	$('#showlistofmasterfileemployeewithdepartmentbankcashconverter').on('click','a',function(){

		var payrollcompName = $('#selectlistofmasterfilecompanyonly').val();
		var pyconverterName = $('#selectlistofmasterfilebankcash').val();
	    var arrconverter  	= $(this).attr('id').split("*+*+*");
	    var converterKey 	= arrconverter[0];
	    var payrollStart 	= arrconverter[1];
	    var payrollEnd 		= arrconverter[2];
	    var payrollDate 	= arrconverter[3];
	    var payrollcompID 	= arrconverter[4];
	    var payrollbranchID = arrconverter[5];
	    var payrollconverID = arrconverter[6];
	    var payrollnetpay 	= arrconverter[7];
	    var payrollbranchNM = arrconverter[8];

	    if(converterKey === "branchconverter"){

	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_bankcashconverter.php',
		        data:{ 	master_key:"branchconverter", payrollStart:payrollStart, payrollEnd:payrollEnd, payrollDate:payrollDate, 
		        		payrollcompID:payrollcompID, payrollbranchID:payrollbranchID, payrollnetpay:payrollnetpay, 
		        		payrollcompName:payrollcompName, payrollbranchNM:payrollbranchNM, pyconverterName:pyconverterName, 
		        		payrollconverID:payrollconverID },
		        success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printpayrollconverter.php", "_blank");
						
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
		        url: 	'../assets/hris.php/core_reports_bankcashconverter.php',
		        data:{ 	master_key:"showlistofmasterfilepayslipsummary", comp_id:comp_id, branch_id:branch_id, dep_ID:dep_ID, 
		        		resperiondstart:resperiondstart, resperiondend:resperiondend, branch_name:branch_name, comp_Name:comp_Name, 
		        		dep_Name:dep_Name, },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                window.open( "../reports/printpayrollpayslipbranch.php", "_blank");
		        }
		    });

   		}
			

   	});

   	$('#btnPrintableallemployee').on('click', function(){


   		var arrperiodcover 	= $('#showtimekeepingperiodcoverHistoryclosedopen').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split("*+*+*");
		var resperiondstart = resperiodcover[0];
		var resperiondend 	= resperiodcover[1];
		var compID 			= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var compName 		= $('#selectlistofmasterfilecompanyonly').val();
		var converterID 	= $('#selectlistofmasterfilebankcash').children(":selected").attr("id");
		var converterName 	= $('#selectlistofmasterfilebankcash').val();
	
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_reports_bankcashconverter.php',
	        data:{ 	master_key:"allemployeeconverter", resperiondstart:resperiondstart, resperiondend:resperiondend, compID:compID, 
	        		compName:compName, converterID:converterID, converterName:converterName, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
                window.open( "../reports/printpayrollconverterallemployee.php", "_blank");
	        }
	    });

   	});

   	$('#btnPrintablepercompany').on('click', function(){


   		var arrperiodcover 	= $('#showtimekeepingperiodcoverHistoryclosedopen').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split("*+*+*");
		var resperiondstart = resperiodcover[0];
		var resperiondend 	= resperiodcover[1];
		var compID 			= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var compName 		= $('#selectlistofmasterfilecompanyonly').val();
		var converterID 	= $('#selectlistofmasterfilebankcash').children(":selected").attr("id");
		var converterName 	= $('#selectlistofmasterfilebankcash').val();
	
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_reports_bankcashconverter.php',
	        data:{ 	master_key:"percompanyconverter", resperiondstart:resperiondstart, resperiondend:resperiondend, compID:compID, 
	        		compName:compName, converterID:converterID, converterName:converterName, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
                window.open( "../reports/printpayrollconvertercompany.php", "_blank");
	        }
	    });

   	});


});