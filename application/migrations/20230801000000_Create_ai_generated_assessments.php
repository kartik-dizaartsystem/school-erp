<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_ai_generated_assessments extends CI_Migration {

    public function up()
    {
        // Create the table structure
        $this->dbforge->add_field([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => FALSE
            ],
            'subject' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => FALSE
            ],
            'grade' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => FALSE
            ],
            'teacher_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => FALSE
            ],
            'teacher_name' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => FALSE
            ],
            'assessment_type' => [
                'type' => 'ENUM("test","homework")',
                'default' => 'test',
                'null' => FALSE
            ],
            'questions_json' => [
                'type' => 'TEXT',
                'null' => FALSE
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => FALSE,
                'default' => 'CURRENT_TIMESTAMP'
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => TRUE,
                'on update' => 'CURRENT_TIMESTAMP'
            ]
        ]);
        
        // Set primary key
        $this->dbforge->add_key('id', TRUE);
        
        // Create the table
        $this->dbforge->create_table('ai_generated_assessments');
        
        // Add index for better performance
        $this->db->query('ALTER TABLE ai_generated_assessments ADD INDEX (teacher_id)');
    }

    public function down()
    {
        // For rollback - drops the entire table
        $this->dbforge->drop_table('ai_generated_assessments');
    }
}