jQuery(document).ready(function($){
    $('#searchform').on('submit', function(e){
        e.preventDefault();
        var searchVal = $('#search-input').val();

        $.ajax({
            url: flavor_ajax_object.ajaxurl,
            type: 'POST',
            data: {
                action: 'flavor_ajax_search_posts',
                search: searchVal
            },
            success: function(response){
                $('#post-container').html(response);
            },
        });
    });

    // Reset post container when search input is cleared
    $('#reset-search').on('click', function(){
        $('#search-input').val('');
        $.ajax({
            url: flavor_ajax_object.ajaxurl,
            type: 'POST',
            data: {
                action: 'flavor_ajax_search_posts',
                search: ''
            },
            success: function(response){
                $('#post-container').html(response);
            },
        });
    });
});