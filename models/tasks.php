<?php
class Tasks {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function selectUserTasks($id_user) {
        $sql = "SELECT * FROM tasks WHERE user_id = :user_id";
        $req = $this->pdo->prepare($sql);
        $req->execute([
            'user_id' => $id_user
        ]);
        return $req->fetchAll();
    }

    public function selectOneTask($id_user, $id_task){
        $sql= "SELECT * FROM tasks WHERE user_id = :user_id AND id = :id";
        $req = $this->pdo->prepare($sql);                     
        $req->execute([
            'user_id' => $id_user,
            'id' => $id_task
        ]);            
        return $req->fetch();                   
    }
    
    public function selectAllTasks(){
        $sql = "SELECT * FROM tasks";                   // Ecrit la requête
        $req = $this->pdo->prepare($sql);                     // Prépare la requête avant envoi
        $req->execute();                                // Execute la requête
        return $req->fetchAll();                      // Récupération du résultat complet dans un tableau associatif                                 // retourne le résultat
    }
    public function deleteTask($id){
        $sql= "DELETE FROM tasks WHERE id = :id";
        $req = $this->pdo->prepare($sql);
        $req->execute([
            'id' => $id
        ]);
    }
    public function createTask($title, $description, $priority, $deadline, $userID){
        $sql= "INSERT INTO tasks (user_id, title, description, priority, due_date) VALUES (:id, :t, :d, :p, :dd)";
        $req = $this->pdo->prepare($sql);
        $req->execute([
            'id' => $userID,
            't' => $title,
            'd' => $description,
            'p' => $priority,
            'dd' => $deadline
        ]);
    }
    public function editTask($id_task, $id_user, $title, $description, $priority, $status, $deadline){
        $sql= "UPDATE tasks SET 
                title = :title,
                description = :description,
                priority = :priority,
                status = :status,
                due_date = :due_date
            WHERE id = :id AND user_id = :user_id";
        $req = $this->pdo->prepare($sql);
        $req->execute([
            'id' => $id_task,
            'user_id' => $id_user,
            'title' => $title,
            'description' => $description,
            'priority' => $priority,
            'status' => $status,
            'due_date' => $deadline
        ]);
    }
}
?>