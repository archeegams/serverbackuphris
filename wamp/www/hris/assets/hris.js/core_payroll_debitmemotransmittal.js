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

   	showlistofmasterfiledebitmemo();
   	listofmasterfiledeductionoutacctg();
   	listofmasterfileTerms();

   	function listofmasterfiledeductionoutacctg(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfiledeductionoutacctg" },
	        success: function(data) {
	        	$('#dfo_mdfoID').empty();
                $('#dfo_mdfoID').append(data);
	        }
	    });

	}

   	function listofmasterfileTerms(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfileTerms" },
	        success: function(data) {
	        	$('#dfo_totalTerm').empty();
                $('#dfo_totalTerm').append(data);
	        }
	    });

	}

	$('#dfo_totalTerm').change(function(){
		getdfo_totalDeduct();
		getenddeductiondate();
	});

	function getdfo_totalDeduct(){
		var dfo_totalTerm 		= $('#dfo_totalTerm').val();
		var dfo_totalAmount 	= $('#dfo_totalAmount').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_benefits_governmentloan.php',
	        data:{ 	master_key:"gettotalquencina", dfo_totalTerm:dfo_totalTerm, dfo_totalAmount:dfo_totalAmount,},
	        success: function(data) {
                $('#dfo_totalDeduct').val(data)
	        }
	    });
	}

	$('#dfo_startedDate').change(function(){
		getenddeductiondate();
	});

	function getenddeductiondate() {
		var pdTempPeriod 	= new Date($('#dfo_startedDate').val());
        var getmonthPeriod  = pdTempPeriod.getMonth() + 1;
        var dfo_startedDate = pdTempPeriod.getFullYear()+'-'+getmonthPeriod+'-'+pdTempPeriod.getDate();
        var dfo_totalTerm 	= $('#dfo_totalTerm').val();

        $.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_benefits_governmentloan.php',
	        data:{ 	master_key:"dfo_startedDateplusyears", dfo_startedDate:dfo_startedDate, dfo_totalTerm:dfo_totalTerm },
	        success: function(data) {
	        	$('#dfo_endedDate').val(data);
	        }
	    });
	}

   	function showlistofmasterfiledebitmemo() {
   		
   		var searchdmnumber = $('#searchdmnumber').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_payroll_debitmemotransmittal.php',
			data: 	{ master_key: "showlistofmasterfiledebitmemo", searchdmnumber: searchdmnumber },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#showlistofmasterfiledebitmemo').empty();
				$('#showlistofmasterfiledebitmemo').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#searchdmnumber').on('input',function(){

		showlistofmasterfiledebitmemo();

	});


   	$('#showlistofmasterfiledebitmemo').on('click','a',function(){

   		var arrdebitmemo 	= $(this).attr('id').split('*+*+*');
   		var dbm_Key 		= arrdebitmemo[0];
   		var dbm_id 			= arrdebitmemo[1];
   		var dbm_memoNumber 	= arrdebitmemo[2];
   		var dbm_particular 	= arrdebitmemo[3];
   		var dbm_amount 		= arrdebitmemo[4];
   		var dbm_periodDate 	= arrdebitmemo[5];
   		var dbm_EmpID 		= arrdebitmemo[6];
   		var dbm_EmpName 	= arrdebitmemo[7];
   		var dfo_id 			= arrdebitmemo[8];
   		
   		if(dbm_Key === "transfer"){

   			$('#dfo_id').html(dfo_id);
   			$('#dfo_linkID').html(dbm_id);
   			$('#dfo_totalTerm').val('1');
			$('#modaldebitmemoTitle').html('Debit Memo #'+dbm_memoNumber);
			$('#dfo_particular').val('dm#'+dbm_memoNumber+', '+dbm_particular);
			$('#dfo_periodDate').val(dbm_periodDate);
			$('#dfo_totalAmount').val(dbm_amount);
			$('#dfo_EmpID').html(dbm_EmpID);
			$('#dfo_EmpName').html(dbm_EmpName);
			$('#modaldebitmemo').modal('show');
			getenddeductiondate();
			getdfo_totalDeduct();

   		}
	   		
   	});



   	$('#modaldebitmemoSave').on('click',function(){

		var dfo_EmpName 	= $('#dfo_EmpName').html();
		var dfo_id 			= $('#dfo_id').html();
		var dfo_EmpID 		= $('#dfo_EmpID').html();
		var dfo_linkID 		= $('#dfo_linkID').html();
		var dfo_mdfoID 		= $('#dfo_mdfoID').children(":selected").attr("id");
		var dfo_mdfoIDName 	= $('#dfo_mdfoID').val();
		var dfo_periodDate 	= $('#dfo_periodDate').val();
		var dfo_startedDate = $('#dfo_startedDate').val();
		var dfo_endedDate 	= $('#dfo_endedDate').val();
		var dfo_particular 	= $('#dfo_particular').val();
		var dfo_totalTerm 	= $('#dfo_totalTerm').val();
		var dfo_totalAmount = $('#dfo_totalAmount').val();
		var dfo_totalDeduct = $('#dfo_totalDeduct').val();

		if(dfo_mdfoID === null || dfo_mdfoID == 0 || dfo_startedDate === "" || dfo_endedDate === "" || dfo_totalTerm == 0 
				|| dfo_totalAmount == 0 || dfo_totalAmount === "0.00" || dfo_totalDeduct == 0 || dfo_totalDeduct === "0.00" 
					|| dfo_particular === "" || dfo_periodDate === ""){

			$('#modalerrorhandlermessage').html('Data-Relation : please complete the requirements!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modaldebitmemoconfirmationTitle').html('Particular: '+dfo_mdfoIDName+' with the total amount of '+
															dfo_totalAmount+',<br/> QUINCENA Deduction: '+dfo_totalDeduct+'<br/>Under '+
															dfo_EmpName+' is Ready');
			$('#modaldebitmemoconfirmation').modal('show');

		}

	});

   	$('#modaldebitmemoconfirmationEvent').on('click',function(){

		var dfo_id 			= $('#dfo_id').html();
		var dfo_EmpID 		= $('#dfo_EmpID').html();
		var dfo_linkID 		= $('#dfo_linkID').html();
		var dfo_mdfoID 		= $('#dfo_mdfoID').children(":selected").attr("id");

		var pdTempPeriod 	= new Date($('#dfo_periodDate').val());
        var getmonthPeriod  = pdTempPeriod.getMonth() + 1;
        var dfo_periodDate  = pdTempPeriod.getFullYear()+'-'+getmonthPeriod+'-'+pdTempPeriod.getDate();

        var pdTempStart     = new Date($('#dfo_startedDate').val());
        var getmonthStart   = pdTempStart.getMonth() + 1;
        var dfo_startedDate = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempEnded     = new Date($('#dfo_endedDate').val());
        var getmonthEnded   = pdTempEnded.getMonth() + 1;
        var dfo_endedDate 	= pdTempEnded.getFullYear()+'-'+getmonthEnded+'-'+pdTempEnded.getDate();

		var dfo_particular 	= $('#dfo_particular').val();
		var dfo_totalTerm 	= $('#dfo_totalTerm').val();
		var dfo_totalAmount = $('#dfo_totalAmount').val();
		var dfo_totalDeduct = $('#dfo_totalDeduct').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_debitmemotransmittal.php',
	        data:{ 	master_key:"modaldebitmemoconfirmationEvent", dfo_id:dfo_id, dfo_EmpID:dfo_EmpID, dfo_mdfoID:dfo_mdfoID, 
	        		dfo_periodDate:dfo_periodDate, dfo_startedDate:dfo_startedDate, dfo_endedDate:dfo_endedDate, 
	        		dfo_particular:dfo_particular, dfo_totalTerm:dfo_totalTerm, dfo_totalAmount:dfo_totalAmount, 
	        		dfo_totalDeduct:dfo_totalDeduct, dfo_linkID:dfo_linkID},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modaldebitmemoconfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed!');
					$('#modalerrorhandler').modal('show');

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');

	        	}

	        	$('#modaldebitmemo').modal('hide');
				showlistofmasterfiledebitmemo();

	        }
	    });

	});


   	

});