<?php
    declare(strict_types=1);

    require 'inc/database.php';
    require 'inc/functions.php';
    $root = '';
    require 'inc/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UXID 241 Cookbook - Help</title>
    <link rel="icon" type="image/x-icon" href="assets/images/placeholder.png">
    <link rel="stylesheet" href="assets/styles/normalize.css">
    <link rel="stylesheet" href="assets/styles/main.css">
</head>
<body>
    <main>
        <br><br>
        <div class="text-wrapper">
            <div class="recipe-wrapper">
                <h1>Case Study</h1>
                <img class="case-study-img" src="assets/images/cs-hero.png" loading="lazy" alt="Screenshot of recipe side home page.">
                <h2>Overview</h2>
                <p>
                    A common complaint about online recipe websites is the amount of unimportant information that has nothing to do with the recipe itself. I aimed to create a site that would support simple, intuitive browsing and navigation between 40+ unique recipes, as well as allowing an administrator to securely add, edit, and delete recipes.
                </p>
                <p>
                    The solution was paring down user features to almost that one would find in a physical recipe book - browsing by section, searching by title, and flipping to a random page. I focused on making the user and admin experience as streamlined as possible.
                </p>
                <p>
                    The end result is an online cookbook with search and filter functionality and a simple admin page for managing recipes.
                </p>
                <h2>Context and Challenge</h2>
                <p>
                    This cookbook is the culmination of a 3-month solo PHP project.
                </p>
                <p>
                    The cookbook aims to support recipe viewing for a general audience, as well as the creation and usage of admin accounts for adding, editing, and deleting recipes. 
                </p>
                <p>
                    Goals:
                </p>
                <ul>
                    <li>
                        Visitor can find ingredients in a maximum four clicks
                    </li>
                    <li>
                        An admin can upload a recipe with minimal navigation
                    </li>
                    <li>
                        An admin can edit a recipe and see how the edit changes the page
                    </li>
                </ul>
                <h2>Process and Insight </h2>
                <p>
                    I started by defining my goals for the site. A visitor who views the website can immediately view all the recipes and search or filter immediately. The recipes can be filtered by the recipe’s main protein source and searched by the content of the recipe’s title and description. 
                </p>
                <p>
                    My goals for the administrative side were to ensure that uploading, editing, and deleting recipes was similarly quick and easy. As such, the admin home page immediately displays the recipe submission form so that the admin can immediately either add or delete a recipe. To edit a recipe, they simply have to click the edit button to navigate to the individual recipe edit page.
                </p>
                <p>
                    For the visuals, I stuck with a simple, warm-toned color scheme and font as my primary focus was on the functionality of the site. Each color is a variable, to create a consistent design that is easy to scale to new pages.
                </p>
                <pre>
                    <code>
