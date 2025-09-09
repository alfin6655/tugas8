<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator Eval Elegan</title>
  <style>
    /* Background daun lembut */
    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(rgba(255,255,255,0.9), rgba(255,255,255,0.9)),
        url('https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=1350&q=80');
      background-size: cover;
      background-attachment: fixed;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    /* Kalkulator container */
    .calculator {
      background: #ffffffd9;
      padding: 25px 30px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
      width: 320px;
    }

    .calculator h2 {
      margin-bottom: 15px;
      color: #2e7d32;
      font-weight: 500;
      text-align: center;
    }

    #expression {
      width: 100%;
      padding: 15px;
      font-size: 24px;
      border-radius: 8px;
      border: 2px solid #c8e6c9;
      margin-bottom: 15px;
      text-align: right;
      background-color: #f1f8e9;
    }

    .buttons {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 10px;
    }

    button {
      padding: 18px;
      font-size: 18px;
      border: none;
      border-radius: 8px;
      background-color: #aed581;
      color: #1b5e20;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.2s ease;
    }

    button:hover {
      background-color: #9ccc65;
    }

    .btn-operator {
      background-color: #4caf50;
      color: white;
    }

    .btn-operator:hover {
      background-color: #388e3c;
    }

    .btn-clear {
      background-color: #f44336;
      color: white;
    }

    .btn-clear:hover {
      background-color: #c62828;
    }

    .btn-equal {
      background-color: #ff9800;
      color: white;
      grid-column: span 2;
    }

    .btn-equal:hover {
      background-color: #ef6c00;
    }

    .result {
      margin-top: 12px;
      font-size: 20px;
      text-align: right;
      color: #33691e;
      min-height: 24px;
    }
  </style>
</head>
<body>

  <div class="calculator">
    <h2>Kalkulator Eval</h2>
    <input type="text" id="expression" placeholder="0" readonly>
    
    <div class="buttons">
      <button onclick="append('7')">7</button>
      <button onclick="append('8')">8</button>
      <button onclick="append('9')">9</button>
      <button class="btn-operator" onclick="append('/')">÷</button>

      <button onclick="append('4')">4</button>
      <button onclick="append('5')">5</button>
      <button onclick="append('6')">6</button>
      <button class="btn-operator" onclick="append('*')">×</button>

      <button onclick="append('1')">1</button>
      <button onclick="append('2')">2</button>
      <button onclick="append('3')">3</button>
      <button class="btn-operator" onclick="append('-')">−</button>

      <button onclick="append('0')">0</button>
      <button onclick="append('.')">.</button>
      <button class="btn-operator" onclick="append('+')">+</button>
      <button class="btn-operator" onclick="append('(')">(</button>

      <button class="btn-operator" onclick="append(')')">)</button>
      <button class="btn-clear" onclick="clearInput()">C</button>
      <button class="btn-equal" onclick="calculate()">=</button>
    </div>

    <div class="result" id="result"></div>
  </div>

  <script>
    function append(char) {
      const input = document.getElementById("expression");
      input.value += char;
    }

    function clearInput() {
      document.getElementById("expression").value = "";
      document.getElementById("result").textContent = "";
    }

    function calculate() {
      const input = document.getElementById("expression");
      const resultDiv = document.getElementById("result");
      try {
        const result = eval(input.value);
        resultDiv.textContent = "= " + result;
      } catch {
        resultDiv.textContent = "Ekspresi tidak valid!";
      }
    }
  </script>
</body>
</html>