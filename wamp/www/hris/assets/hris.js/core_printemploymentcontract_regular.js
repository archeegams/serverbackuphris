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
	    }
	    if(ErrorTimer == 3){
	    	window.print();
	    }
   	}

   	$('#dataloading').modal('show');

   	// EmployeePeriodCover();
   	getEmploymentContract();

	function getEmploymentContract(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printemploymentcontract_regular.php',
	        data:{ 	master_key:"getEmploymentContract" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var regcontract = data.split('*+*+*');
	        	$('#idHiredName').html(regcontract[0]);
	        	$('#overPrintName').html(regcontract[3]);
	        	$('#idHiredAddress').html(regcontract[1]);
	        	$('#idHiredCity').html(regcontract[2]);
	        	$('#empLastName').html(regcontract[3]);
	        	$('#empPosition').html(regcontract[4]);
	        	$('#periodStart').html(regcontract[5]);
	        	$('#periodEnd').html(regcontract[6]);
	        	$('#empr_period').html(regcontract[7]);
	        	$('#empr_basic').html(regcontract[8]);
	        	$('#headerLink').html('<img src="'+regcontract[9]+'" class="card-logo" alt="logo light" width="100%">');
	        	$('#periodDateStarted').html(regcontract[10]);
	        	$('#empmakerName').html(regcontract[11]);
	        	$('#comp_name').html(regcontract[12]);
	        	$('#comp_nametwo').html(regcontract[12]);
	        	
				ErrorTimer = 0;
	        	// $('#dataloading').modal('hide');
	        }
	    });

	}

});