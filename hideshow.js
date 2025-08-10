$(document).ready(function () {
        $('input[name="Faculty"]').change(function(){
            if ($(this).val() === 'BBS') {
                $('#sem').addClass('hidden');
                $('#yr').removeClass('hidden');
            } else {
                $('#sem').removeClass('hidden');
                $('#yr').addClass('hidden');
            }
        });
    });