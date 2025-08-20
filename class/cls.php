<?php
class classdata
{
    public function connect()
    {
        $conn = mysqli_connect("localhost:3307", "root", "", "test");
        if ($conn) {
            return $conn;
        } else {
            return null;
        }
    }
    public function checklogin($username, $password)
    {
        $sql = "Select * from taikhoan where username = '$username' and password = '$password'";
        $link = $this->connect();
        $result = $link->query($sql);
        $count = mysqli_num_rows($result);
        if ($count > 0) {
            return $username;
        }
    }
    public function laydulieu($sql)
    {
        $arr = array();
        $link = $this->connect();
        $result = $link->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $arr[] = $row;
            }
        }
        return $arr; // Luôn trả về mảng, ngay cả khi rỗng
    }
    public function themxoa($sql)
    {
        $link = $this->connect();
        $result = $link->query($sql);
        if ($result) {
            return 1;
        }
    }
    
    //
    function getTableData( $table) {
        $link=$this->connect();
    $result = $link->query("SELECT * FROM $table");
    $rows = [];
    while ($row = $result->fetch_assoc()) $rows[] = $row;
    return $rows;
}
}
