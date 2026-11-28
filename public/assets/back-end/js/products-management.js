"use strict";

let getYesWord = $('#message-yes-word').data('text');
let getCancelWord = $('#message-cancel-word').data('text');
let messageAreYouSureDeleteThis = $('#message-are-you-sure-delete-this').data('text');
let messageYouWillNotAbleRevertThis = $('#message-you-will-not-be-able-to-revert-this').data('text');

$('.attribute-delete-button').on('click', function () {
    let attributeId = $(this).attr("id");
    Swal.fire({
        title: messageAreYouSureDeleteThis,
        text: messageYouWillNotAbleRevertThis,
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: getYesWord,
        cancelButtonText: getCancelWord,
        type: 'warning',
        reverseButtons: true
    }).then((result) => {
        if (result.value) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                }
            });
            $.ajax({
                url: $('#route-admin-attribute-delete').data('url'),
                method: 'POST',
                data: {id: attributeId},
                success: function (response) {
                    toastr.success(response.message);
                    location.reload();
                }
            });
        }
    })
})


$(document).on('click', '.swal-confirm-submit', function (event) {
    event.preventDefault();

    const button = this;
    const form = button.closest('form');

    Swal.fire({
        title: button.dataset.swalTitle,
        text: button.dataset.swalText,
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#64748b',
        cancelButtonText: button.dataset.swalCancel,
        confirmButtonText: button.dataset.swalConfirm,
        reverseButtons: true
    }).then(function (result) {
        if (result.value) {
            form.submit();
        }
    });
});

$(document).on('click', '.swal-ajax-delete', function (event) {
    event.preventDefault();

    const button = this;

    Swal.fire({
        title: button.dataset.swalTitle,
        text: button.dataset.swalText,
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#64748b',
        cancelButtonText: button.dataset.swalCancel,
        confirmButtonText: button.dataset.swalConfirm,
        reverseButtons: true
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: button.dataset.url,
                method: button.dataset.method || 'POST',
                data: {
                    id: button.dataset.id
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                dataType: 'json',

                success: function (response) {
                    if (response.message) {
                        toastr.success(response.message);

                        setTimeout(function () {
                            window.location.reload();
                        }, 1500);
                    } else {
                        toastr.error(button.dataset.errorMessage);
                    }
                },

                error: function (xhr) {
                    const message = xhr.responseJSON?.message;

                    toastr.error(
                        typeof message === 'string' && message.trim()
                            ? message
                            : button.dataset.errorMessage
                    );
                }
            });
        }
    });
});



// $('.brand-delete-button').on('click', function () {
//     let brandId = $(this).attr("id");
//     Swal.fire({
//         title: messageAreYouSureDeleteThis,
//         text: messageYouWillNotAbleRevertThis,
//         type: 'warning',
//         showCancelButton: true,
//         confirmButtonColor: '#3085d6',
//         cancelButtonColor: '#d33',
//         confirmButtonText: getYesWord,
//         cancelButtonText: getCancelWord,
//         reverseButtons: true
//     }).then((result) => {
//         if (result.value) {
//             $.ajaxSetup({
//                 headers: {
//                     'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
//                 }
//             });
//             $.ajax({
//                 url: $('#route-admin-brand-delete').data('url'),
//                 method: 'POST',
//                 data: {id: brandId},
//                 dataType: 'json',
//                 success: function (response) {
//                     const successMessage = typeof response?.message === 'string'
//                         ? response.message.trim()
//                         : '';

//                     if (!successMessage) {
//                         console.error('Brand delete response did not include a success message.', response);
//                         toastr.error($('#route-admin-brand-delete').data('error-message'));
//                         return;
//                     }

//                     toastr.success(successMessage);
//                     window.setTimeout(function () {
//                         window.location.reload();
//                     }, 1500);
//                 },
//                 error: function (xhr) {
//                     console.error('Brand delete request failed.', xhr);
//                     const responseMessage = xhr.responseJSON?.message;
//                     const errorMessage = typeof responseMessage === 'string' && responseMessage.trim()
//                         ? responseMessage
//                         : $('#route-admin-brand-delete').data('error-message');

//                     toastr.error(errorMessage);
//                 }
//             });
//         }
//     })
// });

$('.category-delete-button').on('click', function () {
    let categoryId = $(this).attr("id");
    Swal.fire({
        title: messageAreYouSureDeleteThis,
        text: messageYouWillNotAbleRevertThis,
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: getYesWord,
        cancelButtonText: getCancelWord,
        reverseButtons: true
    }).then((result) => {
        if (result.value) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                }
            });
            $.ajax({
                url: $('#route-admin-category-delete').data('url'),
                method: 'POST',
                data: {id: categoryId},
                success: function (response) {
                    toastr.success(response.message);
                    location.reload();
                }
            });
        }
    })
});

$('.action-get-sub-category-onchange').on('change', function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
        }
    });
    $.ajax({
        type: 'POST',
        url: $(this).data('route'),
        data: {
            id: $(this).val()
        },
        success: function (response) {
            $("#parent_id").html(response.html);
        }
    });
});
