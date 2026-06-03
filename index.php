<?php include "db.php"; ?>

<h2>Quản lý sinh viên</h2>

<a href="add.php">➕ Thêm sinh viên</a>

<br><br>

<table border="1" cellpadding="8">
<tr>
    <th>MSSV</th>
    <th>Họ tên</th>
    <th>PHP</th>
    <th>MySQL</th>
    <th>HTML</th>
    <th>ĐTB</th>
    <th>Xếp loại</th>
    <th>Học bổng</th>
    <th>Thao tác</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM sinhvien");

$tong = 0;
$hocbong = 0;

$gioi = 0;
$kha = 0;
$tb = 0;
$yeu = 0;

$max = 0;
$min = 10;

while ($row = $result->fetch_assoc()) {

    $tong++;

    $php = $row['php'];
    $mysql = $row['mysql'];
    $html = $row['html'];

    // ĐTB
    $dtb = ($php*2 + $mysql*2 + $html) / 5;

    // max min
    $max = max($max, $php, $mysql, $html);
    $min = min($min, $php, $mysql, $html);

    // xếp loại
    if ($dtb >= 8) {
        $xl = "Giỏi";
        $gioi++;
    } elseif ($dtb >= 6.5) {
        $xl = "Khá";
        $kha++;
    } elseif ($dtb >= 5) {
        $xl = "Trung bình";
        $tb++;
    } else {
        $xl = "Yếu";
        $yeu++;
    }

    // học bổng
    if ($dtb >= 8 && $php >= 7 && $mysql >= 7 && $html >= 7) {
        $hb = "Đủ học bổng";
        $hocbong++;
    } else {
        $hb = "Không đủ";
    }

    echo "
    <tr>
        <td>{$row['masv']}</td>
        <td>{$row['hoten']}</td>
        <td>$php</td>
        <td>$mysql</td>
        <td>$html</td>
        <td>".round($dtb,2)."</td>
        <td>$xl</td>
        <td>$hb</td>
        <td>
            <a href='delete.php?id={$row['id']}' onclick='return confirm(\"Xóa?\")'>Xóa</a>
        </td>
    </tr>
    ";
}
?>
</table>

<hr>

<h3>📊 Thống kê</h3>
<p>Tổng sinh viên: <?= $tong ?></p>
<p>Số sinh viên có học bổng: <?= $hocbong ?></p>

<p>Giỏi: <?= $gioi ?></p>
<p>Khá: <?= $kha ?></p>
<p>Trung bình: <?= $tb ?></p>
<p>Yếu: <?= $yeu ?></p>

<p>Điểm cao nhất: <?= $max ?></p>
<p>Điểm thấp nhất: <?= $min ?></p>