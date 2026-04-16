<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator FPB - Algoritma Euclidean</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 500px;
            width: 100%;
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
        }
        
        input[type="number"] {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
            outline: none;
        }
        
        input[type="number"]:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        button {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #f5f5f5;
            color: #666;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .result {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }
        
        .result h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .fpb-value {
            font-size: 48px;
            font-weight: bold;
            color: #667eea;
            text-align: center;
            margin: 10px 0;
        }
        
        .status {
            text-align: center;
            padding: 10px;
            border-radius: 5px;
            font-weight: 600;
            margin-top: 10px;
        }
        
        .status.prime {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status.not-prime {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .steps {
            margin-top: 15px;
            padding: 15px;
            background: #fff;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            color: #666;
            border: 1px solid #dee2e6;
        }
        
        .steps pre {
            margin: 0;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            border: 1px solid #f5c6cb;
        }
        
        .info-box {
            background: #e7f3ff;
            border: 1px solid #b8daff;
            color: #004085;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 20px;
            }
            
            h1 {
                font-size: 24px;
            }
            
            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Kalkulator FPB</h1>
        <p class="subtitle">Algoritma Euclidean</p>
        
        <div class="info-box">
            <strong>📚 Info:</strong> Masukkan dua bilangan bulat positif untuk menghitung 
            Faktor Persekutuan Terbesar (FPB) menggunakan Algoritma Euclidean.
        </div>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="angka1">📊 Angka 1 (Nilai A):</label>
                <input type="number" 
                       id="angka1" 
                       name="angka1" 
                       required 
                       min="1" 
                       placeholder="Masukkan bilangan bulat positif"
                       value="<?php echo isset($_POST['angka1']) ? htmlspecialchars($_POST['angka1']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="angka2">📊 Angka 2 (Nilai B):</label>
                <input type="number" 
                       id="angka2" 
                       name="angka2" 
                       required 
                       min="1" 
                       placeholder="Masukkan bilangan bulat positif"
                       value="<?php echo isset($_POST['angka2']) ? htmlspecialchars($_POST['angka2']) : ''; ?>">
            </div>
            
            <div class="button-group">
                <button type="submit" name="hitung" class="btn-primary">🔍 Hitung FPB</button>
                <button type="button" onclick="window.location.href=window.location.href.split('?')[0]" class="btn-secondary">🔄 Reset</button>
            </div>
        </form>
        
        <?php
        // Fungsi Algoritma Euclidean
        function euclideanGCD($a, $b) {
            $steps = [];
            $original_a = $a;
            $original_b = $b;
            
            // Validasi input
            if ($a <= 0 || $b <= 0) {
                return [
                    'gcd' => null,
                    'steps' => [],
                    'error' => 'Masukkan bilangan bulat positif!'
                ];
            }
            
            // Pastikan a >= b untuk tampilan yang lebih baik
            if ($a < $b) {
                $temp = $a;
                $a = $b;
                $b = $temp;
                $steps[] = "Menukar posisi: a = {$a}, b = {$b}";
            }
            
            $steps[] = "Memulai Algoritma Euclidean untuk GCD({$original_a}, {$original_b}):";
            
            while ($b != 0) {
                $q = floor($a / $b);
                $r = $a % $b;
                $steps[] = "{$a} = {$q} × {$b} + {$r}";
                $a = $b;
                $b = $r;
            }
            
            $gcd = $a;
            $steps[] = "✅ FPB = {$gcd}";
            
            return [
                'gcd' => $gcd,
                'steps' => $steps,
                'error' => null
            ];
        }
        
        // Proses form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hitung'])) {
            $angka1 = isset($_POST['angka1']) ? intval($_POST['angka1']) : 0;
            $angka2 = isset($_POST['angka2']) ? intval($_POST['angka2']) : 0;
            
            $result = euclideanGCD($angka1, $angka2);
            
            if ($result['error']) {
                echo '<div class="error">⚠️ ' . htmlspecialchars($result['error']) . '</div>';
            } else {
                $gcd = $result['gcd'];
                $isRelatifPrima = ($gcd == 1);
                $statusClass = $isRelatifPrima ? 'prime' : 'not-prime';
                $statusText = $isRelatifPrima ? 'RELATIF PRIMA' : 'TIDAK RELATIF PRIMA';
                ?>
                
                <div class="result">
                    <h3>📈 Hasil Perhitungan</h3>
                    
                    <div class="fpb-value">
                        FPB = <?php echo $gcd; ?>
                    </div>
                    
                    <div class="status <?php echo $statusClass; ?>">
                        <?php echo $statusText; ?>
                        <?php if ($isRelatifPrima): ?>
                            <br><small>(FPB = 1 - Kedua bilangan saling prima)</small>
                        <?php else: ?>
                            <br><small>(FPB > 1 - Kedua bilangan tidak saling prima)</small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="steps">
                        <strong>📝 Langkah-langkah Algoritma Euclidean:</strong>
                        <pre><?php echo implode("\n", array_map('htmlspecialchars', $result['steps'])); ?></pre>
                    </div>
                    
                    <div style="margin-top: 15px; font-size: 12px; color: #999; text-align: center;">
                        <strong>Verifikasi:</strong> 
                        <?php echo $angka1; ?> ÷ <?php echo $gcd; ?> = <?php echo $angka1/$gcd; ?>, 
                        <?php echo $angka2; ?> ÷ <?php echo $gcd; ?> = <?php echo $angka2/$gcd; ?>
                    </div>
                </div>
                
                <?php
            }
        }
        ?>
        
        <!-- Contoh penggunaan -->
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e0e0e0;">
            <h4 style="color: #666; margin-bottom: 10px;">💡 Contoh Cepat:</h4>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button onclick="setExample(48, 18)" style="padding: 8px 15px; background: #f0f0f0; border: none; border-radius: 5px; cursor: pointer;">48 dan 18</button>
                <button onclick="setExample(56, 98)" style="padding: 8px 15px; background: #f0f0f0; border: none; border-radius: 5px; cursor: pointer;">56 dan 98</button>
                <button onclick="setExample(17, 13)" style="padding: 8px 15px; background: #f0f0f0; border: none; border-radius: 5px; cursor: pointer;">17 dan 13 (Prima)</button>
                <button onclick="setExample(100, 75)" style="padding: 8px 15px; background: #f0f0f0; border: none; border-radius: 5px; cursor: pointer;">100 dan 75</button>
            </div>
        </div>
    </div>
    
    <script>
        function setExample(a, b) {
            document.getElementById('angka1').value = a;
            document.getElementById('angka2').value = b;
        }
        
        // Validasi client-side
        document.querySelector('form').addEventListener('submit', function(e) {
            const angka1 = document.getElementById('angka1').value;
            const angka2 = document.getElementById('angka2').value;
            
            if (angka1 <= 0 || angka2 <= 0) {
                e.preventDefault();
                alert('Mohon masukkan bilangan bulat positif!');
            }
            
            if (!Number.isInteger(Number(angka1)) || !Number.isInteger(Number(angka2))) {
                e.preventDefault();
                alert('Mohon masukkan bilangan bulat!');
            }
        });
    </script>
</body>
</html>