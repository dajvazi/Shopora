$(function(){

    alertify.set('notifier','position', 'top-right');

    $(document).off('click', '.addToWishlistBtn').on('click', '.addToWishlistBtn', function(e){
        e.preventDefault();
        var prod_id = $(this).val();
        $.ajax({
            method: "POST",
            url: "functions/handlewishlist.php",
            data: { "prod_id": prod_id, "scope": "add" },
            success: function(response){ alertify.success(response); },
            error: function(){ alertify.error("Something went wrong!"); }
        });
    });

    $(document).off('click', '.addToCartBtn').on('click', '.addToCartBtn', function(e){
    e.preventDefault();
    var prod_id = $(this).val();
    var qty = parseInt($(this).closest('.col-lg-7').find('.inputQty').val()) || 0;

    if(qty == 0){
        alertify.warning("There's no products left in stock!");
    }else{
        $.ajax({
            method: "POST",
            url: "functions/handlecart.php",
            data: { prod_id: prod_id, inputQty: qty, scope: "add" },
            success: function(response){ alertify.success(response); },
            error: function(){ alertify.error("Something went wrong!"); }
        });
    }
});


    $(document).off('change', '.qty-input').on('change', '.qty-input', function(){
        var cart_id = $(this).data('cart-id');
        var product_id = $(this).data('product-id');
        var qty = $(this).val();
    
        $.ajax({
            url: '/phpecom/functions/code.php',
            method: 'POST',
            data: { cart_id: cart_id, product_id: product_id, qty: qty, action: 'update_qty' },
            success: function(response){ 
                alertify.success(response); 
            },
            error: function(){ 
                alertify.error("Something went wrong!"); 
            }
        });
    });

    $(document).off('click', '.delete-btn').on('click', '.delete-btn', function(){
        var cart_id = $(this).data('cart-id');
        if(confirm('Are you sure you want to delete this product?')){
            $.ajax({
                url: '/phpecom/functions/code.php',
                method: 'POST',
                data: { cart_id: cart_id, action: 'delete' },
                success: function(response){
                    alertify.success(response);
                    $('#cart-row-' + cart_id).fadeOut(500, function(){ $(this).remove(); });
                },
                error: function(){ alertify.error("Something went wrong!"); }
            });
        }
    });

    $(document).on('click', '.wishlistDeleteBtn', function(e){
        e.preventDefault();
        var wishlist_id = $(this).data('wishlist-id');
        $.ajax({
            method: 'POST',
            url: 'functions/code.php',
            data: { "wishlist_id": wishlist_id, "action": 'delete_wishlist' },
            success: function(response){
                alertify.success(response);
                $('#wishlist-card-' + wishlist_id).fadeOut(500, function(){ $(this).remove(); });
            },
            error: function(){ alertify.error("Something went wrong!"); }
        });
    });

    function updateGrandTotal(){
        let grand_total = 0;
        $('.total-price').each(function(){
            let val = parseFloat($(this).text());
            if(!isNaN(val)) grand_total += val;
        });
        $('#grand-total').text(grand_total + '$');
    }

    
    $('#search').on('keyup', function() {
        var query = $(this).val().trim();

        if (query.length > 1) {
            $.ajax({
                url: 'functions/search_action.php',
                method: 'POST',
                data: { query: query },
                success: function(data) {
                    $('#searchResults').html(data).show();
                },
                error: function() {
                    $('#searchResults').html('<div class="text-danger p-2">Gabim gjatë kërkimit</div>').show();
                }
            });
        } else {
            $('#searchResults').hide().html('');
        }
    });

    $(document).click(function(e) {
        if (!$(e.target).closest('#search, #searchResults').length) {
            $('#searchResults').hide();
        }
    });


});
