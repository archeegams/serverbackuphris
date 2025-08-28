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

    idAllocationlist();
    idTransactionList();
    idrequestformlist();
    tablelistofItemRequest();

    function tablelistofItemRequest(){

        var brfh_id = $('#brfh_id').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyRequestForm.php',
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

    function idrequestformlist(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyRequestForm.php',
            data:   { master_key: "idrequestformlist" },
            success: function(data){
                // alert(data);
                // console.log(data);
                var getData = data.split('*#*#*');
                $('#idrequestformlist').empty();
                $('#idrequestformlist').append(getData[0]);
                $('#grandTotalRF').html(getData[1]);
                // ErrorTimer = 0;

            }

        });

    }

    $('#idrequestformlist').on('click','a',function(){

        var idTbrfheader    = $(this).attr('id');
        var idbrfheader     = idTbrfheader.split("*+*+*");
        var allocationKey   = idbrfheader[0];
        var brfh_id         = idbrfheader[1];
        var bma_id          = idbrfheader[2];
        var bma_totalAmount = idbrfheader[3];
        var bma_description = idbrfheader[4];
        var requestnumber   = idbrfheader[5];
        var brfh_purpose    = idbrfheader[6];
        var brfh_supplier   = idbrfheader[7];
        var mby_particular  = idbrfheader[8];
        var brfh_status     = idbrfheader[9];
        var brfheaderTotal  = idbrfheader[10];

        if(allocationKey === "edit"){

            $('#bma_id').html(bma_id);
            $('#brfh_id').html(brfh_id);
            $('#brfh_bmaID').val(bma_description);
            $('#brfh_purpose').val(brfh_purpose);
            $('#brfh_mbyID').val(mby_particular);
            $('#brfh_supplier').val(brfh_supplier);
            $('#brfh_status').html(brfh_status);
            // $('#brfheaderTotal').html(brfheaderTotal);
            document.getElementById("brfh_bmaID").disabled = true;
            $('#idmodalApprovedAllocationHeaderTitle').html('Requset From #'+requestnumber);
            $('#idmodalApprovedAllocationHeader').modal('show');

        }else if(allocationKey === "details"){

            $('#bma_id').html(bma_id);
            $('#brfh_id').html(brfh_id);
            $('#bma_idTotal').html(bma_totalAmount);
            // $('#brfheaderTotal').html(brfheaderTotal);
            $('#brfh_status').html(brfh_status);
            $('#getrfheaderInformation').html(bma_description+' Remaining Budget');
            tablelistofItemRequest();
            idgetRemainingApprovedBudget();


        }else if(allocationKey === "cancel"){

            $('#idErrorMessage').html('Data-Relation : Already Remove!');
            $('#idErrorModal').modal('show');
            ErrorTimer = 0;


        }else if(allocationKey === "publish" || allocationKey === "disapproved" || allocationKey === "approved"){
            
            $('#idErrorMessage').html('Data-Relation : '+allocationKey);
            $('#idErrorModal').modal('show');
            ErrorTimer = 0;
                
        }

    });

    function idgetRemainingApprovedBudget() {
        
        var bma_id      = $('#bma_id').html();
        var bma_idTotal = $('#bma_idTotal').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyRequestForm.php',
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
                url:    '../assets/hris.php/core_budget_monthlyRequestForm.php',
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

            $('#idErrorMessage').html('Data-Relation : No Available Summary Report!');
            $('#idErrorModal').modal('show');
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

            $('#idErrorMessage').html('Data-Relation : Empty fields not allowed!');
            $('#idErrorModal').modal('show');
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
            url:    '../assets/hris.php/core_budget_monthlyRequestForm.php',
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
                    idrequestformlist();
                    tablelistofItemRequest();

                }else if(data === "duplicate"){

                    $('#idErrorMessage').html('Data-Relation : Duplicate not allowed!');
                    $('#idErrorModal').modal('show');
                    ErrorTimer = 0;

                }else if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Altered');
                    $('#dataloading').modal('show');
                    $('#idmodalApprovedAllocationHeader').modal('hide');
                    idrequestformlist();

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

            $('#idErrorMessage').html('Data-Relation : Please select Request Form to entry new item request!');
            $('#idErrorModal').modal('show');
            ErrorTimer = 0;

        }else if(brfh_status === "pending" || brfh_status === "alter"){

            $('#brfi_status').val('active');
            $('#brfi_id').html('0');
            $('#modalrequestformnewItemTitle').html("New Request Item");
            $('#modalrequestformnewItem').modal('show');

        }else if(remainingTotalRFTemp < 0){

            $('#idErrorMessage').html('Data-Relation : Sorry, Insufficient Budget Allocation!');
            $('#idErrorModal').modal('show');
            ErrorTimer = 0;

        }else{

            $('#idErrorMessage').html('Data-Relation : Sorry RF status is already '+brfh_status+'!');
            $('#idErrorModal').modal('show');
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

            $('#idErrorMessage').html('Data-Relation : Empty fields not allowed!');
            $('#idErrorModal').modal('show');
            ErrorTimer = 0;

        }else if(remainingTotalRFTemp < rfbudgetTotalTemp){

            $('#idErrorMessage').html('Data-Relation : Sorry, Insufficient Budget Allocation!');
            $('#idErrorModal').modal('show');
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
            url:    '../assets/hris.php/core_budget_monthlyRequestForm.php',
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
                    idrequestformlist();

                }else if(data === "duplicate"){

                    $('#idErrorMessage').html('Data-Relation : Duplicate not allowed!');
                    $('#idErrorModal').modal('show');
                    ErrorTimer = 0;

                }else if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Altered');
                    $('#dataloading').modal('show');
                    $('#idmodalApprovedAllocationHeader').modal('hide');
                    idrequestformlist();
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
            url:    '../assets/hris.php/core_budget_monthlyRequestForm.php',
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
            idrequestformlist();
            idpreviousbudgetcategorylist();

        }
            
    });


    


    


    


    $('#idmodalApprovedAllocationHeaderConfirmationRemoveEvent').on('click',function(){

        var bma_id = $('#idmodalApprovedAllocationHeaderConfirmationRemoveID').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyRequestForm.php',
            data:{  master_key:"idmodalApprovedAllocationHeaderConfirmationRemoveEvent", bma_id:bma_id },
            success: function(data) {
                // alert(data);
                // console.log(data);
                $('#dataloadingTitle').html(data);
                $('#dataloading').modal('show');
                $('#idmodalApprovedAllocationHeaderConfirmationRemove').modal('hide');
                idbudgetcategorylist();
                idrequestformlist();
            }
        });

    });


    $('#idBudgetPrint').on('click',function(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyRequestForm.php',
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
            url:    '../assets/hris.php/core_budget_monthlyRequestForm.php',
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
        var allocationKey   = idballocation[0];
        var bma_id          = idballocation[1];
        var mby_particular  = idballocation[2];
        var bma_description = idballocation[3];
        var bma_quantity    = idballocation[4];
        var bma_unitprice   = idballocation[5];
        var bma_total       = idballocation[6];
        var mbc_particular  = idballocation[7];
        // var checkerentry    = idballocation[8];

        if(allocationKey === "allowed"){

            $('#bma_id').html(bma_id);
            $('#bma_mbyID').val(mby_particular);
            $('#bma_description').val(bma_description);
            $('#bma_quantity').val(bma_quantity);
            $('#bma_unitprice').val(bma_unitprice);
            $('#bma_total').val(bma_total);
            $('#modalbudgetallocationTitle').html("Category : "+mbc_particular);
            $('#bmaregstatus').html('previous');
            $('#modalbudgetallocation').modal('show');

        }else if(allocationKey === "cutoff"){

            $('#idErrorMessage').html('Data-Relation : Already Cut-off!');
            $('#idErrorModal').modal('show');
            ErrorTimer = 0;
            
        }

    });




});