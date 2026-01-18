<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEventRegistrations extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'event_id' => [
                'type' => 'INT',
                'unsigned' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey(['event_id', 'email']);
        $this->forge->createTable('event_registrations');

        // Add basic foreign key (MySQL will enforce if supported)
        $db = \Config\Database::connect();
        $db->query("ALTER TABLE event_registrations ADD CONSTRAINT fk_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE ON UPDATE CASCADE;");
    }

    public function down()
    {
        // drop foreign key if exists then table
        $db = \Config\Database::connect();
        $db->query('SET FOREIGN_KEY_CHECKS=0;');
        $this->forge->dropTable('event_registrations');
        $db->query('SET FOREIGN_KEY_CHECKS=1;');
    }
}
