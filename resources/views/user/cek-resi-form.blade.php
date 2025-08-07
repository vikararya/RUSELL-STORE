<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cek Resi - RUSSEL</title>
  <link href="https://fonts.googleapis.com/css2?family=Russo+One&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0; padding: 0;
      background: linear-gradient(to right, #2c3e50, #34495e);
      color: white;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    header {
      background: linear-gradient(to right, #2c3e50, #34495e);
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    nav a {
      color: white;
      margin-left: 15px;
      text-decoration: none;
      font-weight: 600;
      font-size: 18px;
    }
    nav a:hover {
      color: #f9a825;
    }
    .logo {
      font-family: 'Russo One', sans-serif;
      font-size: 24px;
    }
    main {
      flex-grow: 1;
      padding: 40px 20px;
      background: white;
      color: #333;
      border-radius: 10px;
      margin: 40px auto;
      max-width: 600px;
      width: 100%;
      box-shadow: 0 4px 16px rgba(0,0,0,0.2);
    }
    h3 {
      font-family: 'Russo One', sans-serif;
      color: #2c3e50;
      text-transform: uppercase;
      margin-bottom: 20px;
    }
    label {
      font-weight: bold;
      display: block;
      margin-bottom: 5px;
    }
    input[type="text"] {
  width: 100%;
  max-width: 100%;
  padding: 10px 15px;
  border-radius: 6px;
  border: 1px solid #ccc;
  margin-bottom: 20px;
  font-size: 16px;
  box-sizing: border-box; /* Tambahkan ini */

    }
    button {
      background-color: #2c3e50;
      color: white;
      border: none;
      padding: 10px 20px;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    button:hover {
      background-color: #1a252f;
    }
    footer {
      background-color: #333;
      color: white;
      text-align: center;
      padding: 10px 0;
      margin-top: auto;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">
      <a href="{{ url('/') }}" style="color: white; text-decoration:none;">RUSSEL</a>
    </div>
    <nav>
      <a href="{{ url('/dashboard') }}">Home</a>
      <a href="{{ url('/service') }}">Service</a>
      <a href="{{ url('/about') }}">About</a>
      <a href="{{ url('/cek-resi') }}">Cek Resi</a>
    </nav>
  </header>

  <main>
    <h3>Cek Status Pemesanan</h3>
    <form action="{{ route('cek-resi.cek') }}" method="POST">
  @csrf
  <div>
    <label for="query">Masukkan Nama atau Nomor HP</label>
    <input type="text" name="query" id="query" placeholder="Contoh: Budi / 08xxxxxx" required>
  </div>
  <button type="submit"><i class="fas fa-search"></i> Cek Resi</button>
</form>
  </main>

  <footer>
    &copy; {{ date('Y') }} RUSSEL. All rights reserved.
  </footer>
</body>
</html>
