<?php

class model{

    protected $conn;

    public function __construct($db){
        $this->conn = $db;
    }

}

class obat extends model{

    public function tampil(){

        return mysqli_query(
            $this->conn,
            "SELECT * FROM obat"
        );

    }

}

class supplier extends model{

    public function tampil(){

        return mysqli_query(
            $this->conn,
            "SELECT * FROM supplier"
        );

    }

}


class penjualan extends model{

    public function tampil(){

        return mysqli_query(
            $this->conn,
            "SELECT * FROM penjualan"
        );

    }

}

?>