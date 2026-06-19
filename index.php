<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:;");

require "db_conn.php";
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List - Assurance Qualité</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="main-section">
        <div class="add-section">
            <form action="app/ajout.php" method="POST" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <?php if(isset($_GET["mess"]) && $_GET["mess"] == "error"){ ?>
                    <input type="text"
                    name="title"
                    style="border-color: #ff6666"
                    placeholder="Ce champ est obligatoire" />
                <button type="submit"> Ajouter&nbsp; <span>&#43;</span></button>

                <?php }else{ ?>
                <input type="text"
                    name="title"
                    placeholder="Que dois-tu faire ?" />
                <button type="submit"> Ajouter&nbsp; <span>&#43;</span></button>
                <?php } ?>
            </form>
        </div>
        <?php
            try {
                $todos = $conn->query("SELECT * FROM todos ORDER BY id DESC");
            } catch (PDOException $e) {
                error_log("Error fetching todos: " . $e->getMessage());
                $todos = null;
            }
        ?>
        <div class="show-todo-section">
            <?php if(!$todos || $todos->rowCount() <= 0){ ?>
                <div class="todo-item">
                    <div class="empty">
                        <img src="img/To_Do_List.webp" width="100%" />
                        <img id="load" src="img/XwHw.gif" width="200px">
                    </div>
                </div>
            <?php } else { ?>
                <?php while($todo = $todos->fetch(PDO::FETCH_ASSOC)) { 
                    $safe_id = htmlspecialchars($todo["id"], ENT_QUOTES, 'UTF-8');
                    $safe_title = htmlspecialchars($todo["title"], ENT_QUOTES, 'UTF-8');
                    $safe_date = htmlspecialchars($todo["date_time"], ENT_QUOTES, 'UTF-8');
                ?>
                    <div class="todo-item">
                        <span id="<?php echo $safe_id; ?>"
                            class="remove-to-do">x</span>
                        <?php if ($todo["checked"]){ ?>
                            <input  type="checkbox"
                                    class="check-box"
                                    data-todo-id ="<?php echo $safe_id; ?>"
                                    checked />
                            <h2 class="checked"><?php echo $safe_title; ?></h2>
                        <?php }else { ?>
                            <input  type="checkbox"
                                    data-todo-id ="<?php echo $safe_id; ?>"
                                    class="check-box" />
                            <h2><?php echo $safe_title; ?></h2>
                        <?php } ?>
                        <br>
                        <small>créé le : <?php echo $safe_date; ?></small>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
    <script src="js/jquery-3.2.1.min.js"></script>
    <script>
        $(document).ready(function(){
            const csrfToken = "<?php echo $_SESSION['csrf_token']; ?>";

            $(".remove-to-do").click(function(){
                const id = $(this).attr("id");
                
                $.post("app/remove.php",
                    {
                        id: id,
                        csrf_token: csrfToken
                    },
                    (data) => {
                        if(data == 1){
                            $(this).parent().hide(600);
                        } else {
                            alert("Erreur lors de la suppression de la tâche.");
                        }
                    }
                );
            });

            $(".check-box").click(function(e){
                const id = $(this).attr("data-todo-id");
                
                $.post("app/check.php",
                    {
                        id: id,
                        csrf_token: csrfToken
                    },
                    (data) => {
                        if(data !== "error"){
                            const h2 = $(this).next();
                            if(data === "1"){
                                h2.removeClass("checked");
                            }else {
                                h2.addClass("checked");
                            }
                        } else {
                            alert("Erreur lors de la modification de l'état de la tâche.");
                        }
                    }
                );
            });
        });
    </script>
</body>

</html>