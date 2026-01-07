<?php

require_once __DIR__ . '/../core/Model.php';

class Book extends Model {
    protected $table = 'books';
    
    public function getAllPublished($limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'published' ORDER BY published_date DESC, created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }
        
        return $this->db->fetchAll($sql);
    }
    
    public function getFeatured($limit = 6) {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'published' AND featured = 1 ORDER BY published_date DESC, created_at DESC LIMIT {$limit}";
        return $this->db->fetchAll($sql);
    }
    
    public function getBySlug($slug) {
        $sql = "SELECT * FROM {$this->table} WHERE slug = :slug AND status = 'published' LIMIT 1";
        return $this->db->fetch($sql, ['slug' => $slug]);
    }
    
    public function search($keyword, $limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE status = 'published' 
                AND (title LIKE :keyword OR description LIKE :keyword OR full_description LIKE :keyword)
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
    
    public function countSearch($keyword) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} 
                WHERE status = 'published' 
                AND (title LIKE :keyword OR description LIKE :keyword OR full_description LIKE :keyword)";
        
        $keyword = '%' . $keyword . '%';
        $result = $this->db->fetch($sql, ['keyword' => $keyword]);
        return $result['count'];
    }
    
    public function getAllForAdmin($status = null, $limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];
        
        if ($status !== null) {
            $sql .= " WHERE status = :status";
            $params['status'] = $status;
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function createBook($data) {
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
    
    public function updateBook($id, $data) {
        if (isset($data['title']) && !isset($data['slug'])) {
            require_once __DIR__ . '/../helpers/Utils.php';
            $data['slug'] = Utils::generateSlug($data['title']);
        }
        
        if (isset($data['slug'])) {
            $existing = $this->db->fetch(
                "SELECT id FROM {$this->table} WHERE slug = :slug AND id != :id LIMIT 1",
                ['slug' => $data['slug'], 'id' => $id]
            );
            
            if ($existing) {
                $slug = $data['slug'];
                $counter = 1;
                while ($existing) {
                    $slug = $data['slug'] . '-' . $counter;
                    $existing = $this->db->fetch(
                        "SELECT id FROM {$this->table} WHERE slug = :slug AND id != :id LIMIT 1",
                        ['slug' => $slug, 'id' => $id]
                    );
                    $counter++;
                }
                $data['slug'] = $slug;
            }
        }
        
        return $this->update($id, $data);
    }
}
