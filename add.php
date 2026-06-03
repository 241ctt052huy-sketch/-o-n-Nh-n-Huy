<?php
include "db.php";
?>

<h1 style="text-align:center;">📚 DANH SÁCH SINH VIÊN</h1>

<div style="text-align:center; margin-bottom:20px;">
    <a href="add.php">➕ Thêm sinh viên</a>
</div>

<table border="1" cellpadding="10" cellspacing="0" width="100%">
<tr style="background:#eee;">
    <th>MSSV</th>
    <th>Họ tên</th>
    <th>PHP</th>
    <th>MySQL</th>
    <th>HTML/CSS</th>
    <th>ĐTB</th>
    <th>Xếp loại</th>
    <th>Học bổng</th>
    <th>Xóa</th>
</tr>

<?php
$sql = "SELECT * FROM sinhvien";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

        $php = $row['php'];
        $mysql = $row['mysql'];
        $html = $row['html'];

        // ĐTB
        $dtb = ($php*2 + $mysql*2 + $html) / 5;

        // Xếp loại
        if ($dtb >= 8) $xl = "Giỏi";
        elseif ($dtb >= 6.5) $xl = "Khá";
        elseif ($dtb >= 5) $xl = "Trung bình";
        else $xl = "Yếu";

        // Học bổng
        if ($dtb >= 8 && $php >= 7 && $mysql >= 7 && $html >= 7)
            $hb = "✔ Có";
        else
            $hb = "✘ Không";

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

} else {
    echo "<tr><td colspan='9' style='text-align:center;'>Chưa có sinh viên nào</td></tr>";
}
?>

</table>