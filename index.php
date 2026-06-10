<?php
// Error reporting: log errors instead of displaying to end users
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

$topic = null;
$db_error = null;

try {
    // 1. 데이터베이스 서버에 접속
    $pdo = new PDO(
        'mysql:host=localhost;dbname=opentutorials;charset=utf8',
        'root',
        'skdlxm01',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    // 2. 개별 토픽 조회
    if (!empty($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT * FROM topic WHERE id = :id");
        $stmt->execute([':id' => $_GET['id']]);
        $topic = $stmt->fetch();
        if ($topic === false) {
            $topic = null;
        }
    }
} catch (PDOException $e) {
    error_log('Database error: ' . $e->getMessage());
    $db_error = 'A database error occurred. Please try again later.';
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <style type="text/css">
            body {
                font-size: 0.8em;
                font-family: dotum;
                line-height: 1.6em;
            }
            body.black {
                background-color: black;
                color: white;
            }
            body.black a {
                color: white;
            }
            body.black a:hover {
                color: #f60;
            }
            body.black header {
                border-bottom: 1px solid #333;
            }
            body.black nav {
                border-right: 1px solid #333;
            }
            header {
                border-bottom: 1px solid #ccc;
                padding: 20px 0;
            }
            #toolbar {
                padding: 10px;
                float: right;
            }
            nav {
                float: left;
                margin-right: 20px;
                min-height: 500px;
                border-right: 1px solid #ccc;
            }
            nav ul {
                list-style: none;
                padding-left: 0;
                padding-right: 20px;
            }
            article {
                float: left;
            }
            footer {
                clear: both;
            }
            a {
                text-decoration: none;
            }
            a:link, a:visited {
                color: #333;
            }
            a:hover {
                color: #f60;
            }
            h1 {
                font-size: 1.4em;
            }
            .description{
                width:500px;
            }
        </style>
    </head>
  
    <body id="body">
        <div>
            <header>
                <h1>JavaScript</h1>
            </header>
            <div id="toolbar">
                <input type="button" value="black" onclick="document.getElementById('body').className='black'" />
                <input type="button" value="white" onclick="document.getElementById('body').className='white'" />
            </div>
            <nav>
                <ul>
                    <?php
                    if ($db_error) {
                        echo '<li class="error">' . htmlspecialchars($db_error) . '</li>';
                    } elseif (isset($pdo)) {
                        try {
                            $stmt = $pdo->query("SELECT id, title FROM topic");
                            while ($row = $stmt->fetch()) {
                                $id = htmlspecialchars($row['id']);
                                $title = htmlspecialchars($row['title']);
                                echo "<li><a href=\"?id={$id}\">{$title}</a></li>";
                            }
                        } catch (PDOException $e) {
                            error_log('Navigation query error: ' . $e->getMessage());
                            echo '<li class="error">Unable to load topics.</li>';
                        }
                    }
                    ?>
                </ul>
            </nav>
            <article>
                <?php
                if ($db_error && empty($topic)) {
                    echo '<p class="error">' . htmlspecialchars($db_error) . '</p>';
                } elseif (!empty($topic)) {
                ?>
                <h2><?=htmlspecialchars($topic['title'])?></h2>
                <div class="description">
                    <?=$topic['description']?>
                </div>
                <?php
                }
                ?>
            </article>
        </div>
    </body>
</html>