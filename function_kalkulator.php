<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator PHP Function</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .kalkulator {
            background: #ffffff;
            padding: 25px;
            border-radius: 25px;
            box-shadow: 0 6px 25px rgba(0,0,0,0.15);
            width: 340px;
        }
        .display {
            width: 100%;
            height: 75px;
            font-size: 28px;
            font-weight: bold;
            text-align: right;
            margin-bottom: 20px;
            padding: 0 20px;
            border-radius: 15px;
            border: 2px solid #eee;
            background: #fafafa;
            color: #2d3436;
            box-sizing: border-box;
        }
        .buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }
        .buttons button {
            height: 65px;
            font-size: 18px;
            font-weight: bold;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
        }
        .buttons button:hover {
            transform: scale(1.08);
        }
        .number { background: #dfe6e9; color: #2d3436; }
        .operator { background: #0984e3; color: #fff; }
        .equal { background: #00b894; color: #fff; }
        .clear { background: #d63031; color: #fff; }
        .backspace { background: #fdcb6e; color: #2d3436; }
    </style>
</head>
<body>
    <div class="kalkulator">
        <form method="post">
            <input type="text" name="display" class="display" 
                   value="<?php echo isset($_SESSION['input']) ? implode('', $_SESSION['input']) : ''; ?>" readonly>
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

                <!-- Baris 5 -->
                <button type="submit" name="btn" value="⌫" class="backspace">⌫</button>
            </div>
        </form>

        <?php
        session_start();

        if (!isset($_SESSION['input'])) {
            $_SESSION['input'] = [];
        }

        // --- Functions ---
        function clearInput() {
            $_SESSION['input'] = [];
        }

        function backspaceInput() {
            array_pop($_SESSION['input']);
        }

        function evaluateInput() {
            $expr = implode("", $_SESSION['input']);
            if (preg_match('/^[0-9\+\-\*\/\.\(\) ]+$/', $expr)) {
                try {
                    eval("\$hasil = $expr;");
                    $_SESSION['input'] = [$hasil];
                } catch (Throwable $e) {
                    $_SESSION['input'] = ["Error"];
                }
            } else {
                $_SESSION['input'] = ["Error"];
            }
        }

        function addInput($btn) {
            $_SESSION['input'][] = $btn;
        }

        // --- Logic ---
        if (isset($_POST['btn'])) {
            $btn = $_POST['btn'];
            if ($btn == "C") {
                clearInput();
            } elseif ($btn == "⌫") {
                backspaceInput();
            } elseif ($btn == "=") {
                evaluateInput();
            } else {
                addInput($btn);
            }
        }

        if (isset($_SESSION['input'])) {
            echo "<script>
                    document.querySelector('.display').value = '" . implode('', $_SESSION['input']) . "';
                  </script>";
        }
        ?>
    </div>
</body>
</html>
