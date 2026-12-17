@extends('backEnd.layouts.master') @section('title','Order Create') @section('css')
<style>
 .increment_btn,
 .remove_btn {
  margin-top: -17px;
  margin-bottom: 10px;
 }
 .variant-btn { border-radius: 6px; cursor: pointer; transition: all .15s ease; }
 .variant-btn:hover { transform: translateY(-1px); box-shadow: 0 2px 6px rgba(0,0,0,.12); }
 .variant-btn.active { border-color: #0056b3 !important; background: #e8f0fe !important; color: #004085 !important; box-shadow: 0 0 0 2px rgba(0,86,179,.25); }
 .variant-btn .color-check-icon { display: none; font-weight: 700; }
 .variant-btn.active .color-check-icon { display: inline-block; }
 .color-swatch { display: inline-block; width: 22px; height: 22px; border-radius: 50%; border: 2px solid #dee2e6; margin-right: 6px; vertical-align: middle; }
 .color-swatch-sm { display: inline-block; width: 14px; height: 14px; border-radius: 50%; border: 1px solid #ced4da; margin-right: 6px; vertical-align: middle; flex-shrink: 0; }
 .per-color-qty-item { background: #fff; border: 1px solid #dee2e6; border-radius: 6px; padding: 6px 10px; display: flex; align-items: center; justify-content: space-between; gap: 8px; }
 .per-color-qty-item .input-group { max-width: 105px; }
 .per-color-qty-item .form-control { text-align: center; font-weight: 600; padding: 2px 4px; }
 .modal-product-img { max-height: 160px; object-fit: contain; border-radius: 8px; }
 .variant-section { background: #f8f9fa; border-radius: 8px; padding: 14px; margin-bottom: 12px; }
 .variant-section h6 { font-size: 13px; font-weight: 600; color: #495057; margin-bottom: 8px; }
 .qty-input-group { max-width: 140px; }
 .qty-input-group .form-control { text-align: center; font-weight: 600; }
 .badge-variant { font-size: 11px; padding: 2px 8px; margin-left: 4px; }
</style>
<link href="{{asset('backEnd/assets/libs/select2/css/select2.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('backEnd/assets/libs/summernote/summernote-lite.min.css')}}" rel="stylesheet" type="text/css" />
@endsection @section('content')

<div class="container-fluid">
 <div class="row">
  <div class="col-12">
   <div class="page-title-box">
    <div class="page-title-right">
     <form method="get" action="{{route('admin.order.cart_clear')}}" class="d-inline">
      @csrf
      <button type="submit" class="btn btn-danger rounded-pill delete-confirm"><i class="fas fa-trash-alt"></i> Cart Clear</button>
     </form>
    </div>
    <h4 class="page-title">Order Create</h4>
   </div>
  </div>
 </div>
 <div class="row justify-content-center">
  <div class="col-lg-12">
   <div class="card">
    <div class="card-body">
     <form action="{{route('admin.order.store')}}" method="POST" class="row pos_form" data-parsley-validate="" enctype="multipart/form-data">
      @csrf
      <div class="col-sm-12">
       <div class="form-group mb-3">
        <label for="cart_add" class="form-label">Select Product *</label>
        <div class="input-group">
         <select id="cart_add" class="form-control select2 @error('product_id') is-invalid @enderror">
          <option value="">Search & select a product...</option>
          @foreach($products as $value)
          <option value="{{$value->id}}">{{$value->name}} ({{$value->product_code}})</option>
          @endforeach
         </select>
        </div>
       </div>
      </div>
      <!-- Cart Table -->
      <div class="col-sm-12">
       <div class="table-responsive">
        <table class="table table-bordered table-hover mb-0" id="orderTable">
         <thead class="table-light">
          <tr>
           <th style="width:8%;">Image</th>
           <th style="width:22%;">Product</th>
           <th style="width:13%;">Variant</th>
           <th style="width:12%;">Quantity</th>
           <th style="width:12%;">Price</th>
           <th style="width:12%;">Discount</th>
           <th style="width:13%;">Subtotal</th>
           <th style="width:8%;">Action</th>
          </tr>
         </thead>
         <tbody id="cartTable">
          @php $product_discount = 0; @endphp @foreach($cartinfo as $key=>$value)
          <tr data-product-id="{{$value->id}}" data-color="{{$value->options->product_color}}" data-size="{{$value->options->product_size}}">
           <td><img height="35" src="{{asset($value->options->image)}}" style="border-radius:4px;object-fit:cover;width:45px;" /></td>
           <td class="fw-semibold">{{$value->name}}</td>
           <td>
            @if($value->options->product_color || $value->options->product_size)
             <span class="badge bg-info badge-variant">{{$value->options->product_color ?: ''}}{{ $value->options->product_color && $value->options->product_size ? ' / ' : '' }}{{$value->options->product_size ?: ''}}</span>
            @else
             <span class="text-muted">—</span>
            @endif
           </td>
           <td>
            <div class="qty-cart vcart-qty">
             <div class="quantity input-group input-group-sm" style="max-width:110px;">
              <button class="btn btn-outline-secondary cart_decrement" data-id="{{$value->rowId}}">-</button>
              <input type="text" class="form-control text-center" value="{{$value->qty}}" readonly />
              <button class="btn btn-outline-secondary cart_increment" data-id="{{$value->rowId}}">+</button>
             </div>
            </div>
           </td>
           <td>৳{{$value->price}}</td>
           <td><input type="number" step="any" min="0" class="form-control form-control-sm product_discount" style="width:70px;" value="{{$value->options->product_discount}}" placeholder="0" data-id="{{$value->rowId}}" /></td>
           <td class="fw-semibold">৳{{($value->price - $value->options->product_discount)*$value->qty}}</td>
           <td><button type="button" class="btn btn-danger btn-sm cart_remove" data-id="{{$value->rowId}}"><i class="fa fa-times"></i></button></td>
          </tr>
          @php $product_discount += $value->options->product_discount*$value->qty; Session::put('product_discount',$product_discount); @endphp @endforeach
         </tbody>
        </table>
       </div>
      </div>
      <!-- Customer & Shipping -->
      <div class="col-sm-6 mt-3">
       <div class="card bg-light border-0">
        <div class="card-body py-3">
         <h6 class="fw-bold mb-3"><i class="fe-user"></i> Customer Information</h6>
         <div class="row g-2">
          <div class="col-sm-12">
           <label class="form-label text-muted small mb-1">Select Existing Customer</label>
           <select id="customer_select" class="form-control form-control-sm select2">
            <option value="">— Walk-in / New Customer —</option>
            @foreach($customers as $customer)
            <option value="{{$customer->id}}" data-phone="{{$customer->phone}}" data-address="{{$customer->address}}" data-area="{{$customer->area}}">
              {{$customer->name}} ({{$customer->phone}})
            </option>
            @endforeach
           </select>
          </div>
          <div class="col-sm-12"><hr class="my-1"></div>
          <div class="col-sm-12">
           <label class="form-label text-muted small mb-1">Name <span class="text-danger">*</span></label>
           <input type="text" id="name" class="form-control form-control-sm" placeholder="Customer Name" name="name" value="" required />
          </div>
          <div class="col-sm-12">
           <label class="form-label text-muted small mb-1">Phone <span class="text-danger">*</span></label>
           <input type="number" id="phone" class="form-control form-control-sm" placeholder="Phone Number" name="phone" value="" required />
          </div>
          <div class="col-sm-12">
           <label class="form-label text-muted small mb-1">Address <span class="text-danger">*</span></label>
           <input type="text" placeholder="Delivery Address" id="address" class="form-control form-control-sm" name="address" value="" required />
          </div>
          <div class="col-sm-12">
           <label class="form-label text-muted small mb-1">Delivery Area <span class="text-danger">*</span></label>
           <select id="area" class="form-control form-control-sm" name="area" required>
            <option value="">Select Delivery Area...</option>
            @foreach($shippingcharge as $sc)
            <option value="{{$sc->id}}">{{$sc->name}}</option>
            @endforeach
           </select>
          </div>
          <div class="col-sm-6">
           <label class="form-label text-muted small mb-1">Order Date</label>
           <input type="date" name="order_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
          </div>
          <div class="col-sm-6">
           <label class="form-label text-muted small mb-1">Delivery Date</label>
           <input type="date" name="delivery_date" class="form-control form-control-sm">
          </div>
         </div>
        </div>
       </div>
      </div>
      <!-- Order Summary -->
      <div class="col-sm-6 mt-3">
       <div class="card bg-light border-0">
        <div class="card-body py-3">
         <h6 class="fw-bold mb-3"><i class="fe-shopping-cart"></i> Order Summary</h6>
         <table class="table table-sm table-borderless mb-0">
          <tbody id="cart_details">
           @php $subtotal = Cart::instance('pos_shopping')->subtotal(); $subtotal = str_replace(',','',$subtotal); $subtotal = str_replace('.00', '',$subtotal); $shipping = Session::get('pos_shipping'); $total_discount = Session::get('pos_discount')+Session::get('product_discount'); @endphp
           <tr><td>Subtotal</td><td class="text-end">৳{{$subtotal}}</td></tr>
           <tr><td>Shipping</td><td class="text-end">৳{{$shipping ?? '0'}}</td></tr>
           <tr><td>Discount</td><td class="text-end">-৳{{$total_discount}}</td></tr>
           <tr class="fw-bold"><td>Total</td><td class="text-end">৳{{($subtotal + ($shipping ?? 0)) - $total_discount}}</td></tr>
          </tbody>
         </table>
        </div>
       </div>
      </div>
      <div class="col-sm-12 mt-3 text-end">
       <button type="submit" class="btn btn-success btn-lg px-4"><i class="fe-check-circle"></i> Place Order</button>
      </div>
     </form>
    </div>
   </div>
  </div>
 </div>
</div>

<!-- ========== Variant Selection Modal ========== -->
<div class="modal fade" id="variantModal" tabindex="-1" aria-hidden="true">
 <div class="modal-dialog modal-lg modal-dialog-centered">
  <div class="modal-content">
   <div class="modal-header bg-primary text-white py-2">
    <h5 class="modal-title"><i class="fe-layers"></i> <span id="variantModalTitle">Select Variants</span></h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
   </div>
   <div class="modal-body">
    <input type="hidden" id="variantProductId" value="" />
    <div class="row">
     <div class="col-md-4 text-center">
      <img id="variantProductImage" src="" class="modal-product-img img-fluid mb-2" alt="" />
      <h6 id="variantProductName" class="fw-bold mb-1"></h6>
      <p class="mb-1"><strong>Price:</strong> ৳<span id="variantBasePrice"></span></p>
      <div id="variantSelectionSummary" class="small text-muted"></div>
     </div>
     <div class="col-md-8">
      <!-- Color Selection -->
      <div id="variantColorSection" class="variant-section" style="display:none;">
       <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="mb-0">
         <i class="fe-droplet"></i> Select Color
         <span class="badge bg-light text-dark border ms-1" style="font-size:11px;">Multiple</span>
         <span id="selectedColorCount" class="badge bg-primary ms-1" style="display:none;font-size:11px;">0 selected</span>
        </h6>
        <div id="colorBulkActions" class="btn-group btn-group-sm" style="display:none;">
         <button type="button" class="btn btn-outline-primary py-0 px-2" id="selectAllColorsBtn">Select All</button>
         <button type="button" class="btn btn-outline-secondary py-0 px-2" id="clearColorsBtn">Clear</button>
        </div>
       </div>
       <div id="variantColors" class="d-flex flex-wrap gap-2"></div>
      </div>
      <!-- Size Selection -->
      <div id="variantSizeSection" class="variant-section" style="display:none;">
       <h6><i class="fe-maximize"></i> Select Size</h6>
       <div id="variantSizes" class="d-flex flex-wrap gap-2"></div>
      </div>
      <!-- Quantity -->
      <div class="variant-section">
       <h6><i class="fe-plus-circle"></i> Quantity <small class="text-muted fw-normal" id="variantQtyHint"></small></h6>
       <div class="input-group qty-input-group">
        <button class="btn btn-outline-secondary" type="button" id="variantQtyMinus">−</button>
        <input type="number" class="form-control" id="variantQty" value="1" min="1" max="999" />
        <button class="btn btn-outline-secondary" type="button" id="variantQtyPlus">+</button>
       </div>
       <div id="variantPerColorQtyWrap" class="mt-2" style="display:none;">
        <div class="small text-muted mb-1">Per-color quantity:</div>
        <div id="variantPerColorQtyList" class="row g-2"></div>
       </div>
      </div>
      <!-- Discount -->
      <div class="variant-section">
       <h6><i class="fe-tag"></i> Discount <small class="text-muted fw-normal">(Applies automatically to all selected colors)</small></h6>
       <div class="input-group input-group-sm" style="max-width: 340px;">
        <input type="number" class="form-control fw-semibold" id="variantDiscount" value="0" min="0" step="any" placeholder="0" />
        <select class="form-select" id="variantDiscountType" style="max-width: 175px;">
         <option value="per_unit">৳ Per Item (Each)</option>
         <option value="percent">% Percentage</option>
         <option value="total">৳ Total (All Colors)</option>
        </select>
       </div>
       <div id="variantDiscountHint" class="small text-muted mt-1"></div>
      </div>
      <!-- Validation Error -->
      <div id="variantModalError" class="alert alert-danger py-2 px-3 small mb-2 d-none"></div>
      <!-- Price Preview -->
      <div class="p-3 bg-light rounded border">
       <div class="d-flex justify-content-between align-items-center small text-muted mb-1">
        <span>Subtotal (<span id="variantTotalQtyCount">0</span> pcs):</span>
        <span>৳ <span id="variantSubtotalPrice">0.00</span></span>
       </div>
       <div id="variantDiscountRow" class="d-flex justify-content-between align-items-center small text-success mb-1" style="display:none !important;">
        <span>Discount:</span>
        <span>− ৳ <span id="variantDiscountTotal">0.00</span></span>
       </div>
       <div class="d-flex justify-content-between align-items-center pt-1 border-top">
        <span class="fw-bold">Item Total:</span>
        <span class="h5 mb-0 text-primary fw-bold">৳ <span id="variantTotalPrice">0.00</span></span>
       </div>
      </div>
     </div>
    </div>
   </div>
   <div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    <button type="button" class="btn btn-primary" id="variantAddToCartBtn"><i class="fe-plus"></i> Add to Order</button>
   </div>
  </div>
 </div>
</div>
@endsection

@section('script')
<script src="{{asset('backEnd/assets/libs/parsleyjs/parsley.min.js')}}"></script>
<script src="{{asset('backEnd/assets/js/pages/form-validation.init.js')}}"></script>
<script src="{{asset('backEnd/assets/libs/select2/js/select2.min.js')}}"></script>
<script src="{{asset('backEnd/assets/js/pages/form-advanced.init.js')}}"></script>
<script src="{{asset('backEnd/assets/libs/summernote/summernote-lite.min.js')}}"></script>
<script>
$(document).ready(function () {
 $(".select2").select2();
 $(".summernote").summernote({ placeholder: "Enter Your Text Here" });

 // ---- Customer select auto-fill ----
 $('#customer_select').on('change', function() {
  var $opt = $(this).find('option:selected');
  var phone = $opt.data('phone');
  var address = $opt.data('address');
  var area = $opt.data('area');
  var name = $opt.text().replace(/\(.*\)/, '').trim();

  if ($(this).val()) {
   $('#name').val(name);
   $('#phone').val(phone);
   $('#address').val(address);
   if (area) $('#area').val(area);
  } else {
   // Clear fields for new customer
   $('#name').val('');
   $('#phone').val('');
   $('#address').val('');
   $('#area').val('');
  }
 });

 // ---- Shared helpers ----
 function cart_content() {
  $.ajax({ type:"GET", url:"{{route('admin.order.cart_content')}}", dataType:"html",
   success: function(r){ $("#cartTable").html(r); }
  });
 }
 function cart_details() {
  $.ajax({ type:"GET", url:"{{route('admin.order.cart_details')}}", dataType:"html",
   success: function(r){ $("#cart_details").html(r); }
  });
 }
 function refreshCart() { cart_content(); cart_details(); }

 // ---- Product select → show variant modal or add directly ----
 let selectedProductData = null;
 let selectedColorQtys = {};

 function escapeHtml(str) {
  return String(str == null ? '' : str)
   .replace(/&/g, '&amp;')
   .replace(/</g, '&lt;')
   .replace(/>/g, '&gt;')
   .replace(/"/g, '&quot;')
   .replace(/'/g, '&#039;');
 }

 function showVariantError(msg) {
  if (!msg) {
   $('#variantModalError').addClass('d-none').text('');
  } else {
   $('#variantModalError').removeClass('d-none').text(msg);
  }
 }

 $('#cart_add').on('change', function() {
  var id = $(this).val();
  if (!id) return;
  var $btn = $(this);
  $btn.prop('disabled', true);

  $.ajax({
   cache: false, type:"GET", data:{ id: id },
   url: "{{route('admin.order.product_variants')}}",
   dataType:"json",
   success: function(p) {
    selectedProductData = p;
    selectedColorQtys = {};
    showVariantError('');

    var hasColor = p.colors && p.colors.length > 0;
    var hasSize  = p.sizes && p.sizes.length > 0;

    if (hasColor || hasSize) {
     // Show modal for variant selection
     $('#variantProductId').val(p.id);
     $('#variantModalTitle').text(p.name);
     $('#variantProductName').text(p.name);
     $('#variantProductImage').attr('src', p.image || '{{asset("backEnd/assets/images/default-product.png")}}');
     $('#variantBasePrice').text((parseFloat(p.price) || 0).toFixed(2));

     // Colors (multi-select)
     if (hasColor) {
      $('#variantColorSection').show();
      $('#colorBulkActions').toggle(p.colors.length > 1);
      var cHtml = '';
      $.each(p.colors, function(i, c) {
       var cName = escapeHtml(c.name);
       var cCode = escapeHtml(c.code);
       var swatch = c.code ? '<span class="color-swatch" style="background:'+cCode+';"></span>' : '';
       var priceTag = c.price ? ' <small class="text-muted">(৳'+parseFloat(c.price).toFixed(2)+')</small>' : '';
       cHtml += '<button type="button" class="btn btn-outline-dark btn-sm variant-btn color-btn" data-id="'+c.id+'" data-name="'+cName+'" data-code="'+cCode+'" data-price="'+(c.price||'')+'" data-stock="'+(c.stock||'')+'">'
             + swatch + cName + priceTag + '<i class="fe-check ms-1 color-check-icon"></i>'
             + '</button>';
      });
      $('#variantColors').html(cHtml);
     } else {
      $('#variantColorSection').hide();
      $('#colorBulkActions').hide();
      $('#variantColors').empty();
     }

     // Sizes (single-select)
     if (hasSize) {
      $('#variantSizeSection').show();
      var sHtml = '';
      $.each(p.sizes, function(i, s) {
       var sName = escapeHtml(s.name);
       var priceTag = s.price ? ' <small class="text-muted">(৳'+parseFloat(s.price).toFixed(2)+')</small>' : '';
       sHtml += '<button type="button" class="btn btn-outline-dark btn-sm variant-btn size-btn" data-id="'+s.id+'" data-name="'+sName+'" data-price="'+(s.price||'')+'" data-stock="'+(s.stock||'')+'">'
             + sName + priceTag
             + '</button>';
      });
      $('#variantSizes').html(sHtml);
     } else {
      $('#variantSizeSection').hide();
      $('#variantSizes').empty();
     }

     // Reset selections, qty and discount
     $('.variant-btn').removeClass('active');
     $('#variantQty').val(1);
     $('#variantDiscount').val(0);
     $('#variantDiscountType').val('per_unit');

     // Auto-select when only a single option exists
     if (hasSize && p.sizes.length === 1) {
      $('.size-btn').first().addClass('active');
     }
     if (hasColor && p.colors.length === 1) {
      var $onlyColor = $('.color-btn').first();
      $onlyColor.addClass('active');
      selectedColorQtys[String($onlyColor.data('name'))] = 1;
     }

     renderPerColorQtyList();
     updateVariantTotal();

     $('#variantModal').modal('show');
    } else {
     // No variants → add directly
     addItemsToCart(id, [{ product_color: '', product_size: '', qty: 1, product_discount: 0 }], false);
    }
   },
   complete: function() { $btn.prop('disabled', false); }
  });
 });

 function getActiveColors() {
  var list = [];
  $('.color-btn.active').each(function() {
   list.push({
    name: String($(this).data('name') || ''),
    code: String($(this).data('code') || ''),
    price: parseFloat($(this).data('price')) || 0
   });
  });
  return list;
 }

 function renderPerColorQtyList() {
  var colors = getActiveColors();
  var count = colors.length;

  if (count > 0) {
   $('#selectedColorCount').text(count + ' selected').show();
  } else {
   $('#selectedColorCount').hide();
  }

  if (count > 1) {
   $('#variantQtyHint').text('(applies to all ' + count + ' selected colors)');
   var html = '';
   $.each(colors, function(i, c) {
    var q = selectedColorQtys[c.name] || (parseInt($('#variantQty').val()) || 1);
    selectedColorQtys[c.name] = q;
    var swatch = c.code ? '<span class="color-swatch-sm" style="background:' + escapeHtml(c.code) + ';"></span>' : '';
    html += '<div class="col-sm-6">'
         +  ' <div class="per-color-qty-item" data-color="' + escapeHtml(c.name) + '">'
         +  '  <div class="d-flex align-items-center text-truncate small fw-semibold">' + swatch + '<span class="text-truncate">' + escapeHtml(c.name) + '</span></div>'
         +  '  <div class="input-group input-group-sm">'
         +  '   <button type="button" class="btn btn-outline-secondary color-qty-minus">−</button>'
         +  '   <input type="number" class="form-control color-qty-input" value="' + q + '" min="1" max="999" />'
         +  '   <button type="button" class="btn btn-outline-secondary color-qty-plus">+</button>'
         +  '  </div>'
         +  ' </div>'
         +  '</div>';
   });
   $('#variantPerColorQtyList').html(html);
   $('#variantPerColorQtyWrap').show();
  } else {
   $('#variantQtyHint').text('');
   $('#variantPerColorQtyList').empty();
   $('#variantPerColorQtyWrap').hide();
  }
 }

 // ---- Variant selection toggle ----
 $(document).on('click', '.color-btn', function() {
  showVariantError('');
  $(this).toggleClass('active');
  var cName = String($(this).data('name') || '');
  if ($(this).hasClass('active')) {
   if (!selectedColorQtys[cName]) {
    selectedColorQtys[cName] = parseInt($('#variantQty').val()) || 1;
   }
  } else {
   delete selectedColorQtys[cName];
  }
  renderPerColorQtyList();
  updateVariantTotal();
 });

 $('#selectAllColorsBtn').on('click', function() {
  showVariantError('');
  var defaultQty = parseInt($('#variantQty').val()) || 1;
  $('.color-btn').each(function() {
   $(this).addClass('active');
   var cName = String($(this).data('name') || '');
   if (!selectedColorQtys[cName]) {
    selectedColorQtys[cName] = defaultQty;
   }
  });
  renderPerColorQtyList();
  updateVariantTotal();
 });

 $('#clearColorsBtn').on('click', function() {
  showVariantError('');
  $('.color-btn').removeClass('active');
  selectedColorQtys = {};
  renderPerColorQtyList();
  updateVariantTotal();
 });

 $(document).on('click', '.size-btn', function() {
  showVariantError('');
  var wasActive = $(this).hasClass('active');
  $('.size-btn').removeClass('active');
  if (!wasActive || $('.size-btn').length === 1) {
   $(this).addClass('active');
  }
  updateVariantTotal();
 });

 // ---- Main Quantity controls ----
 function applyMainQtyToAll(newQty) {
  newQty = Math.min(999, Math.max(1, parseInt(newQty) || 1));
  $('#variantQty').val(newQty);
  $.each(getActiveColors(), function(i, c) {
   selectedColorQtys[c.name] = newQty;
  });
  renderPerColorQtyList();
  updateVariantTotal();
 }

 $('#variantQtyMinus').click(function() {
  var q = parseInt($('#variantQty').val()) || 1;
  if (q > 1) applyMainQtyToAll(q - 1);
 });
 $('#variantQtyPlus').click(function() {
  var q = parseInt($('#variantQty').val()) || 1;
  if (q < 999) applyMainQtyToAll(q + 1);
 });
 $('#variantQty').on('input', function() {
  applyMainQtyToAll($(this).val());
 });

 // ---- Per-color Quantity controls ----
 $(document).on('click', '.color-qty-minus', function() {
  var $wrap = $(this).closest('.per-color-qty-item');
  var cName = String($wrap.attr('data-color') || '');
  var $inp = $wrap.find('.color-qty-input');
  var q = Math.max(1, (parseInt($inp.val()) || 1) - 1);
  $inp.val(q);
  selectedColorQtys[cName] = q;
  updateVariantTotal();
 });
 $(document).on('click', '.color-qty-plus', function() {
  var $wrap = $(this).closest('.per-color-qty-item');
  var cName = String($wrap.attr('data-color') || '');
  var $inp = $wrap.find('.color-qty-input');
  var q = Math.min(999, (parseInt($inp.val()) || 1) + 1);
  $inp.val(q);
  selectedColorQtys[cName] = q;
  updateVariantTotal();
 });
 $(document).on('input', '.color-qty-input', function() {
  var $wrap = $(this).closest('.per-color-qty-item');
  var cName = String($wrap.attr('data-color') || '');
  var q = Math.min(999, Math.max(1, parseInt($(this).val()) || 1));
  $(this).val(q);
  selectedColorQtys[cName] = q;
  updateVariantTotal();
 });

 // ---- Discount controls ----
 $('#variantDiscount, #variantDiscountType').on('input change', function() {
  updateVariantTotal();
 });

 function computeVariantBreakdown() {
  if (!selectedProductData) return { items: [], totalQty: 0, gross: 0, discountTotal: 0, netTotal: 0 };

  var base = parseFloat(selectedProductData.price) || 0;
  var hasColor = selectedProductData.colors && selectedProductData.colors.length > 0;
  var activeColors = getActiveColors();
  var sizeName = String($('.size-btn.active').data('name') || '');
  var sizeExtra = parseFloat($('.size-btn.active').data('price')) || 0;
  var mainQty = Math.min(999, Math.max(1, parseInt($('#variantQty').val()) || 1));

  var rawItems = [];
  if (hasColor) {
   $.each(activeColors, function(i, c) {
    var unitPrice = base;
    if (sizeExtra > 0) {
     unitPrice = sizeExtra;
    } else if (c.price > 0) {
     unitPrice = c.price;
    }
    var q = activeColors.length > 1 ? (selectedColorQtys[c.name] || mainQty) : mainQty;
    rawItems.push({
     product_color: c.name,
     product_size: sizeName,
     qty: q,
     unitPrice: unitPrice,
     product_discount: 0
    });
   });
  } else {
   var unitPrice = sizeExtra > 0 ? sizeExtra : base;
   rawItems.push({
    product_color: '',
    product_size: sizeName,
    qty: mainQty,
    unitPrice: unitPrice,
    product_discount: 0
   });
  }

  var totalQty = 0;
  var gross = 0;
  $.each(rawItems, function(i, it) {
   totalQty += it.qty;
   gross += it.unitPrice * it.qty;
  });

  var discVal = Math.max(0, parseFloat($('#variantDiscount').val()) || 0);
  var discType = $('#variantDiscountType').val() || 'per_unit';
  var discountTotal = 0;

  if (rawItems.length > 0 && gross > 0 && discVal > 0) {
   if (discType === 'per_unit') {
    $.each(rawItems, function(i, it) {
     var uDisc = Math.min(it.unitPrice, discVal);
     uDisc = Math.round(uDisc * 100) / 100;
     it.product_discount = uDisc;
     discountTotal += uDisc * it.qty;
    });
   } else if (discType === 'percent') {
    var pct = Math.min(100, discVal);
    $.each(rawItems, function(i, it) {
     var uDisc = Math.round((it.unitPrice * pct / 100) * 100) / 100;
     uDisc = Math.min(it.unitPrice, uDisc);
     it.product_discount = uDisc;
     discountTotal += uDisc * it.qty;
    });
   } else if (discType === 'total') {
    var cappedTotal = Math.min(gross, discVal);
    $.each(rawItems, function(i, it) {
     var lineShare = ((it.unitPrice * it.qty) / gross) * cappedTotal;
     var uDisc = Math.round((lineShare / it.qty) * 100) / 100;
     uDisc = Math.min(it.unitPrice, uDisc);
     it.product_discount = uDisc;
     discountTotal += uDisc * it.qty;
    });
   }
  }

  discountTotal = Math.round(discountTotal * 100) / 100;
  var netTotal = Math.max(0, Math.round((gross - discountTotal) * 100) / 100);

  return {
   items: rawItems,
   totalQty: totalQty,
   gross: Math.round(gross * 100) / 100,
   discountTotal: discountTotal,
   netTotal: netTotal,
   discVal: discVal,
   discType: discType
  };
 }

 function updateVariantTotal() {
  if (!selectedProductData) return;
  var b = computeVariantBreakdown();
  var base = parseFloat(selectedProductData.price) || 0;
  var sizeExtra = parseFloat($('.size-btn.active').data('price')) || 0;

  if (b.items.length === 1) {
   $('#variantBasePrice').text(b.items[0].unitPrice.toFixed(2));
  } else if (b.items.length > 1) {
   var prices = $.map(b.items, function(it) { return it.unitPrice; });
   var minP = Math.min.apply(null, prices);
   var maxP = Math.max.apply(null, prices);
   $('#variantBasePrice').text(minP === maxP ? minP.toFixed(2) : minP.toFixed(2) + ' – ৳' + maxP.toFixed(2));
  } else {
   $('#variantBasePrice').text((sizeExtra > 0 ? sizeExtra : base).toFixed(2));
  }

  var hasColor = selectedProductData.colors && selectedProductData.colors.length > 0;
  if (hasColor) {
   $('#variantSelectionSummary').text(b.items.length + ' color(s) · ' + b.totalQty + ' pc(s)');
  } else {
   $('#variantSelectionSummary').text(b.totalQty + ' pc(s)');
  }

  $('#variantTotalQtyCount').text(b.totalQty);
  $('#variantSubtotalPrice').text(b.gross.toFixed(2));
  $('#variantDiscountTotal').text(b.discountTotal.toFixed(2));
  $('#variantTotalPrice').text(b.netTotal.toFixed(2));

  if (b.discountTotal > 0) {
   $('#variantDiscountRow').attr('style', 'display:flex !important;');
  } else {
   $('#variantDiscountRow').attr('style', 'display:none !important;');
  }

  // Helpful live discount breakdown note
  if (b.discVal > 0 && b.totalQty > 0) {
   if (b.discType === 'per_unit') {
    var eachDisc = b.items.length ? b.items[0].product_discount : 0;
    $('#variantDiscountHint').text('৳' + eachDisc.toFixed(2) + ' off per item × ' + b.totalQty + ' pc(s) = ৳' + b.discountTotal.toFixed(2) + ' total discount');
   } else if (b.discType === 'percent') {
    var pct = Math.min(100, b.discVal);
    $('#variantDiscountHint').text(pct + '% off each selected color = ৳' + b.discountTotal.toFixed(2) + ' total discount');
   } else if (b.discType === 'total') {
    var avgPerPc = b.totalQty > 0 ? (b.discountTotal / b.totalQty) : 0;
    $('#variantDiscountHint').text('৳' + b.discountTotal.toFixed(2) + ' total off (≈ ৳' + avgPerPc.toFixed(2) + ' / pc across ' + b.totalQty + ' pc(s))');
   }
  } else {
   $('#variantDiscountHint').text('');
  }
 }

 // ---- Add selected variants to cart ----
 $('#variantAddToCartBtn').click(function() {
  if (!selectedProductData) return;
  var productId = $('#variantProductId').val();
  var hasColor = selectedProductData.colors && selectedProductData.colors.length > 0;
  var b = computeVariantBreakdown();

  if (hasColor && b.items.length === 0) {
   showVariantError('Please select at least one color.');
   return;
  }

  // Check for duplicates accurately by product_id + color + size
  var duplicates = [];
  $.each(b.items, function(i, item) {
   $('#cartTable tr').each(function() {
    var rowPid = String($(this).attr('data-product-id') || '');
    var rowColor = String($(this).attr('data-color') || '');
    var rowSize = String($(this).attr('data-size') || '');
    if (rowPid === String(productId) && rowColor === String(item.product_color || '') && rowSize === String(item.product_size || '')) {
     duplicates.push(item.product_color || item.product_size || 'This product');
     return false;
    }
   });
  });

  if (duplicates.length > 0) {
   showVariantError('Already in cart: ' + duplicates.join(', ') + '. Please deselect or remove from cart first.');
   return;
  }

  var payload = $.map(b.items, function(it) {
   return {
    product_color: it.product_color,
    product_size: it.product_size,
    qty: it.qty,
    product_discount: it.product_discount
   };
  });

  addItemsToCart(productId, payload, true);
 });

 function addItemsToCart(productId, items, fromModal) {
  if (!fromModal) {
   var first = items[0] || {};
   var duplicate = false;
   $('#cartTable tr').each(function() {
    var rowPid = String($(this).attr('data-product-id') || '');
    var rowColor = String($(this).attr('data-color') || '');
    var rowSize = String($(this).attr('data-size') || '');
    if (rowPid === String(productId) && rowColor === String(first.product_color || '') && rowSize === String(first.product_size || '')) {
     duplicate = true;
     return false;
    }
   });
   if (duplicate) {
    alert('This product is already in the cart.');
    resetProductSelect();
    return;
   }
  }

  var $addBtn = $('#variantAddToCartBtn');
  if (fromModal) $addBtn.prop('disabled', true);

  $.ajax({
   cache: false,
   type: "POST",
   data: {
    _token: "{{ csrf_token() }}",
    id: productId,
    items: items
   },
   url: "{{route('admin.order.cart_add')}}",
   dataType: "json",
   success: function() {
    if (fromModal) $('#variantModal').modal('hide');
    refreshCart();
    resetProductSelect();
   },
   error: function(xhr) {
    if (fromModal) {
     var errMsg = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'Failed to add items to order. Please try again.';
     showVariantError(errMsg);
    } else {
     refreshCart();
     resetProductSelect();
    }
   },
   complete: function() {
    if (fromModal) $addBtn.prop('disabled', false);
   }
  });
 }

 function resetProductSelect() {
  $('#cart_add').val('').trigger('change');
 }

 // Reset product select when modal is closed/cancelled
 $('#variantModal').on('hidden.bs.modal', function () {
  resetProductSelect();
 });

 // ---- Existing cart controls (delegated) ----
 $(document).on('click', '.cart_increment', function(e) {
  e.preventDefault();
  var id = $(this).data('id'), qty = $(this).closest('tr').find('input').val();
  $.ajax({ cache:false, data:{id:id, qty:qty}, type:"GET", url:"{{route('admin.order.cart_increment')}}", dataType:"json",
   success: function(){ refreshCart(); }
  });
 });
 $(document).on('click', '.cart_decrement', function(e) {
  e.preventDefault();
  var id = $(this).data('id'), qty = $(this).closest('tr').find('input').val();
  $.ajax({ cache:false, data:{id:id, qty:qty}, type:"GET", url:"{{route('admin.order.cart_decrement')}}", dataType:"json",
   success: function(){ refreshCart(); }
  });
 });
 $(document).on('click', '.cart_remove', function(e) {
  e.preventDefault();
  var id = $(this).data('id');
  $.ajax({ cache:false, data:{id:id}, type:"GET", url:"{{route('admin.order.cart_remove')}}", dataType:"json",
   success: function(){ refreshCart(); }
  });
 });
 $(document).on('change', '.product_discount', function() {
  var id = $(this).data('id'), discount = $(this).val();
  $.ajax({ cache:false, data:{id:id, discount:discount}, type:"GET", url:"{{route('admin.order.product_discount')}}", dataType:"json",
   success: function(){ refreshCart(); }
  });
 });
 $("#area").on("change", function () {
  var id = $(this).val();
  $.ajax({ type:"GET", data:{ id: id }, url:"{{route('admin.order.cart_shipping')}}", dataType:"html",
   success: function(){ refreshCart(); }
  });
 });
 $(".cartclear").click(function(e) {
  $.ajax({ cache:false, type:"GET", url:"{{route('admin.order.cart_clear')}}", dataType:"json",
   success: function(){ refreshCart(); }
  });
 });
});
</script>
@endsection
