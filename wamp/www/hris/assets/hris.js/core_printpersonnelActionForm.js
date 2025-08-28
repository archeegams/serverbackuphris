$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#dataloading').modal('hide');
	    	// $('#idConfirmationRemove').modal('hide');
	    }else if(ErrorTimer == 3){
	    	window.print();
	    }
   	}

   	$('#dataloading').modal('show');

   	// EmployeePeriodCover();
   	printableHeader();
   	getPAFinformation();

   	function printableHeader(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printableHeader.php',
	        data:{ 	master_key:"printableHeader" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#printableHeader').html('<img src="'+data+'" class="card-logo" alt="logo light" width="100%">');
	        }
	    });

	}

	function getPAFinformation(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printpersonnelActionForm.php',
	        data:{ 	master_key:"getPAFinformation" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var isPAFinfo = data.split('*+*+*');
	        	$('#empName').html(isPAFinfo[0]);
	        	$('#empNameSignature').html(isPAFinfo[0]);
	        	$('#empHiredDate').html(isPAFinfo[1]);
	        	$('#namePosition').html(isPAFinfo[2]);
	        	$('#reAssignDate').html(isPAFinfo[3]);
	        	$('#nameDepartment').html(isPAFinfo[4]);
	        	$('#nameBranch').html(isPAFinfo[5]);
	        	$('#nameWorkStatus').html(isPAFinfo[6]);
	        	$('#namewsPeriodDate').html(isPAFinfo[7]);
	        	$('#empApprovalName').html(isPAFinfo[8]);
	        	$('#empApprovalSignature').html(isPAFinfo[8]);
	        	$('#empApprovalPosition').html(isPAFinfo[9]);
	        	$('#empApprovalDept').html(isPAFinfo[10]);
	        	$('#empSignatoryName').html(isPAFinfo[11]);
	        	$('#empSignatoryPosition').html(isPAFinfo[12]);
	        	$('#empRatePrevious').html(isPAFinfo[13]);
	        	$('#empRatePresent').html(isPAFinfo[14]);
	        	$('#empRatePresentEffective').html(isPAFinfo[14]);
	        	$('#empRateCategory').html(isPAFinfo[15]);
	        	$('#empRatePreviousSalary').html(isPAFinfo[16]);
	        	$('#empRatePresentSalary').html(isPAFinfo[17]);
	        	$('#empRatePresentCola').html(isPAFinfo[18]);
	        	$('#listofAllowancesUpdated tbody').empty();
                $('#listofAllowancesUpdated tbody').append(isPAFinfo[19]);
                $('#listofAllowancesUpdatedLiquidation tbody').empty();
                $('#listofAllowancesUpdatedLiquidation tbody').append(isPAFinfo[20]);
	        	$('#totalIncomePackage').html(isPAFinfo[21]);
	        	$('#headerLink').html('<img src="'+isPAFinfo[22]+'" class="card-logo" alt="logo light" width="100%">');

	        	if(isPAFinfo[23] === isPAFinfo[11]){
	        		$('#empdiretManagerSignature').html('');
	        	}else{
	        		$('#empdiretManagerSignature').html(isPAFinfo[23]);
	        	}
				ErrorTimer = 0;
	        	// $('#dataloading').modal('hide');
	        }
	    });

	}

});