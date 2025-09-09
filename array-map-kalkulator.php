<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator Map</title>
  <style>
    body { font-family: Arial; background: #e0f7fa; text-align: center; }
    .container { margin-top: 50px; }
    input, select, button { padding: 10px; margin: 10px; }
    .result { font-size: 20px; margin-top: 20px; color: #00796b; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Kalkulator - Array.map()</h1>
    <input type="number" id="num1" placeholder="Angka pertama">
    <input type="number" id="num2" placeholder="Angka kedua">
    <select id="operator">
      <option value="+">Tambah</option>
      <option value="-">Kurang</option>
      <option value="*">Kali</option>
      <option value="/">Bagi</option>
    </select>
    <button onclick="hitung()">Hitung</button>
    <div class="result" id="result"></div>
  </div>

  <script>
    function hitung() {
      const a = parseFloat(document.getElementById("num1").value);
      const b = parseFloat(document.getElementById("num2").value);
      const op = document.getElementById("operator").value;

      const hasil = [a].map(x => {
        if (op === '+') return x + b;
        if (op === '-') return x - b;
        if (op === '*') return x * b;
        if (op === '/') return x / b;
      });

      document.getElementById("result").textContent = "Hasil: " + hasil[0];
    }
  </script>
</body>
</html>