"use strict";

let elementProductTypeByID = $('#product_type');
let elementDigitalProductTypeByID = $('#digital_product_type');
let elementProductColorSwitcherByID = $('#product-color-switcher');
let elementImagePathOfProductUploadIconByID = $('#image-path-of-product-upload-icon').data('path');
let messageEnterChoiceValues = $('#message-enter-choice-values').data('text');
let messageUploadImage = $('#message-upload-image').data('text');
let messageFileSizeTooBig = $('#message-file-size-too-big').data('text');
let messagePleaseOnlyInputPNGOrJPG = $('#message-please-only-input-png-or-jpg').data('text');
let messageAreYouSure = $('#message-are-you-sure').data('text');
let messageYesWord = $('#message-yes-word').data('text');
let messageNoWord = $('#message-no-word').data('text');
let messageWantAddOrUpdateThisProduct = $('#message-want-to-add-or-update-this-product').data('text');
let getSystemCurrencyCode = $('#system-currency-code').data('value');
let activeVariationPicker = null;

const variationPickerConfig = {
    color: {
        select: '#colors-selector',
        root: '#color-picker',
        trigger: '#color-picker-trigger',
        dropdown: '#color-picker-dropdown',
        options: '#color-picker-options',
        placeholder: '#color-picker-placeholder',
        selections: '#color-picker-selections',
        chevron: '#color-picker-chevron',
        showSwatches: true,
    },
    attribute: {
        select: '#choice_attributes',
        root: '#attribute-picker',
        trigger: '#attribute-picker-trigger',
        dropdown: '#attribute-picker-dropdown',
        options: '#attribute-picker-options',
        placeholder: '#attribute-picker-placeholder',
        selections: '#attribute-picker-selections',
        chevron: '#attribute-picker-chevron',
        showSwatches: false,
    },
};

$(function () {
    getProductTypeFunctionality();
    getDigitalProductTypeFunctionality();

    $.each(variationPickerConfig, function (pickerName, config) {
        $(config.trigger).on('click', function () {
            toggleVariationPicker(pickerName, $(config.dropdown).hasClass('hidden'));
        });

        $(config.options).on('click', '.variation-picker-option', function () {
            const selectedValues = $(config.select).val() || [];
            const value = $(this).attr('data-value');
            const nextSelectedValues = selectedValues.includes(value)
                ? selectedValues.filter((selectedValue) => selectedValue !== value)
                : [...selectedValues, value];

            $(config.select).val(nextSelectedValues).trigger('change');
        });

        $(config.root).on('keydown', function (event) {
            if (event.key === 'Escape') {
                toggleVariationPicker(pickerName, false);
                $(config.trigger).trigger('focus');
            }
        });
    });

    $(document).on('click', function (event) {
        if (activeVariationPicker && !$(event.target).closest('.variation-picker').length) {
            toggleVariationPicker(activeVariationPicker, false);
        }
    });

    renderVariationPicker('color');
    renderVariationPicker('attribute');
    syncColorVariationUI();

    let additionalImageSection = document.querySelector('#additional_Image_Section.product-edit-image-scroll');
    if (additionalImageSection) {
        let additionalImageSectionObserver = new MutationObserver(function () {
            window.requestAnimationFrame(syncAdditionalImageScroll);
        });

        additionalImageSectionObserver.observe(additionalImageSection, { childList: true });
        window.addEventListener('resize', syncAdditionalImageScroll);
    }
});

function toggleVariationPicker(pickerName, isOpen) {
    let config = variationPickerConfig[pickerName];

    if ($(config.trigger).prop('disabled') && isOpen) {
        return;
    }

    if (isOpen && activeVariationPicker && activeVariationPicker !== pickerName) {
        toggleVariationPicker(activeVariationPicker, false);
    }

    $(config.dropdown).toggleClass('hidden', !isOpen);
    $(config.trigger).attr('aria-expanded', String(isOpen));
    $(config.chevron).toggleClass('rotate-180', isOpen);

    if (isOpen) {
        activeVariationPicker = pickerName;
    } else if (activeVariationPicker === pickerName) {
        activeVariationPicker = null;
    }

    $('#variation-picker-backdrop').toggleClass('hidden', activeVariationPicker === null);
    $('#color-picker').closest('section')
        .toggleClass('z-20', activeVariationPicker === null)
        .toggleClass('z-[100]', activeVariationPicker !== null);
}

