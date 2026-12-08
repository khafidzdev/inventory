@extends('templates.pos')
@section('title', 'POS Kasir')
@section('content')
<main role="main" class="main-content pos-wrapper">
  <div class="container-fluid px-0 pos-no-print">
    <!-- Flash Messages -->
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
        <i class="fe fe-check-circle mr-2"></i>{{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
        <i class="fe fe-alert-triangle mr-2"></i>{{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
        <div class="mb-1"><i class="fe fe-alert-circle mr-2"></i>Terjadi kesalahan:</div>
        <ul class="mb-0 pl-3">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    @endif

    <div class="row">
      <!-- Kiri: Sales Invoice / Keranjang -->
      <div class="col-lg-7 mb-3 mb-lg-0">
        <form action="{{ route('cashier.store') }}" method="POST" id="checkoutForm" class="card shadow pos-panel">
          @csrf
          <div class="p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div class="font-weight-bold text-primary">
                <i class="fe fe-shopping-cart mr-1"></i>Kasir / Point of Sale
              </div>
              <button type="button" id="clearCartBtn" class="btn btn-sm btn-danger d-none" onclick="clearCart()">
                <i class="fe fe-trash-2 fe-12 mr-1"></i>Kosongkan
              </button>
            </div>

            <!-- Baris Pelanggan & Cari Cepat -->
            <div class="form-row mb-3">
              <div class="col-md-5 mb-2 mb-md-0">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text bg-white"><i class="fe fe-user text-muted"></i></span>
                  </div>
                  <select name="customer_id" id="customer_id" class="form-control">
                    <option value="">Walk-in Customer</option>
                    @foreach($customers as $customer)
                      <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                        {{ $customer->nama }}{{ $customer->no_telepon ? ' (' . $customer->no_telepon . ')' : '' }}
                      </option>
                    @endforeach
                  </select>
                  <div class="input-group-append">
                    <button type="button" class="btn bg-white border text-muted shadow-none" style="border-color: #ced4da;" data-toggle="modal" data-target="#addCustomerModal" title="Tambah Pelanggan Baru" aria-label="Tambah Pelanggan Baru">
                      <i class="fe fe-user-plus"></i>
                    </button>
                  </div>
                </div>
              </div>
              <div class="col-md-7">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text bg-white"><i class="fe fe-search text-muted"></i></span>
                  </div>
                  <input type="text" id="skuQuickAdd" class="form-control" placeholder="Ketik SKU / nama barang lalu Enter...">
                </div>
              </div>
            </div>

            <!-- Tabel Keranjang -->
            <div class="pos-cart-table-wrap">
              <table class="table table-sm table-bordered mb-0 pos-cart-table">
                <thead>
                  <tr>
                    <th>Nama Barang</th>
                    <th class="text-center" style="width: 70px;">Stok</th>
                    <th class="text-center" style="width: 115px;">Kuantitas</th>
                    <th class="text-right" style="width: 100px;">Harga</th>
                    <th class="text-right" style="width: 110px;">Subtotal</th>
                    <th class="text-center" style="width: 40px;">&times;</th>
                  </tr>
                </thead>
                <tbody id="cartBody">
                </tbody>
              </table>
            </div>

            <div id="cartHiddenInputs"></div>
          </div>

          <!-- Ringkasan & Pembayaran di Bawah -->
          <div class="pos-summary-box">
            <input type="hidden" name="payment_method" value="cash">
            <div class="row align-items-center mb-3">
              <div class="col-6 col-md-3 mb-2 mb-md-0">
                <div class="small text-muted">Kuantitas</div>
                <div class="h4 font-weight-bold mb-0 text-primary" id="totalItemsDisplay">0</div>
              </div>
              <div class="col-6 col-md-3 mb-2 mb-md-0">
                <div class="small text-muted">Total Keseluruhan</div>
                <div class="h4 font-weight-bold mb-0 text-primary" id="totalAmountDisplay">Rp 0</div>
              </div>
              <div class="col-6 col-md-3">
                <div class="d-flex justify-content-between align-items-center">
                  <label for="paid_amount" class="small text-muted mb-0">Bayar (Cash)</label>
                  <button type="button" class="btn btn-link btn-sm p-0 small" onclick="setExactPayment()">Uang Pas</button>
                </div>
                <input type="number" name="paid_amount" id="paid_amount" class="form-control" min="0" step="100" value="0" required oninput="updateChangeDisplay()">
              </div>
              <div class="col-6 col-md-3 text-md-right">
                <div class="small text-muted">Kembalian</div>
                <div class="h5 font-weight-bold mb-0 text-success" id="changeAmountDisplay">Rp 0</div>
              </div>
            </div>

            <div class="row">
              <div class="col-4 col-md-3 pr-1">
                <button type="button" class="btn btn-danger btn-block font-weight-bold py-2 pos-btn-reset" onclick="clearCart()">
                  <i class="fe fe-refresh-cw fe-12 mr-1"></i>Reset
                </button>
              </div>
              <div class="col-4 col-md-4 px-1">
                <button type="submit" id="checkoutBtn" name="action" value="save" class="btn btn-primary btn-block font-weight-bold py-2 pos-btn-save" disabled>
                  <i class="fe fe-save fe-14 mr-1"></i>Save
                </button>
              </div>
              <div class="col-4 col-md-5 pl-1">
                <button type="submit" id="checkoutPrintBtn" name="action" value="save_print" class="btn btn-success btn-block font-weight-bold py-2 pos-btn-print" disabled>
                  <i class="fe fe-printer fe-14 mr-1"></i>Save &amp; Print
                </button>
              </div>
            </div>
            <div class="mt-2">
              <input type="text" name="notes" id="notes" class="form-control" placeholder="Catatan transaksi (opsional)">
            </div>
          </div>
        </form>
      </div>

      <!-- Kanan: Katalog Barang -->
      <div class="col-lg-5">
        <div class="card shadow pos-panel p-3">
          <div class="form-row mb-2">
            <div class="col-md-5 mb-2 mb-md-0">
              <select id="categoryFilter" class="form-control form-control-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                  <option value="{{ $category->id }}">{{ $category->nama }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-7">
              <input type="text" id="productSearch" class="form-control form-control-sm" placeholder="Cari nama barang / SKU...">
            </div>
          </div>

          @if($products->isEmpty())
            <div class="text-center py-5 text-muted">
              <i class="fe fe-box fe-32 mb-2 d-block"></i>
              Belum ada produk aktif.
            </div>
          @else
            <div class="pos-catalog-grid">
              <div class="row no-gutters" id="productGrid" style="margin: 0 -4px;">
                @foreach($products as $product)
                  <div class="col-6 col-sm-4 col-md-4 col-lg-4 mb-3 px-1 product-item"
                       data-name="{{ strtolower($product->nama) }}"
                       data-sku="{{ strtolower($product->sku) }}"
                       data-category="{{ $product->kategori_id }}">
                    <div class="card pos-product-card {{ $product->stok > 0 ? 'pos-stock-available' : 'pos-stock-empty' }}"
                         data-id="{{ $product->id }}"
                         data-name="{{ $product->nama }}"
                         data-sku="{{ $product->sku }}"
                         data-price="{{ (float) $product->harga_jual }}"
                         data-stock="{{ (int) $product->stok }}"
                         data-unit="{{ $product->unit->kode ?? 'PCS' }}"
                         onclick="addToCartFromElement(this)">
                      <span class="badge pos-stock-badge">Stok: {{ $product->stok }}</span>
                      <img src="{{ $product->gambar ? asset('storage/' . $product->gambar) : asset('no_image.png') }}" onerror="this.onerror=null;this.src='{{ asset('no_image.png') }}';" alt="{{ $product->nama }}" class="pos-product-img mb-2">
                      <div class="font-weight-bold text-dark text-center text-truncate" style="font-size: 0.86rem;" title="{{ $product->nama }}">
                        {{ $product->nama }}
                      </div>
                      <div class="font-weight-bold text-dark text-center mt-1" style="font-size: 0.9rem;">
                        Rp {{ number_format($product->harga_jual, 0, ',', '.') }}
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
              <div id="noProductMatch" class="text-center py-4 text-muted d-none">
                Produk tidak ditemukan.
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  @if(!empty($printTransaction))
  <div id="posPrintArea" class="d-none d-print-block p-3 bg-white">
    <div class="text-center mb-3">
      <h5 class="font-weight-bold mb-1">STRUK PEMBAYARAN</h5>
      <div class="small text-muted">{{ $printTransaction->no_faktur }}</div>
      <div class="small text-muted">{{ $printTransaction->created_at->format('d M Y, H:i:s') }}</div>
    </div>
    <div class="small mb-2 border-bottom pb-2">
      <div><strong>Kasir:</strong> {{ $printTransaction->user->nama ?? '-' }}</div>
      <div><strong>Pelanggan:</strong> {{ $printTransaction->nama_pelanggan ?? 'Walk-in Customer' }}</div>
      <div><strong>Metode:</strong> <span class="text-uppercase">{{ $printTransaction->metode_pembayaran }}</span></div>
    </div>
    <table class="table table-sm table-bordered mb-2">
      <thead>
        <tr>
          <th>Produk</th>
          <th class="text-center">Qty</th>
          <th class="text-right">Harga</th>
          <th class="text-right">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        @foreach($printTransaction->items as $item)
          <tr>
            <td>{{ $item->product->nama ?? 'Produk' }}</td>
            <td class="text-center">{{ $item->jumlah }} {{ $item->product->unit->kode ?? '' }}</td>
            <td class="text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
            <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
    <div class="small border-top pt-2">
      <div class="d-flex justify-content-between">
        <span>Total Belanja</span>
        <strong>Rp {{ number_format($printTransaction->total, 0, ',', '.') }}</strong>
      </div>
      <div class="d-flex justify-content-between">
        <span>Jumlah Bayar</span>
        <span>Rp {{ number_format($printTransaction->jumlah_bayar, 0, ',', '.') }}</span>
      </div>
      <div class="d-flex justify-content-between">
        <span>Kembalian</span>
        <strong>Rp {{ number_format($printTransaction->kembalian, 0, ',', '.') }}</strong>
      </div>
      @if($printTransaction->catatan)
        <div class="mt-2 pt-2 border-top"><strong>Catatan:</strong> {{ $printTransaction->catatan }}</div>
      @endif
    </div>
    <div class="text-center mt-3 pt-2 border-top small text-muted">
      Terima kasih atas kunjungan Anda!
    </div>
  </div>
  @endif
</main>

<!-- Modal Tambah Pelanggan Cepat -->
<div class="modal fade no-print" id="addCustomerModal" tabindex="-1" role="dialog" aria-labelledby="addCustomerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold" id="addCustomerModalLabel">Tambah Pelanggan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="quickAddCustomerForm">
        <div class="modal-body">
          <div id="quickCustomerError" class="alert alert-danger d-none py-2 small"></div>
          <div class="form-group">
            <label for="quickCustomerName">Nama Pelanggan <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="quickCustomerName" name="name" required placeholder="Contoh: Budi Santoso">
          </div>
          <div class="form-group">
            <label for="quickCustomerPhone">No. Telepon</label>
            <input type="text" class="form-control" id="quickCustomerPhone" name="phone" placeholder="08xxxxxxxxxx">
          </div>
          <div class="form-group">
            <label for="quickCustomerEmail">Email</label>
            <input type="email" class="form-control" id="quickCustomerEmail" name="email" placeholder="opsional@email.com">
          </div>
          <div class="form-group mb-0">
            <label for="quickCustomerAddress">Alamat</label>
            <textarea class="form-control" id="quickCustomerAddress" name="address" rows="2" placeholder="Alamat (opsional)"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary" id="quickCustomerSaveBtn">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  let cart = [];

  function formatRupiah(amount) {
    return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
  }

  function addToCartFromElement(el) {
    addToCart({
      id: el.dataset.id,
      name: el.dataset.name,
      sku: el.dataset.sku,
      price: parseFloat(el.dataset.price),
      stock: parseInt(el.dataset.stock, 10),
      unit: el.dataset.unit
    });
  }

  function showPosAlert(message) {
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        icon: 'warning',
        title: 'Perhatian',
        text: message,
        confirmButtonColor: '#1b68ff',
        confirmButtonText: 'OK'
      });
    } else {
      alert(message);
    }
  }

  function addToCart(product) {
    if (product.stock <= 0) {
      showPosAlert('Stok ' + product.name + ' habis.');
      return;
    }

    const existing = cart.find(item => item.id === product.id);
    if (existing) {
      if (existing.quantity >= product.stock) {
        showPosAlert('Stok ' + product.name + ' hanya tersisa ' + product.stock + ' ' + product.unit);
        return;
      }
      existing.quantity += 1;
    } else {
      cart.push({
        id: product.id,
        name: product.name,
        sku: product.sku,
        price: product.price,
        stock: product.stock,
        unit: product.unit,
        quantity: 1
      });
    }
    renderCart();
  }

  function changeQty(productId, delta) {
    const item = cart.find(i => i.id === productId);
    if (!item) return;

    const newQty = item.quantity + delta;
    if (newQty <= 0) {
      removeFromCart(productId);
      return;
    }
    if (newQty > item.stock) {
      showPosAlert('Stok ' + item.name + ' maksimal ' + item.stock + ' ' + item.unit);
      return;
    }
    item.quantity = newQty;
    renderCart();
  }

  function setQty(productId, value) {
    const item = cart.find(i => i.id === productId);
    if (!item) return;

    let qty = parseInt(value, 10);
    if (isNaN(qty) || qty < 1) {
      qty = 1;
    }
    if (qty > item.stock) {
      showPosAlert('Stok ' + item.name + ' maksimal ' + item.stock + ' ' + item.unit);
      qty = item.stock;
    }
    item.quantity = qty;
    renderCart();
  }

  function removeFromCart(productId) {
    cart = cart.filter(i => i.id !== productId);
    renderCart();
  }

  function clearCart() {
    cart = [];
    document.getElementById('paid_amount').value = 0;
    renderCart();
  }

  function getTotalAmount() {
    return cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
  }

  function renderCart() {
    const cartBody = document.getElementById('cartBody');
    const hiddenInputs = document.getElementById('cartHiddenInputs');
    const clearCartBtn = document.getElementById('clearCartBtn');
    const checkoutBtn = document.getElementById('checkoutBtn');
    const checkoutPrintBtn = document.getElementById('checkoutPrintBtn');

    cartBody.innerHTML = '';
    hiddenInputs.innerHTML = '';

    if (cart.length === 0) {
      clearCartBtn.classList.add('d-none');
      checkoutBtn.disabled = true;
      checkoutPrintBtn.disabled = true;
    } else {
      clearCartBtn.classList.remove('d-none');
      checkoutBtn.disabled = false;
      checkoutPrintBtn.disabled = false;

      cart.forEach((item, index) => {
        const subtotal = item.price * item.quantity;
        const row = document.createElement('tr');
        row.innerHTML = `
          <td>
            <div class="font-weight-bold small text-dark">${item.name}</div>
            <div class="text-muted" style="font-size: 0.72rem;">${item.sku}</div>
          </td>
          <td class="text-center align-middle small">${item.stock}</td>
          <td class="text-center align-middle">
            <div class="input-group input-group-sm">
              <div class="input-group-prepend">
                <button type="button" class="btn btn-outline-secondary px-1" onclick="changeQty('${item.id}', -1)">-</button>
              </div>
              <input type="number" class="form-control text-center px-1" value="${item.quantity}" min="1" max="${item.stock}" onchange="setQty('${item.id}', this.value)">
              <div class="input-group-append">
                <button type="button" class="btn btn-outline-secondary px-1" onclick="changeQty('${item.id}', 1)">+</button>
              </div>
            </div>
          </td>
          <td class="text-right align-middle small">${formatRupiah(item.price)}</td>
          <td class="text-right align-middle small font-weight-bold">${formatRupiah(subtotal)}</td>
          <td class="text-center align-middle">
            <button type="button" class="btn btn-sm text-danger p-0" onclick="removeFromCart('${item.id}')" title="Hapus">
              <i class="fe fe-x fe-14"></i>
            </button>
          </td>
        `;
        cartBody.appendChild(row);

        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = `items[${index}][product_id]`;
        idInput.value = item.id;
        hiddenInputs.appendChild(idInput);

        const qtyInput = document.createElement('input');
        qtyInput.type = 'hidden';
        qtyInput.name = `items[${index}][quantity]`;
        qtyInput.value = item.quantity;
        hiddenInputs.appendChild(qtyInput);
      });
    }

    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    const totalAmount = getTotalAmount();

    document.getElementById('totalItemsDisplay').innerText = totalItems;
    document.getElementById('totalAmountDisplay').innerText = formatRupiah(totalAmount);

    updateChangeDisplay();
  }

  function setExactPayment() {
    document.getElementById('paid_amount').value = getTotalAmount();
    updateChangeDisplay();
  }

  function updateChangeDisplay() {
    const total = getTotalAmount();
    const paid = parseFloat(document.getElementById('paid_amount').value) || 0;
    const change = paid - total;
    const display = document.getElementById('changeAmountDisplay');

    if (change < 0) {
      display.innerText = 'Kurang ' + formatRupiah(Math.abs(change));
      display.classList.remove('text-success');
      display.classList.add('text-danger');
    } else {
      display.innerText = formatRupiah(change);
      display.classList.remove('text-danger');
      display.classList.add('text-success');
    }
  }

  function filterProducts() {
    const query = (document.getElementById('productSearch').value || '').toLowerCase().trim();
    const categoryId = document.getElementById('categoryFilter').value;
    const items = document.querySelectorAll('.product-item');
    let visibleCount = 0;

    items.forEach(item => {
      const name = item.dataset.name || '';
      const sku = item.dataset.sku || '';
      const category = item.dataset.category || '';

      const matchesSearch = !query || name.includes(query) || sku.includes(query);
      const matchesCategory = !categoryId || category === categoryId;

      if (matchesSearch && matchesCategory) {
        item.classList.remove('d-none');
        visibleCount++;
      } else {
        item.classList.add('d-none');
      }
    });

    const noMatch = document.getElementById('noProductMatch');
    if (noMatch) {
      noMatch.classList.toggle('d-none', visibleCount > 0);
    }
  }

  document.getElementById('productSearch')?.addEventListener('input', filterProducts);
  document.getElementById('categoryFilter')?.addEventListener('change', filterProducts);

  // Quick search SKU or product name + Enter to add directly
  document.getElementById('skuQuickAdd')?.addEventListener('keydown', function (e) {
    if (e.key !== 'Enter') return;
    e.preventDefault();
    const q = (this.value || '').toLowerCase().trim();
    if (!q) return;

    const items = Array.from(document.querySelectorAll('.product-item'));
    const match = items.find(el => (el.dataset.sku || '') === q)
      || items.find(el => (el.dataset.name || '').includes(q));

    if (match) {
      const card = match.querySelector('.pos-product-card');
      if (card) addToCartFromElement(card);
      this.value = '';
    }
  });

  // Tambah pelanggan langsung via modal
  document.getElementById('quickAddCustomerForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const errorBox = document.getElementById('quickCustomerError');
    const saveBtn = document.getElementById('quickCustomerSaveBtn');
    errorBox.classList.add('d-none');
    errorBox.textContent = '';
    saveBtn.disabled = true;

    try {
      const response = await fetch(@json(route('customers.store')), {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': @json(csrf_token()),
        },
        body: JSON.stringify({
          name: document.getElementById('quickCustomerName').value.trim(),
          phone: document.getElementById('quickCustomerPhone').value.trim() || null,
          email: document.getElementById('quickCustomerEmail').value.trim() || null,
          address: document.getElementById('quickCustomerAddress').value.trim() || null,
          is_active: '1',
        }),
      });

      const data = await response.json();
      if (!response.ok) {
        const firstErr = data.errors ? Object.values(data.errors).flat()[0] : (data.message || 'Gagal menyimpan pelanggan.');
        errorBox.textContent = firstErr;
        errorBox.classList.remove('d-none');
        return;
      }

      if (data.customer) {
        const select = document.getElementById('customer_id');
        const label = data.customer.nama + (data.customer.no_telepon ? ' (' + data.customer.no_telepon + ')' : '');
        const option = new Option(label, data.customer.id, true, true);
        select.add(option);
        select.value = data.customer.id;
      }

      this.reset();
      if (window.jQuery) {
        window.jQuery('#addCustomerModal').modal('hide');
      }
    } catch (err) {
      errorBox.textContent = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
      errorBox.classList.remove('d-none');
    } finally {
      saveBtn.disabled = false;
    }
  });
</script>
@if(!empty($printTransaction))
<script>
  document.addEventListener('DOMContentLoaded', function () {
    window.print();
  });
</script>
@endif
@endsection
