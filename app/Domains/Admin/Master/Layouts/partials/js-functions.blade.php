<script>
    function btnloader(type='show') {
        if(type === 'show'){
            $("button[type='submit']").attr('disabled', true);
            $('.btn_loader').removeClass('d-none');
        } else {
            $("button[type='submit']").attr('disabled', false);
            $('.btn_loader').addClass('d-none');
        }
    }

    function pageLoader(type='show', isForm=false){
        if(type === 'show'){
            $('.loader-div').show();
            if(isForm){
                $("button[type='submit']").attr('disabled', true);
            }
        } else {
            $('.loader-div').hide();
            if(isForm){
                $("button[type='submit']").attr('disabled', false);
            }
        }
    }
</script>