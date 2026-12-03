<?php
class Users{
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getUserRole($user_id){
        $sql= "SELECT role_id FROM users WHERE id = :id ";
        $req = $this->pdo->prepare($sql);
        $req->execute([
            'id' => $user_id
        ]);
        return $req->fetch();
    }
    public function getUsersByProjets($id_projet){
        $sql = "SELECT users.id, users.nom
                FROM users
                INNER JOIN projets_users ON users.id = projets_users.id_user
                WHERE projets_users.id_projet = :id_projet";
        $req = $this->pdo->prepare($sql);
        $req->execute([
            'id_projet' => $id_projet
        ]);
        return $req->fetchAll();
        $users = $req->fetchAll();
        return $users;
    }
}
?>