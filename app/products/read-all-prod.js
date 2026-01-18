$(document).ready(function(){
    // when a 'read products' button was clicked
    $(document).on('click', '.read-product-button', function(){
        showProductsFirstPage();
    });
    
    // when a 'page' button was clicked
    $(document).on('click', '.pagination li', function(){
        // get json url
        var json_url=$(this).find('a').attr('data-page-product');
        // show list of products
        showProducts(json_url);
    });
});

function showProductsFirstPage(){
    var json_url="products/read-paging-prod.php";
    showProducts(json_url);
}

// function to show list of products
function showProducts(json_url){
    // get list of products from the API
    $.getJSON(json_url, function(data){
        // html for listing products
        readProductsTemplate(data, "");
        // chage page title
        changePageTitle("Read Products");
    });
}