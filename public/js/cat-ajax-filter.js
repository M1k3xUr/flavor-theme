jQuery(function($){

    $('.filter-btn').on('click', function(){

        $('.filter-btn').removeClass('active');
        $(this).addClass('active');

        let catID = $(this).data('cat');

        $.ajax({
            url: catajaxfilter.ajaxurl,
            type: 'POST',
            data: {
                action: 'filter_posts',
                category: catID
            },
            beforeSend: function() {
                $('#post-container').html('<p>Loading...</p>');
            },
            success: function(response) {
                $('#post-container').html(response);
            }
        });

    });

});
