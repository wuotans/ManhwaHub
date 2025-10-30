<?php
class User {
    private $db;
    private $collection;
    
    public function __construct() {
        $database = Database::getInstance();
        $this->db = $database->getDb();
        $this->collection = $this->db->users;
    }
    
    public function register($username, $email, $password) {
        // Verificar se usuário já existe
        $existingUser = $this->collection->findOne([
            '$or' => [
                ['username' => $username],
                ['email' => $email]
            ]
        ]);
        
        if ($existingUser) {
            return ['success' => false, 'message' => 'Usuário ou email já existe'];
        }
        
        // Criar novo usuário
        $user = [
            'username' => $username,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'avatar' => 'default.png',
            'banner' => null,
            'avatar_decoration' => null,
            'reading_history' => [],
            'currently_reading' => [],
            'created_at' => new MongoDB\BSON\UTCDateTime()
        ];
        
        $result = $this->collection->insertOne($user);
        
        if ($result->getInsertedCount() > 0) {
            return ['success' => true, 'user_id' => $result->getInsertedId()];
        }
        
        return ['success' => false, 'message' => 'Erro ao criar usuário'];
    }
    
    public function login($email, $password) {
        $user = $this->collection->findOne(['email' => $email]);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = (string)$user['_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['avatar'] = $user['avatar'];
            return true;
        }
        
        return false;
    }
    
    public function updateProfile($userId, $data) {
        $updateData = [];
        
        if (isset($data['avatar'])) $updateData['avatar'] = $data['avatar'];
        if (isset($data['banner'])) $updateData['banner'] = $data['banner'];
        if (isset($data['avatar_decoration'])) $updateData['avatar_decoration'] = $data['avatar_decoration'];
        
        $result = $this->collection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($userId)],
            ['$set' => $updateData]
        );
        
        return $result->getModifiedCount() > 0;
    }
    
    public function addToReadingHistory($userId, $mangaId, $chapterId, $pagesRead) {
        $result = $this->collection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($userId)],
            [
                '$pull' => ['reading_history' => ['manga_id' => $mangaId]],
                '$push' => [
                    'reading_history' => [
                        'manga_id' => $mangaId,
                        'chapter_id' => $chapterId,
                        'pages_read' => $pagesRead,
                        'last_read' => new MongoDB\BSON\UTCDateTime()
                    ]
                ]
            ]
        );
        
        return $result->getModifiedCount() > 0;
    }
    
    public function getUserData($userId) {
        return $this->collection->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
    }
    
    public function logout() {
        session_destroy();
        return true;
    }
}
?>