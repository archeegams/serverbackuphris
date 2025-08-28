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
	    // }else if(ErrorTimer == 3){
	    // 	window.print();
	    }
   	}

   	budgetsignatory();
   	tablelistofAllocation();

   	function budgetsignatory(){
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printbudgetMonthly.php',
	        data:{ 	master_key:"budgetsignatory", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var getdata = data.split('*+*+*');
	        	$('#empSignatoryName').html(getdata[0]);
				$('#empSignatoryPosition').html(getdata[1]);
	        }
	    });

	}


	function tablelistofAllocation(){

		$('#dataloading').modal('show');
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printbudgetMonthly.php',
	        data:{ 	master_key:"tablelistofAllocation", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#tablelistofAllocation tbody').empty();
				$('#tablelistofAllocation tbody').append(data);
				ErrorTimer = 0;
	        }
	    });

	}

	
});