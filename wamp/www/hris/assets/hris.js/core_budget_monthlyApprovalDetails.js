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
            $('#confirmedLock').modal('hide');
        }else if(ErrorTimer == 7703){
            window.close();
        }
    }

    $('#dataloading').modal('show');
    $('#dataloadingTitle').html('Please Wait!');
    listofbudgetallocationforapproval();

    function listofbudgetallocationforapproval(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovalDetails.php',
            data:{  master_key:"listofbudgetallocationforapproval", },
            success: function(data) {
                // alert(data);
                // console.log(data);
                var getdata = data.split('*+*+*');
                $('#listofbudgetallocationforapproval tbody').empty();
                $('#listofbudgetallocationforapproval tbody').append(getdata[0]);
                $('#totalallocation').html(getdata[1]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
            }
        });

    }

    $('#approvedAll').on('click', function(){

        var getInformation  = $('#getInformation').html();
        var totalallocation = $('#totalallocation').html();
        $('#idmodalbudgetApprovedAllTitle').html('for Approval Budget of '+getInformation+' with total of '+totalallocation+' is ready');
        $('#idmodalbudgetApprovedAll').modal('show');

    });

    $('#idmodalbudgetApprovedAllEvent').on('click',function(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovalDetails.php',
            data:   { master_key: "idmodalbudgetApprovedAllEvent" },
            success: function(data){
                // alert(data);
                // console.log(data);
                if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Approved Allocation!');
                    $('#dataloading').modal('show');
                    listofbudgetallocationforapproval();
                    $('#idmodalbudgetApprovedAll').modal('hide');

                }else{

                    $('#modalerrorhandlermessage').html('Data-Relation : Unknown Approved Transaction!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }
            }
        });
            
    });


    $('#postedBudget').on('click', function(){

        var getInformation  = $('#getInformation').html();
        var totalallocation = $('#totalallocation').html();
        $('#idmodalbudgetPostedBudgetTitle').html('Posted Budget of '+getInformation+' with total of '+totalallocation+' is ready');
        $('#idmodalbudgetPostedBudget').modal('show');

    });

    $('#idmodalbudgetPostedBudgetEvent').on('click',function(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovalDetails.php',
            data:   { master_key: "idmodalbudgetPostedBudgetEvent" },
            success: function(data){
                // alert(data);
                // console.log(data);
                // if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Posted Budget!');
                    $('#dataloading').modal('show');
                    $('#idmodalbudgetPostedBudget').modal('hide');
                    ErrorTimer = 7700;

                // }else{

                //     $('#modalerrorhandlermessage').html('Data-Relation : Unknown Posted Transaction!');
                //     $('#modalerrorhandler').modal('show');
                //     ErrorTimer = 0;

                // }
            }
        });
            
    });

    $('#closedbudget').on('click', function(){

        $('#dataloadingTitle').html('Please wait, Session Close');
        $('#dataloading').modal('show');
        $('#idmodalbudgetAllowAlteration').modal('hide');
        ErrorTimer = 7701;

    });

    $('#openAll').on('click', function(){

        var getInformation  = $('#getInformation').html();
        var totalallocation = $('#totalallocation').html();
        $('#idmodalbudgetAllowAlterationTitle').html('Allow Alteration Budget of '+getInformation+' with total of '+totalallocation+' is ready');
        $('#idmodalbudgetAllowAlteration').modal('show');

    });


    $('#idmodalbudgetAllowAlterationEvent').on('click',function(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovalDetails.php',
            data:   { master_key: "idmodalbudgetAllowAlterationEvent" },
            success: function(data){
                // alert(data);
                // console.log(data);
                if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Allowed Alteration!');
                    $('#dataloading').modal('show');
                    $('#idmodalbudgetAllowAlteration').modal('hide');
                    ErrorTimer = 7700;

                }else{

                    $('#modalerrorhandlermessage').html('Data-Relation : Unknown Posted Transaction!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }
            }
        });
            
    });


    $('#listofbudgetallocationforapproval').on('click','button',function(){

        var idtempAllocation    = $(this).attr('id');
        var idballocation       = idtempAllocation.split("*#*#*");
        var bma_Key             = idballocation[0];
        var bma_id              = idballocation[1];
        var bma_description     = idballocation[2];
        var bma_total           = idballocation[3];
        var altertotal          = idballocation[4];

        if(bma_Key === "pending" || bma_Key === "hold"){

            $('#idmodalbudgetstatusHoldID').html(bma_id);
            $('#idmodalbudgetstatusHoldAmount').val(altertotal);
            $('#idmodalbudgetstatusHoldTitle').html('Approval Allocation for <br/>" '+bma_description+' a sum of '+bma_total+' "');
            $('#idmodalbudgetstatusHold').modal('show');

        }else if(bma_Key === "approved"){

            $('#idmodalbudgetstatusApprovedID').html(bma_id);
            $('#idmodalbudgetstatusApprovedTitle').html('Approved Allocation for <br/>" '+bma_description+' a sum of '+bma_total+' "');
            $('#idmodalbudgetstatusApproved').modal('show');

        }else if(bma_Key === "disapproved"){

            $('#idmodalbudgetstatusRejectedID').html(bma_id);
            $('#idmodalbudgetstatusRejectedTitle').html('Disapproved Allocation for <br/>" '+bma_description+' a sum of '+bma_total+' "');
            $('#idmodalbudgetstatusRejected').modal('show');
                
        }

    });


    $('#idmodalbudgetstatusApprovedHold').on('click',function(){

        var bma_id = $('#idmodalbudgetstatusApprovedID').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovalDetails.php',
            data:   { master_key: "idmodalbudgetstatusApprovedHold", bma_id:bma_id },
            success: function(data){
                // alert(data);
                // console.log(data);
                if(data === "hold"){

                    $('#dataloadingTitle').html('Successfully Hold Allocation');
                    $('#dataloading').modal('show');
                    listofbudgetallocationforapproval();
                    $('#idmodalbudgetstatusApproved').modal('hide');

                }else{

                    $('#modalerrorhandlermessage').html('Data-Relation : Unknown Transaction!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }
            }
        });
            
    });


    $('#idmodalbudgetstatusApprovedRejected').on('click',function(){

        var bma_id = $('#idmodalbudgetstatusApprovedID').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovalDetails.php',
            data:   { master_key: "idmodalbudgetstatusApprovedRejected", bma_id:bma_id },
            success: function(data){
                // alert(data);
                // console.log(data);
                if(data === "disapproved"){

                    $('#dataloadingTitle').html('Successfully Disapproved Allocation');
                    $('#dataloading').modal('show');
                    listofbudgetallocationforapproval();
                    $('#idmodalbudgetstatusApproved').modal('hide');

                }else{

                    $('#modalerrorhandlermessage').html('Data-Relation : Unknown Transaction!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }
            }
        });
            
    });


    $('#idmodalbudgetstatusapprovalapproved').on('click',function(){

        var bma_id = $('#idmodalbudgetstatusHoldID').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovalDetails.php',
            data:   { master_key: "idmodalbudgetstatusapprovalapproved", bma_id:bma_id },
            success: function(data){
                // alert(data);
                // console.log(data);
                if(data === "approved"){

                    $('#dataloadingTitle').html('Successfully Approved Allocation');
                    $('#dataloading').modal('show');
                    listofbudgetallocationforapproval();
                    $('#idmodalbudgetstatusHold').modal('hide');

                }else{

                    $('#modalerrorhandlermessage').html('Data-Relation : Unknown Transaction!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }
            }
        });
            
    });

    $('#idmodalbudgetstatusapprovaldisapproved').on('click',function(){

        var bma_id = $('#idmodalbudgetstatusHoldID').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovalDetails.php',
            data:   { master_key: "idmodalbudgetstatusapprovaldisapproved", bma_id:bma_id },
            success: function(data){
                // alert(data);
                // console.log(data);
                if(data === "disapproved"){

                    $('#dataloadingTitle').html('Successfully Disapproved Allocation');
                    $('#dataloading').modal('show');
                    $('#idmodalbudgetstatusHold').modal('hide');
                    listofbudgetallocationforapproval();

                }else{

                    $('#modalerrorhandlermessage').html('Data-Relation : Unknown Transaction!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }
            }
        });
            
    });


    $('#idmodalbudgetstatusRejectedHold').on('click',function(){

        var bma_id = $('#idmodalbudgetstatusRejectedID').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovalDetails.php',
            data:   { master_key: "idmodalbudgetstatusRejectedHold", bma_id:bma_id },
            success: function(data){
                // alert(data);
                // console.log(data);
                if(data === "hold"){

                    $('#dataloadingTitle').html('Successfully Hold Allocation');
                    $('#dataloading').modal('show');
                    listofbudgetallocationforapproval();
                    $('#idmodalbudgetstatusRejected').modal('hide');

                }else{

                    $('#modalerrorhandlermessage').html('Data-Relation : Unknown Transaction!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }
            }
        });
            
    });


    $('#idmodalbudgetstatusRejectedApproved').on('click',function(){

        var bma_id = $('#idmodalbudgetstatusRejectedID').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovalDetails.php',
            data:   { master_key: "idmodalbudgetstatusRejectedApproved", bma_id:bma_id },
            success: function(data){
                // alert(data);
                // console.log(data);
                if(data === "approved"){

                    $('#dataloadingTitle').html('Successfully Approved Allocation');
                    $('#dataloading').modal('show');
                    listofbudgetallocationforapproval();
                    $('#idmodalbudgetstatusRejected').modal('hide');

                }else{

                    $('#modalerrorhandlermessage').html('Data-Relation : Unknown Transaction!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }
            }
        });
            
    });


    function getallocationheaderamount() {
        var bma_quantity    = $('#bma_quantity').val();
        var bma_unitprice   = $('#bma_unitprice').val();
        var bma_total       = bma_quantity * bma_unitprice;
        bma_total = parseFloat(bma_total).toFixed(2);
        $('#bma_total').val(bma_total);
    }

    $('#bma_quantity').on('input',function(){

        getallocationheaderamount();

    });

    $('#bma_unitprice').on('input',function(){

        getallocationheaderamount();

    });

    $('#listofbudgetallocationforapproval').on('click','a',function(){

        var idtempAllocation    = $(this).attr('id');
        var idballocation       = idtempAllocation.split("*#*#*");
        var bma_Key             = idballocation[0];
        var bma_id              = idballocation[1];
        var bma_description     = idballocation[2];
        var bma_total           = idballocation[3];
        var altertotal          = idballocation[4];
        var bma_quantity        = idballocation[5];
        var bma_unitprice       = idballocation[6];

        if(bma_Key === "allocationEdit"){

            $('#bma_quantity').val(bma_quantity);
            $('#bma_unitprice').val(bma_unitprice);
            $('#bma_id').html(bma_id);
            $('#bma_oldamount').html(altertotal);
            getallocationheaderamount();
            $('#modalbudgetallocationTitle').html('Alter Allocation for '+bma_description+' a sum of '+bma_total);
            $('#modalbudgetallocation').modal('show');

        }else{

            $('#modalerrorhandlermessage').html('Data-Relation : Unknown Approved Transaction!');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }

    });

    $('#modalbudgetallocationSave').on('click', function(){

        var bma_id          = $('#bma_id').html();
        var bma_quantity    = $('#bma_quantity').val();
        var bma_unitprice   = $('#bma_unitprice').val();
        var bma_total       = $('#bma_total').val();
        var modaltitle      = $('#modalbudgetallocationTitle').html();
        var bma_oldamount   = $('#bma_oldamount').html();

        if(bma_quantity == 0 || bma_quantity == null || bma_unitprice == 0 || bma_unitprice == null){

            $('#modalerrorhandlermessage').html('Data-Relation : please complete the details');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else if(parseFloat(bma_oldamount) === parseFloat(bma_total)){

            $('#modalerrorhandlermessage').html('Data-Relation : Sorry, there is nothing to alter in the Budget Allocation.');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else{

            $('#modalbudgetallocationConfirmationTitle').html(modaltitle+', New Budget Allocation with the amount of '+bma_total);
            $('#modalbudgetallocationConfirmation').modal('show');

        }

    });

    $('#modalbudgetallocationConfirmationEvent').on('click',function(){

        var bma_id          = $('#bma_id').html();
        var bma_quantity    = $('#bma_quantity').val();
        var bma_unitprice   = $('#bma_unitprice').val();
        var bma_total       = $('#bma_total').val();
        var modaltitle      = $('#modalbudgetallocationTitle').html();
        var bma_oldamount   = $('#bma_oldamount').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovalDetails.php',
            data:   { master_key: "modalbudgetallocationConfirmationEvent", bma_id:bma_id, bma_quantity:bma_quantity, bma_unitprice:bma_unitprice ,
                    bma_total:bma_total, bma_oldamount:bma_oldamount },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#modalbudgetallocationConfirmation').modal('hide');
                // if(data === "success"){

                //     $('#dataloadingTitle').html('Successfully Transmitted');
                //     $('#dataloading').modal('show');
                //     // $('#modalbudgetallocation').modal('hide');
                //     $('#bma_id').html('0');
                //     $('#bma_description').val('');
                //     $('#bma_quantity').val('1');
                //     $('#bma_unitprice').val('');
                //     $('#bma_total').val('0.00');
                //     idbudgetcategorylist();
                //     idbudgetallocationlist();
                //     if(bmaregstatus === "previous"){
                //         $('#modalbudgetallocation').modal('hide');
                //     }

                // }else if(data === "duplicate"){

                //     $('#modalerrorhandlermessage').html('Data-Relation : Duplicate not allowed!');
                //     $('#modalerrorhandler').modal('show');
                //     ErrorTimer = 0;

                // }else 

                if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Altered');
                    $('#dataloading').modal('show');
                    $('#modalbudgetallocation').modal('hide');
                    listofbudgetallocationforapproval();

                }

            }

        });
            
    });



});