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
	    	$('#idConfirmationRemove').modal('hide');
	    }
   	}

   	listofmasterfilemployee();

	function listofmasterfilemployee(){
		
		var idSearchEmployee = $('#idSearchEmployee').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_artransaction.php',
	        data:{ 	master_key:"listofmasterfilemployee", searchemployee:idSearchEmployee},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
                if(data == 0){
					$('#listofmasterfilemployee').empty();
					// x.style.display = "none";
					$('#EmpID').html('0');
				}else{
					// x.style.display = "block";
					$('#listofmasterfilemployee').empty();
                	$('#listofmasterfilemployee').append(data);
                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
				}

	        }
	    });

	}

	$('#idSearchEmployee').on('input', function() {

		listofmasterfilemployee();

	});

	$('#listofmasterfilemployee').on('click','a',function(){

	    var idEmployeeInfo 	= $(this).attr('id');
	    var idEmployee 		= idEmployeeInfo.split("*+*+*");
	    var idKey 			= idEmployee[0];
	    var idEmpID 		= idEmployee[1];
	    var idEmpName 		= idEmployee[2];
	    var idEmpWorkStatus = idEmployee[3];
	    var imagesource 	= idEmployee[4];
	    var idEmpPosition	= idEmployee[5];
	    var idEmpStatus		= idEmployee[6];
	    var idEmpCompanyID	= idEmployee[7];
	    var EmpAppID		= idEmployee[8];
	    var mes_particular	= idEmployee[9];
	    var compName		= idEmployee[10];
	    var compID			= idEmployee[12];
	    var branchID		= idEmployee[13];

	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID);
	    $('#EmpAppID').html(EmpAppID);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-'+idEmpStatus+' ms-1"></i></h5>');

	    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+mes_particular);
	    $('#idEmpCompanyID').html(idEmpCompanyID);
	    $('#idEmploymentWorkStatusParticular').html(idEmpWorkStatus);
	    $('#egovn_posName').html(idEmpPosition);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#idSearchEmployee').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#compName').html(compName);
	    $('#compID').html(compID);
	    $('#branchID').html(branchID);
	    $('#idSearchEmployee').val('');
	    listofmasterfilemployee();
	    listofmasterfiledeductions();

	    $('#listofmasterfileacknowledgereceipt').empty();
    	// $('#listofmasterfileacknowledgereceipt').append(data[0]);
    	$('#amountTotalBalance').html("Balance : 0.00");
    	$('#tamountTotalBalance').html("0");

	    $('#deductID').html('0');
	    $('#deductDescript').html('Acknowledge Receipt Description');
	    $('#deductAmount').html("0.00");
	    $('#amountTotalBalance').html("Balance : 0.00");

	  	// empd_mdepID();

	});

	function listofmasterfiledeductions(){
		
		var listofsearchdeductions 	= $('#listofsearchdeductions').val();
		var idEmpID 				= $('#idEmpID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_artransaction.php',
	        data:{ 	master_key:"listofmasterfiledeductions", listofsearchdeductions:listofsearchdeductions, idEmpID:idEmpID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
                $('#listofmasterfiledeductions').empty();
            	$('#listofmasterfiledeductions').append(data);
            	$('[data-bs-toggle="tooltip"]').tooltip("hide");

	        }
	    });

	}

	$('#listofsearchdeductions').on('input', function() {

		listofmasterfiledeductions();

	});


	$('#listofmasterfiledeductions').on('click','a',function(){

	    var arrdeductions 	= $(this).attr('id').split("*+*+*");
	    var deductKey 		= arrdeductions[0];
	    var deductID 		= arrdeductions[1];
	    var deductAmount 	= arrdeductions[2];
	    var deductQuencina 	= arrdeductions[3];
	    var deductBalance 	= arrdeductions[4];
	    var deductDescript	= arrdeductions[5];
	    var tdeductAmount	= arrdeductions[6];
	    var pout_dfoID		= arrdeductions[7];

	    $('#deductID').html(deductID);
	    $('#deductDescript').html('PARTICULAR : '+deductDescript);
	    $('#deductAmount').html(deductAmount);
	    $('#tdeductAmount').html(tdeductAmount);
	    $('#pout_todeduct').html(deductQuencina);
	    $('#pout_dfoID').html(deductID);
	    listofmasterfileacknowledgereceipt();
	    // listofmasterfiledeductions();

	});


	function listofmasterfileacknowledgereceipt(){
		
		var deductID 		= $('#deductID').html();
		var tdeductAmount 	= $('#tdeductAmount').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_artransaction.php',
	        data:{ 	master_key:"listofmasterfileacknowledgereceipt", deductID:deductID, tdeductAmount:tdeductAmount },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('*#*#*');
                $('#listofmasterfileacknowledgereceipt').empty();
            	$('#listofmasterfileacknowledgereceipt').append(data[0]);
            	$('#amountTotalBalance').html("Balance : "+data[1]);
            	$('#tamountTotalBalance').html(data[2]);
            	$('[data-bs-toggle="tooltip"]').tooltip("hide");

	        }
	    });

	}

	$('#btnNewAR').on('click',function(){

		var EmpID 		= $('#idEmpID').html();
		var deductID 	= $('#deductID').html();
		var dParticular = $('#deductDescript').html();
		var pBalance 	= $('#tamountTotalBalance').html();

		if(EmpID == 0 || deductID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : please select employee and transactions!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else if(pBalance == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : Sorry, transaction '+dParticular+' is already Paid!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#pout_id').html('0');
			$('#pout_balance').val(pBalance);
			$('#pout_category').val('manual');
			$('#pout_deducted').val('');
			$('#prem_balance').val('');
			$('#pout_arnumber').val('');
			$('#modalacknowlegmentreceiptTitle').html(dParticular);
			$('#modalacknowlegmentreceipt').modal('show');
			
		}

	});


	$('#pout_deducted').on('input', function() {

		gettotalremaingbalance();

	});

	function gettotalremaingbalance(){
		
		var pout_balance 	= $('#pout_balance').val();
		var pout_deducted 	= $('#pout_deducted').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_artransaction.php',
	        data:{ 	master_key:"gettotalremaingbalance", pout_balance:pout_balance, pout_deducted:pout_deducted, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
            	$('#prem_balance').val(data);

	        }
	    });

	}

	$('#prem_balance').on('input', function() {

		gettotaldedcutions();

	});

	function gettotaldedcutions(){
		
		var pout_balance 	= $('#pout_balance').val();
		var prem_balance 	= $('#prem_balance').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_artransaction.php',
	        data:{ 	master_key:"gettotaldedcutions", pout_balance:pout_balance, prem_balance:prem_balance, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
            	$('#pout_deducted').val(data);

	        }
	    });

	}


	$('#modalacknowlegmentreceiptSave').on('click',function(){

		var pout_id 		= $('#pout_id').html();
		var deductDescript 	= $('#deductDescript').html();
		var pout_arnumber 	= $('#pout_arnumber').val();
		var pout_balance 	= $('#pout_balance').val();
		var pout_deducted 	= $('#pout_deducted').val();
		var prem_balance 	= $('#prem_balance').val();
		var pout_category 	= $('#pout_category').val();

		if(pout_deducted === "" || pout_deducted == null || prem_balance === "" || prem_balance == null){

			$('#modalerrorhandlermessage').html('Data-Relation : please complete the requirements!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else if(pout_deducted == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : 0 amount deduction is not allowed!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		// }else if(pout_deducted < 0 || prem_balance < 0){

		// 	$('#modalerrorhandlermessage').html('Data-Relation : negative amount is not allowed!');
		// 	$('#modalerrorhandler').modal('show');
		// 	ErrorTimer = 0;

		}else{

			$('#modalacknowlegmentreceiptConfirmationTitle').html(deductDescript+'<br/><br/>Virtual Balance : '+pout_balance+'<br/>Deduction of : '
															+pout_deducted+', '+'<br/>Remaining Balance : '+prem_balance);
			$('#modalacknowlegmentreceiptConfirmation').modal('show');

		}

	});


	$('#modalacknowlegmentreceiptConfirmationEvent').on('click',function(){

		var pout_id 		= $('#pout_id').html();
		var EmpID 			= $('#idEmpID').html();
		var tdeductAmount 	= $('#tdeductAmount').html(); 
		var pout_todeduct 	= $('#pout_todeduct').html();
		var deductDescript 	= $('#deductDescript').html();
		var pout_arnumber 	= $('#pout_arnumber').val();
		var pout_balance 	= $('#pout_balance').val();
		var pout_deducted 	= $('#pout_deducted').val();
		var prem_balance 	= $('#prem_balance').val();
		var pout_category 	= $('#pout_category').val();
		var pout_dfoID 		= $('#pout_dfoID').html();
		var pout_compID 	= $('#compID').html();
		var pout_branchID 	= $('#branchID').html();
		
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_artransaction.php',
	        data:{ 	master_key:"modalacknowlegmentreceiptConfirmationEvent", pout_id:pout_id, deductDescript:deductDescript, EmpID:EmpID, 
	        		pout_arnumber:pout_arnumber, pout_deducted:pout_deducted, prem_balance:prem_balance, pout_category:pout_category, 
	        		pout_todeduct:pout_todeduct, pout_dfoID:pout_dfoID, tdeductAmount:tdeductAmount, pout_compID:pout_compID, 
	        		pout_branchID:pout_branchID},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalacknowlegmentreceiptConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#modalacknowlegmentreceipt').modal('hide');
					ErrorTimer = 0;
					listofmasterfileacknowledgereceipt();
					listofmasterfiledeductions();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modalacknowlegmentreceipt').modal('hide');
					ErrorTimer = 0;
					listofmasterfileacknowledgereceipt();
					listofmasterfiledeductions();

	        	}

	        }
	    });

	});


	$('#listofmasterfileacknowledgereceipt').on('click','a',function(){

	    var arrarReceipt 	= $(this).attr('id').split("*+*+*");
	    var pout_Key 		= arrarReceipt[0];
	    var pout_id 		= arrarReceipt[1];
	    var pout_arnumber	= arrarReceipt[2];
	    var pout_deducted 	= arrarReceipt[3];
	    var pout_balance	= arrarReceipt[4];
	    var pout_category	= arrarReceipt[5];
	    var virtualBalance	= arrarReceipt[6];

	    var deductDescript 	= $('#deductDescript').html();

	    if(pout_Key === "remove"){

	    	$('#modalacknowlegmentreceiptConfirmationRemoveID').html(egovn_id);
		    $('#modalacknowlegmentreceiptConfirmationRemoveTitle').html('ATM #: '+egovn_particular+',<br/>Force Deletion is Ready');
		    $('#modalacknowlegmentreceiptConfirmationRemove').modal('show');

	    }else if(pout_Key === "edit"){

	    	$('#pout_id').html(pout_id);
	    	$('#pout_arnumber').val(pout_arnumber);
	    	$('#pout_balance').val(virtualBalance);
	    	$('#pout_deducted').val(pout_deducted);
	    	$('#pout_category').val(pout_category);
	    	$('#prem_balance').val(pout_balance);
	    	$('#modalacknowlegmentreceiptTitle').html(deductDescript);
	    	$('#modalacknowlegmentreceipt').modal('show');

	    }else if(pout_Key === "print"){

	    	var mes_particular = $('#idEmploymentStatusParticular').html();
	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_employee_artransaction.php',
		        data:{ 	master_key:"listofemploymentGovtNumberprint", egovn_id:egovn_id, mcc_status:mcc_status, mes_particular:mes_particular, 
		        		egovn_serial:egovn_serial },
		        success: function(data){
					// alert(data);
					// console.log(data);
					if(mcc_status === "active"){
						if(egovn_mgovID == 4){
							window.open( "../reports/printlistofemploymentGovtNumber.php", "_blank");
						}else if(egovn_mgovID == 5){
							window.open( "../reports/printlistofemploymentGovtNumberSalary.php", "_blank");
						}else if(egovn_mgovID == 3){
							window.open( "../reports/printlistofemploymentGovtNumberMotorcycle.php", "_blank");
						}else{
							window.open( "../reports/printlistofemploymentGovtNumber.php", "_blank");
						}
						
					}else{
						window.open( "../reports/printlistofemploymentGovtNumberInactive.php", "_blank");
					}
						
				}

			});
		    	
	    }

	});
	

});