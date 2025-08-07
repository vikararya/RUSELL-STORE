<div class="container mx-auto p-4">
  <h2 class="text-2xl font-semibold mb-4">Keranjang Belanja</h2>

  @if(session('cart') && count(session('cart')) > 0)
    <table class="w-full bg-white shadow rounded-lg overflow-hidden">
      <thead class="bg-gray-100">
        <tr>
          <th class="text-left p-4">Produk</th>
          <th class="text-left p-4">Harga</th>
          <th class="text-left p-4">Jumlah</th>
          <th class="text-left p-4">Subtotal</th>
          <th class="text-left p-4">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @php $total = 0; @endphp
        @foreach($cart as $id => $item)
        @php $subtotal = $item['harga'] * $item['quantity']; $total += $subtotal; @endphp
        <tr class="border-b">
          <td class="p-4">
            <div class="flex items-center">
              <img src="{{ asset('storage/' . $item['gambar']) }}" class="w-16 h-16 object-cover rounded mr-4">
              <span>{{ $item['nama'] }}</span>
            </div>
          </td>
          <td class="p-4">Rp{{ number_format($item['harga'], 0, ',', '.') }}</td>
          <td class="p-4">{{ $item['quantity'] }}</td>
          <td class="p-4">Rp{{ number_format($subtotal, 0, ',', '.') }}</td>
          <td class="p-4">
            <form method="POST" action="{{ route('cart.remove') }}">
              @csrf
              <input type="hidden" name="produk_id" value="{{ $id }}">
              <button type="submit" class="text-red-500 hover:underline">Hapus</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
      <tfoot class="bg-gray-100">
        <tr>
          <td colspan="3" class="p-4 font-bold text-right">Total</td>
          <td class="p-4 font-bold">Rp{{ number_format($total, 0, ',', '.') }}</td>
          <td></td>
        </tr>
      </tfoot>
    </table>
  @else
    <p class="text-gray-500">Keranjang belanja Anda kosong.</p>
  @endif
</div>