CREATE TABLE `cookbook_recipes` (
      `id` int(11) NOT NULL,
      `title` varchar(120) NOT NULL,
      `subtitle` text NOT NULL,
      `description` text NOT NULL,
      `ingredients` text NOT NULL,
      `category_id` int(11) NOT NULL,
      `servings` int(11) NOT NULL,
      `time` int(11) NOT NULL,
      `calories` int(11) NOT NULL,
      `steps` text NOT NULL,
      `images` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 
COLLATE=utf8mb4_unicode_ci;

//recipe table from my database schema
                    </code>
                </pre>
                <p>
                    The database has three tables - one for recipes, one for food category, and one for users. The users table was created to hold submitted admin credentials, and the category table was created to normalize the categories and reduce the risk of human error when handling the categories.
                </p>
                <p>
                    Each query that interacts with a variable uses a prepared statement to prevent user values from being misinterpreted as SQL. All user-originated values that make it to HTML is escaped and all form input is validated and sanitized before use. 
                </p>
                <pre>
                    <code>
     if ($user !== null && password_verify(
        $plain, 
        $user['password_hash'])) {
     session_regenerate_id(true);
     $_SESSION['user_id'] = $user['id'];
 
     header("Location: admin/index.php");
     exit;
     } else {
     $error = 'Invalid email or password.';  
     }

//login code from login.php
                    </code>
                </pre> 
                <p>
                    When a user logs in, the password from their input gets hashed, then compared to the already-hashed password in the cookbook_users table that corresponds to their email. If a user’s email or password is invalid, they are shown an error, and if the user’s credentials are correct, they are redirected to the admin page.
                </p>
                <p>
                    If a user isn't logged in with admin credentials, the administrator index and edit pages will redirect them to the login page.
                </p>
                <pre>
                    <code>
function make_safe_name(
    string $original_name,
    string $ext,
    string $folder
  ):string {
  $base = pathinfo($original_name, PATHINFO_FILENAME);
  $base = strtolower($base);
  $base = preg_replace('/[^a-z0-9]+/','-', $base);
  $base = trim($base, '-');
  $base = substr($base, 0, 60);
  if ($base === '') {
    $base = 'upload';
  }}

//image upload code from functions.php
                    </code>
                </pre> 
                <p>
                    For image uploads, all user input is sanitized and escaped before returning to the page, and images are strictly limited to a maximum 1024x1024px and renamed to avoid malicious uploads.
                </p>
                <h2>Solution</h2>
                <img class="case-study-img" src="assets/images/cs-userflow.png" loading="lazy" alt="Screenshots showing how a user can find a recipe.">
                <p>
                    A user browsing the site will land on the home page, where they can either scroll to find a recipe or use the search and filter functions to find their recipe. This search and filter function can combine to allow the user to search for recipes with more granularity, combining keywords with their desired protein. 
                </p>
                <p>
                    Once the correct recipe has been located, they can then navigate to the individual recipe page by clicking on the “View Recipe” button. 
                </p>
                <img class="case-study-img" src="assets/images/cs-adminflow.png" loading="lazy" alt="Screenshots showing how an admin can edit a recipe">
                <p>
                    To achieve my goal of a simple admin flow, I placed the recipe upload directly on the landing page to reduce clicks, and decreased the size of the cards for each recipe to allow for easier browsing. To add a recipe, the admin would fill out the form and submit it, and would then be able to scroll down to delete, preview or edit their new recipe from the list below.
                </p>
                <p>
                    After editing a recipe, the admin stays on the same page, allowing them to scroll down and see how their changes effect the public-facing side of the recipe website.
                </p>
                <p>
                    I also implemented a mobile layout and responsive navigation to the site. The navigation hides, expanding when a user taps the burger menu and expands out, and the grid compresses down to single column cards.
                </p>
                <p>
                    A simple layout was prioritized to balance ease of navigation and information density. The single-column layout allows users to easily scan through recipes.
                </p>

                <h2>Results</h2>
                <p>
                    I consider this project a success, as I was able to meet my three goals set at the start of the project.
                </p>
                <ul>
                    <li><strong>Visitor can find ingredients in a maximum four clicks</strong></li>
                    <ul>
                        <li>A visitor, even using both the search and filter function, will only have to click a maximum of four times, less if they simply search by scrolling or only search or filter.</li>
                    </ul>
                    <li><strong>An admin can upload a recipe with minimal navigation</strong></li>
                    <ul>
                        <li>An admin can upload a recipe as soon as their login is successful</li>
                    </ul>
                    <li><strong>An admin can edit a recipe and see how the edit changes the page</strong></li>
                    <ul>
                        <li>An admin stays on the edit page which preview the recipe they are editing, allowing them to see the before and after of any changes they make</li>
                    </ul>
                </ul>
                <p>
                    For future projects, I would like to spend more time on visual design as well as more interesting microinteractions. If I were to redo this project, I would start with more flexible functions that perform multiple tasks and try to create more efficient code. 
                </p>
            </div>
        </div>
    </main>
</body>
</html>