$(document).ready(function () {
    $('.num-order').change(function () {
        let num_order = $(this).val();
        let id = $(this).attr('data-id');

        let data = { num_order: num_order, id: id }
       
        $.ajax({
            type: "post",
            url: "?mod=cart&act=update_ajax",
            data: data,
            dataType: "json",
            success: function (data) {
                $('.sub_price-'+id).text(data.sub_price);
                $('p#total-price span').text(data.total_price);
                $('#num').text(data.total_quantity);
            }
        });
    })
});