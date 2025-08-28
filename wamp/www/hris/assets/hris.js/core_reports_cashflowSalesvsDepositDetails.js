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
            $('#confirmedLock').modal('hide');
        }
    }

    $('#dataloadingTitle').html("Please Wait!");
    $('#dataloading').modal('show');

    svsdDetaillist();

    function svsdDetaillist(){
        
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_reports_cashflowSalesvsDepositDetails.php',
            data:   { master_key: "svsdDetaillist", },
            success: function(data){
                // alert(data);
                console.log(data);
                var svsdDetailArr = data.split('*+*+*');
                $('#svsdDetaillist').empty();
                $('#svsdDetaillist').append(svsdDetailArr[0]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                $('#svsdDetailAmount tbody').empty();
                $('#svsdDetailAmount tbody').append(svsdDetailArr[1]);
                ErrorTimer = 0;

            }

        });

    }


});