<?php
include "includes/apis.php";
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $gallery = null;
    foreach ($photo_gallery_data['data'] as $data) {
        if ($data['id'] == $id) {
            $gallery = $data; // store whole event details, not just id
            break;
        }
    }
  }

?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $gallery['data']['title'] ?? "" ?></title>
    <meta name="description" content="<?= $gallery['data']['meta_description'] ?? "" ?>">
    <meta name="keywords" content="<?= $gallery['data']['meta_keywords'] ?? "" ?>">
    <?php include "includes/head.php" ?>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
</head>


<body>

    <?php include "includes/header.php" ?>

    <div class="main relative mb-[120px] ">
        <div class="main relative  mb-[40px] sm:mb-[120px] ">
            <div class="bg-center flex items-center text-center h-[300px]  brud-image">
                <div>
                    <h1
                        class="text-[32px] sm:hidden block font-[700] text-white text-left pl-4 mb-5 sm:mb-8 hr-line relative leading-9">
                        Photo Gallery
                    </h1>
                </div>

                <div class="md:w-[100%]">
                    <h2
                        class="sm:text-[32px] sm:block hidden font-[700] text-white text-left sm:mb-1 hr-line relative leading-9 ml-[7rem]">
                        Photo Gallery
                    </h2>
                </div>
            </div>

            <div class="flex m-5" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse ol-overflow">
                    <li class="inline-flex items-center">
                        <a href="index.php"
                            class="inline-flex items-center sm:text-sm text-xs font-medium text-blue-main">
                            Home
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="rtl:rotate-180 w-3 h-3 text-blue-main mx-1" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m1 9 4-4-4-4" />
                            </svg>
                            <p class="ms-1 text-xs sm:text-sm font-medium text-blue-main">Media & Events</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="rtl:rotate-180 w-3 h-3 text-blue-main mx-1" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m1 9 4-4-4-4" />
                            </svg>
                            <a href="photo-gallery.php" class="ms-1 sm:text-sm text-xs font-medium text-blue-main">Photo Gallery</a>
                        </div>
                    </li>
                </ol>
            </div>

           <div class="main relative   mb-[120px]">
                <div class="bg-center">
                    <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3 mx-3 mt-5 mb-10">
                        <div class="mt-8 mb-8 text-center">
                            <h2 class="text-[24px] font-[600] mb-2">Description</h2>
                            <p class="text-gray-500"><?php echo $gallery['content']; ?></p>
                        </div>
                        <div id="photoGallerys" class="grid gap-2 grid-flow-row-dense xl:grid-cols-4 lg:grid-cols-3 md:grid-cols-3 grid-cols-2">
  
                           <?php foreach ($gallery['media'] as $gallery) { ?>
                                <a href="<?= htmlspecialchars($gallery['media_url']) ?>" data-fancybox="gallery">
                                    <img src="<?= htmlspecialchars($gallery['media_url']) ?>" alt="Photo" class="rounded shadow-lg h-[250px] w-[100%] object-cover">
                                </a>

                            <?php } ?>
                        </div>
                    </div>
                </div>

            </div>



        </div>
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>

    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        Fancybox.bind('[data-fancybox="gallery"]', {
            Thumbs: {
                showOnStart: false
            }
        });
    </script>
    <script>
        Fancybox.bind("[data-fancybox]", {
            buttons: [
                "slideShow",
                "thumbs",
                "zoom",
                "fullScreen",
                "share",
                "close"
            ],
            loop: false,
            protect: true
        });
    </script>
  
</body>

</html>