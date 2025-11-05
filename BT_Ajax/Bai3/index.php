<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Chức năng Live Search bằng PHP và AJAX</title>
<style type="text/css">
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        background-color: #f4f7f6;
        color: #333;
        margin: 0;
        padding-top: 50px; 
        display: flex;
        justify-content: center; 
    }
    .container h3 {
        color: #005a9c;
        font-weight: 600;
        margin-bottom: 10px;
    }
    .search-box {
        width: 350px; 
        position: relative;
        font-size: 14px;
    }
    .search-box input[type="text"] {
        height: 40px; 
        padding: 5px 12px;
        border: 1px solid #ccc;
        border-radius: 6px; 
        font-size: 16px; 
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05); 
    }
    .search-box input[type="text"]:focus {
        border-color: #005a9c; 
        outline: none;
    }
    .result {
        position: absolute;
        z-index: 999;
        top: 100%;
        left: 0;
        background-color: #fff;
        margin-top: 5px; 
        border-radius: 6px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        overflow: hidden; 
    }
    .search-box input[type="text"], .result {
        width: 100%;
        box-sizing: border-box;
    }
    .result p {
        margin: 0;
        padding: 10px 12px; 
        border: none; 
        border-bottom: 1px solid #f0f0f0; 
        cursor: pointer;
        font-size: 15px;
    }
    .result p:last-child {
        border-bottom: none; 
    }
    .result p:hover {
        background: #f5f5f5; 
    }
</style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('.search-box input[type="text"]').on("keyup input", function(){
        var inputVal = $(this).val();
        var resultDropdown = $(this).siblings(".result");
        if(inputVal.length){
            $.get("backend-search.php", {term: inputVal}).done(function(data){
                resultDropdown.html(data);
            });
        } else{
            resultDropdown.empty();
        }
    });
    
    $(document).on("click", ".result p", function(){
        $(this).parents(".search-box").find('input[type="text"]').val($(this).text());
        $(this).parent(".result").empty();
    });
});
</script>
</head>
<body>
<div class="container">
    <h3>Tìm kiếm Học phần</h3>
    <div class="search-box">
        <input type="text" autocomplete="off" placeholder="Gõ tên học phần..." />
        <div class="result"></div>
    </div>
</div>
</body>
</html>