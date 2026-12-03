<?php
class Comments{
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function createComment($user_id, $task_id, $content){
        $sql= "INSERT INTO comments (task_id, user_id, content) VALUES (:task_id, :user_id, :content)";
        $req = $this->pdo->prepare($sql);
        $req->execute([
            'task_id' => $task_id,
            'user_id' => $user_id,
            'content' => $content
        ]);
    }
    public function selectComments($id_user, $id_task){
        $sql= "SELECT * FROM comments WHERE task_id = :task_id AND user_id = :user_id";
        $req = $this->pdo->prepare($sql);                     
        $req->execute([
            'user_id' => $id_user,
            'task_id' => $id_task
        ]);            
        $comments = $req->fetchAll();                   
        
        return $comments;
    }
    public function deleteComment($id, $user_id){
        $sql= "DELETE FROM comments WHERE id = :id AND user_id = :user_id";
        $req = $this->pdo->prepare($sql);
        $req->execute([
            'id' => $id,
            'user_id' => $user_id,
        ]);
    }
}
?>