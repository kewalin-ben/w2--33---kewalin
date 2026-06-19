<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        
        <div class="result-box">
            <div class="result-text">
                <?php
                    // รับค่ารัศมีมาจากหน้าฟอร์ม
                    $radius = isset($_POST["radius"]) ? $_POST["radius"] : 0;

                    // คำนวณตามสูตร: 4 x pi x r^2
                    $area = 4 * pi() * pow($radius, 2); 

                    // แสดงผลลัพธ์ทศนิยม 1 ตำแหน่ง
                    echo "พื้นที่ผิวทรงกลม : " . number_format($area, 1);
                ?>
            </div>
            
            <a href="index.php" class="btn-back">กลับหน้าแรก</a>
        </div>

    </div>
</body>
</html>