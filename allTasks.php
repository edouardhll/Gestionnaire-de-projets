<?php    
    include('header.php');
    include('./include/tasks.php');
    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
        $result = selectUserTasks($pdo, $_SESSION['id']);

            echo '<table style="border:solid 1px #111"><tr>taches</tr>';
                foreach ($result as $task){
                    echo'
                    <tr style="border:solid 1px #111">'
                    .'<td>'.$task['title'].'</td>'
                    .'<td>'.$task['description'].'</td>'
                    .'<td><a href="./detailsTask.php?id='.$task['id'].'">Détails</a></td>'
                    .'<td><a href="./editTask.php?id='.$task['id'].'">Modifier</a></td>'
                    .'<td><a href="./deleteTask.php?id='.$task['id'].'">Supprimer</a></td>'
                    .'</tr>';
                }
            echo'</table>';

            echo 'Connexion OK';
            } catch (\PDOException $e) {
                error_log($e->getMessage());
                die("Erreur de connexion à la base de données.");
            }

            if($_SESSION['role_id'] == 1){
                echo'</br>Connexion admin</br>';
                
                $id_projet = $_GET['id_projet'];

?>
    <form method="GET" action="">
        <label for="id_projet">Choisir un projet :</label>
        <select name="id_projet" id="id_projet">
            <option value="1" <?= ($id_projet === 1) ? 'selected' : '' ?>>Formulama</option>
            <option value="2" <?= ($id_projet === 2) ? 'selected' : '' ?>>Portfolio</option>
            <option value="3" <?= ($id_projet === 3) ? 'selected' : '' ?>>GLPI</option>
        </select>
        <button type="submit">Valider</button>
    </form>
<?php

                $users = getUsersByProjets($pdo, $id_projet);
                foreach ($users as $user){
                echo htmlspecialchars($user['id_user']).'</br>';
echo 'projets par utilisateurs';


                $id_user = 4;
                $projets = getProjetsByUsers($pdo, $id_user);
                foreach ($projets as $projet){
                    echo htmlspecialchars($projet['id_projet']).'</br>';
                }

                }

            }

?>