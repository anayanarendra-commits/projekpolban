<?php

namespace App\Models;

class ModelCustom
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getData()
    {
        $builder = $this->db->table("posts");
        $builder->select("*");
        $builder->orderBY('title', 'asc');

        $data = $builder->get()->getResult();

        return $data;
    }
}
