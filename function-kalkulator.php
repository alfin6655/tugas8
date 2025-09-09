<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator Function Elegan</title>
  <style>
    /* Latar belakang bertema petir */
    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
      background-attachment: fixed;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      color: #fff;
    }

    .calculator {
      background: #111;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 0 25px #00e5ff;
      width: 320px;
      text-align: center;
    }

    .calculator h2 {
      margin-bottom: 20px;
      color: #00e5ff;
      font-weight: 600;
    }

    .inputs {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
      margin-bottom: 15px;
    }

    .inputs input {
      padding: 12px;
      font-size: 18px;
      border: none;
      border-radius: 6px;
      background: #222;
      color: #fff;
      box-shadow: inset 0 0 5px #00e5ff;
    }

    select {
      width: 100%;
      padding: 10px;
      font-size: 18px;
      border-radius: 6px;
      background: #222;
      color: #00e5ff;
      border: 1px solid #00e5ff;
      margin-bottom: 10px;
    }

    button {
      width: 100%;
      padding: 15px;
      font-size: 18px;
      background: #00e5ff;
      color: #111;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      box-shadow: 0 0 10px #00e5ff, 0 0 20px #00e5ff inset;
      cursor: pointer;
      transition: all 0.2s ease-in-out;
    }

    button:hover {
      background: #00bcd4;
      box-shadow: 0 0 15px #00bcd4, 0 0 25px #00bcd4 inset;
    }

    .result {
      margin-top: 15px;
      font-size: 22px;
      color: #76ff03;
      min-height: 28px;
    }
  </style>
</head>
<body>

  <div class="calculator">
    <h2>⚡ Kalkulator Function ⚡</h2>
    
    <div class="inputs">
      <input type="number" id="num1" placeholder="Angka 1">
      <input type="number" id="num2" placeholder="Angka 2">
    </div>

    <select id="op">
      <option value="+">Tambah (+)</option>
      <option value="-">Kurang (−)</option>
      <option value="*">Kali (×)</option>
      <option value="/">Bagi (÷)</option>
    </select>

    <button onclick="calculate()">Hitung</button>

    <div class="result" id="hasil"></div>
  </div>

  <script>
    // Fungsi dasar operasi matematika
    function tambah(a, b) {
      return a + b;
    }

    function kurang(a, b) {
      return a - b;
    }

    function kali(a, b) {
      return a * b;
    }

    function bagi(a, b) {
      if (b === 0) return "Tidak bisa dibagi 0!";
      return a / b;
    }

    // Fungsi utama kalkulasi
    function calculate() {
      const a = parseFloat(document.getElementById("num1").value);
      const b = parseFloat(document.getElementById("num2").value);
      const op = document.getElementById("op").value;
      const resultArea = document.getElementById("hasil");

      let hasil;

      if (isNaN(a) || isNaN(b)) {
        resultArea.textContent = "Masukkan dua angka valid.";
        return;
      }

      if (op === "+") {
        hasil = tambah(a, b);
      } else if (op === "-") {
        hasil = kurang(a, b);
      } else if (op === "*") {
        hasil = kali(a, b);
      } else if (op === "/") {
        hasil = bagi(a, b);
      } else {
        hasil = "Operator tidak dikenali";
      }

      resultArea.textContent = "Hasil: " + hasil;
    }
  </script>
</body>
</html>