$(document).ready(function(){

    // $(document).bind("contextmenu",function(e){
    //     return false;
    // });

    var idleTime    = 0;
    var ErrorTimer  = setInterval(timerIncrement, 1000);
    function timerIncrement(){
        ErrorTimer++;
        idleTime++;
        // console.log(ErrorTimer);
        // console.log(idleTime);
        if(ErrorTimer == 2){
            $('#modalerrorhandler').modal('hide');
            $('#dataloading').modal('hide');
            $('#confirmedLock').modal('hide');
        }

        if(idleTime == 15){
            listofrequestformforapproval();
            idleTime = 0;
        }
    }

    // idAllocationlist();
    // idTransactionList();
    listofrequestformforapproval();
    // tablelistofItemRequest();

    function listofrequestformforapproval(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_approvalofRequestForm.php',
            data:   { master_key: "listofrequestformforapproval" },
            success: function(data){
                // alert(data);
                // console.log(data);
                var getData = data.split('*#*#*');
                $('#listofrequestformforapproval').empty();
                $('#listofrequestformforapproval').append(getData[0]);
                $('#grandTotalRF').html('Total : '+getData[1]);
                 $('#requestformcounter').html('Approval of '+getData[2]+' Request Form');
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;

            }

        });

    }


    $('#listofrequestformforapproval').on('click','button',function(){

        var arrHeaderBudget         = $(this).attr('id').split("*+*+*");
        var headerKey               = arrHeaderBudget[0];
        var brfh_id                 = arrHeaderBudget[1];
        var brfh_bmaID              = arrHeaderBudget[2];
        var brfh_purpose            = arrHeaderBudget[3];
        var brfh_supplier           = arrHeaderBudget[4];
        var brfh_supplieraddress    = arrHeaderBudget[5];
        var employeeName            = arrHeaderBudget[6];
        var paymentParticular       = arrHeaderBudget[7];
        var requestFID              = arrHeaderBudget[8];
        var brfh_appointment        = arrHeaderBudget[9];
        var brfh_modifiedAt         = arrHeaderBudget[10];
        var bma_description         = arrHeaderBudget[11];
    
        if(headerKey === "rfapproval"){

            
            $('#brfi_brfhID').html(brfh_id);
            $('#requestFDate').html(brfh_modifiedAt);
            $('#requestFNumber').html(requestFID);
            $('#supplierName').html(brfh_supplier);
            $('#billingpayment').html(paymentParticular);
            $('#supplierAddress').html(brfh_supplieraddress);
            $('#employeeName').html(employeeName);
            listofrequestiteminformation();
            $('#modalrequestforapprovalTitle').html('RF Header : '+bma_description);
            $('#modalrequestforapproval').modal('show');


        }else{

            $('#modalerrorhandlermessage').html('Data-Relation : Sorry, Unknown Transaction');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }

    });


    function listofrequestiteminformation(){

        var brfi_brfhID   = $('#brfi_brfhID').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_approvalofRequestForm.php',
            data:{  master_key:"listofrequestiteminformation", brfi_brfhID:brfi_brfhID },
            success: function(data) {
                // alert(data);
                // console.log(data);
                var arrData = data.split('#*#*#');
                $('#listofrequestiteminformation tbody').empty();
                $('#listofrequestiteminformation tbody').append(arrData[0]);
                $('#listofrequestiteminformationtotal tbody').empty();
                $('#listofrequestiteminformationtotal tbody').append(arrData[1]);
                $('#tgrandtotal').html(arrData[2]);
                $('#dgrandtotal').html(arrData[3]);
                $('#rfitemcounter').html(arrData[4]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                if(arrData[3] == 0){
                    $('#modalindirequestnewItem').modal('hide');
                }
                ErrorTimer = 0;
            }
        });

    }


    $('#modalrequestforapprovalapproved').on('click', function(){

        var modaltitle      = $('#modalrequestforapprovalTitle').html();
        var brfi_brfhID     = $('#brfi_brfhID').html();
        var tgrandtotal     = $('#tgrandtotal').html();
        var dgrandtotal     = $('#dgrandtotal').html();
        var requestFNumber  = $('#requestFNumber').html();
        var rfitemcounter  = $('#rfitemcounter').html();
        
        if(rfitemcounter == 0){

            $('#modalerrorhandlermessage').html("Data-Relation : Sorry, before utilizing the contingency, please approve at least 1 request item.");
            $('#modalerrorhandler').modal('show');
            ErrorTimer = -1;

        }else{

            if(tgrandtotal <= 0){

                $('#modalerrorhandlermessage').html("Data-Relation : Sorry can't posted Zero Request Amount!");
                $('#modalerrorhandler').modal('show');
                ErrorTimer = 0;

            }else{

                $('#modalrequestforapprovalapprovedConfirmationTitle').html('Posting RF#'+requestFNumber+', '+modaltitle+' with total amount of '+
                                                                    dgrandtotal+' is ready');
                $('#modalrequestforapprovalapprovedConfirmation').modal('show');

            }
            
        }

    });

    $('#modalrequestforapprovalapprovedConfirmationEvent').on('click',function(){

        var modaltitle      = $('#modalrequestforapprovalTitle').html();
        var brfi_brfhID     = $('#brfi_brfhID').html();
        var tgrandtotal     = $('#tgrandtotal').html();
        var requestFNumber  = $('#requestFNumber').html();
        var brfh_notation   = $('#brfh_notation').val();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_approvalofRequestForm.php',
            data:   { master_key: "modalrequestforapprovalapprovedConfirmationEvent", brfi_brfhID:brfi_brfhID, tgrandtotal:tgrandtotal, 
                    brfh_notation:brfh_notation},
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#modalrequestforapprovalapprovedConfirmation').modal('hide');
                if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Posted, RF#'+requestFNumber);
                    $('#dataloading').modal('show');
                    $('#modalrequestforapproval').modal('hide');
                    listofrequestformforapproval();

                }else{

                    $('#modalerrorhandlermessage').html('Data-Relation : Sorry, Unknown Transaction');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }

            }

        });
           
            
    });



    $('#modalrequestforapprovaldisapproved').on('click', function(){

        var modaltitle      = $('#modalrequestforapprovalTitle').html();
        var brfi_brfhID     = $('#brfi_brfhID').html();
        var tgrandtotal     = $('#tgrandtotal').html();
        var dgrandtotal     = $('#dgrandtotal').html();
        var requestFNumber  = $('#requestFNumber').html();
        var rfitemcounter   = $('#rfitemcounter').html();
        var brfh_notation   = $('#brfh_notation').val();
        
        if(rfitemcounter == 0){

            $('#modalerrorhandlermessage').html("Data-Relation : Sorry, before utilizing the contingency, please approve at least 1 request item.");
            $('#modalerrorhandler').modal('show');
            ErrorTimer = -1;

        }else if(brfh_notation === ""){

            $('#modalerrorhandlermessage').html("Data-Relation : Sorry, the approval note shouldn't be blank.");
            $('#modalerrorhandler').modal('show');
            ErrorTimer = -1;

        }else{

            if(tgrandtotal <= 0){

                $('#modalerrorhandlermessage').html("Data-Relation : Sorry can't posted Zero Request Amount!");
                $('#modalerrorhandler').modal('show');
                ErrorTimer = 0;

            }else{

                $('#modalrequestforapprovaldisapprovedConfirmationTitle').html('Disapproved RF#'+requestFNumber+', '+modaltitle+' with total amount of '+
                                                                        dgrandtotal+' is ready');
                $('#modalrequestforapprovaldisapprovedConfirmation').modal('show');

            }
            
        }

    });

    $('#modalrequestforapprovaldisapprovedConfirmationEvent').on('click',function(){

        var modaltitle      = $('#modalrequestforapprovalTitle').html();
        var brfi_brfhID     = $('#brfi_brfhID').html();
        var tgrandtotal     = $('#tgrandtotal').html();
        var requestFNumber  = $('#requestFNumber').html();
        var brfh_notation   = $('#brfh_notation').val();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_approvalofRequestForm.php',
            data:   { master_key: "modalrequestforapprovaldisapprovedConfirmationEvent", brfi_brfhID:brfi_brfhID, tgrandtotal:tgrandtotal, 
                    brfh_notation:brfh_notation},
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#modalrequestforapprovaldisapprovedConfirmation').modal('hide');
                if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Disapproved, RF#'+requestFNumber);
                    $('#dataloading').modal('show');
                    $('#modalrequestforapproval').modal('hide');
                    listofrequestformforapproval();

                }else{

                    $('#modalerrorhandlermessage').html('Data-Relation : Sorry, Unknown Transaction');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }

            }

        });
           
            
    });




















































    function tablelistofItemRequest(){

        var brfh_id = $('#brfh_id').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_approvalofRequestForm.php',
            data:{  master_key:"tablelistofItemRequest", brfi_brfhID:brfh_id },
            success: function(data) {
                // alert(data);
                // console.log(data);
                $('#tablelistofItemRequest tbody').empty();
                $('#tablelistofItemRequest tbody').append(data);
                // $('#totalallocation').html(getData[1]);
                ErrorTimer = 0;
            }
        });

    }

    function idAllocationlist() {

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "idAllocationlist"},
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#brfh_bmaID').empty();
                $('#brfh_bmaID').append(data);
            }

        });

    }

    function idTransactionList() {

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "idTransactionList"},
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#brfh_mbyID').empty();
                $('#brfh_mbyID').append(data);
            }

        });

    }

    

    

    function idgetRemainingApprovedBudget() {
        
        var bma_id      = $('#bma_id').html();
        var bma_idTotal = $('#bma_idTotal').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_approvalofRequestForm.php',
            data:   { master_key: "idgetRemainingApprovedBudget", bma_id:bma_id, bma_idTotal:bma_idTotal },
            success: function(data){
                // alert(data);
                // console.log(data);
                var getData = data.split('*+*+*');
                $('#brfitemall').html(getData[0]);
                // $('#brfitemallTemp').html(getData[0]);
                $('#remainingTotalRF').html(getData[1]);
                $('#brfitemallTemp').html(getData[2]);
                $('#remainingTotalRFTemp').html(getData[3]);
                // $('#brfh_bmaID').empty();
                // $('#brfh_bmaID').append(data);
            }

        });

    }


    $('#idNewRequestForm').on('click', function(){

        document.getElementById("brfh_bmaID").disabled = false;
        $('#brfh_id').html('0');
        // $('#brfh_status').html('pending');
        $('#bma_id').html('0');
        $('#bma_idTotal').html('0');
        $('#idmodalApprovedAllocationHeaderTitle').html('New Request Form Details');
        $('#idmodalApprovedAllocationHeader').modal('show');

    });

    $('#brfh_bmaID').on('change',function(){

        var bma_id = $('#brfh_bmaID').children(":selected").attr("id");
        if(bma_id == 0){
            $('#brfh_mbyID').val("Select Mode of Transaction");
        }else{

            $.ajax({
                type:   'POST',
                url:    '../assets/hris.php/core_budget_approvalofRequestForm.php',
                data:   { master_key: "idAllocationlist", bma_id:bma_id },
                success: function(data){
                    // alert(data);
                    // console.log(data);
                    $('#brfh_mbyID').val(data);
                }

            });

        }
            

    });


    $('#idSummaryRequestForm').on('click', function(){

        var Ttotalallocation = $('#Ttotalallocation').html();

        if(Ttotalallocation > 0){

            $('#dataloadingTitle').html('Successfully Altered');
            $('#dataloading').modal('show');
            ErrorTimer = 0;

        }else{

            $('#modalerrorhandlermessage').html('Data-Relation : No Available Summary Report!');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }
        // $('#idmodalApprovedAllocationHeaderTitle').html('New Request Form Details');
        // $('#idmodalApprovedAllocationHeader').modal('show');

    });

    $('#idmodalApprovedAllocationHeaderSave').on('click', function(){

        var brfh_id         = $('#brfh_id').html();
        var brfh_bmaID      = $('#brfh_bmaID').children(":selected").attr("id");
        var brfh_purpose    = $('#brfh_purpose').val();
        var brfh_mbyID      = $('#brfh_mbyID').children(":selected").attr("id");
        var brfh_mbyName    = $('#brfh_mbyID').val();
        var brfh_supplier   = $('#brfh_supplier').val();

        if(brfh_purpose === "" || brfh_bmaID == 0 || brfh_bmaID == null 
                || brfh_mbyID == 0 || brfh_mbyID == null || brfh_supplier === ""){

            $('#modalerrorhandlermessage').html('Data-Relation : Empty fields not allowed!');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else{

            $('#idmodalApprovedAllocationHeaderConfirmationTitle').html(brfh_mbyName+', Purpose : '+brfh_purpose);
            $('#idmodalApprovedAllocationHeaderConfirmation').modal('show');

        }

    });

    $('#idmodalApprovedAllocationHeaderConfirmationEvent').on('click',function(){

        var brfh_id         = $('#brfh_id').html();
        var brfh_status     = $('#brfh_status').html();
        var brfh_bmaID      = $('#brfh_bmaID').children(":selected").attr("id");
        var brfh_purpose    = $('#brfh_purpose').val();
        var brfh_mbyID      = $('#brfh_mbyID').children(":selected").attr("id");
        var brfh_mbyName    = $('#brfh_mbyID').val();
        var brfh_supplier   = $('#brfh_supplier').val();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_approvalofRequestForm.php',
            data:   { master_key: "idmodalApprovedAllocationHeaderConfirmationEvent", brfh_id:brfh_id, brfh_status:brfh_status, 
                    brfh_bmaID:brfh_bmaID, brfh_purpose:brfh_purpose, brfh_mbyID:brfh_mbyID, brfh_mbyName:brfh_mbyName, 
                    brfh_supplier:brfh_supplier },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idmodalApprovedAllocationHeaderConfirmation').modal('hide');
                if(data === "success"){

                    $('#dataloadingTitle').html('Successfully Created RF Header');
                    $('#dataloading').modal('show');
                    $('#brfh_id').html('0');
                    $('#brfh_bmaID').val('Select Approved Allocation');
                    $('#brfh_purpose').val('');
                    $('#brfh_mbyID').val('Select Mode of Transaction');
                    $('#brfh_supplier').val('');
                    $('#idmodalApprovedAllocationHeader').modal('hide');
                    listofrequestformforapproval();
                    tablelistofItemRequest();

                }else if(data === "duplicate"){

                    $('#modalerrorhandlermessage').html('Data-Relation : Duplicate not allowed!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }else if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Altered');
                    $('#dataloading').modal('show');
                    $('#idmodalApprovedAllocationHeader').modal('hide');
                    listofrequestformforapproval();

                }

            }

        });
            
    });


    $('#idNewRFitem').on('click',function(){

        var bma_id      = $('#bma_id').html();
        var brfh_id     = $('#brfh_id').html();
        var brfh_status = $('#brfh_status').html();
        var remainingTotalRFTemp = $('#remainingTotalRFTemp').html();

        if(bma_id == 0){

            $('#modalerrorhandlermessage').html('Data-Relation : Please select Request Form to entry new item request!');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else if(brfh_status === "pending" || brfh_status === "alter"){

            $('#brfi_status').val('active');
            $('#brfi_id').html('0');
            $('#modalrequestformnewItemTitle').html("New Request Item");
            $('#modalrequestformnewItem').modal('show');

        }else if(remainingTotalRFTemp < 0){

            $('#modalerrorhandlermessage').html('Data-Relation : Sorry, Insufficient Budget Allocation!');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else{

            $('#modalerrorhandlermessage').html('Data-Relation : Sorry RF status is already '+brfh_status+'!');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }
            
    });


    function gettotal() {

        var brfi_quantity   = $('#brfi_quantity').val();
        var brfi_unitprice  = $('#brfi_unitprice').val();
        var brfi_total      = brfi_quantity * brfi_unitprice;
        brfi_total = parseFloat(brfi_total).toFixed(2);
        $('#brfi_total').val(brfi_total);
    }

    $('#brfi_quantity').on('input',function(){

        gettotal();

    });

    $('#brfi_unitprice').on('input',function(){

        gettotal();

    });
    

    $('#modalrequestformnewItemSave').on('click', function(){

        var brfi_id         = $('#brfi_id').html();
        var brfi_particular = $('#brfi_particular').val();
        var brfi_units      = $('#brfi_units').val();
        var brfi_status     = $('#brfi_status').val();
        var brfi_quantity   = $('#brfi_quantity').val();
        var brfi_unitprice  = $('#brfi_unitprice').val();
        var brfi_total      = $('#brfi_total').val();
        var rfbudgetTotalTemp       = brfi_quantity * brfi_unitprice;
        var remainingTotalRFTemp    = $('#remainingTotalRFTemp').html();

        if(brfi_particular === "" || brfi_quantity == 0 || brfi_quantity == null 
                || brfi_unitprice == 0 || brfi_unitprice == null || brfi_units === "" || brfi_status == null){

            $('#modalerrorhandlermessage').html('Data-Relation : Empty fields not allowed!');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else if(remainingTotalRFTemp < rfbudgetTotalTemp){

            $('#modalerrorhandlermessage').html('Data-Relation : Sorry, Insufficient Budget Allocation!');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else{

            $('#modalrequestformnewItemConfirmationTitle').html(brfi_particular+', a total of '+brfi_total);
            $('#modalrequestformnewItemConfirmation').modal('show');

        }

    });

    $('#modalrequestformnewItemConfirmationEvent').on('click',function(){

        var brfi_id         = $('#brfi_id').html();
        var brfh_id         = $('#brfh_id').html();
        var brfi_particular = $('#brfi_particular').val();
        var brfi_quantity   = $('#brfi_quantity').val();
        var brfi_units      = $('#brfi_units').val();
        var brfi_unitprice  = $('#brfi_unitprice').val();
        var brfi_status     = $('#brfi_status').val();
        var brfi_total      = $('#brfi_total').val();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_approvalofRequestForm.php',
            data:   { master_key: "modalrequestformnewItemConfirmationEvent", brfi_id:brfi_id, brfh_id:brfh_id, brfi_particular:brfi_particular, 
                    brfi_quantity:brfi_quantity, brfi_units:brfi_units, brfi_unitprice:brfi_unitprice, brfi_status:brfi_status },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#modalrequestformnewItemConfirmation').modal('hide');
                if(data === "success"){

                    $('#dataloadingTitle').html('Successfully Created RF Header');
                    $('#dataloading').modal('show');
                    $('#brfi_id').html('0');
                    $('#brfi_particular').val('');
                    $('#brfi_unitprice').val('');
                    $('#brfi_quantity').val('1');
                    $('#brfi_status').val('active');
                    $('#idmodalApprovedAllocationHeader').modal('hide');
                    ErrorTimer = 0;
                    idgetRemainingApprovedBudget();
                    tablelistofItemRequest();
                    listofrequestformforapproval();

                }else if(data === "duplicate"){

                    $('#modalerrorhandlermessage').html('Data-Relation : Duplicate not allowed!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }else if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Altered');
                    $('#dataloading').modal('show');
                    $('#idmodalApprovedAllocationHeader').modal('hide');
                    listofrequestformforapproval();
                    tablelistofItemRequest();
                    idgetRemainingApprovedBudget();

                }

            }

        });
            
    });


































































    // $('#dataloadingTitle').html("Please Wait!");
    // $('#dataloading').modal('show');
    // idbudgetsignatory();
    // idTransactionList();
    // idbudgetcategorylist();

    
    function idbudgetcategorylist(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_approvalofRequestForm.php',
            data:   { master_key: "idbudgetcategorylist" },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idbudgetcategorylist').empty();
                $('#idbudgetcategorylist').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");

            }

        });

    }

    function idbudgetsignatory(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "idbudgetsignatory" },
            success: function(data){
                // alert(data);
                // console.log(data);
                var getData = data.split('*+*+*');
                $('#budgetcutoff').html('CUT-OFF : '+getData[3]);
                // $('#idmonthlybudgetlist').append(data);
                // $('[data-bs-toggle="tooltip"]').tooltip("hide");
                // ErrorTimer = 0;

            }
        });

    }

    $('#idbudgetcategorylist').on('click','a',function(){

        var mbudgetcategory = $(this).attr('id').split('*+*+*');
        var mbudgetKey      = mbudgetcategory[0];
        var mbc_id          = mbudgetcategory[1];
        var mbc_particular  = mbudgetcategory[2];
        var mbc_description = mbudgetcategory[3];
        var mbc_status      = mbudgetcategory[4];
        

        if(mbudgetKey === "details"){

            $('#mbc_id').html(mbc_id);
            $('#mbc_status').html(mbc_status);
            $('#mbc_particularName').html(mbc_particular);
            if(mbc_description === ""){
                $('#mbc_particular').html(mbc_particular);
            }else{
                $('#mbc_particular').html(mbc_particular+' ('+mbc_description+')');
            }
            listofrequestformforapproval();
            idpreviousbudgetcategorylist();

        }
            
    });


    


    


    


    $('#idmodalApprovedAllocationHeaderConfirmationRemoveEvent').on('click',function(){

        var bma_id = $('#idmodalApprovedAllocationHeaderConfirmationRemoveID').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_approvalofRequestForm.php',
            data:{  master_key:"idmodalApprovedAllocationHeaderConfirmationRemoveEvent", bma_id:bma_id },
            success: function(data) {
                // alert(data);
                // console.log(data);
                $('#dataloadingTitle').html(data);
                $('#dataloading').modal('show');
                $('#idmodalApprovedAllocationHeaderConfirmationRemove').modal('hide');
                idbudgetcategorylist();
                listofrequestformforapproval();
            }
        });

    });


    $('#idBudgetPrint').on('click',function(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_approvalofRequestForm.php',
            data:   { master_key: "idmonthlybudgetlistprintDetails" },
            success: function(data){
                // alert(data);
                // console.log(data);
                window.open("../reports/printbudgetMonthly.php#"+data, "_blank");
            }
        });
            
    });

    

    function idpreviousbudgetcategorylist(){

        var mbc_id          = $('#mbc_id').html();
        var mbc_particular  = $('#mbc_particularName').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_approvalofRequestForm.php',
            data:   { master_key: "idpreviousbudgetcategorylist", mbc_id:mbc_id, mbc_particular:mbc_particular },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idpreviousbudgetcategorylist').empty();
                $('#idpreviousbudgetcategorylist').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;

            }

        });

    }

    $('#idpreviousbudgetcategorylist').on('click','a',function(){

        var idtempAllocation    = $(this).attr('id');
        var idballocation   = idtempAllocation.split("*+*+*");
        var headerKey   = idballocation[0];
        var bma_id          = idballocation[1];
        var mby_particular  = idballocation[2];
        var bma_description = idballocation[3];
        var bma_quantity    = idballocation[4];
        var bma_unitprice   = idballocation[5];
        var bma_total       = idballocation[6];
        var mbc_particular  = idballocation[7];
        // var checkerentry    = idballocation[8];

        if(headerKey === "allowed"){

            $('#bma_id').html(bma_id);
            $('#bma_mbyID').val(mby_particular);
            $('#bma_description').val(bma_description);
            $('#bma_quantity').val(bma_quantity);
            $('#bma_unitprice').val(bma_unitprice);
            $('#bma_total').val(bma_total);
            $('#modalbudgetallocationTitle').html("Category : "+mbc_particular);
            $('#bmaregstatus').html('previous');
            $('#modalbudgetallocation').modal('show');

        }else if(headerKey === "cutoff"){

            $('#modalerrorhandlermessage').html('Data-Relation : Already Cut-off!');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;
            
        }

    });




});