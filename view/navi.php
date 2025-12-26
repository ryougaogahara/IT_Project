<?php
    if( isset($_SESSION['userName']) ){
        echo '<p>' , $_SESSION['userId'],':' , $_SESSION['userName'] , ' さん</p>';
    }
?>


<ul>
    <?php if( isset($_SESSION['userName']) ) { ?>


        <li><a href="<?php echo DIR ?>logout.php">ログアウト</a></li>
    <?php }else { ?>
        
    <?php } ?>
</ul>
