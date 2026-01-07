<?php

require_once __DIR__ . '/../core/Model.php';

class Settings extends Model {
    protected $table = 'settings';
    
    public function getSetting($key) {
        $setting = $this->findBy('setting_key', $key);
        return $setting ? $setting['setting_value'] : null;
    }
    
    public function updateSetting($key, $value) {
        $existing = $this->findBy('setting_key', $key);
        
        if ($existing) {
            return $this->db->update(
                $this->table,
                ['setting_value' => $value, 'updated_at' => date('Y-m-d H:i:s')],
                'setting_key = :key',
                ['key' => $key]
            );
        } else {
            return $this->create([
                'setting_key' => $key,
                'setting_value' => $value,
                'setting_type' => 'text'
            ]);
        }
    }
    
    public function getAllSettings() {
        $sql = "SELECT setting_key, setting_value FROM {$this->table}";
        $results = $this->db->fetchAll($sql);
        
        $settings = [];
        foreach ($results as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        
        return $settings;
    }
    
    public function bulkUpdate($settings) {
        foreach ($settings as $key => $value) {
            $this->updateSetting($key, $value);
        }
        return true;
    }
}
