<?php   
include_once __DIR__ . '/../../functions.php';
?>

<nav>
    <ul>
        
         <li><a href="/"><?= urlIs("/") ? '<b>Home</b>' : 'Home' ?></a></li>
         <li><a href="/create"><?= urlIs("/create") ? '<b>Toevoegen</b>' : 'Toevoegen' ?></a></li>
     </ul>
 </nav>


