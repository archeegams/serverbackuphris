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
	    }else if(ErrorTimer == 3){
	    	window.print();
	    }
   	}

   	// budgetsignatory();
   	// tablelistofAllocation();
   	$('#dataloading').modal('show');
    $('#dataloadingTitle').html('Please Wait!');
   	listofrequestiteminformation();


   	function listofrequestiteminformation(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_printrequestformdepartment.php',
            data:{  master_key:"listofrequestiteminformation", },
            success: function(data) {
                // alert(data);
                // console.log(data);
                var arrData = data.split('#*#*#');
                $('#listofrequestiteminformation tbody').empty();
                $('#listofrequestiteminformation tbody').append(arrData[0]);
                $('#branchcompName').html(arrData[1]);
                $('#departmentName').html(arrData[2]);
                $('#requestapprover').html(arrData[3]);
                $('#subjectto').html('TO : '+arrData[4]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
            }
        });

    }

   	// function budgetsignatory(){
	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_printrequestformdepartment.php',
	//         data:{ 	master_key:"budgetsignatory", },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	var getdata = data.split('*+*+*');
	//         	$('#empSignatoryName').html(getdata[0]);
	// 			$('#empSignatoryPosition').html(getdata[1]);
	//         }
	//     });

	// }


	// function tablelistofAllocation(){

	// 	$('#dataloading').modal('show');
	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_printrequestformdepartment.php',
	//         data:{ 	master_key:"tablelistofAllocation", },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#tablelistofAllocation tbody').empty();
	// 			$('#tablelistofAllocation tbody').append(data);
	// 			ErrorTimer = 0;
	//         }
	//     });

	// }

	
});