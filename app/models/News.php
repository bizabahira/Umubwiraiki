<?php

require_once __DIR__ . '/../core/Model.php';

class News extends Model {
    protected $table = 'news';
    
    public function getAllPublished($limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'published' ORDER BY published_date DESC, created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }
        
        return $this->db->fetchAll($sql);
    }
    
    public function getBySlug($slug) {
        $sql = "SELECT * FROM {$this->table} WHERE slug = :slug AND status = 'published' LIMIT 1";
        return $this->db->fetch($sql, ['slug' => $slug]);
    }
    
    public function getByCategory($category, $limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} WHERE category = :category AND status = 'published' ORDER BY published_date DESC, created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }
        
        return $this->db->fetchAll($sql, ['category' => $category]);
    }
    
    public function getLatest($limit = 3) {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'published' ORDER BY published_date DESC, created_at DESC LIMIT {$limit}";
        return $this->db->fetchAll($sql);
    }
    
    public function search($keyword, $limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE status = 'published' 
                AND (title LIKE :keyword OR excerpt LIKE :keyword OR content LIKE :keyword)
                ORDER BY published_date DESC, created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }
        
        $keyword = '%' . $keyword . '%';
        return $this->db->fetchAll($sql, ['keyword' => $keyword]);
    }
    
    public function countPublished() {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE status = 'published'";
        $result = $this->db->fetch($sql);
        return $result['count'];
    }
    
    public function createNews($data) {
        if (!isset($data['slug']) || empty($data['slug'])) {
            require_once __DIR__ . '/../helpers/Utils.php';
            $data['slug'] = Utils::generateSlug($data['title']);
        }
        
        $slug = $data['slug'];
        $counter = 1;
        while ($this->exists('slug', $slug)) {
            $slug = $data['slug'] . '-' . $counter;
            $counter++;
        }
        $data['slug'] = $slug;
        
        return $this->create($data);
    }
    
    public function updateNews($id, $data) {
        if (isset($data['title']) && !isset($data['slug'])) {
            require_once __DIR__ . '/../helpers/Utils.php';
            $data['slug'] = Utils::generateSlug($data['title']);
        }
        
        return $this->update($id, $data);
    }
}
