<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_User_data_table  extends CI_Migration {

        public function up()
        {
                $this->dbforge->add_field(array(
                        'user_id' => array(
                                'type' => 'INT',
                                'unsigned' => TRUE,
                                'auto_increment' => TRUE
                        ),
                        'name' => array(
                                'type' => 'VARCHAR',
                                'constraint' => '100',
                        ),
                        'email' => array(
                            'type' => 'VARCHAR',
                            'constraint' => '200',
                        ),
                        'address' => array(
                                'type' => 'TEXT',
                                'null' => TRUE,
                        ),
                        'password' => array(
                                'type' => 'varchar',
                                'constraint' => '200',
                        )
                ));
                $this->dbforge->add_key('user_id', TRUE);
                $this->dbforge->create_table('user_data');
        }

        public function down()
        {
                $this->dbforge->drop_table('user_data');
        }
}
?>