function renderVariationPicker(pickerName) {
    let config = variationPickerConfig[pickerName];
    let select = $(config.select);
    let selectedValues = select.val() || [];
    let selectedValueSet = new Set(selectedValues);
    let selections = $(config.selections);

    $(config.placeholder).toggleClass('hidden', selectedValues.length > 0);
    selections.empty();

    $(`${config.options} .variation-picker-option`).each(function () {
        let option = $(this);
        let isSelected = selectedValueSet.has(option.attr('data-value'));

        option.attr('aria-selected', String(isSelected));
        option.find('.variation-picker-check')
            .toggleClass('hidden', !isSelected)
            .toggleClass('flex', isSelected);
    });

    selectedValues.forEach(function (value) {
        let option = select.find('option').filter(function () {
            return this.value === value;
        }).first();

        if (option.length === 0) {
            return;
        }

        let colorChip = $('<span>', {
            class: 'inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-blue-100 bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 dark:border-blue-500/30 dark:bg-blue-500/10 dark:text-blue-200',
        });

        if (config.showSwatches) {
            let colorSwatch = $('<span>', {
                class: 'size-3 shrink-0 rounded-full border border-slate-300 dark:border-slate-600',
            }).css('background-color', value);

            colorChip.append(colorSwatch);
        }

        colorChip.append(document.createTextNode(option.text().trim()));
        selections.append(colorChip);
    });
}

function syncAdditionalImageScroll() {
    let imageSection = document.querySelector('#additional_Image_Section.product-edit-image-scroll');

    if (!imageSection) {
        return;
    }

    let imageItems = imageSection.children;

    if (imageItems.length <= 3) {
        imageSection.style.maxHeight = '';
        imageSection.classList.remove('overflow-y-auto');
        return;
    }

    let thirdImage = imageItems[2];
    let imageSectionTop = imageSection.getBoundingClientRect().top;
    let thirdImageBottom = thirdImage.getBoundingClientRect().bottom;
    let maxHeight = Math.ceil(thirdImageBottom - imageSectionTop + imageSection.scrollTop);

    if (maxHeight > 0) {
        imageSection.style.maxHeight = `${maxHeight}px`;
        imageSection.classList.add('overflow-y-auto');
    }
}

function syncColorVariationUI() {
    let isColorEnabled = elementProductColorSwitcherByID.prop('checked');
    let colorsSelector = $('#colors-selector');

    colorsSelector.prop('disabled', !isColorEnabled);
    $('#color-picker').toggleClass('hidden', !isColorEnabled);
    $('#color-picker-trigger').prop('disabled', !isColorEnabled);

    if (!isColorEnabled) {
        toggleVariationPicker('color', false);
    }

    renderVariationPicker('color');
    $('.color_image_column').toggleClass('hidden', !isColorEnabled);
    $('.additional_image_column')
        .toggleClass('md:col-span-9', !isColorEnabled)
        .toggleClass('md:col-span-12', isColorEnabled);

    if (isColorEnabled) {
        colorWiseImageFunctionality(colorsSelector);
    } else {
        $('#color-wise-image-section').empty();
    }

    syncAdditionalImageScroll();
}

function getProductTypeFunctionality() {
    let productType = elementProductTypeByID.val();
    if (productType && productType.toString() === 'physical') {
        $('#digital_product_type_show').hide();
        $('#digital_file_ready_show').hide();
        $('.physical_product_show').show();
        elementDigitalProductTypeByID.val($('#digital_product_type option:first').val());
        $('#digital_file_ready').val('');
    } else if (productType && productType.toString() === 'digital') {
        $('#digital_product_type_show').show();
        $('.physical_product_show').hide();
    }
}

function getDigitalProductTypeFunctionality() {
    let digitalProductType = elementDigitalProductTypeByID.val();
    if (digitalProductType && digitalProductType.toString() === 'ready_product') {
        $('#digital_file_ready_show').show();
    } else if (digitalProductType && digitalProductType.toString() === 'ready_after_sell') {
        $('#digital_file_ready_show').hide();
        $("#digital_file_ready").val('');
    }
}

elementProductTypeByID.on('change', () => getProductTypeFunctionality())
elementDigitalProductTypeByID.on('change', () => getDigitalProductTypeFunctionality())

elementProductColorSwitcherByID.on('change', syncColorVariationUI);

