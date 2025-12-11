<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Built-In Function ฟังก์ชันที่มีพร้อมใช้ใน PHP</title>
</head>
<body>
    <h1>PHP Built-In Function ฟังก์ชันที่มีพร้อมใช้ใน PHP</h1>

    <h2>ทดสอบการใช้ Function date()</h2>
    <?php
        echo "วันนี้วันที่ " . date("d/m/Y") . "<br>";
        echo "เวลาปัจจุบัน " . date("H:i:sa") . "<br>";
        echo "วันนี้เป็นวัน " . date("l") . "<br>";
    ?>

    <h2>ทดสอบการใช้ Function date_diff()</h2>
    <?php
        $date1 = date_create("2000-01-01");
        $date2 = date_create("2024-06-15");
        $diff = date_diff($date1, $date2);

        echo "จำนวนวันระหว่างวันที่ 1 มกราคม 2000 ถึง 15 มิถุนายน 2024 คือ " 
            . $diff->days . " วัน<br>";
        echo "หรือเท่ากับ " . $diff->y . " ปี "
            . $diff->m . " เดือน "
            . $diff->d . " วัน<br>";
    ?>

    <h2>ทดสอบการใช้ Math Function</h2>
    <?php
        $num1 = 10.7;
        $num2 = 15.3;
        $pi = 3.14159;

        echo "ค่าปัดขึ้นของ num1 คือ " . ceil($num1) . "<br>";
        echo "ค่าปัดลงของ num2 คือ " . floor($num2) . "<br>";
        echo "ค่า pi ปัดเป็นทศนิยม 2 ตำแหน่ง คือ " . round($pi, 2) . "<br>";
        echo "ค่าของ pi คือ " . pi() . "<br>";
        echo "ค่ายกกำลัง 3 ของ 5 คือ " . pow(5, 3) . "<br>";
        echo "ค่ารากที่สองของ 49 คือ " . sqrt(49) . "<br>";
        echo "ค่าสุ่มระหว่าง 1 ถึง 100 คือ " . rand(1, 100) . "<br>";
        echo "ค่าสุ่มระหว่าง 50 ถึง 150 คือ " . rand(50, 150) . "<br>";
        echo "ค่าสุ่มแบบไม่กำหนดช่วง คือ " . rand() . "<br>";

        $arr = array(3, 5, 1, 8, 2);

        echo "ค่าสูงสุดใน Array คือ " . max($arr) . "<br>";
        echo "ค่าต่ำสุดใน Array คือ " . min($arr) . "<br>";
    ?>
    <h2>ทดสอบการใช้ stringFunction</h2>
    <?php
        $str = "Hello PHP Function";

    echo "ความยาวของสตริง '$str' คือ " . strlen($str) . " ตัวอักษร<br>";
    echo "ตัวอักษร '$str' เมื่อเปลี่ยนเป็นตัวพิมพ์ใหญ่ทั้งหมด คือ " . strtoupper($str) . "<br>";
    echo "ตัวอักษร '$str' เมื่อเปลี่ยนเป็นตัวพิมพ์เล็กทั้งหมด คือ " . strtolower($str) . "<br>";
    echo "ตัวอักษร '$str' เมื่อเปลี่ยนเป็นตัวแรกใหญ่เท่านั้น คือ " . ucfirst($str) . "<br>";
    echo "ตัวอักษร '$str' เมื่อเปลี่ยนเป็นตัวแรกของทุกคำใหญ่ คือ " . ucwords($str) . "<br>";
    $substr = "PHP";
    echo "ตำแหน่งของคำ '$substr' ในสตริง '$str' คือ " . strpos($str, $substr)  . "<br>";
    $replace = str_replace("Function", "ฟังก์ชัน", $str);
    echo "เมื่อแทนที่คำ 'Function' ด้วย 'ฟังก์ชัน' จะได้สตริงใหม่คือ $replace <br>";
    $str2 = "   PHP Function with Spaces  ";
    echo "ตัวสตริงก่อนเอาช่องว่างด้านหน้าและหลังออก: -" . $str2 . "<br>";
    echo "ตัวสตริงหลังเอาช่องว่างด้านหน้าและหลังออก: -" . trim($str2) . "<br>";
    ?>
    <?php myfooter("phimchanok"); //เรียกใช้ function ?>
    </body>
    </html>
    <?php
    function myfooter($myname) {
        echo "<footer><hr>";
        echo "<p>PHP Buil-in function Example &copy; 2024</p>";
        echo "<p>สร้างโดย: $myname </p>";
        echo"</footer>";
    }
    ?>

</body>
</html>
