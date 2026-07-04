<?php
defined('BASEPATH') OR exit('No direct script access allowed');

    class userListController extends CI_Controller{

        public function __construct()
        {
            parent::__construct();
            $this->load->model('user_data');
        }

        public function index() {
            // $data['userList'] = 'Nayak';
            $data['user_data'] = $this->user_data->getUsers();
            // echo "<pre>";
            // print_r($user_data);
            // die;
            $this->load->view('users/userList', $data);          
        }
        /**
         * Show the form for creating a new resource.
         */
        public function create()
        {
            $this->load->view('users/create');
        }
        /**
         * Store a newly created resource in storage.
         */
        public function store()
        {
            $data = [
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT)
            ];

            $result = $this->user_data->insert($data);

            if ($result) {
                $this->session->set_flashdata('success', 'User added successfully.');
                redirect('userListController');
            } else {
                $this->session->set_flashdata('error', 'Failed to add user.');
                redirect('userListController/create');
            }
        }
        /**
         * Display the specified resource.
         */
        public function show(string $id)
        {
            //
        }
        /**
         * Show the form for editing the specified resource.
         */
        public function edit($id)
        {
            $data['userData'] = $this->db->where('user_id', $id)
                                 ->get('user_data')
                                 ->row();
            // print_r($data);
            // die;
            $this->load->view('users/edit', $data);
        }
        /**
         * Update the specified resource in storage.
         */
        public function update()
        {
            // echo "<pre>";
            // print_r($_POST);
            // die;
            $id = $this->input->post('user_id');
            $data = array(
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email')
            );
            $this->db->where('user_id', $id);
            $result = $this->db->update('user_data', $data);
            
            if ($result) {
                $this->session->set_flashdata('success', 'User Update successfully.');
                redirect('usersList');
            } else {
                $this->session->set_flashdata('error', 'Failed to Update user.');
                redirect('userListController/create');
            }
        }
        public function destroy($id) {
            $this->db->where('user_id', $id);
            $result = $this->db->delete('user_data');
            if ($result) {
                $this->session->set_flashdata('success', 'User Delete successfully.');
                redirect('usersList');
            } else {
                $this->session->set_flashdata('error', 'Failed to Delete user.');
                redirect('userListController/create');
            }
        }

    }
?>
