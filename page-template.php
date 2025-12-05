<?php
$page = "dyanmic-page";

require_once "layouts/layout-function.php"; 

$pageSlug = $_GET['page'] ?? 'home';
$pageSlug = preg_replace('/\.php$/i', '', $pageSlug);
$pageSlug = trim($pageSlug, '/');
// echo $pageSlug;
$pageApiUrl = "https://dps.allenhouseschools.com/api/pages/$pageSlug";

// Fetch page data
$pageResponse = @file_get_contents($pageApiUrl);

// If API fails or empty JSON → page not found
if ($pageResponse === false || empty($pageResponse)) {
    header("HTTP/1.0 404 Not Found");
    include "404.php";   // your custom 404 page
    exit;
}

$pageData2 = json_decode($pageResponse, true);

// If API returns success = false or missing data
if (!isset($pageData2['data']) || empty($pageData2['data'])) {
    header("HTTP/1.0 404 Not Found");
    include "404.php";
    exit;
}

$heading = $pageData2['data']['sections'][0]['content_heading'] ?? '';

?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageData2['data']['title'] ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageData2['data']['meta_description']) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($pageData2['data']['meta_keywords']) ?>">
    <?php include "includes/head.php" ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />

</head>

<body>
    <!-- Header -->
    <?php include "includes/header.php"; ?>
    <!-- End -->

    <!-- Main Content -->
    <main>
         <!-- Start Brudcrumb -->
        <div class="bg-center flex items-center text-center h-[300px] brud-image">
            <div>
                <h2 class="text-[32px] sm:hidden block font-[700] text-white text-left pl-4 mb-5 sm:mb-8 hr-line relative leading-9">
                    <?= $pageData2['data']['title'] ?>
                </h2>
            </div>

            <div class="md:w-[100%]">
                <h2 class="sm:text-[32px] sm:block hidden font-[700] text-white text-left sm:mb-1 hr-line relative leading-9 ml-[7rem]">
                 <?= $pageData2['data']['title'] ?>
                </h2>
            </div>
        </div>
       <?php
        // Render all sections dynamically
         renderDynamicSections($pageData2, $api_url);
        ?>
        <!--==== Footer ====-->
        <?php include "includes/footer.php" ?>
        <!-- End -->
    </main>
    <!-- End -->

    <!-- Scripts -->
    <?php include "includes/foot.php" ?>
   
 </body>

</html>