<div class="modal fade" id="checkout" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header text-white">
        <h1 class="modal-title fs-5 text-white" id="checkoutModalLabel">Pembayaran</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('order.store') }}" method="POST">
        <div class="modal-body">
          @csrf
          @foreach ($data as $menu)
            <input type="hidden" name="menu_id[]" id="inp_menu_id" value="{{ $menu->menu->id }}">
            <input type="hidden" name="quantity[]" id="inp_quantity" value="{{ $menu->quantity }}">
          @endforeach
          <div class="form-floating mb-3">
            <select class="form-select" name="order_type" id="order-type" aria-label="Default select example"
              onchange="selectOrderType()">
              <option selected disabled>Pilih</option>
              <option value="Online">Online</option>
              <option value="On-Site">Di Tempat</option>
            </select>
            <label for="order-type">Tipe Pemesanan</label>
            @error('order_type')
              <small class="text-white">{{ $message }}</small>
            @enderror
          </div>
          <div class="form-floating mb-3 order-type" hidden>
            <input type="number" name="phone_number" class="form-control" id="phone-number" placeholder="0.000">
            <label for="phone-number">No Hp</label>
            @error('phone_number')
              <small class="text-white">{{ $message }}</small>
            @enderror
          </div>

          <div class="form-floating mb-3 order-type" hidden>
            <input type="text" name="address" class="form-control" id="address" placeholder="Phone Number">
            <label for="address">Alamat</label>
            @error('address')
              <small class="text-white">{{ $message }}</small>
            @enderror
          </div>
          <div class="form-floating mb-3 order-type-on-site" hidden>
            <select class="form-select" name="table_number" id="table-number" aria-label="Default select example">
              @foreach ($dataTable as $table)
                <option value="{{ $table->number }}">{{ $table->number }}</option>
              @endforeach
              <option value="">Tidak Memilih</option>
            </select>
            <label for="table-number">Nomor Meja</label>
            @error('table_number')
              <small class="text-white">{{ $message }}</small>
            @enderror
          </div>
          <div class="form-floating mb-3">
            <select class="form-select" name="payment_method" id="payment-method" aria-label="Default select example">
              <option selected disabled>Pilih</option>
              <option value="Transfer">Transfer</option>
              <option value="Cash">Tunai</option>
            </select>
            <label for="payment-method">Metode Pembayaran</label>
            @error('payment_method')
              <small class="text-white">{{ $message }}</small>
            @enderror
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" id="pay-button"
            class="border-0  rounded-3 text-white d-flex justify-content-center align-items-center"
            style="padding: 10px 30px;background: rgba( 255, 255, 255, 0.2 );
        backdrop-filter: blur( 15.5px );
        -webkit-backdrop-filter: blur( 15.5px );"><iconify-icon
              icon="bi:bag-check" width="20px"></iconify-icon>&nbsp;&nbsp; Buat Pesanan</button>
        </div>
      </form>
    </div>
  </div>
</div>