$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#idErrorModal').modal('hide');
	    	$('#dataloading').modal('hide');

	    }
   	}

   	// $('#dataloading').modal('show');
   	// $('#dataloadingTitle').html("Please Wait!");

   	// mroTransactionlist();
   	mroEmployee();

   	function mroEmployee(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idEmployeeMonitoring" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#mroEmployee').empty();
                $('#mroEmployee').append(data);
	        }
	    });

	}

   	function mroTransactionlist(){
		
		var pdTempStart     = new Date($('#ta_periodStart').val());
        var getmonthStart   = pdTempStart.getMonth() + 1;
        var ta_periodStart  = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

        var pdTempEnd       = new Date($('#ta_periodEnd').val());
        var getmonthEnd     = pdTempEnd.getMonth() + 1;
        var ta_periodEnd    = pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

        var td_EmpID 		= $('#mroEmployee').children(":selected").attr("id");
        var td_EmpIDValue 	= $('#mroEmployee').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_tsdmonitoring_transactionDateRange.php',
	        data:{ 	master_key:"mroTransactionlist", ta_periodStart:ta_periodStart, ta_periodEnd:ta_periodEnd, td_EmpID:td_EmpID, 
	        		td_EmpIDValue:td_EmpIDValue },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#mroTransactionlist').empty();
                $('#mroTransactionlist').append(data);
                ErrorTimer = 0;
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	$('#idOverallGenarate').on('click', function(){

        var pdTempStart     = new Date($('#ta_periodStart').val());
        var getmonthStart   = pdTempStart.getMonth() + 1;
        var ta_periodStart  = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

        var pdTempEnd       = new Date($('#ta_periodEnd').val());
        var getmonthEnd     = pdTempEnd.getMonth() + 1;
        var ta_periodEnd    = pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

        var mroEmployee 	= $('#mroEmployee').children(":selected").attr("id");

        if(ta_periodStart == null || ta_periodStart === "" || ta_periodEnd == null || ta_periodEnd === ""){

        	$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

        }else{

        	$('#dataloading').modal('show');
   			$('#dataloadingTitle').html("Please Wait!");
        	mroTransactionlist();

        }

	       

    });

    $('#idOverallGPrint').on('click', function(){

        var pdTempStart     = new Date($('#ta_periodStart').val());
        var getmonthStart   = pdTempStart.getMonth() + 1;
        var mroperiodStart  = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

        var pdTempEnd       = new Date($('#ta_periodEnd').val());
        var getmonthEnd     = pdTempEnd.getMonth() + 1;
        var mroperiodEnd    = pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

        var mroTransEmpID 	= $('#mroEmployee').children(":selected").attr("id");
        var mroTransName 	= $('#mroEmployee').val();

        if(ta_periodStart == null || ta_periodStart === "" || ta_periodEnd == null || ta_periodEnd === ""){

        	$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

        }else{

        	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_tsdmonitoring_transactionDateRange.php',
		        data:{ 	master_key:"mroTransactionlistPrintDetails", mroTransEmpID:mroTransEmpID, mroperiodStart:mroperiodStart, mroperiodEnd:mroperiodEnd, 
		        		mroTransName:mroTransName },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	window.open( "../reports/printtransactionbyDateRangeDetails.php", "_blank");
		        }
		    });

        }  

    });


	$('#mroTransactionlist').on('click','a',function(){

	    var mroTransactionTemp 	= $(this).attr('id');
	    var mroTransaction 		= mroTransactionTemp.split("*+*+*");
	    var mroKey 				= mroTransaction[0];
	    var mroTransID			= mroTransaction[1];

	    if(mroKey === "print"){
	    	
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_tsdmonitoring_transactionDateRange.php',
		        data:{ 	master_key:"mroTransactionlistPrint", mroTransID:mroTransID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	window.open( "../reports/printtransactionDetails.php", "_blank");
		        }
		    });

		// }else{

		// 	$('#idErrorMessage').html('Data-Relation : Error Transaction!');
		// 	$('#idErrorModal').modal('show');
		// 	ErrorTimer = 0;

	    }
	    
	});

   	

});