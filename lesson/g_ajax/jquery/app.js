$(document).ready(function () {
    $('#num_order').change(function(){
        let num_order = $(this).val();
        let price = $('.price').text();
        let data = {num_order:num_order,price:price};
        // console.log(data);
        $.ajax({
        type: "post",
        url: "process.php",
        data: data,
        dataType: "json",
        success: function (data) {
            // Xử lý dữ liệu trả về
            $('.total_price').text(data.total_price);
        }
    });
    });
    
});