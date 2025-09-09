<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator If-Else</title>
  <style>
    body { background: #f1f8e9; font-family: Verdana; text-align: center; }
    .box { background: #fff; padding: 30px; border-radius: 8px; display: inline-block; }
    input, select, button { margin: 5px; padding: 10px; }
    .output { margin-top: 15px; color: #558b2f; font-size: 20px; }
  </style>
</head>
<body>
  <h1>Kalkulator - If Else</h1>
  <div class="box">
    <input type="number" id="a" placeholder="Angka A">
    <input type="number" id="b" placeholder="Angka B">
    <select id="opsi">
      <option value="+">+</option>
      <option value="-">-</option>
      <option value=""></option>
      <option value="/">/</option>
    </select>
    <button onclick="hitung()">Hitung</button>
    <div class="output" id="out"></div>
  </div>

  <script>
    function hitung() {
      const a = parseFloat(document.getElementById("a").value);
      const b = parseFloat(document.getElementById("b").value);
      const op = document.getElementById("opsi").value;
      let hasil;

      if (op === "+") {
        hasil = a + b;
      } else if (op === "-") {
        hasil = a - b;
      } else if (op === "*") {
        hasil = a * b;
      } else if (op === "/") {
        hasil = a / b;
      } else {
        hasil = "Operator tidak dikenali";
      }

      document.getElementById("out").textContent = "Hasil: " + hasil;
    }
  </script>
</body>
</html>