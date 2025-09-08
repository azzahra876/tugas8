<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator PHP</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #141E30, #243B55);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .kalkulator {
            background: #1e272e;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.4);
            width: 320px;
        }
        .display {
            width: 100%;
            height: 60px;
            font-size: 26px;
            font-weight: bold;
            text-align: right;
            margin-bottom: 15px;
            padding: 0 15px;
            border-radius: 12px;
            border: none;
            background: #2f3640;
            color: #f5f6fa;
            box-sizing: border-box;
        }
        .buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        .buttons button {
            height: 60px;
            font-size: 18px;
            font-weight: bold;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
        }
        .buttons button:hover {
            transform: scale(1.05);
        }
        .number {
            background: #353b48;
            color: #f5f6fa;
        }
        .operator {
            background: #ff9f43;
            color: #fff;
        }
        .equal {
            background: #20bf6b;
            color: #fff;
        }
        .clear {
            background: #eb3b5a;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="kalkulator">
        <form method="post">
            <input type="text" name="display" class="display" 
                   value="<?php echo isset($_POST['display']) ? $_POST['display'] : ''; ?>" readonly>
            <div class="buttons">
                <!-- Baris 1 -->
                <button type="submit" name="btn" value="7" class="number">7</button>
                <button type="submit" name="btn" value="8" class="number">8</button>
                <button type="submit" name="btn" value="9" class="number">9</button>
                <button type="submit" name="btn" value="/" class="operator">÷</button>

                <!-- Baris 2 -->
                <button type="submit" name="btn" value="4" class="number">4</button>
                <button type="submit" name="btn" value="5" class="number">5</button>
                <button type="submit" name="btn" value="6" class="number">6</button>
                <button type="submit" name="btn" value="*" class="operator">×</button>

                <!-- Baris 3 -->
                <button type="submit" name="btn" value="1" class="number">1</button>
                <button type="submit" name="btn" value="2" class="number">2</button>
                <button type="submit" name="btn" value="3" class="number">3</button>
                <button type="submit" name="btn" value="-" class="operator">-</button>

                <!-- Baris 4 -->
                <button type="submit" name="btn" value="C" class="clear">C</button>
                <button type="submit" name="btn" value="0" class="number">0</button>
                <button type="submit" name="btn" value="=" class="equal">=</button>
                <button type="submit" name="btn" value="+" class="operator">+</button>
            </div>
        </form>

        <?php
        session_start();

        if (!isset($_SESSION['input'])) {
            $_SESSION['input'] = "";
        }

        if (isset($_POST['btn'])) {
            $btn = $_POST['btn'];

            if ($btn == "C") {
                $_SESSION['input'] = "";
            } elseif ($btn == "=") {
                $expr = $_SESSION['input'];
                $hasil = 0;

                if (preg_match('/(\d+)([\+\-\*\/])(\d+)/', $expr, $match)) {
                    $angka1 = $match[1];
                    $operator = $match[2];
                    $angka2 = $match[3];

                    switch ($operator) {
                        case "+": $hasil = $angka1 + $angka2; break;
                        case "-": $hasil = $angka1 - $angka2; break;
                        case "*": $hasil = $angka1 * $angka2; break;
                        case "/": $hasil = ($angka2 != 0) ? $angka1 / $angka2 : "Error"; break;
                    }
                    $_SESSION['input'] = $hasil;
                }
            } else {
                $_SESSION['input'] .= $btn;
            }
        }

        if (isset($_SESSION['input'])) {
            echo "<script>
                    document.querySelector('.display').value = '" . $_SESSION['input'] . "';
                  </script>";
        }
        ?>
    </div>
</body>
</html>