$('#choice_attributes').on('change', function () {

    let colors = $('#colors-selector').val() || [];
    let choiceAttributes = $('#choice_attributes').val() || [];
    if (colors.length === 0 && choiceAttributes.length === 0 || (!$('#product-color-switcher').prop('checked') && choiceAttributes.length === 0)) {
        $('#sku_combination').empty().html('');
    }

    $('#customer_choice_options').empty().html('');
    $.each($("#choice_attributes option:selected"), function () {
        addMoreCustomerChoiceOption($(this).val(), $(this).text());
    });
    renderVariationPicker('attribute');
})

$('#colors-selector').on('change', function () {
    getUpdateSKUFunctionality();
    syncColorVariationUI();
})

$('input[name="unit_price"]').on('keyup', function () {
    let productType = elementProductTypeByID.val();
    if (productType && productType.toString() === 'physical') {
        getUpdateSKUFunctionality();
    }
})

function getUpdateSKUFunctionality() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
        }
    });

    $.ajax({
        type: "POST",
        url: $('#route-admin-products-sku-combination').data('url'),
        data: $('#product_form').serialize(),
        success: function (data) {
            $('#sku_combination').html(data.view);
            updateProductQuantity();
            updateProductQuantityByKeyUp()
            $('#quantity').toggle($('#sku_combination input[name^="qty_"]').length <= 1);
        },
        error: function (xhr, status, error) {
            console.error('Unable to load SKU combinations:', status, error, xhr.responseText);
            toastr.error($('#message-sku-combination-error').data('text'), {
                CloseButton: true,
                ProgressBar: true,
            });
        }
    });
}

$('#discount_type').on('change', function () {
    if ($(this).val().toString() === 'flat') {
        $('.discount_amount_symbol').html(`(`+ getSystemCurrencyCode +`)`).fadeIn();
    } else {
        $('.discount_amount_symbol').html("(%)").fadeIn();
    }
})

$(document).on('change', '.custom-upload-input-file', function () {
    if (this.files.length > 0) {
        $(this).closest('.custom_upload_input').find('.delete_file_input').removeClass('hidden');
    }
});

$(document).on('change', '.action-add-more-image', function () {
    addMoreImage(this, $(this).data('target-section'))
});

$(document).on('click', '.delete_file_input', function () {
    let uploadField = $(this).closest('.custom_upload_input');

    if ($(this).hasClass('delete_file_input_section')) {
        uploadField.parent().remove();
        return;
    }

    uploadField.find('input[type="file"]').val('');
    uploadField.find('img').addClass('hidden').attr('src', '');
    $(this).addClass('hidden');
});

function addMoreImage(thisData, targetSection) {
    let $fileInputs = $(targetSection + " input[type='file']");
    let nonEmptyCount = 0;
    $fileInputs.each(function () {
        if (parseFloat($(this).prop('files').length) === 0) {
            nonEmptyCount++;
        }
    });

    uploadColorImage(thisData)

    if (nonEmptyCount === 0) {

        let datasetIndex = parseInt(thisData.dataset.index, 10) + 1;

        let newHtmlData = `<div>
                        <div class="custom_upload_input relative flex aspect-square items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900/40">
                            <input type="file" name="${thisData.name}" class="custom-upload-input-file action-add-more-image absolute inset-0 z-20 size-full cursor-pointer opacity-0" data-index="${datasetIndex}" data-imgpreview="additional_Image_${datasetIndex}"
                                accept=".jpg,.webp,.png,.jpeg,.gif,.bmp,.tif,.tiff,image/*" data-target-section="${targetSection}">

                            <span class="delete_file_input delete_file_input_section absolute right-3 top-3 z-30 hidden rounded-lg bg-rose-600 p-2 text-white">
                                <i class="tio-delete"></i>
                            </span>

                            <img alt="" id="additional_Image_${datasetIndex}" class="z-10 hidden size-full object-cover" src="">
                            <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center gap-3 text-slate-400">
                                <img src="`+ elementImagePathOfProductUploadIconByID +`" class="size-14 opacity-80" alt="">
                                <span class="text-sm font-semibold">`+ messageUploadImage +`</span>
                            </div>
                        </div>
                    </div>`;

        $(targetSection).append(newHtmlData);
    }

    $('.onerror-add-class-d-none').on('error', function () {
        $(this).addClass('d-none')
    })

    onErrorImage()
}

