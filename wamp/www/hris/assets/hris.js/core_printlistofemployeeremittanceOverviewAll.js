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
	    }
   	}

   	$('#dataloading').modal('show');
   	printableHeader();
   	showlistofemployeeremittance();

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

	function showlistofemployeeremittance(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printlistofemployeeremittanceOverviewAll.php',
	        data:{ 	master_key:"showlistofemployeeremittance" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showlistofemployeeremittance tbody').empty();
				$('#showlistofemployeeremittance tbody').append(data);
				ErrorTimer = 0;
	        }
	    });

	}

});