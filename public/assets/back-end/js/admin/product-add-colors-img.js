"use strict";

function colorWiseImageFunctionality(t) {
    let colors = t.val() || [];
    let colorImageSection = $('#color-wise-image-section');

    colorImageSection.children('[data-color-code]').each(function () {
        if (!colors.includes($(this).attr('data-color-code'))) {
            $(this).remove();
        }
    });

    $.each(colors, function (key, value) {
        let existingColorImage = colorImageSection.children('[data-color-code]').filter(function () {
            return $(this).attr('data-color-code') === value;
        });

        if (existingColorImage.length > 0) {
            return;
        }

        let value_id = value.replace('#', '');
        let color = "color_image_" + value_id;

        let generateHtml = `<div data-color-code="${value}">
                            <div class="custom_upload_input relative flex aspect-square items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900/40">
                                <input type="file" name="` + color + `" class="custom-upload-input-file action-upload-color-image absolute inset-0 z-20 size-full cursor-pointer opacity-0" id="color-img-upload-` + value_id + `" data-index="1" data-imgpreview="additional_Image_${value_id}"
                                    accept=".jpg,.webp,.png,.jpeg,.gif,.bmp,.tif,.tiff,image/*" required>

                                <label for="color-img-upload-` + value_id + `" class="absolute right-3 top-3 z-30 size-7 rounded-full border-2 border-white shadow" style="background: ${value}"></label>
                                <img id="additional_Image_${value_id}" alt="" class="z-10 hidden size-full object-cover" src="">
                                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center gap-3 text-slate-400">
                                    <img alt="" src="`+ elementImagePathOfProductUploadIconByID +`" class="size-14 opacity-80">
                                    <span class="text-sm font-semibold">`+ messageUploadImage +`</span>
                                </div>
                            </div>
                        </div>`;

        colorImageSection.append(generateHtml);
    });
}

$('#color-wise-image-section').on('change', '.action-upload-color-image', function () {
    uploadColorImage(this);
});
