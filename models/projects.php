<!-- <?php
class Projects {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    function getProjetsByUsers($id_user){
        $sql = "SELECT id_projet FROM projets_users WHERE id_user = :id_user";
        $req = $this->pdo->prepare($sql);
        $req->execute([
            'id_user' => $id_user
        ]);
        return $req->fetchAll();
    }
}
?> -->