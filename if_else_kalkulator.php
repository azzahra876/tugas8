<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Sederhana</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .kalkulator {
            background: #fff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            text-align: center;
            width: 320px;
            transition: transform 0.3s;
        }
        .kalkulator:hover {
            transform: scale(1.05);
        }
        .kalkulator h2 {
            margin-bottom: 20px;
            color: #444;
        }
        .kalkulator input, 
        .kalkulator select, 
        .kalkulator button {
            padding: 12px;
            margin: 8px 0;
            width: 90%;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 10px;
            outline: none;
            transition: all 0.3s ease;
        }
        .kalkulator input:focus, 
        .kalkulator select:focus {
            border-color: #667eea;
            box-shadow: 0 0 8px rgba(102,126,234,0.5);
        }
        .kalkulator button {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: bold;
            cursor: pointer;
            border: none;
            transition: 0.3s;
        }
        .kalkulator button:hover {
            background: linear-gradient(135deg, #5a67d8, #6b46c1);
            transform: translateY(-2px);
        }
        .hasil {
            margin-top: 20px;
            font-size: 20px;
            font-weight: bold;
            color: #222;
            background: #f4f4f4;
            padding: 12px;
            border-radius: 12px;
        }
    </style>
</head>
<body>
    <div class="kalkulator">
        <h2>Kalkulator PHP</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="Angka pertama" required>
            <select name="operator">
                <option value="+">+</option>
                <option value="-">-</option>
                <option value="*">×</option>
                <option value="/">÷</option>
            </select>
            <input type="number" name="angka2" placeholder="Angka kedua" required>
            <button type="submit" name="hitung">Hitung</button>
        </form>

        <?php
        if (isset($_POST['hitung'])) {
            $angka1 = $_POST['angka1'];
            $angka2 = $_POST['angka2'];
            $operator = $_POST['operator'];

            if ($operator == "+") {
                $hasil = $angka1 + $angka2;
                echo "<div class='hasil'>Hasil: $angka1 + $angka2 = $hasil</div>";
            } elseif ($operator == "-") {
                $hasil = $angka1 - $angka2;
                echo "<div class='hasil'>Hasil: $angka1 - $angka2 = $hasil</div>";
            } elseif ($operator == "*") {
                $hasil = $angka1 * $angka2;
                echo "<div class='hasil'>Hasil: $angka1 × $angka2 = $hasil</div>";
            } elseif ($operator == "/") {
                if ($angka2 != 0) {
                    $hasil = $angka1 / $angka2;
                    echo "<div class='hasil'>Hasil: $angka1 ÷ $angka2 = $hasil</div>";
                } else {
                    echo "<div class='hasil' style='color:red'>Error: Tidak bisa dibagi 0!</div>";
                }
            } else {
                echo "<div class='hasil'>Operator tidak valid!</div>";
            }
        }
        ?>
    </div>
</body>
</html>
