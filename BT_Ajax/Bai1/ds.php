<?php
include("inc/connect.inc"); // 

// Nhận "lop" được gửi qua từ Ajax
$lop=$_GET['lop']; // 

// Viết câu lệnh SQL
$sql="Select * from sinhvien where lop='{$lop}'"; // 

// Thực thi
$rs=mysqli_query($con,$sql); // 

// Bắt đầu xây dựng chuỗi HTML
$str="<table>";
$str.="<tr class=hd><td>TT</td><td>Mã số</td><td>Họ tên</td><td>Địa chỉ</td></tr>"; // 

$tt=1;
// Lặp qua kết quả
while($row=mysqli_fetch_array($rs)){ // 
  $str.="<tr>";
  $str.="<td>{$tt}</td>";
  $str.="<td>{$row['masv']}</td>"; // 
  $str.="<td>{$row['hoten']}</td>"; // 
  $str.="<td>{$row['diachi']}</td>"; // 
  $str.="</tr>";
  $tt++;
}

$str.="</table>";

// Dùng "echo" để trả chuỗi HTML về cho Ajax
echo $str; // 
?>