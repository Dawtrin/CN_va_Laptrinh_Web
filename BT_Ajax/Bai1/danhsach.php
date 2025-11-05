<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Ajax- Danh sách lớp</title>
<style>
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        background-color: #f4f7f6;
        color: #333;
        margin: 0;
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center; 
    }

    h3 {
        color: #005a9c; 
        margin-bottom: 20px;
    }

    #lop {
        font-size: 16px;
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 5px;
        background-color: white;
        min-width: 150px;
        cursor: pointer;
    }
    
    div.chon-lop {
        margin-bottom: 20px;
    }

    #ds table {
        width: 100%;
        min-width: 600px;
        border-collapse: collapse; 
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        overflow: hidden; 
    }

    #ds td, #ds th {
        padding: 12px 15px;
        text-align: left;
    }

    .hd {
        background-color: #005a9c; 
        color: white;
        font-weight: bold;
    }
    
    #ds tr {
        border-bottom: 1px solid #e0e0e0; 
    }

    #ds tr:not(.hd):hover {
        background-color: #f9f9f9; 
    }

    #ds tr:last-child {
        border-bottom: none;
    }
</style>

<script>
function sendajax(){
    lop=document.getElementById("lop").value;
    objds=document.getElementById("ds");
    
    xml=new XMLHttpRequest();
    
    xml.onreadystatechange=function(){
        if(xml.readyState==4){
            objds.innerHTML=xml.responseText;
        }
    }
    
    url="ds.php?lop="+lop;
    xml.open("GET",url,"false");
    xml.send();
}
</script>
</head>

<body>
<h3>In danh sách theo từng lớp</h3>
<?php
include("inc/connect.inc");

function initClass($conn){
    $sql="Select distinct lop from sinhvien";
    $rs=mysqli_query($conn,$sql);
    
    $str="<div class='chon-lop'>Chọn lớp: <select id=lop onChange='sendajax();'>";
    
    while($row=mysqli_fetch_array($rs)){
        $str.="<option value={$row['lop']}>{$row['lop']}</option>";
    }
    
    $str.="</select></div>";
    echo $str;
}

initClass($con);
?>

<div id=ds>Danh sách</div> 
</body>
</html>