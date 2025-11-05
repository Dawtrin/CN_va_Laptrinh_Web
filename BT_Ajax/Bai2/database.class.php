<?php
class Dao {
    private $con;

    function __construct($user, $pass, $db) {
        $host = $_SERVER['SERVER_NAME'];
        $this->con = mysqli_connect($host, $user, $pass, $db);
    }

    public function query($sql) {
        mysqli_query($this->con, "set names 'utf8'"); 
        return $rs = mysqli_query($this->con, $sql);
    }

    function table($sql, $header) {
        $rs = $this->query($sql);
        $fieldinfo = mysqli_fetch_fields($rs);
        
        $str = "<table><tr class='hd'>";
        
        foreach ($fieldinfo as $val) {
            $str .= "<th>" . $val->name . "</th>";
        }
        $str .= "</tr>";
        
        while ($r = mysqli_fetch_array($rs, MYSQLI_ASSOC)) {
            $str .= "<tr>";
            foreach ($fieldinfo as $val) {
                $name = $val->name;
                $str .= "<td>" . $r[$name] . "</td>";
            }
            $str .= "</tr>";
        }
        $str .= "</table>";
        
        echo "<h3>$header</h3>";
        echo $str;
    }
}
?>