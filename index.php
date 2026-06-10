<?php
require_once 'includes/db.php';

if (!empty($_GET['id'])) {
    $sql = "SELECT * FROM topic WHERE id = " . $_GET['id'];
    $result = mysql_query($sql);
    $topic = mysql_fetch_assoc($result);
}
?>
<?php require 'includes/header.php'; ?>
            <nav>
                <ul>
                    <?php
                    $sql = "select id,title from topic";
                    $result = mysql_query($sql);
                    while ($row = mysql_fetch_assoc($result)) {
                        echo "<li><a href=\"?id={$row['id']}\">{$row['title']}</a></li>";
                    }
                    ?>
                </ul>
            </nav>
            <article>
                <?php if (!empty($topic)) { ?>
                <h2><?=$topic['title']?></h2>
                <div class="description">
                    <?=$topic['description']?>
                </div>
                <?php } ?>
            </article>
<?php require 'includes/footer.php'; ?>
