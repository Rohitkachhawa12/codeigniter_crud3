<?php
    class user_data extends CI_Model
    {
        protected $table = 'user_data';

        public function insert($data)
        {
            return $this->db->insert($this->table, $data);
        }

        public function getUsers()
        {
            return $this->db->get($this->table)->result();
        }

    }
?>