$(function () {
    $("#coba").spartanMultiImagePicker({
        fieldName: 'images[]',
        maxCount: 15,
        rowHeight: 'auto',
        groupClassName: 'col-6 col-md-4 col-lg-3 col-xl-2',
        maxFileSize: '',
        placeholderImage: {
            image: $('#image-path-of-product-upload-icon-two').data('path'),
            width: '100%',
        },
        dropFileLabel: "Drop Here",
        onAddRow: function (index, file) {

        },
        onRenderedPreview: function (index) {

        },
        onRemoveRow: function (index) {

        },
        onExtensionErr: function () {
            toastr.error(messagePleaseOnlyInputPNGOrJPG, {
                CloseButton: true,
                ProgressBar: true
            });
        },
        onSizeErr: function () {
            toastr.error(messageFileSizeTooBig, {
                CloseButton: true,
                ProgressBar: true
            });
        }
    });
});


function addMoreCustomerChoiceOption(index, name) {
    let nameSplit = name.split(' ').join('');
    let choiceOption = $('<div>');
    let choiceInput = $('<input>', {
        type: 'text',
        name: `choice_options_${index}[]`,
        class: 'w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-blue-400',
        placeholder: messageEnterChoiceValues,
    }).attr('data-role', 'tagsinput').on('change', getUpdateSKUFunctionality);

    choiceOption.append($('<input>', {
        type: 'hidden',
        name: 'choice_no[]',
        value: index,
    }));
    choiceOption.append($('<label>', {
        class: 'mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300',
        text: nameSplit,
    }));
    choiceOption.append($('<input>', {
        type: 'hidden',
        name: 'choice[]',
        value: nameSplit,
    }));
    choiceOption.append(choiceInput);

    $('#customer_choice_options').append(choiceOption);
    $("input[data-role=tagsinput], select[multiple][data-role=tagsinput]").tagsinput();
}

$('.onerror-add-class-d-none').on('error', function () {
    $(this).addClass('d-none')
})

function uploadColorImage(thisData = null) {
    if (thisData && thisData.files && thisData.files[0]) {
        document.getElementById(thisData.dataset.imgpreview).setAttribute("src", window.URL.createObjectURL(thisData.files[0]));
        document.getElementById(thisData.dataset.imgpreview).classList.remove('hidden');
    }
}

$('.action-upload-color-image').on('change', function () {
    uploadColorImage(this)
})

$('.textarea').ckeditor({
    contentsLangDirection: $('#system-session-direction').data('value'),
});

$('.product-add-requirements-check').on('click', function () {
    getProductAddRequirementsCheck()
})

$('.action-onclick-generate-number').on('click', function () {
    let getElement = $(this).data('input');
    $(getElement).val(Math.floor(Math.random() * 90000) + 100000);
})

function getProductAddRequirementsCheck() {
    Swal.fire({
        title: messageAreYouSure,
        text: messageWantAddOrUpdateThisProduct,
        type: 'warning',
        showCancelButton: true,
        cancelButtonColor: 'default',
        confirmButtonColor: '#377dff',
        cancelButtonText: messageNoWord,
        confirmButtonText: messageYesWord,
        reverseButtons: true
    }).then((result) => {
        if (result.value) {
            let discountValue = parseFloat($('#discount').val());
            let submitStatus = 1;
            $(".variation-price-input").each(function () {
                let variationPrice = parseFloat($(this).val());
                if (variationPrice < discountValue) {
                    toastr.error($('#message-discount-will-not-larger-then-variant-price').data('text'));
                    submitStatus = 0;
                    return false;
                }
            });

            if (submitStatus === 1) {
                for (let instance in CKEDITOR.instances) {
                    CKEDITOR.instances[instance].updateElement();
                }
                let formData = new FormData(document.getElementById('product_form'));
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    }
                });
                $.post({
                    url: $('#product_form').attr('action'),
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (data) {
                        if (data.errors) {
                            for (let i = 0; i < data.errors.length; i++) {
                                toastr.error(data.errors[i].message, {
                                    CloseButton: true,
                                    ProgressBar: true
                                });
                            }
                        } else {
                            toastr.success($('#message-product-added-successfully').data('text'), {
                                CloseButton: true,
                                ProgressBar: true
                            });
                            $('#product_form').submit();
                        }
                    }
                });
            }

        }
    })
}

