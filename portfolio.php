        <section id="portfolio" class="py-20 sm:py-32 reveal">
            <div class="container mx-auto px-6">
                <h2 class="text-3xl font-bold text-white text-center mb-12">My Portfolio</h2>
                <div class="flex justify-center space-x-2 md:space-x-4 mb-12">
                    <button class="filter-btn active font-semibold py-2 px-4 rounded-full" data-filter="all">All</button>
                    <button class="filter-btn font-semibold py-2 px-4 rounded-full" data-filter="experience">Experience</button>
                    <button class="filter-btn font-semibold py-2 px-4 rounded-full" data-filter="web">Web</button>
                    <button class="filter-btn font-semibold py-2 px-4 rounded-full" data-filter="app">App Designs</button>
                    <!-- <button class="filter-btn font-semibold py-2 px-4 rounded-full" data-filter="game">Games</button> -->
                </div>
                <div id="portfolio-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php
                    $baseDir = __DIR__ . '/Assets/Portfolio';
                    $webBase = 'Assets/Portfolio';

                    // Scan all subfolders inside Assets/Portfolio so new categories/images auto-appear
                    $folders = array_filter(scandir($baseDir), function ($item) use ($baseDir) {
                        if ($item === '.' || $item === '..') return false;
                        return is_dir($baseDir . '/' . $item);
                    });

                    foreach ($folders as $folder) {
                        $dirPath = $baseDir . '/' . $folder;

                        $files = scandir($dirPath);
                        // Natural sort for nicer ordering
                        natsort($files);
                        foreach ($files as $file) {
                            if ($file === '.' || $file === '..') continue;
                            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])) continue;

                            $imgSrc = $webBase . '/' . $folder . '/' . $file;
                            $title = pathinfo($file, PATHINFO_FILENAME);
                            $alt = $title;

                            // category data attribute uses lowercase folder name
                            $dataCat = strtolower($folder);
                            // label: special-case common folders
                            $label = $folder;
                            if (strtolower($folder) === 'app') $label = 'App Design';
                            if (strtolower($folder) === 'experience') $label = 'Experience';
                            if (strtolower($folder) === 'web') $label = 'Web';

                            echo '<div class="portfolio-item card rounded-lg overflow-hidden" data-category="' . htmlspecialchars($dataCat) . '">';
                            echo '<img src="' . htmlspecialchars($imgSrc) . '" alt="' . htmlspecialchars($alt) . '" class="w-full h-48 object-cover">';
                            echo '<div class="p-6">';
                            echo '<h3 class="text-xl font-bold text-white">' . htmlspecialchars($title) . '</h3>';
                            echo '<p class="text-gray-400 mt-2">Deskripsi singkat.</p>';
                            echo '<div class="mt-4"><span class="tag text-sm font-medium py-1 px-3 rounded-full">' . htmlspecialchars($label) . '</span></div>';
                            echo '</div></div>';
                        }
                    }
                    ?>
                </div>
            </div>
        </section>