<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInitialTables extends Migration
{
    public function up()
	{
	    // Schools Table
	    $this->forge->addField([
	        'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
	        'school_name' => ['type' => 'VARCHAR', 'constraint' => 255],
	        'school_email'=> ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
	        // Cambridge Program Toggles
	        'has_early_years'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
	        'has_primary'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
	        'has_lower_secondary' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
	        'has_igcse'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
	        'has_alevel'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
	        'created_at'          => ['type' => 'DATETIME', 'null' => true],
	    ]);
	    $this->forge->addKey('id', true);
	    $this->forge->createTable('schools');

	    // Users Table
	    $this->forge->addField([
	        'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
	        'school_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
	        'full_name'  => ['type' => 'VARCHAR', 'constraint' => 100],
	        'email'      => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
	        'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
	        'role'       => ['type' => 'ENUM', 'constraint' => ['superadmin', 'schooladmin', 'teacher', 'clerk']],
	        'created_at' => ['type' => 'DATETIME', 'null' => true],
	    ]);
	    $this->forge->addKey('id', true);
	    $this->forge->addForeignKey('school_id', 'schools', 'id', 'CASCADE', 'CASCADE');
	    $this->forge->createTable('users');
	}

	public function down()
	{
	    $this->forge->dropTable('users');
	    $this->forge->dropTable('schools');
	}
}
