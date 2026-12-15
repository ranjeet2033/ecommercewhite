@php
  $isEdit = isset($product) && $product;
  $initialVariantIdx = $isEdit ? $product->variants->count() : 0;
@endphp
@push('scripts')
<script>
$(document).ready(function() {
  // 1. Section Jump Pills active state + smooth scroll
  $('.jyc-jump-pill').on('click', function(e) {
    var targetId = $(this).attr('href');
    if (targetId && targetId.startsWith('#') && $(targetId).length) {
      e.preventDefault();
      $('.jyc-jump-pill').removeClass('active');
      $(this).addClass('active');
      var topOffset = $(targetId).offset().top - 86;
      window.scrollTo({ top: topOffset, behavior: 'smooth' });
    }
  });

  // Auto-open collapsed specs if HTML5 validation hits a field inside it
  $('#main-product-form').find('input, select, textarea').on('invalid', function() {
    var $collapse = $(this).closest('.collapse');
    if ($collapse.length && !$collapse.hasClass('show')) {
      $collapse.addClass('show');
    }
  });

  // 2. Store Section (Men/Women) -> Segmented Pill + Category Sync + Header & Live Card
  function syncSectionAndCategories() {
    var sec = $('#gender').val() || 'men';
    var isWomen = sec === 'women';

    $('.jyc-gender-btn').removeClass('active-men active-women');
    $('.jyc-gender-btn[data-gender-choice="' + sec + '"]').addClass(isWomen ? 'active-women' : 'active-men');

    $('#headerSectionBadge, #previewCardGender')
      .text(isWomen ? 'WOMEN SECTION' : 'MEN SECTION')
      .removeClass('bg-primary bg-danger')
      .addClass(isWomen ? 'bg-danger' : 'bg-primary');
    $('#previewCardGender').text(sec.toUpperCase());

    var $cat = $('#category_id');
    var curr = $cat.val();
    var validCurrent = false;
    $cat.find('option').each(function() {
      var og = $(this).data('gender');
      if (!og) { $(this).show().prop('disabled', false); return; }
      if (og === sec) {
        $(this).show().prop('disabled', false);
        if ($(this).val() === curr) validCurrent = true;
      } else {
        $(this).hide().prop('disabled', true);
      }
    });
    if (curr && !validCurrent) $cat.val('');

    updateLiveStudioPreview();
  }

  $('.jyc-gender-btn').on('click', function() {
    var choice = $(this).data('gender-choice');
    $('#gender').val(choice).trigger('change');
  });
  $('#gender').on('change', syncSectionAndCategories);
  syncSectionAndCategories();

  // 3. Live Pricing Summary, Discount Badge & Storefront Card Preview
  function updateLiveStudioPreview() {
    var title = ($('#name').val() || '').trim();
    $('#liveHeaderTitle').text(title || '{{ $isEdit ? addslashes($product->name) : "Add Streetwear Drop" }}');
    $('#previewCardTitle').text(title || 'New Streetwear Drop');

    var catText = $('#category_id option:selected').val() ? $('#category_id option:selected').text().replace(/\s*\((Men|Women)\)\s*$/i, '').trim() : '{{ addslashes($brand["name"]) }} Studio';
    var mat = ($('#material').val() || '').trim();
    $('#previewCardMeta').text(mat ? (catText + ' · ' + mat) : catText);

    var mrp = parseFloat($('#price').val());
    var sale = parseFloat($('#sale_price').val());
    var gst = $('#gst_rate').val() || '5';
    var $badge = $('#liveDiscountBadge');
    var $cardBadge = $('#previewCardBadge');
    var $cardPrice = $('#previewCardPrice');
    var $cardMrp = $('#previewCardMrp');

    $('#pricingSummaryGst').text(gst + '% GST');

    if (!isNaN(mrp) && mrp > 0 && !isNaN(sale) && sale > 0 && sale < mrp) {
      var pct = Math.round(((mrp - sale) / mrp) * 100);
      var save = (mrp - sale).toFixed(0);
      $badge.removeClass('bg-secondary bg-danger').addClass('bg-success text-white')
        .text(pct + '% OFF · Buyer Saves ₹' + save);
      $('#pricingSummaryFinal').text('₹' + Math.round(sale).toLocaleString('en-IN'));
      $('#pricingSummarySave').text('₹' + Math.round(mrp - sale).toLocaleString('en-IN'));
      $cardPrice.text('₹' + Math.round(sale).toLocaleString('en-IN'));
      $cardMrp.text('₹' + Math.round(mrp).toLocaleString('en-IN')).removeClass('d-none');
      $cardBadge.text(pct + '% OFF').removeClass('d-none');
    } else if (!isNaN(mrp) && !isNaN(sale) && sale > mrp) {
      $badge.removeClass('bg-success bg-secondary').addClass('bg-danger text-white')
        .text('Offer price cannot exceed MRP');
      $('#pricingSummaryFinal').text('₹' + Math.round(mrp).toLocaleString('en-IN'));
      $('#pricingSummarySave').text('₹0');
      $cardPrice.text('₹' + Math.round(mrp).toLocaleString('en-IN'));
      $cardMrp.addClass('d-none');
      $cardBadge.addClass('d-none');
    } else {
      var validMrp = !isNaN(mrp) && mrp > 0 ? Math.round(mrp) : 0;
      $badge.removeClass('bg-success bg-danger').addClass('bg-secondary text-white')
        .text('MRP Selling Price');
      $('#pricingSummaryFinal').text('₹' + validMrp.toLocaleString('en-IN'));
      $('#pricingSummarySave').text('₹0');
      $cardPrice.text('₹' + validMrp.toLocaleString('en-IN'));
      $cardMrp.addClass('d-none');
      $cardBadge.addClass('d-none');
    }

    // Live Google SERP Preview & Slug Hint
    var slugBase = title ? title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') : '{{ $isEdit && $product->slug ? $product->slug : "streetwear-drop" }}';
    $('#serpUrlPreview').text('https://{{ addslashes($brand["domain"]) }} › product › ' + slugBase);
    var metaTitle = ($('#meta_title').val() || '').trim();
    var metaDesc = ($('#meta_description').val() || '').trim();
    var summary = ($('#summary').val() || '').trim();
    $('#serpTitlePreview').text(metaTitle || (title ? title + ' — {{ addslashes($brand["name"]) }}' : 'Streetwear Drop — {{ addslashes($brand["name"]) }}'));
    $('#serpDescPreview').text(metaDesc || summary || '{{ addslashes($brand["description"]) }}');

    // Readiness checklist
    toggleReadiness('#chkTitle', title.length >= 3);
    toggleReadiness('#chkCategory', Boolean($('#category_id').val()));
    toggleReadiness('#chkPrice', !isNaN(mrp) && mrp > 0);
    toggleReadiness('#chkSizes', $('.size-chip-input:checked').length > 0 || $('input[name="custom_sizes_text"]').val().trim().length > 0);
  }

  function toggleReadiness(selector, ok) {
    var $el = $(selector);
    $el.toggleClass('is-ready', ok);
    $el.find('i')
      .toggleClass('fa-circle-check text-success', ok)
      .toggleClass('fa-circle-dot', !ok);
  }

  $('#name, #summary, #material, #price, #sale_price, #gst_rate, #category_id, #meta_title, #meta_description, input[name="custom_sizes_text"]').on('input change', updateLiveStudioPreview);
  $(document).on('change', '.size-chip-input', updateLiveStudioPreview);

  // 4. Quick-fill chips for Fabric & Vibe
  $(document).on('click', '.quick-fill-chip', function() {
    $($(this).data('target')).val($(this).data('value')).trigger('input');
  });

  // 5. Dynamic Variant Rows & Quick Matrix Generator
  var variantIndex = {{ $initialVariantIdx }};
  function appendVariantRow(color, size, fabric, sku, stock, price) {
    var row = `
      <tr id="variant-row-${variantIndex}">
        <td><input type="text" name="variants[${variantIndex}][color]" list="jycColorsList" class="form-control form-control-sm" value="${color}" required></td>
        <td><input type="text" name="variants[${variantIndex}][size]" class="form-control form-control-sm" value="${size}" required></td>
        <td><input type="text" name="variants[${variantIndex}][fabric]" class="form-control form-control-sm" value="${fabric}"></td>
        <td><input type="text" name="variants[${variantIndex}][sku]" class="form-control form-control-sm font-monospace" value="${sku}" placeholder="Auto SKU"></td>
        <td><input type="number" name="variants[${variantIndex}][stock]" class="form-control form-control-sm" value="${stock}" required min="0"></td>
        <td><input type="number" name="variants[${variantIndex}][price]" class="form-control form-control-sm" value="${price}" min="0" step="0.01" placeholder="Base MRP"></td>
        <td><button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle remove-variant" data-index="${variantIndex}"><i class="fas fa-trash"></i></button></td>
      </tr>
    `;
    $('#variants-table tbody').append(row);
    variantIndex++;
  }

  $('#add-variant-btn').on('click', function() {
    appendVariantRow($('#bulkVariantColor').val() || 'Black', 'L', $('#material').val() || '', '', $('#bulkVariantStock').val() || 15, '');
  });

  $('#generateVariantsBtn').on('click', function() {
    var color = ($('#bulkVariantColor').val() || 'Black').trim();
    var stock = $('#bulkVariantStock').val() || 15;
    var mat = $('#material').val() || '';
    var baseSku = ($('#sku').val() || '').trim();
    var checked = $('.size-chip-input:checked');
    if (checked.length === 0) {
      alert('Check at least one fit size chip above first.');
      return;
    }
    checked.each(function() {
      var sz = $(this).val();
      var skuVal = baseSku ? (baseSku + '-' + color.substring(0, 3).toUpperCase() + '-' + sz.replace(/\s+/g, '')) : '';
      appendVariantRow(color, sz, mat, skuVal, stock, '');
    });
  });

  $(document).on('click', '.remove-variant', function() {
    $('#variant-row-' + $(this).data('index')).remove();
  });

  // 6. Media Drag & Drop + Live Thumbnail Queue & Live Card Cover Sync
  var $dropzone = $('#mediaDropzone');
  $dropzone.on('dragover dragenter', function(e) {
    e.preventDefault();
    $dropzone.addClass('is-dragover');
  }).on('dragleave dragend drop', function(e) {
    e.preventDefault();
    $dropzone.removeClass('is-dragover');
  }).on('drop', function(e) {
    var dropped = e.originalEvent.dataTransfer ? e.originalEvent.dataTransfer.files : null;
    if (dropped && dropped.length > 0 && typeof DataTransfer !== 'undefined') {
      var dt = new DataTransfer();
      $.each(dropped, function(_, f) { dt.items.add(f); });
      $('#images')[0].files = dt.files;
      $('#images').trigger('change');
    }
  });

  $('#images').on('change', function(e) {
    var files = e.target.files;
    var $preview = $('#image-previews');
    var $wrap = $('#image-previews-wrap');
    $preview.empty();
    if (files && files.length > 0) {
      $wrap.removeClass('d-none');
      $.each(files, function(index, file) {
        var reader = new FileReader();
        reader.onload = function(ev) {
          var isFirst = index === 0 && !$('input[name="primary_image_choice"]:checked').length;
          if (isFirst || index === 0) {
            if (!$('input.existing-primary-radio:checked').length || isFirst) {
              $('#previewCardImg').attr('src', ev.target.result);
            }
          }
          $preview.append(`
            <div class="col-6 col-sm-4 col-md-3">
              <div class="card admin-media-card h-100 text-center overflow-hidden mb-0">
                <img src="${ev.target.result}" class="card-img-top" style="height: 155px; object-fit: cover; object-position: top center;" alt="Preview">
                <div class="card-body p-2">
                  <div class="form-check d-flex justify-content-center mb-1">
                    <input class="form-check-input me-1 new-primary-radio" type="radio" name="primary_image_choice" value="new_${index}" id="primary_new_${index}" data-src="${ev.target.result}" ${isFirst ? 'checked' : ''}>
                    <label class="form-check-label admin-accent-text small fw-bold" for="primary_new_${index}">Primary</label>
                  </div>
                  <div class="small text-truncate admin-hint" style="font-size:0.7rem;">${file.name}</div>
                </div>
              </div>
            </div>
          `);
        };
        reader.readAsDataURL(file);
      });
    } else if ({{ $isEdit ? 'true' : 'false' }}) {
      $wrap.addClass('d-none');
    }
  });

  $(document).on('change', 'input[name="primary_image_choice"]', function() {
    var src = $(this).data('src');
    if (src) $('#previewCardImg').attr('src', src);
  });

  // 7. SEO Live Counters
  function updateSeoCounters() {
    $('#metaTitleCount').text(($('#meta_title').val() || '').length + ' / 60 recommended');
    $('#metaDescCount').text(($('#meta_description').val() || '').length + ' / 160 recommended');
  }
  $('#meta_title, #meta_description').on('input', updateSeoCounters);
  updateSeoCounters();
  updateLiveStudioPreview();

  // 8. Edit-only AJAX Image Delete & Q&A actions
  $(document).on('click', '.delete-gallery-img', function() {
    var id = $(this).data('id');
    var $card = $('#img-card-' + id);
    if (confirm('Remove this image permanently?')) {
      $.ajax({
        url: "{{ url('admin/product-images') }}/" + id,
        type: 'DELETE',
        data: { _token: '{{ csrf_token() }}' },
        success: function(res) { if (res.success) $card.fadeOut(250, function(){ $(this).remove(); }); },
        error: function() { alert('Error deleting image.'); }
      });
    }
  });

  $(document).on('click', '.qa-action-btn', function() {
    if (confirm('Confirm Q&A action?')) {
      $('#qa-helper-form').attr('action', $(this).data('action'));
      $('#qa-helper-method').val($(this).data('method'));
      $('#qa-helper-form').submit();
    }
  });

  $(document).on('click', '.qa-reply-btn', function() {
    var txt = $('#' + $(this).data('input-id')).val();
    if (!txt.trim()) { alert('Please enter a response.'); return; }
    $('#qa-helper-form').attr('action', $(this).data('action'));
    $('#qa-helper-method').val('POST');
    $('#qa-helper-answer').val(txt);
    $('#qa-helper-form').submit();
  });

  // 9. Client Price Guard
  $('#main-product-form').on('submit', function(e) {
    var mrp = parseFloat($('#price').val());
    var sale = parseFloat($('#sale_price').val());
    if (!isNaN(sale) && !isNaN(mrp) && sale > mrp) {
      e.preventDefault();
      alert('Offer price (₹' + sale + ') cannot exceed MRP (₹' + mrp + ').');
      $('#sale_price').focus();
    }
  });
});
</script>
@endpush
