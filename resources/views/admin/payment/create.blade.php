<!DOCTYPE html>
<html>
<head>
    <title>Input Pembayaran</title>
</head>
<body>
    <h2>Input Pembayaran untuk Order #{{ $order->id }}</h2>

    <form action="{{ route('admin.payment.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="order_id" value="{{ $order->id }}">

        <label>Metode Pembayaran:</label><br>
        <select name="metode" id="metode" onchange="toggleBukti()" required>
            <option value="BCA">BCA</option>
            <option value="QRIS">QRIS</option>
            <option value="Transfer">Transfer</option>
            <option value="COD">Cash on Delivery</option>
        </select><br><br>

        <div id="bukti_section">
            <label>Upload Bukti:</label><br>
            <input type="file" name="bukti"><br><br>
        </div>

        <button type="submit">Simpan Pembayaran</button>
    </form>

    <script>
        function toggleBukti() {
            var metode = document.getElementById('metode').value;
            var buktiSection = document.getElementById('bukti_section');
            buktiSection.style.display = (metode === 'COD') ? 'none' : 'block';
        }
        window.onload = toggleBukti;
    </script>
</body>
</html>
