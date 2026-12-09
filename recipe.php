<?php
    declare(strict_types=1);
    require 'inc/database.php';
    require 'inc/functions.php'; 
    
    $id = (int) get_value('id');
    $recipe = get_recipe($conn, $id);

$root = '';
require 'inc/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head> 
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UXID 241 Cookbook - Recipe Template </title>
    <link rel="icon" type="image/x-icon" href="assets/images/icon.png">
    <link rel="stylesheet" href="assets/styles/normalize.css">
    <link rel="stylesheet" href="assets/styles/main.css">
</head>
<body>
    <main>
        <div class="recipe-focus">
            <?php if ($recipe === null): ?>
                <p>Recipe not found.</p>
            <?php else: ?>
                <div class="recipe-wrapper"> 
                    <div class="recipe-header">
                        <div class="horizontal">
                            <div class="vertical">
                                <h3 class="title"><?= e($recipe['title']) . '<br>'; ?></h3> 
                                <h4 class="subtitle"><?= e($recipe['subtitle']) . '<br>'; ?></h4>
                                <div class="recipe-wrapper-pill">
                                    <p class="category"><?= e($recipe['category']); ?></p> 
                                    <p class="calories"><?= (string) $recipe['calories'];?>cal</p> 
                                    <p class="time"><?= (string) $recipe['time']; ?> min</p>
                                </div>
                            </div>
                            
                            <?php if ($recipe['images'] === ''): ?>
                            <?php else: ?>
                                <?php $images = explode ('*', $recipe['images']);?>
                                <div class="hero-wrapper">
                                    <img class="hero-image" src="assets/images/<?= e(end($images)) ?>" alt="">
                                </div>
                            <?php endif ?>
                            
                        </div>
                    </div>
                    <div class="overview-ingredients">
                        <div>
                            <h2>Overview:</h2>
                            <p><?= e($recipe['description'])?></p>
                        </div>
                        <div>
                            <h2>Ingredients:</h2>
                            <ul class="sideline-2">
                                <?php 
                                    $ingredients = explode ("*", $recipe['ingredients']);?>
                                <?php foreach ($ingredients as $ingredient):?>
                                    <li><?=e($ingredient)?></li>
                                <?php endforeach; ?>
                            </ul>                          
                        </div>
                    </div>
                    <hr>
                    <?php $steps = explode ('*', $recipe['steps']);?>
                    <?php $images = explode ('*', $recipe['images']);?>
                        <?php foreach ($steps as $i => $step): ?>
                            <div class="steps-wrapper">
                                <?php if ($recipe['images'] === ''): ?>
                                <?php else: ?>
                                    <img src="assets/images/<?= e($images[$i]) ?>" alt="">
                                <?php endif ?>
                                <div class="step-text">
                                    <h3 class="step-number" >Step <?=$i + 1?></h3>
                                    <p><?= e($step) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>   
    </main>
</body>
</html>